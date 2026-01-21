<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderDetail extends BaseModel
{
    use HasFactory;

    protected $table = 'order_details';

    protected $fillable = [
        'order_id',
        'package_id',
        'section_id',
        'price',
        'offer_price',
        'expiry_date',
        'created_by',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'offer_price' => 'decimal:2',
        'expiry_date' => 'date',
    ];

    /**
     * Get the order
     */
    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
}
