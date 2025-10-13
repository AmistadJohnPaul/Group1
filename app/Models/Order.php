<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    /**
     * ✅ Table name
     * Laravel automatically assumes this model uses the `orders` table.
     */
    protected $table = 'orders';

    /**
     * ✅ Columns that can be mass-assigned
     */
    protected $fillable = [
        'user_id',
        'total_price',
        'status',
    ];

    /**
     * ✅ Relationships
     * An Order belongs to one User.
     * Each Order can have many OrderItems.
     * Each Order can have one Payment.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

}
