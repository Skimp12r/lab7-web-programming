<?php
session_start();

// Если пользователь авторизован, перенаправляем на последнюю посещенную страницу или на 'a'
if (isset($_SESSION['user_id'])) {
    $lastPage = isset($_SESSION['last_page']) ? $_SESSION['last_page'] : 'a';
    header('Location: ' . $lastPage . '.php');
    exit;
}

// Если не авторизован, перенаправляем на страницу авторизации
header('Location: login.php');
exit;
?>
