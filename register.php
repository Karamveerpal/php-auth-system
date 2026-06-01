<?php
require_once 'config/database.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $hashedPassword = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    $stmt = $conn->prepare("
        INSERT INTO users(name,email,password)
        VALUES(?,?,?)
    ");

    if ($stmt->execute([
        $name,
        $email,
        $hashedPassword
    ])) {
        $message = "User registered successfully";
    }
}
?>

<!DOCTYPE html>
<html>
<body>

<h2>Register</h2>

<p><?php echo $message; ?></p>

<form method="post">

    Name:
    <input type="text" name="name"><br><br>

    Email:
    <input type="email" name="email"><br><br>

    Password:
    <input type="password" name="password"><br><br>

    <button type="submit">
        Register
    </button>

</form>

</body>
</html>