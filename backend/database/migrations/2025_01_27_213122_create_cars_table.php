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
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->string("name");
            $table->integer("weight");
            $table->enum("gearbox", ["Automatic", "Manual"]);
            $table->integer("power_hp");
            $table->integer("power_kw");
            $table->enum("fuel_type", ["Petrol", "Diesel", "Electric", "Hybrid"]);
            $table->enum("drivetrain", ["FWD", "RWD", "AWD", "4WD"]);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
