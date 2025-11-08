<?php
require_once __DIR__ . '/../src/lib/auth.php';
logout();
header('Location: /fire-alert/public/login.php');
exit;
