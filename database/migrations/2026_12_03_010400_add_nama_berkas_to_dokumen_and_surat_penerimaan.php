<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dokumen', function (Blueprint $table) {
            $table->string('nama_berkas')->nullable()->after('file_path');
        });

        Schema::table('surat_penerimaan', function (Blueprint $table) {
            $table->string('nama_berkas')->nullable()->after('file_path');
        });
    }

    public function down(): void
    {
        Schema::table('surat_penerimaan', function (Blueprint $table) {
            $table->dropColumn('nama_berkas');
        });

        Schema::table('dokumen', function (Blueprint $table) {
            $table->dropColumn('nama_berkas');
        });
    }
};
