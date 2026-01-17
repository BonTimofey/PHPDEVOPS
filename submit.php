<?php
// Параметры подключения к базе данных
$host = 'localhost';
$port = '5432';
$dbname = 'DEVOPS';
$user = 'postgres'; // замените на вашего пользователя БД
$password = '123'; // замените на ваш пароль

// Получение данных из формы
$name = $_POST['name'] ?? '';
$question1 = $_POST['question1'] ?? '';
$question2 = $_POST['question2'] ?? '';

// Проверка на пустые поля
if (empty($name) || empty($question1) || empty($question2)) {
    header('Location: index.html?error=empty');
    exit();
}

try {
    // Подключение к базе данных
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";
    $pdo = new PDO($dsn, $user, $password);
    
    // Установка режима ошибок
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Подготовка SQL запроса
    // Дата будет автоматически установлена как CURRENT_DATE
    $sql = "INSERT INTO quiz (name, question1, question2) VALUES (:name, :question1, :question2)";
    $stmt = $pdo->prepare($sql);
    
    // Привязка параметров
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':question1', $question1);
    $stmt->bindParam(':question2', $question2);
    
    // Выполнение запроса
    if ($stmt->execute()) {
        // Перенаправление на форму с сообщением об успехе
        header('Location: index.html?success=1');
    } else {
        header('Location: index.html?error=db');
    }
    
} catch (PDOException $e) {
    // В случае ошибки - перенаправление с сообщением об ошибке
    error_log("Database error: " . $e->getMessage());
    header('Location: index.html?error=db');
    exit();
}
?>