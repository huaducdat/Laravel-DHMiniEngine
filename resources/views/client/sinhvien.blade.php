<!DOCTYPE html>
@extends('layouts.main')

@section('title', 'Thông tin sinh viên')

@section('content')
    <h2>THÔNG TIN SINH VIÊN</h2>
    <hr>
    <ul>
        <li><strong>Họ tên:</strong> {{ $hoten }}</li>
        <li><strong>Mã sinh viên:</strong> {{ $masv }}</li>
        <li><strong>Lớp:</strong> {{ $lop }}</li>
        <li><strong>Ngành học:</strong> {{ $nganh }}</li>
        <li><strong>Năm học:</strong> {{ $namhoc }}</li>
    </ul>
@endsection
