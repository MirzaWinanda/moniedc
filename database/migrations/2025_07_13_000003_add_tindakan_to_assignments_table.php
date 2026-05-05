<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assignments', function (Blueprint $table) {
            $table->boolean('konfirmasi')->default(false)->after('status');
            $table->text('deskripsi_tindakan')->nullable()->after('konfirmasi');
            $table->string('status_mesin')->nullable()->after('deskripsi_tindakan');
            $table->text('komentar')->nullable()->after('status_mesin');
            $table->string('dokumentasi')->nullable()->after('komentar');
        });
    }
    public function down(): void
    {
        Schema::table('assignments', function (Blueprint $table) {
            $table->dropColumn(['konfirmasi','deskripsi_tindakan','status_mesin','komentar','dokumentasi']);
        });
    }
}; 