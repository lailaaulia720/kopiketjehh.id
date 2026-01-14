<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('courier')->nullable();        // JNE / J&T / SiCepat
    $table->string('tracking_number')->nullable(); // nomor resi
    $table->timestamp('shipped_at')->nullable();  // waktu kirim
    $table->timestamp('completed_at')->nullable();// waktu diterima
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            //
        });
    }
};
