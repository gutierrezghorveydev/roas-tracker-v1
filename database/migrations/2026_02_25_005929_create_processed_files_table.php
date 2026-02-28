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
    Schema::create('processed_files', function (Blueprint $table) {
        // 🛡️ Definir ID como UUID primario
        $table->uuid('id')->primary();
        
        $table->string('hash'); // Para la idempotencia
        $table->unique(['hash', 'user_id']);
        
        $table->string('file_name');
        $table->integer('rows_processed');
        
        // Relación con el usuario
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        
        $table->timestamps();
        $table->index(['user_id']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('processed_files');
    }
};
