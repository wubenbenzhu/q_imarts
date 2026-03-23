<?php

define('IN_ECS', true);
require(dirname(__FILE__) . '/includes/init.php');
require_once ROOT_PATH . 'includes/lib_garment_size_guide.php';

$_REQUEST['act'] = isset($_REQUEST['act']) ? trim($_REQUEST['act']) : 'list';
if ($_REQUEST['act'] === '') {
    $_REQUEST['act'] = 'list';
}

if ($_REQUEST['act'] == 'list') {
    admin_priv('garment_size_guide');

    if (!garment_size_guide_table_exists()) {
        $list = array();
        $smarty->assign('garment_sql_upgrade_hint', $_LANG['garment_size_guide_sql_upgrade_hint']);
    } else {
        $sql = 'SELECT gt.cat_id, gt.cat_name, g.id AS guide_id, g.type_code, g.title, g.updated_at ' .
            'FROM ' . $ecs->table('goods_type') . ' AS gt ' .
            'LEFT JOIN ' . $ecs->table('garment_size_guide') . ' AS g ON g.goods_type_id = gt.cat_id ' .
            'ORDER BY gt.cat_id ASC';
        $list = $db->getAll($sql);
        $smarty->assign('garment_sql_upgrade_hint', '');
    }

    $smarty->assign('ur_here', $_LANG['garment_size_guide_list']);
    $smarty->assign('guide_rows', $list);
    $smarty->assign('full_page', 1);
    assign_query_info();
    $smarty->display('garment_size_guide_list.htm');
} elseif ($_REQUEST['act'] == 'edit') {
    admin_priv('garment_size_guide');

    if (!garment_size_guide_table_exists()) {
        sys_msg($_LANG['garment_size_guide_sql_upgrade_hint'], 1);
    }

    $goods_type_id = isset($_REQUEST['goods_type_id']) ? (int) $_REQUEST['goods_type_id'] : 0;
    if ($goods_type_id <= 0) {
        sys_msg('invalid goods_type_id', 1);
    }

    $gt = $db->getRow('SELECT cat_id, cat_name FROM ' . $ecs->table('goods_type') . " WHERE cat_id = '" . $goods_type_id . "' LIMIT 1");
    if (empty($gt)) {
        sys_msg('goods_type not found', 1);
    }

    $row = $db->getRow('SELECT * FROM ' . $ecs->table('garment_size_guide') . " WHERE goods_type_id = '" . $goods_type_id . "' LIMIT 1");
    if (empty($row)) {
        $row = array(
            'goods_type_id' => $goods_type_id,
            'type_code' => '',
            'title' => '',
            'reference_html' => '',
            'recommend_json' => '',
        );
    }

    $smarty->assign('ur_here', $_LANG['garment_size_guide_edit']);
    $smarty->assign('gt', $gt);
    $smarty->assign('guide', $row);
    $smarty->assign('form_action', 'garment_size_guide.php?act=save');
    assign_query_info();
    $smarty->display('garment_size_guide_edit.htm');
} elseif ($_REQUEST['act'] == 'save') {
    admin_priv('garment_size_guide');

    if (!garment_size_guide_table_exists()) {
        sys_msg($_LANG['garment_size_guide_sql_upgrade_hint'], 1);
    }

    $goods_type_id = isset($_POST['goods_type_id']) ? (int) $_POST['goods_type_id'] : 0;
    if ($goods_type_id <= 0) {
        sys_msg('invalid goods_type_id', 1);
    }

    $type_code = isset($_POST['type_code']) ? trim($_POST['type_code']) : '';
    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
    $reference_html = isset($_POST['reference_html']) ? $_POST['reference_html'] : '';
    $recommend_json = isset($_POST['recommend_json']) ? trim($_POST['recommend_json']) : '';

    if ($recommend_json !== '') {
        $test = json_decode($recommend_json, true);
        if ($test === null && json_last_error() !== JSON_ERROR_NONE) {
            sys_msg($_LANG['garment_size_guide_json_error'], 1);
        }
    }

    $exists = $db->getOne('SELECT id FROM ' . $ecs->table('garment_size_guide') . " WHERE goods_type_id = '" . $goods_type_id . "' LIMIT 1");
    $data = array(
        'goods_type_id' => $goods_type_id,
        'type_code' => $type_code,
        'title' => $title,
        'reference_html' => $reference_html,
        'recommend_json' => $recommend_json,
        'updated_at' => gmtime(),
    );

    if ($exists) {
        $db->autoExecute($ecs->table('garment_size_guide'), $data, 'UPDATE', "goods_type_id = '" . $goods_type_id . "'");
    } else {
        $db->autoExecute($ecs->table('garment_size_guide'), $data, 'INSERT');
    }

    $link = array(
        array('href' => 'garment_size_guide.php?act=list', 'text' => $_LANG['garment_size_guide_list']),
    );
    sys_msg($_LANG['attradd_succed'], 0, $link);
} elseif ($_REQUEST['act'] == 'list_goods') {
    admin_priv('garment_size_guide');

    if (!garment_size_guide_goods_table_exists()) {
        $smarty->assign('ur_here', $_LANG['garment_size_guide_goods_list']);
        $smarty->assign('goods_rows', array());
        $smarty->assign('filter', array('keyword' => '', 'page' => 1));
        $smarty->assign('record_count', 0);
        $smarty->assign('page_count', 1);
        $smarty->assign('page_list', array(1));
        $smarty->assign('garment_goods_sql_upgrade_hint', $_LANG['garment_size_guide_goods_sql_upgrade_hint']);
        $smarty->assign('full_page', 1);
        assign_query_info();
        $smarty->display('garment_size_guide_goods_list.htm');
        exit;
    }

    $keyword = isset($_REQUEST['keyword']) ? trim($_REQUEST['keyword']) : '';
    $filter['keyword'] = $keyword;
    $filter['page'] = empty($_REQUEST['page']) ? 1 : (int) $_REQUEST['page'];
    if ($filter['page'] < 1) {
        $filter['page'] = 1;
    }
    $page_size = 20;
    $where = ' g.is_delete = 0 ';
    if ($keyword !== '') {
        $kw = mysql_like_quote($keyword);
        $where .= " AND (g.goods_name LIKE '%" . $kw . "%' OR g.goods_sn LIKE '%" . $kw . "%' OR g.goods_id = '" . intval($keyword) . "') ";
    }
    $sql_count = 'SELECT COUNT(*) FROM ' . $ecs->table('goods') . ' AS g WHERE ' . $where;
    $record_count = (int) $db->getOne($sql_count);
    $page_count = $record_count > 0 ? (int) ceil($record_count / $page_size) : 1;
    if ($filter['page'] > $page_count) {
        $filter['page'] = $page_count;
    }
    $start = ($filter['page'] - 1) * $page_size;

    $sql = 'SELECT g.goods_id, g.goods_name, g.goods_sn, g.goods_type, gt.cat_name AS type_name, ov.updated_at AS ov_at ' .
        'FROM ' . $ecs->table('goods') . ' AS g ' .
        'LEFT JOIN ' . $ecs->table('goods_type') . ' AS gt ON gt.cat_id = g.goods_type ' .
        'LEFT JOIN ' . $ecs->table('garment_size_guide_goods') . ' AS ov ON ov.goods_id = g.goods_id ' .
        'WHERE ' . $where . ' ORDER BY g.goods_id DESC LIMIT ' . $start . ', ' . $page_size;
    $goods_rows = $db->getAll($sql);

    $page_list = array();
    for ($p = 1; $p <= $page_count; $p++) {
        $page_list[] = $p;
    }
    $smarty->assign('page_list', $page_list);

    $smarty->assign('ur_here', $_LANG['garment_size_guide_goods_list']);
    $smarty->assign('goods_rows', $goods_rows);
    $smarty->assign('filter', $filter);
    $smarty->assign('record_count', $record_count);
    $smarty->assign('page_count', $page_count);
    $smarty->assign('garment_goods_sql_upgrade_hint', '');
    $smarty->assign('full_page', 1);
    assign_query_info();
    $smarty->display('garment_size_guide_goods_list.htm');
} elseif ($_REQUEST['act'] == 'edit_goods') {
    admin_priv('garment_size_guide');

    if (!garment_size_guide_goods_table_exists()) {
        sys_msg($_LANG['garment_size_guide_goods_sql_upgrade_hint'], 1);
    }

    $goods_id = isset($_REQUEST['goods_id']) ? (int) $_REQUEST['goods_id'] : 0;
    if ($goods_id <= 0) {
        sys_msg('invalid goods_id', 1);
    }
    $g = $db->getRow('SELECT goods_id, goods_name, goods_sn, goods_type FROM ' . $ecs->table('goods') . " WHERE goods_id = '" . $goods_id . "' AND is_delete = 0 LIMIT 1");
    if (empty($g)) {
        sys_msg('goods not found', 1);
    }
    $gt = $db->getRow('SELECT cat_id, cat_name FROM ' . $ecs->table('goods_type') . " WHERE cat_id = '" . (int) $g['goods_type'] . "' LIMIT 1");

    $row = $db->getRow('SELECT * FROM ' . $ecs->table('garment_size_guide_goods') . " WHERE goods_id = '" . $goods_id . "' LIMIT 1");
    if (empty($row)) {
        $row = array(
            'goods_id' => $goods_id,
            'type_code' => '',
            'title' => '',
            'reference_html' => '',
            'recommend_json' => '',
        );
    }

    $smarty->assign('ur_here', $_LANG['garment_size_guide_goods_edit']);
    $smarty->assign('g', $g);
    $smarty->assign('gt', $gt ? $gt : array('cat_id' => 0, 'cat_name' => ''));
    $smarty->assign('guide', $row);
    $smarty->assign('form_action', 'garment_size_guide.php?act=save_goods');
    assign_query_info();
    $smarty->display('garment_size_guide_goods_edit.htm');
} elseif ($_REQUEST['act'] == 'save_goods') {
    admin_priv('garment_size_guide');

    if (!garment_size_guide_goods_table_exists()) {
        sys_msg($_LANG['garment_size_guide_goods_sql_upgrade_hint'], 1);
    }

    $goods_id = isset($_POST['goods_id']) ? (int) $_POST['goods_id'] : 0;
    if ($goods_id <= 0) {
        sys_msg('invalid goods_id', 1);
    }
    $type_code = isset($_POST['type_code']) ? trim($_POST['type_code']) : '';
    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
    $reference_html = isset($_POST['reference_html']) ? $_POST['reference_html'] : '';
    $recommend_json = isset($_POST['recommend_json']) ? trim($_POST['recommend_json']) : '';

    if ($recommend_json !== '') {
        $test = json_decode($recommend_json, true);
        if ($test === null && json_last_error() !== JSON_ERROR_NONE) {
            sys_msg($_LANG['garment_size_guide_json_error'], 1);
        }
    }

    if ($type_code === '' && $title === '' && trim($reference_html) === '' && $recommend_json === '') {
        $db->query('DELETE FROM ' . $ecs->table('garment_size_guide_goods') . " WHERE goods_id = '" . $goods_id . "'");
        $link = array(
            array('href' => 'garment_size_guide.php?act=list_goods', 'text' => $_LANG['garment_size_guide_goods_list']),
        );
        sys_msg($_LANG['garment_size_guide_cleared'], 0, $link);
    }

    $exists = $db->getOne('SELECT goods_id FROM ' . $ecs->table('garment_size_guide_goods') . " WHERE goods_id = '" . $goods_id . "' LIMIT 1");
    $data = array(
        'goods_id' => $goods_id,
        'type_code' => $type_code,
        'title' => $title,
        'reference_html' => $reference_html,
        'recommend_json' => $recommend_json,
        'updated_at' => gmtime(),
    );
    if ($exists) {
        $db->autoExecute($ecs->table('garment_size_guide_goods'), $data, 'UPDATE', "goods_id = '" . $goods_id . "'");
    } else {
        $db->autoExecute($ecs->table('garment_size_guide_goods'), $data, 'INSERT');
    }

    $link = array(
        array('href' => 'garment_size_guide.php?act=edit_goods&goods_id=' . $goods_id, 'text' => $_LANG['garment_size_guide_goods_edit']),
        array('href' => 'garment_size_guide.php?act=list_goods', 'text' => $_LANG['garment_size_guide_goods_list']),
    );
    sys_msg($_LANG['attradd_succed'], 0, $link);
} elseif ($_REQUEST['act'] == 'clear_goods') {
    admin_priv('garment_size_guide');

    if (!garment_size_guide_goods_table_exists()) {
        sys_msg($_LANG['garment_size_guide_goods_sql_upgrade_hint'], 1);
    }

    $goods_id = isset($_REQUEST['goods_id']) ? (int) $_REQUEST['goods_id'] : 0;
    if ($goods_id <= 0) {
        sys_msg('invalid goods_id', 1);
    }
    $db->query('DELETE FROM ' . $ecs->table('garment_size_guide_goods') . " WHERE goods_id = '" . $goods_id . "'");
    $link = array(
        array('href' => 'garment_size_guide.php?act=list_goods', 'text' => $_LANG['garment_size_guide_goods_list']),
    );
    sys_msg($_LANG['garment_size_guide_cleared'], 0, $link);
}
