<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $request->merge(['email' => is_string($request->input('email')) ? strtolower(trim($request->input('email'))) : $request->input('email')]);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'profile_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($data['email'] !== $user->email) {
            $request->validate(['current_password' => ['required', 'current_password']]);
            $user->email_verified_at = null;
        }

        $oldImage = $user->profile_image;
        if ($request->hasFile('profile_image')) {
            $image = $request->file('profile_image')->store('profile-images', 'public');
            abort_if($image === false, 500, 'Foto profil tidak dapat disimpan.');
            $user->profile_image = 'storage/'.$image;
        }

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->save();

        if ($oldImage && $oldImage !== $user->profile_image && str_starts_with($oldImage, 'storage/profile-images/')) {
            Storage::disk('public')->delete(substr($oldImage, strlen('storage/')));
        }

        return redirect()->route('membership.account')->with('profile_status', 'Profil berhasil diperbarui.');
    }
}
