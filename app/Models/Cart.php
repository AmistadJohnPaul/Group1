<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    // Define the fields that can be mass assigned
    protected $fillable = [
        'user_id',
        'tshirt_id',
        'quantity',
    ];

    /**
     * Relationship: A cart item belongs to a T-shirt.
     */
    public function tshirt()
    {
  return $this->belongsTo(\App\Models\TShirt::class);

    }

    /**
     * Relationship: A cart item belongs to a user.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
