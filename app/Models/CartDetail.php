<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartDetail extends BaseModel
{
    protected $table = 'cart_details';

    protected $fillable = [
        'cart_id',
        'package_id',
        'section_id',
        'price',
        'offer_price',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'offer_price' => 'decimal:2',
    ];

    /**
     * Get the cart
     */
    public function cart()
    {
        return $this->belongsTo(Cart::class, 'cart_id');
    }
}
