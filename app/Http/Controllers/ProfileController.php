<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
  public function edit()
    {
        return view('profile.edit', [
            'user' => Auth::user()
        ]);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'nik'      => ['nullable', 'string', 'size:16', 'unique:users,nik,' . $user->id],
            'no_loket' => ['nullable', 'string', 'max:50'],
            'no_hp'    => ['nullable', 'string', 'max:15'],
        ]);

        $user->update([
            'name'     => $request->name,
            'email'    => $request->email,
            'nik'      => $request->nik,
            'no_loket' => $request->no_loket,
            'no_hp'    => $request->no_hp,
        ]);

        return back()->with('success', 'Informasi profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $request->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Kata sandi keamanan Anda telah berhasil diubah.');
    }
}
