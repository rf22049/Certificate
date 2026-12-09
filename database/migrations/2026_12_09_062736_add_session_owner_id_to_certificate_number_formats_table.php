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
        Schema::table('certificate_number_formats', function (Blueprint $table) {
            $table->string('session_owner_id', 36)->nullable()->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('certificate_number_formats', function (Blueprint $table) {
            $table->dropIndex(['session_owner_id']);
            $table->dropColumn('session_owner_id');
        });
    }
};
