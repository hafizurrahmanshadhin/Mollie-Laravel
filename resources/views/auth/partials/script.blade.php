<script data-cfasync="false" src="../../../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
<script src="{{ asset('backend/plugins/jQuery/jquery.min.js') }}"></script>
<script src="{{ asset('backend/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('backend/plugins/aos/aos.min.js') }}"></script>
<script src="{{ asset('backend/plugins/macy/macy.js') }}"></script>
<script src="{{ asset('backend/plugins/simple-parallax/simpleParallax.min.js') }}"></script>
<script src="{{ asset('backend/plugins/OwlCarousel2/owl.carousel.min.js') }}"></script>
<script src="{{ asset('backend/plugins/theia-sticky-sidebar/ResizeSensor.min.js') }}"></script>
<script src="{{ asset('backend/plugins/theia-sticky-sidebar/theia-sticky-sidebar.min.js') }}"></script>
<script src="{{ asset('backend/plugins/waypoints/jquery.waypoints.min.js') }}"></script>
<script src="{{ asset('backend/plugins/counter-up/jquery.counterup.min.js') }}"></script>
<script src="{{ asset('backend/plugins/jquery-fancyfileuploader/fancy-file-uploader/jquery.ui.widget.js') }}"></script>
<script src="{{ asset('backend/plugins/jquery-fancyfileuploader/fancy-file-uploader/jquery.fileupload.js') }}">
</script>
<script src="{{ asset('backend/plugins/jquery-fancyfileuploader/fancy-file-uploader/jquery.iframe-transport.js') }}">
</script>
<script src="{{ asset('backend/plugins/jquery-fancyfileuploader/fancy-file-uploader/jquery.fancy-fileupload.js') }}">
</script>
<script src="{{ asset('backend/plugins/ion.rangeSlider/ion.rangeSlider.min.js') }}"></script>
<script src="{{ asset('backend/plugins/magnific-popup/jquery.magnific-popup.min.js') }}"></script>
<script src="{{ asset('backend/plugins/select2/select2.min.js') }}"></script>
<!-- Custom script for this template -->
<script src="{{ asset('backend/js/script.js') }}"></script>

{{-- Toaster --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<script>
    $(document).ready(function() {

        $('#WelcomePopup').modal('show');
        $('#MembsershipExpireModal').modal('show');

        toastr.options.timeOut = 1000000;
        toastr.options.positionClass = 'toast-top-right'; // Set the position to top right

        @if (Session::has('t-success'))
            toastr.options = {
                "closeButton": true,
                "progressBar": true
            };
            toastr.success("{{ session('t-success') }}");
        @endif

        @if (Session::has('t-error'))
            toastr.options = {
                "closeButton": true,
                "progressBar": true
            };
            toastr.error("{{ session('t-error') }}");
        @endif

        @if (Session::has('t-info'))
            toastr.options = {
                "closeButton": true,
                "progressBar": true
            };
            toastr.info("{{ session('t-info') }}");
        @endif

        @if (Session::has('t-warning'))
            toastr.options = {
                "closeButton": true,
                "progressBar": true
            };
            toastr.warning("{{ session('t-warning') }}");
        @endif
    });
</script>

{{-- Logout --}}
<script>
    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('#logout-btn').on('click', function(e) {
            e.preventDefault();
            $.ajax({
                type: "POST",
                url: "{{ url('/api/logout') }}",
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(data) {
                    if (data.status == true) {
                        toastr.success("Logout Successfully");
                        setTimeout(function() {
                            window.location.href = "{{ url('/') }}";
                        }, 1000); // 2000 milliseconds = 2 seconds
                    } else {
                        toastr.error("Something went wrong");
                    }
                },
                error: function(data) {
                    toastr.error(data.responseJSON.message);
                }
            });
        });
    });
</script>

{{-- Push Script --}}
@stack('script')
