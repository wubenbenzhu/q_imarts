<?php

/**
 * ECSHOP 会员管理程序
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: liubo $
 * $Id: users.php 17217 2011-01-19 06:29:08Z liubo $
*/

define('IN_ECS', true);

require(dirname(__FILE__) . '/includes/init.php');
include_once(ROOT_PATH . 'includes/cls_image.php');
$image = new cls_image($_CFG['bgcolor']);


/*------------------------------------------------------ */
//-- 用户帐号列表
/*------------------------------------------------------ */

if ($_REQUEST['act'] == 'list')
{
    /* 检查权限 */
    admin_priv('users_manage');
    $sql = "SELECT rank_id, rank_name, min_points FROM ".$ecs->table('user_rank')." ORDER BY min_points ASC ";
    $rs = $db->query($sql);

    $ranks = array();
    while ($row = $db->FetchRow($rs))
    {
        $ranks[$row['rank_id']] = $row['rank_name'];
    }

    $smarty->assign('user_ranks',   $ranks);
    $sql = "SELECT areaid ,areaname FROM ".$ecs->table('area');
    $rs = $db->query($sql);
    $area_ranks = array();
    while ($row = $db->FetchRow($rs))
    {
    	$area_ranks[$row['areaid']] = $row['areaname'];
    }
    $smarty->assign('area_ranks',   $area_ranks);
    $smarty->assign('ur_here',      $_LANG['03_users_list']);
    $smarty->assign('action_link',  array('text' => $_LANG['04_users_add'], 'href'=>'users.php?act=add'));
	if(isset($_REQUEST['draw_user']))
	{
		$user_list = user_list($_REQUEST['draw_user']);
	}else
	{
		$user_list = user_list();
	}
    

    $smarty->assign('user_list',    $user_list['user_list']);
    $smarty->assign('filter',       $user_list['filter']);
    $smarty->assign('record_count', $user_list['record_count']);
    $smarty->assign('page_count',   $user_list['page_count']);
    $smarty->assign('full_page',    1);
    $smarty->assign('sort_user_id', '<img src="images/sort_desc.gif">');

    assign_query_info();
    $smarty->display('users_list.htm');
}
elseif ($_REQUEST['act'] == 'user_logs')
{
	$user_id= $_REQUEST['id'];
	$sql = "select * from ".$ecs->table('order_info').' WHERE user_id='.$user_id;
	$order_list = $db->getAll($sql);
	foreach ($order_list as $key=>$value)
	{
		$sql = "select * from ".$ecs->table('account_log').' WHERE user_id='.$user_id.' and change_desc like'."'%".$value['order_sn'].",回贈:金錢%'";
		$pan = $db->getOne($sql);
		if($pan)
		{
			
		}else 
		{
			
        $order_mey = $value['goods_amount'] - $value['discount'];
        $sql = "select o.goods_id,o.goods_price,o.goods_number from ".$GLOBALS['ecs']->table('order_goods')." as o, ".$GLOBALS['ecs']->table('suppliers')." as s where o.suppliers_id = s.suppliers_id and ".
        		"o.extension_code is null and s.cy_vip = 0 and o.order_id = $value[order_id]";
        $res = $db->getAll($sql);
        foreach($res as $v){
        	$order_mey = $order_mey - ($v['goods_price'] * $v['goods_number']);
        }
        $use_money = round(0.01 * $order_mey,2);
        $info = sprintf($_LANG['separate_info'], $value['order_sn'],$use_money, 0);
        
        
        
        /* 插入帐户变动记录 */
        $account_log = array(
        		'user_id'       => $user_id,
        		'user_money'    => $use_money,
        		'frozen_money'  => 0,
        		'rank_points'   => 0,
        		'pay_points'    => 0,
        		'change_time'   => gmtime(),
        		'change_desc'   => '訂單號'.$value['order_sn'].',回贈:金錢'.$use_money,
        		'change_type'   => 99
        );
        $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('account_log'), $account_log, 'INSERT');
        
        /* 更新用户信息 */
        $sql = "UPDATE " . $GLOBALS['ecs']->table('users') .
        " SET user_money = user_money + ('$use_money')," .
        " frozen_money = frozen_money + ('0')," .
        " rank_points = rank_points + ('0')," .
        " pay_points = pay_points + ('0')" .
        " WHERE user_id = '$user_id' LIMIT 1";
        
        $GLOBALS['db']->query($sql);
        
		}
	}
}
/*------------------------------------------------------ */
//-- ajax返回用户列表
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'query')
{
	
    $user_list = user_list_app();
	
    $smarty->assign('user_list',    $user_list['user_list']);
    $smarty->assign('filter',       $user_list['filter']);
    $smarty->assign('record_count', $user_list['record_count']);
    $smarty->assign('page_count',   $user_list['page_count']);

    $sort_flag  = sort_flag($user_list['filter']);
    $smarty->assign($sort_flag['tag'], $sort_flag['img']);

    make_json_result($smarty->fetch('user_app_info.htm'), '', array('filter' => $user_list['filter'], 'page_count' => $user_list['page_count']));
}

/*------------------------------------------------------ */
//-- 添加会员帐号
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'add')
{
    /* 检查权限 */
    admin_priv('users_manage');

    $user = array(  'rank_points'   => $_CFG['register_points'],
                    'pay_points'    => $_CFG['register_points'],
                    'sex'           => 0,
                    'credit_line'   => 0
                    );
    /* 取出注册扩展字段 */
    $sql = 'SELECT * FROM ' . $ecs->table('reg_fields') . ' WHERE type < 2 AND display = 1 AND id != 6 ORDER BY dis_order, id';
    $extend_info_list = $db->getAll($sql);
    $smarty->assign('extend_info_list', $extend_info_list);

    $smarty->assign('rate_list', $GLOBALS['db']->getAll("select * from ".$GLOBALS['ecs']->table('area_exchange_rate')));

    $smarty->assign('ur_here',          $_LANG['04_users_add']);
    $smarty->assign('action_link',      array('text' => $_LANG['03_users_list'], 'href'=>'users.php?act=list'));
    $smarty->assign('form_action',      'insert');
    $smarty->assign('user',             $user);
    $smarty->assign('special_ranks',    get_rank_list(true));
    $smarty->assign('rate_list', $GLOBALS['db']->getAll("select * from ".$GLOBALS['ecs']->table('area_exchange_rate')));
    assign_query_info();
    $smarty->display('user_info.htm');
}

/*------------------------------------------------------ */
//-- 添加会员帐号
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'insert')
{
    /* 检查权限 */
    admin_priv('users_manage');
    $username = empty($_POST['username']) ? '' : trim($_POST['username']);
    $password = empty($_POST['password']) ? '' : trim($_POST['password']);
    $email = empty($_POST['email']) ? '' : trim($_POST['email']);
    $sex = empty($_POST['sex']) ? 0 : intval($_POST['sex']);
    $sex = in_array($sex, array(0, 1, 2)) ? $sex : 0;
    $birthday = $_POST['birthdayYear'] . '-' .  $_POST['birthdayMonth'] . '-' . $_POST['birthdayDay'];
    $rank = empty($_POST['user_rank']) ? 0 : intval($_POST['user_rank']);
    $credit_line = empty($_POST['credit_line']) ? 0 : floatval($_POST['credit_line']);

    $parent_name = empty($_POST['parent_name']) ? '' : trim($_POST['parent_name']);

    $check_area = empty($_POST['check_area']) ? -1 : intval($_POST['check_area']); //是否修改店鋪

    $dl = empty($_POST['is_dl']) ? 0 : intval($_POST['is_dl']);


    $parent_id = 0;
    if(!empty($parent_name)){
        $sql = "select user_id from ".$GLOBALS['ecs']->table('users')." where email='".$parent_name."' or user_name='".$parent_name."' or mobile_phone='".$parent_name."'";
        $re = $GLOBALS['db']->getAll($sql);

        if(count($re) == 0){
            $msg = '不存在该推荐人用户';
            sys_msg($msg, 1);
        }elseif(count($re) > 1){
            $msg = '该条件的推荐人存在多个用户，请填写其它条件';
            sys_msg($msg, 1);
        }

        $parent_id = $re[0]['user_id'];
    }

    $users =& init_users();

    if (!$users->add_user($username, $password, $email))
    {
        /* 插入会员数据失败 */
        if ($users->error == ERR_INVALID_USERNAME)
        {
            $msg = $_LANG['username_invalid'];
        }
        elseif ($users->error == ERR_USERNAME_NOT_ALLOW)
        {
            $msg = $_LANG['username_not_allow'];
        }
        elseif ($users->error == ERR_USERNAME_EXISTS)
        {
            $msg = $_LANG['username_exists'];
        }
        elseif ($users->error == ERR_INVALID_EMAIL)
        {
            $msg = $_LANG['email_invalid'];
        }
        elseif ($users->error == ERR_EMAIL_NOT_ALLOW)
        {
            $msg = $_LANG['email_not_allow'];
        }
        elseif ($users->error == ERR_EMAIL_EXISTS)
        {
            $msg = $_LANG['email_exists'];
        }
        else
        {
            //die('Error:'.$users->error_msg());
        }
        sys_msg($msg, 1);
    }

    /* 注册送积分 */
    if (!empty($GLOBALS['_CFG']['register_points']))
    {
        log_account_change($_SESSION['user_id'], 0, 0, $GLOBALS['_CFG']['register_points'], $GLOBALS['_CFG']['register_points'], $_LANG['register_points']);
    }

    if(!empty($parent_id)){
        $sql="UPDATE ".$ecs->table('users'). "SET parent_id=$parent_id WHERE user_name= '".$username."'";
        $db->query($sql);
    }

    /*把新注册用户的扩展信息插入数据库*/
    $sql = 'SELECT id FROM ' . $ecs->table('reg_fields') . ' WHERE type = 0 AND display = 1 ORDER BY dis_order, id';   //读出所有扩展字段的id
    $fields_arr = $db->getAll($sql);

    $extend_field_str = '';    //生成扩展字段的内容字符串
    $user_id_arr = $users->get_profile_by_name($username);
    foreach ($fields_arr AS $val)
    {
        $extend_field_index = 'extend_field' . $val['id'];
        if(!empty($_POST[$extend_field_index]))
        {
            $temp_field_content = strlen($_POST[$extend_field_index]) > 100 ? mb_substr($_POST[$extend_field_index], 0, 99) : $_POST[$extend_field_index];
            $extend_field_str .= " ('" . $user_id_arr['user_id'] . "', '" . $val['id'] . "', '" . $temp_field_content . "'),";
        }
    }
    $extend_field_str = substr($extend_field_str, 0, -1);

    if ($extend_field_str)      //插入注册扩展数据
    {
        $sql = 'INSERT INTO '. $ecs->table('reg_extend_info') . ' (`user_id`, `reg_field_id`, `content`) VALUES' . $extend_field_str;
        $db->query($sql);
    }
    $check_area = empty($_POST['check_area']) ? -1 : intval($_POST['check_area']); //是否修改店鋪

    if($check_area > 0){
    	if($_POST['area_id']>0){
    		$other['areaid'] = $_POST['area_id'];
    	}
    }
    /* 更新会员的其它信息 */
    $other =  array();
    $other['credit_line'] = $credit_line;
    $other['user_rank']  = $rank;
    $other['sex']        = $sex;
    $other['birthday']   = $birthday;
    $other['reg_time'] = local_strtotime(local_date('Y-m-d H:i:s'));

    $other['msn'] = isset($_POST['extend_field1']) ? htmlspecialchars(trim($_POST['extend_field1'])) : '';
    $other['qq'] = isset($_POST['extend_field2']) ? htmlspecialchars(trim($_POST['extend_field2'])) : '';
    $other['office_phone'] = isset($_POST['extend_field3']) ? htmlspecialchars(trim($_POST['extend_field3'])) : '';
    $other['home_phone'] = isset($_POST['extend_field4']) ? htmlspecialchars(trim($_POST['extend_field4'])) : '';
    $other['mobile_phone'] = isset($_POST['extend_field5']) ? htmlspecialchars(trim($_POST['extend_field5'])) : '';

    if($check_area > 0){
        if($_POST['area_id']>0){
            $other['areaid'] = $_POST['area_id'];
        }
    }

    if($dl>0){
        $other['sfz_number'] =  $_POST['sfz_number'];

        /*处理图片*/
        $img_name_z = basename($image->upload_image($_FILES['sfz_z'],'sfz_image'));
        if($img_name_z)  $other['sfz_image_z'] = $img_name_z;
        $img_name_b = basename($image->upload_image($_FILES['sfz_b'],'sfz_image'));
        if($img_name_b)  $other['sfz_image_b'] = $img_name_b;

    }

    $db->autoExecute($ecs->table('users'), $other, 'UPDATE', "user_name = '$username'");

    /* 记录管理员操作 */
    admin_log($_POST['username'], 'add', 'users');

    /* 提示信息 */
    $link[] = array('text' => $_LANG['go_back'], 'href'=>'users.php?act=list');
    sys_msg(sprintf($_LANG['add_success'], htmlspecialchars(stripslashes($_POST['username']))), 0, $link);

}

elseif($_REQUEST['act'] == 'chang_rank'){
    $rank = $_GET['rank'];
    $re['dl']= 0;
    if(!empty($rank)){
        $sql = "select dl_pd from ".$GLOBALS['ecs']->table('user_rank')." where rank_id=".$rank;
        $res = $GLOBALS['db']->getOne($sql);

        if($res>0){
            $re['dl']=1;
        }
    }
    make_json_result($re);
}

/*------------------------------------------------------ */
//-- 编辑用户帐号
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'edit')
{
    /* 检查权限 */
    admin_priv('users_manage');

    $sql = "SELECT u.user_name,u.js_message, u.sex, u.birthday, u.pay_points, u.rank_points, u.user_rank , u.user_money, u.frozen_money, u.credit_line, u.parent_id, u2.user_name as parent_username, u.qq, u.msn, u.office_phone, u.home_phone, u.mobile_phone,u.rank_vip".
        " ,u.sfz_number,u.sfz_image_z,u.sfz_image_b FROM " .$ecs->table('users'). " u LEFT JOIN " . $ecs->table('users') . " u2 ON u.parent_id = u2.user_id WHERE u.user_id='$_GET[id]'";

    $row = $db->GetRow($sql);
    $row['user_name'] = addslashes($row['user_name']);
    $users  =& init_users();
    $user   = $users->get_user_info($row['user_name']);//这个方法有问题。如果是用户名为空就会导致数据有问题。下面的查询能覆盖错误的数据
  
    $user['areaname'] = $db->getOne(" select areaname from ".$ecs->table('area')." where areaid = ".$user['areaid']);
    $sql = "SELECT u.user_id,u.email,u.js_message, u.sex, u.birthday, u.pay_points, u.rank_points, u.user_rank , u.user_money, u.frozen_money, u.credit_line, u.parent_id, u2.user_name as parent_username, u.qq, u.msn,
    u.office_phone, u.home_phone, u.mobile_phone, u.rank_vip,u.sfz_number,u.sfz_image_z,u.sfz_image_b ".
        " FROM " .$ecs->table('users'). " u LEFT JOIN " . $ecs->table('users') . " u2 ON u.parent_id = u2.user_id WHERE u.user_id='$_GET[id]'";

    $row = $db->GetRow($sql);
   
    if ($row)
    {
        $user['user_id']        = $row['user_id'];
        $user['js_message'] 	= $row['js_message'];
        $user['sex']            = $row['sex'];
        $user['email']            = $row['email'];
        $user['birthday']       = date($row['birthday']);
        $user['pay_points']     = $row['pay_points'];
        $user['rank_points']    = $row['rank_points'];
        $user['user_rank']      = $row['user_rank'];
        $user['user_money']     = $row['user_money'];
        $user['frozen_money']   = $row['frozen_money'];
        $user['credit_line']    = $row['credit_line'];
        $user['formated_user_money'] = price_format($row['user_money']);
        $user['formated_frozen_money'] = price_format($row['frozen_money']);
        $user['parent_id']      = $row['parent_id'];
        $user['parent_username']= $row['parent_username'];
        $user['qq']             = $row['qq'];
        $user['msn']            = $row['msn'];
        $user['office_phone']   = $row['office_phone'];
        $user['home_phone']     = $row['home_phone'];
        $user['mobile_phone']   = $row['mobile_phone'];
        $user['sfz_number']   = $row['sfz_number'];
        $user['sfz_image_z']   = $row['sfz_image_z'];
        $user['sfz_image_b']   = $row['sfz_image_b'];
        if(!empty($row['rank_vip'])){
            $user['user_rank']      = 0;
        }
    }
    else
    {
          $link[] = array('text' => $_LANG['go_back'], 'href'=>'users.php?act=list');
          sys_msg($_LANG['username_invalid'], 0, $links);
//        $user['sex']            = 0;
//        $user['pay_points']     = 0;
//        $user['rank_points']    = 0;
//        $user['user_money']     = 0;
//        $user['frozen_money']   = 0;
//        $user['credit_line']    = 0;
//        $user['formated_user_money'] = price_format(0);
//        $user['formated_frozen_money'] = price_format(0);
     }

    /* 取出注册扩展字段 */
    $sql = 'SELECT * FROM ' . $ecs->table('reg_fields') . ' WHERE type < 2 AND display = 1 AND id != 6 ORDER BY dis_order, id';
    $extend_info_list = $db->getAll($sql);

    $sql = 'SELECT reg_field_id, content ' .
           'FROM ' . $ecs->table('reg_extend_info') .
           " WHERE user_id = $user[user_id]";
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
            case 1:     $extend_info_list[$key]['content'] = $user['msn']; break;
            case 2:     $extend_info_list[$key]['content'] = $user['qq']; break;
            case 3:     $extend_info_list[$key]['content'] = $user['office_phone']; break;
            case 4:     $extend_info_list[$key]['content'] = $user['home_phone']; break;
            case 5:     $extend_info_list[$key]['content'] = $user['mobile_phone']; break;
            default:    $extend_info_list[$key]['content'] = empty($temp_arr[$val['id']]) ? '' : $temp_arr[$val['id']] ;
        }
    }

    $smarty->assign('extend_info_list', $extend_info_list);

    /* 当前会员推荐信息 */
	if(isset($GLOBALS['_CFG']['affiliate']))
	{
    $affiliate = unserialize($GLOBALS['_CFG']['affiliate']);
    $smarty->assign('affiliate', $affiliate);
	}
    empty($affiliate) && $affiliate = array();

    if(empty($affiliate['config']['separate_by']))
    {
        //推荐注册分成
        $affdb = array();
		if(isset($affiliate['item']))
		{
        $num = count($affiliate['item']);
        }else
		{
			$num = 0;
		}
		$up_uid = "'$_GET[id]'";
        for ($i = 1 ; $i <=$num ;$i++)
        {
            $count = 0;
            if ($up_uid)
            {
                $sql = "SELECT user_id FROM " . $ecs->table('users') . " WHERE parent_id IN($up_uid)";
                $query = $db->query($sql);
                $up_uid = '';
                while ($rt = $db->fetch_array($query))
                {
                    $up_uid .= $up_uid ? ",'$rt[user_id]'" : "'$rt[user_id]'";
                    $count++;
                }
            }
            $affdb[$i]['num'] = $count;
        }
        if (isset($affdb[1]['num'])&&$affdb[1]['num'] > 0)
        {
            $smarty->assign('affdb', $affdb);
        }
    }


    $smarty->assign('rate_list', $GLOBALS['db']->getAll("select * from ".$GLOBALS['ecs']->table('area_exchange_rate')));
    assign_query_info();
    $smarty->assign('ur_here',          $_LANG['users_edit']);
    $smarty->assign('action_link',      array('text' => $_LANG['03_users_list'], 'href'=>'users.php?act=list&' . list_link_postfix()));
    
    $smarty->assign('user',             $user);
    $smarty->assign('form_action',      'update');
    $smarty->assign('special_ranks',    get_rank_list(true));
    $smarty->display('user_info.htm');
}

/*------------------------------------------------------ */
//-- 更新用户帐号
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'update')
{
    /* 检查权限 */
    admin_priv('users_manage');
    $check_area = empty($_POST['check_area']) ? -1 : intval($_POST['check_area']); //是否修改店鋪
    $user_id = empty($_POST['id']) ? 0 : intval($_POST['id']);
    $username = empty($_POST['username']) ? '' : trim($_POST['username']);
    $password = empty($_POST['password']) ? '' : trim($_POST['password']);
    $email = empty($_POST['email']) ? '' : trim($_POST['email']);
    $sex = empty($_POST['sex']) ? 0 : intval($_POST['sex']);
    $js_message = $_POST['js_message'];
    $sex = in_array($sex, array(0, 1, 2)) ? $sex : 0;
    $birthday = $_POST['birthdayYear'] . '-' .  $_POST['birthdayMonth'] . '-' . $_POST['birthdayDay'];
    $rank = empty($_POST['user_rank']) ? 0 : intval($_POST['user_rank']);
    $credit_line = empty($_POST['credit_line']) ? 0 : floatval($_POST['credit_line']);
    $parent_name = empty($_POST['parent_name']) ? '' : trim($_POST['parent_name']);
    //修改用户等级设置VIP生成用户二维码图片
    if($rank == 1)
    {	
    	//生成二维码并插入数据库接口调用
    	$bodys = curl_main('http://13.75.95.147/webpostest/Common/SaveQRCode?user_id='.$user_id);
    	preg_match_all("/(True)/is",$bodys,$match);
    	if(empty($match))
    	{
    		$msg = 'VIP二维码图片生成错误，请联系开发人员！';
    		sys_msg($msg, 1);
    	}
    	$sql = " select up_vip_time from ".$GLOBALS['ecs']->table('users')." WHERE user_id= ".$user_id;
    	$pan_up = $GLOBALS['db']->getOne($sql);
    	
    	if($pan_up == null)
    	{
    	$up_vip_time = local_date($GLOBALS['_CFG']['time_format'], gmtime());
    	$sql="UPDATE ".$GLOBALS['ecs']->table('users'). "SET up_vip_time='$up_vip_time',rank_vip=0 WHERE user_id= ".$user_id;
    	$db->query($sql);
    	}
    }
  
    //修改用户等级设置VIP生成用户二维码图片



    $parent_id = 0;
    if(!empty($parent_name)){
        $sql = "select user_id from ".$GLOBALS['ecs']->table('users')." where email='".$parent_name."' or user_name='".$parent_name."' or mobile_phone='".$parent_name."'";
        $re = $GLOBALS['db']->getAll($sql);

        if(count($re) == 0){
            $msg = '不存在该推荐人用户';
            sys_msg($msg, 1);
        }elseif(count($re) > 1){
            $msg = '该条件的推荐人存在多个用户，请填写其它条件';
            sys_msg($msg, 1);
        }

        $parent_id = $re[0]['user_id'];
    }

    $users  =& init_users();

    if (!$users->edit_user_s(array('user_id'=>$user_id, 'password'=>$password, 'email'=>$email, 'gender'=>$sex, 'bday'=>$birthday ), 1))
    {
        if ($users->error == ERR_EMAIL_EXISTS)
        {
            $msg = $_LANG['email_exists'];
        }
        else
        {
            $msg = $_LANG['edit_user_failed'];
        }
       
        sys_msg($msg, 1);
    }
    $sql="UPDATE ".$ecs->table('users'). "SET js_message=$js_message WHERE user_id= '".$user_id."'";
    $db->query($sql);
    if(!empty($parent_id)){
        $sql="UPDATE ".$ecs->table('users'). "SET parent_id=$parent_id WHERE user_id= ".$user_id;
        $db->query($sql);
    }
    
    if(!empty($password))
    {
			$sql="UPDATE ".$ecs->table('users'). "SET `ec_salt`='0' WHERE user_name= '".$username."'";
			$db->query($sql);
	}
    /* 更新用户扩展字段的数据 */
    $sql = 'SELECT id FROM ' . $ecs->table('reg_fields') . ' WHERE type = 0 AND display = 1 ORDER BY dis_order, id';   //读出所有扩展字段的id
    $fields_arr = $db->getAll($sql);
    $user_id_arr = $users->get_profile_by_name($username);
    //$user_id = $user_id_arr['user_id'];

    foreach ($fields_arr AS $val)       //循环更新扩展用户信息
    {
        $extend_field_index = 'extend_field' . $val['id'];
        if(isset($_POST[$extend_field_index]))
        {
            $temp_field_content = strlen($_POST[$extend_field_index]) > 100 ? mb_substr($_POST[$extend_field_index], 0, 99) : $_POST[$extend_field_index];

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


    /* 更新会员的其它信息 */
    $other =  array();
    $other['credit_line'] = $credit_line;
    $other['user_rank'] = $rank;

    if($check_area > 0){
        if($_POST['area_id']>0){
            $other['areaid'] = $_POST['area_id'];

            $sql = "select * from ".$GLOBALS['ecs']->table('users')." where user_id=".$user_id;
            $user_info = $GLOBALS['db']->getRow($sql);
            $sql = "select AreaExchangeRateId from ".$GLOBALS['ecs']->table('area')." where areaid = ".$user_info['areaid'];
            $rate = $GLOBALS['db']->getOne($sql);
            if($_POST['rate_id'] != $rate){
                $hl = huo_lu($rate,$_POST['rate_id']); //匯率
                $other['user_money'] =  round($user_info['user_money']*$hl,2);
                $other['frozen_money'] =  round($user_info['frozen_money']*$hl,2);
                $other['dl_money'] =  round($user_info['dl_money']*$hl,2);
            }
        }
    }

    $other['msn'] = isset($_POST['extend_field1']) ? htmlspecialchars(trim($_POST['extend_field1'])) : '';
    $other['qq'] = isset($_POST['extend_field2']) ? htmlspecialchars(trim($_POST['extend_field2'])) : '';
    $other['office_phone'] = isset($_POST['office_phone']) ? htmlspecialchars(trim($_POST['office_phone'])) : '';
    $other['home_phone'] = isset($_POST['home_phone']) ? htmlspecialchars(trim($_POST['home_phone'])) : '';
    $other['mobile_phone'] = isset($_POST['mobile_phone']) ? htmlspecialchars(trim($_POST['mobile_phone'])) : '';

    $db->autoExecute($ecs->table('users'), $other, 'UPDATE', "user_id = '$user_id'");

    /* 记录管理员操作 */
    admin_log($username, 'edit', 'users');

    /* 提示信息 */
    $links[0]['text']    = $_LANG['goto_list'];
    $links[0]['href']    = 'users.php?act=list&' . list_link_postfix();
    $links[1]['text']    = $_LANG['go_back'];
    $links[1]['href']    = 'javascript:history.back()';

    sys_msg($_LANG['update_success'], 0, $links);

}

/*------------------------------------------------------ */
//-- 批量删除会员帐号
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'batch_remove')
{
    /* 检查权限 */
    admin_priv('users_drop');

    if (isset($_POST['checkboxes']))
    {
		$count = count($_POST['checkboxes']);
		$sql = "SELECT mes_name FROM " . $ecs->table('bodymes_user') . " WHERE mid " . db_create_in($_POST['checkboxes']);
        $col = $db->getCol($sql);
        $usernames = implode(',',addslashes_deep($col));
		$sql = "SELECT user_id FROM " . $ecs->table('bodymes_user') . " WHERE mid " . db_create_in($_POST['checkboxes']);
        $user_id = $db->getOne($sql);
		
        $sql = "delete   FROM " . $ecs->table('bodymes_user') . " WHERE mid " . db_create_in($_POST['checkboxes']);
       $GLOBALS['db']->query($sql);
        
        admin_log($usernames, 'batch_remove', 'bodymes_user');

        $lnk[] = array('text' => $_LANG['go_back'], 'href'=>'users_app.php?act=applist&id='.$user_id);
        sys_msg(sprintf($_LANG['batch_remove_success'], $count), 0, $lnk);
    }
    else
    {
        $lnk[] = array('text' => $_LANG['go_back'], 'href'=>'users_app.php?act=applist&id='.$user_id);
        sys_msg($_LANG['no_select_user'], 0, $lnk);
    }
}
elseif ($_REQUEST['act'] == 'applist')
{
   /* 检查权限 */
    admin_priv('users_manage');
	$id = empty($_REQUEST['id']) ? 0 : intval($_REQUEST['id']);
   
	
    $smarty->assign('ur_here',      $_LANG['03_users_list']);
    $smarty->assign('action_link',  array('text' => $_LANG['04_users_add'], 'href'=>'users.php?act=add'));
	
	$user_list = user_list_app($id);
	
    
	$smarty->assign('uid',    $id);
    $smarty->assign('user_list',    $user_list['user_list']);
    $smarty->assign('filter',       $user_list['filter']);
    $smarty->assign('record_count', $user_list['record_count']);
    $smarty->assign('page_count',   $user_list['page_count']);
    $smarty->assign('full_page',    1);
    $smarty->assign('sort_user_id', '<img src="images/sort_desc.gif">');

    assign_query_info();
    
	$smarty->display('user_app_info.htm');
}
/* 编辑用户名 */
elseif ($_REQUEST['act'] == 'edit_username')
{
    /* 检查权限 */
    check_authz_json('users_manage');

    $username = empty($_REQUEST['val']) ? '' : json_str_iconv(trim($_REQUEST['val']));
    $id = empty($_REQUEST['id']) ? 0 : intval($_REQUEST['id']);

    if ($id == 0)
    {
        make_json_error('NO USER ID');
        return;
    }

    if ($username == '')
    {
        make_json_error($GLOBALS['_LANG']['username_empty']);
        return;
    }

    $users =& init_users();

    if ($users->edit_user($id, $username))
    {
        if ($_CFG['integrate_code'] != 'ecshop')
        {
            /* 更新商城会员表 */
            $db->query('UPDATE ' .$ecs->table('users'). " SET user_name = '$username' WHERE user_id = '$id'");
        }

        admin_log(addslashes($username), 'edit', 'users');
        make_json_result(stripcslashes($username));
    }
    else
    {
        $msg = ($users->error == ERR_USERNAME_EXISTS) ? $GLOBALS['_LANG']['username_exists'] : $GLOBALS['_LANG']['edit_user_failed'];
        make_json_error($msg);
    }
}

/*------------------------------------------------------ */
//-- 编辑email
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_email')
{
    /* 检查权限 */
    check_authz_json('users_manage');

    $id = empty($_REQUEST['id']) ? 0 : intval($_REQUEST['id']);
    $email = empty($_REQUEST['val']) ? '' : json_str_iconv(trim($_REQUEST['val']));

    $users =& init_users();

    $sql = "SELECT user_name FROM " . $ecs->table('users') . " WHERE user_id = '$id'";
    $username = $db->getOne($sql);


    if (is_email($email))
    {
        if ($users->edit_user(array('username'=>$username, 'email'=>$email)))
        {
            admin_log(addslashes($username), 'edit', 'users');

            make_json_result(stripcslashes($email));
        }
        else
        {
            $msg = ($users->error == ERR_EMAIL_EXISTS) ? $GLOBALS['_LANG']['email_exists'] : $GLOBALS['_LANG']['edit_user_failed'];
            make_json_error($msg);
        }
    }
    else
    {
        make_json_error($GLOBALS['_LANG']['invalid_email']);
    }
}

/*------------------------------------------------------ */
//-- 编辑home_phone
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_home_phone')
{
    /* 检查权限 */
    check_authz_json('users_manage');

    $id = empty($_REQUEST['id']) ? 0 : intval($_REQUEST['id']);
    $home_phone = empty($_REQUEST['val']) ? '' : json_str_iconv(trim($_REQUEST['val']));

    $users =& init_users();

    if (is_numeric($home_phone))
    {
        $db->query('UPDATE ' .$ecs->table('users'). " SET home_phone = '$home_phone' WHERE user_id = '$id'");
        make_json_result(stripcslashes($home_phone));
    }
    else
    {
        make_json_error('请填写数字组合');
    }
}

/*------------------------------------------------------ */
//-- 编辑mobile_phone
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_mobile_phone')
{
    /* 检查权限 */
    check_authz_json('users_manage');

    $id = empty($_REQUEST['id']) ? 0 : intval($_REQUEST['id']);
    $mobile_phone = empty($_REQUEST['val']) ? '' : json_str_iconv(trim($_REQUEST['val']));

    $users =& init_users();

    if (is_numeric($mobile_phone))
    {
        $db->query('UPDATE ' .$ecs->table('users'). " SET mobile_phone = '$mobile_phone' WHERE user_id = '$id'");
        make_json_result(stripcslashes($mobile_phone));
    }
    else
    {
        make_json_error('请填写数字组合');
    }
}

/*------------------------------------------------------ */
//-- 编辑mobile_phone
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_reg_field')
{
    /* 检查权限 */
    check_authz_json('users_manage');

    $id = empty($_REQUEST['id']) ? 0 : intval($_REQUEST['id']);
    $reg_field = empty($_REQUEST['val']) ? '' : json_str_iconv(trim($_REQUEST['val']));

    $users =& init_users();

    if (is_numeric($reg_field))
    {
        $db->query('UPDATE ' .$ecs->table('reg_extend_info'). " SET content = '$reg_field' WHERE user_id = '$id' and reg_field_id = 8");
        make_json_result(stripcslashes($reg_field));
    }
    else
    {
        make_json_error('请填写数字组合');
    }
}


/*------------------------------------------------------ */
//-- 删除会员帐号
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'remove')
{
    /* 检查权限 */
    admin_priv('users_drop');

    $sql = "SELECT user_name FROM " . $ecs->table('users') . " WHERE user_id = '" . $_GET['id'] . "'";
    $username = $db->getOne($sql);
    /* 通过插件来删除用户 */
    $users =& init_users();
   // $users->remove_user($username); //已经删除用户所有数据

    /* 记录管理员操作 */
    admin_log(addslashes($username), 'remove', 'users');

    /* 提示信息 */
    $link[] = array('text' => $_LANG['go_back'], 'href'=>'users.php?act=list');
    sys_msg(sprintf($_LANG['remove_success'], $username), 0, $link);
}

/*------------------------------------------------------ */
//--  收货地址查看
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'address_list')
{
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    $sql = "SELECT a.*, c.region_name AS country_name, p.region_name AS province, ct.region_name AS city_name, d.region_name AS district_name ".
           " FROM " .$ecs->table('user_address'). " as a ".
           " LEFT JOIN " . $ecs->table('region') . " AS c ON c.region_id = a.country " .
           " LEFT JOIN " . $ecs->table('region') . " AS p ON p.region_id = a.province " .
           " LEFT JOIN " . $ecs->table('region') . " AS ct ON ct.region_id = a.city " .
           " LEFT JOIN " . $ecs->table('region') . " AS d ON d.region_id = a.district " .
           " WHERE user_id='$id'";
    $address = $db->getAll($sql);
    $smarty->assign('address',          $address);
    assign_query_info();
    $smarty->assign('ur_here',          $_LANG['address_list']);
    $smarty->assign('action_link',      array('text' => $_LANG['03_users_list'], 'href'=>'users.php?act=list&' . list_link_postfix()));
    $smarty->display('user_address_list.htm');
}

/*------------------------------------------------------ */
//-- 脱离推荐关系
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'remove_parent')
{
    /* 检查权限 */
    admin_priv('users_manage');

    $sql = "UPDATE " . $ecs->table('users') . " SET parent_id = 0 WHERE user_id = '" . $_GET['id'] . "'";
    $db->query($sql);

    /* 记录管理员操作 */
    $sql = "SELECT user_name FROM " . $ecs->table('users') . " WHERE user_id = '" . $_GET['id'] . "'";
    $username = $db->getOne($sql);
    admin_log(addslashes($username), 'edit', 'users');

    /* 提示信息 */
    $link[] = array('text' => $_LANG['go_back'], 'href'=>'users.php?act=list');
    sys_msg(sprintf($_LANG['update_success'], $username), 0, $link);
}

/*------------------------------------------------------ */
//-- 查看用户推荐会员列表
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'aff_list')
{
    /* 检查权限 */
    admin_priv('users_manage');
    $smarty->assign('ur_here',      $_LANG['03_users_list']);

    $auid = $_GET['auid'];
    $user_list['user_list'] = array();

    $affiliate = unserialize($GLOBALS['_CFG']['affiliate']);
    $smarty->assign('affiliate', $affiliate);

    empty($affiliate) && $affiliate = array();

    $num = count($affiliate['item']);
    $up_uid = "'$auid'";
    $all_count = 0;
    for ($i = 1; $i<=$num; $i++)
    {
        $count = 0;
        if ($up_uid)
        {
            $sql = "SELECT user_id FROM " . $ecs->table('users') . " WHERE parent_id IN($up_uid)";
            $query = $db->query($sql);
            $up_uid = '';
            while ($rt = $db->fetch_array($query))
            {
                $up_uid .= $up_uid ? ",'$rt[user_id]'" : "'$rt[user_id]'";
                $count++;
            }
        }
        $all_count += $count;

        if ($count)
        {
            $sql = "SELECT user_id, user_name, '$i' AS level, email, is_validated, user_money, frozen_money, rank_points, pay_points, reg_time ".
                    " FROM " . $GLOBALS['ecs']->table('users') . " WHERE user_id IN($up_uid)" .
                    " ORDER by level, user_id";
            $user_list['user_list'] = array_merge($user_list['user_list'], $db->getAll($sql));
        }
    }

    $temp_count = count($user_list['user_list']);
    for ($i=0; $i<$temp_count; $i++)
    {
        $user_list['user_list'][$i]['reg_time'] = local_date($_CFG['date_format'], $user_list['user_list'][$i]['reg_time']);
    }

    $user_list['record_count'] = $all_count;

    $smarty->assign('user_list',    $user_list['user_list']);
    $smarty->assign('record_count', $user_list['record_count']);
    $smarty->assign('full_page',    1);
    $smarty->assign('action_link',  array('text' => $_LANG['back_note'], 'href'=>"users.php?act=edit&id=$auid"));

    assign_query_info();
    $smarty->display('affiliate_list.htm');
}
function user_list_app($id=0)
{
	$result = get_filter();
    if ($result === false)
    {
        /* 过滤条件 */
        $filter['keywords'] = empty($_REQUEST['keywords']) ? '' : trim($_REQUEST['keywords']);
        $filter['tels'] = empty($_REQUEST['tels']) ? '' : trim($_REQUEST['tels']);
        $filter['sort_by']    = empty($_REQUEST['sort_by'])    ? 'mid' : trim($_REQUEST['sort_by']);
        $filter['sort_order'] = empty($_REQUEST['sort_order']) ? 'DESC'     : trim($_REQUEST['sort_order']);
       $filter['emails'] = empty($_REQUEST['emails']) ? '' : trim($_REQUEST['emails']);
$filter['mid'] = empty($_REQUEST['mid']) ? '' : trim($_REQUEST['mid']);
		if($id==0)
		{
			
			if(isset($filter['mid']))
			$id = $filter['mid'];
		}
		$ex_where = ' WHERE user_id='.$id."   ";
    	if ($filter['keywords'])
        {
            $ex_where .= " AND mes_name LIKE '%" . mysql_like_quote($filter['keywords']) ."%'";
        }
        if ($filter['tels'])
        {
        	$ex_where .= " AND  phone LIKE '%" .$filter['tels'] ."%' ";
        }
		if ($filter['emails'])
        {
        	$ex_where .= " AND email = '" .$filter['emails'] ."'";
        }
        $filter['record_count'] = $GLOBALS['db']->getOne("SELECT COUNT(*) FROM " . $GLOBALS['ecs']->table('bodymes_user') . $ex_where);

        /* 分页大小 */
        $filter = page_and_size($filter);
        $sql = "SELECT * ".
                " FROM " . $GLOBALS['ecs']->table('bodymes_user') . $ex_where .
                " ORDER by " . $filter['sort_by'] . ' ' . $filter['sort_order'] .
                " LIMIT " . $filter['start'] . ',' . $filter['page_size'];
		
        $filter['keywords'] = stripslashes($filter['keywords']);
        set_filter($filter, $sql);
    }
    else
    {
        $sql    = $result['sql'];
        $filter = $result['filter'];
    }

    $user_list = $GLOBALS['db']->getAll($sql);

 

    $arr = array('user_list' => $user_list, 'filter' => $filter,
        'page_count' => $filter['page_count'], 'record_count' => $filter['record_count']);

    return $arr;
}
/**
 *  返回用户列表数据
 *
 * @access  public
 * @param
 *
 * @return void
 */
function user_list($draw_user=0)
{
    $result = get_filter();
    if ($result === false)
    {
        /* 过滤条件 */
        $filter['keywords'] = empty($_REQUEST['keywords']) ? '' : trim($_REQUEST['keywords']);
        $filter['tels'] = empty($_REQUEST['tels']) ? '' : trim($_REQUEST['tels']);
        $filter['emails'] = empty($_REQUEST['emails']) ? '' : trim($_REQUEST['emails']);
        if (isset($_REQUEST['is_ajax']) && $_REQUEST['is_ajax'] == 1)
        {
            $filter['keywords'] = json_str_iconv($filter['keywords']);
        }
        $filter['rank'] = empty($_REQUEST['rank']) ? 0 : intval($_REQUEST['rank']);
        $filter['area_rank'] = empty($_REQUEST['area_rank']) ? 0 : intval($_REQUEST['area_rank']);
        $filter['pay_points_gt'] = empty($_REQUEST['pay_points_gt']) ? 0 : intval($_REQUEST['pay_points_gt']);
        $filter['pay_points_lt'] = empty($_REQUEST['pay_points_lt']) ? 0 : intval($_REQUEST['pay_points_lt']);

        $filter['sort_by']    = empty($_REQUEST['sort_by'])    ? 'user_id' : trim($_REQUEST['sort_by']);
        $filter['sort_order'] = empty($_REQUEST['sort_order']) ? 'DESC'     : trim($_REQUEST['sort_order']);
        $filter['webpos'] = empty($_REQUEST['webpos']) ? 0 : intval($_REQUEST['webpos']);
		$filter['draw_user'] = empty($_REQUEST['draw_user']) ? 0 : intval($_REQUEST['draw_user']);
        $ex_where = ' WHERE 1 ';

        if(empty($filter['webpos'])){
            $ex_where .= " AND (webpos = " .$filter['webpos']." or webpos is null) ";
        }else{
            $ex_where .= " AND webpos = " .$filter['webpos'];
        }


    	if ($filter['keywords'])
        {
            $ex_where .= " AND user_name LIKE '%" . mysql_like_quote($filter['keywords']) ."%'";
        }
        if ($filter['tels'])
        {
        	$ex_where .= " AND ( mobile_phone LIKE '%" .$filter['tels'] ."%'  or home_phone LIKE '%".$filter['tels'] ."%' or office_phone LIKE '%".$filter['tels'] ."%') ";
        }
        if ($filter['emails'])
        {
        	$ex_where .= " AND email = '" .$filter['emails'] ."'";
        }
        if ($filter['area_rank'])
        {
        	$ex_where .= " AND areaid = '" .$filter['area_rank'] ."'";
        }
		if ($filter['draw_user'])
        {
        	$ex_where .= " AND draw_user = '" .$filter['draw_user'] ."'";
        }
        if ($filter['rank'])
        {
            $sql = "SELECT min_points, max_points, special_rank FROM ".$GLOBALS['ecs']->table('user_rank')." WHERE rank_id = '$filter[rank]'";
            $row = $GLOBALS['db']->getRow($sql);
            if ($row['special_rank'] > 0)
            {
                /* 特殊等级 */
                $ex_where .= " AND user_rank = '$filter[rank]' ";
            }
            else
            {
                $ex_where .= " AND rank_points >= " . intval($row['min_points']) . " AND rank_points < " . intval($row['max_points']);
            }
        }
		if($draw_user==1)
		{
			$ex_where .= " AND draw_user=1 ";
			$filter['draw_user'] = 1;
		}
        if ($filter['pay_points_gt'])
        {
             $ex_where .=" AND pay_points >= '$filter[pay_points_gt]' ";
        }
        if ($filter['pay_points_lt'])
        {
            $ex_where .=" AND pay_points < '$filter[pay_points_lt]' ";
        }
		
        $filter['record_count'] = $GLOBALS['db']->getOne("SELECT COUNT(*) FROM " . $GLOBALS['ecs']->table('users') . $ex_where);

        /* 分页大小 */
        $filter = page_and_size($filter);
        $sql = "SELECT user_id,areaid, user_name, email, home_phone, mobile_phone, is_validated, user_money, frozen_money, rank_points, pay_points, reg_time ".
                " FROM " . $GLOBALS['ecs']->table('users') . $ex_where .
                " ORDER by " . $filter['sort_by'] . ' ' . $filter['sort_order'] .
                " LIMIT " . $filter['start'] . ',' . $filter['page_size'];

        $filter['keywords'] = stripslashes($filter['keywords']);
        set_filter($filter, $sql);
    }
    else
    {
        $sql    = $result['sql'];
        $filter = $result['filter'];
    }

    $user_list = $GLOBALS['db']->getAll($sql);

    $count = count($user_list);
    for ($i=0; $i<$count; $i++)
    {
        $user_list[$i]['reg_time'] = local_date($GLOBALS['_CFG']['date_format'], $user_list[$i]['reg_time']);
        $user_list[$i]['area_name'] = $GLOBALS['db']->getOne("SELECT areaname FROM ".$GLOBALS['ecs']->table('area')." WHERE areaid=".$user_list[$i]['areaid']);
        $user_list[$i]['reg_field'] = $GLOBALS['db']->getOne("SELECT content FROM ".$GLOBALS['ecs']->table('reg_extend_info')." WHERE reg_field_id = 8 and user_id = ". $user_list[$i]['user_id']);
    }

    $arr = array('user_list' => $user_list, 'filter' => $filter,
        'page_count' => $filter['page_count'], 'record_count' => $filter['record_count']);

    return $arr;
}
function curl_main($url, $head = 1) {
	$curl = curl_init ();
	// 设置你需要抓取的URL
	curl_setopt ( $curl, CURLOPT_URL, $url );
	// 设置header
	curl_setopt ( $curl, CURLOPT_HEADER, $head );
	// 设置cURL 参数，要求结果保存到字符串中还是输出到屏幕上。
	curl_setopt ( $curl, CURLOPT_RETURNTRANSFER, 1 );
	// 禁用后cURL将终止从服务端进行验证。使用CURLOPT_CAINFO选项设置证书使用CURLOPT_CAPATH选项设置证书目录 如果CURLOPT_SSL_VERIFYPEER(默认值为2)被启用，CURLOPT_SSL_VERIFYHOST需要被设置成TRUE否则设置为FALSE。
	curl_setopt ( $curl, CURLOPT_SSL_VERIFYPEER, false );
	// 1 检查服务器SSL证书中是否存在一个公用名(common name)。译者注：公用名(Common Name)一般来讲就是填写你将要申请SSL证书的域名 (domain)或子域名(sub domain)。2 检查公用名是否存在，并且是否与提供的主机名匹配。
	curl_setopt ( $curl, CURLOPT_SSL_VERIFYHOST, false );
	// 模拟浏览器
	curl_setopt ( $curl, CURLOPT_USERAGENT, "Mozilla/4.0 (compatible; MSIE 6.0; Windows NT 5.1; SV1; .NET CLR 1.1.4322; .NET CLR 2.0.50727)" );
	// 运行cURL，请求网页
	$data = curl_exec ( $curl );
	// 关闭URL请求
	curl_close ( $curl );
	// 显示获得的数据
	return $data;
}
?>