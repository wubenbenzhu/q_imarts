<?php

/**
 * ECSHOP 商品分类管理程序
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: liubo $
 * $Id: category.php 17217 2011-01-19 06:29:08Z liubo $
*/

define('IN_ECS', true);

require(dirname(__FILE__) . '/includes/init.php');
include_once(ROOT_PATH . 'includes/cls_image.php');
$image = new cls_image($_CFG['bgcolor']);
$exc = new exchange($ecs->table("category"), $db, 'cat_id', 'cat_name');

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
//-- 商品分类列表
/*------------------------------------------------------ */
if ($_REQUEST['act'] == 'list')
{
    /* 获取分类列表 */
    $cat_list = cat_list(0, 0, false);

    /* 模板赋值 */
    $smarty->assign('ur_here',      $_LANG['03_category_list']);
    $smarty->assign('action_link',  array('href' => 'category.php?act=add', 'text' => $_LANG['04_category_add']));
    $smarty->assign('full_page',    1);
	
	
    $smarty->assign('cat_info',     $cat_list);

    /* 列表页面 */
    assign_query_info();
    $smarty->display('category_list.htm');
}

/*------------------------------------------------------ */
//-- 排序、分页、查询
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'query')
{
	
    $cat_list = getCatListByCatName(0, 0, false);
   
    $smarty->assign('cat_info',     $cat_list);

    make_json_result($smarty->fetch('category_list.htm'));
}

/*------------------------------------------------------ */
//-- 添加商品分类
/*------------------------------------------------------ */
if ($_REQUEST['act'] == 'add')
{
    /* 权限检查 */
    admin_priv('cat_manage');



    /* 模板赋值 */
    $smarty->assign('ur_here',      $_LANG['04_category_add']);
    $smarty->assign('action_link',  array('href' => 'category.php?act=list', 'text' => $_LANG['03_category_list']));
    
    $smarty->assign('goods_type_list',  goods_type_search_list(0)); // 取得商品类型
    $attr_list = get_attr_search_list();
    $smarty->assign('attr_list',        $attr_list); // 取得商品属性

    $smarty->assign('cat_select',   cat_list(0, 0, true));
    $smarty->assign('form_act',     'insert');
    $smarty->assign('cat_info',     array('is_show' => 1));



    /* 显示页面 */
    assign_query_info();
    $smarty->display('category_info.htm');
}

/*------------------------------------------------------ */
//-- 商品分类添加时的处理
/*------------------------------------------------------ */
if ($_REQUEST['act'] == 'insert')
{
    /* 权限检查 */
    admin_priv('cat_manage');

    /* 初始化变量 */
    $cat['cat_id']       = !empty($_POST['cat_id'])       ? intval($_POST['cat_id'])     : 0;
    $cat['parent_id']    = !empty($_POST['parent_id'])    ? intval($_POST['parent_id'])  : 0;
    $cat['sort_order']   = !empty($_POST['sort_order'])   ? intval($_POST['sort_order']) : 0;
    // 获取原始 POST 数据
	$rawKeywords    = !empty($_POST['keywords'])     ? trim($_POST['keywords'])     : '';
	$rawKeywords_en = !empty($_POST['keywords_en'])  ? trim($_POST['keywords_en'])  : '';
	$rawCatDesc     = !empty($_POST['cat_desc'])     ? trim($_POST['cat_desc'])     : '';
	$rawCatDesc_en  = !empty($_POST['cat_desc_en'])  ? trim($_POST['cat_desc_en'])  : '';

	// 正确转义字符串
	$cat['keywords']     = addslashes($rawKeywords);
	$cat['keywords_en']  = addslashes($rawKeywords_en);
	$cat['cat_desc']     = addslashes($rawCatDesc);
	$cat['cat_desc_en']  = addslashes($rawCatDesc_en);
	
	
	
	
    $cat['measure_unit'] = !empty($_POST['measure_unit']) ? trim($_POST['measure_unit']) : '';
    $cat['cat_name']     = !empty($_POST['cat_name'])     ? trim($_POST['cat_name'])     : '';
    $cat['cat_name_en']     = !empty($_POST['cat_name_en'])     ? addslashes(trim($_POST['cat_name_en']))     : '';
    $cat['show_in_nav']  = !empty($_POST['show_in_nav'])  ? intval($_POST['show_in_nav']): 0;
    $cat['style']        = !empty($_POST['style'])        ? trim($_POST['style'])        : '';
    $cat['is_show']      = !empty($_POST['is_show'])      ? intval($_POST['is_show'])    : 0;
    $cat['icmarts_index']      = !empty($_POST['icmarts_index'])      ? intval($_POST['icmarts_index'])    : 0;
    $cat['is_brand']     = !empty($_POST['is_brand'])     ? intval($_POST['is_brand'])   : 0;
    $cat['grade']        = !empty($_POST['grade'])        ? intval($_POST['grade'])      : 0;
    $cat['filter_attr']  = !empty($_POST['filter_attr'])  ? implode(',', array_unique(array_diff($_POST['filter_attr'],array(0)))) : 0;

    $cat['cat_recommend']  = !empty($_POST['cat_recommend'])  ? $_POST['cat_recommend'] : array();

    if (cat_exists($cat['cat_name'], $cat['parent_id']))
    {
        /* 同级别下不能有重复的分类名称 */
       $link[] = array('text' => $_LANG['go_back'], 'href' => 'javascript:history.back(-1)');
       sys_msg($_LANG['catname_exist'], 0, $link);
    }
    if (cat_exists($cat['cat_name_en'], $cat['parent_id']))
    {
        /* 同级别下不能有重复的分类名称 */
        $link[] = array('text' => $_LANG['go_back'], 'href' => 'javascript:history.back(-1)');
        sys_msg($_LANG['catname_exist'], 0, $link);
    }


	
    if($cat['grade'] > 10 || $cat['grade'] < 0)
    {
        /* 价格区间数超过范围 */
       $link[] = array('text' => $_LANG['go_back'], 'href' => 'javascript:history.back(-1)');
       sys_msg($_LANG['grade_error'], 0, $link);
    }
    /*处理图片*/
	
	
	
	$tt_cat_logo = $_FILES['cat_logo'];
	$cat_logo_extension = strtolower(pathinfo($tt_cat_logo['name'], PATHINFO_EXTENSION));
	if ($cat_logo_extension === 'webp') {
		$img_name = basename($image->upload_image($tt_cat_logo,'catlogo','','jpg'));
		if($img_name)  $cat['cat_logo'] = $img_name;
		$img_name_webp = basename($image->upload_image($tt_cat_logo,'catlogo','','webp'));
		if($img_name_webp)  $cat['cat_logo_webp'] = $img_name_webp;
    
	}else
	{
		$img_name_webp = basename($image->upload_image($tt_cat_logo,'catlogo','','webp'));
		if($img_name_webp)  $cat['cat_logo_webp'] = $img_name_webp;
		$img_name = basename($image->upload_image($tt_cat_logo,'catlogo','','jpg'));
		if($img_name)  $cat['cat_logo'] = $img_name;
	}
	
	$tt_banner_img = $_FILES['banner_img'];
	
	$banner_img_extension = strtolower(pathinfo($tt_banner_img['name'], PATHINFO_EXTENSION));
	if ($banner_img_extension === 'webp') {
		$banner_img = basename($image->upload_image($tt_banner_img,'catlogo/banner','','jpg'));
		if($banner_img)  $cat['banner_img'] = $banner_img;
		$banner_img_webp = basename($image->upload_image($tt_banner_img,'catlogo/banner','','webp'));
		if($banner_img_webp)  $cat['banner_img_webp'] = $banner_img_webp;
    
	}else
	{
		$banner_img_webp = basename($image->upload_image($tt_banner_img,'catlogo/banner','','webp'));
		if($banner_img_webp)  $cat['banner_img_webp'] = $banner_img_webp;
		$banner_img = basename($image->upload_image($tt_banner_img,'catlogo/banner','','jpg'));
		if($banner_img)  $cat['banner_img'] = $banner_img;
	}
	
	$cat_logo_mobile_img = $_FILES['cat_logo_mobile'];
	
	$cat_logo_mobile_extension = strtolower(pathinfo($cat_logo_mobile_img['name'], PATHINFO_EXTENSION));
	if ($cat_logo_mobile_extension === 'webp') {
		$img_name_mobile = basename($image->upload_image($cat_logo_mobile_img,'catlogo','','jpg'));
		if($img_name_mobile)  $cat['cat_logo_mobile'] = $img_name_mobile;
		$img_name_mobile_webp = basename($image->upload_image($cat_logo_mobile_img,'catlogo','','webp'));
		if($img_name_mobile_webp)  $cat['cat_logo_mobile_webp'] = $img_name_mobile_webp;
	
		
	}else
	{
		$img_name_mobile_webp = basename($image->upload_image($cat_logo_mobile_img,'catlogo','','webp'));
		if($img_name_mobile_webp)  $cat['cat_logo_mobile_webp'] = $img_name_mobile_webp;
		$img_name_mobile = basename($image->upload_image($cat_logo_mobile_img,'catlogo','','jpg'));
		if($img_name_mobile)  $cat['cat_logo_mobile'] = $img_name_mobile;
	}
	
	$banner_img_mobile_img = $_FILES['banner_img_mobile'];
	
	$banner_img_mobile_extension = strtolower(pathinfo($banner_img_mobile_img['name'], PATHINFO_EXTENSION));
	if ($banner_img_mobile_extension === 'webp') {
		$banner_img_mobile = basename($image->upload_image($banner_img_mobile_img,'catlogo/banner','','jpg'));
		if($banner_img_mobile)  $cat['banner_img_mobile'] = $banner_img_mobile;
		$banner_img_mobile_webp = basename($image->upload_image($banner_img_mobile_img,'catlogo/banner','','webp'));
		if($banner_img_mobile_webp)  $cat['banner_img_mobile_webp'] = $banner_img_mobile_webp;
    
	}else
	{
		$banner_img_mobile_webp = basename($image->upload_image($banner_img_mobile_img,'catlogo/banner','','webp'));
		if($banner_img_mobile_webp)  $cat['banner_img_mobile_webp'] = $banner_img_mobile_webp;
		$banner_img_mobile = basename($image->upload_image($banner_img_mobile_img,'catlogo/banner','','jpg'));
		if($banner_img_mobile)  $cat['banner_img_mobile'] = $banner_img_mobile;
	}
	
    /* 入库的操作 */
    if ($db->autoExecute($ecs->table('category'), $cat) !== false)
    {
        $cat_id = $db->insert_id();
		
		if(!isset($cat['slug']))
		{
			//增加{slug}
			if(!isset($cat['cat_name_en'])||$cat['cat_name_en']=='')
			{
				$cat['cat_name_en'] = $cat['cat_name'];
			}
			$base = make_slug($cat['cat_name']);
			$uniq = make_unique_slug($db, 'ecs_category', 'slug', $base, 'cat_id', intval($cat_id), null);
			$escaped_uniq = mysqli_real_escape_string($db->link_id, $uniq);
			$db->query("UPDATE ecs_category SET slug='" . $escaped_uniq . "' WHERE cat_id=" . intval($cat_id));
		}
		
		
        if($cat['show_in_nav'] == 1)
        {
            $vieworder = $db->getOne("SELECT max(vieworder) FROM ". $ecs->table('nav') . " WHERE type = 'middle'");
            $vieworder += 2;
            //显示在自定义导航栏中
            $sql = "INSERT INTO " . $ecs->table('nav') .
                " (name,name_en,ctype,cid,ifshow,vieworder,opennew,url,type)"." VALUES('" .
                $cat['cat_name'] . "' ,'".$cat['cat_name_en']."', 'c', '".$cat_id."','1','$vieworder','0', '" .
                build_uri('category', array('cid'=> $cat_id), $cat['cat_name']) . "','middle')";
            $db->query($sql);
        }
        insert_cat_recommend($cat['cat_recommend'], $cat_id);

        admin_log($_POST['cat_name'], 'add', 'category');   // 记录管理员操作
        clear_cache_files();    // 清除缓存

        /*添加链接*/
        $link[0]['text'] = $_LANG['continue_add'];
        $link[0]['href'] = 'category.php?act=add';

        $link[1]['text'] = $_LANG['back_list'];
        $link[1]['href'] = 'category.php?act=list';
		
        sys_msg($_LANG['catadd_succed'], 0, $link);
    }
 }

/*------------------------------------------------------ */
//-- 编辑商品分类信息
/*------------------------------------------------------ */
if ($_REQUEST['act'] == 'edit')
{
    admin_priv('cat_manage');   // 权限检查
    $cat_id = intval($_REQUEST['cat_id']);
    $cat_info = get_cat_info($cat_id);  // 查询分类信息数据
    $attr_list = get_attr_list();
    $filter_attr_list = array();

    if ($cat_info['filter_attr'])
    {
        $filter_attr = explode(",", $cat_info['filter_attr']);  //把多个筛选属性放到数组中

        foreach ($filter_attr AS $k => $v)
        {
            $attr_cat_id = $db->getOne("SELECT cat_id FROM " . $ecs->table('attribute') . " WHERE attr_id = '" . intval($v) . "'");
            $filter_attr_list[$k]['goods_type_list'] = goods_type_list($attr_cat_id);  //取得每个属性的商品类型
            $filter_attr_list[$k]['filter_attr'] = $v;
            $attr_option = array();

            $current_attr_list = $attr_list[$attr_cat_id] ?? []; // 若为空则赋值为空数组
if (is_array($current_attr_list) || is_object($current_attr_list)) {
    foreach ($current_attr_list as $val) {
        $attr_option[key($val)] = current($val);
    }
}



            $filter_attr_list[$k]['option'] = $attr_option;
        }

        $smarty->assign('filter_attr_list', $filter_attr_list);
    }
    else
    {
        $attr_cat_id = 0;
    }
	
    /* 模板赋值 */
    $smarty->assign('attr_list',        $attr_list); // 取得商品属性
    $smarty->assign('attr_cat_id',      $attr_cat_id);
    $smarty->assign('ur_here',     $_LANG['category_edit']);
    $smarty->assign('action_link', array('text' => $_LANG['03_category_list'], 'href' => 'category.php?act=list'));

    //分类是否存在首页推荐
    $res = $db->getAll("SELECT recommend_type FROM " . $ecs->table("cat_recommend") . " WHERE cat_id=" . $cat_id);
    if (!empty($res))
    {
        $cat_recommend = array();
        foreach($res as $data)
        {
            $cat_recommend[$data['recommend_type']] = 1;
        }
        $smarty->assign('cat_recommend', $cat_recommend);
    }

    $smarty->assign('cat_info',    $cat_info);
    $smarty->assign('form_act',    'update');
    $smarty->assign('cat_select',  cat_list(0, $cat_info['parent_id'], true));
    $smarty->assign('goods_type_list',  goods_type_list(0)); // 取得商品类型

    /* 显示页面 */
    assign_query_info();
    $smarty->display('category_info.htm');
}

elseif($_REQUEST['act'] == 'add_category')
{
    $parent_id = empty($_REQUEST['parent_id']) ? 0 : intval($_REQUEST['parent_id']);
    $category = empty($_REQUEST['cat']) ? '' : json_str_iconv(trim($_REQUEST['cat']));

    if(cat_exists($category, $parent_id))
    {
        make_json_error($_LANG['catname_exist']);
    }
    else
    {
        $sql = "INSERT INTO " . $ecs->table('category') . "(cat_name, parent_id, is_show)" .
               "VALUES ( '$category', '$parent_id', 1)";

        $db->query($sql);
        $category_id = $db->insert_id();

        $arr = array("parent_id"=>$parent_id, "id"=>$category_id, "cat"=>$category);

        clear_cache_files();    // 清除缓存

        make_json_result($arr);
    }
}

/*------------------------------------------------------ */
//-- 编辑商品分类信息
/*------------------------------------------------------ */
if ($_REQUEST['act'] == 'update')
{
    /* 权限检查 */
    admin_priv('cat_manage');

    /* 初始化变量 */
    $cat_id              = !empty($_POST['cat_id'])       ? intval($_POST['cat_id'])     : 0;
    $old_cat_name        = $_POST['old_cat_name'];
    $old_cat_name_en        = $_POST['old_cat_name_en'];
    $cat['parent_id']    = !empty($_POST['parent_id'])    ? intval($_POST['parent_id'])  : 0;
    $cat['sort_order']   = !empty($_POST['sort_order'])   ? intval($_POST['sort_order']) : 0;
    // 获取原始 POST 数据
	$rawKeywords    = !empty($_POST['keywords'])     ? trim($_POST['keywords'])     : '';
	$rawKeywords_en = !empty($_POST['keywords_en'])  ? trim($_POST['keywords_en'])  : '';
	$rawCatDesc     = !empty($_POST['cat_desc'])     ? trim($_POST['cat_desc'])     : '';
	$rawCatDesc_en  = !empty($_POST['cat_desc_en'])  ? trim($_POST['cat_desc_en'])  : '';

	// 正确转义字符串
	$cat['keywords']     = addslashes($rawKeywords);
	$cat['keywords_en']  = addslashes($rawKeywords_en);
	$cat['cat_desc']     = addslashes($rawCatDesc);
	$cat['cat_desc_en']  = addslashes($rawCatDesc_en);
	
	
	
	
    $cat['measure_unit'] = !empty($_POST['measure_unit']) ? trim($_POST['measure_unit']) : '';
    $cat['cat_name']     = !empty($_POST['cat_name'])     ? trim($_POST['cat_name'])     : '';
    $cat['cat_name_en']     = !empty($_POST['cat_name_en'])     ? addslashes(trim($_POST['cat_name_en']))     : '';
    $cat['is_show']      = !empty($_POST['is_show'])      ? intval($_POST['is_show'])    : 0;
    $cat['icmarts_index']      = !empty($_POST['icmarts_index'])      ? intval($_POST['icmarts_index'])    : 0;
    $cat['is_brand']     = !empty($_POST['is_brand'])     ? intval($_POST['is_brand'])   : 0;
    $cat['show_in_nav']  = !empty($_POST['show_in_nav'])  ? intval($_POST['show_in_nav']): 0;
    $cat['style']        = !empty($_POST['style'])        ? trim($_POST['style'])        : '';
    $cat['grade']        = !empty($_POST['grade'])        ? intval($_POST['grade'])      : 0;
    $cat['filter_attr']  = !empty($_POST['filter_attr'])  ? implode(',', array_unique(array_diff($_POST['filter_attr'],array(0)))) : 0;
    $cat['cat_recommend']  = !empty($_POST['cat_recommend'])  ? $_POST['cat_recommend'] : array();

    /* 判断分类名是否重复 */

    if ($cat['cat_name'] != $old_cat_name)
    {
        if (cat_exists($cat['cat_name'],$cat['parent_id'], $cat_id))
        {
           $link[] = array('text' => $_LANG['go_back'], 'href' => 'javascript:history.back(-1)');
           sys_msg($_LANG['catname_exist'], 0, $link);
        }
    }
    if ($cat['cat_name_en'] != $old_cat_name_en)
    {
        if (cat_exists($cat['cat_name_en'],$cat['parent_id'], $cat_id))
        {
            $link[] = array('text' => $_LANG['go_back'], 'href' => 'javascript:history.back(-1)');
            sys_msg($_LANG['catname_exist'], 0, $link);
        }
    }

    /* 判断上级目录是否合法 */
    $children = array_keys(cat_list($cat_id, 0, false));     // 获得当前分类的所有下级分类
    if (in_array($cat['parent_id'], $children))
    {
        /* 选定的父类是当前分类或当前分类的下级分类 */
       $link[] = array('text' => $_LANG['go_back'], 'href' => 'javascript:history.back(-1)');
       sys_msg($_LANG["is_leaf_error"], 0, $link);
    }
	//echo ROOT_PATH . DATA_DIR . '/catlogo/' .$_POST['logo_t_mobile'];die;
    /*处理图片*/
    if(isset($_POST['logo_t']) )
    {
    	$sql = "select cat_logo_webp from ". $ecs->table('category') ." WHERE  cat_id = '" . $cat_id . "' ";
		$cat_log_webp = $db->getOne($sql);
    	$sql = "UPDATE " . $ecs->table('category') . " SET cat_logo = '',cat_logo_webp = '' WHERE  cat_id = '" . $cat_id . "' ";
    	$db->query($sql);
		
		
    	@unlink(ROOT_PATH . DATA_DIR . '/catlogo/' .$_POST['logo_t']);//删除图片
		@unlink(ROOT_PATH . DATA_DIR . '/catlogo/' .$cat_log_webp);//删除图片
    }
	if(isset($_POST['logo_t_mobile']) )
    {
    	$sql= "select cat_logo_mobile_webp from ". $ecs->table('category') ." WHERE  cat_id = '" . $cat_id . "' ";
		$cat_logo_mobile_webp = $db->getOne($sql);
    	$sql = "UPDATE " . $ecs->table('category') . " SET cat_logo_mobile = '',cat_logo_mobile_webp = '' WHERE  cat_id = '" . $cat_id . "' ";
    	$db->query($sql);
    	@unlink(ROOT_PATH . DATA_DIR . '/catlogo/' .$_POST['logo_t_mobile']);//删除图片
		@unlink(ROOT_PATH . DATA_DIR . '/catlogo/' .$cat_logo_mobile_webp);//删除图片
    }
    if(isset($_POST['b_img']) )
    {
		$sql = "select banner_img_webp from ". $ecs->table('category') ." WHERE  cat_id = '" . $cat_id . "' ";
		$banner_img_webp = $db->getOne($sql);
    	$sql = "UPDATE " . $ecs->table('category') . " SET banner_img = '',banner_img_webp = '' WHERE  cat_id = '" . $cat_id . "' ";
    	$db->query($sql);
        @unlink(ROOT_PATH . DATA_DIR . '/catlogo/banner/' .$_POST['b_img']);//删除图片
		@unlink(ROOT_PATH . DATA_DIR . '/catlogo/banner/' .$banner_img_webp);//删除图片
    }
	if(isset($_POST['b_img_mobile']) )
    {
		$sql = "select banner_img_mobile_webp from ". $ecs->table('category') ." WHERE  cat_id = '" . $cat_id . "' ";
		$banner_img_mobile_webp = $db->getOne($sql);
    	$sql = "UPDATE " . $ecs->table('category') . " SET banner_img_mobile = '',banner_img_mobile_webp = '' WHERE  cat_id = '" . $cat_id . "' ";
    	$db->query($sql);
        @unlink(ROOT_PATH . DATA_DIR . '/catlogo/banner/' .$_POST['b_img_mobile']);//删除图片
		@unlink(ROOT_PATH . DATA_DIR . '/catlogo/banner/' .$banner_img_mobile_webp);//删除图片
    }
   
	$tt_cat_logo = $_FILES['cat_logo'];
	$cat_logo_extension = strtolower(pathinfo($tt_cat_logo['name'], PATHINFO_EXTENSION));
	if ($cat_logo_extension === 'webp') {
		$img_name = basename($image->upload_image($tt_cat_logo,'catlogo','','jpg'));
		if($img_name)  $cat['cat_logo'] = $img_name;
		$img_name_webp = basename($image->upload_image($tt_cat_logo,'catlogo','','webp'));
		if($img_name_webp)  $cat['cat_logo_webp'] = $img_name_webp;
    
	}else
	{
		$img_name_webp = basename($image->upload_image($tt_cat_logo,'catlogo','','webp'));
		if($img_name_webp)  $cat['cat_logo_webp'] = $img_name_webp;
		$img_name = basename($image->upload_image($tt_cat_logo,'catlogo','','jpg'));
		if($img_name)  $cat['cat_logo'] = $img_name;
	}
	
	$tt_banner_img = $_FILES['banner_img'];
	
	$banner_img_extension = strtolower(pathinfo($tt_banner_img['name'], PATHINFO_EXTENSION));
	if ($banner_img_extension === 'webp') {
		$banner_img = basename($image->upload_image($tt_banner_img,'catlogo/banner','','jpg'));
		if($banner_img)  $cat['banner_img'] = $banner_img;
		$banner_img_webp = basename($image->upload_image($tt_banner_img,'catlogo/banner','','webp'));
		if($banner_img_webp)  $cat['banner_img_webp'] = $banner_img_webp;
    
	}else
	{
		$banner_img_webp = basename($image->upload_image($tt_banner_img,'catlogo/banner','','webp'));
		if($banner_img_webp)  $cat['banner_img_webp'] = $banner_img_webp;
		$banner_img = basename($image->upload_image($tt_banner_img,'catlogo/banner','','jpg'));
		if($banner_img)  $cat['banner_img'] = $banner_img;
	}
	
	$cat_logo_mobile_img = $_FILES['cat_logo_mobile'];
	
	$cat_logo_mobile_extension = strtolower(pathinfo($cat_logo_mobile_img['name'], PATHINFO_EXTENSION));
	if ($cat_logo_mobile_extension === 'webp') {
		$img_name_mobile = basename($image->upload_image($cat_logo_mobile_img,'catlogo','','jpg'));
		if($img_name_mobile)  $cat['cat_logo_mobile'] = $img_name_mobile;
		$img_name_mobile_webp = basename($image->upload_image($cat_logo_mobile_img,'catlogo','','webp'));
		if($img_name_mobile_webp)  $cat['cat_logo_mobile_webp'] = $img_name_mobile_webp;
	
		
	}else
	{
		$img_name_mobile_webp = basename($image->upload_image($cat_logo_mobile_img,'catlogo','','webp'));
		if($img_name_mobile_webp)  $cat['cat_logo_mobile_webp'] = $img_name_mobile_webp;
		$img_name_mobile = basename($image->upload_image($cat_logo_mobile_img,'catlogo','','jpg'));
		if($img_name_mobile)  $cat['cat_logo_mobile'] = $img_name_mobile;
	}
	
	$banner_img_mobile_img = $_FILES['banner_img_mobile'];
	
	$banner_img_mobile_extension = strtolower(pathinfo($banner_img_mobile_img['name'], PATHINFO_EXTENSION));
	if ($banner_img_mobile_extension === 'webp') {
		$banner_img_mobile = basename($image->upload_image($banner_img_mobile_img,'catlogo/banner','','jpg'));
		if($banner_img_mobile)  $cat['banner_img_mobile'] = $banner_img_mobile;
		$banner_img_mobile_webp = basename($image->upload_image($banner_img_mobile_img,'catlogo/banner','','webp'));
		if($banner_img_mobile_webp)  $cat['banner_img_mobile_webp'] = $banner_img_mobile_webp;
    
	}else
	{
		$banner_img_mobile_webp = basename($image->upload_image($banner_img_mobile_img,'catlogo/banner','','webp'));
		if($banner_img_mobile_webp)  $cat['banner_img_mobile_webp'] = $banner_img_mobile_webp;
		$banner_img_mobile = basename($image->upload_image($banner_img_mobile_img,'catlogo/banner','','jpg'));
		if($banner_img_mobile)  $cat['banner_img_mobile'] = $banner_img_mobile;
	}
	
	
	
	
	
    if($cat['grade'] > 10 || $cat['grade'] < 0)
    {
        /* 价格区间数超过范围 */
       $link[] = array('text' => $_LANG['go_back'], 'href' => 'javascript:history.back(-1)');
       sys_msg($_LANG['grade_error'], 0, $link);
    }

    $dat = $db->getRow("SELECT cat_name,cat_name_en, show_in_nav FROM ". $ecs->table('category') . " WHERE cat_id = '$cat_id'");


			//增加{slug}
			if(!isset($dat['cat_name_en'])||$dat['cat_name_en']=='')
			{
				$dat['cat_name_en'] = $dat['cat_name'];
			}
			$base = make_slug($dat['cat_name']);
			$uniq = make_unique_slug($db, 'ecs_category', 'slug', $base, 'cat_id', intval($cat_id), null);
			$escaped_uniq = mysqli_real_escape_string($db->link_id, $uniq);
			$cat['slug']  = $escaped_uniq;
			$db->query("UPDATE ecs_category SET slug='" . $escaped_uniq . "' WHERE cat_id=" . intval($cat_id));
		





    if ($db->autoExecute($ecs->table('category'), $cat, 'UPDATE', "cat_id='$cat_id'"))
    {
		
		
        if($cat['cat_name'] != $dat['cat_name'])
        {
            //如果分类名称发生了改变
            $sql = "UPDATE " . $ecs->table('nav') . " SET name = '" . $cat['cat_name'] . "' WHERE ctype = 'c' AND cid = '" . $cat_id . "' AND type = 'middle'";
            $db->query($sql);
        }
		if($cat['cat_name_en'] != $dat['cat_name_en'])
        {
			
            //如果分类名称发生了改变
            $sql = "UPDATE " . $ecs->table('nav') . " SET name_en = '" . $cat['cat_name_en'] . "' WHERE ctype = 'c' AND cid = '" . $cat_id . "' AND type = 'middle'";
            
			$db->query($sql);
        }
        if($cat['show_in_nav'] != $dat['show_in_nav'])
        {
            //是否显示于导航栏发生了变化
            if($cat['show_in_nav'] == 1)
            {
                //显示
                $nid = $db->getOne("SELECT id FROM ". $ecs->table('nav') . " WHERE ctype = 'c' AND cid = '" . $cat_id . "' AND type = 'middle'");
                if(empty($nid))
                {
                    //不存在
                    $vieworder = $db->getOne("SELECT max(vieworder) FROM ". $ecs->table('nav') . " WHERE type = 'middle'");
                    $vieworder += 2;
                    $uri = build_uri('category', array('cid'=> $cat_id), $cat['cat_name']);

                    $sql = "INSERT INTO " . $ecs->table('nav') . " (name,name_en,ctype,cid,ifshow,vieworder,opennew,url,type) VALUES('" . $cat['cat_name'] . "','".$cat['cat_name_en']."', 'c', '$cat_id','1','$vieworder','0', '" . $uri . "','middle')";
                }
                else
                {
                    $sql = "UPDATE " . $ecs->table('nav') . " SET ifshow = 1 WHERE ctype = 'c' AND cid = '" . $cat_id . "' AND type = 'middle'";
                }
                $db->query($sql);
            }
            else
            {
                //去除
                $db->query("UPDATE " . $ecs->table('nav') . " SET ifshow = 0 WHERE ctype = 'c' AND cid = '" . $cat_id . "' AND type = 'middle'");
            }
        }

        //更新首页推荐
        insert_cat_recommend($cat['cat_recommend'], $cat_id);
        /* 更新分类信息成功 */
        clear_cache_files(); // 清除缓存
        admin_log($_POST['cat_name'], 'edit', 'category'); // 记录管理员操作

        /* 提示信息 */
        $link[] = array('text' => $_LANG['back_list'], 'href' => 'category.php?act=list');
        sys_msg($_LANG['catedit_succed'], 0, $link);
    }
}

/*------------------------------------------------------ */
//-- 批量转移商品分类页面
/*------------------------------------------------------ */
if ($_REQUEST['act'] == 'move')
{
    /* 权限检查 */
    admin_priv('cat_drop');

    $cat_id = !empty($_REQUEST['cat_id']) ? intval($_REQUEST['cat_id']) : 0;

    /* 模板赋值 */
    $smarty->assign('ur_here',     $_LANG['move_goods']);
    $smarty->assign('action_link', array('href' => 'category.php?act=list', 'text' => $_LANG['03_category_list']));

    $smarty->assign('cat_select', cat_list(0, $cat_id, true));
    $smarty->assign('form_act',   'move_cat');

    /* 显示页面 */
    assign_query_info();
    $smarty->display('category_move.htm');
}

/*------------------------------------------------------ */
//-- 处理批量转移商品分类的处理程序
/*------------------------------------------------------ */
if ($_REQUEST['act'] == 'move_cat')
{
    /* 权限检查 */
    admin_priv('cat_drop');

    $cat_id        = !empty($_POST['cat_id'])        ? intval($_POST['cat_id'])        : 0;
    $target_cat_id = !empty($_POST['target_cat_id']) ? intval($_POST['target_cat_id']) : 0;

    /* 商品分类不允许为空 */
    if ($cat_id == 0 || $target_cat_id == 0)
    {
        $link[] = array('text' => $_LANG['go_back'], 'href' => 'category.php?act=move');
        sys_msg($_LANG['cat_move_empty'], 0, $link);
    }

    /* 更新商品分类 */
    $sql = "UPDATE " .$ecs->table('goods'). " SET cat_id = '$target_cat_id' ".
           "WHERE cat_id = '$cat_id'";
    if ($db->query($sql))
    {
        /* 清除缓存 */
        clear_cache_files();

        /* 提示信息 */
        $link[] = array('text' => $_LANG['go_back'], 'href' => 'category.php?act=list');
        sys_msg($_LANG['move_cat_success'], 0, $link);
    }
}

/*------------------------------------------------------ */
//-- 编辑排序序号
/*------------------------------------------------------ */

if ($_REQUEST['act'] == 'edit_sort_order')
{
    check_authz_json('cat_manage');

    $id = intval($_POST['id']);
    $val = intval($_POST['val']);

    if (cat_update($id, array('sort_order' => $val)))
    {
        clear_cache_files(); // 清除缓存
        make_json_result($val);
    }
    else
    {
        make_json_error($db->error());
    }
}

/*------------------------------------------------------ */
//-- 编辑数量单位
/*------------------------------------------------------ */

if ($_REQUEST['act'] == 'edit_measure_unit')
{
    check_authz_json('cat_manage');

    $id = intval($_POST['id']);
    $val = json_str_iconv($_POST['val']);

    if (cat_update($id, array('measure_unit' => $val)))
    {
        clear_cache_files(); // 清除缓存
        make_json_result($val);
    }
    else
    {
        make_json_error($db->error());
    }
}

/*------------------------------------------------------ */
//-- 编辑排序序号
/*------------------------------------------------------ */

if ($_REQUEST['act'] == 'edit_grade')
{
    check_authz_json('cat_manage');

    $id = intval($_POST['id']);
    $val = intval($_POST['val']);

    if($val > 10 || $val < 0)
    {
        /* 价格区间数超过范围 */
        make_json_error($_LANG['grade_error']);
    }

    if (cat_update($id, array('grade' => $val)))
    {
        clear_cache_files(); // 清除缓存
        make_json_result($val);
    }
    else
    {
        make_json_error($db->error());
    }
}

/*------------------------------------------------------ */
//-- 切换是否显示在导航栏
/*------------------------------------------------------ */

if ($_REQUEST['act'] == 'toggle_show_in_nav')
{
    check_authz_json('cat_manage');

    $id = intval($_POST['id']);
    $val = intval($_POST['val']);

    if (cat_update($id, array('show_in_nav' => $val)) != false)
    {
        if($val == 1)
        {
            //显示
            $vieworder = $db->getOne("SELECT max(vieworder) FROM ". $ecs->table('nav') . " WHERE type = 'middle'");
            $vieworder += 2;
            $catname = $db->getOne("SELECT cat_name FROM ". $ecs->table('category') . " WHERE cat_id = '$id'");
            $catname_en = $db->getOne("SELECT cat_name_en FROM ". $ecs->table('category') . " WHERE cat_id = '$id'");
            
			//显示在自定义导航栏中
            $_CFG['rewrite'] = 0;
            $uri = $db->getOne("SELECT slug FROM ". $ecs->table('category') . " WHERE cat_id = '$id'");

            $nid = $db->getOne("SELECT id FROM ". $ecs->table('nav') . " WHERE ctype = 'c' AND cid = '" . $id . "' AND type = 'middle'");
            if(empty($nid))
            {
                //不存在
                $sql = "INSERT INTO " . $ecs->table('nav') . " (name,name_en,ctype,cid,ifshow,vieworder,opennew,url,type) VALUES('" .
                    $catname . "','".$catname_en."', 'c', '$id','1','$vieworder','0', '" . $uri . "','middle')";
            }
            else
            {
                $sql = "UPDATE " . $ecs->table('nav') . " SET ifshow = 1 WHERE ctype = 'c' AND cid = '" . $id . "' AND type = 'middle'";
            }
            $db->query($sql);
        }
        else
        {
            //去除
            $db->query("UPDATE " . $ecs->table('nav') . "SET ifshow = 0 WHERE ctype = 'c' AND cid = '" . $id . "' AND type = 'middle'");
        }
        clear_cache_files();
        make_json_result($val);
    }
    else
    {
        make_json_error($db->error());
    }
}

/*------------------------------------------------------ */
//-- 切换是否显示
/*------------------------------------------------------ */

if ($_REQUEST['act'] == 'toggle_is_show')
{
    check_authz_json('cat_manage');

    $id = intval($_POST['id']);
    $val = intval($_POST['val']);

    if (cat_update($id, array('is_show' => $val)) != false)
    {
        clear_cache_files();
        make_json_result($val);
    }
    else
    {
        make_json_error($db->error());
    }
}

if ($_REQUEST['act'] == 'toggle_icmarts_index')
{
	check_authz_json('cat_manage');

	$id = intval($_POST['id']);
	$val = intval($_POST['val']);

	if (cat_update($id, array('icmarts_index' => $val)) != false)
	{
		clear_cache_files();
		make_json_result($val);
	}
	else
	{
		make_json_error($db->error());
	}
}
/*------------------------------------------------------ */
//-- 删除商品分类
/*------------------------------------------------------ */
if ($_REQUEST['act'] == 'remove')
{
    check_authz_json('cat_manage');

    /* 初始化分类ID并取得分类名称 */
    $cat_id   = intval($_GET['id']);
    $cat_name = $db->getOne('SELECT cat_name FROM ' .$ecs->table('category'). " WHERE cat_id='$cat_id'");

    /* 当前分类下是否有子分类 */
    $cat_count = $db->getOne('SELECT COUNT(*) FROM ' .$ecs->table('category'). " WHERE parent_id='$cat_id'");

    /* 当前分类下是否存在商品 */
    $goods_count = $db->getOne('SELECT COUNT(*) FROM ' .$ecs->table('goods'). " WHERE cat_id='$cat_id'");

    /* 如果不存在下级子分类和商品，则删除之 */
    if ($cat_count == 0 && $goods_count == 0)
    {
		//級聯刪除分類圖片。。@unlink(ROOT_PATH . DATA_DIR . '/catlogo/' .$cat_logo_mobile_webp);//删除图片
		//@unlink(ROOT_PATH . DATA_DIR . '/catlogo/banner/' .$_POST['b_img_mobile']);//删除图片
		$sql = "select cat_logo_webp ,cat_logo_mobile_webp,cat_logo_mobile,cat_logo,banner_img,banner_img_mobile,banner_img_webp,banner_img_mobile_webp".
				" from ".$ecs->table('category'). " WHERE cat_id = '$cat_id'";
		
		$img_list = $db->getRow($sql);
		if(isset($img_list['cat_logo_webp']))
		@unlink(ROOT_PATH . DATA_DIR . '/catlogo/' .$img_list['cat_logo_webp']);//删除图片
		if(isset($img_list['cat_logo_mobile_webp']))
		@unlink(ROOT_PATH . DATA_DIR . '/catlogo/' .$img_list['cat_logo_mobile_webp']);//删除图片
		if(isset($img_list['cat_logo_mobile']))
		@unlink(ROOT_PATH . DATA_DIR . '/catlogo/' .$img_list['cat_logo_mobile']);//删除图片
		if(isset($img_list['cat_logo']))
		@unlink(ROOT_PATH . DATA_DIR . '/catlogo/' .$img_list['cat_logo']);//删除图片
		if(isset($img_list['banner_img']))
		@unlink(ROOT_PATH . DATA_DIR . '/catlogo/banner/' .$img_list['banner_img']);//删除图片
		if(isset($img_list['banner_img_mobile']))
		@unlink(ROOT_PATH . DATA_DIR . '/catlogo/banner/' .$img_list['banner_img_mobile']);//删除图片
		if(isset($img_list['banner_img_webp']))
		@unlink(ROOT_PATH . DATA_DIR . '/catlogo/banner/' .$img_list['banner_img_webp']);//删除图片
		if(isset($img_list['banner_img_mobile_webp']))
		@unlink(ROOT_PATH . DATA_DIR . '/catlogo/banner/' .$img_list['banner_img_mobile_webp']);//删除图片
		
        /* 删除分类 */
        $sql = 'DELETE FROM ' .$ecs->table('category'). " WHERE cat_id = '$cat_id'";
        if ($db->query($sql))
        {
            $db->query("DELETE FROM " . $ecs->table('nav') . "WHERE ctype = 'c' AND cid = '" . $cat_id . "' AND type = 'middle'");
            clear_cache_files();
            admin_log($cat_name, 'remove', 'category');
        }
    }
    else
    {
        make_json_error($cat_name .' '. $_LANG['cat_isleaf']);
    }

    $url = 'category.php?act=query&' . str_replace('act=remove', '', $_SERVER['QUERY_STRING']);

    ecs_header("Location: $url\n");
    exit;
}

/*------------------------------------------------------ */
//-- PRIVATE FUNCTIONS
/*------------------------------------------------------ */
//
///**
// * 检查分类是否已经存在
// *
// * @param   string      $cat_name       分类名称
// * @param   integer     $parent_cat     上级分类
// * @param   integer     $exclude        排除的分类ID
// *
// * @return  boolean
// */
//function cat_exists($cat_name, $parent_cat, $exclude = 0)
//{
//    $sql = "SELECT COUNT(*) FROM " .$GLOBALS['ecs']->table('category').
//           " WHERE parent_id = '$parent_cat' AND cat_name = '$cat_name' AND cat_id<>'$exclude'";
//    return ($GLOBALS['db']->getOne($sql) > 0) ? true : false;
//}

/**
 * 获得商品分类的所有信息
 *
 * @param   integer     $cat_id     指定的分类ID
 *
 * @return  mix
 */
function get_cat_info($cat_id)
{
    $sql = "SELECT * FROM " .$GLOBALS['ecs']->table('category'). " WHERE cat_id='$cat_id' LIMIT 1";
    return $GLOBALS['db']->getRow($sql);
}

/**
 * 添加商品分类
 *
 * @param   integer $cat_id
 * @param   array   $args
 *
 * @return  mix
 */
function cat_update($cat_id, $args)
{
    if (empty($args) || empty($cat_id))
    {
        return false;
    }

    return $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('category'), $args, 'update', "cat_id='$cat_id'");
}


/**
 * 获取属性列表
 *
 * @access  public
 * @param
 *
 * @return void
 */
function get_attr_list()
{
    $sql = "SELECT a.attr_id, a.cat_id, a.attr_name ".
           " FROM " . $GLOBALS['ecs']->table('attribute'). " AS a,  ".
           $GLOBALS['ecs']->table('goods_type') . " AS c ".
           " WHERE  a.cat_id = c.cat_id AND c.enabled = 1 ".
           " ORDER BY a.cat_id , a.sort_order";

    $arr = $GLOBALS['db']->getAll($sql);

    $list = array();

    foreach ($arr as $val)
    {
        $list[$val['cat_id']][] = array($val['attr_id']=>$val['attr_name']);
    }

    return $list;
}

/**
 * 获取属性列表
 *
 * @access  public
 * @param
 *
 * @return void
 */
function get_attr_search_list()
{
    $sql = "SELECT a.attr_id, a.cat_id, a.attr_name ".
           " FROM " . $GLOBALS['ecs']->table('attribute_search'). " AS a,  ".
           $GLOBALS['ecs']->table('goods_type_search') . " AS c ".
           " WHERE  a.cat_id = c.cat_id AND c.enabled = 1 ".
           " ORDER BY a.cat_id , a.sort_order";

    $arr = $GLOBALS['db']->getAll($sql);

    $list = array();

    foreach ($arr as $val)
    {
        $list[$val['cat_id']][] = array($val['attr_id']=>$val['attr_name']);
    }

    return $list;
}

/**
 * 插入首页推荐扩展分类
 *
 * @access  public
 * @param   array   $recommend_type 推荐类型
 * @param   integer $cat_id     分类ID
 *
 * @return void
 */
function insert_cat_recommend($recommend_type, $cat_id)
{
    //检查分类是否为首页推荐
    if (!empty($recommend_type))
    {
        //取得之前的分类
        $recommend_res = $GLOBALS['db']->getAll("SELECT recommend_type FROM " . $GLOBALS['ecs']->table("cat_recommend") . " WHERE cat_id=" . $cat_id);
        if (empty($recommend_res))
        {
            foreach($recommend_type as $data)
            {
                $data = intval($data);
                $GLOBALS['db']->query("INSERT INTO " . $GLOBALS['ecs']->table("cat_recommend") . "(cat_id, recommend_type) VALUES ('$cat_id', '$data')");
            }
        }
        else
        {
            $old_data = array();
            foreach($recommend_res as $data)
            {
                $old_data[] = $data['recommend_type'];
            }
            $delete_array = array_diff($old_data, $recommend_type);
            if (!empty($delete_array))
            {
                $GLOBALS['db']->query("DELETE FROM " . $GLOBALS['ecs']->table("cat_recommend") . " WHERE cat_id=$cat_id AND recommend_type " . db_create_in($delete_array));
            }
            $insert_array = array_diff($recommend_type, $old_data);
            if (!empty($insert_array))
            {
                foreach($insert_array as $data)
                {
                    $data = intval($data);
                    $GLOBALS['db']->query("INSERT INTO " . $GLOBALS['ecs']->table("cat_recommend") . "(cat_id, recommend_type) VALUES ('$cat_id', '$data')");
                }
            }
        }
    }
    else
    {
        $GLOBALS['db']->query("DELETE FROM ". $GLOBALS['ecs']->table("cat_recommend") . " WHERE cat_id=" . $cat_id);
    }
}

/**
 * 获得指定分类下的子分类的数组
 *
 * @access  public
 * @param   int     $cat_id     分类的ID
 * @param   int     $selected   当前选中分类的ID
 * @param   boolean $re_type    返回的类型: 值为真时返回下拉列表,否则返回数组
 * @param   int     $level      限定返回的级数。为0时返回所有级数
 * @param   int     $is_show_all 如果为true显示所有分类，如果为false隐藏不可见分类。
 * @return  mix
 */
function getCatListByCatName($cat_id = 0, $selected = 0, $re_type = true, $level = 0, $is_show_all = true){
	
        $sql = "SELECT c.cat_id, c.cat_name,c.cat_name_en, c.measure_unit, c.parent_id, c.is_show, c.show_in_nav, c.cat_logo, c.grade, c.sort_order, COUNT(s.cat_id) AS has_children ".
            'FROM ' . $GLOBALS['ecs']->table('category') . " AS c ".
            "LEFT JOIN " . $GLOBALS['ecs']->table('category') . " AS s ON s.parent_id=c.cat_id ".
            "GROUP BY c.cat_id ".
            'ORDER BY c.parent_id, c.sort_order ASC';
        $res = $GLOBALS['db']->getAll($sql);
       
        $sql = "SELECT cat_id, COUNT(*) AS goods_num " .
            " FROM " . $GLOBALS['ecs']->table('goods') .
            " WHERE is_delete = 0 AND is_on_sale = 1 " .
            " GROUP BY cat_id";
        $res2 = $GLOBALS['db']->getAll($sql);

        $sql = "SELECT gc.cat_id, COUNT(*) AS goods_num " .
            " FROM " . $GLOBALS['ecs']->table('goods_cat') . " AS gc , " . $GLOBALS['ecs']->table('goods') . " AS g " .
            " WHERE g.goods_id = gc.goods_id AND g.is_delete = 0 AND g.is_on_sale = 1 " .
            " GROUP BY gc.cat_id";
        $res3 = $GLOBALS['db']->getAll($sql);

        $newres = array();
        foreach($res2 as $k=>$v)
        {
            $newres[$v['cat_id']] = $v['goods_num'];
            foreach($res3 as $ks=>$vs)
            {
                if($v['cat_id'] == $vs['cat_id'])
                {
                    $newres[$v['cat_id']] = $v['goods_num'] + $vs['goods_num'];
                }
            }
        }

        foreach($res as $k=>$v)
        {
            $res[$k]['goods_num'] = !empty($newres[$v['cat_id']]) ? $newres[$v['cat_id']] : 0;
        }
        //如果数组过大，不采用静态缓存方式
        if (count($res) <= 1000)
        {
            write_static_cache('cat_pid_releate', $res);
        }
    
       
    if (empty($res) == true)
    {
        return $re_type ? '' : array();
    }
  
    //分类搜索开始 -------
    $filter['cat_name']  = empty($_REQUEST['cat_name']) ? '' : trim($_REQUEST['cat_name']);

    if($filter['cat_name'] !== '')
    {

        if (isset($_REQUEST['is_ajax']) && $_REQUEST['is_ajax'] == 1)
        {
            $filter['cat_name'] = json_str_iconv($filter['cat_name']);
        }

        $where  = "WHERE cat_name LIKE '%" . $filter['cat_name'] . "%'";

        $sql = "SELECT cat_id, cat_name,parent_id".' FROM ' . $GLOBALS['ecs']->table('category') .$where; 

        $sql .= 'ORDER BY parent_id, sort_order ASC';
       
        $res = $GLOBALS['db']->getAll($sql);
       
        if($res){
            $minParentId = '';
           
            foreach ($res as $key=>$value)
            {
                $minParentId = $minParentId == '' ? $value['parent_id'] : ($value['parent_id'] > $minParentId ? $minParentId : $value['parent_id']);
            } 
            
            $cat_id_arr = array();
            
            foreach ($res as $key2 =>$value2)
            {
                if($value2['parent_id'] == $minParentId){
                    $cat_id_arr[$key2]['cat_id'] = $value2['cat_id'] ;
                }
            } 
          
            $options ='';

            foreach ($cat_id_arr as $k3 => $v3) {
                
                $options = $options == '' ? cat_options_test($v3['cat_id'], $res) : array_merge($options,cat_options_test($v3['cat_id'], $res));
            }
            
            
        }
        else
        {
           return $options;
        }
        
    }
    else{
        $options = cat_options($cat_id, $res); // 获得指定分类下的子分类的数组
    }
    
    //分类搜索结束 -------

    $children_level = 99999; //大于这个分类的将被删除
    if ($is_show_all == false)
    {
        foreach ($options as $key => $val)
        {
            if ($val['level'] > $children_level)
            {
                unset($options[$key]);
            }
            else
            {
                if ($val['is_show'] == 0)
                {
                    unset($options[$key]);
                    if ($children_level > $val['level'])
                    {
                        $children_level = $val['level']; //标记一下，这样子分类也能删除
                    }
                }
                else
                {
                    $children_level = 99999; //恢复初始值
                }
            }
        }
    }

    /* 截取到指定的缩减级别 */
    if ($level > 0)
    {
        if ($cat_id == 0)
        {
            $end_level = $level;
        }
        else
        {
            $first_item = reset($options); // 获取第一个元素
            $end_level  = $first_item['level'] + $level;
        }

        /* 保留level小于end_level的部分 */
        foreach ($options AS $key => $val)
        {
            if ($val['level'] >= $end_level)
            {
                unset($options[$key]);
            }
        }
    }

    if ($re_type == true)
    {
        $select = '';
        foreach ($options AS $var)
        {
            $select .= '<option value="' . $var['cat_id'] . '" ';
            $select .= ($selected == $var['cat_id']) ? "selected='ture'" : '';
            $select .= '>';
            if ($var['level'] > 0)
            {
                $select .= str_repeat('&nbsp;', $var['level'] * 4);
            }
            $select .= htmlspecialchars(addslashes($var['cat_name']), ENT_QUOTES) . '</option>';
        }

        return $select;
    }
    else
    {
        foreach ($options AS $key => $value)
        {
            $options[$key]['url'] = build_uri('category', array('cid' => $value['cat_id']), $value['cat_name']);
        }

        return $options;
    }
    
}
?>