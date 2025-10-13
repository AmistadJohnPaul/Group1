<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    /**
     * ✅ Table name
     * By default, Laravel assumes this model uses the `payments` table.
     */
    protected $table = 'payments';

    /**
     * ✅ Mass assignable columns
     * These fields can be safely filled when creating or updating payments.
     */
    protected $fillable = [
        'order_id',
        'amount',
        'payment_method',
        'status',
    ];

    /**
     * ✅ Relationships
     * Each payment belongs to one specific order.
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
