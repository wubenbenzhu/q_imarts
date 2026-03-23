<?php
define('IN_ECS', true);

require(dirname(__FILE__) . '/includes/init.php');




function Postss($curlPost,$url){
		$curl = curl_init();
		curl_setopt($curl, CURLOPT_URL, $url);
		curl_setopt($curl, CURLOPT_HEADER, false);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($curl, CURLOPT_NOBODY, true);
		curl_setopt($curl, CURLOPT_POST, true);
		curl_setopt($curl, CURLOPT_POSTFIELDS, $curlPost);
		$return_str = curl_exec($curl);
		curl_close($curl);
		return $return_str;
}
//$target = "http://106.ihuyi.cn/webservice/sms.php?method=Submit";
$target = "http://openapi.mdtechcorp.com:20000/openapi/";
$mobile = $_POST['code'].$_POST['mobile'];

$send_code = $_POST['send_code'];

$mobile_code = random1(4,1);
if(empty($mobile)){
	exit('手機號碼不能為空');
}

if(empty($_SESSION['send_code']) or $send_code!=$_SESSION['send_code']){
	//防用户恶意请求
	
	exit('請求超時，請刷新頁面後重試');
}
//96507440
 //$post_data = "account=cf_icmarts&password=dk123456&mobile=".$mobile."&content=".rawurlencode("你的ICMARTS驗證碼是：".$mobile_code."。請不要把驗證碼泄露給他人。如非本人操作，請勿理會。");
$post_data ="username=96507440&password=icm123456&originatingAddress=&destinatingAddress=".$mobile."&returnMode=1&type=1&sms=".urlencode(getUTF8("你的ICMARTS驗證碼是：".$mobile_code."。請不要把驗證碼泄露給他人。如非本人操作，請勿理會。"));
//密码可以使用明文密码或使用32位MD5加密

$gets = Postss($post_data, $target);

if(empty($gets)){
    $get['msg'] = '提交失敗';
}else{
    $_SESSION['mobile'] = $mobile;
    $_SESSION['mobile_code'] = $mobile_code;

    $get['msg'] = '提交成功';
}
echo $get['msg'];
?>