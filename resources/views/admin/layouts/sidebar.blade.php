<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <div class="sidebar-brand-wrapper d-none d-lg-flex align-items-center justify-content-center fixed-top">
        <a class="sidebar-brand brand-logo" href="{{route('admin.dashboard')}}"><img src="{{asset('backpanel/images/logo.jpg')}}" alt="logo"  class="rounded w-50 h-70 "/></a>
        <a class="sidebar-brand brand-logo-mini" href="{{route('admin.dashboard')}}"><img src="{{asset('backpanel/images/logo.jpg')}}" alt="logo"  class="rounded w-60 h-30 " /></a>
    </div>
    <ul class="nav">
        <li class="nav-item nav-category">
            <span class="nav-link">Navigation</span>
        </li>
        <li class="nav-item menu-items">
            <a class="nav-link" href="{{route('home')}}">
                      <span class="menu-icon">
                        <i class="mdi mdi-home-variant"></i>
                      </span>
                <span class="menu-title">Dashboard</span>
            </a>
        </li>
        <li class="nav-item menu-items">
                    <a class="nav-link" href="{{route('admin.category.index')}}">
                      <span class="menu-icon">
                        <i class="mdi mdi-gamepad-variant"></i>
                      </span>
                        <span class="menu-title">Game</span>
                    </a>
                </li>
            
        <li class="nav-item menu-items">
                    <a class="nav-link" href="{{route('admin.result.index')}}">
                      <span class="menu-icon">
                        <i class="mdi mdi-clipboard-flow"></i>
                      </span>
                        <span class="menu-title">Results</span>
                    </a>
                </li>
          @if(Auth::check() && Auth::user()->role == 'superAdmin')

                <li class="nav-item menu-items">
                    <a class="nav-link" href="{{route('admin.user.index')}}">
                      <span class="menu-icon">
                        <i class="mdi mdi-account-circle"></i>
                      </span>
                        <span class="menu-title">User</span>
                    </a>
                </li>
                <li class="nav-item menu-items">
                    <a class="nav-link" href="{{route('admin.advotisement.index')}}">
                      <span class="menu-icon">
                        <i class="mdi mdi-account-circle"></i>
                      </span>
                        <span class="menu-title">Advotisement</span>
                    </a>
                </li>
                <li class="nav-item menu-items">
            <a class="nav-link" href="{{route('admin.advice.index')}}">
                      <span class="menu-icon">
                        <i class="mdi mdi-adchoices"></i>
                      </span>
                <span class="menu-title">Advice</span>
            </a>
        </li>
                    <li class="nav-item menu-items">
                    <a class="nav-link" href="{{route('admin.top_advotisement.index')}}">
                      <span class="menu-icon">
                        <i class="mdi mdi-headset"></i>
                      </span>
                        <span class="menu-title">Top Advotisement</span>
                    </a>
                </li>
                  <li class="nav-item menu-items">
            <a class="nav-link" href="{{route('admin.advotise.index')}}">
                      <span class="menu-icon">
                        <i class="mdi mdi-access-point-network"></i>
                      </span>
                <span class="menu-title">Advotise</span>
            </a>
        </li>
                  <li class="nav-item menu-items">
                    <a class="nav-link" href="{{route('admin.random.index')}}">
                      <span class="menu-icon">
                        <i class="mdi mdi-clipboard-flow"></i>
                      </span>
                        <span class="menu-title">RandomData</span>
                    </a>
                </li>
                 <li class="nav-item menu-items">
            <a class="nav-link" href="{{route('admin.fullDetail.index')}}">
                      <span class="menu-icon">
                        <i class="mdi mdi-home-variant"></i>
                      </span>
                <span class="menu-title">FullData</span>
            </a>
        </li>
                <li class="nav-item menu-items">
                    <a class="nav-link" href="{{route('admin.upload.index')}}">
                      <span class="menu-icon">
                        <i class="mdi mdi-account-circle"></i>
                      </span>
                        <span class="menu-title">Import</span>
                    </a>
                </li>
        <li class="nav-item menu-items">
                    <a class="nav-link" href="{{route('admin.data.create')}}">
                      <span class="menu-icon">
                        <i class="mdi mdi-account-circle"></i>
                      </span>
                        <span class="menu-title">OldResult</span>
                    </a>
                </li>
                 @endif
                <li  class="nav-item menu-items">
                    <a class="nav-link" href="#">
                  <span class="menu-icon">
                        <i class="mdi mdi-logout"></i>
                      </span>
                        <span class="menu-title text-muted"
                            onclick="document.querySelector('#logout').submit()"
                        >Logout</span>
                    </a>
                </li>
               
    </ul>
</nav>
<form action="/logout" method="post" class="d-none" id="logout">
    @csrf
</form>
