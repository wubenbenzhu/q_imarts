<?php
/**
 * 采集数据
 * Created by PhpStorm.
 * User: long
 * Date: 14-4-28
 * Time: 下午4:11
 */
define ( 'IN_ECS', true );

require (dirname ( __FILE__ ) . '/includes/init.php');
require_once (ROOT_PATH . '/' . ADMIN_PATH . '/includes/lib_goods.php');
include_once (ROOT_PATH . '/includes/cls_image.php');
$exc = new exchange ( $ecs->table ( 'goods' ), $db, 'goods_id', 'goods_name' );
require_once (ROOT_PATH . '/includes/lib_goods.php'); // by Leah
/* act操作项的初始化 */
if (empty ( $_REQUEST ['act'] )) {
	$_REQUEST ['act'] = 'view';
} else {
	$_REQUEST ['act'] = trim ( $_REQUEST ['act'] );
}

/*商品归属国家*/
$country_list_name = country_list_name();

$smarty->assign('country_list_name',$country_list_name);
/* 供货商名 */
$suppliers_list_name = suppliers_list_name();
$suppliers_exists = 1;
if (empty($suppliers_list_name))
{
	$suppliers_exists = 0;
}
$smarty->assign('suppliers_exists', $suppliers_exists);
$smarty->assign('suppliers_list_name', $suppliers_list_name);
if(isset($goods['cat_id']))
$smarty->assign('cat_list', cat_list(0, $goods['cat_id']));
$smarty->assign('brand_list', get_brand_list());
$areaname_online = area_exchange_rate_list();
$smarty->assign('areaname_online',$areaname_online);
if ($_REQUEST ['act'] == 'start') {
	$url = explode ( ",", $_POST [url] );
	foreach ( $url as $value ) {
		if (strpos ( $value, 'rakuten.tw' )) {
			$goods = get_rakuten ( $value );
			if ($goods) {
				if (into_data ( $goods )) {
					echo "<script>alert('採集成功！');javascript:history.back(-1);;</script>";
				}
			}
		} else if (strpos ( $value, 'pchome.com.tw' )) {
			$goods = get_pchome ( $value );
			if (into_data ( $goods )) {
				echo "<script>alert('採集成功！');javascript:history.back(-1);;</script>";
			}
		}
		else if (strpos ( $value, 'vvic.com' )) {
			$goods = get_vvic ( $value );
			if (into_data ( $goods )) {
				echo "<script>alert('採集成功！');javascript:history.back(-1);;</script>";
			}
		}
		else if (strpos ( $value, 'mollifix.com' )) {
			$goods = get_mollifix ( $value );
			if (into_data ( $goods )) {
				echo "<script>alert('採集成功！');javascript:history.back(-1);;</script>";
			}
		}
		else if (strpos ( $value, 'bracodes.com' )) {
		$goods = get_bracodes ( $value );
			$max_id = $GLOBALS ['db']->getOne ( "SELECT MAX(goods_id) + 1 FROM " . $GLOBALS ['ecs']->table ( 'goods' ) );
			$goods_sn = generate_goods_sn ( $max_id );
			$goods_name = trim ( $goods ['goods_name'] );
			$shop_price = intval ( trim ( $goods ['shop_price'] ) );
			$market_price = trim ( $goods ['market_price'] ) ? intval ( trim ( $goods ['market_price'] ) ) : intval ( trim ( $goods ['shop_price'] ) );
			
			$goods_brief = trim ( $goods ['goods_brief'] );
			$goods_desc = trim ( $goods ['goods_desc'] );
			$promote_price = ! empty ( $goods ['promote_price'] ) ? floatval ( $goods ['promote_price'] ) : 0;
			$is_promote = empty ( $promote_price ) ? 0 : 1;
			$promote_start_date = ($is_promote && ! empty ( $goods ['promote_start_date'] )) ? local_strtotime ( $goods ['promote_start_date'] ) : 0;
			$promote_end_date = ($is_promote && ! empty ( $_POST ['promote_end_date'] )) ? local_strtotime ( $goods ['promote_end_date'] ) : 0;
			$goods_weight = ! empty ( $goods ['goods_weight'] ) ? $goods ['goods_weight'] * $goods ['weight_unit'] : 0.3;
			$is_best = isset ( $goods ['is_best'] ) ? 1 : 0;
			$is_new = isset ( $goods ['is_new'] ) ? 1 : 0;
			$is_hot = isset ( $goods ['is_hot'] ) ? 1 : 0;
			$is_on_sale = isset ( $goods ['is_on_sale'] ) ? 1 : 0;
			$is_alone_sale = isset ( $goods ['is_alone_sale'] ) ? 1 : 0;
			$is_shipping = isset ( $goods ['is_shipping'] ) ? 1 : 0;
			$goods_number = isset ( $goods ['goods_number'] ) ? $goods ['goods_number'] : 0;
			$warn_number = isset ( $goods ['warn_number'] ) ? $goods ['warn_number'] : 0;
			$goods_type = isset ( $goods ['goods_type'] ) ? $goods ['goods_type'] : 0;
			$give_integral = isset ( $goods ['give_integral'] ) ? intval ( $goods ['give_integral'] ) : '-1';
			$rank_integral = isset ( $goods ['rank_integral'] ) ? intval ( $goods ['rank_integral'] ) : '-1';
			$suppliers_id = isset ( $goods ['suppliers_id'] ) ? intval ( $goods ['suppliers_id'] ) : '0';
			
			$goods_name_style = $goods ['goods_name_color'] . '+' . $goods ['goods_name_style'];
			
			$catgory_id = empty ( $goods ['cat_id'] ) ? '' : intval ( $goods ['cat_id'] );
			$brand_id = empty ( $goods ['brand_id'] ) ? '' : intval ( $goods ['brand_id'] );
			$goods_img = $goods ['goods_img'];
			$goods_thumb = $goods ['goods_thumb'];
			$original_img = $goods ['original_img'];
			
			$sql = "INSERT INTO " . $GLOBALS ['ecs']->table ( 'goods' ) . " (goods_name, goods_name_style, goods_sn, " . "cat_id, brand_id, shop_price, market_price, is_promote, " . "promote_start_date, promote_end_date, goods_img, goods_thumb, original_img, keywords, goods_brief, " . "seller_note, goods_weight, goods_number, warn_number, integral, give_integral, is_best, is_new, is_hot, " . "is_on_sale, is_alone_sale, is_shipping, goods_desc, add_time, last_update, goods_type, rank_integral, suppliers_id)" . "VALUES ('$goods_name', '$goods_name_style', '$goods_sn', '$catgory_id', " . "'$brand_id', '$shop_price', '$market_price', '$is_promote', " . "'$promote_start_date', '$promote_end_date', '$goods_img', '$goods_thumb', '$original_img', " . "'$goods[keywords]', '$goods_brief', '$goods[seller_note]', '$goods_weight', '$goods_number'," . " '$warn_number', '$goods[integral]', '$give_integral', '$is_best', '$is_new', '$is_hot', '$is_on_sale', '$is_alone_sale', $is_shipping, " . " '$goods_desc', '" . gmtime () . "', '" . gmtime () . "', '$goods_type', '$rank_integral', '$suppliers_id')";
			if(!empty($goods_img)&&! strstr ( $goods_img, 'http://' ))
			{
				get_file($goods_img,'./../'.$goods_img);//复制图片到内衣网目录
			}
			if(!empty($goods_thumb)&&! strstr ( $goods_thumb, 'http://' ))
			{
				get_file($goods_thumb,'./../'.$goods_thumb);//复制图片到内衣网目录
			}
			if(!empty($original_img)&&! strstr ( $original_img, 'http://' ))
			{
				get_file($original_img,'./../'.$original_img);//复制图片到内衣网目录
			}
			
			$re = $GLOBALS ['db']->query ( $sql );
			$goods_id = $GLOBALS ['db']->insert_id ();
			$sql = "INSERT INTO " . $GLOBALS ['ecs']->table ( 'goods_gallery' ) . " (goods_id, img_url, img_desc, thumb_url, img_original) " . "VALUES ('$goods_id', '$goods_img', '', '$goods_thumb', '$original_img')";
			$GLOBALS ['db']->query ( $sql );
			$goodimgs = get_incollectionmart_nyimg ( $value );
			foreach ( $goodimgs as $key => $value ) {
				if(!empty($value ['img_url'])&&! strstr ( $value ['img_url'], 'http://' ))
				{
					get_file($value ['img_url'],'./../'.$value ['img_url']);//复制图片到内衣网目录
				}
				if(!empty($value ['thumb_url'])&&! strstr ( $value ['thumb_url'], 'http://' ))
				{
					get_file($value ['thumb_url'],'./../'.$value ['thumb_url']);//复制图片到内衣网目录
				}
				if(!empty($value ['img_original'])&&! strstr ( $value ['img_original'], 'http://' ))
				{
					get_file($value ['img_original'],'./../'.$value ['img_original']);//复制图片到内衣网目录
				}
				
					$sql = "INSERT INTO " . $GLOBALS ['ecs']->table ( 'goods_gallery' ) . " (goods_id, img_url, img_desc, thumb_url, img_original) " . "VALUES ('$goods_id', '" . $value ['img_url'] . "', '', '" . $value ['thumb_url'] . "', '" . $value ['img_original'] . "')";
					$GLOBALS ['db']->query ( $sql );
				
			}
			if ($re) {
				echo "<script>alert('採集成功！');javascript:history.back(-1);;</script>";
			}
		}
		 else if (strpos ( $value, 'shop.deparee.com.tw' )) {
			$goods = get_deparee ( $value );
			if (into_data ( $goods )) {
				echo "<script>alert('採集成功！');javascript:history.back(-1);;</script>";
			}
		} elseif (strpos ( $value, 'pcstore.com.tw' )) {
			$goods = get_pcstore ( $value );
			if (into_data ( $goods )) {
				echo "<script>alert('採集成功！');javascript:history.back(-1);;</script>";
			}
		} elseif (strpos ( $value, 'momoshop.com.tw' )) {
			$goods = get_momoshop ( $value );
			if (into_data ( $goods )) {
				echo "<script>alert('採集成功！');javascript:history.back(-1);;</script>";
			}
		} elseif (strpos ( $value, 'etmall.com.tw' )) {
			$goods = get_etmall ( $value );
			if (into_data ( $goods )) {
				echo "<script>alert('採集成功！');javascript:history.back(-1);;</script>";
			}
		} elseif (strpos ( $value, 'shopping.payeasy.com.tw' )) {
			$goods = get_payeasy ( $value );
			if (into_data ( $goods )) {
				echo "<script>alert('採集成功！');javascript:history.back(-1);;</script>";
			}
		} elseif (strpos ( $value, 'holione.com.tw' )) {
			$goods = get_holione ( $value );
			if (into_data ( $goods )) {
				echo "<script>alert('採集成功！');javascript:history.back(-1);;</script>";
			}
		} elseif (strpos ( $value, 'tw.mall.yahoo.com' )) {
			$goods = get_yahoo ( $value );
			if (into_data ( $goods )) {
				echo "<script>alert('採集成功！');javascript:history.back(-1);;</script>";
			}
		} elseif (strpos ( $value, 'www.obdesign.com' )) {
			$goods = get_obdesign ( $value );
			if (into_data ( $goods )) {
				echo "<script>alert('採集成功！');javascript:history.back(-1);;</script>";
			}
		}elseif(strpos ( $value, 'bellewear.tw' ))
		{
			$goods = get_bellewear($value);
			if (into_data ( $goods )) {
				echo "<script>alert('採集成功！');javascript:history.back(-1);;</script>";
			}
		}
		elseif (strpos($value, 'mimingmart.com'))
		{
			
			$goods = get_mimingmart ( $value );
			
			if (into_data ( $goods )) {
				echo "<script>alert('採集成功！');javascript:history.back(-1);;</script>";
			}
		}
		elseif (strpos($value, 'yurubra.com.tw'))
		{
			$goods = get_yurubra($value);
			if (into_data ( $goods )) {
				echo "<script>alert('採集成功！');javascript:history.back(-1);;</script>";
			}
		} 
		elseif (strpos ( $value, 'shop.ftv.com' )) {
			$goods = get_shop_ftv ( $value );
			if (into_data ( $goods )) {
				echo "<script>alert('採集成功！');javascript:history.back(-1);;</script>";
			}
		} elseif (strpos ( $value, 'incollectionmart.com' )) {
			$goods = get_incollectionmart ( $value );
			$max_id = $GLOBALS ['db']->getOne ( "SELECT MAX(goods_id) + 1 FROM " . $GLOBALS ['ecs']->table ( 'goods' ) );
			$goods_sn = generate_goods_sn ( $max_id );
			$goods_name = trim ( $goods ['goods_name'] );
			$shop_price = intval ( trim ( $goods ['shop_price'] ) );
			$market_price = trim ( $goods ['market_price'] ) ? intval ( trim ( $goods ['market_price'] ) ) : intval ( trim ( $goods ['shop_price'] ) );
			
			$goods_brief = trim ( $goods ['goods_brief'] );
			$goods_desc = trim ( $goods ['goods_desc'] );
			$promote_price = ! empty ( $goods ['promote_price'] ) ? floatval ( $goods ['promote_price'] ) : 0;
			$is_promote = empty ( $promote_price ) ? 0 : 1;
			$promote_start_date = ($is_promote && ! empty ( $goods ['promote_start_date'] )) ? local_strtotime ( $goods ['promote_start_date'] ) : 0;
			$promote_end_date = ($is_promote && ! empty ( $_POST ['promote_end_date'] )) ? local_strtotime ( $goods ['promote_end_date'] ) : 0;
			$goods_weight = ! empty ( $goods ['goods_weight'] ) ? $goods ['goods_weight'] * $goods ['weight_unit'] : 0.3;
			$is_best = isset ( $goods ['is_best'] ) ? 1 : 0;
			$is_new = isset ( $goods ['is_new'] ) ? 1 : 0;
			$is_hot = isset ( $goods ['is_hot'] ) ? 1 : 0;
			$is_on_sale = isset ( $goods ['is_on_sale'] ) ? 1 : 0;
			$is_alone_sale = isset ( $goods ['is_alone_sale'] ) ? 1 : 0;
			$is_shipping = isset ( $goods ['is_shipping'] ) ? 1 : 0;
			$goods_number = isset ( $goods ['goods_number'] ) ? $goods ['goods_number'] : 0;
			$warn_number = isset ( $goods ['warn_number'] ) ? $goods ['warn_number'] : 0;
			$goods_type = isset ( $goods ['goods_type'] ) ? $goods ['goods_type'] : 0;
			$give_integral = isset ( $goods ['give_integral'] ) ? intval ( $goods ['give_integral'] ) : '-1';
			$rank_integral = isset ( $goods ['rank_integral'] ) ? intval ( $goods ['rank_integral'] ) : '-1';
			$suppliers_id = isset ( $goods ['suppliers_id'] ) ? intval ( $goods ['suppliers_id'] ) : '0';
			
			$goods_name_style = $goods ['goods_name_color'] . '+' . $goods ['goods_name_style'];
			
			$catgory_id = empty ( $goods ['cat_id'] ) ? '' : intval ( $goods ['cat_id'] );
			$brand_id = empty ( $goods ['brand_id'] ) ? '' : intval ( $goods ['brand_id'] );
			$goods_img = $goods ['goods_img'];
			$goods_thumb = $goods ['goods_thumb'];
			$original_img = $goods ['original_img'];
			
			$sql = "INSERT INTO " . $GLOBALS ['ecs']->table ( 'goods' ) . " (goods_name, goods_name_style, goods_sn, " . "cat_id, brand_id, shop_price, market_price, is_promote, " . "promote_start_date, promote_end_date, goods_img, goods_thumb, original_img, keywords, goods_brief, " . "seller_note, goods_weight, goods_number, warn_number, integral, give_integral, is_best, is_new, is_hot, " . "is_on_sale, is_alone_sale, is_shipping, goods_desc, add_time, last_update, goods_type, rank_integral, suppliers_id)" . "VALUES ('$goods_name', '$goods_name_style', '$goods_sn', '$catgory_id', " . "'$brand_id', '$shop_price', '$market_price', '$is_promote', " . "'$promote_start_date', '$promote_end_date', '$goods_img', '$goods_thumb', '$original_img', " . "'$goods[keywords]', '$goods_brief', '$goods[seller_note]', '$goods_weight', '$goods_number'," . " '$warn_number', '$goods[integral]', '$give_integral', '$is_best', '$is_new', '$is_hot', '$is_on_sale', '$is_alone_sale', $is_shipping, " . " '$goods_desc', '" . gmtime () . "', '" . gmtime () . "', '$goods_type', '$rank_integral', '$suppliers_id')";
			if(!empty($goods_img)&&! strstr ( $goods_img, 'http://' ))
			{
				get_file($goods_img,'./../'.$goods_img);//复制图片到内衣网目录
			}
			if(!empty($goods_thumb)&&! strstr ( $goods_thumb, 'http://' ))
			{
				get_file($goods_thumb,'./../'.$goods_thumb);//复制图片到内衣网目录
			}
			if(!empty($original_img)&&! strstr ( $original_img, 'http://' ))
			{
				get_file($original_img,'./../'.$original_img);//复制图片到内衣网目录
			}
			
			$re = $GLOBALS ['db']->query ( $sql );
			$goods_id = $GLOBALS ['db']->insert_id ();
			$sql = "INSERT INTO " . $GLOBALS ['ecs']->table ( 'goods_gallery' ) . " (goods_id, img_url, img_desc, thumb_url, img_original) " . "VALUES ('$goods_id', '$goods_img', '', '$goods_thumb', '$original_img')";
			$GLOBALS ['db']->query ( $sql );
			$goodimgs = get_incollectionmart_nyimg ( $value );
			foreach ( $goodimgs as $key => $value ) {
				if(!empty($value ['img_url'])&&! strstr ( $value ['img_url'], 'http://' ))
				{
					get_file($value ['img_url'],'./../'.$value ['img_url']);//复制图片到内衣网目录
				}
				if(!empty($value ['thumb_url'])&&! strstr ( $value ['thumb_url'], 'http://' ))
				{
					get_file($value ['thumb_url'],'./../'.$value ['thumb_url']);//复制图片到内衣网目录
				}
				if(!empty($value ['img_original'])&&! strstr ( $value ['img_original'], 'http://' ))
				{
					get_file($value ['img_original'],'./../'.$value ['img_original']);//复制图片到内衣网目录
				}
				
					$sql = "INSERT INTO " . $GLOBALS ['ecs']->table ( 'goods_gallery' ) . " (goods_id, img_url, img_desc, thumb_url, img_original) " . "VALUES ('$goods_id', '" . $value ['img_url'] . "', '', '" . $value ['thumb_url'] . "', '" . $value ['img_original'] . "')";
					$GLOBALS ['db']->query ( $sql );
				
			}
			if ($re) {
				echo "<script>alert('採集成功！');javascript:history.back(-1);;</script>";
			}
		}
	}
} 
elseif ($_REQUEST ['act'] == 'view')
{
	$smarty->display ( 'collection.htm' );
}

elseif($_REQUEST['act'] == 'insert_pro')
{
	$img_id = empty($_GET['img_id'])? 0 : intval($_GET['img_id']);
	
	//获取其中一条图片id
    $sql = "SELECT * FROM ".$GLOBALS['ecs']->table('goods_gallery')." WHERE  img_id > '" .$img_id."' ORDER BY img_id ASC";
    $result = $GLOBALS['db']->getRow($sql);
	
	if(empty($result['img_id'])){
        make_json_error('补全完成');
    }
    
    if($result['img_url'] == '' && $result['thumb_url'] == '' && $result['img_original'] == ''){
        $sql = "DELETE FROM ".$GLOBALS['ecs']->table('goods_gallery')." WHERE img_id = '" . $result['img_id'] . "'";
        $GLOBALS['db']->query($sql);
    }
    $sub_original = substr($result['img_original'] ,0,7);
    $sub_thumb = substr($result['thumb_url'] ,0,7);
    $sub_big = substr($result['img_url'] ,0,7);
   
    $arr = '';

    if($sub_original == 'images/'){
       $arr .= 1;
    }
    elseif($sub_original == 'http://'){
        $Status_code =  check_data($result['img_original']);
        if($Status_code == '200'){
           $arr .= 1;
        }
        elseif($Status_code == '404'){
           $arr .= 0;
        }
        else{
            //超时，自动断开
            make_json_error('操作超時');

        }
    }
    else{
        $arr .= 0;
    }

    if($sub_thumb == 'images/'){
       $arr .= 1;
    }
    elseif($sub_thumb == 'http://'){
        $Status_code =  check_data($result['thumb_url']);
        if($Status_code == '200'){
           $arr .= 1;
        }
        elseif($Status_code == '404'){
           $arr .= 0;
        }
        else{           
            //超时，自动断开
            make_json_error('操作超時');
        }
    }
    else{
        $arr .= 0;
    }

    if($sub_big == 'images/'){
       $arr .= 1;
    }
    elseif($sub_big == 'http://'){
        $Status_code =  check_data($result['img_url']);
        if($Status_code == '200'){
           $arr .= 1;
        }
        elseif($Status_code == '404'){
           $arr .= 0;
        }
        else{
           ///超时，自动断开
        	make_json_error('操作超時');
        }
    }
    else{
        $arr .= 0;
    }

    if($arr =='111'){
    	$sql = '';
    }
    elseif($arr == '011'){
        $sql = "UPDATE ".$GLOBALS['ecs']->table('goods_gallery')." SET img_original= '". $result['img_url'] ."' WHERE img_id = '" .$result['img_id']. "'";
    }
    elseif($arr == '101'){
    	$sql = "UPDATE ".$GLOBALS['ecs']->table('goods_gallery')." SET thumb_url= '". $result['img_original'] ."' WHERE img_id = '" .$result['img_id']. "'";
    }
    elseif($arr == '110') {
    	$sql = "UPDATE ".$GLOBALS['ecs']->table('goods_gallery')." SET img_url= '". $result['img_original'] ."' WHERE img_id = '" .$result['img_id']. "'";
    }
    elseif($arr == '001'){
        $sql = "UPDATE ".$GLOBALS['ecs']->table('goods_gallery')." SET img_original= '". $result['img_url'] ."' , thumb_url= '". $result['img_url'] ."' WHERE img_id = '" .$result['img_id']. "'";
    }
    elseif($arr == '010'){
        $sql = "UPDATE ".$GLOBALS['ecs']->table('goods_gallery')." SET img_original= '". $result['thumb_url'] ."', img_url='". $result['thumb_url'] ."' WHERE img_id = '" .$result['img_id']. "'";
    }
    elseif($arr == '100'){
        $sql = "UPDATE ".$GLOBALS['ecs']->table('goods_gallery')." SET thumb_url= '". $result['img_original'] ."', img_url='". $result['img_original'] ."' WHERE img_id = '" .$result['img_id']. "'";
    }
    else{
        $sql = "DELETE FROM ".$GLOBALS['ecs']->table('goods_gallery')." WHERE img_id = '" .$result['img_id']. "'";
    }

    if($sql !==''){
    	$GLOBALS ['db']->query ( $sql );
    }

    $res['img_id'] = $result['img_id'];
    make_json_result($res);
}


function get_file($url,$folder){
	$url = str_replace('/', "\\", $url);
	$url = 'C:\inetpub\wwwroot\bracodes\\'.$url;
	set_time_limit(24*60*60); //限制最大的执行时间
	$destination_folder=$folder?$folder.'':''; //文件下载保存目录
	$newfname=$destination_folder;//文件PATH
	$file=fopen($url,'rb');
	 
	if($file){
		$newf=fopen($newfname,'wb');
		if($newf){
			while(!feof($file)){
				fwrite($newf,fread($file,1024*8),1024*8);
			}
		}
		if($file){
			fclose($file);
		}
		if($newf){
			fclose($newf);
		}
	}
}
function get_vvic($url)
{
	$good = array();
	if (strpos ( $url, 'www.vvic.com' ))
	{
		$bodys = curl_main($url);
		preg_match_all('/window.COUNTLY_ITEMID = \'(.*?)\'/is', $bodys,$match);
		
		$url = 'https://app.vvic.com/v1/item?id='.$match[1][0];
		
	}else 
	{
		$url  = str_replace('item/','v1/item?id=',$url);
		$url  = str_replace('m.','app.',$url);
	}
	
	
	
	
	$unparsed_json = file_get_contents($url);
	
	//$json_object = json_decode($unparsed_json);
	$goods_list = json_decode($unparsed_json, true);    // Associative array
	$good ['goods_name'] = $goods_list['data']['item']['title'];
	$good ['goods_url_img'] = $goods_list['data']['item']['imgs'][0];
	$good ['shop_price'] = $goods_list['data']['item']['max_price'];
	$good ['market_price'] =$goods_list['data']['item']['max_price'];
	$good ['goods_brief'] = '';
	$good ['imgs'] = $goods_list['data']['item']['imgs'];
	$good ['goods_desc'] =$goods_list['data']['item']['desc'];
	
	return $good;

}
function get_mimingmart($url)
{
	$good = array();
	$bodys = curl_main($url);
	
	
	preg_match_all('/<div class="product-image-preview-container" id="gallery">(.*?)<\/div>.*?<div class="product-title.*?">(.*?)<\/div>.*?<div class="medium-desc">(.*?)<div class="available-at">.*?<td class="sku-price">HK(.*?)<\/td>.*?<td class="sku-price">HK(.*?)<\/td>.*?<input type="radio" id="benefits-tab" name="product-tab-group" checked="checked" \/>(.*?)<\/div>.*?<input type="radio" id="usage-tab" name="product-tab-group" \/>(.*?)<\/div>.*?<input type="radio" id="ingredients-tab" name="product-tab-group" \/>(.*?)<\/div>/is', $bodys,$match);
	

	if(empty($match[2][0]))
	{
		
		preg_match_all('/<div class="product-image-preview-container" id="gallery">(.*?)<\/div>.*?<div class="product-title">(.*?)<\/div>.*?<div class="medium-desc">(.*?)<div class="available-at">.*?<td class="sku-price"><span class="strikethrough">HK(.*?)<\/td>.*?<td class="sku-price">HK(.*?)<\/td>.*?<input type="radio" id="benefits-tab" name="product-tab-group" checked="checked" \/>(.*?)<\/div>.*?<input type="radio" id="ingredients-tab" name="product-tab-group" \/>(.*?)<\/div>/is', $bodys,$match);
		
		if(empty($match[1][0]))
		{
			
			
			preg_match_all('/<div class="product-image-preview-container" id="gallery">(.*?)<\/div>.*?<div class="product-title">(.*?)<\/div>.*?<div class="medium-desc">(.*?)<div class="available-at">.*?<td class="sku-price">HK(.*?)<\/td>.*?<input type="radio" id="benefits-tab" name="product-tab-group" checked="checked" \/>(.*?)<\/div>.*?<input type="radio" id="usage-tab" name="product-tab-group" \/>(.*?)<\/div>.*?<input type="radio" id="ingredients-tab" name="product-tab-group" \/>(.*?)<\/div>/is', $bodys,$match);
			
			if(empty($match[1][0]))
			{
				
				preg_match_all('/<div class="product-image-preview-container" id="gallery">(.*?)<\/div>.*?<div class="product-title">(.*?)<\/div>.*?<div class="medium-desc">(.*?)<div class="available-at">.*?<td class="sku-price"><span class="strikethrough">HK(.*?)<\/td>.*?<td class="sku-price">HK(.*?)<\/td>/is', $bodys,$match);
				
				if (empty($match[7][0]))
				{
					
					preg_match_all('/<div class="product-image-preview-container" id="gallery">(.*?)<\/div>.*?<div class="product-title">(.*?)<\/div>.*?<div class="medium-desc">(.*?)<div class="available-at">.*?<td class="sku-price">(.*?)<\/td>.*?<td class="sku-price">HK(.*?)<\/td>.*?<div class="tab">(.*?)<\/div>/is', $bodys,$match);
					
					if(empty($match[1][0]))
					{
						
						preg_match_all('/<div class="product-image-preview-container" id="gallery">(.*?)<\/div>.*?<div class="product-title">(.*?)<\/div>.*?<div class="medium-desc">(.*?)<div class="available-at">.*?<td class="sku-price">HK(.*?)<\/td>.*?<input type="radio" id="benefits-tab" name="product-tab-group" checked="checked" \/>(.*?)<\/div>.*?<input type="radio" id="usage-tab" name="product-tab-group" \/>(.*?)<\/div>.*?<input type="radio" id="ingredients-tab" name="product-tab-group" \/>(.*?)<\/div>/is', $bodys,$match);
						
						if(empty($match[1][0]))
						{
							
							preg_match_all('/<div class="product-image-preview-container" id="gallery">(.*?)<\/div>.*?<div class="product-title">(.*?)<\/div>.*?<div class="medium-desc">(.*?)<div class="available-at">.*?<td class="sku-price"><span class="strikethrough">HK(.*?)<\/td>.*?<td class="sku-price">HK(.*?)<\/td>/is', $bodys,$match);
							
							if(empty($match[1][0]))
							{
								
								preg_match_all('/<div class="product-image-preview-container" id="gallery">(.*?)<\/div>.*?<div class="product-title">(.*?)<\/div><div class="feature">(.*?)<\/div>.*?<td class="sku-price">HK(.*?)<\/td>/is', $bodys,$match);
								
								$good ['goods_name'] = strip_tags($match [2] [0]);
								//$good ['goods_url_img'] = $match [1] [0];
								$good ['shop_price'] = str_replace ( "$", "", trim ( $match [4] [0] ) );
								$good ['market_price'] = str_replace ( "$", "", trim ( $match [4] [0] ) );
								$good ['goods_brief'] = strip_tags($match [3] [0]);
								
								
								
							}
							if(empty($match[2][0]))
							{
								
								preg_match_all('/<div class="product-image-preview-container" id="gallery">(.*?)<\/div>.*?<div class="product-title.*?">(.*?)<\/div>.*?<div class="medium-desc">(.*?)<div class="available-at">.*?<th class="sku-price">(.*?)<\/th>.*?<td class="sku-price">HK(.*?)<\/td>.*?<input type="radio" id="benefits-tab" name="product-tab-group" checked="checked" \/>(.*?)<\/div>.*?<input type="radio" id="usage-tab" name="product-tab-group" \/>(.*?)<\/div><div class="tab">.*?<input type="radio" id="ingredients-tab" name="product-tab-group" \/>(.*?)<div id="ajaxloader".*?/is', $bodys,$match);								
								$good ['goods_name'] = strip_tags($match [2] [0]);
								//$good ['goods_url_img'] = $match [1] [0];
								$good ['shop_price'] = str_replace ( "$", "", trim ( $match [5] [0] ) );
								$good ['market_price'] = str_replace ( "$", "", trim ( $match [4] [0] ) );
								$good ['goods_brief'] = strip_tags($match [3] [0]);
								$good ['goods_desc'] = str_replace ( "'", "", $match [6] [0] ).str_replace ( "'", "", $match [7] [0] ).str_replace ( "'", "", $match [8] [0] );
							}
							
							if(empty($match[2][0]))
							{
								
								preg_match_all('/<div class="product-image-preview-container" id="gallery">(.*?)<\/div>.*?<div class="product-title.*?">(.*?)<\/div>.*?<div class="medium-desc">(.*?)<div class="available-at">.*?<th class="sku-price">(.*?)<\/th>.*?<td class="sku-price">HK(.*?)<\/td>.*?<input type="radio" id="usage-tab" name="product-tab-group" \/>(.*?)<\/div><div class="tab">.*?<input type="radio" id="ingredients-tab" name="product-tab-group" \/>(.*?)<div id="ajaxloader".*?/is', $bodys,$match);
								
								$good ['goods_name'] = strip_tags($match [2] [0]);
								//$good ['goods_url_img'] = $match [1] [0];
								$good ['shop_price'] = str_replace ( "$", "", trim ( $match [5] [0] ) );
								$good ['market_price'] = str_replace ( "$", "", trim ( $match [4] [0] ) );
								$good ['goods_brief'] = strip_tags($match [3] [0]);
								$good ['goods_desc'] = str_replace ( "'", "", $match [6] [0] ).str_replace ( "'", "", $match [7] [0] );
							}if(empty($match[2][0]))
							{
								
								preg_match_all('/<div class="product-image-preview-container" id="gallery">(.*?)<\/div>.*?<div class="product-title.*?">(.*?)<\/div>.*?<div class="medium-desc">(.*?)<div class="available-at">.*?<th class="sku-price">(.*?)<\/th>.*?<td class="sku-price">HK(.*?)<\/td>.*?<input type="radio" id="usage-tab" name="product-tab-group" \/>(.*?)<div id="ajaxloader".*?/is', $bodys,$match);
								
								$good ['goods_name'] = strip_tags($match [2] [0]);
								//$good ['goods_url_img'] = $match [1] [0];
								$good ['shop_price'] = str_replace ( "$", "", trim ( $match [5] [0] ) );
								$good ['shop_price'] = str_replace ( ",", "", $good ['shop_price'] );
								$good ['market_price'] = str_replace ( "$", "", trim ( $match [4] [0] ) );
								$good ['goods_brief'] = strip_tags($match [3] [0]);
								$good ['goods_desc'] = str_replace ( "'", "", $match [6] [0]  );
								
							}if(empty($match[2][0]))
							{
								
								preg_match_all('/<div class="product-image-preview-container" id="gallery">(.*?)<\/div>.*?<div class="product-title.*?">(.*?)<\/div>.*?<div class="medium-desc">(.*?)<div class="available-at">.*?<th class="sku-price">(.*?)<\/th>.*?<td class="sku-price">HK(.*?)<\/td>.*?<input type="radio" id="ingredients-tab" name="product-tab-group" \/>(.*?)<div id="ajaxloader".*?/is', $bodys,$match);
								
								
								$good ['goods_name'] = strip_tags($match [2] [0]);
								//$good ['goods_url_img'] = $match [1] [0];
								$good ['shop_price'] = str_replace ( "$", "", trim ( $match [5] [0] ) );
								$good ['shop_price'] = str_replace ( ",", "", trim ( $good ['shop_price'] ) );
								
								$good ['market_price'] = str_replace ( "$", "", trim ( $match [4] [0] ) );
								$good ['goods_brief'] = strip_tags($match [3] [0]);
								$good ['goods_desc'] = str_replace ( "'", "", $match [6] [0]  );
							}
							
							if(empty($match[2][0]))
							{
								preg_match_all('/<div class="product-image-preview-container" id="gallery">(.*?)<\/div>.*?<div class="product-title.*?">(.*?)<\/div>.*?<div class="medium-desc">(.*?)<div class="available-at">.*?<th class="sku-price">(.*?)<\/th>.*?<td class="sku-price">HK(.*?)<\/td>.*?<input type="radio" id="benefits-tab" name="product-tab-group".*?\/>(.*?)<div id="ajaxloader".*?/is', $bodys,$match);
								
							
								$good ['goods_name'] = strip_tags($match [2] [0]);
								//$good ['goods_url_img'] = $match [1] [0];
								$good ['shop_price'] = str_replace ( "$", "", trim ( $match [5] [0] ) );
								$good ['shop_price'] = str_replace ( ",", "", trim ( $good ['shop_price'] ) );
								
								$good ['market_price'] = str_replace ( "$", "", trim ( $match [4] [0] ) );
								$good ['goods_brief'] = strip_tags($match [3] [0]);
								$good ['goods_desc'] = str_replace ( "'", "", $match [6] [0]  );
							}
							if(empty($match[2][0]))
							{
								
								preg_match_all('/<div class="product-image-preview-container" id="gallery">(.*?)<\/div>.*?<div class="product-title.*?">(.*?)<\/div>.*?<div class="medium-desc">(.*?)<div class="available-at">.*?<input type="radio" id="usage-tab" name="product-tab-group".*?\/>(.*?)<div id="ajaxloader".*?/is', $bodys,$match);
								$good ['goods_name'] = strip_tags($match [2] [0]);
								//$good ['goods_url_img'] = $match [1] [0];
								
								$good ['goods_brief'] = strip_tags($match [3] [0]);
								$good ['goods_desc'] = str_replace ( "'", "", $match [4] [0]  );
							}
							if(empty($match[2][0]))
							{
								preg_match_all('/<div class="product-image-preview-container" id="gallery">(.*?)<\/div>.*?<div class="product-title.*?">(.*?)<\/div>.*?<td class="sku-price">HK(.*?)<\/td>.*?<div class="product-tabs">(.*?)<div id="ajaxloader".*?/is', $bodys,$match);
								
								$good ['goods_name'] = strip_tags($match [2] [0]);
								//$good ['goods_url_img'] = $match [1] [0];
								$good ['shop_price'] = str_replace ( "$", "", trim ( $match [3] [0] ) );
								$good ['market_price'] = str_replace ( "$", "", trim ( $match [3] [0] ) );
								$good ['goods_brief'] = strip_tags($match [4] [0]);
								$good ['goods_desc'] = str_replace ( "'", "", $match [4] [0]  );
								
							}
							else 
							{
								
								
								$good ['goods_name'] = strip_tags($match [2] [0]);
								//$good ['goods_url_img'] = $match [1] [0];
								if(empty($good ['shop_price']))
								{
								$good ['shop_price'] = str_replace ( "$", "", trim ( $match [5] [0] ) );
								$good ['market_price'] = str_replace ( "$", "", trim ( $match [5] [0] ) );
								}
								if(empty($good ['goods_brief']))
								{
								$good ['goods_brief'] = strip_tags($match [3] [0]);
								}
								
							}
							
							
						}else
						{
							
							$good ['goods_name'] = strip_tags($match [2] [0]);
							//$good ['goods_url_img'] = $match [1] [0];
							$good ['shop_price'] = str_replace ( "$", "", trim ( $match [4] [0] ) );
							//$good ['market_price'] = str_replace ( "$", "", trim ( $match [5] [0] ) );
							$good ['goods_brief'] = strip_tags($match [3] [0]);
							$good ['goods_desc'] = str_replace ( "'", "", $match [5] [0] );
						}
					}
				}
				
				$good ['goods_name'] = strip_tags($match [2] [0]);
				//$good ['goods_url_img'] = $match [1] [0];
				if(empty($good ['shop_price']))
				{
				$good ['shop_price'] = str_replace ( "$", "", trim ( $match [5] [0] ) );
				$good ['shop_price'] = str_replace ( ",", "", trim ( $good ['shop_price'] ) );
				$good ['market_price'] = str_replace ( "$", "", trim ( $match [5] [0] ) );
				$good ['market_price'] = str_replace ( ",", "", trim ( $good ['market_price'] ) );
				}
				if(empty($good ['goods_brief']))
				{
					$good ['goods_brief'] = strip_tags($match [3] [0]);
				}
				
				preg_match_all('/<div id="top-bar-wrap" class="clr hide-tablet-mobile">.*?<div data-thumb="(.*?)" data-thumb-alt.*?<h2 class="single-post-title product_title entry-title" itemprop="name">(.*?)<\/h2>.*?<bdi>(.*?)<\/bdi>.*?<div class="woocommerce-product-details__short-description">(.*?)<\/div>.*?<div class="woocommerce-Tabs-panel woocommerce-Tabs-panel--description panel entry-content wc-tab" id="tab-description" role="tabpanel" aria-labelledby="tab-title-description".*?>(.*?)<div class="woocommerce-Tabs-panel woocommerce-Tabs-panel--reviews panel entry-content wc-tab" id="tab-reviews" role="tabpanel" aria-labelledby="tab-title-reviews".*?<div class="oew-product-share clr">/is', $bodys,$match);
				//1111111111111111111
				$good ['goods_name'] = strip_tags($match [2] [0]);
				//$good ['goods_url_img'] = $match [1] [0];
				$good ['shop_price'] = str_replace ( "$", "", trim ( $match [3] [0] ) );
				//$good ['market_price'] = str_replace ( "$", "", trim ( $match [5] [0] ) );
				$good ['goods_brief'] = strip_tags($match [4] [0]);
				$good ['goods_desc'] = $match [5] [0] ;
				$good ['goods_url_img'] = $match [1] [0];
				$good ['imgs'] = $good ['goods_url_img'];
				
				preg_match_all('/data-large_image="(.*?)"/is', $bodys,$match22);
				if(isset($match22[1][0]))
				{
					$good ['goods_url_img'] =$match22[1][0];
					$good ['imgs'] = $good ['goods_url_img'];
				}
				/*
				if(strpos($good ['goods_url_img'],'http') == false&&strpos($good ['goods_url_img'],'https')== false){
					$good ['goods_url_img'] ='http:'.$good ['goods_url_img'];
					$good ['imgs'] = $good ['goods_url_img'];
				}*/
				
				
				
				return $good;
				
			}else
			{
				
				$good ['goods_name'] = strip_tags($match [2] [0]);
				//$good ['goods_url_img'] = $match [1] [0];
				$good ['shop_price'] = str_replace ( "$", "", trim ( $match [4] [0] ) );
				//$good ['market_price'] = str_replace ( "$", "", trim ( $match [5] [0] ) );
				$good ['goods_brief'] = strip_tags($match [3] [0]);
				$good ['goods_desc'] = str_replace ( "'", "", $match [5] [0] ).str_replace ( "'", "", $match [6] [0] ).str_replace ( "'", "", $match [7] [0] );
			}
			
		}
		else
		{
			
			$good ['goods_name'] = strip_tags($match [2] [0]);
			//$good ['goods_url_img'] = $match [1] [0];
			$good ['shop_price'] = str_replace ( "$", "", trim ( $match [5] [0] ) );
			$good ['market_price'] = str_replace ( "$", "", trim ( $match [5] [0] ) );
			$good ['goods_brief'] = strip_tags($match [3] [0]);
			$good ['goods_desc'] = str_replace ( "'", "", $match [6] [0] ).str_replace ( "'", "", $match [7] [0] );
		}
	}else
	{
		
		$good ['goods_name'] = strip_tags($match [2] [0]);
		//$good ['goods_url_img'] = $match [1] [0];
		$good ['shop_price'] = str_replace ( "$", "", trim ( $match [4] [0] ) );
		$good ['market_price'] = str_replace ( "$", "", trim ( $match [4] [0] ) );
		$good ['goods_brief'] = strip_tags($match [3] [0]);
		$good ['goods_desc'] = str_replace ( "'", "", $match [6] [0] ).str_replace ( "'", "", $match [7] [0] ).str_replace ( "'", "", $match [8] [0] );		
	}
	preg_match_all ( '/img src="(.*?);/is', $match [1] [0], $imgs );
	$imglist = array ();
	foreach ( $imgs [1] as $key => $value ) {
		if($key == 0)
		{
			$good ['goods_url_img'] = "https://shop.mimingmart.com".$value;
		}else
		{
			$imglist [$key] = "https://shop.mimingmart.com".$value;
		}
	}	
	
	$good ['goods_desc'] = str_replace ( "'", "", $good ['goods_desc'] );
	$good ['goods_brief'] = str_replace ( "'", "", $good ['goods_brief'] );
	$good ['goods_name'] = strip_tags(str_replace ( "'", "", $good ['goods_name'] ));
	$good ['imgs'] = $imglist;	
	
	return  $good;
}
// 采集内衣.com 详情页数据 long
function get_incollectionmart_nyimg($value) {
	preg_match ( '/id=(.*?)/iU', $value, $tt );
	$url = $tt [1];
	$link = mysql_connect ( "localhost", "root", "dk288771" );
	$db = mysql_select_db ( "hanhao3_imc" ); // 选择数据库
	mysql_query ( "set names utf8", $link ); // 设定编码方式
	$sql = "Select * from ecs_goods_gallery where goods_id= " . $url;
	$result = mysql_query ( $sql, $link ); // 执行SELECT查询
	$arr = array ();
	while ( $rs = mysql_fetch_assoc ( $result ) ) {
		
		$arr [] = $rs;
	}
	
	return $arr;
}
//采集holione.com.tw 详情页数据wuxurong
function get_holione($url)
{
	$good = array();
	$bodys = curl_main($url);
	preg_match_all("/<a.*?'product_zoom'.*?<img src='(.*?)'.*?<td class=\"product_name\">(.*?)<\/td>.*?<td class=\"product_context\">.*?(.*?)<\/td>.*?<td class=\"product_price1\">(.*?)<\/td>.*?<span class=\"product_price3_dollar_sign\">(.*?)<\/td>/is",$bodys,$match);
	preg_match('/pid_for_show=(.*?)&/iU',$url,$inid);
	if(empty($inid[1]))
	{
		preg_match('/pid_for_show=(.*?)/iU',$url,$inid);
	}
	$inurl1 = "http://www.holione.com.tw/ajax_product_module_api.php?module_type=characteristic&product_sn=".$inid[1];
	$inurl2 = "http://www.holione.com.tw/ajax_product_module_api.php?module_type=standards&product_sn=".$inid[1];
	$cnbodys = curl_main($inurl1);
	preg_match_all('/<div.*?>(.*?)<\/div>/is',$cnbodys,$cnmatch1);
	$cnbodys2 = curl_main($inurl2);
	preg_match_all('/<div.*?>(.*?)<\/div>/is',$cnbodys2,$cnmatch2);
	$cnmatch2[1][0] = str_replace ( '【版權聲明】本網站BeautyFocus美麗焦點圖片和文字為活力網整合行銷有限公司版權所有，轉載必究。', '', $cnmatch2[1][0] );
	$good ['goods_name'] = trim($match [2][0]);
	$good ['goods_url_img'] = $match [1][0];
	$good ['shop_price'] = str_replace ( '$', '', strip_tags ($match [5][0]) );
	$good ['market_price'] =str_replace ( '$', '', strip_tags ($match [4][0]) );
	$good ['goods_brief'] = strip_tags($match [3][0]);
	$good ['goods_desc'] =$cnmatch1 [1][0].$cnmatch2[1][0];
	return $good;
}
function get_yurubra($url)
{
	$good = array();
	$bodys = curl_main($url);
	preg_match_all('/<img class="ori_img" style="display:none" src="(.*?)".*?<span id="goods_name" class="proname">(.*?)<\/span>.*?<span class="propriceori">(.*?)<\/span>.*?<span class="proprice">(.*?)<\/span>.*?<div id="tab1" class="tab_content">(.*?)<\/div>.*?<div class="html">.*?<p style="text-align: center;">.*?(<p style="text-align: center;">.*?)<div class="clearfloat">/is', $bodys,$match);
	
	if(empty($match[2][0]))
		preg_match_all('/<img class="ori_img" style="display:none" src="(.*?)".*?<span id="goods_name" class="proname">(.*?)<\/span>.*?<span class="propriceori">(.*?)<\/span>.*?<span class="proprice">(.*?)<\/span>.*?<div id="tab1" class="tab_content">(.*?)<\/div>.*?<div class="html">.*?<p style="text-align: center;">.*?(<p align="center">.*?)<div class="clearfloat">/is', $bodys,$match);
	if(empty($match[2][0]))
		preg_match_all('/<img class="ori_img" style="display:none" src="(.*?)".*?<span id="goods_name" class="proname">(.*?)<\/span>.*?<span class="propriceori">(.*?)<\/span>.*?<span class="proprice">(.*?)<\/span>.*?<div id="tab1" class="tab_content">(.*?)<\/div>.*?<div class="html">.*?<p align="center">.*?<p align="center">.*?(<p align="center">.*?)<div class="clearfloat">/is', $bodys,$match);
	
	$good ['goods_name'] = trim($match [2][0]);
	$good ['goods_url_img'] = "http://www.yurubra.com.tw/".$match [1][0];
	$good ['shop_price'] = str_replace ( '$', '',str_replace ( '特價：', '', strip_tags (trim($match [4][0])) ));
	$good ['market_price'] =str_replace ( '原價：', '', strip_tags ($match [3][0]) );
	$good ['goods_brief'] = $match [5][0];
	$good ['goods_desc'] =$match [6][0];
	return $good;
}
function get_bellewear($url)
{
	$good = array();
	$bodys = curl_main($url);
	preg_match_all('/<span id="show_product_picture_id">.*?<img src=\'(.*?)\'.*?<td class="product_name">(.*?)<\/td>.*?<td class="product_context">(.*?)<\/td>.*?<td class="product_price1">(.*?)<\/td>.*?<td class="product_price3" id="product_price3_id">(.*?)<span class="show_standard_color_context_id">.*?<td id="product_module_0".*?onclick="to_ajax_show_prod_info\(\'(.*?)\'/is', $bodys,$match);
	preg_match('/.*?pid_for_show=(.*?)/iU', $url,$id);
	$contenturl = "http://www.bellewear.tw/ajax_product_module_api.php?module_type=".$match[6][0]."&product_sn=".$id[1];
	$cbodys = curl_main($contenturl);

	preg_match_all('/(<div.*?<\/div>)/is', $cbodys,$cmatch);

	$good ['goods_name'] = trim(strip_tags($match[2][0]));
	$good ['goods_url_img'] = $match [1][0];
	$good ['goods_brief'] = strip_tags($match [3][0]);

	$good ['market_price'] = str_replace ( '$', '', trim(strip_tags ($match [4][0]) ));
	$good ['market_price'] = str_replace(',','',$good ['market_price']);
	$good ['shop_price'] = str_replace ( '$', '', trim(strip_tags ($match [5][0]) ));
	$good ['shop_price'] = str_replace(',','',$good ['shop_price']);
	$good ['goods_desc'] =str_replace ( "'", '"', $cmatch[1][0]);

	return $good;
}
function get_shop_ftv($url) {
	$good = array ();
	$bodys = curl_main ( $url );
	preg_match_all ( '/<div class="span5">.*?<img src="(.*?)".*?<h1>(.*?)<\/h1>.*?<p class="detail">(.*?)<!--.*?<span class="pricing">(.*?)<\/span>.*?<span class="sp_price_num">(.*?)<\/span>.*?<!--商品更多圖片-->(.*?)<!--品牌介紹-->/is', $bodys, $match );
	
	$good ['goods_name'] = strip_tags ( $match [2] [0] );
	$good ['goods_url_img'] = $match [1] [0];
	$good ['goods_brief'] = $match [3] [0];
	preg_match_all ( '/.*?<br><br>(.*?)/iU', $match [3] [0], $t );
	$good ['goods_brief'] = $t [1] [0];
	
	$good ['market_price'] = str_replace ( '原價 $', '', trim ( strip_tags ( $match [4] [0] ) ) );
	$good ['market_price'] = str_replace ( ',', '', $good ['market_price'] );
	$good ['shop_price'] = str_replace ( '$', '', trim ( strip_tags ( $match [5] [0] ) ) );
	$good ['shop_price'] = str_replace ( ',', '', $good ['shop_price'] );
	$good ['goods_desc'] = str_replace ( "'", '"', $match [6] [0] );
	return $good;
}
function get_obdesign($url) {
	$good = array ();
	$bodys = curl_main ( $url );
	preg_match_all ( '/<img id="Image1" border="0" src="(.*?)".*?<td colspan="4" class="pro-name">(.*?)<\/td>.*?<td align="left">會員價.*?<td colspan="2" align="left">(.*?)<\/tr>.*?(<table align=\'center\' width=\'745\'>.*?)<div class="copyright">/is', $bodys, $match );
	preg_match_all ( '/<span style="color:#cc0000">優惠價.*?<td colspan="2" align="left"><span style="color:#cc0000">(.*?)<\/span>/is', $bodys, $matchjiage );
	
	$good ['goods_name'] = strip_tags ( $match [2] [0] );
	$good ['goods_url_img'] = $match [1] [0];
	if (empty ( $matchjiage [1] [0] )) {
		$good ['shop_price'] = str_replace ( '$', '', trim ( strip_tags ( $match [3] [0] ) ) );
	} else {
		$good ['shop_price'] = str_replace ( '$', '', trim ( strip_tags ( $matchjiage [1] [0] ) ) );
		$good ['market_price'] = str_replace ( '$', '', trim ( strip_tags ( $match [3] [0] ) ) );
	}
	$good ['goods_desc'] = str_replace ( "'", '"', $match [4] [0] );
	
	return $good;
}
function get_yahoo($url) {
	$good = array ();
	$bodys = curl_main ( $url );
	preg_match_all ( '/<div class="left">.*?src="(.*?)".*?<span itemprop="name">(.*?)<\/span>.*?<\/h1>(.*?)<table class="infolist">.*?<tr class="first">.*?<td>(.*?)<\/td>.*?<span itemprop="price" class="price">(.*?)<\/span>.*?<div id="ypsid" class="ypsmodule">(.*?)<form name="itembottom">/is', $bodys, $match );
	if (empty ( $match [1] [0] )) {
		preg_match_all ( '/<div class="left">.*?src="(.*?)".*?<span itemprop="name">(.*?)<\/span>.*?<\/h1>(.*?)<table class="infolist">.*?<span itemprop="price" class="price">(.*?)<\/span>.*?<div id="ypsid" class="ypsmodule">(.*?)<form name="itembottom">/is', $bodys, $match );
		
		$good ['goods_name'] = trim ( $match [2] [0] );
		$good ['goods_url_img'] = $match [1] [0];
		$good ['shop_price'] = str_replace ( '元', '', strip_tags ( $match [4] [0] ) );
		$good ['goods_brief'] = $match [3] [0];
		$good ['goods_desc'] = $match [5] [0];
	} else {
		$good ['goods_name'] = trim ( $match [2] [0] );
		$good ['goods_url_img'] = $match [1] [0];
		$good ['shop_price'] = str_replace ( '元', '', strip_tags ( $match [5] [0] ) );
		$good ['market_price'] = str_replace ( '元', '', strip_tags ( $match [4] [0] ) );
		$good ['goods_brief'] = $match [3] [0];
		$good ['goods_desc'] = $match [6] [0];
	}
	return $good;
}
// 采集shopping.payeasy.com.tw 详情页数据wuxurong
function get_payeasy($url) {
	$good = array ();
	preg_match ( '/\?(.*?)/iU', $url, $infourl );
	$infourl [1] = "http://shopping.payeasy.com.tw/ECatalog/cms/productAction.do?" . $infourl [1];
	$bodys = curl_main ( $infourl [1] );
	$bodys = mb_convert_encoding ( $bodys, 'UTF-8', 'big5' );
	preg_match_all ( '/<div class="pro_pg_img_area">.*?<img src="(.*?)".*?<h1>(.*?)<a.*?<div class="pro_pg_brief">(.*?)<\/div>.*?原價(.*?)<\/div>.*?特價(.*?)<\/div>.*?<div class="pro_pg_own_area">(.*?)<\/div>.*?<div class="pro_pg_cont_item_001">(.*?)<\/td>/is', $bodys, $match );
	$good ['goods_name'] = $match [2] [0];
	$good ['goods_url_img'] = $match [1] [0];
	$good ['shop_price'] = str_replace ( '$', '', strip_tags ( $match [5] [0] ) );
	$good ['market_price'] = str_replace ( '$', '', strip_tags ( $match [4] [0] ) );
	$good ['goods_brief'] = strip_tags ( $match [3] [0] );
	$good ['goods_desc'] = $match [6] [0] . $match [7] [0];
	return $good;
}
// 采集etmall.com.tw 详情页数据wuxurong
function get_etmall($url) {
	$good = array ();
	
	$bodys = curl_main1 ( $url );
	
	preg_match_all('/"imageL": "(.*?)".*?<div class="Gd-Name clearfix">(.*?)<div class="Gd-ID clearfix">.*?<div class="Gd-SMS clearfix">(.*?)<\/div>.*?<script>document.write\(Sys_FormatNumber\("(.*?)".*?<\/script>.*?<script>document.write\(Sys_FormatNumber\("(.*?)".*?<\/script>.*?<div class="InfoListNomalStyle">(.*?)<div class="VenderTXT AreaTop clearfix">.*?<div class="InfoListNomalStyle">(.*?)<div id="TAB_PROPERTY" class="menuContent close clearfix">/is',$bodys,$match);
	
	preg_match ( '/(.*?)-1/is', $match [1] [0], $tt );
	$t = $tt [1];
	$tt = "http://media.etmall.com.tw/ProductImage/" . $tt [1] . '/' . $match [1] [0];
	$good ['goods_url_img'] = $tt;
	$good ['shop_price'] = $match [5] [0];
	$good ['market_price'] = $match [4] [0];
	
	$search = array (
			"'<script[^>]*?>.*?</script>'si", // 去掉 javascript
			"'<style[^>]*?>.*?</style>'si", // 去掉 css
			"'<[/!]*?[^<>]*?>'si", // 去掉 HTML 标记
			"'<!--[/!]*?[^<>]*?>'si", // 去掉 注释标记
			"'([rn])[s]+'", // 去掉空白字符
			"'&(quot|#34);'i", // 替换 HTML 实体
			"'&(amp|#38);'i",
			"'&(lt|#60);'i",
			"'&(gt|#62);'i",
			"'&(nbsp|#160);'i",
			"'&(iexcl|#161);'i",
			"'&(cent|#162);'i",
			"'&(pound|#163);'i",
			"'&(copy|#169);'i",
			"'&#(d+);'e" 
	); // 作为 PHP 代码运行
	
	$replace = array (
			"",
			"",
			"",
			"",
			"\1",
			"\"",
			"&",
			"<",
			">",
			" ",
			chr ( 161 ),
			chr ( 162 ),
			chr ( 163 ),
			chr ( 169 ),
			"chr(\1)" 
	);
	preg_match_all ( '/<META NAME="description" content=\'.*?(◎.*?)\'.*?>/is', $bodys, $t2 );
	
	$out = preg_replace ( $search, $replace, $match [3] [0] );
	if (! empty ( $t2 [1] [0] )) {
		$out = $t2 [1] [0];
	}
	// $document为需要处理字符串，如果来源为文件可以$document = file_get_contents('http://www.sina.com.cn');
	$good ['goods_brief'] = $out;
	
	$out1 = preg_replace ( $search, $replace, $match [2] [0] );
	
	preg_match_all ( '/DoubleToSingle\(\'(.*?)\)/is', $match [2] [0], $t1 );
	
	if (! empty ( $t1 [1] [0] ))
		$match [2] [0] = $t1 [1] [0];
	
	$good ['goods_name'] = str_replace ( "'", '', $match [2] [0]);
	
	$good ['goods_desc'] =  substr($match [6] [0], 0,-40).'<br/>'.strip_tags(substr($match [7] [0], 0,-60)); 
	
	preg_match_all ( '/"imageXL": "(.*?)"/is', $bodys, $imgs );
	$imglist = array ();
	foreach ( $imgs [1] as $key => $value ) {
		$imglist [$key] = "http://media.etmall.com.tw/ProductImage/" . $t . '/' . $value;
	}
	$good ['imgs'] = $imglist;
	
	return $good;
}
// 采集momoshop.com.tw 详情页数据 wuxurong
function get_momoshop($url) {
	$good = array ();
	$bodys = curl_main ( $url );
	$bodys = mb_convert_encoding ( $bodys, 'UTF-8', 'big5' );
	preg_match_all ( '/<ul id="categoryActivityInfo" class="categoryActivityInfo gmclass".*?>(.*?)<table cellpadding="0" cellspacing="0" class="PriceDetail">.*?<span class="semicolon">:<\/span>.*?<b>(.*?)<\/b>.*?<img class="jqzoom" name="l_img" src="(.*?)\?.*?<div class="recordArea">.*?<p>(.*?)<\/p>/is', $bodys, $infos );
	preg_match ( '/http:\/\/img1.momoshop.com.tw\/goodsimg\/(.*?)_L/is', $infos [3] [0], $t );
	$contenturl = 'http://www.momoshop.com.tw/expertimg/' . $t [1] . '.html';
	$infobodys = curl_main ( $contenturl );
	$infobodys = mb_convert_encoding ( $infobodys, 'UTF-8', 'big5' );
	preg_match ( '/<body.*?>(.*?)<\/body>/is', $infobodys, $content );
	$content [1] = str_replace ( 'src="', 'img src="http://www.momoshop.com.tw', $content [1] );
	$good ['goods_name'] = $infos [4] [0];
	
	$good ['goods_url_img'] = $infos [3] [0];
	$good ['shop_price'] = strip_tags ( str_replace ( ',', '', $infos [2] [0] ) );
	$good ['market_price'] = '';
	
	$good ['goods_brief'] = strip_tags ( $infos [1] [0] );
	$good ['goods_brief'] = substr ( trim ( $good ['goods_brief'] ), 16 );
	
	$good ['goods_desc'] = str_replace ( "'", '"', $content [1] );
	
	return $good;
}
// 采集pcstore.com.tw 详情页数据 wuxurong
function get_pcstore($url) {
	$good = array ();
	$bodys = curl_main ( $url );
	$bodys = mb_convert_encoding ( $bodys, 'UTF-8', 'big5' );
	preg_match_all ( '/<td width="282" align="center" valign="top">.*?<img src="(.*?)".*?<td height="37" style="font-size:24px;line-height:120%;font-family: Arial;font-weight: bold;">(.*?)<\/td>.*?<td class="sinfo">(.*?)<\/td>.*?<font face="Arial" size="2">(.*?)<\/font>.*?<span style="font:bold 27px Verdana;color:#ff0000">(.*?)<\/span>.*?<div id="todo_1_bk">.*?<\/div>(.*?)<!-- \/\/商品介紹 -->/is', $bodys, $match );
	
	$good ['goods_name'] = $match [2] [0];
	preg_match ( '/(.*?)\?/is', $match [1] [0], $t );
	$good ['goods_url_img'] = $t [1];
	$good ['shop_price'] = $match [5] [0];
	$good ['market_price'] = str_replace ( '$', '', strip_tags ( $match [4] [0] ) );
	
	$good ['goods_brief'] = str_replace ( "'", '"', $match [3] [0] );
	
	preg_match_all ( '/(.*?)<td height="80" align="center">.*?<\/td>(.*?)/is', $match [6] [0], $desc );
	
	$good ['goods_desc'] = str_replace ( "'", '"', $desc [1] [0] ) . "</tr></table>";
	return $good;
}
// 采集shop.deparee.com.tw 详情页数据 wuxurong
function get_deparee($url) {
	$good = array ();
	$bodys = curl_main ( $url );
	preg_match ( '/.*?<div class="productpic"><img src="(.*?)" alt=".*?<h1 class="title">(.*?)<\/h1>.*?<div class="priceinfo"> 售價 (.*?)&nbsp;.*?<div class="product_content">(.*?)<!--商品尺寸 end-->.*?/is', $bodys, $match );
	
	if (! empty ( $match )) {
		$good ['goods_name'] = $match [2];
		$good ['goods_url_img'] = "https://shop.deparee.com.tw/" . $match [1];
		$good ['shop_price'] = str_replace ( '$', '', $match [3] );
		$good ['market_price'] = "";
		$good ['goods_brief'] = "";
		$good ['goods_desc'] = str_replace ( "'", "", str_replace ( 'src="', 'src="https://shop.deparee.com.tw/', $match [4] ) );
	} else {
		preg_match ( '/.*?<div class="productpic"><img src="(.*?)" alt=".*?<h1 class="title">(.*?)<\/h1>.*?<div class="product_content">(.*?)<!--商品尺寸 end-->.*?/is', $bodys, $match );
		$good ['goods_name'] = $match [2];
		$good ['goods_url_img'] = "https://shop.deparee.com.tw/" . $match [1];
		$good ['shop_price'] = "";
		$good ['market_price'] = "";
		$good ['goods_brief'] = "";
		$good ['goods_desc'] = str_replace ( "'", "", str_replace ( 'src="', 'src="https://shop.deparee.com.tw/', $match [3] ) );
	}
	return $good;
}


function get_mollifix($url)
{
	$bodys = curl_main ( $url );
	preg_match ('/.*?CategoryLevelName(.*?)HasSKU.*?/is', $bodys, $match );
	//var_dump($match[1]);die();
	preg_match ('/.*?"Title":"(.*?)",".*?/is', $match[1], $name );
	preg_match ('/.*?"Price":(.*?),".*?/is', $match[1], $pice );
	preg_match ('/.*?"SuggestPrice":(.*?),".*?/is', $match[1], $pices );
	preg_match_all ('/.*?"PicUrl":"(.*?)",".*?/is', $match[1], $img_j );
	$img_list = $img_j[1];
	preg_match ('/.*?"ShortDescription":"(.*?)",".*?/is', $match[1], $pices_sh );
	preg_match ('/.*?"SubDescript":"(.*?)",".*?/is', $match[1], $pices_su );
	$good = array ();
	if(!empty($name[1])){
		$good ['goods_name'] = $name[1];
		$good ['goods_url_img'] = 'https:'.$img_list[0];
		$good ['shop_price'] = $pice[1];
		$good ['market_price'] = $pices[1];
		$good ['goods_brief'] = $pices_sh[1].$pices_su[1];
		$good ['goods_desc'] = '';
		$imglist = array();
		foreach($img_list as $k=>$v){
			if($k>0){
				$imglist[]='https:'.$v;
			}
		}
		$good ['imgs'] = $imglist;
	}

	return $good;
}

// 采集pchome.com.tw 详情页数据 wuxurong
function get_pchome($url) {
	$good = array ();
	preg_match ( '/.*?prod\/(.*?)\?q=.*?/i', $url, $match ); // 截取商品ID
	if (empty ( $match )) {
		$goodsid = str_replace ( "http://shopping.pchome.com.tw/prod/", "", $url ); // 截取商品ID
	} else {
		$goodsid = $match [1];
	}
	$urlBasicInfo = "http://ecapi.pchome.com.tw/ecshop/prodapi/v2/prod/" . $goodsid . "&fields=Seq,Id,Name,Nick,Store,PreOrdDate,SpeOrdDate,Price,Discount,Pic,Weight,ISBN,Qty,Bonus,isBig,isSpec,isCombine,isDiy,isRecyclable,isCarrier,isMedical,isBigCart,isSnapUp&_callback=jsonp_prod?_callback=jsonp_prod";
	$urlIntroduction = "http://ecapi.pchome.com.tw/ecshop/prodapi/v2/prod/" . $goodsid . "/desc&fields=Id,Stmt,Equip,Remark,Liability,Kword,Slogan,Author,Transman,Pubunit,Pubdate&_callback=jsonp_desc?_callback=jsonp_desc";
	$urlImage = "http://ecapi.pchome.com.tw/ecshop/prodapi/v2/prod/" . $goodsid . "/intro&fields=Id,Pic,Pstn,Intro,Sort&_callback=jsonp_intro?_callback=jsonp_intro";
	
	$basicInfo = curl_main ( $urlBasicInfo );
	preg_match ( '/.*?"Name":"(.*?)".*?"M":(.*?),"P":(.*?)}.*?"B":"(.*?)","S":"(.*?)"},.*?/i', $basicInfo, $match ); // 截取商品名称价格等信息
	
	if (! empty ( $match )) {
		$good ['goods_name'] = unescape ( str_replace ( "\\", '%', $match [1] ) );
		$good ['goods_url_img'] = "http://ec1img.pchome.com.tw" . str_replace ( "\\", '', $match [4] );
		$good ['shop_price'] = $match [3];
		$good ['market_price'] = $match [2];
	} else {
		echo "采集功能有问题。请联系开发者";
	}
	$introduction = curl_main ( $urlIntroduction );
	preg_match ( '/.*?"Stmt":"(.*?)",".*?,"Remark":"(.*?)",".*?"Slogan":"(.*?)"/i', $introduction, $match );
	$good ['goods_brief'] = str_replace ( "%r%n", "<br/>", unescape ( str_replace ( "\\", '%', $match [3] ) ) );
	
	$goods_desc = '<dl id="StmtContainer" style="background: #F0F0F0;color: #555;font: 13px/1.6 Arial;margin: 10px 0;"><dd><dl><dt>本商品規格</dt><dd id="Stmthtml">' . str_replace ( "%/", "/", str_replace ( "%r%n", "<br/>", unescape ( str_replace ( "\\", '%', $match [1] ) ) . unescape ( str_replace ( "\\", '%', $match [2] ) ) ) ) . '</dd></dl></dd></dl>'; // 截取简介文字
	$imagelist = curl_main ( $urlImage );
	preg_match_all ( '/.*?"Pic":"(.*?)",.*?/is', $imagelist, $match );
	$goods_desc_images = "";
	foreach ( $match [1] as $value => $key ) {
		$goods_desc_images = $goods_desc_images . '<img src="http://ec1img.pchome.com.tw' . str_replace ( "\\", '', $key ) . '"/> <br/>';
	}
	$good ['goods_desc'] = $goods_desc_images . $goods_desc;
	return $good;
}

// 采集incollectionmart.com 详情页数据 long
function get_incollectionmart($url) {
	preg_match ( '/id=(.*?)/iU', $url, $tt );
	$url = $tt [1];
	$link = mysql_connect ( "localhost", "root", "dk288771" );
	$db = mysql_select_db ( "hanhao3_imc" ); // 选择数据库
	mysql_query ( "set names utf8", $link ); // 设定编码方式
	$sql = "Select * from ecs_goods where goods_id= " . $url;
	$result = mysql_query ( $sql, $link ); // 执行SELECT查询
	$good = mysql_fetch_assoc ( $result ); // 获取记录
	$good ['goods_url_img'] = $good ['goods_img'];
	
	$good ['goods_desc'] = str_replace ( "'", "", $good ['goods_desc'] );
	return $good;
}
function get_bracodes($url) {
	preg_match ( '/id=(.*?)/iU', $url, $tt );
	$url = $tt [1];
	$link = mysql_connect ( "localhost", "root", "dk288771" );
	$db = mysql_select_db ( "lanmiu" ); // 选择数据库
	mysql_query ( "set names utf8", $link ); // 设定编码方式
	$sql = "Select * from ecs_goods where goods_id= " . $url;
	$result = mysql_query ( $sql, $link ); // 执行SELECT查询
	$good = mysql_fetch_assoc ( $result ); // 获取记录
	$good ['goods_url_img'] = $good ['goods_img'];

	$good ['goods_desc'] = str_replace ( "'", "", $good ['goods_desc'] );
	return $good;
}
// 基础采集 wuxurong
function curl_main($url, $head = 1) {
	$curl = curl_init ();
	// 设置你需要抓取的URL
	curl_setopt ( $curl, CURLOPT_URL, $url );
	// 设置header
	//$head = array("content-type: application/x-www-form-urlencoded; charset=UTF-8");
	curl_setopt ( $curl, CURLOPT_HEADER, $head );
	// 设置cURL 参数，要求结果保存到字符串中还是输出到屏幕上。
	curl_setopt ( $curl, CURLOPT_RETURNTRANSFER, 1 );
	// 禁用后cURL将终止从服务端进行验证。使用CURLOPT_CAINFO选项设置证书使用CURLOPT_CAPATH选项设置证书目录 如果CURLOPT_SSL_VERIFYPEER(默认值为2)被启用，CURLOPT_SSL_VERIFYHOST需要被设置成TRUE否则设置为FALSE。
	curl_setopt ( $curl, CURLOPT_SSL_VERIFYPEER, false );
	// 1 检查服务器SSL证书中是否存在一个公用名(common name)。译者注：公用名(Common Name)一般来讲就是填写你将要申请SSL证书的域名 (domain)或子域名(sub domain)。2 检查公用名是否存在，并且是否与提供的主机名匹配。
	curl_setopt ( $curl, CURLOPT_SSL_VERIFYHOST, false );
	// 模拟浏览器
	curl_setopt ( $curl, CURLOPT_USERAGENT, "Mozilla/4.0 (compatible; MSIE 6.0; Windows NT 5.1; SV1; .NET CLR 1.1.4322; .NET CLR 2.0.50727)" );
	// 运行cURL，请求网页
	$data = curl_exec ( $curl );
	// 关闭URL请求
	curl_close ( $curl );
	//$data = mb_convert_encoding($data, 'utf-8', 'GBK,UTF-8,ASCII');
	
	
	// 显示获得的数据
	return $data;
}
// 基础采集 wuxurong
function curl_main1($url, $head = 1) {
	$curl = curl_init ();
	// 设置你需要抓取的URL
	curl_setopt ( $curl, CURLOPT_URL, $url );
	curl_setopt ( $curl, CURLOPT_FOLLOWLOCATION, 0 ); // 是否抓取跳转后的页面
	                                              // 设置header
	curl_setopt ( $curl, CURLOPT_HEADER, 1 );
	// 设置cURL 参数，要求结果保存到字符串中还是输出到屏幕上。
	curl_setopt ( $curl, CURLOPT_RETURNTRANSFER, 1 );
	// 禁用后cURL将终止从服务端进行验证。使用CURLOPT_CAINFO选项设置证书使用CURLOPT_CAPATH选项设置证书目录 如果CURLOPT_SSL_VERIFYPEER(默认值为2)被启用，CURLOPT_SSL_VERIFYHOST需要被设置成TRUE否则设置为FALSE。
	curl_setopt ( $curl, CURLOPT_SSL_VERIFYPEER, false );
	// 1 检查服务器SSL证书中是否存在一个公用名(common name)。译者注：公用名(Common Name)一般来讲就是填写你将要申请SSL证书的域名 (domain)或子域名(sub domain)。2 检查公用名是否存在，并且是否与提供的主机名匹配。
	curl_setopt ( $curl, CURLOPT_SSL_VERIFYHOST, false );
	$arr = Array (
			"http://196.201.217.48:80"
	);
	$rndKey = array_rand ( $arr, 1 );
	curl_setopt ( $curl, CURLOPT_PROXY, $arr [$rndKey] );
	// 模拟浏览器
	curl_setopt ( $curl, CURLOPT_USERAGENT, "Mozilla/4.0 (compatible; MSIE 6.0; Windows NT 5.1; SV1; .NET CLR 1.1.4322; .NET CLR 2.0.50727)" );
	// curl_setopt($curl, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 6.1) AppleWebKit/536.11 (KHTML, like Gecko) Chrome/20.0.1132.57 Safari/536.11");
	// 运行cURL，请求网页
	$data = curl_exec ( $curl );
	// 关闭URL请求
	curl_close ( $curl );
	// 显示获得的数据
	return $data;
}
// unicode 转码 utf8 wuxurong
function unescape($str) {
	$str = rawurldecode ( $str );
	preg_match_all ( "/%u.{4}|&#x.{4};|&#\d+;|.+/U", $str, $r );
	$ar = $r [0];
	foreach ( $ar as $k => $v ) {
		if (substr ( $v, 0, 2 ) == "%u")
			$ar [$k] = iconv ( "UCS-2", "utf-8", pack ( "H4", substr ( $v, - 4 ) ) );
		elseif (substr ( $v, 0, 3 ) == "&#x")
			$ar [$k] = iconv ( "UCS-2", "utf-8", pack ( "H4", substr ( $v, 3, - 1 ) ) );
		elseif (substr ( $v, 0, 2 ) == "&#") {
			$ar [$k] = iconv ( "UCS-2", "utf-8", pack ( "n", substr ( $v, 2, - 1 ) ) );
		}
	}
	return join ( "", $ar );
}
function get_str($url, $start, $end, $type = false, $con = false) {
	$ch = curl_init ();
	$timeout = 5;
	$header = array (
			'Content-type: text/html; charset=utf-8' 
	);
	curl_setopt ( $ch, CURLOPT_HTTPHEADER, $header );
	curl_setopt ( $ch, CURLOPT_URL, $url );
	curl_setopt ( $ch, CURLOPT_RETURNTRANSFER, 1 );
	curl_setopt ( $ch, CURLOPT_CONNECTTIMEOUT, $timeout );
	$contents = curl_exec ( $ch );
	curl_close ( $ch );
	
	$s = strpos ( $contents, $start );
	$e = strpos ( $contents, $end, $s );
	if ($s) {
		if ($type) {
			if (! $con) {
				$ss = strpos ( $contents, '<div id="itemSuppleTxt" class="item_supple_text">', $e );
				$en = strpos ( $contents, '<div id="reviewerListArea">', $ss );
				$conten = substr ( $contents, $ss, $en - $ss );
				if ($ss) {
					return $conten;
				} else {
					$sa = strpos ( $contents, $start, $e );
					$ea = strpos ( $contents, $end, $sa );
					if ($sa) {
						return substr ( $contents, $sa, $ea - $sa );
					} else {
						return substr ( $contents, $s, $e - $s );
					}
				}
			} else {
				return substr ( $contents, $s, $e - $s );
			}
		} else {
			$str = substr ( $contents, $s, $e - $s );
			$strs = strip_tags ( $str );
			return trim ( $strs );
		}
	} else {
		return null;
	}
}
function get_rakuten($url) {
	$good = array ();
	$n1 = '<h1 class="itemNameTtl " style="min-height:45px;_height:45px;">';
	$n2 = '</h1>';
	
	$good ['goods_name'] = get_str ( $url, $n1, $n2 );
	
	$b1 = '<p class="info">';
	$b2 = '</p>';
	$good ['goods_brief'] = get_str ( $url, $b1, $b2 );
	
	$s1 = '售價';
	$s2 = '</span>';
	$goods_shop = get_str ( $url, $s1, $s2 );
	$goo = substr ( $goods_shop, 6 );
	$good ['shop_price'] = str_replace ( ",", "", $goo );
	
	$co1 = '<div id="itemInfoText" style="clear: both; margin: 5px auto;width: 100%;">';
	$co2 = '</div>';
	$desc = get_str ( $url, $co1, $co2, 'true' );
	$search = '/<iframe(.*)src=\"([^\"]+)\"[^>]+>/isU';
	if (preg_match ( $search, $desc )) {
		preg_match_all ( $search, $desc, $r );
		$urls = $r [2] [0];
		
		$ch = curl_init ();
		$timeout = 5;
		$header = array (
				'Content-type: text/html; charset=utf-8' 
		);
		curl_setopt ( $ch, CURLOPT_HTTPHEADER, $header );
		curl_setopt ( $ch, CURLOPT_URL, $urls );
		curl_setopt ( $ch, CURLOPT_RETURNTRANSFER, 1 );
		curl_setopt ( $ch, CURLOPT_CONNECTTIMEOUT, $timeout );
		$contents = curl_exec ( $ch );
		curl_close ( $ch );
		
		$cc = strpos ( $contents, '<body>' );
		$cc2 = strpos ( $contents, '</body>', $cc );
		
		$conten = substr ( $contents, $cc, $cc2 - $cc );
		
		$good ['goods_desc'] = substr ( $conten, 8, - 9 );
	} else {
		$good ['goods_desc'] = get_str ( $url, $co1, $co2, true );
	}
	$g1 = '<div style="width: 100%;height: 100%;">';
	$g2 = '</div>';
	$goods_url_img = get_str ( $url, $g1, $g2, 'true', 'true' );
	preg_match ( '/<img.+src=\"?(.+\.(jpg|gif|bmp|bnp|png))\"?.+>/i', $goods_url_img, $match );
	$good ['goods_url_img'] = $match [1];
	
	$m1 = '市價';
	$m2 = '元';
	$market = get_str ( $url, $m1, $m2 );
	$market_price = substr ( $market, 6 );
	$good ['market_price'] = str_replace ( ",", "", $market_price );
	
	return $good;
}
if($_REQUEST['act'] == 'test')
{
	$image = new cls_image ( $_CFG ['bgcolor'] );
	
	/* 是否处理缩略图 */
	$proc_thumb = (isset ( $GLOBALS ['shop_id'] ) && $GLOBALS ['shop_id'] > 0) ? false : true;
	$sql = "SELECT * FROM ".$GLOBALS['ecs']->table('goods_gallery')." where img_url like '%mimingmart.com%' ORDER BY `ecs_goods_gallery`.`goods_id` DESC";
	$list = $GLOBALS['db']->getAll($sql);
	foreach ($list as $key=>$value)
	{
		$goods ['goods_url_img'] = $value['img_url'];
		// 如果上传了商品图片，相应处理
		if ($goods ['goods_url_img'] != '' ) {
			if ($goods ['goods_url_img']) {
					
				if (strpos ( $goods ['goods_url_img'], 'mimingmart.com' ) || strpos ( $goods ['goods_url_img'], 'yimg.com' )||strpos ( $goods ['goods_url_img'], 'etmall.com.tw' )) 			// 增加COPY不能下载图片。功能 wuxurong
				{
					$return_content = http_get_data ( $goods ['goods_url_img'] );
					$filename = ROOT_PATH . 'images/201807/' . basename ( $goods ['goods_url_img'] ).'.jpg';
		
					$fp = @fopen ( $filename, "a" ); // 将文件绑定到流 
		
					fwrite ( $fp, $return_content ); // 写入文件\
					fclose ( $fp );
					$original_img = 'images/201807/' . basename ( $goods ['goods_url_img'] ).'.jpg';
				}
			}
			$GLOBALS ['db']->query ( "UPDATE " . $GLOBALS ['ecs']->table ( 'goods_gallery' ) . " SET img_url = '$original_img' WHERE img_id=".$value['img_id']);
			echo $value['img_id'].'<br/>';
		}
	}
	
	
	
}
function link_urldecode($url) {
	$uri = '';
	$cs = unpack('C*', $url);
	$len = count($cs);
	for ($i=1; $i<=$len; $i++) {
		$uri .= $cs[$i] > 127 ? '%'.strtoupper(dechex($cs[$i])) : $url[$i-1];
	}
	return $uri;
}
/*
 * 存入数据库
 */
function into_data($goods) {
	
	$image = new cls_image ( $_CFG ['bgcolor'] );
	
	/* 是否处理缩略图 */
	$proc_thumb = (isset ( $GLOBALS ['shop_id'] ) && $GLOBALS ['shop_id'] > 0) ? false : true;
	/* 处理商品数据 */
	$is_insert = 'insert';
	
	/* 处理商品图片 */
	$goods_img = ''; // 初始化商品图片
	$goods_thumb = ''; // 初始化商品缩略图
	$original_img = ''; // 初始化原始图片
	$old_original_img = ''; // 初始化原始图片旧图
	//$goods['goods_url_img']='http://i0.wp.com/www.mimingmart.com/wp-content/uploads/2021/12/website_products_photo_%E5%B7%A5%E4%BD%9C%E5%8D%80%E5%9F%9F-1-%E8%A4%87%E6%9C%AC-11.jpg';
	if (strpos ( $goods ['goods_url_img'], 'i0.wp.com/www.mimingmart' ))
	{
		if(preg_match('/[\x{4e00}-\x{9fa5}]/u', $goods ['goods_url_img']) )
		{
			
			$goods['goods_url_img'] = link_urldecode($goods['goods_url_img']);
		}else 
		{
			
		}
	
	}
	
	// 如果上传了商品图片，相应处理
	if ($goods ['goods_url_img'] != '' && $is_url_goods_img = 1) {
		if ($goods ['goods_url_img']) {
			if (strpos ( $goods ['goods_url_img'], 'shop.deparee.com.tw' ) || strpos ( $goods ['goods_url_img'], 'yimg.com' )||strpos ( $goods ['goods_url_img'], 'etmall.com.tw' )||strpos ( $goods ['goods_url_img'], 'diz36nn4q02zr.cloudfront.net' )) 			// 增加COPY不能下载图片。功能 wuxurong
			{
				$return_content = http_get_data ( $goods ['goods_url_img'] );
				if(strpos ( $goods ['goods_url_img'], 'diz36nn4q02zr.cloudfront.net' )){
					$istr = explode('/',$goods ['goods_url_img']);
					$istr = array_reverse($istr);
					$goods ['goods_url_img'] = $istr[2].$istr[1].'.jpg';
				}
				
				$filename = ROOT_PATH . 'temp/' . basename ( $goods ['goods_url_img'] );
				
				$fp = @fopen ( $goods ['goods_url_img'], "a" ); // 将文件绑定到流 
				fwrite ( $fp, $return_content ); // 写入文件\
				fclose ( $fp );
				$original_img = 'temp/' . basename ( $goods ['goods_url_img'] );
			} elseif (copy ( trim ( $goods ['goods_url_img'] ), ROOT_PATH . 'temp/' . basename ( $goods ['goods_url_img'] ) )) {
				$original_img = 'temp/' . basename ( $goods ['goods_url_img'] );
			}
		}
		
		
		$goods_img = $original_img; // 商品图片
		
		/* 复制一份相册图片 */
        /* 添加判断是否自动生成相册图片 */
        if (true) {
			$img = $original_img; // 相册图片
			$pos = strpos ( basename ( $img ), '.' );
			$newname = dirname ( $img ) . '/' . $image->random_filename () . substr ( basename ( $img ), $pos );
			if (! copy ( '../' . $img, '../' . $newname )) {
				sys_msg ( 'fail to copy file: ' . realpath ( '../' . $img ), 1, array (), false );
			}
			$img = $newname;
			$gallery_img = $img;
			$gallery_thumb = $img;
		}
		// 如果系统支持GD，缩放商品图片，且给商品图片和相册图片加水印
		if ($proc_thumb && $image->gd_version () > 0 || $is_url_goods_img) {
			
			if (empty ( $is_url_goods_img )) {
				// 如果设置大小不为0，缩放图片
				if ($GLOBALS ['_CFG'] ['thumb_width'] != 0 || $GLOBALS ['_CFG'] ['image_height'] != 0) {
					$goods_img = $image->make_thumb ( '../' . $goods_img, $GLOBALS ['_CFG'] ['image_width'], $GLOBALS ['_CFG'] ['image_height'] );
					if ($goods_img === false) {
						sys_msg ( $image->error_msg (), 1, array (), false );
					}
				}
				
				/* 添加判断是否自动生成相册图片 */
				if ($_CFG ['auto_generate_gallery']) {
					$newname = dirname ( $img ) . '/' . $image->random_filename () . substr ( basename ( $img ), $pos );
					if (! copy ( '../' . $img, '../' . $newname )) {
						sys_msg ( 'fail to copy file: ' . realpath ( '../' . $img ), 1, array (), false );
					}
					$gallery_img = $newname;
				}
				
				// 加水印
				if (intval ( $_CFG ['watermark_place'] ) > 0 && ! empty ( $GLOBALS ['_CFG'] ['watermark'] )) {
					if ($image->add_watermark ( '../' . $goods_img, '', $GLOBALS ['_CFG'] ['watermark'], $GLOBALS ['_CFG'] ['watermark_place'], $GLOBALS ['_CFG'] ['watermark_alpha'] ) === false) {
						sys_msg ( $image->error_msg (), 1, array (), false );
					}
					/* 添加判断是否自动生成相册图片 */
					if ($_CFG ['auto_generate_gallery']) {
						if ($image->add_watermark ( '../' . $gallery_img, '', $GLOBALS ['_CFG'] ['watermark'], $GLOBALS ['_CFG'] ['watermark_place'], $GLOBALS ['_CFG'] ['watermark_alpha'] ) === false) {
							sys_msg ( $image->error_msg (), 1, array (), false );
						}
					}
				}
			}
			
			// 相册缩略图
			/* 添加判断是否自动生成相册图片 */
			if (true) {
				if (!strpos ( $goods ['goods_url_img'], '.webp' ))
				if ($GLOBALS ['_CFG'] ['thumb_width'] != 0 || $GLOBALS ['_CFG'] ['thumb_height'] != 0) {
					$gallery_thumb = $image->make_thumb ( '../' . $img, $GLOBALS ['_CFG'] ['thumb_width'], $GLOBALS ['_CFG'] ['thumb_height'] );
					if ($gallery_thumb === false) {
						
						sys_msg ( $image->error_msg (), 1, array (), false );
					}
				}
			}
		}
		/* 取消该原图复制流程 */
		// else
		// {
		// /* 复制一份原图 */
		// $pos = strpos(basename($img), '.');
		// $gallery_img = dirname($img) . '/' . $image->random_filename() . // substr(basename($img), $pos);
		// if (!copy('../' . $img, '../' . $gallery_img))
		// {
		// sys_msg('fail to copy file: ' . realpath('../' . $img), 1, array(), false);
		// }
		// $gallery_thumb = '';
		// }
	}
	// 未上传，如果自动选择生成，且上传了商品图片，生成所略图
	if ($proc_thumb && ! empty ( $original_img )) {
		// 如果设置缩略图大小不为0，生成缩略图
		if (!strpos ( $goods ['goods_url_img'], '.webp' ))
		if ($GLOBALS ['_CFG'] ['thumb_width'] != 0 || $GLOBALS ['_CFG'] ['thumb_height'] != 0) {
			$goods_thumb = $image->make_thumb ( '../' . $original_img, $GLOBALS ['_CFG'] ['thumb_width'], $GLOBALS ['_CFG'] ['thumb_height'] );
			if ($goods_thumb === false) {
				
				sys_msg ( $image->error_msg (), 1, array (), false );
			}
		} else {
			$goods_thumb = $original_img;
		}
	}
	
	/* 删除下载的外链原图 */
	if (! empty ( $is_url_goods_img )) {
		
		unlink ( ROOT_PATH . $original_img );
		
		empty ( $newname ) || unlink ( ROOT_PATH . $newname );
		$url_goods_img = $goods_img = $original_img = htmlspecialchars ( trim ( $goods ['goods_url_img'] ) );
	}

	$max_id = $is_insert ? $GLOBALS ['db']->getOne ( "SELECT MAX(goods_id) + 1 FROM " . $GLOBALS ['ecs']->table ( 'goods' ) ) : $_REQUEST ['goods_id'];
	$goods_sn = generate_goods_sn ( $max_id );
	$goods_name = trim ( $goods ['goods_name'] );
	$shop_price = intval ( trim ( $goods ['shop_price'] ) );
	$market_price = trim ( $goods ['market_price'] ) ? intval ( trim ( $goods ['market_price'] ) ) : intval ( trim ( $goods ['shop_price'] ) );
	
	$goods_brief = trim ( $goods ['goods_brief'] );
	$goods_desc = trim ( $goods ['goods_desc'] );
	$promote_price = ! empty ( $_POST ['promote_price'] ) ? floatval ( $_POST ['promote_price'] ) : 0;
	$is_promote = empty ( $promote_price ) ? 0 : 1;
	$promote_start_date = ($is_promote && ! empty ( $_POST ['promote_start_date'] )) ? local_strtotime ( $_POST ['promote_start_date'] ) : 0;
	$promote_end_date = ($is_promote && ! empty ( $_POST ['promote_end_date'] )) ? local_strtotime ( $_POST ['promote_end_date'] ) : 0;
	$goods_weight = 0.300;
	$is_best = isset ( $_POST ['is_best'] ) ? 1 : 0;
	$is_new = 1;
	$is_hot = isset ( $_POST ['is_hot'] ) ? 1 : 0;
	$is_on_sale = 1;
	$is_alone_sale = 1;
	$is_shipping = isset ( $_POST ['is_shipping'] ) ? 1 : 0;
	$goods_number = isset ( $_POST ['goods_number'] ) ? $_POST ['goods_number'] : 0;
	$warn_number = isset ( $_POST ['warn_number'] ) ? $_POST ['warn_number'] : 0;
	$goods_type = isset ( $_POST ['goods_type'] ) ? $_POST ['goods_type'] : 0;
	$give_integral = isset ( $_POST ['give_integral'] ) ? intval ( $_POST ['give_integral'] ) : '0';
	$rank_integral = isset ( $_POST ['rank_integral'] ) ? intval ( $_POST ['rank_integral'] ) : '0';
	$suppliers_id = isset ( $_POST ['suppliers_id'] ) ? intval ( $_POST ['suppliers_id'] ) : '0';
	
	$goods_name_style = $_POST ['goods_name_color'] . '+' . $_POST ['goods_name_style'];
	$country_id = isset($_POST['country_id']) ? intval($_POST['country_id']) : '0';//國家ID
	$catgory_id = empty ( $_POST ['cat_id'] ) ? '' : intval ( $_POST ['cat_id'] );
	$brand_id = empty($_POST['brand_id']) ? '' : intval($_POST['brand_id']);
	
	$goods_thumb = (empty ( $goods_thumb ) && ! empty ( $_POST ['goods_thumb_url'] ) && goods_parse_url ( $_POST ['goods_thumb_url'] )) ? htmlspecialchars ( trim ( $_POST ['goods_thumb_url'] ) ) : $goods_thumb;
	$goods_thumb = (empty ( $goods_thumb ) && isset ( $_POST ['auto_thumb'] )) ? $goods_img : $goods_thumb;
	$area_string = '';
	$area_shop_price = '';
	if(isset($_POST['area_shop_price']))
	{
		foreach ($_POST['area_shop_price'] as $key=>$value)
		{
			if(count($_POST['area_shop_price'])-1 == $key)
			{
				$area_string= $area_string.$value;
			}else
			{
				$area_string= $area_string.$value.",";
			}
	
		}
	}else
	{
		$area_string = 0;
	}
	$area_shop_price = $area_string;
	$sql = "INSERT INTO " . $GLOBALS ['ecs']->table ( 'goods' ) . " (goods_name, goods_name_style, goods_sn, " . "cat_id, brand_id, shop_price, market_price, is_promote, " . "promote_start_date, promote_end_date, goods_img, goods_thumb, original_img, keywords, goods_brief, " . "seller_note, goods_weight, goods_number, warn_number, integral, give_integral, is_best, is_new, is_hot, " . "is_on_sale, is_alone_sale, is_shipping, goods_desc, add_time, last_update, goods_type, rank_integral, suppliers_id,country_id,area_shop_price)" . "VALUES ('$goods_name', '$goods_name_style', '$goods_sn', '$catgory_id', " . "'$brand_id', '$shop_price', '$market_price', '$is_promote', " . "'$promote_start_date', '$promote_end_date', '$goods_img', '$goods_thumb', '$original_img', " . "'$_POST[keywords]', '$goods_brief', '$_POST[seller_note]', '$goods_weight', '$goods_number'," . " '$warn_number', '$_POST[integral]', '$give_integral', '$is_best', '$is_new', '$is_hot', '$is_on_sale', '$is_alone_sale', $is_shipping, " . " '$goods_desc', '" . gmtime () . "', '" . gmtime () . "', '$goods_type', '$rank_integral', '$suppliers_id','$country_id','$area_shop_price')";
	
	$GLOBALS ['db']->query ( $sql );
	/* 商品编号 */
	$goods_id = $is_insert ? $GLOBALS ['db']->insert_id () : $_REQUEST ['goods_id'];
	
	/* 重新格式化图片名称 */
	$original_img = reformat_image_name ( 'goods', $goods_id, $original_img, 'source' );
	$goods_img = reformat_image_name ( 'goods', $goods_id, $goods_img, 'goods' );
	$goods_thumb = reformat_image_name ( 'goods_thumb', $goods_id, $goods_thumb, 'thumb' );
	if ($goods_img !== false) {
		$GLOBALS ['db']->query ( "UPDATE " . $GLOBALS ['ecs']->table ( 'goods' ) . " SET goods_img = '$goods_img' WHERE goods_id='$goods_id'" );
	}
	
	if ($original_img !== false) {
		$GLOBALS ['db']->query ( "UPDATE " . $GLOBALS ['ecs']->table ( 'goods' ) . " SET original_img = '$original_img' WHERE goods_id='$goods_id'" );
	}
	
	if ($goods_thumb !== false) {
		$GLOBALS ['db']->query ( "UPDATE " . $GLOBALS ['ecs']->table ( 'goods' ) . " SET goods_thumb = '$goods_thumb' WHERE goods_id='$goods_id'" );
	}
	
	/* 如果有图片，把商品图片加入图片相册 */
	if (isset ( $img )) {
		/* 重新格式化图片名称 */
		if (empty ( $is_url_goods_img )) {
			$img = reformat_image_name ( 'gallery', $goods_id, $img, 'source' );
			$gallery_img = reformat_image_name ( 'gallery', $goods_id, $gallery_img, 'goods' );
		} else {
			$img = $url_goods_img;
			$gallery_img = $url_goods_img;
		}
		
		$gallery_thumb = reformat_image_name ( 'gallery_thumb', $goods_id, $gallery_thumb, 'thumb' );
		$sql = "INSERT INTO " . $GLOBALS ['ecs']->table ( 'goods_gallery' ) . " (goods_id, img_url, img_desc, thumb_url, img_original) " . "VALUES ('$goods_id', '$gallery_img', '', '$gallery_thumb', '$img')";
		
		$GLOBALS ['db']->query ( $sql );
	}
	if(!empty($goods['imgs']))
	{
		foreach ($goods['imgs'] as $key=>$value)
		{
			$return_content = http_get_data ( $value );
			if(strpos ( $value, 'diz36nn4q02zr.cloudfront.net' )){
				$istr = explode('/',$value);
				$istr = array_reverse($istr);
				$value = $istr[2].$istr[1].'.jpg';
			}
				$filename =  ROOT_PATH. 'temp/' . basename ( $value );
				$fp = @fopen ( $filename, "a" ); // 将文件绑定到流 
				fwrite ( $fp, $return_content ); // 写入文件\
				fclose ( $fp );
				$filename = 'temp/' . basename ( $value );
			$sql = "INSERT INTO " . $GLOBALS ['ecs']->table ( 'goods_gallery' ) . " (goods_id, img_url, img_desc, thumb_url, img_original) " . "VALUES ('$goods_id', '$filename', '', '$filename', '$filename')";
			
			$GLOBALS ['db']->query ( $sql );
		}
	}
	/* 不保留商品原图的时候删除原图 */
	if ($proc_thumb && ! $_CFG ['retain_original_img'] && ! empty ( $original_img )) {
		$GLOBALS ['db']->query ( "UPDATE " . $GLOBALS ['ecs']->table ( 'goods' ) . " SET original_img='' WHERE `goods_id`='{$goods_id}'" );
		$GLOBALS ['db']->query ( "UPDATE " . $GLOBALS ['ecs']->table ( 'goods_gallery' ) . " SET img_original='' WHERE `goods_id`='{$goods_id}'" );
		@unlink ( '../' . $original_img );
		@unlink ( '../' . $img );
	}
	return true;
}

// curl 下载图片函数 wuxurong
function http_get_data($url) {
	$ch = curl_init ();
	curl_setopt ( $ch, CURLOPT_CUSTOMREQUEST, 'GET' );
	curl_setopt ( $ch, CURLOPT_SSL_VERIFYPEER, false );
	curl_setopt ( $ch, CURLOPT_URL, $url );
	ob_start ();
	curl_exec ( $ch );
	$return_content = ob_get_contents ();
	ob_end_clean ();
	
	$return_code = curl_getinfo ( $ch, CURLINFO_HTTP_CODE );
	return $return_content;
}

function check_data($urls){
	$ch = curl_init ();
	$timeout = 5;
	$header = array (
			'Content-type: text/html; charset=utf-8' 
	);
	curl_setopt ( $ch, CURLOPT_HTTPHEADER, $header );
	curl_setopt ( $ch, CURLOPT_URL, $urls ); 
	curl_setopt ( $ch, CURLOPT_RETURNTRANSFER, 1 );
	curl_setopt ( $ch, CURLOPT_FOLLOWLOCATION,0);
	curl_setopt ( $ch, CURLOPT_CONNECTTIMEOUT, $timeout );//最大连接时间
	curl_exec ( $ch );

	/*$httpCode = curl_getinfo($ch,CURLINFO_HTTP_CODE); */
	if(!curl_errno($ch))
	{
	    $httpCode = curl_getinfo($ch,CURLINFO_HTTP_CODE);
	}

	curl_close ( $ch );
    return $httpCode;
}
