@extends('layouts.admin')
@section('title', 'Edit Blog')
@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-3xl font-bold mb-4">Edit Blog</h1>

    <form action="{{ route('admin.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block mb-1 font-medium">Title</label>
            <input type="text" name="title" value="{{ old('title', $blog->title) }}" 
                   class="border px-4 py-2 w-full rounded" required>
            @error('title')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block mb-1 font-medium">Content</label>
            <textarea name="content" class="border px-4 py-2 w-full rounded" rows="6" required>{{ old('content', $blog->content) }}</textarea>
            @error('content')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block mb-1 font-medium">Image</label>
            <input type="file" name="image" accept="image/*" onchange="previewImage(event)">
            @error('image')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
            @if($blog->image)
                <img id="imagePreview" src="{{ asset('uploads/blogs/' . $blog->image) }}" class="mt-2 w-64 h-40 object-cover rounded" />
            @else
                <img id="imagePreview" class="mt-2 w-64 h-40 object-cover hidden rounded" />
            @endif

        </div>

        <div class="flex space-x-2">
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>
            <a href="{{ route('admin.blogs.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Cancel</a>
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
