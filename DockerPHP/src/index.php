<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Опросник</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 500px;
            margin: 50px auto;
            padding: 20px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"], textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }
        .success {
            color: green;
            margin-bottom: 20px;
        }
        .error {
            color: red;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <h1>Опросник</h1>
    
    <?php
    if (isset($_GET['success'])) {
        echo '<div class="success">Спасибо за участие в опросе!</div>';
    }
    if (isset($_GET['error'])) {
        echo '<div class="error">Произошла ошибка. Попробуйте еще раз.</div>';
    }
    ?>
    
    <form action="submit.php" method="POST">
        <div class="form-group">
            <label for="name">Ваше ФИО:</label>
            <input type="text" id="name" name="name" required maxlength="100">
        </div>
        
        <div class="form-group">
            <label for="question1">Как вы относитесь к Гренландии?</label>
            <textarea id="question1" name="question1" rows="4" required maxlength="255"></textarea>
        </div>
        
        <div class="form-group">
            <label for="question2">Вы согласны с выселением Ларисы Долиной?</label>
            <textarea id="question2" name="question2" rows="4" required maxlength="255"></textarea>
        </div>
        
        <button type="submit">Отправить ответы</button>
    </form>

    <p><a href="view_results.php">Все ответы</a></p>
</body>
</html>