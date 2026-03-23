<?php

/**
 * ECSHOP 获取商品信息
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: liubo $
 * $Id: goods.php 17217 2011-01-19 06:29:08Z liubo $
 */


define('IN_ECS', true);

require('./init.php');
require_once(ROOT_PATH . 'includes/cls_json.php');
$type = $_REQUEST['type'];
$json = new JSON;
$results = array('result'=>'true','data'=>'');
if($type=='rate')
{
$sql = "SELECT * FROM ".$ecs->table('area_exchange_rate')." WHERE enabled=1 ";
$area_exchange_rate_list =  $db->getAll($sql);

$results = array('result'=>'true','data'=>$area_exchange_rate_list);

}else if($type=='area')
{
	$state = $_REQUEST['state'];
	$area_rate_id = $_REQUEST['area_rate_id'];
	if($state=='1')
	{
		
		$sql = "select * from ".$GLOBALS['ecs']->table('area')." where AreaExchangeRateId = ".$area_rate_id."  and state=1    ";
		$area_list = $db->getAll($sql);
	}else 
	{
		$sql = "select * from ".$GLOBALS['ecs']->table('area')." where AreaExchangeRateId = ".$area_rate_id."     ";
		$area_list = $db->getAll($sql);
	}
	$results = array('result'=>'true','data'=>$area_list);
}
elseif($type=='video'){

	$sql = 'SELECT * FROM ' . $GLOBALS['ecs']->table("ad") . " WHERE position_id = 2 and ".gmtime()." >= start_time and ".gmtime()." <= end_time and rate_areaid like '%".$_SESSION['area_rate_id']."%' order by end_time desc  ";
	$wlad = $GLOBALS['db']->getAll($sql);

	$re['wald'] = $wlad;

	if(!empty($_REQUEST['goods_id'])){
		$sql = "SELECT * FROM ".$GLOBALS['ecs']->table('goods_video')." WHERE goods_id=".$_REQUEST['goods_id']." order by order_by";
		$goods_video = $GLOBALS['db']->getAll($sql);
		$re['goods_video'] = $goods_video;
	}
	$results = array('result'=>'true','data'=>$re);
}


exit(json_encode($results));

?>