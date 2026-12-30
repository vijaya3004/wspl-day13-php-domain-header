<?php
require 'auth.php';

$_SESSION = [];
$p = session_get_cookie_params();
setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
session_destroy();

// remember_name is kept on purpose, so the login field stays pre-filled.
header('Location: login.php');
exit;