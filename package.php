<?php

/**
 * ECSHOP 超值礼包列表
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: liubo $
 * $Id: activity.php 16056 2009-05-21 05:44:14Z liubo $
 */

if (defined('IN_ECS')) {
	
}else
{
	define('IN_ECS', true);
	require(dirname(__FILE__) . '/includes/init.php');
}
require_once(ROOT_PATH . 'includes/lib_order.php');
include_once(ROOT_PATH . 'includes/lib_transaction.php');

/* 载入语言文件 */
require_once(ROOT_PATH . 'languages/' .$_CFG['lang']. '/shopping_flow.php');
require_once(ROOT_PATH . 'languages/' .$_CFG['lang']. '/user.php');
require_once(ROOT_PATH . 'languages/' .$_CFG['lang']. '/admin/package.php');
include_once(ROOT_PATH . 'includes/lib_promo_blocks.php');
if (empty($_REQUEST['act']))
{
    $_REQUEST['act'] = 'list';
}
$smarty->assign('script_name', 'package');
/*------------------------------------------------------ */
//-- PROCESSOR
/*------------------------------------------------------ */
if ($_REQUEST['act'] == 'list')
{
$cache_id = sprintf('%X', crc32($_SESSION['user_rank'] . '-' . $_CFG['lang']));
if (!$smarty->is_cached('package.dwt', $cache_id))
{

assign_template();
assign_dynamic('package');
$position = assign_ur_here_new(0, 'SALES');
$sql = 'SELECT * FROM ' . $ecs->table("ad") . " WHERE position_id = 5 and enabled=1 and ".gmtime()." >= start_time and ".gmtime()." <= end_time and rate_areaid like '%".$_SESSION['area_rate_id']."%' order by end_time desc  ";

$ad_hd_ban = $db->getRow($sql);

if($ad_hd_ban)
{
	$ad_hd_ban['ad_link'] = "affiche.php?ad_id=".$ad_hd_ban['ad_id']."&amp;uri=" .urlencode($ad_hd_ban["ad_link"]);
	$ad_hd_ban['ad_code'] = DATA_DIR . "/afficheimg/".$ad_hd_ban['ad_code'];
}

$sql = 'SELECT * FROM ' . $ecs->table("ad") . " WHERE position_id = 11 and enabled=1 and ".gmtime()." >= start_time and ".gmtime()." <= end_time and rate_areaid like '%".$_SESSION['area_rate_id']."%' order by end_time desc  ";

$ad_hd_bans = $db->getRow($sql);

if($ad_hd_bans)
{
	$ad_hd_bans['ad_link'] = "affiche.php?ad_id=".$ad_hd_bans['ad_id']."&amp;uri=" .urlencode($ad_hd_bans["ad_link"]);
	$ad_hd_bans['ad_code'] = DATA_DIR . "/afficheimg/".$ad_hd_bans['ad_code'];
}
$smarty->assign('ad_hd_bans', $ad_hd_bans);
$smarty->assign('ad_hd_ban', $ad_hd_ban);

$smarty->assign('page_title',       $position['title']);    // 页面标题
$smarty->assign('ur_here',          $position['ur_here']);  // 当前位置
$smarty->assign('articles_index',  get_cat_articles(14));       // 新手必看文章列表
$smarty->assign('brand_is_enabled_list',  get_brands_is_enabled());
/* 读出所有礼包信息 */
$smarty->assign('bonus_left',    1); // 左：現金券圖lbi顯示
//$smarty->assign('search_type',   1); // 左：搜索lbi顯示
$smarty->assign('cat_left',      1); // 左：分類lbi顯示
$smarty->assign('bonus_img',       get_bonus_img());       // 現金券圖片


// 获取活动数据
    $activity_show = get_favourable_blocks($_SESSION['lang_s']);
    $promote_goods_list = get_promote_goods_threes(" limit 0,4", $_SESSION['area_rate_id']);
    $volume_goods_list = get_volume_goods($_SESSION['area_rate_id']);
    $package_goods_list = get_package_goods_new($_SESSION['area_rate_id']);
    
    // 初始化变量
    $cx_title = isset($cx_title) ? $cx_title : '促销商品';
    $jsyh_title = isset($jsyh_title) ? $jsyh_title : '件数优惠';
    
    // 将所有活动数据转换为前端需要的格式
    $all_promos = [];
    
    // 处理优惠活动
    if (isset($activity_show) && is_array($activity_show)) {
        foreach ($activity_show as $activity) {
            if (!isset($activity['act_id']) || !isset($activity['title'])) {
                continue;
            }
            
            $promo = [
                'id' => 'activity_' . $activity['act_id'],
                'title' => $activity['title'],
                'rule' => '',
                'tag' => 'HOT',
                'banner_image' => isset($activity['favourable_logo']) ? $activity['favourable_logo'] : '',
                'banner_link' => build_uri('activity_son', ['cid' => $activity['act_id']], ''),
                'view_all_url' => build_uri('activity_son', ['cid' => $activity['act_id']], ''),
                'view_deal_url' => build_uri('activity_son', ['cid' => $activity['act_id']], ''),
                'products' => []
            ];
            
            if (isset($activity['goods']) && is_array($activity['goods'])) {
                foreach ($activity['goods'] as $goods) {
                    if (isset($goods['goods_id']) && $goods['goods_id'] > 0) { // 排除空商品
                        $promo['products'][] = [
                            'name' => isset($goods['goods_name']) ? $goods['goods_name'] : '',
                            'price' => isset($goods['price_display']) ? $goods['price_display'] : (isset($goods['min_price']) ? format_price($goods['min_price']) : ''),
                            'original_price' => isset($goods['original_price_display']) ? $goods['original_price_display'] : '',
                            'badge' => isset($goods['badge']) ? $goods['badge'] : 'HOT',
                            'discount_text' => isset($goods['discount_text']) ? $goods['discount_text'] : '',
                            'discount_percent' => isset($goods['discount_percent']) ? $goods['discount_percent'] : 0,
                            'img' => isset($goods['goods_thumb']) ? $goods['goods_thumb'] : '',
                            'url' => isset($goods['url']) ? $goods['url'] : '#'
                        ];
                    }
                }
            }
            
            if (count($promo['products']) > 0) {
                $all_promos[] = $promo;
            }
        }
    }
    
    // 处理促销商品
    if (!empty($promote_goods_list) && is_array($promote_goods_list)) {
        $promo = [
            'id' => 'promote',
            'title' => $cx_title,
            'rule' => '促销活动',
            'tag' => 'SALE',
            'banner_image' => '',
            'banner_link' => '/promote.php',
            'view_all_url' => '/promote.php',
            'view_deal_url' => '/promote.php',
            'products' => []
        ];
        
        foreach ($promote_goods_list as $goods) {
            $promo['products'][] = [
                'name' => isset($goods['name']) ? $goods['name'] : '',
                'price' => isset($goods['promote_price']) ? $goods['promote_price'] : (isset($goods['shop_price']) ? $goods['shop_price'] : ''),
                'badge' => 'SALE',
                'img' => isset($goods['goods_thumb']) ? $goods['goods_thumb'] : '',
                'url' => isset($goods['url']) ? $goods['url'] : '#'
            ];
        }
        
        if (count($promo['products']) > 0) {
            $all_promos[] = $promo;
        }
    }
    
    // 处理件数优惠
    if (!empty($volume_goods_list) && is_array($volume_goods_list)) {
        $promo = [
            'id' => 'volume',
            'title' => $jsyh_title,
            'rule' => '满件优惠',
            'tag' => 'VOLUME',
            'banner_image' => '',
            'banner_link' => '/volume.php',
            'view_all_url' => '/volume.php',
            'view_deal_url' => '/volume.php',
            'products' => []
        ];
        
        foreach ($volume_goods_list as $goods) {
            $promo['products'][] = [
                'name' => isset($goods['name']) ? $goods['name'] : '',
                'price' => isset($goods['volume_price']) ? $goods['volume_price'] : (isset($goods['shop_price']) ? $goods['shop_price'] : ''),
                'badge' => 'VOLUME',
                'img' => isset($goods['goods_thumb']) ? $goods['goods_thumb'] : '',
                'url' => isset($goods['url']) ? $goods['url'] : '#'
            ];
        }
        
        if (count($promo['products']) > 0) {
            $all_promos[] = $promo;
        }
    }
    
    // 处理礼包组合
    if (!empty($package_goods_list) && is_array($package_goods_list)) {
        foreach ($package_goods_list as $package) {
            $act_id = isset($package['act_id']) ? $package['act_id'] : '';
            $promo = [
                'id' => 'package_' . $act_id,
                'title' => isset($package['name']) ? $package['name'] : '礼包组合',
                'rule' => '礼包优惠',
                'tag' => 'PACKAGE',
                'banner_image' => isset($package['goods_thumb']) ? $package['goods_thumb'] : '',
                'banner_link' => '/package.php',
                'view_all_url' => '/package.php',
                'view_deal_url' => '/package.php',
                'products' => []
            ];
            
            if (isset($package['goods_list']) && is_array($package['goods_list'])) {
                foreach ($package['goods_list'] as $goods) {
                    $promo['products'][] = [
                        'name' => isset($goods['goods_name']) ? $goods['goods_name'] : '',
                        'price' => isset($goods['shop_price']) ? $goods['shop_price'] : '',
                        'badge' => 'PACKAGE',
                        'img' => isset($goods['goods_thumb']) ? $goods['goods_thumb'] : '',
                        'url' => '/package.php'
                    ];
                }
            }
            
            if (count($promo['products']) > 0) {
                $all_promos[] = $promo;
            }
        }
    }
    
    // 将活动数据安全地转换为JSON
    $json_data = json_encode($all_promos, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
    if ($json_data === false) {
        $json_data = '[]';
    }
    
    // 不直接echo，而是赋值给模板
    $smarty->assign('promos_data_json', $json_data);
    $smarty->assign('promos_data', $all_promos);
	
	
$now = gmtime();

    /* 初始化分页信息 */
    $page = isset($_REQUEST['page']) ? intval($_REQUEST['page']) : 1;
    $size = 4;

    $sql = "SELECT count(*) FROM " . $ecs->table('goods_activity'). " WHERE `start_time` <= '$now' AND `end_time` >= '$now' AND is_online=1 AND `act_type` = '4' and areaid like '%".$_SESSION['area_rate_id']."%'";
    $re_count = $GLOBALS['db']->getOne($sql);

    $pager  = get_pager('package.php', '', $re_count, $page,$size);

    $smarty->assign('pager',  $pager);

    $sql = "SELECT * FROM " . $ecs->table('goods_activity'). " WHERE `start_time` <= '$now' AND `end_time` >= '$now' AND `act_type` = '4' AND is_online=1  and areaid like '%".$_SESSION['area_rate_id']."%' ORDER BY `end_time`";
//$res = $db->query($sql);
$res = $GLOBALS['db']->selectLimit($sql, $size, ($page - 1) * $size);
$list = array();
while ($row = $db->fetchRow($res))
{
	$sql = "SELECT * FROM ".$GLOBALS['ecs']->table('price_area')." WHERE price_type='package_price' AND hd_id=".$row['act_id']." AND areaid_rate=".$_SESSION['area_rate_id']." and areaid=0  ";
	
	$price_list = $GLOBALS['db']->getRow($sql);
	$row['package_price'] = price_format($price_list['price']);
	$row['price_thumb'] = $price_list['price_thumb'];
    $row['start_time']  = local_date('Y-m-d H:i', $row['start_time']);
    $row['end_time']    = local_date('Y-m-d H:i', $row['end_time']);
    $ext_arr = unserialize($row['ext_info']);
    unset($row['ext_info']);
    if ($ext_arr)
    {
        foreach ($ext_arr as $key=>$val)
        {
            $row[$key] = $val;
        }
    }

    $sql = "SELECT pg.package_id,pg.product_id, pg.goods_id, pg.goods_number, pg.admin_id, ".
           " g.goods_sn, g.goods_name, g.market_price,g.shop_price, g.goods_thumb, ".
           " IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS rank_price " .
           " FROM " . $GLOBALS['ecs']->table('package_goods') . " AS pg ".
           "   LEFT JOIN ". $GLOBALS['ecs']->table('goods') . " AS g ".
           "   ON g.goods_id = pg.goods_id ".
           " LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
                "ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' ".
           " WHERE pg.package_id = " . $row['act_id']. " ".
           " ORDER BY pg.goods_id";

    $goods_res = $GLOBALS['db']->getAll($sql);

    $subtotal = 0;
    foreach($goods_res as $key => $val)
    {
        $goods_res[$key]['goods_thumb']  = get_image_path($val['goods_id'], $val['goods_thumb'], true);
        $market_price_rate = get_price_area($val['goods_id'],0,'market_price',0,0,$_SESSION['area_rate_id']);
        $goods_res[$key]['market_price'] = price_format($market_price_rate);
        $shop_price_rate = get_price_area($val['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']);//取地区价格
        $goods_res[$key]['shop_price'] = price_format($shop_price_rate);
        $goods_res[$key]['rank_price']   = price_format($shop_price_rate);
        $properties = get_goods_properties_two($val['goods_id']);  // 获得商品的规格和属性
        if($val['product_id'] > 0)
        {
        	$sql = "SELECT goods_attr FROM ".$GLOBALS['ecs']->table('products')." WHERE product_id=".$val['product_id']." ";
        	$goods_attr = $GLOBALS['db']->getOne($sql);
        	if(!empty($goods_attr))//判断选择货品组合礼包。去掉属性筛选保留货品属性说明
        	{
        		$goods_res[$key]['g_pa'] = 1;
        		$goods_attr = explode('|',$goods_attr);
        		foreach ($properties['spe'] as $k=>$v)
        		{
        			$goods_attr_list = array();
        			foreach ($goods_attr as $gk=>$gv)
        			{
        				$pd = 0;
        				foreach ($v['values'] as $vk=>$vv)
        				{
        					if($gv == $vv['id'])
        					{
        						$goods_attr_list= $properties['spe'][$k]['values'][$vk];
        						$pd = 1;
        						continue;
        					}
        				}
        				if($pd == 1)
        				{
        					continue;
        				}
        			}
        			$properties['spe'][$k]['values'] = array();
        			$properties['spe'][$k]['values'][0] = $goods_attr_list;
        		}
        	}
        }
        $goods_res[$key]['goods_pro'] = $properties['pro'];// 商品属性
        $goods_res[$key]['goods_spe'] = $properties['spe'];// 商品规格
        $goods_res[$key]['goods_imgs_list'] =  array_slice(get_goods_gallery($val['goods_id']),0,12);
        $goods_res[$key]['product_id'] = $val['product_id'];
      
        $subtotal += $shop_price_rate * $val['goods_number'];
    }

    $row['goods_count'] = count($goods_res);
    $row['goods_list']    = $goods_res;
    $row['subtotal']      = price_format($subtotal);
    $row['saving']        = price_format(($subtotal - $row['package_price']));
    $sql = "SELECT price FROM ".$GLOBALS['ecs']->table('price_area')." WHERE price_type='package_price' and hd_id=".$row['act_id']." AND areaid=0 AND areaid_rate=".$_SESSION['area_rate_id'];
	$package_price = $GLOBALS['db']->getOne($sql);
    $row['package_price'] = price_format($package_price);

    $list[] = $row;
}
$time = gmtime();
 $smarty->assign('activity_show',get_activity_show1());//買几送優惠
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
    }
    $smarty->assign('package_goods_list',$package_goods_lists);
$smarty->assign('list',             $list);

$smarty->assign('helps',            get_shop_help());       // 网店帮助
$smarty->assign('lang',             $_LANG);
$smarty->assign('categories', get_categories_tree()); // 分类树
$smarty->assign('feed_url',         ($_CFG['rewrite'] == 1) ? "feed-typepackage.xml" : 'feed.php?type=package'); // RSS URL
}
$smarty->display('package.dwt',$cache_id);
}else if($_REQUEST['act'] == 'show_goods')
{
	include('includes/cls_json.php');
	
	$json   = new JSON;
	$res    = array('err_msg' => '', 'result' => '', 'qty' => 1);
	$act_id = isset($_REQUEST['id']) ? $_REQUEST['id'] : 0;
	if($act_id==0)
	{
		$res['err_msg'] = '沒有該組合禮包';
		$res['err_no']  = 1;
	}
	$sql = "SELECT * FROM " . $ecs->table('goods_activity'). " WHERE act_id=".$act_id;
	$package = $GLOBALS['db']->getRow($sql);
	$mes = '<h3 class="modal-title"><span class="pull-left iconfont icon-left"></span>'.$package['act_name'].'</h3>';
	$mes = $mes.'<div class="submit-address-list">';
	
	$sql = "SELECT pg.package_id,pg.product_id, pg.goods_id, pg.goods_number, pg.admin_id, ".
			" g.goods_sn, g.goods_name, g.market_price,g.shop_price, g.goods_thumb, ".
			" IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS rank_price " .
			" FROM " . $GLOBALS['ecs']->table('package_goods') . " AS pg ".
			"   LEFT JOIN ". $GLOBALS['ecs']->table('goods') . " AS g ".
			"   ON g.goods_id = pg.goods_id ".
			" LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
			"ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' ".
			" WHERE pg.package_id = " . $act_id. " ".
			" ORDER BY pg.goods_id";
	
	$goods_res = $GLOBALS['db']->getAll($sql);
	$subtotal = 0;
	$goods_keys = 0;
	foreach($goods_res as $key => $val)
	{
		$goods_keys = $key;
		$goods_res[$key]['goods_thumb']  = get_image_path($val['goods_id'], $val['goods_thumb'], true);
		$market_price_rate = get_price_area($val['goods_id'],0,'market_price',0,0,$_SESSION['area_rate_id']);
		$goods_res[$key]['market_price'] = price_format($market_price_rate);
		$shop_price_rate = get_price_area($val['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']);//取地区价格
		
		$subtotal += $shop_price_rate * $val['goods_number'];
		
		$mes = $mes.'<div class="shopcart-box"><a href="goods.php?id"'.$val['goods_id'].'" class="cover" style="background-image: url('."'../".$val['goods_thumb']."'".');"></a>';
		$mes = $mes.'<div class="content">';
		$mes = $mes.'<div class="title">'.$val['goods_name'].'</div>';
		//属性部分
		$messageall = get_goods_properties_two($val['goods_id']);  // 获得商品的规格和属性
		$mes = $mes.'<input type="hidden" name="'.$act_id.'_spec_'.$val['goods_id'].'" id="'.$act_id.'_spec_'.$val['goods_id'].'_'.$goods_keys.'" value="'.$val['goods_id'].'_'.$goods_keys.'"/>';
		$mes = $mes.'<div class="type" id="'.$act_id.'_'.$val['goods_id'].'_div">';//{$spec.act_id}_{$goods_list.goods_id}_div
		$yc_string = '';
		foreach ($messageall['spe'] as $key=>$value)
		{
			//_{$spec.act_id}_{$goods_list.goods_id}_jiu_{$goods_key}
			//{$spec.act_id}_{$goods_list.goods_id}_{$spec_key1}_jiu_{$goods_key}
			$yc_string .=' <input type="hidden" name="_'.$act_id.'_'.$val['goods_id'].'_jiu_'.$goods_keys.'"  id="'.$act_id.'_'.$val['goods_id'].'_'.$key.'_jiu_'.$goods_keys.'" value="">  <span id="value_'.$key.'" style="display:none"></span>';
			$mes = $mes.'<select name="'.$act_id.'_spec_'.$val['goods_id'].'_'.$key.'_'.$goods_keys.'" id="'.$act_id.'_spec_'.$val['goods_id'].'_'.$key.'_id_'.$goods_keys.'" onchange="change('.
						$val['goods_id'].',\''.$act_id.'_spec_'.$val['goods_id'].'_'.$key.'_id_'.$goods_keys.'\','.$act_id.','.$key.','.$key.','.$goods_keys.')">';
			//change({$goods_list.goods_id},'{$spec.act_id}_spec_{$goods_list.goods_id}_{$spec_key1}_id_{$goods_key}',{$spec.act_id},{$spec_key1},11,{$goods_key})"
				foreach ($value['values'] as $v)
				{
					if($v['xianshi'] == 1)
					{
						$mes = $mes.'<option value="'.$val['goods_id'].'_'.$v['id'].'_'.$goods_keys.'" ';
						if($v['css'] == 1)
						{
							$mes = $mes.' selected="selected" ';
						}
						$mes = $mes.'>'.$v['label'].'</option>';
					}
				}
				$mes = $mes.'</select>';
		}
		$mes = $mes.'</div>'.$yc_string;	
		$mes = $mes .'<div class="price">'.price_format($shop_price_rate).'<span class="original-price">'.price_format($market_price_rate).'</span>';
		$mes = $mes.'<small class="num pull-right">數量：'.$val['goods_number'].'</small></div></div></div>';	
	}
	$mes = $mes.'</div><select id="num_'.$act_id.'" style="display:none">
              						<option>1</option>
              						<option>2</option>
              						<option>3</option>
              					</select>';
	//加入购物车部分
	$mes = $mes.'<div class="add-shopcart-info"><div class="btn pull-right"><a href="javascript:addPackageToCart('.$act_id.')" class="btn pull-right">加入購物車</a></div>';
	$mes = $mes.'<div class="content">組合價僅需';
	$mes = $mes.'<span class="original-price">'.price_format($subtotal).'</span>';
	$sql = "SELECT price FROM ".$GLOBALS['ecs']->table('price_area')." WHERE price_type='package_price' and hd_id=".$act_id." AND areaid=0 AND areaid_rate=".$_SESSION['area_rate_id'];
	$package_price = $GLOBALS['db']->getOne($sql);
	$mes = $mes.'<span class="main-color">'.price_format($package_price).'</span>';
	$mes = $mes.'</div></div>';
	$res['mes'] = $mes;
	die($json->encode($res));
}else if($_REQUEST['act'] == 'price_libao')
{
	include('includes/cls_json.php');
	
	$json   = new JSON;
	$res    = array('err_msg' => '', 'result' => '', 'qty' => 1);

		$xuanze = $_REQUEST['xuanze'];
		$goods_id= $_REQUEST['id'];
		$sattr_id    = isset($_REQUEST['mxuanze']) ? explode(',', $_REQUEST['mxuanze']) : array();
		$pid = $_REQUEST['pid'];
		if($xuanze>0)  //属性筛选
		{
			$goods_key = $_REQUEST['goodskey'];
			$messageall = get_goods_properties_two($goods_id,$xuanze,$sattr_id);
	
			$mes = '';
			foreach ($messageall['spe'] as $key=>$value)
			{
				$mes=$mes.'<p>'.$value['name'].'：';
				$mes = $mes.'<select name="'.$pid.'_spec_'.$goods_id.'_'.$key.'_'.$goods_key.'" id="'.$pid.'_spec_'.$goods_id.'_'.$key.'_id_'.$goods_key.'" onchange="change('.
						$goods_id.',\''.$pid.'_spec_'.$goods_id.'_'.$key.'_id_'.$goods_key.'\','.$pid.','.$key.','.$key.','.$goods_key.')">';
				foreach ($value['values'] as $v)
				{
					if($v['xianshi'] == 1)
					{
						$mes = $mes.'<option value="'.$goods_id.'_'.$v['id'].'_'.$goods_key.'" ';
						if($v['css'] == 1)
						{
							$mes = $mes.' selected="selected" ';
						}
						$mes = $mes.'>'.$v['label'].'</option>';
					}
				}
				$mes = $mes.'</select></p>';
			}
			$res['mes'] = $mes;
		}
		$res['pid'] = $pid;
		$res['goods_id'] = $goods_id;
	die($json->encode($res));
}
