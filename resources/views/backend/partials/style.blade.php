
<!-- Global Styles(used by all pages) -->
<link href="{{ asset('backend/dashboard/assets/plugins/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ asset('backend/dashboard/assets/plugins/metisMenu/metisMenu.min.css') }}" rel="stylesheet">
<link href="{{ asset('backend/dashboard/assets/plugins/fontawesome/css/all.min.css') }}" rel="stylesheet">
<!-- Third party Styles(used by this page) -->
<link href="{{ asset('backend/dashboard/assets/plugins/toastr/toastr.css') }}" rel="stylesheet">
<link href="{{ asset('backend/dashboard/assets/plugins/datatables/dataTables.bootstrap5.min.css') }}" rel="stylesheet">
<!-- App css -->
<link href="{{ asset('backend/dashboard/assets/dist/css/app.min.css') }}" rel="stylesheet">
<!-- Start Your Custom Style Now -->
<link href="{{ asset('backend/dashboard/assets/dist/css/style.css') }}" rel="stylesheet">

<style>

    h1,h2,h3,h4,h5,h6,p,span,a, td, label,button,.col-form-label, input, select,{
        font-size: 14px !important;
    }

    .sidebar-nav ul li a,
    #data-table td,
    .col-form-label,
    .form-control,
    .table td{
        font-size: 14px !important;
    }



    .sidebar-nav ul li a:hover svg path {
        fill: var(--bs-primary) !important;
    }

    .sidebar-nav ul li a svg path {
        transition: all .2s ease-in-out;
    }

    .sidebar-header .sidebar-brand .sidebar-brand_icon {
        height: 70px !important;
        object-fit: fill !important;
        width: 100% !important;
    }
</style>

@stack('style')
