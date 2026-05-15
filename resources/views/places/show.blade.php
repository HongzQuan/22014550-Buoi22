@extends('layout')

@section('content')
<div class="container mt-4 mb-5">
    <div class="row">
        <!-- Cột hiển thị hình ảnh -->
        <div class="col-md-6">
            @if($place->image)
                <img src="{{ asset('images/'.$place->image) }}" class="img-fluid rounded shadow" alt="{{ $place->name }}" style="width: 100%; object-fit: cover;">
            @else
                <div class="bg-secondary text-white text-center rounded py-5 shadow">
                    <h5>Chưa có hình ảnh</h5>
                </div>
            @endif
        </div>

        <!-- Cột hiển thị thông tin -->
        <div class="col-md-6">
            <h2 class="text-primary fw-bold">{{ $place->name }}</h2>
            
            <p class="text-muted mt-3">
                <strong>📍 Địa chỉ:</strong> {{ $place->address }}
            </p>
            
            <p>
                <strong>Trạng thái:</strong> 
                @if($place->status == 1)
                    <span class="badge bg-success">Đang hoạt động</span>
                @else
                    <span class="badge bg-danger">Tạm đóng cửa</span>
                @endif
            </p>

            <hr>

            <h4 class="mt-4">Mô tả chi tiết</h4>
            <!-- Dùng nl2br để giữ nguyên các dấu xuống dòng trong database -->
            <p style="line-height: 1.8;">
                {!! nl2br(e($place->description)) !!}
            </p>

            <div class="mt-4">
                <!-- Nút quay lại trang trước đó -->
                <a href="http://127.0.0.1:8000/" class="btn btn-secondary">
                    🔙 Quay lại
                </a>
            </div>
        </div>
    </div>
</div>
@endsection