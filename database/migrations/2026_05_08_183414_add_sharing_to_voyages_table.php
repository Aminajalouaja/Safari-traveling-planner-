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
        Schema::table('voyages', function (Blueprint $table) {
            $table->boolean('is_shared')->default(false)->after('type_voyage');
            $table->timestamp('shared_at')->nullable()->after('is_shared');
            $table->text('share_note')->nullable()->after('shared_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('voyages', function (Blueprint $table) {
            $table->dropColumn(['is_shared', 'shared_at', 'share_note']);
        });
    }
};
