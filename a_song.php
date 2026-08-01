<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="./css/normalize.css">
    <link rel="stylesheet" type="text/css" href="./css/landingPage.css">
    <link rel="stylesheet" type="text/css" href="./css/a_song.css">
    <link rel="stylesheet" type="text/css" href="./css/styles.css">
    <link rel="stylesheet" type="text/css" href="./css/jquery.transposer.css" />
    <link rel="stylesheet" type="text/css" href="./css/tools_panel.css">
    <link rel="stylesheet" type="text/css" href="./css/tools-panel-mobile.css">
    <?php

    $x = isset($_GET['id']) ? $_GET['id'] : '';
    ?>
</head>

<body>
    <?php
    require_once __DIR__ . '/db.php';
    $link = db_connect();
    $x = mysqli_real_escape_string($link, $x);
    $statusSql = songs_status_public_sql($link);
    $query = "SELECT id, name, id_lang, tj_chords, ru_chords, en_chords, fr_chords, sh_chords, isk_chords, cyr_chords, lat_chords, id_singers FROM songs WHERE abbr = '$x' $statusSql";
    $result = mysqli_query($link, $query) or die("Ошибка " . mysqli_error($link));
    while ($row = mysqli_fetch_array($result)) {
        $song_name = $row['name'];
        $song_singer = $row['id_singers'];
        $song_lang = $row['id_lang'];
        $tj_chords = $row['tj_chords'];
        $ru_chords = $row['ru_chords'];
        $en_chords = $row['en_chords'];
        $isk_chords = $row['isk_chords'];
        $sh_chords = $row['sh_chords'];
        $fr_chords = $row['fr_chords'];
        $cyr_chords = $row['cyr_chords'];
        $lat_chords = $row['lat_chords'];
        $id_song = $row['id'];
        switch ($song_lang) {
            case '1':
                $song_itself = $row['tj_chords'];
                break;
            case '2':
                $song_itself = $row['ru_chords'];
                break;
            case '3':
                $song_itself = $row['en_chords'];
                break;
            case '4':
                $song_itself = $row['fr_chords'];
                break;
            case '5':
                $song_itself = $row['sh_chords'];
                break;
            case '6':
                $song_itself = $row['isk_chords'];
                break;
            case '7':
                $song_itself = $row['cyr_chords'];
                break;
            case '8':
                $song_itself = $row['lat_chords'];
                break;
            default:
                $song_itself = "There is no such language yet";
        }
    }
    mysqli_close($link); ?>
    <title><?php echo $song_name; ?></title>

    <!--top menu-->
    <section class="header">
        <div class="container-black">
            <header>
                <?php include("header.html"); ?>
            </header>
        </div>
    </section>
    <?php
    $link = db_connect();
    $query = "SELECT name, abbr FROM singers WHERE id = " . (int)$song_singer;
    $result = mysqli_query($link, $query) or die("Ошибка " . mysqli_error($link));
    while ($row = mysqli_fetch_array($result)) {
        $singer_abbr = $row['abbr'];
        $singer_name = $row['name'];
    }
    mysqli_close($link); ?>
    <div id="roome" class="OneClass"></div>
    <div class="sjimator-on-page">
        <div class="main-cell">
            <button id="toolsButton"></button>
            <div class='nav-tree'><a href="././songs.php"><?php echo "список песен" ?></a> > <a href="././a_singer.php?id=<?php echo $singer_abbr ?>"><?php echo $singer_name ?></a> > <?php echo $song_name ?></div>
            <div>
                <?php include("tools-panel.html"); ?>
                <?php include("tools-panel-mobile.html"); ?>

                <div class="roometwo" id="current_lang"><?php echo $song_itself; ?></div>
                <div class="roometwo" id="tajik_lang"><?php echo $tj_chords; ?></div>
                <div class="roometwo" id="russian_lang"><?php echo $ru_chords; ?></div>
                <div class="roometwo" id="english_lang"><?php echo $en_chords; ?></div>
                <div class="roometwo" id="isk_lang"><?php echo $isk_chords; ?></div>
                <div class="roometwo" id="shugnoni_lang"><?php echo $sh_chords; ?></div>
                <div class="roometwo" id="farsi_lang" style="direction: rtl;"><?php echo $fr_chords; ?></div>
                <div class="roometwo" id="cyrilic_lang"><?php echo $cyr_chords; ?></div>
                <div class="roometwo" id="latin_lang"><?php echo $lat_chords; ?></div>
                <div class="empty_place_for_panel"></div>
            </div>


            <!-- This section displays video if any -->
            <?php
            $link = db_connect();
            $query2 = "SELECT video, comments FROM video WHERE id_song = " . (int)$id_song;
            $result2 = mysqli_query($link, $query2) or die("Ошибка " . mysqli_error($link));
            while ($row2 = mysqli_fetch_array($result2)) {
                $video[] = $row2['video'];
                $comments[] = $row2['comments'];
            }
            mysqli_close($link);


            if (isset($video)) {
                for ($i = 0; $i < (isset($video) ? count($video) : 0); $i++) {
                    echo "<iframe class='video_style' src='" . $video[$i] . "'></iframe>";
                    // echo "<div class='comments_style' >" . $video[$i] . "</div></br>";
                }
            }

            ?>
        </div>

        <div class="a-song-sidebar-cell">
            <div class="sidebar">
                <div id='filter-songs'><span class='filter-songs-title'>ФИЛЬТРАЦИЯ:</span>
                    <!-- <div>Перевод на другом языке</div> -->
                    <form action="#">
                        <p>Перевод:</p>
                        <?php
                        if ($tj_chords != NULL) {
                            if ($song_lang == 1) {
                                echo "<input type='radio' id='tajik' name='lang' value='tajik_lang' checked>
                                <label for='tajik'>На таджикском</label><br>";
                            } else {
                                echo "<input type='radio' id='tajik' name='lang' value='tajik_lang'>
                                <label for='tajik'>На таджикском</label><br>";
                            }
                        }
                        if ($ru_chords != NULL) {
                            if ($song_lang == 2) {
                                echo "<input type='radio' id='russian' name='lang' value='russian_lang' checked>
                                <label for='russian'>На русском</label><br>";
                            } else {
                                echo "<input type='radio' id='russian' name='lang' value='russian_lang'>
                                <label for='russian'>На русском</label><br>";
                            }
                        }
                        if ($en_chords != NULL) {
                            if ($song_lang == 3) {
                                echo "<input type='radio' id='english' name='lang' value='english_lang' checked>
                                <label for='english'>На английском</label><br>";
                            } else {
                                echo "<input type='radio' id='english' name='lang' value='english_lang'>
                                <label for='english'>На английском</label><br>";
                            }
                        }
                        if ($isk_chords != NULL) {
                            if ($song_lang == 6) {
                                 echo "<input type='radio' id='isk' name='lang' value='isk_lang' checked>
                                 <label for='isk'>На ишкашимском</label><br>";
                             } else {
                                 echo "<input type='radio' id='isk' name='lang' value='isk_lang'>
                                 <label for='isk'>На ишкашимском</label><br>";
                             }
                        }
                        if ($sh_chords != NULL) {
                            if ($song_lang == 5) {
                                echo "<input type='radio' id='shugnoni' name='lang' value='shugnoni_lang' checked>
                                <label for='shugnoni'>На шугнанском</label><br>";
                            } else {
                                echo "<input type='radio' id='shugnoni' name='lang' value='shugnoni_lang'>
                                <label for='shugnoni'>На шугнанском</label><br>";
                            }
                        }
                        if ($fr_chords != NULL) {
                            if ($song_lang == 4) {
                                echo "<input type='radio' id='farsi' name='lang' value='farsi_lang' checked>
                                <label for='farsi'>На персидском</label><br>";
                            } else {
                                echo "<input type='radio' id='farsi' name='lang' value='farsi_lang'>
                                <label for='farsi'>На персидском</label><br>";
                            }
                        }
                        if ($cyr_chords != NULL) {
                            if ($song_lang == 7) {
                                echo "<input type='radio' id='cyrilic' name='lang' value='cyrilic_lang' checked>
                                <label for='cyrilic'>Кириллица</label><br>";
                            } else {
                                echo "<input type='radio' id='cyrilic' name='lang' value='cyrilic_lang'>
                                <label for='cyrilic'>Кириллица</label><br>";
                            }
                        }
                        if ($lat_chords != NULL) {
                            if ($song_lang == 8) {
                                echo "<input type='radio' id='latin' name='lang' value='latin_lang' checked>
                                <label for='latin'>Латиница</label><br>";
                            } else {
                                echo "<input type='radio' id='latin' name='lang' value='latin_lang'>
                                <label for='latin'>Латиница</label><br>";
                            }
                        }
                        ?>
                        <br>
                        <button class='filter-songs-button' type="button" onclick="displayRadioValue()">
                            <span class="filter-songs-button-text">Принять</span>
                        </button>
                    </form>

                    <div class="exit_section" id="exitFilterSongSectionMobile">
                        <a href="javascript:" id="exitFilterSongMobile"><img class="button_square" src="./img/panelka/exit2.png" alt=""></a>
                    </div>
                </div>

                <!-- Chords section -->
                <div id="chords-place" class="OneClassChords"></div>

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
    <script type="text/javascript" src="./js/buttons.js"></script>
    <script type="text/javascript" src="./js/jquery.transposer.js"></script>
    <script type="text/javascript">
        $(function() {
            $("pre").transpose();
        });
    </script>


</body>

</html>
