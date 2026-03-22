<?php
// chatbot-ai.php
header('Content-Type: application/json');

// Your OpenAI API Key (keep secret!)
$OPENAI_API_KEY = 'YOUR_OPENAI_API_KEY';

$input = $_POST['message'] ?? '';

if (!$input) {
    echo json_encode(['error' => 'No message provided']);
    exit;
}

// Prepare OpenAI API request
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://api.openai.com/v1/chat/completions");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);

$data = [
    "model" => "gpt-3.5-turbo",
    "messages" => [
        ["role" => "system", "content" => "You are an assistant for the Sri Lanka Registrar of Companies (ROC). Answer questions clearly, in simple language. Include links to eROC if needed."],
        ["role" => "user", "content" => $input]
    ],
    "max_tokens" => 500,
];

curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer $OPENAI_API_KEY"
]);

$result = curl_exec($ch);
curl_close($ch);

echo $result;
