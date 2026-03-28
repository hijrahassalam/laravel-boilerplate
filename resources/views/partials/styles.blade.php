{{-- Vendors styles --}}
<link rel="stylesheet" href="{{ asset('coreui/node_modules/simplebar/dist/simplebar.css') }}">
<link rel="stylesheet" href="{{ asset('coreui/css/vendors/simplebar.css') }}">

{{-- Main styles for this application --}}
<link href="{{ asset('coreui/css/style.css') }}" rel="stylesheet">

{{-- Example styles (remove in production) --}}
<link href="{{ asset('coreui/css/examples.css') }}" rel="stylesheet">

{{-- Color mode script --}}
<script src="{{ asset('coreui/js/config.js') }}"></script>
{{-- <script src="{{ asset('coreui/js/color-modes.js') }}"></script> --}}
{{-- Color modes handled by custom script in admin.blade.php --}}

{{-- Chart styles (if needed) --}}
@stack('chart-styles')
