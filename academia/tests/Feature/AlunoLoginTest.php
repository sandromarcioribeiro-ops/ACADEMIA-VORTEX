<?php

namespace Tests\Feature;

use App\Models\Aluno;
use App\Models\Treino;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AlunoLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_login_page_is_available(): void
    {
        $this->get(route('alunos.login'))
            ->assertOk()
            ->assertSee('Entrar na minha área')
            ->assertSee('name="email"', false)
            ->assertSee('name="senha"', false);
    }

    public function test_an_aluno_can_login_with_email_and_password_and_logout(): void
    {
        $aluno = Aluno::create([
            'nome' => 'Ana Aluna',
            'email' => 'ana@example.com',
            'telefone' => '(11) 99999-9999',
            'senha' => 'senha-segura',
        ]);

        $this->post(route('alunos.login.store'), [
            'email' => 'ana@example.com',
            'senha' => 'senha-segura',
        ])->assertRedirect(route('alunos.area'));

        $this->assertSame($aluno->id, session('aluno_id'));

        $this->get(route('alunos.area'))
            ->assertOk()
            ->assertSee('Olá, Ana Aluna!')
            ->assertSee('ana@example.com');

        $this->post(route('alunos.logout'))
            ->assertRedirect(route('alunos.login'));

        $this->assertNull(session('aluno_id'));
    }

    public function test_the_private_area_rejects_guests_and_invalid_credentials(): void
    {
        $this->get(route('alunos.area'))->assertRedirect(route('alunos.login'));

        Aluno::create([
            'nome' => 'Ana Aluna',
            'email' => 'ana@example.com',
            'telefone' => '(11) 99999-9999',
            'senha' => 'senha-segura',
        ]);

        $this->from(route('alunos.login'))->post(route('alunos.login.store'), [
            'email' => 'ana@example.com',
            'senha' => 'senha-errada',
        ])->assertRedirect(route('alunos.login'))
            ->assertSessionHasErrors('email');

        $this->assertNull(session('aluno_id'));
    }

    public function test_the_private_area_displays_only_the_logged_in_students_active_workouts(): void
    {
        $aluno = Aluno::create([
            'nome' => 'Ana Aluna',
            'email' => 'ana@example.com',
            'telefone' => '(11) 99999-9999',
            'senha' => 'senha-segura',
        ]);
        $outroAluno = Aluno::create([
            'nome' => 'Outro Aluno',
            'email' => 'outro@example.com',
            'telefone' => '(11) 98888-8888',
            'senha' => 'outra-senha',
        ]);

        Treino::create([
            'aluno_id' => $aluno->id,
            'exercicio' => 'Supino reto',
            'dia_semana' => 'Segunda-feira',
            'series' => 4,
            'repeticoes' => '10 a 12 repetições',
            'observacoes' => 'Descanso de 60 segundos.',
        ]);
        Treino::create([
            'aluno_id' => $aluno->id,
            'exercicio' => 'Treino desativado',
            'dia_semana' => 'Terça-feira',
            'series' => 3,
            'repeticoes' => '10 repetições',
            'ativo' => false,
        ]);
        Treino::create([
            'aluno_id' => $outroAluno->id,
            'exercicio' => 'Treino de outro aluno',
            'dia_semana' => 'Quarta-feira',
            'series' => 3,
            'repeticoes' => '12 repetições',
        ]);

        $this->withSession(['aluno_id' => $aluno->id])
            ->get(route('alunos.area'))
            ->assertOk()
            ->assertSee('Meus treinos')
            ->assertSee('Supino reto')
            ->assertSee('10 a 12 repetições')
            ->assertSee('Descanso de 60 segundos.')
            ->assertDontSee('Treino desativado')
            ->assertDontSee('Treino de outro aluno');
    }
}
