<?php

namespace App\Shortcodes;

use App\Models\Team;
use Webwizo\Shortcodes\Facades\Shortcode;
use Illuminate\Support\Facades\View;

class MembersSectionShortcode
{
    /**
     * MembersSectionShortcode Renderer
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
        $viewPath = 'blocks.members_section.members_section';
        $teams = Team::where('category_id', 25)->get();
        if (View::exists($viewPath)) {
            return view($viewPath, compact('data', 'teams'));
        }
    }
}
