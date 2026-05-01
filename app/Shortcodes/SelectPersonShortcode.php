<?php

namespace App\Shortcodes;

use App\Models\Service;
use App\Models\Team;
use Webwizo\Shortcodes\Facades\Shortcode;
use Illuminate\Support\Facades\View;

class SelectPersonShortcode
{
    /**
     * SelectPersonShortcode Renderer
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
        //  dd(session()->get('selected_services'));
        // dd($data);

        // Get selected service ID from URL
        $selectedServiceId = request()->get('selected');

        // dd($selectedServiceId);

        if ($selectedServiceId) {
            // Find the selected service
            $selectedService = Service::find($selectedServiceId);
            $teams = Team::where('service_id', $selectedServiceId)->paginate(9);
            $viewPath = 'blocks.select_person.select_person';
            if (View::exists($viewPath)) {
                return view($viewPath, compact('data', 'selectedService', 'teams'));
            }
        }
    }
}
