<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Исполнители</title>
    <link rel="stylesheet" href="./css/normalize.css">
    <link rel="stylesheet" href="./css/landingPage.css">
    <link rel="stylesheet" href="./css/singers_songs.css">
    <link rel="stylesheet" href="./css/styles.css">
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

    if (isset($_GET['alpha']) && in_array($_GET['alpha'], ['ASC', 'DESC'], true)) {
        $alpha = $_GET['alpha'];
        $orderfilter = 'name';
    } else {
        $orderfilter = 'id';
        $alpha = 'ASC';
    }

    $link = db_connect();
    // Check connection
    if (mysqli_connect_errno()) {
        echo "Failed to connect to MySQL: " . mysqli_connect_error();
        die();
    }

    $singerStatusSql = singers_status_public_sql($link, 'singers');
    $songStatusSql = songs_status_public_sql($link, 'songs');
    $query = "SELECT singers.id, singers.name, singers.type, singers.abbr, (SELECT COUNT(*) FROM songs WHERE songs.id_singers = singers.id $songStatusSql) AS song_count FROM singers WHERE 1=1 $singerStatusSql ORDER BY singers.$orderfilter $alpha";
    $result = mysqli_query($link, $query) or die("Ошибка " . mysqli_error($link));
    while ($row = mysqli_fetch_array($result)) {
        $s_name[] = $row['name'];
        $s_type[] = $row['type'];
        $s_abbr[] = $row['abbr'];
        $id_singer[] = $row['id'];
        $song_count[] = (int)$row['song_count'];
    }
    mysqli_close($link);
    ?>
    <div class="sjimator-on-page">
        <div class="main-cell">
            <div class="title-on-page">исполнители</div>
                <div class="list-of-singers" id="tableContent">
                    <?php
                    for ($i = 0; $i < (isset($s_name) ? count($s_name) : 0); $i++) {
                        if ($s_name[$i] == "") {
                            continue;
                        } else { ?>
<div class="onesinger-wrapper">
                            <a href="././a_singer.php?id=<?php echo $s_abbr[$i]; ?>" class="link-onesinger">
                                <!-- new one singer -->
                                <div class="one-singer">
                                    <div class="photo-singer" style="background-image: url('./img/singers/<?php echo  $s_abbr[$i]; ?>.jpg');"></div>
                                    <div class="textblock-singer">
                                        <div class="singer-name"><?php echo $s_name[$i]; ?></div>
                                        <div class="singer-songs-number">
                                            <?php if ($song_count[$i] > 0) {
                                                    echo 'Песен: ' . $song_count[$i];
                                                  } else {
                                                    echo 'Песни этого исполнителя пока не добавлены';
                                                  }
                                                ?></div>
                                    </div>
                                </div>

                            </a>
                            </div>


                    <?php
                        }
                    }
                    ?>

                </div>

                <button class="load_more_btn" id="buttonMoreSingers">Загрузить&nbsp;еще</button>

                <script>
                    let allSingers = Array.from(document.getElementsByClassName('onesinger-wrapper'));
                    const listing_table = document.getElementById("tableContent");
                    const multiplyer = 9;
                    let numerator = multiplyer;

                    function showMoreSingers() {
                        listing_table.innerHTML = "";
                        const visibleCount = Math.min(numerator, allSingers.length);
                        for (let i = 0; i < visibleCount; i++) {
                            listing_table.innerHTML += "<div class='onesinger-wrapper'>" + allSingers[i].innerHTML + "</div>";
                        }
                        if (allSingers.length <= numerator) {
                            document.getElementById('buttonMoreSingers').style.visibility = "hidden";
                        }
                    }

                    window.addEventListener('load', showMoreSingers);

                    document.getElementById('buttonMoreSingers').onclick = evt => {
                        numerator += multiplyer;
                        showMoreSingers();
                    }
                </script>
        </div>
    <div class="sidebar-cell">
        <div class="sidebar">
            <div class='filter-songs'><span class='filter-songs-title'>СОРТИРОВКА:</span>
                <p class="sidebar_text">По алфавиту:</p>
                <form action="singers_.php" method="get">
                    <input class="sidebar_item" type="radio" name="alpha" value="ASC">А-Я<br />
                    <input class="sidebar_item" type="radio" name="alpha" value="DESC">Я-А<br />
                    <input class="filter-songs-button" value="Принять" type="submit" />
                </form>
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
