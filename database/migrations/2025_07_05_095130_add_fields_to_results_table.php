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
    Schema::table('results', function (Blueprint $table) {
        $table->integer('grammar')->after('score')->nullable();
        $table->integer('reading')->after('grammar')->nullable();
        $table->integer('listening')->after('reading')->nullable();
        $table->integer('writing')->after('listening')->nullable();
    });
}

    public function down(): void
{
    Schema::table('results', function (Blueprint $table) {
        $table->dropColumn(['grammar', 'reading', 'listening', 'writing']);
    });
}

};
