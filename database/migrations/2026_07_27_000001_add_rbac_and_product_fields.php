<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public $withinTransaction = false;

    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'customer'])->default('customer')->after('email');
        });

        Schema::table('items', function (Blueprint $table) {
            $table->text('description')->nullable()->after('name');
            $table->unsignedBigInteger('price')->default(0)->after('category');
            $table->unsignedInteger('weight')->default(0)->after('minimum_stock');
            $table->string('image')->nullable()->after('weight');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif')->after('image');
        });
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn([
                'description',
                'price',
                'weight',
                'image',
                'status',
            ]);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
