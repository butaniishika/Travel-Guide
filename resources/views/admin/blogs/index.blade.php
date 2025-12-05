@extends('layouts.admin')
@section('title', 'Blogs')
@section('content')

<div class="container mx-auto py-8">
    <h1 class="text-3xl font-bold mb-4">Blogs</h1>

    <!-- Add Blog Button & Search -->
    <div class="flex justify-between items-center mb-4">
        <a href="{{ route('admin.blogs.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Add Blog</a>

        <form method="GET" action="{{ route('admin.blogs.index') }}" class="flex space-x-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search blogs..." class="border px-3 py-2 rounded">
            <button type="submit" class="bg-gray-500 text-white px-3 py-2 rounded hover:bg-gray-600">Search</button>
        </form>
    </div>

    <!-- Blogs Table -->
    <div class="overflow-x-auto bg-white shadow-md rounded-lg">
        <table class="min-w-full border border-gray-300">
            <thead class="bg-gray-50">
                <tr>
                    <th class="py-2 px-4 border border-gray-300 text-center">Image</th>
                    <th class="py-2 px-4 border border-gray-300 text-center">Title</th>
                    <th class="py-2 px-4 border border-gray-300 text-center">Author</th>
                    <th class="py-2 px-4 border border-gray-300 text-center">Created At</th>
                    <th class="py-2 px-4 border border-gray-300 text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($blogs as $blog)
                <tr class="hover:bg-gray-50">

                    <!-- Blog Image -->
                    <td class="py-2 px-4 border border-gray-300 text-center">
                        @if($blog->image && file_exists(public_path('uploads/blogs/'.$blog->image)))
                            <img src="{{ asset('uploads/blogs/'.$blog->image) }}" class="w-16 h-16 object-cover mx-auto rounded">
                        @else
                            <span class="text-gray-400">No Image</span>
                        @endif
                    </td>

                    <td class="py-2 px-4 border border-gray-300 text-center">{{ $blog->title }}</td>
                    <td class="py-2 px-4 border border-gray-300 text-center">{{ $blog->user->name ?? 'N/A' }}</td>
                    <td class="py-2 px-4 border border-gray-300 text-center">{{ $blog->created_at->format('d M Y') }}</td>

                    <!-- Actions -->
                    <td class="py-2 px-4 border border-gray-300 text-center">
                        <div class="flex justify-center space-x-2">
                            <!-- Edit -->
                            <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="text-blue-500 hover:text-blue-700" title="Edit">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2v-5m-5-5l5-5m-5 5H6" />
                                </svg>
                            </a>

                            <!-- Delete -->
                            <form action="{{ route('admin.blogs.destroy', $blog->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-500 hover:text-red-700" title="Delete">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4m-4 0a1 1 0 00-1 1v0a1 1 0 001 1h4a1 1 0 001-1v0a1 1 0 00-1-1m-4 0h4" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-4 px-4 text-center border border-gray-300 text-gray-500">No blogs found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $blogs->links('vendor.pagination.tailwind') }}
    </div>
</div>

@endsection
