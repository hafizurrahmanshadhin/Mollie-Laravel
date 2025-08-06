<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf_token" content="{{ csrf_token() }}" />
    <title>@yield('title')</title>
    
    {{-- Style --}}
    @include('auth.partials.style')
</head>

<body>

    <!-- start navbar -->
    {{-- @include('auth.partials.navbar') --}}
    <!-- end /. navbar -->

    {{-- Main COntent --}}
    @yield('content')


    <!-- start footer -->
    {{-- @include('auth.partials.footer') --}}
    <!-- end /. footer -->

    <!-- Optional JavaScript -->
    @include('auth.partials.script')
</body>

</html>