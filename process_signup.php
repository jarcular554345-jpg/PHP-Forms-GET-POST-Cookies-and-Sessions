<?php

if($_SERVER["REQUEST_METHOD"] == "POST"){

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirm = $_POST['confirm_password'];

# Validation 1 - Required fields
if(empty($name) || empty($email) || empty($password)){
    echo "All fields are required";
    exit();
}

# Validation 2 - Email format
if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    echo "Invalid email format";
    exit();
}

# Validation 3 - Password confirmation
if($password != $confirm){
    echo "Passwords do not match";
    exit();
}

# Validation 4 - Minimum password length
if(strlen($password) < 6){
    echo "Password must be at least 6 characters";
    exit();
}

echo "Signup successful!<br>";

echo "<pre>";
print_r($_POST); // for screenshot of $_POST
echo "</pre>";

echo "<a href='login.php'>Go to Login</a>";

}
?>