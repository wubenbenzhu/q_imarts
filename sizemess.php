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

/* 登入會員：預填「我的尺碼」電話（區號 + 電話） */
$size_areaid = 852;
$size_mobile = '';
// 預填用（避免模板 default:'' 造成編譯問題）
$size_mes = array(
    'beichang' => '',
    'height' => '',
    'jiankuan' => '',
    'xiongwei' => '',
    'under_bust' => '',
    'yaowei' => '',
    'tunwei' => '',
    'lingshen' => '',
    'shoubigenwei' => '',
    'yaochang' => '',
    'cunchang' => '',
    'xiuchang' => '',
    'gushang' => '',
    'xichang' => '',
    'kuchang' => '',
);
if (!empty($_SESSION['user_id'])) {
    $uid = (int)$_SESSION['user_id'];
    $row = $db->getRow("SELECT mobile_phone, areaid, upper_bust, under_bust FROM " . $ecs->table('users') . " WHERE user_id = " . $uid);
    if (!empty($row['mobile_phone'])) {
        $raw = trim((string)$row['mobile_phone']);
        // 支援多種格式：
        // - +85291234567 / 852 91234567 / 852-91234567
        // - 852(香港) 91234567 / 852（香港）91234567
        if (preg_match('/\\+?(86|852|853)[^0-9]*([0-9]{4,})/u', $raw, $m)) {
            $size_areaid = (int)$m[1];
            $size_mobile = preg_replace('/\\D+/', '', (string)$m[2]);
        } else {
            // 冇區號就盡量抽出數字
            $digits = preg_replace('/\\D+/', '', $raw);
            // 如果前面包含 86/852/853，再嘗試拆開
            if (preg_match('/^(86|852|853)([0-9]{4,})$/', $digits, $m2)) {
                $size_areaid = (int)$m2[1];
                $size_mobile = $m2[2];
            } else {
                $size_mobile = $digits;
            }
        }
    }
    if (empty($size_mobile) && !empty($row['areaid'])) {
        // 只作 fallback：有 areaid 但冇電話，仍保持預設區號
        $size_areaid = $size_areaid ?: 852;
    }

    // 讀取已保存尺碼（以 mobile 為 key 的 ecs_bodymes），並優先用會員胸圍欄位預填上/下胸圍
    if (!empty($size_mobile)) {
        $bm = $db->getRow("SELECT * FROM " . $ecs->table('bodymes') . " WHERE mobile = '" . $size_mobile . "' ORDER BY mid DESC");
        if (!empty($bm) && is_array($bm)) {
            foreach ($size_mes as $k => $v) {
                if (isset($bm[$k])) {
                    $size_mes[$k] = (string)$bm[$k];
                }
            }
        }
    }

    // bust：如果 users 有值就覆蓋到 size_mes（模板會用 size_mes 作 value）
    if (!empty($row['upper_bust']) && floatval($row['upper_bust']) > 0) {
        $size_mes['xiongwei'] = (string)floatval($row['upper_bust']);
    }
    if (!empty($row['under_bust']) && floatval($row['under_bust']) > 0) {
        $size_mes['under_bust'] = (string)floatval($row['under_bust']);
    }
}
$smarty->assign('size_areaid', $size_areaid);
$smarty->assign('size_mobile', $size_mobile);
$smarty->assign('size_mes', $size_mes);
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



        assign_template();
        
   

    /* 显示模板 */
    $smarty->display('sizemess.dwt');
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
            " AND g.is_promote = 1 AND promote_start_date <= '$time' AND promote_end_date >= '$time' ";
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

    $goods_list = get_promote_goods1(" limit $sizebig,$size");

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

    foreach ($res as $spec_key => $spec) {
        $result .= '<div class="wrap">';
        
        $result .= '<div class="item';
      if($spec['online_sale_z'] == 1)
      {
      	$result .=' online ';
      }
        $result .=' ">';
        $result .= '<div class="pic-box">';
        $result .= '<a class="pic">';
        $result .= '<img src="'.$spec['goods_img'].'" alt="">';
        $result .= '</a>';
        $result .= '</div>';
        $result .= '<div class="items-info">';
        $result .= '<p><a class="name">'.$spec['goods_name'].'</a></p>';
        $result .= '<del>'.$spec['shop_price'].'</del>';
        foreach ($spec['user_rank'] as $user_rank) {
            $result .= '<div class="normal-text">'.$user_rank['rank_name'].':<span class="main-color">'.$user_rank['price'].'</span></div>';
        }
        $result .='<p class="price-highlight"><span><b>'.$spec['promote_price'].'</b></span></p>';
        $result .='<div class="normal-text">開始時間：'.$spec['gmt_start_time'].'  </div>';
        $result .='<div class="normal-text">結束時間：'.$spec['gmt_end_time'].'  </div>';    
        $result .='<div class="btn-box">'; 
        $result .='<a href="goods.php?id='.$spec['id'].'" class="btn">立即搶購</a>';               
        $result .= '</div>';
        $result .= '</div>';
        $result .= '</div>';
        $result .= '</div>';
    }

    return $result;
}
?>