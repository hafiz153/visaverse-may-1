<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Note;

class Purchase extends Model
{
    //
    protected $guarded = [];

    protected $casts = [
        'documents' => 'array'
    ];

    public function submissions()
    {
        return $this->belongsTo(Submissions::class,'submission_id');
    }

    public function rcic()
    {
        return $this->belongsTo(Team::class,'members');
    }

    public function user()
    {
        return $this->belongsTo(User::class,'members','team_id');
    }

    public function servicess()
    {
        return $this->belongsTo(Service::class,'services');
    }

    public function form()
    {
        return $this->belongsTo(FormBuilder::class,'formurl');
    }

    public function notes()
    {
        return $this->hasMany(Note::class);
    }

    public function userforms()
    {
        return $this->hasMany(UserForm::class)->where('status', '!=', 'draft');
    }
}
