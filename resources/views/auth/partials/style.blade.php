{{-- Get Setting Information --}}
@php
    $setting = App\Models\Setting::first();
@endphp
@if ($setting)
    <link rel="shortcut icon" href="{{ asset($setting->favicon) }}">
@else
    <link rel="shortcut icon" href="{{ asset('backend/images/logo.png') }}">
@endif

<link href="{{ asset('backend/plugins/aos/aos.min.css') }}" rel="stylesheet">
<link href="{{ asset('backend/plugins/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ asset('backend/plugins/fontawesome/css/all.min.css') }}" rel="stylesheet">
<link href="{{ asset('backend/plugins/OwlCarousel2/css/owl.carousel.min.css') }}" rel="stylesheet">
<link href="{{ asset('backend/plugins/OwlCarousel2/css/owl.theme.default.min.css') }}" rel="stylesheet">
<link href="{{ asset('backend/plugins/jquery-fancyfileuploader/fancy-file-uploader/fancy_fileupload.css') }}"
    rel="stylesheet">
<link href="{{ asset('backend/plugins/ion.rangeSlider/ion.rangeSlider.min.css') }}" rel="stylesheet">
<link href="{{ asset('backend/plugins/magnific-popup/magnific-popup.css') }}" rel="stylesheet">
<link href="{{ asset('backend/plugins/select2/select2.min.css') }}" rel="stylesheet">
<link href="{{ asset('backend/plugins/select2-bootstrap-5/select2-bootstrap-5-theme.min.css') }}" rel="stylesheet">
<!-- Custom style for this template -->
<link href="{{ asset('backend/css/style.css') }}" rel="stylesheet">
<!-- Toaster Css -->
<link rel="stylesheet" type="text/css"
    href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
@stack('style')
