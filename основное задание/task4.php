<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Задание 4: Числа от 0 до 10 с описанием</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
        }
        .result {
            background: #e8f5e9;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }
        .number-item {
            padding: 8px;
            margin: 5px 0;
            border-left: 4px solid #4CAF50;
            background: #f1f8f4;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            color: #2196F3;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Задание 4: Числа от 0 до 10 с описанием</h1>
        
        <?php
        echo '<div class="result">';
        echo '<h3>Результат:</h3>';
        
        $i = 0;
        do {
            $description = '';
            if ($i == 0) {
                $description = 'это ноль';
            } elseif ($i % 2 == 0) {
                $description = 'четное число';
            } else {
                $description = 'нечетное число';
            }
            
            echo '<div class="number-item"><strong>' . $i . '</strong> – ' . $description . '</div>';
            $i++;
        } while ($i <= 10);
        
        echo '</div>';
        ?>
        
        <a href="index.php">← Вернуться к списку заданий</a>
    </div>
</body>
</html>

