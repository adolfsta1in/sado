<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/csrf.php';

$languages = [
    1 => ['field' => 'tj_chords', 'label' => 'Таджикский'],
    2 => ['field' => 'ru_chords', 'label' => 'Русский'],
    3 => ['field' => 'en_chords', 'label' => 'Английский'],
    4 => ['field' => 'fr_chords', 'label' => 'Персидский'],
    5 => ['field' => 'sh_chords', 'label' => 'Шугнанский'],
    6 => ['field' => 'isk_chords', 'label' => 'Ишкашимский'],
    7 => ['field' => 'cyr_chords', 'label' => 'Кириллица'],
    8 => ['field' => 'lat_chords', 'label' => 'Латиница'],
];

$errors = [];
$success = '';
$form = [
    'song_name' => '',
    'singer_name' => '',
    'singer_type' => '',
    'song_key' => '',
    'language' => '1',
    'chords' => '',
];

function clean_text($value) {
    return trim((string)$value);
}

function clean_single_line($value) {
    $value = strip_tags(clean_text($value));
    return preg_replace('/\s+/u', ' ', $value);
}

function text_length($value) {
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

function slugify($value, $fallbackPrefix) {
    $value = clean_text($value);
    if (function_exists('iconv')) {
        $converted = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value);
        if ($converted !== false) {
            $value = $converted;
        }
    }
    $value = strtolower($value);
    $value = preg_replace('/[^a-z0-9]+/', '_', $value);
    $value = trim($value, '_');

    if ($value === '') {
        $value = $fallbackPrefix . '_' . time();
    }

    return substr($value, 0, 40);
}

function make_unique_abbr($link, $table, $abbr) {
    $maxLength = $table === 'songs' ? 25 : 50;
    $abbr = substr($abbr, 0, $maxLength);
    $base = $abbr;
    $counter = 2;
    $stmt = mysqli_prepare($link, "SELECT id FROM `$table` WHERE abbr = ? LIMIT 1");

    while (true) {
        mysqli_stmt_bind_param($stmt, 's', $abbr);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) === 0) {
            mysqli_stmt_close($stmt);
            return $abbr;
        }

        mysqli_stmt_free_result($stmt);
        $suffix = '_' . $counter;
        $abbr = substr($base, 0, $maxLength - strlen($suffix)) . $suffix;
        $counter++;
    }
}

function find_or_create_singer($link, $name, $type) {
    $stmt = mysqli_prepare($link, "SELECT id FROM singers WHERE name = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, 's', $name);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $id);

    if (mysqli_stmt_fetch($stmt)) {
        mysqli_stmt_close($stmt);
        return (int)$id;
    }
    mysqli_stmt_close($stmt);

    $abbr = make_unique_abbr($link, 'singers', slugify($name, 'singer'));
    $description = '';
    $photo = '';
    $fb = '';
    $yt = '';
    $echo = '';
    if (db_has_column($link, 'singers', 'status')) {
        $status = 'pending';
        $stmt = mysqli_prepare($link, "INSERT INTO singers (abbr, name, type, description, photo, fb, yt, echo, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'sssssssss', $abbr, $name, $type, $description, $photo, $fb, $yt, $echo, $status);
    } else {
        $stmt = mysqli_prepare($link, "INSERT INTO singers (abbr, name, type, description, photo, fb, yt, echo) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'ssssssss', $abbr, $name, $type, $description, $photo, $fb, $yt, $echo);
    }
    mysqli_stmt_execute($stmt);
    $id = mysqli_insert_id($link);
    mysqli_stmt_close($stmt);

    return (int)$id;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_is_valid(isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '')) {
        $errors[] = 'Сессия устарела. Обновите страницу и попробуйте ещё раз.';
    }

    if (!empty($_POST['website'])) {
        http_response_code(400);
        die('Bad request');
    }

    foreach ($form as $key => $value) {
        $form[$key] = isset($_POST[$key]) ? clean_text($_POST[$key]) : $value;
    }
    $form['song_name'] = clean_single_line($form['song_name']);
    $form['singer_name'] = clean_single_line($form['singer_name']);
    $form['singer_type'] = clean_single_line($form['singer_type']);
    $form['song_key'] = clean_single_line($form['song_key']);

    $languageId = (int)$form['language'];
    if ($form['song_name'] === '') {
        $errors[] = 'Введите название песни.';
    }
    if (text_length($form['song_name']) > 40) {
        $errors[] = 'Название песни не должно быть длиннее 40 символов.';
    }
    if ($form['singer_name'] === '') {
        $errors[] = 'Введите исполнителя или автора.';
    }
    if (text_length($form['singer_name']) > 50) {
        $errors[] = 'Имя исполнителя не должно быть длиннее 50 символов.';
    }
    if (text_length($form['singer_type']) > 25) {
        $errors[] = 'Тип исполнителя не должен быть длиннее 25 символов.';
    }
    if (!isset($languages[$languageId])) {
        $errors[] = 'Выберите язык текста.';
    }
    if ($form['chords'] === '') {
        $errors[] = 'Введите текст песни и аккорды.';
    }
    if (strlen($form['chords']) > 50000) {
        $errors[] = 'Текст слишком длинный. Сократите его до 50 000 символов.';
    }

    if (!$errors) {
        $link = db_connect();
        if (!db_has_column($link, 'songs', 'status') || !db_has_column($link, 'singers', 'status')) {
            $errors[] = 'Добавление временно недоступно: администратору нужно применить schema_updates.sql.';
            mysqli_close($link);
        } else {
        mysqli_begin_transaction($link);
        $singerType = $form['singer_type'] !== '' ? $form['singer_type'] : 'Пользователь';
        $singerId = find_or_create_singer($link, $form['singer_name'], $singerType);
        $songAbbr = make_unique_abbr($link, 'songs', slugify($form['song_name'], 'song'));
        $songKey = preg_replace('/[^A-Ga-g0-9#bmM]/', '', $form['song_key']);
        $songKey = $songKey !== '' ? $songKey : 'C';
        $songBody = '<pre data-key="' . htmlspecialchars($songKey, ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($form['chords'], ENT_NOQUOTES, 'UTF-8') . '</pre>';

        $songFields = [
            'ru_chords' => '',
            'tj_chords' => '',
            'en_chords' => '',
            'fr_chords' => '',
            'sh_chords' => '',
            'isk_chords' => '',
            'cyr_chords' => '',
            'lat_chords' => '',
        ];
        $songFields[$languages[$languageId]['field']] = $songBody;
        $yt = '0';
        $ifChords = '1';
        $ifTranslate = '0';

        $status = 'pending';
        $stmt = mysqli_prepare($link, "INSERT INTO songs (abbr, name, ru_chords, tj_chords, en_chords, fr_chords, sh_chords, isk_chords, cyr_chords, lat_chords, id_lang, id_singers, yt, if_chords, if_translate, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param(
            $stmt,
            'ssssssssssiissss',
            $songAbbr,
            $form['song_name'],
            $songFields['ru_chords'],
            $songFields['tj_chords'],
            $songFields['en_chords'],
            $songFields['fr_chords'],
            $songFields['sh_chords'],
            $songFields['isk_chords'],
            $songFields['cyr_chords'],
            $songFields['lat_chords'],
            $languageId,
            $singerId,
            $yt,
            $ifChords,
            $ifTranslate,
            $status
        );
        if (!mysqli_stmt_execute($stmt)) {
            $errors[] = 'Не удалось сохранить песню. Попробуйте ещё раз.';
        }
        mysqli_stmt_close($stmt);

        if ($errors) {
            mysqli_rollback($link);
        } else {
            mysqli_commit($link);
        }
        mysqli_close($link);

        if (!$errors) {
            $success = 'Песня сохранена и отправлена на проверку.';
            $form = array_map(function() { return ''; }, $form);
            $form['language'] = '1';
        }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавить песню</title>
    <link rel="stylesheet" href="./css/normalize.css">
    <link rel="stylesheet" href="./css/landingPage.css">
    <link rel="stylesheet" href="./css/singers_songs.css">
    <link rel="stylesheet" href="./css/styles.css">
    <link rel="stylesheet" href="./css/add_song.css">
</head>
<body>
    <section class="header">
        <div class="container-black">
            <header>
                <?php include("header.html"); ?>
            </header>
        </div>
    </section>

    <div class="sjimator-on-page">
        <div class="main-cell add-song-main">
            <div class="title-on-page">Добавить песню</div>

            <?php if ($success !== '') { ?>
                <div class="add-song-message add-song-message-success"><?php echo $success; ?></div>
            <?php } ?>

            <?php if ($errors) { ?>
                <div class="add-song-message add-song-message-error">
                    <?php foreach ($errors as $error) { ?>
                        <div><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
                    <?php } ?>
                </div>
            <?php } ?>

            <form class="add-song-form" action="add_song.php" method="post">
                <?php echo csrf_field(); ?>
                <label class="add-song-website">
                    <span>Website</span>
                    <input type="text" name="website" tabindex="-1" autocomplete="off">
                </label>
                <div class="add-song-grid">
                    <label>
                        <span>Название песни *</span>
                        <input type="text" name="song_name" maxlength="40" value="<?php echo htmlspecialchars($form['song_name'], ENT_QUOTES, 'UTF-8'); ?>" required>
                    </label>
                    <label>
                        <span>Исполнитель / автор *</span>
                        <input type="text" name="singer_name" maxlength="50" value="<?php echo htmlspecialchars($form['singer_name'], ENT_QUOTES, 'UTF-8'); ?>" required>
                    </label>
                    <label>
                        <span>Тип исполнителя</span>
                        <input type="text" name="singer_type" maxlength="25" placeholder="Певец, группа, автор" value="<?php echo htmlspecialchars($form['singer_type'], ENT_QUOTES, 'UTF-8'); ?>">
                    </label>
                    <label>
                        <span>Тональность</span>
                        <input type="text" name="song_key" maxlength="8" placeholder="Am" value="<?php echo htmlspecialchars($form['song_key'], ENT_QUOTES, 'UTF-8'); ?>">
                    </label>
                    <label>
                        <span>Язык текста *</span>
                        <select name="language" required>
                            <?php foreach ($languages as $id => $language) { ?>
                                <option value="<?php echo $id; ?>" <?php echo (string)$id === (string)$form['language'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($language['label'], ENT_QUOTES, 'UTF-8'); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </label>
                </div>

                <label class="add-song-chords">
                    <span>Текст песни и аккорды *</span>
                    <textarea name="chords" rows="18" required placeholder="Am             Dm&#10;Текст строки песни..."><?php echo htmlspecialchars($form['chords'], ENT_QUOTES, 'UTF-8'); ?></textarea>
                </label>

                <div class="add-song-actions">
                    <input class="filter-songs-button" type="submit" value="Добавить песню">
                </div>
            </form>
        </div>
        <div class="sidebar-cell">
            <div class="sidebar">
                <div class="filter-songs locate_middle add-song-help">
                    <span class="filter-songs-title">ФОРМАТ</span>
                    <p class="sidebar_text">Пишите аккорды над строками текста, как в существующих песнях.</p>
                    <p class="sidebar_text">Если исполнителя ещё нет на сайте, он появится в списке автоматически.</p>
                </div>
            </div>
        </div>
    </div>

    <section class="footer">
        <div class="container-black">
            <div class="sjimator">
                <footer class="footer-align">
                    <?php include("footer.html"); ?>
                </footer>
            </div>
        </div>
    </section>
</body>
</html>
