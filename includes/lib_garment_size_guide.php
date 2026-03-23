<?php

/**
 * 依商品類型（goods_type）載入尺碼參考／建議規則（garment_size_guide 表）
 * 單品覆寫：garment_size_guide_goods（欄位非空則覆蓋同欄位，刪列即還原）
 */
if (!defined('IN_ECS')) {
    die('Hacking attempt');
}

/**
 * 表是否存在（須已執行 docs/sql/upgrade_garment_size_guide.sql）
 *
 * @return bool
 */
function garment_size_guide_table_exists()
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    $name = $GLOBALS['ecs']->prefix . 'garment_size_guide';
    $row = @$GLOBALS['db']->getOne("SHOW TABLES LIKE '" . mysql_like_quote($name) . "'");
    $cache = !empty($row);

    return $cache;
}

/**
 * 單品覆寫表是否存在（須已執行 docs/sql/upgrade_garment_size_guide_goods.sql）
 *
 * @return bool
 */
function garment_size_guide_goods_table_exists()
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    $name = $GLOBALS['ecs']->prefix . 'garment_size_guide_goods';
    $row = @$GLOBALS['db']->getOne("SHOW TABLES LIKE '" . mysql_like_quote($name) . "'");
    $cache = !empty($row);

    return $cache;
}

/**
 * @param array $row DB 列
 * @return array
 */
function _garment_size_guide_pack($row)
{
    $json = isset($row['recommend_json']) ? trim($row['recommend_json']) : '';
    return array(
        'has_guide' => true,
        'goods_type_id' => isset($row['goods_type_id']) ? (int) $row['goods_type_id'] : 0,
        'type_code' => isset($row['type_code']) ? $row['type_code'] : '',
        'title' => isset($row['title']) ? $row['title'] : '',
        'reference_html' => isset($row['reference_html']) ? $row['reference_html'] : '',
        'recommend_json' => $json,
        'recommend_json_html' => $json !== '' ? htmlspecialchars($json, ENT_QUOTES, 'UTF-8') : '',
        'recommend_json_b64' => $json !== '' ? base64_encode($json) : '',
        'is_product_override' => !empty($row['is_product_override']),
    );
}

/**
 * @param int $goods_type_id goods.goods_type
 * @return array{has_guide:bool,goods_type_id:int,type_code:string,title:string,reference_html:string,recommend_json:string,recommend_json_html:string,is_product_override:bool}
 */
function garment_size_guide_for_goods_type($goods_type_id)
{
    $goods_type_id = (int) $goods_type_id;
    $empty = array(
        'has_guide' => false,
        'goods_type_id' => $goods_type_id,
        'type_code' => '',
        'title' => '',
        'reference_html' => '',
        'recommend_json' => '',
        'recommend_json_html' => '',
        'recommend_json_b64' => '',
        'is_product_override' => false,
    );
    if ($goods_type_id <= 0) {
        return $empty;
    }
    if (!garment_size_guide_table_exists()) {
        return $empty;
    }
    $sql = 'SELECT goods_type_id, type_code, title, reference_html, recommend_json FROM ' .
        $GLOBALS['ecs']->table('garment_size_guide') .
        " WHERE goods_type_id = '" . $goods_type_id . "' LIMIT 1";
    $row = $GLOBALS['db']->getRow($sql);
    if (empty($row)) {
        return $empty;
    }
    $row['is_product_override'] = false;
    return _garment_size_guide_pack($row);
}

/**
 * 類型預設 + 單品覆寫（非空欄位覆蓋）。無單品列或全空則等同類型預設。
 *
 * @param int $goods_id
 * @param int $goods_type_id goods.goods_type
 */
function garment_size_guide_for_product($goods_id, $goods_type_id)
{
    $base = garment_size_guide_for_goods_type($goods_type_id);
    $goods_id = (int) $goods_id;
    if ($goods_id <= 0) {
        return $base;
    }
    if (!garment_size_guide_goods_table_exists()) {
        return $base;
    }
    $sql = 'SELECT goods_id, type_code, title, reference_html, recommend_json FROM ' .
        $GLOBALS['ecs']->table('garment_size_guide_goods') .
        " WHERE goods_id = '" . $goods_id . "' LIMIT 1";
    $ov = $GLOBALS['db']->getRow($sql);
    if (empty($ov)) {
        return $base;
    }
    $merged = $base;
    $merged['is_product_override'] = false;
    foreach (array('type_code', 'title', 'reference_html', 'recommend_json') as $f) {
        if (isset($ov[$f]) && trim((string) $ov[$f]) !== '') {
            $merged[$f] = $ov[$f];
            $merged['is_product_override'] = true;
        }
    }
    $json = isset($merged['recommend_json']) ? trim($merged['recommend_json']) : '';
    $merged['recommend_json'] = $json;
    $merged['recommend_json_html'] = $json !== '' ? htmlspecialchars($json, ENT_QUOTES, 'UTF-8') : '';
    $merged['recommend_json_b64'] = $json !== '' ? base64_encode($json) : '';
    $merged['has_guide'] = (
        trim((string) $merged['title']) !== '' ||
        trim((string) $merged['reference_html']) !== '' ||
        $json !== ''
    );
    $merged['goods_type_id'] = (int) $goods_type_id;
    return $merged;
}

/**
 * 解析 recommend_json，回傳建議尺碼字串；失敗回傳空字串。
 * JSON 格式見 docs/服裝類型尺碼參考說明.md
 *
 * @param array $measurements 例如 array('waist' => 70, 'hip' => 95)
 */
/**
 * 解析「我的尺碼」類字串為正數浮點；空或無效為 0。
 *
 * @param mixed $raw
 * @return float
 */
function garment_size_guide_parse_measure_val($raw)
{
    if ($raw === null || $raw === '') {
        return 0.0;
    }

    return floatval(preg_replace('/[^0-9.]/', '', (string) $raw));
}

/**
 * 由會員「我的尺碼」來源組出與 JSON inputs.id 對應之數值。
 * 欄位 id 與 sizemess 表單 input#id 一致（共 16 項）；另填 waist/hip/upper_bust 等別名以相容舊 JSON。
 *
 * @return array
 */
function garment_size_guide_member_measurements($user_id)
{
    $user_id = (int) $user_id;
    if ($user_id <= 0) {
        return array();
    }
    $row = $GLOBALS['db']->getRow(
        'SELECT mobile_phone, upper_bust, under_bust FROM ' . $GLOBALS['ecs']->table('users') .
        " WHERE user_id = '" . $user_id . "' LIMIT 1"
    );
    if (empty($row)) {
        return array();
    }
    $m = array();
    $ub_u = isset($row['under_bust']) ? floatval($row['under_bust']) : 0.0;
    $upe_u = isset($row['upper_bust']) ? floatval($row['upper_bust']) : 0.0;
    if ($ub_u > 0) {
        $m['underbust'] = $ub_u;
        $m['under_bust'] = $ub_u;
    }
    if ($upe_u > 0) {
        $m['bust'] = $upe_u;
        $m['upper_bust'] = $upe_u;
        $m['xiongwei'] = $upe_u;
    }
    $mobile_digits = '';
    if (!empty($row['mobile_phone'])) {
        $mobile_digits = preg_replace('/\D+/', '', (string) $row['mobile_phone']);
    }
    if ($mobile_digits === '') {
        garment_size_guide_member_measurements_aliases($m);

        return $m;
    }
    $bm = $GLOBALS['db']->getRow(
        'SELECT * FROM ' . $GLOBALS['ecs']->table('bodymes') .
        " WHERE mobile = '" . mysql_like_quote($mobile_digits) . "' ORDER BY mid DESC LIMIT 1"
    );
    if (empty($bm) || !is_array($bm)) {
        garment_size_guide_member_measurements_aliases($m);

        return $m;
    }

    $body_keys = array(
        'beichang', 'jiankuan', 'xiongwei', 'yaowei', 'tunwei', 'lingshen', 'shoubigenwei',
        'yaochang', 'cunchang', 'xiuchang', 'height', 'weight', 'gushang', 'xichang', 'kuchang',
    );
    foreach ($body_keys as $bk) {
        /* 上胸圍以 users.upper_bust 為準（已在上方寫入 xiongwei），勿被 bodymes 覆蓋 */
        if ($bk === 'xiongwei' && isset($m['xiongwei']) && (float) $m['xiongwei'] > 0) {
            continue;
        }
        $v = garment_size_guide_parse_measure_val(isset($bm[$bk]) ? $bm[$bk] : '');
        if ($v > 0) {
            $m[$bk] = $v;
        }
    }

    if (isset($m['xiongwei']) && (float) $m['xiongwei'] > 0) {
        if (!isset($m['bust'])) {
            $m['bust'] = (float) $m['xiongwei'];
        }
        if (!isset($m['upper_bust'])) {
            $m['upper_bust'] = (float) $m['xiongwei'];
        }
    }
    $ubb = garment_size_guide_parse_measure_val(isset($bm['under_bust']) ? $bm['under_bust'] : '');
    if ($ubb > 0 && !isset($m['under_bust'])) {
        $m['underbust'] = $ubb;
        $m['under_bust'] = $ubb;
    }

    garment_size_guide_member_measurements_aliases($m);

    return $m;
}

/**
 * 舊版 recommend_json 可能用 waist/hip 等 id；由 canonical 欄位補上別名。
 *
 * @param array $m
 */
function garment_size_guide_member_measurements_aliases(&$m)
{
    if (!is_array($m)) {
        return;
    }
    if (isset($m['yaowei']) && !isset($m['waist'])) {
        $m['waist'] = $m['yaowei'];
    }
    if (isset($m['tunwei']) && !isset($m['hip'])) {
        $m['hip'] = $m['tunwei'];
    }
    if (isset($m['jiankuan']) && !isset($m['shoulder'])) {
        $m['shoulder'] = $m['jiankuan'];
    }
    if (isset($m['xiongwei'])) {
        if (!isset($m['bust'])) {
            $m['bust'] = $m['xiongwei'];
        }
        if (!isset($m['upper_bust'])) {
            $m['upper_bust'] = $m['xiongwei'];
        }
    }
}

/**
 * 依「我的尺碼」數據與後台 recommend_json 計算建議尺碼；資料不足回傳空字串。
 */
function garment_size_guide_recommend_for_user($recommend_json, $user_id)
{
    if ($recommend_json === '' || (int) $user_id <= 0) {
        return '';
    }
    $cfg = json_decode($recommend_json, true);
    if (!is_array($cfg) || empty($cfg['rows']) || !is_array($cfg['rows'])) {
        return '';
    }
    $inputs = isset($cfg['inputs']) && is_array($cfg['inputs']) ? $cfg['inputs'] : array();
    if (empty($inputs)) {
        return '';
    }
    $m = garment_size_guide_member_measurements((int) $user_id);
    foreach ($inputs as $inp) {
        if (!is_array($inp) || empty($inp['id'])) {
            continue;
        }
        $id = $inp['id'];
        if (!isset($m[$id]) || (float) $m[$id] <= 0) {
            return '';
        }
    }
    return garment_size_guide_eval_recommend($recommend_json, $m);
}

/**
 * 在商品頁用：附帶 member_rec_status、member_suggest_size（依登入狀態與資料完整性）。
 */
function garment_size_guide_with_member_recommend($guide, $user_id)
{
    $guide['member_suggest_size'] = '';
    $guide['member_rec_status'] = 'none';
    if (empty($guide['recommend_json']) || trim($guide['recommend_json']) === '') {
        return $guide;
    }
    $uid = (int) $user_id;
    if ($uid <= 0) {
        $guide['member_rec_status'] = 'guest';
        return $guide;
    }
    $label = garment_size_guide_recommend_for_user($guide['recommend_json'], $uid);
    if ($label !== '') {
        $guide['member_suggest_size'] = $label;
        $guide['member_rec_status'] = 'ok';
    } else {
        $guide['member_rec_status'] = 'incomplete';
    }
    return $guide;
}

function garment_size_guide_eval_recommend($recommend_json, $measurements)
{
    if ($recommend_json === '' || !is_array($measurements)) {
        return '';
    }
    $cfg = json_decode($recommend_json, true);
    if (!is_array($cfg) || empty($cfg['rows']) || !is_array($cfg['rows'])) {
        return '';
    }
    foreach ($cfg['rows'] as $row) {
        if (!is_array($row)) {
            continue;
        }
        $ok = true;
        foreach ($row as $k => $v) {
            if ($k === 'label' || $k === 'size') {
                continue;
            }
            if (substr($k, -4) === '_max') {
                $id = substr($k, 0, -4);
                if (!isset($measurements[$id]) || (float) $measurements[$id] > (float) $v) {
                    $ok = false;
                    break;
                }
            } elseif (substr($k, -4) === '_min') {
                $id = substr($k, 0, -4);
                if (!isset($measurements[$id]) || (float) $measurements[$id] < (float) $v) {
                    $ok = false;
                    break;
                }
            }
        }
        if ($ok) {
            if (isset($row['label'])) {
                return (string) $row['label'];
            }
            if (isset($row['size'])) {
                return (string) $row['size'];
            }
        }
    }
    return '';
}
