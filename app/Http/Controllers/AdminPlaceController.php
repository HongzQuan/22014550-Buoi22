<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Place;
use Illuminate\Support\Facades\File;
class AdminPlaceController extends Controller
{
    // Hàm check quyền dùng chung
    private function checkAdmin() {
        if (!session('isLogin') || session('role') != 'admin') {
            abort(redirect('/login')->with('error', 'Bạn không có quyền truy cập trang quản trị'));
        }
    }

    public function index() {
        $this->checkAdmin();
        $places = Place::all();
        return view('admin.places.index', compact('places'));
    }

    public function create() {
        $this->checkAdmin();
        return view('admin.places.create');
    }

    public function store(Request $request) {
        $this->checkAdmin();
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'address' => 'required'
        ]);

        // Xử lý upload ảnh nếu có
        $imageName = null;
        if($request->hasFile('image')){
            $imageName = time().'.'.$request->image->extension();  
            $request->image->move(public_path('images'), $imageName);
        }

        Place::create([
            'name' => $request->name,
            'description' => $request->description,
            'address' => $request->address,
            'image' => $imageName,
            'status' => $request->status ?? 1
        ]);
        return redirect('/admin/places')->with('success', 'Thêm thành công');
    }
    // Cập nhật ở phần đầu file:
    // use Illuminate\Support\Facades\File;

    // Form sửa địa điểm
    public function edit($id) {
        $this->checkAdmin();
        $place = Place::findOrFail($id);
        return view('admin.places.edit', compact('place'));
    }

    // Cập nhật địa điểm
    public function update(Request $request, $id) {
        $this->checkAdmin();
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'address' => 'required'
        ]);

        $place = Place::findOrFail($id);
        $imageName = $place->image; // Giữ nguyên ảnh cũ nếu không up ảnh mới

        // Xử lý nếu người dùng upload ảnh mới
        if($request->hasFile('image')){
            // Xóa ảnh cũ trong folder (nếu có)
            if($place->image && File::exists(public_path('images/'.$place->image))) {
                File::delete(public_path('images/'.$place->image));
            }
            // Lưu ảnh mới
            $imageName = time().'.'.$request->image->extension();  
            $request->image->move(public_path('images'), $imageName);
        }

        $place->update([
            'name' => $request->name,
            'description' => $request->description,
            'address' => $request->address,
            'image' => $imageName,
            'status' => $request->status ?? 0
        ]);

        return redirect('/admin/places')->with('success', 'Cập nhật thành công!');
    }

    // Xóa địa điểm
    public function delete($id) {
        $this->checkAdmin();
        $place = Place::findOrFail($id);
        
        // Xóa file ảnh vật lý
        if($place->image && File::exists(public_path('images/'.$place->image))) {
            File::delete(public_path('images/'.$place->image));
        }
        
        $place->delete();
        return redirect('/admin/places')->with('success', 'Đã xóa địa điểm!');
    }
    // Tương tự cho edit, update, delete (bạn dùng logic cơ bản của Eloquent để Find và Delete/Update)
}