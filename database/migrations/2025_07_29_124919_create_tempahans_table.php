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
        Schema::create('tempahans', function (Blueprint $table) {
            $table->id();
            $table->string('plot_no')->nullable();
            $table->string('nama_penempah');
            $table->string('ic');
            $table->string('telefon');
            $table->date('tarikh_tempahan');
            $table->string('nama_jenazah')->nullable();
            $table->enum('kategori', ['Bayi', 'Kanak-kanak', 'Dewasa']);
            $table->enum('jantina', ['Lelaki', 'Perempuan']);
            $table->foreignId('kubur_id')->nullable()->constrained('kuburs')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tempahans');
    }
};
