<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // 1. Hiển thị form đăng nhập
    public function showLogin() { 
        return view('login'); 
    }

    // 2. Hiển thị form đăng ký
    public function showRegister() { 
        return view('register'); 
    }

    // 3. Xử lý logic đăng ký tài khoản
    public function register(Request $request) {
        // Kiểm tra dữ liệu đầu vào (Validation)
        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'confirm_password' => 'required|same:password'
        ], [
            // Tùy chỉnh câu thông báo lỗi bằng tiếng Việt (tùy chọn)
            'username.unique' => 'Tên đăng nhập đã tồn tại.',
            'email.unique' => 'Email đã được sử dụng.',
            'confirm_password.same' => 'Mật khẩu xác nhận không khớp.'
        ]);

        // Lưu user mới vào database
        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Mã hóa mật khẩu
            'role' => 'user' // Mặc định role là user
        ]);

        return redirect('/login')->with('success', 'Đăng ký thành công! Vui lòng đăng nhập.');
    }

    // 4. Xử lý logic đăng nhập
    public function login(Request $request) {
        // Tìm user theo username
        $user = User::where('username', $request->username)->first();
        
        // Kiểm tra nếu có user và mật khẩu khớp
        if ($user && Hash::check($request->password, $user->password)) {
            // Lưu thông tin vào session theo đúng yêu cầu đề bài
            session([
                'isLogin' => true,
                'user_id' => $user->id,
                'name' => $user->name,
                'username' => $user->username,
                'role' => $user->role
            ]);
            
            // Phân quyền chuyển hướng
            if($user->role == 'admin') {
                return redirect('/admin/dashboard');
            }
            return redirect('/');
        }

        return back()->with('error', 'Sai tài khoản hoặc mật khẩu!');
    }

    // 5. Xử lý đăng xuất
    public function logout() {
        // Xóa toàn bộ session
        session()->flush();
        return redirect('/login');
    }
}