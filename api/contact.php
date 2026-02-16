<?php
// Simple contact form handler for A-Construction 2024 ApS
// Works on PHP-enabled hosting. Configure recipient below.

$recipient = "info@a-construction2024.dk";
$subject_prefix = "[Website kontakt] ";

function fail($msg) {
  http_response_code(400);
  header("Content-Type: text/html; charset=UTF-8");
  echo "<!doctype html><html lang='da'><meta charset='utf-8'><title>Fejl</title><body style='font-family:system-ui; padding:24px'><h1>Der opstod en fejl</h1><p>$msg</p><p><a href='../kontakt.html'>Tilbage</a></p></body></html>";
  exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  fail("Ugyldig metode.");
}

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$message = trim($_POST["message"] ?? "");

if ($name === "" || $email === "" || $message === "") {
  fail("Udfyld venligst navn, e-mail og besked.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  fail("Ugyldig e-mailadresse.");
}

// Basic anti-header-injection
if (preg_match("/\r|\n/", $email)) {
  fail("Ugyldig e-mail.");
}

$subject = $subject_prefix . $name;
$body =
"Ny henvendelse fra hjemmesiden\n\n"
. "Navn: " . $name . "\n"
. "E-mail: " . $email . "\n"
. "Telefon: " . $phone . "\n\n"
. "Besked:\n" . $message . "\n\n"
. "—\nSendt: " . date("c") . "\n";

$headers = [];
$headers[] = "MIME-Version: 1.0";
$headers[] = "Content-Type: text/plain; charset=UTF-8";
$headers[] = "From: " . $recipient;
$headers[] = "Reply-To: " . $name . " <" . $email . ">";

$ok = mail($recipient, $subject, $body, implode("\r\n", $headers));

header("Content-Type: text/html; charset=UTF-8");
if ($ok) {
  echo "<!doctype html><html lang='da'><meta charset='utf-8'><title>Tak</title><body style='font-family:system-ui; padding:24px'><h1>Tak for din besked</h1><p>Vi vender tilbage hurtigst muligt.</p><p><a href='../index.html'>Til forsiden</a></p></body></html>";
} else {
  echo "<!doctype html><html lang='da'><meta charset='utf-8'><title>Fejl</title><body style='font-family:system-ui; padding:24px'><h1>Kunne ikke sende</h1><p>Der opstod desværre en fejl ved afsendelse. Prøv igen senere eller skriv direkte til <a href='mailto:info@a-construction2024.dk'>info@a-construction2024.dk</a>.</p><p><a href='../kontakt.html'>Tilbage</a></p></body></html>";
}
