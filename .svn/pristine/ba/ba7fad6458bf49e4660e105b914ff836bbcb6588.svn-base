<?php

/**
 * ECSHOP 货到付款插件
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: liubo $
 * $Id: cod.php 17217 2011-01-19 06:29:08Z liubo $
 */

if (!defined('IN_ECS'))
{
    die('Hacking attempt');
}

$payment_lang = ROOT_PATH . 'languages/' .$GLOBALS['_CFG']['lang']. '/payment/linepay.php';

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
    $modules[$i]['desc']    = 'linepay_desc';

    /* 是否支持货到付款 */
    $modules[$i]['is_cod']  = '0';

    /* 是否支持在线支付 */
    $modules[$i]['is_online']  = '0';

    /* 支付费用，由配送决定 */
    $modules[$i]['pay_fee'] = '0';

    /* 作者 */
    $modules[$i]['author']  = 'wuxurong';

    /* 网址 */
    $modules[$i]['website'] = 'http://www.ecshop.com';

    /* 版本号 */
    $modules[$i]['version'] = '1.0.0';

    /* 配置信息 */
    $modules[$i]['config']  = array();

    return;
}

/**
 * 类
 */
class linepay
{
	function __construct()
	{
		$this->linepay();
	}
    /**
     * 构造函数
     *
     * @access  public
     * @param
     *
     * @return void
     */
    function linepay()
    {
    }



    /**
     * 提交函数
     */
    function get_code($order, $payment='')
    {

        $button = '<div style="text-align:center"><input type="button" onclick="window.open(\'respond.php?code=linepay_pay&order_id='.$order['order_id'].'\')" value="立即付款"/></div>';

        return $button;

    }

    function sumbit_pay($order_id)
    {
        $sql = "select * from ".$GLOBALS['ecs']->table('order_info')." where order_id=".$order_id;
        $order = $GLOBALS['db']->getRow($sql);

        $sql = "select log_id from ".$GLOBALS['ecs']->table('pay_log')." where order_id=".$order_id;

        $log_id = $GLOBALS['db']->getOne($sql);
        $pageURL = "https://";
        $pageURL .= $_SERVER["SERVER_NAME"] . $_SERVER["REQUEST_URI"];
        
        if(strpos($pageURL, 'womancode.tw/mobile/'))
        {
        	$returnURL ='http://womancode.tw/mobile/respond.php';
        }else
        {
        	$returnURL ='http://womancode.tw/respond.php';
        }
        //$returnURL ="http://www.qunmara.com/test.php";
       

        require_once(ROOT_PATH.'includes/modules/payment/tw_sdk/ECPay.Payment.Integration.php');
        //include('./tw_sdk/ECPay.Payment.Integration.php');
        try {

            $obj = new ECPay_AllInOne();

            //服務參數
            $obj->ServiceURL  = "https://payment.ecpay.com.tw/Cashier/AioCheckOut/V5";  //服務位置 正式環境：https://payment.ecpay.com.tw/Cashier/AioCheckOut/V5 https://payment-stage.ecpay.com.tw/Cashier/AioCheckOut/V5
            $obj->HashKey     = 'krNiBiXfUdGJg4eC' ;                                          //測試用Hashkey，請自行帶入ECPay提供的HashKey
            $obj->HashIV      = 'BoM5L6lxpbJ6l0A7' ;                                          //測試用HashIV，請自行帶入ECPay提供的HashIV
            $obj->MerchantID  = '3082036';                                                    //測試用MerchantID，請自行帶入ECPay提供的MerchantID
            $obj->EncryptType = '1';                                                          //CheckMacValue加密類型，請固定填入1，使用SHA256加密
            //基本參數(請依系統規劃自行調整)
            //$MerchantTradeNo = "Test".time() ;
            $obj->Send['ReturnURL']         = $returnURL ;     //付款完成通知回傳的網址
            $obj->Send['OrderResultURL']         = $returnURL.'?type=success&order_sn='.$order['order_sn'] ;
            $obj->Send['MerchantTradeNo']   = $order['order_sn'];                           //訂單編號
            $obj->Send['MerchantTradeDate'] = date('Y/m/d H:i:s');                        //交易時間
            $obj->Send['TotalAmount']       = ceil($order['order_amount']);               //交易金額
            $obj->Send['TradeDesc']         = "icmarts" ;                           //交易描述
            $obj->Send['ChoosePayment']     = ECPay_PaymentMethod::Credit ;                  //付款方式:全功能

            $obj->Send['CustomField1']         = "linepay" ;                           //交易描述
            $obj->Send['CustomField2']         = $log_id ;                           //交易描述
            //訂單的商品資料
            array_push($obj->Send['Items'], array('Name' => "訂單號:".$order['order_sn'], 'Price' => ceil($order['order_amount']),
                'Currency' => "元", 'Quantity' => (int) "1", 'URL' => ""));
            # 電子發票參數
            /*
            $obj->Send['InvoiceMark'] = ECPay_InvoiceState::Yes;
            $obj->SendExtend['RelateNumber'] = "Test".time();
            $obj->SendExtend['CustomerEmail'] = 'test@ecpay.com.tw';
            $obj->SendExtend['CustomerPhone'] = '0911222333';
            $obj->SendExtend['TaxType'] = ECPay_TaxType::Dutiable;
            $obj->SendExtend['CustomerAddr'] = '台北市南港區三重路19-2號5樓D棟';
            $obj->SendExtend['InvoiceItems'] = array();
            // 將商品加入電子發票商品列表陣列
            foreach ($obj->Send['Items'] as $info)
            {
                array_push($obj->SendExtend['InvoiceItems'],array('Name' => $info['Name'],'Count' =>
                    $info['Quantity'],'Word' => '個','Price' => $info['Price'],'TaxType' => ECPay_TaxType::Dutiable));
            }
            $obj->SendExtend['InvoiceRemark'] = '測試發票備註';
            $obj->SendExtend['DelayDay'] = '0';
            $obj->SendExtend['InvType'] = ECPay_InvType::General;
            */
            //產生訂單(auto submit至ECPay)
            $obj->CheckOut();


        } catch (Exception $e) {
            echo $e->getMessage();
        }

    }

    /**
     * 处理函数
     */
    function respond_pay()
    {

        // 付款結果通知
        require_once(ROOT_PATH.'includes/modules/payment/tw_sdk/ECPay.Payment.Integration.php');
        try {
            // 收到綠界科技的付款結果訊息，並判斷檢查碼是否相符
            $AL = new ECPay_AllInOne();
            $AL->MerchantID = '3082036';
            $AL->HashKey = 'krNiBiXfUdGJg4eC';
            $AL->HashIV = 'BoM5L6lxpbJ6l0A7';
            //$AL->encryptType = ECPay_EncryptType::ENC_MD5; // MD5
            $AL->EncryptType = ECPay_EncryptType::ENC_SHA256; // SHA256
            $AL->CheckOutFeedback();
            // 以付款結果訊息進行相對應的處理

            if($_REQUEST['MerchantID'] == '3082036' && $_REQUEST['RtnCode'] == 1){
                order_paid($_REQUEST['CustomField2'], 2);
            }

            // 在網頁端回應 1|OK
            echo '1|OK';
        } catch(Exception $e) {
            echo '0|' . $e->getMessage();
        }


        //order_paid($_REQUEST['invoice'], 2);
    }
}

?>