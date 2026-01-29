<?php
$dbhost = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "loginsampledb1";

if (!$con = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname)) {
   die("fuck you");
}
?>