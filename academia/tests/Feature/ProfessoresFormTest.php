<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfessoresFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_displays_the_teacher_registration_form_and_table(): void
    {
        $this->get(route('professores.index'))
            ->assertOk()
            ->assertSee('Professores cadastrados de verdade, direto do banco.')
            ->assertSee('Dados do professor')
            ->assertSee('Professores cadastrados')
            ->assertSee('name="nome"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="telefone"', false)
            ->assertSee('name="especialidade"', false);
    }

    public function test_it_stores_and_lists_a_teacher(): void
    {
        $response = $this->post(route('professores.cadastro.store'), [
            'nome' => 'Carlos Professor',
            'email' => 'carlos@example.com',
            'telefone' => '(11) 98888-7777',
            'especialidade' => 'Musculação',
        ]);

        $response->assertRedirect(route('professores.index').'#cadastro-professores')
            ->assertSessionHas('success', 'Professor cadastrado com sucesso no banco de dados.');

        $this->assertDatabaseHas('professores', [
            'nome' => 'Carlos Professor',
            'email' => 'carlos@example.com',
            'especialidade' => 'Musculação',
        ]);

        $this->get(route('professores.index'))
            ->assertOk()
            ->assertSee('Carlos Professor')
            ->assertSee('Musculação');
    }

    public function test_it_rejects_invalid_teacher_data(): void
    {
        $this->from(route('professores.cadastro'))->post(route('professores.cadastro.store'), [
            'nome' => '',
            'email' => 'email-invalido',
            'telefone' => '',
            'especialidade' => '',
        ])->assertRedirect(route('professores.cadastro'))
            ->assertSessionHasErrors(['nome', 'email', 'telefone', 'especialidade']);

        $this->assertDatabaseCount('professores', 0);
    }
}
