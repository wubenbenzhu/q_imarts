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

require_once(ROOT_PATH . 'includes/inc_constant.php');
require_once(ROOT_PATH . 'includes/cls_ecshop.php');
require_once(ROOT_PATH . 'includes/cls_error.php');
require_once(ROOT_PATH . 'includes/lib_time.php');
require_once(ROOT_PATH . 'includes/lib_base.php');
require_once(ROOT_PATH . 'includes/lib_common.php');
require_once(ROOT_PATH . 'includes/lib_main.php');
require_once(ROOT_PATH . 'includes/lib_insert.php');
require_once(ROOT_PATH . 'includes/lib_goods.php');
require_once(ROOT_PATH . 'includes/lib_article.php');
require_once(ROOT_PATH . 'includes/lib_passport.php');
require_once(ROOT_PATH . 'includes/lib_clips.php');
require_once(ROOT_PATH . 'includes/lib_order.php');
require_once(ROOT_PATH . 'includes/lib_transaction.php');
require_once(ROOT_PATH . 'includes/lib_payment.php');

/* 载入语言文件 */
/* 载入语言文件 */
require_once(ROOT_PATH . 'languages/' .$_CFG['lang']. '/user.php');
require_once(ROOT_PATH . 'languages/' .$_CFG['lang']. '/shopping_flow.php');

$action = $_REQUEST['action'];

/*
 * 添加購物車
 *    flow.php?action=add_to_cart&goods={"quick":1,"spec":["4113","4115"],"goods_id":1053,"number":"1","parent":0}
 *
 *  goods json格式  (goods_id  商品ID, spec 屬性組， number 數量, parent 父類ID, quick 判斷錶單有沒數据)
 *
 *  返回   result (true,false),  message 說明
 *
 * */

if ($action == 'add_to_cart')
{
	define('SESS_ID', '22222222222222222222');//重新赋值session_id
	/*
	用户必须的session
	*/
	$_SESSION['user_id']     = 0;
   
    $_SESSION['user_name']   = '';
    $_SESSION['email']       = '';
    $_SESSION['user_rank']   = 0;
	$_SESSION['yuming']   = 0;
    $_SESSION['discount']    = 1.00;
	
	$_REQUEST['goods']=strip_tags(urldecode($_REQUEST['goods']));
	$_REQUEST['goods'] = json_str_iconv($_REQUEST['goods']);



	$result = array('result' => 'true', 'message' => '');
	$json  = new JSON;

	if (empty($_REQUEST['goods']))
	{
		$result['result'] = 'false';
		die($json->encode($result));
	}

	$goods = $json->decode($_REQUEST['goods']);

	/* 检查：如果商品有规格，而post的数据没有规格 */
	if (empty($goods->spec) AND empty($goods->quick))
	{
			$result['result']   = 'false';
			$result['message'] = '沒有商品數據';

			die($json->encode($result));
	}

	/* 检查：商品数量是否合法 */
	if (!is_numeric($goods->number) || intval($goods->number) <= 0)
	{
		$result['result']   = 'false';
		$result['message'] = $_LANG['invalid_number'];
	}
	/* 更新：购物车 */
	else
	{

		if(isset($goods->type)&&$goods->type){
			$goods_id_text = $goods->goods_id;
			$goods_spec_text = $goods->spec; //配件属性数组

			$goods_id_list = explode(",",$goods_id_text);
			if (addto_cart($goods->parent, 1, $goods->parentspec, 0)) //插入基件
			{
				if ($_CFG['cart_confirm'] > 2)
				{
					$result['message'] = '';
				}
				else
				{
					$result['message'] = $_CFG['cart_confirm'] == 1 ? 'yes' : 'yes1';
				}
			}
			else
			{

				$result['message']  = $err->last_message();
				$result['result']    = 'false';
				$result['goods_id'] = stripslashes($goods->goods_id);

			}
			foreach($goods_id_list as $key=>$v){ //循环插入配件
				if($v){
					if (addto_cart($v, $goods->number, $goods_spec_text[$key], $goods->parent))
					{
						if ($_CFG['cart_confirm'] > 2)
						{
							$result['message'] = '';
						}
						else
						{
							$result['message'] = $_CFG['cart_confirm'] == 1 ? $_LANG['addto_cart_success_1'] : $_LANG['addto_cart_success_2'];
						}
					}
					else
					{

						$result['message']  = $err->last_message();
						$result['result']    = 'false';
						$result['goods_id'] = stripslashes($goods->goods_id);

					}
				}
			}
		}
		else{

			// 更新：添加到购物车
			if (addto_cart($goods->goods_id, $goods->number, $goods->spec, $goods->parent))
			{
				if ($_CFG['cart_confirm'] > 2)
				{
					$result['message'] = '';
				}
				else
				{
					$result['message'] = $_CFG['cart_confirm'] == 1 ? 'success' : 'success';
				}

			}
			else
			{

				$result['message']  = $err->last_message();
				$result['result']    = 'false';
			}
		}
	}
	die($json->encode($result));
}

/*
 * 添加礼包到购物车
 *
 *    flow.php?action=add_package_to_cart&goods_idlist=["987_0","1000_1"]&attr_list=["987_38055_0","987_3809_0","1000_3853_1","1000_3854_1"]&package_info={"package_id":12,"number":1}
 *
 *  goods_idlist 禮包商品ID數組（每個商品ID后面排序 _0,_1....）
 * 	attr_list 商品對應的屬性數組（格式：商品ID_屬性ID_商品的排序）
 * 	package_info json格式（package_id 禮包ID number 購買數量）
 *
 * */
elseif ($action == 'add_package_to_cart')
{
	$_REQUEST['package_info'] = json_str_iconv($_REQUEST['package_info']);

	$result = array('result' => 'true', 'message' => '');
	$json  = new JSON;

	if (empty($_REQUEST['package_info']))
	{
		$result['result'] = 'false';
		die($json->encode($result));
	}

	$package = $json->decode($_REQUEST['package_info']);

	/* 如果是一步购物，先清空购物车 */
	if ($_CFG['one_step_buy'] == '1')
	{
		clear_cart();
	}

	/* 商品数量是否合法 */
	if (!is_numeric($package->number) || intval($package->number) <= 0)
	{
		$result['result']   = 'false';
		$result['message'] = $_LANG['invalid_number'];
	}
	else
	{

		/* 添加到购物车 */
		if (add_package_to_cart($package->package_id, $package->number,$_REQUEST['goods_idlist'],$_REQUEST['attr_list']))
		{
			if ($_CFG['cart_confirm'] > 2)
			{
				$result['message'] = '';
			}
			else
			{
				$result['message'] = $_CFG['cart_confirm'] == 1 ? $_LANG['addto_cart_success_1'] : $_LANG['addto_cart_success_2'];
			}

		}
		else
		{
			$result['message']    = $err->last_message();
			$result['result']      = 'false';
		}
	}
	die($json->encode($result));
}

/*
 *  刪除購物車商品
 *
 *  rec_id  購物車 rec_id
 *
 *  返回   result (true,false)
 *
 * */

elseif ($action == 'drop_goods')
{
	$json  = new JSON;

	$rec_id = intval($_REQUEST['rec_id']);
	$sql = "select goods_id from ".$ecs->table('cart')." WHERE rec_id = '$rec_id' ";
	flow_hy_cart($rec_id);
	$goods_id = $db->getOne($sql);
	flow_drop_cart_goods($rec_id);
	$sql = "select goods_number,rec_id from ".$GLOBALS['ecs']->table('cart').
		" WHERE session_id = '" .SESS_ID. "' AND goods_id = '$goods_id' ".
		" AND parent_id = 0 " .
		" AND extension_code not like '%package_buy%' and dl_dlsp=1   " .
		" AND rec_type = 'CART_GENERAL_GOODS'";
	$list = $db->getAll($sql);
	foreach ($list as $key=>$value)
	{
		$arr = array();
		$arr[$value['rec_id']] = $value['goods_number'];
		flow_update_cart($arr);
	}


	$sql = "SELECT * FROM ".$ecs->table('cart')." WHERE session_id = '" .SESS_ID. "'  AND parent_id = 0 " .
		" AND extension_code not like '%package_buy%' and dl_dlsp=1   AND zengsong = 0 " .
		" AND rec_type = 'CART_GENERAL_GOODS'";

	$ucart_list = $db->getAll($sql);

	if(!empty($ucart_list))
		foreach ($ucart_list as $key=>$value);
	{
		if(!empty($value['goods_id']))
		{
			$attr_id    = empty($value['goods_attr_id']) ? array() : explode(',', $value['goods_attr_id']);
			if($value['product_id']!=0)
			{
				$sql_sn = "SELECT product_sn,areaid FROM ".$GLOBALS['ecs']->table('products')." WHERE product_id=".$value['product_id'];
				$product_list_p = $GLOBALS['db']->getRow($sql_sn);
				$product_sn = $product_list_p['product_sn'];
				$areaid_p = $product_list_p['areaid'];
			}
			update_cart_volume_price2($value['goods_id'],$areaid_p,$product_sn,$attr_id);
		}
	}
	$result['result']='true';
	die($json->encode($result));

}

/*
 *
 * 更新購物車
 *
 *  將購物車的數据用 表單的形式傳過來
 *
 *  格式  goods_number[rec_id] =  goods_number
 *
 * 返回   result (true,false)
 *
 * */

elseif ($action == 'update_cart')
{
	$json  = new JSON;

	if (isset($_REQUEST['goods_number']) && is_array($_REQUEST['goods_number']))
	{
		//flow_update_cart($_POST['goods_number']);
		$song = array();
		$unsong = array();
		foreach($_REQUEST['goods_number'] as $k=>$v){
			$sql = "select carta_id from ".$GLOBALS['ecs']->table('cart')." where rec_id = $k";
			$rec = $GLOBALS['db']->getOne($sql);
			if(!empty($rec)){ //有赠送商品
				$song[$k] = $v;
			}else{
				$unsong[$k] = $v;
			}
		}
		flow_update_cart_song($song);
		flow_update_cart($unsong);

		$result['result']='true';
	}else{
		$result['result']='false';
	}

	die($json->encode($result));

}
/*
 *  清空購物車
 *
 * 返回   result (true,false)
 * */
elseif ($action == 'clear')
{

	$json  = new JSON;

	$sql = "DELETE FROM " . $GLOBALS['ecs']->table('cart') . " WHERE session_id='" . SESS_ID . "'";
	$GLOBALS['db']->query($sql);

	$result['result']='true';

	die($json->encode($result));
}

/*
 * 查看購物車
 *
 *  返回  goods_list  購物車商品列錶
 *
 *
 * */
elseif($action == 'cart')
{
	$json  = new JSON;

	$cart_goods = get_cart_goods();

	$cart_package_buy = array();
	$cart_package_buy_all = array();

	$cart_package_buy_list = array();
	$cart_package_buy_all_list = array();

	foreach($cart_goods['goods_list'] as $v){
		if($v['extension_code'] == 'package_buy'){
			$cart_package_buy_list[]=$v['goods_id'];
		}
		if($v['extension_code'] == 'package_buy_all'){
			$r['activity_id'] = $v['activity_id'];
			$r['carta_id'] = $v['carta_id'];
			$cart_package_buy_all_list[]=$r;
		}
	}

	foreach($cart_goods['goods_list'] as $k=>$v){
		foreach($cart_package_buy_list as $vs){
			if($v['extension_code'] == 'package_buy'.$vs){
				$cart_package_buy[$v['extension_code']][]=$v;
				unset($cart_goods['goods_list'][$k]);
			}
		}
	}
	foreach($cart_goods['goods_list'] as $k=>$v){
		foreach($cart_package_buy_all_list as $vt){
			if($v['extension_code'] == 'package_buy_all'.$vt['activity_id'] && $vt['carta_id'] == $v['carta_id']){
				$cart_package_buy_all[$v['carta_id']][]=$v;
				unset($cart_goods['goods_list'][$k]);
			}
		}
	}

	foreach($cart_goods['goods_list'] as $k=>$v){
		if($v['extension_code'] == 'package_buy'){
			$cart_goods['goods_list'][$k]['package_goods_list']=$cart_package_buy['package_buy'.$v['goods_id']];
		}
		if($v['extension_code'] == 'package_buy_all'){
			$cart_goods['goods_list'][$k]['package_goods_list']=$cart_package_buy_all[$v['carta_id']];
		}

		if(empty($v['activity_id'])){
			$cart_goods['goods_list'][$k]['act_name'] = '';
		}else{
			$sql = "select act_name from ".$GLOBALS['ecs']->table('favourable_activity')." where act_id = ".$v['activity_id'];
			$cart_goods['goods_list'][$k]['act_name'] =$GLOBALS['db']->getOne($sql);
		}
	}
	$goods = array();
	foreach($cart_goods['goods_list'] as $vc){
		$goods[]=$vc;
	}

	$result['result'] = 'true';
	$result['goods_list'] = $goods;
	$result['total'] = $cart_goods['total'];
	exit(json_encode($result));
}

/*
 * 检测是否有贈品(优惠活动)
*/
elseif ($action == 'check_favourable')
{   
    $json  = new JSON;

	$favourable_list = favourable_list($_SESSION['user_rank']);
	foreach($favourable_list as $k=>$v){
		unset($favourable_list[$k]['buy']);
		foreach($v['goods_list'] as $ke=>$va){
			$favourable_list[$k]['goods_list'][$ke]['goods_thumb_t'] = strval($va['goods_thumb_t']);
			$favourable_list[$k]['goods_list'][$ke]['package_goods_list_goods'] = strval($va['package_goods_list_goods']);
			$favourable_list[$k]['goods_list'][$ke]['canyushu'] = strval($va['canyushu']);
		}
		$favourable_list[$k]['pan_song']=strval($v['pan_song']);
	}
	if(!empty($favourable_list)){
		$result['result'] = 'true';
		$result['favourable_list'] = $favourable_list;
	}else{
		$result['result'] = 'false';
	}

	die($json->encode($result));
}

/*
*
* 检查是否有默认的收货地址
*
 *  返回  result （true，false） consinee 收貨地址列表
*/

elseif($action == 'user_consignee')
{
	$json  = new JSON;
	$result = array('result' => 'true', 'consinee' => '');

	/* 取得购物类型 */
	$flow_type = isset($_SESSION['flow_type']) ? intval($_SESSION['flow_type']) : CART_GENERAL_GOODS;

	if (empty($_SESSION['direct_shopping']) && $_SESSION['user_id'] == 0)
	{
		$result['result'] = false;
		/* 用户没有登录且没有选定匿名购物，转向到登录页面 */
		//ecs_header("Location: flow.php?step=login\n");
		die($json->encode($result));
	}

	if(!empty($_SESSION['flow_consignee'])){
		$flow_consignee=$_SESSION['flow_consignee'];
		$con['address_id']=$flow_consignee['address_id'];
		$con['address_name']=$flow_consignee['address_name'];
		$con['user_id']=$flow_consignee['user_id'];
		$con['consignee']=$flow_consignee['consignee'];
		$con['email']=$flow_consignee['email'];
		$con['country']=$flow_consignee['country'];
		$con['province']=$flow_consignee['province'];
		$con['city']=$flow_consignee['city'];
		$con['district']=$flow_consignee['district'];
		$con['address']=$flow_consignee['address'];
		$con['zipcode']=$flow_consignee['zipcode'];
		$con['tel']=$flow_consignee['tel'];
		$con['mobile']=$flow_consignee['mobile'];
		$con['sign_building']=$flow_consignee['sign_building'];
		$con['best_time']=$flow_consignee['best_time'];
		$result['consinee'] = $con;
	}
	else {
		$consignee_list = get_consignee_lists($_SESSION['user_id']);
		$consignee = get_consignee($_SESSION['user_id']);
		foreach ($consignee_list as $key => $value) {
			if (!check_consignee_info($value, $flow_type)) {
				unset($consignee_list[$key]);
			} else {
				$consignee_list[$key]['country'] = $db->getOne("SELECT region_name FROM " . $ecs->table('region') . " WHERE region_id='" . $value['country'] . "'");

				$consignee_list[$key]['province'] = $db->getOne("SELECT region_name FROM " . $ecs->table('region') . " WHERE region_id='" . $value['province'] . "'");

				$consignee_list[$key]['city'] = $db->getOne("SELECT region_name FROM " . $ecs->table('region') . " WHERE region_id='" . $value['city'] . "'");

				$consignee_list[$key]['district'] = $db->getOne("SELECT region_name FROM " . $ecs->table('region') . " WHERE region_id='" . $value['district'] . "'");

			}
			if ($consignee['address_id'] == $value['address_id']) {
				$_SESSION['flow_consignee'] = $value;
				$consignee_list[$key]['css'] = 1;
			} else {
				unset($consignee_list[$key]);
			}


		}

		if (count($consignee_list) <= 0) {
			/* 如果不完整则转向到收货人信息填写界面 */
			//ecs_header("Location: flow.php?step=consignee\n");
			//exit;
			$consignee_list[0] = $consignee;
			foreach ($consignee_list as $key => $value) {
				if (!check_consignee_info($value, $flow_type)) {
					unset($consignee_list[$key]);
				} else {
					$consignee_list[$key]['country'] = $db->getOne("SELECT region_name FROM " . $ecs->table('region') . " WHERE region_id='" . $value['country'] . "'");

					$consignee_list[$key]['province'] = $db->getOne("SELECT region_name FROM " . $ecs->table('region') . " WHERE region_id='" . $value['province'] . "'");

					$consignee_list[$key]['city'] = $db->getOne("SELECT region_name FROM " . $ecs->table('region') . " WHERE region_id='" . $value['city'] . "'");

					$consignee_list[$key]['district'] = $db->getOne("SELECT region_name FROM " . $ecs->table('region') . " WHERE region_id='" . $value['district'] . "'");

				}
				if ($consignee['address_id'] == $value['address_id']) {
					$_SESSION['flow_consignee'] = $value;
					$consignee_list[$key]['css'] = 1;
				} else {
					unset($consignee_list[$key]);
				}


			}
		}
		foreach ($consignee_list as $v) {
			$result['consinee'] = $v;
		}
	}
	die($json->encode($result));
}

/*
 * 收货人信息
 *
 *  有post数据过来就是修改收货地址，其它的是查看收货地址
 *
 *  返回 result 是否有误  consignee_list =1  数据返回 收货地址列表
 *
 * */
elseif ($action == 'consignee')
{
	$json  = new JSON;

	if (!empty($_REQUEST['consignee_list']))
	{
		/* 取得购物类型 */
		$flow_type = isset($_SESSION['flow_type']) ? intval($_SESSION['flow_type']) : CART_GENERAL_GOODS;

		/*
         * 收货人信息填写界面
         */

		if (isset($_REQUEST['direct_shopping']))
		{
			$_SESSION['direct_shopping'] = 1;
		}
		$result['country_list'] = get_regions();
		/* 取得国家列表、商店所在国家、商店所在国家的省列表 */
		//$smarty->assign('country_list',       get_regions());
		//$smarty->assign('shop_country',       $_CFG['shop_country']);
		//$smarty->assign('shop_province_list', get_regions(1, $_CFG['shop_country']));

		/* 获得用户所有的收货人信息 */
		if ($_SESSION['user_id'] > 0)
		{
			$sql = "SELECT * FROM " . $GLOBALS['ecs']->table('user_address') .
				" WHERE user_id = '$_SESSION[user_id]' ";

			$consignee_list = $GLOBALS['db']->getAll($sql);

			$sql = "select address_id from ".$GLOBALS['ecs']->table('users')." where user_id=".$_SESSION['user_id'];
			$address_id = $GLOBALS['db']->getOne($sql);

			foreach($consignee_list as $k=>$v){
				if($v['address_id'] == $address_id){
					$consignee_list[$k]['default']='1';
				}else{
					$consignee_list[$k]['default']='0';
				}
			}

			if (count($consignee_list) < 5)
			{
				/* 如果用户收货人信息的总数小于 5 则增加一个新的收货人信息 */
				$consignee_list[] = array('country' => $_CFG['shop_country'], 'email' => isset($_SESSION['email']) ? $_SESSION['email'] : '');
			}

		}
		else
		{
			if (isset($_SESSION['flow_consignee'])){
				$consignee_list = array($_SESSION['flow_consignee']);
			}
			else
			{
				$consignee_list[] = array('country' => $_CFG['shop_country']);
			}
		}
		//$smarty->assign('name_of_region',   array($_CFG['name_of_region_1'], $_CFG['name_of_region_2'], $_CFG['name_of_region_3'], $_CFG['name_of_region_4']));
		foreach ($consignee_list as $region_id => $consignee)
		{
			if(!empty($consignee['best_time'])) {
				$bt_list = explode(',', $consignee['best_time']);
				$bt_value = '';
				foreach($bt_list as $btt){
					$bt_value = $bt_value."<li><span>$btt</span></li>";
				}
				$consignee_list[$region_id]['bt_list'] = $bt_value;
			}

			if($consignee['consignee']=="" || empty($consignee['consignee']))
			{
				unset($consignee_list[$region_id]);
			}
		}
		$con = array();
		foreach($consignee_list as $v){
			$con[]=$v;
		}

		//$smarty->assign('email', $_SESSION['email']);
		//$smarty->assign('consignee_list', $consignee_list);

		$result['consignee_list'] = $con;

		/* 取得每个收货地址的省市区列表 */
		$province_list = array();
		$city_list = array();
		$district_list = array();

		foreach ($consignee_list as $region_id => $consignee)
		{

			$consignee['country']  = isset($consignee['country'])  ? intval($consignee['country'])  : 0;
			$consignee['province'] = isset($consignee['province']) ? intval($consignee['province']) : 0;
			$consignee['city']     = isset($consignee['city'])     ? intval($consignee['city'])     : 0;

			$province_list[$region_id] = get_regions(1, $consignee['country']);
			$city_list[$region_id]     = get_regions(2, $consignee['province']);
			$district_list[$region_id] = get_regions(3, $consignee['city']);

		}

		$result['province_list'] = $province_list;
		$result['city_list'] = $city_list;
		$result['district_list'] = $district_list;

		$result['result'] = 'true';

		//$smarty->assign('province_list', $province_list);
		//$smarty->assign('city_list',     $city_list);
		//$smarty->assign('district_list', $district_list);

		/* 返回收货人页面代码 */
		//$smarty->assign('real_goods_count', exist_real_goods(0, $flow_type) ? 1 : 0);

	}
	else
	{
		/*
         * 保存收货人信息
         */
		$consignee = array(
			'address_id'    => empty($_POST['address_id']) ? 0  : intval($_POST['address_id']),
			'consignee'     => empty($_POST['consignee'])  ? '' : trim($_POST['consignee']),
			'country'       => empty($_POST['country'])    ? '' : $_POST['country'],
			'province'      => empty($_POST['province'])   ? '' : $_POST['province'],
			'city'          => empty($_POST['city'])       ? '' : $_POST['city'],
			'district'      => empty($_POST['district'])   ? '' : $_POST['district'],
			'email'         => empty($_POST['email'])      ? ' ' : $_POST['email'],
			'address'       => empty($_POST['address'])    ? '' : $_POST['address'],
			'zipcode'       => empty($_POST['zipcode'])    ? '' : make_semiangle(trim($_POST['zipcode'])),
			'tel'           => empty($_POST['tel'])        ? '' : make_semiangle(trim($_POST['tel'])),
			'mobile'        => empty($_POST['mobile'])     ? '' : make_semiangle(trim($_POST['mobile'])),
			'sign_building' => empty($_POST['sign_building']) ? '' : $_POST['sign_building'],
			'best_time'     => empty($_POST['best_time'])  ? '' : $_POST['best_time'],
		);

		if ($_SESSION['user_id'] > 0)
		{
			//include_once(ROOT_PATH . 'includes/lib_transaction.php');

			/* 如果用户已经登录，则保存收货人信息 */
			$consignee['user_id'] = $_SESSION['user_id'];

			save_consignee($consignee, true);
		}

		/* 保存到session */
		$_SESSION['flow_consignee'] = stripslashes_deep($consignee);

		$result['result'] = 'true';
	}

	die($json->encode($result));
}

/*
 *  配送列錶
 *
 * 返回 shipping 配送列表  arelist 店铺列表 sf_list 顺丰自取点列表
 *
 * */

elseif($action == 'shipping_list'){

	$json  = new JSON;

	$order = flow_order_info();
	/* 取得购物类型 */
	$flow_type = isset($_SESSION['flow_type']) ? intval($_SESSION['flow_type']) : CART_GENERAL_GOODS;

	/* 取得配送列表 */

	$consignee = get_consignee($_SESSION['user_id']);
	$region            = array($consignee['country'], $consignee['province'], $consignee['city'], $consignee['district']);
	$shipping_list     = available_shipping_list($region,$_SESSION['area_rate_id']);


	$cart_weight_price = cart_weight_price($flow_type);
	$insure_disabled   = true;
	$cod_disabled      = true;

	// 查看购物车中是否全为免运费商品，若是则把运费赋为零
	$sql = 'SELECT count(*) FROM ' . $GLOBALS['ecs']->table('cart') . " WHERE `session_id` = '" . SESS_ID. "' AND `extension_code` != 'package_buy' AND `is_shipping` = 0";
	$shipping_count = $GLOBALS['db']->getOne($sql);
	$moren = 0;
	foreach ($shipping_list AS $key => $val)
	{
		$shipping_cfg = unserialize_config($val['configure']);
		$shipping_fee = ($shipping_count == 0 AND $cart_weight_price['free_shipping'] == 1) ? 0 : shipping_fee($val['shipping_code'], unserialize($val['configure']),
			$cart_weight_price['weight'], $cart_weight_price['amount'], $cart_weight_price['number']);

		$shipping_list[$key]['format_shipping_fee'] = price_format($shipping_fee, false);
		$shipping_list[$key]['shipping_fee']        = $shipping_fee;
		$shipping_list[$key]['free_money']          = price_format($shipping_cfg['free_money'], false);
		$shipping_list[$key]['insure_formated']     = strpos($val['insure'], '%') === false ?
			price_format($val['insure'], false) : $val['insure'];


		/* 当前的配送方式是否支持保价 */
		if ($val['shipping_id'] == $order['shipping_id'])
		{
			if($val['shipping_code'] == 'cac')
			{
				$moren =1;
			}elseif($val['shipping_code'] == 'sto_express'){
				$moren = 2;
			}
			$insure_disabled = ($val['insure'] == 0);
			$cod_disabled    = ($val['support_cod'] == 0);
		}
	}

	$arelist = $GLOBALS['db']->getAll("SELECT areaid,areaname FROM ".$GLOBALS['ecs']->table('area')." WHERE AreaExchangeRateId='".$_SESSION['area_rate_id']."'   AND state=1  ");
	//$smarty->assign('arealist', $arelist); //选择哪个店发货

	$sf_list = array();
	/*順豐快遞自取點列表*/
	if(!empty($region[2]))
	{
		$sql=" select region_name from ".$GLOBALS['ecs']->table('region')." where region_id = ".$region[2];
		$r_name = $GLOBALS['db']->getOne($sql);
		$sql="select * from ".$GLOBALS['ecs']->table('shipping_sf')." where region_id = ".$region[1]." and parent_id = ".$region[0]." and region_name = '".$r_name."'";
		$sf_list = $GLOBALS['db']->getAll($sql);
	}
	//$smarty->assign('sf_list',$sf_list);
//var_dump($shipping_list);
	$shipping_listss = array();
	foreach($shipping_list as $v){
		$shipping_listss[]=$v;
	}


	$result['sf_list'] = $sf_list;
	$result['arelist'] = $arelist;
	$result['shipping'] = $shipping_listss;
	$result['result'] = 'true';

	die($json->encode($result));
}

/*
 * 改变配送方式
 *
 *
 * */
elseif ($action == 'select_shipping')
{
	$json = new JSON;
	$result = array('error' => '', 'content' => '', 'need_insure' => 0);

	/* 取得购物类型 */
	$flow_type = isset($_SESSION['flow_type']) ? intval($_SESSION['flow_type']) : CART_GENERAL_GOODS;

	/* 获得收货人信息 */
	$consignee = get_consignee($_SESSION['user_id']);

	/* 对商品信息赋值 */
	$cart_goods = cart_goods($flow_type); // 取得商品列表，计算合计

	if (empty($cart_goods) )
	{
		$result['error'] = $_LANG['no_goods_in_cart'];
	}elseif (!check_consignee_info($consignee, $flow_type))
	{
		$result['error'] = '沒有填寫收貨地址';
	}
	else
	{
		/* 取得购物流程设置 */
		//$smarty->assign('config', $_CFG);

		/* 取得订单信息 */
		$order = flow_order_info();

		$order['shipping_id'] = intval($_REQUEST['shipping']);
		$regions = array($consignee['country'], $consignee['province'], $consignee['city'], $consignee['district']);
		$shipping_info = shipping_area_info($order['shipping_id'], $regions);

		/* 计算订单的费用 */
		//$total = order_fee($order, $cart_goods, $consignee);
		//$smarty->assign('total', $total);

		/* 取得可以得到的积分和现金卷 */
		//$smarty->assign('total_integral', cart_amount(false, $flow_type) - $total['bonus'] - $total['integral_money']);
		//$smarty->assign('total_bonus',    price_format(get_total_bonus(), false));

		/* 团购标志 */
		if ($flow_type == CART_GROUP_BUY_GOODS)
		{
			//$smarty->assign('is_group_buy', 1);
		}

		$result['cod_fee']     = $shipping_info['pay_fee'];
		if (strpos($result['cod_fee'], '%') === false)
		{
			$result['cod_fee'] = price_format($result['cod_fee'], false);
		}
		$result['need_insure'] = ($shipping_info['insure'] > 0 && !empty($order['need_insure'])) ? 1 : 0;
		$result['content']     = $smarty->fetch('library/order_total.lbi');
	}

	echo $json->encode($result);
	exit;
}

/*
 * 支付列表
 *
 * */

elseif($action == 'pay_list'){
	/* 取得订单信息 */
	$order = flow_order_info();
	/* 取得支付列表 */
	if ($order['shipping_id'] == 0)
	{
		$cod        = true;
		$cod_fee    = 0;
	}
	else
	{
		$shipping = shipping_info($order['shipping_id']);
		$cod = $shipping['support_cod'];

		if ($cod)
		{
			/* 如果是团购，且保证金大于0，不能使用货到付款 */
			if ($flow_type == CART_GROUP_BUY_GOODS)
			{
				$group_buy_id = $_SESSION['extension_id'];
				if ($group_buy_id <= 0)
				{
					show_message('error group_buy_id');
				}
				$group_buy = group_buy_info($group_buy_id);
				if (empty($group_buy))
				{
					show_message('group buy not exists: ' . $group_buy_id);
				}

				if ($group_buy['deposit'] > 0)
				{
					$cod = false;
					$cod_fee = 0;

					/* 赋值保证金 */
					$smarty->assign('gb_deposit', $group_buy['deposit']);
				}
			}

			if ($cod)
			{
				$shipping_area_info = shipping_area_info($order['shipping_id'], $region);
				$cod_fee            = $shipping_area_info['pay_fee'];
			}
		}
		else
		{
			$cod_fee = 0;
		}
	}

	// 给货到付款的手续费加<span id>，以便改变配送的时候动态显示
	$payment_list = available_payment_list(1, $cod_fee);

	if(isset($payment_list))
	{
		foreach ($payment_list as $key => $payment)
		{
			if ($payment['is_cod'] == '1')
			{
				$payment_list[$key]['format_pay_fee'] = '<span id="ECS_CODFEE">' . $payment['format_pay_fee'] . '</span>';
			}
			/* 如果有易宝神州行支付 如果订单金额大于300 则不显示 */
			if ($payment['pay_code'] == 'yeepayszx' && $total['amount'] > 300)
			{
				unset($payment_list[$key]);
			}
			/* 如果有余额支付 */
			if ($payment['pay_code'] == 'balance')
			{
				/* 如果未登录，不显示 */
				if ($_SESSION['user_id'] == 0)
				{
					unset($payment_list[$key]);
				}
			}
		}
	}

	$result['result'] = $payment_list;
	$result['return'] = 'true';
	$json = new JSON();
	die($json->encode($result));
}

/*
 * 改变余额
 *
 * 返回 surplus 使用的余额 result 成功与否
 *
 * */

elseif ($action == 'change_surplus')
{
	$json = new JSON();

	$surplus   = floatval($_REQUEST['surplus']);
	$user_info = user_info($_SESSION['user_id']);

	if ($user_info['user_money'] + $user_info['credit_line'] < $surplus)
	{
		$result['result']=false;
		$result['error'] = $_LANG['surplus_not_enough'];
		die($json->encode($result));
	}
	elseif($user_info['dl_money']<$dl_surplus){
		$result['error1'] = $_LANG['surplus_not_enough'];
		$result['result']=false;
		die($json->encode($result));
	}
	else
	{
		/* 取得购物类型 */
		$flow_type = isset($_SESSION['flow_type']) ? intval($_SESSION['flow_type']) : CART_GENERAL_GOODS;

		/* 取得购物流程设置 */
		//$smarty->assign('config', $_CFG);

		/* 获得收货人信息 */
		$consignee = get_consignee($_SESSION['user_id']);

		/* 对商品信息赋值 */
		$cart_goods = cart_goods($flow_type); // 取得商品列表，计算合计

		if (empty($cart_goods)  )
		{
			$result['error'] = $_LANG['no_goods_in_cart'];
			$result['result']=false;
			die($json->encode($result));

		}elseif (!check_consignee_info($consignee, $flow_type))
		{
			$result['error'] = '沒有填寫收貨地址';
			$result['result']=false;
			die($json->encode($result));

		}
		else
		{
			/* 取得订单信息 */
			$order = flow_order_info();
			$order['surplus'] = $surplus;
			/* 计算订单的费用 */
			$total = order_fee($order, $cart_goods, $consignee);
			//$smarty->assign('total', $total);
			$result['surplus'] = $total['surplus'];
			/* 团购标志 */
			if ($flow_type == CART_GROUP_BUY_GOODS)
			{
				//$smarty->assign('is_group_buy', 1);
			}
			$result['result']=true;
			//$result['content'] = $smarty->fetch('library/order_total.lbi');
		}
	}

	die($json->encode($result));
}


/*
 * 用户可以使用的现金券
 *
 * 返回 bonus 用户可用现金卷列表
 *
 * */

elseif ($action == 'bonus')
{
	/* 取得购物类型 */
	$flow_type = isset($_SESSION['flow_type']) ? intval($_SESSION['flow_type']) : CART_GENERAL_GOODS;

	$consignee = get_consignee($_SESSION['user_id']);

	/* 对商品信息赋值 */
	$cart_goods = cart_goods($flow_type); // 取得商品列表，计算合计

	/* 取得订单信息 */
	$order = flow_order_info();
	/* 计算订单的费用 */
	$total = order_fee($order, $cart_goods, $consignee);


	/* 如果使用现金卷，取得用户可以使用的现金卷及用户选择的现金卷 */    // 卡的原因。。。。。。。。。。。后期解决
	if ($flow_type != CART_GROUP_BUY_GOODS && $flow_type != CART_EXCHANGE_GOODS && !empty($_SESSION['user_id']))
	{

		// 取得用户可用现金卷
		$user_bonus = user_bonus($_SESSION['user_id'], $total['goods_price']);
		$result['result'] = true;
		$result['bonus'] = $user_bonus;
	}else{
		$result['result'] = false;
	}

	$json = new JSON();
	die($json->encode($result));
}


/*
 * 改变现金卷
 *
 *
 *
 * */
elseif ($action == 'change_bonus')
{
	$result = array('error' => '', 'content' => '');

	/* 取得购物类型 */
	$flow_type = isset($_SESSION['flow_type']) ? intval($_SESSION['flow_type']) : CART_GENERAL_GOODS;

	/* 获得收货人信息 */
	$consignee = get_consignee($_SESSION['user_id']);

	/* 对商品信息赋值 */
	$cart_goods = cart_goods($flow_type); // 取得商品列表，计算合计

	if (empty($cart_goods)  )
	{
		$result['error'] = $_LANG['no_goods_in_cart'];

	}elseif (!check_consignee_info($consignee, $flow_type))
	{
		$result['error'] = '沒有填寫收貨地址';

	}
	else
	{
		/* 取得购物流程设置 */
		//$smarty->assign('config', $_CFG);

		/* 取得订单信息 */
		$order = flow_order_info();

		$bonus = bonus_info(intval($_GET['bonus']));

		if ((!empty($bonus) && $bonus['user_id'] == $_SESSION['user_id']) || $_GET['bonus'] == 0)
		{
			$order['bonus_id'] = intval($_GET['bonus']);
		}
		else
		{
			$order['bonus_id'] = 0;
			$result['error'] = $_LANG['invalid_bonus'];
		}

		/* 计算订单的费用 */
		$total = order_fee($order, $cart_goods, $consignee);
		//$smarty->assign('total', $total);

		/* 团购标志 */
		/*if ($flow_type == CART_GROUP_BUY_GOODS)
		{
			$smarty->assign('is_group_buy', 1);
		}*/

		//$result['content'] = $smarty->fetch('library/order_total.lbi');
	}

	$json = new JSON();
	die($json->encode($result));
}

/*
 * 订单费用统计
 *
 * shipping_id 配送ID bonus_id 现金券ID pay_id 支付ID surplus 要使用余额
 *
 * 返回 订单费全部费用的详细信息
 *
 * */
elseif ($action == 'order_fee'){
	/* 取得购物类型 */
	$flow_type = isset($_SESSION['flow_type']) ? intval($_SESSION['flow_type']) : CART_GENERAL_GOODS;

	$consignee = get_consignee($_SESSION['user_id']);

	/* 对商品信息赋值 */
	$cart_goods = cart_goods($flow_type); // 取得商品列表，计算合计

	/* 取得订单信息 */
	$order = flow_order_info();

	if($_REQUEST['shipping_id']){
		$order['shipping_id'] = $_REQUEST['shipping_id'];
	}
	if($_REQUEST['bonus_id']){
		$order['bonus_id'] = $_REQUEST['bonus_id'];
	}
	if($_REQUEST['surplus']){
		$order['surplus'] = $_REQUEST['surplus'];
	}
	if($_REQUEST['pay_id']){
		$order['pay_id'] = $_REQUEST['pay_id'];
	}


	/* 计算订单的费用 */
	$total = order_fee($order, $cart_goods, $consignee);

	$result['data'] = $total;
	$result['result'] = 'true';
	$json = new JSON();
	die($json->encode($result));
}

/*------------------------------------------------------ */
//-- 完成所有订单操作，提交到数据库
/*------------------------------------------------------ */
elseif ($action == 'done')
{
	$json = new JSON();
	/* 取得购物类型 */
	$flow_type = isset($_SESSION['flow_type']) ? intval($_SESSION['flow_type']) : CART_GENERAL_GOODS;

	/* 检查购物车中是否有商品 */
	$sql = "SELECT COUNT(*) FROM " . $ecs->table('cart') .
		" WHERE session_id = '" . SESS_ID . "' " .
		"AND parent_id = 0 AND is_gift = 0 AND rec_type = '$flow_type'";
	if ($db->getOne($sql) == 0)
	{
		$result['result'] = false;

		die($json->encode($result));
	}

	//更新购物车参与活动ID
	$sql = "SELECT * FROM ". $ecs->table('cart') .
		" WHERE session_id = '" . SESS_ID . "' " .
		"AND parent_id = 0 AND is_gift = 0 AND rec_type = '$flow_type'  AND  carta_id<>0";
	$updatecart = $db->getAll($sql);

	foreach ($updatecart as $uk=>$uv)
	{
		$sql = "SELECT act_id FROM ".$ecs->table('cart_activity')." where recs_id in(" . $uv['carta_id'] . ") ";
		$act_id_list = $db->getAll($sql);
		$act_id_lists =  array();
		foreach ($act_id_list as $kk=>$kv)
		{
			$act_id_lists[$kk] = $kv['act_id'];
		}
		$act_id_lists = array_unique($act_id_lists);
		$act_id_string = implode(',', $act_id_lists);
		$carta_id_list = explode(',',$uv['carta_id']);

		$carta_id_list = array_unique($carta_id_list);
		$carta_id_string = implode(',', $carta_id_list);
		$sql = "UPDATE " . $GLOBALS['ecs']->table('cart') . " SET  activity_id = '$act_id_string' ,carta_id='$carta_id_string' "  .
			" WHERE rec_id=".$uv['rec_id'];
		$GLOBALS['db']->query($sql);
	}

	//更新购物车参与活动ID

	/* 检查商品库存 */
	/* 如果使用库存，且下订单时减库存，则减少库存 */
	if ($_CFG['use_storage'] == '1' && $_CFG['stock_dec_time'] == SDT_PLACE)
	{
		$cart_goods_stock = get_cart_goods();
		$_cart_goods_stock = array();
		foreach ($cart_goods_stock['goods_list'] as $value)
		{
			$_cart_goods_stock[$value['rec_id']] = $value['goods_number'];
		}
		flow_cart_stock($_cart_goods_stock);
		unset($cart_goods_stock, $_cart_goods_stock);
	}

	/*
     * 检查用户是否已经登录
     * 如果用户已经登录了则检查是否有默认的收货地址
     * 如果没有登录则跳转到登录和注册页面
     */
	if (empty($_SESSION['direct_shopping']) && $_SESSION['user_id'] == 0)
	{
		/* 用户没有登录且没有选定匿名购物，转向到登录页面 */
		$result['result'] = false;

		die($json->encode($result));
	}

	$consignee = get_consignee($_SESSION['user_id']);

	/* 检查收货人信息是否完整 */
	if (!check_consignee_info($consignee, $flow_type))
	{
		/* 如果不完整则转向到收货人信息填写界面 */
		$result['result'] = false;

		die($json->encode($result));
	}
	if(empty($_POST['payment']))
	{
		//show_message('請選擇支付方式');
		$result['result'] = false;

		die($json->encode($result));
	}
	if(!empty($_POST['shipping']))
	{
		$sql = "SELECT shipping_code FROM ".$ecs->table('shipping')." WHERE shipping_id=".$_POST['shipping'];

		$code_shipping = $db->getOne($sql);
		$sf_id=0;
		if($code_shipping=='cac'){
			if(empty($_POST['areaname']))
			{
				//show_message('請選擇取貨店鋪');
				$result['result'] = false;

				die($json->encode($result));
			}
		}elseif($code_shipping=='sto_express'){
			$sf_id=$_POST['sf'];
		}
	}
	$_POST['how_oos'] = isset($_POST['how_oos']) ? intval($_POST['how_oos']) : 0;
	$_POST['card_message'] = isset($_POST['card_message']) ? htmlspecialchars($_POST['card_message']) : '';
	$_POST['inv_type'] = !empty($_POST['inv_type']) ? htmlspecialchars($_POST['inv_type']) : '';
	$_POST['inv_payee'] = isset($_POST['inv_payee']) ? htmlspecialchars($_POST['inv_payee']) : '';
	$_POST['inv_content'] = isset($_POST['inv_content']) ? htmlspecialchars($_POST['inv_content']) : '';
	$_POST['postscript'] = isset($_POST['postscript']) ? htmlspecialchars($_POST['postscript']) : ''; //订单附言



	$order = array(
		'shipping_id'     => intval($_POST['shipping']),
		'pay_id'          => intval($_POST['payment']),
		'pack_id'         => isset($_POST['pack']) ? intval($_POST['pack']) : 0,
		'card_id'         => isset($_POST['card']) ? intval($_POST['card']) : 0,
		'card_message'    => trim($_POST['card_message']),
		'surplus'         => isset($_POST['surplus']) ? floatval($_POST['surplus']) : 0.00,
		'dl_surplus'      => isset($_POST['dl_surplus']) ? floatval($_POST['dl_surplus']) : 0.00,
		'integral'        => isset($_POST['integral']) ? intval($_POST['integral']) : 0,
		'bonus_id'        => isset($_POST['bonus']) ? intval($_POST['bonus']) : 0,
		'need_inv'        => empty($_POST['need_inv']) ? 0 : 1,
		'inv_type'        => $_POST['inv_type'],
		'inv_payee'       => trim($_POST['inv_payee']),
		'inv_content'     => $_POST['inv_content'],
		'postscript'      => trim($_POST['postscript']),
		'how_oos'         => '等待所有商品備齊後再發',
		'need_insure'     => isset($_POST['need_insure']) ? intval($_POST['need_insure']) : 0,
		'user_id'         => $_SESSION['user_id'],
		'add_time'        => gmtime(),
		'areaid'        => $_POST['areaname'],
		'order_status'    => OS_UNCONFIRMED,
		'shipping_status' => SS_UNSHIPPED,
		'pay_status'      => PS_UNPAYED,
		'cart_rate'       =>$_SESSION['area_rate_id'],
		'agency_id'       => get_agency_by_regions(array($consignee['country'], $consignee['province'], $consignee['city'], $consignee['district'])),
		'shipping_sf'     =>$sf_id
	);

	/* 扩展信息 */
	if (isset($_SESSION['flow_type']) && intval($_SESSION['flow_type']) != CART_GENERAL_GOODS)
	{
		$order['extension_code'] = $_SESSION['extension_code'];
		$order['extension_id'] = $_SESSION['extension_id'];
	}
	else
	{
		$order['extension_code'] = '';
		$order['extension_id'] = 0;
	}

	/* 检查积分余额是否合法 */
	$user_id = $_SESSION['user_id'];
	if ($user_id > 0)
	{
		$user_info = user_info($user_id);

		$order['surplus'] = min($order['surplus'], $user_info['user_money'] + $user_info['credit_line']);
		if ($order['surplus'] < 0)
		{
			$order['surplus'] = 0;
		}

		// 查询用户有多少积分
		$flow_points = flow_available_points();  // 该订单允许使用的积分
		$user_points = $user_info['pay_points']; // 用户的积分总数

		$order['integral'] = min($order['integral'], $user_points, $flow_points);
		if ($order['integral'] < 0)
		{
			$order['integral'] = 0;
		}
	}
	else
	{
		$order['surplus']  = 0;
		$order['integral'] = 0;
	}

	/* 检查现金卷是否存在 */
	if ($order['bonus_id'] > 0)
	{
		$bonus = bonus_info($order['bonus_id']);

		if (empty($bonus) || $bonus['user_id'] != $user_id || $bonus['order_id'] > 0 || $bonus['min_goods_amount'] > cart_amount(true, $flow_type))
		{
			$order['bonus_id'] = 0;
		}
	}
	elseif (isset($_POST['bonus_sn']))
	{
		$bonus_sn = trim($_POST['bonus_sn']);
		$bonus = bonus_info(0, $bonus_sn);
		$now = gmtime();
		if (empty($bonus) || $bonus['user_id'] > 0 || $bonus['order_id'] > 0 || $bonus['min_goods_amount'] > cart_amount(true, $flow_type) || $now > $bonus['use_end_date'])
		{
		}
		else
		{
			if ($user_id > 0)
			{
				$sql = "UPDATE " . $ecs->table('user_bonus') . " SET user_id = '$user_id' WHERE bonus_id = '$bonus[bonus_id]' LIMIT 1";
				$db->query($sql);
			}
			$order['bonus_id'] = $bonus['bonus_id'];
			$order['bonus_sn'] = $bonus_sn;
		}
	}

	/* 订单中的商品 */
	$cart_goods = cart_goods($flow_type);

	if (empty($cart_goods))
	{
		show_message($_LANG['no_goods_in_cart'], $_LANG['back_home'], './', 'warning');
	}

	/* 检查商品总额是否达到最低限购金额 */
	if ($flow_type == CART_GENERAL_GOODS && cart_amount(true, CART_GENERAL_GOODS) < $_CFG['min_goods_amount'])
	{
		show_message(sprintf($_LANG['goods_amount_not_enough'], price_format($_CFG['min_goods_amount'], false)));
	}

	/* 收货人信息 */
	foreach ($consignee as $key => $value)
	{
		$order[$key] = addslashes($value);
	}

	/* 判断是不是实体商品 */
	foreach ($cart_goods AS $val)
	{
		/* 统计实体商品的个数 */
		if ($val['is_real'])
		{
			$is_real_good=1;
		}
	}
	if(isset($is_real_good))
	{
		$sql="SELECT shipping_id FROM " . $ecs->table('shipping') . " WHERE shipping_id=".$order['shipping_id'] ." AND enabled =1";
		if(!$db->getOne($sql))
		{
			show_message($_LANG['flow_no_shipping']);
		}
	}
	/* 订单中的总额 */
	$total = order_fee($order, $cart_goods, $consignee);
	$order['bonus']        = $total['bonus'];
	$order['goods_amount'] = $total['goods_price'];
	$order['discount']     = $total['discount'];
	$order['surplus']      = $total['surplus'];
	$order['tax']          = $total['tax'];

	// 购物车中的商品能享受现金卷支付的总额
	$discount_amout = compute_discount_amount();
	// 现金卷和积分最多能支付的金额为商品总额
	$temp_amout = $order['goods_amount'] - $discount_amout;
	if ($temp_amout <= 0)
	{
		$order['bonus_id'] = 0;
	}

	/* 配送方式 */
	if ($order['shipping_id'] > 0)
	{
		$shipping = shipping_info($order['shipping_id']);
		$order['shipping_name'] = addslashes($shipping['shipping_name']);
	}
	$order['shipping_fee'] = $total['shipping_fee'];
	$order['insure_fee']   = $total['shipping_insure'];

	/* 支付方式 */
	if ($order['pay_id'] > 0)
	{
		$payment = payment_info($order['pay_id']);
		$pay_code = $db->getOne("SELECT pay_code FROM ".$ecs->table('payment')." WHERE pay_id=".intval($_POST['payment']));
		if($pay_code=='bank')
		{
			$order['pay_name'] = addslashes($payment['pay_name']).'_'.$_SESSION['area_rate_id'];
		}else
		{
			$order['pay_name'] = addslashes($payment['pay_name']);
		}

	}
	$order['pay_fee'] = $total['pay_fee'];
	$order['cod_fee'] = $total['cod_fee'];

	/* 商品包装 */
	if ($order['pack_id'] > 0)
	{
		$pack               = pack_info($order['pack_id']);
		$order['pack_name'] = addslashes($pack['pack_name']);
	}
	$order['pack_fee'] = $total['pack_fee'];

	/* 祝福贺卡 */
	if ($order['card_id'] > 0)
	{
		$card               = card_info($order['card_id']);
		$order['card_name'] = addslashes($card['card_name']);
	}
	$order['card_fee']      = $total['card_fee'];

	$order['order_amount']  = number_format($total['amount'], 2, '.', '');

	/* 如果全部使用余额支付，检查余额是否足够 */
	if ($payment['pay_code'] == 'balance' && $order['order_amount'] > 0)
	{
		if($order['surplus'] >0) //余额支付里如果输入了一个金额
		{
			$order['order_amount'] = $order['order_amount'] + $order['surplus'];
			$order['surplus'] = 0;
		}
		if ($order['order_amount'] > ($user_info['user_money'] + $user_info['credit_line']))
		{
			show_message($_LANG['balance_not_enough']);
		}
		else
		{
			$order['surplus'] = $order['order_amount'];
			$order['order_amount'] = 0;
		}
	}

	/* 如果订单金额为0（使用余额或积分或现金卷支付），修改订单状态为已确认、已付款 */
	if ($order['order_amount'] <= 0)
	{
		$order['order_status'] = OS_CONFIRMED;
		$order['confirm_time'] = gmtime();
		$order['pay_status']   = PS_PAYED;
		$order['pay_time']     = gmtime();
		$order['order_amount'] = 0;
	}

	$order['integral_money']   = $total['integral_money'];
	$order['integral']         = $total['integral'];

	if ($order['extension_code'] == 'exchange_goods')
	{
		$order['integral_money']   = 0;
		$order['integral']         = $total['exchange_integral'];
	}

	$order['from_ad']          = !empty($_SESSION['from_ad']) ? $_SESSION['from_ad'] : '0';
	$order['referer']          = !empty($_SESSION['referer']) ? addslashes($_SESSION['referer']) : '本站';

	/* 记录扩展信息 */
	if ($flow_type != CART_GENERAL_GOODS)
	{
		$order['extension_code'] = $_SESSION['extension_code'];
		$order['extension_id'] = $_SESSION['extension_id'];
	}

	//绑定推荐人
	/*if(!empty($_POST['parent_name'])){
        $parent = $db->getRow("select user_id,parent_id,user_rank  from ".$ecs->table('users')." where user_name = '".$_POST['parent_name']."' or email = '".$_POST['parent_name']."' or home_phone='".$_POST['parent_name']."' or mobile_phone='".$_POST['parent_name']."'");
        if(!empty($parent['user_id']) && !empty($user_id)) {
            if(!empty($parent['parent_id'])){
                if($parent['parent_id'] !=$user_id){

                    $sql = "UPDATE " . $ecs->table('users') . " SET parent_id = ".$parent['user_id']." WHERE user_id = $user_id";
                    $db->query($sql);
                }
            }else{
                $sql = "UPDATE " . $ecs->table('users') . " SET parent_id = ".$parent['user_id']." WHERE user_id = $user_id";
                $db->query($sql);
            }
        }
    }*/

	$affiliate = unserialize($_CFG['affiliate']);
	if(isset($affiliate['on']) && $affiliate['on'] == 1 && $affiliate['config']['separate_by'] == 1)
	{
		//推荐订单分成
		if(!empty($_POST['parent_id']) || !empty($_POST['parent_name'])){
			if(!empty($_POST['parent_id'])){
				$parent_id = intval($_POST['parent_id']);
			}
			if(!empty($_POST['parent_name'])){
				$parent_id = $db->getOne("select user_id from ".$ecs->table('users')." where user_name = '".$_POST['parent_name']."' or email = '".$_POST['parent_name']."' or home_phone='".$_POST['parent_name']."' or mobile_phone='".$_POST['parent_name']."'");
			}
		}else{
			$parent_id = get_affiliate();
		}
		if($user_id == $parent_id)
		{
			$parent_id = 0;
		}
	}
	elseif(isset($affiliate['on']) && $affiliate['on'] == 1 && $affiliate['config']['separate_by'] == 0)
	{
		//推荐注册分成
		$parent_id = 0;
	}
	else
	{
		//分成功能关闭
		$parent_id = 0;
	}
	$order['parent_id'] = $parent_id;

	/* 插入订单表 */
	$error_no = 0;
	do
	{
		$order['order_sn'] = get_order_sn(); //获取新订单号
		$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('order_info'), $order, 'INSERT');

		$error_no = $GLOBALS['db']->errno();

		if ($error_no > 0 && $error_no != 1062)
		{
			die($GLOBALS['db']->errorMsg());
		}
	}
	while ($error_no == 1062); //如果是订单号重复则重新提交数据

	$new_order_id = $db->insert_id();
	$order['order_id'] = $new_order_id;

	$sql = "SELECT * FROM" .$ecs->table('cart'). " WHERE session_id = '".SESS_ID."' and carta_id>0 ";

	$list = $db->getAll($sql);
	if(!empty($list))
	{
		foreach ($list as $key=>$value)
		{

			$sql = "SELECT * FROM ".$ecs->table('cart_activity')." WHERE recs_id in(".$value['carta_id'].")";
			$cart_activitys = $db->getAll($sql);
			$string_c = '';
			if($value['zengsong']==5)
			{
				$sql = "SELECT goods_price FROM ".$ecs->table('cart'). " WHERE session_id = '".SESS_ID."' and goods_price>0 and carta_id=".$value['carta_id'];
				$price_huo = $db->getOne($sql);
			}
			foreach ($cart_activitys as $k=>$v)
			{
				if($value['zengsong']==5)
				{
					$string_c = $string_c.$v['act_id'].":".$v['buy'].'-'.$price_huo.',';
				}else
				{
					$string_c = $string_c.$v['act_id'].":".$v['buy'].'-'.$v['song'].',';
				}

			}
			$string_c=substr($string_c,0,-1);
			$sql = "UPDATE ". $ecs->table('cart') ." SET activity_id='$string_c' WHERE rec_id=".$value['rec_id'];
			$db->query($sql);
		}
	}

	/* 插入订单商品 */
	$sql = "INSERT INTO " . $ecs->table('order_goods') . "( " .
		"order_id, goods_id, goods_name, goods_sn, product_id, goods_number, market_price, ".
		"goods_price, goods_attr, is_real, extension_code, parent_id, is_gift, goods_attr_id,suppliers_id,fen_cheng,areaid, extension_id,comfirm_goods_number,fuwu,zengsong,activity_id,activity_p) ".
		" SELECT '$new_order_id', goods_id, goods_name, goods_sn, product_id, goods_number, market_price, ".
		"goods_price, goods_attr, is_real, extension_code, parent_id, is_gift, goods_attr_id,suppliers_id,fen_cheng,areaid, extension_id,goods_number,fuwu,zengsong,activity_id, carta_id".
		" FROM " .$ecs->table('cart') .
		" WHERE session_id = '".SESS_ID."' AND rec_type = '$flow_type'";
	$db->query($sql);

	$sql = "SELECT * FROM ". $ecs->table('order_goods') . " WHERE order_id =".$new_order_id." AND zengsong=0 ";
	$goods_list_c = $db->getAll($sql);
	foreach ($goods_list_c as $gk=>$gv)
	{
		$sql = "SELECT rec_id FROM ".$ecs->table('cart')." WHERE session_id = '".SESS_ID."' AND zengsong=0 AND goods_id=".$gv['goods_id']." AND goods_attr_id='".$gv['goods_attr_id']."' ";
		$cart_id = $db->getOne($sql);
		$sql = "SELECT * FROM ".$ecs->table('cart_activity')." WHERE session_id = '".SESS_ID."'  AND recs_id in(".$gv['activity_p'].") ";
		//查询活动表是否有商品参与活动，要更新到订单货品表里
		$cart_activity_list = $db->getAll($sql);
		$cart_string = '';
		foreach ($cart_activity_list as $cak=>$cav)
		{
			$song_string = unserialize($cav['buy_goods_id']);

			foreach ($song_string as $sk=>$sv)
			{
				if($sv['rec_id'] == $cart_id)
				{

					$cart_string = $cart_string.$sv['ysong'].',';//链接划出赠送数量字符串

				}
			}
		}

		$cart_string=substr($cart_string,0,-1);

		$sql = "UPDATE " . $GLOBALS['ecs']->table('order_goods') . " SET  yi_song = '$cart_string' "  .
			" WHERE rec_id=".$gv['rec_id'];//更新划出数量

		$GLOBALS['db']->query($sql);
	}
	$sql = "SELECT * FROM ". $ecs->table('order_goods') . " WHERE order_id =".$new_order_id." AND zengsong = 3 ";
	$goods_zs = $db->getAll($sql);
	foreach ($goods_zs as $zk=>$zv)
	{
		$sql = "UPDATE " . $GLOBALS['ecs']->table('order_goods') . " SET  zengsong=2"  .
			" WHERE rec_id=".$zv['rec_id'];//更新划出数量

		$GLOBALS['db']->query($sql);
	}
	$sql = "SELECT * FROM ". $ecs->table('order_goods') . " WHERE order_id =".$new_order_id." AND zengsong != 0 ";
	$goods_list_c = $db->getAll($sql);
	foreach ($goods_list_c as $gk=>$gv)
	{
		$sql = "UPDATE " . $GLOBALS['ecs']->table('order_goods') . " SET  yi_song =".$gv['goods_number']  .
			" WHERE rec_id=".$gv['rec_id'];//更新划出数量

		$GLOBALS['db']->query($sql);
	}

	/* 插入订单商品 */
	/*$sql = "INSERT INTO " . $ecs->table('order_goods') . "( " .
                "order_id, goods_id, goods_name, goods_sn, product_id, goods_number, market_price, ".
                "goods_price, goods_attr, is_real, extension_code, parent_id, is_gift, goods_attr_id,suppliers_id,fen_cheng,areaid, extension_id,comfirm_goods_number,fuwu,zengsong,activity_id) ".
            " SELECT '$new_order_id', goods_id, goods_name, goods_sn, product_id, goods_number, market_price, ".
                "goods_price, goods_attr, is_real, extension_code, parent_id, is_gift, goods_attr_id,suppliers_id,fen_cheng,areaid, extension_id,goods_number,fuwu,zengsong,activity_id ".
            " FROM " .$ecs->table('cart') .
            " WHERE session_id = '".SESS_ID."' AND rec_type = '$flow_type'";
    $db->query($sql);*/

	/*打印小票*/
	$receipt['receipt_sn'] = $order['order_sn'];
	$receipt['order_id'] = $new_order_id;
	$receipt['return_order_id'] = 0;
	$receipt['discount'] = $discount;
	$receipt['money_paid'] = 0; //价格在付款修改
	$receipt['pay_detail'] = "网站";
	$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('receipt'), $receipt, 'INSERT');
	/*打印小票*/
	/* 修改拍卖活动状态 */
	if ($order['extension_code']=='auction')
	{
		$sql = "UPDATE ". $ecs->table('goods_activity') ." SET is_finished='2' WHERE act_id=".$order['extension_id'];
		$db->query($sql);
	}

	/* 处理余额、积分、现金卷 */
	if ($order['user_id'] > 0 && $order['surplus'] > 0)
	{
		log_account_change($order['user_id'], $order['surplus'] * (-1), 0, 0, 0, sprintf($_LANG['pay_order'], $order['order_sn']));
	}
	if ($order['user_id'] > 0 && $order['dl_surplus'] > 0)
	{
		$user_moneys = $order['dl_surplus'] * (-1);
		/* 插入帐户变动记录 */
		$account_log = array(
			'user_id'       => $order['user_id'],
			'user_money'    => $user_moneys,
			'frozen_money'  => 0,
			'rank_points'   => 0,
			'pay_points'    => 0,
			'change_time'   => gmtime(),
			'change_desc'   => '支付訂單 '.$order['order_sn'].' 加盟金',
			'change_type'   => 88
		);
		$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('account_log'), $account_log, 'INSERT');

		/* 更新用户信息 */
		$sql = "UPDATE " . $GLOBALS['ecs']->table('users') . " SET dl_money = dl_money + ('$user_moneys') ". " WHERE user_id = '".$order['user_id']."' LIMIT 1";

		$GLOBALS['db']->query($sql);
	}
	if ($order['user_id'] > 0 && $order['integral'] > 0)
	{
		log_account_change($order['user_id'], 0, 0, 0, $order['integral'] * (-1), sprintf($_LANG['pay_order'], $order['order_sn']));
	}


	if ($order['bonus_id'] > 0 && $temp_amout > 0)
	{
		use_bonus($order['bonus_id'], $new_order_id);
	}

	/* 如果使用库存，且下订单时减库存，则减少库存 */
	if ($_CFG['use_storage'] == '1' && $_CFG['stock_dec_time'] == SDT_PLACE)
	{
		change_order_goods_storage($order['order_id'], true, SDT_PLACE);
	}

	/* 给商家发邮件 */
	/* 增加是否给客服发送邮件选项 */
	if ($_CFG['send_service_email'] && $_CFG['service_email'] != '')
	{
		$order['user_area'] = $GLOBALS['db']->getOne("select a.areaname from ".$GLOBALS['ecs']->table('area')." as a, ".$GLOBALS['ecs']->table('users')." as u where a.areaid = u.areaid and u.user_id = ".$order['user_id']);
		$tpl = get_mail_template('remind_of_new_order');
		if($order['shipping_name'] == '到當地門市取貨')
		{
			$sql = "SELECT areaname FROM ".$ecs->table('area')." WHERE areaid=".$order['areaid'];
			$areaname = $GLOBALS['db']->getOne($sql);
			$order['areaname'] = $areaname;
		}
		//$smarty->assign('order', $order);
		//$smarty->assign('goods_list', $cart_goods);
		//$smarty->assign('shop_name', $_CFG['shop_name']);
		//$smarty->assign('send_date', date($_CFG['time_format']));
		//$content = $smarty->fetch('str:' . $tpl['template_content']);
		//send_mail($_CFG['shop_name'], $_CFG['service_email'], $tpl['template_subject'], $content, $tpl['is_html']);

		$order['formated_add_time'] = local_date($GLOBALS['_CFG']['time_format'], $order['add_time']);
		// $content1 = $smarty->fetch('str:' .'親愛的'.$order['consignee'].'，妳好！ 我們已經收到您於 '.$order['formated_add_time'].' 提交的訂單，該訂單編號為：'.$order['order_sn'].' 請記住這個編號以便日後的查詢。'.$_CFG['shop_name'].date($_CFG['time_format']));
		send_mail($order['consignee'], trim($order['email']), '訂單確認', '親愛的'.$order['consignee'].'，妳好！ 我們已經收到您於 '.$order['formated_add_time'].' 提交的訂單，該訂單編號為：'.$order['order_sn'].' 請記住這個編號以便日後的查詢。'.$_CFG['shop_name'].date($_CFG['time_format']), $tpl['is_html']);

	}

	/* 如果需要，发短信 */
	if ($_CFG['sms_order_placed'] == '1' && $_CFG['sms_shop_mobile'] != '')
	{
		include_once('includes/cls_sms.php');
		$sms = new sms();
		$msg = $order['pay_status'] == PS_UNPAYED ?
			$_LANG['order_placed_sms'] : $_LANG['order_placed_sms'] . '[' . $_LANG['sms_paid'] . ']';
		$sms->send($_CFG['sms_shop_mobile'], sprintf($msg, $order['consignee'], $order['tel']),'', 13,1);

	}

	/* 如果订单金额为0 处理虚拟卡 */
	if ($order['order_amount'] <= 0)
	{
		$sql = "SELECT goods_id, goods_name, goods_number AS num FROM ".
			$GLOBALS['ecs']->table('cart') .
			" WHERE is_real = 0 AND extension_code = 'virtual_card'".
			" AND session_id = '".SESS_ID."' AND rec_type = '$flow_type'";

		$res = $GLOBALS['db']->getAll($sql);

		$virtual_goods = array();
		foreach ($res AS $row)
		{
			$virtual_goods['virtual_card'][] = array('goods_id' => $row['goods_id'], 'goods_name' => $row['goods_name'], 'num' => $row['num']);
		}

		if ($virtual_goods AND $flow_type != CART_GROUP_BUY_GOODS)
		{
			/* 虚拟卡发货 */
			if (virtual_goods_ship($virtual_goods,$msg, $order['order_sn'], true))
			{
				/* 如果没有实体商品，修改发货状态，送积分和现金卷 */
				$sql = "SELECT COUNT(*)" .
					" FROM " . $ecs->table('order_goods') .
					" WHERE order_id = '$order[order_id]' " .
					" AND is_real = 1";
				if ($db->getOne($sql) <= 0)
				{
					/* 修改订单状态 */
					update_order($order['order_id'], array('shipping_status' => SS_SHIPPED, 'shipping_time' => gmtime()));

					/* 如果订单用户不为空，计算积分，并发给用户；发现金卷 */
					if ($order['user_id'] > 0)
					{
						/* 取得用户信息 */
						$user = user_info($order['user_id']);

						/* 计算并发放积分 */
						$integral = integral_to_give($order);
						log_account_change($order['user_id'], 0, 0, intval($integral['rank_points']), intval($integral['custom_points']), sprintf($_LANG['order_gift_integral'], $order['order_sn']));

						/* 发放现金卷 */
						send_order_bonus($order['order_id']);
					}
				}
			}
		}

	}

	/* 清空购物车 */
	clear_cart($flow_type);
	/* 清除缓存，否则买了商品，但是前台页面读取缓存，商品数量不减少 */
	clear_all_files();

	/* 插入支付日志 */
	$order['log_id'] = insert_pay_log($new_order_id, $order['order_amount'], PAY_ORDER);

	/* 取得支付信息，生成支付代码 */
	if ($order['order_amount'] > 0)
	{
		$payment = payment_info($order['pay_id'],$_SESSION['area_rate_id']);

		include_once('includes/modules/payment/' . $payment['pay_code'] . '.php');

		$pay_obj    = new $payment['pay_code'];

		$pay_online = $pay_obj->get_code($order, unserialize_config($payment['pay_config']));
		$pay_name= explode('_', $order['pay_name']);
		$order['pay_name'] = $pay_name[0];
		$order['pay_desc'] = $payment['pay_desc'];

		//$smarty->assign('pay_online', $pay_online);
	}
	if(!empty($order['shipping_name']))
	{
		$order['shipping_name']=trim(stripcslashes($order['shipping_name']));
	}

	/* 订单信息 */
	//$smarty->assign('order',      $order);
	//$smarty->assign('total',      $total);
	//$smarty->assign('goods_list', $cart_goods);
	//$smarty->assign('order_submit_back', sprintf($_LANG['order_submit_back'], $_LANG['back_home'], $_LANG['goto_user_center'])); // 返回提示

	//user_uc_call('add_feed', array($order['order_id'], BUY_GOODS)); //推送feed到uc
	unset($_SESSION['flow_consignee']); // 清除session中保存的收货人信息
	unset($_SESSION['flow_order']);
	unset($_SESSION['direct_shopping']);

	$result['result'] = 'true';
	$result['data'] = $order;

	die($json->encode($result));
}

/* 验证现金卷序列号 */
elseif ($action == 'validate_bonus')
{
	$bonus_sn = trim($_REQUEST['bonus_sn']);
	if (!empty($bonus_sn))
	{
		$bonus = bonus_info(0, $bonus_sn);
		if(!empty($bonus)){
			$result = array('result' => 'true', 'bonus' => $bonus);
		}else{
			$result = array('result' => 'false');
		}
	}
	else
	{
		$result = array('result' => 'false');
	}


	$json = new JSON();
	die($json->encode($result));
}


/*优惠结算（選擇優惠活動後在結算請選擇滿足條件優惠套餐,一件貨品只能參與一個套餐）
 * */
elseif($action == 'discount'){

	$json  = new JSON;
	/* 取得商品列表，计算合计 */
	$cart_goods = get_cart_goods();

	$cart_goods_list = $cart_goods['goods_list'];

	//star 查询购物车是否有买几活动
	$sql = "SELECT * FROM " . $GLOBALS['ecs']->table('favourable_activity') .
	" where act_type >2 and ".gmtime()." >= start_time and ".gmtime()." <= end_time ORDER BY sort_order ASC,end_time DESC";

	$res = $GLOBALS['db']->query($sql);

	$list = array();
	$favourable_lists = array();
	$j=1;
	while ($row = $db->fetchRow($res)) {

		$user_ranklist = explode(',', $row['user_rank']);
		$puser = 0;
		foreach ($user_ranklist as $kk=>$vv)
		{
			if($vv == $_SESSION['user_rank'])
			{
				$puser = 1;
			}
		}
		if($puser == 0)
		{
			continue;
		}
		$sql = " SELECT sum(song-ysong) FROM ".$ecs->table('cart_activity')." WHERE is_finish=0 and song>ysong  and session_id = '" .SESS_ID. "' and act_id = ".$row['act_id'];
		$znum = $db->getOne($sql);
		if($znum>0)
		{
			$row['znum'] = $znum;
		}
		$sql = "SELECT sum(goods_number-song_num) FROM ".$ecs->table('cart')." WHERE session_id = '" .SESS_ID. "'  and dl_dlsp <>1 AND goods_id in(".$row['act_range_ext'].")".
			" AND parent_id = 0 " .
			" AND extension_code not like '%package_buy%' " .
			" AND rec_type = 'CART_GENERAL_GOODS' AND zengsong=0 AND goods_number>song_num ";
		$number_buy = $db->getOne($sql);
		$row['buy_number'] = $number_buy;
		$row['buy'] = unserialize($row['buy']);
		$pan_num = 0 ;


		if($row['act_type'] == 5) //新加入的活動：買夠几總價多少
		{
			$i = 0;
			//var_dump($row['buy']);
			foreach ($row['buy'] as $keys=>$values)
			{
				foreach ($values as $zk=>$zv)
				{
					if($zk == 'buy')
					{
						$row['buys'][$i]['buy'] = $zv;

						if($zv<=$number_buy)
						{
							$pan_num = 1;
						}
					}else //查询该地区下的价格放上显示。
					{
						if($_SESSION['area_rate_id'] == $zk)
						{
							$row['buys'][$i]['song'] = $zv;
						}
					}
				}
				$i++;


			}
		}else
		{

			$i = 0;
			foreach ($row['buy'] as $keys=>$values)
			{
				$row['buys'][$i]['buy'] = $keys;
				$row['buys'][$i]['song'] = $values;
				if($row['act_type']!=5)
					$row['buys'][$i]['m_buy'] = $keys-$values;
				$i++;
				if($keys<=$number_buy)
				{
					$pan_num = 1;
				}
			}
		}
		if($pan_num == 1)
		{
			$goods_pan = explode(',', $row['act_range_ext']);
			$goods_cun = array();
			$i = 0;
			foreach ($goods_pan as $gey=>$galue)
			{
				foreach ($cart_goods_list as $pey=>$palue)
				{
					if($galue == $palue['goods_id'])
					{
						if($palue['goods_number']>$palue['song_num']&&$palue['zengsong']==0)
						{
							$goods_cun[$i] = $cart_goods_list[$pey];
							$goods_cun[$i]['canyushu']  = $goods_cun[$i]['goods_number'] - $goods_cun[$i]['song_num'];
							$i = $i+1;
						}
					}
				}
			}
			$row['goods_list'] = $goods_cun;
			$pan_song = 0;
			//优惠方式
			$row['gift'] = unserialize($row['gift']);
			if (!empty($row['gift'])) {



				//-----------------------------------------------------------------------------------------------------------------
				$pan_song = 1;
				foreach ($row['gift'] as $k => $v) {

					$attr = get_goods_properties_two($v['id']);
					$row['gift'][$k]['attr'] = $attr['spe'];
					$row['gift'][$k]['thumb'] = get_image_path($v['id'], $db->getOne("SELECT goods_thumb FROM " . $ecs->table('goods') . " WHERE goods_id = '" . $v['id'] . "'"), true);
					/* 获得商品列表 */
					$where = "g.is_on_sale = 1 AND g.is_alone_sale = 1 AND "."g.is_delete = 0"." AND  g.goods_id in(".$v['id'].") ";
					$sql = 'SELECT g.goods_id, g.goods_name, g.goods_name_style, g.market_price, g.is_new, g.is_best, g.is_hot, g.is_shipping, g.shop_price AS org_price, ' .
						"IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS shop_price, g.promote_price, g.goods_type, " .
						'g.promote_start_date, g.promote_end_date, g.goods_brief, g.goods_thumb , g.goods_img ' .
						'FROM ' . $GLOBALS['ecs']->table('goods') . ' AS g ' .
						'LEFT JOIN ' . $GLOBALS['ecs']->table('member_price') . ' AS mp ' .
						"ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' " .
						"WHERE ".$where;
					$resst = $GLOBALS['db']->query($sql);
					$arrt = array();
					$spe = array();
					while ($rowst = $GLOBALS['db']->fetchRow($resst))
					{

						$promote_price = bargain_price($rowst['promote_price'], $rowst['promote_start_date'], $rowst['promote_end_date']);
						if($promote_price > 0)
						{
							//$_SESSION['area_rate_id']

							if($_SESSION['area_rate_id'] > 0)
							{
								$promote_price = get_price_area($rowst['goods_id'],0,'promote_price',0,0,$_SESSION['area_rate_id']);//取地区促销价格
							}
						}

						/* 处理商品水印图片 */
						$watermark_img = '';

						if ($promote_price != 0)
						{
							$watermark_img = "watermark_promote_small";
						}
						elseif ($rowst['is_new'] != 0)
						{
							$watermark_img = "watermark_new_small";
						}
						elseif ($rowst['is_best'] != 0)
						{
							$watermark_img = "watermark_best_small";
						}
						elseif ($rowst['is_hot'] != 0)
						{
							$watermark_img = 'watermark_hot_small';
						}

						if ($watermark_img != '')
						{
							$arrt[$rowst['goods_id']]['watermark_img'] =  $watermark_img;
						}

						$arrt[$rowst['goods_id']]['goods_id']         = $rowst['goods_id'];
						if($display == 'grid')
						{
							$arrt[$rowst['goods_id']]['goods_name']       = $rowst['goods_name'];
						}
						else
						{
							$arrt[$rowst['goods_id']]['goods_name']       = $rowst['goods_name'];
						}
						$properties = get_goods_properties($rowst['goods_id']);  // 获得商品的规格和属性
						foreach ($properties['spe'] as $key=>$value)
						{
							foreach ($value['values'] as $v)
							{
								if($v['css'] == 1)
								{
									$properties['spe'][$key]['va'] = $v['id'];
								}
							}
						}

						$arrt[$rowst['goods_id']]['name']             = $rowst['goods_name'];
						$arrt[$rowst['goods_id']]['goods_brief']      = $rowst['goods_brief'];
						$arrt[$rowst['goods_id']]['goods_style_name'] = add_style($rowst['goods_name'],$rowst['goods_name_style']);

						if($_SESSION['area_rate_id'] > 0)
						{
							$sql = "SELECT price FROM ".$GLOBALS['ecs']->table('price_area')."  WHERE  (price_type='volume_price' or price_type='sn_volume_price') and goods_id=".$rowst['goods_id']." and areaid=0 and areaid_rate=".$_SESSION['area_rate_id']." order by price " ;

							$goods_list_num = $GLOBALS['db']->getOne($sql);

							$shop_price_rate = get_price_area($rowst['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']);//取地区价格
							if ($shop_price_rate>$goods_list_num&&$goods_list_num!=0) {
								$shop_price_rate = $goods_list_num;
							}
							$arrt[$rowst['goods_id']]['shop_price_c'] = $shop_price_rate;
							$arrt[$rowst['goods_id']]['shop_price']   = price_format($shop_price_rate);
							$market_price_rate = get_price_area($rowst['goods_id'],0,'market_price',0,0,$_SESSION['area_rate_id']);
							$arrt[$rowst['goods_id']]['market_price'] = price_format($market_price_rate);
							if($promote_price > 0){
								$promote_price_rate = get_price_area($rowst['goods_id'],0,'promote_price',0,0,$_SESSION['area_rate_id']);
								$arrt[$rowst['goods_id']]['promote_price']    = price_format($promote_price_rate);
								$arrt[$rowst['goods_id']]['promote_price_c'] = $promote_price_rate;
							}else{
								$arrt[$rowst['goods_id']]['promote_price']    = '';
							}
						}else
						{
							$arrt[$rowst['goods_id']]['market_price']     = price_format($rowst['market_price']);
							$arrt[$rowst['goods_id']]['shop_price']       = price_format($rowst['shop_price']);
							$arrt[$rowst['goods_id']]['promote_price']    = ($promote_price > 0) ? price_format($promote_price) : '';
						}
						$now = gmtime();
						$sql_v="select sum(price) from ".$GLOBALS['ecs']->table('price_area')." as p, ".$GLOBALS['ecs']->table('goods')." as g  where p.goods_id =".$rowst['goods_id'].
							" and p.areaid_rate =".$_SESSION['area_rate_id']." and p.areaid = 0 and g.goods_id=p.goods_id and  g.volume_start_date <= $now and g.volume_end_date >= $now  and (p.price_type = 'volume_price' or p.price_type = 'sn_volume_price')";

						$volume_type = $GLOBALS['db']->getOne($sql_v);
						if($volume_type > 0){
							$arrt[$rowst['goods_id']]['volume_type'] = 1;
						}


						$sql_g="select sum(p.price) from ".$GLOBALS['ecs']->table('price_area')." as p, ".$GLOBALS['ecs']->table('goods_activity')." as f where p.goods_id = ".$rowst['goods_id'].
							" and p.price_type = 'group_price' and p.hd_id = f.act_id and f.act_type = 1 and f.start_time >= ".$now." and f.end_time <= ".$now." and p.areaid_rate =".$_SESSION['area_rate_id'].
							" and p.areaid = 0 and f.areaid like '%".$_SESSION['area_rate_id']."%'";

						$group_type = $GLOBALS['db']->getOne($sql_g);

						if($group_type > 0){
							$arrt[$rowst['goods_id']]['group_type'] = 1;
						}
						if($volume_type >0 || $group_type >0 || $promote_price > 0 || $rowst['is_shipping']>0){
							$arrt[$rowst['goods_id']]['actp_type'] = 1;
						}
						$arrt[$rowst['goods_id']]['is_shipping']      = $rowst['is_shipping'];
						$arrt[$rowst['goods_id']]['type']             = $rowst['goods_type'];
						$arrt[$rowst['goods_id']]['goods_thumb']      = get_image_path($rowst['goods_id'], $rowst['goods_thumb'], true);
						$arrt[$rowst['goods_id']]['goods_img']        = get_image_path($rowst['goods_id'], $rowst['goods_img']);
						$arrt[$rowst['goods_id']]['url']              = build_uri('goods', array('gid'=>$rowst['goods_id']), $rowst['goods_name']);
						$gallery_list = get_goods_gallery($rowst['goods_id']); // 商品相册
						$gallery_list_one = array();
						$gallery_list_tow = array();
						foreach ($gallery_list as $key=>$value)
						{
							if($key<6)
							{
								$gallery_list_one[$key] = $value;
							}else
							{
								$gallery_list_tow[$key] = $value;
							}
						}
						$arrt[$rowst['goods_id']]['pictures']         = $gallery_list_one; // 商品相册
						$arrt[$rowst['goods_id']]['pictures_t']         = $gallery_list_tow; // 商品相册
						$arrt[$rowst['goods_id']]['properties']       = $properties['pro']; // 商品属性
						$arrt[$rowst['goods_id']]['specification']    = $properties['spe']; // 商品规格
						$spe = $properties['spe'];
						//商品地区数量
						$sql = "select areaid from ".$GLOBALS['ecs']->table('area')." where AreaExchangeRateId = ".$_SESSION['area_rate_id'];
						$area_list = $GLOBALS['db']->getAll($sql);

						$area_list_t = array();
						if(count($area_list) > 0){
							if(count($area_list) == 1){
								$area_value = "(". $area_list[0]['areaid'].")";
							}else{
								foreach ($area_list as $key=>$value)
								{
									$area_list_t[$key] = $value['areaid'];
								}
								$area_value = "(". implode(",",$area_list_t).")";

							}
						}else{
							$area_value = "(0)";
						}

						$sql = "select sum(product_number) from ".$GLOBALS['ecs']->table('products')." where areaid in ".$area_value." and goods_id=".$rowst['goods_id'];

						$arrt[$rowst['goods_id']]['number']    = $GLOBALS['db']->getOne($sql);
					}
					$row['gift'][$k]['specification'] =   $spe;
				}
			} else {
				$row['gift'] = '';
			}
			$row['pan_song'] = $pan_song;// 用户判断是否设置有赠送商品
			$favourable_lists[$j] = $row;
			$j=$j+1;

		}


	}

	$result = array('result' => 'true', 'favourable_lists' => $favourable_lists);

	die($json->encode($result));
	 
}

/*
 * 购物车属性修改
 *
 *
 * */

elseif($action == 'cart_edit_attr'){
	$attr = $_REQUEST['attr_id']; //用,隔开
	$rec_id = $_REQUEST['rec_id'];

	$sql = "select * from ".$GLOBALS['ecs']->table('cart')." where rec_id=$rec_id";
	$row = $GLOBALS['db']->getRow($sql);

	if(!empty($row['extension_code']) || !empty($row['activity_id'])){
		$sql = "update ".$GLOBALS['ecs']->table('cart')." set goods_attr_id ='".$attr."' where rec_id=".$rec_id;
		$GLOBALS['db']->query($sql);
	}else{
		$product_sn = $GLOBALS['db']->getOne('select product_sn from '.$GLOBALS['ecs']->table('products')." where product_id=".$row['product_id']);

		$price = $goods_price = get_final_price_new($row['goods_id'],$row['goods_number'],true,$row['goods_attr_id'],$row['areaid'],$product_sn);

		$sql = "update ".$GLOBALS['ecs']->table('cart')." set goods_price=$price,goods_attr_id ='".$attr."' where rec_id=".$rec_id;
		$GLOBALS['db']->query($sql);
	}

	$result['result'] = 'true';
	$json = new JSON();
	die($json->encode($result));
}

/*
 * 购物车可修改属性
 *
 *
 * */

elseif($action == 'cart_attr'){
	$attr = $_REQUEST['attr_id']; //用,隔开
	$goods_id = $_REQUEST['goods_id'];

	$goods = get_goods_properties($goods_id);
	var_dump($goods['spe']);


}



/*
 * 完成支付 修改订单状态
 * flow.php?action=payment&code=paypal_ec&currencyCodeType='.$currencyCodeType.'&paymentType='.$paymentType.'&paymentAmount='.$paymentAmount.'&invoice='.$data_order_id.'&token='.token.'&PayerID='.PayerID
 * */
elseif($action == 'payment'){
	$pay_code = !empty($_REQUEST['code']) ? trim($_REQUEST['code']) : '';

	/* 检查code里面有没有问号 */
	if (strpos($pay_code, '?') !== false)
	{
		$arr1 = explode('?', $pay_code);
		$arr2 = explode('=', $arr1[1]);

		$_REQUEST['code']   = $arr1[0];
		$_REQUEST[$arr2[0]] = $arr2[1];
		$_GET['code']       = $arr1[0];
		$_GET[$arr2[0]]     = $arr2[1];
		$pay_code           = $arr1[0];
	}

	if($pay_code == 'paypal_ec'){
		/* 判断是否启用 */
		$sql = "SELECT COUNT(*) FROM " . $ecs->table('payment') . " WHERE pay_code = '$pay_code' AND enabled = 1";
		if ($db->getOne($sql) == 0)
		{
			$result['return']='false';
		}
		else
		{
			$plugin_file = 'includes/modules/payment/' . $pay_code . '.php';

			/* 检查插件文件是否存在，如果存在则验证支付是否成功，否则则返回失败信息 */
			if (file_exists($plugin_file))
			{
				/* 根据支付方式代码创建支付类的对象并调用其响应操作方法 */
				include_once($plugin_file);

				$payment = new $pay_code();

				$msg     = ($payment->respond()) ? 'true' :'false';
			}
			else
			{
				$result['return']='false';
			}
		}
	}
	$json = new JSON();
	die($json->encode($result));
}

elseif($action == 're_payment'){

	$file  = 'log.txt';
	file_put_contents($file, var_export($_REQUEST,TRUE),FILE_APPEND);

}

/*
 * 货币转换
 * */
elseif($action == 'huo_code'){
	$code_old = $_REQUEST['code_old'];
	$code_new = $_REQUEST['code_new'];

	if($code_old == $code_new){
		$res = 1;
	}else{

		$sql="select rate from ".$GLOBALS['ecs']->table("currencies")." where symbol_left = '".$code_old."' and area_exchange_rate_id = 0";
		$sy= $GLOBALS['db']->getOne($sql);

		$sql="select rate from ".$GLOBALS['ecs']->table("currencies")." where symbol_left = '".$code_new."' and area_exchange_rate_id = 0";
		$sy_rate= $GLOBALS['db']->getOne($sql);

		$res = round($sy_rate/$sy,2);
	}

	$result['result'] = 'true';
	$result['data'] = $res;
	$json = new JSON();
	die($json->encode($result));
}

/**
 * 删除购物车中的商品
 *
 * @access  public
 * @param   integer $id
 * @return  void
 */
function flow_drop_cart_goods($id)
{
	/* 取得商品id */
	$sql = "SELECT * FROM " .$GLOBALS['ecs']->table('cart'). " WHERE rec_id = '$id'";
	$row = $GLOBALS['db']->getRow($sql);
	if ($row)
	{

		//如果是超值礼包
		if ($row['extension_code'] == 'package_buy')
		{
			$sql = "DELETE FROM " . $GLOBALS['ecs']->table('cart') .
				" WHERE session_id = '" . SESS_ID . "' " .
				"AND rec_id = '$id' LIMIT 1";
			$sqlpackageid = $GLOBALS['db']->getOne('SELECT goods_id FROM'.$GLOBALS['ecs']->table('cart')." WHERE rec_id = '$id' ");
			$sqlall = "DELETE FROM " . $GLOBALS['ecs']->table('cart') .
				" WHERE session_id = '" . SESS_ID . "' " .
				"  AND extension_code='package_buy".$sqlpackageid."'";

			$GLOBALS['db']->query($sqlall);//级联删除购物车中礼包商品
		}

		//如果是普通商品，同时删除所有赠品及其配件
		elseif ($row['parent_id'] == 0 && $row['is_gift'] == 0)
		{
			/* 检查购物车中该普通商品的不可单独销售的配件并删除 */
			$sql = "SELECT c.rec_id
                    FROM " . $GLOBALS['ecs']->table('cart') . " AS c, " . $GLOBALS['ecs']->table('group_goods') . " AS gg, " . $GLOBALS['ecs']->table('goods'). " AS g
                    WHERE gg.parent_id = '" . $row['goods_id'] . "'
                    AND c.goods_id = gg.goods_id
                    AND c.parent_id = '" . $row['goods_id'] . "'
                    AND c.extension_code <> 'package_buy'
                    AND gg.goods_id = g.goods_id
                    AND g.is_alone_sale = 0";
			$res = $GLOBALS['db']->query($sql);
			$_del_str = $id . ',';
			while ($id_alone_sale_goods = $GLOBALS['db']->fetchRow($res))
			{
				$_del_str .= $id_alone_sale_goods['rec_id'] . ',';
			}
			$_del_str = trim($_del_str, ',');

			$sql = "DELETE FROM " . $GLOBALS['ecs']->table('cart') .
				" WHERE session_id = '" . SESS_ID . "' " .
				"AND (rec_id IN ($_del_str) OR parent_id = '$row[goods_id]' OR is_gift <> 0)";
		}

		//如果不是普通商品，只删除该商品即可
		else
		{
			$sql = "DELETE FROM " . $GLOBALS['ecs']->table('cart') .
				" WHERE session_id = '" . SESS_ID . "' " .
				"AND rec_id = '$id' LIMIT 1";
		}
		preg_match('/package_buy(\d+)/', $row['extension_code'], $r);

		if(empty($r[1]))
		{

			$GLOBALS['db']->query($sql);

		}else
		{
			show_message("禮包禮品不能單獨刪除。想要刪除請刪除禮包");
		}
	}

	flow_clear_cart_alone();
}

/**
 * 判断是不是买几送几活动，是则还原该活动
 *
 *
 * @param unknown $id
 */
function flow_hy_cart($id)
{
	/*取商品信息*/
	$sql = "SELECT * FROM " .$GLOBALS['ecs']->table('cart'). " WHERE rec_id = '$id'";
	$row = $GLOBALS['db']->getRow($sql);
	if($row['zengsong']>0)//此商品为赠品，删除所有这个活动的赠品，正常商品还原
	{
		if($row['zengsong'] == 1 || $row['zengsong'] == 3)//无设置赠送商品
		{
			/*$sql = "SELECT * FROM ".$GLOBALS['ecs']->table('cart')." WHERE rec_id=".$row['prec_id']; // 查询购物车是否存在正常商品，如果不存在。则需要去cart_activity找回，删除赠品后添加回购物车。
            $sql = "SELECT * FROM ".$GLOBALS['ecs']->table('cart')." WHERE carta_id=".$row['carta_id'];
            $sql = "SELECT * FROM ".$GLOBALS['ecs']->table('cart')." WHERE carta_id=".$row['carta_id'];
			echo $sql;
			$sql = "SELECT * FROM ".$GLOBALS['ecs']->table('cart_activity')." WHERE recs_id=".$row['carta_id'];
			echo $sql;*/

			$sql = "select * from ".$GLOBALS['ecs']->table('cart')." where zengsong = 0 and carta_id like  '%".$row['carta_id']."%'";

			$cart_ze = $GLOBALS['db']->getAll($sql);

			foreach($cart_ze as $v){
				$catid = explode(',',$v['carta_id']);
				if(count($catid) >1){
					$rc = array();
					foreach($catid as $vc){
						if($vc != $row['carta_id']){
							$rc[]=$vc;
						}
					}
					$cat = implode(',',$rc);

					$sql = "select buy_goods_id from ".$GLOBALS['ecs']->table('cart_activity')." where recs_id=".$row['carta_id'];
					$by_goods = $GLOBALS['db']->getOne($sql);
					$by_list = unserialize($by_goods);
					$snum = 0;
					foreach($by_list as $vb){
						if($vb['rec_id'] == $v['rec_id']){
							$snum = $vb['ysong'];
						}
					}
					$sql = "update ".$GLOBALS['ecs']->table('cart')." set song_num=song_num - $snum,carta_id='".$cat."'".
						" where rec_id = ".$v['rec_id'];
				}else{
					$sql = "update ".$GLOBALS['ecs']->table('cart')." set song_num=0,carta_id=0,is_jianshu=0,extension_code=''".
						" where rec_id = ".$v['rec_id'];
				}

				$GLOBALS['db']->query($sql);
			}

			//删除增品

			$sql = "select * from ".$GLOBALS['ecs']->table('cart')." where zengsong = ".$row['zengsong']." and carta_id = ".$row['carta_id'];

			$cart_song = $GLOBALS['db']->getAll($sql);
			foreach($cart_song as $value){
				$sql = "select count(*) from ".$GLOBALS['ecs']->table('cart')." where rec_id = ".$value['prec_id'];
				if($GLOBALS['db']->getOne($sql)){
					$sql = "update ".$GLOBALS['ecs']->table('cart')." set goods_number = goods_number + ".$value['goods_number']." where rec_id = ".$value['prec_id'];
					$GLOBALS['db']->query($sql);
					$sql = "delete from ".$GLOBALS['ecs']->table('cart')." where  rec_id = ".$value['rec_id'];
					$GLOBALS['db']->query($sql);
				}else{
					$sql = "select product_sn from ".$GLOBALS['ecs']->table('products')." where product_id = ".$value['product_id'];
					$product_sn = $GLOBALS['db']->getOne($sql);
					$goods_price = get_final_price_new($value['goods_id'],$value['goods_number'],true,$value['goods_attr_id'],$_SESSION['area_rate_id'],$product_sn);

					$sql = "update ".$GLOBALS['ecs']->table('cart')." set rec_id = ".$value['prec_id'].", goods_price = ".$goods_price.", zengsong = 0, activity_id = 0, song_buy = 0, prec_id=0, song_num=0, carta_id=0,extension_code='' ".
						" where rec_id = ".$value['rec_id'];

					$GLOBALS['db']->query($sql);
				}
			}


			$sql = "delete from ".$GLOBALS['ecs']->table('cart_activity')." where recs_id = ".$row['carta_id'];
			$GLOBALS['db']->query($sql);

		}
		elseif ($row['zengsong']==2)//设置赠送商品
		{
			$sql = "select * from ".$GLOBALS['ecs']->table('cart')." where zengsong = 0 and carta_id like  '%".$row['carta_id']."%'";

			$cart_ze = $GLOBALS['db']->getAll($sql);

			foreach($cart_ze as $v){
				$catid = explode(',',$v['carta_id']);
				if(count($catid) >1){
					$rc = array();
					foreach($catid as $vc){
						if($vc != $row['carta_id']){
							$rc[]=$vc;
						}
					}
					$cat = implode(',',$rc);

					$sql = "select buy from ".$GLOBALS['ecs']->table('cart_activity')." where recs_id=".$row['carta_id'];
					$by_goods = $GLOBALS['db']->getOne($sql);

					$sql = "update ".$GLOBALS['ecs']->table('cart')." set song_num=song_num - $by_goods,carta_id='".$cat."'".
						" where rec_id = ".$v['rec_id'];
				}else{
					$sql = "update ".$GLOBALS['ecs']->table('cart')." set song_num=0,carta_id=0,extension_code=''".
						" where rec_id = ".$v['rec_id'];
				}

				$GLOBALS['db']->query($sql);
			}

			$sql = "delete from ".$GLOBALS['ecs']->table('cart')." where zengsong = 2 and  carta_id = ".$row['carta_id'];
			$GLOBALS['db']->query($sql);

			$sql = "delete from ".$GLOBALS['ecs']->table('cart_activity')." where recs_id = ".$row['carta_id'];
			$GLOBALS['db']->query($sql);

		}
		elseif($row['zengsong']==5)//总价几商品
		{
			$sql = "select * from ".$GLOBALS['ecs']->table('cart')." where zengsong = 0 and carta_id like  '%".$row['carta_id']."%'";

			$cart_ze = $GLOBALS['db']->getAll($sql);

			foreach($cart_ze as $v){
				$catid = explode(',',$v['carta_id']);
				if(count($catid) >1){
					$rc = array();
					foreach($catid as $vc){
						if($vc != $row['carta_id']){
							$rc[]=$vc;
						}
					}
					$cat = implode(',',$rc);

					$sql = "select buy_goods_id from ".$GLOBALS['ecs']->table('cart_activity')." where recs_id=".$row['carta_id'];
					$by_goods = $GLOBALS['db']->getOne($sql);
					$by_list = unserialize($by_goods);
					$snum = 0;
					foreach($by_list as $vb){
						if($vb['rec_id'] == $v['rec_id']){
							$snum = $vb['ysong'];
						}
					}
					$sql = "update ".$GLOBALS['ecs']->table('cart')." set song_num=song_num - $snum,carta_id='".$cat."'".
						" where rec_id = ".$v['rec_id'];
				}else{
					$sql = "update ".$GLOBALS['ecs']->table('cart')." set song_num=0,carta_id=0,is_jianshu=0,extension_code=''".
						" where rec_id = ".$v['rec_id'];
				}

				$GLOBALS['db']->query($sql);
			}

			//删除增品

			$sql = "select * from ".$GLOBALS['ecs']->table('cart')." where zengsong = ".$row['zengsong']." and carta_id = ".$row['carta_id'];

			$cart_song = $GLOBALS['db']->getAll($sql);
			foreach($cart_song as $value){
				$sql = "select count(*) from ".$GLOBALS['ecs']->table('cart')." where rec_id = ".$value['prec_id'];
				if($GLOBALS['db']->getOne($sql)){
					$sql = "update ".$GLOBALS['ecs']->table('cart')." set goods_number = goods_number + ".$value['goods_number']." where rec_id = ".$value['prec_id'];
					$GLOBALS['db']->query($sql);
					$sql = "delete from ".$GLOBALS['ecs']->table('cart')." where  rec_id = ".$value['rec_id'];
					$GLOBALS['db']->query($sql);
				}else{
					if(empty($value['prec_id']) && empty($value['goods_sn'])){
						$sql = "delete from ".$GLOBALS['ecs']->table('cart')." where  rec_id = ".$value['rec_id'];
						$GLOBALS['db']->query($sql);
					}else {
						$sql = "select product_sn from " . $GLOBALS['ecs']->table('products') . " where product_id = " . $value['product_id'];
						$product_sn = $GLOBALS['db']->getOne($sql);
						$goods_price = get_final_price_new($value['goods_id'], $value['goods_number'], true, $value['goods_attr_id'], $_SESSION['area_rate_id'], $product_sn);

						$sql = "update " . $GLOBALS['ecs']->table('cart') . " set rec_id = " . $value['prec_id'] . ", goods_price = " . $goods_price . ", zengsong = 0, activity_id = 0, song_buy = 0, prec_id=0, song_num=0, carta_id=0,extension_code='' " .
							" where rec_id = " . $value['rec_id'];
						$GLOBALS['db']->query($sql);
					}
				}
			}


			$sql = "delete from ".$GLOBALS['ecs']->table('cart_activity')." where recs_id = ".$row['carta_id'];
			$GLOBALS['db']->query($sql);
		}
	}
	elseif ($row['carta_id']!=0)//正常商品，不过赠送过赠品或折扣过。需要还原优惠或删除赠品
	{
		if(!empty($row['carta_id'])) {

			$catid = explode(',', $row['carta_id']);

			$rec_list = array();

			foreach ($catid as $v) {

				$sql = "select rec_id,carta_id from ".$GLOBALS['ecs']->table('cart')." where zengsong = 0 and carta_id like  '%".$v."%'";
				$r = $GLOBALS['db']->getAll($sql);
				foreach($r as $vr){
					if($vr['carta_id'] == $v){
						$sql = "update ".$GLOBALS['ecs']->table('cart')." set song_num=0,carta_id=0,extension_code=''". " where rec_id = ".$vr['rec_id'];
						$GLOBALS['db']->query($sql);
					}
					else{
						$catid = explode(',',$vr['carta_id']);
						$rc = array();
						foreach($catid as $vc){
							if($vc != $v){
								$rc[]=$vc;
							}
						}
						$cat = implode(',',$rc);

						$sql = "select buy_goods_id from ".$GLOBALS['ecs']->table('cart_activity')." where recs_id=".$v;
						$by_goods = $GLOBALS['db']->getOne($sql);
						$by_list = unserialize($by_goods);
						$snum = 0;
						foreach($by_list as $vb){
							if($vb['rec_id'] == $vr['rec_id']){
								$snum = $vb['ysong'];
							}
						}
						$sql = "update ".$GLOBALS['ecs']->table('cart')." set song_num=song_num - $snum,carta_id='".$cat."'".
							" where rec_id = ".$vr['rec_id'];
						$GLOBALS['db']->query($sql);
					}
				}


				$sql = "delete from " . $GLOBALS['ecs']->table('cart') . " where carta_id = " . $v." and zengsong > 0";
				$GLOBALS['db']->query($sql);

				$sql = "delete from " . $GLOBALS['ecs']->table('cart_activity') . " where recs_id = " . $v;
				$GLOBALS['db']->query($sql);
			}
		}
	}
}

/**
 * 删除购物车中不能单独销售的商品
 *
 * @access  public
 * @return  void
 */
function flow_clear_cart_alone()
{
	/* 查询：购物车中所有不可以单独销售的配件 */
	$sql = "SELECT c.rec_id, gg.parent_id
            FROM " . $GLOBALS['ecs']->table('cart') . " AS c
                LEFT JOIN " . $GLOBALS['ecs']->table('group_goods') . " AS gg ON c.goods_id = gg.goods_id
                LEFT JOIN" . $GLOBALS['ecs']->table('goods') . " AS g ON c.goods_id = g.goods_id
            WHERE c.session_id = '" . SESS_ID . "'
            AND c.extension_code <> 'package_buy'
            AND gg.parent_id > 0
            AND g.is_alone_sale = 0";
	$res = $GLOBALS['db']->query($sql);
	$rec_id = array();
	while ($row = $GLOBALS['db']->fetchRow($res))
	{
		$rec_id[$row['rec_id']][] = $row['parent_id'];
	}

	if (empty($rec_id))
	{
		return;
	}

	/* 查询：购物车中所有商品 */
	$sql = "SELECT DISTINCT goods_id
            FROM " . $GLOBALS['ecs']->table('cart') . "
            WHERE session_id = '" . SESS_ID . "'
            AND extension_code <> 'package_buy'";
	$res = $GLOBALS['db']->query($sql);
	$cart_good = array();
	while ($row = $GLOBALS['db']->fetchRow($res))
	{
		$cart_good[] = $row['goods_id'];
	}

	if (empty($cart_good))
	{
		return;
	}

	/* 如果购物车中不可以单独销售配件的基本件不存在则删除该配件 */
	$del_rec_id = '';
	foreach ($rec_id as $key => $value)
	{
		foreach ($value as $v)
		{
			if (in_array($v, $cart_good))
			{
				continue 2;
			}
		}

		$del_rec_id = $key . ',';
	}
	$del_rec_id = trim($del_rec_id, ',');

	if ($del_rec_id == '')
	{
		return;
	}

	/* 删除 */
	$sql = "DELETE FROM " . $GLOBALS['ecs']->table('cart') ."
            WHERE session_id = '" . SESS_ID . "'
            AND rec_id IN ($del_rec_id)";
	$GLOBALS['db']->query($sql);
}

/**
 * 更新购物车中的商品数量
 *
 * @access  public
 * @param   array   $arr
 * @return  void
 */
function flow_update_cart($arr)  //处理赠送商品未开发
{

	/* 处理 */
	foreach ($arr AS $key => $val) //循环处理购物车里的每条商品记录
	{

		$val = intval(make_semiangle($val));
		if ($val <= 0 && !is_numeric($key))
		{
			continue;
		}
		//查询：
		$sql = "SELECT `goods_id`, `goods_attr_id`, `zengsong`, `product_id`, `extension_code` FROM" .$GLOBALS['ecs']->table('cart').
			" WHERE rec_id='$key' AND session_id='" . SESS_ID . "'";
		$goods = $GLOBALS['db']->getRow($sql);

		//需要过滤掉赠送商品，在循环结束后统计计算回赠送商品
		if($goods['zengsong'] > 1)
		{
			continue;
		}

		$sql = "SELECT g.goods_name, g.goods_number ".
			"FROM " .$GLOBALS['ecs']->table('goods'). " AS g, ".
			$GLOBALS['ecs']->table('cart'). " AS c ".
			"WHERE g.goods_id = c.goods_id AND c.rec_id = '$key'";
		$row = $GLOBALS['db']->getRow($sql);

		//查询：系统启用了库存，检查输入的商品数量是否有效
		if (intval($GLOBALS['_CFG']['use_storage']) > 0 && $goods['extension_code'] != 'package_buy')
		{

			if ($row['goods_number'] < $val)
			{
				show_message(sprintf($GLOBALS['_LANG']['stock_insufficiency'], $row['goods_name'],
					$row['goods_number'], $row['goods_number']));

				exit;
			}

			/* 是货品 */
			$goods['product_id'] = trim($goods['product_id']);
			if (!empty($goods['product_id']))
			{
				$sql = "SELECT product_number FROM " .$GLOBALS['ecs']->table('products'). " WHERE goods_id = '" . $goods['goods_id'] . "' AND product_id = '" . $goods['product_id'] . "'";

				$product_number = $GLOBALS['db']->getOne($sql);
				if ($product_number < $val)
				{
					show_message(sprintf($GLOBALS['_LANG']['stock_insufficiency'], $row['goods_name'],
						$product_number, $product_number));
					exit;
				}
			}
		}
		elseif (intval($GLOBALS['_CFG']['use_storage']) > 0 && $goods['extension_code'] == 'package_buy')
		{
			if (judge_package_stock($goods['goods_id'], $val))
			{
				show_message($GLOBALS['_LANG']['package_stock_insufficiency']);
				exit;
			}
		}

		/* 查询：检查该项是否为基本件 以及是否存在配件 */
		/* 此处配件是指添加商品时附加的并且是设置了优惠价格的配件 此类配件都有parent_id goods_number为1 */
		$sql = "SELECT b.goods_number, b.rec_id
                FROM " .$GLOBALS['ecs']->table('cart') . " a, " .$GLOBALS['ecs']->table('cart') . " b
                WHERE a.rec_id = '$key'
                AND a.session_id = '" . SESS_ID . "'
                AND a.extension_code <> 'package_buy'
                AND b.parent_id = a.goods_id
                AND b.session_id = '" . SESS_ID . "'";

		$offers_accessories_res = $GLOBALS['db']->query($sql);

		//订货数量大于0
		if ($val > 0)
		{
			/* 判断是否为超出数量的优惠价格的配件 删除*/
			$row_num = 1;
			while ($offers_accessories_row = $GLOBALS['db']->fetchRow($offers_accessories_res))
			{
				if ($row_num > $val)
				{
					$sql = "DELETE FROM " . $GLOBALS['ecs']->table('cart') .
						" WHERE session_id = '" . SESS_ID . "' " .
						"AND rec_id = '" . $offers_accessories_row['rec_id'] ."' LIMIT 1";
					$GLOBALS['db']->query($sql);
				}

				$row_num ++;
			}

			/* 处理超值礼包 */
			if ($goods['extension_code'] == 'package_buy')
			{
				//更新购物车中的商品数量
				$sql = "UPDATE " .$GLOBALS['ecs']->table('cart').
					" SET goods_number = '$val' WHERE rec_id='$key' AND session_id='" . SESS_ID . "'";
				/*更新购物车里的礼包商品数量*/
				$sqlgoodslist = "SELECT * FROM ".$GLOBALS['ecs']->table('cart')." WHERE extension_code='package_buy".$goods['goods_id']."' AND session_id='" . SESS_ID . "'";
				$goods_list = $GLOBALS['db']->getAll($sqlgoodslist);
				foreach ($goods_list as $key=>$value)
				{
					$goods_num = $GLOBALS['db']->getOne("SELECT goods_number FROM ".$GLOBALS['ecs']->table('package_goods')." WHERE package_id=".$goods['goods_id']." AND goods_id=".$value['goods_id']);
					$goods_num = $goods_num*$val;
					$sqlgoodsnum = "UPDATE " .$GLOBALS['ecs']->table('cart').
						" SET goods_number = '$goods_num' WHERE extension_code='package_buy".$goods['goods_id']."' AND goods_id='$value[goods_id]' AND session_id='" . SESS_ID . "'";
					$GLOBALS['db']->query($sqlgoodsnum);
				}
				/*更新购物车里的礼包商品数量*/
			}
			/* 处理普通商品或非优惠的配件 */
			else
			{
				$attr_id    = empty($goods['goods_attr_id']) ? array() : explode(',', $goods['goods_attr_id']);
				$product_sn = 0;
				$areaid_p = 0;
				if($goods['product_id']!=0)
				{
					$sql_sn = "SELECT product_sn,areaid FROM ".$GLOBALS['ecs']->table('products')." WHERE product_id=".$goods['product_id'];
					$product_list_p = $GLOBALS['db']->getRow($sql_sn);
					$product_sn = $product_list_p['product_sn'];
					$areaid_p = $product_list_p['areaid'];
				}
				$sql = "UPDATE " .$GLOBALS['ecs']->table('cart').
					" SET goods_number = '$val' WHERE rec_id='$key' AND session_id='" . SESS_ID ."'";

				$GLOBALS['db']->query($sql);

				$goods_price = get_final_price_new1($goods['goods_id'], $val, true, $attr_id,$areaid_p,$product_sn,1);

				//更新购物车中的商品数量
				$sql = "UPDATE " .$GLOBALS['ecs']->table('cart').
					" SET goods_number = '$val', goods_price = '$goods_price' WHERE rec_id='$key' AND session_id='" . SESS_ID ."'";
				update_cart_volume_price2($goods['goods_id'],$areaid_p,$product_sn,$attr_id);
				$GLOBALS['db']->query($sql);
			}
		}
		//订货数量等于0
		else
		{
			/* 如果是基本件并且有优惠价格的配件则删除优惠价格的配件 */
			while ($offers_accessories_row = $GLOBALS['db']->fetchRow($offers_accessories_res))
			{
				$sql = "DELETE FROM " . $GLOBALS['ecs']->table('cart') .
					" WHERE session_id = '" . SESS_ID . "' " .
					"AND rec_id = '" . $offers_accessories_row['rec_id'] ."' LIMIT 1";
				$GLOBALS['db']->query($sql);
			}

			$sql = "DELETE FROM " .$GLOBALS['ecs']->table('cart').
				" WHERE rec_id='$key' AND session_id='" .SESS_ID. "'";
		}

		$GLOBALS['db']->query($sql);
	}
	/* 删除所有赠品 */
	$sql = "DELETE FROM " . $GLOBALS['ecs']->table('cart') . " WHERE session_id = '" .SESS_ID. "' AND is_gift <> 0 and zengsong =0 ";
	$GLOBALS['db']->query($sql);
	//update_cart_volume_price($goods['goods_id']);
}


/**
 * 取得某用户等级当前时间可以享受的优惠活动
 * @param   int     $user_rank      用户等级id，0表示非会员
 * @return  array
 */
function favourable_list($user_rank)
{
	/* 取得商品列表，计算合计 */
	$cart_goods = get_cart_goods();

	$cart_goods_list = $cart_goods['goods_list'];

	$sql = "SELECT * FROM " . $GLOBALS['ecs']->table('favourable_activity') .
		" where act_type >2 and ".gmtime()." >= start_time and ".gmtime()." <= end_time ORDER BY sort_order ASC,end_time DESC";

	$res = $GLOBALS['db']->query($sql);

	$list = array();
	$favourable_lists = array();
	$j=1;
	while ($row = $GLOBALS['db']->fetchRow($res)) {
		$user_ranklist = explode(',', $row['user_rank']);
		$puser = 0;
		foreach ($user_ranklist as $kk=>$vv)
		{
			if($vv == $_SESSION['user_rank'])
			{
				$puser = 1;
			}
		}
		if($puser == 0)
		{
			continue;
		}
		$sql = " SELECT sum(song-ysong) FROM ".$GLOBALS['ecs']->table('cart_activity')." WHERE is_finish=0 and song>ysong and session_id = '" .SESS_ID. "' and act_id = ".$row['act_id'];
		$znum = $GLOBALS['db']->getOne($sql);
		if($znum>0)
		{
			$row['znum'] = $znum;
		}
		$sql = "SELECT sum(goods_number-song_num) FROM ".$GLOBALS['ecs']->table('cart')." WHERE session_id = '" .SESS_ID. "' AND goods_id in(".$row['act_range_ext'].")".
			" AND parent_id = 0 " .
			" AND extension_code not like '%package_buy%' and dl_dlsp=1   " .
			" AND rec_type = 'CART_GENERAL_GOODS' AND zengsong=0 AND goods_number>song_num ";
		$number_buy = $GLOBALS['db']->getOne($sql);
		$row['buy_number'] = $number_buy;
		$row['buy'] = unserialize($row['buy']);
		$pan_num = 0 ;


		if($row['act_type'] == 5) //新加入的活動：買夠几總價多少
		{
			$i = 0;
			//var_dump($row['buy']);
			foreach ($row['buy'] as $keys=>$values)
			{
				foreach ($values as $zk=>$zv)
				{
					if($zk == 'buy')
					{
						$row['buys'][$i]['buy'] = $zv;

						if($zv<=$number_buy)
						{
							$pan_num = 1;
						}
					}else //查询该地区下的价格放上显示。
					{
						if($_SESSION['area_rate_id'] == $zk)
						{
							$row['buys'][$i]['song'] = $zv;
						}
					}
				}
				$i++;


			}
		}else
		{
			$i = 0;
			foreach ($row['buy'] as $keys=>$values)
			{
				$row['buys'][$i]['buy'] = $keys;
				$row['buys'][$i]['song'] = $values;
				if($row['act_type']!=5)
					$row['buys'][$i]['m_buy'] = $keys-$values;
				$i++;
				if($keys<=$number_buy)
				{
					$pan_num = 1;
				}
			}
		}
		if($pan_num == 1)
		{
			$goods_pan = explode(',', $row['act_range_ext']);
			$goods_cun = array();
			$i = 0;
			foreach ($goods_pan as $gey=>$galue)
			{
				foreach ($cart_goods_list as $pey=>$palue)
				{
					if($galue == $palue['goods_id'])
					{
						if($palue['goods_number']>$palue['song_num']&&$palue['zengsong']==0)
						{
							$goods_cun[$i] = $cart_goods_list[$pey];
							$goods_cun[$i]['canyushu']  = $goods_cun[$i]['goods_number'] - $goods_cun[$i]['song_num'];
							$i = $i+1;
						}
					}
				}
			}
			$row['goods_list'] = $goods_cun;
			$pan_song = 0;
			//优惠方式
			$row['gift'] = unserialize($row['gift']);
			if (!empty($row['gift'])) {



				//-----------------------------------------------------------------------------------------------------------------
				$pan_song = 1;
				foreach ($row['gift'] as $k => $v) {
					$attr = get_goods_properties_two($v['id']);
					$row['gift'][$k]['attr'] = $attr['spe'];
					$row['gift'][$k]['thumb'] = get_image_path($v['id'], $GLOBALS['db']->getOne("SELECT goods_thumb FROM " . $GLOBALS['ecs']->table('goods') . " WHERE goods_id = '" . $v['id'] . "'"), true);
					/* 获得商品列表 */
					$where = "g.is_on_sale = 1 AND g.is_alone_sale = 1 AND "."g.is_delete = 0"." AND  g.goods_id in(".$v['id'].") ";
					$sql = 'SELECT g.goods_id, g.goods_name, g.goods_name_style, g.market_price, g.is_new, g.is_best, g.is_hot, g.is_shipping, g.shop_price AS org_price, ' .
						"IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS shop_price, g.promote_price, g.goods_type, " .
						'g.promote_start_date, g.promote_end_date, g.goods_brief, g.goods_thumb , g.goods_img ' .
						'FROM ' . $GLOBALS['ecs']->table('goods') . ' AS g ' .
						'LEFT JOIN ' . $GLOBALS['ecs']->table('member_price') . ' AS mp ' .
						"ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' " .
						"WHERE ".$where;
					$resst = $GLOBALS['db']->query($sql);
					$arrt = array();
					$spe = array();
					while ($rowst = $GLOBALS['db']->fetchRow($resst))
					{

						$promote_price = bargain_price($rowst['promote_price'], $rowst['promote_start_date'], $rowst['promote_end_date']);
						if($promote_price > 0)
						{
							//$_SESSION['area_rate_id']

							if($_SESSION['area_rate_id'] > 0)
							{
								$promote_price = get_price_area($rowst['goods_id'],0,'promote_price',0,0,$_SESSION['area_rate_id']);//取地区促销价格
							}
						}

						/* 处理商品水印图片 */
						$watermark_img = '';

						if ($promote_price != 0)
						{
							$watermark_img = "watermark_promote_small";
						}
						elseif ($rowst['is_new'] != 0)
						{
							$watermark_img = "watermark_new_small";
						}
						elseif ($rowst['is_best'] != 0)
						{
							$watermark_img = "watermark_best_small";
						}
						elseif ($rowst['is_hot'] != 0)
						{
							$watermark_img = 'watermark_hot_small';
						}

						if ($watermark_img != '')
						{
							$arrt[$rowst['goods_id']]['watermark_img'] =  $watermark_img;
						}

						$arrt[$rowst['goods_id']]['goods_id']         = $rowst['goods_id'];
						if($display == 'grid')
						{
							$arrt[$rowst['goods_id']]['goods_name']       = $rowst['goods_name'];
						}
						else
						{
							$arrt[$rowst['goods_id']]['goods_name']       = $rowst['goods_name'];
						}
						$properties = get_goods_properties($rowst['goods_id']);  // 获得商品的规格和属性
						foreach ($properties['spe'] as $key=>$value)
						{
							foreach ($value['values'] as $v)
							{
								if($v['css'] == 1)
								{
									$properties['spe'][$key]['va'] = $v['id'];
								}
							}
						}

						$arrt[$rowst['goods_id']]['name']             = $rowst['goods_name'];
						$arrt[$rowst['goods_id']]['goods_brief']      = $rowst['goods_brief'];
						$arrt[$rowst['goods_id']]['goods_style_name'] = add_style($rowst['goods_name'],$rowst['goods_name_style']);

						if($_SESSION['area_rate_id'] > 0)
						{
							$sql = "SELECT price FROM ".$GLOBALS['ecs']->table('price_area')."  WHERE  (price_type='volume_price' or price_type='sn_volume_price') and goods_id=".$rowst['goods_id']." and areaid=0 and areaid_rate=".$_SESSION['area_rate_id']." order by price " ;

							$goods_list_num = $GLOBALS['db']->getOne($sql);

							$shop_price_rate = get_price_area($rowst['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']);//取地区价格
							if ($shop_price_rate>$goods_list_num&&$goods_list_num!=0) {
								$shop_price_rate = $goods_list_num;
							}
							$arrt[$rowst['goods_id']]['shop_price_c'] = $shop_price_rate;
							$arrt[$rowst['goods_id']]['shop_price']   = price_format($shop_price_rate);
							$market_price_rate = get_price_area($rowst['goods_id'],0,'market_price',0,0,$_SESSION['area_rate_id']);
							$arrt[$rowst['goods_id']]['market_price'] = price_format($market_price_rate);
							if($promote_price > 0){
								$promote_price_rate = get_price_area($rowst['goods_id'],0,'promote_price',0,0,$_SESSION['area_rate_id']);
								$arrt[$rowst['goods_id']]['promote_price']    = price_format($promote_price_rate);
								$arrt[$rowst['goods_id']]['promote_price_c'] = $promote_price_rate;
							}else{
								$arrt[$rowst['goods_id']]['promote_price']    = '';
							}
						}else
						{
							$arrt[$rowst['goods_id']]['market_price']     = price_format($rowst['market_price']);
							$arrt[$rowst['goods_id']]['shop_price']       = price_format($rowst['shop_price']);
							$arrt[$rowst['goods_id']]['promote_price']    = ($promote_price > 0) ? price_format($promote_price) : '';
						}
						$now = gmtime();
						$sql_v="select sum(price) from ".$GLOBALS['ecs']->table('price_area')." as p, ".$GLOBALS['ecs']->table('goods')." as g  where p.goods_id =".$rowst['goods_id'].
							" and p.areaid_rate =".$_SESSION['area_rate_id']." and p.areaid = 0 and g.goods_id=p.goods_id and  g.volume_start_date <= $now and g.volume_end_date >= $now  and (p.price_type = 'volume_price' or p.price_type = 'sn_volume_price')";

						$volume_type = $GLOBALS['db']->getOne($sql_v);
						if($volume_type > 0){
							$arrt[$rowst['goods_id']]['volume_type'] = 1;
						}


						$sql_g="select sum(p.price) from ".$GLOBALS['ecs']->table('price_area')." as p, ".$GLOBALS['ecs']->table('goods_activity')." as f where p.goods_id = ".$rowst['goods_id'].
							" and p.price_type = 'group_price' and p.hd_id = f.act_id and f.act_type = 1 and f.start_time >= ".$now." and f.end_time <= ".$now." and p.areaid_rate =".$_SESSION['area_rate_id'].
							" and p.areaid = 0 and f.areaid like '%".$_SESSION['area_rate_id']."%'";

						$group_type = $GLOBALS['db']->getOne($sql_g);

						if($group_type > 0){
							$arrt[$rowst['goods_id']]['group_type'] = 1;
						}
						if($volume_type >0 || $group_type >0 || $promote_price > 0 || $rowst['is_shipping']>0){
							$arrt[$rowst['goods_id']]['actp_type'] = 1;
						}
						$arrt[$rowst['goods_id']]['is_shipping']      = $rowst['is_shipping'];
						$arrt[$rowst['goods_id']]['type']             = $rowst['goods_type'];
						$arrt[$rowst['goods_id']]['goods_thumb']      = get_image_path($rowst['goods_id'], $rowst['goods_thumb'], true);
						$arrt[$rowst['goods_id']]['goods_img']        = get_image_path($rowst['goods_id'], $rowst['goods_img']);
						$arrt[$rowst['goods_id']]['url']              = build_uri('goods', array('gid'=>$rowst['goods_id']), $rowst['goods_name']);
						$gallery_list = get_goods_gallery($rowst['goods_id']); // 商品相册
						$gallery_list_one = array();
						$gallery_list_tow = array();
						foreach ($gallery_list as $key=>$value)
						{
							if($key<6)
							{
								$gallery_list_one[$key] = $value;
							}else
							{
								$gallery_list_tow[$key] = $value;
							}
						}
						$arrt[$rowst['goods_id']]['pictures']         = $gallery_list_one; // 商品相册
						$arrt[$rowst['goods_id']]['pictures_t']         = $gallery_list_tow; // 商品相册
						$arrt[$rowst['goods_id']]['properties']       = $properties['pro']; // 商品属性
						$arrt[$rowst['goods_id']]['specification']    = $properties['spe']; // 商品规格
						$spe = $properties['spe'];
						//商品地区数量
						$sql = "select areaid from ".$GLOBALS['ecs']->table('area')." where AreaExchangeRateId = ".$_SESSION['area_rate_id'];
						$area_list = $GLOBALS['db']->getAll($sql);

						$area_list_t = array();
						if(count($area_list) > 0){
							if(count($area_list) == 1){
								$area_value = "(". $area_list[0]['areaid'].")";
							}else{
								foreach ($area_list as $key=>$value)
								{
									$area_list_t[$key] = $value['areaid'];
								}
								$area_value = "(". implode(",",$area_list_t).")";

							}
						}else{
							$area_value = "(0)";
						}

						$sql = "select sum(product_number) from ".$GLOBALS['ecs']->table('products')." where areaid in ".$area_value." and goods_id=".$rowst['goods_id'];

						$arrt[$rowst['goods_id']]['number']    = $GLOBALS['db']->getOne($sql);
					}
					$row['gift'][$k]['specification'] =   $spe;
				}
			} else {
				$row['gift'] = '';
			}
			$row['pan_song'] = $pan_song;// 用户判断是否设置有赠送商品
			$favourable_lists[$j] = $row;
			$j=$j+1;

		}


	}

	return $favourable_lists;
}


/**
 * 取得购物车中已有的优惠活动及数量
 * @return  array
 */
function cart_favourable()
{
	$list = array();
	$sql = "SELECT is_gift, COUNT(*) AS num " .
			"FROM " . $GLOBALS['ecs']->table('cart') .
			" WHERE session_id = '" . SESS_ID . "'" .
			" AND rec_type = '" . CART_GENERAL_GOODS . "'" .
			" AND is_gift > 0" .
			" GROUP BY is_gift";
	$res = $GLOBALS['db']->query($sql);
	while ($row = $GLOBALS['db']->fetchRow($res))
	{
		$list[$row['is_gift']] = $row['num'];
	}

	return $list;
}

/**
 * 取得优惠范围描述
 * @param   array   $favourable     优惠活动
 * @return  string
 */
function act_range_desc($favourable)
{
	if ($favourable['act_range'] == FAR_BRAND)
	{
		$sql = "SELECT brand_name as goods_name ,brand_id as goods_id FROM " . $GLOBALS['ecs']->table('brand') .
		" WHERE brand_id " . db_create_in($favourable['act_range_ext']);
		$goods_list = $GLOBALS['db']->getAll($sql);

		return $goods_list;
	}
	elseif ($favourable['act_range'] == FAR_CATEGORY)
	{
		$sql = "SELECT cat_name as goods_name,cat_id as goods_id FROM " . $GLOBALS['ecs']->table('category') .
		" WHERE cat_id " . db_create_in($favourable['act_range_ext']);
		$goods_list = $GLOBALS['db']->getAll($sql);

		return $goods_list;
	}
	elseif ($favourable['act_range'] == FAR_GOODS)
	{
		$sql = "SELECT goods_name,goods_id FROM " . $GLOBALS['ecs']->table('goods') .
		" WHERE goods_id " . db_create_in($favourable['act_range_ext']);
		$goods_list = $GLOBALS['db']->getAll($sql);

		return $goods_list;
	}
	else
	{
		return '';
	}
}

/**
 * 根据购物车判断是否可以享受某优惠活动
 * @param   array   $favourable     优惠活动信息
 * @return  bool
 */
function favourable_available($favourable)
{
	/* 会员等级是否符合 */
	$user_rank = $_SESSION['user_rank'];
	if (strpos(',' . $favourable['user_rank'] . ',', ',' . $user_rank . ',') === false)
	{
		return false;
	}

	/* 优惠范围内的商品总额 */
	$amount = cart_favourable_amount($favourable);

	/* 金额上限为0表示没有上限 */
	return $amount >= $favourable['min_amount'] &&
	($amount <= $favourable['max_amount'] || $favourable['max_amount'] == 0);
}


/**
 * 取得购物车中某优惠活动范围内的总金额
 * @param   array   $favourable     优惠活动
 * @return  float
 */
function cart_favourable_amount($favourable)
{
	/* 查询优惠范围内商品总额的sql */
	$sql = "SELECT SUM(c.goods_price * c.goods_number) " .
			"FROM " . $GLOBALS['ecs']->table('cart') . " AS c, " . $GLOBALS['ecs']->table('goods') . " AS g " .
			"WHERE c.goods_id = g.goods_id " .
			"AND c.session_id = '" . SESS_ID . "' " .
			"AND c.rec_type = '" . CART_GENERAL_GOODS . "' " .
			"AND c.is_gift = 0 " .
			// "AND c.zengsong = 0 " .//过滤已参与买几活动的商品2016.9.23
	// "AND c.extension_code not like '%package_buy%' and dl_dlsp=1   " .//过滤已参与买几活动的商品2016.9.23
	"AND c.goods_id > 0 ";

	/* 根据优惠范围修正sql */
	if ($favourable['act_range'] == FAR_ALL)
	{
		// sql do not change
	}
	elseif ($favourable['act_range'] == FAR_CATEGORY)
	{
		/* 取得优惠范围分类的所有下级分类 */
		$id_list = array();
		$cat_list = explode(',', $favourable['act_range_ext']);
		foreach ($cat_list as $id)
		{
			$id_list = array_merge($id_list, array_keys(cat_list(intval($id), 0, false)));
		}

		$sql .= "AND g.cat_id " . db_create_in($id_list);
	}
	elseif ($favourable['act_range'] == FAR_BRAND)
	{
		$id_list = explode(',', $favourable['act_range_ext']);

		$sql .= "AND g.brand_id " . db_create_in($id_list);
	}
	else
	{
		$id_list = explode(',', $favourable['act_range_ext']);

		$sql .= "AND g.goods_id " . db_create_in($id_list);
	}

	/* 优惠范围内的商品总额 */
	return $GLOBALS['db']->getOne($sql);
}


/**
 * 购物车中是否已经有某优惠
 * @param   array   $favourable     优惠活动
 * @param   array   $cart_favourable购物车中已有的优惠活动及数量
 */
function favourable_used($favourable, $cart_favourable)
{
	if ($favourable['act_type'] == FAT_GOODS)
	{
		return isset($cart_favourable[$favourable['act_id']]) &&
		$cart_favourable[$favourable['act_id']] >= $favourable['act_type_ext'] &&
		$favourable['act_type_ext'] > 0;
	}
	else
	{
		return isset($cart_favourable[$favourable['act_id']]);
	}
}


/**
 * 比较优惠活动的函数，用于排序（把可用的排在前面）
 * @param   array   $a      优惠活动a
 * @param   array   $b      优惠活动b
 * @return  int     相等返回0，小于返回-1，大于返回1
 */
function cmp_favourable($a, $b)
{
	if ($a['available'] == $b['available'])
	{
		if ($a['sort_order'] == $b['sort_order'])
		{
			return 0;
		}
		else
		{
			return $a['sort_order'] < $b['sort_order'] ? -1 : 1;
		}
	}
	else
	{
		return $a['available'] ? -1 : 1;
	}
}


/**
 * 更新购物车中的赠送商品数量 long
 *
 * @access  public
 * @param   array   $arr
 * @return  void
 */
function flow_update_cart_song($arr){

	foreach ($arr AS $key => $val){
		$sql = "select * from ".$GLOBALS['ecs']->table('cart')." where rec_id = $key";
		$cart_info = $GLOBALS['db']->getRow($sql);
		if(!empty($cart_info)){
			if($cart_info['goods_number'] != $val){ //更新数量不相等的商品
				if($val < $cart_info['song_num']){ //小于划出去的数量，删第一个赠送活动
					$cat = explode(',',$cart_info['carta_id']);

					foreach($cat as $k=>$value){

						//删除正常商品关联的活动ID
						$sql = "select * from ".$GLOBALS['ecs']->table('cart')." where zengsong = 0 and carta_id like  '%".$value."%'";

						$cart_ze = $GLOBALS['db']->getAll($sql);

						foreach($cart_ze as $v){
							$catid = explode(',',$v['carta_id']);
							if(count($catid) >1){
								$rc = array();
								foreach($catid as $vc){
									if($vc != $value){
										$rc[]=$vc;
									}
								}
								$cat = implode(',',$rc);

								$sql = "select buy_goods_id from ".$GLOBALS['ecs']->table('cart_activity')." where recs_id=".$value;
								$by_goods = $GLOBALS['db']->getOne($sql);
								$by_list = unserialize($by_goods);
								$snum = 0;
								foreach($by_list as $vb){
									if($vb['rec_id'] == $v['rec_id']){
										$snum = $vb['ysong'];
									}
								}
								$sql = "update ".$GLOBALS['ecs']->table('cart')." set song_num=song_num - $snum,carta_id='".$cat."'".
									" where rec_id = ".$v['rec_id'];
							}else{
								$sql = "update ".$GLOBALS['ecs']->table('cart')." set song_num=0,carta_id=0".
									" where rec_id = ".$v['rec_id'];
							}

							$GLOBALS['db']->query($sql);
						}

						//删除赠品
						$sql = "select zengsong from ".$GLOBALS['ecs']->table('cart')." where zengsong >0 and carta_id = '".$value."'";
						$zeng = $GLOBALS['db']->getOne($sql);
						if($zeng == 1 || $zeng == 3){ //没设赠品

							$sql = "select * from ".$GLOBALS['ecs']->table('cart')." where zengsong >0 and carta_id = ".$value;

							$cart_song = $GLOBALS['db']->getAll($sql);

							foreach($cart_song as $values){
								$sql = "select count(*) from ".$GLOBALS['ecs']->table('cart')." where rec_id = ".$values['prec_id'];
								if($GLOBALS['db']->getOne($sql)){
									$sql = "update ".$GLOBALS['ecs']->table('cart')." set goods_number = goods_number + ".$values['goods_number']." where rec_id = ".$values['prec_id'];
									$GLOBALS['db']->query($sql);

									$sql = "delete from ".$GLOBALS['ecs']->table('cart')." where rec_id = ".$values['rec_id'];
									$GLOBALS['db']->query($sql);
								}else{
									$sql = "select product_sn from ".$GLOBALS['ecs']->table('products')." where product_id = ".$values['product_id'];
									$product_sn = $GLOBALS['db']->getOne($sql);
									$goods_price = get_final_price_new($values['goods_id'],$values['goods_number'],true,$values['goods_attr_id'],$_SESSION['area_rate_id'],$product_sn);

									$sql = "update ".$GLOBALS['ecs']->table('cart')." set rec_id = ".$values['prec_id'].", goods_price = ".$goods_price.", zengsong = 0, activity_id = 0, song_buy = 0, prec_id=0, song_num=0, carta_id=0 ".
										" where rec_id = ".$values['rec_id'];

									$GLOBALS['db']->query($sql);
								}
							}
							$sql = "delete from ".$GLOBALS['ecs']->table('cart_activity')." where recs_id = ".$value;
							$GLOBALS['db']->query($sql);

							//更新数量
							$sql = "update ".$GLOBALS['ecs']->table('cart')." set goods_number = $val where  rec_id = $key";

							$GLOBALS['db']->query($sql);

							$sql = "select * from ".$GLOBALS['ecs']->table('cart')." where rec_id = $key";
							$info = $GLOBALS['db']->getRow($sql);

							if($info['song_num'] < $info['goods_number']){
								break;
							}

						}
						elseif($zeng == 2){ //买几送几有赠品

							$sql = "delete from ".$GLOBALS['ecs']->table('cart')." where zengsong = 2 and  carta_id = ".$value;
							$GLOBALS['db']->query($sql);

							$sql = "delete from ".$GLOBALS['ecs']->table('cart_activity')." where recs_id = ".$value;
							$GLOBALS['db']->query($sql);

							//更新数量
							$sql = "update ".$GLOBALS['ecs']->table('cart')." set goods_number = $val where  rec_id = $key";

							$GLOBALS['db']->query($sql);

							$sql = "select * from ".$GLOBALS['ecs']->table('cart')." where rec_id = $key";
							$info = $GLOBALS['db']->getRow($sql);

							if($info['song_num'] < $info['goods_number']){
								break;
							}

						}
					}


				}else{ //更新数量
					$sql = "update ".$GLOBALS['ecs']->table('cart')." set goods_number = $val where  rec_id = $key";

					$GLOBALS['db']->query($sql);
				}
			}
		}
	}

}

/**
 * 获得用户的可用积分
 *
 * @access  private
 * @return  integral
 */
function flow_available_points($rate=0,$areaid=0)
{
	if(!empty($_SESSION['area_rate_id']))
	{
		$rate = $_SESSION['area_rate_id'];
	}
	$sql = "SELECT SUM(g.price * c.goods_number) ".
		"FROM " . $GLOBALS['ecs']->table('cart') . " AS c, " . $GLOBALS['ecs']->table('price_area') . " AS g " .
		"WHERE c.session_id = '" . SESS_ID . "' AND c.goods_id = g.goods_id AND c.is_gift = 0 AND g.price > 0 " .
		"AND c.rec_type = '" . CART_GENERAL_GOODS . "' and g.price_type='integral' AND g.areaid=$areaid AND areaid_rate=$rate";

	$val = intval($GLOBALS['db']->getOne($sql));

	// return integral_of_value($val); 修改地区前
	return $val;//修改地区后
}


?>