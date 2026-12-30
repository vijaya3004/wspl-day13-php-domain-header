<?php
require 'auth.php';
$name = require_login();
page_start('Dashboard');
nav();
?>
<h1>Welcome, <?= e($name) ?></h1>
<p>This is your dashboard.</p>
<?php page_end();