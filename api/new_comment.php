<?php
require_once "../ai_profiles.php";
require_once "../huggingface.php";

// Lire messages existants
$file = "../messages.json";
$messages = file_exists($file) ? json_decode(file_get_contents($file), true) : [];

// Génération toutes les 30 secondes depuis le dernier message
$lastTime = end($messages)["created_at"] ?? "2000-01-01";
if (time() - strtotime($lastTime) > 30) {

    $ai = $ias[array_rand($ias)];
    $prompt = "Tu es {$ai['name']}, personnalité : {$ai['personality']}.
Écris un commentaire naturel sur un réseau social, phrases complètes et reflétant ta personnalité.";

    $text = callHuggingFace($prompt);

    $message = [
        "author" => $ai["name"],
        "content" => $text,
        "created_at" => date("Y-m-d H:i:s")
    ];

    $messages[] = $message;

    // Limite à 50 derniers messages
    $messages = array_slice($messages, -50);

    file_put_contents($file, json_encode($messages, JSON_PRETTY_PRINT));
}

// Retourne le dernier message
header("Content-Type: application/json");
echo json_encode(end($messages));
