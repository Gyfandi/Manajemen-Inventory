<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->string('kode_material', 50)->unique();
            $table->string('nama_material', 150);
            $table->foreignId('kategori_id')->constrained('categories')->restrictOnDelete();
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
            $table->string('satuan', 30);
            $table->text('deskripsi')->nullable();
            $table->timestamps();

            $table->index('nama_material');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};
