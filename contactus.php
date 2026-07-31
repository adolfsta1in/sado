<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Напишите нам</title>
    <link rel="stylesheet" href="./css/normalize.css">
    <link rel="stylesheet" href="./css/landingPage.css">
    <link rel="stylesheet" href="./css/contactus.css">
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

    <section class="contactUs">
        <div class="container-white">
            <div class="sjimator">
            <?php
                // define variables and set to empty values
                $name = $email = $msg = $number = "";
                $emailErr = $msgErr = "";

                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                      $name = test_input($_POST["name"]);
                      if (empty($_POST["email"])) {
                        $emailErr = "Email обязателен";
                      } else {
                        $email = test_input($_POST["email"]);
                      }
                      $number = test_input($_POST["number"]);
                      if (empty($_POST["msg"])) {
                        $msgErr = "Сообщение обязательно";
                      } else {
                        $msg = test_input($_POST["msg"]);
                      }
                }

                function test_input($data) {
                $data = trim($data);
                $data = stripslashes($data);
                $data = htmlspecialchars($data);
                return $data;
                }
            ?>
                <div class="singers-title">НАПИШИТЕ НАМ</div>
                <div class="singers-text">Заполните форму. Поля с * обязательны</div>
                <br /><br />
                <div class="contactus">
                    <form action="contactus.php" method="post">   
                        <div class="contactus-main">
                            <div class="contactus-main-info">
                                <input type="text" name="name" class="contactus-line input_style" placeholder="Имя" >
                                    <div class="error"><?php echo $nameErr;?></div>
                                <input type="email" name="email" class="input_style" placeholder="Email *">
                                    <div class="error"><?php echo $emailErr;?></div>
                                <input type="text" name="number" class="input_style" placeholder="Номер">     
                            </div> 
                            <div class="contactus-main-msg">
                            <textarea  type="text" name="msg" placeholder="Ваше сообщение *"></textarea>
                                <div class="error"><?php echo $msgErr;?></div>
                            </div>
                        </div>
                        <div class="contactus-btn">
                                <input type="submit" class="submit-btn" value="Отправить">
                        </div>
                    </form>
                </div>
                <?php 
                    echo $name;
                    echo "<br />";
                    echo $email;
                    echo "<br />";
                    echo $number;
                    echo "<br />";
                    echo $msg;
                    echo "<br />";
                    
                    //the message
                    $to = "shoooberoni@gmail.com";
                    $subject = "from_Sado_website";
                    // $headers = 'From: webmaster@example.com' . "\r\n" . phpversion();
                    $msg_summ=$name . " " . $email . " " . $number . " " . $msg;
                
                    if ($name !== "" and $email !== "" and $msg !== "") {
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
