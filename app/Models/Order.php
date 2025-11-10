<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'Pending';
    public const STATUS_COMPLETED = 'Completed';
    public const STATUS_CANCELLED = 'Cancelled';

    protected $fillable = [
        'customer_name',
        'customer_phone',
        'customer_address',
        'order_details',
        'order_status',
    ];

    protected $attributes = [
        'order_status' => self::STATUS_PENDING,
    ];
}
