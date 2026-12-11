@extends('layouts.app')
@section('title', 'Quản lý Tòa nhà')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Danh sách Tòa nhà</h4>
    <a href="{{ route('admin.buildings.create') }}" class="btn btn-primary">+ Thêm tòa nhà</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Tên tòa</th>
                    <th>Loại khu</th>
                    <th>Số phòng</th>
                    <th>Mô tả</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($buildings as $b)
                <tr>
                    <td>{{ $b->id }}</td>
                    <td class="fw-semibold">{{ $b->name }}</td>
                    <td>
                        <span class="badge bg-{{ $b->gender_type === 'male' ? 'info' : 'danger' }}">
                            {{ $b->gender_type === 'male' ? 'Khu Nam' : 'Khu Nữ' }}
                        </span>
                    </td>
                    <td>{{ $b->rooms_count }}</td>
                    <td>{{ $b->description }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.buildings.edit', $b) }}" class="btn btn-sm btn-warning">Sửa</a>
                        <form action="{{ route('admin.buildings.destroy', $b) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Xóa tòa nhà sẽ xóa luôn các phòng bên trong. Chắc chắn?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Xóa</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-3">Chưa có tòa nhà nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $buildings->links('pagination::bootstrap-5') }}</div>
@endsection