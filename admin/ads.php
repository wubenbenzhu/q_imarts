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
include_once(ROOT_PATH . 'includes/cls_image.php');
$image = new cls_image($_CFG['bgcolor']);
$exc   = new exchange($ecs->table("ad"), $db, 'ad_id', 'ad_name');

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
if ($_REQUEST['act'] == 'list')
{
    $pid = !empty($_REQUEST['pid']) ? intval($_REQUEST['pid']) : 0;

    $smarty->assign('ur_here',     $_LANG['ad_list']." 如果同个广告位则按结算时间最大的来排(If the same advertising space is arranged according to the maximum settlement time.)");
    $smarty->assign('action_link', array('text' => $_LANG['ads_add'], 'href' => 'ads.php?act=add'));
    $smarty->assign('pid',         $pid);
    $smarty->assign('full_page',  1);
    $smarty->assign('ad',  get_ad_position());
    $areaname_online = area_exchange_rate_list();
    $smarty->assign('areaname_online',$areaname_online);

    $ads_list = get_adslist();

    $smarty->assign('ads_list',     $ads_list['ads']);
    $smarty->assign('filter',       $ads_list['filter']);
    $smarty->assign('record_count', $ads_list['record_count']);
    $smarty->assign('page_count',   $ads_list['page_count']);

    $sort_flag  = sort_flag($ads_list['filter']);
    $smarty->assign($sort_flag['tag'], $sort_flag['img']);

    assign_query_info();
    $smarty->display('ads_list.htm');
}

/*------------------------------------------------------ */
//-- 排序、分页、查询
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'query')
{
    $ads_list = get_adslist();
    $smarty->assign('ad',  get_ad_position());
    $areaname_online = area_exchange_rate_list();
    $smarty->assign('areaname_online',$areaname_online);
    $smarty->assign('ads_list',     $ads_list['ads']);
    $smarty->assign('filter',       $ads_list['filter']);
    $smarty->assign('record_count', $ads_list['record_count']);
    $smarty->assign('page_count',   $ads_list['page_count']);

    $sort_flag  = sort_flag($ads_list['filter']);
    $smarty->assign($sort_flag['tag'], $sort_flag['img']);

    make_json_result($smarty->fetch('ads_list.htm'), '',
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
    /*地区列表*/
    $areaname_online = area_exchange_rate_list();
    $smarty->assign('areaname_online',$areaname_online);
    
    $smarty->assign('ads',
        array('ad_link' => $ad_link, 'ad_name' => $ad_name, 'start_time' => $start_time,
            'end_time' => $end_time, 'enabled' => 1,'sort_order'=>10));

    $smarty->assign('ur_here',       $_LANG['ads_add']);
    $smarty->assign('action_link',   array('href' => 'ads.php?act=list', 'text' => $_LANG['ad_list']));
    $smarty->assign('position_list', get_position_list());

    $smarty->assign('form_act', 'insert');
    $smarty->assign('action',   'add');
    $smarty->assign('cfg_lang', $_CFG['lang']);

    assign_query_info();
    $smarty->display('ads_info.htm');
}

/*------------------------------------------------------ */
//-- 新广告的处理
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'insert')
{
    admin_priv('ad_manage');

    /* 初始化变量 */
    $id      = !empty($_POST['id'])      ? intval($_POST['id'])    : 0;
    $type    = !empty($_POST['type'])    ? intval($_POST['type'])  : 0;
    $ad_name = !empty($_POST['ad_name']) ? trim($_POST['ad_name']) : '';
    $ad_name_en = !empty($_POST['ad_name_en']) ? trim($_POST['ad_name_en']) : '';
    $sort_order = intval($_POST['sort_order']) ? intval($_POST['sort_order']) : 0;

    if ($_POST['media_type'] == '0')
    {
        $ad_link = !empty($_POST['ad_link']) ? trim($_POST['ad_link']) : '';
    }
    else
    {
        $ad_link = !empty($_POST['ad_link2']) ? trim($_POST['ad_link2']) : '';
    }

    /* 获得广告的开始时期与结束日期 */
    $start_time = local_strtotime($_POST['start_time']);
    $end_time   = local_strtotime($_POST['end_time']);
    
    /* 查看广告名称是否有重复 */
    $sql = "SELECT COUNT(*) FROM " .$ecs->table('ad'). " WHERE ad_name = '$ad_name'";
    if ($db->getOne($sql) > 0)
    {
        $link[] = array('text' => $_LANG['go_back'], 'href' => 'javascript:history.back(-1)');
        sys_msg($_LANG['ad_name_exist'], 0, $link);
    }
	$ad_code_webp = '';
	$mobile_ad_code_webp = '';
    /* 添加图片类型的广告 */
    if ($_POST['media_type'] == '0')
    {
		
        if ((isset($_FILES['ad_img']['error']) && $_FILES['ad_img']['error'] == 0) || (!isset($_FILES['ad_img']['error']) && isset($_FILES['ad_img']['tmp_name'] ) &&$_FILES['ad_img']['tmp_name'] != 'none'))
        {
        	if($_FILES['ad_img']['size']>2000000)
        	{
        		sys_msg('图片太大', 0, $link);
        	
        	}
        	$ad_code_tt = $_FILES['ad_img'];
			$ad_code_extension = strtolower(pathinfo($ad_code_tt['name'], PATHINFO_EXTENSION));
			if ($ad_code_extension === 'webp') {
				$ad_code = basename($image->upload_image($ad_code_tt, 'afficheimg','','jpg'));
				$ad_code_webp = basename($image->upload_image($ad_code_tt, 'afficheimg','','webp'));
			}else
			{
				$ad_code_webp = basename($image->upload_image($ad_code_tt, 'afficheimg','','webp'));
				$ad_code = basename($image->upload_image($ad_code_tt, 'afficheimg','','jpg'));
				
			}
        }
        if (!empty($_POST['img_url']))
        {
            $ad_code = $_POST['img_url'];
        }
		
        if ((isset($_FILES['mobile_ad_img']['error']) && $_FILES['mobile_ad_img']['error'] == 0) || (!isset($_FILES['mobile_ad_img']['error']) && isset($_FILES['mobile_ad_img']['tmp_name'] ) &&$_FILES['mobile_ad_img']['tmp_name'] != 'none'))
        {
            if($_FILES['mobile_ad_img']['size']>2000000)
            {
                sys_msg('图片太大', 0, $link);

            }
			$mobile_ad_code_tt = $_FILES['mobile_ad_img'];
			$mobile_ad_code_extension = strtolower(pathinfo($mobile_ad_code_tt['name'], PATHINFO_EXTENSION));
			if ($mobile_ad_code_extension === 'webp') {
				$mobile_ad_code = basename($image->upload_image($mobile_ad_code_tt, 'afficheimg','','jpg'));
				$mobile_ad_code_webp = basename($image->upload_image($mobile_ad_code_tt, 'afficheimg','','webp'));
			}else
			{
				$mobile_ad_code_webp = basename($image->upload_image($mobile_ad_code_tt, 'afficheimg','','webp'));
				$mobile_ad_code = basename($image->upload_image($mobile_ad_code_tt, 'afficheimg','','jpg'));
			
			}
            
        }

        if (((isset($_FILES['ad_img']['error']) && $_FILES['ad_img']['error'] > 0) || (!isset($_FILES['ad_img']['error']) && isset($_FILES['ad_img']['tmp_name']) && $_FILES['ad_img']['tmp_name'] == 'none')) && empty($_POST['img_url']))
        {
            $link[] = array('text' => $_LANG['go_back'], 'href' => 'javascript:history.back(-1)');
            sys_msg($_LANG['js_languages']['ad_photo_empty'], 0, $link);
        }
    }

    /* 如果添加的广告是Flash广告 */
    elseif ($_POST['media_type'] == '1')
    {
        if ((isset($_FILES['upfile_flash']['error']) && $_FILES['upfile_flash']['error'] == 0) || (!isset($_FILES['upfile_flash']['error']) && isset($_FILES['ad_img']['tmp_name']) && $_FILES['upfile_flash']['tmp_name'] != 'none'))
        {
            /* 检查文件类型 */
            if ($_FILES['upfile_flash']['type'] != "application/x-shockwave-flash")
            {
                $link[] = array('text' => $_LANG['go_back'], 'href' => 'javascript:history.back(-1)');
                sys_msg($_LANG['upfile_flash_type'], 0, $link);
            }

            /* 生成文件名 */
            $urlstr = date('Ymd');
            for ($i = 0; $i < 6; $i++)
            {
                $urlstr .= chr(mt_rand(97, 122));
            }

            $source_file = $_FILES['upfile_flash']['tmp_name'];
            $target      = ROOT_PATH . DATA_DIR . '/afficheimg/';
            $file_name   = $urlstr .'.swf';

            if (!move_upload_file($source_file, $target.$file_name))
            {
                $link[] = array('text' => $_LANG['go_back'], 'href' => 'javascript:history.back(-1)');
                sys_msg($_LANG['upfile_error'], 0, $link);
            }
            else
            {
                $ad_code = $file_name;
            }
        }
        elseif (!empty($_POST['flash_url']))
        {
            if (substr(strtolower($_POST['flash_url']), strlen($_POST['flash_url']) - 4) != '.swf')
            {
                $link[] = array('text' => $_LANG['go_back'], 'href' => 'javascript:history.back(-1)');
                sys_msg($_LANG['upfile_flash_type'], 0, $link);
            }
            $ad_code = $_POST['flash_url'];
        }

        if (((isset($_FILES['upfile_flash']['error']) && $_FILES['upfile_flash']['error'] > 0) || (!isset($_FILES['upfile_flash']['error']) && isset($_FILES['upfile_flash']['tmp_name']) && $_FILES['upfile_flash']['tmp_name'] == 'none')) && empty($_POST['flash_url']))
        {
            $link[] = array('text' => $_LANG['go_back'], 'href' => 'javascript:history.back(-1)');
            sys_msg($_LANG['js_languages']['ad_flash_empty'], 0, $link);
        }
    }
    /* 如果广告类型为代码广告 */
    elseif ($_POST['media_type'] == '2')
    {
        if (!empty($_POST['ad_code']))
        {
            $ad_code = $_POST['ad_code'];
        }
        else
        {
            $link[] = array('text' => $_LANG['go_back'], 'href' => 'javascript:history.back(-1)');
            sys_msg($_LANG['js_languages']['ad_code_empty'], 0, $link);
        }
    }

    /* 广告类型为文本广告 */
    elseif ($_POST['media_type'] == '3')
    {
        if (!empty($_POST['ad_text']))
        {
            $ad_code = $_POST['ad_text'];
        }
        else
        {
            $link[] = array('text' => $_LANG['go_back'], 'href' => 'javascript:history.back(-1)');
            sys_msg($_LANG['js_languages']['ad_text_empty'], 0, $link);
        }
    }
    $area_shop_price = '';
	$area_string= '';
    if(isset($_POST['area_shop_price']))
    {
    	foreach ($_POST['area_shop_price'] as $key=>$value)
    	{
			if(isset($value)&&$value!='')
    		if(count($_POST['area_shop_price'])-1 == $key)
    		{
    			$area_string= $area_string.$value;
    		}else
    		{
    			$area_string= $area_string.$value.",";
    		}
    
    	}
    }else
    {
    	$area_string = 0;
    }
    $area_shop_price = $area_string;
   if(!isset($mobile_ad_code))
   {
	   $mobile_ad_code = '';
   }
   if(isset($ad_code)&&$_POST['media_type'] != '0')
   {
	   $ad_code = mysqli_real_escape_string($db->link_id, $_POST['ad_code']); // 深度转义
   }
   if(isset($ad_name))
			{
				$ad_name = addslashes($ad_name);
			}
	if(isset($ad_name_en))
			{
				$ad_name_en = addslashes($ad_name_en);
			}
    /* 插入数据 */
    $sql = "INSERT INTO ".$ecs->table('ad'). " (position_id,media_type,ad_name,ad_name_en,ad_link,ad_code,start_time,end_time,link_man,link_email,link_phone,click_count,enabled,rate_areaid,heights,is_type,sort_order,mobile_ad_code,ad_code_webp,mobile_ad_code_webp)
    VALUES ('$_POST[position_id]',
            '$_POST[media_type]',
            '$ad_name',
            '$ad_name_en',
            '$ad_link',
            '$ad_code',
            '$start_time',
            '$end_time',
            '$_POST[link_man]',
            '$_POST[link_email]',
            '$_POST[link_phone]',
            '0',
            '1',
    		'$area_shop_price',
        	'$_POST[heights]',
    		'$_POST[is_type]',
            '$sort_order',
            '$mobile_ad_code',
			'$ad_code_webp',
			'$mobile_ad_code_webp')";

    $db->query($sql);
    /* 记录管理员操作 */
    admin_log($_POST['ad_name'], 'add', 'ads');

    clear_cache_files(); // 清除缓存文件

    /* 提示信息 */

    $link[0]['text'] = $_LANG['show_ads_template'];
    $link[0]['href'] = 'template.php?act=setup';

    $link[1]['text'] = $_LANG['back_ads_list'];
    $link[1]['href'] = 'ads.php?act=list';

    $link[2]['text'] = $_LANG['continue_add_ad'];
    $link[2]['href'] = 'ads.php?act=add';
    sys_msg($_LANG['add'] . "&nbsp;" .$_POST['ad_name'] . "&nbsp;" . $_LANG['attradd_succed'],0, $link);

}

/*------------------------------------------------------ */
//-- 广告编辑页面
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit')
{
    admin_priv('ad_manage');
    /*地区列表*/
    
    /* 获取广告数据 */
    $sql = "SELECT * FROM " .$ecs->table('ad'). " WHERE ad_id='".intval($_REQUEST['id'])."'";
    $ads_arr = $db->getRow($sql);
    $listarea = explode(',', $ads_arr['rate_areaid']);
    $areaname_online = area_exchange_rate_list();
    foreach ($listarea as $key=>$value)
    {
    
    	foreach ($areaname_online as $k=>$v)
    	{
    		if($v['area_exchange_rate_id'] == $value)
    		{
    			$areaname_online[$k]['check_on'] = 1;
    		}
    	}
    }
    $smarty->assign('areaname_online',$areaname_online);
    $ads_arr['ad_name'] = htmlspecialchars($ads_arr['ad_name']);
    /* 格式化广告的有效日期 */
    $ads_arr['start_time']  = local_date('Y-m-d', $ads_arr['start_time']);
    $ads_arr['end_time']    = local_date('Y-m-d', $ads_arr['end_time']);

    if ($ads_arr['media_type'] == '0')
    {
        if (strpos($ads_arr['ad_code'], 'http://') === false && strpos($ads_arr['ad_code'], 'https://') === false)
        {
            $src = '../' . DATA_DIR . '/afficheimg/'. $ads_arr['ad_code'];
            $smarty->assign('img_src', $src);
        }
        else
        {
            $src = $ads_arr['ad_code'];
            $smarty->assign('url_src', $src);
        }
    }
    if ($ads_arr['media_type'] == '1')
    {
        if (strpos($ads_arr['ad_code'], 'http://') === false && strpos($ads_arr['ad_code'], 'https://') === false)
        {
            $src = '../' . DATA_DIR . '/afficheimg/'. $ads_arr['ad_code'];
            $smarty->assign('flash_url', $src);
        }
        else
        {
            $src = $ads_arr['ad_code'];
            $smarty->assign('flash_url', $src);
        }
        $smarty->assign('src', $src);
    }
    if ($ads_arr['media_type'] == 0)
    {
        $smarty->assign('media_type', $_LANG['ad_img']);
    }
    elseif ($ads_arr['media_type'] == 1)
    {
        $smarty->assign('media_type', $_LANG['ad_flash']);
    }
    elseif ($ads_arr['media_type'] == 2)
    {
        $smarty->assign('media_type', $_LANG['ad_html']);
    }
    elseif ($ads_arr['media_type'] == 3)
    {
        $smarty->assign('media_type', $_LANG['ad_text']);
    }

    $smarty->assign('ur_here',       $_LANG['ads_edit']);
    $smarty->assign('action_link',   array('href' => 'ads.php?act=list', 'text' => $_LANG['ad_list']));
    $smarty->assign('form_act',      'update');
    $smarty->assign('action',        'edit');
    $smarty->assign('position_list', get_position_list());
    $smarty->assign('ads',           $ads_arr);

    assign_query_info();
    $smarty->display('ads_info.htm');
}

/*------------------------------------------------------ */
//-- 广告编辑的处理
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'update')
{
    admin_priv('ad_manage');

    /* 初始化变量 */
    $id   = !empty($_POST['id'])   ? intval($_POST['id'])   : 0;
    $type = !empty($_POST['media_type']) ? intval($_POST['media_type']) : 0;
    $sort_order = !empty($_POST['sort_order']) ? intval($_POST['sort_order']) : 0;

    if ($_POST['media_type'] == '0')
    {
        $ad_link = !empty($_POST['ad_link']) ? trim($_POST['ad_link']) : '';
    }
    else
    {
        $ad_link = !empty($_POST['ad_link2']) ? trim($_POST['ad_link2']) : '';
    }

    /* 获得广告的开始时期与结束日期 */
    $start_time = local_strtotime($_POST['start_time']);
    $end_time   = local_strtotime($_POST['end_time']);
	$sql = "select ad_code,ad_code_webp,mobile_ad_code,mobile_ad_code_webp from ".$ecs->table('ad')." WHERE ad_id=".$id;
	$image_old_fz = $db->getRow($sql);
	$ad_code = $image_old_fz['ad_code'];
	$mobile_ad_code = $image_old_fz['mobile_ad_code'];
	$ad_code_webp = $image_old_fz['ad_code_webp'];
	$mobile_ad_code_webp = $image_old_fz['mobile_ad_code_webp'];
    /* 编辑图片类型的广告 */
    if ($type == 0)
    {
        if ((isset($_FILES['ad_img']['error']) && $_FILES['ad_img']['error'] == 0) || (!isset($_FILES['ad_img']['error']) && isset($_FILES['ad_img']['tmp_name']) && $_FILES['ad_img']['tmp_name'] != 'none'))
        {
        	
        	if($_FILES['ad_img']['size']>2000000)
        	{
        		sys_msg('图片太大', 0, $link);
        		
        	}
        	$sql = "select ad_code,ad_code_webp from ".$ecs->table('ad')." WHERE ad_id=".$id;
        	$image_old = $db->getRow($sql);
			if(isset($image_old['ad_code_webp']))
        	@unlink(ROOT_PATH. DATA_DIR . '/afficheimg/'.$image_old['ad_code']);
        	if(isset($image_old['ad_code_webp']))
        	@unlink(ROOT_PATH. DATA_DIR . '/afficheimg/'.$image_old['ad_code_webp']);
		
		$ad_code_tt = $_FILES['ad_img'];
		$ad_code_extension = strtolower(pathinfo($ad_code_tt['name'], PATHINFO_EXTENSION));
		if ($ad_code_extension === 'webp') {
			
			$img_up_info = basename($image->upload_image($ad_code_tt, 'afficheimg','','jpg'));
            $ad_code = $img_up_info;
			$img_up_info_webp = basename($image->upload_image($ad_code_tt, 'afficheimg','','webp'));
            $ad_code_webp = $img_up_info_webp;
			}else
			{
				
			$img_up_info_webp = basename($image->upload_image($ad_code_tt, 'afficheimg','','webp'));
            $ad_code_webp = $img_up_info_webp;
			$img_up_info = basename($image->upload_image($ad_code_tt, 'afficheimg','','jpg'));
            $ad_code = $img_up_info;
			}
            
			
        }
        if ((isset($_FILES['mobile_ad_img']['error']) && $_FILES['mobile_ad_img']['error'] == 0) || (!isset($_FILES['mobile_ad_img']['error']) && isset($_FILES['mobile_ad_img']['tmp_name']) && $_FILES['mobile_ad_img']['tmp_name'] != 'none'))
        {

            if($_FILES['mobile_ad_img']['size']>2000000)
            {
                sys_msg('图片太大', 0, $link);

            }

            $sql = "select mobile_ad_code,mobile_ad_code_webp from ".$ecs->table('ad')." WHERE ad_id=".$id;
            $image_mobile_old = $db->getRow($sql);
			if(isset($image_mobile_old['mobile_ad_code']))
            @unlink(ROOT_PATH. DATA_DIR . '/afficheimg/'.$image_mobile_old['mobile_ad_code']);
            if(isset($image_mobile_old['mobile_ad_code_webp']))
            @unlink(ROOT_PATH. DATA_DIR . '/afficheimg/'.$image_mobile_old['mobile_ad_code_webp']);
		
		$mobile_ad_code_tt = $_FILES['ad_img'];
		$mobile_ad_code_extension = strtolower(pathinfo($mobile_ad_code_tt['name'], PATHINFO_EXTENSION));
		if ($ad_code_extension === 'webp') {
			$mobile_img_up_info = basename($image->upload_image($_FILES['mobile_ad_img'], 'afficheimg','','jpg'));
            $mobile_ad_code = $mobile_img_up_info;
			
			$mobile_img_up_info_webp = basename($image->upload_image($_FILES['mobile_ad_img'], 'afficheimg','','webp'));
            $mobile_ad_code_webp = $mobile_img_up_info_webp;
		}else
		{
			$mobile_img_up_info_webp = basename($image->upload_image($_FILES['mobile_ad_img'], 'afficheimg','','webp'));
            $mobile_ad_code_webp = $mobile_img_up_info_webp;
			$mobile_img_up_info = basename($image->upload_image($_FILES['mobile_ad_img'], 'afficheimg','','jpg'));
            $mobile_ad_code = $mobile_img_up_info;
		}
		
            
        }
        if (!empty($_POST['img_url']))
        {
            $ad_code = "ad_code = '$_POST[img_url]', ";
        }
    }

    /* 如果是编辑Flash广告 */
    elseif ($type == 1)
    {
        if ((isset($_FILES['upfile_flash']['error']) && $_FILES['upfile_flash']['error'] == 0) || (!isset($_FILES['upfile_flash']['error']) && isset($_FILES['upfile_flash']['tmp_name']) && $_FILES['upfile_flash']['tmp_name'] != 'none'))
        {
            /* 检查文件类型 */
            if ($_FILES['upfile_flash']['type'] != "application/x-shockwave-flash")
            {
                $link[] = array('text' => $_LANG['go_back'], 'href' => 'javascript:history.back(-1)');
                sys_msg($_LANG['upfile_flash_type'], 0, $link);
            }
            /* 生成文件名 */
            $urlstr = date('Ymd');
            for ($i = 0; $i < 6; $i++)
            {
                $urlstr .= chr(mt_rand(97, 122));
            }

            $source_file = $_FILES['upfile_flash']['tmp_name'];
            $target      = ROOT_PATH . DATA_DIR . '/afficheimg/';
            $file_name   = $urlstr .'.swf';

            if (!move_upload_file($source_file, $target.$file_name))
            {
                $link[] = array('text' => $_LANG['go_back'], 'href' => 'javascript:history.back(-1)');
                sys_msg($_LANG['upfile_error'], 0, $link);
            }
            else
            {
                $ad_code = "ad_code = '$file_name', ";
            }
        }
        elseif (!empty($_POST['flash_url']))
        {
            if (substr(strtolower($_POST['flash_url']), strlen($_POST['flash_url']) - 4) != '.swf')
            {
                $link[] = array('text' => $_LANG['go_back'], 'href' => 'javascript:history.back(-1)');
                sys_msg($_LANG['upfile_flash_type'], 0, $link);
            }
            $ad_code = "ad_code = '".$_POST['flash_url']."', ";
        }
        else
        {
            $ad_code = '';
        }

    }

    /* 编辑代码类型的广告 */
    elseif ($type == 2)
    {
        $ad_code = "ad_code = '$_POST[ad_code]', ";
    }

    /* 编辑文本类型的广告 */
    if ($type == 3)
    {
        $ad_code = "ad_code = '$_POST[ad_text]', ";
    }
    $area_shop_price = '';
	$area_string = '';
    if(isset($_POST['area_shop_price']))
    {
    	foreach ($_POST['area_shop_price'] as $key=>$value)
    	{
    		if(count($_POST['area_shop_price'])-1 == $key)
    		{
    			$area_string= $area_string.$value;
    		}else
    		{
    			$area_string= $area_string.$value.",";
    		}
    
    	}
    }else
    {
    	$area_string = 0;
    }
    $area_shop_price = $area_string;
	
	
	
    $ad_code = str_replace('../' . DATA_DIR . '/afficheimg/', '', $ad_code);

   if(isset($ad_code)&&$type!=0)
   {
	   $ad_code = mysqli_real_escape_string($db->link_id, $_POST['ad_code']); // 深度转义
   }
    /* 更新信息 
    $sql = "UPDATE " .$ecs->table('ad'). " SET ".
            "position_id = '$_POST[position_id]', ".
            "ad_name     = '$_POST[ad_name]', ".
            "ad_name_en     = '$_POST[ad_name_en]', ".
            "ad_link     = '$ad_link', ".
            $ad_code.$mobile_ad_code.
            "start_time  = '$start_time', ".
            "end_time    = '$end_time', ".
            "link_man    = '$_POST[link_man]', ".
            "link_email  = '$_POST[link_email]', ".
            "link_phone  = '$_POST[link_phone]', ".
            "rate_areaid ='$area_shop_price',".
            "heights ='$_POST[heights]',".
            "enabled     = '$_POST[enabled]' ,".
            "sort_order     = '$sort_order' ,".
            "is_type = '$_POST[is_type]'".
            "WHERE ad_id = '$id'";*/
			
			// 修改更新SQL语句（安全写法）
$sql = "UPDATE " . $ecs->table('ad') . " SET
        position_id = '" . intval($_POST['position_id']) . "',
        ad_name = '" . mysqli_real_escape_string($db->link_id, $_POST['ad_name']) . "',
        ad_link = '" . mysqli_real_escape_string($db->link_id, $ad_link) . "',
        ad_code = '" . mysqli_real_escape_string($db->link_id, $ad_code) . "', 
		ad_code_webp = '" . mysqli_real_escape_string($db->link_id, $ad_code_webp) . "', 
		mobile_ad_code = '" . mysqli_real_escape_string($db->link_id, $mobile_ad_code) . "', 
		mobile_ad_code_webp = '" . mysqli_real_escape_string($db->link_id, $mobile_ad_code_webp) . "', 
		start_time  = '$start_time', ".
            "end_time    = '$end_time', ".
            "link_man    = '$_POST[link_man]', ".
            "link_email  = '$_POST[link_email]', ".
            "link_phone  = '$_POST[link_phone]', ".
            "rate_areaid ='$area_shop_price',".
            "heights ='$_POST[heights]',".
            "enabled     = '$_POST[enabled]' ,".
            "sort_order     = '$sort_order' ,".
            "is_type = '$_POST[is_type]'". " WHERE ad_id = '" . intval($id) . "'";
			
    $db->query($sql);

   /* 记录管理员操作 */
   admin_log($_POST['ad_name'], 'edit', 'ads');

   clear_cache_files(); // 清除模版缓存

   /* 提示信息 */
   $href[] = array('text' => $_LANG['back_ads_list'], 'href' => 'ads.php?act=list');
   sys_msg($_LANG['edit'] .' '.$_POST['ad_name'].' '. $_LANG['attradd_succed'], 0, $href);

}

/*------------------------------------------------------ */
//--生成广告的JS代码
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'add_js')
{
    admin_priv('ad_manage');

    /* 编码 */
    $lang_list = array(
        'UTF8'   => $_LANG['charset']['utf8'],
        'GB2312' => $_LANG['charset']['zh_cn'],
        'BIG5'   => $_LANG['charset']['zh_tw'],
    );

    $js_code  = "<script type=".'"'."text/javascript".'"';
    $js_code .= ' src='.'"'.$ecs->url().'affiche.php?act=js&type='.$_REQUEST['type'].'&ad_id='.intval($_REQUEST['id']).'"'.'></script>';

    $site_url = $ecs->url().'affiche.php?act=js&type='.$_REQUEST['type'].'&ad_id='.intval($_REQUEST['id']);

    $smarty->assign('ur_here',     $_LANG['add_js_code']);
    $smarty->assign('action_link', array('href' => 'ads.php?act=list', 'text' => $_LANG['ad_list']));
    $smarty->assign('url',         $site_url);
    $smarty->assign('js_code',     $js_code);
    $smarty->assign('lang_list',   $lang_list);

    assign_query_info();
    $smarty->display('ads_js.htm');
}

/*------------------------------------------------------ */
//-- 编辑广告名称
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_ad_name')
{
    check_authz_json('ad_manage');

    $id      = intval($_POST['id']);
    $ad_name = json_str_iconv(trim($_POST['val']));

    /* 检查广告名称是否重复 */
    if ($exc->num('ad_name', $ad_name, $id) != 0)
    {
        make_json_error(sprintf($_LANG['ad_name_exist'], $ad_name));
    }
    else
    {
        if ($exc->edit("ad_name = '$ad_name'", $id))
        {
            admin_log($ad_name,'edit','ads');
            make_json_result(stripslashes($ad_name));
        }
        else
        {
            make_json_error($db->error());
        }
    }
}
/*------------------------------------------------------ */
//-- 编辑广告排序
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_sort_order')
{
    check_authz_json('ad_manage');

    $id      = intval($_POST['id']);
    $sort_order = intval($_POST['val']);

    $sql ="UPDATE ".$ecs->table('ad')." SET sort_order = $sort_order WHERE ad_id =$id";

    if ($db->query($sql)){
        make_json_result($sort_order);
    }
}

/*------------------------------------------------------ */
//-- 删除广告位置
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'remove')
{
    check_authz_json('ad_manage');

    $id = intval($_GET['id']);
    $img = $exc->get_name($id, 'ad_code');
	$img_mobile = $exc->get_name($id, 'mobile_ad_code');
	$img_webp = $exc->get_name($id, 'ad_code_webp');
	$img_mobile_webp = $exc->get_name($id, 'mobile_ad_code_webp');
   $exc->drop($id);

    if ((strpos($img, 'http://') === false) && (strpos($img, 'https://') === false))
    {
        $img_name = basename($img);
		@unlink(ROOT_PATH. DATA_DIR . '/afficheimg/'.$img_name);
		$img_mobile_name = basename($img_mobile);
		@unlink(ROOT_PATH. DATA_DIR . '/afficheimg/'.$img_mobile_name);
        $img_webp_name = basename($img_webp);
		@unlink(ROOT_PATH. DATA_DIR . '/afficheimg/'.$img_webp_name);
		$img_mobile_webpname = basename($img_mobile_webp);
		@unlink(ROOT_PATH. DATA_DIR . '/afficheimg/'.$img_mobile_webpname);
    }

    admin_log('', 'remove', 'ads');

    $url = 'ads.php?act=query&' . str_replace('act=remove', '', $_SERVER['QUERY_STRING']);

    ecs_header("Location: $url\n");
    exit;
}

/* 获取广告数据列表 */
function get_adslist()
{
    /* 过滤查询 */
    $pid = !empty($_REQUEST['pid']) ? intval($_REQUEST['pid']) : 0;

    $filter = array();
	if(isset($_REQUEST['select_type']))
	$select_type = $_REQUEST['select_type'];
	
	if(isset($select_type)&&$select_type)
	{
		$filter['sort_order'] = ',ad.'.$select_type.' desc ';
	}else
	{
		$filter['sort_order'] = empty($_REQUEST['sort_order']) ? 'DESC' : trim($_REQUEST['sort_order']); 
	}
	if(isset($select_type)&&($select_type=='click_count'||$select_type=='sort_order'))
	{
		
		$filter['sort_by']    = '';
		$filter['sort_order'] = ' ad.'.$select_type.' desc ';
	}else{
		
		$filter['sort_by']    = empty($_REQUEST['sort_by']) ? 'ad.position_id' : trim($_REQUEST['sort_by']);
	}
	if($filter['sort_order']=='ad.sort_order desc')
	{
		$filter['sort_by']    = '';
	}
   
   // 

   $filter['rate_areaid'] = empty($_REQUEST['rate_areaid']) ? 0 : intval($_REQUEST['rate_areaid']);

    $where = 'WHERE 1 ';
    if ($pid > 0)
    {
        $where .= " AND ad.position_id = '$pid' ";
    }
    if($filter['rate_areaid'] > 0){
        $where .= " AND ad.rate_areaid like '%".$filter['rate_areaid']."%'";
    }

    /* 获得总记录数据 */
    $sql = 'SELECT COUNT(*) FROM ' .$GLOBALS['ecs']->table('ad'). ' AS ad ' . $where;
    $filter['record_count'] = $GLOBALS['db']->getOne($sql);

    $filter = page_and_size($filter);
$start_date = local_strtotime('-24 months');
	
   // $where .= ' and  o.add_time> '.$start_date;
    /* 获得广告数据 */
    $arr = array();
	/*
	SELECT ad.* ,IFNULL(o.ad_stats,0) as ad_stats,p.position_name
from ecs_ad as ad
LEFT JOIN ecs_ad_position as p ON p.position_id = ad.position_id 
LEFT JOIN (
		SELECT from_ad,count(*) as ad_stats
		from ecs_order_info
		where from_ad != 0
		GROUP BY from_ad
) as o ON ad.ad_id = o.from_ad 
ORDER by ad.position_id DESC,ad.ad_id
	*/
    /*$sql = 'SELECT ad.*, COUNT(o.order_id) AS ad_stats, p.position_name '.
            'FROM ' .$GLOBALS['ecs']->table('ad'). 'AS ad ' .
            'LEFT JOIN ' . $GLOBALS['ecs']->table('ad_position'). ' AS p ON p.position_id = ad.position_id '.
            'LEFT JOIN ' . $GLOBALS['ecs']->table('order_info'). " AS o ON o.from_ad = ad.ad_id $where " .
            'GROUP BY ad.ad_id '.
            'ORDER by '.$filter['sort_by'].' '.$filter['sort_order'];*/
$sql = 'SELECT ad.*, IFNULL(o.ad_stats,0) as ad_stats, p.position_name '.
            'FROM ' .$GLOBALS['ecs']->table('ad'). 'AS ad ' .
            'LEFT JOIN ' . $GLOBALS['ecs']->table('ad_position'). ' AS p ON p.position_id = ad.position_id '.
            'LEFT JOIN (SELECT from_ad,count(*) as ad_stats
		from' . $GLOBALS['ecs']->table('order_info'). " where from_ad != 0
		GROUP BY from_ad  ) AS o ON ad.ad_id = o.from_ad   $where " .
            'GROUP BY ad.ad_id '.
            'ORDER by '.$filter['sort_by'].' '.$filter['sort_order'];
			
    $res = $GLOBALS['db']->selectLimit($sql, $filter['page_size'], $filter['start']);

    while ($rows = $GLOBALS['db']->fetchRow($res))
    {
         /* 广告类型的名称 */
         $rows['type']  = ($rows['media_type'] == 0) ? $GLOBALS['_LANG']['ad_img']   : '';
         $rows['type'] .= ($rows['media_type'] == 1) ? $GLOBALS['_LANG']['ad_flash'] : '';
         $rows['type'] .= ($rows['media_type'] == 2) ? $GLOBALS['_LANG']['ad_html']  : '';
         $rows['type'] .= ($rows['media_type'] == 3) ? $GLOBALS['_LANG']['ad_text']  : '';

         $sql = "SELECT area_name FROM ".$GLOBALS['ecs']->table('area_exchange_rate')." WHERE area_exchange_rate_id in(".$rows['rate_areaid'].")";
         $rate_list = $GLOBALS['db']->getAll($sql);
         $rate_string = '';
         foreach ($rate_list as $key =>$value)
         {
         	$rate_string = $rate_string.' '.$value['area_name'];
         }
         $rows['rate'] = $rate_string;
         /* 格式化日期 */
         $rows['start_date']    = local_date($GLOBALS['_CFG']['date_format'], $rows['start_time']);
         $rows['end_date']      = local_date($GLOBALS['_CFG']['date_format'], $rows['end_time']);

         $arr[] = $rows;
    }

    return array('ads' => $arr, 'filter' => $filter, 'page_count' => $filter['page_count'], 'record_count' => $filter['record_count']);
}

function get_ad_position(){
    $sql = "select * from ".$GLOBALS['ecs']->table('ad_position');

    return $GLOBALS['db']->getAll($sql);
}

?>