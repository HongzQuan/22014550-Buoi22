<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{
    // Hàm kiểm tra quyền admin
    private function checkAdmin() {
        if (!session('isLogin') || session('role') != 'admin') {
            // Dừng việc thực thi và chuyển hướng về trang login
            abort(redirect('/login')->with('error', 'Bạn không có quyền truy cập trang quản trị'));
        }
    }

    // Trang chủ quản trị (Dashboard)
    public function dashboard() {
        $this->checkAdmin();
        
        // Có thể truyền thêm dữ liệu thống kê ra view nếu muốn (VD: đếm số user, số địa điểm)
        $totalUsers = User::count();
        
        return view('admin.dashboard', compact('totalUsers'));
    }

    // Trang danh sách người dùng
    public function users() {
        $this->checkAdmin();
        
        // Lấy tất cả người dùng
        $users = User::all();
        
        return view('admin.users.index', compact('users'));
    }
}