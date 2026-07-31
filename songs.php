<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Песни</title>
    <link rel="stylesheet" href="./css/normalize.css">
    <link rel="stylesheet" href="./css/landingPage.css">
    <link rel="stylesheet" href="./css/singers_songs.css">
    <link rel="stylesheet" href="./css/styles.css">
    <link rel="stylesheet" href="./css/pagination.css">
    </head>
<body>
    <!--top menu-->
    <section class="header">
        <div class="container-black">
                <header>
                    <?php include("header.html"); ?>
                </header>
        </div>
    </section>
    <?php
        require_once __DIR__ . '/db.php';

        $connection = db_connect();
    if (!$connection){
        die("Database Connection Failed" . mysqli_error($connection));
    }
    $select_db = mysqli_select_db($connection, $db_name);
    if (!$select_db){
        die("Database Selection Failed" . mysqli_error($connection));
    }

    $perpage = 6;
    if (isset($_GET['page']) & !empty($_GET['page'])) {
        $curpage = max(1, (int)$_GET['page']);
    } else {
        $curpage = 1;
    }

    $start = ($curpage * $perpage) - $perpage;
    $statusSql = songs_status_public_sql($connection);
    $PageSql = "SELECT * FROM `songs` WHERE 1=1 $statusSql";
    $pageres = mysqli_query($connection, $PageSql);
    $totalres = mysqli_num_rows($pageres);

    $endpage = ceil($totalres / $perpage);
    $startpage = 1;
    $nextpage = $curpage + 1;
    $previouspage = $curpage - 1;


    $ReadSql ="SELECT id, abbr, name, id_lang, tj_chords, id_singers, if_chords, if_translate, yt FROM songs WHERE 1=1 $statusSql ORDER BY id DESC LIMIT $start, $perpage";
    $res = mysqli_query($connection, $ReadSql);
    while($row = mysqli_fetch_array($res)) {
            $song_abbr[] = $row['abbr'];
            $song_name[] = $row['name'];
            $song_singer[] = $row['id_singers'];
            $if_chords[] = $row['if_chords'];
            $if_translate[] = $row['if_translate'];
            $yt[] = $row['yt'];
        }
        mysqli_close($connection);?>
    <div class="sjimator-on-page">
        <div class="main-cell">
        <div class="title-on-page">ПЕСНИ</div>
            <?php
            for ($i=0; $i<(sizeof($song_name)); $i++){ ?>
                <div class="boxsong">
                    <a class="song_link" href="././a_song.php?id=<?php echo $song_abbr[$i];?>">
                        <div class="boxsong-singer">
                            <?php
                            $link = db_connect();
                            $query ="SELECT abbr, name FROM singers WHERE id = " . (int)$song_singer[$i];
                            $result = mysqli_query($link, $query) or die("Ошибка " . mysqli_error($link));
                            while($another_row = mysqli_fetch_array($result)) {
                                $song_singer_abbr[]=$another_row ['abbr'];
                                $song_singer_name[]=$another_row ['name'];
                            }
                            mysqli_close($link);?>
                            <div style="background-image: url('./img/singers/<?php echo $song_singer_abbr[$i];?>.jpg');" class="boxsong-singer-photo"></div>
                            <div class="boxsong-singer-info">
                                <div class="boxsong-singer-song">
                                    <?php
                                        echo $song_name[$i];
                                    ?>
                                </div>
                                <div class="boxsong-singer-singer">

                                    <?php echo $song_singer_name[$i];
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

                            if ($yt[$i] == 1) {
                            echo "<div class='boxsong-icon-one youtube-sign' title='есть видео'></div>";
                            } else {
                                echo "";
                            }

                            if ($if_translate[$i] == 1) {
                            echo "<div class='boxsong-icon-one language-sign' title='есть перевод'></div>";
                            } else {
                                echo "";
                            }

                        ?>
                        </div>
                    </a>
                </div>
            <?php
            } ?>

            <!-- pagination buttons -->
            <div class="pagination">
                <!-- First page button -->

                <a href="?page=<?php echo $startpage ?>">Первая</a>

                <!-- Previous button -->
                <?php if ($curpage >= 2) { ?>
                    <a href="?page=<?php echo $previouspage ?>">&laquo;</a>
                <?php } ?>
                <!-- Number of the Previous button -->
                <?php if ($curpage >= 2) { ?>
                    <a href="?page=<?php echo $previouspage ?>"><?php echo $previouspage ?></a>
                <?php } ?>
                <!-- Current button -->
                <a class="active" href="?page=<?php echo $curpage ?>"><?php echo $curpage ?></a>
                <!-- Last Page button -->
                <?php if ($curpage != $endpage) { ?>
                    <a href="?page=<?php echo $nextpage ?>"><?php echo $nextpage ?></a>
                    <a href="?page=<?php echo $nextpage ?>">&raquo;</a>
                <?php } ?>
                <!-- Last Page button -->
                <a href="?page=<?php echo $endpage ?>">Последняя</a>

            </div>
        </div>
        <div class="sidebar-cell">
            <div class="sidebar">
                <div class='filter-songs'>
                <form action="songs_.php" method="post">
                <span class='filter-songs-title'>СОРТИРОВКА:</span>
                    <p class="sidebar_text">По алфавиту:</p>

                    <input class="sidebar_item" type="radio" name="alpha" id="ASCCh" value="ASC">А-Я<br/>
                    <input class="sidebar_item" type="radio" name="alpha" id="DESCCh" value="DESC">Я-А<br/>
                    <br/><span class='filter-songs-title'>ФИЛЬТРАЦИЯ:</span><br/>
                    <p class="sidebar_text">По языкам:</p>
                    <input class="sidebar_item" type="radio" name="lang" id="ru_chordsCh" value="ru_chords">На русском<br/>
                    <input class="sidebar_item" type="radio" name="lang" id="tj_chordsCh" value="tj_chords">На таджикском<br/>
                    <input class="sidebar_item" type="radio" name="lang" id="en_chordsCh" value="en_chords">На английском<br/>
                    <input class="sidebar_item" type="radio" name="lang" id="fr_chordsCh" value="fr_chords">На персидском<br/>
                    <input class="sidebar_item" type="radio" name="lang" id="sh_chordsCh" value="sh_chords">На шугнанском<br/>
                    <input class="sidebar_item" type="radio" name="lang" id="isk_chordsCh" value="isk_chords">На ишкашимском<br/>
                    <input class="sidebar_item" type="radio" name="lang" id="cyr_chordsCh" value="cyr_chords">Кириллица<br/>
                    <input class="sidebar_item" type="radio" name="lang" id="lat_chordsCh" value="lat_chords">Латиница<br/>
                    <input class="sidebar_item" type="radio" name="lang" id="idCh" value="id">Все песни<br/>
                    <p class="sidebar_text">По компонентам:</p>
                    <input class="sidebar_item" type="checkbox" name="iftrans" id="Cht" value="0">Есть перевод<br/>
                    <input class="sidebar_item" type="checkbox" name="ifvid" id="Chv" value="0">Есть видео<br/>
                    <br/>
                    <input class="filter-songs-button" value="Принять" type="submit" />
                    </form>
                    <script>
                        document.getElementById("<?php echo $filtered_lang . "Ch"?>").checked = true;
                        document.getElementById("<?php echo $iftrans . "Cht"?>").checked = true;
                        document.getElementById("<?php echo $ifvid . "Chv"?>").checked = true;
                        document.getElementById("<?php echo $alpha . "Ch"?>").checked = true;
                    </script>
                </div>



            </div>
        </div>

    </div>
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
