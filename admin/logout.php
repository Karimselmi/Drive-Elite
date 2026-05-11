<?php
require_once __DIR__ . '/../config/db.php';
session_destroy();
header('Location: /car-rental/index.php');
exit;
?>