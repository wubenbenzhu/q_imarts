<?php
// product_api.php - 产品相关API接口
define('IN_ECS', true);

require(dirname(__FILE__) . '/includes/init.php');

class ProductAPI {
    
    public static function getProducts($params = []) {
        $page = isset($params['page']) ? intval($params['page']) : 1;
        $page_size = isset($params['page_size']) ? intval($params['page_size']) : 6;
        $keyword = isset($params['q']) ? trim($params['q']) : '';
        $tag_id = isset($params['tag_id']) ? intval($params['tag_id']) : 0;
        $mode = isset($params['mode']) ? $params['mode'] : 'all';
        
        $start = ($page - 1) * $page_size;
        
        // 构建基础查询条件
        $where = "WHERE g.is_delete = 0"; // 只查询未删除的商品
        
        if (!empty($keyword)) {
            $where .= " AND (g.goods_sn LIKE '%{$keyword}%' OR g.goods_name LIKE '%{$keyword}%')";
        }
        
        // 修复SQL查询逻辑
        if ($tag_id > 0) {
            if ($mode === 'applied') {
                // 已套用：只显示有关联的商品
                $join = "INNER JOIN ecs_goods_tag gt ON g.goods_id = gt.goods_id AND gt.tag_id = {$tag_id}";
                $select_field = "1 as is_applied"; // 已套用的商品标记为1
            } elseif ($mode === 'unapplied') {
                // 未套用：显示没有关联的商品
                $join = "LEFT JOIN ecs_goods_tag gt ON g.goods_id = gt.goods_id AND gt.tag_id = {$tag_id}";
                $where .= " AND gt.goods_id IS NULL";
                $select_field = "0 as is_applied"; // 未套用的商品标记为0
            } else {
                // 全部：显示所有商品，并正确标记套用状态
                $join = "LEFT JOIN ecs_goods_tag gt ON g.goods_id = gt.goods_id AND gt.tag_id = {$tag_id}";
                $select_field = "CASE WHEN gt.goods_id IS NOT NULL THEN 1 ELSE 0 END as is_applied";
            }
        } else {
            // 如果没有tag_id，默认都显示为未套用
            $join = "";
            $select_field = "0 as is_applied";
        }
        
        // 获取总数
        $count_sql = "SELECT COUNT(*) as total FROM ecs_goods g {$join} {$where}";
        $total_result = $GLOBALS['db']->getRow($count_sql);
        $total = $total_result['total'];
        
        // 修复SELECT查询
        $sql = "SELECT g.goods_id, g.goods_sn, g.goods_name, g.shop_price as price, 
                       g.goods_thumb as thumb, {$select_field}
                FROM ecs_goods g 
                {$join} 
                {$where}
                ORDER BY g.goods_id DESC 
                LIMIT {$start}, {$page_size}";
        
        $products = $GLOBALS['db']->getAll($sql);
        
        // 调试信息：记录查询结果
        error_log("Product API Debug - Mode: {$mode}, Tag ID: {$tag_id}");
        error_log("SQL: {$sql}");
        error_log("Found products: " . count($products));
        
        return [
            'success' => true,
            'data' => [
                'list' => $products,
                'total' => $total,
                'page' => $page,
                'page_size' => $page_size,
                'total_pages' => ceil($total / $page_size)
            ]
        ];
    }
    
    // 其他方法保持不变...
    public static function toggleProductTag($tag_id, $goods_id, $action) {
        $tag_id = intval($tag_id);
        $goods_id = intval($goods_id);
        
        if ($action === 'attach') {
            // 检查是否已存在关联
            $check_sql = "SELECT COUNT(*) as count FROM ecs_goods_tag 
                          WHERE tag_id = {$tag_id} AND goods_id = {$goods_id}";
            $exists = $GLOBALS['db']->getRow($check_sql);
            
            if ($exists['count'] == 0) {
                $sql = "INSERT INTO ecs_goods_tag (tag_id, goods_id, created_at) 
                        VALUES ({$tag_id}, {$goods_id}, NOW())";
                $GLOBALS['db']->query($sql);
            }
        } elseif ($action === 'detach') {
            $sql = "DELETE FROM ecs_goods_tag 
                    WHERE tag_id = {$tag_id} AND goods_id = {$goods_id}";
            $GLOBALS['db']->query($sql);
        }
        
        // 更新标签使用计数
        self::updateTagUseCount($tag_id);
        
        return ['success' => true];
    }
    
    public static function batchProductTag($tag_id, $goods_ids, $action) {
        $tag_id = intval($tag_id);
        
        if (empty($goods_ids)) {
            return ['success' => false, 'message' => '没有选择产品'];
        }
        
        $goods_ids = array_map('intval', $goods_ids);
        $goods_ids_str = implode(',', $goods_ids);
        
        if ($action === 'attach') {
            // 先删除已存在的关联，避免重复
            $delete_sql = "DELETE FROM ecs_goods_tag 
                          WHERE tag_id = {$tag_id} AND goods_id IN ({$goods_ids_str})";
            $GLOBALS['db']->query($delete_sql);
            
            // 批量插入新关联
            $values = [];
            foreach ($goods_ids as $goods_id) {
                $values[] = "({$tag_id}, {$goods_id}, NOW())";
            }
            $values_str = implode(',', $values);
            
            $sql = "INSERT INTO ecs_goods_tag (tag_id, goods_id, created_at) 
                    VALUES {$values_str}";
            $GLOBALS['db']->query($sql);
            
        } elseif ($action === 'detach') {
            $sql = "DELETE FROM ecs_goods_tag 
                    WHERE tag_id = {$tag_id} AND goods_id IN ({$goods_ids_str})";
            $GLOBALS['db']->query($sql);
        }
        
        // 更新标签使用计数
        self::updateTagUseCount($tag_id);
        
        return [
            'success' => true,
            'message' => "成功{$action} " . count($goods_ids) . " 个产品"
        ];
    }
    
    private static function updateTagUseCount($tag_id) {
        $count_sql = "SELECT COUNT(*) as use_count FROM ecs_goods_tag WHERE tag_id = {$tag_id}";
        $result = $GLOBALS['db']->getRow($count_sql);
        
        $update_sql = "UPDATE ecs_tag SET use_count = {$result['use_count']} 
                      WHERE tag_id = {$tag_id}";
        $GLOBALS['db']->query($update_sql);
        
        return $result['use_count'];
    }
}

// API请求处理
if ($_POST['act']) {
    $result = [];
    
    try {
        switch ($_POST['act']) {
            case 'get_products':
                $result = ProductAPI::getProducts($_POST);
                break;
                
            case 'toggle_product_tag':
                $result = ProductAPI::toggleProductTag(
                    $_POST['tag_id'], 
                    $_POST['goods_id'], 
                    $_POST['action']
                );
                break;
                
            case 'batch_product_tag':
                $goods_ids = isset($_POST['goods_ids']) ? $_POST['goods_ids'] : [];
                if (is_string($goods_ids)) {
                    $goods_ids = explode(',', $goods_ids);
                }
                $result = ProductAPI::batchProductTag(
                    $_POST['tag_id'], 
                    $goods_ids, 
                    $_POST['action']
                );
                break;
                
            default:
                $result = ['success' => false, 'message' => '未知操作'];
        }
    } catch (Exception $e) {
        $result = ['success' => false, 'message' => $e->getMessage()];
    }
    
    header('Content-Type: application/json');
    echo json_encode($result);
    exit;
}
?>