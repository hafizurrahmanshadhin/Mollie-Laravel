<!-- start navbar -->
<nav class="navbar navbar-expand-lg sticky-top primary-nav">
    <div class="container">
        <a class="navbar-brand m-0" href="index.html">
            <img class="logo-dark" src="{{asset('backend/images/cdmx-logo.png')}}" alt="">
        </a>
        <div class="d-flex order-lg-2">
            <!-- start button -->
            <a href="sign-in.html" class="d-flex align-items-center justify-content-center p-0 btn-user"
                data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-custom-class="custom-tooltip"
                data-bs-title="Sign In">
                <i class="fa-solid fa-user-plus"></i>
            </a>
            <!-- end /. button -->

            <!-- start button -->
            <a href="add-listing.html" class="btn btn-primary d-none d-sm-flex fw-medium gap-2 hstack rounded-5">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                    class="bi bi-plus-circle" viewBox="0 0 16 16">
                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z" />
                    <path
                        d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z" />
                </svg>
                <div class="vr d-none d-sm-inline-block"></div>
                <span class="d-none d-sm-inline-block">Add Listing</span>
            </a>
            <!-- end /. button -->
            <!-- start navbar toggle button -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                aria-expanded="false" aria-label="Toggle navigation">
                <span id="nav-icon" class="">
                    <span></span>
                    <span></span>
                    <span></span>
                </span>
            </button>
            <!-- end /. navbar toggle button -->
        </div>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav m-auto mb-2 mb-lg-0">
                <li class="nav-item"> <a class="nav-link active" href="#"> Home </a> </li>
                <li class="nav-item"> <a class="nav-link" href="events.html"> What's On </a> </li>
                <li class="nav-item"> <a class="nav-link" href="nightlife.html"> Night Life </a> </li>
                <li class="nav-item"> <a class="nav-link" href="dining.html"> Dining </a> </li>
                <li class="nav-item"> <a class="nav-link" href="deals.html"> Deals </a> </li>
                <li class="nav-item"> <a class="nav-link" href="articles.html"> News </a> </li>
            </ul>
            <div class="d-sm-none">
                <!-- start button -->
                <a href="signin.html" class="btn btn-primary d-flex gap-2 hstack justify-content-center rounded-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-plus-circle" viewBox="0 0 16 16">
                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z" />
                        <path
                            d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z" />
                    </svg>
                    <div class="vr d-none d-sm-inline-block"></div>
                    <span>Add Listing</span>
                </a>
                <!-- end /. button -->
            </div>
        </div>
    </div>
</nav>
<!-- end /. navbar -->
