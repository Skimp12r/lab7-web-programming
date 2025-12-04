<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Задание 3: Числа, делящиеся на 3</title>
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
        .numbers {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .number {
            background: #4CAF50;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            font-weight: bold;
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
        <h1>Задание 3: Числа от 0 до 100, делящиеся на 3</h1>
        
        <?php
        echo '<div class="result">';
        echo '<h3>Числа, делящиеся на 3 без остатка:</h3>';
        echo '<div class="numbers">';
        
        $i = 0;
        while ($i <= 100) {
            if ($i % 3 == 0) {
                echo '<span class="number">' . $i . '</span>';
            }
            $i++;
        }
        
        echo '</div>';
        echo '</div>';
        ?>
        
        <a href="index.php">← Вернуться к списку заданий</a>
    </div>
</body>
</html>

