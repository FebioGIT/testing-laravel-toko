<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    /**
     * @var string
     */
    protected $table = 'barangs'; 
    
    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'nama',
        'id_kategori', 
        'qty',
        'harga_beli',
        'harga_jual',
    ];
}