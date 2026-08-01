<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Новости</title>
    <link rel="stylesheet" href="./css/normalize.css">
    <link rel="stylesheet" href="./css/landingPage.css">
    <link rel="stylesheet" href="./css/news.css">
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
        $link = db_connect();
        $query ="SELECT abbr, name, intro FROM news ORDER BY id DESC";
        $result = mysqli_query($link, $query) or die("Ошибка " . mysqli_error($link));
        while($row = mysqli_fetch_array($result)) {
            $news_abbr[] = $row['abbr'];
            $news_name[] = $row['name'];
            $news_intro[] = $row['intro'];
        }
        mysqli_close($link);
    ?>
    <div class="sjimator-news">
        <div class="singers-title">НОВОСТИ</div>
        <div class="list_of_news">
        <?php
        for ($i = 0; $i < (isset($news_name) ? count($news_name) : 0); $i++){ ?>
            <a class="news_link" href="././a_news.php?id=<?php echo $news_abbr[$i];?>" >
            <div class="item_of_news">
                <div style="background-image: url('./img/news/<?php echo $news_abbr[$i];?>.jpg');" class="img_of_news" ></div>
                <div class="content_of_news">
                    <div class="title_of_news"><?php echo $news_name[$i];?> </div>
                    <div class="news_itself"><?php
                    echo mb_substr($news_intro[$i], 0, 250, 'UTF-8') . '...';
                    ?>
                    </div>
                </div>
            </div>
            </a>
        <?php } ?>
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
