<?php

namespace Tests\Feature;

use App\Mail\AgendamentoAulaExperimental;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AgendamentoEmailTest extends TestCase
{
    public function test_it_sends_the_booking_details_to_the_academy_email(): void
    {
        Mail::fake();
        config(['mail.default' => 'smtp']);

        $response = $this->from(route('home'))->post(route('agendamentos.store'), [
            'nome' => 'Ana Aluna',
            'modalidade' => 'Pilates',
            'data' => today()->toDateString(),
            'horario' => '09:30',
        ]);

        $response->assertRedirect(route('home').'#contato')
            ->assertSessionHas('email_success');

        Mail::assertSent(AgendamentoAulaExperimental::class, function (AgendamentoAulaExperimental $mail): bool {
            $content = $mail->render();

            return $mail->hasTo('sandro.truckstar@gmail.com')
                && $mail->nome === 'Ana Aluna'
                && $mail->modalidade === 'Pilates'
                && $mail->horario === '09:30'
                && str_contains($content, today()->format('d/m/Y'));
        });
    }

    public function test_it_rejects_an_invalid_booking_without_sending_email(): void
    {
        Mail::fake();

        $response = $this->from(route('home'))->post(route('agendamentos.store'), [
            'nome' => '',
            'modalidade' => 'Modalidade inválida',
            'data' => today()->subDay()->toDateString(),
            'horario' => '25:90',
        ]);

        $response->assertRedirect(route('home'))
            ->assertSessionHasErrors(['nome', 'modalidade', 'data', 'horario']);

        Mail::assertNothingSent();
    }

    public function test_it_reports_when_the_email_transport_is_not_configured(): void
    {
        Mail::fake();
        config(['mail.default' => 'log']);

        $response = $this->from(route('home'))->post(route('agendamentos.store'), [
            'nome' => 'Ana Aluna',
            'modalidade' => 'Pilates',
            'data' => today()->toDateString(),
            'horario' => '09:30',
        ]);

        $response->assertRedirect(route('home'))
            ->assertSessionHas('email_error');

        Mail::assertNothingSent();
    }
}
