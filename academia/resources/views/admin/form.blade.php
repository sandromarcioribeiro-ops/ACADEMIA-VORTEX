@extends('layouts.academy', ['title' => isset($record) ? 'Editar '.$config['label'] : 'Novo '.$config['label']])

@section('content')
    <section class="academy-section admin-section">
        <a class="back-link" href="{{ route('admin.resources.index', $recurso) }}">Voltar para {{ strtolower($config['label']) }}</a>
        <p class="section-kicker">Gestão JSON</p>
        <h1>{{ isset($record) ? 'Editar' : 'Novo' }} {{ rtrim($config['label'], 's') }}</h1>
        <form class="admin-form" method="POST" action="{{ isset($record) ? route('admin.resources.update', [$recurso, $record['id']]) : route('admin.resources.store', $recurso) }}">
            @csrf @isset($record) @method('PUT') @endisset
            @foreach ($config['fields'] as $field)
                @if ($field === 'ativo' || $field === 'destaque')
                    <label class="check-field"><input type="checkbox" name="{{ $field }}" value="1" @checked(old($field, $record[$field] ?? false))><span>{{ ucfirst($field) }}</span></label>
                @elseif ($field === 'especialidades' || $field === 'beneficios' || $field === 'biografia' || $field === 'detalhes')
                    <label>{{ ucfirst(str_replace('_', ' ', $field)) }}<textarea name="{{ $field }}" rows="{{ in_array($field, ['biografia', 'detalhes']) ? 5 : 4 }}" required>{{ old($field, isset($record[$field]) ? (is_array($record[$field]) ? implode($field === 'especialidades' ? ', ' : PHP_EOL, $record[$field]) : $record[$field]) : '') }}</textarea></label>
                @elseif ($field === 'professor_id' || $field === 'modalidade_id')
                    <label>{{ $field === 'professor_id' ? 'Professor' : 'Modalidade' }}<select name="{{ $field }}" required><option value="">Selecione</option>@foreach ($options[$field === 'professor_id' ? 'professores' : 'modalidades'] as $option)<option value="{{ $option['id'] }}" @selected((string) old($field, $record[$field] ?? '') === (string) $option['id'])>{{ $option['nome'] }}</option>@endforeach</select></label>
                @elseif ($field === 'status')
                    <label>Status<select name="status" required>@foreach (['ativa', 'cancelada', 'concluida'] as $status)<option value="{{ $status }}" @selected(old('status', $record['status'] ?? 'ativa') === $status)>{{ ucfirst($status) }}</option>@endforeach</select></label>
                @else
                    <label>{{ ucfirst(str_replace('_', ' ', $field)) }}<input type="{{ in_array($field, ['preco', 'vagas_total']) ? 'number' : (in_array($field, ['data', 'horario']) ? $field : 'text') }}" name="{{ $field }}" value="{{ old($field, $record[$field] ?? '') }}" @if($field === 'preco') step="0.01" min="0" @endif @if($field === 'vagas_total') min="1" max="100" @endif required></label>
                @endif
                @error($field)<p class="field-error">{{ $message }}</p>@enderror
            @endforeach
            <button class="button primary" type="submit">Salvar registro</button>
        </form>
    </section>
@endsection
