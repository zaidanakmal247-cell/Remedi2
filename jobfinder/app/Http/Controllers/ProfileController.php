<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileRequest;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('profile', ['user' => $request->user()]);
    }

    public function update(ProfileRequest $request)
    {
        $data = $request->validated();

        // Password hanya diganti jika diisi.
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $request->user()->update($data);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
