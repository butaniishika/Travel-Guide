@extends('layouts.admin')
@section('title', 'Add Blog')
@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-3xl font-bold mb-4">Add Blog</h1>
    <a href="{{ route('admin.blogs.index') }}" class="inline-block mb-4 bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Back to List</a>

    <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <div>
            <label class="block mb-1 font-medium">Title</label>
            <input type="text" name="title" value="{{ old('title') }}" 
                   class="border px-4 py-2 w-full rounded" required>
            @error('title')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block mb-1 font-medium">Content</label>
            <textarea name="content" class="border px-4 py-2 w-full rounded" rows="6" required>{{ old('content') }}</textarea>
            @error('content')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block mb-1 font-medium">Image</label>
            <input type="file" name="image" accept="image/*" onchange="previewImage(event)" required>
            @error('image')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
            <img id="imagePreview" class="mt-2 w-64 h-40 object-cover hidden rounded" />
        </div>

        <div class="flex space-x-2">
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Save</button>
        </div>
    </form>
</div>

<script>
function previewImage(event) {
    const input = event.target;
    const preview = document.getElementById('imagePreview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
