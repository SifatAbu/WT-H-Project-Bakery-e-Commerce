<?php
session_start();

$valid_username = "customer";
$valid_password = "cake123";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username === $valid_username && $password === $valid_password) {
        $_SESSION['username'] = $username;

        echo "<script>
                alert('Login Successful!');
                window.location.href='home.php';
              </script>";
        exit();
    } else {
        echo "<script>alert('Invalid Username or Password!');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cake Shop Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Login to Cake Shop</h2>
        <form method="post" action="">
            <input type="text" name="username" placeholder="Username" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>
