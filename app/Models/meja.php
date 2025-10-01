<?php

// app/Models/Table.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class meja extends Model
{
    use HasFactory;

    protected $table = 'tables';
    // Define which attributes are mass assignable
    protected $fillable = ['table_number', 'seating_capacity', 'available'];

    // Optional: Define the table name if it's not the plural form of the model name
    // protected $table = 'tables';
}
