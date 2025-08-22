
<?php

session_start();
session_destroy();
$url = 'login_admin.php';
header('location: ' . $url);

?>