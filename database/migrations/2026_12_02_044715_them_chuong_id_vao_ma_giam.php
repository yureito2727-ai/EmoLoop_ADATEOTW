<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('ma_giam', function (Blueprint $table) {
        $table->unsignedBigInteger('chuong_id')->nullable()->after('nhan_vat_id');
        $table->foreign('chuong_id')->references('id')->on('chuong');
    });

    Schema::table('nguoi_dung_ma_giam', function (Blueprint $table) {
        $table->unique(['user_id', 'ma_giam_id'], 'uq_ndmg_user_ma');
    });
}

public function down(): void
{
    Schema::table('nguoi_dung_ma_giam', function (Blueprint $table) {
        $table->dropUnique('uq_ndmg_user_ma');
    });

    Schema::table('ma_giam', function (Blueprint $table) {
        $table->dropForeign(['chuong_id']);
        $table->dropColumn('chuong_id');
    });
}
};
