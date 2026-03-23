<?php
define('IN_ECS', true);
require(dirname(__FILE__) . '/includes/init.php');



$act = isset($_REQUEST['act']) ? $_REQUEST['act'] : '';

switch ($act) {
    case 'get_products':
        get_products();
        break;
    case 'toggle_product_tag':
        toggle_product_tag();
        break;
    case 'batch_attach':
        batch_attach();
        break;
    case 'batch_detach':
        batch_detach();
        break;
    default:
        make_json_errors('未知操作');
        break;
}

function get_products() {
    $tag_id = intval($_REQUEST['tag_id']);
    $mode = isset($_REQUEST['mode']) ? $_REQUEST['mode'] : 'all';
    $keyword = isset($_REQUEST['keyword']) ? trim($_REQUEST['keyword']) : '';
    $page = isset($_REQUEST['page']) ? intval($_REQUEST['page']) : 1;
    $page_size = isset($_REQUEST['page_size']) ? intval($_REQUEST['page_size']) : 6;
    
    if ($page < 1) $page = 1;
    if ($page_size < 1) $page_size = 6;
    $start = ($page - 1) * $page_size;
    
    // 构建查询条件
    $where = "WHERE g.is_delete = 0";
    
    if (!empty($keyword)) {
        $where .= " AND (g.goods_sn LIKE '%{$keyword}%' OR g.goods_name LIKE '%{$keyword}%')";
    }
    
    // 根据模式构建关联查询
    if ($tag_id > 0) {
        if ($mode === 'applied') {
            $join = "INNER JOIN " . $GLOBALS['ecs']->table('goods_tag') . " gt ON g.goods_id = gt.goods_id AND gt.tag_id = {$tag_id}";
            $select_field = "1 as is_applied";
        } elseif ($mode === 'unapplied') {
            $join = "LEFT JOIN " . $GLOBALS['ecs']->table('goods_tag') . " gt ON g.goods_id = gt.goods_id AND gt.tag_id = {$tag_id}";
            $where .= " AND gt.goods_id IS NULL";
            $select_field = "0 as is_applied";
        } else {
            $join = "LEFT JOIN " . $GLOBALS['ecs']->table('goods_tag') . " gt ON g.goods_id = gt.goods_id AND gt.tag_id = {$tag_id}";
            $select_field = "CASE WHEN gt.goods_id IS NOT NULL THEN 1 ELSE 0 END as is_applied";
        }
    } else {
        $join = "";
        $select_field = "0 as is_applied";
    }
    
    // 获取总记录数
    $count_sql = "SELECT COUNT(DISTINCT g.goods_id) as total 
                  FROM " . $GLOBALS['ecs']->table('goods') . " g 
                  {$join} 
                  {$where}";
    $total_result = $GLOBALS['db']->getRow($count_sql);
    $total = $total_result['total'];
    
    // 计算总页数
    $total_pages = ceil($total / $page_size);
    
    $sql = "SELECT g.goods_id, g.goods_sn, g.goods_name, g.shop_price, {$select_field}
            FROM " . $GLOBALS['ecs']->table('goods') . " g 
            {$join} 
            {$where}
            ORDER BY g.goods_id DESC 
            LIMIT {$start}, {$page_size}";
    
    $products = $GLOBALS['db']->getAll($sql);
    
    make_json_results(array(
        'list' => $products,
        'total' => $total,
        'page' => $page,
        'page_size' => $page_size,
        'total_pages' => $total_pages
    ));
}

function toggle_product_tag() {
    $tag_id = intval($_REQUEST['tag_id']);
    $goods_id = intval($_REQUEST['goods_id']);
    $action = $_REQUEST['action']; // 'attach' or 'detach'
    
    if ($action === 'attach') {
        // 检查是否已存在
        $exists = $GLOBALS['db']->getOne("SELECT COUNT(*) FROM " . $GLOBALS['ecs']->table('goods_tag') . 
                  " WHERE tag_id = {$tag_id} AND goods_id = {$goods_id}");
        
        if (!$exists) {
            $data = array(
                'tag_id' => $tag_id,
                'goods_id' => $goods_id,
                'add_time' => gmtime()
            );
            $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('goods_tag'), $data, 'INSERT');
        }
    } elseif ($action === 'detach') {
        $GLOBALS['db']->query("DELETE FROM " . $GLOBALS['ecs']->table('goods_tag') . 
                  " WHERE tag_id = {$tag_id} AND goods_id = {$goods_id}");
    }
    
    make_json_results('操作成功');
}

function batch_attach() {
    $tag_id = intval($_REQUEST['tag_id']);
    $goods_ids = $_REQUEST['goods_ids'];
    
    $ids = explode(',', $goods_ids);
    foreach ($ids as $goods_id) {
        $goods_id = intval($goods_id);
        if ($goods_id > 0) {
            $exists = $GLOBALS['db']->getOne("SELECT COUNT(*) FROM " . $GLOBALS['ecs']->table('goods_tag') . 
                      " WHERE tag_id = {$tag_id} AND goods_id = {$goods_id}");
            
            if (!$exists) {
                $data = array(
                    'tag_id' => $tag_id,
                    'goods_id' => $goods_id,
                    'add_time' => gmtime()
                );
                $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('goods_tag'), $data, 'INSERT');
            }
        }
    }
    
    make_json_results('批次加入成功');
}

function batch_detach() {
    $tag_id = intval($_REQUEST['tag_id']);
    $goods_ids = $_REQUEST['goods_ids'];
    
    $ids = explode(',', $goods_ids);
    $ids = array_map('intval', $ids);
    $ids = array_filter($ids);
    
    if (!empty($ids)) {
        $id_list = implode(',', $ids);
        $GLOBALS['db']->query("DELETE FROM " . $GLOBALS['ecs']->table('goods_tag') . 
                  " WHERE tag_id = {$tag_id} AND goods_id IN ({$id_list})");
    }
    
    make_json_results('批次移除成功');
}

// ECShop标准的JSON响应函数
function make_json_results($content, $message = '', $append = array()) {
    $result = array('error' => 0, 'message' => $message, 'content' => $content);
    if (!empty($append)) {
        $result = array_merge($result, $append);
    }
    echo json_encode($result);
    exit;
}

function make_json_errors($message) {
    echo json_encode(array('error' => 1, 'message' => $message));
    exit;
}
?>