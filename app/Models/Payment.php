<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'amount',
        'payment_method',
        'bank_code',
    ];

    // Jika Anda menggunakan timestamps
    public $timestamps = true;
}
