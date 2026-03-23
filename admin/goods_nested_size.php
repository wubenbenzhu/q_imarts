<?php

/**
 * 單品巢狀尺碼列 — 檢視（明細）；「儲存明細修改」成功即標記已確認
 */
define('IN_ECS', true);

require dirname(__FILE__) . '/includes/init.php';

admin_priv('goods_manage');

require_once ROOT_PATH . 'includes/lib_nested_size_goods.php';

$_REQUEST['act'] = isset($_REQUEST['act']) ? trim($_REQUEST['act']) : 'view';

if ($_REQUEST['act'] === 'save_rows') {
    if (strtoupper($_SERVER['REQUEST_METHOD']) !== 'POST') {
        sys_msg('invalid request', 1);
    }
    $goods_id = isset($_POST['goods_id']) ? (int) $_POST['goods_id'] : 0;
    if ($goods_id <= 0) {
        sys_msg('invalid goods_id', 1);
    }
    require_once ROOT_PATH . 'includes/lib_nested_size_ref.php';
    $goods_row = $db->getRow(
        'SELECT goods_id, goods_type FROM ' . $ecs->table('goods') . " WHERE goods_id = '" . $goods_id . "' LIMIT 1"
    );
    if (empty($goods_row)) {
        sys_msg('goods not found', 1);
    }
    $goods_type_id_save = (int) $goods_row['goods_type'];
    $cfg_save = $goods_type_id_save > 0 ? nested_size_goods_type_config($goods_type_id_save) : array();
    /*
     * 頂部「量度起始／間距」與「儲存明細」為不同表單；若使用者只改量度後按儲存明細，須併入 measure_def。
     * 與「本單品目前有效量度」（類型＋goods_nested_size_measure_def 覆寫）不同時重寫初稿，並持久化量度覆寫。
     */
    if (!empty($cfg_save['enabled'])
        && nested_size_goods_row_table_exists()
        && isset($_POST['measure_def'])
        && is_array($_POST['measure_def'])
        && nested_size_goods_measure_def_post_differs_from_effective($goods_id, $_POST)
    ) {
        $measure_keys_save = nested_size_measure_keys_array($cfg_save);
        $fake_save = array('measure_def' => $_POST['measure_def']);
        $json_save = nested_size_measure_def_json_from_post($fake_save, $measure_keys_save);
        $parsed_save = nested_size_measure_def_parse($json_save);
        $gen_res = nested_size_goods_draft_generate($goods_id, array('measure_def_override' => $parsed_save));
        if ($gen_res !== true) {
            sys_msg(is_string($gen_res) ? $gen_res : 'generate failed', 1);
        }
        nested_size_goods_persist_measure_def_from_post($goods_id, $_POST);
        nested_size_goods_mark_nested_size_confirmed($goods_id);
        $gname = $db->getOne(
            'SELECT goods_name FROM ' . $ecs->table('goods') . " WHERE goods_id = '" . $goods_id . "' LIMIT 1"
        );
        admin_log($gname, 'edit', 'nested_size_save_rows_with_measure_regen');
        $_SESSION['nested_size_save_flash'] = 'measure_regen';
        ecs_header('Location: goods_nested_size.php?goods_id=' . $goods_id);
        exit;
    }

    $rows_post = isset($_POST['row']) && is_array($_POST['row']) ? $_POST['row'] : array();
    $res = nested_size_goods_nested_rows_save($goods_id, $rows_post);
    if ($res !== true) {
        sys_msg(is_string($res) ? $res : 'save failed', 1);
    }
    nested_size_goods_mark_nested_size_confirmed($goods_id);
    $gname = $db->getOne(
        'SELECT goods_name FROM ' . $ecs->table('goods') . " WHERE goods_id = '" . $goods_id . "' LIMIT 1"
    );
    admin_log($gname, 'edit', 'nested_size_rows_save');
    $_SESSION['nested_size_save_flash'] = 'rows';
    ecs_header('Location: goods_nested_size.php?goods_id=' . $goods_id);
    exit;
}

if ($_REQUEST['act'] === 'regenerate_with_measure') {
    if (strtoupper($_SERVER['REQUEST_METHOD']) !== 'POST') {
        sys_msg('invalid request', 1);
    }
    if (!nested_size_goods_row_table_exists()) {
        sys_msg(
            isset($_LANG['nested_size_table_missing_warn']) ? $_LANG['nested_size_table_missing_warn'] : 'Table missing',
            1,
            array(array('href' => 'goods.php?act=list', 'text' => isset($_LANG['01_goods_list']) ? $_LANG['01_goods_list'] : '商品列表'))
        );
    }
    $goods_id = isset($_POST['goods_id']) ? (int) $_POST['goods_id'] : 0;
    if ($goods_id <= 0) {
        sys_msg('invalid goods_id', 1);
    }
    $goods = $db->getRow(
        'SELECT goods_id, goods_type FROM ' . $ecs->table('goods') . " WHERE goods_id = '" . $goods_id . "' LIMIT 1"
    );
    if (empty($goods)) {
        sys_msg('goods not found', 1);
    }
    $goods_type_id = (int) $goods['goods_type'];
    if ($goods_type_id <= 0) {
        sys_msg(isset($_LANG['nested_size_goods_confirm_need_rows']) ? $_LANG['nested_size_goods_confirm_need_rows'] : 'No goods type', 1);
    }
    require_once ROOT_PATH . 'includes/lib_nested_size_ref.php';
    $cfg = nested_size_goods_type_config($goods_type_id);
    if (empty($cfg['enabled'])) {
        sys_msg(
            isset($_LANG['nested_size_gen_flash_err']) ? $_LANG['nested_size_gen_flash_err'] : 'Type off',
            1,
            array(array('href' => 'goods_nested_size.php?goods_id=' . $goods_id, 'text' => isset($_LANG['nested_size_goods_rows_title']) ? $_LANG['nested_size_goods_rows_title'] : 'View'))
        );
    }
    $measure_keys = nested_size_measure_keys_array($cfg);
    $fake = array(
        'measure_def' => (isset($_POST['measure_def']) && is_array($_POST['measure_def'])) ? $_POST['measure_def'] : array(),
    );
    $json = nested_size_measure_def_json_from_post($fake, $measure_keys);
    $parsed = nested_size_measure_def_parse($json);
    $gen_res = nested_size_goods_draft_generate($goods_id, array('measure_def_override' => $parsed));
    if ($gen_res === true) {
        nested_size_goods_persist_measure_def_from_post($goods_id, $_POST);
        $_SESSION['nested_gen_flash'] = array('ok' => true);
    } else {
        $_SESSION['nested_gen_flash'] = array(
            'ok' => false,
            'msg' => is_string($gen_res) ? $gen_res : 'generate failed',
        );
    }
    ecs_header('Location: goods_nested_size.php?goods_id=' . $goods_id);
    exit;
}

if (!nested_size_goods_row_table_exists()) {
    $smarty->assign('ur_here', $_LANG['nested_size_goods_rows_title']);
    $smarty->assign('full_page', 1);
    assign_query_info();
    $smarty->display('goods_nested_size_table_missing.htm');
    exit;
}

$goods_id = isset($_REQUEST['goods_id']) ? (int) $_REQUEST['goods_id'] : 0;
if ($goods_id <= 0) {
    sys_msg('invalid goods_id', 1);
}

$autogen = !empty($_REQUEST['autogen']) && (int) $_REQUEST['autogen'] === 1;
if ($autogen) {
    $exists = $db->getOne(
        'SELECT goods_id FROM ' . $ecs->table('goods') . " WHERE goods_id = '" . $goods_id . "' LIMIT 1"
    );
    if (empty($exists)) {
        sys_msg('goods not found', 1);
    }
    /*
     * 列表「尺」帶 autogen=1：僅在尚無 goods_nested_size_row 明細時才執行初稿生成。
     * 若每次進入都 draft_generate，會刪列重生並將 nested_size_confirmed 重設為 0，
     * 已確認商品會被錯誤改回未確認。
     */
    $nested_row_count = (int) $db->getOne(
        'SELECT COUNT(*) FROM ' . $ecs->table('goods_nested_size_row') .
        " WHERE goods_id = '" . $goods_id . "'"
    );
    if ($nested_row_count === 0) {
        $gen_res = nested_size_goods_draft_generate($goods_id);
        if ($gen_res === true) {
            $_SESSION['nested_gen_flash'] = array('ok' => true);
        } else {
            $_SESSION['nested_gen_flash'] = array(
                'ok' => false,
                'msg' => is_string($gen_res) ? $gen_res : 'generate failed',
            );
        }
    }
    ecs_header('Location: goods_nested_size.php?goods_id=' . $goods_id);
    exit;
}

$goods = $db->getRow(
    'SELECT * FROM ' . $ecs->table('goods') . " WHERE goods_id = '" . $goods_id . "' LIMIT 1"
);
if (empty($goods)) {
    sys_msg('goods not found', 1);
}
if (!isset($goods['nested_size_confirmed'])) {
    $goods['nested_size_confirmed'] = 0;
} else {
    $goods['nested_size_confirmed'] = (int) $goods['nested_size_confirmed'];
}

$sql = 'SELECT * FROM ' . $ecs->table('goods_nested_size_row') .
    " WHERE goods_id = '" . $goods_id . "' ORDER BY sort_order ASC, id ASC";
$rows = $db->getAll($sql);
$row_count = count($rows);

$enriched = nested_size_goods_view_enrich_rows($goods_id, $rows);
$rows = $enriched['rows'];
$gtid_view = (int) $goods['goods_type'];
$cfg_mj_view = nested_size_goods_type_config($gtid_view);
$measure_keys_mj_view = nested_size_measure_keys_array($cfg_mj_view);
$measure_def_mj_view = nested_size_goods_effective_measure_def_merged($goods_id);
$axis_lists_view = nested_size_goods_axis_lists_ordered($goods_id, $gtid_view);
foreach ($rows as &$r) {
    $r['nested_tier_ub'] = isset($axis_lists_view[0])
        ? nested_size_axis_value_tier_index($axis_lists_view[0], isset($r['ga_band']) ? (int) $r['ga_band'] : 0)
        : 0;
    $r['nested_tier_xw'] = isset($axis_lists_view[1])
        ? nested_size_axis_value_tier_index($axis_lists_view[1], isset($r['ga_cup']) ? (int) $r['ga_cup'] : 0)
        : $r['nested_tier_ub'];
}
unset($r);
foreach ($rows as &$r) {
    $r['in_x_start'] = nested_size_row_value_for_input(isset($r['x_start']) ? $r['x_start'] : null);
    $r['in_x_end'] = nested_size_row_value_for_input(isset($r['x_end']) ? $r['x_end'] : null);
    $r['in_s_start'] = nested_size_row_value_for_input(isset($r['s_start']) ? $r['s_start'] : null);
    $r['in_s_end'] = nested_size_row_value_for_input(isset($r['s_end']) ? $r['s_end'] : null);
    $r['mj_in'] = array();
    $r['mj_rows'] = array();
    $mjdec = nested_size_goods_row_mj_merged_for_display(
        $measure_def_mj_view,
        $measure_keys_mj_view,
        isset($r['nested_tier_ub']) ? (int) $r['nested_tier_ub'] : 0,
        isset($r['nested_tier_xw']) ? (int) $r['nested_tier_xw'] : 0,
        isset($r['measure_json']) ? $r['measure_json'] : ''
    );
    foreach ($enriched['measure_extra_keys'] as $_ek) {
        $eid = $_ek['id'];
        $r['mj_in'][$eid] = array(
            'min' => isset($mjdec[$eid]['min']) ? nested_size_row_value_for_input($mjdec[$eid]['min']) : '',
            'max' => isset($mjdec[$eid]['max']) ? nested_size_row_value_for_input($mjdec[$eid]['max']) : '',
        );
        $r['mj_rows'][] = array(
            'id' => $eid,
            'min' => $r['mj_in'][$eid]['min'],
            'max' => $r['mj_in'][$eid]['max'],
            'active' => !empty($_ek['active']),
        );
    }
}
unset($r);
$smarty->assign('nested_th_x_range', $enriched['th_x_range']);
$smarty->assign('nested_th_s_range', $enriched['th_s_range']);
$smarty->assign('nested_measure_extra_keys', $enriched['measure_extra_keys']);
$smarty->assign('show_raw_measure_json', $enriched['show_raw_measure_json']);
$nested_measure_extra_ids = array();
foreach ($enriched['measure_extra_keys'] as $_ek) {
    if (!empty($_ek['id'])) {
        $nested_measure_extra_ids[] = $_ek['id'];
    }
}
$smarty->assign('nested_measure_extra_ids_json', json_encode($nested_measure_extra_ids));
$smarty->assign('nested_show_measure_ub', $enriched['nested_show_measure_ub']);
$smarty->assign('nested_show_measure_xw', $enriched['nested_show_measure_xw']);

if (!empty($_SESSION['nested_gen_flash'])) {
    $smarty->assign('nested_gen_flash', $_SESSION['nested_gen_flash']);
    unset($_SESSION['nested_gen_flash']);
} else {
    $smarty->assign('nested_gen_flash', null);
}
if (!empty($_SESSION['nested_size_save_flash'])) {
    $smarty->assign('nested_size_save_flash', $_SESSION['nested_size_save_flash']);
    unset($_SESSION['nested_size_save_flash']);
} else {
    $smarty->assign('nested_size_save_flash', null);
}
$goods_type_id_for_axes = (int) $goods['goods_type'];
$nested_axis_headers = nested_size_goods_axis_display_headers($goods_id, $goods_type_id_for_axes);
if (empty($nested_axis_headers) && $row_count > 0) {
    $nested_axis_headers = array(
        isset($_LANG['nested_size_view_col_axis1']) ? $_LANG['nested_size_view_col_axis1'] : 'Axis 1',
        isset($_LANG['nested_size_view_col_axis2']) ? $_LANG['nested_size_view_col_axis2'] : 'Axis 2',
        isset($_LANG['nested_size_view_col_axis3']) ? $_LANG['nested_size_view_col_axis3'] : 'Axis 3',
    );
}

$smarty->assign('nested_axis_headers', $nested_axis_headers);
$smarty->assign('ur_here', $_LANG['nested_size_goods_rows_title']);
$smarty->assign('goods', $goods);
$smarty->assign('rows', $rows);
$smarty->assign('row_count', $row_count);
$smarty->assign('has_measure_json', nested_size_goods_table_has_measure_json());
$nested_measure_rows = nested_size_goods_measure_rows_for_view($goods_id);
$smarty->assign('nested_measure_rows', $nested_measure_rows);
$smarty->assign('nested_measure_rows_count', count($nested_measure_rows));
$nested_measure_has_ub_key = false;
$nested_measure_has_xw_key = false;
foreach ($nested_measure_rows as $nm) {
    if (!empty($nm['id']) && $nm['id'] === 'under_bust') {
        $nested_measure_has_ub_key = true;
    }
    if (!empty($nm['id']) && $nm['id'] === 'xiongwei') {
        $nested_measure_has_xw_key = true;
    }
}
$smarty->assign('nested_measure_has_ub_key', $nested_measure_has_ub_key);
$smarty->assign('nested_measure_has_xw_key', $nested_measure_has_xw_key);
$measure_keys_order = array();
foreach ($nested_measure_rows as $nm) {
    if (!empty($nm['id'])) {
        $measure_keys_order[] = $nm['id'];
    }
}
$smarty->assign('nested_measure_keys_json', json_encode($measure_keys_order));
$smarty->assign('nested_measure_hard_defaults_json', json_encode(nested_size_measure_def_defaults()));
$smarty->assign('nested_measure_def_storage_ok', nested_size_goods_measure_def_override_storage_available());
$smarty->assign('full_page', 1);
$smarty->assign(
    'back_goods_edit',
    array('href' => 'goods.php?act=edit&goods_id=' . $goods_id, 'text' => $_LANG['edit_goods'])
);

assign_query_info();
$smarty->display('goods_nested_size_view.htm');
