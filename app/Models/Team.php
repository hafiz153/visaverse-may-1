<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'position',
        'linkedin_url',
        'message',
        'photo',
        'category_id',
        'service_id',
        'experience',
        'specialization',
        'reg_no',
        'language',
        'about',
        'about_image',
        'expertise',
        'services',
        'unavailable_days',
        'unavailable_times',
        'serial',
    ];


        protected $casts = [
        // 'services' => 'array',
        'unavailable_days' => 'array',
        'unavailable_times' => 'array',
    ];

    public function team()
    {
        return $this->belongsTo(Categories::class,'category_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class,'service_id');
    }

    public function purchases()
    {
        return $this->hasMany(Purchase::class, 'members');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}