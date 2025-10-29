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
        Schema::table('racelaps', function (Blueprint $table) {
            $table->foreignId('car_id')->nullable()->after('circuit_id')->constrained();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('racelaps', function (Blueprint $table) {
            $table->dropColumn('car_id');
        });
    }
};
