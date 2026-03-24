<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('wa', 30);
            $table->text('alamat');
            $table->string('metode_kirim', 50);
            $table->unsignedInteger('subtotal')->default(0);
            $table->unsignedInteger('ongkir')->default(0);
            $table->unsignedInteger('total')->default(0);
            $table->string('status', 50)->default('Menunggu Konfirmasi');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
