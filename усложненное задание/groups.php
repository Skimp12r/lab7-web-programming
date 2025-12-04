<?php
session_start();

// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Подключаем выбранный стиль
$style = isset($_COOKIE['site_style']) ? $_COOKIE['site_style'] : 'style1';

$groups = [];
$filter = isset($_GET['filter']) ? trim($_GET['filter']) : '';
$loaded = isset($_SESSION['groups_loaded']) ? $_SESSION['groups_loaded'] : false;

// Функция для чтения Excel файла (CSV формат)
function readExcelFile($filename) {
    $data = [];
    if (file_exists($filename)) {
        $handle = fopen($filename, 'r');
        if ($handle !== false) {
            // Пропускаем заголовок
            $header = fgetcsv($handle, 1000, ',');
            
            while (($row = fgetcsv($handle, 1000, ',')) !== false) {
                if (count($row) >= 3) {
                    $data[] = [
                        'id' => $row[0],
                        'name' => $row[1],
                        'surname' => $row[2],
                        'group' => isset($row[3]) ? $row[3] : ''
                    ];
                }
            }
            fclose($handle);
        }
    }
    return $data;
}

// Обработка загрузки данных по нажатию кнопки
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['load'])) {
    $excelFile = 'data/group.xls';
    $groups = readExcelFile($excelFile);
    $_SESSION['groups_data'] = $groups;
    $_SESSION['groups_loaded'] = true;
    $loaded = true;
} elseif (isset($_SESSION['groups_data'])) {
    // Используем сохраненные данные
    $groups = $_SESSION['groups_data'];
    $loaded = true;
}

// Фильтрация по имени
if (!empty($filter) && !empty($groups)) {
    $groups = array_filter($groups, function($student) use ($filter) {
        return stripos($student['name'], $filter) !== false || 
               stripos($student['surname'], $filter) !== false ||
               stripos($student['name'] . ' ' . $student['surname'], $filter) !== false;
    });
    // Восстанавливаем числовые индексы после фильтрации
    $groups = array_values($groups);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Список группы</title>
    <link rel="stylesheet" href="css/<?php echo htmlspecialchars($style); ?>.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
        }
        .header {
            margin-bottom: 30px;
        }
        .filter-form {
            background: var(--panel);
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid rgba(255,255,255,0.1);
        }
        .filter-form input {
            width: 100%;
            padding: 12px;
            border: 2px solid rgba(255,255,255,0.2);
            border-radius: 8px;
            background: rgba(255,255,255,0.1);
            color: var(--text);
            font-size: 16px;
        }
        .filter-form input:focus {
            outline: none;
            border-color: var(--accent);
        }
        .filter-form input::placeholder {
            color: var(--muted);
        }
        .filter-form button {
            margin-top: 10px;
            padding: 12px 24px;
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
        }
        .filter-form button:hover {
            opacity: 0.9;
        }
        .groups-table {
            width: 100%;
            border-collapse: collapse;
            background: var(--panel);
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,0.1);
        }
        .groups-table th {
            background: rgba(255,255,255,0.1);
            padding: 15px;
            text-align: left;
            color: var(--text);
            font-weight: 600;
        }
        .groups-table td {
            padding: 12px 15px;
            border-top: 1px solid rgba(255,255,255,0.1);
            color: var(--text);
        }
        .groups-table tr:hover {
            background: rgba(255,255,255,0.05);
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: var(--accent);
            text-decoration: none;
            padding: 10px 20px;
            background: var(--panel);
            border-radius: 8px;
        }
        .back-link:hover {
            background: rgba(255,255,255,0.1);
        }
        .no-results {
            text-align: center;
            padding: 40px;
            color: var(--muted);
        }
        .load-btn {
            margin-bottom: 20px;
            padding: 12px 24px;
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
        }
        .load-btn:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Список группы</h1>
        </div>
        
        <form method="POST" action="groups.php" style="margin-bottom: 20px;">
            <button type="submit" name="load" class="load-btn">Загрузить список группы</button>
        </form>
        
        <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['load'])): ?>
            <div style="background: rgba(16, 185, 129, 0.2); color: #10b981; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #10b981;">
                Список группы загружен! Найдено записей: <?php echo count($_SESSION['groups_data']); ?>
            </div>
        <?php endif; ?>
        
        <form method="GET" action="groups.php" class="filter-form">
            <input type="text" name="filter" placeholder="Поиск по имени или фамилии..." value="<?php echo htmlspecialchars($filter); ?>">
            <button type="submit">Найти</button>
            <?php if (!empty($filter)): ?>
                <a href="groups.php" style="color: var(--accent); text-decoration: none; margin-left: 10px;">Сбросить фильтр</a>
            <?php endif; ?>
        </form>
        
        <?php if (!$loaded): ?>
            <div class="no-results">
                <p>Нажмите кнопку "Загрузить список группы" для загрузки данных из файла.</p>
            </div>
        <?php elseif (empty($groups)): ?>
            <div class="no-results">
                <p>Студенты не найдены по заданному фильтру. Попробуйте изменить критерии поиска.</p>
            </div>
        <?php else: ?>
            <table class="groups-table">
                <thead>
                    <tr>
                        <th>№</th>
                        <th>Имя</th>
                        <th>Фамилия</th>
                        <th>Группа</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $counter = 1; foreach ($groups as $student): ?>
                        <tr>
                            <td><?php echo $counter++; ?></td>
                            <td><?php echo htmlspecialchars($student['name']); ?></td>
                            <td><?php echo htmlspecialchars($student['surname']); ?></td>
                            <td><?php echo htmlspecialchars($student['group']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
        
        <a href="a.php" class="back-link">← Вернуться на страницу A</a>
    </div>
</body>
</html>

