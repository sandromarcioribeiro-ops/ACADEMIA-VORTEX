<h1>Novo agendamento de aula experimental</h1>

<p>Um aluno solicitou o agendamento de uma aula experimental na Academia VORTEX.</p>

<ul>
    <li><strong>Nome:</strong> {{ $nome }}</li>
    <li><strong>Modalidade:</strong> {{ $modalidade }}</li>
    <li><strong>Data desejada:</strong> {{ \Illuminate\Support\Carbon::parse($data)->format('d/m/Y') }}</li>
    <li><strong>Horário desejado:</strong> {{ $horario }}</li>
</ul>
