<?php

/**
 * 多货币管理接收文件
 * ============================================================================
 * 版权所有 2005-2010 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 */

//******** 多货币转换Bof roc 20110127****************************//

$currency_code = @$_GET['currency_code'];
$default_currency_code = $GLOBALS['db']->GetOne("SELECT code FROM " .$GLOBALS['ecs']->table('currencies') . " WHERE default_currency = 1");

if(!empty($currency_code))
{
	//clear_all_files();//清除缓存
	
	//判断传递的货币名称是否存在 不存在则返回默认货币
	$currency_code_exist = $GLOBALS['db']->GetOne("SELECT code FROM " .$GLOBALS['ecs']->table('currencies') . " WHERE code = '$currency_code'");
	
	if(!empty($currency_code_exist))
	{
		$_SESSION['currency_code'] = $currency_code;
	}else
	{
		$_SESSION['currency_code'] = $default_currency_code;
	}
}

if(empty($_SESSION['currency_code']))
{
	$_SESSION['currency_code'] = $default_currency_code;
}

$currencies_res = array();
$currencies_res = $db->getAll("SELECT * FROM " . $ecs->table('currencies') . " WHERE area_exchange_rate_id=0 ORDER BY currencies_id");
$smarty->assign('currencies_list',   $currencies_res);// 获取货币列表
$smarty->assign('now_currency_code', $_SESSION['currency_code']);// 获取当前的货币形式 在模板处可以作为还原的条件

//******** 多货币转换Eof ***************************************//
if (empty($_SESSION['user_id'])){
	
    $rate_id = @$_GET['rate_id'];
    
    if(!empty($rate_id)){
    	$sql="select symbol_left from ".$ecs->table('currencies')." where default_currency = 1 and area_exchange_rate_id = ".$rate_id;
    	$symbol= $db->getOne($sql);
        $_SESSION['area_rate_id']=$rate_id;
        $_SESSION['area_rate_code']= $symbol;
        $_SESSION['area_rate_id_user']=$rate_id;
        $_SESSION['area_rate_code_user']= $symbol;
    }
}

?>