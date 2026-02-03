<?php


session_start();


if (!isset($_SESSION['UserID']) && !isset($_SESSION['UserTable'])) {
    header("Location: index.php");
    exit();
}


//session over
session_destroy();


header("Location: index.php");


?>