<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('diaristas', 'servicos')) {
            Schema::table('diaristas', function (Blueprint $table) {
                $table->dropColumn('servicos');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('diaristas', 'servicos')) {
            Schema::table('diaristas', function (Blueprint $table) {
                $table->string('servicos')->nullable();
            });
        }
    }
};