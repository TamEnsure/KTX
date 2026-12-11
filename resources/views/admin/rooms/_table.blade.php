<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th>Số phòng</th>
                <th>Tòa nhà</th>
                <th>Đang ở / Sức chứa</th>
                <th>Giá / tháng</th>
                <th>Trạng thái</th>
                <th class="text-end">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rooms as $r)
            <tr>
                <td class="fw-bold">{{ $r->room_number }}</td>
                <td>{{ $r->building->name }}</td>
                <td>{{ $r->current_occupancy }} / {{ $r->capacity }}</td>
                <td>{{ number_format($r->price, 0, ',', '.') }} đ</td>
                <td>
                    @php
                        $badge = match($r->status) {
                            'available' => 'success',
                            'full' => 'secondary',
                            'maintenance' => 'warning',
                        };
                        $label = match($r->status) {
                            'available' => 'Còn trống',
                            'full' => 'Đã đầy',
                            'maintenance' => 'Bảo trì',
                        };
                    @endphp
                    <span class="badge bg-{{ $badge }}">{{ $label }}</span>
                </td>
                <td class="text-end">
                    <a href="{{ route('admin.rooms.edit', $r) }}" class="btn btn-sm btn-warning">Sửa</a>
                    <form action="{{ route('admin.rooms.destroy', $r) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Chắc chắn xóa phòng {{ $r->room_number }}?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Xóa</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center text-muted py-3">Không tìm thấy phòng nào.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="p-3">{{ $rooms->links('pagination::bootstrap-5') }}</div>