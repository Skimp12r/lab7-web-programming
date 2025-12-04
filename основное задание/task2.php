<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Задание 2: Время с правильными склонениями</title>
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
            font-size: 24px;
            text-align: center;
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
        <h1>Задание 2: Время с правильными склонениями</h1>
        
        <?php
        function getTimeWithDeclension() {
            $hours = (int)date('H');
            $minutes = (int)date('i');
            
            // Склонения для часов
            $hourWord = 'час';
            if ($hours == 1 || $hours == 21) {
                $hourWord = 'час';
            } elseif (($hours >= 2 && $hours <= 4) || ($hours >= 22 && $hours <= 23)) {
                $hourWord = 'часа';
            } else {
                $hourWord = 'часов';
            }
            
            // Склонения для минут
            $minuteWord = 'минута';
            $lastDigit = $minutes % 10;
            $lastTwoDigits = $minutes % 100;
            
            if ($lastTwoDigits >= 11 && $lastTwoDigits <= 14) {
                $minuteWord = 'минут';
            } elseif ($lastDigit == 1) {
                $minuteWord = 'минута';
            } elseif ($lastDigit >= 2 && $lastDigit <= 4) {
                $minuteWord = 'минуты';
            } else {
                $minuteWord = 'минут';
            }
            
            return "$hours $hourWord $minutes $minuteWord";
        }
        
        echo '<div class="result">';
        echo '<h3>Текущее время:</h3>';
        echo '<p><strong>' . getTimeWithDeclension() . '</strong></p>';
        echo '</div>';
        ?>
        
        <a href="index.php">← Вернуться к списку заданий</a>
    </div>
</body>
</html>

