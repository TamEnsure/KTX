@extends('layouts.app')
@section('title', 'Thêm Phòng ở')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header fw-bold">Thêm Phòng mới</div>
            <div class="card-body">
                <form action="{{ route('admin.rooms.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Thuộc tòa nhà</label>
                        <select name="building_id" class="form-select @error('building_id') is-invalid @enderror" required>
                            @foreach($buildings as $b)
                                <option value="{{ $b->id }}" @selected(old('building_id') == $b->id)>
                                    {{ $b->name }} ({{ $b->gender_type === 'male' ? 'Nam' : 'Nữ' }})
                                </option>
                            @endforeach
                        </select>
                        @error('building_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Số phòng</label>
                        <input type="text" name="room_number" value="{{ old('room_number') }}"
                               class="form-control @error('room_number') is-invalid @enderror" placeholder="VD: A104" required>
                        @error('room_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Sức chứa (người)</label>
                            <input type="number" name="capacity" value="{{ old('capacity', 4) }}" min="1" max="20"
                                   class="form-control @error('capacity') is-invalid @enderror" required>
                            @error('capacity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Giá thuê / tháng (VNĐ)</label>
                            <input type="number" name="price" value="{{ old('price', 800000) }}" min="0" step="1000"
                                   class="form-control @error('price') is-invalid @enderror" required>
                            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Trạng thái</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="available" @selected(old('status', 'available') === 'available')>Còn trống</option>
                            <option value="full" @selected(old('status') === 'full')>Đã đầy</option>
                            <option value="maintenance" @selected(old('status') === 'maintenance')>Bảo trì</option>
                        </select>
                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.rooms.index') }}" class="btn btn-secondary">Quay lại</a>
                        <button type="submit" class="btn btn-primary">Lưu phòng</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection