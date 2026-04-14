<?php
// database/migrations/2024_01_01_000001_add_provinsi_to_users_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('provinsi')->nullable()->after('no_hp');
            $table->string('kota')->nullable()->after('provinsi');
            $table->boolean('is_tersedia')->default(true)->after('role');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['provinsi', 'kota', 'is_tersedia']);
        });
    }
};