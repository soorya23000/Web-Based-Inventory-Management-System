<?php
include "config.php";

if ($_POST) {
    $u = $_POST['username'];
    $p = $_POST['password'];

    $q = $conn->query("SELECT * FROM users WHERE username='$u'");
    if ($q->num_rows == 1) {
        $user = $q->fetch_assoc();
        if (password_verify($p, $user['password'])) {
            $_SESSION['user'] = $user['username'];
            header("Location: dashboard.php");
            exit();
        }
    }
    echo "Login failed";
}
?>

<h2>Login</h2>
<form method="POST">
    <input name="username" placeholder="Username"><br><br>
    <input name="password" type="password" placeholder="Password"><br><br>
    <button type="submit">Login</button>
</form>
