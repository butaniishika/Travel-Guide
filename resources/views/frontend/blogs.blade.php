@extends('layouts.app')

@section('title', 'Blogs')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 style="color:#ff5e62;">Travel Blogs</h1>

        @auth
            <a href="{{ route('frontend.publish-blog') }}" class="btn" 
               style="background:#ff5e62;color:#fff;border-radius:50px;padding:8px 20px;">
               Publish a Blog
            </a>
        @endauth
    </div>

    <div class="row">
        @forelse($blogs as $blog)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    @if($blog->image && file_exists(public_path('uploads/blogs/'.$blog->image)))
                        <img src="{{ asset('uploads/blogs/'.$blog->image) }}" class="card-img-top" style="height:200px; object-fit:cover;">
                    @else
                        <img src="https://via.placeholder.com/400x200?text=No+Image" class="card-img-top">
                    @endif

                    <div class="card-body">
                        <h5 class="card-title" style="color:#ff5e62;">{{ $blog->title }}</h5>
                        <p class="card-text" style="color:#555;">{{ Str::limit($blog->content, 100, '...') }}</p>
                        <p style="font-size:12px; color:#777;">
                            <span style="color:#ff5e62;">Published by:</span> {{ $blog->user->name ?? 'Admin' }} <br>
                            <span style="color:#ff5e62;">Date:</span> {{ $blog->created_at->format('d M, Y') }}
                        </p>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center">No blogs found.</p>
        @endforelse
    </div>

    <!-- Pagination -->
    @if ($blogs->total() > 0)
        <div class="d-flex justify-content-center mt-4">
            {{ $blogs->links('vendor.pagination.bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
