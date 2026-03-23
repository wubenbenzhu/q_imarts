<?php

/**
 * ECSHOP 团购商品前台文件
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: liubo $
 * $Id: group_buy.php 17217 2011-01-19 06:29:08Z liubo $
 */

define('IN_ECS', true);

require(dirname(__FILE__) . '/includes/init.php');

if ((DEBUG_MODE & 2) != 2)
{
    $smarty->caching = true;
}

/*------------------------------------------------------ */
//-- act 操作项的初始化
/*------------------------------------------------------ */
if (empty($_REQUEST['act']))
{
    $_REQUEST['act'] = 'list';
}
$smarty->assign('articles_index',  get_cat_articles(14));       // 新手必看文章列表
$sql = 'SELECT * FROM ' . $ecs->table("ad") . " WHERE position_id = 5 and enabled=1 and ".gmtime()." >= start_time and ".gmtime()." <= end_time and rate_areaid like '%".$_SESSION['area_rate_id']."%' order by end_time desc  ";

$ad_hd_ban = $db->getRow($sql);

if($ad_hd_ban)
{
	$ad_hd_ban['ad_link'] = "affiche.php?ad_id=".$ad_hd_ban['ad_id']."&amp;uri=" .urlencode($ad_hd_ban["ad_link"]);
	$ad_hd_ban['ad_code'] = DATA_DIR . "/afficheimg/".$ad_hd_ban['ad_code'];
}
$smarty->assign('ad_hd_ban', $ad_hd_ban);
/*------------------------------------------------------ */
//-- 团购商品 --> 团购活动商品列表
/*------------------------------------------------------ */
/*--start首頁彈窗處理*/
if ($_REQUEST['act'] == 'page_list')
{
	include('includes/cls_json.php');

	$json   = new JSON;
	$res    = array();
	$cat_id = intval($_REQUEST['id']);
	
	$page = isset($_REQUEST['page'])   && intval($_REQUEST['page'])  > 0 ? intval($_REQUEST['page'])+1  : 1;
	$size = isset($_CFG['page_size'])  && intval($_CFG['page_size']) > 0 ? intval($_CFG['page_size']) : 10;
	$brand = isset($_REQUEST['brand']) && intval($_REQUEST['brand']) > 0 ? intval($_REQUEST['brand']) : 0;
	$goods_name = $_REQUEST['goods_name'];
	$swvalue = $_REQUEST['swvalue'];
	$xwvalue = $_REQUEST['xwvalue'];
	$price_max = isset($_REQUEST['price_max']) && intval($_REQUEST['price_max']) > 0 ? intval($_REQUEST['price_max']) : 0;
	$price_min = isset($_REQUEST['price_min']) && intval($_REQUEST['price_min']) > 0 ? intval($_REQUEST['price_min']) : 0;
	$sort  = 'g.goods_id';
	$order = (isset($_REQUEST['order']) && in_array(trim(strtoupper($_REQUEST['order'])), array('ASC', 'DESC'))) ? trim($_REQUEST['order']) : $default_sort_order_method;
	$online_sale_z = isset($_REQUEST['online_sale_z'])  ? intval($_REQUEST['online_sale_z'])  : 0;
	$smarty->assign('online_sale_z',        $online_sale_z);
	$ext = ''; //商品查询条件扩展

	$filter_attr_str = isset($_REQUEST['filter_attr']) ? htmlspecialchars(trim($_REQUEST['filter_attr'])) : '0';

	$filter_attr_str = trim(urldecode($filter_attr_str));
	$filter_attr_str = preg_match('/^[\d\.]+$/',$filter_attr_str) ? $filter_attr_str : '';
	$filter_attr = empty($filter_attr_str) ? '' : explode('.', $filter_attr_str);
	$children = get_children2($cat_id,$swvalue,$xwvalue);


	$goodslist = category_get_goods($children, $brand, $price_min, $price_max, $ext, $size, $page, $sort, $order,0,$online_sale_z,$swvalue,$xwvalue,$goods_name);

	foreach ($goodslist as $gls=> $gl)
	{
		$goodslist[$gls]['pictures'] = get_goods_gallery($gl['goods_id']);   // 商品相册
	}
	$display ='';
	if($display == 'grid')
	{
		if(count($goodslist) % 2 != 0)
		{
			$goodslist[] = array();
		}
	}

	if (!empty($goodslist))
	{
		$res['err_msg'] = 0;
		//$res['result'] = $goodslist;
		$res['result'] = appendPage($goodslist);
	}
	else
	{
		$res['err_msg'] = 1;
		$res['result'] = $_REQUEST;
	}

	die($json->encode($res));
}
if ($_REQUEST['act'] == 'list')
{

$cat_id = isset($_REQUEST['cat_id'])  ? $_REQUEST['cat_id'] : 0;

$swvalue = isset($_REQUEST['swvalue'])  ? $_REQUEST['swvalue'] : 0;//輸入內衣胸下圍

$xwvalue = isset($_REQUEST['xwvalue'])  ? $_REQUEST['xwvalue'] : 0;//輸入胸圍罩杯

if(isset($_REQUEST['swvalue']))
{

}else
{
	if(isset($_SESSION["swvalue"]))
	{
		$swvalue = $_SESSION["swvalue"];
	}
}
if(isset($_REQUEST['xwvalue']))
{

}else
{
	if(isset($_SESSION["xwvalue"]))
	{
		$xwvalue= $_SESSION["xwvalue"];
	}
}
if($swvalue>0)
{
	$smarty->assign('swvalue',    $swvalue);
}
if($xwvalue>0)
{
	$smarty->assign('xwvalue',    $xwvalue);
}
$goods_name = isset($_REQUEST['goods_name'])  ? $_REQUEST['goods_name'] : 0;//輸入產品名
if(isset($goods_name)&&!empty($goods_name))
{
	$smarty->assign('goods_name',    $goods_name);
}
$cache_id = '';
    /* 如果没有缓存，生成缓存 */
    if (!$smarty->is_cached('underwear.html', $cache_id))
    {
    	//$cat_id = 178;

		//$goods_list = get_promote_goods1(" limit $sizebig,$size");
    	$default_sort_order_method = $_CFG['sort_order_method'] == '0' ? 'ASC' : 'desc';
		
		$default_sort_order_type   = $_CFG['sort_order_type'] == '0' ? 'g.goods_id' : ($_CFG['sort_order_type'] == '1' ? 'shop_price' : 'last_update');
		$page = isset($_REQUEST['page'])   && intval($_REQUEST['page'])  > 0 ? intval($_REQUEST['page'])+1  : 1;
		$size = isset($_CFG['page_size'])  && intval($_CFG['page_size']) > 0 ? intval($_CFG['page_size']) : 10;
		$brand = isset($_REQUEST['brand']) && intval($_REQUEST['brand']) > 0 ? intval($_REQUEST['brand']) : 0;
		$ext = ''; //商品查询条件扩展
		$price_max = isset($_REQUEST['price_max']) && intval($_REQUEST['price_max']) > 0 ? intval($_REQUEST['price_max']) : 0;
		$price_min = isset($_REQUEST['price_min']) && intval($_REQUEST['price_min']) > 0 ? intval($_REQUEST['price_min']) : 0;
		$sort  = (isset($_REQUEST['sort'])  && in_array(trim(strtolower($_REQUEST['sort'])), array('goods_id', 'shop_price', 'last_update'))) ? trim($_REQUEST['sort'])  : ' g.goods_id ';
		$order = (isset($_REQUEST['order']) && in_array(trim(strtoupper($_REQUEST['order'])), array('ASC', 'DESC'))) ? trim($_REQUEST['order']) : $default_sort_order_method;
		$online_sale_z = isset($_REQUEST['online_sale_z'])  ? intval($_REQUEST['online_sale_z'])  : 0;
		$children = get_children2($cat_id,$swvalue,$xwvalue);
		$goodslist = category_get_goods($children, $brand, $price_min, $price_max, $ext, $size, $page, $sort, $order,0,$online_sale_z,$swvalue,$xwvalue,$goods_name);
		$c_list = get_cat_list();
		$smarty->assign('c_list',$c_list);
    	$smarty->assign('goods_list',$goodslist); 
        /* 模板赋值 */
        $smarty->assign('cfg', $_CFG);
        assign_template();
        $position = assign_ur_here();
        $smarty->assign('page_title', $position['title']);    // 页面标题
        $smarty->assign('ur_here',    $position['ur_here']);  // 当前位置
        $smarty->assign('categories', get_categories_tree()); // 分类树
        $smarty->assign('helps',      get_shop_help());       // 网店帮助
        //$smarty->assign('top_goods',  get_top10());           // 销售排行
        $smarty->assign('promotion_info', get_promotion_info());
        $smarty->assign('feed_url',         ($_CFG['rewrite'] == 1) ? "feed-typegroup_buy.xml" : 'feed.php?type=group_buy'); // RSS URL
        //ajax 分页数据
        $smarty->assign('page',        $page);
        $smarty->assign('size',        $size);
        $smarty->assign('brand',       $brand);
        $smarty->assign('price_max',   $price_max);
        $smarty->assign('price_min',   $price_min);
        $smarty->assign('sort',        $sort);
        $smarty->assign('order',       $order);
        $filter_attr = '';
        $smarty->assign('filter_attr', $filter_attr);
        $sx = isset($_REQUEST['sx'])  ? intval($_REQUEST['sx'])  : 0;
        $smarty->assign('category',         $cat_id);
        $smarty->assign('sx',        1);
        assign_dynamic('underwear');
    }

    /* 显示模板 */
    $smarty->display('underwear.html', $cache_id);
}
elseif ($_REQUEST['act'] == 'page_list')
{
    include('includes/cls_json.php');
    
    $json   = new JSON;
    $jsonRes    = array();

    $time = gmtime();
    $order_type = $GLOBALS['_CFG']['recommend_order'];
    $where = '';
    if($_SESSION['area_rate_id']>0){
        $where .= " and g.area_shop_price like '%".$_SESSION['area_rate_id']."%' "; //显示该地区价格
    }
    /* 取得促销lbi的数量限制 */
    $num = get_library_number("recommend_promotion");
    $sql = 'SELECT count(g.goods_id)' .
            'FROM ' . $GLOBALS['ecs']->table('goods') . ' AS g ' .
            'LEFT JOIN ' . $GLOBALS['ecs']->table('brand') . ' AS b ON b.brand_id = g.brand_id ' .
            "LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
            "ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' ".
            'WHERE g.is_on_sale = 1 AND g.is_alone_sale = 1 AND g.is_delete = 0 ' .$where.
            " AND g.is_promote = 1 AND promote_start_date <= '$time' AND promote_end_date >= '$time' ";
    $sql .= $order_type == 0 ? ' ORDER BY g.sort_order, g.last_update DESC' : ' ORDER BY rnd ';
    
    $count = $db->getOne($sql);

    
    $size = 0;
    $sizebig = 0;
    if($count>0)
    {
        $page = isset($_REQUEST['page']) ? intval($_REQUEST['page']) + 1 : 1;
        $size = isset($_REQUEST['size']) ? intval($_REQUEST['size']) : 12;
        /* 计算总页数 */
        $page_count = ceil($count / $size);
    
        if ($page > $page_count)
        {   
           $jsonRes['err_msg'] = 1;
           die($json->encode($jsonRes));
        }
        $sizebig = ($page - 1) * $size;
    }
    else{
        $jsonRes['err_msg'] = 1;
        die($json->encode($jsonRes));
    } 

    $goods_list = get_promote_goods1(" limit $sizebig,$size");

    if (!empty($goods_list))
    {
        $jsonRes['page'] = $page;
         $jsonRes['aa'] = 3;
        $jsonRes['err_msg'] = 0;
        $jsonRes['result'] = appendPageProt($goods_list);
    } 
    else 
    { 
        $jsonRes['err_msg'] = 1;
    }

    die($json->encode($jsonRes)); 
}

function appendPageProt($res){
    $result = '';

    foreach ($res as $spec_key => $spec) {
        $result .= '<div class="wrap">';
        
        $result .= '<div class="item';
      if($spec['online_sale_z'] == 1)
      {
      	$result .=' online ';
      }
        $result .=' ">';
        $result .= '<div class="pic-box">';
        $result .= '<a class="pic">';
        $result .= '<img src="'.$spec['goods_img'].'" alt="">';
        $result .= '</a>';
        $result .= '</div>';
        $result .= '<div class="items-info">';
        $result .= '<p><a class="name">'.$spec['goods_name'].'</a></p>';
        $result .= '<del>'.$spec['shop_price'].'</del>';
        foreach ($spec['user_rank'] as $user_rank) {
            $result .= '<div class="normal-text">'.$user_rank['rank_name'].':<span class="main-color">'.$user_rank['price'].'</span></div>';
        }
        $result .='<p class="price-highlight"><span><b>'.$spec['promote_price'].'</b></span></p>';
        $result .='<div class="normal-text">開始時間：'.$spec['gmt_start_time'].'  </div>';
        $result .='<div class="normal-text">結束時間：'.$spec['gmt_end_time'].'  </div>';    
        $result .='<div class="btn-box">'; 
        $result .='<a href="goods.php?id='.$spec['id'].'" class="btn">立即搶購</a>';               
        $result .= '</div>';
        $result .= '</div>';
        $result .= '</div>';
        $result .= '</div>';
    }

    return $result;
}
function get_cat_info($cat_id)
{
	return $GLOBALS['db']->getRow('SELECT cat_name, keywords, cat_desc, style, grade, filter_attr, parent_id, cat_logo,banner_img FROM ' . $GLOBALS['ecs']->table('category') .
			" WHERE cat_id = '$cat_id'");
}
function get_cat_list()
{
	$sql = "select c.cat_id,c.cat_name from (select g.cat_id from ecs_goods as g ,ecs_underwear_type as t where g.goods_id=t.good_id and g.is_on_sale = 1 AND g.is_alone_sale = 1 and g.is_delete = 0  GROUP BY g.cat_id) as z left JOIN  ecs_category as c on z.cat_id=c.cat_id 
";
	$list = $GLOBALS['db']->getAll($sql);
	return $list;
}
/**
 * 获得分类下的商品
 *
 * @access  public
 * @param   string  $children
 * @return  array
 */
function category_get_goods($children, $brand, $min, $max, $ext, $size, $page, $sort, $order,$online_sale=0,$online_sale_z=0,$swvalue,$xwvalue,$goods_name='')
{

	//$display = $GLOBALS['display'];
	$where = "g.is_on_sale = 1 AND g.is_alone_sale = 1 AND ".
			"g.is_delete = 0  $children ";

	if ($brand > 0)
	{
		$where .=  "AND g.brand_id=$brand ";
	}
	if($goods_name !='')
	{
		$where .=  " AND g.goods_name like '%$goods_name%' ";
	}
	if($online_sale == 1){
		$where .=  "AND g.online_sale like '%".$_SESSION['area_rate_id']."%'";
	}
	if($online_sale_z == 1){
		$where .=  "AND g.online_sale_z = 1 ";
	}
	if ($min > 0)
	{
		$where .= " AND g.shop_price >= $min ";
	}

	if ($max > 0)
	{
		$where .= " AND g.shop_price <= $max ";
	}
	if($_SESSION['area_rate_id']>0){
		$where .= " and g.area_shop_price like '%".$_SESSION['area_rate_id']."%'"; //显示该地区价格
	}
	
		$sql = 'SELECT g.goods_id,g.volume_start_date,volume_end_date,g.dl_goods,g.online_sale_z, g.goods_name, g.goods_name_style, g.market_price, g.is_new, g.is_best, g.is_hot, g.is_shipping, g.shop_price AS org_price, ' .
				"IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS shop_price, g.promote_price, g.goods_type, " .
				'g.promote_start_date, g.promote_end_date, g.goods_brief, g.goods_thumb , g.goods_img ' .
				'FROM ' . $GLOBALS['ecs']->table('goods') . ' AS g ' .
				'LEFT JOIN ' . $GLOBALS['ecs']->table('member_price') . ' AS mp ' .
				"ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' " .
				"WHERE $where $ext ORDER BY $sort $order";
	
	

	
	
	$res = $GLOBALS['db']->selectLimit($sql, $size, ($page - 1) * $size);
	$now = gmtime();
	$arr = array();
	while ($row = $GLOBALS['db']->fetchRow($res))
	{
		
		$sql = "SELECT a.act_name FROM " . $GLOBALS['ecs']->table('goods_activity'). " as a,". $GLOBALS['ecs']->table('package_goods')." as p WHERE p.goods_id=".$row['goods_id']." and p.package_id=a.act_id and a.`start_time` <= '$now' AND a.`end_time` >= '$now' AND a.`act_type` = '4' AND a.is_online=1  and a.areaid like '%".$_SESSION['area_rate_id']."%' ORDER BY a.`end_time`";
		$arr[$row['goods_id']]['package_goods_name'] = $GLOBALS['db']->getOne($sql);
		$dl_pd = 0;
		if($_SESSION['user_id'])
		{
			$sql = "SELECT r.dl_pd FROM  ".$GLOBALS['ecs']->table('user_rank')." AS r , ".$GLOBALS['ecs']->table('users')." as u WHERE u.user_rank=r.rank_id and u.user_id=".$_SESSION['user_id'];
			$dl_pd = $GLOBALS['db']->getOne($sql);
		}
		 
		$dl_goods = $row['dl_goods'];



		$arr[$row['goods_id']]['goods_id']         = $row['goods_id'];
	
			$arr[$row['goods_id']]['goods_name']       = $row['goods_name'];
		
		$properties = get_goods_properties($row['goods_id']);  // 获得商品的规格和属性
		$arr[$row['goods_id']]['name']             = $row['goods_name'];
		$arr[$row['goods_id']]['online_sale_z']             = $row['online_sale_z'];
		$arr[$row['goods_id']]['goods_brief']      = $row['goods_brief'];
		$arr[$row['goods_id']]['goods_style_name'] = add_style($row['goods_name'],$row['goods_name_style']);

		$promote_price = bargain_price($row['promote_price'], $row['promote_start_date'], $row['promote_end_date']);
		if($swvalue>0&&$xwvalue>0)
		{
		
		$sql = " select g.goods_thumb,g.goods_sn,g.goods_name,p.goods_attr,p.stock_area,p.product_number
                from ecs_products as p
                left JOIN ecs_goods as g on p.goods_id = g.goods_id
                LEFT JOIN (
	                SELECT good_id
                            ,ifnull(goods_attr_id_c,0) as goods_attr_id_c
                            ,ifnull(goods_attr_id_s,0) as goods_attr_id_s
                            ,ifnull(goods_attr_id_k,0) as goods_attr_id_k
	                from ecs_underwear_type
	                where s_start<= ".$xwvalue." and ".$xwvalue." <= s_end
		                and x_start <= ".$swvalue." and ".$swvalue." <= x_end
                ) as ut on p.goods_id = ut.good_id
					and (ut.goods_attr_id_c =0 or (ut.goods_attr_id_c != 0 and find_in_set(ut.goods_attr_id_c,replace(p.goods_attr,'|',','))))
					and (ut.goods_attr_id_s =0 or (ut.goods_attr_id_s != 0 and find_in_set(ut.goods_attr_id_s,replace(p.goods_attr,'|',','))))
                    and (ut.goods_attr_id_k =0 or (ut.goods_attr_id_k != 0 and find_in_set(ut.goods_attr_id_k,replace(p.goods_attr,'|',','))))
                where ut.good_id = ".$row['goods_id']."
	                and p.areaid =1
        
                ORDER BY g.goods_sn";
		
		$cmlist = $GLOBALS['db']->getAll($sql);
		$attrstring_list = array();
		foreach ($cmlist as $key=>$value)
		{
			$attstring = str_replace("|",",",$value['goods_attr']);
			$sql = "select * from ".$GLOBALS['ecs']->table('goods_attr')." where goods_attr_id in(".$attstring.") and attr_id in (5,6,17)";
			$att_list = $GLOBALS['db']->getAll($sql);
			$atts = '';
			 
			foreach ($att_list as $k=>$v)
			{
				if($v['attr_id']==5)
				{
					$atts = $atts.'<p> 尺碼：<span >'.$v['attr_value'].'</span></p>';
				}else if($v['attr_id']==6)
				{
					$atts = $atts.'<p> 罩杯：<span >'.$v['attr_value'].'</span></p>';
				}else
				{
					$atts = $atts.'<p> <span > '.$v['attr_value'].'</span></p>';
				}
					
			}
			$attrstring_list[$key]['attr'] = $atts;
		}
		
		$a = array_unique($attrstring_list,SORT_REGULAR  );
		$arr[$row['goods_id']]['attstring'] = $a;
		
		}
		
		
		if($_SESSION['area_rate_id'] > 0)
		{
			//$sql = "SELECT price FROM ".$GLOBALS['ecs']->table('price_area')."  WHERE  (price_type='volume_price' or price_type='sn_volume_price') and goods_id=".$row['goods_id']." and areaid=0 and areaid_rate=".$_SESSION['area_rate_id']." order by price " ;
			 
			if($dl_pd==1&&$dl_goods==1)
			{
				$shop_price_rate = get_price_area($row['goods_id'],0,'shop_price',0,0,4);//代理登陆代理商品取香港价格
				$market_price_rate = get_price_area($row['goods_id'],0,'market_price',0,0,4);//代理登陆代理商品取香港价格
				$arr[$row['goods_id']]['shop_price_c'] = $shop_price_rate;
				$arr[$row['goods_id']]['shop_price']   = 'HKD $ '.$shop_price_rate;
				$arr[$row['goods_id']]['market_price'] = 'HKD $ '.$market_price_rate;
			}else
			{
				$shop_price_rate = get_price_area($row['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']);//取地区价格
				$market_price_rate = get_price_area($row['goods_id'],0,'market_price',0,0,$_SESSION['area_rate_id']);
				$arr[$row['goods_id']]['shop_price_c'] = $shop_price_rate;
				$arr[$row['goods_id']]['shop_price']   = price_format($shop_price_rate);
				$arr[$row['goods_id']]['market_price'] = price_format($market_price_rate);
			}
		}
		$min_price = get_goods_price_small($row['goods_id']);
		$arr[$row['goods_id']]['min_price'] = $min_price;
		$time = gmtime();
		if($row['volume_start_date']<=$time&&$row['volume_end_date']>=$time)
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
				$sql = "SELECT price,num FROM ".$GLOBALS['ecs']->table('price_area')."  WHERE  (price_type='volume_price' or price_type='sn_volume_price') and goods_id=".$row['goods_id']." and areaid=0 and areaid_rate=4 order by price " ;
				 
			}else
			{
				$sql = "SELECT price,num FROM ".$GLOBALS['ecs']->table('price_area')."  WHERE  (price_type='volume_price' or price_type='sn_volume_price') and goods_id=".$row['goods_id']." and areaid=0 and areaid_rate=".$_SESSION['area_rate_id']." order by price " ;
				 
			}
			$goods_list_num = $GLOBALS['db']->getRow($sql);
			 
			 
			if ($shop_price_rate>$goods_list_num['price']&&$goods_list_num['price']!=0&&$pan_s>0) {
		
				$shop_price_rate1 =$goods_list_num['price'];
			}
			 
			if($dl_pd==1&&$dl_goods==1)
			{
				
				if($pan_s>0)
				{
					$arr[$row['goods_id']]['shop_price_mes']   = '滿'.$goods_list_num['num'].'件';
					
				}
				//
			}else
			{
				
				if($pan_s>0)
				{
					//$goods[$idx]['shop_price_mes']   = '滿'.$goods_list_num['num'].'件，立刻優惠至'.price_format($shop_price_rate).'件';
					$arr[$row['goods_id']]['shop_price_mes']   = '滿'.$goods_list_num['num'].'件';
					
				}
				//$goods[$idx]['shop_price_mes']   = '滿'.$goods_list_num.'件，立刻優惠至'.price_format($shop_price_rate).'件';
			}
		}
		if($pan_s>0)
		{
			$p_type = '';
		}else
		{
			$p_type = get_promotion_info($row['goods_id']);
			 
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
		
				foreach ($xlh as $key=>$v)
				{
					if($p_type[0]['act_type']==4)
					{
						$zk_price = $shop_price_rate*$v/10;
		
					}
					if($p_type[0]['act_type']==2)
					{
		
						$zk_price = $shop_price_rate*$v/100;
					}
		
					if(isset($v['buy'])&&$v['buy']>0&&isset($v[$_SESSION['area_rate_id']])&&$v[$_SESSION['area_rate_id']]>0)
					{
						$zk_price = $v[$_SESSION['area_rate_id']]/$v['buy'];
		
		
					}
					if($p_type[0]['act_type']==3)
					{
						$zk_price= ($shop_price_rate * ($key-$v)) / ($key );
		
						 
					}
				}
				if($dl_pd==1&&$dl_goods==1)
				{
					//$goods[$idx]['promotion_type']['act_name'] = $p_type[0]['act_name']; //参加的活动
					
				}else
				{
					$arr[$row['goods_id']]['shop_price_mes'] = $p_type[0]['act_name']; //参加的活动
					
		
				}
			}
			else
			{
				$arr[$row['goods_id']]['shop_price_mes']= $p_type[0]; //参加的活动
			}
		
		}else{
			
		}
		
		
		
		if($dl_pd==1&&$dl_goods==1)
		{
			$arr[$row['goods_id']]['min_price_format'] = 'HKD $ '.$min_price;
		}else
		{
			$arr[$row['goods_id']]['min_price_format'] = price_format($min_price);
		}
		 
		$now = gmtime();
		if($dl_pd==1&&$dl_goods==1)
		{
			$sql_v="select price,num from ".$GLOBALS['ecs']->table('price_area')." as p, ".$GLOBALS['ecs']->table('goods')." as g  where p.goods_id =".$row['goods_id'].
			" and p.areaid_rate =4 and p.areaid = 0 and g.goods_id=p.goods_id and  g.volume_start_date <= $now and g.volume_end_date >= $now  and (p.price_type = 'volume_price' or p.price_type = 'sn_volume_price') order by price";
			 
		}else
		{
			$sql_v="select price,num from ".$GLOBALS['ecs']->table('price_area')." as p, ".$GLOBALS['ecs']->table('goods')." as g  where p.goods_id =".$row['goods_id'].
			" and p.areaid_rate =".$_SESSION['area_rate_id']." and p.areaid = 0 and g.goods_id=p.goods_id and  g.volume_start_date <= $now and g.volume_end_date >= $now  and (p.price_type = 'volume_price' or p.price_type = 'sn_volume_price') order by price";
			 
		}

		$volume_type = $GLOBALS['db']->getRow($sql_v);
		if($volume_type){
			$arr[$row['goods_id']]['volume_type'] = 1;
			$arr[$row['goods_id']]['volume_type_name'] = '滿'.$volume_type['num'].'件';
		}
		if($dl_pd==1&&$dl_goods==1)
		{
			$sql_g="select sum(p.price) from ".$GLOBALS['ecs']->table('price_area')." as p, ".$GLOBALS['ecs']->table('goods_activity')." as f where p.goods_id = ".$row['goods_id'].
			" and p.price_type = 'group_price' and p.hd_id = f.act_id and f.act_type = 1 and f.start_time >= ".$now." and f.end_time <= ".$now." and p.areaid_rate =".$_SESSION['area_rate_id'].
			" and p.areaid = 0 and f.areaid like '%4%'";
		}else
		{
			$sql_g="select sum(p.price) from ".$GLOBALS['ecs']->table('price_area')." as p, ".$GLOBALS['ecs']->table('goods_activity')." as f where p.goods_id = ".$row['goods_id'].
			" and p.price_type = 'group_price' and p.hd_id = f.act_id and f.act_type = 1 and f.start_time >= ".$now." and f.end_time <= ".$now." and p.areaid_rate =".$_SESSION['area_rate_id'].
			" and p.areaid = 0 and f.areaid like '%".$_SESSION['area_rate_id']."%'";
		}

		 
		$group_type = $GLOBALS['db']->getOne($sql_g);

		if($group_type > 0){
			$arr[$row['goods_id']]['group_type'] = 1;
		}
		if($volume_type >0 || $group_type >0 || $promote_price > 0 || $row['is_shipping']>0){
			$arr[$row['goods_id']]['actp_type'] = 1;
		}
		$arr[$row['goods_id']]['is_shipping']      = $row['is_shipping'];
		$arr[$row['goods_id']]['type']             = $row['goods_type'];
		$arr[$row['goods_id']]['goods_thumb']      = get_image_path($row['goods_id'], $row['goods_thumb'], true);
		$arr[$row['goods_id']]['goods_img']        = get_image_path($row['goods_id'], $row['goods_img']);
		$arr[$row['goods_id']]['url']              = build_uri('goods', array('gid'=>$row['goods_id']), $row['goods_name']);
		$gallery_list = get_goods_gallery($row['goods_id']); // 商品相册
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
		$sql = "select areaid from ".$GLOBALS['ecs']->table('area')." where AreaExchangeRateId = ".$_SESSION['area_rate_id'];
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
function category_get_goods_c($children, $brand, $min, $max, $ext, $size, $page, $sort, $order,$online_sale=0,$online_sale_z=0,$goods_name='')
{

	$display = $GLOBALS['display'];
	$where = "g.is_on_sale = 1 AND g.is_alone_sale = 1 AND ".
			"g.is_delete = 0  $children ";
	if ($brand > 0)
	{
		$where .=  "AND g.brand_id=$brand ";
	}
	if($goods_name !='')
	{
		$where .=  " AND g.goods_name like '%$goods_name%' ";
	}
	if($online_sale == 1){
		$where .=  "AND g.online_sale like '%".$_SESSION['area_rate_id']."%'";
	}
	if($online_sale_z == 1){
		$where .=  "AND g.online_sale_z = 1 ";
	}
	if ($min > 0)
	{
		$where .= " AND g.shop_price >= $min ";
	}

	if ($max > 0)
	{
		$where .= " AND g.shop_price <= $max ";
	}
	if($_SESSION['area_rate_id']>0){
		$where .= " and g.area_shop_price like '%".$_SESSION['area_rate_id']."%'"; //显示该地区价格
	}
	
		
		$sql = 'SELECT g.goods_id ' .
				'FROM ' . $GLOBALS['ecs']->table('goods') . ' AS g ' .
				'LEFT JOIN ' . $GLOBALS['ecs']->table('member_price') . ' AS mp ' .
				"ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' " .
				"WHERE $where $ext ORDER BY $sort $order";
	




	$res = $GLOBALS['db']->getAll($sql);
	
	$totals = count($res);

	return $totals;
}

/**
 * 获得分类下的商品总数
 *
 * @access  public
 * @param   string     $cat_id
 * @return  integer
 */
function get_cagtegory_goods_count($children, $brand = 0, $min = 0, $max = 0, $ext='',$online_sale=0,$online_sale_z=0)
{
	$where  = "g.is_on_sale = 1 AND g.is_alone_sale = 1 AND g.is_delete = 0 AND ($children OR " . get_extension_goods($children) . ')';
	if($_SESSION['area_rate_id']>0){
		$where .= " and g.area_shop_price like '%".$_SESSION['area_rate_id']."%'"; //显示该地区价格
	}
	if ($brand > 0)
	{
		$where .=  " AND g.brand_id = $brand ";
	}

	if($online_sale == 1){
		$where .=  "AND g.online_sale like '%".$_SESSION['area_rate_id']."%'";
	}
	if($online_sale_z == 1){
		$where .=  "AND g.online_sale_z = 1 ";
	}
	if ($min > 0)
	{
		$where .= " AND g.shop_price >= $min ";
	}

	if ($max > 0)
	{
		$where .= " AND g.shop_price <= $max ";
	}

	/* 返回商品总数 */
	return $GLOBALS['db']->getOne('SELECT COUNT(*) FROM ' . $GLOBALS['ecs']->table('goods') . " AS g WHERE $where $ext");
}
function get_children2($cat_id,$swvalue,$xwvalue)
{
	$ext = '';
	if($cat_id==0)
	{
		$ext_group_goods = array();
		$sql = " select g.goods_id
                from ecs_products as p
                left JOIN ecs_goods as g on p.goods_id = g.goods_id
                LEFT JOIN (
	                SELECT good_id
                            ,ifnull(goods_attr_id_c,0) as goods_attr_id_c
                            ,ifnull(goods_attr_id_s,0) as goods_attr_id_s
                            ,ifnull(goods_attr_id_k,0) as goods_attr_id_k
	                from ecs_underwear_type
	                where s_start<= ".$xwvalue." and ".$xwvalue." <= s_end
		                and x_start <= ".$swvalue." and ".$swvalue." <= x_end
                ) as ut on p.goods_id = ut.good_id
					and (ut.goods_attr_id_c =0 or (ut.goods_attr_id_c != 0 and find_in_set(ut.goods_attr_id_c,replace(p.goods_attr,'|',','))))
					and (ut.goods_attr_id_s =0 or (ut.goods_attr_id_s != 0 and find_in_set(ut.goods_attr_id_s,replace(p.goods_attr,'|',','))))
                    and (ut.goods_attr_id_k =0 or (ut.goods_attr_id_k != 0 and find_in_set(ut.goods_attr_id_k,replace(p.goods_attr,'|',','))))
                where ut.good_id is not null
	                and p.areaid =1
        
                ORDER BY g.goods_sn";

		$ext_group_goods = $GLOBALS['db']->getColCached($sql);
		$ext .= ' AND ' . db_create_in($ext_group_goods, 'g.goods_id');


	}else
	{
		$children = get_children($cat_id);

		$sql = " select g.goods_id
                from ecs_products as p
                left JOIN ecs_goods as g on p.goods_id = g.goods_id
                LEFT JOIN (
	                SELECT good_id
                            ,ifnull(goods_attr_id_c,0) as goods_attr_id_c
                            ,ifnull(goods_attr_id_s,0) as goods_attr_id_s
                            ,ifnull(goods_attr_id_k,0) as goods_attr_id_k
	                from ecs_underwear_type
	                where s_start<= ".$xwvalue." and ".$xwvalue." <= s_end
		                and x_start <= ".$swvalue." and ".$swvalue." <= x_end
                ) as ut on p.goods_id = ut.good_id
					and (ut.goods_attr_id_c =0 or (ut.goods_attr_id_c != 0 and find_in_set(ut.goods_attr_id_c,replace(p.goods_attr,'|',','))))
					and (ut.goods_attr_id_s =0 or (ut.goods_attr_id_s != 0 and find_in_set(ut.goods_attr_id_s,replace(p.goods_attr,'|',','))))
                    and (ut.goods_attr_id_k =0 or (ut.goods_attr_id_k != 0 and find_in_set(ut.goods_attr_id_k,replace(p.goods_attr,'|',','))))
                where ut.good_id is not null
	                and p.areaid =1
        
                ORDER BY g.goods_sn";

		$ext_group_goods = $GLOBALS['db']->getColCached($sql);
		$ext .= ' AND ' . db_create_in($ext_group_goods, 'g.goods_id');
		$sql = 'SELECT goods_id FROM ' . $GLOBALS['ecs']->table('goods_cat') . " AS g WHERE $children";
		$extension_goods_array = $GLOBALS['db']->getCol($sql);
		//$ext .= ' AND ' . db_create_in($extension_goods_array, 'g.goods_id');
		$ext .= ' and  '.$children;

	}

	return $ext;
}
//追加分页
function appendPage($res){

	$result = '';
	foreach ($res as $k => $v) {
		$result .= '
      <div class="buys_list">
	<div class="m_b5">';
			 
		$result .= '<div class="buy_imgfudong"><img src="https://www.qunmara.com/images/jianyi.png"></div>';
		$result .= '<div class="buys_imgshop"><a href="'.$v['url'].'" ><img src="https://www.qunmara.com/'.$v['goods_img'].'"></a></div></div>';
		
		$result .= ' <div class="title"><a href="'.$v['url'].'" style="color: black">'.$v['goods_name'].'</a></div>
				<div class="title"><span>建议尺寸：</span><span class="price main-color">';
		if(isset($v['attstring']))
		foreach ($v['attstring'] as $z2=>$vz2)
		{
			$result .=$vz2['attr'];
		}
		$result .= '</span></div>';
		
		$result .= '<div class="title"><span>優惠：';
		if(isset($v['shop_price_mes']))
		{
			$result .= $v['shop_price_mes'];
		}
		$result .= '</span></div>
		 <input type="hidden" id="beigoodsprice_'.$v['goods_id'].'" value="'.$v['min_price'].'">';
		
		
		$result .= ' <div class="title">';
		if($v['min_price'])
		{
			$result .='<span>價格：</span><span class="text-decoration">'.$v['shop_price'].'</span><span class="main-color" id="onebeigoodsprice_'.$v['goods_id'].'">'.$v['min_price_format'].'起</span>';
		}else
		{
			$result .='<span>價格：</span><span class="text-decoration" >價格：'.$v['market_price'].'</span><span class="main-color" id="onebeigoodsprice_'.$v['goods_id'].'">';
			if(isset($v['promote_price']))
			{
				$result .=$v['promote_price'];
			}else 
			{
				$result .=$v['shop_price'];
			}
			$result .='</span>';
		}
		$result .='</div>';
		
		
		$result .='<div id="div_'.$v['goods_id'].'">';
		
		foreach ($v['specification'] as $spec_key=> $spe) {
			$result .= '<div  class="title">
     <dl class="buys_color">
     <dt class="buys_color_dt">';
			$result .= $spe['name'].':</dt>';
			$result .= '<dd>
                       <ul class="infotop buys_color_ul" >';
			
			foreach($spe['values'] as $spe_value){
				$result .= '<li class="buys_color_ul_li"  id="url_'.$spe_value['id'].'_'.$v['goods_id']
				.'" onclick="changeP(\'spec_'.$spec_key.'_'.$v['goods_id'].'\',\''.$spe_value['id'].'\','.$v['goods_id'].','.$spec_key.')" >';
				
				$result .= '<span name="sp_url_'.$spec_key.'_'.$v['goods_id'].'" >'.$spe_value['label'].'</span>';
		
				$result .= '<input style="display:none" id="spec_value_'.$spe_value['id'].'_'.$v['goods_id'].'" type="radio" name="spec_'.$spec_key.'_'.$v['goods_id'].'" value="'.$spe_value['id'].'"/>';
				$result .= '</li>';
			}
		
			$result .= '<input type="hidden" name="attr_'.$v['goods_id'].'" id="attr_'.$spec_key.'_'.$v['goods_id'].'"  />';
			$result .= ' </ul>
					   </dd>
				   </dl>
			   </div>';
		}
		if(empty($v['specification']))
		{
			$result .= '<div  class="title">
     <dl class="buys_color">
     <dt class="buys_color_dt">';
			$result .= '</dt>';
			$result .= '<dd><ul class="buys_tddl_flex"><li></li>';
			$result .= ' </ul>
					   </dd>
				   </dl>
			   </div>';
		}
		$result .= '</div></div>';
		
		foreach ($v['specification'] as $spec_key => $spe) {
			$result .= '<input type="hidden" name="attr_a_'.$v['goods_id'].'" id="attr_a_'.$spec_key.'_'.$v['goods_id'].'" />';
		}
		
		$result .= '<div class="pt_7">
     <dl class="buys_number_box">
       <dt style="padding-right: 5px;">数量：</dt>
          <div class="buys_number">
            <span class="buys_reduce">
             <i class="iconfont icon-minus" onclick="changeNum(this,-1)"></i></span>';
		$result .= '<input type="text" name="number_'.$v['goods_id'].'" id="number_'.$v['goods_id'].'" min="1" class="buys_number_input" value="1" onkeyup="1==this.value.length?this.value=this.value.replace(/[^1-9]/g,\'\'):this.value=this.value.replace(/\D/g,\'\')" onafterpaste="1==this.value.length?this.value=this.value.replace(/[^1-9]/g,\'\'):this.value=this.value.replace(/\D/g,\'\')" >';
		$result .='<span class="buys_add"><i class="iconfont icon-plus" onclick="changeNum(this,1)"></i></span>
          </div>
       </dl>
 </div>
                                     
                  
<div><button class="buys_addcarts" ';
		$result .= $v['specification'] ? 'onclick="addtocart('.$v['goods_id'].',0,'."'".$v['goods_name']."'".')"' : 'onclick="addtocart('.$v['goods_id'].',1,'."'".$v['goods_name']."'".')"';
		$result .='>加入購物車</button></div>
	
</div>
';
		
	}

	return $result;
}
?>