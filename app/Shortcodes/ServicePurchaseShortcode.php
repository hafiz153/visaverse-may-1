<?php

namespace App\Shortcodes;

use App\Models\Service;
use App\Models\ServiceType;
use App\Models\Team;
use Illuminate\Support\Facades\Session;
use Webwizo\Shortcodes\Facades\Shortcode;
use Illuminate\Support\Facades\View;

class ServicePurchaseShortcode
{
    /**
     * ServicePurchaseShortcode Renderer
     *
     * @param array $data
     * @param string $content
     * @param string $compiler
     * @param string $name
     * @param array $viewData
     * @return string
     */
    public function register($data, $content, $compiler, $name, $viewData)
    {
        // Check if the view exists
        // $servicesTypes = ServiceType::with('services')->get();

        $preArrivalServices = ServiceType::with('services')->where('id', 1)->first();
        $postArrivalServices = ServiceType::with('services')->where('id', 4)->first();
        $documentServices = ServiceType::with('services')->where('id', 5)->first();
        $servicesTypes = collect([$preArrivalServices, $postArrivalServices, $documentServices]);

        $teams = Team::all();

        $rcicMembers = Team::where('category_id', '!=', 13)->orderBy('serial', 'asc')->get();


        if (request()->has('selected')) {
            $selected = request()->get('selected');
            $existingServices = session()->get('selected_services', []);

            if (!is_array($existingServices)) {
                // dd($existingServices);
                $existingServices = [$existingServices];
            }
            session()->forget('purchase_flow_state');
            session()->put('selected_services', (array)$selected);
            // Make the session data persistent
            session()->save();
        }

        // Get existing services even if no new selection
        $selectedServiceIds = session()->get('selected_services', []);
        if (!empty($selectedServiceIds)) {
            session()->put('selected_services', $selectedServiceIds);
            session()->save();
        }

        $selectedServices = Service::with('children')->whereIn('id', $selectedServiceIds)->get();


        $postservices = Service::whereIn('service_type_id', ['4', '5'])->get();

        $purchaseState = null;

        $purchaseState = Session::get('purchase_flow_state', [
            'services' => Session::get('selected_services', []),
            'consultants' => [],
            'delivery_details' => [],
            'current_tab' => $selectedServices->contains(82) ? 2 : 1,
            'meeting_times' => [], // Changed from meeting_time
            'dependency_data' => [], // New: Store dependency fields
        ]);

        $total = getSelectedServiceprice($purchaseState);

        // dd([
        //     'purchase_flow_state' => Session::get('purchase_flow_state'),
        //     'selected_services' => Session::get('selected_services')
        // ]);

        // dd($servicesTypes);

        // dd($total);


        $viewPath = 'blocks.service_purchase.service_purchase';
        if (View::exists($viewPath)) {
            return view($viewPath, compact('data', 'servicesTypes', 'preArrivalServices', 'postArrivalServices', 'rcicMembers', 'postservices', 'teams', 'selectedServices', 'total', 'purchaseState'));
        }
    }
}
