<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    /**
     * ✅ Table name
     * By default, Laravel assumes this model uses the `order_items` table.
     */
    protected $table = 'order_items';

    /**
     * ✅ Mass assignable columns
     * Only these fields can be filled when creating or updating an order item.
     */
    protected $fillable = [
        'order_id',
        't_shirt_id',
        'quantity',
        'price',
    ];

    /**
     * ✅ Relationships
     * Each OrderItem belongs to one Order and one TShirt.
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function tShirt()
    {
        return $this->belongsTo(TShirt::class, 't_shirt_id');
    }
}
