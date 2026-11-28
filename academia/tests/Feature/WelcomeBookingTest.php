<?php

namespace Tests\Feature;

use Tests\TestCase;

class WelcomeBookingTest extends TestCase
{
    public function test_it_displays_the_experimental_class_booking_form(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Agende seu primeiro treino.')
            ->assertSee('id="bookingForm"', false)
            ->assertSee('name="nome"', false)
            ->assertSee('name="modalidade"', false)
            ->assertSee('name="data"', false)
            ->assertSee('name="horario"', false)
            ->assertSee('Enviar agendamento por e-mail')
            ->assertSee(route('imc'))
            ->assertSee(config('services.booking.email'));
    }
}
