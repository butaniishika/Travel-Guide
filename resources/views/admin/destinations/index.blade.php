@extends('layouts.admin')
@section('title', 'Destinations')

@section('content')

<div class="container mx-auto py-8">
    <h1 class="text-3xl font-bold mb-4">Destinations</h1>

    <div class="flex justify-between mb-4">
        <a href="{{ route('admin.destinations.create') }}"
           class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
           Add Destination
        </a>

        <form action="{{ route('admin.destinations.index') }}" method="GET" class="flex">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Search..."
                   class="border px-4 py-2 rounded-l">
            <button type="submit" class="bg-gray-700 text-white px-4 py-2 rounded-r">Search</button>
        </form>
    </div>

    <table class="min-w-full border border-gray-300">
        <thead class="bg-gray-100">
            <tr>
                <th class="py-2 px-4 border text-center">ID</th>
                <th class="py-2 px-4 border text-center">Name</th>
                <th class="py-2 px-4 border text-center">Category</th>
                <th class="py-2 px-4 border text-center">Location</th>
                <th class="py-2 px-4 border text-center">Map</th>
                <th class="py-2 px-4 border text-center">Image</th>
                <th class="py-2 px-4 border text-center">Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($destinations as $destination)
            <tr class="hover:bg-gray-50">
                <td class="py-2 px-4 border text-center">{{ $destination->id }}</td>
                <td class="py-2 px-4 border text-center">{{ $destination->name }}</td>

                <td class="py-2 px-4 border text-center">
                    {{ $destination->category->name ?? 'N/A' }}
                </td>

                <td class="py-2 px-4 border text-center">
                    {{ $destination->location }}
                </td>

                <td class="py-2 px-4 border text-center">
                    @if($destination->map_url)
                    <a href="{{ $destination->map_url }}" target="_blank" class="text-blue-600 underline">
                        View Map
                    </a>

                    @else
                    <span class="text-gray-400">No Map</span>
                    @endif
                </td>

                <td class="py-2 px-4 border text-center">
                    <img src="{{ asset('uploads/destinations/'.$destination->image) }}"
                         class="w-16 h-16 object-cover mx-auto">
                </td>

                <td class="py-2 px-4 border text-center">

                    <div class="flex justify-center space-x-3">

                        <!-- Edit -->
                        <a href="{{ route('admin.destinations.edit', $destination->id) }}"
                           class="text-blue-500 hover:text-blue-700" title="Edit">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                 fill="none" viewBox="0 0 24 24"
                                 stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2v-5m-5-5l5-5m-5 5H6" />
                            </svg>
                        </a>

                        <!-- Delete -->
                        <form action="{{ route('admin.destinations.destroy', $destination->id) }}"
                              method="POST"
                              onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-500 hover:text-red-700" title="Delete">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                     fill="none" viewBox="0 0 24 24"
                                     stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4m-4 0a1 1 0 00-1 1v0a1 1 0 001 1h4a1 1 0 001-1v0a1 1 0 00-1-1m-4 0h4" />
                                </svg>
                            </button>
                        </form>

                    </div>

                </td>
            </tr>
            @empty

            <tr>
                <td colspan="7"
                    class="py-4 px-4 text-center border text-gray-500">
                    No destinations found.
                </td>
            </tr>

            @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        {{ $destinations->links('vendor.pagination.tailwind') }}
    </div>
</div>

@endsection
