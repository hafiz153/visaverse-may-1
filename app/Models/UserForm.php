<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserForm extends Model
{
    use HasFactory;

    protected $table = 'userform';

    protected $fillable = [
        'user_id',
        'form_id',
        'service_id',
        'purchase_id',
        'form_data',
        'updated_data',
        'status',
        'language',
        'comments',
    ];

    protected $casts = [
        'form_data' => 'array',
        'updated_data' => 'array',
        'comments' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function form()
    {
        return $this->belongsTo(FormBuilder::class, 'form_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }
}