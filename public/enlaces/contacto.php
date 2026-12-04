<?php
declare(strict_types=1);

require __DIR__ . '/contacto-template.php';

const INBOX = 'contacto@fluvialsuites.cl';
const LOGO_URL = 'https://fluvialsuites.cl/assets/logo-BzF105M6.png';

function respond(int $status, string $message, bool $confirmation = false): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=UTF-8');
    header('Cache-Control: no-store');
    echo json_encode(['message' => $message, 'confirmation' => $confirmation]);
    exit;
}

function contactField(stdClass $input, string $name, int $maxLength, bool $required = false): string
{
    $value = $input->$name ?? '';
    if (!is_string($value)) {
        respond(422, 'Revisa los datos del formulario.');
    }
    $value = trim($value);
    $length = preg_match_all('/./us', $value);
    if ($length === false || $length > $maxLength || ($required && $value === '')) {
        respond(422, 'Revisa los datos del formulario.');
    }
    return $value;
}

function reserveContactAttempt(string $email): void
{
    $directory = sys_get_temp_dir() . '/fluvial-contact-' . hash('sha256', __DIR__);
    if (!is_dir($directory) && !@mkdir($directory, 0700) && !is_dir($directory)) {
        throw new RuntimeException('Contact rate limit directory unavailable');
    }
    $file = @fopen($directory . '/attempts.json', 'c+');
    if ($file === false) {
        throw new RuntimeException('Contact rate limit file unavailable');
    }

    try {
        if (!flock($file, LOCK_EX)) {
            throw new RuntimeException('Contact rate limit lock unavailable');
        }
        $stored = stream_get_contents($file);
        $attempts = $stored === '' ? [] : json_decode($stored, true, 512, JSON_THROW_ON_ERROR);
        $now = time();
        $ip = hash('sha256', $_SERVER['REMOTE_ADDR'] ?? '');
        $recipient = hash('sha256', strtolower($email));
        $recent = [];
        $byIp = 0;
        $byRecipient = 0;
        foreach ($attempts as $attempt) {
            if ($attempt['time'] <= $now - 3600) {
                continue;
            }
            $recent[] = $attempt;
            if ($attempt['time'] > $now - 900 && $attempt['ip'] === $ip) {
                $byIp++;
            }
            if ($attempt['recipient'] === $recipient) {
                $byRecipient++;
            }
        }
        if (count($recent) >= 30 || $byIp >= 5 || $byRecipient >= 3) {
            header('Retry-After: 3600');
            respond(429, 'Se alcanzó el límite de envíos. Intenta nuevamente más tarde.');
        }
        $recent[] = ['time' => $now, 'ip' => $ip, 'recipient' => $recipient];
        $encoded = json_encode($recent, JSON_THROW_ON_ERROR);
        if (!ftruncate($file, 0) || !rewind($file) || fwrite($file, $encoded) !== strlen($encoded) || !fflush($file)) {
            throw new RuntimeException('Contact rate limit write failed');
        }
    } finally {
        fclose($file);
    }
}

function sendContactMail(string $to, string $subject, string $html, string $replyTo, bool $automatic = false): bool
{
    $headers = [
        'From' => 'Fluvial Suites <' . INBOX . '>',
        'Reply-To' => $replyTo,
        'MIME-Version' => '1.0',
        'Content-Type' => 'text/html; charset=UTF-8',
        'Content-Transfer-Encoding' => 'base64',
    ];
    if ($automatic) {
        $headers['Auto-Submitted'] = 'auto-replied';
    }
    return @mail($to, $subject, chunk_split(base64_encode($html)), $headers, '-f' . INBOX);
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    respond(405, 'Método no permitido.');
}

if (!in_array($_SERVER['HTTP_ORIGIN'] ?? '', ['https://fluvialsuites.cl', 'https://www.fluvialsuites.cl'], true)) {
    respond(403, 'Envía el formulario desde el sitio de Fluvial Suites.');
}

if (strtolower(trim(explode(';', $_SERVER['CONTENT_TYPE'] ?? '', 2)[0])) !== 'application/json') {
    respond(415, 'Formato de envío no admitido.');
}

$body = file_get_contents('php://input', false, null, 0, 16385);
if ($body === false || strlen($body) > 16384) {
    respond(413, 'El mensaje es demasiado largo.');
}
$input = json_decode($body);
if (!$input instanceof stdClass) {
    respond(400, 'No pudimos leer el formulario.');
}

$email = contactField($input, 'email', 254, true);
if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL) || preg_match('/[\r\n]/', $email)) {
    respond(422, 'Ingresa un correo electrónico válido.');
}
$contact = [
    'nombre' => contactField($input, 'nombre', 120, true),
    'email' => $email,
    'telefono' => contactField($input, 'telefono', 32),
    'habitacion' => contactField($input, 'habitacion', 1),
    'mensaje' => contactField($input, 'mensaje', 1500, true),
];
if (!in_array($contact['habitacion'], ['', 'A', 'B', 'C', 'D', 'E', 'F'], true) || contactField($input, 'empresa', 120) !== '') {
    respond(422, 'Revisa los datos del formulario.');
}

try {
    reserveContactAttempt($email);
    if (!sendContactMail(INBOX, 'Nueva consulta de contacto - Fluvial Suites', renderContactEmail($contact, LOGO_URL), $email)) {
        throw new RuntimeException('Internal contact mail not accepted');
    }
} catch (Throwable $error) {
    error_log('Fluvial Suites contact: ' . $error::class);
    respond(503, 'No pudimos enviar tu consulta. Intenta nuevamente más tarde.');
}

try {
    $confirmed = strcasecmp($email, INBOX) !== 0
        && sendContactMail($email, 'Recibimos tu consulta - Fluvial Suites', renderContactConfirmation(LOGO_URL), INBOX, true);
} catch (Throwable $error) {
    error_log('Fluvial Suites confirmation: ' . $error::class);
    $confirmed = false;
}

respond(200, 'Recibimos tu consulta correctamente. Te responderemos prontamente.', $confirmed);