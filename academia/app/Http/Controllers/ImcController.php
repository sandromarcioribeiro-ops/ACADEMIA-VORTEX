<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ImcController extends Controller
{
    public function show(): View
    {
        return view('imc', ['resultado' => session('resultado')]);
    }

    public function calculate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'peso' => ['required', 'numeric', 'min:1', 'max:500'],
            'altura' => ['required', 'numeric', 'min:0.5', 'max:2.5'],
        ], [
            'peso.required' => 'Informe o peso em quilogramas.',
            'peso.numeric' => 'Informe um peso válido.',
            'peso.min' => 'O peso deve ser de pelo menos 1 kg.',
            'peso.max' => 'O peso não pode ser maior que 500 kg.',
            'altura.required' => 'Informe a altura em metros.',
            'altura.numeric' => 'Informe uma altura válida.',
            'altura.min' => 'A altura deve ser de pelo menos 0,5 m.',
            'altura.max' => 'A altura não pode ser maior que 2,5 m.',
        ]);

        $imc = (float) $validated['peso'] / ((float) $validated['altura'] ** 2);
        $classificacao = match (true) {
            $imc < 18.5 => 'Abaixo do peso',
            $imc < 25 => 'Peso normal',
            $imc < 30 => 'Sobrepeso',
            $imc < 35 => 'Obesidade grau I',
            $imc < 40 => 'Obesidade grau II',
            default => 'Obesidade grau III',
        };

        return to_route('imc')->with('resultado', [
            'imc' => number_format($imc, 2, ',', '.'),
            'classificacao' => $classificacao,
            'peso' => $validated['peso'],
            'altura' => $validated['altura'],
        ]);
    }
}
