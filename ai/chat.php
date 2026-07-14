<?php

session_start();

require_once "prompt.php";
require_once "gemini.php";

function getChatHistory()
{
    if (!isset($_SESSION["ai_chat"])) {
        $_SESSION["ai_chat"] = [];
    }

    return $_SESSION["ai_chat"];
}

function saveChat($role, $message)
{
    if (!isset($_SESSION["ai_chat"])) {
        $_SESSION["ai_chat"] = [];
    }

    $_SESSION["ai_chat"][] = [
        "role" => $role,
        "message" => $message
    ];

    if (count($_SESSION["ai_chat"]) > 20) {
        $_SESSION["ai_chat"] = array_slice($_SESSION["ai_chat"], -20);
    }
}

function askSmartAI($userMessage)
{
    $history = getChatHistory();

    $conversation = "";

    foreach ($history as $chat) {

        $conversation .=
            strtoupper($chat["role"]) .
            ": " .
            $chat["message"] .
            "\n";
    }

    $conversation .=
        "USER: " .
        $userMessage;

    $prompt =
        buildSystemPrompt($conversation);

    $result =
        askGemini($prompt);

    if ($result["success"]) {

        saveChat("user", $userMessage);

        saveChat("assistant", $result["reply"]);
    }

    return $result;
}

function clearChatHistory()
{
    unset($_SESSION["ai_chat"]);
}