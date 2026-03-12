<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatalogCurrencyUsage extends Model
{
    use HasFactory;

    protected $table = 'catalog_currency_usages';

    protected $fillable = [
        'currency',
        'requested_at',
    ];

    protected $casts = [
        'requested_at' => 'datetime',
    ];
}
