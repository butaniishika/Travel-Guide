@extends('layouts.admin')
@section('title', 'Add Category')
@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-3xl font-bold mb-4">Add Category</h1>
    <a href="{{ route('admin.categories.index') }}" class="inline-block mb-4 bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Back to List</a>
    <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block mb-1 font-medium">Category Name</label>
            <input type="text" name="name" value="{{ old('name') }}" 
                   class="border px-4 py-2 w-full rounded" required>
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex space-x-2">
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Save</button>
        </div>
    </form>
</div>
@endsection
