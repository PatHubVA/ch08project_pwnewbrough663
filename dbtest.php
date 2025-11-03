<?php
$conn = mysqli_connect('localhost', 'root', '', 'pats-base');
if (!$conn) {
    die('❌ Connection failed: ' . mysqli_connect_error());
}
echo '✅ Database connection successful!';
?>
