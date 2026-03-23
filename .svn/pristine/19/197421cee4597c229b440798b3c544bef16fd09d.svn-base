<?php

/**
 * ECSHOP 超值礼包管理程序
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: liubo $
 * $Id: package.php 17217 2011-01-19 06:29:08Z liubo $
*/

define('IN_ECS', true);

require(dirname(__FILE__) . '/includes/init.php');
require_once(ROOT_PATH . '/' . ADMIN_PATH . '/includes/lib_goods.php');
include_once(ROOT_PATH . 'includes/cls_image.php');
$image = new cls_image($_CFG['bgcolor']);
$exc = new exchange($ecs->table("goods_activity"), $db, 'act_id', 'act_name');

if ($_REQUEST['act'] == 'list')
{
    //goods_pdf('cat_6_1','cat6_0.txt',1);die();
    $smarty->assign('ur_here',      '客戶資料收集');
   // $smarty->assign('action_link',  array('text' => '添加pdf', 'href'=>'pdf.php?act=add'));

    $sql="select * from ".$GLOBALS['ecs']->table('questionnaire');
    $list = $GLOBALS['db']->getAll($sql);
    foreach($list as $k=>$v){
        $list[$k]['confirm_time'] = date("Y-m-d h:i:s",$v['confirm_time']);
    }

    $smarty->assign('rate_list',   $list);

    $smarty->assign('full_page',    1);
    assign_query_info();
    $smarty->display('questionnaire_list.htm');
}
/*------------------------------------------------------ */
//-- 修改查看状态
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'toggle_is_look')
{
    $id       = intval($_POST['id']);
    $is_look        = intval($_POST['val']);

    $sql = "update ".$GLOBALS['ecs']->table('questionnaire')." set is_look=$is_look where id=$id";

    if ($GLOBALS['db']->query($sql))
    {
        clear_cache_files();
        make_json_result($is_look);
    }
}



?>