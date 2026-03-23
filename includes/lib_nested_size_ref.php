<?php

/**
 * 巢狀尺碼參考（單品）— 類型設定與明細
 * 說明見 docs/巢狀尺碼參考表_設計說明.md
 */

if (!defined('IN_ECS')) {
    die('Hacking attempt');
}

/**
 * 讀取某商品類型之巢狀尺碼設定；無則回傳預設結構（未寫入 DB）。
 *
 * @return array
 */
function nested_size_goods_type_config($goods_type_id)
{
    $goods_type_id = (int) $goods_type_id;
    if ($goods_type_id <= 0) {
        return nested_size_goods_type_config_defaults($goods_type_id);
    }

    $sql = 'SELECT * FROM ' . $GLOBALS['ecs']->table('goods_type_nested_size') .
        " WHERE goods_type_id = '" . $goods_type_id . "' LIMIT 1";
    $row = $GLOBALS['db']->getRow($sql);
    if (empty($row)) {
        return nested_size_goods_type_config_defaults($goods_type_id);
    }

    if (empty($row['attr_axes'])) {
        $row['attr_axes'] = nested_size_attr_axes_csv_from_legacy($row);
    }
    if (!isset($row['measure_def_json'])) {
        $row['measure_def_json'] = '';
    }

    return $row;
}

/**
 * 清除 measure_def_json 欄位是否存在之快取（執行 ALTER 後需重查）。
 */
function nested_size_goods_type_config_reset_measure_def_json_column_cache()
{
    unset($GLOBALS['_nested_size_measure_def_json_column_cache']);
}

/**
 * ecs_goods_type_nested_size 是否已有 measure_def_json 欄位。
 * 若未執行 v3 遷移，cls_mysqli::autoExecute 會略過不存在的欄位，儲存成功但起始／間距不會寫入。
 *
 * @return bool
 */
function nested_size_goods_type_config_has_measure_def_json_column()
{
    if (isset($GLOBALS['_nested_size_measure_def_json_column_cache'])) {
        return $GLOBALS['_nested_size_measure_def_json_column_cache'];
    }
    $tbl = $GLOBALS['ecs']->table('goods_type_nested_size');
    $one = @$GLOBALS['db']->getRow('SHOW COLUMNS FROM ' . $tbl . " LIKE 'measure_def_json'");
    $GLOBALS['_nested_size_measure_def_json_column_cache'] = !empty($one);

    return $GLOBALS['_nested_size_measure_def_json_column_cache'];
}

/**
 * 若缺 measure_def_json 則自動 ALTER（需 DB 帳號具 ALTER 權限；與手動跑 v3 add column 等效）。
 * 於後台「巢狀尺碼 — 類型設定」載入時呼叫，避免人工執行 SQL。
 *
 * @return bool 欄位已存在或已成功新增
 */
function nested_size_goods_type_config_ensure_measure_def_json_column()
{
    static $attempted = false;
    if ($attempted) {
        return nested_size_goods_type_config_has_measure_def_json_column();
    }
    $attempted = true;

    nested_size_goods_type_config_reset_measure_def_json_column_cache();

    if (nested_size_goods_type_config_has_measure_def_json_column()) {
        return true;
    }

    $tbl = $GLOBALS['ecs']->table('goods_type_nested_size');
    $sql = 'ALTER TABLE ' . $tbl . " ADD COLUMN `measure_def_json` TEXT NULL COMMENT 'nested_size measure_def' AFTER `measure_keys`";
    $GLOBALS['db']->query($sql, 'SILENT');
    $errno = (int) $GLOBALS['db']->errno();
    /* 1060 = Duplicate column（併發或已手動加過） */
    if ($errno === 0 || $errno === 1060) {
        nested_size_goods_type_config_reset_measure_def_json_column_cache();

        return nested_size_goods_type_config_has_measure_def_json_column();
    }
    /* 舊庫可能尚無 measure_keys，無法 AFTER */
    $sql2 = 'ALTER TABLE ' . $tbl . ' ADD COLUMN `measure_def_json` TEXT NULL';
    $GLOBALS['db']->query($sql2, 'SILENT');
    $errno2 = (int) $GLOBALS['db']->errno();
    if ($errno2 === 0 || $errno2 === 1060) {
        nested_size_goods_type_config_reset_measure_def_json_column_cache();

        return nested_size_goods_type_config_has_measure_def_json_column();
    }

    return false;
}

/**
 * 由舊三欄組出 attr_axes CSV（向後兼容）。
 *
 * @param array $row
 * @return string
 */
function nested_size_attr_axes_csv_from_legacy($row)
{
    $ids = array();
    foreach (array('attr_band', 'attr_cup', 'attr_style') as $k) {
        $id = isset($row[$k]) ? (int) $row[$k] : 0;
        if ($id > 0) {
            $ids[] = $id;
        }
    }

    return implode(',', $ids);
}

/**
 * 舊版量度鍵 → 與「我的尺碼」input#id 一致之 canonical id（已存 DB 的 CSV 讀取時正規化）。
 *
 * @return array
 */
function nested_size_measure_key_legacy_map()
{
    return array(
        'waist' => 'yaowei',
        'hip' => 'tunwei',
        'upper_bust' => 'xiongwei',
        'shoulder' => 'jiankuan',
    );
}

/**
 * 可選量度鍵（id => 後台顯示名）；與 sizemess「我的尺碼」input#id 及 garment_size_guide inputs.id 一致（共 16 項）。
 *
 * @return array
 */
function nested_size_measurement_key_options()
{
    return array(
        'beichang' => '背長(cm)',
        'height' => '身高(cm)',
        'weight' => '體重(kg)',
        'jiankuan' => '肩寬(cm)',
        'xiongwei' => '上胸圍(cm)',
        'under_bust' => '下胸圍(cm)',
        'yaowei' => '腰圍(cm)',
        'tunwei' => '臀圍(cm)',
        'lingshen' => '領深(cm)',
        'shoubigenwei' => '手臂根圍(cm)',
        'yaochang' => '腰長(cm)',
        'cunchang' => '肘長(cm)',
        'xiuchang' => '袖長(cm)',
        'gushang' => '股上(cm)',
        'xichang' => '膝長(cm)',
        'kuchang' => '褲長(cm)',
    );
}

/**
 * 解析 DB 之 measure_def_json。
 *
 * @param string $json
 * @return array 量度鍵 id => array('start'=>float|null,'step'=>float|null,'offset'=>float|null)
 */
function nested_size_measure_def_parse($json)
{
    $out = array();
    $raw = json_decode(trim((string) $json), true);
    if (!is_array($raw)) {
        return $out;
    }
    $opts = nested_size_measurement_key_options();
    foreach ($raw as $k => $v) {
        if (!isset($opts[$k]) || !is_array($v)) {
            continue;
        }
        $start = nested_size_ref_parse_decimal(isset($v['start']) ? $v['start'] : '');
        $step = nested_size_ref_parse_decimal(isset($v['step']) ? $v['step'] : '');
        $offset = nested_size_ref_parse_decimal(isset($v['offset']) ? $v['offset'] : '');
        $out[$k] = array(
            'start' => $start,
            'step' => $step,
        );
        if ($offset !== null) {
            $out[$k]['offset'] = $offset;
        }
    }

    return $out;
}

/**
 * 將類型已儲存之 measure_def 與內建預設合併：勾選了量度鍵但 JSON 未填或缺 start／step 時，用預設補齊，初稿才有數字。
 * 起始值明確為 0 表示「不使用此量度、不顯示於表」：不補預設間距；若未填間距則視為 0，一併寫入 JSON。
 *
 * @param array $parsed nested_size_measure_def_parse 結果
 * @param array $measure_keys string[]
 * @return array 同 parse 結構
 */
function nested_size_measure_def_merge_defaults(array $parsed, array $measure_keys)
{
    $defaults = nested_size_measure_def_defaults();
    $out = $parsed;
    foreach ($measure_keys as $mk) {
        if (!isset($defaults[$mk]) || !is_array($defaults[$mk])) {
            continue;
        }
        if (!isset($out[$mk]) || !is_array($out[$mk])) {
            $out[$mk] = array();
        }
        $st = isset($out[$mk]['start']) ? $out[$mk]['start'] : null;
        $sp = isset($out[$mk]['step']) ? $out[$mk]['step'] : null;
        $startExplicitZero = ($st !== null && abs((float) $st) < 1e-9);
        if ($st === null && isset($defaults[$mk]['start'])) {
            $out[$mk]['start'] = (float) $defaults[$mk]['start'];
            $st = $out[$mk]['start'];
            $startExplicitZero = false;
        }
        if ($startExplicitZero) {
            if ($sp === null) {
                $out[$mk]['step'] = 0.0;
            }
        } elseif ($sp === null && isset($defaults[$mk]['step'])) {
            $out[$mk]['step'] = (float) $defaults[$mk]['step'];
        }
        /* offset：依「起始＋間距」算出之區間整段平移（cm 或 kg）；未填則 0 */
        $of = isset($out[$mk]['offset']) ? $out[$mk]['offset'] : null;
        if ($of === null) {
            $out[$mk]['offset'] = isset($defaults[$mk]['offset']) ? (float) $defaults[$mk]['offset'] : 0.0;
        }
    }

    return $out;
}

/**
 * 由 POST measure_def 與已選量度鍵組出 JSON 字串（僅保留白名單內之鍵）。
 *
 * @param array $data
 * @param array $measure_keys_arr string[]
 * @return string
 */
function nested_size_measure_def_json_from_post($data, array $measure_keys_arr)
{
    $raw = (isset($data['measure_def']) && is_array($data['measure_def'])) ? $data['measure_def'] : array();
    $out = array();
    foreach ($measure_keys_arr as $mk) {
        if (!isset($raw[$mk]) || !is_array($raw[$mk])) {
            continue;
        }
        $start = nested_size_ref_parse_decimal(isset($raw[$mk]['start']) ? $raw[$mk]['start'] : '');
        $step = nested_size_ref_parse_decimal(isset($raw[$mk]['step']) ? $raw[$mk]['step'] : '');
        $offset = nested_size_ref_parse_decimal(isset($raw[$mk]['offset']) ? $raw[$mk]['offset'] : '');
        $row = array();
        if ($start !== null) {
            $row['start'] = $start;
        }
        if ($step !== null) {
            $row['step'] = $step;
        }
        if ($offset !== null) {
            $row['offset'] = $offset;
        }
        /* 起始值 0＝不使用該量度：一併寫入 step=0，避免僅存 start 時合併邏輯再補預設間距 */
        if ($start !== null && abs((float) $start) < 1e-9 && $step === null) {
            $row['step'] = 0.0;
        }
        if (!empty($row)) {
            $out[$mk] = $row;
        }
    }
    if (empty($out)) {
        return '';
    }

    return json_encode($out, JSON_UNESCAPED_UNICODE);
}

/**
 * 合併後之 measure_def 陣列轉穩定 JSON 字串（供比對是否相同）。
 *
 * @param array $merged nested_size_measure_def_merge_defaults 結果
 * @return string
 */
function nested_size_measure_def_merged_canonical_json(array $merged)
{
    ksort($merged);
    foreach ($merged as $k => $v) {
        if (is_array($v)) {
            ksort($merged[$k]);
        }
    }

    return json_encode($merged, JSON_UNESCAPED_UNICODE);
}

/**
 * 後台編輯頁：依已勾選量度鍵列出列資料（含顯示用起始／間距字串）。
 *
 * @param array $cfg nested_size_goods_type_config 列
 * @return array
 */
function nested_size_measure_def_rows_for_edit($cfg)
{
    $labels = nested_size_measurement_key_options();
    $mks = nested_size_measure_keys_array($cfg);
    $parsed = nested_size_measure_def_parse(isset($cfg['measure_def_json']) ? $cfg['measure_def_json'] : '');
    $measure_def = nested_size_measure_def_merge_defaults($parsed, $mks);
    $rows = array();
    foreach ($mks as $id) {
        $st = isset($measure_def[$id]['start']) ? $measure_def[$id]['start'] : null;
        $sp = isset($measure_def[$id]['step']) ? $measure_def[$id]['step'] : null;
        $of = isset($measure_def[$id]['offset']) ? $measure_def[$id]['offset'] : null;
        $rows[] = array(
            'id' => $id,
            'label' => isset($labels[$id]) ? $labels[$id] : $id,
            'start' => ($st !== null && $st !== '') ? (string) $st : '',
            'step' => ($sp !== null && $sp !== '') ? (string) $sp : '',
            'offset' => ($of !== null && $of !== '') ? (string) $of : '',
        );
    }

    return $rows;
}

/**
 * 各量度鍵「生成初稿」之建議起始／間距／偏移（後台勾選量度鍵時由 JS 帶入，可再改）。
 * 體重為 kg，其餘為 cm；offset 為整段區間平移量（同單位）。
 *
 * @return array id => array('start'=>float,'step'=>float,'offset'=>float)
 */
function nested_size_measure_def_defaults()
{
    $defs = array(
        'beichang' => array('start' => 38, 'step' => 2),
        'height' => array('start' => 150, 'step' => 5),
        'weight' => array('start' => 50, 'step' => 5),
        'jiankuan' => array('start' => 38, 'step' => 2),
        'xiongwei' => array('start' => 75, 'step' => 5),
        'under_bust' => array('start' => 70, 'step' => 5),
        'yaowei' => array('start' => 60, 'step' => 2),
        'tunwei' => array('start' => 85, 'step' => 5),
        'lingshen' => array('start' => 8, 'step' => 1),
        'shoubigenwei' => array('start' => 32, 'step' => 2),
        'yaochang' => array('start' => 20, 'step' => 2),
        'cunchang' => array('start' => 30, 'step' => 2),
        'xiuchang' => array('start' => 55, 'step' => 2),
        'gushang' => array('start' => 24, 'step' => 2),
        'xichang' => array('start' => 40, 'step' => 2),
        'kuchang' => array('start' => 90, 'step' => 5),
    );
    foreach ($defs as $k => $v) {
        if (!isset($defs[$k]['offset'])) {
            $defs[$k]['offset'] = 0;
        }
    }

    return $defs;
}

/**
 * 已儲存之 measure_def_json 轉成 id => 字串值（供編輯頁 JS 初始狀態）。
 * 與初稿生成一致：先 parse 再 merge 內建預設，避免 JSON 未填時畫面與實際生成邏輯不一致。
 *
 * @param array $cfg
 * @return array
 */
function nested_size_measure_def_initial_values_map($cfg)
{
    $mks = nested_size_measure_keys_array($cfg);
    $parsed = nested_size_measure_def_parse(isset($cfg['measure_def_json']) ? $cfg['measure_def_json'] : '');
    $merged = nested_size_measure_def_merge_defaults($parsed, $mks);
    $out = array();
    foreach ($mks as $id) {
        $st = isset($merged[$id]['start']) ? $merged[$id]['start'] : null;
        $sp = isset($merged[$id]['step']) ? $merged[$id]['step'] : null;
        $of = isset($merged[$id]['offset']) ? $merged[$id]['offset'] : null;
        $out[$id] = array(
            'start' => ($st !== null && $st !== '') ? (string) $st : '',
            'step' => ($sp !== null && $sp !== '') ? (string) $sp : '',
            'offset' => ($of !== null && $of !== '') ? (string) $of : '',
        );
    }

    return $out;
}

/**
 * 解析 attr_axes CSV 為非重複 attr_id 陣列（順序保留）。
 *
 * @param array $row
 * @return array int[]
 */
function nested_size_attr_axes_array($row)
{
    $csv = '';
    if (!empty($row['attr_axes'])) {
        $csv = trim((string) $row['attr_axes']);
    }
    if ($csv === '') {
        $csv = nested_size_attr_axes_csv_from_legacy($row);
    }
    if ($csv === '') {
        return array();
    }
    $parts = preg_split('/\s*,\s*/', $csv, -1, PREG_SPLIT_NO_EMPTY);
    $out = array();
    $seen = array();
    foreach ($parts as $p) {
        $id = (int) $p;
        if ($id <= 0 || isset($seen[$id])) {
            continue;
        }
        $seen[$id] = 1;
        $out[] = $id;
    }

    return $out;
}

/**
 * @param array $row
 * @return array string[]
 */
function nested_size_measure_keys_array($row)
{
    $csv = isset($row['measure_keys']) ? trim((string) $row['measure_keys']) : '';
    if ($csv === '') {
        return array();
    }
    $whitelist = array_keys(nested_size_measurement_key_options());
    $legacy = nested_size_measure_key_legacy_map();
    $parts = preg_split('/\s*,\s*/', $csv, -1, PREG_SPLIT_NO_EMPTY);
    $out = array();
    $seen = array();
    foreach ($parts as $p) {
        $p = trim((string) $p);
        if ($p === '') {
            continue;
        }
        if (isset($legacy[$p])) {
            $p = $legacy[$p];
        }
        if (!in_array($p, $whitelist, true) || isset($seen[$p])) {
            continue;
        }
        $seen[$p] = 1;
        $out[] = $p;
    }

    return $out;
}

/**
 * @return array
 */
function nested_size_goods_type_config_defaults($goods_type_id)
{
    return array(
        'goods_type_id' => (int) $goods_type_id,
        'enabled' => 0,
        'attr_band' => 0,
        'attr_cup' => 0,
        'attr_style' => 0,
        'attr_axes' => '',
        'measure_keys' => '',
        'measure_def_json' => '',
        'updated_at' => 0,
    );
}

/**
 * 某類型下可用之商品屬性定義（供後台下拉）。
 *
 * @return array
 */
function nested_size_attributes_for_type($goods_type_id)
{
    $goods_type_id = (int) $goods_type_id;
    if ($goods_type_id <= 0) {
        return array();
    }

    $sql = 'SELECT attr_id, attr_name, attr_input_type FROM ' . $GLOBALS['ecs']->table('attribute') .
        " WHERE cat_id = '" . $goods_type_id . "' ORDER BY sort_order, attr_id";
    return $GLOBALS['db']->getAll($sql);
}

/**
 * 驗證 attr_id 是否屬於該商品類型；0 表示未使用，恒有效。
 *
 * @param int $goods_type_id
 * @param int $attr_id
 * @return bool
 */
function nested_size_attr_belongs_to_type($goods_type_id, $attr_id)
{
    $attr_id = (int) $attr_id;
    if ($attr_id <= 0) {
        return true;
    }

    $goods_type_id = (int) $goods_type_id;
    $n = (int) $GLOBALS['db']->getOne(
        'SELECT COUNT(*) FROM ' . $GLOBALS['ecs']->table('attribute') .
        " WHERE cat_id = '" . $goods_type_id . "' AND attr_id = '" . $attr_id . "' LIMIT 1"
    );

    return $n > 0;
}

/**
 * 儲存類型設定；回傳 true 或錯誤字串。
 *
 * @param array $data
 * @return bool|string
 */
function nested_size_goods_type_config_save($data)
{
    $goods_type_id = isset($data['goods_type_id']) ? (int) $data['goods_type_id'] : 0;
    if ($goods_type_id <= 0) {
        return 'invalid goods_type_id';
    }

    nested_size_goods_type_config_ensure_measure_def_json_column();

    if (!nested_size_goods_type_config_has_measure_def_json_column()) {
        $msg = isset($GLOBALS['_LANG']['nested_size_need_measure_def_json_column'])
            ? $GLOBALS['_LANG']['nested_size_need_measure_def_json_column']
            : 'Database table goods_type_nested_size is missing column measure_def_json. Run docs/sql/upgrade_goods_type_nested_size_v3_add_column_only.sql';

        return $msg;
    }

    $gt = $GLOBALS['db']->getRow(
        'SELECT cat_id FROM ' . $GLOBALS['ecs']->table('goods_type') .
        " WHERE cat_id = '" . $goods_type_id . "' LIMIT 1"
    );
    if (empty($gt)) {
        return 'goods_type not found';
    }

    $enabled = !empty($data['enabled']) ? 1 : 0;

    /* 軸1～5（可變數量）：POST attr_axis_1 … attr_axis_5 */
    $axis_ids = array();
    for ($i = 1; $i <= 5; $i++) {
        $k = 'attr_axis_' . $i;
        $aid = isset($data[$k]) ? (int) $data[$k] : 0;
        if ($aid > 0) {
            if (!nested_size_attr_belongs_to_type($goods_type_id, $aid)) {
                return 'invalid attribute axis ' . $i;
            }
            $axis_ids[] = $aid;
        }
    }
    $axis_ids = array_values(array_unique($axis_ids));
    $attr_axes = implode(',', $axis_ids);
    /* 向後兼容：舊三欄 = 前三個軸 */
    $attr_band = isset($axis_ids[0]) ? (int) $axis_ids[0] : 0;
    $attr_cup = isset($axis_ids[1]) ? (int) $axis_ids[1] : 0;
    $attr_style = isset($axis_ids[2]) ? (int) $axis_ids[2] : 0;

    $mk_whitelist = array_keys(nested_size_measurement_key_options());
    $measure_keys_arr = array();
    if (!empty($data['measure_keys']) && is_array($data['measure_keys'])) {
        foreach ($data['measure_keys'] as $mk) {
            $mk = trim((string) $mk);
            if ($mk !== '' && in_array($mk, $mk_whitelist, true)) {
                $measure_keys_arr[] = $mk;
            }
        }
    }
    $measure_keys_arr = array_values(array_unique($measure_keys_arr));
    $measure_keys = implode(',', $measure_keys_arr);

    $measure_def_json = nested_size_measure_def_json_from_post($data, $measure_keys_arr);

    $row = array(
        'goods_type_id' => $goods_type_id,
        'enabled' => $enabled,
        'attr_band' => $attr_band,
        'attr_cup' => $attr_cup,
        'attr_style' => $attr_style,
        'attr_axes' => $attr_axes,
        'measure_keys' => $measure_keys,
        'measure_def_json' => $measure_def_json,
        'updated_at' => gmtime(),
    );

    $exists = $GLOBALS['db']->getOne(
        'SELECT goods_type_id FROM ' . $GLOBALS['ecs']->table('goods_type_nested_size') .
        " WHERE goods_type_id = '" . $goods_type_id . "' LIMIT 1"
    );

    if ($exists) {
        $GLOBALS['db']->autoExecute(
            $GLOBALS['ecs']->table('goods_type_nested_size'),
            $row,
            'UPDATE',
            "goods_type_id = '" . $goods_type_id . "'"
        );
    } else {
        $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('goods_type_nested_size'), $row, 'INSERT');
    }

    return true;
}

/**
 * @param string $s
 * @return float|null
 */
function nested_size_ref_parse_decimal($s)
{
    $s = trim((string) $s);
    if ($s === '') {
        return null;
    }

    if (!is_numeric($s)) {
        return null;
    }

    return round((float) $s, 2);
}
