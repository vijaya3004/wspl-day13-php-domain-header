<?php
require 'auth.php';
$name = require_login();
page_start('Billing');
nav();
?>
<h1>Billing for <?= e($name) ?></h1>
<p>Hello, <?= e($name) ?>. You have no invoices yet.</p>
<?php page_end();