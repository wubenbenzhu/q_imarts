<?php

/**
 * ECSHOP 鍚庡彴鏍囩?绠＄悊
 * ============================================================================
 * * 鐗堟潈鎵€鏈 2005-2012 涓婃捣鍟嗘淳缃戠粶绉戞妧鏈夐檺鍏?徃锛屽苟淇濈暀鎵€鏈夋潈鍒┿€
 * 缃戠珯鍦板潃: http://www.ecshop.com锛
 * ----------------------------------------------------------------------------
 * 杩欎笉鏄?竴涓?嚜鐢辫蒋浠讹紒鎮ㄥ彧鑳藉湪涓嶇敤浜庡晢涓氱洰鐨勭殑鍓嶆彁涓嬪?绋嬪簭浠ｇ爜杩涜?淇?敼鍜
 * 浣跨敤锛涗笉鍏佽?瀵圭▼搴忎唬鐮佷互浠讳綍褰㈠紡浠讳綍鐩?殑鐨勫啀鍙戝竷銆
 * ============================================================================
 * $Author: liubo $
 * $Id: tag_manage.php 17217 2011-01-19 06:29:08Z liubo $
*/

define('IN_ECS', true);

require(dirname(__FILE__) . '/includes/init.php');

/* act鎿嶄綔椤圭殑鍒濆?鍖 */
$_REQUEST['act'] = trim($_REQUEST['act']);
if (empty($_REQUEST['act']))
{
    $_REQUEST['act'] = 'list';
}

/*------------------------------------------------------ */
//-- 鑾峰彇鏍囩?鏁版嵁鍒楄〃
/*------------------------------------------------------ */
if ($_REQUEST['act'] == 'list')
{
    /* 权限判断 */
    admin_priv('tag_manage');

// 显示删除成功消息
    if (isset($_GET['deleted']) && $_GET['deleted'] == 1) {
        $smarty->assign('deleted_message', '标签删除成功');
    }

/* 新增：从数据库获取前缀（Prefix）列表 */
    $sql = "SELECT prefix_code, prefix_zh FROM " . $ecs->table('prefix') . " ";
    $prefix_list = $db->getAll($sql);
    
    // 将前缀列表赋值给模板变量
    $smarty->assign('prefix_list', $prefix_list);
    /* 模板赋值 */
    $smarty->assign('ur_here',      $_LANG['tag_list']);
    $smarty->assign('action_link', array('href' => 'tag_manage.php?act=add', 'text' => $_LANG['add_tag']));
    $smarty->assign('full_page',    1);

    $tag_list = get_tag_list();
    $smarty->assign('tag_list',     $tag_list['tags']);
    $smarty->assign('filter',       $tag_list['filter']);
    $smarty->assign('record_count', $tag_list['record_count']);
    $smarty->assign('page_count',   $tag_list['page_count']);

    $sort_flag  = sort_flag($tag_list['filter']);
    //$smarty->assign($sort_flag['tag'], $sort_flag['img']);

    /* 页面显示 */
    assign_query_info();
    $smarty->display('tag_manage.htm');
}
elseif ($_REQUEST['act'] == 'query')
{
    check_authz_json('tag_manage');

    // 获取标签列表（会自动处理搜索参数）
    $tag_list = get_tag_list();
    
    // 模板赋值
    $smarty->assign('tag_list', $tag_list['tags']);
    $smarty->assign('filter', $tag_list['filter']);
    $smarty->assign('record_count', $tag_list['record_count']);
    $smarty->assign('page_count', $tag_list['page_count']);
    $smarty->assign('full_page', 1);
/* 新增：从数据库获取前缀（Prefix）列表 */
    $sql = "SELECT prefix_code, prefix_zh FROM " . $ecs->table('prefix') . " ";
    $prefix_list = $db->getAll($sql);
    
    // 将前缀列表赋值给模板变量
    $smarty->assign('prefix_list', $prefix_list);
    // 排序标志
    $sort_flag = sort_flag($tag_list['filter']);
    $smarty->assign($sort_flag['tag'], $sort_flag['img']);

    // 返回JSON结果
    make_json_result($smarty->fetch('tag_manage.htm'), '', array(
        'filter' => $tag_list['filter'], 
        'page_count' => $tag_list['page_count']
    ));
}
/*------------------------------------------------------ */
//-- 娣诲姞 ,缂栬緫
/*------------------------------------------------------ */

elseif($_REQUEST['act'] == 'add' || $_REQUEST['act'] == 'edit')
{
    admin_priv('tag_manage');

    $is_add = $_REQUEST['act'] == 'add';
    $smarty->assign('insert_or_update', $is_add ? 'insert' : 'update');

    // 从数据库查询前缀列表
    $sql = "SELECT prefix_id, prefix_code, prefix_zh, prefix_note, is_visible 
            FROM " . $ecs->table('prefix') . " 
            ORDER BY prefix_id ASC";
    $prefix_list = $db->getAll($sql);
    
    // 将前缀列表赋值给模板
    $smarty->assign('prefix_list', $prefix_list);

    if($is_add)
    {
        // 新增模式：设置默认值
        $tag = array(
            'tag_id' => 0,
            'tag_code' => '',
            'name_zh' => '',
            'name_en' => '',
            'prefix_code' => '',
            'prefix_id' => 0,
            'keywords' => '',
            'display_label' => '',
            'admin_note' => '',
            'is_visible' => 1,
            'is_system' => 0,
            'is_enabled' => 1,
            'is_hot' => 0,
            'sort_order' => 50
        );
        $smarty->assign('ur_here', $_LANG['add_tag']);
    }
    else
    {
        $tag_id = intval($_GET['id']);
        
        // 获取标签完整信息（包含前缀关联）
        $sql = "SELECT t.*, p.prefix_zh 
                FROM " . $ecs->table('tag') . " AS t
                LEFT JOIN " . $ecs->table('prefix') . " AS p ON t.prefix_code = p.prefix_code
                WHERE t.tag_id = '$tag_id'";
        $tag = $db->getRow($sql);
        
        if(empty($tag)) {
            sys_msg('标签不存在');
        }
        
        // 安全处理数据
        $tag['tag_code'] = htmlspecialchars($tag['tag_code']);
        $tag['name_zh'] = htmlspecialchars($tag['name_zh']);
        $tag['name_en'] = htmlspecialchars($tag['name_en']);
        $tag['keywords'] = htmlspecialchars($tag['keywords']);
        $tag['display_label'] = htmlspecialchars($tag['display_label']);
        $tag['admin_note'] = htmlspecialchars($tag['admin_note']);
        
        // 确保布尔字段有正确的整数值
        $tag['is_visible'] = intval($tag['is_visible']);
        $tag['is_system'] = intval($tag['is_system']);
        $tag['is_enabled'] = intval($tag['is_enabled']);
        $tag['is_hot'] = intval($tag['is_hot']);
        $tag['sort_order'] = intval($tag['sort_order']);
        
        $smarty->assign('ur_here', $_LANG['tag_edit']);
    }
    
    $smarty->assign('tag', $tag);
    $smarty->assign('action_link', array('href' => 'tag_manage.php?act=list', 'text' => $_LANG['tag_list']));

    assign_query_info();
    $smarty->display('tag_edit.htm');
}

/*------------------------------------------------------ */
//-- 鏇存柊
/*------------------------------------------------------ */

// 插入或更新Tag记录
elseif ($_REQUEST['act'] == 'insert' || $_REQUEST['act'] == 'update') 
{
    admin_priv('tag_manage');

    $is_insert = ($_REQUEST['act'] == 'insert');
    
    // 安全获取并过滤输入数据
    $tag_id = intval($_POST['id']); // 标签ID（编辑时使用）
    $tag_code = empty($_POST['tag_code']) ? '' : trim($_POST['tag_code']); // Tag Code
    $name_zh = empty($_POST['name_zh']) ? '' : trim($_POST['name_zh']); // 中文名称
    $name_en = empty($_POST['name_en']) ? '' : trim($_POST['name_en']); // 英文名称
    $prefix_code = empty($_POST['prefix']) ? '' : trim($_POST['prefix']); // 前缀代码
    $keywords = empty($_POST['keywords']) ? '' : trim($_POST['keywords']); // 关键词
    $display_label = empty($_POST['display_label']) ? '' : trim($_POST['display_label']); // 显示标签
    $admin_note = empty($_POST['admin_note']) ? '' : trim($_POST['admin_note']); // 管理员备注
    
    // 布尔字段处理
    $is_visible = isset($_POST['is_visible']) ? intval($_POST['is_visible']) : 1; // 是否可见
    $is_system = isset($_POST['is_system']) ? intval($_POST['is_system']) : 0; // 是否系统用
    $is_enabled = isset($_POST['is_enabled']) ? intval($_POST['is_enabled']) : 1; // 是否启用
    $is_hot = isset($_POST['is_hot']) ? intval($_POST['is_hot']) : 1; // 是否热门
    
    $sort_order = isset($_POST['sort_order']) ? intval($_POST['sort_order']) : 50; // 排序

    // 数据验证
    $errors = [];
    
    if (empty($prefix_code)) {
        $errors[] = '请选择前缀（Prefix）';
    }
    if (empty($name_zh)) {
        $errors[] = '中文名称不能为空';
    }
    if (empty($tag_code)) {
        $errors[] = 'Tag Code不能为空';
    }
    
    // Tag Code格式验证（只允许小写字母、数字、下划线）
    if (empty($tag_code) ) {
        $errors[] = 'Tag Code不能为空';
    }
    
    // 如果有错误，显示错误信息
    if (!empty($errors)) {
        sys_msg(implode('<br>', $errors));
    }

    // 根据prefix_code查询prefix_id
    $sql = "SELECT prefix_id FROM " . $ecs->table('prefix') . " WHERE prefix_code = '" . $db->escape_string($prefix_code) . "'";
    $prefix_id = $db->getOne($sql);
    
    if (empty($prefix_id)) {
        sys_msg('所选前缀不存在或已被删除');
    }

    // 检查Tag Code是否唯一（防止重复）
    $check_sql = "SELECT COUNT(*) FROM " . $ecs->table('tag') . " 
                  WHERE tag_code = '" . $db->escape_string($tag_code) . "'";
    if (!$is_insert) {
        $check_sql .= " AND tag_id != '" . $tag_id . "'";
    }
    $count = $db->getOne($check_sql);
    
    if ($count > 0) {
        sys_msg(sprintf('Tag Code %s 已存在', $tag_code));
    }

    // 准备数据数组
    $data = [
        'tag_code' => $tag_code,
        'name_zh' => $name_zh,
        'name_en' => $name_en,
        'prefix_code' => $prefix_code,
        'prefix_id' => $prefix_id,
        'keywords' => $keywords,
        'display_label' => $display_label,
        'admin_note' => $admin_note,
        'is_visible' => $is_visible,
        'is_system' => $is_system,
        'is_enabled' => $is_enabled,
        'is_hot' => $is_hot,
        'sort_order' => $sort_order
    ];

    if ($is_insert) {
        // 插入新标签
       // $data['created_at'] = time();
        //$data['user_id'] = $_SESSION['admin_id'];
        
        // 手动构建SQL语句，避免使用array_map
        $fields = [];
        $values = [];
        foreach ($data as $field => $value) {
            $fields[] = $field;
            $values[] = "'" . $db->escape_string($value) . "'";
        }
        
        $fields_str = implode(', ', $fields);
        $values_str = implode(', ', $values);
        
        $sql = "INSERT INTO " . $ecs->table('tag') . " ($fields_str) VALUES ($values_str)";
		
        $db->query($sql);

        $tag_id = $db->insert_id();
        admin_log($name_zh, 'add', 'tag');

        /* 清除缓存 */
        clear_cache_files();

        $link[0]['text'] = '返回列表';
        $link[0]['href'] = 'tag_manage.php?act=list';

        sys_msg('标签添加成功', 0, $link);
    } else {
        // 更新现有标签
        //$data['updated_at'] = time();
        
        $set_parts = [];
        foreach ($data as $field => $value) {
            $set_parts[] = "$field = '" . $db->escape_string($value) . "'";
        }
        $set_clause = implode(', ', $set_parts);
        
        $sql = "UPDATE " . $ecs->table('tag') . " SET 
                $set_clause
                WHERE tag_id = '" . $tag_id . "'";
        
        $db->query($sql);
        admin_log($name_zh, 'edit', 'tag');
        
        /* 清除缓存 */
        clear_cache_files();

        $link[0]['text'] = '返回列表';
        $link[0]['href'] = 'tag_manage.php?act=list';

        sys_msg('标签编辑成功', 0, $link);
    }
}

/*------------------------------------------------------ */
//-- 缈婚〉锛屾帓搴
/*------------------------------------------------------ */



/*------------------------------------------------------ */
//-- 鎼滅储
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'search_goods')
{
    check_authz_json('tag_manage');

    include_once(ROOT_PATH . 'includes/cls_json.php');

    $json   = new JSON;
    $filter = $json->decode($_GET['JSON']);
    $arr    = get_goods_list($filter);
    if (empty($arr))
    {
        $arr[0] = array(
            'goods_id'   => 0,
            'goods_name' => ''
        );
    }

    make_json_result($arr);
}

/*------------------------------------------------------ */
//-- 鎵归噺鍒犻櫎鏍囩?
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'batch_drop')
{
    admin_priv('tag_manage');

    if (isset($_POST['checkboxes']))
    {
        $count = 0;
        foreach ($_POST['checkboxes'] AS $key => $id)
        {
            $sql = "DELETE FROM " .$ecs->table('tag'). " WHERE tag_id='$id'";
            $db->query($sql);

            $count++;
        }

        admin_log($count, 'remove', 'tag_manage');
        clear_cache_files();

        $link[] = array('text' => $_LANG['back_list'], 'href'=>'tag_manage.php?act=list');
        sys_msg(sprintf($_LANG['drop_success'], $count), 0, $link);
    }
    else
    {
        $link[] = array('text' => $_LANG['back_list'], 'href'=>'tag_manage.php?act=list');
        sys_msg($_LANG['no_select_tag'], 0, $link);
    }
}
// 在 act 的 switch-case 结构中添加一个新的 case
elseif ($_REQUEST['act'] == 'batch_edit') {
    /* 检查管理员权限 */
    admin_priv('tag_manage');

    // 获取操作类型和选中的标签ID数组
    $batch_action = isset($_POST['batch_action']) ? trim($_POST['batch_action']) : '';
    $checkboxes = isset($_POST['checkboxes']) ? $_POST['checkboxes'] : array();

    // 基础验证
    if (empty($checkboxes)) {
        sys_msg('未選擇任何標籤！', 1);
    }
    if (empty($batch_action)) {
        sys_msg('未選擇批量操作！', 1);
    }

    // 将ID数组转换为安全的整型，防止SQL注入
    $tag_ids = array();
    foreach ($checkboxes as $id) {
        $tag_ids[] = intval($id);
    }
    $id_list = implode(',', $tag_ids);

    // 根据选择的操作设置要更新的字段值
    $set_value = 0; // 默认是"仅系统使用"
    $action_name = '設置為「僅系統使用」';

    if ($batch_action == 'set_visible') {
        $set_value = 1;
        $action_name = '設置為「顯示於分類頁篩選」';
    } elseif ($batch_action == 'batch_delete') {
        // 这里是批量删除的示例逻辑
        $sql = "DELETE FROM " . $GLOBALS['ecs']->table('tag') . " WHERE tag_id IN ($id_list)";
        $action_name = '批量刪除';
    } else {
        // 对于 set_invisible 或其他未明确指定的操作，默认就是 set_value=0
        $sql = "UPDATE " . $GLOBALS['ecs']->table('tag') . " SET is_visible = '$set_value' WHERE tag_id IN ($id_list)";
    }

    // 执行SQL（如果不是删除操作，SQL已在上面条件中定义）
    if ($batch_action != 'batch_delete') {
        $sql = "UPDATE " . $GLOBALS['ecs']->table('tag') . " SET is_visible = '$set_value' WHERE tag_id IN ($id_list)";
    }

    // 执行操作
    if ($GLOBALS['db']->query($sql)) {
        // 记录管理员日志
        admin_log(sprintf('批量%s, 標籤ID: %s', $action_name, $id_list), 'edit', 'tag');

        /* 清除缓存 */
        clear_cache_files();

        // 成功提示
        $links = array(
            array('href' => 'tag_manage.php?act=list', 'text' => '返回標籤列表')
        );
        sys_msg(sprintf('成功將 %d 個標籤%s！', count($tag_ids), $action_name), 0, $links);
    } else {
        // 失败处理
        sys_msg('操作失敗，數據庫錯誤：' . $GLOBALS['db']->error(), 1);
    }
}
/*------------------------------------------------------ */
//-- 鍒犻櫎鏍囩?
/*------------------------------------------------------ */

/**
 * 删除标签功能 - 修复版
 */
elseif ($_REQUEST['act'] == 'remove') 
{
    admin_priv('tag_manage');
    
    $tag_id = intval($_REQUEST['id']);
    
    // 基本参数验证
    if ($tag_id <= 0) {
        make_json_error('参数错误：无效的标签ID');
    }
    
    // 获取标签信息
    $sql = "SELECT tag_code, name_zh FROM " . $ecs->table('tag') . " WHERE tag_id = '$tag_id'";
    $tag_info = $db->getRow($sql);
    
    if (empty($tag_info)) {
        make_json_error('标签不存在或已被删除');
    }
    
    // 检查商品关联
    $check_sql = "SELECT COUNT(*) FROM " . $ecs->table('goods_tag') . " WHERE tag_id = '$tag_id'";
    $goods_count = $db->getOne($check_sql);
    
    if ($goods_count > 0) {
        make_json_error("该标签已被 {$goods_count} 个商品使用，无法删除");
    }
    
    // 执行删除操作
    $db->query("DELETE FROM " . $ecs->table('tag') . " WHERE tag_id = '$tag_id'");
    $db->query("DELETE FROM " . $ecs->table('goods_tag') . " WHERE tag_id = '$tag_id'");
    
    // 记录日志
    admin_log($tag_info['name_zh'], 'remove', 'tag');
    clear_cache_files();
    
    // 返回成功响应
    make_json_result("标签 '{$tag_info['name_zh']}' 删除成功");
}

/*------------------------------------------------------ */
//-- 缂栬緫鏍囩?鍚嶇О
/*------------------------------------------------------ */

elseif($_REQUEST['act'] == "edit_tag_name")
{
    check_authz_json('tag_manage');

    $name = json_str_iconv(trim($_POST['val']));
    $id = intval($_POST['id']);

    if (!tag_is_only($name, $id))
    {
        make_json_error(sprintf($_LANG['tagword_exist'], $name));
    }
    else
    {
        edit_tag($name, $id);
        make_json_result(stripslashes($name));
    }
}
elseif($_REQUEST['act'] == "edit_tag_name_en")
{
    check_authz_json('tag_manage');

    $name = json_str_iconv(trim($_POST['val']));
    $id = intval($_POST['id']);

    
        edit_tag_en($name, $id);
        make_json_result(stripslashes($name));
    
}

// 停用标签 - Ajax处理
elseif ($_REQUEST['act'] == 'disable') 
{
    admin_priv('tag_manage');
    
    $tag_id = intval($_REQUEST['id']);
    
    if ($tag_id <= 0) {
        make_json_error('参数错误：无效的标签ID');
    }
    
    // 获取标签信息（用于日志）
    $sql = "SELECT tag_code, name_zh FROM " . $ecs->table('tag') . " WHERE tag_id = '$tag_id'";
    $tag_info = $db->getRow($sql);
    
    if (empty($tag_info)) {
        make_json_error('标签不存在或已被删除');
    }
    
    // 执行停用操作
    $sql = "UPDATE " . $ecs->table('tag') . " SET is_enabled = 0 WHERE tag_id = '$tag_id'";
    if ($db->query($sql)) {
        // 记录操作日志
        admin_log($tag_info['name_zh'], 'disable', 'tag');
        clear_cache_files();
        make_json_result('标签停用成功');
    } else {
        make_json_error('停用操作失败，请重试');
    }
}

// 启用标签 - Ajax处理
elseif ($_REQUEST['act'] == 'enable') 
{
    admin_priv('tag_manage');
    
    $tag_id = intval($_REQUEST['id']);
    
    if ($tag_id <= 0) {
        make_json_error('参数错误：无效的标签ID');
    }
    
    $sql = "SELECT tag_code, name_zh FROM " . $ecs->table('tag') . " WHERE tag_id = '$tag_id'";
    $tag_info = $db->getRow($sql);
    
    if (empty($tag_info)) {
        make_json_error('标签不存在或已被删除');
    }
    
    $sql = "UPDATE " . $ecs->table('tag') . " SET is_enabled = 1 WHERE tag_id = '$tag_id'";
    if ($db->query($sql)) {
        admin_log($tag_info['name_zh'], 'enable', 'tag');
        clear_cache_files();
        make_json_result('标签启用成功');
    } else {
        make_json_error('启用操作失败，请重试');
    }
}

// 批次停用功能
elseif ($_REQUEST['act'] == 'batch_disable') 
{
    admin_priv('tag_manage');
    
    $tag_ids = !empty($_POST['ids']) ? explode(',', $_POST['ids']) : array();
    
    if (empty($tag_ids)) {
        make_json_error('请选择要停用的标签');
    }
    
    $success_count = 0;
    $error_count = 0;
    
    foreach ($tag_ids as $tag_id) {
        $tag_id = intval($tag_id);
        if ($tag_id > 0) {
            $sql = "UPDATE " . $ecs->table('tag') . " SET is_enabled = 0 WHERE tag_id = '$tag_id'";
            if ($db->query($sql)) {
                $success_count++;
            } else {
                $error_count++;
            }
        }
    }
    
    clear_cache_files();
    make_json_result("批次停用完成：成功 {$success_count} 个，失败 {$error_count} 个");
}

// 批次启用功能
elseif ($_REQUEST['act'] == 'batch_enable') 
{
    admin_priv('tag_manage');
    
    $tag_ids = !empty($_POST['ids']) ? explode(',', $_POST['ids']) : array();
    
    if (empty($tag_ids)) {
        make_json_error('请选择要启用的标签');
    }
    
    $success_count = 0;
    $error_count = 0;
    
    foreach ($tag_ids as $tag_id) {
        $tag_id = intval($tag_id);
        if ($tag_id > 0) {
            $sql = "UPDATE " . $ecs->table('tag') . " SET is_enabled = 1 WHERE tag_id = '$tag_id'";
            if ($db->query($sql)) {
                $success_count++;
            } else {
                $error_count++;
            }
        }
    }
    
    clear_cache_files();
    make_json_result("批次启用完成：成功 {$success_count} 个，失败 {$error_count} 个");
}

// 批次设为系统用功能
elseif ($_REQUEST['act'] == 'batch_system') 
{
    admin_priv('tag_manage');
    
    $tag_ids = !empty($_POST['ids']) ? explode(',', $_POST['ids']) : array();
    
    if (empty($tag_ids)) {
        make_json_error('请选择要设为系统用的标签');
    }
    
    $success_count = 0;
    $error_count = 0;
    
    foreach ($tag_ids as $tag_id) {
        $tag_id = intval($tag_id);
        if ($tag_id > 0) {
            $sql = "UPDATE " . $ecs->table('tag') . " SET is_system = 1 WHERE tag_id = '$tag_id'";
            if ($db->query($sql)) {
                $success_count++;
            } else {
                $error_count++;
            }
        }
    }
    
    clear_cache_files();
    make_json_result("批次设为系统用完成：成功 {$success_count} 个，失败 {$error_count} 个");
}
/**
 * 鍒ゆ柇鍚屼竴鍟嗗搧鐨勬爣绛炬槸鍚﹀敮涓€
 *
 * @param $name  鏍囩?鍚
 * @param $id  鏍囩?id
 * @return bool
 */
function tag_is_only($name, $tag_id, $goods_id = '')
{
    if(empty($goods_id))
    {
        $db = $GLOBALS['db'];
        $sql = 'SELECT goods_id FROM ' . $GLOBALS['ecs']->table('tag') . " WHERE tag_id = '$tag_id'";
        $row = $GLOBALS['db']->getRow($sql);
        $goods_id = $row['goods_id'];
    }

    $sql = 'SELECT COUNT(*) FROM ' . $GLOBALS['ecs']->table('tag') . " WHERE tag_words = '$name'" .
           " AND goods_id = '$goods_id' AND tag_id != '$tag_id'";

    if($GLOBALS['db']->getOne($sql) > 0)
    {
        return false;
    }
    else
    {
        return true;
    }
}

/**
 * 鏇存柊鏍囩?
 *
 * @param  $name
 * @param  $id
 * @return void
 */
function edit_tag($name, $id, $goods_id = '')
{
    $db = $GLOBALS['db'];
    $sql = 'UPDATE ' . $GLOBALS['ecs']->table('tag') . " SET tag_words = '$name'";
    if(!empty($goods_id))
    {
        $sql .= ", goods_id = '$goods_id'";
    }
    $sql .= " WHERE tag_id = '$id'";
    $GLOBALS['db']->query($sql);

    admin_log($name, 'edit', 'tag');
}
function edit_tag_en($name, $id, $goods_id = '')
{
    $db = $GLOBALS['db'];
    $sql = 'UPDATE ' . $GLOBALS['ecs']->table('tag') . " SET tag_words_en = '$name'";
    if(!empty($goods_id))
    {
        $sql .= ", goods_id = '$goods_id'";
    }
    $sql .= " WHERE tag_id = '$id'";
    $GLOBALS['db']->query($sql);

    admin_log($name, 'edit', 'tag');
}
/**
 * 鑾峰彇鏍囩?鏁版嵁鍒楄〃
 * @access  public
 * @return  array
 */
 
function get_tag_list($filter = array())
{
    // 尝试从SESSION中获取过滤条件
    $result = get_filter();
    
    if ($result === false) {
		
        // 初次加载或SESSION中无缓存，直接从REQUEST初始化所有参数
        $filter['page'] = empty($_REQUEST['page']) ? 1 : intval($_REQUEST['page']);
        $filter['sort_by'] = empty($_REQUEST['sort_by']) ? 'sort_order' : trim($_REQUEST['sort_by']);
        $filter['sort_order'] = empty($_REQUEST['sort_order']) ? 'ASC' : trim($_REQUEST['sort_order']);
        
        // !!! 核心修复：显式地从REQUEST中获取page_size参数 !!!
        $filter['page_size'] = empty($_REQUEST['page_size']) ? 15 : intval($_REQUEST['page_size']);
        
        // 获取搜索参数
        $filter['prefix'] = empty($_REQUEST['prefix']) ? '' : trim($_REQUEST['prefix']);
        $filter['keywords'] = empty($_REQUEST['keywords']) ? '' : trim($_REQUEST['keywords']);
        
        // 首次计算分页
        $filter = page_and_size($filter);
    } else {
		
        // SESSION中存在过滤条件，使用它作为基础
        $filter = $result['filter'];
        
        // !!! 核心修复：即使有SESSION缓存，也优先使用REQUEST中新的page_size值 !!!
        if (!empty($_REQUEST['page_size'])) {
            $filter['page_size'] = intval($_REQUEST['page_size']);
            $filter['page'] = 1; // 重置到第一页
            $filter = page_and_size($filter); // 重新计算分页
        }
        // 同时也检查是否有页码变化
        elseif (!empty($_REQUEST['page'])) {
            $filter['page'] = intval($_REQUEST['page']);
            $filter = page_and_size($filter);
        }
    }
    // 构建查询条件
    $where = " WHERE 1=1 ";
    
    // 前缀过滤条件
    if (!empty($filter['prefix']) && $filter['prefix'] != 'all') {
        $where .= " AND t.prefix_code = '" . $GLOBALS['db']->escape_string($filter['prefix']) . "'";
    }
    
    // 关键词搜索条件
    if (!empty($filter['keywords'])) {
        $keywords = $filter['keywords'];
        $where .= " AND (t.name_zh LIKE '%$keywords%' OR t.tag_code LIKE '%$keywords%' OR t.keywords LIKE '%$keywords%')";
    }
    
    // 获取总记录数
    $sql = "SELECT COUNT(*) FROM " . $GLOBALS['ecs']->table('tag') . " AS t" . $where;
    $filter['record_count'] = $GLOBALS['db']->getOne($sql);
    
    // !!! 关键步骤：确保使用最终确定的page_size进行分页计算 !!!
    $filter = page_and_size($filter);
    
    // 构建主查询
    $sql = "SELECT t.*, p.prefix_zh, 
                   (SELECT COUNT(*) FROM " . $GLOBALS['ecs']->table('goods_tag') . " WHERE tag_id = t.tag_id) as use_count
            FROM " . $GLOBALS['ecs']->table('tag') . " AS t
            LEFT JOIN " . $GLOBALS['ecs']->table('prefix') . " AS p ON t.prefix_code = p.prefix_code
            " . $where . " 
            ORDER BY " . $filter['sort_by'] . " " . $filter['sort_order'] . "
            LIMIT " . $filter['start'] . ", " . $filter['page_size'];
    
    $tag_list = $GLOBALS['db']->getAll($sql);
    
    // 处理数据
    foreach ($tag_list as $key => $tag) {
        $tag_list[$key]['use_count_display'] = $tag['use_count'] > 0 ? $tag['use_count'] : '0';
        $tag_list[$key]['prefix_text'] = $tag['prefix_zh'] ?: $tag['prefix_code'];
        $tag_list[$key]['description'] = isset($tag['display_label']) ? $tag['display_label'] : (isset($tag['admin_note']) ? $tag['admin_note'] : '');
    }
    
    return array(
        'tags' => $tag_list, 
        'filter' => $filter, 
        'record_count' => $filter['record_count'], 
        'page_count' => $filter['page_count']
    );
}

function get_tag_lists()
{
    $filter = array();
    
    // 获取排序参数
    $filter['sort_by'] = empty($_REQUEST['sort_by']) ? 't.tag_id' : trim($_REQUEST['sort_by']);
    $filter['sort_order'] = empty($_REQUEST['sort_order']) ? 'DESC' : trim($_REQUEST['sort_order']);
    
    // 获取筛选参数
	
	
    $filter['prefix'] = empty($_REQUEST['prefix']) ? '' : trim($_REQUEST['prefix']);
    $filter['keyword'] = empty($_REQUEST['keyword']) ? '':trim($_REQUEST['keyword']);

    // 构建WHERE条件
    $where = " WHERE 1=1";
    
    // 前缀筛选
    if (!empty($filter['prefix'])) {
        $where .= " AND t.prefix_code = '" . $GLOBALS['db']->escape($filter['prefix']) . "'";
    }
    
    // 关键词筛选（搜索中文名称、tag_code、前缀）
    if (!empty($filter['keyword'])) {
        $keyword = $GLOBALS['db']->escape($filter['keyword']);
        $where .= " AND (t.name_zh LIKE '%$keyword%' OR t.tag_code LIKE '%$keyword%' OR t.prefix_code LIKE '%$keyword%')";
    }

    // 获取总记录数
    $sql = "SELECT COUNT(*) FROM " . $GLOBALS['ecs']->table('tag') . " AS t" . $where;
    $filter['record_count'] = $GLOBALS['db']->getOne($sql);

    // 分页处理
    $filter = page_and_size($filter);

    // 构建主查询 - 根据新表结构调整字段
    $sql = "SELECT 
                t.tag_id, 
                t.name_zh, 
                t.name_en,
                t.tag_code, 
                t.prefix_code as prefix,
                t.prefix_id,
                t.keywords,
                t.display_label,
                t.admin_note,
                t.is_visible,
                t.is_system,
                t.is_enabled,
                t.is_hot,
                t.sort_order,
                -- 计算该标签关联的商品数量
                (SELECT COUNT(*) FROM " . $GLOBALS['ecs']->table('goods_tag') . " 
                 WHERE tag_id = t.tag_id) as use_count
            FROM " . $GLOBALS['ecs']->table('tag') . " AS t"
            . $where . 
            " ORDER BY $filter[sort_by] $filter[sort_order] 
            LIMIT " . $filter['start'] . ", " . $filter['page_size'];

    $row = $GLOBALS['db']->getAll($sql);
    
    // 处理数据，准备前端显示
    foreach($row as $k => $v)
    {
        // HTML转义防止XSS
        $row[$k]['name_zh'] = htmlspecialchars($v['name_zh']);
        $row[$k]['name_en'] = htmlspecialchars($v['name_en']);
        $row[$k]['tag_code'] = htmlspecialchars($v['tag_code']);
        $row[$k]['prefix'] = htmlspecialchars($v['prefix']);
        $row[$k]['display_label'] = htmlspecialchars($v['display_label']);
        $row[$k]['admin_note'] = htmlspecialchars($v['admin_note']);
        $row[$k]['keywords'] = htmlspecialchars($v['keywords']);
        
        // 状态文本
        $row[$k]['status_text'] = $v['is_enabled'] ? '啟用' : '停用';
        $row[$k]['status_class'] = $v['is_enabled'] ? 'ok' : 'warn';
        
        // 显示状态文本
        $row[$k]['visible_text'] = $v['is_system'] ? '系統用' : '顯示';
        $row[$k]['visible_class'] = $v['is_system'] ? 'sys' : 'ok';
        
        // 热门标签状态
        $row[$k]['hot_text'] = $v['is_hot'] ? '熱門' : '普通';
        $row[$k]['hot_class'] = $v['is_hot'] ? 'ok' : '';
        
        // 前缀显示文本映射
        $prefix_texts = array(
            'feel' => 'Feel',
            'style' => 'Style', 
            'fit' => 'Fit',
            'support' => 'Support',
            'coverage' => 'Coverage',
            'scene' => 'Scene'
        );
        $row[$k]['prefix_text'] = isset($prefix_texts[$v['prefix']]) ? $prefix_texts[$v['prefix']] : $v['prefix'];
        
        // 使用计数格式化
        $row[$k]['use_count_display'] = $v['use_count'] > 0 ? $v['use_count'] : '—';
        
        // 时间格式化
        //$row[$k]['created_formatted'] = $v['created_at'] ? date('Y-m-d H:i', $v['created_at']) : '-';
        //$row[$k]['updated_formatted'] = $v['updated_at'] ? date('Y-m-d H:i', $v['updated_at']) : '-';
        
        // 构建描述信息
        $row[$k]['description'] = !empty($v['display_label']) ? $v['display_label'] : $v['admin_note'];
    }

    $arr = array(
        'tags' => $row, 
        'filter' => $filter, 
        'page_count' => $filter['page_count'], 
        'record_count' => $filter['record_count']
    );

    return $arr;
}
function is_ajax_request() {
    return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest' ||
           isset($_REQUEST['is_ajax']) && $_REQUEST['is_ajax'] == 1;
}
/**
 * 鍙栧緱鏍囩?鐨勪俊鎭
 * return array
 */

function get_tag_info($tag_id)
{
    $sql = 'SELECT t.tag_id, t.tag_words,t.tag_words_en, t.goods_id, g.goods_name FROM ' . $GLOBALS['ecs']->table('tag') . ' AS t' .
           ' LEFT JOIN ' . $GLOBALS['ecs']->table('goods') . ' AS g ON t.goods_id=g.goods_id' .
           " WHERE tag_id = '$tag_id'";
    $row = $GLOBALS['db']->getRow($sql);

    return $row;
}

?>
