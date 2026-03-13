<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

?>

<h2>Dashboard</h2>

Welcome <?php echo $_SESSION['user']; ?>

<br><br>

<?php

if(isset($_COOKIE['username'])){
    echo "Cookie stored username: " . $_COOKIE['username'];
}

?>

<br><br>

<a href="logout.php">Logout</a>