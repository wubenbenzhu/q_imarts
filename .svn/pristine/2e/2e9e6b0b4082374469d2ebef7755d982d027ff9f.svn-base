<?php

/**
 * ECSHOP 用户相关函数库
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: liubo $
 * $Id: lib_clips.php 17217 2011-01-19 06:29:08Z liubo $
 */

if (!defined('IN_ECS'))
{
    die('Hacking attempt');
}

/**
 *  获取指定用户的收藏商品列表
 *
 * @access  public
 * @param   int     $user_id        用户ID
 * @param   int     $num            列表最大数量
 * @param   int     $start          列表其实位置
 *
 * @return  array   $arr
 */
function get_collection_goods($user_id, $num = 10, $start = 0)
{
    $sql = 'SELECT g.goods_id, g.goods_name,g.goods_name_en,g.goods_thumb, g.market_price, g.shop_price AS org_price, '.
                "IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS shop_price, ".
                'g.promote_price, g.promote_start_date,g.promote_end_date, c.rec_id, c.is_attention' .
            ' FROM ' . $GLOBALS['ecs']->table('collect_goods') . ' AS c' .
            " LEFT JOIN " . $GLOBALS['ecs']->table('goods') . " AS g ".
                "ON g.goods_id = c.goods_id ".
            " LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
                "ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' ".
            " WHERE c.user_id = '$user_id' ORDER BY c.rec_id DESC";
    $res = $GLOBALS['db'] -> selectLimit($sql, $num, $start);

    $goods_list = array();
    while ($row = $GLOBALS['db']->fetchRow($res))
    {
        if ($row['promote_price'] > 0)
        {
            $promote_price = bargain_price($row['promote_price'], $row['promote_start_date'], $row['promote_end_date']);
        }
        else
        {
            $promote_price = 0;
        }
        $goods_list[$row['goods_id']]['goods_thumb']        = $row['goods_thumb'];
        $goods_list[$row['goods_id']]['rec_id']        = $row['rec_id'];
        $goods_list[$row['goods_id']]['is_attention']  = $row['is_attention'];
        $goods_list[$row['goods_id']]['goods_id']      = $row['goods_id'];
		if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']=='zh-en')
			{
			$goods_list[$row['goods_id']]['goods_name']    = $row['goods_name_en'];
			}else
			{
			$goods_list[$row['goods_id']]['goods_name']    = $row['goods_name'];
			}
        
        $goods_list[$row['goods_id']]['market_price']  = price_format($row['market_price']);
        $goods_list[$row['goods_id']]['shop_price']    = price_format($row['shop_price']);
        $goods_list[$row['goods_id']]['promote_price'] = ($promote_price > 0) ? price_format($promote_price) : '';
        $goods_list[$row['goods_id']]['url']           = build_uri('goods', array('gid'=>$row['goods_id']), $row['goods_name']);
    }

    return $goods_list;
}

/**
 *  查看此商品是否已进行过缺货登记
 *
 * @access  public
 * @param   int     $user_id        用户ID
 * @param   int     $goods_id       商品ID
 *
 * @return  int
 */
function get_booking_rec($user_id, $goods_id)
{
    $sql = 'SELECT COUNT(*) '.
           'FROM ' .$GLOBALS['ecs']->table('booking_goods').
           "WHERE user_id = '$user_id' AND goods_id = '$goods_id' AND is_dispose = 0";

    return $GLOBALS['db']->getOne($sql);
}

/**
 *  获取指定用户的留言
 *
 * @access  public
 * @param   int     $user_id        用户ID
 * @param   int     $user_name      用户名
 * @param   int     $num            列表最大数量
 * @param   int     $start          列表其实位置
 * @return  array   $msg            留言及回复列表
 * @return  string  $order_id       订单ID
 */
function get_message_list($user_id, $user_name, $num, $start, $order_id = 0)
{
    /* 获取留言数据（主題：parent_id = 0） */
    $msg = array();
    $sql = "SELECT * FROM " . $GLOBALS['ecs']->table('feedback');
    if ($order_id)
    {
        $sql .= " WHERE parent_id = 0 AND order_id = '$order_id' AND user_id = '$user_id' ORDER BY msg_time DESC";
    }
    else
    {
        $sql .= " WHERE parent_id = 0 AND user_id = '$user_id' AND user_name = '" . $_SESSION['user_name'] . "' AND order_id = 0 ORDER BY msg_time DESC";
    }

    $res = $GLOBALS['db']->SelectLimit($sql, $num, $start);

    while ($rows = $GLOBALS['db']->fetchRow($res))
    {
        $msg_id = $rows['msg_id'];

        /* 主題本身 */
        $msg[$msg_id]['msg_id']      = $msg_id;
        $msg[$msg_id]['msg_content'] = nl2br(htmlspecialchars($rows['msg_content']));
        $msg[$msg_id]['msg_time']    = local_date($GLOBALS['_CFG']['time_format'], $rows['msg_time']);
        $msg[$msg_id]['msg_type']    = $order_id ? $rows['user_name'] : $GLOBALS['_LANG']['type'][$rows['msg_type']];
        $msg[$msg_id]['msg_type_code'] = $order_id ? $rows['user_name'] : $rows['msg_type'];
        $msg[$msg_id]['msg_title']   = nl2br(htmlspecialchars($rows['msg_title']));
        $msg[$msg_id]['message_img'] = $rows['message_img'];
        $msg[$msg_id]['order_id']    = $rows['order_id'];

        /* 取得此主題下所有回复（多筆），依時間排序 */
        $replies_sql = "SELECT msg_id, user_id, user_name, user_email, msg_time, msg_content " .
                       "FROM " . $GLOBALS['ecs']->table('feedback') .
                       " WHERE parent_id = '" . $msg_id . "' ORDER BY msg_time ASC";
        $replies_res = $GLOBALS['db']->query($replies_sql);

        $replies = array();
        while ($reply = $GLOBALS['db']->fetchRow($replies_res))
        {
            $reply_item = array();
            $reply_item['msg_id']      = $reply['msg_id'];
            $reply_item['user_id']     = $reply['user_id'];
            $reply_item['user_name']   = $reply['user_name'];
            $reply_item['user_email']  = $reply['user_email'];
            $reply_item['msg_time']    = local_date($GLOBALS['_CFG']['time_format'], $reply['msg_time']);
            $reply_item['msg_content'] = nl2br(htmlspecialchars($reply['msg_content']));
            // 是否為當前會員本人回覆（用於前台區分「客人回覆」與「商家回覆」）
            $reply_item['is_customer'] = ($reply['user_id'] == $user_id) ? 1 : 0;

            $replies[] = $reply_item;
        }

        $msg[$msg_id]['replies'] = $replies;

        /* 為相容舊模板：若有回覆，使用「最後一筆」填入 re_msg_* 欄位 */
        if (!empty($replies))
        {
            $last = end($replies);
            $msg[$msg_id]['re_user_name']   = $last['user_name'];
            $msg[$msg_id]['re_user_email']  = $last['user_email'];
            $msg[$msg_id]['re_msg_time']    = $last['msg_time'];
            $msg[$msg_id]['re_msg_content'] = $last['msg_content'];
        }
    }

    return $msg;
}

/**
 *  添加留言函数
 *
 * @access  public
 * @param   array       $message
 *
 * @return  boolen      $bool
 */
function add_message($message)
{
    $upload_size_limit = $GLOBALS['_CFG']['upload_size_limit'] == '-1' ? ini_get('upload_max_filesize') : $GLOBALS['_CFG']['upload_size_limit'];
    $status = 1 - $GLOBALS['_CFG']['message_check'];

    $last_char = strtolower($upload_size_limit[strlen($upload_size_limit)-1]);

    switch ($last_char)
    {
        case 'm':
            $upload_size_limit *= 1024*1024;
            break;
        case 'k':
            $upload_size_limit *= 1024;
            break;
    }

    if ($message['upload'])
    {
        if($_FILES['message_img']['size'] / 1024 > $upload_size_limit)
        {
            $GLOBALS['err']->add(sprintf($GLOBALS['_LANG']['upload_file_limit'], $upload_size_limit));
            return false;
        }
        $img_name = upload_file($_FILES['message_img'], 'feedbackimg');

        if ($img_name === false)
        {
            return false;
        }
    }
    else
    {
        $img_name = '';
    }

    if (empty($message['msg_title']))
    {
        $GLOBALS['err']->add($GLOBALS['_LANG']['msg_title_empty']);

        return false;
    }

    $message['msg_area']  = isset($message['msg_area']) ? intval($message['msg_area']) : 0;
    $message['parent_id'] = isset($message['parent_id']) ? intval($message['parent_id']) : 0;
    $sql = "INSERT INTO " . $GLOBALS['ecs']->table('feedback') .
            " (msg_id, parent_id, user_id, user_name, user_email, msg_title, msg_type, msg_status,  msg_content, msg_time, message_img, order_id, msg_area)".
            " VALUES (NULL, '$message[parent_id]', '$message[user_id]', '$message[user_name]', '$message[user_email]', ".
            " '$message[msg_title]', '$message[msg_type]', '$status', '$message[msg_content]', '".gmtime()."', '$img_name', '$message[order_id]', '$message[msg_area]')";
    $GLOBALS['db']->query($sql);

    return true;
}

/**
 *  获取用户的tags
 *
 * @access  public
 * @param   int         $user_id        用户ID
 *
 * @return array        $arr            tags列表
 */
function get_user_tags($user_id = 0)
{
    if (empty($user_id))
    {
        $GLOBALS['error_no'] = 1;

        return false;
    }

    $tags = get_tags(0, $user_id);

    if (!empty($tags))
    {
        color_tag($tags);
    }

    return $tags;
}

/**
 *  验证性的删除某个tag
 *
 * @access  public
 * @param   int         $tag_words      tag的ID
 * @param   int         $user_id        用户的ID
 *
 * @return  boolen      bool
 */
function delete_tag($tag_words, $user_id)
{
     $sql = "DELETE FROM ".$GLOBALS['ecs']->table('tag').
            " WHERE tag_words = '$tag_words' AND user_id = '$user_id'";

     return $GLOBALS['db']->query($sql);
}

/**
 *  获取某用户的缺货登记列表
 *
 * @access  public
 * @param   int     $user_id        用户ID
 * @param   int     $num            列表最大数量
 * @param   int     $start          列表其实位置
 *
 * @return  array   $booking
 */
function get_booking_list($user_id, $num, $start)
{
    $booking = array();
    $sql = "SELECT bg.rec_id, bg.goods_id, bg.goods_number, bg.booking_time, bg.dispose_note, g.goods_name ".
           "FROM " .$GLOBALS['ecs']->table('booking_goods')." AS bg , " .$GLOBALS['ecs']->table('goods')." AS g". " WHERE bg.goods_id = g.goods_id AND bg.user_id = '$user_id' ORDER BY bg.booking_time DESC";
    $res = $GLOBALS['db']->SelectLimit($sql, $num, $start);

    while ($row = $GLOBALS['db']->fetchRow($res))
    {
        if (empty($row['dispose_note']))
        {
            $row['dispose_note'] = 'N/A';
        }
        $booking[] = array('rec_id'       => $row['rec_id'],
                           'goods_name'   => $row['goods_name'],
                           'goods_number' => $row['goods_number'],
                           'booking_time' => local_date($GLOBALS['_CFG']['date_format'], $row['booking_time']),
                           'dispose_note' => $row['dispose_note'],
                           'url'          => build_uri('goods', array('gid'=>$row['goods_id']), $row['goods_name']));
    }

    return $booking;
}

/**
 *  获取某用户的缺货登记列表
 *
 * @access  public
 * @param   int     $goods_id    商品ID
 *
 * @return  array   $info
 */
function get_goodsinfo($goods_id)
{
    $info = array();
    $sql  = "SELECT goods_name FROM " .$GLOBALS['ecs']->table('goods'). " WHERE goods_id = '$goods_id'";

    $info['goods_name']   = $GLOBALS['db']->getOne($sql);
    $info['goods_number'] = 1;
    $info['id']           = $goods_id;

    if (!empty($_SESSION['user_id']))
    {
        $row = array();
        $sql = "SELECT ua.consignee, ua.email, ua.tel, ua.mobile ".
               "FROM ".$GLOBALS['ecs']->table('user_address')." AS ua, ".$GLOBALS['ecs']->table('users')." AS u".
               " WHERE u.address_id = ua.address_id AND u.user_id = '$_SESSION[user_id]'";
        $row = $GLOBALS['db']->getRow($sql) ;
        $info['consignee'] = empty($row['consignee']) ? '' : $row['consignee'];
        $info['email']     = empty($row['email'])     ? '' : $row['email'];
        $info['tel']       = empty($row['mobile'])    ? (empty($row['tel']) ? '' : $row['tel']) : $row['mobile'];
    }

    return $info;
}

/**
 *  验证删除某个收藏商品
 *
 * @access  public
 * @param   int         $booking_id     缺货登记的ID
 * @param   int         $user_id        会员的ID
 * @return  boolen      $bool
 */
function delete_booking($booking_id, $user_id)
{
    $sql = 'DELETE FROM ' .$GLOBALS['ecs']->table('booking_goods').
           " WHERE rec_id = '$booking_id' AND user_id = '$user_id'";

    return $GLOBALS['db']->query($sql);
}

/**
 * 添加缺货登记记录到数据表
 * @access  public
 * @param   array $booking
 *
 * @return void
 */
function add_booking($booking)
{
    $sql = "INSERT INTO " .$GLOBALS['ecs']->table('booking_goods').
            " VALUES ('', '$_SESSION[user_id]', '$booking[email]', '$booking[linkman]', ".
                "'$booking[tel]', '$booking[goods_id]', '$booking[desc]', ".
                "'$booking[goods_amount]', '".gmtime()."', 0, '', 0, '')";
    $GLOBALS['db']->query($sql) or die ($GLOBALS['db']->errorMsg());

    return $GLOBALS['db']->insert_id();
}

/**
 * 插入会员账目明细
 *
 * @access  public
 * @param   array     $surplus  会员余额信息
 * @param   string    $amount   余额
 *
 * @return  int
 */
function insert_user_account($surplus, $amount)
{
    $sql = 'INSERT INTO ' .$GLOBALS['ecs']->table('user_account').
           ' (user_id, admin_user, amount, add_time, paid_time, admin_note, user_note, process_type, payment, is_paid,is_dl)'.
            " VALUES ('$surplus[user_id]', '', '$amount', '".gmtime()."', 0, '', '$surplus[user_note]', '$surplus[process_type]', '$surplus[payment]', 0,'$surplus[is_dl]')";
    $GLOBALS['db']->query($sql);

    return $GLOBALS['db']->insert_id();
}

/**
 * 更新会员账目明细
 *
 * @access  public
 * @param   array     $surplus  会员余额信息
 *
 * @return  int
 */
function update_user_account($surplus)
{
    $sql = 'UPDATE ' .$GLOBALS['ecs']->table('user_account'). ' SET '.
           "amount     = '$surplus[amount]', ".
           "user_note  = '$surplus[user_note]', ".
           "payment    = '$surplus[payment]' ".
           "WHERE id   = '$surplus[rec_id]'";
    $GLOBALS['db']->query($sql);

    return $surplus['rec_id'];
}

/**
 * 将支付LOG插入数据表
 *
 * @access  public
 * @param   integer     $id         订单编号
 * @param   float       $amount     订单金额
 * @param   integer     $type       支付类型
 * @param   integer     $is_paid    是否已支付
 *
 * @return  int
 */
function insert_pay_log($id, $amount, $type = PAY_SURPLUS, $is_paid = 0)
{
    $sql = 'INSERT INTO ' .$GLOBALS['ecs']->table('pay_log')." (order_id, order_amount, order_type, is_paid)".
            " VALUES  ('$id', '$amount', '$type', '$is_paid')";
    $GLOBALS['db']->query($sql);

     return $GLOBALS['db']->insert_id();
}

/**
 * 取得上次未支付的pay_lig_id
 *
 * @access  public
 * @param   array     $surplus_id  余额记录的ID
 * @param   array     $pay_type    支付的类型：预付款/订单支付
 *
 * @return  int
 */
function get_paylog_id($surplus_id, $pay_type = PAY_SURPLUS)
{
    $sql = 'SELECT log_id FROM' .$GLOBALS['ecs']->table('pay_log').
           " WHERE order_id = '$surplus_id' AND order_type = '$pay_type' AND is_paid = 0";

    return $GLOBALS['db']->getOne($sql);
}

/**
 * 根据ID获取当前余额操作信息
 *
 * @access  public
 * @param   int     $surplus_id  会员余额的ID
 *
 * @return  int
 */
function get_surplus_info($surplus_id)
{
    $sql = 'SELECT * FROM ' .$GLOBALS['ecs']->table('user_account').
           " WHERE id = '$surplus_id'";

    return $GLOBALS['db']->getRow($sql);
}

/**
 * 取得已安装的支付方式(其中不包括线下支付的)
 * @param   bool    $include_balance    是否包含余额支付（冲值时不应包括）
 * @return  array   已安装的配送方式列表
 */
function get_online_payment_list($include_balance = true,$lang_s = 'zh-tw')
{
    $sql = 'SELECT pay_id, pay_code, pay_name,pay_name_en, pay_fee, pay_desc,pay_desc_en ' .
            'FROM ' . $GLOBALS['ecs']->table('payment') .
            " WHERE enabled = 1 AND is_cod <> 1  AND is_online = '1' and pay_code <> 'toshop' and  pay_code <> 'cod' ";
    if (!$include_balance)
    {
        $sql .= " AND pay_code <> 'balance' ";
    }

    $modules = $GLOBALS['db']->getAll($sql);
	foreach($modules as  $key=>$value)
	{
		if($lang_s != 'zh-tw'&&isset($value['pay_name_en']))
		{
			$modules[$key]['pay_name'] = $value['pay_name_en'];
		}
		if($lang_s != 'zh-tw'&&isset($value['pay_desc_en']))
		{
			$modules[$key]['pay_desc'] = $value['pay_desc_en'];
		}
	}

    include_once(ROOT_PATH.'includes/lib_compositor.php');

    return $modules;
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
function get_account_log($user_id, $num, $start)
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
                $rows['type'] = $GLOBALS['_LANG']['surplus_type_0'];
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
                $rows['handle'] = '<a href="user.php?act=pay&id='.$rows['id'].'&pid='.$pid.'">'.$GLOBALS['_LANG']['pay'].'</a>';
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

/**
 *  删除未确认的会员帐目信息
 *
 * @access  public
 * @param   int         $rec_id     会员余额记录的ID
 * @param   int         $user_id    会员的ID
 * @return  boolen
 */
function del_user_account($rec_id, $user_id)
{
    $sql = 'DELETE FROM ' .$GLOBALS['ecs']->table('user_account').
           " WHERE is_paid = 0 AND id = '$rec_id' AND user_id = '$user_id'";

    return $GLOBALS['db']->query($sql);
}

/**
 * 查询会员余额的数量
 * @access  public
 * @param   int     $user_id        会员ID
 * @return  int
 */
function get_user_surplus($user_id)
{
    $sql = "SELECT SUM(user_money) FROM " .$GLOBALS['ecs']->table('account_log').
           " WHERE user_id = '$user_id'";

    return $GLOBALS['db']->getOne($sql);
}
/**
 * 查询会员獎金余额的数量
 * @access  public
 * @param   int     $user_id        会员ID
 * @return  int
 */
function get_user_surplus_dlfc($user_id)
{
	$sql = "SELECT dlfcmoney FROM " .$GLOBALS['ecs']->table('users').
	" WHERE user_id = '$user_id'";

	return $GLOBALS['db']->getOne($sql);
}
/**
 * 查询会员总余额
 * @access  public
 * @param   int     $user_id        会员ID
 * @return  int
 */
function get_user_money($user_id)
{
    $sql = "select user_money,dl_money,dlfcmoney from ".$GLOBALS['ecs']->table('users')." where user_id=".$user_id;
    $user_money = $GLOBALS['db']->getRow($sql);
    $user_money['money'] = $user_money['user_money']+$user_money['dl_money'];

    $user_money['user_money_format'] = price_format($user_money['user_money'], false);
    $user_money['dl_money_format'] = 'HKD $ '.round($user_money['dl_money']);
    $user_money['dlfcmoney_format'] = 'HKD $ '.round($user_money['dlfcmoney']);
    $user_money['money_format'] = price_format($user_money['money'], false);

    return $user_money;
}

/**
 * 获取用户中心默认页面所需的数据
 *
 * @access  public
 * @param   int         $user_id            用户ID
 *
 * @return  array       $info               默认页面所需资料数组
 */
function get_user_default($user_id,$lang_s = 'zh-tw')
{
    $user_bonus = get_user_bonus();

    $sql = "SELECT pay_points, user_money, credit_line, last_login,Empower_img, is_validated, areaid, user_rank,dl_money,dlfcmoney FROM " .$GLOBALS['ecs']->table('users'). " WHERE user_id = '$user_id'";
    $row = $GLOBALS['db']->getRow($sql);
    
    $info = array();
    $info['username']  = stripslashes($_SESSION['user_name']);
	
    $info['shop_name'] = $GLOBALS['_CFG']['shop_name'];
    $info['integral']  = $row['pay_points'] ;
    /* 增加是否开启会员邮件验证开关 */
    $info['is_validate'] = ($GLOBALS['_CFG']['member_email_validate'] && !$row['is_validated'])?0:1;
    $info['credit_line'] = $row['credit_line'];
    $info['Empower_img'] = $row['Empower_img'];
   
	$info['rank_name'] = empty($row['user_rank']) ? (isset($lang_s) && $lang_s != 'zh-tw' ? 'General members' : '一般會員') : $GLOBALS['db']->getOne("SELECT rank_name FROM " . $GLOBALS['ecs']->table('user_rank') . " WHERE rank_id = " . intval($row['user_rank']));
	
	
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
    
    // 帳戶餘額：統一為 HKD + 兩位小數（不影響數值用的 surplus_default）
    $info['surplus'] = 'HKD ' . sprintf('%.2f', $row['user_money']);

    // 加盟金：統一為 HKD + 兩位小數，原本負值走匯率換算維持不變
    if ($row['dl_money'] >= 0)
    {
        $info['dl_surplus'] = 'HKD ' . sprintf('%.2f', $row['dl_money']); // 充值余额
    }
    else
    {
        $info['dl_surplus'] = price_format(price_huo($row['dl_money'], $_SESSION['area_rate_id']), false); // 充值余额
    }
    
    // 獎金：統一為 HKD + 兩位小數
    $info['dlfcmoney'] = 'HKD ' . sprintf('%.2f', $row['dlfcmoney']);
    $info['bonus']     = sprintf($GLOBALS['_LANG']['user_bonus_info'], $user_bonus['bonus_count'], price_format($user_bonus['bonus_value'], false));

    $info['surplus_default'] = $row['user_money'];
    $info['dl_surplus_default'] = $row['dl_money'];//充值余额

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

/**
 * 添加商品标签
 *
 * @access  public
 * @param   integer     $id
 * @param   string      $tag
 * @return  void
 */
function add_tag($id, $tag)
{
    if (empty($tag))
    {
        return;
    }

    $arr = explode(',', $tag);

    foreach ($arr AS $val)
    {
        /* 检查是否重复 */
        $sql = "SELECT COUNT(*) FROM ". $GLOBALS['ecs']->table("tag").
                " WHERE user_id = '".$_SESSION['user_id']."' AND goods_id = '$id' AND tag_words = '$val'";

        if ($GLOBALS['db']->getOne($sql) == 0)
        {
            $sql = "INSERT INTO ".$GLOBALS['ecs']->table("tag")." (user_id, goods_id, tag_words) ".
                    "VALUES ('".$_SESSION['user_id']."', '$id', '$val')";
            $GLOBALS['db']->query($sql);
        }
    }
}

/**
 * 标签着色
 *
 * @access   public
 * @param    array
 * @author   Xuan Yan
 *
 * @return   none
 */
function color_tag(&$tags)
{
    $tagmark = array(
        array('color'=>'#666666','size'=>'0.8em','ifbold'=>1),
        array('color'=>'#333333','size'=>'0.9em','ifbold'=>0),
        array('color'=>'#006699','size'=>'1.0em','ifbold'=>1),
        array('color'=>'#CC9900','size'=>'1.1em','ifbold'=>0),
        array('color'=>'#666633','size'=>'1.2em','ifbold'=>1),
        array('color'=>'#993300','size'=>'1.3em','ifbold'=>0),
        array('color'=>'#669933','size'=>'1.4em','ifbold'=>1),
        array('color'=>'#3366FF','size'=>'1.5em','ifbold'=>0),
        array('color'=>'#197B30','size'=>'1.6em','ifbold'=>1),
    );

    $maxlevel = count($tagmark);
    $tcount = $scount = array();

    foreach($tags AS $val)
    {
        $tcount[] = $val['tag_count']; // 获得tag个数数组
    }
    $tcount = array_unique($tcount); // 去除相同个数的tag

    sort($tcount); // 从小到大排序

    $tempcount = count($tcount); // 真正的tag级数
    $per = $maxlevel >= $tempcount ? 1 : $maxlevel / ($tempcount - 1);

    foreach ($tcount AS $key => $val)
    {
        $lvl = floor($per * $key);
        $scount[$val] = $lvl; // 计算不同个数的tag相对应的着色数组key
    }

    $rewrite = intval($GLOBALS['_CFG']['rewrite']) > 0;

    /* 遍历所有标签，根据引用次数设定字体大小 */
    foreach ($tags AS $key => $val)
    {
        $lvl = $scount[$val['tag_count']]; // 着色数组key

        $tags[$key]['color'] = $tagmark[$lvl]['color'];
        $tags[$key]['size']  = $tagmark[$lvl]['size'];
        $tags[$key]['bold']  = $tagmark[$lvl]['ifbold'];
        if ($rewrite)
        {
            if (strtolower(EC_CHARSET) !== 'utf-8')
            {
                $tags[$key]['url'] = 'tag-' . urlencode(urlencode($val['tag_words'])) . '.html';
            }
            else
            {
                $tags[$key]['url'] = 'tag-' . urlencode($val['tag_words']) . '.html';
            }
        }
        else
        {
            $tags[$key]['url'] = 'search.php?keywords=' . urlencode($val['tag_words']);
        }
    }
    shuffle($tags);
}

/**
 * 取得用户等级信息
 * @access   public
 * @author   Xuan Yan
 *
 * @return array
 */
function get_rank_info($lang_s = 'zh-tw')
{
    global $db,$ecs;

    if (!empty($_SESSION['user_rank']))
    {
        $sql = "SELECT rank_name, special_rank FROM " . $ecs->table('user_rank') . " WHERE rank_id = '" . intval($_SESSION['user_rank']) . "'";
        $row = $db->getRow($sql);
        if (empty($row))
        {
            return array();
        }
        $rank_name = $row['rank_name'];
        if($_SESSION["user_rank"] == 1)
        {
        	$rank_vip = $db->getOne("SELECT rank_vip FROM " . $ecs->table('users') . " WHERE user_id = '$_SESSION[user_id]'");
        	if($rank_vip == 1)
        	{
        		$rank_name = $rank_name.'推介的朋友';
        	}
        }
        if ($row['special_rank'])
        {
            return array('rank_name'=>$rank_name);
        }
        else
        {
            $user_rank = $db->getOne("SELECT rank_points FROM " . $ecs->table('users') . " WHERE user_id = '$_SESSION[user_id]'");
            $sql = "SELECT rank_name,min_points FROM " . $ecs->table('user_rank') . " WHERE min_points > '$user_rank' ORDER BY min_points ASC LIMIT 1";
            $rt  = $db->getRow($sql);
			$next_rank_name = '';
			if(isset($rt['rank_name']))
            $next_rank_name = $rt['rank_name'];
			$next_rank = '';
			if(isset($rt['min_points']))
            $next_rank = $rt['min_points'] - $user_rank;
            if($user_rank == 1)
            {
            	$rank_vip = $db->getOne("SELECT rank_vip FROM " . $ecs->table('users') . " WHERE user_id = '$_SESSION[user_id]'");
            	if($rank_vip == 1)
            	{
            		$rank_name = $rank_name.'推介的朋友';
            	}
            }
            return array('rank_name'=>$rank_name,'next_rank_name'=>$next_rank_name,'next_rank'=>$next_rank);
        }
    }
    else
    {
        return array();
    }
}

/**
 *  获取用户参与活动信息
 *
 * @access  public
 * @param   int     $user_id        用户id
 *
 * @return  array
 */
function get_user_prompt ($user_id)
{
    $prompt = array();
    $now = gmtime();
    /* 夺宝奇兵 */
    $sql = "SELECT act_id, goods_name, end_time " .
            "FROM " . $GLOBALS['ecs']->table('goods_activity') .
            " WHERE act_type = '" . GAT_SNATCH . "'" .
            " AND (is_finished = 1 OR (is_finished = 0 AND end_time <= '$now'))";
    $res = $GLOBALS['db']->query($sql);
    while ($row = $GLOBALS['db']->fetchRow($res))
    {
        $act_id = $row['act_id'];
        $result = get_snatch_result($act_id);
        if (isset($result['order_count']) && $result['order_count'] == 0 && $result['user_id'] == $user_id)
        {
            $prompt[] = array(
                   'text'=>sprintf($GLOBALS['_LANG']['your_snatch'],$row['goods_name'], $row['act_id']),
                   'add_time'=> $row['end_time']
            );
        }
        if (isset($auction['last_bid']) && $auction['last_bid']['bid_user'] == $user_id && $auction['order_count'] == 0)
        {
            $prompt[] = array(
                'text' => sprintf($GLOBALS['_LANG']['your_auction'], $row['goods_name'], $row['act_id']),
                'add_time' => $row['end_time']
            );
        }
    }


    /* 竞拍 */

    $sql = "SELECT act_id, goods_name, end_time " .
            "FROM " . $GLOBALS['ecs']->table('goods_activity') .
            " WHERE act_type = '" . GAT_AUCTION . "'" .
            " AND (is_finished = 1 OR (is_finished = 0 AND end_time <= '$now'))";
    $res = $GLOBALS['db']->query($sql);
    while ($row = $GLOBALS['db']->fetchRow($res))
    {
        $act_id = $row['act_id'];
        $auction = auction_info($act_id);
        if (isset($auction['last_bid']) && $auction['last_bid']['bid_user'] == $user_id && $auction['order_count'] == 0)
        {
            $prompt[] = array(
                'text' => sprintf($GLOBALS['_LANG']['your_auction'], $row['goods_name'], $row['act_id']),
                'add_time' => $row['end_time']
            );
        }
    }

    /* 排序 */
   // $cmp = create_function('$a, $b', 'if($a["add_time"] == $b["add_time"]){return 0;};return $a["add_time"] < $b["add_time"] ? 1 : -1;');
	//echo $cmp;die;
    //usort($prompt, $cmp);

    /* 格式化时间 */
    foreach ($prompt as $key => $val)
    {
        $prompt[$key]['formated_time'] = local_date($GLOBALS['_CFG']['time_format'], $val['add_time']);
    }

    return $prompt;
}

/**
 *  获取用户评论
 *
 * @access  public
 * @param   int     $user_id        用户id
 * @param   int     $page_size      列表最大数量
 * @param   int     $start          列表起始页
 * @return  array
 */
function get_comment_list($user_id, $page_size, $start)
{
    $sql = "SELECT c.*, g.goods_name AS cmt_name, r.content AS reply_content, r.add_time AS reply_time ".
           " FROM " . $GLOBALS['ecs']->table('comment') . " AS c ".
           " LEFT JOIN " . $GLOBALS['ecs']->table('comment') . " AS r ".
           " ON r.parent_id = c.comment_id AND r.parent_id > 0 ".
           " LEFT JOIN " . $GLOBALS['ecs']->table('goods') . " AS g ".
           " ON c.comment_type=0 AND c.id_value = g.goods_id ".
           " WHERE c.user_id='$user_id'";
    $res = $GLOBALS['db']->SelectLimit($sql, $page_size, $start);

    $comments = array();
    $to_article = array();
    while ($row = $GLOBALS['db']->fetchRow($res))
    {
        $row['formated_add_time'] = local_date($GLOBALS['_CFG']['time_format'], $row['add_time']);
        if ($row['reply_time'])
        {
            $row['formated_reply_time'] = local_date($GLOBALS['_CFG']['time_format'], $row['reply_time']);
        }
        if ($row['comment_type'] == 1)
        {
            $to_article[] = $row["id_value"];
        }
        $comments[] = $row;
    }

    if ($to_article)
    {
        $sql = "SELECT article_id , title FROM " . $GLOBALS['ecs']->table('article') . " WHERE " . db_create_in($to_article, 'article_id');
        $arr = $GLOBALS['db']->getAll($sql);
        $to_cmt_name = array();
        foreach ($arr as $row)
        {
            $to_cmt_name[$row['article_id']] = $row['title'];
        }

        foreach ($comments as $key=>$row)
        {
            if ($row['comment_type'] == 1)
            {
                $comments[$key]['cmt_name'] = isset($to_cmt_name[$row['id_value']]) ? $to_cmt_name[$row['id_value']] : '';
            }
        }
    }

    return $comments;
}

/**
 * 待評價快取表名（若無此表則待評價讀取會回傳 0／空，需先執行 install_to_comment_cache.php）
 */
function _to_comment_cache_table()
{
    return $GLOBALS['ecs']->table('to_comment_cache');
}

/** 確認收貨後可評價天數，超過則由排程自動 5 星並自待評價清單移除 */
if (!defined('TO_COMMENT_DAYS')) {
    define('TO_COMMENT_DAYS', 10);
}

/**
 * 待評價數量：由快取表讀取，僅統計「確認收貨後 10 天內」的筆數。
 */
function get_to_comment_count($user_id)
{
    $db = $GLOBALS['db'];
    $tbl = _to_comment_cache_table();
    $uid = intval($user_id);
    $deadline = gmtime() - (TO_COMMENT_DAYS * 86400);
    $n = @$db->getOne("SELECT COUNT(*) FROM {$tbl} WHERE user_id = '{$uid}' AND ((confirm_time > 0 AND confirm_time > '{$deadline}') OR (confirm_time = 0 AND add_time > '{$deadline}'))");
    return $n !== null && $n !== false ? intval($n) : 0;
}

/**
 * 待評價數量（主請求用）：與快取表一致，直接呼叫 get_to_comment_count
 */
function get_to_comment_count_recent($user_id, $recent_orders = 20)
{
    return get_to_comment_count($user_id);
}

/**
 * 待評價列表：由快取表取 rec_id 再依 rec_id 取明細，無 NOT EXISTS/GROUP BY，記憶體輕量。需先執行 install_to_comment_cache.php。
 */
function get_to_comment_list($user_id, $page_size, $start)
{
    $ecs = $GLOBALS['ecs'];
    $db = $GLOBALS['db'];
    $tbl_cache = _to_comment_cache_table();
    $tbl_og = $ecs->table('order_goods');
    $tbl_oi = $ecs->table('order_info');
    $tbl_g = $ecs->table('goods');
    $uid = intval($user_id);
    $page_size = max(1, min(50, intval($page_size)));
    $start = max(0, intval($start));
    $rec_ids = array();
    $deadline = gmtime() - (TO_COMMENT_DAYS * 86400);
    $res = @$db->query("SELECT rec_id FROM {$tbl_cache} WHERE user_id = '{$uid}' AND ((confirm_time > 0 AND confirm_time > '{$deadline}') OR (confirm_time = 0 AND add_time > '{$deadline}')) ORDER BY add_time DESC LIMIT " . $start . ", " . $page_size);
    if ($res) {
        while ($r = $db->fetchRow($res)) {
            $rec_ids[] = intval($r['rec_id']);
        }
        $res->free();
    }
    if (empty($rec_ids)) {
        return array();
    }
    $ids_list = implode(',', $rec_ids);
    $sql = "SELECT og.rec_id, og.order_id, og.goods_id, og.goods_name, og.goods_attr, o.order_sn, o.add_time, o.shipping_time, o.confirm_time, g.goods_thumb " .
           "FROM {$tbl_og} og INNER JOIN {$tbl_oi} o ON o.order_id = og.order_id AND o.user_id = '{$uid}' " .
           "LEFT JOIN {$tbl_g} g ON g.goods_id = og.goods_id WHERE og.rec_id IN ({$ids_list}) ORDER BY o.add_time DESC";
    $res = $db->query($sql);
    $list = array();
    if ($res) {
        $time_fmt = isset($GLOBALS['_CFG']['time_format']) ? $GLOBALS['_CFG']['time_format'] : 'Y-m-d H:i';
        $date_fmt = isset($GLOBALS['_CFG']['date_format']) ? $GLOBALS['_CFG']['date_format'] : 'Y-m-d';
        $base_url = $ecs->url();
        $days_sec = TO_COMMENT_DAYS * 86400;
        while (($row = $db->fetchRow($res)) !== false) {
            $row['order_time'] = local_date($time_fmt, $row['add_time']);
            $receive_ts = !empty($row['shipping_time']) ? $row['shipping_time'] : $row['add_time'];
            $row['receive_date'] = local_date($date_fmt, $receive_ts);
            $confirm_ts = !empty($row['confirm_time']) ? intval($row['confirm_time']) : intval($row['add_time']);
            $row['to_comment_expiry_date'] = local_date('Y-m-d', $confirm_ts + $days_sec);
            $row['goods_thumb'] = empty($row['goods_thumb']) ? '' : (strpos($row['goods_thumb'], 'http') === 0 ? $row['goods_thumb'] : $base_url . $row['goods_thumb']);
            $list[] = $row;
        }
        $res->free();
    }
    return $list;
}

/**
 * 使用者對某商品提交評價後，自快取表刪除該筆（供 comment.php 呼叫）
 */
function to_comment_cache_remove($user_id, $goods_id)
{
    $db = $GLOBALS['db'];
    $ecs = $GLOBALS['ecs'];
    $tbl_cache = _to_comment_cache_table();
    $tbl_og = $ecs->table('order_goods');
    $tbl_oi = $ecs->table('order_info');
    $uid = intval($user_id);
    $gid = intval($goods_id);
    $recs = $db->getCol("SELECT og.rec_id FROM {$tbl_og} og INNER JOIN {$tbl_oi} o ON o.order_id = og.order_id WHERE o.user_id = '{$uid}' AND og.goods_id = '{$gid}'");
    if (!empty($recs)) {
        $ids = implode(',', array_map('intval', $recs));
        $db->query("DELETE FROM {$tbl_cache} WHERE user_id = '{$uid}' AND rec_id IN ({$ids})");
    }
}

/**
 * 用戶確認收貨後，將該訂單未評價的商品寫入待評價快取（供 affirm_received 呼叫）
 */
function to_comment_cache_add_order($order_id)
{
    $db = $GLOBALS['db'];
    $ecs = $GLOBALS['ecs'];
    $tbl_cache = _to_comment_cache_table();
    $tbl_og = $ecs->table('order_goods');
    $tbl_oi = $ecs->table('order_info');
    $tbl_c = $ecs->table('comment');
    $oid = intval($order_id);
    $order = $db->getRow("SELECT user_id, add_time FROM {$tbl_oi} WHERE order_id = '{$oid}'");
    if (empty($order)) {
        return;
    }
    $uid = intval($order['user_id']);
    $add_time = intval($order['add_time']);
    $confirm_time = gmtime();
    $rows = $db->getAll("SELECT og.rec_id, og.goods_id FROM {$tbl_og} og WHERE og.order_id = '{$oid}'");
    foreach ($rows as $row) {
        $rec_id = intval($row['rec_id']);
        $gid = intval($row['goods_id']);
        $exists = $db->getOne("SELECT 1 FROM {$tbl_c} WHERE comment_type = 0 AND id_value = '{$gid}' AND user_id = '{$uid}' LIMIT 1");
        if ($exists) {
            continue;
        }
        $db->query("INSERT IGNORE INTO {$tbl_cache} (user_id, order_id, rec_id, add_time, confirm_time) VALUES ('{$uid}', '{$oid}', '{$rec_id}', '{$add_time}', '{$confirm_time}')");
    }
}

/**
 * 逾 10 天未評價：寫入系統 5 星評價並自快取刪除（供排程 cron 呼叫）
 * @return array ['comment_count' => 新增評論數, 'cache_removed' => 自快取刪除筆數]
 */
function to_comment_auto_finish_overdue()
{
    $db = $GLOBALS['db'];
    $ecs = $GLOBALS['ecs'];
    $tbl_cache = _to_comment_cache_table();
    $tbl_og = $ecs->table('order_goods');
    $tbl_c = $ecs->table('comment');
    $tbl_oi = $ecs->table('order_info');
    $deadline = gmtime() - (TO_COMMENT_DAYS * 86400);
    $overdue = $db->getAll("SELECT c.user_id, c.rec_id, c.order_id FROM {$tbl_cache} c WHERE c.confirm_time > 0 AND c.confirm_time <= '{$deadline}'");
    if (empty($overdue)) {
        return array('comment_count' => 0, 'cache_removed' => 0);
    }
    $comment_count = 0;
    $cache_removed = 0;
    $user_emails = array();
    $user_names = array();
    foreach ($overdue as $row) {
        $uid = intval($row['user_id']);
        $rec_id = intval($row['rec_id']);
        $goods_id = $db->getOne("SELECT goods_id FROM {$tbl_og} WHERE rec_id = '{$rec_id}' AND order_id = '{$row['order_id']}'");
        if (!$goods_id) {
            continue;
        }
        $goods_id = intval($goods_id);
        $has = $db->getOne("SELECT 1 FROM {$tbl_c} WHERE comment_type = 0 AND id_value = '{$goods_id}' AND user_id = '{$uid}' LIMIT 1");
        if ($has) {
            $db->query("DELETE FROM {$tbl_cache} WHERE user_id = '{$uid}' AND rec_id = '{$rec_id}' AND order_id = '{$row['order_id']}'");
            $cache_removed++;
            continue;
        }
        $email = isset($user_emails[$uid]) ? $user_emails[$uid] : $db->getOne("SELECT email FROM " . $ecs->table('users') . " WHERE user_id = '{$uid}'");
        $user_name = isset($user_names[$uid]) ? $user_names[$uid] : $db->getOne("SELECT user_name FROM " . $ecs->table('users') . " WHERE user_id = '{$uid}'");
        if ($email === null) {
            $email = '';
        }
        if ($user_name === null) {
            $user_name = '';
        }
        $user_emails[$uid] = $email;
        $user_names[$uid] = $user_name;
        $content = isset($GLOBALS['_LANG']['to_comment_auto_content']) ? $GLOBALS['_LANG']['to_comment_auto_content'] : '系統自動評價';
        $content = addslashes($content);
        $status = 1 - intval($GLOBALS['_CFG']['comment_check']);
        $now = gmtime();
        $ip = real_ip();
        $sql = "INSERT INTO {$tbl_c} (comment_type, id_value, email, user_name, content, comment_rank, add_time, ip_address, status, parent_id, user_id) VALUES (0, '{$goods_id}', '" . addslashes($email) . "', '" . addslashes($user_name) . "', '{$content}', 5, {$now}, '{$ip}', '{$status}', 0, '{$uid}')";
        if ($db->query($sql)) {
            $comment_count++;
        }
        $db->query("DELETE FROM {$tbl_cache} WHERE user_id = '{$uid}' AND rec_id = '{$rec_id}' AND order_id = '{$row['order_id']}'");
        $cache_removed++;
    }
    return array('comment_count' => $comment_count, 'cache_removed' => $cache_removed);
}
?>