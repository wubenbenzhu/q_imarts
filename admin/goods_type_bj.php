<?php

/**
 * ECSHOP 商品类型管理程序
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: liubo $
 * $Id: goods_type.php 17217 2011-01-19 06:29:08Z liubo $
*/

define('IN_ECS', true);

require(dirname(__FILE__) . '/includes/init.php');
include_once(ROOT_PATH . 'includes/cls_image.php');
$image = new cls_image($_CFG['bgcolor']);

$exc = new exchange($ecs->table("goods_type_shuru"), $db, 'cat_id', 'cat_name');

/*------------------------------------------------------ */
//-- 管理界面
/*------------------------------------------------------ */
if ($_REQUEST['act'] == 'manage')
{
    assign_query_info();

    $smarty->assign('ur_here',          $_LANG['08_goods_type_bj']);
    $smarty->assign('full_page',        1);

    $good_type_list = get_goodstypes();
	
    $good_in_type = '';

    $smarty->assign('goods_type_arr',   $good_type_list['type']);
    $smarty->assign('filter',       $good_type_list['filter']);
    $smarty->assign('record_count', $good_type_list['record_count']);
    $smarty->assign('page_count',   $good_type_list['page_count']);

    $query = $db->query("SELECT a.cat_id FROM " . $ecs->table('attribute_shuru') . " AS a RIGHT JOIN " . $ecs->table('goods_attr_shuru') . " AS g ON g.attr_id = a.attr_id GROUP BY a.cat_id");
     while ($row = $db->fetchRow($query))
    {
		if(isset($row['cat_id']))
        $good_in_type[$row['cat_id']]=1;
    }
	
    $smarty->assign('good_in_type', $good_in_type);

    $smarty->assign('action_link',      array('text' => $_LANG['new_goods_type'], 'href' => 'goods_type_bj.php?act=add'));
    $smarty->display('goods_type_bj.htm');
}

/*------------------------------------------------------ */
//-- 获得列表
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'query')
{
    $good_type_list = get_goodstypes();

    $smarty->assign('goods_type_arr',   $good_type_list['type']);
    $smarty->assign('filter',       $good_type_list['filter']);
    $smarty->assign('record_count', $good_type_list['record_count']);
    $smarty->assign('page_count',   $good_type_list['page_count']);

    make_json_result($smarty->fetch('goods_type_bj.htm'), '',
        array('filter' => $good_type_list['filter'], 'page_count' => $good_type_list['page_count']));
}

/*------------------------------------------------------ */
//-- 修改商品类型名称
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_type_name')
{
    check_authz_json('goods_type_shuru');

    $type_id   = !empty($_POST['id'])  ? intval($_POST['id']) : 0;
    $type_name = !empty($_POST['val']) ? json_str_iconv(trim($_POST['val']))  : '';

    /* 检查名称是否重复 */
    $is_only = $exc->is_only('cat_name', $type_name, $type_id);

    if ($is_only)
    {
        $exc->edit("cat_name='$type_name'", $type_id);

        admin_log($type_name, 'edit', 'goods_type');

        make_json_result(stripslashes($type_name));
    }
    else
    {
        make_json_error($_LANG['repeat_type_name']);
    }
}

/*------------------------------------------------------ */
//-- 切换启用状态
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'toggle_enabled')
{
    check_authz_json('goods_type_shuru');

    $id     = intval($_POST['id']);
    $val    = intval($_POST['val']);

    $exc->edit("enabled='$val'", $id);

    make_json_result($val);
}

/*------------------------------------------------------ */
//-- 添加商品类型
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'add')
{
    admin_priv('goods_type_shuru');

    $smarty->assign('ur_here',     $_LANG['new_goods_type']);
    $smarty->assign('action_link', array('href'=>'goods_type_shuru.php?act=manage', 'text' => $_LANG['goods_type_list']));
    $smarty->assign('action',      'add');
    $smarty->assign('form_act',    'insert');
    $smarty->assign('goods_type',  array('enabled' => 1));

    assign_query_info();
    $smarty->display('goods_type_info_bj.htm');
}

elseif ($_REQUEST['act'] == 'insert')
{
    //$goods_type['cat_name']   = trim_right(sub_str($_POST['cat_name'], 60));
    //$goods_type['attr_group'] = trim_right(sub_str($_POST['attr_group'], 255));
    $goods_type['bj_name']   = sub_str($_POST['bj_name'], 60);
    $goods_type['bj_name_en']   = sub_str($_POST['bj_name_en'], 255);
    $goods_type['bj_mrz'] = sub_str($_POST['bj_mrz'], 255);
	$goods_type['bj_mrz_en'] = sub_str($_POST['bj_mrz_en'], 255);
	$goods_type['bj_desc'] = sub_str($_POST['bj_desc'], 255);
	$goods_type['bj_desc_en'] = sub_str($_POST['bj_desc_en'], 255);
    $goods_type['bj_order_by']    = $_POST['bj_order_by'];
	
	$bj_image = basename($image->upload_image($_FILES['bj_image'],'catlogo/banner'));
    if($bj_image)  $goods_type['bj_image'] = $bj_image;
	
	$bj_image_en = basename($image->upload_image($_FILES['bj_image_en'],'catlogo/banner'));
    if($bj_image_en)  $goods_type['bj_image_en'] = $bj_image_en;
	
    if ($db->autoExecute($ecs->table('attr_bj'), $goods_type) !== false)
    {
        $links = array(array('href' => 'goods_type_bj.php?act=manage', 'text' => $_LANG['back_list']));
        sys_msg($_LANG['add_goodstype_success'], 0, $links);
    }
    else
    {
        sys_msg($_LANG['add_goodstype_failed'], 1);
    }
}

/*------------------------------------------------------ */
//-- 编辑商品类型
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'edit')
{
    $goods_type = get_goodstype_infos(intval($_GET['b_id']));

    if (empty($goods_type))
    {
        sys_msg($_LANG['cannot_found_goodstype'], 1);
    }

    admin_priv('goods_type_shuru');

    $smarty->assign('ur_here',     $_LANG['edit_goods_type']);
    $smarty->assign('action_link', array('href'=>'goods_type_bj.php?act=manage', 'text' => $_LANG['goods_type_list']));
    $smarty->assign('action',      'add');
    $smarty->assign('form_act',    'update');
    $smarty->assign('goods_type',  $goods_type);

    assign_query_info();
    $smarty->display('goods_type_info_bj.htm');
}

elseif ($_REQUEST['act'] == 'update')
{
    $goods_type['bj_name']   = sub_str($_POST['bj_name'], 60);
    $goods_type['bj_name_en']   = sub_str($_POST['bj_name_en'], 255);
    $goods_type['bj_mrz'] = sub_str($_POST['bj_mrz'], 255);
	$goods_type['bj_mrz_en'] = sub_str($_POST['bj_mrz_en'], 255);
	$goods_type['bj_desc'] = sub_str($_POST['bj_desc'], 255);
	$goods_type['bj_desc_en'] = sub_str($_POST['bj_desc_en'], 255);
    $goods_type['bj_order_by']    = $_POST['bj_order_by'];
	$b_id                   = intval($_POST['bid']);
	$bj_image = basename($image->upload_image($_FILES['bj_image'],'catlogo/banner'));
    if($bj_image)  $goods_type['bj_image'] = $bj_image;
	
	$bj_image_en = basename($image->upload_image($_FILES['bj_image_en'],'catlogo/banner'));
    if($bj_image_en)  $goods_type['bj_image_en'] = $bj_image_en;

	/*处理图片*/
	
	if(isset($_POST['b_img']) )
    {
    	$sql = "UPDATE " . $ecs->table('attr_bj') . " SET attr_image = '' WHERE  bid = '" . $b_id . "' ";
    	$db->query($sql);
        @unlink(ROOT_PATH . DATA_DIR . '/catlogo/banner/' .$_POST['b_img']);//删除图片
    }
	if(isset($_POST['b_img_en']) )
    {
    	$sql = "UPDATE " . $ecs->table('attr_bj') . " SET attr_image_en = '' WHERE  bid = '" . $b_id . "' ";
    	$db->query($sql);
        @unlink(ROOT_PATH . DATA_DIR . '/catlogo/banner/' .$_POST['b_img']);//删除图片
    }
	
	
    if ($db->autoExecute($ecs->table('attr_bj'), $goods_type, 'UPDATE', "bid='$b_id'") !== false)
    {
        

        $links = array(array('href' => 'goods_type_bj.php?act=manage', 'text' => $_LANG['back_list']));
        sys_msg($_LANG['edit_goodstype_success'], 0, $links);
    }
    else
    {
        sys_msg($_LANG['edit_goodstype_failed'], 1);
    }
}

/*------------------------------------------------------ */
//-- 删除商品类型
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'remove')
{
    check_authz_json('goods_type_shuru');

    $id = intval($_GET['id']);

    $name = $exc->get_name($id);

    if ($exc->drop($id))
    {
        admin_log(addslashes($name), 'remove', 'goods_type_bj');

        $GLOBALS['db']->query("DELETE FROM " .$ecs->table('attr_bj'). " WHERE bid= " . $id);

        $url = 'goods_type_bj.php?act=query&' . str_replace('act=remove', '', $_SERVER['QUERY_STRING']);

        ecs_header("Location: $url\n");
        exit;
    }
    else
    {
        make_json_error($_LANG['remove_failed']);
    }
}

/**
 * 获得所有商品类型
 *
 * @access  public
 * @return  array
 */
function get_goodstypes()
{
    $result = get_filter();
    if ($result === false)
    {
        /* 分页大小 */
        $filter = array();

        /* 记录总数以及页数 */
        $sql = "SELECT COUNT(*) FROM ".$GLOBALS['ecs']->table('attr_bj');
        $filter['record_count'] = $GLOBALS['db']->getOne($sql);

        $filter = page_and_size($filter);

        /* 查询记录 */
        $sql = "SELECT t.* ".
               "FROM ". $GLOBALS['ecs']->table('attr_bj'). " AS t ".
               'LIMIT ' . $filter['start'] . ',' . $filter['page_size'];
        set_filter($filter, $sql);
    }
    else
    {
        $sql    = $result['sql'];
        $filter = $result['filter'];
    }

    $all = $GLOBALS['db']->getAll($sql);

  

    return array('type' => $all, 'filter' => $filter, 'page_count' => $filter['page_count'], 'record_count' => $filter['record_count']);
}

/**
 * 获得指定的商品类型的详情
 *
 * @param   integer     $cat_id 分类ID
 *
 * @return  array
 */
function get_goodstype_infos($cat_id)
{
    $sql = "SELECT * FROM " .$GLOBALS['ecs']->table('attr_bj'). " WHERE bid='$cat_id'";

    return $GLOBALS['db']->getRow($sql);
}

/**
 * 更新属性的分组
 *
 * @param   integer     $cat_id     商品类型ID
 * @param   integer     $old_group
 * @param   integer     $new_group
 *
 * @return  void
 */
function update_attribute_groups($cat_id, $old_group, $new_group)
{
    $sql = "UPDATE " . $GLOBALS['ecs']->table('attribute_shuru') .
            " SET attr_group='$new_group' WHERE cat_id='$cat_id' AND attr_group='$old_group'";
    $GLOBALS['db']->query($sql);
}

?>
