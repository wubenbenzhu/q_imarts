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

$json = new JSON;
$searchkeywords = $_REQUEST['searchkeywords'];
$keywords = $_REQUEST['keywords'];
$area_rate_id = $_REQUEST['area_rate_id'];
if($searchkeywords == 1)
{
	if (!empty($GLOBALS['_CFG']['search_keywords']))
	{
		$searchkeywords_list = explode(',', trim($GLOBALS['_CFG']['search_keywords']));
	}
	else
	{
		$searchkeywords_list = array();
	}
	
}else{
	if (!empty($_REQUEST['keywords']))
	{
		//long
		$sql = "select count(*) from ".$GLOBALS['ecs']->table('products')." where areaid = 0 and  product_sn_code = '".$_REQUEST['keywords']."'";
		if($GLOBALS['db']->getOne($sql)){
			$sql = "select goods_id from ".$GLOBALS['ecs']->table('products')." where areaid = 0 and product_sn_code = '".$_REQUEST['keywords']."'";
			$re = $GLOBALS['db']->getAll($sql);
			$pr=array();
			foreach($re as $k=>$v){
				$pr[]=$v['goods_id'];
			}
			$pro = implode(',', $pr);
			$product_code = 'and g.goods_id in ('.$pro.') ';
		}
		$sql = "select count(*) from ".$GLOBALS['ecs']->table('products')." where areaid = 0 and  product_sn = '".$_REQUEST['keywords']."'";
	
		if($GLOBALS['db']->getOne($sql)){
			$sql = "select goods_id from ".$GLOBALS['ecs']->table('products')." where areaid = 0 and product_sn = '".$_REQUEST['keywords']."'";
			$re = $GLOBALS['db']->getAll($sql);
			$pr=array();
			foreach($re as $k=>$v){
				$pr[]=$v['goods_id'];
			}
			$pro = implode(',', $pr);
			$product_code = 'and g.goods_id in ('.$pro.') ';
		}
		 
		//如果是
		$arr = array();
		if (stristr($_REQUEST['keywords'], ' AND ') !== false)
		{
			/* 检查关键字中是否有AND，如果存在就是并 */
			$arr        = explode('AND', $_REQUEST['keywords']);
			$operator   = " AND ";
		}
		elseif (stristr($_REQUEST['keywords'], ' OR ') !== false)
		{
			/* 检查关键字中是否有OR，如果存在就是或 */
			$arr        = explode('OR', $_REQUEST['keywords']);
			$operator   = " OR ";
		}
		elseif (stristr($_REQUEST['keywords'], ' + ') !== false)
		{
			/* 检查关键字中是否有加号，如果存在就是或 */
			$arr        = explode('+', $_REQUEST['keywords']);
			$operator   = " OR ";
		}
		else
		{
			/* 检查关键字中是否有空格，如果存在就是并 */
			$arr        = explode(' ', $_REQUEST['keywords']);
			$operator   = " AND ";
		}


	
		$keywords = 'AND (';
		$goods_ids = array();
		foreach ($arr AS $key => $val)
		{
			if ($key > 0 && $key < count($arr) && count($arr) > 1)
			{
				$keywords .= $operator;
			}
			$val        = mysql_like_quote(trim($val));
			$sc_dsad    = $_REQUEST['sc_ds'] ? " OR goods_desc LIKE '%$val%'" : '';
			$keywords  .= "(goods_name LIKE '%$val%' OR goods_sn LIKE '%$val%' OR keywords LIKE '%$val%' $sc_dsad)";
	
			$sql = 'SELECT DISTINCT goods_id FROM ' . $ecs->table('tag') . " WHERE tag_words LIKE '%$val%' ";
			$res = $db->query($sql);
			while ($row = $db->FetchRow($res))
			{
				$goods_ids[] = $row['goods_id'];
			}
	
			$db->autoReplace($ecs->table('keywords'), array('date' => local_date('Y-m-d'),
					'searchengine' => 'ecshop', 'keyword' => addslashes(str_replace('%', '', $val)), 'count' => 1), array('count' => 1));
		}
		$keywords .= ')';
	
		$goods_ids = array_unique($goods_ids);
		$tag_where = implode(',', $goods_ids);
		if (!empty($tag_where))
		{
			$tag_where = 'OR g.goods_id ' . db_create_in($tag_where);
		}
	}
	
	$category   = !empty($_REQUEST['category']) ? intval($_REQUEST['category'])        : 0;
	$categories = ($category > 0)               ? ' AND ' . get_children($category)    : '';
	$brand      = $_REQUEST['brand']            ? " AND brand_id = '$_REQUEST[brand]'" : '';
	$outstock   = !empty($_REQUEST['outstock']) ? " AND g.goods_number > 0 "           : '';
	
	$min_price  = $_REQUEST['min_price'] != 0                               ? " AND g.shop_price >= '$_REQUEST[min_price]'" : '';
	$max_price  = $_REQUEST['max_price'] != 0 || $_REQUEST['min_price'] < 0 ? " AND g.shop_price <= '$_REQUEST[max_price]'" : '';
	
	/* 排序、显示方式以及类型 */
	$default_display_type = $_CFG['show_order_type'] == '0' ? 'list' : ($_CFG['show_order_type'] == '1' ? 'grid' : 'text');
	$default_sort_order_method = $_CFG['sort_order_method'] == '0' ? 'DESC' : 'ASC';
	$default_sort_order_type   = $_CFG['sort_order_type'] == '0' ? 'goods_id' : ($_CFG['sort_order_type'] == '1' ? 'shop_price' : 'last_update');
	
	$sort = (isset($_REQUEST['sort'])  && in_array(trim(strtolower($_REQUEST['sort'])), array('goods_id', 'shop_price', 'last_update'))) ? trim($_REQUEST['sort'])  : $default_sort_order_type;
	$order = (isset($_REQUEST['order']) && in_array(trim(strtoupper($_REQUEST['order'])), array('ASC', 'DESC'))) ? trim($_REQUEST['order']) : $default_sort_order_method;
	$display  = (isset($_REQUEST['display']) && in_array(trim(strtolower($_REQUEST['display'])), array('list', 'grid', 'text'))) ? trim($_REQUEST['display'])  : (isset($_SESSION['display_search']) ? $_SESSION['display_search'] : $default_display_type);
	
	$_SESSION['display_search'] = $display;
	
	$page       = !empty($_REQUEST['page'])  && intval($_REQUEST['page'])  > 0 ? intval($_REQUEST['page'])  : 1;
	$size       = 5;
	
	$intromode = '';    //方式，用于决定搜索结果页标题图片
	
	if (!empty($_REQUEST['intro']))
	{
		switch ($_REQUEST['intro'])
		{
			case 'best':
				$intro   = ' AND g.is_best = 1';
				$intromode = 'best';
				$ur_here = $_LANG['best_goods'];
				break;
			case 'new':
				$intro   = ' AND g.is_new = 1';
				$intromode ='new';
				$ur_here = $_LANG['new_goods'];
				break;
			case 'hot':
				$intro   = ' AND g.is_hot = 1';
				$intromode = 'hot';
				$ur_here = $_LANG['hot_goods'];
				break;
			case 'promotion':
				$time    = gmtime();
				$intro   = " AND g.promote_price > 0 AND g.promote_start_date <= '$time' AND g.promote_end_date >= '$time'";
				$intromode = 'promotion';
				$ur_here = $_LANG['promotion_goods'];
				break;
			default:
				$intro   = '';
		}
	}
	else
	{
		$intro = '';
	}
	
	if (empty($ur_here))
	{
		$ur_here = $_LANG['search_goods'];
	}
	
	/*------------------------------------------------------ */
	//-- 属性检索
	/*------------------------------------------------------ */
	$attr_in  = '';
	$attr_num = 0;
	$attr_url = '';
	$attr_arg = array();
	
	if (!empty($_REQUEST['attr']))
	{
		$sql = "SELECT goods_id, COUNT(*) AS num FROM " . $ecs->table("goods_attr") . " WHERE 0 ";
		foreach ($_REQUEST['attr'] AS $key => $val)
		{
			if (is_not_null($val) && is_numeric($key))
			{
				$attr_num++;
				$sql .= " OR (1 ";
	
				if (is_array($val))
				{
					$sql .= " AND attr_id = '$key'";
	
					if (!empty($val['from']))
					{
						$sql .= is_numeric($val['from']) ? " AND attr_value >= " . floatval($val['from'])  : " AND attr_value >= '$val[from]'";
						$attr_arg["attr[$key][from]"] = $val['from'];
						$attr_url .= "&amp;attr[$key][from]=$val[from]";
					}
	
					if (!empty($val['to']))
					{
						$sql .= is_numeric($val['to']) ? " AND attr_value <= " . floatval($val['to']) : " AND attr_value <= '$val[to]'";
						$attr_arg["attr[$key][to]"] = $val['to'];
						$attr_url .= "&amp;attr[$key][to]=$val[to]";
					}
				}
				else
				{
					/* 处理选购中心过来的链接 */
					$sql .= isset($_REQUEST['pickout']) ? " AND attr_id = '$key' AND attr_value = '" . $val . "' " : " AND attr_id = '$key' AND attr_value LIKE '%" . mysql_like_quote($val) . "%' ";
					$attr_url .= "&amp;attr[$key]=$val";
					$attr_arg["attr[$key]"] = $val;
				}
	
				$sql .= ')';
			}
		}
	
		/* 如果检索条件都是无效的，就不用检索 */
		if ($attr_num > 0)
		{
			$sql .= " GROUP BY goods_id HAVING num = '$attr_num'";
	
			$row = $db->getCol($sql);
			if (count($row))
			{
				$attr_in = " AND " . db_create_in($row, 'g.goods_id');
			}
			else
			{
				$attr_in = " AND 0 ";
			}
		}
	}
	elseif (isset($_REQUEST['pickout']))
	{
		/* 从选购中心进入的链接 */
		$sql = "SELECT DISTINCT(goods_id) FROM " . $ecs->table('goods_attr');
		$col = $db->getCol($sql);
		//如果商店没有设置商品属性,那么此检索条件是无效的
		if (!empty($col))
		{
			$attr_in = " AND " . db_create_in($col, 'g.goods_id');
		}
	}
	if(empty($product_code)){ //long
		$where = "AND (( 1 " . $categories . $keywords . $brand . $min_price . $max_price . $intro . $outstock ." ) ".$tag_where." )";
	}else{
		$where = $product_code;
	}

	/* 获得符合条件的商品总数 */
	$sql   = "SELECT COUNT(*) FROM " .$ecs->table('goods'). " AS g ".
			"WHERE g.is_delete = 0 AND g.is_on_sale = 1 AND g.is_alone_sale = 1 $attr_in "." and g.area_shop_price like '%".$area_rate_id."%' ".$where;
	//"AND (( 1 " . $categories . $keywords . $brand . $min_price . $max_price . $intro . $outstock ." ) ".$tag_where." )";
	$count = $db->getOne($sql);
	
	$max_page = ($count> 0) ? ceil($count / 5) : 1;
	if ($page > $max_page)
	{
		$page = $max_page;
	}
	
	/* 查询商品 */
	$sql = "SELECT g.goods_id, g.goods_name, g.market_price,g.is_shipping, g.is_new, g.is_best, g.is_hot, g.shop_price AS org_price, ".
			"IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS shop_price, ".
			"g.promote_price, g.promote_start_date, g.promote_end_date, g.goods_thumb, g.goods_img, g.goods_brief, g.goods_type ".
			"FROM " .$ecs->table('goods'). " AS g ".
			"LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
			"ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' ".
			"WHERE g.is_delete = 0 AND g.is_on_sale = 1 AND g.is_alone_sale = 1 $attr_in "." and g.area_shop_price like '%".$area_rate_id."%' ".$where.
			//"AND (( 1 " . $categories . $keywords . $brand . $min_price . $max_price . $intro . $outstock ." ) ".$tag_where." )";
	"ORDER BY $sort $order";

	$res = $db->SelectLimit($sql, 5, ($page - 1) * 5);
	
	$arr = array();
	while ($row = $db->FetchRow($res))
	{
		if(empty($row['goods_id']) || empty($row['goods_name']))
		{
			continue;
		}
		if ($row['promote_price'] > 0)
		{
			$promote_price = bargain_price($row['promote_price'], $row['promote_start_date'], $row['promote_end_date']);
		}
		else
		{
			$promote_price = 0;
		}

	
		$arr[$row['goods_id']]['goods_id']      = $row['goods_id'];
		if($display == 'grid')
		{
			$arr[$row['goods_id']]['goods_name']    = $row['goods_name'];
		}
		else
		{
			$arr[$row['goods_id']]['goods_name'] = $row['goods_name'];
		}
		$arr[$row['goods_id']]['type']          = $row['goods_type'];
		$arr[$row['goods_id']]['is_shipping']          = $row['is_shipping'];
		$arr[$row['goods_id']]['market_price']  = price_format($row['market_price']);
		if($_SESSION['area_rate_id'] > 0)
		{
			$shop_price_rate = get_price_area($row['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']);//取地区促销价格
			$arr[$row['goods_id']]['shop_price']  = price_format($shop_price_rate);
		}else
		{
			$arr[$row['goods_id']]['shop_price']    = price_format($row['shop_price']);
		}
		if($_SESSION['area_rate_id'] > 0 && $promote_price > 0 )
		{
			$promote_price_rate = get_price_area($row['goods_id'],0,'promote_price',0,0,$_SESSION['area_rate_id']);//取地区促销价格
			$arr[$row['goods_id']]['promote_price'] = $promote_price_rate > 0 ? price_format($promote_price_rate) : '';
		}else
		{
			$arr[$row['goods_id']]['promote_price'] = ($promote_price > 0) ? price_format($promote_price) : '';
		}
	
	
		$arr[$row['goods_id']]['goods_brief']   = $row['goods_brief'];
		$arr[$row['goods_id']]['goods_thumb']   = get_image_path($row['goods_id'], $row['goods_thumb'], true);
		$arr[$row['goods_id']]['goods_img']     = get_image_path($row['goods_id'], $row['goods_img']);
		$arr[$row['goods_id']]['url']           = build_uri('goods', array('gid' => $row['goods_id']), $row['goods_name']);
		$sql = "SELECT COUNT(*) AS total_order, SUM(g.goods_number) AS total_goods " .
				"FROM " . $GLOBALS['ecs']->table('order_info') . " AS o, " .
				$GLOBALS['ecs']->table('order_goods') . " AS g " .
				" WHERE o.order_id = g.order_id " .
				" AND g.goods_id =".$row['goods_id'] .
				" AND (o.order_status = " . OS_CONFIRMED . " OR o.order_status = " . OS_UNCONFIRMED . " OR o.order_status = 5)";
		$rest = $GLOBALS['db']->getRow($sql);
		$arr[$row['goods_id']]['total_order'] = $rest['total_order'];
		if(empty($rest['total_goods']))
		{
			$rest['total_goods'] = 0;
		}
		$arr[$row['goods_id']]['total_goods'] = $rest['total_goods'];

	}
	/*if($display == 'grid')
	{
		if(count($arr) % 2 != 0)
		{
			$arr[] = array();
		}
	}
	var_dump($arr);*/

	if(empty($arr)){
		$re = false;
		$arr = '';
	}else{
		$re = true;
	}

	$results = array('result'=>$re,'data'=>$arr);
	exit(json_encode($results));
}
//var_dump($arr);die();
   



?>