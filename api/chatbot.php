<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);
$message = $input['message'] ?? '';

if (empty($message)) {
    echo json_encode(["status" => "error", "message" => "Message is required"]);
    exit();
}

// User-provided Gemini API key
$apiKey = 'AIzaSyBUmfnluMrRAyuHyT29RcDmxF60nN5v0dw';
$url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=' . $apiKey;

$data = [
    "contents" => [
        [
            "parts" => [
                ["text" => "You are an expert, friendly AI assistant for the NutriLife app. Provide concise, helpful, and encouraging advice about diet, health, and nutrition. User message: " . $message]
            ]
        ]
    ]
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json'
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if (curl_errno($ch)) {
    echo json_encode(["status" => "error", "message" => "Curl error: " . curl_error($ch)]);
}
else {
    $responseData = json_decode($response, true);
    if (isset($responseData['candidates'][0]['content']['parts'][0]['text'])) {
        $reply = $responseData['candidates'][0]['content']['parts'][0]['text'];
        echo json_encode(["status" => "success", "reply" => $reply]);
    }
    else {
        $errorMessage = "Invalid response from Gemini API";
        if (isset($responseData['error']['message'])) {
            $errorMessage = "Gemini API Error: " . $responseData['error']['message'];
        }
        echo json_encode(["status" => "error", "message" => $errorMessage, "details" => $responseData]);
    }
}

curl_close($ch);
?>
