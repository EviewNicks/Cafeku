<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class menu extends Model
{
    use HasFactory;

    protected $table = 'menus'; // Nama tabel di database
    protected $fillable = ['nama_menu', 'deskripsi', 'harga', 'tersedia']; // Kolom-kolom yang digunakan
}
