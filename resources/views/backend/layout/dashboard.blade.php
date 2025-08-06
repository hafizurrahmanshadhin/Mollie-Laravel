@extends('backend.layout')
{{-- Title --}}
@section('title', 'Dashboard')

{{-- Push Style --}}
@push('style')
    <style>
    </style>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css"/>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css"/>
@endpush

@section('content')
    <div class="content-wrapper">
        <div class="main-content">
            <!-- Star navbar -->
            @include('backend.partials.topbar')
            <!-- End /. navbar -->
            <div class="body-content">
                <div class="decoration blur-2"></div>
                <div class="decoration blur-3"></div>
                <div class="container-xxl">
                    <!-- Start header banner -->
                    <!-- End /. header banner -->
                    <div class="row g-3 mb-3">
                            <div class="col-sm-6 col-md-6 col-lg-6 col-xl-3 d-flex">
                                <div class="card flex-column flex-fill p-4 position-relative shadow w-100 widget-card">
                                    <div class="d-flex">
                                        <div class="flex-grow-1 ms-3">
                                            <div class="fs-14 text-muted">
                                                Total Quotes
                                            </div>
                                            <h3 class="fw-semi-bold mb-0" id="total_news_count">{{$dashboardInfo['total_quote']}}</h3>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <img src="{{ asset('backend/dashboard/assets/dist/img/graph-v1.png') }}"
                                                 alt>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-6 col-xl-3 d-flex">
                                <div class="card flex-column flex-fill p-4 position-relative shadow w-100 widget-card">
                                    <div class="d-flex">
                                        <div class="flex-grow-1 ms-3">
                                            <div class="fs-14 text-muted">
                                                Total Category
                                            </div>
                                            <h3 class="fw-semi-bold mb-0">{{$dashboardInfo['total_category']}}</h3>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <img src="{{ asset('backend/dashboard/assets/dist/img/degrees.png') }}" alt>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-6 col-xl-3 d-flex">
                                <div class="card flex-column flex-fill p-4 position-relative shadow w-100 widget-card">
                                    <div class="d-flex">
                                        <div class="flex-grow-1 ms-3">
                                            <div class="fs-14 text-muted">Total theme</div>
                                            <h3 class="fw-semi-bold mb-0">{{$dashboardInfo['total_theme']}}</h3>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <img
                                                src="{{ asset('backend/dashboard/assets/dist/img/sales-performance-v2.png') }}"
                                                alt>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-6 col-xl-3 d-flex">
                                <div class="card flex-column flex-fill p-4 position-relative shadow w-100 widget-card">
                                    <div class="d-flex">
                                        <div class="flex-grow-1 ms-3">
                                            <div class="fs-14 text-muted">Total User</div>
                                            <h3 class="fw-semi-bold mb-0">{{$dashboardInfo['total_users']}}</h3>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <img src="{{ asset('backend/dashboard/assets/dist/img/graph-v1.png') }}"
                                                 alt>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    </div>
                    <div class="card mb-3 p-4 total-box">
                        <div class="g-4 gx-xxl-5 row">
                                <div class="col-sm-3 total-box-left">
                                    <div class="align-items-center d-flex justify-content-between mb-4">
                                        <h6 class="mb-0">New Quote (Today)</h6>
                                    </div>
                                    <h1 class="price"><span class="counter">{{$dashboardInfo['total_today_quote']}}</span><span
                                            class="fs-13 ms-1 text-muted">(current)</span></h1>
                                </div>
                                <div class="col-sm-3 total-box-left">
                                    <div class="align-items-center d-flex justify-content-between mb-4">
                                        <h6 class="mb-0">Total App Users</h6>
                                    </div>
                                    <h1 class="price"><span class="counter">{{$dashboardInfo['total_app_users']}}</span></h1>
                                </div>
                        </div>
                    </div>
                        <!-- End /. statistics -->
                        <div class="card">
                            <div class="card-header position-relative">
                                <h6 class="fs-17 fw-semi-bold my-1">Recent Quote</h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-borderless text-nowrap category-list">
                                        <thead>
                                        <tr>
                                            <th>SL</th>
                                            <th>Quote</th>
                                            <th>Quote By</th>
                                            <th>Category</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($recentQuotes as $quote)
                                                <tr>
                                                    <td>{{$loop->iteration}}</td>
                                                    <td>{{strlen($quote->quote) > 50 ? substr($quote->quote, 0, 50) . '...' : $quote->quote}}</td>
                                                    <td><span class="btn btn-sm btn-primary">{{$quote->quote_by}}</span></td>
                                                    <td>{{$quote->category->title}}</td>
                                                    <td>
                                                        <a href="{{ route('admin.quote.edit', $quote->id) }}" type="button"
                                                           class="btn btn-success text-white" title="Edit">
                                                            <i class="fa-solid fa-pen"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td></td>
                                                    <td></td>
                                                    <td class="text-center">Quote not found.</td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                </div>
            </div>
            <!--/.body content-->
        </div>
        <!--/.main content-->
        @include('backend.partials.footer')
        <!--/.footer content-->
        <div class="overlay"></div>
    </div>
@endsection

{{-- Push Script --}}
@push('script')
    <!-- Include the plugin's CSS and JS: -->
    <link rel="stylesheet" href="{{asset('backend/js/popper.js')}}">
    <link rel="stylesheet" href="{{asset('backend/js/bootstrap-multiselect.js')}}">
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endpush
