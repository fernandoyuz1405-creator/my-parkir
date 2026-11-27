<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_transaksi', function (Blueprint $table) {
            $table->dropForeign('tb_transaksi_id_kendaraan_foreign');
            $table->dropForeign('tb_transaksi_id_tarif_foreign');
            $table->dropForeign('tb_transaksi_id_user_foreign');
            $table->dropForeign('tb_transaksi_id_area_foreign');

            $table->foreign('id_kendaraan')
                ->references('id_kendaraan')
                ->on('tb_kendaraan')
                ->cascadeOnDelete();

            $table->foreign('id_tarif')
                ->references('id_tarif')
                ->on('tb_tarif')
                ->cascadeOnDelete();

            $table->foreign('id_user')
                ->references('id_user')
                ->on('tb_user')
                ->cascadeOnDelete();

            $table->foreign('id_area')
                ->references('id_area')
                ->on('tb_area_parkir')
                ->cascadeOnDelete();
        });

        Schema::table('tb_log_aktivitas', function (Blueprint $table) {
            $table->dropForeign('tb_log_aktivitas_id_user_foreign');

            $table->foreign('id_user')
                ->references('id_user')
                ->on('tb_user')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        // Pengembalian aturan foreign key dilakukan melalui migration rollback.
    }
};