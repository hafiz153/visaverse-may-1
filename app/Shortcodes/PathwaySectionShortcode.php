<?php

namespace App\Shortcodes;

use App\Models\Service;
use Webwizo\Shortcodes\Facades\Shortcode;
use Illuminate\Support\Facades\View;

class PathwaySectionShortcode
{
    /**
     * PathwaySectionShortcode Renderer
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
        $viewPath = 'blocks.pathway_section.pathway_section';
        $services = Service::where('service_type_id', 1)->whereNull('parent_id')->get();
        if (View::exists($viewPath)) {
            return view($viewPath, compact('data','content','services'));
        }
    }
}
