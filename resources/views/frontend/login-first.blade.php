@extends('layouts.app')

@section('title', 'Login Required')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height:100vh;">
    <div class="card p-4 text-center" style="width:400px; border-radius:20px; box-shadow:0 6px 20px rgba(0,0,0,0.1);">
        <h3 style="color:#ff5e62;">Login Required</h3>
        <p>You must be logged in to view testimonials.</p>
        <a href="{{ route('login') }}" class="btn" style="background:#ff5e62; color:#fff; border-radius:50px; padding:10px 20px;">Login Now</a>
    </div>
</div>
@endsection
