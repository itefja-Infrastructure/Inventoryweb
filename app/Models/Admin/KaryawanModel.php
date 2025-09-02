<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class KaryawanModel extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'tbl_karyawan';
    protected $primaryKey = 'karyawan_id';
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'karyawan_kode',
        'karyawan_nama',
        'karyawan_divisi',
        'karyawan_slug',
        'karyawan_notelp',
        'karyawan_alamat'
    ];
}