<?php
session_start();

// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Сохраняем последнюю посещенную страницу
$_SESSION['last_page'] = 'a';

// Подключаем выбранный стиль
$style = isset($_COOKIE['site_style']) ? $_COOKIE['site_style'] : 'style1';
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Донецк — Главная</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/<?php echo htmlspecialchars($style); ?>.css">
</head>
<body>
    <a class="skip-link" href="#main">Перейти к содержимому</a>
    <header class="site-header" role="banner">
        <div class="branding">
            <a class="logo" href="a.php" aria-label="На главную">Донецк</a>
        </div>
        <nav class="site-nav" aria-label="Основная навигация">
            <ul>
                <li><a href="a.php" aria-current="page">Страница A</a></li>
                <li><a href="b.php">Страница B</a></li>
                <li><a href="groups.php">Группа</a></li>
                <li><a href="setting.php">Настройки</a></li>
                <li><a href="logout.php">Выход</a></li>
            </ul>
        </nav>
    </header>

    <main id="main" class="container" role="main">
        <section class="hero" aria-label="Общее описание">
            <div class="hero__content">
                <h1>Донецк — сердце промышленного региона</h1>
                <p><mark>Краткое описание</mark> города: экономический и культурный центр региона.</p>
                <p><time datetime="2025-09-25">25 сентября 2025</time></p>
                <div class="hero__meters">
                    <label>Развитие инфраструктуры
                        <meter min="0" max="100" value="75" optimum="85">75%</meter>
                    </label>
                    <label>Туристическая привлекательность
                        <progress max="100" value="40">40%</progress>
                    </label>
                </div>
            </div>
        </section>

        <section class="gallery" aria-label="Фотогалерея города">
            <h2>Фотографии</h2>
            <div class="gallery__grid">
                <figure>
                    <img src="../../Лаб1/Основное Задание/Фотки/площадь ленина.jpg" alt="Площадь Ленина">
                    <figcaption>Площадь Ленина</figcaption>
                </figure>
                <figure>
                    <img src="../../Лаб1/Основное Задание/Фотки/Парк.jpeg" alt="Парк">
                    <figcaption>Парк</figcaption>
                </figure>
                <figure>
                    <img src="../../Лаб1/Основное Задание/Фотки/Набережная.jpg" alt="Набережная">
                    <figcaption>Набережная</figcaption>
                </figure>
                <figure>
                    <img src="../../Лаб1/Основное Задание/Фотки/Театр.JPG" alt="Театр">
                    <figcaption>Театр</figcaption>
                </figure>
                <figure>
                    <img src="../../Лаб1/Основное Задание/Фотки/Золотое кольцо.jpg" alt="Золотое кольцо">
                    <figcaption>Золотое кольцо</figcaption>
                </figure>
                <figure>
                    <img src="../../Лаб1/Основное Задание/Фотки/Парк кованых фигур.jpg" alt="Парк кованых фигур">
                    <figcaption>Парк кованых фигур</figcaption>
                </figure>
                <figure>
                    <img src="../../Лаб1/Основное Задание/Фотки/Цирк космос.jpg" alt="Цирк Космос">
                    <figcaption>Цирк «Космос»</figcaption>
                </figure>
                <figure>
                    <img src="../../Лаб1/Основное Задание/Фотки/Площадь свободы.jpg" alt="Площадь Свободы">
                    <figcaption>Площадь Свободы</figcaption>
                </figure>
                <figure>
                    <img src="../../Лаб1/Основное Задание/Фотки/Донбасс Арена.jpg" alt="Донбасс Арена">
                    <figcaption>Донбасс Арена</figcaption>
                </figure>
                <figure>
                    <img src="../../Лаб1/Основное Задание/Фотки/Освободители Донбасса.jpg" alt="Монумент Освободители Донбасса">
                    <figcaption>Монумент «Освободители Донбасса»</figcaption>
                </figure>
            </div>
        </section>

        <section class="news" aria-label="Актуальные события">
            <h2>События</h2>
            <article class="news-item">
                <header>
                    <h3><a href="#" rel="bookmark">Городской фестиваль</a></h3>
                    <p><time datetime="2025-09-10">10.09.2025</time></p>
                </header>
                <p>Ежегодный фестиваль культуры, музыки и спорта.</p>
                <aside>Место проведения: центральный парк</aside>
                <details>
                    <summary>Подробнее</summary>
                    <p>Программа включает выставки, выступления и мастер‑классы.</p>
                </details>
            </article>
        </section>

        <aside class="note" aria-label="Примечание">
            <p>Это учебный сайт. Данные могут быть условными.</p>
        </aside>
    </main>

    <footer class="site-footer" role="contentinfo">
        <p>&copy; <span id="year"></span> Донецк — учебный проект.</p>
    </footer>

    <button class="to-top" type="button" aria-label="Вверх">↑</button>
    <script>
        document.getElementById('year').textContent = new Date().getFullYear();
        document.querySelector('.to-top').addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    </script>
</body>
</html>

