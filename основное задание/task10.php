<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Задание 10: Калькулятор</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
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
            text-align: center;
        }
        .calculator {
            margin-top: 30px;
        }
        .form-group {
            margin: 15px 0;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: bold;
        }
        input[type="number"] {
            width: 100%;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            box-sizing: border-box;
        }
        input[type="number"]:focus {
            border-color: #4CAF50;
            outline: none;
        }
        .operations {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin: 20px 0;
        }
        button {
            padding: 15px;
            font-size: 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            background: #2196F3;
            color: white;
            transition: background 0.3s;
        }
        button:hover {
            background: #1976D2;
        }
        button[name="operation"][value="+"] {
            background: #4CAF50;
        }
        button[name="operation"][value="+"]:hover {
            background: #45a049;
        }
        button[name="operation"][value="-"] {
            background: #f44336;
        }
        button[name="operation"][value="-"]:hover {
            background: #da190b;
        }
        button[name="operation"][value="*"] {
            background: #FF9800;
        }
        button[name="operation"][value="*"]:hover {
            background: #e68900;
        }
        button[name="operation"][value="/"] {
            background: #9C27B0;
        }
        button[name="operation"][value="/"]:hover {
            background: #7b1fa2;
        }
        .result {
            background: #e8f5e9;
            padding: 20px;
            border-radius: 5px;
            margin-top: 20px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            color: #2e7d32;
        }
        .history {
            margin-top: 20px;
            padding: 15px;
            background: #f9f9f9;
            border-radius: 5px;
            border-left: 4px solid #2196F3;
        }
        .history-item {
            padding: 5px 0;
            color: #666;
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
        <h1>Калькулятор</h1>
        
        <div class="calculator">
            <form method="POST" action="">
                <div class="form-group">
                    <label for="num1">Первое число:</label>
                    <input type="number" id="num1" name="num1" step="any" 
                           value="<?php echo isset($_POST['num1']) ? htmlspecialchars($_POST['num1']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="num2">Второе число:</label>
                    <input type="number" id="num2" name="num2" step="any" 
                           value="<?php echo isset($_POST['num2']) ? htmlspecialchars($_POST['num2']) : ''; ?>" required>
                </div>
                
                <div class="operations">
                    <button type="submit" name="operation" value="+">+</button>
                    <button type="submit" name="operation" value="-">−</button>
                    <button type="submit" name="operation" value="*">×</button>
                    <button type="submit" name="operation" value="/">÷</button>
                </div>
            </form>
            
            <?php
            session_start();
            
            if (!isset($_SESSION['history'])) {
                $_SESSION['history'] = [];
            }
            
            if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['operation'])) {
                $num1 = floatval($_POST['num1']);
                $num2 = floatval($_POST['num2']);
                $operation = $_POST['operation'];
                $result = 0;
                $operationSymbol = '';
                
                switch ($operation) {
                    case '+':
                        $result = $num1 + $num2;
                        $operationSymbol = '+';
                        break;
                    case '-':
                        $result = $num1 - $num2;
                        $operationSymbol = '−';
                        break;
                    case '*':
                        $result = $num1 * $num2;
                        $operationSymbol = '×';
                        break;
                    case '/':
                        if ($num2 != 0) {
                            $result = $num1 / $num2;
                            $operationSymbol = '÷';
                        } else {
                            $result = 'Ошибка: деление на ноль!';
                            $operationSymbol = '÷';
                        }
                        break;
                }
                
                $historyItem = [
                    'num1' => $num1,
                    'num2' => $num2,
                    'operation' => $operationSymbol,
                    'result' => $result
                ];
                
                array_unshift($_SESSION['history'], $historyItem);
                if (count($_SESSION['history']) > 10) {
                    array_pop($_SESSION['history']);
                }
                
                echo '<div class="result">';
                echo htmlspecialchars($num1) . ' ' . $operationSymbol . ' ' . htmlspecialchars($num2) . ' = ' . htmlspecialchars($result);
                echo '</div>';
            }
            
            if (!empty($_SESSION['history'])) {
                echo '<div class="history">';
                echo '<h3>История вычислений:</h3>';
                foreach ($_SESSION['history'] as $item) {
                    echo '<div class="history-item">';
                    echo htmlspecialchars($item['num1']) . ' ' . $item['operation'] . ' ' . 
                         htmlspecialchars($item['num2']) . ' = ' . htmlspecialchars($item['result']);
                    echo '</div>';
                }
                echo '</div>';
            }
            ?>
        </div>
        
        <a href="index.php">← Вернуться к списку заданий</a>
    </div>
</body>
</html>

