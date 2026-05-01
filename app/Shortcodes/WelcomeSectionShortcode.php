<?php

namespace App\Shortcodes;

use App\Models\Service;
use Webwizo\Shortcodes\Facades\Shortcode;
use Illuminate\Support\Facades\View;

class WelcomeSectionShortcode
{
    /**
     * WelcomeSectionShortcode Renderer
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
        $viewPath = 'blocks.welcome_section.welcome_section';

        $services = Service::where('service_type_id', 4)
            ->whereNull('parent_id')
            ->where('serial', '<=', 9)
            ->orderBy('serial', 'asc')
            ->get();

        if (View::exists($viewPath)) {
            return view($viewPath, compact('data', 'services'));
        }
    }
}
