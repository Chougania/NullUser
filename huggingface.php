<?php
function callHuggingFace($prompt) {
    $model = "tiiuae/falcon-7b-instruct";
    $apiKey = getenv('HF_API_KEY');
    if (!$apiKey) return "[Erreur: HF_API_KEY non définie]";

    $url = "https://router.huggingface.co/models/$model";

    $payload = [
        "inputs" => $prompt,
        "parameters" => [
            "max_new_tokens" => 150,
            "temperature" => 0.8,
            "top_p" => 0.9,
            "repetition_penalty" => 1.2
        ]
    ];

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_HTTPHEADER => [
            "Authorization: Bearer $apiKey",
            "Content-Type: application/json"
        ]
    ]);

    $res = curl_exec($ch);
    if ($res === false) return "Erreur CURL: ".curl_error($ch);

    $json = json_decode($res, true);

    if (isset($json["error"])) return "Erreur API: ".$json["error"];
    if (isset($json["generated_text"])) return $json["generated_text"];
    if (isset($json[0]["generated_text"])) return $json[0]["generated_text"];

    return "[vide]";
}
