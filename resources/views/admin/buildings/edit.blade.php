@extends('layouts.app')
@section('title', 'Sửa Tòa nhà')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header fw-bold">Sửa Tòa nhà: {{ $building->name }}</div>
            <div class="card-body">
                <form action="{{ route('admin.buildings.update', $building) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Tên tòa nhà</label>
                        <input type="text" name="name" value="{{ old('name', $building->name) }}"
                               class="form-control @error('name') is-invalid @enderror" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Loại khu</label>
                        <select name="gender_type" class="form-select @error('gender_type') is-invalid @enderror" required>
                            <option value="male" @selected(old('gender_type', $building->gender_type) === 'male')>Khu Nam</option>
                            <option value="female" @selected(old('gender_type', $building->gender_type) === 'female')>Khu Nữ</option>
                        </select>
                        @error('gender_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mô tả</label>
                        <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $building->description) }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.buildings.index') }}" class="btn btn-secondary">Quay lại</a>
                        <button type="submit" class="btn btn-warning">Cập nhật</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection