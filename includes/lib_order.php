<?php

/**
 * ECSHOP 购物流程函数库
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: liubo $
 * $Id: lib_order.php 17217 2011-01-19 06:29:08Z liubo $
 */

if (!defined('IN_ECS'))
{
    die('Hacking attempt');
}

/**
 * 处理序列化的支付、配送的配置参数
 * 返回一个以name为索引的数组
 *
 * @access  public
 * @param   string       $cfg
 * @return  void
 */
function unserialize_config($cfg)
{
    if (is_string($cfg) && ($arr = unserialize($cfg)) !== false)
    {
        $config = array();

        foreach ($arr AS $key => $val)
        {
            $config[$val['name']] = $val['value'];
        }

        return $config;
    }
    else
    {
        return false;
    }
}
/**
 * 取得已安装的配送方式
 * @return  array   已安装的配送方式
 */
function shipping_list()
{
    $sql = 'SELECT shipping_id, shipping_name ' .
            'FROM ' . $GLOBALS['ecs']->table('shipping') .
            ' WHERE enabled = 1';

    return $GLOBALS['db']->getAll($sql);
}

/**
 * 取得配送方式信息
 * @param   int     $shipping_id    配送方式id
 * @return  array   配送方式信息
 */
function shipping_info($shipping_id,$lang_s = 'zh-tw')
{
    $sql = 'SELECT * FROM ' . $GLOBALS['ecs']->table('shipping') .
            " WHERE shipping_id = '$shipping_id' " .
            'AND enabled = 1';
$shipping = $GLOBALS['db']->getRow($sql);
	if($lang_s != 'zh-tw'&&isset($shipping['shipping_name_en']))
	{
		$shipping['shipping_name'] = $shipping['shipping_name_en'];
	}		
    return $shipping;
}
function shipping_info1($shipping_id)
{
	$sql = 'SELECT * FROM ' . $GLOBALS['ecs']->table('shipping') .
	" WHERE shipping_id = '$shipping_id' " 
	;

	return $GLOBALS['db']->getRow($sql);
}
/**
 * 取得可用的配送方式列表
 * @param   array   $region_id_list     收货人地区id数组（包括国家、省、市、区）
 * @param   areaid  店铺快递   wuxurong
 * @return  array   配送方式数组
 */
function available_shipping_list($region_id_list,$areaid=0,$lang_s = 'zh-tw')
{
	
    $sql = 'SELECT a.shipping_desc_area as shipping_desc,s.shipping_desc_en,s.shipping_id, s.shipping_code, s.shipping_name,s.shipping_name_en, ' .
                's.insure, s.support_cod, a.configure ' .
            'FROM ' . $GLOBALS['ecs']->table('shipping') . ' AS s, ' .
                $GLOBALS['ecs']->table('shipping_area') . ' AS a, ' .
                $GLOBALS['ecs']->table('area_region') . ' AS r ' .
            'WHERE r.region_id ' . db_create_in($region_id_list) ." AND a.areaid=".$areaid.
            ' AND r.shipping_area_id = a.shipping_area_id AND a.shipping_id = s.shipping_id AND s.enabled = 1  group by s.shipping_id  ORDER BY s.shipping_order';
   $list = $GLOBALS['db']->getAll($sql);
   
   foreach($list as $k=>$v)
   {
	   if(isset($v['shipping_desc_en'])&&$lang_s != 'zh-tw')
	   {
		   $list[$k]['shipping_desc'] = $v['shipping_desc_en'];
	   }
	   if(isset($v['shipping_name_en'])&&$lang_s != 'zh-tw')
	   {
		   $list[$k]['shipping_name'] = $v['shipping_name_en'];
	   }
   }
    return $list;
}
/**
 * 取得可用的配送方式列表   wuxurong  增加收银员配送
 * @param   array   $region_id_list     收货人地区id数组（包括国家、省、市、区）
 * @return  array   配送方式数组
 */
function available_shipping_list1($region_id_list)
{
	$sql = 'SELECT s.shipping_id, s.shipping_code, s.shipping_name, ' .
			's.shipping_desc, s.insure, s.support_cod, a.configure ' .
			'FROM ' . $GLOBALS['ecs']->table('shipping') . ' AS s, ' .
			$GLOBALS['ecs']->table('shipping_area') . ' AS a, ' .
			$GLOBALS['ecs']->table('area_region') . ' AS r ' .
			'WHERE r.shipping_area_id = a.shipping_area_id AND a.shipping_id = s.shipping_id and s.shipping_name='."'店裡出售'".'  ORDER BY s.shipping_order';

	return $GLOBALS['db']->getAll($sql);
}
/**
 * 取得某配送方式对应于某收货地址的区域信息
 * @param   int     $shipping_id        配送方式id
 * @param   array   $region_id_list     收货人地区id数组
 * @return  array   配送区域信息（config 对应着反序列化的 configure）
 */
function shipping_area_info($shipping_id, $region_id_list,$areaid=0)
{	
	if(!empty($_SESSION['area_rate_id']))
	{
		$areaid = $_SESSION['area_rate_id'];
	
	}
	
    $sql = 'SELECT s.shipping_code, s.shipping_name, ' .
                's.shipping_desc, s.insure, s.support_cod, a.configure ' .
            'FROM ' . $GLOBALS['ecs']->table('shipping') . ' AS s, ' .
                $GLOBALS['ecs']->table('shipping_area') . ' AS a, ' .
                $GLOBALS['ecs']->table('area_region') . ' AS r ' .
            "WHERE s.shipping_id = '$shipping_id' " .
            'AND r.region_id ' . db_create_in($region_id_list) ." AND areaid=".$areaid.
            ' AND r.shipping_area_id = a.shipping_area_id AND a.shipping_id = s.shipping_id AND s.enabled = 1';
    $row = $GLOBALS['db']->getRow($sql);

    if (!empty($row))
    {
        $shipping_config = unserialize_config($row['configure']);
        if (isset($shipping_config['pay_fee']))
        {
            if (strpos($shipping_config['pay_fee'], '%') !== false)
            {
                $row['pay_fee'] = floatval($shipping_config['pay_fee']) . '%';
            }
            else
            {
                 $row['pay_fee'] = floatval($shipping_config['pay_fee']);
            }
        }
        else
        {
            $row['pay_fee'] = 0.00;
        }
    }

    return $row;
}
/**
 * 取得某配送方式对应于某收货地址的区域信息
 * @param   int     $shipping_id        配送方式id
 * @param   array   $region_id_list     收货人地区id数组
 * @return  array   配送区域信息（config 对应着反序列化的 configure）
 */
function shipping_area_info1($shipping_id, $region_id_list)
{
	$sql = 'SELECT s.shipping_code, s.shipping_name, ' .
			's.shipping_desc, s.insure, s.support_cod, a.configure ' .
			'FROM ' . $GLOBALS['ecs']->table('shipping') . ' AS s, ' .
			$GLOBALS['ecs']->table('shipping_area') . ' AS a, ' .
			$GLOBALS['ecs']->table('area_region') . ' AS r ' .
			"WHERE s.shipping_id = '$shipping_id' " .
			'AND r.region_id ' . db_create_in($region_id_list) .
			' AND r.shipping_area_id = a.shipping_area_id AND a.shipping_id = s.shipping_id ';
	$row = $GLOBALS['db']->getRow($sql);

	if (!empty($row))
	{
		$shipping_config = unserialize_config($row['configure']);
		if (isset($shipping_config['pay_fee']))
		{
			if (strpos($shipping_config['pay_fee'], '%') !== false)
			{
				$row['pay_fee'] = floatval($shipping_config['pay_fee']) . '%';
			}
			else
			{
				$row['pay_fee'] = floatval($shipping_config['pay_fee']);
			}
		}
		else
		{
			$row['pay_fee'] = 0.00;
		}
	}

	return $row;
}
/**
 * 计算运费
 * @param   string  $shipping_code      配送方式代码
 * @param   mix     $shipping_config    配送方式配置信息
 * @param   float   $goods_weight       商品重量
 * @param   float   $goods_amount       商品金额
 * @param   float   $goods_number       商品数量
 * @return  float   运费
 */
function shipping_fee($shipping_code, $shipping_config, $goods_weight, $goods_amount, $goods_number='')
{
    if (!is_array($shipping_config))
    {
        $shipping_config = unserialize($shipping_config);
    }

    $filename = ROOT_PATH . 'includes/modules/shipping/' . $shipping_code . '.php';
    if (file_exists($filename))
    {
        include_once($filename);

        $obj = new $shipping_code($shipping_config);

        return $obj->calculate($goods_weight, $goods_amount, $goods_number);
    }
    else
    {
        return 0;
    }
}

/**
 * 获取指定配送的保价费用
 *
 * @access  public
 * @param   string      $shipping_code  配送方式的code
 * @param   float       $goods_amount   保价金额
 * @param   mix         $insure         保价比例
 * @return  float
 */
function shipping_insure_fee($shipping_code, $goods_amount, $insure)
{
    if (strpos($insure, '%') === false)
    {
        /* 如果保价费用不是百分比则直接返回该数值 */
        return floatval($insure);
    }
    else
    {
        $path = ROOT_PATH . 'includes/modules/shipping/' . $shipping_code . '.php';

        if (file_exists($path))
        {
            include_once($path);

            $shipping = new $shipping_code;
            $insure   = floatval($insure) / 100;

            if (method_exists($shipping, 'calculate_insure'))
            {
                return $shipping->calculate_insure($goods_amount, $insure);
            }
            else
            {
                return ceil($goods_amount * $insure);
            }
        }
        else
        {
            return false;
        }
    }
}

/**
 * 取得已安装的支付方式列表
 * @return  array   已安装的配送方式列表
 */
function payment_list()
{
    $sql = 'SELECT pay_id, pay_name ' .
            'FROM ' . $GLOBALS['ecs']->table('payment') .
            ' WHERE enabled = 1';

    return $GLOBALS['db']->getAll($sql);
}

/**
 * 取得支付方式信息
 * @param   int     $pay_id     支付方式id
 * @return  array   支付方式信息
 */
function payment_info($pay_id,$rate_id=0,$lang_s = 'zh-tw')
{
    $sql = 'SELECT * FROM ' . $GLOBALS['ecs']->table('payment') .
            " WHERE pay_id = '$pay_id' AND enabled = 1";
    $pay = $GLOBALS['db']->getRow($sql);
	if($rate_id>0)
	{
		$pay['pay_desc'] = $GLOBALS['db']->getOne("SELECT pay_desc FROM ".$GLOBALS['ecs']->table('payment_desc')." WHERE pay_id=".$pay_id." AND area_rate=".$rate_id);
	}
	if($lang_s != 'zh-tw'&&isset($pay['pay_name_en']))
	{
		$pay['pay_name'] = $pay['pay_name_en'];
	}
	
	if($lang_s != 'zh-tw'&&isset($pay['pay_desc_en']))
	{
		$pay['pay_desc'] = $pay['pay_desc_en'];
	}
    return $pay;
}
/**
 * 取得支付方式信息
 * @param   int     $pay_id     支付方式id
 * @return  array   支付方式信息
 */
function payment_info1($pay_id)
{
	$sql = 'SELECT * FROM ' . $GLOBALS['ecs']->table('payment') .
	" WHERE pay_id = '$pay_id' ";

	return $GLOBALS['db']->getRow($sql);
}


/**
 * 获得订单需要支付的支付费用
 *
 * @access  public
 * @param   integer $payment_id
 * @param   float   $order_amount
 * @param   mix     $cod_fee
 * @return  float
 */
function pay_fee($payment_id, $order_amount, $cod_fee=null)
{
    $pay_fee = 0;
    $payment = payment_info($payment_id);
    $rate    = ($payment['is_cod'] && !is_null($cod_fee)) ? $cod_fee : $payment['pay_fee'];

    if (strpos($rate, '%') !== false)
    {
        /* 支付费用是一个比例 */
        $val     = floatval($rate) / 100;
        $pay_fee = $val > 0 ? $order_amount * $val /(1- $val) : 0;
    }
    else
    {
        $pay_fee = floatval($rate);
    }

    return ceil($pay_fee);
}

/**
 * 取得可用的支付方式列表
 * @param   bool    $support_cod        配送方式是否支持货到付款
 * @param   int     $cod_fee            货到付款手续费（当配送方式支持货到付款时才传此参数）
 * @param   int     $is_online          是否支持在线支付
 * @return  array   配送方式数组
 */
function available_payment_list($support_cod, $cod_fee = 0, $is_online = false,$lang_s = 'zh-tw')
{
    $sql = 'SELECT pay_id, pay_code, pay_name,pay_name_en, pay_fee, pay_desc,pay_desc_en, pay_config, is_cod' .
            ' FROM ' . $GLOBALS['ecs']->table('payment') .
            ' WHERE enabled = 1 ';
    /*if($_SESSION['area_rate_id'] == 4)
    {
    	$sql = 'SELECT pay_id, pay_code, pay_name, pay_fee, pay_desc, pay_config, is_cod' .
    			' FROM ' . $GLOBALS['ecs']->table('payment') .
    			' WHERE enabled = 1 and  pay_id<> 8 ';
    }*/
    if (!$support_cod)
    {
        $sql .= 'AND is_cod = 0 '; // 如果不支持货到付款
    }
    
        $sql .= "AND is_online = '1' ";
    
    
    $sql .= '  ORDER BY pay_order'; // 排序
    if(isset($_SESSION['area_rate_id'])&&$_SESSION['area_rate_id'] == 7)
    {
    	$sql = 'SELECT pay_id, pay_code, pay_name,pay_name_en, pay_fee, pay_desc,pay_desc_en, pay_config, is_cod' .
            ' FROM ' . $GLOBALS['ecs']->table('payment') .
            ' WHERE enabled = 1 and pay_id in (7,10,11)';
    }
   
    $res = $GLOBALS['db']->query($sql);

    $pay_list = array();
    while ($row = $GLOBALS['db']->fetchRow($res))
    {
        if ($row['is_cod'] == '1')
        {
            $row['pay_fee'] = $cod_fee;
        }
		if(isset($row['pay_name_en'])&&$lang_s != 'zh-tw')
		{
			$row['pay_name'] = $row['pay_name_en'];
		}
		if(isset($row['pay_desc_en'])&&$lang_s != 'zh-tw')
		{
			$row['pay_desc'] = $row['pay_desc_en'];
		}
        $row['format_pay_fee'] = strpos($row['pay_fee'], '%') !== false ? $row['pay_fee'] :
        price_format($row['pay_fee'], false);
        if (isset($_SESSION['area_rate_id']) && $_SESSION['area_rate_id'] > 0 && $row['pay_code'] == 'bank')
			{
				// 定义要查询的字段：根据语言判断是中文还是英文描述
				$desc_field = ($lang_s != 'zh-tw') ? 'pay_desc_en' : 'pay_desc';
				
				// 安全拼接SQL（避免SQL注入风险）
				$sql = "SELECT {$desc_field} 
						FROM " . $GLOBALS['ecs']->table('payment_desc') . " 
						WHERE area_rate = " . intval($_SESSION['area_rate_id']);
				
				// 获取对应语言的支付描述
				$row['pay_desc'] = $GLOBALS['db']->getOne($sql);
				
				// 兼容处理：如果英文描述为空，降级使用中文描述
				if (($lang_s != 'zh-tw') && empty($row['pay_desc'])) {
					$sql_fallback = "SELECT pay_desc 
									 FROM " . $GLOBALS['ecs']->table('payment_desc') . " 
									 WHERE area_rate = " . intval($_SESSION['area_rate_id']);
					$row['pay_desc'] = $GLOBALS['db']->getOne($sql_fallback);
				}
			}
        $modules[] = $row;
    }

    include_once(ROOT_PATH.'includes/lib_compositor.php');

    if(isset($modules))
    {
        return $modules;
    }
}
/**
 * 取得可用的支付方式列表
 * @param   bool    $support_cod        配送方式是否支持货到付款
 * @param   int     $cod_fee            货到付款手续费（当配送方式支持货到付款时才传此参数）
 * @param   int     $is_online          是否支持在线支付
 * @return  array   配送方式数组
 */
function available_payment_list1($support_cod, $cod_fee = 0, $is_online = false)
{
	$sql = 'SELECT pay_id, pay_code, pay_name, pay_fee, pay_desc, pay_config, is_cod' .
			' FROM ' . $GLOBALS['ecs']->table('payment') .
			' WHERE pay_id in(4,5,6,7) ';//wuxurong  收银员用户支付方式
	if (!$support_cod)
	{
		$sql .= 'AND is_cod = 0 '; // 如果不支持货到付款
	}
	if ($is_online)
	{
		$sql .= "AND is_online = '1' ";
	}
	$sql .= 'ORDER BY pay_order'; // 排序
	$res = $GLOBALS['db']->query($sql);

	$pay_list = array();
	while ($row = $GLOBALS['db']->fetchRow($res))
	{
		if ($row['is_cod'] == '1')
		{
			$row['pay_fee'] = $cod_fee;
		}

		$row['format_pay_fee'] = strpos($row['pay_fee'], '%') !== false ? $row['pay_fee'] :
		price_format($row['pay_fee'], false);
		$modules[] = $row;
	}

	include_once(ROOT_PATH.'includes/lib_compositor.php');

	if(isset($modules))
	{
		return $modules;
	}
}
/**
 * 取得包装列表
 * @return  array   包装列表
 */
function pack_list()
{
    $sql = 'SELECT * FROM ' . $GLOBALS['ecs']->table('pack');
    $res = $GLOBALS['db']->query($sql);

    $list = array();
    while ($row = $GLOBALS['db']->fetchRow($res))
    {
        $row['format_pack_fee'] = price_format($row['pack_fee'], false);
        $row['format_free_money'] = price_format($row['free_money'], false);
        $list[] = $row;
    }

    return $list;
}

/**
 * 取得包装信息
 * @param   int     $pack_id    包装id
 * @return  array   包装信息
 */
function pack_info($pack_id)
{
    $sql = "SELECT * FROM " . $GLOBALS['ecs']->table('pack') .
            " WHERE pack_id = '$pack_id'";

    return $GLOBALS['db']->getRow($sql);
}

/**
 * 根据订单中的商品总额来获得包装的费用
 *
 * @access  public
 * @param   integer $pack_id
 * @param   float   $goods_amount
 * @return  float
 */
function pack_fee($pack_id, $goods_amount)
{
    $pack = pack_info($pack_id);

    $val = (floatval($pack['free_money']) <= $goods_amount && $pack['free_money'] > 0) ? 0 : floatval($pack['pack_fee']);

    return $val;
}

/**
 * 取得贺卡列表
 * @return  array   贺卡列表
 */
function card_list()
{
    $sql = "SELECT * FROM " . $GLOBALS['ecs']->table('card');
    $res = $GLOBALS['db']->query($sql);

    $list = array();
    while ($row = $GLOBALS['db']->fetchRow($res))
    {
        $row['format_card_fee'] = price_format($row['card_fee'], false);
        $row['format_free_money'] = price_format($row['free_money'], false);
        $list[] = $row;
    }

    return $list;
}

/**
 * 取得贺卡信息
 * @param   int     $card_id    贺卡id
 * @return  array   贺卡信息
 */
function card_info($card_id)
{
    $sql = "SELECT * FROM " . $GLOBALS['ecs']->table('card') .
            " WHERE card_id = '$card_id'";

    return $GLOBALS['db']->getRow($sql);
}

/**
 * 根据订单中商品总额获得需要支付的贺卡费用
 *
 * @access  public
 * @param   integer $card_id
 * @param   float   $goods_amount
 * @return  float
 */
function card_fee($card_id, $goods_amount)
{
    $card = card_info($card_id);

    return ($card['free_money'] <= $goods_amount && $card['free_money'] > 0) ? 0 : $card['card_fee'];
}

/**
 * 取得订单信息
 * @param   int     $order_id   订单id（如果order_id > 0 就按id查，否则按sn查）
 * @param   string  $order_sn   订单号
 * @return  array   订单信息（金额都有相应格式化的字段，前缀是formated_）
 */
function order_info($order_id, $order_sn = '')
{
    /* 计算订单各种费用之和的语句 */
    $total_fee = " (goods_amount - discount + tax + shipping_fee + insure_fee + pay_fee + pack_fee + card_fee) AS total_fee ";
    $order_id = intval($order_id);
    if ($order_id > 0)
    {
        $sql = "SELECT *, " . $total_fee . " FROM " . $GLOBALS['ecs']->table('order_info') .
                " WHERE order_id = '$order_id'";
    }
    else
    {
        $sql = "SELECT *, " . $total_fee . "  FROM " . $GLOBALS['ecs']->table('order_info') .
                " WHERE order_sn = '$order_sn'";
    }
    $order = $GLOBALS['db']->getRow($sql);

    //更正order_goods表中product_id对应上独立库存 条件是不是现货 long
        //var_dump("1");
        $sql="select * from ".$GLOBALS['ecs']->table('order_goods')." where order_id =".$order['order_id'];
        $order_list = $GLOBALS['db']->getAll($sql);
        foreach($order_list as $v){
            if($v['goods_attr']){
                $sql="select product_sn from ".$GLOBALS['ecs']->table('products')." where product_id =".$v['product_id'];
                $product_sn=$GLOBALS['db']->getOne($sql);
                $sql="select product_id from ".$GLOBALS['ecs']->table('products')." where product_sn ='".$product_sn."' and areaid=0";
                $product_id=$GLOBALS['db']->getOne($sql);
                if(!empty($product_id))
                {
                	$sql="update ".$GLOBALS['ecs']->table('order_goods')." set product_id =".$product_id." where rec_id =".$v['rec_id'];
                }
                $GLOBALS['db']->query($sql);
            }else{
                $sql="select product_id from ".$GLOBALS['ecs']->table('products')." where product_sn ='".$v['goods_sn']."' and areaid=0";
                $product_id=$GLOBALS['db']->getOne($sql);
                if(!empty($product_id))
                {
                	$sql="update ".$GLOBALS['ecs']->table('order_goods')." set product_id =".$product_id." where rec_id =".$v['rec_id'];
                	$GLOBALS['db']->query($sql);
            	}
            }
        }
    //long end

    /* 格式化金额字段 */
    if ($order)
    {
        $order['formated_goods_amount']   = price_format($order['goods_amount'], false);
        $order['formated_discount']       = price_format($order['discount'], false);
        $order['formated_tax']            = price_format($order['tax'], false);
        $order['formated_shipping_fee']   = price_format($order['shipping_fee'], false);
        $order['formated_insure_fee']     = price_format($order['insure_fee'], false);
        $order['formated_pay_fee']        = price_format($order['pay_fee'], false);
        $order['formated_pack_fee']       = price_format($order['pack_fee'], false);
        $order['formated_card_fee']       = price_format($order['card_fee'], false);
        $order['formated_total_fee']      = price_format($order['total_fee'], false);
        $order['formated_money_paid']     = price_format($order['money_paid'], false);
        $order['formated_bonus']          = price_format($order['bonus'], false);
        $order['formated_integral_money'] = price_format($order['integral_money'], false);
        $order['formated_surplus']        = price_format($order['surplus'], false);
        $order['formated_dl_surplus']     = 'HKD $'.$order['dl_surplus'];
        $order['formated_order_amount']   = price_format(abs($order['order_amount']), false);
        $order['formated_add_time']       = local_date($GLOBALS['_CFG']['time_format'], $order['add_time']);
    }

    return $order;
}

/**
 * 判断订单是否已完成
 * @param   array   $order  订单信息
 * @return  bool
 */
function order_finished($order)
{
    return $order['order_status']  == OS_CONFIRMED &&
        ($order['shipping_status'] == SS_SHIPPED || $order['shipping_status'] == SS_RECEIVED) &&
        ($order['pay_status']      == PS_PAYED   || $order['pay_status'] == PS_PAYING);
}

/**
 * 取得订单商品
 * @param   int     $order_id   订单id
 * @return  array   订单商品数组
 */
function order_goods($order_id,$lang_s = 'zh-tw')
{
    $sql = "SELECT rec_id, goods_id, goods_name,goods_sn,product_id, market_price, goods_number, refund_status, fuwu, use_number, " .
            "goods_price, goods_attr,goods_attr_id, is_real, parent_id, is_gift,goods_attr_shuru, " .
            "goods_price * goods_number AS subtotal, extension_code " .
            "FROM " . $GLOBALS['ecs']->table('order_goods') .
            " WHERE order_id = '$order_id'";

    $res = $GLOBALS['db']->query($sql);
	$goods_list = array();
    while ($row = $GLOBALS['db']->fetchRow($res))
    {
        if ($row['extension_code'] == 'package_buy')
        {
            $row['package_goods_list'] = get_package_goods($row['goods_id']);
        }
		if(isset($lang_s)&&$lang_s!= 'zh-tw')
		{
			$sql = "SELECT goods_name_en from ".$GLOBALS['ecs']->table('goods')." where goods_id=".$row['goods_id'];
			$goods_name_en = $GLOBALS['db']->getOne($sql);
			if(isset($goods_name_en))
			{
				$row['goods_name'] = $goods_name_en;
			}
			
		}
        $goods_list[] = $row;
    }

    //return $GLOBALS['db']->getAll($sql);
    return $goods_list;
}

/**
 * 取得订单总金额
 * @param   int     $order_id   订单id
 * @param   bool    $include_gift   是否包括赠品
 * @return  float   订单总金额
 */
function order_amount($order_id, $include_gift = true)
{
	$sql = "select referer from ".$GLOBALS['ecs']->table('order_info') ." WHERE order_id = '$order_id' ";
	$referer = $GLOBALS['db']->getOne($sql);
	if($referer=='本站')
	{
    $sql = "SELECT SUM(goods_price * goods_number) " .
            "FROM " . $GLOBALS['ecs']->table('order_goods') .
            " WHERE order_id = '$order_id' ";
	}else 
	{
		$sql = "SELECT SUM(goods_price * goods_number) " .
				"FROM " . $GLOBALS['ecs']->table('order_goods') .
				" WHERE order_id = '$order_id'   and extension_code <>'package_buy_all' ";
	}
    if (!$include_gift)
    {
        $sql .= " AND is_gift = 0";
    }

    return floatval($GLOBALS['db']->getOne($sql));
}

/**
 * 取得某订单商品总重量和总金额（对应 cart_weight_price）
 * @param   int     $order_id   订单id
 * @return  array   ('weight' => **, 'amount' => **, 'formated_weight' => **)
 */
function order_weight_price($order_id)
{
    $sql = "SELECT SUM(g.goods_weight * o.goods_number) AS weight, " .
                "SUM(o.goods_price * o.goods_number) AS amount ," .
                "SUM(o.goods_number) AS number " .
            "FROM " . $GLOBALS['ecs']->table('order_goods') . " AS o, " .
                $GLOBALS['ecs']->table('goods') . " AS g " .
            "WHERE o.order_id = '$order_id' " .
            "AND o.goods_id = g.goods_id";

    $row = $GLOBALS['db']->getRow($sql);
    $row['weight'] = floatval($row['weight']);
    $row['amount'] = floatval($row['amount']);
    $row['number'] = intval($row['number']);

    /* 格式化重量 */
    $row['formated_weight'] = formated_weight($row['weight']);

    return $row;
}

/**
 * 获得订单中的费用信息
 *
 * @access  public
 * @param   array   $order
 * @param   array   $goods
 * @param   array   $consignee
 * @param   bool    $is_gb_deposit  是否团购保证金（如果是，应付款金额只计算商品总额和支付费用，可以获得的积分取 $gift_integral）
 * @return  array
 */
function order_fee($order, $goods, $consignee)
{
    /* 初始化订单的扩展code */
    if (!isset($order['extension_code']))
    {
        $order['extension_code'] = '';
    }

    if ($order['extension_code'] == 'group_buy')
    {
        $group_buy = group_buy_info($order['extension_id']);
    }
   
    $total  = array('real_goods_count' => 0,
                    'gift_amount'      => 0,
                    'goods_price'      => 0,
                    'market_price'     => 0,
                    'discount'         => 0,
                    'pack_fee'         => 0,
                    'card_fee'         => 0,
                    'shipping_fee'     => 0,
                    'shipping_insure'  => 0,
                    'integral_money'   => 0,
                    'bonus'            => 0,
                    'surplus'          => 0,
                    'cod_fee'          => 0,
                    'pay_fee'          => 0,
    				'amount_dl'        =>0,
    				'amount_fdl'        =>0,
    				'amount_dl_formated_cn' =>0,
    				'amount_fdl_formated_cn' =>0,
                    'tax'              => 0);
    $weight = 0;
    
    $dl_pd = 0;
    if($_SESSION['user_id'])//判断用户是否是代理等级
    {
    	$sql = "SELECT r.dl_pd FROM  ".$GLOBALS['ecs']->table('user_rank')." AS r , ".$GLOBALS['ecs']->table('users')." as u WHERE u.user_rank=r.rank_id and u.user_id=".$_SESSION['user_id'];
    	$dl_pd = $GLOBALS['db']->getOne($sql);
    }
    
    $total['dl_goods_price'] = 0;
    $total['fdl_goods_price'] = 0;
    
    /* 商品总价 */
    foreach ($goods AS $val)
    {
    	$dl_goods = 0;
    	$sql = " SELECT dl_goods FROM ".$GLOBALS['ecs']->table('goods')." WHERE goods_id=".$val['goods_id'];
    	$dl_goods = $GLOBALS['db']->getOne($sql);//取是否代理商品
    	
        /* 统计实体商品的个数 */
        if ($val['is_real'])
        {
            $total['real_goods_count']++;
        }
        if($dl_pd==1&&$dl_goods==1)
        {
        	$total['dl_goods_price']  += $val['goods_price'] * $val['goods_number'];
        }else 
        {
        	$total['fdl_goods_price']  += $val['goods_price'] * $val['goods_number'];
        }

        $total['goods_price']  += $val['goods_price'] * $val['goods_number'];
        $total['market_price'] += $val['market_price'] * $val['goods_number'];
    }
    if($dl_pd==1)
    {
    	$total['dl_goods_price_formated'] = 'HKD $'.$total['dl_goods_price'];
    }
    $total['dl_pd'] = $dl_pd;
    $total['fdl_goods_price_formated'] =  price_format($total['fdl_goods_price'], false);
    $total['saving']    = $total['market_price'] - $total['goods_price'];
    $total['save_rate'] = $total['market_price'] ? ceil($total['saving'] * 100 / $total['market_price']) . '%' : 0;

    $total['goods_price_formated']  = price_format($total['goods_price'], false);
    $total['market_price_formated'] = price_format($total['market_price'], false);
    $total['saving_formated']       = price_format($total['saving'], false);
	
    /* 折扣 */
    if ($order['extension_code'] != 'group_buy')
    {
        $discount = compute_discount(2);
        if(isset($discount['discount']))
        $total['discount'] = $discount['discount'];
        if ($total['discount'] > $total['goods_price'])
        {
            $total['discount'] = $total['goods_price'];
        }
    }
   
    $total['discount_formated'] = price_format($total['discount'], false);
    
    /* 税额 */
    if (!empty($order['need_inv']) && $order['inv_type'] != '')
    {
        /* 查税率 */
        $rate = 0;
        foreach ($GLOBALS['_CFG']['invoice_type']['type'] as $key => $type)
        {
            if ($type == $order['inv_type'])
            {
                $rate = floatval($GLOBALS['_CFG']['invoice_type']['rate'][$key]) / 100;
                break;
            }
        }
        if ($rate > 0)
        {
            $total['tax'] = $rate * $total['goods_price'];
        }
    }
    $total['tax_formated'] = price_format($total['tax'], false);

    /* 包装费用 */
    if (!empty($order['pack_id']))
    {
        $total['pack_fee']      = pack_fee($order['pack_id'], $total['goods_price']);
    }
    $total['pack_fee_formated'] = price_format($total['pack_fee'], false);

    /* 贺卡费用 */
    if (!empty($order['card_id']))
    {
        $total['card_fee']      = card_fee($order['card_id'], $total['goods_price']);
    }
    $total['card_fee_formated'] = price_format($total['card_fee'], false);

    /* 红包 */

    if (!empty($order['bonus_id']))
    {
        $bonus          = bonus_info($order['bonus_id']);
        $total['bonus'] = $bonus['type_money'];
       
    }
    
    $total['bonus_formated'] = price_format($total['bonus'], false);
    
    /* 线下红包 */
     if (!empty($order['bonus_kill']))
    {
        $bonus          = bonus_info(0,$order['bonus_kill']);
        $total['bonus_kill'] = $order['bonus_kill'];
        $total['bonus_kill_formated'] = price_format($total['bonus_kill'], false);
    }



    /* 配送费用 */
    $shipping_cod_fee = NULL;
   
    if ($order['shipping_id'] > 0 && $total['real_goods_count'] > 0)
    {
    	
        $region['country']  = $consignee['country'];
        $region['province'] = $consignee['province'];
        $region['city']     = $consignee['city'];
        $region['district'] = $consignee['district'];
        $shipping_info = shipping_area_info($order['shipping_id'], $region);

        if (!empty($shipping_info))
        {
            if ($order['extension_code'] == 'group_buy')
            {
                $weight_price = cart_weight_price(CART_GROUP_BUY_GOODS);
            }
            else
            {
                $weight_price = cart_weight_price();
            }

            // 查看购物车中是否全为免运费商品，若是则把运费赋为零
            $sql = 'SELECT count(*) FROM ' . $GLOBALS['ecs']->table('cart') . " WHERE  `session_id` = '" . SESS_ID. "' AND `extension_code` != 'package_buy' AND `is_shipping` = 0";
            $shipping_count = $GLOBALS['db']->getOne($sql);

            $total['shipping_fee'] = ($shipping_count == 0 AND $weight_price['free_shipping'] == 1) ?0 :  shipping_fee($shipping_info['shipping_code'],$shipping_info['configure'], $weight_price['weight'], $total['goods_price'], $weight_price['number']);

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

    // 购物车中的商品能享受红包支付的总额
    $bonus_amount = compute_discount_amount();
    // 红包和积分最多能支付的金额为商品总额
    $max_amount = $total['goods_price'] == 0 ? $total['goods_price'] : $total['goods_price'] - $bonus_amount;
   //var_dump($bonus_amount);die();//------------------------------------------------------------------------
    /* 计算订单总额 */
    if ($order['extension_code'] == 'group_buy' && $group_buy['deposit'] > 0)
    {
        $total['amount'] = $total['goods_price'];
    }
    else
    {
    	
        $total['amount'] = $total['goods_price'] - $total['discount'] + $total['tax'] + $total['pack_fee'] + $total['card_fee'] +
            $total['shipping_fee'] + $total['shipping_insure'] + $total['cod_fee'];

        // 减去红包金额
        $use_bonus        = min($total['bonus'], $max_amount); // 实际减去的红包金额
      
        if(isset($total['bonus_kill']))
        {
            $use_bonus_kill   = min($total['bonus_kill'], $max_amount);
            $total['amount'] -=  $price = number_format($total['bonus_kill'], 2, '.', ''); // 还需要支付的订单金额
        }
       
        $total['bonus']   = $use_bonus;
        $total['bonus_formated'] = price_format($total['bonus'], false);

        $total['amount'] -= $use_bonus; // 还需要支付的订单金额
        $max_amount      -= $use_bonus; // 积分最多还能支付的金额

    }
   
    /* 余额 */
    $order['surplus'] = $order['surplus'] > 0 ? $order['surplus'] : 0;
    if(!isset($order['dl_surplus'])||$order['dl_surplus']<0)
    {
        $order['dl_surplus']=0;
    }
    if(!isset($order['dlfc_surplus'])||$order['dlfc_surplus']<0)
    {
        $order['dlfc_surplus']=0;
    }
    //$order['dl_surplus'] = $order['dl_surplus'] > 0 ? $order['dl_surplus'] : 0;
    //$order['dlfc_surplus'] = $order['dlfc_surplus'] > 0 ? $order['dlfc_surplus'] : 0;
    $total['dlfc_surplus']  = $order['dlfc_surplus'];
   
    if ($total['amount'] > 0)
    {
        $sql = "select o.goods_price,o.goods_number from " . $GLOBALS['ecs']->table('cart') . " as o," . $GLOBALS['ecs']->table('goods') . " as g where o.goods_id=g.goods_id and g.dl_goods>0 and " . "o.extension_code not like '%package_buy%' and o.session_id = '".SESS_ID."'";
        $dl_list = $GLOBALS['db']->getAll($sql);
        $dl_my=0;//代理总价
        foreach($dl_list as $d){
            $dl_my += $d['goods_price']*$d['goods_number'];
        }

        $my = $total['amount']-$dl_my;//非代理商品總計

        if($my >= 0) {
            if (isset($order['surplus']) && $order['surplus'] > $my) {
                $order['surplus'] = $my;
                $total['amount'] = $total['amount'] - $my;
            } else {
                $total['amount'] -= floatval($order['surplus']);
            }
        }else{
            $order['surplus'] = 0;
        }
        $sql = " SELECT dl_money FROM ".$GLOBALS['ecs']->table('users')." WHERE user_id=".$_SESSION['user_id'];
        $dl_money = $GLOBALS['db']->getOne($sql);
        if($dl_money>$dl_my)
        {
        	$order['dl_surplus'] = $dl_my;
        }else 
        {
        	$order['dl_surplus'] = $dl_money;
        }
        $hk_jj = 0;
        if($dl_my >= 0) {
            if (isset($order['dl_surplus']) && $order['dl_surplus'] > $dl_my) {
            	if($dl_pd==1)
            	{
            		$order['dl_surplus'] = $dl_my;
            		$total['dl_goods_price'] = $total['dl_goods_price'] -$dl_my;
            		$total['amount'] = $total['amount'] - $dl_my;
            	}else 
            	{
            		$order['dl_surplus'] = $dl_my;
            		$total['amount'] = $total['amount'] - $dl_my;
            	}
                    
            } else {
            	if($dl_pd==1)
            	{
            		$total['dl_goods_price'] -= floatval($order['dl_surplus']);
            		$total['amount'] -= floatval($order['dl_surplus']);
            		$hk_jj = $dl_my-$order['dl_surplus'];
            	}else
            	{
                	$total['amount'] -= floatval($order['dl_surplus']);
            	}
            }
        }/*else{
            $order['dl_surplus'] = $total['amount'];
            $total['amount'] = 0;
        }*/
      
        /*增加獎金使用計算方式*/
       // $total['amount']  經過了加盟金，和餘額使用後剩下的金額   要區分港幣和其他貨幣還剩下多少
       //$hk_jj  代理還沒給的港幣  
       //先扣港幣部分，剩餘在按匯率扣別的貨幣部分     $total['dlfc_surplus'] 獎金部分
        $total['dlfc_surplus_hk'] = 0;
       
       if($hk_jj>0)//先支付港幣部分
       {
       	 if (isset($order['dlfc_surplus']) && $order['dlfc_surplus'] > $hk_jj) {
            	if($dl_pd==1)
            	{
            		$total['dlfc_surplus_hk'] = $hk_jj;
            	}
       	 }else 
       	 {
       	 	$total['dlfc_surplus_hk'] = $order['dlfc_surplus'];
       	 	
       	 }
       	 $total['amount'] = $total['amount'] - $total['dlfc_surplus_hk'];
       	 $total['dl_goods_price'] = $total['dl_goods_price'] - $total['dlfc_surplus_hk'];
       }
       $total['dlfc_surplus_qt'] = 0;
       $sy_dlfc_surplus = $order['dlfc_surplus'] - $total['dlfc_surplus_hk']; //看輸入的錢是否還有多
       if($total['amount']>0&&$sy_dlfc_surplus>0)//如果有剩餘就在支付剩下貨幣部分
       {
       	$total['dlfc_surplus_qt_hk'] = $total['amount'];
       	
       	
       	  //先轉貨幣在減
        	$amount = huo_lu_order($_SESSION['area_rate_id'],4)*$total['amount'];
        	if($amount<=$sy_dlfc_surplus)
        	{
        		$total['dlfc_surplus_qt'] = ceil($amount);
        		$total['amount'] = 0;
        	}else 
        	{
        		$total['dlfc_surplus_qt_hk'] = $sy_dlfc_surplus*huo_lu_order(4,$_SESSION['area_rate_id']);
        		$total['amount'] = ceil($total['amount'] - $sy_dlfc_surplus*huo_lu_order(4,$_SESSION['area_rate_id']));
        		$total['dlfc_surplus_qt'] = $sy_dlfc_surplus;
        		
        	}
       }
        $total['dlfc_surplus_format'] = 'HKD $'.($total['dlfc_surplus_hk']+ $total['dlfc_surplus_qt']);
       //$total['dlfc_surplus_hk']  港幣        $total['dlfc_surplus_qt']   其他貨幣
        /*增加獎金使用計算方式*/
    }
    else
    {
        $order['surplus'] = 0;
        $total['amount']  = 0;
    }
    $total['surplus'] = $order['surplus'];
    $total['surplus_formated'] = price_format($order['surplus'], false);
    $total['dl_surplus'] = $order['dl_surplus'];
    if($dl_pd==1)
    {
    	$total['dl_surplus_formated'] = 'HKD $'.$order['dl_surplus'];
    	
    }else 
    {
    	$total['dl_surplus_formated'] = price_format($order['dl_surplus'], false);
    }
    

    /* 积分 */
    $order['integral'] = $order['integral'] > 0 ? $order['integral'] : 0;
    if ($total['amount'] > 0 && $max_amount > 0 && $order['integral'] > 0)
    {
        $integral_money = value_of_integral($order['integral']);

        // 使用积分支付
        $use_integral            = min($total['amount'], $max_amount, $integral_money); // 实际使用积分支付的金额
        $total['amount']        -= $use_integral;
        $total['integral_money'] = $use_integral;
        $order['integral']       = integral_of_value($use_integral);
    }
    else
    {
        $total['integral_money'] = 0;
        $order['integral']       = 0;
    }
    $total['integral'] = $order['integral'];
    $total['integral_formated'] = price_format($total['integral_money'], false);

    /* 保存订单信息 */
    $_SESSION['flow_order'] = $order;

    $se_flow_type = isset($_SESSION['flow_type']) ? $_SESSION['flow_type'] : '';
    
    /* 支付费用 */
    if (!empty($order['pay_id']) && ($total['real_goods_count'] > 0 || $se_flow_type != CART_EXCHANGE_GOODS))
    {
        $total['pay_fee']      = pay_fee($order['pay_id'], $total['amount'], $shipping_cod_fee);
    }

    $total['pay_fee_formated'] = price_format($total['pay_fee'], false);

    $total['amount']           += $total['pay_fee']; // 订单总额累加上支付费用
    
    if($dl_pd==1)
    {
    	$total['amount_dl'] = $total['dl_goods_price'];
    	$total['amount_fdl'] = $total['amount'] - $total['dl_goods_price'];
    	$total['amount_dl_formated'] = 'HKD $'.$total['dl_goods_price'];
    	$total['amount_dl_formated_cn'] = $total['dl_goods_price'];
    	$total['amount_fdl_formated'] = price_format($total['amount_fdl'], false);
    	$total['amount_fdl_formated_cn'] = $total['amount_fdl'];
    }
    
    
    $total['amount_formated']  = price_format($total['amount'], false);
    

    /* 取得可以得到的积分和红包 */
    if ($order['extension_code'] == 'group_buy')
    {
        $total['will_get_integral'] = $group_buy['gift_integral'];
    }
    elseif ($order['extension_code'] == 'exchange_goods')
    {
        $total['will_get_integral'] = 0;
    }
    else
    {
        $total['will_get_integral'] = get_give_integral($goods);
    }
    $total['will_get_bonus']        = $order['extension_code'] == 'exchange_goods' ? 0 : price_format(get_total_bonus(), false);
    $total['get_bonus_value']        = $order['extension_code'] == 'exchange_goods' ? 0 : get_total_bonus();
    $total['formated_goods_price']  = price_format($total['goods_price'], false);
    $total['formated_market_price'] = price_format($total['market_price'], false);
    $total['formated_saving']       = price_format($total['saving'], false);

    if ($order['extension_code'] == 'exchange_goods')
    {
        $sql = 'SELECT SUM(eg.exchange_integral) '.
               'FROM ' . $GLOBALS['ecs']->table('cart') . ' AS c,' . $GLOBALS['ecs']->table('exchange_goods') . 'AS eg '.
               "WHERE c.goods_id = eg.goods_id AND c.session_id= '" . SESS_ID . "' " .
               "  AND c.rec_type = '" . CART_EXCHANGE_GOODS . "' " .
               '  AND c.is_gift = 0 AND c.goods_id > 0 ' .
               'GROUP BY eg.goods_id';
        $exchange_integral = $GLOBALS['db']->getOne($sql);
        $total['exchange_integral'] = $exchange_integral;
    }
	
    return $total;
}

/**
 * 修改订单
 * @param   int     $order_id   订单id
 * @param   array   $order      key => value
 * @return  bool
 */
function update_order($order_id, $order)
{
    return $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('order_info'),
        $order, 'UPDATE', "order_id = '$order_id'");
}

/**
 * 得到新订单号
 * @return  string
 */
function get_order_sn()
{
    /* 选择一个随机的方案 */
    mt_srand((double) microtime() * 1000000);

    return date('Ymd') . str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
}

/**
 * 取得购物车商品
 * @param   int     $type   类型：默认普通商品
 * @return  array   购物车商品数组
 */
function cart_goods($type = CART_GENERAL_GOODS,$lang_s = 'zh-tw')
{
	
     $sql = "SELECT c.*,IF(c.parent_id, c.parent_id, c.goods_id) AS pid,  " .
            "c.goods_price * c.goods_number AS subtotal, " .
            " c.zk_shop_price * c.goods_number AS zksubtotal " .
            "FROM " . $GLOBALS['ecs']->table('cart') .
            " as c"."  WHERE c.session_id = '" . SESS_ID . "' " .
            "AND c.rec_type = '$type' ".
            		" ORDER BY c.carta_id, c.extension_code,pid, c.parent_id";
	
    $arr = $GLOBALS['db']->getAll($sql);
    $dl_pd = 0;
    if($_SESSION['user_id'])
    {
    	$sql = "SELECT r.dl_pd FROM  ".$GLOBALS['ecs']->table('user_rank')." AS r , ".$GLOBALS['ecs']->table('users')." as u WHERE u.user_rank=r.rank_id and u.user_id=".$_SESSION['user_id'];
    	$dl_pd = $GLOBALS['db']->getOne($sql);
    }
    
    /* 格式化价格及礼包商品 */
    foreach ($arr as $key => $value)
    {
		
		
		if($lang_s != 'zh-tw')
		{
			$sql = "SELECT goods_name_en FROM ".$GLOBALS['ecs']->table('goods')." WHERE goods_id=".$value['goods_id'];
			$goods_name_en = $GLOBALS['db']->getOne($sql);
		
		if(isset($goods_name_en))
		{
			$arr[$key]['goods_name'] = $goods_name_en;
		}
			$sql = "SELECT attr_value,attr_value_en FROM ".$GLOBALS['ecs']->table('goods_attr')." WHERE goods_attr_id in(".$value['goods_attr_id'].")";
			$attr_value_en = $GLOBALS['db']->getAll($sql);
			$string_attr = '';
			foreach($attr_value_en as $k=>$v)
			{
				if(isset($v['attr_value_en']))
				{
					$string_attr = $string_attr.$v['attr_value_en'].' ';
				}else
				{
					$string_attr = $string_attr.$v['attr_value'].' ';
				}
			}
			$arr[$key]['goods_attr'] = $string_attr ;
		}
		
		
    	$dl_goods = 0;
		$sql = " SELECT dl_goods FROM ".$GLOBALS['ecs']->table('goods')." WHERE goods_id=".$value['goods_id'];
		$dl_goods = $GLOBALS['db']->getOne($sql);
			
    	
    	$sql = "SELECT goods_thumb FROM ".$GLOBALS['ecs']->table('goods')." WHERE goods_id=".$value['goods_id'];
    	$arr[$key]['goods_thumb'] = $GLOBALS['db']->getOne($sql);
        $mar_price = $value['market_price'] * $value['goods_number'];
        if($value['yuan_shop_price']==0)
        {
        	$value['yuan_shop_price'] = $value['goods_price'];
        }
    	if($dl_pd==1&&$dl_goods==1)
    	{
    		$arr[$key]['formated_yuan_shop_price'] = 'HKD $'.$value['yuan_shop_price'];
    		$arr[$key]['formated_market_price'] = 'HKD $'.$value['market_price'];
            $arr[$key]['formated_market_price_all'] = 'HKD $'.$mar_price;
    		$arr[$key]['formated_goods_price']  = 'HKD $'.$value['goods_price'];
    		$arr[$key]['formated_subtotal']     = 'HKD $'.$value['subtotal'];
    	}else 
    	{
    		$arr[$key]['formated_yuan_shop_price'] = price_format($value['yuan_shop_price'], false);
    		$arr[$key]['formated_market_price'] = price_format($value['market_price'], false);
            $arr[$key]['formated_market_price_all'] = price_format($mar_price, false);
    		$arr[$key]['formated_goods_price']  = price_format($value['goods_price'], false);
    		$arr[$key]['formated_subtotal']     = price_format($value['subtotal'], false);
    	}
    	if($value['zk_type']==2)
    	{
    		$arr[$key]['formated_subtotal']     = price_format($value['zksubtotal'], false);
    	}
    	$arr[$key]['zk_shop_price']     = price_format($value['zk_shop_price'], false);

        if ($value['extension_code'] == 'package_buy')
        {
            $arr[$key]['package_goods_list'] = get_package_goods($value['goods_id']);
        }
        
    }

    return $arr;
}
/**
 * 取得库存车商品
 * @return  array   库存车商品数组
 */
function cart_ygoods()
{
	$sql = "SELECT goods_id, product_sn, num " .
			"FROM " . $GLOBALS['ecs']->table('ygoods_cart') .
			" WHERE session_id = '" . SESS_ID . "' " ;

	$res = $GLOBALS['db']->query($sql);
	$goods_list = array();
	/* 格式化价格及礼包商品 */
while ($row = $GLOBALS['db']->fetchRow($res))
{
	$goods_thumb = $GLOBALS['db']->getOne("SELECT `goods_thumb` FROM " . $GLOBALS['ecs']->table('goods') . " WHERE `goods_id`='{$row['goods_id']}'");
	$row['goods_thumb'] = get_image_path($row['goods_id'], $goods_thumb, true);
	$row['goods_number'] = $row['num'];
	$row['rec_id'] = $row['product_sn'];
	$goods_name = $GLOBALS['db']->getOne("SELECT `goods_name` FROM " . $GLOBALS['ecs']->table('goods') . " WHERE `goods_id`='{$row['goods_id']}'");
	$row['goods_name'] = $goods_name;
	$goods_attr = $GLOBALS['db']->getOne("SELECT `goods_attr` FROM " . $GLOBALS['ecs']->table('products') . " WHERE `product_sn`='{$row['product_sn']}'");
	if (trim($goods_attr) != '')
	{
		$goods_attr = str_replace("|", ",", $goods_attr);
		$sql = "SELECT attr_value FROM " . $GLOBALS['ecs']->table('goods_attr') . " WHERE goods_attr_id " .
				db_create_in($goods_attr);
		$attr_list = $GLOBALS['db']->getCol($sql);
		foreach ($attr_list AS $attr)
		{
			$row['goods_name'] .= ' [' . $attr . '] ';
		}
	}
	$goods_list[] = $row;
}

	return $goods_list;
}
/**
 * 取得购物车总金额
 * @params  boolean $include_gift   是否包括赠品
 * @param   int     $type           类型：默认普通商品
 * @return  float   购物车总金额
 */
function cart_amount($include_gift = true, $type = CART_GENERAL_GOODS)
{
    $sql = "SELECT SUM(goods_price * goods_number) " .
            " FROM " . $GLOBALS['ecs']->table('cart') .
            " WHERE session_id = '" . SESS_ID . "' " .
            "AND rec_type = '$type' ";

    if (!$include_gift)
    {
        $sql .= ' AND is_gift = 0 AND goods_id > 0';
    }

    return floatval($GLOBALS['db']->getOne($sql));
}

/**
 * 检查某商品是否已经存在于购物车
 *
 * @access  public
 * @param   integer     $id
 * @param   array       $spec
 * @param   int         $type   类型：默认普通商品
 * @return  boolean
 */
function cart_goods_exists($id, $spec, $type = CART_GENERAL_GOODS)
{
    /* 检查该商品是否已经存在在购物车中 */
    $sql = "SELECT COUNT(*) FROM " .$GLOBALS['ecs']->table('cart').
            "WHERE session_id = '" .SESS_ID. "' AND goods_id = '$id' ".
            "AND parent_id = 0 AND goods_attr = '" .get_goods_attr_info($id,$spec). "' " .
            "AND rec_type = '$type'";

    return ($GLOBALS['db']->getOne($sql) > 0);
}

/**
 * 获得购物车中商品的总重量、总价格、总数量
 *
 * @access  public
 * @param   int     $type   类型：默认普通商品
 * @return  array
 */
function cart_weight_price($type = CART_GENERAL_GOODS)
{
    $package_row['weight'] = 0;
    $package_row['amount'] = 0;
    $package_row['number'] = 0;

    $packages_row['free_shipping'] = 1;

    /* 计算超值礼包内商品的相关配送参数 */
    $sql = 'SELECT goods_id, goods_number, goods_price FROM ' . $GLOBALS['ecs']->table('cart') . " WHERE extension_code = 'package_buy' AND session_id = '" . SESS_ID . "'";
    $row = $GLOBALS['db']->getAll($sql);

    if ($row)
    {
        $packages_row['free_shipping'] = 0;
        $free_shipping_count = 0;

        foreach ($row as $val)
        {
            // 如果商品全为免运费商品，设置一个标识变量
            $sql = 'SELECT count(*) FROM ' .
                    $GLOBALS['ecs']->table('package_goods') . ' AS pg, ' .
                    $GLOBALS['ecs']->table('goods') . ' AS g ' .
                    "WHERE g.goods_id = pg.goods_id AND g.is_shipping = 0 AND pg.package_id = '"  . $val['goods_id'] . "'";
            $shipping_count = $GLOBALS['db']->getOne($sql);

            if ($shipping_count > 0)
            {
                // 循环计算每个超值礼包商品的重量和数量，注意一个礼包中可能包换若干个同一商品
                $sql = 'SELECT SUM(g.goods_weight * pg.goods_number) AS weight, ' .
                    'SUM(pg.goods_number) AS number FROM ' .
                    $GLOBALS['ecs']->table('package_goods') . ' AS pg, ' .
                    $GLOBALS['ecs']->table('goods') . ' AS g ' .
                    "WHERE g.goods_id = pg.goods_id AND g.is_shipping = 0 AND pg.package_id = '"  . $val['goods_id'] . "'";

                $goods_row = $GLOBALS['db']->getRow($sql);
                $package_row['weight'] += floatval($goods_row['weight']) * $val['goods_number'];
                $package_row['amount'] += floatval($val['goods_price']) * $val['goods_number'];
                $package_row['number'] += intval($goods_row['number']) * $val['goods_number'];
            }
            else
            {
                $free_shipping_count++;
            }
        }

        $packages_row['free_shipping'] = $free_shipping_count == count($row) ? 1 : 0;
    }

    /* 获得购物车中非超值礼包商品的总重量 */
    $sql    = 'SELECT SUM(g.goods_weight * c.goods_number) AS weight, ' .
                    'SUM(c.goods_price * c.goods_number) AS amount, ' .
                    'SUM(c.goods_number) AS number '.
                'FROM ' . $GLOBALS['ecs']->table('cart') . ' AS c '.
                'LEFT JOIN ' . $GLOBALS['ecs']->table('goods') . ' AS g ON g.goods_id = c.goods_id '.
                "WHERE c.session_id = '" . SESS_ID . "' " .
                "AND rec_type = '$type' AND g.is_shipping = 0 AND c.extension_code != 'package_buy'";
    $row = $GLOBALS['db']->getRow($sql);

    $packages_row['weight'] = floatval($row['weight']) + $package_row['weight'];
    $packages_row['amount'] = floatval($row['amount']) + $package_row['amount'];
    $packages_row['number'] = intval($row['number']) + $package_row['number'];
    /* 格式化重量 */
    $packages_row['formated_weight'] = formated_weight($packages_row['weight']);

    return $packages_row;
}

/**
 * 添加商品到购物车
 *
 * @access  public
 * @param   integer $goods_id   商品编号
 * @param   integer $num        商品数量
 * @param   array   $spec       规格值对应的id数组
 * @param   integer $parent     基本件
 * @return  boolean
 */
function addto_cart($goods_id, $num = 1, $spec = array(), $parent = 0,$shuru= array(),$lang_s = 'zh-tw')
{
	/*增加計算配件份額*/
	
	/*$sql = "select c.goods_id from ".$GLOBALS['ecs']->table('cart')." as c,".$GLOBALS['ecs']->table('group_goods')." as g where  c.goods_id=g.parent_id and g.goods_id=".$goods_id." and c.session_id='" . SESS_ID . "' limit 1 ";
	$t_parent = $GLOBALS['db']->getOne($sql);
	if(isset($t_parent))
	{
		$_parent_id = $t_parent;
	}else 
	{
		$_parent_id = $parent;
	}*/
	
	/*增加計算配件份額*/
	
    $GLOBALS['err']->clean();
    $_parent_id = $parent;
   
    /* 取得商品信息 */
    $sql = "SELECT g.goods_name, g.goods_sn, g.is_on_sale, g.is_real, g.fuwu,".
                "g.market_price, g.shop_price AS org_price, g.promote_price, g.promote_start_date, ".
                "g.promote_end_date, g.goods_weight, g.integral, g.extension_code, g.fen_cheng,g.is_jimai,g.suppliers_id,".
                "g.goods_number, g.is_alone_sale, g.is_shipping,".
                "IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS shop_price ".
            " FROM " .$GLOBALS['ecs']->table('goods'). " AS g ".
            " LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
                    "ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' ".
            " WHERE g.goods_id = '$goods_id'" .
            " AND g.is_delete = 0";
    $goods = $GLOBALS['db']->getRow($sql);
    if($_SESSION['area_rate_id'] > 0)
    {
    	$goods['market_price'] = get_price_area($goods_id,0,'market_price',0,0,$_SESSION['area_rate_id']);//取地区促销价格
    	
    }
    if (empty($goods))
    {
        $GLOBALS['err']->add($GLOBALS['_LANG']['goods_not_exists'], ERR_NOT_EXISTS);

        return false;
    }
   
    /* 如果是作为配件添加到购物车的，需要先检查购物车里面是否已经有基本件 */
    if ($parent > 0)
    {
        $sql = "SELECT COUNT(*) FROM " . $GLOBALS['ecs']->table('cart') .
                " WHERE goods_id='$parent' AND session_id='" . SESS_ID . "' AND extension_code <> 'package_buy' AND zengsong=0 and is_jianshu=0 ";
        if ($GLOBALS['db']->getOne($sql) == 0)
        {

            $GLOBALS['err']->add($GLOBALS['_LANG']['no_basic_goods'], ERR_NO_BASIC_GOODS);

            return false;
        }
    }

    /* 是否正在销售 */
    if ($goods['is_on_sale'] == 0)
    {
        $GLOBALS['err']->add($GLOBALS['_LANG']['not_on_sale'], ERR_NOT_ON_SALE);

        return false;
    }

    /* 不是配件时检查是否允许单独销售 */
    if (empty($parent) && $goods['is_alone_sale'] == 0)
    {
        $GLOBALS['err']->add($GLOBALS['_LANG']['cannt_alone_sale'], ERR_CANNT_ALONE_SALE);

        return false;
    }

    /* 如果商品有规格则取规格商品信息 配件除外 */
    $sql = "SELECT * FROM " .$GLOBALS['ecs']->table('products'). " WHERE goods_id = '$goods_id' LIMIT 0, 1";
    $prod = $GLOBALS['db']->getRow($sql);

    /*if (is_spec($spec) && !empty($prod))
    {
        $product_info = get_products_info2($goods_id, $spec);
    }*/
    $product_info = get_products_info2($goods_id, $spec,$_SESSION['yuming']);
    $product_sn = 0;
    $product_id = 0;
    $areaid_p = 0;
    if (empty($product_info))
    {
    	
        $product_info = array('product_number' => '', 'product_id' => 0);
        $product_id = 0;
    }else 
    {
    	$product_id = $product_info['product_id'];
    	$product_sn  = $product_info['product_sn'];
    	$areaid_p = $product_info['areaid'];
    }

    /* 检查：库存 */
    if ($GLOBALS['_CFG']['use_storage'] == 1)
    {
    	
        //改 检查：商品购买数量是否大于独立库存  long start
       /* if($product_info['product_number']){*/
        	
            // 取货品库存
            if ($num > $product_info['product_number'])
            {
                $GLOBALS['err']->add(sprintf($GLOBALS['_LANG']['shortage'], $product_info['product_number']), ERR_OUT_OF_STOCK);

                return false;
            }
      
    }
    
    /* 计算商品的促销价格 */
    $spec_price             = spec_price($spec,$goods_id,$areaid_p);
    $goods_price            = get_final_price_new($goods_id, $num, true, $spec,$areaid_p,$product_sn);
    /*店原始价格*/
    $yuan_price_pei = 0;
    if (!empty($spec))
    {
    $where1 = db_create_in($spec, 'hd_id');
    $where1 = $where1 ." AND price_type='attr_price' "." AND goods_id='".$goods_id."'" ." and areaid=0 AND  areaid_rate='".$areaid_p."'";
    $sql = 'SELECT SUM(price) AS attr_price FROM ' . $GLOBALS['ecs']->table('price_area') . " WHERE $where1";
    $yuan_price_pei= floatval($GLOBALS['db']->getOne($sql));
    }
    $goods['yuan_price'] = get_price_area($goods_id,0,'shop_price',0,0,$_SESSION['area_rate_id']);//取地区促销价格
    $goods['yuan_price'] += $yuan_price_pei;
    /*店原始价格*/
    
    $goods['market_price'] += $spec_price;
    $goods_attr             = get_goods_attr_info($goods_id,$spec);
    $goods_attr_id          = join(',', $spec);
    $goods_attr_shuru = get_goods_attr_shuru_info($goods_id,$shuru,$lang_s);
   
	if($goods['is_jimai'] == 1)
    {
	    $fencheng = $goods['fen_cheng'];
	    if(strpos($goods['fen_cheng'], '%'))
	    {
	    	$a=substr($goods['fen_cheng'],0,-1);
	    	$fencheng = $goods['market_price']*$a/100;
	    }
    }else 
    {
    	$fencheng = 0;
    }
 
  
    /* 初始化要插入购物车的基本件数据 */
    $parent = array(
        'user_id'       => $_SESSION['user_id'],
        'session_id'    => SESS_ID,
        'goods_id'      => $goods_id,
        'goods_sn'      => addslashes($goods['goods_sn']),
        'product_id'    => $product_info['product_id'],
        'goods_name'    => addslashes($goods['goods_name']),
        'market_price'  => $goods['market_price'],
        'goods_attr'    => addslashes($goods_attr),
		'goods_attr_shuru'    => addslashes($goods_attr_shuru),
        'goods_attr_id' => $goods_attr_id,
        'is_real'       => $goods['is_real'],
        'extension_code'=> $goods['extension_code'],
    	'yuan_shop_price'=>$goods['yuan_price'],
        'is_gift'       => 0,
        'is_shipping'   => $goods['is_shipping'],
        'rec_type'      => CART_GENERAL_GOODS,
    	'areaid' 		=> $_SESSION['area_rate_id'],
    	'suppliers_id' 	=> $goods['suppliers_id'],
    	'parent_id'     => $_parent_id,
    		'fuwu' 	=> $goods['fuwu'],
			'add_time'        => gmtime(),
    	'fen_cheng'		=> $fencheng
    );
    $sql = " SELECT dl_pd FROM ".$GLOBALS['ecs']->table('user_rank')." WHERE rank_id=".$_SESSION['user_rank'];
    $dl_pd = $GLOBALS['db']->getOne($sql);
    $dl_goods = 0;
    $sql = " SELECT dl_goods FROM ".$GLOBALS['ecs']->table('goods')." WHERE goods_id=".$goods_id;
    $dl_goods = $GLOBALS['db']->getOne($sql);
    $parent['dl_dlsp'] = 0;
    if($dl_pd==1&&$dl_goods==1)
    {
    	$parent['dl_dlsp'] = 1;
    }
    /* 如果该配件在添加为基本件的配件时，所设置的“配件价格”比原价低，即此配件在价格上提供了优惠， */
    /* 则按照该配件的优惠价格卖，但是每一个基本件只能购买一个优惠价格的“该配件”，多买的“该配件”不享 */
    /* 受此优惠 */
    $basic_list = array();
    $sql = "SELECT parent_id, goods_price " .
            "FROM " . $GLOBALS['ecs']->table('group_goods') .
            " WHERE goods_id = '$goods_id'" .
          //  " AND goods_price < '$goods_price'" .//價不對。
            " AND parent_id = '$_parent_id'" .
            " ORDER BY goods_price";
    $res = $GLOBALS['db']->query($sql);
   
    while ($row = $GLOBALS['db']->fetchRow($res))
    {
    	
    		$row['goods_price']  = get_price_area($row['parent_id'],0,'pei_price',$goods_id,0,$_SESSION['area_rate_id']);//取地区价格
    		
    	
    		
        $basic_list[$row['parent_id']] = $row['goods_price'];
    }
    
    /* 取得购物车中该商品每个基本件的数量 */
    $basic_count_list = array();
    if ($basic_list)
    {
        $sql = "SELECT goods_id, SUM(goods_number) AS count " .
                "FROM " . $GLOBALS['ecs']->table('cart') .
                " WHERE session_id = '" . SESS_ID . "'" .
                " AND parent_id = 0" .
                " AND extension_code <> 'package_buy' " .
                " AND goods_id " . db_create_in(array_keys($basic_list)) .
                " AND zengsong = 0 ".
                " GROUP BY goods_id";
        $res = $GLOBALS['db']->query($sql);
        while ($row = $GLOBALS['db']->fetchRow($res))
        {
            $basic_count_list[$row['goods_id']] = $row['count'];
        }
    }
    
    /* 取得购物车中该商品每个基本件已有该商品配件数量，计算出每个基本件还能有几个该商品配件 */
    /* 一个基本件对应一个该商品配件 */
    if ($basic_count_list)
    {
        $sql = "SELECT parent_id, SUM(goods_number) AS count " .
                "FROM " . $GLOBALS['ecs']->table('cart') .
                " WHERE session_id = '" . SESS_ID . "'" .
                " AND goods_id = '$goods_id'" .
                " AND extension_code <> 'package_buy'  " .
                " AND parent_id " . db_create_in(array_keys($basic_count_list)) .
                " AND zengsong = 0 ".
                " GROUP BY parent_id";
        $res = $GLOBALS['db']->query($sql);
        while ($row = $GLOBALS['db']->fetchRow($res))
        {
            $basic_count_list[$row['parent_id']] -= $row['count'];
        }
    }
    
    /* 循环插入配件 如果是配件则用其添加数量依次为购物车中所有属于其的基本件添加足够数量的该配件 */
    foreach ($basic_list as $parent_id => $fitting_price)
    {
        /* 如果已全部插入，退出 */
        if ($num <= 0)
        {
            break;
        }

        /* 如果该基本件不再购物车中，执行下一个 */
        if (!isset($basic_count_list[$parent_id]))
        {
            continue;
        }

        /* 如果该基本件的配件数量已满，执行下一个基本件 */
        if ($basic_count_list[$parent_id] <= 0)
        {
            continue;
        }

        /* 作为该基本件的配件插入 */
        $parent['goods_price']  = max($fitting_price, 0) + $spec_price; //允许该配件优惠价格为0
       
        $parent['goods_number'] = min($num, $basic_count_list[$parent_id]);
        $parent['parent_id']    = $parent_id;
        
        /* 添加 */
        $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('cart'), $parent, 'INSERT');

        /* 改变数量 */
        $num -= $parent['goods_number'];
    }
    
     
    /* 如果数量不为0，作为基本件插入 */
    if ($num > 0)
    {
    	$pwhere = '';
    	if($product_id !=0)
    	{
    		$pwhere = " AND product_id=".$product_id;
    	}
        /* 检查该商品是否已经存在在购物车中 */
        $sql = "SELECT goods_number FROM " .$GLOBALS['ecs']->table('cart').
                " WHERE session_id = '" .SESS_ID. "' AND goods_id = '$goods_id' ".$pwhere.
                " AND parent_id = 0 AND goods_attr = '" .get_goods_attr_info($goods_id,$spec). "' " .
                " AND extension_code not like '%package_buy%' " .
                " AND rec_type = 'CART_GENERAL_GOODS' and zengsong=0 and is_jianshu=0 ";

        $row = $GLOBALS['db']->getRow($sql);

        if($row) //如果购物车已经有此物品，则更新
        {
            $num += $row['goods_number'];
            if(is_spec($spec) && !empty($prod) )
            {
             $goods_storage=$product_info['product_number'];
            }
            else
            {
                $goods_storage=$goods['goods_number'];
            }
            if ($GLOBALS['_CFG']['use_storage'] == 0 || $num <= $goods_storage)
            {
                $goods_price = get_final_price_new($goods_id, $num, true, $spec,$areaid_p,$product_sn);
               // if($_SESSION['yuming'] !=)
        
               
                $sql = "UPDATE " . $GLOBALS['ecs']->table('cart') . " SET goods_number = '$num'" .
                       " , goods_price = '$goods_price'".
                       " WHERE session_id = '" .SESS_ID. "' AND goods_id = '$goods_id' ".
                       " AND parent_id = 0 AND goods_attr = '" .get_goods_attr_info($goods_id,$spec). "' " .
                       " AND extension_code <> 'package_buy' " .
                       "AND rec_type = 'CART_GENERAL_GOODS' AND  product_id=".$product_id." AND zengsong=0 and is_jianshu=0 and package_num=0 ";
                $GLOBALS['db']->query($sql);
            }
            else
            {
               $GLOBALS['err']->add(sprintf($GLOBALS['_LANG']['shortage'], $num), ERR_OUT_OF_STOCK);

                return false;
            }
        }
        else //购物车没有此物品，则插入
        {
            $goods_price =  get_final_price_new($goods_id, $num, true, $spec,$areaid_p,$product_sn);
            
            $parent['goods_price']  = max($goods_price, 0);
            
            $parent['goods_number'] = $num;
            
           // $parent['parent_id']    = 0;
            $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('cart'), $parent, 'INSERT');
			if(isset($goods_attr_shuru))
			{
		  $new_cart_id = $GLOBALS['db']->insert_id();
		   $shurumes = ",".$new_cart_id.")";
		   $goods_attr_shurus = str_replace(")", $shurumes, $goods_attr_shuru); 
			//shuru_
			$id_mes = $new_cart_id."shuru_";
			$goods_attr_shurus = str_replace("shuru_", $id_mes, $goods_attr_shurus);
			$sql = "UPDATE " . $GLOBALS['ecs']->table('cart') .
            " SET goods_attr_shuru = '$goods_attr_shurus' " .
            "WHERE rec_id = '$new_cart_id' ";

			$GLOBALS['db']->query($sql);
			}

	   }
    }

    
    $sql = "DELETE FROM " . $GLOBALS['ecs']->table('cart') . " WHERE session_id = '" . SESS_ID . "' AND is_gift <> 0 and zengsong = 0 ";
    $GLOBALS['db']->query($sql);
   update_cart_volume_price2($goods_id,$areaid_p,$product_sn,$spec);
 
    return true;
}


/**
 * 清空购物车
 * @param   int     $type   类型：默认普通商品
 */
function clear_cart($type = CART_GENERAL_GOODS)
{
    $sql = "DELETE FROM " . $GLOBALS['ecs']->table('cart') .
            " WHERE session_id = '" . SESS_ID . "' AND rec_type = '$type'";
    $GLOBALS['db']->query($sql);
    //级联更新购物车买几送几
    $sql = "DELETE FROM " . $GLOBALS['ecs']->table('cart_activity') .
    " WHERE session_id = '" . SESS_ID . "'";
    $GLOBALS['db']->query($sql);
}

/**
 * 获得指定的商品属性
 *
 * @access      public
 * @param       array       $arr        规格、属性ID数组
 * @param       type        $type       设置返回结果类型：pice，显示价格，默认；no，不显示价格
 *
 * @return      string
 */
function get_goods_attr_info($goods_id,$arr, $type = 'pice')
{
    $attr   = '';

    if (!empty($arr))
    {
        $fmt = "%s[%s] \n";

        $sql = "SELECT ga.goods_attr_id, a.attr_name, ga.attr_value, ga.attr_price ".
                "FROM ".$GLOBALS['ecs']->table('goods_attr')." AS ga, ".
                    $GLOBALS['ecs']->table('attribute')." AS a ".
                "WHERE " .db_create_in($arr, 'ga.goods_attr_id')." AND a.attr_id = ga.attr_id";
        $res = $GLOBALS['db']->query($sql);

        while ($row = $GLOBALS['db']->fetchRow($res))
        {
        	$sql = 'SELECT price AS attr_price FROM ' . $GLOBALS['ecs']->table('price_area') ." WHERE hd_id=".$row['goods_attr_id'] ." AND price_type='attr_price' "." AND goods_id='".$goods_id."'" ." AND areaid_rate='".$_SESSION['area_rate_id']."'";;
			$row['attr_price'] = $GLOBALS['db']->getOne($sql);
			
        	$attr_price = ceil(floatval($row['attr_price']));
            $attr .= sprintf($fmt, $row['attr_value'], $attr_price);
        }

        $attr = str_replace('[0]', '', $attr);
    }

    return $attr;
}


/**
 * 获得指定的商品客户输入属性
 *
 * @access      public
 * @param       array       $arr        规格、属性ID数组
 * @param       type        $type       设置返回结果类型：pice，显示价格，默认；no，不显示价格
 *
 * @return      string
 */
function get_goods_attr_shuru_info($goods_id,$arrs,$lang_s = 'zh-tw')
{
    $attr   = '';

    if (!empty($arrs))
    {
        $fmt = "%s[%s] \n";

       $sql = " select goods_attr_id,attr_value,attr_value_en from ". $GLOBALS['ecs']->table('goods_attr_shuru') ." where goods_id=".$goods_id;
	   $attr_list = $GLOBALS['db']->getAll($sql);
	   foreach($attr_list as $key=>$value)
	   {
		   if($lang_s != 'zh-tw')//切换英文版数据
		{
			$attr.="<span id=shuru_".$value['goods_attr_id'].">".$value['attr_value_en'].":<input onchange=changeshuru(".$goods_id.",".$value['goods_attr_id'].",".$arrs[$key].") type=text style=border:groove name=shuru_".$goods_id."_".$value['goods_attr_id']." id=shuru_".$goods_id."_".$value['goods_attr_id']." value=".$arrs[$key]." />".'</span><br/><span style=display:none>'.$arrs[$key].",</span>";
	   
		}else
		{
			$attr.="<span id=shuru_".$value['goods_attr_id'].">".$value['attr_value'].":<input onchange=changeshuru(".$goods_id.",".$value['goods_attr_id'].",".$arrs[$key].") type=text style=border:groove name=shuru_".$goods_id."_".$value['goods_attr_id']." id=shuru_".$goods_id."_".$value['goods_attr_id']." value=".$arrs[$key]." />".'</span><br/><span style=display:none>'.$arrs[$key].",</span>";
	   
		}
	   }

        
    }

    return $attr;
}


/**
 * 取得用户信息
 * @param   int     $user_id    用户id
 * @return  array   用户信息
 */
function user_info($user_id)
{
    $sql = "SELECT * FROM " . $GLOBALS['ecs']->table('users') .
            " WHERE user_id = '$user_id'";
    $user = $GLOBALS['db']->getRow($sql);

    unset($user['question']);
    unset($user['answer']);

    /* 格式化帐户余额 */
    if ($user)
    {
//        if ($user['user_money'] < 0)
//        {
//            $user['user_money'] = 0;
//        }
        $user['formated_user_money'] = price_format($user['user_money'], false);
        $user['formated_frozen_money'] = price_format($user['frozen_money'], false);
    }

    return $user;
}

/**
 * 修改用户
 * @param   int     $user_id   订单id
 * @param   array   $user      key => value
 * @return  bool
 */
function update_user($user_id, $user)
{
    return $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('users'),
        $user, 'UPDATE', "user_id = '$user_id'");
}

/**
 * 取得用户地址列表
 * @param   int     $user_id    用户id
 * @return  array
 */
function address_list($user_id)
{
    $sql = "SELECT * FROM " . $GLOBALS['ecs']->table('user_address') .
            " WHERE user_id = '$user_id'";

    return $GLOBALS['db']->getAll($sql);
}

/**
 * 取得用户地址信息
 * @param   int     $address_id     地址id
 * @return  array
 */
function address_info($address_id)
{
    $sql = "SELECT * FROM " . $GLOBALS['ecs']->table('user_address') .
            " WHERE address_id = '$address_id'";

    return $GLOBALS['db']->getRow($sql);
}

/**
 * 取得用户当前可用红包
 * @param   int     $user_id        用户id
 * @param   float   $goods_amount   订单商品金额
 * @return  array   红包数组
 */
function user_bonus($user_id, $goods_amount = 0)
{
    $day    = getdate();
    $today  = local_mktime(23, 59, 59, $day['mon'], $day['mday'], $day['year']);

    $sql = "SELECT t.type_id, t.type_name, t.type_money,t.bonus_desc, b.bonus_id " .
            "FROM " . $GLOBALS['ecs']->table('bonus_type') . " AS t," .
                $GLOBALS['ecs']->table('user_bonus') . " AS b " .
            "WHERE t.type_id = b.bonus_type_id " .
            "AND t.use_start_date <= '$today' " .
            "AND t.use_end_date >= '$today' " .
            "AND t.min_goods_amount <= '$goods_amount' " .
            "AND b.user_id<>0 " .
            "AND b.user_id = '$user_id' " .
            "AND b.order_id = 0";
   
    return $GLOBALS['db']->getAll($sql);
}

/**
 * 取得红包信息
 * @param   int     $bonus_id   红包id
 * @param   string  $bonus_sn   红包序列号
 * @param   array   红包信息
 */
function bonus_info($bonus_id, $bonus_sn = '')
{
    $sql = "SELECT t.*, b.* " .
            "FROM " . $GLOBALS['ecs']->table('bonus_type') . " AS t," .
                $GLOBALS['ecs']->table('user_bonus') . " AS b " .
            "WHERE t.type_id = b.bonus_type_id ";
    if ($bonus_id > 0)
    {
        $sql .= "AND b.bonus_id = '$bonus_id'";
    }
    else
    {
        $sql .= "AND b.bonus_sn = '$bonus_sn'";
    }

    return $GLOBALS['db']->getRow($sql);
}

/**
 * 检查红包是否已使用
 * @param   int $bonus_id   红包id
 * @return  bool
 */
function bonus_used($bonus_id)
{
    $sql = "SELECT order_id FROM " . $GLOBALS['ecs']->table('user_bonus') .
            " WHERE bonus_id = '$bonus_id'";

    return  $GLOBALS['db']->getOne($sql) > 0;
}

/**
 * 设置红包为已使用
 * @param   int     $bonus_id   红包id
 * @param   int     $order_id   订单id
 * @return  bool
 */
function use_bonus($bonus_id, $order_id)
{
    $sql = "UPDATE " . $GLOBALS['ecs']->table('user_bonus') .
            " SET order_id = '$order_id', used_time = '" . gmtime() . "' " .
            "WHERE bonus_id = '$bonus_id' LIMIT 1";

    return  $GLOBALS['db']->query($sql);
}

/**
 * 设置红包为未使用
 * @param   int     $bonus_id   红包id
 * @param   int     $order_id   订单id
 * @return  bool
 */
function unuse_bonus($bonus_id)
{
    $sql = "UPDATE " . $GLOBALS['ecs']->table('user_bonus') .
            " SET order_id = 0, used_time = 0 " .
            "WHERE bonus_id = '$bonus_id' LIMIT 1";

    return  $GLOBALS['db']->query($sql);
}

/**
 * 计算积分的价值（能抵多少钱）
 * @param   int     $integral   积分
 * @return  float   积分价值
 */
function value_of_integral($integral)
{
    $scale = floatval($GLOBALS['_CFG']['integral_scale']);

    return $scale > 0 ? round(($integral / 100) * $scale, 2) : 0;
}

/**
 * 计算指定的金额需要多少积分
 *
 * @access  public
 * @param   integer $value  金额
 * @return  void
 */
function integral_of_value($value)
{
    $scale = floatval($GLOBALS['_CFG']['integral_scale']);

    return $scale > 0 ? round($value / $scale * 100) : 0;
}

/**
 * 订单退款
 * @param   array   $order          订单
 * @param   int     $refund_type    退款方式 1 到帐户余额 2 到退款申请（先到余额，再申请提款） 3 不处理
 * @param   string  $refund_note    退款说明
 * @param   float   $refund_amount  退款金额（如果为0，取订单已付款金额）
 * @return  bool
 */
function order_refund($order, $refund_type, $refund_note, $refund_amount = 0)
{
    /* 检查参数 */
    $user_id = $order['user_id'];
    if ($user_id == 0 && $refund_type == 1)
    {
        die('anonymous, cannot return to account balance');
    }

    $amount = $refund_amount > 0 ? $refund_amount : $order['money_paid'];
    if ($amount <= 0)
    {
        return true;
    }

    if (!in_array($refund_type, array(1, 2, 3)))
    {
        die('invalid params');
    }

    /* 备注信息 */
    if ($refund_note)
    {
        $change_desc = $refund_note;
    }
    else
    {
        include_once(ROOT_PATH . 'languages/' .$GLOBALS['_CFG']['lang']. '/admin/order.php');
        $change_desc = sprintf($GLOBALS['_LANG']['order_refund'], $order['order_sn']);
    }

    /* 处理退款 */
    if (1 == $refund_type)
    {
        log_account_change($user_id, $amount, 0, 0, 0, $change_desc);

        return true;
    }
    elseif (2 == $refund_type)
    {
        /* 如果非匿名，退回余额 */
        if ($user_id > 0)
        {
            log_account_change($user_id, $amount, 0, 0, 0, $change_desc);
        }

        /* user_account 表增加提款申请记录 */
        $account = array(
            'user_id'      => $user_id,
            'amount'       => (-1) * $amount,
            'add_time'     => gmtime(),
            'user_note'    => $refund_note,
            'process_type' => SURPLUS_RETURN,
            'admin_user'   => $_SESSION['admin_name'],
            'admin_note'   => sprintf($GLOBALS['_LANG']['order_refund'], $order['order_sn']),
            'is_paid'      => 0
        );
        $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('user_account'), $account, 'INSERT');

        return true;
    }
    else
    {
        return true;
    }
}

/**
 * 获得购物车中的商品
 *
 * @access  public
 * @return  array
 */
function get_cart_goods($lang_s = 'zh-tw')
{
    /* 初始化 */
    $goods_list = array();
    $total = array(
        'goods_price'  => 0, // 本店售价合计（有格式）
    	'yuan_shop_price'  => 0, // 本店售价合计（有格式）
        'market_price' => 0, // 市场售价合计（有格式）
        'saving'       => 0, // 节省金额（有格式）
        'save_rate'    => 0, // 节省百分比
        'goods_amount' => 0, // 本店售价合计（无格式）
        'di_total'     => 0, // 代理商品总额 用于代理登陆购买商品
        'fdl_total'    => 0, // 非代理商品总额 用于代理登陆购买商品
    );

    /* 循环、统计 */
    $sql = "SELECT *, IF(parent_id, parent_id, goods_id) AS pid " .
            " FROM " . $GLOBALS['ecs']->table('cart') . " " .
            " WHERE session_id = '" . SESS_ID .  "'" .
            " ORDER BY carta_id, extension_code,pid, parent_id";
    $res = $GLOBALS['db']->query($sql);
    
    
    $dl_pd = 0;
    if($_SESSION['user_id'])
    {
    	$sql = "SELECT r.dl_pd FROM  ".$GLOBALS['ecs']->table('user_rank')." AS r , ".$GLOBALS['ecs']->table('users')." as u WHERE u.user_rank=r.rank_id and u.user_id=".$_SESSION['user_id'];
    	$dl_pd = $GLOBALS['db']->getOne($sql);
    }
    /* 用于统计购物车中实体商品和虚拟商品的个数 */
    $virtual_goods_count = 0;
    $real_goods_count    = 0;
    $total['num_c'] = 0;
    while ($row = $GLOBALS['db']->fetchRow($res))
    {
		
		if($lang_s != 'zh-tw')//切换英文版数据
		{
			
				if($row['goods_id']>0)
				{
					
					$sql = " SELECT goods_name_en FROM ".$GLOBALS['ecs']->table('goods')." WHERE goods_id=".$row['goods_id'];
					$goods_name_en = $GLOBALS['db']->getOne($sql);
					if(isset($goods_name_en))
					{
						$row['goods_name'] = $goods_name_en;
						
					}
				}else //取活动名
				{
					$sql = " SELECT act_name_en FROM ".$GLOBALS['ecs']->table('favourable_activity')." WHERE act_id=".$row['activity_id'];
					$goods_name_en = $GLOBALS['db']->getOne($sql);
					if(isset($goods_name_en))
					{
						$row['goods_name'] = $goods_name_en;
						
					}
				}
		}
    	
    	$dl_goods = 0;
    	$sql = " SELECT dl_goods FROM ".$GLOBALS['ecs']->table('goods')." WHERE goods_id=".$row['goods_id'];
    	$dl_goods = $GLOBALS['db']->getOne($sql);
        
        /* 统计实体商品和虚拟商品的个数 */
        if ($row['is_real'])
        {
            $real_goods_count++;
        }
        else
        {
            $virtual_goods_count++;
        }

        /* 查询规格 */
        if (trim($row['goods_attr']) != '')
        {
            $sql = "SELECT attr_value_en FROM " . $GLOBALS['ecs']->table('goods_attr') . " WHERE goods_attr_id " .
            db_create_in($row['goods_attr_id']);
            $attr_list = $GLOBALS['db']->getCol($sql);
			if($lang_s != 'zh-tw')//切换英文版数据
		{
			$attrstring = '';
            foreach ($attr_list AS $attr)
            {
                $attrstring .= ' ' . $attr . ' ';
            }
			
			$row['goods_attr'] = $attrstring;
		}
        }
        /* 增加是否在购物车里显示商品图 */
        if (($GLOBALS['_CFG']['show_goods_in_cart'] == "2" || $GLOBALS['_CFG']['show_goods_in_cart'] == "3") && $row['extension_code'] != 'package_buy')
        {
            $goods_thumb = $GLOBALS['db']->getOne("SELECT goods_thumb FROM " . $GLOBALS['ecs']->table('goods') . " WHERE goods_id='{$row['goods_id']}'");
            $row['goods_thumb'] = get_image_path($row['goods_id'], $goods_thumb, true);
            if (strpos ( $row['goods_thumb'], '.com' ))
            {
            	$row['goods_thumb_t']  = 1;
            }else
            {
            	$row['goods_thumb_t']  = 0;
            }
        }
        if ($row['extension_code'] == 'package_buy')
        {
            $row['package_goods_list'] = get_package_goods($row['goods_id']);
        }
        preg_match('/package_buy(\d+)/', $row['extension_code'], $r);
        
        
        if($row['yuan_shop_price']==0)
        {
        	$row['yuan_shop_price'] = $row['goods_price'];
        }
        if($row['goods_id']!=0)
        {
        	$total['num_c'] += $row['goods_number'];
        }
        if($row['zk_type']==2)
        {
        	$total['goods_price']  += $row['zk_shop_price'] * $row['goods_number'];
        }elseif($row['zk_type']==1)
        {
        	$total['goods_price']  += $row['goods_price'] * $row['goods_number'];
        }else 
        {
        	$total['goods_price']  += $row['goods_price'] * $row['goods_number'];
        }
        
        $total['market_price'] += $row['market_price'] * $row['goods_number'];
        
        $row['g_price']  = $row['goods_price'];
        $row['m_price'] = $row['market_price'];
        
        if($dl_pd==1&&$dl_goods==1)
        {
        	$total['di_total']  += $row['yuan_shop_price'] * $row['goods_number'];
        	//$total['di_total'] += $row['market_price'] * $row['goods_number'];
        	
        	$row['yuan_shop_price']  = 'HKD $'.$row['yuan_shop_price'];
        	if($row['zk_type']==2)
        	{
        		$row['market_price'] = 'HKD $'.$row['goods_price'];
        		$row['goods_price']  = '折後'.'HKD $'.$row['zk_shop_price'];
        		$row['subtotal']     = '折後HKD $'.($row['zk_shop_price'] * $row['goods_number']);
        	}elseif($row['zk_type']==1)
        	{
        		$row['subtotal']     = 'HKD $'.($row['goods_price'] * $row['goods_number']);
        		$row['goods_price']  = 'HKD $'.$row['goods_price'];
        		$row['market_price'] = 'HKD $'.$row['market_price'];
        		
        	}else 
        	{
        		$row['goods_price']  = 'HKD $'.$row['goods_price'];
        		$row['market_price'] = 'HKD $'.$row['market_price'];
        		$row['subtotal']     = 'HKD $'.($row['yuan_shop_price'] * $row['goods_number']);
        	}
        	
        	
        }else 
        {
        	$total['fdl_total']  += $row['yuan_shop_price'] * $row['goods_number'];
        	//$total['fdl_total'] += $row['market_price'] * $row['goods_number'];
        	
        	$row['yuan_shop_price']  = price_format($row['yuan_shop_price'], false);
        	if($row['zk_type']==2)
        	{
        		$row['market_price'] = price_format($row['goods_price'], false);
        		$row['goods_price']  = '折後'.price_format($row['zk_shop_price'], false);
        		$row['subtotal']     = '折後'.price_format($row['zk_shop_price'] * $row['goods_number'], false);
        		
        	}elseif($row['zk_type']==1)
        	{
        		$row['subtotal']     = price_format($row['goods_price'] * $row['goods_number'], false);
        		$row['goods_price']  = price_format($row['goods_price'], false);
        		$row['market_price'] = price_format($row['market_price'], false);
        		
        	}else
        	{
        		$row['subtotal']     = price_format($row['goods_price'] * $row['goods_number'], false);
        		$row['goods_price']  = price_format($row['goods_price'], false);
        		$row['market_price'] = price_format($row['market_price'], false);
        		
        		
        	}
        	
        }
        
        $row['zengsong'] = $row['zengsong'];
        $row['activity_id'] = $row['activity_id'];
        if(!empty($r[1]))
        {
        	$row['package_goods_list_goods'] = 1;
        	 
        }else
        {
        	$row['package_goods_list_goods'] = 0;
        }
        $spe = array();
        if(!empty($row['goods_attr_id'])) {
            $g_attr = explode(',',$row['goods_attr_id']);
            $properties = get_goods_properties_two($row['goods_id'],array(),'',$_SESSION['lang_s']);  // 获得商品的规格和属性
            foreach ($properties['spe'] as $k => $v) {
               foreach($v['values'] as $kv=>$vv){
                   if(in_array($vv['id'],$g_attr)){
                       $v['values'][$kv]['css'] = 1;
                   }else{
                       $v['values'][$kv]['css'] = 0;
                   }
               }
                $spe[$k] = $v['values'];
            }
        }
        $row['spe'] = $spe;
        $goods_list[] = $row;
    }
    $total['goods_amount'] = $total['yuan_shop_price'];
    $total['saving']       = price_format($total['market_price'] - $total['yuan_shop_price'], false);
    if ($total['market_price'] > 0)
    {
        $total['save_rate'] = $total['market_price'] ? ceil(($total['market_price'] - $total['yuan_shop_price']) *
        100 / $total['market_price']).'%' : 0;
    }
    if(empty($total['num_c']))
    {
    	$total['num_c'] = 0;
    }
    $total['num_c'] = $total['num_c'];
    if($dl_pd==1)
    {
    	$total['di_total'] = 'HKD $'.$total['di_total'];
    	$total['fdl_total'] = price_format($total['fdl_total'], false);
    }
    $total['dl_pd'] = $dl_pd;
    $sql = " select zk_shop_price from ".$GLOBALS['ecs']->table('cart')." WHERE session_id = '" . SESS_ID . "' and zk_type=1 group by m_pd ";
    $zk_total_list = $GLOBALS['db']->getAll($sql);
    $zk_total = 0;
    foreach ($zk_total_list as $key=>$value)
    {
    	$zk_total+=$value['zk_shop_price']; 
    }
    if($zk_total>0)
    {
    	
    	$total['goods_price']  = price_format($total['goods_price'], false).' - （滿減）'.price_format($zk_total,false).'='.price_format(($total['goods_price']-$zk_total),false);
    }else 
    {
    	$total['goods_price']  = price_format($total['goods_price'], false);
    }
    
    $total['market_price'] = price_format($total['market_price'], false);
    $total['real_goods_count']    = $real_goods_count;
    $total['virtual_goods_count'] = $virtual_goods_count; 
    
    return array('goods_list' => $goods_list, 'total' => $total);
}

/**
 * 取得收货人信息
 * @param   int     $user_id    用户编号
 * @return  array
 */
function get_consignee($user_id)
{

    if (isset($_SESSION['flow_consignee'])&&!empty($_SESSION['flow_consignee']))
    {
        /* 如果存在session，则直接返回session中的收货人信息 */
        return $_SESSION['flow_consignee'];
    }
    else
    {
        /* 如果不存在，则取得用户的默认收货人信息 */
        $arr = array();
        if ($user_id > 0)
        {
            /* 取默认地址 */
            $sql = "SELECT ua.*".
                    " FROM " . $GLOBALS['ecs']->table('user_address') . "AS ua, ".$GLOBALS['ecs']->table('users').' AS u '.
                    " WHERE u.user_id='$user_id' AND ua.address_id = u.address_id";

            $arr = $GLOBALS['db']->getRow($sql);
        }        
        return $arr;
    }
    
}

/**
 * 取得收货人信息
 * @param   int     $user_id    用户编号
 * @return  array
 */
function get_consignee_lists($user_id)
{
		/* 如果不存在，则取得用户的默认收货人信息 */
		$arr = array();
		if ($user_id > 0)
		{
			/* 取默认地址 */
			$sql = "SELECT ua.*,u.address_id as defult".
					" FROM " . $GLOBALS['ecs']->table('user_address') . "AS ua, ".$GLOBALS['ecs']->table('users').' AS u '.
					" WHERE u.user_id='$user_id' and ua.user_id = u.user_id ";            
			$arr = $GLOBALS['db']->getAll($sql);
		}
		return $arr;
}
/**
 * 取得收货人信息
 * @param   int     $user_id    用户编号
 * @return  array
 */
function get_consignee1($user_id)
{


		/* 如果不存在，则取得用户的默认收货人信息 */
		$arr = array();

		if ($user_id > 0)
		{
			/* 取默认地址 */
			$sql = "SELECT ua.*".
					" FROM " . $GLOBALS['ecs']->table('user_address') . "AS ua, ".$GLOBALS['ecs']->table('users').' AS u '.
					" WHERE u.user_id='$user_id' AND ua.address_id = u.address_id";

			$arr = $GLOBALS['db']->getRow($sql);
		}

		return $arr;
	

}
/**
 * 查询购物车（订单id为0）或订单中是否有实体商品
 * @param   int     $order_id   订单id
 * @param   int     $flow_type  购物流程类型
 * @return  bool
 */
function exist_real_goods($order_id = 0, $flow_type = CART_GENERAL_GOODS)
{
    if ($order_id <= 0)
    {
        $sql = "SELECT COUNT(*) FROM " . $GLOBALS['ecs']->table('cart') .
                " WHERE session_id = '" . SESS_ID . "' AND is_real = 1 " .
                "AND rec_type = '$flow_type'";
    }
    else
    {
        $sql = "SELECT COUNT(*) FROM " . $GLOBALS['ecs']->table('order_goods') .
                " WHERE order_id = '$order_id' AND is_real = 1";
    }

    return $GLOBALS['db']->getOne($sql) > 0;
}

/**
 * 检查收货人信息是否完整
 * @param   array   $consignee  收货人信息
 * @param   int     $flow_type  购物流程类型
 * @return  bool    true 完整 false 不完整
 */
function check_consignee_info($consignee, $flow_type)
{
    if (exist_real_goods(0, $flow_type))
    {
        /* 如果存在实体商品 */
        $res = !empty($consignee['consignee']) &&
            !empty($consignee['country']) &&
            !empty($consignee['email']) &&
            !empty($consignee['tel']);

        if ($res)
        {
            
        }

        return $res;
    }
    else
    {
        /* 如果不存在实体商品 */
        return !empty($consignee['consignee']) &&
            !empty($consignee['email']) &&
            !empty($consignee['tel']);
    }
}

/**
 * 获得上一次用户采用的支付和配送方式
 *
 * @access  public
 * @return  void
 */
function last_shipping_and_payment()
{
    $sql = "SELECT shipping_id, pay_id " .
            " FROM " . $GLOBALS['ecs']->table('order_info') .
            " WHERE user_id = '$_SESSION[user_id]' " .
            " ORDER BY order_id DESC LIMIT 1";
    $row = $GLOBALS['db']->getRow($sql);

    if (empty($row))
    {
        /* 如果获得是一个空数组，则返回默认值 */
        $row = array('shipping_id' => 0, 'pay_id' => 0);
    }

    return $row;
}

/**
 * 取得当前用户应该得到的红包总额
 */
function get_total_bonus()
{
    $day    = getdate();
    $today  = local_mktime(23, 59, 59, $day['mon'], $day['mday'], $day['year']);

    /* 按商品发的红包 */
    $sql = "SELECT SUM(c.goods_number * t.type_money)" .
            "FROM " . $GLOBALS['ecs']->table('cart') . " AS c, "
                    . $GLOBALS['ecs']->table('bonus_type') . " AS t, "
                    . $GLOBALS['ecs']->table('goods') . " AS g " .
            "WHERE c.session_id = '" . SESS_ID . "' " .
            "AND c.is_gift = 0 " .
            "AND c.goods_id = g.goods_id " .
            "AND g.bonus_type_id = t.type_id " .
            "AND t.send_type = '" . SEND_BY_GOODS . "' " .
            "AND t.send_start_date <= '$today' " .
            "AND t.send_end_date >= '$today' " .
            "AND c.rec_type = '" . CART_GENERAL_GOODS . "' and c.areaid = ".$_SESSION['area_rate_id']." and t.areaid like '%".$_SESSION['area_rate_id']."%'";
    $goods_total = floatval($GLOBALS['db']->getOne($sql));

    /* 按商品百分比发的红包 */
   $sql = "SELECT SUM(c.goods_number * p.price * t.type_money/100)" .
        "FROM " . $GLOBALS['ecs']->table('cart') . " AS c, "
        . $GLOBALS['ecs']->table('bonus_type') . " AS t, "
        . $GLOBALS['ecs']->table('price_area') . " AS p ," .
         $GLOBALS['ecs']->table('goods') . " AS g " .
        "WHERE c.session_id = '" . SESS_ID . "' " .
        "AND c.is_gift = 0 " .
        "AND c.goods_id = g.goods_id " .
        "AND g.bonus_type_id = t.type_id " .
        "AND t.send_type = '" . SEND_BY_GOODS_BAI . "' " .
        "AND t.send_start_date <= '$today' " .
        "AND t.send_end_date >= '$today' " .
        "AND p.price_type='shop_price' AND p.areaid = 0 and  c.areaid = p.areaid_rate  AND p.goods_id = c.goods_id ".
        
        "AND c.rec_type = '" . CART_GENERAL_GOODS . "' and c.areaid = ".$_SESSION['area_rate_id']." and t.areaid like '%".$_SESSION['area_rate_id']."%'";
    
    
    $goods_total_bai = floatval($GLOBALS['db']->getOne($sql));

    /* 取得购物车中非赠品总金额 */
    $sql = "SELECT SUM(goods_price * goods_number) " .
            "FROM " . $GLOBALS['ecs']->table('cart') .
            " WHERE session_id = '" . SESS_ID . "' " .
            " AND is_gift = 0 " .
            " AND rec_type = '" . CART_GENERAL_GOODS . "'  and areaid = ".$_SESSION['area_rate_id'];
    $amount = floatval($GLOBALS['db']->getOne($sql));

    /* 按订单发的红包 */
    $sql = "SELECT FLOOR('$amount' / min_amount) * type_money " .
            "FROM " . $GLOBALS['ecs']->table('bonus_type') .
            " WHERE send_type = '" . SEND_BY_ORDER . "' " .
            " AND send_start_date <= '$today' " .
            "AND send_end_date >= '$today' " .
            "AND min_amount > 0  and areaid like '%".$_SESSION['area_rate_id']."%'";
    $order_total = floatval($GLOBALS['db']->getOne($sql));

    return $goods_total + $order_total + $goods_total_bai;
}

/**
 * 处理红包（下订单时设为使用，取消（无效，退货）订单时设为未使用
 * @param   int     $bonus_id   红包编号
 * @param   int     $order_id   订单号
 * @param   int     $is_used    是否使用了
 */
function change_user_bonus($bonus_id, $order_id, $is_used = true)
{
    if ($is_used)
    {
        $sql = 'UPDATE ' . $GLOBALS['ecs']->table('user_bonus') . ' SET ' .
                'used_time = ' . gmtime() . ', ' .
                "order_id = '$order_id' " .
                "WHERE bonus_id = '$bonus_id'";
    }
    else
    {
        $sql = 'UPDATE ' . $GLOBALS['ecs']->table('user_bonus') . ' SET ' .
                'used_time = 0, ' .
                'order_id = 0 ' .
                "WHERE bonus_id = '$bonus_id'";
    }
    $GLOBALS['db']->query($sql);
}

/**
 * 获得订单信息
 *
 * @access  private
 * @return  array
 */
function flow_order_info()
{
    $order = isset($_SESSION['flow_order']) ? $_SESSION['flow_order'] : array();

    /* 初始化配送和支付方式 */
    if (!isset($order['shipping_id']) || !isset($order['pay_id']))
    {
        /* 如果还没有设置配送和支付 */
        if ($_SESSION['user_id'] > 0)
        {
            /* 用户已经登录了，则获得上次使用的配送和支付 */
            $arr = last_shipping_and_payment();

            if (!isset($order['shipping_id']))
            {
                $order['shipping_id'] = $arr['shipping_id'];
            }
            if (!isset($order['pay_id']))
            {
                $order['pay_id'] = $arr['pay_id'];
            }
        }
        else
        {
            if (!isset($order['shipping_id']))
            {
                $order['shipping_id'] = 0;
            }
            if (!isset($order['pay_id']))
            {
                $order['pay_id'] = 0;
            }
        }
    }

    if (!isset($order['pack_id']))
    {
        $order['pack_id'] = 0;  // 初始化包装
    }
    if (!isset($order['card_id']))
    {
        $order['card_id'] = 0;  // 初始化贺卡
    }
    if (!isset($order['bonus']))
    {
        $order['bonus'] = 0;    // 初始化红包
    }
    if (!isset($order['integral']))
    {
        $order['integral'] = 0; // 初始化积分
    }
    if (!isset($order['surplus']))
    {
        $order['surplus'] = 0;  // 初始化余额
    }

    /* 扩展信息 */
    if (isset($_SESSION['flow_type']) && intval($_SESSION['flow_type']) != CART_GENERAL_GOODS)
    {
        $order['extension_code'] = $_SESSION['extension_code'];
        $order['extension_id'] = $_SESSION['extension_id'];
    }
    
    return $order;
}

/**
 * 合并订单
 * @param   string  $from_order_sn  从订单号
 * @param   string  $to_order_sn    主订单号
 * @return  成功返回true，失败返回错误信息
 */
function merge_order($from_order_sn, $to_order_sn)
{
    /* 订单号不能为空 */
    if (trim($from_order_sn) == '' || trim($to_order_sn) == '')
    {
        return $GLOBALS['_LANG']['order_sn_not_null'];
    }

    /* 订单号不能相同 */
    if ($from_order_sn == $to_order_sn)
    {
        return $GLOBALS['_LANG']['two_order_sn_same'];
    }

    /* 取得订单信息 */
    $from_order = order_info(0, $from_order_sn);
    $to_order   = order_info(0, $to_order_sn);

    /* 检查订单是否存在 */
    if (!$from_order)
    {
        return sprintf($GLOBALS['_LANG']['order_not_exist'], $from_order_sn);
    }
    elseif (!$to_order)
    {
        return sprintf($GLOBALS['_LANG']['order_not_exist'], $to_order_sn);
    }

    /* 检查合并的订单是否为普通订单，非普通订单不允许合并 */
    if ($from_order['extension_code'] != '' || $to_order['extension_code'] != 0)
    {
        return $GLOBALS['_LANG']['merge_invalid_order'];
    }

    /* 检查订单状态是否是已确认或未确认、未付款、未发货 
    if ($from_order['order_status'] != OS_UNCONFIRMED && $from_order['order_status'] != OS_CONFIRMED)
    {
        return sprintf($GLOBALS['_LANG']['os_not_unconfirmed_or_confirmed'], $from_order_sn);
    }
    elseif ($from_order['pay_status'] != PS_UNPAYED)
    {
        return sprintf($GLOBALS['_LANG']['ps_not_unpayed'], $from_order_sn);
    }
    elseif ($from_order['shipping_status'] != SS_UNSHIPPED)
    {
        return sprintf($GLOBALS['_LANG']['ss_not_unshipped'], $from_order_sn);
    }

    if ($to_order['order_status'] != OS_UNCONFIRMED && $to_order['order_status'] != OS_CONFIRMED)
    {
        return sprintf($GLOBALS['_LANG']['os_not_unconfirmed_or_confirmed'], $to_order_sn);
    }
    elseif ($to_order['pay_status'] != PS_UNPAYED)
    {
        return sprintf($GLOBALS['_LANG']['ps_not_unpayed'], $to_order_sn);
    }
    elseif ($to_order['shipping_status'] != SS_UNSHIPPED)
    {
        return sprintf($GLOBALS['_LANG']['ss_not_unshipped'], $to_order_sn);
    }*/

    /* 检查订单用户是否相同 
    if ($from_order['user_id'] != $to_order['user_id'])
    {
        return $GLOBALS['_LANG']['order_user_not_same'];
    }*/

    /* 合并订单 */
    $order = $to_order;
    $order['order_id']  = '';
    $order['add_time']  = gmtime();

    // 合并商品总额
    $order['goods_amount'] += $from_order['goods_amount'];

    // 合并折扣
    $order['discount'] += $from_order['discount'];

    if ($order['shipping_id'] > 0)
    {
        // 重新计算配送费用
        $weight_price       = order_weight_price($to_order['order_id']);
        $from_weight_price  = order_weight_price($from_order['order_id']);
        $weight_price['weight'] += $from_weight_price['weight'];
        $weight_price['amount'] += $from_weight_price['amount'];
        $weight_price['number'] += $from_weight_price['number'];

        $region_id_list = array($order['country'], $order['province'], $order['city'], $order['district']);
        $shipping_area = shipping_area_info($order['shipping_id'], $region_id_list);
		if(isset($shipping_area['shipping_code'])&&isset($shipping_area['configure']))
		{
        $order['shipping_fee'] = shipping_fee($shipping_area['shipping_code'],
            unserialize($shipping_area['configure']), $weight_price['weight'], $weight_price['amount'], $weight_price['number']);
		}else
		{
			$order['shipping_fee'] = 0;
		}
        // 如果保价了，重新计算保价费
        if ($order['insure_fee'] > 0)
        {
            $order['insure_fee'] = shipping_insure_fee($shipping_area['shipping_code'], $order['goods_amount'], $shipping_area['insure']);
        }
    }

    // 重新计算包装费、贺卡费
    if ($order['pack_id'] > 0)
    {
        $pack = pack_info($order['pack_id']);
        $order['pack_fee'] = $pack['free_money'] > $order['goods_amount'] ? $pack['pack_fee'] : 0;
    }
    if ($order['card_id'] > 0)
    {
        $card = card_info($order['card_id']);
        $order['card_fee'] = $card['free_money'] > $order['goods_amount'] ? $card['card_fee'] : 0;
    }

    // 红包不变，合并积分、余额、已付款金额
    $order['integral']      += $from_order['integral'];
    $order['integral_money'] = value_of_integral($order['integral']);
    $order['surplus']       += $from_order['surplus'];
    $order['money_paid']    += $from_order['money_paid'];

    // 计算应付款金额（不包括支付费用）
    $order['order_amount'] = $order['goods_amount'] - $order['discount']
                           + $order['shipping_fee']
                           + $order['insure_fee']
                           + $order['pack_fee']
                           + $order['card_fee']
                           - $order['bonus']
                           - $order['integral_money']
                           - $order['surplus']
                           - $order['money_paid'];

    // 重新计算支付费
    if ($order['pay_id'] > 0)
    {
        // 货到付款手续费
        $cod_fee          = $shipping_area ? $shipping_area['pay_fee'] : 0;
        $order['pay_fee'] = pay_fee($order['pay_id'], $order['order_amount'], $cod_fee);

        // 应付款金额加上支付费
        $order['order_amount'] += $order['pay_fee'];
		if($order['order_amount']>0)
		{
			$order['pay_status'] = 0;
		}
    }

    /* 插入订单表 */
    do
    {
        $order['order_sn'] = get_order_sn();
        if ($GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('order_info'), addslashes_deep($order), 'INSERT'))
        {
            break;
        }
        else
        {
            if ($GLOBALS['db']->errno() != 1062)
            {
                die($GLOBALS['db']->errorMsg());
            }
        }
    }
    while (true); // 防止订单号重复

    /* 订单号 */
    $order_id = $GLOBALS['db']->insert_id();

    /* 更新订单商品 */
    $sql = 'UPDATE ' . $GLOBALS['ecs']->table('order_goods') .
            " SET order_id = '$order_id' " .
            "WHERE order_id " . db_create_in(array($from_order['order_id'], $to_order['order_id']));
    $GLOBALS['db']->query($sql);

    include_once(ROOT_PATH . 'includes/lib_clips.php');
    /* 插入支付日志 */
    insert_pay_log($order_id, $order['order_amount'], PAY_ORDER);

    /* 删除原订单 */
    $sql = 'DELETE FROM ' . $GLOBALS['ecs']->table('order_info') .
            " WHERE order_id " . db_create_in(array($from_order['order_id'], $to_order['order_id']));
   // $GLOBALS['db']->query($sql);

    /* 删除原订单支付日志 */
    $sql = 'DELETE FROM ' . $GLOBALS['ecs']->table('pay_log') .
            " WHERE order_id " . db_create_in(array($from_order['order_id'], $to_order['order_id']));
  // $GLOBALS['db']->query($sql);

  //把所有订单取消，增加订单合并日志
  /* 更新订单商品 */
    $sql = 'UPDATE ' . $GLOBALS['ecs']->table('order_info') .
            " SET order_status = 3,pay_status=0 " .
            "WHERE order_id " . db_create_in(array($from_order['order_id'], $to_order['order_id']));
    $GLOBALS['db']->query($sql);
    order_action($to_order['order_sn'], 3, $to_order['shipping_status'], $to_order['pay_status'], '為主訂單合併訂單：'.$from_order['order_sn'].'新訂單號為：'.$order['order_sn']);
    order_action($from_order['order_sn'], 3, $from_order['shipping_status'], $from_order['pay_status'], '為從訂單合併訂單：主訂單為：'.$to_order['order_sn'].'新訂單號為：'.$order['order_sn']);
    order_action($order['order_sn'], $order['order_status'], $order['shipping_status'], $order['pay_status'], '該訂單為合併訂單：主訂單為：'.$to_order['order_sn'].'從訂單號為：'.$from_order['order_sn']);
  //把所有订单取消，增加订单合并日志
    /* 返还 from_order 的红包，因为只使用 to_order 的红包 */
    if ($from_order['bonus_id'] > 0)
    {
        unuse_bonus($from_order['bonus_id']);
    }

    /* 返回成功 */
    return $order['order_sn'];
}

/**
 * 查询配送区域属于哪个办事处管辖
 * @param   array   $regions    配送区域（1、2、3、4级按顺序）
 * @return  int     办事处id，可能为0
 */
function get_agency_by_regions($regions)
{
    if (!is_array($regions) || empty($regions))
    {
        return 0;
    }

    $arr = array();
    $sql = "SELECT region_id, agency_id " .
            "FROM " . $GLOBALS['ecs']->table('region') .
            " WHERE region_id " . db_create_in($regions) .
            " AND region_id > 0 AND agency_id > 0";
    $res = $GLOBALS['db']->query($sql);
    while ($row = $GLOBALS['db']->fetchRow($res))
    {
        $arr[$row['region_id']] = $row['agency_id'];
    }
    if (empty($arr))
    {
        return 0;
    }

    $agency_id = 0;
    for ($i = count($regions) - 1; $i >= 0; $i--)
    {
        if (isset($arr[$regions[$i]]))
        {
            return $arr[$regions[$i]];
        }
    }
}

/**
 * 获取配送插件的实例
 * @param   int   $shipping_id    配送插件ID
 * @return  object     配送插件对象实例
 */
function &get_shipping_object($shipping_id)
{
    $shipping  = shipping_info($shipping_id);
    if (!$shipping)
    {
        $object = new stdClass();
        return $object;
    }

    $file_path = ROOT_PATH.'includes/modules/shipping/' . $shipping['shipping_code'] . '.php';

    include_once($file_path);

    $object = new $shipping['shipping_code'];
    return $object;
}

/**
 * 改变订单中商品库存
 * @param   int     $order_id   订单号
 * @param   bool    $is_dec     是否减少库存
 * @param   bool    $storage     减库存的时机，1，下订单时；0，发货时；
 */
function change_order_goods_storage($order_id, $is_dec = true, $storage = 0, $order_sn = 0)
{
    /* 查询订单商品信息 */
    switch ($storage)
    {
        case 0 :
            $sql = "SELECT goods_id, SUM(send_number) AS num, MAX(extension_code) AS extension_code, product_id FROM " . $GLOBALS['ecs']->table('order_goods') .
                    " WHERE order_id = '$order_id' AND is_real = 1 GROUP BY goods_id, product_id";
        break;

        case 1 :
            $sql = "SELECT goods_id, SUM(goods_number) AS num, MAX(extension_code) AS extension_code, product_id FROM " . $GLOBALS['ecs']->table('order_goods') .
                    " WHERE order_id = '$order_id' AND is_real = 1 GROUP BY goods_id, product_id";
        break;
    }
    
    $res = $GLOBALS['db']->query($sql);
    while ($row = $GLOBALS['db']->fetchRow($res))
    {
        $sql="select xianhuo, areaid from ".$GLOBALS['ecs']->table('order_info')." where order_id = ".$order_id;
        foreach($GLOBALS['db']->getAll($sql) as $v){
            if(!$v['xianhuo']){
                if(!$row['product_id']){
                    $sql="select product_id from ".$GLOBALS['ecs']->table('products'). " where goods_id =".$row['goods_id']." and areaid = ".$v['areaid'];
                    $row['product_id']=$GLOBALS['db']->getOne($sql);
                }else{
                    $sql="select product_sn from ".$GLOBALS['ecs']->table('products'). " where product_id =".$row['product_id'];
                    $sn=$GLOBALS['db']->getOne($sql);
                    $sqls="select product_id from ".$GLOBALS['ecs']->table('products'). " where product_sn = '".$sn."' and areaid = ".$v['areaid'];
                    $row['product_id']=$GLOBALS['db']->getOne($sqls);
                }
            }else{
                if(!$row['product_id']){
                    $sql="select product_id from ".$GLOBALS['ecs']->table('products'). " where goods_id =".$row['goods_id']." and areaid = 0";
                    $row['product_id']=$GLOBALS['db']->getOne($sql);
                }else{
                    $sql="select product_sn from ".$GLOBALS['ecs']->table('products'). " where product_id =".$row['product_id'];
                    $sn=$GLOBALS['db']->getOne($sql);
                    $sqls="select product_id from ".$GLOBALS['ecs']->table('products'). " where product_sn = '".$sn."' and areaid = 0";
                    $row['product_id']=$GLOBALS['db']->getOne($sqls);
                }
            }
        }
        if ($row['extension_code'] != "package_buy")
        {
            if ($is_dec)
            {
                change_goods_storage($row['goods_id'], $row['product_id'], - $row['num'], $order_sn);
            }
            else
            {
                change_goods_storage($row['goods_id'], $row['product_id'], $row['num'], $order_sn);
            }
            $GLOBALS['db']->query($sql);
        }
        else
        {
            $sql = "SELECT goods_id, goods_number" .
                   " FROM " . $GLOBALS['ecs']->table('package_goods') .
                   " WHERE package_id = '" . $row['goods_id'] . "'";
            $res_goods = $GLOBALS['db']->query($sql);
            while ($row_goods = $GLOBALS['db']->fetchRow($res_goods))
            {
                $sql = "SELECT is_real" .
                   " FROM " . $GLOBALS['ecs']->table('goods') .
                   " WHERE goods_id = '" . $row_goods['goods_id'] . "'";
                $real_goods = $GLOBALS['db']->query($sql);
                $is_goods = $GLOBALS['db']->fetchRow($real_goods);

                if ($is_dec)
                {
                    change_goods_storage($row_goods['goods_id'], $row['product_id'], - ($row['num'] * $row_goods['goods_number']), $order_sn);
                }
                elseif ($is_goods['is_real'])
                {
                    change_goods_storage($row_goods['goods_id'], $row['product_id'], ($row['num'] * $row_goods['goods_number']), $order_sn);
                }
            }
        }
    }

}
/**
 * 改变订单中商品库存
 * @param   int     $order_id   订单号
 * @param   bool    $is_dec     是否减少库存
 * @param   bool    $storage     减库存的时机，1，下订单时；0，发货时；
 */
function change_order_goods_storage1($areaid,$order_id, $is_dec = true, $storage = 0, $order_sn = 0)
{
	/* 查询订单商品信息 */
	switch ($storage)
	{
		case 0 :
			$sql = "SELECT goods_id, SUM(send_number) AS num, MAX(extension_code) AS extension_code, product_id FROM " . $GLOBALS['ecs']->table('order_goods') .
			" WHERE order_id = '$order_id' AND is_real = 1 GROUP BY goods_id, product_id";
			break;

		case 1 :
			$sql = "SELECT goods_id, SUM(goods_number) AS num, MAX(extension_code) AS extension_code, product_id FROM " . $GLOBALS['ecs']->table('order_goods') .
			" WHERE order_id = '$order_id' AND is_real = 1 GROUP BY goods_id, product_id";
			break;
	}

	$res = $GLOBALS['db']->query($sql);
	while ($row = $GLOBALS['db']->fetchRow($res))
	{
		$sql="select xianhuo, areaid from ".$GLOBALS['ecs']->table('order_info')." where order_id = ".$order_id;
		foreach($GLOBALS['db']->getAll($sql) as $v){
			if(!$v['xianhuo']){
				if(!$row['product_id']){
					$sql="select product_id from ".$GLOBALS['ecs']->table('products'). " where goods_id =".$row['goods_id']." and areaid = ".$areaid;
					$row['product_id']=$GLOBALS['db']->getOne($sql);
				}else{
					$sql="select product_sn from ".$GLOBALS['ecs']->table('products'). " where product_id =".$row['product_id'];
					$sn=$GLOBALS['db']->getOne($sql);
					$sqls="select product_id from ".$GLOBALS['ecs']->table('products'). " where product_sn = '".$sn."' and areaid = ".$areaid;
					$row['product_id']=$GLOBALS['db']->getOne($sqls);
				}
			}else{
				if(!$row['product_id']){
					$sql="select product_id from ".$GLOBALS['ecs']->table('products'). " where goods_id =".$row['goods_id']." and areaid = 0";
					$row['product_id']=$GLOBALS['db']->getOne($sql);
				}else{
					$sql="select product_sn from ".$GLOBALS['ecs']->table('products'). " where product_id =".$row['product_id'];
					$sn=$GLOBALS['db']->getOne($sql);
					$sqls="select product_id from ".$GLOBALS['ecs']->table('products'). " where product_sn = '".$sn."' and areaid = 0";
					$row['product_id']=$GLOBALS['db']->getOne($sqls);
				}
			}
		}
		if ($row['extension_code'] != "package_buy")
		{
			if ($is_dec)
			{
				change_goods_storage($row['goods_id'], $row['product_id'], - $row['num'], $order_sn);
			}
			else
			{
				change_goods_storage($row['goods_id'], $row['product_id'], $row['num'], $order_sn);
			}
			$GLOBALS['db']->query($sql);
		}
		else
		{
			$sql = "SELECT goods_id, goods_number" .
					" FROM " . $GLOBALS['ecs']->table('package_goods') .
					" WHERE package_id = '" . $row['goods_id'] . "'";
			$res_goods = $GLOBALS['db']->query($sql);
			while ($row_goods = $GLOBALS['db']->fetchRow($res_goods))
			{
				$sql = "SELECT is_real" .
						" FROM " . $GLOBALS['ecs']->table('goods') .
						" WHERE goods_id = '" . $row_goods['goods_id'] . "'";
				$real_goods = $GLOBALS['db']->query($sql);
				$is_goods = $GLOBALS['db']->fetchRow($real_goods);

				if ($is_dec)
				{
					change_goods_storage($row_goods['goods_id'], $row['product_id'], - ($row['num'] * $row_goods['goods_number']), $order_sn);
				}
				elseif ($is_goods['is_real'])
				{
					change_goods_storage($row_goods['goods_id'], $row['product_id'], ($row['num'] * $row_goods['goods_number']), $order_sn);
				}
			}
		}
	}

}
/**
 * 商品库存增与减 货品库存增与减
 *
 * @param   int    $good_id         商品ID
 * @param   int    $product_id      货品ID
 * @param   int    $number          增减数量，默认0；
 * @param   int    $order_sn        订单编号
 * @return  bool               true，成功；false，失败；
 */
function change_goods_storage($good_id, $product_id, $number = 0, $order_sn = 0)
{
    if ($number == 0)
    {
        return true; // 值为0即不做、增减操作，返回true
    }

    if (empty($good_id) || empty($number))
    {
        return false;
    }

    $number = ($number > 0) ? '+ ' . $number : $number;

    /* 处理货品库存 */
    $products_query = true;
    $products_query_areaid = true;
    if (!empty($product_id))
    {
        $sql = "UPDATE " . $GLOBALS['ecs']->table('products') ."
                SET product_number = product_number $number
                WHERE goods_id = '$good_id'
                AND product_id = '$product_id'
                LIMIT 1";
        $products_query = $GLOBALS['db']->query($sql);
        $sql = " SELECT product_sn FROM ". $GLOBALS['ecs']->table('products') ." WHERE product_id = '$product_id' ";
        $product_sn = $GLOBALS['db']->getOne($sql);
        $sql = "UPDATE " . $GLOBALS['ecs']->table('products') ."
        SET product_number = product_number $number
        WHERE goods_id = '$good_id'
        AND product_sn = '$product_sn'
        AND areaid=0
        LIMIT 1";
        $products_query_areaid = $GLOBALS['db']->query($sql);//更新总库存的数量
    }

    /* 处理商品库存 */
    $sql = "UPDATE " . $GLOBALS['ecs']->table('goods') ."
            SET goods_number = goods_number $number
            WHERE goods_id = '$good_id'
            LIMIT 1";
    $query = $GLOBALS['db']->query($sql);
    
    /* 处理商品库存 */
    if($order_sn !== 0){
        $sql = "UPDATE " . $GLOBALS['ecs']->table('ygoods_log') ."
                SET cancel = 1
                WHERE yindent_sn = '$order_sn' ";
        $query2 = $GLOBALS['db']->query($sql);
    }
    online_goods($good_id);
    if ($query && $products_query && $products_query_areaid)
    {
        return true;
    }
    else
    {
        return false;
    }
}

/**
 * 取得支付方式id列表
 * @param   bool    $is_cod 是否货到付款
 * @return  array
 */
function payment_id_list($is_cod)
{
    $sql = "SELECT pay_id FROM " . $GLOBALS['ecs']->table('payment');
    if ($is_cod)
    {
        $sql .= " WHERE is_cod = 1";
    }
    else
    {
        $sql .= " WHERE is_cod = 0";
    }

    return $GLOBALS['db']->getCol($sql);
}

/**
 * 生成查询订单的sql
 * @param   string  $type   类型
 * @param   string  $alias  order表的别名（包括.例如 o.）
 * @return  string
 */
function order_query_sql($type = 'finished', $alias = '')
{
    /* 已完成订单 */
    if ($type == 'finished')
    {
        return " AND {$alias}order_status " . db_create_in(array(OS_CONFIRMED, OS_SPLITED)) .
               " AND {$alias}shipping_status " . db_create_in(array(SS_SHIPPED, SS_RECEIVED,SS_ST)) .
               " AND {$alias}pay_status " . db_create_in(array(PS_PAYED, PS_PAYING)) . " ";
    }
    /* 待发货订单 */
    elseif ($type == 'await_ship')
    {
        return " AND   {$alias}order_status " .
                 db_create_in(array(OS_CONFIRMED, OS_SPLITED, OS_SPLITING_PART)) .
               " AND   {$alias}shipping_status " .
                 db_create_in(array(SS_UNSHIPPED, SS_PREPARING, SS_SHIPPED_ING)) .
               " AND ( {$alias}pay_status " . db_create_in(array(PS_PAYED, PS_PAYING)) . " OR {$alias}pay_id " . db_create_in(payment_id_list(true)) . ") ";
    }
    /* 待付款订单 */
    elseif ($type == 'await_pay')
    {
        return " AND   {$alias}order_status " . db_create_in(array(OS_CONFIRMED, OS_SPLITED)) .
               " AND   {$alias}pay_status = '" . PS_UNPAYED . "'" .
               " AND ( {$alias}shipping_status " . db_create_in(array(SS_SHIPPED, SS_RECEIVED)) . " OR {$alias}pay_id " . db_create_in(payment_id_list(false)) . ") ";
    }
    /* 待付款订单 long */
    elseif ($type == 'await_pay_long')
    {
        return " AND   {$alias}order_status " . db_create_in(array(OS_UNCONFIRMED, OS_CONFIRMED, OS_SPLITED)) .
        " AND   {$alias}pay_status = '" . PS_UNPAYED . "'" .
        " AND ( {$alias}shipping_status " . db_create_in(array(SS_SHIPPED, SS_RECEIVED)) . " OR {$alias}pay_id " . db_create_in(payment_id_list(false)) . ") ";
    }
    /* 未确认订单 */
    elseif ($type == 'unconfirmed')
    {
        return " AND {$alias}order_status = '" . OS_UNCONFIRMED . "' ";
    }
    /* 未处理订单：用户可操作 */
    elseif ($type == 'unprocessed')
    {
        return " AND {$alias}order_status " . db_create_in(array(OS_UNCONFIRMED, OS_CONFIRMED)) .
               " AND {$alias}shipping_status = '" . SS_UNSHIPPED . "'" .
               " AND {$alias}pay_status = '" . PS_UNPAYED . "' ";
    }
    /* 未付款未发货订单：管理员可操作 */
    elseif ($type == 'unpay_unship')
    {
        return " AND {$alias}order_status " . db_create_in(array(OS_UNCONFIRMED, OS_CONFIRMED)) .
               " AND {$alias}shipping_status " . db_create_in(array(SS_UNSHIPPED, SS_PREPARING)) .
               " AND {$alias}pay_status = '" . PS_UNPAYED . "' ";
    }
    /* 已发货订单：不论是否付款 */
    elseif ($type == 'shipped')
    {
        return " AND {$alias}order_status " . db_create_in(array(OS_CONFIRMED, OS_SPLITED)) .
               " AND {$alias}shipping_status " . db_create_in(array(SS_SHIPPED, SS_RECEIVED)) . " ";
    }
    /*  待收货订单：不论是否付款 long */
    elseif ($type == 'await_shipped')
    {
        return " AND {$alias}order_status " . db_create_in(array(OS_CONFIRMED, OS_SPLITED)) .
        " AND {$alias}shipping_status = '".SS_SHIPPED."' " ;
    }
    else
    {
        die('函数 order_query_sql 参数错误');
    }
}

/**
 * 生成查询订单总金额的字段
 * @param   string  $alias  order表的别名（包括.例如 o.）
 * @return  string
 */
function order_amount_field($alias = '')
{
    return "   {$alias}goods_amount + {$alias}tax + {$alias}shipping_fee" .
           " + {$alias}insure_fee + {$alias}pay_fee + {$alias}pack_fee" .
           " + {$alias}card_fee ";
}

/**
 * 生成计算应付款金额的字段
 * @param   string  $alias  order表的别名（包括.例如 o.）
 * @return  string
 */
function order_due_field($alias = '')
{
    return order_amount_field($alias) .
            " - {$alias}money_paid - {$alias}surplus - {$alias}integral_money" .
            " - {$alias}bonus - {$alias}discount ";
}

/**
 * 计算折扣：根据购物车和优惠活动
 * @return  float   折扣
 */
function compute_discount($p=1)
{
    /* 查询优惠活动 */
    $now = gmtime();
    $user_rank = ',' . $_SESSION['user_rank'] . ',';
    $sql = "SELECT f.act_range,f.buy,f.act_range_ext,f.act_type,f.act_name,f.vip_zsz,f.act_type_ext,p.*" .
            "FROM " . $GLOBALS['ecs']->table('favourable_activity') ." as f ,".$GLOBALS['ecs']->table('price_area')." as p ".
            " WHERE f.start_time <= '$now'" .
            " AND f.end_time >= '$now'" .
            " AND CONCAT(',', f.user_rank, ',') LIKE '%" . $user_rank . "%'" .
            " AND f.act_type " . db_create_in(array(FAT_DISCOUNT, FAT_PRICE)).
            " and f.act_id = p.hd_id and  f.is_online<>1 and p.price_type='favourable_price'  and p.areaid = 0 and p.areaid_rate = ".$_SESSION['area_rate_id'].
    		" order by f.sort_order desc ";
    $favourable_list = $GLOBALS['db']->getAll($sql);

    $sql = "UPDATE " . $GLOBALS['ecs']->table('cart') . " SET  m_pd='',zk_shop_price=0,zk_type=0 where   session_id='" . SESS_ID . "'";
    $GLOBALS['db']->query($sql);//每次计算折扣。先把购物车里参与满减的商品还原
    if (!$favourable_list)
    {
        return 0;
    }
   
    /* 查询购物车商品 */
    $sql = "SELECT c.rec_id,c.yuan_shop_price,c.goods_id, c.yuan_shop_price * (c.goods_number-c.song_num) AS subtotal,c.goods_price * (c.goods_number-c.song_num) AS vipsubtotal, g.cat_id, g.brand_id " .
            "FROM " . $GLOBALS['ecs']->table('cart') . " AS c, " . $GLOBALS['ecs']->table('goods') . " AS g " .
            "WHERE c.goods_id = g.goods_id " .
            "AND c.session_id = '" . SESS_ID . "' " .
            "AND c.parent_id = 0 " .
            "AND c.order_c = 0 ".
            " and c.zk_type=0 ".
            "AND c.is_gift = 0 " .
            "AND c.carta_id = 0 ".
            "AND c.zengsong = 0 " .//过滤已参与买几活动的商品2016.9.23
            "AND c.extension_code not like '%package_buy%' " .//过滤已参与买几活动的商品2016.9.23
            "AND rec_type = '" . CART_GENERAL_GOODS . "'";
   
    $goods_list = $GLOBALS['db']->getAll($sql);
   
    if (!$goods_list)
    {
        return 0;
    }

    /* 初始化折扣 */
    $discount = 0;
    $favourable_name = array();

    /* 循环计算每个优惠活动的折扣 */
    foreach ($favourable_list as $favourable)
    {
        $total_amount = 0;
        $total_amount1 = 0;
        if ($favourable['act_range'] == FAR_ALL)
        {
            foreach ($goods_list as $goods)
            {
            	if(isset($_SESSION['user_rank'])&&$_SESSION['user_rank']==1&&$favourable['vip_zsz']==1)
            	{
            		$total_amount += $goods['vipsubtotal'];
            	}else 
            	{
            		$total_amount += $goods['subtotal'];
            	}
            	$total_amount1 += $goods['subtotal'];
                
            }
        }
        elseif ($favourable['act_range'] == 10)
        {
            /* 找出分类id的子分类id */
            $id_list = array();
            $raw_id_list = explode(',', $favourable['act_range_ext']);
            foreach ($raw_id_list as $id)
            {
                $id_list = array_merge($id_list, array_keys(cat_list($id, 0, false)));
            }
            $ids = join(',', array_unique($id_list));

            foreach ($goods_list as $goods)
            {
                if (strpos(',' . $ids . ',', ',' . $goods['cat_id'] . ',') !== false)
                {
	                if(isset($_SESSION['user_rank'])&&$_SESSION['user_rank']==1&&$favourable['vip_zsz']==1)
	            	{
	            		$total_amount += $goods['vipsubtotal'];
	            	}else 
	            	{
	            		$total_amount += $goods['subtotal'];
	            	}
	            	$total_amount1 += $goods['subtotal'];
                }
            }
        }
        elseif ($favourable['act_range'] == 10)//FAR_BRAND
        {
            foreach ($goods_list as $goods)
            {
                if (strpos(',' . $favourable['act_range_ext'] . ',', ',' . $goods['brand_id'] . ',') !== false)
                {
	                if(isset($_SESSION['user_rank'])&&$_SESSION['user_rank']==1&&$favourable['vip_zsz']==1)
	            	{
	            		$total_amount += $goods['vipsubtotal'];
	            	}else 
	            	{
	            		$total_amount += $goods['subtotal'];
	            	}
	            	$total_amount1 += $goods['subtotal'];
                }
            }
        }
        
        elseif ($favourable['act_range'] == FAR_GOODS||$favourable['act_range'] == FAR_BRAND || $favourable['act_range'] == FAR_CATEGORY)
        {
            foreach ($goods_list as $goods)
            {
                if (strpos(',' . $favourable['act_range_ext'] . ',', ',' . $goods['goods_id'] . ',') !== false)
                {
	                if(isset($_SESSION['user_rank'])&&$_SESSION['user_rank']==1&&$favourable['vip_zsz']==1)
	            	{
	            		$total_amount += $goods['vipsubtotal'];
	            	}else 
	            	{
	            		$total_amount += $goods['subtotal'];
	            	}
	            	$total_amount1 += $goods['subtotal'];
                }
            }
        }
        else
        {
            continue;
        }
		
        $buy = unserialize($favourable['buy']);//多个价格，多个满减或折扣
        
        $big_total = 0;
        $you_total = 0;
        foreach ($buy as $key=>$value)
        {
        	if($total_amount1>=$key)//计算符合最大的折扣或满减优惠
        	{
        		$big_total = $key;
        		$you_total = $value;
        	}
        }
      
        /* 如果金额满足条件，累计折扣 */
        if ($total_amount > 0 && $total_amount1 >= $big_total && ($total_amount1 <= $favourable['max_amount'] || $favourable['max_amount'] == 0)&&$big_total>0)
        {
        	
        	
            if ($favourable['act_type'] == FAT_DISCOUNT)//满减折扣
            {
                $discount += $total_amount * (1 - $you_total / 100);

                $favourable_name[] = $favourable['act_name'];
               
            }
            elseif ($favourable['act_type'] == FAT_PRICE)//满减优惠
            {
            	
            	
                $discount += $you_total;
                $favourable_name[] = $favourable['act_name'];
            }
           
            if($p==2)
            {
            	if ($favourable['act_type'] == FAT_DISCOUNT)
            	{
            		foreach ($goods_list as $ky=>$vy)
            		{
            			if (strpos(',' . $favourable['act_range_ext'] . ',', ',' . $vy['goods_id'] . ',') !== false)//判断是否参与活动
            			{
            			$zk_shop_price = $vy['yuan_shop_price'] - ($vy['yuan_shop_price']*(1 - $you_total / 100));//计算订单满折扣单品商品的价格
            			$sql = "UPDATE " . $GLOBALS['ecs']->table('cart') . " SET  m_pd ='".$favourable['act_name']."' , zk_type=2,zk_shop_price=".$zk_shop_price.
            					"  WHERE rec_id =".$vy['rec_id'];
            			
            			$GLOBALS['db']->query($sql);
            			unset($goods_list[$ky]);
            			}
            		}
            	}elseif ($favourable['act_type'] == FAT_PRICE)
	            {
	            	$goods_total = 0;
	            	foreach ($goods_list as $ky=>$vy)
	            	{
	            		if (strpos(',' . $favourable['act_range_ext'] . ',', ',' . $vy['goods_id'] . ',') !== false)//判断是否参与活动
	            		{
	            			$goods_total+=$vy['vipsubtotal'];
	            		}
	            	}
	            	foreach ($goods_list as $ky=>$vy)
	            	{
	            		if (strpos(',' . $favourable['act_range_ext'] . ',', ',' . $vy['goods_id'] . ',') !== false)//判断是否参与活动
	            		{
	            		$zk_shop_price = $vy['yuan_shop_price']*(1-($you_total /$goods_total) );//计算拿订单满减，重新算优惠后单件商品的折扣
	            		$sql = "UPDATE " . $GLOBALS['ecs']->table('cart') . " SET  m_pd ='".$favourable['act_name']."' , zk_type=2 ,zk_shop_price=".$zk_shop_price.
	            				" WHERE rec_id =".$vy['rec_id'];
	            		
	            		$GLOBALS['db']->query($sql);
	            		unset($goods_list[$ky]);
	            		}
	            	}	
	            }
            }
        }
        
    }
   	$discount =  ceil($discount);
   
    return array('discount' => $discount, 'name' => $favourable_name);
}

/**
 * 取得购物车该赠送的积分数
 * @return  int     积分数
 */
function get_give_integral($rate_id = 0,$area_id = 0)
{
    if(!empty($_SESSION['area_rate_id'])){
        $rate_id = $_SESSION['area_rate_id'];
    }
        /*$sql = "SELECT SUM(c.goods_number * IF(g.give_integral > -1, g.give_integral, c.goods_price))" .
                "FROM " . $GLOBALS['ecs']->table('cart') . " AS c, " .
                          $GLOBALS['ecs']->table('goods') . " AS g " .
                "WHERE c.goods_id = g.goods_id " .
                "AND c.session_id = '" . SESS_ID . "' " .
                "AND c.goods_id > 0 " .
                "AND c.parent_id = 0 " .
                "AND c.rec_type = 0 " .
                "AND c.is_gift = 0";*/
    $sql = "SELECT SUM(c.goods_number * IF(g.price > -1, g.price, c.goods_price))" .
        "FROM " . $GLOBALS['ecs']->table('cart') . " AS c, " .
        $GLOBALS['ecs']->table('price_area') . " AS g " .
        "WHERE c.goods_id = g.goods_id " .
        "AND c.session_id = '" . SESS_ID . "' " .
        "AND c.goods_id > 0 and g.areaid_rate = " .$rate_id.
        " AND c.parent_id = 0 AND g.areaid = $area_id and g.price_type = 'give_integral' " .
        "AND c.rec_type = 0 and c.areaid = " .$rate_id.
        " AND c.is_gift = 0";

        return intval($GLOBALS['db']->getOne($sql));
}

/**
 * 取得某订单应该赠送的积分数
 * @param   array   $order  订单
 * @return  int     积分数
 */
function integral_to_give_bak($order)
{
    /* 判断是否团购 */
    if ($order['extension_code'] == 'group_buy')
    {
        include_once(ROOT_PATH . 'includes/lib_goods.php');
        $group_buy = group_buy_info(intval($order['extension_id']));

        return array('custom_points' => $group_buy['gift_integral'], 'rank_points' => $order['goods_amount']);
    }
    else
    {
        $sql = "SELECT SUM(og.goods_number * IF(g.give_integral > -1, g.give_integral, og.goods_price)) AS custom_points, SUM(og.goods_number * IF(g.rank_integral > -1, g.rank_integral, og.goods_price)) AS rank_points " .
                "FROM " . $GLOBALS['ecs']->table('order_goods') . " AS og, " .
                          $GLOBALS['ecs']->table('goods') . " AS g " .
                "WHERE og.goods_id = g.goods_id " .
                "AND og.order_id = '$order[order_id]' " .
                "AND og.goods_id > 0 " .
                "AND og.parent_id = 0 " .
                "AND og.is_gift = 0 AND og.extension_code != 'package_buy'";

        return $GLOBALS['db']->getRow($sql);
    }
}
/**
 * 取得某订单应该赠送的积分数（适配ecs_price_area地区积分表）
 * @param   array   $order  订单
 * @return  array   积分数（custom_points:消费积分, rank_points:等级积分）
 */
function integral_to_give($order)
{
    /* 判断是否团购 */
    if ($order['extension_code'] == 'group_buy')
    {
        include_once(ROOT_PATH . 'includes/lib_goods.php');
        $group_buy = group_buy_info(intval($order['extension_id']));
        return array(
            'custom_points' => $group_buy['gift_integral'],
            'rank_points'   => $order['goods_amount']
        );
    }
    else
    {
        // 先获取当前订单地区（从订单/会话取）
        $area_rate_id = isset($_SESSION['area_rate_id']) ? intval($_SESSION['area_rate_id']) : 4;

        $sql = "SELECT 
                    og.goods_id,
                    og.product_id,
                    og.goods_number,
                    og.goods_price
                FROM " . $GLOBALS['ecs']->table('order_goods') . " AS og
                WHERE og.order_id = '" . $order['order_id'] . "' 
                  AND og.goods_id > 0 
                  AND og.parent_id = 0 
                  AND og.is_gift = 0 
                  AND og.extension_code != 'package_buy'";

        $order_goods = $GLOBALS['db']->getAll($sql);

        $custom_points = 0; // 消费积分（pay_points）
        $rank_points   = 0; // 等级积分

        foreach ($order_goods as $row)
        {
            $goods_id     = $row['goods_id'];
            $product_id    = $row['product_id'];
            $goods_number = $row['goods_number'];
            $goods_price  = $row['goods_price'];

            // 1. 获取当前商品【消费积分】give_integral
            $give_integral = get_price_area(
                $goods_id,
                $product_id,
                'give_integral',
                0,
                0,
                $area_rate_id
            );
            // 如果price_area没配置， fallback到商品价格（兼容旧逻辑）
            if ($give_integral === null || $give_integral === false || $give_integral == '')
            {
                $give_integral = $goods_price;
            }

            // 2. 获取当前商品【等级积分】rank_integral（假设price_type='rank_integral'）
            $rank_integral = get_price_area(
                $goods_id,
                $product_id,
                'rank_integral',
                0,
                0,
                $area_rate_id
            );
            if ($rank_integral === null || $rank_integral === false || $rank_integral == '')
            {
                $rank_integral = $goods_price;
            }

            // 累加：数量 × 单商品积分
            $custom_points += $goods_number * $give_integral;
            $rank_points   += $goods_number * $rank_integral;
        }

        return array(
            'custom_points' => intval($custom_points),
            'rank_points'   => intval($rank_points)
        );
    }
}
/**
 * 发红包：发货时发红包
 * @param   int     $order_id   订单号
 * @return  bool
 */
function send_order_bonus($order_id)
{
    /* 取得订单应该发放的红包 */
    $bonus_list = order_bonus($order_id);

    /* 如果有红包，统计并发送 */
    if ($bonus_list)
    {
        /* 用户信息 */
        $sql = "SELECT u.user_id, u.user_name, u.email " .
                "FROM " . $GLOBALS['ecs']->table('order_info') . " AS o, " .
                          $GLOBALS['ecs']->table('users') . " AS u " .
                "WHERE o.order_id = '$order_id' " .
                "AND o.user_id = u.user_id ";
        $user = $GLOBALS['db']->getRow($sql);

        /* 统计 */
        $count = 0;
        $money = '';
        $in_id = array();
        foreach ($bonus_list AS $bonus)
        {
            $count += $bonus['number'];
            $money .= price_format($bonus['type_money']) . ' [' . $bonus['number'] . '], ';

            for ($i = 0; $i < $bonus['number']; $i++)
            {
                do {
                    $num = rand(10000000,100000000);
                    $sql="select count(*) from ".$GLOBALS['ecs']->table('user_bonus')." where bonus_sn =".$num;
                    $re= $GLOBALS['db']->getOne($sql);
                }while($re);

                $bonus_money = $bonus['type_money'];
                /* 修改用户红包 */
                $sql = "INSERT INTO " . $GLOBALS['ecs']->table('user_bonus') . " (bonus_type_id, bonus_sn, user_id, bonus_money, areaid) " .
                    "VALUES('$bonus[type_id]', '$num', '$user[user_id]', '$bonus_money', '".$_SESSION['yumiang']."')";

                if (!$GLOBALS['db']->query($sql))
                {
                    return $GLOBALS['db']->errorMsg();
                }
                $in_id[]=$GLOBALS['db']->insert_id();
            }
        }
        if(!empty($in_id)){
            $in_value = implode(",",$in_id);
            $sql = "update ".$GLOBALS['ecs']->table('order_info')." set bonus_all = '".$in_value."' where order_id = ".$order_id;
            if (!$GLOBALS['db']->query($sql)){
                return $GLOBALS['db']->errorMsg();
            }
        }

        /* 如果有红包，发送邮件 */
        if ($count > 0)
        {
            $tpl = get_mail_template('send_bonus');
            $GLOBALS['smarty']->assign('user_name', $user['user_name']);
            $GLOBALS['smarty']->assign('count', $count);
            $GLOBALS['smarty']->assign('money', $money);
            $GLOBALS['smarty']->assign('shop_name', $GLOBALS['_CFG']['shop_name']);
            $GLOBALS['smarty']->assign('send_date', local_date($GLOBALS['_CFG']['date_format']));
            $GLOBALS['smarty']->assign('sent_date', local_date($GLOBALS['_CFG']['date_format']));
            $content = $GLOBALS['smarty']->fetch('str:' . $tpl['template_content']);
            send_mail($user['user_name'], $user['email'], $tpl['template_subject'], $content, $tpl['is_html']);
        }
    }

    return true;
}

/**
 * 返回订单发放的红包
 * @param   int     $order_id   订单id
 */
function return_order_bonus($order_id)
{
    /* 取得订单应该发放的红包 */
    $bonus_list = order_bonus($order_id);

    /* 删除 */
    if ($bonus_list)
    {
        /* 取得订单信息 */
        $order = order_info($order_id);
        $user_id = $order['user_id'];

        foreach ($bonus_list AS $bonus)
        {
            $sql = "DELETE FROM " . $GLOBALS['ecs']->table('user_bonus') .
                    " WHERE bonus_type_id = '$bonus[type_id]' " .
                    "AND user_id = '$user_id' " .
                    "AND order_id = '0' LIMIT " . $bonus['number'];
            $GLOBALS['db']->query($sql);
        }
    }
}

/**
 * 取得订单应该发放的红包
 * @param   int     $order_id   订单id
 * @return  array
 */
function order_bonus($order_id)
{
	$areaid = $GLOBALS['db']->getOne(" SELECT cart_rate FROM ".$GLOBALS['ecs']->table('order_info')."  WHERE order_id=".$order_id);
	
    /* 查询按商品发的红包 */
    $day    = getdate();
    $today  = local_mktime(23, 59, 59, $day['mon'], $day['mday'], $day['year']);

    /* 按商品发的红包 */
    $sql = "SELECT b.type_id, b.type_money, SUM(o.goods_number) AS number " .
            "FROM " . $GLOBALS['ecs']->table('order_goods') . " AS o, " .
                      $GLOBALS['ecs']->table('goods') . " AS g, " .
                      $GLOBALS['ecs']->table('bonus_type') . " AS b " .
            " WHERE o.order_id = '$order_id' " .
            " AND o.is_gift = 0 " .
            " AND o.goods_id = g.goods_id " .
            " AND g.bonus_type_id = b.type_id " .
            " AND b.send_type = '" . SEND_BY_GOODS . "' " .
            " AND b.send_start_date <= '$today' " .
            " AND b.send_end_date >= '$today' " .
            "AND b.areaid like '%".$areaid."%' ".
            " GROUP BY b.type_id ";
    $list = $GLOBALS['db']->getAll($sql);

    /* 按商品百分比发的红包 */
    $sql = "SELECT b.type_id, p.price * b.type_money/100 as type_money, SUM(o.goods_number) AS number " .
        "FROM " . $GLOBALS['ecs']->table('order_goods') . " AS o, " .
        $GLOBALS['ecs']->table('goods') . " AS g, " .
         $GLOBALS['ecs']->table('price_area') . " AS p ," .
        $GLOBALS['ecs']->table('bonus_type') . " AS b " .
        
        " WHERE o.order_id = '$order_id' " .
        " AND o.is_gift = 0 " .
        " AND o.goods_id = g.goods_id " .
        " AND g.bonus_type_id = b.type_id " .
        "AND b.areaid like '%".$areaid."%' ".
        "AND p.price_type='shop_price' AND p.areaid = 0 and  p.areaid_rate = $areaid  AND p.goods_id = o.goods_id ".
        " AND b.send_type = '" . SEND_BY_GOODS_BAI . "' " .
        " AND b.send_start_date <= '$today' " .
        " AND b.send_end_date >= '$today' " .
        " GROUP BY b.type_id ";
    
    $list2 = $GLOBALS['db']->getAll($sql);
    
    /* 查询定单中非赠品总金额 */
    $amount = order_amount($order_id, false);

    /* 查询订单日期 */
    $sql = "SELECT add_time " .
            " FROM " . $GLOBALS['ecs']->table('order_info') .
            " WHERE order_id = '$order_id' LIMIT 1";
    $order_time = $GLOBALS['db']->getOne($sql);

    /* 查询按订单发的红包 */
    $sql = "SELECT type_id, type_money, IFNULL(FLOOR('$amount' / min_amount), 1) AS number " .
            "FROM " . $GLOBALS['ecs']->table('bonus_type') .
            "WHERE send_type = '" . SEND_BY_ORDER . "' " .
            "AND send_start_date <= '$order_time' " .
            "AND send_end_date >= '$order_time' ".
    		"AND areaid like '%".$areaid."%' ";
    $list = array_merge($list, $list2, $GLOBALS['db']->getAll($sql));

    return $list;
}

/**
 * 计算购物车中的商品能享受红包支付的总额
 * @return  float   享受红包支付的总额
 */
function compute_discount_amount()
{
    /* 查询优惠活动 */
    $now = gmtime();
    $user_rank = ',' . $_SESSION['user_rank'] . ',';
    $sql = "SELECT *" .
            "FROM " . $GLOBALS['ecs']->table('favourable_activity') .
            " WHERE start_time <= '$now'" .
            " AND end_time >= '$now'" .
            " AND CONCAT(',', user_rank, ',') LIKE '%" . $user_rank . "%'" .
            " and is_online<>1 AND act_type " . db_create_in(array(FAT_DISCOUNT, FAT_PRICE));
    $favourable_list = $GLOBALS['db']->getAll($sql);
    if (!$favourable_list)
    {
        return 0;
    }

    /* 查询购物车商品 */
    $sql = "SELECT c.goods_id, c.goods_price * c.goods_number AS subtotal, g.cat_id, g.brand_id " .
            "FROM " . $GLOBALS['ecs']->table('cart') . " AS c, " . $GLOBALS['ecs']->table('goods') . " AS g " .
            "WHERE c.goods_id = g.goods_id " .
            "AND c.session_id = '" . SESS_ID . "' " .
            "AND c.parent_id = 0 " .
            "AND c.is_gift = 0 " .
            "AND rec_type = '" . CART_GENERAL_GOODS . "'";
    $goods_list = $GLOBALS['db']->getAll($sql);
    if (!$goods_list)
    {
        return 0;
    }

    /* 初始化折扣 */
    $discount = 0;
    $favourable_name = array();

    /* 循环计算每个优惠活动的折扣 */
    foreach ($favourable_list as $favourable)
    {
        $total_amount = 0;
        if ($favourable['act_range'] == FAR_ALL)
        {
            foreach ($goods_list as $goods)
            {
                $total_amount += $goods['subtotal'];
            }
        }
        elseif ($favourable['act_range'] == FAR_CATEGORY)
        {
            /* 找出分类id的子分类id */
            $id_list = array();
            $raw_id_list = explode(',', $favourable['act_range_ext']);
            foreach ($raw_id_list as $id)
            {
                $id_list = array_merge($id_list, array_keys(cat_list($id, 0, false)));
            }
            $ids = join(',', array_unique($id_list));

            foreach ($goods_list as $goods)
            {
                if (strpos(',' . $ids . ',', ',' . $goods['cat_id'] . ',') !== false)
                {
                    $total_amount += $goods['subtotal'];
                }
            }
        }
        elseif ($favourable['act_range'] == FAR_BRAND)
        {
            foreach ($goods_list as $goods)
            {
                if (strpos(',' . $favourable['act_range_ext'] . ',', ',' . $goods['brand_id'] . ',') !== false)
                {
                    $total_amount += $goods['subtotal'];
                }
            }
        }
        elseif ($favourable['act_range'] == FAR_GOODS)
        {
            foreach ($goods_list as $goods)
            {
                if (strpos(',' . $favourable['act_range_ext'] . ',', ',' . $goods['goods_id'] . ',') !== false)
                {
                    $total_amount += $goods['subtotal'];
                }
            }
        }
        else
        {
            continue;
        }
        if ($total_amount > 0 && $total_amount >= $favourable['min_amount'] && ($total_amount <= $favourable['max_amount'] || $favourable['max_amount'] == 0))
        {
            if ($favourable['act_type'] == FAT_DISCOUNT)
            {
                $discount += $total_amount * (1 - $favourable['act_type_ext'] / 100);
            }
            elseif ($favourable['act_type'] == FAT_PRICE)
            {
                $discount += $favourable['act_type_ext'];
            }
        }
    }


    return $discount;
}

/**
 * 添加礼包到购物车
 *
 * @access  public
 * @param   integer $package_id   礼包编号
 * @param   integer $num          礼包数量
 * @param   string  $goods_string 礼包组合里的商品ID字符串
 * @param   string  $attr_string  礼包组合里货品属性字符串
 * @return  boolean
 */
function add_package_to_cart($package_id, $num = 1,$goods_string='',$attr_string='')
{
    $GLOBALS['err']->clean();

    /* 取得礼包信息 */
    $package = get_package_info($package_id);

    if (empty($package))
    {
        $GLOBALS['err']->add($GLOBALS['_LANG']['goods_not_exists'], ERR_NOT_EXISTS);

        return false;
    }

    /* 是否正在销售 */
    if ($package['is_on_sale'] == 0)
    {
        $GLOBALS['err']->add($GLOBALS['_LANG']['not_on_sale'], ERR_NOT_ON_SALE);

        return false;
    }

    /* 现有库存是否还能凑齐一个礼包 */
    if ($GLOBALS['_CFG']['use_storage'] == '1' && judge_package_stock($package_id))
    {
        $GLOBALS['err']->add(sprintf($GLOBALS['_LANG']['shortage'], 1), ERR_OUT_OF_STOCK);

        return false;
    }

    /* 检查库存 */
//    if ($GLOBALS['_CFG']['use_storage'] == 1 && $num > $package['goods_number'])
//    {
//        $num = $goods['goods_number'];
//        $GLOBALS['err']->add(sprintf($GLOBALS['_LANG']['shortage'], $num), ERR_OUT_OF_STOCK);
//
//        return false;
//    }
    $sql = "SELECT count(*) FROM " .$GLOBALS['ecs']->table('cart').
    " WHERE session_id = '" .SESS_ID. "' AND goods_id = '" . $package_id . "' ".
    " AND parent_id = 0 AND extension_code = 'package_buy' " .
    " AND rec_type = '" . CART_GENERAL_GOODS . "'";
    $package_num =$GLOBALS['db']->getOne($sql);
    $package_num = $package_num+1;//用来区分同时下几个礼包
    
    /* 初始化要插入购物车的基本件数据 */
    $parent = array(
        'user_id'       => $_SESSION['user_id'],
        'session_id'    => SESS_ID,
        'goods_id'      => $package_id,
        'goods_sn'      => '',
        'goods_name'    => addslashes($package['package_name'])."(熱銷組合)",
        'market_price'  => $package['market_package'],
        'goods_price'   => $package['package_price'],
        'goods_number'  => $num,
        'goods_attr'    => '',
        'goods_attr_id' => '',
    		'fuwu'=>$package['fuwul'],
        'is_real'       => $package['is_real'],
        'extension_code'=> 'package_buy',
        'is_gift'       => 0,
        'rec_type'      => CART_GENERAL_GOODS,
    		'areaid' 		=> $_SESSION['area_rate_id'],
    		'suppliers_id' 	=> 0,
    		'package_num' 	=> $package_num,
			'add_time'        => gmtime(),
    		'fen_cheng'		=> 0
    );
    /*需要增加用户操作过礼包选择了那些货品加入购物车。价格默认为0.礼包已经收了钱*/
   
    
    $goods_string = explode(',',$goods_string);
    $attr_string = explode(',', $attr_string);
    //var_dump($goods_string);
    //var_dump($attr_string);
    $goods_lists = array();
    $gift_list = array();

    foreach($goods_string as $k=>$g){
        preg_match('/\"(.*?)_(.*?)"/',$g,$arrg);
		if($package['gift'])
        foreach($package['gift'] as $p){
            if($p['id'] == $arrg[1]){
                $gift_list[$p['id']]['goods_id']=$arrg[1];
                unset($goods_string[$k]);
            }
        }
    }
    foreach($attr_string as $k=>$g){
        $attr_goodsid = explode('_', $g);

        preg_match('/\d+/',$attr_goodsid[0],$arr);
        if($package['gift'])
        foreach($package['gift'] as $p){
            if($p['id'] == $arr[0]){
                $gift_list[$p['id']]['attr'][]=$attr_goodsid[1];
                unset($attr_string[$k]);
            }
        }
    }
    foreach ($goods_string as $key=>$value)
    {
    	preg_match('/\"(.*?)_(.*?)"/',$value,$arrg);
    	
    	$goods_lists[$key]['goods_id'] = $arrg[1];
    	$goods_key = $arrg[2];
    	preg_match('/\d+/',$goods_key,$arr11);
    	
    	$goods_attr = array();
    	foreach ($attr_string as $k=>$v)
    	{
    		
    		$attr_goodsid = explode('_', $v);
    		preg_match('/\d+/',$attr_goodsid[0],$arr);
    		if(isset($attr_goodsid[2]))
    		{
    		preg_match('/\d+/',$attr_goodsid[2],$arr_key);
    		
    		if($arr[0] == $arrg[1]&&$arr_key[0] ==$arr11[0] )
    		{
    			preg_match('/\d+/',$attr_goodsid[1],$arrtt);
    			$goods_attr[] = $arrtt[0];
    		}else
    		{
    			//echo $value;
    		}
    		}
    		
    	}
    	if(!empty($goods_attr))
    	{
    		
    		$goods_lists[$key]['attr'] = $goods_attr;
    	}
    }

   $num1 = $num; 
    /*需要增加用户操作过礼包选择了那些货品加入购物车。价格默认为0.礼包已经收了钱*/

    /* 如果数量不为0，作为基本件插入 */
    if ($num > 0)
    {
    	
         /* 检查该商品是否已经存在在购物车中 */
        $sql = "SELECT goods_number FROM " .$GLOBALS['ecs']->table('cart').
                " WHERE session_id = '" .SESS_ID. "' AND goods_id = '" . $package_id . "' ".
                " AND parent_id = 0 AND extension_code = 'package_buy' " .
                " AND rec_type = '" . CART_GENERAL_GOODS . "'";

        $row = $GLOBALS['db']->getRow($sql);

        if(1<>1) //如果购物车已经有此物品，则更新
        {
            $num += $row['goods_number'];
            if ($GLOBALS['_CFG']['use_storage'] == 0 || $num > 0)
            {
                $sql = "UPDATE " . $GLOBALS['ecs']->table('cart') . " SET goods_number = '" . $num . "'" .
                       " WHERE session_id = '" .SESS_ID. "' AND goods_id = '$package_id' ".
                       " AND parent_id = 0 AND extension_code = 'package_buy' " .
                       " AND rec_type = '" . CART_GENERAL_GOODS . "'";
                $GLOBALS['db']->query($sql);
                
                
                foreach($goods_lists as $key=>$value)//更新以后礼包的商品。修改数量 
                {
                	
                	$goods_attr = get_goods_attr_info($value[goods_id],$value['attr']);
            	$product_info = get_products_info2($value[goods_id],$value['attr'],0);
            	
            	if(!empty($value['attr'])){
                    $goods_attr_id          = join(',', $value['attr']);
                }else{
                    $goods_attr_id = '';
                }
            	$market_price_rate = get_price_area($value['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']);
            	$goods_num1 = $GLOBALS['db']->getOne("SELECT goods_number FROM ".$GLOBALS['ecs']->table('cart')." WHERE session_id = '" .SESS_ID. "' AND goods_id=".$value[goods_id]." AND extension_code='package_buy".$package_id."' AND product_id =".$product_info['product_id']);
            	
                	
                	if($goods_num1)
                	{
                		$goods_num_all = $GLOBALS['db']->getAll("SELECT goods_number FROM ".$GLOBALS['ecs']->table('package_goods')." WHERE package_id=".$package_id);
            			$goods_num = $goods_num_all[$key]['goods_number'];
            			$goods_num = $goods_num1 + $goods_num*$num1;
	                	
	                	 $sqlgoods = "UPDATE " . $GLOBALS['ecs']->table('cart') . " SET goods_number = '" . $goods_num . "'" .
	                       " WHERE session_id = '" .SESS_ID. "' AND goods_id = '$value[goods_id]' ".
	                       " AND parent_id = 0 AND extension_code = 'package_buy".$package_id."'" .
	                       " AND rec_type = '" . CART_GENERAL_GOODS . "'  AND product_id =".$product_info['product_id'];
	                	 $GLOBALS['db']->query($sqlgoods);
                	}else 
                	{
                		/* 取得商品信息 */
                		$sql = "SELECT g.goods_name, g.goods_sn, g.is_on_sale, g.is_real,g.fuwu, ".
                				"g.market_price, g.shop_price AS org_price, g.promote_price, g.promote_start_date, ".
                				"g.promote_end_date, g.goods_weight, g.integral, g.extension_code, g.fen_cheng,g.is_jimai,g.suppliers_id,".
                				"g.goods_number, g.is_alone_sale, g.is_shipping,".
                				"IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS shop_price ".
                				" FROM " .$GLOBALS['ecs']->table('goods'). " AS g ".
                				" LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
                				"ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' ".
                				" WHERE g.goods_id = '$value[goods_id]'" .
                				" AND g.is_delete = 0";
                		$goods_mes = $GLOBALS['db']->getRow($sql);
                		$goods_num_all = $GLOBALS['db']->getAll("SELECT goods_number FROM ".$GLOBALS['ecs']->table('package_goods')." WHERE package_id=".$package_id);
            			$goods_num = $goods_num_all[$key]['goods_number'];
                		/* 初始化要插入购物车的基本件数据 */
                		$goods = array(
                				'user_id'       => $_SESSION['user_id'],
                				'session_id'    => SESS_ID,
                				'goods_id'      => $value['goods_id'],
                				'goods_sn'      => addslashes($goods_mes['goods_sn']),
                				'product_id'    => $product_info['product_id'],
                				'goods_name'    => "(".addslashes($package['package_name'])."熱銷組合)".addslashes($goods_mes['goods_name']),
                				'market_price'  => $market_price_rate,
                				'goods_price'  => 0,
                				'goods_number' =>$goods_num,
                				'goods_attr'    => addslashes($goods_attr),
                				'goods_attr_id' => $goods_attr_id,
                				'is_real'       => $goods_mes['is_real'],
                				'fuwu'       => $goods_mes['fuwu'],
                				'extension_code'=> 'package_buy'.$package_id,
                				'is_gift'       => 0,
                				'is_shipping'   => $goods_mes['is_shipping'],
                				'rec_type'      => CART_GENERAL_GOODS,
                				'areaid' 		=> $_SESSION['area_rate_id'],
								'add_time'        => gmtime(),
                				'suppliers_id' 	=> $goods_mes['suppliers_id'],
                				'fen_cheng'		=> 0
                		);
                		$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('cart'), $goods, 'INSERT');
                	}
                }

                foreach($gift_list as $key=>$value)//更新以后礼包的赠品。修改数量
                {

                    $goods_attr = get_goods_attr_info($value[goods_id],$value['attr']);
                    $product_info = get_products_info2($value[goods_id],$value['attr'],0);

                    if(!empty($value['attr'])){
                        $goods_attr_id          = join(',', $value['attr']);
                    }else{
                        $goods_attr_id = '';
                    }
                    $market_price_rate = get_price_area($value['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']);
                    $goods_num1 = $GLOBALS['db']->getOne("SELECT goods_number FROM ".$GLOBALS['ecs']->table('cart')." WHERE session_id = '" .SESS_ID. "' AND goods_id=".$value[goods_id]." AND  extension_code='package_buy".$package_id."' AND product_id =".$product_info['product_id']);


                    if($goods_num1)
                    {
                        $goods_num = $goods_num1 + $num1;

                        $sqlgoods = "UPDATE " . $GLOBALS['ecs']->table('cart') . " SET goods_number = '" . $goods_num . "'" .
                            " WHERE session_id = '" .SESS_ID. "' AND goods_id = '$value[goods_id]' ".
                            " AND parent_id = 0  AND extension_code = 'package_buy".$package_id."'" .
                            " AND rec_type = '" . CART_GENERAL_GOODS . "'  AND product_id =".$product_info['product_id'];
                        $GLOBALS['db']->query($sqlgoods);
                    }else
                    {
                        /* 取得商品信息 */
                        $sql = "SELECT g.goods_name, g.goods_sn, g.is_on_sale, g.is_real,g.fuwu, ".
                            "g.market_price, g.shop_price AS org_price, g.promote_price, g.promote_start_date, ".
                            "g.promote_end_date, g.goods_weight, g.integral, g.extension_code, g.fen_cheng,g.is_jimai,g.suppliers_id,".
                            "g.goods_number, g.is_alone_sale, g.is_shipping,".
                            "IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS shop_price ".
                            " FROM " .$GLOBALS['ecs']->table('goods'). " AS g ".
                            " LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
                            "ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' ".
                            " WHERE g.goods_id = '$value[goods_id]'" .
                            " AND g.is_delete = 0";
                        $goods_mes = $GLOBALS['db']->getRow($sql);
                        /* 初始化要插入购物车的基本件数据 */
                        $goods = array(
                            'user_id'       => $_SESSION['user_id'],
                            'session_id'    => SESS_ID,
                            'goods_id'      => $value['goods_id'],
                            'goods_sn'      => addslashes($goods_mes['goods_sn']),
                            'product_id'    => $product_info['product_id'],
                            'goods_name'    => "(".addslashes($package['package_name'])."熱銷組合赠品)".addslashes($goods_mes['goods_name']),
                            'market_price'  => $market_price_rate,
                            'goods_price'  => 0,
                            'goods_number' =>$num1,
                            'goods_attr'    => addslashes($goods_attr),
                            'goods_attr_id' => $goods_attr_id,
                            'is_real'       => $goods_mes['is_real'],
                            'fuwu'       => $goods_mes['fuwu'],
                            'extension_code'=> 'package_buy'.$package_id,
                            'is_gift'       => 0,
                            'is_shipping'   => $goods_mes['is_shipping'],
                            'rec_type'      => CART_GENERAL_GOODS,
                            'areaid' 		=> $_SESSION['area_rate_id'],
                            'suppliers_id' 	=> $goods_mes['suppliers_id'],
							'add_time'        => gmtime(),
                            'fen_cheng'		=> 0
                        );
                        $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('cart'), $goods, 'INSERT');
                    }
                }
                
            }
            else
            {
                $GLOBALS['err']->add(sprintf($GLOBALS['_LANG']['shortage'], $num), ERR_OUT_OF_STOCK);
                return false;
            }
        }
        else //购物车没有此物品，则插入
        {
           
        	$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('cart'), $parent, 'INSERT');
            foreach($goods_lists as $key=>$value)//插入新礼包的商品数据
            {
            	/* 取得商品信息 */
            	$sql = "SELECT g.goods_name, g.goods_sn, g.is_on_sale, g.is_real,g.fuwu, ".
            			"g.market_price, g.shop_price AS org_price, g.promote_price, g.promote_start_date, ".
            			"g.promote_end_date, g.goods_weight, g.integral, g.extension_code, g.fen_cheng,g.is_jimai,g.suppliers_id,".
            			"g.goods_number, g.is_alone_sale, g.is_shipping,".
            			"IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS shop_price ".
            			" FROM " .$GLOBALS['ecs']->table('goods'). " AS g ".
            			" LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
            			"ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' ".
            			" WHERE g.goods_id = '$value[goods_id]'" .
            			" AND g.is_delete = 0";
            	$goods_mes = $GLOBALS['db']->getRow($sql);
            	if(isset($value['attr']))
            	{
            		$goods_attr = get_goods_attr_info($value['goods_id'],$value['attr']);
            		$product_info = get_products_info2($value['goods_id'],$value['attr'],0);
            	}else
            	{
            		$goods_attr = get_goods_attr_info($value['goods_id'],'');
            		$product_info = get_products_info2($value['goods_id'],'',0);
            	}
            	
                if(!empty($value['attr'])){
                    $goods_attr_id          = join(',', $value['attr']);
                }else{
                    $goods_attr_id = '';
                }
            	$market_price_rate = get_price_area($value['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']);
            	$goods_num_all = $GLOBALS['db']->getAll("SELECT goods_number FROM ".$GLOBALS['ecs']->table('package_goods')." WHERE package_id=".$package_id);
            	$goods_num = $goods_num_all[$key]['goods_number'];
				if(isset($goods_mes['goods_sn']))
				{
					
				}else
				{
					$goods_mes['goods_sn'] = '';
				}
				if(isset($goods_mes['goods_name']))
				{}else
				{
					$goods_mes['goods_name'] = '';
				}
				if(isset($goods_mes['is_real']))
				{}else
				{
					$goods_mes['is_real']='';
				}
				if(isset($goods_mes['fuwu']))
				{}else
				{
					$goods_mes['fuwu']=0;
				}
				if(isset($goods_mes['is_shipping']))
				{}else
				{
					$goods_mes['is_shipping']=0;
				}
				if(isset($goods_mes['suppliers_id']))
				{}else
				{
					$goods_mes['suppliers_id'] = 0;
				}
				if(isset($product_info['product_id']))
				{}else
					{
						$product_info['product_id'] = 0;
					}
            	/* 初始化要插入购物车的基本件数据 */
            	$goods = array(
            			'user_id'       => $_SESSION['user_id'],
            			'session_id'    => SESS_ID,
            			'goods_id'      => $value['goods_id'],
            			'goods_sn'      => addslashes($goods_mes['goods_sn']),
            			'product_id'    => $product_info['product_id'],
            			'goods_name'    => "(".addslashes($package['package_name'])."熱銷組合)".addslashes($goods_mes['goods_name']),
            			'market_price'  => $market_price_rate,
            			'goods_price'  => 0,
            			'goods_number' =>$goods_num*$num,
            			'goods_attr'    => addslashes($goods_attr),
            			'goods_attr_id' => $goods_attr_id,
            			'is_real'       => $goods_mes['is_real'],
            			'fuwu'       => $goods_mes['fuwu'],
            			'extension_code'=> 'package_buy'.$package_id,
            			'is_gift'       => 0,
            			'is_shipping'   => $goods_mes['is_shipping'],
            			'rec_type'      => CART_GENERAL_GOODS,
            			'areaid' 		=> $_SESSION['area_rate_id'],
            			'suppliers_id' 	=> $goods_mes['suppliers_id'],
            			'package_num' 	=> $package_num,
						'add_time'        => gmtime(),
            			'fen_cheng'		=> 0
            	);
            	$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('cart'), $goods, 'INSERT');
            }

            foreach($gift_list as $key=>$value)//插入新礼包的商品数据
            {
                /* 取得商品信息 */
                $sql = "SELECT g.goods_name, g.goods_sn, g.is_on_sale, g.is_real,g.fuwu, ".
                    "g.market_price, g.shop_price AS org_price, g.promote_price, g.promote_start_date, ".
                    "g.promote_end_date, g.goods_weight, g.integral, g.extension_code, g.fen_cheng,g.is_jimai,g.suppliers_id,".
                    "g.goods_number, g.is_alone_sale, g.is_shipping,".
                    "IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS shop_price ".
                    " FROM " .$GLOBALS['ecs']->table('goods'). " AS g ".
                    " LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
                    "ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' ".
                    " WHERE g.goods_id = '$value[goods_id]'" .
                    " AND g.is_delete = 0";
                $goods_mes = $GLOBALS['db']->getRow($sql);

                $goods_attr = get_goods_attr_info($value[goods_id],$value['attr']);
                $product_info = get_products_info2($value[goods_id],$value['attr'],0);
                if(!empty($value['attr'])){
                    $goods_attr_id          = join(',', $value['attr']);
                }else{
                    $goods_attr_id = '';
                }
                $market_price_rate = get_price_area($value['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']);
                $goods_num = $num1;
                /* 初始化要插入购物车的基本件数据 */
                $goods = array(
                    'user_id'       => $_SESSION['user_id'],
                    'session_id'    => SESS_ID,
                    'goods_id'      => $value['goods_id'],
                    'goods_sn'      => addslashes($goods_mes['goods_sn']),
                    'product_id'    => $product_info['product_id'],
                    'goods_name'    => "(".addslashes($package['package_name'])."熱銷組合赠品)".addslashes($goods_mes['goods_name']),
                    'market_price'  => $market_price_rate,
                    'goods_price'  => 0,
                    'goods_number' =>$goods_num,
                    'goods_attr'    => addslashes($goods_attr),
                    'goods_attr_id' => $goods_attr_id,
                    'is_real'       => $goods_mes['is_real'],
                    'fuwu'       => $goods_mes['fuwu'],
                    'extension_code'=> 'package_buy'.$package_id,
                    'is_gift'       => 0,
                    'is_shipping'   => $goods_mes['is_shipping'],
                    'rec_type'      => CART_GENERAL_GOODS,
                    'areaid' 		=> $_SESSION['area_rate_id'],
                    'suppliers_id' 	=> $goods_mes['suppliers_id'],
                		'package_num' 	=> $package_num,
						'add_time'        => gmtime(),
                    'fen_cheng'		=> 0
                );
                $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('cart'), $goods, 'INSERT');
            }
            
        }
    }

    /* 把赠品删除 */
    $sql = "DELETE FROM " . $GLOBALS['ecs']->table('cart') . " WHERE session_id = '" . SESS_ID . "' AND is_gift <> 0";
    $GLOBALS['db']->query($sql);

    return true;
}

/**
 * 得到新发货单号
 * @return  string
 */
function get_delivery_sn()
{
    /* 选择一个随机的方案 */
    mt_srand((double) microtime() * 1000000);

    return date('YmdHi') . str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
}

/**
 * 检查礼包内商品的库存
 * @return  boolen
 */
function judge_package_stock($package_id, $package_num = 1)
{
    $sql = "SELECT goods_id, product_id, goods_number
            FROM " . $GLOBALS['ecs']->table('package_goods') . "
            WHERE package_id = '" . $package_id . "'";
    $row = $GLOBALS['db']->getAll($sql);
    if (empty($row))
    {
        return true;
    }

    /* 分离货品与商品 */
    $goods = array('product_ids' => '', 'goods_ids' => '');
    foreach ($row as $value)
    {
        if ($value['product_id'] > 0)
        {
            $goods['product_ids'] .= ',' . $value['product_id'];
            continue;
        }

        $goods['goods_ids'] .= ',' . $value['goods_id'];
    }

    /* 检查货品库存 */
    if ($goods['product_ids'] != '')
    {
        $sql = "SELECT p.product_id
                FROM " . $GLOBALS['ecs']->table('products') . " AS p, " . $GLOBALS['ecs']->table('package_goods') . " AS pg
                WHERE pg.product_id = p.product_id
                AND pg.package_id = '$package_id'
                AND pg.goods_number * $package_num > p.product_number
                AND p.product_id IN (" . trim($goods['product_ids'], ',') . ")";
        $row = $GLOBALS['db']->getAll($sql);

        if (!empty($row))
        {
            return true;
        }
    }

    /* 检查商品库存 */
    if ($goods['goods_ids'] != '')
    {
        $sql = "SELECT g.goods_id
                FROM " . $GLOBALS['ecs']->table('goods') . "AS g, " . $GLOBALS['ecs']->table('package_goods') . " AS pg
                WHERE pg.goods_id = g.goods_id
                AND pg.goods_number * $package_num > g.goods_number
                AND pg.package_id = '" . $package_id . "'
                AND pg.goods_id IN (" . trim($goods['goods_ids'], ',') . ")";
        $row = $GLOBALS['db']->getAll($sql);

        if (!empty($row))
        {
            return true;
        }
    }

    return false;
}

function array_sort($array,$keys,$type='asc'){
	if(!isset($array) || !is_array($array) || empty($array)){
		return '';
	}
	if(!isset($keys) || trim($keys)==''){
		return '';
	}
	if(!isset($type) || $type=='' || !in_array(strtolower($type),array('asc','desc'))){
		return '';
	}
	$keysvalue=array();
	foreach($array as $key=>$val){
		$val[$keys] = str_replace('-','',$val[$keys]);
		$val[$keys] = str_replace(' ','',$val[$keys]);
		$val[$keys] = str_replace(':','',$val[$keys]);
		$keysvalue[] =$val[$keys];
	}
	asort($keysvalue); //key值排序
	reset($keysvalue); //指针重新指向数组第一个
	foreach($keysvalue as $key=>$vals) {
		$keysort[] = $key;
	}
	$keysvalue = array();
	$count=count($keysort);
	if(strtolower($type) != 'asc'){
		for($i=$count-1; $i>=0; $i--) {
			$keysvalue[] = $array[$keysort[$i]];
		}
	}else{
		for($i=0; $i<$count; $i++){
			$keysvalue[] = $array[$keysort[$i]];
		}
	}
	return $keysvalue;
}


/**
 * 對換匯率
 * @param int $area_exchange_rate_id 噹前地区
 * @param int $area_exchange_rate_id 要兌換的地区
 * @return float $res
 */
function huo_lu_order($rate,$rate_new){
	if($rate == $rate_new){
		$res = 1;
	}else{
		$sql = "select c.symbol_left from ".$GLOBALS['ecs']->table('area_exchange_rate')." as a ,".$GLOBALS['ecs']->table('currency')." as c where a.currency_id = c.currencyid and a.area_exchange_rate_id =".$rate;
		$sy_rate = $GLOBALS['db']->getOne($sql);

		$sql = "select c.symbol_left from ".$GLOBALS['ecs']->table('area_exchange_rate')." as a ,".$GLOBALS['ecs']->table('currency')." as c where a.currency_id = c.currencyid and a.area_exchange_rate_id =".$rate_new;
		$sy_rate_new = $GLOBALS['db']->getOne($sql);

		$sql="select rate from ".$GLOBALS['ecs']->table("currencies")." where symbol_left = '".$sy_rate."' and area_exchange_rate_id = 0";
		$sy= $GLOBALS['db']->getOne($sql);

		$sql="select rate from ".$GLOBALS['ecs']->table("currencies")." where symbol_left = '".$sy_rate_new."' and area_exchange_rate_id = 0";
		$sy_rate= $GLOBALS['db']->getOne($sql);

		$res = round($sy_rate/$sy,2);
	}
	return $res;
}
?>