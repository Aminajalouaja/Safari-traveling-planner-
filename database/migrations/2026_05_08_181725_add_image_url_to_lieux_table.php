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
        Schema::table('lieux', function (Blueprint $table) {
        $table->string('image_url')->nullable()->after('est_actif');
        $table->string('site_web')->nullable()->after('image_url');
        $table->string('adresse')->nullable()->after('site_web');
        $table->decimal('rating', 3, 1)->nullable()->after('adresse');
        $table->string('place_id')->nullable()->after('rating');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lieux', function (Blueprint $table) {
            $table->dropColumn(['image_url', 'site_web', 'phone', 'adresse']);
        });
    }
};
