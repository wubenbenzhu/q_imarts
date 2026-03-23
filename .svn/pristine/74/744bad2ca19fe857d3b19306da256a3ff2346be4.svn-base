<?php

/**
 * ECSHOP 管理中心品牌管理
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: liubo $
 * $Id: brand.php 17217 2011-01-19 06:29:08Z liubo $
*/

define('IN_ECS', true);

require(dirname(__FILE__) . '/includes/init.php');
include_once(ROOT_PATH . 'includes/cls_image.php');
$image = new cls_image($_CFG['bgcolor']);

$exc = new exchange($ecs->table("brand"), $db, 'brand_id', 'brand_name');

/*------------------------------------------------------ */
//-- 品牌列表
/*------------------------------------------------------ */
if ($_REQUEST['act'] == 'list')
{
    $smarty->assign('ur_here',      $_LANG['06_goods_brand_list']);
    $smarty->assign('action_link',  array('text' => $_LANG['07_brand_add'], 'href' => 'brand.php?act=add'));
    $smarty->assign('full_page',    1);

    $brand_list = get_brandlist();

    $smarty->assign('brand_list',   $brand_list['brand']);
    $smarty->assign('filter',       $brand_list['filter']);
    $smarty->assign('record_count', $brand_list['record_count']);
    $smarty->assign('page_count',   $brand_list['page_count']);

    assign_query_info();
    $smarty->display('brand_list.htm');
}

/*------------------------------------------------------ */
//-- 添加品牌
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'add')
{
    /* 权限判断 */
    admin_priv('brand_manage');
    $areaname_online = area_exchange_rate_list();
    $smarty->assign('areaname_online',$areaname_online);
    $smarty->assign('ur_here',     $_LANG['07_brand_add']);
    $smarty->assign('action_link', array('text' => $_LANG['06_goods_brand_list'], 'href' => 'brand.php?act=list'));
    $smarty->assign('form_action', 'insert');

    assign_query_info();
    $smarty->assign('brand', array('sort_order'=>50, 'is_show'=>1));
    $smarty->display('brand_info.htm');
}
elseif ($_REQUEST['act'] == 'insert')
{
    /*检查品牌名是否重复*/
    admin_priv('brand_manage');

    $is_show = isset($_REQUEST['is_show']) ? intval($_REQUEST['is_show']) : 0;
    $is_enabled = isset($_REQUEST['is_enabled']) ? intval($_REQUEST['is_enabled']) : 0;
    
    $is_only = $exc->is_only('brand_name', $_POST['brand_name']);

    if (!$is_only)
    {
        sys_msg(sprintf($_LANG['brandname_exist'], stripslashes($_POST['brand_name'])), 1);
    }

    /*对描述处理*/
    if (!empty($_POST['brand_desc']))
    {
        $_POST['brand_desc'] = $_POST['brand_desc'];
    }

     /*处理图片*/
   // $img_name = basename($image->upload_image($_FILES['brand_logo'],'brandlogo'));
	
	
	$img_name_p = $_FILES['brand_logo'];
	
	$img_name_extension = strtolower(pathinfo($img_name_p['name'], PATHINFO_EXTENSION));
	if ($img_name_extension === 'webp') {
		$img_name = basename($image->upload_image($img_name_p,'brandlogo','','jpg'));
		$img_name_webp = basename($image->upload_image($img_name_p,'brandlogo','','webp'));
		
	}else
	{
		$img_name_webp = basename($image->upload_image($img_name_p,'brandlogo','','webp'));
		$img_name = basename($image->upload_image($img_name_p,'brandlogo','','jpg'));
		
	}
	
	

     /*处理URL*/
    $site_url = sanitize_url( $_POST['site_url'] );
    $area_string = '';
    /*插入数据*/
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
	if(isset($_POST['brand_name']))
			{
				$_POST['brand_name'] = addslashes($_POST['brand_name']);
			}
	if(isset($_POST['brand_name_en']))
			{
				$_POST['brand_name_en'] = addslashes($_POST['brand_name_en']);
			}
	if(isset($_POST['brand_desc']))
			{
				$_POST['brand_desc'] = addslashes($_POST['brand_desc']);
			}
	if(isset($_POST['brand_desc_en']))
			{
				$_POST['brand_desc_en'] = addslashes($_POST['brand_desc_en']);
			}
    $sql = "INSERT INTO ".$ecs->table('brand')."(brand_name, brand_name_en, site_url, brand_desc,brand_desc_en, brand_logo,brand_logo_webp, is_show, sort_order,areaid,is_enabled) ".
           "VALUES ('$_POST[brand_name]', '$_POST[brand_name_en]', '$site_url', '$_POST[brand_desc]','$_POST[brand_desc_en]', '$img_name','$img_name_webp', '$is_show', '$_POST[sort_order]','$area_string','$is_enabled')";
    $db->query($sql);

    admin_log($_POST['brand_name'],'add','brand');

    /* 清除缓存 */
    clear_cache_files();

    $link[0]['text'] = $_LANG['continue_add'];
    $link[0]['href'] = 'brand.php?act=add';

    $link[1]['text'] = $_LANG['back_list'];
    $link[1]['href'] = 'brand.php?act=list';

    sys_msg($_LANG['brandadd_succed'], 0, $link);
}

/*------------------------------------------------------ */
//-- 编辑品牌
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit')
{
    /* 权限判断 */
    admin_priv('brand_manage');
    $sql = "SELECT brand_id, brand_name,brand_name_en, site_url, brand_logo, brand_desc,brand_desc_en,areaid, can_rank, brand_logo, is_show,is_enabled,sort_order ".
            "FROM " .$ecs->table('brand'). " WHERE brand_id='$_REQUEST[id]'";
    $brand = $db->GetRow($sql);
    $areaname_online = area_exchange_rate_list();
    $areaname_list =  areaname_list();
    $areaname_list_sl = $areaname_list;
    $listarea = explode(',', $brand['areaid']);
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

    //会员等级
    $brand['user_rank'] = $db->getAll("SELECT * FROM " .$ecs->table('user_rank'));

    if(!empty($brand['can_rank'])){
        $can_list = explode(',',$brand['can_rank']);
        foreach($brand['user_rank'] as $k=>$v){
            foreach($can_list as $vc){
                if($v['rank_id'] == $vc){
                    $brand['user_rank'][$k]['type'] = 1;
                }
            }
        }
    }

    //获取旧的会员等级
    $sql = "SELECT can_rank FROM " . $ecs->table('brand') . " WHERE brand_id = '" . $_REQUEST['id'] . "'";
    $rank_old = $db->getRow($sql);

    $smarty->assign('areaname_online',$areaname_online);
    $smarty->assign('ur_here',     $_LANG['brand_edit']);
    $smarty->assign('action_link', array('text' => $_LANG['06_goods_brand_list'], 'href' => 'brand.php?act=list&' . list_link_postfix()));
    $smarty->assign('brand',       $brand);
    $smarty->assign('rank_old',    $rank_old['can_rank']);
    $smarty->assign('form_action', 'updata');

    assign_query_info();
    $smarty->display('brand_info.htm');
}
elseif ($_REQUEST['act'] == 'updata')
{
    admin_priv('brand_manage');

    if ($_POST['brand_name'] != $_POST['old_brandname'])
    {
        /*检查品牌名是否相同*/
        $is_only = $exc->is_only('brand_name', $_POST['brand_name'], $_POST['id']);

        if (!$is_only)
        {
            sys_msg(sprintf($_LANG['brandname_exist'], stripslashes($_POST['brand_name'])), 1);
        }
    }

    /*对描述处理*/
    if (!empty($_POST['brand_desc']))
    {
        $_POST['brand_desc'] = $_POST['brand_desc'];
    }
    
    $is_show = isset($_REQUEST['is_show']) ? intval($_REQUEST['is_show']) : 0;
    $is_enabled = isset($_REQUEST['is_enabled']) ? intval($_REQUEST['is_enabled']) : 0;
     /*处理URL*/
    $site_url = sanitize_url( $_POST['site_url'] );
    $area_string = '';
    /*插入数据*/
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
    /* 处理图片 */
    //$img_name = basename($image->upload_image($_FILES['brand_logo'],'brandlogo'));
	
	$img_name_p = $_FILES['brand_logo'];
	
	$img_name_extension = strtolower(pathinfo($img_name_p['name'], PATHINFO_EXTENSION));
	if ($img_name_extension === 'webp') {
		$img_name = basename($image->upload_image($img_name_p,'brandlogo','','jpg'));
		$img_name_webp = basename($image->upload_image($img_name_p,'brandlogo','','webp'));
		
	}else
	{
		$img_name_webp = basename($image->upload_image($img_name_p,'brandlogo','','webp'));
		$img_name = basename($image->upload_image($img_name_p,'brandlogo','','jpg'));
		
	}
	if(isset($_POST['brand_name']))
			{
				$_POST['brand_name'] = addslashes($_POST['brand_name']);
			}
	if(isset($_POST['brand_name_en']))
			{
				$_POST['brand_name_en'] = addslashes($_POST['brand_name_en']);
			}
	if(isset($_POST['brand_desc']))
			{
				$_POST['brand_desc'] = addslashes($_POST['brand_desc']);
			}
	if(isset($_POST['brand_desc_en']))
			{
				$_POST['brand_desc_en'] = addslashes($_POST['brand_desc_en']);
			}
    $param = "brand_name = '$_POST[brand_name]', brand_name_en = '$_POST[brand_name_en]',  site_url='$site_url', brand_desc='$_POST[brand_desc]', brand_desc_en='$_POST[brand_desc_en]',is_show='$is_show', sort_order='$_POST[sort_order]',is_enabled='$is_enabled' ";
    if (!empty($img_name))
    {
        //有图片上传
        $param .= " ,brand_logo = '$img_name',brand_logo_webp = '$img_name_webp' ";
		//要处理删除旧的图片
		$sql_up_im = "select brand_logo,brand_logo_webp from ".$ecs->table('brand')." where brand_id=".$_POST['id'];
		$img_r = $db->getRow($sql_up_im);
		if(isset($img_r['brand_logo']))
		@unlink(ROOT_PATH . DATA_DIR . '/brandlogo/' .$img_r['brand_logo']);//删除图片
		if(isset($img_r['brand_logo_webp']))
		@unlink(ROOT_PATH . DATA_DIR . '/brandlogo/' .$img_r['brand_logo_webp']);//删除图片
		//要处理删除旧的图片
    }
    $param .= " ,areaid = '$area_string' ";
    if ($exc->edit($param,  $_POST['id']))
    {
        /* 清除缓存 */
        clear_cache_files();

        admin_log($_POST['brand_name'], 'edit', 'brand');

        $link[0]['text'] = $_LANG['back_list'];
        $link[0]['href'] = 'brand.php?act=list&' . list_link_postfix();
        $note = vsprintf($_LANG['brandedit_succed'], $_POST['brand_name']);
        sys_msg($note, 0, $link);
    }
    else
    {
        die($db->error());
    }
}

/*------------------------------------------------------ */
//-- 编辑品牌名称
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_brand_name')
{
    check_authz_json('brand_manage');

    $id     = intval($_POST['id']);
    $name   = json_str_iconv(trim($_POST['val']));

    /* 检查名称是否重复 */
    if ($exc->num("brand_name",$name, $id) != 0)
    {
        make_json_error(sprintf($_LANG['brandname_exist'], $name));
    }
    else
    {
        if ($exc->edit("brand_name = '$name'", $id))
        {
            admin_log($name,'edit','brand');
            make_json_result(stripslashes($name));
        }
        else
        {
            make_json_result(sprintf($_LANG['brandedit_fail'], $name));
        }
    }
}

elseif($_REQUEST['act'] == 'add_brand')
{
    $brand = empty($_REQUEST['brand']) ? '' : json_str_iconv(trim($_REQUEST['brand']));

    if(brand_exists($brand))
    {
        make_json_error($_LANG['brand_name_exist']);
    }
    else
    {
        $sql = "INSERT INTO " . $ecs->table('brand') . "(brand_name)" .
               "VALUES ( '$brand')";

        $db->query($sql);
        $brand_id = $db->insert_id();

        $arr = array("id"=>$brand_id, "brand"=>$brand);

        make_json_result($arr);
    }
}
/*------------------------------------------------------ */
//-- 编辑排序序号
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_sort_order')
{
    check_authz_json('brand_manage');

    $id     = intval($_POST['id']);
    $order  = intval($_POST['val']);
    $name   = $exc->get_name($id);

    if ($exc->edit("sort_order = '$order'", $id))
    {
        admin_log(addslashes($name),'edit','brand');

        make_json_result($order);
    }
    else
    {
        make_json_error(sprintf($_LANG['brandedit_fail'], $name));
    }
}

/*------------------------------------------------------ */
//-- 切换是否显示
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'toggle_show')
{
    check_authz_json('brand_manage');

    $id     = intval($_POST['id']);
    $val    = intval($_POST['val']);

    $exc->edit("is_show='$val'", $id);

    make_json_result($val);
}
elseif ($_REQUEST['act'] == 'toggle_is_enabled')
{
	check_authz_json('brand_manage');

	$id     = intval($_POST['id']);
	$val    = intval($_POST['val']);

	$exc->edit("is_enabled='$val'", $id);

	make_json_result($val);
}
/*------------------------------------------------------ */
//-- 删除品牌
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'remove')
{
    check_authz_json('brand_manage');

    $id = intval($_GET['id']);

    /* 删除该品牌的图标 */
    $sql = "SELECT brand_logo FROM " .$ecs->table('brand'). " WHERE brand_id = '$id'";
    $logo_name = $db->getOne($sql);
    if (!empty($logo_name))
    {
        @unlink(ROOT_PATH . DATA_DIR . '/brandlogo/' .$logo_name);
    }

    $exc->drop($id);

    /* 更新商品的品牌编号 */
    $sql = "UPDATE " .$ecs->table('goods'). " SET brand_id=0 WHERE brand_id='$id'";
    $db->query($sql);

    $url = 'brand.php?act=query&' . str_replace('act=remove', '', $_SERVER['QUERY_STRING']);

    ecs_header("Location: $url\n");
    exit;
}

/*------------------------------------------------------ */
//-- 删除品牌图片
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'drop_logo')
{
    /* 权限判断 */
    admin_priv('brand_manage');
    $brand_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

    /* 取得logo名称 */
    $sql = "SELECT brand_logo FROM " .$ecs->table('brand'). " WHERE brand_id = '$brand_id'";
    $logo_name = $db->getOne($sql);

    if (!empty($logo_name))
    {
        @unlink(ROOT_PATH . DATA_DIR . '/brandlogo/' .$logo_name);
        $sql = "UPDATE " .$ecs->table('brand'). " SET brand_logo = '' WHERE brand_id = '$brand_id'";
        $db->query($sql);
    }
    $link= array(array('text' => $_LANG['brand_edit_lnk'], 'href' => 'brand.php?act=edit&id=' . $brand_id), array('text' => $_LANG['brand_list_lnk'], 'href' => 'brand.php?act=list'));
    sys_msg($_LANG['drop_brand_logo_success'], 0, $link);
}

/*------------------------------------------------------ */
//-- 排序、分页、查询
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'query')
{
    $brand_list = get_brandlist();
    $smarty->assign('brand_list',   $brand_list['brand']);
    $smarty->assign('filter',       $brand_list['filter']);
    $smarty->assign('record_count', $brand_list['record_count']);
    $smarty->assign('page_count',   $brand_list['page_count']);

    make_json_result($smarty->fetch('brand_list.htm'), '',
        array('filter' => $brand_list['filter'], 'page_count' => $brand_list['page_count']));
}

elseif($_REQUEST['act'] == 'insert_pro')
{
    $goods_id = empty($_GET['goods_id'])? 0 : intval($_GET['goods_id']);
    $brand_id = empty($_GET['brand_id'])? 0 : intval($_GET['brand_id']);
    if(empty($brand_id)){
        make_json_error('會員等級错误');
    }

    //获取旧的会员等级
    $sql = "SELECT can_rank FROM " . $ecs->table('brand') . " WHERE brand_id = '" . $brand_id . "'";
    $rank_old = $db->getRow($sql);

    //获取新的会员等级
    $rank_new['can_rank'] = $_GET['rank_new'];

    //获取其中一条商品id
    $sql = "SELECT goods_id FROM ".$GLOBALS['ecs']->table('goods')." WHERE brand_id='".$brand_id . "' AND goods_id > '" .$goods_id."'";
    $goods_id = $GLOBALS['db']->getOne($sql);

    if(empty($goods_id)){
        $sql = "update ".$GLOBALS['ecs']->table('brand')." SET can_rank = '". $rank_new['can_rank'] ."' WHERE brand_id = '". $brand_id ."'";
        $GLOBALS['db']->query($sql);
        make_json_error('补全完成');
    }

    //获取区域
    $sql = "select area_exchange_rate_id from ".$GLOBALS['ecs']->table('area_exchange_rate');
    $rateid_list = $GLOBALS['db']->getAll($sql);

    if(empty($rank_old['can_rank'])){
        if(!empty($rank_new['can_rank'])){
                $can_rank_list = explode(',', $rank_new['can_rank']);
                foreach ($can_rank_list as $ck=>$cv)
                {
                    foreach ($rateid_list as $rk=>$rv)
                    {
                        //更新价格
                        $sql = "update ".$GLOBALS['ecs']->table('price_area')." set price=(select price from ( SELECT price FROM ".$GLOBALS['ecs']->table('price_area').
                            " where goods_id=".$goods_id." and price_type='shop_price' and areaid=0 and areaid_rate=".$rv['area_exchange_rate_id']." limit 1) as temtable )"
                            ." where goods_id=".$goods_id." and price_type='user_price'  and areaid_rate=".$rv['area_exchange_rate_id']." and hd_id=".$cv;
                        $GLOBALS['db']->query($sql);
                    }
                }
        }
    }else{//更新
        $new_list = explode(',', $rank_new['can_rank']);
        $old_list = explode(',', $rank_old['can_rank']);

        $l=array_intersect($new_list,$old_list);

        $l_new = array_diff($new_list,$l);
        $l_old = array_diff($old_list,$l);

        foreach ($l_new as $ck=>$cv)
        {
            foreach ($rateid_list as $rk=>$rv)
            {
                //更新价格
                $sql = "update ".$GLOBALS['ecs']->table('price_area')." set price=(select price from ( SELECT price FROM ".$GLOBALS['ecs']->table('price_area').
                    " where goods_id=".$goods_id." and price_type='shop_price' and areaid=0 and areaid_rate=".$rv['area_exchange_rate_id']." limit 1) as temtable )"
                    ." where goods_id=".$goods_id." and price_type='user_price'  and areaid_rate=".$rv['area_exchange_rate_id']." and hd_id=".$cv;
                $GLOBALS['db']->query($sql);
            }
        }

        foreach ($l_old as $ck=>$cv)
        {
            foreach ($rateid_list as $rk=>$rv)
            {
                //更新价格
                $sql = "update ".$GLOBALS['ecs']->table('price_area')." set price=-1"
                    ." where goods_id=".$goods_id." and price_type='user_price'  and areaid_rate=".$rv['area_exchange_rate_id']." and hd_id=".$cv;
                $GLOBALS['db']->query($sql);
            }
        }
    }

    if(empty($goods_id)){      
        make_json_error('补全完成');
    }
    $res['goods_id'] = $goods_id;
    make_json_result($res);
   
}
/**
 * 获取品牌列表
 *
 * @access  public
 * @return  array
 */
function get_brandlist()
{
    $result = get_filter();
    if ($result === false)
    {
        /* 分页大小 */
        $filter = array();

        /* 记录总数以及页数 */
        if (isset($_POST['brand_name']))
        {
            $sql = "SELECT COUNT(*) FROM ".$GLOBALS['ecs']->table('brand') .' WHERE brand_name = \''.$_POST['brand_name'].'\'';
        }
        else
        {
            $sql = "SELECT COUNT(*) FROM ".$GLOBALS['ecs']->table('brand');
        }

        $filter['record_count'] = $GLOBALS['db']->getOne($sql);

        $filter = page_and_size($filter);

        /* 查询记录 */
        if (isset($_POST['brand_name']))
        {
            if(strtoupper(EC_CHARSET) == 'GBK')
            {
                $keyword = iconv("UTF-8", "gb2312", $_POST['brand_name']);
            }
            else
            {
                $keyword = $_POST['brand_name'];
            }
            $sql = "SELECT * FROM ".$GLOBALS['ecs']->table('brand')." WHERE brand_name like '%{$keyword}%' ORDER BY sort_order ASC";
        }
        else
        {
            $sql = "SELECT * FROM ".$GLOBALS['ecs']->table('brand')." ORDER BY sort_order ASC";
        }

        set_filter($filter, $sql);
    }
    else
    {
        $sql    = $result['sql'];
        $filter = $result['filter'];
    }
    $res = $GLOBALS['db']->selectLimit($sql, $filter['page_size'], $filter['start']);

    $arr = array();
    while ($rows = $GLOBALS['db']->fetchRow($res))
    {
        $brand_logo = empty($rows['brand_logo']) ? '' :
            '<a href="../' . DATA_DIR . '/brandlogo/'.$rows['brand_logo'].'" target="_brank"><img src="images/picflag.gif" width="16" height="16" border="0" alt='.$GLOBALS['_LANG']['brand_logo'].' /></a>';
        $site_url   = empty($rows['site_url']) ? 'N/A' : '<a href="'.$rows['site_url'].'" target="_brank">'.$rows['site_url'].'</a>';

        if(!empty($rows['areaid'])&&$rows['areaid']!='')
        {
        	$sql = "SELECT * FROM ".$GLOBALS['ecs']->table('area_exchange_rate')." WHERE area_exchange_rate_id in(".$rows['areaid'].") ";
        	$areaid_list = $GLOBALS['db']->getAll($sql);
        	$area_string = '';
        	foreach ($areaid_list as $key=>$value)
        	{
        		if(count($areaid_list)-1 == $key)
        		{
        			$area_string= $area_string.$value['area_name'];
        		}else
        		{
        			$area_string= $area_string.$value['area_name'].",";
        		}
        	}
        	$rows['area_string'] = $area_string;
        }
        
        $rows['brand_logo'] = $brand_logo;
        $rows['site_url']   = $site_url;

        $arr[] = $rows;
    }

    return array('brand' => $arr, 'filter' => $filter, 'page_count' => $filter['page_count'], 'record_count' => $filter['record_count']);
}

?>
