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

if ((DEBUG_MODE & 2) != 2)
{
    $smarty->caching = true;
}
$ua = strtolower($_SERVER['HTTP_USER_AGENT']);
if(empty($_SESSION['send_code']))
$_SESSION['send_code'] = random(6,1);


$smarty->assign('mobile', $_SESSION['mobile']);
$smarty->assign('send_code', $_SESSION['send_code']);
/*$uachar = "/(nokia|sony|ericsson|mot|samsung|sgh|lg|philips|panasonic|alcatel|lenovo|cldc|midp|mobile)/i";

if(($ua == '' || preg_match($uachar, $ua))&& !strpos(strtolower($_SERVER['REQUEST_URI']),'wap'))
{
    $Loaction = 'mobile/';

    if (!empty($Loaction))
    {
        ecs_header("Location: $Loaction\n");

        exit;
    }

}*/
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

if (!$smarty->is_cached('index.dwt', $cache_id))
{
	
    assign_template();
    $position = assign_ur_here();

	$smarty->assign('sj_pan',      1);    // 手機短信模版顯示設置
    $smarty->assign('page_title',      $position['title']);    // 页面标题
    $smarty->assign('ur_here',         $position['ur_here']);  // 当前位置

    /* meta information */
    $smarty->assign('keywords',        htmlspecialchars($_CFG['shop_keywords']));
    $smarty->assign('description',     htmlspecialchars($_CFG['shop_desc']));
    $smarty->assign('flash_theme',     $_CFG['flash_theme']);  // Flash轮播图片模板
    if ($_SESSION['user_id'] > 0)
    {
    	$smarty->assign('user_id_p',    1);
    }
    $smarty->assign('feed_url',        ($_CFG['rewrite'] == 1) ? 'feed.xml' : 'feed.php'); // RSS URL

    $smarty->assign('bonus_left',    1); // 左：現金券圖lbi顯示
    //$smarty->assign('search_type',   1); // 左：搜索lbi顯示
    $smarty->assign('cat_left',      1); // 左：分類lbi顯示
    $smarty->assign('brand_is_enabled_list',  get_brands_is_enabled());
    
    $smarty->assign('categories',      get_categories_tree()); // 分类栿
    //$smarty->assign('articles_index',  get_cat_articles(14));       // 新手必看文章列表
    
    $smarty->assign('cate_imglist',get_categories_tree_img());//分类囿
    $smarty->assign('cate_imglist_w',get_categories_tree_img(0," and  cat_logo ='' "));//分类囿
    
  
    
    //$smarty->assign('helps',           get_shop_help());       // 网店帮助
    $smarty->assign('top_goods',       get_top10());           // 销售排衿

    $smarty->assign('bonus_img',       get_bonus_img());       // 現金券圖牿

    
   
    $smarty->assign('best_goods',      get_recommend_goods('best'));    // 推荐商品
   var_dump(get_recommend_goods('best'));
//var_dump(get_recommend_goods('hot'));
    $smarty->assign('new_goods',       get_recommend_goods('new'));     // 最新商哿
    //$smarty->assign('new_goods1',       index_get_cat_id_goods_best_list(1,10));
    //$smarty->assign('new_goods2',       index_get_cat_id_goods_best_list(72,10));
    //$smarty->assign('new_goods3',       index_get_cat_id_goods_best_list(12,10));
    
    $smarty->assign('hot_goods',       get_recommend_goods('hot'));     // 热点文章
    
   

    
    
    //$smarty->assign('promotion_goods', get_promote_goods()); // 特价商品
    $smarty->assign('brand_list',      get_brands());
    //$smarty->assign('promotion_info',  get_promotion_info()); // 增加一个动态显示所有促销信息的标签栏

   // $smarty->assign('invoice_list',    index_get_invoice_query());  // 发货查询
    $smarty->assign('new_articles',    index_get_new_articles());   // 最新文竿
    //$smarty->assign('group_buy_goods', index_get_group_buy());      // 团购商品
    //$smarty->assign('auction_list',    index_get_auction());        // 拍卖活动
    $smarty->assign('shop_notice',     $_CFG['shop_notice']);       // 商店公告
    $smarty->assign('index_js',        index_js());       // 首页广告数据  long
    $smarty->assign('act_list',        get_act_ads($_SESSION['area_rate_id']));       // 首页活动广告图列衿 long

    /*左文卿/
    $sql = 'SELECT article_id, title, author, add_time, file_url, open_type, content' .
        ' FROM ' .$GLOBALS['ecs']->table('article') .
        ' WHERE is_open = 1 AND cat_id=17 ' .//get_article_children(17) .
        ' ORDER BY add_time DESC LIMIT 0 , 1';
    $res = $db->getAll($sql);
    $sql = 'SELECT article_id, title, author, add_time, file_url, open_type, content' .
        ' FROM ' .$GLOBALS['ecs']->table('article') .
        ' WHERE is_open = 1 AND cat_id=18 ' .// get_article_children(16) .
        ' ORDER BY add_time DESC LIMIT 0 , 1';
    $ress = $db->getAll($sql);
    $sql = 'SELECT article_id, title, author, add_time, file_url, open_type, content' .
        ' FROM ' .$GLOBALS['ecs']->table('article') .
        ' WHERE is_open = 1 AND cat_id=19 ' .// get_article_children(16) .
        ' ORDER BY add_time DESC LIMIT 0 , 1';
    $ress1 = $db->getAll($sql);
    $sql = 'SELECT article_id, title, author, add_time, file_url, open_type, content' .
        ' FROM ' .$GLOBALS['ecs']->table('article') .
        ' WHERE is_open = 1 AND cat_id=20 ' .// get_article_children(16) .
        ' ORDER BY add_time DESC LIMIT 0 , 1';
    $ress2 = $db->getAll($sql);
    $sql = 'SELECT article_id, title, author, add_time, file_url, open_type, content' .
        ' FROM ' .$GLOBALS['ecs']->table('article') .
        ' WHERE is_open = 1 AND cat_id=22 ' .// get_article_children(16) .
        ' ORDER BY add_time DESC LIMIT 0 , 1';
    $ress3 = $db->getAll($sql);

    $sql = 'SELECT article_id, title, author, add_time, file_url, open_type, content' .
        ' FROM ' .$GLOBALS['ecs']->table('article') .
        ' WHERE is_open = 1 AND  cat_id=23  ' .// get_article_children(23) .
        ' ORDER BY add_time DESC LIMIT 0 , 1';
    $ress4 = $db->getAll($sql);

    $sql = 'SELECT article_id, title, author, add_time, file_url, open_type, content' .
        ' FROM ' .$GLOBALS['ecs']->table('article') .
        ' WHERE is_open = 1 AND  cat_id=25  ' .// get_article_children(23) .
        ' ORDER BY add_time DESC LIMIT 0 , 1';
    $ress5 = $db->getAll($sql);
    $re=array_merge($res,$ress,$ress1,$ress2,$ress3,$ress4,$ress5);

    $arr=array();
    foreach($re as $row){
        $article_id = $row['article_id'];

        preg_match_all("/src=\"\/?(.*?)\"/", $row['content'], $match);
        $con=str_replace(array("\r\n", "\r", "\n"), "",trim(str_replace('&nbsp;', '', strip_tags($row['content']))));

        $arr[$article_id]['id']          = $article_id;
        $arr[$article_id]['title']       = $row['title'];
        $arr[$article_id]['img']         = $match[1][0];
        $arr[$article_id]['main']        = sub_str($con, 60);
        $arr[$article_id]['short_title'] = $GLOBALS['_CFG']['article_title_length'] > 0 ? sub_str($row['title'], $GLOBALS['_CFG']['article_title_length']) : $row['title'];
        $arr[$article_id]['author']      = empty($row['author']) || $row['author'] == '_SHOPHELP' ? $GLOBALS['_CFG']['shop_name'] : $row['author'];
        $arr[$article_id]['url']         = $row['open_type'] != 1 ? build_uri('article', array('aid'=>$article_id), $row['title']) : trim($row['file_url']);
        $arr[$article_id]['add_time']    = date($GLOBALS['_CFG']['date_format'], $row['add_time']);
    }
    $smarty->assign('artlist_left',  $arr);
    /* 首页主广告设罿*/
    $smarty->assign('index_ad',     $_CFG['index_ad']);
    if ($_CFG['index_ad'] == 'cus')
    {
        $sql = 'SELECT ad_type, content, url FROM ' . $ecs->table("ad_custom") . ' WHERE ad_status = 1';
        $ad = $db->getRow($sql, true);
        $smarty->assign('ad', $ad);
    }
    $sql = 'SELECT ad_link,ad_code,ad_link,ad_code FROM ' . $ecs->table("ad") . " WHERE position_id = 1 and enabled=1 and ".gmtime()." >= start_time and ".gmtime()." <= end_time and rate_areaid like '%".$_SESSION['area_rate_id']."%' order by end_time desc  ";
    
    $ad_hd = $db->getAll($sql);

    foreach($ad_hd as $k=>$value){
        $ad_hd[$k]['ad_code'] = DATA_DIR . "/afficheimg/".$value['ad_code'];
        if(empty($value['heights'])){
            $ad_hd[$k]['heights'] = 200;
        }
    }
    $sql = 'SELECT ad_link,ad_code,heights FROM ' . $ecs->table("ad") . " WHERE position_id = 5 and enabled=1 and ".gmtime()." >= start_time and ".gmtime()." <= end_time and rate_areaid like '%".$_SESSION['area_rate_id']."%' order by end_time desc  ";
    
    $ad_hd_ban = $db->getRow($sql);
   
    if($ad_hd_ban)
    {
    	$ad_hd_ban['ad_code'] = DATA_DIR . "/afficheimg/".$ad_hd_ban['ad_code'];
    }
    $smarty->assign('ad_hd_ban', $ad_hd_ban);
    $smarty->assign('ad_hd', $ad_hd);
    
    $sql = 'SELECT ad_link,ad_code,heights FROM ' . $ecs->table("ad") . " WHERE position_id = 4 and enabled=1 and ".gmtime()." >= start_time and ".gmtime()." <= end_time and rate_areaid like '%".$_SESSION['area_rate_id']."%' order by end_time desc  ";
    
    $ad_hd2 = $db->getAll($sql);
    
    foreach($ad_hd2 as $k=>$value){
    	$ad_hd2[$k]['ad_code'] = DATA_DIR . "/afficheimg/".$value['ad_code'];
    	if(empty($value['heights'])){
    		$ad_hd2[$k]['heights'] = 200;
    	}
    }
    
    $smarty->assign('ad_hd2', $ad_hd2);
    
    $sql = 'SELECT ad_link,ad_code,heights FROM ' . $ecs->table("ad") . " WHERE position_id = 2 and enabled=1 and ".gmtime()." >= start_time and ".gmtime()." <= end_time and rate_areaid like '%".$_SESSION['area_rate_id']."%' order by end_time desc  ";
    $wlad = $db->getAll($sql);
   
    $smarty->assign('wlad', $wlad);
    /* links */
    $links = index_get_links();
    $smarty->assign('img_links',       $links['img']);
    $smarty->assign('txt_links',       $links['txt']);
    $smarty->assign('data_dir',        DATA_DIR);       // 数据目录

    /* 首页推荐分类 */
    $cat_recommend_res = $db->getAll("SELECT c.cat_id, c.cat_name, cr.recommend_type FROM " . $ecs->table("cat_recommend") . " AS cr INNER JOIN " . $ecs->table("category") . " AS c ON cr.cat_id=c.cat_id");
    if (!empty($cat_recommend_res))
    {
        $cat_rec_array = array();
        foreach($cat_recommend_res as $cat_recommend_data)
        {
            $cat_rec[$cat_recommend_data['recommend_type']][] = array('cat_id' => $cat_recommend_data['cat_id'], 'cat_name' => $cat_recommend_data['cat_name']);
        }
        $smarty->assign('cat_rec', $cat_rec);
    }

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
	//var_dump($values);
	$re=array();
	for($i=0;$i<count($values);$i++){
		if($values[$i][attributes]){
		$re[]= $values[$i][attributes];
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

    $sql="select p.price_thumb,p.price_thumb_link,pt.end_time,pt.price_title as name from ".$GLOBALS['ecs']->table('price_area')." as p, ".$GLOBALS['ecs']->table('price_thumb').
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
    $sql="select p.price_thumb,p.price_thumb_link,pt.end_time,pt.price_title as name from ".$GLOBALS['ecs']->table('price_area')." as p, ".$GLOBALS['ecs']->table('price_thumb').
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
    $sql="select p.price_thumb,p.price_thumb_link,g.end_time,g.act_name as name from ".$GLOBALS['ecs']->table('price_area')." as p, ".$GLOBALS['ecs']->table('goods_activity').
        " as g where p.hd_id = g.act_id and p.areaid_rate = ".$rate_id." and p.areaid = 0 and p.price_type = 'package_price' and g.end_time > ".
        $time." and g.act_type = 4 and p.price_thumb <>'' order by g.end_time desc, p.id desc ";
    $res=$GLOBALS['db']->getAll($sql);
foreach ($res as $k=>$v)
{
	$v['price_thumb_link'] = 'package.php';
	$list[]= $v;
}

 $sql="select p.price_thumb,p.price_thumb_link,g.end_time,g.act_id,g.act_type,g.act_name as name  ,g.favourable_logo as logo from ".$GLOBALS['ecs']->table('price_area')." as p, ".$GLOBALS['ecs']->table('favourable_activity').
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

    return $list;
}
?>