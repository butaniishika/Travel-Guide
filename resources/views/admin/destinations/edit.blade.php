@extends('layouts.admin')
@section('title', 'Edit Destination')

@section('content')
<div class="container mx-auto py-8">

    <h1 class="text-3xl font-bold mb-4">Edit Destination</h1>

    <form action="{{ route('admin.destinations.update', $destination->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block mb-1">Name</label>
            <input type="text" name="name" value="{{ $destination->name }}" class="border px-4 py-2 w-full" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Category</label>
            <select name="category_id" class="border px-4 py-2 w-full" required>
                @foreach($categories as $category)
                <option value="{{ $category->id }}" 
                    {{ $category->id == $destination->category_id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Description</label>
            <textarea name="description" class="border px-4 py-2 w-full" required>{{ $destination->description }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Location</label>
            <input type="text" name="location" value="{{ $destination->location }}" 
                   class="border px-4 py-2 w-full" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Google Map URL</label>
            <input type="url" name="map_url" value="{{ $destination->map_url }}" 
                   class="border px-4 py-2 w-full">
        </div>

        <div class="mb-4">
            <label class="block mb-1">Image</label>
            <input type="file" name="image">

            @if($destination->image)
            <img src="{{ asset('uploads/destinations/'.$destination->image) }}" 
                 class="w-32 h-32 object-cover mt-2">
            @endif
        </div>

        <div class="flex space-x-2">
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>
            <a href="{{ route('admin.destinations.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Cancel</a>
        </div>

    </form>

</div>
@endsection
