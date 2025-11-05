@extends('layouts.main')

@section('title', 'Trang chủ')

@section('content')
    <div class="text-center mt-5">
        <h1>Chào mừng bạn đến với {{ $appName }}</h1>
        <p class="lead">Phiên bản {{ $version }}</p>
        <hr>
        <p>Chọn trang bạn muốn xem:</p>
        <div class="d-flex justify-content-center gap-3 mt-3">
            <a href="/hoc" class="btn btn-outline-primary px-4">Trang học</a>
            <a href="/sinhvien" class="btn btn-outline-success px-4">Thông tin sinh viên</a>
            <a href="/khachsan" class="btn btn-outline-warning px-4">Thông tin khách sạn</a>
        </div>
    </div>
@endsection
