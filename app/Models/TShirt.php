<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tshirt extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     * (Optional if your table name is 'tshirts')
     */
    protected $table = 'tshirts';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'description',
        'price',
        'size',
          'category',
        'image',
    ];

    /**
     * Example of an accessor (optional)
     * It automatically adds full URL path to the image.
     */
    public function getImageUrlAttribute()
    {
        return asset('storage/' . $this->image);
    }
}
