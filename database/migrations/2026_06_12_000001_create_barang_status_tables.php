<?php

use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public $withinTransaction = false;

    public function up(): void
    {
        Schema::create('barang_masuk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('quantity');
            $table->string('supplier')->nullable();
            $table->text('description')->nullable();
            $table->string('status')->default(BarangMasuk::STATUS_MENUNGGU);
            $table->timestamp('status_changed_at')->nullable();
            $table->string('created_by')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });

        Schema::create('barang_keluar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('quantity');
            $table->string('requester')->nullable();
            $table->text('description')->nullable();
            $table->string('status')->default(BarangKeluar::STATUS_MENUNGGU_PERSETUJUAN);
            $table->timestamp('status_changed_at')->nullable();
            $table->string('created_by')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->nullableMorphs('loggable');
            $table->string('event');
            $table->text('description');
            $table->json('properties')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('barang_keluar');
        Schema::dropIfExists('barang_masuk');
    }
};
