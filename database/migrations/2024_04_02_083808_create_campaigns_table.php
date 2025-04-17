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
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('Kampagnenavn');
            $table->string('Købsord');
            $table->string('reservationer');
            $table->string('Facebook_opslag');
            $table->string('Instagram_opslag');
            $table->string('Instagram');
            $table->string('Beskedindbakke');
            $table->string('date');
            $table->string('Video');
            $table->string('Billede');
            $table->string('image');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};