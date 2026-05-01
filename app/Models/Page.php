<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Categories;
use App\Models\User;

class Page extends Model
{
    use HasFactory;

    protected $dates = ['created_at', 'updated_at'];




    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'title',
        'type',
        'sub_category',
        'lang',
        'thumbnail',
        'description',
        'date',
        'slug',
        'content',
        'content_html',
        'status',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'h1_tag',
    ];

    // public function category()
    // {
    //     return $this->belongsTo(Categories::class)->withTrashed();
    // }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function categories()
    {
        return $this->belongsTo(Categories::class, 'type');
    }

    public function category()
    {
        return $this->belongsTo(Categories::class, 'sub_category');
    }
}
