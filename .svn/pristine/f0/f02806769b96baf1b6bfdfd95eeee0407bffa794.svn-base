<?php

/**
 * ECSHOP 贝宝插件
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: liubo $
 * $Id: paypal.php 17217 2011-01-19 06:29:08Z liubo $
 */

if (!defined('IN_ECS'))
{
    die('Hacking attempt');
}

$payment_lang = ROOT_PATH . 'languages/' .$GLOBALS['_CFG']['lang']. '/payment/paypal.php';

if (file_exists($payment_lang))
{
    global $_LANG;

    include_once($payment_lang);
}

/* 模块的基本信息 */
if (isset($set_modules) && $set_modules == TRUE)
{
    $i = isset($modules) ? count($modules) : 0;

    /* 代码 */
    $modules[$i]['code']    = basename(__FILE__, '.php');

    /* 描述对应的语言项 */
    $modules[$i]['desc']    = 'paypal_desc';

    /* 是否支持货到付款 */
    $modules[$i]['is_cod']  = '0';

    /* 是否支持在线支付 */
    $modules[$i]['is_online']  = '1';

    /* 作者 */
    $modules[$i]['author']  = 'ECSHOP TEAM';

    /* 网址 */
    $modules[$i]['website'] = 'http://www.paypal.com';

    /* 版本号 */
    $modules[$i]['version'] = '1.0.0';

    /* 配置信息 */
    $modules[$i]['config'] = array(
        array('name' => 'paypal_account', 'type' => 'text', 'value' => ''),
        array('name' => 'paypal_currency', 'type' => 'select', 'value' => 'USD')
    );

    return;
}

/**
 * 类
 */
class paypal
{
    /**
     * 构造函数
     *
     * @access  public
     * @param
     *
     * @return void
     */

    function __construct()
    {
        $this->paypal();
    }

    function paypal()
    {
    }

    /**
     * 生成支付代码
     * @param   array   $order  订单信息
     * @param   array   $payment    支付方式信息
     */
    function get_code($order, $payment)
    {
        $data_order_id      = $order['log_id'];
        $data_amount        = $order['order_amount'];
        $data_return_url    = return_url(basename(__FILE__, '.php'));
        $data_pay_account   = $payment['paypal_account'];
        $currency_code      = $payment['paypal_currency'];
        $data_notify_url    = return_url(basename(__FILE__, '.php'));
        $cancel_return      = $GLOBALS['ecs']->url();

        $def_url  = '<br /><form style="text-align:center;" action="https://www.paypal.com/cgi-bin/webscr" method="post" target="_blank">' .   // 不能省略
            "<input type='hidden' name='cmd' value='_xclick'>" .                             // 不能省略
            "<input type='hidden' name='business' value='$data_pay_account'>" .                 // 贝宝帐号
            "<input type='hidden' name='item_name' value='$order[order_sn]'>" .                 // payment for
            "<input type='hidden' name='amount' value='$data_amount'>" .                        // 订单金额
            "<input type='hidden' name='currency_code' value='$currency_code'>" .            // 货币
            "<input type='hidden' name='return' value='$data_return_url'>" .                    // 付款后页面
            "<input type='hidden' name='invoice' value='$data_order_id'>" .                      // 订单号
            "<input type='hidden' name='charset' value='utf-8'>" .                              // 字符集
            "<input type='hidden' name='no_shipping' value='1'>" .                              // 不要求客户提供收货地址
            "<input type='hidden' name='no_note' value=''>" .                                  // 付款说明
            "<input type='hidden' name='notify_url' value='$data_notify_url'>" .
            "<input type='hidden' name='rm' value='2'>" .
            "<input type='hidden' name='cancel_return' value='$cancel_return'>" .
            "<input type='submit' value='" . $GLOBALS['_LANG']['paypal_button'] . "'>" .                      // 按钮
            "</form><br />";

        return $def_url;
    }

    /**
     * 响应操作
     */
    function respond()
    {
        $payment        = get_payment('paypal');
        $merchant_id    = $payment['paypal_account'];               ///获取商户编号
        
		$post_url = "https://www.paypal.com/cgi-bin/webscr";
        // read the post from PayPal system and add 'cmd'
		$result = fsockPost($post_url, $_POST);
        // assign posted variables to local variables
        $item_name = !empty($_POST['item_name']) ? $_POST['item_name'] : '';
        $item_number = !empty($_POST['item_number']) ? $_POST['item_number'] : '';
        $payment_status = !empty($_POST['payment_status']) ? $_POST['payment_status'] : '';
        $payment_amount = !empty($_POST['mc_gross']) ? $_POST['mc_gross'] : '';
        $payment_currency = !empty($_POST['mc_currency']) ? $_POST['mc_currency'] : '';
        $txn_id = !empty($_POST['txn_id']) ? $_POST['txn_id'] : '';
        $receiver_email = !empty($_POST['receiver_email']) ? $_POST['receiver_email'] : '';
        $payer_email = !empty($_POST['payer_email']) ? $_POST['payer_email'] : '';
        $order_sn = !empty($_POST['invoice']) ? $_POST['invoice'] : '';
        $memo = !empty($_POST['memo']) ? $_POST['memo'] : '';
        $action_note = $txn_id . '（' . $GLOBALS['_LANG']['paypal_txn_id'] . '）' . $memo;
		if(!empty($_POST['invoice']))
		{
        	$_SESSION['order_payid'] = $order_sn;
		}
		
       if(preg_match("/VERIFIED/", $result)) {
      
       	
       	
        	//order_paid($order_sn, PS_PAYED, $action_note);
        	if ($payment_status != 'Completed' && $payment_status != 'Pending')
             {
                

                return false;
             }
        	if ($receiver_email != $merchant_id)
             {
                

                return false;
             }
        	$sql = "SELECT order_amount FROM " . $GLOBALS['ecs']->table('pay_log') . " WHERE log_id = '$order_sn'";
            if ($GLOBALS['db']->getOne($sql) != $payment_amount)
             {
                

                return false;
             }
            if ($payment['paypal_currency'] != $payment_currency)
              {
                 

                 return false;
              }
              order_paid($order_sn, PS_PAYED, $action_note);
              
        
              return true;
        }else{
        	if(!empty($_SESSION['order_payid']))
        	{
        	$sqlsn = $GLOBALS['db']->getOne("SELECT order_id FROM " . $GLOBALS['ecs']->table('pay_log') . " WHERE log_id = '".$_SESSION['order_payid']."'");
        	
        	$sql = "SELECT pay_status FROM " . $GLOBALS['ecs']->table('order_info') . " WHERE order_id = '".$sqlsn."'";
        	if ($GLOBALS['db']->getOne($sql) ==2 )
        	{
        		return true;
        	}
        	}
        	
        	//fclose();

            return false;
        }
    }
}

function fsockPost($url,$data) {
	//Parse url
	//file_put_contents("C:/text.log",var_dump(Session::Get('sid')));
	$web=parse_url($url);
	//build post string
	$postdata ="";
	foreach($data as $i=>$v) {
		$postdata.= $i . "=" . urlencode($v) . "&";
	}
	$postdata.="cmd=_notify-validate";
	//Set the port number
	if($web['scheme'] == "https") {
		$web['port']="443";
		$ssl="ssl://";
	} else {
		$web['port']="80";
	}
	//Create paypal connection
	$fp = fsockopen($ssl.$web['host'],$web['port'],$errnum,$errstr,30);
	//Error checking
	if(!$fp) { 
		fclose($fp);
		return false;
	}
	//Post Data
	else {
		fputs($fp, "POST {$web['path']} HTTP/1.1\r\n");
		fputs($fp, "Host: {$web['host']}\r\n");
		fputs($fp, "Content-type: application/x-www-form-urlencoded\r\n");
		fputs($fp, "Content-length: ".strlen($postdata)."\r\n");
		fputs($fp, "Connection: close\r\n\r\n");
		fputs($fp, $postdata . "\r\n\r\n");
		//loop through the response from the server
		while(!feof($fp)) {
			$info[] = fgets($fp, 1024);
		}
		//close fp - we are done with it
		fclose($fp);
		//break up results into a string
		$info = implode(",",$info);
	}
	return $info;
	
}

?>