<?php

namespace App\Http\Controllers;

use App\Services\AcademyJsonRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AulaController extends Controller
{
    public function index(AcademyJsonRepository $repository): View
    {
        $aulas = array_map(
            fn (array $aula): array => $this->withAvailability($aula, $repository),
            $repository->all('aulas'),
        );

        usort($aulas, fn (array $left, array $right): int => strcmp("{$left['data']} {$left['horario']}", "{$right['data']} {$right['horario']}"));

        return view('aulas.index', compact('aulas'));
    }

    public function store(Request $request, AcademyJsonRepository $repository): RedirectResponse
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:120'],
            'aula_id' => ['required', 'integer'],
        ]);

        $aula = $repository->find('aulas', (int) $validated['aula_id']);
        $aula = $aula ? $this->withAvailability($aula, $repository) : null;

        if (! $aula || ! $aula['disponivel']) {
            throw ValidationException::withMessages([
                'aula_id' => 'Esta aula não está disponível para agendamento.',
            ]);
        }

        $duplicate = $repository->where('agendamentos', fn (array $agendamento): bool => (int) $agendamento['aula_id'] === (int) $aula['id']
            && mb_strtolower($agendamento['email']) === mb_strtolower($validated['email'])
            && $agendamento['status'] === 'confirmado',
        );

        if ($duplicate !== []) {
            throw ValidationException::withMessages([
                'aula_id' => 'Você já possui uma reserva confirmada para esta aula.',
            ]);
        }

        $repository->create('agendamentos', [
            'aula_id' => (int) $aula['id'],
            'nome' => $validated['nome'],
            'email' => mb_strtolower($validated['email']),
            'status' => 'confirmado',
        ]);

        return to_route('aulas.index')
            ->withFragment('agendar')
            ->with('booking_success', "Reserva confirmada para {$aula['modalidade_nome']} às {$aula['horario']}.");
    }

    private function withAvailability(array $aula, AcademyJsonRepository $repository): array
    {
        $professor = $repository->find('professores', (int) $aula['professor_id']);
        $modalidade = $repository->find('modalidades', (int) $aula['modalidade_id']);
        $reservas = $repository->where('agendamentos', fn (array $agendamento): bool => (int) $agendamento['aula_id'] === (int) $aula['id']
            && $agendamento['status'] === 'confirmado',
        );
        $ocupadas = count($reservas);
        $jaRealizada = "{$aula['data']} {$aula['horario']}" < now()->format('Y-m-d H:i');

        return array_merge($aula, [
            'professor_nome' => $professor['nome'] ?? 'Professor indisponível',
            'modalidade_nome' => $modalidade['nome'] ?? 'Modalidade indisponível',
            'ocupadas' => $ocupadas,
            'vagas_disponiveis' => max(0, (int) $aula['vagas_total'] - $ocupadas),
            'disponivel' => $aula['status'] === 'ativa'
                && ! $jaRealizada
                && $ocupadas < (int) $aula['vagas_total'],
        ]);
    }
}
