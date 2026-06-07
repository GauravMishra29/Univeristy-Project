<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdmissionsController extends Controller
{
    public function index()        { return view('pages.admissions'); }
    public function requirements() { return view('pages.admissions'); }
    public function tuition()      { return view('pages.admissions'); }
    public function scholarships() { return view('pages.admissions'); }

    public function apply()
    {
        return view('pages.admissions');
    }

    public function submitApplication(Request $request)
    {
        $validated = $request->validate([
            'first_name'    => 'required|string|max:100',
            'last_name'     => 'required|string|max:100',
            'email'         => 'required|email|max:255',
            'phone'         => 'required|string|max:20',
            'dob'           => 'required|date',
            'nationality'   => 'required|string|max:100',
            'program_level' => 'required|string',
            'program'       => 'required|string',
        ]);

        // TODO: Store in database
        // Application::create($validated);

        // TODO: Send confirmation email
        // Mail::to($validated['email'])->send(new ApplicationConfirmationMail($validated));

        return redirect()->route('admissions')
            ->with('success', 'Your application has been submitted successfully! We will contact you within 5–7 business days.');
    }
}