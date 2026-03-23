<?php

/**
 * ECSHOP 动态内容函数库
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: liubo $
 * $Id: lib_insert.php 17217 2011-01-19 06:29:08Z liubo $
*/

if (!defined('IN_ECS'))
{
    die('Hacking attempt');
}

/**
 * 获得查询次数以及查询时间
 *
 * @access  public
 * @return  string
 */
function insert_query_info()
{
    if ($GLOBALS['db']->queryTime == '')
    {
        $query_time = 0;
    }
    else
    {
        if (PHP_VERSION >= '5.0.0')
        {
            $query_time = number_format(microtime(true) - $GLOBALS['db']->queryTime, 6);
        }
        else
        {
            list($now_usec, $now_sec)     = explode(' ', microtime());
            list($start_usec, $start_sec) = explode(' ', $GLOBALS['db']->queryTime);
            $query_time = number_format(($now_sec - $start_sec) + ($now_usec - $start_usec), 6);
        }
    }

    /* 内存占用情况 */
    if ($GLOBALS['_LANG']['memory_info'] && function_exists('memory_get_usage'))
    {
        $memory_usage = sprintf($GLOBALS['_LANG']['memory_info'], memory_get_usage() / 1048576);
    }
    else
    {
        $memory_usage = '';
    }

    /* 是否启用了 gzip */
    $gzip_enabled = gzip_enabled() ? $GLOBALS['_LANG']['gzip_enabled'] : $GLOBALS['_LANG']['gzip_disabled'];

    $online_count = $GLOBALS['db']->getOne("SELECT COUNT(*) FROM " . $GLOBALS['ecs']->table('sessions'));

    /* 加入触发cron代码 */
    $cron_method = empty($GLOBALS['_CFG']['cron_method']) ? '<img src="api/cron.php?t=' . gmtime() . '" alt="" style="width:0px;height:0px;" />' : '';

    return sprintf($GLOBALS['_LANG']['query_info'], $GLOBALS['db']->queryCount, $query_time, $online_count) . $gzip_enabled . $memory_usage . $cron_method;
}

/**
 * 调用浏览历史
 *
 * @access  public
 * @return  string
 */
function insert_history()
{
    $str = '';
    if (!empty($_COOKIE['ECS']['history']))
    {
        $where = db_create_in($_COOKIE['ECS']['history'], 'goods_id');
        if($_SESSION['area_rate_id']>0){
        	$where .= " and area_shop_price like '%".$_SESSION['area_rate_id']."%'";
        }
        $sql   = 'SELECT * FROM ' . $GLOBALS['ecs']->table('goods') .
                " WHERE $where AND is_on_sale = 1 AND is_alone_sale = 1 AND is_delete = 0";
        $query = $GLOBALS['db']->getAll($sql);
        foreach($query as $k=>$v){
            $query[$k]['url'] = build_uri('goods', array('gid'=>$v['goods_id']), $v['goods_name']);
            $query[$k]['goods_thumb'] = get_image_path($v['goods_id'], $v['goods_thumb'], true);
            $query[$k]['shop_price'] = get_price_area($v['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']);//取地区价格
            $query[$k]['market_price'] = price_format(get_price_area($v['goods_id'],0,'market_price',0,0,$_SESSION['area_rate_id']));
            
            $dl_pd = 0;
            if($_SESSION['user_id'])
            {
            	$sql = "SELECT r.dl_pd FROM  ".$GLOBALS['ecs']->table('user_rank')." AS r , ".$GLOBALS['ecs']->table('users')." as u WHERE u.user_rank=r.rank_id and u.user_id=".$_SESSION['user_id'];
            	$dl_pd = $GLOBALS['db']->getOne($sql);
            }
            $dl_goods = $v['dl_goods'];
            if ($v['promote_price'] > 0)
            {
            	$promote_price = bargain_price($v['promote_price'], $v['promote_start_date'], $v['promote_end_date']);
            	if($promote_price > 0)
            	{
            		if($_SESSION['area_rate_id'] > 0)
            		{
            			if($dl_pd==1&&$dl_goods==1)
            			{
            				$promote_price_rate = get_price_area($v['goods_id'],0,'promote_price',0,0,4);//代理登陆代理商品取香港价格
            				 
            				$query[$k]['promote_price'] = $promote_price_rate > 0 ? 'HKD $ '.$promote_price_rate : '';
            			}else
            			{
            				$promote_price_rate = get_price_area($v['goods_id'],0,'promote_price',0,0,$_SESSION['area_rate_id']);//取地区促销价格
            				 
            				$query[$k]['promote_price'] = $promote_price_rate > 0 ? price_format($promote_price_rate) : '';
            			}
            		}else
            		{
            			$query[$k]['promote_price'] = $promote_price > 0 ? price_format($promote_price) : '';
            		}
            	}
            }
            else
            {
            	$query[$k]['promote_price'] = '';
            }
            if($_SESSION['area_rate_id'] > 0)
            {
            	 
            	 
            	if($dl_pd==1&&$dl_goods==1)
            	{
            		$shop_price_rate = get_price_area($v['goods_id'],0,'shop_price',0,0,4);//取地区促销价格
            	}else
            	{
            		$shop_price_rate = get_price_area($v['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']);//取地区促销价格
            	}
            	if($promote_price>0&&$shop_price_rate>$promote_price)
            	{
            		$shop_price_rate = $promote_price;
            	}
            	$query[$k]['shop_price']   = price_format($shop_price_rate);
            	$time = gmtime();
            
            	if($v['volume_start_date']<=$time&&$v['volume_end_date']>=$time)
            	{
            		$pan_s = 1;
            	}else
            	{
            		$pan_s = 0;
            	}
            	if($pan_s)
            	{
            		if($dl_pd==1&&$dl_goods==1)
            		{
            			$sql = "SELECT price,num FROM ".$GLOBALS['ecs']->table('price_area')."  WHERE  (price_type='volume_price' or price_type='sn_volume_price') and goods_id=".$v['goods_id']." and areaid=0 and areaid_rate=4 order by price " ;
            			 
            		}else
            		{
            			$sql = "SELECT price,num FROM ".$GLOBALS['ecs']->table('price_area')."  WHERE  (price_type='volume_price' or price_type='sn_volume_price') and goods_id=".$v['goods_id']." and areaid=0 and areaid_rate=".$_SESSION['area_rate_id']." order by price " ;
            			 
            		}
            		$goods_list_num = $GLOBALS['db']->getRow($sql);
            		 
            		 
            		if ($shop_price_rate>$goods_list_num['price']&&$goods_list_num['price']!=0&&$pan_s>0) {
            
            			$shop_price_rate1 =$goods_list_num['price'];
            		}
            		 
            		if($dl_pd==1&&$dl_goods==1)
            		{
            			$query[$k]['shop_price']   = 'HKD $ '.$shop_price_rate;
            			if($pan_s>0)
            			{
            				$query[$k]['shop_price_mes']   = '滿'.$goods_list_num['num'].'件';
            				$query[$k]['shop_price_mes_price'] = 'HKD $'.$shop_price_rate1;
            			}
            			//
            		}else
            		{
            			$query[$k]['shop_price']   = price_format($shop_price_rate);
            			if($pan_s>0)
            			{
            				//$goods[$idx]['shop_price_mes']   = '滿'.$goods_list_num['num'].'件，立刻優惠至'.price_format($shop_price_rate).'件';
            				$query[$k]['shop_price_mes']   = '滿'.$goods_list_num['num'].'件';
            				$query[$k]['shop_price_mes_price'] = price_format($shop_price_rate1);
            			}
            			//$goods[$idx]['shop_price_mes']   = '滿'.$goods_list_num.'件，立刻優惠至'.price_format($shop_price_rate).'件';
            		}
            	}
            
            
            	if($pan_s>0)
            	{
            		$p_type = '';
            	}else
            	{
            		$p_type = get_promotion_info($v['goods_id']);
            		 
            	}
            	if(!empty($p_type)){
            		if($p_type[0]['act_type']==0)
            		{
            			if(isset($p_type[1]))
            			{
            				$p_type[0] = $p_type[1];
            			}
            			 
            		}
            		if($p_type[0]['act_type']!=0)
            		{
            			$xlh = unserialize($p_type[0]['buy']);
            			$xlh_key = count($xlh);
            
            			foreach ($xlh as $key=>$vv)
            			{
            				if($p_type[0]['act_type']==4)
            				{
            					$zk_price = $shop_price_rate*$vv/10;
            
            				}
            				if($p_type[0]['act_type']==2)
            				{
            
            					$zk_price = $shop_price_rate*$vv/100;
            				}
            
            				if(isset($vv['buy'])&&$vv['buy']>0&&isset($vv[$_SESSION['area_rate_id']])&&$vv[$_SESSION['area_rate_id']]>0)
            				{
            					$zk_price = $vv[$_SESSION['area_rate_id']]/$vv['buy'];
            
            
            				}
            				if($p_type[0]['act_type']==3)
            				{
            					$zk_price= ($shop_price_rate*$key)/($key+$vv);
            					 
            				}
            			}
            			if($dl_pd==1&&$dl_goods==1)
            			{
            				//$goods[$idx]['promotion_type']['act_name'] = $p_type[0]['act_name']; //参加的活动
            				if($zk_price>0)
            				{
            					$query[$k]['promotion_type']['act_price'] ='HKD $ '.$zk_price;
            				}
            			}else
            			{
            				$query[$k]['promotion_type']['act_name'] = $p_type[0]['act_name']; //参加的活动
            				if($zk_price>0)
            				{
            					$query[$k]['promotion_type']['act_price'] =price_format($zk_price);
            				}
            
            			}
            		}
            		else
            		{
            			$query[$k]['promotion_type'] = $p_type[0]; //参加的活动
            		}
            
            	}else{
            		$query[$k]['promotion_type']='';
            	}
            
            }else
            {
            	$query[$k]['shop_price']   = price_format($v['shop_price']);
            }
            
        }
        $GLOBALS['smarty']->assign('list', $query);
        $str = $GLOBALS['smarty']->fetch('library/history.lbi');
        //$res = array();
       /* while ($row = $GLOBALS['db']->fetch_array($query))
        {
            $goods['goods_id'] = $row['goods_id'];
            $goods['goods_name'] = $row['goods_name'];
            $goods['short_name'] = $GLOBALS['_CFG']['goods_name_length'] > 0 ? sub_str($row['goods_name'], $GLOBALS['_CFG']['goods_name_length']) : $row['goods_name'];
            $goods['goods_thumb'] = get_image_path($row['goods_id'], $row['goods_thumb'], true);
            $goods['shop_price'] = price_format($row['shop_price']);
            $goods['url'] = build_uri('goods', array('gid'=>$row['goods_id']), $row['goods_name']);
           // $str.='<ul class="clearfix"><li class="goodsimg"><a href="'.$goods['url'].'" target="_blank"><img src="'.$goods['goods_thumb'].'" alt="'.$goods['goods_name'].'" class="B_blue" /></a></li><li><a href="'.$goods['url'].'" target="_blank" title="'.$goods['goods_name'].'">'.$goods['short_name'].'</a><br />'.$GLOBALS['_LANG']['shop_price'].'<font class="f1">'.$goods['shop_price'].'</font><br /></li></ul>';
			//$str.='<li><a href="'.$goods['url'].'"><img src="'.$goods['goods_thumb'].'" width="79" height="79"  alt="'.$goods['goods_name'].'"/></a></li>';
        }*/
       // $str .= '<ul id="clear_history"><a onclick="clear_history()">' . $GLOBALS['_LANG']['clear_history'] . '</a></ul>';
    }
    return $str;
}
/**
 * 调用浏览历史
 *
 * @access  public
 * @return  string
 */
function insert_history2()
{
	
	$str = '';
	if (!empty($_COOKIE['ECS']['history']))
	{
		$where = db_create_in($_COOKIE['ECS']['history'], 'goods_id');
		if($_SESSION['area_rate_id']>0){
			$where .= " and area_shop_price like '%".$_SESSION['area_rate_id']."%'";
		}
		$sql   = 'SELECT * FROM ' . $GLOBALS['ecs']->table('goods') .
		" WHERE $where AND is_on_sale = 1 AND is_alone_sale = 1 AND is_delete = 0";
		$query = $GLOBALS['db']->getAll($sql);
		foreach($query as $k=>$v){
			$query[$k]['url'] = build_uri('goods', array('gid'=>$v['goods_id']), $v['goods_name']);
			$query[$k]['goods_thumb'] = get_image_path($v['goods_id'], $v['goods_thumb'], true);
			$query[$k]['shop_price'] = get_price_area($v['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']);//取地区价格
			$query[$k]['market_price'] = price_format(get_price_area($v['goods_id'],0,'market_price',0,0,$_SESSION['area_rate_id']));

			$dl_pd = 0;
			if($_SESSION['user_id'])
			{
				$sql = "SELECT r.dl_pd FROM  ".$GLOBALS['ecs']->table('user_rank')." AS r , ".$GLOBALS['ecs']->table('users')." as u WHERE u.user_rank=r.rank_id and u.user_id=".$_SESSION['user_id'];
				$dl_pd = $GLOBALS['db']->getOne($sql);
			}
			$dl_goods = $v['dl_goods'];
			
			$time = gmtime();
			//促销价
			$sql = "select p.price from ".$GLOBALS['ecs']->table('goods')." as g,".$GLOBALS['ecs']->table('price_area')." as p where p.goods_id=g.goods_id and g.is_promote=1 and g.promote_start_date <= $time and g.promote_end_date >= $time".
					" and p.areaid=0 and p.areaid_rate=".$_SESSION['area_rate_id']." and p.price_type='promote_price' and g.goods_id=0".$v['goods_id'];
			$promote_price1 = $GLOBALS['db']->getOne($sql);
			if(empty($promote_price)){
				$promote_price1 = 0;
			}
			$v['promote_price'] = $promote_price1;
			if ( $v['promote_price']> 0)
			{
				$promote_price = bargain_price($v['promote_price'], $v['promote_start_date'], $v['promote_end_date']);
				if($promote_price > 0)
				{
					if($_SESSION['area_rate_id'] > 0)
					{
						if($dl_pd==1&&$dl_goods==1)
						{
							$promote_price_rate = get_price_area($v['goods_id'],0,'promote_price',0,0,4);//代理登陆代理商品取香港价格
							 
							$query[$k]['promote_price'] = $promote_price_rate > 0 ? 'HKD $ '.$promote_price_rate : '';
						}else
						{
							$promote_price_rate = get_price_area($v['goods_id'],0,'promote_price',0,0,$_SESSION['area_rate_id']);//取地区促销价格
							 
							$query[$k]['promote_price'] = $promote_price_rate > 0 ? price_format($promote_price_rate) : '';
						}
					}else
					{
						$query[$k]['promote_price'] = $promote_price > 0 ? price_format($promote_price) : '';
					}
				}
			}
			else
			{
				$query[$k]['promote_price'] = '';
			}
			if($_SESSION['area_rate_id'] > 0)
			{


				if($dl_pd==1&&$dl_goods==1)
				{
					$shop_price_rate = get_price_area($v['goods_id'],0,'shop_price',0,0,4);//取地区促销价格
				}else
				{
					$shop_price_rate = get_price_area($v['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']);//取地区促销价格
				}
				if($promote_price>0&&$shop_price_rate>$promote_price)
				{
					$shop_price_rate = $promote_price;
				}
				$query[$k]['shop_price']   = price_format($shop_price_rate);
				$time = gmtime();

				if($v['volume_start_date']<=$time&&$v['volume_end_date']>=$time)
				{
					$pan_s = 1;
				}else
				{
					$pan_s = 0;
				}
				
				
				//-------------------------------------------------------------------------------------
				$rate = $_SESSION['area_rate_id'];
				$p_price = get_goods_price_small($v['goods_id']);
					
				if($dl_pd==1&&$dl_goods==1)
				{
					$query[$k]['rate_price_format'] = 'HKD $ ';
				}else {
					$query[$k]['rate_price_format'] = $_SESSION['area_rate_code']."  $ ";
				}
				if(empty($p_price)||$p_price==0){
					$query[$k]['min_price'] = price_format(get_price_area($v['goods_id'],0,'shop_price',0,0,$rate),true,$rate);
				}else{
					$query[$k]['min_price'] = price_format($p_price,true,$rate);
				}
				
				//-------------------------------------------------------------------------------------
				if($pan_s)
				{
					if($dl_pd==1&&$dl_goods==1)
					{
						$sql = "SELECT price,num FROM ".$GLOBALS['ecs']->table('price_area')."  WHERE  (price_type='volume_price' or price_type='sn_volume_price') and goods_id=".$v['goods_id']." and areaid=0 and areaid_rate=4 order by price " ;

					}else
					{
						$sql = "SELECT price,num FROM ".$GLOBALS['ecs']->table('price_area')."  WHERE  (price_type='volume_price' or price_type='sn_volume_price') and goods_id=".$v['goods_id']." and areaid=0 and areaid_rate=".$_SESSION['area_rate_id']." order by price " ;

					}
					$goods_list_num = $GLOBALS['db']->getRow($sql);
					$shop_price_rate1 = $shop_price_rate;
					
					if ($shop_price_rate>$goods_list_num['price']&&$goods_list_num['price']!=0&&$pan_s>0) {

						$shop_price_rate1 =$goods_list_num['price'];
					}
					
					if($dl_pd==1&&$dl_goods==1)
					{
						$query[$k]['shop_price']   = 'HKD $ '.$shop_price_rate;
						if($pan_s>0)
						{
							
							$query[$k]['shop_price_mes']   = '滿'.$goods_list_num['num'].'件';
							$query[$k]['shop_price_mes_price'] = 'HKD $'.$shop_price_rate1;
						}
						//
					}else
					{
						$query[$k]['shop_price']   = price_format($shop_price_rate);
						if($pan_s>0)
						{
							
							
							//$goods[$idx]['shop_price_mes']   = '滿'.$goods_list_num['num'].'件，立刻優惠至'.price_format($shop_price_rate).'件';
							$query[$k]['shop_price_mes']   = '滿'.$goods_list_num['num'].'件';
							$query[$k]['shop_price_mes_price'] = price_format($shop_price_rate1);
						}
						//$goods[$idx]['shop_price_mes']   = '滿'.$goods_list_num.'件，立刻優惠至'.price_format($shop_price_rate).'件';
					}
				}

				
				if($pan_s>0)
				{
					$p_type = '';
				}else
				{
					$p_type = get_promotion_info($v['goods_id']);
					 
				}
				if(!empty($p_type)){
					if($p_type[0]['act_type']==0)
					{
						if(isset($p_type[1]))
						{
							$p_type[0] = $p_type[1];
						}

					}
					if($p_type[0]['act_type']!=0)
					{
						$xlh = unserialize($p_type[0]['buy']);
						$xlh_key = count($xlh);

						foreach ($xlh as $key=>$vv)
						{
							if($p_type[0]['act_type']==4)
							{
								$zk_price = $shop_price_rate*$vv/10;

							}
							if($p_type[0]['act_type']==2)
							{

								$zk_price = $shop_price_rate*$vv/10;
							}

							if(isset($vv['buy'])&&$vv['buy']>0&&isset($vv[$_SESSION['area_rate_id']])&&$vv[$_SESSION['area_rate_id']]>0)
							{
								$zk_price = $vv[$_SESSION['area_rate_id']]/$vv['buy'];


							}
							if($p_type[0]['act_type']==3)
							{
								$zk_price= ($shop_price_rate*$key)/($key+$vv);

							}
						}
						if($dl_pd==1&&$dl_goods==1)
						{
							//$goods[$idx]['promotion_type']['act_name'] = $p_type[0]['act_name']; //参加的活动
							if($zk_price>0)
							{
								$query[$k]['promotion_type']['act_price'] ='HKD $ '.$zk_price;
							}
						}else
						{
							$query[$k]['promotion_type']['act_name'] = $p_type[0]['act_name']; //参加的活动
							if($zk_price>0)
							{
								$query[$k]['promotion_type']['act_price'] =price_format($zk_price);
							}

						}
					}
					else
					{
						$query[$k]['promotion_type'] = $p_type[0]; //参加的活动
					}

				}else{
					$query[$k]['promotion_type']='';
				}

			}else
			{
				$query[$k]['shop_price']   = price_format($v['shop_price']);
			}

		}
		$GLOBALS['smarty']->assign('list', $query);
		$str = $GLOBALS['smarty']->fetch('library/history2.lbi');
		//$res = array();
		/* while ($row = $GLOBALS['db']->fetch_array($query))
		 {
		$goods['goods_id'] = $row['goods_id'];
		$goods['goods_name'] = $row['goods_name'];
		$goods['short_name'] = $GLOBALS['_CFG']['goods_name_length'] > 0 ? sub_str($row['goods_name'], $GLOBALS['_CFG']['goods_name_length']) : $row['goods_name'];
		$goods['goods_thumb'] = get_image_path($row['goods_id'], $row['goods_thumb'], true);
		$goods['shop_price'] = price_format($row['shop_price']);
		$goods['url'] = build_uri('goods', array('gid'=>$row['goods_id']), $row['goods_name']);
		// $str.='<ul class="clearfix"><li class="goodsimg"><a href="'.$goods['url'].'" target="_blank"><img src="'.$goods['goods_thumb'].'" alt="'.$goods['goods_name'].'" class="B_blue" /></a></li><li><a href="'.$goods['url'].'" target="_blank" title="'.$goods['goods_name'].'">'.$goods['short_name'].'</a><br />'.$GLOBALS['_LANG']['shop_price'].'<font class="f1">'.$goods['shop_price'].'</font><br /></li></ul>';
		//$str.='<li><a href="'.$goods['url'].'"><img src="'.$goods['goods_thumb'].'" width="79" height="79"  alt="'.$goods['goods_name'].'"/></a></li>';
		}*/
		// $str .= '<ul id="clear_history"><a onclick="clear_history()">' . $GLOBALS['_LANG']['clear_history'] . '</a></ul>';
	}
	return $str;
}
/**
 * 调用购物车信息
 *
 * @access  public
 * @return  string
 */
function insert_cart_info()
{
    $sql = 'SELECT SUM(goods_number) AS number, SUM(goods_price * goods_number) AS amount , SUM(extension_code = "package_buy" ) AS  package_buy_sum , SUM(extension_code = "package_buy_all" ) AS  package_buy_all_sum' .
           ' FROM ' . $GLOBALS['ecs']->table('cart') .
           " WHERE session_id = '" . SESS_ID . "' AND rec_type = '" . CART_GENERAL_GOODS . "' ";
    $row = $GLOBALS['db']->GetRow($sql);

    $list = array();
    if ($row)
    {
        $number = intval($row['number']) - intval($row['package_buy_sum']) - intval($row['package_buy_all_sum']);
        $amount = floatval($row['amount']);

        $sql = 'SELECT c.*,g.goods_thumb  FROM ' . $GLOBALS['ecs']->table('cart') .' as c, '.$GLOBALS['ecs']->table('goods')." as g ".
            " WHERE c.goods_id = g.goods_id and c.session_id = '" . SESS_ID . "' AND c.rec_type = '" . CART_GENERAL_GOODS . "' and c.areaid = ".$_SESSION['area_rate_id'];
        $list = $GLOBALS['db']->GetAll($sql);
        foreach($list as $k=>$v){
            $list[$k]['url'] = build_uri('goods', array('gid' => $v['goods_id']), $v['goods_name']);
            $list[$k]['thumb'] = get_image_path($v['goods_id'], $v['goods_thumb'], true);
            $list[$k]['price'] = price_format($v['goods_price']);
        }
    }
    else
    {
        $number = 0;
        $amount = 0;
    }

    $GLOBALS['smarty']->assign('number', $number);
    $GLOBALS['smarty']->assign('goods_list', $list);
    $GLOBALS['smarty']->assign('amount', price_format($amount));

    /*影响缓存，修改用字符串拼成*/
    //$str = sprintf($GLOBALS['_LANG']['cart_info'], $number, price_format($amount, false));
    //$str = "購物車中有 $number 件商品";

    $output = $GLOBALS['smarty']->fetch('library/cart_info.lbi');

    return $output;
}

/**
 * 调用购物车信息
 *
 * @access  public
 * @return  string
 */
function insert_cart_info_mobile(){
    $sql = 'SELECT SUM(goods_number) AS number, SUM(goods_price * goods_number) AS amount , SUM(extension_code = "package_buy" ) AS  package_buy_sum , SUM(extension_code = "package_buy_all" ) AS  package_buy_all_sum' .
        ' FROM ' . $GLOBALS['ecs']->table('cart') .
        " WHERE session_id = '" . SESS_ID . "' AND rec_type = '" . CART_GENERAL_GOODS . "'";
    $row = $GLOBALS['db']->GetRow($sql);

    if ($row)
    {
        $number = intval($row['number']) - intval($row['package_buy_sum']) - intval($row['package_buy_all_sum']);
    }
    else
    {
        $number = 0;
    }

    return $number;
}

/**
 * 调用指定的广告位的广告
 *
 * @access  public
 * @param   integer $id     广告位ID
 * @param   integer $num    广告数量
 * @return  string
 */
function insert_ads($arr)
{
    static $static_res = NULL;

    $time = gmtime();
    if (!empty($arr['num']) && $arr['num'] != 1)
    {
        $sql  = 'SELECT a.ad_id, a.position_id, a.media_type, a.ad_link, a.ad_code, a.ad_name, p.ad_width, ' .
                    'p.ad_height, p.position_style, RAND() AS rnd ' .
                'FROM ' . $GLOBALS['ecs']->table('ad') . ' AS a '.
                'LEFT JOIN ' . $GLOBALS['ecs']->table('ad_position') . ' AS p ON a.position_id = p.position_id ' .
                "WHERE enabled = 1 and a.rate_areaid like '%".$_SESSION['area_rate_id']."%' AND start_time <= '" . $time . "' AND end_time >= '" . $time . "'".
                    " AND a.position_id = ". $arr['id'] .
                ' ORDER BY end_time desc LIMIT ' . $arr['num'];
        $res = $GLOBALS['db']->GetAll($sql);
    }
    else
    {
        if ($static_res[$arr['id']] === NULL)
        {
            $sql  = 'SELECT a.ad_id, a.position_id, a.media_type, a.ad_link, a.ad_code, a.ad_name, p.ad_width, '.
                        'p.ad_height, p.position_style, RAND() AS rnd ' .
                    'FROM ' . $GLOBALS['ecs']->table('ad') . ' AS a '.
                    'LEFT JOIN ' . $GLOBALS['ecs']->table('ad_position') . ' AS p ON a.position_id = p.position_id ' .
                    "WHERE enabled = 1 AND a.position_id = '" . $arr['id'] .
                        "' AND start_time <= '" . $time . "' AND end_time >= '" . $time . "' and rate_areaid like '%".$_SESSION['area_rate_id']."%'".
                    ' ORDER BY end_time desc LIMIT 1';
            $static_res[$arr['id']] = $GLOBALS['db']->GetAll($sql);
        }
        $res = $static_res[$arr['id']];
    }
    $ads = array();
    $position_style = '';

    foreach ($res AS $row)
    {
        if ($row['position_id'] != $arr['id'])
        {
            continue;
        }
        $position_style = $row['position_style'];
        switch ($row['media_type'])
        {
            case 0: // 图片广告
                $src = (strpos($row['ad_code'], 'http://') === false && strpos($row['ad_code'], 'https://') === false) ?
                        DATA_DIR . "/afficheimg/$row[ad_code]" : $row['ad_code'];
                $ads[] = "<a href='affiche.php?ad_id=$row[ad_id]&amp;uri=" .urlencode($row["ad_link"]). "'
                target='_blank'><img src='$src' width='" .$row['ad_width']. "' height='$row[ad_height]'
                border='0' /></a>";
                break;
            case 1: // Flash
                $src = (strpos($row['ad_code'], 'http://') === false && strpos($row['ad_code'], 'https://') === false) ?
                        DATA_DIR . "/afficheimg/$row[ad_code]" : $row['ad_code'];
                $ads[] = "<object classid=\"clsid:d27cdb6e-ae6d-11cf-96b8-444553540000\" " .
                         "codebase=\"http://fpdownload.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=8,0,0,0\"  " .
                           "width='$row[ad_width]' height='$row[ad_height]'>
                           <param name='movie' value='$src'>
                           <param name='quality' value='high'>
                           <embed src='$src' quality='high'
                           pluginspage='http://www.macromedia.com/go/getflashplayer'
                           type='application/x-shockwave-flash' width='$row[ad_width]'
                           height='$row[ad_height]'></embed>
                         </object>";
                break;
            case 2: // CODE
                $ads[] = $row['ad_code'];
                break;
            case 3: // TEXT
                $ads[] = "<a href='affiche.php?ad_id=$row[ad_id]&amp;uri=" .urlencode($row["ad_link"]). "'
                target='_blank'>" .htmlspecialchars($row['ad_code']). '</a>';
                break;
        }
    }
    $position_style = 'str:' . $position_style;

    $need_cache = $GLOBALS['smarty']->caching;
    $GLOBALS['smarty']->caching = false;

    $GLOBALS['smarty']->assign('ads', $ads);
    $val = $GLOBALS['smarty']->fetch($position_style);

    $GLOBALS['smarty']->caching = $need_cache;

    return $val;
}

/**
 * 调用会员信息
 *
 * @access  public
 * @return  string
 */
function insert_member_info()
{
    $need_cache = $GLOBALS['smarty']->caching;
    $GLOBALS['smarty']->caching = false;

    if ($_SESSION['user_id'] > 0)
    {
        $GLOBALS['smarty']->assign('user_info', get_user_info());
    }
    else
    {
        if (!empty($_COOKIE['ECS']['username']))
        {
            $GLOBALS['smarty']->assign('ecs_username', stripslashes($_COOKIE['ECS']['username']));
        }
        $captcha = intval($GLOBALS['_CFG']['captcha']);
        if (($captcha & CAPTCHA_LOGIN) && (!($captcha & CAPTCHA_LOGIN_FAIL) || (($captcha & CAPTCHA_LOGIN_FAIL) && $_SESSION['login_fail'] > 2)) && gd_version() > 0)
        {
            $GLOBALS['smarty']->assign('enabled_captcha', 1);
            $GLOBALS['smarty']->assign('rand', mt_rand());
        }
    }
    $output = $GLOBALS['smarty']->fetch('library/member_info.lbi');

    $GLOBALS['smarty']->caching = $need_cache;

    return $output;
}

/**
 * 调用会员信息
 *
 * @access  public
 * @return  string
 */
function insert_member_info_mobile()
{
	$need_cache = $GLOBALS['smarty']->caching;
	$GLOBALS['smarty']->caching = false;

	if ($_SESSION['user_id'] > 0)
	{
		$GLOBALS['smarty']->assign('user_info', get_user_info());
	}
	else
	{
		if (!empty($_COOKIE['ECS']['username']))
		{
			$GLOBALS['smarty']->assign('ecs_username', stripslashes($_COOKIE['ECS']['username']));
		}
		$captcha = intval($GLOBALS['_CFG']['captcha']);
		if (($captcha & CAPTCHA_LOGIN) && (!($captcha & CAPTCHA_LOGIN_FAIL) || (($captcha & CAPTCHA_LOGIN_FAIL) && $_SESSION['login_fail'] > 2)) && gd_version() > 0)
		{
			$GLOBALS['smarty']->assign('enabled_captcha', 1);
			$GLOBALS['smarty']->assign('rand', mt_rand());
		}
	}
	$output = $GLOBALS['smarty']->fetch('member_info.html');

	$GLOBALS['smarty']->caching = $need_cache;

	return $output;
}
/**
 * 调用会员信息
 *
 * @access  public
 * @return  string
 */
function insert_member_infodl()
{
	$need_cache = $GLOBALS['smarty']->caching;
	$GLOBALS['smarty']->caching = false;

	if ($_SESSION['user_id'] > 0)
	{
		$GLOBALS['smarty']->assign('user_info', get_user_info());
	}
	else
	{
		if (!empty($_COOKIE['ECS']['username']))
		{
			$GLOBALS['smarty']->assign('ecs_username', stripslashes($_COOKIE['ECS']['username']));
		}
		$captcha = intval($GLOBALS['_CFG']['captcha']);
		if (($captcha & CAPTCHA_LOGIN) && (!($captcha & CAPTCHA_LOGIN_FAIL) || (($captcha & CAPTCHA_LOGIN_FAIL) && $_SESSION['login_fail'] > 2)) && gd_version() > 0)
		{
			$GLOBALS['smarty']->assign('enabled_captcha', 1);
			$GLOBALS['smarty']->assign('rand', mt_rand());
		}
	}
	$output = $GLOBALS['smarty']->fetch('library/member_infodl.lbi');

	$GLOBALS['smarty']->caching = $need_cache;

	return $output;
}

/**
 * 调用会员信息
 *
 * @access  public
 * @return  string
 */
function insert_member_infodls()
{
	$need_cache = $GLOBALS['smarty']->caching;
	$GLOBALS['smarty']->caching = false;

	if ($_SESSION['user_id'] > 0)
	{
		$GLOBALS['smarty']->assign('user_info', get_user_info());
	}
	else
	{
		if (!empty($_COOKIE['ECS']['username']))
		{
			$GLOBALS['smarty']->assign('ecs_username', stripslashes($_COOKIE['ECS']['username']));
		}
		$captcha = intval($GLOBALS['_CFG']['captcha']);
		if (($captcha & CAPTCHA_LOGIN) && (!($captcha & CAPTCHA_LOGIN_FAIL) || (($captcha & CAPTCHA_LOGIN_FAIL) && $_SESSION['login_fail'] > 2)) && gd_version() > 0)
		{
			$GLOBALS['smarty']->assign('enabled_captcha', 1);
			$GLOBALS['smarty']->assign('rand', mt_rand());
		}
	}
	$output = $GLOBALS['smarty']->fetch('library/member_infodls.lbi');

	$GLOBALS['smarty']->caching = $need_cache;

	return $output;
}
/**
 * 调用评论信息
 *
 * @access  public
 * @return  string
 */
function insert_comments($arr)
{
 	
    $need_cache = $GLOBALS['smarty']->caching;
    $need_compile = $GLOBALS['smarty']->force_compile;

    $GLOBALS['smarty']->caching = false;
    $GLOBALS['smarty']->force_compile = true;

    /* 验证码相关设置 */
    if ((intval($GLOBALS['_CFG']['captcha']) & CAPTCHA_COMMENT) && gd_version() > 0)
    {
        $GLOBALS['smarty']->assign('enabled_captcha', 1);
        $GLOBALS['smarty']->assign('rand', mt_rand());
    }
    $GLOBALS['smarty']->assign('username',     stripslashes($_SESSION['user_name']));
    $GLOBALS['smarty']->assign('email',        $_SESSION['email']);
    $GLOBALS['smarty']->assign('comment_type', $arr['type']);
    $GLOBALS['smarty']->assign('id',           $arr['id']);
	
    $cmt = assign_comment($arr['id'],          $arr['type']);
    $GLOBALS['smarty']->assign('comments',     $cmt['comments']);
    $GLOBALS['smarty']->assign('pager',        $cmt['pager']);

    //綜合評價
    $pager = $cmt['pager'];
    $rank = 0;
    foreach($cmt['comments'] as $v){
        $rank += intval($v['rank']);
    }
    if(intval($pager['record_count'])){
        $count =  round($rank/intval($pager['record_count']));
        $comment_count = comment_rank(round($rank/intval($pager['record_count'])));
    }else{
        $count = 0;
        $comment_count = comment_rank(0);
    }

    $GLOBALS['smarty']->assign('comment_all_value',  $count);
    $GLOBALS['smarty']->assign('comment_all',        $comment_count);

    $val = $GLOBALS['smarty']->fetch('library/comments_list.lbi');

    $GLOBALS['smarty']->caching = $need_cache;
    $GLOBALS['smarty']->force_compile = $need_compile;

    return $val;
}


/**
 * 调用商品购买记录
 *
 * @access  public
 * @return  string
 */
function insert_bought_notes($arr)
{
    $need_cache = $GLOBALS['smarty']->caching;
    $need_compile = $GLOBALS['smarty']->force_compile;

    $GLOBALS['smarty']->caching = false;
    $GLOBALS['smarty']->force_compile = true;

    /* 商品购买记录 */
    $sql = 'SELECT u.user_name, og.goods_number, oi.add_time, IF(oi.order_status IN (2, 3, 4), 0, 1) AS order_status ' .
           'FROM ' . $GLOBALS['ecs']->table('order_info') . ' AS oi LEFT JOIN ' . $GLOBALS['ecs']->table('users') . ' AS u ON oi.user_id = u.user_id, ' . $GLOBALS['ecs']->table('order_goods') . ' AS og ' .
           'WHERE oi.order_id = og.order_id AND ' . time() . ' - oi.add_time < 2592000 AND og.goods_id = ' . $arr['id'] . ' ORDER BY oi.add_time DESC LIMIT 5';
    $bought_notes = $GLOBALS['db']->getAll($sql);

    foreach ($bought_notes as $key => $val)
    {
        $bought_notes[$key]['add_time'] = local_date("Y-m-d G:i:s", $val['add_time']);
    }

    $sql = 'SELECT count(*) ' .
           'FROM ' . $GLOBALS['ecs']->table('order_info') . ' AS oi LEFT JOIN ' . $GLOBALS['ecs']->table('users') . ' AS u ON oi.user_id = u.user_id, ' . $GLOBALS['ecs']->table('order_goods') . ' AS og ' .
           'WHERE oi.order_id = og.order_id AND ' . time() . ' - oi.add_time < 2592000 AND og.goods_id = ' . $arr['id'];
    $count = $GLOBALS['db']->getOne($sql);


    /* 商品购买记录分页样式 */
    $pager = array();
    $pager['page']         = $page = 1;
    $pager['size']         = $size = 5;
    $pager['record_count'] = $count;
    $pager['page_count']   = $page_count = ($count > 0) ? intval(ceil($count / $size)) : 1;;
    $pager['page_first']   = "javascript:gotoBuyPage(1,$arr[id])";
    $pager['page_prev']    = $page > 1 ? "javascript:gotoBuyPage(" .($page-1). ",$arr[id])" : 'javascript:;';
    $pager['page_next']    = $page < $page_count ? 'javascript:gotoBuyPage(' .($page + 1) . ",$arr[id])" : 'javascript:;';
    $pager['page_last']    = $page < $page_count ? 'javascript:gotoBuyPage(' .$page_count. ",$arr[id])"  : 'javascript:;';

    $GLOBALS['smarty']->assign('notes', $bought_notes);
    $GLOBALS['smarty']->assign('pager', $pager);


    $val= $GLOBALS['smarty']->fetch('library/bought_notes.lbi');

    $GLOBALS['smarty']->caching = $need_cache;
    $GLOBALS['smarty']->force_compile = $need_compile;

    return $val;
}


/**
 * 调用在线调查信息
 *
 * @access  public
 * @return  string
 */
function insert_vote()
{
    $vote = get_vote();
    if (!empty($vote))
    {
        $GLOBALS['smarty']->assign('vote_id',     $vote['id']);
        $GLOBALS['smarty']->assign('vote',        $vote['content']);
    }
    $val = $GLOBALS['smarty']->fetch('library/vote.lbi');

    return $val;
}

/**
 * 调用地区信息
 *
 * @access  public
 * @param   string $id    ID
 * @return  string
 */
function insert_rate_info($arr){
    $need_cache = $GLOBALS['smarty']->caching;
    $need_compile = $GLOBALS['smarty']->force_compile;

    $GLOBALS['smarty']->caching = false;
    $GLOBALS['smarty']->force_compile = true;
    if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']!='zh-en')
	{
		$GLOBALS['smarty']->assign('lang_list_name','中文');
	}else
	{
		$GLOBALS['smarty']->assign('lang_list_name','english');
	}
	$twurl = '?'.$_SERVER["QUERY_STRING"].'&l=zh-tw';
    $GLOBALS['smarty']->assign('lang_list_name_tw',$twurl);
	$GLOBALS['smarty']->assign('lang_list_name_tws','中文');
	
	$enurl = '?'.$_SERVER["QUERY_STRING"].'&l=zh-en';
    $GLOBALS['smarty']->assign('lang_list_name_en',$enurl);
    if($_SESSION['user_id']>0){
        if ($_SESSION['area_rate_id'] > 0){
            $GLOBALS['smarty']->assign('rate_list_name', $GLOBALS['db']->getOne("select area_name from ".$GLOBALS['ecs']->table('area_exchange_rate').
                " where enabled=1 and area_exchange_rate_id = ".$_SESSION['area_rate_id']));
            $sql = "select * from ".$GLOBALS['ecs']->table('area')." where AreaExchangeRateId = ".$_SESSION['area_rate_id']."    and state=1 ";
            $res = $GLOBALS['db']->getAll($sql);
            $GLOBALS['smarty']->assign('rate_list', get_rate_list());
            $GLOBALS['smarty']->assign('rate_list_name', $GLOBALS['db']->getOne("select area_name from ".$GLOBALS['ecs']->table('area_exchange_rate').
                " where enabled=1  and area_exchange_rate_id = ".$_SESSION['area_rate_id']));
            $GLOBALS['smarty']->assign('head_address',$res[0]);
			$GLOBALS['smarty']->assign('head_address_list',$res);
            $sql = "select * from ".$GLOBALS['ecs']->table('area')." where state=1 and areaid<>0 ";
            $res = $GLOBALS['db']->getAll($sql);
            $GLOBALS['smarty']->assign('floor_address',$res);
        }else{
            $GLOBALS['smarty']->assign('rate_list_name','');
        }
        $GLOBALS['smarty']->assign('is_user', 1);
    }else{
        $GLOBALS['smarty']->assign('is_user', 0);
        if ($_SESSION['area_rate_id'] > 0)
        {
            $sql = "select * from ".$GLOBALS['ecs']->table('area')." where AreaExchangeRateId = ".$_SESSION['area_rate_id']." and state=1   ";
            $res = $GLOBALS['db']->getAll($sql);
            $GLOBALS['smarty']->assign('rate_list', get_rate_list());
            $GLOBALS['smarty']->assign('rate_list_name', $GLOBALS['db']->getOne("select area_name from ".$GLOBALS['ecs']->table('area_exchange_rate').
                " where enabled=1 and area_exchange_rate_id = ".$_SESSION['area_rate_id']));
            $GLOBALS['smarty']->assign('head_address',$res[0]);
            $GLOBALS['smarty']->assign('head_address_list',$res);
              $sql = "select * from ".$GLOBALS['ecs']->table('area')." where state=1 and AreaExchangeRateId=".$_SESSION['area_rate_id'];
            $res = $GLOBALS['db']->getAll($sql);
            $GLOBALS['smarty']->assign('floor_address',$res);
        }
        else
        {
            $GLOBALS['smarty']->assign('rate_list', get_rate_list());
        }
    }
    $GLOBALS['smarty']->assign('show_type', $arr['id']);
    $GLOBALS['smarty']->assign('pa_area', $_SESSION['area_rate_id']);
    $output = $GLOBALS['smarty']->fetch('library/rate_select.lbi');
    $GLOBALS['smarty']->caching = $need_cache;
    $GLOBALS['smarty']->force_compile = $need_compile;
    return $output;
}
/**
 * 调用地区信息
 *
 * @access  public
 * @param   string $id    ID
 * @return  string
 */
function insert_rate_info_mobile($arr){
	$need_cache = $GLOBALS['smarty']->caching;
	$need_compile = $GLOBALS['smarty']->force_compile;

	$GLOBALS['smarty']->caching = false;
	$GLOBALS['smarty']->force_compile = true;

	if($_SESSION['user_id']>0){
		if ($_SESSION['area_rate_id'] > 0){
			$GLOBALS['smarty']->assign('rate_list_name', $GLOBALS['db']->getOne("select area_name from ".$GLOBALS['ecs']->table('area_exchange_rate').
					" where enabled=1 and area_exchange_rate_id = ".$_SESSION['area_rate_id']));
			$sql = "select * from ".$GLOBALS['ecs']->table('area')." where AreaExchangeRateId = ".$_SESSION['area_rate_id']."    and state=1 ";
			$res = $GLOBALS['db']->getAll($sql);
			$GLOBALS['smarty']->assign('rate_list', get_rate_list());
			$GLOBALS['smarty']->assign('rate_list_name', $GLOBALS['db']->getOne("select area_name from ".$GLOBALS['ecs']->table('area_exchange_rate').
					" where enabled=1 and area_exchange_rate_id = ".$_SESSION['area_rate_id']));
			$GLOBALS['smarty']->assign('head_address',$res[0]);
			$sql = "select * from ".$GLOBALS['ecs']->table('area')." where state=1 and areaid<>0 ";
			$res = $GLOBALS['db']->getAll($sql);
			$GLOBALS['smarty']->assign('floor_address',$res);
		}else{
			$GLOBALS['smarty']->assign('rate_list_name','');
		}
		$GLOBALS['smarty']->assign('is_user', 1);
	}else{
		$GLOBALS['smarty']->assign('is_user', 0);
		if ($_SESSION['area_rate_id'] > 0)
		{
			
			$sql = "select * from ".$GLOBALS['ecs']->table('area')." where AreaExchangeRateId = ".$_SESSION['area_rate_id']." and state=1 and areaid<>0  and AreaExchangeRateId=".$_SESSION['area_rate_id'];
			$res = $GLOBALS['db']->getAll($sql);
			$GLOBALS['smarty']->assign('rate_list', get_rate_list());
			$GLOBALS['smarty']->assign('rate_list_name', $GLOBALS['db']->getOne("select area_name from ".$GLOBALS['ecs']->table('area_exchange_rate').
					" where enabled=1 and area_exchange_rate_id = ".$_SESSION['area_rate_id']));
			$GLOBALS['smarty']->assign('head_address',$res[0]);
			$sql = "select * from ".$GLOBALS['ecs']->table('area')." where state=1 and areaid<>0 and AreaExchangeRateId=".$_SESSION['area_rate_id'];
			$res = $GLOBALS['db']->getAll($sql);
			$GLOBALS['smarty']->assign('floor_address',$res);
		}
		else
		{
			$GLOBALS['smarty']->assign('rate_list', get_rate_list());
		}
	}
	$GLOBALS['smarty']->assign('show_type', $arr['id']);
	$GLOBALS['smarty']->assign('pa_area', $_SESSION['area_rate_id']);
	$output = $GLOBALS['smarty']->fetch('rate_info.html');
	$GLOBALS['smarty']->caching = $need_cache;
	$GLOBALS['smarty']->force_compile = $need_compile;
	return $output;
}

/**
 * 调用地区信息
 *
 * @access  public
 * @param   string $id    ID
 * @return  string
 */
function insert_area_info_mobile($arr){
	$need_cache = $GLOBALS['smarty']->caching;
	$need_compile = $GLOBALS['smarty']->force_compile;

	$GLOBALS['smarty']->caching = false;
	$GLOBALS['smarty']->force_compile = true;


	if($_SESSION['user_id']>0){
		if ($_SESSION['area_rate_id'] > 0){
			$GLOBALS['smarty']->assign('rate_list_name', $GLOBALS['db']->getOne("select area_name from ".$GLOBALS['ecs']->table('area_exchange_rate').
					" where enabled=1 and area_exchange_rate_id = ".$_SESSION['area_rate_id']));
			$sql = "select * from ".$GLOBALS['ecs']->table('area')." where AreaExchangeRateId = ".$_SESSION['area_rate_id']."    and state=1 ";
			$res = $GLOBALS['db']->getAll($sql);
			$GLOBALS['smarty']->assign('rate_list', get_rate_list());
			$GLOBALS['smarty']->assign('rate_list_name', $GLOBALS['db']->getOne("select area_name from ".$GLOBALS['ecs']->table('area_exchange_rate').
					" where enabled=1 and area_exchange_rate_id = ".$_SESSION['area_rate_id']));
			$GLOBALS['smarty']->assign('head_address',$res[0]);
			$sql = "select * from ".$GLOBALS['ecs']->table('area')." where state=1";
			$res = $GLOBALS['db']->getAll($sql);
			$GLOBALS['smarty']->assign('floor_address',$res);
		}else{
			$GLOBALS['smarty']->assign('rate_list_name','');
		}
		$GLOBALS['smarty']->assign('is_user', 1);
	}else{
		$GLOBALS['smarty']->assign('is_user', 0);
		if ($_SESSION['area_rate_id'] > 0)
		{
			$sql = "select * from ".$GLOBALS['ecs']->table('area')." where AreaExchangeRateId = ".$_SESSION['area_rate_id']." and state=1   ";
			$res = $GLOBALS['db']->getAll($sql);
			$GLOBALS['smarty']->assign('rate_list', get_rate_list());
			$GLOBALS['smarty']->assign('rate_list_name', $GLOBALS['db']->getOne("select area_name from ".$GLOBALS['ecs']->table('area_exchange_rate').
					" where enabled=1 and area_exchange_rate_id = ".$_SESSION['area_rate_id']));
			$GLOBALS['smarty']->assign('head_address',$res[0]);
			$sql = "select * from ".$GLOBALS['ecs']->table('area')." where state=1";
			$res = $GLOBALS['db']->getAll($sql);
			$GLOBALS['smarty']->assign('floor_address',$res);
		}
		else
		{
			$GLOBALS['smarty']->assign('rate_list', get_rate_list());
		}
	}
	$GLOBALS['smarty']->assign('show_type', $arr['id']);
	$GLOBALS['smarty']->assign('pa_area', $_SESSION['area_rate_id']);
	$output = $GLOBALS['smarty']->fetch('area_info.html');
	$GLOBALS['smarty']->caching = $need_cache;
	$GLOBALS['smarty']->force_compile = $need_compile;
	return $output;
}
/**
 * 调用购物车信息
 *
 * @access  public
 * @param   string $id    ID
 * @return  array
 */
function insert_cart_order($arr)
{

    $list = array();
    $str = '';
    $sql = 'SELECT SUM(goods_number) AS number, SUM(goods_price * goods_number) AS amount' .
        ' FROM ' . $GLOBALS['ecs']->table('cart') .
        " WHERE session_id = '" . SESS_ID . "' AND rec_type = '" . CART_GENERAL_GOODS . "' and areaid = ".$_SESSION['area_rate_id'];
    $row = $GLOBALS['db']->getRow($sql);

    if ($row)
    {
        $number = intval($row['number']);
        $amount = floatval($row['amount']);
    }
    else
    {
        $number = 0;
        $amount = 0;
    }
    $list['number'] = $number;
    $list['amount'] = $amount;

    $is_shipping = array();
    $sql = 'SELECT g.is_shipping FROM ' . $GLOBALS['ecs']->table('cart') ." as c ,".$GLOBALS['ecs']->table('goods').
        " as g WHERE c.goods_id = g.goods_id and c.session_id = '" . SESS_ID . "' AND c.rec_type = '" . CART_GENERAL_GOODS . "' and c.areaid = ".$_SESSION['area_rate_id'];
    $res = $GLOBALS['db']->getAll($sql);
    foreach($res as $v){
        $is_shipping[]=$v['is_shipping'];
    }
    $is_shipping = array_unique($is_shipping);//去重

    if(!empty($is_shipping)){
        if(count($is_shipping) == 1){
            if($is_shipping[0] == 1){
                $list['is_shipping'] = 0;
            }else{
                $list['is_shipping'] = 1;
            }
        }else{
            $list['is_shipping'] = 2;
        }
    }else{
        $list['is_shipping'] = 0;
    }
    //取得购物车该赠送的积分数
    $sql = "SELECT SUM(c.goods_number * IF(g.price > -1, g.price, c.goods_price))" .
        "FROM " . $GLOBALS['ecs']->table('cart') . " AS c, " .
        $GLOBALS['ecs']->table('price_area') . " AS g " .
        "WHERE c.goods_id = g.goods_id " .
        "AND c.session_id = '" . SESS_ID . "' " .
        "AND c.goods_id > 0 and g.areaid_rate = " .$_SESSION['area_rate_id'].
        " AND c.parent_id = 0 AND g.areaid = 0 and g.price_type = 'give_integral' " .
        "AND c.rec_type = 0 and c.areaid = " .$_SESSION['area_rate_id'].
        " AND c.is_gift = 0";

    $list['give_integral'] = intval($GLOBALS['db']->getOne($sql));

    $sql = "SELECT SUM(c.goods_number * IF(g.price > -1, g.price, c.goods_price))" .
        "FROM " . $GLOBALS['ecs']->table('cart') . " AS c, " .
        $GLOBALS['ecs']->table('price_area') . " AS g " .
        "WHERE c.goods_id = g.goods_id " .
        "AND c.session_id = '" . SESS_ID . "' " .
        "AND c.goods_id > 0 AND g.areaid = 0 and g.areaid_rate = " .$_SESSION['area_rate_id'].
        " AND c.parent_id = 0 and g.price_type = 'rank_integral' " .
        "AND c.rec_type = 0 and c.areaid = " .$_SESSION['area_rate_id'].
        " AND c.is_gift = 0";

    $list['rank_integral'] = intval($GLOBALS['db']->getOne($sql));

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


    $list['total_bonus'] = intval($goods_total + $order_total + $goods_total_bai);

    $GLOBALS['smarty']->assign('list', $list);

    $GLOBALS['smarty']->assign('type', $arr['id']);

    if($arr['id'] == 'left'){
        $str = "<ul><li>金额：$amount</li><li>現金回贈：".$list['total_bonus']."</li>";
        if($list['is_shipping']==0){
            $str .= '<li><img src="images/freepose.png" title="免郵" style="vertical-align:bottom; margin-right:3px;"/><b>已達到免運條件</b></li>';
        }
        $str.="</ul>";
    }elseif($arr['id'] == 'right'){
       
       $str = '<div style="margin-bottom: 5px;"><a href="https://www.facebook.com/incollectionmart.hk"  target="_blank" ><img src="themes/chaoliu/images/post_y.png" title="潮流生活百貨粉絲頁" alt="潮流生活百貨粉絲頁" /></a></div>'
       		.'<div class="fb-like" data-layout="button_count" data-href="https://www.facebook.com/pages/%E6%BD%AE%E6%B5%81%E7%94%9F%E6%B4%BB%E9%A4%A8-IN-COLLECTION-MART/355457898211?v=wall&amp;ref=sgm" data-width="49"  data-colorscheme="light" data-show-faces="false"  ></div>';
        
    }

    return $str;
}

?>