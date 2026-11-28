<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('treinos', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('aluno_id')->constrained('alunos')->cascadeOnDelete();
            $table->string('exercicio', 120);
            $table->string('dia_semana', 30);
            $table->unsignedTinyInteger('series');
            $table->string('repeticoes', 40);
            $table->text('observacoes')->nullable();
            $table->boolean('ativo')->default(true);
            $table->timestamps();

            $table->index(['aluno_id', 'ativo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('treinos');
    }
};
