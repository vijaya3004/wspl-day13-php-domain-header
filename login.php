<?php
require 'auth.php';

$error = '';
$name = is_string($_COOKIE['remember_name'] ?? null) ? $_COOKIE['remember_name'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = is_string($_POST['name'] ?? null) ? trim($_POST['name']) : '';
    if ($name === '') {
        $error = 'Enter your name to log in.';
    } else {
        session_regenerate_id(true); // prevents session fixation
        $_SESSION['name'] = $name;
        setcookie('remember_name', $name, [
            'expires'  => time() + 60 * 60 * 24 * 30,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        header('Location: dashboard.php');
        exit;
    }
}

page_start('Log in');
?>
<h1>Client login</h1>
<?php if ($error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif; ?>
<form method="post" action="login.php">
    <label for="name">Your name</label>
    <input id="name" name="name" value="<?= e($name) ?>" maxlength="50" required autofocus>
    <button type="submit">Log in</button>
</form>
<?php page_end();