<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('racelap_proof_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('racelap_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('type');
            $table->timestamps();
        });

        DB::statement("ALTER TABLE racelap_proof_images ADD image MEDIUMBLOB");

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('racelap_proof_images');
    }
};
