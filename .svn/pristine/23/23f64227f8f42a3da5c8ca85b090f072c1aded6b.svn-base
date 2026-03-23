<?php

/**
 * ECSHOP 文章分类
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: liubo $
 * $Id: article_cat.php 17217 2011-01-19 06:29:08Z liubo $
*/


define('IN_ECS', true);

require(dirname(__FILE__) . '/includes/init.php');
header('content-type: text/html; charset=' . 'utf8mb4');
if ((DEBUG_MODE & 2) != 2)
{
    $smarty->caching = true;
}
$smarty->assign('script_name', 'article_cat');
/* 清除缓存 */
clear_cache_files();

/*------------------------------------------------------ */
//-- INPUT
/*------------------------------------------------------ */

/* 获得指定的分类ID */
if (!empty($_GET['id']))
{
    $cat_id = intval($_GET['id']);
}
elseif (!empty($_GET['category']))
{
    $cat_id = intval($_GET['category']);
}
else
{
    ecs_header("Location: ./\n");

    exit;
}

/* 获得当前页码 */
$page   = !empty($_REQUEST['page'])  && intval($_REQUEST['page'])  > 0 ? intval($_REQUEST['page'])  : 1;

/*------------------------------------------------------ */
//-- PROCESSOR
/*------------------------------------------------------ */

/* 获得页面的缓存ID */
$cache_id = sprintf('%X', crc32($cat_id . '-' . $page . '-' . $_CFG['lang']));

if (!$smarty->is_cached('article_cat.dwt', $cache_id))
{
    /* 如果页面没有被缓存则重新获得页面的内容 */
	//$smarty->assign('articles_list',  get_cat_articles(2));//同级文章列表
    assign_template('a', array($cat_id));
    //$position = assign_ur_here($cat_id);
	$position = assign_ur_here_new($cat_id, '',1,$_SESSION['lang_s']);
	
	//var_dump($position['ur_here']);die;
    $sql = 'SELECT * FROM ' . $ecs->table("ad") . " WHERE position_id = 5 and enabled=1 and ".gmtime()." >= start_time and ".gmtime()." <= end_time and rate_areaid like '%".$_SESSION['area_rate_id']."%' order by end_time desc  ";
    
    $ad_hd_ban = $db->getRow($sql);
    
    if($ad_hd_ban)
    {
    	$ad_hd_ban['ad_code'] = DATA_DIR . "/afficheimg/".$ad_hd_ban['ad_code'];
    }
    $smarty->assign('ad_hd_ban', $ad_hd_ban);
    $smarty->assign('page_title',           $position['title']);     // 页面标题
	
    $smarty->assign('ur_here',              $position['ur_here']);   // 当前位置
    $smarty->assign('brand_is_enabled_list',  get_brands_is_enabled());
    $smarty->assign('categories',           get_categories_tree(0)); // 分类树
    $art_cat = article_categories_tree($cat_id);
    $art_pare=get_article_parent_cats($cat_id);
    $smarty->assign('article_categories',   $art_cat); //文章分类树
    $smarty->assign('article_info',   $art_cat[$cat_id]);
    $c_id = intval($art_pare[count($art_pare)-1]['cat_id']);
    if($c_id == 16 || $c_id == 17|| $c_id == 23){
    	
        $ar_cat = article_categories_tree($c_id);
        $smarty->assign('art_cat_left',   $ar_cat[$c_id]); //文章左分类
    }else{
        $smarty->assign('art_cat_left',   $art_cat[$cat_id]); //文章左分类
    }

    $smarty->assign('helps',                get_shop_help());        // 网店帮助
    //$smarty->assign('top_goods',            get_top10());            // 销售排行

    //$smarty->assign('best_goods',           get_recommend_goods('best'));
    //$smarty->assign('new_goods',            get_recommend_goods('new'));
    //$smarty->assign('hot_goods',            get_recommend_goods('hot'));
    //$smarty->assign('promotion_goods',      get_promote_goods());
    //$smarty->assign('promotion_info', get_promotion_info());

    /* Meta */
    $meta = $db->getRow("SELECT keywords, cat_desc FROM " . $ecs->table('article_cat') . " WHERE cat_id = '$cat_id'");

    if ($meta === false || empty($meta))
    {
        /* 如果没有找到任何记录则返回首页 */
        ecs_header("Location: ./\n");
        exit;
    }

    $smarty->assign('keywords',    htmlspecialchars($meta['keywords']));
    $smarty->assign('description', htmlspecialchars($meta['cat_desc']));

    /* 获得文章总数 */
    $size   = 24;

    $count  = get_article_count($cat_id);
    $pages  = ($count > 0) ? ceil($count / $size) : 1;

    if ($page > $pages)
    {
        $page = $pages;
    }
    //$pager  = get_pager('article_cat.php', array('id' => $cat_id), $count, $page);
    $pager['search']['id'] = $cat_id;
    $keywords = '';
    $goon_keywords = ''; //继续传递的搜索关键词

    /* 获得文章列表 */
    if (isset($_REQUEST['keywords']))
    {
        $keywords = addslashes(htmlspecialchars(urldecode(trim($_REQUEST['keywords']))));
        $pager['search']['keywords'] = $keywords;
        $search_url = substr(strrchr($_POST['cur_url'], '/'), 1);

        $smarty->assign('search_value',    stripslashes(stripslashes($keywords)));
        $smarty->assign('search_url',       $search_url);
        $count  = get_article_count($cat_id, $keywords);
        $pages  = ($count > 0) ? ceil($count / $size) : 1;
        if ($page > $pages)
        {
            $page = $pages;
        }

        $goon_keywords = urlencode($_REQUEST['keywords']);
    }
    if($cat_id == 16|| $cat_id==23){
        $sql = 'SELECT article_id, title, author, add_time, file_url, open_type, content' .
            ' FROM ' .$GLOBALS['ecs']->table('article') .
            ' WHERE is_open = 1 AND ' . get_article_children($cat_id) .
            ' ORDER BY add_time DESC LIMIT 0 , 24';
        $res = $db->getAll($sql);
        $arr=array();
        foreach($res as $row){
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
        $smarty->assign('artciles_list',  $arr);
    }
    else{
		$e_list = get_cat_articles($cat_id, $page, $size ,$keywords);
        $smarty->assign('artciles_list',  $e_list  );
		
    }
    $smarty->assign('cat_id',    $cat_id);
    /* 分页 */
    assign_pager('article_cat', $cat_id, $count, $size, '', '', $page, $goon_keywords);
    assign_dynamic('article_cat');
}

$smarty->assign('feed_url',         ($_CFG['rewrite'] == 1) ? "feed-typearticle_cat" . $cat_id . ".xml" : 'feed.php?type=article_cat' . $cat_id); // RSS URL
if($cat_id == 78)
{
	// 查询文章列表
// 查询文章列表
$sql = 'SELECT * 
        FROM ' . $GLOBALS['ecs']->table('article') . '
        WHERE is_open = 1 AND cat_id = 5 
        ORDER BY add_time DESC 
        LIMIT 0, 24';
        
$res = $db->getAll($sql);
$articles_arr = array();

// 收集所有文章ID
$article_ids = array_column($res, 'article_id');

// 批量查询所有文章的商品关联数据（性能优化）
if (!empty($article_ids)) {
    $sql = "SELECT ga.article_id, g.goods_id, g.goods_name, g.goods_name_en, 
                   g.goods_brief, g.goods_brief_en, g.goods_thumb, 
                   g.goods_thumb_webp, g.goods_img, g.goods_img_webp, 
                   g.last_stock_time, g.promote_price, g.shop_price, 
                   g.promote_start_date, g.keywords, g.keywords_en, 
                   g.goods_img_alt, g.goods_img_alt_en,
                   g.promote_end_date, g.volume_start_date, g.volume_end_date
            FROM " . $GLOBALS['ecs']->table('goods_article') . " AS ga
            JOIN " . $GLOBALS['ecs']->table('goods') . " AS g 
              ON ga.goods_id = g.goods_id
            WHERE ga.article_id IN (" . implode(',', $article_ids) . ")
              AND g.is_on_sale = 1
              AND g.is_delete = 0
            ORDER BY g.goods_id DESC";
    
    $all_related_goods = $GLOBALS['db']->getAll($sql);
    
    // 按文章ID分组商品数据
    $grouped_goods = [];
    foreach ($all_related_goods as $goods) {
        $grouped_goods[$goods['article_id']][] = $goods;
    }
} else {
    $grouped_goods = [];
}

// 处理每篇文章
foreach ($res as $row) {
    $article_id = $row['article_id'];
    
    // 提取图片URL
    preg_match_all("/src=\"\/?(.*?)\"/", $row['content'], $match);
    
    // 清理内容
    $con = str_replace(["\r\n", "\r", "\n", '&nbsp;'], '', strip_tags($row['content']));
    $con = trim($con);
    
    // 创建文章项
    $articleData = [
        'id' => $article_id,
        'title' => $row['title'],
        'img' => $match[1][0] ?? '',
        'main' => sub_str($con, 60),
        'short_title' => $GLOBALS['_CFG']['article_title_length'] > 0 
            ? sub_str($row['title'], $GLOBALS['_CFG']['article_title_length']) 
            : $row['title'],
        'author' => empty($row['author']) || $row['author'] == '_SHOPHELP' 
            ? $GLOBALS['_CFG']['shop_name'] 
            : $row['author'],
        'url' => $row['open_type'] != 1 
            ? build_uri('article', ['aid' => $article_id], $row['title'])
            : trim($row['file_url']),
        'add_time' => date($GLOBALS['_CFG']['date_format'], $row['add_time']),
        'related_goods' => [] // 初始化空数组
    ];
    
    // 处理关联商品（如果存在）
    if (!empty($grouped_goods[$article_id])) {
        $related_goods = [];
        foreach ($grouped_goods[$article_id] as $goods) {
            // 判断语言
            $useEnglish = !empty($goods['goods_name_en']) && 
                         isset($_SESSION['lang_s']) && 
                         $_SESSION['lang_s'] != 'zh-tw';
            
            // 多语言处理
            $goods_data = [
                'id' => $goods['goods_id'],
                'goods_name' => $useEnglish && !empty($goods['goods_name_en']) 
                    ? $goods['goods_name_en'] 
                    : $goods['goods_name'],
                'goods_brief' => $useEnglish && !empty($goods['goods_brief_en']) 
                    ? $goods['goods_brief_en'] 
                    : $goods['goods_brief'],
                'keywords' => $useEnglish && !empty($goods['keywords_en']) 
                    ? $goods['keywords_en'] 
                    : $goods['keywords'],
                'goods_img_alt' => $useEnglish && !empty($goods['goods_img_alt_en']) 
                    ? $goods['goods_img_alt_en'] 
                    : $goods['goods_img_alt'],
            ];
            
            // 处理图片ALT
            if (empty($goods_data['goods_img_alt'])) {
                $goods_data['goods_img_alt'] = !empty($goods_data['keywords']) 
                    ? $goods_data['keywords'] 
                    : $goods_data['goods_name'];
            }
            
            // 价格处理
            $min_price = get_goods_price_small($goods['goods_id']);
            $goods_data['promote_price'] = ($min_price && $min_price > 0) 
                ? price_format($min_price) 
                : 0;
            
            $shop_price_rate = get_price_area($goods['goods_id'], 0, 'shop_price', 0, 0, $_SESSION['area_rate_id']);
            $goods_data['shop_price'] = price_format($shop_price_rate);
            
            // 商品详情链接
            $goods_data['url'] = build_uri('goods', ['gid' => $goods['goods_id']], $goods_data['goods_name']);
            
            // 缩略图处理 - 优先使用WebP图片
            $goods_data['thumb'] = $goods['goods_thumb_webp'] ?: $goods['goods_thumb'];
            
            $related_goods[] = $goods_data;
        }
        
        $articleData['related_goods'] = $related_goods;
    }
    
    // 添加为索引数组元素
    $articles_arr[] = $articleData;
}

// 分配变量到模板
$smarty->assign('articles', $articles_arr);

$smarty->assign('editors', $articles_arr);
		
			
		
	//$smarty->display('article_cat.dwt', $cache_id);
$smarty->display('articles_editors_waterfall.dwt', $cache_id);

}else if($cat_id < 11)
{
	
$smarty->display('system_list.dwt', $cache_id);
}else
{
	$smarty->display('article_cat.dwt', $cache_id);
}

?>