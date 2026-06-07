<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lieux', function (Blueprint $table) {
            $table->string('nom_ar')->nullable()->after('nom');
            $table->text('description_ar')->nullable()->after('description');
            $table->string('destination_ar')->nullable()->after('destination');
        });

        Schema::table('activites', function (Blueprint $table) {
            $table->string('nom_ar')->nullable()->after('nom');
            $table->text('description_ar')->nullable()->after('description');
            $table->string('destination_ar')->nullable()->after('destination');
        });
    }

    public function down(): void
    {
        Schema::table('lieux', function (Blueprint $table) {
            $table->dropColumn(['nom_ar', 'description_ar', 'destination_ar']);
        });

        Schema::table('activites', function (Blueprint $table) {
            $table->dropColumn(['nom_ar', 'description_ar', 'destination_ar']);
        });
    }
};
