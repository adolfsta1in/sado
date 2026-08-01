<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/csrf.php';

$configuredToken = getenv('SADO_ADMIN_TOKEN');
if ($configuredToken === false || $configuredToken === '') {
    $configuredToken = isset($admin_token) ? (string)$admin_token : '';
}

$errors = [];
$message = '';
$isAuthenticated = !empty($_SESSION['sado_admin_authenticated']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_is_valid(isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '')) {
        $errors[] = 'Сессия устарела. Обновите страницу и повторите действие.';
    } elseif (isset($_POST['action']) && $_POST['action'] === 'login') {
        $providedToken = isset($_POST['admin_token']) ? (string)$_POST['admin_token'] : '';
        if ($configuredToken !== '' && hash_equals($configuredToken, $providedToken)) {
            session_regenerate_id(true);
            $_SESSION['sado_admin_authenticated'] = true;
            header('Location: moderate_songs.php');
            exit;
        }
        $errors[] = 'Неверный токен администратора.';
    } elseif ($isAuthenticated && isset($_POST['action']) && $_POST['action'] === 'logout') {
        unset($_SESSION['sado_admin_authenticated']);
        header('Location: moderate_songs.php');
        exit;
    } elseif ($isAuthenticated && isset($_POST['action'], $_POST['song_id'])) {
        $songId = (int)$_POST['song_id'];
        $action = (string)$_POST['action'];
        $link = db_connect();

        if (!db_has_column($link, 'songs', 'status')) {
            $errors[] = 'Сначала примените миграцию schema_updates.sql.';
        } elseif (in_array($action, ['approve', 'reject'], true)) {
            mysqli_begin_transaction($link);
            $status = $action === 'approve' ? 'approved' : 'rejected';
            $stmt = mysqli_prepare($link, "UPDATE songs SET status = ? WHERE id = ? AND status IN ('pending', 'rejected')");
            mysqli_stmt_bind_param($stmt, 'si', $status, $songId);
            $saved = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            if ($action === 'approve' && db_has_column($link, 'singers', 'status')) {
                $stmt = mysqli_prepare($link, "UPDATE singers INNER JOIN songs ON songs.id_singers = singers.id SET singers.status = 'approved' WHERE songs.id = ?");
                mysqli_stmt_bind_param($stmt, 'i', $songId);
                $saved = mysqli_stmt_execute($stmt) && $saved;
                mysqli_stmt_close($stmt);
            }
            if ($saved) {
                mysqli_commit($link);
                $message = $action === 'approve' ? 'Песня опубликована.' : 'Песня отклонена.';
            } else {
                mysqli_rollback($link);
                $errors[] = 'Не удалось изменить статус песни.';
            }
        } elseif ($action === 'delete') {
            $singerId = 0;
            $stmt = mysqli_prepare($link, 'SELECT id_singers FROM songs WHERE id = ?');
            mysqli_stmt_bind_param($stmt, 'i', $songId);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result($stmt, $singerId);
            mysqli_stmt_fetch($stmt);
            mysqli_stmt_close($stmt);

            $stmt = mysqli_prepare($link, "DELETE FROM songs WHERE id = ? AND status IN ('pending', 'rejected')");
            mysqli_stmt_bind_param($stmt, 'i', $songId);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            if ($singerId && db_has_column($link, 'singers', 'status')) {
                $stmt = mysqli_prepare($link, "DELETE FROM singers WHERE id = ? AND status = 'pending' AND NOT EXISTS (SELECT 1 FROM songs WHERE songs.id_singers = singers.id)");
                mysqli_stmt_bind_param($stmt, 'i', $singerId);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
            $message = 'Заявка удалена.';
        } else {
            $errors[] = 'Неизвестное действие.';
        }

        mysqli_close($link);
    }
}

$songs = [];
$hasModerationSchema = false;
if ($isAuthenticated) {
    $link = db_connect();
    $hasModerationSchema = db_has_column($link, 'songs', 'status');

    if ($hasModerationSchema) {
        $query = "SELECT songs.id, songs.name, songs.status, singers.name AS singer_name,
                         songs.ru_chords, songs.tj_chords, songs.en_chords, songs.fr_chords,
                         songs.sh_chords, songs.isk_chords, songs.cyr_chords, songs.lat_chords
                  FROM songs
                  LEFT JOIN singers ON singers.id = songs.id_singers
                  WHERE songs.status IN ('pending', 'rejected')
                  ORDER BY songs.id DESC";
        $result = mysqli_query($link, $query);
        while ($result && $row = mysqli_fetch_assoc($result)) {
            $songs[] = $row;
        }
    }

    mysqli_close($link);
}

function moderation_song_text($song) {
    $fields = ['tj_chords', 'ru_chords', 'en_chords', 'fr_chords', 'sh_chords', 'isk_chords', 'cyr_chords', 'lat_chords'];
    foreach ($fields as $field) {
        if (!empty($song[$field])) {
            return trim(html_entity_decode(strip_tags($song[$field]), ENT_QUOTES, 'UTF-8'));
        }
    }
    return '';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Модерация песен</title>
    <link rel="stylesheet" href="./css/normalize.css">
    <link rel="stylesheet" href="./css/landingPage.css">
    <link rel="stylesheet" href="./css/singers_songs.css">
    <link rel="stylesheet" href="./css/styles.css">
    <link rel="stylesheet" href="./css/add_song.css">
</head>
<body>
    <section class="header">
        <div class="container-black">
            <header><?php include('header.html'); ?></header>
        </div>
    </section>

    <main class="sjimator-on-page">
        <div class="main-cell add-song-main moderation-main">
            <div class="title-on-page">Модерация песен</div>

            <?php if ($message !== '') { ?>
                <div class="add-song-message add-song-message-success"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php } ?>
            <?php if ($errors) { ?>
                <div class="add-song-message add-song-message-error">
                    <?php foreach ($errors as $error) { ?><div><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div><?php } ?>
                </div>
            <?php } ?>

            <?php if ($configuredToken === '') { ?>
                <div class="add-song-message add-song-message-error">Задайте SADO_ADMIN_TOKEN на сервере или переменную $admin_token в pass.php.</div>
            <?php } elseif (!$isAuthenticated) { ?>
                <form class="add-song-form moderation-login" method="post" action="moderate_songs.php">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="action" value="login">
                    <label>
                        <span>Токен администратора</span>
                        <input type="password" name="admin_token" autocomplete="current-password" required>
                    </label>
                    <div class="add-song-actions"><input class="filter-songs-button" type="submit" value="Войти"></div>
                </form>
            <?php } else { ?>
                <form class="moderation-logout" method="post" action="moderate_songs.php">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="action" value="logout">
                    <button class="moderation-text-button" type="submit">Выйти</button>
                </form>

                <?php if (!$hasModerationSchema) { ?>
                    <div class="add-song-message add-song-message-error">Примените файл schema_updates.sql к базе данных.</div>
                <?php } elseif (!$songs) { ?>
                    <div class="moderation-empty">Новых заявок нет.</div>
                <?php } else { ?>
                    <div class="moderation-list">
                        <?php foreach ($songs as $song) { ?>
                            <article class="moderation-item">
                                <div class="moderation-meta">
                                    <div>
                                        <h2><?php echo htmlspecialchars($song['name'], ENT_QUOTES, 'UTF-8'); ?></h2>
                                        <p><?php echo htmlspecialchars($song['singer_name'] ?: 'Исполнитель не указан', ENT_QUOTES, 'UTF-8'); ?></p>
                                    </div>
                                    <span class="moderation-status"><?php echo $song['status'] === 'pending' ? 'На проверке' : 'Отклонена'; ?></span>
                                </div>
                                <pre class="moderation-preview"><?php echo htmlspecialchars(moderation_song_text($song), ENT_QUOTES, 'UTF-8'); ?></pre>
                                <div class="moderation-actions">
                                    <form method="post" action="moderate_songs.php">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="song_id" value="<?php echo (int)$song['id']; ?>">
                                        <button class="filter-songs-button" type="submit" name="action" value="approve">Опубликовать</button>
                                        <button class="moderation-secondary" type="submit" name="action" value="reject">Отклонить</button>
                                        <button class="moderation-danger" type="submit" name="action" value="delete" data-confirm="Удалить эту заявку без возможности восстановления?">Удалить</button>
                                    </form>
                                </div>
                            </article>
                        <?php } ?>
                    </div>
                <?php } ?>
            <?php } ?>
        </div>
    </main>

    <section class="footer">
        <div class="container-black"><div class="sjimator"><footer class="footer-align"><?php include('footer.html'); ?></footer></div></div>
    </section>
    <script>
        document.querySelectorAll('[data-confirm]').forEach(function(button) {
            button.addEventListener('click', function(event) {
                if (!window.confirm(button.getAttribute('data-confirm'))) {
                    event.preventDefault();
                }
            });
        });
    </script>
</body>
</html>
