<?php
// Подключение к базе данных
require '../base/db.php';

// Проверка соединения
if ($conn->connect_error) {
    die("Ошибка подключения: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $target_dir = "uploads/"; // Папка для загрузки изображений
    $target_file = $target_dir . basename($_FILES["product_image"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    

    // Проверка, существует ли файл
    if (file_exists($target_file)) {
        echo "Файл уже существует.";
        $uploadOk = 0;
    }

    // Проверка размера файла (например, до 5 МБ)
    if ($_FILES["product_image"]["size"] > 5000000) {
        echo "Файл слишком большой.";
        $uploadOk = 0;
    }

    // Разрешенные форматы файлов
    if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
        echo "Разрешены только JPG, JPEG, PNG и GIF файлы.";
        $uploadOk = 0;
    }

    // Если все проверки пройдены, загружаем файл
    if ($uploadOk == 1) {
        if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_file)) {
            echo "Файл " . basename($_FILES["product_image"]["name"]) . " был загружен.";

            // Сохраняем путь к изображению в базу данных
            $image_path = $target_file;
            $name = "Название товара"; // Замените на реальное название
            $description = "Описание товара"; // Замените на реальное описание
            $price = 100.00; // Замените на реальную цену
            $quantity = 10; // Замените на реальное количество
            $created_at = date("Y-m-d H:i:s"); // Текущая дата и время

            // SQL-запрос для добавления товара в базу данных
            $sql = "INSERT INTO products (name, description, price, quantity, image, created_at) 
                    VALUES ('$name', '$description', $price, $quantity, '$image_path', '$created_at')";

            if ($conn->query($sql) === TRUE) {
                echo "Товар успешно добавлен.";
            } else {
                echo "Ошибка: " . $sql . "<br>" . $conn->error;
            }
        } else {
            echo "Ошибка при загрузке файла.";
        }
    }
}


?>