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
        Schema::create('racelap_weather', function (Blueprint $table) {
            $table->id();
            $table->foreignId('racelap_id')->unique()->constrained();
            $table->enum('daytime', ['Morning', 'Afternoon', 'Evening', 'Dusk/Dawn']);
            $table->float('wind_speed');
            $table->integer('humidity');
            $table->enum('precipitation', [
                'drizzle','rain', 'sleet', 'snow', 'ice pellets', 'graupel', 'hail'
            ]);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('racelap_weather');
    }
};
