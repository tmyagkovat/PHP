<?php
session_start();

// Обрабатываем форму
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['username'])) {
    $_SESSION['username'] = htmlspecialchars($_POST['username']); // Сохраняем имя пользователя
}

// Обрабатываем запрос на отключение сессии
if (isset($_POST['logout'])) {
    session_unset(); // Очистить все переменные сессии
    session_destroy(); // Уничтожить сессию
    header("Location: session.php"); // Перенаправляем пользователя на страницу session.php
    exit();
}

// Проверяем, сохранено ли имя пользователя
if (isset($_SESSION['username'])) {
    echo "Ваше имя: " . $_SESSION['username'] . "<br>";
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Форма POST</title>
</head>
<body>

    <p> [Форма для ввода имени] </p>
    <form method="post" action="">
        <label for="username">Введите ваше имя:</label>
        <input type="text" id="username" name="username">
        <input type="submit" value="Сохранить">
    </form>

    <!-- Кнопка для отключения сессии -->
    <form method="post" action="">
        <input type="submit" name="logout" value="Отключить сессию">
    </form>

</body>
</html>
