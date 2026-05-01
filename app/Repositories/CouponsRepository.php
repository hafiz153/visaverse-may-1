<?php

namespace App\Repositories;

use App\Models\Coupon;
use App\Models\Service;

class CouponsRepository
{
    public function all()
    {
        return Coupon::all();
    }

    public function find($id)
    {
        return Coupon::findOrFail($id);
    }

    public function findByCode($code)
    {
        return Coupon::where('code', $code)->first();
    }

    public function create(array $data)
    {
        return Coupon::create($data);
    }

    public function update($id, array $data)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->update($data);
        return $coupon;
    }

    public function getServicePrice($serviceId)
    {
        $service = Service::findOrFail($serviceId);
        return $service->price;
    }

    public function delete($id)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->delete();
        return true;
    }
}
