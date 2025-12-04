<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Задание 6: Области и города</title>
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
        .region {
            margin: 15px 0;
            padding: 10px;
            border-left: 4px solid #4CAF50;
            background: #f1f8f4;
        }
        .region-name {
            font-weight: bold;
            color: #2e7d32;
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
        <h1>Задание 6: Области и города</h1>
        
        <?php
        $regions = [
            'Московская область' => ['Москва', 'Зеленоград', 'Клин'],
            'Ленинградская область' => ['Санкт-Петербург', 'Всеволожск', 'Павловск', 'Кронштадт'],
            'Рязанская область' => ['Рязань', 'Касимов', 'Сасово'],
            'Тульская область' => ['Тула', 'Новомосковск', 'Алексин'],
            'Калужская область' => ['Калуга', 'Обнинск', 'Малоярославец']
        ];
        
        echo '<div class="result">';
        echo '<h3>Список областей и городов:</h3>';
        
        foreach ($regions as $region => $cities) {
            echo '<div class="region">';
            echo '<span class="region-name">' . $region . ':</span> ' . implode(', ', $cities);
            echo '</div>';
        }
        
        echo '</div>';
        ?>
        
        <a href="index.php">← Вернуться к списку заданий</a>
    </div>
</body>
</html>

