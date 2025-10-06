<?php 
session_start();
include('database.php');

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM user WHERE username = '$username'";
$result = $connection->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    // Debug (optional)
    print_r($row);

    if (password_verify($password, $row['password'])) {
        $_SESSION['username'] = $username;
        echo "Login successful!";
        header("Location: display.html");
        exit();
    } else {
        echo "Incorrect Password";
    }
} else {
    echo "Invalid username";
}

$connection->close();
?>
