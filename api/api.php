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

require_once(ROOT_PATH . 'includes/lib_common.php');
if(isset($_REQUEST['goods_id'])) {
    $id = $_REQUEST['goods_id'];
    $list = explode('_', $id);
//file_put_contents("log.txt",$id."\r\n",FILE_APPEND);
    foreach ($list as $v) {
        online_goods($v);
    }
}

if(isset($_REQUEST['code'])) {
	
	
	
    $code = $_REQUEST['code'];
    $type =  empty($_REQUEST['type']) ? 0 :$_REQUEST['type'];//0为sn  1为 id
    
	
		
	//$file = fopen("log.txt","w");
//fwrite($file,"code:".$code.'  type: '.$type);
//fclose($file);
	
	
    if($type==0)
    {
	    $listss = explode('_', $code);
	    foreach ($listss as $v) {
	        $sql = "select goods_id, product_sn_code from ".$GLOBALS['ecs']->table('products')." where product_sn='".$v."'";
	        $c = $GLOBALS['db']->getRow($sql);
	        online_goods($c['goods_id']);
	        set_sale($c['product_sn_code']);
	    }
    }else 
    {
    	
    	$listss = explode('_', $code);
    	foreach ($listss as $v) {
    		if($v!=0&&$v!='')
    		{
	    		$sql = "select goods_id, product_sn_code from ".$GLOBALS['ecs']->table('products')." where product_id='".$v."'";
	    		$c = $GLOBALS['db']->getRow($sql);
	    		online_goods($c['goods_id']);
	    		set_sale($c['product_sn_code']);
    		}
    	}
    	
    }
}
$rest = true;

exit(json_encode($rest));
?>