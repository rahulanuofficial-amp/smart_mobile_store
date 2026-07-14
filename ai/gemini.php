<?php

require_once "../config/config.php";

function askGemini($prompt)
{
    $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash:generateContent";

    $payload = [

        "contents" => [

            [

                "parts" => [

                    [

                        "text" => $prompt

                    ]

                ]

            ]

        ],

        "generationConfig" => [

            "temperature" => 0.7,
            "topK" => 40,
            "topP" => 0.95,
            "maxOutputTokens" => 1024

        ]

    ];

    $ch = curl_init($url);

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    curl_setopt($ch, CURLOPT_POST, true);

    curl_setopt($ch, CURLOPT_HTTPHEADER, [

        "Content-Type: application/json",
        "x-goog-api-key: " . GEMINI_API_KEY

    ]);

    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

    $response = curl_exec($ch);

    if (curl_errno($ch)) {

        curl_close($ch);

        return [
            "success" => false,
            "reply" => "Unable to connect to Gemini AI."
        ];

    }

    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    curl_close($ch);

    $result = json_decode($response, true);

    if ($httpCode != 200) {

        return [

            "success" => false,

            "reply" => $result["error"]["message"] ?? "Gemini API Error"

        ];

    }

    if (
        isset($result["candidates"][0]["content"]["parts"][0]["text"])
    ) {

        return [

            "success" => true,

            "reply" => trim(
                $result["candidates"][0]["content"]["parts"][0]["text"]
            )

        ];

    }

    if (isset($result["error"]["message"])) {

        return [

            "success" => false,

            "reply" => $result["error"]["message"]

        ];

    }

    return [

        "success" => false,

        "reply" => "No response received from Gemini."

    ];

}