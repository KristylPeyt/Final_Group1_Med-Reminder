<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class ProfileController extends Controller
{
    /**
     * Show the profile page
     */
    public function index()
    {
        return view('layouts.profile');
    }

    /**
     * Return authenticated user's profile data (API)
     */
    public function getProfile()
    {
        $user = Auth::user();

        return response()->json([
            'full_name'          => $user->full_name,
            'email'              => $user->email,
            'birthday'           => $user->birthday,
            'contact'            => $user->contact,
            'address'            => $user->address,
            'weight'             => $user->weight,
            'height'             => $user->height,
            'allergies'          => $user->allergies,
            'conditions'         => $user->conditions,
            'hydration_goal'     => $user->hydration_goal,
            'avatar_url'         => $user->avatar ? asset('storage/avatars/' . $user->avatar) : asset('images/default-avatar.png'),
            'emergency_contacts' => json_decode($user->emergency_contacts ?? '[]', true),
        ]);
    }

    /**
     * Update profile information
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'full_name' => 'nullable|string|max:255',
            'email'     => 'nullable|email|max:255',
            'birthday'  => 'nullable|date',
            'contact'   => 'nullable|string|max:255',
            'address'   => 'nullable|string|max:255',
        ]);

        $user->update($request->only([
            'full_name', 'email', 'birthday', 'contact', 'address'
        ]));

        return response()->json(['message' => 'Profile updated successfully']);
    }

    /**
     * Update profile avatar
     */
    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|max:4096', // max 4MB
        ]);

        $user = Auth::user();

        // Delete old avatar if exists
        if ($user->avatar && Storage::exists('public/avatars/' . $user->avatar)) {
            Storage::delete('public/avatars/' . $user->avatar);
        }

        // Store new avatar
        $filename = time() . '_' . $request->avatar->getClientOriginalName();
        $request->avatar->storeAs('public/avatars', $filename);

        $user->avatar = $filename;
        $user->save();

        return response()->json([
            'message'    => 'Avatar updated successfully',
            'avatar_url' => asset('storage/avatars/' . $filename),
        ]);
    }

    /**
     * Add an emergency contact
     */
    public function addEmergencyContact(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'phone' => 'required|string|max:255',
        ]);

        $user = Auth::user();
        $contacts = json_decode($user->emergency_contacts ?? '[]', true);

        $contacts[] = [
            'name'  => $request->name,
            'phone' => $request->phone,
        ];

        $user->emergency_contacts = json_encode($contacts);
        $user->save();

        return response()->json(['message' => 'Emergency contact added']);
    }

    /**
     * Delete an emergency contact by index
     */
    public function deleteEmergencyContact($index)
    {
        $user = Auth::user();
        $contacts = json_decode($user->emergency_contacts ?? '[]', true);

        if (!isset($contacts[$index])) {
            return response()->json(['error' => 'Contact not found'], 404);
        }

        unset($contacts[$index]);
        $user->emergency_contacts = json_encode(array_values($contacts));
        $user->save();

        return response()->json(['message' => 'Emergency contact deleted']);
    }
}
