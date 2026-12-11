@extends('layouts.app')
@section('title', 'Thêm Tòa nhà')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header fw-bold">Thêm Tòa nhà mới</div>
            <div class="card-body">
                <form action="{{ route('admin.buildings.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Tên tòa nhà</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                               class="form-control @error('name') is-invalid @enderror" placeholder="VD: Khu C" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Loại khu</label>
                        <select name="gender_type" class="form-select @error('gender_type') is-invalid @enderror" required>
                            <option value="male" @selected(old('gender_type') === 'male')>Khu Nam</option>
                            <option value="female" @selected(old('gender_type') === 'female')>Khu Nữ</option>
                        </select>
                        @error('gender_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mô tả</label>
                        <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.buildings.index') }}" class="btn btn-secondary">Quay lại</a>
                        <button type="submit" class="btn btn-primary">Lưu tòa nhà</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection