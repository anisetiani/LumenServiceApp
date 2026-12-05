<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfilesController extends Controller
{
    /**
     * Lihat profile milik user yang sedang login.
     */
    public function show()
    {
        $user = Auth::user()->load('profile');

        return response()->json($user, 200);
    }

    /**
     * Buat / update profile milik user yang sedang login.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'full_name' => 'required|max:255',
            'phone'     => 'nullable|max:20',
            'address'   => 'nullable|max:255',
            'bio'       => 'nullable',
        ]);

        $profile = Profile::updateOrCreate(
            ['user_id' => Auth::user()->id],
            $request->only(['full_name', 'phone', 'address', 'bio'])
        );

        return response()->json($profile->load('user'), 200);
    }
}