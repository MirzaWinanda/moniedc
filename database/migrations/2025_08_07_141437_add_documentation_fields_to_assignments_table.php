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
        Schema::table('assignments', function (Blueprint $table) {
            $table->text('foto_sebelum')->nullable();
            $table->text('foto_sesudah')->nullable();
            $table->text('catatan_teknisi')->nullable();
            $table->timestamp('waktu_selesai')->nullable();
            $table->string('admin_id')->nullable(); // Admin yang assign
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assignments', function (Blueprint $table) {
            $table->dropColumn(['foto_sebelum', 'foto_sesudah', 'catatan_teknisi', 'waktu_selesai', 'admin_id']);
        });
    }
};
