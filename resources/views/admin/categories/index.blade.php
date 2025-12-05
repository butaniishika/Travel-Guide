@extends('layouts.admin')
@section('title', 'Categories')
@section('content')

<div class="container mx-auto py-8">
    <h1 class="text-3xl font-bold mb-4">Categories</h1>

    <div class="flex justify-between items-center mb-4">
        <a href="{{ route('admin.categories.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Add Category</a>

        <form method="GET" action="{{ route('admin.categories.index') }}" class="flex space-x-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search categories..." class="border px-3 py-2 rounded">
            <button type="submit" class="bg-gray-500 text-white px-3 py-2 rounded hover:bg-gray-600">Search</button>
        </form>
    </div>

    <table class="min-w-full border border-gray-300">
        <thead class="bg-gray-50">
            <tr>
                <th class="py-2 px-4 border border-gray-300 text-center">ID</th>
                <th class="py-2 px-4 border border-gray-300 text-center">Name</th>
                <th class="py-2 px-4 border border-gray-300 text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
            <tr class="hover:bg-gray-50">
                <td class="py-2 px-4 border border-gray-300 text-center">{{ $category->id }}</td>
                <td class="py-2 px-4 border border-gray-300 text-center">{{ $category->name }}</td>
                <td class="py-2 px-4 border border-gray-300 text-center flex justify-center space-x-2">
                    <a href="{{ route('admin.categories.edit', $category->id) }}" class="text-blue-500 hover:text-blue-700" title="Edit">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2v-5m-5-5l5-5m-5 5H6" />
                        </svg>
                    </a>
                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-500 hover:text-red-700" title="Delete">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4m-4 0a1 1 0 00-1 1v0a1 1 0 001 1h4a1 1 0 001-1v0a1 1 0 00-1-1m-4 0h4" />
                            </svg>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="py-4 px-4 text-center border border-gray-300 text-gray-500">No categories found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        {{ $categories->links('vendor.pagination.tailwind') }}
    </div>
</div>

@endsection
