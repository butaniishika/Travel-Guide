<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index(Request $request)
{
    $query = Testimonial::query();

    if ($request->has('search') && !empty($request->search)) {
        $search = $request->search;
        $query->where('name', 'like', "%{$search}%")
              ->orWhere('comment', 'like', "%{$search}%"); // fixed from 'message' to 'comment'
    }

    $testimonials = $query->oldest()->paginate(10);
    $testimonials->appends($request->all());

    return view('admin.testimonials.index', compact('testimonials'));
}

public function destroy(Testimonial $testimonial)
{
    $testimonial->delete();
    return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial deleted successfully.');
}


}
