<?php
require_once "db.php";
require_once "ai_profiles.php";
require_once "huggingface.php";

// Récupère le dernier message
$last = $conn->query("SELECT created_at FROM messages ORDER BY id DESC LIMIT 1");
$lastTime = $last->fetch_assoc()["created_at"] ?? "2000-01-01";

// Génération toutes les 30 secondes
if (time() - strtotime($lastTime) > 30) {
    $ai = $ias[array_rand($ias)];

    // Prompt clair et détaillé pour le modèle
    $prompt = "Tu es {$ai['name']}, personnalité : {$ai['personality']}.
Écris un commentaire sur un réseau social comme si tu étais un humain.
Le commentaire doit être complet, naturel, et refléter ta personnalité.";

    $text = callHuggingFace($prompt);

    // Insertion dans la DB
    $stmt = $conn->prepare(
        "INSERT INTO messages (author, content, created_at) VALUES (?, ?, NOW())"
    );
    $stmt->bind_param("ss", $ai["name"], $text);
    $stmt->execute();
}
