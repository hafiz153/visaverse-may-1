<?php

namespace App\Http\Controllers\Admin;

use App\Models\Options;
use App\Http\Traits\QueryTraits;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\UpdateOptionsRequest;
use Symfony\Component\HttpFoundation\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class OptionsController extends Controller
{
    use QueryTraits;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $options        = Options::findOrFail(1);
        $socials        = json_decode($options['social']);

        return view('admin.options.index', [
            'username'      => $this->getUserName(),
            'user'          => $this->getUser(),
            'formValue'     => $options,
            'socials'       => $socials,
        ]);
    }
    /**
     * Remove Featured Image
     *
     *@return \Illuminate\Http\Response
     */
    public function remove_featured_image(Request $request)
    {
        $path =  $request->src;

        if ($path) {
            Storage::delete($path); // has been deleted images
            Options::where('id', 1)->update(['src' => '']); // empty src value
            return response()->json([
                'status' => true,
            ]);
        }
        return response()->json([
            'status' => false,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateOptionsRequest  $request
     * @param  \App\Models\Options  $options
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateOptionsRequest $request, Options $options)
    {
        if (userHasAbility('create,edit', 'App\Models\Options') || userid() == 1) {

        try {
            $social_arr             = $request->soical;
            $social_url_arr         = $request->soical_url;
            $social_array           = array_combine($social_arr, $social_url_arr);

            // Request
            $meta_title             = $request->meta_title;
            $address                = $request->address;
            $phone_number           = $request->phone_number;
            $email                  = $request->email;
            $vat_tax                = $request->vat_tax;

            // Store
            $options                = Options::findOrFail(1);
            $options->meta_title    = $meta_title;
            $options->address       = $address;
            $options->phone_number  = $phone_number;
            $options->email         = $email;
            $options->vat_tax       = $vat_tax;
            $options->social        = json_encode($social_array);

            if (!empty($request->file('photo'))) {
                // remove previous image
                if ($options->src) {
                    Storage::disk('public')->delete($options->src);
                }

                $image = $request->file('photo');

                // Create image manager with GD driver
                $manager = new ImageManager(new Driver());
                $compressedImage = $manager->read($image->getContent());

                // Set quality and convert to WebP without resizing
                $quality = 80;
                $webpContent = $compressedImage->toWebp($quality);

                $filename = time() . '.webp';
                $path = 'images/themes/' . $filename;
                Storage::disk('public')->put($path, (string)$webpContent);
                $options->src = $path;
            }

            if (!empty($request->file('footer_logo'))) {
                // remove previous image
                if ($options->footer_logo) {
                    Storage::disk('public')->delete($options->footer_logo);
                }

                $image = $request->file('footer_logo');
                // Create image manager with GD driver
                $manager = new ImageManager(new Driver());
                $compressedImage = $manager->read($image->getContent());
                // Set quality and convert to WebP without resizing
                $quality = 80;
                $webpContent = $compressedImage->toWebp($quality);
                $filename = time() . '.webp';
                $path = 'images/themes/' . $filename;
                Storage::disk('public')->put($path, (string)$webpContent);
                $options->footer_logo   = $path;
            }

            $options->save();

            return response()->json([
                'status'    => 'success',
                'message'   => 'Option has been updated!',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'    => 'error',
                'message'   => 'Error updating options: ' . $e->getMessage(),
            ], 500);
        }
        } else {
            return response()->json([
                'status' => 'error',
                'success' => false,
                'message' => 'Unauthorized action.',
            ], 403);
        }
    }
}
