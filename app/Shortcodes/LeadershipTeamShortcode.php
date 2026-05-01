<?php

namespace App\Shortcodes;

use App\Models\Team;
use Webwizo\Shortcodes\Facades\Shortcode;
use Illuminate\Support\Facades\View;

class LeadershipTeamShortcode
{
    /**
     * LeadershipTeamShortcode Renderer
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
        $viewPath = 'blocks.leadership_team.leadership_team';
        $teams = Team::where('category_id', operator: 13)->get();
        if (View::exists($viewPath)) {
            return view($viewPath, compact('data','teams'));
        }
    }
}
