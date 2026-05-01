<?php

namespace App\Shortcodes;

use App\Models\FormBuilder;
use App\Models\Purchase;
use App\Models\UserForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Webwizo\Shortcodes\Facades\Shortcode;
use Illuminate\Support\Facades\View;

use function Laravel\Prompts\form;

class FormShortcode
{
    /**
     * FormShortcode Renderer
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

        // dd($data, request()->all());

        if (!Auth::check()) {
            abort(404);
        }
        // Check if the view exists
        $viewPath = 'blocks.form.form';
        $form = FormBuilder::where('id', $data->id)->first();

        // dd($form);

        $user = Auth::user();
        $submissions = Auth::user()->submissions()->get();
        $submissionIds = $submissions->pluck('id')->toArray();
        $purchases = Purchase::whereIn('submission_id', $submissionIds)
            ->where('formurl', $form->id)
            ->where('id', request()->purchase)
            ->whereNotIn('status', ['cancelled', 'completed'])
            ->first();

        // dd($form,$submissionIds, $purchases);

        if (!$purchases && auth()->user()->type != 'client') {
            abort(404);
        }
        if (auth()->user()->type != 'client') {

            // $userform = UserForm::where('form_id', $form->id)->where('user_id', $user->id)->first();
            $userform = UserForm::where('form_id', $form->id)
                ->where('user_id', Auth::id())
                ->where('purchase_id', $purchases->id)
                ->first();

            if ($userform) {
                $draftData = $userform->updated_data ?? $userform->form_data;
                if (View::exists($viewPath)) {
                    return view($viewPath, compact('data', 'form', 'draftData'));
                }
            }
        }


        // dd($form);

        if (View::exists($viewPath)) {
            return view($viewPath, compact('data', 'form'));
        }
    }
}
