<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_men', function (Blueprint $table) {
            $table->increments('delivery_man_id');
            $table->string('name', 120);
            $table->string('phone', 30);
            $table->string('email', 150)->nullable();
            $table->string('vehicle', 60)->nullable();
            $table->string('area', 150)->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamp('created_at')->useCurrent();
        });

        // Note: orders.delivery_man_id already exists as a plain nullable column
        // (see create_orders_tables migration) — intentionally not adding a DB-level
        // foreign key here, since your live database already has its own raw-SQL
        // constraints and adding another one risks the same conflict we hit with
        // order_items earlier. The app manages this relationship in code instead.
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_men');
    }
};
