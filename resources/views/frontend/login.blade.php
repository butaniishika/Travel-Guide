@extends('layouts.plain')

@section('title', 'User Login')

@section('content')

<!-- CENTER LOGIN PAGE WITH ORIGINAL GRADIENT -->
<div class="d-flex flex-column justify-content-center align-items-center"
     style="min-height:100vh; background: linear-gradient(135deg,#ff9a5a,#ff5e62);">

    <!-- LOGIN CARD -->
    <div style="width: 420px; background: #fff; border-radius: 20px; padding: 40px;
                box-shadow: 0px 6px 20px rgba(0,0,0,0.15);">

        <h2 class="text-center" style="color:#ff5e62; font-weight:700;">
            Welcome Back 👋
        </h2>
        <p class="text-center" style="color:#777; margin-bottom:25px;">
            Login to explore hotels, blogs & travel experience
        </p>

        <!-- ERRORS -->
        @if ($errors->any())
            <div class="alert alert-danger" style="border-radius:10px;">
                <ul style="margin:0; padding-left:18px;">
                    @foreach ($errors->all() as $error)
                        <li style="font-size:14px;">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- LOGIN FORM -->
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- EMAIL -->
            <div class="mb-3">
                <label class="fw-semibold" style="color:#ff5e62;">Email</label>
                <input type="email" name="email" class="form-control"
                       style="padding:12px; border-radius:12px;" required>
            </div>

            <!-- PASSWORD -->
            <div class="mb-3">
                <label class="fw-semibold" style="color:#ff5e62;">Password</label>
                <input type="password" name="password" class="form-control"
                       style="padding:12px; border-radius:12px;" required>
            </div>

            <!-- REMEMBER + FORGOT -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <input type="checkbox" name="remember" id="remember">
                    <label for="remember" style="font-size:14px;">Remember Me</label>
                </div>

                <a href="{{ route('password.request') }}"
                   style="color:#ff5e62; font-size:14px; text-decoration:none;">
                    Forgot Password?
                </a>
            </div>

            <!-- LOGIN BUTTON -->
            <button class="btn w-100"
                    style="background:#ff5e62; color:#fff; border-radius:50px;
                           padding:12px; font-weight:600;">
                Login
            </button>
        </form>

        <!-- REGISTER -->
        <p class="text-center mt-4" style="font-size:14px; color:#777;">
            Don’t have an account?
            <a href="{{ route('register') }}" style="color:#ff5e62; font-weight:600;">
                Create one
            </a>
        </p>
    </div>

    <!-- BACK TO HOME -->
    <div class="text-center mt-3">
        <a href="{{ url('/') }}" 
           style="color:white; font-weight:600; text-decoration:none;">
            ← Back to Home
        </a>
    </div>

</div>

@endsection
