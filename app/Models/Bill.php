<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bill extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'bill_code',
        'customer_name',
        'customer_email',
        'customer_phone',
        'quotation_id',
        'title',
        'date',
        'due_date',
        'amount',
        'tax_rate',
        'discount',
        'paid_amount',
        'status',
        'method',
        'notes',
        'items',
    ];

    protected $casts = [
        'amount' => 'float',
        'paid_amount' => 'float',
        'tax_rate' => 'float',
        'discount' => 'float',
        'items' => 'array',
    ];
}
