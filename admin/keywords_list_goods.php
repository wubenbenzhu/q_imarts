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
    $smarty->assign('ur_here', '按分类预设商品关键词管理
'); // 当前导航
    
$smarty->assign('action_link',  array('text' => '新增', 'href' => 'keywords_list_goods.php?act=add'));
    $smarty->assign('full_page',        1); // 翻页参数

    $smarty->assign('keywords',    $result['result']);
    $smarty->assign('filter',       $result['filter']);
    $smarty->assign('record_count', $result['record_count']);
    $smarty->assign('page_count',   $result['page_count']);
    $smarty->assign('sort_suppliers_id', '<img src="images/sort_desc.gif">');

    /* 显示模板 */
    assign_query_info();
    $smarty->display('keywords_list_goods.htm');
}
elseif ($_REQUEST['act'] == 'add_goods') {	

    /* 初始化 */
	    	//$attr_list = get_attr_search_list();
	    	//$smarty->assign('attr_list',        $attr_list); // 取得商品属性
	    	//$smarty->assign('goods_type_list',  goods_type_search_list(0)); // 取得商品类型
	    	// 获取关键字列表
$sql = "SELECT keywords, keywords_en FROM " . $ecs->table('keywords_list') . " WHERE k_id = 1";
$keywords_list = $db->getAll($sql);

// 提取去重后的中文和英文关键字
$chinese_keywords = array();
$english_keywords = array();
foreach ($keywords_list as $item) {
    if (!empty($item['keywords'])) {
        $chinese_keywords[] = trim($item['keywords']);
    }
    if (!empty($item['keywords_en'])) {
        $english_keywords[] = trim($item['keywords_en']);
    }
}

// 去重并重新索引
$chinese_keywords = array_values(array_unique($chinese_keywords));
$english_keywords = array_values(array_unique($english_keywords));

// 将商品现有关键字转换为数组（用于前端默认选中）
$goods_keywords_arr = !empty($goods['keywords']) ? explode(',', $goods['keywords']) : array();
$goods_keywords_en_arr = !empty($goods['keywords_en']) ? explode(',', $goods['keywords_en']) : array();

// 分配给模板
$smarty->assign('chinese_keywords', $chinese_keywords);
$smarty->assign('english_keywords', $english_keywords);
    assign_query_info();
    $smarty->display('favourable_info_goods.htm');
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

    make_json_result($smarty->fetch('keywords_list_goods.htm'), '',
        array('filter' => $result['filter'], 'page_count' => $result['page_count']));
}
// 删除关键词
elseif ($_REQUEST['act'] == 'remove') {
    $id = isset($_REQUEST['id']) ? intval($_REQUEST['id']) : 0;
    
    if ($id > 0) {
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
$smarty->assign('ur_here', '按分类预设商品关键词管理
'); // 当前导航
    if ($_REQUEST['act'] == 'add')
    {
       // $smarty->assign('ur_here', $_LANG['add_suppliers']);
        $smarty->assign('action_link', array('href' => 'keywords_list_goods.php?act=list', 'text' => '列表'));

        $smarty->assign('form_action', 'insert');
        //$smarty->assign('suppliers', $suppliers);
		$sql = "SELECT * FROM " . $ecs->table('category')." where is_show = 1 and is_keywords=0 ";//分类
		$category_list = $db->getAll($sql);
		$smarty->assign('category_list', $category_list);
		// 查询关键字列表
$sql = "SELECT id, keywords, keywords_en FROM " . $ecs->table('keywords_list') . " WHERE k_id = 1";
$keywords_data = $db->getAll($sql);

// 初始化数组
$chinese_keywords = array();
$english_keywords = array();

// 检查查询结果
if ($keywords_data !== false && is_array($keywords_data) && count($keywords_data) > 0) {
    foreach ($keywords_data as $index => $item) {
        // 安全处理中文关键字
        if (isset($item['keywords']) && !empty(trim($item['keywords']))) {
            $trimmed_keyword = trim($item['keywords']);
            // 避免重复添加
            if (!in_array($trimmed_keyword, $chinese_keywords)) {
                $chinese_keywords[] = $trimmed_keyword;
            }
        }
        
        // 安全处理英文关键字
        if (isset($item['keywords_en']) && !empty(trim($item['keywords_en']))) {
            $trimmed_keyword_en = trim($item['keywords_en']);
            // 避免重复添加
            if (!in_array($trimmed_keyword_en, $english_keywords)) {
                $english_keywords[] = $trimmed_keyword_en;
            }
        }
    }
} else {
    // 查询失败或结果为空时的处理
    error_log("警告：未找到ID=2的关键字记录或查询失败");
}

// 分配到Smarty模板
$smarty->assign('chinese_keywords', $chinese_keywords);
$smarty->assign('english_keywords', $english_keywords);

// 可选：保留原始数据供调试使用
$smarty->assign('keywords_list', $keywords_data);
        assign_query_info();

        $smarty->display('keywords_list_goods_info.htm');

    }
    elseif ($_REQUEST['act'] == 'edit')
    {
        $suppliers = array();
$id = $_REQUEST['id'];
$sql = "SELECT * FROM " . $ecs->table('yskeywords') . " WHERE id = '$id'";
$suppliers = $db->getRow($sql);

// 关键修改：预处理数据，确保正确显示选中状态
if (isset($suppliers['cid']) && !empty($suppliers['cid'])) {
    // 将逗号分隔的分类ID转换为数组
    $cat_ids = explode(',', $suppliers['cid']);
    $suppliers['cat_id'] = array_map('intval', $cat_ids);
} else {
    $suppliers['cat_id'] = array();
}

// 关键修改：确保关键字数据转换为数组
if (isset($suppliers['keywords_mes']) && !empty($suppliers['keywords_mes'])) {
    $keywords_array = explode(',', $suppliers['keywords_mes']);
    $suppliers['keywords_array'] = array_map('trim', $keywords_array);
} else {
    $suppliers['keywords_array'] = array();
}

if (isset($suppliers['keywords_en_mes']) && !empty($suppliers['keywords_en_mes'])) {
    $keywords_en_array = explode(',', $suppliers['keywords_en_mes']);
    $suppliers['keywords_en_array'] = array_map('trim', $keywords_en_array);
} else {
    $suppliers['keywords_en_array'] = array();
}

$smarty->assign('action_link', array('href' => 'keywords_list_goods.php?act=list', 'text' => '列表'));

// 分类查询
$sql2 = "SELECT * FROM " . $ecs->table('category') . " WHERE is_show = 1 AND is_keywords = 0";
$sql1 = "SELECT * FROM " . $ecs->table('category') . " WHERE is_show = 1 AND cat_id IN (" . $suppliers['cid'] . ")";
$sql = "($sql1) UNION ($sql2)";
$category_list = $db->getAll($sql);
$smarty->assign('category_list', $category_list);

// 查询关键字列表
$sql = "SELECT id, keywords, keywords_en FROM " . $ecs->table('keywords_list') . " WHERE k_id = 1";
$keywords_data = $db->getAll($sql);

$chinese_keywords = array();
$english_keywords = array();

if ($keywords_data !== false && is_array($keywords_data) && count($keywords_data) > 0) {
    foreach ($keywords_data as $index => $item) {
        if (isset($item['keywords']) && !empty(trim($item['keywords']))) {
            $trimmed_keyword = trim($item['keywords']);
            if (!in_array($trimmed_keyword, $chinese_keywords)) {
                $chinese_keywords[] = $trimmed_keyword;
            }
        }
        
        if (isset($item['keywords_en']) && !empty(trim($item['keywords_en']))) {
            $trimmed_keyword_en = trim($item['keywords_en']);
            if (!in_array($trimmed_keyword_en, $english_keywords)) {
                $english_keywords[] = $trimmed_keyword_en;
            }
        }
    }
}

$smarty->assign('chinese_keywords', $chinese_keywords);
$smarty->assign('english_keywords', $english_keywords);
$smarty->assign('keywords_list', $keywords_data);
$smarty->assign('form_action', 'update');
$smarty->assign('suppliers', $suppliers);

        assign_query_info();

        $smarty->display('keywords_list_goods_info.htm');
    }

}

/*------------------------------------------------------ */
//-- 提交批量商品设置关键字
/*------------------------------------------------------ */
elseif (in_array($_REQUEST['act'], array('update_keywords')))
{
	// 安全获取所有参数
// 安全获取参数
$act_range = isset($_REQUEST['act_range']) ? intval($_REQUEST['act_range']) : 0;
$keyword_array = isset($_REQUEST['keywords']) ? (array)$_REQUEST['keywords'] : [];
$keyword_en_array = isset($_REQUEST['keyword_en']) ? (array)$_REQUEST['keyword_en'] : [];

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
		 /* 提交值验证 - 处理多选分类 */
		$cat_ids = isset($_POST['cat_id']) ? (array)$_POST['cat_id'] : array();
		$cat_ids = array_map('intval', $cat_ids); // 转换为整数确保安全
		$cat_ids = array_filter($cat_ids); // 移除空值
			// 验证至少选择了一个分类
		if (empty($cat_ids)) {
			sys_msg('请至少选择一个分类');
		}
		// 将分类数组转换为逗号分隔的字符串
		$k_id_str = implode(',', $cat_ids);
		$sql = "UPDATE " . $ecs->table('category') .
			" SET is_keywords =1 " .
			" WHERE cat_id in( ".$k_id_str." )";
		$db->query($sql);
		$keywords_str = isset($_POST['keywords']) ? trim($_POST['keywords']) : '';
		$keywords_en_str = isset($_POST['keywords_en']) ? trim($_POST['keywords_en']) : '';
		
		// 验证必填字段
		if (empty($keywords_str) && empty($keywords_en_str)) {
			sys_msg('请至少选择一种关键字（中文或英文）');
		}
		
        /* 提交值 */
        $suppliers = array('keywords_mes'   => $keywords_str,
							'keywords_en_mes'   => $keywords_en_str,
							'cid'   => $k_id_str
                           );
        $db->autoExecute($ecs->table('yskeywords'), $suppliers, 'INSERT');
        $suppliers['id'] = $db->insert_id();


        /* 记日志 */
        admin_log($keywords_str, 'add', 'yskeywords');
		admin_log($keywords_en_str, 'add', 'yskeywords');
        /* 清除缓存 */
        clear_cache_files();

        /* 提示信息 */
        $links = array(array('href' => 'keywords_list_goods.php?act=add',  'text' => '增加关键字'),
                       array('href' => 'keywords_list_goods.php?act=list', 'text' => '关键字列表')
                       );
        sys_msg('成功增加', 0, $links);

    }

    if ($_REQUEST['act'] == 'update')
    {
        /* 提交值 */
        $suppliers = array('id'   => trim($_POST['id']));
		 /* 提交值验证 - 处理多选分类 */
		$cat_ids = isset($_POST['cat_id']) ? (array)$_POST['cat_id'] : array();
		$cat_ids = array_map('intval', $cat_ids); // 转换为整数确保安全
		$cat_ids = array_filter($cat_ids); // 移除空值
			// 验证至少选择了一个分类
		if (empty($cat_ids)) {
			sys_msg('请至少选择一个分类');
		}
		// 将分类数组转换为逗号分隔的字符串
		$k_id_str = implode(',', $cat_ids);
		$sql = "UPDATE " . $ecs->table('category') .
			" SET is_keywords =1 " .
			" WHERE cat_id in( ".$k_id_str." )";
		$db->query($sql);
				// 1. 获取此关键字记录原来关联的分类ID字符串
		$sql_old_cids = "SELECT cid FROM " . $ecs->table('yskeywords') . " WHERE id = '" . $suppliers['id'] . "'";
		$old_cid_str = $db->getOne($sql_old_cids);

		// 2. 将旧的分类ID字符串转换为数组，用于比较
		$old_cat_ids = array();
		if (!empty($old_cid_str)) {
			$old_cat_ids = explode(',', $old_cid_str);
			$old_cat_ids = array_map('intval', $old_cat_ids);
		}

		// 3. 找出需要更新和需要重置的分类
		// 新选中但原先未关联的分类：需要设置 is_keywords=1
		$cats_to_add = array_diff($cat_ids, $old_cat_ids);
		// 原先关联但新表单中未选中的分类：需要重置 is_keywords=0
		$cats_to_remove = array_diff($old_cat_ids, $cat_ids);

		// 4. 执行批量更新操作
		// 4.1 将新关联的分类标记为已设置关键字 (is_keywords = 1)
		if (!empty($cats_to_add)) {
			$add_ids_str = implode(',', $cats_to_add);
			$sql_add = "UPDATE " . $ecs->table('category') .
					  " SET is_keywords = 1 " .
					  " WHERE cat_id IN (" . $add_ids_str . ")";
			$db->query($sql_add);
		}

		// 4.2 将不再关联的分类重置为未设置关键字 (is_keywords = 0)
		if (!empty($cats_to_remove)) {
			$remove_ids_str = implode(',', $cats_to_remove);
			$sql_remove = "UPDATE " . $ecs->table('category') .
						 " SET is_keywords = 0 " .
						 " WHERE cat_id IN (" . $remove_ids_str . ")";
			$db->query($sql_remove);
		}
		$keywords_str = isset($_POST['keywords']) ? trim($_POST['keywords']) : '';
		$keywords_en_str = isset($_POST['keywords_en']) ? trim($_POST['keywords_en']) : '';
		
		// 验证必填字段
		if (empty($keywords_str) && empty($keywords_en_str)) {
			sys_msg('请至少选择一种关键字（中文或英文）');
		}
		
        $suppliers['new'] = array('keywords_mes'   => $keywords_str,
							'keywords_en_mes'   => $keywords_en_str,
							'cid'   => $k_id_str
                           );

        /* 取得供货商信息 */
        $sql = "SELECT * FROM " . $ecs->table('yskeywords') . " WHERE id = '" . $suppliers['id'] . "'";
        $suppliers['old'] = $db->getRow($sql);
        if (empty($suppliers['old']['id']))
        {
           // sys_msg('name does not exist');
        }

      

        /* 保存供货商信息 */
        $db->autoExecute($ecs->table('yskeywords'), $suppliers['new'], 'UPDATE', " id = '" . $suppliers['id'] . "'");

        /* 记日志 */
        admin_log($suppliers['old']['keywords_mes'], 'edit', 'yskeywords');
		admin_log($suppliers['new']['keywords_mes'], 'edit', 'yskeywords');
        /* 清除缓存 */
        clear_cache_files();

        /* 提示信息 */
        $links[] = array('href' => 'keywords_list_goods.php?act=list', 'text' => '返回列表');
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
        $sql = "SELECT COUNT(*) FROM " . $GLOBALS['ecs']->table('yskeywords') . $where;
        $filter['record_count']   = $GLOBALS['db']->getOne($sql);
        $filter['page_count']     = $filter['record_count'] > 0 ? ceil($filter['record_count'] / $filter['page_size']) : 1;

        /* 查询 */
        $sql = "SELECT *
                FROM " . $GLOBALS['ecs']->table("yskeywords") . "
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
	$sql = " select cat_name from ". $GLOBALS['ecs']->table("category") ." where cat_id in(".$value['cid'].") ";
	$type_mes = $GLOBALS['db']->getAll($sql);
	
	$c_mes = '';
	foreach($type_mes as $k=>$v)
	{
		$c_mes = $c_mes.$v['cat_name'].",";
	}
	$newStr = substr($c_mes, 0, -1);
	$row[$key]['cid'] = $newStr ;
}
    $arr = array('result' => $row, 'filter' => $filter, 'page_count' => $filter['page_count'], 'record_count' => $filter['record_count']);

    return $arr;
}
?>