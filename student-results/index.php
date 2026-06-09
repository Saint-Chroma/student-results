<?php
session_start();

if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $error = "Invalid request.";
    } else {
        $username = htmlspecialchars(trim($_POST['username']));
        $password = $_POST['password'];

        $users = json_decode(file_get_contents('data/users.json'), true);

        $found = false;
        foreach ($users as $user) {
            if ($user['username'] === $username && password_verify($password, $user['password'])) {
                $found = true;
                $_SESSION['username'] = $username;
                session_regenerate_id(true);
                header("Location: dashboard.php");
                exit();
            }
        }

        if (!$found) {
            $error = "Invalid username or password.";
        }
    }
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Login - Student Result System</title>
    <link rel="stylesheet" type="text/css" href="assets/style.css" />
</head>
<body>

<div class="login-container">
    <h2>Student Result System</h2>
    <h3>Login</h3>

    <?php if ($error): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="post" action="index.php" id="loginForm">
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>" />

        <label>Username</label>
        <input type="text" name="username" id="username" placeholder="Enter username" />

        <label>Password</label>
        <input type="password" name="password" id="password" placeholder="Enter password" />

        <button type="submit" onclick="return validateLogin()">Login</button>
    </form>
</div>

<script type="text/javascript" src="assets/script.js"></script>
</body>
</html>