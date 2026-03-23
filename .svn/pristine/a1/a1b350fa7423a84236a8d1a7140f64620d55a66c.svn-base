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

/** 為 promo 列表每項加上 keywords_tags 陣列（逗號分割、trim），模板只輸出 #tag，避免 Smarty |trim/|strip 觸發 PHP 常數警告 */
function promo_add_keywords_tags(&$list, $key = 'keywords') {
	if (!is_array($list)) return;
	foreach ($list as $k => $v) {
		$str = isset($v[$key]) ? $v[$key] : '';
		$list[$k]['keywords_tags'] = array_values(array_filter(array_map('trim', explode(',', (string)$str))));
	}
}
include_once(ROOT_PATH . 'includes/lib_vip_comments.php');


if ((DEBUG_MODE & 2) != 2)
{
    $smarty->caching = true;
}

/* 缓存编号 */
$area_rate_id = isset($_SESSION['area_rate_id']) ? $_SESSION['area_rate_id'] : '1'; // 默认地区ID设为1
$lang_s = isset($_SESSION['lang_s']) ? $_SESSION['lang_s'] : 'zh-tw'; // 默认语言设为zh-tw
$currency_code = isset($_SESSION['currency_code']) ? $_SESSION['currency_code'] : 'HKD';

// 将地区、语言和货币参数加入到缓存ID的生成哈希中
$cache_id = sprintf('%X', crc32($_SESSION['user_rank'] . '-' . $_CFG['lang'] . '-' . $area_rate_id . '-' . $lang_s . '-' . $currency_code));

// 管理员清除缓存功能
if (isset($_GET['clear_cache']) && $_GET['clear_cache'] == 1)
{
    $smarty->clear_cache('index.dwt', $cache_id);
}

// 無論是否命中快取，都需 assign_template（含 grzx）：{insert name='member_info'} 會於輸出時執行，需 grzx
assign_template();

if (!$smarty->is_cached('index.dwt', $cache_id))
{
    require_once(ROOT_PATH . 'includes/lib_popup_ads.php');
    assign_popup_ads();

    require_once(ROOT_PATH . 'includes/lib_coupons.php');

    /* 首頁現金券（給 index_coupn.lbi 用） */
    $index_coupons = get_coupons_for_block(array(
      'limit'       => 12,     // 要幾張
      'region_code' => null,   // null = 自動取站點地區；也可手動 'HK'/'MO'...
      'only_index'  => true,   // 只拿設定「首頁顯示」的券
      'soon_days'   => 3,      // 幾天內標記「即將到期」
    ));

    $smarty->assign('index_coupons', $index_coupons);
    $smarty->assign('currency_symbol', $currency_code);

    /* 品牌筛选 */
    $sql = "SELECT brand_id, brand_name,brand_name_en,brand_logo as image ".
    		"FROM " . $GLOBALS['ecs']->table('brand') . 
    		"WHERE  " . " is_show = 1 " .
    		" ORDER BY sort_order, brand_id ASC";
    
    $brands = $GLOBALS['db']->getAll($sql);
	$brands_cout = count($brands);
    for ($i = 0, $count = count($brands); $i < $count; $i++)
    {
    	$brands[$i]['brand_id'] = $brands[$i]['brand_id'];
        $brands[$i]['brand_name'] = $brands[$i]['brand_name'];
		// 多语言品牌名：修复原来误用 $brands['brand_name_en']
		if (isset($_SESSION['lang_s']) && $_SESSION['lang_s'] != 'zh-tw' && !empty($brands[$i]['brand_name_en']))
		{
			$brands[$i]['brand_name'] = $brands[$i]['brand_name_en'];
		}
		
		$brands[$i]['image'] = 'data/brandlogo/'.$brands[$i]['image'];
		$brands[$i]['url'] = 'search.php?brand_id='.$brands[$i]['brand_id'];
    }
    $smarty->assign('brands_cout', $brands_cout);
    $smarty->assign('brands', $brands);
    $smarty->assign('brand_title', '品牌');
    $smarty->assign('yt_channel_url', 'https://www.youtube.com/@loveskincare');
    $smarty->assign('yt_channel_avatar', 'images/yt_channel_avatar.jpg');

    $smarty->assign('lang', $_LANG);

$favourable_blocks = get_favourable_blocks($_SESSION['lang_s']);

$smarty->assign('favourable_blocks', $favourable_blocks);

$promote_goods_list = get_promote_goods_threess(" limit 0,3",$_SESSION['area_rate_id'], true);//促销活动（首页跳过相册/属性）
promo_add_keywords_tags($promote_goods_list, 'keywords');
$smarty->assign('promotion_goods_list', $promote_goods_list);
$time = gmtime();
$volume_goods_list = get_volume_goods_hc($_SESSION['area_rate_id'], $_SESSION['lang_s']);//件数优惠
promo_add_keywords_tags($volume_goods_list, 'keywords');
$smarty->assign('volume_goods_list', $volume_goods_list);

$package_goods_list = get_package_goods_new_hc($_SESSION['area_rate_id'], $_SESSION['lang_s']);//禮包組合
promo_add_keywords_tags($package_goods_list, 'item_names');
$smarty->assign('bundle_list', $package_goods_list);

$sql = "select areaname as name,area_img as image, addressTra as address,addressEng,business_hours as hours,  phone as tel ,wechatnumber  as wechat from ".$GLOBALS['ecs']->table('area')." where state=1 and areaid!=0 ";
			$res = $GLOBALS['db']->getAll($sql);
			foreach($res as  $key=>$value)
			{
				if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']!='zh-tw'&&isset($value['addressEng']))
				{
					$res[$key]['address'] = $value['addressEng'];
				}
			}
			$GLOBALS['smarty']->assign('store_list',$res);
			if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']!='zh-tw')
			{
				$smarty->assign('keywords',        htmlspecialchars($_CFG['shop_keywords_en']));
				$smarty->assign('description',     htmlspecialchars($_CFG['shop_desc_en']));
			}else
			{
				$smarty->assign('keywords',        htmlspecialchars($_CFG['shop_keywords']));
				$smarty->assign('description',     htmlspecialchars($_CFG['shop_desc']));
			}
			
//----------------------------文章（增加子缓存优化正则开销）-------------------------------//
$article_cache_key = 'index_articles_' . (isset($_SESSION['lang_s']) ? $_SESSION['lang_s'] : 'zh-tw');
$article_cache_dir = ROOT_PATH . 'temp/static_caches/';
$article_cache_file = $article_cache_dir . $article_cache_key . '.json';

$featured_article = array();
$article_list = array();
$cached_articles = false;

// 尝试读取文章子缓存（有效期 1 小时）
if (file_exists($article_cache_file) && (time() - filemtime($article_cache_file) < 3600)) {
    $data = file_get_contents($article_cache_file);
    if ($data) {
        $cached_data = json_decode($data, true);
        if (is_array($cached_data)) {
            $featured_article = $cached_data['featured'];
            $article_list = $cached_data['list'];
            $cached_articles = true;
        }
    }
}

if (!$cached_articles) {
    $sql = 'SELECT article_id, title, title_en, author, add_time, keywords, keywords_en, file_url, open_type,' .
           '       LEFT(content, 4000) AS content, LEFT(content_en, 4000) AS content_en' .
           ' FROM ' . $GLOBALS['ecs']->table('article') .
           ' WHERE is_open = 1 AND cat_id IN (' .
           '   SELECT cat_id FROM ' . $GLOBALS['ecs']->table('article_cat') . 
           '   WHERE index_show = 1 ORDER BY sort_order ASC' .
           ')' .
           ' ORDER BY article_id DESC LIMIT 4';
           
    $res = $db->getAll($sql);
    $count = 0;

    foreach ($res as $row) {
        $article_id = $row['article_id'];
        // 提取图片URL（支持 <picture> 和 <source> 结构）
        preg_match_all('/(?:<source[^>]+srcset=[\'"]([^\'"]+)[\'"]|src=[\'"]([^\'"]+)[\'"])/', $row['content'], $matches);
        
        if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']!='zh-tw'&&isset($row['title_en']))
        {
            $row['title'] = $row['title_en'];
        }
        if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']!='zh-tw'&&isset($row['keywords_en']))
        {
            $row['keywords'] = $row['keywords_en'];
        }
        if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']!='zh-tw'&&isset($row['content_en']))
        {
            $row['content'] = $row['content_en'];
        }
        
        // 优先选择WebP格式图片（如果有）
        $imageUrl = '';
        foreach ($matches[0] as $index => $fullMatch) {
            $srcset = $matches[1][$index];
            $src = $matches[2][$index];
            
            if ($srcset && strpos($srcset, '.webp') !== false) {
                $imageUrl = $srcset;
            } elseif ($src && $imageUrl === '') {
                $imageUrl = $src;
            }
        }
        
        if ($imageUrl === '' && !empty($matches[0])) {
            $imageUrl = !empty($matches[1][0]) ? $matches[1][0] : $matches[2][0];
        }
        
        $cleanContent = strip_tags($row['content']);
        $cleanContent = str_replace(['&nbsp;', "\r\n", "\r", "\n"], '', $cleanContent);
        $cleanContent = trim($cleanContent);
        
        $article_data = array(
            'id' => $article_id,
            'title' => $row['title'],
            'brief' => $cleanContent,
            'image' => $imageUrl ?: '',
            'main' => sub_str($cleanContent, 60),
            'short_title' => $GLOBALS['_CFG']['article_title_length'] > 0 
                             ? sub_str($row['title'], $GLOBALS['_CFG']['article_title_length']) 
                             : $row['title'],
            'author' => empty($row['author']) || $row['author'] == '_SHOPHELP' 
                        ? $GLOBALS['_CFG']['shop_name'] 
                        : $row['author'],
            'url' => $row['open_type'] != 1 
                     ? build_uri('article', array('aid' => $article_id), $row['title']) 
                     : trim($row['file_url']),
            'add_time' => date($GLOBALS['_CFG']['date_format'], $row['add_time'])
        );
        
        if ($count === 0) {
            $featured_article = $article_data;
        } else {
            $article_list[] = $article_data;
        }
        $count++;
    }

    // 确保右边列表不会重复显示精选文章
    $featured_id = isset($featured_article['id']) ? $featured_article['id'] : 0;
    $article_list = array_values(array_filter($article_list, function ($a) use ($featured_id) {
        return isset($a['id']) && (int)$a['id'] !== (int)$featured_id;
    }));

    // 写入文章子缓存
    if (!empty($featured_article) || !empty($article_list)) {
        if (!is_dir($article_cache_dir)) @mkdir($article_cache_dir, 0777, true);
        @file_put_contents($article_cache_file, json_encode(array('featured' => $featured_article, 'list' => $article_list), JSON_UNESCAPED_UNICODE));
    }
}

$smarty->assign('featured_article', $featured_article);
$smarty->assign('article_list', $article_list);
//----------------------------文章-------------------------------//			
$sql = "SELECT a.article_id, a.title, a.add_time, a.file_url, 
               IFNULL(a.open_type, 0) AS open_type, 
               IFNULL(a.link, '') AS link
        FROM " . $GLOBALS['ecs']->table('article') . " AS a
        INNER JOIN " . $GLOBALS['ecs']->table('article_cat') . " AS ac ON a.cat_id = ac.cat_id
        WHERE ac.vip_show = 1  
          AND a.is_open = 1
        ORDER BY a.add_time DESC";

$articles = $GLOBALS['db']->getAll($sql); // 获取所有匹配文章[6,8](@ref)

// 3. 处理文章URL（兼容外部链接和站内链接）
foreach ($articles as &$article) {
    $article['url'] = build_uri('article', array('aid' => $article['article_id']));
    if ($article['open_type'] != 0 && !empty($article['link'])) {
        $article['url'] = $article['link']; // 优先使用外部链接
    }
}
unset($article); // 解除引用

// 4. 赋值给模板变量 `$vip_news`
$smarty->assign('vip_news', $articles); 

$now = gmtime();
	$sql = "SELECT count(*) FROM " . $GLOBALS['ecs']->table('goods_activity'). " WHERE `start_time` <= '$now' AND `end_time` >= '$now' AND `act_type` = '4' and areaid like '%".$_SESSION['area_rate_id']."%' ORDER BY `end_time`";
    $package_goods_total = $GLOBALS['db']->getOne($sql);
$smarty->assign('bundle_list_total', $package_goods_total);
	// 首頁輪播：依廣告位名稱「首頁輪播」取 position_id，無則用 1，並取得該廣告位高度
	$pos_id = $db->getOne("SELECT position_id FROM " . $ecs->table("ad_position") . " WHERE position_name = '首頁輪播' LIMIT 1");
	if ($pos_id === false || $pos_id === null || $pos_id === '') {
		$pos_id = 1;
	}
	$banner_height = intval($db->getOne("SELECT ad_height FROM " . $ecs->table("ad_position") . " WHERE position_id = " . intval($pos_id)));
	// 設最小高度，避免廣告位填太小導致圖片被裁到只剩一條
	if ($banner_height < 400) {
		$banner_height = 520;
	}
	$gm = gmtime();
	// 只取：啟用、在時間內、且有圖片檔案的廣告，避免出現「空白一頁」
	$sql = 'SELECT * FROM ' . $ecs->table("ad")
	     . " WHERE position_id = " . intval($pos_id)
	     . " AND enabled = 1"
	     . " AND ad_code <> ''"
	     . " AND ".$gm." >= start_time AND ".$gm." <= end_time"
	     . " ORDER BY sort_order ASC";
	$ad_hds = $db->getAll($sql);
	$site_root = (isset($ecs_site_root) && $ecs_site_root !== '') ? rtrim($ecs_site_root, '/') : '';
	foreach ($ad_hds as $k => $v) {
		$ad_hds[$k]['ad_link'] = "affiche.php?ad_id=".$v['ad_id']."&amp;uri=" . urlencode($v["ad_link"]);
		$ad_hds[$k]['ad_code'] = $site_root . '/data/afficheimg/'.$v['ad_code'];
		$ad_hds[$k]['ad_name'] = $v['ad_name'];
		if (isset($_SESSION['lang_s']) && $_SESSION['lang_s'] !== 'zh-tw' && isset($v['ad_name_en']) && $v['ad_name_en'] !== '') {
			$ad_hds[$k]['ad_name'] = $v['ad_name_en'];
		}
	}
	$smarty->assign('ad_hds', $ad_hds);  // 首頁輪播大圖（箭頭、圓點由 excoloSlider 產生）
	$smarty->assign('banner_height', $banner_height);    // 首頁輪播高度，供模板按廣告位縮放並裁切
	$now_ts = gmtime();
	// 合并广告位 2~5 一次查询，减少 DB 往返
	$sql = 'SELECT * FROM ' . $ecs->table("ad") .
		" WHERE position_id IN (2,3,4,5) and enabled=1 and ".$now_ts." >= start_time and ".$now_ts." <= end_time and rate_areaid like '%".$_SESSION['area_rate_id']."%' order by position_id asc, sort_order asc";
	$ads_2_5_rows = $db->getAll($sql);

	$ads_2_5 = array(
		2 => array(),
		3 => array(),
		4 => array(),
		5 => array(),
	);
	foreach ($ads_2_5_rows as $v) {
		$pid = isset($v['position_id']) ? intval($v['position_id']) : 0;
		if (!isset($ads_2_5[$pid])) {
			continue;
		}
		$v['ad_link'] = "affiche.php?ad_id=".$v['ad_id']."&amp;uri=" . urlencode($v["ad_link"]);
		$v['ad_code'] = '/data' . "/afficheimg/" . $v['ad_code'];
		$ads_2_5[$pid][] = $v;
	}

	$smarty->assign('ad_hdss', $ads_2_5[2]);  //首頁中間三幅大图
	$smarty->assign('ad_wbct', $ads_2_5[3]);  //首頁尾部長图
	$smarty->assign('ad_wbzfo', $ads_2_5[4]); //首頁尾部正方形图1
	$smarty->assign('ad_wbzft', $ads_2_5[5]); //首頁尾部正方形图2

	// 獲取推薦商品（best），並一次性載入其相冊，避免 N+1 查詢
	$best_goods_list = get_recommend_goods_sj('best', '', 0, $_SESSION['lang_s']);

	// 收集所有 best 商品 ID
	$best_ids = array();
	foreach ($best_goods_list as $item) {
		if (!empty($item['id'])) {
			$best_ids[] = intval($item['id']);
		}
	}

	$gallery_map = array();
	if (!empty($best_ids)) {
		// 使用 IN 一次性查出所有相冊圖片（按 goods_id、img_id 排序）
		$sql = "SELECT goods_id, thumb_url AS img " .
		       "FROM " . $GLOBALS['ecs']->table('goods_gallery') .
		       " WHERE goods_id " . db_create_in($best_ids) .
		       " ORDER BY goods_id, img_id";

		$rows = $GLOBALS['db']->getAll($sql);

		foreach ($rows as $row) {
			$gid = intval($row['goods_id']);
			if (!isset($gallery_map[$gid])) {
				$gallery_map[$gid] = array();
			}
			// 每個商品最多保留 3 張圖
			if (count($gallery_map[$gid]) < 3 && !empty($row['img'])) {
				$gallery_map[$gid][] = $row['img'];
			}
		}
	}

	// 把相冊資料掛返去 best_goods_list
	foreach ($best_goods_list as $key => $value) {
		$gid = isset($value['id']) ? intval($value['id']) : 0;
		$gallery = isset($gallery_map[$gid]) ? $gallery_map[$gid] : array();

		// 處理商品圖為空的情況：若無相冊但有 goods_thumb，就用主圖作為備用
		if (empty($gallery) && !empty($value['goods_thumb'])) {
			$gallery = array($value['goods_thumb']);
		}

			$best_goods_list[$key]['gallery'] = $gallery;
	}
	promo_add_keywords_tags($best_goods_list, 'keywords');
	$no_picture_path = isset($GLOBALS['_CFG']['no_picture']) ? $GLOBALS['_CFG']['no_picture'] : 'images/no_picture.gif';
	foreach ($best_goods_list as $k => $v) {
		if (!empty($v['thumb']) && ((strpos($v['thumb'], 'no_picture') !== false) || (string)$v['thumb'] === (string)$no_picture_path)) {
			$best_goods_list[$k]['thumb'] = '';
		}
	}
	$smarty->assign('best_goods', $best_goods_list);
	$hot_goods_list = array_chunk(get_recommend_goods_sj('hot','',0,$_SESSION['lang_s']), 4);
	if (isset($hot_goods_list[0])) promo_add_keywords_tags($hot_goods_list[0], 'keywords');
	if (isset($hot_goods_list[1])) promo_add_keywords_tags($hot_goods_list[1], 'keywords');
	foreach (array(0, 1) as $i) {
		if (isset($hot_goods_list[$i])) {
			foreach ($hot_goods_list[$i] as $k => $v) {
				if (!empty($v['thumb']) && ((strpos($v['thumb'], 'no_picture') !== false) || (string)$v['thumb'] === (string)$no_picture_path)) {
					$hot_goods_list[$i][$k]['thumb'] = '';
				}
			}
		}
	}
	$smarty->assign('hot_goods',      isset($hot_goods_list[0]) ? $hot_goods_list[0] : array());
	if(isset($hot_goods_list[1]))
    $smarty->assign('hot_goodss',      $hot_goods_list[1]);
	$smarty->assign('top_goods',       get_top_goods_hc($_SESSION['lang_s']));
	$new_goods_list = array_chunk(get_recommend_goods_sj('new','',0,$_SESSION['lang_s']), 4);
	if (isset($new_goods_list[0])) promo_add_keywords_tags($new_goods_list[0], 'keywords');
	if (isset($new_goods_list[1])) promo_add_keywords_tags($new_goods_list[1], 'keywords');
	foreach (array(0, 1) as $i) {
		if (isset($new_goods_list[$i])) {
			foreach ($new_goods_list[$i] as $k => $v) {
				if (!empty($v['thumb']) && ((strpos($v['thumb'], 'no_picture') !== false) || (string)$v['thumb'] === (string)$no_picture_path)) {
					$new_goods_list[$i][$k]['thumb'] = '';
				}
			}
		}
	}
	if(isset($new_goods_list[0]))
	$smarty->assign('new_goods',      $new_goods_list[0]);
	if(isset($new_goods_list[1]))
    $smarty->assign('new_goodss',      $new_goods_list[1]);
/*首页四个分类图*/
	$sql = "SELECT * FROM ".$ecs->table('category')." where icmarts_index=1 and sort_order>0 order by sort_order asc  ";
	
	$four_catelist = $db->getAll($sql);
	
	
	foreach($four_catelist as  $key=>$values)//分类下的商品
	{
		if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']=='zh-en')//英文版本
	{
		if(isset($values['cat_name_en']))
		$four_catelist[$key]['cat_name'] = $values['cat_name_en'];
	if(isset($values['keywords_en'])&&$values['keywords_en']!='')
		$four_catelist[$key]['keywords'] = $values['keywords_en'];
	if(isset($values['cat_desc_en']))
		$four_catelist[$key]['cat_desc'] = $values['cat_desc_en'];
	}else{
		
	}
	$four_catelist[$key]['url'] = build_uri('category', array('cid' => $values['cat_id']), $values['cat_name']);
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

// 以下是动态内容，不应被缓存
if(isset($_SESSION['user_id'])&&$_SESSION['user_id']>0)
{
	$smarty->assign('is_login', 1);
	if(isset($_SESSION['user_rank'])&&$_SESSION['user_rank']==1)//判断是不是VIP
	{
		$sql = "SELECT  image_er,user_id FROM ".$ecs->table('users').
		" WHERE user_id=".$_SESSION['user_id']." order by image_er desc";
	    $pan_k = $db->getRow($sql);
		if(!empty($pan_k['image_er']))
		{
			$smarty->assign('pan_k',  $pan_k['image_er']);
		}
	}
}else
{
	$smarty->assign('is_login', 0);
}

if(empty($_SESSION['send_code']))
{
    $_SESSION['send_code'] = random(6,1);
}
$smarty->assign('send_code', $_SESSION['send_code']);

if(isset($_SESSION['mobile']))
{
    $smarty->assign('mobile', $_SESSION['mobile']);
}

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




