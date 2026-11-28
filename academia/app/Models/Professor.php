<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nome', 'email', 'telefone', 'especialidade'])]
class Professor extends Model
{
    protected $table = 'professores';

    public $timestamps = false;
}
