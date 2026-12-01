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
        Schema::table('lapangans', function (Blueprint $table) {
            $table->unsignedTinyInteger('diskon_persen')->default(0)->after('harga_per_jam');
            $table->timestamp('diskon_berakhir_at')->nullable()->after('diskon_persen');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lapangans', function (Blueprint $table) {
            $table->dropColumn(['diskon_persen', 'diskon_berakhir_at']);
        });
    }
};
