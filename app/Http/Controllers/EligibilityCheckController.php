<?php

namespace App\Http\Controllers;

use App\Http\Requests\EducationRequest;
use App\Http\Requests\PRResidenceExtensionRequest;
use App\Http\Requests\PRResidenceRequest;
use App\Http\Requests\VisitorRequest;
use App\Mail\EducationMail;
use App\Mail\WorkPermitMail;
use Illuminate\Support\Facades\Mail;
use App\Http\Requests\WorkPermitRequest;
use App\Mail\PRResidenceExtensionMail;
use App\Mail\PRResidenceMail;
use App\Mail\VisitorMail;
use App\Models\Service;
use Illuminate\Http\Request;

class EligibilityCheckController extends Controller
{
    public function education(EducationRequest $request)
    {
        // dd($request->all());
        $data = $request->validated();
        $data['form_name'] = 'Education Form';

        // Send mail to admin (replace with your admin email)
        Mail::to(['visaverse.ca@gmail.com', 'support@visaverse.ca'])->send(new EducationMail($data));

        return response()->json([
            'success' => true,
            'message' => 'Eligibility check form submitted successfully'
        ]);
    }

    public function workPermit(WorkPermitRequest $request)
    {
        $data = $request->validated();

        $data['form_name'] = 'Work Permit Form';

        // Send mail to admin
        Mail::to(['visaverse.ca@gmail.com', 'support@visaverse.ca'])->send(new WorkPermitMail($data));

        return response()->json([
            'success' => true,
            'message' => 'Work permit eligibility check submitted successfully'
        ]);
    }

    public function visitor(VisitorRequest $request)
    {
        $data = $request->validated();
        $data['form_name'] = 'Visitor Form';


        // Send mail to admin
        Mail::to(['visaverse.ca@gmail.com', 'support@visaverse.ca'])->send(new VisitorMail($data));

        return response()->json([
            'success' => true,
            'message' => 'Visitor visa eligibility check submitted successfully'
        ]);
    }

    public function prResidence(PRResidenceRequest $request)
    {
        $data = $request->validated();
        $data['form_name'] = 'PR Residence Form';


        // Send mail to admin
        Mail::to(['visaverse.ca@gmail.com', 'support@visaverse.ca'])->send(new PRResidenceMail($data));

        return response()->json([
            'success' => true,
            'message' => 'PR Residence eligibility check submitted successfully'
        ]);
    }

    public function prResidenceExtension(PRResidenceExtensionRequest $request)
    {
        $data = $request->validated();
        $data['form_name'] = 'PR Residence Extension Form';


        // Send mail to admin
        Mail::to(['visaverse.ca@gmail.com', 'support@visaverse.ca'])->send(new PRResidenceExtensionMail($data));

        return response()->json([
            'success' => true,
            'message' => 'PR Residence extension eligibility check submitted successfully'
        ]);
    }

    public function processingTime(Request $request)
    {
        $service = Service::find($request->input('application_type'));

        $data = [
            'name' => $service->name,
            'processing_time' => $service->processing_time
        ];

        return response()->json($data);
    }
}