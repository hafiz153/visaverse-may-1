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
use App\Mail\ConsultantMeetingMail;

class ServicePurchaseController extends Controller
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
     * Removes a service from the cart and redirects back to the service purchase page.
     */
    public function removeService(Request $request)
    {
        try {
            // Get the current selected services from session
            $selectedServices = Session::get('selected_services', []);
            
            // Remove all services (clear the cart)
            Session::put('selected_services', []);
            
            // Also clear the purchase flow state
            Session::forget('purchase_flow_state');
            
            // Save the session
            Session::save();
            
            // Redirect back to the service purchase page
            return redirect()->to('/service-purchase')->with('success', 'Service removed from cart successfully.');
            
        } catch (\Exception $e) {
            Log::error('Remove Service Failed: ' . $e->getMessage());
            return redirect()->to('/service-purchase')->with('error', 'Failed to remove service from cart.');
        }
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
                'child_service' => 'nullable',
                'consultants' => 'nullable',
                'coupon_code' => 'nullable|string',
                'discount' => 'nullable',
                'consultantsname' => 'nullable|string',
                'delivery_details' => 'nullable|array',
                'current_tab' => 'required|integer',
                'meeting_times' => 'nullable|array',
                'uploaded_files' => 'nullable|array', // Validate file metadata
                'uploaded_files.*.name' => 'string', // File name
                'uploaded_files.*.size' => 'integer', // File size in bytes
                'uploaded_files.*.server_path' => 'string', // Server path
                // Dependency fields validation
                'dependency_data' => 'nullable|array',
            ]);

            $state = [
                'services' => array_unique($validated['services']),
                'child_service' => $validated['child_service'] ?? null,
                'consultants' => $validated['consultants'] ?? null,
                'consultantsname' => $validated['consultantsname'] ?? null,
                'coupon_code' => $validated['coupon_code'] ?? null,
                'delivery_details' => $validated['delivery_details'] ?? [],
                'current_tab' => $validated['current_tab'],
                'meeting_times' => $validated['meeting_times'] ?? [],
                'dependency_data' => [], // Will be set below
                'uploaded_files' => $validated['uploaded_files'] ?? [], // Store file metadata
                'discount' => $validated['discount'] ?? null,
            ];

            // Fix: Use dependency_data from request if present and valid, else fallback to old logic
            $dependencyData = [];

            // If dependency_data is present in the request and is an array, use it as-is (preserving keys)
            if ($request->has('dependency_data') && is_array($request->input('dependency_data'))) {
                $dependencyData = $request->input('dependency_data');
            } else {
                $dependencyData = [];
            }

            $state['dependency_data'] = $dependencyData;

            // dd($state);

            Session::put('purchase_flow_state', $state);
            Session::put('selected_services', array_unique($validated['services']));

            Session::save();

            return response()->json(['success' => true, 'message' => 'State saved successfully.', 'state' => $state]);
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

            // Get coupon code from session if exists
            $couponCode = $request->input('coupon_code') ?? Session::get('purchase_flow_state.coupon_code');
            $discount = 0;

            if (!empty($couponCode)) {
                $coupon = Coupon::where('code', $couponCode)
                    ->where('status', 1)
                    ->where(function ($query) {
                        $query->whereNull('expires_at')
                            ->orWhere('expires_at', '>', now());
                    })
                    ->first();

                if ($coupon) {
                    if ($coupon->discount_type === 'percent') {
                        $discount = ($subtotal * $coupon->discount_amount) / 100;
                        if ($discount > $subtotal) {
                            return response()->json(['status' => 'error', 'message' => 'Discount amount cannot be greater than total price.'], 400);
                        }
                    } else if ($coupon->discount_type === 'fixed') {
                        if ($coupon->discount_amount > $subtotal) {
                            return response()->json(['status' => 'error', 'message' => 'Discount amount cannot be greater than total price.'], 400);
                        }
                        $discount = $coupon->discount_amount;
                    } else {
                        $discount = $coupon->discount_amount;
                    }
                }
            }

            $subtotalAfterDiscount = $subtotal - $discount;
            $vatRate = getVatTax() ?? 13;
            $totalAmount = $subtotalAfterDiscount * (1 + ($vatRate / 100));
            $amountInCents = (int)round($totalAmount * 100);

            if ($amountInCents < 50) {
                return response()->json(['clientSecret' => null]);
            }

            $paymentIntent = PaymentIntent::create([
                'amount' => $amountInCents,
                'currency' => 'cad',
                'automatic_payment_methods' => ['enabled' => true],
            ]);

            return response()->json([
                'clientSecret' => $paymentIntent->client_secret,
                'amount' => $amountInCents,
                'discount' => $discount
            ]);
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
                'coupon_code' => 'nullable|string',
                'payment_intent_id' => 'required|string',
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

            // Load all input data from the request
            $input = $request->all();

            // Step 2: Determine selected service(s)
            $servicesFromRequest = $input['services'] ?? []; // e.g., ["28"] - The parent service context
            $childServiceId = $input['child_service'] ?? null; // e.g., 46 - The actual service being purchased

            if (empty($servicesFromRequest) && empty($childServiceId)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'No service selected for this order. Please try again or contact support.'
                ], 400);
            }

            // If a child_service is present, it is the one being purchased.
            // If not, the services from the main array are being purchased.
            if (!empty($childServiceId)) {
                $finalServiceIds = [(string)$childServiceId];
            } else {
                $finalServiceIds = array_map('strval', (array)$servicesFromRequest);
            }

            // Fetch the actual purchased service(s) from the DB to calculate the price.
            $services = Service::whereIn('id', $finalServiceIds)->get();

            $subtotal = $services->sum('price');
            $discount = 0;

            // Step 3: Apply Coupon
            $couponCode = $validatedData['coupon_code'] ?? null;
            if (!empty($couponCode)) {
                $coupon = Coupon::where('code', $couponCode)->first();
                if ($coupon && $coupon->status == 1 && ($coupon->expires_at === null || $coupon->expires_at > now())) {
                    if ($coupon->discount_type === 'percent') {
                        $discount = ($subtotal * $coupon->discount_amount) / 100;
                        if ($discount > $subtotal) {
                            return response()->json(['status' => 'error', 'message' => 'Discount amount cannot be greater than total price.'], 400);
                        }
                    } else {
                        $discount = $coupon->discount_amount;
                    }
                }
            }

            $vatRate = getVatTax() ?? 13;
            $vat = ($subtotal - $discount) * ($vatRate / 100);
            $total = $subtotal - $discount + $vat;

            // Verify this is actually a paid order
            if ($total <= 0) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'This order is free. Please use the free purchase flow.'
                ], 400);
            }

            // Step 4: Get Dependency Data from the request
            // The frontend sends this as an associative array-like object (e.g., {"28": { "form": "..." }})
            $dependencyDataFromRequest = $input['dependency_data'] ?? [];

            // Step 5: Get Delivery details, Consultants, Meeting Times, and Files
            $deliveryDetails = $input['delivery_details'] ?? [];
            $consultantId = $input['consultants'] ?? null;
            $consultantName = $input['consultantsname'] ?? null;
            $meetingTimes = $input['meeting_times'] ?? [];
            $filePaths = $input['uploaded_files'] ?? [];

            // Step 6: Create the main Submission record
            $submission = new Submissions();
            $submission->user_id = auth()->id();
            $submission->order_id = generateOrderId(); // Assuming you have this helper function
            $submission->name = $deliveryDetails['full_name'] ?? null;
            $submission->email = $deliveryDetails['email'] ?? null;
            $submission->phone = $deliveryDetails['phone-number'] ?? null;
            $submission->city = $deliveryDetails['city'] ?? null;
            $submission->zip_code = $deliveryDetails['zip_code'] ?? null;
            $submission->street_address = $deliveryDetails['street_address'] ?? null;
            $submission->notes = $deliveryDetails['notes'] ?? null;
            $submission->services = implode(',', $finalServiceIds); // Save the ID(s) of the service(s) actually purchased
            $submission->subtotal = $subtotal;
            $submission->discount = $discount;
            $submission->vat = $vat;
            $submission->total = $total;
            $submission->save();

            // Step 7: Create individual Purchase records for each service and send emails
            foreach ($finalServiceIds as $serviceId) {
                $service = $services->where('id', $serviceId)->first();
                if (!$service) {
                    Log::warning('Could not find service with ID ' . $serviceId . ' during purchase creation for submission ' . $submission->id);
                    continue; // Skip to the next service if this one isn't found
                }

                $parentService = null;
                if ($service->parent_id) {
                    $parentService = Service::find($service->parent_id);
                }

                $purchase = new Purchase();
                $purchase->submission_id = $submission->id;
                $purchase->services = $serviceId;
                $purchase->members = $consultantId ? (int)$consultantId : null;
                $purchase->status = 'pending';
                // Store commission for this purchased service
                $purchase->commission = isset($service->commission) ? $service->commission : null;

                // ** THE FIX **: Determine the correct source for dependency data.
                // If the purchased service has a parent, use the parent's ID to look up the data.
                // Otherwise, use the service's own ID.
                $dependencyDataSourceId = $service->parent_id ?: $serviceId;
                $depData = $dependencyDataFromRequest[$dependencyDataSourceId] ?? null;

                $purchase->formurl = $depData['form'] ?? $service->formurl ?? null;
                $purchase->dependency_data = $depData !== null ? json_encode($depData) : null;

                // Handle meeting time
                $meetingTimeData = null;
                if ($consultantId && !empty($meetingTimes) && is_array($meetingTimes)) {
                    // This logic assumes the first entry in meeting_times is the relevant one.
                    // Adjust if your frontend can send multiple meeting times for different consultants in one order.
                    $firstMeeting = reset($meetingTimes);
                    if (is_array($firstMeeting)) {
                        $meetingTimeData = [
                            'time' => $firstMeeting['time'] ?? null,
                            'consultant_time' => $firstMeeting['timeConsultant'] ?? null,
                            'name' => $firstMeeting['name'] ?? null
                        ];
                    }
                }
                $purchase->meeting_time = $meetingTimeData ? json_encode($meetingTimeData) : null;
                $purchase->documents = !empty($filePaths) ? json_encode($filePaths) : null;
                $purchase->save();

                // Prepare data for email notifications
                $emailData = [
                    'guest' => 'no',
                    'submission' => $submission,
                    'parent_service' => $parentService,
                    'service' => $service,
                    'consultant_id' => $consultantId,
                    'consultant_name' => $consultantName,
                    'meeting_time' => $meetingTimeData,
                    'dependency_data' => $purchase->dependency_data ? json_decode($purchase->dependency_data, true) : null,
                    'documents' => $purchase->documents ? json_decode($purchase->documents, true) : null
                ];

                // Send email to user
                if (!empty($submission->email)) {
                    Mail::to($submission->email)->send(new PurchaseMail($emailData, 'user'));
                }

                // Send email to admin/team
                // Mail::to('rakibulhasan4013@gmail.com')->send(new PurchaseMail($emailData, 'vv'));
                Mail::to(['visaverse.ca@gmail.com', 'support@visaverse.ca'])->send(new PurchaseMail($emailData, 'vv'));

                // Send email to consultant if meeting is booked
                if ($consultantId && !empty($meetingTimeData)) {
                    $consultant = Team::find($consultantId);
                    if ($consultant && !empty($consultant->email)) {
                        $consultantMailData = [
                            'customer_name' => $submission->name,
                            'customer_email' => $submission->email,
                            'customer_phone' => $submission->phone,
                            'service_name' => $service->parent_id ? $parentService->name . ' - ' . $service->name : $service->name,
                            'meeting_time' => $meetingTimeData,
                        ];
                        if ($consultant->category_id === 25) {
                            try {
                                Mail::to($consultant->email)->send(new ConsultantMeetingMail($consultantMailData));
                            } catch (\Exception $e) {
                                Log::error('Failed to send consultant meeting email: ' . $e->getMessage());
                            }
                        }
                    }
                }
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
            // Log the full request and stack trace for better debugging
            Log::error('Purchase Submission Failed: ' . $e->getMessage(), [
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);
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
        // dd($request->all());
        try {
            $validatedData = $request->validate([
                'coupon_code' => 'nullable|string',
            ]);

            // Load session state
            $sessionState = Session::get('purchase_flow_state', []);

            // Step 1: Determine selected service(s)
            // Prefer session state for services, fallback to request if needed
            $servicesFromSession = $sessionState['services'] ?? [];
            $childServiceId = $sessionState['child_service'] ?? null;

            // If session doesn't have services, try to get from request (for backward compatibility)
            if (empty($servicesFromSession)) {
                $servicesFromSession = $request->input('services', []);
            }

            // If still empty, throw error
            if (empty($servicesFromSession) && empty($childServiceId)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'No service selected for this free order. Please try again or contact support.'
                ], 400);
            }

            // If child_service is present, use it as the only service
            if (!empty($childServiceId)) {
                $serviceIds = [(string)$childServiceId];
            } else {
                $serviceIds = array_map('strval', (array)$servicesFromSession);
            }

            // Fetch service(s) from DB
            $services = Service::whereIn('id', $serviceIds)->get();


            $subtotal = $services->sum('price');
            $discount = 0;

            // Step 2: Coupon
            $couponCode = $validatedData['coupon_code'] ?? null;
            if (!empty($couponCode)) {
                $coupon = Coupon::where('code', $couponCode)->first();
                if ($coupon && $coupon->status == 1 && ($coupon->expires_at === null || $coupon->expires_at > now())) {
                    if ($coupon->discount_type === 'percent') {
                        $discount = ($subtotal * $coupon->discount_amount) / 100;
                        if ($discount > $subtotal) {
                            return response()->json(['status' => 'error', 'message' => 'Discount amount cannot be greater than total price.'], 400);
                        }
                    } else {
                        $discount = $coupon->discount_amount;
                    }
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

            // Step 3: Dependency data
            $dependencyData = [];
            if (isset($sessionState['dependency_data']) && is_array($sessionState['dependency_data'])) {
                foreach ($sessionState['dependency_data'] as $serviceId => $data) {
                    $dependencyData[$serviceId] = $data;
                }
            }

            // Step 4: Delivery details
            // $deliveryDetails = $sessionState['delivery_details'] ?? [];

            $deliveryDetails = $request->input('delivery_details', []);


            // Step 5: Consultants and meeting times
            $consultantId = $sessionState['consultants'] ?? $request->input('consultants') ?? null;
            $consultantName = $sessionState['consultantsname'] ?? $request->input('consultantsname') ?? null;
            $meetingTimes = $sessionState['meeting_times'] ?? $request->input('meeting_times', []);

            // Step 6: Create submission record
            $submission = new Submissions();
            $submission->user_id = auth()->id();
            $submission->order_id = generateOrderId();
            $submission->name = $deliveryDetails['full_name'] ?? auth()->user()->name ?? null;
            $submission->email = $deliveryDetails['email'] ?? auth()->user()->email ?? null;
            $submission->phone = $deliveryDetails['phone-number'] ?? auth()->user()->phone ?? null;
            $submission->city = $deliveryDetails['city'] ?? null;
            $submission->zip_code = $deliveryDetails['zip_code'] ?? null;
            $submission->street_address = $deliveryDetails['street_address'] ?? null;
            $submission->notes = $deliveryDetails['notes'] ?? null;
            $submission->services = implode(',', $serviceIds);
            $submission->subtotal = $subtotal;
            $submission->discount = $discount;
            $submission->vat = $vat;
            $submission->total = $total;
            $submission->save();

            // Step 7: Create purchase records and send emails
            foreach ($serviceIds as $serviceId) {
                $service = $services->where('id', $serviceId)->first();
                $parentService = null;
                if ($service->parent_id) {
                    $parentService = Service::where('id', $service->parent_id)->first();
                }
                $purchase = new Purchase();
                $purchase->submission_id = $submission->id;
                $purchase->services = $serviceId;
                $purchase->members = (int)$consultantId;

                // Meeting time for this consultant (if available)
                $meetingTimeData = null;
                if ($consultantId && isset($meetingTimes[$consultantId])) {
                    $meetingTimeData = [
                        'time' => $meetingTimes[$consultantId]['time'] ?? null,
                        'consultant_time' => $meetingTimes[$consultantId]['timeConsultant'] ?? null,
                        'name' => $meetingTimes[$consultantId]['name'] ?? null
                    ];
                    $purchase->meeting_time = json_encode($meetingTimeData);
                } else {
                    $purchase->meeting_time = null;
                }

                $purchase->status = 'pending';
                $purchase->meeting_link = null;
                $purchase->documents = null;
                $purchase->dependency_data = isset($dependencyData[$serviceId]) ? json_encode($dependencyData[$serviceId]) : null;
                $purchase->save();

                // Email data
                $emailData = [
                    'guest' => 'no',
                    'submission' => $submission,
                    'service' => $service,
                    'parent_service' => $parentService,
                    'consultant_id' => $consultantId,
                    'consultant_name' => $consultantName,
                    'meeting_time' => $meetingTimeData,
                    'dependency_data' => $purchase->dependency_data ? json_decode($purchase->dependency_data, true) : null,
                    'documents' => null
                ];

                // Send to user
                if (!empty($submission->email)) {
                    Mail::to($submission->email)->send(new PurchaseMail($emailData, 'user'));
                }

                // Send to VV team (replace with your team's email)
                Mail::to(['visaverse.ca@gmail.com', 'support@visaverse.ca'])->send(new PurchaseMail($emailData, 'vv'));

                // Send email to consultant if meeting is booked
                if ($consultantId && !empty($meetingTimeData)) {
                    $consultant = Team::find($consultantId);
                    if ($consultant && !empty($consultant->email)) {
                        $consultantMailData = [
                            'customer_name' => $submission->name,
                            'customer_email' => $submission->email,
                            'customer_phone' => $submission->phone,
                            'service_name' => $service->parent_id ? $parentService->name . ' - ' . $service->name : $service->name,
                            'meeting_time' => $meetingTimeData,
                        ];
                        if ($consultant->category_id === 25) {
                            try {
                                Mail::to($consultant->email)->send(new ConsultantMeetingMail($consultantMailData));
                            } catch (\Exception $e) {
                                Log::error('Failed to send consultant meeting email: ' . $e->getMessage());
                            }
                        }
                    }
                }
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
            return response()->json([
                'status' => 'error',
                'message' => 'A server error occurred while finalizing your free order. Please contact support.',
                'error_details' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Handles the final purchase submission for a guest user (not logged in).
     */
    public function guestSubmit(Request $request)
    {
        try {
            // Validate optional fields
            $validated = $request->validate([
                'purchaseState' => 'required|string',
                'attachment' => 'nullable|file',
            ]);

            // Decode purchaseState JSON
            $purchaseState = json_decode($request->input('purchaseState'), true);
            if (!$purchaseState) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid purchase state data.'
                ], 422);
            }

            $services = $purchaseState['services'] ?? [];
            $consultantId = $purchaseState['consultants'] ?? null;
            $consultantName = $purchaseState['consultantsname'] ?? null;
            $deliveryDetails = $purchaseState['delivery_details'] ?? [];
            $meetingTimes = $purchaseState['meeting_times'] ?? [];
            $dependencyData = $purchaseState['dependency_data'] ?? [];

            // Handle uploaded file
            $documents = [];
            if ($request->hasFile('attachment')) {
                $file = $request->file('attachment');
                $path = $file->move(public_path('attachments'), $file->getClientOriginalName());
                $documents[] = 'attachments/' . $file->getClientOriginalName(); // Store relative path only
            }


            // Compose dependency data for email
            $dependencyDataForEmail = null;
            if (!empty($services) && is_array($dependencyData)) {
                $firstServiceId = $services[0];
                if (isset($dependencyData[$firstServiceId])) {
                    $dependencyDataForEmail = $dependencyData[$firstServiceId];
                } else {
                    // fallback: get first non-null
                    foreach ($dependencyData as $data) {
                        if (is_array($data)) {
                            $dependencyDataForEmail = $data;
                            break;
                        }
                    }
                }
            }

            // Get service & parent service
            // Handle sub-service type: when child_service is selected, use it as the main service
            // and set the parent service from the services array
            $service = null;
            $parentService = null;
            $childServiceId = $purchaseState['child_service'] ?? null;
            
            if (!empty($childServiceId)) {
                // Sub-service type: child_service is the actual service being purchased
                $childServiceModel = Service::find($childServiceId);
                if ($childServiceModel) {
                    $service = $childServiceModel;
                    // The parent is either from parent_id or from services array
                    if ($childServiceModel->parent_id) {
                        $parentService = Service::find($childServiceModel->parent_id);
                    } elseif (!empty($services)) {
                        // For sub-service type where child doesn't have parent_id,
                        // use the first service in the cart as parent
                        $parentService = Service::find($services[0]);
                    }
                }
            } elseif (!empty($services)) {
                // Regular service flow
                $serviceModel = Service::find($services[0]);
                if ($serviceModel) {
                    $service = $serviceModel;
                    if ($serviceModel->parent_id) {
                        $parentService = Service::find($serviceModel->parent_id);
                    }
                }
            }

            // Meeting time for email
            $meetingTimeForEmail = count($meetingTimes) === 1 ? reset($meetingTimes) : $meetingTimes;

            // Prepare email data
            $emailData = [
                'guest'=> 'yes',
                'service' => $service,
                'parent_service' => $parentService,
                'consultant_id' => $consultantId,
                'consultant_name' => $consultantName,
                'meeting_time' => $meetingTimeForEmail,
                'dependency_data' => $dependencyDataForEmail,
                'documents' => $documents,
            ];

            // dd($emailData,$meetingTimeForEmail,$meetingTimes);

            // Send email to guest if email exists
            $guestEmail = $deliveryDetails['email'] ?? $dependencyDataForEmail['email'] ?? null;
            if ($guestEmail) {
                try {
                    Mail::to($guestEmail)->send(new PurchaseMail($emailData, 'user'));
                } catch (\Exception $e) {
                    Log::error('Failed to send guest purchase confirmation email: ' . $e->getMessage());
                }
            }

            // Notify admin/team
            try {
                Mail::to(['visaverse.ca@gmail.com', 'support@visaverse.ca'])->send(new PurchaseMail($emailData, 'vv'));
                // Mail::to('nafiul@notionhive.com')->send(new PurchaseMail($emailData, 'vv'));
            } catch (\Exception $e) {
                Log::error('Failed to send guest purchase notification to team: ' . $e->getMessage());
            }

            // Notify consultant if booked
            if ($consultantId && !empty($meetingTimeForEmail)) {
                $consultant = Team::find($consultantId);
                if ($consultant && !empty($consultant->email)) {
                    $customerName = $deliveryDetails['full_name'] ?? ($dependencyDataForEmail['first_name'] ?? 'Guest');
                    if (!empty($dependencyDataForEmail['last_name'])) {
                        $customerName .= ' ' . $dependencyDataForEmail['last_name'];
                    }
                    $customerEmail = $deliveryDetails['email'] ?? $dependencyDataForEmail['email'] ?? null;
                    $customerPhone = $deliveryDetails['phone-number'] ?? $dependencyDataForEmail['phone'] ?? null;

                    $consultantMailData = [
                        'customer_name' => $customerName,
                        'customer_email' => $customerEmail,
                        'customer_phone' => $customerPhone,
                        'service_name' => $service?->parent_id ? $parentService?->name . ' - ' . $service?->name : $service?->name,
                        'meeting_time' => $meetingTimeForEmail,
                    ];
                    try {
                        Mail::to($consultant->email)->send(new ConsultantMeetingMail($consultantMailData));
                        // Mail::to('nafiul@notionhive.com')->send(new ConsultantMeetingMail($consultantMailData));
                        // if ($consultant->category_id === 25) {
                        // }
                    } catch (\Exception $e) {
                        Log::error('Failed to send guest meeting notification to consultant: ' . $e->getMessage());
                    }
                }
            }

            foreach ($documents as $filePath) {
                if (file_exists(public_path($filePath))) {
                    unlink(public_path($filePath));
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Order confirmed successfully.'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation Error in guestSubmit: ' . $e->getMessage(), $e->errors());
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed.',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Guest Submit Failed: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'A server error occurred while finalizing your order. Please contact support.',
                'error_details' => $e->getMessage()
            ], 500);
        }
    }



    public function uploadDocuments(Request $request)
    {
        try {
            $validated = $request->validate([
                'documents.*' => 'required|file|max:2048', // Max 2MB per file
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
     * Stores uploaded document paths in private storage
     */
    /**
     * Stores uploaded document paths in the 'documents' column for the user's submission for service 26.
     */
    public function storeDocumentPaths(Request $request)
    {
        // dd($request->all());
        try {
            // Validate uploaded_files is present and is an array
            $validated = $request->validate([
                'uploaded_files' => 'required|array',
                'uploaded_files.*.name' => 'required|string',
                'uploaded_files.*.size' => 'required|integer',
                'uploaded_files.*.server_path' => 'required|string',
            ]);

            $uploadedFiles = $validated['uploaded_files'];

            // Find the latest submission for the authenticated user with service 26
            $submission = Submissions::where('user_id', auth()->id())
                ->where(function ($query) {
                    $query->where('services', '45')
                        ->orWhereRaw("FIND_IN_SET(?, services)", [45]);
                })
                ->latest()
                ->first();

            if (!$submission) {
                return response()->json([
                    'success' => false,
                    'message' => 'No matching submission found for service 26.',
                ], 404);
            }

            // Find the purchase record for this submission and service 26
            $purchase = Purchase::where('submission_id', $submission->id)
                ->first();

            if (!$purchase) {
                return response()->json([
                    'success' => false,
                    'message' => 'No matching purchase found for service 26.',
                ], 404);
            }

            // Store only the server_path values as JSON in the documents column
            $serverPaths = array_map(function ($file) {
                return $file['server_path'];
            }, $uploadedFiles);
            $purchase->documents = json_encode($serverPaths);
            $purchase->save();

            // Forget the purchase session state after successful document confirmation
            Session::forget(['purchase_flow_state', 'selected_services']);



            return response()->json([
                'success' => true,
                'message' => 'Document paths stored successfully.',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation Error in storeDocumentPaths: ' . $e->getMessage(), $e->errors());
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Failed to store document paths: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to store document paths.',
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
