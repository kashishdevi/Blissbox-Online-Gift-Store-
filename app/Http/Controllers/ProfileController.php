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
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        
        // Update basic profile information
        $user->fill($request->validated());

        // Update additional e-commerce fields
        $user->phone = $request->phone;
        $user->date_of_birth = $request->date_of_birth;
        $user->gender = $request->gender;
        
        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            // Delete old profile picture if exists
            if ($user->profile_picture) {
                Storage::delete('public/profiles/' . $user->profile_picture);
            }
            
            $imageName = time() . '.' . $request->profile_picture->extension();
            $request->profile_picture->storeAs('public/profiles', $imageName);
            $user->profile_picture = $imageName;
        }

        // Update shipping address
        $user->shipping_address = [
            'street' => $request->shipping_street,
            'city' => $request->shipping_city,
            'state' => $request->shipping_state,
            'zip_code' => $request->shipping_zip_code,
            'country' => $request->shipping_country,
        ];

        // Update billing address
        $user->billing_address = [
            'street' => $request->billing_street,
            'city' => $request->billing_city,
            'state' => $request->billing_state,
            'zip_code' => $request->billing_zip_code,
            'country' => $request->billing_country,
        ];

        // Check if email was changed
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // Delete profile picture if exists
        if ($user->profile_picture) {
            Storage::delete('public/profiles/' . $user->profile_picture);
        }

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    /**
     * Show user's order history
     */
    public function orders(Request $request): View
    {
        $orders = $request->user()->orders()->with('items.product')->latest()->paginate(10);
        
        return view('profile.orders', [
            'user' => $request->user(),
            'orders' => $orders,
        ]);
    }

    /**
     * Show user's wishlist
     */
    public function wishlist(Request $request): View
    {
        $wishlistItems = $request->user()->wishlist()->with('product')->get();
        
        return view('profile.wishlist', [
            'user' => $request->user(),
            'wishlistItems' => $wishlistItems,
        ]);
    }

    /**
     * Update newsletter subscription preference
     */
    public function updateNewsletter(Request $request): RedirectResponse
    {
        $request->validate([
            'newsletter_subscription' => ['boolean'],
        ]);

        $request->user()->update([
            'newsletter_subscription' => $request->newsletter_subscription ?? false,
        ]);

        return Redirect::route('profile.edit')->with('status', 'newsletter-updated');
    }

    /**
     * Show user's addresses
     */
    public function addresses(Request $request): View
    {
        return view('profile.addresses', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update only shipping address
     */
    public function updateShippingAddress(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'shipping_street' => ['required', 'string', 'max:255'],
            'shipping_city' => ['required', 'string', 'max:255'],
            'shipping_state' => ['required', 'string', 'max:255'],
            'shipping_zip_code' => ['required', 'string', 'max:20'],
            'shipping_country' => ['required', 'string', 'max:255'],
        ]);

        $request->user()->update([
            'shipping_address' => $validated,
        ]);

        return Redirect::route('profile.addresses')->with('status', 'shipping-address-updated');
    }

    /**
     * Update only billing address
     */
    public function updateBillingAddress(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'billing_street' => ['required', 'string', 'max:255'],
            'billing_city' => ['required', 'string', 'max:255'],
            'billing_state' => ['required', 'string', 'max:255'],
            'billing_zip_code' => ['required', 'string', 'max:20'],
            'billing_country' => ['required', 'string', 'max:255'],
        ]);

        $request->user()->update([
            'billing_address' => $validated,
        ]);

        return Redirect::route('profile.addresses')->with('status', 'billing-address-updated');
    }
}