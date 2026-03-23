<?php
define('IN_ECS', true);
require(dirname(__FILE__) . '/includes/init.php');

// 检查管理员权限
admin_priv('goods_manage');

$act = isset($_REQUEST['act']) ? trim($_REQUEST['act']) : '';

if ($act == 'add_prefix') {
    add_prefix();
} else {
    // 默认返回错误响应
    make_json_response('', 0, '无效的操作');
}

/**
 * 添加前缀
 */
function add_prefix()
{
    // 安全获取并过滤输入数据
    $code = isset($_POST['code']) ? trim($_POST['code']) : '';
    $zh = isset($_POST['zh']) ? trim($_POST['zh']) : '';
	$eg = isset($_POST['eg']) ? trim($_POST['eg']) : '';
    $note = isset($_POST['note']) ? trim($_POST['note']) : '';
    $is_visible = isset($_POST['is_visible']) ? intval($_POST['is_visible']) : 1;
    
    // 验证数据完整性
    if (empty($code)) {
        make_json_response('', 0, '前缀代码不能为空');
        return;
    }
    
    // 验证代码格式（只允许小写字母）
    if (!preg_match('/^[a-z]+$/', $code)) {
        make_json_response('', 0, '前缀代码格式错误：只允许小写英文字母（a-z）');
        return;
    }
    
    // 验证中文名称
    if (empty($zh)) {
        make_json_response('', 0, '前缀中文名称不能为空');
        return;
    }
    
    
    
    // 检查是否已存在相同的前缀代码
    $sql = "SELECT COUNT(*) FROM " . $GLOBALS['ecs']->table('prefix') . " WHERE prefix_code = '$code'";
    $count = $GLOBALS['db']->getOne($sql);
    
    if ($count > 0) {
        make_json_response('', 0, '此前缀代码已存在：' . $code);
        return;
    }
    
    // 准备插入数据
    $data = array(
        'prefix_code' => $code,
        'prefix_zh' => $zh,
		'prefix_eg' => $eg,
        'prefix_note' => $note,
        'is_visible' => $is_visible,
        'add_time' => time(),
        'admin_id' => $_SESSION['admin_id']
    );
    
    // 插入数据库
    $result = $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('prefix'), $data, 'INSERT');
    
    if ($result && $GLOBALS['db']->insert_id()) {
        // 添加成功，返回新前缀的完整信息
        $new_id = $GLOBALS['db']->insert_id();
        $sql = "SELECT * FROM " . $GLOBALS['ecs']->table('prefix') . " WHERE prefix_id = '$new_id'";
        $new_prefix = $GLOBALS['db']->getRow($sql);
        
        make_json_response($new_prefix, 1, '前缀添加成功');
    } else {
        // 记录错误日志
        error_log("添加前缀失败: " . $GLOBALS['db']->error());
        make_json_response('', 0, '添加失败，请重试。错误：' . $GLOBALS['db']->error());
    }
}

/**
 * 返回JSON格式结果（避免重复定义）
 */
if (!function_exists('make_json_response')) {
    function make_json_response($content, $success = 1, $message = '')
    {
        header('Content-Type: application/json; charset=utf-8');
        
        $response = array(
            'success' => $success,
            'message' => $message,
            'content' => $content,
            'timestamp' => time()
        );
        
        echo json_encode($response);
        exit;
    }
}

/**
 * 备用函数名，防止冲突
 */
if (!function_exists('make_prefix_json_result')) {
    function make_prefix_json_result($content, $success = 1, $message = '')
    {
        make_json_response($content, $success, $message);
    }
}

// 添加错误处理
register_shutdown_function('handle_shutdown');

function handle_shutdown()
{
    $error = error_get_last();
    if ($error && ($error['type'] & (E_ERROR | E_PARSE | E_CORE_ERROR | E_COMPILE_ERROR))) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(array(
            'success' => 0,
            'message' => '服务器内部错误',
            'content' => '',
            'timestamp' => time()
        ));
    }
}

?>