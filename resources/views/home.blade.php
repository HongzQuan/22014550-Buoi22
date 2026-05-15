\@extends('layout')
@section('content')
<div class="text-center mb-5">
    <h1>Khám phá các điểm đến tuyệt vời</h1>
    <form action="/places/search" method="GET" class="d-flex justify-content-center mt-3">
        <input type="text" name="keyword" class="form-control w-50" placeholder="Nhập tên địa điểm cần tìm...">
        <button type="submit" class="btn btn-primary ms-2">Tìm kiếm</button>
    </form>
</div>

<div class="row">
    @foreach($featuredPlaces as $p)
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            @if($p->image)
                <img src="{{ asset('images/'.$p->image) }}" class="card-img-top" style="height: 200px; object-fit: cover;">
            @endif
            <div class="card-body">
                <h5 class="card-title">{{ $p->name }}</h5>
                <p class="card-text text-truncate">{{ $p->description }}</p>
                <a href="/places/{{ $p->id }}" class="btn btn-outline-primary w-100">Xem chi tiết</a>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection