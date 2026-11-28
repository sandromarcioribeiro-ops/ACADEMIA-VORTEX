<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AgendamentoAulaExperimental extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $nome,
        public string $modalidade,
        public string $data,
        public string $horario,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Novo agendamento de aula experimental',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.agendamento-aula-experimental',
        );
    }
}
