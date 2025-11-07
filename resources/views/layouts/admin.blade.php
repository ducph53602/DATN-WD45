<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin BeeFast')</title>
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    {{-- AdminLTE 4 dùng @fontsource/fontawesome-free, nhưng chúng ta có thể dùng link CDN cho đơn giản --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="{{ asset('adminlte/css/adminlte.min.css') }}">
    
    {{-- Stack cho CSS tùy chỉnh của từng trang --}}
    @stack('styles')
</head>

{{-- Lấy các class từ file index.html --}}
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary"> 
    
    <div class="app-wrapper">
        {{-- 1. Bao gồm Header (Navbar) --}}
        @include('admin.partials.header')
        
        {{-- 2. Bao gồm Sidebar (Menu chính) --}}
        @include('admin.partials.sidebar')
        
        {{-- 3. Phần Nội dung chính của trang --}}
        <main class="app-main"> 
            
            {{-- Đây là nơi nội dung của các trang con (dashboard, users, products) sẽ được chèn vào --}}
            @yield('content')

        </main> <!-- /.app-main -->
        
        {{-- 4. Bao gồm Footer --}}
        @include('admin.partials.footer')

    </div> <!-- /.app-wrapper -->

    <!-- AdminLTE JS -->
    <script src="{{ asset('adminlte/js/adminlte.min.js') }}"></script>
    
    {{-- Stack cho JS tùy chỉnh của từng trang --}}
    @stack('scripts')
</body>

</html>
