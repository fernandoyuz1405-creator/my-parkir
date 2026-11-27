<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Transaksi extends Model
{
    protected $table = 'tb_transaksi';
    protected $primaryKey = 'id_parkir';
    protected $fillable = ['id_kendaraan','waktu_masuk','waktu_keluar','id_tarif','durasi_jam','biaya','status_masuk','id_user','id_area'];

    public function kendaraan()
    {
        return$this->belongsTo(kendaraan::class,'id_kendaraan','id_kendaraan');
    }

    public function tarif()
    {
        return$this->belongsTo(tarif::class,'id_tarif','id_tarif');
    }
    public function petugas()
    {
        return$this->belongsTo(User::class,'id_user','id_user');
    }

    public function area()
    {
        return$this->belongsTo(AreaParkir::class,'id_area','id_area');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
