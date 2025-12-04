<?php
session_start();

// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Сохраняем последнюю посещенную страницу
$_SESSION['last_page'] = 'b';

// Подключаем выбранный стиль
$style = isset($_COOKIE['site_style']) ? $_COOKIE['site_style'] : 'style1';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Интернет-магазин — Главная</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../Лаб2/Основное задание/assets/css/styles.css">
    <link rel="stylesheet" href="css/<?php echo htmlspecialchars($style); ?>.css">
</head>
<body>
    <header class="border-bottom bg-white">
        <nav class="navbar navbar-expand-lg container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="b.php">
                <img src="../../Лаб2/Основное задание/assets/img/logo.svg" alt="Логотип" width="36" height="36">
                <span class="fw-bold">Автомагазин</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="a.php">Страница A</a></li>
                    <li class="nav-item"><a class="nav-link active" href="b.php">Страница B</a></li>
                    <li class="nav-item"><a class="nav-link" href="groups.php">Группа</a></li>
                    <li class="nav-item"><a class="nav-link" href="setting.php">Настройки</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Выход</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main>
        <section class="py-5 bg-light border-bottom">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <h1 class="display-5 fw-bold mb-3">Автомагазин — запчасти и аксессуары</h1>
                        <p class="lead">Качественные автозапчасти, масла, шины и аксессуары для любых марок авто.</p>
                        <a href="#" class="btn btn-primary btn-lg">Перейти в каталог</a>
                    </div>
                    <div class="col-lg-6 text-center mt-4 mt-lg-0">
                        <img class="hero-image img-fluid hover-zoom rounded" src="../../Лаб2/Основное задание/фотки/моторное масло.png" alt="Изображение героя">
                    </div>
                </div>
            </div>
        </section>

        <section class="py-5">
            <div class="container">
                <h2 class="h3 mb-4">Популярные товары</h2>
                <div class="row g-4">
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="card h-100 product-card">
                            <img src="../../Лаб2/Основное задание/фотки/моторное масло.png" class="card-img-top product-thumb rotate-360-on-hover" alt="Масло моторное">
                            <div class="card-body d-flex flex-column">
                                <h3 class="h6 card-title">Масло моторное 5W-30</h3>
                                <p class="text-muted mb-2">Синтетика, API SN/CF.</p>
                                <div class="mt-auto d-flex align-items-center justify-content-between">
                                    <span class="fw-semibold">1 290 ₽</span>
                                    <button class="btn btn-sm btn-outline-primary add-to-cart" data-id="1">В корзину</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="card h-100 product-card">
                            <img src="../../Лаб2/Основное задание/фотки/щетки очистителя.jpg" class="card-img-top product-thumb rotate-on-hover" alt="Щётки стеклоочистителя">
                            <div class="card-body d-flex flex-column">
                                <h3 class="h6 card-title">Щётки стеклоочистителя</h3>
                                <p class="text-muted mb-2">Бескаркасные, комплект 2 шт.</p>
                                <div class="mt-auto d-flex align-items-center justify-content-between">
                                    <span class="fw-semibold">990 ₽</span>
                                    <button class="btn btn-sm btn-outline-primary add-to-cart" data-id="2">В корзину</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="card h-100 product-card">
                            <img src="../../Лаб2/Основное задание/фотки/акб.png" class="card-img-top product-thumb" alt="АКБ 60Ah">
                            <div class="card-body d-flex flex-column">
                                <h3 class="h6 card-title">АКБ 60Ah</h3>
                                <p class="text-muted mb-2">Обслуживаемый, гарантия 24 мес.</p>
                                <div class="mt-auto d-flex align-items-center justify-content-between">
                                    <span class="fw-semibold">6 990 ₽</span>
                                    <button class="btn btn-sm btn-outline-primary add-to-cart" data-id="3">В корзину</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="card h-100 product-card">
                            <img src="../../Лаб2/Основное задание/фотки/зимние шины шипованые.jpg" class="card-img-top product-thumb rotate-on-hover" alt="Зимние шины R16">
                            <div class="card-body d-flex flex-column">
                                <h3 class="h6 card-title">Зимние шины R16</h3>
                                <p class="text-muted mb-2">Шипованные, 205/55R16.</p>
                                <div class="mt-auto d-flex align-items-center justify-content-between">
                                    <span class="fw-semibold">7 490 ₽</span>
                                    <button class="btn btn-sm btn-outline-primary add-to-cart" data-id="4">В корзину</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="py-4 border-top mt-auto">
        <div class="container d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3">
            <span class="text-muted">&copy; <span id="year"></span> Автомагазин</span>
            <a href="#" class="link-secondary">Связаться с нами</a>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../Лаб2/Основное задание/assets/js/main.js"></script>
    <script>
        document.getElementById('year').textContent = new Date().getFullYear();
    </script>
</body>
</html>

