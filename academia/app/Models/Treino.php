<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['aluno_id', 'exercicio', 'dia_semana', 'series', 'repeticoes', 'observacoes', 'ativo'])]
class Treino extends Model
{
    protected function casts(): array
    {
        return [
            'ativo' => 'boolean',
        ];
    }

    public function aluno(): BelongsTo
    {
        return $this->belongsTo(Aluno::class);
    }
}
