<!DOCTYPE html>
@extends('layouts.main')

@section('title', 'Thông tin khách sạn')

@section('content')
    <h2>THÔNG TIN KHÁCH SẠN</h2>
    <hr>
    <ul>
        <li><strong>Tên khách sạn:</strong> {{ $ten }}</li>
        <li><strong>Địa chỉ:</strong> {{ $diachi }}</li>
        <li><strong>Số sao:</strong> {{ $sosao }}</li>
        <li><strong>Giá phòng trung bình:</strong> {{ $gia }}</li>
        <li><strong>Mô tả:</strong> {{ $mota }}</li>
    </ul>
@endsection
