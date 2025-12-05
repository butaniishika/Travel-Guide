@extends('layouts.plain')

@section('title', 'User Register')

@section('content')

<!-- CENTER REGISTER PAGE -->
<div class="d-flex justify-content-center align-items-center" 
     style="min-height:100vh; background: linear-gradient(135deg,#ff9a5a,#ff5e62);">

    <!-- REGISTER CARD -->
    <div style="width: 420px; background: #fff; border-radius: 20px; padding: 40px; 
                box-shadow: 0px 6px 20px rgba(0,0,0,0.1); margin-top:40px; margin-bottom:40px;">

        <h2 class="text-center" style="color:#ff5e62; font-weight:700;">
            Create Your Account ✨
        </h2>
        <p class="text-center" style="color:#777; margin-bottom:25px;">
            Join us to explore hotels, blogs & travel experiences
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

        <!-- REGISTER FORM -->
        <form action="{{ route('register.submit') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label" style="color:#ff5e62;">Full Name</label>
                <input type="text" name="name" class="form-control" 
                    required style="padding:12px; border-radius:12px;" placeholder="Enter your name">
            </div>

            <div class="mb-3">
                <label class="form-label" style="color:#ff5e62;">Email Address</label>
                <input type="email" name="email" class="form-control" 
                    required style="padding:12px; border-radius:12px;" placeholder="Enter your email">
            </div>

            <!-- ⭐ NEW — PROFILE IMAGE FIELD -->
            <div class="mb-3">
                <label class="form-label" style="color:#ff5e62;">Profile Image</label>
                <input type="file" name="image" class="form-control"
                    style="padding:10px; border-radius:12px; background:white;">
                <small style="color:#777;">Allowed: JPG, PNG, Max 2MB</small>
            </div>

            <div class="mb-3">
                <label class="form-label" style="color:#ff5e62;">Password</label>
                <input type="password" name="password" class="form-control" 
                    required style="padding:12px; border-radius:12px;" placeholder="Choose a password">
            </div>

            <div class="mb-3">
                <label class="form-label" style="color:#ff5e62;">Confirm Password</label>
                <input type="password" name="password_confirmation" class="form-control" 
                    required style="padding:12px; border-radius:12px;" placeholder="Re-enter password">
            </div>

            <button type="submit" class="btn w-100" 
                    style="background:#ff5e62; color:white; border-radius:50px; padding:12px; font-weight:600;">
                Register
            </button>

            <p class="text-center mt-4" style="font-size:14px; color:#777;">
                Already have an account?
                <a href="{{ route('login') }}" style="color:#ff5e62; font-weight:600;">
                    Login Here
                </a>
            </p>

        </form>

    </div>
</div>

@endsection
