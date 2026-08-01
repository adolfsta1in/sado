<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <title>Singers</title> -->
    <link rel="stylesheet" href="./css/normalize.css">
    <link rel="stylesheet" href="./css/landingPage.css">
    <link rel="stylesheet" href="./css/a_singer.css">
    <link rel="stylesheet" href="./css/singers_songs.css">
    <link rel="stylesheet" href="./css/styles.css">
    <?php
    $x = isset($_GET['id']) ? $_GET['id'] : '';
    ?>

</head>

<body>
    <?php
    require_once __DIR__ . '/db.php';

    if (isset($_GET['alpha']) && in_array($_GET['alpha'], ['ASC', 'DESC'], true)) {
        $alpha = $_GET['alpha'];
        $orderfilter = 'name';
    } else {
        $orderfilter = 'id';
        $alpha = 'ASC';
    }

    $allowedLangs = ['ru_chords', 'tj_chords', 'en_chords', 'fr_chords', 'sh_chords', 'isk_chords', 'cyr_chords', 'lat_chords', 'id'];
    if (isset($_GET['lang']) && in_array($_GET['lang'], $allowedLangs, true)) {
        $filtered_lang = $_GET['lang'];
    } else {
        $filtered_lang = 'id';
    }

    if (isset($_GET['iftrans']) && $_GET['iftrans'] === '0') {
        $iftrans = $_GET['iftrans'];
    } else {
        $iftrans = '2';
    }

    if (isset($_GET['ifvid']) && $_GET['ifvid'] === '0') {
        $ifvid = $_GET['ifvid'];
    } else {
        $ifvid = '2';
    }

    $link = db_connect();
    $x = mysqli_real_escape_string($link, $x);
    $singerStatusSql = singers_status_public_sql($link);
    $query = "SELECT id, abbr, name, type, description, fb, yt, echo FROM singers WHERE abbr = '$x' $singerStatusSql";
    $result = mysqli_query($link, $query) or die("Ошибка " . mysqli_error($link));
    while ($row = mysqli_fetch_array($result)) {
        $s_id = $row['id'];
        $s_abbr = $row['abbr'];
        $s_name = $row['name'];
        $s_type = $row['type'];
        $fb = $row['fb'];
        $ytsinger = $row['yt'];
        $echo = $row['echo'];
        $s_desc = $row['description'];
    }
    mysqli_close($link);
    ?>
    <title><?php echo $s_name; ?></title>

    <!--top menu-->
    <section class="header">
        <div class="container-black">
            <header>
                <?php include("header.html"); ?>
            </header>
        </div>
    </section>

    <!-- <section> -->
    <section class="singers">
        <div class="container-white">
            <div class="sjimator-on-page">
                <div class="main-cell">
                    <div class="singer-photo-descr-wrapper">
                        <div class="singer-container">
                            <div style="background-image: url('./img/singers/<?php echo  $s_abbr; ?>.jpg');" class="singer-photo"></div>
                            <div class="a-singer-name"><?php echo $s_name; ?></div>
                        </div>
                        <div class="descr-socials">
                            <div class="singer-descr"><?php echo $s_desc; ?></div>
                            <div class="singer-descr-icons">
                                <!-- shows if a singer is in social media -->
                                <?php
                                if ($fb != NULL) {
                                    echo "<a href='" . $fb . "'><img class='descr-icons' src='./img/fb.jpg'></a>";
                                }
                                if ($ytsinger != NULL) {
                                    echo "<a href='" . $ytsinger . "'><img class='descr-icons' src='./img/yt.png'></a>";
                                }
                                if ($echo != NULL) {
                                    echo "<a href='" . $echo . "'><img class='descr-icons' src='./img/echo.png'></a>";
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                    <?php
                    $link = db_connect();
                    $statusSql = songs_status_public_sql($link);
                    $query = "SELECT abbr, name, if_chords, if_translate, yt, ru_chords, tj_chords, en_chords, fr_chords, sh_chords, isk_chords, cyr_chords, lat_chords FROM songs WHERE id_singers = '" . (int)$s_id . "' AND $filtered_lang IS NOT NULL AND $filtered_lang != '' AND '$iftrans' IS NOT NULL AND '$iftrans' != if_translate AND '$ifvid' IS NOT NULL AND '$ifvid' != yt $statusSql ORDER BY $orderfilter $alpha";
                    $result = mysqli_query($link, $query) or die("Ошибка " . mysqli_error($link));
                    while ($another_row = mysqli_fetch_array($result)) {
                        $song_abbr[] = $another_row['abbr'];
                        $song_name[] = $another_row['name'];
                        $if_chords[] = $another_row['if_chords'];
                        $if_translate[] = $another_row['if_translate'];
                        $yt[] = $another_row['yt'];
                        $tj_chords = $another_row['tj_chords'];
                        $ru_chords = $another_row['ru_chords'];
                        $en_chords = $another_row['en_chords'];
                        $isk_chords = $another_row['isk_chords'];
                        $sh_chords = $another_row['sh_chords'];
                        $fr_chords = $another_row['fr_chords'];
                        $cyr_chords = $another_row['cyr_chords'];
                        $lat_chords = $another_row['lat_chords'];
                    }
                    mysqli_close($link); ?>
                    <div class="songs-of-singer" id="allSongsBox">
                        <?php for ($i = 0; $i < (isset($song_name) ? count($song_name) : 0); $i++) { ?>
                            <div class="boxsong">
                                <a href="././a_song.php?id=<?php echo $song_abbr[$i]; ?>">
                                    <div class="boxsong-singer">
                                        <div style="background-image: url('./img/singers/<?php echo $s_abbr; ?>.jpg');" class="boxsong-singer-photo"></div>
                                        <div class="boxsong-singer-info">
                                            <div class="boxsong-singer-song">
                                                <?php
                                                echo $song_name[$i];
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="boxsong-icons">
                                        <?php
                                        if ($if_chords[$i] == 1) {
                                            echo "<div class='boxsong-icon-one chords-sign' title='есть аккорды'></div>";
                                        } else {
                                            echo "<div class='boxsong-icon-one text-sign'></div>";
                                        }

                                        if (!empty($yt[$i])) {
                                            echo "<div class='boxsong-icon-one youtube-sign' title='есть видео'></div>";
                                        } else {
                                            // echo "<div class='boxsong-icon-one'></div>";
                                            echo "";
                                        }

                                        if ($if_translate[$i] == 1) {
                                            echo "<div class='boxsong-icon-one language-sign' title='есть перевод'></div>";
                                        } else {
                                            // echo "<div class='boxsong-icon-one'></div>";
                                            echo "";
                                        }
                                        ?>
                                    </div>
                                </a>
                            </div>
                        <?php
                        }
                        ?>
                    </div>
                    <?php if (isset($song_name)) {
                        echo "<button class='load_more_btn' id='buttonMoreSongs'>Загрузить&nbsp;еще</button>";
                    } else {
                        echo "Песни этого исполнителя пока не добавлены на сайт :-(";
                    }
                    ?>
                    <script>
                        const allSongs = Array.from(document.getElementsByClassName('boxsong'));
                        const listing_table = document.getElementById("allSongsBox");
                        const multiplyer = 5;
                        let numerator = multiplyer;

                        function showMoreSongs() {
                            listing_table.innerHTML = "";
                            const visibleCount = Math.min(numerator, allSongs.length);
                            for (let i = 0; i < visibleCount; i++) {
                                listing_table.innerHTML += "<div class='boxsong'>" + allSongs[i].innerHTML + "</div>";
                            }
                            if (allSongs.length <= numerator && document.getElementById('buttonMoreSongs')) {
                                document.getElementById('buttonMoreSongs').style.display = "none";
                            }
                        }

                        window.addEventListener('load', showMoreSongs);

                        if (document.getElementById('buttonMoreSongs')) {
                            document.getElementById('buttonMoreSongs').onclick = evt => {
                                numerator += multiplyer;
                                showMoreSongs();
                            }
                        }
                    </script>

                </div>
                <?php if (isset($song_name)) { ?>
                    <div class="sidebar-cell">
                        <div class="sidebar">
                            <div class='filter-songs'>
                                <form action="a_singer.php" method="get">
                                    <input name="id" id="alwaysChecked" value="<?php echo $x ?>" checked><br />
                                    <span class='filter-songs-title'>СОРТИРОВКА:</span>
                                    <p class="sidebar_text">По алфавиту:</p>
                                    <input class="sidebar_item" type="radio" name="alpha" id="ASCCh" value="ASC">А-Я<br />
                                    <input class="sidebar_item" type="radio" name="alpha" id="DESCCh" value="DESC">Я-А<br />
                                    <br />
                                    <span class='filter-songs-title'>ФИЛЬТРАЦИЯ:</span>
                                    <p class="sidebar_text">По языкам:</p>
                                    <?php
                                    $link = db_connect();
                                    $statusSql = songs_status_public_sql($link);
                                    $query = "SELECT if_translate, yt, ru_chords, tj_chords, en_chords, fr_chords, sh_chords, isk_chords, cyr_chords, lat_chords FROM songs WHERE id_singers = '" . (int)$s_id . "' $statusSql";
                                    $result = mysqli_query($link, $query) or die("Ошибка " . mysqli_error($link));
                                    while ($list_row = mysqli_fetch_array($result)) {
                                        $if_translate_list[] = $list_row['if_translate'];
                                        $yt_list[] = $list_row['yt'];
                                        $tj_chords_list = $list_row['tj_chords'];
                                        $ru_chords_list = $list_row['ru_chords'];
                                        $en_chords_list = $list_row['en_chords'];
                                        $isk_chords_list = $list_row['isk_chords'];
                                        $sh_chords_list = $list_row['sh_chords'];
                                        $fr_chords_list = $list_row['fr_chords'];
                                        $cyr_chords_list = $list_row['cyr_chords'];
                                        $lat_chords_list = $list_row['lat_chords'];
                                    }
                                    mysqli_close($link);

                                    if ($ru_chords_list != NULL) {
                                        echo "<input class='sidebar_item' type='radio' name='lang' id='ru_chordsCh' value='ru_chords'>На русском<br />";
                                    }

                                    if ($tj_chords_list != NULL) {
                                        echo "<input class='sidebar_item' type='radio' name='lang' id='tj_chordsCh' value='tj_chords'>На таджикском<br />";
                                    }

                                    if ($en_chords_list != NULL) {
                                        echo "<input class='sidebar_item' type='radio' name='lang' id='en_chordsCh' value='en_chords'>На английском<br />";
                                    }

                                    if ($fr_chords_list != NULL) {
                                        echo "<input class='sidebar_item' type='radio' name='lang' id='fr_chordsCh' value='fr_chords'>На персидском<br />";
                                    }

                                    if ($sh_chords_list != NULL) {
                                        echo "<input class='sidebar_item' type='radio' name='lang' id='sh_chordsCh' value='sh_chords'>На шугнанском<br />";
                                    }

                                    if ($isk_chords_list != NULL) {
                                        echo "<input class='sidebar_item' type='radio' name='lang' id='isk_chordsCh' value='isk_chords'>На ишкашимском<br />";
                                    }

                                    if ($cyr_chords_list != NULL) {
                                        echo "<input class='sidebar_item' type='radio' name='lang' id='cyr_chordsCh' value='cyr_chords'>Кириллица<br />";
                                    }

                                    if ($lat_chords_list != NULL) {
                                        echo "<input class='sidebar_item' type='radio' name='lang' id='lat_chordsCh' value='lat_chords'>Латиница<br />";
                                    }

                                    ?>
                                    <input class="sidebar_item" type="radio" name="lang" id="idCh" value="id">Все песни<br />
                                    <p class="sidebar_text">По компонентам:</p>
                                    <?php
                                    for ($i = 0; $i < (isset($if_translate_list) ? count($if_translate_list) : 0); $i++) {
                                        if ($if_translate_list[$i] == 1) {
                                            echo "<input class='sidebar_item' type='checkbox' name='iftrans' id='Cht' value='0'>Есть перевод<br />";
                                            break;
                                        }
                                    }
                                    for ($i = 0; $i < (isset($yt_list) ? count($yt_list) : 0); $i++) {
                                        if ($yt_list[$i] == 1) {
                                            echo "<input class='sidebar_item' type='checkbox' name='ifvid' id='Chv' value='0'>Есть видео<br />";
                                            break;
                                        }
                                    }

                                    ?>
                                    <input class="filter-songs-button" value="Принять" type="submit" />
                                </form>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
        </div>
    </section>
    <!--footer-->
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
