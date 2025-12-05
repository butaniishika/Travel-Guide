@extends('layouts.app')

@section('title', $destination->name)

@section('content')

<!-- HERO SECTION -->
<section class="hero-section text-center mb-5" style="padding: 30px 0; border-radius: 15px;">
    <div class="container">
        <h1 class="fw-bold" style="color:#ff5e62; font-size:40px;">{{ $destination->name }}</h1>
    </div>
</section>

<!-- DESTINATION IMAGE -->
<section class="mb-5 text-center">
    <div class="container">
        @if($destination->image && file_exists(public_path('uploads/destinations/'.$destination->image)))
            <img src="{{ asset('uploads/destinations/'.$destination->image) }}" 
                 alt="{{ $destination->name }}" 
                 class="rounded shadow" 
                 style="max-width:600px; width:100%; height:auto; object-fit:cover;">
        @else
            <p>No image available.</p>
        @endif
    </div>
</section>

<!-- DESTINATION DETAILS -->
<section class="mb-5">
    <div class="container" style="max-width:800px; margin:auto;">
        <h2 style="color:#ff5e62;font-weight:700;margin-bottom:15px;">About This Destination</h2>
        <p style="color:#555;font-size:16px;">
            {{ $destination->description ?? 'No description available for this destination.' }}
        </p>

        <p style="font-weight:600; font-size:16px; margin-top:10px;">
            <span style="color:#ff5e62;">Location:</span> {{ $destination->location ?? 'Not specified' }}
        </p>

        @if($destination->map_url)
            <div class="mt-3">
                <iframe src="{{ \App\Models\Destination::convertToEmbedUrl($destination->map_url) }}" 
                        width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        @endif
    </div>
</section>

<!-- HOTELS IN THIS DESTINATION -->
@if($destination->hotels->count() > 0)
<section class="mb-5">
    <div class="container">
        <h3 class="fw-bold mb-4" style="color:#ff5e62;">Hotels in {{ $destination->name }}</h3>
        <div class="row">
            @foreach($destination->hotels as $hotel)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100">
                        @if($hotel->image && file_exists(public_path('uploads/hotels/'.$hotel->image)))
                            <img src="{{ asset('uploads/hotels/'.$hotel->image) }}" 
                                 alt="{{ $hotel->name }}" 
                                 class="card-img-top" 
                                 style="height:180px; object-fit:cover;">
                        @else
                            <img src="https://via.placeholder.com/400x180?text=No+Image" 
                                 alt="No image available" 
                                 class="card-img-top">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title" style="color:#ff5e62;">{{ $hotel->name }}</h5>
                            <p class="card-text" style="font-size:14px; color:#555;">
                                {{ Str::limit($hotel->description, 80, '...') }}
                            </p>
                            @if($hotel->price)
                                <p style="font-size:14px; font-weight:600; color:#ff5e62;">Price: ₹{{ $hotel->price }}</p>
                            @endif
                            @if($hotel->rating)
                                <p style="margin-top:5px; font-weight:600; font-size:14px;">
                                    <span style="color:#ff5e62;">Rating:</span> 
                                    @php
                                        $fullStars = floor($hotel->rating);
                                        $halfStar = $hotel->rating - $fullStars >= 0.5 ? true : false;
                                        $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
                                    @endphp

                                    @for ($i = 0; $i < $fullStars; $i++)
                                        <span style="color:#FFD700; font-size:16px;">★</span>
                                    @endfor

                                    @if($halfStar)
                                        <span style="color:#FFD700; font-size:16px;">⯨</span>
                                    @endif

                                    @for ($i = 0; $i < $emptyStars; $i++)
                                        <span style="color:#ccc; font-size:16px;">★</span>
                                    @endfor

                                    <span style="color:#555;">({{ $hotel->rating }}/5)</span>
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- OTHER DESTINATIONS -->
@if($otherDestinations->count() > 0)
<section class="mb-5">
    <div class="container">
        <h3 class="fw-bold mb-4" style="color:#ff5e62;">Other Destinations You May Like</h3>
        <div class="row">
            @foreach($otherDestinations as $dest)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100">
                        @if($dest->image && file_exists(public_path('uploads/destinations/'.$dest->image)))
                            <img src="{{ asset('uploads/destinations/'.$dest->image) }}" 
                                alt="{{ $dest->name }}" 
                                class="card-img-top" 
                                style="height:180px; object-fit:cover;">
                        @else
                            <img src="https://via.placeholder.com/400x180?text=No+Image" 
                                alt="No image available" 
                                class="card-img-top">
                        @endif 

                        <div class="card-body">
                            <h5 class="card-title" style="color:#ff5e62;">{{ $dest->name }}</h5>
                            <p class="card-text" style="font-size:14px; color:#555;">
                                {{ Str::limit($dest->description, 80, '...') }}
                            </p>
                            <a href="{{ route('destination.view', $dest->id) }}" 
                            class="btn mt-2" 
                            style="background:#ff5e62;color:#fff;border-radius:50px;padding:5px 15px;font-weight:600;">
                            View Destination
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- BACK BUTTON -->
<section class="mb-5 text-center">
    <div class="container">
        <a href="{{ route('destinations') }}" class="btn" style="background:#ff5e62;color:#fff;border-radius:50px;padding:10px 28px;font-weight:600;">
            ← Back to Destinations
        </a>
    </div>
</section>

@endsection
