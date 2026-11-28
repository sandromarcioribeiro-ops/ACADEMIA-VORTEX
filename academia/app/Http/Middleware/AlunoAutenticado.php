<?php

namespace App\Http\Middleware;

use App\Models\Aluno;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AlunoAutenticado
{
    public function handle(Request $request, Closure $next): Response|RedirectResponse
    {
        $alunoId = $request->session()->get('aluno_id');

        if (! $alunoId || ! Aluno::query()->whereKey($alunoId)->exists()) {
            $request->session()->forget('aluno_id');

            return to_route('alunos.login')->with('error', 'Entre com seu e-mail e senha para acessar esta página.');
        }

        return $next($request);
    }
}
