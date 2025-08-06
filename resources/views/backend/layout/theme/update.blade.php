@extends('backend.layout')
{{-- Title --}}
@section('title', 'Update Theme')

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
                                Update Theme
                            </h6>
                            <a href="{{ route('admin.theme.index') }}" class="btn btn-primary float-end btn-sm">View All</a>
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
                                    <form action="{{ route('admin.theme.update',$theme->id) }}" method="POST"
                                          enctype="multipart/form-data"> @csrf @method('PATCH')
                                        <div class="mb-3 row">
                                            <label for="applicationTitle"
                                                   class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14 required">
                                                Title
                                            </label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input type="text" name="title" class="form-control"
                                                       id="applicationTitle" placeholder="Enter Title" value="{{ old('title',$theme->title) }}">
                                                @error('title')
                                                <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="mb-3 row">
                                            <label for="type"
                                                   class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14 required">
                                                Type
                                            </label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <select name="type" id="type" class="form-select">
                                                    <option @if(old('type',$theme->type) === 'image') selected @endif value="image">Image</option>
                                                    <option @if(old('type',$theme->type) === 'video') selected @endif value="video">Video</option>
                                                </select>
                                                @error('type')
                                                <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="mb-3 row" id="image-section">
                                            <label for="image" class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14 required">
                                                Image
                                            </label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input name="image" class="fileUp fileup-sm dropify"
                                                       type="file" id="image" accept=".jpg, .png,.svg, image/jpeg, image/png, image/gif" data-default-file="{{asset($theme->image)}}">
                                                @error('image')
                                                <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                                <div class="mt-1 text-primary small">
                                                    Recommended to (jpg, jpeg, png, gif, svg).
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mb-3 row" id="video-section" style="display:none;">
                                            <label for="image" class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14 required">
                                                Video
                                            </label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input name="video" class="fileUp fileup-sm dropify"
                                                       type="file" id="video"  accept=".mp4,.avi,.mov,.wmv,.mpeg,.webm,.ogg,.ogx,.oga,.ogv" data-default-file="{{asset($theme->video)}}"/>
                                                @error('video')
                                                <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                                <div class="mt-1 text-primary small">
                                                    Recommended to (mp4,avi,mov,wmv,mpeg,webm,ogg,ogx,oga,ogv).
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mb-3 row">
                                            <label for="is_premium"
                                                   class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14 required">
                                                Is Premium
                                            </label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <select name="is_premium" id="is_premium" class="form-select">
                                                    <option @if(old('is_premium',$theme->is_premium) === '1') selected @endif value="1">Yes</option>
                                                    <option @if(old('is_premium',$theme->is_premium) === '0') selected @endif value="0">No</option>
                                                </select>
                                                @error('is_premium')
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

        function checkType(value,isFirst=false){
            if(value === 'video'){
                $("#video-section").show()
                $("#image-section").hide()
            }else {
                $("#video-section").hide()
                $("#image-section").show()
            }
            if(isFirst === false){
                $('.dropify-clear').trigger('click');
            }

        }
        checkType("{{$theme->type}}",true)

        $("#type").on('change',function (){
            checkType($(this).val())
        })
    </script>
@endpush
