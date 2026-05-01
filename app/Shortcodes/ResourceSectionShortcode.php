<?php

namespace App\Shortcodes;

use App\Models\Categories;
use App\Models\Page;
use Webwizo\Shortcodes\Facades\Shortcode;
use Illuminate\Support\Facades\View;

class ResourceSectionShortcode
{
    /**
     * ResourceSectionShortcode Renderer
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
        $viewPath = 'blocks.resource_section.resource_section';
        $categories = Categories::where('parent_id', 8)->get();
        $insights = Page::where('type', 8)->orderBy('id', 'desc')->paginate(9);
        if (View::exists($viewPath)) {
            return view($viewPath, compact('data','categories','insights'));
        }
    }
}
