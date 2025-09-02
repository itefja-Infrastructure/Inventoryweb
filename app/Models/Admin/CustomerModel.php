<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // tambahkan ini

class CustomerModel extends Model
{
    use HasFactory, SoftDeletes; // aktifkan SoftDeletes

    protected $table = "tbl_customer";
    protected $primaryKey = 'customer_id';
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'customer_nama',
        'customer_slug',
        'customer_alamat',
        'customer_notelp',
    ]; 
}