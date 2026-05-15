<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Place;

class PlaceController extends Controller
{
    // 1. Trang chủ (hiển thị một số địa điểm nổi bật hoặc mới nhất)
    public function home()
    {
        // Lấy 6 địa điểm mới nhất có trạng thái hiển thị (status = 1)
        $featuredPlaces = Place::where('status', 1)->orderBy('created_at', 'desc')->take(6)->get();
        return view('home', compact('featuredPlaces'));
    }

    // 2. Trang danh sách tất cả địa điểm
    public function index()
    {
        // Lấy tất cả địa điểm đang hiển thị, phân trang (nếu muốn) hoặc lấy hết
        $places = Place::where('status', 1)->get();
        return view('places.index', compact('places'));
    }

    // 3. Trang tìm kiếm địa điểm theo tên
    public function search(Request $request)
    {
        $keyword = $request->input('keyword');
        
        // Tìm kiếm gần đúng theo tên
        $places = Place::where('status', 1)
                       ->where('name', 'LIKE', "%{$keyword}%")
                       ->get();
                       
        return view('places.index', compact('places', 'keyword'));
    }

    // 4. Xem chi tiết 1 địa điểm
    public function show($id)
    {
        // Tìm địa điểm theo ID, nếu không thấy sẽ báo lỗi 404
        $place = Place::findOrFail($id);
        
        return view('places.show', compact('place'));
    }
}