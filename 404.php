<?php http_response_code(404); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Страница не найдена</title>
    <link rel="stylesheet" href="./css/normalize.css">
    <link rel="stylesheet" href="./css/landingPage.css">
    <link rel="stylesheet" href="./css/singers_songs.css">
    <link rel="stylesheet" href="./css/styles.css">
    <link rel="stylesheet" href="./css/add_song.css">
</head>
<body>
    <section class="header">
        <div class="container-black"><header><?php include('header.html'); ?></header></div>
    </section>
    <main class="sjimator-on-page">
        <div class="main-cell add-song-main">
            <div class="title-on-page">Страница не найдена</div>
            <div class="moderation-empty">
                Такой страницы нет или материал ещё не опубликован.
            </div>
            <a class="filter-songs-button error-page-link" href="index.php">На главную</a>
        </div>
    </main>
    <section class="footer">
        <div class="container-black"><div class="sjimator"><footer class="footer-align"><?php include('footer.html'); ?></footer></div></div>
    </section>
</body>
</html>
