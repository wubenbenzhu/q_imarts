<?php

/**
 * ECSHOP 用户中心
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: liubo $
 * $Id: user.php 16643 2009-09-08 07:02:13Z liubo $
*/

define('IN_ECS', true);
define('ECS_ADMIN', true);
require(dirname(__FILE__) . '/includes/init.php');
require_once(ROOT_PATH . 'includes/lib_order.php');

/* 载入语言文件 */
require_once(ROOT_PATH . 'languages/' .$_CFG['lang']. '/user.php');
$user_id = 0;
if ($_SESSION['user_id'] > 0)
{
    $user_id = $_SESSION['user_id'];
	$smarty->assign('user_name', $_SESSION['user_name']);
}
$action  = isset($_REQUEST['act']) ? trim($_REQUEST['act']) : 'default';
$smarty->assign('categories',      get_categories_tree()); // 分类栿
$smarty->assign('keywords_list',  get_kwd_list()); //搜素的关键字列表




// 不需要登录的操作或自己验证是否登录（如ajax处理）的act
$not_login_arr =
array('login','logindl','is_tel_address','act_login','act_logindl','register','register_xj','registerdlnew','act_register','user_bonus','act_edit_password','get_password','send_pwd_email','password', 'signin','is_tel','user_bonus','receive_bonus',
    'add_tag', 'collect', 'return_to_cart', 'logout', 'email_list', 'validate_email', 'send_hash_mail', 'order_query', 'is_registered','register_new','check_name','check_email1','face_user_new','is_tel_new','chuange_mobile_pass','chuange_mobile_code',
    'check_email','clear_history','qpassword_name', 'get_passwd_question', 'check_answer', 'fboath' , 'fboath_login', 'face_user', 'get_user_vip', 'oath' , 'oath_login', 'other_login','vip_mobile','chuange_mobile','chuange_mobile2','user_bonus_wx');

/* 显示页面的action列表 */
$ui_arr = array('register','register_xj','is_tel_address', 'login','logindl', 'profile','user_message', 'registerdlnew','user_bonus','order_listdl','order_listfl','order_list', 'order_detail', 'address_list','set_default_address', 'collection_list','user_bonus_wx',
'message_list', 'tag_list', 'get_password', 'reset_password', 'booking_list', 'add_booking', 'account_raply','user_bonus',
'account_deposit', 'account_log', 'dlfc_log','account_detail', 'act_account', 'pay', 'default', 'bonus', 'group_buy', 'group_buy_detail',
'affiliate', 'comment_list','validate_email','track_packages', 'transform_points','qpassword_name', 'get_passwd_question', 'check_answer','refund_list','refund_goods','refund');

/* 未登录处理 */
if (empty($_SESSION['user_id']))
{
    if (!in_array($action, $not_login_arr))
    {
        if (in_array($action, $ui_arr))
        {
            if (!empty($_SERVER['QUERY_STRING']))
            {
                $back_act = 'user.php?' . strip_tags($_SERVER['QUERY_STRING']);
            }
            $action = 'login';
        }
        else
        {
            //未登录提交数据。非正常途径提交数据！
            die($_LANG['require_login']);
        }
    }
}

//首页邮件订阅ajax操做和验证操作
if ($action =='email_list')
{
	
	$job = $_GET['job'];

	if($job == 'add' || $job == 'del')
	{
		if(isset($_SESSION['last_email_query']))
		{
			if(time() - $_SESSION['last_email_query'] <= 30)
			{
				die($_LANG['order_query_toofast']);
			}
		}
		$_SESSION['last_email_query'] = time();
	}

	$email = trim($_GET['email']);
	$email = htmlspecialchars($email);

	if (!is_email($email))
	{
		$info = sprintf($_LANG['email_invalid'], $email);
		die($info);
	}
	$ck = $db->getRow("SELECT * FROM " . $ecs->table('email_list') . " WHERE email = '$email'");
	if ($job == 'add')
	{
		if (empty($ck))
		{
			$hash = substr(md5(time()), 1, 10);
			$rate_id= 4;
			$sql = "INSERT INTO " . $ecs->table('email_list') . " (email, stat, hash,rate_id) VALUES ('$email', 0, '$hash',$rate_id)";
			$db->query($sql);
			$info = $_LANG['email_check'];
			$url = $ecs->url() . "user.php?act=email_list&job=add_check&hash=$hash&email=$email";
			send_mail('', $email, $_LANG['check_mail'], sprintf($_LANG['check_mail_content'], $email, $_CFG['shop_name'], $url, $url, $_CFG['shop_name'], local_date('Y-m-d')), 1,$rate_id);
		}
		elseif ($ck['stat'] == 1)
		{
			$info = sprintf($_LANG['email_alreadyin_list'], $email);
		}
		else
		{
			$hash = substr(md5(time()),1 , 10);
			$sql = "UPDATE " . $ecs->table('email_list') . "SET hash = '$hash' WHERE email = '$email'";
			$db->query($sql);
			$info = $_LANG['email_re_check'];
			$url = $ecs->url() . "user.php?act=email_list&job=add_check&hash=$hash&email=$email";
			send_mail('', $email, $_LANG['check_mail'], sprintf($_LANG['check_mail_content'], $email, $_CFG['shop_name'], $url, $url, $_CFG['shop_name'], local_date('Y-m-d')), 1);
		}
		die($info);
	}
	elseif ($job == 'del')
	{
		if (empty($ck))
		{
			$info = sprintf($_LANG['email_notin_list'], $email);
		}
		elseif ($ck['stat'] == 1)
		{
			$hash = substr(md5(time()),1,10);
			$sql = "UPDATE " . $ecs->table('email_list') . "SET hash = '$hash' WHERE email = '$email'";
			$db->query($sql);
			$info = $_LANG['email_check'];
			$url = $ecs->url() . "user.php?act=email_list&job=del_check&hash=$hash&email=$email";
			send_mail('', $email, $_LANG['check_mail'], sprintf($_LANG['check_mail_content'], $email, $_CFG['shop_name'], $url, $url, $_CFG['shop_name'], local_date('Y-m-d')), 1);
		}
		else
		{
			$info = $_LANG['email_not_alive'];
		}
		die($info);
	}
	elseif ($job == 'add_check')
	{
		if (empty($ck))
		{
			$info = sprintf($_LANG['email_notin_list'], $email);
		}
		elseif ($ck['stat'] == 1)
		{
			$info = $_LANG['email_checked'];
		}
		else
		{
			if ($_GET['hash'] == $ck['hash'])
			{
				$sql = "UPDATE " . $ecs->table('email_list') . "SET stat = 1 WHERE email = '$email'";
				$db->query($sql);
				$info = $_LANG['email_checked'];
			}
			else
			{
				$info = $_LANG['hash_wrong'];
			}
		}
		show_message($info, $_LANG['back_home_lnk'], 'index.php');
	}
	elseif ($job == 'del_check')
	{
		if (empty($ck))
		{
			$info = sprintf($_LANG['email_invalid'], $email);
		}
		elseif ($ck['stat'] == 1)
		{
			if ($_GET['hash'] == $ck['hash'])
			{
				$sql = "DELETE FROM " . $ecs->table('email_list') . "WHERE email = '$email'";
				$db->query($sql);
				$info = $_LANG['email_canceled'];
			}
			else
			{
				$info = $_LANG['hash_wrong'];
			}
		}
		else
		{
			$info = $_LANG['email_not_alive'];
		}
		show_message($info, $_LANG['back_home_lnk'], 'index.php');
	}
}
if($action == 'user_bonus_wx'){


	
	$id = empty($_REQUEST['id']) ? 16 : intval($_REQUEST['id']);
	$sql = "select * from ".$GLOBALS['ecs']->table('bonus_type')." where type_id=$id";
	$info = $GLOBALS['db']->getRow($sql);

	$info['is_show'] = 0;

	$time = time();

	if(intval($info['send_start_date']) > $time){
		$info['is_show'] = 1;
	}
	if($info['send_end_date'] < $time){
		$info['is_show'] = 2;
	}

	$smarty->assign('bonus', $info);

	$smarty->display('bonus_wx.html');

}
if($action == 'user_bonus'){



	$id = empty($_REQUEST['id']) ? 17 : intval($_REQUEST['id']);
	$sql = "select * from ".$GLOBALS['ecs']->table('bonus_type')." where type_id=$id";
	$info = $GLOBALS['db']->getRow($sql);

	$info['is_show'] = 0;

	$time = time();

	if(intval($info['send_start_date']) > $time){
		$info['is_show'] = 1;
	}
	if($info['send_end_date'] < $time){
		$info['is_show'] = 2;
	}

	$smarty->assign('bonus', $info);

	$smarty->display('bonus_wx.html');

}
/* 如果是显示页面，对页面进行相应赋值 */
if (in_array($action, $ui_arr))
{
    $smarty->assign('action',     $action);
    $smarty->assign('lang',       $_LANG);
}

/* 用户登录界面 */
if ($action == 'login')
{
    assign_template();
    if (empty($back_act))
    {
        if (empty($back_act) && isset($GLOBALS['_SERVER']['HTTP_REFERER']))
        {
            $back_act = strpos($GLOBALS['_SERVER']['HTTP_REFERER'], 'user.php') ? './index.php' : $GLOBALS['_SERVER']['HTTP_REFERER'];
        }
        else
        {
            $back_act = 'user.php';
        }

    }

    $captcha = intval($_CFG['captcha']);
    if (($captcha & CAPTCHA_LOGIN) && (!($captcha & CAPTCHA_LOGIN_FAIL) || (($captcha & CAPTCHA_LOGIN_FAIL) && $_SESSION['login_fail'] > 2)) && gd_version() > 0)
    {
        $GLOBALS['smarty']->assign('enabled_captcha', 1);
        $GLOBALS['smarty']->assign('rand', mt_rand());
    }
    $smarty->assign('facebookurl', login_facebook_html());
    $smarty->assign('action', 'login');
    $smarty->assign('lang',       $_LANG);
    $smarty->assign('back_act', $back_act);
	
	
	if ((!isset($back_act)||empty($back_act)) && isset($GLOBALS['_SERVER']['HTTP_REFERER']))
    {
        $back_act = strpos($GLOBALS['_SERVER']['HTTP_REFERER'], 'user.php') ? './index.php' : $GLOBALS['_SERVER']['HTTP_REFERER'];
    }
    /* 取出注册扩展字段 */
    $sql = 'SELECT * FROM ' . $ecs->table('reg_fields') . ' WHERE type < 2 AND display = 1 ORDER BY dis_order, id';
    $extend_info_list = $db->getAll($sql);
    $smarty->assign('extend_info_list', $extend_info_list);
    $_SESSION['send_code'] = random(6,1);
    /* 验证码相关设置 */
    if ((intval($_CFG['captcha']) & CAPTCHA_REGISTER) && gd_version() > 0)
    {
        $smarty->assign('enabled_captcha', 1);
        $smarty->assign('rand',            mt_rand());
    }

    $user_rate = $_SESSION['area_rate_id'];
    $smarty->assign('user_rate', $user_rate);
    $smarty->assign('lang',       $_LANG);

    /* 密码提示问题 */
    $smarty->assign('passwd_questions', $_LANG['passwd_questions']);

    /*店鋪列表*/
    $sql="select * from ".$ecs->table('area')." where areaid <>0 and state=1 and AreaExchangeRateId=".$_SESSION['area_rate_id'];
    $area_list = $db->getAll($sql);
	
    $smarty->assign('area_list', $area_list);
	
    $smarty->display('login.html');
    exit;
}
//领取现金券 long
if($action == 'receive_bonus'){
	if(empty($user_id)){
		ecs_header("Location: user.php");
		exit;
	}else{
		$id = $_REQUEST['id'];

		do {
			$num = rand(10000000,100000000);
			$sql="select count(*) from ".$GLOBALS['ecs']->table('user_bonus')." where bonus_sn =".$num;
			$re= $GLOBALS['db']->getOne($sql);
		}while($re);

		$sql = "SELECT type_money FROM " . $GLOBALS['ecs']->table('bonus_type') ." WHERE type_id = '".$id."'";

		$bonus_money=$db->getOne($sql);

		/* 向会员现金卷表录入数据 */
		$sql = "INSERT INTO " . $ecs->table('user_bonus') .
		"(bonus_type_id, bonus_sn, user_id, used_time, order_id, emailed, bonus_money) " .
		"VALUES ('$id', '$num', '$user_id', 0, 0, " .BONUS_NOT_MAIL. ", '$bonus_money')";
		$db->query($sql);

		header('location: '.$_SERVER['HTTP_REFERER']);

	}
}

if($action == 'chuange_mobile')
{
    include('includes/cls_json.php');
    $json   = new JSON;
    $res    = array('err_msg' => '', 'result' => '', 'qty' => 0);
    $mobile = $_REQUEST['mobile'];
    $code = $_REQUEST['code'];
    $code_mobile = $code.' '.$mobile;
    $sql = "SELECT  count(*) FROM ".$ecs->table('users')." WHERE office_phone='".$mobile."' or home_phone='".$mobile."' or mobile_phone='".$mobile."' and 1<>1 ";
    $pan = $db->getOne($sql);
    $res['qty'] = $pan;
    $sql = "SELECT  count(*) FROM ".$ecs->table('order_info')." WHERE  tel='".$mobile."' or mobile='".$mobile."' or tel='".$code_mobile."' or mobile='".$code_mobile."' ";
    $pan1 = $db->getOne($sql);
    $res['qty1'] = $pan1;
    $sql2 = "SELECT  aite_id FROM ".$ecs->table('users')." WHERE office_phone='".$mobile."' or home_phone='".$mobile."' or mobile_phone='".$mobile."' and 1<>1 ";
    $pan2 = $db->getOne($sql2);
    if(!empty($pan2)){
        $res['qty2'] = 1;
    }else{
        $res['qty2'] = 0;
    }
    die($json->encode($res));
}
if($action == 'chuange_mobile_pass')
{
    include('includes/cls_json.php');
    $json   = new JSON;
    $res    = array('err_msg' => '', 'result' => '', 'qty' => 0);
    $mobile = $_REQUEST['mobile'];
    $code = $_REQUEST['code'];
    $sql = "SELECT  count(*) FROM ".$ecs->table('users')." WHERE office_phone='".$mobile."' or home_phone='".$mobile."' or mobile_phone='".$mobile."' ";
    $pan = $db->getOne($sql);
    if(!empty($pan)){
        $res['qty'] = 1;
    }else{
        $res['qty'] = 0;
    }
    die($json->encode($res));
}
if($action == 'chuange_mobile_code')
{
    include('includes/cls_json.php');
    $json   = new JSON;
    $res    = array('err_msg' => '', 'result' => '', 'qty' => 0);
    $mobile_code = $_REQUEST['mobile_code'];
    if(isset($_SESSION['mobile_code'])&&$mobile_code==$_SESSION['mobile_code']){
        $res['qty'] = 1;
    }else{
        $res['qty'] = 0;
    }
    die($json->encode($res));
}
if ($action == 'vip_mobile')
{
    include('includes/cls_json.php');
    $json   = new JSON;
    $res    = array('err_msg' => '', 'result' => '', 'qty' => 0);
    $mobile = $_REQUEST['mobile'];
    $sql = "SELECT  image_er,user_id FROM ".$ecs->table('users')." WHERE (office_phone=".$mobile." or home_phone=".$mobile." or mobile_phone=".$mobile.") order by image_er desc";
    $pan = $db->getRow($sql);
    if(empty($pan['image_er']))
    {
        $res['err_msg'] = '該號碼還未有VIP卡。請聯繫客服。';
    }else
    {
        $res['qty2'] = $pan['image_er'];
    }
    //print_r($pan);die();
    die($json->encode($res));

}
if($action == 'chuange_mobile2')
{
    include('includes/cls_json.php');
    $json   = new JSON;
    $res    = array('err_msg' => '', 'result' => '', 'qty' => 0);
    $mobile = $_REQUEST['mobile'];
    $code = $_REQUEST['code'];
    $code_mobile = $code.' '.$mobile;
    $sql = "SELECT  count(*) FROM ".$ecs->table('order_info')." WHERE  tel='".$mobile."' or mobile='".$mobile."' or tel='".$code_mobile."' or mobile='".$code_mobile."' AND pay_status='0' and order_status in (0,1,5)";
    $res['qty']= $db->getOne($sql);
    die($json->encode($res));
}

/* 处理会员的登录 */
elseif ($action == 'act_login') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    $back_act = isset($_POST['back_act']) ? trim($_POST['back_act']) : '';

    if (!empty($_REQUEST['username'])) {
        $username = isset($_REQUEST['username']) ? trim($_REQUEST['username']) : '';
        $password = isset($_REQUEST['password']) ? trim($_REQUEST['password']) : '';
        //$back_act = '/';
    }


    $captcha = intval($_CFG['captcha']);

    if (($captcha & CAPTCHA_LOGIN) && (!($captcha & CAPTCHA_LOGIN_FAIL) || (($captcha & CAPTCHA_LOGIN_FAIL) && $_SESSION['login_fail'] > 2)) && gd_version() > 0)
    {
        if (empty($_POST['captcha']))
        {
            show_message_html($_LANG['invalid_captcha'], $_LANG['relogin_lnk'], 'user.php', 'error');
        }

        /* 检查验证码 */
        include_once('includes/cls_captcha.php');

        $validator = new captcha();
        $validator->session_word = 'captcha_login';
        if (!$validator->check_word($_POST['captcha']))
        {
            show_message_html($_LANG['invalid_captcha'], $_LANG['relogin_lnk'], 'user.php', 'error');
        }
    }
    if(is_email($username))
    {
        $sql ="select user_name from ".$ecs->table('users')." where email='".$username."'";
        $username_e = $db->getOne($sql);
        if($username_e) $username=$username_e;
    }
    /*if(is_telephone($username))
    {}*/
        $sql ="select user_name from ".$ecs->table('users')." where mobile_phone='".$username."'";
        $username_e = $db->getOne($sql);
        if($username_e) $username=$username_e;
    
    if ($user->login($username, $password,isset($_POST['remember'])))
    {
        update_user_info();
        recalculate_price();

        $ucdata = isset($user->ucdata)? $user->ucdata : '';
        show_message_html($_LANG['login_success'] . $ucdata , array($_LANG['back_up_page'], $_LANG['profile_lnk']), array($back_act,'user.php'), 'info');
    }
    else
    {
        $_SESSION['login_fail'] ++ ;
        show_message_html($_LANG['login_failure'], $_LANG['relogin_lnk'], 'user.php', 'error');
    }
}
elseif ($action == 'vip_mobile')
{
    include('includes/cls_json.php');
    $json   = new JSON;
    $res    = array('err_msg' => '', 'result' => '', 'qty' => 0);
    $mobile = $_REQUEST['mobile'];
    $sql = "SELECT  image_er,user_id FROM ".$ecs->table('users')." WHERE (office_phone=".$mobile." or home_phone=".$mobile." or mobile_phone=".$mobile.") order by image_er desc";
    $pan = $db->getRow($sql);
    if(empty($pan['image_er']))
    {
        $res['err_msg'] = '該號碼還未有VIP卡。請聯繫客服。';
    }else 
    {
        $res['qty2'] = $pan['image_er'];
    }
    //print_r($pan);die(); 
    die($json->encode($res));
    
}
/* 密码找回-->修改密码界面 */
/* 密码找回-->修改密码界面 */
elseif ($action == 'get_password')
{
    include_once(ROOT_PATH . 'includes/lib_passport.php');

    if (isset($_GET['code']) && isset($_GET['uid'])) //从邮件处获得的act
    {
        $code = trim($_GET['code']);
        $uid  = intval($_GET['uid']);

        /* 判断链接的合法性 */
        $user_info = $user->get_profile_by_id($uid);
        if (empty($user_info) || ($user_info && md5($user_info['user_id'] . $_CFG['hash_code'] . $user_info['reg_time']) != $code))
        {
            show_message($_LANG['parm_error'], $_LANG['back_home_lnk'], './', 'info');
        }

        $smarty->assign('uid',    $uid);
        $smarty->assign('code',   $code);
        $smarty->assign('action', 'reset_password');
        $smarty->display('user_passport.html');
    }elseif((isset($_POST['mobile_code'])&&isset($_SESSION['mobile_code'])&&$_POST['mobile_code']==$_SESSION['mobile_code']))//短信找回密码
    {
        $mobile = $_POST['mobile'];
        $sql = "SELECT  user_id,password,reg_time FROM ".$ecs->table('users')." WHERE office_phone='".$mobile."' or home_phone='".$mobile."' or mobile_phone='".$mobile."' ";
        $message_user = $db->getRow($sql);
        $uid = $message_user['user_id'];
        $code = $code = md5($message_user['user_id'] . $_CFG['hash_code'] . $message_user['reg_time']);
        $smarty->assign('uid',    $uid);
        $smarty->assign('code',   $code);
        $smarty->assign('action', 'reset_password');
        $smarty->display('user_passport.html');

    }
    else
    {
        //显示用户名和email表单
        $smarty->display('user_passport.html');
    }
}
elseif ($action == 'send_pwd_email')
{
    include_once(ROOT_PATH . 'includes/lib_passport.php');

    /* 初始化会员用户名和邮件地址 */
    $user_name = !empty($_POST['user_name']) ? trim($_POST['user_name']) : '';
    $email     = !empty($_POST['email'])     ? trim($_POST['email'])     : '';

    //用户名和邮件地址是否匹配
    $user_info = $user->get_user_info($user_name);

    if ($user_info && $user_info['email'] == $email)
    {
        //生成code
         //$code = md5($user_info[0] . $user_info[1]);

        $code = md5($user_info['user_id'] . $_CFG['hash_code'] . $user_info['reg_time']);
        //发送邮件的函数
        if (send_pwd_email($user_info['user_id'], $user_name, $email, $code))
        {
            show_message_html($_LANG['send_success'] . $email, $_LANG['back_home_lnk'], './', 'info');
        }
        else
        {
            //发送邮件出错
            show_message_html($_LANG['fail_send_password'], $_LANG['back_page_up'], './', 'info');
        }
    }
    else
    {
        //用户名与邮件地址不匹配
        show_message_html($_LANG['username_no_email'], $_LANG['back_page_up'], '', 'info');
    }
}

/* 密码找回-->输入用户名界面 */
elseif ($action == 'qpassword_name')
{
	assign_template();
    if(empty($_SESSION['send_code']))
        $_SESSION['send_code'] = random(6,1);

    $smarty->assign('send_code', $_SESSION['send_code']);
    //显示输入要找回密码的账号表单

    $smarty->display('user_passport.html');
}
/* 密码找回-->根据注册用户名取得密码提示问题界面 */
elseif ($action == 'get_passwd_question')
{
    if (empty($_POST['user_name']))
    {
        show_message_html($_LANG['no_passwd_question'], $_LANG['back_home_lnk'], './', 'info');
    }
    else
    {
        $user_name = trim($_POST['user_name']);
    }

    //取出会员密码问题和答案
    $sql = 'SELECT user_id, user_name, passwd_question, passwd_answer FROM ' . $ecs->table('users') . " WHERE user_name = '" . $user_name . "'";
    $user_question_arr = $db->getRow($sql);

    //如果没有设置密码问题，给出错误提示
    if (empty($user_question_arr['passwd_answer']))
    {
        show_message_html($_LANG['no_passwd_question'], $_LANG['back_home_lnk'], './', 'info');
    }

    $_SESSION['temp_user'] = $user_question_arr['user_id'];  //设置临时用户，不具有有效身份
    $_SESSION['temp_user_name'] = $user_question_arr['user_name'];  //设置临时用户，不具有有效身份
    $_SESSION['passwd_answer'] = $user_question_arr['passwd_answer'];   //存储密码问题答案，减少一次数据库访问

    $captcha = intval($_CFG['captcha']);
    if (($captcha & CAPTCHA_LOGIN) && (!($captcha & CAPTCHA_LOGIN_FAIL) || (($captcha & CAPTCHA_LOGIN_FAIL) && $_SESSION['login_fail'] > 2)) && gd_version() > 0)
    {
        $GLOBALS['smarty']->assign('enabled_captcha', 1);
        $GLOBALS['smarty']->assign('rand', mt_rand());
    }

    $smarty->assign('passwd_question', $_LANG['passwd_questions'][$user_question_arr['passwd_question']]);
    $smarty->display('user_passport.dwt');
}


//  第三方登录接口facebook
elseif($action == 'fboath')
{
    $rate = $_SESSION['area_rate_id'];
    $send_code = $_SESSION['send_code'];
    $type = empty($_REQUEST['type']) ?  '' : $_REQUEST['type'];

    if($type == "taobao"){
        header("location:includes/fbwebsite/tb_index.php");exit;
    }

    include_once(ROOT_PATH . 'includes/fbwebsite/jntoo.php');

    $c = &fbwebsite($type);
    $_SESSION['send_code'] = $send_code;
    if($c)
    {
        if (empty($_REQUEST['callblock']))
        {
            if (empty($_REQUEST['callblock']) && isset($GLOBALS['_SERVER']['HTTP_REFERER']))
            {
                $back_act = strpos($GLOBALS['_SERVER']['HTTP_REFERER'], 'user.php?') ? 'index.php?' : $GLOBALS['_SERVER']['HTTP_REFERER'];
            }
            else
            {
                $back_act = 'index.php?';
            }
        }
        else
        {
            $back_act = trim($_REQUEST['callblock']);
        }
        $back_act .='&rate_id='.$rate;
        if($back_act[4] != ':') $back_act = $ecs->url().$back_act;
        $open = empty($_REQUEST['open']) ? 0 : intval($_REQUEST['open']);

        //facebook
        if($type == 'facebook')
        {
            /*
            callblock='.urlencode($back_act)   这个网址地址参数  在有些服务器设置出现错误
            修改：删除这个参数，ecs_header('Location: '.$_REQUEST['callblock']);  改为ecs_header('Location: ./index.php');

            2013-10-30  bysam  更新
            */
            $params = array(
                'scope' => 'email, read_stream, friends_likes',
                'redirect_uri' =>'http://www.qunmara.com/mobile/'.'user.php?act=fboath_login&type='.$type.'&callblock='.urlencode($back_act).'&open='.$open
            );
            $url = $c->getLoginUrl($params);
        }
        //other
        else{
            $url = $c->login($ecs->url().'user.php?act=fboath_login&type='.$type.'&callblock='.urlencode($back_act).'&open='.$open);
            if(!$url)
            {
                show_message( $c->get_error() , '首頁', $ecs->url() , 'error');
            }
        }

        header('Location: '.$url);
    }
    else
    {
        show_message('伺服器尚未註冊該插件！' , '首頁',$ecs->url() , 'error');
    }
}
//处理第三方登录接口facebook
elseif($action == 'fboath_login')
{

    $type = empty($_REQUEST['type']) ?  '' : $_REQUEST['type'];

    include_once(ROOT_PATH . 'includes/fbwebsite/jntoo.php');
    //bysam test
    if(isset($c)){
        unset($c);
    }
    //bysam test
    $c = &fbwebsite($type);

    if($c)
    {
        if($type == 'facebook')
        {

            include_once('../phpsdk5/autoload.php');



            $fb = new Facebook\Facebook([
                'app_id' => '1397762930546864', // Replace {app-id} with your app id
                'app_secret' => '01fddb435e8190d6ead0ba4939340ea2',
                'default_graph_version' => 'v2.9',
            ]);

            $helper = $fb->getRedirectLoginHelper();
            $_SESSION['FBRLH_state']=$_GET['state'];

            try {
                $accessToken = $helper->getAccessToken();

            } catch(Facebook\Exceptions\FacebookResponseException $e) {
                // When Graph returns an error
                echo 'Graph returned an error: ' . $e->getMessage();
            } catch(Facebook\Exceptions\FacebookSDKException $e) {
                // When validation fails or other local issues
                echo 'Facebook SDK returned an error: ' . $e->getMessage();
            }

            if (isset($accessToken)) {
                // Logged in!
                //var_dump($accessToken->getValue());
                $_SESSION['facebook_access_token'] = (string) $accessToken;
                echo $_SESSION['facebook_access_token'];

            } elseif ($helper->getError()) {
                // The user denied the request
            }

            try {
                // Returns a `Facebook\FacebookResponse` object
                $response = $fb->get('/me?fields=id,name,email,first_name,last_name,gender', $_SESSION['facebook_access_token']);

            } catch(Facebook\Exceptions\FacebookResponseException $e) {
                echo 'Graph returned an error: ' . $e->getMessage();
                exit;
            } catch(Facebook\Exceptions\FacebookSDKException $e) {
                echo 'Facebook SDK returned an error: ' . $e->getMessage();
                exit;
            }



            // Get User ID
            $user_id = $c->getUser();


            if ($response)
            {
                try
                {
                    // Proceed knowing you have a logged in user who's authenticated.
                    $user_profile = $response->getGraphUser();

                    $user_profile = $user_profile;

                    //----
                    $info['name'] = $user_profile["first_name"].$user_profile["last_name"];
                    $info['sex'] = $user_profile['gender'] == 'male' ? '1' : '0';
                    $info['email'] = $user_profile["email"];
                    $info['user_id'] = $user_profile['id'];
                    $info['rank_id'] = RANK_ID;

                    $info_user_id = $type .'_'.$info['user_id']; //  加个标识！！！防止 其他的标识 一样

                    //---
                }
                catch(FacebookApiException $e){
                    error_log($e);
                    $user_id = null;
                }
            }
            else{
                $_SESSION['area_rate_id'] = 4;
                ecs_header('Location: user.php?act=login');
                //show_message( "Facebook 登錄失敗" , '首頁', $ecs->url() , 'error');
            }
        }
        else{

            $access = $c->getAccessToken();
            if(!$access)
            {
                show_message( $c->get_error() , '首頁', $ecs->url() , 'error');
            }
            $c->setAccessToken($access);
            $info = $c->getMessage();
            if(!$info)
            {
                show_message($c->get_error() , '首頁' , $ecs->url() , 'error' , false);
            }
            if(!$info['user_id'])
                show_message($c->get_error() , '首頁' , $ecs->url() , 'error' , false);


            $info_user_id = $type .'_'.$info['user_id']; //  加个标识！！！防止 其他的标识 一样  // 以后的ID 标识 将以这种形式 辨认
            $info['name'] = str_replace("'" , "" , $info['name']); // 过滤掉 逗号 不然出错  很难处理   不想去  搞什么编码的了
            if(!$info['user_id'])
                show_message($c->get_error() , '首頁' , $ecs->url() , 'error' , false);
        }


        $sql = 'SELECT user_id, user_name,password,aite_id,userNo,areaid FROM '.$ecs->table('users').' WHERE aite_id = \''.$info_user_id.'\' OR aite_id=\''.$info['user_id'].'\'';

        $count = $db->getRow($sql);


        if(empty($count))   // 没有当前数据
        {
            if($user->check_user($info['name']))  // 重名处理
            {
                $info['name'] = $info['name'].'_'.$type.(rand(10000,99999));
            }
            $user_pass = $user->compile_password(array('password'=>$info['user_id'].(rand(10000,99999))));
            //$sql = 'INSERT INTO '.$ecs->table('users').'(user_name , password, aite_id , email, sex , reg_time , user_rank , is_validated, areaid) VALUES '.
            //   "('".$info['name']."' , '$user_pass' , '$info_user_id' , '".$info['email']."', '".$info['sex']."' , '".gmtime()."' , '".$info['rank_id']."' , '1', '3')" ;
            //$db->query($sql);
            $info['pass'] = $user_pass;
            $info['aite_id'] = $info_user_id;
            $_SESSION['facebook_user'] = 1;
            $_SESSION['info'] = $info;
            if(empty($info['email'])){
                $_SESSION['facebook_email'] = 1;
            }
            $_SESSION['area_rate_id_user'] = $_REQUEST['rate_user'];
            //$user->set_session($info);
        }
        else
        {
            unset($_SESSION['facebook_user']);
            if($count['aite_id'] == $info['user_id'])
            {
                $sql = 'UPDATE '.$ecs->table('users')." SET aite_id = '$info_user_id' WHERE aite_id = '$count[aite_id]'";
                $db->query($sql);
            }
            if(empty($count['userNo'])){
                $sql = "SELECT shopNo FROM ".$ecs->table('area')." WHERE areaid=".$count['areaid'];
                $shopNo = $db->getOne($sql);

                $sql = 'SELECT `GetUserKey`() AS `GetUserKey` ' ;
                $aid = $db->getOne($sql);
                $aid = str_repeat('0', 10 - strlen($aid)).$aid;
                $shopNo = $shopNo.$aid;

                $sql = "update ".$GLOBALS['ecs']->table("users")." set userNo ='".$shopNo."' where user_id = ".$count['user_id'];
                $GLOBALS['db']->query($sql);
            }
            if($info['name'] != $count['user_name'])   // 这段可删除
            {
                if($user->check_user($info['name']))  // 重名处理
                {
                    $info['name'] = $info['name'].'_'.$type.(rand()*1000);
                }
                /*$sql = 'UPDATE '.$ecs->table('users')." SET user_name = '$info[name]' WHERE aite_id = '$info_user_id'";
                $db->query($sql);*/
            }
            $user->set_session($count['user_name']);
        }
        $user->set_cookie($info['name']);
        update_user_info();
        recalculate_price();

        if(empty($_SESSION['facebook_user']))
        {
            ecs_header("Location: index.php");
        }
        else
        {
            ecs_header("Location: user.php?act=register");

        }

    }

}

//facebook绑定账号
elseif($action == 'face_user'){
    clear_cart();
    include_once(ROOT_PATH . 'includes/lib_passport.php');

    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    $email    = isset($_POST['email']) ? trim($_POST['email']) : '';
    $areaid   = isset($_POST['areaid']) ? intval($_POST['areaid']) : '';
    $user_type = isset($_POST['user_type']) ? intval($_POST['user_type']) : '0';
    $other['msn'] = isset($_POST['extend_field1']) ? $_POST['extend_field1'] : '';
    $other['qq'] = isset($_POST['extend_field2']) ? $_POST['extend_field2'] : '';
    $other['office_phone'] = isset($_POST['extend_field3']) ? $_POST['extend_field3'] : '';
    $other['home_phone'] = isset($_POST['extend_field4']) ? $_POST['extend_field4'] : '';
    $other['mobile_phone'] = isset($_POST['extend_field5']) ? $_POST['extend_field5'] : '';
    $sel_question = empty($_POST['sel_question']) ? '' : $_POST['sel_question'];
    $passwd_answer = isset($_POST['passwd_answer']) ? trim($_POST['passwd_answer']) : '';


    $back_act = isset($_POST['back_act']) ? trim($_POST['back_act']) : '';
    $aite_id = isset($_POST['aite_id']) ? trim($_POST['aite_id']) : '';
    $is_call = isset($_POST['is_call']) ? intval($_POST['is_call']) : 0;

    if(empty($_POST['agreement']))
    {
        show_message_html($_LANG['passport_js']['agreement']);
    }
    if(empty($_POST['extend_field5']))
    {
        show_message_html('手機號不能為空');
    }
    if(empty($_POST['extend_field8']))
    {
        //show_message('國家號不能為空');
    }

    $sql = "select count(*) from ".$GLOBALS['ecs']->table('users')." where user_name = '".$username."'";
    if($GLOBALS['db']->getOne($sql)){
        show_message_html('用户名重复');
    }

    if (strlen($username) < 3)
    {
        show_message_html($_LANG['passport_js']['username_shorter']);
    }

    if (strlen($password) < 6)
    {
        show_message_html($_LANG['passport_js']['password_shorter']);
    }

    if (strpos($password, ' ') > 0)
    {
        show_message_html($_LANG['passwd_balnk']);
    }

    /* 验证码检查 */
    if ((intval($_CFG['captcha']) & CAPTCHA_REGISTER) && gd_version() > 0)
    {
        if (empty($_POST['captcha']))
        {
            show_message_html($_LANG['invalid_captcha'], $_LANG['sign_up'], 'user.php?act=register', 'error');
        }

        /* 检查验证码 */
        include_once('includes/cls_captcha.php');

        $validator = new captcha();
        if (!$validator->check_word($_POST['captcha']))
        {
            show_message_html($_LANG['invalid_captcha'], $_LANG['sign_up'], 'user.php?act=register', 'error');
        }
    }
    $other['areaid'] = $areaid;
    if($user_type==1)//代理增加生日
    {
        $birthday = $_POST['birthdayYear'] . '-' .  $_POST['birthdayMonth'] . '-' . $_POST['birthdayDay'];
        $other['birthday']   = $birthday;
    }
    if(empty($is_call)) {
        if (register($username, $password, $email, $other) !== false) {


            if ($user_type == 1)//代理增加身份证号码和身份证照片
            {
                $sfz_number = $_POST['sfz_number'];
                $EnglishName = $_POST['EnglishName'];
                $ChineseName = $_POST['ChineseName'];
                //**上传图片测试功能
                $sfz_image_z = $image->upload_image($_FILES['sfz_image_z'], 'bonuslogo'); // 原始图片
                $sfz_image_b = $image->upload_image($_FILES['sfz_image_b'], 'bonuslogo'); // 原始图片
                //var_dump($original_img);
                $sql = 'UPDATE ' . $ecs->table('users') . " SET `sfz_number`= '" . $sfz_number . "' , sfz_image_z='" . $sfz_image_z .
                    "',  sfz_image_b='" . $sfz_image_b . "',birthday='" . $birthday . "' ,EnglishName='" . $EnglishName . "' , ChineseName='" . $ChineseName . "'
        				WHERE `user_id`='" . $_SESSION['user_id'] . "'";
                $db->query($sql);
            }


            /*把新注册用户的扩展信息插入数据库*/
            $sql = 'SELECT id FROM ' . $ecs->table('reg_fields') . ' WHERE type = 0 AND display = 1 ORDER BY dis_order, id';   //读出所有自定义扩展字段的id
            $fields_arr = $db->getAll($sql);

            $extend_field_str = '';    //生成扩展字段的内容字符串
            foreach ($fields_arr AS $val) {
                $extend_field_index = 'extend_field' . $val['id'];
                if (!empty($_POST[$extend_field_index])) {
                    $temp_field_content = strlen($_POST[$extend_field_index]) > 100 ? mb_substr($_POST[$extend_field_index], 0, 99) : $_POST[$extend_field_index];
                    $extend_field_str .= " ('" . $_SESSION['user_id'] . "', '" . $val['id'] . "', '" . $temp_field_content . "'),";
                }
            }
            $extend_field_str = substr($extend_field_str, 0, -1);

            if ($extend_field_str)      //插入注册扩展数据
            {
                $sql = 'INSERT INTO ' . $ecs->table('reg_extend_info') . ' (`user_id`, `reg_field_id`, `content`) VALUES' . $extend_field_str;
                $db->query($sql);
            }

            /* 写入店鋪ID */
            if (!empty($areaid)) {
                $sql = 'UPDATE ' . $ecs->table('users') . " SET `areaid`= $areaid ,`user_type` =$user_type  WHERE `user_id`='" . $_SESSION['user_id'] . "'";
                $db->query($sql);
            }
            if (!empty($aite_id)) {
                $sql = 'UPDATE ' . $ecs->table('users') . " SET `aite_id`= '".$aite_id."'   WHERE `user_id`='" . $_SESSION['user_id'] . "'";
                $db->query($sql);
            }
            //绑定推荐人
            if (!empty($_POST['parent_name'])) {
                $parent = $db->getRow("select user_id,parent_id,user_rank,rank_vip  from " . $ecs->table('users') . " where user_name = '" . $_POST['parent_name'] . "' or email = '" . $_POST['parent_name'] . "' or home_phone='" . $_POST['parent_name'] . "' or mobile_phone='" . $_POST['parent_name'] . "'");
                if (!empty($parent['user_id']) && !empty($_SESSION['user_id'])) {
                    $wherestring = '';
                    if ($parent['user_rank'] == 1 && $parent['rank_vip'] == 0) {
                        $wherestring = " ,user_rank=1,rank_vip=1 ";
                    }
                    if (!empty($parent['parent_id'])) {

                        if ($parent['parent_id'] != $_SESSION['user_id']) {

                            $sql = "UPDATE " . $ecs->table('users') . " SET parent_id = " . $parent['user_id'] . $wherestring . " WHERE user_id = " . $_SESSION['user_id'];
                            $db->query($sql);
                        }
                    } else {

                        $sql = "UPDATE " . $ecs->table('users') . " SET parent_id = " . $parent['user_id'] . $wherestring . " WHERE user_id = " . $_SESSION['user_id'];
                        $db->query($sql);
                    }
                }
            }
            /* 写入密码提示问题和答案 */
            if (!empty($passwd_answer) && !empty($sel_question)) {
                $sql = 'UPDATE ' . $ecs->table('users') . " SET `passwd_question`='$sel_question', `passwd_answer`='$passwd_answer'  WHERE `user_id`='" . $_SESSION['user_id'] . "'";
                $db->query($sql);
            }

            /* 判断是否需要自动发送注册邮件 */
            if ($GLOBALS['_CFG']['member_email_validate'] && $GLOBALS['_CFG']['send_verify_email']) {
                send_regiter_hash($_SESSION['user_id']);
            }
            unset($_SESSION['facebook_user']);
            unset($_SESSION['facebook_email']);
            $user->set_session($username);
            $user->set_cookie($username);
            $ucdata = empty($user->ucdata) ? "" : $user->ucdata;
            show_message_html('注册成功', '用户中心', 'user.php');
        } else {
            show_message_html('注册失败','返回', 'user.php?act=register');
        }
    }else{
        if($_POST['tel_code'] == $_SESSION['mobile_code']) {

            $other['user_name'] = $username;
            $other['password'] = $password;
            $other['email'] = $email;
            if ($user_type == 1)//代理增加身份证号码和身份证照片
            {
                $other['sfz_number'] = $_POST['sfz_number'];
                $other['EnglishName'] = $_POST['EnglishName'];
                $other['ChineseName'] = $_POST['ChineseName'];
                //**上传图片测试功能
                $other['sfz_image_z'] = $image->upload_image($_FILES['sfz_image_z'], 'bonuslogo'); // 原始图片
                $other['sfz_image_b'] = $image->upload_image($_FILES['sfz_image_b'], 'bonuslogo'); // 原始图片
            }
            $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('users'), $other, 'UPDATE', "user_id = $is_call");

            /*把新注册用户的扩展信息插入数据库*/
            $sql = 'SELECT id FROM ' . $ecs->table('reg_fields') . ' WHERE type = 0 AND display = 1 ORDER BY dis_order, id';   //读出所有自定义扩展字段的id
            $fields_arr = $db->getAll($sql);

            $extend_field_str = '';    //生成扩展字段的内容字符串
            foreach ($fields_arr AS $val) {
                $extend_field_index = 'extend_field' . $val['id'];
                if (!empty($_POST[$extend_field_index])) {
                    $temp_field_content = strlen($_POST[$extend_field_index]) > 100 ? mb_substr($_POST[$extend_field_index], 0, 99) : $_POST[$extend_field_index];
                    $extend_field_str .= " ('" . $is_call . "', '" . $val['id'] . "', '" . $temp_field_content . "'),";
                }
            }
            $extend_field_str = substr($extend_field_str, 0, -1);

            if ($extend_field_str)      //插入注册扩展数据
            {
                $sql = 'INSERT INTO ' . $ecs->table('reg_extend_info') . ' (`user_id`, `reg_field_id`, `content`) VALUES' . $extend_field_str;
                $db->query($sql);
            }
            //绑定推荐人
            if (!empty($_POST['parent_name'])) {
                $parent = $db->getRow("select user_id,parent_id,user_rank,rank_vip  from " . $ecs->table('users') . " where user_name = '" . $_POST['parent_name'] . "' or email = '" . $_POST['parent_name'] . "' or home_phone='" . $_POST['parent_name'] . "' or mobile_phone='" . $_POST['parent_name'] . "'");
                if (!empty($parent['user_id']) && !empty($is_call)) {
                    $wherestring = '';
                    if ($parent['user_rank'] == 1 && $parent['rank_vip'] == 0) {
                        $wherestring = " ,user_rank=1,rank_vip=1 ";
                    }
                    if (!empty($parent['parent_id'])) {

                        if ($parent['parent_id'] != $is_call) {

                            $sql = "UPDATE " . $ecs->table('users') . " SET parent_id = " . $parent['user_id'] . $wherestring . " WHERE user_id = " . $is_call;
                            $db->query($sql);
                        }
                    } else {

                        $sql = "UPDATE " . $ecs->table('users') . " SET parent_id = " . $parent['user_id'] . $wherestring . " WHERE user_id = " . $is_call;
                        $db->query($sql);
                    }
                }
            }

            /* 写入密码提示问题和答案 */
            if (!empty($passwd_answer) && !empty($sel_question)) {
                $sql = 'UPDATE ' . $ecs->table('users') . " SET `passwd_question`='$sel_question', `passwd_answer`='$passwd_answer'  WHERE `user_id`='" . $is_call . "'";
                $db->query($sql);
            }

            if (!empty($aite_id)) {
                $sql = 'UPDATE ' . $ecs->table('users') . " SET `aite_id`= '".$aite_id."'   WHERE `user_id`='" . $is_call . "'";
                $db->query($sql);
            }

            $user->set_session($username);
            $user->set_cookie($username);

            unset($_SESSION['facebook_user']);
            unset($_SESSION['facebook_email']);
            unset($_SESSION['mobile_code']);

            $ucdata = empty($user->ucdata) ? "" : $user->ucdata;
            show_message_html('绑定成功','用户中心', 'user.php');
        }
        else{
            show_message_html('验证码错误','返回', 'user.php?act=register');
        }
    }
}

elseif ($action == 'order_listss')

{
    $record_count = $db->getOne("SELECT COUNT(*) FROM " .$ecs->table('order_info'). " WHERE user_id = ".$_SESSION['user_id']);
    if ($record_count > 0)
    {
        include_once(ROOT_PATH . 'includes/lib_transaction.php');
        $page_num = '10';
        $page = !empty($_GET['page']) ? intval($_GET['page']) : 1;
        $pages = ceil($record_count / $page_num);

        if ($page <= 0)
        {
            $page = 1;
        }
        if ($pages == 0)
        {
            $pages = 1;
        }
        if ($page > $pages)
        {
            $page = $pages;
        }
        $pagebar = get_wap_pager($record_count, $page_num, $page, 'user.php?act=order_list', 'page');
        $smarty->assign('pagebar' , $pagebar);
        /* 订单状态 */
        $_LANG['os'][OS_UNCONFIRMED] = '未确认';
        $_LANG['os'][OS_CONFIRMED] = '已确认';
        $_LANG['os'][OS_SPLITED] = '已确认';
        $_LANG['os'][OS_SPLITING_PART] = '已确认';
        $_LANG['os'][OS_CANCELED] = '已取消';
        $_LANG['os'][OS_INVALID] = '无效';
        $_LANG['os'][OS_RETURNED] = '退货';

        $_LANG['ss'][SS_UNSHIPPED] = '未发货';
        $_LANG['ss'][SS_PREPARING] = '配货中';
        $_LANG['ss'][SS_SHIPPED] = '已发货';
        $_LANG['ss'][SS_RECEIVED] = '收货确认';
        $_LANG['ss'][SS_SHIPPED_PART] = '已发货(部分商品)';
        $_LANG['ss'][SS_SHIPPED_ING] = '配货中'; // 已分单

        $_LANG['ps'][PS_UNPAYED] = '未付款';
        $_LANG['ps'][PS_PAYING] = '付款中';
        $_LANG['ps'][PS_PAYED] = '已付款';
        $_LANG['cancel'] = '取消订单';
        $_LANG['pay_money'] = '付款';
        $_LANG['view_order'] = '查看订单';
        $_LANG['received'] = '确认收货';
        $_LANG['ss_received'] = '已完成';
        $_LANG['confirm_received'] = '你确认已经收到货物了吗？';
        $_LANG['confirm_cancel'] = '您确认要取消该订单吗？取消后此订单将视为无效订单';

        $orders = get_user_orders_mobile($_SESSION['user_id'], $page_num, $page_num * ($page - 1));
       
        if (!empty($orders))
        {
            foreach ($orders as $key => $val)
            {
                $orders[$key]['total_fee'] = encode_output($val['total_fee']);
            }
        }
        //$merge  = get_user_merge($_SESSION['user_id']);

        $smarty->assign('orders', $orders);
    }
    $smarty->assign('footer', get_footer());
    $smarty->display('user_orderList.html');
    exit;
}

/* 查看订单列表 */
elseif ($action == 'order_list')
{
    include_once(ROOT_PATH . 'includes/lib_transaction.php');
    include_once(ROOT_PATH . 'includes/lib_payment.php');
    include_once(ROOT_PATH . 'includes/lib_order.php');
    include_once(ROOT_PATH . 'includes/lib_clips.php');
assign_template();
    $page = isset($_REQUEST['page']) ? intval($_REQUEST['page']) : 1;

    $type = $_REQUEST['type'];

    $sql = "SELECT order_id, order_sn, order_status, shipping_status, pay_status, add_time,referer, " .
        "(goods_amount + shipping_fee + insure_fee + pay_fee + pack_fee + card_fee + tax - discount) AS total_fee ".
        " ,(dl_surplus+dl_surplus_no) as dl_total ,(fdl_surplus_no+surplus) as fdl_total ".
        " FROM " .$GLOBALS['ecs']->table('order_info') .
        " WHERE user_id = '$user_id' ";

    $record_count = $db->getOne("SELECT COUNT(*) FROM " .$ecs->table('order_info'). " WHERE user_id = '$user_id'");
    $record_count_pay = $db->getOne("SELECT COUNT(*) FROM " .$ecs->table('order_info'). " WHERE user_id = '$user_id'".order_query_sql('await_pay_long'));
    $record_count_ship = $db->getOne("SELECT COUNT(*) FROM " .$ecs->table('order_info'). " WHERE user_id = '$user_id'".order_query_sql('await_ship'));
    $record_count_shipped = $db->getOne("SELECT COUNT(*) FROM " .$ecs->table('order_info'). " WHERE user_id = '$user_id'".order_query_sql('await_shipped'));
    $record_count_shipped_x = $GLOBALS['db']->getOne("SELECT COUNT(*) FROM " .$GLOBALS['ecs']->table('order_info'). " WHERE user_id = '$user_id' ". "AND referer!='' AND referer!='本站' AND referer!='管理員添加'");
    $sql1 = "SELECT * FROM " . $GLOBALS['ecs']->table('order_info') . " AS o , ".$GLOBALS['ecs']->table('order_goods')." as g  WHERE o.user_id = '$user_id' ". "  and o.order_id = g.order_id and g.fuwu=1  GROUP BY o.order_id";
    $record_count_fuwu_order = count($GLOBALS['db']->getAll($sql1));
    $smarty->assign('record_count_fuwu_order',  $record_count_fuwu_order);

    $smarty->assign('record_count',  $record_count);
    $smarty->assign('record_count_pay',  $record_count_pay);
    $smarty->assign('record_count_ship',  $record_count_ship);
    $smarty->assign('record_count_shipped',  $record_count_shipped);
    $smarty->assign('record_count_shipped_x',  $record_count_shipped_x);
    $res = array();
    $orders = array();
    switch($type){
        case 'order_list':
            $pager  = get_pager('user.php', array('act' => $action,'type'=>$type), $record_count, $page);
            $orders = get_user_orders($user_id, $pager['size'], $pager['start']);
            break;
        case 'await_pay_long':
            $pager  = get_pager('user.php', array('act' => $action,'type'=>$type), $record_count_pay, $page);
            $res = $GLOBALS['db']->SelectLimit($sql.order_query_sql('await_pay_long')." ORDER BY add_time DESC", $pager['size'], $pager['start']);
            break;
        case 'await_ship':
            $pager  = get_pager('user.php', array('act' => $action,'type'=>$type), $record_count_ship, $page);
            $res = $GLOBALS['db']->SelectLimit($sql.order_query_sql('await_ship')." ORDER BY add_time DESC", $pager['size'], $pager['start']);
            break;
        case 'await_shipped':
            $pager  = get_pager('user.php', array('act' => $action,'type'=>$type), $record_count_shipped, $page);
            $res = $GLOBALS['db']->SelectLimit($sql.order_query_sql('await_shipped')." ORDER BY add_time DESC", $pager['size'], $pager['start']);
            break;
        case 'await_shipped_x':
            $pager  = get_pager('reg.php', array('act' => $action), $record_count_shipped_x, $page);
            $res = $GLOBALS['db']->SelectLimit($sql." AND referer!='' AND referer!='本站' AND referer!='管理員添加' "." ORDER BY add_time DESC", $pager['size'], $pager['start']);
            break;
        case 'fuwu_order':
            $pager  = get_pager('reg.php', array('act' => $action), $record_count_fuwu_order, $page);
            $sql_fuwu = "SELECT o.order_id, o.order_sn,o.order_status, o.shipping_status,o.pay_status, o.add_time,o.referer, " . "(o.goods_amount + o.shipping_fee + o.insure_fee + o.pay_fee + o.pack_fee + o.card_fee + o.tax - o.discount) AS total_fee "." FROM " .$GLOBALS['ecs']->table('order_info') .
                " as o, ".$GLOBALS['ecs']->table('order_goods')." as g  WHERE o.user_id = '$user_id' and o.order_id = g.order_id and g.fuwu = 1  GROUP BY o.order_id  ORDER BY add_time DESC";
            $res = $GLOBALS['db']->SelectLimit($sql_fuwu, $pager['size'], $pager['start']);
            break;
    }

    if(!empty($res)){
        while ($row = $GLOBALS['db']->fetchRow($res))
        {
            $row['shipping_status'] = ($row['shipping_status'] == SS_SHIPPED_ING) ? SS_PREPARING : $row['shipping_status'];
            $row['order_status'] = $GLOBALS['_LANG']['os'][$row['order_status']] . ',' . $GLOBALS['_LANG']['ps'][$row['pay_status']] . ',' . $GLOBALS['_LANG']['ss'][$row['shipping_status']];

            $num = $GLOBALS['db']->getOne("select sum(goods_number) from".$GLOBALS['ecs']->table('order_goods')." where order_id = ".$row['order_id']);

            switch($type){
                case 'await_pay_long':
                    $order_pay = get_order_detail($row['order_id'], $user_id);
                    $row['handler'] = $order_pay['pay_online'];
                    break;
                case 'await_ship':
                    $row['handler'] = '<span style="color:red">'.'已確認' .'</span>';
                    break;
                case 'await_shipped':
                    $row['handler'] = "<a href=\"user.php?act=affirm_received&order_id=" .$row['order_id']. "\" onclick=\"if (!confirm('".$GLOBALS['_LANG']['confirm_received']."')) return false;\">".$GLOBALS['_LANG']['received']."</a>";
                    break;
                case 'fuwu_order':
                    $sql = "select * from ".$GLOBALS['ecs']->table('order_goods')." where order_id = ".$row['order_id']." and fuwu = 1";
                    $fuwu_list = $GLOBALS['db']->getAll($sql);
                    $row['is_fuwu'] = 0;
                    foreach($fuwu_list as $v){
                        if($v['goods_number'] != $v['use_number']){
                            $row['is_fuwu'] = 1;
                            break;
                        }
                    }
                    $num = $GLOBALS['db']->getOne("select sum(goods_number) from".$GLOBALS['ecs']->table('order_goods')." where order_id = ".$row['order_id']." and extension_code<>'package_buy_all'");
                    break;
            }
            $pd_dl = 0;
            if($row['dl_total']>0)
            {
                $pd_dl = 1;
            }
            $orders[] = array('order_id'       => $row['order_id'],
                            'order_sn'       => $row['order_sn'],
                            'order_num'      => $num,
                            'pd_dl'          =>$pd_dl,
                            'dl_total'       =>'HKD $'.$row['dl_total'],
                            'fdl_total'      =>price_format($row['fdl_total']),
                            'is_fuwu'        =>$row['is_fuwu'],
                            'referer'        =>$row['referer'],
                            'order_time'     => local_date($GLOBALS['_CFG']['time_format'], $row['add_time']),
                            'order_status'   => $row['order_status'],
                            'total_fee'      => price_format($row['total_fee']),
                            'handler'        => $row['handler']);
           
        }
    }
    //$smarty->assign('helps',      get_shop_help());
    $smarty->assign('action_type',  $type);
    $merge  = get_user_merge($user_id);
    $smarty->assign('merge',  $merge);
    $smarty->assign('pager',  $pager);
    $smarty->assign('orders', $orders);
    
    
    $smarty->display('user_transaction.html');
}
/* 查看订单详情 */
elseif ($action == 'order_detail') {
    include_once('../includes/lib_transaction.php');
    include_once( '../includes/lib_payment.php');
    include_once('../includes/lib_order.php');
    include_once('../includes/lib_clips.php');
assign_template();
    $order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

    /* 订单详情 */
    $order = get_order_detail($order_id, $user_id,$_SESSION['lang_s']);
    if ($order === false)
    {
        $err->show($_LANG['back_home_lnk'], './');

        exit;
    }

    /* 是否显示添加到购物车 */
    if ($order['extension_code'] != 'group_buy' && $order['extension_code'] != 'exchange_goods')
    {
        $smarty->assign('allow_to_cart', 1);
    }
    //$order['invoice_no'];//单号
	if(isset($order['invoice_no']))
	{
		$key = 'OplEdeVw2753';                        // 客户授权key
    $customer = '618F910EA272AA382698E655E8CEB9F5';                   // 查询公司编号
    $param = array (
        'com' => 'shunfeng',             // 快递公司编码
        'num' => $order['invoice_no'],     // 快递单号
        'phone' => $order['tel'],                // 手机号
        'from' => '',                 // 出发地城市
        'to' => '',                   // 目的地城市
        'resultv2' => '1',            // 开启行政区域解析
        'show' => '0',                // 返回格式：0：json格式（默认），1：xml，2：html，3：text
        'order' => 'desc'             // 返回结果排序:desc降序（默认）,asc 升序
    );
    //请求参数
    $post_data = array();
    $post_data['customer'] = $customer;
    $post_data['param'] = json_encode($param, JSON_UNESCAPED_UNICODE);
    $sign = md5($post_data['param'].$key.$post_data['customer']);
    $post_data['sign'] = strtoupper($sign);
    
    $url = 'https://poll.kuaidi100.com/poll/query.do';    // 实时查询请求地址	
	// 发送post请求
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_HEADER, 0);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post_data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    $result = curl_exec($ch);
    // 第二个参数为true，表示格式化输出json
    $test = json_decode($result, true);
	$mes_string = '';
	if($test['message']=='ok')
	{
		$mes_string = '<br/>';
		if(isset($test['data']))
		{
		foreach($test['data'] as $key=>$value)
		{
			$mes_string .= $value['time'].'                '.$value['context'].'                 '.$value['status'].'<br/>';
		}
		}else
		{
			$mes_string = '暫時沒有配送信息！';
		}
	}
	$order['shipping_sf_mes'] = $mes_string;
	}
    if($order['shipping_sf']>0)
    {
    	$sql = "select * from ".$GLOBALS['ecs']->table('shipping_sf')." where id=".$order['shipping_sf'];
    	$sf = $GLOBALS['db']->getRow($sql);
    	$order['code']= $sf['code'];
		
    	$order['shipping_name']= $sf['sf_name'];
		
    	$order['address']= $sf['address'];
    }
    $sql = "select * from ".$GLOBALS['ecs']->table('order_goods')." where order_id = $order_id and fuwu = 1";
    $fuwu_list = $GLOBALS['db']->getAll($sql);
    $is_fuwu = 0;
    foreach($fuwu_list as $v){
        if($v['goods_number'] != $v['use_number']){
            $is_fuwu = 1;
            break;
        }
    }
    $smarty->assign('is_fuwu', $is_fuwu);
    /* 订单商品 */
    $goods_list = order_goods($order_id,$_SESSION['lang_s']);

    $dl_pd = 0;
    if($order['dl_surplus']>0||$order['dl_surplus_no']>0)
    {
        $dl_pd = 1;
    }
    $order['dl_pd'] = $dl_pd;
    $dl_goods_total = 0;
    $fdl_goods_total = 0;
    foreach ($goods_list AS $key => $value)
    {
		if(isset($value['goods_attr_shuru']))
		{
			$goods_list[$key]['goods_attr_shuru'] = str_replace(",", "\n", strip_tags($value['goods_attr_shuru']));
		}
        $dl_goods = 0;
        $sql = " SELECT dl_goods FROM ".$GLOBALS['ecs']->table('goods')." WHERE goods_id=".$value['goods_id'];
        $dl_goods = $GLOBALS['db']->getOne($sql);
        if($dl_pd==1&&$dl_goods==1)
        {
            $dl_goods_total = $dl_goods_total + ($value['goods_price']*$value['goods_number']);
            $goods_list[$key]['market_price'] ='HKD $'.$value['market_price'];
            $goods_list[$key]['goods_price']  = 'HKD $'.$value['goods_price'];
            $goods_list[$key]['subtotal']     = 'HKD $'.$value['subtotal'];
            //以下3条数据为手机版所需
            $shop_price_rate = get_price_area($value['goods_id'],0,'shop_price',0,0,4);//取地区价格
            $goods_list[$key]['shop_price_formated']   = 'HKD $ '.$shop_price_rate;
            $goods_list[$key]['volume_price_list'] = get_volume_price_list($value['goods_id'], '1',0,4);      
        }else 
        {
            $fdl_goods_total = $fdl_goods_total + ($value['goods_price']*$value['goods_number']);
            $goods_list[$key]['market_price'] = price_format($value['market_price'], false);
            $goods_list[$key]['goods_price']  = price_format($value['goods_price'], false);
            $goods_list[$key]['subtotal']     = price_format($value['subtotal'], false);
            //以下3条数据为手机版所需
            $shop_price_rate = get_price_area($value['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']);//取地区价格
            $goods_list[$key]['shop_price_formated']   = price_format($shop_price_rate);
            $goods_list[$key]['volume_price_list'] = get_volume_price_list($value['goods_id'], '1',0,$_SESSION['area_rate_id']);  
        }
        
        $goods_list[$key]['yh']           = floatval($value['market_price']) - floatval($value['goods_price']);
        $goods_list[$key]['img']          = get_image_path($value['goods_id'],$GLOBALS['db']->getOne("select goods_thumb from ".$GLOBALS['ecs']->table('goods').
            " where goods_id =".$value['goods_id']));
        $goods_list[$key]['frwu_num'] = 0;
        if(!empty($value['fuwu']) && !empty($value['goods_sn'])){
            $goods_list[$key]['frwu_num'] = $value['goods_number'] - $value['use_number'];
        }

        if(!empty($value['goods_attr'])){
            $new_str = str_replace("\n",",",$value['goods_attr']);
            $new_attr = array_filter(explode(',',$new_str));
            $goods_attr = '';
            foreach ($new_attr as $ka => $va) {
                $goods_attr .= '<span>'. $va .'</span>';
            }
            $goods_list[$key]['goods_attr'] = $goods_attr;
        }
        
        //为手机版所需
        $goods_list[$key]['promotion'] = get_promotion_info($value['goods_id']);
        
    }

   
     /* 设置能否修改使用余额数 */
    if ($order['order_amount'] > 0)
    {
        if ($order['order_status'] == OS_UNCONFIRMED || $order['order_status'] == OS_CONFIRMED)
        {
            $user = user_info($order['user_id']);
            if ($user['user_money'] + $user['credit_line'] > 0)
            {
                $smarty->assign('allow_edit_surplus', 1);
                $smarty->assign('max_surplus', sprintf($_LANG['max_surplus'], price_format($user['user_money'])));
            }
        }
    }
    /*能使用代理预存款扣预存款扣费*/
    if($dl_pd==1)
    {
        if($order['dl_surplus_no']>0)
        {
            $user = user_info($order['user_id']);
            if($user['dl_money']>0)
            {
                $smarty->assign('allow_edit_surplus_dl', 1);
                $smarty->assign('max_surplus_dl','HKD $'.$user['dl_money']);
            }
        }
    }
    if($order['dl_surplus_no']>0||$order['fdl_surplus_no']>0)
    {
        $user = user_info($order['user_id']);
        if($user['dlfcmoney']>0)
        {
            $smarty->assign('allow_edit_surplus_dlfc', 1);
            $smarty->assign('max_surplus_dlfc','HKD $'.$user['dlfcmoney']);
        }
    }
    
    $order['dlfc_surplus'] = $order['dlfcmoney_hk'] + $order['dlfcmoney_area_hk'];
    $order['dlfc_surplus_format'] = 'HKD $'.$order['dlfc_surplus']; 
    $order['dl_goods_total'] = 'HKD $'.$dl_goods_total;
    $order['fdl_goods_total'] = price_format($fdl_goods_total);
    $order['dl_surplus_no'] = 'HKD $'.$order['dl_surplus_no'];
    $order['fdl_surplus_no'] = price_format($order['fdl_surplus_no']);
    /* 未发货，未付款时允许更换支付方式 */
    if ($order['order_amount'] > 0 && $order['pay_status'] == PS_UNPAYED && $order['shipping_status'] == SS_UNSHIPPED)
    {
        $payment_list = available_payment_list(false, 0, true,$_SESSION['lang_s']);

        /* 过滤掉当前支付方式和余额支付方式 */
        if(is_array($payment_list))
        {
            foreach ($payment_list as $key => $payment)
            {
                if ($payment['pay_id'] == $order['pay_id'] || $payment['pay_code'] == 'balance')
                {
                    unset($payment_list[$key]);
                }
            }
        }
        $smarty->assign('payment_list', $payment_list);
    }

    /* 订单 支付 配送 状态语言项 */
    $order['pay_status_value'] = $order['pay_status'];
    $order['order_status'] = $_LANG['os'][$order['order_status']];
    $order['pay_status'] = $_LANG['ps'][$order['pay_status']];
    $order['shipping_status'] = $_LANG['ss'][$order['shipping_status']];
    $order['add_time'] = local_date($GLOBALS['_CFG']['time_format'], $order['add_time']);
    $order['country'] = $db->getOne("SELECT region_name FROM ".$ecs->table('region')." WHERE region_id='".$order['country']."'");           
    $order['province'] = $db->getOne("SELECT region_name FROM ".$ecs->table('region')." WHERE region_id='".$order['province']."'");   
    $order['city'] = $db->getOne("SELECT region_name FROM ".$ecs->table('region')." WHERE region_id='".$order['city']."'"); 

    $smarty->assign('order',      $order);

    $smarty->assign('goods_list', $goods_list);
   
    $smarty->assign('lang',  $_LANG);
    $smarty->display('user_transaction.html');
    //$smarty->display('user_orderetails.html');
}
/* 取消订单 */
elseif ($action == 'cancel_order')
{
    include_once(ROOT_PATH . 'includes/lib_transaction.php');
    include_once(ROOT_PATH . 'includes/lib_order.php');

    $order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
    if (cancel_order($order_id, $_SESSION['user_id']))
    {
        ecs_header("Location: user.php?act=order_list\n");
        exit;
    }
}

/* 确认收货 */
elseif ($action == 'affirm_received')
{
    include_once(ROOT_PATH . 'includes/lib_transaction.php');

    $order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
    $_LANG['buyer'] = '买家';
    if (affirm_received($order_id, $_SESSION['user_id']))
    {
        ecs_header("Location: user.php?act=order_list\n");
        exit;
    }

}

/* 退出会员中心 */
elseif ($action == 'logout')
{
    if (!isset($back_act) && isset($GLOBALS['_SERVER']['HTTP_REFERER']))
    {
        $back_act = strpos($GLOBALS['_SERVER']['HTTP_REFERER'], 'user.php') ? './index.php' : $GLOBALS['_SERVER']['HTTP_REFERER'];
    }

    $user->logout();
    $Loaction = 'index.php';
    ecs_header("Location: $Loaction\n");

}
/* 显示会员注册界面 */
elseif ($action == 'register')
{    
	assign_template();
    if ((!isset($back_act)||empty($back_act)) && isset($GLOBALS['_SERVER']['HTTP_REFERER']))
    {
        $back_act = strpos($GLOBALS['_SERVER']['HTTP_REFERER'], 'user.php') ? './index.php' : $GLOBALS['_SERVER']['HTTP_REFERER'];
    }
    /* 取出注册扩展字段 */
    $sql = 'SELECT * FROM ' . $ecs->table('reg_fields') . ' WHERE type < 2 AND display = 1 ORDER BY dis_order, id';
    $extend_info_list = $db->getAll($sql);
    $smarty->assign('extend_info_list', $extend_info_list);
    $_SESSION['send_code'] = random(6,1);
    /* 验证码相关设置 */
    if ((intval($_CFG['captcha']) & CAPTCHA_REGISTER) && gd_version() > 0)
    {
        $smarty->assign('enabled_captcha', 1);
        $smarty->assign('rand',            mt_rand());
    }

    $user_rate = $_SESSION['area_rate_id'];
    $smarty->assign('user_rate', $user_rate);
    $smarty->assign('lang',       $_LANG);

    /* 密码提示问题 */
    $smarty->assign('passwd_questions', $_LANG['passwd_questions']);

    /*店鋪列表*/
    $sql="select * from ".$ecs->table('area')." where areaid <>0 and state=1 and AreaExchangeRateId=".$_SESSION['area_rate_id'];
    $area_list = $db->getAll($sql);
	
    $smarty->assign('area_list', $area_list);
    $smarty->assign('action', 'register');
    /* 增加是否关闭注册 */
    $smarty->assign('shop_reg_closed', $_CFG['shop_reg_closed']);
    $smarty->assign('footer', get_footer());
    $smarty->display('user_regist.html');
}
/* 注册会员的处理 */
elseif ($action == 'act_register')
{
    

    
    /* 增加是否关闭注册 */
    if ($_CFG['shop_reg_closed'])
    {
        $smarty->assign('action',     'register');
        $smarty->assign('shop_reg_closed', $_CFG['shop_reg_closed']);
        $smarty->display('user_passport.html');
    }
    else
    {
        clear_cart();
        include_once(ROOT_PATH . 'includes/lib_passport.php');

        $username = isset($_POST['username']) ? trim($_POST['username']) : '';
        $password = isset($_POST['password']) ? trim($_POST['password']) : '';
        $email    = isset($_POST['email']) ? trim($_POST['email']) : '';
        $areaid   = isset($_POST['areaid']) ? intval($_POST['areaid']) : '';
        $user_type = isset($_POST['user_type']) ? intval($_POST['user_type']) : '0';
        $other['msn'] = isset($_POST['extend_field1']) ? $_POST['extend_field1'] : '';
        $other['qq'] = isset($_POST['extend_field2']) ? $_POST['extend_field2'] : '';
        $other['office_phone'] = isset($_POST['extend_field3']) ? $_POST['extend_field3'] : '';
        $other['home_phone'] = isset($_POST['extend_field4']) ? $_POST['extend_field4'] : '';
        $other['mobile_phone'] = isset($_POST['extend_field5']) ? $_POST['extend_field5'] : '';
        $sel_question = empty($_POST['sel_question']) ? '' : $_POST['sel_question'];
        $passwd_answer = isset($_POST['passwd_answer']) ? trim($_POST['passwd_answer']) : '';


        $back_act = isset($_POST['back_act']) ? trim($_POST['back_act']) : '';

        $is_call = isset($_POST['is_call']) ? intval($_POST['is_call']) : 0;

        if(empty($_POST['agreement']))
        {
            show_message_html($_LANG['passport_js']['agreement']);
        }
        if(empty($_POST['extend_field5']))
        {
            show_message_html('手機號不能為空');
        }
        if(empty($_POST['extend_field8']))
        {
            //show_message('國家號不能為空');
        }

        $sql = "select count(*) from ".$GLOBALS['ecs']->table('users')." where user_name = '".$username."'";
        if($GLOBALS['db']->getOne($sql)){
            show_message_html('用户名重复');
        }
        
        if (strlen($username) < 3)
        {
            show_message_html($_LANG['passport_js']['username_shorter']);
        }

        if (strlen($password) < 6)
        {
            show_message_html($_LANG['passport_js']['password_shorter']);
        }

        if (strpos($password, ' ') > 0)
        {
            show_message_html($_LANG['passwd_balnk']);
        }

        /* 验证码检查 */
        if ((intval($_CFG['captcha']) & CAPTCHA_REGISTER) && gd_version() > 0)
        {
            if (empty($_POST['captcha']))
            {
                show_message_html($_LANG['invalid_captcha'], $_LANG['sign_up'], 'user.php?act=register', 'error');
            }

            /* 检查验证码 */
            include_once('includes/cls_captcha.php');

            $validator = new captcha();
            if (!$validator->check_word($_POST['captcha']))
            {
                show_message_html($_LANG['invalid_captcha'], $_LANG['sign_up'], 'user.php?act=register', 'error');
            }
        }
        $other['areaid'] = $areaid;
        if($user_type==1)//代理增加生日
        {
            $birthday = $_POST['birthdayYear'] . '-' .  $_POST['birthdayMonth'] . '-' . $_POST['birthdayDay'];
            $other['birthday']   = $birthday;
        }
        if(empty($is_call)) {
            if (register($username, $password, $email, $other) !== false) {


                if ($user_type == 1)//代理增加身份证号码和身份证照片
                {
                    $sfz_number = $_POST['sfz_number'];
                    $EnglishName = $_POST['EnglishName'];
                    $ChineseName = $_POST['ChineseName'];
                    //**上传图片测试功能
                    $sfz_image_z = $image->upload_image($_FILES['sfz_image_z'], 'bonuslogo'); // 原始图片
                    $sfz_image_b = $image->upload_image($_FILES['sfz_image_b'], 'bonuslogo'); // 原始图片
                    //var_dump($original_img);
                    $sql = 'UPDATE ' . $ecs->table('users') . " SET `sfz_number`= '" . $sfz_number . "' , sfz_image_z='" . $sfz_image_z .
                        "',  sfz_image_b='" . $sfz_image_b . "',birthday='" . $birthday . "' ,EnglishName='" . $EnglishName . "' , ChineseName='" . $ChineseName . "'
                        WHERE `user_id`='" . $_SESSION['user_id'] . "'";
                    $db->query($sql);
                }


                /*把新注册用户的扩展信息插入数据库*/
                $sql = 'SELECT id FROM ' . $ecs->table('reg_fields') . ' WHERE type = 0 AND display = 1 ORDER BY dis_order, id';   //读出所有自定义扩展字段的id
                $fields_arr = $db->getAll($sql);

                $extend_field_str = '';    //生成扩展字段的内容字符串
                foreach ($fields_arr AS $val) {
                    $extend_field_index = 'extend_field' . $val['id'];
                    if (!empty($_POST[$extend_field_index])) {
                        $temp_field_content = strlen($_POST[$extend_field_index]) > 100 ? mb_substr($_POST[$extend_field_index], 0, 99) : $_POST[$extend_field_index];
                        $extend_field_str .= " ('" . $_SESSION['user_id'] . "', '" . $val['id'] . "', '" . $temp_field_content . "'),";
                    }
                }
                $extend_field_str = substr($extend_field_str, 0, -1);

                if ($extend_field_str)      //插入注册扩展数据
                {
                    $sql = 'INSERT INTO ' . $ecs->table('reg_extend_info') . ' (`user_id`, `reg_field_id`, `content`) VALUES' . $extend_field_str;
                    $db->query($sql);
                }

                /* 写入店鋪ID */
                if (!empty($areaid)) {
                    $sql = 'UPDATE ' . $ecs->table('users') . " SET `areaid`= $areaid ,`user_type` =$user_type  WHERE `user_id`='" . $_SESSION['user_id'] . "'";
                    $db->query($sql);
                }
                //绑定推荐人
                if (!empty($_POST['parent_name'])) {
                    $parent = $db->getRow("select user_id,parent_id,user_rank,rank_vip  from " . $ecs->table('users') . " where user_name = '" . $_POST['parent_name'] . "' or email = '" . $_POST['parent_name'] . "' or home_phone='" . $_POST['parent_name'] . "' or mobile_phone='" . $_POST['parent_name'] . "'");
                    if (!empty($parent['user_id']) && !empty($_SESSION['user_id'])) {
                        $wherestring = '';
                        if ($parent['user_rank'] == 1 && $parent['rank_vip'] == 0) {
                            $wherestring = " ,user_rank=1,rank_vip=1 ";
                        }
                        if (!empty($parent['parent_id'])) {

                            if ($parent['parent_id'] != $_SESSION['user_id']) {

                                $sql = "UPDATE " . $ecs->table('users') . " SET parent_id = " . $parent['user_id'] . $wherestring . " WHERE user_id = " . $_SESSION['user_id'];
                                $db->query($sql);
                            }
                        } else {

                            $sql = "UPDATE " . $ecs->table('users') . " SET parent_id = " . $parent['user_id'] . $wherestring . " WHERE user_id = " . $_SESSION['user_id'];
                            $db->query($sql);
                        }
                    }
                }
                /* 写入密码提示问题和答案 */
                if (!empty($passwd_answer) && !empty($sel_question)) {
                    $sql = 'UPDATE ' . $ecs->table('users') . " SET `passwd_question`='$sel_question', `passwd_answer`='$passwd_answer'  WHERE `user_id`='" . $_SESSION['user_id'] . "'";
                    $db->query($sql);
                }

                /* 判断是否需要自动发送注册邮件 */
                if ($GLOBALS['_CFG']['member_email_validate'] && $GLOBALS['_CFG']['send_verify_email']) {
                    send_regiter_hash($_SESSION['user_id']);
                }
                $ucdata = empty($user->ucdata) ? "" : $user->ucdata;
                show_message_html(sprintf($_LANG['register_success'], $username . $ucdata), array($_LANG['back_up_page'], $_LANG['profile_lnk']), array($back_act, 'user.php'), 'info');
            } else {
                $err->show($_LANG['sign_up'], 'user.php?act=register');
            }
        }else{
            if($_POST['tel_code'] == $_SESSION['mobile_code']) {

                $other['user_name'] = $username;
                $other['password'] = $password;
                $other['email'] = $email;
                if ($user_type == 1)//代理增加身份证号码和身份证照片
                {
                    $other['sfz_number'] = $_POST['sfz_number'];
                    $other['EnglishName'] = $_POST['EnglishName'];
                    $other['ChineseName'] = $_POST['ChineseName'];
                    //**上传图片测试功能
                    $other['sfz_image_z'] = $image->upload_image($_FILES['sfz_image_z'], 'bonuslogo'); // 原始图片
                    $other['sfz_image_b'] = $image->upload_image($_FILES['sfz_image_b'], 'bonuslogo'); // 原始图片
                }
                $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('users'), $other, 'UPDATE', "user_id = $is_call");

                /*把新注册用户的扩展信息插入数据库*/
                $sql = 'SELECT id FROM ' . $ecs->table('reg_fields') . ' WHERE type = 0 AND display = 1 ORDER BY dis_order, id';   //读出所有自定义扩展字段的id
                $fields_arr = $db->getAll($sql);

                $extend_field_str = '';    //生成扩展字段的内容字符串
                foreach ($fields_arr AS $val) {
                    $extend_field_index = 'extend_field' . $val['id'];
                    if (!empty($_POST[$extend_field_index])) {
                        $temp_field_content = strlen($_POST[$extend_field_index]) > 100 ? mb_substr($_POST[$extend_field_index], 0, 99) : $_POST[$extend_field_index];
                        $extend_field_str .= " ('" . $is_call . "', '" . $val['id'] . "', '" . $temp_field_content . "'),";
                    }
                }
                $extend_field_str = substr($extend_field_str, 0, -1);

                if ($extend_field_str)      //插入注册扩展数据
                {
                    $sql = 'INSERT INTO ' . $ecs->table('reg_extend_info') . ' (`user_id`, `reg_field_id`, `content`) VALUES' . $extend_field_str;
                    $db->query($sql);
                }
                //绑定推荐人
                if (!empty($_POST['parent_name'])) {
                    $parent = $db->getRow("select user_id,parent_id,user_rank,rank_vip  from " . $ecs->table('users') . " where user_name = '" . $_POST['parent_name'] . "' or email = '" . $_POST['parent_name'] . "' or home_phone='" . $_POST['parent_name'] . "' or mobile_phone='" . $_POST['parent_name'] . "'");
                    if (!empty($parent['user_id']) && !empty($is_call)) {
                        $wherestring = '';
                        if ($parent['user_rank'] == 1 && $parent['rank_vip'] == 0) {
                            $wherestring = " ,user_rank=1,rank_vip=1 ";
                        }
                        if (!empty($parent['parent_id'])) {

                            if ($parent['parent_id'] != $is_call) {

                                $sql = "UPDATE " . $ecs->table('users') . " SET parent_id = " . $parent['user_id'] . $wherestring . " WHERE user_id = " . $is_call;
                                $db->query($sql);
                            }
                        } else {

                            $sql = "UPDATE " . $ecs->table('users') . " SET parent_id = " . $parent['user_id'] . $wherestring . " WHERE user_id = " . $is_call;
                            $db->query($sql);
                        }
                    }
                }

                /* 写入密码提示问题和答案 */
                if (!empty($passwd_answer) && !empty($sel_question)) {
                    $sql = 'UPDATE ' . $ecs->table('users') . " SET `passwd_question`='$sel_question', `passwd_answer`='$passwd_answer'  WHERE `user_id`='" . $is_call . "'";
                    $db->query($sql);
                }

                $ucdata = empty($user->ucdata) ? "" : $user->ucdata;
                show_message_html(sprintf($_LANG['register_success'], $username . $ucdata), array($_LANG['back_up_page'], $_LANG['profile_lnk']), array($back_act, 'user.php'), 'info');
            }
            else{
                $err->show('验证码错误', 'user.php?act=register');
            }
        }
    }
}
elseif ($action == 'user_message')
{
    include_once(ROOT_PATH .'includes/lib_clips.php');
    assign_template();
    $sql = "SELECT dl_pd FROM " . $ecs->table('user_rank') . " WHERE rank_id = '$_SESSION[user_rank]'";
    $row_rank = $db->getOne($sql);

    if($row_rank==1)//判断代理会员
    {
        $sql = "SELECT Empower_img FROM ".$ecs->table('users')." WHERE user_id=".$_SESSION['user_id'];
        $Empower_img = $db->getOne($sql);
        if(empty($Empower_img)||$Empower_img=='')
        {
            $pan = add_dlimage($_SESSION['user_id']);
            if($pan)//资料填全，生成代理证书
            {
                //生成二维码并插入数据库接口调用
                //$bodys = curl_main('http://115.160.142.214/webposnet/Common/EmpowerAuthorizationByuid?user_id='.$_SESSION['user_id']);
                //$bodys = curl_main('http://13.75.95.147/webpostest/Common/EmpowerAuthorizationByuid?user_id='.$_SESSION['user_id']);
                //调用三石那边方法生成代理证书,并更新数据库
            }
        }
    }
    
    
    $smarty->assign('row_rank',        $row_rank);
    
    if ($rank = get_rank_info($_SESSION['lang_s']))
    {
        
        $smarty->assign('rank_name', sprintf($_LANG['your_level'], $rank['rank_name']));
        if (!empty($rank['next_rank_name']))
        {
            $smarty->assign('next_rank_name', sprintf($_LANG['next_level'], $rank['next_rank'] ,$rank['next_rank_name']));
        }
    }
    
    $smarty->assign('info',        get_user_default($user_id,$_SESSION['lang_s']));
    //$smarty->assign('user_notice', $_CFG['user_notice']);
    
    $smarty->display('user_clips.html');
}
/* 收货地址列表界面*/
elseif ($action == 'address_list')
{
    include_once(ROOT_PATH . 'includes/lib_transaction.php');
    include_once(ROOT_PATH . 'languages/' .$_CFG['lang']. '/shopping_flow.php');
    assign_template();
    $smarty->assign('lang',  $_LANG);

    /* 取得国家列表、商店所在国家、商店所在国家的省列表 */
    $smarty->assign('country_list',       get_regions());
    $smarty->assign('shop_province_list', get_regions(1, $_CFG['shop_country']));

    /* 获得用户所有的收货人信息 */
    $consignee_list = get_consignee_list($_SESSION['user_id']);
    
    if (count($consignee_list) < 5 && $_SESSION['user_id'] > 0)
    {
        /* 如果用户收货人信息的总数小于5 则增加一个新的收货人信息 */
        $consignee_list[] = array('country' => $_CFG['shop_country'], 'email' => isset($email) ? $email : '');
    }

    $smarty->assign('countAddress', count($consignee_list));

    foreach ($consignee_list as $region_id => $consignee)
    {
        if(!empty($consignee['best_time'])) {
            $bt_list = explode(',', $consignee['best_time']);
            $bt_value = '';
            foreach($bt_list as $btt){
                $bt_value = $bt_value."<li><span>$btt</span></li>";
            }
            $consignee_list[$region_id]['bt_list'] = $bt_value;
        }
    }
   
    $smarty->assign('consignee_list', $consignee_list);
    

    //取得国家列表，如果有收货人列表，取得省市区列表
    foreach ($consignee_list AS $region_id => $consignee)
    {
        $consignee['country']  = isset($consignee['country'])  ? intval($consignee['country'])  : 0;
        $consignee['province'] = isset($consignee['province']) ? intval($consignee['province']) : 0;
        $consignee['city']     = isset($consignee['city'])     ? intval($consignee['city'])     : 0;

        $province_list[$region_id] = get_regions(1, $consignee['country']);
        $city_list[$region_id]     = get_regions(2, $consignee['province']);
        $district_list[$region_id] = get_regions(3, $consignee['city']);
    }

    /* 获取默认收货ID */
    $address_id  = $db->getOne("SELECT address_id FROM " .$ecs->table('users'). " WHERE user_id='$user_id'");
    $smarty->assign('defaultAdress', $address_id);

   // $smarty->assign('helps',      get_shop_help());
    //赋值于模板
    $smarty->assign('real_goods_count', 1);
    $smarty->assign('shop_country',     $_CFG['shop_country']);
    $smarty->assign('shop_province',    get_regions(1, $_CFG['shop_country']));
    $smarty->assign('province_list',    $province_list);
    $smarty->assign('address',          $address_id);
    $smarty->assign('city_list',        $city_list);
    $smarty->assign('district_list',    $district_list);
    $smarty->assign('currency_format',  $_CFG['currency_format']);
    $smarty->assign('integral_scale',   $_CFG['integral_scale']);
    $smarty->assign('name_of_region',   array($_CFG['name_of_region_1'], $_CFG['name_of_region_2'], $_CFG['name_of_region_3'], $_CFG['name_of_region_4']));

    $smarty->display('user_transaction.html');
}

/* 收货地址详请*/
elseif ($action == 'address_info'){
    include_once( '../includes/lib_transaction.php');
    include_once( '../languages/' .$_CFG['lang']. '/shopping_flow.php');
    $smarty->assign('lang',  $_LANG);
    if(!empty($_REQUEST['address_id'])) {
        $sql = "select * from " . $GLOBALS['ecs']->table('user_address') . " where address_id=" . $_REQUEST['address_id'];;
        $res = $GLOBALS['db']->getRow($sql);
        if (!empty($res['best_time'])) {
            $res['best_time_list'] = explode(',', $res['best_time']);
        }
        $sql = "select address_id from " . $GLOBALS['ecs']->table('users') . " where user_id=" . $_SESSION['user_id'];
        $address_id = $GLOBALS['db']->getOne($sql);
        $res['is_default'] = 0;
        if ($res['address_id'] == $address_id) {
            $res['is_default'] = 1;
        }
    }else{
        $res = array();
        if($_SESSION['area_rate_id'] == 1){
            $res['country'] = 3410;
        }else{
            $res['country'] = 3409;
        }
    }

    $smarty->assign('country_list',       get_regions());
    $smarty->assign('province_list',       get_regions(1, $res['country']));
    $smarty->assign('city_list',       isset($res['province'])   ? get_regions(2, $res['province'])  : array());
    $smarty->assign('district_list',      isset($res['city'])   ? get_regions(3, $res['city'])  : array());
    $smarty->assign('address',          $res);
    $smarty->assign('act',          $act);

    $smarty->display('user_addressList.html');
}

/* 添加/编辑收货地址的处理 */
elseif ($action == 'act_edit_address')
{

    include_once( '../includes/lib_transaction.php');
    include_once( '../languages/' .$_CFG['lang']. '/shopping_flow.php');
    $smarty->assign('lang', $_LANG);

    $address = array(
        'user_id'    => $user_id,
        'address_id' => intval($_POST['address_id']),
        'country'    => isset($_POST['country'])   ? intval($_POST['country'])  : 0,
        'province'   => isset($_POST['province'])  ? intval($_POST['province']) : 0,
        'city'       => isset($_POST['city'])      ? intval($_POST['city'])     : 0,
        'district'   => isset($_POST['district'])  ? intval($_POST['district']) : 0,
        'address'    => isset($_POST['address'])   ? trim($_POST['address'])    : '',
        'consignee'  => isset($_POST['consignee']) ? trim($_POST['consignee'])  : '',
        'email'      => isset($_POST['email'])     ? trim($_POST['email'])      : '',
        'tel'        => isset($_POST['tel'])       ? make_semiangle(trim($_POST['tel'])) : '',
        'mobile'     => isset($_POST['mobile'])    ? make_semiangle(trim($_POST['mobile'])) : '',
        'best_time'  => isset($_POST['best_time']) ? $_POST['best_time']  : '',
        'sign_building' => isset($_POST['sign_building']) ? trim($_POST['sign_building']) : '',
        'zipcode'       => isset($_POST['zipcode'])       ? make_semiangle(trim($_POST['zipcode'])) : '',
        'default'       => isset($_POST['is_default'])       ? intval($_POST['is_default']) : 0,
    );
//var_dump($address);exit();

    if (update_address($address))
    {
        show_message_html($_LANG['edit_address_success'], $_LANG['address_list_lnk'], 'user.php?act=address_list');
    }
}
/* 验证用户邮箱地址是否被注册 */
elseif($action == 'check_email')
{
    $email = trim($_GET['email']);
    if ($user->check_email($email))
    {
        echo 'false';
    }
    else
    {
        echo 'ok';
    }
}
/* 验证用户注册电话是否可以注册 */
elseif($action == 'is_tel') {//改写这个方法，webpos线上填的客户资料有手机号码，没账户密码等信息。需要关联会
    include_once('includes/cls_json.php');
    $json = new JSON;
    $result = '';
    $tel = trim($_GET['tel']);
    $is_face = intval($_GET['is_face']);
    $sql = "select count(*) from " . $GLOBALS['ecs']->table('users') . " where  home_phone ='" . $tel . "' or mobile_phone='" . $tel . "'";
    $re = $GLOBALS['db']->getOne($sql);
    if ($re) {
        $sql = "select user_id,user_name from " . $GLOBALS['ecs']->table('users') . " where  home_phone ='" . $tel . "' or mobile_phone='" . $tel . "'";
        $t = $GLOBALS['db']->getRow($sql);
        if(empty($is_face)) {
            if (empty($t['user_name'])) {
                $result = $t['user_id'];
            } else {
                $result = 1;
            }
        }
        else{
            $result = $t['user_id'];
        }
    } else {
        $result = 0;
    }

    die($json->encode($result));

}
elseif($action == 'is_tel_address'){//改写这个方法，webpos线上填的客户资料有手机号码，没账户密码等信息。需要关联会
	include_once('includes/cls_json.php');
	$json  = new JSON;
	$result='';
	$tel=trim($_GET['tel']);
	if(isset($_GET['is_face']))
	$is_face = intval($_GET['is_face']);
	$sql = "select count(*) from ".$GLOBALS['ecs']->table('users')." where  home_phone ='".$tel."' or mobile_phone='".$tel."'";
	$re = $GLOBALS['db']->getOne($sql);
	if($re){
		$sql = "select user_id,aite_id,user_name,address_id from ".$GLOBALS['ecs']->table('users')." where  home_phone ='".$tel."' or mobile_phone='".$tel."'";
		$t=$GLOBALS['db']->getRow($sql);
		$sql = "SELECT * from" . $GLOBALS['ecs']->table('user_address') . " where address_id =" . $t['address_id'] . " and user_id=" . $t['user_id'];
		$consignee = $GLOBALS['db']->getRow($sql);
		if(isset($consignee['address']))
		{
			$result = $consignee['address'];
		}else
		{
			$result = '';
		}
	}else{
		$result = '';
	}

	die($json->encode($result));
}
elseif($action == 'is_tel_new'){//改写这个方法，webpos线上填的客户资料有手机号码，没账户密码等信息。需要关联会
	include_once('includes/cls_json.php');
	$json  = new JSON;
	$result=array();
	$tel=trim($_GET['tel']);
	$is_face = intval($_GET['is_face']);
	$sql = "select count(*) from ".$GLOBALS['ecs']->table('users')." where  home_phone ='".$tel."' or mobile_phone='".$tel."'";
	$re = $GLOBALS['db']->getOne($sql);
	if($re){
		$sql = "select user_id,aite_id,user_name from ".$GLOBALS['ecs']->table('users')." where  home_phone ='".$tel."' or mobile_phone='".$tel."'";
		$t=$GLOBALS['db']->getRow($sql);
		if(empty($is_face)) {
			if (empty($t['user_name'])) {
				$result['content'] = $t['user_id'];
				$result['type'] = 2;
			} else {
				$result['content'] = 0;
				$result['type'] = 1;
			}
		}
		else{
			if (empty($t['aite_id'])) {
				$result['content'] = $t['user_id'];
				$result['type'] = 3;
			} else {
				$result['content'] = 0;
				$result['type'] = 1;
			}
		}
	}else{
		$result['content'] = 0;
		$result['type'] = 0;
	}

	die($json->encode($result));
}
/* 删除收货地址 */
elseif ($action == 'drop_consignee')
{

    include_once('../includes/lib_transaction.php');

    $consignee_id = intval($_GET['id']);

    if (drop_consignee($consignee_id))
    {
        ecs_header("Location: user.php?act=address_list\n");
        exit;
    }
    else
    {
        show_message($_LANG['del_address_false']);
    }
}

/* 会员充值和提现申请记录 */
elseif ($action == 'account_log')
{
    include_once(ROOT_PATH . 'includes/lib_clips.php');
    assign_template();
    $page = isset($_REQUEST['page']) ? intval($_REQUEST['page']) : 1;

    /* 获取记录条数 */
    $sql = "SELECT COUNT(*) FROM " .$ecs->table('user_account').
           " WHERE user_id = '$user_id'" .
           " AND process_type " . db_create_in(array(SURPLUS_SAVE, SURPLUS_RETURN));
    $record_count = $db->getOne($sql);

    //分页函数
    $pager = get_pager('user.php', array('act' => $action), $record_count, $page);
    
    //获取剩余余额
    $surplus_amount = get_user_surplus($user_id);
    if (empty($surplus_amount))
    {
        $surplus_amount = 0;
    }

    //余额 long

    $user_money = get_user_money($user_id);
    $smarty->assign('user_money',          $user_money);
    //获取余额记录
    $account_log = get_account_log($user_id, $pager['size'], $pager['start']);
    //$smarty->assign('helps',      get_shop_help());
   
    //模板赋值
    $smarty->assign('surplus_amount', price_format($surplus_amount, false));
    $smarty->assign('account_log',    $account_log);
    $smarty->assign('pager',          $pager);
    $smarty->display('user_transaction.html');
}
/* 会员奖金记录 */
elseif ($action == 'dlfc_log')
{
    include_once(ROOT_PATH . 'includes/lib_clips.php');

    assign_template();

    $page = isset($_REQUEST['page']) ? intval($_REQUEST['page']) : 1;

    /* 获取记录条数 */
    $sql = "SELECT COUNT(*) FROM " .$ecs->table('user_account').
    " WHERE user_id = '$user_id'" .
    " AND process_type " . db_create_in(array(SURPLUS_SAVE, SURPLUS_RETURN));
    $record_count = $db->getOne($sql);

    //分页函数
    $pager = get_pager('user.php', array('act' => $action), $record_count, $page);

    //获取剩余余额
    $surplus_amount = get_user_surplus($user_id);
    if (empty($surplus_amount))
    {
        $surplus_amount = 0;
    }

    $sql = "SELECT sum(money) as mon,huobi FROM ".$ecs->table('dlfc_log')." WHERE is_done=1 and user_id=".$_SESSION['user_id']."  group by huobi";//查询已发总奖金数  //按地区统计在算汇率
    $yfjj = $db->getAll($sql);

    $yf_all = 0;
    foreach($yfjj as $y){
        if($y['huobi'] == 2){
            $yf_all +=$y['mon'];
        }else{
            $h=huo_lu_currency($y['huobi'],2);
            $money_y = round($y['mon']*$h,2);
            $yf_all +=$money_y;
        }
    }
    
    $sql = "SELECT sum(money) as mon,huobi FROM ".$ecs->table('dlfc_log')." WHERE is_done=0 and user_id=".$_SESSION['user_id']."  group by huobi";//查询未发奖金数      //按地区统计在算汇率
    $wfjj = $db->getAll($sql);

    $wf_all = 0;
    foreach($wfjj as $y){
        if($y['huobi'] == 2){
            $wf_all +=$y['mon'];
        }else{
            $h=huo_lu_currency($y['huobi'],2);
            $money_y = round($y['mon']*$h,2);
            $wf_all +=$money_y;
        }
    }
    $smarty->assign('yf',          'HKD $ '.$yf_all);
    $smarty->assign('wf',          'HKD $ '.$wf_all);

    //余额 long

    $user_money = get_user_money($user_id);

    $smarty->assign('user_money',          $user_money);
    //获取余额记录
    $account_log = get_account_log($user_id, $pager['size'], $pager['start']);
    //$smarty->assign('helps',      get_shop_help());
     
    //模板赋值
    $smarty->assign('surplus_amount', price_format($surplus_amount, false));
    $smarty->assign('account_log',    $account_log);
    $smarty->assign('pager',          $pager);
    $smarty->display('user_transaction.html');
}
/* 我的现金卷列表 */
elseif ($action == 'bonus')
{
    include_once(ROOT_PATH .'includes/lib_transaction.php');
assign_template();
    $page = isset($_REQUEST['page']) ? intval($_REQUEST['page']) : 1;
    $record_count = $db->getOne("SELECT COUNT(*) FROM " .$ecs->table('user_bonus'). " WHERE user_id = '$user_id'");

    $pager = get_pager('user.php', array('act' => $action), $record_count, $page);
    $bonus = get_user_bouns_list($user_id, $pager['size'], $pager['start']);
    //$smarty->assign('helps',      get_shop_help());
    $smarty->assign('pager', $pager);
    $smarty->assign('bonus', $bonus);
    $smarty->display('user_transaction.html');
}
/* 对会员余额申请的处理 */
elseif ($action == 'act_account')
{
    include_once( '../includes/lib_clips.php');
    include_once( '../includes/lib_order.php');
    $amount = isset($_POST['amount']) ? floatval($_POST['amount']) : 0;
    if ($amount <= 0)
    {
        show_message_html($_LANG['amount_gt_zero']);//請在「金額」欄輸入大於0的數字
    }

    /* 变量初始化 */
    $surplus = array(
        'user_id'      => $user_id,
        'rec_id'       => !empty($_POST['rec_id'])      ? intval($_POST['rec_id'])       : 0,
        'process_type' => isset($_POST['surplus_type']) ? intval($_POST['surplus_type']) : 0,
        'payment_id'   => isset($_POST['payment_id'])   ? intval($_POST['payment_id'])   : 0,
        'user_note'    => isset($_POST['user_note'])    ? trim($_POST['user_note'])      : '',
        'is_dl'        => isset($_POST['dl_type'])      ? intval($_POST['dl_type'])      : 0,
        'amount'       => $amount
    );

    /* 退款申请的处理 */
    if ($surplus['process_type'] == 1)
    {
        /* 判断是否有足够的余额的进行退款的操作 */
        // $sur_amount = get_user_surplus($user_id);
        $sur_amount = get_user_surplus_dlfc($user_id);
        if ($amount > $sur_amount)
        {
            $content = $_LANG['surplus_amount_error'];//您要申請提現的金額超過了您現有的餘額，此操作將不可進行！
            show_message_html($content, $_LANG['back_page_up'], '', 'info');
        }

        //插入会员账目明细
        $amount = '-'.$amount;
        $surplus['payment'] = '提現獎金HKD$ '.$amount;
        $surplus['rec_id']  = insert_user_account($surplus, $amount);

        /* 如果成功提交 */
        if ($surplus['rec_id'] > 0)
        {
            $content = $_LANG['surplus_appl_submit'];//您的提現申請已成功提交，請等待管理員的審核！
            show_message_html($content, $_LANG['back_account_log'], 'user.php?act=account_log', 'info');
        }
        else
        {
            $content = $_LANG['process_false'];//此次操作失敗，請返回重試！
            show_message_html($content, $_LANG['back_page_up'], '', 'info');
        }
    }
    /* 如果是会员预付款，跳转到下一步，进行线上支付的操作 */
    else
    {
        if ($surplus['payment_id'] <= 0)
        {
            show_message($_LANG['select_payment_pls']);//請選擇支付方式
        }

        include_once(ROOT_PATH .'includes/lib_payment.php');

        //获取支付方式名称
        $payment_info = array();
        $payment_info = payment_info($surplus['payment_id']);
        $surplus['payment'] = $payment_info['pay_name'];

        if ($surplus['rec_id'] > 0)
        {
            //更新会员账目明细
            $surplus['rec_id'] = update_user_account($surplus);
        }
        else
        {
            //插入会员账目明细
            $surplus['rec_id'] = insert_user_account($surplus, $amount);
        }

        //取得支付信息，生成支付代码
        $payment = unserialize_config($payment_info['pay_config']);

        //生成伪订单号, 不足的时候补0
        $order = array();
        $order['order_sn']       = $surplus['rec_id'];
        $order['user_name']      = $_SESSION['user_name'];
        $order['surplus_amount'] = $amount;

        //计算支付手续费用
        $payment_info['pay_fee'] = pay_fee($surplus['payment_id'], $order['surplus_amount'], 0);

        //计算此次预付款需要支付的总金额
        $order['order_amount']   = $amount + $payment_info['pay_fee'];

        //记录支付log
        $order['log_id'] = insert_pay_log($surplus['rec_id'], $order['order_amount'], $type=PAY_SURPLUS, 0);

        /* 调用相应的支付方式文件 */
        include_once(ROOT_PATH . 'includes/modules/payment/' . $payment_info['pay_code'] . '.php');

        /* 取得在线支付方式的支付按钮 */
        $pay_obj = new $payment_info['pay_code'];
        $payment_info['pay_button'] = $pay_obj->get_code($order, $payment);

        /* 模板赋值 */
        $smarty->assign('payment', $payment_info);
        $smarty->assign('pay_fee', price_format($payment_info['pay_fee'], false));
        $smarty->assign('amount',  'HKD $'.$amount);
        $smarty->assign('order',   $order);
        $smarty->assign('act',          $act);
        $smarty->display('user_accountLog.html');
    }
}

/* 显示收藏商品列表 */
elseif ($action == 'collection_list')
{
    include_once(ROOT_PATH . 'includes/lib_clips.php');

    $page = isset($_REQUEST['page']) ? intval($_REQUEST['page']) : 1;

    $record_count = $db->getOne("SELECT COUNT(*) FROM " .$ecs->table('collect_goods').
                                " WHERE user_id='$user_id' ORDER BY add_time DESC");

    $pager = get_pager('user.php', array('act' => $action), $record_count, $page);
    $smarty->assign('pager', $pager);
    $smarty->assign('goods_list', get_collection_goods($user_id, $pager['size'], $pager['start']));
    $smarty->assign('url',        $ecs->url());
    $lang_list = array(
        'UTF8'   => $_LANG['charset']['utf8'],
        'GB2312' => $_LANG['charset']['zh_cn'],
        'BIG5'   => $_LANG['charset']['zh_tw'],
    );
    //$smarty->assign('helps',      get_shop_help());
    $smarty->assign('lang_list',  $lang_list);
    $smarty->assign('user_id',  $user_id);
    $smarty->display('user_clips.html');
}

/* 删除收藏的商品 */
elseif ($action == 'delete_collection')
{
    include_once('../includes/lib_clips.php');

    $collection_id = isset($_GET['collection_id']) ? intval($_GET['collection_id']) : 0;

    if ($collection_id > 0)
    {
        $db->query('DELETE FROM ' .$ecs->table('collect_goods'). " WHERE rec_id='$collection_id' AND user_id ='$user_id'" );
    }

    ecs_header("Location: user.php?act=collection_list\n");
    exit;
}
/* 添加收藏商品(ajax) */
elseif ($action == 'collect')
{
    include_once('../includes/cls_json.php');
    $json = new JSON();
    $result = array('error' => 0, 'message' => '');
    $goods_id = $_GET['id'];

    if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] == 0)
    {
        $result['error'] = 1;
        $result['message'] = $_LANG['login_please'];
        die($json->encode($result));
    }
    else
    {
        /* 检查是否已经存在于用户的收藏夹 */
        $sql = "SELECT COUNT(*) FROM " .$GLOBALS['ecs']->table('collect_goods') .
            " WHERE user_id='$_SESSION[user_id]' AND goods_id = '$goods_id'";
        if ($GLOBALS['db']->GetOne($sql) > 0)
        {
            $result['error'] = 1;
            $result['message'] = $GLOBALS['_LANG']['collect_existed'];
            die($json->encode($result));
        }
        else
        {
            $time = gmtime();
            $sql = "INSERT INTO " .$GLOBALS['ecs']->table('collect_goods'). " (user_id, goods_id, add_time)" .
                    "VALUES ('$_SESSION[user_id]', '$goods_id', '$time')";

            if ($GLOBALS['db']->query($sql) === false)
            {
                $result['error'] = 1;
                $result['message'] = $GLOBALS['db']->errorMsg();
                die($json->encode($result));
            }
            else
            {
                $result['error'] = 0;
                $result['message'] = $GLOBALS['_LANG']['collect_success'];
                die($json->encode($result));
            }
        }
    }
}

/* 删除收藏商品(ajax) */
elseif ($action == 'del_collect'){
    include_once('../includes/cls_json.php');
    $json = new JSON();
    $result = array('error' => 0, 'message' => '');
    $goods_id = $_GET['id'];

    if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] == 0)
    {
        $result['error'] = 1;
        $result['message'] = $_LANG['login_please'];
        die($json->encode($result));
    }
    else{
        $sql="delete from ".$GLOBALS['ecs']->table('collect_goods')." where user_id =".$_SESSION['user_id']." and goods_id =".$goods_id;

        if($GLOBALS['db']->query($sql)){
            $result['error'] = 0;
            $result['message'] = "商品收藏刪除成功！";
            die($json->encode($result));
        }
    }
}

/* 显示留言列表 */
elseif ($action == 'message_list')
{
    include_once(ROOT_PATH . 'includes/lib_clips.php');

    $page = isset($_REQUEST['page']) ? intval($_REQUEST['page']) : 1;

    $order_id = empty($_GET['order_id']) ? 0 : intval($_GET['order_id']);
    $order_info = array();
    
    /* 获取用户留言的数量 */
    if ($order_id)
    {
        $sql = "SELECT COUNT(*) FROM " .$ecs->table('feedback').
                " WHERE parent_id = 0 AND order_id = '$order_id' AND user_id = '$user_id'";
        $order_info = $db->getRow("SELECT * FROM " . $ecs->table('order_info') . " WHERE order_id = '$order_id' AND user_id = '$user_id'");
        $order_info['url'] = 'user.php?act=order_detail&order_id=' . $order_id;
    }
    else
    {
        $sql = "SELECT COUNT(*) FROM " .$ecs->table('feedback').
           " WHERE parent_id = 0 AND user_id = '$user_id' AND user_name = '" . $_SESSION['user_name'] . "' AND order_id=0";
    }

    $record_count = $db->getOne($sql);
   
    $act = array('act' => $action);

    if ($order_id != '')
    {
        $act['order_id'] = $order_id;
       
    }
    
    $pager = get_pager('user.php', $act, $record_count, $page, 5);

    //$smarty->assign('helps',      get_shop_help());
    $smarty->assign('message_list', get_message_list($user_id, $_SESSION['user_name'], $pager['size'], $pager['start'], $order_id));
    $smarty->assign('pager',        $pager);
    $smarty->assign('order_info',   $order_info);
    $smarty->display('user_clips.html');
}

/* 添加我的留言 */
elseif ($action == 'act_add_message')
{
    include_once( '../includes/lib_clips.php');

    $message = array(
        'user_id'     => $user_id,
        'user_name'   => $_SESSION['user_name'],
        'user_email'  => $_SESSION['email'],
        'msg_type'    => isset($_POST['msg_type']) ? intval($_POST['msg_type'])     : 0,
        'msg_title'   => isset($_POST['msg_title']) ? trim($_POST['msg_title'])     : '',
        'msg_content' => isset($_POST['msg_content']) ? trim($_POST['msg_content']) : '',
        'order_id'=>empty($_POST['order_id']) ? 0 : intval($_POST['order_id']),
        'upload'      => (isset($_FILES['message_img']['error']) && $_FILES['message_img']['error'] == 0) || (!isset($_FILES['message_img']['error']) && isset($_FILES['message_img']['tmp_name']) && $_FILES['message_img']['tmp_name'] != 'none')
            ? $_FILES['message_img'] : array()
    );

    if (add_message($message))
    {
        show_message_html($_LANG['add_message_success'], $_LANG['message_list_lnk'], 'user.php?act=message_list&order_id=' . $message['order_id'],'info');
    }
    else
    {
        $err->show($_LANG['message_list_lnk'], 'user.php?act=message_list');
    }
}
/* 编辑使用余额支付的处理 */
elseif ($action == 'act_edit_surplus')
{
    /* 检查是否登录 */
    if ($_SESSION['user_id'] <= 0)
    {
        ecs_header("Location: ./\n");
        exit;
    }

    /* 检查订单号 */
    $order_id = intval($_POST['order_id']);
    if ($order_id <= 0)
    {
        ecs_header("Location: ./\n");
        exit;
    }

    /* 检查余额 */
    $surplus = floatval($_POST['surplus']);
    if ($surplus <= 0)
    {
        $err->add($_LANG['error_surplus_invalid']);
        $err->show($_LANG['order_detail'], 'user.php?act=order_detail&order_id=' . $order_id);
    }

    include_once( '../includes/lib_order.php');

    /* 取得订单 */
    $order = order_info($order_id);
    if (empty($order))
    {
        ecs_header("Location: ./\n");
        exit;
    }

    /* 检查订单用户跟当前用户是否一致 */
    if ($_SESSION['user_id'] != $order['user_id'])
    {
        ecs_header("Location: ./\n");
        exit;
    }

    /* 检查订单是否未付款，检查应付款金额是否大于0 */
    if ($order['pay_status'] != PS_UNPAYED || $order['order_amount'] <= 0)
    {
        $err->add($_LANG['error_order_is_paid']);
        $err->show($_LANG['order_detail'], 'user.php?act=order_detail&order_id=' . $order_id);
    }

    /* 计算应付款金额（减去支付费用） */
    $order['order_amount'] -= $order['pay_fee'];

    /* 余额是否超过了应付款金额，改为应付款金额 */
    if ($surplus > $order['order_amount'])
    {
        $surplus = $order['order_amount'];
    }

    /* 取得用户信息 */
    $user = user_info($_SESSION['user_id']);

    /* 用户帐户余额是否足够 */
    if ($surplus > $user['user_money'] + $user['credit_line'])
    {
        $err->add($_LANG['error_surplus_not_enough']);
        $err->show($_LANG['order_detail'], 'user.php?act=order_detail&order_id=' . $order_id);
    }
    
    /* 修改订单，重新计算支付费用 */
    $order['surplus'] += $surplus;
    $order['order_amount'] -= $surplus;
    $order['fdl_surplus_no'] -= $surplus;
    if ($order['order_amount'] > 0)
    {
        $cod_fee = 0;
        if ($order['shipping_id'] > 0)
        {
            $regions  = array($order['country'], $order['province'], $order['city'], $order['district']);
            $shipping = shipping_area_info($order['shipping_id'], $regions);
            if ($shipping['support_cod'] == '1')
            {
                $cod_fee = $shipping['pay_fee'];
            }
        }

        $pay_fee = 0;
        if ($order['pay_id'] > 0)
        {
            $pay_fee = pay_fee($order['pay_id'], $order['order_amount'], $cod_fee);
        }

        $order['pay_fee'] = $pay_fee;
        $order['order_amount'] += $pay_fee;
    }

    /* 如果全部支付，设为已确认、已付款 */
    if ($order['order_amount'] == 0)
    {
        if ($order['order_status'] == OS_UNCONFIRMED)
        {
            $order['order_status'] = OS_CONFIRMED;
            $order['confirm_time'] = gmtime();
        }
        $order['pay_status'] = PS_PAYED;
        $order['pay_time'] = gmtime();
    }
    $order = addslashes_deep($order);
    update_order($order_id, $order);

    /* 更新用户余额 */
    $change_desc = sprintf($_LANG['pay_order_by_surplus'], $order['order_sn']);
    log_account_change($user['user_id'], (-1) * $surplus, 0, 0, 0, $change_desc);

    /* 跳转 */
    ecs_header('Location: user.php?act=order_detail&order_id=' . $order_id . "\n");
    exit;
}
/* 编辑使用預存款余额支付的处理 */
elseif ($action == 'act_edit_surplus_dl')
{
    /* 检查是否登录 */
    if ($_SESSION['user_id'] <= 0)
    {
        ecs_header("Location: ./\n");
        exit;
    }
    
    /* 检查订单号 */
    $order_id = intval($_POST['order_id']);
    if ($order_id <= 0)
    {
        ecs_header("Location: ./\n");
        exit;
    }
    /* 检查余额 */
    $surplus = floatval($_POST['surplus_dl']);
    if ($surplus <= 0)
    {
        $err->add($_LANG['error_surplus_invalid']);
        $err->show($_LANG['order_detail'], 'user.php?act=order_detail&order_id=' . $order_id);
    }
    include_once( '../includes/lib_order.php');
    
    /* 取得订单 */
    $order = order_info($order_id);
    if (empty($order))
    {
        ecs_header("Location: ./\n");
        exit;
    }
    
    /* 检查订单用户跟当前用户是否一致 */
    if ($_SESSION['user_id'] != $order['user_id'])
    {
        ecs_header("Location: ./\n");
        exit;
    }
    
    /* 检查订单是否未付款，检查应付款金额是否大于0 */
    if ($order['pay_status'] != PS_UNPAYED || $order['dl_surplus_no'] <= 0)
    {
        $err->add($_LANG['error_order_is_paid']);
        $err->show($_LANG['order_detail'], 'user.php?act=order_detail&order_id=' . $order_id);
    }
    
    /* 计算应付款金额（减去支付费用） */
    $order['order_amount'] -= $order['pay_fee'];
    
    /* 余额是否超过了应付款金额，改为应付款金额 */
    if ($surplus > $order['order_amount'])
    {
        $surplus = $order['order_amount'];
    }
    
    /* 取得用户信息 */
    $user = user_info($_SESSION['user_id']);
    
    /* 用户帐户余额是否足够 */
    if ($surplus > $user['dl_money'] )
    {
        $err->add($_LANG['error_surplus_not_enough']);
        $err->show($_LANG['order_detail'], 'user.php?act=order_detail&order_id=' . $order_id);
    }
    
    $order['dl_surplus'] += $surplus;
    $order['order_amount'] -= $surplus;
    $order['dl_surplus_no'] -= $surplus;
    if ($order['order_amount'] > 0)
    {
        $cod_fee = 0;
        if ($order['shipping_id'] > 0)
        {
            $regions  = array($order['country'], $order['province'], $order['city'], $order['district']);
            $shipping = shipping_area_info($order['shipping_id'], $regions);
            if ($shipping['support_cod'] == '1')
            {
                $cod_fee = $shipping['pay_fee'];
            }
        }
    
        $pay_fee = 0;
        if ($order['pay_id'] > 0)
        {
            $pay_fee = pay_fee($order['pay_id'], $order['order_amount'], $cod_fee);
        }
    
        $order['pay_fee'] = $pay_fee;
        $order['order_amount'] += $pay_fee;
    }
    
    /* 如果全部支付，设为已确认、已付款 */
    if ($order['order_amount'] == 0)
    {
        if ($order['order_status'] == OS_UNCONFIRMED)
        {
            $order['order_status'] = OS_CONFIRMED;
            $order['confirm_time'] = gmtime();
        }
        $order['pay_status'] = PS_PAYED;
        $order['pay_time'] = gmtime();
    }
    $order = addslashes_deep($order);
    update_order($order_id, $order);
    
    /* 更新用户余额 *///这里需要修改预存款的余额
    $change_desc = sprintf($_LANG['pay_order_by_surplus'].'減少加盟金', $order['order_sn']);
    log_account_change_dl($user['user_id'], (-1) * $surplus, 0, 0, 0, $change_desc);
    
    /* 跳转 */
    ecs_header('Location: user.php?act=order_detail&order_id=' . $order_id . "\n");
    exit;
}
/* 编辑使用獎金余额支付的处理 */
elseif ($action == 'act_edit_surplus_dlfc')
{
    /* 检查是否登录 */
    if ($_SESSION['user_id'] <= 0)
    {
        ecs_header("Location: ./\n");
        exit;
    }

    /* 检查订单号 */
    $order_id = intval($_POST['order_id']);
    if ($order_id <= 0)
    {
        ecs_header("Location: ./\n");
        exit;
    }
    /* 检查余额 */
    $surplus = floatval($_POST['surplus_dlfc']);
    if ($surplus <= 0)
    {
        $err->add($_LANG['error_surplus_invalid']);
        $err->show($_LANG['order_detail'], 'user.php?act=order_detail&order_id=' . $order_id);
    }
    include_once('../includes/lib_order.php');

    /* 取得订单 */
    $order = order_info($order_id);
    if (empty($order))
    {
        ecs_header("Location: ./\n");
        exit;
    }

    /* 检查订单用户跟当前用户是否一致 */
    if ($_SESSION['user_id'] != $order['user_id'])
    {
        ecs_header("Location: ./\n");
        exit;
    }

    /* 检查订单是否未付款，检查应付款金额是否大于0 */
    if ($order['pay_status'] != PS_UNPAYED || $order['order_amount'] <= 0)
    {
        $err->add($_LANG['error_order_is_paid']);
        $err->show($_LANG['order_detail'], 'user.php?act=order_detail&order_id=' . $order_id);
    }

    /* 计算应付款金额（减去支付费用） */
    $order['order_amount'] -= $order['pay_fee'];

    //$surplus 只是港幣   $order['order_amount']可能含有港幣和其他貨幣結合
    $order_amount = $order['order_amount'] ;
    $order_amount = huo_lu_order($_SESSION['area_rate_id'],4)*$order_amount;  //剩下部分轉成港幣
    /* 余额是否超过了应付款金额，改为应付款金额 */
    if ($surplus > $order_amount)
    {
        $surplus = $order_amount;
    }

    /* 取得用户信息 */
    $user = user_info($_SESSION['user_id']);

    /* 用户帐户余额是否足够 */
    if ($surplus > $user['dlfcmoney'] )
    {
        $err->add($_LANG['error_surplus_not_enough']);
        $err->show($_LANG['order_detail'], 'user.php?act=order_detail&order_id=' . $order_id);
    }
    $change_surplus = 0;
    if($order['dl_surplus_no'] >= $surplus)//代理商品沒給的錢大於輸入的數
    {
        $dlfcmoney_hk = $surplus;
        $order['dlfcmoney_hk'] +=  $dlfcmoney_hk;
        $order['dl_surplus_no'] -= $dlfcmoney_hk;
        $order['order_amount'] -= $dlfcmoney_hk;
        $change_surplus = $dlfcmoney_hk;
    }else 
    {
        $surplus = $surplus - $order['dl_surplus_no']; //減去代理未給錢部分，剩餘部分準備給其他商品的錢
        $order['order_amount'] -=$order['dl_surplus_no'];//減去代理商品的數，總數減
        $order['dlfcmoney_hk'] += $order['dl_surplus_no'];//使用了多少獎金，在代理商品上
        $order['dl_surplus_no'] = 0;
        $change_surplus = $order['dl_surplus_no'];
        if($order['order_amount']>0)//剩下其他非代理商品還沒給的錢
        {
            $order_amount = $order['order_amount'] ;
            $order_amount = huo_lu_order($_SESSION['area_rate_id'],4)*$order_amount;  //剩下部分轉成港幣
            if($order_amount<=$surplus)//剩餘部分小於剩下要給的錢，把這部分錢的數替換成剩餘數
            {
                $surplus = $order_amount;
                $order['dlfcmoney_area_hk']  += round($surplus);
                $order['dlfcmoney_area_qt']  += $order['order_amount'];
                $order['fdl_surplus_no'] = 0;
                $order['order_amount'] = 0;  //給完錢了
                $change_surplus = round($change_surplus+$surplus);
            }else //剩餘部分還不夠給非代理的商品情況
            {
                $surplus_qt = huo_lu_order(4,$_SESSION['area_rate_id'])*$surplus;
                $order['order_amount'] -= round($surplus_qt);
                $order['dlfcmoney_area_hk'] += round($surplus);
                $order['dlfcmoney_area_qt'] += round($surplus_qt);
                $order['fdl_surplus_no'] -= round($surplus_qt);
                $change_surplus = round($change_surplus+$surplus);
            }
        }
        
    }
    
    
    
    /*$order['dl_surplus'] += $surplus;
    $order['order_amount'] -= $surplus;
    $order['dl_surplus_no'] -= $surplus;*/
    if ($order['order_amount'] > 0)
    {
        $cod_fee = 0;
        if ($order['shipping_id'] > 0)
        {
            $regions  = array($order['country'], $order['province'], $order['city'], $order['district']);
            $shipping = shipping_area_info($order['shipping_id'], $regions);
            if ($shipping['support_cod'] == '1')
            {
                $cod_fee = $shipping['pay_fee'];
            }
        }

        $pay_fee = 0;
        if ($order['pay_id'] > 0)
        {
            $pay_fee = pay_fee($order['pay_id'], $order['order_amount'], $cod_fee);
        }

        $order['pay_fee'] = $pay_fee;
        $order['order_amount'] += $pay_fee;
    }

    /* 如果全部支付，设为已确认、已付款 */
    if ($order['order_amount'] == 0)
    {
        if ($order['order_status'] == OS_UNCONFIRMED)
        {
            $order['order_status'] = OS_CONFIRMED;
            $order['confirm_time'] = gmtime();
        }
        $order['pay_status'] = PS_PAYED;
        $order['pay_time'] = gmtime();
    }
    
    $order = addslashes_deep($order);
    update_order($order_id, $order);

    /* 更新用户余额 *///这里需要修改预存款的余额
    $change_desc = sprintf($_LANG['pay_order_by_surplus'].'減少獎金', $order['order_sn']);
    log_account_change_dlfc($user['user_id'], (-1) * $change_surplus, 0, 0, 0, $change_desc);

    /* 跳转 */
    ecs_header('Location: user.php?act=order_detail&order_id=' . $order_id . "\n");
    exit;
}
/* 编辑使用余额支付的处理 */
elseif ($action == 'act_edit_payment')
{
    /* 检查是否登录 */
    if ($_SESSION['user_id'] <= 0)
    {
        ecs_header("Location: ./\n");
        exit;
    }

    /* 检查支付方式 */
    $pay_id = intval($_POST['pay_id']);
    if ($pay_id <= 0)
    {
        ecs_header("Location: ./\n");
        exit;
    }

    include_once('../includes/lib_order.php');
    $payment_info = payment_info($pay_id);
    if (empty($payment_info))
    {
        ecs_header("Location: ./\n");
        exit;
    }

    /* 检查订单号 */
    $order_id = intval($_POST['order_id']);
    if ($order_id <= 0)
    {
        ecs_header("Location: ./\n");
        exit;
    }

    /* 取得订单 */
    $order = order_info($order_id);
    if (empty($order))
    {
        ecs_header("Location: ./\n");
        exit;
    }

    /* 检查订单用户跟当前用户是否一致 */
    if ($_SESSION['user_id'] != $order['user_id'])
    {
        ecs_header("Location: ./\n");
        exit;
    }

    /* 检查订单是否未付款和未发货 以及订单金额是否为0 和支付id是否为改变*/
    if ($order['pay_status'] != PS_UNPAYED || $order['shipping_status'] != SS_UNSHIPPED || $order['goods_amount'] <= 0 || $order['pay_id'] == $pay_id)
    {
        ecs_header("Location: user.php?act=order_detail&order_id=$order_id\n");
        exit;
    }

    $order_amount = $order['order_amount'] - $order['pay_fee'];
    $pay_fee = pay_fee($pay_id, $order_amount);
    $order_amount += $pay_fee;

    $sql = "UPDATE " . $ecs->table('order_info') .
           " SET pay_id='$pay_id', pay_name='$payment_info[pay_name]', pay_fee='$pay_fee', order_amount='$order_amount'".
           " WHERE order_id = '$order_id'";
    $db->query($sql);

    /* 跳转 */
    ecs_header("Location: user.php?act=order_detail&order_id=$order_id\n");
    exit;
}
/* 保存订单详情收货地址 */
elseif ($action == 'save_order_address')
{
    include_once('../includes/lib_transaction.php');

    $address = array(
        'consignee' => isset($_POST['consignee']) ? trim($_POST['consignee'])  : '',
        'email'     => isset($_POST['email'])     ? trim($_POST['email'])      : '',
        'address'   => isset($_POST['address'])   ? trim($_POST['address'])    : '',
        'zipcode'   => isset($_POST['zipcode'])   ? make_semiangle(trim($_POST['zipcode'])) : '',
        'tel'       => isset($_POST['tel'])       ? trim($_POST['tel'])        : '',
        'mobile'    => isset($_POST['mobile'])    ? trim($_POST['mobile'])     : '',
        'sign_building' => isset($_POST['sign_building']) ? trim($_POST['sign_building']) : '',
        'best_time' => isset($_POST['best_time']) ? trim($_POST['best_time'])  : '',
        'order_id'  => isset($_POST['order_id'])  ? intval($_POST['order_id']) : 0
        );
    if (save_order_address($address, $user_id))
    {
        ecs_header('Location: user.php?act=order_detail&order_id=' .$address['order_id']. "\n");
        exit;
    }
    else
    {
        $err->show($_LANG['order_list_lnk'], 'user.php?act=order_list&type=order_list');
    }
}
/* 个人资料页面 */
elseif ($action == 'profile')
{
    include_once(ROOT_PATH . 'includes/lib_transaction.php');
assign_template();
    $user_info = get_profile($user_id);

    /* 取出注册扩展字段 */
    $sql = 'SELECT * FROM ' . $ecs->table('reg_fields') . ' WHERE type < 2 AND display = 1 ORDER BY dis_order, id';
    $extend_info_list = $db->getAll($sql);

    $sql = 'SELECT reg_field_id, content ' .
           'FROM ' . $ecs->table('reg_extend_info') .
           " WHERE user_id = $user_id";
    $extend_info_arr = $db->getAll($sql);

    $temp_arr = array();
    foreach ($extend_info_arr AS $val)
    {
        $temp_arr[$val['reg_field_id']] = $val['content'];
    }

    foreach ($extend_info_list AS $key => $val)
    {
        switch ($val['id'])
        {
            case 1:     $extend_info_list[$key]['content'] = $user_info['msn']; break;
            case 2:     $extend_info_list[$key]['content'] = $user_info['qq']; break;
            case 3:     $extend_info_list[$key]['content'] = $user_info['office_phone']; break;
            case 4:     $extend_info_list[$key]['content'] = $user_info['home_phone']; break;
            case 5:     $extend_info_list[$key]['content'] = $user_info['mobile_phone']; break;
            default:    $extend_info_list[$key]['content'] = empty($temp_arr[$val['id']]) ? '' : $temp_arr[$val['id']] ;
        }
    }
    if(!empty($user_info['parent_id'])){
        $parent['name'] = $db->getOne("select user_name from ".$ecs->table('users')." where user_id = ".$user_info['parent_id']);
        $parent['id'] = $user_info['parent_id'];
        $smarty->assign('parent', $parent['name']);
    }
    
    $sql = " SELECT dl_pd FROM ".$ecs->table('user_rank')." WHERE rank_id=".$_SESSION['user_rank'];
    $dl_pd = $db->getOne($sql);
    $smarty->assign('dl_pd',$dl_pd);
    $smarty->assign('extend_info_list', $extend_info_list);
    //$smarty->assign('helps',      get_shop_help());
    
    /* 密码提示问题 */
    $smarty->assign('passwd_questions', $_LANG['passwd_questions']);

    $smarty->assign('profile', $user_info);
    $smarty->display('user_transaction.html');
}

/*解除facebook綁定*/
elseif ($action == 'del_aite'){
    $sql = "update ".$ecs->table('users')." set aite_id = '' where user_id = ".$user_id;
    $db->query($sql);
    show_message_html('解除facebook綁定成功', $_LANG['profile_lnk'], 'user.php?act=profile', 'info');
}
/* 修改个人资料的处理 */
elseif ($action == 'act_edit_profile')
{
    include_once(ROOT_PATH . 'includes/lib_transaction.php');

    $birthday = trim($_POST['birthdayYear']) .'-'. trim($_POST['birthdayMonth']) .'-'.
    trim($_POST['birthdayDay']);
    $email = trim($_POST['email']);
    $sfz_number = isset($_POST['sfz_number']) ? trim($_POST['sfz_number']) : '';
    $other['msn'] = $msn = isset($_POST['extend_field1']) ? trim($_POST['extend_field1']) : '';
    $other['qq'] = $qq = isset($_POST['extend_field2']) ? trim($_POST['extend_field2']) : '';
    $other['office_phone'] = $office_phone = isset($_POST['extend_field3']) ? trim($_POST['extend_field3']) : '';
    $other['home_phone'] = $home_phone = isset($_POST['extend_field4']) ? trim($_POST['extend_field4']) : '';
    $other['mobile_phone'] = $mobile_phone = isset($_POST['extend_field5']) ? trim($_POST['extend_field5']) : '';
    $sel_question = empty($_POST['sel_question']) ? '' : $_POST['sel_question'];
    $passwd_answer = isset($_POST['passwd_answer']) ? trim($_POST['passwd_answer']) : '';

    if(!empty($sfz_number))
    {
        $sql = 'UPDATE ' . $ecs->table('users') . " SET  sfz_number='".$sfz_number."'
                            WHERE `user_id`='" . $_SESSION['user_id'] . "'";
        $db->query($sql);
    }
    $EnglishName = isset($_POST['EnglishName']) ? trim($_POST['EnglishName'])  : '';
    
    if(!empty($EnglishName))
    {
        $sql = 'UPDATE ' . $ecs->table('users') . " SET  EnglishName='".$EnglishName."'
                        WHERE `user_id`='" . $_SESSION['user_id'] . "'";
        $db->query($sql);
    }
    
    $ChineseName = isset($_POST['ChineseName']) ? trim($_POST['ChineseName'])  : ''; ;
    
    if(!empty($ChineseName))
    {
        $sql = 'UPDATE ' . $ecs->table('users') . " SET  ChineseName='".$ChineseName."'
                        WHERE `user_id`='" . $_SESSION['user_id'] . "'";
        $db->query($sql);
    }
    
    if(!empty($_FILES['sfz_image_z']['name'])&&$_FILES['sfz_image_z']['name']!='')
    {
        $sfz_image_z   = $image->upload_image($_FILES['sfz_image_z'],'bonuslogo'); // 原始图片
        //var_dump($original_img);
        $sql = 'UPDATE ' . $ecs->table('users') . " SET  sfz_image_z='".$sfz_image_z."'
                        WHERE `user_id`='" . $_SESSION['user_id'] . "'";
        $db->query($sql);
    }
    if(!empty($_FILES['sfz_image_b']['name'])&&$_FILES['sfz_image_b']['name']!='')
    {
        $sfz_image_b   = $image->upload_image($_FILES['sfz_image_b'],'bonuslogo'); // 原始图片
        //var_dump($original_img);
        $sql = 'UPDATE ' . $ecs->table('users') . " SET   sfz_image_b='".$sfz_image_b."'
                        WHERE `user_id`='" . $_SESSION['user_id'] . "'";
        $db->query($sql);
    }   
    
    /* 更新用户扩展字段的数据 */
    $sql = 'SELECT id FROM ' . $ecs->table('reg_fields') . ' WHERE type = 0 AND display = 1 ORDER BY dis_order, id';   //读出所有扩展字段的id
    $fields_arr = $db->getAll($sql);

    foreach ($fields_arr AS $val)       //循环更新扩展用户信息
    {
        $extend_field_index = 'extend_field' . $val['id'];
        if(isset($_POST[$extend_field_index]))
        {
            $temp_field_content = strlen($_POST[$extend_field_index]) > 100 ? mb_substr(htmlspecialchars($_POST[$extend_field_index]), 0, 99) : htmlspecialchars($_POST[$extend_field_index]);
            $sql = 'SELECT * FROM ' . $ecs->table('reg_extend_info') . "  WHERE reg_field_id = '$val[id]' AND user_id = '$user_id'";
            if ($db->getOne($sql))      //如果之前没有记录，则插入
            {
                $sql = 'UPDATE ' . $ecs->table('reg_extend_info') . " SET content = '$temp_field_content' WHERE reg_field_id = '$val[id]' AND user_id = '$user_id'";
            }
            else
            {
                $sql = 'INSERT INTO '. $ecs->table('reg_extend_info') . " (`user_id`, `reg_field_id`, `content`) VALUES ('$user_id', '$val[id]', '$temp_field_content')";
            }
            $db->query($sql);
        }
    }
    //绑定推荐人
    if(!empty($_POST['parent_name'])){
        $parent = $db->getRow("select user_id,parent_id,user_rank,rank_vip  from ".$ecs->table('users')." where user_name = '".$_POST['parent_name']."' or email = '".$_POST['parent_name']."' or home_phone='".$_POST['parent_name']."' or mobile_phone='".$_POST['parent_name']."'");
        $user_rank = $db->getRow("select user_rank,rank_vip  from ".$ecs->table('users')." where user_id=$user_id");
        
        if(!empty($parent['user_id']) && !empty($user_id)) {
            $wherestring = '';
            if($user_rank['user_rank'] == 1 && $user_rank['$rank_vip']==0)
            {}else 
            {
                if ($parent['user_rank'] == 1&&$parent['rank_vip'] == 0) {
                    $wherestring = " ,user_rank=1,rank_vip=1 ";
                }
            }
            if(!empty($parent['parent_id'])){
                 
                if($parent['parent_id'] !=$user_id){
                     
                    $sql = "UPDATE " . $ecs->table('users') . " SET parent_id = ".$parent['user_id'].$wherestring." WHERE user_id = ".$user_id;
                    $db->query($sql);
                }
            }else{
                 
                $sql = "UPDATE " . $ecs->table('users') . " SET parent_id = ".$parent['user_id'].$wherestring." WHERE user_id = ".$user_id;
                $db->query($sql);
            }
        }
    }
    /* 写入密码提示问题和答案 */
    if (!empty($passwd_answer) && !empty($sel_question))
    {
        $sql = 'UPDATE ' . $ecs->table('users') . " SET `passwd_question`='$sel_question', `passwd_answer`='$passwd_answer'  WHERE `user_id`='" . $_SESSION['user_id'] . "'";
        $db->query($sql);
    }

    if (!empty($office_phone) && !preg_match( '/^[\d|\_|\-|\s]+$/', $office_phone ) )
    {
        show_message_html($_LANG['passport_js']['office_phone_invalid']);
    }
    if (!empty($home_phone) && !preg_match( '/^[\d|\_|\-|\s]+$/', $home_phone) )
    {
         show_message_html($_LANG['passport_js']['home_phone_invalid']);
    }
    if (!is_email($email))
    {
        show_message_html($_LANG['msg_email_format']);
    }
    if (!empty($msn) && !is_email($msn))
    {
         show_message_html($_LANG['passport_js']['msn_invalid']);
    }
    if (!empty($qq) && !preg_match('/^\d+$/', $qq))
    {
         show_message_html($_LANG['passport_js']['qq_invalid']);
    }
  

    $profile  = array(
        'user_id'  => $user_id,
        'email'    => isset($_POST['email']) ? trim($_POST['email']) : '',
        'sex'      => isset($_POST['sex'])   ? intval($_POST['sex']) : 0,
        'birthday' => $birthday,
        'other'    => isset($other) ? $other : array()
        );


    if (edit_profile($profile))
    {
        show_message_html($_LANG['edit_profile_success'], $_LANG['profile_lnk'], 'user.php', 'info');
    }
    else
    {
        if ($user->error == ERR_EMAIL_EXISTS)
        {
            $msg = sprintf($_LANG['email_exist'], $profile['email']);
        }
        else
        {
            $msg = $_LANG['edit_profile_failed'];
        }
        show_message_html($msg, '', '', 'info');
    }
}
/* 修改会员密码 */
elseif ($action == 'act_edit_password')
{
    include_once(ROOT_PATH . 'includes/lib_passport.php');

    $old_password = isset($_POST['old_password']) ? trim($_POST['old_password']) : null;
    $new_password = isset($_POST['new_password']) ? trim($_POST['new_password']) : '';
    $user_id      = isset($_POST['uid'])  ? intval($_POST['uid']) : $user_id;
    $code         = isset($_POST['code']) ? trim($_POST['code'])  : '';

    if (strlen($new_password) < 6)
    {
        show_message_html($_LANG['passport_js']['password_shorter']);
    }

    $user_info = $user->get_profile_by_id($user_id); //论坛记录

    if (($user_info && (!empty($code) && md5($user_info['user_id'] . $_CFG['hash_code'] . $user_info['reg_time']) == $code)) ||
        ($_SESSION['user_id']>0 && $_SESSION['user_id'] == $user_id && $user->check_user($_SESSION['user_name'], $old_password)))
    {

        if ($user->edit_user(array('username'=> (empty($code) ? $_SESSION['user_name'] : $user_info['user_name']), 'old_password'=>$old_password, 'password'=>$new_password), empty($code) ? 0 : 1))
        {
            $sql="UPDATE ".$ecs->table('users'). "SET `ec_salt`='0' WHERE user_id= '".$user_id."'";
            $db->query($sql);
            $rate_id = $_SESSION['area_rate_id'];
            $user->logout();
            $_SESSION['user_id']     = 0;
            $_SESSION['user_name']   = '';
            $_SESSION['email']       = '';
            $_SESSION['user_rank']   = 0;
            $_SESSION['discount']    = 1.00;
            $_SESSION['area_rate_id'] = $rate_id;
          
            show_message_html($_LANG['edit_password_success'], $_LANG['relogin_lnk'], 'user.php?act=login', 'info');
        }
        else
        {
            show_message_html($_LANG['edit_password_failure'], $_LANG['back_page_up'], '', 'info');
        }
    }
    else
    {
        show_message_html($_LANG['edit_password_failure'], $_LANG['back_page_up'], '', 'info');
    }

}
elseif ($action == 'set_default_address')
{

    $address_id = isset($_GET['address_id']) ? intval($_GET['address_id']) : 0;

    if ($address_id > 0)
    {
        $sql = "update ".$GLOBALS['ecs']->table("users")." set address_id ='".$address_id."' where user_id = ".$user_id;
        $GLOBALS['db']->query($sql);
    } 
   
   // ecs_header("Location: user.php?act=address_list\n");
     show_message_html($_LANG['edit_address_success'], $_LANG['address_list_lnk'], 'user.php?act=address_list');
    
}

/* 添加/编辑收货地址的处理 */
elseif ($action == 'act_edit_address')
{
    
    include_once(ROOT_PATH . 'includes/lib_transaction.php');
    include_once(ROOT_PATH . 'languages/' .$_CFG['lang']. '/shopping_flow.php');
    $smarty->assign('lang', $_LANG);

    $address = array(
        'user_id'    => $user_id,
        'address_id' => intval($_POST['address_id']),
        'country'    => isset($_POST['country'])   ? intval($_POST['country'])  : 0,
        'province'   => isset($_POST['province'])  ? intval($_POST['province']) : 0,
        'city'       => isset($_POST['city'])      ? intval($_POST['city'])     : 0,
        'district'   => isset($_POST['district'])  ? intval($_POST['district']) : 0,
        'address'    => isset($_POST['address'])   ? trim($_POST['address'])    : '',
        'consignee'  => isset($_POST['consignee']) ? trim($_POST['consignee'])  : '',
        'email'      => isset($_POST['email'])     ? trim($_POST['email'])      : '',
        'tel'        => isset($_POST['tel'])       ? make_semiangle(trim($_POST['tel'])) : '',
        'mobile'     => isset($_POST['mobile'])    ? make_semiangle(trim($_POST['mobile'])) : '',
        'best_time'  => isset($_POST['best_time']) ? trim($_POST['best_time'])  : '',
        'sign_building' => isset($_POST['sign_building']) ? trim($_POST['sign_building']) : '',
        'zipcode'       => isset($_POST['zipcode'])       ? make_semiangle(trim($_POST['zipcode'])) : '',
        );

    if (update_address($address))
    {
        show_message_html($_LANG['edit_address_success'], $_LANG['address_list_lnk'], 'user.php?act=address_list');
    }
}

/* 删除收货地址 */
elseif ($action == 'drop_consignee')
{

    include_once('includes/lib_transaction.php');

    $consignee_id = intval($_GET['id']);

    if (drop_consignee($consignee_id))
    {
        ecs_header("Location: user.php?act=address_list\n");
        exit;
    }
    else
    {
        show_message_html($_LANG['del_address_false']);
    }
}

/* 验证用户邮箱地址是否被注册 */
elseif($action == 'check_name'){
    include_once('includes/cls_json.php');
    $json = new JSON;
    $name = trim($_GET['name']);
    if ($user->check_user($name))
    {
        $result = 1;
    }
    else
    {
        $result = 0;
    }

    die($json->encode($result));
}

elseif($action == 'check_email1')
{
    include_once('includes/cls_json.php');
    $json = new JSON;
    $email = trim($_GET['email']);
    if ($user->check_email($email))
    {
        $result = 1;
    }
    else
    {
        $result = 0;
    }

    die($json->encode($result));
}
/* ajax 发送验证邮件 */
elseif ($action == 'send_hash_mail')
{
    include_once(ROOT_PATH .'includes/cls_json.php');
    include_once(ROOT_PATH .'includes/lib_passport.php');
    $json = new JSON();
    
    $result = array('error' => 0, 'message' => '', 'content' => '');

    if ($user_id == 0)
    {
        /* 用户没有登录 */
        $result['error']   = 1;
        $result['message'] = $_LANG['login_please'];
        die($json->encode($result));
    }

    if (send_regiter_hash($user_id))
    {
        $result['message'] = $_LANG['validate_mail_ok'];
        die($json->encode($result));
    }
    else
    {
        $result['error'] = 1;
        $result['message'] = $GLOBALS['err']->last_message();
    }

    die($json->encode($result));
}

elseif($action == 'refund_list'){
assign_template();
    $sql="select og.*, o.order_sn, o.shop_pay_yun, o.user_pay_account, o.user_pay_account_ture from ".$GLOBALS['ecs']->table("order_goods")." as og, ".$GLOBALS['ecs']->table("order_info").
        " as o where og.order_id=o.order_id and o.user_id =".$_SESSION['user_id']." and og.refund_status <>0 order by og.refund_add_time desc";

    $list = $GLOBALS['db']->getAll($sql);

    foreach($list as $k=>$v){
        $list[$k]['refund_reason'] = $GLOBALS['db']->getOne("select storereturns_name from ".$GLOBALS['ecs']->table("storereturns")." where storereturns_id = ".$v['refund_reason']);
        if($v['user_pay_account']){
            if($v['user_pay_account_ture']){
                $list[$k]['user_maney']=0;
            }else{
                $list[$k]['user_maney']=$v['user_pay_account'];
            }
        }else{
            $list[$k]['user_maney']=0;
        }
    }
   // $smarty->assign('helps',      get_shop_help());
    $smarty->assign('list', $list);
    //$smarty->assign('action', 'refund_list');
    $smarty->display("user_transaction.html");
}
elseif($action == 'refund_goods'){
    $order_sn = trim($_REQUEST['order_sn']);
    $smarty->assign('order_sn', $order_sn);
    $sql="select order_id from ".$GLOBALS['ecs']->table("order_info")." where order_sn = '".$order_sn."' and user_id = ".$_SESSION['user_id'];
    $order_id = $GLOBALS['db']->getOne($sql);
    if($order_id){
        $order = order_info($order_id);
        $goods_list = order_goods($order_id);
        $order['shipping_status_t'] = ($order['shipping_status'] == SS_SHIPPED_ING) ? SS_PREPARING : $order['shipping_status'];
        $order['order_status_v'] = $GLOBALS['_LANG']['os'][$order['order_status']] . ',' . $GLOBALS['_LANG']['ps'][$order['pay_status']] . ',' . $GLOBALS['_LANG']['ss'][$order['shipping_status_t']];
        if($order['shipping_status'] != 2){
            foreach($goods_list as $k=>$v){
                $goods_list[$k]['refund_status'] = '-1';
            }
        }else{
            if(intval($order['confirm_time'])+3*86400 < gmtime() ){
                foreach($goods_list as $k=>$v){
                    $goods_list[$k]['refund_status'] = '-2';

                }
            }

        }
        $smarty->assign('order', $order);
        $smarty->assign('goods_list', $goods_list);

    }
    else{
        //該用戶沒有該訂單
    }
    //$smarty->assign('action', 'refund_goods');
    $smarty->display("user_transaction.html");
}
//mod by coolvee.com 酷唯软件出品
elseif($action == 'refund')
{
    $rec_id = $_REQUEST['rec_id'];
    $goods = get_order_goods_info($rec_id);
    if($goods['refund_status']>0)
    {
        die("invalid");
    }
    if(!can_refund($goods['order_id']) )
    {
        die("invalid");
    }

    //$refund_reason_arr = array("无理由退货", "质量问题", "与描述不符");
    $sql="select * from ".$GLOBALS['ecs']->table("storereturns");
    $refund_reason_arr = $GLOBALS['db']->getAll($sql);
    $options = array();
    foreach($refund_reason_arr as $v)
    {
        $options[$v['storereturns_id']] = $v['storereturns_name'];
    }

    $sql="select * from ".$GLOBALS['ecs']->table("products")." where goods_id = ".$goods['goods_id']." and areaid = ".$goods['areaid'];//." and product_number > 0";
    $re_cat = $GLOBALS['db']->getAll($sql);

    $cat = str_replace(',','|',$goods['goods_attr_id']);
    foreach( $re_cat as $key=>$vre){
        if(empty($vre['goods_attr'])){
            $re_cat = array();
        }else{
            $re_cat[$key]['goods_attr'] = str_replace('|',',',$vre['goods_attr']);
            $re_cat[$key]['goods_attr_value'] = get_product_value($vre['goods_attr']);
        }
    }

    $smarty->assign('refund_cat', $re_cat);
    $smarty->assign('cat', $cat);
    $smarty->assign('refund_reason_options', $options );
    $smarty->assign('refund_goods', $goods);
    $smarty->assign('order_sn', $goods['order_sn']);
    //$smarty->assign('action', 'refund');
    $smarty->display("user_transaction.html");
}
/* 会员预付款界面 */
elseif ($action == 'account_deposit')
{
    include_once(ROOT_PATH . 'includes/lib_clips.php');
    assign_template();

    $surplus_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    $account    = get_surplus_info($surplus_id);
    
    $payment = get_online_payment_list(false);
    $smarty->assign('payment', $payment );
    $smarty->assign('default_payment_value', $payment[0]['pay_id'] );
    $smarty->assign('default_payment_name', $payment[0]['pay_name']);

    $smarty->assign('order',   $account);
    $smarty->display('user_transaction.html');
}
/* 会员退款申请界面 */
elseif ($action == 'account_raply')
{
    include_once(ROOT_PATH . 'includes/lib_clips.php');
    assign_template();
    $user_money = get_user_money($user_id);

    $smarty->assign('user_money',          $user_money);

    $smarty->display('user_transaction.html');
}
/* 会员账目明细界面 */
elseif ($action == 'account_detail')
{
    include_once(ROOT_PATH . 'includes/lib_clips.php');
    assign_template();
    $page = isset($_REQUEST['page']) ? intval($_REQUEST['page']) : 1;

    $account_type = 'user_money';

    /* 获取记录条数 */
    $sql = "SELECT COUNT(*) FROM " .$ecs->table('account_log').
           " WHERE user_id = '$user_id'" .
           " AND $account_type <> 0 ";
    
    $record_count = $db->getOne($sql);

    //分页函数
    $pager = get_pager('user.php', array('act' => $action), $record_count, $page);

    //获取剩余余额
    $surplus_amount = get_user_surplus($user_id);
    if (empty($surplus_amount))
    {
        $surplus_amount = 0;
    }

    $user_money = get_user_money($user_id);

    $smarty->assign('user_money',          $user_money);

    //获取余额记录
    $account_log = array();
    $sql = "SELECT * FROM " . $ecs->table('account_log') .
           " WHERE user_id = '$user_id'" .
           " AND $account_type <> 0 " .
           " ORDER BY log_id DESC";
   
    $res = $GLOBALS['db']->selectLimit($sql, $pager['size'], $pager['start']);
    while ($row = $db->fetchRow($res))
    {
        $row['change_time'] = local_date($_CFG['date_format'], $row['change_time']);
        $row['type'] = $row[$account_type] > 0 ? $_LANG['account_inc'] : $_LANG['account_dec'];
        if($row['dl_use'] == 1)
        {
            $row['user_money'] = 'HKD $ '.abs($row['user_money']);
        }else 
        {
            $row['user_money'] = price_format(abs($row['user_money']), false);
        }
        $row['frozen_money'] = price_format(abs($row['frozen_money']), false);
        $row['rank_points'] = abs($row['rank_points']);
        $row['pay_points'] = abs($row['pay_points']);
        $row['short_change_desc'] = sub_str($row['change_desc'], 60);
        $row['amount'] = $row[$account_type];
        $account_log[] = $row;
    }

  
    //模板赋值
    $smarty->assign('surplus_amount', price_format($surplus_amount, false));
    $smarty->assign('account_log',    $account_log);
    $smarty->assign('pager',          $pager);
    $smarty->display('user_transaction.html');
}

//用户中心欢迎页
elseif ($action == 'default')
{
    assign_template();

    $record_count = $db->getOne("SELECT COUNT(*) FROM " .$ecs->table('order_info'). " WHERE user_id = '$user_id'");
    $record_count_pay = $db->getOne("SELECT COUNT(*) FROM " .$ecs->table('order_info'). " WHERE user_id = '$user_id'".order_query_sql('await_pay_long'));
    $record_count_ship = $db->getOne("SELECT COUNT(*) FROM " .$ecs->table('order_info'). " WHERE user_id = '$user_id'".order_query_sql('await_ship'));
    $record_count_shipped = $db->getOne("SELECT COUNT(*) FROM " .$ecs->table('order_info'). " WHERE user_id = '$user_id'".order_query_sql('await_shipped'));
    $record_count_shipped_x = $GLOBALS['db']->getOne("SELECT COUNT(*) FROM " .$GLOBALS['ecs']->table('order_info'). " WHERE user_id = '$user_id' ". "AND referer!='' AND referer!='本站' AND referer!='管理員添加'");
    $sql1 = "SELECT * FROM " . $GLOBALS['ecs']->table('order_info') . " AS o , ".$GLOBALS['ecs']->table('order_goods')." as g  WHERE o.user_id = '$user_id' ". "  and o.order_id = g.order_id and g.fuwu=1  GROUP BY o.order_id";
    $record_count_fuwu_order = count($GLOBALS['db']->getAll($sql1));
    $smarty->assign('record_count_fuwu_order',  $record_count_fuwu_order);

    $smarty->assign('record_count',  $record_count);
    $smarty->assign('record_count_pay',  $record_count_pay);
    $smarty->assign('record_count_ship',  $record_count_ship);
    $smarty->assign('record_count_shipped',  $record_count_shipped);
    $smarty->assign('record_count_shipped_x',  $record_count_shipped_x);
    
    $smarty->assign('user_name',        $_SESSION['user_name']);
    
    $smarty->display('user_clips.html');
}

/**
 * 用户中心显示
 */
function show_user_center()
{
    $best_goods = get_recommend_goods('best');
    if (count($best_goods) > 0)
    {
        foreach  ($best_goods as $key => $best_data)
        {
            $best_goods[$key]['shop_price'] = encode_output($best_data['shop_price']);
            $best_goods[$key]['name'] = encode_output($best_data['name']);
        }
    }
    $GLOBALS['smarty']->assign('best_goods' , $best_goods);
    $rank_name = $GLOBALS['db']->getOne('SELECT rank_name FROM ' . $GLOBALS['ecs']->table('user_rank') . ' WHERE rank_id = '.$_SESSION['user_rank']);
    $GLOBALS['smarty']->assign('rank_name', $rank_name);
    $GLOBALS['smarty']->assign('user_info', get_user_info());
    $GLOBALS['smarty']->assign('footer', get_footer());
    $GLOBALS['smarty']->display('user.html');
}

/**
 * 手机注册
 */
function m_register($username, $password, $email, $other = array())
{
    /* 检查username */
    if (empty($username))
    {
        echo '用户名不能为空';
        $Loaction = 'user.php?act=register';
        ecs_header("Location: $Loaction\n");
        return false;
    }

    /* 检查email */
    if (empty($email))
    {
        echo 'emial不能为空';
        $Loaction = 'user.php?act=register';
        ecs_header("Location: $Loaction\n");
        return false;
    }

    /* 检查是否和管理员重名 */
    if (admin_registered($username))
    {
        echo '此用户已存在！';
        $Loaction = 'user.php?act=register';
        ecs_header("Location: $Loaction\n");
        return false;
    }

    if (!$GLOBALS['user']->add_user($username, $password, $email))
    {
        echo '注册失败！';
        $Loaction = 'user.php?act=register';
        ecs_header("Location: $Loaction\n");
        //注册失败
        return false;
    }
    else
    {
        //注册成功

        /* 设置成登录状态 */
        $GLOBALS['user']->set_session($username);
        $GLOBALS['user']->set_cookie($username);

     }

        //定义other合法的变量数组
        $other_key_array = array('msn', 'qq', 'office_phone', 'home_phone', 'mobile_phone');
        $update_data['reg_time'] = local_strtotime(local_date('Y-m-d H:i:s'));
        if ($other)
        {
            foreach ($other as $key=>$val)
            {
                //删除非法key值
                if (!in_array($key, $other_key_array))
                {
                    unset($other[$key]);
                }
                else
                {
                    $other[$key] =  htmlspecialchars(trim($val)); //防止用户输入javascript代码
                }
            }
            $update_data = array_merge($update_data, $other);
        }
        $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('users'), $update_data, 'UPDATE', 'user_id = ' . $_SESSION['user_id']);

        update_user_info();      // 更新用户信息

        return true;

}

/**
 * 查询会员余额的操作记录
 *
 * @access  public
 * @param   int     $user_id    会员ID
 * @param   int     $num        每页显示数量
 * @param   int     $start      开始显示的条数
 * @return  array
 */
function get_account_log_html($user_id, $num, $start)
{
    $account_log = array();
    $sql = 'SELECT * FROM ' .$GLOBALS['ecs']->table('user_account').
        " WHERE user_id = '$user_id'" .
        " AND process_type " . db_create_in(array(SURPLUS_SAVE, SURPLUS_RETURN)) .
        " ORDER BY add_time DESC";
    $res = $GLOBALS['db']->selectLimit($sql, $num, $start);

    $sql = "SELECT r.dl_pd FROM  ".$GLOBALS['ecs']->table('user_rank')." AS r , ".$GLOBALS['ecs']->table('users')." as u WHERE u.user_rank=r.rank_id and u.user_id=".$user_id;
    $dl_pd = $GLOBALS['db']->getOne($sql);

    if ($res)
    {
        while ($rows = $GLOBALS['db']->fetchRow($res))
        {
            $rows['add_time']         = local_date($GLOBALS['_CFG']['date_format'], $rows['add_time']);
            $rows['admin_note']       = nl2br(htmlspecialchars($rows['admin_note']));
            $rows['short_admin_note'] = ($rows['admin_note'] > '') ? sub_str($rows['admin_note'], 30) : 'N/A';
            $rows['user_note']        = nl2br(htmlspecialchars($rows['user_note']));
            $rows['short_user_note']  = ($rows['user_note'] > '') ? sub_str($rows['user_note'], 30) : 'N/A';
            $rows['pay_status']       = ($rows['is_paid'] == 0) ? $GLOBALS['_LANG']['un_confirm'] : $GLOBALS['_LANG']['is_confirm'];
            if($rows['is_dl'] == 0)
            {
                $rows['amount']           = 'HKD $ '.abs($rows['amount']);
            }else
            {
                $rows['amount']           = price_format(abs($rows['amount']), false);
            }
            /* 会员的操作类型： 冲值，提现 */
            if ($rows['process_type'] == 0)
            {
                if($rows['is_dl'] == 0){
                    $rows['type'] = '代理'.$GLOBALS['_LANG']['surplus_type_0'];
                }else{
                    $rows['type'] = '餘額'.$GLOBALS['_LANG']['surplus_type_0'];
                }
            }
            else
            {
                $rows['type'] = $GLOBALS['_LANG']['surplus_type_1'];
            }
            /* 支付方式的ID */
            $sql = 'SELECT pay_id FROM ' .$GLOBALS['ecs']->table('payment').
                " WHERE pay_name = '$rows[payment]' AND enabled = 1";
            $pid = $GLOBALS['db']->getOne($sql);
            /* 如果是预付款而且还没有付款, 允许付款 */
            if (($rows['is_paid'] == 0) && ($rows['process_type'] == 0))
            {
                $rows['handle'] = '<a href="user.php?act=pay&id='.$rows['id'].'&pid='.$pid.'" class="card-link text-warning">'.$GLOBALS['_LANG']['pay'].'</a>';
            }

            //获取需要支付的log_id   long
            $rows['log_id'] = get_paylog_id($rows['id'], $pay_type = PAY_SURPLUS);

            $account_log[] = $rows;
        }

        return $account_log;
    }
    else
    {
        return false;
    }
}

function login_facebook_html()
{
    include_once('../phpsdk5/autoload.php');

    $loginUrl = '';

    $fb = new Facebook\Facebook([
        'app_id' => '1397762930546864', // Replace {app-id} with your app id
        'app_secret' => '01fddb435e8190d6ead0ba4939340ea2',
        'default_graph_version' => 'v2.9',
    ]);

    $helper = $fb->getRedirectLoginHelper();

    $permissions = ['email']; // Optional permissions
    $loginUrl = $helper->getLoginUrl('http://www.qunmara.com/mobile/user.php?act=fboath_login&type=facebook', $permissions);
    return $loginUrl;
}
?>