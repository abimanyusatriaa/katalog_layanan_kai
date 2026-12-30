<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('service_histories', function (Blueprint $table) {
            // Hapus foreign key lama agar service_id bisa diubah menjadi nullable
            $table->dropForeign(['service_id']);
        });

        Schema::table('service_histories', function (Blueprint $table) {
            $table->foreignId('service_id')->nullable()->change();
            $table->string('service_name', 150)->nullable()->after('service_id');
            $table->foreign('service_id')->references('id')->on('services')->nullOnDelete();
        });

        // Isi kolom service_name dari tabel services untuk data yang sudah ada
        DB::statement('
            UPDATE service_histories
            SET service_name = (
                SELECT name FROM services WHERE services.id = service_histories.service_id
            )
            WHERE service_name IS NULL AND service_id IS NOT NULL
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('service_histories', function (Blueprint $table) {
            $table->dropForeign(['service_id']);
            $table->dropColumn('service_name');
        });

        Schema::table('service_histories', function (Blueprint $table) {
            $table->foreignId('service_id')->nullable(false)->change();
            $table->foreign('service_id')->references('id')->on('services')->cascadeOnDelete();
        });
    }
};
