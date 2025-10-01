<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class data extends Model
{
    use HasFactory;

    // Jika nama tabel di database tidak sesuai konvensi Laravel, definisikan nama tabelnya:
    // protected $table = 'nama_tabel';

    // Jika ingin menentukan kolom-kolom yang bisa diisi massal (mass assignment):
    protected $fillable = ['title', 'value'];

    // Jika tidak ingin menggunakan timestamps (created_at, updated_at):
    // public $timestamps = false;
}
