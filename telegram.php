
<?php
$bot = getenv("TELEGRAM_BOT_TOKEN");
$update=json_decode(file_get_contents("php://input"),true);
$chat=$update["message"]["chat"]["id"];
file_get_contents("https://api.telegram.org/bot$bot/sendMessage?chat_id=$chat&text=Order received");
?>
