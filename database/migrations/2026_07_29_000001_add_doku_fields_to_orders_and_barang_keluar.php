<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public $withinTransaction = false;

    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('doku_request_id')->nullable()->after('payment_reference');
            $table->string('doku_session_id')->nullable()->after('doku_request_id');
            $table->string('doku_token_id')->nullable()->after('doku_session_id');
            $table->text('doku_payment_url')->nullable()->after('doku_token_id');
            $table->timestamp('doku_expired_at')->nullable()->after('doku_payment_url');
            $table->string('doku_notification_id')->nullable()->after('doku_expired_at');
            $table->json('doku_response')->nullable()->after('doku_notification_id');
            $table->json('doku_notification_payload')->nullable()->after('doku_response');
        });

        Schema::table('barang_keluar', function (Blueprint $table) {
            $table->foreignId('order_id')->nullable()->after('created_by')->constrained()->nullOnDelete();
            $table->foreignId('order_item_id')->nullable()->after('order_id')->constrained()->nullOnDelete();
            $table->unique('order_item_id');
            $table->index('order_id');
        });
    }

    public function down(): void
    {
        Schema::table('barang_keluar', function (Blueprint $table) {
            $table->dropUnique(['order_item_id']);
            $table->dropIndex(['order_id']);
            $table->dropConstrainedForeignId('order_item_id');
            $table->dropConstrainedForeignId('order_id');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'doku_request_id',
                'doku_session_id',
                'doku_token_id',
                'doku_payment_url',
                'doku_expired_at',
                'doku_notification_id',
                'doku_response',
                'doku_notification_payload',
            ]);
        });
    }
};
