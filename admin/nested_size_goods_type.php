<?php

define('IN_ECS', true);

require dirname(__FILE__) . '/includes/init.php';
require_once ROOT_PATH . 'includes/lib_nested_size_ref.php';

nested_size_goods_type_config_ensure_measure_def_json_column();

$_REQUEST['act'] = isset($_REQUEST['act']) ? trim($_REQUEST['act']) : 'list';
if ($_REQUEST['act'] === '') {
    $_REQUEST['act'] = 'list';
}

if ($_REQUEST['act'] == 'list') {
    admin_priv('nested_size_goods_type');

    $sql = 'SELECT gt.cat_id, gt.cat_name, c.goods_type_id AS cfg_row_id, c.enabled, c.attr_band, c.attr_cup, c.attr_style, c.attr_axes, c.measure_keys, c.updated_at ' .
        'FROM ' . $ecs->table('goods_type') . ' AS gt ' .
        'LEFT JOIN ' . $ecs->table('goods_type_nested_size') . ' AS c ON c.goods_type_id = gt.cat_id ' .
        'ORDER BY gt.cat_id ASC';
    $list = $db->getAll($sql);

    $mk_labels = nested_size_measurement_key_options();
    foreach ($list as $k => $row) {
        $list[$k]['cfg_exists'] = !empty($row['cfg_row_id']) ? 1 : 0;
        if ($list[$k]['cfg_exists'] === 0) {
            $list[$k]['enabled'] = null;
        }
        $list[$k]['updated_at_text'] = '';
        if (!empty($row['updated_at'])) {
            $list[$k]['updated_at_text'] = local_date($GLOBALS['_CFG']['time_format'], $row['updated_at']);
        }
        $axes = nested_size_attr_axes_array($row);
        $list[$k]['axes_display'] = !empty($axes) ? implode(', ', $axes) : '—';
        $mks = nested_size_measure_keys_array($row);
        $mk_parts = array();
        foreach ($mks as $id) {
            $mk_parts[] = isset($mk_labels[$id]) ? $id : $id;
        }
        $list[$k]['measure_display'] = !empty($mks) ? implode(', ', $mks) : '—';
    }

    $smarty->assign('ur_here', $_LANG['nested_size_goods_type_list']);
    $smarty->assign('type_rows', $list);
    $smarty->assign('full_page', 1);
    assign_query_info();
    $smarty->display('nested_size_goods_type_list.htm');
} elseif ($_REQUEST['act'] == 'edit') {
    admin_priv('nested_size_goods_type');

    $goods_type_id = isset($_REQUEST['goods_type_id']) ? (int) $_REQUEST['goods_type_id'] : 0;
    if ($goods_type_id <= 0) {
        sys_msg('invalid goods_type_id', 1);
    }

    $gt = $db->getRow(
        'SELECT cat_id, cat_name FROM ' . $ecs->table('goods_type') .
        " WHERE cat_id = '" . $goods_type_id . "' LIMIT 1"
    );
    if (empty($gt)) {
        sys_msg('goods_type not found', 1);
    }

    $cfg = nested_size_goods_type_config($goods_type_id);
    $attrs = nested_size_attributes_for_type($goods_type_id);

    $axes = nested_size_attr_axes_array($cfg);
    $slots = array(0, 0, 0, 0, 0);
    foreach ($axes as $i => $aid) {
        if ($i < 5) {
            $slots[$i] = (int) $aid;
        }
    }
    $smarty->assign('attr_axis_slots', $slots);
    $smarty->assign('measure_key_options', nested_size_measurement_key_options());
    $smarty->assign('measure_keys_selected', nested_size_measure_keys_array($cfg));
    $nested_edit_js = array(
        'keyOrder' => array_keys(nested_size_measurement_key_options()),
        'labels' => nested_size_measurement_key_options(),
        'defaults' => nested_size_measure_def_defaults(),
        'initial' => nested_size_measure_def_initial_values_map($cfg),
        'lang' => array(
            'start' => $_LANG['nested_size_measure_def_start'],
            'step' => $_LANG['nested_size_measure_def_step'],
            'offset' => $_LANG['nested_size_measure_def_offset'],
            'empty' => $_LANG['nested_size_measure_def_empty'],
        ),
    );
    $smarty->assign(
        'nested_size_edit_js',
        json_encode(
            $nested_edit_js,
            JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS
        )
    );

    $smarty->assign('ur_here', $_LANG['nested_size_goods_type_edit']);
    $smarty->assign('nested_size_measure_def_column_ok', nested_size_goods_type_config_has_measure_def_json_column());
    $smarty->assign('gt', $gt);
    $smarty->assign('cfg', $cfg);
    $smarty->assign('attr_options', $attrs);
    $smarty->assign('form_action', 'nested_size_goods_type.php?act=save');
    assign_query_info();
    $smarty->display('nested_size_goods_type_edit.htm');
} elseif ($_REQUEST['act'] == 'save') {
    admin_priv('nested_size_goods_type');

    $goods_type_id = isset($_POST['goods_type_id']) ? (int) $_POST['goods_type_id'] : 0;

    $data = array(
        'goods_type_id' => $goods_type_id,
        'enabled' => !empty($_POST['enabled']) ? 1 : 0,
        'attr_axis_1' => isset($_POST['attr_axis_1']) ? (int) $_POST['attr_axis_1'] : 0,
        'attr_axis_2' => isset($_POST['attr_axis_2']) ? (int) $_POST['attr_axis_2'] : 0,
        'attr_axis_3' => isset($_POST['attr_axis_3']) ? (int) $_POST['attr_axis_3'] : 0,
        'attr_axis_4' => isset($_POST['attr_axis_4']) ? (int) $_POST['attr_axis_4'] : 0,
        'attr_axis_5' => isset($_POST['attr_axis_5']) ? (int) $_POST['attr_axis_5'] : 0,
        'measure_keys' => (isset($_POST['measure_keys']) && is_array($_POST['measure_keys'])) ? $_POST['measure_keys'] : array(),
        'measure_def' => (isset($_POST['measure_def']) && is_array($_POST['measure_def'])) ? $_POST['measure_def'] : array(),
    );

    $res = nested_size_goods_type_config_save($data);
    if ($res !== true) {
        sys_msg($res, 1);
    }

    $type_name = $db->getOne(
        "SELECT cat_name FROM " . $ecs->table('goods_type') . " WHERE cat_id = '" . $goods_type_id . "' LIMIT 1"
    );
    admin_log($type_name, 'edit', 'nested_size_goods_type');

    $link = array(
        array('href' => 'nested_size_goods_type.php?act=list', 'text' => $_LANG['nested_size_goods_type_list']),
    );
    sys_msg($_LANG['attradd_succed'], 0, $link);
}
