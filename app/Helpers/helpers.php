<?php

use App\Models\Options;
use App\Models\Submissions;
use Illuminate\Support\Facades\Http;

function limit_words($string, $wordLimit = 50)
{
    $words = explode(' ', $string);
    if (count($words) > $wordLimit) {
        return implode(' ', array_slice($words, 0, $wordLimit)) . '...';
    }

    return $string;
}

function checkPreArrivalServices()
{
    if (session()->has('selected_services')) {
        $selectedServices = session()->get('selected_services');

        // Get services from modal_services table with type 'pre_arrival'
        $preArrivalServices = \App\Models\Service::where('service_type_id', '1')
            ->pluck('id')
            ->toArray();

        // Check if any selected service matches pre-arrival service IDs
        return !empty(array_intersect($selectedServices, $preArrivalServices));
    }

    return false;
}

function checkPostArrivalServices()
{
    if (session()->has('selected_services')) {
        $selectedServices = session()->get('selected_services');

        // Get services from modal_services table with type 'post_arrival'
        $postArrivalServices = \App\Models\Service::where('service_type_id', '4')
            ->pluck('id')
            ->toArray();

        // Check if any selected service matches post-arrival service IDs
        return !empty(array_intersect($selectedServices, $postArrivalServices));
    }

    return false;
}

function getVatTax()
{
    // Get VAT tax percentage from settings table
    $vatTax = Options::first()->vat_tax ?? 13;

    return $vatTax;
}

function getUserTimezone()
{
    if (session()->has('user_timezone')) {
        return session()->get('user_timezone');
    }

    $ip = request()->ip();

    // Localhost fallback
    if ($ip === '127.0.0.1' || $ip === '::1') {
        session()->put('user_timezone', 'Asia/Dhaka');
        return 'Asia/Dhaka';
    }

    try {
        // Call free IP API
        $response = Http::get("http://ip-api.com/json/{$ip}?fields=status,message,timezone");

        if ($response->successful() && $response['status'] === 'success') {
            $timezone = $response['timezone'];
            session()->put('user_timezone', $timezone);
            return $timezone;
        }
    } catch (\Exception $e) {
        // Fail silently and fallback
    }

    // Fallback timezone
    return 'UTC';
}

function generateOrderId()
{
    do {
        // Generate 4 random uppercase letters
        $letters = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 4);

        // Generate 6 random numbers
        $numbers = str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);

        // Combine letters and numbers to create 10-digit order ID
        $orderId = $letters . $numbers;

        // Check if order ID exists in submissions table
        $exists = Submissions::where('order_id', $orderId)->exists();
    } while ($exists); // Keep generating until we get a unique ID

    return $orderId;
}

function getusercountry()
{
    if (session()->has('user_country')) {
        return session()->get('user_country');
    }

    $ip = request()->ip();

    // Localhost fallback
    if ($ip === '127.0.0.1' || $ip === '::1') {
        session()->put('user_country', 'bd');
        return 'bd';
    }

    try {
        // Call free IP API
        $response = Http::get("http://ip-api.com/json/{$ip}?fields=status,message,countryCode");

        if ($response->successful() && $response['status'] === 'success') {
            $countrycode = strtolower($response['countryCode']);
            session()->put('user_country', $countrycode);
            return $countrycode;
        }
    } catch (\Exception $e) {
        // Fail silently and fallback
    }

    // Fallback country code
    return 'us';
}

function getUserCountryCode()
{
    if (session()->has('user_country_code')) {
        return session()->get('user_country_code');
    }

    $ip = request()->ip();

    // Country calling code mapping
    $countryCallingCodes = [
        'BD' => '+880',
        'IN' => '+91',
        'US' => '+1',
        // Add more country codes as needed
    ];

    // Localhost fallback
    if ($ip === '127.0.0.1' || $ip === '::1') {
        session()->put('user_country_code', '+880'); // Bangladesh calling code
        return '+880';
    }

    try {
        // Call free IP API
        $response = Http::get("http://ip-api.com/json/{$ip}?fields=status,message,countryCode");

        if ($response->successful() && $response['status'] === 'success') {
            $countryCode = strtoupper($response['countryCode']);
            $callingCode = $countryCallingCodes[$countryCode] ?? '+1'; // Default to US calling code if not found
            session()->put('user_country_code', $callingCode);
            return $callingCode;
        }
    } catch (\Exception $e) {
        // Fail silently and fallback
    }

    // Fallback country calling code (US)
    return '+1';
}

function getSelectedService($purchaseState)
{
    // Get selected service from child service or first service in array
    $selectedServiceId = $purchaseState['child_service'] ?? ($purchaseState['services'][0] ?? null);

    // Return null if no service ID found
    if (!$selectedServiceId) {
        return null;
    }

    // Get service model data
    $serviceData = \App\Models\Service::find($selectedServiceId);

    return $serviceData;
}
function getSelectedServicePrice($purchaseState)
{
    // Get selected service from child service or first service in array
    $selectedServiceId = $purchaseState['child_service'] ?? ($purchaseState['services'][0] ?? null);

    // Return 0 if no service ID found
    if (!$selectedServiceId) {
        return 0;
    }

    // Get service model data
    $serviceData = \App\Models\Service::find($selectedServiceId);

    // Return the service price, default to 0 if not found
    return $serviceData ? $serviceData->price : 0;
}


function GetTeamId($service_id)
{
    $teams = \App\Models\Team::whereRaw("FIND_IN_SET(?, service_id)", [$service_id])->pluck('id')->toArray();
    return !empty($teams) ? $teams : [0];
}

function SubServices($service_id)
{
    $sub_services = \App\Models\Service::where('parent_id', $service_id)->pluck('id')->toArray();
    return $sub_services;
    
}
