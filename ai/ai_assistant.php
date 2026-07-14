<?php

header("Content-Type: application/json");

$message = trim($_POST["message"] ?? "");

if ($message == "") {
    echo json_encode([
        "reply" => "Please type your question."
    ]);
    exit;
}

$API_KEY = "AQ.Ab8RN6JYgJUlXAWBYRsO8LKn016r8JUwRMgTXnV8upAyk2AvCA";

$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash:generateContent?key=".$API_KEY;

$data = [
    "contents" => [
        [
            "parts" => [
                [
                    "text" => "You are Smart Mobile Store AI Assistant. Help customers professionally.\n\nCustomer: " . $message
                ]
            ]
        ]
    ]
];

$ch = curl_init($url);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

$response = curl_exec($ch);

if (curl_errno($ch)) {

    echo json_encode([
        "reply" => "cURL Error: " . curl_error($ch)
    ]);

    curl_close($ch);
    exit;
}

$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

$result = json_decode($response, true);

if ($httpCode != 200) {

    echo json_encode([
        "reply" => "Gemini API Error: " . ($result["error"]["message"] ?? "Unknown Error")
    ]);

    exit;
}

if (isset($result["error"])) {

    echo json_encode([
        "reply" => "Gemini API Error: " . $result["error"]["message"]
    ]);

    exit;
}

if (isset($result["candidates"][0]["content"]["parts"][0]["text"])) {

    echo json_encode([
        "reply" => $result["candidates"][0]["content"]["parts"][0]["text"]
    ]);

    exit;
}

echo json_encode([
    "reply" => "No response received from Gemini API."
]);
