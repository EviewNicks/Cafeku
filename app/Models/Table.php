<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Table extends Model
{
    use HasFactory;

    // Define which attributes are mass assignable
    protected $fillable = ['table_number', 'seating_capacity', 'available'];
}
