<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->increments('order_id');
            $table->unsignedInteger('user_id');
            $table->decimal('total_amount', 10, 2)->default(0);
            $table->enum('status', ['pending', 'processing', 'shipped', 'delivered', 'cancelled'])->default('pending');
            $table->text('delivery_address');
            $table->string('phone', 20)->nullable();
            $table->string('payment_method', 20)->default('cod');
            $table->string('payment_note', 255)->default('');
            $table->text('notes')->nullable();
            $table->string('payment', 20)->default('cod');
            $table->timestamp('created_at')->useCurrent();
            $table->unsignedInteger('delivery_man_id')->nullable();
            $table->boolean('is_seen')->default(false);
            $table->string('name', 100)->default('');
            $table->text('address')->nullable();
            $table->decimal('total', 10, 2)->default(0);
            $table->enum('delivery_status', ['not_assigned', 'assigned', 'picked_up', 'on_the_way', 'delivered', 'failed'])->default('not_assigned');
            $table->timestamp('delivered_at')->nullable();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->increments('item_id');
            $table->unsignedInteger('order_id');
            $table->unsignedInteger('medicine_id');
            $table->integer('quantity')->default(0);
            $table->decimal('unit_price', 10, 2)->default(0);
            $table->string('name', 150)->default('');
            $table->decimal('price', 10, 2)->default(0);
            $table->integer('qty')->default(1);

            $table->foreign('order_id')->references('order_id')->on('orders')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
