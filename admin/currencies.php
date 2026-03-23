<?php

/**
 * ECSHOP ���ҹ������ roc 20110125
 * ============================================================================
 * ��Ȩ���� 2005-2010 �Ϻ���������Ƽ����޹�˾������������Ȩ��
 * ��վ��ַ: http://www.ecshop.com��
 * ----------------------------------------------------------------------------
 * �ⲻ��һ�������������ֻ���ڲ�������ҵĿ�ĵ�ǰ���¶Գ����������޸ĺ�
 * ʹ�ã�������Գ���������κ���ʽ�κ�Ŀ�ĵ��ٷ�����
 * ============================================================================
 * $Author: testyang $
 * $Id: reg_fields.php 15013 2008-10-23 09:31:42Z testyang $
*/

define('IN_ECS', true);

require(dirname(__FILE__) . '/includes/init.php');

include_once(ROOT_PATH . 'includes/cls_image.php');  //�ϴ����ұ�ʶͼ roc 20110126
$image = new cls_image($_CFG['bgcolor']);            //�ϴ����ұ�ʶͼ roc 20110126

$exc = new exchange($ecs->table("currencies"), $db, 'currencies_id', 'title');

/*------------------------------------------------------ */
//-- ���ҹ������б�
/*------------------------------------------------------ */

if ($_REQUEST['act'] == 'list')
{
    $smarty->assign('ur_here',      $_LANG['04_currency_list']);
    $smarty->assign('action_link',  array('text' => $_LANG['add_currency'], 'href'=>'currencies.php?act=add'));
    $smarty->assign('full_page',    1);

    $currencies = array();
    $currencies = $db->getAll("SELECT * FROM " . $ecs->table('currencies') . " WHERE area_exchange_rate_id=0 ORDER BY currencies_id");

    $smarty->assign('currencies_list',   $currencies);
    assign_query_info();
    $smarty->display('currencies_list.htm');
}


/*------------------------------------------------------ */
//-- ��ҳ������
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'query')
{
    $currencies = array();
    $currencies = $db->getAll("SELECT * FROM " .$ecs->table('currencies') . "ORDER BY currencies_id");

    $smarty->assign('currencies_list',   $currencies);
    make_json_result($smarty->fetch('currencies_list.htm'));
}

/*------------------------------------------------------ */
//-- ��ӻ��ұ�����
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'add')
{
    /* ���Ȩ�� ʹ�ö��������Ȩ��*/
    admin_priv('order_view');

    $form_action = 'insert';
	date_default_timezone_set("Asia/Shanghai"); //ת�����й�ʱ��

    $smarty->assign('ur_here',     $_LANG['add_currency']);
    $smarty->assign('action_link', array('text' => $_LANG['currency_list'], 'href'=>'currencies.php?act=list'));
    $smarty->assign('form_action', $form_action);

    assign_query_info();
    $smarty->display('currencies_info.htm');
}

/*------------------------------------------------------ */
//-- ���ӻ������ݿ�
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'insert')
{
    /* ���Ȩ�� ʹ�ö��������Ȩ��*/
    admin_priv('order_view');

    /* ����Ƿ��������Ļ��ҹ����� */
    if (!$exc->is_only('title', trim($_POST['title'])))
    {
        sys_msg(sprintf($_LANG['currency_name_exist'], trim($_POST['title'])), 1);
    }
	
	/*����ͼƬ*/
    $img_name = basename($image->upload_image($_FILES['code_img'],'codeimg'));  //�ϴ����ұ�ʶͼ roc 20110126
	//$cat['logo_url']     = !empty($_POST['logo_url'])  ? sanitize_url( $_POST['logo_url'] ) : '';  //�ϴ����ұ�ʶͼ roc 20110126

    if($_POST['default_currency'] == 1)//�������ӵ���Ĭ�ϱ��� ���޸�������ֵ�Ĭ��ֵ
	{
		$sql = "UPDATE " .$ecs->table('currencies') . " SET  `default_currency` = 0 ";
		$db->query($sql);
	}
		
	$sql = "INSERT INTO " .$ecs->table('currencies') ."( ".
                "title, code, default_currency, code_img, symbol_left, symbol_right, rate, last_updated,area_exchange_rate_id".
            ") VALUES (".
                "'$_POST[title]', '$_POST[code]', '$_POST[default_currency]', '$img_name', '$_POST[symbol_left]', '$_POST[symbol_right]', '$_POST[rate]', '$_POST[last_updated]',0)";
    $db->query($sql);

     /*����Ա��־ */
    admin_log(trim($_POST['title']), 'add', 'currencies');
    clear_cache_files();

    $lnk[] = array('text' => $_LANG['back_list'],    'href'=>'currencies.php?act=list');
    $lnk[] = array('text' => $_LANG['add_continue'], 'href'=>'currencies.php?act=add');
    sys_msg($_LANG['add_currency_success'], 0, $lnk);

}

/*------------------------------------------------------ */
//-- �༭���ҹ�����
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'edit')
{
    /* ���Ȩ�� ʹ�ö��������Ȩ��*/
    admin_priv('order_view');

    $form_action = 'update';
	date_default_timezone_set("Asia/Shanghai"); //ת�����й�ʱ��

    $currencies = $db->GetRow("SELECT * FROM " .$ecs->table('currencies') . " WHERE currencies_id='$_REQUEST[currencies_id]'");

    $smarty->assign('currencies_list',  $currencies);
    $smarty->assign('ur_here',     $_LANG['currency_edit']);
    $smarty->assign('action_link', array('text' => $_LANG['currency_list'], 'href'=>'currencies.php?act=list'));
    $smarty->assign('form_action', $form_action);

    assign_query_info();
    $smarty->display('currencies_info.htm');
}

/*------------------------------------------------------ */
//-- ���»��ҹ�����
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'update')
{
    /* ���Ȩ�� ʹ�ö��������Ȩ��*/
    admin_priv('order_view');

	/*����ͼƬ*/
    $img_name = basename($image->upload_image($_FILES['code_img'],'codeimg'));  //�ϴ����ұ�ʶͼ roc 20110126
	//$cat['logo_url']     = !empty($_POST['logo_url'])  ? sanitize_url( $_POST['logo_url'] ) : '';  //�ϴ����ұ�ʶͼ roc 20110126

	/* ����Ƿ��������Ļ��ҹ����� */
    if ($_POST['title'] != $_POST['old_currencies_name'] && !$exc->is_only('title', trim($_POST['title'])))
    {
        sys_msg(sprintf($_LANG['currency_name_exist'], trim($_POST['title'])), 1);
    }
	
    if($_POST['default_currency'] == 1)//����޸���Ĭ�ϱ��� �����޸�������ֵ�Ĭ��ֵ
	{
		$sql = "UPDATE " .$ecs->table('currencies') . " SET  `default_currency` = 0 ";
		$db->query($sql);
	}
    if (!empty($img_name))//ͼƬ�ļ���Ϊ�����޸�code_img �����޸�
    {
		@unlink(ROOT_PATH . DATA_DIR . '/codeimg/' .$_POST['old_code_img']);//�����ϴ�ʱɾ��ԭ����ͼƬ�ļ�
		
		$sql = "UPDATE " .$ecs->table('currencies') . " SET `title` = '$_POST[title]', `code` = '$_POST[code]', `default_currency` = '$_POST[default_currency]', `code_img` = '$img_name', `symbol_left` = '$_POST[symbol_left]', `symbol_right` = '$_POST[symbol_right]', `rate` = '$_POST[rate]', `last_updated` = '$_POST[last_updated]' WHERE `currencies_id` = '$_POST[currencies_id]'";
	}else
	{
		$sql = "UPDATE " .$ecs->table('currencies') . " SET `title` = '$_POST[title]', `code` = '$_POST[code]', `default_currency` = '$_POST[default_currency]', `symbol_left` = '$_POST[symbol_left]', `symbol_right` = '$_POST[symbol_right]', `rate` = '$_POST[rate]', `last_updated` = '$_POST[last_updated]' WHERE `currencies_id` = '$_POST[currencies_id]'";
	}
	$db->query($sql);

    /* ����Ա��־ */
    admin_log(trim($_POST['title']), 'edit', 'currencies');
    clear_cache_files();

    $lnk[] = array('text' => $_LANG['back_list'],    'href'=>'currencies.php?act=list');
    sys_msg($_LANG['update_currency_success'], 0, $lnk);
}

/*------------------------------------------------------ */
//-- ɾ����ҹ�����
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'remove')
{
    /* ���Ȩ�� ʹ�ö��������Ȩ��*/
	check_authz_json('order_view');

    $currencies_id = intval($_GET['id']);
	
	/* ȡ�û���ͼƬ��ʶ */
	$code_img_name = $db->GetOne("SELECT code_img FROM " .$GLOBALS['ecs']->table('currencies') . " WHERE currencies_id = '" . $currencies_id . "'");
	@unlink(ROOT_PATH . DATA_DIR . '/codeimg/' .$code_img_name);//ɾ����ҹ�����Ϣ��ͬʱ ɾ��û���ͼƬ��ʶ
	
    if ($exc->drop($currencies_id))
    {
		
		/* ɾ����ҹ�����Ϣ�����Ӧ��Ϣ */
        $sql = "DELETE FROM " . $GLOBALS['ecs']->table('currencies') . " WHERE currencies_id = '" . $currencies_id . "'";
        @$GLOBALS['db']->query($sql);
		
        admin_log(addslashes($title), 'remove', 'currencies');
        clear_cache_files();
    }

    $url = 'currencies.php?act=query&' . str_replace('act=remove', '', $_SERVER['QUERY_STRING']);

    ecs_header("Location: $url\n");
    exit;

}
/*------------------------------------------------------ */
//-- ɾ��ͼƬ   (�ο���brand.php ��drop_logo) 
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'drop_logo')
{
  
    /* ���Ȩ�� ʹ�ö��������Ȩ��*/
	check_authz_json('order_view');

    $currencies_id = intval($_GET['currencies_id']);

    /* ȡ�û���ͼƬ��ʶ */
    $sql = "SELECT code_img FROM " .$ecs->table('currencies'). " WHERE currencies_id = '$currencies_id'";
    $code_img_name = $db->getOne($sql);

    if (!empty($code_img_name))
    {
        @unlink(ROOT_PATH . DATA_DIR . '/codeimg/' .$code_img_name);//ɾ��û���ͼƬ��ʶ
        $sql = "UPDATE " .$ecs->table('currencies'). " SET code_img = '' WHERE currencies_id = '$currencies_id'";
        $db->query($sql);
    }
    $link= array(array('text' => $_LANG['edit_continue'], 'href' => 'currencies.php?act=edit&currencies_id=' . $currencies_id), array('text' => $_LANG['back_list'], 'href' => 'currencies.php?act=list'));
    sys_msg($_LANG['delete_currency_success'], 0, $link);
}

/*
 *  �༭���ҹ��������
 */
elseif ($_REQUEST['act'] == 'edit_name')
{
    check_authz_json('currencies');
	
    $id = intval($_REQUEST['id']);
    $name = empty($_REQUEST['val']) ? '' : json_str_iconv(trim($_POST['val']));
    /* �������Ƿ��ظ� */
    if ($exc->is_only('title', $name, $id))
    {
        if ($exc->edit("title = '$name'", $id))
        {
            /* ����Ա��־ */
            admin_log($val, 'title', 'currencies');
            clear_cache_files();
            make_json_result(stripcslashes($name));
        }
        else
        {
            make_json_error($db->error());
        }
    }
    else
    {
        make_json_error(sprintf($_LANG['currency_name_exist'], htmlspecialchars($name)));
    }
}
/*
 *  �༭���ҹ��������
 */
elseif ($_REQUEST['act'] == 'edit_code')
{
    $id = intval($_REQUEST['id']);
    $val = empty($_REQUEST['val']) ? '' : json_str_iconv(trim($_REQUEST['val']));
    check_authz_json('currencies');
    if ($exc->is_only('code', $val, $id))
    {
        if ($exc->edit("code = '$val'", $id))
        {
            /* ����Ա��־ */
            admin_log($val, 'code', 'currencies');
            clear_cache_files();
            make_json_result(stripcslashes($val));
        }
        else
        {
            make_json_error($db->error());
        }
    }
}
/*
 *  �༭���ҹ��������ֵ
 */
elseif ($_REQUEST['act'] == 'edit_rate')
{
    $id = intval($_REQUEST['id']);
    $val = isset($_REQUEST['val']) ? json_str_iconv(trim($_REQUEST['val'])) : '' ;
    check_authz_json('currencies');
    if (is_numeric($val))
    {
        if ($exc->edit("rate = '$val'", $id))
        {
            /* ����Ա��־ */
            admin_log($val, 'rate', 'currencies');
            clear_cache_files();
            make_json_result(stripcslashes($val));
        }
        else
        {
            make_json_error($db->error());
        }
    }
}

?>