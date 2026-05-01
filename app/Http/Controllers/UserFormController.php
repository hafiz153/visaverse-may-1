<?php

namespace App\Http\Controllers;

use App\Mail\CommentNotification;
use App\Mail\FormSubmissionNotification;
use App\Models\FormBuilder;
use App\Models\Purchase;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\UserForm;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class UserFormController extends Controller
{




    public function store(Request $request)
    {
        // dd($request->all());

        try {
            // Common data for both draft and submit
            $form = FormBuilder::find($request->form_id);

            $purchase = Purchase::with('submissions')
                ->where('formurl', $form->id)
                ->where('id', $request->purchase_id)
                ->whereHas('submissions', function ($query) {
                    $query->where('user_id', auth()->id());
                })
                ->first();

            if (!$form || !$purchase) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid form or purchase record.',
                ], 400);
            }

            $service = Service::where('id', $purchase->services)->first();

            if (!$service) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid service record.',
                ], 400);
            }

            // Find users where teamid matches purchase user id
            $rcic = User::where('team_id', $purchase->members)->first();

            // Check if the current user is one of the purchase's submitters
            $userSubmission = $purchase->submissions->where('user_id', auth()->id())->first();
            if (!$userSubmission) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'You have not purchased this service.',
                ], 400);
            }

            // Determine action and status
            $isDraft = $request->input('save_action') === 'draft';
            $status = $isDraft ? 'draft' : 'pending';

            // Prepare form data for saving
            $formData = $request->except(['_token', 'form_name', 'form_id', 'save_action', 'language']);

            // Always set both form_data and updated_data to avoid SQL error
            $updateData = [
                'form_data'    => json_encode($formData),
                'updated_data' => json_encode($formData),
                'language'     => $request->language,
                'status'       => $status,
            ];

            // Use updateOrCreate to handle both new drafts and updating existing ones
            $userForm = UserForm::updateOrCreate(
                [
                    'user_id'     => auth()->id(),
                    'form_id'     => $request->form_id,
                    'service_id'  => $service->id,
                    'purchase_id' => $purchase->id,
                ],
                $updateData
            );

            if (!$isDraft) {
                // Send email to admin notifying of new form submission
                try {
                    $adminEmail = 'visaverse.ca@gmail.com';
                    $user = auth()->user();

                    $mailData = [
                        'user'    => $user,
                        'service' => $service,
                        'rcic'    => $rcic
                    ];

                    Mail::to([$adminEmail, 'support@visaverse.ca'])->send(new FormSubmissionNotification($mailData));
                } catch (\Exception $mailEx) {
                    // Optionally log the error, but don't fail the main request
                }
            }

            return response()->json([
                'status'  => 'success',
                'message' => $isDraft ? 'Draft saved successfully' : 'Form submitted successfully'
            ], $isDraft ? 200 : 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
                'error' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * Display the specified user form.
     */
    public function show($id)
    {
        // dd($id);
        $purchase = Purchase::where('members', auth()->user()->team_id)->where('id', $id)->first();

        if (!$purchase) {
            abort(404);
        }
        // $services = Service::where('id', $purchase->services)->first();
        $form = FormBuilder::where('id', $purchase->formurl)->first();
        $userForm = UserForm::where('form_id', $form->id)
            ->where('purchase_id', $id)
            ->first();

        // if ($userForm) {
        //     $userForm->form_data = json_decode($userForm->form_data, true);
        // }

        // dd($purchase, $services, $form, $userForm);
        return view('user.userform.show', compact('userForm', 'form'));
    }


    /**
     * Update the specified user form in storage.
     */
    public function update(Request $request, $id)
    {
        // dd($request->all(), $id);
        try {
            $formData = $request->except(['_token', 'form_name', 'form_id', '_method']);
            $userForm = UserForm::where('form_id', $id)
                ->where('purchase_id', $request->purchase_id)
                ->update([
                    'updated_data' => json_encode($formData),
                    'status' => 'pending',
                ]);

            return response()->json([
                'success' => true,
                'status' => 'success',
                'message' => 'Form submitted successfully1',
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'status' => 'error',
                'message' => 'Failed to submit form',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function addComment(Request $request, $id)
    {
        $validator = validator($request->all(), [
            'comment' => 'required|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => ['comment' => ['Comment is required and must be less than 1000 characters']],
            ], 422);
        }

        // dd($request->all(), $id);

        $userForm = UserForm::where('id', $id)->first();

        if (!$userForm) {
            return response()->json([
                'success' => false,
                'message' => 'Form not found',
            ], 404);
        }

        // Get existing comments array or initialize empty array if null
        $comments = $userForm->comments ?? [];

        // Create new comment array with user details and timestamp
        $newComment = [
            'user_id' => auth()->id(),
            'user_name' => auth()->user()->name,
            'comment' => $request->comment,
            'created_at' => now()->toDateTimeString(),
        ];

        // Add new comment to beginning of comments array
        array_unshift($comments, $newComment);

        // Update form with new comments array
        $userForm->comments = $comments;
        $userForm->save();


        // Send email notifications
        try {
            $user = User::find($userForm->user_id);
            $rcic = User::where('id', Auth::user()->id)->first();

            $mailData = [
                'user' => $user,
                'comment' => $newComment,
                'rcic' => $rcic
            ];

            // Send to user
            Mail::to($user->email)
                ->cc(['visaverse.ca@gmail.com', 'support@visaverse.ca', $rcic->email])
                ->send(new CommentNotification($mailData));
        } catch (\Exception $mailEx) {
            Log::error('Failed to send comment notification email: ' . $mailEx->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Comment added successfully.',
            'comment' => $newComment,
        ]);
    }
}
