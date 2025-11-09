<?php
session_start();
// Clear cookies
setcookie('tranzio_user', '', time() - 3600, '/');
setcookie('tranzio_role', '', time() - 3600, '/');
// Destroy session
session_destroy();
// Redirect to login page
header('Location: index.php');
exit;
?>