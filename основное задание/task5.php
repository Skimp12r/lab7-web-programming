<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Задание 5: Цикл for без тела</title>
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
        .code {
            background: #263238;
            color: #aed581;
            padding: 15px;
            border-radius: 5px;
            font-family: 'Courier New', monospace;
            margin: 20px 0;
        }
        .numbers {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 20px;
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
        <h1>Задание 5: Цикл for от 0 до 9 без тела</h1>
        
        <div class="code">
            <pre>for($i = 0; $i <= 9; print $i . ' ', $i++) {
    // здесь пусто
}</pre>
        </div>
        
        <?php
        echo '<div class="result">';
        echo '<h3>Результат выполнения:</h3>';
        echo '<div class="numbers">';
        
        for($i = 0; $i <= 9; print '<span class="number">' . $i . '</span>', $i++) {
            // здесь пусто
        }
        
        echo '</div>';
        echo '</div>';
        ?>
        
        <a href="index.php">← Вернуться к списку заданий</a>
    </div>
</body>
</html>

