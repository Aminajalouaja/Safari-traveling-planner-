<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jour_lieu', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jour_id')->constrained()->onDelete('cascade');
            $table->foreignId('lieu_id')->constrained()->onDelete('cascade');
            $table->integer('ordre')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jour_lieu');
    }
};