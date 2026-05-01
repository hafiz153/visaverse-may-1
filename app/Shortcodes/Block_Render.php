<?php

namespace App\Shortcodes;

use App\Models\Page;
use Illuminate\Http\Request;
use Webwizo\Shortcodes\Facades\Shortcode;

class Block_Render
{
    /**
     * Block Renderer
     *
     * @param [type] $shortcode
     * @param [type] $content
     * @param [type] $compiler
     * @param [type] $name
     * @param [type] $viewData
     * @return \Illuminate\Contracts\View\View
     */

    public function register($data, $content, $compiler, $name, $viewData)
    {

        // dd($data);
        $view_path = "blocks.{$name}.{$name}";

        $attributes = [];
        
        // Try toArray() method first
        if (method_exists($data, 'toArray')) {
            $attributes = $data->toArray();
        }
        // Try using __get method to access attributes property
        elseif (method_exists($data, '__get')) {
            try {
                $attributes = $data->__get('attributes');
            } catch (\Exception $e) {
               
            }
        }
        

        if (!empty($attributes) && is_array($attributes)) {
            $details_value = '';
            $in_details = false;
            
            foreach ($attributes as $key => $value) {
                if ($key === 'details' || (is_int($key) && strpos($value, 'details=') === 0)) {
                    $in_details = true;
                    if (strpos($value, 'details=') === 0) {
                        $details_value = substr($value, 8); // Remove 'details='
                    }
                } elseif ($in_details) {
                    // Continue collecting parts of the details attribute
                    $details_value .= ' ' . $value;
                }
            }
            
            if (!empty($details_value)) {
                // Remove quotes if present at the beginning and end
                if ((strpos($details_value, '"') === 0 || strpos($details_value, "'") === 0) && 
                    (strrpos($details_value, '"') === strlen($details_value) - 1 || strrpos($details_value, "'") === strlen($details_value) - 1)) {
                    $details_value = substr($details_value, 1, -1);
                }
                
                $data->details = $details_value;
            }
        }

        if (strlen($data->parent) > 0) {
            $component_name = str_replace("{$data->parent}_", '', $name);
            $view_path      = "blocks.{$data->parent}.{$component_name}";
        }

        if ($name == 'insight_details') {
            $url_segments = explode('/', request()->path());
            $slug = end($url_segments);
            $page = Page::where('slug', $slug)->first();
            return view($view_path, compact('data', 'page'));
        }

        return view($view_path, compact('data'));
    }
}
