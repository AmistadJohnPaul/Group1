<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TShirt extends Model
{
    use HasFactory;

    /**
     * ✅ Table name (optional if it matches the plural form of the model)
     * Laravel will automatically map this model to the `t_shirts` table.
     */
    protected $table = 't_shirts';

    /**
     * ✅ Columns that can be mass assigned.
     * These are the fields you can safely insert/update using create() or update().
     */
    protected $fillable = [
        'name',
        'description',
        'size',
        'price',
        'stock',
        'image_url',
    ];

    /**
     * ✅ Relationships
     * A T-Shirt can belong to many order items (many-to-many through order_items).
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
