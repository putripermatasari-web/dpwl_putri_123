
<?php
session_start();

$_SESSION['id_admin'] = 1;
$_SESSION['username'] = 'admin';

echo "Session berhasil dibuat!<br>";
echo "ID Admin: " . $_SESSION['id_admin'] . "<br>";
echo "Username: " . $_SESSION['username'];
?>
