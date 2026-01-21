<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'package_id',
        'order_total',
        'order_offer_total',
        'order_status',
        'payment_status',
        'created_by',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'order_total' => 'decimal:2',
        'order_offer_total' => 'decimal:2',
        'order_status' => 'integer',
        'payment_status' => 'integer',
    ];

    /**
     * Get the user
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get order details
     */
    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class, 'order_id');
    }

    /**
     * Get payments
     */
    public function payments()
    {
        return $this->hasMany(Payment::class, 'order_id');
    }
}
