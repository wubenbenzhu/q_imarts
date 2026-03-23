<?php

/**
 * ECSHOP 首页文件
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: liubo $
 * $Id: index.php 17217 2011-01-19 06:29:08Z liubo $
*/

define('IN_ECS', true);

require(dirname(__FILE__) . '/includes/init.php');
include_once(ROOT_PATH . 'includes/lib_promo_blocks.php');
include_once(ROOT_PATH . 'includes/lib_index_restock.php');
include_once(ROOT_PATH . 'includes/lib_vip_comments.php');

if ((DEBUG_MODE & 2) != 2)
{
    $smarty->caching = true;
}

if(empty($_SESSION['send_code']))
{
    $_SESSION['send_code'] = random(6,1);
	$smarty->assign('send_code', $_SESSION['send_code']);

}
if(isset($_SESSION['mobile']))
$smarty->assign('mobile', $_SESSION['mobile']);


$smarty->assign('lang', $_LANG);
/*------------------------------------------------------ */
//-- Shopex系统地址转换
/*------------------------------------------------------ */
if (!empty($_GET['gOo']))
{
    if (!empty($_GET['gcat']))
    {
        /* 商品分类。*/
        $Loaction = 'category.php?id=' . $_GET['gcat'];
    }
    elseif (!empty($_GET['acat']))
    {
        /* 文章分类。*/
        $Loaction = 'article_cat.php?id=' . $_GET['acat'];
    }
    elseif (!empty($_GET['goodsid']))
    {
        /* 商品详情。*/
        $Loaction = 'goods.php?id=' . $_GET['goodsid'];
    }
    elseif (!empty($_GET['articleid']))
    {
        /* 文章详情。*/
        $Loaction = 'article.php?id=' . $_GET['articleid'];
    }

    if (!empty($Loaction))
    {
        ecs_header("Location: $Loaction\n");

        exit;
    }
}

//判断是否有ajax请求
$act = !empty($_GET['act']) ? $_GET['act'] : '';
if ($act == 'cat_rec')
{
    $rec_array = array(1 => 'best', 2 => 'new', 3 => 'hot');
    $rec_type = !empty($_REQUEST['rec_type']) ? intval($_REQUEST['rec_type']) : '1';
    $cat_id = !empty($_REQUEST['cid']) ? intval($_REQUEST['cid']) : '0';
    include_once('includes/cls_json.php');
    $json = new JSON;
    $result   = array('error' => 0, 'content' => '', 'type' => $rec_type, 'cat_id' => $cat_id);

    $children = get_children($cat_id);
    $smarty->assign($rec_array[$rec_type] . '_goods',      get_category_recommend_goods($rec_array[$rec_type], $children));    // 推荐商品
    $smarty->assign('cat_rec_sign', 1);
    $result['content'] = $smarty->fetch('library/recommend_' . $rec_array[$rec_type] . '.lbi');
    die($json->encode($result));
}

/*------------------------------------------------------ */
//-- 判断是否存在缓存，如果存在则调用缓存，反之读取相应内容
/*------------------------------------------------------ */
/* 缓存编号 */
$cache_id = sprintf('%X', crc32($_SESSION['user_rank'] . '-' . $_CFG['lang']));
if (!$smarty->is_cached('index.dwt', $cache_id)||1==1)
{
    assign_template();

$favourable_blocks = get_favourable_blocks($_SESSION['lang_s']);

$smarty->assign('favourable_blocks', $favourable_blocks);

$promote_goods_list = get_promote_goods_threes(" limit 0,3",$_SESSION['area_rate_id']);//促销活动

$smarty->assign('promotion_goods_list', $promote_goods_list);
$time = gmtime();
$volume_goods_list = get_volume_goods($_SESSION['area_rate_id']);//件数优惠

$smarty->assign('volume_goods_list', $volume_goods_list);

$package_goods_list = get_package_goods_new($_SESSION['area_rate_id']);//禮包組合

$smarty->assign('bundle_list', $package_goods_list);


$now = gmtime();
	$sql = "SELECT count(*) FROM " . $GLOBALS['ecs']->table('goods_activity'). " WHERE `start_time` <= '$now' AND `end_time` >= '$now' AND `act_type` = '4' and areaid like '%".$_SESSION['area_rate_id']."%' ORDER BY `end_time`";
    $package_goods_total = $GLOBALS['db']->getOne($sql);
$smarty->assign('bundle_list_total', $package_goods_total);
   $sql = 'SELECT * FROM ' . $ecs->table("ad") . " WHERE position_id = 1 and enabled=1 and ".gmtime()." >= start_time and ".gmtime()." <= end_time and rate_areaid like '%".$_SESSION['area_rate_id']."%' order by sort_order asc  ";

    $ad_hds = $db->getAll($sql);
    foreach($ad_hds as $k=>$v){
        $ad_hds[$k]['ad_link'] = "affiche.php?ad_id=".$v['ad_id']."&amp;uri=" .urlencode($v["ad_link"]);
        $ad_hds[$k]['ad_code'] = '/data' . "/afficheimg/".$v['ad_code'];
    }
    $smarty->assign('ad_hds', $ad_hds);  //首頁第一轮播大图
	$sql = 'SELECT * FROM ' . $ecs->table("ad") . " WHERE position_id = 2 and enabled=1 and ".gmtime()." >= start_time and ".gmtime()." <= end_time and rate_areaid like '%".$_SESSION['area_rate_id']."%' order by sort_order asc  ";

    $ad_hdss = $db->getAll($sql);
    foreach($ad_hdss as $k=>$v){
        $ad_hdss[$k]['ad_link'] = "affiche.php?ad_id=".$v['ad_id']."&amp;uri=" .urlencode($v["ad_link"]);
        $ad_hdss[$k]['ad_code'] = '/data' . "/afficheimg/".$v['ad_code'];
    }
    $smarty->assign('ad_hdss', $ad_hdss);  //首頁中間三幅大图
	$sql = 'SELECT * FROM ' . $ecs->table("ad") . " WHERE position_id = 3 and enabled=1 and ".gmtime()." >= start_time and ".gmtime()." <= end_time and rate_areaid like '%".$_SESSION['area_rate_id']."%' order by sort_order asc  ";

    $ad_wbct = $db->getAll($sql);
    foreach($ad_wbct as $k=>$v){
        $ad_wbct[$k]['ad_link'] = "affiche.php?ad_id=".$v['ad_id']."&amp;uri=" .urlencode($v["ad_link"]);
        $ad_wbct[$k]['ad_code'] = '/data' . "/afficheimg/".$v['ad_code'];
    }
    $smarty->assign('ad_wbct', $ad_wbct);  //首頁尾部長图
	$sql = 'SELECT * FROM ' . $ecs->table("ad") . " WHERE position_id = 4 and enabled=1 and ".gmtime()." >= start_time and ".gmtime()." <= end_time and rate_areaid like '%".$_SESSION['area_rate_id']."%' order by sort_order asc  ";

    $ad_wbzfo = $db->getAll($sql);
    foreach($ad_wbzfo as $k=>$v){
        $ad_wbzfo[$k]['ad_link'] = "affiche.php?ad_id=".$v['ad_id']."&amp;uri=" .urlencode($v["ad_link"]);
        $ad_wbzfo[$k]['ad_code'] = '/data' . "/afficheimg/".$v['ad_code'];
    }
    $smarty->assign('ad_wbzfo', $ad_wbzfo);  //首頁尾部正方形图1
	$sql = 'SELECT * FROM ' . $ecs->table("ad") . " WHERE position_id = 5 and enabled=1 and ".gmtime()." >= start_time and ".gmtime()." <= end_time and rate_areaid like '%".$_SESSION['area_rate_id']."%' order by sort_order asc  ";

    $ad_wbzft = $db->getAll($sql);
    foreach($ad_wbzft as $k=>$v){
        $ad_wbzft[$k]['ad_link'] = "affiche.php?ad_id=".$v['ad_id']."&amp;uri=" .urlencode($v["ad_link"]);
        $ad_wbzft[$k]['ad_code'] = '/data' . "/afficheimg/".$v['ad_code'];
    }
    $smarty->assign('ad_wbzft', $ad_wbzft);  //首頁尾部正方形图2
	// 獲取推薦商品
$best_goods_list = get_recommend_goods('best', '', 0, $_SESSION['lang_s']);

foreach ($best_goods_list as $key => $value) {
	
    // 獲取相冊圖片（最多3張）
    $gallery_sql = "SELECT thumb_url AS img 
                    FROM " . $GLOBALS['ecs']->table('goods_gallery') . "
                    WHERE goods_id = '" . $value['id'] . "' 
                    ORDER BY img_id 
                    LIMIT 3";  // 只需3張圖
    
    $gallery = $GLOBALS['db']->getCol($gallery_sql);  // 直接獲取圖片URL數組
    
    // 處理商品圖為空的情況
    if (empty($gallery) && !empty($value['goods_thumb'])) {
        $gallery = [$value['goods_thumb']];  // 使用主圖作為備用
    }
    
    // 將相冊數組附加到商品數據
    $best_goods_list[$key]['gallery'] = $gallery;
}

// 分配給模板（保持變量名一致）
$smarty->assign('best_goods', $best_goods_list);
	$hot_goods_list = array_chunk(get_recommend_goods('hot','',0,$_SESSION['lang_s']), 4);
	$smarty->assign('hot_goods',      $hot_goods_list[0]);     // 最新商哿
	if(isset($hot_goods_list[1]))
    $smarty->assign('hot_goodss',      $hot_goods_list[1]);     // 最新商哿
	$smarty->assign('top_goods',       get_top_goods($_SESSION['lang_s']));           // 销售排衿
	$new_goods_list = array_chunk(get_recommend_goods('new','',0,$_SESSION['lang_s']), 4);
	//var_dump($new_goods_list);die;
	if(isset($new_goods_list[0]))
	$smarty->assign('new_goods',      $new_goods_list[0]);     // 最新商哿
	if(isset($new_goods_list[1]))
    $smarty->assign('new_goodss',      $new_goods_list[1]);     // 最新商哿
/*首页四个分类图*/
	$sql = "SELECT * FROM ".$ecs->table('category')." where icmarts_index=1 and sort_order>0 order by sort_order asc  ";
	
	$four_catelist = $db->getAll($sql);
	
	
	foreach($four_catelist as  $key=>$values)//分类下的商品
	{
		if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']=='zh-en')//英文版本
	{
		if(isset($values['cat_name_en']))
		$four_catelist[$key]['cat_name'] = $values['cat_name_en'];
	if(isset($values['cat_desc_en']))
		$four_catelist[$key]['cat_desc'] = $values['cat_desc_en'];
	}else{
		
	}
	}
	$smarty->assign('four_catelist',      $four_catelist);
	
	
	$smarty->assign('categories',      get_categories_tree()); // 分类树
	
	//$smarty->assign('goods_list',      $goods_list);
/*首页四个分类图*/
/*首页中间三个分类图
	$sql = "SELECT * FROM ".$ecs->table('category')." where icmarts_index=1 ORDER BY sort_order asc limit 4,1 ";
	$three_mes = $db->getRow($sql);
	if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']=='zh-en')//英文版本
	{
		$three_mes['cat_name'] = $three_mes['cat_name_en'];
	}
	$smarty->assign('three_mes',      $three_mes);
	$three_goods_list = array();
	$three_goods_listt= array();
	$t_list = array_chunk(assign_cat_goods_t($three_mes['cat_id'],4,'web',$_SESSION['area_rate_id'],'','',$_SESSION['lang_s']),2);
	$three_goods_list = $t_list[0];
	$three_goods_listt = $t_list[1];
	$smarty->assign('three_goods_list',      $three_goods_list);
	$smarty->assign('three_goods_listt',      $three_goods_listt);
	
	$sql = "SELECT * FROM ".$ecs->table('category')." where icmarts_index=1 ORDER BY sort_order asc limit 5,1 ";
	$four_mes = $db->getRow($sql);
	if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']=='zh-en')//英文版本
	{
		$four_mes['cat_name'] = $four_mes['cat_name_en'];
	}
	$smarty->assign('four_mes',      $four_mes);
	$four_goods_list = array();
	$four_goods_listt= array();
	$ft_list = array_chunk(assign_cat_goods_t($four_mes['cat_id'],4,'web',$_SESSION['area_rate_id'],'','',$_SESSION['lang_s']),2);
	$four_goods_list = $ft_list[0];
	$four_goods_listt = $ft_list[1];
	$smarty->assign('four_goods_list',      $four_goods_list);
	$smarty->assign('four_goods_listt',      $four_goods_listt);
	
	$sql = "SELECT * FROM ".$ecs->table('category')." where icmarts_index=1 ORDER BY sort_order asc limit 6,1 ";
	$five_mes = $db->getRow($sql);
	if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']=='zh-en')//英文版本
	{
		$five_mes['cat_desc'] = $five_mes['cat_desc_en'];
	}
	$smarty->assign('five_mes',      $five_mes);
	$five_goods_list = array();
	$five_goods_list = assign_cat_goods_t($five_mes['cat_id'],4,'web',$_SESSION['area_rate_id'],'','',$_SESSION['lang_s']);

	$smarty->assign('five_goods_list',      $five_goods_list);
	
首页中间三个分类图*/

    /* 页面中的动态内宿*/
    assign_dynamic('index');
}

$smarty->display('index.dwt', $cache_id);

/*------------------------------------------------------ */
//-- PRIVATE FUNCTIONS
/*------------------------------------------------------ */
function index_get_cat_id_goods_best_list($cat_id = '', $num = '') 
{ 
$sql = 'Select g.goods_id, g.cat_id,c.parent_id, g.goods_name, g.goods_name_style, g.market_price, g.shop_price AS org_price, g.promote_price, ' . 
"IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS shop_price, ". 
"promote_start_date, promote_end_date, g.goods_brief, g.goods_thumb, goods_img, " . 
"g.is_best, g.is_new, g.is_hot, g.is_promote " . 
'FROM ' . $GLOBALS['ecs']->table('goods') . ' AS g ' . 
'LEFT JOIN ' . $GLOBALS['ecs']->table('category') . ' AS c ON c.cat_id = g.cat_id ' . 
"LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ". 
"ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' ". 
"Where g.is_on_sale = 1 AND g.is_alone_sale = 1 AND g.is_delete = 0 ". 
$sql .= " AND (c.parent_id =" . $cat_id. " OR g.cat_id = " . $cat_id ." OR g.cat_id ". db_create_in(array_unique(array_merge(array($cat_id), array_keys(cat_list($cat_id, 0, false))))) .")"; 
$sql .= " LIMIT $num"; 
$res = $GLOBALS['db']->getAll($sql); 
$goods = array(); 
foreach ($res AS $idx => $row) 
{ 
$goods[$idx]['id'] = $row['article_id']; 
$goods[$idx]['id'] = $row['goods_id']; 
$goods[$idx]['name'] = $row['goods_name']; 
$goods[$idx]['brief'] = $row['goods_brief']; 
$goods[$idx]['brand_name'] = $row['brand_name']; 
$goods[$idx]['goods_style_name'] = add_style($row['goods_name'],$row['goods_name_style']); 
$goods[$idx]['short_name'] = $GLOBALS['_CFG']['goods_name_length'] > 0 ? 
sub_str($row['goods_name'], $GLOBALS['_CFG']['goods_name_length']) : $row['goods_name']; 
$goods[$idx]['short_style_name'] = add_style($goods[$idx]['short_name'],$row['goods_name_style']); 
$goods[$idx]['market_price'] = price_format($row['market_price']); 
$goods[$idx]['shop_price'] = price_format($row['shop_price']); 
$goods[$idx]['thumb'] = empty($row['goods_thumb']) ? $GLOBALS['_CFG']['no_picture'] : $row['goods_thumb']; 
$goods[$idx]['goods_img'] = empty($row['goods_img']) ? $GLOBALS['_CFG']['no_picture'] : $row['goods_img']; 
$goods[$idx]['url'] = build_uri('goods', array('gid' => $row['goods_id']), $row['goods_name']); 
} 
return $goods; 
}
/**
 * 调用发货单查询
 *
 * @access  private
 * @return  array
 */
function index_get_invoice_query()
{
    $sql = 'SELECT o.order_sn, o.invoice_no, s.shipping_code FROM ' . $GLOBALS['ecs']->table('order_info') . ' AS o' .
            ' LEFT JOIN ' . $GLOBALS['ecs']->table('shipping') . ' AS s ON s.shipping_id = o.shipping_id' .
            " WHERE invoice_no > '' AND shipping_status = " . SS_SHIPPED .
            ' ORDER BY shipping_time DESC LIMIT 10';
    $all = $GLOBALS['db']->getAll($sql);

    foreach ($all AS $key => $row)
    {
        $plugin = ROOT_PATH . 'includes/modules/shipping/' . $row['shipping_code'] . '.php';

        if (file_exists($plugin))
        {
            include_once($plugin);

            $shipping = new $row['shipping_code'];
            $all[$key]['invoice_no'] = $shipping->query((string)$row['invoice_no']);
        }
    }

    clearstatcache();

    return $all;
}

/**
 * 获得最新的文章列表。
 *
 * @access  private
 * @return  array
 */
function index_get_new_articles()
{
    $sql = 'SELECT a.article_id, a.title, ac.cat_name, a.add_time, a.file_url, a.open_type, ac.cat_id, ac.cat_name ' .
            ' FROM ' . $GLOBALS['ecs']->table('article') . ' AS a, ' .
                $GLOBALS['ecs']->table('article_cat') . ' AS ac' .
            ' WHERE a.is_open = 1 AND a.cat_id = ac.cat_id AND ac.cat_type = 1' .
            ' ORDER BY a.article_type DESC, a.add_time DESC LIMIT ' . $GLOBALS['_CFG']['article_number'];
    $res = $GLOBALS['db']->getAll($sql);

    $arr = array();
    foreach ($res AS $idx => $row)
    {
        $arr[$idx]['id']          = $row['article_id'];
        $arr[$idx]['title']       = $row['title'];
        $arr[$idx]['short_title'] = $GLOBALS['_CFG']['article_title_length'] > 0 ?
                                        sub_str($row['title'], $GLOBALS['_CFG']['article_title_length']) : $row['title'];
        $arr[$idx]['cat_name']    = $row['cat_name'];
        $arr[$idx]['add_time']    = local_date($GLOBALS['_CFG']['date_format'], $row['add_time']);
        $arr[$idx]['url']         = $row['open_type'] != 1 ?
                                        build_uri('article', array('aid' => $row['article_id']), $row['title']) : trim($row['file_url']);
        $arr[$idx]['cat_url']     = build_uri('article_cat', array('acid' => $row['cat_id']), $row['cat_name']);
    }

    return $arr;
}

/**
 * 获得最新的团购活动
 *
 * @access  private
 * @return  array
 */
function index_get_group_buy()
{
    $time = gmtime();
    $limit = get_library_number('group_buy', 'index');

    $group_buy_list = array();
    if ($limit > 0)
    {
        $sql = 'SELECT gb.act_id AS group_buy_id, gb.goods_id, gb.ext_info, gb.goods_name, g.goods_thumb, g.goods_img ' .
                'FROM ' . $GLOBALS['ecs']->table('goods_activity') . ' AS gb, ' .
                    $GLOBALS['ecs']->table('goods') . ' AS g ' .
                "WHERE gb.act_type = '" . GAT_GROUP_BUY . "' " .
                "AND g.goods_id = gb.goods_id " .
                "AND gb.start_time <= '" . $time . "' " .
                "AND gb.end_time >= '" . $time . "' " .
                "AND g.is_delete = 0 " .
                "ORDER BY gb.act_id DESC " .
                "LIMIT $limit" ;
        $res = $GLOBALS['db']->query($sql);

        while ($row = $GLOBALS['db']->fetchRow($res))
        {
            /* 如果缩略图为空，使用默认图片 */
            $row['goods_img'] = get_image_path($row['goods_id'], $row['goods_img']);
            $row['thumb'] = get_image_path($row['goods_id'], $row['goods_thumb'], true);

            /* 根据价格阶梯，计算最低价 */
            $ext_info = unserialize($row['ext_info']);
            $price_ladder = $ext_info['price_ladder'];
            if (!is_array($price_ladder) || empty($price_ladder))
            {
                $row['last_price'] = price_format(0);
            }
            else
            {
                foreach ($price_ladder AS $amount_price)
                {
                    $price_ladder[$amount_price['amount']] = $amount_price['price'];
                }
            }
            ksort($price_ladder);
            $row['last_price'] = price_format(end($price_ladder));
            $row['url'] = build_uri('group_buy', array('gbid' => $row['group_buy_id']));
            $row['short_name']   = $GLOBALS['_CFG']['goods_name_length'] > 0 ?
                                           sub_str($row['goods_name'], $GLOBALS['_CFG']['goods_name_length']) : $row['goods_name'];
            $row['short_style_name']   = add_style($row['short_name'],'');
            $group_buy_list[] = $row;
        }
    }

    return $group_buy_list;
}

/**
 * 取得拍卖活动列表
 * @return  array
 */
function index_get_auction()
{
    $now = gmtime();
    $limit = get_library_number('auction', 'index');
    $sql = "SELECT a.act_id, a.goods_id, a.goods_name, a.ext_info, g.goods_thumb ".
            "FROM " . $GLOBALS['ecs']->table('goods_activity') . " AS a," .
                      $GLOBALS['ecs']->table('goods') . " AS g" .
            " WHERE a.goods_id = g.goods_id" .
            " AND a.act_type = '" . GAT_AUCTION . "'" .
            " AND a.is_finished = 0" .
            " AND a.start_time <= '$now'" .
            " AND a.end_time >= '$now'" .
            " AND g.is_delete = 0" .
            " ORDER BY a.start_time DESC" .
            " LIMIT $limit";
    $res = $GLOBALS['db']->query($sql);

    $list = array();
    while ($row = $GLOBALS['db']->fetchRow($res))
    {
        $ext_info = unserialize($row['ext_info']);
        $arr = array_merge($row, $ext_info);
        $arr['formated_start_price'] = price_format($arr['start_price']);
        $arr['formated_end_price'] = price_format($arr['end_price']);
        $arr['thumb'] = get_image_path($row['goods_id'], $row['goods_thumb'], true);
        $arr['url'] = build_uri('auction', array('auid' => $arr['act_id']));
        $arr['short_name']   = $GLOBALS['_CFG']['goods_name_length'] > 0 ?
                                           sub_str($arr['goods_name'], $GLOBALS['_CFG']['goods_name_length']) : $arr['goods_name'];
        $arr['short_style_name']   = add_style($arr['short_name'],'');
        $list[] = $arr;
    }

    return $list;
}

/**
 * 获得所有的友情链接
 *
 * @access  private
 * @return  array
 */
function index_get_links()
{
    $sql = 'SELECT link_logo, link_name, link_url FROM ' . $GLOBALS['ecs']->table('friend_link') . ' ORDER BY show_order';
    $res = $GLOBALS['db']->getAll($sql);

    $links['img'] = $links['txt'] = array();

    foreach ($res AS $row)
    {
        if (!empty($row['link_logo']))
        {
            $links['img'][] = array('name' => $row['link_name'],
                                    'url'  => $row['link_url'],
                                    'logo' => $row['link_logo']);
        }
        else
        {
            $links['txt'][] = array('name' => $row['link_name'],
                                    'url'  => $row['link_url']);
        }
    }

    return $links;
}


//long start
/*获得首页广告数据*/
function index_js(){
	$xmlfile = ROOT_PATH . DATA_DIR . '/flash_data.xml';
	
	$xmlparser = xml_parser_create();
	
	// 打开文件并读取数据
	$fp = fopen($xmlfile, 'r');
	$xmldata = fread($fp, 4096);
	
	xml_parse_into_struct($xmlparser,$xmldata,$values);
	
	xml_parser_free($xmlparser);
	
	$re=array();
	for($i=0;$i<count($values);$i++){
		if(isset($values[$i]['attributes'])&&$values[$i]['attributes']){
			$values[$i]['attributes']['LINK'] = str_replace('*', '&', $values[$i]['attributes']['LINK']);
		$re[]= $values[$i]['attributes'];
		}
	}
	
	$res=array_sort($re,'SORT');
	
	return $res;
}

/*二维数组排序
 * @ arr  数组
 * @ keys 按那个下标排序
 * */
function array_sort($arr,$keys,$type='asc'){
	$keysvalue = $new_array = array();
	foreach ($arr as $k=>$v){
		$keysvalue[$k] = $v[$keys];
	}
	if($type == 'asc'){
		asort($keysvalue);
	}else{
		arsort($keysvalue);
	}
	reset($keysvalue);
	foreach ($keysvalue as $k=>$v){
		$new_array[$k] = $arr[$k];
	}
	return $new_array;
}
//long end

/**
 * 取得活动广告图列表
 * @return  array
 */
function get_act_ads($rate_id){

    $list=array();
    $time=gmtime();

    $sql="select p.*,pt.end_time,pt.price_title as name from ".$GLOBALS['ecs']->table('price_area')." as p, ".$GLOBALS['ecs']->table('price_thumb').
        " as pt where p.hd_id = pt.id and p.areaid_rate = ".$rate_id." and p.areaid = 0 and p.price_type = 'price_cu_thumb' and pt.enabled = 1 and pt.end_time > ".
        $time." and pt.thumb_type = 1 and p.price_thumb <>'' order by pt.end_time desc, p.id desc ";
    
    $res=$GLOBALS['db']->getAll($sql);
  
foreach ($res as $k=>$v)
{
	
	if(empty($v['price_thumb_link'])||$v['price_thumb_link']=='')
	{
		$v['price_thumb_link'] = 'promote.php';
	}else
	{
	
	}
	$list[]= $v;
}
    $sql="select p.*,pt.end_time,pt.price_title as name from ".$GLOBALS['ecs']->table('price_area')." as p, ".$GLOBALS['ecs']->table('price_thumb').
        " as pt where p.hd_id = pt.id and p.areaid_rate = ".$rate_id." and p.areaid = 0 and p.price_type = 'price_shu_thumb' and pt.enabled = 1 and pt.end_time > ".
        $time." and pt.thumb_type = 2 and p.price_thumb <>'' order by pt.end_time desc, p.id desc ";
    $res=$GLOBALS['db']->getAll($sql);
foreach ($res as $k=>$v)
{
	if(empty($v['price_thumb_link'])||$v['price_thumb_link']=='')
	{
		$v['price_thumb_link'] = 'volume.php';
	}else
	{
	
	}
	$list[]= $v;
}
   /* $sql="select p.*,g.end_time,g.act_name as name from ".$GLOBALS['ecs']->table('price_area')." as p, ".$GLOBALS['ecs']->table('goods_activity').
        " as g where p.hd_id = g.act_id and p.areaid_rate = ".$rate_id." and p.areaid = 0 and p.price_type = 'package_price' and g.end_time > ".
        $time." and g.act_type = 4 and p.price_thumb <>'' order by g.end_time desc, p.id desc ";
    $res=$GLOBALS['db']->getAll($sql);
foreach ($res as $k=>$v)
{
	$v['price_thumb_link'] = 'package.php';
	$list[]= $v;
}

 $sql="select p.*,g.end_time,g.act_id,g.act_type,g.act_name as name  ,g.favourable_logo as logo from ".$GLOBALS['ecs']->table('price_area')." as p, ".$GLOBALS['ecs']->table('favourable_activity').
        " as g where p.hd_id = g.act_id and p.areaid_rate = ".$rate_id." and p.areaid = 0 and p.price_type = 'favourable_price' and g.end_time > ".
        $time." and g.favourable_logo <>'' order by g.end_time desc, p.id desc ";
 
    $res=$GLOBALS['db']->getAll($sql);
foreach ($res as $k=>$v)
{
	$v['price_thumb'] = $v['logo'];
    if($v['act_type'] == 3 || $v['act_type'] == 4|| $v['act_type'] == 2){
        $v['price_thumb_link'] = 'activity_son.php?step=show_goods&id='.$v['act_id'];
    }else{
        //$v['price_thumb_link'] = 'activity.php';
		$v['price_thumb_link'] = 'activity_son.php?step=show_goods&id='.$v['act_id'];
    }
	$list[]= $v;
}
*/
    return $list;
}
?>




