<?php require_once __DIR__ . '/csrf.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Главная</title>
    <link rel="stylesheet" href="./css/normalize.css">
    <link rel="stylesheet" href="./css/landingPage.css">
    <!-- listalka -->
    <link rel="stylesheet" type="text/css" href="slick/slick.css" />
    <link rel="stylesheet" type="text/css" href="slick/slick-theme.css" />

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
    <!--Hero section-->
    <section class="hero">
        <div class="container-really-black">
            <div class="picture">
            </div>
        </div>
    </section>

    <section class="singers">
        <div class="container-white">
            <div class="sjimator">
                <br />
                <div class="singers-title">ИСПОЛНИТЕЛИ</div>
                <br />
                <br />
                <div class="singers-threesingers autoplay">
                    <?php
                    require_once __DIR__ . '/db.php';
                    $link = db_connect();
                    $singerStatusSql = singers_status_public_sql($link);
                    $query = "SELECT name, type, abbr, photo FROM singers WHERE 1=1 $singerStatusSql ORDER BY id DESC LIMIT 4";
                    $result = mysqli_query($link, $query) or die("Ошибка " . mysqli_error($link));
                    while ($row = mysqli_fetch_array($result)) {
                        $s_name[] = $row['name'];
                        $s_type[] = $row['type'];
                        $s_abbr[] = $row['abbr'];
                        $s_photo[] = $row['photo'];
                    }
                    mysqli_close($link); ?>

                    <?php for ($i = 0; $i < (isset($s_abbr) ? count($s_abbr) : 0); $i++) { ?>
                        <div class="singers-onesinger">
                            <a href="././a_singer.php?id=<?php echo $s_abbr[$i]; ?>" class="onesinger-link">
                                <div style="background-image: url('./img/singers/<?php echo $s_abbr[$i]; ?>.jpg');" class="onesinger-photo"></div>
                                <div class="onesinger-name"><?php echo $s_name[$i]; ?></div>
                            </a>
                        </div>
                    <?php } ?>
                </div>
                <br />
                <div class="singers-showall">
                    <a href="./singers.php" class="singers-showall_link black-hover">Показать всех исполнителей</a>
                </div>
            </div>
        </div>
    </section>

    <section class="songs">
        <div class="container-black">
            <div class="sjimator">
                <br />
                <div class="singers-title white">ПЕСНИ</div>
                <br />
                <br /> 
                <div class="eight-songs">
                    <?php
                    $link = db_connect();
                    $statusSql = songs_status_public_sql($link, 'songs');
                    $singerStatusSql = singers_status_public_sql($link, 'singers');
                    $query = "SELECT songs.abbr, songs.name, songs.id_singers, songs.if_chords, songs.if_translate, songs.yt, singers.abbr AS singer_abbr, singers.name AS singer_name FROM songs LEFT JOIN singers ON singers.id = songs.id_singers WHERE 1=1 $statusSql $singerStatusSql ORDER BY songs.id DESC LIMIT 8";
                    $result = mysqli_query($link, $query) or die("Ошибка " . mysqli_error($link));
                    while ($row2 = mysqli_fetch_array($result)) {
                        $song_abbr[] = $row2['abbr'];
                        $song_name[] = $row2['name'];
                        $song_singer[] = $row2['id_singers'];
                        $song_singer_abbr[] = $row2['singer_abbr'];
                        $song_singer_name[] = $row2['singer_name'];
                        $if_chords[] = $row2['if_chords'];
                        $if_translate[] = $row2['if_translate'];
                        $yt[] = $row2['yt'];
                    }
                    mysqli_close($link);
                    for ($i = 0; $i < (isset($song_abbr) ? count($song_abbr) : 0); $i++) { ?>
                        <div class="songbox">
                            <a class="songbox-link" href="././a_song.php?id=<?php echo $song_abbr[$i]; ?>">
                                <div class="songbox-singer">
                                    <div style="background-image: url('./img/singers/<?php echo $song_singer_abbr[$i]; ?>.jpg');" class="songbox-singer-photo">
                                    </div>
                                    <div class="songbox-singer-info">
                                        <div class="songbox-singer-song">
                                            <?php
                                            echo $song_name[$i];
                                            ?>
                                        </div>
                                        <div class="songbox-singer-singer">
                                            <?php
                                            echo $song_singer_name[$i];
                                            ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="songbox-icons">
                                    <?php

                                    if ($if_chords[$i] == 1) {
                                        echo "<div class='songbox-icon-chords' title='есть аккорды'></div>";
                                    } else {
                                        echo "<div class='songbox-icon-text'></div>";
                                    }

                                    if (!empty($yt[$i])) {
                                        echo "<div class='songbox-icon-yt' title='есть видео'></div>";
                                    } else {
                                        echo "";
                                    }

                                    if ($if_translate[$i] == 1) {
                                        echo "<div class='songbox-icon-language' title='есть перевод'></div>";
                                    } else {
                                        echo "";
                                    }

                                    ?>
                                </div>
                            </a>
                        </div>
                    <?php
                    } ?>

                </div>
                <br />
                <div class="singers-showall">
                    <a href="./songs.php" class="singers-showall_link white-hover">Показать все песни</a>
                </div>


            </div>
        </div>
    </section>

    <section class="news">
        <div class="container-white">

            <div class="sjimator">

                <div class="singers-title">НОВОСТИ</div>
                <br />
                <div class="">
                    <div class="news-table">
                        <ul class="news__list autoplay2">
                            <?php
                            $link = db_connect();
                            $query = "SELECT abbr, name, intro FROM news ORDER BY id DESC LIMIT 3";
                            $result = mysqli_query($link, $query) or die("Ошибка " . mysqli_error($link));
                            while ($row3 = mysqli_fetch_array($result)) {
                                $news_abbr[] = $row3['abbr'];
                                $news_name[] = $row3['name'];
                                $news_intro[] = $row3['intro'];
                            }
                            mysqli_close($link);
                            for ($i = 0; $i < (isset($news_abbr) ? count($news_abbr) : 0); $i++) { ?>
                                <li class="news__item">
                                    <div class="news__content">
                                        <img src="./img/news/<?php echo $news_abbr[$i];?>.jpg" alt="t-shirt" class="news__img">
                                        <a class="news_link" href="././a_news.php?id=<?php echo $news_abbr[$i]; ?>">
                                            <div class="news__disc">
                                                <div class="news__disc-title">
                                                    <?php echo $news_name[$i]; ?>
                                                </div>
                                                <div class="news__disc-text">
                                                    <?php 
                                                    echo mb_substr($news_intro[$i], 0, 150, 'UTF-8') . '...';
                                                    ?>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </li>
                            <?php } ?>
                        </ul>

                    </div>
                    <br />
                    <div class="singers-showall">
                        <a href="./news.php" class="singers-showall_link black-hover">Показать все новости</a>
                    </div>
                </div>


            </div>
    </section>

    <section class="instruments">
        <div class="container-black">

            <div class="sjimator">

                <div class="singers-title white">ИНСТРУМЕНТЫ</div>
                <br />
                <ul class="inst__list">
                    <?php
                    $link = db_connect();
                    $query = "SELECT id, abbr, name, price FROM instruments ORDER BY id DESC LIMIT 3";
                    $result = mysqli_query($link, $query) or die("Ошибка " . mysqli_error($link));
                    while ($row4 = mysqli_fetch_array($result)) {
                        $inst_id[] = $row4['id'];
                        $inst_abbr[] = $row4['abbr'];
                        $inst_name[] = $row4['name'];
                        $inst_price[] = $row4['price'];
                    }
                    mysqli_close($link);
                    for ($i = 0; $i < (isset($inst_id) ? count($inst_id) : 0); $i++) { ?>
                        <a class="inst_link" href="././a_instrument.php?id=<?php echo $inst_id[$i];?>">
                            <li class="inst__item">
                                <div class="inst__img-block">
                                    <img class="inst__img" src="./img/instruments/<?php echo $inst_id[$i];?>.jpg">
                                </div>
                                <div class="inst__disc">
                                    <div class="inst__disc-text">
                                        <?php echo $inst_name[$i]; ?>
                                    </div>
                                    <div class="inst__disc-price">
                                        <?php echo $inst_price[$i]; ?>
                                    </div>
                                </div>
                            </li>
                        </a>
                    <?php } ?>
                </ul>
                <div class="singers-showall">
                    <a href="./instruments.php" class="singers-showall_link white-hover">Показать все инструменты</a>
                </div>
            </div>
        </div>
    </section>

    <section class="contactUs">
        <div class="container-white">
            <div class="sjimator">
                <?php
                // define variables and set to empty values
                $name = $email = $msg = $number = "";
                $emailErr = $msgErr = "";
                $canSubmit = false;


                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $canSubmit = csrf_is_valid(isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '') && empty($_POST['website']);
                    if (!$canSubmit) {
                        $msgErr = "Не удалось проверить форму. Обновите страницу и попробуйте снова.";
                    }
                    if ($canSubmit && !form_rate_limit_allows('index_contact')) {
                        $canSubmit = false;
                        $msgErr = "Сообщение уже отправлялось недавно. Подождите немного.";
                    }
                    $name = test_input(isset($_POST["name"]) ? $_POST["name"] : '');
                    if (empty($_POST["email"])) {
                        $emailErr = "Email обязателен";
                    } else {
                        $email = test_input($_POST["email"]);
                        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                            $emailErr = "Введите корректный Email";
                            $canSubmit = false;
                        }
                    }
                    $number = test_input(isset($_POST["number"]) ? $_POST["number"] : '');
                    if (empty($_POST["msg"])) {
                        $msgErr = "Сообщение обязательно";
                    } else {
                        $msg = test_input($_POST["msg"]);
                    }
                }

                function test_input($data)
                {
                    $data = trim($data);
                    $data = stripslashes($data);
                    $data = htmlspecialchars($data);
                    return $data;
                } ?>

                <div class="singers-title">НАПИШИТЕ НАМ</div>
                <div class="singers-text">Заполните форму.<br /> Поля с * обязательны</div>
                <div class="contactus">
                    <form action="index.php" method="post">
                        <?php echo csrf_field(); ?>
                        <label class="contactus-website" aria-hidden="true">
                            <span>Website</span>
                            <input type="text" name="website" tabindex="-1" autocomplete="off">
                        </label>
                        <div class="contactus-main">
                            <div class="contactus-main-info">
                                <input type="text" name="name" class="input_style" placeholder="Имя">
                                
                                <input type="email" name="email" class="input_style" placeholder="Email *" required>
                                <div class="error"><?php echo $emailErr; ?></div>
                                <input type="text" name="number" class="input_style" placeholder="Номер">
                            </div>
                            <div class="contactus-main-msg">
                                <textarea name="msg" placeholder="Ваше сообщение *" required></textarea>
                                <div class="error"><?php echo $msgErr; ?></div>
                            </div>
                        </div>
                        <div class="contactus-btn">
                            <input type="submit" class="submit-btn" value="Отправить">
                        </div>
                    </form>
                </div>
                <?php

                //the message
                $to = "shoooberoni@gmail.com";
                $subject = "from_Sado_website";
                $msg_summ = $name . " " . $email . " " . $number . " " . $msg;

                if ($canSubmit && $email !== "" && $msg !== "") {
                    form_rate_limit_mark('index_contact');
                    if (mail($to, $subject, $msg_summ)) {
                        echo("Ваше сообщение успешно отправлено ...");
                     } else {
                        echo("Ваше сообщение отправлено не было...");
                     }
                }
                ?>
            </div>
        </div>
    </section>

    <section class="footer">
        <div class="container-black">
            <div class="sjimator">

                <footer class="footer-align">
                    <?php include("footer.html"); ?>
                </footer>
            </div>
        </div>
    </section>


    <!-- listalka -->
    <script type="text/javascript" src="slick/jquery-1.11.0.min.js"></script>
    <script type="text/javascript" src="slick/jquery-migrate-1.2.1.min.js"></script>
    <script type="text/javascript" src="slick/slick.min.js"></script>


    <script type="text/javascript">
        function isMobile() {
            return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
        }

        if (isMobile()) {

            $('.autoplay').slick({
                slidesToShow: 1,
                slidesToScroll: 1,
                dots: true,
                arrows: true,
            });

            $('.autoplay2').slick({
                slidesToShow: 1,
                slidesToScroll: 1,
                dots: true,
                arrows: true,
            });

        }

        if (!isMobile()) {

            $('.autoplay').slick({
                slidesToShow: 3,
                slidesToScroll: 1,
                dots: true,
                arrows: true,
            });

            $('.autoplay2').slick({
                slidesToShow: 2,
                slidesToScroll: 1,
                dots: true,
                arrows: true,
            });

        }
    </script>

</body>

</html>
