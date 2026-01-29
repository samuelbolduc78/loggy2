<?php
session_start();
$_SESSION;
include("conn.php");
include("func.php");
$user_data = check_login($con);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />

</head>

<body>
    <h1 class="welcometxt">Hello, <?php echo $user_data['user_name']; ?>!</h1>
</body>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Zen+Dots&display=swap');

    @keyframes start1 {
        0% {
            translate: -80rem;

        }



        100% {
            text-align: center;


        }
    }

    .welcometxt {
        font-family: "Zen Dots", sans-serif;
        animation: start1 1.5s;
        text-align: center;
        color: #b9b4b4;

    }

    body {
        max-width: 360px;
        min-height: 100vh;
        margin: 0 auto;
        justify-self: center;
        overflow: hidden;
        background: linear-gradient(120deg, rgb(19, 18, 18) 50%, rgb(68, 66, 66) 80%);
    }
</style>

</html>