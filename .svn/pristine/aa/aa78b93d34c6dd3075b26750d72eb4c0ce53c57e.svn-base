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
$act = $_REQUEST['type'];
$app_user_rank = $_REQUEST['app_user_rank'];//用户等级
$app_discount = $_REQUEST['app_discount'];//用户等级折扣
/*if($type==1)
{
	$category_list = get_categories_tree_app();
}

//var_dump($category_list[1]['cat_id']);die();
$results = array('result'=>'true', 'data'=>$category_list);
exit(json_encode($results));*/

//分类列表
if($act == 'cat_list'){
	$cat_id  = empty($_REQUEST['cat_id']) ? 0 : intval($_REQUEST['cat_id']);

	$category_list = get_categories_tree_app($cat_id,1);

	if(empty($category_list)){
		$results = array('result'=>'false', 'data'=>null);
	}else{
		$results = array('result'=>'true', 'data'=>$category_list);
	}

	exit(json_encode($results));
}
elseif($act == 'cat_goods'){  //shop_price click_count
	$cat_id = trim($_REQUEST['cat_id']);
	$brand = empty($_REQUEST['brand'])? 0:intval($_REQUEST['brand']);
	$size = empty($_REQUEST['size'])? 10:intval($_REQUEST['size']);
	$page = empty($_REQUEST['page'])? 1:intval($_REQUEST['page']);
	$sort = empty($_REQUEST['sort'])? 'goods_id':$_REQUEST['sort'];
	$order = empty($_REQUEST['order_by'])? 'desc':$_REQUEST['order_by'];
	$areaid = empty($_REQUEST['areaid'])? $_SESSION['area_rate_id']:intval($_REQUEST['areaid']);

	$catid_list = explode(',',$cat_id);
	$catid = array();
	foreach($catid_list as $v){
		$a=array();
		$ca = intval($v);
		$a = array_unique(array_merge(array($ca), array_keys(cat_list($ca, 0, false))));//var_dump($a);
		$catid = array_unique(array_merge($catid, array_keys(cat_list($ca, 0, false))));
	}
//var_dump($catid);die();
	//$children = get_children($cat_id);
	if(empty($catid)){
		$results = array('result'=>'false', 'data'=>'');
		exit(json_encode($results));
	}

	$children = 'g.cat_id ' . db_create_in($catid);

	$list = category_get_goods_app($children,$areaid,$brand,$size,$page,$sort,$order);

	/* 品牌筛选 */

	$sql = "SELECT b.brand_id, b.brand_name, COUNT(*) AS goods_num ".
		"FROM " . $GLOBALS['ecs']->table('brand') . "AS b, ".
		$GLOBALS['ecs']->table('goods') . " AS g LEFT JOIN ". $GLOBALS['ecs']->table('goods_cat') . " AS gc ON g.goods_id = gc.goods_id " .
		"WHERE  ($children OR " . 'gc.cat_id ' . db_create_in(array_unique(array_merge(array($cat_id), array_keys(cat_list($cat_id, 0, false))))) . ") AND b.is_show = 1 " .
		" AND g.is_on_sale = 1 AND g.is_alone_sale = 1 AND g.is_delete = 0   and b.brand_id = g.brand_id ".
		"GROUP BY b.brand_id HAVING goods_num > 0 ORDER BY b.sort_order, b.brand_id ASC";

	$brands = $GLOBALS['db']->getAll($sql);

	if(empty($list)){
		$results = array('result'=>'false', 'data'=>null,'brands'=>null);
	}else{
		$arr = array();
		foreach($list as $v){
			$arr[]=$v;
		}
		$results = array('result'=>'true', 'data'=>$arr,'brands'=>$brands);
	}
	exit(json_encode($results));
}

elseif($act == 'keywords'){
	if (!empty($GLOBALS['_CFG']['search_keywords']))
	{
		$searchkeywords = explode(',', trim($GLOBALS['_CFG']['search_keywords']));
	}
	else
	{
		$searchkeywords = array();
	}
	$arr_list = array();
	foreach($searchkeywords as $v){
		$arr_list[]['name']=$v;
	}
	$results = array('result'=>'true', 'data'=>$arr_list);

	exit(json_encode($results));
}

/**
 * 获得分类下的商品
 *
 * @access  public
 * @param   string  $children
 * @param   int  $brand
 * @param   int  $size
 * @param   int  $page
 * @param   string  $sort
 * @param   string  $order
 * @param   int  $areaid
 * @return  array
 */
function category_get_goods_app($children,$areaid=1, $brand=0, $size=10, $page=1, $sort='goods_id', $order='desc')
{
	$display = $GLOBALS['display'];
	$where = "g.is_on_sale = 1 AND g.is_alone_sale = 1 AND ".
		"g.is_delete = 0 AND ($children OR " . get_extension_goods($children) . ')';

	if ($brand > 0)
	{
		$where .=  "AND g.brand_id=$brand ";
	}
	if($areaid>0){
		$where .= " and g.area_shop_price like '%".$areaid."%'"; //显示该地区价格
	}
	if($sort == 'price'){
		$where .= " and p.price_type='market_price' and p.areaid=0 AND p.areaid_rate='".$areaid."'";
	}
	/* 获得商品列表 */
	$sql = 'SELECT g.goods_id, g.goods_name, g.goods_name_style, g.market_price, g.is_new, g.is_best, g.is_hot, g.is_shipping, g.shop_price ,g.click_count, ' .
		" g.promote_price, g.goods_type, " . 'g.promote_start_date, g.promote_end_date, g.goods_brief, g.goods_thumb , g.goods_img ' .
		'FROM ' . $GLOBALS['ecs']->table('goods') . ' AS g ' ;

	if($sort == 'price'){
		$where .= " and p.price_type='market_price' and p.areaid=0 AND p.areaid_rate='".$areaid."'";
		$sql .= 'LEFT JOIN ' . $GLOBALS['ecs']->table('price_area') . ' AS p ' .
			"ON  p.goods_id=g.goods_id  " .
			"WHERE $where ORDER BY $sort $order ";
	}else{
		$sql .= "WHERE $where ORDER BY $sort $order ";
	}


	$res = $GLOBALS['db']->selectLimit($sql, $size, ($page - 1) * $size);

	$arr = array();
	while ($row = $GLOBALS['db']->fetchRow($res))
	{

		$promote_price = bargain_price($row['promote_price'], $row['promote_start_date'], $row['promote_end_date']);
		if($promote_price > 0)
		{
			//$_SESSION['area_rate_id']

			if($areaid > 0)
			{
				$promote_price = get_price_area($row['goods_id'],0,'promote_price',0,0,$areaid);//取地区促销价格
			}
		}


		$arr[$row['goods_id']]['goods_id']         = $row['goods_id'];
		if($display == 'grid')
		{
			$arr[$row['goods_id']]['goods_name']       = $row['goods_name'];
		}
		else
		{
			$arr[$row['goods_id']]['goods_name']       = $row['goods_name'];
		}
		$properties = get_goods_properties($row['goods_id']);  // 获得商品的规格和属性
		foreach ($properties['spe'] as $key=>$value)
		{
			foreach ($value['values'] as $v)
			{
				if($v['css'] == 1)
				{
					$properties['spe'][$key]['va'] = $v['id'];
				}
			}
		}
		$arr[$row['goods_id']]['name']             = $row['goods_name'];
		$arr[$row['goods_id']]['goods_brief']      = $row['goods_brief'];
		$arr[$row['goods_id']]['goods_style_name'] = add_style($row['goods_name'],$row['goods_name_style']);

		if($areaid > 0)
		{
			//$sql = "SELECT price FROM ".$GLOBALS['ecs']->table('price_area')."  WHERE  (price_type='volume_price' or price_type='sn_volume_price') and goods_id=".$row['goods_id']." and areaid=0 and areaid_rate=".$_SESSION['area_rate_id']." order by price " ;
			$now = gmtime();
			$sql="select p.price as price from ".$GLOBALS['ecs']->table('price_area')." as p, ".$GLOBALS['ecs']->table('goods')." as g  where p.goods_id =".$row['goods_id'].
				" and p.areaid_rate =".$areaid." and p.areaid = 0 and g.goods_id=p.goods_id and  g.volume_start_date <= $now and g.volume_end_date >= $now  and (p.price_type = 'volume_price' or p.price_type = 'sn_volume_price')"." order by price ";

			$goods_list_num = $GLOBALS['db']->getOne($sql);

			$shop_price_rate = get_price_area($row['goods_id'],0,'shop_price',0,0,$areaid);//取地区价格
			if ($shop_price_rate>$goods_list_num&&$goods_list_num!=0) {
				$shop_price_rate = $goods_list_num;
			}
			$arr[$row['goods_id']]['shop_price_c'] = $shop_price_rate;
			$arr[$row['goods_id']]['shop_price']   = price_format($shop_price_rate);
			$market_price_rate = get_price_area($row['goods_id'],0,'market_price',0,0,$areaid);
			$arr[$row['goods_id']]['market_price'] = price_format($market_price_rate);
			if($promote_price > 0){
				$promote_price_rate = get_price_area($row['goods_id'],0,'promote_price',0,0,$areaid);
				$arr[$row['goods_id']]['promote_price']    = price_format($promote_price_rate);
				$arr[$row['goods_id']]['promote_price_c'] = $promote_price_rate;
			}else{
				$arr[$row['goods_id']]['promote_price']    = '';
			}
		}else
		{
			$arr[$row['goods_id']]['market_price']     = price_format($row['market_price']);
			$arr[$row['goods_id']]['shop_price']       = price_format($row['shop_price']);
			$arr[$row['goods_id']]['promote_price']    = ($promote_price > 0) ? price_format($promote_price) : '';
		}
		$now = gmtime();
		$sql_v="select sum(price) from ".$GLOBALS['ecs']->table('price_area')." as p, ".$GLOBALS['ecs']->table('goods')." as g  where p.goods_id =".$row['goods_id'].
			" and p.areaid_rate =".$areaid." and p.areaid = 0 and g.goods_id=p.goods_id and  g.volume_start_date <= $now and g.volume_end_date >= $now  and (p.price_type = 'volume_price' or p.price_type = 'sn_volume_price')";

		$volume_type = $GLOBALS['db']->getOne($sql_v);
		if($volume_type > 0){
			$arr[$row['goods_id']]['volume_type'] = 1;
		}


		$sql_g="select sum(p.price) from ".$GLOBALS['ecs']->table('price_area')." as p, ".$GLOBALS['ecs']->table('goods_activity')." as f where p.goods_id = ".$row['goods_id'].
			" and p.price_type = 'group_price' and p.hd_id = f.act_id and f.act_type = 1 and f.start_time >= ".$now." and f.end_time <= ".$now." and p.areaid_rate =".$areaid.
			" and p.areaid = 0 and f.areaid like '%".$areaid."%'";

		$group_type = $GLOBALS['db']->getOne($sql_g);

		if($group_type > 0){
			$arr[$row['goods_id']]['group_type'] = 1;
		}
		if($volume_type >0 || $group_type >0 || $promote_price > 0 || $row['is_shipping']>0){
			$arr[$row['goods_id']]['actp_type'] = 1;
		}
		$arr[$row['goods_id']]['is_shipping']      = $row['is_shipping'];
		$arr[$row['goods_id']]['is_new']      = $row['is_new'];
		$arr[$row['goods_id']]['is_best']      = $row['is_best'];
		$arr[$row['goods_id']]['is_hot']      = $row['is_hot'];
		$arr[$row['goods_id']]['type']             = $row['goods_type'];
		$arr[$row['goods_id']]['goods_thumb']      = get_image_path_app($row['goods_id'], $row['goods_thumb'], true);
		$arr[$row['goods_id']]['goods_img']        = get_image_path_app($row['goods_id'], $row['goods_img']);
		$arr[$row['goods_id']]['url']              = build_uri('goods', array('gid'=>$row['goods_id']), $row['goods_name']);
		$gallery_list = get_goods_gallery_app($row['goods_id']); // 商品相册
		$gallery_list_one = array();
		$gallery_list_tow = array();
		foreach ($gallery_list as $key=>$value)
		{
			if($key<6)
			{
				$gallery_list_one[$key] = $value;
			}else
			{
				$gallery_list_tow[$key] = $value;
			}
		}
		$arr[$row['goods_id']]['pictures']         = $gallery_list_one; // 商品相册
		$arr[$row['goods_id']]['pictures_t']         = $gallery_list_tow; // 商品相册
		$arr[$row['goods_id']]['properties']       = $properties['pro']; // 商品属性
		$arr[$row['goods_id']]['specification']    = $properties['spe']; // 商品规格

		//商品地区数量
		$sql = "select areaid from ".$GLOBALS['ecs']->table('area')." where AreaExchangeRateId = ".$areaid;
		$area_list = $GLOBALS['db']->getAll($sql);

		$area_list_t = array();
		if(count($area_list) > 0){
			if(count($area_list) == 1){
				$area_value = "(". $area_list[0]['areaid'].")";
			}else{
				foreach ($area_list as $key=>$value)
				{
					$area_list_t[$key] = $value['areaid'];
				}
				$area_value = "(". implode(",",$area_list_t).")";

			}
		}else{
			$area_value = "(0)";
		}

		$sql = "select sum(product_number) from ".$GLOBALS['ecs']->table('products')." where areaid in ".$area_value." and goods_id=".$row['goods_id'];

		$arr[$row['goods_id']]['number']    = $GLOBALS['db']->getOne($sql);
	}

	return $arr;
}


?>