<?php
define('IN_ECS', true);
require(dirname(__FILE__) . '/includes/init.php');

// 初始化session
if (!isset($_SESSION)) {
    session_start();
}

// 接收前端传递的slug并记录到session
if (isset($_GET['slug']) && !empty($_GET['slug'])) {
    $slug = trim($_GET['slug']);
    $_SESSION['current_sales_slug'] = $slug;
    echo json_encode(['status' => 'success', 'slug' => $slug]);
    exit;
}

echo json_encode(['status' => 'error']);
exit;
?>