<?php

namespace App\Http\Controllers;

use App\Models\Professor;
use App\Services\AcademyJsonRepository;
use Illuminate\View\View;

class ProfessorController extends Controller
{
    public function index(): View
    {
        $professoresCadastrados = Professor::query()->latest('id')->get();

        return view('professores.index', compact('professoresCadastrados'));
    }

    public function show(AcademyJsonRepository $repository, int $professor): View
    {
        $professor = $repository->find('professores', $professor);
        abort_unless($professor && $professor['ativo'], 404);

        $aulas = array_values(array_filter(
            $repository->all('aulas'),
            fn (array $aula): bool => (int) $aula['professor_id'] === (int) $professor['id'],
        ));

        return view('professores.show', compact('professor', 'aulas'));
    }
}
