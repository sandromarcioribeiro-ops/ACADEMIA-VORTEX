<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('professores', function (Blueprint $table): void {
            $table->id();
            $table->string('nome', 100);
            $table->string('email');
            $table->string('telefone', 20);
            $table->string('especialidade', 100);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('professores');
    }
};
