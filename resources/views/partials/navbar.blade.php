<nav class="navbar navbar-expand-lg">
    <div class="container">

        <!-- Logo -->
        <a class="navbar-brand fw-bold" href="{{ route('home') }}" style="color:#ff5e62;font-size:1.5rem;">
            <img src="{{ asset('uploads/travel_guide.png') }}" 
                 alt="Travel Guide"
                 style="height:55px; object-fit:contain; margin-right:8px;">
            TravelGuide
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto align-items-center">

                <li class="nav-item">
                    <a class="custom-nav-link nav-link" href="{{ route('home') }}">Home</a>
                </li>

                <li class="nav-item">
                    <a class="custom-nav-link nav-link" href="{{ route('destinations') }}">Destinations</a>
                </li>

                <li class="nav-item">
                    <a class="custom-nav-link nav-link" href="{{ route('hotels') }}">Hotels</a>
                </li>

                <li class="nav-item">
                    <a class="custom-nav-link nav-link" href="{{ route('testimonials') }}">Testimonials</a>
                </li>

                <li class="nav-item">
                    <a class="custom-nav-link nav-link" href="{{ route('frontend.blogs') }}">Blogs</a>
                </li>

                <!-- Authentication -->
                @guest
                    <li class="nav-item">
                        <a class="custom-nav-link nav-link" href="{{ route('login') }}">Login</a>
                    </li>
                @else
                    <!-- User Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle custom-nav-link d-flex align-items-center" 
                        href="#" role="button" data-bs-toggle="dropdown">

                            <!-- User Profile Image -->
                            <img src="{{ Auth::user()->image ? asset('uploads/users/' . Auth::user()->image) : asset('uploads/default_user.png') }}" 
                                alt="Profile" 
                                style="width:35px; height:35px; object-fit:cover; border-radius:50%; margin-right:8px;">

                            {{ Auth::user()->name }}
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end">
                            <li class="fw-bold text-center">
                                <img src="{{ Auth::user()->image ? asset('uploads/users/' . Auth::user()->image) : asset('uploads/default_user.png') }}" 
                                    alt="Profile" 
                                    style="width:60px; height:60px; object-fit:cover; border-radius:50%; margin:10px auto; display:block;">
                                {{ Auth::user()->name }}
                            </li>

                            @if(Auth::user()->role === 'admin')
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.dashboard') }}">Admin Dashboard</a>
                                </li>
                            @else
                                <li>
                                    <a class="dropdown-item" href="{{ route('profile.show') }}">Profile</a>
                                </li>
                            @endif

                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item text-danger">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endguest


            </ul>
        </div>
    </div>
</nav>
