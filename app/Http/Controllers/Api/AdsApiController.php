<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ad;

class AdsApiController extends Controller
{
    /**
     * Return visible ads for frontend consumption
     */
    public function index()
    {
        $ads = Ad::query()
            ->where(function ($q) {
                // Treat null status as visible for backward compatibility
                $q->where('status', true)->orWhereNull('status');
            })
            ->orderByDesc('id')
            ->get(['id','title','description','image','button_title','button_link','ads_type','ads_category','identifier','status','hide']);

        return response()->json($ads);
    }
}


