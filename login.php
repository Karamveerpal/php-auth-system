<?php

session_start();

require_once 'config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("
        SELECT * FROM users
        WHERE email=?
    ");

    $stmt->execute([$email]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (
        $user &&
        password_verify(
            $password,
            $user['password']
        )
    ) {

        $_SESSION['user_id'] = $user['id'];

        $_SESSION['user_name'] = $user['name'];

        header("Location: dashboard.php");
        exit;

    } else {

        $error = "Invalid credentials";
    }
}
?>

<!DOCTYPE html>
<html>
<body>

<h2>Login</h2>

<p><?php echo $error; ?></p>

<form method="post">

    Email:
    <input type="email" name="email"><br><br>

    Password:
    <input type="password" name="password"><br><br>

    <button type="submit">
        Login
    </button>

</form>

</body>
</html>