<?php

namespace App\Http\Controllers;

use App\Jobs\SendContactNotificationJob;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    /**
     * Show the public contact form.
     */
    public function create(): View
    {
        return view('catalog.contact');
    }

    /**
     * Validate and store an incoming contact message.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'subject.required' => 'Subjek pesan wajib diisi.',
            'message.required' => 'Isi pesan wajib diisi.',
            'message.min' => 'Isi pesan minimal 10 karakter.',
        ]);

        $contactMessage = ContactMessage::create($validated);

        SendContactNotificationJob::dispatch($contactMessage);

        return redirect()
            ->route('contact.create')
            ->with('success', 'Pesan Anda berhasil dikirim! Tim SIPAD akan segera meninjaunya.');
    }
}
