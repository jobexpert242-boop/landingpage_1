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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('country');
            $table->string('address');
            $table->string('phone');
            $table->integer('quantity');
            $table->integer('total');
            $table->string('payment_method');
            $table->string('trx_number')->nullable();
            $table->string('trx_id')->nullable();
            $table->foreignId('product_id');
            $table->enum('status', ['Pending', 'Cancelled', 'Paid'])->default('Pending');
            $table->string('order_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
