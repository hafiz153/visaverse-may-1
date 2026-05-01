<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormBuilder extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'fields',
        'steps',
        'active'
    ];

    protected $casts = [
        'fields' => 'array',
        'steps' => 'array',
        'active' => 'boolean'
    ];

    /**
     * Get the route key for the model.
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    /**
     * Set the fields attribute.
     *
     * @param  mixed  $value
     * @return void
     */
    public function setFieldsAttribute($value)
    {
        $this->attributes['fields'] = is_array($value) ? json_encode($value) : $value;
    }

    /**
     * Set the steps attribute.
     *
     * @param  mixed  $value
     * @return void
     */
    public function setStepsAttribute($value)
    {
        $this->attributes['steps'] = is_array($value) ? json_encode($value) : $value;
    }
}