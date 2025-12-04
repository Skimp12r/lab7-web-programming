<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Задание 11: Загрузка файлов</title>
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
        .upload-form {
            margin: 30px 0;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 5px;
            border: 2px dashed #4CAF50;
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
        input[type="file"] {
            width: 100%;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 5px;
            background: white;
            cursor: pointer;
        }
        button {
            padding: 12px 30px;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            background: #4CAF50;
            color: white;
            transition: background 0.3s;
        }
        button:hover {
            background: #45a049;
        }
        .result {
            background: #e8f5e9;
            padding: 20px;
            border-radius: 5px;
            margin-top: 20px;
        }
        .error {
            background: #ffebee;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
            color: #c62828;
            border-left: 4px solid #c62828;
        }
        .success {
            background: #e8f5e9;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
            color: #2e7d32;
            border-left: 4px solid #4CAF50;
        }
        .file-info {
            margin-top: 15px;
            padding: 10px;
            background: white;
            border-radius: 5px;
        }
        .file-info strong {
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
        <h1>Задание 11: Загрузка файлов на сервер</h1>
        
        <div class="upload-form">
            <form method="POST" enctype="multipart/form-data" action="">
                <div class="form-group">
                    <label for="file">Выберите файл для загрузки:</label>
                    <input type="file" id="file" name="file" required>
                </div>
                <button type="submit" name="upload">Загрузить файл</button>
            </form>
        </div>
        
        <?php
        $uploadDir = 'uploads/';
        
        // Создаем папку uploads, если её нет
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['file'])) {
            $file = $_FILES['file'];
            
            if ($file['error'] === UPLOAD_ERR_OK) {
                $fileName = $file['name'];
                $fileTmpName = $file['tmp_name'];
                $fileSize = $file['size'];
                $fileType = $file['type'];
                
                // Безопасное имя файла
                $safeFileName = basename($fileName);
                $targetPath = $uploadDir . $safeFileName;
                
                // Проверяем, существует ли файл с таким именем
                if (file_exists($targetPath)) {
                    $nameInfo = pathinfo($safeFileName);
                    $counter = 1;
                    do {
                        $safeFileName = $nameInfo['filename'] . '_' . $counter . '.' . $nameInfo['extension'];
                        $targetPath = $uploadDir . $safeFileName;
                        $counter++;
                    } while (file_exists($targetPath));
                }
                
                if (move_uploaded_file($fileTmpName, $targetPath)) {
                    echo '<div class="success">';
                    echo '<h3>✓ Файл успешно загружен!</h3>';
                    echo '<div class="file-info">';
                    echo '<p><strong>Имя файла:</strong> ' . htmlspecialchars($safeFileName) . '</p>';
                    echo '<p><strong>Размер:</strong> ' . number_format($fileSize / 1024, 2) . ' КБ</p>';
                    echo '<p><strong>Тип:</strong> ' . htmlspecialchars($fileType) . '</p>';
                    echo '<p><strong>Путь:</strong> ' . htmlspecialchars($targetPath) . '</p>';
                    echo '</div>';
                    echo '</div>';
                } else {
                    echo '<div class="error">';
                    echo '<h3>✗ Ошибка при загрузке файла!</h3>';
                    echo '<p>Не удалось переместить загруженный файл.</p>';
                    echo '</div>';
                }
            } else {
                echo '<div class="error">';
                echo '<h3>✗ Ошибка при загрузке файла!</h3>';
                $errorMessages = [
                    UPLOAD_ERR_INI_SIZE => 'Файл превышает максимальный размер, разрешенный в php.ini',
                    UPLOAD_ERR_FORM_SIZE => 'Файл превышает максимальный размер, указанный в форме',
                    UPLOAD_ERR_PARTIAL => 'Файл был загружен частично',
                    UPLOAD_ERR_NO_FILE => 'Файл не был загружен',
                    UPLOAD_ERR_NO_TMP_DIR => 'Отсутствует временная папка',
                    UPLOAD_ERR_CANT_WRITE => 'Не удалось записать файл на диск',
                    UPLOAD_ERR_EXTENSION => 'Загрузка файла была остановлена расширением PHP'
                ];
                $errorCode = $file['error'];
                echo '<p>' . (isset($errorMessages[$errorCode]) ? $errorMessages[$errorCode] : 'Неизвестная ошибка') . '</p>';
                echo '</div>';
            }
        }
        ?>
        
        <a href="index.php">← Вернуться к списку заданий</a>
    </div>
</body>
</html>

