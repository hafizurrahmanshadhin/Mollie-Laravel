@extends('backend.layout')
{{-- Title --}}
@section('title', 'Category Type List')

{{-- Push Style --}}
@push('style')
    <link href="{{ asset('backend/plugins/DataTable/css/jquery.dataTables.min.css') }}">
    <link href="{{ asset('backend/plugins/DataTable/css/buttons.dataTables.min.css') }}">
    <link href="https://unpkg.com/gijgo@1.9.14/css/gijgo.min.css" rel="stylesheet" type="text/css" />
    <link href="{{ asset('backend/css/filter-modal.css') }}" rel="stylesheet" />
    <style>
        .avatar-img{
            box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;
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
                                Category Type List
                            </h6>
                            <button class="btn btn-primary float-end btn-sm" data-bs-toggle="modal" data-bs-target="#category-type-create">Add New</button>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="data-table" class="table table-borderless text-nowrap category-list">
                                    <thead>
                                        <tr>
                                            <th>
                                                SL
                                            </th>
                                            <th>
                                                Title
                                            </th>
                                            <th>
                                                Status
                                            </th>
                                            <th class="text-end">
                                                Action
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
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



        {{--category type create modal --}}
        <div class="modal fade" id="category-type-create" tabindex="-1" aria-labelledby="category-create-modal" aria-hidden="true">
            <div class="modal-dialog">
                <form class="modal-content" id="category-form" action="{{route('admin.category-type.store')}}" method="POST"> @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="category-create-modal">Create Category Type</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="w-100">
                            <label for="title"
                                   class="required">
                                Title
                            </label>
                            <div class="w-100">
                                <input type="text" name="title" class="form-control"
                                       id="title" placeholder="Enter Meme Title" value="">
                                <span class="text-danger" style="display: none;margin-top: 4px" id="title-error" role="alert"></span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>

        {{--Category type edit modal --}}
        <div class="modal fade" id="category-type-edit" tabindex="-1" aria-labelledby="category-edit" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="category-edit">Update Category Type</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="w-100">
                            <label for="title"
                                   class="required">
                                Title
                            </label>
                            <div class="w-100">
                                <input type="text" name="title" class="form-control"
                                       id="edit_title" placeholder="Enter Meme Title" value="">
                                <input id="category-type-edit-id" type="hidden">
                                <span class="text-danger" style="display: none;margin-top: 4px" id="edit-title-error" role="alert"></span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" id="edit-submit">Submit</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

{{-- Push Script --}}
@push('script')
    {{-- Datatable --}}
    <script type="text/javascript" src="{{ asset('backend/plugins/DataTable/js/jquery.dataTables.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('backend/plugins/DataTable/js/dataTables.bootstrap5.min.js') }}"
        type="text/javascript"></script>
    <script type="text/javascript" src="{{ asset('backend/plugins/DataTable/js/dataTables.buttons.min.js') }}"
        type="text/javascript"></script>
    <script type="text/javascript" src="{{ asset('backend/plugins/DataTable/js/buttons.flash.min.js') }}"
        type="text/javascript"></script>
    <script type="text/javascript" src="{{ asset('backend/plugins/DataTable/js/jszip.min.js') }}" type="text/javascript">
    </script>
    <script type="text/javascript" src="{{ asset('backend/plugins/DataTable/js/pdfmake.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('backend/plugins/DataTable/js/vfs_fonts.js') }}"></script>
    <script type="text/javascript" src="{{ asset('backend/plugins/DataTable/js/buttons.html5.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('backend/plugins/DataTable/js/buttons.print.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('backend/plugins/DataTable/js/dataTables.responsive.min.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/gijgo@1.9.14/js/gijgo.min.js" type="text/javascript"></script>

    <script>
        $(document).ready(function() {
            var searchable = [];
            var selectable = [];
            $.ajaxSetup({
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                }
            });
            let dTable = $('#data-table').DataTable({
                order: [],
                lengthMenu: [
                    [25, 50, 100, 200, 500, -1],
                    [25, 50, 100, 200, 500, "All"]
                ],
                processing: true,
                responsive: true,
                serverSide: true,

                language: {
                    processing: '<i class="ace-icon d-none fa fa-spinner fa-spin orange bigger-500" style="font-size:60px;margin-top:50px;"></i>'
                },

                scroller: {
                    loadingIndicator: false
                },
                pagingType: "full_numbers",
                dom: "<'row'<'col-sm-2'l><'col-sm-7 text-center'B><'col-sm-3'f>>tipr",
                ajax: {
                    url: "{{ route('admin.category-type.index') }}",
                    type: "get",
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'title',
                        name: 'title',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'status',
                        name: 'status',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'action',
                        name: 'action',
                        class:'text-end',
                        orderable: false,
                        searchable: false
                    },

                ],
            });

            dTable.buttons().container().appendTo('#file_exports');

            new DataTable('#example', {
                responsive: true,
                processing: true,
                serverSide: true,
            });
        });

        // delete Confirm
        function showDeleteConfirm(id) {
            event.preventDefault();
            Swal.fire({
                title: 'Are you sure you want to delete this record?',
                text: 'If you delete this, it will be gone forever.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!',
            }).then((result) => {
                if (result.isConfirmed) {
                    deleteItem(id);
                }
            });
        }


        // Delete Button
        function deleteItem(id) {
            var url = '{{ route('admin.category-type.destroy', ':id') }}';
            $.ajax({
                type: "DELETE",
                url: url.replace(':id', id),
                headers: {
                    'X-CSRF-TOKEN': "{{csrf_token()}}"
                },
                success: function(resp) {
                    toastr.success(resp.message);
                    $('#data-table').DataTable().ajax.reload();
                }, // success end
                error: function(error) {
                    toastr.error(error.responseJSON.message);
                } // Error
            })
        }


        // Status Change
        function statusChange(id) {
            var url = '{{ route('admin.category-type.status', ':id') }}';
            $.ajax({
                type: "POST",
                headers: {
                    'X-CSRF-TOKEN': "{{csrf_token()}}"
                },
                url: url.replace(':id', id),
                success: function(resp) {
                    // Reloade DataTable
                    $('#data-table').DataTable().ajax.reload();
                    toastr.success(resp.message);
                }, // success end
                error: function(error) {
                    toastr.error(error.responseJSON.message);
                } // Error
            })
        }
    </script>

    <script>
        $(document).ready(function() {
            $('#category-form').on('submit', function(event) {
                event.preventDefault();
                $("#title-error").hide()
                $("#title-error").text('')
                $.ajax({
                    url: $(this).attr('action'),
                    method: $(this).attr('method'),
                    data: $(this).serialize(),
                    success: function(response) {
                        // Handle success response
                       toastr.success('Category type created successfully.')
                        $('#category-type-create').modal('hide')
                        $('#category-form')[0].reset();
                        $('#data-table').DataTable().ajax.reload()
                    },
                    error: function(xhr) {
                        $("#title-error").show()
                        $("#title-error").text(xhr.responseJSON.message)
                    }
                });
            });
        });

        function showEditModal(id,title){
            $("#edit_title").val(title)
            $("#category-type-edit").modal('show')
            $("#category-type-edit-id").val(id)
        }

        $("#edit-submit").click(function (){
            $("#edit-title-error").hide()
            $("#edit-title-error").text('')
            var url = '{{ route('admin.category-type.update', ':id') }}';
            $.ajax({
                url: url.replace(':id', $("#category-type-edit-id").val()),
                method: "PATCH",
                headers: {
                    'X-CSRF-TOKEN': "{{csrf_token()}}"
                },
                data: {
                    title: $("#edit_title").val()
                },
                success: function(response) {
                    // Handle success response
                    toastr.success('Category type updated successfully.')
                    $('#category-type-edit').modal('hide')
                    $("#edit_title").val('')
                    $('#data-table').DataTable().ajax.reload()
                },
                error: function(xhr) {
                    $("#edit-title-error").show()
                    $("#edit-title-error").text(xhr.responseJSON.message)
                }
            });
        })
    </script>

@endpush
