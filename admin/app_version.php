<?php

/**
 * ECSHOP 管理员信息以及权限管理程序
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: liubo $
 * $Id: privilege.php 17217 2011-01-19 06:29:08Z liubo $
*/

define('IN_ECS', true);

require(dirname(__FILE__) . '/includes/init.php');
require_once(ROOT_PATH . 'includes/cls_image.php');
$allow_file_types = '|GIF|JPG|PNG|BMP|SWF|DOC|XLS|PPT|MID|WAV|ZIP|RAR|PDF|CHM|RM|TXT|APK|';

if($_REQUEST['act'] == 'list'){
    $sql = "select * from ".$GLOBALS['ecs']->table('app_version');
    $list = $GLOBALS['db']->getAll($sql);

    $smarty->assign('ur_here',     $_LANG['area_list']);
    $smarty->assign('full_page',   1);
    $smarty->assign('action_link',  array('text' => '添加新版本', 'href' => 'app_version.php?act=add'));

    foreach($list as $k=>$v){
        $list[$k]['add_data'] = local_date($GLOBALS['_CFG']['time_format'], $v['add_time']);
    }
    $smarty->assign('list', $list);
    $smarty->assign('act', $_REQUEST['act']);
    /* 显示页面 */
    assign_query_info();
    $smarty->display('app_version.htm');
}
elseif($_REQUEST['act'] == 'add'){
    $smarty->assign('act', $_REQUEST['act']);
    /* 显示页面 */
    assign_query_info();
    $smarty->display('app_version.htm');
}
elseif($_REQUEST['act'] == 'insert'){
    $version  = $_REQUEST['version'];
    if(empty($version)){
        sys_msg('版本号不能为空');
    }
    $file_url = '';
    if ((isset($_FILES['file']['error']) && $_FILES['file']['error'] == 0) || (!isset($_FILES['file']['error']) && isset($_FILES['file']['tmp_name']) && $_FILES['file']['tmp_name'] != 'none'))
    {
        // 检查文件格式
        if (!check_file_type($_FILES['file']['tmp_name'], $_FILES['file']['name'], $allow_file_types))
        {
            sys_msg($_LANG['invalid_file']);
        }


        if (!make_dir("../" . DATA_DIR . "/apk"))
        {
            /* 创建目录失败 */
            sys_msg('创建目录失败');
        }

        $p = new cls_image();

        $filename = $p->random_filename() . substr($_FILES['file']['name'], strpos($_FILES['file']['name'], '.'));
        $path     = ROOT_PATH. DATA_DIR . "/apk/" . $filename;

        if (move_upload_file($_FILES['file']['tmp_name'], $path))
        {
            $file_url = DATA_DIR . "/apk/" . $filename;
        }
    }

    if(empty($file_url)){
        sys_msg('上传文件不能为空');
    }
    $time = gmtime();

    $sql = "INSERT INTO ".$GLOBALS['ecs']->table('app_version')." (version,path_url,add_time) VALUES ('".$version."','".$file_url."','$time')";
    $GLOBALS['db']->query($sql);

    $link[0]['text'] = '返回列表';
    $link[0]['href'] = 'app_version.php?act=list';

    clear_cache_files(); // 清除相关的缓存文件

    sys_msg('版本添加成功',0, $link);
}
elseif ($_REQUEST['act'] == 'remove')
{
    $id = intval($_REQUEST['id']);

    $sql = "select * from ".$GLOBALS['ecs']->table('app_version')." where id = $id";
    $res = $GLOBALS['db']->getRow($sql);

    if(!empty($res['path_url'])){
        @unlink(ROOT_PATH. $res['path_url']);
    }

    $sql = "DELETE FROM " . $GLOBALS['ecs']->table('app_version') . " WHERE id = $id";
    $GLOBALS['db']->query($sql);

    $url = 'app_version.php?act=list';
    ecs_header("Location: $url\n");
    exit;
}
?>
