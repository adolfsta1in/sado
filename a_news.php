<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/normalize.css">
    <link rel="stylesheet" href="./css/landingPage.css">
    <link rel="stylesheet" href="./css/a_news.css">
    <?php
    $x = isset($_GET['id']) ? $_GET['id'] : '';
    ?>
</head>
<body>
    <?php
    require_once __DIR__ . '/db.php';
    $link = db_connect();
    $x = mysqli_real_escape_string($link, $x);
    $query = "SELECT abbr, name, description FROM news WHERE abbr = '$x'";
    $result = mysqli_query($link, $query) or die("Ошибка " . mysqli_error($link));
    while ($row = mysqli_fetch_array($result)) {
        $news_abbr = $row['abbr'];
        $news_name = $row['name'];
        $news_desc = $row['description'];
    }
    mysqli_close($link); ?>
   <title><?php echo $news_name; ?></title>

   <!--top menu-->
   <section class="header">
        <div class="container-black">
            <header>
                <?php include("header.html"); ?>
            </header>
        </div>
    </section>

    <div class="sjimator">
        <div class="above_news">
            <div style="background-image: url('./img/news/<?php echo $news_abbr; ?>.jpg');" class="news_photo" ></div>
            <div class="news_name"><?php echo $news_name;?></div>
        </div>

        

        <div class="news_itself"><?php echo $news_desc;?></div>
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
