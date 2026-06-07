<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jours', function (Blueprint $table) {
            $table->id();
            $table->foreignId('programme_visite_id')->constrained()->onDelete('cascade');
            $table->integer('numero_jour');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jours');
    }
};