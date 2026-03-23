<?php

/**
 * ECSHOP 支付响应页面
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: liubo $
 * $Id: respond.php 17217 2011-01-19 06:29:08Z liubo $
 */

define('IN_ECS', true);

require(dirname(__FILE__) . '/includes/init.php');
require(ROOT_PATH . 'includes/lib_payment.php');
require(ROOT_PATH . 'includes/lib_order.php');
/* 支付方式代码 */

$plugin_file = ROOT_PATH.'includes/modules/payment/twjl.php';

include_once($plugin_file);

$payment = new twjl();

if(isset($_REQUEST['type']) && $_REQUEST['type'] == 'success'){
    assign_template();
 $sql = "select pay_status from ".$ecs->table('order_info')." WHERE order_sn=".$_REQUEST['order_sn'];
    $pan = $db->getOne($sql);
    if($pan==2)
    {
    	$msg = '本次支付已經成功，我們將盡快為您發貨。';
    }else 
    {
    	$msg = '本次支付失敗，請及時和我們取得聯繫。';
    }
    $smarty->assign('message',    $msg);
    $smarty->display('respond.dwt');
}
else {
    if ($_REQUEST['code'] == 'twjl_pay') {

        $payment->sumbit_pay($_REQUEST['order_id']);

        exit;
    }


    /* 参数是否为空 */
    if ($_REQUEST['CustomField1'] == 'twjl') {

        $payment->respond_pay();

        exit;

    }
}
?>