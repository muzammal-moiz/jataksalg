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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('Produktnavn');
            $table->string('Produktnavns');
            $table->string('Pris');
            $table->string('Før_Pris');
            $table->string('Lager');
            $table->string('Beskrivelse');
            $table->string('SKU');
            $table->string('Produktvægt');
            $table->string('URL');
            $table->string('Variant');
            $table->string('image');
            $table->string('checkbox');
            $table->string('Tilføj_Søgeord');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};