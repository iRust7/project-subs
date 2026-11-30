<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(['email' => ['required', 'email', 'max:254']]);
        $email = mb_strtolower($validated['email']);

        $subscriber = NewsletterSubscriber::query()->createOrFirst(['email' => $email]);

        if (! $subscriber->wasRecentlyCreated) {
            return back()->withErrors(['email' => 'Alamat email sudah terdaftar.']);
        }

        return back()->with('newsletter_success', 'Alamat email berhasil didaftarkan.');
    }
}
