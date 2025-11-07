@extends('layouts.admin')

{{-- Đặt tiêu đề cho trang --}}
@section('title', 'Admin Dashboard - BeeFast')

@section('content')
    
    {{-- Phần tiêu đề trang (Breadcrumb) --}}
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Dashboard</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Dashboard
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    {{-- Phần nội dung chính (Lấy từ index.html) --}}
    <div class="app-container-p-x py-5">
        <div class="container-fluid">
            <!-- Small boxes (Stat box) -->
            <div class="row">
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box text-bg-primary">
                        <div class="inner">
                            <h3>150</h3>
                            <p>Đơn hàng mới</p>
                        </div>
                        <div class="icon">
                            <i class="fa-solid fa-bag-shopping"></i>
                        </div>
                        <a href="#" class="small-box-footer">
                            Xem thêm <i class="fa-solid fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
                <!-- ./col -->
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box text-bg-success">
                        <div class="inner">
                            <h3>53<sup style="font-size: 20px">%</sup></h3>
                            <p>Tỷ lệ thoát</p>
                        </div>
                        <div class="icon">
                            <i class="fa-solid fa-chart-simple"></i>
                        </div>
                        <a href="#" class="small-box-footer">
                            Xem thêm <i class="fa-solid fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
                <!-- ./col -->
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box text-bg-warning">
                        <div class="inner">
                            <h3>44</h3>
                            <p>Đăng ký mới</p>
                        </div>
                        <div class="icon">
                            <i class="fa-solid fa-user-plus"></i>
                        </div>
                        <a href="#" class="small-box-footer">
                            Xem thêm <i class="fa-solid fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
                <!-- ./col -->
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box text-bg-danger">
                        <div class="inner">
                            <h3>65</h3>
                            <p>Khách truy cập</p>
                        </div>
                        <div class="icon">
                            <i class="fa-solid fa-chart-pie"></i>
                        </div>
                        <a href="#" class="small-box-footer">
                            Xem thêm <i class="fa-solid fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
                <!-- ./col -->
            </div>
            <!-- /.row -->

            {{-- Thêm các nội dung dashboard khác (như charts) ở đây nếu muốn --}}

        </div><!-- /.container-fluid -->
    </div>

@endsection

@push('scripts')
    {{-- Thêm JS cho trang này (ví dụ: thư viện Chart.js) --}}
    {{-- <script src="..."></script> --}}
@endpush

