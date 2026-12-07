<?php

declare(strict_types=1);

namespace App\Infrastructure\Services;

use App\Infrastructure\Services\Contracts\EmailNotificadorInterface;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;
use Psr\Log\LoggerInterface;

/**
 * Servicio de notificación por correo usando PHPMailer.
 */
class CorreoPHPMailerService implements EmailNotificadorInterface
{
    public function __construct(
        private LoggerInterface $logger,
    ) {}

    /**
     * Envía un correo HTML con posibles adjuntos y copia oculta.
     *
     * @param  string|array<int, string>  $destinatario  Dirección o direcciones de correo del destinatario.
     * @param  string  $nombre  Nombre del destinatario (opcional).
     * @param  string  $asunto  Asunto del correo.
     * @param  string  $html  Contenido HTML del correo.
     * @param  array<string>|null  $adjuntos  Rutas de archivos a adjuntar.
     * @param  string|null  $cco  Lista de direcciones en copia oculta, separadas por coma.
     * @return bool True si el correo se envió correctamente.
     */
    public function enviar(
        string|array $destinatario,
        string $nombre,
        string $asunto,
        string $html,
        ?array $adjuntos = null,
        ?string $cco = null,
    ): bool {
        /** @var array<string, string> $config */
        $config = config('correo.servidores.corporativo');

        $destinatarios = is_array($destinatario) ? $destinatario : [$destinatario];
        $this->logger->info('[CorreoPHPMailer] Iniciando envío a: ' . implode(', ', $destinatarios) . " con asunto '{$asunto}'");

        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = $config['host'];
            $mail->Port = (int) $config['port'];
            $mail->SMTPAuth = true;
            $mail->SMTPSecure = 'tls';
            $mail->Username = $config['usuario'];
            $mail->Password = $config['password'];
            $mail->CharSet = 'UTF-8';
            $mail->isHTML(true);

            $mail->setFrom($config['from'], $config['from_name']);

            foreach ($destinatarios as $email) {
                $mail->addAddress($email, $nombre);
            }

            $mail->Subject = $asunto;
            $mail->Body = $html;
            $mail->AltBody = strip_tags($html);

            if ($cco !== null) {
                foreach (explode(',', $cco) as $emailCco) {
                    $mail->addBCC(mb_trim($emailCco));
                }
                $this->logger->info('[CorreoPHPMailer] Agregadas direcciones en copia oculta.');
            }

            if ($adjuntos !== null) {
                foreach ($adjuntos as $archivo) {
                    $mail->addAttachment($archivo);
                    $this->logger->info("[CorreoPHPMailer] Adjunto agregado: {$archivo}");
                }
            }

            $mail->send();
            $this->logger->info('[CorreoPHPMailer] Correo enviado exitosamente.');

            $this->guardarEnEnviados($mail, $config);

            return true;

        } catch (Exception $e) {
            $this->logger->error('[CorreoPHPMailer] Error al enviar: ' . $e->getMessage());

            return false;
        }
    }

    /**
     * Guarda una copia del mensaje enviado en la carpeta "INBOX.Sent" vía IMAP.
     *
     * @param  PHPMailer  $mail  Instancia del mensaje enviado.
     * @param  array<string, string>  $config  Configuración del servidor de correo.
     */
    protected function guardarEnEnviados(PHPMailer $mail, array $config): void
    {
        $this->logger->info('[CorreoPHPMailer] Conectando al servidor IMAP...');

        $imapPath = '{' . $config['host'] . ':993/imap/ssl}INBOX.Sent';
        $imapStream = imap_open($imapPath, $config['usuario'], $config['password']);

        if (! $imapStream) {
            $this->logger->error('[CorreoPHPMailer] Error al conectar a IMAP: ' . imap_last_error());

            return;
        }

        $mensaje = $mail->getSentMIMEMessage();
        $this->logger->info('[CorreoPHPMailer] Enviando mensaje a carpeta Enviados...');

        if (! imap_append($imapStream, $imapPath, $mensaje)) {
            $this->logger->error('[CorreoPHPMailer] Error al guardar en Enviados: ' . imap_last_error());
        } else {
            $this->logger->info('[CorreoPHPMailer] Correo archivado en carpeta Enviados correctamente.');
        }

        imap_close($imapStream);
    }
}
