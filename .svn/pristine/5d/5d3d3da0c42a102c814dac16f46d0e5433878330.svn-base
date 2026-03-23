<?php

/**
 * ECSHOP 文章内容
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: liubo $
 * $Id: article.php 17217 2011-01-19 06:29:08Z liubo $
*/

if (defined('IN_ECS')) {
	
}else
{
	define('IN_ECS', true);
	require(dirname(__FILE__) . '/includes/init.php');
}

require_once(ROOT_PATH . 'languages/' . $_CFG['lang'] . '/common.php');
if (file_exists(ROOT_PATH . 'languages/' . $_CFG['lang'] . '/category.php')) {
    require_once(ROOT_PATH . 'languages/' . $_CFG['lang'] . '/category.php');
}
$smarty->assign('lang', $_LANG);
//header('content-type: text/html; charset=' . 'utf8mb4');
if ((DEBUG_MODE & 2) != 2)
{
    $smarty->caching = true;
}
$smarty->assign('script_name', 'article');
/*------------------------------------------------------ */
//-- INPUT
/*------------------------------------------------------ */

$_REQUEST['id'] = isset($_REQUEST['id']) ? intval($_REQUEST['id']) : 0;
$article_id     = $_REQUEST['id'];
if(isset($_REQUEST['cat_id']) && $_REQUEST['cat_id'] < 0)
{
    $article_id = $db->getOne("SELECT article_id FROM " . $ecs->table('article') . " WHERE cat_id = '".intval($_REQUEST['cat_id'])."' ");
}

// SEO：舊網址 article.php?id= 一律 301 導向美觀網址 /guide/slug（需 server 有 get_article_slug）
if (function_exists('get_article_slug') && $article_id > 0 && empty($_REQUEST['act']) && (strpos((string)$_SERVER['REQUEST_URI'], 'article.php') !== false || (isset($_SERVER['SCRIPT_NAME']) && basename($_SERVER['SCRIPT_NAME']) === 'article.php'))) {
	$slug = get_article_slug($article_id);
	$base = isset($ecs_site_root) && $ecs_site_root !== '' ? rtrim(str_replace('\\', '/', $ecs_site_root), '/') : '';
	$url = ($base ? $base . '/' : '/') . 'guide/' . $slug;
	ecs_header('HTTP/1.1 301 Moved Permanently');
	ecs_header('Location: ' . $url . "\n");
	exit;
}

if(!empty($_REQUEST['act']) && $_REQUEST['act'] == 'zan')
{
	include('includes/cls_json.php');
	
	$json   = new JSON;
	$res    = array('err_msg' => '', 'result' => '', 'qty' => 1);
	$article_id = $_REQUEST['id'];
	if(empty($_SESSION['article_ip_z']))
	{
		$sql = "update ".$ecs->table('article')." set total_uses = (select total_uses+1 from (select * from".$ecs->table('article').") as x where article_id = $article_id ) where article_id = $article_id";
		
		$db->query($sql);
	}else 
	{
		$res['qty'] = 0;
	}
	$sql = "select total_uses from ".$ecs->table('article')."where article_id = $article_id";
	$total = $db->getOne($sql);
	$res['total'] = $total;
	$_SESSION['article_ip_z'] = $_SERVER["REMOTE_ADDR"];
	die($json->encode($res));
}
else if(isset($_REQUEST['act'])&&$_REQUEST['act'] == 'huifu')
{
	include('includes/cls_json.php');
	
	$json   = new JSON;
	$res    = array('err_msg' => '', 'result' => '', 'qty' => 1);
	$article_id = $_REQUEST['id'];
	$neirong = $_REQUEST['nei'];
	$parentid = $_REQUEST['parent'];
	$three_id = $_REQUEST['three_id'];
	$user_id = $_SESSION['user_id'];
	if(empty($_SESSION['user_id'])||$_SESSION['user_id'] == 0)
	{
		$res['err_msg'] = 1;
	}else 
	{
		$add_time = gmtime();
		$sql = "INSERT INTO ".$ecs->table('comment_article')."(article_id, user_id, content, parent_id,status, three_id, ".
				"add_time) ".
				"VALUES ($article_id,$user_id, '$neirong', $parentid,1, $three_id, ".
				"'$add_time')";
		$db->query($sql);
	}
	
	
	die($json->encode($res));
}

// 首页文章内窜弹出 long 2018.3.20
elseif(isset($_REQUEST['act'])&&$_REQUEST['act'] == 'art_show'){
	include('includes/cls_json.php');

	$json   = new JSON;
	$article_id = $_REQUEST['id'];

	$sql = "select * from ".$GLOBALS['ecs']->table('article')." where article_id = ".$article_id;
	$info = $GLOBALS['db']->getRow($sql);

	preg_match_all("/src=\"?(.*?)\"/", $info['content'], $match);

	if(isset($match[1])){
		foreach($match[1] as $k=>$v) {
			if ($k < 3) {
				$info['img'][$k] = $match[1][$k];
			}else{
				break;
			}
		}
	}
	else{
		$info['img']         = array();
	}
	if(isset($match[1][0])) {
		$info['img_index'] = $match[1][0];
		$info['image'] = $match[1][0];
	}

	$GLOBALS['smarty']->assign('article',        $info);

	$val = $GLOBALS['smarty']->fetch('library/articles_card.lbi');

	$res['result'] = $val;
	 die($val); // 直接返回 HTML
}
// 首页文章内窜弹出 long 2018.3.20
elseif(isset($_REQUEST['act'])&&$_REQUEST['act'] == 'editor_articles_all'){
	include('includes/cls_json.php');

	$json   = new JSON;
	$article_id = $_REQUEST['id'];

	
	// 查询文章列表
$sql = 'SELECT * 
        FROM ' . $GLOBALS['ecs']->table('article') . '
        WHERE is_open = 1 and  cat_id > 11 AND author='.$article_id.'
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
// 初始化两个数组用于全局关键词去重
$seen_keywords = array();    // 记录已出现的中文关键词
$seen_keywords_en = array(); // 记录已出现的英文关键词

// 处理每篇文章
foreach ($res as $row) {
    $article_id = $row['article_id'];
    
    // 提取图片URL
    preg_match_all("/src=\"\/?(.*?)\"/", $row['content'], $match);
    
    // 清理内容
    $con = str_replace(["\r\n", "\r", "\n", '&nbsp;'], '', strip_tags($row['content']));
    $con = trim($con);
	$author_mes = array();
    if(isset($row['author'])&&$row['author']!='')
	{
	$sql = 'SELECT * 
        FROM ' . $GLOBALS['ecs']->table('admin_user') . '
        WHERE user_id = '.$row['author'];
        
	$author_mes = $db->getRow($sql);
	}
	if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']!='zh-tw'&&isset($row['title_en']))
	{
		$row['title'] = $row['title_en'];
	}
	if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']!='zh-tw'&&isset($row['keywords_en']))
	{
		$row['keywords'] = $row['keywords_en'];
	}
    // 创建文章项
    $articleData = [
        'id' => $article_id,
		'uid' => $row['author'],
        'title' => $row['title'],
		'keywords1' => $row['keywords'],
		'keywords2' => !empty($row['keywords']) ? 
        array_map(function($kw) use ($article_id) {
            $kw = trim($kw);
            if (!empty($kw)) {
                // 查询关键词关联文章数
                $sql = "SELECT COUNT(*) FROM " . $GLOBALS['ecs']->table('article') . 
               " WHERE (title LIKE '%" . addslashes($kw) . "%'"." or title_en LIKE '%" . addslashes($kw) . "%' "." or keywords_en LIKE '%" . addslashes($kw) . "%' "." OR keywords LIKE '%" . addslashes($kw) . "%')";
        
		$count = $GLOBALS['db']->getOne($sql);
                return [
                    'keyword' => $kw,
                    'url' => ($count > 1) ? 
                        'article_cat.php?keywords=' . urlencode($kw) : 
                        build_uri('article', ['aid' => $article_id], '')
                ];
            }
            return null;
        }, explode(',', $row['keywords'])) : [],
		'name' =>$author_mes['user_name'],
		'avatar'=>$author_mes['avatar'],
        'img' => $match[1][0] ?? '',
		'image' => $match[1][0] ?? '',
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
	$articleData['keywords2'] = array_filter($articleData['keywords2']);
	// 关键词处理逻辑 ======================================
$keyword_zh = array();
$keyword_en = array();

// 处理中文关键词 (拆分成多个独立的关键词)
if (!empty($row['keywords'])) {
    $keywords = array_map('trim', explode(',', $row['keywords']));
    foreach ($keywords as $kw) {
        if (!empty($kw) && !isset($seen_keywords[$kw])) {
            $keyword_zh[] = $kw;
            $seen_keywords[$kw] = true; // 标记为已出现
        }
    }
}

// 处理英文关键词 (拆分成多个独立的关键词)
if (!empty($row['keywords_en']) && $_SESSION['lang_s'] != 'zh-tw') {
    $keywords_en = array_map('trim', explode(',', $row['keywords_en']));
    foreach ($keywords_en as $kwe) {
        if (!empty($kwe) && !isset($seen_keywords_en[$kwe])) {
            $keyword_en[] = $kwe;
            $seen_keywords_en[$kwe] = true; // 标记为已出现
        }
    }
}
if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']!='zh-tw'&&isset($keyword_en))
	{
		$articleData['keywords'] = $keyword_en; // 这是一个数组
	}
// 保存到文章数据 - 现在每个关键词都是独立的
$articleData['keywords'] = $keyword_zh; // 这是一个数组
$articleData['keywords_en'] = $keyword_en; // 这是一个数组

// 保存到全局editor_tags数组（每个关键词作为独立条目）
if (!empty($keyword_zh)) {
    foreach ($keyword_zh as $kw) {
        // 查询该关键词关联的文章数量
        $sql = "SELECT COUNT(*) FROM " . $GLOBALS['ecs']->table('article') . 
               " WHERE (title LIKE '%" . addslashes($kw) . "%'"." or title_en LIKE '%" . addslashes($kw) . "%' "." or keywords_en LIKE '%" . addslashes($kw) . "%' "." OR keywords LIKE '%" . addslashes($kw) . "%')";
        
		$count = $GLOBALS['db']->getOne($sql);
        
        $editor_tags[] = [
            'article_id' => ($count > 1) ? 'all' : $article_id, // 多个结果用'all'，单个用原ID
            'keywords' => $kw
        ];
    }
}

if (!empty($keyword_en)) {
    foreach ($keyword_en as $kwe) {
        // 查询该英文关键词关联的文章数量
        $sql = "SELECT COUNT(*) FROM " . $GLOBALS['ecs']->table('article') . 
               " WHERE (title_en LIKE '%" . addslashes($kwe) . "%' OR keywords_en LIKE '%" . addslashes($kwe) . "%')";
        $count = $GLOBALS['db']->getOne($sql);
        
        $editor_tags[] = [
            'article_id' => ($count > 1) ? 'all' : $article_id, // 多个结果用'all'，单个用原ID
            'keywords' => $kwe
        ];
    }
}
// ====================================================
    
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
	
	$GLOBALS['smarty']->assign('articles', $articles_arr);

//$GLOBALS['smarty']->assign('editors', $articles_arr);

//$GLOBALS['smarty']->assign('editor_tags', $editor_tags);
	$val = $GLOBALS['smarty']->fetch('library/articles_editors_waterfall_park.lbi');
	 die($val); // 直接返回 HTML
}


// 首页文章内窜弹出 long 2018.3.20
elseif(isset($_REQUEST['act'])&&$_REQUEST['act'] == 'art_user_show'){
	include('includes/cls_json.php');

	$json   = new JSON;
	$article_id = $_REQUEST['id'];

	$sql = 'SELECT * 
        FROM ' . $GLOBALS['ecs']->table('admin_user') . '
        WHERE user_id = '.$article_id;
        
	$author_mes = $db->getRow($sql);
	//$res['result'] = $author_mes['introduction'];
	 die($author_mes['introduction']); // 直接返回 HTML
}
/*------------------------------------------------------ */
//-- PROCESSOR
/*------------------------------------------------------ */

// 安全获取地区和语言参数，并设置默认值
$area_rate_id = isset($_SESSION['area_rate_id']) ? $_SESSION['area_rate_id'] : '1'; // 默认地区ID
$lang_s = isset($_SESSION['lang_s']) ? $_SESSION['lang_s'] : 'zh-tw'; // 默认语言

// 生成包含商品ID、地区、语言和系统语言的缓存ID
$cache_id = sprintf('%X', crc32($_REQUEST['id'] . '-' . $_CFG['lang'] . '-' . $area_rate_id . '-' . $lang_s));

if (!$smarty->is_cached('article.dwt', $cache_id))
{
	
    /* 文章详情 */
    $article = get_article_info($article_id,$_SESSION['lang_s']);
	$article['brief'] = $article['keywords'];
	if(isset($article['brief'])&&$article['brief']!='')
	{}else
	{
			$article['brief'] = 'QUNMARA 編輯部';
	}
	if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']!='zh-tw'&&isset($article['keywords_en']))
				{
					$article['keywords'] = $article['keywords_en'];
				}
	if (isset($article['keywords']) && $article['keywords'] != '') {
    // 将关键词按逗号分割成数组
    $keywords_array = explode(",", $article['keywords']);
    // 过滤空值并去除前后空格
    $keywords_array = array_map('trim', $keywords_array);
    $keywords_array = array_filter($keywords_array);
    
    // 处理每个关键词
    $processed_keywords = array();
    foreach ($keywords_array as $kw) {
        // 查询该关键词在文章中的出现次数
        $sql = "SELECT COUNT(*) FROM " . $GLOBALS['ecs']->table('article') . 
               " WHERE (title LIKE '%" . addslashes($kw) . "%' OR keywords LIKE '%" . addslashes($kw) . "%')";
        $count = $GLOBALS['db']->getOne($sql);
        
        // 根据查询结果设置ID
        $processed_keywords[] = array(
            'keyword' => $kw,
            'link_id' => ($count > 1) ? 'all' : $article['article_id']
        );
    }
    
    // 保存处理后的关键词数组
    $article['keywords'] = $processed_keywords;
}
		
		
	$article['content'] = decodeEmoji($article['content']);
	if(isset($article['content_en'])&&$article['content_en']!='')
	{
		$article['content_en'] = decodeEmoji($article['content_en']);
	}else
	{
		$article['content_en'] = $article['content_en'];
	}
	$article['editor_html'] = $article['content'];
	$article['is_square_collage'] = areAllImagesSquare($article['content']);
	
if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']!='zh-tw'&&isset($article['content_en']))
				{
					$article['content'] = $article['content_en'];
				}
	if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']!='zh-tw'&&isset($article['title_en']))
				{
					$article['title'] = $article['title_en'];
				}
	
	extractImagesFromContent($article);
	extractFirstImage($article);
	if($article['is_square_collage'])
	{
	// 过滤特定格式图片
$article['content'] = preg_replace(
    '/<picture>\s*<source[^>]+\>\s*<img[^>]+\>\s*<\/picture>/is',
    '',
    $article['content']
);

// 过滤普通图片标签111111111111
$article['content'] = preg_replace('/<img[^>]+\>/i', '', $article['content']);
$article['content'] = filterEmptyParagraphs($article['content']);
	}
	// 创建新的数据结构
$collageData = [];
foreach ($article['images'] as $index => $img) {
    $collageData[] = [
        'image' => $img,
        'caption' => $article['image_captions'][$index] ?? '',
        'iteration' => $index + 1
    ];
}

// 传递给模板
$smarty->assign('collageData', $collageData);
    if (empty($article))
    {
        ecs_header("Location: ./\n");
        exit;
    }

    if (!empty($article['link']) && $article['link'] != 'http://' && $article['link'] != 'https://')
    {
        ecs_header("location:$article[link]\n");
        exit;
    }
    $sql = 'SELECT * FROM ' . $ecs->table("ad") . " WHERE position_id = 5 and enabled=1 and ".gmtime()." >= start_time and ".gmtime()." <= end_time and rate_areaid like '%".$_SESSION['area_rate_id']."%' order by end_time desc  ";
    
    $ad_hd_ban = $db->getRow($sql);
    
    if($ad_hd_ban)
    {
    	$ad_hd_ban['ad_link'] = "affiche.php?ad_id=".$ad_hd_ban['ad_id']."&amp;uri=" .urlencode($ad_hd_ban["ad_link"]);
    	$ad_hd_ban['ad_code'] = DATA_DIR . "/afficheimg/".$ad_hd_ban['ad_code'];
    }
    $smarty->assign('ad_hd_ban', $ad_hd_ban);
    $smarty->assign('articles_index',  get_cat_articles(14));       // 新手必看文章列表
    $cat_id = $db->getOne("SELECT cat_id FROM " . $ecs->table('article') . " WHERE article_id = '".$article_id."' ");
    $art_cat = article_categories_tree($cat_id);
	if(isset($art_cat[$cat_id]))
    $smarty->assign('article_info',   $art_cat[$cat_id]);
    $art_pare=get_article_parent_cats($cat_id);
    $c_id = intval($art_pare[count($art_pare)-1]['cat_id']);
    $thmes_type = false;
    

   /* if($c_id == 16 || $c_id == 17){
    	$ar_cat = article_categories_tree($c_id);
        $smarty->assign('articles_list',   $ar_cat[$c_id]); //文章左分类
        $thmes_type = true;
    }else{}*/
	
        $smarty->assign('articles_list',  get_cat_articles(2,1,20,'',$_SESSION['lang_s']));//同级文章列表
    
    $ar_cat = article_categories_tree(16);
    $smarty->assign('art_cat_left',   $ar_cat[16]); //文章左分类
    $smarty->assign('article_categories',   article_categories_tree($article_id)); //文章分类树
    
    $smarty->assign('categories',       get_categories_tree());  // 分类树
    //$smarty->assign('helps',            get_shop_help()); // 网店帮助
   // $smarty->assign('top_goods',        get_top10());    // 销售排行
   // $smarty->assign('best_goods',       get_recommend_goods('best'));       // 推荐商品
   // $smarty->assign('new_goods',        get_recommend_goods('new'));        // 最新商品
   // $smarty->assign('hot_goods',        get_recommend_goods('hot'));        // 热点文章
   // $smarty->assign('promotion_goods',  get_promote_goods());    // 特价商品
  //$smarty->assign('brand_is_enabled_list',  get_brands_is_enabled());
    //$smarty->assign('related_goods',    article_related_goods($_REQUEST['id']));  // 特价商品
    //$smarty->assign('id',               $article_id);
    //$smarty->assign('username',         $_SESSION['user_name']);
   // $smarty->assign('email',            $_SESSION['email']);
   // $smarty->assign('type',            '1');
   // $smarty->assign('promotion_info', get_promotion_info());
    
    /* 验证码相关设置 */
    if ((intval($_CFG['captcha']) & CAPTCHA_COMMENT) && gd_version() > 0)
    {
        $smarty->assign('enabled_captcha', 1);
        $smarty->assign('rand',            mt_rand());
    }
    if($_REQUEST['id'] == 5)//会员等级。VIP设置。
    {
    	$sql = "SELECT * FROM ".$ecs->table('user_rank')." WHERE show_price=1";
    	$use_rank = $db->getAll($sql);
    	foreach ($use_rank as $key=>$value)
    	{
    		$use_rank[$key]['discount'] = $use_rank[$key]['discount']/10;
    	}
    	$smarty->assign('article_use',      $use_rank);
    	
    }elseif($_REQUEST['id'] == 1)//该地区下的店铺信息列表
    {
    	$sql = "SELECT a.*,b.* FROM ".$ecs->table('area')." as a ,".$ecs->table('area_exchange_rate')." as b WHERE a.areaid!=0 and a.AreaExchangeRateId=".$_SESSION['area_rate_id']." AND a.AreaExchangeRateId=b.area_exchange_rate_id AND b.enabled=1 and a.state=1 ";
    	$area_list = $db->getAll($sql);
    	
    	$smarty->assign('article_area',      $area_list);
    }elseif($_REQUEST['id'] == 2)//所有店铺信息列表
    {
    	$sql = "SELECT a.*,b.* FROM ".$ecs->table('area')." as a ,".$ecs->table('area_exchange_rate')." as b WHERE a.areaid!=0  AND a.AreaExchangeRateId=b.area_exchange_rate_id AND b.enabled=1 and a.state=1 ";
    	$area_list = $db->getAll($sql);
    	$smarty->assign('article_area',      $area_list);
    }
	$sql = "SELECT user_name FROM ".$ecs->table('admin_user')." WHERE user_id='".$article['author']."'";
	$authors = $db->getOne($sql);
	
	$article['author'] = $authors;
	
	$keywords = htmlspecialchars($article['keywords']);
	
    $smarty->assign('article',      $article);
    $smarty->assign('keywords',     htmlspecialchars($article['keywords']));
    $smarty->assign('description', htmlspecialchars($article['description']));

    $catlist = array();
    foreach(get_article_parent_cats($article['cat_id']) as $k=>$v)
    {
        $catlist[] = $v['cat_id'];
    }

    if (function_exists('get_article_slug')) { $smarty->assign('canonical_path', 'guide/' . get_article_slug($article_id)); }
    assign_template('a', $catlist);

   
	$position = assign_ur_here_new($article['cat_id'], $article['title'],1,$_SESSION['lang_s']);
	
    $smarty->assign('page_title',   $position['title']);    // 页面标题
    $smarty->assign('ur_here',      $position['ur_here']);  // 当前位置
    $smarty->assign('comment_type', 1);

    /* 相关商品 */
    $sql = "SELECT a.goods_id, g.goods_name " .
            "FROM " . $ecs->table('goods_article') . " AS a, " . $ecs->table('goods') . " AS g " .
            "WHERE a.goods_id = g.goods_id " .
            "AND a.article_id = '$_REQUEST[id]' ";
    $smarty->assign('goods_list', $db->getAll($sql));

    /* 上一篇下一篇文章 */
    $next_article = $db->getRow("SELECT article_id, title,title_en FROM " .$ecs->table('article'). " WHERE article_id > $article_id AND cat_id=$article[cat_id] AND is_open=1 LIMIT 1");
    if (!empty($next_article))
    {
		if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']!='zh-tw'&&isset($next_article['title_en']))
				{
					$next_article['title']= $next_article['title_en'];
				}
        $next_article['url'] = build_uri('article', array('aid'=>$next_article['article_id']), $next_article['title']);
        $smarty->assign('next_article', $next_article);
    }

    $prev_aid = $db->getOne("SELECT max(article_id) FROM " . $ecs->table('article') . " WHERE article_id < $article_id AND cat_id=$article[cat_id] AND is_open=1");
    if (!empty($prev_aid))
    {
        $prev_article = $db->getRow("SELECT article_id, title,title_en FROM " .$ecs->table('article'). " WHERE article_id = $prev_aid");
        if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']!='zh-tw'&&isset($prev_article['title_en']))
				{
					$prev_article['title'] = $prev_article['title_en'];
				}
		$prev_article['url'] = build_uri('article', array('aid'=>$prev_article['article_id']), $prev_article['title']);
        $smarty->assign('prev_article', $prev_article);
    }

    assign_dynamic('article');
}
if($_REQUEST['id'] == 10)//所有店铺信息列表
{
	
	include_once(ROOT_PATH . 'includes/lib_transaction.php');
	include_once(ROOT_PATH . 'languages/' .$_CFG['lang']. '/shopping_flow.php');
	$smarty->assign('lang',  $_LANG);
	/* 取得国家列表、商店所在国家、商店所在国家的省列表 */
	$smarty->assign('country_list',       get_regions());
	$smarty->assign('shop_province_list', get_regions(1, $_CFG['shop_country']));
	
	/* 获得用户所有的收货人信息 */
	$consignee_list = get_consignee_list($_SESSION['user_id']);
	
	if (count($consignee_list) < 5 && $_SESSION['user_id'] > 0)
	{
		/* 如果用户收货人信息的总数小于5 则增加一个新的收货人信息 */
		$consignee_list[] = array('country' => $_CFG['shop_country'], 'email' => isset($_SESSION['email']) ? $_SESSION['email'] : '');
	}
	
	$smarty->assign('consignee_list', $consignee_list);
	
	//取得国家列表，如果有收货人列表，取得省市区列表
	foreach ($consignee_list AS $region_id => $consignee)
	{
		$consignee['country']  = isset($consignee['country'])  ? intval($consignee['country'])  : 0;
		$consignee['province'] = isset($consignee['province']) ? intval($consignee['province']) : 0;
		$consignee['city']     = isset($consignee['city'])     ? intval($consignee['city'])     : 0;
	
		$province_list[$region_id] = get_regions(1, $consignee['country']);
		$city_list[$region_id]     = get_regions(2, $consignee['province']);
		$district_list[$region_id] = get_regions(3, $consignee['city']);
	}
	
	/* 获取默认收货ID */
	$address_id  = $db->getOne("SELECT address_id FROM " .$ecs->table('users'). " WHERE user_id='$user_id'");
	
	//赋值于模板
	$smarty->assign('real_goods_count', 1);
	$smarty->assign('shop_country',     $_CFG['shop_country']);
	$smarty->assign('shop_province',    get_regions(1, $_CFG['shop_country']));
	$smarty->assign('province_list',    $province_list);
	$smarty->assign('address',          $address_id);
	$smarty->assign('city_list',        $city_list);
	$smarty->assign('district_list',    $district_list);
	$smarty->assign('currency_format',  $_CFG['currency_format']);
	$smarty->assign('integral_scale',   $_CFG['integral_scale']);
	$smarty->assign('name_of_region',   array($_CFG['name_of_region_1'], $_CFG['name_of_region_2'], $_CFG['name_of_region_3'], $_CFG['name_of_region_4']));
	if($_REQUEST['tj'] == 1)
	{
		
		//获取填写内容发送邮件
		$country = $db->getOne("SELECT region_name FROM ".$ecs->table('region')." WHERE region_id=".$_POST['country']);
		$province = $db->getOne("SELECT region_name FROM ".$ecs->table('region')." WHERE region_id=".$_POST['province']);
		$city = $db->getOne("SELECT region_name FROM ".$ecs->table('region')." WHERE region_id=".$_POST['city']);
		if($_POST['district'])
		{
			$district = $db->getOne("SELECT region_name FROM ".$ecs->table('region')." WHERE region_id=".$_POST['district']);
		}
		$qymc = $_POST['qymc'];
		$fzrm = $_POST['fzrm'];
		$email = $_POST['email'];
		$tel = $_POST['tel'];
		$content = $_POST['content'];
		$string = '国家：'.$country." ".$province." ".$city." ".$district." \r\n "."企業名稱:".$qymc." \r\n "."負責人姓名:".$fzrm." \r\n "."電郵:".$email." \r\n "."個人聯絡電話:".$tel." \r\n ".$content;
		send_mail('管理员','organicmacau@gmail.com','合作申请',$string,0,0);
		//获取填写内容发送邮件
		show_message('申請成功','申請成功', 'article.php?id=57');
	}
	
	$smarty->display('article_sq.dwt', $cache_id);
}
elseif(isset($article['cat_id'])&&$article['cat_id'] == 15)
{
	$sql = " SELECT a.*,g.goods_name,g.goods_img,p.price FROM ".$ecs->table('goods_article')." as a, ".$ecs->table('goods')." as g,".$ecs->table('price_area')." as p WHERE a.goods_id=p.goods_id and p.price_type='shop_price' and p.areaid=0 and g.goods_id=a.goods_id and  a.article_id=".$_REQUEST['id']." and p.areaid_rate=".$_SESSION['area_rate_id'];
	$goods = $db->getRow($sql);
	$goods['price'] = price_format($goods['price']);
	$smarty->assign('pictures',            get_goods_gallery($goods['goods_id']));   
	$smarty->assign('goods',   $goods);
	$sql = " SELECT goods_attr FROM ".$ecs->table('products')." WHERE product_sn='".$goods['product_sn']."' AND areaid=0 ";
	$attr = $db->getOne($sql);
	if(!empty($attr))
	{
		$attr = str_replace('|',',',$attr);
		$sql = " SELECT ga.*,a.attr_name FROM ".$ecs->table('goods_attr')." as ga, ".$ecs->table('attribute')." as a WHERE ga.goods_attr_id in(".$attr.") and ga.attr_id=a.attr_id ";
		$goods_attrlist = $db->getAll($sql);
		//var_dump($goods_attrlist);
		$smarty->assign('goods_list',   $goods_attrlist);
	}
	if(empty($_SESSION['article_ip']))
	{
		$sql = "update ".$ecs->table('article')." set total_browse = (select total_browse+1 from (select * from".$ecs->table('article').") as x where article_id = $article_id ) where article_id = $article_id";
		$db->query($sql);
	}
	$sql = " SELECT c.*,u.user_name FROM ".$ecs->table('comment_article')." as c,".$ecs->table('users')." as u WHERE c.user_id=u.user_id and   c.article_id=".$article_id;
	$comment_list = $db->getAll($sql);
	
	$comment_listall = array();
	foreach ($comment_list as $key=>$value)
	{
		$value['add_time'] = local_date($GLOBALS['_CFG']['time_format'], $value['add_time']);
		if($value['parent_id'] == 0)//一级回复
		{
			$comment_listall[$value['id']] = $value;
		}elseif($value['parent_id']>0)//二级回复
		{
			
			$value['parent_name'] = $db->getOne("SELECT user_name FROM ".$ecs->table('users')." WHERE user_id=".$value['parent_id']);
			$comment_listall[$value['three_id']]['er_ji'][] = $value;
		}else //三级回复
		{
			
		}
	}
	
	$smarty->assign('comment_listall',$comment_listall);
	$smarty->assign('count_comment',count($comment_list));
	$_SESSION['article_ip'] = $_SERVER["REMOTE_ADDR"];
	
	$smarty->display('article_report.dwt', $cache_id);
}
else 
{
    if(isset($article['cat_id'])&&$article['cat_id']<11){
		
        $smarty->display('article_system.dwt', $cache_id);
    }else{
		
		// 收集所有文章ID

$sql = 'SELECT * 
        FROM ' . $GLOBALS['ecs']->table('article') . '
        WHERE is_open = 1 AND article_id = '.$article_id.'
        ORDER BY add_time DESC 
        LIMIT 0, 24';
        
$res = $db->getAll($sql);
// 批量查询所有文章的商品关联数据（性能优化）
if (!empty($article_id)) {
	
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
            WHERE ga.article_id = ".$article_id."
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
// 初始化两个数组用于全局关键词去重
$seen_keywords = array();    // 记录已出现的中文关键词
$seen_keywords_en = array(); // 记录已出现的英文关键词

// 处理每篇文章
foreach ($res as $row) {
    $article_id = $row['article_id'];
    
    // 提取图片URL
    preg_match_all("/src=\"\/?(.*?)\"/", $row['content'], $match);
    
    // 清理内容
    $con = str_replace(["\r\n", "\r", "\n", '&nbsp;'], '', strip_tags($row['content']));
    $con = trim($con);
	$author_mes = array();
    if(isset($row['author'])&&$row['author']!='')
	{
	$sql = 'SELECT * 
        FROM ' . $GLOBALS['ecs']->table('admin_user') . '
        WHERE user_id = '."'".$row['author']."'";
        
	$author_mes = $db->getRow($sql);
	}
	if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']!='zh-tw'&&isset($row['title_en']))
	{
		$row['title'] = $row['title_en'];
	}
	if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']!='zh-tw'&&isset($row['keywords_en']))
	{
		$row['keywords'] = '';
	}
    // 创建文章项
    $articleData = [
        'id' => $article_id,
		'uid' => $row['author'],
        'title' => $row['title'],
		'name' =>$author_mes['user_name'],
		'keywords1' =>$row['keywords'],
		'keywords2' => !empty($row['keywords']) ? 
                  array_filter(array_map('trim', explode(',', $row['keywords']))) : 
                  array(),
		'avatar'=>$author_mes['avatar'],
        'img' => $match[1][0] ?? '',
		'image' => $match[1][0] ?? '',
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
	
	// 关键词处理逻辑 ======================================
$keyword_zh = array();
$keyword_en = array();

// 处理中文关键词 (拆分成多个独立的关键词)
if (!empty($row['keywords'])) {
    $keywords = array_map('trim', explode(',', $row['keywords']));
    foreach ($keywords as $kw) {
        if (!empty($kw) && !isset($seen_keywords[$kw])) {
            $keyword_zh[] = $kw;
            $seen_keywords[$kw] = true; // 标记为已出现
        }
    }
}

// 处理英文关键词 (拆分成多个独立的关键词)
if (!empty($row['keywords_en']) && $_SESSION['lang_s'] != 'zh-tw') {
    $keywords_en = array_map('trim', explode(',', $row['keywords_en']));
    foreach ($keywords_en as $kwe) {
        if (!empty($kwe) && !isset($seen_keywords_en[$kwe])) {
            $keyword_en[] = $kwe;
            $seen_keywords_en[$kwe] = true; // 标记为已出现
        }
    }
}
if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']!='zh-tw'&&isset($keyword_en))
	{
		$articleData['keywords'] = $keyword_en; // 这是一个数组
	}
// 保存到文章数据 - 现在每个关键词都是独立的
$articleData['keywords'] = $keyword_zh; // 这是一个数组
$articleData['keywords_en'] = $keyword_en; // 这是一个数组

// 保存到全局editor_tags数组（每个关键词作为独立条目）
if (!empty($keyword_zh)) {
    foreach ($keyword_zh as $kw) {
        // 查询该关键词关联的文章数量
        $sql = "SELECT COUNT(*) FROM " . $GLOBALS['ecs']->table('article') . 
               " WHERE (title LIKE '%" . addslashes($kw) . "%'"." or title_en LIKE '%" . addslashes($kw) . "%' "." or keywords_en LIKE '%" . addslashes($kw) . "%' "." OR keywords LIKE '%" . addslashes($kw) . "%')";
        
		$count = $GLOBALS['db']->getOne($sql);
        
        $editor_tags[] = [
            'article_id' => ($count > 1) ? 'all' : $article_id, // 多个结果用'all'，单个用原ID
            'url' => build_uri('article', ['aid' => $article_id], ''),
			'keywords' => $kw
        ];
    }
}

if (!empty($keyword_en)) {
    foreach ($keyword_en as $kwe) {
        // 查询该英文关键词关联的文章数量
        $sql = "SELECT COUNT(*) FROM " . $GLOBALS['ecs']->table('article') . 
               " WHERE (title_en LIKE '%" . addslashes($kwe) . "%' OR keywords_en LIKE '%" . addslashes($kwe) . "%')";
        $count = $GLOBALS['db']->getOne($sql);
        
        $editor_tags[] = [
            'article_id' => ($count > 1) ? 'all' : $article_id, // 多个结果用'all'，单个用原ID
            'url' => build_uri('article', ['aid' => $article_id], ''),
			'keywords' => $kwe
        ];
    }
}
// ====================================================
    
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
            $properties = get_goods_properties($goods['goods_id']);  // 获得商品的规格和属性
			
			$goods_data['properties']       = $properties['pro']; // 商品属性
		
			$goods_data['specification']    = $properties['spe']; // 商品规格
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
// 查询一级评论（parent_id=0）
$sql = "SELECT c.comment_id, c.article_id, c.user_id, c.content, 
               c.add_time, c.parent_id, u.user_name 
        FROM " . $ecs->table('comment_article') . " AS c
        INNER JOIN " . $ecs->table('users') . " AS u 
          ON c.user_id = u.user_id
        WHERE c.status = 1 
          AND c.parent_id = 0 
          AND c.article_id = " . $article_id;

$comment_list = $db->getAll($sql);

$result = [];

foreach ($comment_list as $key => $value) {
    // 格式化一级评论时间
    $value['add_time'] = local_date($GLOBALS['_CFG']['time_format'], $value['add_time']);
    
    // 初始化二级评论容器
    $value['er_ji'] = [];
    
    // 查询二级评论（关联管理员表 ecs_admin_user）
    $child_sql = "SELECT c.comment_id, c.article_id, c.user_id, c.content, 
                         c.add_time, c.parent_id, a.user_name 
                  FROM " . $ecs->table('comment_article') . " AS c
                  INNER JOIN " . $ecs->table('admin_user') . " AS a 
                    ON c.user_id = a.user_id  
                  WHERE c.status = 1 
                    AND c.parent_id = " . $value['comment_id'] . "
                    AND c.article_id = " . $article_id;
    
    $child_comments = $db->getAll($child_sql);
    
    // 处理二级评论
    foreach ($child_comments as $child) {
        $child['add_time'] = local_date($GLOBALS['_CFG']['time_format'], $child['add_time']);
        $child['parent_name'] = $value['user_name']; // 二级评论回复的是一级评论用户
        $value['er_ji'][] = $child;
    }
    
    $result[] = $value;
}

$art_cat = article_categories_tree_new(0);
foreach($art_cat as $key=>$value)
{
	if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']!='zh-tw'&&isset($value['name_en']))
				{
					$art_cat[$key]['name'] = $value['name_en'];
				}
}
$smarty->assign('editor_categories',   $art_cat); //文章分类树
	$smarty->assign('comment_listall',$result);
$smarty->assign('articles_name', $articles_arr[0]['name']);
// 分配变量到模板

$smarty->assign('articles', $articles_arr);

$smarty->assign('editors', $articles_arr);

$smarty->assign('editor_tags', $editor_tags);

        $smarty->display('articles_detail.dwt', $cache_id);
    }
}
/*------------------------------------------------------ */
//-- PRIVATE FUNCTION
/*------------------------------------------------------ */

/**
 * 获得指定的文章的详细信息
 *
 * @access  private
 * @param   integer     $article_id
 * @return  array
 */
function get_article_info($article_id, $lang_s = 'zh-tw') {
    $sql = "SELECT a.*, IFNULL(AVG(r.comment_rank), 0) AS comment_rank ".
           "FROM " .$GLOBALS['ecs']->table('article'). " AS a ".
           "LEFT JOIN " .$GLOBALS['ecs']->table('comment'). " AS r ON r.id_value = a.article_id AND comment_type = 1 ".
           "WHERE a.is_open = 1 AND a.article_id = '$article_id' GROUP BY a.article_id";
    $row = $GLOBALS['db']->getRow($sql);

    if ($row !== false) {
        $row['comment_rank'] = ceil($row['comment_rank']);
        $row['add_time'] = local_date($GLOBALS['_CFG']['date_format'], $row['add_time']);
        
        if ($lang_s != 'zh-tw' && isset($row['content_en'])) {
            $row['content'] = $row['content_en'];
        }

        if (empty($row['author']) || $row['author'] == '_SHOPHELP') {
            $row['author'] = $GLOBALS['_CFG']['shop_name'];
        }

        // 新增：查询关联商品
        $related_goods_sql = "SELECT g.goods_id , g.goods_name,g.goods_name_en , g.goods_thumb  ".
                             "FROM " .$GLOBALS['ecs']->table('goods_article'). " AS ga ".
                             "LEFT JOIN " .$GLOBALS['ecs']->table('goods'). " AS g ON g.goods_id = ga.goods_id ".
                             "WHERE ga.article_id = '$article_id' AND g.is_on_sale = 1 AND g.is_delete = 0 ".
                             "ORDER BY g.sort_order, g.add_time DESC LIMIT 6"; // 限制6个商品
        //$row['related_goods'] = $GLOBALS['db']->getAll($related_goods_sql);
		$related_goods = $GLOBALS['db']->getAll($related_goods_sql);
		foreach($related_goods as $key=>$value)
		{
			$properties = get_goods_properties($value['goods_id'],$lang_s);  // 获得商品的规格和属性
			if ($lang_s != 'zh-tw' && isset($value['goods_name_en'])) {
            $related_goods[$key]['goods_name'] = $value['goods_name_en'];
			}
			$related_goods[$key]['properties']       = $properties['pro']; // 商品属性
		
			$related_goods[$key]['specification']    = $properties['spe']; // 商品规格
			
			$min_price = get_goods_price_small($value['goods_id']);
			$related_goods[$key]['min_price'] = $min_price;
			if($min_price>0)
			{
				if($dl_pd==1&&$dl_goods==1)
				{
					$related_goods[$key]['promote_price'] = 'HKD $ '.$min_price;
				}else 
				{
					$related_goods[$key]['promote_price'] = price_format($min_price);
				}
			}
			$shop_price_rate = get_price_area($value['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']);//取地区价格
			$related_goods[$key]['shop_price']   = price_format($shop_price_rate);
			//$related_goods[$key]['']
			// 获取主图（保留原始格式）
			$main_img = $value['goods_thumb'];
			
			// 获取相册图 - 只提取图片URL字符串
			$gallery = $GLOBALS['db']->getAll("
				SELECT img_url 
				FROM " . $GLOBALS['ecs']->table('goods_gallery') . " 
				WHERE goods_id = '{$value['goods_id']}' 
				ORDER BY img_id
			");
			
			// 提取纯URL字符串（不是数组）
			$gallery_urls = array_map(function($item) {
				return $item['img_url'];
			}, $gallery);
			
			// 赋值到商品数据（保留原始格式）
			$related_goods[$key]['gallery'] = $gallery_urls;  // 纯URL数组
			$related_goods[$key]['pictures_total'] = 1 + count($gallery_urls);  // 主图+相册总数
		}
		$row['related_goods'] = $related_goods;
    }

    return $row;
}

/**
 * 获得文章关联的商品
 *
 * @access  public
 * @param   integer $id
 * @return  array
 */
function article_related_goods($id)
{
    $sql = 'SELECT g.goods_id, g.goods_name, g.goods_thumb, g.goods_img, g.shop_price AS org_price, ' .
                "IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS shop_price, ".
                'g.market_price, g.promote_price, g.promote_start_date, g.promote_end_date ' .
            'FROM ' . $GLOBALS['ecs']->table('goods_article') . ' ga ' .
            'LEFT JOIN ' . $GLOBALS['ecs']->table('goods') . ' AS g ON g.goods_id = ga.goods_id ' .
            "LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
                    "ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' ".
            "WHERE ga.article_id = '$id' AND g.is_on_sale = 1 AND g.is_alone_sale = 1 AND g.is_delete = 0";
    $res = $GLOBALS['db']->query($sql);

    $arr = array();
    while ($row = $GLOBALS['db']->fetchRow($res))
    {
        $arr[$row['goods_id']]['goods_id']      = $row['goods_id'];
        $arr[$row['goods_id']]['goods_name']    = $row['goods_name'];
        $arr[$row['goods_id']]['short_name']   = $GLOBALS['_CFG']['goods_name_length'] > 0 ?
            sub_str($row['goods_name'], $GLOBALS['_CFG']['goods_name_length']) : $row['goods_name'];
        $arr[$row['goods_id']]['goods_thumb']   = get_image_path($row['goods_id'], $row['goods_thumb'], true);
        $arr[$row['goods_id']]['goods_img']     = get_image_path($row['goods_id'], $row['goods_img']);
        $arr[$row['goods_id']]['market_price']  = price_format($row['market_price']);
        $arr[$row['goods_id']]['shop_price']    = price_format($row['shop_price']);
        $arr[$row['goods_id']]['url']           = build_uri('goods', array('gid' => $row['goods_id']), $row['goods_name']);

        if ($row['promote_price'] > 0)
        {
            $arr[$row['goods_id']]['promote_price'] = bargain_price($row['promote_price'], $row['promote_start_date'], $row['promote_end_date']);
            $arr[$row['goods_id']]['formated_promote_price'] = price_format($arr[$row['goods_id']]['promote_price']);
        }
        else
        {
            $arr[$row['goods_id']]['promote_price'] = 0;
        }
    }

    return $arr;
}
/**
 * 转义emoji方法
 * 
 * @param string $input 输入字符串
 * @return string 编码后的字符串
 */
function encodeEmoji(string $input): string
{
    // 使用正则匹配所有4字节字符（包括emoji）
    return preg_replace_callback(
        '/[\x{1F600}-\x{1F64F}\x{1F300}-\x{1F5FF}\x{1F680}-\x{1F6FF}\x{2600}-\x{26FF}\x{2700}-\x{27BF}]/u',
        function ($match) {
            return urlencode($match[0]);
        },
        $input
    );
}

/**
 * 反转义emoji方法
 * 
 * @param string $input 编码后的字符串
 * @return string 解码后的字符串
 */
function decodeEmoji(string $input): string
{
	// 处理空值的情况
    if ($input === null || $input === '') {
        return '';
    }
    // 解码URL编码字符并替换回emoji
    return preg_replace_callback(
        '/%..%..|%../', 
        function ($match) {
            return urldecode($match[0]);
        },
        $input
    );
}

function areAllImagesSquare($content) {
    // 1. 提取所有图片路径
    preg_match_all('/<img[^>]+src="([^">]+)"/i', $content, $matches);
    $imgPaths = $matches[1] ?? [];
    $totalImages = count($imgPaths);
    
    // 2. 检查图片数量
    if ($totalImages < 2 || $totalImages > 15) {
        return false;
    }

    $validImages = 0;
    
    foreach ($imgPaths as $imgPath) {
        // 3. 获取图片原始尺寸
        try {
            // 处理相对路径
            if (strpos($imgPath, 'http') !== 0) {
                $basePath = $_SERVER['DOCUMENT_ROOT'];
                $imgPath = $basePath . parse_url($imgPath, PHP_URL_PATH);
            }
            
            // 获取图片尺寸
            $size = @getimagesize($imgPath);
            if (!$size) continue;
            
            $width = $size[0];
            $height = $size[1];
            
            // 4. 计算宽高比
            $ratio = $width / $height;
            
            // 5. 检查宽高比是否在 0.9~1.1 之间
            if ($ratio < 0.9 || $ratio > 1.1) {
                return false;
            }
            
            $validImages++;
            
        } catch (Exception $e) {
            // 跳过无效图片
            continue;
        }
    }
    
    // 6. 验证有效图片数量
    return ($validImages >= 2) && ($validImages <= 15);
}

function extractImagesFromContent(&$article) {
    if (empty($article['content'])) {
        $article['images'] = [];
        $article['image_captions'] = [];
        return;
    }

    $dom = new DOMDocument();
    libxml_use_internal_errors(true);
    $dom->loadHTML(mb_convert_encoding($article['content'], 'HTML-ENTITIES', 'UTF-8'));
    libxml_clear_errors();

    $images = [];
    $captions = [];
    $imgTags = $dom->getElementsByTagName('img');
    
    // 存储所有图片节点
    $imageNodes = [];
    foreach ($imgTags as $img) {
        $imageNodes[] = $img;
    }
    
    foreach ($imageNodes as $index => $img) {
        $src = $img->getAttribute('src');
        if (empty($src)) continue;
        
        // 获取原始路径（可选是否去除查询参数）
        $originalPath = $src;                     // 包含完整原始路径（含参数）
        $cleanOriginalPath = strtok($src, '?#');  // 去除查询参数的原始路径
        
        // 专属描述逻辑保持不变
        $isLastImage = ($index === count($imageNodes) - 1);
        $caption = extractExclusiveCaption($img, $isLastImage);
        
        // 使用原始路径替代新构造的路径
        $images[] = $cleanOriginalPath;  // 或 $originalPath 保留完整URL
        $captions[] = $caption;
    }
    
    $article['images'] = array_values($images);
    $article['image_captions'] = array_values($captions);
} 

function extractExclusiveCaption(DOMElement $imgElement, $isLastImage) {
    // 优先处理 <figure> 结构
    $parent = $imgElement->parentNode;
    if ($parent && $parent->nodeName === 'figure') {
        foreach ($parent->childNodes as $child) {
            if ($child->nodeName === 'figcaption') {
                return cleanCaptionText($child->textContent);
            }
        }
    }
    
    // 获取图片的实际容器（可能是 <picture> 或直接是 <img>）
    $container = $imgElement;
    if ($parent && $parent->nodeName === 'picture') {
        $container = $parent;
    }
    
    // 只处理容器后的直接兄弟文本节点
    $caption = '';
    $nextSibling = $container->nextSibling;
    
    // 如果是文本节点且非空，直接使用
    if ($nextSibling && $nextSibling->nodeType === XML_TEXT_NODE) {
        $text = trim($nextSibling->textContent);
        $cleanText = cleanCaptionText($text);
        
        // 只有最后一个图片才能获取共享文本
        if ($isLastImage && !empty($cleanText)) {
            $caption = $cleanText;
        }
    }
    
    return $caption;
}

function cleanCaptionText($text) {
    $text = str_replace('&nbsp;', ' ', $text);
    $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $text = preg_replace('/\s+/', ' ', $text);
    $text = trim($text);
    $text = preg_replace('/^[^a-zA-Z0-9]+|[^a-zA-Z0-9]+$/', '', $text);
    return $text;
}
   function extractFirstImage(&$article) {
       if (empty($article['content'])) {
           $article['og_image'] = ''; // 无内容时置空
           return;
       }
       
       $dom = new DOMDocument();
       libxml_use_internal_errors(true); // 忽略HTML语法错误
       $dom->loadHTML(mb_convert_encoding(decodeEmoji($article['content']), 'HTML-ENTITIES', 'UTF-8'));
       libxml_clear_errors();
       
       $imgTags = $dom->getElementsByTagName('img');
       if ($imgTags->length > 0) {
           $firstImg = $imgTags->item(0);
           $src = $firstImg->getAttribute('src');
           $article['og_image'] = $src ?: ''; // 赋值首图URL
       } else {
           $article['og_image'] = ''; // 无图片时置空
       }
   }
   /**
 * 过滤掉内容中的空<p>标签（包括只包含&nbsp;或空白的标签）
 * 
 * @param string $html 需要过滤的HTML内容
 * @return string 过滤后的HTML内容
 */
function filterEmptyParagraphs($html) {
    if (empty($html)) {
        return $html;
    }

    $dom = new DOMDocument();
    libxml_use_internal_errors(true);
    
    // 添加HTML包装确保内容完整解析
    $dom->loadHTML(
        '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body>' . 
        $html . 
        '</body></html>',
        LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
    );
    
    libxml_clear_errors();

    // 使用XPath查找所有p标签
    $xpath = new DOMXPath($dom);
    $paragraphs = $xpath->query('//p');
    
    // 反向遍历（避免节点移除影响索引）
    for ($i = $paragraphs->length - 1; $i >= 0; $i--) {
        $p = $paragraphs->item($i);
        $textContent = trim($p->textContent);
        
        // 检查是否为空的<P>标签
        $isEmpty = empty($textContent) || 
                   preg_match('/^[\s\x{00A0}]+$/u', $textContent) || // 匹配空格和&nbsp;
                   $p->childNodes->length === 0;
        
        if ($isEmpty) {
            // 移除空<p>标签
            $p->parentNode->removeChild($p);
        }
    }

    // 提取body内容并返回
    $body = $dom->getElementsByTagName('body')->item(0);
    $result = '';
    foreach ($body->childNodes as $child) {
        $result .= $dom->saveHTML($child);
    }
    
    return $result;
}
?>