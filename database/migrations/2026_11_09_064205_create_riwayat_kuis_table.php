<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_kuis', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('jenis_kuis');
            $table->string('judul_kuis');

            $table->json('jawaban');

            $table->unsignedInteger('skor');
            $table->unsignedInteger('skor_maksimal');
            $table->unsignedTinyInteger('persentase');

            $table->timestamps();

            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_kuis');
    }
};