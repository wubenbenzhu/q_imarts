<?php
define('IN_ECS', true);
require(dirname(__FILE__) . '/includes/init.php');

if (empty($_REQUEST['act'])) {
    $_REQUEST['act'] = 'list';
} else {
    $_REQUEST['act'] = trim($_REQUEST['act']);
}

$exc = new exchange($ecs->table("goods_gallery_alt_tag"), $db, 'tag_id', 'tag_name_cn');

/*------------------------------------------------------ */
//-- 列表
/*------------------------------------------------------ */
if ($_REQUEST['act'] == 'list') {
    $smarty->assign('ur_here',     '图片Alt标签管理');
    $smarty->assign('full_page',   1);
    $smarty->assign('action_link', array('href'=>'alt_manage.php?act=add', 'text' => '添加Alt标签'));

    $list = get_alt_list();
    $smarty->assign('alt_list',    $list['list']);
    $smarty->assign('filter',      $list['filter']);

    assign_query_info();
    $smarty->display('alt_list.htm');
}

/*------------------------------------------------------ */
//-- 异步查询
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'query') {
    $list = get_alt_list();
    $smarty->assign('alt_list',    $list['list']);
    $smarty->assign('filter',      $list['filter']);

    make_json_result($smarty->fetch('alt_list.htm'));
}

/*------------------------------------------------------ */
//-- 切换状态
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'toggle_is_enable') {
    check_authz_json('goods_manage');

    $tag_id  = intval($_POST['id']);
    $val     = intval($_POST['val']);

    $db->query("UPDATE ".$ecs->table('goods_gallery_alt_tag')." SET is_enable = '$val' WHERE tag_id = '$tag_id'");
    make_json_result($val);
}

/*------------------------------------------------------ */
//-- 行内编辑中文
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_tag_name_cn') {
    check_authz_json('goods_manage');
    $tag_id = intval($_POST['id']);
    $name   = json_str_iconv(trim($_POST['val']));

    $exc->is_only('tag_name_cn', $name, $tag_id) OR make_json_error('中文标签已存在');
    $db->query("UPDATE ".$ecs->table('goods_gallery_alt_tag')." SET tag_name_cn = '$name' WHERE tag_id = '$tag_id'");
    make_json_result($name);
}

/*------------------------------------------------------ */
//-- 行内编辑英文
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_tag_name_en') {
    check_authz_json('goods_manage');
    $tag_id = intval($_POST['id']);
    $name   = json_str_iconv(trim($_POST['val']));

    $db->query("UPDATE ".$ecs->table('goods_gallery_alt_tag')." SET tag_name_en = '$name' WHERE tag_id = '$tag_id'");
    make_json_result($name);
}

/*------------------------------------------------------ */
//-- 行内编辑排序
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_sort') {
    check_authz_json('goods_manage');
    $tag_id = intval($_POST['id']);
    $sort   = intval($_POST['val']);

    $db->query("UPDATE ".$ecs->table('goods_gallery_alt_tag')." SET sort = '$sort' WHERE tag_id = '$tag_id'");
    make_json_result($sort);
}

/*------------------------------------------------------ */
//-- 添加页面
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'add') {
    admin_priv('goods_manage');
    $smarty->assign('ur_here',     '添加Alt标签');
    $smarty->assign('action_link', array('href'=>'alt_manage.php?act=list', 'text' => '返回列表'));
    $smarty->assign('form_act',    'insert');
    $smarty->assign('alt', array('sort' => 10, 'is_enable' => 1));
    $smarty->display('alt_form.htm');
}

/*------------------------------------------------------ */
//-- 插入
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'insert') {
    admin_priv('goods_manage');
    $tag_name_cn = json_str_iconv(trim($_POST['tag_name_cn']));
    $tag_name_en = json_str_iconv(trim($_POST['tag_name_en']));
    $sort        = intval($_POST['sort']);
    $is_enable   = intval($_POST['is_enable']);

    $exc->is_only('tag_name_cn', $tag_name_cn) OR sys_msg("中文标签已存在", 1);

    $data = array(
        'tag_name_cn' => $tag_name_cn,
        'tag_name_en' => $tag_name_en,
        'sort'        => $sort,
        'is_enable'   => $is_enable,
        'create_time' => 'NOW()',
        'update_time' => 'NOW()'
    );
    $db->autoExecute($ecs->table('goods_gallery_alt_tag'), $data, 'INSERT');

    $link[] = array('text' => '返回列表', 'href' => 'alt_manage.php?act=list');
    $link[] = array('text' => '继续添加', 'href' => 'alt_manage.php?act=add');
    sys_msg('添加成功', 0, $link);
}

/*------------------------------------------------------ */
//-- 编辑页面
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit') {
    admin_priv('goods_manage');
    $tag_id = intval($_REQUEST['tag_id']);
    $alt = $db->getRow("SELECT * FROM ".$ecs->table('goods_gallery_alt_tag')." WHERE tag_id = '$tag_id'");
    $smarty->assign('ur_here',     '编辑Alt标签');
    $smarty->assign('action_link', array('href'=>'alt_manage.php?act=list', 'text' => '返回列表'));
    $smarty->assign('form_act',    'update');
    $smarty->assign('alt', $alt);
    $smarty->display('alt_form.htm');
}

/*------------------------------------------------------ */
//-- 更新
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'update') {
    admin_priv('goods_manage');
    $tag_id       = intval($_POST['tag_id']);
    $tag_name_cn  = json_str_iconv(trim($_POST['tag_name_cn']));
    $tag_name_en  = json_str_iconv(trim($_POST['tag_name_en']));
    $sort         = intval($_POST['sort']);
    $is_enable    = intval($_POST['is_enable']);

    $exc->is_only('tag_name_cn', $tag_name_cn, $tag_id) OR sys_msg("中文标签已存在", 1);

    $data = array(
        'tag_name_cn' => $tag_name_cn,
        'tag_name_en' => $tag_name_en,
        'sort'        => $sort,
        'is_enable'   => $is_enable,
        'update_time' => 'NOW()'
    );
    $db->autoExecute($ecs->table('goods_gallery_alt_tag'), $data, 'UPDATE', "tag_id = $tag_id");

    $link[] = array('text' => '返回列表', 'href' => 'alt_manage.php?act=list');
    sys_msg('编辑成功', 0, $link);
}

/*------------------------------------------------------ */
//-- 删除
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'remove') {
    check_authz_json('goods_manage');
    $tag_id = intval($_GET['tag_id']);
    $db->query("UPDATE ".$ecs->table('goods_gallery_alt_tag')." SET is_enable = 0 WHERE tag_id = '$tag_id'");
    ecs_header("Location: alt_manage.php?act=query&" . str_replace('act=remove', '', $_SERVER['QUERY_STRING']));
    exit;
}

/*------------------------------------------------------ */
//-- 批量删除
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'batch_remove') {
    admin_priv('goods_manage');
    if (!empty($_POST['checkboxes'])) {
        $ids = implode(',', array_map('intval', $_POST['checkboxes']));
        $db->query("UPDATE ".$ecs->table('goods_gallery_alt_tag')." SET is_enable = 0 WHERE tag_id IN($ids)");
    }
    $link[] = array('text' => '返回列表', 'href' => 'alt_manage.php?act=list');
    sys_msg('批量删除成功', 0, $link);
}

/**
 * 获取列表（已去掉标签类型筛选）
 */
function get_alt_list()
{
    $result = get_filter();
    if ($result === false) {
        $filter = array();
        $filter['keyword'] = empty($_REQUEST['keyword']) ? '' : trim($_REQUEST['keyword']);
        $filter['page']    = empty($_REQUEST['page']) ? 1 : intval($_REQUEST['page']);

        $where = " WHERE is_enable = 1 ";
        if ($filter['keyword']) {
            $where .= " AND (tag_name_cn LIKE '%" . $GLOBALS['db']->escape_string($filter['keyword']) . "%' OR tag_name_en LIKE '%" . $GLOBALS['db']->escape_string($filter['keyword']) . "%') ";
        }

        $sql = "SELECT COUNT(*) FROM " . $GLOBALS['ecs']->table('goods_gallery_alt_tag') . $where;
        $filter['record_count'] = $GLOBALS['db']->getOne($sql);
        $filter = page_and_size($filter);

        $sql = "SELECT * FROM " . $GLOBALS['ecs']->table('goods_gallery_alt_tag') . $where .
               " ORDER BY sort ASC, tag_id DESC LIMIT " . $filter['start'] . ", " . $filter['page_size'];

        set_filter($filter, $sql);
    } else {
        $sql    = $result['sql'];
        $filter = $result['filter'];
    }

    $list = $GLOBALS['db']->getAll($sql);
    return array('list' => $list, 'filter' => $filter);
}

?>