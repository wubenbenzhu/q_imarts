<?php

define('IN_ECS', true);
require(dirname(__FILE__) . '/includes/init.php');
require_once(dirname(__FILE__) . '/includes/lib_goods_type_convert.php');

$_REQUEST['act'] = isset($_REQUEST['act']) ? trim($_REQUEST['act']) : 'edit';

if ($_REQUEST['act'] === 'list') {
    admin_priv('goods_type_convert');

    $filter = array();
    $filter['keyword'] = isset($_REQUEST['keyword']) ? trim($_REQUEST['keyword']) : '';
    $filter['restored'] = isset($_REQUEST['restored']) ? trim($_REQUEST['restored']) : '';
    if ($filter['restored'] !== '0' && $filter['restored'] !== '1') {
        $filter['restored'] = '';
    }
    $page = empty($_REQUEST['page']) ? 1 : (int) $_REQUEST['page'];
    $result = gtc_fetch_conversion_log_page($filter, $page, 20);
    $filter['page'] = $result['page'];
    $rows = $result['rows'];
    foreach ($rows as $k => $v) {
        $rows[$k]['created_at_fmt'] = local_date(
            $GLOBALS['_CFG']['time_format'],
            isset($v['created_at']) ? (int) $v['created_at'] : 0
        );
    }
    $page_list = array();
    for ($p = 1; $p <= $result['page_count']; $p++) {
        $page_list[] = $p;
    }
    $smarty->assign('filter', $filter);
    $smarty->assign('log_rows', $rows);
    $smarty->assign('record_count', $result['record_count']);
    $smarty->assign('page_count', $result['page_count']);
    $smarty->assign('page_list', $page_list);
    $smarty->assign('gtc_list_pager_note', sprintf($_LANG['goods_type_convert_list_pager'], (int) $result['record_count']));
    $smarty->assign('ur_here', $_LANG['goods_type_convert_list']);
    $smarty->assign('full_page', 1);
    assign_query_info();
    $smarty->display('goods_type_convert_list.htm');
} elseif ($_REQUEST['act'] === 'edit' || $_REQUEST['act'] === '') {
    admin_priv('goods_type_convert');

    $goods_id = isset($_REQUEST['goods_id']) ? (int) $_REQUEST['goods_id'] : 0;
    $ctx = null;
    $target_types = array();
    $target_attrs = array();
    $target_cat_id = isset($_REQUEST['target_cat_id']) ? (int) $_REQUEST['target_cat_id'] : 0;
    $smarty->assign('load_error_msg', '');
    $gtc_pending_restore = null;

    if ($goods_id > 0) {
        $ctx = gtc_load_goods_context($goods_id);
        if (isset($ctx['error'])) {
            $ec = $ctx['error'];
            $smarty->assign('load_error_msg', isset($_LANG['goods_type_convert_err_' . $ec]) ? $_LANG['goods_type_convert_err_' . $ec] : $ec);
            $ctx = null;
        } else {
            $gtc_pending_restore = gtc_get_pending_restore($goods_id);
            $target_types = gtc_list_goods_types_except((int) $ctx['goods']['goods_type']);
            if ($target_cat_id <= 0 && !empty($target_types)) {
                $target_cat_id = (int) $target_types[0]['cat_id'];
            }
            if ($target_cat_id > 0) {
                $target_attrs = gtc_list_attributes_for_type($target_cat_id);
            }
        }
    }

    $gtc_first_goods_attr_id = 0;
    $gtc_attr_en_map_json = '{}';
    if ($ctx && !empty($ctx['attrs'][0]['goods_attr_id'])) {
        $gtc_first_goods_attr_id = (int) $ctx['attrs'][0]['goods_attr_id'];
    }
    $gtc_target_attr_meta_json = '{}';
    $jf = 0;
    if (defined('JSON_UNESCAPED_UNICODE')) {
        $jf |= constant('JSON_UNESCAPED_UNICODE');
    }
    if (defined('JSON_HEX_TAG')) {
        $jf |= constant('JSON_HEX_TAG') | constant('JSON_HEX_AMP') | constant('JSON_HEX_APOS') | constant('JSON_HEX_QUOT');
    }
    $gtc_js_lang = array(
        'err_cn' => $_LANG['goods_type_convert_js_err_cn'],
        'err_en' => $_LANG['goods_type_convert_js_err_en'],
        'err_select_empty' => $_LANG['goods_type_convert_js_err_select_empty'],
    );
    $gtc_js_lang_json = $jf ? json_encode($gtc_js_lang, $jf) : json_encode($gtc_js_lang);
    if ($ctx && $target_cat_id > 0) {
        $en_map = gtc_get_attr_value_en_map_for_type($target_cat_id);
        $gtc_attr_en_map_json = $jf ? json_encode($en_map, $jf) : json_encode($en_map);
        $meta_js = gtc_build_target_attr_meta_for_js($target_cat_id);
        $gtc_target_attr_meta_json = $jf ? json_encode($meta_js, $jf) : json_encode($meta_js);
    }

    $smarty->assign('gtc_first_goods_attr_id', $gtc_first_goods_attr_id);
    $smarty->assign('gtc_attr_en_map_json', $gtc_attr_en_map_json);
    $smarty->assign('gtc_target_attr_meta_json', $gtc_target_attr_meta_json);
    $smarty->assign('gtc_js_lang_json', $gtc_js_lang_json);
    $smarty->assign('gtc_hint_select_only', $_LANG['goods_type_convert_hint_select_only']);
    $smarty->assign('gtc_pending_restore', $gtc_pending_restore);
    $smarty->assign('ur_here', $_LANG['goods_type_convert_title']);
    $smarty->assign('goods_id', $goods_id);
    $smarty->assign('ctx', $ctx);
    $smarty->assign('target_types', $target_types);
    $smarty->assign('target_cat_id', $target_cat_id);
    $smarty->assign('target_attrs', $target_attrs);
    $smarty->assign('form_action', 'goods_type_convert.php?act=preview');
    $smarty->assign('full_page', 1);
    assign_query_info();
    $smarty->display('goods_type_convert.htm');
} elseif ($_REQUEST['act'] === 'preview') {
    admin_priv('goods_type_convert');

    $goods_id = isset($_POST['goods_id']) ? (int) $_POST['goods_id'] : 0;
    $target_cat_id = isset($_POST['target_cat_id']) ? (int) $_POST['target_cat_id'] : 0;

    $ctx = gtc_load_goods_context($goods_id);
    if (isset($ctx['error'])) {
        $ec = $ctx['error'];
        $msg = isset($_LANG['goods_type_convert_err_' . $ec]) ? $_LANG['goods_type_convert_err_' . $ec] : $ec;
        sys_msg($msg, 1, array(array('href' => 'goods_type_convert.php', 'text' => $_LANG['goods_type_convert_title'])), false);
    }

    $norm = gtc_normalize_map_from_post(
        $goods_id,
        (int) $ctx['goods']['goods_type'],
        $target_cat_id,
        $ctx['attrs'],
        $_POST
    );
    if (isset($norm['error'])) {
        sys_msg(gtc_format_normalize_error_message($norm), 1, array(array('href' => 'goods_type_convert.php?goods_id=' . $goods_id, 'text' => $_LANG['back'])), false);
    }
    $map = $norm['map'];

    $preview = gtc_build_preview(
        $goods_id,
        (int) $ctx['goods']['goods_type'],
        $target_cat_id,
        $ctx['attrs'],
        $map
    );

    $display_map = array();
    foreach ($ctx['attrs'] as $row) {
        $gid = (int) $row['goods_attr_id'];
        if (!isset($map[$gid])) {
            continue;
        }
        $display_map[] = array(
            'old_id' => $gid,
            'old_name' => isset($row['attr_name']) ? $row['attr_name'] : '',
            'old_val' => isset($row['attr_value']) ? $row['attr_value'] : '',
            'new_attr_id' => $map[$gid]['attr_id'],
            'new_val' => $map[$gid]['attr_value'],
        );
    }
    $smarty->assign('display_map', $display_map);

    $cart_note_text = '';
    if (!empty($preview['cart_count'])) {
        $cart_note_text = sprintf($_LANG['goods_type_convert_cart_note'], (int) $preview['cart_count']);
    }
    $smarty->assign('cart_note_text', $cart_note_text);
    $smarty->assign('confirm_apply_js', addslashes($_LANG['goods_type_convert_confirm_apply']));

    $target_name = $db->getOne(
        'SELECT cat_name FROM ' . $ecs->table('goods_type') .
        " WHERE cat_id = '" . $target_cat_id . "' LIMIT 1"
    );

    $smarty->assign('ur_here', $_LANG['goods_type_convert_preview']);
    $smarty->assign('goods', $ctx['goods']);
    $smarty->assign('source_type_name', $ctx['type_name']);
    $smarty->assign('target_cat_id', $target_cat_id);
    $smarty->assign('target_name', $target_name ? $target_name : '');
    $smarty->assign('attrs', $ctx['attrs']);
    $smarty->assign('map', $map);
    $smarty->assign('preview', $preview);
    $apply_hidden = array();
    foreach ($map as $oid => $m) {
        $apply_hidden[] = array(
            'oid' => (int) $oid,
            'attr_id' => $m['attr_id'],
            'attr_value' => $m['attr_value'],
            'attr_value_en' => isset($m['attr_value_en']) ? $m['attr_value_en'] : '',
        );
    }
    $smarty->assign('apply_hidden', $apply_hidden);
    $smarty->assign('form_action', 'goods_type_convert.php?act=apply');
    $smarty->assign('full_page', 1);
    assign_query_info();
    $smarty->display('goods_type_convert_preview.htm');
} elseif ($_REQUEST['act'] === 'apply') {
    admin_priv('goods_type_convert');

    $goods_id = isset($_POST['goods_id']) ? (int) $_POST['goods_id'] : 0;
    $target_cat_id = isset($_POST['target_cat_id']) ? (int) $_POST['target_cat_id'] : 0;

    $ctx = gtc_load_goods_context($goods_id);
    if (isset($ctx['error'])) {
        $ec = $ctx['error'];
        $msg = isset($_LANG['goods_type_convert_err_' . $ec]) ? $_LANG['goods_type_convert_err_' . $ec] : $ec;
        sys_msg($msg, 1, array(array('href' => 'goods_type_convert.php', 'text' => $_LANG['goods_type_convert_title'])), false);
    }

    $norm = gtc_normalize_map_from_post(
        $goods_id,
        (int) $ctx['goods']['goods_type'],
        $target_cat_id,
        $ctx['attrs'],
        $_POST
    );
    if (isset($norm['error'])) {
        sys_msg(gtc_format_normalize_error_message($norm), 1, array(array('href' => 'goods_type_convert.php?goods_id=' . $goods_id, 'text' => $_LANG['back'])), false);
    }
    $map = $norm['map'];

    $res = gtc_apply_conversion($goods_id, $target_cat_id, $ctx['attrs'], $map);
    if (empty($res['ok'])) {
        sys_msg($_LANG['goods_type_convert_apply_fail'] . ': ' . htmlspecialchars($res['message']), 1, array(array('href' => 'goods_type_convert.php?goods_id=' . $goods_id, 'text' => $_LANG['back'])), false);
    }

    $link = array(
        array('href' => 'goods.php?act=edit&goods_id=' . $goods_id, 'text' => $_LANG['goods_type_convert_link_edit']),
        array('href' => 'goods_type_convert.php', 'text' => $_LANG['goods_type_convert_title']),
    );
    sys_msg($_LANG['goods_type_convert_apply_ok'], 0, $link);
} elseif ($_REQUEST['act'] === 'restore') {
    admin_priv('goods_type_convert');

    $goods_id = isset($_POST['goods_id']) ? (int) $_POST['goods_id'] : 0;
    $res = gtc_restore_conversion($goods_id);
    if (empty($res['ok'])) {
        $ec = $res['message'];
        $msg = isset($_LANG['goods_type_convert_restore_err_' . $ec]) ? $_LANG['goods_type_convert_restore_err_' . $ec] : $ec;
        sys_msg($msg, 1, array(array('href' => 'goods_type_convert.php?goods_id=' . $goods_id, 'text' => $_LANG['back'])), false);
    }
    $link = array(
        array('href' => 'goods.php?act=edit&goods_id=' . $goods_id, 'text' => $_LANG['goods_type_convert_link_edit']),
        array('href' => 'goods_type_convert.php?goods_id=' . $goods_id, 'text' => $_LANG['goods_type_convert_title']),
    );
    sys_msg($_LANG['goods_type_convert_restore_ok'], 0, $link);
} else {
    sys_msg('Invalid act', 1);
}
