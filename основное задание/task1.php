<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Задание 1: Рекурсивное возведение в степень</title>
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
        <h1>Задание 1: Рекурсивное возведение в степень</h1>
        
        <?php
        function power($val, $pow) {
            if ($pow == 0) {
                return 1;
            }
            if ($pow < 0) {
                return 1 / power($val, -$pow);
            }
            return $val * power($val, $pow - 1);
        }
        
        // Примеры использования
        $examples = [
            [2, 3],
            [5, 4],
            [3, 0],
            [2, -2],
            [10, 2]
        ];
        
        echo '<div class="result">';
        echo '<h3>Примеры:</h3>';
        foreach ($examples as $example) {
            $val = $example[0];
            $pow = $example[1];
            $result = power($val, $pow);
            echo "<p><strong>$val<sup>$pow</sup> = $result</strong></p>";
        }
        echo '</div>';
        ?>
        
        <a href="index.php">← Вернуться к списку заданий</a>
    </div>
</body>
</html>

