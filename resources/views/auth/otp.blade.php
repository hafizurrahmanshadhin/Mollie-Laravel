@extends('auth.app')
{{-- Title --}}
@section('title', 'Verify OTP')

{{-- Push Style --}}
@push('style')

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
                                <label class="required">Enter Email</label>
                                <input type="email" class="form-control is-invalid">
                                <div class="invalid-feedback text-start">Enter your valid email</div>
                            </div>
                            <!-- /.End Form Group -->
                            <!-- Start Form Group -->
                            <div class="form-group mb-4">
                                <label class="required">Password</label>
                                <input id="password" type="password" class="form-control password" autocomplete="off">
                                <i data-bs-toggle="#password" class="fa-regular fa-eye-slash toggle-password"></i>
                            </div>
                            <!-- /.End Form Group -->
                            <!-- Start Checkbox -->
                            <div class="form-check mb-4 text-start">
                                <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                <label class="form-check-label" for="flexCheckDefault">Remember me next time</label>
                            </div>
                            <!-- /.End Checkbox -->
                            <!-- Start Button -->
                            <button type="submit" class="btn btn-primary btn-lg w-100">Sign Up</button>
                            <!-- End Button -->
                        </form>
                        <!-- Start Bottom Text -->
                        <div class="bottom-text text-center mt-4"> Don't have an account? <a href="sign-up.html"
                                class="fw-medium text-decoration-underline">Sign In</a>
                            <br> Remind <a href="forgot-password.html"
                                class="fw-medium text-decoration-underline">Password</a>
                        </div>
                        <!-- /.End Bottom Text -->
                    </div>
                </div>
                <div class="col-xl-7 d-none d-xl-block">
                    <div class="background-image bg-light d-flex flex-column h-100 justify-content-center p-5 rounded-4"
                        data-image-src="{{asset('backend/images/lines.svg')}}">
                        <div class="py-5 text-center">
                            <div class="mb-5">
                                <h2 class="fw-semibold">Effortlessly organize your<br> workspace with ease.</h2>
                                <p>It is a long established fact that a reader will be distracted by the readable<br>
                                    content of a page when looking at its layout. </p>
                            </div>
                            <img src="{{asset('backend/images/png-img/login.png')}}" alt="" class="img-fluid">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

{{-- Push Script --}}
@push('script')

@endpush
