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
header('Access-Control-Allow-Origin:http://www.asapskincareasia.com');
require('./init.php');

require_once(ROOT_PATH . 'includes/cls_json.php');

if($_REQUEST['act'] == 'bonus_info'){
	$id = $_REQUEST['id'];
	$sql = "select * from ".$GLOBALS['ecs']->table('bonus_type')." where type_id=".$id;
	$info = $GLOBALS['db']->getRow($sql);

	exit(json_encode($info));
}else {

	$tell = $_REQUEST['tel'];
	$id = $_REQUEST['id'];
	$rate = $_REQUEST['rate'];

	$where = intval($_REQUEST['where']);

	$tel = $rate.$tell;

	$results = array('error' => 0, 'mes' => '');

	$sql = "select count(*) from " . $GLOBALS['ecs']->table('user_bonus') . " where bonus_type_id=$id and mobile_phone='" . $tel . "'";
	if ($GLOBALS['db']->getOne($sql)) {
		//$sql = "select * from " . $GLOBALS['ecs']->table('user_bonus') . " where bonus_type_id=$id and mobile_phone='" . $tel . "'";
		//$u_bonus = $GLOBALS['db']->getRow($sql);
		//$imagename = $id.'_'.$u_bonus['bonus_sn'].'.png';
		$results = array('error' => 1, 'mes' =>'');
	} else {
		$sql = "select * from ".$GLOBALS['ecs']->table('bonus_type')." where send_start_date <=".time()." and send_end_date >=".time()." and send_type=3 and type_id=".$id;
		$info = $GLOBALS['db']->getRow($sql);
		if(!empty($info)) {
			$sql = "select * from " . $GLOBALS['ecs']->table('user_bonus') . " where bonus_type_id=$id and used_time=0 and order_id=0 and (mobile_phone is null or mobile_phone='') order by bonus_id asc";
			$list = $GLOBALS['db']->getRow($sql);

			$sql = "update " . $GLOBALS['ecs']->table('user_bonus') . " set mobile_phone='" . $tel . "' where bonus_id=" . $list['bonus_id'];
			$GLOBALS['db']->query($sql);

			/*$list['mobile_phone'] = $tel;

			ob_clean();
			if(empty($where)) {
				$image = imagecreatefrompng('../images/style2.png');           // 证书模版图片文件的路径
				$red = imagecolorallocate($image, 206, 49, 94);                 // 字体颜色
				$red1 = imagecolorallocate($image, 206, 49, 94);                 // 字体颜色
				$red2 = imagecolorallocate($image, 255, 255, 255);                 // 字体颜色
				$red3 = imagecolorallocate($image, 0,0,0);                 // 字体颜色

				$date = '使用日期至' . date('d/m/Y', $info['use_end_date']);

				imageTTFText($image, 60, 0, 470, 160, $red, '../data/simkai.ttf', '$' . round($info['min_goods_amount']));
				imageTTFText($image, 30, 0, 420, 220, $red1, '../data/simkai.ttf', $tel);
				imageTTFText($image, 80, 0, 400, 570, $red2, '../data/simkai.ttf', '$' . round($info['type_money']));
				imageTTFText($image, 20, 0, 60, 630, $red3, '../data/simkai.ttf', '序列號:' . $list['bonus_sn']);
				imageTTFText($image, 20, 0, 660, 630, $red3, '../data/simkai.ttf', $date);

			}
			elseif($where == 1){
				//本站生成圖
				$image = imagecreatefrompng('../images/style1.png');           // 证书模版图片文件的路径
				$red2 = imagecolorallocate($image, 255, 255, 255);                 // 字体颜色

				$date = date('d/m/Y', $info['use_start_date']).'-'.date('d/m/Y', $info['use_end_date']);

				imageTTFText($image, 22, 0, 460, 606, $red2, '../data/simkai.ttf','$' . round($info['min_goods_amount']));
				imageTTFText($image, 20, 0, 440, 768, $red2, '../data/simkai.ttf',$tel);
				imageTTFText($image, 80, 0, 440, 550, $red2, '../data/simkai.ttf',round($info['type_money']));
				imageTTFText($image, 20, 0, 400, 875, $red2, '../data/simkai.ttf',$list['bonus_sn']);
				imageTTFText($image, 18, 0, 440, 800, $red2, '../data/simkai.ttf',$date);
			}
			else{
				$image = imagecreatefrompng('../images/style3.png');           // 证书模版图片文件的路径
				$red2 = imagecolorallocate($image, 255, 255, 255);                 // 字体颜色

				$date = date('d/m/Y', $info['use_start_date']).'-'.date('d/m/Y', $info['use_end_date']);

				imageTTFText($image, 18, 0, 483, 473, $red2, '../data/simkai.ttf',round($info['min_goods_amount']));
				imageTTFText($image, 18, 0, 425, 575, $red2, '../data/simkai.ttf',$tel);
				imageTTFText($image, 70, 0, 450, 430, $red2, '../data/simkai.ttf',round($info['type_money']));
				imageTTFText($image, 18, 0, 390, 625, $red2, '../data/simkai.ttf',$list['bonus_sn']);
				imageTTFText($image, 18, 0, 425, 600, $red2, '../data/simkai.ttf',$date);
			}
			/* if you want to save the file in the web server */
			/*$imagename = $id.'_'.$list['bonus_sn'].'.png';
			$filename = '../data/bonus/'.$imagename;
			ImagePng($image, $filename);
			imagedestroy($image);*/

			/* if you want to save the file in the web server */
			/*header('Content-type: image/png;');
			ImagePng($image);
			imagedestroy($image);*/

    $headers = array();
    $headers[] = 'pk: D9B0E787FE62684B6DFB84FB594E5FAB';
    //$url = "http://13.75.95.147/webposApi/api/User/SaveUserBonusImg?bonus_id_str=".$list['bonus_id'];
    $url = "http://13.75.95.147/webposApi/api/User/SaveNewYearBonusImg?bonus_id_str=".$list['bonus_id'];
    //初始化
    $curl = curl_init();
    //设置抓取的url
    curl_setopt($curl, CURLOPT_URL, $url);
    //设置头文件的信息作为数据流输出
    curl_setopt($curl, CURLOPT_HEADER, 0);
    //设置获取的信息以文件流的形式返回，而不是直接输出。
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
    
    curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
    
    // 设置cURL 参数，要求结果保存到字符串中还是输出到屏幕上。
   // curl_setopt ( $curl, CURLOPT_RETURNTRANSFER, 1 );
    // 禁用后cURL将终止从服务端进行验证。使用CURLOPT_CAINFO选项设置证书使用CURLOPT_CAPATH选项设置证书目录 如果CURLOPT_SSL_VERIFYPEER(默认值为2)被启用，CURLOPT_SSL_VERIFYHOST需要被设置成TRUE否则设置为FALSE。
    curl_setopt ( $curl, CURLOPT_SSL_VERIFYPEER, false );
    // 1 检查服务器SSL证书中是否存在一个公用名(common name)。译者注：公用名(Common Name)一般来讲就是填写你将要申请SSL证书的域名 (domain)或子域名(sub domain)。2 检查公用名是否存在，并且是否与提供的主机名匹配。
    curl_setopt ( $curl, CURLOPT_SSL_VERIFYHOST, false );
    // 模拟浏览器
    curl_setopt ( $curl, CURLOPT_USERAGENT, "Mozilla/4.0 (compatible; MSIE 6.0; Windows NT 5.1; SV1; .NET CLR 1.1.4322; .NET CLR 2.0.50727)" );
    
    //执行命令
    $data = curl_exec($curl);
    //关闭URL请求
    curl_close($curl);
	// 显示获得的数据
	//return $data;
	//$data = substr($data,0,strlen($data)-5); 
	//var_dump($url);die;
	$goods_list = json_decode($data, true);    // Associative array
	// preg_match_all('/data(.*?)g/is', $data,$match);
	
			$results = array('error' => 0, 'mes' =>$goods_list['data']);
		}
	}

	exit(json_encode($results));
}
?>