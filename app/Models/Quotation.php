<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Quotation extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'quote_code',
        'customer_name',
        'customer_email',
        'customer_phone',
        'title',
        'date',
        'valid_until',
        'status',
        'tax_rate',
        'discount',
        'notes',
        'items',
    ];

    protected $casts = [
        'items' => 'array',
        'tax_rate' => 'float',
        'discount' => 'float',
    ];
}
