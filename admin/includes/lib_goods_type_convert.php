<?php

/**
 * 單一商品「商品類型／屬性」轉換（預覽後寫入）
 * 保留 products.product_sn_code（EN13）不變，更新 goods_attr、price_area、product_code 等。
 */
if (!defined('IN_ECS')) {
    die('Hacking attempt');
}

require_once ROOT_PATH . 'includes/lib_common.php';

/**
 * 確保轉換備份表存在（寫入成功後可還原「轉換前」快照）。
 */
function gtc_ensure_log_table()
{
    static $done = false;
    if ($done) {
        return;
    }
    $ecs = $GLOBALS['ecs'];
    $db = $GLOBALS['db'];
    $t = $ecs->table('goods_type_convert_log');
    $sql =
        'CREATE TABLE IF NOT EXISTS ' . $t . " (
  `log_id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `goods_id` int(11) unsigned NOT NULL,
  `source_cat_id` int(11) unsigned NOT NULL,
  `target_cat_id` int(11) unsigned NOT NULL,
  `created_at` int(11) unsigned NOT NULL,
  `restored` tinyint(1) unsigned NOT NULL DEFAULT '0',
  `payload` mediumtext NOT NULL,
  PRIMARY KEY (`log_id`),
  KEY `idx_goods_restored` (`goods_id`,`restored`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8";
    $db->query($sql);
    $done = true;
}

/**
 * @return string
 */
function gtc_json_encode_data($data)
{
    $jf = 0;
    if (defined('JSON_UNESCAPED_UNICODE')) {
        $jf |= constant('JSON_UNESCAPED_UNICODE');
    }
    if (defined('JSON_HEX_TAG')) {
        $jf |= constant('JSON_HEX_TAG') | constant('JSON_HEX_AMP') | constant('JSON_HEX_APOS') | constant('JSON_HEX_QUOT');
    }
    return $jf ? json_encode($data, $jf) : json_encode($data);
}

/**
 * 轉換前快照（與 gtc_apply_conversion 寫入範圍一致，供還原）。
 *
 * @return array
 */
function gtc_build_snapshot($goods_id)
{
    $goods_id = (int) $goods_id;
    $db = $GLOBALS['db'];
    $ecs = $GLOBALS['ecs'];
    $goods_type = (int) $db->getOne(
        'SELECT goods_type FROM ' . $ecs->table('goods') . " WHERE goods_id = '" . $goods_id . "' LIMIT 1"
    );
    $goods_attr = $db->getAll(
        'SELECT * FROM ' . $ecs->table('goods_attr') . " WHERE goods_id = '" . $goods_id . "' ORDER BY goods_attr_id ASC"
    );
    $products = $db->getAll(
        'SELECT * FROM ' . $ecs->table('products') . " WHERE goods_id = '" . $goods_id . "' ORDER BY product_id ASC"
    );
    $product_code = $db->getAll(
        'SELECT * FROM ' . $ecs->table('product_code') . " WHERE goods_id = '" . $goods_id . "' ORDER BY id ASC"
    );
    $price_area = $db->getAll(
        'SELECT * FROM ' . $ecs->table('price_area') .
        " WHERE goods_id = '" . $goods_id . "' AND price_type = 'attr_price'"
    );
    $underwear_type = $db->getAll(
        'SELECT * FROM ' . $ecs->table('underwear_type') . " WHERE good_id = '" . $goods_id . "' ORDER BY n_id ASC"
    );
    $cart = $db->getAll(
        'SELECT rec_id, goods_attr_id FROM ' . $ecs->table('cart') .
        " WHERE goods_id = '" . $goods_id . "' AND zengsong = 0"
    );
    // 新增：其他需要备份的表
    $order_goods = $db->getAll(
        'SELECT order_id, rec_id, goods_attr_id FROM ' . $ecs->table('order_goods') .
        " WHERE goods_id = '" . $goods_id . "'"
    );
    $return_order_goods = $db->getAll(
        'SELECT rec_id, goods_attr_id FROM ' . $ecs->table('return_order_goods') .
        " WHERE goods_id = '" . $goods_id . "'"
    );
    $fb_dialogue_goods = $db->getAll(
        'SELECT fb_dialogue_goods_id, goods_attr_id FROM ' . $ecs->table('fb_dialogue_goods') .
        " WHERE goods_id = '" . $goods_id . "'"
    );
    $products_bak = $db->getAll(
        'SELECT product_id, goods_attr FROM ' . $ecs->table('products_bak') .
        " WHERE goods_id = '" . $goods_id . "'"
    );
    $transfers_detail = $db->getAll(
        'SELECT transfers_detail_id, goods_attr FROM ' . $ecs->table('transfers_detail') .
        " WHERE goods_id = '" . $goods_id . "'"
    );
    return array(
        'goods_type' => $goods_type,
        'goods_attr' => $goods_attr ? $goods_attr : array(),
        'products' => $products ? $products : array(),
        'product_code' => $product_code ? $product_code : array(),
        'price_area' => $price_area ? $price_area : array(),
        'underwear_type' => $underwear_type ? $underwear_type : array(),
        'cart' => $cart ? $cart : array(),
        'order_goods' => $order_goods ? $order_goods : array(),
        'return_order_goods' => $return_order_goods ? $return_order_goods : array(),
        'fb_dialogue_goods' => $fb_dialogue_goods ? $fb_dialogue_goods : array(),
        'products_bak' => $products_bak ? $products_bak : array(),
        'transfers_detail' => $transfers_detail ? $transfers_detail : array(),
    );
}

/**
 * @return void
 */
function gtc_save_conversion_log($goods_id, $source_cat_id, $target_cat_id, $snapshot)
{
    gtc_ensure_log_table();
    $db = $GLOBALS['db'];
    $ecs = $GLOBALS['ecs'];
    $goods_id = (int) $goods_id;
    $ins = array(
        'goods_id' => $goods_id,
        'source_cat_id' => (int) $source_cat_id,
        'target_cat_id' => (int) $target_cat_id,
        'created_at' => isset($_SERVER['REQUEST_TIME']) ? (int) $_SERVER['REQUEST_TIME'] : time(),
        'restored' => 0,
        'payload' => gtc_json_encode_data($snapshot),
    );
    $db->autoExecute($ecs->table('goods_type_convert_log'), $ins, 'INSERT');
}

/**
 * 取得該商品「尚未還原」的最近一次轉換備份（可還原一筆）。
 *
 * @return array|null
 */
function gtc_get_pending_restore($goods_id)
{
    gtc_ensure_log_table();
    $goods_id = (int) $goods_id;
    if ($goods_id <= 0) {
        return null;
    }
    $db = $GLOBALS['db'];
    $ecs = $GLOBALS['ecs'];
    $row = $db->getRow(
        'SELECT log_id, goods_id, source_cat_id, target_cat_id, created_at FROM ' .
        $ecs->table('goods_type_convert_log') .
        " WHERE goods_id = '" . $goods_id . "' AND restored = 0 ORDER BY log_id DESC LIMIT 1"
    );
    return $row ? $row : null;
}

/**
 * 分頁列出類型轉換紀錄（含商品／類型名稱；依 goods_type_convert_log）。
 *
 * @param array $filter keyword, restored (''|'0'|'1')
 * @return array{rows:list,record_count:int,page_count:int,page:int}
 */
function gtc_fetch_conversion_log_page($filter, $page, $page_size)
{
    gtc_ensure_log_table();
    $db = $GLOBALS['db'];
    $ecs = $GLOBALS['ecs'];
    $page = (int) $page;
    if ($page < 1) {
        $page = 1;
    }
    $page_size = (int) $page_size;
    if ($page_size < 1) {
        $page_size = 20;
    }

    $keyword = isset($filter['keyword']) ? trim($filter['keyword']) : '';
    $restored = isset($filter['restored']) ? $filter['restored'] : '';

    $where = ' 1 ';
    if ($keyword !== '') {
        $kw = mysql_like_quote($keyword);
        $where .= " AND (g.goods_name LIKE '%" . $kw . "%' OR g.goods_sn LIKE '%" . $kw . "%' OR l.goods_id = '" . intval($keyword) . "') ";
    }
    if ($restored === '0' || $restored === '1') {
        $where .= " AND l.restored = '" . intval($restored) . "' ";
    }

    $sql_count = 'SELECT COUNT(*) FROM ' . $ecs->table('goods_type_convert_log') . ' AS l ' .
        'LEFT JOIN ' . $ecs->table('goods') . ' AS g ON g.goods_id = l.goods_id ' .
        'WHERE ' . $where;
    $record_count = (int) $db->getOne($sql_count);
    $page_count = $record_count > 0 ? (int) ceil($record_count / $page_size) : 1;
    if ($page > $page_count) {
        $page = $page_count;
    }
    $start = ($page - 1) * $page_size;

    $sql =
        'SELECT l.log_id, l.goods_id, l.source_cat_id, l.target_cat_id, l.created_at, l.restored, ' .
        'g.goods_name, g.goods_sn, g.goods_type AS goods_current_type, g.is_delete, ' .
        'sc.cat_name AS source_cat_name, tc.cat_name AS target_cat_name, cur.cat_name AS current_type_name ' .
        'FROM ' . $ecs->table('goods_type_convert_log') . ' AS l ' .
        'LEFT JOIN ' . $ecs->table('goods') . ' AS g ON g.goods_id = l.goods_id ' .
        'LEFT JOIN ' . $ecs->table('goods_type') . ' AS sc ON sc.cat_id = l.source_cat_id ' .
        'LEFT JOIN ' . $ecs->table('goods_type') . ' AS tc ON tc.cat_id = l.target_cat_id ' .
        'LEFT JOIN ' . $ecs->table('goods_type') . ' AS cur ON cur.cat_id = g.goods_type ' .
        'WHERE ' . $where . ' ORDER BY l.log_id DESC LIMIT ' . $start . ', ' . $page_size;
    $rows = $db->getAll($sql);
    if (!$rows) {
        $rows = array();
    }
    return array(
        'rows' => $rows,
        'record_count' => $record_count,
        'page_count' => $page_count,
        'page' => $page,
    );
}

/**
 * 還原最近一次成功轉換前的快照（須目前 goods_type 仍等於該次目標類型）。
 *
 * @return array{ok:bool,message:string}
 */
function gtc_restore_conversion($goods_id)
{
    $goods_id = (int) $goods_id;
    if ($goods_id <= 0) {
        return array('ok' => false, 'message' => 'invalid_goods_id');
    }
    gtc_ensure_log_table();
    $db = $GLOBALS['db'];
    $ecs = $GLOBALS['ecs'];
    $log = $db->getRow(
        'SELECT * FROM ' . $ecs->table('goods_type_convert_log') .
        " WHERE goods_id = '" . $goods_id . "' AND restored = 0 ORDER BY log_id DESC LIMIT 1"
    );
    if (empty($log)) {
        return array('ok' => false, 'message' => 'no_pending_log');
    }
    $payload = json_decode($log['payload'], true);
    if (!is_array($payload)) {
        return array('ok' => false, 'message' => 'bad_payload');
    }
    $expect_target = (int) $log['target_cat_id'];
    $current_type = (int) $db->getOne(
        'SELECT goods_type FROM ' . $ecs->table('goods') . " WHERE goods_id = '" . $goods_id . "' LIMIT 1"
    );
    if ($current_type !== $expect_target) {
        return array('ok' => false, 'message' => 'type_mismatch');
    }

    $db->query('START TRANSACTION');
    try {
        $db->query('DELETE FROM ' . $ecs->table('goods_attr') . " WHERE goods_id = '" . $goods_id . "'");
        $ga_bak = isset($payload['goods_attr']) && is_array($payload['goods_attr']) ? $payload['goods_attr'] : array();
        foreach ($ga_bak as $ga) {
            if (!is_array($ga)) {
                continue;
            }
            $db->autoExecute($ecs->table('goods_attr'), $ga, 'INSERT');
        }

        $source_cat = isset($payload['goods_type']) ? (int) $payload['goods_type'] : (int) $log['source_cat_id'];
        $db->query(
            'UPDATE ' . $ecs->table('goods') . " SET goods_type = '" . $source_cat . "' " .
            " WHERE goods_id = '" . $goods_id . "' LIMIT 1"
        );

        $products_bak = isset($payload['products']) && is_array($payload['products']) ? $payload['products'] : array();
        foreach ($products_bak as $pr) {
            if (!is_array($pr) || empty($pr['product_id'])) {
                continue;
            }
            $pid = (int) $pr['product_id'];
            $ga = isset($pr['goods_attr']) ? $pr['goods_attr'] : '';
            $db->query(
                'UPDATE ' . $ecs->table('products') . " SET goods_attr = '" . $db->escape_string($ga) . "' " .
                " WHERE product_id = '" . $pid . "' AND goods_id = '" . $goods_id . "' LIMIT 1"
            );
        }

        $pc_bak = isset($payload['product_code']) && is_array($payload['product_code']) ? $payload['product_code'] : array();
        foreach ($pc_bak as $pc) {
            if (!is_array($pc) || empty($pc['id'])) {
                continue;
            }
            $id = (int) $pc['id'];
            $ga = isset($pc['goods_attr']) ? $pc['goods_attr'] : '';
            $db->query(
                'UPDATE ' . $ecs->table('product_code') . " SET goods_attr = '" . $db->escape_string($ga) . "' " .
                " WHERE id = '" . $id . "' AND goods_id = '" . $goods_id . "' LIMIT 1"
            );
        }

        $db->query(
            'DELETE FROM ' . $ecs->table('price_area') .
            " WHERE goods_id = '" . $goods_id . "' AND price_type = 'attr_price'"
        );
        $pa_bak = isset($payload['price_area']) && is_array($payload['price_area']) ? $payload['price_area'] : array();
        foreach ($pa_bak as $pa) {
            if (!is_array($pa)) {
                continue;
            }
            $db->autoExecute($ecs->table('price_area'), $pa, 'INSERT');
        }

        $db->query('DELETE FROM ' . $ecs->table('underwear_type') . " WHERE good_id = '" . $goods_id . "'");
        $uw_bak = isset($payload['underwear_type']) && is_array($payload['underwear_type']) ? $payload['underwear_type'] : array();
        foreach ($uw_bak as $uw) {
            if (!is_array($uw)) {
                continue;
            }
            $db->autoExecute($ecs->table('underwear_type'), $uw, 'INSERT');
        }

        $cart_bak = isset($payload['cart']) && is_array($payload['cart']) ? $payload['cart'] : array();
        foreach ($cart_bak as $c) {
            if (!is_array($c) || empty($c['rec_id'])) {
                continue;
            }
            $gai = isset($c['goods_attr_id']) ? $c['goods_attr_id'] : '';
            $db->query(
                'UPDATE ' . $ecs->table('cart') . " SET goods_attr_id = '" . $db->escape_string($gai) . "' " .
                " WHERE rec_id = '" . (int) $c['rec_id'] . "' LIMIT 1"
            );
        }

        // 新增：还原订单商品表
        $order_goods_bak = isset($payload['order_goods']) && is_array($payload['order_goods']) ? $payload['order_goods'] : array();
        foreach ($order_goods_bak as $og) {
            if (!is_array($og) || empty($og['order_id']) || empty($og['rec_id'])) {
                continue;
            }
            $gai = isset($og['goods_attr_id']) ? $og['goods_attr_id'] : '';
            $db->query(
                'UPDATE ' . $ecs->table('order_goods') . " SET goods_attr_id = '" . $db->escape_string($gai) . "' " .
                " WHERE order_id = '" . (int) $og['order_id'] . "' AND rec_id = '" . (int) $og['rec_id'] . "' LIMIT 1"
            );
        }

        // 新增：还原退货订单商品表
        $return_order_goods_bak = isset($payload['return_order_goods']) && is_array($payload['return_order_goods']) ? $payload['return_order_goods'] : array();
        foreach ($return_order_goods_bak as $rog) {
            if (!is_array($rog) || empty($rog['rec_id'])) {
                continue;
            }
            $gai = isset($rog['goods_attr_id']) ? $rog['goods_attr_id'] : '';
            $db->query(
                'UPDATE ' . $ecs->table('return_order_goods') . " SET goods_attr_id = '" . $db->escape_string($gai) . "' " .
                " WHERE rec_id = '" . (int) $rog['rec_id'] . "' LIMIT 1"
            );
        }

        // 新增：还原FB对话商品表
        $fb_dialogue_goods_bak = isset($payload['fb_dialogue_goods']) && is_array($payload['fb_dialogue_goods']) ? $payload['fb_dialogue_goods'] : array();
        foreach ($fb_dialogue_goods_bak as $fdg) {
            if (!is_array($fdg) || empty($fdg['fb_dialogue_goods_id'])) {
                continue;
            }
            $gai = isset($fdg['goods_attr_id']) ? $fdg['goods_attr_id'] : '';
            $db->query(
                'UPDATE ' . $ecs->table('fb_dialogue_goods') . " SET goods_attr_id = '" . $db->escape_string($gai) . "' " .
                " WHERE fb_dialogue_goods_id = '" . (int) $fdg['fb_dialogue_goods_id'] . "' LIMIT 1"
            );
        }

        // 新增：还原商品备份表
        $products_bak_bak = isset($payload['products_bak']) && is_array($payload['products_bak']) ? $payload['products_bak'] : array();
        foreach ($products_bak_bak as $pb) {
            if (!is_array($pb) || empty($pb['product_id'])) {
                continue;
            }
            $ga = isset($pb['goods_attr']) ? $pb['goods_attr'] : '';
            $db->query(
                'UPDATE ' . $ecs->table('products_bak') . " SET goods_attr = '" . $db->escape_string($ga) . "' " .
                " WHERE product_id = '" . (int) $pb['product_id'] . "' LIMIT 1"
            );
        }

        // 新增：还原调拨明细表
        $transfers_detail_bak = isset($payload['transfers_detail']) && is_array($payload['transfers_detail']) ? $payload['transfers_detail'] : array();
        foreach ($transfers_detail_bak as $td) {
            if (!is_array($td) || empty($td['transfers_detail_id'])) {
                continue;
            }
            $ga = isset($td['goods_attr']) ? $td['goods_attr'] : '';
            $db->query(
                'UPDATE ' . $ecs->table('transfers_detail') . " SET goods_attr = '" . $db->escape_string($ga) . "' " .
                " WHERE transfers_detail_id = '" . (int) $td['transfers_detail_id'] . "' LIMIT 1"
            );
        }

        $db->query(
            'UPDATE ' . $ecs->table('goods_type_convert_log') .
            " SET restored = 1 WHERE log_id = '" . (int) $log['log_id'] . "' LIMIT 1"
        );

        $db->query('COMMIT');
        return array('ok' => true, 'message' => 'ok');
    } catch (Exception $e) {
        $db->query('ROLLBACK');
        return array('ok' => false, 'message' => $e->getMessage());
    }
}

/**
 * @return array{goods:array,attrs:list,type_name:string}|array{error:string}
 */
function gtc_load_goods_context($goods_id)
{
    $goods_id = (int) $goods_id;
    if ($goods_id <= 0) {
        return array('error' => 'invalid_goods_id');
    }
    $goods = $GLOBALS['db']->getRow(
        'SELECT goods_id, goods_name, goods_sn, goods_type FROM ' . $GLOBALS['ecs']->table('goods') .
        " WHERE goods_id = '" . $goods_id . "' AND is_delete = 0 LIMIT 1"
    );
    if (empty($goods)) {
        return array('error' => 'goods_not_found');
    }
    $type_name = $GLOBALS['db']->getOne(
        'SELECT cat_name FROM ' . $GLOBALS['ecs']->table('goods_type') .
        " WHERE cat_id = '" . (int) $goods['goods_type'] . "' LIMIT 1"
    );
    $attrs = $GLOBALS['db']->getAll(
        'SELECT ga.*, a.attr_name, a.attr_name_en, a.attr_type, a.attr_group, a.cat_id AS attr_cat_id ' .
        'FROM ' . $GLOBALS['ecs']->table('goods_attr') . ' AS ga ' .
        'LEFT JOIN ' . $GLOBALS['ecs']->table('attribute') . ' AS a ON a.attr_id = ga.attr_id ' .
        "WHERE ga.goods_id = '" . $goods_id . "' " .
        'ORDER BY a.attr_type DESC, a.sort_order, a.attr_id, ga.goods_attr_id'
    );
    return array(
        'goods' => $goods,
        'attrs' => $attrs ? $attrs : array(),
        'type_name' => $type_name ? $type_name : '',
    );
}

/**
 * @return list<array>
 */
function gtc_list_goods_types_except($except_cat_id)
{
    $except_cat_id = (int) $except_cat_id;
    $sql = 'SELECT cat_id, cat_name FROM ' . $GLOBALS['ecs']->table('goods_type') . ' ORDER BY cat_id ASC';
    $rows = $GLOBALS['db']->getAll($sql);
    $out = array();
    foreach ($rows as $r) {
        if ((int) $r['cat_id'] === $except_cat_id) {
            continue;
        }
        $out[] = $r;
    }
    return $out;
}

/**
 * @return list<array>
 */
function gtc_list_attributes_for_type($cat_id)
{
    $cat_id = (int) $cat_id;
    if ($cat_id <= 0) {
        return array();
    }
    return $GLOBALS['db']->getAll(
        'SELECT attr_id, attr_name, attr_name_en, attr_type, attr_group, sort_order FROM ' .
        $GLOBALS['ecs']->table('attribute') .
        " WHERE cat_id = '" . $cat_id . "' ORDER BY attr_type DESC, sort_order, attr_id"
    );
}

/**
 * 與後台 build_attr_html 一致：非 0、非 2 視為下拉選項（attr_input_type=1 等）。
 *
 * @return bool
 */
function gtc_is_select_attr_input($attr_input_type)
{
    $t = (int) $attr_input_type;
    return $t !== 0 && $t !== 2;
}

/**
 * 檢查使用者輸入值是否為 attribute.attr_values 中某一行的允許值（與後台 option 一致）。
 *
 * @return bool
 */
function gtc_value_in_attr_values_list($user_val, $attr_values_raw)
{
    $u = trim((string) $user_val);
    if ($u === '') {
        return false;
    }
    $attr_values_raw = str_replace("\r", '', (string) $attr_values_raw);
    foreach (explode("\n", $attr_values_raw) as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }
        if ($u === $line) {
            return true;
        }
        if ($u === htmlspecialchars($line)) {
            return true;
        }
    }
    return false;
}

/**
 * 目標類型下屬性完整定義（供驗證與前端 JSON）。
 *
 * @return list<array>
 */
function gtc_load_target_attributes_full($cat_id)
{
    $cat_id = (int) $cat_id;
    if ($cat_id <= 0) {
        return array();
    }
    return $GLOBALS['db']->getAll(
        'SELECT attr_id, attr_name, attr_name_en, attr_input_type, attr_type, attr_values, attr_values_en, sort_order FROM ' .
        $GLOBALS['ecs']->table('attribute') .
        " WHERE cat_id = '" . $cat_id . "' ORDER BY attr_type DESC, sort_order, attr_id"
    );
}

/**
 * 供前端校驗：依 attr_id 索引的 meta（與伺服端允許值一致）。
 *
 * @return array<string, array>
 */
function gtc_build_target_attr_meta_for_js($cat_id)
{
    $rows = gtc_load_target_attributes_full($cat_id);
    $out = array();
    foreach ($rows as $a) {
        $aid = (int) $a['attr_id'];
        $it = (int) $a['attr_input_type'];
        $cn = array();
        $cn_raw = array();
        foreach (explode("\n", str_replace("\r", '', (string) $a['attr_values'])) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $cn_raw[] = $line;
            $cn[] = htmlspecialchars($line);
        }
        $en = array();
        $en_raw = array();
        $evs = isset($a['attr_values_en']) ? $a['attr_values_en'] : '';
        foreach (explode("\n", str_replace("\r", '', (string) $evs)) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $en_raw[] = $line;
            $en[] = htmlspecialchars($line);
        }
        $out[(string) $aid] = array(
            'input_type' => $it,
            'is_select' => gtc_is_select_attr_input($it) ? 1 : 0,
            'name' => isset($a['attr_name']) ? $a['attr_name'] : '',
            'cn' => $cn,
            'cn_raw' => $cn_raw,
            'en' => $en,
            'en_raw' => $en_raw,
        );
    }
    return $out;
}

/**
 * 對照目標屬性：下拉類必須能與後台「屬性選項」對上，否則後台編輯會變「請選擇」。
 *
 * @param array<int, array> $map gtc_normalize_map_from_post 的 map
 * @return array|null 錯誤時回傳 array('error'=>..., 'attr_name'=>..., ...)
 */
function gtc_validate_map_attr_values($target_cat_id, $map)
{
    $target_cat_id = (int) $target_cat_id;
    $defs = gtc_load_target_attributes_full($target_cat_id);
    $by_id = array();
    foreach ($defs as $d) {
        $by_id[(int) $d['attr_id']] = $d;
    }
    foreach ($map as $oid => $m) {
        $aid = (int) $m['attr_id'];
        if (!isset($by_id[$aid])) {
            continue;
        }
        $def = $by_id[$aid];
        if (!gtc_is_select_attr_input($def['attr_input_type'])) {
            continue;
        }
        $raw = isset($def['attr_values']) ? $def['attr_values'] : '';
        if (trim(str_replace(array("\r", "\n"), '', (string) $raw)) === '') {
            return array(
                'error' => 'attr_select_no_options',
                'detail' => (string) $oid,
                'attr_name' => isset($def['attr_name']) ? $def['attr_name'] : '',
                'goods_attr_id' => (int) $oid,
            );
        }
        if (!gtc_value_in_attr_values_list(isset($m['attr_value']) ? $m['attr_value'] : '', $raw)) {
            return array(
                'error' => 'attr_value_not_in_list',
                'detail' => (string) $oid,
                'attr_name' => isset($def['attr_name']) ? $def['attr_name'] : '',
                'bad_value' => isset($m['attr_value']) ? $m['attr_value'] : '',
                'goods_attr_id' => (int) $oid,
            );
        }
        $raw_en = isset($def['attr_values_en']) ? $def['attr_values_en'] : '';
        $en_val = isset($m['attr_value_en']) ? trim((string) $m['attr_value_en']) : '';
        if (trim(str_replace(array("\r", "\n"), '', (string) $raw_en)) !== '' && $en_val !== '') {
            if (!gtc_value_in_attr_values_list($en_val, $raw_en)) {
                return array(
                    'error' => 'attr_value_en_not_in_list',
                    'detail' => (string) $oid,
                    'attr_name' => isset($def['attr_name']) ? $def['attr_name'] : '',
                    'bad_value' => $en_val,
                    'goods_attr_id' => (int) $oid,
                );
            }
        }
    }
    return null;
}

/**
 * @param array $norm gtc_normalize_map_from_post 回傳（含 error）
 * @return string
 */
function gtc_format_normalize_error_message($norm)
{
    global $_LANG;
    if (!isset($norm['error'])) {
        return '';
    }
    $ec = $norm['error'];
    if ($ec === 'attr_value_not_in_list' && isset($norm['attr_name'])) {
        return sprintf(
            $_LANG['goods_type_convert_err_attr_value_not_in_list'],
            $norm['attr_name'],
            isset($norm['bad_value']) ? $norm['bad_value'] : ''
        );
    }
    if ($ec === 'attr_value_en_not_in_list' && isset($norm['attr_name'])) {
        return sprintf(
            $_LANG['goods_type_convert_err_attr_value_en_not_in_list'],
            $norm['attr_name'],
            isset($norm['bad_value']) ? $norm['bad_value'] : ''
        );
    }
    if ($ec === 'attr_select_no_options' && isset($norm['attr_name'])) {
        return sprintf($_LANG['goods_type_convert_err_attr_select_no_options'], $norm['attr_name']);
    }
    $msg = isset($_LANG['goods_type_convert_err_' . $ec]) ? $_LANG['goods_type_convert_err_' . $ec] : $ec;
    if (!empty($norm['detail'])) {
        $msg .= ' (' . $norm['detail'] . ')';
    }
    return $msg;
}

/**
 * 依「目標商品類型」下既有 goods_attr 資料，匯聚 attr_id => (中文 attr_value => 英文 attr_value_en)。
 * 用於前台表單自動帶入英文；同一中文若有多個英文取先出現者。
 *
 * @return array<int, array<string, string>>
 */
function gtc_get_attr_value_en_map_for_type($target_cat_id)
{
    $target_cat_id = (int) $target_cat_id;
    if ($target_cat_id <= 0) {
        return array();
    }
    $sql =
        'SELECT ga.attr_id, ga.attr_value, ga.attr_value_en FROM ' .
        $GLOBALS['ecs']->table('goods_attr') . ' AS ga ' .
        'INNER JOIN ' . $GLOBALS['ecs']->table('attribute') . ' AS a ON a.attr_id = ga.attr_id ' .
        "WHERE a.cat_id = '" . $target_cat_id . "' " .
        "AND ga.attr_value_en IS NOT NULL AND TRIM(ga.attr_value_en) <> ''";
    $rows = $GLOBALS['db']->getAll($sql);
    $map = array();
    foreach ($rows as $r) {
        $aid = (int) $r['attr_id'];
        $v = trim((string) $r['attr_value']);
        $ve = trim((string) $r['attr_value_en']);
        if ($v === '' || $ve === '') {
            continue;
        }
        if (!isset($map[$aid])) {
            $map[$aid] = array();
        }
        if (!isset($map[$aid][$v])) {
            $map[$aid][$v] = $ve;
        }
    }
    return $map;
}

/**
 * @param array $attrs rows from gtc_load_goods_context
 * @param array $post map: old_goods_attr_id => array(attr_id, attr_value, attr_value_en?)
 * @return array{error:string}|array{map:array<int,array>}
 */
function gtc_normalize_map_from_post($goods_id, $source_cat_id, $target_cat_id, $attrs, $post)
{
    $goods_id = (int) $goods_id;
    $target_cat_id = (int) $target_cat_id;
    if ($target_cat_id <= 0 || $target_cat_id === (int) $source_cat_id) {
        return array('error' => 'invalid_target_type', 'detail' => '');
    }
    $target_attr_ids = $GLOBALS['db']->getCol(
        'SELECT attr_id FROM ' . $GLOBALS['ecs']->table('attribute') .
        " WHERE cat_id = '" . $target_cat_id . "'"
    );
    $target_set = array_flip(array_map('intval', (array) $target_attr_ids));

    $map = array();
    $raw_map = isset($post['map']) && is_array($post['map']) ? $post['map'] : array();
    foreach ($attrs as $row) {
        $oid = (int) $row['goods_attr_id'];
        if (!isset($raw_map[$oid]) && !isset($raw_map[(string) $oid])) {
            return array('error' => 'missing_map', 'detail' => (string) $oid);
        }
        $m = isset($raw_map[$oid]) ? $raw_map[$oid] : $raw_map[(string) $oid];
        $aid = isset($m['attr_id']) ? (int) $m['attr_id'] : 0;
        $val = isset($m['attr_value']) ? trim((string) $m['attr_value']) : '';
        if ($aid <= 0 || $val === '') {
            return array('error' => 'empty_target', 'detail' => (string) $oid);
        }
        if (!isset($target_set[$aid])) {
            return array('error' => 'bad_attr_id', 'detail' => (string) $aid);
        }
        $map[$oid] = array(
            'attr_id' => $aid,
            'attr_value' => $val,
            'attr_value_en' => isset($m['attr_value_en']) ? trim((string) $m['attr_value_en']) : (isset($row['attr_value_en']) ? $row['attr_value_en'] : ''),
            'attr_price' => isset($row['attr_price']) ? $row['attr_price'] : 0,
            'order_by_id' => isset($row['order_by_id']) ? $row['order_by_id'] : 0,
            'attr_desc' => isset($row['attr_desc']) ? $row['attr_desc'] : '',
        );
    }
    $norm = array();
    foreach ($map as $k => $v) {
        $norm[(int) $k] = $v;
    }
    $verr = gtc_validate_map_attr_values($target_cat_id, $norm);
    if ($verr !== null) {
        return $verr;
    }
    return array('map' => $norm);
}

/**
 * 預覽資料（不寫庫）
 *
 * @param array $map gtc_normalize_map_from_post 的 map
 * @return array
 */
function gtc_build_preview($goods_id, $source_cat_id, $target_cat_id, $attrs, $map)
{
    $goods_id = (int) $goods_id;
    $products = $GLOBALS['db']->getAll(
        'SELECT product_id, product_sn, product_sn_code, goods_attr, areaid, product_number ' .
        'FROM ' . $GLOBALS['ecs']->table('products') .
        " WHERE goods_id = '" . $goods_id . "' ORDER BY product_id ASC"
    );
    
    // 对商品记录进行去重，相同条码和属性的只保留一条
    $unique_products = array();
    $seen_combinations = array();
    foreach ($products as $p) {
        // 生成唯一标识：product_sn + product_sn_code + goods_attr
        $key = $p['product_sn'] . '|' . $p['product_sn_code'] . '|' . $p['goods_attr'];
        if (!isset($seen_combinations[$key])) {
            $seen_combinations[$key] = true;
            $unique_products[] = $p;
        }
    }
    $products = $unique_products;

    $price_rows = $GLOBALS['db']->getAll(
        'SELECT pa.* FROM ' . $GLOBALS['ecs']->table('price_area') . ' AS pa ' .
        " WHERE pa.goods_id = '" . $goods_id . "' AND pa.price_type = 'attr_price'"
    );
    
    // 对价格区域记录进行去重，相同 hd_id 的只保留一条
    $unique_price_rows = array();
    $seen_hd_ids = array();
    foreach ($price_rows as $pr) {
        $hd_id = (int) $pr['hd_id'];
        if (!isset($seen_hd_ids[$hd_id])) {
            $seen_hd_ids[$hd_id] = true;
            $unique_price_rows[] = $pr;
        }
    }
    $price_rows = $unique_price_rows;

    $underwear_note = '';
    $uw_count = (int) $GLOBALS['db']->getOne(
        'SELECT COUNT(*) FROM ' . $GLOBALS['ecs']->table('underwear_type') . " WHERE good_id = '" . $goods_id . "'"
    );
    if ($uw_count > 0) {
        $underwear_note = 'underwear_type_rows';
    }

    $cart_count = (int) $GLOBALS['db']->getOne(
        'SELECT COUNT(*) FROM ' . $GLOBALS['ecs']->table('cart') .
        " WHERE goods_id = '" . $goods_id . "' AND zengsong = 0"
    );

    // 新增：查询其他需要级联更新的表
    $other_tables = array();
    
    // ecs_cart
    $cart = $GLOBALS['db']->getAll(
        'SELECT rec_id, goods_attr_id FROM ' . $GLOBALS['ecs']->table('cart') .
        " WHERE goods_id = '" . $goods_id . "'"
    );
    $other_tables['cart'] = array('data' => $cart, 'name' => '購物車表');
    
    // ecs_order_goods
    $order_goods = $GLOBALS['db']->getAll(
        'SELECT rec_id, goods_attr_id FROM ' . $GLOBALS['ecs']->table('order_goods') .
        " WHERE goods_id = '" . $goods_id . "'"
    );
    $other_tables['order_goods'] = array('data' => $order_goods, 'name' => '訂單商品列表');
    
    // ecs_return_order_goods
    $return_order_goods = $GLOBALS['db']->getAll(
        'SELECT rec_id, goods_attr_id FROM ' . $GLOBALS['ecs']->table('return_order_goods') .
        " WHERE goods_id = '" . $goods_id . "'"
    );
    $other_tables['return_order_goods'] = array('data' => $return_order_goods, 'name' => '退貨訂單商品');
    
    // ecs_fb_dialogue_goods
    $fb_dialogue_goods = $GLOBALS['db']->getAll(
        'SELECT fb_dialogue_goods_id, goods_attr_id FROM ' . $GLOBALS['ecs']->table('fb_dialogue_goods') .
        " WHERE goods_id = '" . $goods_id . "'"
    );
    $other_tables['fb_dialogue_goods'] = array('data' => $fb_dialogue_goods, 'name' => 'FB對話商品');
    
    // ecs_products_bak
    $products_bak = $GLOBALS['db']->getAll(
        'SELECT product_id, goods_attr FROM ' . $GLOBALS['ecs']->table('products_bak') .
        " WHERE goods_id = '" . $goods_id . "'"
    );
    $other_tables['products_bak'] = array('data' => $products_bak, 'name' => '商品備份表');
    
    // ecs_transfers_detail (字段名是 goods_attr 而不是 goods_attr_id)
    $transfers_detail = $GLOBALS['db']->getAll(
        'SELECT transfers_detail_id, goods_attr FROM ' . $GLOBALS['ecs']->table('transfers_detail') .
        " WHERE goods_id = '" . $goods_id . "'"
    );
    $other_tables['transfers_detail'] = array('data' => $transfers_detail, 'name' => '調撥明細表');
    
    // ecs_product_code (字段名是 goods_attr 而不是 goods_attr_id)
    $product_code = $GLOBALS['db']->getAll(
        'SELECT id, product_sn, product_sn_code, goods_attr FROM ' . $GLOBALS['ecs']->table('product_code') .
        " WHERE goods_id = '" . $goods_id . "'"
    );
    $other_tables['product_code'] = array('data' => $product_code, 'name' => '商品列表備份');
    
    // ecs_underwear_type (有多个字段需要更新：goods_attr_id_c, goods_attr_id_s, goods_attr_id_k)
    $underwear_type = $GLOBALS['db']->getAll(
        'SELECT n_id, good_id, goods_attr_id_c, goods_attr_id_s, goods_attr_id_k FROM ' . $GLOBALS['ecs']->table('underwear_type') .
        " WHERE good_id = '" . $goods_id . "'"
    );
    $other_tables['underwear_type'] = array('data' => $underwear_type, 'name' => '內衣類型表');

    $sim_old_to_new = array();
    foreach ($attrs as $row) {
        $oid = (int) $row['goods_attr_id'];
        $m = $map[$oid];
        $key = $m['attr_id'] . "\x00" . $m['attr_value'];
        if (!isset($sim_old_to_new[$key])) {
            // 预览时使用原始格式，实际更新时会生成新的 goods_attr_id
            $sim_old_to_new[$key] = $oid;
        }
        $sim_old_to_new[$oid] = $sim_old_to_new[$key];
    }

    $product_preview = array();
    foreach ($products as $p) {
        $old_ga = trim((string) $p['goods_attr']);
        $new_ga = '';
        if ($old_ga !== '') {
            $parts = explode('|', $old_ga);
            $new_parts = array();
            $ok = true;
            foreach ($parts as $part) {
                $part = trim($part);
                if ($part === '') {
                    continue;
                }
                $gid = (int) $part;
                if (!isset($map[$gid])) {
                    $ok = false;
                    break;
                }
                $new_parts[] = (int) $sim_old_to_new[$gid];
            }
            if ($ok && !empty($new_parts)) {
                $new_parts = array_unique($new_parts);
                $new_ga = implode('|', $new_parts) . ' (預覽用暫代 ID，實際以寫入後為準)';
            } else {
                $new_ga = '(無法對應，請檢查貨品 goods_attr)';
            }
        }
        $product_preview[] = array(
            'product_id' => $p['product_id'],
            'product_sn' => $p['product_sn'],
            'product_sn_code' => $p['product_sn_code'],
            'goods_attr_old' => $old_ga,
            'goods_attr_new_hint' => $new_ga,
            'areaid' => $p['areaid'],
        );
    }

    $pa_preview = array();
    foreach ($price_rows as $pr) {
        $hid = (int) $pr['hd_id'];
        $pa_preview[] = array(
            'id' => isset($pr['id']) ? $pr['id'] : '',
            'hd_id' => $hid,
            'hd_id_new_hint' => isset($map[$hid]) ? '(將改為新 goods_attr_id)' : '(非本商品屬性，略)',
            'areaid' => $pr['areaid'],
            'areaid_rate' => $pr['areaid_rate'],
            'price' => $pr['price'],
        );
    }

    // 新增：生成其他表的预览数据
    $other_tables_preview = array();
    foreach ($other_tables as $table_name => $table_info) {
        $rows = $table_info['data'];
        $table_preview = array();
        foreach ($rows as $row) {
            $preview_item = array();
            foreach ($row as $key => $value) {
                $preview_item[$key] = $value;
            }
            
            // 处理不同表的goods_attr_id格式
            if (isset($row['goods_attr_id'])) {
                $old_gai = trim((string) $row['goods_attr_id']);
                $new_gai = '';
                if ($old_gai !== '') {
                    // 逗号分隔格式：32,354,38
                    $parts = preg_split('/\s*,\s*/', $old_gai);
                    $new_parts = array();
                    $ok = true;
                    foreach ($parts as $part) {
                        $part = trim($part);
                        if ($part === '') {
                            continue;
                        }
                        $gid = (int) $part;
                        if (!isset($map[$gid])) {
                            $ok = false;
                            break;
                        }
                        $new_parts[] = (int) $sim_old_to_new[$gid];
                    }
                    if ($ok && !empty($new_parts)) {
                        $new_parts = array_unique($new_parts);
                        $new_gai = implode(',', $new_parts) . ' (預覽用暫代 ID，實際以寫入後為準)';
                    } else {
                        $new_gai = '(無法對應，請檢查 goods_attr_id)';
                    }
                }
                $preview_item['goods_attr_id_old'] = $old_gai;
                $preview_item['goods_attr_id_new_hint'] = $new_gai;
            } elseif (isset($row['goods_attr'])) {
                // 竖线分隔格式：19720|19726
                $old_ga = trim((string) $row['goods_attr']);
                $new_ga = '';
                if ($old_ga !== '') {
                    $parts = explode('|', $old_ga);
                    $new_parts = array();
                    $ok = true;
                    foreach ($parts as $part) {
                        $part = trim($part);
                        if ($part === '') {
                            continue;
                        }
                        $gid = (int) $part;
                        if (!isset($map[$gid])) {
                            $ok = false;
                            break;
                        }
                        $new_parts[] = (int) $sim_old_to_new[$gid];
                    }
                    if ($ok && !empty($new_parts)) {
                        $new_parts = array_unique($new_parts);
                        $new_ga = implode('|', $new_parts) . ' (預覽用暫代 ID，實際以寫入後為準)';
                    } else {
                        $new_ga = '(無法對應，請檢查 goods_attr)';
                    }
                }
                $preview_item['goods_attr_old'] = $old_ga;
                $preview_item['goods_attr_new_hint'] = $new_ga;
            } elseif (isset($row['goods_attr_id_c'])) {
                // 内衣类型表的多个字段
                $fields = array('goods_attr_id_c', 'goods_attr_id_s', 'goods_attr_id_k');
                foreach ($fields as $field) {
                    if (isset($row[$field])) {
                        $old_val = trim((string) $row[$field]);
                        $new_val = '';
                        if ($old_val !== '') {
                            $parts = preg_split('/\s*,\s*/', $old_val);
                            $new_parts = array();
                            $ok = true;
                            foreach ($parts as $part) {
                                $part = trim($part);
                                if ($part === '') {
                                    continue;
                                }
                                $gid = (int) $part;
                                if (!isset($map[$gid])) {
                                    $ok = false;
                                    break;
                                }
                                $new_parts[] = (int) $sim_old_to_new[$gid];
                            }
                            if ($ok && !empty($new_parts)) {
                                $new_parts = array_unique($new_parts);
                                $new_val = implode(',', $new_parts) . ' (預覽用暫代 ID，實際以寫入後為準)';
                            } else {
                                $new_val = '(無法對應，請檢查 ' . $field . ')';
                            }
                        }
                        $preview_item[$field . '_old'] = $old_val;
                        $preview_item[$field . '_new_hint'] = $new_val;
                    }
                }
            }
            
            $table_preview[] = $preview_item;
        }
        $other_tables_preview[$table_name] = array(
            'name' => $table_info['name'],
            'count' => count($rows),
            'data' => $table_preview,
        );
    }

    return array(
        'products' => $product_preview,
        'products_count' => count($products),
        'price_area_count' => count($price_rows),
        'price_area_sample' => $pa_preview,
        'underwear_type_note' => $underwear_note,
        'cart_count' => $cart_count,
        'barcode_unchanged_note' => true,
        'other_tables' => $other_tables_preview,
    );
}

/**
 * @param array $map same as normalize
 * @return array{ok:bool,message:string}
 */
function gtc_apply_conversion($goods_id, $target_cat_id, $attrs, $map)
{
    $goods_id = (int) $goods_id;
    $target_cat_id = (int) $target_cat_id;
    $db = $GLOBALS['db'];
    $ecs = $GLOBALS['ecs'];

    $snapshot = gtc_build_snapshot($goods_id);
    $source_cat_id = (int) $snapshot['goods_type'];

    $old_ids = array();
    foreach ($attrs as $row) {
        $old_ids[] = (int) $row['goods_attr_id'];
    }

    $db->query('START TRANSACTION');
    $error_message = '';
    
    $cache_key_to_new_id = array();
    $old_to_new = array();

    foreach ($attrs as $row) {
        $oid = (int) $row['goods_attr_id'];
        $m = $map[$oid];
        $key = $m['attr_id'] . "\x00" . $m['attr_value'];
        if (isset($cache_key_to_new_id[$key])) {
            $old_to_new[$oid] = $cache_key_to_new_id[$key];
            continue;
        }

        $ins = array(
            'attr_id' => $m['attr_id'],
            'goods_id' => $goods_id,
            'attr_value' => $m['attr_value'],
            'attr_value_en' => $m['attr_value_en'],
            'attr_price' => $m['attr_price'],
            'order_by_id' => $m['order_by_id'],
            'attr_desc' => $m['attr_desc'],
        );
        $db->autoExecute($ecs->table('goods_attr'), $ins, 'INSERT');
        $new_id = (int) $db->insert_id();
        if ($new_id <= 0) {
            $error_message = 'insert_goods_attr_failed';
            break;
        }
        $cache_key_to_new_id[$key] = $new_id;
        $old_to_new[$oid] = $new_id;
    }

    $products = $db->getAll(
            'SELECT product_id, goods_attr FROM ' . $ecs->table('products') .
            " WHERE goods_id = '" . $goods_id . "'"
        );
        foreach ($products as $pr) {
            $old_ga = trim((string) $pr['goods_attr']);
            if ($old_ga === '') {
                continue;
            }
            $parts = explode('|', $old_ga);
            $new_parts = array();
            $product_error = false;
            foreach ($parts as $part) {
                $part = trim($part);
                if ($part === '') {
                    continue;
                }
                $gid = (int) $part;
                if (!isset($old_to_new[$gid])) {
                    $error_message = 'product_attr_unmapped:' . $gid;
                    $product_error = true;
                    break 2;
                }
                $new_parts[] = $old_to_new[$gid];
            }
            if ($product_error) {
                break;
            }
            $new_parts = array_unique($new_parts);
            $sorted = sort_goods_attr_id_array($new_parts);
            $new_str = '';
            if (!empty($sorted['sort'])) {
                $new_str = implode('|', $sorted['sort']);
            } else {
                $new_str = implode('|', $new_parts);
            }
            $db->query(
                'UPDATE ' . $ecs->table('products') . " SET goods_attr = '" . $db->escape_string($new_str) . "' " .
                " WHERE product_id = '" . (int) $pr['product_id'] . "' LIMIT 1"
            );
        }

        $pcodes = $db->getAll(
            'SELECT id, goods_attr FROM ' . $ecs->table('product_code') .
            " WHERE goods_id = '" . $goods_id . "'"
        );
        foreach ($pcodes as $pc) {
            $old_ga = trim((string) $pc['goods_attr']);
            if ($old_ga === '') {
                continue;
            }
            $parts = explode('|', $old_ga);
            $new_parts = array();
            foreach ($parts as $part) {
                $gid = (int) trim($part);
                if ($gid && isset($old_to_new[$gid])) {
                    $new_parts[] = $old_to_new[$gid];
                }
            }
            $new_parts = array_unique($new_parts);
            $sorted = sort_goods_attr_id_array($new_parts);
            $new_str = !empty($sorted['sort']) ? implode('|', $sorted['sort']) : implode('|', $new_parts);
            $db->query(
                'UPDATE ' . $ecs->table('product_code') . " SET goods_attr = '" . $db->escape_string($new_str) . "' " .
                " WHERE id = '" . (int) $pc['id'] . "' LIMIT 1"
            );
        }

        $pa_rows = $db->getAll(
            'SELECT * FROM ' . $ecs->table('price_area') .
            " WHERE goods_id = '" . $goods_id . "' AND price_type = 'attr_price'"
        );
        foreach ($pa_rows as $pa) {
            $pk = 0;
            if (isset($pa['id'])) {
                $pk = (int) $pa['id'];
            } elseif (isset($pa['pa_id'])) {
                $pk = (int) $pa['pa_id'];
            }
            if ($pk <= 0) {
                continue;
            }
            $pk_field = isset($pa['id']) ? 'id' : 'pa_id';
            $hid = (int) $pa['hd_id'];
            if (isset($old_to_new[$hid])) {
                $nid = (int) $old_to_new[$hid];
                $dup = (int) $db->getOne(
                    'SELECT ' . $pk_field . ' FROM ' . $ecs->table('price_area') .
                    " WHERE goods_id = '" . $goods_id . "' AND price_type = 'attr_price' " .
                    " AND hd_id = '" . $nid . "' AND " . $pk_field . " <> '" . $pk . "' LIMIT 1"
                );
                if ($dup > 0) {
                    $db->query('DELETE FROM ' . $ecs->table('price_area') . " WHERE " . $pk_field . " = '" . $pk . "' LIMIT 1");
                } else {
                    $db->query(
                        'UPDATE ' . $ecs->table('price_area') . " SET hd_id = '" . $nid . "' " .
                        " WHERE " . $pk_field . " = '" . $pk . "' LIMIT 1"
                    );
                }
            }
        }

        $uw_cols = array('goods_attr_id_c', 'goods_attr_id_s', 'goods_attr_id_k');
        $uw_rows = $db->getAll('SELECT * FROM ' . $ecs->table('underwear_type') . " WHERE good_id = '" . $goods_id . "'");
        foreach ($uw_rows as $uw) {
            $upd = array();
            foreach ($uw_cols as $col) {
                if (!isset($uw[$col])) {
                    continue;
                }
                $v = trim((string) $uw[$col]);
                if ($v !== '') {
                    $parts = preg_split('/\s*,\s*/', $v);
                    $new_parts = array();
                    foreach ($parts as $part) {
                        $part = trim($part);
                        if ($part === '') {
                            continue;
                        }
                        $gid = (int) $part;
                        if (isset($old_to_new[$gid])) {
                            $new_parts[] = $old_to_new[$gid];
                        }
                    }
                    if (!empty($new_parts)) {
                        $new_parts = array_unique($new_parts);
                        $sorted = sort_goods_attr_id_array($new_parts);
                        $upd[$col] = !empty($sorted['sort']) ? implode(',', $sorted['sort']) : implode(',', $new_parts);
                    }
                }
            }
            if (!empty($upd) && isset($uw['n_id'])) {
                $db->autoExecute($ecs->table('underwear_type'), $upd, 'UPDATE', "n_id = '" . (int) $uw['n_id'] . "'");
            }
        }

        // 更新购物车表
        $carts = $db->getAll(
            'SELECT rec_id, goods_attr_id FROM ' . $ecs->table('cart') .
            " WHERE goods_id = '" . $goods_id . "'"
        );
        foreach ($carts as $c) {
            $gai = trim((string) $c['goods_attr_id']);
            if ($gai === '') {
                continue;
            }
            $parts = preg_split('/\s*,\s*/', $gai);
            $new_parts = array();
            foreach ($parts as $part) {
                $part = trim($part);
                if ($part === '') {
                    continue;
                }
                $gid = (int) $part;
                if (isset($old_to_new[$gid])) {
                    $new_parts[] = $old_to_new[$gid];
                }
            }
            $new_parts = array_unique($new_parts);
            $sorted = sort_goods_attr_id_array($new_parts);
            $new_str = !empty($sorted['sort']) ? implode(',', $sorted['sort']) : implode(',', $new_parts);
            $db->query(
                'UPDATE ' . $ecs->table('cart') . " SET goods_attr_id = '" . $db->escape_string($new_str) . "' " .
                " WHERE rec_id = '" . (int) $c['rec_id'] . "' LIMIT 1"
            );
        }

        // 更新订单商品表
        $order_goods = $db->getAll(
            'SELECT order_id, rec_id, goods_attr_id FROM ' . $ecs->table('order_goods') .
            " WHERE goods_id = '" . $goods_id . "'"
        );
        foreach ($order_goods as $og) {
            $gai = trim((string) $og['goods_attr_id']);
            if ($gai === '') {
                continue;
            }
            $parts = preg_split('/\s*,\s*/', $gai);
            $new_parts = array();
            foreach ($parts as $part) {
                $part = trim($part);
                if ($part === '') {
                    continue;
                }
                $gid = (int) $part;
                if (isset($old_to_new[$gid])) {
                    $new_parts[] = $old_to_new[$gid];
                }
            }
            $new_parts = array_unique($new_parts);
            $sorted = sort_goods_attr_id_array($new_parts);
            $new_str = !empty($sorted['sort']) ? implode(',', $sorted['sort']) : implode(',', $new_parts);
            $db->query(
                'UPDATE ' . $ecs->table('order_goods') . " SET goods_attr_id = '" . $db->escape_string($new_str) . "' " .
                " WHERE order_id = '" . (int) $og['order_id'] . "' AND rec_id = '" . (int) $og['rec_id'] . "' LIMIT 1"
            );
        }

        // 更新退货订单商品表
        $return_order_goods = $db->getAll(
            'SELECT rec_id, goods_attr_id FROM ' . $ecs->table('return_order_goods') .
            " WHERE goods_id = '" . $goods_id . "'"
        );
        foreach ($return_order_goods as $rog) {
            $gai = trim((string) $rog['goods_attr_id']);
            if ($gai === '') {
                continue;
            }
            $parts = preg_split('/\s*,\s*/', $gai);
            $new_parts = array();
            foreach ($parts as $part) {
                $part = trim($part);
                if ($part === '') {
                    continue;
                }
                $gid = (int) $part;
                if (isset($old_to_new[$gid])) {
                    $new_parts[] = $old_to_new[$gid];
                }
            }
            $new_parts = array_unique($new_parts);
            $sorted = sort_goods_attr_id_array($new_parts);
            $new_str = !empty($sorted['sort']) ? implode(',', $sorted['sort']) : implode(',', $new_parts);
            $db->query(
                'UPDATE ' . $ecs->table('return_order_goods') . " SET goods_attr_id = '" . $db->escape_string($new_str) . "' " .
                " WHERE rec_id = '" . (int) $rog['rec_id'] . "' LIMIT 1"
            );
        }

        // 更新 FB 对话商品表
        $fb_dialogue_goods = $db->getAll(
            'SELECT fb_dialogue_goods_id, goods_attr_id FROM ' . $ecs->table('fb_dialogue_goods') .
            " WHERE goods_id = '" . $goods_id . "'"
        );
        foreach ($fb_dialogue_goods as $fdg) {
            $gai = trim((string) $fdg['goods_attr_id']);
            if ($gai === '') {
                continue;
            }
            $parts = preg_split('/\s*,\s*/', $gai);
            $new_parts = array();
            foreach ($parts as $part) {
                $part = trim($part);
                if ($part === '') {
                    continue;
                }
                $gid = (int) $part;
                if (isset($old_to_new[$gid])) {
                    $new_parts[] = $old_to_new[$gid];
                }
            }
            $new_parts = array_unique($new_parts);
            $sorted = sort_goods_attr_id_array($new_parts);
            $new_str = !empty($sorted['sort']) ? implode(',', $sorted['sort']) : implode(',', $new_parts);
            $db->query(
                'UPDATE ' . $ecs->table('fb_dialogue_goods') . " SET goods_attr_id = '" . $db->escape_string($new_str) . "' " .
                " WHERE fb_dialogue_goods_id = '" . (int) $fdg['fb_dialogue_goods_id'] . "' LIMIT 1"
            );
        }

        // 更新商品备份表
        $products_bak = $db->getAll(
            'SELECT product_id, goods_attr FROM ' . $ecs->table('products_bak') .
            " WHERE goods_id = '" . $goods_id . "'"
        );
        foreach ($products_bak as $pb) {
            $old_ga = trim((string) $pb['goods_attr']);
            if ($old_ga === '') {
                continue;
            }
            $parts = explode('|', $old_ga);
            $new_parts = array();
            foreach ($parts as $part) {
                $part = trim($part);
                if ($part === '') {
                    continue;
                }
                $gid = (int) $part;
                if (isset($old_to_new[$gid])) {
                    $new_parts[] = $old_to_new[$gid];
                }
            }
            $new_parts = array_unique($new_parts);
            $sorted = sort_goods_attr_id_array($new_parts);
            $new_str = !empty($sorted['sort']) ? implode('|', $sorted['sort']) : implode('|', $new_parts);
            $db->query(
                'UPDATE ' . $ecs->table('products_bak') . " SET goods_attr = '" . $db->escape_string($new_str) . "' " .
                " WHERE product_id = '" . (int) $pb['product_id'] . "' LIMIT 1"
            );
        }

        // 更新调拨明细表 (字段名是 goods_attr 而不是 goods_attr_id)
        $transfers_detail = $db->getAll(
            'SELECT transfers_detail_id, goods_attr FROM ' . $ecs->table('transfers_detail') .
            " WHERE goods_id = '" . $goods_id . "'"
        );
        foreach ($transfers_detail as $td) {
            $gai = trim((string) $td['goods_attr']);
            if ($gai === '') {
                continue;
            }
            $parts = preg_split('/\s*,\s*/', $gai);
            $new_parts = array();
            foreach ($parts as $part) {
                $part = trim($part);
                if ($part === '') {
                    continue;
                }
                $gid = (int) $part;
                if (isset($old_to_new[$gid])) {
                    $new_parts[] = $old_to_new[$gid];
                }
            }
            $new_parts = array_unique($new_parts);
            $sorted = sort_goods_attr_id_array($new_parts);
            $new_str = !empty($sorted['sort']) ? implode(',', $sorted['sort']) : implode(',', $new_parts);
            $db->query(
                'UPDATE ' . $ecs->table('transfers_detail') . " SET goods_attr = '" . $db->escape_string($new_str) . "' " .
                " WHERE transfers_detail_id = '" . (int) $td['transfers_detail_id'] . "' LIMIT 1"
            );
        }

        if (!empty($old_ids)) {
            $in = db_create_in($old_ids, 'goods_attr_id');
            $db->query('DELETE FROM ' . $ecs->table('goods_attr') . ' WHERE ' . $in . " AND goods_id = '" . $goods_id . "'");
        }

        $db->query(
            'UPDATE ' . $ecs->table('goods') . " SET goods_type = '" . $target_cat_id . "' " .
            " WHERE goods_id = '" . $goods_id . "' LIMIT 1"
        );

    if ($error_message !== '') {
        $db->query('ROLLBACK');
        return array('ok' => false, 'message' => $error_message);
    }
    
    $db->query('COMMIT');
    gtc_save_conversion_log($goods_id, $source_cat_id, $target_cat_id, $snapshot);
    return array('ok' => true, 'message' => 'ok', 'old_to_new' => $old_to_new);
}
