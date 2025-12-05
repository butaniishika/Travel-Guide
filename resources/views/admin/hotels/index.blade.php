@extends('layouts.admin')
@section('title', 'Hotels')
@section('content')

<div class="container mx-auto py-8">
    <h1 class="text-3xl font-bold mb-4">Hotels</h1>

    <div class="flex justify-between items-center mb-4">
        <a href="{{ route('admin.hotels.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
           Add Hotel
        </a>

        <form action="{{ route('admin.hotels.index') }}" method="GET" class="flex">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search hotels..." class="border px-4 py-2 rounded-l">
            <button type="submit" class="bg-gray-700 text-white px-4 py-2 rounded-r">Search</button>
        </form>
    </div>

    <table class="min-w-full border border-gray-300">
        <thead class="bg-gray-50">
            <tr>
                <th class="py-2 px-4 border text-center">ID</th>
                <th class="py-2 px-4 border text-center">Image</th>
                <th class="py-2 px-4 border text-center">Name</th>
                <th class="py-2 px-4 border text-center">Destination</th>
                <th class="py-2 px-4 border text-center">Description</th>
                <th class="py-2 px-4 border text-center">Price</th>
                <th class="py-2 px-4 border text-center">Rating</th>
                <th class="py-2 px-4 border text-center">Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($hotels as $hotel)
            <tr class="hover:bg-gray-50">
                <td class="py-2 px-4 border text-center">{{ $hotel->id }}</td>
                <td class="py-2 px-4 border text-center">
                    @if($hotel->image)
                        <img src="{{ asset('uploads/hotels/'.$hotel->image) }}" class="w-20 h-14 object-cover rounded">
                    @else
                        N/A
                    @endif
                </td>
                <td class="py-2 px-4 border text-center">{{ $hotel->name }}</td>
                <td class="py-2 px-4 border text-center">{{ $hotel->destination->name ?? 'N/A' }}</td>
                <td class="py-2 px-4 border text-center">{{ Str::limit($hotel->description, 50, '...') ?? 'N/A' }}</td>
                <td class="py-2 px-4 border text-center">₹{{ $hotel->price }}</td>
                <td class="py-2 px-4 border text-center">{{ $hotel->rating }}</td>
                <td class="py-2 px-4 border text-center">
                    <div class="flex justify-center space-x-2">
                        <a href="{{ route('admin.hotels.edit', $hotel->id) }}" class="text-blue-500 hover:text-blue-700" title="Edit">✏️</a>

                        <form action="{{ route('admin.hotels.destroy', $hotel->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-500 hover:text-red-700" title="Delete">🗑️</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="py-4 text-center border text-gray-500">No hotels found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        {{ $hotels->links('vendor.pagination.tailwind') }}
    </div>
</div>

@endsection
