<?php

namespace App\Shortcodes;

use App\Models\Service;
use Webwizo\Shortcodes\Facades\Shortcode;
use Illuminate\Support\Facades\View;

class ProcessingTimeShortcode
{
    /**
     * ProcessingTimeShortcode Renderer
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
        $services = Service::all();
        $viewPath = 'blocks.processing_time.processing_time';
        if (View::exists($viewPath)) {
            return view($viewPath, compact('data', 'services'));
        }
    }
}
