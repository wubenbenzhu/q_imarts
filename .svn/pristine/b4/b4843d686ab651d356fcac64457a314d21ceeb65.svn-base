<?php
/**
 * 文章采集数据
 * Created by PhpStorm.
 * User: wuxurong
 * Date: 14-6-6
 * Time: 上午11:11
 */
define ( 'IN_ECS', true );

require (dirname ( __FILE__ ) . '/includes/init.php');

require_once (ROOT_PATH . '/' . ADMIN_PATH . '/includes/lib_goods.php');
include_once (ROOT_PATH . '/includes/cls_image.php');

/* act操作项的初始化 */
if (empty ( $_REQUEST ['act'] )) {
	$_REQUEST ['act'] = 'view';
} else {
	$_REQUEST ['act'] = trim ( $_REQUEST ['act'] );
}

if ($_REQUEST ['act'] == 'view') {
	$article_list = get_articleslist ();	
	$smarty->assign ( 'full_page', 1 );
}
/* ------------------------------------------------------ */
// -- 翻页，排序
/* ------------------------------------------------------ */
if ($_REQUEST ['act'] == 'query') {
	check_authz_json ( 'article_manage' );	
	$article_list = get_articleslist ();
	$smarty->assign ( 'full_page', 0 );
	$smarty->assign ( 'article_list', $article_list ['arr'] );
	$smarty->assign ( 'filter', $article_list ['filter'] );
	$smarty->assign ( 'record_count', $article_list ['record_count'] );
	$smarty->assign ( 'page_count', $article_list ['page_count'] );	
	$sort_flag = sort_flag ( $article_list ['filter'] );
	$smarty->assign ( $sort_flag ['tag'], $sort_flag ['img'] );	
	make_json_result ( $smarty->fetch ( 'infocurl.htm' ), '', array (
			'filter' => $article_list ['filter'],
			'page_count' => $article_list ['page_count'] 
	) );
}

if ($_REQUEST ['act'] == 'batch') {//把采集表入库到文章表
	$checklist = $_POST ['checkboxes'];
	$add_time = gmtime();

	
	foreach ($checklist as $values)
	{
		$sql = "SELECT * FROM " .$ecs->table('article_curl'). " WHERE article_id='$values'";
		$article = $db->GetRow($sql);		
		preg_match('/rel="next" href="(.*?)"/is',$article['content'],$match);
		if(empty($match[1]))
		{}else
		{
			$nurl = "http://womany.net".$match[1];
			$ninfo = curl_main($nurl);
			preg_match_all ( '/<div class="article-content" itemscope itemtype=".*?">(.*?)<div id="article-bottom">/is', $ninfo, $infoss );
			$article['content'] = $article['content'].$infoss[1][0];
			$article['content'] = str_replace ( array (
					'上一頁',
					'下一頁'
			), array (
					'',
					''
			), $article['content'] );
			preg_match('/(.*?)<div class="pagination">.*?<\/div>(.*?)<span style="line-height: 1.7em;">.*?<\/div>/is', $article['content'] ,$contents);
			$article['content'] = $contents[1].$contents[2];
		}
		
		for($i = 1; $i <= 20; $i ++) {
			$article['content'] = preg_replace('/<\/?[aA][^>]*>/','',$article['content']);
		}
		for($i = 1; $i <= 10; $i ++) {
			$article['content'] = preg_replace('/<\/?[h3][^>]*>/','',$article['content']);
		}
		$sql = "INSERT INTO ".$ecs->table('article')."(title, cat_id, article_type, is_open, author, ".
				"author_email, keywords, content, add_time, file_url, open_type, link, description) ".
				"VALUES ('".$article['title']."', '15', '0', '1', ".
				"'', '', '".$article['keywords']."', '".$article['content']."', ".
				"'$add_time', '', '0', 'http://', '')";
		$db->query($sql);
		$sql = "update ".$ecs->table('article_curl')."set is_open = 0 where article_id ='$values'";
		$db->query($sql);
	}
	
	if(isset($_SESSION['urls'])&&$_SESSION['urls']!="")
	{
		$article_list = get_articleslist ('',$_SESSION['urls']);
		
	}else
	{
		
		$article_list = get_articleslist ($_SESSION['keywords']);
	}
	/* 取文章数据 */
	
	$smarty->assign ( 'full_page', 1 );
	$smarty->assign ( 'article_list', $article_list ['arr'] );
	$smarty->assign ( 'filter', $article_list ['filter'] );
	$smarty->assign ( 'record_count', $article_list ['record_count'] );
	$smarty->assign ( 'page_count', $article_list ['page_count'] );
	echo '<script type="text/javascript" language="JavaScript">';
	echo 'alert("添加入库");';
	echo '</script>';
	$smarty->display ( 'infocurl.htm' );
	
	
}
if ($_REQUEST ['act'] == 'start') { //插入零时表操作
	session_start();
	if(empty($_REQUEST['urls']))//根据keyword采集
	{
		
		$_SESSION['keywords'] = $_REQUEST ['keyword'];
		$_SESSION['urls'] ="";
		$k =$_REQUEST ['keyword'];
		$url = "http://womany.net/search/article?page=1&q=" . $_REQUEST ['keyword'];
		$info = curl_main ( $url );
		preg_match_all ( '/<div class="pagination">(.*?)<\/div>/is', $info, $infos );
		preg_match_all ( '/<li.*?>(.*?)<\/li>/is', $infos [1] [0], $pages );
		$t = 1;
		$keywords = $_REQUEST ['keyword'];
		$break = false;
		for($i = 1; $i <= strip_tags ( $pages [1] [count ( $pages [1] ) - 2] ); $i ++) {
			if($break)
			{
				break;
			}
			$url = "http://womany.net/search/article?page=" . $i . "&q=" . $_REQUEST ['keyword'];
			$info = curl_main ( $url );
			preg_match_all ( '/<div class="info">.*?<a href="(.*?)"/is', $info, $infos );
			foreach ( $infos [1] as $key=>$v ) {
				$url = "http://womany.net" . $v;
				$sql = 'SELECT COUNT(*) FROM ' .$ecs->table('article_curl'). " WHERE link ='$url'";
				$t = $db->getOne($sql);
				$sql1 = 'SELECT COUNT(*) FROM ' .$ecs->table('article_curl'). " WHERE keywords ='$k' and link ='$url'";
				$t1 = $db->getOne($sql1);
				if($t&&$t1>0)
				{
					if($key == 0&&$t1<0)
					{
						$break = true;
						break;
					}
				}else
				{
					$info = curl_main ( $url );
					preg_match_all ( '/<h1 itemprop="name">(.*?)<\/h1>.*?<div class="article-content" itemscope itemtype=".*?">(.*?)<div id="article-bottom">/is', $info, $infos );
		
					$title = $infos[1][0];

					$content = trim(str_replace("'","\"",$infos[2][0]));

					if(empty($title)) {
						 
					}else {
						insert_info($title, $content, $url,$keywords);
					}
				}
			}
		}
		$article_list = get_articleslist ($_REQUEST ['keyword']);
	}else //根据输入地址采集
	{
		$_SESSION['urls'] =  $_REQUEST['urls'];
		$url = $_REQUEST['urls'];
		
		$sql = 'SELECT COUNT(*) FROM ' .$ecs->table('article_curl'). " WHERE link ='$url'";
			
		$t = $db->getOne($sql);
		if($t)
		{
			
		}else
		{
			$info = curl_main ( $url );
			preg_match_all ( '/<h1 itemprop="name">(.*?)<\/h1>.*?<div class="article-content" itemscope itemtype=".*?">(.*?)<div id="article-bottom">/is', $info, $infos );
		
			$title = $infos[1][0];
			$content = trim(str_replace("'","\"",$infos[2][0]));
			for($i = 1; $i <= 8; $i ++) {
				$content = preg_replace ( "#<a[^>]*>(.*?)</a>#is", "$1", $content );
			}
			if(empty($title)) {
				
			}else {
				insert_info($title, $content, $url,$keywords);
			}
		}
		
		$article_list = get_articleslist ('',$url);
	}
	$smarty->assign ( 'full_page', 1 );
	$smarty->assign ( 'article_list', $article_list ['arr'] );
	$smarty->assign ( 'filter', $article_list ['filter'] );
	$smarty->assign ( 'record_count', $article_list ['record_count'] );
	$smarty->assign ( 'page_count', $article_list ['page_count'] );
	
	$smarty->display ( 'infocurl.htm' );
} elseif ($_REQUEST ['act'] == 'view') {
	$smarty->display ( 'infocurl.htm' );
}
/* 插入数据 */
function insert_info($title, $content, $link, $keywords) {

	$sql = "INSERT INTO " . $GLOBALS ['ecs']->table ( 'article_curl' ) . "(title, content, link,keywords) VALUES ('$title', '$content', '$link','$keywords')";
	$GLOBALS ['db']->query ( $sql );
}
/* 查询采集文章数据 */
function get_articleslist($keywords = "",$title="") {
	$result = get_filter ();
	
	if ($result === false) {
		$filter = array ();
		$filter ['keyword'] = empty ( $_REQUEST ['keyword'] ) ? '' : trim ( $_REQUEST ['keyword'] );
		if (isset ( $_REQUEST ['is_ajax'] ) && $_REQUEST ['is_ajax'] == 1) {
			$filter ['keyword'] = json_str_iconv ( $filter ['keyword'] );
		}
		$filter ['cat_id'] = empty ( $_REQUEST ['cat_id'] ) ? 0 : intval ( $_REQUEST ['cat_id'] );
		$filter ['sort_by'] = empty ( $_REQUEST ['sort_by'] ) ? 'a.article_id' : trim ( $_REQUEST ['sort_by'] );
		$filter ['sort_order'] = empty ( $_REQUEST ['sort_order'] ) ? 'DESC' : trim ( $_REQUEST ['sort_order'] );
		
		$where = '';
		if (! empty ( $filter ['keyword'] )) {
			$where = "  AND a.keywords LIKE '%" . mysql_like_quote ( $filter ['keyword'] ) . "%'";
		}
		if ($filter ['cat_id']) {
			$where .= " AND a." . get_article_children ( $filter ['cat_id'] );
		}
		if (! empty ($keywords )) {
			$where = "  AND a.keywords LIKE '%" . mysql_like_quote ( $keywords ) . "%'";
		}
		if (! empty ($title )) {
			$where = "  AND a.link LIKE '%" . mysql_like_quote ( $title ) . "%'";
		}
		/* 文章总数 */
		$sql = 'SELECT COUNT(*) FROM ' . $GLOBALS ['ecs']->table ( 'article_curl' ) . ' AS a ' . 'WHERE is_open=1 ' . $where;
		
		$filter ['record_count'] = $GLOBALS ['db']->getOne ( $sql );
		
		$filter = page_and_size ( $filter );
		
		/* 获取文章数据 */
		$sql = 'SELECT a.*  ' . 'FROM ' . $GLOBALS ['ecs']->table ( 'article_curl' ) . ' AS a ' . 'WHERE is_open=1 ' . $where . ' ORDER by ' . $filter ['sort_by'] . ' ' . $filter ['sort_order'];
		
		$filter ['keyword'] = stripslashes ( $filter ['keyword'] );
		set_filter ( $filter, $sql );
	} else {
		$sql = $result ['sql'];
		$filter = $result ['filter'];
	}
	$arr = array ();
	$res = $GLOBALS ['db']->selectLimit ( $sql, $filter ['page_size'], $filter ['start'] );
	
	while ( $rows = $GLOBALS ['db']->fetchRow ( $res ) ) {
		$rows ['date'] = local_date ( $GLOBALS ['_CFG'] ['time_format'], $rows ['add_time'] );
		
		$arr [] = $rows;
	}
	return array (
			'arr' => $arr,
			'filter' => $filter,
			'page_count' => $filter ['page_count'],
			'record_count' => $filter ['record_count'] 
	);
}
// 基础采集 wuxurong
function curl_main($url) {
	$curl = curl_init ();
	// 设置你需要抓取的URL
	curl_setopt ( $curl, CURLOPT_URL, $url );
	// 设置header
	curl_setopt ( $curl, CURLOPT_HEADER, 1 );
	// 设置cURL 参数，要求结果保存到字符串中还是输出到屏幕上。
	curl_setopt ( $curl, CURLOPT_RETURNTRANSFER, 1 );
	// 禁用后cURL将终止从服务端进行验证。使用CURLOPT_CAINFO选项设置证书使用CURLOPT_CAPATH选项设置证书目录 如果CURLOPT_SSL_VERIFYPEER(默认值为2)被启用，CURLOPT_SSL_VERIFYHOST需要被设置成TRUE否则设置为FALSE。
	curl_setopt ( $curl, CURLOPT_SSL_VERIFYPEER, false );
	// 1 检查服务器SSL证书中是否存在一个公用名(common name)。译者注：公用名(Common Name)一般来讲就是填写你将要申请SSL证书的域名 (domain)或子域名(sub domain)。2 检查公用名是否存在，并且是否与提供的主机名匹配。
	curl_setopt ( $curl, CURLOPT_SSL_VERIFYHOST, false );
	// 模拟浏览器
	curl_setopt ( $curl, CURLOPT_USERAGENT, "Mozilla/4.0 (compatible; MSIE 6.0; Windows NT 5.1; SV1; .NET CLR 1.1.4322; .NET CLR 2.0.50727)" );
	// 运行cURL，请求网页
	$data = curl_exec ( $curl );
	// 关闭URL请求
	curl_close ( $curl );
	// 显示获得的数据
	return $data;
}

// unicode 转码 utf8 wuxurong
function unescape($str) {
	$str = rawurldecode ( $str );
	preg_match_all ( "/%u.{4}|&#x.{4};|&#\d+;|.+/U", $str, $r );
	$ar = $r [0];
	foreach ( $ar as $k => $v ) {
		if (substr ( $v, 0, 2 ) == "%u")
			$ar [$k] = iconv ( "UCS-2", "utf-8", pack ( "H4", substr ( $v, - 4 ) ) );
		elseif (substr ( $v, 0, 3 ) == "&#x")
			$ar [$k] = iconv ( "UCS-2", "utf-8", pack ( "H4", substr ( $v, 3, - 1 ) ) );
		elseif (substr ( $v, 0, 2 ) == "&#") {
			$ar [$k] = iconv ( "UCS-2", "utf-8", pack ( "n", substr ( $v, 2, - 1 ) ) );
		}
	}
	return join ( "", $ar );
}

// curl 下载图片函数 wuxurong
function http_get_data($url) {
	$ch = curl_init ();
	curl_setopt ( $ch, CURLOPT_CUSTOMREQUEST, 'GET' );
	curl_setopt ( $ch, CURLOPT_SSL_VERIFYPEER, false );
	curl_setopt ( $ch, CURLOPT_URL, $url );
	ob_start ();
	curl_exec ( $ch );
	$return_content = ob_get_contents ();
	ob_end_clean ();
	
	$return_code = curl_getinfo ( $ch, CURLINFO_HTTP_CODE );
	return $return_content;
}