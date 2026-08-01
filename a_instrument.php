<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/normalize.css">
    <link rel="stylesheet" href="./css/landingPage.css">
    <link rel="stylesheet" href="./css/a_instrument.css">
    <?php
    $x = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    ?>
</head>
<body>
    <?php
    require_once __DIR__ . '/db.php';
    $link = db_connect();
    $query = "SELECT id, name, price, description FROM instruments WHERE id = '$x'";
    $result = mysqli_query($link, $query) or die("Ошибка " . mysqli_error($link));
    while ($row = mysqli_fetch_array($result)) {
        $inst_id = $row['id'];
        $inst_name = $row['name'];
        $inst_price = $row['price'];
        $inst_desc = $row['description'];
    }
    mysqli_close($link); ?>
   <title><?php echo $inst_name; ?></title>

   <!--top menu-->
   <section class="header">
        <div class="container-black">
            <header>
                <?php include("header.html"); ?>
            </header>
        </div>
    </section>

    <div class="sjimator">
        <div class="above_inst">
            <div class="inst_photo" style="background-image: url('./img/instruments/<?php echo $inst_id;?>.jpg');"></div>
            <div class="inst_name"><?php echo $inst_name;?></div>
            <div class="inst_name"><?php echo $inst_price;?></div>
        </div>
        <div class="inst_price"><?php echo $inst_desc;?></div>
    </div>

    <!--footer-->
    <section class="footer inst_footer">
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
