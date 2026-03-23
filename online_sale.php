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
if ($_REQUEST['act'] == 'list')
{


    /* 如果没有缓存，生成缓存 */
    if (!$smarty->is_cached('online_sale.dwt', $cache_id))
    {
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
    	$smarty->assign('bonus_left',    1); // 左：現金券圖lbi顯示
    	//$smarty->assign('search_type',   1); // 左：搜索lbi顯示
    	$smarty->assign('cat_left',      1); // 左：分類lbi顯示
    	$smarty->assign('brand_is_enabled_list',  get_brands_is_enabled());
    	$smarty->assign('bonus_img',       get_bonus_img());       // 現金券圖片
    	
    	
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
    			" AND g.online_sale_z = 1 ";
    	$sql .= $order_type == 0 ? ' ORDER BY g.sort_order, g.last_update DESC' : ' ORDER BY rnd ';
    	
    	$count = $db->getOne($sql);

		
		$size = 0;
		$sizebig = 0;
		if($count>0)
		{
			/* 取得每页记录数 */
			$size = isset($_CFG['page_size']) && intval($_CFG['page_size']) > 0 ? intval($_CFG['page_size']) : 1;
			$size = 12;
			/* 计算总页数 */
			$page_count = ceil($count / $size);

			/* 取得当前页 */
			$page = isset($_REQUEST['page']) && intval($_REQUEST['page']) > 0 ? intval($_REQUEST['page']) : 1;
			$page = $page > $page_count ? $page_count : $page;

			/* 缓存id：语言 - 每页记录数 - 当前页 */
			$cache_id = $_CFG['lang'] . '-' . $size . '-' . $page;
			$cache_id = sprintf('%X', crc32($cache_id));
			$sizebig = ($page - 1) * $size;
		}

		$goods_list = get_online_goods1(" limit $sizebig,$size");

		$pager = get_pager('online_sale.php', array('act' => 'list'), $count, $page, $size);

		$smarty->assign('pager', $pager);
		if(count($goods_list)%2==1)
		{
			$pan = 1;
		}else
		{
			$pan = 0;
		}
		$smarty->assign('pan', $pan);
        $smarty->assign('page', 1);
    	 
    	$smarty->assign('goods_list',$goods_list); 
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

        assign_dynamic('online_sale');
    }

    /* 显示模板 */
    $smarty->display('online_sale.dwt', $cache_id);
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
            " AND g.online_sale_z = 1  ";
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

    $goods_list = get_online_goods1(" limit $sizebig,$size");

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
    foreach ($res as $k => $v) {
        $result .= '<div class="monopoly">';
        $result .= '<div class="item">';
        $result .= '<div class="pic-box">';
        $result .= '<a class="pic"  href="'.$v['url'].'">';
        $result .= '<img src="https://www.qunmara.com/'.$v['thumb'].'" alt="">';
        $result .= '</a>';
        $result .= '<div class="ps-wrap">';
        $result .= '<span class="ps-btn ps-prev iconfont icon-left disabled">';
        $result .= '</span>';
        $result .= '<div class="p-scroll">';
        $result .= '<ul style="transform:translateX(0)">';

        foreach ($v['pictures'] as $k2 => $v2) {
            if($k2 == 0)
            {
                $result .= '<li class="ps-item curr">';
            } 
            else 
            {
                $result .= '<li class="ps-item">';
            }

            if($v2['thumb_url'])
            {
                $result .= ' <img src="https://www.qunmara.com/'.$v2['thumb_url'] .'" alt="">';
            } 
            else 
            {
                $result .= ' <img src="https://www.qunmara.com/'.$v2['img_url'] .'" alt="">';
            }
            $result .= '</li>';
        }
        $result .= '</ul>';
        $result .= '</div>';
        $result .= '<span class="ps-btn ps-next iconfont icon-right">';
        $result .= '</span>';
        $result .= '</div>';
        $result .= '</div>';
        $result .= '<div class="items-info">';
        
        if($v['is_shipping']==1)
        {
        	$result .= '<a href="'.$v['url'].'" class="name">'.$v['goods_name'].'<span style="color:red">「免運商品」</span></a>';
        }else
        {
        	 $result .= '<a href="'.$v['url'].'" class="name">'.$v['goods_name'].'</a>';
        }
        
       
        $result .= '<div class="price-highlight"></div><del><span id="towbeigoodsprice_'.$v['goods_id'].'">';
        
        $result .= $v['shop_price'];
         
        $result .= '</span>';
        $result .= '<input type="hidden" id="beigoodsprice_'.$v['goods_id'].'" value="'.$v['min_price'].'">';
        $result .= '</del>';
        $result .= '<div class="act">';
        foreach ($v['shop_price_c_z'] as $shop_price_c_z) {
        	$result .= '<p class="keynote"><span id="onebeigoodsprice_'.$v['goods_id'].'">';
        	$result .= $v['min_price'] ;
        	$result .= '</span>起</p>';
        }
        
        
        $result .= '</div>';
        $result .= '</div>';
        $result .= '<div class="more-box">';
        
        $result .= '<div class="showinfo">';
        $result .= '<div id="div_'.$v['goods_id'].'">';

        foreach ($v['specification'] as $spec_key=> $spe) {
            $result .= '<dl>';
            $result .= '<dt class="box-w25">'.$spe['name'].':</dt>';
            $result .= '<dd class="box-w75">';
            $result .= '<ul class="infotop">';

            foreach($spe['values'] as $spe_value){
                $result .= '<li id="url_'.$spe_value['id'].'_'.$v['goods_id'].'" onclick="changeP(\'spec_'.$spec_key.'_'.$v['goods_id'].'\',\''.$spe_value['id'].'\','.$v['goods_id'].','.$spec_key.')" >';
                $result .= '<span name="sp_url_'.$spec_key.'_'.$v['goods_id'].'" >'.$spe_value['label'].'</span>';
                
                $result .= '<input style="display:none" id="spec_value_'.$spe_value['id'].'_'.$v['goods_id'].'" type="radio" name="spec_'.$spec_key.'_'.$v['goods_id'].'" value="'.$spe_value['id'].'"/>'; 
                $result .= '</li>';
            }

            $result .= '<input type="hidden" name="attr_'.$v['goods_id'].'" id="attr_'.$spec_key.'_'.$v['goods_id'].'"  />';
            $result .= '</ul>';
            $result .= '</dd>';
            $result .= '</dl>';
        }
        $result .= '</div>';

        foreach ($v['specification'] as $spec_key => $spe) {
            $result .= '<input type="hidden" name="attr_a_'.$v['goods_id'].'" id="attr_a_'.$spec_key.'_'.$v['goods_id'].'" />';
        }

        $result .= '<dl>';                  
        $result .= '<dt class="box-w25">數量:</dt>';
        $result .= '<dd class="box-w75">';
        $result .= '<div class="buy-num-box">';
        $result .= '<input type="text" name="number_'.$v['goods_id'].'" id="number_'.$v['goods_id'].'" min="1" class="buy-num" value="1" onkeyup="1==this.value.length?this.value=this.value.replace(/[^1-9]/g,\'\'):this.value=this.value.replace(/\D/g,\'\')" onafterpaste="1==this.value.length?this.value=this.value.replace(/[^1-9]/g,\'\'):this.value=this.value.replace(/\D/g,\'\')" >';
        $result .= '<div class="amount-btn">';
        $result .= '<a class="add" onclick="changeNum(this,1)">';
        $result .= '<i class="iconfont icon-up"></i>';
        $result .= '</a>';
        $result .= '<a class="reduce" onclick="changeNum(this,-1)">';
        $result .= '<i class="iconfont icon-down"></i>';
        $result .= '</a>';
        $result .= '</div>';
        $result .= '</div>';
        $result .= '</dd>';
        $result .= '</dl>';
        $result .= '<div class="btn-box">';
        $result .= '<a  class="btn"'; 
        $result .= $v['specification'] ? 'onclick="addtocart('.$v['goods_id'].',0)"' : 'onclick="addtocart('.$v['goods_id'].',1)"';
        $result .= '>加入購物車</a>';
        $result .= '</div>';
        $result .= '</div>';
        $result .= '</div>';
        $result .= '</div>';
        $result .= '</div>';                                           
    }

    return $result;
}
?>