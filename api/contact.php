<?php
/**
 * Dotalix — endpoint du formulaire de démonstration.
 * Reçoit du JSON {name,email,organization,role,phone,message,website}
 * et envoie un e-mail via mail(). Répond en JSON.
 */

declare(strict_types=1);

const RECIPIENT   = 'bsourny@gmail.com';
const SUBJECT_PRE = 'Demande de démonstration — ';
const MAX_LEN     = 4000;

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

function respond(int $code, array $body): void {
    http_response_code($code);
    echo json_encode($body, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, ['ok' => false, 'error' => 'method_not_allowed']);
}

$raw  = file_get_contents('php://input');
$data = json_decode($raw ?: '', true);
if (!is_array($data)) {
    $data = $_POST; // fallback application/x-www-form-urlencoded
}

/* Honeypot : les bots remplissent le champ caché « website » */
if (!empty($data['website'])) {
    respond(200, ['ok' => true]); // succès silencieux, aucun envoi
}

function clean(?string $v, int $max = MAX_LEN): string {
    $v = trim((string)$v);
    // Anti-injection d'en-têtes : pas de CRLF dans les champs « ligne »
    $v = str_replace(["\r\n", "\r", "\n"], ' ', $v);
    return mb_substr($v, 0, $max);
}

$name  = clean($data['name'] ?? '', 120);
$email = filter_var(clean($data['email'] ?? '', 190), FILTER_VALIDATE_EMAIL);
$org   = clean($data['organization'] ?? '', 190);
$role  = clean($data['role'] ?? '', 190);
$phone = clean($data['phone'] ?? '', 40);
$msg   = mb_substr(trim((string)($data['message'] ?? '')), 0, MAX_LEN);

$errors = [];
if ($name === '')  $errors[] = 'name';
if (!$email)       $errors[] = 'email';
if ($org === '')   $errors[] = 'organization';
if ($errors) {
    respond(422, ['ok' => false, 'error' => 'invalid_fields', 'fields' => $errors]);
}

$subject = SUBJECT_PRE . ($org !== '' ? $org : 'Dotalix');
$body = implode("\n", [
    "Nom :            $name",
    "E-mail :         $email",
    "Établissement :  $org",
    "Fonction :       $role",
    "Téléphone :      " . ($phone !== '' ? $phone : '—'),
    "",
    "Message :",
    $msg !== '' ? $msg : '—',
    "",
    '—',
    'Envoyé depuis le formulaire dotalix.fr',
]);

$headers = implode("\r\n", [
    'From: Dotalix <no-reply@dotalix.fr>',
    "Reply-To: $name <$email>",
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: 8bit',
]);

if (!mail(RECIPIENT, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $headers)) {
    respond(500, ['ok' => false, 'error' => 'send_failed']);
}

respond(200, ['ok' => true]);
