<?php

namespace Tests\Feature;

use App\Services\AcademyJsonRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class AcademyJsonExperienceTest extends TestCase
{
    use RefreshDatabase;

    private string $jsonRoot;

    protected function setUp(): void
    {
        parent::setUp();

        $this->jsonRoot = storage_path('framework/testing/academy-json-'.uniqid());
        config(['filesystems.disks.local.root' => $this->jsonRoot]);
        app(AcademyJsonRepository::class)->reset();
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->jsonRoot);

        parent::tearDown();
    }

    public function test_it_displays_the_public_json_catalogs(): void
    {
        $this->get('/professores')->assertOk()->assertSee('Dados do professor')->assertSee('Nenhum professor cadastrado ainda.');
        $this->get('/professores/1')->assertOk()->assertSee('Agenda do professor');
        $this->get('/planos')->assertOk()->assertSee('Vortex Pro');
        $this->get('/modalidades/2')->assertOk()->assertSee('Pilates');
        $this->get('/aulas')->assertOk()->assertSee('Aulas com professor');
    }

    public function test_it_confirms_a_valid_reservation_and_prevents_duplicates(): void
    {
        $payload = [
            'nome' => 'Ana Aluna',
            'email' => 'ana.aluna@example.com',
            'aula_id' => 1,
        ];

        $this->post('/aulas/reservas', $payload)
            ->assertRedirect('/aulas#agendar')
            ->assertSessionHas('booking_success');

        $this->post('/aulas/reservas', $payload)
            ->assertSessionHasErrors('aula_id');
    }

    public function test_it_rejects_cancelled_or_completed_classes(): void
    {
        $payload = ['nome' => 'Ana Aluna', 'email' => 'ana@example.com'];

        $this->post('/aulas/reservas', $payload + ['aula_id' => 5])->assertSessionHasErrors('aula_id');
        $this->post('/aulas/reservas', $payload + ['aula_id' => 6])->assertSessionHasErrors('aula_id');
    }

    public function test_the_admin_can_create_a_json_professor_and_reject_duplicates(): void
    {
        $payload = [
            'nome' => 'Fernanda Rocha',
            'especialidades' => 'Mobilidade, Alongamento',
            'biografia' => 'Profissional dedicada ao movimento saudável.',
            'foto_posicao' => '0% 0%',
            'ativo' => '1',
        ];

        $this->post('/admin/professores', $payload)->assertRedirect('/admin/professores');
        $this->get('/admin/professores')->assertSee('Fernanda Rocha');
        $this->post('/admin/professores', $payload)->assertSessionHasErrors('nome');
    }
}
