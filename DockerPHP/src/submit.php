<?php
$host = 'postgres'; 
$port = '5432';
$dbname = 'DEVOPS';
$user = 'postgres'; 
$password = 'difficultpassword123'; 

$name = $_POST['name'] ?? '';
$question1 = $_POST['question1'] ?? '';
$question2 = $_POST['question2'] ?? '';

if (empty($name) || empty($question1) || empty($question2)) {
    header('Location: index.php?error=empty');
    exit();
}

try {
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";
    $pdo = new PDO($dsn, $user, $password);
    
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $sql = "INSERT INTO quiz (name, question1, question2) VALUES (:name, :question1, :question2)";
    $stmt = $pdo->prepare($sql);
    
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':question1', $question1);
    $stmt->bindParam(':question2', $question2);
    
    if ($stmt->execute()) {
        header('Location: index.php?success=1');
    } else {
        header('Location: index.php?error=db');
    }
    
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    header('Location: index.php?error=db');
    exit();
}
?>