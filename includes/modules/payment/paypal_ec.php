<?php

/**
 * ECSHOP paypal快速结帐
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: liuhui $
 * $Id: paypal_ec.php 16489 2009-08-03 10:14:03Z liuhui $
 */

//require_once('./paypal/common.php');
require_once(ROOT_PATH.'includes/modules/payment/paypal/autoload.php');

use PayPal\Api\Amount;
use PayPal\Api\Details;
use PayPal\Api\Item;
use PayPal\Api\ItemList;
use PayPal\Api\Payer;
use PayPal\Api\Payment;
use PayPal\Api\RedirectUrls;
use PayPal\Api\Transaction;
use PayPal\Api\ShippingAddress;
use PayPal\Api\ExecutePayment;
use PayPal\Api\PaymentExecution;


use PayPal\Rest\ApiContext;
use PayPal\Auth\OAuthTokenCredential;


        define('API_ENDPOINT', 'https://api-3t.paypal.com/nvp');
        define('USE_PROXY',FALSE);
        define('PROXY_HOST', '127.0.0.1');
        define('PROXY_PORT', '808');
        define('PAYPAL_URL', 'https://www.paypal.com/cgi-bin/webscr&cmd=_express-checkout&token=');

        $API_Endpoint =API_ENDPOINT;
        $version=VERSION;
if (!defined('IN_ECS'))
{
    die('Hacking attempt');
}

$payment_lang = ROOT_PATH . 'languages/' .$GLOBALS['_CFG']['lang']. '/payment/paypal_ec.php';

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
    $modules[$i]['desc']    = 'paypal_ec_desc';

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
        array('name' => 'paypal_ec_username', 'type' => 'text', 'value' => ''),
        array('name' => 'paypal_ec_password', 'type' => 'text', 'value' => ''),
        array('name' => 'paypal_ec_signature', 'type' => 'text', 'value' => ''),
        array('name' => 'paypal_ec_currency', 'type' => 'select', 'value' => 'USD')
    );

    return;
}

/**
 * 类
 */
class paypal_ec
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
        $this->paypal_ec();
    }

    function paypal_ec()
    {

    }



    /**
     * 生成支付代码
     * @param   array   $order  订单信息
     * @param   array   $payment    支付方式信息
     */
    function get_code_old($order, $payment)
    {
    	
        $token = '';
        $serverName = $_SERVER['SERVER_NAME'];
        $serverPort = $_SERVER['SERVER_PORT'];
        $url=dirname('http://'.$serverName.':'.$serverPort.$_SERVER['REQUEST_URI']);

        $currencyCodeType=$payment['paypal_ec_currency'];

        $rat = $this->huo_lu1($_SESSION['area_rate_code'],$currencyCodeType);

        if($order['dl_surplus_no']>0 || $order['fdl_surplus_no']>0){
            $h=$order['dl_surplus_no'];
            $m=$order['fdl_surplus_no']*$rat;
            $paymentAmount = $h+$m;
        }else{
            $paymentAmount=$order['order_amount']*$rat;
        }
        $paymentAmount = round($paymentAmount,2);
        $paymentType='Sale';
        $data_order_id      = $order['log_id'];

        $_SESSION['paypal_username']=$payment['paypal_ec_username'];
        $_SESSION['paypal_password']=$payment['paypal_ec_password'];
        $_SESSION['paypal_signature']=$payment['paypal_ec_signature'];

        $returnURL =urlencode($url.'/respond.php?code=paypal_ec&currencyCodeType='.$currencyCodeType.'&paymentType='.$paymentType.'&paymentAmount='.$paymentAmount.'&invoice='.$data_order_id);
        $cancelURL =urlencode("$url/SetExpressCheckout.php?paymentType=$paymentType" );

        $nvpstr="&ADDRESSOVERRIDE=0&NOSHIPPING=1&Amt=".$paymentAmount."&INVNUM=".$order['order_sn']."&L_NAME0=".$order['order_sn']."&L_AMT0=".$paymentAmount."&L_QTY0=1&PAYMENTACTION=".$paymentType."&ReturnUrl=".$returnURL."&CANCELURL=".$cancelURL ."&CURRENCYCODE=".$currencyCodeType ."&ButtonSource=ECSHOP_cart_EC_C2";
        
        $resArray=$this->hash_call1("SetExpressCheckout",$nvpstr);
       
        $_SESSION['reshash']=$resArray;
        
        if(isset($resArray["ACK"]))
        {
            $ack = strtoupper($resArray["ACK"]);
        }
        
        if (isset($resArray["TOKEN"]))
        {
            $token = urldecode($resArray["TOKEN"]);
        }            
            $payPalURL = PAYPAL_URL.$token;
            $button = '<div style="text-align:center"><input type="button" onclick="window.open(\''.$payPalURL. '\')" value="' .$GLOBALS['_LANG']['pay_button']. '"/></div>';

        return $button;
    }

    function get_code($order, $payment){
	
        $apiContext = $this->get_api();

        $currencyCodeType=$payment['paypal_ec_currency'];

        $rat = $this->huo_lu1($_SESSION['area_rate_code'],$currencyCodeType);

        if($order['dl_surplus_no']>0 || $order['fdl_surplus_no']>0){
            $h=$order['dl_surplus_no'];
            $m=$order['fdl_surplus_no']*$rat;
            $paymentAmount = $h+$m;
        }else{
            $paymentAmount=$order['order_amount']*$rat;
        }
        $paymentAmount = round($paymentAmount,2);

        $payer = new Payer();
        $payer->setPaymentMethod("paypal");

        $item1 = new Item();
        $item1->setName($order['order_sn'])
            ->setCurrency($currencyCodeType)
            ->setQuantity(1)
            ->setSku($order['order_sn']) // Similar to `item_number` in Classic API
            ->setPrice($paymentAmount);

        $itemList = new ItemList();
        $itemList->setItems(array($item1));

        $amount = new Amount();
        $amount->setCurrency($currencyCodeType)
            ->setTotal($paymentAmount);

        $transaction = new Transaction();
        $transaction->setAmount($amount)
            ->setItemList($itemList)
            ->setDescription("Payment description")
            ->setInvoiceNumber(uniqid());

        $baseUrl = $this->getBaseUrl();

        $returnURL =$baseUrl.'/respond.php?code=paypal_ec&success=true&invoice='.$order['log_id'].'&currencyCodeType='.$currencyCodeType.'&paymentAmount='.$paymentAmount;
        $cancelURL =$baseUrl."/respond.php?code=paypal_ec&success=false";
        //https://www.qunmara.com/respond.php?code=paypal_ec&success=true&invoice=59286¤cyCodeType=HKD&paymentAmount=57
       
        $redirectUrls = new RedirectUrls();
        $redirectUrls->setReturnUrl($returnURL)
            ->setCancelUrl($cancelURL);

        $payment = new Payment();
        $payment->setIntent("sale")
            ->setPayer($payer)
            ->setRedirectUrls($redirectUrls)
            ->setTransactions(array($transaction));
       
      
        $payment->create($apiContext);
       
        $approvalUrl = $payment->getApprovalLink();
        
        $button = '<div style="text-align:center"><input type="button" onclick="window.open(\''.$approvalUrl. '\')" value="立即付款"/></div>';

        return $button;
    }

    function getBaseUrl()
    {
        if (PHP_SAPI == 'cli') {
            $trace=debug_backtrace();
            $relativePath = substr(dirname($trace[0]['file']), strlen(dirname(dirname(__FILE__))));
            echo "Warning: This sample may require a server to handle return URL. Cannot execute in command line. Defaulting URL to http://localhost$relativePath \n";
            return "http://localhost" . $relativePath;
        }
        $protocol = 'http';
        if ($_SERVER['SERVER_PORT'] == 443 || (!empty($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) == 'on')) {
            $protocol .= 's';
        }
        $host = $_SERVER['HTTP_HOST'];
        $request = $_SERVER['PHP_SELF'];
        return dirname($protocol . '://' . $host . $request);
    }


    /**
     * 响应操作
     */
    function respond_old()
    {
        $order_sn = $_REQUEST['invoice'];
        $token =urlencode( $_REQUEST['token']);
        $nvpstr="&TOKEN=".$token;
        $resArray=$this->hash_call("GetExpressCheckoutDetails",$nvpstr);
        $_SESSION['reshash']=$resArray;
        $ack = strtoupper($resArray["ACK"]);
        if($ack=="SUCCESS")
        {
            $_SESSION['token']=$_REQUEST['token'];
            $_SESSION['payer_id'] = $_REQUEST['PayerID'];

            $_SESSION['paymentAmount']=$_REQUEST['paymentAmount'];
            $_SESSION['currCodeType']=$_REQUEST['currencyCodeType'];
            $_SESSION['paymentType']=$_REQUEST['paymentType'];

            $resArray=$_SESSION['reshash'];
            $token =urlencode( $_SESSION['token']);

            $paymentAmount =urlencode ($_SESSION['paymentAmount']);
            $paymentType = urlencode($_SESSION['paymentType']);
            $currCodeType = urlencode($_SESSION['currCodeType']);
            $payerID = urlencode($_SESSION['payer_id']);
            $serverName = urlencode($_SERVER['SERVER_NAME']);

            $nvpstr='&TOKEN='.$token.'&PAYERID='.$payerID.'&PAYMENTACTION='.$paymentType.'&AMT='.$paymentAmount.'&CURRENCYCODE='.$currCodeType.'&IPADDRESS='.$serverName ;

            $resArray=$this->hash_call("DoExpressCheckoutPayment",$nvpstr);
            
            $ack = strtoupper($resArray["ACK"]);
            if($ack=="SUCCESS")
            {
                /* 改变订单状态 */
                order_paid($order_sn, 2);
                return true;
            }
            else
             {
                return false;
             }
        }
        else
         {
            return false;
         }
    }

    function respond(){
        $apiContext = $this->get_api();
        if (isset($_GET['success']) && $_GET['success'] == 'true') {

            // Get the payment Object by passing paymentId
            // payment id was previously stored in session in
            // CreatePaymentUsingPayPal.php
            $paymentId = $_GET['paymentId'];
            $payment = Payment::get($paymentId, $apiContext);

            // ### Payment Execute
            // PaymentExecution object includes information necessary
            // to execute a PayPal account payment.
            // The payer_id is added to the request query parameters
            // when the user is redirected from paypal back to your site
            $execution = new PaymentExecution();
            $execution->setPayerId($_GET['PayerID']);

            // ### Optional Changes to Amount
            // If you wish to update the amount that you wish to charge the customer,
            // based on the shipping address or any other reason, you could
            // do that by passing the transaction object with just `amount` field in it.
            // Here is the example on how we changed the shipping to $1 more than before.
            $transaction = new Transaction();
            $amount = new Amount();

            $amount->setCurrency($_GET['currencyCodeType']);
            $amount->setTotal($_GET['paymentAmount']);
            $transaction->setAmount($amount);

            // Add the above transaction object inside our Execution object.
            $execution->addTransaction($transaction);

            try {
                // Execute the payment
                $result = $payment->execute($execution, $apiContext);
                /* 改变订单状态 */
                order_paid($_REQUEST['invoice'], 2);
                return true;
            } catch (Exception $ex) {
                return false;
            }
        } else {
            return false;
        }
    }

    function get_api(){
        // 下面为申请app获得的clientId和clientSecret，必填项，否则无法生成token。
        $clientId = 'ATdXnxkpKUMvo47ADNtRKaUwDLDJ7pIH7qNYi7cgH65sfPwG61yTzmlTOv8nA7F3QL5kW6vHWHmSfpUl';
        $clientSecret = 'EOn3hUCO8FGE5zQIO2Ak4bTmN3YuRanSaK-RjfzFdkoHg-_0wTHfoDUk8_IKJZ5xtKHrkjLIxRb8P_c3';
        $apiContext = new ApiContext(
            new OAuthTokenCredential(
                $clientId,
                $clientSecret
            )
        );
        $apiContext->setConfig(
            array(
                'mode' => 'live',
                'log.LogEnabled' => true,
                'log.FileName' => 'https://www.qunmara.com/data/PayPal.log',
                'log.LogLevel' => 'DEBUG', // PLEASE USE `INFO` LEVEL FOR LOGGING IN LIVE ENVIRONMENTS
                'cache.enabled' => true,
                // 'http.CURLOPT_CONNECTTIMEOUT' => 30
                // 'http.headers.PayPal-Partner-Attribution-Id' => '123123123'
                //'log.AdapterFactory' => '\PayPal\Log\DefaultLogFactory' // Factory class implementing \PayPal\Log\PayPalLogFactory
            )
        );

        return $apiContext;
    }



    function hash_call($methodName,$nvpStr)
    {
    	
        global $API_Endpoint;
        $version='53.0';
        $API_UserName=$_SESSION['paypal_username'];
        $API_Password=$_SESSION['paypal_password'];
        $API_Signature=$_SESSION['paypal_signature'];
        $nvp_Header;


        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL,$API_Endpoint);

        curl_setopt($ch, CURLOPT_VERBOSE, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
        curl_setopt($ch, CURLOPT_POST, 1);

        if(USE_PROXY)
        {
            curl_setopt ($ch, CURLOPT_PROXY, PROXY_HOST.":".PROXY_PORT);
        }

        $nvpreq="METHOD=".urlencode($methodName)."&VERSION=".urlencode($version)."&PWD=".urlencode($API_Password)."&USER=".urlencode($API_UserName)."&SIGNATURE=".urlencode($API_Signature).$nvpStr;

        curl_setopt($ch,CURLOPT_POSTFIELDS,$nvpreq);

        $response = curl_exec($ch);

        $nvpResArray=$this->deformatNVP($response);
        
        $nvpReqArray=$this->deformatNVP($nvpreq);

        $_SESSION['nvpReqArray']=$nvpReqArray;

        if (curl_errno($ch))
        {
            $_SESSION['curl_error_no']=curl_errno($ch) ;
            $_SESSION['curl_error_msg']=curl_error($ch);
        }
        else
        {
            curl_close($ch);
        }

        return $nvpResArray;
    }
    function hash_call1($methodName,$nvpStr)
    {
    	 
    	global $API_Endpoint;
    	$version='53.0';
    	$API_UserName=$_SESSION['paypal_username'];
    	$API_Password=$_SESSION['paypal_password'];
    	$API_Signature=$_SESSION['paypal_signature'];
    	$nvp_Header;
    
    
    	$ch = curl_init();
    	if(empty($API_Endpoint))
    	{
    		curl_setopt($ch, CURLOPT_URL,'https://api-3t.paypal.com/nvp');
    	}else
    	{
    		curl_setopt($ch, CURLOPT_URL,$API_Endpoint);
    	}
    	curl_setopt($ch, CURLOPT_VERBOSE, 1);
    	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
    	curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
    	curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
    	curl_setopt($ch, CURLOPT_POST, 1);
    
    	if(USE_PROXY)
    	{
    		curl_setopt ($ch, CURLOPT_PROXY, PROXY_HOST.":".PROXY_PORT);
    	}
    
    	$nvpreq="METHOD=".urlencode($methodName)."&VERSION=".urlencode($version)."&PWD=".urlencode($API_Password)."&USER=".urlencode($API_UserName)."&SIGNATURE=".urlencode($API_Signature).$nvpStr;
    
    	curl_setopt($ch,CURLOPT_POSTFIELDS,$nvpreq);
    
    	$response = curl_exec($ch);
    
    	$nvpResArray=$this->deformatNVP($response);
    
    	$nvpReqArray=$this->deformatNVP($nvpreq);
    
    	$_SESSION['nvpReqArray']=$nvpReqArray;
    
    	if (curl_errno($ch))
    	{
    		$_SESSION['curl_error_no']=curl_errno($ch) ;
    		$_SESSION['curl_error_msg']=curl_error($ch);
    	}
    	else
    	{
    		curl_close($ch);
    	}
    
    	return $nvpResArray;
    }

    function deformatNVP($nvpstr)
    {

        $intial=0;
        $nvpArray = array();

        while(strlen($nvpstr))
        {
            $keypos= strpos($nvpstr,'=');
            $valuepos = strpos($nvpstr,'&') ? strpos($nvpstr,'&'): strlen($nvpstr);
            $keyval=substr($nvpstr,$intial,$keypos);
            $valval=substr($nvpstr,$keypos+1,$valuepos-$keypos-1);
            $nvpArray[urldecode($keyval)] =urldecode( $valval);
            $nvpstr=substr($nvpstr,$valuepos+1,strlen($nvpstr));
        }

        return $nvpArray;
    }

    /**
     * 對換匯率
     * @param int $area_exchange_rate_id 噹前货币
     * @param int $area_exchange_rate_id 要兌換的货币
     * @return float $res
     */
    function huo_lu1($rate,$rate_new){


        if($rate == $rate_new){
            $res = 1;
        }else{

            $sql="select rate from ".$GLOBALS['ecs']->table("currencies")." where symbol_left = '".$rate."' and area_exchange_rate_id = 0";
            $sy= $GLOBALS['db']->getOne($sql);

            $sql="select rate from ".$GLOBALS['ecs']->table("currencies")." where symbol_left = '".$rate_new."' and area_exchange_rate_id = 0";
            $sy_rate= $GLOBALS['db']->getOne($sql);

            $res = $sy_rate/$sy;
        }
        return $res;
    }

}

?>