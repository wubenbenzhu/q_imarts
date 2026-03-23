<?php

/**
 * ECSHOP 管理中心快遞賬號管理
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: liubo $
 * $Id: agency.php 17217 2011-01-19 06:29:08Z liubo $
 */

define('IN_ECS', true);

require(dirname(__FILE__) . '/includes/init.php');

/* act操作项的初始化 */
if (empty($_REQUEST['act']))
{
    $_REQUEST['act'] = 'list';
}
else
{
    $_REQUEST['act'] = trim($_REQUEST['act']);
}

/*------------------------------------------------------ */
//-- 快遞列表
/*------------------------------------------------------ */
if ($_REQUEST['act'] == 'list')
{
    /* 检查权限 */
    admin_priv('admin_manage');

    $smarty->assign('ur_here',      "快遞賬號列表");
    $smarty->assign('action_link2',  array('text' => "添加賬號", 'href' => 'express_account.php?act=add'));
    $smarty->assign('action_link',array('href' => 'express_account.php?act=log_list', 'text' => '查看日志記錄'));
    $smarty->assign('full_page',    1);

    $express_list = get_expresslist();
	if(isset($express_list['express']))
    $smarty->assign('express_list',  $express_list['express']);
	if(isset($express_list['filter']))
    $smarty->assign('filter',       $express_list['filter']);
	if(isset($express_list['record_count']))
    $smarty->assign('record_count', $express_list['record_count']);
	if(isset($express_list['page_count']))
    $smarty->assign('page_count',   $express_list['page_count']);

    /* 排序标记 */
	if(isset($express_list['filter']))
	{
		$sort_flag  = sort_flag($express_list['filter']);
		$smarty->assign($sort_flag['tag'], $sort_flag['img']);
	}
    assign_query_info();
    $smarty->display('express_account_list.htm');
}
elseif($_REQUEST['act'] == 'edit'){

    $smarty->assign('ur_here',      "快遞修改");
    $smarty->assign('action_link',  array('text' => "返回列表", 'href' => 'express_account.php?act=list'));

    $sql="select * from ".$GLOBALS['ecs']->table('express_account')." where express_id =".$_REQUEST['id'];

    $express = $GLOBALS['db']->getRow($sql);

    $smarty->assign('express',   $express);
    $smarty->assign('type',   'update');
    $smarty->assign('action',   $_REQUEST['act']);

    assign_query_info();
    $smarty->display('express_account_info.htm');
}
elseif($_REQUEST['act'] == 'update'){

    $add_date = intval($_REQUEST['price']);

    $sql = "update ".$GLOBALS['ecs']->table('express_account')." set express_name = '".$_REQUEST['express_name']."', balance = balance+".$add_date." where express_id =".$_REQUEST['id'];

    if($GLOBALS['db']->query($sql)){
        /* 提示信息 */
        $link[] = array('text' =>"返回列表", 'href' => 'express_account.php?act=list');
        sys_msg("更新成功", 0, $link);
    }else{
        /* 提示信息 */
        $link[] = array('text' =>"返回", 'href' => 'express_account.php?act=edit&id='.$_REQUEST['id']);
        sys_msg("更新失敗", 0, $link);
    }
}
elseif($_REQUEST['act'] == 'add'){
    $smarty->assign('ur_here',      "快遞添加");
    $smarty->assign('action_link',  array('text' => "返回列表", 'href' => 'express_account.php?act=list'));

    $express=array('balance'=>0);

    $smarty->assign('express',   $express);
    $smarty->assign('type',   'insert');
    $smarty->assign('action',   $_REQUEST['act']);

    assign_query_info();
    $smarty->display('express_account_info.htm');
}
elseif($_REQUEST['act'] == 'insert'){
    $add_date = intval($_REQUEST['price']);

    $sql="insert into ".$GLOBALS['ecs']->table('express_account')." (balance, express_name) values ( '".$add_date."', '".$_REQUEST['express_name']."')";

    if($GLOBALS['db']->query($sql)){
        /* 提示信息 */
        $link[] = array('text' =>"返回列表", 'href' => 'express_account.php?act=list');
        sys_msg("添加成功", 0, $link);
    }else{
        /* 提示信息 */
        $link[] = array('text' =>"返回", 'href' => 'express_account.php?act=add');
        sys_msg("添加失敗", 0, $link);
    }

}


/*------------------------------------------------------ */
//-- 獲取快遞列表
/*------------------------------------------------------ */
function get_expresslist(){
    $result = get_filter();
    if ($result === false)
    {
        /* 初始化分页参数 */
        $filter = array();
        $filter['sort_by']    = empty($_REQUEST['sort_by']) ? 'express_id' : trim($_REQUEST['sort_by']);
        $filter['sort_order'] = empty($_REQUEST['sort_order']) ? 'DESC' : trim($_REQUEST['sort_order']);

        /* 查询记录 */
        $sql = "SELECT * FROM " . $GLOBALS['ecs']->table('express_account') . " ORDER BY $filter[sort_by] $filter[sort_order]";

        set_filter($filter, $sql);
    }
    else
    {
        $sql    = $result['sql'];
    }
    $res = $GLOBALS['db']->getAll($sql);

    return array('express' => $res);
}