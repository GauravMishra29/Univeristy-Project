<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('pages.contact');
    }

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'nullable|string|max:20',
            'subject' => 'required|string',
            'message' => 'required|string|min:10|max:2000',
        ]);

        // TODO: Store in DB or send email
        // ContactMessage::create($validated);
        // Mail::to('info@university.edu')->send(new ContactFormMail($validated));

        return redirect()->route('contact')
            ->with('success', 'Thank you for reaching out! We will get back to you within 1–2 business days.');
    }
}