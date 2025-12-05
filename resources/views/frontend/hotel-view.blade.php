@extends('layouts.app')

@section('title', $hotel->name)

@section('content')

<!-- HERO SECTION -->
<section class="hero-section text-center mb-5" style="padding: 30px 0; border-radius: 15px;">
    <div class="container">
        <h1 class="fw-bold" style="color:#ff5e62; font-size:40px;">{{ $hotel->name }}</h1>
    </div>
</section>


<!-- HOTEL IMAGE -->
<section class="mb-5 text-center">
    <div class="container">
        @if($hotel->image && file_exists(public_path('uploads/hotels/'.$hotel->image)))
            <img src="{{ asset('uploads/hotels/'.$hotel->image) }}" 
                 alt="{{ $hotel->name }}" 
                 class="rounded shadow" 
                 style="max-width:600px; width:100%; height:auto; object-fit:cover;">
        @else
            <p>No image available.</p>
        @endif
    </div>
</section>


<!-- HOTEL DETAILS -->
<section class="mb-5">
    <div class="container" style="max-width:800px; margin:auto;">
        <h2 style="color:#ff5e62;font-weight:700;margin-bottom:15px;">About This Hotel</h2>
        <p style="color:#555;font-size:16px;">
            {{ $hotel->description ?? 'No description available for this hotel.' }}
        </p>

        <!-- Price -->
        <p style="font-weight:600; font-size:16px; margin-top:10px;">
            <span style="color:#ff5e62;">Price:</span> ₹{{ $hotel->price }}
        </p>

        <!-- Rating in stars -->
        <p style="margin-top:5px; font-weight:600; font-size:16px;">
            <span style="color:#ff5e62;">Rating:</span> 
            @php
                $fullStars = floor($hotel->rating);
                $halfStar = $hotel->rating - $fullStars >= 0.5 ? true : false;
                $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
            @endphp

            @for ($i = 0; $i < $fullStars; $i++)
                <span style="color:#FFD700; font-size:20px;">★</span>
            @endfor

            @if($halfStar)
                <span style="color:#FFD700; font-size:20px;">⯨</span>
            @endif

            @for ($i = 0; $i < $emptyStars; $i++)
                <span style="color:#ccc; font-size:20px;">★</span>
            @endfor

            <span style="color:#555;">({{ $hotel->rating }}/5)</span>
        </p>
    </div>
</section>

<!-- BACK BUTTON -->
<section class="mb-5 text-center">
    <div class="container">
        <a href="{{ route('hotels') }}" class="btn" style="background:#ff5e62;color:#fff;border-radius:50px;padding:10px 28px;font-weight:600;">
            ← Back to Hotels
        </a>
    </div>
</section>

@endsection
