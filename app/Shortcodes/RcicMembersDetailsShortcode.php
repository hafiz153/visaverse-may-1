<?php

namespace App\Shortcodes;

use App\Models\Team;
use Str;
use Webwizo\Shortcodes\Facades\Shortcode;
use Illuminate\Support\Facades\View;

class RcicMembersDetailsShortcode
{
    /**
     * RcicMembersDetailsShortcode Renderer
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
        // Get the last segment from the current URL
        $lastUrlSegment = last(explode('/', request()->path()));

        // Convert slug to readable text by replacing hyphens with spaces and capitalizing words
        // $lastUrlSegment = ucwords(str_replace('-', ' ', $lastUrlSegment));

        // dd($lastUrlSegment);
        // dd($data, $content, $compiler, $name, $viewData);
        $member = Team::whereRaw("LOWER(REPLACE(name, ' ', '-')) = ?", [strtolower($lastUrlSegment)])->first();

        $teams = Team::whereRaw("LOWER(REPLACE(name, ' ', '-')) != ?", [strtolower($lastUrlSegment)])
        ->where("category_id", 25)
            ->inRandomOrder()
            ->limit(3)
            ->get();

        // dd($member);

        if (!$member) {
           abort(404);
        }

        $viewPath = 'blocks.rcic_members_details.rcic_members_details';
        if (View::exists($viewPath)) {
            return view($viewPath, compact('data', 'member', 'teams'));
        }
    }
}
