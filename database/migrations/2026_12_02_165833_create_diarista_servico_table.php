<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('diarista_servico', function (Blueprint $table) {
            $table->id();
            $table->foreignId('diarista_id')->constrained('diaristas')->cascadeOnDelete();
            $table->foreignId('servico_id')->constrained('servicos')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['diarista_id', 'servico_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diarista_servico');
    }
};
