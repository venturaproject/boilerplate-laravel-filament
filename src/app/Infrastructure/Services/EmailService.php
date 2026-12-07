<?php

declare(strict_types=1);

namespace App\Infrastructure\Services;

use App\Infrastructure\Services\Contracts\EmailNotificadorInterface;
use Illuminate\Contracts\Mail\Mailer;
use Illuminate\Mail\Message;

class EmailService implements EmailNotificadorInterface
{
    public function __construct(
        protected Mailer $mailer,
    ) {}

    /**
     * Envía un correo electrónico usando el mailer de Laravel.
     *
     * @param  string|array<int, string>  $destinatario  Uno o varios correos destinatarios.
     * @param  string  $nombre  Nombre del destinatario (opcional para múltiples).
     * @param  string  $asunto  Asunto del correo.
     * @param  string  $html  Contenido HTML del correo.
     * @param  array<string>|null  $adjuntos  Archivos a adjuntar.
     * @param  string|null  $cco  Direcciones en copia oculta, separadas por coma.
     */
    public function enviar(
        string|array $destinatario,
        string $nombre,
        string $asunto,
        string $html,
        ?array $adjuntos = null,
        ?string $cco = null,
    ): bool {
        $this->mailer->send([], [], function (Message $message) use ($destinatario, $nombre, $asunto, $html, $adjuntos, $cco): void {
            foreach ((array) $destinatario as $index => $correo) {
                $message->to($correo, $index === 0 ? $nombre : '');
            }

            $message->subject($asunto)
                ->html($html)
                ->text(strip_tags($html));

            if ($adjuntos !== null) {
                foreach ($adjuntos as $archivo) {
                    $message->attach($archivo);
                }
            }

            if ($cco !== null) {
                foreach (explode(',', $cco) as $emailCco) {
                    $message->bcc(mb_trim($emailCco));
                }
            }
        });

        return true;
    }
}
