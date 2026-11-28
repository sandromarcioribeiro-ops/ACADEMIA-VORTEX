<?php

namespace App\Http\Controllers;

use App\Models\Professor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CadastroProfessorController extends Controller
{
    public function index(): View
    {
        $professoresCadastrados = Professor::query()->latest('id')->get();

        return view('professores.cadastro', compact('professoresCadastrados'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'telefone' => ['required', 'string', 'max:20'],
            'especialidade' => ['required', 'string', 'max:100'],
        ]);

        Professor::create($validated);

        return redirect()->to(route('professores.index').'#cadastro-professores')
            ->with('success', 'Professor cadastrado com sucesso no banco de dados.');
    }
}
