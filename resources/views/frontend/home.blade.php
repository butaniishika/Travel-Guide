@extends('layouts.app')

@section('title', 'Home')

@section('content')

<!-- HERO SECTION -->
<section class="hero-section text-center shadow mt-5" style="padding: 80px 0; background: linear-gradient(135deg,#ff9a5a,#ff5e62); color: #fff; border-radius: 15px;">
    <div class="container">
        <h1 class="display-4 fw-bold">Your Journey Begins Here</h1>
        <p class="lead mt-3">Discover the best hotels and get inspired by our travel blogs around the world.</p>
        <a href="{{ route('hotels') }}" class="btn btn-lg mt-3" style="background:#fff;color:#ff5e62;border-radius:50px;padding:10px 28px;font-weight:600;">Explore Hotels</a>
    </div>
</section>

<!-- POPULAR HOTELS -->
<section class="mb-5 mt-5">
    <div class="container">
        <h2 style="color:#ff5e62;font-weight:700;margin-bottom:20px;">🏨 Popular Hotels</h2>
        <div style="display:flex;overflow-x:auto;gap:20px;padding-bottom:15px;">
            @forelse($hotels as $hotel)
                <div style="min-width:250px;flex:0 0 auto;border-radius:15px;box-shadow:0px 3px 12px rgba(255,94,98,0.2);text-align:center;transition:0.25s;">
                    <img src="{{ asset('uploads/hotels/'.$hotel->image) }}" alt="{{ $hotel->name }}" style="height:200px;width:100%;object-fit:cover;border-top-left-radius:15px;border-top-right-radius:15px;">
                    <div style="padding:10px;">
                        <h5 style="color:#ff5e62;font-weight:700;margin-bottom:5px;">{{ $hotel->name }}</h5>
                        <p style="color:#777;font-size:14px;">{{ \Illuminate\Support\Str::limit($hotel->description, 60) }}</p>

                        <!-- Rating stars -->
                        @php
                            $fullStars = floor($hotel->rating);
                            $halfStar = $hotel->rating - $fullStars >= 0.5 ? true : false;
                            $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
                        @endphp

                        <p style="margin-top:5px; color:#ff5e62; font-weight:600;">
                            Rating: 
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
                    </div>
                    <div style="padding:10px;">
                        <a href="{{ route('hotel', $hotel->id) }}" class="btn" style="width:100%;border:1px solid #ff5e62;color:#ff5e62;border-radius:50px;background:white;padding:5px 0;text-decoration:none;">View Hotel</a>
                    </div>
                </div>
            @empty
                <p>No hotels found.</p>
            @endforelse
        </div>
    </div>
</section>

<!-- LATEST BLOGS -->
<section class="mb-5 mt-5">
    <div class="container">
        <h2 style="color:#ff5e62;font-weight:700;margin-bottom:20px;">📝 Latest Blogs</h2>
        <div style="display:flex;overflow-x:auto;gap:20px;padding-bottom:15px;">
            @forelse($blogs as $blog)
                <div style="min-width:250px;flex:0 0 auto;border-radius:15px;box-shadow:0px 3px 12px rgba(255,94,98,0.2);text-align:center;transition:0.25s;">
                    <img src="{{ asset('uploads/blogs/'.$blog->image) }}" alt="{{ $blog->title }}" style="height:200px;width:100%;object-fit:cover;border-top-left-radius:15px;border-top-right-radius:15px;">
                    <div style="padding:10px;">
                        <h5 style="color:#ff5e62;font-weight:700;margin-bottom:5px;">{{ $blog->title }}</h5>
                        <p style="color:#777;font-size:14px;">{{ \Illuminate\Support\Str::limit($blog->excerpt, 60) }}</p>
                        <p style="color:#555;font-size:12px; margin-top:5px;">
                            Published by: <span style="font-weight:600; color:#ff5e62;">{{ $blog->user->name ?? 'Admin' }}</span>
                        </p>
                    </div>
                </div>
            @empty
                <p>No blogs found.</p>
            @endforelse
        </div>
    </div>
</section>


<!-- TESTIMONIALS -->
<section class="mb-5 mt-5">
    <div class="container">
        <h2 class="text-center" style="color:#ff5e62;font-weight:700;margin-bottom:20px;">What Travelers Say</h2>

        <div class="row">
            @forelse($testimonials as $testimonial)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100 text-center p-3" style="border-radius: 20px;">
                        <img src="{{ $testimonial->user->image ? asset('uploads/users/'.$testimonial->user->image) : asset('uploads/default_user.png') }}" 
                             class="rounded-circle mx-auto d-block mb-3" style="height:120px; width:120px; object-fit:cover;">
                        <h5 style="color:#ff5e62;">{{ $testimonial->name }}</h5>
                        <p style="color:#555;">{{ $testimonial->comment }}</p>
                        <small style="color:#777;">{{ $testimonial->created_at->format('d M, Y') }}</small>
                    </div>
                </div>
            @empty
                <p class="text-center">No testimonials found.</p>
            @endforelse
        </div>
    </div>
</section>


<!-- AUTO SCROLL SCRIPT -->
<script>
document.querySelectorAll('section div[style*="overflow-x:auto"]').forEach(carousel => {
    let scrollAmount = 0;
    let paused = false;
    carousel.addEventListener('mouseenter', ()=> paused=true);
    carousel.addEventListener('mouseleave', ()=> paused=false);
    function autoScroll(){
        if(!paused){
            scrollAmount += 1;
            if(scrollAmount >= carousel.scrollWidth - carousel.clientWidth) scrollAmount = 0;
            carousel.scrollLeft = scrollAmount;
        }
        requestAnimationFrame(autoScroll);
    }
    autoScroll();
});
</script>

@endsection