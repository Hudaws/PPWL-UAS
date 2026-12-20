<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminMessageController extends Controller
{
    /**
     * List incoming contact messages.
     */
    public function index(): View
    {
        return view('catalog.admin.messages.index', [
            'messages' => ContactMessage::latest('id')->paginate(15),
        ]);
    }

    /**
     * Display a contact message and mark it as read.
     */
    public function show(ContactMessage $message): View
    {
        if (! $message->is_read) {
            $message->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        }

        return view('catalog.admin.messages.show', [
            'message' => $message,
        ]);
    }

    /**
     * Delete a contact message.
     */
    public function destroy(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        return redirect()->route('post.messages.index')->with('success', 'Pesan berhasil dihapus.');
    }
}
