@extends('layouts.app')

@section('title', 'Testimonials')

@section('content')
<div class="container py-5">
    <h1 class="mb-4 text-center" style="color:#ff5e62;">User Testimonials</h1>

    @auth
        <div class="mb-4 text-end">
            <a href="{{ route('testimonial.create') }}" class="btn" 
               style="background:#ff5e62; color:#fff; border-radius:50px; padding:8px 25px;">
                Submit Your Testimonial
            </a>
        </div>
    @endauth

    @if($testimonials->count() > 0)
        <div class="row">
            @foreach($testimonials as $testimonial)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 text-center p-3" 
                         style="border-radius:20px; 
                                box-shadow: 0 8px 20px rgba(255,94,98,0.4); 
                                transition: transform 0.3s;">
                        <div class="d-flex justify-content-center mb-3">
                            <img src="{{ $testimonial->image ? asset('uploads/users/'.$testimonial->image) : asset('uploads/default_user.png') }}" 
                                 class="rounded-circle" style="width:120px; height:120px; object-fit:cover;">
                        </div>
                        <h5 style="color:#ff5e62; font-weight:600;">{{ $testimonial->name }}</h5>
                        <p style="color:#555;">{{ $testimonial->comment }}</p>
                        <small style="color:#777;">{{ $testimonial->created_at->format('d M, Y') }}</small>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $testimonials->links('vendor.pagination.bootstrap-5') }}
        </div>
    @else
        <p class="text-center">No testimonials found.</p>
    @endif
</div>

<style>
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(255,94,98,0.5);
    }
</style>
@endsection
