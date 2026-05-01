<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Note;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Service;
use App\Models\Purchase;
use App\Models\ServiceType;
use App\Models\UserForm;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use App\Mail\NewNoteMail;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{

    public function downloadNoteAttachment($id, $attachmentPath)
    {
        // Verify purchase exists and user has access
        $note = Note::where('id', $id)
            ->whereHas('purchase', function ($query) {
                $query->where('members', Auth::user()->team_id)
                    ->orWhereHas('submissions', function ($subQuery) {
                        $subQuery->where('user_id', Auth::user()->id);
                    });
            })
            ->first();

        // $note = Note::with('purchase')->where('id', $id)
        //     ->with('purchase.submissions')
        //     ->first();

        // dd($note);

        if (!$note) {
            abort(404, 'Note not found');
        }

        // dd($note, $attachmentPath);

        // Get note attachments
        $attachments = $note->attachments;

        // Find requested attachment
        $attachment = collect($attachments)->firstWhere('path', 'notes_attachments/' . $attachmentPath);

        if (!$attachment) {
            abort(404, 'Attachment not found');
        }

        $filePath = storage_path('app/private/' . $attachment['path']);

        if (!file_exists($filePath)) {
            abort(404, 'File not found');
        }

        return response()->file($filePath);
    }
    public function update(Request $request)
    {
        $user = Auth::user();

        // Determine if user is a Google user (has google_id)
        $isGoogleUser = !empty($user->google_id);

        // Build validation rules
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'gender' => ['nullable', 'string'],
            'date' => ['nullable', 'date'],
            'phone_number' => ['nullable', 'string', 'max:25'],
            'address_1' => ['nullable', 'string', 'max:255'],
            'address_2' => ['nullable', 'string', 'max:255'],
            'country' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'zip_code' => ['nullable', 'string', 'max:20'],
        ];

        // Password validation rules
        if ($isGoogleUser) {
            // If Google user, do not require current_password for password change
            $rules['new_password'] = ['nullable', 'confirmed', Password::defaults()];
        } else {
            $rules['current_password'] = ['nullable', 'required_with:new_password', 'current_password'];
            $rules['new_password'] = ['nullable', 'confirmed', Password::defaults()];
        }

        $request->validate($rules);

        // Update standard profile information
        foreach ($request->except(['profile_photo', 'current_password', 'new_password', 'new_password_confirmation', '_token', '_method']) as $key => $value) {
            $user->$key = $value;
        }

        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            // Delete old photo if it exists
            if ($user->profile_photo) {
                Storage::disk('public')->delete($user->profile_photo);
            }
            // Store new photo
            $user->avatar = $request->file('profile_photo')->store('profile-photos', 'public');
        }

        // Update password if a new one was provided
        if ($request->filled('new_password')) {
            $user->password = Hash::make($request->new_password);

            // If user was a Google user, remove google_id and make them a normal auth user
            // if ($isGoogleUser) {
            //     $user->google_id = null;
            // }
        }

        $user->save();

        return redirect()->route('auth.account')->with('status', 'Information updated successfully!');
    }



    public function exportToPDF($id)
    {
        // Fetch the data for the record
        $purchase = Purchase::where('submission_id', $id)
            ->with(['rcic:id,name,photo', 'servicess', 'submissions'])
            ->get()
            ->map(function ($purchase) {
                if ($purchase->meeting_time) {
                    $meetingData = json_decode($purchase->meeting_time, true);
                    $meetingTime = $meetingData['time'] ?? null;
                    $purchase->meeting_time = $meetingTime;

                    // Only set meeting time if it's in the future
                    if ($meetingTime > now()->setTimezone(getUserTimezone())->format('Y-m-d H:i:s')) {
                        $purchase->upcoming_meeting_time = $meetingTime;
                    } else {
                        $purchase->meeting_time = null;
                    }
                }
                return $purchase;
            });

        // dd($purchase);

        // Load the Blade view for PDF
        $pdf = Pdf::loadView('pdf.template', compact('purchase'));

        // Set paper size and orientation (optional)
        $pdf->setPaper('A4', 'portrait');

        // Download the PDF
        return $pdf->download('document_' . $id . '.pdf');
    }

    public function dashboard()
    {
        $user = Auth::user();
        $submissions = Auth::user()->submissions()->where('user_id', Auth::id())->get();
        $submissionIds = $submissions->pluck('id')->toArray();
        $services = Purchase::whereIn('submission_id', $submissionIds)
            ->with(['rcic:id,name,photo', 'servicess', 'submissions', 'form','userforms'])
            ->orderBy('created_at', 'desc')
            ->take(9)
            ->get()
            ->map(function ($purchase) {
                if ($purchase->meeting_time) {
                    $meetingData = json_decode($purchase->meeting_time, true);
                    $meetingTime = $meetingData['time'] ?? null;
                    $purchase->meeting_time = $meetingTime;

                    // Only set meeting time if it's in the future
                    if ($meetingTime > now()->setTimezone(getUserTimezone())->format('Y-m-d H:i:s')) {
                        $purchase->upcoming_meeting_time = $meetingTime;
                    } else {
                        $purchase->meeting_time = null;
                    }
                }
                return $purchase;
            });

        // dd($services);

        return view('user.dashboard', compact('user', 'services'));
    }

    public function services()
    {
        $services = Service::all();
        $preArrivalServices = ServiceType::with(['services' => function ($query) {
            $query->whereNull('parent_id');
        }])->where('id', 1)->first();

        $postArrivalServices = ServiceType::with(['services' => function ($query) {
            $query->whereNull('parent_id');
        }])->where('id', 4)->first();

        $document = ServiceType::with(['services' => function ($query) {
            $query->whereNull('parent_id');
        }])->where('id', 5)->first();

        $servicesTypes = collect([$preArrivalServices, $postArrivalServices, $document]);

        $user = Auth::user();
        $submissions = Auth::user()->submissions()->where('user_id', Auth::id())->get();
        $submissionIds = $submissions->pluck('id')->toArray();
        $servicess = Purchase::whereIn('submission_id', $submissionIds)
            ->with(['rcic:id,name,photo', 'servicess', 'submissions'])
            ->orderBy('created_at', 'desc')
            ->take(9)
            ->get()
            ->map(function ($purchase) {
                if ($purchase->meeting_time) {
                    $meetingData = json_decode($purchase->meeting_time, true);
                    $meetingTime = $meetingData['time'] ?? null;
                    $purchase->meeting_time = $meetingTime;

                    // Only set meeting time if it's in the future
                    if ($meetingTime > now()->setTimezone(getUserTimezone())->format('Y-m-d H:i:s')) {
                        $purchase->upcoming_meeting_time = $meetingTime;
                    } else {
                        $purchase->meeting_time = null;
                    }
                }
                return $purchase;
            });
        return view('user.services', compact('services', 'servicesTypes', 'user', 'servicess'));
    }

    public function purchaseHistory()
    {
        $user = Auth::user();
        $submissions = Auth::user()->submissions()->where('user_id', Auth::id())->get();
        $submissionIds = $submissions->pluck('id')->toArray();
        $purchases = Purchase::whereIn('submission_id', $submissionIds)
            ->with(['rcic:id,name,photo', 'servicess', 'submissions'])
            ->get()
            ->map(function ($purchase) {
                $userTimezone = getUserTimezone();
                if ($purchase->created_at) {
                    $purchase->created_at = \Carbon\Carbon::parse($purchase->created_at)->setTimezone($userTimezone);
                }
                return $purchase;
            });

        // dd($purchases);
        return view('user.purchase-history', compact('user', 'purchases'));
    }

    public function rcicList()
    {
        $user = Auth::user();
        $submissions = Auth::user()->submissions()->where('user_id', Auth::id())->get();
        $submissionIds = $submissions->pluck('id')->toArray();

        $purchases = Purchase::whereIn('submission_id', $submissionIds)
            ->with(['rcic'])
            ->get()
            ->map(function ($purchase) {
                if ($purchase->meeting_time) {
                    $meetingData = json_decode($purchase->meeting_time, true);
                    $meetingTime = $meetingData['time'] ?? null;
                    $purchase->meeting_time = $meetingTime;

                    // Set upcoming meeting if time is in future
                    if ($meetingTime && \Carbon\Carbon::parse($meetingTime, getUserTimezone())->isFuture()) {
                        $purchase->upcoming_meeting = $meetingTime;
                    } else {
                        $purchase->completed_meeting = $purchase->meeting_time;
                    }
                }

                return $purchase;
            });

        // dd($purchases, now()->setTimezone(getUserTimezone())->format('l, F j, Y \a\t h:i A'));
        return view('user.rcic', compact('user', 'purchases'));
    }

    public function account()
    {
        $user = Auth::user();
        return view('user.account', compact('user'));
    }


    public function addNote(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'purchase_id' => 'required|exists:purchases,id',
            'note' => 'required|string|max:5000',
            'attachments' => 'nullable|array', // Ensure attachments is an array
            'attachments.*' => 'file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048', // Validate each file (2MB max example)
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        try {
            $attachments = [];
            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $path = $file->store('notes_attachments', 'private');
                    $attachments[] = [
                        'name' => $file->getClientOriginalName(),
                        'path' => $path,
                    ];
                }
            }

            $note = Note::create([
                'purchase_id' => $request->purchase_id,
                'user_id' => Auth::id(),
                'note' => $request->note,
                'attachments' => $attachments,
            ]);

            // Send email notification
            $note->load('user', 'purchase.user', 'purchase.submissions.user', 'purchase.servicess');

            $adminEmails = ['support@visaverse.ca', 'visaverse.ca@gmail.com'];

            $sender = $note->user ?? null;
            $rcic = $note->purchase->user;
            $client = $note->purchase->submissions->user;

            if ($client && $rcic) {
                $recipient = null;
                $ccEmails = $adminEmails;

                if ($sender->id === $rcic->id) {
                    // RCIC added a note, email the client, cc rcic and admin
                    $recipient = $client;
                    $ccEmails[] = $rcic->email;
                } else if ($sender->id === $client->id) {
                    // Client added a note, email the RCIC, cc client and admin
                    $recipient = $rcic;
                    $ccEmails[] = $client->email;
                }

                // dd($recipient, $ccEmails,$note);
                

                if ($recipient) {
                    Mail::to($recipient->email)
                        ->cc($ccEmails)
                        ->send(new NewNoteMail($note));
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Note added successfully.',
                'note' => $note,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to add note: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function downloadServicePdf($id)
    {
        $purchase = UserForm::where('purchase_id', $id)
            ->where(function ($query) {
                if (Auth::user()->type === 'rcic') {
                    $query->whereHas('purchase', function ($q) {
                        $q->where('members', '!=', Auth::id());
                    });
                } else {
                    $query->where('user_id', Auth::id());
                }
            })
            ->firstOrFail();

        if (!$purchase) {
            abort(404);
        }

        $pdf = Pdf::loadView('pdf.service-template', compact('purchase'));

        // ✅ Add pagination here instead of Blade
        $pdf->setOption('isPhpEnabled', true);
        $pdf->setOption('isHtml5ParserEnabled', true);
        $pdf->setOption('isRemoteEnabled', true);

        return $pdf->download($purchase->form->name . '-' . $purchase->user->name . '.pdf');
    }
}
