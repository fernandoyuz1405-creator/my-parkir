<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    use HasFactory;

    // Menyesuaikan nama tabel di database sesuai modul
    protected $table = 'tb_kendaraan';
    
    // Menyesuaikan primary key tabel
    protected $primaryKey = 'id_kendaraan';

    // Kolom yang diizinkan untuk mass assignment
    protected $fillable = [
        'plat_nomor',
        'jenis_kendaraan',
        'warna',
        'pemilik',
        'id_user'
    ];

    // Relasi ke tabel user (petugas/admin yang mendaftarkan)
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    // Relasi ke tabel transaksi parkir
    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'id_kendaraan', 'id_kendaraan');
    }
}