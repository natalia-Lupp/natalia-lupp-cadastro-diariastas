<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('diaristas', function (Blueprint $table) {
            if (Schema::hasColumn('diaristas', 'servicos')) {
                $table->dropColumn('servicos');
            }
        });
    }

    public function down(): void
    {
        Schema::table('diaristas', function (Blueprint $table) {
            $table->json('servicos')->nullable();
        });
    }
};