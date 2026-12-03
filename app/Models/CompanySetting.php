<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanySetting extends Model
{
    protected $fillable = [
        'company_name',
        'company_logo',
        'gst_number',
        'gst_percentage',
        'address',
        'phone',
        'email',
        'website',
        'footer_note',
        'quotation_template',
        'billing_template',
    ];

    protected $casts = [
        'gst_percentage' => 'float',
    ];
}
