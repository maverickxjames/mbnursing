<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Show the contact page.
     */
    public function index()
    {
        return view('contact');
    }

    /**
     * Handle the contact/inquiry form submission.
     */
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:15',
            'course' => 'nullable|string|max:100',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        \App\Models\Inquiry::create($validated);

        return redirect()->back()->with('success', 'Thank you, ' . $validated['name'] . '! Your inquiry has been received successfully. Our admissions office will get back to you shortly at ' . $validated['email'] . ' or ' . $validated['phone'] . '.');
    }

    /**
     * Display a specific policy page.
     */
    public function policy($type)
    {
        $validTypes = ['privacy', 'terms', 'refund', 'anti-ragging', 'grievance'];
        
        if (!in_array($type, $validTypes)) {
            abort(404);
        }

        return view('policies', ['type' => $type]);
    }
}
