
<?php
include 'header.php';

$domain = isset($_GET['domain']) ? trim($_GET['domain']) : '';
?>

<main>
    <h1>Domain Search Result</h1>

    <?php
    if ($domain != '') {
        echo "<p>Searching for " . htmlspecialchars($domain, ENT_QUOTES, 'UTF-8') . "</p>";
    } else {
        echo "<p>Please enter a domain name.</p>";
    }
    ?>

    <a href="index.php">Back to Home</a>
</main>

<?php include 'footer.php'; ?>
