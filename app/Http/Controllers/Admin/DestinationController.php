<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Category;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    public function index(Request $request)
    {
        $query = Destination::with('category');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $destinations = $query->orderBy('id', 'asc')->paginate(10);
        $destinations->appends($request->only('search'));

        return view('admin.destinations.index', compact('destinations'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.destinations.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required',
            'description' => 'required',
            'location' => 'required',
            'map_url' => 'nullable|url',
            'image' => 'required|image'
        ]);

        $data = $request->all();

        // Image upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/destinations'), $filename);
            $data['image'] = $filename;
        }

        // Convert Google Maps URL to embed
        if (!empty($data['map_url'])) {
            $data['map_url'] = Destination::convertToEmbedUrl($data['map_url']);
        }

        Destination::create($data);

        return redirect()->route('admin.destinations.index')->with('success', 'Destination added successfully.');
    }

    public function edit($id)
    {
        $destination = Destination::findOrFail($id);
        $categories = Category::all();
        return view('admin.destinations.edit', compact('destination', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $destination = Destination::findOrFail($id);

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required',
            'description' => 'required',
            'location' => 'required',
            'map_url' => 'nullable|url',
            'image' => 'nullable|image'
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/destinations'), $filename);
            $data['image'] = $filename;
        }

        if (!empty($data['map_url'])) {
            $data['map_url'] = Destination::convertToEmbedUrl($data['map_url']);
        }

        $destination->update($data);

        return redirect()->route('admin.destinations.index')->with('success', 'Destination updated successfully.');
    }

    public function destroy($id)
    {
        $destination = Destination::findOrFail($id);
        $destination->delete();

        return redirect()->back()->with('success', 'Destination deleted successfully.');
    }
}
