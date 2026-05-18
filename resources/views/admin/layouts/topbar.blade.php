<!-- Navbar -->
<nav class="navbar p-0 fixed-top d-flex flex-row">
    <div class="navbar-brand-wrapper d-flex d-lg-none align-items-center justify-content-center">
        <a class="navbar-brand brand-logo-mini" href="{{route('admin.dashboard')}}"><img src="{{asset('backpanel/images/logo.jpg')}}" alt="logo" /></a>
    </div>
    <div class="navbar-menu-wrapper flex-grow d-flex align-items-stretch">
        <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
            <span class="mdi mdi-menu"></span>
        </button>
        <ul class="navbar-nav w-100 justify-content-center">
            <h3 class="text-center">
                Real Satta
            </h3>
        </ul>
        <ul class="navbar-nav ">

{{--            <li class="nav-item dropdown d-none d-lg-block">--}}
{{--                <a class="nav-link btn btn-success create-new-button" id="createbuttonDropdown" data-toggle="dropdown" aria-expanded="false" href="#">+ Create New Project</a>--}}
{{--                <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list" aria-labelledby="createbuttonDropdown">--}}
{{--                    <h6 class="p-3 mb-0">Projects</h6>--}}
{{--                    <div class="dropdown-divider"></div>--}}
{{--                    <div class="dropdown-divider"></div>--}}
{{--                    <p class="p-3 mb-0 text-center">See all projects</p>--}}
{{--                </div>--}}
{{--            </li>--}}
        </ul>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
            <span class="mdi mdi-format-line-spacing"></span>
        </button>
    </div>
</nav>
<!-- End Navbar -->
