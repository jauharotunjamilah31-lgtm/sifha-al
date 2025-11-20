<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php"); // Redirect ke login jika belum login
    exit();
}

echo "Welcome " . $_SESSION['username'] . "!<br>";
echo "<a href='logout.php'>Logout</a>"; // Tombol logout
?>
