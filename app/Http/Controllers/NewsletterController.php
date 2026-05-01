<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\NewsletterSubscription;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use App\Services\Mailchimp\MailchimpServices;

class NewsletterController extends Controller
{
    public function __construct(protected MailchimpServices $mailchimpServices) {}
    public function subscribe(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }


        try {
            // Check if user is already subscribed
            $email = $request->email;
            $subscriberHash = md5(strtolower($email));
            $existingMember = $this->mailchimpServices->getMember($subscriberHash);
            
            if ($existingMember && $existingMember['status'] === 'subscribed') {
                if ($request->ajax()) {
                    return response()->json([
                        'already_subscribed' => true,
                        'message' => 'This email is already subscribed to our newsletter.'
                    ]);
                }
                return back()->with('already_subscribed', true);
            }
            
            // Extract name from email (before @)
            $namePart = explode('@', $email)[0]; // part before @

            // Clean up name — replace dots/underscores with spaces and capitalize
            $namePart = str_replace(['.', '_'], ' ', $namePart);
            $formattedName = ucwords($namePart);

            // You can also split it into first and last names if needed
            $nameParts = explode(' ', $formattedName, 2);
            $firstName = $nameParts[0] ?? '';
            $lastName = $nameParts[1] ?? '';

            $members = [
                [
                    'email_address' => $email,
                    'status' => 'subscribed',
                    'merge_fields' => [
                        'FNAME' => $firstName,
                        'LNAME' => $lastName,
                        'ADDRESS' => [
                            'addr1' => '',
                            'addr2' => '',
                            'city' => '',
                            'state' => '',
                            'zip' => '',
                            'country' => '',
                        ],
                    ],
                ],
            ];

            
            // Send email
            Mail::to($email)->send(new NewsletterSubscription($email));

            $subscriber = $this->mailchimpServices->batchListMembers($members);
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Subscription successful! Check your email for confirmation.'
                ]);
            }
            return back()->with('success', 'Subscription successful! Check your email for confirmation.');
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'error' => true,
                    'message' => 'Failed to send confirmation email. Please try again later.'
                ], 500);
            }
            return back()->with('error', 'Failed to send confirmation email. Please try again later.');
        }
    }
}
