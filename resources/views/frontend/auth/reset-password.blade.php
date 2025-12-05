@extends('layouts.plain')

@section('title', 'Reset Password')

@section('content')

<div class="d-flex justify-content-center align-items-center"
     style="min-height:100vh; background:#f8f9fa;">

    <div style="width: 420px; background:#fff; padding:40px; border-radius:20px;
                box-shadow:0px 6px 20px rgba(0,0,0,0.1);">

        <h2 class="text-center mb-2" style="color:#ff5e62; font-weight:700;">
            Reset Your Password 🔑
        </h2>

        <p class="text-center" style="color:#777; margin-bottom:25px;">
            Create a new password for your account.
        </p>

        <form action="{{ route('password.update') }}" method="POST">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <div class="mb-3">
                <label class="form-label" style="color:#ff5e62;">Email</label>
                <input type="email" name="email" class="form-control"
                       required style="padding:12px; border-radius:12px;"
                       placeholder="Enter your email">
            </div>

            <div class="mb-3">
                <label class="form-label" style="color:#ff5e62;">New Password</label>
                <input type="password" name="password" class="form-control"
                       required style="padding:12px; border-radius:12px;"
                       placeholder="New password">
            </div>

            <div class="mb-3">
                <label class="form-label" style="color:#ff5e62;">Confirm Password</label>
                <input type="password" name="password_confirmation" class="form-control"
                       required style="padding:12px; border-radius:12px;"
                       placeholder="Confirm password">
            </div>

            <button class="btn w-100"
                    style="background:#ff5e62; color:white; padding:12px; border-radius:50px; font-weight:600;">
                Reset Password
            </button>

        </form>

        <p class="text-center mt-4">
            <a href="{{ route('login') }}" style="color:#ff5e62; font-weight:600;">
                Back to Login
            </a>
        </p>

    </div>
</div>

@endsection
