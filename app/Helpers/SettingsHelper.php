<?php

use App\Models\Options;
use Illuminate\Support\Facades\Auth;
use Silber\Bouncer\Bouncer;

if (!function_exists('settings')) {

    /**
     * description
     *
     * @param
     * @return
     */
    function settings($value, $json = null)
    {
        $settings   = Options::first();
        if ($json == true) {
            return json_decode($settings[$value]);
        } else {
            return $settings[$value];
        }
    }

    /**
     * Check if the authenticated user has a specific ability.
     *
     * @param string $ability
     * @param string $entityType
     * @return bool
     */
    function userHasAbility($ability, $entityType)
    {
        $user = auth()->user();
        $abilities = $user->getAbilities();

        // dd($abilities);

        // Handle comma-separated abilities
        $requestedAbilities = explode(',', $ability);

        // dd($requestedAbilities);

        foreach ($requestedAbilities as $singleAbility) {
            $singleAbility = trim($singleAbility);
            $hasAbility = false;

            foreach ($abilities as $userAbility) {
                if ($userAbility->name === $singleAbility && $userAbility->entity_type === $entityType) {
                    $hasAbility = true;
                    return true;
                }
            }
            // dd($hasAbility, $singleAbility, $entityType, $abilities);

            if (!$hasAbility) {
                return false;
            }
        }

        return true;
    }

    function userid()
    {
        return Auth::id();
    }
}
