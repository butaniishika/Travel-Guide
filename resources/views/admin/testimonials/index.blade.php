@extends('layouts.admin')
@section('title', 'Testimonials')
@section('content')

<div class="container mx-auto py-8">
    <h1 class="text-3xl font-bold mb-4">Testimonials</h1>

    <div class="flex justify-end mb-4">
        <form action="{{ route('admin.testimonials.index') }}" method="GET" class="flex">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search testimonials..." class="border px-4 py-2 rounded-l">
            <button type="submit" class="bg-gray-700 text-white px-4 py-2 rounded-r">Search</button>
        </form>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-2 rounded mb-4">{{ session('success') }}</div>
    @endif

    <table class="min-w-full border border-gray-300">
        <thead class="bg-gray-50">
            <tr>
                <th class="py-2 px-4 border border-gray-300 text-center">ID</th>
                <th class="py-2 px-4 border border-gray-300 text-center">Name</th>
                <th class="py-2 px-4 border border-gray-300 text-center">Comment</th>
                <th class="py-2 px-4 border border-gray-300 text-center">Image</th>
                <th class="py-2 px-4 border border-gray-300 text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($testimonials as $testimonial)
            <tr class="hover:bg-gray-50">
                <td class="py-2 px-4 border border-gray-300 text-center">{{ $testimonial->id }}</td>
                <td class="py-2 px-4 border border-gray-300 text-center">{{ $testimonial->name }}</td>
                <td class="py-2 px-4 border border-gray-300 text-center">{{ $testimonial->comment }}</td>
                <td class="py-2 px-4 border border-gray-300 text-center">
                    <img src="{{ $testimonial->image ? asset('uploads/users/'.$testimonial->image) : asset('uploads/default_user.png') }}" 
                        class="h-16 w-16 object-cover mx-auto rounded-full">
                </td>
                <td class="py-2 px-4 border border-gray-300 text-center">
                    <form action="{{ route('admin.testimonials.destroy', $testimonial->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this testimonial?')">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-500 hover:text-red-700">🗑️ Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="py-4 px-4 text-center border border-gray-300 text-gray-500">No testimonials found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        {{ $testimonials->links('vendor.pagination.tailwind') }}
    </div>
</div>

@endsection
