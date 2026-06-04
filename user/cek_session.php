<?php
session_start();
echo "<h2>Session Data:</h2>";
echo "<pre>";
echo "user_id: " . ($_SESSION['user_id'] ?? 'TIDAK ADA') . "\n";
echo "user_nama: " . ($_SESSION['user_nama'] ?? 'TIDAK ADA') . "\n";
echo "role: " . ($_SESSION['role'] ?? 'TIDAK ADA') . "\n";
echo "session_id: " . session_id() . "\n";
echo "</pre>";

echo "<h2>Cookie Data:</h2>";
echo "<pre>";
print_r($_COOKIE);
echo "</pre>";

echo "<br><a href='logout.php'>Logout</a> | <a href='payment.php'>Coba Payment</a>";
?>