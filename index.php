
<?php
include 'header.php';

$thankYou = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';

    if ($name != '') {
        $thankYou = "Thank you, " . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . "! We will contact you soon.";
    }
}
?>

<main>
    <h1>Welcome to WSPL Hosting</h1>

    <h2>Search for a Domain</h2>

    <form action="search.php" method="GET">
        <label>Enter domain name:</label><br>
        <input type="text" name="domain" placeholder="Enter domain name" required>
        <br>
        <button type="submit">Search Domain</button>
    </form>

    <hr>

    <h2>Contact Sales</h2>

    <form action="index.php" method="POST">
        <label>Your Name:</label><br>
        <input type="text" name="name" placeholder="Enter your name" required>
        <br>
        <button type="submit">Contact Sales</button>
    </form>

    <p><?php echo $thankYou; ?></p>
</main>

<?php include 'footer.php'; ?>
