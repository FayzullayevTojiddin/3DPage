<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('frontend.contact');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|max:20',
            'message_title' => 'required|max:255',
            'message' => 'required',
        ]);

        Message::create($validated);

        return redirect()->back()->with('success', 'Your message has been sent successfully!');
    }
}
