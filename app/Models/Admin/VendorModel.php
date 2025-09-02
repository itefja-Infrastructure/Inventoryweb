<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VendorModel extends Model
{
    use HasFactory,
    SoftDeletes; // aktifkan SoftDeletes

    protected $table = 'tbl_vendor';
    protected $primaryKey = 'vendor_id';
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'vendor_nama',
        'vendor_slug',
        'vendor_notelp',
        'vendor_alamat'
    ];
}