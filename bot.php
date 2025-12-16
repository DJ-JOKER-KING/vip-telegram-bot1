<?php
$BOT_TOKEN = getenv("BOT_TOKEN");
$ADMIN_ID  = getenv("ADMIN_ID");

$update = json_decode(file_get_contents("php://input"), true);
if (!$update) exit;

$chat_id = $update["message"]["chat"]["id"] ?? null;
$text    = trim($update["message"]["text"] ?? "");

function sendMessage($chat_id, $text){
    global $BOT_TOKEN;
    file_get_contents(
        "https://api.telegram.org/bot{$BOT_TOKEN}/sendMessage?chat_id={$chat_id}&text=" . urlencode($text)
    );
}

if ($text === "/start") {
    sendMessage($chat_id, "✅ Bot is working!");
}
?>
