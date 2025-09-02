<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // tambahkan ini

class BarangModel extends Model
{
    use HasFactory,
    SoftDeletes; // aktifkan SoftDeletes

    protected $table = "tbl_barang";
    protected $primaryKey = 'barang_id';
    protected $dates = ['deleted_at'];
    protected $fillable = [
        'jenisbarang_id',
        'satuan_id',
        'merk_id',
        'vendor_id',
        'barang_kode',
        'barang_nama',
        'barang_slug',
        'barang_harga',
        'barang_stok',
        'barang_gambar',
    ]; 
}
