<?php
session_start();

// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$message = '';

// Обработка выбора стиля
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['style'])) {
    $style = $_POST['style'];
    setcookie('site_style', $style, time() + (86400 * 30), '/'); // 30 дней
    $message = 'Стиль успешно сохранен!';
    header('Location: setting.php?success=1');
    exit;
}

if (isset($_GET['success'])) {
    $message = 'Стиль успешно сохранен!';
}

$currentStyle = isset($_COOKIE['site_style']) ? $_COOKIE['site_style'] : 'style1';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Настройки оформления</title>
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
            max-width: 800px;
            margin: 50px auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            padding: 40px;
        }
        h1 {
            color: #333;
            margin-bottom: 30px;
        }
        .styles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .style-option {
            border: 3px solid #ddd;
            border-radius: 10px;
            padding: 20px;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
        }
        .style-option:hover {
            border-color: #667eea;
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .style-option.selected {
            border-color: #667eea;
            background: #f0f4ff;
        }
        .style-preview {
            width: 100%;
            height: 100px;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        .style1-preview {
            background: linear-gradient(135deg, #0f172a 0%, #111827 100%);
        }
        .style2-preview {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
        }
        .style3-preview {
            background: linear-gradient(135deg, #7c3aed 0%, #a855f7 100%);
        }
        .style-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }
        .style-desc {
            font-size: 14px;
            color: #666;
        }
        input[type="radio"] {
            display: none;
        }
        button {
            width: 100%;
            padding: 15px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }
        button:hover {
            background: #5568d3;
        }
        .message {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .success {
            background: #e8f5e9;
            color: #2e7d32;
            border-left: 4px solid #4CAF50;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #667eea;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Настройки оформления</h1>
        
        <?php if ($message): ?>
            <div class="message success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="styles-grid">
                <label class="style-option <?php echo $currentStyle == 'style1' ? 'selected' : ''; ?>">
                    <input type="radio" name="style" value="style1" <?php echo $currentStyle == 'style1' ? 'checked' : ''; ?>>
                    <div class="style-preview style1-preview"></div>
                    <div class="style-name">Темная тема</div>
                    <div class="style-desc">Классический темный дизайн</div>
                </label>
                
                <label class="style-option <?php echo $currentStyle == 'style2' ? 'selected' : ''; ?>">
                    <input type="radio" name="style" value="style2" <?php echo $currentStyle == 'style2' ? 'checked' : ''; ?>>
                    <div class="style-preview style2-preview"></div>
                    <div class="style-name">Синяя тема</div>
                    <div class="style-desc">Современный синий дизайн</div>
                </label>
                
                <label class="style-option <?php echo $currentStyle == 'style3' ? 'selected' : ''; ?>">
                    <input type="radio" name="style" value="style3" <?php echo $currentStyle == 'style3' ? 'checked' : ''; ?>>
                    <div class="style-preview style3-preview"></div>
                    <div class="style-name">Фиолетовая тема</div>
                    <div class="style-desc">Яркий фиолетовый дизайн</div>
                </label>
            </div>
            
            <button type="submit">Сохранить стиль</button>
        </form>
        
        <a href="a.php" class="back-link">← Вернуться на страницу A</a>
    </div>
    
    <script>
        document.querySelectorAll('.style-option').forEach(option => {
            option.addEventListener('click', function() {
                document.querySelectorAll('.style-option').forEach(opt => opt.classList.remove('selected'));
                this.classList.add('selected');
                this.querySelector('input[type="radio"]').checked = true;
            });
        });
    </script>
</body>
</html>

