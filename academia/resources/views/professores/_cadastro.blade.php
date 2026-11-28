<section class="student-registration" id="cadastro-professores" aria-labelledby="teacher-registration-title">
    @if (session('success'))
        <div class="student-registration__success" role="status" aria-live="polite">
            <span class="student-registration__success-icon" aria-hidden="true">✓</span>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    <div class="student-registration__intro">
        <p class="student-registration__eyebrow">Equipe VORTEX</p>
        <h1 id="teacher-registration-title">Cadastro de professores.</h1>
        <p class="student-registration__description">
            Registre os profissionais da academia e mantenha os dados organizados no banco.
        </p>
        <div class="student-registration__note">
            <span class="student-registration__note-icon" aria-hidden="true">✓</span>
            <p>O novo registro aparecerá na tabela assim que o formulário for enviado.</p>
        </div>
        <div class="registration-switcher" aria-label="Alternar tipo de cadastro">
            <a href="{{ route('alunos.index') }}">Cadastro de alunos</a>
            <a class="is-active" href="{{ route('professores.index') }}#cadastro-professores">Cadastro de professores</a>
        </div>
    </div>

    <div class="student-registration__card">
        <div class="student-registration__card-heading">
            <p class="section-kicker">Novo cadastro</p>
            <h2>Dados do professor</h2>
            <p>Todos os campos são obrigatórios.</p>
        </div>

        <form class="student-registration__form" action="{{ route('professores.cadastro.store') }}" method="POST" aria-label="Cadastro de professor">
            @csrf
            @foreach ([
                ['nome', 'Nome', 'text', 'Nome completo', 'name'],
                ['email', 'E-mail', 'email', 'professor@exemplo.com', 'email'],
                ['telefone', 'Telefone', 'tel', '(11) 99999-9999', 'tel'],
                ['especialidade', 'Especialidade', 'text', 'Ex.: Musculação', 'organization-title'],
            ] as [$name, $label, $type, $placeholder, $autocomplete])
                <div class="student-registration__field">
                    <label for="professor-{{ $name }}">{{ $label }}</label>
                    <input
                        id="professor-{{ $name }}"
                        name="{{ $name }}"
                        type="{{ $type }}"
                        autocomplete="{{ $autocomplete }}"
                        placeholder="{{ $placeholder }}"
                        value="{{ old($name) }}"
                        @error($name) aria-invalid="true" aria-describedby="professor-{{ $name }}-error" @enderror
                        required
                    >
                    @error($name)
                        <p class="student-registration__error" id="professor-{{ $name }}-error">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach

            <button class="student-registration__submit" type="submit">Cadastrar professor</button>
            <p class="student-registration__privacy">Os dados serão armazenados na tabela professores.</p>
        </form>
    </div>
</section>

<section class="registration-records" aria-labelledby="teachers-table-title">
    <div class="registration-records__heading">
        <div>
            <p class="section-kicker">Banco de dados</p>
            <h2 id="teachers-table-title">Professores cadastrados</h2>
        </div>
        <strong>{{ $professoresCadastrados->count() }} {{ $professoresCadastrados->count() === 1 ? 'registro' : 'registros' }}</strong>
    </div>

    <div class="registration-table" role="region" aria-label="Tabela de professores cadastrados" tabindex="0">
        <table>
            <thead>
                <tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Telefone</th><th>Especialidade</th></tr>
            </thead>
            <tbody>
                @forelse ($professoresCadastrados as $professor)
                    <tr>
                        <td>{{ $professor->id }}</td>
                        <td>{{ $professor->nome }}</td>
                        <td>{{ $professor->email }}</td>
                        <td>{{ $professor->telefone }}</td>
                        <td>{{ $professor->especialidade }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="registration-table__empty">Nenhum professor cadastrado ainda.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
