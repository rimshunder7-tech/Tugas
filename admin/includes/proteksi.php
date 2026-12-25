<?php
// dipasang paling atas di setiap halaman admin selain login
require_once __DIR__ . '/../../includes/crud.php';
if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
header('Cache-Control: no-store');
