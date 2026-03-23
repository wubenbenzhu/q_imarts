<?php

/**
 * 單品巢狀尺碼：依商品規格生成初稿列
 * 需 lib_nested_size_ref.php（類型設定）
 */
if (!defined('IN_ECS')) {
    die('Hacking attempt');
}

require_once ROOT_PATH . 'includes/lib_nested_size_ref.php';

/**
 * 單品巢狀尺碼明細表是否存在（須已執行 docs/sql/upgrade_nested_size_ref.sql 或 upgrade_nested_size_row_only.sql）
 *
 * @return bool
 */
function nested_size_goods_row_table_exists()
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    $name = $GLOBALS['ecs']->prefix . 'goods_nested_size_row';
    $row = @$GLOBALS['db']->getOne("SHOW TABLES LIKE '" . mysql_like_quote($name) . "'");
    $cache = !empty($row);

    return $cache;
}

/**
 * 後台商品編輯：巢狀尺碼區塊資料
 *
 * @param int $goods_id
 * @return array|false
 */
function nested_size_goods_edit_summary($goods_id)
{
    $goods_id = (int) $goods_id;
    if ($goods_id <= 0) {
        return false;
    }
    $g = $GLOBALS['db']->getRow(
        'SELECT goods_id, goods_type FROM ' . $GLOBALS['ecs']->table('goods') .
        " WHERE goods_id = '" . $goods_id . "' LIMIT 1"
    );
    if (empty($g) || (int) $g['goods_type'] <= 0) {
        return false;
    }
    $cfg = nested_size_goods_type_config((int) $g['goods_type']);
    $n = 0;
    if (nested_size_goods_row_table_exists()) {
        $n = (int) $GLOBALS['db']->getOne(
            'SELECT COUNT(*) FROM ' . $GLOBALS['ecs']->table('goods_nested_size_row') .
            " WHERE goods_id = '" . $goods_id . "'"
        );
    }

    return array(
        'goods_id' => $goods_id,
        'goods_type' => (int) $g['goods_type'],
        'type_enabled' => !empty($cfg['enabled']),
        'row_count' => $n,
        'table_missing' => !nested_size_goods_row_table_exists(),
    );
}

/**
 * 笛卡兒積：每個元素為一軸可選之 goods_attr 列。
 *
 * @param array $axis_lists array of list of array('goods_attr_id'=>,'attr_value'=>)
 * @return array
 */
function nested_size_cartesian_axis_combos($axis_lists)
{
    if (empty($axis_lists)) {
        return array(array());
    }
    $first = array_shift($axis_lists);
    if (empty($first)) {
        return array();
    }
    $sub = nested_size_cartesian_axis_combos($axis_lists);
    if (empty($sub)) {
        $sub = array(array());
    }
    $out = array();
    foreach ($first as $item) {
        foreach ($sub as $s) {
            $out[] = array_merge(array($item), $s);
        }
    }

    return $out;
}

/**
 * 依「間距」可辨識之最小刻度，決定相鄰兩級區間之間隙（上一級迄與下一級起之差）。
 * 整數間距 → 1；小數一位（如 2.5）→ 0.1；小數兩位 → 0.01；以此類推。
 *
 * @param float $step
 * @return float
 */
function nested_size_measure_tier_gap($step)
{
    $st = abs((float) $step);
    if ($st < 1e-12) {
        return 1.0;
    }
    for ($d = 0; $d <= 8; $d++) {
        $k = pow(10, $d);
        $r = (int) round($st * $k);
        $tol = 1e-5 * max(1.0, $st);
        if (abs($st - $r / $k) < $tol) {
            return pow(10, -$d);
        }
    }

    return 0.01;
}

/**
 * 依類型設定的「起始、間距」與軸上第幾級（0 起算），算出該級之起迄／min–max。
 * 規則：第 0 級 起=起始、迄=起+間距；第 n 級 起=起始+n×(間距+階級間隙)、迄=起+間距（階級間隙見 nested_size_measure_tier_gap）。
 *
 * @param float|null $start
 * @param float|null $step
 * @param int $tier
 * @return array array(float|null $lo, float|null $hi)
 */
function nested_size_measure_tiered_range($start, $step, $tier)
{
    $tier = max(0, (int) $tier);
    if ($start === null || $step === null) {
        return array(null, null);
    }
    $a = (float) $start;
    $st = (float) $step;
    /* 起始或間距為 0 視為「不使用此量度」 */
    if (abs($a) < 1e-9 || abs($st) < 1e-9) {
        return array(null, null);
    }
    $gap = nested_size_measure_tier_gap($st);
    $lo = $a + $tier * ($st + $gap);
    $hi = $lo + $st;

    return array($lo, $hi);
}

/**
 * 在已排序之軸規格列表中，goods_attr_id 所屬之序位（0 起），找不到則 0。
 *
 * @param array $axis_list nested_size_goods_axis_lists_ordered 之單軸元素
 * @param int $goods_attr_id
 * @return int
 */
function nested_size_axis_value_tier_index(array $axis_list, $goods_attr_id)
{
    $id = (int) $goods_attr_id;
    foreach ($axis_list as $i => $row) {
        if (!isset($row['goods_attr_id'])) {
            continue;
        }
        if ((int) $row['goods_attr_id'] === $id) {
            return (int) $i;
        }
    }

    return 0;
}

/**
 * 與初稿生成相同順序：本商品各已使用軸在 goods_attr 之規格列（ORDER BY goods_attr_id）。
 *
 * @param int $goods_id
 * @param int $goods_type_id
 * @return array 每元素為 array( array('goods_attr_id'=>,'attr_value'=>), ... )
 */
function nested_size_goods_axis_lists_ordered($goods_id, $goods_type_id)
{
    $goods_id = (int) $goods_id;
    $goods_type_id = (int) $goods_type_id;
    $axis_lists = array();
    if ($goods_id <= 0 || $goods_type_id <= 0) {
        return $axis_lists;
    }
    $axes_used = nested_size_goods_axes_used_attr_ids($goods_id, $goods_type_id);
    foreach ($axes_used as $attr_id) {
        $attr_id = (int) $attr_id;
        $rows = $GLOBALS['db']->getAll(
            'SELECT goods_attr_id, attr_value FROM ' . $GLOBALS['ecs']->table('goods_attr') .
            " WHERE goods_id = '" . $goods_id . "' AND attr_id = '" . $attr_id . "'" .
            ' ORDER BY goods_attr_id ASC'
        );
        if (empty($rows)) {
            continue;
        }
        $list = array();
        foreach ($rows as $r) {
            $list[] = array(
                'goods_attr_id' => (int) $r['goods_attr_id'],
                'attr_value' => isset($r['attr_value']) ? (string) $r['attr_value'] : '',
            );
        }
        $axis_lists[] = $list;
    }

    return $axis_lists;
}

/**
 * 由類型 measure_def 與量度鍵，產生一列之 x/s 與 measure_json。
 * 依軸「級別」階梯遞增：下胸圍（x）預設用 $tier_ub，上胸圍（s）用 $tier_xw，其餘量度鍵用 $tier_extra（未傳則同 $tier_ub）。
 *
 * @param array $measure_def nested_size_measure_def_parse 結果
 * @param array $measure_keys string[]
 * @param int $tier_ub 第一軸（通常為尺碼／下圍所屬軸）序位
 * @param int|null $tier_xw 第二軸序位；null 則與 $tier_ub 相同（僅一軸時）
 * @param array|null $tier_extra 量度鍵 => int 序位；null 表示非 under_bust／xiongwei 之鍵皆用 $tier_ub
 * @return array x_start,x_end,s_start,s_end,measure_json
 */
function nested_size_row_measures_from_def($measure_def, array $measure_keys, $tier_ub = 0, $tier_xw = null, array $tier_extra = null)
{
    if ($tier_xw === null) {
        $tier_xw = $tier_ub;
    }

    $x_start = null;
    $x_end = null;
    $s_start = null;
    $s_end = null;
    $mj = array();

    foreach ($measure_keys as $mk) {
        if (!isset($measure_def[$mk]) || !is_array($measure_def[$mk])) {
            continue;
        }
        $start = isset($measure_def[$mk]['start']) ? $measure_def[$mk]['start'] : null;
        $step = isset($measure_def[$mk]['step']) ? $measure_def[$mk]['step'] : null;
        if ($start === null || $step === null) {
            continue;
        }
        $a = (float) $start;
        $st = (float) $step;
        /* 起始或間距為 0 視為「不使用此量度」，不寫入 x/s/measure_json */
        if (abs($a) < 1e-9 || abs($st) < 1e-9) {
            continue;
        }

        $off = 0.0;
        if (isset($measure_def[$mk]['offset']) && $measure_def[$mk]['offset'] !== null && $measure_def[$mk]['offset'] !== '') {
            $off = (float) $measure_def[$mk]['offset'];
        }

        if ($mk === 'under_bust') {
            list($x_start, $x_end) = nested_size_measure_tiered_range($start, $step, $tier_ub);
            if ($x_start !== null && $x_end !== null) {
                $x_start += $off;
                $x_end += $off;
            }
        } elseif ($mk === 'xiongwei') {
            /*
             * 上胸圍「偏移」：依第一軸（下圍／band）級數累加至起始，再依第二軸（罩杯等）算區間。
             * 例如 32A→34B 換組時加 1×offset；36B 相對 32 起算為 2×offset，再代入 tier_xw 階梯。
             */
            $tu = max(0, (int) $tier_ub);
            $adj_start = (float) $start + $tu * $off;
            list($s_start, $s_end) = nested_size_measure_tiered_range($adj_start, $step, $tier_xw);
        } else {
            $ti = $tier_ub;
            if ($tier_extra !== null && isset($tier_extra[$mk])) {
                $ti = (int) $tier_extra[$mk];
            }
            list($mn, $mx) = nested_size_measure_tiered_range($start, $step, $ti);
            if ($mn !== null && $mx !== null) {
                $mn += $off;
                $mx += $off;
                $mj[$mk] = array('min' => $mn, 'max' => $mx);
            }
        }
    }

    $measure_json = empty($mj) ? '' : json_encode($mj, JSON_UNESCAPED_UNICODE);

    return array(
        'x_start' => $x_start,
        'x_end' => $x_end,
        's_start' => $s_start,
        's_end' => $s_end,
        'measure_json' => $measure_json,
    );
}

/**
 * 量度鍵在 measure_def 中是否「有效」：起始與間距皆非 null 且皆不為 0（0 表示不使用，不顯示於檢視表）。
 *
 * @param array $measure_def nested_size_measure_def_merge_defaults 之後
 * @param string $mk
 * @return bool
 */
function nested_size_measure_key_active_in_def(array $measure_def, $mk)
{
    if (!isset($measure_def[$mk]) || !is_array($measure_def[$mk])) {
        return false;
    }
    $start = isset($measure_def[$mk]['start']) ? $measure_def[$mk]['start'] : null;
    $step = isset($measure_def[$mk]['step']) ? $measure_def[$mk]['step'] : null;
    if ($start === null || $step === null) {
        return false;
    }
    if (abs((float) $start) < 1e-9 || abs((float) $step) < 1e-9) {
        return false;
    }

    return true;
}

/**
 * 與初稿生成相同：類型設定之前三軸中，本商品在 goods_attr 已有值之 attr_id 列表（順序＝ga_band→ga_cup→ga_style）。
 *
 * @param int $goods_id
 * @param int $goods_type_id
 * @return int[]
 */
function nested_size_goods_axes_used_attr_ids($goods_id, $goods_type_id)
{
    $goods_id = (int) $goods_id;
    $goods_type_id = (int) $goods_type_id;
    if ($goods_id <= 0 || $goods_type_id <= 0) {
        return array();
    }
    $cfg = nested_size_goods_type_config($goods_type_id);
    $axes = nested_size_attr_axes_array($cfg);
    $axes = array_slice($axes, 0, 3);
    $out = array();
    foreach ($axes as $attr_id) {
        $attr_id = (int) $attr_id;
        if ($attr_id <= 0) {
            continue;
        }
        $cnt = (int) $GLOBALS['db']->getOne(
            'SELECT COUNT(*) FROM ' . $GLOBALS['ecs']->table('goods_attr') .
            " WHERE goods_id = '" . $goods_id . "' AND attr_id = '" . $attr_id . "'"
        );
        if ($cnt > 0) {
            $out[] = $attr_id;
        }
    }

    return $out;
}

/**
 * 檢視表用：依 axes_used 取各軸屬性顯示名（ecs_attribute.attr_name）。
 *
 * @param int $goods_id
 * @param int $goods_type_id
 * @return string[]
 */
function nested_size_goods_axis_display_headers($goods_id, $goods_type_id)
{
    $ids = nested_size_goods_axes_used_attr_ids($goods_id, $goods_type_id);
    $goods_type_id = (int) $goods_type_id;
    $out = array();
    foreach ($ids as $attr_id) {
        $attr_id = (int) $attr_id;
        $row = $GLOBALS['db']->getRow(
            'SELECT attr_name FROM ' . $GLOBALS['ecs']->table('attribute') .
            " WHERE attr_id = '" . $attr_id . "' AND cat_id = '" . $goods_type_id . "' LIMIT 1"
        );
        $out[] = (!empty($row['attr_name']) && trim((string) $row['attr_name']) !== '')
            ? trim((string) $row['attr_name'])
            : ('attr_id=' . $attr_id);
    }

    return $out;
}

/**
 * 單品檢視頁：與初稿生成相同邏輯，讀類型 measure_def 並合併預設後，供顯示／編輯量度起始與間距。
 *
 * @param int $goods_id
 * @return array 每列含 id, label, start, step, offset（字串，供 input value）
 */
function nested_size_goods_measure_rows_for_view($goods_id)
{
    $goods_id = (int) $goods_id;
    if ($goods_id <= 0) {
        return array();
    }
    $g = $GLOBALS['db']->getRow(
        'SELECT goods_type FROM ' . $GLOBALS['ecs']->table('goods') .
        " WHERE goods_id = '" . $goods_id . "' LIMIT 1"
    );
    if (empty($g) || (int) $g['goods_type'] <= 0) {
        return array();
    }
    $goods_type_id = (int) $g['goods_type'];
    $cfg = nested_size_goods_type_config($goods_type_id);
    $measure_keys = nested_size_measure_keys_array($cfg);
    if (empty($measure_keys)) {
        return array();
    }
    $labels = nested_size_measurement_key_options();
    $measure_def = nested_size_goods_effective_measure_def_merged($goods_id);
    if (empty($measure_def)) {
        return array();
    }
    $rows = array();
    foreach ($measure_keys as $mk) {
        $st = isset($measure_def[$mk]['start']) ? $measure_def[$mk]['start'] : null;
        $sp = isset($measure_def[$mk]['step']) ? $measure_def[$mk]['step'] : null;
        $of = isset($measure_def[$mk]['offset']) ? $measure_def[$mk]['offset'] : null;
        $rows[] = array(
            'id' => $mk,
            'label' => isset($labels[$mk]) ? $labels[$mk] : $mk,
            'start' => ($st !== null && $st !== '') ? (string) $st : '',
            'step' => ($sp !== null && $sp !== '') ? (string) $sp : '',
            'offset' => ($of !== null && $of !== '') ? (string) $of : '',
        );
    }

    return $rows;
}

/**
 * 單品列 extras 之 measure_json：依該列軸 tier 計算之 min/max，再與資料庫覆寫合併（缺鍵補齊，與初稿邏輯一致）。
 *
 * @param array $measure_def nested_size_measure_def_merge_defaults 之後
 * @param array $measure_keys string[]
 * @param int $tier_ub
 * @param int $tier_xw
 * @param string $measure_json_from_db
 * @return array 僅含 under_bust／xiongwei 以外寫入 measure_json 之鍵
 */
function nested_size_goods_row_mj_merged_for_display(array $measure_def, array $measure_keys, $tier_ub, $tier_xw, $measure_json_from_db)
{
    $measures = nested_size_row_measures_from_def($measure_def, $measure_keys, (int) $tier_ub, (int) $tier_xw);
    $base = array();
    if (!empty($measures['measure_json'])) {
        $decoded = json_decode($measures['measure_json'], true);
        if (is_array($decoded)) {
            $base = $decoded;
        }
    }
    $from_db = array();
    if ($measure_json_from_db !== null && $measure_json_from_db !== '') {
        $d = json_decode($measure_json_from_db, true);
        if (is_array($d)) {
            $from_db = $d;
        }
    }
    if (empty($from_db)) {
        return $base;
    }

    return array_merge($base, $from_db);
}

/**
 * 單一數值顯示：整數不帶小數；有小數則去掉尾隨 0。
 *
 * @param mixed $v
 * @return string 空表示不顯示
 */
function nested_size_format_num_display($v)
{
    if ($v === null) {
        return '';
    }
    if (is_string($v) && trim($v) === '') {
        return '';
    }
    $f = (float) $v;
    if (abs($f) < 1e-9) {
        return '';
    }
    if (abs($f - round($f)) < 1e-6) {
        return (string) (int) round($f);
    }

    return rtrim(rtrim(sprintf('%.4f', $f), '0'), '.');
}

/**
 * 區間顯示：「min – max」（與其餘量度欄一致，使用 U+2013 連字號）。
 *
 * @param mixed $min
 * @param mixed $max
 * @return string 任一無效則空字串
 */
function nested_size_format_range_display($min, $max)
{
    $a = nested_size_format_num_display($min);
    $b = nested_size_format_num_display($max);
    if ($a === '' || $b === '') {
        return '';
    }

    return $a . ' – ' . $b;
}

/**
 * 表單 input 的 value：可讀數字字串；空則空字串。
 *
 * @param mixed $v
 * @return string
 */
function nested_size_row_value_for_input($v)
{
    if ($v === null || $v === '') {
        return '';
    }
    $f = (float) $v;
    if (abs($f) < 1e-9) {
        return '0';
    }

    return nested_size_format_num_display($v);
}

/**
 * 後台儲存單品巢狀尺碼明細列（逐列微調 x/s／measure_json）。
 * 不變更 goods.nested_size_confirmed（由 goods_nested_size.php 於儲存成功後另呼叫 nested_size_goods_mark_nested_size_confirmed）；重新生成／重寫初稿時 draft_generate 會重設為未確認。
 *
 * @param int $goods_id
 * @param array $rows_post $_POST['row']： id => array('x_start'=>,'x_end'=>,'s_start'=>,'s_end'=>,'mj'=>array(key=>array('min','max')))
 * @return bool|string
 */
function nested_size_goods_nested_rows_save($goods_id, array $rows_post)
{
    $goods_id = (int) $goods_id;
    if ($goods_id <= 0) {
        return 'invalid goods_id';
    }
    if (!nested_size_goods_row_table_exists()) {
        return 'table missing';
    }
    $g = $GLOBALS['db']->getRow(
        'SELECT goods_id FROM ' . $GLOBALS['ecs']->table('goods') .
        " WHERE goods_id = '" . $goods_id . "' LIMIT 1"
    );
    if (empty($g)) {
        return 'goods not found';
    }

    $tbl = $GLOBALS['ecs']->table('goods_nested_size_row');
    $has_mj = nested_size_goods_table_has_measure_json();
    $mk_whitelist = array_keys(nested_size_measurement_key_options());

    if (empty($rows_post)) {
        return 'no rows';
    }

    foreach ($rows_post as $rid => $fields) {
        $rid = (int) $rid;
        if ($rid <= 0) {
            return 'invalid row id';
        }
        if (!is_array($fields)) {
            return 'invalid row data';
        }
        $row = $GLOBALS['db']->getRow(
            'SELECT id FROM ' . $tbl . " WHERE id = '" . $rid . "' AND goods_id = '" . $goods_id . "' LIMIT 1"
        );
        if (empty($row)) {
            return 'row not found';
        }

        $data = array();
        foreach (array('x_start', 'x_end', 's_start', 's_end') as $col) {
            if (!array_key_exists($col, $fields)) {
                continue;
            }
            $raw = $fields[$col];
            $raw = is_string($raw) ? trim($raw) : $raw;
            if ($raw === '' || $raw === null) {
                $data[$col] = null;
            } else {
                $pv = nested_size_ref_parse_decimal((string) $raw);
                $data[$col] = $pv;
            }
        }

        if ($has_mj && isset($fields['mj']) && is_array($fields['mj'])) {
            $mj = array();
            foreach ($fields['mj'] as $k => $pair) {
                if (!is_string($k) || !in_array($k, $mk_whitelist, true)) {
                    continue;
                }
                if (!is_array($pair)) {
                    continue;
                }
                $rawMin = isset($pair['min']) ? trim((string) $pair['min']) : '';
                $rawMax = isset($pair['max']) ? trim((string) $pair['max']) : '';
                if ($rawMin === '' && $rawMax === '') {
                    continue;
                }
                $mn = $rawMin === '' ? null : nested_size_ref_parse_decimal($rawMin);
                $mx = $rawMax === '' ? null : nested_size_ref_parse_decimal($rawMax);
                if ($mn !== null && $mx !== null) {
                    $mj[$k] = array('min' => $mn, 'max' => $mx);
                }
            }
            $data['measure_json'] = empty($mj) ? '' : json_encode($mj, JSON_UNESCAPED_UNICODE);
        }

        if (!empty($data)) {
            $GLOBALS['db']->autoExecute($tbl, $data, 'UPDATE', "id = '" . $rid . "' AND goods_id = '" . $goods_id . "'");
        }
    }

    return true;
}

/**
 * 檢視頁：量度表頭語意化（下胸圍／上胸圍對應 x/s），其餘量度鍵各一欄顯示 min–max（與 measure_json 內容一致）。
 *
 * @param int $goods_id
 * @param array $rows DB 列
 * @return array rows, th_x_range, th_s_range, measure_extra_keys, show_raw_measure_json
 */
function nested_size_goods_view_enrich_rows($goods_id, array $rows)
{
    $goods_id = (int) $goods_id;

    if ($goods_id <= 0) {
        return array(
            'rows' => $rows,
            'th_x_range' => 'x',
            'th_s_range' => 's',
            'measure_extra_keys' => array(),
            'show_raw_measure_json' => true,
            'nested_show_measure_ub' => true,
            'nested_show_measure_xw' => true,
        );
    }

    $goods_type_id = (int) $GLOBALS['db']->getOne(
        'SELECT goods_type FROM ' . $GLOBALS['ecs']->table('goods') .
        " WHERE goods_id = '" . $goods_id . "' LIMIT 1"
    );
    if ($goods_type_id <= 0) {
        return array(
            'rows' => $rows,
            'th_x_range' => 'x',
            'th_s_range' => 's',
            'measure_extra_keys' => array(),
            'show_raw_measure_json' => true,
            'nested_show_measure_ub' => true,
            'nested_show_measure_xw' => true,
        );
    }

    $cfg = nested_size_goods_type_config($goods_type_id);
    $measure_keys = nested_size_measure_keys_array($cfg);
    $labels = nested_size_measurement_key_options();
    $measure_def = nested_size_goods_effective_measure_def_merged($goods_id);
    $computed = nested_size_row_measures_from_def($measure_def, $measure_keys);
    $computed_mj = array();
    if (!empty($computed['measure_json'])) {
        $decoded = json_decode($computed['measure_json'], true);
        if (is_array($decoded)) {
            $computed_mj = $decoded;
        }
    }

    $has_ub = in_array('under_bust', $measure_keys, true);
    $has_xw = in_array('xiongwei', $measure_keys, true);

    /* 單欄區間：表頭僅量度名稱（與體重等欄一致），不加（起）（迄） */
    $th_x_range = ($has_ub && isset($labels['under_bust'])) ? $labels['under_bust'] : 'x';
    $th_s_range = ($has_xw && isset($labels['xiongwei'])) ? $labels['xiongwei'] : 's';

    $extra_ids = array();
    foreach ($measure_keys as $mk) {
        if ($mk !== 'under_bust' && $mk !== 'xiongwei') {
            $extra_ids[] = $mk;
        }
    }
    $measure_extra_keys = array();
    foreach ($extra_ids as $ek) {
        $measure_extra_keys[] = array(
            'id' => $ek,
            'label' => isset($labels[$ek]) ? $labels[$ek] : $ek,
            'active' => nested_size_measure_key_active_in_def($measure_def, $ek),
        );
    }

    /*
     * 未勾選該量度鍵時仍顯示 x/s 欄（相容舊列）；已勾選但起始或間距為 0 時隱藏對應欄。
     */
    $nested_show_measure_ub = !in_array('under_bust', $measure_keys, true)
        ? true
        : nested_size_measure_key_active_in_def($measure_def, 'under_bust');
    $nested_show_measure_xw = !in_array('xiongwei', $measure_keys, true)
        ? true
        : nested_size_measure_key_active_in_def($measure_def, 'xiongwei');

    $has_mj_col = nested_size_goods_table_has_measure_json();

    foreach ($rows as &$r) {
        $mj = $computed_mj;
        if (!empty($r['measure_json'])) {
            $row_mj = json_decode($r['measure_json'], true);
            /* 列上 JSON 常只含使用者改過的鍵；整份取代會丟失未寫入之鍵（例如體重），故以列覆蓋計算值 */
            if (is_array($row_mj) && !empty($row_mj)) {
                $mj = array_merge($computed_mj, $row_mj);
            }
        }
        $r['measure_extra_cells'] = array();
        foreach ($extra_ids as $ek) {
            if (!nested_size_measure_key_active_in_def($measure_def, $ek)) {
                $r['measure_extra_cells'][$ek] = '';
            } elseif (isset($mj[$ek]['min'], $mj[$ek]['max'])) {
                $rng = nested_size_format_range_display($mj[$ek]['min'], $mj[$ek]['max']);
                $r['measure_extra_cells'][$ek] = $rng !== '' ? $rng : '—';
            } else {
                $r['measure_extra_cells'][$ek] = '—';
            }
        }
        $xr = nested_size_format_range_display(
            isset($r['x_start']) ? $r['x_start'] : null,
            isset($r['x_end']) ? $r['x_end'] : null
        );
        $sr = nested_size_format_range_display(
            isset($r['s_start']) ? $r['s_start'] : null,
            isset($r['s_end']) ? $r['s_end'] : null
        );
        $r['x_range_display'] = $xr;
        $r['s_range_display'] = $sr;
    }
    unset($r);

    /* 有獨立欄位顯示其餘量度時，不再顯示原始 measure_json 欄，避免重複 */
    $show_raw_measure_json = $has_mj_col && empty($extra_ids);

    return array(
        'rows' => $rows,
        'th_x_range' => $th_x_range,
        'th_s_range' => $th_s_range,
        'measure_extra_keys' => $measure_extra_keys,
        'show_raw_measure_json' => $show_raw_measure_json,
        'nested_show_measure_ub' => $nested_show_measure_ub,
        'nested_show_measure_xw' => $nested_show_measure_xw,
    );
}

/**
 * 生成／重寫單品巢狀尺碼初稿列。
 *
 * @param int $goods_id
 * @param array $opts 可選：measure_def_override — 與 nested_size_measure_def_parse 相同結構，僅套於本商品初稿，不修改類型表
 * @return bool|string true 或錯誤訊息
 */
function nested_size_goods_draft_generate($goods_id, $opts = array())
{
    $goods_id = (int) $goods_id;
    if ($goods_id <= 0) {
        return 'invalid goods_id';
    }
    if (!nested_size_goods_row_table_exists()) {
        return '資料庫尚未建立表 ' . $GLOBALS['ecs']->prefix . 'goods_nested_size_row，請執行 docs/sql/upgrade_nested_size_row_only.sql（或完整 upgrade_nested_size_ref.sql）';
    }

    $goods = $GLOBALS['db']->getRow(
        'SELECT goods_id, goods_type FROM ' . $GLOBALS['ecs']->table('goods') .
        " WHERE goods_id = '" . $goods_id . "' LIMIT 1"
    );
    if (empty($goods)) {
        return 'goods not found';
    }
    $goods_type_id = (int) $goods['goods_type'];
    if ($goods_type_id <= 0) {
        return '請先選擇商品類型';
    }

    $cfg = nested_size_goods_type_config($goods_type_id);
    if (empty($cfg['enabled'])) {
        return '該商品類型未啟用巢狀尺碼（請至「巢狀尺碼參考—類型設定」啟用）';
    }

    $axes = nested_size_attr_axes_array($cfg);
    /* 表 goods_nested_size_row 僅三格 ga_band / ga_cup / ga_style，只取前三軸 */
    $axes = array_slice($axes, 0, 3);
    if (empty($axes)) {
        return '類型未設定屬性軸（軸1～3）';
    }

    /*
     * 僅「本商品」在 goods_attr 已有規格值之軸才參與笛卡兒積（類型設定可含多軸，未使用之軸略過）。
     * 對應列欄位依序填入 ga_band、ga_cup、ga_style；不足之軸為 0／空字串。
     */
    $axes_used = nested_size_goods_axes_used_attr_ids($goods_id, $goods_type_id);
    if (empty($axes_used)) {
        return '類型設定中的屬性軸在本商品「屬性與規格」皆無已填規格，請至少為一條軸選好規格值';
    }

    $measure_keys = nested_size_measure_keys_array($cfg);
    if (!empty($opts['measure_def_override']) && is_array($opts['measure_def_override'])) {
        $measure_def = nested_size_measure_def_merge_defaults($opts['measure_def_override'], $measure_keys);
    } else {
        $measure_def = nested_size_goods_effective_measure_def_merged($goods_id);
    }

    $axis_lists = nested_size_goods_axis_lists_ordered($goods_id, $goods_type_id);
    if (empty($axis_lists)) {
        return '無可用屬性軸';
    }

    $combos = nested_size_cartesian_axis_combos($axis_lists);
    if (empty($combos)) {
        return '無法組合規格（笛卡兒積為空）';
    }

    $max_rows = 5000;
    if (count($combos) > $max_rows) {
        return '組合列數超過上限 ' . $max_rows . '，請減少規格選項';
    }

    $GLOBALS['db']->query(
        'DELETE FROM ' . $GLOBALS['ecs']->table('goods_nested_size_row') .
        " WHERE goods_id = '" . $goods_id . "'"
    );

    $has_mj = nested_size_goods_table_has_measure_json();

    $sort = 0;
    foreach ($combos as $combo) {
        $sort++;
        $ga_band = isset($combo[0]['goods_attr_id']) ? (int) $combo[0]['goods_attr_id'] : 0;
        $val_band = isset($combo[0]['attr_value']) ? (string) $combo[0]['attr_value'] : '';
        $ga_cup = isset($combo[1]['goods_attr_id']) ? (int) $combo[1]['goods_attr_id'] : 0;
        $val_cup = isset($combo[1]['attr_value']) ? (string) $combo[1]['attr_value'] : '';
        $ga_style = isset($combo[2]['goods_attr_id']) ? (int) $combo[2]['goods_attr_id'] : 0;
        $val_style = isset($combo[2]['attr_value']) ? (string) $combo[2]['attr_value'] : '';

        $tier_ub = nested_size_axis_value_tier_index($axis_lists[0], $ga_band);
        $tier_xw = count($axis_lists) >= 2
            ? nested_size_axis_value_tier_index($axis_lists[1], $ga_cup)
            : $tier_ub;

        $measures = nested_size_row_measures_from_def($measure_def, $measure_keys, $tier_ub, $tier_xw);

        $row = array(
            'goods_id' => $goods_id,
            'sort_order' => $sort,
            'ga_band' => $ga_band,
            'ga_cup' => $ga_cup,
            'ga_style' => $ga_style,
            'val_band' => $val_band,
            'val_cup' => $val_cup,
            'val_style' => $val_style,
            'x_start' => $measures['x_start'],
            'x_end' => $measures['x_end'],
            's_start' => $measures['s_start'],
            's_end' => $measures['s_end'],
        );
        if ($has_mj && $measures['measure_json'] !== '') {
            $row['measure_json'] = $measures['measure_json'];
        }
        $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('goods_nested_size_row'), $row, 'INSERT');
    }

    $GLOBALS['db']->query(
        'UPDATE ' . $GLOBALS['ecs']->table('goods') .
        " SET nested_size_confirmed = 0, nested_size_confirmed_at = 0, nested_size_confirmed_admin = ''" .
        " WHERE goods_id = '" . $goods_id . "' LIMIT 1"
    );

    return true;
}

/**
 * @return bool
 */
function nested_size_goods_table_has_measure_json()
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    if (!nested_size_goods_row_table_exists()) {
        $cache = false;

        return $cache;
    }
    $tbl = $GLOBALS['ecs']->table('goods_nested_size_row');
    $one = @$GLOBALS['db']->getRow('SHOW COLUMNS FROM ' . $tbl . " LIKE 'measure_json'");
    $cache = !empty($one);

    return $cache;
}

/**
 * ecs_goods 是否已有 nested_size_confirmed 等欄位（upgrade_nested_size_ref.sql）
 *
 * @return bool
 */
function ecs_goods_has_nested_size_confirmed_column()
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    $row = @$GLOBALS['db']->getRow(
        'SHOW COLUMNS FROM ' . $GLOBALS['ecs']->table('goods') . " LIKE 'nested_size_confirmed'"
    );
    $cache = !empty($row);

    return $cache;
}

/**
 * 將單品巢狀尺碼標記為已確認（後台「儲存明細修改」成功後呼叫）。
 *
 * @param int $goods_id
 * @return bool 已寫入或欄位／列數不足時為 false
 */
function nested_size_goods_mark_nested_size_confirmed($goods_id)
{
    $goods_id = (int) $goods_id;
    if ($goods_id <= 0 || !ecs_goods_has_nested_size_confirmed_column()) {
        return false;
    }
    if (!nested_size_goods_row_table_exists()) {
        return false;
    }
    $cnt = (int) $GLOBALS['db']->getOne(
        'SELECT COUNT(*) FROM ' . $GLOBALS['ecs']->table('goods_nested_size_row') .
        " WHERE goods_id = '" . $goods_id . "'"
    );
    if ($cnt <= 0) {
        return false;
    }
    $admin = isset($_SESSION['admin_name']) ? trim((string) $_SESSION['admin_name']) : '';
    $data = array(
        'nested_size_confirmed' => 1,
        'nested_size_confirmed_at' => gmtime(),
        'nested_size_confirmed_admin' => $admin,
    );
    $GLOBALS['db']->autoExecute(
        $GLOBALS['ecs']->table('goods'),
        $data,
        'UPDATE',
        "goods_id = '" . $goods_id . "' LIMIT 1"
    );

    return true;
}

/**
 * 清除 goods_nested_size_measure_def 表存在與否之快取（建表後須呼叫）
 */
function nested_size_goods_measure_def_override_table_reset_cache()
{
    unset($GLOBALS['_nested_size_gmd_override_table_cache']);
}

/**
 * 獨立表 goods_nested_size_measure_def 是否存在（upgrade_goods_nested_size_measure_def_goods.sql）
 *
 * @return bool
 */
function nested_size_goods_measure_def_override_table_exists()
{
    if (isset($GLOBALS['_nested_size_gmd_override_table_cache'])) {
        return $GLOBALS['_nested_size_gmd_override_table_cache'];
    }
    $name = $GLOBALS['ecs']->prefix . 'goods_nested_size_measure_def';
    $row = @$GLOBALS['db']->getOne("SHOW TABLES LIKE '" . mysql_like_quote($name) . "'");
    $GLOBALS['_nested_size_gmd_override_table_cache'] = !empty($row);

    return $GLOBALS['_nested_size_gmd_override_table_cache'];
}

/**
 * 若尚無獨立表且 goods 亦無舊版欄位，則自動 CREATE TABLE（需 DB 具 CREATE 權限；與類型表自動加欄邏輯一致）。
 *
 * @return bool 表已存在、有舊欄位、或已成功建立
 */
function nested_size_goods_measure_def_override_table_ensure()
{
    static $attempted = false;
    if ($attempted) {
        return nested_size_goods_measure_def_override_table_exists()
            || ecs_goods_has_nested_size_measure_def_json_column();
    }
    $attempted = true;

    nested_size_goods_measure_def_override_table_reset_cache();
    if (nested_size_goods_measure_def_override_table_exists()) {
        return true;
    }
    if (ecs_goods_has_nested_size_measure_def_json_column()) {
        return true;
    }

    $tbl = $GLOBALS['ecs']->table('goods_nested_size_measure_def');
    $sql = 'CREATE TABLE IF NOT EXISTS ' . $tbl . ' (
  `goods_id` int(10) unsigned NOT NULL,
  `measure_def_json` text COMMENT \'單品巢狀尺碼量度起始/間距 JSON 覆寫\',
  `updated_at` int(10) unsigned NOT NULL DEFAULT \'0\',
  PRIMARY KEY (`goods_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT=\'單品巢狀尺碼量度覆寫（與類型 measure_def_json 分開）\'';
    $GLOBALS['db']->query($sql, 'SILENT');
    nested_size_goods_measure_def_override_table_reset_cache();

    return nested_size_goods_measure_def_override_table_exists()
        || ecs_goods_has_nested_size_measure_def_json_column();
}

/**
 * 舊版：ecs_goods.nested_size_measure_def_json 欄位（遷移前）；與獨立表擇一即可。
 *
 * @return bool
 */
function ecs_goods_has_nested_size_measure_def_json_column()
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    $row = @$GLOBALS['db']->getRow(
        'SHOW COLUMNS FROM ' . $GLOBALS['ecs']->table('goods') . " LIKE 'nested_size_measure_def_json'"
    );
    $cache = !empty($row);

    return $cache;
}

/**
 * 單品量度覆寫是否可持久化（獨立表或舊欄位其一存在即可）。
 *
 * @return bool
 */
function nested_size_goods_measure_def_override_storage_available()
{
    return nested_size_goods_measure_def_override_table_exists()
        || ecs_goods_has_nested_size_measure_def_json_column();
}

/**
 * 單品有效 measure_def（合併預設後）：優先 goods_nested_size_measure_def.measure_def_json（或舊版 goods 欄位），否則類型 goods_type_nested_size.measure_def_json。
 *
 * @param int $goods_id
 * @return array 量度鍵 id => array('start'=>,'step'=>)
 */
function nested_size_goods_effective_measure_def_merged($goods_id)
{
    nested_size_goods_measure_def_override_table_ensure();

    $goods_id = (int) $goods_id;
    if ($goods_id <= 0) {
        return array();
    }
    $g = $GLOBALS['db']->getRow(
        'SELECT goods_type FROM ' . $GLOBALS['ecs']->table('goods') .
        " WHERE goods_id = '" . $goods_id . "' LIMIT 1"
    );
    if (empty($g) || (int) $g['goods_type'] <= 0) {
        return array();
    }
    $goods_type_id = (int) $g['goods_type'];
    $cfg = nested_size_goods_type_config($goods_type_id);
    $measure_keys = nested_size_measure_keys_array($cfg);
    if (empty($measure_keys)) {
        return array();
    }
    $src = '';
    if (nested_size_goods_measure_def_override_table_exists()) {
        $g2 = $GLOBALS['db']->getRow(
            'SELECT measure_def_json FROM ' . $GLOBALS['ecs']->table('goods_nested_size_measure_def') .
            " WHERE goods_id = '" . $goods_id . "' LIMIT 1"
        );
        if (!empty($g2) && isset($g2['measure_def_json']) && trim((string) $g2['measure_def_json']) !== '') {
            $src = (string) $g2['measure_def_json'];
        }
    }
    if ($src === '' && ecs_goods_has_nested_size_measure_def_json_column()) {
        $g2 = $GLOBALS['db']->getRow(
            'SELECT nested_size_measure_def_json FROM ' . $GLOBALS['ecs']->table('goods') .
            " WHERE goods_id = '" . $goods_id . "' LIMIT 1"
        );
        if (!empty($g2) && isset($g2['nested_size_measure_def_json']) && trim((string) $g2['nested_size_measure_def_json']) !== '') {
            $src = (string) $g2['nested_size_measure_def_json'];
        }
    }
    if ($src === '') {
        $src = isset($cfg['measure_def_json']) ? $cfg['measure_def_json'] : '';
    }
    $parsed = nested_size_measure_def_parse($src);

    return nested_size_measure_def_merge_defaults($parsed, $measure_keys);
}

/**
 * POST measure_def 與本單品「目前有效」量度（含 goods 覆寫）合併後是否不同；不同則須重寫初稿。
 *
 * @param int $goods_id
 * @param array $post
 * @return bool
 */
function nested_size_goods_measure_def_post_differs_from_effective($goods_id, array $post)
{
    $goods_id = (int) $goods_id;
    if ($goods_id <= 0 || empty($post['measure_def']) || !is_array($post['measure_def'])) {
        return false;
    }
    $g = $GLOBALS['db']->getRow(
        'SELECT goods_type FROM ' . $GLOBALS['ecs']->table('goods') .
        " WHERE goods_id = '" . $goods_id . "' LIMIT 1"
    );
    if (empty($g) || (int) $g['goods_type'] <= 0) {
        return false;
    }
    $cfg = nested_size_goods_type_config((int) $g['goods_type']);
    $measure_keys = nested_size_measure_keys_array($cfg);
    if (empty($measure_keys)) {
        return false;
    }
    $fake = array('measure_def' => $post['measure_def']);
    $json_post = nested_size_measure_def_json_from_post($fake, $measure_keys);
    $parsed_post = nested_size_measure_def_parse($json_post);
    $merged_post = nested_size_measure_def_merge_defaults($parsed_post, $measure_keys);
    $merged_eff = nested_size_goods_effective_measure_def_merged($goods_id);

    return nested_size_measure_def_merged_canonical_json($merged_post)
        !== nested_size_measure_def_merged_canonical_json($merged_eff);
}

/**
 * 將 POST 量度寫入 goods_nested_size_measure_def（或舊版 ecs_goods 欄位）；與類型相同則刪除覆寫列／NULL（沿用類型）。
 *
 * @param int $goods_id
 * @param array $post
 * @return bool
 */
function nested_size_goods_persist_measure_def_from_post($goods_id, array $post)
{
    nested_size_goods_measure_def_override_table_ensure();
    if (!nested_size_goods_measure_def_override_storage_available()) {
        return false;
    }
    $goods_id = (int) $goods_id;
    $g = $GLOBALS['db']->getRow(
        'SELECT goods_id, goods_type FROM ' . $GLOBALS['ecs']->table('goods') .
        " WHERE goods_id = '" . $goods_id . "' LIMIT 1"
    );
    if (empty($g) || (int) $g['goods_type'] <= 0) {
        return false;
    }
    $cfg = nested_size_goods_type_config((int) $g['goods_type']);
    $measure_keys = nested_size_measure_keys_array($cfg);
    if (empty($measure_keys) || empty($post['measure_def']) || !is_array($post['measure_def'])) {
        return false;
    }
    $fake = array('measure_def' => $post['measure_def']);
    $json_post = nested_size_measure_def_json_from_post($fake, $measure_keys);
    $parsed_post = nested_size_measure_def_parse($json_post);
    $merged_post = nested_size_measure_def_merge_defaults($parsed_post, $measure_keys);
    $parsed_type = nested_size_measure_def_parse(isset($cfg['measure_def_json']) ? $cfg['measure_def_json'] : '');
    $merged_type = nested_size_measure_def_merge_defaults($parsed_type, $measure_keys);
    $same_as_type = nested_size_measure_def_merged_canonical_json($merged_post)
        === nested_size_measure_def_merged_canonical_json($merged_type);

    if (nested_size_goods_measure_def_override_table_exists()) {
        $tbl = $GLOBALS['ecs']->table('goods_nested_size_measure_def');
        if ($same_as_type) {
            $GLOBALS['db']->query(
                'DELETE FROM ' . $tbl . " WHERE goods_id = '" . $goods_id . "' LIMIT 1"
            );
        } else {
            $row = array(
                'goods_id' => $goods_id,
                'measure_def_json' => $json_post,
                'updated_at' => gmtime(),
            );
            $exists = $GLOBALS['db']->getOne(
                'SELECT goods_id FROM ' . $tbl . " WHERE goods_id = '" . $goods_id . "' LIMIT 1"
            );
            if (!empty($exists)) {
                $GLOBALS['db']->autoExecute($tbl, $row, 'UPDATE', "goods_id = '" . $goods_id . "'");
            } else {
                $GLOBALS['db']->autoExecute($tbl, $row, 'INSERT');
            }
        }
    }

    if (ecs_goods_has_nested_size_measure_def_json_column()) {
        if ($same_as_type) {
            $GLOBALS['db']->query(
                'UPDATE ' . $GLOBALS['ecs']->table('goods') .
                " SET nested_size_measure_def_json = NULL WHERE goods_id = '" . $goods_id . "' LIMIT 1"
            );
        } else {
            $GLOBALS['db']->autoExecute(
                $GLOBALS['ecs']->table('goods'),
                array('nested_size_measure_def_json' => $json_post),
                'UPDATE',
                "goods_id = '" . $goods_id . "' LIMIT 1"
            );
        }
    }

    return true;
}

/**
 * 後台商品列表：批次讀取巢狀尺碼列數與確認狀態（避免每列 N+1 查詢）
 *
 * @param array $goods_ids
 * @return array int goods_id => array('row_count'=>int,'confirmed'=>int)
 */
function admin_goods_list_nested_size_batch(array $goods_ids)
{
    $out = array();
    foreach ($goods_ids as $id) {
        $id = (int) $id;
        if ($id > 0) {
            $out[$id] = array('row_count' => 0, 'confirmed' => 0);
        }
    }
    if (empty($out)) {
        return array();
    }
    if (!nested_size_goods_row_table_exists()) {
        return $out;
    }

    $in = implode(',', array_keys($out));
    $sql = 'SELECT goods_id, COUNT(*) AS c FROM ' . $GLOBALS['ecs']->table('goods_nested_size_row') .
        " WHERE goods_id IN ($in) GROUP BY goods_id";
    $rows = $GLOBALS['db']->getAll($sql);
    foreach ($rows as $r) {
        $gid = (int) $r['goods_id'];
        if (isset($out[$gid])) {
            $out[$gid]['row_count'] = (int) $r['c'];
        }
    }

    if (!ecs_goods_has_nested_size_confirmed_column()) {
        return $out;
    }
    $sql = 'SELECT goods_id, nested_size_confirmed FROM ' . $GLOBALS['ecs']->table('goods') .
        " WHERE goods_id IN ($in)";
    $gr = $GLOBALS['db']->getAll($sql);
    foreach ($gr as $r) {
        $gid = (int) $r['goods_id'];
        if (isset($out[$gid])) {
            $out[$gid]['confirmed'] = (int) $r['nested_size_confirmed'];
        }
    }

    return $out;
}
