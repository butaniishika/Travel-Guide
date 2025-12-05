@extends('layouts.app')

@section('title', 'Submit Testimonial')

@section('content')
<div class="container py-5">
    <h1 class="mb-4" style="color:#ff5e62;">Submit Your Testimonial</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('testimonial.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Your Comment</label>
            <textarea name="comment" rows="5" class="form-control" required>{{ old('comment') }}</textarea>
            @error('comment')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn" style="background:#ff5e62;color:#fff;border-radius:50px;padding:8px 25px;">
            Submit
        </button>
    </form>
</div>
@endsection
