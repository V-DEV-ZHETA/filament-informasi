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
        Schema::table('nilais', function (Blueprint $table) {
            $table->dropColumn('jenis_nilai');
            $table->integer('nilai_harian')->nullable()->after('nilai');
            $table->integer('nilai_uts')->nullable()->after('nilai_harian');
            $table->integer('nilai_uas')->nullable()->after('nilai_uts');
            $table->integer('nilai_akhir')->nullable()->after('nilai_uas');
            $table->string('grade', 1)->nullable()->after('nilai_akhir');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('nilais', function (Blueprint $table) {
            $table->dropColumn(['nilai_harian', 'nilai_uts', 'nilai_uas', 'nilai_akhir', 'grade']);
            $table->enum('jenis_nilai', ['harian', 'semester_ganjil', 'semester_genap'])->default('harian')->after('nilai');
        });
    }
};
