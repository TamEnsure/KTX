@extends('layouts.app')
@section('title', 'Quản lý Phòng ở')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Danh sách Phòng ở</h4>
    <a href="{{ route('admin.rooms.create') }}" class="btn btn-primary">+ Thêm phòng</a>
</div>

<div class="card shadow-sm mb-3">
    <div class="card-body">
        <div class="row g-2">
            <div class="col-md-4">
                <input type="text" id="filter-keyword" class="form-control" placeholder="Tìm theo số phòng (VD: A101)...">
            </div>
            <div class="col-md-4">
                <select id="filter-building" class="form-select">
                    <option value="">-- Tất cả tòa nhà --</option>
                    @foreach($buildings as $b)
                        <option value="{{ $b->id }}">{{ $b->name }} ({{ $b->gender_type === 'male' ? 'Nam' : 'Nữ' }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <select id="filter-status" class="form-select">
                    <option value="">-- Tất cả trạng thái --</option>
                    <option value="available">Còn trống</option>
                    <option value="full">Đã đầy</option>
                    <option value="maintenance">Bảo trì</option>
                </select>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div id="room-table-wrapper">
        @include('admin.rooms._table', ['rooms' => $rooms])
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    let timer;
    function fetchRooms(url = "{{ route('admin.rooms.index') }}") {
        $.ajax({
            url: url,
            type: 'GET',
            data: {
                keyword: $('#filter-keyword').val(),
                building_id: $('#filter-building').val(),
                status: $('#filter-status').val()
            },
            success: function (html) {
                $('#room-table-wrapper').html(html);
            }
        });
    }

    $('#filter-building, #filter-status').on('change', function () {
        fetchRooms();
    });

    $('#filter-keyword').on('keyup', function () {
        clearTimeout(timer);
        timer = setTimeout(() => fetchRooms(), 300);
    });

    // Bắt click phân trang cũng chạy AJAX luôn
    $(document).on('click', '#room-table-wrapper .pagination a', function (e) {
        e.preventDefault();
        fetchRooms($(this).attr('href'));
    });
});
</script>
@endpush