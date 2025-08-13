<?php
require_once 'config.php';

// Xóa session
session_destroy();

// Redirect về trang chủ
header("Location: index.php");
exit();
?>