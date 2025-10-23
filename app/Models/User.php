<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * ✅ The table associated with the model.
     */
    protected $table = 'users';

    /**
     * ✅ The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // 'user' or 'admin'
    ];

    /**
     * ✅ The attributes that should be hidden for arrays or JSON responses.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * ✅ The attributes that should be cast to native types.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    public function cartItems()
{
    return $this->hasMany(\App\Models\Cart::class);
}

    /**
     * ✅ Relationships
     * A user can have many orders.
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
