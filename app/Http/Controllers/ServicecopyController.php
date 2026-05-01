<?php

namespace App\Http\Controllers;

use App\Mail\PurchaseMail;
use App\Models\Service;
use App\Models\ServiceType;
use App\Models\Team;
use App\Models\Submissions;
use App\Models\Purchase;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Stripe\PaymentIntent;
use Stripe\Stripe;

class ServicecopyController extends Controller
{

    // In a controller
    public function clearSession()
    {
        session()->forget(['purchase_flow_state', 'selected_services']);
        return redirect('/');
    }
    /**
     * Displays the purchase page with services, team members, and purchase state.
     */
    public function showPurchasePage()
    {
        $servicesTypes = ServiceType::with(['services' => function ($query) {
            $query->whereNotIn('id', Session::get('selected_services', []));
        }])->get();
        $rcicMembers = Team::where('category_id', 25)->get();
        $postservices = Service::whereIn('service_type_id', ['4', '5'])->get();
        $teams = Team::where('category_id', '!=', 25)->get();

        // MODIFIED: The state now tracks 'meeting_times' (plural) as an array.
        $purchaseState = Session::get('purchase_flow_state', [
            'services' => array_unique(Session::get('selected_services', [])),
            'consultants' => [],
            'delivery_details' => [],
            'current_tab' => 1,
            'meeting_times' => [], // Changed from meeting_time
            'dependency_data' => [], // New: Store dependency fields
        ]);

        $selectedServiceKeys = $purchaseState['services'] ?? [];
        $selectedServices = Service::whereIn('id', $selectedServiceKeys)->get();
        $total = $selectedServices->sum('price');

        return view('purchase.page', [
            'servicesTypes' => $servicesTypes,
            'rcicMembers' => $rcicMembers,
            'postservices' => $postservices,
            'teams' => $teams,
            'selectedServices' => $selectedServices,
            'total' => $total,
            'purchaseState' => $purchaseState,
        ]);
    }

    /**
     * Handles adding or removing services from the cart via AJAX.
     */
    public function updateServices(Request $request)
    {
        $validated = $request->validate([
            'serviceKey' => 'required|integer',
            'action' => 'required|string|in:add,remove'
        ]);

        $serviceId = $validated['serviceKey'];
        $action = $validated['action'];
        $selectedServices = Session::get('selected_services', []);

        if ($action === 'add' && !in_array($serviceId, $selectedServices)) {
            $selectedServices[] = $serviceId;
        } elseif ($action === 'remove') {
            $selectedServices = array_values(array_diff($selectedServices, [$serviceId]));
        }

        Session::put('selected_services', array_unique($selectedServices));
        $selectedServicesData = Service::whereIn('id', $selectedServices)->get();
        $servicesTypes = ServiceType::with(['services' => function ($query) use ($selectedServices) {
            $query->whereNotIn('id', $selectedServices);
        }])->get();
        $total = $selectedServicesData->sum('price');

        return response()->json([
            'selected_services_html' => view('blocks.service_purchase.partials.selected_services', ['services' => $selectedServicesData])->render(),
            'available_services_html' => view('blocks.service_purchase.partials.available_services', ['servicesTypes' => $servicesTypes])->render(),
            'summary_html' => view('blocks.service_purchase.partials.summary', ['services' => $selectedServicesData, 'total' => $total, 'purchaseState' => []])->render(),
        ]);
    }

    /**
     * Get availability for a specific team member.
     */
    public function getTeamAvailability(Team $team)
    {
        return response()->json([
            'unavailable_days' => $team->unavailable_days ?? [],
            'unavailable_times' => $team->unavailable_times ?? [],
        ]);
    }

    /**
     * Saves the guest's current progress to the session.
     */
    public function saveState(Request $request)
    {
        try {
            // Log the incoming request for debugging
            Log::info('Save State Request:', $request->all());

            $validated = $request->validate([
                'services' => 'required|array',
                'services.*' => 'integer',
                'consultants' => 'present|array',
                'delivery_details' => 'required|array',
                'current_tab' => 'required|integer',
                'meeting_times' => 'nullable|array',
                'uploaded_files' => 'nullable|array', // Validate file metadata
                'uploaded_files.*.name' => 'string', // File name
                'uploaded_files.*.size' => 'integer', // File size in bytes
                'uploaded_files.*.server_path' => 'string', // Server path
                // Dependency fields validation
                'service_17_looking_for' => 'nullable|string|in:buy,sell,rent',
                'service_17_property_address' => 'nullable|string',
                'service_17_property_type' => 'nullable|string|in:house,condo,apartment,land,commercial',
                'service_17_bedrooms' => 'nullable|integer',
                'service_17_bathrooms' => 'nullable|integer',
                'service_17_square_footage' => 'nullable|integer',
                'service_17_budget' => 'nullable|numeric',
                'service_17_city' => 'nullable|string',
                'service_17_school_district' => 'nullable|string',
                'service_17_distance' => 'nullable|string',
                'service_17_timeframe' => 'nullable|string|in:immediately,1-3_months,3-6_months,just_browsing',
                'service_13_date' => 'nullable|date',
                'service_13_time' => 'nullable|date_format:H:i',
                'service_13_place' => 'nullable|string',
                'service_14_start_date' => 'nullable|date',
                'service_14_preferred_slot' => 'nullable|string|in:morning,afternoon',
                'service_28_form' => 'nullable|string',
            ]);

            $state = [
                'services' => array_unique($validated['services']),
                'consultants' => $validated['consultants'],
                'delivery_details' => $validated['delivery_details'],
                'current_tab' => $validated['current_tab'],
                'meeting_times' => $validated['meeting_times'] ?? [],
                'dependency_data' => [], // Initialize dependency data
                'uploaded_files' => $validated['uploaded_files'] ?? [], // Store file metadata
            ];

            // Store dependency fields based on selected services
            $dependencyData = [];
            if (in_array(17, $validated['services'])) {
                $dependencyData['service_17'] = [
                    'looking_for' => $validated['service_17_looking_for'],
                    'property_address' => $validated['service_17_property_address'],
                    'property_type' => $validated['service_17_property_type'],
                    'bedrooms' => $validated['service_17_bedrooms'],
                    'bathrooms' => $validated['service_17_bathrooms'],
                    'square_footage' => $validated['service_17_square_footage'],
                    'budget' => $validated['service_17_budget'],
                    'city' => $validated['service_17_city'],
                    'school_district' => $validated['service_17_school_district'],
                    'distance' => $validated['service_17_distance'],
                    'timeframe' => $validated['service_17_timeframe'],
                ];
            }
            if (in_array(13, $validated['services'])) {
                $dependencyData['service_13'] = [
                    'date' => $validated['service_13_date'],
                    'time' => $validated['service_13_time'],
                    'place' => $validated['service_13_place'],
                ];
            }
            if (in_array(14, $validated['services'])) {
                $dependencyData['service_14'] = [
                    'start_date' => $validated['service_14_start_date'],
                    'preferred_slot' => $validated['service_14_preferred_slot'],
                ];
            }
            if (in_array(28, $validated['services'])) {
                $dependencyData['service_28'] = [
                    'form' => $validated['service_28_form'],
                ];
            }
            $state['dependency_data'] = $dependencyData;

            Session::put('purchase_flow_state', $state);
            Session::put('selected_services', array_unique($validated['services']));

            return response()->json(['success' => true, 'message' => 'State saved successfully.']);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation Error in saveState: ' . $e->getMessage(), $e->errors());
            return response()->json(['success' => false, 'message' => 'Validation failed.', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            Log::error('Save State Failed: ' . $e->getMessage(), $request->all());
            return response()->json(['success' => false, 'message' => 'Failed to save state.', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Creates a Stripe Payment Intent.
     */
    public function createPaymentIntent(Request $request)
    {
        try {
            Stripe::setApiKey(env('STRIPE_SECRET'));
            $serviceIds = $request->input('services', []);
            $services = Service::whereIn('id', $serviceIds)->get();
            $subtotal = $services->sum('price');
            $vatRate = getVatTax() ?? 13; // e.g., 13% GST/HST
            $totalAmount = $subtotal * (1 + ($vatRate / 100));
            $amountInCents = (int)round($totalAmount * 100);

            if ($amountInCents < 50) {
                return response()->json(['clientSecret' => null]);
            }

            $paymentIntent = PaymentIntent::create([
                'amount' => $amountInCents,
                'currency' => 'cad',
                'automatic_payment_methods' => ['enabled' => true],
            ]);

            return response()->json(['clientSecret' => $paymentIntent->client_secret]);
        } catch (\Exception $e) {
            Log::error('Create Payment Intent failed: ' . $e->getMessage());
            return response()->json(['message' => 'Could not initialize payment system.'], 500);
        }
    }


    /**
     * Handles the final purchase submission for an authenticated user.
     */
    public function submitPurchase(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'services' => 'required|array',
                'consultants' => 'required|array',
                'delivery_details' => 'required|array',
                'coupon_code' => 'nullable|string',
                'meeting_times' => 'nullable|array',
                'payment_intent_id' => 'required|string',
                'uploaded_files' => 'nullable|array',
                'uploaded_files.*.name' => 'required|string',
                'uploaded_files.*.size' => 'required|integer|max:10485760', // 10MB max
                'uploaded_files.*.server_path' => 'required|string',
                'service_17_looking_for' => 'nullable|string|in:buy,sell,rent',
                'service_17_property_address' => 'nullable|string',
                'service_17_property_type' => 'nullable|string|in:house,condo,apartment,land,commercial',
                'service_17_bedrooms' => 'nullable|integer',
                'service_17_bathrooms' => 'nullable|integer',
                'service_17_square_footage' => 'nullable|integer',
                'service_17_budget' => 'nullable|numeric',
                'service_17_city' => 'nullable|string',
                'service_17_school_district' => 'nullable|string',
                'service_17_distance' => 'nullable|string',
                'service_17_timeframe' => 'nullable|string|in:immediately,1-3_months,3-6_months,just_browsing',
                'service_13_date' => 'nullable|date',
                'service_13_time' => 'nullable|date_format:H:i',
                'service_13_place' => 'nullable|string',
                'service_14_start_date' => 'nullable|date',
                'service_14_preferred_slot' => 'nullable|string|in:morning,afternoon',
                'service_28_form' => 'nullable|string',
            ]);

            // Step 1: Verify the Payment Intent from Stripe
            Stripe::setApiKey(env('STRIPE_SECRET'));
            $intent = PaymentIntent::retrieve($validatedData['payment_intent_id']);
            if ($intent->status !== 'succeeded') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Payment was not successful. Please try again.',
                    'stripe_status' => $intent->status
                ], 400);
            }

            // Step 2: Calculate totals and check coupon
            $services = Service::whereIn('id', $validatedData['services'])->get();
            $subtotal = $services->sum('price');
            $discount = 0;

            if (!empty($validatedData['coupon_code'])) {
                $coupon = Coupon::where('code', $validatedData['coupon_code'])->first();
                if ($coupon && $coupon->status == 1 && ($coupon->expires_at === null || $coupon->expires_at > now()) && ($coupon->usage_limit === null || $coupon->used_count < $coupon->usage_limit)) {
                    $discount = $coupon->discount_amount;
                }
            }

            $vatRate = getVatTax() ?? 13;
            $vat = ($subtotal - $discount) * ($vatRate / 100);
            $total = $subtotal - $discount + $vat;

            // Step 3: Handle file uploads to private disk for service ID 26
            $filePaths = [];
            if (in_array(26, $validatedData['services']) && $request->hasFile('documents')) {
                foreach ($request->file('documents') as $document) {
                    $fileName = time() . '_' . $document->getClientOriginalName();
                    $path = $document->storeAs('uploads', $fileName, 'private');
                    $filePaths[] = $path;
                }
            }

            // Step 4: Create dependency data for relevant services
            $dependencyData = [];
            if (in_array(17, $validatedData['services'])) {
                $dependencyData[17] = [
                    'looking_for' => $validatedData['service_17_looking_for'],
                    'property_address' => $validatedData['service_17_property_address'],
                    'property_type' => $validatedData['service_17_property_type'],
                    'bedrooms' => $validatedData['service_17_bedrooms'],
                    'bathrooms' => $validatedData['service_17_bathrooms'],
                    'square_footage' => $validatedData['service_17_square_footage'],
                    'budget' => $validatedData['service_17_budget'],
                    'city' => $validatedData['service_17_city'],
                    'school_district' => $validatedData['service_17_school_district'],
                    'distance' => $validatedData['service_17_distance'],
                    'timeframe' => $validatedData['service_17_timeframe'],
                ];
            }
            if (in_array(13, $validatedData['services'])) {
                $dependencyData[13] = [
                    'date' => $validatedData['service_13_date'],
                    'time' => $validatedData['service_13_time'],
                    'place' => $validatedData['service_13_place'],
                ];
            }
            if (in_array(14, $validatedData['services'])) {
                $dependencyData[14] = [
                    'start_date' => $validatedData['service_14_start_date'],
                    'preferred_slot' => $validatedData['service_14_preferred_slot'],
                ];
            }
            if (in_array(28, $validatedData['services'])) {
                $dependencyData[28] = [
                    'form' => $validatedData['service_28_form'],
                ];
            }

            // Step 5: Create submission record
            $submission = new Submissions();
            $submission->user_id = auth()->id();
            $submission->order_id = generateOrderId();
            $submission->name = $validatedData['delivery_details']['full_name'];
            $submission->email = $validatedData['delivery_details']['email'];
            $submission->phone = $validatedData['delivery_details']['phone-number'];
            $submission->city = $validatedData['delivery_details']['city'];
            $submission->zip_code = $validatedData['delivery_details']['zip_code'];
            $submission->street_address = $validatedData['delivery_details']['street_address'];
            $submission->notes = $validatedData['delivery_details']['notes'];
            $submission->services = implode(',', $validatedData['services']);
            $submission->subtotal = $subtotal;
            $submission->discount = $discount;
            $submission->vat = $vat;
            $submission->total = $total;
            $submission->save();

            // Step 6: Create individual purchase records with documents and dependency data
            foreach ($validatedData['services'] as $serviceId) {
                $service = $services->where('id', $serviceId)->first();
                $consultantId = $validatedData['consultants'][$serviceId] ?? $validatedData['consultants']['rcic'] ?? null;
                if (!$consultantId) {
                    throw new \Exception("Consultant not assigned for service $serviceId");
                }
                $purchase = new Purchase();
                $purchase->submission_id = $submission->id;
                $purchase->services = $serviceId;
                $purchase->members = (int)$consultantId;
                if (isset($validatedData['meeting_times'][$consultantId])) {
                    $purchase->meeting_time = $validatedData['meeting_times'][$consultantId]['time'];
                }
                $purchase->status = 'pending';
                $purchase->meeting_link = null;
                // Assign documents only for service ID 26
                $purchase->documents = ($serviceId == 26 && !empty($filePaths)) ? json_encode($filePaths) : null;
                // Assign dependency data for relevant service
                $purchase->dependency_data = isset($dependencyData[$serviceId]) ? json_encode($dependencyData[$serviceId]) : null;

                $purchase->save();
            }

            Session::forget(['purchase_flow_state', 'selected_services']);

            return response()->json([
                'success' => true,
                'message' => 'Purchase confirmed successfully.',
                'redirect_url' => route('auth.dashboard')
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation Error in submitPurchase: ' . $e->getMessage(), $e->errors());
            return response()->json(['status' => 'error', 'message' => 'Validation failed.', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            Log::error('Purchase Submission Failed: ' . $e->getMessage(), $request->all());
            foreach ($filePaths as $path) {
                Storage::disk('private')->delete($path);
            }
            return response()->json([
                'status' => 'error',
                'message' => 'A server error occurred while finalizing your purchase. Please contact support.',
                'error_details' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Handles the final submission for free orders (no payment required).
     */
    public function submitFreePurchase(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'services' => 'required|array',
                'consultants' => 'required|array',
                'delivery_details' => 'required|array',
                'coupon_code' => 'nullable|string',
                'meeting_times' => 'nullable|array',
                'uploaded_files' => 'nullable|array',
                'uploaded_files.*.name' => 'required|string',
                'uploaded_files.*.size' => 'required|integer|max:10485760', // 10MB in bytes
                'uploaded_files.*.server_path' => 'required|string',
                'service_17_looking_for' => 'nullable|string|in:buy,sell,rent',
                'service_17_property_address' => 'nullable|string',
                'service_17_property_type' => 'nullable|string|in:house,condo,apartment,land,commercial',
                'service_17_bedrooms' => 'nullable|integer',
                'service_17_bathrooms' => 'nullable|integer',
                'service_17_square_footage' => 'nullable|integer',
                'service_17_budget' => 'nullable|numeric',
                'service_17_city' => 'nullable|string',
                'service_17_school_district' => 'nullable|string',
                'service_17_distance' => 'nullable|string',
                'service_17_timeframe' => 'nullable|string|in:immediately,1-3_months,3-6_months,just_browsing',
                'service_13_date' => 'nullable|date',
                'service_13_time' => 'nullable|date_format:H:i',
                'service_13_place' => 'nullable|string',
                'service_14_start_date' => 'nullable|date',
                'service_14_preferred_slot' => 'nullable|string|in:morning,afternoon',
                'service_28_form' => 'nullable|string',
            ]);

            // Step 1: Calculate totals and check coupon
            $services = Service::whereIn('id', $validatedData['services'])->get();
            $subtotal = $services->sum('price');
            $discount = 0;

            if (!empty($validatedData['coupon_code'])) {
                $coupon = Coupon::where('code', $validatedData['coupon_code'])->first();
                if ($coupon && $coupon->status == 1 && ($coupon->expires_at === null || $coupon->expires_at > now()) && ($coupon->usage_limit === null || $coupon->used_count < $coupon->usage_limit)) {
                    $discount = $coupon->discount_amount;
                }
            }

            $vatRate = getVatTax() ?? 13;
            $vat = ($subtotal - $discount) * ($vatRate / 100);
            $total = $subtotal - $discount + $vat;

            if ($total > 0) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'This order requires payment. Please use the standard purchase flow.'
                ], 400);
            }

            // Step 2: Handle file uploads to private disk for service ID 26
            $filePaths = [];
            if (in_array(26, $validatedData['services']) && isset($validatedData['uploaded_files'])) {
                foreach ($validatedData['uploaded_files'] as $file) {
                    if (Storage::disk('private')->exists($file['server_path'])) {
                        $filePaths[] = $file['server_path'];
                    }
                }
            }

            // Step 3: Create dependency data for relevant services
            $dependencyData = [];
            if (in_array(17, $validatedData['services'])) {
                $dependencyData[17] = [
                    'looking_for' => $validatedData['service_17_looking_for'],
                    'property_address' => $validatedData['service_17_property_address'],
                    'property_type' => $validatedData['service_17_property_type'],
                    'bedrooms' => $validatedData['service_17_bedrooms'],
                    'bathrooms' => $validatedData['service_17_bathrooms'],
                    'square_footage' => $validatedData['service_17_square_footage'],
                    'budget' => $validatedData['service_17_budget'],
                    'city' => $validatedData['service_17_city'],
                    'school_district' => $validatedData['service_17_school_district'],
                    'distance' => $validatedData['service_17_distance'],
                    'timeframe' => $validatedData['service_17_timeframe'],
                ];
            }
            if (in_array(13, $validatedData['services'])) {
                $dependencyData[13] = [
                    'date' => $validatedData['service_13_date'],
                    'time' => $validatedData['service_13_time'],
                    'place' => $validatedData['service_13_place'],
                ];
            }
            if (in_array(14, $validatedData['services'])) {
                $dependencyData[14] = [
                    'start_date' => $validatedData['service_14_start_date'],
                    'preferred_slot' => $validatedData['service_14_preferred_slot'],
                ];
            }
            if (in_array(28, $validatedData['services'])) {
                $dependencyData[28] = [
                    'form' => $validatedData['service_28_form'],
                ];
            }

            // Step 4: Create submission record
            $submission = new Submissions();
            $submission->user_id = auth()->id();
            $submission->order_id = generateOrderId();
            $submission->name = $validatedData['delivery_details']['full_name'];
            $submission->email = $validatedData['delivery_details']['email'];
            $submission->phone = $validatedData['delivery_details']['phone-number'];
            $submission->city = $validatedData['delivery_details']['city'];
            $submission->zip_code = $validatedData['delivery_details']['zip_code'];
            $submission->street_address = $validatedData['delivery_details']['street_address'];
            $submission->notes = $validatedData['delivery_details']['notes'];
            $submission->services = implode(',', $validatedData['services']);
            $submission->subtotal = $subtotal;
            $submission->discount = $discount;
            $submission->vat = $vat;
            $submission->total = $total;
            $submission->save();

            // Step 5: Create individual purchase records with documents and dependency data
            foreach ($validatedData['services'] as $serviceId) {
                $service = $services->where('id', $serviceId)->first();
                $consultantId = $validatedData['consultants'][$serviceId] ?? $validatedData['consultants']['rcic'] ?? null;
                if (!$consultantId) {
                    throw new \Exception("Consultant not assigned for service $serviceId");
                }
                $purchase = new Purchase();
                $purchase->submission_id = $submission->id;
                $purchase->services = $serviceId;
                $purchase->members = (int)$consultantId;
                if (isset($validatedData['meeting_times'][$consultantId])) {
                    $purchase->meeting_time = json_encode([
                        'time' => $validatedData['meeting_times'][$consultantId]['time'],
                        'consultant_time' => $validatedData['meeting_times'][$consultantId]['timeConsultant'] ?? null,
                        'name' => $validatedData['meeting_times'][$consultantId]['name'] ?? null
                    ]);
                }
                $purchase->status = 'pending';
                $purchase->meeting_link = null;
                $purchase->documents = ($serviceId == 26 && !empty($filePaths)) ? json_encode($filePaths) : null;
                $purchase->dependency_data = isset($dependencyData[$serviceId]) ? json_encode($dependencyData[$serviceId]) : null;
                $purchase->save();

                // Step 6: Send email notifications for each service
                $emailData = [
                    'submission' => $submission,
                    'service' => $service,
                    'consultant_id' => $consultantId,
                    'meeting_time' => $purchase->meeting_time ? json_decode($purchase->meeting_time, true) : null,
                    'dependency_data' => $purchase->dependency_data ? json_decode($purchase->dependency_data, true) : null,
                    'documents' => $purchase->documents ? json_decode($purchase->documents, true) : [],
                ];

                // Send to user
                Mail::to($submission->email)->send(new PurchaseMail($emailData, 'user'));

                // Send to VV team (replace with your team's email)
                Mail::to('visaverse.ca@gmail.com')->send(new PurchaseMail($emailData, 'vv'));
            }

            Session::forget(['purchase_flow_state', 'selected_services']);

            return response()->json([
                'success' => true,
                'message' => 'Free order confirmed successfully.',
                'redirect_url' => route('auth.dashboard')
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation Error in submitFreePurchase: ' . $e->getMessage(), $e->errors());
            return response()->json(['status' => 'error', 'message' => 'Validation failed.', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            Log::error('Free Purchase Submission Failed: ' . $e->getMessage(), $request->all());
            foreach ($filePaths as $path) {
                Storage::disk('private')->delete($path);
            }
            return response()->json([
                'status' => 'error',
                'message' => 'A server error occurred while finalizing your free order. Please contact support.',
                'error_details' => $e->getMessage()
            ], 500);
        }
    }


    public function uploadDocuments(Request $request)
    {
        try {
            $validated = $request->validate([
                'documents.*' => 'required|file|max:10240', // Max 10MB per file
            ]);

            $uploadedFiles = [];
            foreach ($request->file('documents') as $document) {
                // Generate a unique filename
                $fileName = time() . '_' . $document->getClientOriginalName();
                // Store the file in the private disk under 'uploads'
                $path = $document->storeAs('uploads', $fileName, 'private');
                $uploadedFiles[] = [
                    'name' => $document->getClientOriginalName(),
                    'size' => $document->getSize(), // Size in bytes
                    'server_path' => $path, // Store the server path
                ];
            }

            // Update session state with uploaded files
            $purchaseState = Session::get('purchase_flow_state', []);
            $purchaseState['uploaded_files'] = array_merge(
                $purchaseState['uploaded_files'] ?? [],
                $uploadedFiles
            );
            Session::put('purchase_flow_state', $purchaseState);

            return response()->json([
                'success' => true,
                'message' => 'Files uploaded successfully.',
                'uploaded_files' => $uploadedFiles,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation Error in uploadDocuments: ' . $e->getMessage(), $e->errors());
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Upload Documents Failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to upload files.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Handles file deletion for Service ID 26.
     */
    public function deleteDocument(Request $request)
    {
        try {
            $validated = $request->validate([
                'file_path' => 'required|string',
            ]);

            $filePath = $validated['file_path'];

            // Check if the file exists
            if (!Storage::disk('private')->exists($filePath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'File not found.',
                ], 404);
            }

            // Delete the file from storage
            Storage::disk('private')->delete($filePath);

            // Update session state by removing the file
            $purchaseState = Session::get('purchase_flow_state', []);
            $uploadedFiles = $purchaseState['uploaded_files'] ?? [];
            $purchaseState['uploaded_files'] = array_filter($uploadedFiles, function ($file) use ($filePath) {
                return $file['path'] !== $filePath;
            });
            Session::put('purchase_flow_state', $purchaseState);

            return response()->json([
                'success' => true,
                'message' => 'File deleted successfully.',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation Error in deleteDocument: ' . $e->getMessage(), $e->errors());
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Delete Document Failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete file.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Serve a private file to authorized users.
     */
    public function servePrivateFile(Request $request, $purchaseId, $fileName)
    {
        try {
            // Ensure the user is authenticated
            if (!auth()->check()) {
                abort(401, 'Unauthorized');
            }

            // Verify the user has access to the purchase
            $purchase = Purchase::where('id', $purchaseId)
                ->whereHas('submission', function ($query) {
                    $query->where('user_id', auth()->id());
                })->first();
            if (!$purchase) {
                abort(403, 'Access denied');
            }

            // Check if the file exists in the purchase's documents
            $documents = json_decode($purchase->documents, true) ?? [];
            $filePath = "uploads/{$fileName}";
            if (!in_array($filePath, $documents) || !Storage::disk('private')->exists($filePath)) {
                abort(404, 'File not found');
            }

            // Serve the file
            return Storage::disk('private')->download($filePath, $fileName);
        } catch (\Exception $e) {
            Log::error('Failed to serve private file: ' . $e->getMessage());
            abort(500, 'Server error');
        }
    }
}
