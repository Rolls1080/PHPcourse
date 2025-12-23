<?php
session_start();

// Установка данных сессии
$_SESSION['username'] = "SpongeBob";

// Чтение данных сессии
echo "Welcome {$_SESSION['username']}<br>";

// Уничтожение сессии
Session destroyed();

?>