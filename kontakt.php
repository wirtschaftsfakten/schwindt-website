<?php
// Kontaktformular: nur POST, Honeypot + Mindestzeit, feste Empfängeradresse, Kundenadresse als Reply-To.
declare(strict_types=1);

const EMPFAENGER = 'christian.schwindt@gothaer.de';
const ABSENDER = 'website@christian-schwindt.de'; // PLATZHALTER: Adresse der eigenen Domain

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: kontakt', true, 303);
    exit;
}

function feld(string $name, int $max = 200): string {
    $wert = trim((string)($_POST[$name] ?? ''));
    $wert = str_replace(["\r", "\n", "%0a", "%0d"], ' ', $wert); // keine Header-Injection
    return mb_substr($wert, 0, $max);
}

$start = (int)($_POST['start'] ?? 0);
if (($_POST['website'] ?? '') !== '' || ($start > 0 && time() - $start < 3)) {
    header('Location: danke', true, 303); // Bot: still verwerfen
    exit;
}

$name = feld('name');
$email = feld('email');
$telefon = feld('telefon', 50);
$thema = feld('thema', 50);
$themen = ['Ruhestandsplanung', 'Vertragscheck', 'Versicherungen privat', 'Versicherungen für Betriebe', 'Schaden', 'Sonstiges'];
if (!in_array($thema, $themen, true)) {
    $thema = 'Sonstiges';
}
$nachricht = mb_substr(trim((string)($_POST['nachricht'] ?? '')), 0, 5000);

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $nachricht === '' || ($_POST['dsgvo'] ?? '') !== 'ja') {
    http_response_code(400);
    echo '<!doctype html><html lang="de"><meta charset="utf-8"><title>Angaben fehlen</title><p>Bitte Name, gültige E-Mail, Nachricht und die Datenschutz-Einwilligung angeben. <a href="kontakt">Zurück zum Formular</a></p></html>';
    exit;
}

$text = "Neue Anfrage über die Website\n\n"
      . "Name: $name\nE-Mail: $email\nTelefon: $telefon\nThema: $thema\n\n"
      . "Nachricht:\n$nachricht\n";
$kopf = [
    'From' => ABSENDER,
    'Reply-To' => $email,
    'Content-Type' => 'text/plain; charset=UTF-8',
];

$ok = mail(EMPFAENGER, '=?UTF-8?B?' . base64_encode("Website-Anfrage: $thema") . '?=', $text, $kopf);
if (!$ok) {
    http_response_code(500);
    echo '<!doctype html><html lang="de"><meta charset="utf-8"><title>Fehler</title><p>Die Nachricht konnte nicht gesendet werden. Bitte rufen Sie an: <a href="tel:+4982149708011">0821 49708011</a></p></html>';
    exit;
}
header('Location: danke', true, 303);
