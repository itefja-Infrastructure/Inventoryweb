<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_vendor', function (Blueprint $table) {
            $table->increments('vendor_id');
            $table->string('vendor_nama');
            $table->string('vendor_slug');
            $table->text('vendor_alamat')->nullable();
            $table->string('vendor_notelp')->nullable();
            $table->softDeletes();
            $table->timestamps(); 
        });       
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_vendor');
    }
};
