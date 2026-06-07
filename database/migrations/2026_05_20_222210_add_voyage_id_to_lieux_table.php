<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('lieux', function (Blueprint $table) {
            $table->foreignId('voyage_id')
                ->nullable()
                ->constrained('voyages')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('lieux', function (Blueprint $table) {
            $table->dropForeign(['voyage_id']);
            $table->dropColumn('voyage_id');
        });
    }
};