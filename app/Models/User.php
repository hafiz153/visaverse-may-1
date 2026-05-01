<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\HasApiTokens;
use Silber\Bouncer\Database\HasRolesAndAbilities;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRolesAndAbilities;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'question',
        'answer',
        'google_id',
        'phone_number',
        'country',
        'avatar',
        'type',
        'gender',
        'date',
        'address_1',
        'address_2',
        'city',
        'zip',
        'team_id',
        'rcic_number',
        'experience_years',
        'company',
        'linkedin_profile',
        'status',
    ];

    protected $dates = ['password_updated_at'];


    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function isRole($roleName)
    {

        foreach ($roleName as $role) {
            return ucfirst($role->name);
        }

        return false;
    }

    /**
     * Get the cart items for the user.
     */
    public function cartItems(): HasMany
    {
        return $this->hasMany(Cart::class);
    }

    /**
     * Get the orders for the user.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submissions::class,);
    }

    /**
     * Determine if the user registered via Google.
     *
     * @return bool
     */
    public function getIsGoogleUserAttribute()
    {
        // Assumes there is a 'google_id' column in the users table
        return !empty($this->google_id);
    }

}
