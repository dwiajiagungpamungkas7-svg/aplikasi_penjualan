<?php
require_once 'config/database.php';
require_once 'lib/auth.php';

if (isLoggedIn()) {
    header('Location: admin/index.php');
} else {
    header('Location: login.php');
}
exit;
?>