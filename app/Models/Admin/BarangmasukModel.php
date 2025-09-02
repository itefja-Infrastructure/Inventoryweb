<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // tambahkan ini

class BarangmasukModel extends Model
{
    use HasFactory, SoftDeletes; // aktifkan SoftDeletes

    protected $table = "tbl_barangmasuk";
    protected $primaryKey = 'bm_id';
    protected $dates = ['deleted_at'];
    public $timestamps = true;  
    protected $fillable = [
        'karyawan_id',
        'bm_kode',
        'barang_kode',
        'barang_nama',
        'bm_tanggal',
        'bm_jumlah'
    ]; 
}
