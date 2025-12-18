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
    Schema::table('tempahans', function (Blueprint $table) {
        $table->string('bukti_pembayaran')->nullable()->after('status');
        $table->boolean('is_paid')->default(false)->after('bukti_pembayaran');
    });
}

public function down(): void
{
    Schema::table('tempahans', function (Blueprint $table) {
        $table->dropColumn(['bukti_pembayaran', 'is_paid']);
    });
}

};
