<?php
// Basic mail handler
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: /pages/contact.php');
  exit;
}

// Honeypot
if (!empty($_POST['_hp'] ?? '')) {
  header('Location: /pages/contact.php?sent=1');
  exit;
}

function sanitize($value)
{
  return trim(filter_var($value ?? '', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
}

$firstname = sanitize($_POST['firstname'] ?? '');
$lastname  = sanitize($_POST['lastname'] ?? '');
$email     = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
$phone     = sanitize($_POST['phone'] ?? '');
$message   = sanitize($_POST['message'] ?? '');

if (!$firstname || !$lastname || !$email || !$message) {
  header('Location: /pages/contact.php?error=1');
  exit;
}

$to = 'contact@sami-constructions.com'; // TODO: replace with real recipient
$subject = 'Nouveau message - Formulaire de contact';
$body = "Prénom: {$firstname}\nNom: {$lastname}\nEmail: {$email}\nTéléphone: {$phone}\n\nMessage:\n{$message}\n";

$headers = [];
$headers[] = 'MIME-Version: 1.0';
$headers[] = 'Content-type: text/plain; charset=utf-8';
$headers[] = 'From: SAMI Constructions <no-reply@sami-constructions.com>';
$headers[] = 'Reply-To: ' . $email;

@mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, implode("\r\n", $headers));

header('Location: /pages/contact.php?sent=1');
exit;
