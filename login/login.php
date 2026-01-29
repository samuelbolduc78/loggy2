<?php
session_start();
include("conn.php");
include("func.php");
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $user = $_POST['user'];
    $pwd = $_POST['pwd'];
    if (!empty($user) && !empty($pwd) && !is_numeric($user)) {
        $query = "select * from users where user_name = '$user' limit 1";
        $result = mysqli_query($con, $query);
        if ($result) {
            if ($result && mysqli_num_rows($result) > 0) {
                $user_data = mysqli_fetch_assoc($result);
                if ($user_data['pwd'] === $pwd) {
                    $_SESSION['user_id'] = $user_data['user_id'];
                    header("Location: newpage.php");
                    die;
                }
            }
        }
        echo "Wrong username or password!";
    } else {

        echo "Please enter some valid info";
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
</head>

<body>
    <section class="land-p">
        <h1>Welcome!</h1>

        <form action="" method="post">
            <label class="userp" for="user">User<input type="text" name="user" /></label>
            <label class="userp" for="user">Pwd<input type="text" name="pwd" /></label>
            <div class="beaut">
                <a href="signup.php" class="material-symbols-outlined" id="person">person</a>
                <button type="submit" class="material-symbols-outlined" id="house">house</button>

            </div>
        </form>
    </section>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Zen+Dots&display=swap');

        :root {
            --cm-t:
                --cm-t: --cm-t: --cm-t: --cm-t: --cm-t: --cm-t: --cm-t: --cm-t: --cm-t: --cm-t:
        }

        .beaut {
            flex-direction: column;
            text-align: center;
        }

        #house {
            font-size: 20rem;
            color: rgb(27, 27, 27);
            border-radius: 5rem;
            border: #272525 solid 2rem;
            background-color: #24232300;
            cursor: pointer;
        }

        #person {
            font-size: 10rem;
            color: rgb(27, 27, 27);
        }

        body {
            max-width: 360px;
            min-height: 100vh;
            margin: 0;
            justify-self: center;
            background: linear-gradient(120deg, rgb(19, 18, 18) 50%, rgb(68, 66, 66) 80%);
        }

        .land-p {
            justify-items: center;
            align-content: center;
        }

        h1 {
            text-align: center;
            font-size: 3.5rem;
            color: rgb(224, 218, 218);
            font-family: "Zen Dots", sans-serif;
        }

        form {
            justify-self: center;
            flex-direction: column;
            display: flex;
            gap: 7.5rem;

        }

        input {
            padding: 1rem;
            width: 20rem;
            border: 0.2rem solid rgb(161, 161, 161);
            border-radius: 0.5rem;
            background-color: rgb(59, 53, 53);
            color: beige;
        }

        label {
            color: rgb(224, 218, 218);
            font-family: "Zen Dots", sans-serif;
        }
    </style>
    <script>

    </script>
</body>

</html>