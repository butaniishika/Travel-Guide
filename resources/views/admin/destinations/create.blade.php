@extends('layouts.admin')
@section('title', 'Add Destination')

@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-3xl font-bold mb-4">Add Destination</h1>

    <a href="{{ route('admin.destinations.index') }}" 
       class="inline-block mb-4 bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Back to List</a>

    <form action="{{ route('admin.destinations.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-4">
            <label class="block mb-1">Name</label>
            <input type="text" name="name" class="border px-4 py-2 w-full" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Category</label>
            <select name="category_id" class="border px-4 py-2 w-full" required>
                @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Description</label>
            <textarea name="description" class="border px-4 py-2 w-full" required></textarea>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Location</label>
            <input type="text" name="location" class="border px-4 py-2 w-full" required placeholder="Example: Kathmandu, Nepal">
        </div>

        <div class="mb-4">
            <label class="block mb-1">Google Map URL</label>
            <input type="url" name="map_url" class="border px-4 py-2 w-full" placeholder="https://maps.google.com/...">
        </div>

        <div class="mb-4">
            <label class="block mb-1">Image</label>
            <input type="file" name="image" required>
        </div>

        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Save</button>
    </form>
</div>
@endsection
