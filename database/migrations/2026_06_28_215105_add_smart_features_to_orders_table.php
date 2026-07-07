<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('qr_code')->nullable();
            $table->integer('estimated_time')->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('preparing_at')->nullable();
            $table->timestamp('ready_at')->nullable();
            $table->string('source')->default('pos'); // pos, qr, online, kiosk
            $table->text('feedback')->nullable();
            $table->integer('rating')->nullable();
            $table->string('delivery_address')->nullable();
            $table->string('delivery_charge')->default(0);
            $table->boolean('is_delivery')->default(false);
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'qr_code', 'estimated_time', 'accepted_at',
                'preparing_at', 'ready_at', 'source',
                'feedback', 'rating', 'delivery_address',
                'delivery_charge', 'is_delivery'
            ]);
        });
    }
};