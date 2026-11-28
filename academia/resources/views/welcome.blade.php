<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Site oficial da VORTEX, academia com musculação, funcional, aulas coletivas, cardio e acompanhamento profissional.">
  <title>VORTEX | Academia</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header" id="topo">
    <nav class="nav" aria-label="Menu principal">
      <a class="brand" href="#inicio" aria-label="VORTEX inicio">
        <img src="LOGO ACADEMIA VORTEX.png" alt="Logo VORTEX">
      </a>

      <button class="menu-toggle" type="button" aria-label="Abrir menu" aria-expanded="false">
        <span></span>
        <span></span>
        <span></span>
      </button>

      <div class="nav-links" id="navLinks">
        <a href="#inicio">Início</a>
        <a href="{{ route('professores.index') }}">Professores</a>
        <a href="{{ route('modalidades.index') }}">Modalidades</a>
        <a href="{{ route('planos.index') }}">Planos</a>
        <a href="{{ route('aulas.index') }}">Aulas</a>
        <a href="{{ route('imc') }}">IMC</a>
        <a href="{{ route('admin.dashboard') }}">Gestão</a>
      </div>
    </nav>
  </header>

  <main>
    <section class="hero" id="inicio">
      <div class="hero-content">
        <p class="eyebrow">Academia VORTEX</p>
        <h1>Força, ritmo e evolução em um só lugar.</h1>
        <p class="hero-text">
          Estrutura moderna, treinos orientados e modalidades para quem quer evoluir com consistência.
        </p>
        <div class="hero-actions">
          <a class="button primary" href="#planos">Ver planos</a>
          <a class="button secondary" href="#contato">Agendar aula experimental</a>
        </div>
      </div>

      <div class="hero-panel" aria-label="Destaques da academia">
        <div class="logo-stage">
          <img src="LOGO ACADEMIA VORTEX.png" alt="VORTEX Fit">
        </div>
        <div class="metrics">
          <div>
            <strong>06</strong>
            <span>modalidades</span>
          </div>
          <div>
            <strong>05h-23h</strong>
            <span>segunda a sexta</span>
          </div>
          <div>
            <strong>360</strong>
            <span>acompanhamento</span>
          </div>
        </div>
      </div>
    </section>

    <section class="section split" id="sobre">
      <div>
        <p class="section-kicker">Sobre a academia</p>
        <h2>A VORTEX centraliza tudo que o aluno precisa para treinar melhor.</h2>
      </div>
      <div class="about-copy">
        <p>
          A VORTEX foi criada para oferecer uma experiência completa de treinamento: estrutura organizada, equipamentos modernos, horários claros e atendimento próximo para alunos iniciantes, intermediários e avançados.
        </p>
        <p>
          Nossa missão é ajudar cada aluno a evoluir com segurança, consistência e motivação, reunindo musculação, condicionamento, aulas em grupo e orientação profissional em um só lugar.
        </p>
      </div>
    </section>

    <section class="feature-band" aria-label="Diferenciais da VORTEX">
      <div class="feature">
        <span>01</span>
        <h3>Estrutura completa</h3>
        <p>Ambientes para treino de força, cardio, aulas coletivas e acompanhamento individual.</p>
      </div>
      <div class="feature">
        <span>02</span>
        <h3>Orientação profissional</h3>
        <p>Equipe preparada para montar rotinas, corrigir execuções e acompanhar a evolução.</p>
      </div>
      <div class="feature">
        <span>03</span>
        <h3>Experiência simples</h3>
        <p>Informações de planos, horários e contato em uma navegação direta e responsiva.</p>
      </div>
    </section>

    <section class="section" id="modalidades">
      <div class="section-heading">
        <p class="section-kicker">Modalidades</p>
        <h2>Escolha seu ritmo de treino.</h2>
      </div>

      <div class="modalities-grid">
        <article class="modality">
          <span class="icon">M</span>
          <h3>Musculação</h3>
          <p>Treinos para ganho de força, hipertrofia, resistência e recomposição corporal.</p>
        </article>
        <article class="modality">
          <span class="icon">F</span>
          <h3>Treinamento funcional</h3>
          <p>Movimentos dinâmicos para melhorar mobilidade, condicionamento e performance.</p>
        </article>
        <article class="modality">
          <span class="icon">P</span>
          <h3>Pilates</h3>
          <p>Aulas focadas em postura, controle corporal, flexibilidade e fortalecimento.</p>
        </article>
        <article class="modality">
          <span class="icon">A</span>
          <h3>Aulas coletivas</h3>
          <p>Treinos em grupo com energia alta, música e instrutores acompanhando a turma.</p>
        </article>
        <article class="modality">
          <span class="icon">C</span>
          <h3>Cardio</h3>
          <p>Esteiras, bikes e protocolos para melhorar resistência e saúde cardiovascular.</p>
        </article>
        <article class="modality">
          <span class="icon">T</span>
          <h3>Personal trainer</h3>
          <p>Acompanhamento individual para objetivos específicos e evolução mais direcionada.</p>
        </article>
      </div>
    </section>

    <section class="section plans-section" id="planos">
      <div class="section-heading">
        <p class="section-kicker">Planos</p>
        <h2>Planos claros para começar hoje.</h2>
      </div>

      <div class="plans-grid" role="list">
        <article class="plan" role="listitem">
          <p class="plan-name">Start</p>
          <h3>R$ 89<span>/mes</span></h3>
          <ul>
            <li>Musculação livre</li>
            <li>Acesso em horário comercial</li>
            <li>Avaliação inicial</li>
          </ul>
          <button class="button plan-button" type="button" data-plan="Start">Escolher plano</button>
        </article>

        <article class="plan featured" role="listitem">
          <p class="plan-name">Vortex Pro</p>
          <h3>R$ 129<span>/mes</span></h3>
          <ul>
            <li>Musculação e cardio liberados</li>
            <li>Aulas coletivas inclusas</li>
            <li>Treino atualizado mensalmente</li>
          </ul>
          <button class="button plan-button" type="button" data-plan="Vortex Pro">Escolher plano</button>
        </article>

        <article class="plan" role="listitem">
          <p class="plan-name">Performance</p>
          <h3>R$ 189<span>/mes</span></h3>
          <ul>
            <li>Todos os benefícios do Pro</li>
            <li>Personal trainer 1x por semana</li>
            <li>Acompanhamento de metas</li>
          </ul>
          <button class="button plan-button" type="button" data-plan="Performance">Escolher plano</button>
        </article>
      </div>
      <p class="plan-feedback" aria-live="polite"></p>
    </section>

    <section class="section schedule-section" id="horarios">
      <div class="section-heading">
          <p class="section-kicker">Horários</p>
        <h2>Funcionamento e aulas.</h2>
      </div>

      <div class="schedule-layout">
        <div class="hours">
          <div>
            <span>Segunda a sexta</span>
            <strong>05:00 as 23:00</strong>
          </div>
          <div>
            <span>Sábado</span>
            <strong>07:00 as 18:00</strong>
          </div>
          <div>
            <span>Domingo e feriados</span>
            <strong>08:00 as 12:00</strong>
          </div>
        </div>

        <div class="class-times">
          <div class="tabs" role="tablist" aria-label="Aulas por periodo">
            <button class="tab active" type="button" data-tab="manha" role="tab" aria-selected="true">Manhã</button>
            <button class="tab" type="button" data-tab="tarde" role="tab" aria-selected="false">Tarde</button>
            <button class="tab" type="button" data-tab="noite" role="tab" aria-selected="false">Noite</button>
          </div>
          <div class="tab-panel" id="schedulePanel" role="tabpanel">
            <p><strong>06:30</strong> Funcional express</p>
            <p><strong>08:00</strong> Pilates</p>
            <p><strong>10:00</strong> Cardio training</p>
          </div>
        </div>
      </div>
    </section>

    <section class="section contact-section" id="contato">
      <div class="contact-info">
        <p class="section-kicker">Aula experimental</p>
        <h2>Agende seu primeiro treino.</h2>
        <p>Escolha a modalidade, a data e o horário desejados. Enviaremos seus dados por e-mail para a equipe confirmar a disponibilidade.</p>
        <div class="contact-list">
          <a href="mailto:{{ config('services.booking.email') }}">E-mail: {{ config('services.booking.email') }}</a>
          <a href="https://wa.me/5547999149880" target="_blank" rel="noopener noreferrer">WhatsApp: (47) 99914-9880</a>
        </div>
      </div>

      <form class="contact-form booking-form" id="bookingForm" action="{{ route('agendamentos.store') }}" method="POST">
        @csrf
        @if (session('email_success'))
          <p class="booking-feedback booking-feedback-success" role="status">{{ session('email_success') }}</p>
        @endif
        @if (session('email_error'))
          <p class="booking-feedback booking-feedback-error" role="alert">{{ session('email_error') }}</p>
        @endif
        <label>
          Nome completo
          <input type="text" name="nome" autocomplete="name" placeholder="Digite seu nome" maxlength="120" value="{{ old('nome') }}" required>
          @error('nome')
            <span class="field-error">{{ $message }}</span>
          @enderror
        </label>
        <fieldset class="modality-field">
          <legend>Modalidade</legend>
          <div class="booking-options">
            <label class="booking-option">
              <input type="radio" name="modalidade" value="Musculação" @checked(old('modalidade') === 'Musculação') required>
              <span>Musculação</span>
            </label>
            <label class="booking-option">
              <input type="radio" name="modalidade" value="Treinamento funcional" @checked(old('modalidade') === 'Treinamento funcional')>
              <span>Treinamento funcional</span>
            </label>
            <label class="booking-option">
              <input type="radio" name="modalidade" value="Pilates" @checked(old('modalidade') === 'Pilates')>
              <span>Pilates</span>
            </label>
            <label class="booking-option">
              <input type="radio" name="modalidade" value="Spinning" @checked(old('modalidade') === 'Spinning')>
              <span>Spinning</span>
            </label>
          </div>
          @error('modalidade')
            <span class="field-error">{{ $message }}</span>
          @enderror
        </fieldset>
        <div class="booking-fields">
          <label>
            Data desejada
            <input type="date" name="data" value="{{ old('data') }}" required>
            @error('data')
              <span class="field-error">{{ $message }}</span>
            @enderror
          </label>
          <label>
            Horário
            <input type="time" name="horario" value="{{ old('horario') }}" required>
            @error('horario')
              <span class="field-error">{{ $message }}</span>
            @enderror
          </label>
        </div>
        <p class="booking-note">A data e o horário serão confirmados pela equipe conforme a disponibilidade.</p>
        <button class="button primary" type="submit">Enviar agendamento por e-mail</button>
      </form>
    </section>
  </main>

  <footer class="footer">
    <img src="LOGO ACADEMIA VORTEX.png" alt="VORTEX Fit">
    <p>VORTEX Academia - Musculação, funcional, aulas coletivas e acompanhamento profissional.</p>
    <p>2026 VORTEX. Todos os direitos reservados.</p>
  </footer>

  <script src="script.js"></script>
</body>
</html>
