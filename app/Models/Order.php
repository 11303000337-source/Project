<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'customer_id',
        'total_amount',
        'tracking_charge',
        'delivery_method',
        'fulfillment_status',
        'payment_status',
        'payment_method',
        'pickup_location',
        'pickup_date',
        'qr_reference',
        'delivered_at',
        'delivery_date',
        'first_name',
        'last_name',
        'phone_number',
        'email_address',
        'dzongkhag',
        'gewog',
        'full_address',
        'delivery_fee',
        'cancel_reason',
        'cancelled_at',
    ];

    protected $casts = [
        'pickup_date' => 'date',
        'delivery_date' => 'date',
        'delivered_at' => 'datetime',
        'total_amount' => 'decimal:2',
        'tracking_charge' => 'decimal:2',
        'delivery_fee' => 'decimal:2',
    ];

    // Relationships
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'orders_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'order_id', 'orders_id');
    }
}
