<?php 
// facebook 登录

if (defined('WEBSITE') || defined('GETINFO'))
{
	global $_LANG;
	$_LANG['help']['APP_KEY'] = '在 Facebook https://developers.facebook.com 此處申請的 APP ID';
	$_LANG['help']['APP_SECRET'] = '在Facebook中申請的 KEY';
	
	$_LANG['APP_KEY'] = 'APP ID';
	$_LANG['APP_SECRET'] = 'KEY';
	
	$i = isset($web) ? count($web) : 0;
	// 类名
	$web[$i]['name'] = 'Facebook';
	// 文件名，不包含后缀
	$web[$i]['type'] = 'facebook';
	
	$web[$i]['className'] = 'facebook';
	
	// 作者信息
	$web[$i]['author'] = 'sam';
	
	// 作者QQ
	$web[$i]['qq'] = '1255811913';
	
	// 作者邮箱
	$web[$i]['email'] = '1255811913@qq.com';
	
	// 申请网址
	$web[$i]['website'] = 'https://developers.facebook.com';
	
	// 版本号
	$web[$i]['version'] = '1.0v';
	
	// 更新日期
	$web[$i]['date']  = '2013-8-28';
	
	// 配置信息
	$web[$i]['config'] = array(
		array('type'=>'text' , 'name'=>'APP_KEY', 'value'=>''),
		array('type'=>'text' , 'name' => 'APP_SECRET' , 'value' => ''),
	);
}


if (!defined('WEBSITE'))
{
	include_once(dirname(__FILE__).'/fb/facebook.php');
}
?>