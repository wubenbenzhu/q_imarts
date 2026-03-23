<?php
define('IN_ECS', true);
require(dirname(__FILE__) . '/includes/init.php');

$cat_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// 獲取篩選數據
function get_filter_data($cat_id) {
    global $db, $ecs;

    $data = array();

    // 1. 獲取品牌列表
    $sql = "SELECT b.brand_id, b.brand_name, COUNT(*) AS goods_num ".
           "FROM " . $ecs->table('brand') . " AS b, ".
           $ecs->table('goods') . " AS g ".
           "WHERE g.brand_id = b.brand_id AND g.is_delete = 0 AND g.is_on_sale = 1 ".
           "AND g.cat_id = '$cat_id' ".
           "GROUP BY b.brand_id ".
           "ORDER BY b.sort_order, b.brand_id ASC";
    $brands = $db->getAll($sql);

    // 標記已選品牌
    $selected_brands = isset($_GET['brand']) ? (array)$_GET['brand'] : array();
    foreach ($brands as &$brand) {
        $brand['checked'] = in_array($brand['brand_id'], $selected_brands);
    }
    $data['brand_list'] = $brands;

    // 2. 獲取篩選屬性
    $data['filter_attr_list'] = array();
    $sql = "SELECT a.attr_id, a.attr_name FROM " . $ecs->table('attribute') . " AS a ".
           "WHERE a.attr_type = 1 AND a.cat_id = " . $cat_id . " ".
           "ORDER BY a.sort_order, a.attr_id ASC";
    $attributes = $db->getAll($sql);

    foreach ($attributes as $attr) {
        $sql = "SELECT DISTINCT(g.goods_attr_id), a.attr_value as value ".
               "FROM " . $ecs->table('goods_attr') . " AS g, ".
               $ecs->table('attribute') . " AS a ".
               "WHERE g.attr_id = a.attr_id AND g.attr_id = '" . $attr['attr_id'] . "' ".
               "AND g.goods_id IN (SELECT goods_id FROM " . $ecs->table('goods') . 
               " WHERE cat_id = '$cat_id' AND is_on_sale = 1 AND is_delete = 0) ".
               "ORDER BY a.sort_order";

        $attr_values = $db->getAll($sql);

        if (!empty($attr_values)) {
            $selected_values = isset($_GET['attr_'.$attr['attr_id']]) ? (array)$_GET['attr_'.$attr['attr_id']] : array();

            $values = array();
            foreach ($attr_values as $val) {
                $values[] = array(
                    'value' => $val['value'],
                    'checked' => in_array($val['value'], $selected_values)
                );
            }

            $data['filter_attr_list'][] = array(
                'attr_id' => $attr['attr_id'],
                'attr_name' => $attr['attr_name'],
                'attr_values' => $values
            );
        }
    }

    // 3. 獲取價格範圍
    $data['min_price'] = isset($_GET['min_price']) ? floatval($_GET['min_price']) : '';
    $data['max_price'] = isset($_GET['max_price']) ? floatval($_GET['max_price']) : '';

    $sql = "SELECT MIN(shop_price) AS min_price, MAX(shop_price) AS max_price ".
           "FROM " . $ecs->table('goods') . 
           " WHERE cat_id = '$cat_id' AND is_on_sale = 1 AND is_delete = 0";
    $price_range = $db->getRow($sql);
    $data['price_range'] = $price_range;

    /* 4. 獲取熱門標籤*/
    $sql = "SELECT keyword as tag_words FROM " . $ecs->table('keywords') . 
           " WHERE date >= '" . date('Y-m-d', strtotime('-30 days')) . "' ".
           //" AND cat_id = '$cat_id' ".
           " GROUP BY keyword ORDER BY COUNT(*) DESC LIMIT 15";
    $data['category_tags'] = $db->getAll($sql);

    return $data;
}

// 輸出JSON
if ($cat_id > 0) {
    header('Content-Type: application/json');
    echo json_encode(get_filter_data($cat_id));
} else {
    echo json_encode(array('error' => 'Invalid category ID'));
}
