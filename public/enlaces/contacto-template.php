<?php
declare(strict_types=1);

function renderContactEmail(array $contact, string $logoUrl, bool $isTest = false): string
{
    $escape = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $logo = $escape($logoUrl);
    $notice = $isTest ? '<p style="margin:0 0 16px;color:#596570;font-size:13px;">Correo de prueba. No corresponde a una reserva real.</p>' : '';
    $details = [
        'Nombre' => $contact['nombre'],
        'Correo' => $contact['email'],
        'Teléfono' => $contact['telefono'] ?: 'No indicado',
        'Habitación' => $contact['habitacion'] ?: 'Sin preferencia',
    ];
    $rows = '';
    foreach ($details as $label => $value) {
        $rows .= '<tr><th scope="row" align="left" style="padding:8px 12px 8px 0;color:#596570;vertical-align:top;">'
            . $label . '</th><td style="padding:8px 0;color:#1a3a5b;overflow-wrap:anywhere;">' . $escape($value) . '</td></tr>';
    }
    $message = nl2br($escape($contact['mensaje']));

    $content = <<<HTML
        $notice
        <table width="100%" cellspacing="0" cellpadding="0" style="font-size:14px;line-height:1.4;">$rows</table>
        <h2 style="margin:24px 0 8px;font-size:16px;">Mensaje</h2>
        <p style="margin:0;padding:16px;border-left:3px solid #83c7bd;background:#e4f2ee;color:#1a3a5b;font-size:15px;line-height:1.55;overflow-wrap:anywhere;">$message</p>
  HTML;

    return renderEmail($logo, 'Nueva consulta de contacto', $content);
  }

  function renderContactConfirmation(string $logoUrl): string
  {
    $logo = htmlspecialchars($logoUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $content = '<p style="margin:0;color:#1a3a5b;font-size:15px;line-height:1.55;">Recibimos tu consulta correctamente. Te responderemos prontamente.</p>';

    return renderEmail($logo, 'Gracias por escribirnos', $content);
  }

  function renderEmail(string $logo, string $title, string $content): string
  {
    return <<<HTML
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"></head>
<body style="margin:0;background:#f3f5e1;color:#1a3a5b;font-family:Arial,sans-serif;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" bgcolor="#f3f5e1">
    <tr><td align="center" style="padding:24px 12px;">
      <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:560px;">
        <tr><td align="center" style="padding:24px 20px;border-bottom:3px solid #83c7bd;background:#f3f5e1;">
          <img src="$logo" alt="Fluvial Suites" width="216" height="36" style="display:block;width:216px;max-width:100%;height:auto;color:#1a3a5b;font-size:20px;">
        </td></tr>
        <tr><td>
          <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border:1px solid #c4dfd6;border-top:0;border-radius:0 0 8px 8px;background:#ffffff;">
            <tr><td style="padding:24px;color:#1a3a5b;">
              <h1 style="margin:0 0 16px;font-size:24px;line-height:1.3;">$title</h1>
              $content
            </td></tr>
            <tr><td align="center" style="padding:16px;border-top:1px solid #c4dfd6;color:#596570;font-size:12px;">Fluvial Suites · Camilo Henríquez 716, Valdivia</td></tr>
          </table>
        </td></tr>
      </table>
    </td></tr>
  </table>
</body>
</html>
HTML;
}