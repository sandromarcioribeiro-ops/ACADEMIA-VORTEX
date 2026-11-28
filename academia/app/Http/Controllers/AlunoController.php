<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AlunoController extends Controller
{
    public function index(): View
    {
        $alunos = Aluno::query()->latest('id')->get();

        return view('alunos', compact('alunos'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:alunos,email'],
            'telefone' => ['required', 'string', 'max:20'],
            'senha' => ['required', 'string', 'min:6', 'max:72'],
        ]);

        Aluno::create($validated);

        return to_route('alunos.index')
            ->with('success', 'Aluno cadastrado com sucesso no banco de dados.');
    }

    public function loginForm(): View
    {
        return view('alunos.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'senha' => ['required', 'string'],
        ]);

        $aluno = Aluno::query()->where('email', $validated['email'])->first();

        if (! $aluno || ! $aluno->senha || ! Hash::check($validated['senha'], $aluno->senha)) {
            return back()
                ->withErrors(['email' => 'E-mail ou senha inválidos.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();
        $request->session()->put('aluno_id', $aluno->id);

        return redirect()->intended(route('alunos.area'));
    }

    public function minhaArea(Request $request): View
    {
        $aluno = Aluno::query()
            ->with(['treinos' => fn ($query) => $query
                ->where('ativo', true)
                ->orderBy('dia_semana')
                ->orderBy('id')])
            ->findOrFail($request->session()->get('aluno_id'));

        return view('alunos.area', compact('aluno'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('alunos.login')->with('success', 'Acesso encerrado com segurança.');
    }
}
