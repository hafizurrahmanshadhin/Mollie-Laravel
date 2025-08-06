@extends('auth.app')
{{-- Title --}}
@section('title', 'Login')

{{-- Push Style --}}
@push('style')
    <style>
    </style>
@endpush

@section('content')
    <main class="site-content-wrapper">
        <div class="p-3 p-sm-5">
            <div class="row g-4 g-xl-5 justify-content-between align-items-center">
                <div class="col-xl-5 d-flex justify-content-center">
                    <div class="authentication-wrap overflow-hidden position-relative text-center text-sm-start my-5">
                        <!-- Start Header Text -->
                        <div class="mb-5">
                            <h2 class="display-6 fw-semibold mb-3">Welcome back! Please <span
                                    class="font-caveat text-primary">Sign in</span> to continue.</h2>
                        </div>
                        <!-- /.End Header Text -->
                        <form class="register-form">
                            <!-- Start Form Group -->
                            <div class="form-group mb-4">
                                <label class="required" for="email">Enter Email</label>
                                <input type="email" class="form-control is-invalid" id="email">
                                <div class="invalid-feedback text-start">Enter your valid email</div>
                            </div>
                            <!-- /.End Form Group -->
                            <!-- Start Form Group -->
                            <div class="form-group mb-4">
                                <label class="required">Password</label>
                                <input id="password" type="password" class="form-control password" autocomplete="off">
                                <i data-bs-toggle="#password" class="fa-regular fa-eye-slash toggle-password"></i>
                                <div class="invalid-feedback text-start">Enter your valid password</div>
                            </div>
                            <!-- /.End Form Group -->
                            <!-- Start Button -->
                            <button type="submit" class="btn btn-primary btn-lg w-100">Sign In</button>
                            <!-- End Button -->
                        </form>
                        <!-- /.End Bottom Text -->
                    </div>
                </div>
                <div class="col-xl-7 d-none d-xl-block">
                    <div class="background-image bg-light d-flex flex-column h-100 justify-content-center p-5 rounded-4"
                        data-image-src="{{ asset('backend/images/lines.svg') }}">
                        <div class="py-5 text-center">
                            <div class="mb-5">
                                <h2 class="fw-semibold">Effortlessly organize your<br> workspace with ease.</h2>
                                <p>It is a long established fact that a reader will be distracted by the readable<br>
                                    content of a page when looking at its layout. </p>
                            </div>
                            <img src="{{ asset('backend/images/png-img/login.png') }}" alt="" class="img-fluid">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

{{-- Push Script --}}
@push('script')
    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $('.register-form').on('submit', function(e) {
                e.preventDefault();
                var password = $('.password').val();
                if (password.length < 8) {
                    $('.password').addClass('is-invalid');
                } else {
                    $('.password').removeClass('is-invalid');
                }
                function setCookie(name, value, days) {
                    let expires = "";
                    if (days) {
                        const date = new Date();
                        date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
                        expires = "; expires=" + date.toUTCString();
                    }
                    document.cookie = name + "=" + (value || "")  + expires + "; path=/";
                }
                // Ajax Request
                $.ajax({
                    type: "POST",
                    "headers": {
                        'X-CSRF-TOKEN': $('meta[name="csrf_token"]').attr('content')
                    },
                    url: "{{ route('authenticate') }}",
                    data: {
                        email: $('#email').val(),
                        password: password,
                    },
                    beforeSend: function() {
                        $('.password').removeClass('is-invalid');
                    },
                    success: function(data) {
                        if (data.status == true) {
                            toastr.success("Login Successfully");
                            setTimeout(function() {
                                window.location.href = "{{ url('admin/dashboard') }}";
                            }, 1000);
                        } else {
                            toastr.error(data.message);
                            $('.password').addClass('is-invalid');
                        }
                    },
                    error: function(data) {
                        toastr.error(data.responseJSON.message);
                    }
                });
            })
        })
    </script>
@endpush
