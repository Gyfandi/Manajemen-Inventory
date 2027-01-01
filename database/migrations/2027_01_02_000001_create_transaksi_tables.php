<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['material_masuk', 'material_keluar'] as $nama) {
            Schema::create($nama, function (Blueprint $table) {
                $table->id();
                $table->foreignId('material_id')->constrained('materials')->restrictOnDelete();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->date('tanggal');
                $table->unsignedInteger('jumlah');
                $table->decimal('harga_satuan', 15, 2);
                $table->decimal('total_harga', 18, 2);
                $table->text('keterangan')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('material_keluar');
        Schema::dropIfExists('material_masuk');
    }
};
