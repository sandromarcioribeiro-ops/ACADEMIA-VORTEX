<?php

namespace App\Http\Controllers;

use App\Services\AcademyJsonRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminController extends Controller
{
    private const RESOURCES = ['professores', 'planos', 'modalidades', 'aulas'];

    public function dashboard(AcademyJsonRepository $repository): View
    {
        $summary = [
            'Professores ativos' => count($repository->where('professores', fn (array $item): bool => $item['ativo'])),
            'Planos ativos' => count($repository->where('planos', fn (array $item): bool => $item['ativo'])),
            'Modalidades ativas' => count($repository->where('modalidades', fn (array $item): bool => $item['ativo'])),
            'Reservas confirmadas' => count($repository->where('agendamentos', fn (array $item): bool => $item['status'] === 'confirmado')),
        ];

        return view('admin.dashboard', compact('summary'));
    }

    public function index(string $recurso, AcademyJsonRepository $repository): View
    {
        $config = $this->config($recurso);
        $records = $repository->all($recurso);

        return view('admin.index', compact('recurso', 'config', 'records'));
    }

    public function create(string $recurso, AcademyJsonRepository $repository): View
    {
        $config = $this->config($recurso);
        $options = $this->options($repository);

        return view('admin.form', compact('recurso', 'config', 'options'));
    }

    public function store(string $recurso, Request $request, AcademyJsonRepository $repository): RedirectResponse
    {
        $attributes = $this->validatedPayload($recurso, $request, $repository);
        $repository->create($recurso, $attributes);

        return to_route('admin.resources.index', $recurso)->with('admin_success', 'Registro criado com sucesso.');
    }

    public function edit(string $recurso, int $id, AcademyJsonRepository $repository): View
    {
        $config = $this->config($recurso);
        $record = $repository->find($recurso, $id);
        abort_unless($record, 404);
        $options = $this->options($repository);

        return view('admin.form', compact('recurso', 'config', 'record', 'options'));
    }

    public function update(string $recurso, int $id, Request $request, AcademyJsonRepository $repository): RedirectResponse
    {
        abort_unless($repository->find($recurso, $id), 404);
        $repository->update($recurso, $id, $this->validatedPayload($recurso, $request, $repository, $id));

        return to_route('admin.resources.index', $recurso)->with('admin_success', 'Registro atualizado com sucesso.');
    }

    public function destroy(string $recurso, int $id, AcademyJsonRepository $repository): RedirectResponse
    {
        $this->config($recurso);
        $foreignKey = match ($recurso) {
            'professores' => 'professor_id',
            'modalidades' => 'modalidade_id',
            default => null,
        };

        $references = $recurso === 'aulas'
            ? $repository->where('agendamentos', fn (array $item): bool => (int) $item['aula_id'] === $id && $item['status'] === 'confirmado')
            : ($foreignKey ? $repository->where('aulas', fn (array $item): bool => (int) $item[$foreignKey] === $id) : []);

        if ($references !== []) {
            return back()->with('admin_error', 'Este registro possui vínculos e não pode ser excluído.');
        }

        $repository->delete($recurso, $id);

        return to_route('admin.resources.index', $recurso)->with('admin_success', 'Registro excluído com sucesso.');
    }

    private function config(string $recurso): array
    {
        abort_unless(in_array($recurso, self::RESOURCES, true), 404);

        return match ($recurso) {
            'professores' => ['label' => 'Professores', 'fields' => ['nome', 'especialidades', 'biografia', 'foto_posicao', 'ativo']],
            'planos' => ['label' => 'Planos', 'fields' => ['nome', 'descricao', 'preco', 'periodicidade', 'beneficios', 'destaque', 'ativo']],
            'modalidades' => ['label' => 'Modalidades', 'fields' => ['nome', 'descricao', 'detalhes', 'icone', 'ativo']],
            'aulas' => ['label' => 'Aulas', 'fields' => ['professor_id', 'modalidade_id', 'data', 'horario', 'vagas_total', 'status']],
        };
    }

    private function validatedPayload(string $recurso, Request $request, AcademyJsonRepository $repository, ?int $ignoreId = null): array
    {
        $this->config($recurso);
        $rules = match ($recurso) {
            'professores' => ['nome' => ['required', 'string', 'max:80'], 'especialidades' => ['required', 'string', 'max:250'], 'biografia' => ['required', 'string', 'max:900'], 'foto_posicao' => ['required', Rule::in(['0% 0%', '100% 0%', '0% 100%', '100% 100%'])]],
            'planos' => ['nome' => ['required', 'string', 'max:60'], 'descricao' => ['required', 'string', 'max:180'], 'preco' => ['required', 'numeric', 'min:0'], 'periodicidade' => ['required', 'string', 'max:30'], 'beneficios' => ['required', 'string', 'max:1000']],
            'modalidades' => ['nome' => ['required', 'string', 'max:60'], 'descricao' => ['required', 'string', 'max:220'], 'detalhes' => ['required', 'string', 'max:900'], 'icone' => ['required', 'string', 'max:3']],
            'aulas' => ['professor_id' => ['required', 'integer'], 'modalidade_id' => ['required', 'integer'], 'data' => ['required', 'date_format:Y-m-d'], 'horario' => ['required', 'date_format:H:i'], 'vagas_total' => ['required', 'integer', 'min:1', 'max:100'], 'status' => ['required', Rule::in(['ativa', 'cancelada', 'concluida'])]],
        };

        $validated = $request->validate($rules);
        $uniqueField = in_array($recurso, ['professores', 'planos', 'modalidades'], true) ? 'nome' : null;

        if ($uniqueField && $repository->where($recurso, fn (array $item): bool => mb_strtolower($item[$uniqueField]) === mb_strtolower($validated[$uniqueField]) && (int) $item['id'] !== $ignoreId) !== []) {
            throw ValidationException::withMessages([$uniqueField => 'Já existe um registro com este nome.']);
        }

        if ($recurso === 'professores') {
            $validated['especialidades'] = array_values(array_filter(array_map('trim', explode(',', $validated['especialidades']))));
        }
        if ($recurso === 'planos') {
            $validated['beneficios'] = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', $validated['beneficios']))));
            $validated['destaque'] = $request->boolean('destaque');
        }
        if ($recurso === 'aulas') {
            abort_unless($repository->find('professores', (int) $validated['professor_id']) && $repository->find('modalidades', (int) $validated['modalidade_id']), 422);
        }

        $validated['ativo'] = $request->boolean('ativo');

        return $validated;
    }

    private function options(AcademyJsonRepository $repository): array
    {
        return [
            'professores' => $repository->where('professores', fn (array $item): bool => $item['ativo']),
            'modalidades' => $repository->where('modalidades', fn (array $item): bool => $item['ativo']),
        ];
    }
}
