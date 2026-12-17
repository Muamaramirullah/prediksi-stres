
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pertanyaan_kuis', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kuis_id')
                ->constrained('kuis')
                ->cascadeOnDelete();

            $table->text('pertanyaan');
            $table->unsignedInteger('urutan')->default(1);

            $table->timestamps();

            $table->index(['kuis_id', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pertanyaan_kuis');
    }
};
