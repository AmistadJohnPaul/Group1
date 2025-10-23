<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    /**
     * Table name (optional if it matches 'orders').
     */
    protected $table = 'orders';

    /**
     * Fields that can be mass-assigned.
     */
    protected $fillable = [
        'user_id',
        
        'quantity',
        'total_price',
        'status',
    ];

    /**
     * 🧍‍♂️ Each order belongs to one user.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * 👕 Each order belongs to one T-shirt.
     */
 public function items()
{
 return $this->hasMany(OrderItem::class, 'order_id');
}
public function orderItems()
{
    return $this->hasMany(OrderItem::class, 'order_id');
}
}
