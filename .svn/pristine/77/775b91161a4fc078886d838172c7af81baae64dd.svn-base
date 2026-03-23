<?php

/**
 * ECSHOP 地区切换程序
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: liubo $
 * $Id: region.php 17217 2011-01-19 06:29:08Z liubo $
*/

define('IN_ECS', true);
define('INIT_NO_USERS', true);
define('INIT_NO_SMARTY', true);

require(dirname(__FILE__) . '/includes/init.php');
require(ROOT_PATH . 'includes/cls_json.php');

header('Content-type: text/html; charset=' . EC_CHARSET);
header("Access-Control-Allow-Origin: *");
$type   = !empty($_REQUEST['type'])   ? intval($_REQUEST['type'])   : 0;
$parent = !empty($_REQUEST['parent']) ? intval($_REQUEST['parent']) : 0;

$arr['regions'] = get_regions($type, $parent);
$arr['type']    = $type;
$arr['target']  = !empty($_REQUEST['target']) ? stripslashes(trim($_REQUEST['target'])) : '';
$arr['target']  = htmlspecialchars($arr['target']);

if($type==3 && $parent>0)//取城市 three的值 拿順豐的值
{
	$sql="select * from ".$ecs->table('shipping_sf')." where three_id = '".$parent."' and sf_name <> '順豐站' and sf_name <> '服務中心' ";
	
	$sf_list = $db->getAll($sql);
	$fds = '<input type="radio"  value=0 name="fsf" >自行填寫新點：<input type="text"   name="address1" id="address1" onBlur="changenr1()" ><br />';
	foreach ($sf_list as $key=>$value)
	{
		$fds .='<input type="radio"  value="'.$value['id'].'" name="fsf" >'.$value['sf_name'].' 點碼:'.$value['code'].' '.$value['address']
				.'<font style="color:red;">('.$value['businesshours'].') </font><br />'; 
	}
	if($fds=='')
	{
		$fds ='<input type="radio"  value=0 name="fsf" >自行填寫新點：<input type="text"   name="address1" id="address1" onBlur="changenr1()" ><br />';
	}
	$sql="select * from ".$ecs->table('shipping_sf')." where three_id = '".$parent."' and sf_name in('順豐站','服務中心')";
	
	$sf_lists = $db->getAll($sql);
	$ds = '<input type="radio"  value=0 name="sf" >自行填寫新點：<input type="text"   name="address2" id="address2" onBlur="changenr2()" ><br />';
	foreach ($sf_lists as $key=>$value)
	{
		$ds .='<input type="radio"  value="'.$value['id'].'" name="sf" >'.$value['sf_name'].' 點碼:'.$value['code'].' '.$value['address']
		.'<font style="color:red;">('.$value['businesshours'].') </font><br />';
	}
	if($ds=='')
	{
		$ds ='<input type="radio"  value=0 name="sf" >自行填寫新點：<input type="text"   name="address2" id="address2" onBlur="changenr2()" ><br />';
	}
	//------------------------------------------------jd--------------------//
	
	$sql="select * from ".$ecs->table('shipping_jd')." where three_id = '".$parent."'  and is_state=1  ";
       
	$jd_lists = $db->getAll($sql);
	$jdds = '<input type="radio"  value=0 name="jd" >自行填寫新點：<input type="text"   name="address4" id="address4" onBlur="changenr3()" ><br />';
	foreach ($jd_lists as $key=>$value)
	{
		$jdds .='<input type="radio"  value="'.$value['id'].'" name="jd" >'.$value['sf_name'].' 電話:'.$value['code'].' '.$value['address']
		.'<font style="color:red;">('.$value['businesshours'].') </font><br />';
	}
	if($jdds=='')
	{
		$jdds ='<input type="radio"  value=0 name="jd" >自行填寫新點：<input type="text"   name="address4" id="address4" onBlur="changenr3()" ><br />';
	}
	//------------------------------------------------jd--------------------//
	
	$arr['jdds'] = $jdds;
	$arr['fds'] = $fds;
	$arr['ds'] = $ds;
	
	$sql = "select * from ".$ecs->table('shipping_ebuy')." where three_id = '".$parent."'";
	
	$ebuy_lists = $db->getAll($sql);
	$ebuy = '';
	foreach ($ebuy_lists as $key=>$value)
	{
		$ebuy .='<input type="radio"  value="'.$value['id'].'" name="sf_ebuy" >'.$value['sf_name'].' 點碼:'.$value['code'].' '.$value['address']
		.'<font style="color:red;">('.$value['businesshours'].') </font><br />';
	}
	if($ebuy=='')
	{
		$ebuy ='該地區暫時無自取點';
	}
	$arr['ebuy'] = $ebuy;
	
	
}



if($type==1 && $parent==3410)//取澳门樂淘
{
	$sql = "select * from ".$ecs->table('shipping_letao');
	
	$letao_lists = $db->getAll($sql);
	$letao = '';
	foreach ($letao_lists as $key=>$value)
	{
		$letao .='<input type="radio"  value="'.$value['id'].'" name="sf_letao" >'.$value['sf_name'].' 點碼:'.$value['code'].' '.$value['address']
		.'<font style="color:red;">('.$value['businesshours'].') </font><br />';
	}
	if($letao=='')
	{
		$letao ='該地區暫時無自取點';
	}
	$arr['letao'] = $letao;
	
	
}


$json = new JSON;
echo $json->encode($arr);

?>