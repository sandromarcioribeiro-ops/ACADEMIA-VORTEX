<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alunos', function (Blueprint $table): void {
            $table->string('senha')->nullable()->after('telefone');
        });
    }

    public function down(): void
    {
        Schema::table('alunos', function (Blueprint $table): void {
            $table->dropColumn('senha');
        });
    }
};
