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

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT,DELETE");
header("Access-Control-Allow-Headers: *");
require('./init.php');

require_once(ROOT_PATH . 'includes/cls_json.php');

require_once(ROOT_PATH . 'includes/inc_constant.php');
require_once(ROOT_PATH . 'includes/cls_ecshop.php');
require_once(ROOT_PATH . 'includes/cls_error.php');
require_once(ROOT_PATH . 'includes/lib_time.php');
require_once(ROOT_PATH . 'includes/lib_base.php');
require_once(ROOT_PATH . 'includes/lib_common.php');
require_once(ROOT_PATH . 'includes/lib_main.php');
require_once(ROOT_PATH . 'includes/lib_insert.php');
require_once(ROOT_PATH . 'includes/lib_goods.php');
require_once(ROOT_PATH . 'includes/lib_article.php');
require_once(ROOT_PATH . 'includes/lib_passport.php');
require_once(ROOT_PATH . 'includes/lib_clips.php');
require_once(ROOT_PATH . 'includes/lib_order.php');
require_once(ROOT_PATH . 'includes/lib_transaction.php');
require_once(ROOT_PATH . 'includes/lib_payment.php');
require_once(ROOT_PATH . 'includes/cls_image.php');

/* 载入语言文件 */
require_once(ROOT_PATH . 'languages/' .$_CFG['lang']. '/user.php');

//$image = new cls_image($_CFG['bgcolor']);

$user = & init_users();//实例化用户对象

$json = new JSON;
if(isset($_REQUEST['type']))
{
	$type = $_REQUEST['type'];
}elseif(isset($_POST['type']))
{
	$type = $_POST['type'];
}else
{
	
	//$result = 'false'.'type-null';
	//$results = array('result'=>$result);
}


$user_list = array();

if(isset($_REQUEST['sess_id']))
{
	
$sess_id = $_REQUEST['sess_id'];

$sql = "SELECT COUNT(*) FROM ".$ecs->table('sessions')." WHERE sesskey='".$sess_id."' ";
if($db->getOne($sql))
{
	define('SESS_ID', $sess_id);
}else
{
	//$result = 'false';
	//$results = array('result_session'=>$result,'data'=>'session_id is null');
exit('session_id is null');
}
//判断session表是否有；
}else
{
	/* 初始化session */
	require(ROOT_PATH . 'includes/cls_session.php');
	$sess_name  = defined("SESS_NAME") ? SESS_NAME : 'ECS_ID';
	$sess       = new cls_session($db, $ecs->table('sessions'), $ecs->table('sessions_data'), $sess_name);

	define('SESS_ID', $sess->get_session_id());
}

if(isset($_SESSION['user_id']))
$user_id = $_SESSION['user_id'];
if($type == 'check_username')//查询用户名是可以注册
{
	$username = $_REQUEST['username'];
	$username = json_str_iconv($username);
	//echo $user->check_user($username);die();
	if (empty($username)||$user->check_user($username) || admin_registered($username))
	{
		$result = 'false';
	}
	else
	{
		$result =  'true';
	}
	$results = array('result'=>$result);
	exit(json_encode($results));
}
elseif($type == 'check_email')//查询注册邮箱是否重复
{
	$email = $_REQUEST['email'];
	$sql = "SELECT COUNT(*) FROM ".$ecs->table('users')." WHERE email='".$email."' ";
	
	if (empty($email)||$db->getOne($sql))
	{
		$result = 'false';
	}
	else
	{
		$result = 'true';
	}
	$results = array('result'=>$result);
	exit(json_encode($results));
}elseif($type == 'check_tel')//查询注册手机号是否重复
{
	$tel = $_REQUEST['mobile'];
	$sql = "SELECT COUNT(*) FROM ".$ecs->table('users')." WHERE mobile_phone='".$tel."' or home_phone='".$tel."' or office_phone='".$tel."' ";
	
	if (empty($tel)||$db->getOne($sql))
	{
		$result = 'false';
	}
	else
	{
		$result = 'true';
	}
	$results = array('result'=>$result);
	exit(json_encode($results));
}
/*
/demo:api/user.php?type=act_login&username=wutest3&password=123456&sess_id=111111111111
*/
elseif ($type == 'act_login') //正常用户登录
{
	$username = isset($_REQUEST['username']) ? trim($_REQUEST['username']) : '';
	$password = isset($_REQUEST['password']) ? trim($_REQUEST['password']) : '';

	if (!empty($password)&&!empty($username)&&$user->login($username, $password,isset($_POST['remember'])))
    {
    	
    	$sql = " SELECT user_id FROM ".$ecs->table('users')." WHERE user_name='".$username."' ";
    	
    	
        update_user_info();
        recalculate_price();

        $result = 'true';
        $user_id = $db->getOne($sql);
    }
    else
    {
        $result = 'false';
        $user_id = 0;
    }
	$resultss = array();
	$resultss['area_rate_id'] = $_SESSION['area_rate_id'];
	if(isset($_SESSION['user_id']))
	{
		$resultss['user_id'] = $_SESSION['user_id'];
	}else{
		$resultss['user_id'] = 0;
	}
	if(isset($_SESSION['user_name']))
	{
		$resultss['user_name'] = $_SESSION['user_name'];
	}else
	{
		$resultss['user_name'] = '';
	}
	if(isset($_SESSION['email']))
	{
		$resultss['email'] = $_SESSION['email'];
	}else
	{
		$resultss['email'] = ''; 
	}
	if(isset($_SESSION['last_time']))
	{
		$resultss['last_time'] = $_SESSION['last_time'];
	}else
	{
		$resultss['last_time'] = 0;
	}
	if(isset($_SESSION['last_ip']))
	{
		$resultss['last_ip'] = $_SESSION['last_ip'];
	}else
	{
		$resultss['last_ip'] = ''; 
	}
	
	if(isset($_SESSION['login_fail']))
	{
		$resultss['login_fail'] = $_SESSION['login_fail'];
	}else
	{
		$resultss['login_fail'] = 0;
	}
	
	$resultss['area_rate_code'] = $_SESSION['area_rate_code'];
	if(isset($_SESSION['login_fail']))
	{
		$resultss['user_rank'] = $_SESSION['user_rank'];
	}else
	{
		$resultss['user_rank'] = 0;
	}
	if(isset($_SESSION['discount']))
	{
		$resultss['discount'] = $_SESSION['discount'];
	}else
	{
		$resultss['discount'] = 1;
	}

	$resultss['session_id'] = SESS_ID;
    $results = array('result'=>$result,'user_id'=>$user_id,'session'=>$resultss);
    exit(json_encode($results));
}
/* 退出会员中心 */
elseif ($type == 'logout')
{
	//$user_rate = $_SESSION['area_rate_id'];
	$user->logout();
	//var_dump($_SESSION);
	$results = array('result'=>true);
	exit(json_encode($results));
}
elseif ($type == 'default')//登陆信息显示处理
{
	$user_id = isset($_REQUEST['user_id']) ? trim($_REQUEST['user_id']) : $_SESSION['user_id'];
	if(empty($user_id))
	{
		$result = 'false';
		$result_message = '用户ID为空';
	}
	else
	{
		$user = get_user_default_app($user_id);
		if($user)//查询用户信息
		{
		
			$result = 'true';
			$result_message = $user;
		}
		else
		{
			$result = 'false';
			$result_message = '查不到该用户';
		}
		
	}

	$results = array('result'=>$result, 'data'=>$result_message);
exit(json_encode($results));
}/*
/demo:api/user.php?type=act_register&username=wutest122443&password=123456&email=12322211@qq.com&areaid=1&code=852&tel=123124234&sess_id=1111111111111111111111
*/
elseif ($type == 'act_register')//注册提交信息处理
{
	$username = isset($_REQUEST['username']) ? trim($_REQUEST['username']) : '';
	$password = isset($_REQUEST['password']) ? trim($_REQUEST['password']) : '';
	$email    = isset($_REQUEST['email']) ? trim($_REQUEST['email']) : '';
	$areaid   = isset($_REQUEST['areaid']) ? intval($_REQUEST['areaid']) : '';
	$parent_name = isset($_REQUEST['parent_name']) ? intval($_REQUEST['parent_name']) : '';//推荐人
	$other = array();
	$other['areaid'] = $areaid;
	$extend_field8 =  isset($_REQUEST['code']) ? intval($_REQUEST['code']) : '';//国家号
	$extend_field5 = isset($_REQUEST['tel']) ? intval($_REQUEST['tel']) : '';// 手机号
	$resultss = array();
	$sql = "select count(*) from ".$GLOBALS['ecs']->table('users')." where user_name = '".$username."'";
	if($GLOBALS['db']->getOne($sql)){
		$result = 'false';
		$result_message = '用户名重复';
	}else 
	{
		if (register($username, $password, $email, $other) == true)//账户插入数据
		{
			$sql = " SELECT user_id FROM ".$ecs->table('users')." WHERE user_name='".$username."' ";
			//更新以及插入其他数据
			$user_id = $db->getOne($sql);
			/* 写入店鋪ID */
			if (!empty($areaid))
			{
				$sql = 'UPDATE ' . $ecs->table('users') . " SET `areaid`= $areaid  WHERE `user_id`='" . $user_id . "'";
				$db->query($sql);
			}
			//绑定推荐人
			if(!empty($parent_name)){
				$parent = $db->getRow("select user_id,parent_id,user_rank,rank_vip  from ".$ecs->table('users')." where user_name = '".$parent_name."' or email = '".$parent_name."' or home_phone='".$parent_name."' or mobile_phone='".$parent_name."'");
				if(!empty($parent['user_id']) && !empty($user_id)) {
					$wherestring = '';
					if ($parent['user_rank'] == 1&&$parent['rank_vip'] == 0) {
						$wherestring = " ,user_rank=1,rank_vip=1 ";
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
			$sql = "UPDATE " . $ecs->table('users') . " SET mobile_phone = ".$extend_field5." WHERE user_id = ".$user_id;
			$db->query($sql);
			//插入手机和国家号
			$sql = 'INSERT INTO '. $ecs->table('reg_extend_info') . ' (`user_id`, `reg_field_id`, `content`) VALUES' . " ('" . $user_id . "', '" . 8 . "', '" . $extend_field8 . "')";
			$db->query($sql);
			$sql = 'INSERT INTO '. $ecs->table('reg_extend_info') . ' (`user_id`, `reg_field_id`, `content`) VALUES' . " ('" . $user_id . "', '" . 5 . "', '" . $extend_field5 . "')";
			$db->query($sql);
			$result = 'true';
			if(isset($_SESSION['area_rate_id']))
			{
				$resultss['area_rate_id'] = $_SESSION['area_rate_id'];
			}else
			{
				$_SESSION['area_rate_id'] = 1;
			}
			$resultss['user_id'] = $_SESSION['user_id'];
			$resultss['user_name'] = $_SESSION['user_name'];

			$resultss['email'] = $_SESSION['email'];
			$resultss['last_time'] = $_SESSION['last_time'];
			$resultss['last_ip'] = $_SESSION['last_ip'];
			$resultss['login_fail'] = $_SESSION['login_fail'];
			if(isset($_SESSION['area_rate_code']))
			{
				$resultss['area_rate_code'] = $_SESSION['area_rate_code'];
			}else
			{
				$_SESSION['area_rate_code'] = 'MOP';
			}
			$resultss['user_rank'] = $_SESSION['user_rank'];
			$resultss['discount'] = $_SESSION['discount'];
			$resultss['session_id'] = SESS_ID;
			$result_message = '注册成功。';
		}else 
		{
			$result = 'false';
			$result_message = '注册失败。';
		}
		

	}
	
	$results = array('result'=>$result, 'data'=>$result_message,'session'=>$resultss);
	exit(json_encode($results));
	

}
/* 验证用户注册邮件 */
elseif ($type == 'validate_email')
{
	
}
//  第三方登录接口facebook
elseif($type == 'fboath')
{
	
}
//处理第三方登录接口facebook
/*  $params = array(
                'scope' => 'email, read_stream, friends_likes',
                'redirect_uri' =>'http://www.qunmara.com/'.'user.php?act=fboath_login&type=facebook&callblock='.urlencode($back_act).'&open='.$open
            );
 * */
elseif($type == 'fboath_login')
{
	include_once(ROOT_PATH . 'includes/fbwebsite/jntoo.php');

	$info['name'] = $_REQUEST["first_name"].$_REQUEST["last_name"];
	$info['sex'] = $_REQUEST['gender'] == 'male' ? '1' : '0';
	$info['email'] = $_REQUEST["email"];
	$info['user_id'] = $_REQUEST['id'];
	$info['rank_id'] = RANK_ID;

	$info_user_id = $type .'_'.$info['user_id']; //  加个标识！！！防止 其他的标识 一样

	$info['name'] = str_replace("'" , "" , $info['name']); // 过滤掉 逗号 不然出错  很难处理   不想去  搞什么编码的了

	$sql = 'SELECT user_id, user_name,password,aite_id,userNo,areaid FROM '.$GLOBALS['ecs']->table('users').' WHERE aite_id = \''.$info_user_id.'\' OR aite_id=\''.$info['user_id'].'\'';

	$count = $GLOBALS['db']->getRow($sql);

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
		$results = array('result'=>'true','facebook_user'=>'1');
	}
	else
	{
		unset($_SESSION['facebook_user']);
		if($count['aite_id'] == $info['user_id'])
		{
			$sql = 'UPDATE '.$GLOBALS['ecs']->table('users')." SET aite_id = '$info_user_id' WHERE aite_id = '$count[aite_id]'";
			$GLOBALS['db']->query($sql);
		}
		if(empty($count['userNo'])){
			$sql = "SELECT shopNo FROM ".$GLOBALS['ecs']->table('area')." WHERE areaid=".$count['areaid'];
			$shopNo = $GLOBALS['db']->getOne($sql);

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
		$results = array('result'=>'true','facebook_user'=>'0','user_id'=>$_SESSION['user_id']);
	}
	$user->set_cookie($info['name']);
	update_user_info();
	recalculate_price();

	exit(json_encode($results));

}
//facebook绑定账号
elseif($type == 'face_user'){
	$info_user = $_SESSION['info'];
	$tel_code = intval($_POST['mobile_code1']);
	$tel_co = $_POST['code1'];
	$tel = $_POST['mobile1'];
	$area_id = intval($_POST['rate']);
	$user_i = intval($_POST['user_i']);
	if(!empty($_SESSION['facebook_email'])){
		if(!empty($_POST['email'])){
			$email = $_POST['email'];
		}
	}else{
		$email = $info_user['email'];
	}

	//var_dump($tel_code,$tel_co,$tel);var_dump($_SESSION);die();
	if(!empty($info_user)){
		if($user_i > 0){
			if($tel_code == $_SESSION['mobile_code'] &&  $tel_co.$tel == $_SESSION['mobile']){
				unset($_SESSION['mobile']);
				unset($_SESSION['mobile_code']);
			}else{

			}
			$sql = "update ".$GLOBALS['ecs']->table("users")." set aite_id = '".$info_user['aite_id']."' where user_id =".$user_i;
			$GLOBALS['db']->query($sql);
			$_SESSION['user_id']=$user_i;
		}else{
			$sql="select count(*) from ".$GLOBALS['ecs']->table('users')." where aite_id = '".$info_user['aite_id']."'";
			$re_num = $GLOBALS['db']->getOne($sql);
			if(empty($re_num)) {
				$sql = "SELECT shopNo FROM " . $GLOBALS['ecs']->table('area') . " WHERE areaid=" . $area_id;
				$shopNo = $GLOBALS['db']->getOne($sql);

				$sql = 'SELECT `GetUserKey`() AS `GetUserKey` ';
				$aid = $GLOBALS['db']->getOne($sql);
				$aid = str_repeat('0', 10 - strlen($aid)) . $aid;
				$shopNo = $shopNo . $aid;

				$sql = 'INSERT INTO ' . $GLOBALS['ecs']->table('users') . '(user_name , password, aite_id , email, sex , reg_time , user_rank ,mobile_phone, is_validated, areaid,userNo) VALUES ' .
					"('" . $info_user['name'] . "' , '" . $info_user['pass'] . "' , '" . $info_user['aite_id'] . "' , '" . $email . "', '" . $info_user['sex'] . "' , '" . gmtime() . "' , '" . $info_user['rank_id'] . "', '$tel' , '1', '$area_id','$shopNo')";
				$GLOBALS['db']->query($sql);
				$_SESSION['user_id'] = $db->insert_id();

				$sql = "insert into " . $GLOBALS['ecs']->table('reg_extend_info') . " (user_id,reg_field_id,content) value ( " . $_SESSION['user_id'] . ", 8, '" . $tel_co . "')";
				$GLOBALS['db']->query($sql);
			}
		}
		unset($_SESSION['facebook_user']);
		unset($_SESSION['facebook_email']);
		update_user_info();
		recalculate_price();

		$results = array('result'=>'true','user_id'=>$_SESSION['user_id']);
	}else{
		$results = array('result'=>'false');
	}

	exit(json_encode($results));
}

elseif($type == 'order_list'){ //用户订单列表
	$user_id = $_REQUEST['user_id'];
	
	
	
	$act = $_REQUEST['act'];

	$page = $_REQUEST['pager']; //起始数
	$size = $_REQUEST['size']; //最大数
	
	
	$_SESSION['user_id'] = $user_id;
   
   $sql = "SELECT * FROM ".$ecs->table('sessions')." WHERE sesskey='".$sess_id."' ";
   $sess_list = $db->getRow($sql);
   $_SESSION['user_name'] = $sess_list['user_name'];
   $_SESSION['user_rank'] = $sess_list['user_rank'];
   $_SESSION['discount'] = $sess_list['discount'];
   $_SESSION['email'] = $sess_list['email'];
	

	$results = array('result'=>'false', 'data'=>'','count'=>0);

	$record_count = $db->getOne("SELECT COUNT(*) FROM " .$ecs->table('order_info'). " WHERE user_id = '$user_id'");
	$record_count_pay = $db->getOne("SELECT COUNT(*) FROM " .$ecs->table('order_info'). " WHERE user_id = '$user_id'".order_query_sql('await_pay_long'));
	$record_count_ship = $db->getOne("SELECT COUNT(*) FROM " .$ecs->table('order_info'). " WHERE user_id = '$user_id'".order_query_sql('await_ship'));
	$record_count_shipped = $db->getOne("SELECT COUNT(*) FROM " .$ecs->table('order_info'). " WHERE user_id = '$user_id'".order_query_sql('await_shipped'));
	$record_count_shipped_x = $GLOBALS['db']->getOne("SELECT COUNT(*) FROM " .$GLOBALS['ecs']->table('order_info'). " WHERE user_id = '$user_id' ". "AND referer!='' AND referer!='本站' AND referer!='管理員添加'");
	$sql1 = "SELECT * FROM " . $GLOBALS['ecs']->table('order_info') . " AS o , ".$GLOBALS['ecs']->table('order_goods')." as g  WHERE o.user_id = '$user_id' ". "  and o.order_id = g.order_id and g.fuwu=1  GROUP BY o.order_id";
	$record_count_fuwu_order = count($GLOBALS['db']->getAll($sql1));

	$count_order['record_count'] = $record_count;//所有訂單
	$count_order['record_count_pay'] = $record_count_pay;//待付款
	$count_order['record_count_ship'] = $record_count_ship;//待發貨
	$count_order['record_count_shipped'] = $record_count_shipped;//待收貨
	$count_order['record_count_shipped_x'] = $record_count_shipped_x;//線下店購買記錄
	$count_order['record_count_fuwu_order'] = $record_count_fuwu_order;//服务订单

	$sql = "SELECT order_id, order_sn, order_status, shipping_status, pay_status, add_time,referer, " .
		"(goods_amount + shipping_fee + insure_fee + pay_fee + pack_fee + card_fee + tax - discount) AS total_fee ".
		" FROM " .$GLOBALS['ecs']->table('order_info') .
		" WHERE user_id = '$user_id' ";
	$record_count = 0;
	$orders = array();
	switch($act){
		case 'order_list':
			$record_count = $db->getOne("SELECT COUNT(*) FROM " .$ecs->table('order_info'). " WHERE user_id = '$user_id'");
			$pager  = get_pager('user.php', array('act' => '11','type'=>'11'), $record_count, $page,$size);
			$orders = get_user_orders($user_id, $pager['size'], $pager['start']);
			foreach($orders as $k=>$v){
				if( $v['pay_status'] == 0){
					$order_pay = get_order_detail_app($v['order_id'], $user_id);
					$orders[$k]['handler'] = $order_pay['pay_online'];
				}
			}
			break;
		case 'await_pay_long':
			$record_count = $db->getOne("SELECT COUNT(*) FROM " .$ecs->table('order_info'). " WHERE user_id = '$user_id'".order_query_sql('await_pay_long'));
			$pager  = get_pager('user.php', array('act' => '11','type'=>'11'), $record_count, $page,$size);
			$res = $GLOBALS['db']->SelectLimit($sql.order_query_sql('await_pay_long')." ORDER BY add_time DESC", $pager['size'], $pager['start']);
			break;
		case 'await_ship':
			$record_count = $db->getOne("SELECT COUNT(*) FROM " .$ecs->table('order_info'). " WHERE user_id = '$user_id'".order_query_sql('await_ship'));
			$pager  = get_pager('user.php', array('act' => '11','type'=>'11'), $record_count, $page,$size);
			$res = $GLOBALS['db']->SelectLimit($sql.order_query_sql('await_ship')." ORDER BY add_time DESC", $pager['size'], $pager['start']);
			break;
		case 'await_shipped':
			$record_count = $db->getOne("SELECT COUNT(*) FROM " .$ecs->table('order_info'). " WHERE user_id = '$user_id'".order_query_sql('await_shipped'));
			$pager  = get_pager('user.php', array('act' => '11','type'=>'11'), $record_count, $page,$size);
			$res = $GLOBALS['db']->SelectLimit($sql.order_query_sql('await_shipped')." ORDER BY add_time DESC", $pager['size'], $pager['start']);
			break;
		case 'await_shipped_x':
			$record_count = $GLOBALS['db']->getOne("SELECT COUNT(*) FROM " .$GLOBALS['ecs']->table('order_info'). " WHERE user_id = '$user_id' ". "AND referer!='' AND referer!='本站' AND referer!='管理員添加'");
			$pager  = get_pager('user.php', array('act' => '11','type'=>'11'), $record_count, $page,$size);
			$res = $GLOBALS['db']->SelectLimit($sql." AND referer!='' AND referer!='本站' AND referer!='管理員添加' "." ORDER BY add_time DESC", $pager['size'], $pager['start']);
			break;
		case 'fuwu_order':
			$sql1 = "SELECT * FROM " . $GLOBALS['ecs']->table('order_info') . " AS o , ".$GLOBALS['ecs']->table('order_goods')." as g  WHERE o.user_id = '$user_id' ". "  and o.order_id = g.order_id and g.fuwu=1  GROUP BY o.order_id";
			$record_count = count($GLOBALS['db']->getAll($sql1));
			$pager  = get_pager('user.php', array('act' => '11','type'=>'11'), $record_count, $page,$size);
			$sql_fuwu = "SELECT o.order_id, o.order_sn,o.order_status, o.shipping_status,o.pay_status, o.add_time,o.referer, " . "(o.goods_amount + o.shipping_fee + o.insure_fee + o.pay_fee + o.pack_fee + o.card_fee + o.tax - o.discount) AS total_fee "." FROM " .$GLOBALS['ecs']->table('order_info') .
				" as o, ".$GLOBALS['ecs']->table('order_goods')." as g  WHERE o.user_id = '$user_id' and o.order_id = g.order_id and g.fuwu = 1  GROUP BY o.order_id  ORDER BY add_time DESC";
			$res = $GLOBALS['db']->SelectLimit($sql_fuwu, $pager['size'], $pager['start']);
			break;
	}

	if(!empty($res)){
		while ($row = $GLOBALS['db']->fetchRow($res))
		{
			$row['order_st'] = $row['order_status'];
			$row['shipping_status'] = ($row['shipping_status'] == SS_SHIPPED_ING) ? SS_PREPARING : $row['shipping_status'];
			$row['order_status'] = $GLOBALS['_LANG']['os'][$row['order_status']] . ',' . $GLOBALS['_LANG']['ps'][$row['pay_status']] . ',' . $GLOBALS['_LANG']['ss'][$row['shipping_status']];

			$num = $GLOBALS['db']->getOne("select sum(goods_number) from".$GLOBALS['ecs']->table('order_goods')." where order_id = ".$row['order_id']);
			switch($act){
				case 'await_pay_long':
					$order_pay = get_order_detail_app($row['order_id'], $user_id);
					$row['handler'] = $order_pay['pay_online'];
					break;
				case 'await_ship':
					$row['handler'] = '已確認';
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
					$num = $GLOBALS['db']->getOne("select sum(goods_number) from".$GLOBALS['ecs']->table('order_goods')." where fuwu=1 and order_id = ".$row['order_id']);
					break;
			}

			$orders[] = array('order_id'       => $row['order_id'],
				'order_sn'       => $row['order_sn'],
				'order_num'      => $num,
				'is_fuwu'        =>$row['is_fuwu'],
				'referer'        =>$row['referer'],
				'order_time'     => local_date($GLOBALS['_CFG']['time_format'], $row['add_time']),
				'order_status'   => $row['order_status'],
				'order_st'       => $row['order_st'],
				'pay_status'       => $row['pay_status'],
				'shipping_status'  => $row['shipping_status'],
				'total_fee'      => price_format($row['total_fee']),
				'total_fee_format' => $row['total_fee'],
				'handler'        => $row['handler']);
		}

	}
	foreach($orders as $k=>$v){
		/* 订单商品 */
		$goods_list = order_goods($v['order_id']);

		foreach ($goods_list AS $key => $value)
		{
			$goods_list[$key]['market_price'] = price_format($value['market_price'], false);
			$goods_list[$key]['goods_price']  = price_format($value['goods_price'], false);
			$goods_list[$key]['subtotal']     = price_format($value['subtotal'], false);
			$goods_list[$key]['yh']           = floatval($value['market_price']) - floatval($value['goods_price']);
			$goods_list[$key]['img']          = get_image_path($value['goods_id'],$GLOBALS['db']->getOne("select goods_thumb from ".$GLOBALS['ecs']->table('goods'). " where goods_id =".$value['goods_id']));
			$goods_list[$key]['frwu_num'] = 0;
			if(!empty($value['fuwu']) && !empty($value['goods_sn'])){
				$goods_list[$key]['frwu_num'] = $value['goods_number'] - $value['use_number'];
			}
		}

		$orders[$k]['goods_list'] = $goods_list;
	}

	$results = array('result'=>'true', 'data'=>$orders,'count'=>$record_count,'count_order'=>$count_order);

	exit(json_encode($results));

} // 用户订单列表

elseif($type == 'order_list_count'){ //用户订单列

	$record_count = $db->getOne("SELECT COUNT(*) FROM " .$ecs->table('order_info'). " WHERE user_id = '$user_id'");
	$record_count_pay = $db->getOne("SELECT COUNT(*) FROM " .$ecs->table('order_info'). " WHERE user_id = '$user_id'".order_query_sql('await_pay_long'));
	$record_count_ship = $db->getOne("SELECT COUNT(*) FROM " .$ecs->table('order_info'). " WHERE user_id = '$user_id'".order_query_sql('await_ship'));
	$record_count_shipped = $db->getOne("SELECT COUNT(*) FROM " .$ecs->table('order_info'). " WHERE user_id = '$user_id'".order_query_sql('await_shipped'));
	$record_count_shipped_x = $GLOBALS['db']->getOne("SELECT COUNT(*) FROM " .$GLOBALS['ecs']->table('order_info'). " WHERE user_id = '$user_id' ". "AND referer!='' AND referer!='本站' AND referer!='管理員添加'");
	$sql1 = "SELECT * FROM " . $GLOBALS['ecs']->table('order_info') . " AS o , ".$GLOBALS['ecs']->table('order_goods')." as g  WHERE o.user_id = '$user_id' ". "  and o.order_id = g.order_id and g.fuwu=1  GROUP BY o.order_id";
	$record_count_fuwu_order = count($GLOBALS['db']->getAll($sql1));

	$count_order['record_count'] = $record_count;//所有訂單
	$count_order['record_count_pay'] = $record_count_pay;//待付款
	$count_order['record_count_ship'] = $record_count_ship;//待發貨
	$count_order['record_count_shipped'] = $record_count_shipped;//待收貨
	$count_order['record_count_shipped_x'] = $record_count_shipped_x;//線下店購買記錄
	$count_order['record_count_fuwu_order'] = strval($record_count_fuwu_order);//服务订单


	$results = array('result'=>'true', 'data'=>$count_order);

	exit(json_encode($results));

} // 用户订单列表

elseif($type == 'order_detail'){
	$user_id = $_SESSION['user_id'];
	$order_id = isset($_REQUEST['order_id']) ? intval($_REQUEST['order_id']) : 0;

	/* 订单详情 */
	$order = get_order_detail_app($order_id, $user_id);

	if ($order === false)
	{
		$results = array('result'=>'false');
		exit(json_encode($results));
	}

	/* 订单商品 */
	$goods_list = order_goods($order_id);

	foreach ($goods_list AS $key => $value)
	{
		$goods_list[$key]['market_price'] = price_format($value['market_price'], false);
		$goods_list[$key]['goods_price']  = price_format($value['goods_price'], false);
		$goods_list[$key]['subtotal']     = price_format($value['subtotal'], false);
		$goods_list[$key]['yh']           = floatval($value['market_price']) - floatval($value['goods_price']);
		$goods_list[$key]['img']          = get_image_path($value['goods_id'],$GLOBALS['db']->getOne("select goods_thumb from ".$GLOBALS['ecs']->table('goods').
			" where goods_id =".$value['goods_id']));
		$goods_list[$key]['frwu_num'] = 0;
		if(!empty($value['fuwu']) && !empty($value['goods_sn'])){
			$goods_list[$key]['fuwu_num'] = $value['goods_number'] - $value['use_number'];
		}
	}

	/* 未发货，未付款时允许更换支付方式 */
	if ($order['order_amount'] > 0 && $order['pay_status'] == PS_UNPAYED && $order['shipping_status'] == SS_UNSHIPPED)
	{
		$payment_list = available_payment_list(false, 0, true);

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

		$order['payment_pay'] = $payment_list;
	}

	/* 订单 支付 配送 状态语言项 */
	$order['pay_status_value'] = $order['pay_status'];
	$order['order_status'] = $_LANG['os'][$order['order_status']];
	$order['pay_status'] = $_LANG['ps'][$order['pay_status']];
	$order['shipping_status'] = $_LANG['ss'][$order['shipping_status']];
	$order['add_time'] = local_date($GLOBALS['_CFG']['time_format'], $order['add_time']);

	$order['goods_list'] = $goods_list;

	$results = array('result'=>'true', 'data'=>$order);
	exit(json_encode($results));
}

/* 保存订单详情收货地址 */
elseif ($type == 'save_order_address')
{
	$user_id = $_SESSION['user_id'];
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
		$results = array('result'=>'true');
	}
	else
	{
		$results = array('result'=>'false');
	}
	exit(json_encode($results));
}

/* 编辑使用余额支付的处理 */
elseif ($type == 'act_edit_surplus')
{
	/* 检查是否登录 */
	if ($_SESSION['user_id'] <= 0)
	{
		$results = array('result'=>'false');
		exit(json_encode($results));
	}

	/* 检查订单号 */
	$order_id = intval($_REQUEST['order_id']);
	if ($order_id <= 0)
	{
		$results = array('result'=>'false');
		exit(json_encode($results));
	}

	/* 检查余额 */
	$surplus = floatval($_REQUEST['surplus']);
	if ($surplus <= 0)
	{
		$results = array('result'=>'false');
		exit(json_encode($results));
	}

	/* 取得订单 */
	$order = order_info($order_id);
	if (empty($order))
	{
		$results = array('result'=>'false');
	}

	/* 检查订单用户跟当前用户是否一致 */
	if ($_SESSION['user_id'] != $order['user_id'])
	{
		$results = array('result'=>'false');
		exit(json_encode($results));
	}

	/* 检查订单是否未付款，检查应付款金额是否大于0 */
	if ($order['pay_status'] != PS_UNPAYED || $order['order_amount'] <= 0)
	{
		$results = array('result'=>'false');
		exit(json_encode($results));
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
		$results = array('result'=>'false');
		exit(json_encode($results));
	}

	/* 修改订单，重新计算支付费用 */
	$order['surplus'] += $surplus;
	$order['order_amount'] -= $surplus;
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

	$results = array('result'=>'true');
	exit(json_encode($results));
}

/* 编辑使用余额支付的处理 */
elseif ($type == 'act_edit_payment')
{
	/* 检查是否登录 */
	if ($_SESSION['user_id'] <= 0)
	{
		$results = array('result'=>'false');
		exit(json_encode($results));
	}

	/* 检查支付方式 */
	$pay_id = intval($_REQUEST['pay_id']);
	if ($pay_id <= 0)
	{
		$results = array('result'=>'false');
		exit(json_encode($results));
	}

	$payment_info = payment_info($pay_id);
	if (empty($payment_info))
	{
		$results = array('result'=>'false');
		exit(json_encode($results));
	}

	/* 检查订单号 */
	$order_id = intval($_REQUEST['order_id']);
	if ($order_id <= 0)
	{
		$results = array('result'=>'false');
		exit(json_encode($results));
	}

	/* 取得订单 */
	$order = order_info($order_id);
	if (empty($order))
	{
		$results = array('result'=>'false');
		exit(json_encode($results));
	}

	/* 检查订单用户跟当前用户是否一致 */
	if ($_SESSION['user_id'] != $order['user_id'])
	{
		$results = array('result'=>'false');
		exit(json_encode($results));
	}

	/* 检查订单是否未付款和未发货 以及订单金额是否为0 和支付id是否为改变*/
	if ($order['pay_status'] != PS_UNPAYED || $order['shipping_status'] != SS_UNSHIPPED || $order['goods_amount'] <= 0 || $order['pay_id'] == $pay_id)
	{
		$results = array('result'=>'false');
		exit(json_encode($results));
	}

	$order_amount = $order['order_amount'] - $order['pay_fee'];
	$pay_fee = pay_fee($pay_id, $order_amount);
	$order_amount += $pay_fee;

	$sql = "UPDATE " . $GLOBALS['ecs']->table('order_info') .
		" SET pay_id='$pay_id', pay_name='$payment_info[pay_name]', pay_fee='$pay_fee', order_amount='$order_amount'".
		" WHERE order_id = '$order_id'";
	$GLOBALS['db']->query($sql);

	$results = array('result'=>'true');
	exit(json_encode($results));
}


/* 取消订单 */
elseif ($type == 'cancel_order')
{

	$order_id = isset($_REQUEST['order_id']) ? intval($_REQUEST['order_id']) : 0;
	$user_id = $_REQUEST['user_id'];

	if (cancel_order($order_id, $user_id))
	{
		$results = array('result'=>'true', 'data'=>'取消成功');
	}
	else
	{
		$results = array('result'=>'false', 'data'=>'取消失败');
	}
	exit(json_encode($results));
}

/* 确认收货 */
elseif ($type == 'affirm_received')
{

	$order_id = isset($_REQUEST['order_id']) ? intval($_REQUEST['order_id']) : 0;

	if (affirm_received($order_id, $user_id))
	{
		$results = array('result'=>'true', 'data'=>'收货成功');
	}
	else
	{
		$results = array('result'=>'false', 'data'=>'收货失败');
	}
	exit(json_encode($results));
}

/*付款*/
elseif($type == 'pay'){

	$order_id = intval($_REQUEST['order_id']);

	$v_oid = $GLOBALS['db']->getOne("SELECT log_id FROM " . $GLOBALS['ecs']->table('pay_log') . " WHERE order_id=" . $order_id . ' AND order_type=1');

	/* 改变订单状态 */
	order_paid($v_oid);

	$results = array('result'=>'true', 'data'=>'付款成功');
	exit(json_encode($results));
}

elseif ($type == 'pay_online')
{
//var_dump($_SERVER);
	//变量初始化
	$surplus_id = isset($_GET['id'])  ? intval($_GET['id'])  : 0;
	$payment_id = isset($_GET['pid']) ? intval($_GET['pid']) : 0;

	if ($surplus_id == 0)
	{
		$results['results'] = 'false';
		exit(json_encode($results));
	}

	//如果原来的支付方式已禁用或者已删除, 重新选择支付方式
	if ($payment_id == 0)
	{
		$results['results'] = 'false';
		exit(json_encode($results));
	}

	//获取单条会员帐目信息
	$order = array();
	$order = get_surplus_info($surplus_id);

	//支付方式的信息
	$payment_info = array();
	$payment_info = payment_info($payment_id);

	/* 如果当前支付方式没有被禁用，进行支付的操作 */
	if (!empty($payment_info))
	{
		//取得支付信息，生成支付代码
		$payment = unserialize_config($payment_info['pay_config']);

		//生成伪订单号
		$order['order_sn'] = $surplus_id;

		//获取需要支付的log_id
		$order['log_id'] = get_paylog_id($surplus_id, $pay_type = PAY_SURPLUS);

		$order['user_name']      = $_SESSION['user_name'];
		$order['surplus_amount'] = $order['amount'];

		//计算支付手续费用
		$payment_info['pay_fee'] = pay_fee($payment_id, $order['surplus_amount'], 0);

		//计算此次预付款需要支付的总金额
		$order['order_amount']   = $order['surplus_amount'] + $payment_info['pay_fee'];

		//如果支付费用改变了，也要相应的更改pay_log表的order_amount
		$order_amount = $GLOBALS['db']->getOne("SELECT order_amount FROM " .$GLOBALS['ecs']->table('pay_log')." WHERE log_id = '$order[log_id]'");
		if ($order_amount <> $order['order_amount'])
		{
			$GLOBALS['db']->query("UPDATE " .$GLOBALS['ecs']->table('pay_log').
				" SET order_amount = '$order[order_amount]' WHERE log_id = '$order[log_id]'");
		}
		$payment_info['pay_code'] = 'paypal_ec_app';
		/* 调用相应的支付方式文件 */
		include_once(ROOT_PATH . 'includes/modules/payment/' . $payment_info['pay_code'] . '.php');

		/* 取得在线支付方式的支付按钮 */
		$pay_obj = new $payment_info['pay_code'];
		//$payment_info['token'] = $pay_obj->get_code($order, $payment,1);
		$payment_info['pay_button'] = $pay_obj->get_code($order, $payment);
		/* 模板赋值 */
		//$smarty->assign('payment', $payment_info);
		$results = array('result'=>'true', 'data'=>$payment_info);


		exit(json_encode($results));
	}
	/* 重新选择支付方式 */
	else
	{
		$results['results'] = 'false';
		exit(json_encode($results));
	}
}

/*用户信息
 * http://115.160.142.214/webpostest/api/user.php?type=profile
 * */
elseif($type == 'profile'){

	$user_id = $_REQUEST['user_id'];
   
   $sql = "SELECT * FROM ".$ecs->table('sessions')." WHERE sesskey='".$sess_id."' ";
   $sess_list = $db->getRow($sql);
   $_SESSION['user_name'] = $sess_list['user_name'];
   $_SESSION['user_rank'] = $sess_list['user_rank'];
   $_SESSION['discount'] = $sess_list['discount'];
   $_SESSION['email'] = $sess_list['email'];
   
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
	$user_info['extend_field'] = $extend_info_list;

	if(!empty($user_info['parent_id'])){
		$parent['name'] = $db->getOne("select user_name from ".$ecs->table('users')." where user_id = ".$user_info['parent_id']);
		$parent['id'] = $user_info['parent_id'];
		$user_info['parent_name'] = $parent['name'];
	}


	$sql = " SELECT dl_pd FROM ".$GLOBALS['ecs']->table('user_rank')." WHERE rank_id=".$_SESSION['user_rank'];
	$dl_pd = $GLOBALS['db']->getOne($sql);

	$user_info['dl_pd'] = $dl_pd;
    $results = array('result'=>'true', 'data'=>$user_info);
	exit(json_encode($results));	
}

/* 修改会员密码 */
elseif ($type == 'act_edit_password')
{
   $user_id  = $_REQUEST['user_id'];
   $sql = "SELECT * FROM ".$ecs->table('sessions')." WHERE sesskey='".$sess_id."' ";
   $sess_list = $db->getRow($sql);
   $_SESSION['user_name'] = $sess_list['user_name'];
   $_SESSION['user_rank'] = $sess_list['user_rank'];
   $_SESSION['discount'] = $sess_list['discount'];
   $_SESSION['email'] = $sess_list['email'];

	$old_password = isset($_POST['old_password']) ? trim($_POST['old_password']) : null;
	$new_password = isset($_POST['new_password']) ? trim($_POST['new_password']) : '';
	$_SESSION['user_id']      = $user_id;
	$code         = isset($_POST['code']) ? trim($_POST['code'])  : '';

	if (strlen($new_password) < 6)
	{
		
		$results = array('result'=>'false','data'=>'密碼太短');
		exit(json_encode($results));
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
			//$user->logout();刪除session_id
			$db->query('DELETE FROM ' .$GLOBALS['ecs']->table('sessions'). " WHERE sesskey='".$sess_id."'" );
			$db->query('DELETE FROM ' .$GLOBALS['ecs']->table('sessions_data'). " WHERE sesskey='".$sess_id."'" );
		
			$_SESSION['area_rate_id'] = $rate_id;
			$results = array('result'=>'true','data'=>'修改成功,重新登錄');
		}
		else
		{
			
			$results = array('result'=>'false','data'=>'密碼修改失敗');
		}
	}
	else
	{
		
		$results = array('result'=>'false','data'=>'密碼修改失敗,舊密碼錯誤');
	}

	exit(json_encode($results));

}

/* 修改个人资料
** http://115.160.142.214/webpostest/api/user.php?type=act_edit_profile
*/
elseif($type == 'act_edit_profile'){
	
	$user_id = $_REQUEST['user_id'];
	$_SESSION['user_id'] = $user_id;
   
   $sql = "SELECT * FROM ".$ecs->table('sessions')." WHERE sesskey='".$sess_id."' ";
   $sess_list = $db->getRow($sql);
   $_SESSION['user_name'] = $sess_list['user_name'];
   $_SESSION['user_rank'] = $sess_list['user_rank'];
   $_SESSION['discount'] = $sess_list['discount'];
   $_SESSION['email'] = $sess_list['email'];
	if(isset($_POST['birthdayYear'])&&isset($_POST['birthdayMonth'])&&isset($_POST['birthdayDay']))
    $birthday = trim($_POST['birthdayYear']) .'-'. trim($_POST['birthdayMonth']) .'-'.
    trim($_POST['birthdayDay']);
	if(isset($_POST['email']))
	{
		$email = $_POST['email'];
	}else
	{
		$email = '';
	}
    if(isset($_POST['sfz_number']))
	{
    $sfz_number = $_POST['sfz_number'];
	}else
	{
		$sfz_number = 0;
	}
    $other['msn'] = $msn = isset($_POST['extend_field1']) ? trim($_POST['extend_field1']) : '';
    $other['qq'] = $qq = isset($_POST['extend_field2']) ? trim($_POST['extend_field2']) : '';
    $other['office_phone'] = $office_phone = isset($_POST['extend_field3']) ? trim($_POST['extend_field3']) : '';
    $other['home_phone'] = $home_phone = isset($_POST['extend_field4']) ? trim($_POST['extend_field4']) : '';
    $other['mobile_phone'] = $mobile_phone = isset($_POST['extend_field5']) ? trim($_POST['extend_field5']) : '';
    $sel_question = empty($_POST['sel_question']) ? '' : $_POST['sel_question'];
    $passwd_answer = isset($_POST['passwd_answer']) ? trim($_POST['passwd_answer']) : '';
	if(!empty($mobile_phone))
	{
		$sql = "SELECT * FROM ".$ecs->table('users')." WHERE mobile_phone='".$mobile_phone."' and user_id<>".$user_id;
		$pmobile = $db->getOne($sql);
		if($pmobile)
		{
			$results = array('result'=>'false', 'data'=>'手機號碼已經存在');
            exit(json_encode($results));
		}
		$sql = 'UPDATE ' . $GLOBALS['ecs']->table('users') . " SET  mobile_phone='".$mobile_phone."'
	        				WHERE `user_id`='" . $_SESSION['user_id'] . "'";
	    $GLOBALS['db']->query($sql);
	}
    if(!empty($sfz_number))
    {
	    $sql = 'UPDATE ' . $GLOBALS['ecs']->table('users') . " SET  sfz_number='".$sfz_number."'
	        				WHERE `user_id`='" . $_SESSION['user_id'] . "'";
	    $GLOBALS['db']->query($sql);
    }
	if(isset($_POST['EnglishName']))
	{
		$EnglishName = $_POST['EnglishName'];
    }else
	{
		$EnglishName = '';
	}
    if(!empty($EnglishName))
    {
    	$sql = 'UPDATE ' . $GLOBALS['ecs']->table('users') . " SET  EnglishName='".$EnglishName."'
        				WHERE `user_id`='" . $_SESSION['user_id'] . "'";
		$GLOBALS['db']->query($sql);
    }
    if(isset($_POST['ChineseName']))
	{
		$ChineseName = $_POST['ChineseName'];
	}else
	{
		$ChineseName ='';
	}
    
    
    if(!empty($ChineseName))
    {
    	$sql = 'UPDATE ' . $GLOBALS['ecs']->table('users') . " SET  ChineseName='".$ChineseName."'
        				WHERE `user_id`='" . $_SESSION['user_id'] . "'";
		$GLOBALS['db']->query($sql);
    }
    
    if(!empty($_FILES['sfz_image_z']['name'])&&$_FILES['sfz_image_z']['name']!='')
    {
    	$sfz_image_z   = $image->upload_image($_FILES['sfz_image_z'],'bonuslogo'); // 原始图片
    	//var_dump($original_img);
    	$sql = 'UPDATE ' . $GLOBALS['ecs']->table('users') . " SET  sfz_image_z='".$sfz_image_z."'
        				WHERE `user_id`='" . $_SESSION['user_id'] . "'";
		$GLOBALS['db']->query($sql);
    }
    if(!empty($_FILES['sfz_image_b']['name'])&&$_FILES['sfz_image_b']['name']!='')
    {
    	$sfz_image_b   = $image->upload_image($_FILES['sfz_image_b'],'bonuslogo'); // 原始图片
    	//var_dump($original_img);
    	$sql = 'UPDATE ' . $GLOBALS['ecs']->table('users') . " SET   sfz_image_b='".$sfz_image_b."'
        				WHERE `user_id`='" . $_SESSION['user_id'] . "'";
		$GLOBALS['db']->query($sql);
    }
    
    /* 更新用户扩展字段的数据 */
    $sql = 'SELECT id FROM ' . $GLOBALS['ecs']->table('reg_fields') . ' WHERE type = 0 AND display = 1 ORDER BY dis_order, id';   //读出所有扩展字段的id
    $fields_arr = $GLOBALS['db']->getAll($sql);

    foreach ($fields_arr AS $val)       //循环更新扩展用户信息
    {
        $extend_field_index = 'extend_field' . $val['id'];
		if(isset($_POST[$extend_field_index]))
		{
		$date[$extend_field_index] = $_POST[$extend_field_index];
        if(isset($_POST[$extend_field_index]))
        {
            $temp_field_content = strlen($_POST[$extend_field_index]) > 100 ? mb_substr(htmlspecialchars($_POST[$extend_field_index]), 0, 99) : htmlspecialchars($_POST[$extend_field_index]);
            $sql = 'SELECT * FROM ' . $GLOBALS['ecs']->table('reg_extend_info') . "  WHERE reg_field_id = '$val[id]' AND user_id = '$user_id'";
            if ($GLOBALS['db']->getOne($sql))      //如果之前没有记录，则插入
            {
                $sql = 'UPDATE ' . $GLOBALS['ecs']->table('reg_extend_info') . " SET content = '$temp_field_content' WHERE reg_field_id = '$val[id]' AND user_id = '$user_id'";
            }
            else
            {
                $sql = 'INSERT INTO '. $GLOBALS['ecs']->table('reg_extend_info') . " (`user_id`, `reg_field_id`, `content`) VALUES ('$user_id', '$val[id]', '$temp_field_content')";
            }
			$GLOBALS['db']->query($sql);
        }
		}
    }
    //绑定推荐人
    if(!empty($_POST['parent_name'])){
    	$parent = $GLOBALS['db']->getRow("select user_id,parent_id,user_rank,rank_vip  from ".$GLOBALS['ecs']->table('users')." where user_name = '".$_POST['parent_name']."' or email = '".$_POST['parent_name']."' or home_phone='".$_POST['parent_name']."' or mobile_phone='".$_POST['parent_name']."'");
    	$user_rank = $GLOBALS['db']->getRow("select user_rank,rank_vip  from ".$GLOBALS['ecs']->table('users')." where user_id=$user_id");
    	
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
    				 
    				$sql = "UPDATE " . $GLOBALS['ecs']->table('users') . " SET parent_id = ".$parent['user_id'].$wherestring." WHERE user_id = ".$user_id;
					$GLOBALS['db']->query($sql);
    			}
    		}else{
    			 
    			$sql = "UPDATE " . $GLOBALS['ecs']->table('users') . " SET parent_id = ".$parent['user_id'].$wherestring." WHERE user_id = ".$user_id;
				$GLOBALS['db']->query($sql);
    		}
    	}
    }
    /* 写入密码提示问题和答案 */
    if (!empty($passwd_answer) && !empty($sel_question))
    {
        $sql = 'UPDATE ' . $GLOBALS['ecs']->table('users') . " SET `passwd_question`='$sel_question', `passwd_answer`='$passwd_answer'  WHERE `user_id`='" . $_SESSION['user_id'] . "'";
		$GLOBALS['db']->query($sql);
    }

    if (!empty($office_phone) && !preg_match( '/^[\d|\_|\-|\s]+$/', $office_phone ) )
    {
        $results = array('result'=>'false', 'data'=>'辦公電話不是一個有效號碼');
        exit(json_encode($results));
    }
    if (!empty($home_phone) && !preg_match( '/^[\d|\_|\-|\s]+$/', $home_phone) )
    {
        $results = array('result'=>'false', 'data'=>'家庭電話不是一個有效號碼');
        exit(json_encode($results));
    }
    if (!is_email($email))
    {
        $results = array('result'=>'false', 'data'=>'郵件地址不合法----'.$email.'----');
        exit(json_encode($results));
    }
    if (!empty($msn) && !is_email($msn))
    {
        $results = array('result'=>'false', 'data'=>'msn地址不是一個有效的郵件地址');
        exit(json_encode($results));
    }
    if (!empty($qq) && !preg_match('/^\d+$/', $qq))
    {
        $results = array('result'=>'false', 'data'=>'QQ號碼不是一個有效的號碼');
        exit(json_encode($results));
    }
    /*if (!empty($mobile_phone) && !preg_match('/^[\d-\s]+$/', $mobile_phone))
    {
        $results = array('result'=>'false', '手機號碼不是一個有效號碼');
        exit(json_encode($results));
    }*/


    $profile  = array(
        'user_id'  => $user_id,
        'email'    => isset($_POST['email']) ? trim($_POST['email']) : '',
        'sex'      => isset($_POST['sex'])   ? intval($_POST['sex']) : 0,
        'birthday' => $birthday,
        'other'    => isset($other) ? $other : array()
        );


    if (edit_profile($profile))
    {
       $results = array('result'=>'true', 'data'=>'您的個人資料已經成功修改',$date);
       exit(json_encode($results));
    }
    else
    {
        if ($user->error == ERR_EMAIL_EXISTS)
        {
            $results = array('result'=>'false', 'data'=>'郵件地址已經存在');
            exit(json_encode($results));
        }
        else
        {
            $results = array('result'=>'false', 'data'=>'修改個人資料操作失敗');
            exit(json_encode($results));
        }
        
    }
}
/*收货地址
 * http://115.160.142.214/webpostest/api/user.php?type=address_list
 * */
elseif($type == 'address_list'){
	
	$_SESSION['user_id'] = $_REQUEST['user_id'];
   
   $sql = "SELECT * FROM ".$ecs->table('sessions')." WHERE sesskey='".$sess_id."' ";
   $sess_list = $db->getRow($sql);
   $_SESSION['user_name'] = $sess_list['user_name'];
   $_SESSION['user_rank'] = $sess_list['user_rank'];
   $_SESSION['discount'] = $sess_list['discount'];
   $_SESSION['email'] = $sess_list['email'];
     
    $consignee_list = get_consignee_list($_SESSION['user_id']);

	$sql = "select address_id from ".$GLOBALS['ecs']->table('users')." where user_id=".$_SESSION['user_id'];
	$address_id = $GLOBALS['db']->getOne($sql);

	foreach($consignee_list as $k=>$v){
		if($v['address_id'] == $address_id){
			$consignee_list[$k]['default']='1';
		}else{
			$consignee_list[$k]['default']='0';
		}
	}
    
    if($consignee_list){
	    $results = array('result'=>'true', 'data'=>$consignee_list);
	    exit(json_encode($results));
    }
    else{
    	$results = array('result'=>'false', 'data'=>'收货地址为空');
    	exit(json_encode($results));
    }
}
elseif ($type == 'set_default_address')//设置默认地址
{
	$user_id = $_REQUEST['user_id'];
   $_SESSION['user_id'] = $user_id;
   $sql = "SELECT * FROM ".$ecs->table('sessions')." WHERE sesskey='".$sess_id."' ";
   $sess_list = $db->getRow($sql);
   $_SESSION['user_name'] = $sess_list['user_name'];
   $_SESSION['user_rank'] = $sess_list['user_rank'];
   $_SESSION['discount'] = $sess_list['discount'];
   $_SESSION['email'] = $sess_list['email'];
    $address_id = isset($_GET['address_id']) ? intval($_GET['address_id']) : 0;

    if ($address_id > 0)
    {
        $sql = "update ".$GLOBALS['ecs']->table("users")." set address_id ='".$address_id."' where user_id = ".$user_id;
	    $GLOBALS['db']->query($sql);
		$results = array('result'=>'true', 'data'=>'设置默认地址成功');
		exit(json_encode($results));
    } else
	{
		$results = array('result'=>'false', 'data'=>'设置默认地址失败');
		exit(json_encode($results));
	}
   
   // ecs_header("Location: user.php?act=address_list\n");
    // show_message($_LANG['edit_address_success'], $_LANG['address_list_lnk'], 'user.php?act=address_list');
    
}
/* 添加/编辑收货地址的处理 
 * http://115.160.142.214/webpostest/api/user.php?type=act_edit_address
 * */
elseif ($type == 'act_edit_address'){

	include_once(ROOT_PATH . 'languages/' .$_CFG['lang']. '/shopping_flow.php');

	
	$_SESSION['user_id'] = $_REQUEST['user_id'];
   
   $sql = "SELECT * FROM ".$ecs->table('sessions')." WHERE sesskey='".$sess_id."' ";
   $sess_list = $db->getRow($sql);
   $_SESSION['user_name'] = $sess_list['user_name'];
   $_SESSION['user_rank'] = $sess_list['user_rank'];
   $_SESSION['discount'] = $sess_list['discount'];
   $_SESSION['email'] = $sess_list['email'];
	if(isset($_REQUEST['address_id']))
	{}else
	{
		$_REQUEST['address_id'] = 0;
	}
	$address = array(
			'user_id'    => $_SESSION['user_id'],
			'address_id' => intval($_REQUEST['address_id']),
			'country'    => isset($_POST['country'])   ? intval($_POST['country'])  : 0,
			'province'   => isset($_POST['province'])  ? intval($_POST['province']) : 0,
			'city'       => isset($_POST['city'])      ? intval($_POST['city'])     : 0,
			'district'   => isset($_POST['district'])  ? intval($_POST['district']) : 0,
			'dqcontent'  => isset($_POST['dqcontent'])  ? intval($_POST['dqcontent']) : 852,
			'address'    => isset($_POST['address'])   ? trim($_POST['address'])    : '',
			'consignee'  => isset($_POST['consignee']) ? trim($_POST['consignee'])  : '',
			'email'      => isset($_POST['email'])     ? trim($_POST['email'])      : '',
			'tel'        => isset($_POST['tel'])       ? make_semiangle(trim($_POST['tel'])) : '',
			'mobile'     => isset($_POST['mobile'])    ? make_semiangle(trim($_POST['mobile'])) : '',
			'best_time'  => isset($_POST['best_time']) ? trim($_POST['best_time'])  : '',
			'sign_building' => isset($_POST['sign_building']) ? trim($_POST['sign_building']) : '',
			'zipcode'       => isset($_POST['zipcode'])       ? make_semiangle(trim($_POST['zipcode'])) : '',
			'default'       => isset($_POST['default'])      ? 1 : 0
	);

	//添加数量限制
	$sql = "select count(*) from ".$GLOBALS['ecs']->table('user_address')." where user_id=".$_SESSION['user_id'];
	if($GLOBALS['db']->getOne($sql) >= 20){
		$results = array('result'=>'false', 'data'=>'已超出添加数量');
		exit(json_encode($results));
	}

	if(empty($address['country'])|| empty($address['address']) || empty($address['province'])  || empty($address['consignee']) ||  empty($address['tel'])){
		$results = array('result'=>'false', 'data'=>'编辑收货地址失败,参数传不完整');
		exit(json_encode($results));
	}

	if (update_address($address))
	{
		$results = array('result'=>'true', 'data'=>'编辑收货地址成功');
		exit(json_encode($results));
	}
	else{
		$results = array('result'=>'false', 'data'=>'编辑收货地址失败，更新插入失败');
		exit(json_encode($results));
	}
}
/* 删除收货地址 
 * http://115.160.142.214/webpostest/api/user.php?type=drop_consignee&consignee_id=X
 * */
elseif ($type == 'drop_consignee')
{
	
	$_SESSION['user_id'] = $_REQUEST['user_id'];
   
   $sql = "SELECT * FROM ".$ecs->table('sessions')." WHERE sesskey='".$sess_id."' ";
   $sess_list = $db->getRow($sql);
   $_SESSION['user_name'] = $sess_list['user_name'];
   $_SESSION['user_rank'] = $sess_list['user_rank'];
   $_SESSION['discount'] = $sess_list['discount'];
   $_SESSION['email'] = $sess_list['email'];
	$consignee_id = intval($_REQUEST['consignee_id']);

	if (drop_consignee($consignee_id))
	{
		$results = array('result'=>'true', 'data'=>'删除收货地址成功');
		exit(json_encode($results));
	}
	else
	{
		$results = array('result'=>'false', 'data'=>'删除收货地址失败');
		exit(json_encode($results));
	}
}

/*
 * 设默认收货地址
 *
 *  address_id 收货地址ID
 * http://115.160.142.214/webpostest/api/user.php?type=defalut_address&address_id=X
 * */
elseif($type=='default_address'){

	$address_id = intval($_REQUEST['address_id']);

	$user_id = $_REQUEST['user_id'];
	$_SESSION['user_id'] = $user_id;
   
   $sql = "SELECT * FROM ".$ecs->table('sessions')." WHERE sesskey='".$sess_id."' ";
   $sess_list = $db->getRow($sql);
   $_SESSION['user_name'] = $sess_list['user_name'];
   $_SESSION['user_rank'] = $sess_list['user_rank'];
   $_SESSION['discount'] = $sess_list['discount'];
   $_SESSION['email'] = $sess_list['email'];

	$sql = "UPDATE ".$GLOBALS['ecs']->table('users') .
		" SET address_id = '".$address_id."' ".
		" WHERE user_id = '" .$user_id. "'";
	$GLOBALS['db'] ->query($sql);

	$results = array('result'=>'true','data'=>'设置成功！');
	exit(json_encode($results));
}

/*我的留言
 * http://115.160.142.214/webpostest/api/user.php?type=message_list&order_id=X&page=X
 * */
elseif($type=='message_list'){
	   $user_id =$_REQUEST['user_id'];
	   
	   $_SESSION['user_id'] = $user_id;
   
   $sql = "SELECT * FROM ".$ecs->table('sessions')." WHERE sesskey='".$sess_id."' ";
   $sess_list = $db->getRow($sql);
   $_SESSION['user_name'] = $sess_list['user_name'];
   $_SESSION['user_rank'] = $sess_list['user_rank'];
   $_SESSION['discount'] = $sess_list['discount'];
   $_SESSION['email'] = $sess_list['email'];
	   
	   
	   $page = isset($_REQUEST['page']) ? intval($_REQUEST['page']) : 1;
	   $size = isset($_REQUEST['size']) ? intval($_REQUEST['size']) : 12;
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
       
       $record_count =$GLOBALS['db']->getOne($sql);
       
       $action ='message_list';
       
       $act = array('act' => $type);
       
       if ($order_id != '')
       {
       	$act['order_id'] = $order_id;
       	 
       }
       
       $pager = get_pager('user.php', $act, $record_count, $page, $size);
        
       $message_list = get_message_list($user_id, $_SESSION['user_name'], $pager['size'], $pager['start'], $order_id);
	if(empty($message_list)){
		$message_list='';
	}
       $results = array('result'=>'true', 'data'=>$message_list,'count'=>$record_count);
       exit(json_encode($results));
}
/* 删除留言 
 * http://115.160.142.214/webpostest/api/user.php?type=del_msg&id=X&id=X
 * */
elseif ($type == 'del_msg')
{
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
	$user_id =$_REQUEST['user_id'];
	   
	   $_SESSION['user_id'] = $user_id;
   
   $sql = "SELECT * FROM ".$ecs->table('sessions')." WHERE sesskey='".$sess_id."' ";
   $sess_list = $db->getRow($sql);
   $_SESSION['user_name'] = $sess_list['user_name'];
   $_SESSION['user_rank'] = $sess_list['user_rank'];
   $_SESSION['discount'] = $sess_list['discount'];
   $_SESSION['email'] = $sess_list['email'];
    if ($id > 0)
    {
        $sql = 'SELECT user_id, message_img FROM ' .$ecs->table('feedback'). " WHERE msg_id = '$id' LIMIT 1";
        $row = $db->getRow($sql);
        if ($row && $row['user_id'] == $user_id)
        {
            /* 验证通过，删除留言，回复，及相应文件 */
            if ($row['message_img'])
            {
                @unlink(ROOT_PATH . DATA_DIR . '/feedbackimg/'. $row['message_img']);
            }
            $sql = "DELETE FROM " .$ecs->table('feedback'). " WHERE msg_id = '$id' OR parent_id = '$id'";
            $db->query($sql);
        }
    }
    $results = array('result'=>'true', 'data'=>'删除留言成功');
    exit(json_encode($results));
}
/* 添加我的留言 
 * http://115.160.142.214/webpostest/api/user.php?type=act_add_message
 * */
elseif ($type == 'act_add_message')
{
	$user_id =$_REQUEST['user_id'];
	$_SESSION['user_id'] = $user_id;
   
   $sql = "SELECT * FROM ".$ecs->table('sessions')." WHERE sesskey='".$sess_id."' ";
   $sess_list = $db->getRow($sql);
   $_SESSION['user_name'] = $sess_list['user_name'];
   $_SESSION['user_rank'] = $sess_list['user_rank'];
   $_SESSION['discount'] = $sess_list['discount'];
   $_SESSION['email'] = $sess_list['email'];
	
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

	if(add_message($message)){
		$results = array('result'=>'true', 'data'=>'添加留言成功');
		exit(json_encode($results));
	}
	else{
		$results = array('result'=>'false', 'data'=>'添加留言失败');
		exit(json_encode($results));
	}
}
/* 资金管理 
 * http://115.160.142.214/webpostest/api/user.php?type=account_log&page=X
 * */
elseif($type == 'account_log'){
	
	$user_id = $_REQUEST['user_id'];
	
	$_SESSION['user_id'] = $user_id;
   
   $sql = "SELECT * FROM ".$ecs->table('sessions')." WHERE sesskey='".$sess_id."' ";
   $sess_list = $db->getRow($sql);
   $_SESSION['user_name'] = $sess_list['user_name'];
   $_SESSION['user_rank'] = $sess_list['user_rank'];
   $_SESSION['discount'] = $sess_list['discount'];
   $_SESSION['email'] = $sess_list['email'];
	
	
	$page = isset($_REQUEST['page']) ? intval($_REQUEST['page']) : 1;
	
	/* 获取记录条数 */
	$sql = "SELECT COUNT(*) FROM " .$GLOBALS['ecs']->table('user_account').
	" WHERE user_id = '$user_id'" .
	" AND process_type " . db_create_in(array(SURPLUS_SAVE, SURPLUS_RETURN));
	
	$record_count = $GLOBALS['db']->getOne($sql);
	
	//分页函数
	$pager = get_pager('user.php', array('act' => $type), $record_count, $page);
	
	//余额 long
	$user_money = get_user_money($user_id);
	
	//获取余额记录
	$account_log = get_account_log($user_id, $pager['size'], $pager['start']);



	if(empty($account_log)){
		$account_log='';
	}else{
		foreach($account_log as $k=>$v){
			/* 支付方式的ID */
			$sql = 'SELECT pay_id FROM ' .$GLOBALS['ecs']->table('payment').
				" WHERE pay_name = '$v[payment]' AND enabled = 1";
			$account_log[$k]['pay_id'] = $GLOBALS['db']->getOne($sql);
		}

	}
	
	$result =array('user_money' => $user_money ,
	               'account_log' =>$account_log
	);
	$results = array('result'=>'true','data'=>$result,'count'=>$record_count);
	exit(json_encode($results));
}
/* 对会员余额申请的处理(包括退款，预付款（成为代理）) 
 * http://115.160.142.214/webpostest/api/user.php?type=act_account
 * */ 
elseif($type == 'act_account'){
	$amount = isset($_POST['amount']) ? floatval($_POST['amount']) : 0;
	$user_id = $_REQUEST['user_id'];
	
	$_SESSION['user_id'] = $user_id;
   
   $sql = "SELECT * FROM ".$ecs->table('sessions')." WHERE sesskey='".$sess_id."' ";
   $sess_list = $db->getRow($sql);
   $_SESSION['user_name'] = $sess_list['user_name'];
   $_SESSION['user_rank'] = $sess_list['user_rank'];
   $_SESSION['discount'] = $sess_list['discount'];
   $_SESSION['email'] = $sess_list['email'];
	if ($amount <= 0)
	{
		$results = array('result'=>'false','data'=>'請在「金額」欄輸入大於0的數字');
		exit(json_encode($results));
	}
	
	/* 变量初始化 */
	$surplus = array(
			'user_id'      => $user_id,
			'rec_id'       => !empty($_POST['rec_id'])      ? intval($_POST['rec_id'])       : 0,
			'process_type' => isset($_POST['surplus_type']) ? intval($_POST['surplus_type']) : 0,
			'payment_id'   => isset($_POST['payment_id'])   ? intval($_POST['payment_id'])   : 0,
			'user_note'    => isset($_POST['user_note'])    ? strval($_POST['user_note'])      : '',
			'amount'       => $amount
	);

	/* 退款申请的处理 */
	if ($surplus['process_type'] == 1)
	{
		/* 判断是否有足够的余额的进行退款的操作 */
		$sur_amount = get_user_surplus($user_id);
		if ($amount > $sur_amount)
		{
			$results = array('result'=>'false','data'=>'您要申請提現的金額超過了您現有的餘額，此操作將不可進行！');
			exit(json_encode($results));
		}
	
		//插入会员账目明细
		$amount = '-'.$amount;
		$surplus['payment'] = '';
		$surplus['rec_id']  = insert_user_account($surplus, $amount);
	
		/* 如果成功提交 */
		if ($surplus['rec_id'] > 0)
		{
			$results = array('result'=>'true','data'=>'您的提現申請已成功提交，請等待管理員的審核！');
			exit(json_encode($results));
			
		}
		else
		{
			$results = array('result'=>'false','data'=>'此次操作失敗，請返回重試！');
			exit(json_encode($results));
			
		}
	}
	/* 如果是会员预付款，跳转到下一步，进行线上支付的操作 */
	else
	{
		if ($surplus['payment_id'] <= 0)
		{
			$results = array('result'=>'false','data'=>'請選擇支付方式！');
			exit(json_encode($results));
		}
	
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
//		include_once(ROOT_PATH . 'includes/modules/payment/' . $payment_info['pay_code'] . '.php');
	
		/* 取得在线支付方式的支付按钮 */
		/*$pay_obj = new $payment_info['pay_code'];
		$payment_info['pay_button'] = $pay_obj->get_code($order, $payment);*/
		
		$results = array('result'=>'true','data'=>$payment_info);
		exit(json_encode($results));
	}
}

/*
 * 支付列表
 *
 *
 * */
elseif($type == 'pay_list'){

	$include_balance = $_REQUEST['include_balance'];

	$sql = 'SELECT pay_id, pay_code, pay_name, pay_fee, pay_desc ' .
		'FROM ' . $GLOBALS['ecs']->table('payment') .
		" WHERE enabled = 1 AND is_cod <> 1";
	if (!$include_balance)
	{
		$sql .= " AND pay_code <> 'balance' ";
	}

	$re = $GLOBALS['db']->getAll($sql);

	$results = array('result'=>'true','data'=>$re);
	exit(json_encode($results));
}

/* 会员账目明细界面 
 * http://115.160.142.214/webpostest/api/user.php?type=account_detail&page=X
 * */
elseif($type == 'account_detail'){
	$user_id = $_REQUEST['user_id'];
	
	$_SESSION['user_id'] = $user_id;
   
   $sql = "SELECT * FROM ".$ecs->table('sessions')." WHERE sesskey='".$sess_id."' ";
   $sess_list = $db->getRow($sql);
   $_SESSION['user_name'] = $sess_list['user_name'];
   $_SESSION['user_rank'] = $sess_list['user_rank'];
   $_SESSION['discount'] = $sess_list['discount'];
   $_SESSION['email'] = $sess_list['email'];
	
	$page = isset($_REQUEST['page']) ? intval($_REQUEST['page']) : 1;
	
	$account_type = 'user_money';
	
	/* 获取记录条数 */
	$sql = "SELECT COUNT(*) FROM " .$ecs->table('account_log').
	" WHERE user_id = '$user_id'" .
	" AND $account_type <> 0 ";
	
	$record_count = $GLOBALS['db']->getOne($sql);
	
	//分页函数
	$pager = get_pager('user.php', array('act' => $type), $record_count, $page);
	
	//获取剩余余额
	$surplus_amount = get_user_surplus($user_id);
	if (empty($surplus_amount))
	{
		$surplus_amount = 0;
	}
	
	$user_money = get_user_money($user_id);
	
	//获取余额记录
	$account_log = array();
	$sql = "SELECT * FROM " . $ecs->table('account_log') .
	" WHERE user_id = '$user_id'" .
	" AND $account_type <> 0 " .
	" ORDER BY log_id DESC";
	$res = $GLOBALS['db']->selectLimit($sql, $pager['size'], $pager['start']);

	while ($row = $GLOBALS['db']->fetchRow($res))
	{
		$row['change_time'] = local_date($_CFG['date_format'], $row['change_time']);
		$row['type'] = $row[$account_type] > 0 ? $_LANG['account_inc'] : $_LANG['account_dec'];
		$row['user_money'] = price_format(abs($row['user_money']), false);
		$row['frozen_money'] = price_format(abs($row['frozen_money']), false);
		$row['rank_points'] = abs($row['rank_points']);
		$row['pay_points'] = abs($row['pay_points']);
		$row['short_change_desc'] = sub_str($row['change_desc'], 60);
		$row['amount'] = $row[$account_type];
		$account_log[] = $row;
	}

	if(empty($account_log)){
		$account_log='';
	}
	
	$result = array('user_money'  => $user_money ,
	                'account_log' => $account_log
	);
	
	$results = array('result'=>'true','data'=>$result,'count'=>$record_count);
	exit(json_encode($results));
}
/* 删除会员余额
 * http://115.160.142.214/webpostest/api/user.php?type=cancel&id=X
 *  */
elseif($type == 'cancel'){
	
	$user_id = $_REQUEST['user_id'];
	
	$_SESSION['user_id'] = $user_id;
   
   $sql = "SELECT * FROM ".$ecs->table('sessions')." WHERE sesskey='".$sess_id."' ";
   $sess_list = $db->getRow($sql);
   $_SESSION['user_name'] = $sess_list['user_name'];
   $_SESSION['user_rank'] = $sess_list['user_rank'];
   $_SESSION['discount'] = $sess_list['discount'];
   $_SESSION['email'] = $sess_list['email'];
	
	$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
	if ($id == 0 || $user_id == 0)
	{
		$results = array('result'=>'false','data'=>'id错误');
	    exit(json_encode($results));
	}
	
	$result = del_user_account($id, $user_id);
	if ($result)
	{
		$results = array('result'=>'true','data'=>'删除成功');
	    exit(json_encode($results));
	}
}
/* 我的现金卷列表
 * http://115.160.142.214/webpostest/api/user.php?type=bonus&page=X
 *  */
elseif ($type == 'bonus')
{
	$user_id = $_REQUEST['user_id'];
	$_SESSION['user_id'] = $user_id;
   
   $sql = "SELECT * FROM ".$ecs->table('sessions')." WHERE sesskey='".$sess_id."' ";
   $sess_list = $db->getRow($sql);
   $_SESSION['user_name'] = $sess_list['user_name'];
   $_SESSION['user_rank'] = $sess_list['user_rank'];
   $_SESSION['discount'] = $sess_list['discount'];
   $_SESSION['email'] = $sess_list['email'];
	$page = isset($_REQUEST['page']) ? intval($_REQUEST['page']) : 1;
	$record_count = $GLOBALS['db']->getOne("SELECT COUNT(*) FROM " .$GLOBALS['ecs']->table('user_bonus'). " WHERE user_id = '$user_id'");

	$pager = get_pager('user.php', array('act' => $type), $record_count, $page);
	$bonus = get_user_bouns_list($user_id, $pager['size'], $pager['start']);

	if(empty($bonus)){
		$bonus='';
	}

	$results = array('result'=>'true','data'=>$bonus,'count'=>$record_count);
	exit(json_encode($results));

}
/* 显示收藏商品列表
 * http://115.160.142.214/webpostest/api/user.php?type=collection_list&page=X
 *  */
elseif ($type == 'collection_list')
{
    $user_id = $_REQUEST['user_id'];
	$_SESSION['user_id'] = $user_id;
   
   $sql = "SELECT * FROM ".$ecs->table('sessions')." WHERE sesskey='".$sess_id."' ";
   $sess_list = $db->getRow($sql);
   $_SESSION['user_name'] = $sess_list['user_name'];
   $_SESSION['user_rank'] = $sess_list['user_rank'];
   $_SESSION['discount'] = $sess_list['discount'];
   $_SESSION['email'] = $sess_list['email'];

	$page = isset($_REQUEST['page']) ? intval($_REQUEST['page']) : 1;

	$record_count = $GLOBALS['db']->getOne("SELECT COUNT(*) FROM " .$GLOBALS['ecs']->table('collect_goods').
			" WHERE user_id='$user_id' ORDER BY add_time DESC");

	$pager = get_pager('user.php', array('act' => $type), $record_count, $page);
	
	$goods_list = get_collection_goods($user_id, $pager['size'], $pager['start']);

	if(empty($goods_list)){
		$goods_list='';
	}

	$results = array('result'=>'true','data'=>$goods_list,'count'=>$record_count);
	exit(json_encode($results));
	
}
/* 删除收藏的商品 
 * http://115.160.142.214/webpostest/api/user.php?type=delete_collection&collection_id=X
 * */
elseif ($type == 'delete_collection')
{
	$user_id = $_REQUEST['user_id'];
	
	$_SESSION['user_id'] = $user_id;
   
   $sql = "SELECT * FROM ".$ecs->table('sessions')." WHERE sesskey='".$sess_id."' ";
   $sess_list = $db->getRow($sql);
   $_SESSION['user_name'] = $sess_list['user_name'];
   $_SESSION['user_rank'] = $sess_list['user_rank'];
   $_SESSION['discount'] = $sess_list['discount'];
   $_SESSION['email'] = $sess_list['email'];

	$collection_id = isset($_GET['collection_id']) ? intval($_GET['collection_id']) : 0;

	if ($collection_id > 0)
	{
		$db->query('DELETE FROM ' .$GLOBALS['ecs']->table('collect_goods'). " WHERE rec_id='$collection_id' AND user_id ='$user_id'" );
		
		$results = array('result'=>'true','data'=>'删除收藏商品成功');
		exit(json_encode($results));
	}
	else{
		$results = array('result'=>'false','data'=>'缺少要删除商品的id');
		exit(json_encode($results));
	}

}

/*
 添加收藏商品(ajax)
http://115.160.142.214/webpostest/api/user.php?type=collect&goods_id=X
*/
elseif ($type == 'collect')
{
	$json = new JSON();
	$result = array('result' => 'true');
	$goods_id = $_GET['goods_id'];
$_SESSION['user_id'] = $_REQUEST['user_id'];
   
   $sql = "SELECT * FROM ".$ecs->table('sessions')." WHERE sesskey='".$sess_id."' ";
   $sess_list = $db->getRow($sql);
   $_SESSION['user_name'] = $sess_list['user_name'];
   $_SESSION['user_rank'] = $sess_list['user_rank'];
   $_SESSION['discount'] = $sess_list['discount'];
   $_SESSION['email'] = $sess_list['email'];
	
	if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] == 0)
	{
		$result['result'] = 'false';
		die($json->encode($result));
	}
	else
	{
		/* 检查是否已经存在于用户的收藏夹 */
		$sql = "SELECT COUNT(*) FROM " .$GLOBALS['ecs']->table('collect_goods') .
			" WHERE user_id='$_SESSION[user_id]' AND goods_id = '$goods_id'";
		if ($GLOBALS['db']->GetOne($sql) > 0)
		{
			$result['result'] = 'false';
			die($json->encode($result));
		}
		else
		{
			$time = gmtime();
			$sql = "INSERT INTO " .$GLOBALS['ecs']->table('collect_goods'). " (user_id, goods_id, add_time)" .
				"VALUES ('$_SESSION[user_id]', '$goods_id', '$time')";

			if ($GLOBALS['db']->query($sql) === false)
			{
				$result['result'] = 'false';
				die($json->encode($result));
			}
			else
			{
				$result['result'] = 'true';
				die($json->encode($result));
			}
		}
	}
}

/*
删除收藏商品(ajax)
http://115.160.142.214/webpostest/api/user.php?type=del_collect&goods_id=X
*/
elseif ($type == 'del_collect'){
	$json = new JSON();
	$result = array('result' => 'true');
	$goods_id = $_GET['goods_id'];
$_SESSION['user_id'] = $_REQUEST['user_id'];
   
   $sql = "SELECT * FROM ".$ecs->table('sessions')." WHERE sesskey='".$sess_id."' ";
   $sess_list = $db->getRow($sql);
   $_SESSION['user_name'] = $sess_list['user_name'];
   $_SESSION['user_rank'] = $sess_list['user_rank'];
   $_SESSION['discount'] = $sess_list['discount'];
   $_SESSION['email'] = $sess_list['email'];
   
	if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] == 0)
	{
		$result['result'] = 'false';
		die($json->encode($result));
	}
	else{
		$sql="delete from ".$GLOBALS['ecs']->table('collect_goods')." where user_id =".$_SESSION['user_id']." and goods_id =".$goods_id;

		if($GLOBALS['db']->query($sql)){
			$result['result'] = 'true';
			die($json->encode($result));
		}
	}
}

/* 用户推荐页面
 * http://115.160.142.214/webpostest/api/user.php?type=affiliate&goodsid=X&page=X
 * */
elseif($type=='affiliate'){
	 $user_id = $_SESSION['user_id'];
	 $affiliate = unserialize($GLOBALS['_CFG']['affiliate']);
     $goodsid = intval(isset($_REQUEST['goodsid']) ? $_REQUEST['goodsid'] : 0);	
     
     if(empty($goodsid))
     {
     	//我的推荐页面
     
     	$page       = !empty($_REQUEST['page'])  && intval($_REQUEST['page'])  > 0 ? intval($_REQUEST['page'])  : 1;
     	$size       = !empty($_CFG['page_size']) && intval($_CFG['page_size']) > 0 ? intval($_CFG['page_size']) : 10;
     
     	empty($affiliate) && $affiliate = array();
     
     	if(empty($affiliate['config']['separate_by']))
     	{
     		//推荐注册分成
     		$affdb = array();
     		$num = count($affiliate['item']);
     		$up_uid = "'$user_id'";
     		$all_uid = "'$user_id'";
     		for ($i = 1 ; $i <=$num ;$i++)
     		{
     		    $count = 0;
     			if ($up_uid)
     				{
     				$sql = "SELECT user_id FROM " . $GLOBALS['ecs']->table('users') . " WHERE parent_id IN($up_uid)";
     				$query = $GLOBALS['db']->query($sql);
     				$up_uid = '';
     				while ($rt = $GLOBALS['db']->fetch_array($query))
     				{
     					$up_uid .= $up_uid ? ",'$rt[user_id]'" : "'$rt[user_id]'";
	     				if($i < $num)
	     				{
	     				$all_uid .= ", '$rt[user_id]'";
	     				}
	     				$count++;
     				}
     			}
     			$affdb[$i]['num'] = $count;
     			$affdb[$i]['point'] = $affiliate['item'][$i-1]['level_point'];
     			$affdb[$i]['money'] = $affiliate['item'][$i-1]['level_money'];
     		}
     		$data['affdb'] = $affdb;
     		
     		$sqlcount = "SELECT count(*) FROM " . $GLOBALS['ecs']->table('order_info') . " o".
     				" LEFT JOIN".$GLOBALS['ecs']->table('users')." u ON o.user_id = u.user_id".
     				" LEFT JOIN " . $GLOBALS['ecs']->table('affiliate_log') . " a ON o.order_id = a.order_id" .
     				" WHERE o.user_id > 0 AND (u.parent_id IN ($all_uid) AND o.is_separate = 0 OR a.user_id = '$user_id' AND o.is_separate > 0)";
     		
     		$sql = "SELECT o.*, a.log_id, a.user_id as suid,  a.user_name as auser, a.money, a.point, a.separate_type FROM " . $GLOBALS['ecs']->table('order_info') . " o".
     				" LEFT JOIN".$GLOBALS['ecs']->table('users')." u ON o.user_id = u.user_id".
     				" LEFT JOIN " . $GLOBALS['ecs']->table('affiliate_log') . " a ON o.order_id = a.order_id" .
     				" WHERE o.user_id > 0 AND (u.parent_id IN ($all_uid) AND o.is_separate = 0 OR a.user_id = '$user_id' AND o.is_separate > 0)".
     				" ORDER BY order_id DESC" ;
     		
     		/*
     		 SQL解释：
     		
     		订单、用户、分成记录关联
     		一个订单可能有多个分成记录
     		
     		1、订单有效 o.user_id > 0
     		2、满足以下之一：
     		a.直接下线的未分成订单 u.parent_id IN ($all_uid) AND o.is_separate = 0
     		其中$all_uid为该ID及其下线(不包含最后一层下线)
     		b.全部已分成订单 a.user_id = '$user_id' AND o.is_separate > 0
     		
     		*/
     		
     		$affiliate_intro = nl2br(sprintf($_LANG['affiliate_intro'][$affiliate['config']['separate_by']], $affiliate['config']['expire'], $_LANG['expire_unit'][$affiliate['config']['expire_unit']], $affiliate['config']['level_register_all'], $affiliate['config']['level_register_up'], $affiliate['config']['level_money_all'], $affiliate['config']['level_point_all']));
     	}
     	else
     	{
     	
     		//推荐订单分成
     		$sqlcount = "SELECT count(*) FROM " . $GLOBALS['ecs']->table('order_info') . " o".
     				" LEFT JOIN".$GLOBALS['ecs']->table('users')." u ON o.user_id = u.user_id".
     				" LEFT JOIN " . $GLOBALS['ecs']->table('affiliate_log') . " a ON o.order_id = a.order_id" .
     				" WHERE o.user_id > 0 AND (o.parent_id = '$user_id' AND o.is_separate = 0 OR a.user_id = '$user_id' AND o.is_separate > 0)";
     	
     	
     		$sql = "SELECT o.*, a.log_id,a.user_id as suid, a.user_name as auser, a.money, a.point, a.separate_type,u.parent_id as up FROM " . $GLOBALS['ecs']->table('order_info') . " o".
     				" LEFT JOIN".$GLOBALS['ecs']->table('users')." u ON o.user_id = u.user_id".
     				" LEFT JOIN " . $GLOBALS['ecs']->table('affiliate_log') . " a ON o.order_id = a.order_id" .
     				" WHERE o.user_id > 0 AND (o.parent_id = '$user_id' AND o.is_separate = 0 OR a.user_id = '$user_id' AND o.is_separate > 0)" .
     				" ORDER BY order_id DESC" ;
     	
     		/*
     		 SQL解释：
     	
     		订单、用户、分成记录关联
     		一个订单可能有多个分成记录
     	
     		1、订单有效 o.user_id > 0
     		2、满足以下之一：
     		a.订单下线的未分成订单 o.parent_id = '$user_id' AND o.is_separate = 0
     		b.全部已分成订单 a.user_id = '$user_id' AND o.is_separate > 0
     	
     		*/
     	
     		$affiliate_intro = nl2br(sprintf($_LANG['affiliate_intro'][$affiliate['config']['separate_by']], $affiliate['config']['expire'], $_LANG['expire_unit'][$affiliate['config']['expire_unit']], $affiliate['config']['level_money_all'], $affiliate['config']['level_point_all']));
     	
     	}
     	$data['affiliate_intro'] = $affiliate_intro ;

     	$count = $db->getOne($sqlcount);
     	
     	$max_page = ($count> 0) ? ceil($count / $size) : 1;
     	if ($page > $max_page)
     	{
     		$page = $max_page;
     	}
     	
     	$res = $db->SelectLimit($sql, $size, ($page - 1) * $size);
     	
     	$logdb = array();
     	while ($rt = $GLOBALS['db']->fetchRow($res))
     	{
     		if(!empty($rt['suid']))
     		{
     			//在affiliate_log有记录
     			if($rt['separate_type'] == -1 || $rt['separate_type'] == -2)
     			{
     				//已被撤销
     				$rt['is_separate'] = 3;
     			}
     		}
     		$rt['order_sn'] = substr($rt['order_sn'], 0, strlen($rt['order_sn']) - 5) . "***" . substr($rt['order_sn'], -2, 2);
     		$logdb[] = $rt;
     	}
     	
     	$data['logdb'] = $logdb;
     	$results = array('result'=>'true','data'=>$data);
     	exit(json_encode($results));
    }
    else
    {
    	//单个商品推荐    
    	$types = array(1,2,3,4,5);   
    	$goods = get_goods_info($goodsid);
    	$goods['goods_img'] = (strpos($goods['goods_img'], 'http://') === false && strpos($goods['goods_img'], 'https://') === false) ? $shopurl . $goods['goods_img'] : $goods['goods_img'];
    	$goods['goods_thumb'] = (strpos($goods['goods_thumb'], 'http://') === false && strpos($goods['goods_thumb'], 'https://') === false) ? $shopurl . $goods['goods_thumb'] : $goods['goods_thumb'];
    	$goods['shop_price'] = price_format($goods['shop_price']);

    	$results = array('result'=>'true','data'=>$goods);
    	exit(json_encode($results));
    }

}
/* 售后服务
 * http://115.160.142.214/webpostest/api/user.php?type=refund_list
 *  */
elseif($type == 'refund_list'){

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
	$results = array('result'=>'true','data'=>$list);
	exit(json_encode($results));
}
/* 售后服务订单搜索
 * http://115.160.142.214/webpostest/api/user.php?type=refund_goods&order_sn=X
 * */
elseif($type == 'refund_goods'){
	$user_id = $_SESSION['user_id'];
    $order_sn = trim($_REQUEST['order_sn']);
    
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
		if(empty($goods_list)){
			$goods_list=array();
		}
        $results = array('result'=>'true','data'=>$goods_list);
        exit(json_encode($results));

    }
    else{
    	$results = array('result'=>'false','data'=>'該用戶沒有該訂單');
    	exit(json_encode($results));
    }

}

/* 申请退換貨，页面
 * http://115.160.142.214/webpostest/api/user.php?type=refund&rec_id=X
 * */
elseif($type == 'refund')
{
    $rec_id = $_REQUEST['rec_id'];
    $goods = get_order_goods_info($rec_id);
    if($goods['refund_status']>0)
    {
        $results = array('result'=>'false','data'=>'錯誤');
    	exit(json_encode($results));
    }
    if(!can_refund($goods['order_id']) )
    {
        $results = array('result'=>'false','data'=>'錯誤');
    	exit(json_encode($results));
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
    
    $result = array('refund_cat'            => $re_cat,
    	            'cat'                   => $cat,
    	            'refund_reason_options' => $options,
    	            'refund_goods'          => $goods,
    	            'order_sn'              => $goods['order_sn']
    	);

    $results = array('result'=>'true','data'=>$result);
    exit(json_encode($results));
}

/* 申请退換貨,提交
 * http://115.160.142.214/webpostest/api/user.php?type=act_refund
 * 这里还有个商品搜索的接口写到了goods_api.php?$type == 'search_goods'
 * */
elseif($type == 'act_refund')
{
    $rec_id = $_REQUEST['rec_id'];
    $refund = array();
    $tui_num = intval($_REQUEST['tui_num']);
    if(empty($tui_num)){
        $results = array('result'=>'false','data'=>'填寫退換貨數量');
    	exit(json_encode($results));

    }else{
        $r_num = $GLOBALS['db']->getOne("select goods_number from ".$GLOBALS['ecs']->table("order_goods")." where rec_id='$rec_id'");
        if($r_num < $tui_num){
            $results = array('result'=>'false','data'=>'退換貨數量大於商品數量');
    	    exit(json_encode($results));
        }
    }
    //换货 2
    $refund['refund_status'] = 2;
    if($_REQUEST['re_g']){
        //其它商品
        if(!empty($_REQUEST['to_goods'])){
            $refund['goods_id'] = $_REQUEST['to_goods'];
            $refund['tui_num'] = $tui_num;
            $refund['refund_num'] = intval($_REQUEST['get_num']);
            if(empty($_REQUEST['to_goods_cat'])){
                $refund['cat'] = '';
            }else{
                $refund['cat'] = $_REQUEST['to_goods_cat'];
            }
        }else{
            $results = array('result'=>'false','data'=>'請選擇要換貨的商品');
    	    exit(json_encode($results));
        }
    }else{
        //原來商品
        $refund['cat'] = $_REQUEST['re_cat'];
        $refund['tui_num'] = $refund['refund_num'] = $tui_num;
        $refund['goods_id'] = $GLOBALS['db']->getOne("select goods_id from ".$GLOBALS['ecs']->table("order_goods")." where rec_id='$rec_id'");
    }

    if (empty($_REQUEST['refund_reason']))
    {
        $results = array('result'=>'false','data'=>'必須選擇換原因');
    	exit(json_encode($results));
    }else{
        $refund['refund_reason'] = $_REQUEST['refund_reason'];
    }
    $refund['refund_desc'] = $_REQUEST['refund_desc'];

    if(refund_order_goods($refund, $rec_id) )
    {
        $results = array('result'=>'true','data'=>'成功申请售後服務');
    	exit(json_encode($results));
    }
}


function get_user_default_app($user_id){

	$sql = "SELECT user_name, pay_points, user_money, credit_line, last_login, is_validated, areaid, user_rank FROM " .$GLOBALS['ecs']->table('users'). " WHERE user_id = '$user_id'";
	$row = $GLOBALS['db']->getRow($sql);
	if(empty($row)){
		return false;
	}
	$user_bonus = get_user_bonus($user_id);
	$info = array();
	$info['username']  = $row['user_name'];
	$info['shop_name'] = $GLOBALS['_CFG']['shop_name'];
	$info['integral']  = $row['pay_points'] . $GLOBALS['_CFG']['integral_name'];
	/* 增加是否开启会员邮件验证开关 */
	$info['is_validate'] = ($GLOBALS['_CFG']['member_email_validate'] && !$row['is_validated'])?0:1;
	$info['credit_line'] = $row['credit_line'];
	$info['rank_name'] = empty($row['user_rank'])? '一般會員' : $GLOBALS['db']->getOne("select rank_name from ".$GLOBALS['ecs']->table('user_rank')." where rank_id = ".$row['user_rank']);
	if($row['user_rank'] == 1)
	{
		$rank_vip = $GLOBALS['db']->getOne("SELECT rank_vip FROM " . $GLOBALS['ecs']->table('users') . " WHERE user_id = '$user_id'");
		if($rank_vip == 1)
		{
			$info['rank_name'] = $info['rank_name'].'推介的朋友';
		}
	}

	$info['formated_credit_line'] = price_format($info['credit_line'], false);
	$info['area'] = $GLOBALS['db']->getOne("select areaname from ".$GLOBALS['ecs']->table('area')." where areaid = ".$row['areaid']);
	$info['area_exchange'] =  $GLOBALS['db']->getOne("select ar.area_name from ".$GLOBALS['ecs']->table('area')." as a, ".$GLOBALS['ecs']->table('area_exchange_rate').
		" as ar where  a.AreaExchangeRateId = ar.area_exchange_rate_id AND ar.enabled=1 and a.areaid =".$row['areaid']);
	//如果$_SESSION中时间无效说明用户是第一次登录。取当前登录时间。
	$last_time = !isset($_SESSION['last_time']) ? $row['last_login'] : $_SESSION['last_time'];

	if ($last_time == 0)
	{
		$_SESSION['last_time'] = $last_time = gmtime();
	}

	$info['last_time'] = local_date($GLOBALS['_CFG']['time_format'], $last_time);
	$info['surplus']   = price_format($row['user_money'], false);
	$info['bonus']     = sprintf($GLOBALS['_LANG']['user_bonus_info'], $user_bonus['bonus_count'], price_format($user_bonus['bonus_value'], false));

	$sql = "SELECT COUNT(*) FROM " .$GLOBALS['ecs']->table('order_info').
		" WHERE user_id = '" .$user_id. "' AND add_time > '" .local_strtotime('-1 months'). "'";
	$info['order_count'] = $GLOBALS['db']->getOne($sql);

	include_once(ROOT_PATH . 'includes/lib_order.php');
	$sql = "SELECT order_id, order_sn ".
		" FROM " .$GLOBALS['ecs']->table('order_info').
		" WHERE user_id = '" .$user_id. "' AND shipping_time > '" .$last_time. "'". order_query_sql('shipped');
	$info['shipped_order'] = $GLOBALS['db']->getAll($sql);

	$sql = "select * from ".$GLOBALS['ecs']->table('users')." where user_id = ".$user_id;

	$user_value = $GLOBALS['db']->getRow($sql);

	$info['email'] = $user_value['email'];
	$info['mobile_phone'] = $user_value['mobile_phone'];

	return $info;
}

function get_order_detail_app($order_id, $user_id = 0)
{
	include_once(ROOT_PATH . 'includes/lib_order.php');

	$order_id = intval($order_id);
	if ($order_id <= 0)
	{
		$GLOBALS['err']->add($GLOBALS['_LANG']['invalid_order_id']);

		return false;
	}
	$order = order_info($order_id);

	//检查订单是否属于该用户
	if ($user_id > 0 && $user_id != $order['user_id'])
	{
		$GLOBALS['err']->add($GLOBALS['_LANG']['no_priv']);

		return false;
	}

	/* 对发货号处理 */
	if (!empty($order['invoice_no']))
	{
		$shipping_code = $GLOBALS['db']->GetOne("SELECT shipping_code FROM ".$GLOBALS['ecs']->table('shipping') ." WHERE shipping_id = '$order[shipping_id]'");
		$plugin = ROOT_PATH.'includes/modules/shipping/'. $shipping_code. '.php';
		if (file_exists($plugin))
		{
			include_once($plugin);
			$shipping = new $shipping_code;
			//$order['invoice_no'] = $shipping->query($order['invoice_no']);
		}
	}

	/* 只有未确认才允许用户修改订单地址 */
	if ($order['order_status'] == OS_UNCONFIRMED)
	{
		$order['allow_update_address'] = 1; //允许修改收货地址
	}
	else
	{
		$order['allow_update_address'] = 0;
	}

	/* 获取订单中实体商品数量 */
	$order['exist_real_goods'] = exist_real_goods($order_id);

	/* 如果是未付款状态，生成支付按钮 */
	if ($order['pay_status'] == PS_UNPAYED &&
		($order['order_status'] == OS_UNCONFIRMED ||
			$order['order_status'] == OS_CONFIRMED))
	{
		/*
         * 在线支付按钮
         */
		//支付方式信息
		$rate_id = 0;
		$payment_info = array();
		if(!empty($order['pay_name']))
		{
			$pay_code = $GLOBALS['db']->GetOne("SELECT pay_code FROM ".$GLOBALS['ecs']->table('payment') ." WHERE pay_id = '$order[pay_id]'");
			if($pay_code == 'bank')
			{
				$pay_name = explode('_', $order['pay_name']);
				$rate_id = $pay_name[1];
				$order['pay_name'] = $pay_name[0];

				if($rate_id){
					$sql = "select AreaExchangeRateId from ".$GLOBALS['ecs']->table('area')."  where  areaid = ".$order['areaid'];
					$rate_id = $GLOBALS['db']->getOne($sql);
				}
			}
		}
		$rate_id = $order['cart_rate'];
		$payment_info = payment_info($order['pay_id'],$rate_id);

		//无效支付方式
		if ($payment_info === false)
		{
			$order['pay_online'] = '';
		}
		else
		{
			//取得支付信息，生成支付代码
			$payment = unserialize_config($payment_info['pay_config']);

			//获取需要支付的log_id
			$order['log_id']    = get_paylog_id($order['order_id'], $pay_type = PAY_ORDER);
			$order['user_name'] = $_SESSION['user_name'];
			$order['pay_desc']  = $payment_info['pay_desc'];

			/* 调用相应的支付方式文件 */
			include_once(ROOT_PATH . 'includes/modules/payment/' . $payment_info['pay_code'] . '.php');

			/* 取得在线支付方式的支付按钮 */
			$pay_obj    = new $payment_info['pay_code'];

			$order['pay_online'] = $pay_obj->get_code($order, $payment);
		}
	}
	else
	{
		$order['pay_online'] = '';
	}

	/* 无配送时的处理 */
	$order['shipping_id'] == -1 and $order['shipping_name'] = $GLOBALS['_LANG']['shipping_not_need'];

	/* 其他信息初始化 */
	$order['how_oos_name']     = $order['how_oos'];
	$order['how_surplus_name'] = $order['how_surplus'];

	/* 虚拟商品付款后处理 */
	if ($order['pay_status'] != PS_UNPAYED)
	{
		/* 取得已发货的虚拟商品信息 */
		$virtual_goods = get_virtual_goods($order_id, true);
		$virtual_card = array();
		foreach ($virtual_goods AS $code => $goods_list)
		{
			/* 只处理虚拟卡 */
			if ($code == 'virtual_card')
			{
				foreach ($goods_list as $goods)
				{
					if ($info = virtual_card_result($order['order_sn'], $goods))
					{
						$virtual_card[] = array('goods_id'=>$goods['goods_id'], 'goods_name'=>$goods['goods_name'], 'info'=>$info);
					}
				}
			}
			/* 处理超值礼包里面的虚拟卡 */
			if ($code == 'package_buy')
			{
				foreach ($goods_list as $goods)
				{
					$sql = 'SELECT g.goods_id FROM ' . $GLOBALS['ecs']->table('package_goods') . ' AS pg, ' . $GLOBALS['ecs']->table('goods') . ' AS g ' .
						"WHERE pg.goods_id = g.goods_id AND pg.package_id = '" . $goods['goods_id'] . "' AND extension_code = 'virtual_card'";
					$vcard_arr = $GLOBALS['db']->getAll($sql);

					foreach ($vcard_arr AS $val)
					{
						if ($info = virtual_card_result($order['order_sn'], $val))
						{
							$virtual_card[] = array('goods_id'=>$goods['goods_id'], 'goods_name'=>$goods['goods_name'], 'info'=>$info);
						}
					}
				}
			}
		}
		$var_card = deleteRepeat($virtual_card);
	}

	/* 确认时间 支付时间 发货时间 */
	if ($order['confirm_time'] > 0 && ($order['order_status'] == OS_CONFIRMED || $order['order_status'] == OS_SPLITED || $order['order_status'] == OS_SPLITING_PART))
	{
		$order['confirm_time'] = sprintf($GLOBALS['_LANG']['confirm_time'], local_date($GLOBALS['_CFG']['time_format'], $order['confirm_time']));
	}
	else
	{
		$order['confirm_time'] = '';
	}
	if ($order['pay_time'] > 0 && $order['pay_status'] != PS_UNPAYED)
	{
		$order['pay_time'] = sprintf($GLOBALS['_LANG']['pay_time'], local_date($GLOBALS['_CFG']['time_format'], $order['pay_time']));
	}
	else
	{
		$order['pay_time'] = '';
	}
	if ($order['shipping_time'] > 0 && in_array($order['shipping_status'], array(SS_SHIPPED, SS_RECEIVED)))
	{
		$order['shipping_time'] = sprintf($GLOBALS['_LANG']['shipping_time'], local_date($GLOBALS['_CFG']['time_format'], $order['shipping_time']));
	}
	else
	{
		$order['shipping_time'] = '';
	}

	return $order;

}

?>