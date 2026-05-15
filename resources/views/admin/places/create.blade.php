@extends('layout')
@section('content')
<h2>Thêm địa điểm du lịch</h2>
<form action="/admin/places/store" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label>Tên địa điểm</label>
        <input type="text" name="name" class="form-control" required>
        @error('name') <span class="text-danger">{{$message}}</span> @enderror
    </div>
    <div class="mb-3">
        <label>Mô tả chi tiết</label>
        <textarea name="description" class="form-control" rows="4" required></textarea>
        @error('description') <span class="text-danger">{{$message}}</span> @enderror
    </div>
    <div class="mb-3">
        <label>Địa chỉ</label>
        <input type="text" name="address" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Hình ảnh</label>
        <input type="file" name="image" class="form-control">
    </div>
    <div class="mb-3">
        <label>Trạng thái</label>
        <select name="status" class="form-control">
            <option value="1">Hiển thị</option>
            <option value="0">Ẩn</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Lưu địa điểm</button>
</form>
@endsection