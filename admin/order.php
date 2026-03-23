<?php

/**
 * ECSHOP 订单管理
 * ============================================================================
 * 版权所有 2005-2010 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: yehuaixiao $
 * $Id: order.php 17219 2011-01-27 10:49:19Z yehuaixiao $
 */

define('IN_ECS', true);

require(dirname(__FILE__) . '/includes/init.php');
require_once(ROOT_PATH . 'includes/lib_order.php');
require_once(ROOT_PATH . 'includes/lib_goods.php');
require_once(ROOT_PATH . 'includes/lib_main.php');

/*------------------------------------------------------ */
//-- 订单查询
/*------------------------------------------------------ */


$list1 = array();
$sql1  = 'SELECT user_id, user_name, email, add_time, last_login, areaid '.'FROM ' .$GLOBALS['ecs']->table('admin_user'). " WHERE user_id = '" . $_SESSION ['admin_id'] . "'" ;
$list1 = $GLOBALS['db']->getAll($sql1);

foreach ($list1 AS $key=>$val)
{
	$sql2 = 'SELECT areaname FROM '.$GLOBALS['ecs']->table('area').' where areaid ='.$val['areaid'];
	$ec_salt =$GLOBALS['db']->getOne($sql2);
	$list1['areaname']     = $ec_salt;
	$list1['areaid']     = $val['areaid'];
}

$smarty->assign('user1', $list1);


if ($_REQUEST['act'] == 'order_query')
{
    /* 检查权限 */
    admin_priv('order_view');

    /* 载入配送方式 */
    $smarty->assign('shipping_list', shipping_list());

    /* 载入支付方式 */
    $smarty->assign('pay_list', payment_list());

    /* 载入国家 */
    $smarty->assign('country_list', get_regions());

    /* 载入订单状态、付款状态、发货状态 */
    $smarty->assign('os_list', get_status_list('order'));
    $smarty->assign('ps_list', get_status_list('payment'));
    $smarty->assign('ss_list', get_status_list('shipping'));

    /* 模板赋值 */
    $smarty->assign('ur_here', $_LANG['03_order_query']);
    $smarty->assign('action_link', array('href' => 'order.php?act=list', 'text' => $_LANG['02_order_list']));

    /* 显示模板 */
    assign_query_info();
    $smarty->display('order_query.htm');
}

/*------------------------------------------------------ */
//-- 订单列表
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'list' || 'refund_list' == $_REQUEST['act'])
{
	
	$nav1 = $db->GetOne ( 'SELECT areaid FROM ' . $ecs->table ( 'admin_user' ) . " WHERE user_id = '" . $_SESSION ['admin_id'] . "'" );
	if ($nav1>0) {
	
	}else 
	{
    /* 检查权限 */
    admin_priv('order_view');
    $smarty->assign('action_link', array('href' => 'order.php?act=order_query', 'text' => $_LANG['03_order_query']));
	}
    /* 模板赋值 */
    $smarty->assign('ur_here', 'list' == $_REQUEST['act'] ? $_LANG['02_order_list'] : "退款申请列表");

    //mod by coolvee.com 酷唯软件出品
    $refund_ex = 'refund_list' == $_REQUEST['act'] ? " refund_status>'0'" : "";
    $type = 0;
    $pan_c = 0;
    if(!empty($_REQUEST['shippid']))
    {
    	
    	if($_REQUEST['shippid']==1)
    	{
    		$refund_ex = " and o.shipping_id <>2 ";
    	}else if ($_REQUEST['shippid']==2)
    	{
    		$refund_ex = " and o.shipping_id =2 ";
    	}else if($_REQUEST['shippid']==4)
        {
            $refund_ex = " and o.order_status = 3 ";
            $pan_c = 1;
        }
        else if($_REQUEST['shippid']==5)
        {
            $refund_ex = " and o.shipping_status=2 and o.shipping_id=2 ";
            $pan_c = 1;
        }else if($_REQUEST['shippid']==6)
        {
            $refund_ex = " and o.pay_id=9 and o.pay_status=0 and o.shipping_status=0   and o.order_status<2 ";
            $pan_c = 1;
        }else if($_REQUEST['shippid']==7)
        {
            $refund_ex = " and o.pay_id=9 and o.pay_status=0 and o.shipping_status=1   and o.order_status<2  ";
            $pan_c = 1;
        }else if($_REQUEST['shippid']==99)//n11111111111111111
        {
            $refund_ex = " and o.shipping_id =2    and o.order_status=0   ";
            $pan_c = 1;
        }else if($_REQUEST['shippid']==18)//已確認，未付款
        {
        	$refund_ex = " and o.order_status=1 and o.shipping_status<>0  and o.pay_status=0  ";
        	$pan_c = 1;
        }else if($_REQUEST['shippid']==19)//已確認，未付款
        {
        	$refund_ex = " and o.order_status=1 and o.shipping_status=0  and o.pay_status=0  ";
        	$pan_c = 1;
        }
        else
    	{
    		$refund_ex = " and o.shipping_id =2  and o.pay_status=0  and o.order_status=1  ";
    		$pan_c =1;
    	}
    	$type = 1;
    }

    $alist = array();
    $sqla = 'SELECT areaid,areaname FROM '.$GLOBALS['ecs']->table('area');
    $alist = $GLOBALS['db']->getAll($sqla);
    $sqlr = 'SELECT * FROM '.$GLOBALS['ecs']->table('area_exchange_rate');
    $rlist = $GLOBALS['db']->getAll($sqlr);
    $smarty->assign('alists', $alist);
    $smarty->assign('rlists', $rlist);
	
    $smarty->assign('status_list', $_LANG['cs']);   // 订单状态

    $smarty->assign('os_unconfirmed',   OS_UNCONFIRMED);
    $smarty->assign('cs_await_pay',     CS_AWAIT_PAY);
    $smarty->assign('cs_await_ship',    CS_AWAIT_SHIP);
    $smarty->assign('full_page',        1);

    $order_list = order_list($refund_ex,$type,$pan_c);
    
    
    
    if(isset($_REQUEST['shippid'])&&$_REQUEST['shippid']==99)//過濾掉沒有留言的訂單
    {
    	foreach ($order_list['orders'] as $key=>$value)
    	{
    		$sql = "select count(*) from ".$GLOBALS['ecs']->table('order_action')." where order_id=".$value['order_id'];
    		$yes_action = $GLOBALS['db']->getAll($sql);
    		if($yes_action)
    		{
    			
    		}else 
    		{
    			unset($order_list['orders'][$key]);
    		}
    	}
    }
   
    $smarty->assign('order_list',   $order_list['orders']);
    $smarty->assign('filter',       $order_list['filter']);
    $smarty->assign('record_count', $order_list['record_count']);
    $smarty->assign('page_count',   $order_list['page_count']);
    $smarty->assign('sort_order_time', '<img src="images/sort_desc.gif">');
    //var_dump($order_list['orders'][0]['refund_goods_list']);

    if('refund_list' == $_REQUEST['act']){
        $tpl_file = 'refund_list.htm';
        'refund_list' == $_REQUEST['act'] && $tpl_file='refund_list.htm';
        /* 显示模板 */
        assign_query_info();
        $smarty->assign('02_order_list', $tpl_file);
        $smarty->display($tpl_file);
    }
    else{
        assign_query_info();
        $smarty->display('order_list.htm');
    }
}



//mod by coolvee.com 酷唯软件出品
elseif('confirm_refund' == $_REQUEST['act'])
{
    /* 狀態 refund_status
     * 1 退款 2 換貨 3 拒絕
     * */
	$rec_id = intval($_REQUEST['rec_id']);
	$rec_id<=0 && die("invalid");
	$agree = intval($_REQUEST['agree']);
    $refund_desc = $_REQUEST['refund_desc'];
	$refund_status = 0;
    switch($agree){
        case 20:
            $refund_status = 20;
            break;
        case 3:
        	$refund_status = 3;
        	break;
    }

	refund_confirm_order_goods($rec_id, $refund_status);
	$links[] = array('text' => '退款申请列表', 'href' => 'order.php?act=refund_list');
    sys_msg("成功处理申请", 1, $links);
}


elseif($_REQUEST['act'] == 'get_new_order'){
    require_once(ROOT_PATH . 'includes/lib_main.php');
    require_once(ROOT_PATH . 'includes/lib_clips.php');
    $order_id = intval($_GET['order_id']);
    if(empty($order_id)){
        $links[] = array('text' => '返回', 'href' => 'order.php?act=refund_list');
        sys_msg("沒有該訂單", 1, $links);
    }
	

    $sql="select * from ".$GLOBALS['ecs']->table('order_goods')." where refund_status = 20 and  order_id = ".$order_id." order by activity_id ";
    
    $res = $GLOBALS['db']->getAll($sql);

	$sql="select * from ".$GLOBALS['ecs']->table('order_info')." where order_id = ".$order_id;
	
	$info = $GLOBALS['db']->getRow($sql);

	$consignee = get_consignee($info['user_id']);

	$goods_list=array();
	foreach($res as $k=>$value){
		$att_id = str_replace(',','|',$value['refund_cat']);
        $god_id = intval($value['refund_goods']);
		$goods_list[$k]['goods_id'] = $god_id;
		$goods_list[$k]['goods_thumb'] = $GLOBALS['db']->getOne("select goods_thumb from".$GLOBALS['ecs']->table('goods')." where goods_id = ".$god_id);
        $goods_list[$k]['goods_sn'] = $GLOBALS['db']->getOne("select goods_sn from".$GLOBALS['ecs']->table('goods')." where goods_id = ".$god_id);
        $goods_list[$k]['goods_name'] =$GLOBALS['db']->getOne("select goods_name from".$GLOBALS['ecs']->table('goods')." where goods_id = ".$god_id);
		$goods_list[$k]['goods_number'] = $value['refund_num'];
		$goods_list[$k]['cat'] = $value['refund_cat'];
        $goods_list[$k]['goods_attr_id'] = $value['refund_cat'];
        $goods_list[$k]['goods_attr'] = get_product_value($att_id);
		$goods_list[$k]['tui_amount'] = $value['goods_price'] * $value['tui_num'];
		$goods_list[$k]['goods_price'] = get_final_price_new($value['refund_goods'], $value['refund_num'], true, $value['refund_cat'],$info['cart_rate']);
		$goods_list[$k]['is_shipping'] = $GLOBALS['db']->getOne("select is_shipping from".$GLOBALS['ecs']->table('goods')." where goods_id = ".$god_id);
	}

    $order = array(
        'shipping_id'     => intval($info['shipping_id']),
        'postscript'      => trim($info['postscript']),
        'user_id'         => $info['user_id'],
		'pay_id'          => $info['pay_id'],
		'pay_name'        => $info['pay_name'],
        'add_time'        => gmtime(),
        'areaid'          => $info['areaname'],
        'cart_rate'       =>$info['cart_rate'],
        'agency_id'       =>get_agency_by_regions(array($consignee['country'], $consignee['province'], $consignee['city'], $consignee['district'])),
        'shipping_sf'     =>$info['shipping_sf'],
		'referer'         =>'本站'
    );
	$order['extension_code'] = '';
    $order['extension_id'] = 0;
	/* 收货人信息 */
    foreach ($consignee as $key => $value)
    {
        $order[$key] = addslashes($value);
    }
    $total = array();
    /* 商品总价 */
	$total['real_goods_count']=0;
    foreach ($goods_list AS $val)
    {
		$total['real_goods_count']++;
        $total['goods_price']  += $val['goods_price'] * $val['goods_number'];
		$total['tui_amount']  += $val['tui_amount'] ;
        $total['goods_name']  .= $val['goods_name'].', ' ;
    }

    /* 配送费用 */
    $shipping_cod_fee = NULL;

    if ($order['shipping_id'] > 0)
    {
        $region['country']  = $consignee['country'];
        $region['province'] = $consignee['province'];
        $region['city']     = $consignee['city'];
        $region['district'] = $consignee['district'];
        $shipping_info = shipping_area_info($order['shipping_id'], $region,$order['cart_rate']);

        if (!empty($shipping_info))
        {
           $weight_price['weight'] = 0;
    	   $weight_price['amount'] = 0;
           $weight_price['number'] = 0;
		  

            // 查看是否全为免运费商品，若是则把运费赋为零
			$shipping_count = 0;
			foreach($goods_list as $value){
				if($value['is_shipping'] == 0){
					$shipping_count++;
				}
				$sql    = 'SELECT goods_weight FROM ' . $GLOBALS['ecs']->table('goods') ."WHERE goods_id = ".$value['goods_id']." AND is_shipping = 0 ";
    			$row = $GLOBALS['db']->getOne($sql);
				$weight_price['weight'] += floatval($row * $value['goods_number']);
    			$weight_price['amount'] += floatval($value['goods_price'] * $value['goods_number']);
    			$weight_price['number'] += intval($value['goods_number']);
			}
			$weight_price['free_shipping'] = 1;
			$weight_price['formated_weight'] = formated_weight($weight_price['weight']);

            $total['shipping_fee'] = ($shipping_count == 0 AND $weight_price['free_shipping'] == 1) ?0 :  shipping_fee($shipping_info['shipping_code'],$shipping_info['configure'], $weight_price['weight'], $total['goods_price'], $weight_price['number']);
//var_dump($region,$weight_price,$order['shipping_id'],$order['cart_rate']);die();
            if (!empty($order['need_insure']) && $shipping_info['insure'] > 0)
            {
                $total['shipping_insure'] = shipping_insure_fee($shipping_info['shipping_code'],
                    $total['goods_price'], $shipping_info['insure']);
            }
            else
            {
                $total['shipping_insure'] = 0;
            }

            if ($shipping_info['support_cod'])
            {
                $shipping_cod_fee = $shipping_info['pay_fee'];
            }
        }
    }

	$total['shipping_fee_formated']    = price_format($total['shipping_fee'], false);
    $total['shipping_insure_formated'] = price_format($total['shipping_insure'], false);
	
	$total['amount'] = $total['goods_price'] +$total['shipping_fee'] + $total['shipping_insure'];

	if($total['amount'] <= $total['tui_amount']){
        $order['surplus'] = $total['amount'];
		$total['amount'] = 0;
		$total['tui_money'] = $total['tui_amount'] - $total['amount'];
	}else{
        $order['surplus'] = $total['tui_amount'];
		$total['amount'] = $total['amount'] - $total['tui_amount'];
	}
	/* 支付费用 */
    if (!empty($order['pay_id']) && $total['real_goods_count'] > 0)
    {
        $total['pay_fee']      = pay_fee($order['pay_id'], $total['amount'], $shipping_cod_fee);
    }
	$total['amount']           += $total['pay_fee']; // 订单总额累加上支付费用
	$shipping = shipping_info($order['shipping_id']);
    $order['shipping_name'] = addslashes($shipping['shipping_name']);
		
	$order['shipping_fee'] = $total['shipping_fee'];
    $order['insure_fee']   = $total['shipping_insure'];
	$order['goods_amount'] = $total['goods_price'];
	$order['order_amount']  = number_format($total['amount'], 2, '.', '');
	$order['pay_fee'] = $total['pay_fee'];

	/* 如果订单金额为0（使用余额或积分或现金卷支付），修改订单状态为已确认、已付款 */
    if ($order['order_amount'] <= 0)
    {
        $order['order_status'] = OS_CONFIRMED;
        $order['confirm_time'] = gmtime();
        $order['pay_status']   = PS_PAYED;
        $order['pay_time']     = gmtime();
        $order['order_amount'] = 0;
    }

	/* 插入订单表 */
    $error_no = 0;
    do
    {
        $order['order_sn'] = get_order_sn(); //获取新订单号
        $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('order_info'), $order, 'INSERT');

        $error_no = $GLOBALS['db']->errno();

        if ($error_no > 0 && $error_no != 1062)
        {
            die($GLOBALS['db']->errorMsg());
        }
    }
    while ($error_no == 1062); //如果是订单号重复则重新提交数据

    $new_order_id = $db->insert_id();
    $order['order_id'] = $new_order_id;
	
	if($order['order_id']){
		//订单商品
        foreach($goods_list as $vg){
            $god = array();
            $god = array(
                'order_id'     => $order['order_id'],
                'goods_id'      => $vg['goods_id'],
                'goods_name'         => '(換)'.$vg['goods_name'],
                'goods_sn'          => $vg['goods_sn'],
                'goods_number'        => $vg['goods_number'],
                'goods_price'          => $vg['goods_price'],
                'goods_attr'       =>$vg['goods_attr'],
                'goods_attr_id'       =>$vg['goods_attr_id'],
                'send_number'     =>1,
                'is_real' =>1
            );
            $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('order_goods'), $god, 'INSERT');
        }
		
	}else{
		 $links[] = array('text' => '返回', 'href' => 'order.php?act=refund_list');
        sys_msg("訂單生成错误", 1, $links);
	}

    /* 插入支付日志 */
    $order['log_id'] = insert_pay_log($new_order_id, $order['order_amount'], PAY_ORDER);
	
	if(!empty($total['tui_money'])){
        //退款
        $order_sn = $order['order_sn'];
        $u_id = $info['user_id'];
        $re_money = $total['tui_money'];
        $change_desc = "订单{$order_sn}中退款成功,返还余额";
        log_account_change($u_id, $re_money, 0, 0, 0, $change_desc, ACT_OTHER);
    }
    $sql="update ".$GLOBALS['ecs']->table('order_goods')." set refund_status = 22, refund_pic1 = '".$order['order_sn']."' where refund_status = 20 and  order_id = ".$order_id;
    $GLOBALS['db']->query($sql);

    $action_note1 = '訂單中'.$total['goods_name'].'換貨';
    order_action($info['order_sn'], $info['order_status'], $info['shipping_status'], $info['pay_status'], $action_note1);

    /* 记录log */
    if($order['pay_status'] == PS_PAYED){
        $pay_status = PS_PAYED;
    }else{
        $pay_status = PS_UNPAYED;
    }
    $action_note = '訂單:'.$info['order_sn'].'換貨生成的訂單，請收到貨後再發貨';
    order_action($order['order_sn'], OS_CONFIRMED, SS_UNSHIPPED, $pay_status, $action_note);

    $links[] = array('text' => '返回', 'href' => 'order.php?act=refund_list');
    sys_msg("換貨訂單生成功", 1, $links);
}


elseif($_REQUEST['act'] == 'refund_goods'){
    $rec_id = intval($_GET['rec_id']);

    $sql= "select og.*,o.user_id,og.goods_price*og.goods_number as refund_money,o.order_sn,o.parent_id,o.is_separate from ".$GLOBALS['ecs']->table("order_goods")." as og,".
        $GLOBALS['ecs']->table("order_info")." as o  where o.order_id=og.order_id and og.rec_id='$rec_id'";
    $row = $GLOBALS['db']->getRow($sql);
    empty($row) ? die("inalid") : extract($row);
    if($rec_id>0){

        $sql="select o.shop_pay_yun,o.user_pay_account,o.user_pay_account_ture from ".$GLOBALS['ecs']->table("order_goods")." as og, ".
            $GLOBALS['ecs']->table("order_info")." as o where og.order_id=o.order_id and og.rec_id=".$rec_id;
        $account = $GLOBALS['db']->getRow($sql);
        if( $account['user_pay_account']){
            if($account['user_pay_account_ture'] == 0){
                $links[] = array('text' => '退換貨申请列表', 'href' => 'order.php?act=refund_list');
                sys_msg("用戶還沒付運費不能退款", 1, $links);
            }
        }
        //退積分，現金券
        $order_info = order_info($order_id);
        $sql= "select price from ".$GLOBALS['ecs']->table("price_area")." where goods_id='$goods_id' and areaid = ".$order_info['areaid']." and price_type = 'give_integral' ";
        $give_integral = $GLOBALS['db']->getOne($sql);
        $sql= "select price from ".$GLOBALS['ecs']->table("price_area")." where goods_id='$goods_id' and areaid = ".$order_info['areaid']." and price_type = 'rank_integral' ";
        $rank_integral = $GLOBALS['db']->getOne($sql);
        $integral_give = 0;
        $integral_rank = 0;
		//贈送退還
        if($give_integral>-1){
        	if($give_integral>0){
	        	$integral_give = $give_integral*$goods_number;
				$change_desc = "订单{$order_sn}中的{$goods_name}退貨,減少等級積分{$integral_give}";
	            log_account_change($user_id, 0, 0, (-1)*intval($integral_give), 0, $change_desc, ACT_OTHER);
        	}
        }else{
        	$integral_give = $refund_money;
            $change_desc = "订单{$order_sn}中的{$goods_name}退貨,減少等級積分{$refund_money}";
            log_account_change($user_id, 0, 0, (-1)*intval($refund_money), 0, $change_desc, ACT_OTHER);
        }
	    if($rank_integral>-1){
	    	if($rank_integral>0){
	    		$integral_rank = $rank_integral*$goods_number;
				$change_desc = "订单{$order_sn}中的{$goods_name}退貨,減少消費積分{$integral_rank}";
	        	log_account_change($user_id, 0, 0, 0, (-1)*intval($integral_rank), $change_desc, ACT_OTHER);
	    	}
	    }else{
	    	$integral_rank = $refund_money;
	        $change_desc = "订单{$order_sn}中的{$goods_name}退貨,減少消費積分{$refund_money}";
	        log_account_change($user_id, 0, 0, 0, (-1)*intval($refund_money), $change_desc, ACT_OTHER);
	    }

        $sql="select o.bonus_all from ".$GLOBALS['ecs']->table("order_goods")." as og,".$GLOBALS['ecs']->table("order_info")." as o where og.order_id = o.order_id and og.rec_id =".$rec_id;

        $b_id = $GLOBALS['db']->getOne($sql);

        if(!empty($b_id)){
            $bonus_list = explode(",", $b_id);
            $no_bonus=array();
            $order_bonus=array();
            foreach ($bonus_list as $value){
                $sql="select used_time,bonus_type_id,bonus_sn from ".$GLOBALS['ecs']->table("user_bonus")." where bonus_id = ".$value;
                $b_res = $GLOBALS['db']->getRow($sql);

                $sql = "select send_type,min_amount from ".$GLOBALS['ecs']->table("bonus_type")." where type_id = ".$b_res['bonus_type_id'];
                $ty = $GLOBALS['db']->getRow($sql);
                if($ty['send_type'] == 2 ){
                    //按訂單發放的現金券
                        $sql="select used_time from ".$GLOBALS['ecs']->table("user_bonus")." where bonus_id = ".$value;
                        $fr = $GLOBALS['db']->getOne($sql);
                        if($fr){
                            $no_bonus[]=$b_res['bonus_sn'];
                        }else{
                        	$order_bonus[]=$value;
                        }
                }
                elseif($ty['send_type'] == 1 || $ty['send_type'] == 4){
                    $sql = 'select bonus_type_id from '.$GLOBALS['ecs']->table("goods")." where goods_id = ".$goods_id;
                    $gbo_id = $GLOBALS['db']->getOne($sql);
                    $sql="select used_time,bonus_type_id from ".$GLOBALS['ecs']->table("user_bonus")." where bonus_id = ".$value;
                    $fr = $GLOBALS['db']->getRow($sql);
                    if($fr['bonus_type_id'] == $gbo_id){
	                    if($fr['used_time']){
	                        //已使用
	                        $no_bonus[]=$b_res['bonus_sn'];
	                    }else{
	                        $sql = "DELETE FROM ".$GLOBALS['ecs']->table("user_bonus")." where bonus_id = ".$value;
	                        $GLOBALS['db']->query($sql);
	                    }
                    }
                }
            }
            if(!empty($order_bonus)){
            		$sql="select bonus_type_id from ".$GLOBALS['ecs']->table("user_bonus")." where bonus_id = ".$order_bonus[0];
	                $b_res = $GLOBALS['db']->getOne($sql);
	
	                $sql = "select min_amount from ".$GLOBALS['ecs']->table("bonus_type")." where type_id = ".$b_res;
	                $ty = $GLOBALS['db']->getOne($sql);
	                
	                
            		$order_money_o = intval($order_info['formated_total_fee']) - intval($refund_money);
                    if($ty > $order_money_o){
                    	foreach ($order_bonus as $value){
	                        $sql = "DELETE FROM ".$GLOBALS['ecs']->table("user_bonus")." where bonus_id = ".$value;
	                        $GLOBALS['db']->query($sql);
                    	}
                    }else{
                    	$num = (int)($order_money_o/$ty);
                    	$vn=0;
                    	for ($i = 0;$i<count($order_bonus)-$num;$i++){
	                    	$sql = "DELETE FROM ".$GLOBALS['ecs']->table("user_bonus")." where bonus_id = ".$order_bonus[$i];
	                        $GLOBALS['db']->query($sql);
	                        $vn++;
                    	}
                    	for ($i = $vn;$i<count($order_bonus);$i++){
                    		$no_bonus[]=$order_bonus[$i];
                    	}
                    	
                    }
            }
            $bonu_id = implode(",",$no_bonus);
            $sql = "UPDATE ".$GLOBALS['ecs']->table("order_info")." SET bonus_all='".$bonu_id."' WHERE order_id = ".$order_id;
            $GLOBALS['db']->query($sql);
        }

	    //消費退還
	    if($order_info['bonus_id']){
	    	//判斷退還錢後，訂單是否符合使用現金券，是就退商品錢，否退現金券並退商品價減現金券的錢
	    	$order_money_o = intval($order_info['formated_total_fee']) - intval($refund_money);
	    	$sql = " select bt.min_goods_amount,bt.type_money from ".$GLOBALS['ecs']->table("bonus_type")." as bt, ".$GLOBALS['ecs']->table("user_bonus").
	    	" as ub where bt.type_id = ub.bonus_type_id and bonus_id = ".$order_info['bonus_id'];
	    	$min_goods = $GLOBALS['db']->getRow($sql);
	    	
	    	if($order_money_o < intval($min_goods['min_goods_amount'])){
	    		unuse_bonus($order_info['bonus_id']);
	    		$change_desc = "订单{$order_sn}中的{$goods_name}退款成功,返还余额";
        		log_account_change($user_id, $refund_money-intval($min_goods['type_money']), 0, 0, 0, $change_desc, ACT_OTHER);
        		/* 修改订单 */
        		$arr = array(
			        'bonus_id'  => 0
			    );
    			update_order($order_id, $arr);
	    	}else{
	    		$change_desc = "订单{$order_sn}中的{$goods_name}退款成功,返还余额";
        		log_account_change($user_id, $refund_money, 0, 0, 0, $change_desc, ACT_OTHER);
	    	} 	
	    	
	    }else{
	    	$change_desc = "订单{$order_sn}中的{$goods_name}退款成功,返还余额";
        	log_account_change($user_id, $refund_money, 0, 0, 0, $change_desc, ACT_OTHER);
	    }

        //回赠退还
        $sql_af = "select * form ".$GLOBALS['ecs']->table("affiliate_lot")." where order_id = $order_id and user_id = $user_id";
        $stat = $GLOBALS['db']->getRow($sql_af);
        if(!empty($stat)){
            $sql_s = "select cy_vip from ".$GLOBALS['ecs']->table('suppliers')." where suppliers_id = ".$row['suppliers_id'];
            if($db->getOne($sql_s)){

                $sql = "SELECT user_rank FROM ".$GLOBALS['ecs']->table('users')." where user_id=".$row['parent_id'];
                $user_rank = $db->getOne($sql);
                $sql = "SELECT rank_vip FROM ".$GLOBALS['ecs']->table('users')." where user_id=".$row['parent_id'];
                $rank_vip = $db->getOne($sql);
                $source_c = 'online';
                if($user_rank == 1&&$rank_vip==0)
                {
                    $affiliate = unserialize($GLOBALS['_CFG']['affiliate_vip']);// vip 配置
                    $source_c = 'vip';
                }else
                {
                    $affiliate = unserialize($GLOBALS['_CFG']['affiliate']); //online 配置
                }
                empty($affiliate) && $affiliate = array();

                if (empty($row['is_separate'])) {
                    $affiliate['config']['zi_register_all'] = (float)$affiliate['config']['zi_register_all'];
                    if ($affiliate['config']['zi_register_all']) {
                        $affiliate['config']['zi_register_all'] /= 100;
                    }
                    $use_money = round($affiliate['config']['zi_register_all'] * $row['goods_price'], 2);

                    if(!empty($use_money)){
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
                            log_account_change($stat['user_id'], -$use_money, 0, 0, 0, $_LANG['loginfo']['cancel']);
                            $sql = "UPDATE " . $GLOBALS['ecs']->table('affiliate_log') .
                                " SET separate_type = '$flag'" .
                                " WHERE log_id = ".$stat['log_id'];
                            $db->query($sql);
                        }
                    }
                }
            }

        }


        $GLOBALS['db']->query("update ".$GLOBALS['ecs']->table("order_goods")." set refund_status = 44  where rec_id=$rec_id");
        $links[] = array('text' => '退換貨申请列表', 'href' => 'order.php?act=refund_list');
    	sys_msg("退款成功", 1, $links);
    }
}

elseif ($_REQUEST['act'] == 'check_bonus')
{
	$rec_id   = $_GET['rec_id'];
	
	$sql="select o.bonus_all, o.order_id from ".$GLOBALS['ecs']->table("order_goods")." as og,".$GLOBALS['ecs']->table("order_info").
        " as o where og.order_id = o.order_id and og.rec_id =".$rec_id;
	
	$res = $GLOBALS['db']->getRow($sql);

    $order_info = order_info($res['order_id']);
	if(empty($res)){
        $result['type']=0;
	}else{
		$yes_bonus=array();
		$no_bonus=array();
		$bonus_list = explode(",", $res['bonus_all']);
		foreach ($bonus_list as $value){
			$sql="select used_time,bonus_type_id,bonus_sn from ".$GLOBALS['ecs']->table("user_bonus")." where bonus_id = ".$value;
			$b_res = $GLOBALS['db']->getRow($sql);

            $sql = "select send_type,min_amount from ".$GLOBALS['ecs']->table("bonus_type")." where type_id = ".$b_res['bonus_type_id'];
            $ty = $GLOBALS['db']->getRow($sql);
            if($ty['send_type'] == 2 ){
                //按訂單發放的現金券
                $order_money_o = intval($order_info['formated_total_fee']) - intval($refund_money);
                if($ty['min_amount'] > $order_money_o){
                    $sql="select used_time from ".$GLOBALS['ecs']->table("user_bonus")." where bonus_id = ".$value;
                    $fr = $GLOBALS['db']->getOne($sql);
                    if($fr){
                        //已使用
                        $no_bonus[]=$b_res['bonus_sn'];
                    }
                }
            }elseif($ty['send_type'] == 1 || $ty['send_type'] == 4){
                $sql="select used_time from ".$GLOBALS['ecs']->table("user_bonus")." where bonus_id = ".$value;
                $fr = $GLOBALS['db']->getOne($sql);
                if($fr){
                    //已使用
                    $no_bonus[]=$b_res['bonus_sn'];
                }
            }
		}
		if(!empty($no_bonus)){
            $bon_value = implode(",",$no_bonus);
            $result['type']=1;
            $result['text']=$bon_value;
		}else{
            $result['type']=0;
            $result['text']='';
        }
	}
	make_json_result($result);

}


/*------------------------------------------------------ */
//-- 排序、分页、查询
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'query' || $_REQUEST['act']=='refund_query')
{
    /* 检查权限 */
    admin_priv('order_view');

    //mod by coolvee.com 酷唯软件出品
	$refund_ex = 'refund_query' == $_REQUEST['act'] ? " refund_status>'0'" : "";
	
    $order_list = order_list($refund_ex);
	
	//mod by coolvee.com 酷唯软件出品
	$tpl_file = 'order_list.htm';
    'refund_query' == $_REQUEST['act'] && $tpl_file='refund_list.htm';

    $smarty->assign('order_list',   $order_list['orders']);
    $smarty->assign('filter',       $order_list['filter']);
    $smarty->assign('record_count', $order_list['record_count']);
    $smarty->assign('page_count',   $order_list['page_count']);
    $sort_flag  = sort_flag($order_list['filter']);
    $smarty->assign($sort_flag['tag'], $sort_flag['img']);
    if($_REQUEST['act']=='refund_query'){
        make_json_result($smarty->fetch($tpl_file), '', array('filter' => $order_list['filter'], 'page_count' => $order_list['page_count']));
    }else{
        make_json_result($smarty->fetch('order_list.htm'), '', array('filter' => $order_list['filter'], 'page_count' => $order_list['page_count']));
    }
}

/*------------------------------------------------------ */
//-- 订单详情页面
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'info')
{
    /* 根据订单id或订单号查询订单信息 */
    if (isset($_REQUEST['order_id']))
    {
        $order_id = intval($_REQUEST['order_id']);
        $order = order_info($order_id);
    }
    elseif (isset($_REQUEST['order_sn']))
    {
        $order_sn = trim($_REQUEST['order_sn']);
        $order = order_info(0, $order_sn);
    }
    else
    {
        /* 如果参数不存在，退出 */
        die('invalid parameter');
    }
    //限定臺灣管理員
    if($_SESSION['admin_id'] == 64 && $order['cart_rate'] != 7){
        die('權限不足');
    }
    
   
    
	$dl_pd = 0;//判断代理
	if($order['dl_surplus_no']>0||$order['dl_surplus']>0)
	{
		$dl_pd =1;
	}
    $order ['areaidname'] = $db->GetOne ( 'SELECT areaname FROM ' . $ecs->table ( 'area' ) . " WHERE areaid = '" . $order ['areaid'] . "'" );
    /* 如果订单不存在，退出 */
    if (empty($order))
    {
        die('order does not exist');
    }
    $nav1 = $db->GetOne ( 'SELECT areaid FROM ' . $ecs->table ( 'admin_user' ) . " WHERE user_id = '" . $_SESSION ['admin_id'] . "'" );
    if($nav1 >0)
    {}else 
    {
    /* 根据订单是否完成检查权限 */
    if (order_finished($order))
    {
        admin_priv('order_view_finished');
    }
    else
    {
    	
        admin_priv('order_view');
    }
    }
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
    /*順中自取點顯示*/
    if($order['shipping_sf'] >0){
        if(!empty($order['shipping_sf'])){
            $sql=" select address from ".$ecs->table('shipping_sf')." where id = ".$order['shipping_sf'];

            $order['sf_address'] = $db->getOne($sql);
            $sql=" select sf_name from ".$ecs->table('shipping_sf')." where id = ".$order['shipping_sf'];
            
            $order['sf_name'] = $db->getOne($sql);
            $sql=" select code from ".$ecs->table('shipping_sf')." where id = ".$order['shipping_sf'];
            
            $order['sf_code'] = $db->getOne($sql);

        }
    }
	if($order['jd'] >0){
        if(!empty($order['jd'])){
            $sql=" select address from ".$ecs->table('shipping_jd')." where id = ".$order['jd'];

            $order['sf_address'] = $db->getOne($sql);
            $sql=" select sf_name from ".$ecs->table('shipping_jd')." where id = ".$order['jd'];
            
            $order['sf_name'] = $db->getOne($sql);
            $sql=" select code from ".$ecs->table('shipping_jd')." where id = ".$order['jd'];
            
            $order['sf_code'] = $db->getOne($sql);

        }
    }
    if($order['sf_letao'] >0&&$order['sf_letao'] <>999){
    	
    	if(!empty($order['sf_letao'])){
    		$sql=" select address from ".$ecs->table('shipping_letao')." where id = ".$order['sf_letao'];
    
    		$order['sf_address'] = $db->getOne($sql);
    		$sql=" select sf_name from ".$ecs->table('shipping_letao')." where id = ".$order['sf_letao'];
    
    		$order['sf_name'] = $db->getOne($sql);
    		$sql=" select code from ".$ecs->table('shipping_letao')." where id = ".$order['sf_letao'];
    
    		$order['sf_code'] = $db->getOne($sql);
    
    	}
    }
    
    if($order['sf_ebuy'] >0&&$order['sf_ebuy']<>666){
    	 
    	if(!empty($order['sf_ebuy'])){
    		$sql=" select address from ".$ecs->table('shipping_ebuy')." where id = ".$order['sf_ebuy'];
    
    		$order['sf_address'] = $db->getOne($sql);
    		$sql=" select sf_name from ".$ecs->table('shipping_ebuy')." where id = ".$order['sf_ebuy'];
    
    		$order['sf_name'] = $db->getOne($sql);
    		$sql=" select code from ".$ecs->table('shipping_ebuy')." where id = ".$order['sf_ebuy'];
    
    		$order['sf_code'] = $db->getOne($sql);
    
    	}
    }
    /* 如果管理员属于某个办事处，检查该订单是否也属于这个办事处 */
    $sql = "SELECT agency_id FROM " . $ecs->table('admin_user') . " WHERE user_id = '$_SESSION[admin_id]'";
    $agency_id = $db->getOne($sql);
    if ($agency_id > 0)
    {
        if ($order['agency_id'] != $agency_id)
        {
            sys_msg($_LANG['priv_error']);
        }
    }

    /* 取得上一个、下一个订单号 */
    if (!empty($_COOKIE['ECSCP']['lastfilter']))
    {
        $filter = unserialize(urldecode($_COOKIE['ECSCP']['lastfilter']));
        if (!empty($filter['composite_status']))
        {
            $where = '';
            //综合状态
            switch($filter['composite_status'])
            {
                case CS_AWAIT_PAY :
                    $where .= order_query_sql('await_pay');
                    break;

                case CS_AWAIT_SHIP :
                    $where .= order_query_sql('await_ship');
                    break;

                case CS_FINISHED :
                    $where .= order_query_sql('finished');
                    break;

                default:
                    if ($filter['composite_status'] != -1)
                    {
                        $where .= " AND o.order_status = '$filter[composite_status]' ";
                    }
            }
        }
    }
    $sql = "SELECT MAX(order_id) FROM " . $ecs->table('order_info') . " as o WHERE order_id < '$order[order_id]'";
    if ($agency_id > 0)
    {
        $sql .= " AND agency_id = '$agency_id'";
    }
    if (!empty($where))
    {
        $sql .= $where;
    }
    $smarty->assign('prev_id', $db->getOne($sql));
    $sql = "SELECT MIN(order_id) FROM " . $ecs->table('order_info') . " as o WHERE order_id > '$order[order_id]'";
    if ($agency_id > 0)
    {
        $sql .= " AND agency_id = '$agency_id'";
    }
    if (!empty($where))
    {
        $sql .= $where;
    }
    $smarty->assign('next_id', $db->getOne($sql));

    /* 取得用户名 */
    if ($order['user_id'] > 0)
    {
        $user = user_info($order['user_id']);
        if (!empty($user))
        {
            $order['user_name'] = $user['user_name'];
        }
    }

    /* 取得所有办事处 */
    $sql = "SELECT agency_id, agency_name FROM " . $ecs->table('agency');
    $smarty->assign('agency_list', $db->getAll($sql));

    /* 取得区域名 */
    $sql = "SELECT concat(IFNULL(c.region_name, ''), '  ', IFNULL(p.region_name, ''), " .
                "'  ', IFNULL(t.region_name, ''), '  ', IFNULL(d.region_name, '')) AS region " .
            "FROM " . $ecs->table('order_info') . " AS o " .
                "LEFT JOIN " . $ecs->table('region') . " AS c ON o.country = c.region_id " .
                "LEFT JOIN " . $ecs->table('region') . " AS p ON o.province = p.region_id " .
                "LEFT JOIN " . $ecs->table('region') . " AS t ON o.city = t.region_id " .
                "LEFT JOIN " . $ecs->table('region') . " AS d ON o.district = d.region_id " .
            "WHERE o.order_id = '$order[order_id]'";
    $order['region'] = $db->getOne($sql);

    /* 格式化金额 */
    if ($order['order_amount'] < 0)
    {
        $order['money_refund']          = abs($order['order_amount']);
        $order['formated_money_refund'] = price_format(abs($order['order_amount']));
    }

    /* 其他处理 */
    $order['order_time']    = local_date($_CFG['time_format'], $order['add_time']);
    $order['pay_time']      = $order['pay_time'] > 0 ?
        local_date($_CFG['time_format'], $order['pay_time']) : $_LANG['ps'][PS_UNPAYED];
    $order['shipping_time'] = $order['shipping_time'] > 0 ?
        local_date($_CFG['time_format'], $order['shipping_time']) : $_LANG['ss'][SS_UNSHIPPED];
    $order['status']        = $_LANG['os'][$order['order_status']] . ',' . $_LANG['ps'][$order['pay_status']] . ',' . $_LANG['ss'][$order['shipping_status']];
    $order['invoice_no']    = $order['shipping_status'] == SS_UNSHIPPED || $order['shipping_status'] == SS_PREPARING ? $_LANG['ss'][SS_UNSHIPPED] : $order['invoice_no'];

    /* 取得订单的来源 */
    if ($order['from_ad'] == 0)
    {
        $order['referer'] = empty($order['referer']) ? $_LANG['from_self_site'] : $order['referer'];
    }
    elseif ($order['from_ad'] == -1)
    {
        $order['referer'] = $_LANG['from_goods_js'] . ' ('.$_LANG['from'] . $order['referer'].')';
    }
    else
    {
        /* 查询广告的名称 */
         $ad_name = $db->getOne("SELECT ad_name FROM " .$ecs->table('ad'). " WHERE ad_id='$order[from_ad]'");
         $order['referer'] = $_LANG['from_ad_js'] . $ad_name . ' ('.$_LANG['from'] . $order['referer'].')';
    }

    /* 此订单的发货备注(此订单的最后一条操作记录) */
    $sql = "SELECT action_note FROM " . $ecs->table('order_action').
           " WHERE order_id = '$order[order_id]' AND shipping_status = 1 ORDER BY log_time DESC";
    $order['invoice_note'] = $db->getOne($sql);

    /* 取得订单商品总重量 */
    $weight_price = order_weight_price($order['order_id']);
    $order['total_weight'] = $weight_price['formated_weight'];
    $sql1 = 'SELECT areaname FROM '.$GLOBALS['ecs']->table('area').' where areaid ='.$order['areaid'];
    $ec_salt =$GLOBALS['db']->getOne($sql1);
    
    $smarty->assign('areaname', $ec_salt);
    $order['rateid'] = 4;

// 步骤2：校验areaid是否合法（非空、数字、正数）
if (!empty($order['areaid']) && is_numeric($order['areaid']) && $order['areaid'] > 0) {
    // 步骤3：SQL拼接加引号，避免语法错误（安全+兼容字符串）
    $sql = "SELECT AreaExchangeRateId 
            FROM " . $GLOBALS['ecs']->table('area') . " 
            WHERE areaid = '" . $order['areaid'] . "'"; // 加转义防注入
    
    // 步骤4：执行查询并处理结果（NULL/FALSE都赋值0）
    $rateId = $GLOBALS['db']->getOne($sql);
    if ($rateId !== FALSE && $rateId !== NULL) { // 查询有有效结果
        $order['rateid'] = $rateId;
    } else { // 查询无结果/报错，赋值0
        $order['rateid'] = 0;
    }
} else { // areaid非法/为空，赋值0
    $order['rateid'] = 0;
}

// 最终兜底：如果rateid仍为空/0/NULL，强制赋值4
if (empty($order['rateid'])) {
    $order['rateid'] = 4;
}
   
    $smarty->assign('rate_list', $GLOBALS['db']->getAll("select * from ".$GLOBALS['ecs']->table('area_exchange_rate')));
    $smarty->assign('arealist', $GLOBALS['db']->getAll("select * from ".$GLOBALS['ecs']->table('area')." where AreaExchangeRateId = ".$order['rateid']));
    //***************************************************************************************************************************************************
    $sql = "SELECT * FROM `ecs_return_order_goods` WHERE `order_id` =".$order['order_id'];
    $return_goods = $GLOBALS['db']->getAll($sql);
    
    
    $smarty->assign('return_goods', $return_goods);
    
    //***************************************************************************************************************************************************
    /* 取得用户信息 */
    if ($order['user_id'] > 0)
    {
        /* 用户等级 */
        if ($user['user_rank'] > 0)
        {
            $where = " WHERE rank_id = '$user[user_rank]' ";
        }
        else
        {
            $where = " WHERE min_points <= " . intval($user['rank_points']) . " ORDER BY min_points DESC ";
        }
        $sql = "SELECT rank_name FROM " . $ecs->table('user_rank') . $where;
        $user['rank_name'] = $db->getOne($sql);

        // 用户现金卷数量
        $day    = getdate();
        $today  = local_mktime(23, 59, 59, $day['mon'], $day['mday'], $day['year']);
        $sql = "SELECT COUNT(*) " .
                "FROM " . $ecs->table('bonus_type') . " AS bt, " . $ecs->table('user_bonus') . " AS ub " .
                "WHERE bt.type_id = ub.bonus_type_id " .
                "AND ub.user_id = '$order[user_id]' " .
                "AND ub.order_id = 0 " .
                "AND bt.use_start_date <= '$today' " .
                "AND bt.use_end_date >= '$today'";
        $user['bonus_count'] = $db->getOne($sql);
        $smarty->assign('user', $user);

        // 地址信息
        $sql = "SELECT * FROM " . $ecs->table('user_address') . " WHERE user_id = '$order[user_id]'";
        $smarty->assign('address_list', $db->getAll($sql));
    }

    /* 取得订单商品及货品 */
    $goods_list = array();
    $goods_attr = array();
    $sql = "SELECT o.*, IF(o.product_id > 0, p.product_number, g.goods_number) AS storage,g.goods_thumb, o.goods_attr,o.goods_attr_id, g.suppliers_id, IFNULL(b.brand_name, '') AS brand_name, p.product_sn, p.product_sn_code
            FROM " . $ecs->table('order_goods') . " AS o
                LEFT JOIN " . $ecs->table('products') . " AS p
                    ON p.product_id = o.product_id
                LEFT JOIN " . $ecs->table('goods') . " AS g
                    ON o.goods_id = g.goods_id
                LEFT JOIN " . $ecs->table('brand') . " AS b
                    ON g.brand_id = b.brand_id
            WHERE o.order_id = '$order[order_id]' order by o.activity_id ";
			
    $res = $db->query($sql);
    $dl_price_total = 0;
    $fdl_price_total = 0;
    $area_num = array();
    $goods_nm = 0;
    while ($row = $db->fetchRow($res))
    {
        /* 虚拟商品支持 */
        if ($row['is_real'] == 0)
        {
            /* 取得语言项 */
            $filename = ROOT_PATH . 'plugins/' . $row['extension_code'] . '/languages/common_' . $_CFG['lang'] . '.php';
            if (file_exists($filename))
            {
                include_once($filename);
                if (!empty($_LANG[$row['extension_code'].'_link']))
                {
                    $row['goods_name'] = $row['goods_name'] . sprintf($_LANG[$row['extension_code'].'_link'], $row['goods_id'], $order['order_sn']);
                }
            }
        }
		
				if(isset($row['activity_id']))
	{
		$activity_idstring  = explode(':', $row['activity_id']);//以 : 号将属性拆开
		$act_type = $GLOBALS['db']->getOne("select act_type from ".$GLOBALS['ecs']->table('favourable_activity')." where act_id = '".$activity_idstring[0]."'");
		if(isset($act_type)&&$act_type == 8)
		{
			$row['act_type']  = 8;
		}
	}
		$activity = '';
		if(!empty($row['activity_p']))
		{        
			$string = preg_replace('/\D/s', '', $row['extension_code']);
			if(!empty($string))
			{
	        $sql = "SELECT act_name FROM ".$GLOBALS['ecs']->table('favourable_activity')." WHERE act_id in (".$string.") ";
	      
	        $activitys = $GLOBALS['db']->getAll($sql);
	        
	        foreach ($activitys as $key=>$value)
	        {
	        	$activity.= $value['act_name'].' ';
	        }
			}
		}
		
        $row['activity'] =$activity;
        $dl_goods = 0;
        $sql = " SELECT dl_goods FROM ".$GLOBALS['ecs']->table('goods')." WHERE goods_id=".$row['goods_id'];
        $dl_goods = $GLOBALS['db']->getOne($sql);

        if($dl_pd==1&&$dl_goods==1)
        {
        	$dl_price_total = $dl_price_total+($row['goods_price'] * $row['goods_number']);
        	$row['formated_subtotal']       = 'HKD $'.($row['goods_price'] * $row['goods_number']);
        	$row['formated_goods_price']    = 'HKD $'.$row['goods_price'];
        }else 
        {
        	$fdl_price_total = $fdl_price_total+($row['goods_price'] * $row['goods_number']);
        	$row['formated_subtotal']       = price_format_app($row['goods_price'] * $row['goods_number'],$order['cart_rate']);
        	$row['formated_goods_price']    = price_format_app($row['goods_price'],$order['cart_rate']);
        }
        

        $goods_attr[] = explode(' ', trim($row['goods_attr'])); //将商品属性拆分为一个数组

        if ($row['extension_code'] == 'package_buy')
        {
            $row['storage'] = '';
            $row['brand_name'] = '';
            $row['package_goods_list'] = get_package_goods($row['goods_id']);
        }
        $num_t = '';
		$start_times = local_strtotime('-3 months');
        if(!empty($row['product_id'])){
            $sql = "select p.product_number,p.product_sn,p.areaid,a.areaname from ".$GLOBALS['ecs']->table('products')." as p,"
            		.$GLOBALS['ecs']->table('area').
            " as a where p.areaid = a.areaid and is_only_fuwu=0 and a.areaid<>9 and p.areaid <> 0 and p.product_sn_code='".
            $row['product_sn_code']."' order by a.order_sort desc";
			
            $a_n = $GLOBALS['db']->getAll($sql);
            $sql = "select sum(og.goods_number) as goods_number, o.areaid from ".$GLOBALS['ecs']->table('order_goods')." as og,"
			.$GLOBALS['ecs']->table('order_info').
			" as o where o.add_time>".$start_times." and og.order_id=o.order_id  and o.order_status=1 and o.shipping_status=0 and o.shipping_id =2 and o.areaid <>0 and og.goods_attr_id='".$row['goods_attr_id']."' group by o.areaid";
           
			$ar_num = $GLOBALS['db']->getAll($sql);
            $sql = "select sum(og.goods_number) as goods_number, o.areaid from "
			.$GLOBALS['ecs']->table('order_goods')." as og,".$GLOBALS['ecs']->table('order_info').
			" as o where o.add_time>".$start_times." and og.order_id=o.order_id and o.order_status=1 and o.shipping_status=0 and o.shipping_id <>2 and o.pay_status=2 and o.areaid <>0 and og.goods_attr_id='".$row['goods_attr_id']."' group by o.areaid";
            
			$arr_num = $GLOBALS['db']->getAll($sql);
            $sql = "select sum(og.goods_number) as goods_number, o.areaid from "
			.$GLOBALS['ecs']->table('order_goods')." as og,"
			.$GLOBALS['ecs']->table('order_info').
			" as o where o.add_time>".$start_times." and og.order_id=o.order_id and o.order_status=1 and o.shipping_status=0 and o.shipping_id <>2 and o.pay_status<>2 and o.areaid <>0 and og.goods_attr_id='".$row['goods_attr_id']."' group by o.areaid";
            
		   $arr_num1 = $GLOBALS['db']->getAll($sql);
            $sql = "select 
			sum(og.goods_number) as goods_number, o.areaid,sum(og.send_number) as send_number
			from "
			.$GLOBALS['ecs']->table('order_goods')." as og,"
			.$GLOBALS['ecs']->table('order_info').
			" as o where o.add_time>".$start_times." and og.order_id=o.order_id and o.order_status=1 and o.shipping_status=10 and o.shipping_id =0 and o.pay_status=2  and og.goods_attr_id='".$row['goods_attr_id']."' group by o.areaid";
         
		  $ms = $GLOBALS['db']->getAll($sql);//门市未取完的货
            //and o.pay_status=2
            foreach($a_n as $vva){
                $nn=0;
                $nnm=0;
                $nnm1=0;
                $msn = 0;
                foreach($ar_num as $van){
                    if($van['areaid'] == $vva['areaid']){
                        $nn = $van['goods_number'];
                    }
                }
                foreach($ms as $van){
                	if($van['areaid'] == $vva['areaid']){
                		$msn = $van['goods_number']-$van['send_number'];
                	}
                }
                foreach($arr_num as $van){
                    if($van['areaid'] == $vva['areaid']){
                        $nnm = $van['goods_number'];
                    }
                }
                foreach($arr_num1 as $van){
                	if($van['areaid'] == $vva['areaid']){
                		$nnm1 = $van['goods_number'];
                	}
                }
                $nn = $nn+$msn;
                $num_t .='  '.$vva['areaname'].'('.$vva['product_number'].','.$nnm.','.$nnm1.','.$nn.')';

               /* $sql = "select ifnull(Sum(do_log), 0)do_log from ".$GLOBALS['ecs']->table('ygoods_log')." where status = 2 and do_log> 0 AND cancel!=1 and areaid=".$vva['areaid']." and product_sn='".$vva['product_sn']."'";
                $nv = $GLOBALS['db']->getOne($sql);
                $vva['product_number'] = $vva['product_number'] + $nv;
                if(!empty($vva['product_number'])){
                    if(empty($area_num[$vva['areaid']])){
                        if($vva['product_number'] >= $row['goods_number']){
                            $area_num[$vva['areaid']] = 1;
                        }
                    }else{
                        if($vva['product_number'] >= $row['goods_number']){
                            $area_num[$vva['areaid']] += 1;
                        }
                    }
                }*/
            }
            $goods_nm +=1;
        }
        $row['fc_num'] = $num_t;
        $goods_list[] = $row;
    }
    
   /* $tp_area = '';
    if(!empty($area_num)){
        arsort($area_num);

        foreach($area_num as $kk=>$v){

            $bn = round($v/$goods_nm*100);
            $nan = $GLOBALS['db']->getOne("select areaname from ".$GLOBALS['ecs']->table('area')." where areaid=".$kk);
            $tp_area .='  '.$nan.'('.$bn.'%)';
        }

    }
    $smarty->assign('tp_area', $tp_area);
    var_dump($tp_area);*/
    
	if($dl_pd==1)
	{
		$order['formated_goods_amount'] = 'HKD $'.$dl_price_total."+".price_format_app($fdl_price_total,$order['cart_rate']);
		
	}
	$order['dl_pd'] = $dl_pd;
	$order['formated_dlfc_surplus'] = 'HKD $'.($order['dlfcmoney_hk']+$order['dlfcmoney_area_hk']);
	$order['no_total'] = 'HKD $'.$order['dl_surplus_no']."+".price_format_app($order['fdl_surplus_no'],$order['cart_rate']);
	$order['total_pay'] = 'HKD $'.($order['dl_surplus_no']+$order['dl_surplus']+$order['dlfcmoney_hk'])."+".price_format_app(($order['fdl_surplus_no']+$order['surplus']+$order['dlfcmoney_area_qt']),$order['cart_rate']);
	if($order['pay_name']=='順豐代收貨款')
	{
		$order['pay_name'] = $order['pay_name'] . '<span style="color:red">唔支持ok 便利店跟7-11 代收，自助櫃</span>';
	}
	//var_dump($order);die;
	 /* 参数赋值：订单 */
    $smarty->assign('order', $order);
    $attr = array();
    $arr  = array();
    foreach ($goods_attr AS $index => $array_val)
    {
        foreach ($array_val AS $value)
        {
            $arr = explode(':', $value);//以 : 号将属性拆开
            $attr[$index][] =  @array('name' => $arr[0], 'value' => $arr[1]);
        }
    }

    $smarty->assign('goods_attr', $attr);
    $smarty->assign('goods_list', $goods_list);

    /* 取得能执行的操作列表 */
    $operable_list = operable_list($order);
    $smarty->assign('operable_list', $operable_list);

    /* 取得订单操作记录 */
    $act_list = array();
    $sql = "SELECT * FROM " . $ecs->table('order_action') . " WHERE order_id = '$order[order_id]' ORDER BY log_time DESC,action_id DESC";
    $res = $db->query($sql);
    while ($row = $db->fetchRow($res))
    {
        $row['order_status']    = $_LANG['os'][$row['order_status']];
        $row['pay_status']      = $_LANG['ps'][$row['pay_status']];
        $row['shipping_status'] = $_LANG['ss'][$row['shipping_status']];
        $row['action_time']     = local_date($_CFG['time_format'], $row['log_time']);
        $act_list[] = $row;
    }
    $smarty->assign('action_list', $act_list);

    /* 取得是否存在实体商品 */
    $smarty->assign('exist_real_goods', exist_real_goods($order['order_id']));

    /* 是否打印订单，分别赋值 */
    if (isset($_GET['print']))
    {
    	
        $smarty->assign('shop_name',    $_CFG['shop_name']);
        $smarty->assign('shop_url',     $ecs->url());
        $smarty->assign('shop_address', $_CFG['shop_address']);
        $smarty->assign('service_phone',$_CFG['service_phone']);
        $smarty->assign('print_time',   local_date($_CFG['time_format']));
        $smarty->assign('action_user',  $_SESSION['admin_name']);

        $smarty->template_dir = '../' . DATA_DIR;
        $smarty->display('order_prints.html');
    }
    /* 打印快递单 */
    elseif (isset($_GET['shipping_print']))
    {
        //$smarty->assign('print_time',   local_date($_CFG['time_format']));
        //发货地址所在地
        $region_array = array();
        $region_id = !empty($_CFG['shop_country']) ? $_CFG['shop_country'] . ',' : '';
        $region_id .= !empty($_CFG['shop_province']) ? $_CFG['shop_province'] . ',' : '';
        $region_id .= !empty($_CFG['shop_city']) ? $_CFG['shop_city'] . ',' : '';
        $region_id = substr($region_id, 0, -1);
        $region = $db->getAll("SELECT region_id, region_name FROM " . $ecs->table("region") . " WHERE region_id IN ($region_id)");
        if (!empty($region))
        {
            foreach($region as $region_data)
            {
                $region_array[$region_data['region_id']] = $region_data['region_name'];
            }
        }
        $smarty->assign('shop_name',    $_CFG['shop_name']);
        $smarty->assign('order_id',    $order_id);
        $smarty->assign('province', $region_array[$_CFG['shop_province']]);
        $smarty->assign('city', $region_array[$_CFG['shop_city']]);
        $smarty->assign('shop_address', $_CFG['shop_address']);
        $smarty->assign('service_phone',$_CFG['service_phone']);
        $shipping = $db->getRow("SELECT * FROM " . $ecs->table("shipping") . " WHERE shipping_id = " . $order['shipping_id']);

        //打印单模式
        if ($shipping['print_model'] == 2)
        {
            /* 可视化 */
            /* 快递单 */
            $shipping['print_bg'] = empty($shipping['print_bg']) ? '' : get_site_root_url() . $shipping['print_bg'];

            /* 取快递单背景宽高 */
            if (!empty($shipping['print_bg']))
            {
                $_size = @getimagesize($shipping['print_bg']);

                if ($_size != false)
                {
                    $shipping['print_bg_size'] = array('width' => $_size[0], 'height' => $_size[1]);
                }
            }

            if (empty($shipping['print_bg_size']))
            {
                $shipping['print_bg_size'] = array('width' => '1024', 'height' => '600');
            }
			//var_dump($order['province']);die;
            /* 标签信息 */
            $lable_box = array();
            $lable_box['t_shop_country'] = $region_array[$_CFG['shop_country']]; //网店-国家
            $lable_box['t_shop_city'] = $region_array[$_CFG['shop_city']]; //网店-城市
            $lable_box['t_shop_province'] = $region_array[$_CFG['shop_province']]; //网店-省份
            $lable_box['t_shop_name'] = $_CFG['shop_name']; //网店-名称
            $lable_box['t_shop_district'] = ''; //网店-区/县
            $lable_box['t_shop_tel'] = $_CFG['service_phone']; //网店-联系电话
            $lable_box['t_shop_address'] = $_CFG['shop_address']; //网店-地址
            $lable_box['t_customer_country'] = $region_array[$order['country']]; //收件人-国家
            $lable_box['t_customer_province'] = $region_array[$order['province']]; //收件人-省份
            $lable_box['t_customer_city'] = $region_array[$order['city']]; //收件人-城市
            $lable_box['t_customer_district'] = $region_array[$order['district']]; //收件人-区/县
            $lable_box['t_customer_tel'] = $order['tel']; //收件人-电话
            $lable_box['t_customer_mobel'] = $order['mobile']; //收件人-手机
            $lable_box['t_customer_post'] = $order['zipcode']; //收件人-邮编
            $lable_box['t_customer_address'] = $order['address']; //收件人-详细地址
            $lable_box['t_customer_name'] = $order['consignee']; //收件人-姓名

            $gmtime_utc_temp = gmtime(); //获取 UTC 时间戳
            $lable_box['t_year'] = date('Y', $gmtime_utc_temp); //年-当日日期
            $lable_box['t_months'] = date('m', $gmtime_utc_temp); //月-当日日期
            $lable_box['t_day'] = date('d', $gmtime_utc_temp); //日-当日日期

            $lable_box['t_order_no'] = $order['order_sn']; //订单号-订单
            $lable_box['t_order_postscript'] = $order['postscript']; //备注-订单
            $lable_box['t_order_best_time'] = $order['best_time']; //送货时间-订单
            $lable_box['t_pigeon'] = '√'; //√-对号
            $lable_box['t_custom_content'] = ''; //自定义内容

            //标签替换
            $temp_config_lable = explode('||,||', $shipping['config_lable']);
            if (!is_array($temp_config_lable))
            {
                $temp_config_lable[] = $shipping['config_lable'];
            }
            foreach ($temp_config_lable as $temp_key => $temp_lable)
            {
                $temp_info = explode(',', $temp_lable);
                if (is_array($temp_info))
                {
                    $temp_info[1] = $lable_box[$temp_info[0]];
                }
                $temp_config_lable[$temp_key] = implode(',', $temp_info);
            }
            $shipping['config_lable'] = implode('||,||',  $temp_config_lable);

            $smarty->assign('shipping', $shipping);

            $smarty->display('print.htm');
        }
        elseif (!empty($shipping['shipping_print']))
        {
            /* 代码 */
            echo $smarty->fetch("str:" . $shipping['shipping_print']);
        }
        else
        {
            $shipping_code = $db->getOne("SELECT shipping_code FROM " . $ecs->table('shipping') . " WHERE shipping_id=" . $order['shipping_id']);
            if ($shipping_code)
            {
                include_once(ROOT_PATH . 'includes/modules/shipping/' . $shipping_code . '.php');
            }

            if (!empty($_LANG['shipping_print']))
            {
                echo $smarty->fetch("str:$_LANG[shipping_print]");
            }
            else
            {
                echo $_LANG['no_print_shipping'];
            }
        }
    }
    else
    {
		
        /* 模板赋值 */
        $smarty->assign('ur_here', $_LANG['order_info']);
        $smarty->assign('action_link', array('href' => 'order.php?act=list&' . list_link_postfix(), 'text' => $_LANG['02_order_list']));

        /* 显示模板 */
        assign_query_info();
        $smarty->display('order_info.htm');
    }
}

elseif ($_REQUEST['act'] == 'get_tp_area'){

    include_once(ROOT_PATH . 'includes/cls_json.php');
    $json = new JSON();

    /* 根据订单id或订单号查询订单信息 */
    if (isset($_REQUEST['order_id']))
    {
        $order_id = intval($_REQUEST['order_id']);
        $order = order_info($order_id);
    }
    elseif (isset($_REQUEST['order_sn']))
    {
        $order_sn = trim($_REQUEST['order_sn']);
        $order = order_info(0, $order_sn);
    }
    else
    {
       
        $result['error'] = 1;
        $result['content'] = '其它店鋪(0%)';
        die($json->encode($result));
    }

    $sql = "SELECT o.*, IF(o.product_id > 0, p.product_number, g.goods_number) AS storage, o.goods_attr, g.suppliers_id, IFNULL(b.brand_name, '') AS brand_name, p.product_sn, p.product_sn_code
            FROM " . $ecs->table('order_goods') . " AS o
                LEFT JOIN " . $ecs->table('products') . " AS p
                    ON p.product_id = o.product_id
                LEFT JOIN " . $ecs->table('goods') . " AS g
                    ON o.goods_id = g.goods_id
                LEFT JOIN " . $ecs->table('brand') . " AS b
                    ON g.brand_id = b.brand_id
            WHERE o.order_id = '$order[order_id]' order by o.activity_id ";
    $res = $db->query($sql);
    $area_num = array();
    $goods_nm = 0;
    while ($row = $db->fetchRow($res))
    {             
        $num_t = '';
        if(!empty($row['product_id'])){
            $sql = "select p.product_number,p.product_sn,p.areaid,a.areaname from ".$GLOBALS['ecs']->table('products')." as p,".$GLOBALS['ecs']->table('area')." as a where p.areaid = a.areaid and p.areaid <> 0 and p.product_sn_code='".$row['product_sn_code']."'  ";
            $a_n = $GLOBALS['db']->getAll($sql);
            foreach($a_n as $vva){
                $num_t .='  '.$vva['areaname'].'('.$vva['product_number'].')';

                $sql = "select ifnull(Sum(do_log), 0)do_log from ".$GLOBALS['ecs']->table('ygoods_log')
				." where status = 2 and do_log> 0 AND cancel!=1 and areaid=".$vva['areaid']." and product_sn='".$vva['product_sn']."'";
                $nv = $GLOBALS['db']->getOne($sql);
                $vva['product_number'] = $vva['product_number'] + $nv;
                if(!empty($vva['product_number'])){
                    if(empty($area_num[$vva['areaid']])){
                        if($vva['product_number'] >= $row['goods_number']){
                            $area_num[$vva['areaid']] = 1;
                        }
                    }else{
                        if($vva['product_number'] >= $row['goods_number']){
                            $area_num[$vva['areaid']] += 1;
                        }
                    }
                }
            }
            $goods_nm +=1;
        }
    }
	
    $tp_area = '';
    if(!empty($area_num)){
        arsort($area_num);

        foreach($area_num as $kk=>$v){

            $bn = round($v/$goods_nm*100);
            $nan = $GLOBALS['db']->getOne("select areaname from ".$GLOBALS['ecs']->table('area')." where areaid=".$kk);
            $tp_area .='  '.$nan.'('.$bn.'%)';
        }

    }

    if ($tp_area)
    {
        $result['content'] = $tp_area.'其它店鋪(0%)';
    }
    else
    {
        $result['content'] = '其它店鋪(0%)';
    }

    die($json->encode($result));
    
}

elseif ($_REQUEST['act'] == 'chang_area'){
    $rate = intval($_REQUEST['rate']);

    $sql = "select * from ".$GLOBALS['ecs']->table('area')." where AreaExchangeRateId = ".$rate;

    $list = $GLOBALS['db']->getAll($sql);
    $select = '<select name="area_id">';
    foreach($list as $v){
        $select.="<option value='".$v['areaid']."'>".$v['areaname']."</option>";
    }
    $select.='</select>';
    $re['selects'] = $select;
    make_json_result($re);

}

elseif ($_REQUEST['act'] == 'chek_area'){
    $order_r = $_REQUEST['area'];

    $order_l = explode(',',$order_r);
    $list = array();
    foreach ($order_l as $v){
    	if($v){
    		$sql = "select shipping_status from ".$GLOBALS['ecs']->table('order_info')." where order_sn = '".$v."'";
    		$s_status = $GLOBALS['db']->getOne($sql);
    		if($s_status != 0){
    			$list[]=$v;
    		}
    	}
    }
    $lists = implode(',', $list);
    $re['order_sn'] = $lists;
    make_json_result($re);

}
elseif ($_REQUEST['act'] == 'get_bz'){
	$order_id = $_REQUEST['order_id'];
	$action_note = $_REQUEST['action_note'];
	$order_in = order_info($order_id);
	order_action($order_in['order_sn'], $order_in['order_status'], $order_in['shipping_status'], $order_in['pay_status'], $action_note);

    $re['order_id'] = $order_id;
	
	make_json_result($re);
}
/*------------------------------------------------------ */
//-- 发货单列表
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'delivery_list')
{
    /* 检查权限 */
    admin_priv('delivery_view');

    /* 查询 */
    $result = delivery_list();

    /* 模板赋值 */
    $smarty->assign('ur_here', $_LANG['09_delivery_order']);

    $smarty->assign('os_unconfirmed',   OS_UNCONFIRMED);
    $smarty->assign('cs_await_pay',     CS_AWAIT_PAY);
    $smarty->assign('cs_await_ship',    CS_AWAIT_SHIP);
    $smarty->assign('full_page',        1);

    $smarty->assign('delivery_list',   $result['delivery']);
    $smarty->assign('filter',       $result['filter']);
    $smarty->assign('record_count', $result['record_count']);
    $smarty->assign('page_count',   $result['page_count']);
    $smarty->assign('sort_update_time', '<img src="images/sort_desc.gif">');

    /* 显示模板 */
    assign_query_info();
    $smarty->display('delivery_list.htm');
}

/*------------------------------------------------------ */
//-- 搜索、排序、分页
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'delivery_query')
{
    /* 检查权限 */
    admin_priv('delivery_view');

    $result = delivery_list();

    $smarty->assign('delivery_list',   $result['delivery']);
    $smarty->assign('filter',       $result['filter']);
    $smarty->assign('record_count', $result['record_count']);
    $smarty->assign('page_count',   $result['page_count']);

    $sort_flag = sort_flag($result['filter']);
    $smarty->assign($sort_flag['tag'], $sort_flag['img']);
    make_json_result($smarty->fetch('delivery_list.htm'), '', array('filter' => $result['filter'], 'page_count' => $result['page_count']));
}

/*------------------------------------------------------ */
//-- 发货单详细
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'delivery_info')
{
    /* 检查权限 */
    admin_priv('delivery_view');

    $delivery_id = intval(trim($_REQUEST['delivery_id']));

    /* 根据发货单id查询发货单信息 */
    if (!empty($delivery_id))
    {
        $delivery_order = delivery_order_info($delivery_id);
    }
    else
    {
        die('order does not exist');
    }

    /* 如果管理员属于某个办事处，检查该订单是否也属于这个办事处 */
    $sql = "SELECT agency_id FROM " . $ecs->table('admin_user') . " WHERE user_id = '" . $_SESSION['admin_id'] . "'";
    $agency_id = $db->getOne($sql);
    if ($agency_id > 0)
    {
        if ($delivery_order['agency_id'] != $agency_id)
        {
            sys_msg($_LANG['priv_error']);
        }

        /* 取当前办事处信息 */
        $sql = "SELECT agency_name FROM " . $ecs->table('agency') . " WHERE agency_id = '$agency_id' LIMIT 0, 1";
        $agency_name = $db->getOne($sql);
        $delivery_order['agency_name'] = $agency_name;
    }

    /* 取得用户名 */
    if ($delivery_order['user_id'] > 0)
    {
        $user = user_info($delivery_order['user_id']);
        if (!empty($user))
        {
            $delivery_order['user_name'] = $user['user_name'];
        }
    }

    /* 取得区域名 */
    $sql = "SELECT concat(IFNULL(c.region_name, ''), '  ', IFNULL(p.region_name, ''), " .
                "'  ', IFNULL(t.region_name, ''), '  ', IFNULL(d.region_name, '')) AS region " .
            "FROM " . $ecs->table('order_info') . " AS o " .
                "LEFT JOIN " . $ecs->table('region') . " AS c ON o.country = c.region_id " .
                "LEFT JOIN " . $ecs->table('region') . " AS p ON o.province = p.region_id " .
                "LEFT JOIN " . $ecs->table('region') . " AS t ON o.city = t.region_id " .
                "LEFT JOIN " . $ecs->table('region') . " AS d ON o.district = d.region_id " .
            "WHERE o.order_id = '" . $delivery_order['order_id'] . "'";
    $delivery_order['region'] = $db->getOne($sql);

    /* 是否保价 */
    $order['insure_yn'] = empty($order['insure_fee']) ? 0 : 1;

    /* 取得发货单商品 */
    $goods_sql = "SELECT *
                  FROM " . $ecs->table('delivery_goods') . "
                  WHERE delivery_id = " . $delivery_order['delivery_id'];
    $goods_list = $GLOBALS['db']->getAll($goods_sql);

    /* 是否存在实体商品 */
    $exist_real_goods = 0;
    if ($goods_list)
    {
        foreach ($goods_list as $value)
        {
            if ($value['is_real'])
            {
                $exist_real_goods++;
            }
        }
    }

    /* 取得订单操作记录 */
    $act_list = array();
    $sql = "SELECT * FROM " . $ecs->table('order_action') . " WHERE order_id = '" . $delivery_order['order_id'] . "' AND action_place = 1 ORDER BY log_time DESC,action_id DESC";
    $res = $db->query($sql);
    while ($row = $db->fetchRow($res))
    {
        $row['order_status']    = $_LANG['os'][$row['order_status']];
        $row['pay_status']      = $_LANG['ps'][$row['pay_status']];
        $row['shipping_status'] = ($row['shipping_status'] == SS_SHIPPED_ING) ? $_LANG['ss_admin'][SS_SHIPPED_ING] : $_LANG['ss'][$row['shipping_status']];
        $row['action_time']     = local_date($_CFG['time_format'], $row['log_time']);
        $act_list[] = $row;
    }
    $smarty->assign('action_list', $act_list);

    /* 模板赋值 */
    $smarty->assign('delivery_order', $delivery_order);
    $smarty->assign('exist_real_goods', $exist_real_goods);
    $smarty->assign('goods_list', $goods_list);
    $smarty->assign('delivery_id', $delivery_id); // 发货单id

    /* 显示模板 */
    $smarty->assign('ur_here', $_LANG['delivery_operate'] . $_LANG['detail']);
    $smarty->assign('action_link', array('href' => 'order.php?act=delivery_list&' . list_link_postfix(), 'text' => $_LANG['09_delivery_order']));
    $smarty->assign('action_act', ($delivery_order['status'] == 2) ? 'delivery_ship' : 'delivery_cancel_ship');
    assign_query_info();
    $smarty->display('delivery_info.htm');
    exit; //
}

/*------------------------------------------------------ */
//-- 发货单发货确认
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'delivery_ship')
{
    /* 检查权限 */
    admin_priv('delivery_view');

    /* 定义当前时间 */
    define('GMTIME_UTC', gmtime()); // 获取 UTC 时间戳

    /* 取得参数 */
    $delivery   = array();
    $order_id   = intval(trim($_REQUEST['order_id']));        // 订单id
    $delivery_id   = intval(trim($_REQUEST['delivery_id']));        // 发货单id
    $delivery['invoice_no'] = isset($_REQUEST['invoice_no']) ? trim($_REQUEST['invoice_no']) : '';
    $delivery['invoice_no'] = str_replace(' ', '', $delivery['invoice_no']);
    
    $action_note    = isset($_REQUEST['action_note']) ? trim($_REQUEST['action_note']) : '';

    /* 根据发货单id查询发货单信息 */
    if (!empty($delivery_id))
    {
        $delivery_order = delivery_order_info($delivery_id);
    }
    else
    {
        die('order does not exist');
    }

    /* 查询订单信息 */
    $order = order_info($order_id);
	
    /* 检查此单发货商品库存缺货情况 */
    $virtual_goods = array();
    $delivery_stock_sql = "SELECT DG.goods_id, DG.is_real, DG.product_id, SUM(DG.send_number) AS sums,P.product_number as p_number,
    IF(DG.product_id > 0, P.product_number, G.goods_number) AS storage, P.goods_attr, G.goods_name, DG.send_number
        FROM " . $GLOBALS['ecs']->table('delivery_goods') . " AS DG, " . $GLOBALS['ecs']->table('goods') . " AS G, " . $GLOBALS['ecs']->table('products') . " AS P
        WHERE DG.goods_id = G.goods_id
        AND DG.delivery_id = '$delivery_id'
        AND DG.product_id = P.product_id 
        GROUP BY DG.product_id ";
    
    $delivery_stock_result = $GLOBALS['db']->getAll($delivery_stock_sql);

    /* 如果商品存在规格就查询规格，如果不存在规格按商品库存查询 */
    if(!empty($delivery_stock_result))
    {
        foreach ($delivery_stock_result as $value)
        {
        	
            /*if ($value['p_number']>0 &&(($value['sums']) > $value['storage'] || $value['storage'] <= 0) && (($_CFG['use_storage'] == '1'  && $_CFG['stock_dec_time'] == SDT_SHIP) || ($_CFG['use_storage'] == '0' && $value['is_real'] == 0)))
            {
                // 操作失败
                $links[] = array('text' => $_LANG['order_info'], 'href' => 'order.php?act=delivery_info&delivery_id=' . $delivery_id);
                sys_msg(sprintf($_LANG['act_good_vacancy'], $value['goods_name']), 1, $links);
                break;
            }*/
            /*if($value['p_number'] == 0)
            {
            	// 操作失败
                $links[] = array('text' => $_LANG['order_info'], 'href' => 'order.php?act=delivery_info&delivery_id=' . $delivery_id);
                sys_msg(sprintf($_LANG['act_good_vacancy'], $value['goods_name']), 1, $links);
                break;
            }else 
            {
            	
            }*/
            
            /* 虚拟商品列表 virtual_card*/
            if ($value['is_real'] == 0)
            {
                $virtual_goods[] = array(
                               'goods_id' => $value['goods_id'],
                               'goods_name' => $value['goods_name'],
                               'num' => $value['send_number']
                               );
            }
        }
    }
    else
    {
        $delivery_stock_sql = "SELECT DG.goods_id, DG.is_real, SUM(DG.send_number) AS sums, G.goods_number, G.goods_name, DG.send_number
        FROM " . $GLOBALS['ecs']->table('delivery_goods') . " AS DG, " . $GLOBALS['ecs']->table('goods') . " AS G
        WHERE DG.goods_id = G.goods_id
        AND DG.delivery_id = '$delivery_id'
        GROUP BY DG.goods_id ";
        $delivery_stock_result = $GLOBALS['db']->getAll($delivery_stock_sql);
        foreach ($delivery_stock_result as $value)
        {
            /*if (($value['sums'] > $value['goods_number'] || $value['goods_number'] <= 0) && (($_CFG['use_storage'] == '1'  && $_CFG['stock_dec_time'] == SDT_SHIP) || ($_CFG['use_storage'] == '0' && $value['is_real'] == 0)))
            {
                // 操作失败
                $links[] = array('text' => $_LANG['order_info'], 'href' => 'order.php?act=delivery_info&delivery_id=' . $delivery_id);
                sys_msg(sprintf($_LANG['act_good_vacancy'], $value['goods_name']), 1, $links);
                break;
            }*/

            /* 虚拟商品列表 virtual_card*/
            if ($value['is_real'] == 0)
            {
                $virtual_goods[] = array(
                               'goods_id' => $value['goods_id'],
                               'goods_name' => $value['goods_name'],
                               'num' => $value['send_number']
                               );
            }
        }
    }

    /* 发货 */
    /* 处理虚拟卡 商品（虚货） */
    if (is_array($virtual_goods) && count($virtual_goods) > 0)
    {
        foreach ($virtual_goods as $virtual_value)
        {
            virtual_card_shipping($virtual_value,$order['order_sn'], $msg, 'split');
        }
    }

    /* 如果使用库存，且发货时减库存，则修改库存 */
    if (/*$_CFG['use_storage'] == '1' && $_CFG['stock_dec_time'] == SDT_SHIP*/ 1==1)
    {

        foreach ($delivery_stock_result as $value)
        {

            /* 商品（实货）、超级礼包（实货） */
            if ($value['is_real'] != 0)
            {
                //（货品）
                if (!empty($value['product_id']))
                {
                    $minus_stock_sql = "UPDATE " . $GLOBALS['ecs']->table('products') . "
                                        SET product_number = product_number - " . $value['sums'] . "
                                        WHERE product_id = " . $value['product_id'];
                    $GLOBALS['db']->query($minus_stock_sql, 'SILENT');

                    //$attr = str_replace('|',',',$value['goods_attr']);
					//$sql = "select costprice from ".$GLOBALS['ecs']->table('products')." where goods_id = ".$value['goods_id']." and areaid = ".$order['areaid']." and goods_attr = ".$value['goods_attr'];
					//$costprice = $GLOBALS['db']->getOne($sql);
					
                }else{
					//$attr = '';
					//$sql = "select costprice from ".$GLOBALS['ecs']->table('products')." where goods_id = ".$value['goods_id']." and areaid = ".$order['areaid']." and goods_attr = ''";
					//$costprice = $GLOBALS['db']->getOne($sql);
				}
				//更新订单商品中进货价
				//$sql = "UPDATE " . $GLOBALS['ecs']->table('order_goods') . " SET cost_price = " . $costprice . " WHERE order_id = " . $order_id." and goods_id = ".$value['goods_id']." and goods_attr_id = ".$attr;
				//$GLOBALS['db']->query($sql);

                $minus_stock_sql = "UPDATE " . $GLOBALS['ecs']->table('goods') . "
                                    SET goods_number = goods_number - " . $value['sums'] . "
                                    WHERE goods_id = " . $value['goods_id'];

                $GLOBALS['db']->query($minus_stock_sql, 'SILENT');
            }
        }
    }
    //TW髮貨
    if($order['cart_rate'] == 7){

        $sSend_Info = array(
            'GoodsAmount' => $order['total_fee'],
            'GoodsName' => $order['order_sn'],
            'ReceiverName' => $order['consignee'],
            'ReceiverPhone' => empty($order['mobile']) ? '':$order['mobile'],
            'ReceiverCellPhone' => empty($order['tel']) ? '':$order['tel'],
            'ReceiverEmail' => $order['email'],
            'TradeDesc' =>'',
            'Remark' =>'',
            'ReceiverStoreID' =>$order['ReceiverStoreID']
        );

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'http://www.icmarts.com/api/shipping.php');
        curl_setopt($ch, CURLOPT_HEADER, FALSE);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($ch, CURLOPT_POST, TRUE);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $sSend_Info);
        $rs = curl_exec($ch);
        curl_close($ch);
    }
    else {
        //其它髮貨
        /* 修改发货单信息 */
        $invoice_no = str_replace(',', '<br>', $delivery['invoice_no']);
        $invoice_no = trim($invoice_no, '<br>');
        $_delivery['invoice_no'] = $invoice_no;
        $_delivery['status'] = 0; // 0，为已发货
        $query = $db->autoExecute($ecs->table('delivery_order'), $_delivery, 'UPDATE', "delivery_id = $delivery_id", 'SILENT');
        if (!$query) {
            /* 操作失败 */
            $links[] = array('text' => $_LANG['delivery_sn'] . $_LANG['detail'], 'href' => 'order.php?act=delivery_info&delivery_id=' . $delivery_id);
            sys_msg($_LANG['act_false'], 1, $links);
        }
    }
    /* 标记订单为已确认 “已发货” */
    /* 更新发货时间 */
    $order_finish = get_all_delivery_finish($order_id);
    $shipping_status = ($order_finish == 1) ? SS_SHIPPED : SS_SHIPPED_PART;
    $arr['order_status']        = OS_CONFIRMED;
    $arr['shipping_status']     = $shipping_status;
    $arr['shipping_time']       = GMTIME_UTC; // 发货时间
    $arr['invoice_no']          = trim($order['invoice_no'] . '<br>' . $invoice_no, '<br>');
    update_order($order_id, $arr);

    /* 发货单发货记录log */
    order_action($order['order_sn'], OS_CONFIRMED, $shipping_status, $order['pay_status'], $action_note, null, 1);

    /* 如果当前订单已经全部发货 */
    if ($order_finish)
    {
        /* 如果订单用户不为空，计算积分，并发给用户；发现金卷 */
        if ($order['user_id'] > 0)
        {
            /* 取得用户信息 */
            $user = user_info($order['user_id']);

            /* 计算并发放积分 */
            $integral = integral_to_give($order);

            log_account_change($order['user_id'], 0, 0, intval($integral['rank_points']), intval($integral['custom_points']), sprintf($_LANG['order_gift_integral'], $order['order_sn']));

            /* 发放现金卷 */
            send_order_bonus($order_id);

            if(!empty($user['rank_vip'])){
                $user['user_rank'] = 2;
            }

            $sql = "select dl_pd from ".$GLOBALS['ecs']->table('user_rank')." where rank_id = ".$user['user_rank'];
            $dl_pd = $GLOBALS['db']->getOne($sql);

            $sql="select * from ".$GLOBALS['ecs']->table('shop_config')." where user_rankid =".$user['user_rank'];
            $co = $GLOBALS['db']->getRow($sql);
            $affiliate = unserialize($GLOBALS['_CFG'][$co['code']]); // 配置
            
            //VIP 用户回赠 long
            if( empty($order['is_separate']) && $affiliate['on']==1 && empty($dl_pd)){

                $order_mey = $order['goods_amount'] - $order['discount'];
                //查詢供貨商不參與分成 的總金額 long

                $sql = "select o.goods_id,o.goods_price,o.goods_number from ".$GLOBALS['ecs']->table('order_goods')." as o, ".$GLOBALS['ecs']->table('suppliers')." as s where o.suppliers_id = s.suppliers_id and ".
                    "o.extension_code is null and s.cy_vip = 0 and o.order_id = $order_id";
                $res = $db->getAll($sql);
                foreach($res as $v){
                    $order_mey = $order_mey - ($v['goods_price'] * $v['goods_number']);
                }

                $separate_by = $affiliate['config']['separate_by'];

                $affiliate['config']['zi_register_all'] = (float)$affiliate['config']['zi_register_all'];
                if ($affiliate['config']['zi_register_all'])
                {
                    $affiliate['config']['zi_register_all'] /= 100;
                }
                $use_money = round($affiliate['config']['zi_register_all'] * $order_mey,2);

                $info = sprintf($_LANG['separate_info'], $order['order_sn'],$use_money, 0);
                log_account_change($user['user_id'], $use_money, 0, 0, 0, $info);
                write_affiliate_log($order_id, $user['user_id'], $user['user_name'], $use_money, 0,$separate_by, '用戶等級ID:'.$user['user_rank'].'(订单分成)');
            }
            
			 
			
            //代理分成
            $parent_id = $user['parent_id'];
            $parent_user_id = $order['user_id'];
            $first_parent = 1;
            $syj_zk = array();
            $sql = "select r.* from ".$GLOBALS['ecs']->table('user_rank')." as r,".$ecs->table('users')." as u where r.rank_id =u.user_rank and u.user_id=".$order['user_id'];
            $userr = $GLOBALS['db']->getRow($sql);

            $dl_price = 0;//代理商品总价
            $fdl_price = 0;//非代理商品总价
            //代理分成new
            $time = gmtime();
            while ($parent_id>0)//循环所有上一级推荐人
            {

                $sql = "SELECT parent_id FROM " . $ecs->table('users') . " WHERE user_id=" . $parent_user_id;
                $parent_id = $db->getOne($sql);
                if ($parent_id == 0) {

                    break;//没有上一级跳出循环
                }

                $dl_user = user_info($parent_id);

                $parent_user_id = $parent_id;
                $sql = "select r.* from " . $GLOBALS['ecs']->table('user_rank') . " as r," . $ecs->table('users') . " as u where r.rank_id =u.user_rank and u.user_id=" . $parent_id; //上一级代理信息
                $dl_pd = $GLOBALS['db']->getRow($sql);//查询代理等级所有信息
                $dl_rank[$first_parent] = $dl_pd['rank_id'];//把代理等级存起数组用于代理与代理间同级返利判断
                $syj_zk[$first_parent] = $dl_pd['dl_discount'];//把代理折扣存起数组用于代理与代理间相减获取返利点
                if ($dl_pd['dl_pd'] == 1)//上一级是代理
                {

                    $sql = "select o.goods_id,o.goods_price,o.goods_number,g.dl_goods from " . $GLOBALS['ecs']->table('order_goods') . " as o, " . $GLOBALS['ecs']->table('goods') . " as g  "
                        . "  where  g.goods_id=o.goods_id    " .//非代理商品
                        "and  (o.extension_code is null or o.extension_code='')   and o.order_id = $order_id";
                    $res = $db->getAll($sql);
                    $dl_totalprice = 0;
                    $fdl_tptalprice = 0;
                    foreach ($res as $key => $value) {
                        $sql = " SELECT price FROM " . $ecs->table('price_area') .
                            " WHERE hd_id=" . $dl_pd['rank_id'] . " and price_type='user_price' and areaid=0 and areaid_rate=" . $order['cart_rate'] . " and goods_id=" . $value['goods_id'];
                        $rank_price = $db->getOne($sql);

                        if ($value['dl_goods'] == 1)//代理商品
                        {
                            $sql = " SELECT price FROM " . $ecs->table('price_area') .
                                " WHERE hd_id=" . $dl_pd['rank_id'] . " and price_type='user_price' and areaid=0 and areaid_rate=4 and goods_id=" . $value['goods_id'];
                            $rank_price = $db->getOne($sql);
                            if ($rank_price == -1)//按折扣来计算会员等级价格
                            {
                                $sql = " SELECT price FROM " . $ecs->table('price_area') . " WHERE price_type='shop_price'and areaid=0 and areaid_rate=4 and goods_id=" . $value['goods_id'];
                                $rank_price = $db->getOne($sql) * $dl_pd['dl_discount'] / 100;
                            }
                            if ($first_parent == 1) {
                                $fen_goodsprice = ($value['goods_price'] * $value['goods_number']) - ($rank_price * $value['goods_number']);//实收价减会员等级价 与三石同步
                                if ($fen_goodsprice > 0) {
                                    $dl_totalprice = $dl_totalprice + $fen_goodsprice;
                                }

                                $dl_price = $value['goods_price'] * $value['goods_number'];

                            } else {
                                if ($dl_rank[$first_parent - 1] == $dl_pd['rank_id']) { //同级返利
                                    $zk = $dl_pd['tj_fl'];
                                } else {
                                    $zk = $syj_zk[$first_parent - 1] - $dl_pd['dl_discount'];
                                    if ($zk < 0) {
                                        $parent_id =0; //终止循环;
                                        break;//上下级代理等级折扣差小于0，中断继续分成跳出循环
                                    }
                                }
                                $dl_totalprice += $value['goods_price'] * $value['goods_number'] * $zk / 100;
                                //var_dump($zk);
                            }
                            //还需要继续给上一级分成   注意同级分成部分。  $first_parent  1的时候是第一级分成

                        } else //非代理商品
                        {
                            if ($first_parent == 1) {
                                if ($rank_price == -1)//按折扣来计算会员等级价格
                                {
                                    $sql = " SELECT price FROM " . $ecs->table('price_area') . " WHERE price_type='shop_price'and areaid=0 and areaid_rate=" . $order['cart_rate'] . " and goods_id=" . $value['goods_id'];
                                    $rank_price = $db->getOne($sql) * $dl_pd['discount'] / 100;

                                }
                                $fen_goodsprice = ($value['goods_price'] * $value['goods_number']) - ($rank_price * $value['goods_number']);//实收价减会员等级价   与三石同步

                                if ($fen_goodsprice > 0) {
                                    $fdl_tptalprice = $fdl_tptalprice + $fen_goodsprice;
                                }

                                $fdl_price = $value['goods_price'] * $value['goods_number'];
                            } else {
                                $fdl_tptalprice = 0;
                            }
                        }
                    }


                    if (!empty($dl_totalprice)) {
                        if ($userr['dl_pd'] > 0) {
                            $huobi = 2;
                        } else {
                            $sql = "select currency_id from " . $GLOBALS['ecs']->table('area_exchange_rate') . " where area_exchange_rate_id=" . $order['cart_rate'];
                            $huobi = $GLOBALS['db']->getOne($sql);
                        }

                        $sql = "INSERT INTO " . $GLOBALS['ecs']->table('dlfc_log') . "( order_id, time, user_id, user_name, money, separate_type,source_c,is_done,fa_time,huobi,change_type,order_number)" .
                            " VALUES ( '$order_id','$time', '" . $dl_user['user_id'] . "', '" . $dl_user['user_name'] . "',  '$dl_totalprice',0,'online',0,0,'$huobi',0,'" . $order['order_sn'] . "')";
                        //var_dump($sql);
                        $GLOBALS['db']->query($sql);
                    }

                    if (!empty($fdl_tptalprice)) {
                        $sql = "select currency_id from " . $GLOBALS['ecs']->table('area_exchange_rate') . " where area_exchange_rate_id=" . $order['cart_rate'];
                        $huobi = $GLOBALS['db']->getOne($sql);

                        $sql = "INSERT INTO " . $GLOBALS['ecs']->table('dlfc_log') . "( order_id, time, user_id, user_name, money, separate_type,source_c,is_done,fa_time,huobi,change_type,order_number)" .
                            " VALUES ( '$order_id','$time', '" . $dl_user['user_id'] . "', '" . $dl_user['user_name'] . "',  '$fdl_tptalprice',0,'online',0,0,'$huobi',0,'" . $order['order_sn'] . "')";
                        $GLOBALS['db']->query($sql);
                    }


                } else {
                    break;//上一级不是代理，中断继续分成跳出循环
                }
                $first_parent = $first_parent + 1;

            }

            //如果是代理自己下的单还需要回赠

            if($userr['dl_pd'] >0){
                if(!empty($userr['fl_sz'])){
                    if(!empty($fdl_price)){
                        $sql = "select currency_id from ".$GLOBALS['ecs']->table('area_exchange_rate')." where area_exchange_rate_id=".$order['cart_rate'];
                        $huobi=$GLOBALS['db']->getOne($sql);
                        $p = $fdl_price*$userr['fl_sz']/100;

                        $sql = "INSERT INTO " . $GLOBALS['ecs']->table('dlfc_log') . "( order_id, time, user_id, user_name, money, separate_type,source_c,is_done,fa_time,huobi,change_type,order_number)" .
                            " VALUES ( '$order_id','$time', '" . $user['user_id'] . "', '" . $user['user_name'] . "',  '$p',0,'online',0,0,'$huobi',1,'" . $order['order_sn'] . "')";
                        $GLOBALS['db']->query($sql);
                    }
                    if(!empty($dl_price)){
                        $p = $dl_price*$userr['fl_sz']/100;
                        $huobi=2;

                        $sql = "INSERT INTO " . $GLOBALS['ecs']->table('dlfc_log') . "( order_id, time, user_id, user_name, money, separate_type,source_c,is_done,fa_time,huobi,change_type,order_number)" .
                            " VALUES ( '$order_id','$time', '" . $user['user_id'] . "', '" . $user['user_name'] . "',  '$p',0,'online',0,0,'$huobi',1,'" . $order['order_sn'] . "')";
                        $GLOBALS['db']->query($sql);
                    }
                }

            }
        }

        /* 发送邮件 */
        $cfg = 1;
        if ($cfg == '1')
        {
            $order['invoice_no'] = $invoice_no;
            $tpl = get_mail_template('deliver_notice');
            $smarty->assign('order', $order);
            $smarty->assign('send_time', local_date($_CFG['time_format']));
            $smarty->assign('shop_name', $_CFG['shop_name']);
            $smarty->assign('send_date', local_date($_CFG['date_format']));
            $smarty->assign('sent_date', local_date($_CFG['date_format']));
            $smarty->assign('confirm_url', $ecs->url() . 'receive.php?id=' . $order['order_id'] . '&con=' . rawurlencode($order['consignee']));
            $smarty->assign('send_msg_url',$ecs->url() . 'user.php?act=message_list&order_id=' . $order['order_id']);
            $content = $smarty->fetch('str:' . $tpl['template_content']);
            if (!send_mail($order['consignee'], $order['email'], $tpl['template_subject'], $content, $tpl['is_html'],false,$order['cart_rate']))
            {
                $msg = $_LANG['send_mail_fail'];
            }
        }

        /* 如果需要，发短信 */
        if ($GLOBALS['_CFG']['sms_order_shipped'] == '1' && $order['mobile'] != '')
        {
            include_once('../includes/cls_sms.php');
            $sms = new sms();
            $sms->send($order['mobile'], sprintf($GLOBALS['_LANG']['order_shipped_sms'], $order['order_sn'],
                local_date($GLOBALS['_LANG']['sms_time_format']), $GLOBALS['_CFG']['shop_name']), 0);
        }


    }

    /* 清除缓存 */
    clear_cache_files();

    /* 操作成功 */
    $links[] = array('text' => $_LANG['09_delivery_order'], 'href' => 'order.php?act=delivery_list');
    $links[] = array('text' => $_LANG['delivery_sn'] . $_LANG['detail'], 'href' => 'order.php?act=delivery_info&delivery_id=' . $delivery_id);
    sys_msg($_LANG['act_ok'], 0, $links);
}

/*------------------------------------------------------ */

//-- 发货单取消发货
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'delivery_cancel_ship')
{
    /* 检查权限 */
    admin_priv('delivery_view');

    /* 取得参数 */
    $delivery = '';
    $order_id   = intval(trim($_REQUEST['order_id']));        // 订单id
    $delivery_id   = intval(trim($_REQUEST['delivery_id']));        // 发货单id
    $delivery['invoice_no'] = isset($_REQUEST['invoice_no']) ? trim($_REQUEST['invoice_no']) : '';
    $action_note = isset($_REQUEST['action_note']) ? trim($_REQUEST['action_note']) : '';

    /* 根据发货单id查询发货单信息 */
    if (!empty($delivery_id))
    {
        $delivery_order = delivery_order_info($delivery_id);
    }
    else
    {
        die('order does not exist');
    }

    /* 查询订单信息 */
    $order = order_info($order_id);

    /* 取消当前发货单物流单号 */
    $_delivery['invoice_no'] = '';
    $_delivery['status'] = 2;
    $query = $db->autoExecute($ecs->table('delivery_order'), $_delivery, 'UPDATE', "delivery_id = $delivery_id", 'SILENT');
    if (!$query)
    {
        /* 操作失败 */
        $links[] = array('text' => $_LANG['delivery_sn'] . $_LANG['detail'], 'href' => 'order.php?act=delivery_info&delivery_id=' . $delivery_id);
        sys_msg($_LANG['act_false'], 1, $links);
        exit;
    }

    /* 修改定单发货单号 */
    $invoice_no_order = explode('<br>', $order['invoice_no']);
    $invoice_no_delivery = explode('<br>', $delivery_order['invoice_no']);
    foreach ($invoice_no_order as $key => $value)
    {
        $delivery_key = array_search($value, $invoice_no_delivery);
        if ($delivery_key !== false)
        {
            unset($invoice_no_order[$key], $invoice_no_delivery[$delivery_key]);
            if (count($invoice_no_delivery) == 0)
            {
                break;
            }
        }
    }
    $_order['invoice_no'] = implode('<br>', $invoice_no_order);

    /* 更新配送状态 */
    $order_finish = get_all_delivery_finish($order_id);
    $shipping_status = ($order_finish == -1) ? SS_SHIPPED_PART : SS_SHIPPED_ING;
    $arr['shipping_status']     = $shipping_status;
    if ($shipping_status == SS_SHIPPED_ING)
    {
        $arr['shipping_time']   = ''; // 发货时间
    }
    $arr['invoice_no']          = $_order['invoice_no'];
    update_order($order_id, $arr);

    /* 发货单取消发货记录log */
    order_action($order['order_sn'], $order['order_status'], $shipping_status, $order['pay_status'], $action_note, null, 1);

    /* 如果使用库存，则增加库存 */
    if ($_CFG['use_storage'] == '1' && $_CFG['stock_dec_time'] == SDT_SHIP)
    {
        // 检查此单发货商品数量
        $virtual_goods = array();
        $delivery_stock_sql = "SELECT DG.goods_id, DG.product_id, DG.is_real, SUM(DG.send_number) AS sums
            FROM " . $GLOBALS['ecs']->table('delivery_goods') . " AS DG
            WHERE DG.delivery_id = '$delivery_id'
            GROUP BY DG.goods_id ";
        $delivery_stock_result = $GLOBALS['db']->getAll($delivery_stock_sql);
        foreach ($delivery_stock_result as $key => $value)
        {
            /* 虚拟商品 */
            if ($value['is_real'] == 0)
            {
                continue;
            }

            //（货品）
            if (!empty($value['product_id']))
            {
                $minus_stock_sql = "UPDATE " . $GLOBALS['ecs']->table('products') . "
                                    SET product_number = product_number + " . $value['sums'] . "
                                    WHERE product_id = " . $value['product_id'];
                $GLOBALS['db']->query($minus_stock_sql, 'SILENT');
            }

            $minus_stock_sql = "UPDATE " . $GLOBALS['ecs']->table('goods') . "
                                SET goods_number = goods_number + " . $value['sums'] . "
                                WHERE goods_id = " . $value['goods_id'];
            $GLOBALS['db']->query($minus_stock_sql, 'SILENT');
        }
    }

    /* 发货单全退回时，退回其它 */
    if ($order['order_status'] == SS_SHIPPED_ING)
    {
        /* 如果订单用户不为空，计算积分，并退回 */
        if ($order['user_id'] > 0)
        {
            /* 取得用户信息 */
            $user = user_info($order['user_id']);

            /* 计算并退回积分 */
            $integral = integral_to_give($order);
            log_account_change($order['user_id'], 0, 0, (-1) * intval($integral['rank_points']), (-1) * intval($integral['custom_points']), sprintf($_LANG['return_order_gift_integral'], $order['order_sn']));

            /* todo 计算并退回现金卷 */
            return_order_bonus($order_id);
        }
    }

    /* 清除缓存 */
    clear_cache_files();

    /* 操作成功 */
    $links[] = array('text' => $_LANG['delivery_sn'] . $_LANG['detail'], 'href' => 'order.php?act=delivery_info&delivery_id=' . $delivery_id);
    sys_msg($_LANG['act_ok'], 0, $links);
}

/*------------------------------------------------------ */
//-- 退货单列表
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'back_list')
{
    /* 检查权限 */
    admin_priv('back_view');

    /* 查询 */
    $result = back_list();

    /* 模板赋值 */
    $smarty->assign('ur_here', $_LANG['10_back_order']);

    $smarty->assign('os_unconfirmed',   OS_UNCONFIRMED);
    $smarty->assign('cs_await_pay',     CS_AWAIT_PAY);
    $smarty->assign('cs_await_ship',    CS_AWAIT_SHIP);
    $smarty->assign('full_page',        1);

    $smarty->assign('back_list',   $result['back']);
    $smarty->assign('filter',       $result['filter']);
    $smarty->assign('record_count', $result['record_count']);
    $smarty->assign('page_count',   $result['page_count']);
    $smarty->assign('sort_update_time', '<img src="images/sort_desc.gif">');

    /* 显示模板 */
    assign_query_info();
    $smarty->display('back_list.htm');
}

/*------------------------------------------------------ */
//-- 搜索、排序、分页
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'back_query')
{
    /* 检查权限 */
    admin_priv('back_view');

    $result = back_list();

    $smarty->assign('back_list',   $result['back']);
    $smarty->assign('filter',       $result['filter']);
    $smarty->assign('record_count', $result['record_count']);
    $smarty->assign('page_count',   $result['page_count']);

    $sort_flag = sort_flag($result['filter']);
    $smarty->assign($sort_flag['tag'], $sort_flag['img']);
    make_json_result($smarty->fetch('back_list.htm'), '', array('filter' => $result['filter'], 'page_count' => $result['page_count']));
}

/*------------------------------------------------------ */
//-- 退货单详细
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'back_info')
{
    /* 检查权限 */
    admin_priv('back_view');

    $back_id = intval(trim($_REQUEST['back_id']));

    /* 根据发货单id查询发货单信息 */
    if (!empty($back_id))
    {
        $back_order = back_order_info($back_id);
    }
    else
    {
        die('order does not exist');
    }

    /* 如果管理员属于某个办事处，检查该订单是否也属于这个办事处 */
    $sql = "SELECT agency_id FROM " . $ecs->table('admin_user') . " WHERE user_id = '$_SESSION[admin_id]'";
    $agency_id = $db->getOne($sql);
    if ($agency_id > 0)
    {
        if ($back_order['agency_id'] != $agency_id)
        {
            sys_msg($_LANG['priv_error']);
        }

        /* 取当前办事处信息*/
        $sql = "SELECT agency_name FROM " . $ecs->table('agency') . " WHERE agency_id = '$agency_id' LIMIT 0, 1";
        $agency_name = $db->getOne($sql);
        $back_order['agency_name'] = $agency_name;
    }

    /* 取得用户名 */
    if ($back_order['user_id'] > 0)
    {
        $user = user_info($back_order['user_id']);
        if (!empty($user))
        {
            $back_order['user_name'] = $user['user_name'];
        }
    }

    /* 取得区域名 */
    $sql = "SELECT concat(IFNULL(c.region_name, ''), '  ', IFNULL(p.region_name, ''), " .
                "'  ', IFNULL(t.region_name, ''), '  ', IFNULL(d.region_name, '')) AS region " .
            "FROM " . $ecs->table('order_info') . " AS o " .
                "LEFT JOIN " . $ecs->table('region') . " AS c ON o.country = c.region_id " .
                "LEFT JOIN " . $ecs->table('region') . " AS p ON o.province = p.region_id " .
                "LEFT JOIN " . $ecs->table('region') . " AS t ON o.city = t.region_id " .
                "LEFT JOIN " . $ecs->table('region') . " AS d ON o.district = d.region_id " .
            "WHERE o.order_id = '" . $back_order['order_id'] . "'";
    $back_order['region'] = $db->getOne($sql);

    /* 是否保价 */
    $order['insure_yn'] = empty($order['insure_fee']) ? 0 : 1;

    /* 取得发货单商品 */
    $goods_sql = "SELECT *
                  FROM " . $ecs->table('back_goods') . "
                  WHERE back_id = " . $back_order['back_id'];
    $goods_list = $GLOBALS['db']->getAll($goods_sql);

    /* 是否存在实体商品 */
    $exist_real_goods = 0;
    if ($goods_list)
    {
        foreach ($goods_list as $value)
        {
            if ($value['is_real'])
            {
                $exist_real_goods++;
            }
        }
    }

    /* 模板赋值 */
    $smarty->assign('back_order', $back_order);
    $smarty->assign('exist_real_goods', $exist_real_goods);
    $smarty->assign('goods_list', $goods_list);
    $smarty->assign('back_id', $back_id); // 发货单id

    /* 显示模板 */
    $smarty->assign('ur_here', $_LANG['back_operate'] . $_LANG['detail']);
    $smarty->assign('action_link', array('href' => 'order.php?act=back_list&' . list_link_postfix(), 'text' => $_LANG['10_back_order']));
    assign_query_info();
    $smarty->display('back_info.htm');
    exit; //
}

/*------------------------------------------------------ */
//-- 修改订单（处理提交）
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'step_post')
{
	
    /* 检查权限 */
   	 admin_priv('order_edit');
	
    /* 取得参数 step */
    $step_list = array('user', 'edit_goods', 'add_goods', 'goods', 'consignee', 'shipping', 'payment', 'other', 'money', 'invoice');
    $step = isset($_REQUEST['step']) && in_array($_REQUEST['step'], $step_list) ? $_REQUEST['step'] : 'user';

    /* 取得参数 order_id */
    $order_id = isset($_REQUEST['order_id']) ? intval($_REQUEST['order_id']) : 0;
    if ($order_id > 0)
    {
        $old_order = order_info($order_id);
    }

    /* 取得参数 step_act 添加还是编辑 */
    $step_act = isset($_REQUEST['step_act']) ? $_REQUEST['step_act'] : 'add';
  
   
    /* 插入订单信息 */
    if ('user' == $step)
    {
    	
    	
        /* 取得参数：user_id */
        $user_id = ($_POST['anonymous'] == 1) ? 0 : intval($_POST['user']);
		$_SESSION['test'] = 1;
		
        /* 插入新订单，状态为无效 */
        $order = array(
            'user_id'           => $user_id,
            'add_time'          => gmtime(),
            'order_status'      => OS_INVALID,
            'shipping_status'   => SS_UNSHIPPED,
            'pay_status'        => PS_UNPAYED,
            'from_ad'           => 0,
        	'areaid'            =>$_POST['areaid'],
            'referer'           => $_LANG['admin']
        );

        do
        {
            $order['order_sn'] = get_order_sn();
            if ($db->autoExecute($ecs->table('order_info'), $order, 'INSERT', '', 'SILENT'))
            {
                break;
            }
            else
            {
                if ($db->errno() != 1062)
                {
                    die($db->error());
                }
            }
        }
        while (true); // 防止订单号重复

        $order_id = $db->insert_id();

        /* todo 记录日志 */
        admin_log($order['order_sn'], 'add', 'order');

        /* 插入 pay_log */
        $sql = 'INSERT INTO ' . $ecs->table('pay_log') . " (order_id, order_amount, order_type, is_paid)" .
                " VALUES ('$order_id', 0, '" . PAY_ORDER . "', 0)";
        $db->query($sql);

        /* 下一步 */
        ecs_header("Location: order.php?act=" . $step_act . "&order_id=" . $order_id ."&d_areaid=".$_POST['areaid']. "&step=goods\n");
        exit;
    }
    /* 编辑商品信息 */
    elseif ('edit_goods' == $step)
    {
    	
    	
    	
    	$sql_user = "select b.user_id,b.user_rank,b.rank_points from ".$ecs->table('users')." as b  left join ".$ecs->table('order_info')." as a on b.user_id=a.user_id where a.order_id=".$_GET['order_id'];
    	$userrank = $db->getRow($sql_user);
    	$discount = 1;
    	$user_rank = 2;
    	if(!empty($userrank))
    	{
    		/*判断是否是特殊等级，可能后台把特殊会员组更改普通会员组*/
	    	if($userrank['user_rank'] >0&&1<>1)
	    	{
	    		$sql="SELECT special_rank from ".$GLOBALS['ecs']->table('user_rank')."where rank_id='$userrank[user_rank]'";
	    		if($GLOBALS['db']->getOne($sql)==='0' || $GLOBALS['db']->getOne($sql)===null)
	    		{
	    			$sql="update ".$GLOBALS['ecs']->table('users')."set user_rank='2' where user_id='".$userrank['user_id']."'";
	    			$GLOBALS['db']->query($sql);
	    			$userrank['user_rank']=2;
	    		}
	    	}
	    	
	    	/* 取得用户等级和折扣 */
	    	if ($userrank['user_rank'] == 2&&1<>1)
	    	{
	    		// 非特殊等级，根据等级积分计算用户等级（注意：不包括特殊等级）
	    		$sql = 'SELECT rank_id, discount FROM ' . $GLOBALS['ecs']->table('user_rank') . " WHERE special_rank = '0' AND min_points <= " . intval($userrank['rank_points']) . ' AND max_points > ' . intval($userrank['rank_points']);
	    		if ($row = $GLOBALS['db']->getRow($sql))
	    		{
	    			$discount = $row['discount']/ 100.00;
	    			$user_rank  = $row['rank_id'] ;
	    		}
	    		else
	    		{
	    			$discount = 1;
	    			$user_rank  = 2;
	    		}
	    	}
	    	else
	    	{
	    		// 特殊等级
	    		$sql = 'SELECT rank_id, discount FROM ' . $GLOBALS['ecs']->table('user_rank') . " WHERE rank_id = '$userrank[user_rank]'";
	    		if ($row = $GLOBALS['db']->getRow($sql))
	    		{
	    			$discount = $row['discount']/ 100.00;
	    			$user_rank  = $row['rank_id'] ;
	    		}
	    		else
	    		{
	    			$discount = 1;
	    			$user_rank  = 2;
	    		}
	    	}
    	}
    	
    	
        if (isset($_POST['rec_id']))
        {
            foreach ($_POST['rec_id'] AS $key => $rec_id)
            {
              $sql = "SELECT product_id ".
                      'FROM ' . $GLOBALS['ecs']->table('products') .
                      "WHERE goods_id =".$_POST['goods_id'][$key]."  AND areaid=".$_POST['d_areaid']." limit 1";
              
                /* 取得参数 */
              $goods_price_c = floatval($_POST['goods_price'][$key]);
              $goods_number = intval($_POST['goods_number'][$key]);
              $goods_attr = $_POST['goods_attr'][$key];
              $product_id = intval($_POST['product_id'][$key]);
             
              if($product_id)
                {}else 
                {
                	$product_id = $db->getOne($sql);
                }
                
               /*    $sql = "SELECT product_number,product_sn,areaid ".
                          'FROM ' . $GLOBALS['ecs']->table('products') .
                          " WHERE product_id =".$product_id;*/
                
             
            //  $goods_number_all = $db->getRow($sql);
              
              $sqlrate = " SELECT a.AreaExchangeRateId FROM ".$GLOBALS['ecs']->table('order_info')." as o , ".$GLOBALS['ecs']->table('area')." as a WHERE o.order_id='".$order_id."' AND o.areaid=a.areaid";
			  
              $rateid = $GLOBALS['db']->getOne($sqlrate);
              
              //$goods_price = get_final_price_new($_POST['goods_id'][$key], $goods_number, true, 0,$rateid, $goods_number_all['product_sn'],$discount,$user_rank);
            // if($goods_price_c!=$goods_price)
            // {
             	$goods_price = $goods_price_c;
           //  }
          
                /* 修改 */
                $sql = "UPDATE " . $ecs->table('order_goods') .
                        " SET goods_price = '$goods_price', " .
                        "goods_number = '$goods_number', " .
                        "comfirm_goods_number = '$goods_number', " .
                        "goods_attr = '$goods_attr' " .
                        "WHERE rec_id = '$rec_id' LIMIT 1";
                $db->query($sql);
              
            }
            /* 更新商品总金额和订单总金额 */
            $goods_amount = order_amount($order_id);
            update_order($order_id, array('goods_amount' => $goods_amount));
            update_order_amount($order_id);

            /* 更新 pay_log */
            update_pay_log($order_id);

            /* todo 记录日志 */
            $sn = $old_order['order_sn'];
            $new_order = order_info($order_id);
            if ($old_order['total_fee'] != $new_order['total_fee'])
            {
                $sn .= ',' . sprintf($_LANG['order_amount_change'], $old_order['total_fee'], $new_order['total_fee']);
            }
            admin_log($sn, 'edit', 'order');
        }

        /* 跳回订单商品 */
        ecs_header("Location: order.php?act=" . $step_act . "&order_id=" . $order_id . "&step=goods\n");
        exit;
    }
    /* 添加商品 */
    elseif ('add_goods' == $step)
    {
    	$sql_user = "select b.user_id,b.user_rank,b.rank_points,a.areaid from ".$ecs->table('users')." as b  left join ".$ecs->table('order_info')." as a on b.user_id=a.user_id where a.order_id=".$order_id;
    	$userrank = $db->getRow($sql_user);
    	$discount = 1;
    	$user_rank = 2;
    	
    	if(empty($_POST['d_areaid']))
    	{
    		$_POST['d_areaid'] =  $userrank['areaid'];
    	}
    	
    	if(!empty($userrank))
    	{
    		/*判断是否是特殊等级，可能后台把特殊会员组更改普通会员组*/
    		if($userrank['user_rank'] >0&&1<>1)
    		{
    			$sql="SELECT special_rank from ".$GLOBALS['ecs']->table('user_rank')."where rank_id='$userrank[user_rank]'";
    			if($GLOBALS['db']->getOne($sql)==='0' || $GLOBALS['db']->getOne($sql)===null)
    			{
    				$sql="update ".$GLOBALS['ecs']->table('users')."set user_rank='2' where user_id='".$userrank['user_id']."'";
    				$GLOBALS['db']->query($sql);
    				$userrank['user_rank']=2;
    			}
    		}
    	
    		/* 取得用户等级和折扣 */
    		if ($userrank['user_rank'] == 0&&1<>1)
    		{
    			// 非特殊等级，根据等级积分计算用户等级（注意：不包括特殊等级）
    			$sql = 'SELECT rank_id, discount FROM ' . $GLOBALS['ecs']->table('user_rank') . " WHERE special_rank = '0' AND min_points <= " . intval($userrank['rank_points']) . ' AND max_points > ' . intval($userrank['rank_points']);
    			
    			if ($row = $GLOBALS['db']->getRow($sql))
    			{
    				$discount = $row['discount']/ 100.00;
    				$user_rank  = $row['rank_id'] ;
    			}
    			else
    			{
    				$discount = 1;
    				$user_rank  = 2;
    			}
    		}
    		else
    		{
    			// 特殊等级
    			$sql = 'SELECT rank_id, discount FROM ' . $GLOBALS['ecs']->table('user_rank') . " WHERE rank_id = '$userrank[user_rank]'";
    			
    			if ($row = $GLOBALS['db']->getRow($sql))
    			{
    				$discount = $row['discount']/ 100.00;
    				$user_rank  = $row['rank_id'] ;
    			}
    			else
    			{
    				$discount = 1;
    				$user_rank  = 2;
    			}
    		}
    	}
    	
    	$product_sn = '';
        /* 取得参数 */
        $goods_id = intval($_POST['goodslist']);
        $goods_price = $_POST['add_price'] != 'user_input' ? floatval($_POST['add_price']) : floatval($_POST['input_price']);
        $goods_attr = '0';
        for ($i = 0; $i < $_POST['spec_count']; $i++)
        {
            if (is_array($_POST['spec_' . $i]))
            {
                $temp_array = $_POST['spec_' . $i];
                $temp_array_count = count($_POST['spec_' . $i]);
                for ($j = 0; $j < $temp_array_count; $j++)
                {
                    if($temp_array[$j]!==NULL)
                    {
                        $goods_attr .= ',' . $temp_array[$j];
                    }
                }
            }
            else
            {
                if($_POST['spec_' . $i]!==NULL)
                {
                    $goods_attr .= ',' . $_POST['spec_' . $i];
                }
            }
        }
        $goods_number = $_POST['add_number'];
        $attr_list = $goods_attr;

        $goods_attr = explode(',',$goods_attr);
        $k   =   array_search(0,$goods_attr);
        unset($goods_attr[$k]);

        if(!empty($_POST['is_package'])){

            $sql = "select * from ".$GLOBALS['ecs']->table("goods_activity")." where act_id = ".$goods_id;
            $act_info = $GLOBALS['db']->getRow($sql);

            $sql = "select * from ".$GLOBALS['ecs']->table("package_goods")." where package_id = ".$goods_id;
            $act_goods = $GLOBALS['db']->getAll($sql);
            
            /*添加礼包商品*/        
            $act_goods_id = $_POST['goods_id_list'];
            $act_goods_id = explode(',',$act_goods_id);
            array_shift($act_goods_id);

            if($act_goods_id){
                $goods_attr_id_arr = array();
                foreach ($act_goods_id as $key => $val){       

                         $spec_count = $_POST['spec_count_' . $val];
                        
                         $list ='0';
                         for ($i = 0; $i < $spec_count; $i++)
                            {                      
                                if ($_POST['spec_' . $val.'_'.$i] !== NULL)
                                {
                                    $list .= ',' . $_POST['spec_' . $val.'_'.$i];
                                    $goods_attr_id_arr[$val]['list'] =  $list;
                                }                               
                            }  
                }       
            
                $goods_attr_arr = array();
                foreach($goods_attr_id_arr as $key2 => $val2){
                   $attr_list = $val2['list'];
                   $sql = "SELECT attr_value ".'FROM ' . $GLOBALS['ecs']->table('goods_attr') ."WHERE goods_attr_id in($attr_list)";
                   $res = $db->query($sql);

                   $attr_value = array();
                   
                   while ($row = $db->fetchRow($res))
                   {
                       $attr_value[] = $row['attr_value'];
                   }
                   $attr_value = implode(",",$attr_value);

                   $goods_attr_arr[$key2] = $attr_value;
                            
                }
                
                /*获取地区id，要查询订单数据*/
                $sql_area ="SELECT cart_rate FROM " .$GLOBALS['ecs']->table('order_info'). "  where order_id='$order_id'";
                $res_area = $GLOBALS['db']->getRow($sql_area);

                /*获取促销组合的名字*/
                $sql_act ="SELECT * FROM " .$GLOBALS['ecs']->table('goods_activity'). " WHERE act_id='$goods_id'";           
                $res_act = $GLOBALS['db']->getRow($sql_act);
                  
                /*礼包的市场价*/
                $market_price = 0.0;

                foreach($goods_attr_arr as $key3 => $val3){
                    $sql ="SELECT cat_id,goods_id,goods_sn,goods_name,market_price,shop_price,suppliers_id ".'FROM ' . $GLOBALS['ecs']->table('goods') ."WHERE goods_id=".$key3;
                    $res = $GLOBALS['db']->getRow($sql);
       
                    $goods_attr = $goods_attr_arr[$key3];
                    $goods_attr_id = str_replace('0,','',$goods_attr_id_arr[$key3]['list']);
                    /*编号*/
                    $product_attr = str_replace(',','|',$goods_attr_id);
                    $sql_pro = "SELECT product_id ".'FROM ' . $GLOBALS['ecs']->table('products') ." WHERE goods_id =".$key3." AND areaid=".$res_area['cart_rate']." and goods_attr='".$product_attr."'";
                    $res_pro = $GLOBALS['db']->getRow($sql_pro);     
                    $product_id = $res_pro['product_id'];    
                    /*加入数量*/      
                    $goods_number = intval($_POST['add_number']) !== 0 ?  (is_numeric($_POST['add_number']) ? $_POST['add_number'] : 1) : 1;  

                    $market_price = $market_price + $res['market_price'];
                    $sql_insert ="INSERT INTO " . $ecs->table('order_goods') . "SET order_id=".$order_id.",goods_id=".$res['goods_id'].",
                    goods_name='"."(".$res_act['act_name']."熱銷組合)".$res['goods_name']."',goods_sn=".$res['goods_sn'].",goods_number='".$goods_number."' ,comfirm_goods_number='".$goods_number."',market_price=".$res['shop_price'].",
                    goods_price='0.00',goods_attr="."'$goods_attr'".",is_real='1',
                    extension_code='"."package_buy".$goods_id."',
                    goods_attr_id='".$goods_attr_id."',product_id='".$product_id."',suppliers_id=".$res['suppliers_id'].",
                    areaid=".$res_area['cart_rate'].",refund_desc='',refund_num='0',refund_goods='0',tui_num='0'";
                    $db->query($sql_insert);                
                }

                /*礼包的促销价*/
                $goods_price = $_POST['add_price'];

                $sql_act_insert ="INSERT INTO " . $ecs->table('order_goods') . "SET order_id=".$order_id.",goods_id=".$goods_id.",
                    goods_name='".$res_act['act_name']."(熱銷組合)"."',goods_sn='',goods_number='".$goods_number."' ,comfirm_goods_number='".$goods_number."',market_price=".$market_price.",
                    goods_price=". $goods_price.",goods_attr='',is_real='1',
                    extension_code='package_buy',
                    goods_attr_id='',suppliers_id='0',
                    areaid=".$res_area['cart_rate'].",refund_desc='',refund_num='0',refund_goods='0',tui_num='0'";
                $db->query($sql_act_insert); 
            }

            /* 更新商品总金额和订单总金额 */
            update_order($order_id, array('goods_amount' => order_amount($order_id)));

            update_order_amount($order_id);
            /* 更新 pay_log */
            update_pay_log($order_id);

            /* todo 记录日志 */
            $sn = $old_order['order_sn'];
            $new_order = order_info($order_id);
            if ($old_order['total_fee'] != $new_order['total_fee'])
            {
                $sn .= ',' . sprintf($_LANG['order_amount_change'], $old_order['total_fee'], $new_order['total_fee']);
            }
            admin_log($sn, 'edit', 'order');

            /* 跳回订单商品 */
            ecs_header("Location: order.php?act=" . $step_act . "&order_id=" . $order_id . "&step=goods\n");
            exit;
        }
        
        
        if(!empty($_POST['is_activity'])){
 
            $act_id = $_POST['goodslist2'];
            $act_sql = "SELECT * FROM ".$GLOBALS['ecs']->table("favourable_activity")." WHERE act_id='".$act_id."'";
            $act_info = $GLOBALS['db']->getRow($act_sql);
            $act_info['buy'] = unserialize($act_info['buy']);
            
            /*添加优惠活动商品*/        
            $act_goods_id = $_POST['activity_id_list'];
            $act_goods_id = explode(',',$act_goods_id);
            $num = count($act_goods_id);

            if($act_goods_id){

                $goods_attr_id_arr = array();//把属性拼接成如0,21,57,60这样子
                foreach ($act_goods_id as $key => $val){       

                         $spec_count = $_POST['spec_count' . $val];
                        
                         $list ='0';
                         for ($i = 0; $i < $spec_count; $i++){                      
                                if ($_POST['spec_' . $val.'_'.$i] !== NULL){
                                    $list .= ',' . $_POST['spec_' . $val.'_'.$i];
                                    $goods_attr_id_arr[$val]['list'] =  $list;
                                }                               
                         }  
                }  

                $goods_attr_arr = array();
                foreach($goods_attr_id_arr as $key2 => $val2){
                        $attr_list = $val2['list'];
                        $sql = "SELECT attr_value ".'FROM ' . $GLOBALS['ecs']->table('goods_attr') ."WHERE goods_attr_id in($attr_list)";
                        $res = $db->query($sql);

                        $attr_value = array();
                       
                        while ($row = $db->fetchRow($res))
                        {
                            $attr_value[] = $row['attr_value'];
                        }
                        $attr_value = implode(",",$attr_value);

                        $goods_attr_arr[$key2] = $attr_value;
                }    

                /*获取地区id，要查询订单数据*/
                $sql_area ="SELECT cart_rate FROM " .$GLOBALS['ecs']->table('order_info'). "  where order_id='$order_id'";
                $res_area = $GLOBALS['db']->getRow($sql_area);

                /*activity_id,拼接成10:3-8这种形式*/
                $activity_id ='';
                /*类型5是买几件总价几元，其他类型拼接方法相同*/
                if($act_info['act_type'] !== '5'){
                    
                        if(!$act_info['buy']){
                            $activity_id = 0;
                        }
                        else{
                           foreach ($act_info['buy'] as $key => $val) {
                               if($key == $num){
                                 $activity_id = $act_info['act_id'].':'.$key.'-'.$val;
                               }
                           }
                           if($activity_id ==''){
                                   if($num < $key){
                                     $activity_id = 0;
                                   }   

                                if($activity_id ==''){
                                     if($num > $key){                             
                                        $activity_id = $act_info['act_id'].':'.$key.'-'.$val;
                                     }
                                }
                           }
                        }
                }
                else{
                        if(!$act_info['buy']){
                            $activity_id = 0;
                        }
                        else{                           
                                 $activity_id = $act_info['act_id'].':'.$act_info['buy'][0]['buy'].'-'.$act_info['buy'][0][1];
                           }                          
                }

                foreach($goods_attr_arr as $key3 => $val3){
                    $sql ="SELECT cat_id,goods_id,goods_sn,goods_name,market_price,shop_price,suppliers_id ".'FROM ' . $GLOBALS['ecs']->table('goods') ."WHERE goods_id=".$key3;
                    $res = $GLOBALS['db']->getRow($sql);

                    $goods_attr = $goods_attr_arr[$key3];
                    $goods_attr_id = str_replace('0,','',$goods_attr_id_arr[$key3]['list']);
                    /*编号*/
                    $product_attr = str_replace(',','|',$goods_attr_id);
                    $sql_pro = "SELECT product_id ".'FROM ' . $GLOBALS['ecs']->table('products') ." WHERE goods_id =".$key3." AND areaid=".$res_area['cart_rate']." and goods_attr='".$product_attr."'";
                    $res_pro = $GLOBALS['db']->getRow($sql_pro);     
                    $product_id = $res_pro['product_id'];    
                    /*加入数量*/      
                    $goods_number = intval($_POST['add_number']) !== 0 ?  (is_numeric($_POST['add_number']) ? $_POST['add_number'] : 1) : 1;  
                    /*加入价格*/
                    $goods_price = intval($_POST['input_price'.$key3] !=='') ? $_POST['input_price'.$key3] : $res['shop_price'];

                    $sql_insert ="INSERT INTO " . $ecs->table('order_goods') . "SET order_id=".$order_id.",goods_id=".$res['goods_id'].",
                    goods_name='(".$act_info['act_name'].')'.$res['goods_name']."',goods_sn=".$res['goods_sn'].",goods_number='".$goods_number."' ,comfirm_goods_number='".$goods_number."',market_price=".$res['market_price'].",
                    goods_price='".$goods_price."',goods_attr="."'$goods_attr'".",is_real='1',
                    extension_code='',
                    goods_attr_id='".$goods_attr_id."',product_id='".$product_id."',suppliers_id=".$res['suppliers_id'].",
                    areaid=".$res_area['cart_rate'].",refund_desc='',refund_num='0',refund_goods='0',tui_num='0',
                    zengsong='".$act_info['act_type']."',activity_id='".$activity_id."',activity_p='".$order_id."',yi_song='".$goods_number."'";
                    $db->query($sql_insert);                
                }
                 /* 更新商品总金额和订单总金额 */
                 update_order($order_id, array('goods_amount' => order_amount($order_id)));

                 update_order_amount($order_id);
                 /* 更新 pay_log */
                 update_pay_log($order_id);

                 /* todo 记录日志 */
                 $sn = $old_order['order_sn'];
                 $new_order = order_info($order_id);
                 if ($old_order['total_fee'] != $new_order['total_fee'])
                 {
                    $sn .= ',' . sprintf($_LANG['order_amount_change'], $old_order['total_fee'], $new_order['total_fee']);
                 }
                 admin_log($sn, 'edit', 'order');

                 /* 跳回订单商品 */
                 ecs_header("Location: order.php?act=" . $step_act . "&order_id=" . $order_id . "&step=goods\n");
                 exit;
            } 
        }
    
        $sql = "SELECT attr_value ".
            'FROM ' . $GLOBALS['ecs']->table('goods_attr') . "WHERE goods_attr_id in($attr_list)";
       $res = $db->query($sql);
           
       
       $attr_value = array();
      
        while ($row = $db->fetchRow($res))
        {
            $attr_value[] = $row['attr_value'];
        }
        
        $attr_value = implode(",",$attr_value);

        $sql = "SELECT * FROM " .$GLOBALS['ecs']->table('products'). " WHERE goods_id = '$goods_id' AND goods_attr ='".implode('|',$goods_attr)."' AND areaid='".$_POST['d_areaid']."' LIMIT 0, 1";

        $prod = $GLOBALS['db']->getRow($sql);
if(empty($prod))
		{
			
			$goods_attr = array_reverse($goods_attr);
			$sql = "SELECT * FROM " .$GLOBALS['ecs']->table('products'). " WHERE goods_id = '$goods_id' AND goods_attr ='".implode('|',$goods_attr)."' AND areaid='".$_POST['d_areaid']."' LIMIT 0, 1";
			$prod = $GLOBALS['db']->getRow($sql);
			
		}
        if (is_spec($goods_attr) && !empty($prod))
        {
            $product_info = get_products_info($_REQUEST['goodslist'], $goods_attr,$_POST['d_areaid']);
            $product_sn = $product_info['product_sn'];
           // var_dump($product_info);
            
        }
        else
        {
            $product_info = $prod;
            $product_sn = $product_info['product_sn'];
        	/*$sql = "SELECT product_id ".
        			'FROM ' . $GLOBALS['ecs']->table('products') .
        			"WHERE goods_id =".$goods_id."  AND areaid=".$_POST['d_areaid']." limit 1";
        	$product_id_p = $db->getOne($sql);

        	$sql = "SELECT product_number,product_sn,areaid ".
        			'FROM ' . $GLOBALS['ecs']->table('products') .
        			" WHERE product_id =".$product_id_p;
        	
        	$goods_number_all = $db->getRow($sql);
        	$product_sn = $goods_number_all['product_sn'];
        	if($goods_number_all['product_number']<=0)
        	{
        		$url = "order.php?act=" . $step_act . "&order_id=" . $order_id . "&step=goods";
        		
        		echo '<a href="'.$url.'">'.$_LANG['goods_num_err'] .'</a>';
        		exit;
        		
        		return false;
        	}*/
        	
        }

        //商品存在规格 是货品 检查该货品库存
        if (is_spec($goods_attr) && !empty($prod))
        {
            if (!empty($goods_attr))
            {
                /* 取规格的货品库存
                if ($goods_number > $product_info['product_number'])
                {
                    $url = "order.php?act=" . $step_act . "&order_id=" . $order_id . "&step=goods";

                    echo '<a href="'.$url.'">'.$_LANG['goods_num_err'] .'</a>';
                    exit;

                    return false;
                }*/
            }
        }
       // $goods_price = get_final_price_new($goods_id, $goods_number, true, 0,$_POST['d_areaid'], $product_sn,$discount,$user_rank);
        $isSelRadio = $_POST['isSelRadio'];

        if(is_spec($goods_attr))
        {
           // var_dump($_POST['d_rate']);
           if($_POST['input_price']&&$_POST['add_price'] == 'user_input')
           {
           	$goods_price = $_POST['input_price'];
           }
           else 
           {
            $goods_price = get_final_price_admin($goods_id, $goods_number,$order_id, true,$goods_attr,$_POST['d_rate'], $product_sn,$discount,$user_rank);
           }
          
            //var_dump($goods_price);
            /* 插入订单商品 */
            if(empty($isSelRadio)){
                $sql = "INSERT INTO " . $ecs->table('order_goods') .
                            "(order_id, goods_id, goods_name, goods_sn, product_id, goods_number, market_price, " .
                            "goods_price, goods_attr, is_real, extension_code, parent_id, is_gift, goods_attr_id,comfirm_goods_number) " .
                        "SELECT '$order_id', goods_id, goods_name, goods_sn, " .$product_info['product_id'].", ".
                            "'$goods_number', market_price, '$goods_price', '" .$attr_value . "', " .
                            "is_real, extension_code, 0, 0 , '".implode('|',$goods_attr)."' ,'$goods_number' " .
                        "FROM " . $ecs->table('goods') .
                        " WHERE goods_id = '$goods_id' LIMIT 1";
            }
            else{
                $sql =  "SELECT '$order_id', goods_id, goods_name, goods_sn, " .$product_info['product_id'].", ".
                            "'$goods_number', market_price, '$goods_price', '" .$attr_value . "', " .
                            "is_real, extension_code, suppliers_id " .
                        "FROM " . $ecs->table('goods') .
                        " WHERE goods_id = '$goods_id' LIMIT 1";

                $resSql = $GLOBALS['db']->GetRow($sql);
            
                $sql = "UPDATE " . $GLOBALS['ecs']->table('order_goods') . " SET goods_id = '$resSql[goods_id]'" .
                       " , goods_name = '$resSql[goods_name]'" . " , goods_sn = '$resSql[goods_sn]'". 
                       " , product_id = '$product_info[product_id]'" . " , goods_number = '$goods_number'" . " , comfirm_goods_number = '$goods_number'" . 
                       " , market_price = '$resSql[market_price]'".  " , goods_price = '$goods_price'" . 
                       " , goods_attr = '$attr_value'".  " , is_real = '$resSql[is_real]'" .
                    
                       " , suppliers_id = '$resSql[suppliers_id]'". " , is_gift = 0". " , goods_attr_id = '".implode('|',$goods_attr)."'".
                       " WHERE rec_id = '$isSelRadio' ";
            }
        }
        else
        {
        	if($_POST['input_price']&&$_POST['add_price'] == 'user_input')
        	{
        		$goods_price = $_POST['input_price'];
        	}
        	else
        	{
            $goods_price = get_final_price_admin($goods_id, $goods_number,$order_id, false,0,$_POST['d_rate'], $product_sn,$discount,$user_rank);
        	}

            if(empty($isSelRadio)){
                $sql = "INSERT INTO " . $ecs->table('order_goods') .
                        " (order_id, goods_id, goods_name, goods_sn, " .
                        "goods_number, market_price, goods_price, goods_attr, " .
                        "is_real, extension_code, parent_id, is_gift,comfirm_goods_number)" .
                    "SELECT '$order_id', goods_id, goods_name, goods_sn, " .
                        "'$goods_number', market_price, '$goods_price', '" . $attr_value. "', " .
                        "is_real, extension_code, 0, 0 ,'$goods_number'" .
                    "FROM " . $ecs->table('goods') .
                    " WHERE goods_id = '$goods_id' LIMIT 1";
            }
            else{
                $sql =  "SELECT '$order_id', goods_id, goods_name, goods_sn, " .
                        "'$goods_number', market_price, '$goods_price', '" . $attr_value. "', " .
                        "is_real, extension_code, suppliers_id " .
                    "FROM " . $ecs->table('goods') .
                    " WHERE goods_id = '$goods_id' LIMIT 1";

                $resSql = $GLOBALS['db']->GetRow($sql);
            
                $sql = "UPDATE " . $GLOBALS['ecs']->table('order_goods') . " SET goods_id = '$resSql[goods_id]'" .
                       " , goods_name = '$resSql[goods_name]'" . " , goods_sn = '$resSql[goods_sn]'". 
                       " , goods_number = '$goods_number'" ." , comfirm_goods_number = '$goods_number'" . " , market_price = '$resSql[market_price]'". 
                       " , goods_price = '$goods_price'" . " , goods_attr = '$attr_value'".
                       " , is_real = '$resSql[is_real]'" .
                       " , parent_id = 0" . " , is_gift = 0".
                       " , suppliers_id = '$resSql[suppliers_id]'" . 
                       " , product_id = '$product_info[product_id]'"." , goods_attr_id = ''".
                       " WHERE rec_id = '$isSelRadio' ";
            }  
        }
        $db->query($sql);
        //var_dump($sql);die();
        /* 如果使用库存，且下订单时减库存，则修改库存 */
        if ($_CFG['use_storage'] == '1' && $_CFG['stock_dec_time'] == SDT_PLACE)
        {
            //（货品）
            if (!empty($product_info['product_id']))
            {
                $sql = "UPDATE " . $ecs->table('products') . "
                                    SET product_number = product_number - " . $goods_number . "
                                    WHERE product_id = " . $product_info['product_id'];

                $db->query($sql);
            }
            $sql = "UPDATE " . $ecs->table('goods') .
                    " SET `goods_number` = goods_number - '" . $goods_number . "' " .
                    " WHERE `goods_id` = '" . $goods_id . "' LIMIT 1";
            $db->query($sql);
        }
        $nav2 = $db->GetOne ( 'SELECT areaid FROM ' . $ecs->table ( 'admin_user' ) . " WHERE user_id = '" . $_SESSION ['admin_id'] . "'" );
        /* 更新商品总金额和订单总金额 */
        update_order($order_id, array('goods_amount' => order_amount($order_id)));        
        update_order_amount($order_id);

        /* 更新 pay_log */
        update_pay_log($order_id);

        /* todo 记录日志 */
        $sn = $old_order['order_sn'];
        $new_order = order_info($order_id);
        if ($old_order['total_fee'] != $new_order['total_fee'])
        {
            $sn .= ',' . sprintf($_LANG['order_amount_change'], $old_order['total_fee'], $new_order['total_fee']);
        }
        admin_log($sn, 'edit', 'order');

        /* 跳回订单商品 */
        ecs_header("Location: order.php?act=" . $step_act . "&order_id=" . $order_id . "&step=goods\n");
        exit;
    }
    /* 商品 */
    elseif ('goods' == $step)
    {
        /* 下一步 */
        if (isset($_POST['next']))
        {
            ecs_header("Location: order.php?act=" . $step_act . "&order_id=" . $order_id . "&step=consignee\n");
            exit;
        }
        /* 完成 */
        elseif (isset($_POST['finish']))
        {
            /* 初始化提示信息和链接 */
            $msgs   = array();
            $links  = array();

            /* 如果已付款，检查金额是否变动，并执行相应操作 */
            $order = order_info($order_id);
            handle_order_money_change($order, $msgs, $links);

            /* 显示提示信息 */
            if (!empty($msgs))
            {
                sys_msg(join(chr(13), $msgs), 0, $links);
            }
            else
            {
                /* 跳转到订单详情 */
                ecs_header("Location: order.php?act=info&order_id=" . $order_id . "\n");
                exit;
            }
        }
    }
    /* 保存收货人信息 */
    elseif ('consignee' == $step)
    {
        /* 保存订单 */
        $order = $_POST;
        $order['agency_id'] = get_agency_by_regions(array($order['country'], $order['province'], $order['city'], $order['district']));
        
        $sqluid = $GLOBALS['db']->GetOne ( 'SELECT user_id FROM ' . $GLOBALS['ecs']->table ( 'order_info' ) . " WHERE order_id = '" . $order_id . "'" );
        if($sqluid ==0&&1<>1)
        {
	        if(!empty($order))
	        {
	       
	        	
	        	$sqlname = $GLOBALS['db']->GetOne ( 'SELECT user_id FROM ' . $GLOBALS['ecs']->table ( 'users' ) . " WHERE user_name = '" . $order['email'] . "' or email='". $order['email'] . "'");
	        	$order['user_id'] = $sqlname;//匿名购买但此用户已存在 订单归在此用户下
	        	
	        	if(!$sqlname)
	        	{
	        	$reg_date = time();
	        	$ip = real_ip();
	        	$email = $order['email'];
	        	$username = $order['email'];
	        	$password = md5($order['tel']);
	        	//插入前需查询是否有重复的用户名 
	        	$GLOBALS['db']->query('INSERT INTO ' . $GLOBALS['ecs']->table("users") . "( `email`, `user_name`, `password`, `reg_time`, `last_login`, `last_ip`) VALUES ( '$email', '$username', '$password', '$reg_date', '$reg_date', '$ip')");
	        	$useid1 = $GLOBALS['db']->GetOne ( 'SELECT user_id FROM ' . $GLOBALS['ecs']->table ( 'users' ) . " WHERE user_name = '" . $order['email'] . "'" );
	        	//用户成功后还需发邮件
                $order['user_area'] = $GLOBALS['db']->getOne("select a.areaname from ".$GLOBALS['ecs']->table('area')." as a, ".$GLOBALS['ecs']->table('users')." as u where a.areaid = u.areaid and u.user_id = ".$order['user_id']);
	        	$tpl = get_mail_template('remind_of_new_order');
	        	send_mail($order['consignee'], $order['email'], '感谢你在本店采购内衣为了生成账户', '请根据此地址修改密码：http://localhost:8084/user.php?act=act_login&username='.$order['email'].'&password='.$order['tel'],  0);
	        	
	        	$order['user_id'] = $useid1;//生成订单归在该用户下
	        	}
	        	
	        }
        	}
        

        update_order($order_id, $order);

        /* 该订单所属办事处是否变化 */
        $agency_changed = $old_order['agency_id'] != $order['agency_id'];

        /* todo 记录日志 */
        $sn = $old_order['order_sn'];
        admin_log($sn, 'edit', 'order');
        
        if (isset($_POST['next']))
        {
            /* 下一步 */
            if (exist_real_goods($order_id))
            {
            	
                /* 存在实体商品，去配送方式 */
                ecs_header("Location: order.php?act=" . $step_act . "&order_id=" . $order_id . "&step=shipping\n");
                exit;
            }
            else
            {
                /* 不存在实体商品，去支付方式 */
                ecs_header("Location: order.php?act=" . $step_act . "&order_id=" . $order_id . "&step=payment\n");
                exit;
            }
        }
        
        elseif (isset($_POST['finish']))
        {
            /* 如果是编辑且存在实体商品，检查收货人地区的改变是否影响原来选的配送 */
            if ('edit' == $step_act && exist_real_goods($order_id))
            {
                $order = order_info($order_id);

                /* 取得可用配送方式 */
                $region_id_list = array(
                    $order['country'], $order['province'], $order['city'], $order['district']
                );
                $shipping_list = available_shipping_list($region_id_list);

                /* 判断订单的配送是否在可用配送之内 */
                $exist = false;
                foreach ($shipping_list AS $shipping)
                {
                    if ($shipping['shipping_id'] == $order['shipping_id'])
                    {
                        $exist = true;
                        break;
                    }
                }

                /* 如果不在可用配送之内，提示用户去修改配送 */
                if (!$exist)
                {
                    // 修改配送为空，配送费和保价费为0
                    //update_order($order_id, array('shipping_id' => 0, 'shipping_name' => ''));
                    $links[] = array('text' => $_LANG['step']['shipping'], 'href' => 'order.php?act=info&order_id=' . $order_id );
                    //sys_msg($_LANG['continue_shipping'].'111111111111111', 1, $links);
                }
            }

            /* 完成 */
            if ($agency_changed)
            {
                ecs_header("Location: order.php?act=list\n");
            }
            else
            {
                ecs_header("Location: order.php?act=info&order_id=" . $order_id . "\n");
            }
            exit;
        }
    }
    /* 保存配送信息 */
    elseif ('shipping' == $step)
    {
        /* 如果不存在实体商品，退出 */
        if (!exist_real_goods($order_id))
        {
            die ('Hacking Attemp');
        }
       
        /* 取得订单信息 */
        $order_info = order_info($order_id);
        $region_id_list = array($order_info['country'], $order_info['province'], $order_info['city'], $order_info['district']);

        /* 保存订单 */
        $shipping_id = $_POST['shipping'];
        $nav1 = $db->getOne ( 'SELECT areaid FROM ' . $ecs->table ( 'admin_user' ) . " WHERE user_id = '" . $_SESSION ['admin_id'] . "'" );
        if($nav1 >0)
        {
        	$shipping = shipping_area_info1($shipping_id, $region_id_list);
        }else 
        {
        	$shipping = shipping_area_info($shipping_id, $region_id_list,$order_info['cart_rate']);
        }
        $weight_amount = order_weight_price($order_id);
        $shipping_fee = shipping_fee($shipping['shipping_code'], $shipping['configure'], $weight_amount['weight'], $weight_amount['amount'], $weight_amount['number']);
        $order = array(
            'shipping_id' => $shipping_id,
            'shipping_name' => addslashes($shipping['shipping_name']),
            'shipping_fee' => $shipping_fee
        );

        if (isset($_POST['insure']))
        {
            /* 计算保价费 */
            $order['insure_fee'] = shipping_insure_fee($shipping['shipping_code'], order_amount($order_id), $shipping['insure']);
        }
        else
        {
            $order['insure_fee'] = 0;
        }
        
        /*更新选择的地区或者商铺*/
        $areaname = isset($_POST['areaname']) ? $_POST['areaname'] : 0;
        $sf       = isset($_POST['sf']) ? $_POST['sf'] : 0;
        if($shipping_id == '2'){
            if($areaname =='0'){
                $links[] = array('text' => '返回', 'href' => 'order.php?act=edit&order_id='.$order_id.'&step=shipping');
                sys_msg("没选择单选框", 0, $links);
            }
        }
        if($shipping_id==15)
        {
        	$sf = isset($_POST['sf_letao']) ? $_POST['sf_letao'] : 0;
        }
		if($shipping_id==16)
        {
        	$sf = isset($_POST['jd']) ? $_POST['jd'] : 0;
        }
        update_order_shipping($order_id,$shipping_id,$areaname,$sf);
        update_order($order_id, $order);
        update_order_amount($order_id);

        /* 更新 pay_log */
        update_pay_log($order_id);

        /* 清除首页缓存：发货单查询 */
        clear_cache_files('index.dwt');

        /* todo 记录日志 */
        $sn = $old_order['order_sn'];
        $new_order = order_info($order_id);
        if ($old_order['total_fee'] != $new_order['total_fee'])
        {
            $sn .= ',' . sprintf($_LANG['order_amount_change'], $old_order['total_fee'], $new_order['total_fee']);
        }
        admin_log($sn, 'edit', 'order');

        if (isset($_POST['next']))
        {
            /* 下一步 */
            ecs_header("Location: order.php?act=" . $step_act . "&order_id=" . $order_id . "&step=payment\n");
            exit;
        }
        elseif (isset($_POST['finish']))
        {
            /* 初始化提示信息和链接 */
            $msgs   = array();
            $links  = array();

            /* 如果已付款，检查金额是否变动，并执行相应操作 */
            $order = order_info($order_id);
            handle_order_money_change($order, $msgs, $links);

            /* 如果是编辑且配送不支持货到付款且原支付方式是货到付款 */
            if ('edit' == $step_act && $shipping['support_cod'] == 0)
            {
                $payment = payment_info($order['pay_id']);
                if ($payment['is_cod'] == 1)
                {
                    /* 修改支付为空 */
                    update_order($order_id, array('pay_id' => 0, 'pay_name' => ''));
                    $msgs[]     = $_LANG['continue_payment'];
                    $links[]    = array('text' => $_LANG['step']['payment'], 'href' => 'order.php?act=' . $step_act . '&order_id=' . $order_id . '&step=payment');
                }
            }

            /* 显示提示信息 */
            if (!empty($msgs))
            {
                sys_msg(join(chr(13), $msgs), 0, $links);
            }
            else
            {
                /* 完成 */
                ecs_header("Location: order.php?act=info&order_id=" . $order_id . "\n");
                exit;
            }
        }
    }
    /* 保存支付信息 */
    elseif ('payment' == $step)
    {
    	$nav1 = $db->GetOne ( 'SELECT areaid FROM ' . $ecs->table ( 'admin_user' ) . " WHERE user_id = '" . $_SESSION ['admin_id'] . "'" );
    	if($nav1>0)
    	{
        /* 取得支付信息 */
        $pay_id = $_POST['payment'];
        $payment = payment_info1($pay_id);

        /* 计算支付费用 */
        $order_amount = order_amount($order_id);
        
    
        	if ($payment['is_cod'] == 1)
        	{
        		$order = order_info($order_id);
        		$region_id_list = array(
        				$order['country'], $order['province'], $order['city'], $order['district']
        		);
        		$shipping = shipping_area_info1($order['shipping_id'], $region_id_list);
        		$pay_fee = pay_fee($pay_id, $order_amount, $shipping['pay_fee']);
        	}
        	else
        	{
        		$pay_fee = pay_fee($pay_id, $order_amount);
        	}
        }else
        {
        	/* 取得支付信息 */
        	$pay_id = $_POST['payment'];
        	$payment = payment_info($pay_id);
        	
        	/* 计算支付费用 */
        	$order_amount = order_amount($order_id);
        	
        if ($payment['is_cod'] == 1)
        {
            $order = order_info($order_id);
            $region_id_list = array(
                $order['country'], $order['province'], $order['city'], $order['district']
            );
            $shipping = shipping_area_info($order['shipping_id'], $region_id_list);
            $pay_fee = pay_fee($pay_id, $order_amount, $shipping['pay_fee']);
        }
        else
        {
            $pay_fee = pay_fee($pay_id, $order_amount);
        }
        }
        /* 保存订单 */
        $order = array(
            'pay_id' => $pay_id,
            'pay_name' => addslashes($payment['pay_name']),
            'pay_fee' => $pay_fee
        );
        update_order($order_id, $order);
        update_order_amount($order_id);

        /* 更新 pay_log */
        update_pay_log($order_id);

        /* todo 记录日志 */
        $sn = $old_order['order_sn'];
        $new_order = order_info($order_id);
        if ($old_order['total_fee'] != $new_order['total_fee'])
        {
            $sn .= ',' . sprintf($_LANG['order_amount_change'], $old_order['total_fee'], $new_order['total_fee']);
        }
        admin_log($sn, 'edit', 'order');

        if (isset($_POST['next']))
        {
            /* 下一步 */
            ecs_header("Location: order.php?act=" . $step_act . "&order_id=" . $order_id . "&step=other\n");
            exit;
        }
        elseif (isset($_POST['finish']))
        {
            /* 初始化提示信息和链接 */
            $msgs   = array();
            $links  = array();

            /* 如果已付款，检查金额是否变动，并执行相应操作 */
            $order = order_info($order_id);
            handle_order_money_change($order, $msgs, $links);

            /* 显示提示信息 */
            if (!empty($msgs))
            {
                sys_msg(join(chr(13), $msgs), 0, $links);
            }
            else
            {
                /* 完成 */
                ecs_header("Location: order.php?act=info&order_id=" . $order_id . "\n");
                exit;
            }
        }
    }
    elseif ('other' == $step)
    {
        /* 保存订单 */
        $order = array();
        if (isset($_POST['pack']) && $_POST['pack'] > 0)
        {
            $pack               = pack_info($_POST['pack']);
            $order['pack_id']   = $pack['pack_id'];
            $order['pack_name'] = addslashes($pack['pack_name']);
            $order['pack_fee']  = $pack['pack_fee'];
        }
        else
        {
            $order['pack_id']   = 0;
            $order['pack_name'] = '';
            $order['pack_fee']  = 0;
        }
        if (isset($_POST['card']) && $_POST['card'] > 0)
        {
            $card               = card_info($_POST['card']);
            $order['card_id']   = $card['card_id'];
            $order['card_name'] = addslashes($card['card_name']);
            $order['card_fee']  = $card['card_fee'];
            $order['card_message'] = $_POST['card_message'];
        }
        else
        {
            $order['card_id']   = 0;
            $order['card_name'] = '';
            $order['card_fee']  = 0;
            $order['card_message'] = '';
        }
        $order['inv_type']      = $_POST['inv_type'];
        $order['inv_payee']     = $_POST['inv_payee'];
        $order['inv_content']   = $_POST['inv_content'];
        $order['how_oos']       = $_POST['how_oos'];
        $order['postscript']    = $_POST['postscript'];
        $order['to_buyer']      = $_POST['to_buyer'];
       
        update_order($order_id, $order);
        update_order_amount($order_id);

        /* 更新 pay_log */
        update_pay_log($order_id);

        /* todo 记录日志 */
        $sn = $old_order['order_sn'];
        admin_log($sn, 'edit', 'order');

        if (isset($_POST['next']))
        {
            /* 下一步 */
            ecs_header("Location: order.php?act=" . $step_act . "&order_id=" . $order_id . "&step=money\n");
            exit;
        }
        elseif (isset($_POST['finish']))
        {
            /* 完成 */
            
           ecs_header("Location: order.php?act=info&order_id=" . $order_id . "\n");
            exit;
        }
    }
    elseif ('money' == $step)
    {
        /* 取得订单信息 */
        $old_order = order_info($order_id);
        if ($old_order['user_id'] > 0)
        {
            /* 取得用户信息 */
            $user = user_info($old_order['user_id']);
        }

        /* 保存信息 */
        $order['goods_amount']  = $old_order['goods_amount'];
        $order['discount']      = isset($_POST['discount']) && floatval($_POST['discount']) >= 0 ? round(floatval($_POST['discount']), 2) : 0;
        $order['tax']           = round(floatval($_POST['tax']), 2);
        $order['shipping_fee']  = isset($_POST['shipping_fee']) && floatval($_POST['shipping_fee']) >= 0 ? round(floatval($_POST['shipping_fee']), 2) : 0;
        $order['insure_fee']    = isset($_POST['insure_fee']) && floatval($_POST['insure_fee']) >= 0 ? round(floatval($_POST['insure_fee']), 2) : 0;
        $order['pay_fee']       = floatval($_POST['pay_fee']) >= 0 ? round(floatval($_POST['pay_fee']), 2) : 0;
        $order['pack_fee']      = isset($_POST['pack_fee']) && floatval($_POST['pack_fee']) >= 0 ? round(floatval($_POST['pack_fee']), 2) : 0;
        $order['card_fee']      = isset($_POST['card_fee']) && floatval($_POST['card_fee']) >= 0 ? round(floatval($_POST['card_fee']), 2) : 0;

        $order['money_paid']    = $old_order['money_paid'];
        $order['surplus']       = 0;
        //$order['integral']      = 0;
        $order['integral']=intval($_POST['integral']) >= 0 ? intval($_POST['integral']) : 0;
        $order['integral_money']= 0;
        $order['bonus_id']      = 0;
        $order['bonus']         = 0;

        /* 计算待付款金额 */
        $order['order_amount']  = $order['goods_amount'] - $order['discount']
                                + $order['tax']
                                + $order['shipping_fee']
                                + $order['insure_fee']
                                + $order['pay_fee']
                                + $order['pack_fee']
                                + $order['card_fee']
                                - $order['money_paid'];
        if ($order['order_amount'] > 0)
        {
            if ($old_order['user_id'] > 0)
            {
                /* 如果选择了现金卷，先使用现金卷支付 */
                if ($_POST['bonus_id'] > 0)
                {
                    /* todo 检查现金卷是否可用 */
                    $order['bonus_id']      = $_POST['bonus_id'];
                    $bonus                  = bonus_info($_POST['bonus_id']);
                    $order['bonus']         = $bonus['type_money'];

                    $order['order_amount']  -= $order['bonus'];
                }

                /* 使用现金卷之后待付款金额仍大于0 */
                if ($order['order_amount'] > 0)
                {
                    if($old_order['extension_code']!='exchange_goods')
                    {
                    /* 如果设置了积分，再使用积分支付 */
                       if (isset($_POST['integral']) && intval($_POST['integral']) > 0)
                         {
                           /* 检查积分是否足够 */
                           $order['integral']          = intval($_POST['integral']);
                           $order['integral_money']    = value_of_integral(intval($_POST['integral']));
                           if ($old_order['integral'] + $user['pay_points'] < $order['integral'])
                                {
                                   sys_msg($_LANG['pay_points_not_enough']);
                                }

                           $order['order_amount'] -= $order['integral_money'];
                         }
                    }
                    else
                    {
                      if (intval($_POST['integral']) > $user['pay_points']+$old_order['integral'])
                        {
                          sys_msg($_LANG['pay_points_not_enough']);
                        }

                    }
                    if ($order['order_amount'] > 0)
                    {
                        /* 如果设置了余额，再使用余额支付 */
                        if (isset($_POST['surplus']) && floatval($_POST['surplus']) >= 0)
                        {
                            /* 检查余额是否足够 */
                            $order['surplus'] = round(floatval($_POST['surplus']), 2);
                            if ($old_order['surplus'] + $user['user_money'] + $user['credit_line'] < $order['surplus'])
                            {
                                sys_msg($_LANG['user_money_not_enough']);
                            }

                            /* 如果现金卷和积分和余额足以支付，把待付款金额改为0，退回部分积分余额 */
                            $order['order_amount'] -= $order['surplus'];
                            if ($order['order_amount'] < 0)
                            {
                                $order['surplus']       += $order['order_amount'];
                                $order['order_amount']  = 0;
                            }
                        }
                    }
                    else
                    {
                        /* 如果现金卷和积分足以支付，把待付款金额改为0，退回部分积分 */
                        $order['integral_money']    += $order['order_amount'];
                        $order['integral']          = integral_of_value($order['integral_money']);
                        $order['order_amount']      = 0;
                    }
                }
                else
                {
                    /* 如果现金卷足以支付，把待付款金额设为0 */
                    $order['order_amount'] = 0;
                }
            }
        }

        update_order($order_id, $order);

        /* 更新 pay_log */
        update_pay_log($order_id);

        /* todo 记录日志 */
        $sn = $old_order['order_sn'];
        $new_order = order_info($order_id);
        if ($old_order['total_fee'] != $new_order['total_fee'])
        {
            $sn .= ',' . sprintf($_LANG['order_amount_change'], $old_order['total_fee'], $new_order['total_fee']);
        }
        admin_log($sn, 'edit', 'order');

        /* 如果余额、积分、现金卷有变化，做相应更新 */
        if ($old_order['user_id'] > 0)
        {
            $user_money_change = $old_order['surplus'] - $order['surplus'];
            if ($user_money_change != 0)
            {
                log_account_change($user['user_id'], $user_money_change, 0, 0, 0, sprintf($_LANG['change_use_surplus'], $old_order['order_sn']));
            }

            $pay_points_change = $old_order['integral'] - $order['integral'];
            if ($pay_points_change != 0)
            {
                log_account_change($user['user_id'], 0, 0, 0, $pay_points_change, sprintf($_LANG['change_use_integral'], $old_order['order_sn']));
            }

            if ($old_order['bonus_id'] != $order['bonus_id'])
            {
                if ($old_order['bonus_id'] > 0)
                {
                    $sql = "UPDATE " . $ecs->table('user_bonus') .
                            " SET used_time = 0, order_id = 0 " .
                            "WHERE bonus_id = '$old_order[bonus_id]' LIMIT 1";
                    $db->query($sql);
                }

                if ($order['bonus_id'] > 0)
                {
                    $sql = "UPDATE " . $ecs->table('user_bonus') .
                            " SET used_time = '" . gmtime() . "', order_id = '$order_id' " .
                            "WHERE bonus_id = '$order[bonus_id]' LIMIT 1";
                    $db->query($sql);
                }
            }
        }

        if (isset($_POST['finish']))
        {
            /* 完成 */
            if ($step_act == 'add')
            {
                /* 订单改为已确认，（已付款） */
                $arr['order_status'] = OS_CONFIRMED;
                $arr['confirm_time'] = gmtime();
                if ($order['order_amount'] <= 0)
                {
                    $arr['pay_status']  = PS_PAYED;
                    $arr['pay_time']    = gmtime();
                }
                update_order($order_id, $arr);
            }

            /* 初始化提示信息和链接 */
            $msgs   = array();
            $links  = array();

            /* 如果已付款，检查金额是否变动，并执行相应操作 */
            $order = order_info($order_id);
            handle_order_money_change($order, $msgs, $links);

            /* 显示提示信息 */
            if (!empty($msgs))
            {
                sys_msg(join(chr(13), $msgs), 0, $links);
            }
            else
            {
                ecs_header("Location: order.php?act=info&order_id=" . $order_id . "\n");
                exit;
            }
        }
    }
    /* 保存发货后的配送方式和发货单号 */
    elseif ('invoice' == $step)
    {
        /* 如果不存在实体商品，退出 11*/
        if (!exist_real_goods($order_id))
        {
            die ('Hacking Attemp');
        }
        /* 保存订单 */
        $shipping_id    = $_POST['shipping'];
        $shipping       = shipping_info($shipping_id);
        $invoice_no     = trim($_POST['invoice_no']);
        $invoice_no = str_replace(' ', '', $invoice_no);
        
        $invoice_no     = str_replace(',', '<br>', $invoice_no);
        $order = array(
            'shipping_id'   => $shipping_id,
            'shipping_name' => addslashes($shipping['shipping_name']),
            'invoice_no'    => $invoice_no
        );

         /*更新选择的地区或者商铺*/
        $areaname = isset($_POST['areaname']) ? $_POST['areaname'] : 0;
        $sf       = isset($_POST['sf']) ? $_POST['sf'] : 0;

        if($shipping_id == '2'){
            if($areaname =='0'){
                $links[] = array('text' => '返回', 'href' => 'order.php?act=edit&order_id='.$order_id.'&step=shipping');
                sys_msg("没选择取货地点", 0, $links);
            }
        }
        if($shipping_id==15)
        {
        	$sf = isset($_POST['sf_letao']) ? $_POST['sf_letao'] : 0;
        }
        update_order_shipping($order_id,$shipping_id,$areaname,$sf);
        update_order($order_id, $order);

        /* todo 记录日志 */
        $sn = $old_order['order_sn'];
        admin_log($sn, 'edit', 'order');

        if (isset($_POST['finish']))
        {
            ecs_header("Location: order.php?act=info&order_id=" . $order_id . "\n");
            exit;
        }
    }
}

/*------------------------------------------------------ */
//-- 修改订单（载入页面）
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'add' || $_REQUEST['act'] == 'edit')
{		
    /* 检查权限 */
    admin_priv('order_edit');
	
    
    $areaname_list =  areaname_list();
   
    $smarty->assign('areaname_list',$areaname_list);
    /* 取得参数 order_id */
    $order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
    $areaid = 0;
    if($order_id >0)
    {
    	$sql_areaid = "SELECT areaid, cart_rate FROM ".$ecs->table ('order_info')." WHERE order_id=".$order_id;
    	$a_res = $db->getRow($sql_areaid);
        $areaid = $a_res['areaid'];
        $cart_rate = $a_res['cart_rate'];
        $smarty->assign('d_areaid', $areaid);
        $smarty->assign('d_rate', $cart_rate);
    }
    $smarty->assign('order_id', $order_id);
    
    /* 取得参数 step */
    $step_list = array('user', 'goods', 'consignee', 'shipping', 'payment', 'other', 'money');
    $step = isset($_GET['step']) && in_array($_GET['step'], $step_list) ? $_GET['step'] : 'user';
 
    $smarty->assign('step', $step);

    /* 取得参数 act */
    $act = $_GET['act'];
    $smarty->assign('ur_here',$_LANG['add_order']);
    $smarty->assign('step_act', $act);

    /* 取得订单信息 */
    if ($order_id > 0)
    {
        $order = order_info($order_id);

        /* 发货单格式化 */
        $order['invoice_no'] = str_replace('<br>', ',', $order['invoice_no']);

        /* 如果已发货，就不能修改订单了（配送方式和发货单号除外） */
        if ($order['shipping_status'] == SS_SHIPPED || $order['shipping_status'] == SS_RECEIVED)
        {
            if ($step != 'shipping')
            {
                sys_msg($_LANG['cannot_edit_order_shipped']);
            }
            else
            {
                $step = 'invoice';
                $smarty->assign('step', $step);
            }
        }

        $smarty->assign('order', $order);
    }
    else
    {
        if ($act != 'add' || $step != 'user')
        {
            die('invalid params');
        }
    }
    
    /* 选择会员 */
    if ('user' == $step)
    {
        // 无操作
    }

    /* 增删改商品 */
    elseif ('goods' == $step)
    {
        /* 取得订单商品 */
        $goods_list = order_goods($order_id);

        if (!empty($goods_list))
        {
            foreach ($goods_list AS $key => $goods)
            {
                /* 计算属性数 */
                $attr = $goods['goods_attr'];
                if ($attr == '')
                {
                    $goods_list[$key]['rows'] = 1;
                }
                else
                {
                    $goods_list[$key]['rows'] = count(explode(chr(13), $attr));
                }
                if($goods['extension_code'] == 'package_buy'){

                }else{
                    if(strstr($goods['extension_code'], 'package_buy')){
                        $goods_list[$key]['is_package'] = 1;
                        if ($goods['extension_code'] == 'package_buy_all')
                        {
                        	$goods_list[$key]['is_package'] = 0;
                        }
                    }
                }
            }
        }

       
        /*获取限时优惠活动*/
        $now = gmtime();
        $sql_activity = "SELECT * FROM " . $GLOBALS['ecs']->table('favourable_activity') . " WHERE start_time <= '".$now."' AND end_time >= '".$now."'
        AND areaid LIKE '%" . mysql_like_quote($cart_rate) . "%'";
        
        $activity_list = $GLOBALS['db']->getAll($sql_activity);

        $smarty->assign('activity_list', $activity_list);
        $smarty->assign('goods_list', $goods_list);

        /* 取得商品总金额 */
        $smarty->assign('goods_amount', order_amount($order_id));
    }

    // 设置收货人
    elseif ('consignee' == $step)
    {
        //臺灣物流
        if($order['cart_rate'] == 7){
            $sSend_Info['url'] = 'http://www.icmarts.com/admin/order.php?act=edit&order_id='.$order['order_id'].'&step=consignee';
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, 'http://www.icmarts.com/api/shipping.php?type=map');
            curl_setopt($ch, CURLOPT_HEADER, FALSE);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
            curl_setopt($ch, CURLOPT_POST, TRUE);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $sSend_Info);
            $rs = curl_exec($ch);
            curl_close($ch);
            $smarty->assign('map_html', $rs);

            if(isset($_REQUEST['MerchantID'])){
                $order['address'] = $_REQUEST['CVSAddress'];
                $order['ReceiverStoreID'] = $_REQUEST['CVSStoreID'];
                $smarty->assign('order', $order);
            }
        }
        else {
            /* 查询是否存在实体商品 */
            $exist_real_goods = exist_real_goods($order_id);
            $smarty->assign('exist_real_goods', $exist_real_goods);

            /* 取得收货地址列表 */
            if ($order['user_id'] > 0) {
                $smarty->assign('address_list', address_list($order['user_id']));

                $address_id = isset($_REQUEST['address_id']) ? intval($_REQUEST['address_id']) : 0;
                if ($address_id > 0) {
                    $address = address_info($address_id);
                    if ($address) {
                        $order['consignee'] = $address['consignee'];
                        $order['country'] = $address['country'];
                        $order['province'] = $address['province'];
                        $order['city'] = $address['city'];
                        $order['district'] = $address['district'];
                        $order['email'] = $address['email'];
                        $order['address'] = $address['address'];
                        $order['zipcode'] = $address['zipcode'];
                        $order['tel'] = $address['tel'];
                        $order['mobile'] = $address['mobile'];
                        $order['sign_building'] = $address['sign_building'];
                        $order['best_time'] = $address['best_time'];
                        $smarty->assign('order', $order);
                    }
                }
            }

            if ($exist_real_goods) {
                /* 取得国家 */
                $smarty->assign('country_list', get_regions());
                if ($order['country'] > 0) {
                    /* 取得省份 */
                    $smarty->assign('province_list', get_regions(1, $order['country']));
                    if ($order['province'] > 0) {
                        /* 取得城市 */
                        $smarty->assign('city_list', get_regions(2, $order['province']));
                        if ($order['city'] > 0) {
                            /* 取得区域 */
                            $smarty->assign('district_list', get_regions(3, $order['city']));
                        }
                    }
                }
            }
        }
    }

    // 选择配送方式
    elseif ('shipping' == $step)
    {
    	
        /* 如果不存在实体商品 */
        if (!exist_real_goods($order_id))
        {
            die ('Hacking Attemp');
        }

        $arelist = $db->getAll("SELECT areaid,areaname FROM ".$ecs->table('area')." WHERE AreaExchangeRateId='".$cart_rate."'   AND state=1  ");

        $smarty->assign('arealist', $arelist); //选择哪个店发货

        /* 取得可用的配送方式列表 */
        $region_id_list = array(
            $order['country'], $order['province'], $order['city'], $order['district']
        );
   
        $moren = 0;
        $shipping_list = available_shipping_list($region_id_list,$cart_rate);
		
        /* 取得配送费用 */
        $total = order_weight_price($order_id);
        foreach ($shipping_list AS $key => $shipping)
        {
            $shipping_fee = shipping_fee($shipping['shipping_code'],
                unserialize($shipping['configure']), $total['weight'], $total['amount'], $total['number']);
            $shipping_list[$key]['shipping_fee'] = $shipping_fee;
            $shipping_list[$key]['format_shipping_fee'] = price_format($shipping_fee);
            if(isset($shipping['configure']['free_money']))
            $shipping_list[$key]['free_money'] = price_format($shipping['configure']['free_money']);

            /* 当前的配送方式是否支持保价 */
            if (isset($val['shipping_id'])&&$val['shipping_id'] == $order['shipping_id'])
            {
               
            }
            if($shipping['shipping_code'] == 'cac'&&$shipping['shipping_id'] == $order['shipping_id'])
            {
            	$moren =1;
            }elseif($shipping['shipping_code'] == 'sf_express'&&$shipping['shipping_id'] == $order['shipping_id']){
            	$moren = 2;
            }elseif($shipping['shipping_code'] == 'letao'&&$shipping['shipping_id'] == $order['shipping_id'])
            {
            	$moren = 3;
            }elseif($shipping['shipping_code'] == 'jd_express'&&$shipping['shipping_id'] == $order['shipping_id'])
			{
				$moren = 4;
			}
        }

        $smarty->assign('shipping_list', $shipping_list);

        $sf_list = array();
		$jd_list = array();
		
        /*順豐快遞自取點列表*/
        if(!empty($region_id_list[2]))
        {
        $sql=" select region_name from ".$ecs->table('region')." where region_id = ".$region_id_list[2];
        $r_name = $db->getOne($sql);
        $sql="select * from ".$ecs->table('shipping_sf')." where region_id = ".$region_id_list[1]." and parent_id = ".$region_id_list[0]." and three_id=".$region_id_list[2]." and is_state=1";
        $sf_list = $db->getAll($sql);
		
		$sql="select * from ".$ecs->table('shipping_jd')." where region_id = ".$region_id_list[1]." and parent_id = ".$region_id_list[0]." and three_id=".$region_id_list[2]." and is_state=1";
       
		$jd_list = $db->getAll($sql);
        $sql="select * from ".$ecs->table('shipping_letao');
        $sf_letao_list = $db->getAll($sql);
        }
		

        $smarty->assign('moren',$moren);
        $smarty->assign('sf_letao_list',$sf_letao_list);
        $smarty->assign('sf_list',$sf_list);
		$smarty->assign('jd_list',$jd_list);
    }

    // 选择支付方式
    elseif ('payment' == $step)
    {
    	$nav1 = $db->GetOne ( 'SELECT areaid FROM ' . $ecs->table ( 'admin_user' ) . " WHERE user_id = '" . $_SESSION ['admin_id'] . "'" );
    	if($nav1 >0)
    	{
    		/* 取得可用的支付方式列表 */
    		if (exist_real_goods($order_id))
    		{
    			/* 存在实体商品 */
    			$region_id_list = array(
    					$order['country'], $order['province'], $order['city'], $order['district']
    			);
    			$shipping_area = shipping_area_info($order['shipping_id'], $region_id_list);
    			$pay_fee = ($shipping_area['support_cod'] == 1) ? $shipping_area['pay_fee'] : 0;
    		
    			$payment_list = available_payment_list1($shipping_area['support_cod'], $pay_fee);
    		}
    		else
    		{
    			/* 不存在实体商品 */
    			$payment_list = available_payment_list1(false);
    		}
    	}else 
    	{
        /* 取得可用的支付方式列表 */
        if (exist_real_goods($order_id))
        {
            /* 存在实体商品 */
            $region_id_list = array(
                $order['country'], $order['province'], $order['city'], $order['district']
            );
            $shipping_area = shipping_area_info($order['shipping_id'], $region_id_list);
			if(isset($shipping_area['support_cod'])&&$shipping_area['support_cod'] == 1)
			{
				$pay_fee = $shipping_area['pay_fee'];
			}else
			{
				$pay_fee = 0;
			}
           // $pay_fee = ($shipping_area['support_cod'] == 1) ? $shipping_area['pay_fee'] : 0;
			if(isset($shipping_area['support_cod']))
			{
				$payment_list = available_payment_list($shipping_area['support_cod'], $pay_fee);
			}else
			{
				$payment_list = available_payment_list(0, $pay_fee);
			}
            
        }
        else
        {
            /* 不存在实体商品 */
            $payment_list = available_payment_list(false);
        }
    	}
        /* 过滤掉使用余额支付 */
        foreach ($payment_list as $key => $payment)
        {
            if ($payment['pay_code'] == 'balance')
            {
                unset($payment_list[$key]);
            }
        }
        $smarty->assign('payment_list', $payment_list);
    }

    // 选择包装、贺卡
    elseif ('other' == $step)
    {
        /* 查询是否存在实体商品 */
        $exist_real_goods = exist_real_goods($order_id);
        $smarty->assign('exist_real_goods', $exist_real_goods);

        if ($exist_real_goods)
        {
            /* 取得包装列表 */
            $smarty->assign('pack_list', pack_list());

            /* 取得贺卡列表 */
            $smarty->assign('card_list', card_list());
        }
    }

    // 费用
    elseif ('money' == $step)
    {
        /* 查询是否存在实体商品 */
        $exist_real_goods = exist_real_goods($order_id);
        $smarty->assign('exist_real_goods', $exist_real_goods);

        /* 取得用户信息 */
        if ($order['user_id'] > 0)
        {
            $user = user_info($order['user_id']);

            /* 计算可用余额 */
            $smarty->assign('available_user_money', $order['surplus'] + $user['user_money']);

            /* 计算可用积分 */
            $smarty->assign('available_pay_points', $order['integral'] + $user['pay_points']);

            /* 取得用户可用现金卷 */
            $user_bonus = user_bonus($order['user_id'], $order['goods_amount']);
            if ($order['bonus_id'] > 0)
            {
                $bonus = bonus_info($order['bonus_id']);
                $user_bonus[] = $bonus;
            }
            $smarty->assign('available_bonus', $user_bonus);
        }
    }

    // 发货后修改配送方式和发货单号
    elseif ('invoice' == $step)
    {
        /* 如果不存在实体商品 */
        if (!exist_real_goods($order_id))
        {
            die ('Hacking Attemp');
        }

        $arelist = $db->getAll("SELECT areaid,areaname FROM ".$ecs->table('area')." WHERE AreaExchangeRateId='".$cart_rate."'   AND state=1  ");

        $smarty->assign('arealist', $arelist); //选择哪个店发货

        /* 取得可用的配送方式列表 */
        $region_id_list = array(
            $order['country'], $order['province'], $order['city'], $order['district']
        );

        $moren = 0;
        $shipping_list = available_shipping_list($region_id_list,$cart_rate);
       
        /* 取得配送费用 */
        $total = order_weight_price($order_id);
        foreach ($shipping_list AS $key => $shipping)
        {
            $shipping_fee = shipping_fee($shipping['shipping_code'],
                unserialize($shipping['configure']), $total['weight'], $total['amount'], $total['number']);
            $shipping_list[$key]['shipping_fee'] = $shipping_fee;
            $shipping_list[$key]['format_shipping_fee'] = price_format($shipping_fee);
            if(isset($shipping['configure']['free_money']))
            {
            	if(!$shipping['configure']['free_money']){
            		$shipping['configure']['free_money'] = 0;
            	}
            	//$shipping_list[$key]['free_money'] = price_format($shipping['configure']['free_money']);
            }
        }
        $smarty->assign('shipping_list', $shipping_list);
    }

    /* 显示模板 */
    assign_query_info();
    $smarty->display('order_step.htm');
}

/*------------------------------------------------------ */
//-- 处理
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'process')
{
    /* 取得参数 func */
    $func = isset($_GET['func']) ? $_GET['func'] : '';

    /* 删除订单商品 */
    if ('drop_order_goods' == $func)
    {
		
    	$nav1 = $db->GetOne ( 'SELECT areaid FROM ' . $ecs->table ( 'admin_user' ) . " WHERE user_id = '" . $_SESSION ['admin_id'] . "'" );
    	if ($nav1>0) {
    	
    	}else
    	{
        /* 检查权限 */
        admin_priv('order_edit');
    	}
        /* 取得参数 */
        $rec_id = intval($_GET['rec_id']);
        $step_act = $_GET['step_act'];
        $order_id = intval($_GET['order_id']);

        $order_goods = $GLOBALS['db']->getRow("select * from ".$GLOBALS['ecs']->table('order_goods')." where rec_id = ".$rec_id);
$txt = '订单ID'.$order_id.'商品ID'.$order_goods['goods_id'].'删除';
                admin_log($txt, 'remove', 'goods');

        /* 如果使用库存，且下订单时减库存，则修改库存 */
        if ($_CFG['use_storage'] == '1' && $_CFG['stock_dec_time'] == SDT_PLACE)
        {
             /*$goods = $db->getRow("SELECT goods_id, goods_number FROM " . $ecs->table('order_goods') . " WHERE rec_id = " . $rec_id );
             $sql = "UPDATE " . $ecs->table('goods') .
                    " SET `goods_number` = goods_number + '" . $goods['goods_number'] . "' " .
                    " WHERE `goods_id` = '" . $goods['goods_id'] . "' LIMIT 1";
             $db->query($sql);*/
        }
        if ($order_goods['extension_code'] == 'package_buy')
        {
            $sql = "DELETE FROM " . $GLOBALS['ecs']->table('order_goods') .
                " WHERE  rec_id = ".$rec_id." and order_id = ".$order_id;
            $sqlall = "DELETE FROM " . $GLOBALS['ecs']->table('order_goods') .
                " WHERE extension_code='package_buy".$order_goods['goods_id']."' and order_id = ".$order_id;
            $GLOBALS['db']->query($sqlall);//级联删除购物车中礼包商品
            $db->query($sql);
        }elseif ($order_goods['extension_code'] == 'package_buy_all')
        {
        	$sql = "DELETE FROM " . $GLOBALS['ecs']->table('order_goods') .
        	" WHERE  rec_id = ".$rec_id." and order_id = ".$order_id;
        	 $sqlall = "DELETE FROM " . $GLOBALS['ecs']->table('order_goods') .
                " WHERE activity_p='".$order_goods['activity_p']."' and order_id = ".$order_id;
        	$GLOBALS['db']->query($sqlall);//级联删除购物车中礼包商品
        	$db->query($sql);
        }
        else{
            if(strstr($order_goods['extension_code'], 'package_buy')){

            }else{

                $sql = "DELETE FROM " . $ecs->table('order_goods') .
                    " WHERE rec_id = '$rec_id' LIMIT 1";
                $db->query($sql);
            }
        }
		

        /* 更新商品总金额和订单总金额 */
        update_order($order_id, array('goods_amount' => order_amount($order_id)));
        update_order_amount($order_id);

        /* 跳回订单商品 */
        ecs_header("Location: order.php?act=" . $step_act . "&order_id=" . $order_id . "&step=goods\n");
        exit;
    }

    /* 取消刚添加或编辑的订单 */
    elseif ('cancel_order' == $func)
    {
        $step_act = $_GET['step_act'];
        $order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
        if ($step_act == 'add')
        {
            /* 如果是添加，删除订单，返回订单列表 */
            if ($order_id > 0)
            {
                $sql = "DELETE FROM " . $ecs->table('order_info') .
                        " WHERE order_id = '$order_id' LIMIT 1";
                $db->query($sql);
            }
            ecs_header("Location: order.php?act=list\n");
            exit;
        }
        else
        {
            /* 如果是编辑，返回订单信息 */
            ecs_header("Location: order.php?act=info&order_id=" . $order_id . "\n");
            exit;
        }
    }

    /* 编辑订单时由于订单已付款且金额减少而退款 */
    elseif ('refund' == $func)
    {
        /* 处理退款 */
        $order_id       = $_REQUEST['order_id'];
        $refund_type    = $_REQUEST['refund'];
        $refund_note    = $_REQUEST['refund_note'];
        $refund_amount  = $_REQUEST['refund_amount'];
        $order          = order_info($order_id);
        order_refund($order, $refund_type, $refund_note, $refund_amount);

        /* 修改应付款金额为0，已付款金额减少 $refund_amount */
        update_order($order_id, array('order_amount' => 0, 'money_paid' => $order['money_paid'] - $refund_amount));

        /* 返回订单详情 */
        ecs_header("Location: order.php?act=info&order_id=" . $order_id . "\n");
        exit;
    }

    /* 载入退款页面 */
    elseif ('load_refund' == $func)
    {
        $refund_amount = floatval($_REQUEST['refund_amount']);
        $smarty->assign('refund_amount', $refund_amount);
        $smarty->assign('formated_refund_amount', price_format($refund_amount));

        $anonymous = $_REQUEST['anonymous'];
        $smarty->assign('anonymous', $anonymous); // 是否匿名

        $order_id = intval($_REQUEST['order_id']);
        $smarty->assign('order_id', $order_id); // 订单id

        /* 显示模板 */
        $smarty->assign('ur_here', $_LANG['refund']);
        assign_query_info();
        $smarty->display('order_refund.htm');
    }

    else
    {
        die('invalid params');
    }
}

/*------------------------------------------------------ */
//-- 合并订单
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'merge')
{
    /* 检查权限 */
    admin_priv('order_os_edit');

    /* 取得满足条件的订单 */
    $sql = "SELECT o.order_sn, o.tel,o.mobile " .
            "FROM " . $ecs->table('order_info') . " AS o " .
            "WHERE  " .
            " o.extension_code = '' AND shipping_status = '0' " ;
			
    $smarty->assign('order_list', $db->getAll($sql));

    /* 模板赋值 */
    $smarty->assign('ur_here', $_LANG['04_merge_order']);
    $smarty->assign('action_link', array('href' => 'order.php?act=list', 'text' => $_LANG['02_order_list']));

    /* 显示模板 */
    assign_query_info();
    $smarty->display('merge_order.htm');
}

/*------------------------------------------------------ */
//-- 订单打印模板（载入页面）
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'templates')
{
    /* 检查权限 */
    admin_priv('order_os_edit');

    /* 读入订单打印模板文件 */
    $file_path    = ROOT_PATH. DATA_DIR . '/order_prints.html';
    $file_content = file_get_contents($file_path);
    @fclose($file_content);

    include_once(ROOT_PATH."includes/fckeditor/fckeditor.php");

    /* 编辑器 */
    $editor = new FCKeditor('FCKeditor1');
    $editor->BasePath   = "../includes/fckeditor/";
    $editor->ToolbarSet = "Normal";
    $editor->Width      = "95%";
    $editor->Height     = "500";
    $editor->Value      = $file_content;

    $fckeditor = $editor->CreateHtml();
    $smarty->assign('fckeditor', $fckeditor);

    /* 模板赋值 */
    $smarty->assign('ur_here',      $_LANG['edit_order_templates']);
    $smarty->assign('action_link',  array('href' => 'order.php?act=list', 'text' => $_LANG['02_order_list']));
    $smarty->assign('act', 'edit_templates');

    /* 显示模板 */
    assign_query_info();
    $smarty->display('order_templates.htm');
}
/*------------------------------------------------------ */
//-- 订单打印模板（提交修改）
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'edit_templates')
{
    /* 更新模板文件的内容 */
    $file_name = @fopen('../' . DATA_DIR . '/order_prints.html', 'w+');
    @fwrite($file_name, stripslashes($_POST['FCKeditor1']));
    @fclose($file_name);

    /* 提示信息 */
    $link[] = array('text' => $_LANG['back_list'], 'href'=>'order.php?act=list');
    sys_msg($_LANG['edit_template_success'], 0, $link);
}

/*------------------------------------------------------ */
//-- 操作订单状态（载入页面）
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'operate')
{
	
    $order_id = '';
    /* 检查权限 */
    admin_priv('order_os_edit');

    /* 取得订单id（可能是多个，多个sn）和操作备注（可能没有） */
    if(isset($_REQUEST['order_id']))
    {
        $order_id= $_REQUEST['order_id'];
    }
    $batch          = isset($_REQUEST['batch']); // 是否批处理
    $action_note    = isset($_REQUEST['action_note']) ? trim($_REQUEST['action_note']) : '';
	if(isset($_POST['change_area']))
	{
		
		$operation      = 'change_area';
		$action_note = $_POST['area_id'];
	}
    /* 确认 */
    elseif (isset($_POST['confirm']))
    {
    	
    	$require_note   = false;
        $action         = $_LANG['op_confirm'];
        $operation      = 'confirm';
    }
    /* 付款 */
    elseif (isset($_POST['pay']))
    {
        /* 检查权限 */
        admin_priv('order_ps_edit');
        $require_note   = $_CFG['order_pay_note'] == 1;
        $action         = $_LANG['op_pay'].'       <span style="color:red">銀行轉賬付款。支付方式請修改</span>';
        $operation      = 'pay';
    }
    /* 未付款 */
    elseif (isset($_POST['unpay']))
    {
        /* 检查权限 */
        admin_priv('order_ps_edit');

        $require_note   = $_CFG['order_unpay_note'] == 1;
        $order          = order_info($order_id);
        if ($order['money_paid'] > 0)
        {
            $show_refund = true;
        }
        $anonymous      = $order['user_id'] == 0;
        $action         = $_LANG['op_unpay'];
        $operation      = 'unpay';
    }
    /* 配货 */
    elseif (isset($_POST['prepare']))
    {
        $require_note   = false;
        $action         = $_LANG['op_prepare'];
        $operation      = 'prepare';
    }
    /* 分单 */
    elseif (isset($_POST['ship']))
    {
        /* 查询：检查权限 */
        admin_priv('order_ss_edit');

        $order_id = intval(trim($order_id));
        $action_note = trim($action_note);

        /* 查询：根据订单id查询订单信息 */
        if (!empty($order_id))
        {
            $order = order_info($order_id);
        }
        else
        {
            die('order does not exist');
        }

        /* 查询：根据订单是否完成 检查权限 */
        if (order_finished($order))
        {
            admin_priv('order_view_finished');
        }
        else
        {
            admin_priv('order_view');
        }

        /* 查询：如果管理员属于某个办事处，检查该订单是否也属于这个办事处 */
        $sql = "SELECT agency_id FROM " . $ecs->table('admin_user') . " WHERE user_id = '$_SESSION[admin_id]'";
        $agency_id = $db->getOne($sql);
        if ($agency_id > 0)
        {
            if ($order['agency_id'] != $agency_id)
            {
                sys_msg($_LANG['priv_error'], 0);
            }
        }

        /* 查询：取得用户名 */
        if ($order['user_id'] > 0)
        {
            $user = user_info($order['user_id']);
            if (!empty($user))
            {
                $order['user_name'] = $user['user_name'];
            }
        }

        /* 查询：取得区域名 */
        $sql = "SELECT concat(IFNULL(c.region_name, ''), '  ', IFNULL(p.region_name, ''), " .
                    "'  ', IFNULL(t.region_name, ''), '  ', IFNULL(d.region_name, '')) AS region " .
                "FROM " . $ecs->table('order_info') . " AS o " .
                    "LEFT JOIN " . $ecs->table('region') . " AS c ON o.country = c.region_id " .
                    "LEFT JOIN " . $ecs->table('region') . " AS p ON o.province = p.region_id " .
                    "LEFT JOIN " . $ecs->table('region') . " AS t ON o.city = t.region_id " .
                    "LEFT JOIN " . $ecs->table('region') . " AS d ON o.district = d.region_id " .
                "WHERE o.order_id = '$order[order_id]'";
        $order['region'] = $db->getOne($sql);

        /* 查询：其他处理 */
        $order['order_time']    = local_date($_CFG['time_format'], $order['add_time']);
        $order['invoice_no']    = $order['shipping_status'] == SS_UNSHIPPED || $order['shipping_status'] == SS_PREPARING ? $_LANG['ss'][SS_UNSHIPPED] : $order['invoice_no'];

        /* 查询：是否保价 */
        $order['insure_yn'] = empty($order['insure_fee']) ? 0 : 1;
        
        /* 查询：是否存在实体商品 */
        $exist_real_goods = exist_real_goods($order_id);
       
        /* 查询：取得订单商品 */
        $_goods = get_order_goods(array('order_id' => $order['order_id'], 'order_sn' =>$order['order_sn']));
		
        $attr = $_goods['attr'];
        $goods_list = $_goods['goods_list'];
        unset($_goods);

        /* 查询：商品已发货数量 此单可发货数量 */
        if ($goods_list)
        {
            foreach ($goods_list as $key=>$goods_value)
            {
                if (!$goods_value['goods_id'])
                {
                    continue;
                }

                /* 超级礼包 */
                if (($goods_value['extension_code'] == 'package_buy') && (count($goods_value['package_goods_list']) > 0))
                {
                    $goods_list[$key]['package_goods_list'] = package_goods($goods_value['package_goods_list'], $goods_value['goods_number'], $goods_value['order_id'], $goods_value['extension_code'], $goods_value['goods_id']);

                    foreach ($goods_list[$key]['package_goods_list'] as $pg_key => $pg_value)
                    {
                        $goods_list[$key]['package_goods_list'][$pg_key]['readonly'] = '';
                        /* 使用库存 是否缺货 */
                        if ($pg_value['storage'] <= 0 && $_CFG['use_storage'] == '1' && $_CFG['stock_dec_time'] == SDT_SHIP)
                        {
                            $goods_list[$key]['package_goods_list'][$pg_key]['send'] = $_LANG['act_good_vacancy'];
                            $goods_list[$key]['package_goods_list'][$pg_key]['readonly'] = 'readonly="readonly"';
                        }
                        /* 将已经全部发货的商品设置为只读 */
                        elseif ($pg_value['send'] <= 0)
                        {
                            $goods_list[$key]['package_goods_list'][$pg_key]['send'] = $_LANG['act_good_delivery'];
                            $goods_list[$key]['package_goods_list'][$pg_key]['readonly'] = 'readonly="readonly"';
                        }
                    }
                }
                else
                {
                    $goods_list[$key]['sended'] = $goods_value['send_number'];
                    $goods_list[$key]['send'] = $goods_value['goods_number'] - $goods_value['send_number'];

                    $goods_list[$key]['readonly'] = '';
                    /* 是否缺货 */
                    if ($goods_value['storage'] <= 0 && $_CFG['use_storage'] == '1'  && $_CFG['stock_dec_time'] == SDT_SHIP)
                    {
                        $goods_list[$key]['send'] = $_LANG['act_good_vacancy'];
                        $goods_list[$key]['readonly'] = 'readonly="readonly"';
                    }
                    elseif ($goods_list[$key]['send'] <= 0)
                    {
                        $goods_list[$key]['send'] = $_LANG['act_good_delivery'];
                        $goods_list[$key]['readonly'] = 'readonly="readonly"';
                    }
                }
            }
        }

        /* 模板赋值 */
        $smarty->assign('order', $order);
        $smarty->assign('exist_real_goods', $exist_real_goods);
        $smarty->assign('goods_attr', $attr);
        $smarty->assign('goods_list', $goods_list);
        $smarty->assign('order_id', $order_id); // 订单id
        $smarty->assign('operation', 'split'); // 订单id
        $smarty->assign('action_note', $action_note); // 发货操作信息

        $suppliers_list = get_suppliers_list();
        $suppliers_list_count = count($suppliers_list);
        $smarty->assign('suppliers_name', suppliers_list_name()); // 取供货商名
        $smarty->assign('suppliers_list', ($suppliers_list_count == 0 ? 0 : $suppliers_list)); // 取供货商列表

        /* 显示模板 */
        $smarty->assign('ur_here', $_LANG['order_operate'] . $_LANG['op_split']);
        assign_query_info();
        $smarty->display('order_delivery_info.htm');
        exit;
    }
    /* 未发货 */
    elseif (isset($_POST['unship']))
    {
        /* 检查权限 */
        admin_priv('order_ss_edit');

        $require_note   = $_CFG['order_unship_note'] == 1;
        $action         = $_LANG['op_unship'];
        $operation      = 'unship';
    }
    /* 收货确认 */
    elseif (isset($_POST['receive']))
    {
        $require_note   = $_CFG['order_receive_note'] == 1;
        $action         = $_LANG['op_receive'];
        $operation      = 'receive';
    }
    /* 取消 */
    elseif (isset($_POST['cancel']))
    {
        $require_note   = $_CFG['order_cancel_note'] == 1;
        $action         = $_LANG['op_cancel'];
        $operation      = 'cancel';
        $show_cancel_note   = true;
        $order          = order_info($order_id);
        if ($order['money_paid'] > 0)
        {
            $show_refund = true;
        }
        $anonymous      = $order['user_id'] == 0;
    }
    /* 无效 */
    elseif (isset($_POST['invalid']))
    {
        $require_note   = $_CFG['order_invalid_note'] == 1;
        $action         = $_LANG['op_invalid'];
        $operation      = 'invalid';
    }
    /* 售后 */
    elseif (isset($_POST['after_service']))
    {
        $require_note   = true;
        $action         = $_LANG['op_after_service'];
        $operation      = 'after_service';
    }
    /* 退货 */
    elseif (isset($_POST['return']))
    {
    	if($order['areaid']){
    		$order['rateid'] = $GLOBALS['db']->getOne("select AreaExchangeRateId from ".$GLOBALS['ecs']->table('area')." where areaid =".$order['areaid']);
    	}else{
    		$order['rateid'] = 0;
    	}
    	 
    	$smarty->assign('rate_list1', $GLOBALS['db']->getAll("select * from ".$GLOBALS['ecs']->table('area_exchange_rate')));
    	$smarty->assign('arealist1', $GLOBALS['db']->getAll("select * from ".$GLOBALS['ecs']->table('area')." where AreaExchangeRateId = ".$order['rateid']));
        $require_note   = $_CFG['order_return_note'] == 1;
        $order          = order_info($order_id);
        if ($order['money_paid'] > 0)
        {
            $show_refund = true;
        }
        $anonymous      = $order['user_id'] == 0;
        $action         = $_LANG['op_return'];
        $operation      = 'return';

    }
    /* 指派 */
    elseif (isset($_POST['assign']))
    {
        /* 取得参数 */
        $new_agency_id  = isset($_POST['agency_id']) ? intval($_POST['agency_id']) : 0;
        if ($new_agency_id == 0)
        {
            sys_msg($_LANG['js_languages']['pls_select_agency']);
        }

        /* 查询订单信息 */
        $order = order_info($order_id);

        /* 如果管理员属于某个办事处，检查该订单是否也属于这个办事处 */
        $sql = "SELECT agency_id FROM " . $ecs->table('admin_user') . " WHERE user_id = '$_SESSION[admin_id]'";
        $admin_agency_id = $db->getOne($sql);
        if ($admin_agency_id > 0)
        {
            if ($order['agency_id'] != $admin_agency_id)
            {
                sys_msg($_LANG['priv_error']);
            }
        }

        /* 修改订单相关所属的办事处 */
        if ($new_agency_id != $order['agency_id'])
        {
            $query_array = array('order_info', // 更改订单表的供货商ID
                                 'delivery_order', // 更改订单的发货单供货商ID
                                 'back_order'// 更改订单的退货单供货商ID
            );
            foreach ($query_array as $value)
            {
                $db->query("UPDATE " . $ecs->table($value) . " SET agency_id = '$new_agency_id' " .
                    "WHERE order_id = '$order_id'");

            }
        }

        /* 操作成功 */
        $links[] = array('href' => 'order.php?act=list&' . list_link_postfix(), 'text' => $_LANG['02_order_list']);
        sys_msg($_LANG['act_ok'], 0, $links);
    }
    /* 指派店鋪 */
    elseif (isset($_POST['assign_area']))
    {
        /* 取得参数 */
        $area_id  = isset($_POST['area_id']) ? intval($_POST['area_id']) : 0;
        if ($area_id == 0)
        {
            sys_msg($_LANG['js_languages']['pls_select_agency']);
        }
        $db->query("UPDATE " . $ecs->table('order_info') . " SET areaid = '$area_id' " .
                    "WHERE order_id = '$order_id'");
        $sql = "select order_sn,order_status,shipping_status,pay_status from ".$ecs->table('order_info')." where order_id = ".$order_id;
        $order_in = $db->getRow($sql);
        $sql = "select areaname from ".$ecs->table('area')." where areaid='".$area_id."'";
        $areanames = $db->getOne($sql);
        /* 记录log */
        order_action($order_in['order_sn'], $order_in['order_status'], $order_in['shipping_status'], $order_in['pay_status'], '訂單指派店鋪'.$areanames);

        /* 操作成功 */
        $links[] = array('href' => 'order.php?act=list&' . list_link_postfix(), 'text' => $_LANG['02_order_list']);
        sys_msg($_LANG['act_ok'], 0, $links);
    }
    /* 订单删除 */
    elseif (isset($_POST['remove']))
    {
        $require_note = false;
        $operation = 'remove';
        if (!$batch)
        {
            /* 检查能否操作 */
            $order = order_info($order_id);
            $operable_list = operable_list($order);
            if (!isset($operable_list['remove']))
            {
                die('Hacking attempt');
            }

            /* 删除订单 */
            $db->query("DELETE FROM ".$ecs->table('order_info'). " WHERE order_id = '$order_id'");
            $db->query("DELETE FROM ".$ecs->table('order_goods'). " WHERE order_id = '$order_id'");
            $db->query("DELETE FROM ".$ecs->table('order_action'). " WHERE order_id = '$order_id'");
            $db->query("DELETE FROM ".$ecs->table('receipt'). " WHERE order_id = '$order_id'");
            $action_array = array('delivery', 'back');
            del_delivery($order_id, $action_array);

            /* todo 记录日志 */
            admin_log($order['order_sn'], 'remove', 'order');

            /* 返回 */
            sys_msg($_LANG['order_removed'], 0, array(array('href'=>'order.php?act=list&' . list_link_postfix(), 'text' => $_LANG['return_list'])));
        }
    }
    /* 发货单删除 */
    elseif (isset($_REQUEST['remove_invoice']))
    {
        // 删除发货单
        $delivery_id=$_REQUEST['delivery_id'];
        $delivery_id = is_array($delivery_id) ? $delivery_id : array($delivery_id);

        foreach($delivery_id as $value_is)
        {
            $value_is = intval(trim($value_is));

            // 查询：发货单信息
            $delivery_order = delivery_order_info($value_is);

            // 如果status不是退货
            if ($delivery_order['status'] != 1)
            {
                /* 处理退货 */
                delivery_return_goods($value_is, $delivery_order);
            }

            // 如果status是已发货并且发货单号不为空
            if ($delivery_order['status'] == 0 && $delivery_order['invoice_no'] != '')
            {
                /* 更新：删除订单中的发货单号 */
                del_order_invoice_no($delivery_order['order_id'], $delivery_order['invoice_no']);
            }

            // 更新：删除发货单
            $sql = "DELETE FROM ".$ecs->table('delivery_order'). " WHERE delivery_id = '$value_is'";
            $db->query($sql);
        }

        /* 返回 */
        sys_msg($_LANG['tips_delivery_del'], 0, array(array('href'=>'order.php?act=delivery_list' , 'text' => $_LANG['return_list'])));
    }
     /* 退货单删除 */
    elseif (isset($_REQUEST['remove_back']))
    {
        $back_id = $_REQUEST['back_id'];
        /* 删除退货单 */
        if(is_array($back_id))
        {
        foreach ($back_id as $value_is)
            {
                $sql = "DELETE FROM ".$ecs->table('back_order'). " WHERE back_id = '$value_is'";
                $db->query($sql);
            }
        }
        else
        {
            $sql = "DELETE FROM ".$ecs->table('back_order'). " WHERE back_id = '$back_id'";
            $db->query($sql);
        }
        /* 返回 */
        sys_msg($_LANG['tips_back_del'], 0, array(array('href'=>'order.php?act=back_list' , 'text' => $_LANG['return_list'])));
    }
    /* 批量打印订单 */
    elseif (isset($_POST['print']))
    {
        if (empty($_POST['order_id']))
        {
            sys_msg($_LANG['pls_select_order']);
        }

        /* 赋值公用信息 */
        $smarty->assign('shop_name',    $_CFG['shop_name']);
        $smarty->assign('shop_url',     $ecs->url());
        $smarty->assign('shop_address', $_CFG['shop_address']);
        $smarty->assign('service_phone',$_CFG['service_phone']);
        $smarty->assign('print_time',   local_date($_CFG['time_format']));
        $smarty->assign('action_user',  $_SESSION['admin_name']);

        $html = '';
        $order_sn_list = explode(',', $_POST['order_id']);
        foreach ($order_sn_list as $order_sn)
        {
            /* 取得订单信息 */
            $order = order_info(0, $order_sn);
            if (empty($order))
            {
                continue;
            }

            /* 根据订单是否完成检查权限 */
            if (order_finished($order))
            {
                if (!admin_priv('order_view_finished', '', false))
                {
                    continue;
                }
            }
            else
            {
                if (!admin_priv('order_view', '', false))
                {
                    continue;
                }
            }

            /* 如果管理员属于某个办事处，检查该订单是否也属于这个办事处 */
            $sql = "SELECT agency_id FROM " . $ecs->table('admin_user') . " WHERE user_id = '$_SESSION[admin_id]'";
            $agency_id = $db->getOne($sql);
            if ($agency_id > 0)
            {
                if ($order['agency_id'] != $agency_id)
                {
                    continue;
                }
            }

            /* 取得用户名 */
            if ($order['user_id'] > 0)
            {
                $user = user_info($order['user_id']);
                if (!empty($user))
                {
                    $order['user_name'] = $user['user_name'];
                }
            }

            /* 取得区域名 */
            $sql = "SELECT concat(IFNULL(c.region_name, ''), '  ', IFNULL(p.region_name, ''), " .
                        "'  ', IFNULL(t.region_name, ''), '  ', IFNULL(d.region_name, '')) AS region " .
                    "FROM " . $ecs->table('order_info') . " AS o " .
                        "LEFT JOIN " . $ecs->table('region') . " AS c ON o.country = c.region_id " .
                        "LEFT JOIN " . $ecs->table('region') . " AS p ON o.province = p.region_id " .
                        "LEFT JOIN " . $ecs->table('region') . " AS t ON o.city = t.region_id " .
                        "LEFT JOIN " . $ecs->table('region') . " AS d ON o.district = d.region_id " .
                    "WHERE o.order_id = '$order[order_id]'";
            $order['region'] = $db->getOne($sql);

            /* 其他处理 */
            $order['order_time']    = local_date($_CFG['time_format'], $order['add_time']);
            $order['pay_time']      = $order['pay_time'] > 0 ?
                local_date($_CFG['time_format'], $order['pay_time']) : $_LANG['ps'][PS_UNPAYED];
            $order['shipping_time'] = $order['shipping_time'] > 0 ?
                local_date($_CFG['time_format'], $order['shipping_time']) : $_LANG['ss'][SS_UNSHIPPED];
            $order['status']        = $_LANG['os'][$order['order_status']] . ',' . $_LANG['ps'][$order['pay_status']] . ',' . $_LANG['ss'][$order['shipping_status']];
            $order['invoice_no']    = $order['shipping_status'] == SS_UNSHIPPED || $order['shipping_status'] == SS_PREPARING ? $_LANG['ss'][SS_UNSHIPPED] : $order['invoice_no'];

            /* 此订单的发货备注(此订单的最后一条操作记录) */
            $sql = "SELECT action_note FROM " . $ecs->table('order_action').
                   " WHERE order_id = '$order[order_id]' AND shipping_status = 1 ORDER BY log_time DESC";
            $order['invoice_note'] = $db->getOne($sql);

            /* 参数赋值：订单 */
            $smarty->assign('order', $order);

            /* 取得订单商品 */
            $goods_list = array();
            $goods_attr = array();
            $sql = "SELECT o.*, g.goods_number AS storage, o.goods_attr, IFNULL(b.brand_name, '') AS brand_name " .
                    "FROM " . $ecs->table('order_goods') . " AS o ".
                    "LEFT JOIN " . $ecs->table('goods') . " AS g ON o.goods_id = g.goods_id " .
                    "LEFT JOIN " . $ecs->table('brand') . " AS b ON g.brand_id = b.brand_id " .
                    "WHERE o.order_id = '$order[order_id]' ";
            $res = $db->query($sql);
            while ($row = $db->fetchRow($res))
            {
                /* 虚拟商品支持 */
                if ($row['is_real'] == 0)
                {
                    /* 取得语言项 */
                    $filename = ROOT_PATH . 'plugins/' . $row['extension_code'] . '/languages/common_' . $_CFG['lang'] . '.php';
                    if (file_exists($filename))
                    {
                        include_once($filename);
                        if (!empty($_LANG[$row['extension_code'].'_link']))
                        {
                            $row['goods_name'] = $row['goods_name'] . sprintf($_LANG[$row['extension_code'].'_link'], $row['goods_id'], $order['order_sn']);
                        }
                    }
                }

                $row['formated_subtotal']       = price_format($row['goods_price'] * $row['goods_number']);
                $row['formated_goods_price']    = price_format($row['goods_price']);

                $goods_attr[] = explode(' ', trim($row['goods_attr'])); //将商品属性拆分为一个数组
                $goods_list[] = $row;
            }

            $attr = array();
            $arr  = array();
            foreach ($goods_attr AS $index => $array_val)
            {
                foreach ($array_val AS $value)
                {
                    $arr = explode(':', $value);//以 : 号将属性拆开
                    $attr[$index][] =  @array('name' => $arr[0], 'value' => $arr[1]);
                }
            }

            $smarty->assign('goods_attr', $attr);
            $smarty->assign('goods_list', $goods_list);

            $smarty->template_dir = '../' . DATA_DIR;
            $html .= $smarty->fetch('order_prints.html') .
                '<div style="PAGE-BREAK-AFTER:always"></div>';
        }

        echo $html;
        exit;
    }
    /* 去发货 */
    elseif (isset($_POST['to_delivery']))
    {
        $url = 'order.php?act=delivery_list&order_sn='.$_REQUEST['order_sn'];

        ecs_header("Location: $url\n");
        exit;
    }

    /* 直接处理还是跳到详细页面 */
    if (($require_note && $action_note == '') || isset($show_invoice_no) || isset($show_refund))
    {

        /* 模板赋值 */
        $smarty->assign('require_note', $require_note); // 是否要求填写备注
        $smarty->assign('action_note', $action_note);   // 备注
        $smarty->assign('show_cancel_note', isset($show_cancel_note)); // 是否显示取消原因
        $smarty->assign('show_invoice_no', isset($show_invoice_no)); // 是否显示发货单号
        $smarty->assign('show_refund', isset($show_refund)); // 是否显示退款
        $smarty->assign('anonymous', isset($anonymous) ? $anonymous : true); // 是否匿名
        $smarty->assign('order_id', $order_id); // 订单id
        $smarty->assign('batch', $batch);   // 是否批处理
        $smarty->assign('operation', $operation); // 操作

        /* 显示模板 */
        $smarty->assign('ur_here', $_LANG['order_operate'] . $action);
        assign_query_info();
        $smarty->display('order_operate.htm');
    }
    else
    {
        /* 直接处理 */
        if (!$batch)
        {
            /* 一个订单 */
            ecs_header("Location: order.php?act=operate_post&order_id=" . $order_id .
                    "&operation=" . $operation . "&action_note=" . urlencode($action_note) . "\n");
            exit;
        }
        else
        {
            /* 多个订单 */
            ecs_header("Location: order.php?act=batch_operate_post&order_id=" . $order_id .
                    "&operation=" . $operation . "&action_note=" . urlencode($action_note) . "\n");
            exit;
        }
    }
}elseif($_REQUEST['act'] == 'dy')
{
	$sql = "select o.email from ecs_order_info as o where o.email not in(select email from ecs_email_list) and o.email<>'' and o.user_id=0 and o.referer='本站' and o.email like '%@%' group by o.email ";
	$lists = $GLOBALS['db']->getAll($sql);
	foreach ($lists as $key=>$value)
	{
		$hash = substr(md5(time()+$key), 1, 10);
		
		$rate_id= 4;
		$sql = "INSERT INTO " . $ecs->table('email_list') . " (email, stat, hash,rate_id) VALUES ('".$value['email']."'".", 0, '$hash',$rate_id)";
		$db->query($sql);
		echo $sql.'<br/>';
		
	}
	echo 1111111111111;die;
}

/*------------------------------------------------------ */
//-- 操作订单状态（处理批量提交）
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'batch_operate_post')//是否有发邮件问题
{
	
    /* 检查权限 */
    admin_priv('order_os_edit');

    /* 取得参数 */
    $order_id   = $_REQUEST['order_id'];        // 订单id（逗号格开的多个订单id）
    $operation  = $_REQUEST['operation'];       // 订单操作
    $action_note= $_REQUEST['action_note'];     // 操作备注

    $order_id_list = explode(',', $order_id);

    /* 初始化处理的订单sn */
    $sn_list = array();
    $sn_not_list = array();
/*修改店铺*/
    if('change_area' == $operation)
    {
    	foreach($order_id_list as $id_order)
        {
        	$sql = "select shipping_status from ".$GLOBALS['ecs']->table('order_info')." where order_sn = '".$id_order."'";
    		$s_status = $GLOBALS['db']->getOne($sql);
    		if($s_status == 0){
    			$sql = "UPDATE " . $GLOBALS['ecs']->table('order_info') .
	        	" SET areaid = " . $action_note .
	        	" WHERE order_sn = '$id_order' ";
	        	$GLOBALS['db']->query($sql);
	        	$sql="select areaname from ".$GLOBALS['ecs']->table('area')." where areaid=".$action_note;
	        	$areaname = $GLOBALS['db']->getOne($sql);
	        	order_action($id_order, OS_CONFIRMED, SS_UNSHIPPED, PS_UNPAYED, '訂單指派店鋪'.$areaname);
    		}
        }
        
    }
    /* 确认 */
    elseif ('confirm' == $operation)
    {
    	
        foreach($order_id_list as $id_order)
        {
            $sql = "SELECT * FROM " . $ecs->table('order_info') .
                " WHERE order_sn = '$id_order'" .
                " AND order_status = '" . OS_UNCONFIRMED . "'";
            $order = $db->getRow($sql);

            if($order)
            {
                 /* 检查能否操作 */
                $operable_list = operable_list($order);
                if (!isset($operable_list[$operation]))
                {
                    $sn_not_list[] = $id_order;
                    continue;
                }

                $order_id = $order['order_id'];

                /* 标记订单为已确认 */
                update_order($order_id, array('order_status' => OS_CONFIRMED, 'confirm_time' => gmtime()));
                update_order_amount($order_id);

                /* 记录log */
                order_action($order['order_sn'], OS_CONFIRMED, SS_UNSHIPPED, PS_UNPAYED, $action_note);

                /* 发送邮件 */
              
                    $tpl = get_mail_template('order_confirm');
                    $order['formated_add_time'] = local_date($GLOBALS['_CFG']['time_format'], $order['add_time']);
                    $smarty->assign('order', $order);
                    $smarty->assign('shop_name', $_CFG['shop_name']);
                    $smarty->assign('send_date', local_date($_CFG['date_format']));
                    $smarty->assign('sent_date', local_date($_CFG['date_format']));
                    $content = $smarty->fetch('str:' . $tpl['template_content']);
                   
                    
                    
                    send_mail($order['consignee'], $order['email'], $tpl['template_subject'], $content, $tpl['is_html'],false,$order['cart_rate']);
                    //send_mail($order['consignee'], '413788683@qq.com', $tpl['template_subject'], $content, $tpl['is_html'],false,$order['cart_rate']);

                $sn_list[] = $order['order_sn'];
            }
            else
            {
                $sn_not_list[] = $id_order;
            }
        }

        $sn_str = $_LANG['confirm_order'];
    }
    /* 无效 */
    elseif ('invalid' == $operation)
    {
        foreach($order_id_list as $id_order)
        {
            $sql = "SELECT * FROM " . $ecs->table('order_info') .
                " WHERE order_sn = $id_order" . order_query_sql('unpay_unship');

            $order = $db->getRow($sql);

            if($order)
            {
                 /* 检查能否操作 */
                $operable_list = operable_list($order);
                if (!isset($operable_list[$operation]))
                {
                    $sn_not_list[] = $id_order;
                    continue;
                }

                $order_id = $order['order_id'];

                /* 标记订单为“无效” */
                update_order($order_id, array('order_status' => OS_INVALID));

                /* 记录log */
                order_action($order['order_sn'], OS_INVALID, SS_UNSHIPPED, PS_UNPAYED, $action_note);

                /* 如果使用库存，且下订单时减库存，则增加库存 */
                if ($_CFG['use_storage'] == '1' && $_CFG['stock_dec_time'] == SDT_PLACE)
                {
                    change_order_goods_storage($order_id, false, SDT_PLACE);
                }

                /* 发送邮件 */
                if ($_CFG['send_invalid_email'] == '1')
                {
                    $tpl = get_mail_template('order_invalid');
                    $smarty->assign('order', $order);
                    $smarty->assign('shop_name', $_CFG['shop_name']);
                    $smarty->assign('send_date', local_date($_CFG['date_format']));
                    $smarty->assign('sent_date', local_date($_CFG['date_format']));
                    $content = $smarty->fetch('str:' . $tpl['template_content']);
                    send_mail($order['consignee'], $order['email'], $tpl['template_subject'], $content, $tpl['is_html'],false,$order['cart_rate']);
                }

                /* 退还用户余额、积分、现金卷 */
                return_user_surplus_integral_bonus($order);

                $sn_list[] = $order['order_sn'];
            }
            else
            {
                $sn_not_list[] = $id_order;
            }
        }

        $sn_str = $_LANG['invalid_order'];
    }
    elseif ('cancel' == $operation)
    {
        foreach($order_id_list as $id_order)
        {
            $sql = "SELECT * FROM " . $ecs->table('order_info') .
                " WHERE order_sn = $id_order" . order_query_sql('unpay_unship');

            $order = $db->getRow($sql);
            if($order)
            {
                 /* 检查能否操作 */
                $operable_list = operable_list($order);
                if (!isset($operable_list[$operation]))
                {
                    $sn_not_list[] = $id_order;
                    continue;
                }

                $order_id = $order['order_id'];

                /* 标记订单为“取消”，记录取消原因 */
                $cancel_note = trim($_REQUEST['cancel_note']);
                update_order($order_id, array('order_status' => OS_CANCELED, 'to_buyer' => $cancel_note));

                /* 记录log */
                order_action($order['order_sn'], OS_CANCELED, $order['shipping_status'], PS_UNPAYED, $action_note);

                /* 如果使用库存，且下订单时减库存，则增加库存 */
                if ($_CFG['use_storage'] == '1' && $_CFG['stock_dec_time'] == SDT_PLACE)
                {
                    change_order_goods_storage($order_id, false, SDT_PLACE);
                }

                /* 发送邮件 */
                if ($_CFG['send_cancel_email'] == '1')
                {
                    $tpl = get_mail_template('order_cancel');
                    $smarty->assign('order', $order);
                    $smarty->assign('shop_name', $_CFG['shop_name']);
                    $smarty->assign('send_date', local_date($_CFG['date_format']));
                    $smarty->assign('sent_date', local_date($_CFG['date_format']));
                    $content = $smarty->fetch('str:' . $tpl['template_content']);
                    send_mail($order['consignee'], $order['email'], $tpl['template_subject'], $content, $tpl['is_html'],false,$order['cart_rate']);
                }

                /* 退还用户余额、积分、现金卷 */
                return_user_surplus_integral_bonus($order);

                $sn_list[] = $order['order_sn'];
             }
            else
            {
                $sn_not_list[] = $id_order;
            }
        }

        $sn_str = $_LANG['cancel_order'];
    }
    elseif ('remove' == $operation)
    {
        foreach ($order_id_list as $id_order)
        {
            /* 检查能否操作 */
            $order = order_info('', $id_order);
            $operable_list = operable_list($order);
            if (!isset($operable_list['remove']))
            {
                $sn_not_list[] = $id_order;
                continue;
            }

            /* 删除订单 */
            $db->query("DELETE FROM ".$ecs->table('order_info'). " WHERE order_id = '$order[order_id]'");
            $db->query("DELETE FROM ".$ecs->table('order_goods'). " WHERE order_id = '$order[order_id]'");
            $db->query("DELETE FROM ".$ecs->table('order_action'). " WHERE order_id = '$order[order_id]'");
            $action_array = array('delivery', 'back');
            del_delivery($order['order_id'], $action_array);

            /* todo 记录日志 */
            admin_log($order['order_sn'], 'remove', 'order');

            $sn_list[] = $order['order_sn'];
        }

        $sn_str = $_LANG['remove_order'];
    }
    else
    {
        die('invalid params');
    }

    /* 取得备注信息 */
//    $action_note = $_REQUEST['action_note'];

    if(empty($sn_not_list))
    {
        $sn_list = empty($sn_list) ? '' : $_LANG['updated_order'] . join($sn_list, ',');
        $msg = $sn_list;
        $links[] = array('text' => $_LANG['return_list'], 'href' => 'order.php?act=list&' . list_link_postfix());
        sys_msg($msg, 0, $links);
    }
    else
    {
        $order_list_no_fail = array();
        $sql = "SELECT * FROM " . $ecs->table('order_info') .
                " WHERE order_sn " . db_create_in($sn_not_list);
        $res = $db->query($sql);
        while($row = $db->fetchRow($res))
        {
            $order_list_no_fail[$row['order_id']]['order_id'] = $row['order_id'];
            $order_list_no_fail[$row['order_id']]['order_sn'] = $row['order_sn'];
            $order_list_no_fail[$row['order_id']]['order_status'] = $row['order_status'];
            $order_list_no_fail[$row['order_id']]['shipping_status'] = $row['shipping_status'];
            $order_list_no_fail[$row['order_id']]['pay_status'] = $row['pay_status'];

            $order_list_fail = '';
            foreach(operable_list($row) as $key => $value)
            {
                if($key != $operation)
                {
                    $order_list_fail .= $_LANG['op_' . $key] . ',';
                }
            }
            $order_list_no_fail[$row['order_id']]['operable'] = $order_list_fail;
        }

        /* 模板赋值 */
        $smarty->assign('order_info', $sn_str);
        $smarty->assign('action_link', array('href' => 'order.php?act=list', 'text' => $_LANG['02_order_list']));
        $smarty->assign('order_list',   $order_list_no_fail);

        /* 显示模板 */
        assign_query_info();
        $smarty->display('order_operate_info.htm');
    }
}

/*------------------------------------------------------ */
//-- 操作订单状态（处理提交）
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'operate_post')
{
	$nav1 = $db->GetOne ( 'SELECT areaid FROM ' . $ecs->table ( 'admin_user' ) . " WHERE user_id = '" . $_SESSION ['admin_id'] . "'" );
	if($nav1 > 0 )
	{}else
	{
    /* 检查权限 */
    admin_priv('order_os_edit');
	}
    /* 取得参数 */
    $order_id   = intval(trim($_REQUEST['order_id']));        // 订单id
    $operation  = $_REQUEST['operation'];       // 订单操作

    /* 查询订单信息 */
    $order = order_info($order_id);
    
    $operable_list = operable_list($order);
    if($nav1 > 0 )
    {}else
    {
    /* 检查能否操作 */
   
    if (!isset($operable_list[$operation]))
    {
        die('Hacking attempt');
    }
    }
    /* 取得备注信息 */
    $action_note = $_REQUEST['action_note'];

    /* 初始化提示信息 */
    $msg = '';

    /* 确认 */
    if ('confirm' == $operation)
    { 
    	
        /* 标记订单为已确认 */
        update_order($order_id, array('order_status' => OS_CONFIRMED, 'confirm_time' => gmtime()));
        update_order_amount($order_id);

        /* 记录log */
        order_action($order['order_sn'], OS_CONFIRMED, SS_UNSHIPPED, PS_UNPAYED, $action_note);

        /* 如果原来状态不是“未确认”，且使用库存，且下订单时减库存，则减少库存 */
        if ($order['order_status'] != OS_UNCONFIRMED && $_CFG['use_storage'] == '1' && $_CFG['stock_dec_time'] == SDT_PLACE)
        {
            change_order_goods_storage($order_id, true, SDT_PLACE);
        }

        /* 发送邮件 */
        $cfg = $_CFG['send_confirm_email'];
        if ($cfg == '1')
        {
        	$tpl = get_mail_template('order_confirm');
            $smarty->assign('order', $order);
            
            	$smarty->assign('shop_name', $_CFG['shop_name']);
            
            $smarty->assign('send_date', local_date($_CFG['date_format']));
            $smarty->assign('sent_date', local_date($_CFG['date_format']));
            $content = $smarty->fetch('str:' . $tpl['template_content']);
           
            //send_mail($order['consignee'], '413788683@qq.com', $tpl['template_subject'], $content, $tpl['is_html'],false,$order['cart_rate']);
            if (!send_mail($order['consignee'], $order['email'], $tpl['template_subject'], $content, $tpl['is_html'],false,$order['cart_rate']))
            {
                $msg = $_LANG['send_mail_fail'];
            }
        }
    }
    /* 付款 */
    elseif ('pay' == $operation)
    {

        /* 检查权限 */
        admin_priv('order_ps_edit');
        
        /* 标记订单为已确认、已付款，更新付款时间和已支付金额，如果是货到付款，同时修改订单为“收货确认” */
        if ($order['order_status'] != OS_CONFIRMED)
        {
            $arr['order_status']    = OS_CONFIRMED;
            $arr['confirm_time']    = gmtime();
        }
        $arr['pay_status']  = PS_PAYED;
        $arr['pay_time']    = gmtime();

        $arr['money_paid']  = $order['money_paid'] + $order['order_amount'];

        $arr['dl_surplus_no'] = 0;
        $arr['fdl_surplus_no'] = 0;
        $arr['dl_surplus'] = $order['dl_surplus']+$order['dl_surplus_no'];
       //需要插入港幣非代理價格
       
       //需要插入港幣非代理價格
        $arr['dlfcmoney_area_qt']  = $order['dlfcmoney_area_qt'] + $order['fdl_surplus_no'];

        $arr['order_amount']= 0;
        $payment = payment_info($order['pay_id']);
        if ($payment['is_cod'])
        {
            $arr['shipping_status'] = SS_RECEIVED;
            $order['shipping_status'] = SS_RECEIVED;
        }


   
        update_order($order_id, $arr);

        /* 记录log */
        order_action($order['order_sn'], OS_CONFIRMED, $order['shipping_status'], PS_PAYED, $action_note);
        /* 修改打印小票付款*/
      
        $sql1 = "UPDATE ".$GLOBALS['ecs']->table('receipt').
        " SET money_paid='".$arr['money_paid']."' ".
        "WHERE order_id = '$order_id'";
       
        $GLOBALS['db']->query($sql1);
        /* 修改打印小票
         */
    }
    /* 设为未付款 */
    elseif ('unpay' == $operation)
    {
        /* 检查权限 */
        admin_priv('order_ps_edit');

        /* 标记订单为未付款，更新付款时间和已付款金额 */
        $arr = array(
            'pay_status'    => PS_UNPAYED,
            'pay_time'      => 0,
            'money_paid'    => 0,
            'order_amount'  => $order['money_paid']
        );
        update_order($order_id, $arr);

        /* todo 处理退款 */
        $refund_type = @$_REQUEST['refund'];
        $refund_note = @$_REQUEST['refund_note'];
        order_refund($order, $refund_type, $refund_note);

        /* 记录log */
        order_action($order['order_sn'], OS_CONFIRMED, SS_UNSHIPPED, PS_UNPAYED, $action_note);
    }
    /* 配货 */
    elseif ('prepare' == $operation)
    {
        /* 标记订单为已确认，配货中 */
        if ($order['order_status'] != OS_CONFIRMED)
        {
            $arr['order_status']    = OS_CONFIRMED;
            $arr['confirm_time']    = gmtime();
        }
        $arr['shipping_status']     = SS_PREPARING;
        update_order($order_id, $arr);

        /* 记录log */
        order_action($order['order_sn'], OS_CONFIRMED, SS_PREPARING, $order['pay_status'], $action_note);

        /* 清除缓存 */
        clear_cache_files();
    }
    /* 分单确认 */
    elseif ('split' == $operation)
    {
        /* 检查权限 */
        admin_priv('order_ss_edit');

        /* 定义当前时间 */
        define('GMTIME_UTC', gmtime()); // 获取 UTC 时间戳

        /* 获取表单提交数据 */
        $suppliers_id = isset($_REQUEST['suppliers_id']) ? intval(trim($_REQUEST['suppliers_id'])) : '0';
        array_walk($_REQUEST['delivery'], 'trim_array_walk');
        $delivery = $_REQUEST['delivery'];
        array_walk($_REQUEST['send_number'], 'trim_array_walk');
        array_walk($_REQUEST['send_number'], 'intval_array_walk');
        $send_number = $_REQUEST['send_number'];
        $action_note = isset($_REQUEST['action_note']) ? trim($_REQUEST['action_note']) : '';
        $delivery['user_id']  = intval($delivery['user_id']);
        $delivery['country']  = intval($delivery['country']);
        $delivery['province'] = intval($delivery['province']);
        $delivery['city']     = intval($delivery['city']);
        $delivery['district'] = intval($delivery['district']);
        $delivery['agency_id']    = intval($delivery['agency_id']);
        $delivery['insure_fee']   = floatval($delivery['insure_fee']);
        $delivery['shipping_fee'] = floatval($delivery['shipping_fee']);

        /* 订单是否已全部分单检查 */
        if ($order['order_status'] == OS_SPLITED)
        {
            /* 操作失败 */
            $links[] = array('text' => $_LANG['order_info'], 'href' => 'order.php?act=info&order_id=' . $order_id);
            sys_msg(sprintf($_LANG['order_splited_sms'], $order['order_sn'],
                    $_LANG['os'][OS_SPLITED], $_LANG['ss'][SS_SHIPPED_ING], $GLOBALS['_CFG']['shop_name']), 1, $links);
        }

        /* 取得订单商品 */
        $_goods = get_order_goods(array('order_id' => $order_id, 'order_sn' => $delivery['order_sn']));
        $goods_list = $_goods['goods_list'];

        /* 检查此单发货数量填写是否正确 合并计算相同商品和货品 */
        if (!empty($send_number) && !empty($goods_list))
        {
            $goods_no_package = array();
            foreach ($goods_list as $key => $value)
            {
                /* 去除 此单发货数量 等于 0 的商品 */
                if (!isset($value['package_goods_list']) || !is_array($value['package_goods_list']))
                {
                    // 如果是货品则键值为商品ID与货品ID的组合
                    $_key = empty($value['product_id']) ? $value['goods_id'] : ($value['goods_id'] . '_' . $value['product_id']);

                    // 统计此单商品总发货数 合并计算相同ID商品或货品的发货数
                    if (empty($goods_no_package[$_key]))
                    {
                        $goods_no_package[$_key] = $send_number[$value['rec_id']];
                    }
                    else
                    {
                        $goods_no_package[$_key] += $send_number[$value['rec_id']];
                    }

                    //去除
                    if ($send_number[$value['rec_id']] <= 0)
                    {
                        unset($send_number[$value['rec_id']], $goods_list[$key]);
                        continue;
                    }
                }
                else
                {
                    /* 组合超值礼包信息 */
                    $goods_list[$key]['package_goods_list'] = package_goods($value['package_goods_list'], $value['goods_number'], $value['order_id'], $value['extension_code'], $value['goods_id']);

                    /* 超值礼包 */
                    foreach ($value['package_goods_list'] as $pg_key => $pg_value)
                    {
                        // 如果是货品则键值为商品ID与货品ID的组合
                        $_key = empty($pg_value['product_id']) ? $pg_value['goods_id'] : ($pg_value['goods_id'] . '_' . $pg_value['product_id']);

                        //统计此单商品总发货数 合并计算相同ID产品的发货数
                        if (empty($goods_no_package[$_key]))
                        {
                            $goods_no_package[$_key] = $send_number[$value['rec_id']][$pg_value['g_p']];
                        }
                        //否则已经存在此键值
                        else
                        {
                            $goods_no_package[$_key] += $send_number[$value['rec_id']][$pg_value['g_p']];
                        }

                        //去除
                        if ($send_number[$value['rec_id']][$pg_value['g_p']] <= 0)
                        {
                            unset($send_number[$value['rec_id']][$pg_value['g_p']], $goods_list[$key]['package_goods_list'][$pg_key]);
                        }
                    }

                    if (count($goods_list[$key]['package_goods_list']) <= 0)
                    {
                        unset($send_number[$value['rec_id']], $goods_list[$key]);
                        continue;
                    }
                }

                /* 发货数量与总量不符 */
                if (!isset($value['package_goods_list']) || !is_array($value['package_goods_list']))
                {
                    $sended = order_delivery_num($order_id, $value['goods_id'], $value['product_id']);
                    if (($value['goods_number'] - $sended - $send_number[$value['rec_id']]) < 0)
                    {
                        /* 操作失败 */
                        $links[] = array('text' => $_LANG['order_info'], 'href' => 'order.php?act=info&order_id=' . $order_id);
                        sys_msg($_LANG['act_ship_num'], 1, $links);
                    }
                }
                else
                {
                    /* 超值礼包 */
                    foreach ($goods_list[$key]['package_goods_list'] as $pg_key => $pg_value)
                    {
                        if (($pg_value['order_send_number'] - $pg_value['sended'] - $send_number[$value['rec_id']][$pg_value['g_p']]) < 0)
                        {
                            /* 操作失败 */
                            $links[] = array('text' => $_LANG['order_info'], 'href' => 'order.php?act=info&order_id=' . $order_id);
                            sys_msg($_LANG['act_ship_num'], 1, $links);
                        }
                    }
                }
            }
        }
        /* 对上一步处理结果进行判断 兼容 上一步判断为假情况的处理 */
        if (empty($send_number) || empty($goods_list))
        {
            /* 操作失败 */
            $links[] = array('text' => $_LANG['order_info'], 'href' => 'order.php?act=info&order_id=' . $order_id);
            sys_msg($_LANG['act_false'], 1, $links);
        }

        /* 检查此单发货商品库存缺货情况 */
        /* $goods_list已经过处理 超值礼包中商品库存已取得 */
        $virtual_goods = array();
        $package_virtual_goods = array();
        foreach ($goods_list as $key => $value)
        {
            // 商品（超值礼包）
            if ($value['extension_code'] == 'package_buy')
            {
                foreach ($value['package_goods_list'] as $pg_key => $pg_value)
                {
                    if ($pg_value['goods_number'] < $goods_no_package[$pg_value['g_p']] && (($_CFG['use_storage'] == '1'  && $_CFG['stock_dec_time'] == SDT_SHIP) || ($_CFG['use_storage'] == '0' && $pg_value['is_real'] == 0)))
                    {
                        /* 操作失败 */
                        $links[] = array('text' => $_LANG['order_info'], 'href' => 'order.php?act=info&order_id=' . $order_id);
                        sys_msg(sprintf($_LANG['act_good_vacancy'], $pg_value['goods_name']), 1, $links);
                    }

                    /* 商品（超值礼包） 虚拟商品列表 package_virtual_goods*/
                    if ($pg_value['is_real'] == 0)
                    {
                        $package_virtual_goods[] = array(
                                       'goods_id' => $pg_value['goods_id'],
                                       'goods_name' => $pg_value['goods_name'],
                                       'num' => $send_number[$value['rec_id']][$pg_value['g_p']]
                                       );
                    }
                }
            }
            // 商品（虚货）
            elseif ($value['extension_code'] == 'virtual_card' || $value['is_real'] == 0)
            {
                $sql = "SELECT COUNT(*) FROM " . $GLOBALS['ecs']->table('virtual_card') . " WHERE goods_id = '" . $value['goods_id'] . "' AND is_saled = 0 ";
                $num = $GLOBALS['db']->GetOne($sql);
                if (($num < $goods_no_package[$value['goods_id']]) && !($_CFG['use_storage'] == '1' && $_CFG['stock_dec_time'] == SDT_PLACE))
                {
                    /* 操作失败 */
                    $links[] = array('text' => $_LANG['order_info'], 'href' => 'order.php?act=info&order_id=' . $order_id);
                    sys_msg(sprintf($GLOBALS['_LANG']['virtual_card_oos'] . '【' . $value['goods_name'] . '】'), 1, $links);
                }

                /* 虚拟商品列表 virtual_card*/
                if ($value['extension_code'] == 'virtual_card')
                {
                    $virtual_goods[$value['extension_code']][] = array('goods_id' => $value['goods_id'], 'goods_name' => $value['goods_name'], 'num' => $send_number[$value['rec_id']]);
                }
            }
            // 商品（实货）、（货品）
            else
            {
                //如果是货品则键值为商品ID与货品ID的组合
                $_key = empty($value['product_id']) ? $value['goods_id'] : ($value['goods_id'] . '_' . $value['product_id']);

                /* （实货） */
                if (empty($value['product_id']))
                {
                    $sql = "SELECT goods_number FROM " . $GLOBALS['ecs']->table('goods') . " WHERE goods_id = '" . $value['goods_id'] . "' LIMIT 0,1";
                }
                /* （货品） */
                else
                {
                    $sql = "SELECT product_number
                            FROM " . $GLOBALS['ecs']->table('products') ."
                            WHERE goods_id = '" . $value['goods_id'] . "'
                            AND product_id =  '" . $value['product_id'] . "'
                            LIMIT 0,1";
                }
                $num = $GLOBALS['db']->GetOne($sql);

                if (($num < $goods_no_package[$_key]) && $_CFG['use_storage'] == '1'  && $_CFG['stock_dec_time'] == SDT_SHIP)
                {
                    /* 操作失败 */
                    $links[] = array('text' => $_LANG['order_info'], 'href' => 'order.php?act=info&order_id=' . $order_id);
                    sys_msg(sprintf($_LANG['act_good_vacancy'], $value['goods_name']), 1, $links);
                }
            }
        }

        /* 生成发货单 */
        /* 获取发货单号和流水号 */
        $delivery['delivery_sn'] = get_delivery_sn();
        $delivery_sn = $delivery['delivery_sn'];
        /* 获取当前操作员 */
        $delivery['action_user'] = $_SESSION['admin_name'];
        /* 获取发货单生成时间 */
        $delivery['update_time'] = GMTIME_UTC;
        $delivery_time = $delivery['update_time'];
        $sql ="select add_time from ". $GLOBALS['ecs']->table('order_info') ." WHERE order_sn = '" . $delivery['order_sn'] . "'";
        $delivery['add_time'] =  $GLOBALS['db']->GetOne($sql);
        /* 获取发货单所属供应商 */
        $delivery['suppliers_id'] = $suppliers_id;
        /* 设置默认值 */
        $delivery['status'] = 2; // 正常
        $delivery['order_id'] = $order_id;
        /* 过滤字段项 */
        $filter_fileds = array(
                               'order_sn', 'add_time', 'user_id', 'how_oos', 'shipping_id', 'shipping_fee',
                               'consignee', 'address', 'country', 'province', 'city', 'district', 'sign_building',
                               'email', 'zipcode', 'tel', 'mobile', 'best_time', 'postscript', 'insure_fee',
                               'agency_id', 'delivery_sn', 'action_user', 'update_time',
                               'suppliers_id', 'status', 'order_id', 'shipping_name'
                               );
        $_delivery = array();
        foreach ($filter_fileds as $value)
        {
            $_delivery[$value] = $delivery[$value];
        }
        /* 发货单入库 */
        $query = $db->autoExecute($ecs->table('delivery_order'), $_delivery, 'INSERT', '', 'SILENT');
        $delivery_id = $db->insert_id();
        if ($delivery_id)
        {
            $delivery_goods = array();

            //发货单商品入库
            if (!empty($goods_list))
            {
            	
            	//$order['areaid']
                foreach ($goods_list as $value)
                {
                	$product_id_t = $db->getOne("SELECT product_id FROM ".$ecs->table('products')." WHERE product_sn='".$value['product_sn']."' and areaid=".$order['areaid']);
                	$value['product_id'] = $product_id_t;
                	// 商品（实货）（虚货）
                    if (empty($value['extension_code']) || $value['extension_code'] == 'virtual_card')
                    {
                        $delivery_goods = array('delivery_id' => $delivery_id,
                                                'goods_id' => $value['goods_id'],
                                                'product_id' => $value['product_id'],
                                                'product_sn' => $value['product_sn'],
                                                'goods_id' => $value['goods_id'],
                                                'goods_name' => addslashes($value['goods_name']),
                                                'brand_name' => addslashes($value['brand_name']),
                                                'goods_sn' => $value['goods_sn'],
                                                'send_number' => $send_number[$value['rec_id']],
                                                'parent_id' => 0,
                                                'is_real' => $value['is_real'],
                                                'goods_attr' => addslashes($value['goods_attr'])
                                                );

                        /* 如果是货品 */
                        if (!empty($value['product_id']))
                        {
                            $delivery_goods['product_id'] = $value['product_id'];
                        }

                        $query = $db->autoExecute($ecs->table('delivery_goods'), $delivery_goods, 'INSERT', '', 'SILENT');
                    }
                    // 商品（超值礼包）
                    elseif ($value['extension_code'] == 'package_buy')
                    {
                        foreach ($value['package_goods_list'] as $pg_key => $pg_value)
                        {
                        	$product_id_t = $db->getOne("SELECT product_id FROM ".$ecs->table('products')." WHERE product_sn='".$pg_value['product_sn']."' and areaid=".$order['areaid']);
                        	$pg_value['product_id'] = $product_id_t;
                            $delivery_pg_goods = array('delivery_id' => $delivery_id,
                                                    'goods_id' => $pg_value['goods_id'],
                                                    'product_id' => $pg_value['product_id'],
                                                    'product_sn' => $pg_value['product_sn'],
                                                    'goods_name' => $pg_value['goods_name'],
                                                    'brand_name' => '',
                                                    'goods_sn' => $pg_value['goods_sn'],
                                                    'send_number' => $send_number[$value['rec_id']][$pg_value['g_p']],
                                                    'parent_id' => $value['goods_id'], // 礼包ID
                                                    'extension_code' => $value['extension_code'], // 礼包
                                                    'is_real' => $pg_value['is_real']
                                                    );
                            $query = $db->autoExecute($ecs->table('delivery_goods'), $delivery_pg_goods, 'INSERT', '', 'SILENT');
                        }
                    }
                }
            }
        }
        else
        {
            /* 操作失败 */
            $links[] = array('text' => $_LANG['order_info'], 'href' => 'order.php?act=info&order_id=' . $order_id);
            sys_msg($_LANG['act_false'], 1, $links);
        }
        unset($filter_fileds, $delivery, $_delivery, $order_finish);

        /* 定单信息更新处理 */
        if (true)
        {
            /* 定单信息 */
            $_sended = & $send_number;
            foreach ($_goods['goods_list'] as $key => $value)
            {
                if ($value['extension_code'] != 'package_buy')
                {
                    unset($_goods['goods_list'][$key]);
                }
            }
            foreach ($goods_list as $key => $value)
            {
                if ($value['extension_code'] == 'package_buy')
                {
                    unset($goods_list[$key]);
                }
            }
            $_goods['goods_list'] = $goods_list + $_goods['goods_list'];
            unset($goods_list);

            /* 更新订单的虚拟卡 商品（虚货） */
            $_virtual_goods = isset($virtual_goods['virtual_card']) ? $virtual_goods['virtual_card'] : '';
            update_order_virtual_goods($order_id, $_sended, $_virtual_goods);

            /* 更新订单的非虚拟商品信息 即：商品（实货）（货品）、商品（超值礼包）*/
            update_order_goods($order_id, $_sended, $_goods['goods_list']);

            /* 标记订单为已确认 “发货中” */
            /* 更新发货时间 */
            $order_finish = get_order_finish($order_id);
            $shipping_status = SS_SHIPPED_ING;
            if ($order['order_status'] != OS_CONFIRMED && $order['order_status'] != OS_SPLITED && $order['order_status'] != OS_SPLITING_PART)
            {
                $arr['order_status']    = OS_CONFIRMED;
                $arr['confirm_time']    = GMTIME_UTC;
            }
            $arr['order_status'] = $order_finish ? OS_SPLITED : OS_SPLITING_PART; // 全部分单、部分分单
            $arr['shipping_status']     = $shipping_status;
            update_order($order_id, $arr);
        }

        /* 记录log */
        order_action($order['order_sn'], $arr['order_status'], $shipping_status, $order['pay_status'], $action_note);

        /* 清除缓存 */
        clear_cache_files();
    }
    /* 设为未发货 */
    elseif ('unship' == $operation)
    {
        /* 检查权限 */
        admin_priv('order_ss_edit');

        /* 标记订单为“未发货”，更新发货时间, 订单状态为“确认” */
        update_order($order_id, array('shipping_status' => SS_UNSHIPPED, 'shipping_time' => 0, 'invoice_no' => '', 'order_status' => OS_CONFIRMED));

        /* 记录log */
        order_action($order['order_sn'], $order['order_status'], SS_UNSHIPPED, $order['pay_status'], $action_note);

        /* 如果订单用户不为空，计算积分，并退回 */
        if ($order['user_id'] > 0)
        {
            /* 取得用户信息 */
            $user = user_info($order['user_id']);

            /* 计算并退回积分 */
            $integral = integral_to_give($order);
            log_account_change($order['user_id'], 0, 0, (-1) * intval($integral['rank_points']), (-1) * intval($integral['custom_points']), sprintf($_LANG['return_order_gift_integral'], $order['order_sn']));

            /* todo 计算并退回现金卷 */
            return_order_bonus($order_id);
        }

        /* 如果使用库存，则增加库存 */
        if ($_CFG['use_storage'] == '1' && $_CFG['stock_dec_time'] == SDT_SHIP)
        {
            change_order_goods_storage($order['order_id'], false, SDT_SHIP);
        }

        /* 删除发货单 */
        del_order_delivery($order_id);

        /* 将订单的商品发货数量更新为 0 */
        $sql = "UPDATE " . $GLOBALS['ecs']->table('order_goods') . "
                SET send_number = 0
                WHERE order_id = '$order_id'";
        $GLOBALS['db']->query($sql, 'SILENT');

        /* 清除缓存 */
        clear_cache_files();
    }
    /* 收货确认 */
    elseif ('receive' == $operation)
    {
        /* 标记订单为“收货确认”，如果是货到付款，同时修改订单为已付款 */
        $arr = array('shipping_status' => SS_RECEIVED, 'confirm_time ' => gmtime());
        $payment = payment_info($order['pay_id']);
        if ($payment['is_cod'])
        {
            $arr['pay_status'] = PS_PAYED;
            $order['pay_status'] = PS_PAYED;
        }
        update_order($order_id, $arr);

        /* 记录log */
        order_action($order['order_sn'], $order['order_status'], SS_RECEIVED, $order['pay_status'], $action_note);
    }
    /* 取消 */
    elseif ('cancel' == $operation)
    {
        /* 标记订单为“取消”，记录取消原因 */
        $cancel_note = isset($_REQUEST['cancel_note']) ? trim($_REQUEST['cancel_note']) : '';
        $arr = array(
            'order_status'  => OS_CANCELED,
            'to_buyer'      => $cancel_note,
            'pay_status'    => PS_UNPAYED,
            'pay_time'      => 0,
            'money_paid'    => 0,
            'order_amount'  => $order['money_paid']
        );
        update_order($order_id, $arr);

        /* todo 处理退款 */
        if ($order['money_paid'] > 0)
        {
            $refund_type = $_REQUEST['refund'];
            $refund_note = $_REQUEST['refund_note'];
            order_refund($order, $refund_type, $refund_note);
        }

        /* 记录log */
        order_action($order['order_sn'], OS_CANCELED, $order['shipping_status'], PS_UNPAYED, $action_note);

        /* 如果使用库存，且下订单时减库存，则增加库存 */
        if ($_CFG['use_storage'] == '1' && $_CFG['stock_dec_time'] == SDT_PLACE)
        {
            change_order_goods_storage($order_id, false, SDT_PLACE);
        }

        /* 退还用户余额、积分、现金卷 */
        return_user_surplus_integral_bonus($order);

        /* 发送邮件 */
        $cfg = $_CFG['send_cancel_email'];
        if ($cfg == '1')
        {
            $tpl = get_mail_template('order_cancel');
            $smarty->assign('order', $order);
            $smarty->assign('shop_name', $_CFG['shop_name']);
            $smarty->assign('send_date', local_date($_CFG['date_format']));
            $smarty->assign('sent_date', local_date($_CFG['date_format']));
            $content = $smarty->fetch('str:' . $tpl['template_content']);
            if (!send_mail($order['consignee'], $order['email'], $tpl['template_subject'], $content, $tpl['is_html'],false,$order['cart_rate']))
            {
                $msg = $_LANG['send_mail_fail'];
            }
        }
    }
    /* 设为无效 */
    elseif ('invalid' == $operation)
    {
    	
    	
        /* 标记订单为“无效”、“未付款” */
        update_order($order_id, array('order_status' => OS_INVALID));

        /* 记录log */
        order_action($order['order_sn'], OS_INVALID, $order['shipping_status'], PS_UNPAYED, $action_note);

        /* 如果使用库存，且下订单时减库存，则增加库存 */
        if ($_CFG['use_storage'] == '1' && $_CFG['stock_dec_time'] == SDT_PLACE)
        {
            change_order_goods_storage($order_id, false, SDT_PLACE);
        }

        /* 发送邮件 */
        $cfg = $_CFG['send_invalid_email'];
        if ($cfg == '1')
        {
            $tpl = get_mail_template('order_invalid');
            $smarty->assign('order', $order);
            $smarty->assign('shop_name', $_CFG['shop_name']);
            $smarty->assign('send_date', local_date($_CFG['date_format']));
            $smarty->assign('sent_date', local_date($_CFG['date_format']));
            $content = $smarty->fetch('str:' . $tpl['template_content']);
            if (!send_mail($order['consignee'], $order['email'], $tpl['template_subject'], $content, $tpl['is_html'],false,$order['cart_rate']))
            {
                $msg = $_LANG['send_mail_fail'];
            }
        }

        /* 退货用户余额、积分、现金卷 */
        return_user_surplus_integral_bonus($order);
    }
    /* 退货 */
    elseif ('return' == $operation)
    {
    	
    	
        /* 定义当前时间 */
        define('GMTIME_UTC', gmtime()); // 获取 UTC 时间戳

        /* 过滤数据 */
        $_REQUEST['refund'] = isset($_REQUEST['refund']) ? $_REQUEST['refund'] : '';
        $_REQUEST['refund_note'] = isset($_REQUEST['refund_note']) ? $_REQUEST['refund'] : '';
		
        
        /* 标记订单为“退货”、“未付款”、“未发货” */
        $arr = array('order_status'     => OS_RETURNED,
                     'pay_status'       => PS_UNPAYED,
                     'shipping_status'  => SS_UNSHIPPED,
                     'money_paid'       => 0,
                     'invoice_no'       => '',
                     'order_amount'     => $order['money_paid']);
        update_order($order_id, $arr);

        /* todo 处理退款 */
        if ($order['pay_status'] != PS_UNPAYED)
        {
            $refund_type = $_REQUEST['refund'];
            $refund_note = $_REQUEST['refund'];
            order_refund($order, $refund_type, $refund_note);
        }

        /* 记录log */
        order_action($order['order_sn'], OS_RETURNED, SS_UNSHIPPED, PS_UNPAYED, $action_note);
        
        /* 如果订单用户不为空，计算积分，并退回 */
        if ($order['user_id'] > 0)
        {
            /* 取得用户信息 */
            $user = user_info($order['user_id']);

            $sql = "SELECT  goods_number, send_number FROM". $GLOBALS['ecs']->table('order_goods') . "
                WHERE order_id = '".$order['order_id']."'";

            $goods_num = $db->query($sql);
            $goods_num = $db->fetchRow($goods_num);

            if($goods_num['goods_number'] == $goods_num['send_number'])
            {
                /* 计算并退回积分 */
                $integral = integral_to_give($order);
                log_account_change($order['user_id'], 0, 0, (-1) * intval($integral['rank_points']), (-1) * intval($integral['custom_points']), sprintf($_LANG['return_order_gift_integral'], $order['order_sn']));
            }
            /* todo 计算并退回现金卷 */
            return_order_bonus($order_id);

            /*退還訂單分成和回贈*/
            $sql = "select * from ".$GLOBALS['ecs']->table('affiliate_log')." where separate_type = 1 and order_id = ".$order_id;
            $roll = $GLOBALS['db']->getAll($sql);
            foreach($roll as $v){
                $info = ' 由於取消、無效或退貨操作，訂單號'.$order['order_sn'].',退還已分成、回贈';
                log_account_change($v['user_id'], -$v['money'], 0, 0, 0, $info);
                $sql = "UPDATE " . $GLOBALS['ecs']->table('affiliate_log') .
                    " SET separate_type = '-2'" .
                    " WHERE log_id = ".$v['log_id'];
                $db->query($sql);
            }

        }

        /* 如果使用库存，则增加库存（不论何时减库存都需要） */
        if (/*$_CFG['use_storage'] == '1'*/1==1)
        {
			$sql = "UPDATE " . $GLOBALS['ecs']->table('ygoods_log') .
                    " SET cancel = 1" .
                    " WHERE yindent_sn = '".$order['order_sn']."'";
                $db->query($sql);
                /*库存退货店*/
                $areaidt = $_REQUEST['area_id'];
                order_action($order['order_sn'], OS_RETURNED, SS_UNSHIPPED, PS_UNPAYED, '還原庫存店鋪id為：'.$areaidt);
            if ($_CFG['stock_dec_time'] == SDT_SHIP)
            {
                change_order_goods_storage1($areaidt,$order['order_id'], false, SDT_SHIP);
            }
            elseif ($_CFG['stock_dec_time'] == SDT_PLACE)
            {
                change_order_goods_storage1($areaidt,$order['order_id'], false, SDT_PLACE);
            }
        }

        /* 退货用户余额、积分、现金卷 */
        return_user_surplus_integral_bonus($order);


        /* 获取当前操作员 */
        $delivery['action_user'] = $_SESSION['admin_name'];
        /* 添加退货记录 */
        $delivery_list = array();
        $sql_delivery = "SELECT *
                         FROM " . $ecs->table('delivery_order') . "
                         WHERE status IN (0, 2)
                         AND order_id = " . $order['order_id'];
        $delivery_list = $GLOBALS['db']->getAll($sql_delivery);
        if ($delivery_list)
        {
            foreach ($delivery_list as $list)
            {
                $sql_back = "INSERT INTO " . $ecs->table('back_order') . " (delivery_sn, order_sn, order_id, add_time, shipping_id, user_id, action_user, consignee, address, Country, province, City, district, sign_building, Email,Zipcode, Tel, Mobile, best_time, postscript, how_oos, insure_fee, shipping_fee, update_time, suppliers_id, return_time, agency_id, invoice_no) VALUES ";

                $sql_back .= " ( '" . $list['delivery_sn'] . "', '" . $list['order_sn'] . "',
                              '" . $list['order_id'] . "', '" . $list['add_time'] . "',
                              '" . $list['shipping_id'] . "', '" . $list['user_id'] . "',
                              '" . $delivery['action_user'] . "', '" . $list['consignee'] . "',
                              '" . $list['address'] . "', '" . $list['country'] . "', '" . $list['province'] . "',
                              '" . $list['city'] . "', '" . $list['district'] . "', '" . $list['sign_building'] . "',
                              '" . $list['email'] . "', '" . $list['zipcode'] . "', '" . $list['tel'] . "',
                              '" . $list['mobile'] . "', '" . $list['best_time'] . "', '" . $list['postscript'] . "',
                              '" . $list['how_oos'] . "', '" . $list['insure_fee'] . "',
                              '" . $list['shipping_fee'] . "', '" . $list['update_time'] . "',
                              '" . $list['suppliers_id'] . "', '" . GMTIME_UTC . "',
                              '" . $list['agency_id'] . "', '" . $list['invoice_no'] . "'
                              )";
                $GLOBALS['db']->query($sql_back, 'SILENT');
                $back_id = $GLOBALS['db']->insert_id();

                $sql_back_goods = "INSERT INTO " . $ecs->table('back_goods') . " (back_id, goods_id, product_id, product_sn, goods_name,goods_sn, is_real, send_number, goods_attr)
                                   SELECT '$back_id', goods_id, product_id, product_sn, goods_name, goods_sn, is_real, send_number, goods_attr
                                   FROM " . $ecs->table('delivery_goods') . "
                                   WHERE delivery_id = " . $list['delivery_id'];
                $GLOBALS['db']->query($sql_back_goods, 'SILENT');
            }
        }

        /* 修改订单的发货单状态为退货 */
        $sql_delivery = "UPDATE " . $ecs->table('delivery_order') . "
                         SET status = 1
                         WHERE status IN (0, 2)
                         AND order_id = " . $order['order_id'];
        $GLOBALS['db']->query($sql_delivery, 'SILENT');

        /* 将订单的商品发货数量更新为 0 */
        $sql = "UPDATE " . $GLOBALS['ecs']->table('order_goods') . "
                SET send_number = 0
                WHERE order_id = '$order_id'";
        $GLOBALS['db']->query($sql, 'SILENT');

        /* 清除缓存 */
        clear_cache_files();
    }
    elseif ('after_service' == $operation)
    {
        /* 记录log */
        order_action($order['order_sn'], $order['order_status'], $order['shipping_status'], $order['pay_status'], '[' . $_LANG['op_after_service'] . '] ' . $action_note);
    }
    else
    {
        die('invalid params');
    }

    /* 操作成功 */
    $links[] = array('text' => $_LANG['order_info'], 'href' => 'order.php?act=info&order_id=' . $order_id);
    sys_msg($_LANG['act_ok'] . $msg, 0, $links);
}

elseif ($_REQUEST['act'] == 'json')
{
    include_once(ROOT_PATH . 'includes/cls_json.php');
    $json = new JSON();

    $func = $_REQUEST['func'];
    if ($func == 'get_goods_info')
    {
        /* 取得商品信息 */
        $goods_id = $_REQUEST['goods_id'];
        $sql = "SELECT goods_id, c.cat_name, goods_sn, goods_name, b.brand_name, " .
                "goods_number, market_price, shop_price, promote_price, " .
                "promote_start_date, promote_end_date, goods_brief, goods_type, is_promote " .
                "FROM " . $ecs->table('goods') . " AS g " .
                "LEFT JOIN " . $ecs->table('brand') . " AS b ON g.brand_id = b.brand_id " .
                "LEFT JOIN " . $ecs->table('category') . " AS c ON g.cat_id = c.cat_id " .
                " WHERE goods_id = '$goods_id'";
        $goods = $db->getRow($sql);
        $today = gmtime();
        $goods['goods_price'] = ($goods['is_promote'] == 1 &&
            $goods['promote_start_date'] <= $today && $goods['promote_end_date'] >= $today) ?
            $goods['promote_price'] : $goods['shop_price'];

        /* 取得会员价格 */
        $sql = "SELECT p.user_price, r.rank_name " .
                "FROM " . $ecs->table('member_price') . " AS p, " .
                    $ecs->table('user_rank') . " AS r " .
                "WHERE p.user_rank = r.rank_id " .
                "AND p.goods_id = '$goods_id' ";
        $goods['user_price'] = $db->getAll($sql);

        /* 取得商品属性 */
        $sql = "SELECT a.attr_id, a.attr_name, g.goods_attr_id, g.attr_value, g.attr_price, a.attr_input_type, a.attr_type " .
                "FROM " . $ecs->table('goods_attr') . " AS g, " .
                    $ecs->table('attribute') . " AS a " .
                "WHERE g.attr_id = a.attr_id " .
                "AND g.goods_id = '$goods_id' ";
        $goods['attr_list'] = array();
      
        $res = $db->query($sql);
        while ($row = $db->fetchRow($res))
        {
            $goods['attr_list'][$row['attr_id']][] = $row;
        }
       
        $attr_list_px = attr_px($goods_id);
        $attr_list = array();
        $attrstring = '';
        foreach ($attr_list_px as $k=>$v)
        {
        	$attr_list[$k] = $goods['attr_list'][$k];
        	$attrstring = $attrstring.$goods['attr_list'][$k][0]['goods_attr_id'].'|';
        	
        }
      $attrstring =   substr($attrstring, 0, -1);
      $sql = "SELECT p.product_number,a.areaname FROM ".$ecs->table('products').'as p, '.$ecs->table('area')." as a WHERE a.areaid=p.areaid and  p.product_number>0 and a.areaid<>0 and p.goods_attr='".$attrstring."'";
      $kc_list = $db->getAll($sql);
      $kc_string = '';
      foreach ($kc_list as $key=>$value)
      {
      	$kc_string = $kc_string.$value['areaname'].'('.$value['product_number'].')  ';
      }
      $goods['kc_string'] = $kc_string;
      $goods['attr_list'] = array_values($attr_list);
        
//加入购物车

    }
    elseif($func == 'get_package_info'){
        $act_id = $_REQUEST['goods_id'];
        $sql = "select * from ".$ecs->table('goods_activity')." where act_id = ".$act_id;
        $act_info = $db->getRow($sql);
        $code = unserialize($act_info['ext_info']);
        $act_info['price'] = $code['package_price'];
        $act_info['code'] = $code['package_code'];
        $goods['goods_name'] = $act_info['act_name'].'(礼包)';
        $goods['goods_sn'] = $act_info['code'];
        $goods['goods_price'] = $act_info['price'];
        $goods['market_price'] = $act_info['price'];
        $goods['cat_name'] = '';
        $goods['brand_name'] = '';
        $goods['user_price'] = array();
        $goods['attr_list'] = array();
        $goods['goods_type'] = 1;

        $text = "<table cellpadding='3' cellspacing='1'>
                  <tr>
                    <th width='100'>商品名稱</th>
                    <td id='goods_name'> ".$act_info['act_name'].'(礼包)'."</td>
                  </tr>
                  <tr>
                    <th>貨號</th>
                    <td id='goods_sn'>".$act_info['code']."</td>
                  </tr>
                  <tr>
                    <th>分類</th>
                    <td id='goods_cat'>&nbsp;</td>
                  </tr>
                  <tr>
                    <th>品牌</th>
                    <td id='goods_brand'>&nbsp;</td>
                  </tr>
                  <tr>
                    <th>價格</th>
                    <td id='add_price'>
                    <input type='radio' name='add_price' value='".$act_info['price']."' disabled = 'false'>市场价 [".$act_info['price']."]<br>
                    <input type='radio' name='add_price' value='".$act_info['price']."' checked=''>本店价 [".$act_info['price']."]<br>
                    <input type='radio' name='add_price' value='user_input' disabled = 'false'>自定義價格<input type='text' readonly='readonly' name='input_price' value='''><br>
                    </td>
                  </tr>
                  <tr>
                    <th>屬性<input type='hidden' name='spec_count' value='0' /></th>
                    <td id='goods_attr'>&nbsp;</td>
                  </tr>
                  <tr>
                    <th>數量</th>
                    <td><input name='add_number' type='text' value='1' size='10'></td>
                  </tr>               
                </table><br>";

        $sql = "select p.goods_number,g.goods_id,g.goods_name,g.cat_id,g.brand_id,g.goods_sn from ".$ecs->table('package_goods')." as p, ".$ecs->table('goods')." as g where p.goods_id = g.goods_id and p.package_id = ".$act_id;
        $goods_list = $db->getAll($sql);
        $count = count($goods_list);
        $remove = $count;
        $goods_id_list ='0';
        foreach($goods_list  as $key => $value){
            $goods_id_list .= ",".$value['goods_id'];
            $cat_name = $db->getOne("select cat_name from ".$ecs->table('category')." where cat_id = ".$value['cat_id']);
            $brand_name = $db->getOne("select brand_name from ".$ecs->table('brand')." where brand_id = ".$value['brand_id']);

            /* 取得商品属性 */
            $sql = "SELECT a.attr_id, a.attr_name, g.goods_attr_id, g.attr_value, g.attr_price, a.attr_input_type, a.attr_type " .
                "FROM " . $ecs->table('goods_attr') . " AS g, " .
                $ecs->table('attribute') . " AS a " .
                "WHERE g.attr_id = a.attr_id " .
                "AND g.goods_id = ".$value['goods_id'];
            $arr['attr_list'] = array();
            $res = $db->query($sql);
            while ($ro = $db->fetchRow($res))
            {
                $arr['attr_list'][$ro['attr_id']][] = $ro;
            }
            
            $attr_list_px = attr_px($value['goods_id']);
            $attr_list = array();
            foreach ($attr_list_px as $k=>$v)
            {
            	$attr_list[$k] = $arr['attr_list'][$k];
            }
            $arr['attr_list'] = array_values($attr_list);

            $input = '';
            foreach($arr['attr_list'] as $k=>$v){
                $input .= $v[0]['attr_name'].'：';
                foreach($v as $keyyyyy => $va){
                    if($keyyyyy =='0'){
                         $input .= "<input type='radio' checked name='spec_".$value['goods_id']."_".$k."' value='".$va['goods_attr_id']."'>".$va['attr_value'];
                    }
                    else{
                         $input .= "<input type='radio' name='spec_".$value['goods_id']."_".$k."' value='".$va['goods_attr_id']."'>".$va['attr_value'];
                    }
                    if($va['attr_price']>0){
                        $input .= "[+".$va['attr_price']."]";
                    }
                    if($va['attr_price']<0){
                        $input .= "[-".$va['attr_price']."]";
                    }
                }
                $input .='<br />';
            }
    
            if($key !== $count-1){
                $text .= "<table cellpadding='3' cellspacing='1'>
                      <tr>
                        <th width='100'>商品名稱</th>
                        <td id='goods_name'> ".$value['goods_name'].'(礼包)'."</td>
                      </tr>
                      <tr>
                        <th>貨號</th>
                        <td id='goods_sn'>".$value['goods_sn']."</td>
                      </tr>
                      <tr>
                        <th>分類</th>
                        <td id='goods_cat'>".$cat_name."</td>
                      </tr>
                      <tr>
                        <th>品牌</th>
                        <td id='goods_brand'>".$brand_name."</td>
                      </tr>
                      <tr>
                        <th>價格</th>
                        <td id='add_price'>&nbsp;</td>
                      </tr>
                      <tr>
                        <th>屬性<input type='hidden' name='spec_count_".$value['goods_id']."' value='".count($arr['attr_list'])."' /></th>
                        <td id='goods_attr'>".$input."</td>
                      </tr>
                      <tr>
                        <th>數量</th>
                        <td>".$value['goods_number']."</td>
                      </tr>
                    </table><br>";
            }else{           
                $text .= "<table cellpadding='3' cellspacing='1'>
                      <tr>
                        <th width='100'>商品名稱</th>
                        <td id='goods_name'> ".$value['goods_name'].'(礼包)'."</td>
                      </tr>
                      <tr>
                        <th>貨號</th>
                        <td id='goods_sn'>".$value['goods_sn']."</td>
                      </tr>
                      <tr>
                        <th>分類</th>
                        <td id='goods_cat'>".$cat_name."</td>
                      </tr>
                      <tr>
                        <th>品牌</th>
                        <td id='goods_brand'>".$brand_name."</td>
                      </tr>
                      <tr>
                        <th>價格</th>
                        <td id='add_price'>&nbsp;</td>
                      </tr>
                      <tr>
                        <th>屬性<input type='hidden' name='spec_count_".$value['goods_id']."' value='".count($arr['attr_list'])."' /></th>
                        <td id='goods_attr'>".$input."</td>
                      </tr>
                      <tr>
                        <th>數量</th>
                        <td>".$value['goods_number']."</td>
                      </tr>
                       <input type='hidden' name='goods_id_list' value='".$goods_id_list."' />
                       <input type='hidden' name='package_remove' id='package_remove' value='".$count."' />
                    </table><br>";
            }


        }

        $goods['table_info'] = $text;
        $goods['if_package'] = 1;
    }
    elseif($func == 'get_activity_info'){
             /* 取得商品信息 */
            $goods_id = $_REQUEST['goods_id'];
            $sql = "SELECT goods_id, c.cat_name, goods_sn, goods_name, b.brand_name, " .
                    "goods_number, market_price, shop_price, promote_price, " .
                    "promote_start_date, promote_end_date, goods_brief, goods_type, is_promote " .
                    "FROM " . $ecs->table('goods') . " AS g " .
                    "LEFT JOIN " . $ecs->table('brand') . " AS b ON g.brand_id = b.brand_id " .
                    "LEFT JOIN " . $ecs->table('category') . " AS c ON g.cat_id = c.cat_id " .
                    " WHERE goods_id = '$goods_id'";
            $goods = $db->getRow($sql);
            $today = gmtime();
            $goods['goods_price'] = ($goods['is_promote'] == 1 &&
                $goods['promote_start_date'] <= $today && $goods['promote_end_date'] >= $today) ?
                $goods['promote_price'] : $goods['shop_price'];

            /* 取得会员价格 */
            $sql = "SELECT p.user_price, r.rank_name " .
                    "FROM " . $ecs->table('member_price') . " AS p, " .
                        $ecs->table('user_rank') . " AS r " .
                    "WHERE p.user_rank = r.rank_id " .
                    "AND p.goods_id = '$goods_id' ";
            $goods['user_price'] = $db->getAll($sql);

            /* 取得商品属性 */
            $sql = "SELECT a.attr_id, a.attr_name, g.goods_attr_id, g.attr_value, g.attr_price, a.attr_input_type, a.attr_type " .
                    "FROM " . $ecs->table('goods_attr') . " AS g, " .
                        $ecs->table('attribute') . " AS a " .
                    "WHERE g.attr_id = a.attr_id " .
                    "AND g.goods_id = '$goods_id' ";
            $goods['attr_list'] = array();
          
            $res = $db->query($sql);
            while ($row = $db->fetchRow($res))
            {
                $goods['attr_list'][$row['attr_id']][] = $row;
            }
           
            $attr_list_px = attr_px($goods_id);
            $attr_list = array();
            foreach ($attr_list_px as $k=>$v)
            {
                $attr_list[$k] = $goods['attr_list'][$k];
            }
            
            $goods['attr_list'] = array_values($attr_list);

            // 显示属性
            $specCnt = 0; // 规格的数量
            $attrHtml = '';
            $attrType = '';
            $attrTypeArray = '';
            $attrCnt = count($goods['attr_list']);
            $goods_type = $goods['goods_type'];
             for ($i = 0; $i < $attrCnt; $i++)
            {
              $valueCnt = count($goods['attr_list'][$i]);
          
              // 规格
              if ($valueCnt > 0)
              {
              $attrHtml .= $goods['attr_list'][$i][0]['attr_name']. ': ';
              for ($j = 0; $j < $valueCnt; $j++)
              {
                switch ($goods['attr_list'][$i][$j]['attr_type'])
                {
                case '0' :
                case '1' :
                  $attrType = 'radio';
                  $attrTypeArray = '';
                break;
          
                case '2' :
                  $attrType = 'checkbox';
                  $attrTypeArray = '[]';
                break;
                }
                $attrHtml .= '<input type="' .$attrType. '" name="spec_'."$goods_id".'_'.$specCnt.$attrTypeArray.'" value="'.$goods['attr_list'][$i][$j]['goods_attr_id'].'"';
                  if ($j == 0)
                  {
                   $attrHtml .= ' checked';
                  }
                  $attrHtml .= ' />' .$goods['attr_list'][$i][$j]['attr_value'];
                  if ($goods['attr_list'][$i][$j]['attr_price'] > 0)
                  {
                   $attrHtml .= ' [+' .$goods['attr_list'][$i][$j]['attr_price'].']';
                  }
                  else if ($goods['attr_list'][$i][$j]['attr_price'] < 0)
                  {
                   $attrHtml .= ' [-' + Math.abs($goods['attr_list'][$i][$j]['attr_price']).']';
                  }
                }
                $attrHtml .= '<br />';
                $specCnt++;
                }
                // 属性
                else
                {
                $attrHtml .= $goods['attr_list'][$i][0]['attr_name']. ': ' .$goods['attr_list'][$i][0]['attr_value'] . '<br />';
                }
            }

            $text = "<table cellpadding='3' cellspacing='1'>
                  <tr>
                    <th width='100'>商品名稱</th>
                    <td id='goods_name'> ".$goods['goods_name']."</td>
                  </tr>
                  <tr>
                    <th>貨號</th>
                    <td id='goods_sn'>".$goods['goods_sn']."</td>
                  </tr>
                  <tr>
                    <th>分類</th>
                    <td id='goods_cat'>".$goods['cat_name']."</td>
                  </tr>
                  <tr>
                    <th>品牌</th>
                    <td id='goods_brand'>".$goods['brand_name']."</td>
                  </tr>
                  <tr>
                    <th>價格</th>
                    <td id='add_price'>
                    <input type='radio' name='add_price".$goods_id."' value='".$goods['market_price']."'>市场价 [".$goods['market_price']."]<br>
                    <input type='radio' name='add_price".$goods_id."' value='".$goods['goods_price']."' checked=''>本店价 [".$goods['goods_price']."]<br>
                    <input type='radio' name='add_price".$goods_id."' value='user_input'>自定義價格
                    <input type='text' name='input_price".$goods_id."' value=''><br>
                    </td>
                  </tr>
                  <tr>
                    <th>屬性<input type='hidden' name='spec_count".$goods_id."' value='".$specCnt."' /></th>
                    <td id='goods_attr'>".$attrHtml."</td>
                  </tr>
                  <tr>
                    <th>數量</th>
                    <td><input name='add_number".$goods_id."' type='text' value='1' size='10'></td>
                  </tr>               
                </table><br>";

            $goods['if_activity'] = 1;
            $goods['table_info'] = $text;
    }
   
    echo $json->encode($goods);
}

/*------------------------------------------------------ */
//-- 合并订单
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'ajax_merge_order')
{
    /* 检查权限 */
    admin_priv('order_os_edit');

    include_once(ROOT_PATH . 'includes/cls_json.php');
    $json = new JSON();

    $from_order_sn = empty($_POST['from_order_sn']) ? '' : json_str_iconv(substr($_POST['from_order_sn'], 1));
    $to_order_sn = empty($_POST['to_order_sn']) ? '' : json_str_iconv(substr($_POST['to_order_sn'], 1));

    $m_result = merge_order($from_order_sn, $to_order_sn);
    $result = array('error'=>0,  'content'=>'');
    if (isset($m_result))
    {
        $result['message'] = $m_result;
    }
    else
    {
		
		$result['message'] = $m_result;
       $result['error'] = 1;
        $result['message'] = $m_result;
    }
    die($json->encode($result));
}
elseif ($_REQUEST['act'] == 'ajax_to_merge_order')
{
    /* 检查权限 */
    admin_priv('order_os_edit');

    include_once(ROOT_PATH . 'includes/cls_json.php');
    $json = new JSON();

   // $from_order_sn = empty($_POST['from_order_sn']) ? '' : json_str_iconv(substr($_POST['from_order_sn'], 1));
    $to_order_sn = empty($_POST['to_order_sn']) ? '' : json_str_iconv(substr($_POST['to_order_sn'], 1));
/* 取得满足条件的订单 */
    $sql = "SELECT o.order_sn, o.tel,o.mobile " .
            "FROM " . $ecs->table('order_info') . " AS o " .
            "WHERE  o.extension_code = '' AND shipping_status = '0' " .
            " and (o.order_sn like '%".$to_order_sn."%'  or o.tel like '%".$to_order_sn."%' or o.mobile like '%".$to_order_sn."%') " ;
			
    $tolist =  $db->getAll($sql);
	$mestring = '<select name="to_list" id="to_list" >';
	$z = 1;
	foreach ($tolist as $k=>$v)
	{
		$z= 0;
		$mestring = $mestring.'<option value="'.$v['order_sn'].'">'.$v['order_sn'];
		if(isset($v['tel']))
		{
			$mestring = $mestring.'電話'.$v['tel'];
		}else
		{
			$mestring = $mestring.'電話'.$v['mobile'];
		}
		$mestring = $mestring.'</option>';
	}
	if($z==1)
	{
		$mestring = $mestring.'<option >'.'沒有該訂單';
		$mestring = $mestring.'</option>';
	}
	$mestring = $mestring.'</select>';
    //$m_result = merge_order($from_order_sn, $to_order_sn);
	$m_result = 1;
    $result = array('error'=>0,  'content'=>'');
    if ($m_result === true)
    {
        $result['message'] = $mestring;
    }
    else
    {
        $result['error'] = 1;
        $result['message'] = $mestring;
    }
    die($json->encode($result));
}

elseif ($_REQUEST['act'] == 'ajax_from_merge_order')
{
    /* 检查权限 */
    admin_priv('order_os_edit');

    include_once(ROOT_PATH . 'includes/cls_json.php');
    $json = new JSON();

   // $from_order_sn = empty($_POST['from_order_sn']) ? '' : json_str_iconv(substr($_POST['from_order_sn'], 1));
    $to_order_sn = empty($_POST['from_order_sn']) ? '' : json_str_iconv(substr($_POST['from_order_sn'], 1));
/* 取得满足条件的订单 */
    $sql = "SELECT o.order_sn, o.tel,o.mobile " .
            "FROM " . $ecs->table('order_info') . " AS o " .
            "WHERE  o.extension_code = '' AND shipping_status = '0' " .
            " and (o.order_sn like '%".$to_order_sn."%'  or o.tel like '%".$to_order_sn."%' or o.mobile like '%".$to_order_sn."%') " ;
			
    $tolist =  $db->getAll($sql);
	$mestring = '<select name="from_list" id="from_list" >';
	$z = 1;
	foreach ($tolist as $k=>$v)
	{
		$z= 0;
		$mestring = $mestring.'<option value="'.$v['order_sn'].'">'.$v['order_sn'];
		if(isset($v['tel']))
		{
			$mestring = $mestring.'電話'.$v['tel'];
		}else
		{
			$mestring = $mestring.'電話'.$v['mobile'];
		}
		$mestring = $mestring.'</option>';
	}
	if($z==1)
	{
		$mestring = $mestring.'<option >'.'沒有該訂單';
		$mestring = $mestring.'</option>';
	}
	$mestring = $mestring.'</select>';
    //$m_result = merge_order($from_order_sn, $to_order_sn);
	$m_result = 1;
    $result = array('error'=>0,  'content'=>'');
    if ($m_result === true)
    {
        $result['message'] = $mestring;
    }
    else
    {
        $result['error'] = 1;
        $result['message'] = $mestring;
    }
    die($json->encode($result));
}
/*------------------------------------------------------ */
//-- 删除订单
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'remove_order')
{
    /* 检查权限 */
    admin_priv('order_edit');

    $order_id = intval($_REQUEST['id']);

    /* 检查权限 */
    check_authz_json('order_edit');

    /* 检查订单是否允许删除操作 */
    $order = order_info($order_id);
    $operable_list = operable_list($order);
    if (!isset($operable_list['remove']))
    {
        make_json_error('Hacking attempt');
        exit;
    }

    $GLOBALS['db']->query("DELETE FROM ".$GLOBALS['ecs']->table('order_info'). " WHERE order_id = '$order_id'");
    $GLOBALS['db']->query("DELETE FROM ".$GLOBALS['ecs']->table('order_goods'). " WHERE order_id = '$order_id'");
    $GLOBALS['db']->query("DELETE FROM ".$GLOBALS['ecs']->table('order_action'). " WHERE order_id = '$order_id'");
    $GLOBALS['db']->query("DELETE FROM ".$GLOBALS['ecs']->table('receipt'). " WHERE order_id = '$order_id'");
    $action_array = array('delivery', 'back');
    /*加翻日志操作
     * 
     * */
    //admin_log($order['order_sn'], 'remove', 'order');
    del_delivery($order_id, $action_array);

    if ($GLOBALS['db'] ->errno() == 0)
    {
        $url = 'order.php?act=query&' . str_replace('act=remove_order', '', $_SERVER['QUERY_STRING']);
        ecs_header("Location: $url\n");
        exit;
    }
    
    
    
    else
    {
        make_json_error($GLOBALS['db']->errorMsg());
    }
}

/*------------------------------------------------------ */
//-- 根据关键字和id搜索用户
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'search_users')
{
    include_once(ROOT_PATH . 'includes/cls_json.php');
    $json = new JSON();

    $id_name = empty($_GET['id_name']) ? '' : json_str_iconv(trim($_GET['id_name']));

    $result = array('error'=>0, 'message'=>'', 'content'=>'');
    if ($id_name != '')
    {
        $sql = "SELECT user_id, user_name FROM " . $GLOBALS['ecs']->table('users') .
                " WHERE user_id LIKE '%" . mysql_like_quote($id_name) . "%'" .
                " OR user_name LIKE '%" . mysql_like_quote($id_name) . "%'" .
                " LIMIT 20";
        $res = $GLOBALS['db']->query($sql);

         $result['userlist'] = array();
        while ($row = $GLOBALS['db']->fetchRow($res))
        {
             $result['userlist'][] = array('user_id' => $row['user_id'], 'user_name' => $row['user_name']);
        }
    }
    else
    {
        $result['error'] = 1;
        $result['message'] = 'NO KEYWORDS!';
    }

    die($json->encode($result));
}
elseif ($_REQUEST['act'] == 'search_sff')//搜索顺丰
{
	include_once(ROOT_PATH . 'includes/cls_json.php');
	$json = new JSON();
	$result = array('error'=>0, 'message'=>'', 'content'=>'');
	$se_sff = empty($_GET['se_sff']) ? '' : trim($_GET['se_sff']);
	$sql="select * from ".$ecs->table('shipping_sf')." where  address like '%".$se_sff."%' or code like '%".$se_sff."%' and sf_name <> '順豐站' and sf_name <> '服務中心' and is_state=1  group by code ";
		
	$sf_list = $db->getAll($sql);
	$mess = '';
	foreach ($sf_list as $key=>$value)
	{
		$mess .='<input type="radio"  value="'.$value['id'].'" name="sf"> '.$value['sf_name'].' 點碼: '.$value['code'].' '.$value['address'].' <font style="color:red;">('.$value['businesshours'].') </font><br />';
	}
	$result['message'] = $mess;
	$result['pand'] = 1;
	
	die($json->encode($result));
}

elseif ($_REQUEST['act'] == 'search_jd')//搜索jd
{
	include_once(ROOT_PATH . 'includes/cls_json.php');
	$json = new JSON();
	$result = array('error'=>0, 'message'=>'', 'content'=>'');
	$se_sff = empty($_GET['se_sff']) ? '' : trim($_GET['se_sff']);
	$sql="select * from ".$ecs->table('shipping_jd')." where  address like '%".$se_sff."%' or code like '%".$se_sff."%' or sf_name like '%".$se_sff."%' and is_state=1  group by code ";
		
	$sf_list = $db->getAll($sql);
	$mess = '';
	foreach ($sf_list as $key=>$value)
	{
		$mess .='<input type="radio"  value="'.$value['id'].'" name="jd"> '.$value['sf_name'].' 電話: '.$value['code'].' '.$value['address'].' <font style="color:red;">('.$value['businesshours'].') </font><br />';
	}
	$result['message'] = $mess;
	$result['pand'] = 1;
	
	die($json->encode($result));
}
/*------------------------------------------------------ */
//-- 根据关键字搜索商品
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'search_goods')
{
    include_once(ROOT_PATH . 'includes/cls_json.php');
    $json = new JSON();

    $keyword = empty($_GET['keyword']) ? '' : json_str_iconv(trim($_GET['keyword']));

    $result = array('error'=>0, 'message'=>'', 'content'=>'');
    if(isset($_GET['d_areaid'])){
        $raea = $_GET['d_rate'];
    }else{
        $raea = $_GET['d_areaid'];
    }
    $result['goodslist'] = array();
    if ($keyword != '')
    {   
        //什么都没选
        if(empty($_GET['is_package']) && empty($_GET['is_activity'])) {
            $sql = "SELECT goods_id, goods_name, goods_sn FROM " . $GLOBALS['ecs']->table('goods') .
                " WHERE is_delete = 0" .
                " AND is_alone_sale = 1" . " AND area_shop_price LIKE '%" . $raea . "%' " .
                " AND (goods_id LIKE '%" . mysql_like_quote($keyword) . "%'" .
                " OR goods_name LIKE '%" . mysql_like_quote($keyword) . "%'" .
                " OR goods_sn LIKE '%" . mysql_like_quote($keyword) . "%')" .
                " LIMIT 20";
            
            $res = $GLOBALS['db']->query($sql);                     
            while ($row = $GLOBALS['db']->fetchRow($res)) {
                $result['goodslist'][] = array('goods_id' => $row['goods_id'], 'name' => $row['goods_id'] . '  ' . $row['goods_name'] . '  ' . $row['goods_sn']);
            }           
        }
        else{
        //选了礼包   
            if(!empty($_GET['is_package']) && empty($_GET['is_activity'])){
                $sql = "select * from ".$GLOBALS['ecs']->table('goods_activity')." where act_type = " . GAT_PACKAGE." and end_time > ".time()." and areaid LIKE '%".$raea."%' ";
                $list = $GLOBALS['db']->getAll($sql);                               
                foreach($list as $value){
                    $code = unserialize($value['ext_info']);
                    if($code['package_code'] == $keyword){
                        $result['goodslist'][] = array('goods_id' =>$value['act_id'], 'name' => $value['act_id'] . '  ' . $value['act_name'] . '  ' . $code['package_code']);
                    }
                }      
            }
        //选了活动    
            elseif(empty($_GET['is_package']) && !empty($_GET['is_activity'])){
                $act_id = $_GET['act_id'];
                $time = gmtime();
                $sql = "SELECT act_range_ext FROM ".$GLOBALS['ecs']->table('favourable_activity')." WHERE 
                start_time < '".$time."' and end_time > '".$time."' AND areaid LIKE '%" . $raea . "%' " .
                " AND act_id= '".$act_id."'";
                $res = $GLOBALS['db']->getRow($sql);
                
                $id_list = explode(',', $res['act_range_ext']);
                $count = count($id_list);                   
                for ($i=0; $i < $count; $i++) { 
                
                    if($id_list[$i] == $keyword){
                        
                        $sql ="SELECT goods_id, goods_name, goods_sn FROM ecs_goods where goods_id ='".$keyword."'";
                        $list = $GLOBALS['db']->getRow($sql);
                        $result['goodslist'][] = array('goods_id' => $list['goods_id'], 'name' => $list['goods_id'] . '  ' . $list['goods_name'] . '  ' . $list['goods_sn']);
                    }
                }               
            }
        //两个都选了    
            else{
                $result['error'] = 1;
                $result['message'] = 'NO KEYWORDS';
            }
        }
    }
    else
    {
        $result['error'] = 1;
        $result['message'] = 'NO KEYWORDS';
    }
    
   
    //====================================================================
    
    die($json->encode($result));
}

elseif ($_REQUEST['act'] == 'ct_goods')
{
	include_once(ROOT_PATH . 'includes/cls_json.php');
	$json = new JSON();

	$attr = empty($_GET['tj']) ? '' : json_str_iconv(trim($_GET['tj']));
	$attr = substr($attr, 0, -1);
	$result = array('error'=>0, 'message'=>'', 'content'=>'');
	$result['content'] = '各個庫存：';
	$sql = "SELECT p.product_number,a.areaname FROM ".$ecs->table('products').' as p,'.$ecs->table('area')." as a where p.goods_attr='".$attr."' and a.areaid<>0 and p.product_number>0 and a.areaid=p.areaid ";
	$kc_list = $db->getAll($sql);
	foreach ($kc_list as $key=>$value)
	{
		$result['content'] = $result['content'].$value['areaname']."(".$value['product_number'].") ";
	}
	if($kc_list)
	{}else 
	{
		$result['content'] = $result['content'].'暫時無庫存';
	}
	die($json->encode($result));
}	
/*------------------------------------------------------ */
//-- 编辑收货单号
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_invoice_no')
{
    /* 检查权限 */
    check_authz_json('order_edit');

    $no = empty($_POST['val']) ? 'N/A' : json_str_iconv(trim($_POST['val']));
    $no = $no=='N/A' ? '' : $no;
    $order_id = empty($_POST['id']) ? 0 : intval($_POST['id']);

    if ($order_id == 0)
    {
        make_json_error('NO ORDER ID');
        exit;
    }

    $sql = 'UPDATE ' . $GLOBALS['ecs']->table('order_info') . " SET invoice_no='$no' WHERE order_id = '$order_id'";
    if ($GLOBALS['db']->query($sql))
    {
        if (empty($no))
        {
            make_json_result('N/A');
        }
        else
        {
            make_json_result(stripcslashes($no));
        }
    }
    else
    {
        make_json_error($GLOBALS['db']->errorMsg());
    }
}

/*------------------------------------------------------ */
//-- 编辑付款备注
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_pay_note')
{
    /* 检查权限 */
    check_authz_json('order_edit');

    $no = empty($_POST['val']) ? 'N/A' : json_str_iconv(trim($_POST['val']));
    $no = $no=='N/A' ? '' : $no;
    $order_id = empty($_POST['id']) ? 0 : intval($_POST['id']);

    if ($order_id == 0)
    {
        make_json_error('NO ORDER ID');
        exit;
    }

    $sql = 'UPDATE ' . $GLOBALS['ecs']->table('order_info') . " SET pay_note='$no' WHERE order_id = '$order_id'";
    if ($GLOBALS['db']->query($sql))
    {
        if (empty($no))
        {
            make_json_result('N/A');
        }
        else
        {
            make_json_result(stripcslashes($no));
        }
    }
    else
    {
        make_json_error($GLOBALS['db']->errorMsg());
    }
}

/*------------------------------------------------------ */
//-- 获取订单商品信息
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'get_goods_info')
{
	
    /* 取得订单商品 */
    $order_id = isset($_REQUEST['order_id'])?intval($_REQUEST['order_id']):0;
    if (empty($order_id))
    {
        make_json_response('', 1, $_LANG['error_get_goods_info']);
    }
    $goods_list = array();
    $goods_attr = array();
    $sql = "SELECT o.*, g.goods_thumb, g.goods_number AS storage, o.goods_attr, IFNULL(b.brand_name, '') AS brand_name " .
            "FROM " . $ecs->table('order_goods') . " AS o ".
            "LEFT JOIN " . $ecs->table('goods') . " AS g ON o.goods_id = g.goods_id " .
            "LEFT JOIN " . $ecs->table('brand') . " AS b ON g.brand_id = b.brand_id " .
            "WHERE o.order_id = '{$order_id}' ";
			
    $res = $db->query($sql);
    while ($row = $db->fetchRow($res))
    {
        /* 虚拟商品支持 */
        if ($row['is_real'] == 0)
        {
            /* 取得语言项 */
            $filename = ROOT_PATH . 'plugins/' . $row['extension_code'] . '/languages/common_' . $_CFG['lang'] . '.php';
            if (file_exists($filename))
            {
                include_once($filename);
                if (!empty($_LANG[$row['extension_code'].'_link']))
                {
                    $row['goods_name'] = $row['goods_name'] . sprintf($_LANG[$row['extension_code'].'_link'], $row['goods_id'], $order['order_sn']);
                }
            }
        }
        if(!empty($row['product_id'])){
            $sql = "select product_sn_code from ".$GLOBALS['ecs']->table('products')." where product_id = ".$row['product_id'];
            $code_sn = $GLOBALS['db']->getOne($sql);
            $row['storage'] = $GLOBALS['db']->getOne("select product_number from ".$GLOBALS['ecs']->table('products')." where areaid = 0 and goods_id = ".$row['goods_id']." and product_sn_code = '".$code_sn."'");
        }else{
            $row['storage'] = 0;
        }
        $row['formated_subtotal']       = price_format($row['goods_price'] * $row['goods_number']);
		
        $row['formated_goods_price']    = price_format($row['goods_price']);
		
        $_goods_thumb = get_image_path($row['goods_id'], $row['goods_thumb'], true);
        $_goods_thumb = (strpos($_goods_thumb, 'http://') === 0) ? $_goods_thumb : $ecs->url() . $_goods_thumb;
        $row['goods_thumb'] = $_goods_thumb;
        
		
			if(isset($row['activity_id']))
	{
		$activity_idstring  = explode(':', $row['activity_id']);//以 : 号将属性拆开
		$act_type = $GLOBALS['db']->getOne("select act_type from ".$GLOBALS['ecs']->table('favourable_activity')." where act_id = '".$activity_idstring[0]."'");
		if(isset($act_type)&&$act_type == 8)
		{
			$row['act_type']  = 8;
		}
	}
		
        $goods_attr[] = explode(' ', trim($row['goods_attr'])); //将商品属性拆分为一个数组
        $goods_list[] = $row;
    }
	
    $attr = array();
    $arr  = array();
    foreach ($goods_attr AS $index => $array_val)
    {
        foreach ($array_val AS $value)
        {
            $arr = explode(':', $value);//以 : 号将属性拆开
            $attr[$index][] =  @array('name' => $arr[0], 'value' => $arr[1]);
        }
    }

    $smarty->assign('goods_attr', $attr);
    $smarty->assign('goods_list', $goods_list);
    $str = $smarty->fetch('order_goods_info.htm');
    $goods[] = array('order_id' => $order_id, 'str' => $str);
    make_json_result($goods);
}

/**
 * 取得状态列表
 * @param   string  $type   类型：all | order | shipping | payment
 */
function get_status_list($type = 'all')
{
    global $_LANG;

    $list = array();

    if ($type == 'all' || $type == 'order')
    {
        $pre = $type == 'all' ? 'os_' : '';
        foreach ($_LANG['os'] AS $key => $value)
        {
            $list[$pre . $key] = $value;
        }
    }

    if ($type == 'all' || $type == 'shipping')
    {
        $pre = $type == 'all' ? 'ss_' : '';
        foreach ($_LANG['ss'] AS $key => $value)
        {
            $list[$pre . $key] = $value;
        }
    }

    if ($type == 'all' || $type == 'payment')
    {
        $pre = $type == 'all' ? 'ps_' : '';
        foreach ($_LANG['ps'] AS $key => $value)
        {
            $list[$pre . $key] = $value;
        }
    }
    return $list;
}

/**
 * 退回余额、积分、现金卷（取消、无效、退货时），把订单使用余额、积分、现金卷设为0
 * @param   array   $order  订单信息
 */
function return_user_surplus_integral_bonus($order)
{
    /* 处理余额、积分、现金卷 */
    if ($order['user_id'] > 0 && $order['surplus'] > 0)
    {
        $surplus = $order['money_paid'] < 0 ? $order['surplus'] + $order['money_paid'] : $order['surplus'];
        log_account_change($order['user_id'], $surplus, 0, 0, 0, sprintf($GLOBALS['_LANG']['return_order_surplus'], $order['order_sn']));
        $GLOBALS['db']->query("UPDATE ". $GLOBALS['ecs']->table('order_info') . " SET `order_amount` = '0' WHERE `order_id` =". $order['order_id']);
    }
    if ($order['user_id'] > 0 && $order['dl_surplus'] > 0)
    {
        $surplus = $order['dl_surplus'];
        /* 插入帐户变动记录 */
        $account_log = array(
            'user_id'       => $order['user_id'],
            'user_money'    => $surplus,
            'frozen_money'  => 0,
            'rank_points'   => 0,
            'pay_points'    => 0,
            'change_time'   => gmtime(),
            'change_desc'   => sprintf($GLOBALS['_LANG']['return_order_surplus'], $order['order_sn']),
            'change_type'   => ACT_OTHER
        );
        $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('account_log'), $account_log, 'INSERT');

        /* 更新用户信息 */
        $sql = "UPDATE " . $GLOBALS['ecs']->table('users') . " SET dl_money = dl_money + ('$surplus') ". " WHERE user_id = '".$order['user_id']."' LIMIT 1";

        $GLOBALS['db']->query($sql);

        $GLOBALS['db']->query("UPDATE ". $GLOBALS['ecs']->table('order_info') . " SET `order_amount` = '0' WHERE `order_id` =". $order['order_id']);
    }

    if ($order['user_id'] > 0 && $order['integral'] > 0)
    {
        log_account_change($order['user_id'], 0, 0, 0, $order['integral'], sprintf($GLOBALS['_LANG']['return_order_integral'], $order['order_sn']));
    }

    if ($order['bonus_id'] > 0)
    {
        unuse_bonus($order['bonus_id']);
    }

    /* 修改订单 */
    $arr = array(
        'bonus_id'  => 0,
        'bonus'     => 0,
        'integral'  => 0,
        'integral_money'    => 0,
        'surplus'   => 0,
        'dl_surplus'   => 0
    );
    update_order($order['order_id'], $arr);
}

/**
 * 更新订单总金额
 * @param   int     $order_id   订单id
 * @return  bool
 */
function update_order_amount($order_id)
{
    include_once(ROOT_PATH . 'includes/lib_order.php');
    //更新订单总金额
    $sql = "UPDATE " . $GLOBALS['ecs']->table('order_info') .
            " SET order_amount = " . order_due_field() .
            " WHERE order_id = '$order_id' LIMIT 1";

    return $GLOBALS['db']->query($sql);
}


/**
 * 更新订单运输方式
 */
function update_order_shipping($order_id,$shipping_id,$areaname,$sf)
{
    include_once(ROOT_PATH . 'includes/lib_order.php');   

    if($shipping_id == '2'){
        /*到當地門市取貨*/
         $sql = "UPDATE " . $GLOBALS['ecs']->table('order_info') .
        " SET areaid = '$areaname' , shipping_sf = 0,jd=0, sf_letao=0 WHERE order_id = '$order_id'";

        return $GLOBALS['db']->query($sql);   
    }
    elseif($shipping_id == '5'){
        /*順豐站、服務中心、OK、7-11、Shell油站、紅茶館、個體商店取貨*/
         $sql = "UPDATE " . $GLOBALS['ecs']->table('order_info') .
        " SET shipping_sf = '$sf' , areaid = 0 ,jd=0, sf_letao=0 WHERE order_id = '$order_id'";

        return $GLOBALS['db']->query($sql);
    }elseif($shipping_id == '15'){
		/*順豐站、服務中心、OK、7-11、Shell油站、紅茶館、個體商店取貨*/
		$sql = "UPDATE " . $GLOBALS['ecs']->table('order_info') .
		" SET sf_letao = '$sf' , areaid = 0 ,jd=0, shipping_sf = 0 WHERE order_id = '$order_id'";

		return $GLOBALS['db']->query($sql);
	}elseif($shipping_id == '16'){
		/*jd*/
		$sql = "UPDATE " . $GLOBALS['ecs']->table('order_info') .
		" SET jd = '$sf' , areaid = 0 , shipping_sf = 0 WHERE order_id = '$order_id'";

		return $GLOBALS['db']->query($sql);
	}
 
}

/**
 * 返回某个订单可执行的操作列表，包括权限判断
 * @param   array   $order      订单信息 order_status, shipping_status, pay_status
 * @param   bool    $is_cod     支付方式是否货到付款
 * @return  array   可执行的操作  confirm, pay, unpay, prepare, ship, unship, receive, cancel, invalid, return, drop ,showarea
 * 格式 array('confirm' => true, 'pay' => true)
 */
function operable_list($order)
{
    /* 取得订单状态、发货状态、付款状态 */
    $os = $order['order_status'];
    $ss = $order['shipping_status'];
    $ps = $order['pay_status'];

    /* 取得订单操作权限 */
    $actions = $_SESSION['action_list'];
    if ($actions == 'all')
    {
        $priv_list  = array('os' => true, 'ss' => true, 'ps' => true, 'edit' => true);
    }
    else
    {
        $actions    = ',' . $actions . ',';
        $priv_list  = array(
            'os'    => strpos($actions, ',order_os_edit,') !== false,
            'ss'    => strpos($actions, ',order_ss_edit,') !== false,
            'ps'    => strpos($actions, ',order_ps_edit,') !== false,
            'edit'  => strpos($actions, ',order_edit,') !== false
        );
    }

    /* 取得订单支付方式是否货到付款 */
    $payment = payment_info($order['pay_id']);
    $is_cod  = $payment['is_cod'] == 1;

    /* 根据状态返回可执行操作 */
    $list = array();
    if (OS_UNCONFIRMED == $os)
    {
        /* 状态：未确认 => 未付款、未发货 */
        if ($priv_list['os'])
        {
            $list['confirm']    = true; // 确认
            $list['invalid']    = true; // 无效
            $list['cancel']     = true; // 取消
            if ($is_cod)
            {
                /* 货到付款 */
                if ($priv_list['ss'])
                {
                    $list['prepare'] = true; // 配货
                    $list['split'] = true; // 分单
                }
            }
            else
            {
                /* 不是货到付款 */
                if ($priv_list['ps'])
                {
                    $list['pay'] = true;  // 付款
                }
            }
        }
    }
    elseif (OS_CONFIRMED == $os || OS_SPLITED == $os || OS_SPLITING_PART == $os)
    {
        /* 状态：已确认 */
        if (PS_UNPAYED == $ps)
        {
            /* 状态：已确认、未付款 */
            if (SS_UNSHIPPED == $ss || SS_PREPARING == $ss)
            {
                /* 状态：已确认、未付款、未发货（或配货中） */
                if ($priv_list['os'])
                {
                    $list['cancel'] = true; // 取消
                    $list['invalid'] = true; // 无效
                }
                if ($is_cod)
                {
                    /* 货到付款 */
                    if ($priv_list['ss'])
                    {
                        if (SS_UNSHIPPED == $ss)
                        {
                            $list['prepare'] = true; // 配货
                        }
                        $list['split'] = true; // 分单
                    }
                }
                else
                {
                    /* 不是货到付款 */
                    if ($priv_list['ps'])
                    {
                        $list['pay'] = true; // 付款
                    }
                }
            }
            /* 状态：已确认、未付款、发货中 */
            elseif (SS_SHIPPED_ING == $ss || SS_SHIPPED_PART == $ss)
            {
                // 部分分单
                if (OS_SPLITING_PART == $os)
                {
                    $list['split'] = true; // 分单
                }
                $list['to_delivery'] = true; // 去发货
            }
            else
            {
                /* 状态：已确认、未付款、已发货或已收货 => 货到付款 */
                if ($priv_list['ps'])
                {
                    $list['pay'] = true; // 付款
                }
                if ($priv_list['ss'])
                {
                    if (SS_SHIPPED == $ss)
                    {
                        $list['receive'] = true; // 收货确认
                    }
                    $list['unship'] = true; // 设为未发货
                    if ($priv_list['os'])
                    {
                        $list['return'] = true; // 退货
                    }
                }
            }
        }
        else
        {
            /* 状态：已确认、已付款和付款中 */
            if (SS_UNSHIPPED == $ss || SS_PREPARING == $ss)
            {
                /* 状态：已确认、已付款和付款中、未发货（配货中） => 不是货到付款 */
                if ($priv_list['ss'])
                {
                    if (SS_UNSHIPPED == $ss)
                    {
                        $list['prepare'] = true; // 配货
                    }
                    $list['split'] = true; // 分单
                }
                if ($priv_list['ps'])
                {
                    $list['unpay'] = true; // 设为未付款
                    if ($priv_list['os'])
                    {
                        $list['cancel'] = true; // 取消
                    }
                }
            }
            /* 状态：已确认、未付款、发货中 */
            elseif (SS_SHIPPED_ING == $ss || SS_SHIPPED_PART == $ss)
            {
                // 部分分单
                if (OS_SPLITING_PART == $os)
                {
                    $list['split'] = true; // 分单
                }
                $list['to_delivery'] = true; // 去发货
            }
            else
            {
                /* 状态：已确认、已付款和付款中、已发货或已收货 */
                if ($priv_list['ss'])
                {
                    if (SS_SHIPPED == $ss)
                    {
                        $list['receive'] = true; // 收货确认
                    }
                    if (!$is_cod)
                    {
                        $list['unship'] = true; // 设为未发货
                    }
                }
                if ($priv_list['ps'] && $is_cod)
                {
                    $list['unpay']  = true; // 设为未付款
                }
                if ($priv_list['os'] && $priv_list['ss'] && $priv_list['ps'])
                {
                    $list['return'] = true; // 退货（包括退款）
                }
            }
        }
    }
    elseif (OS_CANCELED == $os)
    {
        /* 状态：取消 */
        if ($priv_list['os'])
        {
            $list['confirm'] = true;
        }
        if ($priv_list['edit'])
        {
            $list['remove'] = true;
        }
    }
    elseif (OS_INVALID == $os)
    {
        /* 状态：无效 */
        if ($priv_list['os'])
        {
            $list['confirm'] = true;
        }
        if ($priv_list['edit'])
        {
            $list['remove'] = true;
        }
    }
    elseif (OS_RETURNED == $os)
    {
        /* 状态：退货 */
        if ($priv_list['os'])
        {
            $list['confirm'] = true;
        }
    }

    if($ss == SS_UNSHIPPED || $ss == SS_PREPARING ){
        $list['showarea']    = true;
    }else{
        $list['showarea']    = false;
    }

    /* 修正发货操作 */
    if (!empty($list['split']))
    {
        /* 如果是团购活动且未处理成功，不能发货 */
        if ($order['extension_code'] == 'group_buy')
        {
            include_once(ROOT_PATH . 'includes/lib_goods.php');
            $group_buy = group_buy_info(intval($order['extension_id']));
            if ($group_buy['status'] != GBS_SUCCEED)
            {
                unset($list['split']);
                unset($list['to_delivery']);
            }
        }

        /* 如果部分发货 不允许 取消 订单 */
        if (order_deliveryed($order['order_id']))
        {
            $list['return'] = true; // 退货（包括退款）
            unset($list['cancel']); // 取消
        }
    }

    /* 售后 */
    $list['after_service'] = true;

    return $list;
}

/**
 * 处理编辑订单时订单金额变动
 * @param   array   $order  订单信息
 * @param   array   $msgs   提示信息
 * @param   array   $links  链接信息
 */
function handle_order_money_change($order, &$msgs, &$links)
{
    $order_id = $order['order_id'];
    if ($order['pay_status'] == PS_PAYED || $order['pay_status'] == PS_PAYING)
    {
        /* 应付款金额 */
        $money_dues = $order['order_amount'];
        if ($money_dues > 0)
        {
            /* 修改订单为未付款 */
            update_order($order_id, array('pay_status' => PS_UNPAYED, 'pay_time' => 0));
            $msgs[]     = $GLOBALS['_LANG']['amount_increase'];
            $links[]    = array('text' => $GLOBALS['_LANG']['order_info'], 'href' => 'order.php?act=info&order_id=' . $order_id);
        }
        elseif ($money_dues < 0)
        {
            $anonymous  = $order['user_id'] > 0 ? 0 : 1;
            $msgs[]     = $GLOBALS['_LANG']['amount_decrease'];
            $links[]    = array('text' => $GLOBALS['_LANG']['refund'], 'href' => 'order.php?act=process&func=load_refund&anonymous=' .
                $anonymous . '&order_id=' . $order_id . '&refund_amount=' . abs($money_dues));
        }
    }
}

/**
 *  获取订单列表信息
 *
 * @access  public
 * @param
 *
 * @return void
 */
function order_list($refund_ex="",$type=0,$pan_c=0)
{
    $result = get_filter();
    if ($result === false)
    {
        /* 过滤信息 */
        $filter['order_sn'] = empty($_REQUEST['order_sn']) ? '' : trim($_REQUEST['order_sn']);
        if (!empty($_GET['is_ajax']) && $_GET['is_ajax'] == 1)
        {
            $_REQUEST['consignee'] = json_str_iconv($_REQUEST['consignee']);
            //$_REQUEST['address'] = json_str_iconv($_REQUEST['address']);
        }
        $filter['consignee'] = empty($_REQUEST['consignee']) ? '' : trim($_REQUEST['consignee']);
        $filter['email'] = empty($_REQUEST['email']) ? '' : trim($_REQUEST['email']);
        $filter['address'] = empty($_REQUEST['address']) ? '' : trim($_REQUEST['address']);
        $filter['zipcode'] = empty($_REQUEST['zipcode']) ? '' : trim($_REQUEST['zipcode']);
        $filter['tel'] = empty($_REQUEST['tel']) ? '' : trim($_REQUEST['tel']);
        $filter['o_tel'] = empty($_REQUEST['o_tel']) ? '' : trim($_REQUEST['o_tel']);
        $filter['mobile'] = empty($_REQUEST['mobile']) ? 0 : intval($_REQUEST['mobile']);
        $filter['country'] = empty($_REQUEST['country']) ? 0 : intval($_REQUEST['country']);
        $filter['province'] = empty($_REQUEST['province']) ? 0 : intval($_REQUEST['province']);
        $filter['city'] = empty($_REQUEST['city']) ? 0 : intval($_REQUEST['city']);
        $filter['district'] = empty($_REQUEST['district']) ? 0 : intval($_REQUEST['district']);
        $filter['shipping_id'] = empty($_REQUEST['shipping_id']) ? 0 : intval($_REQUEST['shipping_id']);
        $filter['pay_id'] = empty($_REQUEST['pay_id']) ? 0 : intval($_REQUEST['pay_id']);
        $filter['order_status'] = isset($_REQUEST['order_status']) ? intval($_REQUEST['order_status']) : -1;
        $filter['shipping_status'] = isset($_REQUEST['shipping_status']) ? intval($_REQUEST['shipping_status']) : -1;
        $filter['pay_status'] = isset($_REQUEST['pay_status']) ? intval($_REQUEST['pay_status']) : -1;
        $filter['user_id'] = empty($_REQUEST['user_id']) ? 0 : intval($_REQUEST['user_id']);
        $filter['user_name'] = empty($_REQUEST['user_name']) ? '' : trim($_REQUEST['user_name']);
        $filter['composite_status'] = isset($_REQUEST['composite_status']) ? intval($_REQUEST['composite_status']) : -1;
        $filter['composite_alist'] = isset($_REQUEST['composite_alist']) ? intval($_REQUEST['composite_alist']) : -1;//增加店铺搜索
        $filter['group_buy_id'] = isset($_REQUEST['group_buy_id']) ? intval($_REQUEST['group_buy_id']) : 0;
        $filter['referer'] = isset($_REQUEST['referer']) ? $_REQUEST['referer'] : -1;//增加來源搜索
       
        $filter['sort_by'] = empty($_REQUEST['sort_by']) ? 'add_time' : trim($_REQUEST['sort_by']);
        $filter['sort_order'] = empty($_REQUEST['sort_order']) ? 'DESC' : trim($_REQUEST['sort_order']);

 $filter['start_time'] = empty($_REQUEST['start_time']) ? '' : (strpos($_REQUEST['start_time'], '-') > 0 ?  local_strtotime($_REQUEST['start_time']) : $_REQUEST['start_time']);
        $filter['end_time'] = empty($_REQUEST['end_time']) ? '' : (strpos($_REQUEST['end_time'], '-') > 0 ?  local_strtotime($_REQUEST['end_time']) : $_REQUEST['end_time']);
//echo $_REQUEST['start_date'];die;
        $where = 'WHERE 1 ';
        //mod by coolvee.com 酷唯软件出品
        if(!empty($refund_ex)&&$type==0 )
        {
            $arr = $GLOBALS['db']->getCol("select distinct order_id from ".$GLOBALS['ecs']->table("order_goods")." where   ".$refund_ex);
            $arr[] = 0;
            $where .= " and o.order_id ".db_create_in($arr);
        }
        if($type == 1)
        {
        	$where.= $refund_ex;
        }

        //臺灣訂單
        if ($_SESSION['admin_id'] == 64)
        {
            $where .= " AND o.cart_rate = 7";
        }
        
        if ($filter['order_sn'])
        {
            $where .= " AND o.order_sn LIKE '%" . mysql_like_quote($filter['order_sn']) . "%'";
        }
        if ($filter['consignee'])
        {
            $where .= " AND o.consignee LIKE '%" . mysql_like_quote($filter['consignee']) . "%'";
        }
        if ($filter['email'])
        {
            $where .= " AND o.email LIKE '%" . mysql_like_quote($filter['email']) . "%'";
        }
        if ($filter['address'])
        {
            $where .= " AND o.address LIKE '%" . mysql_like_quote($filter['address']) . "%'";
        }
        if ($filter['zipcode'])
        {
            $where .= " AND o.zipcode LIKE '%" . mysql_like_quote($filter['zipcode']) . "%'";
        }
        if ($filter['tel'])
        {
            $where .= " AND o.tel LIKE '%" . mysql_like_quote($filter['tel']) . "%'";
        }
        if ($filter['o_tel'])
        {
        	
            $sql = "select user_id from ".$GLOBALS['ecs']->table('users')." where mobile_phone LIKE '%" . mysql_like_quote($filter['o_tel']) . "%' or home_phone LIKE '%" .mysql_like_quote($filter['o_tel']) . "%'";
            $ul = $GLOBALS['db']->getAll($sql);
            $u_l=array();
            foreach($ul as $vu){
                $u_l[]=$vu['user_id'];
            }
            if(!empty($u_l)){
                $where .= " AND (";
            }else{
                $where .= " AND ";
            }
            $where .= " (o.tel LIKE '%" . mysql_like_quote($filter['o_tel']) . "%' or o.mobile LIKE '%" .mysql_like_quote($filter['o_tel']) . "%')";

            if(!empty($u_l)){
                $ut = implode(',',$u_l);
                $where .= " or o.user_id in ($ut))";
            }
        }
        if ($filter['mobile'])
        {
            $where .= " AND o.mobile LIKE '%" .mysql_like_quote($filter['mobile']) . "%'";
        }
        if ($filter['country'])
        {
            $where .= " AND o.country = '$filter[country]'";
        }
        if ($filter['province'])
        {
            $where .= " AND o.province = '$filter[province]'";
        }
        if ($filter['city'])
        {
            $where .= " AND o.city = '$filter[city]'";
        }
        if ($filter['district'])
        {
            $where .= " AND o.district = '$filter[district]'";
        }
        if ($filter['shipping_id'])
        {
            $where .= " AND o.shipping_id  = '$filter[shipping_id]'";
        }
        if ($filter['pay_id'])
        {
            $where .= " AND o.pay_id  = '$filter[pay_id]'";
        }
        if ($filter['order_status'] != -1)
        {
            $where .= " AND o.order_status  = '$filter[order_status]'";
        }
        if ($filter['shipping_status'] != -1)
        {
            $where .= " AND o.shipping_status = '$filter[shipping_status]'";
        }
        if ($filter['pay_status'] != -1)
        {
            $where .= " AND o.pay_status = '$filter[pay_status]'";
        }
        if ($filter['user_id'])
        {
            $where .= " AND o.user_id = '$filter[user_id]'";
        }
        if ($filter['user_name'])
        {
            $where .= " AND u.user_name LIKE '%" . mysql_like_quote($filter['user_name']) . "%'";
        }
        if ($filter['start_time'])
        {
            $where .= " AND o.add_time >= '$filter[start_time]'";
        }
        if ($filter['end_time'])
        {
            $where .= " AND o.add_time <= '$filter[end_time]'";
        }
		if($filter['composite_alist']!=-1)//增加店铺搜索  wuxurong
		{
			
			$where .=" AND o.areaid =".$filter['composite_alist'];
		}
       if($filter['referer']==9)
		{
			$where .=" AND o.cart_rate ='".$filter['referer']."' ";
		}elseif($filter['referer']==7)
		{
			$where .=" AND o.cart_rate ='".$filter['referer']."' ";
		}else if($filter['referer']==4)
		{
			$where .=" AND (o.cart_rate <>7 and o.cart_rate <>9)  ";
		}else 
		{
			$where .=" AND (referer='本站' or referer='網絡訂單')  ";
		}
		
            //$where .=" AND (o.referer ='".'本站'."' or o.referer = '' )";
       if($pan_c ==0) 
        //综合状态
        switch($filter['composite_status'])
        {
            case CS_AWAIT_PAY :
                $where .= order_query_sql('await_pay');
                break;

            case CS_AWAIT_SHIP :
                $where .= order_query_sql('await_ship');
                break;

            case CS_FINISHED :
                $where .= order_query_sql('finished');
                break;

            case PS_PAYING :
                if ($filter['composite_status'] != -1)
                {
                    $where .= " AND o.pay_status = '$filter[composite_status]' ";
					
                }
                break;
            case OS_SHIPPED_PART :
                if ($filter['composite_status'] != -1)
                {
                    $where .= " AND o.shipping_status  = '$filter[composite_status]'-2 ";
                
				}
                break;
            default:
                if ($filter['composite_status'] != -1)
                {
                    $where .= " AND o.order_status = '$filter[composite_status]' ";
					
                }
        }

        /* 团购订单 */
        if ($filter['group_buy_id'])
        {
            $where .= " AND o.extension_code = 'group_buy' AND o.extension_id = '$filter[group_buy_id]' ";
        }

        /* 如果管理员属于某个办事处，只列出这个办事处管辖的订单 */
        $sql = "SELECT agency_id FROM " . $GLOBALS['ecs']->table('admin_user') . " WHERE user_id = '$_SESSION[admin_id]'";
        $agency_id = $GLOBALS['db']->getOne($sql);
        if ($agency_id > 0)
        {
            $where .= " AND o.agency_id = '$agency_id' ";
        }

        $nav1 = $GLOBALS['db']->GetOne ( 'SELECT areaid FROM ' . $GLOBALS['ecs']->table ( 'admin_user' ) . " WHERE user_id = '" . $_SESSION ['admin_id'] . "'" );
        if($nav1 >0)
        {
        	$where .=" AND o.areaid=".$nav1;
        }
        
        /* 分页大小 */
        $filter['page'] = empty($_REQUEST['page']) || (intval($_REQUEST['page']) <= 0) ? 1 : intval($_REQUEST['page']);

        if (isset($_REQUEST['page_size']) && intval($_REQUEST['page_size']) > 0)
        {
            $filter['page_size'] = intval($_REQUEST['page_size']);
        }
        elseif (isset($_COOKIE['ECSCP']['page_size']) && intval($_COOKIE['ECSCP']['page_size']) > 0)
        {
            $filter['page_size'] = intval($_COOKIE['ECSCP']['page_size']);
        }
        else
        {
            $filter['page_size'] = 15;
        }

        /* 记录总数 */
        if ($filter['user_name'])
        {
            $sql = "SELECT COUNT(*) FROM " . $GLOBALS['ecs']->table('order_info') . " AS o ,".
                   $GLOBALS['ecs']->table('users') . " AS u " . $where;
        }
        else
        {
            $sql = "SELECT COUNT(*) FROM " . $GLOBALS['ecs']->table('order_info') . " AS o ". $where;
        }

//$sql = "SELECT * FROM `ecs_order_info` where order_sn<2024010600000 and order_sn>2023052500000 AND (referer='本站' or referer='網絡訂單') AND order_status IN ('1','5') AND shipping_status IN ('1','2','10') AND pay_status IN ('2','1') ORDER BY `ecs_order_info`.`order_id` ASC";
        $filter['record_count']   = $GLOBALS['db']->getOne($sql);
        $filter['page_count']     = $filter['record_count'] > 0 ? ceil($filter['record_count'] / $filter['page_size']) : 1;

        /* 查询 */
        $sql = "SELECT o.order_id,o.areaid,o.jd,o.discount,o.madian_one,o.madian_tow,o.madian_tel,o.shipping_sf,o.sf_letao,o.sf_ebuy,o.pay_name,o.shipping_name, o.order_sn, o.add_time,o.pay_time, o.order_status,o.cart_rate, o.shipping_status, o.shipping_id, o.order_amount, o.money_paid, o.referer, " .
                    "o.pay_status, o.consignee, o.address, o.email, o.tel, o.shop_pay_yun, o.user_pay_account, o.user_pay_account_ture, o.extension_code, o.extension_id, " .
                    " o.dl_surplus,o.surplus,(o.dl_surplus+o.dl_surplus_no+o.dlfcmoney_hk) as total_dl ,(o.surplus+o.fdl_surplus_no+o.dlfcmoney_area_qt) as total_fdl,o.dl_surplus_no,o.fdl_surplus_no, ".
                    "(" . order_amount_field('o.') . ") AS total_fee, " .
                    "IFNULL(u.user_name, '" .$GLOBALS['_LANG']['anonymous']. "') AS buyer ".
                " FROM " . $GLOBALS['ecs']->table('order_info') . " AS o " .
                " LEFT JOIN " .$GLOBALS['ecs']->table('users'). " AS u ON u.user_id=o.user_id ". $where .
                " ORDER BY $filter[sort_by] $filter[sort_order] ".
                " LIMIT " . ($filter['page'] - 1) * $filter['page_size'] . ",$filter[page_size]";
		
	
		
        foreach (array('order_sn', 'consignee', 'email', 'address', 'zipcode', 'tel', 'user_name') AS $val)
        {
            $filter[$val] = stripslashes($filter[$val]);
        }
        set_filter($filter, $sql);
    }
    else
    {
        $sql    = $result['sql'];
        $filter = $result['filter'];
    }
	//$sql = "SELECT o.order_id,o.areaid,o.jd,o.discount,o.madian_one,o.madian_tow,o.madian_tel,o.shipping_sf,o.sf_letao,o.sf_ebuy,o.pay_name,o.shipping_name, o.order_sn, o.add_time,o.pay_time, o.order_status,o.cart_rate, o.shipping_status, o.shipping_id, o.order_amount, o.money_paid, o.referer, o.pay_status, o.consignee, o.address, o.email, o.tel, o.shop_pay_yun, o.user_pay_account, o.user_pay_account_ture, o.extension_code, o.extension_id, o.dl_surplus,o.surplus,(o.dl_surplus+o.dl_surplus_no+o.dlfcmoney_hk) as total_dl ,(o.surplus+o.fdl_surplus_no+o.dlfcmoney_area_qt) as total_fdl,o.dl_surplus_no,o.fdl_surplus_no, ( o.goods_amount + o.tax + o.shipping_fee + o.insure_fee + o.pay_fee + o.pack_fee + o.card_fee ) AS total_fee, IFNULL(u.user_name, '匿名用戶') AS buyer FROM `webpos`.`ecs_order_info` AS o LEFT JOIN `webpos`.`ecs_users` AS u ON u.user_id=o.user_id WHERE 1 AND (referer='本站' or referer='網絡訂單') AND order_status IN ('1','5') AND shipping_status IN ('1','2','10') AND pay_status IN ('2','1') and order_sn<2024010600000 and order_sn>2023052500000";
    $row = $GLOBALS['db']->getAll($sql);

    /* 格式话数据 */
    foreach ($row AS $key => $value)
    {
    	$dl_pd = 0;
    	if($value['total_dl']>0)
    	{
    		$dl_pd = 1;
    	}
		//--------------调拨单--------------------------
		$sql = "SELECT order_id,transfers_sn,status,callout_area_name,callin_area_name from ecs_transfers where order_id =".$value['order_id'];
		$transfers_list = $GLOBALS['db']->getAll($sql);
		$transfers_string = '';
		foreach($transfers_list as $t=>$tv)
		{
			$ztstring = '';
			if($tv['status']==0)
			{
				$ztstring = '待确认';
			}else if($tv['status']==1)
			{
				$ztstring = '调拨装配';
			}else if($tv['status']==2)
			{
				$ztstring = ' 回库';
			}else if($tv['status']==3)
			{
				$ztstring = ' 调拨途中';
			}else if($tv['status']==4)
			{
				$ztstring = ' 正常到货';
			}
			else if($tv['status']==5)
			{
				$ztstring = ' 归档';
			}
			else if($tv['status']==-1)
			{
				$ztstring = ' 無效';
			}
			$transfers_string = "調撥單：".$tv['transfers_sn']."從".$tv['callout_area_name']."到".$tv['callin_area_name'].$ztstring."<br/>";
		}
		$row[$key]['transfers_string'] = $transfers_string;
		//--------------调拨单--------------------------
		//$sql = "select sum(goods_number) from ecs_order_goods where order_id=".$value['order_id'];
		//$row[$key]['goods_numbertt'] = $GLOBALS['db']->getOne($sql);
		//-------------------------------------------------
		
    	$row[$key]['dl_pd'] = $dl_pd;
    	$row[$key]['total_dl'] = 'HKD $'.$value['total_dl'];
    	$row[$key]['dl_surplus_no'] = 'HKD $'.$value['dl_surplus_no'];
    	$row[$key]['total_fdl'] = price_format_app($value['total_fdl'], $value['cart_rate']);
    	$row[$key]['fdl_surplus_no'] = price_format_app($value['fdl_surplus_no'], $value['cart_rate']);
    	if($value['shipping_id']==5)
    	{
    		$row[$key]['shipping_name'] ='順豐服務';
    	}
        $row[$key]['formated_order_amount'] = price_format_app($value['order_amount'], $value['cart_rate']);
        $row[$key]['formated_money_paid'] = price_format_app($value['money_paid'], $value['cart_rate']);
        $row[$key]['formated_total_fee'] = price_format_app($value['total_fee']-$value['discount'], $value['cart_rate']);
        $row[$key]['short_order_time'] = local_date('y-m-d H:i', $value['add_time']);
        $row[$key]['short_pay_time'] = local_date('m-d H:i', $value['pay_time']);
        //mod by coolvee.com 酷唯软件出品
        $res = get_order_goods_list($value['order_id'], " and refund_status>0");
		
		$row[$key]['refund_goods_list'] = $res;
		if($value['shipping_sf']>0)
		{
			$sql = "select * from ".$GLOBALS['ecs']->table('shipping_sf')." where id=".$value['shipping_sf'];
			$sf = $GLOBALS['db']->getRow($sql);
			$row[$key]['sf_code'] = $sf['code'];
			$row[$key]['sf_address'] = $sf['address'];
		}
		
		if($value['jd']>0)//京东
		{
			$sql = "select * from ".$GLOBALS['ecs']->table('shipping_jd')." where id=".$value['jd'];
			$sf = $GLOBALS['db']->getRow($sql);
			$row[$key]['sf_code'] = $sf['code'];
			$row[$key]['sf_address'] = $sf['address'];
		}
		$row[$key]['sf_letao'] =$value['sf_letao'];
		if($value['sf_letao']>0&&$value['sf_letao']<>999)
		{
			$sql = "select * from ".$GLOBALS['ecs']->table('shipping_letao')." where id=".$value['sf_letao'];
			$sf = $GLOBALS['db']->getRow($sql);
			$row[$key]['sf_code'] = $sf['code'];
			
			$row[$key]['sf_address'] = $sf['address'];
			
		}
		$row[$key]['madian_one'] = $value['madian_one'];
		$row[$key]['madian_tow'] = $value['madian_tow'];
		$row[$key]['madian_tel'] = $value['madian_tel'];
		$row[$key]['sf_ebuy'] =$value['sf_ebuy'];
		if(isset($value['sf_ebuy'])&&$value['sf_ebuy']>0&&$value['sf_ebuy']<>666)
		{
			$sql = "select * from ".$GLOBALS['ecs']->table('shipping_ebuy')." where id=".$value['sf_ebuy'];
			$sf = $GLOBALS['db']->getRow($sql);
			if(isset($sf))
			{
			$row[$key]['sf_code'] = $sf['code'];
			$row[$key]['sf_address'] = $sf['address'];
			}	
		}
		$row[$key]['is_refund'] = 0;
		if(!empty($res)){
			$rec = array();
			foreach ($res as $k=>$v){
				if(intval($v['refund_status']) == 20){
					$row[$key]['is_refund'] = 1;
				}
				$rec[]=$v['rec_id'];
			}
			$row[$key]['rec_list'] = implode('|',$rec);
		}
		
        if ($value['order_status'] == OS_INVALID || $value['order_status'] == OS_CANCELED)
        {
            /* 如果该订单为无效或取消则显示删除链接 */
            $row[$key]['can_remove'] = 1;
        }
        else
        {
            $row[$key]['can_remove'] = 0;
        }
        
        $sql1 = 'SELECT areaname FROM '.$GLOBALS['ecs']->table('area').' where areaid ='.$value['areaid'];
        $ec_salt =$GLOBALS['db']->getOne($sql1);
        $row[$key]['areaname']     = $ec_salt;
        if(empty($row[$key]['areaname']) )
        {
        	$row[$key]['areaname'] = "未指派发货店铺";
        }
        
        $sql2 = "select * from ".$GLOBALS['ecs']->table('order_action')." where order_id=".$value['order_id'];
        $action_list = $GLOBALS['db']->getAll($sql2);
        $action_string = '';
        foreach ($action_list as $kk=>$vv)
        {
        	if(isset($vv['action_note'])&&$vv['action_note']!='')
        	{
        		$action_string = $action_string.$vv['action_note'].'<br/>';
        	}
        	
        	$row[$key]['action'] =  $action_string;
        }
    }
    
    $arr = array('orders' => $row, 'filter' => $filter, 'page_count' => $filter['page_count'], 'record_count' => $filter['record_count']);


    return $arr;
}

/**
 * 更新订单对应的 pay_log
 * 如果未支付，修改支付金额；否则，生成新的支付log
 * @param   int     $order_id   订单id
 */
function update_pay_log($order_id)
{
    $order_id = intval($order_id);
    if ($order_id > 0)
    {
        $sql = "SELECT order_amount FROM " . $GLOBALS['ecs']->table('order_info') .
                " WHERE order_id = '$order_id'";
        $order_amount = $GLOBALS['db']->getOne($sql);
        if (!is_null($order_amount))
        {
            $sql = "SELECT log_id FROM " . $GLOBALS['ecs']->table('pay_log') .
                    " WHERE order_id = '$order_id'" .
                    " AND order_type = '" . PAY_ORDER . "'" .
                    " AND is_paid = 0";
            $log_id = intval($GLOBALS['db']->getOne($sql));
            if ($log_id > 0)
            {
                /* 未付款，更新支付金额 */
                $sql = "UPDATE " . $GLOBALS['ecs']->table('pay_log') .
                        " SET order_amount = '$order_amount' " .
                        "WHERE log_id = '$log_id' LIMIT 1";
            }
            else
            {
                /* 已付款，生成新的pay_log */
                $sql = "INSERT INTO " . $GLOBALS['ecs']->table('pay_log') .
                        " (order_id, order_amount, order_type, is_paid)" .
                        "VALUES('$order_id', '$order_amount', '" . PAY_ORDER . "', 0)";
            }
            $GLOBALS['db']->query($sql);
        }
    }
}

/**
 * 取得供货商列表
 * @return array    二维数组
 */
function get_suppliers_list()
{
    $sql = 'SELECT *
            FROM ' . $GLOBALS['ecs']->table('suppliers') . '
            WHERE is_check = 1
            ORDER BY suppliers_name ASC';
    $res = $GLOBALS['db']->getAll($sql);

    if (!is_array($res))
    {
        $res = array();
    }

    return $res;
}

/**
 * 取得订单商品
 * @param   array     $order  订单数组
 * @return array
 */
function get_order_goods($order)
{
    $goods_list = array();
    $goods_attr = array();
    $sql = "SELECT o.*, g.suppliers_id AS suppliers_id,IF(o.product_id > 0, p.product_number, g.goods_number) AS storage, o.goods_attr, IFNULL(b.brand_name, '') AS brand_name, p.product_sn " .
            "FROM " . $GLOBALS['ecs']->table('order_goods') . " AS o ".
            "LEFT JOIN " . $GLOBALS['ecs']->table('products') . " AS p ON o.product_id = p.product_id " .
            "LEFT JOIN " . $GLOBALS['ecs']->table('goods') . " AS g ON o.goods_id = g.goods_id " .
            "LEFT JOIN " . $GLOBALS['ecs']->table('brand') . " AS b ON g.brand_id = b.brand_id " .
            "WHERE o.order_id = '$order[order_id]' ";
    $res = $GLOBALS['db']->query($sql);
    while ($row = $GLOBALS['db']->fetchRow($res))
    {
        // 虚拟商品支持
        if ($row['is_real'] == 0)
        {
            /* 取得语言项 */
            $filename = ROOT_PATH . 'plugins/' . $row['extension_code'] . '/languages/common_' . $GLOBALS['_CFG']['lang'] . '.php';
            if (file_exists($filename))
            {
                include_once($filename);
                if (!empty($GLOBALS['_LANG'][$row['extension_code'].'_link']))
                {
                    $row['goods_name'] = $row['goods_name'] . sprintf($GLOBALS['_LANG'][$row['extension_code'].'_link'], $row['goods_id'], $order['order_sn']);
                }
            }
        }

        $row['formated_subtotal']       = price_format($row['goods_price'] * $row['goods_number']);
        $row['formated_goods_price']    = price_format($row['goods_price']);

        $goods_attr[] = explode(' ', trim($row['goods_attr'])); //将商品属性拆分为一个数组

        if ($row['extension_code'] == 'package_buy')
        {
            $row['storage'] = '';
            $row['brand_name'] = '';
            $row['package_goods_list'] = get_package_goods_list($row['goods_id']);
           
        }
        
        //处理货品id
        $row['product_id'] = empty($row['product_id']) ? 0 : $row['product_id'];

        $goods_list[] = $row;
    }

    $attr = array();
    $arr  = array();
    foreach ($goods_attr AS $index => $array_val)
    {
        foreach ($array_val AS $value)
        {
            $arr = explode(':', $value);//以 : 号将属性拆开
            $attr[$index][] =  @array('name' => $arr[0], 'value' => $arr[1]);
        }
    }

    return array('goods_list' => $goods_list, 'attr' => $attr);
}

/**
 * 取得礼包列表
 * @param   integer     $package_id  订单商品表礼包类商品id
 * @return array
 */
function get_package_goods_list($package_id)
{
    $sql = "SELECT pg.goods_id, g.goods_name, (CASE WHEN pg.product_id > 0 THEN p.product_number ELSE g.goods_number END) AS goods_number, p.goods_attr, p.product_id, pg.goods_number AS
            order_goods_number, g.goods_sn, g.is_real, p.product_sn
            FROM " . $GLOBALS['ecs']->table('package_goods') . " AS pg
                LEFT JOIN " .$GLOBALS['ecs']->table('goods') . " AS g ON pg.goods_id = g.goods_id
                LEFT JOIN " . $GLOBALS['ecs']->table('products') . " AS p ON pg.product_id = p.product_id
            WHERE pg.package_id = '$package_id'";
    $resource = $GLOBALS['db']->query($sql);
    if (!$resource)
    {
        return array();
    }

    $row = array();

    /* 生成结果数组 取存在货品的商品id 组合商品id与货品id */
    $good_product_str = '';
    while ($_row = $GLOBALS['db']->fetch_array($resource))
    {
        if ($_row['product_id'] > 0)
        {
            /* 取存商品id */
            $good_product_str .= ',' . $_row['goods_id'];

            /* 组合商品id与货品id */
            $_row['g_p'] = $_row['goods_id'] . '_' . $_row['product_id'];
        }
        else
        {
            /* 组合商品id与货品id */
            $_row['g_p'] = $_row['goods_id'];
        }

        //生成结果数组
        $row[] = $_row;
    }
    $good_product_str = trim($good_product_str, ',');

    /* 释放空间 */
    unset($resource, $_row, $sql);

    /* 取商品属性 */
    if ($good_product_str != '')
    {
        $sql = "SELECT ga.goods_attr_id, ga.attr_value, ga.attr_price, a.attr_name
                FROM " .$GLOBALS['ecs']->table('goods_attr'). " AS ga, " .$GLOBALS['ecs']->table('attribute'). " AS a
                WHERE a.attr_id = ga.attr_id
                AND a.attr_type = 1
                AND goods_id IN ($good_product_str)";
        $result_goods_attr = $GLOBALS['db']->getAll($sql);

        $_goods_attr = array();
        foreach ($result_goods_attr as $value)
        {
            $_goods_attr[$value['goods_attr_id']] = $value;
        }
    }

    /* 过滤货品 */
    $format[0] = "%s:%s[%d] <br>";
    $format[1] = "%s--[%d]";
    foreach ($row as $key => $value)
    {
        if ($value['goods_attr'] != '')
        {
            $goods_attr_array = explode('|', $value['goods_attr']);

            $goods_attr = array();
            foreach ($goods_attr_array as $_attr)
            {
                $goods_attr[] = sprintf($format[0], $_goods_attr[$_attr]['attr_name'], $_goods_attr[$_attr]['attr_value'], $_goods_attr[$_attr]['attr_price']);
            }

            $row[$key]['goods_attr_str'] = implode('', $goods_attr);
        }

        $row[$key]['goods_name'] = sprintf($format[1], $value['goods_name'], $value['order_goods_number']);
    }

    return $row;


//    $sql = "SELECT pg.goods_id, CONCAT(g.goods_name, ' -- [', pg.goods_number, ']') AS goods_name,
//            g.goods_number, pg.goods_number AS order_goods_number, g.goods_sn, g.is_real " .
//            "FROM " . $GLOBALS['ecs']->table('package_goods') . " AS pg, " .
//                $GLOBALS['ecs']->table('goods') . " AS g " .
//            "WHERE pg.package_id = '$package_id' " .
//            "AND pg.goods_id = g.goods_id ";
//    $row = $GLOBALS['db']->getAll($sql);
//
//    return $row;
}

/**
 * 订单单个商品或货品的已发货数量
 *
 * @param   int     $order_id       订单 id
 * @param   int     $goods_id       商品 id
 * @param   int     $product_id     货品 id
 *
 * @return  int
 */
function order_delivery_num($order_id, $goods_id, $product_id = 0)
{
    $sql = 'SELECT SUM(G.send_number) AS sums
            FROM ' . $GLOBALS['ecs']->table('delivery_goods') . ' AS G, ' . $GLOBALS['ecs']->table('delivery_order') . ' AS O
            WHERE O.delivery_id = G.delivery_id
            AND O.status = 0
            AND O.order_id = ' . $order_id . '
            AND G.extension_code <> "package_buy"
            AND G.goods_id = ' . $goods_id;

    $sql .= ($product_id > 0) ? " AND G.product_id = '$product_id'" : '';

    $sum = $GLOBALS['db']->getOne($sql);

    if (empty($sum))
    {
        $sum = 0;
    }

    return $sum;
}

/**
 * 判断订单是否已发货（含部分发货）
 * @param   int     $order_id  订单 id
 * @return  int     1，已发货；0，未发货
 */
function order_deliveryed($order_id)
{
    $return_res = 0;

    if (empty($order_id))
    {
        return $return_res;
    }

    $sql = 'SELECT COUNT(delivery_id)
            FROM ' . $GLOBALS['ecs']->table('delivery_order') . '
            WHERE order_id = \''. $order_id . '\'
            AND status = 0';
    $sum = $GLOBALS['db']->getOne($sql);

    if ($sum)
    {
        $return_res = 1;
    }

    return $return_res;
}

/**
 * 更新订单商品信息
 * @param   int     $order_id       订单 id
 * @param   array   $_sended        Array(‘商品id’ => ‘此单发货数量’)
 * @param   array   $goods_list
 * @return  Bool
 */
function update_order_goods($order_id, $_sended, $goods_list = array())
{
    if (!is_array($_sended) || empty($order_id))
    {
        return false;
    }

    foreach ($_sended as $key => $value)
    {
        // 超值礼包
        if (is_array($value))
        {
            if (!is_array($goods_list))
            {
                $goods_list = array();
            }

            foreach ($goods_list as $goods)
            {
                if (($key != $goods['rec_id']) || (!isset($goods['package_goods_list']) || !is_array($goods['package_goods_list'])))
                {
                    continue;
                }

                $goods['package_goods_list'] = package_goods($goods['package_goods_list'], $goods['goods_number'], $goods['order_id'], $goods['extension_code'], $goods['goods_id']);
                $pg_is_end = true;

                foreach ($goods['package_goods_list'] as $pg_key => $pg_value)
                {
                    if ($pg_value['order_send_number'] != $pg_value['sended'])
                    {
                        $pg_is_end = false; // 此超值礼包，此商品未全部发货

                        break;
                    }
                }

                // 超值礼包商品全部发货后更新订单商品库存
                if ($pg_is_end)
                {
                    $sql = "UPDATE " . $GLOBALS['ecs']->table('order_goods') . "
                            SET send_number = goods_number
                            WHERE order_id = '$order_id'
                            AND goods_id = '" . $goods['goods_id'] . "' ";

                    $GLOBALS['db']->query($sql, 'SILENT');
                }
            }
        }
        // 商品（实货）（货品）
        elseif (!is_array($value))
        {
            /* 检查是否为商品（实货）（货品） */
            foreach ($goods_list as $goods)
            {
                if ($goods['rec_id'] == $key && $goods['is_real'] == 1)
                {
                    $sql = "UPDATE " . $GLOBALS['ecs']->table('order_goods') . "
                            SET send_number = send_number + $value
                            WHERE order_id = '$order_id'
                            AND rec_id = '$key' ";
                    $GLOBALS['db']->query($sql, 'SILENT');
                    break;
                }
            }
        }
    }

    return true;
}

/**
 * 更新订单虚拟商品信息
 * @param   int     $order_id       订单 id
 * @param   array   $_sended        Array(‘商品id’ => ‘此单发货数量’)
 * @param   array   $virtual_goods  虚拟商品列表
 * @return  Bool
 */
function update_order_virtual_goods($order_id, $_sended, $virtual_goods)
{
    if (!is_array($_sended) || empty($order_id))
    {
        return false;
    }
    if (empty($virtual_goods))
    {
        return true;
    }
    elseif (!is_array($virtual_goods))
    {
        return false;
    }

    foreach ($virtual_goods as $goods)
    {
        $sql = "UPDATE ".$GLOBALS['ecs']->table('order_goods'). "
                SET send_number = send_number + '" . $goods['num'] . "'
                WHERE order_id = '" . $order_id . "'
                AND goods_id = '" . $goods['goods_id'] . "' ";
        if (!$GLOBALS['db']->query($sql, 'SILENT'))
        {
            return false;
        }
    }

    return true;
}

/**
 * 订单中的商品是否已经全部发货
 * @param   int     $order_id  订单 id
 * @return  int     1，全部发货；0，未全部发货
 */
function get_order_finish($order_id)
{
    $return_res = 0;

    if (empty($order_id))
    {
        return $return_res;
    }

    $sql = 'SELECT COUNT(rec_id)
            FROM ' . $GLOBALS['ecs']->table('order_goods') . '
            WHERE order_id = \'' . $order_id . '\'
            AND goods_number > send_number';

    $sum = $GLOBALS['db']->getOne($sql);
    if (empty($sum))
    {
        $return_res = 1;
    }

    return $return_res;
}

/**
 * 判断订单的发货单是否全部发货
 * @param   int     $order_id  订单 id
 * @return  int     1，全部发货；0，未全部发货；-1，部分发货；-2，完全没发货；
 */
function get_all_delivery_finish($order_id)
{
    $return_res = 0;

    if (empty($order_id))
    {
        return $return_res;
    }

    /* 未全部分单 */
    if (!get_order_finish($order_id))
    {
        return $return_res;
    }
    /* 已全部分单 */
    else
    {
        // 是否全部发货
        $sql = "SELECT COUNT(delivery_id)
                FROM " . $GLOBALS['ecs']->table('delivery_order') . "
                WHERE order_id = '$order_id'
                AND status = 2 ";
        $sum = $GLOBALS['db']->getOne($sql);
        // 全部发货
        if (empty($sum))
        {
            $return_res = 1;
        }
        // 未全部发货
        else
        {
            /* 订单全部发货中时：当前发货单总数 */
            $sql = "SELECT COUNT(delivery_id)
            FROM " . $GLOBALS['ecs']->table('delivery_order') . "
            WHERE order_id = '$order_id'
            AND status <> 1 ";
            $_sum = $GLOBALS['db']->getOne($sql);
            if ($_sum == $sum)
            {
                $return_res = -2; // 完全没发货
            }
            else
            {
                $return_res = -1; // 部分发货
            }
        }
    }

    return $return_res;
}

function trim_array_walk(&$array_value)
{
    if (is_array($array_value))
    {
        array_walk($array_value, 'trim_array_walk');
    }else{
        $array_value = trim($array_value);
    }
}

function intval_array_walk(&$array_value)
{
    if (is_array($array_value))
    {
        array_walk($array_value, 'intval_array_walk');
    }else{
        $array_value = intval($array_value);
    }
}

/**
 * 删除发货单(不包括已退货的单子)
 * @param   int     $order_id  订单 id
 * @return  int     1，成功；0，失败
 */
function del_order_delivery($order_id)
{
    $return_res = 0;

    if (empty($order_id))
    {
        return $return_res;
    }

    $sql = 'DELETE O, G
            FROM ' . $GLOBALS['ecs']->table('delivery_order') . ' AS O, ' . $GLOBALS['ecs']->table('delivery_goods') . ' AS G
            WHERE O.order_id = \'' . $order_id . '\'
            AND O.status = 0
            AND O.delivery_id = G.delivery_id';
    $query = $GLOBALS['db']->query($sql, 'SILENT');

    if ($query)
    {
        $return_res = 1;
    }

    return $return_res;
}

/**
 * 删除订单所有相关单子
 * @param   int     $order_id      订单 id
 * @param   int     $action_array  操作列表 Array('delivery', 'back', ......)
 * @return  int     1，成功；0，失败
 */
function del_delivery($order_id, $action_array)
{
    $return_res = 0;

    if (empty($order_id) || empty($action_array))
    {
        return $return_res;
    }

    $query_delivery = 1;
    $query_back = 1;
    if (in_array('delivery', $action_array))
    {
        $sql = 'DELETE O, G
                FROM ' . $GLOBALS['ecs']->table('delivery_order') . ' AS O, ' . $GLOBALS['ecs']->table('delivery_goods') . ' AS G
                WHERE O.order_id = \'' . $order_id . '\'
                AND O.delivery_id = G.delivery_id';
        $query_delivery = $GLOBALS['db']->query($sql, 'SILENT');
    }
    if (in_array('back', $action_array))
    {
        $sql = 'DELETE O, G
                FROM ' . $GLOBALS['ecs']->table('back_order') . ' AS O, ' . $GLOBALS['ecs']->table('back_goods') . ' AS G
                WHERE O.order_id = \'' . $order_id . '\'
                AND O.back_id = G.back_id';
        $query_back = $GLOBALS['db']->query($sql, 'SILENT');
    }

    if ($query_delivery && $query_back)
    {
        $return_res = 1;
    }

    return $return_res;
}

/**
 *  获取发货单列表信息
 *
 * @access  public
 * @param
 *
 * @return void
 */
function delivery_list()
{
    $result = get_filter();
    if ($result === false)
    {
        $aiax = isset($_GET['is_ajax']) ? $_GET['is_ajax'] : 0;

        /* 过滤信息 */
        $filter['delivery_sn'] = empty($_REQUEST['delivery_sn']) ? '' : trim($_REQUEST['delivery_sn']);
        $filter['order_sn'] = empty($_REQUEST['order_sn']) ? '' : trim($_REQUEST['order_sn']);
        $filter['order_id'] = empty($_REQUEST['order_id']) ? 0 : intval($_REQUEST['order_id']);
        if ($aiax == 1 && !empty($_REQUEST['consignee']))
        {
            $_REQUEST['consignee'] = json_str_iconv($_REQUEST['consignee']);
        }
        $filter['consignee'] = empty($_REQUEST['consignee']) ? '' : trim($_REQUEST['consignee']);
        $filter['status'] = isset($_REQUEST['status']) ? $_REQUEST['status'] : -1;

        $filter['sort_by'] = empty($_REQUEST['sort_by']) ? 'update_time' : trim($_REQUEST['sort_by']);
        $filter['sort_order'] = empty($_REQUEST['sort_order']) ? 'DESC' : trim($_REQUEST['sort_order']);

        $where = 'WHERE 1 ';
        if ($filter['order_sn'])
        {
            $where .= " AND order_sn LIKE '%" . mysql_like_quote($filter['order_sn']) . "%'";
        }
        if ($filter['consignee'])
        {
            $where .= " AND consignee LIKE '%" . mysql_like_quote($filter['consignee']) . "%'";
        }
        if ($filter['status'] >= 0)
        {
            $where .= " AND status = '" . mysql_like_quote($filter['status']) . "'";
        }
        if ($filter['delivery_sn'])
        {
            $where .= " AND delivery_sn LIKE '%" . mysql_like_quote($filter['delivery_sn']) . "%'";
        }

        /* 获取管理员信息 */
        $admin_info = admin_info();

        /* 如果管理员属于某个办事处，只列出这个办事处管辖的发货单 */
        if ($admin_info['agency_id'] > 0)
        {
            $where .= " AND agency_id = '" . $admin_info['agency_id'] . "' ";
        }

        /* 如果管理员属于某个供货商，只列出这个供货商的发货单 */
        if ($admin_info['suppliers_id'] > 0)
        {
            $where .= " AND suppliers_id = '" . $admin_info['suppliers_id'] . "' ";
        }

        /* 分页大小 */
        $filter['page'] = empty($_REQUEST['page']) || (intval($_REQUEST['page']) <= 0) ? 1 : intval($_REQUEST['page']);

        if (isset($_REQUEST['page_size']) && intval($_REQUEST['page_size']) > 0)
        {
            $filter['page_size'] = intval($_REQUEST['page_size']);
        }
        elseif (isset($_COOKIE['ECSCP']['page_size']) && intval($_COOKIE['ECSCP']['page_size']) > 0)
        {
            $filter['page_size'] = intval($_COOKIE['ECSCP']['page_size']);
        }
        else
        {
            $filter['page_size'] = 15;
        }

        /* 记录总数 */
        $sql = "SELECT COUNT(*) FROM " . $GLOBALS['ecs']->table('delivery_order') . $where;
        $filter['record_count']   = $GLOBALS['db']->getOne($sql);
        $filter['page_count']     = $filter['record_count'] > 0 ? ceil($filter['record_count'] / $filter['page_size']) : 1;

        /* 查询 */
        $sql = "SELECT delivery_id, delivery_sn, order_sn, order_id, add_time, action_user, consignee, country,
                       province, city, district, tel, status, update_time, email, suppliers_id
                FROM " . $GLOBALS['ecs']->table("delivery_order") . "
                $where
                ORDER BY " . $filter['sort_by'] . " " . $filter['sort_order']. "
                LIMIT " . ($filter['page'] - 1) * $filter['page_size'] . ", " . $filter['page_size'] . " ";

        set_filter($filter, $sql);
    }
    else
    {
        $sql    = $result['sql'];
        $filter = $result['filter'];
    }

    /* 获取供货商列表 */
    $suppliers_list = get_suppliers_list();
    $_suppliers_list = array();
    foreach ($suppliers_list as $value)
    {
        $_suppliers_list[$value['suppliers_id']] = $value['suppliers_name'];
    }

    $row = $GLOBALS['db']->getAll($sql);

    /* 格式化数据 */
    foreach ($row AS $key => $value)
    {
        $row[$key]['add_time'] = local_date($GLOBALS['_CFG']['time_format'], $value['add_time']);
        $row[$key]['update_time'] = local_date($GLOBALS['_CFG']['time_format'], $value['update_time']);
        if ($value['status'] == 1)
        {
            $row[$key]['status_name'] = $GLOBALS['_LANG']['delivery_status'][1];
        }
        elseif ($value['status'] == 2)
        {
            $row[$key]['status_name'] = $GLOBALS['_LANG']['delivery_status'][2];
        }
        else
        {
        $row[$key]['status_name'] = $GLOBALS['_LANG']['delivery_status'][0];
        }
        $row[$key]['suppliers_name'] = isset($_suppliers_list[$value['suppliers_id']]) ? $_suppliers_list[$value['suppliers_id']] : '';
    }
    $arr = array('delivery' => $row, 'filter' => $filter, 'page_count' => $filter['page_count'], 'record_count' => $filter['record_count']);

    return $arr;
}

/**
 *  获取退货单列表信息
 *
 * @access  public
 * @param
 *
 * @return void
 */
function back_list()
{
    $result = get_filter();
    if ($result === false)
    {
        $aiax = isset($_GET['is_ajax']) ? $_GET['is_ajax'] : 0;

        /* 过滤信息 */
        $filter['delivery_sn'] = empty($_REQUEST['delivery_sn']) ? '' : trim($_REQUEST['delivery_sn']);
        $filter['order_sn'] = empty($_REQUEST['order_sn']) ? '' : trim($_REQUEST['order_sn']);
        $filter['order_id'] = empty($_REQUEST['order_id']) ? 0 : intval($_REQUEST['order_id']);
        if ($aiax == 1 && !empty($_REQUEST['consignee']))
        {
            $_REQUEST['consignee'] = json_str_iconv($_REQUEST['consignee']);
        }
        $filter['consignee'] = empty($_REQUEST['consignee']) ? '' : trim($_REQUEST['consignee']);

        $filter['sort_by'] = empty($_REQUEST['sort_by']) ? 'update_time' : trim($_REQUEST['sort_by']);
        $filter['sort_order'] = empty($_REQUEST['sort_order']) ? 'DESC' : trim($_REQUEST['sort_order']);

        $where = 'WHERE 1 ';
        if ($filter['order_sn'])
        {
            $where .= " AND order_sn LIKE '%" . mysql_like_quote($filter['order_sn']) . "%'";
        }
        if ($filter['consignee'])
        {
            $where .= " AND consignee LIKE '%" . mysql_like_quote($filter['consignee']) . "%'";
        }
        if ($filter['delivery_sn'])
        {
            $where .= " AND delivery_sn LIKE '%" . mysql_like_quote($filter['delivery_sn']) . "%'";
        }

        /* 获取管理员信息 */
        $admin_info = admin_info();

        /* 如果管理员属于某个办事处，只列出这个办事处管辖的发货单 */
        if ($admin_info['agency_id'] > 0)
        {
            $where .= " AND agency_id = '" . $admin_info['agency_id'] . "' ";
        }

        /* 如果管理员属于某个供货商，只列出这个供货商的发货单 */
        if ($admin_info['suppliers_id'] > 0)
        {
            $where .= " AND suppliers_id = '" . $admin_info['suppliers_id'] . "' ";
        }

        /* 分页大小 */
        $filter['page'] = empty($_REQUEST['page']) || (intval($_REQUEST['page']) <= 0) ? 1 : intval($_REQUEST['page']);

        if (isset($_REQUEST['page_size']) && intval($_REQUEST['page_size']) > 0)
        {
            $filter['page_size'] = intval($_REQUEST['page_size']);
        }
        elseif (isset($_COOKIE['ECSCP']['page_size']) && intval($_COOKIE['ECSCP']['page_size']) > 0)
        {
            $filter['page_size'] = intval($_COOKIE['ECSCP']['page_size']);
        }
        else
        {
            $filter['page_size'] = 15;
        }

        /* 记录总数 */
        $sql = "SELECT COUNT(*) FROM " . $GLOBALS['ecs']->table('back_order') . $where;
        $filter['record_count']   = $GLOBALS['db']->getOne($sql);
        $filter['page_count']     = $filter['record_count'] > 0 ? ceil($filter['record_count'] / $filter['page_size']) : 1;

        /* 查询 */
        $sql = "SELECT back_id, delivery_sn, order_sn, order_id, add_time, action_user, consignee, country,
                       province, city, district, tel, status, update_time, email, return_time
                FROM " . $GLOBALS['ecs']->table("back_order") . "
                $where
                ORDER BY " . $filter['sort_by'] . " " . $filter['sort_order']. "
                LIMIT " . ($filter['page'] - 1) * $filter['page_size'] . ", " . $filter['page_size'] . " ";

        set_filter($filter, $sql);
    }
    else
    {
        $sql    = $result['sql'];
        $filter = $result['filter'];
    }

    $row = $GLOBALS['db']->getAll($sql);

    /* 格式化数据 */
    foreach ($row AS $key => $value)
    {
        $row[$key]['return_time'] = local_date($GLOBALS['_CFG']['time_format'], $value['return_time']);
        $row[$key]['add_time'] = local_date($GLOBALS['_CFG']['time_format'], $value['add_time']);
        $row[$key]['update_time'] = local_date($GLOBALS['_CFG']['time_format'], $value['update_time']);
        if ($value['status'] == 1)
        {
            $row[$key]['status_name'] = $GLOBALS['_LANG']['delivery_status'][1];
        }
        else
        {
        $row[$key]['status_name'] = $GLOBALS['_LANG']['delivery_status'][0];
        }
    }
    $arr = array('back' => $row, 'filter' => $filter, 'page_count' => $filter['page_count'], 'record_count' => $filter['record_count']);

    return $arr;
}

/**
 * 取得发货单信息
 * @param   int     $delivery_order   发货单id（如果delivery_order > 0 就按id查，否则按sn查）
 * @param   string  $delivery_sn      发货单号
 * @return  array   发货单信息（金额都有相应格式化的字段，前缀是formated_）
 */
function delivery_order_info($delivery_id, $delivery_sn = '')
{
    $return_order = array();
    if (empty($delivery_id) || !is_numeric($delivery_id))
    {
        return $return_order;
    }

    $where = '';
    /* 获取管理员信息 */
    $admin_info = admin_info();

    /* 如果管理员属于某个办事处，只列出这个办事处管辖的发货单 */
    if ($admin_info['agency_id'] > 0)
    {
        $where .= " AND agency_id = '" . $admin_info['agency_id'] . "' ";
    }

    /* 如果管理员属于某个供货商，只列出这个供货商的发货单 */
    if ($admin_info['suppliers_id'] > 0)
    {
        $where .= " AND suppliers_id = '" . $admin_info['suppliers_id'] . "' ";
    }

    $sql = "SELECT * FROM " . $GLOBALS['ecs']->table('delivery_order');
    if ($delivery_id > 0)
    {
        $sql .= " WHERE delivery_id = '$delivery_id'";
    }
    else
    {
        $sql .= " WHERE delivery_sn = '$delivery_sn'";
    }

    $sql .= $where;
    $sql .= " LIMIT 0, 1";
    $delivery = $GLOBALS['db']->getRow($sql);
    if ($delivery)
    {
        /* 格式化金额字段 */
        $delivery['formated_insure_fee']     = price_format($delivery['insure_fee'], false);
        $delivery['formated_shipping_fee']   = price_format($delivery['shipping_fee'], false);

        /* 格式化时间字段 */
        $delivery['formated_add_time']       = local_date($GLOBALS['_CFG']['time_format'], $delivery['add_time']);
        $delivery['formated_update_time']    = local_date($GLOBALS['_CFG']['time_format'], $delivery['update_time']);

        $return_order = $delivery;
    }

    return $return_order;
}

/**
 * 取得退货单信息
 * @param   int     $back_id   退货单 id（如果 back_id > 0 就按 id 查，否则按 sn 查）
 * @return  array   退货单信息（金额都有相应格式化的字段，前缀是 formated_ ）
 */
function back_order_info($back_id)
{
    $return_order = array();
    if (empty($back_id) || !is_numeric($back_id))
    {
        return $return_order;
    }

    $where = '';
    /* 获取管理员信息 */
    $admin_info = admin_info();

    /* 如果管理员属于某个办事处，只列出这个办事处管辖的发货单 */
    if ($admin_info['agency_id'] > 0)
    {
        $where .= " AND agency_id = '" . $admin_info['agency_id'] . "' ";
    }

    /* 如果管理员属于某个供货商，只列出这个供货商的发货单 */
    if ($admin_info['suppliers_id'] > 0)
    {
        $where .= " AND suppliers_id = '" . $admin_info['suppliers_id'] . "' ";
    }

    $sql = "SELECT * FROM " . $GLOBALS['ecs']->table('back_order') . "
            WHERE back_id = '$back_id'
            $where
            LIMIT 0, 1";
    $back = $GLOBALS['db']->getRow($sql);
    if ($back)
    {
        /* 格式化金额字段 */
        $back['formated_insure_fee']     = price_format($back['insure_fee'], false);
        $back['formated_shipping_fee']   = price_format($back['shipping_fee'], false);

        /* 格式化时间字段 */
        $back['formated_add_time']       = local_date($GLOBALS['_CFG']['time_format'], $back['add_time']);
        $back['formated_update_time']    = local_date($GLOBALS['_CFG']['time_format'], $back['update_time']);
        $back['formated_return_time']    = local_date($GLOBALS['_CFG']['time_format'], $back['return_time']);

        $return_order = $back;
    }

    return $return_order;
}

/**
 * 超级礼包发货数处理
 * @param   array   超级礼包商品列表
 * @param   int     发货数量
 * @param   int     订单ID
 * @param   varchar 虚拟代码
 * @param   int     礼包ID
 * @return  array   格式化结果
 */
function package_goods(&$package_goods, $goods_number, $order_id, $extension_code, $package_id)
{
    $return_array = array();

    if (count($package_goods) == 0 || !is_numeric($goods_number))
    {
        return $return_array;
    }

    foreach ($package_goods as $key=>$value)
    {
        $return_array[$key] = $value;
        $return_array[$key]['order_send_number'] = $value['order_goods_number'] * $goods_number;
        $return_array[$key]['sended'] = package_sended($package_id, $value['goods_id'], $order_id, $extension_code, $value['product_id']);
        $return_array[$key]['send'] = ($value['order_goods_number'] * $goods_number) - $return_array[$key]['sended'];
        $return_array[$key]['storage'] = $value['goods_number'];


        if ($return_array[$key]['send'] <= 0)
        {
            $return_array[$key]['send'] = $GLOBALS['_LANG']['act_good_delivery'];
            $return_array[$key]['readonly'] = 'readonly="readonly"';
        }

        /* 是否缺货 */
        if ($return_array[$key]['storage'] <= 0 && $GLOBALS['_CFG']['use_storage'] == '1')
        {
            $return_array[$key]['send'] = $GLOBALS['_LANG']['act_good_vacancy'];
            $return_array[$key]['readonly'] = 'readonly="readonly"';
        }
    }

    return $return_array;
}

/**
 * 获取超级礼包商品已发货数
 *
 * @param       int         $package_id         礼包ID
 * @param       int         $goods_id           礼包的产品ID
 * @param       int         $order_id           订单ID
 * @param       varchar     $extension_code     虚拟代码
 * @param       int         $product_id         货品id
 *
 * @return  int     数值
 */
function package_sended($package_id, $goods_id, $order_id, $extension_code, $product_id = 0)
{
    if (empty($package_id) || empty($goods_id) || empty($order_id) || empty($extension_code))
    {
        return false;
    }

    $sql = "SELECT SUM(DG.send_number)
            FROM " . $GLOBALS['ecs']->table('delivery_goods') . " AS DG, " . $GLOBALS['ecs']->table('delivery_order') . " AS o
            WHERE o.delivery_id = DG.delivery_id
            AND o.status IN (0, 2)
            AND o.order_id = '$order_id'
            AND DG.parent_id = '$package_id'
            AND DG.goods_id = '$goods_id'
            AND DG.extension_code = '$extension_code'";
    $sql .= ($product_id > 0) ? " AND DG.product_id = '$product_id'" : '';

    $send = $GLOBALS['db']->getOne($sql);

    return empty($send) ? 0 : $send;
}

/**
 * 改变订单中商品库存
 * @param   int     $order_id  订单 id
 * @param   array   $_sended   Array(‘商品id’ => ‘此单发货数量’)
 * @param   array   $goods_list
 * @return  Bool
 */
function change_order_goods_storage_split($order_id, $_sended, $goods_list = array())
{
    /* 参数检查 */
    if (!is_array($_sended) || empty($order_id))
    {
        return false;
    }

    foreach ($_sended as $key => $value)
    {
        // 商品（超值礼包）
        if (is_array($value))
        {
            if (!is_array($goods_list))
            {
                $goods_list = array();
            }
            foreach ($goods_list as $goods)
            {
                if (($key != $goods['rec_id']) || (!isset($goods['package_goods_list']) || !is_array($goods['package_goods_list'])))
                {
                    continue;
                }

                // 超值礼包无库存，只减超值礼包商品库存
                foreach ($goods['package_goods_list'] as $package_goods)
                {
                    if (!isset($value[$package_goods['goods_id']]))
                    {
                        continue;
                    }

                    // 减库存：商品（超值礼包）（实货）、商品（超值礼包）（虚货）
                    $sql = "UPDATE " . $GLOBALS['ecs']->table('goods') ."
                            SET goods_number = goods_number - '" . $value[$package_goods['goods_id']] . "'
                            WHERE goods_id = '" . $package_goods['goods_id'] . "' ";
                    $GLOBALS['db']->query($sql);
                }
            }
        }
        // 商品（实货）
        elseif (!is_array($value))
        {
            /* 检查是否为商品（实货） */
            foreach ($goods_list as $goods)
            {
                if ($goods['rec_id'] == $key && $goods['is_real'] == 1)
                {
                    $sql = "UPDATE " . $GLOBALS['ecs']->table('goods') . "
                            SET goods_number = goods_number - '" . $value . "'
                            WHERE goods_id = '" . $goods['goods_id'] . "' ";
                    $GLOBALS['db']->query($sql, 'SILENT');
                    break;
                }
            }
        }
    }

    return true;
}

/**
 *  超值礼包虚拟卡发货、跳过修改订单商品发货数的虚拟卡发货
 *
 * @access  public
 * @param   array      $goods      超值礼包虚拟商品列表数组
 * @param   string      $order_sn   本次操作的订单
 *
 * @return  boolen
 */
function package_virtual_card_shipping($goods, $order_sn)
{
    if (!is_array($goods))
    {
        return false;
    }

    /* 包含加密解密函数所在文件 */
    include_once(ROOT_PATH . 'includes/lib_code.php');

    // 取出超值礼包中的虚拟商品信息
    foreach ($goods as $virtual_goods_key => $virtual_goods_value)
    {
        /* 取出卡片信息 */
        $sql = "SELECT card_id, card_sn, card_password, end_date, crc32
                FROM ".$GLOBALS['ecs']->table('virtual_card')."
                WHERE goods_id = '" . $virtual_goods_value['goods_id'] . "'
                AND is_saled = 0
                LIMIT " . $virtual_goods_value['num'];
        $arr = $GLOBALS['db']->getAll($sql);
        /* 判断是否有库存 没有则推出循环 */
        if (count($arr) == 0)
        {
            continue;
        }

        $card_ids = array();
        $cards = array();

        foreach ($arr as $virtual_card)
        {
            $card_info = array();

            /* 卡号和密码解密 */
            if ($virtual_card['crc32'] == 0 || $virtual_card['crc32'] == crc32(AUTH_KEY))
            {
                $card_info['card_sn'] = decrypt($virtual_card['card_sn']);
                $card_info['card_password'] = decrypt($virtual_card['card_password']);
            }
            elseif ($virtual_card['crc32'] == crc32(OLD_AUTH_KEY))
            {
                $card_info['card_sn'] = decrypt($virtual_card['card_sn'], OLD_AUTH_KEY);
                $card_info['card_password'] = decrypt($virtual_card['card_password'], OLD_AUTH_KEY);
            }
            else
            {
                return false;
            }
            $card_info['end_date'] = date($GLOBALS['_CFG']['date_format'], $virtual_card['end_date']);
            $card_ids[] = $virtual_card['card_id'];
            $cards[] = $card_info;
        }

        /* 标记已经取出的卡片 */
        $sql = "UPDATE ".$GLOBALS['ecs']->table('virtual_card')." SET ".
           "is_saled = 1 ,".
           "order_sn = '$order_sn' ".
           "WHERE " . db_create_in($card_ids, 'card_id');
        if (!$GLOBALS['db']->query($sql))
        {
            return false;
        }

        /* 获取订单信息 */
        $sql = "SELECT order_id, order_sn, consignee, email FROM ".$GLOBALS['ecs']->table('order_info'). " WHERE order_sn = '$order_sn'";
        $order = $GLOBALS['db']->GetRow($sql);

        $cfg = $GLOBALS['_CFG']['send_ship_email'];
        if ($cfg == '1')
        {
            /* 发送邮件 */
            $GLOBALS['smarty']->assign('virtual_card',                   $cards);
            $GLOBALS['smarty']->assign('order',                          $order);
            $GLOBALS['smarty']->assign('goods',                          $virtual_goods_value);

            $GLOBALS['smarty']->assign('send_time', date('Y-m-d H:i:s'));
            $GLOBALS['smarty']->assign('shop_name', $GLOBALS['_CFG']['shop_name']);
            $GLOBALS['smarty']->assign('send_date', date('Y-m-d'));
            $GLOBALS['smarty']->assign('sent_date', date('Y-m-d'));

            $tpl = get_mail_template('virtual_card');
            $content = $GLOBALS['smarty']->fetch('str:' . $tpl['template_content']);
            send_mail($order['consignee'], $order['email'], $tpl['template_subject'], $content, $tpl['is_html'],false,$order['cart_rate']);
        }
    }

    return true;
}

/**
 * 删除发货单时进行退货
 *
 * @access   public
 * @param    int     $delivery_id      发货单id
 * @param    array   $delivery_order   发货单信息数组
 *
 * @return  void
 */
function delivery_return_goods($delivery_id, $delivery_order)
{
    /* 查询：取得发货单商品 */
    $goods_sql = "SELECT *
                 FROM " . $GLOBALS['ecs']->table('delivery_goods') . "
                 WHERE delivery_id = " . $delivery_order['delivery_id'];
    $goods_list = $GLOBALS['db']->getAll($goods_sql);
    /* 更新： */
    foreach ($goods_list as $key=>$val)
    {
        $sql = "UPDATE " . $GLOBALS['ecs']->table('order_goods') .
               " SET send_number = send_number-'".$goods_list[$key]['send_number']. "'".
               " WHERE order_id = '".$delivery_order['order_id']."' AND goods_id = '".$goods_list[$key]['goods_id']."' LIMIT 1";
        $GLOBALS['db']->query($sql);
    }
    $sql = "UPDATE " . $GLOBALS['ecs']->table('order_info') .
           " SET shipping_status = '0' , order_status = 1".
           " WHERE order_id = '".$delivery_order['order_id']."' LIMIT 1";
    $GLOBALS['db']->query($sql);
}

/**
 * 删除发货单时删除其在订单中的发货单号
 *
 * @access   public
 * @param    int      $order_id              定单id
 * @param    string   $delivery_invoice_no   发货单号
 *
 * @return  void
 */
function del_order_invoice_no($order_id, $delivery_invoice_no)
{
    /* 查询：取得订单中的发货单号 */
    $sql = "SELECT invoice_no
            FROM " . $GLOBALS['ecs']->table('order_info') . "
            WHERE order_id = '$order_id'";
    $order_invoice_no = $GLOBALS['db']->getOne($sql);

    /* 如果为空就结束处理 */
    if (empty($order_invoice_no))
    {
        return;
    }

    /* 去除当前发货单号 */
    $order_array = explode('<br>', $order_invoice_no);
    $delivery_array = explode('<br>', $delivery_invoice_no);

    foreach ($order_array as $key => $invoice_no)
    {
        if ($ii = array_search($invoice_no, $delivery_array))
        {
            unset($order_array[$key], $delivery_array[$ii]);
        }
    }

    $arr['invoice_no'] = implode('<br>', $order_array);
    update_order($order_id, $arr);
}

/**
 * 获取站点根目录网址
 *
 * @access  private
 * @return  Bool
 */
function get_site_root_url()
{
    return 'http://' . $_SERVER['HTTP_HOST'] . str_replace('/' . ADMIN_PATH . '/order.php', '', PHP_SELF);

}

/*
 * 代理分成計算
 *
 *
 *
 * */
function dlfc($user_id,$order_id){
    /* 查询订单信息 */
    $order = order_info($order_id);

    $user = user_info($user_id);


    if(!empty($user['parent_id'])){

        $sql = "select r.*,u.user_id,u.user_name,u.areaid from ".$GLOBALS['ecs']->table('users')." as u, ".$GLOBALS['ecs']->table('user_rank')." as r where u.user_rank=r.rank_id and u.user_id = ".$user['parent_id'];
        $dl_user = $GLOBALS['db']->getRow($sql);

        $sql = "select AreaExchangeRateId from ".$GLOBALS['ecs']->table('area')." where areaid = ".$dl_user['areaid'];
        $dl_user['rate_id'] = $GLOBALS['db']->getOne($sql);

    }
}
?>