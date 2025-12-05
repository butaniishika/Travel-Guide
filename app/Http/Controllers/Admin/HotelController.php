<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\Destination;
use Illuminate\Http\Request;

class HotelController extends Controller
{
   public function index(Request $request)
{
    $query = Hotel::with('destination');

    // Search by hotel name or destination name
    if ($request->has('search') && !empty($request->search)) {
        $search = $request->search;
        $query->where('name', 'like', "%{$search}%")
              ->orWhereHas('destination', function($q) use ($search) {
                  $q->where('name', 'like', "%{$search}%");
              });
    }

    // Pagination (10 per page)
    $hotels = $query->orderBy('id', 'asc')->paginate(10);

    // Preserve search query in pagination links
    $hotels->appends($request->all());

    return view('admin.hotels.index', compact('hotels'));
}

    public function create()
    {
        $destinations = Destination::all();
        return view('admin.hotels.create', compact('destinations'));
    }


     public function edit($id)
    {
        $hotel = Hotel::findOrFail($id);
        $destinations = Destination::all();
        return view('admin.hotels.edit', compact('hotel','destinations'));
    }

public function store(Request $request)
{
    $request->validate([
        'destination_id' => 'required',
        'name' => 'required',
        'price' => 'required|integer',
        'rating' => 'required',
        'description' => 'nullable|string', // add description validation
        'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
    ]);

    $data = $request->all();

    if ($request->hasFile('image')) {
        $filename = time().'_'.$request->image->getClientOriginalName();
        $request->image->move(public_path('uploads/hotels'), $filename);
        $data['image'] = $filename;
    }

    Hotel::create($data);

    return redirect()->back()->with('success', 'Hotel added!');
}

public function update(Request $request, $id)
{
    $hotel = Hotel::findOrFail($id);

    $request->validate([
        'name' => 'required',
        'destination_id' => 'required|exists:destinations,id',
        'price' => 'required|numeric',
        'rating' => 'nullable|numeric|min:0|max:5',
        'description' => 'nullable|string', // add description validation
        'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
    ]);

    $data = $request->all();

    // Handle image upload
    if ($request->hasFile('image')) {
        if ($hotel->image && file_exists(public_path('uploads/hotels/'.$hotel->image))) {
            unlink(public_path('uploads/hotels/'.$hotel->image));
        }
        $filename = time().'_'.$request->image->getClientOriginalName();
        $request->image->move(public_path('uploads/hotels'), $filename);
        $data['image'] = $filename;
    }

    $hotel->update($data);

    return redirect()->route('admin.hotels.index')->with('success', 'Hotel updated successfully.');
}


    public function destroy($id)
{
    $hotel = Hotel::findOrFail($id);

    if ($hotel->image && file_exists(public_path('uploads/hotels/'.$hotel->image))) {
        unlink(public_path('uploads/hotels/'.$hotel->image));
    }

    $hotel->delete();
    return redirect()->back()->with('success', 'Hotel deleted!');
}

}
