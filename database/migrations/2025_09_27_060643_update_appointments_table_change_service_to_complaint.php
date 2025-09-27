<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Hapus kolom service_id kalau ada
        if (Schema::hasColumn('appointments', 'service_id')) {
            Schema::table('appointments', function (Blueprint $table) {
                $table->dropConstrainedForeignId('service_id'); 
            });
        }

        // Tambahkan kolom complaint kalau belum ada
        if (!Schema::hasColumn('appointments', 'complaint')) {
            Schema::table('appointments', function (Blueprint $table) {
                $table->text('complaint')->after('doctor_id');
            });
        }
    }

    public function down(): void
    {
        // Hapus complaint kalau ada
        if (Schema::hasColumn('appointments', 'complaint')) {
            Schema::table('appointments', function (Blueprint $table) {
                $table->dropColumn('complaint');
            });
        }

        // Tambahkan lagi service_id kalau belum ada
        if (!Schema::hasColumn('appointments', 'service_id')) {
            Schema::table('appointments', function (Blueprint $table) {
                $table->foreignId('service_id')->constrained('services')->onDelete('cascade');
            });
        }
    }
};
