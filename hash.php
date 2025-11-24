<?php
// hash.php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'];

    // Hash password
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    echo "<b>Password asli:</b> $password<br>";
    echo "<b>Password hashed:</b> $hashed<br>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hash Password</title>
</head>
<body>

<h2>Hash Password Generator</h2>

<form method="POST">
    <label>Password:</label><br>
    <input type="text" name="password" required>
    <button type="submit">Generate Hash</button>
</form>

</body>
</html>