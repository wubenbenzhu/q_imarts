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


if ($_REQUEST['act'] == 'list')
{
	
	$nav1 = $db->GetOne ( 'SELECT areaid FROM ' . $ecs->table ( 'admin_user' ) . " WHERE user_id = '" . $_SESSION ['admin_newid'] . "'" );
	if ($nav1>0) {
	
	}else 
	{
    /* 检查权限 */
    //admin_priv('order_view');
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
   
    foreach ($order_list['orders'] as $k => $v) {
        
        $goods_list = get_goods_infosss($v['order_id']);   
        
        $order_list['orders'][$k]['joint_goods_name_brand'] = $goods_list['joint_goods_name_brand'] ;
        $order_list['orders'][$k]['joint_goods_sn'] = $goods_list['joint_goods_sn'] ;
        $order_list['orders'][$k]['joint_formated_goods_price'] = $goods_list['joint_formated_goods_price'] ;
        $order_list['orders'][$k]['joint_goods_number'] = $goods_list['joint_goods_number'] ;
        $order_list['orders'][$k]['joint_goods_attr'] = $goods_list['joint_goods_attr'] ;
        $order_list['orders'][$k]['joint_storage'] = $goods_list['joint_storage'] ;
        $order_list['orders'][$k]['joint_formated_subtotal'] = $goods_list['joint_formated_subtotal'] ;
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
    
    foreach ($order_list['orders'] as $k => $v) {
        
        $goods_list = get_goods_infosss($v['order_id']);   
        $order_list['orders'][$k]['joint_goods_name_brand'] = $goods_list['joint_goods_name_brand'] ;
        $order_list['orders'][$k]['joint_goods_sn'] = $goods_list['joint_goods_sn'] ;
        $order_list['orders'][$k]['joint_formated_goods_price'] = $goods_list['joint_formated_goods_price'] ;
        $order_list['orders'][$k]['joint_goods_number'] = $goods_list['joint_goods_number'] ;
        $order_list['orders'][$k]['joint_goods_attr'] = $goods_list['joint_goods_attr'] ;
        $order_list['orders'][$k]['joint_storage'] = $goods_list['joint_storage'] ;
        $order_list['orders'][$k]['joint_formated_subtotal'] = $goods_list['joint_formated_subtotal'] ;
    }
    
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


//-- 获取订单商品信息
/*------------------------------------------------------ */
function get_goods_infosss($order_id)
{
    $goods_list = array();
    $goods_attr = array();
    $sql = "SELECT o.*, g.goods_thumb, g.goods_number AS storage, o.goods_attr, IFNULL(b.brand_name, '') AS brand_name " .
            "FROM " . $GLOBALS['ecs']->table('order_goods') . " AS o ".
            "LEFT JOIN " . $GLOBALS['ecs']->table('goods') . " AS g ON o.goods_id = g.goods_id " .
            "LEFT JOIN " . $GLOBALS['ecs']->table('brand') . " AS b ON g.brand_id = b.brand_id " .
            "WHERE o.order_id = '{$order_id}' and o.suppliers_id=".$_SESSION['suppliers_id'];
    $res = $GLOBALS['db']->query($sql);

    $goods_list = array();
    $goods_list['joint_goods_name_brand'] = '';
    $goods_list['joint_goods_sn'] = '';
    $goods_list['joint_formated_goods_price'] = '';
    $goods_list['joint_goods_number'] = '';
    $goods_list['joint_goods_attr'] = '';
    $goods_list['joint_storage'] = '';
    $goods_list['joint_formated_subtotal'] = '';

    while ($row = $GLOBALS['db']->fetchRow($res))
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
       // $_goods_thumb = (strpos($_goods_thumb, 'http://') === 0) ? $_goods_thumb : $GLOBALS['ecs']->url() . $_goods_thumb;
        $row['goods_thumb'] = $_goods_thumb;
        
        if($row['goods_id'] > 0 && $row['extension_code'] !== 'package_buy'){
            $goods_list['joint_goods_name_brand'] .= '<img src="'.$row['goods_thumb'].'" style="width:150px; height:15opx;" /><br /><a href="../goods.php?id='.$row['goods_id'].'" target="_blank">'.$row['goods_name'];
            
            if($row['brand_name']){
               $goods_list['joint_goods_name_brand'] .= $row['brand_name'];
            }

            if($row['zengsong'] == 3){
                $goods_list['joint_goods_name_brand'] .= '[買几折扣商品]';
            }
            elseif($row['zengsong'] == 1 || $row['zengsong'] == 2){
                $goods_list['joint_goods_name_brand'] .= '[贈送商品]';
            }

            if($row['is_gift']){
                if($row['goods_price'] > 0){
                    $goods_list['joint_goods_name_brand'] .= '（特惠品）';
                }
                else{
                    $goods_list['joint_goods_name_brand'] .= '（贈品）';
                }
            }

            if($row['parent_id'] > 0){
                $goods_list['joint_goods_name_brand'] .= '（配件）';
            }
        }
        else{
            $goods_list['joint_goods_name_brand'] .= $row['goods_name']. '（禮包）';

            if($row['zengsong'] == 3){
                $goods_list['joint_goods_name_brand'] .= '[買几折扣商品]';
            }
            elseif($row['zengsong'] == 1 || $row['zengsong'] == 2){
                $goods_list['joint_goods_name_brand'] .= '[贈送商品]';
            }
        }
        $goods_list['joint_goods_name_brand'] .='<br/>';
        $goods_list['joint_goods_sn'] .= $row['goods_sn'].'<br/>';
        $goods_list['joint_formated_goods_price'] .= $row['formated_goods_price'].'<br/>';
        $goods_list['joint_goods_number'] .= $row['goods_number'].'<br/>';
        $goods_list['joint_goods_attr'] .= $row['goods_attr'].'<br/>';
        $goods_list['joint_storage'] .= $row['storage'].'<br/>';
        $goods_list['joint_formated_subtotal'] .= $row['formated_subtotal'].'<br/>';
    }

    return $goods_list;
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
        $filter['referer'] = isset($_REQUEST['referer']) ? $_REQUEST['referer'] : '本站';//增加來源搜索
       
        $filter['sort_by'] = empty($_REQUEST['sort_by']) ? 'add_time' : trim($_REQUEST['sort_by']);
        $filter['sort_order'] = empty($_REQUEST['sort_order']) ? 'DESC' : trim($_REQUEST['sort_order']);

        $filter['start_time'] = empty($_REQUEST['start_time']) ? '' : (strpos($_REQUEST['start_time'], '-') > 0 ?  local_strtotime($_REQUEST['start_time']) : $_REQUEST['start_time']);
        $filter['end_time'] = empty($_REQUEST['end_time']) ? '' : (strpos($_REQUEST['end_time'], '-') > 0 ?  local_strtotime($_REQUEST['end_time']) : $_REQUEST['end_time']);

        $sql = "select order_id from ".$GLOBALS['ecs']->table('order_goods')." where suppliers_id=".$_SESSION['suppliers_id']." group by order_id";
        $ol = $GLOBALS['db']->getAll($sql);
        $o_l = array();
        foreach($ol as $vo){
            $o_l[]=$vo['order_id'];
        }
        $ot = implode(",",$o_l);
        $where = 'WHERE 1 and o.order_id in ('.$ot.') ';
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
       if($filter['referer']!=-1)
        {
            $where .=" AND o.referer ='".$filter['referer']."' ";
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
        $sql = "SELECT agency_id FROM " . $GLOBALS['ecs']->table('admin_user') . " WHERE user_id = '$_SESSION[admin_newid]'";
        $agency_id = $GLOBALS['db']->getOne($sql);
        if ($agency_id > 0)
        {
            //$where .= " AND o.agency_id = '$agency_id' ";
        }

        $nav1 = $GLOBALS['db']->GetOne ( 'SELECT areaid FROM ' . $GLOBALS['ecs']->table ( 'admin_user' ) . " WHERE user_id = '" . $_SESSION ['admin_newid'] . "'" );
        if($nav1 >0)
        {
            //$where .=" AND o.areaid=".$nav1;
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

        $filter['record_count']   = $GLOBALS['db']->getOne($sql);
        $filter['page_count']     = $filter['record_count'] > 0 ? ceil($filter['record_count'] / $filter['page_size']) : 1;

        /* 查询 */
        $sql = "SELECT o.order_id,o.areaid, o.order_sn, o.add_time,o.pay_time, o.order_status,o.cart_rate, o.shipping_status, o.shipping_id, o.order_amount, o.money_paid, o.referer, " .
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
    
    $row = $GLOBALS['db']->getAll($sql);

    /* 格式话数据 */
    foreach ($row AS $key => $value)
    {
        $dl_pd = 0;
        if($value['total_dl']>0)
        {
            $dl_pd = 1;
        }
        $row[$key]['dl_pd'] = $dl_pd;
        $row[$key]['total_dl'] = 'HKD $'.$value['total_dl'];
        $row[$key]['dl_surplus_no'] = 'HKD $'.$value['dl_surplus_no'];
        $row[$key]['total_fdl'] = price_format_app($value['total_fdl'], $value['cart_rate']);
        $row[$key]['fdl_surplus_no'] = price_format_app($value['fdl_surplus_no'], $value['cart_rate']);
        
        $row[$key]['formated_order_amount'] = price_format_app($value['order_amount'], $value['cart_rate']);
        $row[$key]['formated_money_paid'] = price_format_app($value['money_paid'], $value['cart_rate']);
        $row[$key]['formated_total_fee'] = price_format_app($value['total_fee'], $value['cart_rate']);
        $row[$key]['short_order_time'] = local_date('m-d H:i', $value['add_time']);
        $row[$key]['short_pay_time'] = local_date('m-d H:i', $value['pay_time']);
        //mod by coolvee.com 酷唯软件出品
        $res = get_order_goods_list($value['order_id'], " and refund_status>0");
        $row[$key]['refund_goods_list'] = $res;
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
    }
    $arr = array('orders' => $row, 'filter' => $filter, 'page_count' => $filter['page_count'], 'record_count' => $filter['record_count']);

    return $arr;
}




?>