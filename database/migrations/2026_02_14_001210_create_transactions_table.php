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
        Schema::create('transactions', function (Blueprint $table) {
            // En Schema::create, el orden del código define el orden en la DB
            $table->uuid('id')->primary();

            // Relación con el usuario (Aislamiento de datos)
            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            $table->string('campaign_name');
            $table->date('date');

            // Precisión financiera Senior (15,2)
            $table->decimal('spend', 15, 2);
            $table->decimal('revenue', 15, 2)->nullable();

            $table->integer('clicks');
            $table->integer('impressions');
            $table->integer('conversions')->nullable();

            // Métricas calculadas
            $table->decimal('roas', 15, 2)->default(0);
            $table->decimal('cpa', 15, 2)->default(0);
            $table->decimal('ctr', 10, 4)->default(0);

            $table->string('currency', 3)->default('USD');

            $table->timestamps();

            // Índice para optimizar búsquedas del Dashboard
            $table->index(['user_id', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
