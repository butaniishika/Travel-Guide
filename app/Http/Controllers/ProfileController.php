<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    

   public function showProfile()
{
    $user = auth()->user();
    return view('frontend.profile', compact('user'));
}

public function updateProfile(Request $request)
{
    $user = auth()->user();

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
    ]);

    $user->name = $request->name;
    $user->email = $request->email;

    if ($request->hasFile('image')) {
        if ($user->image && file_exists(public_path('uploads/users/' . $user->image))) {
            unlink(public_path('uploads/users/' . $user->image));
        }

        $imageName = time() . '_' . $request->image->getClientOriginalName();
        $request->image->move(public_path('uploads/users'), $imageName);
        $user->image = $imageName;
    }

    $user->save();

    return redirect()->route('profile.show')->with('status', 'Profile updated successfully!');
}

public function destroy(Request $request)
{
    $user = $request->user();

    Auth::logout();

    if ($user->image && file_exists(public_path('uploads/users/' . $user->image))) {
        unlink(public_path('uploads/users/' . $user->image));
    }

    $user->delete();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/');
}

}
