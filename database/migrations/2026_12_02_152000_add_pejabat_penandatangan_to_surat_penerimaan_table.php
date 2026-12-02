<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surat_penerimaan', function (Blueprint $table) {
            $table->string('pejabat_penandatangan')->nullable()->after('tanggal_terbit');
        });
    }

    public function down(): void
    {
        Schema::table('surat_penerimaan', function (Blueprint $table) {
            $table->dropColumn('pejabat_penandatangan');
        });
    }
};
