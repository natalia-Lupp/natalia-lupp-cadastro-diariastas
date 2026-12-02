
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
        Schema::table('diaristas', function (Blueprint $table) {

            // Valor cobrado pela diária
            $table->decimal('valor_diaria', 5, 2)->nullable();

            // Lista de serviços prestados
            $table->json('servicos')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('diaristas', function (Blueprint $table) {

            $table->dropColumn([
                'valor_diaria',
                'servicos'
            ]);

        });
    }
};
