<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf_token" content="{{ csrf_token() }}" />
    @if ($setting != null)
        {{-- Dynamic Fav Icon --}}
        <link rel="shortcut icon" href="{{ $setting->favicon }}" type="image/x-icon">
    @else
        <link rel="shortcut icon" href="{{ asset('backend/images/favicon.png') }}" type="image/x-icon">
    @endif
    <title>@yield('title')</title>
    @include('backend.partials.style')
</head>

<body class="fixed sidebar-mini">
<!-- Start preloader -->
{{-- <div class="page-loader page-loader-active">
    <div class="page-loader-content">
        <div class="page-loader-logo">
            @php
                $setting = App\Models\Setting::first();
            @endphp
            <img src="{{$setting != null ? asset($setting->logo) : asset('backend/images/cdmx-logo.png')}}" alt="Logo">
        </div>
        <div class="page-loader-progress">
            <div class="page-loader-bar"></div>
            <div class="page-loader-percent">0%</div>
        </div>
    </div>
</div> --}}
<!-- End /. preloader -->


<div class="wrapper">
    <!-- Sidebar  -->
    @include('backend.partials.navbar')
    <!-- Page Content  -->
    @yield('content')
    <!--/.wrapper-->
</div>


@include('backend.partials.script')
</body>

</html>
