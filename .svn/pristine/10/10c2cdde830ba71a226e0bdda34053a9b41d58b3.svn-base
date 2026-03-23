<?php
define('IN_ECS', true);
require(dirname(__FILE__) . '/includes/init.php');
/*初始化数据交换对象 */
$exc   = new exchange($ecs->table("search_keywords"), $db, 'id', 'keyword');
// 权限验证
admin_priv('search_keywords_manage');

// 获取操作类型
//$act = isset($_REQUEST['act']) ? trim($_REQUEST['act']) : 'list';

// 关键词列表
if ($_REQUEST['act'] == 'list') {
    // 获取搜索参数
     /* 查询 */
    $result = suppliers_list();

    /* 模板赋值 */
    $smarty->assign('ur_here', '用户搜索关键词管理
'); // 当前导航
    
$smarty->assign('action_link',  array('text' => '新增', 'href' => 'search_keywords.php?act=add'));
    $smarty->assign('full_page',        1); // 翻页参数

    $smarty->assign('keywords',    $result['result']);
    $smarty->assign('filter',       $result['filter']);
    $smarty->assign('record_count', $result['record_count']);
    $smarty->assign('page_count',   $result['page_count']);
    $smarty->assign('sort_suppliers_id', '<img src="images/sort_desc.gif">');

    /* 显示模板 */
    assign_query_info();
    $smarty->display('search_keywords_list.htm');
}
elseif ($_REQUEST['act'] == 'query')
{
	
     $result = suppliers_list();

    $smarty->assign('keywords',    $result['result']);
    $smarty->assign('filter',       $result['filter']);
    $smarty->assign('record_count', $result['record_count']);
    $smarty->assign('page_count',   $result['page_count']);

    /* 排序标记 */
    $sort_flag  = sort_flag($result['filter']);
    $smarty->assign($sort_flag['tag'], $sort_flag['img']);

    make_json_result($smarty->fetch('search_keywords_list.htm'), '',
        array('filter' => $result['filter'], 'page_count' => $result['page_count']));
}
// 删除关键词
elseif ($_REQUEST['act'] == 'remove') {
    $id = isset($_REQUEST['id']) ? intval($_REQUEST['id']) : 0;
    
    if ($id > 0) {
        $sql = "DELETE FROM " . $ecs->table('search_keywords') . " WHERE id = '$id'";
        $db->query($sql);
        
        // 操作日志
        admin_log($id, 'remove', 'search_keyword');
        
        // 成功提示
        $links = array(
            array('text' => '返回关键词列表', 'href' => 'search_keywords.php?act=list')
        );
        sys_msg('删除关键词成功', 0, $links);
    }
}
elseif ($_REQUEST['act'] == 'toggle_show')
{
    check_authz_json('article_manage');

    $id     = intval($_POST['id']);
    $val    = intval($_POST['val']);
	
    $exc->edit("is_show = '$val'", $id);
    clear_cache_files();

    make_json_result($val);
}elseif (in_array($_REQUEST['act'], array('add', 'edit')))
{
    /* 检查权限 */
    admin_priv('country_list');

    if ($_REQUEST['act'] == 'add')
    {
       // $smarty->assign('ur_here', $_LANG['add_suppliers']);
        $smarty->assign('action_link', array('href' => 'search_keywords.php?act=list', 'text' => '列表'));

        $smarty->assign('form_action', 'insert');
        //$smarty->assign('suppliers', $suppliers);

        assign_query_info();

        $smarty->display('search_keywords_info.htm');

    }
    elseif ($_REQUEST['act'] == 'edit')
    {
        $suppliers = array();

        /* 取得供货商信息 */
        $id = $_REQUEST['id'];
        $sql = "SELECT * FROM " . $ecs->table('search_keywords') . " WHERE id = '$id'";
        $suppliers = $db->getRow($sql);
       

        
        $smarty->assign('action_link', array('href' => 'search_keywords.php?act=list', 'text' => '列表'));

        $smarty->assign('form_action', 'update');
        $smarty->assign('suppliers', $suppliers);

        assign_query_info();

        $smarty->display('search_keywords_info.htm');
    }

}

/*------------------------------------------------------ */
//-- 提交添加、编辑供货商
/*------------------------------------------------------ */
elseif (in_array($_REQUEST['act'], array('insert', 'update')))
{
    /* 检查权限 */
    admin_priv('country_list');

    if ($_REQUEST['act'] == 'insert')
    {
        /* 提交值 */
        $suppliers = array('keyword'   => $_POST['keyword'],
							'count'   => trim($_POST['count']),
							'last_search'=> time(),
							'lg'   => trim($_POST['lg']),
                           'is_show'   => trim($_POST['is_show'])
                           );

        /* 判断名称是否重复 */
        $sql = "SELECT id
                FROM " . $ecs->table('search_keywords') . "
                WHERE keyword = '" . $suppliers['keyword'] . "' ";
        if ($db->getOne($sql))
        {
            sys_msg('已存在该关键词');
        }

        $db->autoExecute($ecs->table('search_keywords'), $suppliers, 'INSERT');
        $suppliers['id'] = $db->insert_id();


        /* 记日志 */
        admin_log($suppliers['keyword'], 'add', 'search_keywords');

        /* 清除缓存 */
        clear_cache_files();

        /* 提示信息 */
        $links = array(array('href' => 'search_keywords.php?act=add',  'text' => '增加关键词'),
                       array('href' => 'search_keywords.php?act=list', 'text' => '关键词列表')
                       );
        sys_msg('成功增加', 0, $links);

    }

    if ($_REQUEST['act'] == 'update')
    {
        /* 提交值 */
        $suppliers = array('id'   => trim($_POST['id']));

        $suppliers['new'] = array('keyword'   => trim($_POST['keyword']),
		'count'   => trim($_POST['count']),
		'lg'   => trim($_POST['lg']),
		'last_search'=> time(),
        		'is_show'   => trim($_POST['is_show'])
                         
                           );

        /* 取得供货商信息 */
        $sql = "SELECT * FROM " . $ecs->table('search_keywords') . " WHERE id = '" . $suppliers['id'] . "'";
        $suppliers['old'] = $db->getRow($sql);
        if (empty($suppliers['old']['id']))
        {
            sys_msg('country does not exist');
        }

        /* 判断名称是否重复 */
        $sql = "SELECT id
                FROM " . $ecs->table('search_keywords') . "
                WHERE keyword = '" . $suppliers['new']['keyword'] . "'
                AND id <> '" . $suppliers['id'] . "'";
        if ($db->getOne($sql))
        {
            sys_msg($sql);
        }

        /* 保存供货商信息 */
        $db->autoExecute($ecs->table('search_keywords'), $suppliers['new'], 'UPDATE', " id = '" . $suppliers['id'] . "'");

 

  

        /* 记日志 */
        admin_log($suppliers['old']['keyword'], 'edit', 'search_keywords');

        /* 清除缓存 */
        clear_cache_files();

        /* 提示信息 */
        $links[] = array('href' => 'search_keywords.php?act=list', 'text' => '返回列表');
        sys_msg('修改成功', 0, $links);
    }

}
// 清空所有关键词
elseif ($act == 'clear') {
    // 二次确认
    if (empty($_REQUEST['confirm'])) {
        $smarty->assign('ur_here', '确认清空');
        $smarty->assign('action_link', array('text' => '返回列表', 'href' => 'search_keywords.php?act=list'));
        $smarty->assign('form_act', 'clear');
        $smarty->assign('message', '您确定要清空所有搜索关键词吗？此操作不可恢复！');
        $smarty->display('confirm.htm');
        exit;
    }
    
    // 执行清空
    $sql = "TRUNCATE TABLE " . $ecs->table('search_keywords');
    $db->query($sql);
    
    // 操作日志
    admin_log('', 'clear', 'search_keywords');
    
    // 成功提示
    $links = array(
        array('text' => '返回关键词列表', 'href' => 'search_keywords.php?act=list')
    );
    sys_msg('已清空所有搜索关键词', 0, $links);
}

// 导出关键词
elseif ($act == 'export') {
    // 获取关键词数据
    $sql = "SELECT keyword, count, FROM_UNIXTIME(last_search, '%Y-%m-%d %H:%i:%s') AS last_time 
            FROM " . $ecs->table('search_keywords') . " 
            ORDER BY count DESC, last_search DESC";
    $keywords = $db->getAll($sql);
    
    // 设置CSV文件头
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=用户搜索关键词_' . date('Ymd_His') . '.csv');
    
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF"); // 添加BOM头，解决中文乱码
    
    // CSV标题行
    fputcsv($out, array('关键词', '搜索次数', '最后搜索时间'));
    
    // 数据行
    foreach ($keywords as $kw) {
        fputcsv($out, array(
            $kw['keyword'],
            $kw['count'],
            $kw['last_time']
        ));
    }
    
    fclose($out);
    exit;
}


/**
 *  获取供应商列表信息
 *
 * @access  public
 * @param
 *
 * @return void
 */
function suppliers_list()
{
    $result = get_filter();
    if ($result === false)
    {
        $aiax = isset($_GET['is_ajax']) ? $_GET['is_ajax'] : 0;

        /* 过滤信息 */
        $filter['sort_by'] = empty($_REQUEST['sort_by']) ? 'count' : trim($_REQUEST['sort_by']);
        $filter['sort_order'] = empty($_REQUEST['sort_order']) ? 'desc' : trim($_REQUEST['sort_order']);

        $where = 'WHERE 1 ';

        /* 分页大小 */
        $filter['page'] = empty($_REQUEST['page']) || (intval($_REQUEST['page']) <= 0) ? 1 : intval($_REQUEST['page']);

        if (isset($_REQUEST['page_size']) && intval($_REQUEST['page_size']) > 0)
        {
            $filter['page_size'] = intval($_REQUEST['page_size']);
        }
        elseif (isset($_COOKIE['ECSCP']['page_size']) && intval($_COOKIE['ECSCP']['page_size']) > 0)
        {
            $filter['page_size'] = intval($_COOKIE['ECSCP']['page_size']);
        }
        else
        {
            $filter['page_size'] = 15;
        }

        /* 记录总数 */
        $sql = "SELECT COUNT(*) FROM " . $GLOBALS['ecs']->table('search_keywords') . $where;
        $filter['record_count']   = $GLOBALS['db']->getOne($sql);
        $filter['page_count']     = $filter['record_count'] > 0 ? ceil($filter['record_count'] / $filter['page_size']) : 1;

        /* 查询 */
        $sql = "SELECT *
                FROM " . $GLOBALS['ecs']->table("search_keywords") . "
                $where
                ORDER BY " . $filter['sort_by'] . " " . $filter['sort_order']. "
                LIMIT " . ($filter['page'] - 1) * $filter['page_size'] . ", " . $filter['page_size'] . " ";

        set_filter($filter, $sql);
    }
    else
    {
        $sql    = $result['sql'];
        $filter = $result['filter'];
    }

    $row = $GLOBALS['db']->getAll($sql);
foreach ($row as $key => $value) {
	if(isset($value['lg'])&&$value['lg']==2)
	{
		$row[$key]['lg'] = '英文';
	}else
	{
		$row[$key]['lg'] = '中文';
	}
    $row[$key]['formatted_time'] = date('Y-m-d H:i:s', $value['last_search']);
}
    $arr = array('result' => $row, 'filter' => $filter, 'page_count' => $filter['page_count'], 'record_count' => $filter['record_count']);

    return $arr;
}
?>