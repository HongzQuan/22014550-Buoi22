@extends('layout')

@section('content')
<div class="row">
    <!-- Cột Menu bên trái -->
    <div class="col-md-3">
        <div class="list-group">
            <a href="/admin/dashboard" class="list-group-item list-group-item-action active">
                Bảng điều khiển
            </a>
            <a href="/admin/places" class="list-group-item list-group-item-action">
                Quản lý địa điểm
            </a>
            <a href="/admin/users" class="list-group-item list-group-item-action">
                Quản lý người dùng
            </a>
        </div>
    </div>

    <!-- Cột Nội dung bên phải -->
    <div class="col-md-9">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h4>Trang tổng quan Quản trị viên</h4>
            </div>
            <div class="card-body">
                <h5>Chào mừng bạn đến với trang quản trị hệ thống!</h5>
                <p>Tại đây, bạn có thể thêm, sửa, xóa các địa điểm du lịch hoặc xem danh sách người dùng đã đăng ký.</p>
                
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card bg-primary text-white text-center p-3">
                            <h3>Tổng số người dùng</h3>
                            <h2>{{ $totalUsers ?? 'N/A' }}</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection