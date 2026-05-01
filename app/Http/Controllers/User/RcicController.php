<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Service;
use App\Models\Purchase;
use App\Models\ServiceType;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use App\Mail\StatusUpdateMail;
use Illuminate\Support\Facades\Mail;
use App\Models\Note;
use Illuminate\Support\Facades\Validator;
use App\Mail\SetMeetingMail;

class RcicController extends Controller
{

    public function setMeetingLink(Request $request)
    {
        $request->validate([
            'purchase_id' => 'required|exists:purchases,id',
            'meeting_link' => 'required|url'
        ]);

        try {
            $purchase = Purchase::with(['user', 'submissions.user', 'servicess'])->findOrFail($request->purchase_id);
            $purchase->meeting_link = $request->meeting_link;
            $purchase->save();

            // Send email to user, with CC to admin and RCIC
            if ($purchase->submissions->user && $purchase->submissions->user->email) {
                $adminEmails = ['support@visaverse.ca', 'visaverse.ca@gmail.com'];
                $ccEmails = array_merge($adminEmails, [$purchase->user->email]);

                Mail::to($purchase->submissions->user->email)
                    ->cc($ccEmails)
                    ->send(new SetMeetingMail($purchase));
            }

            return response()->json([
                'success' => true,
                'message' => 'Meeting link updated successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update meeting link: ' . $e->getMessage()
            ], 500);
        }
    }

    public function downloadDocuments(Request $request, $id)
    {
        $purchase = Purchase::findOrFail($id);

        try {
            $documents = json_decode($purchase->documents);
            if (empty($documents)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No documents found.'
                ], 404);
            }

            // Ensure the temp directory exists
            $tempDir = storage_path('app/temp');
            if (!file_exists($tempDir)) {
                if (!mkdir($tempDir, 0775, true) && !is_dir($tempDir)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Failed to create temporary directory for zip file.'
                    ], 500);
                }
            }

            // Create a temporary zip file
            $zipFileName = 'documents_' . $id . '_' . uniqid() . '.zip';
            $zipPath = $tempDir . '/' . $zipFileName;

            // Create zip archive
            $zip = new \ZipArchive();
            $openResult = $zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
            if ($openResult === TRUE) {
                $filesAdded = false;
                foreach ($documents as $document) {
                    $filePath = storage_path('app/private/' . $document);
                    if (file_exists($filePath)) {
                        // Get just the filename without the path
                        $filename = basename($document);
                        $zip->addFile($filePath, $filename);
                        $filesAdded = true;
                    }
                }
                $zip->close();

                if (!$filesAdded) {
                    // Remove the empty zip file
                    if (file_exists($zipPath)) {
                        unlink($zipPath);
                    }
                    return response()->json([
                        'success' => false,
                        'message' => 'No valid documents found to add to zip.'
                    ], 404);
                }

                // Set the correct headers for download
                $headers = [
                    'Content-Type' => 'application/zip',
                    'Content-Disposition' => 'attachment; filename="' . $zipFileName . '"',
                ];

                // Download the zip file and then delete it
                return response()->download($zipPath, $zipFileName, $headers)->deleteFileAfterSend(true);
            } else {
                $errorMsg = 'Could not create zip file. ';
                switch ($openResult) {
                    case \ZipArchive::ER_EXISTS:
                        $errorMsg .= 'File already exists.';
                        break;
                    case \ZipArchive::ER_INCONS:
                        $errorMsg .= 'Zip archive inconsistent.';
                        break;
                    case \ZipArchive::ER_MEMORY:
                        $errorMsg .= 'Malloc failure.';
                        break;
                    case \ZipArchive::ER_NOENT:
                        $errorMsg .= 'No such file.';
                        break;
                    case \ZipArchive::ER_NOZIP:
                        $errorMsg .= 'Not a zip archive.';
                        break;
                    case \ZipArchive::ER_OPEN:
                        $errorMsg .= 'Can\'t open file.';
                        break;
                    case \ZipArchive::ER_READ:
                        $errorMsg .= 'Read error.';
                        break;
                    case \ZipArchive::ER_SEEK:
                        $errorMsg .= 'Seek error.';
                        break;
                    default:
                        $errorMsg .= 'Unknown error code: ' . $openResult;
                }
                return response()->json([
                    'success' => false,
                    'message' => $errorMsg
                ], 500);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to download document.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function update(Request $request)
    {

        // dd($request->all());
        $user = Auth::user();

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],

            // Add other profile fields here as needed
            'gender' => ['nullable', 'string'],
            'date' => ['nullable', 'date'],
            'phone_number' => ['nullable', 'string', 'max:25'],
            'address_1' => ['nullable', 'string', 'max:255'],
            'address_2' => ['nullable', 'string', 'max:255'],
            'country' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'zip_code' => ['nullable', 'string', 'max:20'],
            'rcic_number' => ['nullable', 'string', 'max:255'],
            'experience_years' => ['nullable', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'linkedin_profile' => ['nullable', 'string', 'max:255', 'url'],

            // Password validation rules
            'current_password' => ['nullable', 'required_with:new_password', 'current_password'],
            'new_password' => ['nullable', 'confirmed', Password::defaults()],
        ]);


        // Update standard profile information
        $user->fill($request->except('profile_photo', 'current_password', 'new_password', 'new_password_confirmation', '_token', '_method'));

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
        }
        // dd($request->all(), $user);


        $user->save();

        return redirect()->route('auth.rcic.account')->with('status', 'Information updated successfully!');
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
        $purchases = Purchase::where('members', $user->team_id)
            ->with(['rcic:id,name,photo', 'servicess', 'submissions'])
            ->get()
            ->map(function ($purchase) {
                if ($purchase->meeting_time) {
                    $meetingData = json_decode($purchase->meeting_time, true);
                    $meetingTime = $meetingData['consultant_time'] ?? null;
                    $purchase->meeting_time = $meetingTime ? \Carbon\Carbon::parse($meetingTime)->format('Y-m-d H:i:s') : null;

                    // Only set meeting time if it's in the future
                    if ($meetingTime > now()->setTimezone(getUserTimezone())->format('Y-m-d H:i:s')) {
                        $purchase->upcoming_meeting_time = $meetingTime ? \Carbon\Carbon::parse($meetingTime)->format('Y-m-d H:i:s') : null;
                    } else {
                        $purchase->meeting_time = null;
                    }
                }
                return $purchase;
            });

        // Count upcoming meetings
        $upcomingMeetingsCount = $purchases->filter(function ($purchase) {
            return !empty($purchase->upcoming_meeting_time);
        })->count();

        // Count purchases in current month
        $currentMonthPurchases = $purchases->filter(function ($purchase) {
            return \Carbon\Carbon::parse($purchase->created_at)->isCurrentMonth();
        })->count();

        // Count pending purchases for specific services
        $pendingPurchases = $purchases->filter(function ($purchase) {
            return $purchase->status === 'pending' &&
                $purchase->formurl !== null;
        })->count();

        // Count current month purchases for specific services
        $currentMonthSpecificPurchases = $purchases->filter(function ($purchase) {
            return $purchase->status === 'pending' &&
                $purchase->formurl !== null &&
                \Carbon\Carbon::parse($purchase->created_at)->isCurrentMonth();
        })->count();


        $totalActiveClient = $purchases->filter(function ($purchase) {
            return $purchase->status != 'completed' && $purchase->status != 'cancelled';
        })
            ->count();

        $newDocumentSubmission = $purchases->filter(function ($purchase) {
            return $purchase->status == 'pending' && $purchase->documents != null;
        })
            ->count();

        $currentMonthNewDocumentSubmission = $purchases->filter(function ($purchase) {
            return $purchase->status == 'pending' &&
                $purchase->documents != null &&
                \Carbon\Carbon::parse($purchase->created_at)->greaterThan(now()->subHours(48));
        })
            ->count();

        // Get service purchase counts for chart
        $servicePurchaseCounts = $purchases->groupBy('services')
            ->map(function ($group) {
                return $group->count();
            });

        $services = Service::whereIn('id', $servicePurchaseCounts->keys())
            ->with('parent')
            ->get()
            ->mapWithKeys(function ($service) {
                $name = $service->parent
                    ? $service->parent->name
                    : $service->name;
                return [$service->id => $name];
            });

        $chartData = [
            'labels' => $services->values()->toArray(),
            'datasets' => $servicePurchaseCounts->values()->toArray(),
        ];


        $purchases->chartData = $chartData;

        // dd($purchases);

        // Add counts to the purchases collection
        $purchases->upcomingMeetings = $upcomingMeetingsCount;
        $purchases->currentMonthPurchases = $currentMonthPurchases;
        $purchases->pendingPurchases = $pendingPurchases;
        $purchases->currentMonthSpecificPurchases = $currentMonthSpecificPurchases;
        $purchases->totalActiveClient = $totalActiveClient;
        $purchases->newDocumentSubmission = $newDocumentSubmission;
        $purchases->currentMonthNewDocumentSubmission = $currentMonthNewDocumentSubmission;
        // dd($purchases);




        // dd($purchases, $serviceIds, $services);
        return view('rcic.dashboard', compact('user', 'purchases'));
    }

    public function client()
    {
        // $services = Service::all();
        // $preArrivalServices = ServiceType::with('services')->where('id', 1)->first();
        // $postArrivalServices = ServiceType::with('services')->where('id', 4)->first();
        // $document = ServiceType::with('services')->where('id', 5)->first();
        // $servicesTypes = collect([$preArrivalServices, $postArrivalServices, $document]);

        $user = Auth::user();
        $purchases = Purchase::where('members', $user->team_id)
            ->with(['rcic:id,name,photo', 'servicess', 'submissions'])
            ->get();

        // dd($purchases);
        return view('rcic.client', compact('purchases'));
    }

    public function formReview()
    {
        $user = Auth::user();
        $purchases = Purchase::where('members', $user->team_id)
            ->whereNotNull('formurl')
            ->with(['rcic:id,name,photo', 'servicess', 'submissions'])
            ->join('userform', 'purchases.id', '=', 'userform.purchase_id')
            ->select('purchases.*', 'userform.language')
            ->get();

        // dd($purchases);

        return view('rcic.form-review', compact('purchases'));
    }


    public function meetings()
    {
        $user = Auth::user();
        $purchases = Purchase::where('members', $user->team_id)
            ->with(['rcic:id,name,photo', 'servicess', 'submissions'])
            ->get()
            ->map(function ($purchase) {
                if ($purchase->meeting_time) {
                    $meetingData = json_decode($purchase->meeting_time, true);
                    $meetingTime = $meetingData['consultant_time'] ?? null;
                    $purchase->meeting_time = $meetingTime ? \Carbon\Carbon::parse($meetingTime)->format('Y-m-d H:i:s') : null;

                    // Only include meetings that are in the future
                    if ($meetingTime && \Carbon\Carbon::parse($meetingTime)->isFuture()) {
                        $purchase->upcoming_meeting_time = \Carbon\Carbon::parse($meetingTime)->format('Y-m-d H:i:s');
                    } else {
                        $purchase->meeting_time = null;
                        $purchase->completed_meeting_time = \Carbon\Carbon::parse($meetingTime)->format('Y-m-d H:i:s');
                    }
                }
                return $purchase;
            });

        // Count completed and upcoming meetings
        // $completedMeetings = $purchases->filter(function ($purchase) {
        //     return !empty($purchase->completed_meeting_time);
        // })->count();

        // $upcomingMeetings = $purchases->filter(function ($purchase) {
        //     return !empty($purchase->upcoming_meeting_time);
        // })->count();

        // $purchases->completedMeetings = $completedMeetings;
        // $purchases->upcomingMeetings = $upcomingMeetings;

        // dd($purchases);

        return view('rcic.meetings', compact('purchases'));
    }


    public function account()
    {
        $user = Auth::user();
        return view('rcic.account', compact('user'));
    }

    public function updateStatus(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'purchase_id' => 'required|exists:purchases,id',
            'status' => 'required',
        ]);

        $purchase = Purchase::with(['user', 'rcic.user', 'servicess'])->find($request->purchase_id);
        $history = [
            'status' => $request->status,
            'timestamp' => now()->setTimezone(getUserTimezone())->toDateTimeString(),
            'previous_status' => $purchase->status
        ];


        try {
            $purchase->status = $request->status;
            $purchase->history = $purchase->history ?
                json_encode(array_merge(json_decode($purchase->history, true) ?? [], [$history])) :
                json_encode([$history]);
            $purchase->save();

            // Send email notifications
            if ($purchase->submissions->user && $purchase->submissions->user->email) {
                // Send to user with RCIC and admin in CC
                $adminEmails = ['support@visaverse.ca', 'visaverse.ca@gmail.com'];
                $ccEmails = array_merge($adminEmails, [$purchase->user->email]);

                Mail::to($purchase->submissions->user->email)
                    ->cc($ccEmails)
                    ->send(new StatusUpdateMail($purchase, $request->status));
            }

            return response()->json([
                'success' => true,
                'message' => 'Status updated successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update status: ' . $e->getMessage(),
                'current_status' => $purchase->status
            ], 500);
        }
    }
}
