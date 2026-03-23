<?php

/**
 * ECSHOP 获取商品信息
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: liubo $
 * $Id: goods.php 17217 2011-01-19 06:29:08Z liubo $
 */


define('IN_ECS', true);

require('./init.php');
require_once(ROOT_PATH . 'includes/cls_json.php');

require_once(ROOT_PATH . 'includes/inc_constant.php');
require_once(ROOT_PATH . 'includes/cls_ecshop.php');
require_once(ROOT_PATH . 'includes/cls_error.php');
require_once(ROOT_PATH . 'includes/lib_time.php');
require_once(ROOT_PATH . 'includes/lib_base.php');
require_once(ROOT_PATH . 'includes/lib_common.php');
require_once(ROOT_PATH . 'includes/lib_main.php');
require_once(ROOT_PATH . 'includes/lib_insert.php');
require_once(ROOT_PATH . 'includes/lib_goods.php');
require_once(ROOT_PATH . 'includes/lib_article.php');

$json = new JSON;
$type = $_REQUEST['type'];

/* 新手必看文章列表
 * http://115.160.142.214/webpostest/api/article.php?type=list
 * */
if($type == 'list'){
	$list = get_cat_articles(14);
	
	$results = array('result'=>'true', 'data'=> $list);
	exit(json_encode($results));
}

/* 文章分类(左则菜单+列表信息)
 * http://115.160.142.214/webpostest/api/article.php?type=article_cat&id=X&page=X
* */
elseif($type == 'article_cat'){
	$cat_id = $_REQUEST['id'];
	if(!$cat_id){
		$results = array('result'=>'false', 'data'=>'文章分类id不能为空');
		exit(json_encode($results));
	}

	/* Meta */
	$meta = $db->getRow("SELECT keywords, cat_desc FROM " . $ecs->table('article_cat') . " WHERE cat_id = '$cat_id'");

	if ($meta === false || empty($meta))
	{
		$results = array('result'=>'false', 'data'=> '');
		exit(json_encode($results));
	}

	$page  = isset($_REQUEST['page'])  && intval($_REQUEST['page'])  > 0 ? intval($_REQUEST['page'])  : 1;
	$size   = 9;
	$keywords = '';
	
	$art_pare=get_article_parent_cats($cat_id);
	$c_id = intval($art_pare[count($art_pare)-1]['cat_id']);

	//文章左分类
	if($c_id == 16 || $c_id == 17|| $c_id == 23){
        $ar_cat = article_categories_tree($c_id);
        $art_cat_left  = $ar_cat[$c_id]; 
	        
    }else{
    	$art_cat = article_categories_tree($cat_id);
        $art_cat_left  = $art_cat[$cat_id]; 
    }

    $data['art_cat_left'] = $art_cat_left;
    
    $arr=array();
    //文章列表
    if($cat_id == 16 || $cat_id==23){
    	$sql = 'SELECT article_id, title, author, add_time, file_url, open_type, content' .
    			' FROM ' .$GLOBALS['ecs']->table('article') .
    			' WHERE is_open = 1 AND ' . get_article_children($cat_id) .
    			' ORDER BY add_time DESC LIMIT 0 , 9';
    	$res = $db->getAll($sql);
    	
    	foreach($res as $row){
    		$article_id = $row['article_id'];
    
    		preg_match_all("/src=\"\/?(.*?)\"/", $row['content'], $match);
    		$con=str_replace(array("\r\n", "\r", "\n"), "",trim(str_replace('&nbsp;', '', strip_tags($row['content']))));
    
    		$arr[$article_id]['id']          = $article_id;
    		$arr[$article_id]['title']       = $row['title'];
    		$arr[$article_id]['img']         = $match[1][0];
    		$arr[$article_id]['main']        = sub_str($con, 60);
    		$arr[$article_id]['short_title'] = $GLOBALS['_CFG']['article_title_length'] > 0 ? sub_str($row['title'], $GLOBALS['_CFG']['article_title_length']) : $row['title'];
    		$arr[$article_id]['author']      = empty($row['author']) || $row['author'] == '_SHOPHELP' ? $GLOBALS['_CFG']['shop_name'] : $row['author'];
    		$arr[$article_id]['url']         = $row['open_type'] != 1 ? build_uri('article', array('aid'=>$article_id), $row['title']) : trim($row['file_url']);
    		$arr[$article_id]['add_time']    = date($GLOBALS['_CFG']['date_format'], $row['add_time']);
    	}
    }
    else{
    	$arr = get_cat_articles($cat_id, $page, $size ,$keywords);
    }
    $data['article_list'] = $arr;

	$results = array('result'=>'true', 'data'=>$data);
	exit(json_encode($results));

}

/* 返回具体文章的详情内容*/
elseif($type == 'article_info')
{
	$article_id = $_REQUEST['article_id'];//传过来的ID
	if(!$article_id){
		$results = array('result'=>'false', 'data'=>'文章id不能为空');
		exit(json_encode($results));
	}
	$article_list = get_article_info($article_id);
	
	$results = array('result'=>'true', 'data'=>$article_list);
	exit(json_encode($results));
}
elseif($type == '') //列表方法  需看页面是否需要。
{
	
}



   

/**
 * 获得指定的文章的详细信息
 * 
 * @access  private
 * @param   integer     $article_id
 * @return  array
 */
function get_article_info($article_id)
{
	/* 获得文章的信息 */
	$sql = "SELECT a.*, IFNULL(AVG(r.comment_rank), 0) AS comment_rank ".
			"FROM " .$GLOBALS['ecs']->table('article'). " AS a ".
			"LEFT JOIN " .$GLOBALS['ecs']->table('comment'). " AS r ON r.id_value = a.article_id AND comment_type = 1 ".
			"WHERE a.is_open = 1 AND a.article_id = '$article_id' GROUP BY a.article_id";
	$row = $GLOBALS['db']->getRow($sql);

	if ($row !== false)
	{
		$row['comment_rank'] = ceil($row['comment_rank']);                              // 用户评论级别取整
		$row['add_time']     = local_date($GLOBALS['_CFG']['date_format'], $row['add_time']); // 修正添加时间显示

		/* 作者信息如果为空，则用网站名称替换 */
		if (empty($row['author']) || $row['author'] == '_SHOPHELP')
		{
			$row['author'] = $GLOBALS['_CFG']['shop_name'];
		}
	}

	return $row;
}

?>