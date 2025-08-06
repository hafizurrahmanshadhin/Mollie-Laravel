@extends('backend.layout')
{{-- Title --}}
@section('title', 'Update Category')

{{-- Push Style --}}
@push('style')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.min.css">
    <style>
        .dropify-wrapper .dropify-message p {
            font-size: initial;
        }
        #image-preview-container {
            display: flex !important;
            gap: 10px;
            margin-bottom: 10px;
            flex-wrap: wrap !important;
        }
        #image-preview-container img{
            width: 100px;
            height: 100px;
        }
    </style>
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
                    <!-- End /. statistics -->
                    <div class="card">
                        <div class="card-header position-relative d-flex justify-content-between">
                            <h6 class="fs-17 fw-semi-bold my-1">
                                Update Category
                            </h6>
                            <a href="{{ route('admin.category.index') }}" class="btn btn-primary float-end btn-sm">View All</a>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-xl-12 col-xxl-12">
                                    @if ($errors->any())
                                        <div class="alert alert-danger">
                                            <ul>
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                    <form action="{{ route('admin.quote.update',$quote->id) }}" method="POST"
                                          enctype="multipart/form-data"> @csrf @method('patch')
                                        <div class="mb-3 row">
                                            <label for="applicationTitle"
                                                   class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14 required">
                                                Quote
                                            </label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <textarea type="text" name="quote" class="form-control"
                                                          id="applicationTitle" placeholder="Enter Title">{{ old('quote',$quote->quote) }}</textarea>
                                                @error('quote')
                                                <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="mb-3 row">
                                            <label for="quote_by" class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14">
                                                Quote By
                                            </label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input name="quote_by" class="form-control"
                                                       type="text" id="quote_by" value="{{old('quote_by',$quote->quote_by)}}">
                                                @error('quote_by')
                                                <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="mb-3 row">
                                            <label for="category_type"
                                                   class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14 required">
                                                Category Type
                                            </label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <select name="category_type" id="category_type" class="form-select">
                                                    <option value="">Select category type</option>
                                                    @foreach($categoryTypes as $categoryType)
                                                        <option @if(old('category_type',$quote->category->categoryType->id) === $categoryType->id) selected @endif value="{{$categoryType->id}}">{{$categoryType->title}}</option>
                                                    @endforeach
                                                </select>
                                                @error('category_type')
                                                <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="mb-3 row" id="category_section" style="display: none">
                                            <label for="category"
                                                   class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14 required">
                                                Category
                                            </label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <select name="category" id="category" class="form-select">
                                                    <option value="">Select Category</option>
                                                </select>
                                                @error('category')
                                                <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="row mt-4">
                                            <div class="col-sm-12 text-center">
                                                <button type="submit" class="btn btn-primary fw-semi-bold">Submit</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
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
    </div>
@endsection

{{-- Push Script --}}
@push('script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    {{-- Dropify --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.dropify').dropify();
        });
    </script>

    <script>
        $(document).ready(function() {
            var categorySelect = $('#category');
            var categorySection = $("#category_section");
            var categoryType = $('#category_type')
            //initFirst time
            fetchCategory(categoryType.val(),"{{$quote->category_id}}")
            categoryType.on('change', function() {
                var categoryTypeId = $(this).val();
                fetchCategory(categoryTypeId)
            });

            function fetchCategory(categoryTypeId,selectedCategory = null){
                if(categoryTypeId) {
                    $.ajax({
                        url: '{{ route("admin.quote.category", ":id") }}'.replace(':id', categoryTypeId),
                        type: 'GET',
                        headers: {
                            'X-CSRF-TOKEN': "{{csrf_token()}}"
                        },
                        dataType: 'json',
                        success: function(data) {
                            if(data.length < 1){
                                toastr.error('No category found for this category type. Please Choose different')
                                categorySection.hide()
                                return false;
                            }
                            categorySection.show()
                            categorySelect.empty();
                            categorySelect.append('<option value="">Select Category</option>');
                            $.each(data, function(key, category) {
                                categorySelect.append('<option value="'+ category.id +'" '+ (category.id == selectedCategory ? 'selected' : '') +'>'+ category.title +'</option>');
                            });
                        },
                        error: function() {
                            toastr.error('Unable to load categories.')
                        }
                    });
                } else {
                    categorySection.hide()
                    categorySelect.empty();
                    categorySelect.append('<option value="">Select Category</option>');
                }
            }
        });

    </script>
@endpush
