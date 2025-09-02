<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // tambahkan ini

class BarangkeluarModel extends Model
{
     use HasFactory, SoftDeletes; // aktifkan SoftDeletes

    protected $table = "tbl_barangkeluar";
    protected $primaryKey = 'bk_id';
    protected $dates = ['deleted_at'];
    public $timestamps = true;  
    protected $fillable = [
        'karyawan_id',
        'bk_kode',
        'barang_kode',
        'bk_tanggal',
        'bk_tujuan',
        'bk_jumlah',
        
    ]; 
}
