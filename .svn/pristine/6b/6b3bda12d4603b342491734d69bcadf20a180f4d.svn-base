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
    
$smarty->assign('action_link',  array('text' => '新增', 'href' => 'keywords_list.php?act=add'));
$smarty->assign('action_link2',  array('text' => '批量設置商品關鍵字', 'href' => 'keywords_list.php?act=add_goods'));
    $smarty->assign('full_page',        1); // 翻页参数

    $smarty->assign('keywords',    $result['result']);
    $smarty->assign('filter',       $result['filter']);
    $smarty->assign('record_count', $result['record_count']);
    $smarty->assign('page_count',   $result['page_count']);
    $smarty->assign('sort_suppliers_id', '<img src="images/sort_desc.gif">');

    /* 显示模板 */
    assign_query_info();
    $smarty->display('keywords_list_list.htm');
}
elseif ($_REQUEST['act'] == 'add_goods') {    
    $smarty->assign('ur_here', '批量設置商品關鍵字'); // 当前导航
    
    /* 初始化 */
    // 获取所有的关键字分类
    $sql_types = "SELECT * FROM " . $ecs->table('keywords_type') . " ORDER BY order_by ASC";
    $keywords_types = $db->getAll($sql_types);
    $smarty->assign('keywords_types', $keywords_types);
    
    // 获取当前选择的分类ID（默认为2）
    $current_kid = isset($_GET['kid']) ? intval($_GET['kid']) : 2;
    $smarty->assign('current_kid', $current_kid);
    
    // 获取关键字列表（包含ID对应关系）- 根据选择的分类
    $sql = "SELECT id, keywords, keywords_en FROM " . $ecs->table('keywords_list') . " WHERE k_id = '$current_kid'";
    $keywords_list = $db->getAll($sql);
    
    // 创建关键字对数组，保留ID关联
    $keyword_pairs = array();
    foreach ($keywords_list as $item) {
        if (!empty($item['keywords']) || !empty($item['keywords_en'])) {
            $keyword_pairs[] = array(
                'id' => $item['id'],
                'chinese' => trim($item['keywords']),
                'english' => trim($item['keywords_en'])
            );
        }
    }
    
    // 将关键字对传递到模板
    $smarty->assign('keyword_pairs', $keyword_pairs);
    
    // 将商品现有关键字转换为数组（用于前端默认选中）
    $goods_keywords_arr = !empty($goods['keywords']) ? explode(',', $goods['keywords']) : array();
    $goods_keywords_en_arr = !empty($goods['keywords_en']) ? explode(',', $goods['keywords_en']) : array();
    
    // 分配给模板
    $smarty->assign('goods_keywords_arr', $goods_keywords_arr);
    $smarty->assign('goods_keywords_en_arr', $goods_keywords_en_arr);
    
    assign_query_info();
    $smarty->display('favourable_info_goods.htm');
}
elseif ($_REQUEST['act'] == 'get_keywords_by_type') {
    $kid = isset($_POST['kid']) ? intval($_POST['kid']) : 2;
    
    // 获取关键字列表
    $sql = "SELECT id, keywords, keywords_en FROM " . $ecs->table('keywords_list') . " WHERE k_id = '$kid'";
    $keywords_list = $db->getAll($sql);
    
    // 创建关键字对数组
    $keyword_pairs = array();
    foreach ($keywords_list as $item) {
        if (!empty($item['keywords']) || !empty($item['keywords_en'])) {
            $keyword_pairs[] = array(
                'id' => $item['id'],
                'chinese' => trim($item['keywords']),
                'english' => trim($item['keywords_en'])
            );
        }
    }
    
    // 返回JSON响应
    $response = array('error' => 0, 'keyword_pairs' => $keyword_pairs);
    die(json_encode($response));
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

    make_json_result($smarty->fetch('keywords_list_list.htm'), '',
        array('filter' => $result['filter'], 'page_count' => $result['page_count']));
}
elseif ($_REQUEST['act'] == 'remove') {
    $id = isset($_REQUEST['id']) ? intval($_REQUEST['id']) : 0;
    
    if ($id > 0) {
        // 1. 获取要删除的关键词文本
        $sql = "SELECT keywords FROM " . $ecs->table('keywords_list') . " WHERE id = '$id'";
        $keyword = $db->getOne($sql); // 假设getOne是获取单值的数据库方法
        
        if ($keyword) {
            // 2. 级联更新商品表：从keywords字段中移除该关键词
            // 假设商品表名为goods，关键词字段名为keywords（根据实际表结构调整）
            $sql_update = "UPDATE " . $ecs->table('goods') . " 
                           SET keywords = TRIM(BOTH ',' FROM REPLACE(CONCAT(',', keywords, ','), ',$keyword,', ',')) 
                           WHERE keywords LIKE '%$keyword%'";
            $db->query($sql_update);
        }
        // 1. 获取要删除的关键词文本
        $sql = "SELECT keywords_en FROM " . $ecs->table('keywords_list') . " WHERE id = '$id'";
        $keyword = $db->getOne($sql); // 假设getOne是获取单值的数据库方法
        
        if ($keyword) {
            // 2. 级联更新商品表：从keywords字段中移除该关键词
            // 假设商品表名为goods，关键词字段名为keywords（根据实际表结构调整）
            $sql_update = "UPDATE " . $ecs->table('goods') . " 
                           SET keywords_en = TRIM(BOTH ',' FROM REPLACE(CONCAT(',', keywords_en, ','), ',$keyword,', ',')) 
                           WHERE keywords_en LIKE '%$keyword%'";
            $db->query($sql_update);
        }
        // 3. 删除关键词记录（原逻辑）
        $sql = "DELETE FROM " . $ecs->table('keywords_list') . " WHERE id = '$id'";
        $db->query($sql);
        
        // 操作日志
        admin_log($id, 'remove', 'keywords_list');
        
        // 成功提示
        $links = array(
            array('text' => '返回关键词列表', 'href' => 'keywords_list.php?act=list')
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
$smarty->assign('ur_here', '关键词编辑
'); // 当前导航
    if ($_REQUEST['act'] == 'add')
    {
       // $smarty->assign('ur_here', $_LANG['add_suppliers']);
        $smarty->assign('action_link', array('href' => 'keywords_list.php?act=list', 'text' => '列表'));

        $smarty->assign('form_action', 'insert');
        //$smarty->assign('suppliers', $suppliers);
		$sql = "SELECT * FROM " . $ecs->table('keywords_type');
		$type_list = $db->getAll($sql);
		$smarty->assign('type_list', $type_list);
        assign_query_info();

        $smarty->display('keywords_list_info.htm');

    }
    elseif ($_REQUEST['act'] == 'edit')
    {
        $suppliers = array();

        /* 取得供货商信息 */
        $id = $_REQUEST['id'];
        $sql = "SELECT * FROM " . $ecs->table('keywords_list') . " WHERE id = '$id'";
        $suppliers = $db->getRow($sql);
       

        
        $smarty->assign('action_link', array('href' => 'keywords_list.php?act=list', 'text' => '列表'));
		$sql = "SELECT * FROM " . $ecs->table('keywords_type');
		$type_list = $db->getAll($sql);
		$smarty->assign('type_list', $type_list);
        $smarty->assign('form_action', 'update');
        $smarty->assign('suppliers', $suppliers);

        assign_query_info();

        $smarty->display('keywords_list_info.htm');
    }

}

/*------------------------------------------------------ */
//-- 提交批量商品设置关键字
/*------------------------------------------------------ */
elseif (in_array($_REQUEST['act'], array('update_keywords')))
{
	// 安全获取所有参数
// 安全获取参数批量設置商品關鍵字

$act_range = isset($_REQUEST['act_range']) ? intval($_REQUEST['act_range']) : 0;
$keyword_array = isset($_REQUEST['keywords']) ? (array)$_REQUEST['keywords'] : [];
$keyword_en_array = isset($_REQUEST['keyword_en']) ? (array)$_REQUEST['keyword_en'] : [];
$keywords_type = isset($_REQUEST['keywords_type']) ? intval($_REQUEST['keywords_type']) : 1;

// 验证关键字数据
if (empty($keyword_array) && empty($keyword_en_array)) {
    die("错误：没有提供任何关键字数据");
}

// 处理关键字字符串
$keyword_str = implode(',', array_filter($keyword_array));
$keyword_en_str = implode(',', array_filter($keyword_en_array));

// 构建WHERE条件
$where_conditions = [];
$where_conditions[] = "is_delete = 0"; // 只更新未删除的商品

if (in_array($act_range, [1, 2, 3])) {
    $act_range_ext = isset($_REQUEST['act_range_ext']) ? (array)$_REQUEST['act_range_ext'] : [];
    $act_range_ext = array_filter($act_range_ext);
    
    if (!empty($act_range_ext)) {
        $ext_ids_str = implode(',', array_map('intval', $act_range_ext));
        
        switch ($act_range) {
            case 1: $field = 'cat_id'; break;
            case 2: $field = 'brand_id'; break;
            case 3: $field = 'goods_id'; break;
            default: $field = '';
        }
        
        if ($field) {
            $where_conditions[] = "$field IN ($ext_ids_str)";
        }
    }
}

// 组合WHERE条件
$where_clause = implode(' AND ', $where_conditions);

// 执行更新
$sql = "UPDATE " . $GLOBALS['ecs']->table('goods') . " 
        SET keywords = '" . $keyword_str . "', 
            keywords_en = '" . $keyword_en_str . "',
			k_id = '" . $keywords_type . "',
            last_update = '" . time() . "'
        WHERE " . $where_clause;

try {
    $result = $GLOBALS['db']->query($sql);
    $affected_rows = $GLOBALS['db']->affected_rows();
    
   if ($result !== false) {
    $log_message = "批量更新成功！影响商品数: " . $affected_rows . "，更新条件: " . $where_clause;
    
    // 记录成功日志到系统日志
    //error_log("关键字批量更新: " . $log_message);
    
    // 同时记录到ECShop管理日志
    $keywords_log_content = "中文关键字: " . $keyword_str . "，英文关键字: " . $keyword_en_str;
    admin_log($keywords_log_content . " - " . $log_message, 'edit', 'keywords_list');
    
    // 可选：同时输出到页面（如果需要）
    //echo $log_message . "<br>";
    //echo "关键字内容: " . $keywords_log_content . "<br>";
    
    // 清除商品缓存（如果适用）
    clear_cache_files();
} else {
    $error_message = "更新失败，请检查SQL语句或数据库连接";
   // error_log("关键字批量更新错误: " . $error_message);
    admin_log($error_message, 'error', 'keywords_list');
   // echo $error_message;
}
} catch (Exception $e) {
    $exception_message = "数据库错误: " . $e->getMessage();
   // error_log("关键字批量更新异常: " . $exception_message);
    admin_log($exception_message, 'exception', 'keywords_list');
   // echo $exception_message;
}

        /* 清除缓存 */
        clear_cache_files();

        /* 提示信息 */
        $links[] = array('href' => 'keywords_list.php?act=list', 'text' => '返回列表');
        sys_msg('修改成功', 0, $links);
}
elseif (in_array($_REQUEST['act'], array('insert', 'update')))
{
    /* 检查权限 */
    admin_priv('country_list');

    if ($_REQUEST['act'] == 'insert')
    {
        /* 提交值 */
        $suppliers = array('keywords'   => $_POST['keywords'],
							'keywords_en'   => $_POST['keywords_en'],
							'k_id'   => $_POST['k_id'],
                           'total'   => 0
                           );

        /* 判断名称是否重复 */
        $sql = "SELECT id
                FROM " . $ecs->table('keywords_list') . "
                WHERE keywords = '" . $suppliers['keywords'] . "' ";
        if ($db->getOne($sql))
        {
            sys_msg('已存在该关键词');
        }

        $db->autoExecute($ecs->table('keywords_list'), $suppliers, 'INSERT');
        $suppliers['id'] = $db->insert_id();


        /* 记日志 */
        admin_log($suppliers['keywords'], 'add', 'keywords_list');

        /* 清除缓存 */
        clear_cache_files();

        /* 提示信息 */
        $links = array(array('href' => 'keywords_list.php?act=add',  'text' => '增加关键字'),
                       array('href' => 'keywords_list.php?act=list', 'text' => '关键字列表')
                       );
        sys_msg('成功增加', 0, $links);

    }

    if ($_REQUEST['act'] == 'update')
{
    /* 提交值 */
    $suppliers = array('id'   => trim($_POST['id']));

    $suppliers['new'] = array(
        'keywords'   => trim($_POST['keywords']),
        'keywords_en'   => trim($_POST['keywords_en']),
        'k_id'   => $_POST['k_id']
    );

    /* 取得供货商信息 */
    $sql = "SELECT * FROM " . $ecs->table('keywords_list') . " WHERE id = '" . $suppliers['id'] . "'";
    $suppliers['old'] = $db->getRow($sql);
    if (empty($suppliers['old']['id']))
    {
        sys_msg('name does not exist');
    }

    /* 判断名称是否重复 - 修复后：增加k_id条件，仅相同分类下检查重复 */
    $sql = "SELECT id
            FROM " . $ecs->table('keywords_list') . "
            WHERE keywords = '" . $suppliers['new']['keywords'] . "'
            AND k_id = '" . $suppliers['new']['k_id'] . "'  -- 新增：限定相同分类
            AND id <> '" . $suppliers['id'] . "'";  // 排除当前编辑的记录
    if ($db->getOne($sql))
    {
        // 优化提示：把原有的sys_msg($sql)改成用户能看懂的提示
        sys_msg('当前分类下该关键词已存在，无法重复添加！');
    }

    /* 保存供货商信息 */
    $db->autoExecute($ecs->table('keywords_list'), $suppliers['new'], 'UPDATE', " id = '" . $suppliers['id'] . "'");

    /* 记日志 */
    admin_log($suppliers['old']['keywords'], 'edit', 'keywords_list');

    /* 清除缓存 */
    clear_cache_files();

    /* 提示信息 */
    $links[] = array('href' => 'keywords_list.php?act=list', 'text' => '返回列表');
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
        $filter['sort_by'] = empty($_REQUEST['sort_by']) ? 'id' : trim($_REQUEST['sort_by']);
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
        $sql = "SELECT COUNT(*) FROM " . $GLOBALS['ecs']->table('keywords_list') . $where;
        $filter['record_count']   = $GLOBALS['db']->getOne($sql);
        $filter['page_count']     = $filter['record_count'] > 0 ? ceil($filter['record_count'] / $filter['page_size']) : 1;

        /* 查询 */
        $sql = "SELECT *
                FROM " . $GLOBALS['ecs']->table("keywords_list") . "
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
		$sql = " select type_mes from ". $GLOBALS['ecs']->table("keywords_type") ." where id=".$value['k_id'];
		$type_mes = $GLOBALS['db']->getOne($sql);
    $row[$key]['type_mes'] = $type_mes ;
}
    $arr = array('result' => $row, 'filter' => $filter, 'page_count' => $filter['page_count'], 'record_count' => $filter['record_count']);

    return $arr;
}
?>