<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tempahans', function (Blueprint $table) {
            $table->string('status')->default('Dalam Proses')->after('fee_proses');
        });
    }

    public function down(): void
    {
        Schema::table('tempahans', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
