<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hotel;
use App\Models\Blog;
use App\Models\Testimonial;
use App\Models\Destination;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class FrontendController extends Controller
{
    // Home page
    public function home()
    {
        $hotels = Hotel::latest()->take(10)->get();
        $blogs = Blog::latest()->take(6)->get();
        $testimonials = Testimonial::latest()->take(5)->get();

        return view('frontend.home', compact('hotels', 'blogs', 'testimonials'));
    }

    // Hotels listing page
    public function hotels(Request $request)
    {
        $query = Hotel::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }
        if ($request->filled('min_rating')) {
            $query->where('rating', '>=', $request->min_rating);
        }

        $query->orderBy('created_at', 'desc');
        $hotels = $query->paginate(9)->withQueryString();

        return view('frontend.hotels', compact('hotels'));
    }

    // Single hotel page
    public function hotelView($id)
    {
        $hotel = Hotel::findOrFail($id);
        $blogs = Blog::latest()->take(2)->get();

        return view('frontend.hotel-view', compact('hotel', 'blogs'));
    }

    // Destinations listing page
    public function destinations(Request $request)
    {
        $query = Destination::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $destinations = $query->orderBy('created_at', 'desc')->paginate(9)->withQueryString();

        return view('frontend.destinations', compact('destinations'));
    }

    // Single destination page
    public function destinationView($id)
    {
        $destination = Destination::findOrFail($id);
        $destination->map_url = Destination::convertToEmbedUrl($destination->map_url);

        $otherDestinations = Destination::where('id', '!=', $id)
                                        ->inRandomOrder()
                                        ->take(3)
                                        ->get();

        return view('frontend.destination-view', compact('destination', 'otherDestinations'));
    }

    // Blogs listing page
    public function blogs(Request $request)
    {
        $query = Blog::latest();

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $blogs = $query->paginate(6)->withQueryString();

        return view('frontend.blogs', compact('blogs'));
    }

    // Single blog page
    public function blogView($id)
    {
        $blog = Blog::findOrFail($id);
        return view('frontend.blog_view', compact('blog'));
    }

    // Show form to publish a new blog
    public function showPublishForm()
    {
        return view('frontend.publish_blog');
    }

    // Store a new blog
    public function storeBlog(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $blog = new Blog();
        $blog->title = $request->title;
        $blog->content = $request->content;
        $blog->user_id = Auth::id(); // Logged-in user

        if ($request->hasFile('image')) {
            $imageName = time().'_'.$request->image->getClientOriginalName();
            $request->image->move(public_path('uploads/blogs'), $imageName);
            $blog->image = $imageName;
        }

        $blog->save();

        return redirect()->route('frontend.blogs')->with('success', 'Blog published successfully!');
    }
    // Show all testimonials (public page)
    public function testimonials()
    {
        // Check if user is logged in
        if (!auth()->check()) {
            // Show a simple message or a view
            return view('frontend.login-first');
            // OR simply return text:
            // return "Login first to view testimonials";
        }
        $testimonials = Testimonial::latest()->paginate(6); // pagination optional
        return view('frontend.testimonials', compact('testimonials'));
    }

    // Show form
public function showTestimonialForm()
    {
        return view('frontend.testimonial_create');
    }

    // Store testimonial
    public function storeTestimonial(Request $request)
    {
        $request->validate([
            'comment' => 'required|string',
        ]);

        $testimonial = Testimonial::create([
            'user_id' => auth()->id(),
            'name'    => auth()->user()->name,
            'comment' => $request->comment,
            'image'   => auth()->user()->image, // Use user's profile image
        ]);

        return redirect()->route('testimonials')->with('success', 'Testimonial submitted successfully!');
    }


    public function showRegisterForm()
    {
        return view('frontend.register');
    }

    public function registerUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $imageName = null;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imageName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/users'), $imageName);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'image' => $imageName,
        ]);

        return redirect()->route('login')->with('success', 'Registration successful! Please login.');
    }

    // Show User Login Form
public function showLoginForm()
{
    return view('frontend.login');
}

// Handle User Login
public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        // Redirect based on role
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('home'); // user dashboard/home
        }
    }

    return back()->withErrors([
        'email' => 'Invalid email or password.'
    ])->withInput();
}

// Handle User Logout
public function logout(Request $request)
{
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('home')->with('success', 'Logged out successfully!');
}


}
