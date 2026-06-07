<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        // TODO: Store email in DB / add to email service
        // NewsletterSubscriber::firstOrCreate(['email' => $request->email]);

        return back()->with('success', 'You have been subscribed to our newsletter!');
    }
}