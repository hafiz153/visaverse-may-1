<?php

namespace App\Shortcodes;

use App\Models\Page;
use Webwizo\Shortcodes\Facades\Shortcode;
use Illuminate\Support\Facades\View;

class InsightsShortcode
{
    /**
     * InsightsShortcode Renderer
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
        $events = Page::where('type', 8)->get();

        $viewPath = 'blocks.insights.insights';
        if (View::exists($viewPath)) {
            return view($viewPath, compact('data', 'events'));
        }
    }
}
