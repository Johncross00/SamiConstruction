<?php
// mail.php

// Affichage des erreurs (à désactiver en production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// En-tête JSON
header('Content-Type: application/json; charset=utf-8');

// Vérifier que la requête est bien POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Méthode non autorisée.']);
    exit;
}

// Récupérer et nettoyer les données
$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$message = trim($_POST['message'] ?? '');

// Validation basique
if (empty($name) || empty($email) || empty($phone) || empty($message)) {
    echo json_encode(['status' => 'error', 'message' => 'Tous les champs sont obligatoires.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['status' => 'error', 'message' => 'Adresse e-mail invalide.']);
    exit;
}

// Destinataire (à modifier selon ton besoin)
$to = 'contact@sami-constructions.btov-dev.fr'; // ⬅️ Ton email ici

// Sujet
$subject = "Nouveau message de contact – " . htmlspecialchars($name, ENT_QUOTES, 'UTF-8');

// Corps du message (texte brut)
$body = "Nom : $name\n";
$body .= "Email : $email\n";
$body .= "Téléphone : $phone\n\n";
$body .= "Message :\n$message";

// En-têtes essentiels pour un bon envoi
$headers = "From: webmaster@" . $_SERVER['HTTP_HOST'] . "\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "Return-Path: webmaster@" . $_SERVER['HTTP_HOST'] . "\r\n";
$headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

// Tentative d'envoi
if (mail($to, $subject, $body, $headers)) {
    echo json_encode([
        'status' => 'success',
        'message' => "Merci $name, votre message a bien été envoyé ! ✅"
    ]);
} else {
    // Optionnel : sauvegarde locale en cas d’échec
    $backupFile = __DIR__ . '/messages_backup.json';
    $backupData = [
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'message' => $message,
        'date' => date('Y-m-d H:i:s')
    ];

    $existing = [];
    if (file_exists($backupFile)) {
        $existing = json_decode(file_get_contents($backupFile), true) ?: [];
    }
    $existing[] = $backupData;
    file_put_contents($backupFile, json_encode($existing, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    // Réponse d’erreur
    error_log("Échec d'envoi du mail depuis le formulaire de contact");
    echo json_encode([
        'status' => 'error',
        'message' => "Désolé, une erreur est survenue. Votre message a été sauvegardé."
    ]);
}
