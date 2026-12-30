<?php
session_start();

function e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function require_login(): string {
    if (empty($_SESSION['name'])) {
        header('Location: login.php');
        exit;
    }
    return $_SESSION['name'];
}

function page_start(string $title): void {
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8">'
       . '<meta name="viewport" content="width=device-width, initial-scale=1">'
       . '<title>' . e($title) . '</title><link rel="stylesheet" href="style.css"></head><body><main>';
}

function page_end(): void {
    echo '</main></body></html>';
}

function nav(): void {
    echo '<nav><a href="dashboard.php">Dashboard</a> <a href="billing.php">Billing</a> <a href="logout.php">Log out</a></nav>';
}