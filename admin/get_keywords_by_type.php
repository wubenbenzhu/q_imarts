<?php
// 引入ECShop公共文件
define('IN_ECS', true);

require(dirname(__FILE__) . '/includes/init.php');

// 获取参数
$kid = isset($_POST['kid']) ? intval($_POST['kid']) : 1;
$goods_id = isset($_POST['goods_id']) ? intval($_POST['goods_id']) : 0;

// 获取关键字列表
$sql = "SELECT id, keywords, keywords_en FROM " . $GLOBALS['ecs']->table('keywords_list') . " WHERE k_id = '$kid'";
$keywords_list = $GLOBALS['db']->getAll($sql);

// 创建关键字对数组
$keyword_pairs = array();
foreach ($keywords_list as $item) {
    if (!empty($item['keywords']) || !empty($item['keywords_en'])) {
        $keyword_pairs[] = array(
            'id' => $item['id'],
            'chinese' => trim($item['keywords']),
            'english' => trim($item['keywords_en'])
        );
    }
}

// 如果有商品ID，获取商品现有的关键字
if ($goods_id > 0) {
    $sql_goods = "SELECT keywords, keywords_en FROM " . $GLOBALS['ecs']->table('goods') . " WHERE goods_id = '$goods_id'";
    $goods_info = $GLOBALS['db']->getRow($sql_goods);
    
    if ($goods_info) {
        $goods_keywords_arr = !empty($goods_info['keywords']) ? explode(',', $goods_info['keywords']) : array();
        $goods_keywords_en_arr = !empty($goods_info['keywords_en']) ? explode(',', $goods_info['keywords_en']) : array();
        
        // 将商品现有的关键字信息也返回，用于前端默认选中
        $response = array(
            'error' => 0,
            'keyword_pairs' => $keyword_pairs,
            'goods_keywords' => $goods_keywords_arr,
            'goods_keywords_en' => $goods_keywords_en_arr
        );
    } else {
        $response = array(
            'error' => 0,
            'keyword_pairs' => $keyword_pairs,
            'goods_keywords' => array(),
            'goods_keywords_en' => array()
        );
    }
} else {
    $response = array(
        'error' => 0,
        'keyword_pairs' => $keyword_pairs,
        'goods_keywords' => array(),
        'goods_keywords_en' => array()
    );
}

// 返回JSON响应
header('Content-Type: application/json');
echo json_encode($response);
exit;
?>