<?php

namespace App\Http\Controllers;

use App\Mail\AgendamentoAulaExperimental;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class AgendamentoController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:120'],
            'modalidade' => [
                'required',
                Rule::in(['Musculação', 'Treinamento funcional', 'Pilates', 'Spinning']),
            ],
            'data' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'horario' => ['required', 'date_format:H:i'],
        ], [
            'nome.required' => 'Informe seu nome completo.',
            'nome.max' => 'O nome deve ter no máximo 120 caracteres.',
            'modalidade.required' => 'Selecione uma modalidade.',
            'modalidade.in' => 'Selecione uma modalidade válida.',
            'data.required' => 'Informe a data desejada.',
            'data.date_format' => 'Informe uma data válida.',
            'data.after_or_equal' => 'A data desejada não pode ser anterior a hoje.',
            'horario.required' => 'Informe o horário desejado.',
            'horario.date_format' => 'Informe um horário válido.',
        ]);

        $transport = config('mail.mailers.'.config('mail.default').'.transport');

        if (in_array($transport, ['log', 'array', 'failover'], true)) {
            return back()
                ->withInput()
                ->with('email_error', 'O envio de e-mail ainda não está configurado. Configure o SMTP da academia para enviar seu agendamento.');
        }

        try {
            Mail::to(config('services.booking.email'))
                ->send(new AgendamentoAulaExperimental(
                    nome: $validated['nome'],
                    modalidade: $validated['modalidade'],
                    data: $validated['data'],
                    horario: $validated['horario'],
                ));
        } catch (TransportExceptionInterface $exception) {
            Log::error('Não foi possível enviar o agendamento por e-mail.', [
                'exception' => $exception,
            ]);

            return back()
                ->withInput()
                ->with('email_error', 'Não foi possível enviar o agendamento agora. Tente novamente mais tarde ou fale com a academia pelo WhatsApp.');
        }

        return to_route('home')
            ->withFragment('contato')
            ->with('email_success', 'Agendamento enviado por e-mail! A equipe VORTEX confirmará a disponibilidade.');
    }
}
