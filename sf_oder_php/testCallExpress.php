<?php
/**
 * @author blog.anchen8.net
 * @copyright 2018
 */
    //此处指向接口请求报文对应的文件,请求不同接口指向不同的文件即可,注意:文件里面head标签里面填您在丰桥平台获取的顾客编码
    //$file = './requestXml/1_order.txt';//下订单
    //$file = './requestXml/2_order_query.txt';//查订单
    //$file = './requestXml/3_order_confirm.txt';//订单取消
    //$file = './requestXml/4_order_filter.txt';//订单筛选		
    $file = './requestXml/5_route_queryByMailNo.txt';//路由查询-通过运单号
    //$file = './requestXml/5_route_queryByOrderNo.txt';//路由查询-通过订单号 
    //$file = './requestXml/7_orderZD.txt';//子单号申请
   
    $checkword="2mMzAJHtXxoFqBgXvClT03RYqJE8IUI3";//此处替换为您在丰桥平台获取的校验码
    $xmlContent = file_get_contents($file);//读取文件内容
    $verifyCode = base64_encode(md5(($xmlContent . $checkword), TRUE));//请求报文拼接顾客编码MD5加密再base64加密
    /**
     * 发送post请求
     * @param string $url 请求地址
     * @param array $post_data post键值对数据
     * @return string
     */
     
    function send_post($url, $post_data) {
     
        $postdata = http_build_query($post_data);
        $options = array(
            'http' => array(
                'method' => 'POST',
                'header' => 'Content-type:application/x-www-form-urlencoded;charset=utf-8',
                'content' => $postdata,
                'timeout' => 15 * 60 // 超时时间（单位:s）
            )
        );
        $context = stream_context_create($options);
        $result = file_get_contents($url, false, $context);
     
        return $result;
    }
    
    //发送参数
    $post_data = array(
        'xml' => $xmlContent,
        'verifyCode' => $verifyCode
    );
    $resultCont = send_post('http://bsp-oisp.sf-express.com/bsp-oisp/sfexpressService', $post_data); //此处填写请求地址和请求参数
    echo $resultCont; //提示重复下单或不存在的顾客编码请修改txt文件内对应参数
?>