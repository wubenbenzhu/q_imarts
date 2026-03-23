<?php

/**
 * ECSHOP 广告管理程序
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: liubo $
 * $Id: ads.php 17217 2011-01-19 06:29:08Z liubo $
*/

define('IN_ECS', true);

require(dirname(__FILE__) . '/includes/init.php');
require_once(ROOT_PATH . '/' . ADMIN_PATH . '/includes/lib_goods.php');
include_once(ROOT_PATH . 'includes/cls_image.php');
$image = new cls_image($_CFG['bgcolor']);
$exc   = new exchange($ecs->table("price_thumb"), $db, 'id', 'price_title');

/* act操作项的初始化 */
if (empty($_REQUEST['act']))
{
    $_REQUEST['act'] = 'list';
}
else
{
    $_REQUEST['act'] = trim($_REQUEST['act']);
}

/*------------------------------------------------------ */
//-- 广告列表页面
/*------------------------------------------------------ */
if ($_REQUEST['act'] == 'list_cu')
{admin_priv('ad_manage');
    $pid = !empty($_REQUEST['pid']) ? intval($_REQUEST['pid']) : 0;

    $smarty->assign('ur_here',     '促銷廣告');
    $smarty->assign('action_link', array('text' => '添加廣告信息', 'href' => 'price_thumb.php?act=add&type_thumb=1'));
    $smarty->assign('pid',         $pid);
     $smarty->assign('full_page',  1);

    $ads_list = get_adslist(1);
	$smarty->assign('type_thumb','1');
    $smarty->assign('ads_list',     $ads_list['ads']);
    $smarty->assign('filter',       $ads_list['filter']);
    $smarty->assign('record_count', $ads_list['record_count']);
    $smarty->assign('page_count',   $ads_list['page_count']);

    $sort_flag  = sort_flag($ads_list['filter']);
	if(isset($sort_flag['tag'])&&isset($sort_flag['img']))
    $smarty->assign($sort_flag['tag'], $sort_flag['img']);

    
    assign_query_info();
    $smarty->display('price_list.htm');
}

/*------------------------------------------------------ */
//-- 排序、分页、查询
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'query')
{admin_priv('price_manage1');
    $ads_list = get_adslist();

    $smarty->assign('ads_list',     $ads_list['ads']);
    $smarty->assign('filter',       $ads_list['filter']);
    $smarty->assign('record_count', $ads_list['record_count']);
    $smarty->assign('page_count',   $ads_list['page_count']);

    $sort_flag  = sort_flag($ads_list['filter']);
    $smarty->assign($sort_flag['tag'], $sort_flag['img']);

    make_json_result($smarty->fetch('price_list.htm'), '',
        array('filter' => $ads_list['filter'], 'page_count' => $ads_list['page_count']));
}

/*------------------------------------------------------ */
//-- 添加新广告页面
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'add')
{
    admin_priv('ad_manage');

    $ad_link = empty($_GET['ad_link']) ? '' : trim($_GET['ad_link']);
    $ad_name = empty($_GET['ad_name']) ? '' : trim($_GET['ad_name']);

    $start_time = local_date('Y-m-d');
    $end_time   = local_date('Y-m-d', gmtime() + 3600 * 24 * 30);  // 默认结束时间为1个月以后

    $smarty->assign('ads',
        array('ad_link' => $ad_link, 'ad_name' => $ad_name, 'start_time' => $start_time,
            'end_time' => $end_time, 'enabled' => 1));
    $smarty->assign('type_thumb',$_REQUEST['type_thumb']);
    $smarty->assign('ur_here',       '添加廣告信息');
    $smarty->assign('action_link',   array('href' => 'price_thumb.php?act=list', 'text' => '廣告信息列表'));
    $smarty->assign('position_list', get_position_list());

    $smarty->assign('form_act', 'insert');
    $smarty->assign('action',   'add');
    $smarty->assign('cfg_lang', $_CFG['lang']);
	$smarty->assign('area_list',    area_exchange_rate_list());
    assign_query_info();
    $smarty->display('price_info.htm');
}

/*------------------------------------------------------ */
//-- 新广告的处理
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'insert')
{
    admin_priv('ad_manage');

    /* 初始化变量 */
    $ad_name = !empty($_POST['ad_name']) ? trim($_POST['ad_name']) : '';
    $thumb_type = $_POST['type_thumb'];
    $enabled = $_POST['enabled'];
    $price_title_en = $_POST['price_title_en'];
	$area_list   = !empty($_POST['areaid']) ? implode(",",$_POST['areaid']) : 0;
    /* 获得广告的开始时期与结束日期 */
    $start_time = local_strtotime($_POST['start_time']);
    $end_time   = local_strtotime($_POST['end_time']);
	

    /* 查看广告名称是否有重复 */
    $sql = "SELECT COUNT(*) FROM " .$ecs->table('price_thumb'). " WHERE price_title = '$ad_name'";
    if ($db->getOne($sql) > 0)
    {
        $link[] = array('text' => $_LANG['go_back'], 'href' => 'javascript:history.back(-1)');
        sys_msg($_LANG['ad_name_exist'], 0, $link);
    }
   
   
   $cat_logo_tt = $_FILES['cat_logo'];
	$cat_logo_extension = strtolower(pathinfo($cat_logo_tt['name'], PATHINFO_EXTENSION));
	if ($cat_logo_extension === 'webp') {
		$img_name = basename($image->upload_image($cat_logo_tt,'catlogo','','jpg'));
    if($img_name)  $cat_logo = $img_name;
	$img_name_webp = basename($image->upload_image($cat_logo_tt,'catlogo','','webp'));
    if($img_name_webp)  $cat_logo_webp = $img_name_webp;
	}else
	{
		$img_name_webp = basename($image->upload_image($cat_logo_tt,'catlogo','','webp'));
    if($img_name_webp)  $cat_logo_webp = $img_name_webp;
		$img_name = basename($image->upload_image($cat_logo_tt,'catlogo','','jpg'));
    if($img_name)  $cat_logo = $img_name;
	
	}
   
   
    /* 插入数据 */
    $sql = "INSERT INTO ".$ecs->table('price_thumb'). " (price_title,price_title_en,start_time,end_time,thumb_type,enabled,areaid,cat_logo,cat_logo_webp)
    VALUES (
            '$ad_name',
            '$price_title_en',
            '$start_time',
            '$end_time',
            '$thumb_type',
            '$enabled',
			'$area_list',
			'$img_name',
			'$img_name_webp')";

    $db->query($sql);
    /* 记录管理员操作 */
    admin_log($_POST['ad_name'], 'add', 'ads_cu');

    clear_cache_files(); // 清除缓存文件

    /* 提示信息 */
    $link[0]['text'] = '促銷廣告信息列表';
    if($thumb_type == 1)
    {
    	$link[0]['href'] = 'price_thumb.php?act=list_cu';
    }else 
    {
    	$link[0]['href'] = 'price_thumb.php?act=list_shu';
    }
    $link[1]['text'] = '添加促銷廣告信息';
    $link[1]['href'] = 'price_thumb.php?act=add&type_thumb'.$thumb_type;
    sys_msg($_LANG['add'] . "&nbsp;" .$_POST['ad_name'] . "&nbsp;" . $_LANG['attradd_succed'],0, $link);

}

/*------------------------------------------------------ */
//-- 广告编辑页面
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit')
{
    admin_priv('ad_manage');

    /* 获取广告数据 */
    $sql = "SELECT * FROM " .$ecs->table('price_thumb'). " WHERE id='".intval($_REQUEST['id'])."'";
    $ads_arr = $db->getRow($sql);

    $ads_arr['ad_name'] = htmlspecialchars($ads_arr['price_title']);
    /* 格式化广告的有效日期 */
    $ads_arr['start_time']  = local_date('Y-m-d', $ads_arr['start_time']);
    $ads_arr['end_time']    = local_date('Y-m-d', $ads_arr['end_time']);
	if(isset($_REQUEST['type_thumb']))
    $smarty->assign('type_thumb',$_REQUEST['type_thumb']);
   
   
   
   $a_list=area_exchange_rate_list();
    $sql="select areaid from ".$ecs->table('price_thumb')." WHERE id='".intval($_REQUEST['id'])."'";
    $area=$db->getOne($sql);
    $area_li=explode(",",$area);
    foreach($a_list as $k=> $v){
        foreach($area_li as $va){
            if($va==$v['area_exchange_rate_id']){
                $a_list[$k]['is_checkbox']=1;
            }
        }
    }
    $smarty->assign('area_list',    $a_list);

    $smarty->assign('ur_here',       '促銷廣告信息');
    $smarty->assign('action_link',   array('href' => 'price_thumb.php?act=list_cu', 'text' => '促銷廣告信息列表'));
    $smarty->assign('form_act',      'update');
    $smarty->assign('action',        'edit');
    $smarty->assign('position_list', get_position_list());
    $smarty->assign('ads',           $ads_arr);

    assign_query_info();
    $smarty->display('price_info.htm');
}

/*------------------------------------------------------ */
//-- 广告编辑的处理
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'update')
{
    admin_priv('ad_manage');

    /* 初始化变量 */
    $id   = !empty($_POST['id'])   ? intval($_POST['id'])   : 0;
    /* 获得广告的开始时期与结束日期 */
    $start_time = local_strtotime($_POST['start_time']);
    $end_time   = local_strtotime($_POST['end_time']);
	$area_list   = !empty($_POST['areaid']) ? implode(",",$_POST['areaid']) : 0;
    $thumb_type = $_POST['type_thumb'];
    $price_title_en = $_POST['price_title_en'];
	
	
	if(isset($_POST['logo_t']) )
    {
    	
    	$sql = "UPDATE " . $ecs->table('price_thumb') . " SET cat_logo = '',cat_logo_webp = '' WHERE  id = '" . $id  . "' ";
    	$db->query($sql);
    	@unlink(ROOT_PATH . DATA_DIR . '/catlogo/' .$_POST['logo_t']);//删除图片
		@unlink(ROOT_PATH . DATA_DIR . '/catlogo/' .$_POST['logo_t_webp']);//删除图片
    }
	$cat_logo = '';
	$cat_logo_webp = '';
	$cat_logo_tt = $_FILES['cat_logo'];
	$cat_logo_extension = strtolower(pathinfo($cat_logo_tt['name'], PATHINFO_EXTENSION));
	if ($cat_logo_extension === 'webp') {
		$img_name = basename($image->upload_image($cat_logo_tt,'catlogo','','jpg'));
    if($img_name)  $cat_logo = $img_name;
	$img_name_webp = basename($image->upload_image($cat_logo_tt,'catlogo','','webp'));
    if($img_name_webp)  $cat_logo_webp = $img_name_webp;
	}else
	{
		$img_name_webp = basename($image->upload_image($cat_logo_tt,'catlogo','','webp'));
    if($img_name_webp)  $cat_logo_webp = $img_name_webp;
		$img_name = basename($image->upload_image($cat_logo_tt,'catlogo','','jpg'));
    if($img_name)  $cat_logo = $img_name;
	
	}
	
    
    /* 更新信息 */
    $sql = "UPDATE " .$ecs->table('price_thumb'). " SET ".
            "price_title     = '$_POST[ad_name]', ".
            "price_title_en     = '$_POST[price_title_en]', ".
            "start_time  = '$start_time', ".
            "end_time    = '$end_time', ".
			"areaid    = '$area_list', ".
			"cat_logo    = '$cat_logo', ".
			"cat_logo_webp    = '$cat_logo_webp', ".
            "thumb_type  = '1', ".
            "enabled     = '$_POST[enabled]' ".
            "WHERE id = '$id'";
    
    $db->query($sql);

   /* 记录管理员操作 */
   admin_log($_POST['ad_name'], 'edit', 'ads_cu');

   clear_cache_files(); // 清除模版缓存

   /* 提示信息 */
   $href[] = array('text' => $_LANG['back_ads_list'], 'href' => 'price_thumb.php?act=list_cu');
   sys_msg($_LANG['edit'] .' '.$_POST['ad_name'].' '. $_LANG['attradd_succed'], 0, $href);

}



/*------------------------------------------------------ */
//-- 删除广告位置
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'remove')
{
    check_authz_json('ad_manage');

    $id = intval($_GET['id']);
	
	
	//刪除圖片-----------111//
	$sql ="select cat_logo,cat_logo_webp from ".$ecs->table('price_thumb') ." where id=".$id;
	$cat_img = $db->getRow($sql);
	if(isset($cat_img['cat_logo']))
		@unlink(ROOT_PATH . DATA_DIR . '/catlogo/' .$cat_img['cat_logo']);//删除图片
	if(isset($cat_img['cat_logo_webp']))
		@unlink(ROOT_PATH . DATA_DIR . '/catlogo/' .$cat_img['cat_logo_webp']);//删除图片
	//刪除圖片-----------//
	
	$sql = "select * from ".$ecs->table('price_area')." where price_type='price_cu_thumb' and hd_id=".$id;
	
	$img_list = $db->getAll($sql);
	foreach($img_list as $key=>$value)
	{
		if($value['price_thumb'])
		{
			@unlink(ROOT_PATH . DATA_DIR . '/actlogo/' .$value['price_thumb']);//删除图片
		}
	}
	/* 删除数据 */
    $sql = "DELETE FROM " . $ecs->table('price_area') ." where price_type='price_cu_thumb' and hd_id=".$id;
    $GLOBALS['db']->query($sql);

    $exc->drop($id);



    admin_log('', 'remove', 'ads_cu');

    $url = 'price_thumb.php?act=query&' . str_replace('act=remove', '', $_SERVER['QUERY_STRING']);

    ecs_header("Location: $url\n");
    exit;
}
/*------------------------------------------------------ */
//-- 设置店铺和地区图片
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_img')
{
	/* 获取广告数据 */
	$sql = "SELECT * FROM " .$ecs->table('price_thumb'). " WHERE id='".intval($_REQUEST['id'])."'";
	$ads_arr = $db->getRow($sql);
	$area_rate_id = empty($_REQUEST['area_exchange'])? 0 : intval($_REQUEST['area_exchange']);
	if(isset($_REQUEST['radio_area'])) //判断单选店铺或地区
	{
		$price_cu_thumb = price_area_list(" WHERE price_type='price_cu_thumb' AND areaid='".$_REQUEST['radio_area']."' AND areaid_rate='$area_rate_id' AND hd_id='".$_REQUEST['id']."'");
        $price_cu_thumb_mobile = price_area_list(" WHERE price_type='price_cu_thumb_mobile' AND areaid='".$_REQUEST['radio_area']."' AND areaid_rate='$area_rate_id' AND hd_id='".$_REQUEST['id']."'");
		if($_REQUEST['radio_area'] ==0)
		{
			$smarty->assign('dqarea','checked="checked"');
			
		}else
		{
			$smarty->assign('areadx',$_REQUEST['radio_area']);
		}
	}

	if($area_rate_id > 0) //选择地区或店铺默认图片
	{
	
		if(isset($price_cu_thumb['id']))
		{
			$ads_arr['price_thumb'] = $price_cu_thumb['price_thumb'];
			$ads_arr['price_thumb_link'] = $price_cu_thumb['price_thumb_link'];
		}
        if(isset($price_cu_thumb_mobile['id']))
        {
            $ads_arr['price_thumb_mobile'] = $price_cu_thumb_mobile['price_thumb'];
            $ads_arr['price_thumb_link_mobile'] = $price_cu_thumb_mobile['price_thumb_link'];
        }
	}
	$ads_arr['ad_name'] = htmlspecialchars($ads_arr['price_title']);
	/* 格式化广告的有效日期 */
	$ads_arr['start_time']  = local_date('Y-m-d', $ads_arr['start_time']);
	$ads_arr['end_time']    = local_date('Y-m-d', $ads_arr['end_time']);
	if(isset($_REQUEST['type_thumb']))
	$smarty->assign('type_thumb',$_REQUEST['type_thumb']);
	
	$smarty->assign('ur_here',       '促銷廣告信息');
	$smarty->assign('action_link',   array('href' => 'price_thumb.php?act=list_cu', 'text' => '促銷廣告信息列表'));
	$smarty->assign('form_act',      'update');
	$smarty->assign('action',        'edit');
	$smarty->assign('position_list', get_position_list());
	$smarty->assign('ads',           $ads_arr);
	/*地区列表*/
	$area_exchange_rate = area_exchange_rate_list();
	foreach ($area_exchange_rate as $k=>$v)
	{
		$area_exchange_rate[$k]['area_list'] = areaname_list(" WHERE AreaExchangeRateId='".$v['area_exchange_rate_id']."'");
		if($area_rate_id == $v['area_exchange_rate_id'])
		{
			$area_exchange_rate[$k]['on_check'] = 1;
		}else
		{
			$area_exchange_rate[$k]['on_check'] = 0;
		}
	}
	if($area_rate_id>0){
		$a_list=areaname_list(" where AreaExchangeRateId ='".$area_rate_id."'");
		$smarty->assign('area_list',    $a_list);
		$smarty->assign('area_list_t',    $a_list);
	}
	$smarty->assign('area_exchange_rate',$area_exchange_rate);
	assign_query_info();
	$smarty->display('price_info_img.htm');
}
//添加图片
elseif ($_REQUEST['act'] == 'insert_price'){
	$area_exchange = empty($_POST['area_exchange']) ? 0 : intval($_POST['area_exchange']);
	$areaid = empty($_POST['areaid']) ? array() : $_POST['areaid'];
	$act_id = empty($_POST['id']) ? 0 : intval($_POST['id']);
	
	$price_thumb_link = $_POST['price_thumb_link'];
	/*处理图片*/
	$img_name = basename($image->upload_image($_FILES['package_logo'],'actlogo'));
    $img_name_mobile = basename($image->upload_image($_FILES['package_logo_mobile'],'actlogo'));
	/*入库*/
	foreach($areaid as $v){
		$where=' and hd_id ='.$act_id;
		if(is_price(0, 'price_cu_thumb', $v, $area_exchange, $where)){
			$id = is_price(0, 'price_cu_thumb', $v, $area_exchange,$where);
			
			$price_date=array(
					'price_thumb_link' => $price_thumb_link
			);
			if($img_name)
			{
				$price_date['price_thumb'] = $img_name;
				if(isset($_POST['price_thumb_img']))
				{
					@unlink(ROOT_PATH . DATA_DIR . '/actlogo/' .$_POST['price_thumb_img']);//删除图片
				}
			}elseif(isset($_POST['price_thumb_img']))
			{
				$price_date['price_thumb'] = $_POST['price_thumb_img'];
			}
			update_price_area($id,$price_date);
		}
		else{
			$price_list=array(
					'goods_id' => 0,
					'product_sn' => 0,
					'num' => 0,
					'price' => 0,
					'price_type' => 'price_cu_thumb',
					'areaid' => $v,
					'areaid_rate' => $area_exchange,
					'hd_id' => $act_id,
					'price_thumb' => $img_name,
					'price_thumb_link' => $price_thumb_link
			);
			$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
		}

        if(is_price(0, 'price_cu_thumb_mobile', $v, $area_exchange, $where)){
            $id = is_price(0, 'price_cu_thumb_mobile', $v, $area_exchange,$where);

            $price_date=array(
                'price_thumb_link' => $_POST['price_thumb_link_mobile']
            );
            if($img_name_mobile)
            {
                $price_date['price_thumb'] = $img_name_mobile;
                if(isset($_POST['price_thumb_img_mobile']))
                {
                    @unlink(ROOT_PATH . DATA_DIR . '/actlogo/' .$_POST['price_thumb_img_mobile']);//删除图片
                }
            }elseif(isset($_POST['price_thumb_img_mobile']))
            {
                $price_date['price_thumb'] = $_POST['price_thumb_img_mobile'];
            }
            update_price_area($id,$price_date);
        }
        else{
            $price_list_mobile=array(
                'goods_id' => 0,
                'product_sn' => 0,
                'num' => 0,
                'price' => 0,
                'price_type' => 'price_cu_thumb_mobile',
                'areaid' => $v,
                'areaid_rate' => $area_exchange,
                'hd_id' => $act_id,
                'price_thumb' => $img_name_mobile,
                'price_thumb_link' => $_POST['price_thumb_link_mobile']
            );
            $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list_mobile, 'INSERT');
        }
	}
	
	$link[] = array('href' => 'price_thumb.php?act=edit_img&id='.$act_id.'&area_exchange='.$area_exchange.'&radio_area=0', 'text' => "繼續添加");
	$link[] = array('href' => 'price_thumb.php?act=list_cu', 'text' => "促銷廣告信息列表");
	
	sys_msg("設置成功", 0, $link);
}
/* 获取广告数据列表 */
function get_adslist($type_thumb = 1)
{
    /* 过滤查询 */
   

    $filter = array();


    $where = "WHERE thumb_type='".$type_thumb."' ";


    /* 获得总记录数据 */
    $sql = 'SELECT COUNT(*) FROM ' .$GLOBALS['ecs']->table('price_thumb'). ' AS ad ' . $where;
    $filter['record_count'] = $GLOBALS['db']->getOne($sql);

    $filter = page_and_size($filter);

    /* 获得广告数据 */
    $arr = array();
    $sql = 'SELECT * '.
            'FROM ' .$GLOBALS['ecs']->table('price_thumb'). $where  .
            'GROUP BY id '; 

    $res = $GLOBALS['db']->selectLimit($sql, $filter['page_size'], $filter['start']);

    while ($rows = $GLOBALS['db']->fetchRow($res))
    {
        

         /* 格式化日期 */
         $rows['start_date']    = local_date($GLOBALS['_CFG']['date_format'], $rows['start_time']);
         $rows['end_date']      = local_date($GLOBALS['_CFG']['date_format'], $rows['end_time']);

         $arr[] = $rows;
    }

    return array('ads' => $arr, 'filter' => $filter, 'page_count' => $filter['page_count'], 'record_count' => $filter['record_count']);
}

?>