<?php

    $username ="none";
    $phone = "none";
    $bread = "none";
    $meat = "none";
    $cheese = "none";
    $isBacon = "no";
    $isRomaine = "no";
    $isSpinach = "no";
    $isGreenPepper = "no";
    $isBananaPepper = "no";
    $isOnion = "no";
    $isTomato = "no";
    $side = "none";


    if(isset($_POST['username'])) {
        $username = $_POST['username'];
    }
    if(isset($_POST['phone'])) {
        $phone = $_POST['phone'];
    }
    if(isset($_POST['bread'])) {
        $bread = $_POST['bread'];
    }
    if(isset($_POST['meat'])) {
        $meat = $_POST['meat'];
    }
    if(isset($_POST['cheese'])) {
        $cheese = $_POST['cheese'];
    }
    if(isset($_POST['bacon'])) {
        $isBacon = "yes";
    }
    if(isset($_POST['romaine'])) {
        $isRomaine = "yes";
    }
    if(isset($_POST['spinach'])) {
        $isSpinach = "yes";
    }
    if(isset($_POST['greenPepper'])) {
        $isGreenPepper = "yes";
    }
    if(isset($_POST['bananaPepper'])) {
        $isBananaPepper = "yes";
    }
    if(isset($_POST['onion'])) {
        $isOnion = "yes";
    }
    if(isset($_POST['tomato'])) {
        $isTomato = "yes";
    }
    if(isset($_POST['side'])) {
        $side = $_POST['side'];
    }

    #Save to File
    $orders = fopen("data/orders.csv", "a") or die("Unable to open file!");
    $str = $username . "','" . $phone . "','" . $bread . "','" . $meat . "','" . $cheese . "','" . $isBacon . "','" . $isRomaine . "','" . $isSpinach . "','" . $isGreenPepper . "','" . $isBananaPepper . "','" . $isOnion . "','" . $isTomato . ",". $side . "\n";
    fwrite($orders, $str);
    fclose($orders);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Deli</title>

    <!-- FONTS -->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,500,600" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Cormorant:500,500i,700,700i" rel="stylesheet">
    <script src="https://use.fontawesome.com/12442888a1.js"></script>

    <!-- CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <!-- Header -->
    <header class="header header-fixed">
        <div class="logo-bar">
            <a class="logo-text" href="index.html">The Deli</a>
        </div>
        <nav class="nav-bar">
            <a href="order.html" class="nav-item">Order</a>
            <a href="" class="nav-item">About</a>
        </nav>
    </header>

    <!-- Thank You -->
    <div class="main">
        <div class="content-wrapper section">
            <div class="order">
                <h3>Order Confirmed</h3>
                <br>
                <h4>Name: <?php echo $username ?></h4>
                <h6>Phone: <?php echo $phone ?></h6>
                <hr>
                <p><strong>Bread:</strong><?php echo $bread ?></p>
                <p><strong>Meat:</strong><?php echo $meat ?></p>
                <p><strong>Cheese:</strong><?php echo $cheese ?></p>
                <p><strong>Extras:</strong>
                    <?php 
                        if($isBacon == "yes") { echo "bacon, "; }
                        if($isRomaine == "yes") { echo "romaine, "; }
                        if($isSpinach == "yes") { echo "spinach, "; } 
                        if($isGreenPepper == "yes") { echo "green pepper, "; }
                        if($isBananaPepper == "yes") { echo "banana pepper, "; }
                        if($isOnion == "yes") { echo "onion, "; }
                        if($isTomato == "yes") { echo "tomato, "; }
                    ?>
                </p>
                <p><strong>Side:</strong><?php echo $side ?></p>
                <hr>
                <h6>Total: $5.99</h6>
                <p class="lead">Payment is at Pickup</p>
            </div>
        </div>
    </div>

</body>
