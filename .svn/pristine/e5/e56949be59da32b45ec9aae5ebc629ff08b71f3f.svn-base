<?php
define('IN_ECS', true);

require(dirname(__FILE__) . '/includes/init.php');
require_once(dirname(__FILE__) . '/includes/lib_slug.php');

// ========== 新增：初始化session（用于记录用户当前sales活动） ==========
if (!isset($_SESSION)) {
    session_start();
}

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = trim($path, '/');
// 去掉可能的 .html
$path = preg_replace('/\.html$/', '', $path);

/**
 * 支援：
 * /product/{slug}
 * /guide/{slug}
 * /category/{slug}
 /sales/{slug}
 /topics/{slug}
 * /brand/{slug}  (可先只做 404 或跳到品牌頁)
 */

// ========== 修复BUG：纯/sales访问时，优先从session恢复当前活动 ==========
if ($path === 'sales') {
    $current_sales_slug = '';
    // 1. 优先解析slug参数（兼容/sales?slug=xxx）
    if (isset($_GET['slug'])) {
        $current_sales_slug = trim($_GET['slug']);
        // 记录到session，供刷新时使用
        $_SESSION['current_sales_slug'] = $current_sales_slug;
    }
    // 2. 无参数时，从session恢复用户上次访问的活动
    elseif (isset($_SESSION['current_sales_slug']) && !empty($_SESSION['current_sales_slug'])) {
        $current_sales_slug = $_SESSION['current_sales_slug'];
    }
    // 3. 无session时，用默认活动
    else {
        $current_sales_slug = '1685000'; // 默认活动slug
    }

    // 解析活动slug（复用原有逻辑）
    $fixed_sales_map = [
        'package' => 'package.php',
        'promote' => 'promote.php',
        'volume' => 'volume.php',
        'group_buy' => 'group_buy.php',
        '1685000' => '1685000', // 补充默认活动映射
        '375' => '375',
        'mollifix-55' => 'mollifix-55',
        'items-23' => 'items-23',
        '99475' => '99475',
        '89' => '89',
        '88-2' => '88-2',
        '7' => '7',
        'botani85' => 'botani85'
    ];

    // 处理固定页面
    if (isset($fixed_sales_map[$current_sales_slug]) && $fixed_sales_map[$current_sales_slug] !== $current_sales_slug) {
        require(dirname(__FILE__) . '/' . $fixed_sales_map[$current_sales_slug]);
        exit;
    }
    // 处理动态活动
    else {
        $slug_escaped = mysqli_real_escape_string($db->link_id, $current_sales_slug);
        $id = $db->getOne("SELECT act_id FROM ecs_favourable_activity WHERE slug='$slug_escaped' LIMIT 1");
        if ($id) {
            $_GET['id'] = intval($id);
            $_REQUEST['id'] = $_GET['id'];
            $_REQUEST['step'] = 'show_goods';
            $_GET['step'] = 'show_goods';
            require(dirname(__FILE__) . '/activity_son.php');
            exit;
        }
    }
}

// ========== 原有product逻辑（完全未改动） ==========
if (preg_match('#^product/([a-z0-9\-]+)$#', $path, $m)) {
    $slug = mysqli_real_escape_string($db->link_id, $m[1]);
    $id = $db->getOne("SELECT goods_id FROM ecs_goods WHERE slug='$slug' LIMIT 1");
    if ($id) {
        $_GET['id'] = intval($id);
		$_REQUEST['id'] = $_GET['id'];
        require(dirname(__FILE__) . '/goods.php');
        exit;
    }
}
// ========== 原有guide逻辑（完全未改动） ==========
elseif (preg_match('#^guide/([a-z0-9\-]+)$#', $path, $m)) {
    $slug = mysqli_real_escape_string($db->link_id, $m[1]);
    $id = $db->getOne("SELECT article_id FROM ecs_article WHERE slug='$slug' LIMIT 1");
    if ($id) {
        $_GET['id'] = intval($id);
		$_REQUEST['id'] = $_GET['id'];
        require(dirname(__FILE__) . '/article.php');
        exit;
    }
}
// ========== 原有category逻辑（完全未改动） ==========
elseif (preg_match('#^category/([a-z0-9\-]+)$#', $path, $m)) {
    $slug = mysqli_real_escape_string($db->link_id, $m[1]);
    $id = $db->getOne("SELECT cat_id FROM ecs_category WHERE slug='$slug' LIMIT 1");
    if ($id) {
        $_GET['id'] = intval($id);
		$_REQUEST['id'] = $_GET['id'];
        require(dirname(__FILE__) . '/category.php');
        exit;
    }
}
// ========== 原有topics逻辑（完全未改动） ==========
elseif (preg_match('#^topics/([a-z0-9\-]+)$#', $path, $m)) {
    $slug = mysqli_real_escape_string($db->link_id, $m[1]);
    $id = $db->getOne("SELECT cat_id FROM ecs_article_cat WHERE slug='$slug' LIMIT 1");
    if ($id) {
        $_GET['id'] = intval($id);
		$_REQUEST['id'] = $_GET['id'];
        require(dirname(__FILE__) . '/article_cat.php');
        exit;
    }
}
// ========== 原有sales逻辑（新增session记录） ==========
elseif (preg_match('#^sales/([a-z0-9\-_]+)$#', $path, $m)) {
    $slug = $m[1];
    // 记录当前活动到session
    $_SESSION['current_sales_slug'] = $slug;

    $fixed_sales_map = [
        'package' => 'package.php',
        'promote' => 'promote.php',
        'volume' => 'volume.php',
        'group_buy' => 'group_buy.php'
    ];
    if (isset($fixed_sales_map[$slug])) {
        require(dirname(__FILE__) . '/' . $fixed_sales_map[$slug]);
        exit;
    }
    
    $slug_escaped = mysqli_real_escape_string($db->link_id, $slug);
    $id = $db->getOne("SELECT act_id FROM ecs_favourable_activity WHERE slug='$slug_escaped' LIMIT 1");
    if ($id) {
        $_GET['id'] = intval($id);
		$_REQUEST['id'] = $_GET['id']; 
		$_REQUEST['step'] = 'show_goods';
		$_GET['step'] = 'show_goods';
        require(dirname(__FILE__) . '/activity_son.php');
        exit;
    }
}
// ========== 原有brand逻辑（完全未改动） ==========
elseif (preg_match('#^brand/([a-z0-9\-]+)$#', $path, $m)) {
    // 暫時：404
}

/* 404 */
header("HTTP/1.0 404 Not Found");
echo "404 Not Found";
exit;
?>