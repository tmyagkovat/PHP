<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $uploadDir = 'uploads/';
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    $maxSize = 2 * 1024 * 1024; // 2MB

    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        die('Ошибка загрузки файла.');
    }

    $fileTmp = $_FILES['image']['tmp_name'];
    $fileName = basename($_FILES['image']['name']);
    $fileSize = $_FILES['image']['size'];
    $fileType = mime_content_type($fileTmp);

    // Проверка размера
    if ($fileSize > $maxSize) {
        die('Файл слишком большой! Максимальный размер - 2МВ.');
    }

    // Проверка типа
    if (!in_array($fileType, $allowedTypes)) {
        die('Недопустимый формат файла. Разрешены только JPEG, PNG, GIF.');
    }

    // Генерируем уникальное имя для файла
    $fileExt = pathinfo($fileName, PATHINFO_EXTENSION);
    $newFileName = uniqid('img_', true) . '.' . $fileExt;

    // Перемещаем загруженный файл
    if (move_uploaded_file($fileTmp, $uploadDir . $newFileName)) {
        echo "Файл успешно загружен!<br><a href='index.php'>Загрузить</a>";
    } else {
        die('Ошибка при сохранении файла.');
    }
}
?>

