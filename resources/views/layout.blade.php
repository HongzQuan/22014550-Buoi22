<!DOCTYPE html>
<html lang="en">
<head>
    <title>Quản lý du lịch</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="/">Travel Mini</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    @if(session('isLogin'))
                        <li class="nav-item"><span class="nav-link text-warning">Chào, {{ session('name') }}</span></li>
                        @if(session('role') == 'admin')
                            <li class="nav-item"><a class="nav-link" href="/admin/dashboard">Trang quản trị</a></li>
                        @endif
                        <li class="nav-item"><a class="nav-link" href="/logout">Đăng xuất</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="/login">Đăng nhập</a></li>
                        <li class="nav-item"><a class="nav-link" href="/register">Đăng ký</a></li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- Thông báo lỗi/thành công -->
        @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif
        @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
        
        @yield('content')
    </div>
</body>
</html>