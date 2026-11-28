@extends('layouts.academy', ['title' => 'Aulas | VORTEX'])

@section('content')
    <section class="academy-hero">
        <p class="section-kicker">Agenda VORTEX</p>
        <h1>Escolha uma aula. Reserve sua vaga. Venha evoluir.</h1>
        <p>Aulas com professor, modalidade, horário e vagas atualizadas em tempo real no arquivo JSON.</p>
    </section>

    <section class="academy-section schedule-page" id="agendar">
        @if (session('booking_success'))
            <div class="alert success-alert" role="status">{{ session('booking_success') }}</div>
        @endif
        <div class="class-table" role="region" aria-label="Aulas disponíveis" tabindex="0">
            <div class="class-row class-heading" aria-hidden="true">
                <span>Professor</span><span>Modalidade</span><span>Data</span><span>Horário</span><span>Vagas</span><span>Status</span>
            </div>
            @foreach ($aulas as $aula)
                <div class="class-row {{ $aula['disponivel'] ? '' : 'unavailable' }}">
                    <span>{{ $aula['professor_nome'] }}</span>
                    <span>{{ $aula['modalidade_nome'] }}</span>
                    <span>{{ \Illuminate\Support\Carbon::parse($aula['data'])->format('d/m/Y') }}</span>
                    <span>{{ $aula['horario'] }}</span>
                    <span>{{ $aula['ocupadas'] }}/{{ $aula['vagas_total'] }}</span>
                    <span class="status-pill status-{{ $aula['status'] }}">{{ $aula['disponivel'] ? 'Disponível' : ucfirst($aula['status']) }}</span>
                </div>
            @endforeach
        </div>

        <div class="booking-card">
            <div>
                <p class="section-kicker">Agendar aula</p>
                <h2>Sua primeira experiência VORTEX começa aqui.</h2>
                <p>Reservas duplicadas, vagas esgotadas, aulas canceladas e aulas já realizadas são bloqueadas automaticamente.</p>
            </div>
            <form method="POST" action="{{ route('aulas.store') }}" class="booking-grid">
                @csrf
                <label>Nome completo<input name="nome" value="{{ old('nome') }}" maxlength="120" required></label>
                <label>E-mail<input name="email" type="email" value="{{ old('email') }}" maxlength="120" required></label>
                <label class="wide-field">Selecione a aula
                    <select name="aula_id" required>
                        <option value="">Escolha uma aula disponível</option>
                        @foreach ($aulas as $aula)
                            @if ($aula['disponivel'])
                                <option value="{{ $aula['id'] }}" @selected((string) old('aula_id') === (string) $aula['id'])>{{ $aula['modalidade_nome'] }} com {{ $aula['professor_nome'] }} - {{ \Illuminate\Support\Carbon::parse($aula['data'])->format('d/m') }} às {{ $aula['horario'] }} ({{ $aula['vagas_disponiveis'] }} vagas)</option>
                            @endif
                        @endforeach
                    </select>
                </label>
                @error('aula_id')<p class="field-error wide-field">{{ $message }}</p>@enderror
                @error('nome')<p class="field-error">{{ $message }}</p>@enderror
                @error('email')<p class="field-error">{{ $message }}</p>@enderror
                <button class="button primary wide-field" type="submit">Confirmar reserva</button>
            </form>
        </div>
    </section>
@endsection
