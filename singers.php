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
    $PageSql = "SELECT * FROM `singers`";
    $pageres = mysqli_query($connection, $PageSql);
    $totalres = mysqli_num_rows($pageres);

    $endpage = ceil($totalres / $perpage);
    $startpage = 1;
    $nextpage = $curpage + 1;
    $previouspage = $curpage - 1;

    $ReadSql = "SELECT id, name, type, abbr, photo FROM singers ORDER BY id LIMIT $start, $perpage";
    $res = mysqli_query($connection, $ReadSql);

    while ($row = mysqli_fetch_array($res)) {
        $s_name[] = $row['name'];
        $s_type[] = $row['type'];
        $s_abbr[] = $row['abbr'];
        $s_photo[] = $row['photo'];
        $id_singer[] = $row['id'];
    }

    mysqli_close($connection);
    ?>
    <div class="sjimator-on-page">
        <div class="main-cell">
            <div class="title-on-page">исполнители</div>
            <div class="list-of-singers">
                <?php
                for ($i = 0; $i < (sizeof($s_name)); $i++) {
                    if ($s_name[$i] == "") {
                        continue;
                    } else {
                ?>
                        <div class="onesinger-wrapper">
                            <a href="././a_singer.php?id=<?php echo $s_abbr[$i]; ?>" class="link-onesinger">
                                <!-- Shows number of songs of a particular singer -->
                                <?php
                                $link = db_connect();
                                if (mysqli_connect_errno()) {
                                    echo "Failed to connect to MySQL: " . mysqli_connect_error();
                                    die();
                                }
                                $statusSql = songs_status_public_sql($link);
                                $query = "SELECT name FROM songs WHERE id_singers = " . (int)$id_singer[$i] . " $statusSql";
                                $result = mysqli_query($link, $query) or die("Ошибка " . mysqli_error($link));
                                while ($row = mysqli_fetch_array($result)) {
                                    $name_test[] = $row['name'];
                                }

                                mysqli_close($link);

                                ?>

                                <!-- new one singer -->
                                <div class="one-singer">
                                    <div class="photo-singer" style="background-image: url('./img/singers/<?php echo  $s_abbr[$i]; ?>.jpg');"></div>
                                    <div class="textblock-singer">
                                        <div class="singer-name"><?php echo $s_name[$i]; ?></div>
                                        <div class="singer-songs-number">
                                            <?php
                                                if (isset($name_test)) {
                                                    echo 'Песен: ' . (count($name_test));
                                                } else {
                                                    echo 'Песни этого исполнителя пока не добавлены';
                                                }
                                                $name_test = []; ?>
                                        </div>
                                    </div>
                                </div>

                            </a>
                        </div>

                <?php
                    }
                }

                ?>
            </div>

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
                <div class='filter-songs locate_middle'><span class='filter-songs-title'>СОРТИРОВКА:</span>
                    <p class="sidebar_text">По алфавиту:</p>
                    <form action="singers_.php" method="get">
                        <input class="sidebar_item" type="radio" name="alpha" id="ASCCh" value="ASC">А-Я<br />
                        <input class="sidebar_item" type="radio" name="alpha" id="DESCCh" value="DESC">Я-А<br />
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
