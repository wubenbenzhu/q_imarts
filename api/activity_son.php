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

$step = $_REQUEST['step'];

/*
 * 显示某个活动的所有商品列表
* http://115.160.142.214/webpostest/api/activity_son.php?step=show_goods&id=X
* */
if($step == 'show_goods'){
	
	/* 取得用户等级 */
	$user_rank_list = array();
	$user_rank_list[0] = $_LANG['not_user'];
	$sql = "SELECT rank_id, rank_name FROM " . $GLOBALS['ecs']->table('user_rank');
	$res = $GLOBALS['db']->query($sql);
	
	while ($row = $GLOBALS['db']->fetchRow($res)) {
		$user_rank_list[$row['rank_id']] = $row['rank_name'];
	}
	
	$act_idc = $_REQUEST['id'];
	if(!$act_idc){
		$results = array('result'=>'false','data'=>'缺少活动id');
		exit(json_encode($results));
	}
	
	$page = isset($_REQUEST['page']) ? intval($_REQUEST['page']) : 1;
	$size = isset($_REQUEST['size']) ? intval($_REQUEST['size']) : 12;
	// 开始工作
	
	$sql = "SELECT * FROM " . $GLOBALS['ecs']->table('favourable_activity'). " where act_id = ".$act_idc ." and ".gmtime()." >= start_time and ".gmtime()."<= end_time and areaid like '%".$_SESSION['area_rate_id']."%'"." limit 1 ";
	
	$res = $GLOBALS['db']->query($sql);
	$pan = $GLOBALS['db']->getOne($sql);
	
	if(empty($pan))
	{
		$results = array('result'=>'false','data'=>'没有找到相关记录');
		exit(json_encode($results));
	}
	$list = array();
	
	while ($row = $GLOBALS['db']->fetchRow($res)) {
		//买几送几列表。
		$row['buy'] = unserialize($row['buy']);
		$row['gift'] = unserialize($row['gift']);
		foreach ($row['gift'] as $kk=>$vv)
		{
			
			$gallery_list = get_goods_gallery($vv['id']); // 商品相册
			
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
			$sql = " SELECT goods_thumb FROM ".$GLOBALS['ecs']->table('goods')." WHERE goods_id=".$vv['id'];
			$goods_thumb = $GLOBALS['db']->getOne($sql);
			$row['gift'][$kk]['goods_thumb']      = get_image_path($vv['id'], $goods_thumb, true);
			$row['gift'][$kk]['pictures']         = $gallery_list_one; // 商品相册
			$row['gift'][$kk]['pictures_t']         = $gallery_list_tow; // 商品相册
			$properties = get_goods_properties($vv['id']);  // 获得商品的规格和属性
			$row['gift'][$kk]['properties'] = $properties['spe'];
			$row['gift'][$kk]['url']              = build_uri('goods', array('gid'=>$vv['id']), $vv['name']);
		}
		$i = 0;
		$zk = array();
		$total = array();
		foreach ($row['buy'] as $keys=>$values)
		{
		
			$row['buys'][$i]['buy'] = $keys;
			$row['buys'][$i]['song'] = $values;

			if($row['act_type'] == 4)
			{
				$zk[$keys] = $values;
			}
			if($row['act_type'] == 5)
			{
				foreach ($values as $kt=>$vt)
				{
					if($kt == 'buy')
					{
						$total[$keys]['buy'] = $vt;
						
					}
					if($kt == $_SESSION['area_rate_id'])
					{
						
						$pj = $vt/$row['buy'][$keys]['buy'];
						
						$total[$keys]['pj_price'] = price_format($pj);
						$total[$keys]['price'] = price_format($vt);
					}
				}
				
			}
			$i++;
		}
		
		$row['start_time'] = local_date('Y-m-d H:i', $row['start_time']);
		$row['end_time'] = local_date('Y-m-d H:i', $row['end_time']);
	
		//享受优惠会员等级
		$user_rank = explode(',', $row['user_rank']);
		$row['user_rank'] = array();
		foreach ($user_rank as $val) {
			if (isset($user_rank_list[$val])) {
				$row['user_rank'][] = $user_rank_list[$val];
			}
		}
		//优惠范围类型、内容
		if ($row['act_range'] != FAR_ALL && !empty($row['act_range_ext'])) {
			if ($row['act_range'] == FAR_CATEGORY) {
				$row['act_range'] = $_LANG['far_category'];
				$row['program'] = 'category.php?id=';
				$sql = "SELECT cat_id AS id, cat_name AS name FROM " . $GLOBALS['ecs']->table('category') .
				" WHERE cat_id " . db_create_in($row['act_range_ext']);
			} elseif ($row['act_range'] == FAR_BRAND) {
				$row['act_range'] = $_LANG['far_brand'];
				$row['program'] = 'brand.php?id=';
				$sql = "SELECT brand_id AS id, brand_name AS name FROM " . $GLOBALS['ecs']->table('brand') .
				" WHERE brand_id " . db_create_in($row['act_range_ext']);
			} else {
				$row['act_range'] = $_LANG['far_goods'];
				$row['program'] = 'goods.php?id=';
				$sql = "SELECT goods_id AS id, goods_name AS name FROM " . $GLOBALS['ecs']->table('goods') .
				" WHERE goods_id " . db_create_in($row['act_range_ext']);
			}
			/* 获得商品列表 */
			
			$where = "g.is_on_sale = 1 AND g.is_alone_sale = 1 AND "."g.is_delete = 0"." AND  g.goods_id in(".$row['act_range_ext'].") ";
			$sql = 'SELECT g.goods_id, g.goods_name, g.goods_name_style, g.market_price, g.is_new, g.is_best, g.is_hot, g.is_shipping, g.shop_price AS org_price, ' .
					"IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS shop_price, g.promote_price, g.goods_type, " .
					'g.promote_start_date, g.promote_end_date, g.goods_brief, g.goods_thumb , g.goods_img ' .
					'FROM ' . $GLOBALS['ecs']->table('goods') . ' AS g ' .
					'LEFT JOIN ' . $GLOBALS['ecs']->table('member_price') . ' AS mp ' .
					"ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' " .
					"WHERE ".$where." order by goods_id desc ";
			$sqlcount = 'SELECT count(g.goods_id) '.
			 'FROM ' . $GLOBALS['ecs']->table('goods') . ' AS g ' .
			'LEFT JOIN ' . $GLOBALS['ecs']->table('member_price') . ' AS mp ' .
			"ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' " .
			"WHERE ".$where;
			$counts = $GLOBALS['db']->getOne($sqlcount);
			$row['counts'] = $counts;
			$pager  = get_pager('activity_son.php', array('step' => 'show_goods','id'=>$act_idc), $counts, $page,$size);
			$ress = $GLOBALS['db']->SelectLimit($sql, $pager['size'], $pager['start']);

			$arr = array();
			while ($rows = $GLOBALS['db']->fetchRow($ress))
			{
				$arr[$rows['goods_id']]['goods_id']         = $rows['goods_id'];
				$arr[$rows['goods_id']]['goods_name']       = $rows['goods_name'];
				$properties = get_goods_properties($rows['goods_id']);  // 获得商品的规格和属性
				
				$arr[$rows['goods_id']]['name']             = $rows['goods_name'];
				if($_SESSION['area_rate_id'] > 0)
				{
					$shop_price_rate = get_price_area($rows['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']);//取地区价格
					if($row['act_type'] == 4)
					{
						foreach ($zk as $zks=>$zv)
						{
							$arr[$rows['goods_id']]['shop_price_c_z'][$zv]['shop'] = price_format($shop_price_rate*($zv/10));
							$arr[$rows['goods_id']]['shop_price_c_z'][$zv]['zk'] = $zv;
							$arr[$rows['goods_id']]['shop_price_c_z'][$zv]['zk_s'] = $zks;
						}	
					}
					
					
					$arr[$rows['goods_id']]['shop_price_c'] = $shop_price_rate;
					$arr[$rows['goods_id']]['shop_price']   = price_format($shop_price_rate);
				}else
				{
					$arr[$rows['goods_id']]['shop_price']       = price_format($rows['shop_price']);
				}
				$now = gmtime();
				$arr[$rows['goods_id']]['is_shipping']      = $rows['is_shipping'];
				$arr[$rows['goods_id']]['type']             = $rows['goods_type'];
				$arr[$rows['goods_id']]['goods_thumb']      = get_image_path($rows['goods_id'], $rows['goods_thumb'], true);
				$arr[$rows['goods_id']]['goods_img']        = get_image_path($rows['goods_id'], $rows['goods_img']);
				$arr[$rows['goods_id']]['url']              = build_uri('goods', array('gid'=>$rows['goods_id']), $rows['goods_name']);
				$gallery_list = get_goods_gallery($rows['goods_id']); // 商品相册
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
				$arr[$rows['goods_id']]['pictures']         = $gallery_list_one; // 商品相册
				$arr[$rows['goods_id']]['pictures_t']         = $gallery_list_tow; // 商品相册
				$arr[$rows['goods_id']]['properties']       = $properties['pro']; // 商品属性
				$arr[$rows['goods_id']]['specification']    = $properties['spe']; // 商品规格
			}
			$act_range_ext = $arr;
	
			$row['act_range_ext'] = $act_range_ext;
		} else {
			$row['act_range'] = $_LANG['far_all'];
		}

		$list[] = $row;
	}
	
	$list =    array_reverse(multi_array_sort($list,'pan_num'));
	
	$list[0]['favourable_note'] = trim($list[0]['favourable_note']);
	$list[0]['favourable_note'] = explode("\r\n", $list[0]['favourable_note']);

	$results = array('result'=>'true','data'=>$list[0]);
	exit(json_encode($results));
}


/*选择商品，提交选择
* activity_son.php?step=add_to_flowcart', 'goods=' + goodstring +'&buy='+buy+'&act_id='+actid+'&pan='+pan
* goods    => 獲取購物車ID（rec_id）以及參與數量 ,例如"16644_3,"注意如果后面逗号没参数，逗号要保留
* buy      => 具體買几的值
* act_id   => act_id
* pan      => pan_song 是否有赠品
* */
if($step == 'add_to_flowcart'){

	$result = array('result' => true);
	$goods_string = $_REQUEST['goods']; //购物车参与该活动列表
	$goods_string = substr($goods_string,0,strlen($goods_string)-1);
	$goods_string = explode(',', $goods_string);
	$buy = $_REQUEST['buy'];//买几值
	$act_id = $_REQUEST['act_id'];//活动ID
	$pan = $_REQUEST['pan'];//判断是否有赠品
	/*$re['goods'] = $goods_string;
	$re['buy'] = $buy;
	$re['act_id'] = $act_id;
	$re['pan'] = $pan;
	$results = array('result'=>'true','data'=>$re);
	exit(json_encode($results));*/

	$sql = "SELECT act_type,buy,act_name FROM ".$ecs->table('favourable_activity')." WHERE act_id=".$act_id;
	$act_type = $db->getRow($sql);
	$buy_list = unserialize($act_type['buy']);
	$song = 0; //查看送的值
	foreach ($buy_list as $key=>$value)
	{

		if($key==$buy)
		{

			$song = $value;
		}
	}

	if($act_type['act_type'] == 3)//買几送几設置
	{
		if($pan == 1)//设置有赠品
		{
			foreach ($goods_string as $k=>$v)
			{
				$goodsinfo = explode('_', $v);
				$goods_wuz = $goods_wuz.$goodsinfo[0].',';
			}
			$goods_wuz = $goods_wuz.'0';
			$sql = " SELECT * FROM ".$ecs->table('cart')." WHERE rec_id in(".$goods_wuz.") ";
			$cart_list_wuz = $db->getAll($sql);

			//插入赠送商品，减少购物车正常商品的数量
			$zengsongss = array(
				'session_id'    => SESS_ID,
				'act_id'       => $act_id,
				'buy_goods_id'      => 0,
				'buy'      => $buy,
				'song'    => $song,
				'ysong'    => 0,
				'is_finish'  => 0

			);
			$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('cart_activity'), $zengsongss, 'INSERT');
			$id = $GLOBALS['db']->insert_id();

			$song_goods = array();
			foreach ($cart_list_wuz as $key=>$value)
			{
				foreach ($goods_string as $k=>$v)
				{
					$goodsinfo = explode('_', $v);

					if($goodsinfo[0] === $value['rec_id'])
					{
						$can_song = $goodsinfo[1];
					}
				}

				$sql = " SELECT price FROM ".$GLOBALS['ecs']->table('price_area')." WHERE goods_id=".$value['goods_id']." AND price_type='shop_price' and  areaid=".$_SESSION['area_rate_id']." GROUP BY goods_id ";
				$price_yuan = $db->getOne($sql);
				if(!empty($value['goods_attr_id']))
				{
					$sql = " SELECT sum(price) FROM ".$GLOBALS['ecs']->table('price_area')." WHERE goods_id=".$value['goods_id']." and areaid=".$_SESSION['area_rate_id']." and price_type='attr_price' and hd_id in(".$value['goods_attr_id'].") ";
					$price_arrt = $db->getOne($sql);
				}else
				{
					$price_arrt = 0;
				}
				$price_que = $price_arrt + $price_yuan;
				if($price_que!=$value['goods_price'])
				{
					$bf_goods_cart = $value;
					$goods_cart = $bf_goods_cart;

					$goods_cart['goods_price'] = $price_que;
					$goods_cart['goods_number'] = $can_song;
					$goods_cart['zengsong'] = 0;
					$goods_cart['is_jianshu'] = 1;
					$goods_cart['song_buy'] = $buy;
					$goods_cart['activity_id'] = $act_id;
					$goods_cart['carta_id'] = $id;
					$goods_cart['song_num'] = $can_song;
					$goods_cart['prec_id'] = $id;
					unset($goods_cart['rec_id']);
					$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('cart'), $goods_cart, 'INSERT');
					$nid = $GLOBALS['db']->insert_id();

					if($can_song>=$value['goods_number'])
					{
						$sql = "DELETE FROM " . $GLOBALS['ecs']->table('cart') . " WHERE rec_id=".$value['rec_id'];
						$GLOBALS['db']->query($sql);
					}else
					{
						$bfnumber = $value['goods_number'] - $can_song;
						$sql = "UPDATE " . $GLOBALS['ecs']->table('cart') . " SET  goods_number = '".$bfnumber."' " .", carta_id = '".$bf_goods_cart['carta_id']."' " .
							" WHERE rec_id=".$bf_goods_cart['rec_id'];
						$GLOBALS['db']->query($sql);


						$product_sn = $GLOBALS['db']->getOne('select product_sn from '.$GLOBALS['ecs']->table('products')." where product_id=".$value['product_id']);
						$goods_price = get_final_price_new1($value['goods_id'],$bfnumber,true,$value['goods_attr_id'],$_SESSION['area_rate_id'],$product_sn);

						$sql = "UPDATE " . $GLOBALS['ecs']->table('cart') . " SET  goods_price=".$goods_price.
							" WHERE rec_id=".$value['rec_id'];
						$GLOBALS['db']->query($sql);
					}

					$song_goods[$key]['rec_id'] = $nid;
					$song_goods[$key]['goods_id'] = $bf_goods_cart['goods_id'];
					$song_goods[$key]['ysong'] = $can_song;
				}else
				{

					$cidd = '';
					//划出参与活动商品
					if($zeng_goods['carta_id']==0||empty($zeng_goods['carta_id']))
					{
						$cidd = $id;
					}else
					{
						$cidd = $zeng_goods['carta_id'].','.$id;
					}
					$song_numz = $can_song + $value['song_num'];
					$sql = "UPDATE " . $GLOBALS['ecs']->table('cart') . " SET  song_num = '".$song_numz."' " .", carta_id = '".$cidd."' " .
						" WHERE rec_id=".$value['rec_id'];
					$GLOBALS['db']->query($sql);

					$song_goods[$key]['rec_id'] = $value['rec_id'];
					$song_goods[$key]['goods_id'] = $value['goods_id'];
					$song_goods[$key]['ysong'] = $can_song;
				}
			}
			//需要更新记录表信息
			$song_string = serialize($song_goods);
			$sql = "UPDATE " . $GLOBALS['ecs']->table('cart_activity') . " SET buy_goods_id ='".$song_string .
				"' WHERE recs_id = ".$id ;

			$GLOBALS['db']->query($sql);

		}else //取参与活动商品最便宜的几件送
		{

			$goods_wuz = '';
			foreach ($goods_string as $k=>$v)
			{
				$goodsinfo = explode('_', $v);
				$goods_wuz = $goods_wuz.$goodsinfo[0].',';
			}
			$goods_wuz = $goods_wuz.'0';
			$sql = " SELECT * FROM ".$ecs->table('cart')." WHERE rec_id in(".$goods_wuz.") ";
			$cart_list_wuz = $db->getAll($sql);
			$goods_ids= '';
			foreach ($cart_list_wuz as $ck=>$cv)
			{
				$goods_ids = $goods_ids.$cv['goods_id'].",";
			}
			$goods_ids = substr($goods_ids,0,strlen($goods_ids)-1);

			$sql = " SELECT price,goods_id FROM ".$GLOBALS['ecs']->table('price_area')." WHERE goods_id in(".$goods_ids.") AND price_type='shop_price' and  areaid=1 GROUP BY goods_id ";


			$goods_yprice = $GLOBALS['db']->getAll($sql); //取各个商品地区店售价
			foreach ($cart_list_wuz as $ck=>$cv)  //查询购物车货品列表属性价格
			{
				$cart_list_wuz[$ck]['attr_price'] = 0;
				if(!empty($cv['goods_attr_id']))
				{
					$sql = " SELECT sum(price) FROM ".$GLOBALS['ecs']->table('price_area')." WHERE goods_id=".$cv['goods_id']." and areaid=1 and price_type='attr_price' and hd_id in(".$cv['goods_attr_id'].") ";

					$cart_list_wuz[$ck]['attr_price'] = $GLOBALS['db']->getOne($sql);
				}
			}

			foreach ($cart_list_wuz as $ck=>$cv)//合并属性价格 用于排序哪个货品价格更便宜
			{
				foreach ($goods_yprice as $gk=>$gv)
				{
					if($cv['goods_id'] == $gv['goods_id'])
					{
						$cart_list_wuz[$ck]['attr_price']  = $cart_list_wuz[$ck]['attr_price']+$gv['price'];
					}
				}
			}
			$cart_list_wuz = array_sort($cart_list_wuz, 'attr_price','asc');//按价格排序

			$zengsong_s = $song;

			//插入赠送商品，减少购物车正常商品的数量
			$zengsongss = array(
				'session_id'    => SESS_ID,
				'act_id'       => $act_id,
				'buy_goods_id'      => 0,
				'buy'      => $buy,
				'song'    => $song,
				'ysong'    => $song,
				'is_finish'  => 1

			);

			$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('cart_activity'), $zengsongss, 'INSERT');
			$id = $GLOBALS['db']->insert_id();
			$c_id = $id;
			$song_goods = array();
			$can_song = 0;
			foreach ($cart_list_wuz as $key=>$value)
			{
				foreach ($goods_string as $k=>$v)
				{
					$goodsinfo = explode('_', $v);

					if($goodsinfo[0] === $value['rec_id'])
					{
						$can_song = $goodsinfo[1];
						//echo  $goodsinfo;

					}


				}

				$sql = " SELECT price FROM ".$GLOBALS['ecs']->table('price_area')." WHERE goods_id=".$value['goods_id']." AND price_type='shop_price' and  areaid=".$_SESSION['area_rate_id']." GROUP BY goods_id ";
				$price_yuan = $db->getOne($sql);
				if(!empty($value['goods_attr_id']))
				{
					$sql = " SELECT sum(price) FROM ".$GLOBALS['ecs']->table('price_area')." WHERE goods_id=".$value['goods_id']." and areaid=".$_SESSION['area_rate_id']." and price_type='attr_price' and hd_id in(".$value['goods_attr_id'].") ";
					$price_arrt = $db->getOne($sql);
				}else
				{
					$price_arrt = 0;
				}
				$price_que = $price_arrt + $price_yuan;
				$ccid = $value['rec_id'];
				$yuangoods_number = $value['goods_number'];
				$yuangoods_number = $yuangoods_number- $can_song;
				/*
				 *
				 * 需要插入该送的赠品。要用赠送数量来判断结束
				 * */
				$zeng_goods = $value;

				if($song>=0) //这里错误。22号修改。$song应该到这判断大于0
				{
					if($song>=$can_song)
					{
						$zeng_goods['goods_price'] = 0;
						$zeng_goods['goods_number'] = $can_song;
						$zeng_goods['zengsong'] = 1;
						$zeng_goods['song_buy'] = $buy;
						$zeng_goods['activity_id'] = $act_id;
						$zeng_goods['carta_id'] = $id;
						$zeng_goods['prec_id'] = $zeng_goods['rec_id'];



						unset($zeng_goods['rec_id']);

						$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('cart'), $zeng_goods, 'INSERT');

						if($yuangoods_number == 0)//该正常商品赠送完，要删除该记录
						{
							$sql = "DELETE FROM " . $GLOBALS['ecs']->table('cart') . " WHERE rec_id=".$value['rec_id'];
							$GLOBALS['db']->query($sql);
						}else //更新该商品赠送记录
						{
							$cidd = '';
							//划出参与活动商品
							if($zeng_goods['carta_id']==0||empty($zeng_goods['carta_id']))
							{
								$cidd = $id;
							}else
							{
								$cidd = $zeng_goods['carta_id'].','.$id;
							}

							$sql = "UPDATE " . $GLOBALS['ecs']->table('cart') . " SET  goods_number = '".$yuangoods_number."' " .", carta_id = '".$cidd."' " .
								" WHERE rec_id=".$value['rec_id'];
							$GLOBALS['db']->query($sql);
						}
					}else
					{
						$zeng_goods['goods_price'] = 0;
						$zeng_goods['goods_number'] = $song;
						$zeng_goods['zengsong'] = 1;
						$zeng_goods['song_buy'] = $buy;
						$zeng_goods['activity_id'] = $act_id;
						$zeng_goods['carta_id'] = $id;
						$zeng_goods['prec_id'] = $zeng_goods['rec_id'];


						unset($zeng_goods['rec_id']);
						if($song >0)
						{
							$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('cart'), $zeng_goods, 'INSERT');
						}
						$yuangoods_number = $yuangoods_number - $song+$can_song;
						if($yuangoods_number == 0)//该正常商品赠送完，要删除该记录
						{
							$sql = "DELETE FROM " . $GLOBALS['ecs']->table('cart') . " WHERE rec_id=".$value['rec_id'];
							$GLOBALS['db']->query($sql);
						}else //更新该商品赠送记录
						{
							if($price_que!=$value['goods_price'])
							{
								$bf_goods_cart = $value;
								$goods_cart = $bf_goods_cart;
								//$huanumber = $can_song - $song;
								$bfnumber = $yuangoods_number -($can_song-$song) ;
								$goods_cart['goods_price'] = $price_que;
								$goods_cart['goods_number'] = $can_song-$song;
								$goods_cart['zengsong'] = 0;
								$goods_cart['song_buy'] = $buy;
								$goods_cart['activity_id'] = $act_id;
								$goods_cart['carta_id'] = $id;
								$goods_cart['song_num'] = $can_song-$song;
								$goods_cart['is_jianshu'] = 1;
								$goods_cart['prec_id'] = $id;
								unset($goods_cart['rec_id']);
								$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('cart'), $goods_cart, 'INSERT');
								$ccid = $GLOBALS['db']->insert_id();
								if($bfnumber<= 0 )
								{
									$sql = "DELETE FROM " . $GLOBALS['ecs']->table('cart') . " WHERE rec_id=".$value['rec_id'];
									$GLOBALS['db']->query($sql);
								}else
								{


									$sql = "UPDATE " . $GLOBALS['ecs']->table('cart') . " SET  goods_number = '".$bfnumber."' " .", carta_id = '".$bf_goods_cart['carta_id']."' " .
										" WHERE rec_id=".$value['rec_id'];
									$GLOBALS['db']->query($sql);
									$product_sn = $GLOBALS['db']->getOne('select product_sn from '.$GLOBALS['ecs']->table('products')." where product_id=".$value['product_id']);
									$goods_price = get_final_price_new1($value['goods_id'],$bfnumber,true,$value['goods_attr_id'],$_SESSION['area_rate_id'],$product_sn);

									$sql = "UPDATE " . $GLOBALS['ecs']->table('cart') . " SET  goods_price=".$goods_price.
										" WHERE rec_id=".$value['rec_id'];
									$GLOBALS['db']->query($sql);
								}

							}else
							{
								$cidd = '';
								//划出参与活动商品
								if($zeng_goods['carta_id']==0||empty($zeng_goods['carta_id']))
								{
									$cidd = $id;
								}else
								{
									$cidd = $zeng_goods['carta_id'].','.$id;
								}
								$song_num = $zeng_goods['song_num']+$can_song-$song;
								$sql = "UPDATE " . $GLOBALS['ecs']->table('cart') . " SET  goods_number = '".$yuangoods_number."' " .", carta_id = '".$cidd."' " .
									", song_num = '".$song_num."' " .
									" WHERE rec_id=".$value['rec_id'];
								$GLOBALS['db']->query($sql);
							}
						}
						$cunshu = $can_song -$song;
						$song_goods[$key]['rec_id'] = $ccid;
						$song_goods[$key]['goods_id'] = $value['goods_id'];
						$song_goods[$key]['ysong'] = $cunshu;

					}
					$song = $song-$can_song;
					//$can_song = $song;

				}else
				{
					if($price_que!=$value['goods_price'])
					{
						$bf_goods_cart = $value;
						$goods_cart = $bf_goods_cart;
						$ccid11 = $goods_cart['rec_id'];
						$goods_cart['goods_price'] = $price_que;
						$goods_cart['goods_number'] = $can_song;
						$goods_cart['zengsong'] = 0;
						$goods_cart['song_buy'] = $buy;
						$goods_cart['activity_id'] = $act_id;
						$goods_cart['carta_id'] = $id;
						$goods_cart['song_num'] = $can_song;
						$goods_cart['is_jianshu'] = 1;
						$goods_cart['prec_id'] = $id;
						unset($goods_cart['rec_id']);
						$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('cart'), $goods_cart, 'INSERT');
						$ccid = $GLOBALS['db']->insert_id();

						if($can_song>=$value['goods_number'])
						{
							$sql = "DELETE FROM " . $GLOBALS['ecs']->table('cart') . " WHERE rec_id=".$value['rec_id'];
							$GLOBALS['db']->query($sql);
						}else
						{
							$bfnumber = $value['goods_number'] - $can_song;
							$sql = "UPDATE " . $GLOBALS['ecs']->table('cart') . " SET  goods_number = '".$bfnumber."' " .", carta_id = '".$bf_goods_cart['carta_id']."' " .
								" WHERE rec_id=".$value['rec_id'];
							$GLOBALS['db']->query($sql);
							$product_sn = $GLOBALS['db']->getOne('select product_sn from '.$GLOBALS['ecs']->table('products')." where product_id=".$value['product_id']);
							$goods_price = get_final_price_new1($value['goods_id'],$bfnumber,true,$value['goods_attr_id'],$_SESSION['area_rate_id'],$product_sn);

							$sql = "UPDATE " . $GLOBALS['ecs']->table('cart') . " SET  goods_price=".$goods_price.
								" WHERE rec_id=".$value['rec_id'];
							$GLOBALS['db']->query($sql);
						}


					}else
					{
						//更新划出已参与活动商品
						if($zeng_goods['carta_id']==0||empty($zeng_goods['carta_id']))
						{
							$zeng_goods['carta_id'] = $id;
						}else
						{
							$zeng_goods['carta_id']= $zeng_goods['carta_id'].','.$id;
						}
						$song_num = $zeng_goods['song_num']+$can_song;
						$sql = "UPDATE " . $GLOBALS['ecs']->table('cart') . " SET  song_num = '".$song_num."' " .", carta_id = '".$zeng_goods['carta_id']."' " .
							" WHERE rec_id=".$zeng_goods['rec_id'];

						$GLOBALS['db']->query($sql);
					}

					$song_goods[$key]['rec_id'] = $ccid;
					$song_goods[$key]['goods_id'] = $value['goods_id'];
					$song_goods[$key]['ysong'] = $can_song;
				}


			}
			//需要更新记录表信息
			$song_string = serialize($song_goods);
			$sql = "UPDATE " . $GLOBALS['ecs']->table('cart_activity') . " SET buy_goods_id ='".$song_string .
				"' WHERE recs_id = ".$c_id ;

			$GLOBALS['db']->query($sql);

		}
	}elseif ($act_type['act_type'] == 6)
	{

		//插入赠送商品，减少购物车正常商品的数量 $buy.'---11111111111111111111111111111111----'.$act_id.'===='.$_SESSION['area_rate_id']
		$zengsong = array(
			'session_id'    => SESS_ID,
			'act_id'       => $act_id,
			'buy_goods_id'      => 0,
			'buy'      => $buy,
			'song'    => 0,
			'ysong'    => $buy,
			'is_finish'  => 1

		);
		$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('cart_activity'), $zengsong, 'INSERT');
		$id = $GLOBALS['db']->insert_id();

		foreach ($goods_string as $k=>$v)
		{
			$goodsinfo = explode('_', $v);
			$goods_wuz = $goods_wuz.$goodsinfo[0].',';
		}
		$goods_wuz = $goods_wuz.'0';
		$sql = " SELECT * FROM ".$ecs->table('cart')." WHERE rec_id in(".$goods_wuz.") ";
		$cart_list_wuz = $db->getAll($sql);
		$goods_ids= '';
		foreach ($cart_list_wuz as $ck=>$cv)
		{
			$goods_ids = $goods_ids.$cv['goods_id'].",";
		}
		$goods_ids = substr($goods_ids,0,strlen($goods_ids)-1);

		$sql = " SELECT price,goods_id FROM ".$GLOBALS['ecs']->table('price_area')." WHERE goods_id in(".$goods_ids.") AND price_type='shop_price' and  areaid=1 GROUP BY goods_id ";


		$goods_yprice = $GLOBALS['db']->getAll($sql); //取各个商品地区店售价
		foreach ($cart_list_wuz as $ck=>$cv)  //查询购物车货品列表属性价格
		{
			$cart_list_wuz[$ck]['attr_price'] = 0;
			if(!empty($cv['goods_attr_id']))
			{
				$sql = " SELECT sum(price) FROM ".$GLOBALS['ecs']->table('price_area')." WHERE goods_id=".$cv['goods_id']." and areaid=1 and price_type='attr_price' and hd_id in(".$cv['goods_attr_id'].") ";

				$cart_list_wuz[$ck]['attr_price'] = $GLOBALS['db']->getOne($sql);
			}
		}

		foreach ($cart_list_wuz as $ck=>$cv)//合并属性价格 用于排序哪个货品价格更便宜
		{
			foreach ($goods_yprice as $gk=>$gv)
			{
				if($cv['goods_id'] == $gv['goods_id'])
				{
					$cart_list_wuz[$ck]['attr_price']  = $cart_list_wuz[$ck]['attr_price']+$gv['price'];
				}
			}
		}
		$cart_list_wuz = array_sort($cart_list_wuz, 'attr_price','asc');//按价格排序
		sort($buy_list);
		$zk_key = 0;

		foreach ($cart_list_wuz as $key=>$value)
		{

			$lin_number =0;

			foreach ($goods_string as $k=>$v)
			{
				$goodsinfo = explode('_', $v);

				if($goodsinfo[0]==$value['rec_id'])
				{
					$lin_number = $goodsinfo[1];
				}
			}

			$goods_cart = $value;
			$goods_number = $goods_cart['goods_number']-$goods_cart['song_num'];

			$bf_goods_cart = $goods_cart;
			$bf_goods_cart['goods_number'] = $bf_goods_cart['goods_number'] - $lin_number;//这个还得对应上数量

			$rec_id=$goods_cart['rec_id'];

			for ($i=1;$i<=$lin_number;$i++)
			{

				$goods_cart['goods_price'] = $value['attr_price']*$buy_list[$zk_key]/10;
				$goods_cart['goods_number'] = 1;
				$goods_cart['zengsong'] = 6;
				$goods_cart['song_buy'] = $buy;
				$goods_cart['activity_id'] = $act_id;
				$goods_cart['extension_code'] = 'package_buy_all'.$act_id;
				$goods_cart['carta_id'] = $id;
				$goods_cart['prec_id'] = $rec_id;
				unset($goods_cart['rec_id']);
				$zk_key= $zk_key+1;
				$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('cart'), $goods_cart, 'INSERT');
			}

			if($bf_goods_cart['carta_id']==0||empty($bf_goods_cart['carta_id']))
			{
				$bf_goods_cart['carta_id'] = $id;
			}else
			{
				$bf_goods_cart['carta_id']= $bf_goods_cart['carta_id'].','.$id;
			}

			if($bf_goods_cart['goods_number'] !=0)
			{
				$sql = "UPDATE " . $GLOBALS['ecs']->table('cart') . " SET  goods_number = '".$bf_goods_cart['goods_number']."' " .", carta_id = '".$bf_goods_cart['carta_id']."' " .
					" WHERE rec_id=".$bf_goods_cart['rec_id'];
				$GLOBALS['db']->query($sql);

				$product_sn = $GLOBALS['db']->getOne('select product_sn from '.$GLOBALS['ecs']->table('products')." where product_id=".$bf_goods_cart['product_id']);
				$goods_price = get_final_price_new1($bf_goods_cart['goods_id'],$bf_goods_cart['goods_number'],true,$bf_goods_cart['goods_attr_id'],$_SESSION['area_rate_id'],$product_sn);

				$sql = "UPDATE " . $GLOBALS['ecs']->table('cart') . " SET  goods_price=".$goods_price.
					" WHERE rec_id=".$bf_goods_cart['rec_id'];
				$GLOBALS['db']->query($sql);

			}else
			{
				$sql = "DELETE FROM " . $GLOBALS['ecs']->table('cart') . " WHERE rec_id=".$bf_goods_cart['rec_id'];
				$GLOBALS['db']->query($sql);
			}
		}

	}
	elseif($act_type['act_type'] == 5)//买几总价多少设置
	{
		$cun_zj =array();
		foreach ($buy_list as $key=>$value)
		{

			if($buy_list[$key]['buy'] ==$buy)
			{
				$cun_zj = $buy_list[$key];
			}
		}
		foreach ($cun_zj as $key=>$value)
		{
			if($key == $_SESSION['area_rate_id'])
			{
				$song = $value;
			}
		}

		//插入赠送商品，减少购物车正常商品的数量 $buy.'---11111111111111111111111111111111----'.$act_id.'===='.$_SESSION['area_rate_id']
		$zengsong = array(
			'session_id'    => SESS_ID,
			'act_id'       => $act_id,
			'buy_goods_id'      => 0,
			'buy'      => $buy,
			'song'    => 0,
			'ysong'    => $buy,
			'is_finish'  => 1

		);
		$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('cart_activity'), $zengsong, 'INSERT');
		$id = $GLOBALS['db']->insert_id();





		foreach ($goods_string as $k=>$v)
		{
			$goodsinfo = explode('_', $v);
			$sql = "SELECT * FROM ".$ecs->table('cart')." WHERE rec_id=".$goodsinfo[0];
			$goods_cart = $db->getRow($sql);
			$goods_number = $goods_cart['goods_number']-$goods_cart['song_num'];

			$bf_goods_cart = $goods_cart;
			$bf_goods_cart['goods_number'] = $bf_goods_cart['goods_number'] - $goodsinfo[1];

			$goods_cart['goods_price'] = 0;
			$goods_cart['goods_number'] = $goodsinfo[1];
			$goods_cart['zengsong'] = 5;
			$goods_cart['song_buy'] = $buy;
			$goods_cart['activity_id'] = $act_id;
			$goods_cart['extension_code'] = 'package_buy_all'.$act_id;
			$goods_cart['carta_id'] = $id;
			$goods_cart['prec_id'] = $goods_cart['rec_id'];
			unset($goods_cart['rec_id']);
			$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('cart'), $goods_cart, 'INSERT');

			if($bf_goods_cart['carta_id']==0||empty($bf_goods_cart['carta_id']))
			{
				$bf_goods_cart['carta_id'] = $id;
			}else
			{
				$bf_goods_cart['carta_id']= $bf_goods_cart['carta_id'].','.$id;
			}

			if($bf_goods_cart['goods_number'] !=0)
			{
				$sql = "UPDATE " . $GLOBALS['ecs']->table('cart') . " SET  goods_number = '".$bf_goods_cart['goods_number']."' " .", carta_id = '".$bf_goods_cart['carta_id']."' " .
					" WHERE rec_id=".$bf_goods_cart['rec_id'];
				$GLOBALS['db']->query($sql);

				$product_sn = $GLOBALS['db']->getOne('select product_sn from '.$GLOBALS['ecs']->table('products')." where product_id=".$bf_goods_cart['product_id']);
				$goods_price = get_final_price_new1($bf_goods_cart['goods_id'],$bf_goods_cart['goods_number'],true,$bf_goods_cart['goods_attr_id'],$_SESSION['area_rate_id'],$product_sn);

				$sql = "UPDATE " . $GLOBALS['ecs']->table('cart') . " SET  goods_price=".$goods_price.
					" WHERE rec_id=".$bf_goods_cart['rec_id'];
				$GLOBALS['db']->query($sql);

			}else
			{
				$sql = "DELETE FROM " . $GLOBALS['ecs']->table('cart') . " WHERE rec_id=".$bf_goods_cart['rec_id'];
				$GLOBALS['db']->query($sql);
			}

		}
		//插入一条总价的记录
		$zongjia = array(
			'user_id' => $_SESSION['user_id'],
			'session_id' => SESS_ID,
			'goods_id' => 0,
			'goods_sn' => 0,
			'goods_name' => $act_type['act_name'],
			'market_price' =>0,
			'goods_price' =>$song,
			'goods_number' => 1,
			'goods_attr' => '',
			'is_real' => 1,
			'extension_code'=>'package_buy_all',
			'parent_id'=>0,
			'rec_type' =>0,
			'is_gift' =>0,
			'is_shipping' => 0,
			'can_handsel'=> 0,
			'goods_attr_id'=>'',
			'product_id'=>0,
			'suppliers_id'=>0,
			'fen_cheng'=>0,
			'areaid'=>$_SESSION['area_rate_id'],
			'extension_id'=>0,
			'fuwu'=> 0,
			'zengsong'=>5,
			'activity_id' => $act_id,
			'song_buy'=>$buy,
			'prec_id' => 0,
			'song_num' => 0,
			'carta_id' =>$id,
			'is_jianshu' =>0,
		);
		$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('cart'), $zongjia, 'INSERT');
		//插入一条总价的记录
	}
	elseif ($act_type['act_type'] == 4)//買几打折設置
	{
		//插入赠送商品，减少购物车正常商品的数量
		$zengsong = array(
			'session_id'    => SESS_ID,
			'act_id'       => $act_id,
			'buy_goods_id'      => 0,
			'buy'      => $buy,
			'song'    => $song,
			'ysong'    => $buy,
			'is_finish'  => 1

		);
		$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('cart_activity'), $zengsong, 'INSERT');
		$id = $GLOBALS['db']->insert_id();

		foreach ($goods_string as $k=>$v)
		{
			$goodsinfo = explode('_', $v);

			$sql = "SELECT * FROM ".$ecs->table('cart')." WHERE rec_id=".$goodsinfo[0];
			$goods_cart = $db->getRow($sql);
			$goods_number = $goods_cart['goods_number']-$goods_cart['song_num'];

			$bf_goods_cart = $goods_cart;
			$bf_goods_cart['goods_number'] = $bf_goods_cart['goods_number'] - $goodsinfo[1];
			$sql = " SELECT price FROM ".$GLOBALS['ecs']->table('price_area')." WHERE goods_id=".$goods_cart['goods_id']." AND price_type='shop_price' and  areaid_rate=".$_SESSION['area_rate_id']." GROUP BY goods_id ";
			$price_yuan = $db->getOne($sql);
			if(!empty($value['goods_attr_id']))
			{
				$sql = " SELECT sum(price) FROM ".$GLOBALS['ecs']->table('price_area')." WHERE goods_id=".$value['goods_id']." and areaid=".$_SESSION['area_rate_id']." and price_type='attr_price' and hd_id in(".$value['goods_attr_id'].") ";
				$price_arrt = $db->getOne($sql);
			}else
			{
				$price_arrt = 0;
			}
			$price_que = $price_arrt + $price_yuan;
			$goods_cart['goods_price'] = round($price_que*$song/10);
			$goods_cart['goods_number'] = $goodsinfo[1];
			$goods_cart['zengsong'] = 3;
			$goods_cart['song_buy'] = $buy;
			$goods_cart['activity_id'] = $act_id;
			$goods_cart['carta_id'] = $id;
			$goods_cart['prec_id'] = $goods_cart['rec_id'];
			unset($goods_cart['rec_id']);
			$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('cart'), $goods_cart, 'INSERT');

			if($bf_goods_cart['carta_id']==0||empty($bf_goods_cart['carta_id']))
			{
				$bf_goods_cart['carta_id'] = $id;
			}else
			{
				$bf_goods_cart['carta_id']= $bf_goods_cart['carta_id'].','.$id;
			}
			if($bf_goods_cart['goods_number'] !=0)
			{
				$sql = "UPDATE " . $GLOBALS['ecs']->table('cart') . " SET  goods_number = '".$bf_goods_cart['goods_number']."' " .", carta_id = '".$bf_goods_cart['carta_id']."' " .
					" WHERE rec_id=".$bf_goods_cart['rec_id'];
				$GLOBALS['db']->query($sql);

				$product_sn = $GLOBALS['db']->getOne('select product_sn from '.$GLOBALS['ecs']->table('products')." where product_id=".$bf_goods_cart['product_id']);
				$goods_price = get_final_price_new1($bf_goods_cart['goods_id'],$bf_goods_cart['goods_number'],true,$bf_goods_cart['goods_attr_id'],$_SESSION['area_rate_id'],$product_sn);

				$sql = "UPDATE " . $GLOBALS['ecs']->table('cart') . " SET  goods_price=".$goods_price.
					" WHERE rec_id=".$bf_goods_cart['rec_id'];
				$GLOBALS['db']->query($sql);

			}else
			{
				$sql = "DELETE FROM " . $GLOBALS['ecs']->table('cart') . " WHERE rec_id=".$bf_goods_cart['rec_id'];
				$GLOBALS['db']->query($sql);
			}

		}

	}

	die($json->encode($result));
}

/*
 * 活动列表
 *
 *
 * */

if($step == 'activity_list'){

	$page = !empty($_REQUEST['page']) ? $_REQUEST['page'] : 1;
	$size = !empty($_REQUEST['size']) ? $_REQUEST['size'] : 10;
	$act_list = array();

	$sql ="SELECT count(*) FROM ". $GLOBALS['ecs']->table('favourable_activity') . " where  "
		.gmtime()." >= start_time and ".gmtime()." <= end_time and areaid like '%".$_SESSION['area_rate_id']."%'";

	$count = $GLOBALS['db']->getOne($sql);

	$sql ="SELECT act_id,act_name,favourable_note,favourable_logo FROM ". $GLOBALS['ecs']->table('favourable_activity') . " where  "
		.gmtime()." >= start_time and ".gmtime()." <= end_time and areaid like '%".$_SESSION['area_rate_id']."%' ORDER BY sort_order ASC,act_id DESC";

	//var_dump($GLOBALS['db']->getAll($sql));

	$ress = $GLOBALS['db']->SelectLimit($sql, $size, ($page -1) * $size);

	while ($rows = $GLOBALS['db']->fetchRow($ress))
	{
		$act_list[]=$rows;
		
	}
	foreach($act_list as $key=>$value)
	{
		if(isset($value['favourable_logo'])&&!empty($value['favourable_logo']))
		{
			$act_list[$key]['favourable_logo']='https://www.qunmara.com/data/actlogo/'.$value['favourable_logo'];//加上图片
		}
	}
    /*
	$count_group = group_buy_count();
	if($count_group > 0)
    {
    	$group_pan = 1;
    }
	$smarty->assign('group_pan',        $group_pan);//团购判断存在
	$sql = "SELECT count(*) FROM " . $GLOBALS['ecs']->table('goods_activity'). " WHERE `start_time` <= '$now' AND `end_time` >= '$now' AND `act_type` = '4' and areaid like '%".$_SESSION['area_rate_id']."%' ORDER BY `end_time`";
    $res1 = $GLOBALS['db']->getOne($sql);
	if($res1 == 0)
    {
    	$package_pan = 1;
    }
    $smarty->assign('package_pan',        $package_pan);  //熱銷組合判断存在
	 $goods_list_pan = get_promote_goods();
	if(empty($goods_list_pan)||count($goods_list_pan) == 0)
    {
    	$promote_pan = 1;
    }
    $smarty->assign('promote_pan',        $promote_pan);  //限時速銷判断存在
	$sql = "SELECT count(*) FROM ".$GLOBALS['ecs']->table('price_area')." as p, ".$GLOBALS['ecs']->table('goods')." as g  WHERE g.is_delete!=1  and (p.price_type='volume_price' or p.price_type='sn_volume_price') and g.goods_id=p.goods_id and p.areaid=0 and p.areaid_rate=".$_SESSION['area_rate_id']." and g.area_shop_price like '%".$_SESSION['area_rate_id']."%'   ";
   $volume = $GLOBALS['db']->getOne($sql);
    if(empty($volume)|| $volume  > 0)
    {
    	$volume_pan = 1;
    }
    $smarty->assign('volume_pan',        $volume_pan);     //限時速銷判断存在*/
	$results = array('result'=>'true','data'=>$act_list,'count'=>$count);
	exit(json_encode($results));

}



function multi_array_sort($multi_array,$sort_key,$sort=SORT_ASC){
	if(is_array($multi_array)){
		foreach ($multi_array as $row_array){
			if(is_array($row_array)){
				$key_array[] = $row_array[$sort_key];
			}else{
				return false;
			}
		}
	}else{
		return false;
	}
	array_multisort($key_array,$sort,$multi_array);
	return $multi_array;
}


?>