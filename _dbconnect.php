<?php
$server = "localhost";
$username = "root";
$password = "";
$database = "quizapp";
$dbconnect = mysqli_connect($server, $username, $password, $database);
if(!$dbconnect){
    echo "error!" . mysqli_connect_error();
}
?>