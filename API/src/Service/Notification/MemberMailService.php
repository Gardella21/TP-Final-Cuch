<?php

declare(strict_types=1);

namespace Src\Service\Notification;

use Src\Entity\Member\Member;

final class MemberMailService
{
    private MailerService $mailer;

    public function __construct()
    {
        $this->mailer = new MailerService();
    }

    /**
     * Mail cuando se recibe la solicitud para hacerse socio (estado = pendiente).
     */
    public function sendRequestReceived(Member $member): void
    {
        $this->send(
            member: $member,
            subject: '📚 Recibimos tu solicitud de socio',
            headerColor: '#2c3e50',
            titulo: '¡Recibimos tu solicitud!',
            mensaje: 'Tu solicitud para hacerte socio de la biblioteca quedó registrada y está pendiente de revisión. Te vamos a avisar por este medio cuando sea aprobada o rechazada.'
        );
    }

    /**
     * Mail cuando el admin APRUEBA la solicitud (estado = activo).
     */
    public function sendApproved(Member $member): void
    {
        $this->send(
            member: $member,
            subject: '✅ Ya sos socio de la biblioteca',
            headerColor: '#27ae60',
            titulo: '¡Tu solicitud fue aprobada!',
            mensaje: 'Buenas noticias: la biblioteca aprobó tu solicitud y ya sos socio. Podés acercarte a nuestra sede en el horario de atención para empezar a disfrutar de los beneficios.'
        );
    }

    /**
     * Mail cuando el admin RECHAZA la solicitud (estado = rechazado).
     */
    public function sendRejected(Member $member): void
    {
        $this->send(
            member: $member,
            subject: 'Solicitud de socio no aprobada',
            headerColor: '#c0392b',
            titulo: 'Tu solicitud no pudo aprobarse',
            mensaje: 'Lamentamos informarte que, por el momento, tu solicitud para hacerte socio no pudo ser aprobada. Si tenés dudas, podés acercarte personalmente a la biblioteca.'
        );
    }

    private function send(Member $member, string $subject, string $headerColor, string $titulo, string $mensaje): void
    {
        $toName   = $member->name() . ' ' . $member->surname();
        $htmlBody = $this->buildHtml($member, $headerColor, $titulo, $mensaje);

        $this->mailer->send($member->email(), $toName, $subject, $htmlBody);
    }

    private function buildHtml(Member $member, string $headerColor, string $titulo, string $mensaje): string
    {
        $nombre   = htmlspecialchars($member->name(), ENT_QUOTES, 'UTF-8');
        $apellido = htmlspecialchars($member->surname(), ENT_QUOTES, 'UTF-8');
        $dni      = htmlspecialchars($member->dni(), ENT_QUOTES, 'UTF-8');
        $email    = htmlspecialchars($member->email(), ENT_QUOTES, 'UTF-8');
        $titulo   = htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8');
        $mensaje  = htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8');

        return <<<HTML
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{$titulo}</title>
</head>
<body style="margin:0; padding:0; font-family: Arial, Helvetica, sans-serif; background-color:#f4f4f4;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f4f4; padding:30px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.1);">
                    <tr>
                        <td style="background-color:{$headerColor}; padding:30px; text-align:center;">
                            <h1 style="color:#ffffff; margin:0; font-size:24px;">📚 Biblioteca TUP</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:40px 30px;">
                            <h2 style="color:#2c3e50; margin-top:0;">¡Hola {$nombre}!</h2>
                            <h3 style="color:{$headerColor}; margin-top:0;">{$titulo}</h3>
                            <p style="color:#555; font-size:16px; line-height:1.5;">{$mensaje}</p>

                            <div style="background-color:#f9f9f9; border-left:4px solid {$headerColor}; padding:20px; margin:25px 0; border-radius:4px;">
                                <h3 style="color:#2c3e50; margin-top:0; margin-bottom:15px;">Datos de la solicitud</h3>
                                <p style="margin:8px 0; color:#333;"><strong>👤 Nombre:</strong> {$nombre} {$apellido}</p>
                                <p style="margin:8px 0; color:#333;"><strong>🪪 DNI:</strong> {$dni}</p>
                                <p style="margin:8px 0; color:#333;"><strong>✉️ Email:</strong> {$email}</p>
                            </div>

                            <p style="color:#555; font-size:14px; line-height:1.5;">
                                Si tenés alguna duda, podés acercarte personalmente a la biblioteca.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color:#ecf0f1; padding:20px 30px; text-align:center; color:#7f8c8d; font-size:12px;">
                            <p style="margin:0;">Este es un mail automático, por favor no respondas.</p>
                            <p style="margin:5px 0 0 0;">© Biblioteca TUP</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML;
    }
}
