<?php

/**
 * ECSHOP 商品页
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: testyang $
 * $Id: goods.php 15013 2008-10-23 09:31:42Z testyang $
*/

define('IN_ECS', true);
define('ECS_ADMIN', true);
require(dirname(__FILE__) . '/includes/init.php');

if (!empty($_REQUEST['id']))
{
    $brand_id = intval($_REQUEST['id']);
}
if (!empty($_REQUEST['brand']))
{
    $brand_id = intval($_REQUEST['brand']);
}
if (empty($brand_id))
{
    $brand_id = 0;
}
/* 排序、显示方式以及类型 */
$default_display_type = $_CFG['show_order_type'] == '0' ? 'list' : ($_CFG['show_order_type'] == '1' ? 'grid' : 'text');
$default_sort_order_method = $_CFG['sort_order_method'] == '0' ? 'DESC' : 'ASC';
$default_sort_order_type   = $_CFG['sort_order_type'] == '0' ? 'goods_id' : ($_CFG['sort_order_type'] == '1' ? 'shop_price' : 'last_update');

$cate = !empty($_REQUEST['cat'])   && intval($_REQUEST['cat'])   > 0 ? intval($_REQUEST['cat'])   : 0;

$size = !empty($_CFG['page_size']) && intval($_CFG['page_size']) > 0 ? intval($_CFG['page_size']) : 10;
$sort  = (isset($_REQUEST['sort'])  && in_array(trim(strtolower($_REQUEST['sort'])), array('goods_id', 'shop_price', 'last_update','click_count'))) ? trim($_REQUEST['sort'])  : $default_sort_order_type;
$order = (isset($_REQUEST['order']) && in_array(trim(strtoupper($_REQUEST['order'])), array('ASC', 'DESC'))) ? trim($_REQUEST['order']) : $default_sort_order_method;
$page = !empty($_REQUEST['page'])  && intval($_REQUEST['page'])  > 0 ? intval($_REQUEST['page'])  : 1;
$display  = (isset($_REQUEST['display']) && in_array(trim(strtolower($_REQUEST['display'])), array('list', 'grid', 'text'))) ? trim($_REQUEST['display'])  : (isset($_COOKIE['ECS']['display']) ? $_COOKIE['ECS']['display'] : $default_display_type);
$display  = in_array($display, array('list', 'grid', 'text')) ? $display : 'text';
setcookie('ECS[display]', $display, gmtime() + 86400 * 7);

if (!empty($_REQUEST['act']) && $_REQUEST['act'] == 'best'){

    $count = get_recommend_goods_num('best',$brand_id); 
    $smarty->assign('goods_list',     get_recommend_goods_mobile('best',$brand_id,$size, $page, $sort, $order));    // 推荐商品
    assign_pager_mobile('recommend', 'best', $count, $size, $sort, $order, $page, '', $brand_id, 0, 0, $display); // 分页
    $position = assign_ur_here('', '推薦商品');
    $smarty->assign('sort_order',     get_sort_order($brand_id,$sort,$order,'best')); //排序搜素

}
if (!empty($_REQUEST['act']) && $_REQUEST['act'] == 'new'){

    $count = get_recommend_goods_num('new',$brand_id);
    $smarty->assign('goods_list',     get_recommend_goods_mobile('new',$brand_id,$size, $page, $sort, $order));    // 推荐商品
    assign_pager_mobile('recommend', 'new', $count, $size, $sort, $order, $page, '', $brand_id, 0, 0, $display); // 分页
    $position = assign_ur_here('', '新品送達');
    $smarty->assign('sort_order',     get_sort_order($brand_id,$sort,$order,'new')); //排序搜素
    
}
if (!empty($_REQUEST['act']) && $_REQUEST['act'] == 'hot'){

    $count = get_recommend_goods_num('hot',$brand_id);
    $smarty->assign('goods_list',     get_recommend_goods_mobile('hot',$brand_id,$size, $page, $sort, $order));    // 热销商品
    assign_pager_mobile('recommend', 'hot', $count, $size, $sort, $order, $page, '', $brand_id, 0, 0, $display); // 分页
    $position = assign_ur_here('', '再次補貨最新抵達');
    $smarty->assign('sort_order',     get_sort_order($brand_id,$sort,$order,'hot')); //排序搜素
    
}
  
    
    $smarty->assign('ur_here',        $position['ur_here']); // 当前位置
    $smarty->assign('categories',           get_categories_tree()); // 分类树
    $smarty->assign('keywords_list',  get_kwd_list()); //搜素的关键字列表    

    $smarty->display('recommend.html');

/**
 * 排序搜素
 */
function get_sort_order($brand_id,$sort ,$order,$type){

    $arr  = array('goods_id','shop_price','last_update','click_count');

    if($sort == 'goods_id'){
        $sort_name = '默認排序';
    }
    elseif($sort == 'shop_price'){
        if($order == 'ASC'){
           $sort_name = '價格低到高';
        }
        else{
            $sort_name = '價格高到低';
        }
    }
    elseif($sort == 'last_update'){
        $sort_name = '最新上架';
    }
    elseif($sort == 'click_count'){
        $sort_name = '最高人氣';
    }

    $li = '';
    foreach ($arr as $k => $v) {
        //选中
        if($v == $sort){
            if($v == 'shop_price' && $order =='ASC'){
                $li .= '<a class="dropdown-item">'.$sort_name.'<i class="icon icon-check"></i></a>';
                $li .= '<a class="dropdown-item" href="recommend.php?act='.$type.'&sort=shop_price&order=DESC">價格高到低</a>';
            }
            elseif($v == 'shop_price' && $order =='DESC'){
                $li .= '<a class="dropdown-item" href="recommend.php?act='.$type.'&sort=shop_price&order=ASC">價格低到高</a>';
                $li .= '<a class="dropdown-item">'.$sort_name.'<i class="icon icon-check"></i></a>';
            }
            else{
               $li .= '<a class="dropdown-item">'.$sort_name.'<i class="icon icon-check"></i></a>'; 
            }
        }
        else{
            if($v == 'goods_id'){
                $li .= '<a class="dropdown-item" href="recommend.php?act='.$type.'">默認排序</a>'; 
            }
            elseif($v == 'shop_price'){
                $li .= '<a class="dropdown-item" href="recommend.php?act='.$type.'&sort=shop_price&order=ASC">價格低到高</a>';
                $li .= '<a class="dropdown-item" href="recommend.php?act='.$type.'&sort=shop_price&order=DESC">價格高到低</a>';
            }
            elseif($v == 'last_update'){
                $li .= '<a class="dropdown-item" href="recommend.php?act='.$type.'&sort=last_update&order=DESC">最新上架</a>';
            }
            elseif ($v == 'click_count') {
                $li .= '<a class="dropdown-item" href="recommend.php?act='.$type.'&sort=click_count&order=DESC">最高人氣</a>';
            }
        }
    }
    $sort_order['name'] = $sort_name;
    $sort_order['list'] = $li;
    return $sort_order;
}

?>