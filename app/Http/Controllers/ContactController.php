<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Display contact page (public)
     */
    public function index()
    {
        return view('public.contact');
    }

    /**
     * Store a new contact message (public)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'message' => 'required|string|max:2000',
        ]);

        ContactMessage::create($validated);

        return redirect()
            ->back()
            ->with('success', 'Thank you for your message! We will get back to you soon.');
    }

    /**
     * Display all messages (admin)
     */
    public function indexAdmin()
    {
        $messages = ContactMessage::latest()->paginate(15);
        return view('admin.contact.index', compact('messages'));
    }

    /**
     * Mark message as read (admin)
     */
    public function markAsRead(ContactMessage $message)
    {
        $message->update(['is_read' => true]);
        return back()->with('success', 'Message marked as read.');
    }

    /**
     * Delete message (admin)
     */
    public function destroy(ContactMessage $message)
    {
        $message->delete();
        return redirect()
            ->route('admin.contact.index')
            ->with('success', 'Message deleted successfully.');
    }
}
