<?php

namespace App\Shortcodes;

use Webwizo\Shortcodes\Facades\Shortcode;
use Illuminate\Support\Facades\View;

class FormBuilderShortcode
{
    /**
     * FormBuilderShortcode Renderer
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
        $viewPath = 'blocks.form_builder.form_builder';
        if (View::exists($viewPath)) {
            return view($viewPath, compact('data'));
        }
    }
}
