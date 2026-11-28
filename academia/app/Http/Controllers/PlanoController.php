<?php

namespace App\Http\Controllers;

use App\Services\AcademyJsonRepository;
use Illuminate\View\View;

class PlanoController extends Controller
{
    public function index(AcademyJsonRepository $repository): View
    {
        $planos = $repository->where('planos', fn (array $plano): bool => $plano['ativo']);

        return view('planos.index', compact('planos'));
    }

    public function show(AcademyJsonRepository $repository, int $plano): View
    {
        $plano = $repository->find('planos', $plano);
        abort_unless($plano && $plano['ativo'], 404);

        return view('planos.show', compact('plano'));
    }
}
