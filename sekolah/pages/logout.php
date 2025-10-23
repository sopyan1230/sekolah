<?php
require_once 'includes/functions.php';

session_destroy();
showMessage('success', 'Anda telah berhasil logout!');
header("Location: index.php?page=login");
exit;
?>