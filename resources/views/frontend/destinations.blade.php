@extends('layouts.app')

@section('title', 'Destinations')

@section('content')

<!-- HERO SECTION -->
<section class="hero-section text-center mb-4" style="padding: 30px 0; border-radius: 15px;">
    <div class="container">
        <h1 class="fw-bold" style="color:#ff5e62; font-size:40px;">Our Destinations</h1>
        <p style="color:#555; font-size:18px;">Explore and plan your trip to our curated destinations</p>
    </div>
</section>

<!-- SEARCH & FILTER FORM -->
<section class="mb-4">
    <div class="container">
        <form method="GET" action="{{ route('destinations') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label for="search" class="form-label">Destination Name</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}" class="form-control" placeholder="Search by name">
            </div>
            <div class="col-md-4">
                <label for="category_id" class="form-label">Category</label>
                <select name="category_id" id="category_id" class="form-select">
                    <option value="">All Categories</option>
                    @foreach(\App\Models\Category::all() as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100" style="background:#ff5e62;border:none;">Filter Destinations</button>
            </div>
        </form>
    </div>
</section>

<!-- DESTINATIONS LISTING -->
<section class="mb-5">
    <div class="container">
        <div class="row">
            @forelse($destinations as $destination)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100">
                        @if($destination->image && file_exists(public_path('uploads/destinations/'.$destination->image)))
                            <img src="{{ asset('uploads/destinations/'.$destination->image) }}" 
                                 alt="{{ $destination->name }}" 
                                 class="card-img-top" 
                                 style="height:200px; object-fit:cover;">
                        @else
                            <img src="https://via.placeholder.com/400x200?text=No+Image" 
                                 alt="No image available" 
                                 class="card-img-top">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title" style="color:#ff5e62;">{{ $destination->name }}</h5>
                            <p class="card-text" style="font-size:14px; color:#555;">
                                {{ Str::limit($destination->description, 100, '...') }}
                            </p>

                            <p style="font-size:14px; margin-bottom:0;">
                                <span style="color:#ff5e62;">Location:</span> {{ $destination->location }}
                            </p>
                            <a href="{{ route('destination.view', $destination->id) }}" 
                               class="btn mt-2" 
                               style="background:#ff5e62;color:#fff;border-radius:50px;padding:5px 20px;font-weight:600;">
                               View Destination
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center" style="color:#555;">No destinations found with these filters.</p>
            @endforelse
        </div>

        <!-- PAGINATION & Summary -->
        @if ($destinations->total() > 0)
            <div class="d-flex justify-content-between align-items-center mb-2 mt-4">
                <p style="color:#555; font-size:14px; margin:0;">
                    Showing {{ $destinations->firstItem() }} to {{ $destinations->lastItem() }} of {{ $destinations->total() }} results
                </p>
            </div>
        @endif
        <div class="d-flex justify-content-center">
            {{ $destinations->links('vendor.pagination.bootstrap-5') }}
        </div>

    </div>
</section>

@endsection
