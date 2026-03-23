<?php

/**
 * ECSHOP 程序说明
 * ===========================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ==========================================================
 * $Author: liubo $
 * $Id: affiliate_dl.php 17217 2011-01-19 06:29:08Z liubo $
 */

define('IN_ECS', true);
require(dirname(__FILE__) . '/includes/init.php');

admin_priv('affiliate_dl');
$timestamp = time();


/*------------------------------------------------------ */
//-- 分成页
/*------------------------------------------------------ */
if ($_REQUEST['act'] == 'list')
{
    $logdb = get_affiliate_dl();
    $smarty->assign('full_page',  1);
    $smarty->assign('ur_here', $_LANG['affiliate_dl']);
	if(isset($separate_on))
    $smarty->assign('on', $separate_on);
    $smarty->assign('logdb',        $logdb['logdb']);
    $smarty->assign('filter',       $logdb['filter']);
    $smarty->assign('record_count', $logdb['record_count']);
    $smarty->assign('page_count',   $logdb['page_count']);

    assign_query_info();
    $smarty->display('affiliate_dl_list.htm');
}
/*------------------------------------------------------ */
//-- 分页
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'query')
{
    $logdb = get_affiliate_dl();
    $smarty->assign('logdb',        $logdb['logdb']);
    $smarty->assign('on', $separate_on);
    $smarty->assign('filter',       $logdb['filter']);
    $smarty->assign('record_count', $logdb['record_count']);
    $smarty->assign('page_count',   $logdb['page_count']);

    $sort_flag  = sort_flag($logdb['filter']);
    $smarty->assign($sort_flag['tag'], $sort_flag['img']);

    make_json_result($smarty->fetch('affiliate_dl_list.htm'), '', array('filter' => $logdb['filter'], 'page_count' => $logdb['page_count']));
}

/*
 * 查看奖金返利
 * */
elseif($_REQUEST['act'] == 'dl_info'){
    $order_id = intval($_REQUEST['order_id']);

    $sql = "select * from ".$GLOBALS['ecs']->table('dlfc_log')." where order_id=$order_id order by time asc";
    $list = $GLOBALS['db']->getAll($sql);
    $is_show = 0;
    foreach($list as $k=>$v){
        $list[$k]['time']= local_date('m-d H:i', $v['time']);
        $list[$k]['fa_time']= local_date('m-d H:i', $v['fa_time']);
        $list[$k]['code']= $GLOBALS['db']->getOne("select symbol_left from ".$GLOBALS['ecs']->table('currency')." where currencyid=".$v['huobi']);
        if($v['is_done'] == 0){
            $is_show +=1;
        }
    }
//var_dump($list);
    $smarty->assign('list',  $list);
    $smarty->assign('is_show',  $is_show);

    $smarty->assign('full_page',  1);
    $smarty->assign('order_sn',  $GLOBALS['db']->getOne("select order_sn from ".$GLOBALS['ecs']->table('order_info')." where order_id=$order_id"));
    assign_query_info();
    $smarty->assign('action_link',  array('text' => '返回列表', 'href'=>"affiliate_dl.php?act=list"));
    $smarty->display('affiliate_dl_info.htm');
}

/*
 * 发放奖金返利 按个人发放
 * */
elseif($_REQUEST['act'] == 'fa_user'){
    $ld_id = intval($_REQUEST['ld_id']);

    $sql=" select * from ".$GLOBALS['ecs']->table('dlfc_log')." where ld_id=".$ld_id;
    $ld=$GLOBALS['db']->getRow($sql);

    $h=huo_lu_currency1($ld['huobi'],2);


    $money = round($ld['money']*$h,2);

    if($ld['change_type']){
        $info = '訂單號'.$ld['order_number']."返利金額:HKD ".$money;
    }else{
        $info = '下級會員下訂單獎金金額:HKD '.$money;
    }

    /* 插入帐户变动记录 */
    $account_log = array(
        'user_id'       => $ld['user_id'],
        'user_money'    => $money,
        'frozen_money'  => 0,
        'rank_points'   => 0,
        'pay_points'    => 0,
        'change_time'   => gmtime(),
        'change_desc'   => $info,
        'change_type'   => ACT_OTHER
    );
    $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('account_log'), $account_log, 'INSERT');

    /* 更新用户信息 */
    $sql = "UPDATE " . $GLOBALS['ecs']->table('users') .
        " SET dlfcmoney = dlfcmoney + ('$money')" .
        " WHERE user_id = '$ld[user_id]' LIMIT 1";

    $GLOBALS['db']->query($sql);

    $sql = "update ".$GLOBALS['ecs']->table('dlfc_log')." set is_done=1,fa_time=".gmtime()." where ld_id=".$ld_id;
    $GLOBALS['db']->query($sql);

    ecs_header("Location: affiliate_dl.php?act=dl_info&order_id=".$ld['order_id']);
}

/*
 * 发放奖金返利 按訂單发放
 * */
elseif($_REQUEST['act'] == 'fa_order'){
    $order_id = intval($_REQUEST['order_id']);
    $list = put_affiliate_dl($order_id);

    foreach($list as $k=>$v){
        if($v['change_type']){
            $info = '訂單號'.$v['order_sn']."返利金額:HKD ".$v['money'];
        }else{
            $info = '下級會員下訂單獎金金額:HKD '.$v['money'];
        }

        /* 插入帐户变动记录 */
        $account_log = array(
            'user_id'       => $k,
            'user_money'    => $v['money'],
            'frozen_money'  => 0,
            'rank_points'   => 0,
            'pay_points'    => 0,
            'change_time'   => gmtime(),
            'change_desc'   => $info,
            'change_type'   => ACT_OTHER
        );
        $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('account_log'), $account_log, 'INSERT');

        /* 更新用户信息 */
        $sql = "UPDATE " . $GLOBALS['ecs']->table('users') .
            " SET dlfcmoney = dlfcmoney + ('".$v['money']."')" .
            " WHERE user_id = '$k' LIMIT 1";

        $GLOBALS['db']->query($sql);
    }

    $sql = "update ".$GLOBALS['ecs']->table('dlfc_log')." set is_done=1,fa_time=".gmtime()." where order_id=".$order_id;
    $GLOBALS['db']->query($sql);

    ecs_header("Location: affiliate_dl.php?act=list");
}

/*
    取消分成，不再能对该订单进行分成
*/
elseif ($_REQUEST['act'] == 'del')
{
    $oid = (int)$_REQUEST['oid'];
    $stat = $db->getOne("SELECT is_separate FROM " . $GLOBALS['ecs']->table('order_info') . " WHERE order_id = '$oid'");
    if (empty($stat))
    {
        $sql = "UPDATE " . $GLOBALS['ecs']->table('order_info') .
               " SET is_separate = 2" .
               " WHERE order_id = '$oid'";
        $db->query($sql);
    }
    $links[] = array('text' => $_LANG['affiliate_dl'], 'href' => 'affiliate_dl.php?act=list');
    sys_msg($_LANG['edit_ok'], 0 ,$links);
}
/*
    撤销某次分成，将已分成的收回来
*/
elseif ($_REQUEST['act'] == 'rollback')
{
    $logid = (int)$_REQUEST['logid'];
    $stat = $db->getRow("SELECT * FROM " . $GLOBALS['ecs']->table('affiliate_log') . " WHERE log_id = '$logid'");
    if (!empty($stat))
    {
        if($stat['separate_type'] == 1)
        {
            //推荐订单分成
            $flag = -2;
        }
        else
        {
            //推荐注册分成
            $flag = -1;
        }
        log_account_change($stat['user_id'], -$stat['money'], 0, -$stat['point'], 0, $_LANG['loginfo']['cancel']);
        $sql = "UPDATE " . $GLOBALS['ecs']->table('affiliate_log') .
               " SET separate_type = '$flag'" .
               " WHERE log_id = '$logid'";
        $db->query($sql);
    }
    $links[] = array('text' => $_LANG['affiliate_dl'], 'href' => 'affiliate_dl.php?act=list');
    sys_msg($_LANG['edit_ok'], 0 ,$links);
}
/*
    分成
*/
elseif ($_REQUEST['act'] == 'separate')
{
    include_once(ROOT_PATH . 'includes/lib_order.php');
  

    $oid = (int)$_REQUEST['oid'];

    $row = $db->getRow("SELECT o.order_sn, o.is_separate, (o.goods_amount - o.discount) AS goods_amount, o.user_id, o.parent_id, u.user_name,u.user_rank FROM " . $GLOBALS['ecs']->table('order_info') . " o".
                    " LEFT JOIN " . $GLOBALS['ecs']->table('users') . " u ON o.user_id = u.user_id".
            " WHERE order_id = '$oid'");


    //根据订单用户ID查询上一级用户等级 看用online还是vip分成
    $sql = "SELECT user_rank FROM ".$GLOBALS['ecs']->table('users')." where user_id=".$row['parent_id'];
    $user_rank = $db->getOne($sql);
    $sql = "SELECT rank_vip FROM ".$GLOBALS['ecs']->table('users')." where user_id=".$row['parent_id'];
    $rank_vip = $db->getOne($sql);
    if(!empty($rank_vip)){
        $user_rank = 2;
    }
    $source_c = '用戶等級ID:'.$user_rank;

    $sql="select * from ".$GLOBALS['ecs']->table('shop_config')." where user_rankid =".$user_rank;
    $co = $GLOBALS['db']->getRow($sql);
    $affiliate = unserialize($GLOBALS['_CFG'][$co['code']]); // 配置

    if(empty($affiliate['on'])){
        $links[] = array('text' => $_LANG['affiliate_dl'], 'href' => 'affiliate_dl.php?act=list');
        sys_msg('該用戶等級分成已關閉', 0 ,$links);
        exit;
    }

    empty($affiliate) && $affiliate = array();
    
    $separate_by = $affiliate['config']['separate_by'];
    
    $order_sn = $row['order_sn'];

    if (empty($row['is_separate']))
    {
        $affiliate['config']['level_point_all'] = (float)$affiliate['config']['level_point_all'];
        $affiliate['config']['level_money_all'] = (float)$affiliate['config']['level_money_all'];
        if ($affiliate['config']['level_point_all'])
        {
            $affiliate['config']['level_point_all'] /= 100;
        }
        if ($affiliate['config']['level_money_all'])
        {
            $affiliate['config']['level_money_all'] /= 100;
        }
        $money = round($affiliate['config']['level_money_all'] * $row['goods_amount'],2);
        $integral = integral_to_give(array('order_id' => $oid, 'extension_code' => ''));
        $point = round($affiliate['config']['level_point_all'] * intval($integral['rank_points']), 0);

        //long分成汇率计算
        $sql = "select c.code from ".$GLOBALS['ecs']->table('users')." as u, ".$GLOBALS['ecs']->table('area')." as a, ".$GLOBALS['ecs']->table('currency')." as c where u.areaid = a.areaid
        and a.currencyid = c.currencyid and u.user_id = ".$row['user_id'];

        $user_code = $GLOBALS['db']->getOne($sql);

        $sql = "select c.code from ".$GLOBALS['ecs']->table('users')." as u, ".$GLOBALS['ecs']->table('area')." as a, ".$GLOBALS['ecs']->table('currency')." as c where u.areaid = a.areaid
        and a.currencyid = c.currencyid and u.user_id = ".$row['parent_id'];
        $parent_code = $GLOBALS['db']->getOne($sql);

        if($user_code != $parent_code){
            $user_ra = $GLOBALS['db']->getOne("select rate from ".$GLOBALS['ecs']->table('currencies')." where code = '".$user_code."' and currency_id is null");
            $parent_ra = $GLOBALS['db']->getOne("select rate from ".$GLOBALS['ecs']->table('currencies')." where code = '".$parent_code."' and currency_id is null");

            $money =  round($money/$user_ra*$parent_ra,2);
        }

        if(empty($separate_by))
        {
            //推荐注册分成
            $num = count($affiliate['item']);
            for ($i=0; $i < $num; $i++)
            {
                $affiliate['item'][$i]['level_point'] = (float)$affiliate['item'][$i]['level_point'];
                $affiliate['item'][$i]['level_money'] = (float)$affiliate['item'][$i]['level_money'];
                if ($affiliate['item'][$i]['level_point'])
                {
                    $affiliate['item'][$i]['level_point'] /= 100;
                }
                if ($affiliate['item'][$i]['level_money'])
                {
                    $affiliate['item'][$i]['level_money'] /= 100;
                }
                $setmoney = round($money * $affiliate['item'][$i]['level_money'], 2);
                $setpoint = round($point * $affiliate['item'][$i]['level_point'], 0);
                $rew = $db->getRow("SELECT o.parent_id as user_id,u.user_name FROM " . $GLOBALS['ecs']->table('users') . " o" .
                        " LEFT JOIN" . $GLOBALS['ecs']->table('users') . " u ON o.parent_id = u.user_id".
                        " WHERE o.user_id = '$row[user_id]'"
                    );
                $up_uid = $rew['user_id'];
                if (empty($up_uid) || empty($rew['user_name']))
                {
                    break;
                }
                else
                {
                    $info = sprintf($_LANG['separate_info'], $order_sn, $setmoney, $setpoint);
                    log_account_change($up_uid, $setmoney, 0, $setpoint, 0, $info);
                    write_affiliate_log($oid, $up_uid, $rew['user_name'], $setmoney, $setpoint, $separate_by);
                }
            }
        }
        else
        {
            //推荐订单分成
            $rew = $db->getRow("SELECT o.parent_id, u.user_name FROM " . $GLOBALS['ecs']->table('order_info') . " o" .
                    " LEFT JOIN" . $GLOBALS['ecs']->table('users') . " u ON o.parent_id = u.user_id".
                    " WHERE o.order_id = '$oid'"
                );
            $up_uid = $rew['parent_id'];
            if(!empty($up_uid) && $up_uid > 0)
            {
                $info = sprintf($_LANG['separate_info'], $order_sn, $money, $point);
                log_account_change($up_uid, $money, 0, $point, 0, $info);
                write_affiliate_log($oid, $up_uid, $rew['user_name'], $money, $point, $separate_by,$source_c);
            }
            else
            {
                $links[] = array('text' => $_LANG['affiliate_dl'], 'href' => 'affiliate_dl.php?act=list');
                sys_msg($_LANG['edit_fail'], 1 ,$links);
            }
        }
        $sql = "UPDATE " . $GLOBALS['ecs']->table('order_info') .
               " SET is_separate = 1" .
               " WHERE order_id = '$oid'";
        $db->query($sql);
    }
    $links[] = array('text' => $_LANG['affiliate_dl'], 'href' => 'affiliate_dl.php?act=list');
    sys_msg($_LANG['edit_ok'], 0 ,$links);
}
function get_affiliate_dl()
{

    $sqladd = '';
    if (isset($_REQUEST['order_id']))
    {
        $sqladd .= ' AND d.order_id = ' . $_REQUEST['order_id'];
        $filter['order_id'] = $_REQUEST['order_id'];
    }
    if (isset($_REQUEST['order_sn']))
    {
        $sqladd .= ' AND d.order_number LIKE \'%' . trim($_REQUEST['order_sn']) . '%\'';
        $filter['order_sn'] = $_REQUEST['order_sn'];
    }
    if (isset($_REQUEST['user_id']))
    {
        $sqladd .= ' AND d.user_id = ' . $_REQUEST['user_id'];
        $filter['user_id'] = $_REQUEST['user_id'];
    }

    $sql = "select * from ".$GLOBALS['ecs']->table('dlfc_log')." as d where 1=1 $sqladd GROUP BY order_id";
    $c = $GLOBALS['db']->getAll($sql);

    $filter['record_count'] = count($c);

    $logdb = array();
    /* 分页大小 */
    $filter = page_and_size($filter);

    $sql = "select o.*,d.source_c from ".$GLOBALS['ecs']->table('dlfc_log')." as d,".$GLOBALS['ecs']->table('order_info')." as o  where d.order_id=o.order_id and d.separate_type=0 $sqladd group by d.order_id order by d.order_id desc limit ". $filter['start'] . ",$filter[page_size] ";



    $query = $GLOBALS['db']->query($sql);

    while ($rt = $GLOBALS['db']->fetch_array($query))
    {
        $rt['order_time'] = local_date('m-d H:i', $rt['shipping_time']);
        $sql = "select count(*) from ".$GLOBALS['ecs']->table('dlfc_log')." where is_done=0 and order_id=".$rt['order_id'];
        $is_count = $GLOBALS['db']->getOne($sql);
        if($is_count){
            $rt['is_show']=1;
            $sql = "select count(*) from ".$GLOBALS['ecs']->table('dlfc_log')." where order_id=".$rt['order_id'];
            $count = $GLOBALS['db']->getOne($sql);
            if($is_count == $count){
                $rt['stats']=0;
            }else{
                $rt['stats']=1;
            }
        }else{
            $rt['is_show']=0;
            $rt['stats']=2;
        }

        $logdb[] = $rt;
    }
    $arr = array('logdb' => $logdb, 'filter' => $filter, 'page_count' => $filter['page_count'], 'record_count' => $filter['record_count']);
	
    return $arr;
}

/*
 * 訂單发放奖金返利
 * */
function put_affiliate_dl($order_id){
    $sql = "select * from ".$GLOBALS['ecs']->table('dlfc_log')." where is_done=0 and order_id=$order_id";
    $list = $GLOBALS['db']->getAll($sql);

    $money_list = array();

    foreach($list as $v){
        $h=huo_lu_currency1($v['huobi'],2);

        $money = round($v['money']*$h,2);

        $arr['money']=$money;

        $money_list[$v['user_id']]['list'][]=$arr;
        $money_list[$v['user_id']]['change_type'] =$v['change_type'];
    }

    $lists = array();

    foreach($money_list as $k=>$v){
        $m=0;
        foreach($v['list'] as $vk){
            $m +=$vk['money'];
        }
        $lists[$k]['money'] = $m;
        $lists[$k]['change_type'] = $v['change_type'];
        $lists[$k]['order_sn'] = $list['order_number'];
    }

    return $lists;

}
?>