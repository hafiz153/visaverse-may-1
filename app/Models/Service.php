<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_type_id',
        'parent_id',
        'name',
        'title',
        'price',
        'commission',
        'processing_time',
        'serial',
        'description',
        'formurl',
        'button_title',
        'button_link',
        'icon',
        'type',
    ];

    public function serviceType()
    {
        return $this->belongsTo(ServiceType::class,'service_type_id');
    }

    public function children()
    {
        return $this->hasMany(Service::class, 'parent_id');
    }

    public function parent()
    {
        return $this->belongsTo(Service::class, 'parent_id');
    }
}

