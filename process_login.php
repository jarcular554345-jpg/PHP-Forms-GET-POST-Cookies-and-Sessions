<?php
session_start();

$username = $_GET['username'];
$password = $_GET['password'];

echo "<pre>";
print_r($_GET); 
echo "</pre>";


if($username == "admin" && $password == "123456"){

    # SESSION
    $_SESSION['user'] = $username;

    # COOKIE (1 hour)
    setcookie("username", $username, time() + 3600);

    header("Location: dashboard.php");

}else{

    echo "Invalid Login";

}
?>