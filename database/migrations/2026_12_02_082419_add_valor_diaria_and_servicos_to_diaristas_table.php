<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('diaristas', 'valor_diaria')) {
            Schema::table('diaristas', function (Blueprint $table) {
                $table->decimal('valor_diaria', 8, 2)->default(100.00)->after('foto');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('diaristas', 'valor_diaria')) {
            Schema::table('diaristas', function (Blueprint $table) {
                $table->dropColumn('valor_diaria');
            });
        }
    }
};