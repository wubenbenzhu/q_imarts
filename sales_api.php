<?php
/**
 * sales_api.php - 销售页面后端接口（支持rate_id/l等参数）
 * 无Cookie依赖，完整传递所有查询参数
 */
define('IN_ECS', true);
require(dirname(__FILE__) . '/includes/init.php');
require_once(dirname(__FILE__) . '/includes/lib_slug.php');

// 1. 获取并校验核心参数
$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';
if (empty($slug)) {
  header("HTTP/1.0 404 Not Found");
  echo '<div style="text-align:center; margin:50px 0;"><h1>404 页面不存在</h1><p>缺少必要的页面标识</p></div>';
  exit;
}

// 2. 提取并合并所有查询参数（rate_id、l等）到$_GET/$_REQUEST
$extraParams = $_GET;
unset($extraParams['slug']); // 移除slug，保留其他参数
foreach ($extraParams as $key => $value) {
  $_GET[$key] = $value;
  $_REQUEST[$key] = $value;
}

// 3. 匹配固定活动页面（package/promote/volume/group_buy）
$fixed_sales_map = [
  'package'   => 'package.php',
  'promote'   => 'promote.php',
  'volume'    => 'volume.php',
  'group_buy' => 'group_buy.php'
];
if (isset($fixed_sales_map[$slug])) {
  // 捕获业务文件输出内容
  ob_start();
  require(dirname(__FILE__) . '/' . $fixed_sales_map[$slug]);
  $content = ob_get_clean();
  echo $content;
  exit;
}

// 4. 匹配动态活动（如168500，对应ecs_favourable_activity表）
$slug_escaped = mysqli_real_escape_string($db->link_id, $slug);
$act_id = $db->getOne("SELECT act_id FROM ecs_favourable_activity WHERE slug='$slug_escaped' LIMIT 1");
if ($act_id) {
  // 设置activity_son.php所需参数
  $_GET['id'] = intval($act_id);
  $_REQUEST['id'] = $_GET['id'];
  $_REQUEST['step'] = 'show_goods';
  $_GET['step'] = 'show_goods';
  
  // 捕获activity_son.php输出内容
  ob_start();
  require(dirname(__FILE__) . '/activity_son.php');
  $content = ob_get_clean();
  echo $content;
  exit;
}

// 5. 无匹配内容，返回404
header("HTTP/1.0 404 Not Found");
echo '<div style="text-align:center; margin:50px 0;"><h1>404 页面不存在</h1><p>未找到对应的销售页面</p></div>';
exit;
?>