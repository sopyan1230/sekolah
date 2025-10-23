<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'login';

switch ($page) {
case 'login':
require_once 'pages/login.php';
break;
case 'register':
require_once 'pages/register.php';
break;
case 'dashboard':
require_once 'pages/dashboard.php';
break;
case 'logout':
require_once 'pages/logout.php';
break;
case 'guru':
require_once 'pages/guru.php';
break;
case 'siswa':
require_once 'pages/siswa.php';
break;
default:
require_once 'pages/login.php';
break;
}
?>