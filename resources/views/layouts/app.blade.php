<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <base href="{{ asset('coreui/') }}/">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="CoreUI - Laravel Bootstrap Admin Template">
    <meta name="author" content="Łukasz Holeczek">
    <meta name="keyword" content="Bootstrap,Admin,Template,Laravel,Dashboard">
    
    <title>@yield('title', 'CoreUI - Laravel Admin Template')</title>
    
    @include('partials.head-meta')
    @include('partials.styles')
    
    <!-- Remix Icon -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.0.0/fonts/remixicon.css" rel="stylesheet">
    
    <!-- Custom Breadcrumb CSS -->
    <link rel="stylesheet" href="{{ asset('css/breadcrumb-custom.css') }}">
    
    <!-- Dashboard Cards CSS -->
    <link rel="stylesheet" href="{{ asset('css/dashboard-cards.css') }}">
    
    <!-- Custom DataTables CSS -->
    <link rel="stylesheet" href="{{ asset('css/datatables-custom.css') }}">
    
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    
    @stack('styles')
</head>
<body>
    @yield('body')
    
    <!-- jQuery (must load first) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    @include('partials.scripts')
    
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- SweetAlert Laravel Integration -->
    @include('sweetalert::alert')
    
    @stack('scripts')
</body>
</html>
