<?php

/**
 * ECSHOP 搜索程序
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: liubo $
 * $Id: search.php 17217 2011-01-19 06:29:08Z liubo $
*/

define('IN_ECS', true);

if (!function_exists("htmlspecialchars_decode"))
{
    function htmlspecialchars_decode($string, $quote_style = ENT_COMPAT)
    {
        return strtr($string, array_flip(get_html_translation_table(HTML_SPECIALCHARS, $quote_style)));
    }
}
//$smarty->assign('script_name', 'search');
if (empty($_GET['encode']))
{
    $string = array_merge($_GET, $_POST);
	 // 结果和 get_magic_quotes_gpc()的结果等效

    //if ($get_magic_quotes_gpc)
		if(1==1)
    {
        require(dirname(__FILE__) . '/includes/lib_base.php');
        //require(dirname(__FILE__) . '/includes/lib_common.php');

        $string = stripslashes_deep($string);
    }
    $string['search_encode_time'] = time();
    $string = str_replace('+', '%2b', base64_encode(serialize($string)));

    header("Location: search.php?encode=$string\n");

    exit;
}
else
{
    $string = base64_decode(trim($_GET['encode']));
    if ($string !== false)
    {
        $string = unserialize($string);
        if ($string !== false)
        {
            /* 用户在重定向的情况下当作一次访问 */
            if (!empty($string['search_encode_time']))
            {
                if (time() > $string['search_encode_time'] + 2)
                {
                    define('INGORE_VISIT_STATS', true);
                }
            }
            else
            {
                define('INGORE_VISIT_STATS', true);
            }
        }
        else
        {
            $string = array();
        }
    }
    else
    {
        $string = array();
    }
}

require(dirname(__FILE__) . '/includes/init.php');
require(dirname(__FILE__) . '/includes/lib_order.php');

require_once(ROOT_PATH . 'languages/' . $_CFG['lang'] . '/common.php');
if (file_exists(ROOT_PATH . 'languages/' . $_CFG['lang'] . '/category.php')) {
    require_once(ROOT_PATH . 'languages/' . $_CFG['lang'] . '/category.php');
}
$smarty->assign('lang', $_LANG);
// 获取最新5篇文章
$sql = "SELECT article_id, title, file_url, open_type FROM " . $GLOBALS['ecs']->table('article') . 
       " WHERE is_open = 1 and cat_id>11 ORDER BY article_id DESC LIMIT 5";
$latest_articles = $GLOBALS['db']->getAll($sql);

// 处理文章URL
foreach ($latest_articles as &$a) {
    $a['url'] = $a['open_type'] != 1 ? 
               build_uri('article', array('aid' => $a['article_id']), $a['title']) : 
               trim($a['file_url']);
}
unset($a); // 解除引用

// 分配变量到模板
$smarty->assign('latest_articles', $latest_articles);

$_REQUEST = array_merge($_REQUEST, addslashes_deep($string));

$_REQUEST['act'] = !empty($_REQUEST['act']) ? trim($_REQUEST['act']) : '';
$sql = 'SELECT * FROM ' . $ecs->table("ad") . " WHERE position_id = 5 and enabled=1 and ".gmtime()." >= start_time and ".gmtime()." <= end_time and rate_areaid like '%".$_SESSION['area_rate_id']."%' order by end_time desc  ";

$ad_hd_ban = $db->getRow($sql);

if($ad_hd_ban)
{
	$ad_hd_ban['ad_link'] = "affiche.php?ad_id=".$ad_hd_ban['ad_id']."&amp;uri=" .urlencode($ad_hd_ban["ad_link"]);
	$ad_hd_ban['ad_code'] = DATA_DIR . "/afficheimg/".$ad_hd_ban['ad_code'];
}
$smarty->assign('ad_hd_ban', $ad_hd_ban);

//facebook 统计代码
$sql = " SELECT * FROM ".$ecs->table("shop_config")." WHERE code='facebook' ";
$facebook_code = $db->getRow($sql);
if(isset($facebook_code['value']))
$facebook_code['value'] = str_replace('PageView', 'Search', $facebook_code['value']);

$smarty->assign('facebook_code', $facebook_code);


//facebook 统计代码
if(isset($string['keywords']))
{
	$smarty->assign('FBkeywords', $string['keywords']);
}




/*------------------------------------------------------ */
//-- 高级搜索
/*------------------------------------------------------ */
if ($_REQUEST['act'] == 'advanced_search')
{
    $goods_type = !empty($_REQUEST['goods_type']) ? intval($_REQUEST['goods_type']) : 0;
    $attributes = get_seachable_attributes($goods_type);
    $smarty->assign('goods_type_selected', $goods_type);
    $smarty->assign('goods_type_list',     $attributes['cate']);
    $smarty->assign('goods_attributes',    $attributes['attr']);

    assign_template();
    assign_dynamic('search');
    
    $position = assign_ur_here_new(0, $_LANG['advanced_search']);
    $smarty->assign('page_title', $position['title']);    // 页面标题
    $smarty->assign('ur_here',    $position['ur_here']);  // 当前位置

    $smarty->assign('categories', get_categories_tree()); // 分类树
    //$smarty->assign('helps',      get_shop_help());       // 网店帮助
    $smarty->assign('top_goods',  get_top10());           // 销售排行
    $smarty->assign('promotion_info', get_promotion_info());
    $smarty->assign('cat_list',   cat_list(0, 0, true, 2, false));
    $smarty->assign('brand_list', get_brand_list());
    $smarty->assign('action',     'form');
    $smarty->assign('use_storage', $_CFG['use_storage']);
    $smarty->assign('articles_index',  get_cat_articles(14));       // 新手必看文章列表
    $smarty->assign('top_goods',       get_top5());           // 销售排行
    $smarty->assign('brand_is_enabled_list',  get_brands_is_enabled());
    $smarty->display('search.dwt');

    exit;
}
/*----------------------------------------------------------*/
/*---------start  ajax分頁*/
/*--start首頁彈窗處理*/
elseif ($_REQUEST['act'] == 'page_list')
{
    include('includes/cls_json.php'); 

    $json   = new JSON;
    $jsonRes   = array('msgCode' => '', 'result' => '');
    $_REQUEST['keywords']   = !empty($_REQUEST['keywords'])   ? htmlspecialchars(trim($_REQUEST['keywords']))     : '';
    $_REQUEST['brand']      = !empty($_REQUEST['brand'])      ? intval($_REQUEST['brand'])      : 0;
    $_REQUEST['category']   = !empty($_REQUEST['category'])   ? intval($_REQUEST['category'])   : 0;
    $_REQUEST['min_price']  = !empty($_REQUEST['min_price'])  ? intval($_REQUEST['min_price'])  : 0;
    $_REQUEST['max_price']  = !empty($_REQUEST['max_price'])  ? intval($_REQUEST['max_price'])  : 0;
    $_REQUEST['goods_type'] = !empty($_REQUEST['goods_type']) ? intval($_REQUEST['goods_type']) : 0;
    $_REQUEST['sc_ds']      = !empty($_REQUEST['sc_ds']) ? intval($_REQUEST['sc_ds']) : 0;
    $_REQUEST['outstock']   = !empty($_REQUEST['outstock']) ? 1 : 0;
	$_REQUEST['tab']   = !empty($_REQUEST['tab']) ? $_REQUEST['tab'] : 'all';
	$_REQUEST['tag']   = !empty($_REQUEST['tag']) ? $_REQUEST['tag'] : '';
    $action = '';
    if (isset($_REQUEST['action']) && $_REQUEST['action'] == 'form')
    {
        /* 要显示高级搜索栏 */
        $adv_value['keywords']  = htmlspecialchars(stripcslashes($_REQUEST['keywords']));
        $adv_value['brand']     = $_REQUEST['brand'];
        $adv_value['min_price'] = $_REQUEST['min_price'];
        $adv_value['max_price'] = $_REQUEST['max_price'];
        $adv_value['category']  = $_REQUEST['category'];

        $attributes = get_seachable_attributes($_REQUEST['goods_type']);

        /* 将提交数据重新赋值 */
        foreach ($attributes['attr'] AS $key => $val)
        {
            if (!empty($_REQUEST['attr'][$val['id']]))
            {
                if ($val['type'] == 2)
                {
                    $attributes['attr'][$key]['value']['from'] = !empty($_REQUEST['attr'][$val['id']]['from']) ? htmlspecialchars(stripcslashes(trim($_REQUEST['attr'][$val['id']]['from']))) : '';
                    $attributes['attr'][$key]['value']['to']   = !empty($_REQUEST['attr'][$val['id']]['to'])   ? htmlspecialchars(stripcslashes(trim($_REQUEST['attr'][$val['id']]['to'])))   : '';
                }
                else
                {
                    $attributes['attr'][$key]['value'] = !empty($_REQUEST['attr'][$val['id']]) ? htmlspecialchars(stripcslashes(trim($_REQUEST['attr'][$val['id']]))) : '';
                }
            }
        }
        if ($_REQUEST['sc_ds'])
        {
            $smarty->assign('scck',            'checked');
        }
        $smarty->assign('adv_val',             $adv_value);
        $smarty->assign('goods_type_list',     $attributes['cate']);
        $smarty->assign('goods_attributes',    $attributes['attr']);
        $smarty->assign('goods_type_selected', $_REQUEST['goods_type']);
        $smarty->assign('cat_list',            cat_list(0, $adv_value['category'], true, 2, false));
        $smarty->assign('brand_list',          get_brand_list());
        $smarty->assign('action',              'form');
        $smarty->assign('use_storage',          $_CFG['use_storage']);

        $action = 'form';
    }
	$keywords_kw = $_REQUEST['keywords'];
    //判断搜索的是否条码 long
    if(!empty($_REQUEST['keywords'])){
        $sql = "select count(*) from ".$GLOBALS['ecs']->table('products')." where product_sn_code = '".$_REQUEST['keywords']."'";
        //是条码加入购物车
        if($GLOBALS['db']->getOne($sql)){
            $sql = "select * from ".$GLOBALS['ecs']->table('products')." where areaid = 0 and product_sn_code = '".$_REQUEST['keywords']."'";
            $rec = $GLOBALS['db']->getRow($sql);
            $attr = explode('|',$rec['goods_attr']);
            $_REQUEST['attr'] = $attr;
        }
    }

    /* 初始化搜索条件 */
    $keywords  = '';
    $tag_where = '';
    $product_code = '';//条码查找
    if (!empty($_REQUEST['keywords']))
    {
        //long
        $sql = "select count(*) from ".$GLOBALS['ecs']->table('products')." where areaid = 0 and  product_sn_code = '".$_REQUEST['keywords']."'";
        if($GLOBALS['db']->getOne($sql)){
            $sql = "select goods_id from ".$GLOBALS['ecs']->table('products')." where areaid = 0 and product_sn_code = '".$_REQUEST['keywords']."'";
            $re = $GLOBALS['db']->getAll($sql);
            $pr=array();
            foreach($re as $k=>$v){
                $pr[]=$v['goods_id'];
            }
            $pro = implode(',', $pr);
            $product_code = 'and g.goods_id in ('.$pro.') ';
        }
        $sql = "select count(*) from ".$GLOBALS['ecs']->table('products')." where areaid = 0 and  product_sn = '".$_REQUEST['keywords']."'";
        
        if($GLOBALS['db']->getOne($sql)){
        	$sql = "select goods_id from ".$GLOBALS['ecs']->table('products')." where areaid = 0 and product_sn = '".$_REQUEST['keywords']."'";
        	$re = $GLOBALS['db']->getAll($sql);
        	$pr=array();
        	foreach($re as $k=>$v){
        		$pr[]=$v['goods_id'];
        	}
        	$pro = implode(',', $pr);
        	$product_code = 'and g.goods_id in ('.$pro.') ';
        }
       
        //如果是
        $arr = array();
        if (stristr($_REQUEST['keywords'], ' AND ') !== false)
        {
            /* 检查关键字中是否有AND，如果存在就是并 */
            $arr        = explode('AND', $_REQUEST['keywords']);
            $operator   = " AND ";
        }
        elseif (stristr($_REQUEST['keywords'], ' OR ') !== false)
        {
            /* 检查关键字中是否有OR，如果存在就是或 */
            $arr        = explode('OR', $_REQUEST['keywords']);
            $operator   = " OR ";
        }
        elseif (stristr($_REQUEST['keywords'], ' + ') !== false)
        {
            /* 检查关键字中是否有加号，如果存在就是或 */
            $arr        = explode('+', $_REQUEST['keywords']);
            $operator   = " OR ";
        }
        else
        {
            /* 检查关键字中是否有空格，如果存在就是并 */
            $arr        = explode(' ', $_REQUEST['keywords']);
            $operator   = " AND ";
        }

        $keywords = 'AND (';
        $goods_ids = array();
        foreach ($arr AS $key => $val)
        {
            if ($key > 0 && $key < count($arr) && count($arr) > 1)
            {
                $keywords .= $operator;
            }
            $val        = mysql_like_quote(trim($val));
            $sc_dsad    = $_REQUEST['sc_ds'] ? " OR goods_desc LIKE '%$val%'" : '';
            $keywords  .= "(goods_name_en LIKE '%$val%' OR goods_name LIKE '%$val%' OR goods_sn LIKE '%$val%' OR keywords LIKE '%$val%' $sc_dsad)";
			//改tag 1111
            $sql = 'SELECT DISTINCT gt.goods_id 
        FROM ' . $ecs->table('goods_tag') . ' AS gt
        INNER JOIN ' . $ecs->table('tag') . ' AS t ON gt.tag_id = t.tag_id
        WHERE CONCAT(
            IFNULL(t.tag_code, \'\'), 
            IFNULL(t.name_zh, \'\'), 
            IFNULL(t.name_en, \'\'), 
            IFNULL(t.prefix_code, \'\'), 
            IFNULL(t.keywords, \'\'), 
            IFNULL(t.admin_note, \'\'), 
            IFNULL(t.display_label, \'\')
        ) LIKE \'%' . $val . '%\'
        AND t.is_enabled = 1';
            $res = $db->query($sql);
            while ($row = $db->FetchRow($res))
            {
                $goods_ids[] = $row['goods_id'];
            }

            $db->autoReplace($ecs->table('keywords'), array('date' => local_date('Y-m-d'),
                'searchengine' => 'ecshop', 'keyword' => addslashes(str_replace('%', '', $val)), 'count' => 1), array('count' => 1));
        }
        $keywords .= ')';

        $goods_ids = array_unique($goods_ids);
        $tag_where = implode(',', $goods_ids);
		
        if (!empty($tag_where))
        {
            $tag_where = 'OR g.goods_id ' . db_create_in($tag_where);
        }
    }

    $category   = !empty($_REQUEST['category']) ? intval($_REQUEST['category'])        : 0;
    $categories = ($category > 0)               ? ' AND ' . get_children($category)    : '';
	$cat_id = !empty($_REQUEST['cat_id']) ? intval($_REQUEST['cat_id'])        : 0;
	$categories_mew = ($cat_id > 0)               ? ' AND ' . get_children($cat_id)    : '';
	
    $brand      = $_REQUEST['brand']            ? " AND brand_id = '$_REQUEST[brand]'" : '';
	$brand_id      = $_REQUEST['brand_id']            ? " AND g.brand_id = '$_REQUEST[brand_id]'" : '';
	
	// 支持的属性列表
$supported_attrs = [5, 6]; // 可以扩展更多属性

// 收集所有支持的属性筛选值
$attr_filters = [];

foreach ($supported_attrs as $attr_id) {
    if (!empty($_REQUEST['f']) && isset($_REQUEST['f'][$attr_id]) && is_array($_REQUEST['f'][$attr_id])) {
        // 安全过滤
        $values = array_map('intval', $_REQUEST['f'][$attr_id]);
        $values = array_filter($values);
        
        if (!empty($values)) {
            $attr_filters[$attr_id] = $values;
        }
    }
}

// 初始化商品ID数组
$goods_ids = [];

// 如果有任何筛选条件
if (!empty($attr_filters)) {
    
    
    // 第一步：获取属性值ID对应的实际值
    $all_value_ids = [];
    foreach ($attr_filters as $attr_id => $values) {
        $all_value_ids = array_merge($all_value_ids, $values);
    }
    
    // 安全过滤值ID
    $filtered_value_ids = array_unique(array_map('intval', $all_value_ids));
    $filtered_value_ids = array_filter($filtered_value_ids);
    
 
    $value_ids_str = implode(',', $filtered_value_ids);
    
    // 查询属性值对应的实际值
    $attr_values = [];
    $sql_values = "SELECT goods_attr_id, attr_value 
                  FROM " . $GLOBALS['ecs']->table('goods_attr') . "
                  WHERE goods_attr_id IN ($value_ids_str)";
   
    // 记录日志
   // file_put_contents('filter_log.txt', "[".date('Y-m-d H:i:s')."] Values SQL: $sql_values\n", FILE_APPEND);
    
    $result_values = $GLOBALS['db']->query($sql_values);
    
    while ($row = $GLOBALS['db']->fetchRow($result_values)) {
        // 转义特殊字符防止SQL注入
        $attr_values[$row['goods_attr_id']] = addslashes($row['attr_value']);
    }
    
    // 第二步：构建商品查询SQL
    $sql = "SELECT DISTINCT g.goods_id 
            FROM " . $GLOBALS['ecs']->table('goods') . " AS g
            JOIN " . $GLOBALS['ecs']->table('goods_attr') . " AS ga ON g.goods_id = ga.goods_id
            WHERE g.is_delete = 0 AND g.is_on_sale = 1 AND (";
    
    $conditions = [];
    
    // 为每个属性构建条件
    foreach ($attr_filters as $attr_id => $values) {
        $value_conditions = [];
        
        foreach ($values as $value_id) {
            // 检查是否有对应的属性值
            if (isset($attr_values[$value_id])) {
                $actual_value = $attr_values[$value_id];
                $value_conditions[] = "ga.attr_value = '$actual_value'";
            }
        }
        
        if (!empty($value_conditions)) {
            $conditions[] = "(ga.attr_id = $attr_id AND (" . implode(" OR ", $value_conditions) . "))";
        }
    }
    
  
    
    // 合并条件（使用OR连接）
    $sql .= implode(" OR ", $conditions);
    $sql .= ")";
    
   
    
    // 执行查询
    $result = $GLOBALS['db']->query($sql);
    
    // 提取商品ID
    while ($row = $GLOBALS['db']->fetchRow($result)) {
        $goods_ids[] = $row['goods_id'];
    }
    
    // 返回商品ID字符串
    $goods_ids_str = empty($goods_ids) ? '' : implode(',', $goods_ids);
}


	
    $outstock   = !empty($_REQUEST['outstock']) ? " AND g.goods_number > 0 "           : '';
	$type_mes = !empty($_REQUEST['type']) ? $_REQUEST['type']           : 'all';
    $min_price  = $_REQUEST['min_price'] != 0                               ? " AND g.shop_price >= '$_REQUEST[min_price]'" : '';
    $max_price  = $_REQUEST['max_price'] != 0 || $_REQUEST['min_price'] < 0 ? " AND g.shop_price <= '$_REQUEST[max_price]'" : '';

    /* 排序、显示方式以及类型 */
    $default_display_type = $_CFG['show_order_type'] == '0' ? 'list' : ($_CFG['show_order_type'] == '1' ? 'grid' : 'text');
    $default_sort_order_method = $_CFG['sort_order_method'] == '0' ? 'DESC' : 'ASC';
    $default_sort_order_type   = $_CFG['sort_order_type'] == '0' ? 'goods_id' : ($_CFG['sort_order_type'] == '1' ? 'shop_price' : 'last_update');
	$sortnew = !empty($_REQUEST['sort_new'])   ? htmlspecialchars(trim($_REQUEST['sort_new']))     : '';
	$smarty->assign('sortnew',          $sortnew);
    $sort = (isset($_REQUEST['sort'])  && in_array(trim(strtolower($_REQUEST['sort'])), array('goods_id', 'shop_price', 'last_update'))) ? trim($_REQUEST['sort'])  : $default_sort_order_type;
    $order = (isset($_REQUEST['order']) && in_array(trim(strtoupper($_REQUEST['order'])), array('ASC', 'DESC'))) ? trim($_REQUEST['order']) : $default_sort_order_method;
    $display  = (isset($_REQUEST['display']) && in_array(trim(strtolower($_REQUEST['display'])), array('list', 'grid', 'text'))) ? trim($_REQUEST['display'])  : (isset($_SESSION['display_search']) ? $_SESSION['display_search'] : $default_display_type);

    $_SESSION['display_search'] = $display;

    $page       = !empty($_REQUEST['page'])  && intval($_REQUEST['page'])  > 0 ? intval($_REQUEST['page'])  : 1;
    $size       = 8;

    $intromode = '';    //方式，用于决定搜索结果页标题图片

    if (!empty($_REQUEST['intro']))
    {
        switch ($_REQUEST['intro'])
        {
            case 'best':
                $intro   = ' AND g.is_best = 1';
                $intromode = 'best';
                $ur_here = $_LANG['best_goods'];
                break;
            case 'new':
                $intro   = ' AND g.is_new = 1';
                $intromode ='new';
                $ur_here = $_LANG['new_goods'];
                break;
            case 'hot':
                $intro   = ' AND g.is_hot = 1';
                $intromode = 'hot';
                $ur_here = $_LANG['hot_goods'];
                break;
            case 'promotion':
                $time    = gmtime();
                $intro   = " AND g.promote_price > 0 AND g.promote_start_date <= '$time' AND g.promote_end_date >= '$time'";
                $intromode = 'promotion';
                $ur_here = $_LANG['promotion_goods'];
                break;
            default:
                $intro   = '';
        }
    }
    else
    {
        $intro = '';
    }

    if (empty($ur_here)&&isset($_SESSION['lang_s'])&&$_SESSION['lang_s']=='zh-en')
    {
        $ur_here = 'Product Search';
    }elseif(empty($ur_here))
	{
		$ur_here = $_LANG['search_goods'];
	}

    /*------------------------------------------------------ */
    //-- 属性检索
    /*------------------------------------------------------ */
    $attr_in  = '';
    $attr_num = 0;
    $attr_url = '';
    $attr_arg = array();

    if (!empty($_REQUEST['attr']))
    {
        $sql = "SELECT goods_id, COUNT(*) AS num FROM " . $ecs->table("goods_attr") . " WHERE 0 ";
        foreach ($_REQUEST['attr'] AS $key => $val)
        {
            if (is_not_null($val) && is_numeric($key))
            {
                $attr_num++;
                $sql .= " OR (1 ";

                if (is_array($val))
                {
                    $sql .= " AND attr_id = '$key'";

                    if (!empty($val['from']))
                    {
                        $sql .= is_numeric($val['from']) ? " AND attr_value >= " . floatval($val['from'])  : " AND attr_value >= '$val[from]'";
                        $attr_arg["attr[$key][from]"] = $val['from'];
                        $attr_url .= "&amp;attr[$key][from]=$val[from]";
                    }

                    if (!empty($val['to']))
                    {
                        $sql .= is_numeric($val['to']) ? " AND attr_value <= " . floatval($val['to']) : " AND attr_value <= '$val[to]'";
                        $attr_arg["attr[$key][to]"] = $val['to'];
                        $attr_url .= "&amp;attr[$key][to]=$val[to]";
                    }
                }
                else
                {
                    /* 处理选购中心过来的链接 */
                    $sql .= isset($_REQUEST['pickout']) ? " AND attr_id = '$key' AND attr_value = '" . $val . "' " : " AND attr_id = '$key' AND attr_value LIKE '%" . mysql_like_quote($val) . "%' ";
                    $attr_url .= "&amp;attr[$key]=$val";
                    $attr_arg["attr[$key]"] = $val;
                }

                $sql .= ')';
            }
        }

        /* 如果检索条件都是无效的，就不用检索 */
        if ($attr_num > 0)
        {
            $sql .= " GROUP BY goods_id HAVING num = '$attr_num'";
			
            $row = $db->getCol($sql);
            if (count($row))
            {
                $attr_in = " AND " . db_create_in($row, 'g.goods_id');
            }
            else
            {
                //$attr_in = " AND 0 ";
            }
        }
    }
    elseif (isset($_REQUEST['pickout']))
    {
        /* 从选购中心进入的链接 */
        $sql = "SELECT DISTINCT(goods_id) FROM " . $ecs->table('goods_attr');
        $col = $db->getCol($sql);
        //如果商店没有设置商品属性,那么此检索条件是无效的
        if (!empty($col))
        {
            $attr_in = " AND " . db_create_in($col, 'g.goods_id');
        }
    }
    if(empty($product_code)){ //long
        $where = "AND (( 1 " . $categories . $keywords . $brand . $min_price . $max_price . $intro . $outstock ." ) ".$tag_where." )";
    }else{
        $where = $product_code;
    }
	$goods_m = '';
    if(isset($goods_ids_str)&&$goods_ids_str!='')
	{
		$goods_m = " and g.goods_id in(".$goods_ids_str.") ";
	}
	if (isset($_REQUEST['tag']) && $_REQUEST['tag'] != '')//熱門 TAG
	{
		 // 1. 获取并安全过滤 tag 参数
		$tag_name = trim($_REQUEST['tag']);
		//$tag_name = json_str_iconv($tag_name); // 处理字符编码
		//$tag_name = mysql_like_quote($tag_name); // 防止 SQL 注入，ECShop 安全函数

		// 2. 查询与该标签关联的所有商品 ID  改   tag  22222
$sql = "SELECT DISTINCT(g.goods_id) " .
       "FROM " . $GLOBALS['ecs']->table('goods_tag') . " gt " .
       "INNER JOIN " . $GLOBALS['ecs']->table('tag') . " t ON gt.tag_id = t.tag_id " .
       "INNER JOIN " . $GLOBALS['ecs']->table('goods') . " g ON gt.goods_id = g.goods_id " .
       "WHERE t.name_zh = '" . $tag_name . "' " . // 根据标签中文名查询
       "AND g.is_delete = 0 AND g.is_on_sale = 1"; // 只查询上架且未删除的商品

		$goods_ids = $GLOBALS['db']->getCol($sql); // 获取商品 ID 数组

		// 3. 根据查询结果构建条件
		if (!empty($goods_ids)) {
			$goods_ids_str = implode(',', $goods_ids); // 将商品 ID 数组转换为逗号分隔的字符串
			$goods_m = " AND g.goods_id IN (" . $goods_ids_str . ") "; // 构建新的查询条件
		} else {
			// 如果没有找到匹配标签的商品，可以返回一个不可能成立的条件以确保不会返回任何商品
		   // $goods_m = " AND 1=0 "; // 或者根据你的需求，保留原 $goods_m 或置空
		}
	}
    /* 获得符合条件的商品总数 */
    $sql   = "SELECT g.cat_id,g.brand_id,g.keywords,g.keywords_en FROM " .$ecs->table('goods'). " AS g ".
        "WHERE g.is_delete = 0 AND g.is_on_sale = 1 AND g.is_alone_sale = 1 $attr_in ".$goods_m.$categories_mew.$brand_id." and g.area_shop_price like '%".$_SESSION['area_rate_id']."%' ".$where;
    //"AND (( 1 " . $categories . $keywords . $brand . $min_price . $max_price . $intro . $outstock ." ) ".$tag_where." )";
    $count_goods = $db->getAll($sql); //这里修改。要获取分类ID集合和商品关键字集合
	
	$count = count($count_goods);
	$goods_max_page = ($count> 0) ? ceil($count / $size) : 1;
	
    if ($page > $goods_max_page&&$type_mes=='goods')//判断商品列表到底了
    {
        http_response_code(404); // 这会使前端的 res.ok 为 false，并进入你 JS 中 404 的处理逻辑
		exit; // 可选，直接退出并返回 404
    }
	// 处理分类ID集合
$cat_ids = array();
// 处理关键字集合（中英文合并）
$all_keywords = array();
$brand_ids = array();  // 新增：品牌ID集合

foreach ($count_goods as $goods) {
    // 收集分类ID
    if ($goods['cat_id']) {
        $cat_ids[] = $goods['cat_id'];
    }
     // 收集品牌ID（排除0值）
    if ($goods['brand_id'] > 0) {  // 只收集有效品牌ID
        $brand_ids[] = (int)$goods['brand_id'];
    }
    
    if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']=='zh-en'&&!empty($goods['keywords_en']))//英文版本
	{
        $en_keywords = explode(',', $goods['keywords_en']);
        $all_keywords = array_merge($all_keywords, $en_keywords);
    }else
	{
		// 处理中文关键字
    if (!empty($goods['keywords'])) {
        $cn_keywords = explode(',', $goods['keywords']);
        $all_keywords = array_merge($all_keywords, $cn_keywords);
    }
	}
}

// 去重并过滤空值
$cat_ids = array_unique(array_filter($cat_ids));
$all_keywords = array_unique(array_filter($all_keywords));
$brand_ids = array_unique(array_filter($brand_ids));  // 品牌ID去重

// 转换为逗号分隔的字符串
$cat_id_string = implode(',', $cat_ids);
$keywords_string = implode(',', $all_keywords);
$brand_id_string = implode(',', $brand_ids);  // 新增：品牌ID字符串



if(isset($cat_id_string)&&$cat_id_string!='')
{
	
// 2. 查询分类信息（关键字和树形结构）
$sql = "SELECT c.cat_id as id, c.cat_name as name, c.keywords,c.keywords_en, c.parent_id 
        FROM " . $ecs->table('category') . " AS c
        WHERE  c.is_show=1 and c.cat_id IN ($cat_id_string) 
        ORDER BY c.parent_id, c.sort_order";

$categories = $db->getAll($sql);

// 3. 处理关键字（去重）
$all_keywords_t = array();
foreach ($categories as $cat) {
    if (!empty($cat['keywords'])) {
		if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']!='zh-tw'&&isset($cat['keywords_en']))
				{
					$cat['keywords'] = $cat['keywords_en'];
				}
				
        $keywords = array_map('trim', explode(' ', $cat['keywords']));
        $all_keywords_t = array_merge($all_keywords_t, $keywords);
    }
}
// 去重并过滤空值
$category_keywords = array_unique(array_filter($all_keywords_t));

// 4. 构建分类树形结构
$category_tree = array();
$temp_categories = array();

// 先存储所有分类
foreach ($categories as $cat) {
    $temp_categories[$cat['id']] = $cat;
}

// 构建层级关系（关键修改：只处理parent_id=0的作为一级分类）
foreach ($temp_categories as &$cat) {
    if ($cat['parent_id'] == 0) {
        // 一级分类
        $cat['children'] = array();
        $category_tree[$cat['id']] = $cat;
    }
}

// 添加二级分类（确保父分类存在且是一级分类）
foreach ($temp_categories as &$cat) {
    if ($cat['parent_id'] != 0 && isset($category_tree[$cat['parent_id']])) {
        $category_tree[$cat['parent_id']]['children'][] = $cat;
    }
}

// 移除没有子分类的children空数组
foreach ($category_tree as &$top_cat) {
    if (empty($top_cat['children'])) {
        unset($top_cat['children']);
    }
}
unset($top_cat); // 释放引用

// 5. 分配模板变量
$smarty->assign('category_keywords', $category_keywords);
$smarty->assign('category_tree', array_values($category_tree));
}
// 获取当前选中的品牌ID
$active_brand_id = isset($_REQUEST['brand_id']) ? intval($_REQUEST['brand_id']) : 0;

// 根据品牌ID字符串查询品牌列表
if (!empty($brand_id_string)) {
    // 判断当前语言
    $lang_s = isset($_SESSION['lang_s']) ? $_SESSION['lang_s'] : 'zh-tw';
    
    if ($lang_s == 'zh-tw') {
        // 中文环境：使用品牌中文名称
        $sql = "SELECT brand_id AS id, brand_name AS name 
                FROM " . $ecs->table('brand') . "
                WHERE is_show = 1 AND brand_id IN ($brand_id_string)
                ORDER BY sort_order ASC, brand_id ASC";
    } else {
        // 英文环境：优先使用英文名称，若为空则 fallback 到中文名称
        $sql = "SELECT brand_id AS id, 
                       IF(TRIM(brand_name_en) != '', brand_name_en, brand_name) AS name 
                FROM " . $ecs->table('brand') . "
                WHERE is_show = 1 AND brand_id IN ($brand_id_string)
                ORDER BY sort_order ASC, brand_id ASC";
    }
    
    $brand_filters = $db->getAll($sql);
} else {
    $brand_filters = array();
}

// 生成不带品牌参数的URL（用于清除品牌筛选）
$self_url_no_brand = preg_replace('/(?:&|\?)brand_id=\d+/', '', $self_url);
$self_url_no_brand = strpos($self_url_no_brand, '?') === false ? 
                     $self_url_no_brand . '?' : 
                     $self_url_no_brand . '&';

// 将数据分配给模板
$smarty->assign(array(
    'brand_filters' => $brand_filters,
    'active_brand_id' => $active_brand_id,
    'self_url_no_brand' => $self_url_no_brand
));



// 在商品列表页或搜索页的PHP文件中添加以下代码

// 定义要显示的属性ID数组
$display_attr_ids = array(5, 6);  // 这里配置要显示的属性ID

// 初始化属性筛选数据
$filters = array();

if (!empty($display_attr_ids)) {
    // 获取当前选中的属性值
    $selected_attrs = array();
    if (isset($_REQUEST['f']) && is_array($_REQUEST['f'])) {
        foreach ($_REQUEST['f'] as $attr_id => $values) {
            $selected_attrs[$attr_id] = array_map('intval', (array)$values);
        }
    }
    
    // 查询属性基本信息
    $attr_id_string = implode(',', $display_attr_ids);
    $sql = "SELECT a.attr_id, a.attr_name 
            FROM " . $ecs->table('attribute') . " AS a 
            WHERE a.attr_id IN ($attr_id_string) 
            ORDER BY a.sort_order, a.attr_id";
    $attributes = $db->getAll($sql);
    
    // 获取每个属性的可选值
    foreach ($attributes as $attr) {
        $attr_id = $attr['attr_id'];
        
        // 查询该属性的所有可选值（使用DISTINCT确保值唯一）
        $sql = "SELECT DISTINCT ga.attr_value, MIN(ga.goods_attr_id) AS primary_id
                FROM " . $ecs->table('goods_attr') . " AS ga
                WHERE ga.attr_id = '$attr_id'
                GROUP BY ga.attr_value
                ORDER BY ga.attr_value";
        $options = $db->getAll($sql);
        
        // 准备属性选项数据
        $attr_options = array();
        $seen_values = array(); // 用于跟踪已添加的属性值
        
        foreach ($options as $opt) {
            // 过滤重复的属性值
            $normalized_value = trim(mb_strtolower($opt['attr_value'], 'UTF-8'));
            
            if (in_array($normalized_value, $seen_values)) {
                continue; // 跳过重复值
            }
            
            $seen_values[] = $normalized_value;
            
            $is_selected = isset($selected_attrs[$attr_id]) && 
                           in_array($opt['primary_id'], $selected_attrs[$attr_id]);
            
            $attr_options[] = array(
                'value' => $opt['primary_id'],
                'text' => $opt['attr_value'],
                'selected' => $is_selected
            );
        }
        
        // 确定默认展开状态（如果有选中的选项则展开）
        $expanded = isset($selected_attrs[$attr_id]) && !empty($selected_attrs[$attr_id]);
        
        // 添加到filters数组
        $filters[] = array(
            'key' => $attr_id,
            'label' => $attr['attr_name'],
            'expanded' => $expanded,
            'options' => $attr_options
        );
    }
    
    // 生成不带属性参数的URL（修复正则表达式）
    $self_url_no_attrs = $self_url;
    foreach ($display_attr_ids as $attr_id) {
        // 使用正确的正则表达式模式匹配属性参数
        $self_url_no_attrs = preg_replace(
            '/([?&])f$$'.$attr_id.'$$=[^&]*&?/', 
            '$1', 
            $self_url_no_attrs
        );
        
        // 移除可能残留的重复连接符
        $self_url_no_attrs = str_replace('&&', '&', $self_url_no_attrs);
    }
    
    // 清理URL末尾的&或?
    $self_url_no_attrs = rtrim($self_url_no_attrs, '&?');
    
    // 如果只剩下基础URL，确保没有问号
    if (strpos($self_url_no_attrs, '?') === false && strpos($self_url_no_attrs, '&') !== false) {
        $self_url_no_attrs = preg_replace('/&.*/', '', $self_url_no_attrs);
    }
    
    // 分配给模板
    $smarty->assign('self_url_no_attrs', $self_url_no_attrs);
}

// 将属性筛选数据分配给模板
$smarty->assign('filters', $filters);

// 添加清除筛选按钮需要的变量
$smarty->assign('has_selected_attrs', !empty($selected_attrs));



// 分配给模板
$smarty->assign('goods_keywords', $all_keywords); // 已处理为数组
//$smarty->assign('cat_ids', $cat_ids); // 分类ID数组
//$smarty->assign('cat_id_string', $cat_id_string); // 分类ID字符串
	
	$count = count($count_goods);
	$goods_count = $count;
    $max_page = ($count> 0) ? ceil($count / 5) : 1;
    if ($page > $max_page)
    {
        $page = $max_page;
    }
    $smarty->assign('max_page',       $max_page);
	if(isset($sortnew)) // 重新排序
{
    switch($sortnew) {
        case 'new': // 最新商品（is_new=1的优先显示）
            $sort = 'g.is_new DESC, g.add_time'; // 先按新品标志，再按上架时间
            $order = 'DESC';
            break;
            
        case 'hot': // 最热门（is_hot=1的优先显示）
            $sort = 'g.is_hot '; // 先按热销标志，再按销量
            $order = 'DESC';
            break;
            
        case 'price_asc': // 價格低→高
            $sort = 'IF(g.promote_price > 0 AND g.promote_start_date <= '.time().' AND g.promote_end_date >= '.time().', g.promote_price, IFNULL(mp.user_price, g.shop_price * '.$_SESSION['discount'].'))';
            $order = 'ASC';
            break;
            
        case 'price_desc': // 價格高→低
            $sort = 'IF(g.promote_price > 0 AND g.promote_start_date <= '.time().' AND g.promote_end_date >= '.time().', g.promote_price, IFNULL(mp.user_price, g.shop_price * '.$_SESSION['discount'].'))';
            $order = 'DESC';
            break;
            
       
    }
}
else {
    
}
    /* 查询商品 */
    $sql = "SELECT g.goods_id, g.goods_name,g.goods_name_en,g.keywords,g.keywords_en,g.cat_id,g.goods_brief_en, g.market_price,g.is_shipping, g.online_sale_z, g.is_new, g.is_best, g.is_hot, g.online_sale, g.shop_price AS org_price, ".
                "IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS shop_price, ".
                "g.promote_price, g.promote_start_date, g.promote_end_date, g.goods_thumb, g.goods_img, g.goods_brief, g.goods_type ".
            "FROM " .$ecs->table('goods'). " AS g ".
            "LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
                    "ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' ".
            "WHERE g.is_delete = 0 AND g.is_on_sale = 1 AND g.is_alone_sale = 1 $attr_in ".$goods_m.$categories_mew.$brand_id." and g.area_shop_price like '%".$_SESSION['area_rate_id']."%' ".$where.
        //"AND (( 1 " . $categories . $keywords . $brand . $min_price . $max_price . $intro . $outstock ." ) ".$tag_where." )";
            "ORDER BY $sort $order";
  
    $res = $db->SelectLimit($sql, 8, ($page - 1) * 8);
	$facebook_string = '';
    $arr = array();
	$goods_ids_for_batch = array();
	// dl_pd（代理标记）仅与当前用户相关，取一次即可
	$dl_pd = 0;
	if (!empty($_SESSION['user_id']))
	{
		$sql_dl = "SELECT r.dl_pd FROM " . $GLOBALS['ecs']->table('user_rank') . " AS r, " . $GLOBALS['ecs']->table('users') . " AS u" .
			" WHERE u.user_rank = r.rank_id AND u.user_id = " . intval($_SESSION['user_id']);
		$dl_pd = intval($GLOBALS['db']->getOne($sql_dl));
	}
	
    while ($row = $db->FetchRow($res))
    {
    	if(empty($row['goods_id']))
    	{
    		
    		continue;
    	}
    	$facebook_string = $facebook_string.'"'.$row['goods_id'].'",';
    	
        
		$arr[$row['goods_id']]['goods_brief']   = $row['goods_brief'];
        $arr[$row['goods_id']]['goods_id']      = $row['goods_id'];
        $arr[$row['goods_id']]['online_sale_z']      = $row['online_sale_z'];
        $online_sale_arr = $row['online_sale'] ? explode(',', $row['online_sale'])  : '';

        if($online_sale_arr)
        {
            if (in_array($_SESSION['area_rate_id'], $online_sale_arr))
            {
                $arr[$row['goods_id']]['online_sale_display'] = 1;
            }
        }

        if($display == 'grid')
        {
            $arr[$row['goods_id']]['goods_name']    = $row['goods_name'];
        }
        else
        {
            $arr[$row['goods_id']]['goods_name'] = $row['goods_name'];
        }
		
		if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']=='zh-en'&&isset($row['goods_brief_en']))//英文版本
	{
			
		 $arr[$row['goods_id']]['goods_brief']    = $row['goods_brief_en'];
	}else
	{
		
		 $arr[$row['goods_id']]['goods_brief']    = $row['goods_brief'];
	}
				if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']=='zh-en'&&isset($row['keywords_en']))//英文版本
	{
			
		 $arr[$row['goods_id']]['keywords']    = $row['keywords_en'];
	}else
	{
		
		 $arr[$row['goods_id']]['keywords']    = $row['keywords'];
	}
	if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']=='zh-en'&&isset($row['goods_name_en']))//英文版本
	{
		
		 $arr[$row['goods_id']]['goods_name']    = $row['goods_name_en'];
	}else
	{
		
		 $arr[$row['goods_id']]['goods_name']    = $row['goods_name'];
	}


	
        $arr[$row['goods_id']]['type']          = $row['goods_type'];
        $arr[$row['goods_id']]['is_shipping']          = $row['is_shipping'];
       // $arr[$row['goods_id']]['market_price']  = price_format($row['market_price']);
        
       

        // 相册 / 规格 / 地区价 改为循环结束后批量回填
        $arr[$row['goods_id']]['gallery'] = array();
        $arr[$row['goods_id']]['specification'] = array();

       
        
        
        // 地区价（shop/market）循环结束后批量回填
        $arr[$row['goods_id']]['shop_price_c'] = 0;
        $arr[$row['goods_id']]['shop_price'] = '';
        $arr[$row['goods_id']]['market_price'] = '';
        
        $min_price = get_goods_price_small($row['goods_id']);
        $arr[$row['goods_id']]['min_price'] = $min_price;
        // 先按普通格式生成，是否 HKD 后面批量拿到 dl_goods 后再调整
        $arr[$row['goods_id']]['min_price_format'] = ($min_price > 0) ? price_format($min_price) : 0;

       
        $arr[$row['goods_id']]['goods_thumb']   = get_image_path($row['goods_id'], $row['goods_thumb'], true);
        $arr[$row['goods_id']]['goods_img']     = get_image_path($row['goods_id'], $row['goods_img']);
        $arr[$row['goods_id']]['url']           = build_uri('goods', array('gid' => $row['goods_id']), $row['goods_name']);
		$goods_ids_for_batch[] = intval($row['goods_id']);
        $sql = "SELECT COUNT(*) AS total_order, SUM(g.goods_number) AS total_goods " .
        		"FROM " . $GLOBALS['ecs']->table('order_info') . " AS o, " .
        		$GLOBALS['ecs']->table('order_goods') . " AS g " .
        		" WHERE o.order_id = g.order_id " .
        		" AND g.goods_id ='".$row['goods_id'] ." and g.area_shop_price like '%".$_SESSION['area_rate_id']."%' ".
        		"' AND (order_status = '" . OS_CONFIRMED . "' OR order_status = '" . OS_UNCONFIRMED . "' OR order_status = '5')";
        $rest = $GLOBALS['db']->getRow($sql);
        $arr[$row['goods_id']]['total_order'] = $rest['total_order'];
        if(empty($rest['total_goods']))
        {
        	$rest['total_goods'] = 0;
        }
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
        $arr[$row['goods_id']]['total_goods'] = $rest['total_goods'];
    }

	// === 批量回填：dl_goods / 价格 / 相册 / 规格（避免 N+1） ===
	$goods_ids_for_batch = array_values(array_unique(array_filter($goods_ids_for_batch)));
	if (!empty($goods_ids_for_batch)) {
		// dl_goods 批量取
		$dl_goods_map = array();
		$sql_dlg = "SELECT goods_id, dl_goods FROM " . $GLOBALS['ecs']->table('goods') . " WHERE goods_id " . db_create_in($goods_ids_for_batch);
		$dlg_rows = $GLOBALS['db']->getAll($sql_dlg);
		foreach ($dlg_rows as $r) {
			$dl_goods_map[intval($r['goods_id'])] = intval($r['dl_goods']);
		}

		// 价格批量取（当前地区 + 香港 4），shop_price / market_price
		$area_rate_id = isset($_SESSION['area_rate_id']) ? intval($_SESSION['area_rate_id']) : 0;
		$need_rates = array();
		if ($area_rate_id > 0) $need_rates[] = $area_rate_id;
		$need_rates[] = 4;
		$need_rates = array_values(array_unique(array_filter($need_rates)));

		$price_map = array(); // [rate][type][goods_id] => price
		if (!empty($need_rates)) {
			$sql_price = "SELECT goods_id, areaid_rate, price_type, price
				FROM " . $GLOBALS['ecs']->table('price_area') . "
				WHERE areaid = 0
				  AND price_type IN ('shop_price','market_price')
				  AND areaid_rate " . db_create_in($need_rates) . "
				  AND goods_id " . db_create_in($goods_ids_for_batch);
			$pr_rows = $GLOBALS['db']->getAll($sql_price);
			foreach ($pr_rows as $pr) {
				$r = intval($pr['areaid_rate']);
				$t = (string)$pr['price_type'];
				$g = intval($pr['goods_id']);
				if (!isset($price_map[$r])) $price_map[$r] = array();
				if (!isset($price_map[$r][$t])) $price_map[$r][$t] = array();
				$price_map[$r][$t][$g] = $pr['price'];
			}
		}

		// 相册批量取（纯 URL 数组）
		$gallery_map = get_goods_gallery_urls_batch($goods_ids_for_batch);

		// 规格批量取（用于 goods_card.lbi）
		$spec_map = get_goods_properties_two_batch($goods_ids_for_batch, $_SESSION['lang_s'], $area_rate_id);

		foreach ($goods_ids_for_batch as $gid) {
			if (!isset($arr[$gid])) continue;

			$dl_goods = isset($dl_goods_map[$gid]) ? intval($dl_goods_map[$gid]) : 0;
			$use_hk = ($dl_pd == 1 && $dl_goods == 1);
			$rate = $use_hk ? 4 : $area_rate_id;

			$shop_raw = isset($price_map[$rate]['shop_price'][$gid]) ? floatval($price_map[$rate]['shop_price'][$gid]) : 0;
			$market_raw = isset($price_map[$rate]['market_price'][$gid]) ? floatval($price_map[$rate]['market_price'][$gid]) : 0;

			$arr[$gid]['shop_price_c'] = $shop_raw;
			if ($use_hk) {
				$arr[$gid]['shop_price'] = $shop_raw > 0 ? ('HKD $ ' . $shop_raw) : '';
				$arr[$gid]['market_price'] = $market_raw > 0 ? ('HKD $ ' . $market_raw) : '';
				// 最低价显示为 HKD（与旧逻辑一致）
				if (!empty($arr[$gid]['min_price']) && floatval($arr[$gid]['min_price']) > 0) {
					$arr[$gid]['min_price_format'] = 'HKD $ ' . floatval($arr[$gid]['min_price']);
				}
			} else {
				$arr[$gid]['shop_price'] = $shop_raw > 0 ? price_format($shop_raw) : $arr[$gid]['shop_price'];
				$arr[$gid]['market_price'] = $market_raw > 0 ? price_format($market_raw) : $arr[$gid]['market_price'];
			}

			$arr[$gid]['gallery'] = isset($gallery_map[$gid]) ? $gallery_map[$gid] : array();
			$arr[$gid]['specification'] = isset($spec_map[$gid]) ? $spec_map[$gid] : array();
		}
	}


	$smarty->assign('product_results', $arr);
	
	$arrs = array();
	// 处理商品数据
foreach ($arr as $goods) {
    $arrs[] = array(
        'type' => 'goods',
        'goods_id' => $goods['goods_id'],
        'goods_name' => $goods['goods_name'],
		'keywords' => $goods['keywords'],
		'url' => $goods['url'],
        // 其他需要保留的商品字段...
		'specification'=> $goods['specification'],
        'shop_price' => $goods['shop_price'],
		 'promote_price' => $goods['min_price_format'],
        'goods_thumb' => $goods['goods_thumb']
    );
}

//------------------------------------------------------------------------------文章-------------------------

// 查询文章列表
$sql = 'SELECT * 
        FROM ' . $GLOBALS['ecs']->table('article') . '
        WHERE is_open = 1 and '."(title LIKE '%" . addslashes($keywords_kw) . "%' OR keywords LIKE '%" . addslashes($keywords_kw) . "%'" . " OR keywords_en LIKE '%" . addslashes($keywords_kw) . "%'" . " OR title_en LIKE '%" . addslashes($keywords_kw) . "%') " .
        'ORDER BY add_time DESC 
        ';
        //" WHERE (title LIKE '%" . addslashes($kw) . "%' OR keywords LIKE '%" . addslashes($kw) . "%')";
$res = $db->SelectLimit($sql, 8, ($page - 1) * 8);
$articles_arr = array();

// 收集所有文章ID
$article_ids = array_column($res, 'article_id');

$count_article_ids = count($article_ids); //判断文章是否还有数据


if ($page > $goods_max_page&&$type_mes=='all'&&$count_article_ids==0)//判断商品+文章列表到底了
    {
        http_response_code(404); // 这会使前端的 res.ok 为 false，并进入你 JS 中 404 的处理逻辑
		exit; // 可选，直接退出并返回 404
    }
	
if ($count_article_ids==0&&$type_mes=='articles')//判断文章列表到底了
    {
        http_response_code(404); // 这会使前端的 res.ok 为 false，并进入你 JS 中 404 的处理逻辑
		exit; // 可选，直接退出并返回 404
    }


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
$article_keywords = array();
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
    // 创建文章项
    $articleData = [
        'id' => $article_id,
		'uid' => $row['author'],
        'title' => $row['title'],
		'name' =>$author_mes['user_name'],
		'keywords1' =>$row['keywords'],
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
			$article_keywords[] = $kw; // 添加到全局数组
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
			$article_keywords[] = $kwe; // 添加到全局数组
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

$smarty->assign('article_keywords', array_unique($article_keywords));
// 分配变量到模板
$smarty->assign('article_results', $articles_arr);
//------------------------------------------------------------------------------文章-----------------------------
//处理文章数据
	// 处理商品数据
foreach ($articles_arr as $articles) {
    $arrs[] = array(
        'type' => 'article',
        'id' => $articles['id'],
		'title' => $articles['title'],
        'keywords' => $articles['keywords'],
		'keywords2' => $articles['keywords2'],
        // 其他需要保留的商品字段...
		'related_goods'=> $articles['related_goods'],
        'img' => $articles['img'],
		'image' => $articles['image'],
		'author' => $articles['author'],
		'add_time' => $articles['add_time'],
		'url' => $articles['url'],
        'main' => $articles['main']
    );
}

// 在渲染 HTML 之前，创建一个变量来保存所有卡片
$html = [];

if ($type_mes === 'goods') {
    foreach ($arrs as $goods) {
        $smarty->assign('goods', $goods);
        // 直接渲染卡片内容，不包裹容器
        $html[] = $smarty->fetch('library/goods_card.lbi');
    }
} elseif ($type_mes === 'articles') {
    foreach ($arrs as $article) {
        $smarty->assign('article', $article);
        // 直接渲染卡片内容，不包裹容器
        $html[] = $smarty->fetch('library/articles_card.lbi');
    }
} elseif ($type_mes === 'all') {
    foreach ($arrs as $row) {
        if ($row['type'] == 'goods') {
            $smarty->assign('goods', $row);
            $html[] = $smarty->fetch('library/goods_card.lbi');
        } elseif ($row['type'] == 'article') {
            $smarty->assign('article', $row);
            $html[] = $smarty->fetch('library/articles_card.lbi');
        }
    }
}

// 为每个卡片包裹容器并输出
$output = '';
foreach ($html as $card) {
    $output .= '<div class="masonry-item">' . $card . '</div>';
}

echo $output;

    
   
}
/*------------------------------------------------------ */
//-- 搜索结果
/*------------------------------------------------------ */
else
{
    $_REQUEST['keywords']   = !empty($_REQUEST['keywords'])   ? htmlspecialchars(trim($_REQUEST['keywords']))     : '';
    $_REQUEST['brand']      = !empty($_REQUEST['brand'])      ? intval($_REQUEST['brand'])      : 0;
    $_REQUEST['category']   = !empty($_REQUEST['category'])   ? intval($_REQUEST['category'])   : 0;
    $_REQUEST['min_price']  = !empty($_REQUEST['min_price'])  ? intval($_REQUEST['min_price'])  : 0;
    $_REQUEST['max_price']  = !empty($_REQUEST['max_price'])  ? intval($_REQUEST['max_price'])  : 0;
    $_REQUEST['goods_type'] = !empty($_REQUEST['goods_type']) ? intval($_REQUEST['goods_type']) : 0;
    $_REQUEST['sc_ds']      = !empty($_REQUEST['sc_ds']) ? intval($_REQUEST['sc_ds']) : 0;
    $_REQUEST['outstock']   = !empty($_REQUEST['outstock']) ? 1 : 0;
	$_REQUEST['tag']   = !empty($_REQUEST['tag']) ? $_REQUEST['tag'] : '';
	$_REQUEST['tab']   = !empty($_REQUEST['tab']) ? $_REQUEST['tab'] : 'all';
    $action = '';
    if (isset($_REQUEST['action']) && $_REQUEST['action'] == 'form')
    {
        /* 要显示高级搜索栏 */
        $adv_value['keywords']  = htmlspecialchars(stripcslashes($_REQUEST['keywords']));
        $adv_value['brand']     = $_REQUEST['brand'];
        $adv_value['min_price'] = $_REQUEST['min_price'];
        $adv_value['max_price'] = $_REQUEST['max_price'];
        $adv_value['category']  = $_REQUEST['category'];

        $attributes = get_seachable_attributes($_REQUEST['goods_type']);

        /* 将提交数据重新赋值 */
        foreach ($attributes['attr'] AS $key => $val)
        {
            if (!empty($_REQUEST['attr'][$val['id']]))
            {
                if ($val['type'] == 2)
                {
                    $attributes['attr'][$key]['value']['from'] = !empty($_REQUEST['attr'][$val['id']]['from']) ? htmlspecialchars(stripcslashes(trim($_REQUEST['attr'][$val['id']]['from']))) : '';
                    $attributes['attr'][$key]['value']['to']   = !empty($_REQUEST['attr'][$val['id']]['to'])   ? htmlspecialchars(stripcslashes(trim($_REQUEST['attr'][$val['id']]['to'])))   : '';
                }
                else
                {
                    $attributes['attr'][$key]['value'] = !empty($_REQUEST['attr'][$val['id']]) ? htmlspecialchars(stripcslashes(trim($_REQUEST['attr'][$val['id']]))) : '';
                }
            }
        }
        if ($_REQUEST['sc_ds'])
        {
            $smarty->assign('scck',            'checked');
        }
        $smarty->assign('adv_val',             $adv_value);
        $smarty->assign('goods_type_list',     $attributes['cate']);
        $smarty->assign('goods_attributes',    $attributes['attr']);
        $smarty->assign('goods_type_selected', $_REQUEST['goods_type']);
        $smarty->assign('cat_list',            cat_list(0, $adv_value['category'], true, 2, false));
        $smarty->assign('brand_list',          get_brand_list());
        $smarty->assign('action',              'form');
        $smarty->assign('use_storage',          $_CFG['use_storage']);

        $action = 'form';
    }
	$keywords_kw = $_REQUEST['keywords'];
    //判断搜索的是否条码 long
    if(!empty($_REQUEST['keywords'])){
        $sql = "select count(*) from ".$GLOBALS['ecs']->table('products')." where product_sn_code = '".$_REQUEST['keywords']."'";
        //是条码加入购物车
        if($GLOBALS['db']->getOne($sql)){
            $sql = "select * from ".$GLOBALS['ecs']->table('products')." where areaid = 0 and product_sn_code = '".$_REQUEST['keywords']."'";
            $rec = $GLOBALS['db']->getRow($sql);
            $attr = explode('|',$rec['goods_attr']);
            $_REQUEST['attr'] = $attr;
        }
    }

    /* 初始化搜索条件 */
    $keywords  = '';
    $tag_where = '';
    $product_code = '';//条码查找
    if (!empty($_REQUEST['keywords']))
    {
        //long
        $sql = "select count(*) from ".$GLOBALS['ecs']->table('products')." where areaid = 0 and  product_sn_code = '".$_REQUEST['keywords']."'";
        if($GLOBALS['db']->getOne($sql)){
            $sql = "select goods_id from ".$GLOBALS['ecs']->table('products')." where areaid = 0 and product_sn_code = '".$_REQUEST['keywords']."'";
            $re = $GLOBALS['db']->getAll($sql);
            $pr=array();
            foreach($re as $k=>$v){
                $pr[]=$v['goods_id'];
            }
            $pro = implode(',', $pr);
            $product_code = 'and g.goods_id in ('.$pro.') ';
        }
        $sql = "select count(*) from ".$GLOBALS['ecs']->table('products')." where areaid = 0 and  product_sn = '".$_REQUEST['keywords']."'";
        
        if($GLOBALS['db']->getOne($sql)){
        	$sql = "select goods_id from ".$GLOBALS['ecs']->table('products')." where areaid = 0 and product_sn = '".$_REQUEST['keywords']."'";
        	$re = $GLOBALS['db']->getAll($sql);
        	$pr=array();
        	foreach($re as $k=>$v){
        		$pr[]=$v['goods_id'];
        	}
        	$pro = implode(',', $pr);
        	$product_code = 'and g.goods_id in ('.$pro.') ';
        }
       
        //如果是
        $arr = array();
        if (stristr($_REQUEST['keywords'], ' AND ') !== false)
        {
            /* 检查关键字中是否有AND，如果存在就是并 */
            $arr        = explode('AND', $_REQUEST['keywords']);
            $operator   = " AND ";
        }
        elseif (stristr($_REQUEST['keywords'], ' OR ') !== false)
        {
            /* 检查关键字中是否有OR，如果存在就是或 */
            $arr        = explode('OR', $_REQUEST['keywords']);
            $operator   = " OR ";
        }
        elseif (stristr($_REQUEST['keywords'], ' + ') !== false)
        {
            /* 检查关键字中是否有加号，如果存在就是或 */
            $arr        = explode('+', $_REQUEST['keywords']);
            $operator   = " OR ";
        }
        else
        {
            /* 检查关键字中是否有空格，如果存在就是并 */
            $arr        = explode(' ', $_REQUEST['keywords']);
            $operator   = " AND ";
        }

        $keywords = 'AND (';
        $goods_ids = array();
        foreach ($arr AS $key => $val)
        {
            if ($key > 0 && $key < count($arr) && count($arr) > 1)
            {
                $keywords .= $operator;
            }
            $val        = mysql_like_quote(trim($val));
            $sc_dsad    = $_REQUEST['sc_ds'] ? " OR goods_desc LIKE '%$val%'" : '';
            $keywords  .= "(goods_name_en LIKE '%$val%' OR goods_name LIKE '%$val%' OR goods_sn LIKE '%$val%' OR keywords LIKE '%$val%' $sc_dsad)";
			//tag  3333
            $sql = 'SELECT DISTINCT gt.goods_id 
        FROM ' . $ecs->table('goods_tag') . ' AS gt
        INNER JOIN ' . $ecs->table('tag') . ' AS t ON gt.tag_id = t.tag_id
        WHERE CONCAT(
            IFNULL(t.tag_code, \'\'), 
            IFNULL(t.name_zh, \'\'), 
            IFNULL(t.name_en, \'\'), 
            IFNULL(t.prefix_code, \'\'), 
            IFNULL(t.keywords, \'\'), 
            IFNULL(t.admin_note, \'\'), 
            IFNULL(t.display_label, \'\')
        ) LIKE \'%' . $val . '%\'
        AND t.is_enabled = 1';
            $res = $db->query($sql);
            while ($row = $db->FetchRow($res))
            {
                $goods_ids[] = $row['goods_id'];
            }

            $db->autoReplace($ecs->table('keywords'), array('date' => local_date('Y-m-d'),
                'searchengine' => 'ecshop', 'keyword' => addslashes(str_replace('%', '', $val)), 'count' => 1), array('count' => 1));
        }
        $keywords .= ')';

        $goods_ids = array_unique($goods_ids);
        $tag_where = implode(',', $goods_ids);
		
        if (!empty($tag_where))
        {
            $tag_where = 'OR g.goods_id ' . db_create_in($tag_where);
        }
    }

    $category   = !empty($_REQUEST['category']) ? intval($_REQUEST['category'])        : 0;
    $categories = ($category > 0)               ? ' AND ' . get_children($category)    : '';
	$cat_id = !empty($_REQUEST['cat_id']) ? intval($_REQUEST['cat_id'])        : 0;
	$categories_mew = ($cat_id > 0)               ? ' AND ' . get_children($cat_id)    : '';
	
    $brand      = $_REQUEST['brand']            ? " AND brand_id = '$_REQUEST[brand]'" : '';
	$brand_id      = $_REQUEST['brand_id']            ? " AND g.brand_id = '$_REQUEST[brand_id]'" : '';
	
	// 支持的属性列表
$supported_attrs = [5, 6]; // 可以扩展更多属性

// 收集所有支持的属性筛选值
$attr_filters = [];

foreach ($supported_attrs as $attr_id) {
    if (!empty($_REQUEST['f']) && isset($_REQUEST['f'][$attr_id]) && is_array($_REQUEST['f'][$attr_id])) {
        // 安全过滤
        $values = array_map('intval', $_REQUEST['f'][$attr_id]);
        $values = array_filter($values);
        
        if (!empty($values)) {
            $attr_filters[$attr_id] = $values;
        }
    }
}

// 初始化商品ID数组
$goods_ids = [];

// 如果有任何筛选条件
if (!empty($attr_filters)) {
    
    
    // 第一步：获取属性值ID对应的实际值
    $all_value_ids = [];
    foreach ($attr_filters as $attr_id => $values) {
        $all_value_ids = array_merge($all_value_ids, $values);
    }
    
    // 安全过滤值ID
    $filtered_value_ids = array_unique(array_map('intval', $all_value_ids));
    $filtered_value_ids = array_filter($filtered_value_ids);
    
 
    $value_ids_str = implode(',', $filtered_value_ids);
    
    // 查询属性值对应的实际值
    $attr_values = [];
    $sql_values = "SELECT goods_attr_id, attr_value 
                  FROM " . $GLOBALS['ecs']->table('goods_attr') . "
                  WHERE goods_attr_id IN ($value_ids_str)";
   
    // 记录日志
   // file_put_contents('filter_log.txt', "[".date('Y-m-d H:i:s')."] Values SQL: $sql_values\n", FILE_APPEND);
    
    $result_values = $GLOBALS['db']->query($sql_values);
    
    while ($row = $GLOBALS['db']->fetchRow($result_values)) {
        // 转义特殊字符防止SQL注入
        $attr_values[$row['goods_attr_id']] = addslashes($row['attr_value']);
    }
    
    // 第二步：构建商品查询SQL
    $sql = "SELECT DISTINCT g.goods_id 
            FROM " . $GLOBALS['ecs']->table('goods') . " AS g
            JOIN " . $GLOBALS['ecs']->table('goods_attr') . " AS ga ON g.goods_id = ga.goods_id
            WHERE g.is_delete = 0 AND g.is_on_sale = 1 AND (";
    
    $conditions = [];
    
    // 为每个属性构建条件
    foreach ($attr_filters as $attr_id => $values) {
        $value_conditions = [];
        
        foreach ($values as $value_id) {
            // 检查是否有对应的属性值
            if (isset($attr_values[$value_id])) {
                $actual_value = $attr_values[$value_id];
                $value_conditions[] = "ga.attr_value = '$actual_value'";
            }
        }
        
        if (!empty($value_conditions)) {
            $conditions[] = "(ga.attr_id = $attr_id AND (" . implode(" OR ", $value_conditions) . "))";
        }
    }
    
  
    
    // 合并条件（使用OR连接）
    $sql .= implode(" OR ", $conditions);
    $sql .= ")";
    
   
    
    // 执行查询
    $result = $GLOBALS['db']->query($sql);
    
    // 提取商品ID
    while ($row = $GLOBALS['db']->fetchRow($result)) {
        $goods_ids[] = $row['goods_id'];
    }
    
    // 返回商品ID字符串
    $goods_ids_str = empty($goods_ids) ? '' : implode(',', $goods_ids);
}


	
    $outstock   = !empty($_REQUEST['outstock']) ? " AND g.goods_number > 0 "           : '';

    $min_price  = $_REQUEST['min_price'] != 0                               ? " AND g.shop_price >= '$_REQUEST[min_price]'" : '';
    $max_price  = $_REQUEST['max_price'] != 0 || $_REQUEST['min_price'] < 0 ? " AND g.shop_price <= '$_REQUEST[max_price]'" : '';

    /* 排序、显示方式以及类型 */
    $default_display_type = $_CFG['show_order_type'] == '0' ? 'list' : ($_CFG['show_order_type'] == '1' ? 'grid' : 'text');
    $default_sort_order_method = $_CFG['sort_order_method'] == '0' ? 'DESC' : 'ASC';
    $default_sort_order_type   = $_CFG['sort_order_type'] == '0' ? 'goods_id' : ($_CFG['sort_order_type'] == '1' ? 'shop_price' : 'last_update');
	$sortnew = !empty($_REQUEST['sort_new'])   ? htmlspecialchars(trim($_REQUEST['sort_new']))     : '';
	$smarty->assign('sortnew',          $sortnew);
    $sort = (isset($_REQUEST['sort'])  && in_array(trim(strtolower($_REQUEST['sort'])), array('goods_id', 'shop_price', 'last_update'))) ? trim($_REQUEST['sort'])  : $default_sort_order_type;
    $order = (isset($_REQUEST['order']) && in_array(trim(strtoupper($_REQUEST['order'])), array('ASC', 'DESC'))) ? trim($_REQUEST['order']) : $default_sort_order_method;
    $display  = (isset($_REQUEST['display']) && in_array(trim(strtolower($_REQUEST['display'])), array('list', 'grid', 'text'))) ? trim($_REQUEST['display'])  : (isset($_SESSION['display_search']) ? $_SESSION['display_search'] : $default_display_type);

    $_SESSION['display_search'] = $display;

    $page       = !empty($_REQUEST['page'])  && intval($_REQUEST['page'])  > 0 ? intval($_REQUEST['page'])  : 1;
    $size       = 8;

    $intromode = '';    //方式，用于决定搜索结果页标题图片

    if (!empty($_REQUEST['intro']))
    {
        switch ($_REQUEST['intro'])
        {
            case 'best':
                $intro   = ' AND g.is_best = 1';
                $intromode = 'best';
                $ur_here = $_LANG['best_goods'];
                break;
            case 'new':
                $intro   = ' AND g.is_new = 1';
                $intromode ='new';
                $ur_here = $_LANG['new_goods'];
                break;
            case 'hot':
                $intro   = ' AND g.is_hot = 1';
                $intromode = 'hot';
                $ur_here = $_LANG['hot_goods'];
                break;
            case 'promotion':
                $time    = gmtime();
                $intro   = " AND g.promote_price > 0 AND g.promote_start_date <= '$time' AND g.promote_end_date >= '$time'";
                $intromode = 'promotion';
                $ur_here = $_LANG['promotion_goods'];
                break;
            default:
                $intro   = '';
        }
    }
    else
    {
        $intro = '';
    }

    if (empty($ur_here)&&isset($_SESSION['lang_s'])&&$_SESSION['lang_s']=='zh-en')
    {
        $ur_here = 'Product Search';
    }elseif(empty($ur_here))
	{
		$ur_here = $_LANG['search_goods'];
	}

    /*------------------------------------------------------ */
    //-- 属性检索
    /*------------------------------------------------------ */
    $attr_in  = '';
    $attr_num = 0;
    $attr_url = '';
    $attr_arg = array();

    if (!empty($_REQUEST['attr']))
    {
        $sql = "SELECT goods_id, COUNT(*) AS num FROM " . $ecs->table("goods_attr") . " WHERE 0 ";
        foreach ($_REQUEST['attr'] AS $key => $val)
        {
            if (is_not_null($val) && is_numeric($key))
            {
                $attr_num++;
                $sql .= " OR (1 ";

                if (is_array($val))
                {
                    $sql .= " AND attr_id = '$key'";

                    if (!empty($val['from']))
                    {
                        $sql .= is_numeric($val['from']) ? " AND attr_value >= " . floatval($val['from'])  : " AND attr_value >= '$val[from]'";
                        $attr_arg["attr[$key][from]"] = $val['from'];
                        $attr_url .= "&amp;attr[$key][from]=$val[from]";
                    }

                    if (!empty($val['to']))
                    {
                        $sql .= is_numeric($val['to']) ? " AND attr_value <= " . floatval($val['to']) : " AND attr_value <= '$val[to]'";
                        $attr_arg["attr[$key][to]"] = $val['to'];
                        $attr_url .= "&amp;attr[$key][to]=$val[to]";
                    }
                }
                else
                {
                    /* 处理选购中心过来的链接 */
                    $sql .= isset($_REQUEST['pickout']) ? " AND attr_id = '$key' AND attr_value = '" . $val . "' " : " AND attr_id = '$key' AND attr_value LIKE '%" . mysql_like_quote($val) . "%' ";
                    $attr_url .= "&amp;attr[$key]=$val";
                    $attr_arg["attr[$key]"] = $val;
                }

                $sql .= ')';
            }
        }

        /* 如果检索条件都是无效的，就不用检索 */
        if ($attr_num > 0)
        {
            $sql .= " GROUP BY goods_id HAVING num = '$attr_num'";
			
            $row = $db->getCol($sql);
            if (count($row))
            {
                $attr_in = " AND " . db_create_in($row, 'g.goods_id');
            }
            else
            {
                //$attr_in = " AND 0 ";
            }
        }
    }
    elseif (isset($_REQUEST['pickout']))
    {
        /* 从选购中心进入的链接 */
        $sql = "SELECT DISTINCT(goods_id) FROM " . $ecs->table('goods_attr');
        $col = $db->getCol($sql);
        //如果商店没有设置商品属性,那么此检索条件是无效的
        if (!empty($col))
        {
            $attr_in = " AND " . db_create_in($col, 'g.goods_id');
        }
    }
    if(empty($product_code)){ //long
        $where = "AND (( 1 " . $categories . $keywords . $brand . $min_price . $max_price . $intro . $outstock ." ) ".$tag_where." )";
    }else{
        $where = $product_code;
    }
	$goods_m = '';
    if(isset($goods_ids_str)&&$goods_ids_str!='')
	{
		$goods_m = " and g.goods_id in(".$goods_ids_str.") ";
	}
	
	if (isset($_REQUEST['tag']) && $_REQUEST['tag'] != '')//熱門 TAG
	{
		 // 1. 获取并安全过滤 tag 参数
		$tag_name = trim($_REQUEST['tag']);
		//$tag_name = json_str_iconv($tag_name); // 处理字符编码
		//$tag_name = mysql_like_quote($tag_name); // 防止 SQL 注入，ECShop 安全函数

		// 2. 查询与该标签关联的所有商品 ID 改tag 444444444444
$sql = "SELECT DISTINCT(g.goods_id) " .
       "FROM " . $GLOBALS['ecs']->table('goods_tag') . " gt " .
       "INNER JOIN " . $GLOBALS['ecs']->table('tag') . " t ON gt.tag_id = t.tag_id " .
       "INNER JOIN " . $GLOBALS['ecs']->table('goods') . " g ON gt.goods_id = g.goods_id " .
       "WHERE t.name_zh = '" . $tag_name . "' " . // 根据标签中文名查询
       "AND g.is_delete = 0 AND g.is_on_sale = 1"; // 只查询上架且未删除的商品

		$goods_ids = $GLOBALS['db']->getCol($sql); // 获取商品 ID 数组

		// 3. 根据查询结果构建条件
		if (!empty($goods_ids)) {
			$goods_ids_str = implode(',', $goods_ids); // 将商品 ID 数组转换为逗号分隔的字符串
			$goods_m = " AND g.goods_id IN (" . $goods_ids_str . ") "; // 构建新的查询条件
		} else {
			// 如果没有找到匹配标签的商品，可以返回一个不可能成立的条件以确保不会返回任何商品
		   // $goods_m = " AND 1=0 "; // 或者根据你的需求，保留原 $goods_m 或置空
		}
		$smarty->assign('n_page', 1);
	}
    /* 获得符合条件的商品总数 */
    $sql   = "SELECT g.cat_id,g.brand_id,g.keywords,g.keywords_en FROM " .$ecs->table('goods'). " AS g ".
        "WHERE g.is_delete = 0 AND g.is_on_sale = 1 AND g.is_alone_sale = 1 $attr_in ".$goods_m.$categories_mew.$brand_id." and g.area_shop_price like '%".$_SESSION['area_rate_id']."%' ".$where;
    //"AND (( 1 " . $categories . $keywords . $brand . $min_price . $max_price . $intro . $outstock ." ) ".$tag_where." )";
    $count_goods = $db->getAll($sql); //这里修改。要获取分类ID集合和商品关键字集合

	// 处理分类ID集合
$cat_ids = array();
// 处理关键字集合（中英文合并）
$all_keywords = array();
$brand_ids = array();  // 新增：品牌ID集合

foreach ($count_goods as $goods) {
    // 收集分类ID
    if ($goods['cat_id']) {
        $cat_ids[] = $goods['cat_id'];
    }
     // 收集品牌ID（排除0值）
    if ($goods['brand_id'] > 0) {  // 只收集有效品牌ID
        $brand_ids[] = (int)$goods['brand_id'];
    }
    if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']=='zh-en'&&!empty($goods['keywords_en']))//英文版本
	{
        $en_keywords = explode(',', $goods['keywords_en']);
        $all_keywords = array_merge($all_keywords, $en_keywords);
    }else
	{
		// 处理中文关键字
    if (!empty($goods['keywords'])) {
        $cn_keywords = explode(',', $goods['keywords']);
        $all_keywords = array_merge($all_keywords, $cn_keywords);
    }
	}
}

// 去重并过滤空值
$cat_ids = array_unique(array_filter($cat_ids));
$all_keywords = array_unique(array_filter($all_keywords));
$brand_ids = array_unique(array_filter($brand_ids));  // 品牌ID去重

// 转换为逗号分隔的字符串
$cat_id_string = implode(',', $cat_ids);
$keywords_string = implode(',', $all_keywords);
$brand_id_string = implode(',', $brand_ids);  // 新增：品牌ID字符串



if(isset($cat_id_string)&&$cat_id_string!='')
{
	
// 2. 查询分类信息（关键字和树形结构）
$sql = "SELECT c.cat_id as id, c.cat_name as name,c.cat_name_en, c.keywords,c.keywords_en, c.parent_id 
        FROM " . $ecs->table('category') . " AS c
        WHERE c.is_show=1 and c.cat_id IN ($cat_id_string) 
        ORDER BY c.parent_id, c.sort_order";

$categories = $db->getAll($sql);

// 3. 处理关键字（去重）
$all_keywords_t = array();
foreach ($categories as $key=> $cat) {
	if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']!='zh-tw'&&isset($cat['cat_name_en']))
	{
		$categories[$key]['name'] = $cat['cat_name_en'];
	}
    if (!empty($cat['keywords'])) {
		if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']!='zh-tw'&&isset($cat['keywords_en']))
				{
					
					$cat['keywords'] = $cat['keywords_en'];
				}
        $keywords = array_map('trim', explode(' ', $cat['keywords']));
        $all_keywords_t = array_merge($all_keywords_t, $keywords);
    }
}
// 去重并过滤空值
$category_keywords = array_unique(array_filter($all_keywords_t));

// 4. 构建分类树形结构
$category_tree = array();
$temp_categories = array();

// 先存储所有分类
foreach ($categories as $cat) {
    $temp_categories[$cat['id']] = $cat;
}

// 构建层级关系（关键修改：只处理parent_id=0的作为一级分类）
foreach ($temp_categories as &$cat) {
    if ($cat['parent_id'] == 0) {
        // 一级分类
        $cat['children'] = array();
        $category_tree[$cat['id']] = $cat;
    }
}

// 添加二级分类（确保父分类存在且是一级分类）
foreach ($temp_categories as &$cat) {
    if ($cat['parent_id'] != 0 && isset($category_tree[$cat['parent_id']])) {
        $category_tree[$cat['parent_id']]['children'][] = $cat;
    }
}

// 移除没有子分类的children空数组
foreach ($category_tree as &$top_cat) {
    if (empty($top_cat['children'])) {
        unset($top_cat['children']);
    }
}
unset($top_cat); // 释放引用

// 5. 分配模板变量
$smarty->assign('category_keywords', $category_keywords);
$smarty->assign('category_tree', array_values($category_tree));
}
// 获取当前选中的品牌ID
$active_brand_id = isset($_REQUEST['brand_id']) ? intval($_REQUEST['brand_id']) : 0;


// 根据品牌ID字符串查询品牌列表
if (!empty($brand_id_string)) {
    // 判断当前语言
    $lang_s = isset($_SESSION['lang_s']) ? $_SESSION['lang_s'] : 'zh-tw';
    
    if ($lang_s == 'zh-tw') {
        // 中文环境：使用品牌中文名称
        $sql = "SELECT brand_id AS id, brand_name AS name 
                FROM " . $ecs->table('brand') . "
                WHERE is_show = 1 AND brand_id IN ($brand_id_string)
                ORDER BY sort_order ASC, brand_id ASC";
    } else {
        // 英文环境：优先使用英文名称，若为空则 fallback 到中文名称
        $sql = "SELECT brand_id AS id, 
                       IF(TRIM(brand_name_en) != '', brand_name_en, brand_name) AS name 
                FROM " . $ecs->table('brand') . "
                WHERE is_show = 1 AND brand_id IN ($brand_id_string)
                ORDER BY sort_order ASC, brand_id ASC";
    }
    
    $brand_filters = $db->getAll($sql);
} else {
    $brand_filters = array();
}

// 生成ilters = array();


// 生成不带品牌参数的URL（用于清除品牌筛选）
$self_url_no_brand = preg_replace('/(?:&|\?)brand_id=\d+/', '', $self_url);
$self_url_no_brand = strpos($self_url_no_brand, '?') === false ? 
                     $self_url_no_brand . '?' : 
                     $self_url_no_brand . '&';

// 将数据分配给模板
$smarty->assign(array(
    'brand_filters' => $brand_filters,
    'active_brand_id' => $active_brand_id,
    'self_url_no_brand' => $self_url_no_brand
));



// 在商品列表页或搜索页的PHP文件中添加以下代码

// 定义要显示的属性ID数组
$display_attr_ids = array(5, 6);  // 这里配置要显示的属性ID

// 初始化属性筛选数据
$filters = array();

if (!empty($display_attr_ids)) {
    // 获取当前选中的属性值
    $selected_attrs = array();
    if (isset($_REQUEST['f']) && is_array($_REQUEST['f'])) {
        foreach ($_REQUEST['f'] as $attr_id => $values) {
            $selected_attrs[$attr_id] = array_map('intval', (array)$values);
        }
    }
    
    // 查询属性基本信息
    $attr_id_string = implode(',', $display_attr_ids);
    $sql = "SELECT a.attr_id, a.attr_name ,a.attr_name_en 
            FROM " . $ecs->table('attribute') . " AS a 
            WHERE a.attr_id IN ($attr_id_string) 
            ORDER BY a.sort_order, a.attr_id";
    $attributes = $db->getAll($sql);
    
    // 获取每个属性的可选值
    foreach ($attributes as $attr) {
        $attr_id = $attr['attr_id'];
        
        // 查询该属性的所有可选值（使用DISTINCT确保值唯一）
        $sql = "SELECT DISTINCT ga.attr_value,ga.attr_value_en, MIN(ga.goods_attr_id) AS primary_id
                FROM " . $ecs->table('goods_attr') . " AS ga
                WHERE ga.attr_id = '$attr_id'
                GROUP BY ga.attr_value
                ORDER BY ga.attr_value";
				
        $options = $db->getAll($sql);
        
        // 准备属性选项数据
        $attr_options = array();
        $seen_values = array(); // 用于跟踪已添加的属性值
        
        foreach ($options as $opt) {
            // 过滤重复的属性值
            $normalized_value = trim(mb_strtolower($opt['attr_value'], 'UTF-8'));
            
            if (in_array($normalized_value, $seen_values)) {
                continue; // 跳过重复值
            }
            
            $seen_values[] = $normalized_value;
            
            $is_selected = isset($selected_attrs[$attr_id]) && 
                           in_array($opt['primary_id'], $selected_attrs[$attr_id]);
            if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']!='zh-tw'&&isset($opt['attr_value_en'])&&$opt['attr_value_en']!='')
				{
					$opt['attr_value'] = $opt['attr_value_en'];
				}
            $attr_options[] = array(
                'value' => $opt['primary_id'],
                'text' => $opt['attr_value'],
                'selected' => $is_selected
            );
        }
        
        // 确定默认展开状态（如果有选中的选项则展开）
        $expanded = isset($selected_attrs[$attr_id]) && !empty($selected_attrs[$attr_id]);
        if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']!='zh-tw'&&isset($attr['attr_name_en']))
				{
					$attr['attr_name'] = $attr['attr_name_en'];
				}
        // 添加到filters数组
        $filters[] = array(
            'key' => $attr_id,
            'label' => $attr['attr_name'],
            'expanded' => $expanded,
            'options' => $attr_options
        );
    }
    
    // 生成不带属性参数的URL（修复正则表达式）
    $self_url_no_attrs = $self_url;
    foreach ($display_attr_ids as $attr_id) {
        // 使用正确的正则表达式模式匹配属性参数
        $self_url_no_attrs = preg_replace(
            '/([?&])f$$'.$attr_id.'$$=[^&]*&?/', 
            '$1', 
            $self_url_no_attrs
        );
        
        // 移除可能残留的重复连接符
        $self_url_no_attrs = str_replace('&&', '&', $self_url_no_attrs);
    }
    
    // 清理URL末尾的&或?
    $self_url_no_attrs = rtrim($self_url_no_attrs, '&?');
    
    // 如果只剩下基础URL，确保没有问号
    if (strpos($self_url_no_attrs, '?') === false && strpos($self_url_no_attrs, '&') !== false) {
        $self_url_no_attrs = preg_replace('/&.*/', '', $self_url_no_attrs);
    }
    
    // 分配给模板
    $smarty->assign('self_url_no_attrs', $self_url_no_attrs);
}

// 将属性筛选数据分配给模板
$smarty->assign('filters', $filters);

// 添加清除筛选按钮需要的变量
$smarty->assign('has_selected_attrs', !empty($selected_attrs));



// 分配给模板
$smarty->assign('goods_keywords', $all_keywords); // 已处理为数组
//$smarty->assign('cat_ids', $cat_ids); // 分类ID数组
//$smarty->assign('cat_id_string', $cat_id_string); // 分类ID字符串
	
	$count = count($count_goods);
	$goods_count = $count;
    $max_page = ($count> 0) ? ceil($count / 5) : 1;
    if ($page > $max_page)
    {
        $page = $max_page;
    }
    $smarty->assign('max_page',       $max_page);
	if(isset($sortnew)) // 重新排序
{
    switch($sortnew) {
        case 'new': // 最新商品（is_new=1的优先显示）
            $sort = 'g.is_new DESC, g.add_time'; // 先按新品标志，再按上架时间
            $order = 'DESC';
            break;
            
        case 'hot': // 最热门（is_hot=1的优先显示）
            $sort = 'g.is_hot '; // 先按热销标志，再按销量
            $order = 'DESC';
            break;
            
        case 'price_asc': // 價格低→高
            $sort = 'IF(g.promote_price > 0 AND g.promote_start_date <= '.time().' AND g.promote_end_date >= '.time().', g.promote_price, IFNULL(mp.user_price, g.shop_price * '.$_SESSION['discount'].'))';
            $order = 'ASC';
            break;
            
        case 'price_desc': // 價格高→低
            $sort = 'IF(g.promote_price > 0 AND g.promote_start_date <= '.time().' AND g.promote_end_date >= '.time().', g.promote_price, IFNULL(mp.user_price, g.shop_price * '.$_SESSION['discount'].'))';
            $order = 'DESC';
            break;
            
       
    }
}
else {
    
}
    /* 查询商品 */
    $sql = "SELECT g.goods_id, g.goods_name,g.goods_name_en,g.keywords,g.keywords_en,g.cat_id,g.goods_brief_en, g.market_price,g.is_shipping, g.online_sale_z, g.is_new, g.is_best, g.is_hot, g.online_sale, g.shop_price AS org_price, ".
                "IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS shop_price, ".
                "g.promote_price, g.promote_start_date, g.promote_end_date, g.goods_thumb, g.goods_img, g.goods_brief, g.goods_type ".
            "FROM " .$ecs->table('goods'). " AS g ".
            "LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
                    "ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' ".
            "WHERE g.is_delete = 0 AND g.is_on_sale = 1 AND g.is_alone_sale = 1 $attr_in ".$goods_m.$categories_mew.$brand_id." and g.area_shop_price like '%".$_SESSION['area_rate_id']."%' ".$where.
        //"AND (( 1 " . $categories . $keywords . $brand . $min_price . $max_price . $intro . $outstock ." ) ".$tag_where." )";
            "ORDER BY $sort $order";
  
    $res = $db->SelectLimit($sql, 8, ($page - 1) * 8);

    $arr = array();
	$goods_ids_for_batch = array();
	// dl_pd（代理标记）仅与当前用户相关，取一次即可
	$dl_pd = 0;
	if (!empty($_SESSION['user_id']))
	{
		$sql_dl = "SELECT r.dl_pd FROM " . $GLOBALS['ecs']->table('user_rank') . " AS r, " . $GLOBALS['ecs']->table('users') . " AS u" .
			" WHERE u.user_rank = r.rank_id AND u.user_id = " . intval($_SESSION['user_id']);
		$dl_pd = intval($GLOBALS['db']->getOne($sql_dl));
	}
	
    while ($row = $db->FetchRow($res))
    {
    	if(empty($row['goods_id']))
    	{
    		
    		continue;
    	}
    
    	// dl_pd 已在循环外获取；dl_goods/价格/相册/规格循环结束后批量回填
    	
        
		$arr[$row['goods_id']]['goods_brief']   = $row['goods_brief'];
        $arr[$row['goods_id']]['goods_id']      = $row['goods_id'];
        $arr[$row['goods_id']]['online_sale_z']      = $row['online_sale_z'];
        $online_sale_arr = $row['online_sale'] ? explode(',', $row['online_sale'])  : '';

        if($online_sale_arr)
        {
            if (in_array($_SESSION['area_rate_id'], $online_sale_arr))
            {
                $arr[$row['goods_id']]['online_sale_display'] = 1;
            }
        }

        if($display == 'grid')
        {
            $arr[$row['goods_id']]['goods_name']    = $row['goods_name'];
        }
        else
        {
            $arr[$row['goods_id']]['goods_name'] = $row['goods_name'];
        }
		
		if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']=='zh-en'&&isset($row['goods_brief_en']))//英文版本
	{
			
		 $arr[$row['goods_id']]['goods_brief']    = $row['goods_brief_en'];
	}else
	{
		
		 $arr[$row['goods_id']]['goods_brief']    = $row['goods_brief'];
	}
		if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']=='zh-en'&&isset($row['keywords_en']))//英文版本
	{
			
		 $arr[$row['goods_id']]['keywords']    = $row['keywords_en'];
	}else
	{
		
		 $arr[$row['goods_id']]['keywords']    = $row['keywords'];
	}
	if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']=='zh-en'&&isset($row['goods_name_en']))//英文版本
	{
		
		 $arr[$row['goods_id']]['goods_name']    = $row['goods_name_en'];
	}else
	{
		
		 $arr[$row['goods_id']]['goods_name']    = $row['goods_name'];
	}


	
        $arr[$row['goods_id']]['type']          = $row['goods_type'];
        $arr[$row['goods_id']]['is_shipping']          = $row['is_shipping'];
       // $arr[$row['goods_id']]['market_price']  = price_format($row['market_price']);
        
       

        // 相册 / 规格 / 地区价 改为循环结束后批量回填
        $arr[$row['goods_id']]['gallery'] = array();
        $arr[$row['goods_id']]['specification'] = array();

       
        
        
        // 地区价（shop/market）循环结束后批量回填
        $arr[$row['goods_id']]['shop_price_c'] = 0;
        $arr[$row['goods_id']]['shop_price'] = '';
        $arr[$row['goods_id']]['market_price'] = '';
        
        $min_price = get_goods_price_small($row['goods_id']);
        $arr[$row['goods_id']]['min_price'] = $min_price;
        // 先按普通格式生成，是否 HKD 后面批量拿到 dl_goods 后再调整
        $arr[$row['goods_id']]['min_price_format'] = ($min_price > 0) ? price_format($min_price) : 0;

       
        $arr[$row['goods_id']]['goods_thumb']   = get_image_path($row['goods_id'], $row['goods_thumb'], true);
        $arr[$row['goods_id']]['goods_img']     = get_image_path($row['goods_id'], $row['goods_img']);
        $arr[$row['goods_id']]['url']           = build_uri('goods', array('gid' => $row['goods_id']), $row['goods_name']);
		$goods_ids_for_batch[] = intval($row['goods_id']);
        $sql = "SELECT COUNT(*) AS total_order, SUM(g.goods_number) AS total_goods " .
        		"FROM " . $GLOBALS['ecs']->table('order_info') . " AS o, " .
        		$GLOBALS['ecs']->table('order_goods') . " AS g " .
        		" WHERE o.order_id = g.order_id " .
        		" AND g.goods_id ='".$row['goods_id'] ." and g.area_shop_price like '%".$_SESSION['area_rate_id']."%' ".
        		"' AND (order_status = '" . OS_CONFIRMED . "' OR order_status = '" . OS_UNCONFIRMED . "' OR order_status = '5')";
        $rest = $GLOBALS['db']->getRow($sql);
        $arr[$row['goods_id']]['total_order'] = $rest['total_order'];
        if(empty($rest['total_goods']))
        {
        	$rest['total_goods'] = 0;
        }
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
        $arr[$row['goods_id']]['total_goods'] = $rest['total_goods'];
    }

	// === 批量回填：dl_goods / 价格 / 相册 / 规格（避免 N+1） ===
	$goods_ids_for_batch = array_values(array_unique(array_filter($goods_ids_for_batch)));
	if (!empty($goods_ids_for_batch)) {
		// dl_goods 批量取
		$dl_goods_map = array();
		$sql_dlg = "SELECT goods_id, dl_goods FROM " . $GLOBALS['ecs']->table('goods') . " WHERE goods_id " . db_create_in($goods_ids_for_batch);
		$dlg_rows = $GLOBALS['db']->getAll($sql_dlg);
		foreach ($dlg_rows as $r) {
			$dl_goods_map[intval($r['goods_id'])] = intval($r['dl_goods']);
		}

		// 价格批量取（当前地区 + 香港 4），shop_price / market_price
		$area_rate_id = isset($_SESSION['area_rate_id']) ? intval($_SESSION['area_rate_id']) : 0;
		$need_rates = array();
		if ($area_rate_id > 0) $need_rates[] = $area_rate_id;
		$need_rates[] = 4;
		$need_rates = array_values(array_unique(array_filter($need_rates)));

		$price_map = array(); // [rate][type][goods_id] => price
		if (!empty($need_rates)) {
			$sql_price = "SELECT goods_id, areaid_rate, price_type, price
				FROM " . $GLOBALS['ecs']->table('price_area') . "
				WHERE areaid = 0
				  AND price_type IN ('shop_price','market_price')
				  AND areaid_rate " . db_create_in($need_rates) . "
				  AND goods_id " . db_create_in($goods_ids_for_batch);
			$pr_rows = $GLOBALS['db']->getAll($sql_price);
			foreach ($pr_rows as $pr) {
				$r = intval($pr['areaid_rate']);
				$t = (string)$pr['price_type'];
				$g = intval($pr['goods_id']);
				if (!isset($price_map[$r])) $price_map[$r] = array();
				if (!isset($price_map[$r][$t])) $price_map[$r][$t] = array();
				$price_map[$r][$t][$g] = $pr['price'];
			}
		}

		// 相册批量取（纯 URL 数组）
		$gallery_map = get_goods_gallery_urls_batch($goods_ids_for_batch);

		// 规格批量取（用于 goods_card.lbi）
		$spec_map = get_goods_properties_two_batch($goods_ids_for_batch, $_SESSION['lang_s'], $area_rate_id);

		foreach ($goods_ids_for_batch as $gid) {
			if (!isset($arr[$gid])) continue;

			$dl_goods = isset($dl_goods_map[$gid]) ? intval($dl_goods_map[$gid]) : 0;
			$use_hk = ($dl_pd == 1 && $dl_goods == 1);
			$rate = $use_hk ? 4 : $area_rate_id;

			$shop_raw = isset($price_map[$rate]['shop_price'][$gid]) ? floatval($price_map[$rate]['shop_price'][$gid]) : 0;
			$market_raw = isset($price_map[$rate]['market_price'][$gid]) ? floatval($price_map[$rate]['market_price'][$gid]) : 0;

			$arr[$gid]['shop_price_c'] = $shop_raw;
			if ($use_hk) {
				$arr[$gid]['shop_price'] = $shop_raw > 0 ? ('HKD $ ' . $shop_raw) : '';
				$arr[$gid]['market_price'] = $market_raw > 0 ? ('HKD $ ' . $market_raw) : '';
				if (!empty($arr[$gid]['min_price']) && floatval($arr[$gid]['min_price']) > 0) {
					$arr[$gid]['min_price_format'] = 'HKD $ ' . floatval($arr[$gid]['min_price']);
				}
			} else {
				$arr[$gid]['shop_price'] = $shop_raw > 0 ? price_format($shop_raw) : $arr[$gid]['shop_price'];
				$arr[$gid]['market_price'] = $market_raw > 0 ? price_format($market_raw) : $arr[$gid]['market_price'];
			}

			$arr[$gid]['gallery'] = isset($gallery_map[$gid]) ? $gallery_map[$gid] : array();
			$arr[$gid]['specification'] = isset($spec_map[$gid]) ? $spec_map[$gid] : array();
		}
	}


	$smarty->assign('product_results', $arr);
	
	$arrs = array();
	// 处理商品数据
foreach ($arr as $goods) {
    $arrs[] = array(
        'type' => 'goods',
        'goods_id' => $goods['goods_id'],
        'goods_name' => $goods['goods_name'],
		'keywords' => $goods['keywords'],
		'url' => $goods['url'],
        // 其他需要保留的商品字段...
		'specification'=> $goods['specification'],
        'shop_price' => $goods['shop_price'],
		 'promote_price' => $goods['min_price_format'],
        'goods_thumb' => $goods['goods_thumb']
    );
}

// 查询tag标签数据 (优化版：关联商品状态)
$sql = "SELECT t.name_zh AS tag, t.name_en AS tag_words_en, COUNT(g.goods_id) AS count 
        FROM " . $GLOBALS['ecs']->table('tag') . " AS t
        LEFT JOIN " . $GLOBALS['ecs']->table('goods_tag') . " AS gt ON t.tag_id = gt.tag_id
        LEFT JOIN " . $GLOBALS['ecs']->table('goods') . " AS g ON gt.goods_id = g.goods_id 
               AND g.is_delete = 0   -- 确保商品未被删除
               AND g.is_on_sale = 1 -- 确保商品已上架
        WHERE (t.name_zh LIKE '%" . $GLOBALS['db']->escape_string($keywords_kw) . "%'
           OR t.name_en LIKE '%" . $GLOBALS['db']->escape_string($keywords_kw) . "%'
           OR t.keywords LIKE '%" . $GLOBALS['db']->escape_string($keywords_kw) . "%')
        GROUP BY t.tag_id, t.name_zh, t.name_en
        ORDER BY count DESC, tag ASC
        LIMIT 10";
       
$tag_cloud = $db->getAll($sql);

// 记录用户搜索行为
if (!empty($keywords_kw)) {
    // 过滤无效关键词
    $min_length = 2; // 最小关键词长度
    $max_length = 30; // 最大关键词长度
    $filter_words = array('的', '和', '与', '在', '了'); // 过滤词
    
    // 使用mb_strlen处理多字节字符（如中文）
    $len = function_exists('mb_strlen') ? mb_strlen($keywords_kw, 'UTF-8') : strlen($keywords_kw);
    
    if ($len >= $min_length && 
        $len <= $max_length && 
        !in_array($keywords_kw, $filter_words)) {
        
        // 使用ECShop提供的mysql_like_quote函数处理字符串
        $safe_keyword = mysql_like_quote($keywords_kw);
		$lg = 1;
        if(isset($_SESSION['lang_s']) && $_SESSION['lang_s'] != 'zh-tw') {
			$lg = 2;
		}
        // 更新关键词热度
        $sql = "INSERT INTO " . $ecs->table('search_keywords') . " 
                (keyword,lg, count, last_search) 
                VALUES ('" . $safe_keyword . "',".$lg.", 1, " . time() . ")
                ON DUPLICATE KEY UPDATE count = count + 1, last_search = " . time();
        $db->query($sql);
    }
}

// 获取热门搜索关键词（按搜索频率排序）
if(isset($_SESSION['lang_s']) && $_SESSION['lang_s'] != 'zh-tw') {
	foreach($tag_cloud as $key=>$value)
	{
		if(isset($value['tag_words_en']))
		{
			$tag_cloud[$key]['tag'] = $value['tag_words_en'];
		}
	}
	$sql = "SELECT keyword, count 
        FROM " . $ecs->table('search_keywords') . "  where is_show = 1 and lg = 2
        ORDER BY count DESC, last_search DESC 
        LIMIT 15";
}else
{
	$sql = "SELECT keyword, count 
        FROM " . $ecs->table('search_keywords') . "  where is_show = 1 and lg = 1
        ORDER BY count DESC, last_search DESC 
        LIMIT 15";
}

$popular_keywords_s = $db->getAll($sql);

// 将关键词数组赋值给Smarty模板
$smarty->assign('popular_keywords_s', $popular_keywords_s);

$smarty->assign('tag_cloud', $tag_cloud);
// 热门关键词处理
$popular_keywords = array();

// 根据语言获取热门关键词配置
if(isset($_SESSION['lang_s']) && $_SESSION['lang_s'] != 'zh-tw') {
    $sql = "SELECT value FROM " . $ecs->table('shop_config') . " WHERE id = 60";
    $popular_keywords_m = $db->getRow($sql);
} else {
    $sql = "SELECT value FROM " . $ecs->table('shop_config') . " WHERE id = 61";
    $popular_keywords_m = $db->getRow($sql);
}

// 将关键词字符串转换为数组
if ($popular_keywords_m && !empty($popular_keywords_m['value'])) {
    $keywords_str = $popular_keywords_m['value'];
    $popular_keywords = explode('|', $keywords_str);
    
    // 清理数组元素中的空格
    $popular_keywords = array_map('trim', $popular_keywords);
    
    // 移除空元素
    $popular_keywords = array_filter($popular_keywords);
}

// 将关键词数组赋值给Smarty模板
$smarty->assign('popular_keywords', $popular_keywords);
//------------------------------------------------------------------------------文章-------------------------
if (isset($_REQUEST['tag']) && $_REQUEST['tag'] != '')//熱門 TAG
	{
		$keywords_kw = $_REQUEST['tag'];
	}
// 查询文章列表
$sql = 'SELECT * 
        FROM ' . $GLOBALS['ecs']->table('article') . '
        WHERE is_open = 1 and '."(title LIKE '%" . addslashes($keywords_kw) . "%' OR keywords LIKE '%" . addslashes($keywords_kw) . "%'" . " OR keywords_en LIKE '%" . addslashes($keywords_kw) . "%'" . " OR title_en LIKE '%" . addslashes($keywords_kw) . "%') " .
        'ORDER BY add_time DESC 
        limit 8';
        //" WHERE (title LIKE '%" . addslashes($kw) . "%' OR keywords LIKE '%" . addslashes($kw) . "%')";
$res = $db->getAll($sql);
$articles_arr = array();

// 收集所有文章ID
$article_ids = array_column($res, 'article_id');
$count_article_ids = count($article_ids);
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
$article_keywords = array();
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
		$row['keywords'] = $row['keywords_en'];
	}
	
    // 创建文章项
    $articleData = [
        'id' => $article_id,
		'uid' => $row['author'],
        'title' => $row['title'],
		'name' =>$author_mes['user_name'],
		'keywords1' =>$row['keywords'],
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
			$article_keywords[] = $kw; // 添加到全局数组
        }
    }
}

// 处理英文关键词 (拆分成多个独立的关键词)
if (!empty($row['keywords_en']) && $_SESSION['lang_s'] != 'zh-tw') {
   $article_keywords = array();
    $keywords_en = array_map('trim', explode(',', $row['keywords_en']));
    foreach ($keywords_en as $kwe) {
        if (!empty($kwe) && !isset($seen_keywords_en[$kwe])) {
            $keyword_en[] = $kwe;
            $seen_keywords_en[$kwe] = true; // 标记为已出现
			$article_keywords[] = $kwe; // 添加到全局数组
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

$smarty->assign('article_keywords', array_unique($article_keywords));
// 分配变量到模板
$smarty->assign('article_results', $articles_arr);
//------------------------------------------------------------------------------文章-----------------------------
//处理文章数据
	// 处理商品数据
foreach ($articles_arr as $articles) {
    $arrs[] = array(
        'type' => 'article',
        'id' => $articles['id'],
		'title' => $articles['title'],
        'keywords' => $articles['keywords'],
		'keywords2' => $articles['keywords2'],
        // 其他需要保留的商品字段...
		'related_goods'=> $articles['related_goods'],
        'img' => $articles['img'],
		'image' => $articles['image'],
		'author' => $articles['author'],
		'add_time' => $articles['add_time'],
		'url' => $articles['url'],
        'main' => $articles['main']
    );
}


$total_count = $goods_count+ $count_article_ids;
if($count_article_ids>0)
{
	$smarty->assign('article_count',      $count_article_ids);
}else
{
	$smarty->assign('article_count',      0);
}

if($total_count>0)
{
	$smarty->assign('total_count',      $total_count);
}else
{
	$smarty->assign('total_count',      0);
}
if($goods_count>0)
{
	$smarty->assign('product_count',      $goods_count);
}else
{
	$smarty->assign('product_count',      0);
}
//判断是否有分页
if($count_article_ids<8)
{
	
	$smarty->assign('has_more_articles',      1);
}
if($goods_count<8)
{
	$smarty->assign('has_more_goods',      1);
}
if($total_count<8)
{
	$smarty->assign('has_more_all',      1);
}
$page_count = $count > 0 ? intval(ceil($count / $size)) : 1;
	$smarty->assign('page_count',      $page_count);
	
    $smarty->assign('mixed_results', $arrs);
    $smarty->assign('category',   $category);
    $smarty->assign('keywords',   htmlspecialchars(stripslashes($_REQUEST['keywords'])));
	$smarty->assign('search_query',   htmlspecialchars(stripslashes($_REQUEST['keywords'])));
    $smarty->assign('search_keywords',   stripslashes(htmlspecialchars_decode($_REQUEST['keywords'])));
    $smarty->assign('brand',      $_REQUEST['brand']);
	if($facebook_string!='')
	{
	$facebook_string = substr($facebook_string, 0, -1);
	$facebook_string =  '['.$facebook_string .']';
	
	}
	$smarty->assign('facebook_string', $facebook_string);
	$smarty->assign('tab',      $_REQUEST['tab']);
    $smarty->assign('min_price',  $min_price);
    $smarty->assign('max_price',  $max_price);
    $smarty->assign('outstock',  $_REQUEST['outstock']);

    /* 分页 */
    $url_format = "search.php?category=$category&amp;keywords=" . urlencode(stripslashes($_REQUEST['keywords'])) . "&amp;brand=" 
            . $_REQUEST['brand']."&amp;action=".$action."&amp;goods_type=" . $_REQUEST['goods_type'] . "&amp;sc_ds=" . $_REQUEST['sc_ds'];
    if (!empty($intromode))
    {
        $url_format .= "&amp;intro=" . $intromode;
    }
    if (isset($_REQUEST['pickout']))
    {
        $url_format .= '&amp;pickout=1';
    }
      $url_num = $url_format."&amp;min_price=" . $_REQUEST['min_price'] ."&amp;max_price=" . $_REQUEST['max_price'] . "&amp;sort=shop_price"."$attr_url&amp;order=$order&amp;page=";
    $url_zh = $url_format."&amp;min_price=" . $_REQUEST['min_price'] ."&amp;max_price=" . $_REQUEST['max_price'] . "&amp;sort=goods_id"."$attr_url&amp;order=$order&amp;page=";
    $url_date = $url_format."&amp;min_price=" . $_REQUEST['min_price'] ."&amp;max_price=" . $_REQUEST['max_price'] . "&amp;sort=last_update"."$attr_url&amp;order=$order&amp;page=";
    
    $url_format .= "&amp;min_price=" . $_REQUEST['min_price'] ."&amp;max_price=" . $_REQUEST['max_price'] . "&amp;sort=$sort";
    
    $url_format .= "$attr_url&amp;order=$order&amp;page=";
 
    $pager['search'] = array(
        'keywords'   => stripslashes(urlencode($_REQUEST['keywords'])),
        'category'   => $category,
        'brand'      => $_REQUEST['brand'],
        'sort'       => $sort,
        'order'      => $order,
        'min_price'  => $_REQUEST['min_price'],
        'max_price'  => $_REQUEST['max_price'],
        'action'     => $action,
        'intro'      => empty($intromode) ? '' : trim($intromode),
        'goods_type' => $_REQUEST['goods_type'],
        'sc_ds'      => $_REQUEST['sc_ds'],
        'outstock'   => $_REQUEST['outstock']
    );
    $pager['search'] = array_merge($pager['search'], $attr_arg);

    $pager = get_pager('search.php', $pager['search'], $count, $page, 8);
    $pager['display'] = $display;
	
    $smarty->assign('url_date',$url_date);
    $smarty->assign('url_zh',$url_zh);
    $smarty->assign('url_num',$url_num);
    $smarty->assign('url_format', $url_format);
    $smarty->assign('pager', $pager);
	$new_goods_list = array_chunk(get_recommend_goods('new','',0,$_SESSION['lang_s']), 4);
	
	$hot_goods_list = array_chunk(get_recommend_goods('hot','',0,$_SESSION['lang_s']), 4);
	$smarty->assign('hot_goods',      $hot_goods_list[0]);     // 最新商哿
	if(isset($hot_goods_list[1]))
    $smarty->assign('hot_goodss',      $hot_goods_list[1]);     // 最新商哿

	
	
	if(isset($new_goods_list[0]))
	$smarty->assign('new_goods',      $new_goods_list[0]);     // 最新商哿
	if(isset($new_goods_list[1]))
    $smarty->assign('new_goodss',      $new_goods_list[1]);     // 最新商哿
    /* 将参数合成url字串 */
    $param_url = 'act=page_list&';
	
    foreach ($pager['search'] AS $key => $value)
    {
        $param_url .= $key . '=' . $value . '&';
    }
	
    $smarty->assign('urlParam',$param_url);
    $smarty->assign('page', 1);

    $smarty->assign('brand_is_enabled_list',  get_brands_is_enabled());
    assign_template();
    assign_dynamic('search');
    $position = assign_ur_here_new(0, $ur_here . ($_REQUEST['keywords'] ? '_' . $_REQUEST['keywords'] : ''),0,$_SESSION['lang_s']);
    $smarty->assign('page_title', $position['title']);    // 页面标题
    $smarty->assign('ur_here',    $position['ur_here']);  // 当前位置
    $smarty->assign('intromode',      $intromode);
    $smarty->assign('categories', get_categories_tree()); // 分类树
    //$smarty->assign('helps',       get_shop_help());      // 网店帮助
    
    $smarty->assign('promotion_info', get_promotion_info());
    $smarty->assign('articles_index',  get_cat_articles(14));       // 新手必看文章列表
    $smarty->assign('top_goods',       get_top5());           // 销售排行
	
    $smarty->display('search.dwt');
}

/*------------------------------------------------------ */
//-- PRIVATE FUNCTION
/*------------------------------------------------------ */
/**
 *
 *
 * @access public
 * @param
 *
 * @return void
 */
function is_not_null($value)
{
    if (is_array($value))
    {
        return (!empty($value['from'])) || (!empty($value['to']));
    }
    else
    {
        return !empty($value);
    }
}

/**
 * 获得可以检索的属性
 *
 * @access  public
 * @params  integer $cat_id
 * @return  void
 */
function get_seachable_attributes($cat_id = 0)
{
    $attributes = array(
        'cate' => array(),
        'attr' => array()
    );

    /* 获得可用的商品类型 */
    $sql = "SELECT t.cat_id, cat_name FROM " .$GLOBALS['ecs']->table('goods_type'). " AS t, ".
           $GLOBALS['ecs']->table('attribute') ." AS a".
           " WHERE t.cat_id = a.cat_id AND t.enabled = 1 AND a.attr_index > 0 ";
    $cat = $GLOBALS['db']->getAll($sql);

    /* 获取可以检索的属性 */
    if (!empty($cat))
    {
        foreach ($cat AS $val)
        {
            $attributes['cate'][$val['cat_id']] = $val['cat_name'];
        }
        $where = $cat_id > 0 ? ' AND a.cat_id = ' . $cat_id : " AND a.cat_id = " . $cat[0]['cat_id'];

        $sql = 'SELECT attr_id, attr_name, attr_input_type, attr_type, attr_values, attr_index, sort_order ' .
               ' FROM ' . $GLOBALS['ecs']->table('attribute') . ' AS a ' .
               ' WHERE a.attr_index > 0 ' .$where.
               ' ORDER BY cat_id, sort_order ASC';
        $res = $GLOBALS['db']->query($sql);

        while ($row = $GLOBALS['db']->FetchRow($res))
        {
            if ($row['attr_index'] == 1 && $row['attr_input_type'] == 1)
            {
                $row['attr_values'] = str_replace("\r", '', $row['attr_values']);
                $options = explode("\n", $row['attr_values']);

                $attr_value = array();
                foreach ($options AS $opt)
                {
                    $attr_value[$opt] = $opt;
                }
                $attributes['attr'][] = array(
                    'id'      => $row['attr_id'],
                    'attr'    => $row['attr_name'],
                    'options' => $attr_value,
                    'type'    => 3
                );
            }
            else
            {
                $attributes['attr'][] = array(
                    'id'   => $row['attr_id'],
                    'attr' => $row['attr_name'],
                    'type' => $row['attr_index']
                );
            }
        }
    }

    return $attributes;
}

//追加分页
function appendPage($res){

    $result = '';
    foreach ($res as $k => $v) {
		if(isset($v['goods_name']))
		{
        $result .= ' <div class="product-card" >';
        $result .= '<div class="product-image-container">';
        $result .= '<a href="'.$v['url'].'"><img src="https://www.qunmara.com/'.$v['goods_thumb'].'" alt="'.$v['goods_name'].'"></a>';
		if($v['number']==0)
		{
			if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']=='zh-en')
			{
				$result .= '<div class="sold-out-label">Specials</div>';
			}else
				{
			$result .= '<div class="sold-out-label">特價</div>';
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
    }


    return $result;
}
?>