<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicines', function (Blueprint $table) {
            $table->increments('medicine_id');
            $table->unsignedInteger('category_id')->nullable();
            $table->string('name', 150);
            $table->string('company_name', 100)->nullable();
            $table->string('generic_name', 150)->nullable();
            $table->string('company', 100)->nullable();
            $table->string('drug_class', 100)->nullable();
            $table->text('description')->nullable();
            $table->text('indications')->nullable();
            $table->text('dosage')->nullable();
            $table->text('side_effects')->nullable();
            $table->text('contraindications')->nullable();
            $table->decimal('price', 10, 2);
            $table->integer('stock')->default(0);
            $table->enum('type', ['OTC', 'Prescription'])->default('OTC');
            $table->string('dosage_form', 60)->nullable();
            $table->string('strength', 60)->nullable();
            $table->string('image', 255)->default('assets/images/default.png');
            $table->boolean('is_featured')->default(false);
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('category_id')->references('category_id')->on('categories')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicines');
    }
};
