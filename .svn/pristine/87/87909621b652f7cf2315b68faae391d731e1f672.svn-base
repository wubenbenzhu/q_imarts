<?php
// http_redirect.php
define('IN_ECS', true);
require(dirname(__FILE__) . '/includes/init.php');
require_once(dirname(__FILE__) . '/includes/lib_slug.php');

// ========== 第一步：优先处理固定活动页面的重定向（无数据库查询） ==========
// 固定页面映射：旧PHP文件 → 新slug路径
$fixed_sales_redirect = [
    'package' => '/sales/package',
    'promote' => '/sales/promote',
    'volume' => '/sales/volume',
    'group_buy' => '/sales/group_buy'
];

// 获取当前访问的PHP文件名（比如访问package.php，就提取出package）
$request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$request_file = basename($request_uri, '.php');

// 如果是固定活动页面，直接301重定向，无需查数据库
if (isset($fixed_sales_redirect[$request_file])) {
    $new_url = 'https://www.qunmara.com' . $fixed_sales_redirect[$request_file];
    header('HTTP/1.1 301 Moved Permanently');
    header('Location: ' . $new_url);
    exit();
}

// ========== 第二步：处理需要查数据库的动态页面（原有逻辑保留） ==========
$type = isset($_GET['type']) ? $_GET['type'] : '';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// 修正表名：去掉 ecs_ 前缀（仅处理需要查数据库的动态页面）
$type_map = array(
    'article'     => array('article', 'article_id', '/guide'),        // 原 'ecs_article'
    'goods'       => array('goods', 'goods_id', '/product'),         // 原 'ecs_goods'
    'category'    => array('category', 'cat_id', '/category'),       // 原 'ecs_category'
    'activity'    => array('favourable_activity', 'act_id', '/sales'), // 动态活动（需要查slug）
    'article_cat' => array('article_cat', 'cat_id', '/topics'),      // 原 'ecs_article_cat'
);

// 仅处理有type且有id的动态页面重定向
if (array_key_exists($type, $type_map) && $id > 0) {
    $config = $type_map[$type];
    $table = $config[0];
    $field = $config[1];
    $base_path = $config[2];

    // 查询 slug - 仅动态页面需要查数据库
    $sql = "SELECT slug FROM " . $GLOBALS['ecs']->table($table) . " WHERE " . $field . " = '" . $id . "' LIMIT 1";
    $slug = $GLOBALS['db']->getOne($sql);

    if ($slug) {
        // 构建新的完整URL
        $new_url = 'https://www.qunmara.com' . $base_path . '/' . $slug;
        // 发送301永久重定向头
        header('HTTP/1.1 301 Moved Permanently');
        header('Location: ' . $new_url);
        exit();
    }
}

// ========== 第三步：未匹配到任何规则，跳转到首页 ==========
header('Location: https://www.qunmara.com/');
exit();
?>