<?php

/**
 * ECSHOP 管理中心文章处理程序文件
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

define('IN_ECS', true);

require(dirname(__FILE__) . '/includes/init.php');
require_once(ROOT_PATH . "includes/fckeditor/fckeditor.php");
require_once(ROOT_PATH . 'includes/cls_image.php');

/*初始化数据交换对象 */
$exc   = new exchange($ecs->table("article"), $db, 'article_id', 'title');
//$image = new cls_image();

/* 允许上传的文件类型 */
$allow_file_types = '|GIF|JPG|PNG|BMP|SWF|DOC|XLS|PPT|MID|WAV|ZIP|RAR|PDF|CHM|RM|TXT|';

if(empty($_REQUEST['rate_id'])){
    $rate_id = 4;
    if(!empty($_SESSION['ar_rate'])){
        $rate_id = $_SESSION['ar_rate'];
    }
}else{
    $rate_id = $_REQUEST['rate_id'];
    $_SESSION['ar_rate'] = $rate_id;
}
if($rate_id == 4){
    $te = '澳门香港';
}else if($rate_id == 9){
    $te = 'BRACODES/HK';
}
else{
    $te = '台湾';
}

/*------------------------------------------------------ */
//-- 文章列表
/*------------------------------------------------------ */
if ($_REQUEST['act'] == 'list')
{
    /* 取得过滤条件 */
    $filter = array();
    $smarty->assign('cat_select',  article_cat_list_new(0, 0, true,$rate_id));
    $smarty->assign('ur_here',      $_LANG['03_article_list'].'('.$te.')');
    $smarty->assign('action_link',  array('text' => $_LANG['article_add'], 'href' => 'article.php?act=add&rate_id='.$rate_id));
    $smarty->assign('action_link2', array('text' => '澳门香港', 'href' => 'article.php?act=list&rate_id=4'));
    $smarty->assign('action_link3', array('text' => '台湾', 'href' => 'article.php?act=list&rate_id=7'));
    $smarty->assign('action_link4', array('text' => 'BRACODES/HK', 'href' => 'article.php?act=list&rate_id=9'));
    $smarty->assign('full_page',    1);
    $smarty->assign('filter',       $filter);

    $article_list = get_articleslist($rate_id);

    $smarty->assign('article_list',    $article_list['arr']);
    $smarty->assign('filter',          $article_list['filter']);
    $smarty->assign('record_count',    $article_list['record_count']);
    $smarty->assign('page_count',      $article_list['page_count']);

    $sort_flag  = sort_flag($article_list['filter']);
    $smarty->assign($sort_flag['tag'], $sort_flag['img']);

    assign_query_info();
    $smarty->display('article_list.htm');
}

/*------------------------------------------------------ */
//-- 翻页，排序
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'query')
{
    check_authz_json('article_manage');

    $article_list = get_articleslist($rate_id);

    $smarty->assign('article_list',    $article_list['arr']);
    $smarty->assign('filter',          $article_list['filter']);
    $smarty->assign('record_count',    $article_list['record_count']);
    $smarty->assign('page_count',      $article_list['page_count']);

    $sort_flag  = sort_flag($article_list['filter']);
    $smarty->assign($sort_flag['tag'], $sort_flag['img']);

    make_json_result($smarty->fetch('article_list.htm'), '',
        array('filter' => $article_list['filter'], 'page_count' => $article_list['page_count']));
}

/*------------------------------------------------------ */
//-- 添加文章
/*------------------------------------------------------ */
if ($_REQUEST['act'] == 'add')
{
    /* 权限判断 */
    admin_priv('article_manage');

    /* 创建 html editor */
    create_html_editor('FCKeditor1','','FCKeditor1');
    create_html_editor('FCKeditor1_en','','FCKeditor1_en');
    /*初始化*/
    $article = array();
    $article['is_open'] = 1;
	/*查询作者列表。从管理员表出11*/
	$sql = "SELECT user_id,user_name FROM " .$ecs->table('admin_user'). " WHERE (areaid  != 0
 and EndLimitTime is null) or user_id = 1  ";
	$article_author_id = $_SESSION['admin_id'];
    $article_users = $db->GetAll($sql);
	$smarty->assign('article_users', $article_users);
	/*查询作者列表。从管理员表出*/
    /* 取得分类、品牌 */
    $smarty->assign('goods_cat_list', cat_list());
    $smarty->assign('brand_list',     get_brand_list());

    /* 清理关联商品 */
    $sql = "DELETE FROM " . $ecs->table('goods_article') . " WHERE article_id = 0";
    $db->query($sql);

    if (isset($_GET['id']))
    {
        $smarty->assign('cur_id',  $_GET['id']);
    }
	$rate_id =4 ;
    $smarty->assign('article',     $article);
    $smarty->assign('cat_select',  article_cat_list_new(0, 0, true,$rate_id));
    $smarty->assign('ur_here',     $_LANG['article_add'].'('.$te.')');
    $smarty->assign('action_link', array('text' => $_LANG['03_article_list'], 'href' => 'article.php?act=list&rate_id='.$rate_id));
    $smarty->assign('form_action', 'insert');

    assign_query_info();
    $smarty->display('article_info.htm');
}

/*------------------------------------------------------ */
//-- 添加文章
/*------------------------------------------------------ */
if ($_REQUEST['act'] == 'insert')
{
    /* 权限判断 */
    admin_priv('article_manage');

    /*检查是否重复*/
    $is_only = $exc->is_only('title', $_POST['title'],0, " cat_id ='$_POST[article_cat]'");

    if (!$is_only)
    {
        sys_msg(sprintf($_LANG['title_exist'], stripslashes($_POST['title'])), 1);
    }

    /* 取得文件地址 */
    $file_url = '';
    if ((isset($_FILES['file']['error']) && $_FILES['file']['error'] == 0) || (!isset($_FILES['file']['error']) && isset($_FILES['file']['tmp_name']) && $_FILES['file']['tmp_name'] != 'none'))
    {
        // 检查文件格式
        if (!check_file_type($_FILES['file']['tmp_name'], $_FILES['file']['name'], $allow_file_types))
        {
            sys_msg($_LANG['invalid_file']);
        }

        // 复制文件
        $res = upload_article_file($_FILES['file']);
        if ($res != false)
        {
            $file_url = $res;
        }
    }

    if ($file_url == '')
    {
        $file_url = $_POST['file_url'];
    }

    /* 计算文章打开方式 */
    if ($file_url == '')
    {
        $open_type = 0;
    }
    else
    {
        $open_type = $_POST['content'] == '' ? 1 : 2;
    }

    /*插入数据*/
    $add_time = gmtime();
    if (empty($_POST['cat_id']))
    {
        $_POST['cat_id'] = 0;
    }
	$_POST['content_en'] = encodeEmoji($_POST['content_en']);
	$_POST['content'] = encodeEmoji($_POST['content']);
	if(isset($_POST['content_en']))
	{
		$FCKeditor1_en= addslashes($_POST['content_en']);
	}else
	{
		$FCKeditor1_en= '';
	}
	
	if(isset($_POST['title']))
			{
				$_POST['title'] = addslashes($_POST['title']);
			}
	if(isset($_POST['title_en']))
			{
				$_POST['title_en'] = addslashes($_POST['title_en']);
			}
	if(isset($_POST['keywords']))
			{
				$_POST['keywords'] = addslashes($_POST['keywords']);
			}
	if(isset($_POST['keywords_en']))
			{
				$_POST['keywords_en'] = addslashes($_POST['keywords_en']);
			}
	if(isset($_POST['content']))
			{
				$_POST['content'] = addslashes($_POST['content']);
			}
			
	$slug = null;
	
    $sql = "INSERT INTO ".$ecs->table('article')."(title,title_en, cat_id, article_type, is_open, author, ".
                "author_email, keywords,keywords_en, content,content_en, add_time, file_url, open_type, link, description,slug) ".
            "VALUES ('$_POST[title]','$_POST[title_en]', '$_POST[article_cat]', '$_POST[article_type]', '$_POST[is_open]', ".
                "'$_POST[author]', '$_POST[author_email]', '$_POST[keywords]','$_POST[keywords_en]', '$_POST[content]', '$FCKeditor1_en', ".
                "'$add_time', '$file_url', '$open_type', '$_POST[link_url]', '$_POST[description]','$slug')";
    $db->query($sql);

    /* 处理关联商品 */
    $article_id = $db->insert_id();
	
	if(!isset($slug))
		{
			//增加{slug}
			if(!isset($_POST['title_en'])||$_POST['title_en']=='')
			{
				$_POST['title_en'] = $_POST['title'];
			}
			$base = make_slug($_POST['title_en']);
			$uniq = make_unique_slug($db, 'ecs_article', 'slug', $base, 'article_id', intval($article_id), null);
			$escaped_uniq = mysqli_real_escape_string($db->link_id, $uniq);
			$db->query("UPDATE ecs_article SET slug='" . $escaped_uniq . "' WHERE article_id=" . intval($article_id));
		}
	
    $sql = "UPDATE " . $ecs->table('goods_article') . " SET article_id = '$article_id' WHERE article_id = 0";
    $db->query($sql);

    $link[0]['text'] = $_LANG['continue_add'];
    $link[0]['href'] = 'article.php?act=add&rate_id='.$rate_id;

    $link[1]['text'] = $_LANG['back_list'];
    $link[1]['href'] = 'article.php?act=list&rate_id='.$rate_id;

    admin_log($_POST['title'],'add','article');

    clear_cache_files(); // 清除相关的缓存文件

    sys_msg($_LANG['articleadd_succeed'],0, $link);
}

/*------------------------------------------------------ */
//-- 编辑
/*------------------------------------------------------ */
if ($_REQUEST['act'] == 'edit')
{
    /* 权限判断 */
    admin_priv('article_manage');

    /* 取文章数据 */
    $sql = "SELECT * FROM " .$ecs->table('article'). " WHERE article_id='$_REQUEST[id]'";
    $article = $db->GetRow($sql);
	$smarty->assign('article_author_id', intval($article['author'])); // 新增整数变量
/*查询作者列表。从管理员表出11*/
	$sql = "SELECT user_id,user_name FROM " .$ecs->table('admin_user'). " WHERE areaid  != 0
 and EndLimitTime is null  ";
	
    $article_users = $db->GetAll($sql);
	$smarty->assign('article_users', $article_users);
$rate_id =4 ;
	$article['content'] = decodeEmoji($article['content']);
	if(isset($article['content_en'])&&$article['content_en']!='')
	{
		$article['content_en'] = decodeEmoji($article['content_en']);
	}else
	{
		$article['content_en'] = '';
	}
	
    /* 创建 html editor */
    create_html_editor('FCKeditor1',$article['content'],'FCKeditor1');
    create_html_editor('FCKeditor1_en',$article['content_en'],'FCKeditor1_en');

    /* 取得分类、品牌 */
    $smarty->assign('goods_cat_list', cat_list());
    $smarty->assign('brand_list', get_brand_list());

    /* 取得关联商品 */
    $goods_list = get_article_goods($_REQUEST['id']);
	
    foreach ($goods_list AS $key => $val)
    {
		if($val['goods_id']==null)
			continue; // 跳过当前循环，继续下一
    	$sql = "SELECT * FROM " .$GLOBALS['ecs']->table('products'). " WHERE goods_id=".$val['goods_id']." AND areaid=0 and product_status=1  AND goods_attr_status=1 and product_sn='".$val['product_sn']."'";
    	$result_products = $GLOBALS['db']->getAll($sql);
    	/* 取商品属性 */
    	$sql = "SELECT goods_attr_id, attr_value FROM " .$GLOBALS['ecs']->table('goods_attr'). " WHERE goods_id=".$val['goods_id'];
    	$result_goods_attr = $GLOBALS['db']->getAll($sql);
    
    	$_goods_attr = array();
    	foreach ($result_goods_attr as $value)
    	{
    		$_goods_attr[$value['goods_attr_id']] = $value['attr_value'];
    	}
    	/* 过滤货品 */
    	foreach ($result_products as $key => $value)
    	{
    		$goods_attr_array = explode('|', $value['goods_attr']);
    		if (is_array($goods_attr_array))
    		{
    			$goods_attr = array();
    			foreach ($goods_attr_array as $_attr)
    			{
    				$goods_attr[] = $_goods_attr[$_attr];
    			}
    
    			$goods_attr_str = implode('，', $goods_attr);
    		}
    		$opt[] = array('goods_id' => $val['goods_id']."_".$value['product_sn'],
    				'goods_name' => $val['goods_name'].'['.$goods_attr_str."]",
    				'shop_price' => $val['shop_price']);
    	}
		if(isset($val['shop_price']))
		{}else
			{$val['shop_price']=0;}
    	if(empty($result_products))
    	{
    		$opt[] = array('goods_id' => $val['goods_id'],
    				'goods_name' => $val['goods_name'],
    				'shop_price' => $val['shop_price']);
    	}
    }
	if(isset($opt))
    $smarty->assign('goods_list', $opt);

    $smarty->assign('article',     $article);
    $smarty->assign('cat_select',  article_cat_list(0, $article['cat_id']));
    $smarty->assign('ur_here',     $_LANG['article_edit']);
    $smarty->assign('action_link', array('text' => $_LANG['03_article_list'], 'href' => 'article.php?act=list&rate_id='.$rate_id.'&' . list_link_postfix()));
    $smarty->assign('form_action', 'update');

    assign_query_info();
    $smarty->display('article_info.htm');
}

if ($_REQUEST['act'] =='update')
{
    /* 权限判断 */
    admin_priv('article_manage');

    /*检查文章名是否相同*/
    $is_only = $exc->is_only('title', $_POST['title'], $_POST['id'], "cat_id = '$_POST[article_cat]'");

    if (!$is_only)
    {
        sys_msg(sprintf($_LANG['title_exist'], stripslashes($_POST['title'])), 1);
    }


    if (empty($_POST['cat_id']))
    {
        $_POST['cat_id'] = 0;
    }

    /* 取得文件地址 */
    $file_url = '';
    if (empty($_FILES['file']['error']) || (!isset($_FILES['file']['error']) && isset($_FILES['file']['tmp_name']) && $_FILES['file']['tmp_name'] != 'none'))
    {
        // 检查文件格式
        if (!check_file_type($_FILES['file']['tmp_name'], $_FILES['file']['name'], $allow_file_types))
        {
            sys_msg($_LANG['invalid_file']);
        }

        // 复制文件
        $res = upload_article_file($_FILES['file']);
        if ($res != false)
        {
            $file_url = $res;
        }
    }

    if ($file_url == '')
    {
        $file_url = $_POST['file_url'];
    }

    /* 计算文章打开方式 */
    if ($file_url == '')
    {
        $open_type = 0;
    }
    else
    {
        $open_type = $_POST['content'] == '' ? 1 : 2;
    }

    /* 如果 file_url 跟以前不一样，且原来的文件是本地文件，删除原来的文件 */
    $sql = "SELECT file_url FROM " . $ecs->table('article') . " WHERE article_id = '$_POST[id]'";
    $old_url = $db->getOne($sql);
    if ($old_url != '' && $old_url != $file_url && strpos($old_url, 'http://') === false && strpos($old_url, 'https://') === false)
    {
        @unlink(ROOT_PATH . $old_url);
    }
	
	$_POST['content_en'] = encodeEmoji($_POST['content_en']);
	$_POST['content'] = encodeEmoji($_POST['content']);
$FCKeditor1_en = addslashes($_POST['content_en']);

$FCKeditor1 = addslashes($_POST['content']);
if(isset($_POST['title']))
			{
				$_POST['title'] = addslashes($_POST['title']);
			}
	if(isset($_POST['title_en']))
			{
				$_POST['title_en'] = addslashes($_POST['title_en']);
			}
	if(isset($_POST['keywords']))
			{
				$_POST['keywords'] = addslashes($_POST['keywords']);
			}
	if(isset($_POST['keywords_en']))
			{
				$_POST['keywords_en'] = addslashes($_POST['keywords_en']);
			}
	if(isset($_POST['content']))
			{
				$_POST['content'] = addslashes($_POST['content']);
			}
	$update_time = gmtime();

//增加{slug}
			$slug = '';
			if(isset($_POST['title_en']))
			{
				$base = make_slug($_POST['title_en']);
				$slug = make_unique_slug($db, 'ecs_article', 'slug', $base, 'article_id', intval($_POST['id']), null);
			}
			


    if ($exc->edit("title='$_POST[title]',update_time='$update_time',slug='$slug', title_en='$_POST[title_en]', cat_id='$_POST[article_cat]', article_type='$_POST[article_type]', is_open='$_POST[is_open]', author='$_POST[author]', author_email='$_POST[author_email]', keywords ='$_POST[keywords]',keywords_en ='$_POST[keywords_en]', file_url ='$file_url', open_type='$open_type', content='$FCKeditor1', content_en='$FCKeditor1_en', link='$_POST[link_url]', description = '$_POST[description]'", $_POST['id']))
    {
        $link[0]['text'] = $_LANG['back_list'];
        $link[0]['href'] = 'article.php?act=list&rate_id='.$rate_id.'&' . list_link_postfix();

        $note = sprintf($_LANG['articleedit_succeed'], stripslashes($_POST['title']));
        admin_log($_POST['title'], 'edit', 'article');

        clear_cache_files();

        sys_msg($note, 0, $link);
    }
    else
    {
        die($db->error());
    }
}

/*------------------------------------------------------ */
//-- 编辑文章主题
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_title')
{
    check_authz_json('article_manage');

    $id    = intval($_POST['id']);
    $title = json_str_iconv(trim($_POST['val']));

    /* 检查文章标题是否重复 */
    if ($exc->num("title", $title, $id) != 0)
    {
        make_json_error(sprintf($_LANG['title_exist'], $title));
    }
    else
    {
        if ($exc->edit("title = '$title'", $id))
        {
            clear_cache_files();
            admin_log($title, 'edit', 'article');
            make_json_result(stripslashes($title));
        }
        else
        {
            make_json_error($db->error());
        }
    }
}
elseif ($_REQUEST['act'] == 'edit_sort_order')
{
    check_authz_json('article_manage');

    $id    = intval($_POST['id']);
    $title = trim($_POST['val']);

    /* 检查文章标题是否重复 */
  
        if ($exc->edit("sort_order = '$title'", $id))
        {
            clear_cache_files();
            admin_log($title, 'edit', 'article');
            make_json_result(stripslashes($title));
        }
        else
        {
            make_json_error($db->error());
        }
    
}
/*------------------------------------------------------ */
//-- 切换是否显示
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'toggle_show')
{
    check_authz_json('article_manage');

    $id     = intval($_POST['id']);
    $val    = intval($_POST['val']);

    $exc->edit("is_open = '$val'", $id);
    clear_cache_files();

    make_json_result($val);
}
elseif ($_REQUEST['act'] == 'toggle_index_show')
{
    check_authz_json('article_manage');

    $id     = intval($_POST['id']);
    $val    = intval($_POST['val']);

    $exc->edit("index_show = '$val'", $id);
    clear_cache_files();

    make_json_result($val);
}
/*------------------------------------------------------ */
//-- 切换文章重要性
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'toggle_type')
{
    check_authz_json('article_manage');

    $id     = intval($_POST['id']);
    $val    = intval($_POST['val']);

    $exc->edit("article_type = '$val'", $id);
    clear_cache_files();

    make_json_result($val);
}



/*------------------------------------------------------ */
//-- 删除文章主题
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'remove')
{
    check_authz_json('article_manage');

    $id = intval($_GET['id']);

    /* 删除原来的文件 */
    $sql = "SELECT file_url FROM " . $ecs->table('article') . " WHERE article_id = '$id'";
    $old_url = $db->getOne($sql);
    if ($old_url != '' && strpos($old_url, 'http://') === false && strpos($old_url, 'https://') === false)
    {
        @unlink(ROOT_PATH . $old_url);
    }

    $name = $exc->get_name($id);
    if ($exc->drop($id))
    {
        $db->query("DELETE FROM " . $ecs->table('comment') . " WHERE " . "comment_type = 1 AND id_value = $id");
        
        admin_log(addslashes($name),'remove','article');
        clear_cache_files();
    }

    $url = 'article.php?act=query&' . str_replace('act=remove', '', $_SERVER['QUERY_STRING']);

    ecs_header("Location: $url\n");
    exit;
}

/*------------------------------------------------------ */
//-- 将商品加入关联
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'add_link_goods')
{
    include_once(ROOT_PATH . 'includes/cls_json.php');
    $json = new JSON;

    check_authz_json('article_manage');

    $add_ids = $json->decode($_GET['add_ids']);
    
    $args = $json->decode($_GET['JSON']);
   
    $article_id = $args[0];

    if ($article_id == 0)
    {
        $article_id = $db->getOne('SELECT MAX(article_id)+1 AS article_id FROM ' .$ecs->table('article'));
    }

    foreach ($add_ids AS $key => $val)
    {
    	$val = explode('_', $val);
		  $goods_id = isset($val[0]) ? $val[0] : '';
   $product_sn = isset($val[1]) ? $val[1] : '';
        $sql = 'INSERT INTO ' . $ecs->table('goods_article') . ' (goods_id, article_id,product_sn) '.
               "VALUES ('$goods_id', '$article_id','$product_sn')";
        $db->query($sql, 'SILENT') or make_json_error($db->error());
    }

    /* 重新载入 */
    $arr = get_article_goods($article_id);
    $opt = array();

    foreach ($arr AS $key => $val)
    {
    $sql = "SELECT * FROM " .$GLOBALS['ecs']->table('products'). " WHERE goods_id=".$val['goods_id']." AND areaid=0 and product_status=1 AND goods_attr_status=1 and product_sn='".$val['product_sn']."'";
			$result_products = $GLOBALS['db']->getAll($sql);
			/* 取商品属性 */
			$sql = "SELECT goods_attr_id, attr_value FROM " .$GLOBALS['ecs']->table('goods_attr'). " WHERE goods_id=".$val['goods_id'];
			$result_goods_attr = $GLOBALS['db']->getAll($sql);

			$_goods_attr = array();
			foreach ($result_goods_attr as $value)
			{
				$_goods_attr[$value['goods_attr_id']] = $value['attr_value'];
			}
			/* 过滤货品 */
			foreach ($result_products as $key => $value)
			{
				$goods_attr_array = explode('|', $value['goods_attr']);
				if (is_array($goods_attr_array))
				{
					$goods_attr = array();
					foreach ($goods_attr_array as $_attr)
					{
						$goods_attr[] = $_goods_attr[$_attr];
					}

					$goods_attr_str = implode('，', $goods_attr);
				}
				$opt[] = array('value' => $val['goods_id']."_".$value['product_sn'],
						'text' => $val['goods_name'].'['.$goods_attr_str."]",
						'data' => $val['shop_price']);
			}
			if(isset($val['shop_price']))
			{
				
			}else
			{
				$val['shop_price'] = 0;
			}
			if(empty($result_products))
			{
				$opt[] = array('value' => $val['goods_id'],
						'text' => $val['goods_name'],
						'data' => $val['shop_price']);
			}
    }

    make_json_result($opt);
}

/*------------------------------------------------------ */
//-- 将商品删除关联
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'drop_link_goods')
{
    include_once(ROOT_PATH . 'includes/cls_json.php');
    $json = new JSON;

    check_authz_json('article_manage');

    $drop_goods     = $json->decode($_GET['drop_ids']);
    $arguments      = $json->decode($_GET['JSON']);
    $article_id     = $arguments[0];

    if ($article_id == 0)
    {
        $article_id = $db->getOne('SELECT MAX(article_id)+1 AS article_id FROM ' .$ecs->table('article'));
    }
  
    foreach ($drop_goods as $k=>$v)
    {
    	$v = explode('_', $v);
    	$sql = "DELETE FROM " . $ecs->table('goods_article').
    	" WHERE article_id = '$article_id' AND goods_id =".$v[0];
    	if(!empty($v[1]))
    	{
    		$sql = $sql." AND product_sn='".$v[1]."'";
    	}
    	$db->query($sql, 'SILENT') or make_json_error($db->error());
    }
    /* 重新载入 */
    $arr = get_article_goods($article_id);
    $opt = array();

    foreach ($arr AS $key => $val)
    {
    $sql = "SELECT * FROM " .$GLOBALS['ecs']->table('products'). " WHERE goods_id=".$val['goods_id']." AND areaid=0 and product_status=1 AND goods_attr_status=1 and product_sn='".$val['product_sn']."'";
			$result_products = $GLOBALS['db']->getAll($sql);
			/* 取商品属性 */
			$sql = "SELECT goods_attr_id, attr_value FROM " .$GLOBALS['ecs']->table('goods_attr'). " WHERE goods_id=".$val['goods_id'];
			$result_goods_attr = $GLOBALS['db']->getAll($sql);

			$_goods_attr = array();
			foreach ($result_goods_attr as $value)
			{
				$_goods_attr[$value['goods_attr_id']] = $value['attr_value'];
			}
			/* 过滤货品 */
			foreach ($result_products as $key => $value)
			{
				$goods_attr_array = explode('|', $value['goods_attr']);
				if (is_array($goods_attr_array))
				{
					$goods_attr = array();
					foreach ($goods_attr_array as $_attr)
					{
						$goods_attr[] = $_goods_attr[$_attr];
					}

					$goods_attr_str = implode('，', $goods_attr);
				}
				$opt[] = array('value' => $val['goods_id']."_".$value['product_sn'],
						'text' => $val['goods_name'].'['.$goods_attr_str."]",
						'data' => $val['shop_price']);
			}
			if(empty($result_products))
			{
				$opt[] = array('value' => $val['goods_id'],
						'text' => $val['goods_name'],
						'data' => $val['shop_price']);
			}
    }

    make_json_result($opt);
}

/*------------------------------------------------------ */
//-- 搜索商品
/*------------------------------------------------------ */
if ($_REQUEST['act'] == 'get_goods_list')
{
    include_once(ROOT_PATH . 'includes/cls_json.php');
    $json = new JSON;

    $filters = !empty($jsonData) ? $json->decode($jsonData) : [];

    $arr = get_goods_list($filters);
    $opt = array();

    foreach ($arr AS $key => $val)
    {
    	
        $opt[$key] = array('value' => $val['goods_id'],
                        'text' => $val['goods_name'],
                        'data' => $val['shop_price']);
    	
    	
    }
    make_json_result($opt);
}
if ($_REQUEST['act'] == 'get_goods_list_r')
{
	include_once(ROOT_PATH . 'includes/cls_json.php');
	$json = new JSON;

	$filters = $json->decode($_GET['JSON']);

	$arr = get_goods_list($filters);
	$opt = array();

	foreach ($arr AS $key => $val)
	{
		
			$sql = "SELECT * FROM " .$GLOBALS['ecs']->table('products'). " WHERE goods_id=".$val['goods_id']." AND areaid=0 and goods_attr_status=1 and product_status=1 ";
			$result_products = $GLOBALS['db']->getAll($sql);
			/* 取商品属性 */
			$sql = "SELECT goods_attr_id, attr_value FROM " .$GLOBALS['ecs']->table('goods_attr'). " WHERE goods_id=".$val['goods_id'];
			$result_goods_attr = $GLOBALS['db']->getAll($sql);

			$_goods_attr = array();
			foreach ($result_goods_attr as $value)
			{
				$_goods_attr[$value['goods_attr_id']] = $value['attr_value'];
			}
			/* 过滤货品 */
			foreach ($result_products as $key => $value)
			{
				$goods_attr_array = explode('|', $value['goods_attr']);
				if (is_array($goods_attr_array))
				{
					$goods_attr = array();
					foreach ($goods_attr_array as $_attr)
					{
						$goods_attr[] = $_goods_attr[$_attr];
					}

					$goods_attr_str = implode('，', $goods_attr);
				}
				$opt[] = array('value' => $val['goods_id']."_".$value['product_sn'],
						'text' => $val['goods_name'].'['.$goods_attr_str."]",
						'data' => $val['shop_price']);
			}
			
		
		 
	}
	make_json_result($opt);
}
/*------------------------------------------------------ */
//-- 批量操作
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'batch')
{
    /* 批量删除 */
    if (isset($_POST['type']))
    {
        if ($_POST['type'] == 'button_remove')
        {
            admin_priv('article_manage');

            if (!isset($_POST['checkboxes']) || !is_array($_POST['checkboxes']))
            {
                sys_msg($_LANG['no_select_article'], 1);
            }

            /* 删除原来的文件 */
            $sql = "SELECT file_url FROM " . $ecs->table('article') .
                    " WHERE article_id " . db_create_in(join(',', $_POST['checkboxes'])) .
                    " AND file_url <> ''";

            $res = $db->query($sql);
            while ($row = $db->fetchRow($res))
            {
                $old_url = $row['file_url'];
                if (strpos($old_url, 'http://') === false && strpos($old_url, 'https://') === false)
                {
                    @unlink(ROOT_PATH . $old_url);
                }
            }

            foreach ($_POST['checkboxes'] AS $key => $id)
            {
                if ($exc->drop($id))
                {
                    $name = $exc->get_name($id);
                    admin_log(addslashes($name),'remove','article');
                }
            }

        }

        /* 批量隐藏 */
        if ($_POST['type'] == 'button_hide')
        {
            check_authz_json('article_manage');
            if (!isset($_POST['checkboxes']) || !is_array($_POST['checkboxes']))
            {
                sys_msg($_LANG['no_select_article'], 1);
            }

            foreach ($_POST['checkboxes'] AS $key => $id)
            {
              $exc->edit("is_open = '0'", $id);
            }
        }

        /* 批量显示 */
        if ($_POST['type'] == 'button_show')
        {
            check_authz_json('article_manage');
            if (!isset($_POST['checkboxes']) || !is_array($_POST['checkboxes']))
            {
                sys_msg($_LANG['no_select_article'], 1);
            }

            foreach ($_POST['checkboxes'] AS $key => $id)
            {
              $exc->edit("is_open = '1'", $id);
            }
        }

        /* 批量移动分类 */
        if ($_POST['type'] == 'move_to')
        {
            check_authz_json('article_manage');
            if (!isset($_POST['checkboxes']) || !is_array($_POST['checkboxes']) )
            {
                sys_msg($_LANG['no_select_article'], 1);
            }

            if(!$_POST['target_cat'])
            {
                sys_msg($_LANG['no_select_act'], 1);
            }
            
            foreach ($_POST['checkboxes'] AS $key => $id)
            {
              $exc->edit("cat_id = '".$_POST['target_cat']."'", $id);
            }
        }
    }

    /* 清除缓存 */
    clear_cache_files();
    $lnk[] = array('text' => $_LANG['back_list'], 'href' => 'article.php?act=list');
    sys_msg($_LANG['batch_handle_ok'], 0, $lnk);
}

/* 把商品删除关联 */
function drop_link_goods($goods_id, $article_id)
{
    $sql = "DELETE FROM " . $GLOBALS['ecs']->table('goods_article') .
            " WHERE goods_id = '$goods_id' AND article_id = '$article_id' LIMIT 1";
    $GLOBALS['db']->query($sql);
    create_result(true, '', $goods_id);
}

/* 取得文章关联商品 */
function get_article_goods($article_id)
{
    $list = array();
    $sql  = 'SELECT g.goods_id, g.goods_name,ga.product_sn'.
            ' FROM ' . $GLOBALS['ecs']->table('goods_article') . ' AS ga'.
            ' LEFT JOIN ' . $GLOBALS['ecs']->table('goods') . ' AS g ON g.goods_id = ga.goods_id'.
            " WHERE ga.article_id = '$article_id'";
    $list = $GLOBALS['db']->getAll($sql);

    return $list;
}

/* 获得文章列表 */
function get_articleslist($rate_id)
{
    $result = get_filter();
    if ($result === false)
    {
        $filter = array();
        $filter['keyword']    = empty($_REQUEST['keyword']) ? '' : trim($_REQUEST['keyword']);
        if (isset($_REQUEST['is_ajax']) && $_REQUEST['is_ajax'] == 1)
        {
            $filter['keyword'] = json_str_iconv($filter['keyword']);
        }
        $filter['cat_id'] = empty($_REQUEST['cat_id']) ? 0 : intval($_REQUEST['cat_id']);
        $filter['sort_by']    = empty($_REQUEST['sort_by']) ? 'a.article_id' : trim($_REQUEST['sort_by']);
        $filter['sort_order'] = empty($_REQUEST['sort_order']) ? 'DESC' : trim($_REQUEST['sort_order']);

        $where = '';
        if (!empty($filter['keyword']))
        {
            $where = " AND a.title LIKE '%" . mysql_like_quote($filter['keyword']) . "%'";
        }
        if ($filter['cat_id'])
        {
            $where .= " AND a." . get_article_children($filter['cat_id']);
        }
        $where .= " and ac.area_exchange_rate_id=$rate_id ";

        /* 文章总数 */
        $sql = 'SELECT COUNT(*) FROM ' .$GLOBALS['ecs']->table('article'). ' AS a '.
               'LEFT JOIN ' .$GLOBALS['ecs']->table('article_cat'). ' AS ac ON ac.cat_id = a.cat_id '.
               'WHERE 1 ' .$where;
        $filter['record_count'] = $GLOBALS['db']->getOne($sql);

        $filter = page_and_size($filter);

        /* 获取文章数据 */
        $sql = 'SELECT a.* , ac.cat_name '.
               'FROM ' .$GLOBALS['ecs']->table('article'). ' AS a '.
               'LEFT JOIN ' .$GLOBALS['ecs']->table('article_cat'). ' AS ac ON ac.cat_id = a.cat_id '.
               'WHERE 1 ' .$where. ' ORDER by '.$filter['sort_by'].' '.$filter['sort_order'];

        $filter['keyword'] = stripslashes($filter['keyword']);
        set_filter($filter, $sql);
    }
    else
    {
        $sql    = $result['sql'];
        $filter = $result['filter'];
    }
    $arr = array();
    $res = $GLOBALS['db']->selectLimit($sql, $filter['page_size'], $filter['start']);

    while ($rows = $GLOBALS['db']->fetchRow($res))
    {
        $rows['date'] = local_date($GLOBALS['_CFG']['time_format'], $rows['add_time']);

        $arr[] = $rows;
    }
    return array('arr' => $arr, 'filter' => $filter, 'page_count' => $filter['page_count'], 'record_count' => $filter['record_count']);
}

/* 上传文件 */
function upload_article_file($upload)
{
    if (!make_dir("../" . DATA_DIR . "/article"))
    {
        /* 创建目录失败 */
        return false;
    }

    $filename = cls_image::random_filename() . substr($upload['name'], strpos($upload['name'], '.'));
    $path     = ROOT_PATH. DATA_DIR . "/article/" . $filename;

    if (move_upload_file($upload['tmp_name'], $path))
    {
        return DATA_DIR . "/article/" . $filename;
    }
    else
    {
        return false;
    }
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
    // 解码URL编码字符并替换回emoji
    return preg_replace_callback(
        '/%..%..|%../', 
        function ($match) {
            return urldecode($match[0]);
        },
        $input
    );
}
?>