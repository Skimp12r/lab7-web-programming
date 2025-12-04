<?php
// Настройки
$uploadDir = 'images/original/';
$thumbDir = 'images/thumbs/';
$maxFileSize = 5 * 1024 * 1024; // 5 МБ
$allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
$thumbWidth = 200; // Ширина миниатюры

// Создаем папки, если их нет
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}
if (!file_exists($thumbDir)) {
    mkdir($thumbDir, 0777, true);
}

$message = '';
$error = '';

// Обработка загрузки файла
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['image'])) {
    $file = $_FILES['image'];
    
    // Проверка на ошибки загрузки
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = 'Ошибка при загрузке файла. Код ошибки: ' . $file['error'];
    } else {
        // Проверка типа файла
        $fileType = $file['type'];
        if (!in_array($fileType, $allowedTypes)) {
            $error = 'Недопустимый тип файла. Разрешены только изображения (JPEG, PNG, GIF).';
        }
        // Проверка размера файла
        elseif ($file['size'] > $maxFileSize) {
            $error = 'Файл слишком большой. Максимальный размер: 5 МБ.';
        } else {
            // Генерируем уникальное имя файла
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '_' . time() . '.' . $extension;
            $originalPath = $uploadDir . $filename;
            $thumbPath = $thumbDir . 'thumb_' . $filename;
            
            // Перемещаем загруженный файл
            if (move_uploaded_file($file['tmp_name'], $originalPath)) {
                // Создаем миниатюру
                if (createThumbnail($originalPath, $thumbPath, $thumbWidth, $fileType)) {
                    $message = 'Изображение успешно загружено и миниатюра создана!';
                } else {
                    // Если GD не установлен, все равно сохраняем файл
                    if (!function_exists('imagecreatetruecolor')) {
                        $message = 'Изображение загружено! Внимание: расширение GD не установлено, миниатюры не создаются.';
                    } else {
                        $error = 'Изображение загружено, но не удалось создать миниатюру.';
                    }
                }
            } else {
                $error = 'Не удалось сохранить файл на сервер.';
            }
        }
    }
}

// Функция создания миниатюры
function createThumbnail($source, $destination, $maxWidth, $mimeType) {
    // Проверяем наличие GD расширения
    if (!function_exists('imagecreatetruecolor')) {
        return false;
    }
    
    // Получаем размеры исходного изображения
    list($width, $height) = getimagesize($source);
    
    if (!$width || !$height) {
        return false;
    }
    
    // Вычисляем размеры миниатюры
    $ratio = $width / $height;
    $newWidth = $maxWidth;
    $newHeight = $maxWidth / $ratio;
    
    // Создаем новое изображение для миниатюры
    $thumb = imagecreatetruecolor($newWidth, $newHeight);
    
    // Загружаем исходное изображение в зависимости от типа
    switch ($mimeType) {
        case 'image/jpeg':
        case 'image/jpg':
            $sourceImage = imagecreatefromjpeg($source);
            break;
        case 'image/png':
            $sourceImage = imagecreatefrompng($source);
            // Сохраняем прозрачность для PNG
            imagealphablending($thumb, false);
            imagesavealpha($thumb, true);
            break;
        case 'image/gif':
            $sourceImage = imagecreatefromgif($source);
            break;
        default:
            return false;
    }
    
    if (!$sourceImage) {
        return false;
    }
    
    // Масштабируем изображение
    imagecopyresampled($thumb, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
    
    // Сохраняем миниатюру в зависимости от типа
    $result = false;
    switch ($mimeType) {
        case 'image/jpeg':
        case 'image/jpg':
            $result = imagejpeg($thumb, $destination, 85);
            break;
        case 'image/png':
            $result = imagepng($thumb, $destination, 8);
            break;
        case 'image/gif':
            $result = imagegif($thumb, $destination);
            break;
    }
    
    // Освобождаем память
    imagedestroy($thumb);
    imagedestroy($sourceImage);
    
    return $result;
}

// Получаем список всех изображений
function getImages($dir) {
    $images = [];
    if (is_dir($dir)) {
        $files = scandir($dir);
        foreach ($files as $file) {
            if ($file != '.' && $file != '..' && preg_match('/\.(jpg|jpeg|png|gif)$/i', $file)) {
                $images[] = $file;
            }
        }
    }
    return $images;
}

$originalImages = getImages($uploadDir);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Галерея фотографий</title>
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
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            padding: 40px;
        }
        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
        }
        .upload-section {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 40px;
            border: 2px dashed #667eea;
        }
        .upload-section h2 {
            color: #333;
            margin-bottom: 20px;
            font-size: 24px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
        }
        input[type="file"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            background: white;
            cursor: pointer;
        }
        input[type="file"]:focus {
            outline: none;
            border-color: #667eea;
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
        .error {
            background: #ffebee;
            color: #c62828;
            border-left: 4px solid #c62828;
        }
        .info {
            background: #e3f2fd;
            color: #1976d2;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        .gallery-item {
            position: relative;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            background: #f5f5f5;
        }
        .gallery-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.2);
        }
        .gallery-item img {
            width: 100%;
            max-width: 200px;
            height: auto;
            display: block;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Галерея фотографий</h1>
        
        <div class="upload-section">
            <h2>Загрузить новое изображение</h2>
            
            <?php if ($message): ?>
                <div class="message success"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="message error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data" action="">
                <div class="form-group">
                    <label for="image">Выберите изображение:</label>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/jpg,image/png,image/gif" required>
                </div>
                <button type="submit">Загрузить изображение</button>
            </form>
        </div>
        
        <div class="gallery-section">
            <h2 style="color: #333; margin-bottom: 20px;">
                Загруженные изображения (<?php echo count($originalImages); ?>)
            </h2>
            
            <?php if (!empty($originalImages)): ?>
                <div class="gallery">
                    <?php foreach ($originalImages as $image): ?>
                        <?php
                        $thumbFile = 'thumb_' . $image;
                        $originalPath = $uploadDir . $image;
                        $thumbPath = $thumbDir . $thumbFile;
                        
                        // Используем миниатюру, если она существует, иначе оригинал
                        $displayPath = (file_exists($thumbPath)) ? $thumbPath : $originalPath;
                        ?>
                        <div class="gallery-item">
                            <a href="<?php echo htmlspecialchars($originalPath); ?>" target="_blank">
                                <img src="<?php echo htmlspecialchars($displayPath); ?>" 
                                     alt="<?php echo htmlspecialchars($image); ?>"
                                     style="width: 100%; max-width: 200px;">
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
