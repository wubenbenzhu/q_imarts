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
require_once(ROOT_PATH . 'includes/cls_json.php');

require_once(ROOT_PATH . 'includes/lib_main.php');
require_once(ROOT_PATH . 'includes/lib_goods.php');

$json = new JSON;

$type = $_REQUEST['type'];

/*
 * 团购商品 --> 团购活动商品列表
 * http://115.160.142.214/webpostest/api/group_buy.php?type=list&page=X
* */
if($type == 'list'){
		/* 取得团购活动总数 */
		$count = group_buy_count();
	
	   /* 取得每页记录数 */
        $size = isset($_CFG['page_size']) && intval($_CFG['page_size']) > 0 ? intval($_CFG['page_size']) : 10;

        /* 计算总页数 */
        $page_count = ceil($count / $size);

        /* 取得当前页 */
        $page = isset($_REQUEST['page']) && intval($_REQUEST['page']) > 0 ? intval($_REQUEST['page']) : 1;
        $page = $page > $page_count ? $page_count : $page;
	
		$gb_list = group_buy_list($size, $page);
		
		$results = array('result'=>'true','data'=>$gb_list);
		exit(json_encode($results));
}
/*
 * 团购商品 --> 商品详情
* http://115.160.142.214/webpostest/api/group_buy.php?type=view&id=X
* */
elseif($type == 'view'){
		$group_buy_id = isset($_REQUEST['id']) ? intval($_REQUEST['id']) : 0;
		if ($group_buy_id <= 0)
		{
			$results = array('result'=>'false','data'=>'缺少必要的商品id');
		    exit(json_encode($results));
		}
		
		$sql = "SELECT COUNT(*) FROM ".$GLOBALS['ecs']->table('goods_activity')." WHERE act_type = '1' AND act_id = '$group_buy_id' and areaid like '%".$_SESSION['area_rate_id']."%'";
		$co = $GLOBALS['db']->getOne($sql);
		if($co <= 0){
			$results = array('result'=>'false','data'=>'暂时没有查询到商品');
		    exit(json_encode($results));
		}
		
		/* 取得团购活动信息 */
		$group_buy = group_buy_info($group_buy_id);
		
		if (empty($group_buy))
		{
			$results = array('result'=>'false','data'=>'搜索商品有误');
		    exit(json_encode($results));
		}
		
		/* 取得团购商品信息（商品详情） */
		$goods_id = $group_buy['goods_id'];
		$goods = get_goods_info($goods_id);
		
		if (empty($goods))
		{
			$results = array('result'=>'false','data'=>'商品信息有误');
		    exit(json_encode($results));
		}
		$goods['url'] = build_uri('goods', array('gid' => $goods_id), $goods['goods_name']);
		
		/* 取得商品的规格 */
		$properties = get_goods_properties($goods_id);
		
		/* 取得商品的尺码详情图 */
		$pictures  = get_goods_gallery($goods['goods_id']);
		
		$data = array('group_buy'  => $group_buy,
		              'goods'      => $goods,
				      'properties' => $properties,
				      'pictures'   => $pictures,
		);
		
		$results = array('result'=>'true','data'=>$data);
		exit(json_encode($results));
}



/* 取得团购活动总数 */
function group_buy_count()
{
	$now = gmtime();
	$sql = "SELECT COUNT(*) " .
			"FROM " . $GLOBALS['ecs']->table('goods_activity') .
			"WHERE act_type = '" . GAT_GROUP_BUY . "' " .
			"AND start_time <= '$now' AND end_time >= '$now' AND is_finished < 3 and areaid like '%".$_SESSION['area_rate_id']."%'";
	return $GLOBALS['db']->getOne($sql);
}

function group_buy_list($size, $page,$whereqi='')
{
	/* 取得团购活动 */
	$gb_list = array();
	$now = gmtime();
	$sql = "SELECT b.*, IFNULL(g.goods_thumb, '') AS goods_thumb, b.act_id AS group_buy_id, ".
			"b.start_time AS start_date, b.end_time AS end_date " .
			"FROM " . $GLOBALS['ecs']->table('goods_activity') . " AS b " .
			"LEFT JOIN " . $GLOBALS['ecs']->table('goods') . " AS g ON b.goods_id = g.goods_id " .
			"WHERE b.act_type = '" . GAT_GROUP_BUY . "' " .$whereqi.
			"AND b.start_time <= '$now' AND end_time >= '$now' AND b.is_finished < 3 and areaid like '%".$_SESSION['area_rate_id']."%' ";
	$sql.=" ORDER BY b.act_id DESC";

	$res = $GLOBALS['db']->selectLimit($sql, $size, ($page - 1) * $size);
	while ($group_buy = $GLOBALS['db']->fetchRow($res))
	{
		$ext_info = unserialize($group_buy['ext_info']);
		$group_buy = array_merge($group_buy, $ext_info);
		$goods = get_goods_info($group_buy['goods_id']);
		$group_buy['shop_price'] = $goods['shop_price_formated'];
		/* 格式化时间 */
		$group_buy['formated_start_date']   = local_date($GLOBALS['_CFG']['time_format'], $group_buy['start_date']);
		$group_buy['formated_end_date']     = local_date($GLOBALS['_CFG']['time_format'], $group_buy['end_date']);
		$sql = "SELECT price FROM ".$GLOBALS['ecs']->table('price_area') ." WHERE hd_id=".$group_buy['act_id']." AND price_type='group_price_deposit' "." AND goods_id='".$group_buy['goods_id']."'" ." and areaid=0 AND  areaid_rate='".$_SESSION['area_rate_id']."'";
		$group_buy['deposit'] = $GLOBALS['db']->getOne($sql);
		/* 格式化保证金 */
		$group_buy['formated_deposit'] = price_format($group_buy['deposit'], false);

		/* 处理价格阶梯 */
		$price_ladder = $group_buy['price_ladder'];
		if (!is_array($price_ladder) || empty($price_ladder))
		{
			$price_ladder = array(array('amount' => 0, 'price' => 0));
		}
		else
		{
			foreach ($price_ladder as $key => $amount_price)
			{
				$sql = "SELECT price FROM ".$GLOBALS['ecs']->table('price_area') ." WHERE num=".$amount_price['amount']." and hd_id=".$group_buy['act_id']." AND price_type='group_price' "." AND goods_id='".$group_buy['goods_id']."'" ." and areaid=0 AND  areaid_rate='".$_SESSION['area_rate_id']."'";
				$amount_price['price'] = $GLOBALS['db']->getOne($sql);
				$price_ladder[$key]['price'] = $amount_price['price'];
				$price_ladder[$key]['formated_price'] = price_format($amount_price['price']);
			}
		}
		$current_num =0;
		$cur_price  = $price_ladder[0]['price']; // 初始化
		$stat = group_buy_stat($group_buy['act_id'], $group_buy['deposit']);
		$group_buy['price_ladder'] = $price_ladder;

		$cur_amount = $stat['valid_goods'] + $current_num; // 当前数量

		foreach ($price_ladder as $amount_price)
		{
			 
			if ($cur_amount >= $amount_price['amount'])
			{

				$cur_price = $amount_price['price'];
			}
			else
			{
				break;
			}
		}
		$group_buy['cur_price'] = $cur_price;
		$group_buy['formated_cur_price'] = price_format($cur_price, false);
		/* 处理图片 */
		if (empty($group_buy['goods_thumb']))
		{
			$group_buy['goods_thumb'] = get_image_path($group_buy['goods_id'], $group_buy['goods_thumb'], true);
		}
		/* 处理链接 */
		$group_buy['url'] = build_uri('group_buy', array('gbid'=>$group_buy['group_buy_id']));
		/* 加入数组 */
		$gb_list[] = $group_buy;
	}

	return $gb_list;
}
?>