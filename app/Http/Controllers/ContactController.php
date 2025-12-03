<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\ContactMessage;

class ContactController extends Controller
{
    // Show contact form for a user
    public function createForUser(User $user)
    {
        return view('contact.form', [
            'recipientUser' => $user,
        ]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'recipient_id'   => 'required|exists:users,id',
            'name'           => 'required|string|max:120',
            'email'          => 'required|email',
            'phone'          => 'nullable|string|max:40',
            'subject'        => 'nullable|string|max:160',
            'message'        => 'required|string|max:5000',
        ]);

        ContactMessage::create([
            'sender_id'    => Auth::id(),
            'recipient_id' => $request->recipient_id,
            'recipient_type' => 'user', 
            'name'         => $request->name,
            'email'        => $request->email,
            'phone'        => $request->phone,
            'subject'      => $request->subject,
            'message'      => $request->message,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Your message has been sent successfully!');
    }
    public function inbox()
    {
        $user = auth()->user();

       
        $messages =ContactMessage::where('recipient_id', $user->id)
            ->latest()
            ->get();

        return view('messages.inbox', compact('messages'));
    }

}
