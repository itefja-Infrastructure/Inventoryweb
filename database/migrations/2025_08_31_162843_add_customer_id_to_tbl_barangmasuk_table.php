<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('tbl_barangmasuk', function (Blueprint $table) {
            $table->integer('customer_id')->nullable()->after('karyawan_id');
        });
    }

    public function down()
    {
        Schema::table('tbl_barangmasuk', function (Blueprint $table) {
            $table->dropColumn('customer_id');
        });
    }
};