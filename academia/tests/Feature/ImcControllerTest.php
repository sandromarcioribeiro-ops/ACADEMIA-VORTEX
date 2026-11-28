<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ImcControllerTest extends TestCase
{
    public function test_it_displays_the_imc_calculator(): void
    {
        $response = $this->get(route('imc'));

        $response->assertOk()
            ->assertSee('Calculadora de IMC')
            ->assertSee('Peso (kg)')
            ->assertSee('Altura (m)');
    }

    #[DataProvider('imcCases')]
    public function test_it_calculates_the_imc_and_returns_its_classification(
        int $peso,
        float $altura,
        string $imc,
        string $classificacao,
    ): void {
        $response = $this->post(route('imc.calculate'), [
            'peso' => $peso,
            'altura' => $altura,
        ]);

        $response->assertRedirect(route('imc'))
            ->assertSessionHas('resultado.imc', $imc)
            ->assertSessionHas('resultado.classificacao', $classificacao);
    }

    public function test_it_requires_weight_and_height(): void
    {
        $response = $this->from(route('imc'))->post(route('imc.calculate'), []);

        $response->assertRedirect(route('imc'))
            ->assertSessionHasErrors(['peso', 'altura']);
    }

    public function test_it_rejects_an_unrealistic_height(): void
    {
        $response = $this->from(route('imc'))->post(route('imc.calculate'), [
            'peso' => 70,
            'altura' => 0.4,
        ]);

        $response->assertRedirect(route('imc'))
            ->assertSessionHasErrors('altura');
    }

    public static function imcCases(): array
    {
        return [
            'below healthy range' => [50, 1.75, '16,33', 'Abaixo do peso'],
            'healthy range' => [70, 1.75, '22,86', 'Peso normal'],
            'overweight' => [80, 1.75, '26,12', 'Sobrepeso'],
            'obesity grade one' => [100, 1.75, '32,65', 'Obesidade grau I'],
            'obesity grade two' => [112, 1.75, '36,57', 'Obesidade grau II'],
            'obesity grade three' => [130, 1.75, '42,45', 'Obesidade grau III'],
        ];
    }
}
