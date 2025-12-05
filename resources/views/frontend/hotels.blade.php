@extends('layouts.app')

@section('title', 'Hotels')

@section('content')

<!-- HERO SECTION -->
<section class="hero-section text-center mb-4" style="padding: 30px 0; border-radius: 15px;">
    <div class="container">
        <h1 class="fw-bold" style="color:#ff5e62; font-size:40px;">Our Hotels</h1>
        <p style="color:#555; font-size:18px;">Browse and book from our curated list of hotels</p>
    </div>
</section>

<!-- SEARCH & FILTER FORM -->
<section class="mb-4">
    <div class="container">
        <form method="GET" action="{{ route('hotels') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label for="search" class="form-label">Hotel Name</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}" class="form-control" placeholder="Search by name">
            </div>
            <div class="col-md-2">
                <label for="min_price" class="form-label">Min Price</label>
                <input type="number" name="min_price" id="min_price" value="{{ request('min_price') }}" class="form-control" placeholder="₹">
            </div>
            <div class="col-md-2">
                <label for="max_price" class="form-label">Max Price</label>
                <input type="number" name="max_price" id="max_price" value="{{ request('max_price') }}" class="form-control" placeholder="₹">
            </div>
            <div class="col-md-2">
                <label for="min_rating" class="form-label">Min Rating</label>
                <select name="min_rating" id="min_rating" class="form-select">
                    <option value="">Any</option>
                    @for ($i=1; $i<=5; $i++)
                        <option value="{{ $i }}" {{ request('min_rating') == $i ? 'selected' : '' }}>{{ $i }}★ & up</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100" style="background:#ff5e62;border:none;">Filter Hotels</button>
            </div>
        </form>
    </div>
</section>

<!-- HOTELS LISTING -->
<section class="mb-5">
    <div class="container">
        <div class="row">
            @forelse($hotels as $hotel)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100">
                        @if($hotel->image && file_exists(public_path('uploads/hotels/'.$hotel->image)))
                            <img src="{{ asset('uploads/hotels/'.$hotel->image) }}" 
                                 alt="{{ $hotel->name }}" 
                                 class="card-img-top" 
                                 style="height:200px; object-fit:cover;">
                        @else
                            <img src="https://via.placeholder.com/400x200?text=No+Image" 
                                 alt="No image available" 
                                 class="card-img-top">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title" style="color:#ff5e62;">{{ $hotel->name }}</h5>
                            <p class="card-text" style="font-size:14px; color:#555;">
                                {{ Str::limit($hotel->description, 100, '...') }}
                            </p>
                            <p style="font-weight:600; font-size:14px;">
                                <span style="color:#ff5e62;">Price:</span> ₹{{ $hotel->price }}
                            </p>
                            <p style="font-size:14px; margin-bottom:0;">
                                @php
                                    $fullStars = floor($hotel->rating);
                                    $halfStar = $hotel->rating - $fullStars >= 0.5 ? true : false;
                                    $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
                                @endphp
                                @for ($i = 0; $i < $fullStars; $i++)
                                    <span style="color:#FFD700;">★</span>
                                @endfor
                                @if($halfStar)
                                    <span style="color:#FFD700;">⯨</span>
                                @endif
                                @for ($i = 0; $i < $emptyStars; $i++)
                                    <span style="color:#ccc;">★</span>
                                @endfor
                                <span style="color:#555;">({{ $hotel->rating }}/5)</span>
                            </p>
                            <a href="{{ route('hotel', $hotel->id) }}" 
                               class="btn mt-2" 
                               style="background:#ff5e62;color:#fff;border-radius:50px;padding:5px 20px;font-weight:600;">
                               View Hotel
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center" style="color:#555;">No hotels found with these filters.</p>
            @endforelse
        </div>

        <!-- PAGINATION -->
        <div class="d-flex justify-content-center mt-4">
            {{ $hotels->links('pagination::bootstrap-5') }}
        </div>

    </div>
</section>

@endsection
