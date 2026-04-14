<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
public function edit()
{
    $user = Auth::user();

    $previous   = url()->previous();
    $profileUrl = route('profile.edit');

    if ($previous !== $profileUrl) {
        session(['profile_back_url' => $previous]);
    }

    return view('profile.edit', compact('user'));
}

public function update(Request $request)
{
    $user = auth()->user();

    $user->update([
        'name'  => $request->name,
        'email' => $request->email,
        'no_hp' => $request->no_hp,
    ]);

    if ($request->filled('password')) {
        $user->update([
            'password' => bcrypt($request->password)
        ]);
    }

    $backUrl = session('profile_back_url', route('produk.index'));

    return redirect($backUrl)->with('success', 'Profil berhasil diperbarui');
}
}   