@extends('layouts.admin')
@section('title', 'Edit Hotel')
@section('content')

<div class="container mx-auto py-8">
    <h1 class="text-3xl font-bold mb-4">Edit Hotel</h1>

    <form action="{{ route('admin.hotels.update', $hotel->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block mb-1">Hotel Name</label>
            <input type="text" name="name" value="{{ $hotel->name }}" class="border px-4 py-2 w-full" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Destination</label>
            <select name="destination_id" class="border px-4 py-2 w-full" required>
                @foreach($destinations as $destination)
                    <option value="{{ $destination->id }}" @if($destination->id == $hotel->destination_id) selected @endif>
                        {{ $destination->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-4">
            <label class="block mb-1">Description</label>
            <textarea name="description" class="border px-4 py-2 w-full" rows="4">{{ $hotel->description }}</textarea>
        </div>


        <div class="mb-4">
            <label class="block mb-1">Price</label>
            <input type="number" name="price" value="{{ $hotel->price }}" class="border px-4 py-2 w-full" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Rating (0 - 5)</label>
            <input type="number" step="0.1" min="0" max="5" name="rating" value="{{ $hotel->rating }}" class="border px-4 py-2 w-full">
        </div>

        <div class="mb-4">
            <label class="block mb-1">Hotel Image</label>
            @if($hotel->image)
                <img src="{{ asset('uploads/hotels/'.$hotel->image) }}" alt="Hotel Image" class="mb-2 w-32 h-20 object-cover rounded">
            @endif
            <input type="file" name="image" class="border px-4 py-2 w-full" accept="image/*">
        </div>

        <div class="flex space-x-2">
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>
            <a href="{{ route('admin.hotels.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Cancel</a>
        </div>
    </form>
</div>

@endsection
