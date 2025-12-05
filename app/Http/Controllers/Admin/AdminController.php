<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Destination;
use App\Models\Blog;
use App\Models\Hotel;
use App\Models\Category;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function index()
{
    $user = Auth::user();
    if (!$user || $user->role !== 'admin') {
        return redirect()->route('admin.login')->with('error', 'Access denied.');
    }

    // Counts
    $destCount = Destination::count();
    $blogCount = Blog::count();
    $userCount = User::count();
    $hotelCount = Hotel::count();
    $categoryCount = Category::count();
    $testimonialCount = Testimonial::count();

    // Latest Users
    $latestUsers = User::orderBy('created_at', 'desc')->take(5)->get();

    // KPI / Progress Calculations
    $currentMonth = Carbon::now()->month;
    $lastMonth = Carbon::now()->subMonth()->month;

    $usersThisMonth = User::whereMonth('created_at', $currentMonth)->count();
    $usersLastMonth = User::whereMonth('created_at', $lastMonth)->count();
    $usersGrowth = $usersLastMonth > 0 ? round((($usersThisMonth - $usersLastMonth) / $usersLastMonth) * 100) : 100;

    $destTarget = 50; 
    $destThisMonth = Destination::whereMonth('created_at', $currentMonth)->count();
    $destProgress = $destTarget > 0 ? round(($destThisMonth / $destTarget) * 100) : 0;

    $blogTarget = 50;
    $blogThisMonth = Blog::whereMonth('created_at', $currentMonth)->count();
    $blogProgress = $blogTarget > 0 ? round(($blogThisMonth / $blogTarget) * 100) : 0;

    $hotelTarget = 50;
    $hotelThisMonth = Hotel::whereMonth('created_at', $currentMonth)->count();
    $hotelProgress = $hotelTarget > 0 ? round(($hotelThisMonth / $hotelTarget) * 100) : 0;

    $categoryTarget = 50;
    $categoryThisMonth = Category::whereMonth('created_at', $currentMonth)->count();
    $categoryProgress = $categoryTarget > 0 ? round(($categoryThisMonth / $categoryTarget) * 100) : 0;

    $testimonialTarget = 50;
    $testimonialThisMonth = Testimonial::whereMonth('created_at', $currentMonth)->count();
    $testimonialProgress = $testimonialTarget > 0 ? round(($testimonialThisMonth / $testimonialTarget) * 100) : 0;

    // Chart Data
    $destinationsPerMonth = Destination::select(
        DB::raw('MONTH(created_at) as month'),
        DB::raw('COUNT(*) as total')
    )->groupBy('month')->orderBy('month')->pluck('total', 'month');

    $blogsPerMonth = Blog::select(
        DB::raw('MONTH(created_at) as month'),
        DB::raw('COUNT(*) as total')
    )->groupBy('month')->orderBy('month')->pluck('total', 'month');

    // Return view with all data
    return view('admin.dashboard', compact(
        'destCount', 'blogCount', 'userCount', 'hotelCount', 'categoryCount', 'testimonialCount',
        'latestUsers', 'destinationsPerMonth', 'blogsPerMonth',
        'usersGrowth', 'destProgress', 'blogProgress', 'hotelProgress', 'categoryProgress', 'testimonialProgress'
    ));
}

    public function logout(Request $request)
    {
        Auth::logout(); // if using default 'web' guard

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login'); // redirect to admin login page
    }
}
