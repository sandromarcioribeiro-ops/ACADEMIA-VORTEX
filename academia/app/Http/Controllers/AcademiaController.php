<?php

namespace App\Http\Controllers;

class AcademiaController extends Controller
{
    private function listaModalidades(): array
    {
        return [
            [
                'id' => 1,
                'nome' => 'Musculação',
                'descricao' => 'Treinamento de força e resistência.',
            ],
            [
                'id' => 2,
                'nome' => 'Pilates',
                'descricao' => 'Postura e flexibilidade.',
            ],
            [
                'id' => 3,
                'nome' => 'Funcional',
                'descricao' => 'Condicionamento físico.',
            ],
            [
                'id' => 4,
                'nome' => 'Spinning',
                'descricao' => 'Exercícios em bicicleta.',
            ],
        ];
    }

    private function listaPlanos(): array
    {
        return [
            [
                'id' => 1,
                'nome' => 'Básico',
                'preco' => 79.90,
            ],
            [
                'id' => 2,
                'nome' => 'Intermediário',
                'preco' => 119.90,
            ],
            [
                'id' => 3,
                'nome' => 'Premium',
                'preco' => 159.90,
            ],
        ];
    }

    public function modalidades()
    {
        return response()->json($this->listaModalidades());
    }

    public function modalidade(int $id)
    {
        foreach ($this->listaModalidades() as $modalidade) {
            if ($modalidade['id'] === $id) {
                return response()->json($modalidade);
            }
        }

        return response()->json([
            'mensagem' => 'Modalidade não encontrada.',
        ], 404);
    }

    public function planos()
    {
        return response()->json($this->listaPlanos());
    }

    public function plano(int $id)
    {
        foreach ($this->listaPlanos() as $plano) {
            if ($plano['id'] === $id) {
                return response()->json($plano);
            }
        }

        return response()->json([
            'mensagem' => 'Plano não encontrado.',
        ], 404);
    }

    public function horarios($id)
    {
        $horarios = [
            1 => [
                'modalidade' => 'Musculação',
                'professor' => 'Carlos Silva',
                'horarios' => [
                    'Segunda, quarta e sexta - 07:00',
                    'Terça e quinta - 18:00',
                ],
            ],
            2 => [
                'modalidade' => 'Pilates',
                'professor' => 'Ana Oliveira',
                'horarios' => [
                    'Terça e quinta - 08:00',
                    'Terça e quinta - 17:00',
                ],
            ],
            3 => [
                'modalidade' => 'Funcional',
                'professor' => 'Mariana Costa',
                'horarios' => [
                    'Segunda e quarta - 18:30',
                    'Sexta - 19:00',
                ],
            ],
            4 => [
                'modalidade' => 'Spinning',
                'professor' => 'Ricardo Souza',
                'horarios' => [
                    'Terça e quinta - 19:00',
                    'Sábado - 09:00',
                ],
            ],
        ];

        if (! isset($horarios[$id])) {
            return response()->json([
                'erro' => 'Modalidade não encontrada',
            ], 404);
        }

        return response()->json(
            $horarios[$id],
            200,
            [],
            JSON_UNESCAPED_UNICODE
        );
    }
}
