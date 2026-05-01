<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCouponRequest;
use App\Repositories\CouponsRepository;
use Illuminate\Support\Str;
use App\Http\Traits\QueryTraits;
use Illuminate\Http\Request;

class CouponsController extends Controller
{
    use QueryTraits;
    protected $couponRepository;

    public function __construct(CouponsRepository $couponRepository)
    {
        $this->couponRepository = $couponRepository;
    }

    public function index()
    {
        $user          = $this->getUser();
        $username      = $this->getUserName();
        $datas = $this->couponRepository->all();
        return view('admin.coupons.index', compact('user', 'username', 'datas'));
    }

    public function create()
    {
        $user          = $this->getUser();
        $username      = $this->getUserName();
        return view('admin.coupons.create', compact('user', 'username'));
    }

    public function store(StoreCouponRequest $request)
    {
        try {
            $coupon = $this->couponRepository->create($request->validated());
            return response()->json([
                'status' => 'success',
                'message' => 'Coupon created successfully',
                'data' => $coupon
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create coupon',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function edit($id)
    {
        $user = $this->getUser();
        $username = $this->getUserName();
        $data = $this->couponRepository->find($id);
        return view('admin.coupons.edit', compact('user', 'username', 'data'));
    }

    public function update(StoreCouponRequest $request, $id)
    {
        try {
            $coupon = $this->couponRepository->update($id, $request->validated());
            return response()->json([
                'status' => 'success',
                'message' => 'Coupon updated successfully',
                'data' => $coupon
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update coupon',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function apply(Request $request)
    {
        $coupon = $this->couponRepository->findByCode($request->coupon_code);

        if (!$coupon) {
            return response()->json(['status' => 'error', 'message' => 'Invalid coupon code.'], 404);
        }

        // You can add more validation logic here (e.g., expiry date, usage limits)

        return response()->json([
            'status' => 'success',
            'discount' => $coupon->discount_amount,
            'discount_type' => $coupon->discount_type,
        ]);
    }

    public function validateCoupon(Request $request)
    {
        // dd($request->all());
        $coupon = $this->couponRepository->findByCode($request->coupon_code);

        if (!$coupon || $coupon->status !== 1 || ($coupon->expires_at && now() > $coupon->expires_at)) {
            return response()->json(['status' => 'error', 'message' => 'Invalid or expired coupon code.'], 404);
        }

        // Calculate total price of selected services
        $purchaseState = $request->session()->get('purchase_flow_state');
        $totalPrice = 0;
        // dd($purchaseState);

        $totalPrice = getSelectedServiceprice($purchaseState);


        // Validate total price and discount amount
        if ($totalPrice <= 0) {
            return response()->json(['status' => 'error', 'message' => 'discount is not valid'], 400);
        }

        if ($coupon->discount_type === 'percent') {
            $discountAmount = ($totalPrice * $coupon->discount_amount) / 100;
            if ($discountAmount > $totalPrice) {
                return response()->json(['status' => 'error', 'message' => 'Discount amount cannot be greater than total price.'], 400);
            }

            // dd($discountAmount);
        }



        if ($coupon->discount_type === 'fixed' && $coupon->discount_amount > $totalPrice) {
            return response()->json(['status' => 'error', 'message' => 'Discount amount cannot be greater than total price.'], 400);
        }

        return response()->json([
            'status' => 'success',
            'discount' => $discountAmount ?? $coupon->discount_amount,
            'discount_type' => $coupon->discount_type,
            'total_price' => $totalPrice
        ]);
    }

    public function destroy($id)
    {
        try {
            $this->couponRepository->delete($id);
            return response()->json([
                'status' => 'success',
                'message' => 'Coupon deleted successfully'
            ], 204);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete coupon',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
