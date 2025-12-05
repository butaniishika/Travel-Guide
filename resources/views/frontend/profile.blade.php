@extends('layouts.app')

@section('title', 'My Profile')

@section('content')

<div class="d-flex justify-content-center align-items-center" style="min-height:100vh;">
    <div class="card p-4" style="width: 500px; border-radius: 20px; box-shadow: 0 6px 20px rgba(0,0,0,0.1);">
        <h2 class="text-center mb-3" style="color:#ff5e62; font-weight:700;">My Profile</h2>

        @if(session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        <!-- Profile Update Form -->
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <!-- Profile Image Preview -->
            <div class="mb-3 text-center">
                <img id="profilePreview" src="{{ $user->image ? asset('uploads/users/' . $user->image) : asset('uploads/users/default.png') }}" alt="Profile Image" class="rounded-circle" 
                     style="width:120px; height:120px; object-fit:cover; margin-bottom:10px;">
            </div>

            <!-- Image Upload -->
            <div class="mb-3">
                <label class="form-label">Profile Image</label>
                <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(event)">
                @error('image')
                    <span class="text-danger" style="font-size:14px;">{{ $message }}</span>
                @enderror
            </div>

            <!-- Name -->
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                @error('name')
                    <span class="text-danger" style="font-size:14px;">{{ $message }}</span>
                @enderror
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                @error('email')
                    <span class="text-danger" style="font-size:14px;">{{ $message }}</span>
                @enderror
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn w-100" style="background:#ff5e62; color:white; border-radius:50px; padding:12px; font-weight:600;">
                Update Profile
            </button>
        </form>

        <!-- Delete Account -->
        <form action="{{ route('profile.destroy') }}" method="POST" class="mt-3">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger w-100" onclick="return confirm('Are you sure you want to delete your account?');">
                Delete Account
            </button>
        </form>
    </div>
</div>

<!-- Image Preview Script -->
<script>
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function(){
        const output = document.getElementById('profilePreview');
        output.src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>

@endsection
