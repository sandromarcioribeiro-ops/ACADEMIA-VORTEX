<?php

namespace App\Http\Controllers;

use App\Services\AcademyJsonRepository;
use Illuminate\View\View;

class ModalidadeController extends Controller
{
    public function index(AcademyJsonRepository $repository): View
    {
        $modalidades = $repository->where('modalidades', fn (array $modalidade): bool => $modalidade['ativo']);

        return view('modalidades.index', compact('modalidades'));
    }

    public function show(AcademyJsonRepository $repository, int $modalidade): View
    {
        $modalidade = $repository->find('modalidades', $modalidade);
        abort_unless($modalidade && $modalidade['ativo'], 404);

        $aulas = array_values(array_filter(
            $repository->all('aulas'),
            fn (array $aula): bool => (int) $aula['modalidade_id'] === (int) $modalidade['id'],
        ));

        return view('modalidades.show', compact('modalidade', 'aulas'));
    }
}
