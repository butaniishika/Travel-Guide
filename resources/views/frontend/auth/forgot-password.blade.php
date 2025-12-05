@extends('layouts.plain')

@section('title', 'Forgot Password')

@section('content')

<!-- FULL PAGE CENTER -->
<div class="d-flex justify-content-center align-items-center"
     style="min-height:100vh; background:#f8f9fa;">

    <!-- CARD -->
    <div style="width: 420px; background:#fff; padding:40px; border-radius:20px;
                box-shadow:0px 6px 20px rgba(0,0,0,0.1);">

        <h2 class="text-center mb-2" style="color:#ff5e62; font-weight:700;">
            Forgot Password 🔐
        </h2>

        <p class="text-center" style="color:#777; margin-bottom:25px;">
            Enter your registered email and we will send you a reset link.
        </p>

        @if (session('status'))
            <div class="alert alert-success" style="border-radius:12px;">
                {{ session('status') }}
            </div>
        @endif

        <!-- FORM -->
        <form action="{{ route('password.email') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label" style="color:#ff5e62;">Email Address</label>
                <input type="email" name="email" class="form-control"
                       required style="padding:12px; border-radius:12px;"
                       placeholder="Enter your email">

                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button class="btn w-100"
                    style="background:#ff5e62; color:white; padding:12px; border-radius:50px; font-weight:600;">
                Send Reset Link
            </button>
        </form>

        <p class="text-center mt-4" style="font-size:14px;">
            Remember your password?  
            <a href="{{ route('login') }}" style="color:#ff5e62; font-weight:600;">
                Back to Login
            </a>
        </p>

    </div>
</div>

@endsection
