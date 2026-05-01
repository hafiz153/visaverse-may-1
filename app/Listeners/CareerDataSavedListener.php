<?php

namespace App\Listeners;

use App\Mail\ApplyJob;
use App\Events\ApplyCareer;
use App\Models\ApplyCareerCandidate;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

class CareerDataSavedListener
{


    /**
     * @param ApplyCareer $event
     * @return JsonResponse
     */
    public function handle(ApplyCareer $event): JsonResponse
    {
        try {
            $data = [
                'name' => $event->data['full_name'],
                'email' => $event->data['email'],
                'phone' => $event->data['phone'],
                'career_id' => $event->data['career_id'],
                'status' => 1,
                'created_at' => now(),
            ];

            // upload resume file and save file name
            if (is_a($event->data['resume'], 'Illuminate\Http\UploadedFile')) {
                $file = $event->data['resume'];
                $filename = time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/career'), $filename);
                $data['resume'] = $filename;
            }



            ApplyCareerCandidate::insert($data);

             $data['resume_file'] = $event->data['resume'];

            Mail::to('tanjil@notionhive.com')->send(new ApplyJob($data));

            return response()->json([
                'success' => true,
                'message' => 'Your application has been submitted successfully. We will contact you soon.'
            ], 200);
        } catch (\Throwable $th) {
           return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again later.'
            ], 500);
        }
    }
}
