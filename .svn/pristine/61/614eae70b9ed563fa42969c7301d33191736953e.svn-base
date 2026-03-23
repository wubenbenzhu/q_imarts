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

$rate_areaid = $_REQUEST['rate_areaid']; //地区
$app_user_rank = $_REQUEST['app_user_rank'];//用户等级
$app_discount = $_REQUEST['app_discount'];//用户等级折扣
$type = $_REQUEST['type']; //类型


if(!empty($_SESSION['area_rate_id']))
{
	
	if($type == 'goods_info')//商品详情信息
	{
		$goods_id = $_REQUEST['goods_id'];
		/* 获得商品的信息 */
		$goods = get_goods_info($goods_id);

		//收藏数量
		$sql = "select count(*) from ".$GLOBALS['ecs']->table('collect_goods')." where goods_id=".$goods_id;
		$goods['collect_goods'] = $GLOBALS['db']->getOne($sql);

		//用户是否有收藏
		$goods['is_collect'] = 0;
		if($_SESSION['user_id'] > 0){
			$sql = "SELECT COUNT(*) FROM " .$GLOBALS['ecs']->table('collect_goods') .
				" WHERE user_id='$_SESSION[user_id]' AND goods_id = '$goods_id'";
			if ($GLOBALS['db']->getOne($sql) > 0)
			{
				$goods['is_collect'] = 1;
			}
		}
		$goods['promotion'] = get_promotion_info($goods_id);//促销信息
		$goods['fittings'] = get_goods_fittings_one($goods_id); // 配件
		
		//$goods['goods_desc'] = str_replace(PHP_EOL, '', $goods['goods_desc']);
		//$goods['goods_desc'] = str_replace('<img src="/images/', '', $goods['goods_desc']);

		$results = array('result'=>'true','data'=>$goods);
	//var_dump($_SERVER,ROOT_PATH,$goods);

		exit(json_encode($results));

	}elseif($type == 'promote_info')//促销商品信息
	{
		$page =$_REQUEST['page'];
		if(!$page){
			$results = array('result'=>'false', 'data'=>'缺少必要的页数');
			exit($json->encode($results));
		}
		
		$size = 12;
		$sizebig = ($page - 1) * $size;
		
		$promote_list = get_promote_goods1(" limit $sizebig,$size");				

		$results = array('result'=>'true','data'=>$promote_list);
		exit(json_encode($results));
	}
	elseif($type == 'package_info')//热销商组合
	{
		$page =$_REQUEST['page'];
		if(!$page){
			$results = array('result'=>'false', 'data'=>'缺少必要的页数');
			exit($json->encode($results));
		}
		$package_list = get_package_list($page);
		if($package_list ==''){
			$results = array('result'=>'true','data'=>array());
		    exit(json_encode($results));
		}

		$results = array('result'=>'true','data'=>$package_list);
		exit(json_encode($results));
	}
	elseif($type == 'volume_info')//件数优惠
	{
		$page =$_REQUEST['page'];
		if(!$page){
			$results = array('result'=>'false', 'data'=>'缺少必要的页数');
			exit($json->encode($results));
		}
		$volume_list = get_volume_list($page);

		$results = array('result'=>'true','data'=>$volume_list);
		exit(json_encode($results));
	}
	elseif($type == 'gallery')//商品相册
	{
		$goods_id = $_REQUEST['goods_id'];
		$gallery = get_goods_gallery($goods_id);
		//var_dump($gallery);die();
		$results = array('result'=>'true','data'=>$gallery);

		exit(json_encode($results));
	}
	elseif($type == 'goods_info_attr') //全部属性方法
	{
		$goods_id = $_REQUEST['goods_id'];
		$attr = get_goods_properties($goods_id);
		$sql = "select goods_attr from ".$GLOBALS['ecs']->table('products')." where goods_id=$goods_id and areaid=0";
		$rep = $GLOBALS['db']->getAll($sql);
		$attr_arry = array();
		foreach($rep as $k=>$v){
			$attr_arry[$k]=$v['goods_attr'];
		}
		$attr['attr_list'] = $attr_arry;

		$att_t = array();
		$i=1;
		foreach($attr['spe'] as $k){
			$att_t[$i]=$k;
			$i++;
		}
		//var_dump($att_t);
		$attr['spe'] = $att_t;
		//var_dump($attr_arry);
		//var_dump($attr);die();
		$results = array('result'=>'true','data'=>$attr);

		exit(json_encode($results));
	}
	elseif($type == 'goods_attr')//属性类型排序
	{
		$goods_id = $_REQUEST['goods_id'];
		$sql = "SELECT goods_attr FROM ".$ecs->table('products')." WHERE goods_id=".$goods_id;

		$attr = $GLOBALS['db']->getOne($sql);
		$attr_list = explode("|",$attr);
		$attr_info = array();
		foreach($attr_list as $value){
			$sql = "select a.attr_id,a.attr_name,a.attr_type from ".$GLOBALS['ecs']->table('goods_attr')." as g, ".$GLOBALS['ecs']->table('attribute')." as a where g.attr_id=a.attr_id and g.goods_attr_id=".$value;
			$attr_info[] = $GLOBALS['db']->getRow($sql);
		}
		//var_dump($attr_info);
		if(empty($attr_info)){
			$attr_info = '';
		}

		$results = array('result'=>'true','data'=>$attr_info);

		exit(json_encode($results));
	}
	elseif($type == 'product_info_attr')//设置不现实的属性方法
	{
		$goods_id = $_REQUEST['goods_id'];
		$sql = "SELECT goods_attr FROM ".$ecs->table('products')." WHERE goods_id=".$goods_id." AND areaid=0 AND product_status=0 ";
		$no_attr = $db->getAll($sql);
		//var_dump($no_attr);die();
		$results = array('result'=>'true','data'=>$no_attr);

		exit(json_encode($results));
	}elseif ($type == 'volume')//该商品的件数优惠显示
	{
		$goods_id = $_REQUEST['goods_id'];
		$product_sn = $_REQUEST['product_sn'];
		if(!empty($product_sn))
		{
			$product_sn = 0;
		}
		$volume = get_volume_price_list($goods_id, '1',$product_sn );
		//var_dump($volume);die();
		$results = array('result'=>'true','data'=>$volume);

		exit(json_encode($results));
	}
	elseif ($type == 'linked_goods')//關聯商品
	{
		$goods_id = $_REQUEST['goods_id'];
		/* 获得商品的信息 */
		$linked_goods = get_linked_goods1($goods_id);

		$results = array('result'=>'true','data'=>$linked_goods);
		//var_dump($_SERVER,ROOT_PATH,$goods);
		exit(json_encode($results));
	}
	elseif ($type == 'user_rank_prices')//获得指定商品的各会员等级对应的价格
	{
		$goods_id = $_REQUEST['goods_id'];
		/* 获得商品的信息 */
		$shop_price = get_price_area($goods_id,0,'shop_price',0,0,$rate_areaid);//取地区价格
		$list = get_user_rank_prices($goods_id,$shop_price);

		$results = array('result'=>'true','data'=>$list);
		//var_dump($_SERVER,ROOT_PATH,$goods);
		exit(json_encode($results));
	}
	/*
	 * 搜索商品
	 *
	 * */
	elseif ($type == 'search_goods' ){
			//重写。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。。
	}

	/* 搜索商品  ID 商品名
	* http://115.160.142.214/webpostest/api/goods_api.php?type=sea_goods&keyword=X
	* */
	elseif ($type == 'sea_goods' )
	{
		$keyword = $_GET['keyword'];
		$sql = "SELECT goods_id AS id, goods_name AS name FROM " . $GLOBALS['ecs']->table('goods') .
			" WHERE goods_name LIKE '%" . mysql_like_quote($keyword) . "%' LIMIT 50";
		$arr = $GLOBALS['db']->getAll($sql);
		if(empty($arr)){
			$arr=array();
		}
		$results = array('result'=>'true','data'=>$arr);
		exit(json_encode($results));
	}
	/* 商品ID 属性组合
	* http://115.160.142.214/webpostest/api/goods_api.php?type=at_goods&goods_id=X
	* */
	elseif ($type == 'at_goods' ){
		$keyword = $_GET['goods_id'];
		$sql="select * from ".$GLOBALS['ecs']->table("products")." where goods_id = ".$keyword." and areaid = 0";//." and product_number > 0";
		$re_cat = $GLOBALS['db']->getAll($sql);
		foreach( $re_cat as $key=>$vre){
			if(empty($vre['goods_attr'])){
				$re_cat = array();
			}else{
				$re_cat[$key]['goods_attr'] = str_replace('|',',',$vre['goods_attr']);
				$re_cat[$key]['goods_attr_value'] = get_product_value($vre['goods_attr']);
			}
		}
		$results = array('result'=>'true','data'=>$re_cat);
		exit(json_encode($results));
	}

	else //促销活动new ,best ,hot
	{
		//$ad_list =  get_recommend_goods($type,'');

		$num = empty($_REQUEST['num']) ? 28 : intval($_REQUEST['num']);

		$ad_list =  get_recommend_goods($type,'',$num);

		//var_dump($ad_list);die();
		$results = array('result'=>'true','data'=>$ad_list);

		exit(json_encode($results));
	}
}
else
{
	$results = array('result'=>'false', 'data'=>'缺少必要的参数');
	exit($json->encode($results));
}




?>