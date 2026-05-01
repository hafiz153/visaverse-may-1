<?php

namespace App\Shortcodes;

use App\Models\Page;
use Webwizo\Shortcodes\Facades\Shortcode;
use Illuminate\Support\Facades\View;

class NewsShortcode
{
    /**
     * NewsShortcode Renderer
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
        $viewPath = 'blocks.news.news';
        $events = Page::where('type', 8)->latest()->take(3)->get();
        if (View::exists($viewPath)) {
            return view($viewPath, compact('data','events'));
        }
    }
}
