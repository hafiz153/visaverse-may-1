<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use App\Models\Options;
use App\Models\Service;
use App\Repositories\CouponsRepository;

class PaymentController extends Controller
{
    protected $couponRepository;

    public function __construct(CouponsRepository $couponRepository)
    {
        $this->couponRepository = $couponRepository;
    }

    public function createPaymentIntent(Request $request)
    {

        // dd($request->all());
        $options = Options::find(1);
        $vatRate = $options->vat_tax ?? 0;
        $selectedServiceIds = $request->session()->get('selected_services', []);
        $services = Service::whereIn('id', $selectedServiceIds)->get();
        $subtotal = $services->sum('price');

        $discount = 0;
        if ($request->has('coupon_code')) {
            $coupon = $this->couponRepository->findByCode($request->coupon_code);
            if ($coupon) {
                if ($coupon->discount_type === 'percentage') {
                    $discount = ($subtotal * $coupon->discount) / 100;
                } else {
                    $discount = $coupon->discount;
                }
            }
        }

        $vat = (($subtotal - $discount) * $vatRate) / 100;
        $total = ($subtotal - $discount) + $vat;

        Stripe::setApiKey(env('STRIPE_SECRET'));

        try {
            $paymentIntent = PaymentIntent::create([
                'amount' => $total * 100, // Amount in cents
                'currency' => 'usd',
            ]);

            return response()->json([
                'clientSecret' => $paymentIntent->client_secret,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'vat' => $vat,
                'total' => $total,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
