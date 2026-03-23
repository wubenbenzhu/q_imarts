<?php

require('./shipping_sdk/ECPay.Logistics.Integration.php');
define('HOME_URL', 'http://www.qunmara.com/api');

if(isset($_REQUEST['type'])){
    $type = $_REQUEST['type'];
}else{
    $type = '';
}
//查詢
if($type == 'query')
{
    if(isset($_REQUEST['AllPayLogisticsID'])){
        try {
            $AL = new ECPayLogistics();
            $AL->HashKey = '5294y06JbISpM5x9';
            $AL->HashIV = 'v77hoKGq4kWxNNIS';
            $AL->Send = array(
                'MerchantID' => '2000132',
                'AllPayLogisticsID' => $_REQUEST['AllPayLogisticsID'],
                'PlatformID' => ''
            );
            // QueryLogisticsInfo()
            $Result = $AL->QueryLogisticsInfo();
            echo json_encode($Result);
            //echo '<pre>' . print_r($Result, true) . '</pre>';
        } catch(Exception $e) {
            echo $e->getMessage();
        }
    }

}
elseif($type == 'map')
{
    if(isset($_REQUEST['url'])){
        $ServerReplyURL = $_REQUEST['url'];
    }else{
        $ServerReplyURL = "http://womancode.tw/flow.php?step=consignee";
    }
    try {
        $AL = new ECPayLogistics();
        $AL->Send = array(
            'MerchantID' => '3082036',
            'MerchantTradeNo' => 'no' . date('YmdHis'),
            'LogisticsSubType' => LogisticsSubType::FAMILY,
            'IsCollection' => IsCollection::NO,
            'ServerReplyURL' => $ServerReplyURL,
            'ExtraData' => '',
            'Device' => Device::PC
        );
        // CvsMap(Button名稱, Form target)
        $html = $AL->CvsMap('電子地圖(統一)');
        echo $html;
    } catch(Exception $e) {
        echo $e->getMessage();
    }
}
elseif($type == 'mapreturn'){
    file_put_contents("log.txt",print_r($_POST, 1),FILE_APPEND);
}
//打印
elseif($type == 'print')
{
    try {
        $AL = new ECPayLogistics();
        $AL->HashKey = '5294y06JbISpM5x9';
        $AL->HashIV = 'v77hoKGq4kWxNNIS';
        $AL->Send = array(
            'MerchantID' => '2000132',
            'AllPayLogisticsID' => $_REQUEST['AllPayLogisticsID'],
            'PlatformID' => ''
        );
        // PrintTradeDoc(Button名稱, Form target)
        $html = $AL->PrintTradeDoc('產生托運單/一段標');
        echo $html;
    } catch(Exception $e) {
        echo $e->getMessage();
    }
}
//返回
elseif( $type == 'return')
{
    // 物流狀態通知
    try {
        // 收到綠界科技的物流狀態，並判斷檢查碼是否相符
        $AL = new ECPayLogistics();
        $AL->HashKey = '5294y06JbISpM5x9';
        $AL->HashIV = 'v77hoKGq4kWxNNIS';
        $AL->CheckOutFeedback($_POST);
        // 以物流狀態進行相對應的處理

        file_put_contents("log.txt",print_r($_POST, 1),FILE_APPEND);
        // 在網頁端回應 1|OK
        echo '1|OK';
    } catch(Exception $e) {
        echo '0|' . $e->getMessage();
    }
}
//逆物流
elseif($type == 'un_shipping')
{
    // 超商取貨逆物流訂單(全家超商B2C)
    try {
        $AL = new ECPayLogistics();
        $AL->HashKey = '5294y06JbISpM5x9';
        $AL->HashIV = 'v77hoKGq4kWxNNIS';
        $AL->Send = array(
            'MerchantID' => '2000132',
            'AllPayLogisticsID' => $_REQUEST['AllPayLogisticsID'],
            'ServerReplyURL' => HOME_URL . '/ServerReplyURL.php',
            'GoodsName' => $_REQUEST['GoodsName'],//商品名稱
            'GoodsAmount' => $_REQUEST['GoodsAmount'],//商品金額
            'SenderName' =>$_REQUEST['SenderName'],//寄件人姓名
            'SenderPhone' =>$_REQUEST['SenderPhone'],//退貨人電話
            'Remark' => $_REQUEST['Remark'],//備註
            'Quantity' => $_REQUEST['Quantity'],//數量
            'Cost' => $_REQUEST['Cost'],//成本
            'PlatformID' => '',
        );
        // CreateFamilyB2CReturnOrder()
        $Result = $AL->CreateFamilyB2CReturnOrder();
        echo json_encode($Result);
        //echo '<pre>' . print_r($Result, true) . '</pre>';
    } catch(Exception $e) {
        echo $e->getMessage();
    }
}

else {

    // 超商取貨物流訂單幕後建立
    try {
        $AL = new ECPayLogistics();
        $AL->HashKey = '5294y06JbISpM5x9';
        $AL->HashIV = 'v77hoKGq4kWxNNIS';
        $AL->Send = array(
            'MerchantID' => '2000132',
            'MerchantTradeNo' => 'no' . date('YmdHis'),
            'MerchantTradeDate' => date('Y/m/d H:i:s'),
            'LogisticsType' => LogisticsType::CVS,
            'LogisticsSubType' => LogisticsSubType::FAMILY,
            'GoodsAmount' => intval($_REQUEST['GoodsAmount']),     //商品金額
            'IsCollection' => IsCollection::NO, //是否代收貨款
            'GoodsName' => $_REQUEST['GoodsName'], //商品名稱
            'SenderName' => $_REQUEST['SenderName'], //寄件人姓名
            'SenderPhone' => '0226550115', //寄件人電話
            'SenderCellPhone' => $_REQUEST['SenderCellPhone'], //寄件人手機
            'ReceiverName' => $_REQUEST['ReceiverName'], //收件人姓名
            'ReceiverPhone' => $_REQUEST['ReceiverPhone'], //收件人電話
            'ReceiverCellPhone' => $_REQUEST['ReceiverCellPhone'], //收件人手機
            'ReceiverEmail' => $_REQUEST['ReceiverEmail'], //收件人 email
            'TradeDesc' => $_REQUEST['TradeDesc'], //交易描述
            'ServerReplyURL' => HOME_URL . '/shipping.php?type=return',
            'LogisticsC2CReplyURL' => HOME_URL . '/shipping.php?type=return',
            'Remark' => $_REQUEST['Remark'], //備註
            'PlatformID' => '',
        );

        $AL->SendExtend = array(
            'ReceiverStoreID' => $_REQUEST['ReceiverStoreID'] //收件人門市代號
            //'ReturnStoreID' => '001779' //退貨門市代號
        );
        // BGCreateShippingOrder()
        $Result = $AL->BGCreateShippingOrder();
        //echo '<pre>' . print_r($Result, true) . '</pre>';
        //var_dump($Result);
        //return $Result;
        echo json_encode($Result);
    } catch (Exception $e) {
        echo $e->getMessage();
    }
}
?>
