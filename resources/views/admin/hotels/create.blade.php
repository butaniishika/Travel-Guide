@extends('layouts.admin')
@section('title', 'Add Hotel')
@section('content')

<div class="container mx-auto py-8">
    <h1 class="text-3xl font-bold mb-4">Add Hotel</h1>

    <a href="{{ route('admin.hotels.index') }}"
       class="inline-block mb-4 bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
       Back to List
    </a>

    <form action="{{ route('admin.hotels.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-4">
            <label class="block mb-1">Hotel Name</label>
            <input type="text" name="name" class="border px-4 py-2 w-full" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Destination</label>
            <select name="destination_id" class="border px-4 py-2 w-full" required>
                @foreach($destinations as $destination)
                    <option value="{{ $destination->id }}">{{ $destination->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Description</label>
            <textarea name="description" class="border px-4 py-2 w-full" rows="4">{{ old('description') }}</textarea>
        </div>


        <div class="mb-4">
            <label class="block mb-1">Price</label>
            <input type="number" name="price" class="border px-4 py-2 w-full" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Rating (0 - 5)</label>
            <input type="number" step="0.1" min="0" max="5" name="rating" class="border px-4 py-2 w-full">
        </div>

        <div class="mb-4">
            <label class="block mb-1">Hotel Image</label>
            <input type="file" name="image" class="border px-4 py-2 w-full" accept="image/*">
        </div>

        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Save</button>
    </form>
</div>

@endsection
