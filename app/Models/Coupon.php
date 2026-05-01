<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code',
        'discount_amount',
        'discount_type',
        'expires_at',
        'usage_limit',
        'used_count',
        'status',
    ];

    public function isActive()
    {
        return $this->status === 1 && 
               ($this->expires_at === null || $this->expires_at > now()) &&
               ($this->usage_limit === null || $this->used_count < $this->usage_limit);
    }
}
