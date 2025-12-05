<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\DestinationController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\HotelController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;

//////////////////////////
// Frontend / Public Routes
//////////////////////////

Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/destinations', [FrontendController::class, 'destinations'])->name('destinations');
Route::get('/destination/{id}', [FrontendController::class, 'destinationView'])->name('destination.view');
Route::get('/testimonials', [FrontendController::class, 'testimonials'])->name('testimonials');
Route::get('/hotels', [FrontendController::class, 'hotels'])->name('hotels');
Route::get('/hotel/{id}', [FrontendController::class, 'hotelView'])->name('hotel');



Route::get('/blogs', [FrontendController::class, 'blogs'])->name('frontend.blogs');

// Protected routes for publishing blogs
Route::middleware(['auth'])->group(function () {
    Route::get('/blogs/publish', [FrontendController::class, 'showPublishForm'])->name('frontend.publish-blog');
    Route::post('/blogs/publish', [FrontendController::class, 'storeBlog'])->name('frontend.store-blog');
    Route::get('/testimonial/create', [FrontendController::class, 'showTestimonialForm'])->name('testimonial.create');
    Route::post('/testimonial/store', [FrontendController::class, 'storeTestimonial'])->name('testimonial.store');
    Route::get('/profile', [FrontendController::class, 'edit'])->name('profile');

    Route::get('/profile', [ProfileController::class, 'showProfile'])->name('profile.show');
    Route::patch('/profile', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');



});

// USER LOGIN
Route::get('/login', [FrontendController::class, 'showLoginForm'])->name('login');
Route::post('/login', [FrontendController::class, 'login'])->name('login.submit');


Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])
    ->name('password.request');

Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])
    ->name('password.email');

Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])
    ->name('password.reset');

Route::post('password/reset', [ResetPasswordController::class, 'reset'])
    ->name('password.update');

// USER REGISTER (Frontend)
Route::get('/register', [FrontendController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [FrontendController::class, 'registerUser'])->name('register.submit');
Route::get('/dashboard', [UserController::class, 'dashboard'])->name('profile');




// USER LOGOUT (POST ONLY)
Route::post('/logout', [FrontendController::class, 'logout'])->name('logout');


//////////////////////////
// Authenticated User Routes
//////////////////////////
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    
});

//////////////////////////
// Admin Routes
//////////////////////////
Route::prefix('admin')->name('admin.')->group(function () {

   

    // Admin Login
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login'])->name('login.submit');

    // Protected Admin Routes
    Route::middleware('auth')->group(function () {

        // Dashboard
         Route::get('/', [AdminController::class, 'index'])->name('dashboard');
        // Logout
        Route::post('logout', [LoginController::class, 'logout'])->name('logout');

        // CRUD Routes (all defined, access checked inside controllers)
        Route::resource('destinations', DestinationController::class);
        Route::resource('blogs', BlogController::class);
        Route::resource('testimonials', TestimonialController::class);
        Route::resource('categories', CategoryController::class);
        Route::resource('hotels', HotelController::class);
        Route::resource('users', UserController::class);
    });
});


