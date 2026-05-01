<?php

namespace App\Http\Controllers;

use App\Mail\ContactForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    /**
     * Handle the contact form submission.
     */
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'nullable|string|max:50',
            'purpose' => 'nullable',
            'type' => 'nullable',
            'user_message' => 'required|string|max:2000',
        ]);

        try {
            // Send email to admin or support
            Mail::to(['visaverse.ca@gmail.com', 'support@visaverse.ca'])->send(new ContactForm(
                $validated['name'],
                $validated['email'],
                $validated['phone'] ?? null,
                $validated['user_message'],
                $validated['type'] ?? null,
                $validated['purpose'] ?? null
            ));


            return response()->json([
                'success' => true,
                'message' => 'Message Submitted.',
            ]);
        } catch (\Exception $e) {
            Log::error('Contact form submission failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to send your message. Please try again later.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
