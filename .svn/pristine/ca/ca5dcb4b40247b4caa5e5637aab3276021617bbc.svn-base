<?php

/**
 * ECSHOP 商品分类
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: liubo $
 * $Id: category.php 17217 2011-01-19 06:29:08Z liubo $
*/
// 启用所有错误报告

error_reporting(E_ALL);
// 显示错误信息
ini_set('display_errors', 'On');
// 确保错误信息输出到浏览器
ini_set('html_errors', 'On');
if (defined('IN_ECS')) {
	
}else
{
	define('IN_ECS', true);
	require(dirname(__FILE__) . '/includes/init.php');
}




if ((DEBUG_MODE & 2) != 2)
{
    $smarty->caching = true;
}
$smarty->assign('script_name', 'category');
/*------------------------------------------------------ */
//-- INPUT
/*------------------------------------------------------ */
require_once(ROOT_PATH . 'languages/' . $_CFG['lang'] . '/common.php');
if (file_exists(ROOT_PATH . 'languages/' . $_CFG['lang'] . '/category.php')) {
    require_once(ROOT_PATH . 'languages/' . $_CFG['lang'] . '/category.php');
}
$smarty->assign('lang', $_LANG);



/* 获得请求的分类 ID */
if (isset($_REQUEST['id']))
{
    $cat_id = intval($_REQUEST['id']);
	
}
elseif (isset($_REQUEST['category']))
{
    $cat_id = intval($_REQUEST['category']);
}
else
{
	
	
    /* 如果分类ID为0，则返回首页 */
    ecs_header("Location: ./\n");

    exit;
}



/*----------------------------------------------------------*/
/*---------start  ajax分頁*/
/*--start首頁彈窗處理*/
if (isset($_REQUEST['act'])&&$_REQUEST['act'] == 'page_list')
{
	include('includes/cls_json.php');
	
	$json   = new JSON;
	$res    = array();
    if($cat_id==6666)
    {
    	$children = 6666;
    }else 
    {
    	$children = get_children($cat_id);
    }
    
    $page = isset($_REQUEST['page'])   && intval($_REQUEST['page'])  > 0 ? intval($_REQUEST['page'])+1  : 1;
    $size = isset($_CFG['page_size'])  && intval($_CFG['page_size']) > 0 ? intval($_CFG['page_size']) : 12;
    $brand = isset($_REQUEST['brand']) && intval($_REQUEST['brand']) > 0 ? intval($_REQUEST['brand']) : 0;
    
    $price_max = isset($_REQUEST['price_max']) && intval($_REQUEST['price_max']) > 0 ? intval($_REQUEST['price_max']) : 0;
    $price_min = isset($_REQUEST['price_min']) && intval($_REQUEST['price_min']) > 0 ? intval($_REQUEST['price_min']) : 0;
    $sort  = 'goods_id';
    $order = (isset($_REQUEST['order']) && in_array(trim(strtoupper($_REQUEST['order'])), array('ASC', 'DESC'))) ? trim($_REQUEST['order']) : $default_sort_order_method; 
    $online_sale_z = isset($_REQUEST['online_sale_z'])  ? intval($_REQUEST['online_sale_z'])  : 0;
    $smarty->assign('online_sale_z',        $online_sale_z);
    $keyword = isset($_REQUEST['keyword'])  ? trim($_REQUEST['keyword'])  : '';
    $zb_goods = isset($_REQUEST['zb_goods'])  ? intval($_REQUEST['zb_goods'])  : 0;
    $smarty->assign('zb_goods',        $zb_goods);
    $ext = ''; //商品查询条件扩展

	$kw_param = isset($_REQUEST['kw']) ? $_REQUEST['kw'] : '';
	$tag_param = isset($_REQUEST['tag']) ? $_REQUEST['tag'] : '';
	$sort_param = isset($_REQUEST['sort']) ? $_REQUEST['sort'] : 'ALL'; // 默认值为ALL
	

	// 处理关键字参数（去掉"kw:"前缀）
	/*$keywords = '';
	if ($kw_param && strpos($kw_param, 'kw:') === 0) {
		$keywords = substr($kw_param, 3);
	} else {
		$keywords = $kw_param;
	}*/

	// 处理tag参数
	$tags = '';
	if ($tag_param) {
		$tags = $tag_param; // tag参数格式：tag:style_wireless333,tag:style_wireless555
	}

    $filter_attr_str = isset($_REQUEST['filter_attr']) ? htmlspecialchars(trim($_REQUEST['filter_attr'])) : '0';
	$typess = isset($_REQUEST['typess']) ? htmlspecialchars(trim($_REQUEST['typess'])) : '';
    $filter_attr_str = trim(urldecode($filter_attr_str));
    $filter_attr_str = preg_match('/^[\d\.]+$/',$filter_attr_str) ? $filter_attr_str : '';
    $filter_attr = empty($filter_attr_str) ? '' : explode('.', $filter_attr_str);
    $cat = get_cat_info($cat_id);
    /* 扩展商品查询条件 */
/* 属性筛选 */
    $ext = ''; //商品查询条件扩展
    if ($cat['filter_attr'] > 0)
    {
        $cat_filter_attr = explode(',', $cat['filter_attr']);       //提取出此分类的筛选属性
       
        $all_attr_list = array();

        foreach ($cat_filter_attr AS $key => $value)
        {
            $sql = "SELECT a.attr_name FROM " . $ecs->table('attribute') . " AS a, " . $ecs->table('goods_attr') . " AS ga, " . $ecs->table('goods') . " AS g WHERE ($children OR " . get_extension_goods($children) . ") AND a.attr_id = ga.attr_id AND g.goods_id = ga.goods_id AND g.is_delete = 0 AND g.is_on_sale = 1 AND g.is_alone_sale = 1 AND a.attr_id='$value'";
           
            if($temp_name = $db->getOne($sql))
            {
				if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']=='zh-en')
				{
					$sql = "SELECT a.attr_name_en FROM " . $ecs->table('attribute') . " AS a, " . $ecs->table('goods_attr') . " AS ga, " . $ecs->table('goods') . " AS g WHERE ($children OR " . get_extension_goods($children) . ") AND a.attr_id = ga.attr_id AND g.goods_id = ga.goods_id AND g.is_delete = 0 AND g.is_on_sale = 1 AND g.is_alone_sale = 1 AND a.attr_id='$value'";
					$temp_name_en =  $db->getOne($sql);
					if(isset($temp_name_en)&&$temp_name_en!='')
					{
						$temp_name = $temp_name_en;
					}
				}
                $all_attr_list[$key]['filter_attr_name_id'] = $key;
                $all_attr_list[$key]['filter_attr_name'] = $temp_name;

                $sql = "SELECT a.attr_id, MIN(a.goods_attr_id ) AS goods_id, a.attr_value AS attr_value,a.attr_value_en AS attr_value_en FROM " . $ecs->table('goods_attr') . " AS a, " . $ecs->table('goods') .
                       " AS g" .
                       " WHERE ($children OR " . get_extension_goods($children) . ') AND g.goods_id = a.goods_id AND g.is_delete = 0 AND g.is_on_sale = 1 AND g.is_alone_sale = 1 '.
                       " AND a.attr_id='$value' ".
                       " GROUP BY a.attr_value";
               
                $attr_list = $db->getAll($sql);

                $temp_arrt_url_arr = array();

                for ($i = 0; $i < count($cat_filter_attr); $i++)        //获取当前url中已选择属性的值，并保留在数组中
                {
                    $temp_arrt_url_arr[$i] = !empty($filter_attr[$i]) ? $filter_attr[$i] : 0;
                }

                $temp_arrt_url_arr[$key] = 0;                           //“全部”的信息生成
                $temp_arrt_url = implode('.', $temp_arrt_url_arr);
				if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']=='zh-en')
				{
					$all_attr_list[$key]['attr_list'][0]['attr_value'] = 'all';
				}else
				{
					$all_attr_list[$key]['attr_list'][0]['attr_value'] = '全部';
				}
                
                $all_attr_list[$key]['attr_list'][0]['url'] = build_uri('category', array('cid'=>$cat_id, 'bid'=>$brand, 'price_min'=>$price_min, 'price_max'=>$price_max, 'filter_attr'=>$temp_arrt_url), $cat['cat_name']);
                $all_attr_list[$key]['attr_list'][0]['selected'] = empty($filter_attr[$key]) ? 1 : 0;

                foreach ($attr_list as $k => $v)
                {
                    $temp_key = $k + 1;
                    $temp_arrt_url_arr[$key] = $v['goods_id'];       //为url中代表当前筛选属性的位置变量赋值,并生成以‘.’分隔的筛选属性字符串
                    $temp_arrt_url = implode('.', $temp_arrt_url_arr);
					if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']=='zh-en')
						{
							if(isset($v['attr_value_en'])&&$v['attr_value_en']!='')
							{
								$all_attr_list[$key]['attr_list'][$temp_key]['attr_value'] = $v['attr_value_en'];
							}else
							{
								$all_attr_list[$key]['attr_list'][$temp_key]['attr_value'] = $v['attr_value'];
							}
						}else
						{
							$all_attr_list[$key]['attr_list'][$temp_key]['attr_value'] = $v['attr_value'];
						}
                    
                    $all_attr_list[$key]['attr_list'][$temp_key]['url'] = build_uri('category', array('cid'=>$cat_id, 'bid'=>$brand, 'price_min'=>$price_min, 'price_max'=>$price_max, 'filter_attr'=>$temp_arrt_url), $cat['cat_name']);

                    if (!empty($filter_attr[$key]) AND $filter_attr[$key] == $v['goods_id'])
                    {
                        $all_attr_list[$key]['attr_list'][$temp_key]['selected'] = 1;
                    }
                    else
                    {
                        $all_attr_list[$key]['attr_list'][$temp_key]['selected'] = 0;
                    }
                }

                $all_attr_list[$key]['count'] = count($all_attr_list[$key]['attr_list']);
            }

        }
        
        $smarty->assign('filter_attr_list',  $all_attr_list);
        
        /* 扩展商品查询条件 */
        if (!empty($filter_attr))
        {
            $ext_sql = "SELECT DISTINCT(b.goods_id) FROM " . $ecs->table('goods_attr') . " AS a, " . $ecs->table('goods_attr') . " AS b " .  "WHERE ";
            $ext_group_goods = array();

            foreach ($filter_attr AS $k => $v)                      // 查出符合所有筛选属性条件的商品id */
            {
                if (is_numeric($v) && $v !=0 &&isset($cat_filter_attr[$k]))
                {
                    $sql = $ext_sql . "b.attr_value = a.attr_value AND b.attr_id = " . $cat_filter_attr[$k] ." AND a.goods_attr_id = " . $v;
                    $ext_group_goods = $db->getColCached($sql);
                   
                    $ext .= ' AND ' . db_create_in($ext_group_goods, 'g.goods_id');
                }
            }
        }
    }           
   
   // $sort_param = isset($_REQUEST['sort']) ? $_REQUEST['sort'] : 'ALL'; // 默认值为ALL
    
    $goodslist = category_get_goods($children, $brand, $price_min, $price_max, $ext, $size, $page, $sort, $order,0,$online_sale_z,$zb_goods,$_SESSION['lang_s'],$typess,$keyword,$tags,$sort_param);
       foreach ($goodslist as $gls => $gl) {
    // 获取主图（保留原始格式）
    $main_img = $gl['goods_thumb'];
    
    // 获取相册图 - 只提取图片URL字符串
    $gallery = $GLOBALS['db']->getAll("
        SELECT img_url 
        FROM " . $GLOBALS['ecs']->table('goods_gallery') . " 
        WHERE goods_id = '{$gl['goods_id']}' 
        ORDER BY img_id
    ");
    
    // 提取纯URL字符串（不是数组）
    $gallery_urls = array_map(function($item) {
        return $item['img_url'];
    }, $gallery);
    
    // 赋值到商品数据（保留原始格式）
    $goodslist[$gls]['gallery'] = $gallery_urls;  // 纯URL数组
    $goodslist[$gls]['pictures_total'] = 1 + count($gallery_urls);  // 主图+相册总数
}
	
    if (!empty($goodslist))
    {
        //$res['err_msg'] = 0;
        //$res['result'] = $goodslist;
        //$res['result'] = appendPage($goodslist);
		  // 1. 将商品数据分配给Smarty模板
$html = '';
foreach ($goodslist as $goods) {
    // 每次循环独立分配变量
    $smarty->assign('goods', $goods);
    
    // 直接渲染子模板
    $html .= $smarty->fetch('library/goods_card.lbi');
}
    
    // 3. 返回HTML结构
    $res['err_msg'] = 0;
    $res['result'] = $html; // 返回渲染后的HTML
	//$res['init_command'] = 'initAllCards();';
    } 
    else 
    {   
        $res['err_msg'] = 1;
        $res['result'] = $_REQUEST;
    }

	die($json->encode($res));
}
if (isset($_REQUEST['act'])&&$_REQUEST['act'] == 'xwvalue_list')
{
	include('includes/cls_json.php');

	$json   = new JSON;
	$res    = array();
	$swvalue = $_REQUEST['swvalue'];
	$xwvalue = $_REQUEST['xwvalue'];
	$_SESSION["swvalue"] = $swvalue;
	$_SESSION["xwvalue"] = $xwvalue;
	$id = $_REQUEST['goods_id'];
	if($id>0)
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
                where ut.good_id = ".$id."
	                and p.areaid =1
        
                ORDER BY g.goods_sn";
		$cmlist = $db->getAll($sql);
		$attrstring_list = array();
		foreach ($cmlist as $key=>$value)
		{
			$attstring = str_replace("|",",",$value['goods_attr']);
			$sql = "select * from ".$ecs->table('goods_attr')." where goods_attr_id in(".$attstring.") and attr_id in (5,6,17)";
			$att_list = $db->getAll($sql);
			$atts = '';
			 
			foreach ($att_list as $k=>$v)
			{
				if($v['attr_id']==5)
				{
					$atts = $atts.'<p> 建議尺碼：<span >'.$v['attr_value'].'</span></p>';
				}else if($v['attr_id']==6)
				{
					$atts = $atts.'<p> 建議罩杯：<span >'.$v['attr_value'].'</span></p>';
				}else
				{
					$atts = $atts.'<p> 建議：<span > '.$v['attr_value'].'</span></p>';
				}
					
			}
			$attrstring_list[$key]['attr'] = $atts;
		}
		
		$a = array_unique($attrstring_list);
		$rtstring = '';
		foreach ($a as $kk=>$vv)
		{
			$rtstring = $rtstring.$vv['attr'];
		}
	if($rtstring=='')
		{
			$res['goods_ct'] = '   ';
		}else 
		{
			$res['goods_ct'] = $rtstring;
		}
	}else 
	{
		$res['goods_ct'] = 0;
	}
	
	die($json->encode($res));
}
/*---------end ajax分頁*/
/*----------------------------------------------------------*/

$sql = 'SELECT * FROM ' . $ecs->table("ad") . " WHERE position_id = 5 and enabled=1 and ".gmtime()." >= start_time and ".gmtime()." <= end_time and rate_areaid like '%".$_SESSION['area_rate_id']."%' order by end_time desc  ";

$ad_hd_ban = $db->getRow($sql);

if($ad_hd_ban)
{
	$ad_hd_ban['ad_link'] = "affiche.php?ad_id=".$ad_hd_ban['ad_id']."&amp;uri=" .urlencode($ad_hd_ban["ad_link"]);
	$ad_hd_ban['ad_code'] = DATA_DIR . "/afficheimg/".$ad_hd_ban['ad_code'];
}
$smarty->assign('ad_hd_ban', $ad_hd_ban);
/* 初始化分页信息 */
$page = isset($_REQUEST['page'])   && intval($_REQUEST['page'])  > 0 ? intval($_REQUEST['page'])  : 1;
$size = isset($_CFG['page_size'])  && intval($_CFG['page_size']) > 0 ? intval($_CFG['page_size']) : 8;
//echo $size;die;
$brand = isset($_REQUEST['brand']) && intval($_REQUEST['brand']) > 0 ? intval($_REQUEST['brand']) : 0;
$price_max = isset($_REQUEST['price_max']) && intval($_REQUEST['price_max']) > 0 ? intval($_REQUEST['price_max']) : 0;
$price_min = isset($_REQUEST['price_min']) && intval($_REQUEST['price_min']) > 0 ? intval($_REQUEST['price_min']) : 0;
$filter_attr_str = isset($_REQUEST['filter_attr']) ? htmlspecialchars(trim($_REQUEST['filter_attr'])) : '0';
$typess= isset($_REQUEST['typess']) ? htmlspecialchars(trim($_REQUEST['typess'])) : '';
$filter_attr_str = trim(urldecode($filter_attr_str));
$filter_attr_str = preg_match('/^[\d\.]+$/',$filter_attr_str) ? $filter_attr_str : '';
$filter_attr = empty($filter_attr_str) ? array() : explode('.', $filter_attr_str);

$tjstring = array();

if($brand > 0)
{
    $brandsql = "SELECT brand_name FROM ".$ecs->table('brand')." WHERE brand_id='".$brand."'";
    $brand_name_s = $db->getOne($brandsql);
    $tjstring[0]['name'] = $brand_name_s;
    $tjstring[0]['url'] = "category.php?id=$cat_id&price_min=0&price_max=0&filter_attr=".$_REQUEST['filter_attr'];
}

$i = 1;
foreach ($filter_attr as $k=>$v)
{
    if($v!=0)
    {
        $attsql = " SELECT attr_value FROM ".$ecs->table('goods_attr')." WHERE goods_attr_id='".$v."'";
        $attname = $db->getOne($attsql);
		if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']=='zh-en')
		{
			$attsql = " SELECT attr_value_en FROM ".$ecs->table('goods_attr')." WHERE goods_attr_id='".$v."'";
			$attname_en = $db->getOne($attsql);
			if(isset($attname_en)&&$attname_en!=='')
			{
				$attname = $attname_en;
			}
		}
        $attstring = str_replace($v,"0",$_REQUEST['filter_attr']);
        $tjstring[$i]['name'] = $attname;
        $tjstring[$i]['url'] = "category.php?id=$cat_id&brand=$brand&price_min=0&price_max=0&filter_attr=$attstring";
        $i++;
    }
}


/* 排序、显示方式以及类型 */
$default_display_type = $_CFG['show_order_type'] == '0' ? 'list' : ($_CFG['show_order_type'] == '1' ? 'grid' : 'text');
$default_sort_order_method = $_CFG['sort_order_method'] == '0' ? 'DESC' : 'ASC';
$default_sort_order_type   = $_CFG['sort_order_type'] == '0' ? 'goods_id' : ($_CFG['sort_order_type'] == '1' ? 'shop_price' : 'last_update');

$sort  = (isset($_REQUEST['sort1'])  && in_array(trim(strtolower($_REQUEST['sort1'])), array('goods_id', 'shop_price', 'last_update','click_count'))) ? trim($_REQUEST['sort'])  : $default_sort_order_type;

$order = (isset($_REQUEST['order']) && in_array(trim(strtoupper($_REQUEST['order'])), array('ASC', 'DESC')))                              ? trim($_REQUEST['order']) : $default_sort_order_method;
$display  = (isset($_REQUEST['display']) && in_array(trim(strtolower($_REQUEST['display'])), array('list', 'grid', 'text'))) ? trim($_REQUEST['display'])  : (isset($_COOKIE['ECS']['display']) ? $_COOKIE['ECS']['display'] : $default_display_type);
$display  = in_array($display, array('list', 'grid', 'text')) ? $display : 'text';
setcookie('ECS[display]', $display, gmtime() + 86400 * 7);
/*------------------------------------------------------ */
//-- PROCESSOR
/*------------------------------------------------------ */
// SEO：舊網址 category.php?id= 301 導向 /category/slug（需 server 有 get_category_slug）
	if (function_exists('get_category_slug') && (strpos((string)$_SERVER['REQUEST_URI'], 'category.php') !== false || (isset($_SERVER['SCRIPT_NAME']) && basename($_SERVER['SCRIPT_NAME']) === 'category.php'))) {
		$slug = get_category_slug($cat_id);
		$base = isset($ecs_site_root) && $ecs_site_root !== '' ? rtrim(str_replace('\\', '/', $ecs_site_root), '/') : '';
		$url = ($base ? $base . '/' : '/') . 'category/' . $slug;
		ecs_header('HTTP/1.1 301 Moved Permanently');
		ecs_header('Location: ' . $url . "\n");
		exit;
	}
/* 页面的缓存ID */

// 从SESSION中获取地区和语言参数，并设置默认值防止未设置时报错
$area_rate_id = isset($_SESSION['area_rate_id']) ? $_SESSION['area_rate_id'] : '1'; // 默认地区ID
$lang_s = isset($_SESSION['lang_s']) ? $_SESSION['lang_s'] : 'zh-tw'; // 默认语言

// 获取新的筛选参数
$kw_param = isset($_REQUEST['kw']) ? $_REQUEST['kw'] : '';
$tag_param = isset($_REQUEST['tag']) ? $_REQUEST['tag'] : '';
$sort_param = isset($_REQUEST['sort']) ? $_REQUEST['sort'] : 'ALL'; // 默认值为ALL


// 处理关键字参数（去掉"kw:"前缀）
/*$keywords = '';
if ($kw_param && strpos($kw_param, 'kw:') === 0) {
    $keywords = substr($kw_param, 3);
} else {
    $keywords = $kw_param;
}*/

// 处理tag参数
$tags = '';
if ($tag_param) {
    $tags = $tag_param; // tag参数格式：tag:style_wireless333,tag:style_wireless555
}


// 更新缓存ID，包含新的筛选参数
$cache_id = sprintf('%X', crc32($cat_id . '-' . $display . '-' . $sort . '-' . $order . '-' . $page . '-' . $size . '-' . $_SESSION['user_rank'] . '-' .
    $_CFG['lang'] . '-' . $brand . '-' . $price_max . '-' . $price_min . '-' . $filter_attr_str . '-' . $area_rate_id . '-' . $lang_s . '-' . $kw_param . '-' . $tag_param . '-' . $sort_param));

$smarty->cache_lifetime = 1800; // 设置为1800秒，即30分钟。可根据需要调整，首页可更长，分类页可稍短。

// 在 category.php 中
// 获取当前分类页的URL路径（不带查询参数）
// 在包含模板之前
$base_path = ''; // 由JavaScript动态生成
$category = isset($_GET['id']) ? intval($_GET['id']) : 0;

$smarty->assign('base_path', $base_path);
$smarty->assign('category', $category);

// 将新的筛选参数也传递给模板
$smarty->assign('kw_param', $kw_param);
$smarty->assign('tag_param', $tag_param);
$smarty->assign('sort_param', $sort_param);

if (!$smarty->is_cached('category.dwt', $cache_id)) {
    // 页面内容逻辑...	
    /* 如果页面没有被缓存则重新获取页面的内容 */

	$time = gmtime();
	$activity_list = get_activity_show1();
	$act_l = array();
	foreach($activity_list as $k=>$v){
		if($v['act_id'] == $_REQUEST['id']){
			//$activity_list[$k]['is_active'] = 1;
			$act_l[0]=$v;
			$act_l[0]['is_active']=1;
		}else{
			//$activity_list[$k]['is_active'] = 0;
			$act_l[$v['act_id']] = $v;
			$act_l[$v['act_id']]['is_active']=0;
		}
	}
	ksort($act_l);
	$smarty->assign('activity_show',$act_l);//買几送優惠
	
	$sql = "select price_thumb from ".$GLOBALS['ecs']->table('price_area')." where  hd_id = ".$_REQUEST['id']." and price_type='favourable_price' and areaid=0 and areaid_rate=".$_SESSION['area_rate_id'];
	
	$price_thumb = $GLOBALS['db']->getOne($sql);
	
	$smarty->assign('price_thumb',$price_thumb);
	$promote_goods_list = get_promote_goods1(" limit 0,3");//促销活动
	$smarty->assign('promote_goods_list',$promote_goods_list);
	
	if($promote_goods_list)
	{
		$smarty->assign('promote_goods_listone',$promote_goods_list[0]);
	}
	$sql = "SELECT g.goods_id,g.goods_name,g.shop_price,g.goods_thumb,g.volume_start_date,g.volume_end_date,p.id FROM ".$GLOBALS['ecs']->table('price_area')." as p, ".$GLOBALS['ecs']->table('goods')." as g  WHERE g.is_delete!=1 and g.volume_start_date <= $time and g.volume_end_date >= $time and g.is_on_sale=1 and (p.price_type='volume_price' or p.price_type='sn_volume_price') and g.goods_id=p.goods_id and p.areaid=0 and p.areaid_rate=".$_SESSION['area_rate_id']." and g.area_shop_price like '%".$_SESSION['area_rate_id']."%' "." group by g.goods_id  order by p.id desc limit 0,3 ";
	$volume_goods_list = $GLOBALS['db']->getAll($sql);//件数优惠
	$smarty->assign('volume_goods_list',$volume_goods_list);
	if($volume_goods_list)
	{
		$volume_goods_listone = $volume_goods_list[0];
		$volume_goods_listone['volume_start_date'] = local_date($GLOBALS['_CFG']['date_format'], $volume_goods_listone['volume_start_date'] );
		$volume_goods_listone['volume_end_date'] = local_date($GLOBALS['_CFG']['date_format'], $volume_goods_listone['volume_end_date'] );
		 
		$smarty->assign('volume_goods_listone',$volume_goods_listone);
	}
	$package_goods_list = get_package_list(1,1); //组合活动  先取一个组合占位
	if($package_goods_list)
	{
		$package_goods_lists = $package_goods_list[0];
	}else{
		$package_goods_lists = array();
	}
	
	$smarty->assign('package_goods_list',$package_goods_lists);
	
	$kw_param = isset($_REQUEST['kw']) ? $_REQUEST['kw'] : '';
	$keyword_old = '';

	if ($kw_param && strpos($kw_param, 'kw:') === 0) {
		// 去掉 "kw:" 前綴
		$keyword_old = substr($kw_param, 3);
	} else {
		$keyword_old = $kw_param;
	}
	
	$smarty->assign('keyword_old', $keyword_old);
    $online_sale = isset($_REQUEST['online'])  ? intval($_REQUEST['online'])  : 0;
    $online_sale_z = isset($_REQUEST['online_sale_z'])  ? intval($_REQUEST['online_sale_z'])  : 0;
    $smarty->assign('online_sale_z',        $online_sale_z);
    $zb_goods = isset($_REQUEST['zb_goods'])  ? intval($_REQUEST['zb_goods'])  : 0;
    $smarty->assign('zb_goods',        $zb_goods);
    $smarty->assign('online_sale',        $online_sale);
	$sx = isset($_REQUEST['sx'])  ? intval($_REQUEST['sx'])  : 0;

    $smarty->assign('sx',        $sx);
    $smarty->assign('tjstring',  $tjstring); //筛选条件字符串页面展示
   
    if($cat_id==6666)
    {
    	$children = 6666;
    }else
    {
    	$children = get_children($cat_id);
    }
    
    $smarty->assign('brand_is_enabled_list',  get_brands_is_enabled());
    
    $cat = get_cat_info($cat_id);   // 获得分类的相关信息
	
	
	
	
    if (!empty($cat)||$cat_id == 6666)
    {
		if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']!='zh-tw')
			{
				if(isset($cat['keywords_en'])&&$cat['keywords_en']!='')
				$smarty->assign('keywords',    htmlspecialchars($cat['keywords_en']));
			if(isset($cat['cat_desc_en'])&&$cat['cat_desc_en']!='')
        $smarty->assign('description', htmlspecialchars($cat['cat_desc_en']));
        $smarty->assign('cat_style',   htmlspecialchars($cat['style']));
			}else
			{
				$smarty->assign('keywords',    htmlspecialchars($cat['keywords']));
        $smarty->assign('description', htmlspecialchars($cat['cat_desc']));
        $smarty->assign('cat_style',   htmlspecialchars($cat['style']));
			}
        
    }
    else
    {
        /* 如果分类不存在则返回首页 */
        ecs_header("Location: ./\n");

        exit;
    }

    /* 赋值固定内容 */
    if ($brand > 0)
    {
        $sql = "SELECT brand_name FROM " .$GLOBALS['ecs']->table('brand'). " WHERE brand_id = '$brand'";
        $brand_name = $db->getOne($sql);
    }
    else
    {
        $brand_name = '';
    }

    /* 获取价格分级 */
    if ($cat['grade'] == 0  && $cat['parent_id'] != 0)
    {
        $cat['grade'] = get_parent_grade($cat_id); //如果当前分类级别为空，取最近的上级分类
    }

    if ($cat['grade'] > 1)
    {
        /* 需要价格分级 */

        /*
            算法思路：
                1、当分级大于1时，进行价格分级
                2、取出该类下商品价格的最大值、最小值
                3、根据商品价格的最大值来计算商品价格的分级数量级：
                        价格范围(不含最大值)    分级数量级
                        0-0.1                   0.001
                        0.1-1                   0.01
                        1-10                    0.1
                        10-100                  1
                        100-1000                10
                        1000-10000              100
                4、计算价格跨度：
                        取整((最大值-最小值) / (价格分级数) / 数量级) * 数量级
                5、根据价格跨度计算价格范围区间
                6、查询数据库

            可能存在问题：
                1、
                由于价格跨度是由最大值、最小值计算出来的
                然后再通过价格跨度来确定显示时的价格范围区间
                所以可能会存在价格分级数量不正确的问题
                该问题没有证明
                2、
                当价格=最大值时，分级会多出来，已被证明存在
        */

        $sql = "SELECT min(g.shop_price) AS min, max(g.shop_price) as max ".
               " FROM " . $ecs->table('goods'). " AS g ".
               " WHERE ($children OR " . get_extension_goods($children) . ') AND g.is_delete = 0 AND g.is_on_sale = 1 AND g.is_alone_sale = 1  ';
               //获得当前分类下商品价格的最大值、最小值

        $row = $db->getRow($sql);

        // 取得价格分级最小单位级数，比如，千元商品最小以100为级数
        $price_grade = 0.0001;
        for($i=-2; $i<= log10($row['max']); $i++)
        {
            $price_grade *= 10;
        }

        //跨度
        $dx = ceil(($row['max'] - $row['min']) / ($cat['grade']) / $price_grade) * $price_grade;
        if($dx == 0)
        {
            $dx = $price_grade;
        }

        for($i = 1; $row['min'] > $dx * $i; $i ++);

        for($j = 1; $row['min'] > $dx * ($i-1) + $price_grade * $j; $j++);
        $row['min'] = $dx * ($i-1) + $price_grade * ($j - 1);

        for(; $row['max'] >= $dx * $i; $i ++);
        $row['max'] = $dx * ($i) + $price_grade * ($j - 1);

        $sql = "SELECT (FLOOR((g.shop_price - $row[min]) / $dx)) AS sn, COUNT(*) AS goods_num  ".
               " FROM " . $ecs->table('goods') . " AS g ".
               " WHERE ($children OR " . get_extension_goods($children) . ') AND g.is_delete = 0 AND g.is_on_sale = 1 AND g.is_alone_sale = 1 '.
               " GROUP BY sn ";

        $price_grade = $db->getAll($sql);

        foreach ($price_grade as $key=>$val)
        {
            $temp_key = $key + 1;
            $price_grade[$temp_key]['goods_num'] = $val['goods_num'];
            $price_grade[$temp_key]['start'] = $row['min'] + round($dx * $val['sn']);
            $price_grade[$temp_key]['end'] = $row['min'] + round($dx * ($val['sn'] + 1));
            $price_grade[$temp_key]['price_range'] = $price_grade[$temp_key]['start'] . '&nbsp;-&nbsp;' . $price_grade[$temp_key]['end'];
            $price_grade[$temp_key]['formated_start'] = price_format($price_grade[$temp_key]['start']);
            $price_grade[$temp_key]['formated_end'] = price_format($price_grade[$temp_key]['end']);
            $price_grade[$temp_key]['url'] = build_uri('category', array('cid'=>$cat_id, 'bid'=>$brand, 'price_min'=>$price_grade[$temp_key]['start'], 'price_max'=> $price_grade[$temp_key]['end'], 'filter_attr'=>$filter_attr_str), $cat['cat_name']);

            /* 判断价格区间是否被选中 */
            if (isset($_REQUEST['price_min']) && $price_grade[$temp_key]['start'] == $price_min && $price_grade[$temp_key]['end'] == $price_max)
            {
                $price_grade[$temp_key]['selected'] = 1;
            }
            else
            {
                $price_grade[$temp_key]['selected'] = 0;
            }
        }

        $price_grade[0]['start'] = 0;
        $price_grade[0]['end'] = 0;
        $price_grade[0]['price_range'] = $_LANG['all_attribute'];
        $price_grade[0]['url'] = build_uri('category', array('cid'=>$cat_id, 'bid'=>$brand, 'price_min'=>0, 'price_max'=> 0, 'filter_attr'=>$filter_attr_str), $cat['cat_name']);
        $price_grade[0]['selected'] = empty($price_max) ? 1 : 0;

        $smarty->assign('price_grade',     $price_grade);

    }


    /* 品牌筛选 */

    $sql = "SELECT b.brand_id, b.brand_name, COUNT(*) AS goods_num ".
            "FROM " . $GLOBALS['ecs']->table('brand') . "AS b, ".
                $GLOBALS['ecs']->table('goods') . " AS g LEFT JOIN ". $GLOBALS['ecs']->table('goods_cat') . " AS gc ON g.goods_id = gc.goods_id " .
            "WHERE  ($children OR " . 'gc.cat_id ' . db_create_in(array_unique(array_merge(array($cat_id), array_keys(cat_list($cat_id, 0, false))))) . ") AND b.is_show = 1 " .
            " AND g.is_on_sale = 1 AND g.is_alone_sale = 1 AND g.is_delete = 0   and b.brand_id = g.brand_id ".
            "GROUP BY b.brand_id HAVING goods_num > 0 ORDER BY b.sort_order, b.brand_id ASC";

    
    
    $brands = $GLOBALS['db']->getAll($sql);
    
    foreach ($brands AS $key => $val)
    {
        $temp_key = $key + 1;
        $brands[$temp_key]['brand_name'] = $val['brand_name'];
        $brands[$temp_key]['url'] = build_uri('category', array('cid' => $cat_id, 'bid' => $val['brand_id'], 'price_min'=>$price_min, 'price_max'=> $price_max, 'filter_attr'=>$filter_attr_str), $cat['cat_name']);

        /* 判断品牌是否被选中 */
        if ($brand == $brands[$key]['brand_id'])
        {
            $brands[$temp_key]['selected'] = 1;
        }
        else
        {
            $brands[$temp_key]['selected'] = 0;
        }
    }

    $brands[0]['brand_name'] = $_LANG['all_attribute'];
    $brands[0]['url'] = build_uri('category', array('cid' => $cat_id, 'bid' => 0, 'price_min'=>$price_min, 'price_max'=> $price_max, 'filter_attr'=>$filter_attr_str), $cat['cat_name']);
    $brands[0]['selected'] = empty($brand) ? 1 : 0;

    $smarty->assign('brands', $brands);
    $smarty->assign('brandsCount', count($brands));


    /* 属性筛选 */
    $ext = ''; //商品查询条件扩展
    if ($cat['filter_attr'] > 0)
    {
        $cat_filter_attr = explode(',', $cat['filter_attr']);       //提取出此分类的筛选属性
       
        $all_attr_list = array();
        
        foreach ($cat_filter_attr AS $key => $value)
        {
            $sql = "SELECT a.attr_name FROM " . $ecs->table('attribute') . " AS a, " . $ecs->table('goods_attr') . " AS ga, " . $ecs->table('goods') . " AS g WHERE ($children OR " . get_extension_goods($children) . ") AND a.attr_id = ga.attr_id AND g.goods_id = ga.goods_id AND g.is_delete = 0 AND g.is_on_sale = 1 AND g.is_alone_sale = 1 AND a.attr_id='$value'";
           
            if($temp_name = $db->getOne($sql))
            {
				if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']=='zh-en')
				{
					$sql = "SELECT a.attr_name_en FROM " . $ecs->table('attribute') . " AS a, " . $ecs->table('goods_attr') . " AS ga, " . $ecs->table('goods') . " AS g WHERE ($children OR " . get_extension_goods($children) . ") AND a.attr_id = ga.attr_id AND g.goods_id = ga.goods_id AND g.is_delete = 0 AND g.is_on_sale = 1 AND g.is_alone_sale = 1 AND a.attr_id='$value'";
					$temp_name_en =  $db->getOne($sql);
					if(isset($temp_name_en)&&$temp_name_en!='')
					{
						$temp_name = $temp_name_en;
					}
				}
				$all_attr_list[$key]['filter_attr_name_id'] = $key;
                $all_attr_list[$key]['filter_attr_name'] = $temp_name;

                $sql = "SELECT a.attr_id, MIN(a.goods_attr_id ) AS goods_id, a.attr_value AS attr_value,a.attr_value_en AS attr_value_en FROM " . $ecs->table('goods_attr') . " AS a, " . $ecs->table('goods') .
                       " AS g" .
                       " WHERE ($children OR " . get_extension_goods($children) . ') AND g.goods_id = a.goods_id AND g.is_delete = 0 AND g.is_on_sale = 1 AND g.is_alone_sale = 1 '.
                       " AND a.attr_id='$value' ".
                       " GROUP BY a.attr_value";
               
                $attr_list = $db->getAll($sql);

                $temp_arrt_url_arr = array();

                for ($i = 0; $i < count($cat_filter_attr); $i++)        //获取当前url中已选择属性的值，并保留在数组中
                {
                    $temp_arrt_url_arr[$i] = !empty($filter_attr[$i]) ? $filter_attr[$i] : 0;
                }

                $temp_arrt_url_arr[$key] = 0;                           //“全部”的信息生成
                $temp_arrt_url = implode('.', $temp_arrt_url_arr);
				if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']=='zh-en')
				{
					$all_attr_list[$key]['attr_list'][0]['attr_value'] = 'all';
				}else
				{
					$all_attr_list[$key]['attr_list'][0]['attr_value'] = '全部';
				}
                
                $all_attr_list[$key]['attr_list'][0]['url'] = build_uri('category', array('cid'=>$cat_id, 'bid'=>$brand, 'price_min'=>$price_min, 'price_max'=>$price_max, 'filter_attr'=>$temp_arrt_url), $cat['cat_name']);
                $all_attr_list[$key]['attr_list'][0]['selected'] = empty($filter_attr[$key]) ? 1 : 0;

                foreach ($attr_list as $k => $v)
                {
                    $temp_key = $k + 1;
                    $temp_arrt_url_arr[$key] = $v['goods_id'];       //为url中代表当前筛选属性的位置变量赋值,并生成以‘.’分隔的筛选属性字符串
                    $temp_arrt_url = implode('.', $temp_arrt_url_arr);
					if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']=='zh-en')
						{
							if(isset($v['attr_value_en'])&&$v['attr_value_en']!='')
							{
								$all_attr_list[$key]['attr_list'][$temp_key]['attr_value'] = $v['attr_value_en'];
							}else
							{
								$all_attr_list[$key]['attr_list'][$temp_key]['attr_value'] = $v['attr_value'];
							}
						}else
						{
							$all_attr_list[$key]['attr_list'][$temp_key]['attr_value'] = $v['attr_value'];
						}
                    
                    $all_attr_list[$key]['attr_list'][$temp_key]['url'] = build_uri('category', array('cid'=>$cat_id, 'bid'=>$brand, 'price_min'=>$price_min, 'price_max'=>$price_max, 'filter_attr'=>$temp_arrt_url), $cat['cat_name']);

                    if (!empty($filter_attr[$key]) AND $filter_attr[$key] == $v['goods_id'])
                    {
                        $all_attr_list[$key]['attr_list'][$temp_key]['selected'] = 1;
                    }
                    else
                    {
                        $all_attr_list[$key]['attr_list'][$temp_key]['selected'] = 0;
                    }
                }

                $all_attr_list[$key]['count'] = count($all_attr_list[$key]['attr_list']);
            }

        }
     
        $smarty->assign('filter_attr_list',  $all_attr_list);
        
        /* 扩展商品查询条件 */
        if (!empty($filter_attr))
        {
            $ext_sql = "SELECT DISTINCT(b.goods_id) FROM " . $ecs->table('goods_attr') . " AS a, " . $ecs->table('goods_attr') . " AS b " .  "WHERE ";
            $ext_group_goods = array();
			
            foreach ($filter_attr AS $k => $v)                      // 查出符合所有筛选属性条件的商品id */
            {
            	
                if (is_numeric($v) && $v !=0 &&isset($cat_filter_attr[$k]))
                {
                    $sql = $ext_sql . "b.attr_value = a.attr_value AND b.attr_id = " . $cat_filter_attr[$k] ." AND a.goods_attr_id = " . $v;
                   
                    $ext_group_goods = $db->getColCached($sql);
                    
                    $ext .= ' AND ' . db_create_in($ext_group_goods, 'g.goods_id');
                }
            }
            
        }
		 
    }
	
	$smarty->assign('filter_attr',      $filter_attr_str);
	
	$temp_arrt_urls = implode('.', $filter_attr);
	$smarty->assign('temp_arrt_urls',      $temp_arrt_urls);
	$urls =  build_uri('category', array('cid'=>$cat_id, 'bid'=>$brand, 'price_min'=>$price_min, 'price_max'=>$price_max, 'filter_attr'=>$temp_arrt_urls), $cat['cat_name']);
		//echo $urls;die;
		$smarty->assign('urls',        $urls);  		
	//ajax 分页数据
    $smarty->assign('page',        $page);    
    $smarty->assign('size',        $size);  
    $smarty->assign('brand',       $brand); 
    $smarty->assign('price_max',   $price_max); 
    $smarty->assign('price_min',   $price_min); 
    $smarty->assign('sort',        $sort); 
    $smarty->assign('order',       $order); 
    $smarty->assign('filter_attr', $filter_attr); 

    if (function_exists('get_category_slug')) { $smarty->assign('canonical_path', 'category/' . get_category_slug($cat_id)); }
    assign_template('c', array($cat_id));
    
    $position = assign_ur_here_new($cat_id, $brand_name,1,$_SESSION['lang_s']);
	
    $smarty->assign('page_title',       $position['title']);    // 页面标题

// 修复代码 - 替换原来的 preg_match_all 调用
$subject = '';
if (isset($position['ur_here'])) {
    if (is_array($position['ur_here'])) {
        $flatArray = array();
        array_walk_recursive($position['ur_here'], function($value) use (&$flatArray) {
            $flatArray[] = (string)$value;
        });
        $subject = implode(' ', $flatArray);
    } else {
        $subject = (string)$position['ur_here'];
    }
}

// 确保 subject 是字符串且不为空
if (is_string($subject) && !empty($subject)) {
    preg_match_all('/<a href="category.php(.*?)&sx=1">/is', $subject, $ttt);
    
    // 安全地检查匹配结果
    if (isset($ttt[1]) && !empty($ttt[1])) {
        // 您原来的业务逻辑代码
    }
} else {
    // 处理 subject 为空或无效的情况
    $ttt = array();
}

    $smarty->assign('ur_here',          $position['ur_here']);  // 当前位置
    $smarty->assign('cat',       $cat); // 分类树
	if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']=='zh-en')//英文版本
	{
		$smarty->assign('c_name',       $cat['cat_name_en']); // 分类树
	}else{
		$smarty->assign('c_name',       $cat['cat_name']); // 分类树
	}
	$get_child_tree =get_child_tree($cat_id,$_SESSION['lang_s']);
    
	$smarty->assign('subcategories',      $get_child_tree ); // 分类树
    
    //$smarty->assign('categories',       get_categories_tree($cat_id)); // 分类树
    
    //$smarty->assign('helps',            get_shop_help());              // 网店帮助
   // $smarty->assign('top_goods',        get_top10());                  // 销售排行
    $smarty->assign('show_marketprice', $_CFG['show_marketprice']);
    
    $smarty->assign('category',         $cat_id);
	
    $smarty->assign('brand_id',         $brand);
    $smarty->assign('price_max',        $price_max);
    $smarty->assign('price_min',        $price_min);
	
    
    $smarty->assign('feed_url',         ($_CFG['rewrite'] == 1) ? "feed-c$cat_id.xml" : 'feed.php?cat=' . $cat_id); // RSS URL

    if ($brand > 0)
    {
        $arr['all'] = array('brand_id'  => 0,
                        'brand_name'    => $GLOBALS['_LANG']['all_goods'],
                        'brand_logo'    => '',
                        'goods_num'     => '',
                        'url'           => build_uri('category', array('cid'=>$cat_id), $cat['cat_name'])
                    );
    }
    else
    {
        $arr = array();
    }

    $brand_list = array_merge($arr, get_brands($cat_id, 'category'));

    $smarty->assign('data_dir',    DATA_DIR);
    $smarty->assign('brand_list',      $brand_list);
    $smarty->assign('promotion_info', get_promotion_info());
// 在模板文件顶部添加以下代码
$tag_groups = get_tag_groups($_SESSION['lang_s'],$children);

$smarty->assign('tag_groups', $tag_groups);
$smarty->assign('tag_groups_json', json_encode($tag_groups, JSON_UNESCAPED_UNICODE));


$keyword_list  =  get_cagtegory_goods_keywords($children, $brand, $price_min, $price_max, $ext,$online_sale,$online_sale_z,$zb_goods,$typess,'');
	// 初始化关键词建议数组
$keyword_suggestions = [];
if(isset($_SESSION['lang_s']) && $_SESSION['lang_s'] != 'zh-tw')
{
    $panss = 0;
}else
{
    $panss = 1;	
}

// 检查 $keyword_list 是否存在且为非空数组
if (!empty($keyword_list) && is_array($keyword_list)) {
    $field = ($panss == 1) ? 'keywords' : 'keywords_en';
    
    // 提取字段并过滤空值
    $all_keywords = array_filter(array_column($keyword_list, $field), function($kw) {
        return !empty(trim($kw));
    });
    
    // 将每个关键词字符串按逗号分割，并合并到新数组
    // 替代方案：使用更高效的分割和合并方法
$split_keywords = [];
foreach ($all_keywords as $keyword_string) {
    $parts = explode(',', $keyword_string);
    foreach ($parts as $part) {
        $trimmed = trim($part);
        if (!empty($trimmed)) {
            $split_keywords[] = $trimmed;
        }
    }
}
    
    // 去重并重新索引数组
    $keyword_suggestions = array_values(array_unique($split_keywords));
}

// 分配到Smarty模板
$smarty->assign('keyword_suggestions', $keyword_suggestions);
    $count = get_cagtegory_goods_count($children, $brand, $price_min, $price_max, $ext,$online_sale,$online_sale_z,$zb_goods,$typess,$keyword_old,$tags,$sort_param);
	
    $max_page = ($count> 0) ? ceil($count / $size) : 1;
    if ($page > $max_page)
    {
        $page = $max_page;
    }
   $smarty->assign('counts',       $count);
    $smarty->assign('max_page',       $max_page);
	
    $goodslist = category_get_goods($children, $brand, $price_min, $price_max, $ext, $size, $page, $sort, $order,$online_sale,$online_sale_z,$zb_goods,$_SESSION['lang_s'],$typess,$keyword_old,$tags,$sort_param);
    
   foreach ($goodslist as $gls => $gl) {
    // 获取主图（保留原始格式）
    $main_img = $gl['goods_thumb'];
    
    // 获取相册图 - 只提取图片URL字符串
    $gallery = $GLOBALS['db']->getAll("
        SELECT img_url 
        FROM " . $GLOBALS['ecs']->table('goods_gallery') . " 
        WHERE goods_id = '{$gl['goods_id']}' 
        ORDER BY img_id
    ");
    
    // 提取纯URL字符串（不是数组）
    $gallery_urls = array_map(function($item) {
        return $item['img_url'];
    }, $gallery);
    
    // 赋值到商品数据（保留原始格式）
    $goodslist[$gls]['gallery'] = $gallery_urls;  // 纯URL数组
    $goodslist[$gls]['pictures_total'] = 1 + count($gallery_urls);  // 主图+相册总数
}

    /*if($display == 'grid')
    {
        if(count($goodslist) % 2 != 0)
        {
            $goodslist[] = array();
        }
    }*/
    $smarty->assign('goods_list',       $goodslist);

    if ($_SESSION['user_id'] >0){
        $db->query('UPDATE ' . $ecs->table('users') . " SET user_search ='$_SERVER[REQUEST_URI]' WHERE user_id = '$_SESSION[user_id]'");
    }
    $sql = "select is_brand from ".$ecs->table('category')." where cat_id=".$cat_id;
    $brand_p = $db->getOne($sql);
    $smarty->assign('brand_p',         $brand_p);
    $smarty->assign('category',         $cat_id);
    $smarty->assign('script_name', 'category');
	$new_goods_list = array_chunk(get_recommend_goods('new','',0,$_SESSION['lang_s']), 4);
	
	$hot_goods_list = array_chunk(get_recommend_goods('hot','',0,$_SESSION['lang_s']), 4);
	if(isset($hot_goods_list[0]))
	$smarty->assign('hot_goods',      $hot_goods_list[0]);     // 最新商哿
	if(isset($hot_goods_list[1]))
    $smarty->assign('hot_goodss',      $hot_goods_list[1]);     // 最新商哿

	
	
	if(isset($new_goods_list[0]))
	$smarty->assign('new_goods',      $new_goods_list[0]);     // 最新商哿
	if(isset($new_goods_list[1]))
    $smarty->assign('new_goodss',      $new_goods_list[1]);     // 最新商哿
	$page_count = $count > 0 ? intval(ceil($count / $size)) : 1;
	$smarty->assign('page_count',      $page_count);
    assign_pager('category',            $cat_id, $count, $size, $sort, $order, $page, '', $brand, $price_min, $price_max, $display, $filter_attr_str); // 分页
   	assign_dynamic('category'); // 动态内容
}

$smarty->display('category.dwt', $cache_id);

/*------------------------------------------------------ */
//-- PRIVATE FUNCTION
/*------------------------------------------------------ */

/**
 * 获得分类的信息
 *
 * @param   integer $cat_id
 *
 * @return  void
 */
function get_cat_info($cat_id)
{
    return $GLOBALS['db']->getRow('SELECT cat_name,cat_name_en, keywords,keywords_en, cat_desc,cat_desc_en, style, grade, filter_attr, parent_id, cat_logo,banner_img FROM ' . $GLOBALS['ecs']->table('category') .
        " WHERE cat_id = '$cat_id'");
}

/**
 * 获得分类下的商品
 *
 * @access  public
 * @param   string  $children
 * @return  array
 */
function category_get_goods($children, $brand, $min, $max, $ext, $size, $page, $sort, $order,$online_sale=0,$online_sale_z=0,$zb_goods=0,$lang_s = 'zh-tw',$typess,$keywords,$tags='',$sort_param='ALL')
{
	if(isset($GLOBALS['display']))
	{
		$display = $GLOBALS['display'];
	}else{
		$display = '' ;
	}
	
	
    if($children!=6666)
    {
    	$where = "g.is_on_sale = 1 AND g.is_alone_sale = 1 AND ".
    			"g.is_delete = 0 AND ($children OR " . get_extension_goods($children) . ')';
    }else 
    {
    	
				$where = "g.is_on_sale = 1 AND g.is_alone_sale = 1 AND ".
    			"g.is_delete = 0 ";
    }
    
	if(isset($typess)&&$typess!='')
	{
		$where .=  "AND ".$typess."=1 ";
	}
	$current_lang = isset($_SESSION['lang_s']) ? $_SESSION['lang_s'] : 'zh-tw';
if (isset($keywords) && $keywords != '')
{
    if ($current_lang == 'zh-tw') {
        // 中文环境：搜索中文字段
        $where .= " AND (g.goods_name LIKE '%" . mysql_like_quote($keywords) . "%' 
                    OR g.keywords LIKE '%" . mysql_like_quote($keywords) . "%' 
                    OR g.goods_sn LIKE '%" . mysql_like_quote($keywords) . "%')";
    } else {
        // 英文环境：搜索英文字段
        $where .= " AND (
                    (g.goods_name_en LIKE '%" . mysql_like_quote($keywords) . "%' AND g.goods_name_en != '')
                    OR (g.keywords_en LIKE '%" . mysql_like_quote($keywords) . "%' AND g.keywords_en != '')
                    OR g.goods_sn LIKE '%" . mysql_like_quote($keywords) . "%'
                    )";
    }
}

	if ($sort_param == 'best') {
		$where .= " AND g.is_best = 1 ";
	}elseif($sort_param == 'new')
	{
		 $where .= " AND g.is_new = 1 ";
	}
   // 添加tag筛选
    if (!empty($tags)) {
        $tag_filter_sql = build_tag_filter_sql($tags);
        $where .= $tag_filter_sql;
    }
    if ($brand > 0)
    {
        $where .=  "AND g.brand_id=$brand ";
    }
    if($online_sale == 1){
        $where .=  "AND g.online_sale like '%".$_SESSION['area_rate_id']."%'";
    }
    if($zb_goods == 1){
    	$where .=  "AND g.zb_goods = 1 ";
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
    /* 获得商品列表 */
    $sql = 'SELECT g.goods_id,g.dl_goods,g.online_sale_z,g.zb_goods,g.goods_brief_en, g.goods_name,g.keywords,g.keywords_en,g.goods_name_en, g.goods_name_style, g.market_price, g.is_new, g.is_best, g.is_hot, g.is_shipping, g.shop_price AS org_price, ' .
        "IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS shop_price, g.promote_price, g.goods_type, " .
        'g.promote_start_date, g.promote_end_date, g.goods_brief, g.goods_thumb , g.goods_img ' .
        'FROM ' . $GLOBALS['ecs']->table('goods') . ' AS g ' .
        'LEFT JOIN ' . $GLOBALS['ecs']->table('member_price') . ' AS mp ' .
        "ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' " .
        "WHERE $where $ext ORDER BY $sort $order";
		
    $res = $GLOBALS['db']->selectLimit($sql, $size, ($page - 1) * $size);
	$now = gmtime();
    $arr = array();
    $goods_ids_for_batch = array();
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
        if($display == 'grid')
        {
            $arr[$row['goods_id']]['goods_name']       = $row['goods_name'];
        }
        else
        {
            $arr[$row['goods_id']]['goods_name']       = $row['goods_name'];
        }
        // 分类列表规格改为批量生成（循环结束后一次性回填），避免每个商品一次查询
        $arr[$row['goods_id']]['name']             = $row['goods_name'];
        $arr[$row['goods_id']]['online_sale_z']             = $row['online_sale_z'];
        $arr[$row['goods_id']]['zb_goods']             = $row['zb_goods'];
        $arr[$row['goods_id']]['goods_brief']      = $row['goods_brief'];
        $arr[$row['goods_id']]['goods_style_name'] = add_style($row['goods_name'],$row['goods_name_style']);
        
		if(isset( $row['keywords_en'])&&$row['keywords_en']!=''&&$lang_s != 'zh-tw')
		{
			$arr[$row['goods_id']]['keywords']        = $row['keywords_en'];
		}
		
		if(isset( $row['goods_name_en'])&&$row['goods_name_en']!=''&&$lang_s != 'zh-tw')
		{
			$arr[$row['goods_id']]['name']        = $row['goods_name_en'];
			$arr[$row['goods_id']]['goods_name'] = $row['goods_name_en'];
			$arr[$row['goods_id']]['goods_style_name']   = $row['goods_name_en'];
		}else
		{
			//$goods[$idx]['name_en'] = $row['goods_name'];
			//$goods[$idx]['short_style_name']   = add_style($goods[$idx]['short_name'],$row['goods_name_style']);
		}
		if(isset( $row['goods_brief_en'])&&$row['goods_brief_en']!=''&&$lang_s != 'zh-tw')
		{			
			$arr[$row['goods_id']]['goods_brief']        = $row['goods_brief_en'];
		}else
		{
			//$goods[$idx]['name_en'] = $row['goods_name'];
			//$goods[$idx]['short_style_name']   = add_style($goods[$idx]['short_name'],$row['goods_name_style']);
		}
		
		
        $promote_price = bargain_price($row['promote_price'], $row['promote_start_date'], $row['promote_end_date']);
        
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
		if($min_price>0)
		{
			if($dl_pd==1&&$dl_goods==1)
			{
				$arr[$row['goods_id']]['promote_price'] = 'HKD $ '.$min_price;
			}else 
			{
				$arr[$row['goods_id']]['promote_price'] = price_format($min_price);
			}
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
        // 模板只用 $goods.specification，这里先占位，稍后批量回填
        $arr[$row['goods_id']]['specification']    = array();
        $arr[$row['goods_id']]['zb_goods'] = $row['zb_goods'];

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
        $list = get_promotion_info($row['goods_id']);
    	$xiaoguo_image = '';
    	foreach ($list as $key=>$value)
    	{
    		if(!empty($value['xiaoguo_image']))
    		{
    			$xiaoguo_image = $value['xiaoguo_image'];
    		}
    		
    	}
    	$arr[$row['goods_id']]['xiaoguo_image'] = $xiaoguo_image;
        $arr[$row['goods_id']]['number']    = $GLOBALS['db']->getOne($sql);
		// 获取商品的tag
        $goods_tags = get_goods_tags($row['goods_id'], $lang_s);
        $arr[$row['goods_id']]['tags'] = $goods_tags; // 将商品tag存入数组

        $goods_ids_for_batch[] = intval($row['goods_id']);
    }

    // 批量生成规格（specification），避免每个商品一次查询
    $goods_ids_for_batch = array_values(array_unique(array_filter($goods_ids_for_batch)));
    if (!empty($goods_ids_for_batch)) {
        $spec_map = get_goods_properties_two_batch(
            $goods_ids_for_batch,
            $lang_s,
            isset($_SESSION['area_rate_id']) ? intval($_SESSION['area_rate_id']) : 0
        );
        foreach ($goods_ids_for_batch as $gid) {
            if (isset($arr[$gid])) {
                $arr[$gid]['specification'] = isset($spec_map[$gid]) ? $spec_map[$gid] : array();
            }
        }
    }

    return $arr;
}


/**
 * 获取商品的tag
 * @param int $goods_id 商品ID
 * @param string $lang_s 语言
 * @return array 商品tag数组
 */
function get_goods_tags($goods_id, $lang_s = 'zh-tw') {
    $sql = "SELECT t.tag_code, t.name_zh, t.name_en, t.display_label, p.prefix_code 
            FROM " . $GLOBALS['ecs']->table('goods_tag') . " AS gt
            INNER JOIN " . $GLOBALS['ecs']->table('tag') . " AS t ON gt.tag_id = t.tag_id
            INNER JOIN " . $GLOBALS['ecs']->table('prefix') . " AS p ON t.prefix_code = p.prefix_code
            WHERE gt.goods_id = " . intval($goods_id) . " 
            AND t.is_visible = 1 
            AND t.is_enabled = 1 
            ORDER BY p.prefix_id, t.sort_order";
    
    $tag_list = $GLOBALS['db']->getAll($sql);
    $tags = array();
    
    foreach ($tag_list as $tag) {
        $label = $tag['name_zh'];
        if ($lang_s != 'zh-tw' && !empty($tag['name_en'])) {
            $label = $tag['name_en'];
        }
        
        // 如果有display_label，优先使用
        if (!empty($tag['display_label'])) {
            $label = $tag['display_label'];
        }
        
        $tags[] = 'tag:' . $tag['tag_code'];
    }
    
    return $tags;
}

/**
 * 获得分类下的商品总数
 *
 * @access  public
 * @param   string     $cat_id
 * @return  integer
 */
function get_cagtegory_goods_count($children, $brand = 0, $min = 0, $max = 0, $ext='',$online_sale=0,$online_sale_z=0,$zb_goods=0,$typess,$keywords,$tags='',$sort_param='ALL')
{
	if($children!=6666)
    {
    	$where = "g.is_on_sale = 1 AND g.is_alone_sale = 1 AND ".
    			"g.is_delete = 0 AND ($children OR " . get_extension_goods($children) . ')';
    }else 
    {
    	
				$where = "g.is_on_sale = 1 AND g.is_alone_sale = 1 AND ".
    			"g.is_delete = 0 ";
    }
    if ($sort_param == 'best') {
		$where .= " AND g.is_best = 1 ";
	}elseif($sort_param == 'new')
	{
		 $where .= " AND g.is_new = 1 ";
	}
	if(isset($typess)&&$typess!='')
		{
			$where .=  "AND ".$typess."=1 ";
		}
		$current_lang = isset($_SESSION['lang_s']) ? $_SESSION['lang_s'] : 'zh-tw';
if (isset($keywords) && $keywords != '')
{
    if ($current_lang == 'zh-tw') {
        // 中文环境：搜索中文字段
        $where .= " AND (g.goods_name LIKE '%" . mysql_like_quote($keywords) . "%' 
                    OR g.keywords LIKE '%" . mysql_like_quote($keywords) . "%' 
                    OR g.goods_sn LIKE '%" . mysql_like_quote($keywords) . "%')";
    } else {
        // 英文环境：搜索英文字段
        $where .= " AND (
                    (g.goods_name_en LIKE '%" . mysql_like_quote($keywords) . "%' AND g.goods_name_en != '')
                    OR (g.keywords_en LIKE '%" . mysql_like_quote($keywords) . "%' AND g.keywords_en != '')
                    OR g.goods_sn LIKE '%" . mysql_like_quote($keywords) . "%'
                    )";
    }
}
   // 添加tag筛选
    if (!empty($tags)) {
        $tag_filter_sql = build_tag_filter_sql($tags);
        $where .= $tag_filter_sql;
    }
	
    if ($brand > 0)
    {
        $where .=  "AND g.brand_id=$brand ";
    }
    if($online_sale == 1){
        $where .=  "AND g.online_sale like '%".$_SESSION['area_rate_id']."%'";
    }
    if($zb_goods == 1){
    	$where .=  "AND g.zb_goods = 1 ";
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
    /* 获得商品列表 */
    $sql = 'SELECT  count(*)' .
        'FROM ' . $GLOBALS['ecs']->table('goods') . ' AS g ' .
        'LEFT JOIN ' . $GLOBALS['ecs']->table('member_price') . ' AS mp ' .
        "ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' " .
        "WHERE $where $ext ";
	
    /* 返回商品总数 */
    return $GLOBALS['db']->getOne($sql);
}
function get_cagtegory_goods_keywords($children, $brand = 0, $min = 0, $max = 0, $ext='',$online_sale=0,$online_sale_z=0,$zb_goods=0,$typess,$keywords)
{
	if($children!=6666)
    {
    	$where = "g.is_on_sale = 1 AND g.is_alone_sale = 1 AND ".
    			"g.is_delete = 0 AND ($children OR " . get_extension_goods($children) . ')';
    }else 
    {
    	
				$where = "g.is_on_sale = 1 AND g.is_alone_sale = 1 AND ".
    			"g.is_delete = 0 ";
    }
    
	if(isset($typess)&&$typess!='')
		{
			$where .=  "AND ".$typess."=1 ";
		}
	if (isset($keywords)&&$keywords!='')
   {
       $where .= " AND (g.goods_name LIKE '%" . mysql_like_quote($keywords) . "%' OR g.goods_sn LIKE '%" . mysql_like_quote($keywords) . "%')";
   }
    if ($brand > 0)
    {
        $where .=  "AND g.brand_id=$brand ";
    }
    if($online_sale == 1){
        $where .=  "AND g.online_sale like '%".$_SESSION['area_rate_id']."%'";
    }
    if($zb_goods == 1){
    	$where .=  "AND g.zb_goods = 1 ";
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
    /* 获得商品列表 */
    $sql = 'SELECT  g.keywords,g.keywords_en ' .
        'FROM ' . $GLOBALS['ecs']->table('goods') . ' AS g ' .
        'LEFT JOIN ' . $GLOBALS['ecs']->table('member_price') . ' AS mp ' .
        "ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' " .
        "WHERE $where $ext ";
	
    /* 返回商品总数 */
    return $GLOBALS['db']->getAll($sql);
}
/**
 * 取得最近的上级分类的grade值
 *
 * @access  public
 * @param   int     $cat_id    //当前的cat_id
 *
 * @return int
 */
function get_parent_grade($cat_id)
{
    static $res = NULL;

    if ($res === NULL)
    {
        $data = read_static_cache('cat_parent_grade');
        if ($data === false)
        {
            $sql = "SELECT parent_id, cat_id, grade ".
                   " FROM " . $GLOBALS['ecs']->table('category');
            $res = $GLOBALS['db']->getAll($sql);
            write_static_cache('cat_parent_grade', $res);
        }
        else
        {
            $res = $data;
        }
    }

    if (!$res)
    {
        return 0;
    }

    $parent_arr = array();
    $grade_arr = array();

    foreach ($res as $val)
    {
        $parent_arr[$val['cat_id']] = $val['parent_id'];
        $grade_arr[$val['cat_id']] = $val['grade'];
    }

    while ($parent_arr[$cat_id] >0 && $grade_arr[$cat_id] == 0)
    {
        $cat_id = $parent_arr[$cat_id];
    }

    return $grade_arr[$cat_id];

}

//追加分页
function appendPage($res){

    $result = '';
    foreach ($res as $k => $v) {
        $result .= ' <div class="product-card" >';
        $result .= '<div class="product-image-container">';
        $result .= '<a href="'.$v['url'].'"><img src="https://www.qunmara.com/'.$v['goods_thumb'].'" alt="'.$v['goods_name'].'"></a>';
		if($v['number']==0)
		{
			if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']=='zh-en')
			{
				$result .= '<div class="sold-out-label">Sold out</div>';
			}else
			{
				$result .= '<div class="sold-out-label">已售完</div>';
			}
			
		}
		$result .= ' <div class="overlay" style="display:none">
					<button href="#" class="icon" title="加入收藏"><i class="fa fa-heart-o"></i></button>
					</div>';
		$result .= '</div>
       <div class="product-info">
           <p class="product-name"><a href="'.$v['url'].'" >'.$v['goods_name'].'</a></p>';
		
		$result .= '<p class="product-desc"><a href="'.$v['url'].'"></a>'.$v['goods_brief'].'</p> <div class="product-price-info">';
		if($v['min_price'])
		{
			if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']=='zh-en')
			{
				$result .= '<span class="original-price">'.$v['shop_price'].'</span>
               <span class="sale-price">'.$v['min_price_format'].'up</span>';
			}else
				{
			$result .= '<span class="original-price">'.$v['shop_price'].'</span>
               <span class="sale-price">'.$v['min_price_format'].'起</span>';
				}
		}else
		{
			$result .='<span class="original-price">'.$v['market_price'].'</span>
               <span class="sale-price">';
			   if(isset($v['promote_price'])&&$v['promote_price']!='')
			   {
				   $result .= $v['promote_price'].'</span>';
			   }else
			   {
				   $result .= $v['shop_price'].'</span>';
			   }
		}
		$result .= ' </div>
       </div>
    </div>';
    }

    return $result;
}

/**
 * 获取所有tag分组和tag数据（只返回有关联上架商品的tag）
 * @param string $lang_s 语言
 * @return array 格式化的tag分组数据
 */
function get_tag_groups($lang_s = 'zh-tw', $category_condition = '') {
    $prefix_sql = "SELECT prefix_id, prefix_code, prefix_zh, prefix_eg 
                   FROM " . $GLOBALS['ecs']->table('prefix') . 
                  " WHERE is_visible = 1 
                   ORDER BY prefix_id";
    $prefix_list = $GLOBALS['db']->getAll($prefix_sql);
    
    $tag_groups = array();
    
    foreach ($prefix_list as $prefix) {
        $group = array();
        
        // 根据语言选择标题
        if ($lang_s != 'zh-tw' && !empty($prefix['prefix_eg'])) {
            $group['title'] = $prefix['prefix_eg'];
        } else {
            $group['title'] = $prefix['prefix_zh'];
        }
        
        $group['groupKey'] = $prefix['prefix_code'];
        
        // 获取该前缀下有关联上架商品的tag
        $tag_sql = "SELECT DISTINCT t.tag_id, t.tag_code, t.name_zh, t.name_en, t.display_label, 
                           t.is_visible, t.is_hot, t.sort_order, t.use_count 
                   FROM " . $GLOBALS['ecs']->table('tag') . " AS t
                   INNER JOIN " . $GLOBALS['ecs']->table('goods_tag') . " AS gt ON t.tag_id = gt.tag_id
                   INNER JOIN " . $GLOBALS['ecs']->table('goods') . " AS g ON gt.goods_id = g.goods_id
                   WHERE t.prefix_code = '" . $prefix['prefix_code'] . "' 
                   AND t.is_visible = 1 
                   AND t.is_enabled = 1 
                   AND g.is_delete = 0  -- 商品未删除
                   AND g.is_on_sale = 1  -- 商品上架中
                   AND g.is_alone_sale = 1  -- 商品可单独销售
                  AND g.area_shop_price like '%".$_SESSION['area_rate_id']."%'";
                 //  ORDER BY t.sort_order ASC, t.use_count DESC";
        // 
		// 添加分类条件
        if ($category_condition) {
            $tag_sql .= " AND " . $category_condition;
        }
		$tag_sql .= " ORDER BY t.sort_order ASC, t.use_count DESC";
        $tag_list = $GLOBALS['db']->getAll($tag_sql);
        
        $items = array();
        foreach ($tag_list as $tag) {
            $label = $tag['name_zh'];
            if ($lang_s != 'zh-tw' && !empty($tag['name_en'])) {
                $label = $tag['name_en'];
            }
            
            // 如果有display_label，优先使用
            /*if (!empty($tag['display_label'])) {
                $label = $tag['display_label'];
            }*/
            
            $items[] = array(
                'key' => 'tag:' . $tag['tag_code'],
                'label' => $label
            );
        }
        
        if (!empty($items)) {
            $group['items'] = $items;
            $tag_groups[] = $group;
        }
    }
    
    return $tag_groups;
}


/**
 * 根据tag筛选商品
 * @param string $tags_str tag字符串，格式如 "tag:comfort_comfy,tag:style_minimal"
 * @param string $logic 逻辑：'AND' 或 'OR'，默认为'OR'
 * @return string SQL条件
 */
function build_tag_filter_sql($tags_str, $logic = 'OR') {
    if (empty($tags_str)) {
        return '';
    }
    
    $tag_keys = explode(',', $tags_str);
    $tag_codes = array();
    
    foreach ($tag_keys as $tag_key) {
        $tag_key = trim($tag_key);
        if (empty($tag_key)) {
            continue;
        }
        
        // 去除 "tag:" 前缀
        if (strpos($tag_key, 'tag:') === 0) {
            $tag_code = substr($tag_key, 4);
        } else {
            $tag_code = $tag_key;
        }
        
        if (!empty($tag_code)) {
            $tag_codes[] = "'" . $tag_code . "'";
        }
    }
    
    if (empty($tag_codes)) {
        return '';
    }
    
    $tag_codes_str = implode(',', $tag_codes);
    
    // 获取对应的tag_id
    $sql = "SELECT tag_id FROM " . $GLOBALS['ecs']->table('tag') . 
           " WHERE tag_code IN (" . $tag_codes_str . ") AND is_visible = 1 AND is_enabled = 1";
    $tag_ids = $GLOBALS['db']->getCol($sql);
    
    if (empty($tag_ids)) {
        return ' AND 1=0'; // 没有匹配的tag，返回空结果
    }
    
    // 构建子查询
    $tag_conditions = array();
    foreach ($tag_ids as $tag_id) {
        $tag_conditions[] = "EXISTS (
            SELECT 1 FROM " . $GLOBALS['ecs']->table('goods_tag') . " AS gt
            WHERE gt.goods_id = g.goods_id 
            AND gt.tag_id = " . intval($tag_id) . "
        )";
    }
    
    // 根据指定的逻辑连接条件
    $logic = strtoupper($logic);
    if ($logic === 'AND') {
        return ' AND ' . implode(' AND ', $tag_conditions);
    } else {
        // 默认为OR逻辑
        return ' AND (' . implode(' OR ', $tag_conditions) . ')';
    }
}

?>
