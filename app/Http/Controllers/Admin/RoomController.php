<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $query = Room::with('building')->latest();

        if ($request->filled('building_id')) {
            $query->where('building_id', $request->building_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('keyword')) {
            $query->where('room_number', 'like', '%' . $request->keyword . '%');
        }

        $rooms = $query->paginate(10)->withQueryString();

        // Nếu là request AJAX từ jQuery thì chỉ trả về phần bảng HTML
        if ($request->ajax()) {
            return view('admin.rooms._table', compact('rooms'))->render();
        }

        $buildings = Building::all();
        return view('admin.rooms.index', compact('rooms', 'buildings'));
    }

    public function create()
    {
        $buildings = Building::all();
        return view('admin.rooms.create', compact('buildings'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'building_id' => ['required', 'exists:buildings,id'],
            'room_number' => ['required', 'string', 'max:50'],
            'capacity' => ['required', 'integer', 'min:1', 'max:20'],
            'price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:available,full,maintenance'],
        ]);

        Room::create($data);

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Thêm phòng mới thành công!');
    }

    public function edit(Room $room)
    {
        $buildings = Building::all();
        return view('admin.rooms.edit', compact('room', 'buildings'));
    }

    public function update(Request $request, Room $room)
    {
        $data = $request->validate([
            'building_id' => ['required', 'exists:buildings,id'],
            'room_number' => ['required', 'string', 'max:50'],
            'capacity' => ['required', 'integer', 'min:' . max(1, $room->current_occupancy), 'max:20'],
            'price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:available,full,maintenance'],
        ], [
            'capacity.min' => 'Sức chứa không được nhỏ hơn số người đang ở (' . $room->current_occupancy . ').',
        ]);

        $room->update($data);

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Cập nhật phòng thành công!');
    }

    public function destroy(Room $room)
    {
        $room->delete();

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Đã xóa phòng!');
    }
}