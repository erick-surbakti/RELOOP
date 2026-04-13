<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'bio'  => 'nullable|string|max:160',
        ]);

        $user = Auth::user();
        $user->name = $request->name;
        $user->bio  = $request->bio;
        $user->save();

        return back()->with('profile_success', 'Profil berhasil diperbarui!');
    }
}