<?php

namespace Tests\Feature;

use App\Models\Aluno;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AlunosFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_displays_the_student_registration_form(): void
    {
        $response = $this->get(route('alunos.index'));

        $response->assertOk()
            ->assertSee('Cadastre seus dados')
            ->assertSee('Aluno')
            ->assertSee('E-mail')
            ->assertSee('Telefone')
            ->assertSee('name="nome"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="telefone"', false)
            ->assertSee('name="senha"', false)
            ->assertSee('type="password"', false)
            ->assertSee('method="POST"', false)
            ->assertSee('Cadastrar aluno');
    }

    public function test_it_confirms_a_valid_student_registration_request(): void
    {
        $response = $this->post(route('alunos.store'), [
            'nome' => 'Ana Aluna',
            'email' => 'ana@example.com',
            'telefone' => '(11) 99999-9999',
            'senha' => 'senha-segura',
        ]);

        $response->assertRedirect(route('alunos.index'))
            ->assertSessionHas('success', 'Aluno cadastrado com sucesso no banco de dados.');

        $this->assertDatabaseHas('alunos', [
            'nome' => 'Ana Aluna',
            'email' => 'ana@example.com',
            'telefone' => '(11) 99999-9999',
        ]);

        $aluno = Aluno::query()->where('email', 'ana@example.com')->firstOrFail();
        $this->assertNotSame('senha-segura', $aluno->senha);
        $this->assertTrue(Hash::check('senha-segura', $aluno->senha));

        $this->get(route('alunos.index'))
            ->assertOk()
            ->assertSee('Aluno cadastrado com sucesso')
            ->assertSee('Ana Aluna')
            ->assertSee('ana@example.com')
            ->assertSee('role="status"', false);
    }

    public function test_it_requires_valid_fields_before_confirming_a_student_registration(): void
    {
        $response = $this->from(route('alunos.index'))->post(route('alunos.store'), [
            'nome' => '',
            'email' => 'email-invalido',
            'telefone' => '',
            'senha' => '',
        ]);

        $response->assertRedirect(route('alunos.index'))
            ->assertSessionHasErrors(['nome', 'email', 'telefone', 'senha'])
            ->assertSessionMissing('success');

        $this->assertDatabaseCount('alunos', 0);
    }
}
