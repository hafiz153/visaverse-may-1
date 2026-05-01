<?php

namespace App\Shortcodes;

use App\Models\Team;
use Webwizo\Shortcodes\Facades\Shortcode;
use Illuminate\Support\Facades\View;

class RcicMemberShortcode
{
    /**
     * RcicMemberShortcode Renderer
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
        $viewPath = 'blocks.rcic_member.rcic_member';
        $teams = Team::where('category_id', operator: '=', value: 25)->paginate(9);
        if (View::exists($viewPath)) {
            return view($viewPath, compact('data', 'teams'));
        }
    }
}
