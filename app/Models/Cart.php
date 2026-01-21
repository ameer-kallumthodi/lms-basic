<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends BaseModel
{
    protected $fillable = [
        'user_id',
        'package_id',
        'cart_total',
        'cart_offer_total',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'cart_total' => 'decimal:2',
        'cart_offer_total' => 'decimal:2',
    ];

    /**
     * Get the user
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get cart details
     */
    public function cartDetails()
    {
        return $this->hasMany(CartDetail::class, 'cart_id');
    }
}
