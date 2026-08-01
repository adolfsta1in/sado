<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Инструменты</title>
    <link rel="stylesheet" href="./css/normalize.css">
    <link rel="stylesheet" href="./css/landingPage.css">
    <link rel="stylesheet" href="./css/instruments.css">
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

    <!-- <section> -->
    <section class="singers">
        <div class="container-white">
        <?php
            require_once __DIR__ . '/db.php';

            if (isset($_GET['priceSet'])) {
                $priceSet = in_array($_GET['priceSet'], ['ASC', 'DESC'], true) ? $_GET['priceSet'] : 'ASC';
                $orderfilter = 'price';
            } else {
                $orderfilter = 'id';
                $priceSet = 'ASC';
            }
            $link = db_connect();
            $query ="SELECT id, abbr, name, price FROM instruments ORDER BY $orderfilter $priceSet";
            $result = mysqli_query($link, $query) or die("Ошибка " . mysqli_error($link));
            while($row4 = mysqli_fetch_array($result)) {
                $inst_id[] = $row4['id'];
                $inst_abbr[] = $row4['abbr'];
                $inst_name[] = $row4['name'];
                $inst_price[] = $row4['price'];
            }
            mysqli_close($link);
        ?>
            <div class="sjimator-on-page">
                <div class="main-cell">
                    <div class="inst_title">ИНСТРУМЕНТЫ</div> 
                    <div class="list_of_inst">
                        <?php
                        for ($i = 0; $i < (isset($inst_name) ? count($inst_name) : 0); $i++){ ?>
                            <a href="././a_instrument.php?id=<?php echo $inst_id[$i];?>" >
                            <div class="item_of_inst">
                                <div style="background-image: url('./img/instruments/<?php echo $inst_id[$i];?>.jpg');" class="img_of_inst"></div>
                                <div class="content_of_inst">
                                    <div class="name_of_inst"><?php echo $inst_name[$i];?> </div>
                                    <div class="price_of_inst"><?php echo $inst_price[$i] . " сомони"; ?></div>
                                </div>
                            </div>
                            </a>
                        <?php } ?>
                    </div>
                </div>    
                <div class="sidebar-cell">
                    <div class="sidebar">
                        <div class='filter-songs locate_middle'><span class='filter-songs-title'>СОРТИРОВКА:</span>
                            <p class="sidebar_text">По цене:</p>
                            <form method="get">
                                <input class="sidebar_item" type="radio" name="priceSet" value="ASC">По возрастающей<br/>
                                <input class="sidebar_item" type="radio" name="priceSet" value="DESC">По убывающей<br/>
                                <input class="filter-songs-button" value="Принять" type="submit" />
                            </form>
                        </div>
                    </div>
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
