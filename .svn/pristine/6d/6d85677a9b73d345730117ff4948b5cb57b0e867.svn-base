<?php

/**
 * ECSHOP 获取商品信息
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: liubo $
 * $Id: goods.php 17217 2011-01-19 06:29:08Z liubo $
 */


define('IN_ECS', true);

require('./init.php');
require_once(ROOT_PATH . 'includes/cls_json.php');

$json = new JSON;


$results = array('result'=>'false', 'data'=>'test');
exit(json_encode($results));
   


/**
 * 解密函数
 *
 * @param string $txt
 * @param string $key
 * @return string
 */
function passport_decrypt($txt, $key)
{
    $txt = passport_key(base64_decode($txt), $key);
    $tmp = '';
    for ($i = 0;$i < strlen($txt); $i++) {
        $md5 = $txt[$i];
        $tmp .= $txt[++$i] ^ $md5;
    }
    return $tmp;
}

/**
 * 加密函数
 *
 * @param string $txt
 * @param string $key
 * @return string
 */
function passport_encrypt($txt, $key)
{
    srand((double)microtime() * 1000000);
    $encrypt_key = md5(rand(0, 32000));
    $ctr = 0;
    $tmp = '';
    for($i = 0; $i < strlen($txt); $i++ )
    {
        $ctr = $ctr == strlen($encrypt_key) ? 0 : $ctr;
        $tmp .= $encrypt_key[$ctr].($txt[$i] ^ $encrypt_key[$ctr++]);
    }
    return base64_encode(passport_key($tmp, $key));
}

/**
 * 编码函数
 *
 * @param string $txt
 * @param string $key
 * @return string
 */
function passport_key($txt, $encrypt_key)
{
    $encrypt_key = md5($encrypt_key);
    $ctr = 0;
    $tmp = '';
    for($i = 0; $i < strlen($txt); $i++)
    {
        $ctr = $ctr == strlen($encrypt_key) ? 0 : $ctr;
        $tmp .= $txt[$i] ^ $encrypt_key[$ctr++];
    }
    return $tmp;
}

/**
 *  获取订单运费接口函数
 */
function order_shipping()
{
    require_once(ROOT_PATH . 'includes/lib_order.php');

    /* 配送费用 */
    $order['shipping_id'] = intval($_REQUEST['shipping_id']); //配送ID
    $order['cart_rate'] = intval($_REQUEST['cart_rate']);//发货店Id

    $region['country']  = intval($_REQUEST['country']); //地址
    $region['province'] = intval($_REQUEST['province']);
    $region['city']     = intval($_REQUEST['city']);
    $region['district'] = intval($_REQUEST['district']);

    $shipping_count = empty($_REQUEST['shipping_count'])? 0 : intval($_REQUEST['shipping_count']); //是否全免运
    $weight_price['weight'] = floatval($_REQUEST['weight']); //商品总重量
    $weight_price['amount'] = floatval($_REQUEST['amount']);//商品总价钱
    $weight_price['number'] = intval($_REQUEST['number']); //总数量

    $total = array();
    if ($order['shipping_id'] > 0)
    {
        $shipping_info = shipping_area_info($order['shipping_id'], $region,$order['cart_rate']);

        if (!empty($shipping_info))
        {
            // 查看是否全为免运费商品，若是则把运费赋为零
            $weight_price['formated_weight'] = formated_weight($weight_price['weight']);
            $total['shipping_fee'] = ($shipping_count == 0 ) ? 0 : shipping_fee($shipping_info['shipping_code'],$shipping_info['configure'], $weight_price['weight'], $weight_price['amount'], $weight_price['number']);

        }
        $total['shipping_fee_formated']    = price_format($total['shipping_fee'], false);

        //data_back($total, '', RETURN_TYPE);  //返回数据
    }
    return $total;
}
?>