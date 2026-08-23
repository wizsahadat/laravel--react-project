<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->string('key', 100)->primary();
            $table->text('value')->nullable();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });

        $defaults = [
            'delivery_charge' => '60',
            'free_delivery_threshold' => '500',
            'delivery_areas' => "Dhaka\nNarayanganj\nGazipur",
            'cod_enabled' => '1',
            'bkash_enabled' => '1',
            'nagad_enabled' => '1',
            'bkash_number' => '01827505973',
            'nagad_number' => '01827505973',
        ];

        foreach ($defaults as $key => $value) {
            DB::table('settings')->insert(['key' => $key, 'value' => $value]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
