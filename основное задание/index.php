<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Основное задание - Лабораторная работа №7</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            text-align: center;
        }
        .header h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }
        .header p {
            font-size: 18px;
            opacity: 0.9;
        }
        .content {
            padding: 40px;
        }
        .tasks-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        .task-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 25px;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            text-decoration: none;
            color: inherit;
            display: block;
        }
        .task-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            border-color: #667eea;
        }
        .task-number {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 18px;
            margin-bottom: 15px;
        }
        .task-title {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            line-height: 1.4;
        }
        .back-link {
            display: inline-block;
            margin-top: 30px;
            padding: 12px 25px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .back-link:hover {
            background: #5568d3;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Основное задание</h1>
            <p>Лабораторная работа №7 - PHP основы</p>
        </div>
        <div class="content">
            <h2>Список заданий:</h2>
            <div class="tasks-grid">
                <a href="task1.php" class="task-card">
                    <div class="task-number">1</div>
                    <div class="task-title">Рекурсивное возведение в степень</div>
                </a>
                <a href="task2.php" class="task-card">
                    <div class="task-number">2</div>
                    <div class="task-title">Время с правильными склонениями</div>
                </a>
                <a href="task3.php" class="task-card">
                    <div class="task-number">3</div>
                    <div class="task-title">Числа, делящиеся на 3</div>
                </a>
                <a href="task4.php" class="task-card">
                    <div class="task-number">4</div>
                    <div class="task-title">Числа от 0 до 10 с описанием</div>
                </a>
                <a href="task5.php" class="task-card">
                    <div class="task-number">5</div>
                    <div class="task-title">Цикл for без тела</div>
                </a>
                <a href="task6.php" class="task-card">
                    <div class="task-number">6</div>
                    <div class="task-title">Области и города</div>
                </a>
                <a href="task7.php" class="task-card">
                    <div class="task-number">7</div>
                    <div class="task-title">Города на букву "К"</div>
                </a>
                <a href="task8.php" class="task-card">
                    <div class="task-number">8</div>
                    <div class="task-title">Функция транслитерации</div>
                </a>
                <a href="task9.php" class="task-card">
                    <div class="task-number">9</div>
                    <div class="task-title">Транслитерация с подчеркиваниями</div>
                </a>
                <a href="task10.php" class="task-card">
                    <div class="task-number">10</div>
                    <div class="task-title">Калькулятор</div>
                </a>
                <a href="task11.php" class="task-card">
                    <div class="task-number">11</div>
                    <div class="task-title">Загрузка файлов</div>
                </a>
            </div>
        </div>
    </div>
</body>
</html>

