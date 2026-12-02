<?php

namespace App\Mail\Auth;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CodigoAcesso extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public User $usuario,
        public string $codigo,
        public int $validadeMinutos,
        public string $siteNome,
    ) {
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Seu código de acesso - ' . $this->siteNome)
            ->markdown('emails.auth.codigo-acesso', [
                'nome' => $this->usuario->name,
                'codigo' => $this->codigo,
                'validade' => $this->validadeMinutos,
                'site' => $this->siteNome,
            ]);
    }
}
