<?php
/*
 定时执行文件
 */
define('IN_ECS', true);
require(dirname(__FILE__) . '/includes/init.php');
ini_set('max_execution_time','100');



//根据模板生成网页内容
$dir = 'themes/new_chaoliu/static_html';
if (!file_exists($dir)){
    mkdir ($dir,0777,true);
    //echo '创建文件夹成功';
}

$rate = array(1,4);




foreach($rate as $r) {
	$sql = "select * from ".$GLOBALS['ecs']->table('category')." WHERE is_show=1 and parent_id=0 and cat_id not in(221,182,157,224,9,227) and icmarts_index=1 order by sort_order  asc";
	$parent_cat = $GLOBALS['db']->getAll($sql);
	$l=0;
	foreach ($parent_cat as $key=>$value)
	{
		$parent_cat[$key]['goods_list'] = assign_cat_goods_hot($value['cat_id'],9,'web',$r);
		$tt = $parent_cat[$key]['goods_list'];
		if($l%2<>0)
		{

			$parent_cat[$key]['goods_list']['goods_list1'] = $tt['goods_list1'];
			$parent_cat[$key]['goods_list']['goods_list2'] = $tt['goods_list2'];

		}else
		{

			$parent_cat[$key]['goods_list']['goods_list1'] = $tt['goods_list2'];
			$parent_cat[$key]['goods_list']['goods_list2'] = $tt['goods_list1'];
		}
		$l++;
		if(empty($parent_cat[$key]['goods_list'] ))
		{
			unset($parent_cat[$key]);
		}


	}
	$smarty->assign('parent_cat',        $parent_cat);
	$file4 = 'mobile/templates/static_html/best_' . $r . '.html';//静态网页文件名
	$content4 = $smarty->make_html('../../mobile/templates/static_dwt/best1.dwt');//根据index.dwt模板生成网页内容
	$filename4 = ROOT_PATH . $file4;//静态网页路径
	file_put_contents($filename4, $content4);//生成文件
}






foreach($rate as $r) {
$lsit = get_top_goods1($r);
$smarty->assign('top_goods',       $lsit);
$file5 = 'mobile/templates/static_html/top_' . $r . '.html';//静态网页文件名
	$content5 = $smarty->make_html('../../mobile/templates/static_dwt/top.dwt');//根据index.dwt模板生成网页内容
	$filename5 = ROOT_PATH . $file5;//静态网页路径
	file_put_contents($filename5, $content5);//生成文件
}



foreach($rate as $r)
{
	$online_sale_z_list = get_recommend_goods_w('online_sale_z','',9,$r);
    
    foreach ($online_sale_z_list as $key=>$value)
    {
    	$fruits = get_goods_gallery($value['id']);
    	$subset1 = array();
    	$subset2 = array();
    	$z = 0;
    	foreach ($fruits as $k=>$v)
    	{
    		if($z<2)
    		{
    			$subset1[$k] = $v;
    		}
    		if($z>=2&&$z<4)
    		{
    			$subset2[$k] = $v;
    		}
    		$z++;
    	}
		
    	$online_sale_z_list[$key]['z'] = $z;
    	$online_sale_z_list[$key]['pictures1'] = $subset1;
    	$online_sale_z_list[$key]['pictures2'] = $subset2;
    	 
    }
	$online_sale_z_list1 = array();
	$online_sale_z_list2 = array();
    foreach($online_sale_z_list as $key=>$value)
	{
		if($key>4)
		{
			$online_sale_z_list1[$key]=$value;
		}else
		{
			$online_sale_z_list2[$key]=$value;
		}
	}
    $smarty->assign('online_sale_z',      $online_sale_z_list);
	$smarty->assign('online_sale_z1',      $online_sale_z_list1);
	$smarty->assign('online_sale_z2',      $online_sale_z_list2);
	$file6 = 'mobile/templates/static_html/zm_' . $r . '.html';//静态网页文件名
	$content6 = $smarty->make_html('../../mobile/templates/static_dwt/zm.dwt');//根据index.dwt模板生成网页内容
	$filename6 = ROOT_PATH . $file6;//静态网页路径
	file_put_contents($filename6, $content6);//生成文件
}

foreach($rate as $r) {

	$new_goods_list = get_recommend_goods_w('new','',9,$r);

	$smarty->assign('new_goods',      $new_goods_list);     // 最新商哿
	$new_goods_list1 = array();
	$new_goods_list2 = array();
    foreach($new_goods_list as $key=>$value)
	{
		if($key>4)
		{
			$new_goods_list1[$key]=$value;
		}else
		{
			$new_goods_list2[$key]=$value;
		}
	}
	$smarty->assign('new_goods1',      $new_goods_list1); 
	$smarty->assign('new_goods2',      $new_goods_list2); 
	$file2 = 'mobile/templates/static_html/new_' . $r . '.html';//静态网页文件名
    $content2 = $smarty->make_html('../../mobile/templates/static_dwt/new1.dwt');//根据index.dwt模板生成网页内容
    $filename2 = ROOT_PATH . $file2;//静态网页路径
    file_put_contents($filename2, $content2);//生成文件
}

foreach($rate as $r) {
	$activity_list = get_activity_show_static($r);
	$smarty->assign('activity_show_all', $activity_list);//買几送優惠

	$time = gmtime();
	$promote_goods_list = get_promote_goods1(" limit 0,7");//促销活动

	$smarty->assign('promote_goods_list', $promote_goods_list);
	if ($promote_goods_list) {
		$smarty->assign('promote_goods_listones', $promote_goods_list[0]);
	}
	$promote_goods_listone = array();
	$promote_goods_listtow = array();
	foreach($promote_goods_list as $key=>$value)
	{
		if($key<3)
		{
			$promote_goods_listone[$key] =$value;
		}else
		{
			$promote_goods_listtow[$key] = $value;
		}
	}
	$promote_goods_list_image = array_slice($promote_goods_list,0,3);
	$smarty->assign('promote_goods_listone', $promote_goods_listone);
	$smarty->assign('promote_goods_listtow', $promote_goods_listtow);
	$smarty->assign('promote_goods_list_image', $promote_goods_list_image);
	$volume_goods_list = volume_goods_m($r);//件数优惠
	$volume_goods_listone = array();
	$volume_goods_listtow = array();

	foreach($volume_goods_list as $key=>$value)
	{
		if($key<3)
		{
			$volume_goods_listone[$key] =$value;
		}else
		{
			$volume_goods_listtow[$key] = $value;
		}
	}
	$volume_goods_list_image = array_slice($volume_goods_list,0,3);
	$smarty->assign('volume_goods_list_image', $volume_goods_list_image);
	$smarty->assign('volume_goods_listone', $volume_goods_listone);
	$smarty->assign('volume_goods_listtow', $volume_goods_listtow);
	$smarty->assign('volume_goods_list', $volume_goods_list);
	if(isset($volume_goods_list[0]))
	$smarty->assign('volume_goods_list1', $volume_goods_list[0]);

	$package_goods_list = get_package_list(1, 10); //组合活动  先取一个组合占位
	$smarty->assign('package_goods_list', $package_goods_list);

	$file1 = 'mobile/templates/static_html/activity_' . $r . '.html';//静态网页文件名
	$content1 = $smarty->make_html('../../mobile/templates/static_dwt/activity_mobile.dwt');//根据index.dwt模板生成网页内容
	$filename1 = ROOT_PATH . $file1;//静态网页路径
	file_put_contents($filename1, $content1);//生成文件
	
	
	$url = 'https://www.qunmara.com/window_mobile_en.php';

    // 发送post请求
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_HEADER, 0);
   // curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post_data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    $result = curl_exec($ch);
    // 第二个参数为true，表示格式化输出json
    $data = json_decode($result, true);
}
function volume_goods_m($r)
{
	$time = gmtime();
	$sql = "SELECT g.goods_id,p.price,p.num,p.price_type,p.product_sn FROM ".$GLOBALS['ecs']->table('price_area')." as p, ".$GLOBALS['ecs']->table('goods')." as g  WHERE g.is_delete!=1  and (p.price_type='volume_price' or p.price_type='sn_volume_price') and g.goods_id=p.goods_id and p.areaid=0 and p.areaid_rate=".$r." and g.area_shop_price like '%".$r."%'   ";    	
    	$goods_list_num = $GLOBALS['db']->getAll($sql);
    	$sql = "SELECT g.goods_id,g.goods_name,g.online_sale_z,g.shop_price,g.goods_thumb, g.volume_start_date,g.volume_end_date FROM ".$GLOBALS['ecs']->table('goods')." as g  WHERE g.is_delete!=1 and g.volume_start_date <= $time and g.volume_end_date >= $time and g.is_on_sale=1 
    	"." and g.area_shop_price like '%".$r."%' "." group by g.goods_id  order by g.goods_id desc limit 0,7 ";    
    	$goods_list = $GLOBALS['db']->getAll($sql);
		
    	foreach ($goods_list as $k=>$v)
    	{
    		$dl_pd = 0;
    		if($_SESSION['user_id'])
    		{
    			$sql = "SELECT r.dl_pd FROM  ".$GLOBALS['ecs']->table('user_rank')." AS r , ".$GLOBALS['ecs']->table('users')." as u WHERE u.user_rank=r.rank_id and u.user_id=".$_SESSION['user_id'];
    			$dl_pd = $GLOBALS['db']->getOne($sql);
    		}
    		$dl_goods = 0;
    		$sql = " SELECT dl_goods FROM ".$GLOBALS['ecs']->table('goods')." WHERE goods_id=".$v['goods_id'];
    		$dl_goods = $GLOBALS['db']->getOne($sql);
    		if($dl_pd==1&&$dl_goods==1)
    		{
    			$sql = "SELECT price FROM ".$GLOBALS['ecs']->table('price_area')." WHERE price_type='shop_price' and goods_id=".$v['goods_id']." AND areaid=0 AND areaid_rate=4 ";   			
    		}else 
    		{
    			$sql = "SELECT price FROM ".$GLOBALS['ecs']->table('price_area')." WHERE price_type='shop_price' and goods_id=".$v['goods_id']." AND areaid=0 AND areaid_rate=".$r;   			
    		}
    		$shop_price =$GLOBALS['db']->getOne($sql);
    		if($dl_pd==1&&$dl_goods==1)
    		{
    			$goods_list[$k]['shop_price'] = 'HKD $'.$shop_price;
    		}else 
    		{
    			$goods_list[$k]['shop_price'] = price_format1($shop_price,true,$r); 
    		}
    		$goods_list[$k]['online_sale_z'] = $v['online_sale_z'];
    		$volume_list = array();
    		$i=0;
    		foreach ($goods_list_num as $key=>$value)
    		{
    			if($v['goods_id'] == $value['goods_id'])
    			{
    				if($value['price_type']=="sn_volume_price")
    				{
    					$sqlsn = "select goods_attr from ".$GLOBALS['ecs']->table('products')." WHERE product_sn='".$value['product_sn']."' AND areaid=0";
    					$goods_atr = $db->getOne($sqlsn);
    					$goods_atr = str_replace('|',',', $goods_atr);
    					$sqlattr = "select attr_value FROM ".$GLOBALS['ecs']->table('goods_attr')." WHERE goods_attr_id in(".$goods_atr.")";
    					$good_atrname = $GLOBALS['db']->getAll($sqlattr);
    					$goods_attrname= '';
    					foreach ($good_atrname as $ak=>$av)
    					{
    						$goods_attrname = $goods_attrname.$av['attr_value']."|";
    					}
    					$goods_attrname = substr($goods_attrname,0,strlen($goods_attrname)-1);
    					$volume_list[$i]['attr'] = $goods_attrname;
    				}
    				$volume_list[$i]['num'] = $value['num'];
    				if($dl_pd==1&&$dl_goods==1)
    				{
    					$volume_list[$i]['price'] = 'HKD $'.$value['price'];
    				}else 
    				{
    					$volume_list[$i]['price'] = price_format1($value['price'],true,$r); ;
    				}
    				
    				$volume_list[$i]['ze'] = ceil($value['price']/$shop_price)*10;
    				$i++;
    			}	
    		}
    		//商品地区数量
    		$sql = "select areaid from ".$GLOBALS['ecs']->table('area')." where AreaExchangeRateId = ".$r;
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
    		$gallery_list = get_goods_gallery($v['goods_id']); // 商品相册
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
			$goods_list[$k]['goods_name'] = $v['goods_name'];
			$goods_list[$k]['goods_id'] = $v['goods_id'];
			$goods_list[$k]['goods_thumb'] = $v['goods_thumb'];
			$goods_list[$k]['url']          = build_uri('goods', array('gid' => $v['goods_id']), $v['goods_name']);
			$goods_list[$k]['volume_start_date'] = local_date($GLOBALS['_CFG']['date_format'], $v['volume_start_date']);
			$goods_list[$k]['volume_end_date'] = local_date($GLOBALS['_CFG']['date_format'], $v['volume_end_date']);
    		$goods_list[$k]['pictures']         = $gallery_list_one; // 商品相册
    		$goods_list[$k]['pictures_t']         = $gallery_list_tow; // 商品相册
    		$properties = get_goods_properties($v['goods_id']);  // 获得商品的规格和属性
    		$goods_list[$k]['properties']       = $properties['pro']; // 商品属性
    		$goods_list[$k]['specification']    = $properties['spe']; // 商品规格
    		$sql = "select sum(product_number) from ".$GLOBALS['ecs']->table('products')." where areaid in ".$area_value;
    		$goods_list[$k]['number']    = $GLOBALS['db']->getOne($sql);
    		$goods_list[$k]['volume_list'] = $volume_list;
    	 }
		
	return $goods_list;
}


function get_activity_show_static($rate)
{
    $list = array();
    $sql ="SELECT * FROM ". $GLOBALS['ecs']->table('favourable_activity') . " where is_online<>1 and  "
        .gmtime()." >= start_time and ".gmtime()." <= end_time   and areaid like '%".$rate."%' ORDER BY sort_order ASC,act_id DESC ";

    $list = $GLOBALS['db']->getAll($sql);
	
	$l=0;
    foreach ($list as $key=>$value)
    {
		$l=$l+1;
		$buy = unserialize($value['buy']);
        $list[$key]['start_time'] = local_date('Y/m/d', $value['start_time']);
        $list[$key]['end_time'] = local_date('Y/m/d', $value['end_time']);
        
            if($value['act_type']==0)//赠品活动
            {

            }
            $goods_act = '';
            if(!empty($value['act_range_ext'])){
              
                
                $sql = "select goods_id from ".$GLOBALS['ecs']->table('goods')." where is_on_sale = 1 AND is_alone_sale = 1 AND is_delete = 0 and area_shop_price like '%".$rate."%' and goods_thumb<>'' and goods_id in (".$value['act_range_ext'].")   ORDER BY RAND() LIMIT 7";
                $ag = $GLOBALS['db']->getAll($sql);
                $aa = array();
                foreach($ag as $v){
                	$aa[]=$v['goods_id'];
                }
                $goods_act = implode(',',$aa);
				$zk = array();
				foreach ($buy as $keys=>$values)
		{
			if($value['act_type'] == 4)
			{
				$zk[$keys] = $values;
			}if($value['act_type'] == 8)
			{
				$zk[$keys] = $values;
			}
			if($value['act_type'] == 3)
			{
				$zk[$keys] = $values;
			}
		}
		$total = array();
		$zjg_tow = 0;
		$zk_tow = 0;
		if($value['act_type'] == 2)
		{
			
			foreach ($buy as $keys=>$values)
			{
				$zjg_tow = $keys;
				$zk_tow = $values;
			}
			
		}
		
		foreach ($buy as $keys=>$values)
		{
		
			if($value['act_type'] == 5)
			{
				foreach ($values as $kt=>$vt)
				{
					if($kt == 'buy')
					{
						$total[$keys]['buy'] = $vt;
			
					}
					if($kt == $_SESSION['area_rate_id'])
					{
			
						$pj = $vt/$buy[$keys]['buy'];
			
						$total[$keys]['pj_price'] = price_format($pj);
						$total[$keys]['price'] = price_format($vt);
					}
				}
			
			}
		}
		
		if($value['act_type'] == 5)
		{
				
			$list[$key]['total']=$total;
			
		
		}
		
				$sql = 'SELECT g.goods_id, g.goods_name,g.online_sale_z, g.goods_name_style, g.market_price, g.is_new, g.is_best, g.is_hot, g.is_shipping, g.shop_price AS org_price, ' .
					"IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS shop_price, g.promote_price, g.goods_type, " .
					'g.promote_start_date, g.promote_end_date, g.goods_brief, g.goods_thumb , g.goods_img ' .
					'FROM ' . $GLOBALS['ecs']->table('goods') . ' AS g ' .
					'LEFT JOIN ' . $GLOBALS['ecs']->table('member_price') . ' AS mp ' .
					"ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' " .
				//	"WHERE g.goods_id in (".$value['act_range_ext'].") and g.goods_thumb<>''    ORDER BY field(g.goods_id,".$value['act_range_ext'].")  ";
				"WHERE g.goods_id in (".$value['act_range_ext'].") and g.goods_thumb<>''    ORDER BY RAND()  ";
				
					$ress = $GLOBALS['db']->SelectLimit($sql, 9, 1);
					$arr = array();
			$i=0;
			$act_type=$value['act_type'];
			while ($rows = $GLOBALS['db']->fetchRow($ress))
			{
				$i=$i+1;
				$arr[$rows['goods_id']]['goods_id']         = $rows['goods_id'];
				$arr[$rows['goods_id']]['goods_name']       = $rows['goods_name'];
				$arr[$rows['goods_id']]['online_sale_z']       = $rows['online_sale_z'];
				$properties = get_goods_properties($rows['goods_id']);  // 获得商品的规格和属性
				
				$arr[$rows['goods_id']]['name']             = $rows['goods_name'];
				if($_SESSION['area_rate_id'] > 0)
				{
					$shop_price_rate = get_price_area($rows['goods_id'],0,'shop_price',0,0,$rate);//取地区价格
					if($act_type == 4)
					{
						foreach ($zk as $zks=>$zv)
						{
							$arr[$rows['goods_id']]['shop_price_c_z'][$zv]['shop'] = price_format1($shop_price_rate*($zv/10),true,$rate);
							$arr[$rows['goods_id']]['shop_price_c_z'][$zv]['zk'] = $zv;
							$arr[$rows['goods_id']]['shop_price_c_z'][$zv]['zk_s'] = $zks;
						}	
					}
					if($act_type == 8)
					{
						foreach ($zk as $zks=>$zv)
						{
							$arr[$rows['goods_id']]['shop_price_c_z'][$zv]['shop'] = price_format1($shop_price_rate*($zv/10),true,$rate);
							$arr[$rows['goods_id']]['shop_price_c_z'][$zv]['zk'] = $zv;
							$arr[$rows['goods_id']]['shop_price_c_z'][$zv]['zk_s'] = $zks;
						}	
					}
					if($act_type == 3)
					{
						
					}
					if($act_type == 2)
					{
						
						$arr[$rows['goods_id']]['shop_price_c_zc'][]['shop'] = price_format1($shop_price_rate*($zk_tow/100),true,$rate);
						$arr[$rows['goods_id']]['shop_price_c_zc'][]['zk'] = $zk_tow;
						$arr[$rows['goods_id']]['shop_price_c_zc'][]['zk_s'] =$zjg_tow;
					}
					
					$arr[$rows['goods_id']]['shop_price_c'] = $shop_price_rate;
					$arr[$rows['goods_id']]['shop_price']   = price_format1($shop_price_rate,true,$rate);
				}else
				{
					$arr[$rows['goods_id']]['shop_price']       = price_format1($rows['shop_price'],true,$rate);
				}
				$arr[$rows['goods_id']]['market_price']       = price_format1($rows['market_price'],true,$rate);
				$now = gmtime();
				$arr[$rows['goods_id']]['is_shipping']      = $rows['is_shipping'];
				$arr[$rows['goods_id']]['type']             = $rows['goods_type'];
				$arr[$rows['goods_id']]['goods_thumb']      = get_image_path($rows['goods_id'], $rows['goods_thumb'], true);
				$arr[$rows['goods_id']]['goods_img']        = get_image_path($rows['goods_id'], $rows['goods_img']);
				$arr[$rows['goods_id']]['url']              = build_uri('goods', array('gid'=>$rows['goods_id']), $rows['goods_name']);
				$gallery_list = get_goods_gallery($rows['goods_id']); // 商品相册
				$gallery_list_one = array();
				$gallery_list_tow = array();
				foreach ($gallery_list as $kk=>$vv)
				{
					if($key<6)
					{
						$gallery_list_one[$kk] = $vv;
					}else
					{
						$gallery_list_tow[$kk] = $vv;
					}
				}
				
				$arr[$rows['goods_id']]['pictures']         = $gallery_list_one; // 商品相册
				$arr[$rows['goods_id']]['pictures_t']         = $gallery_list_tow; // 商品相册
				$arr[$rows['goods_id']]['properties']       = $properties['pro']; // 商品属性
				$arr[$rows['goods_id']]['specification']    = $properties['spe']; // 商品规格
			}
			
			$goods_list1 = array();
			$goods_list2 = array();
			if($i>8)
			{
				$list[$key]['i'] = 1;
			}
			$z=1;
			$ts = count($arr);
			
			foreach($arr as $k=>$v)
			{
				
				if($z<4)
				{
					$goods_list2[$k] =$v;
				}else if($z<8&&$z>3)
				{
					$goods_list1[$k] =$v;  
				}
				$z++;
			}
			
			/*if($ts==9&&($l%2<>0))
			{
				
				$list[$key]['goods_list1'] = $goods_list2;
				 $list[$key]['goods_list2'] = $goods_list1;
				 
			}else
			{
				 
				 
			}*/
			$list[$key]['goods_list1'] = $goods_list1;
				 $list[$key]['goods_list2'] = $goods_list2;
            }else{
                $sql = "select goods_id from ".$GLOBALS['ecs']->table('goods')." where is_on_sale = 1 AND is_alone_sale = 1 AND is_delete = 0 and area_shop_price like '%".$rate."%'  and goods_thumb<>'' ORDER BY RAND() LIMIT 3";
                $ag = $GLOBALS['db']->getAll($sql);
                $aa = array();
                foreach($ag as $v){
                    $aa[]=$v['goods_id'];
                }
                $goods_act = implode(',',$aa);
            }
            if(!empty($goods_act)) {
                $sql = " SELECT goods_thumb FROM ".$GLOBALS['ecs']->table('goods')." where goods_id in(".$goods_act.")";
                $list[$key]['goods_list'] = $GLOBALS['db']->getAll($sql);
            }
        
    }
   
    return $list;
}


function get_recommend_goods_w($type = '', $cats = '',$number=0,$rate=0)
{
	if (!in_array($type, array('best', 'new', 'hot','online_sale_z')))
	{
		return array();
	}
	$where = '';
	
	if($rate>0){
		$where .= " and g.area_shop_price like '%".$rate."%' "; //显示该地区价格
	}
	
	//取不同推荐对应的商品
	$type_goods = array();
	if (empty($type_goods[$type]))
	{
			
		//初始化数据
		$type_goods['best'] = array();
		$type_goods['new'] = array();
		$type_goods['hot'] = array();
		$type_goods['online_sale_z'] = array();
		$data = false;

		if ($data === false)
		{
			
			$sql = 'SELECT g.goods_id, g.is_best,g.online_sale_z, g.is_new, g.is_hot, g.is_promote, b.brand_name,g.sort_order ' .
               ' FROM ' . $GLOBALS['ecs']->table('goods') . ' AS g ' .
               ' LEFT JOIN ' . $GLOBALS['ecs']->table('brand') . ' AS b ON b.brand_id = g.brand_id ' .
               ' WHERE g.is_on_sale = 1 AND g.is_alone_sale = 1 AND g.is_delete = 0 AND (g.is_best = 1 OR g.is_new =1 OR g.is_hot = 1 or .g.online_sale_z = 1)'.$where.
              // ' ORDER BY g.sort_order, g.last_update DESC';
              ' ORDER BY RAND()  ';

			$goods_res = $GLOBALS['db']->getAll($sql);

			//定义推荐,最新，热门，促销商品
			$goods_data['best'] = array();
			$goods_data['new'] = array();
			$goods_data['hot'] = array();
			$goods_data['brand'] = array();
			$goods_data['online_sale_z'] = array();
			if (!empty($goods_res))
			{
				foreach($goods_res as $data)
				{
					if ($data['is_best'] == 1)
					{
						$goods_data['best'][] = array('goods_id' => $data['goods_id'], 'sort_order' => $data['sort_order']);
					}
					if ($data['is_new'] == 1)
					{
						$goods_data['new'][] = array('goods_id' => $data['goods_id'], 'sort_order' => $data['sort_order']);
					}
					if ($data['is_hot'] == 1)
					{
						$goods_data['hot'][] = array('goods_id' => $data['goods_id'], 'sort_order' => $data['sort_order']);
					}
					if ($data['online_sale_z'] == 1)
                    {
                    	$goods_data['online_sale_z'][] = array('goods_id' => $data['goods_id'], 'sort_order' => $data['sort_order']);
                    }
					if ($data['brand_name'] != '')
					{
						$goods_data['brand'][$data['goods_id']] = $data['brand_name'];
					}
				}
			}
			write_static_cache('recommend_goods', $goods_data);
		}
		else
		{
			$goods_data = $data;
		}

		$time = gmtime();
		$order_type = $GLOBALS['_CFG']['recommend_order'];

		//按推荐数量及排序取每一项推荐显示的商品 order_type可以根据后台设定进行各种条件显示
		static $type_array = array();
		$type2lib = array('best'=>'recommend_best', 'new'=>'recommend_new', 'hot'=>'recommend_hot', 'online_sale_z'=>'recommend_online_sale_z');
		if (empty($type_array))
		{
			foreach($type2lib as $key => $data)
			{
				if (!empty($goods_data[$key]))
				{

					if(empty($number)){
						$num = get_library_number($data);
					}else{
						$num = $number;
					}

					//$num = get_library_number($data);


					$data_count = count($goods_data[$key]);

					$num = $data_count > $num  ? $num : $data_count;
					if($data=='recommend_online_sale_z')
                    {
                    	$num = 9;
                    	
                    }
					if ($order_type == 0)
					{
						//usort($goods_data[$key], 'goods_sort');
						$rand_key = array_slice($goods_data[$key], 0, $num);
						foreach($rand_key as $key_data)
						{
							$type_array[$key][] = $key_data['goods_id'];
						}
					}
					else
					{
						$rand_key = array_rand($goods_data[$key], $num);
						if ($num == 1)
						{
							$type_array[$key][] = $goods_data[$key][$rand_key]['goods_id'];
						}
						else
						{
							foreach($rand_key as $key_data)
							{
								$type_array[$key][] = $goods_data[$key][$key_data]['goods_id'];
							}
						}
					}
				}
				else
				{
					$type_array[$key] = array();
				}
			}
		}

		//取出所有符合条件的商品数据，并将结果存入对应的推荐类型数组中
		$sql = 'SELECT g.goods_id,g.dl_goods,g.online_sale_z, g.goods_name,g.goods_name_en,g.volume_start_date,g.volume_end_date, g.goods_name_style, g.market_price, g.shop_price AS org_price, g.promote_price, ' .
                "IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS shop_price, ".
                "promote_start_date, promote_end_date, g.goods_brief, g.goods_thumb, g.goods_img, RAND() AS rnd " .
                'FROM ' . $GLOBALS['ecs']->table('goods') . ' AS g ' .
                "LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
                "ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' ";
        $type_merge = array_merge($type_array['new'], $type_array['best'], $type_array['hot'],$type_array['online_sale_z']);
		$type_merge = array_unique($type_merge);
		$sql .= ' WHERE g.goods_id ' . db_create_in($type_merge);
		/*if($rate>0){
		 $sql .= " and g.area_shop_price like '%".$rate."%'";
		}*/
		//$sql .= ' ORDER BY g.sort_order, g.last_update DESC';
		$sql .= ' ORDER BY RAND()  ';
		$result = $GLOBALS['db']->getAll($sql);
		foreach ($result AS $idx => $row)
		{
			$dl_pd = 0;
			if($_SESSION['user_id'])
			{
				$sql = "SELECT r.dl_pd FROM  ".$GLOBALS['ecs']->table('user_rank')." AS r , ".$GLOBALS['ecs']->table('users')." as u WHERE u.user_rank=r.rank_id and u.user_id=".$_SESSION['user_id'];
				$dl_pd = $GLOBALS['db']->getOne($sql);
			}
			$dl_goods = $row['dl_goods'];
			if ($row['promote_price'] > 0)
			{
				$promote_price = bargain_price($row['promote_price'], $row['promote_start_date'], $row['promote_end_date']);
				if($promote_price > 0)
				{
					if($rate > 0)
					{
						if($dl_pd==1&&$dl_goods==1)
						{
							$promote_price_rate = get_price_area($row['goods_id'],0,'promote_price',0,0,4);//代理登陆代理商品取香港价格

							$goods[$idx]['promote_price'] = $promote_price_rate > 0 ? 'HKD $ '.$promote_price_rate : '';
						}else
						{
							$promote_price_rate = get_price_area($row['goods_id'],0,'promote_price',0,0,$rate);//取地区促销价格

							$goods[$idx]['promote_price'] = $promote_price_rate > 0 ? price_format1($promote_price_rate,true,$rate) : '';
						}
					}else
					{
						$goods[$idx]['promote_price'] = $promote_price > 0 ? price_format1($promote_price,true,$rate) : '';
					}
				}
			}
			else
			{
				$goods[$idx]['promote_price'] = '';
			}
			$goods[$idx]['market_price'] = price_format1(get_price_area($row['goods_id'],0,'market_price',0,0,$rate),true,$rate);

			$p_price = get_goods_price_small($row['goods_id']);

			if($dl_pd==1&&$dl_goods==1)
			{
				$goods[$idx]['rate_price_format'] = 'HKD $ ';
			}else {
				$goods[$idx]['rate_price_format'] = $_SESSION['area_rate_code']."  $ ";
			}
			if(empty($p_price)||$p_price==0){
				$goods[$idx]['min_price'] = price_format1(get_price_area($row['goods_id'],0,'shop_price',0,0,$rate),true,$rate);
			}else{
				$goods[$idx]['min_price'] = price_format1($p_price,true,$rate);
			}
			$goods[$idx]['online_sale_z']           = $row['online_sale_z'];
			$goods[$idx]['id']           = $row['goods_id'];
			$goods[$idx]['name']         = $row['goods_name'];
			if(isset( $row['goods_name_en'])&&$row['goods_name_en']!='')
			{
				$goods[$idx]['name_en']         = $row['goods_name_en'];
			}else
			{
				$goods[$idx]['name_en'] = $row['goods_name'];
			}
			$goods[$idx]['brief']        = $row['goods_brief'];
			$goods[$idx]['brand_name']   = isset($goods_data['brand'][$row['goods_id']]) ? $goods_data['brand'][$row['goods_id']] : '';
			$goods[$idx]['goods_style_name']   = add_style($row['goods_name'],$row['goods_name_style']);
			$goods[$idx]['short_name']   = $GLOBALS['_CFG']['goods_name_length'] > 0 ?
			sub_str($row['goods_name'], $GLOBALS['_CFG']['goods_name_length']) : $row['goods_name'];
			$goods[$idx]['short_style_name']   = add_style($goods[$idx]['short_name'],$row['goods_name_style']);
			if($rate > 0)
			{
					
					
				if($dl_pd==1&&$dl_goods==1)
				{
					$shop_price_rate = get_price_area($row['goods_id'],0,'shop_price',0,0,4);//取地区促销价格
				}else
				{
					$shop_price_rate = get_price_area($row['goods_id'],0,'shop_price',0,0,$rate);//取地区促销价格
				}
				$goods[$idx]['shop_price']   = price_format1($shop_price_rate,true,$rate);
				$time = gmtime();

				if($row['volume_start_date']<=$time&&$row['volume_end_date']>=$time)
				{
					$pan_s = 1;
				}else
				{
					$pan_s = 0;
				}
				if($pan_s)
				{
					if($dl_pd==1&&$dl_goods==1)
					{
						$sql = "SELECT price,num FROM ".$GLOBALS['ecs']->table('price_area')."  WHERE  (price_type='volume_price' or price_type='sn_volume_price') and goods_id=".$row['goods_id']." and areaid=0 and areaid_rate=4 order by price " ;
							
					}else
					{
						$sql = "SELECT price,num FROM ".$GLOBALS['ecs']->table('price_area')."  WHERE  (price_type='volume_price' or price_type='sn_volume_price') and goods_id=".$row['goods_id']." and areaid=0 and areaid_rate=".$rate." order by price " ;
							
					}
					$goods_list_num = $GLOBALS['db']->getRow($sql);


					if ($shop_price_rate>$goods_list_num['price']&&$goods_list_num['price']!=0&&$pan_s>0) {

						$shop_price_rate1 =$goods_list_num['price'];
					}

					if($dl_pd==1&&$dl_goods==1)
					{
						$goods[$idx]['shop_price']   = 'HKD $ '.$shop_price_rate;
						if($pan_s>0)
						{
							$goods[$idx]['shop_price_mes']   = '滿'.$goods_list_num['num'].'件';
							$goods[$idx]['shop_price_mes_price'] = 'HKD $'.$shop_price_rate1;
						}
						//
					}else
					{
						$goods[$idx]['shop_price']   = price_format1($shop_price_rate,true,$rate);
						
						if($pan_s>0)
						{
							//$goods[$idx]['shop_price_mes']   = '滿'.$goods_list_num['num'].'件，立刻優惠至'.price_format1($shop_price_rate).'件';
							$goods[$idx]['shop_price_mes']   = '滿'.$goods_list_num['num'].'件';
							$goods[$idx]['shop_price_mes_price'] = price_format1($shop_price_rate1,true,$rate);
						}
						//$goods[$idx]['shop_price_mes']   = '滿'.$goods_list_num.'件，立刻優惠至'.price_format1($shop_price_rate).'件';
					}
				}
				

				if($pan_s>0)
				{
					$p_type = '';
				}else
				{
					$p_type = get_promotion_info($row['goods_id']);

				}
				if(!empty($p_type)){
					if($p_type[0]['act_type']==0)
					{
						if(isset($p_type[1]))
						{
							$p_type[0] = $p_type[1];
						}
							
					}
					if($p_type[0]['act_type']!=0)
					{
						$xlh = unserialize($p_type[0]['buy']);
						$xlh_key = count($xlh);

						foreach ($xlh as $key=>$v)
						{
							if($p_type[0]['act_type']==4)
							{
								$zk_price = $shop_price_rate*$v/10;

							}
							if($p_type[0]['act_type']==2)
							{

								$zk_price = $shop_price_rate*$v/100;
							}

							if(isset($v['buy'])&&$v['buy']>0&&isset($v[$rate])&&$v[$rate]>0)
							{
								$zk_price = $v[$rate]/$v['buy'];


							}
							if($p_type[0]['act_type']==3)
							{
								$zk_price= ($shop_price_rate * ($key-$v)) / ($key );
									
							}
						}
						if($dl_pd==1&&$dl_goods==1)
						{
							//$goods[$idx]['promotion_type']['act_name'] = $p_type[0]['act_name']; //参加的活动
							if($zk_price>0)
							{
								$goods[$idx]['promotion_type']['act_price'] ='HKD $ '.$zk_price;
							}
						}else
						{
							$goods[$idx]['promotion_type']['act_name'] = $p_type[0]['act_name']; //参加的活动
							if($zk_price>0)
							{
								$goods[$idx]['promotion_type']['act_price'] =price_format1($zk_price,true,$rate);
							}

						}
					}
					else
					{
						$goods[$idx]['promotion_type'] = $p_type[0]; //参加的活动
					}

				}else{
					$goods[$idx]['promotion_type']='';
				}

			}else
			{
				$goods[$idx]['shop_price']   = price_format1($row['shop_price'],true,$rate);
			}
			$goods[$idx]['thumb']        = get_image_path($row['goods_id'], $row['goods_thumb'], true);
			$goods[$idx]['url']          = build_uri('goods', array('gid' => $row['goods_id']), $row['goods_name']);
			if (in_array($row['goods_id'], $type_array['best']))
			{
				$type_goods['best'][] = $goods[$idx];
			}
			if (in_array($row['goods_id'], $type_array['new']))
			{
				$type_goods['new'][] = $goods[$idx];
			}
			if (in_array($row['goods_id'], $type_array['hot']))
			{
				$type_goods['hot'][] = $goods[$idx];
			}
			if (in_array($row['goods_id'], $type_array['online_sale_z']))
            {
            	$type_goods['online_sale_z'][] = $goods[$idx];
            }
		}
	}
	
	return $type_goods[$type];
}


function price_format1($price, $change_price = true , $rate)
{
	clear_all_files();//清除缓存
	if(empty($_SESSION['currency_code']))
	{
		$_SESSION['currency_code'] = $GLOBALS['db']->GetOne("SELECT code FROM " .$GLOBALS['ecs']->table('currencies') . " WHERE default_currency = 1");//用于后台订单列表
	}

	$currency = $GLOBALS['db']->GetRow("SELECT * FROM " .$GLOBALS['ecs']->table('currencies') . " WHERE code ='".$_SESSION['currency_code'] ."'" );

	//$price = $price*$currency['rate'];// 原价格*当前选择的汇率

	if ($change_price && defined('ECS_ADMIN') === false && $change_price<>1&&1<>1)//price_format1($goods_price, false);false为执行价格显示的规则
	{
		switch ($GLOBALS['_CFG']['price_format'])
		{
			case 0:
				$price = number_format($price, 2, '.', '');
				break;
			case 1: // 保留不为 0 的尾数
				$price = preg_replace('/(.*)(\\.)([0-9]*?)0+$/', '\1\2\3', number_format($price, 2, '.', ''));

				if (substr($price, -1) == '.')
				{
					$price = substr($price, 0, -1);
				}
				break;
			case 2: // 不四舍五入，保留1位
				$price = substr(number_format($price, 2, '.', ''), 0, -1);
				break;
			case 3: // 直接取整
				$price = intval($price);
				break;
			case 4: // 四舍五入，保留 1 位
				$price = number_format($price, 1, '.', '');
				break;
			case 5: // 先四舍五入，不保留小数
				$price = round($price);
				break;
		}
	}
	else
	{
		if(empty($price))
		{
			$price = 0;
		}
		//$price = number_format($price, 2, '.', '');
		$price = ceil($price);
	}

	//return sprintf($GLOBALS['_CFG']['currency_format'], $price);
	if($rate==4)
	{
		return 'HKD'."  $". $price .$currency['symbol_right'];
	}else 
	{
		return 'MOP'."  $". $price .$currency['symbol_right'];
	}
}

function get_top_goods1($rate=0){
	
	$sql = "select * from ".$GLOBALS['ecs']->table('goods')." where top_number > 0 and is_on_sale = 1 AND is_alone_sale = 1 AND is_delete = 0 AND area_shop_price like '%".$rate."%' order by top_number desc LIMIT " . $GLOBALS['_CFG']['top_number'];

	$list = $GLOBALS['db']->getAll($sql);

	foreach($list as $k=>$v){
		$dl_pd = 0;
		if($_SESSION['user_id'])
		{
			$sql = "SELECT r.dl_pd FROM  ".$GLOBALS['ecs']->table('user_rank')." AS r , ".$GLOBALS['ecs']->table('users')." as u WHERE u.user_rank=r.rank_id and u.user_id=".$_SESSION['user_id'];
			$dl_pd = $GLOBALS['db']->getOne($sql);
		}
		$dl_goods = 0;
		$sql = " SELECT dl_goods FROM ".$GLOBALS['ecs']->table('goods')." WHERE goods_id=".$v['goods_id'];
		$dl_goods = $GLOBALS['db']->getOne($sql);

		$list[$k]['short_name'] = $GLOBALS['_CFG']['goods_name_length'] > 0 ?
			sub_str($v['goods_name'], $GLOBALS['_CFG']['goods_name_length']) : $v['goods_name'];
		$list[$k]['url']        = build_uri('goods', array('gid' => $v['goods_id']), $v['goods_name']);
		$list[$k]['thumb'] = get_image_path($v['goods_id'], $v['goods_thumb'],true);
		if($_SESSION['area_rate_id'] > 0)
		{
			if($dl_pd==1&&$dl_goods==1)
			{
				$shop_price_rate = get_price_area($v['goods_id'],0,'shop_price',0,0,4);//代理登陆代理商品取香港价格
				$list[$k]['price_format']   = 'HKD $ '.$shop_price_rate;
				$list[$k]['price']   =$shop_price_rate;
			}else
			{
				$shop_price_rate = get_price_area($v['goods_id'],0,'shop_price',0,0,$rate);//取地区促销价格
				$list[$k]['price_format']   = price_format($shop_price_rate);
				$list[$k]['price']   =$shop_price_rate;
			}

		}else
		{
			$list[$k]['price_format'] = price_format(get_price_area($v['goods_id'],0,'shop_price',0,0,$rate));
			$list[$k]['price']   =get_price_area($v['goods_id'],0,'shop_price',0,0,$rate);;
		}
		
		
		$dl_goods = $v['dl_goods'];
		
		$list[$k]['promotion'] = get_promotion_info($v['goods_id']);
		
		if($_SESSION['area_rate_id'] > 0)
		{
			if($dl_pd==1&&$v['dl_goods']==1)
			{
				$shop_price_rate = get_price_area($v['goods_id'],0,'shop_price',0,0,4);//取地区价格
				$v['shop_price']   = $shop_price_rate;
				$v['shop_price_formated']   = 'HKD $ '.$shop_price_rate;
				$market_price_rate = get_price_area($v['goods_id'],0,'market_price',0,0,4);
				$v['market_price'] = 'HKD $ '.$market_price_rate;
			}else
			{
				
				$shop_price_rate = get_price_area($v['goods_id'],0,'shop_price',0,0,$rate);//取地区价格
				$v['shop_price']   = $shop_price_rate;
				$v['shop_price_formated']   = price_format1($shop_price_rate,true,$rate);
				$market_price_rate = get_price_area($v['goods_id'],0,'market_price',0,0,$rate);
				
				$v['market_price'] = price_format1($market_price_rate,true,$rate);
				
			}
		}else
		{
			
			
			$v['market_price']        = price_format1($v['market_price'],true,$rate);
			$v['shop_price_formated'] = price_format1($v['shop_price'],true,$rate);
		}
		
		
		$list[$k]['shop_price_formated'] = $v['shop_price_formated'];

		$p_price = get_goods_price_small($v['goods_id']);

		if($dl_pd==1&&$v['dl_goods']==1)
		{
			$list[$k]['rate_price_format'] = 'HKD $ ';
		}else {
			$list[$k]['rate_price_format'] = $_SESSION['area_rate_code']."  $ ";
		}
		if(empty($p_price)){
				$list[$k]['min_price'] = ceil($v['shop_price']);
		}else{
				$list[$k]['min_price'] = ceil($p_price);
		}


		$list[$k]['rank_prices'] = get_user_rank_prices($v['goods_id'], $v['shop_price']);    // 会员等级价格
		
		
		
	}
	
	return $list;
}
/**
 * 获得指定分类下的商品精品
 *
 * @access  public
 * @param   integer     $cat_id     分类ID
 * @param   integer     $num        数量
 * @param   string      $from       来自web/wap的调用
 * @param   string      $order_rule 指定商品排序规则
 * @param   array       $brand_id
 * @return  array
 */
function assign_cat_goods_hot($cat_id=1, $num = 0, $from = 'web' ,$rate=4, $order_rule = '',$brand_id='')
{
	$children = get_children1($cat_id);
	
	$sql = 'SELECT g.goods_id, g.brand_id,g.goods_name_style,g.volume_start_date,g.volume_end_date,g.dl_goods, g.goods_name, g.market_price,g.is_shipping, g.shop_price AS org_price, ' .
			"IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS shop_price, ".
			'g.promote_price, promote_start_date, promote_end_date, g.goods_brief, g.goods_thumb, g.goods_img ' .
			"FROM " . $GLOBALS['ecs']->table('goods') . ' AS g '.
			"LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
			"ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' ".
			'WHERE g.is_on_sale = 1 AND g.is_alone_sale = 1 AND '.' g.is_best=1 AND '.
			'g.is_delete = 0  AND (' . $children . 'OR ' . get_extension_goods($children) . ') ';

	/*if($brand_id > 0){
	 $sql .= 'AND g.brand_id = "'. $brand_id .'"';
	}*/

	//$order_rule = empty($order_rule) ? 'ORDER BY g.sort_order, g.goods_id DESC' : $order_rule;
	$order_rule =  ' ORDER BY RAND()  ' ;
	$sql .= $order_rule;
	if ($num > 0)
	{
		$sql .= ' LIMIT ' . $num;
	}
	
	$res = $GLOBALS['db']->getAll($sql);
$l=0;
	$goods = array();
	$brand_id_list = array();
	foreach ($res AS $idx => $row)
	{
		$l=$l+1;
		$dl_pd = 0;
		if($_SESSION['user_id'])
		{
			$sql = "SELECT r.dl_pd FROM  ".$GLOBALS['ecs']->table('user_rank')." AS r , ".$GLOBALS['ecs']->table('users')." as u WHERE u.user_rank=r.rank_id and u.user_id=".$_SESSION['user_id'];
			$dl_pd = $GLOBALS['db']->getOne($sql);
		}
		$dl_goods = $row['dl_goods'];
		if ($row['promote_price'] > 0)
		{
			$promote_price = bargain_price($row['promote_price'], $row['promote_start_date'], $row['promote_end_date']);
			if($promote_price > 0)
			{
				if($rate > 0)
				{
					if($dl_pd==1&&$dl_goods==1)
					{
						$promote_price_rate = get_price_area($row['goods_id'],0,'promote_price',0,0,4);//代理登陆代理商品取香港价格
						 
						$goods[$idx]['promote_price'] = $promote_price_rate > 0 ? 'HKD $ '.$promote_price_rate : '';
					}else
					{
						$promote_price_rate = get_price_area($row['goods_id'],0,'promote_price',0,0,$rate);//取地区促销价格
						 
						$goods[$idx]['promote_price'] = $promote_price_rate > 0 ? price_format1($promote_price_rate,true,$rate) : '';
					}
				}else
				{
					$goods[$idx]['promote_price'] = $promote_price > 0 ? price_format1($promote_price,true,$rate) : '';
				}
			}
		}
		else
		{
			$goods[$idx]['promote_price'] = '';
		}
		$goods[$idx]['market_price'] = price_format1(get_price_area($row['goods_id'],0,'market_price',0,0,$rate),true,$rate);

		$p_price = get_goods_price_small($row['goods_id']);
		 
		if($dl_pd==1&&$dl_goods==1)
		{
			$goods[$idx]['rate_price_format'] = 'HKD $ ';
		}else {
			$goods[$idx]['rate_price_format'] = $_SESSION['area_rate_code']."  $ ";
		}
		if(empty($p_price)||$p_price==0){
			$goods[$idx]['min_price'] = price_format1(get_price_area($row['goods_id'],0,'shop_price',0,0,$rate),true,$rate);
		}else{
			$goods[$idx]['min_price'] = price_format1($p_price,true,$rate);
		}

		$goods[$idx]['id']           = $row['goods_id'];
		$goods[$idx]['name']         = $row['goods_name'];
		if(isset( $row['goods_name_en'])&&$row['goods_name_en']!='')
		{
			$goods[$idx]['name_en']         = $row['goods_name_en'];
		}else
		{
			$goods[$idx]['name_en'] = $row['goods_name'];
		}
		$goods[$idx]['brief']        = $row['goods_brief'];
		$goods[$idx]['brand_name']   = isset($goods_data['brand'][$row['goods_id']]) ? $goods_data['brand'][$row['goods_id']] : '';
		$goods[$idx]['goods_style_name']   = add_style($row['goods_name'],$row['goods_name_style']);
		$goods[$idx]['short_name']   = $GLOBALS['_CFG']['goods_name_length'] > 0 ?
		sub_str($row['goods_name'], $GLOBALS['_CFG']['goods_name_length']) : $row['goods_name'];
		$goods[$idx]['short_style_name']   = add_style($goods[$idx]['short_name'],$row['goods_name_style']);
		if($rate > 0)
		{
			 
			 
			if($dl_pd==1&&$dl_goods==1)
			{
				$shop_price_rate = get_price_area($row['goods_id'],0,'shop_price',0,0,4);//取地区促销价格
			}else
			{
				$shop_price_rate = get_price_area($row['goods_id'],0,'shop_price',0,0,$rate);//取地区促销价格
			}
			$goods[$idx]['shop_price']   = price_format1($shop_price_rate,true,$rate);
			$time = gmtime();

			if($row['volume_start_date']<=$time&&$row['volume_end_date']>=$time)
			{
				$pan_s = 1;
			}else
			{
				$pan_s = 0;
			}
			if($pan_s)
			{
				if($dl_pd==1&&$dl_goods==1)
				{
					$sql = "SELECT price,num FROM ".$GLOBALS['ecs']->table('price_area')."  WHERE  (price_type='volume_price' or price_type='sn_volume_price') and goods_id=".$row['goods_id']." and areaid=0 and areaid_rate=4 order by price " ;
					 
				}else
				{
					$sql = "SELECT price,num FROM ".$GLOBALS['ecs']->table('price_area')."  WHERE  (price_type='volume_price' or price_type='sn_volume_price') and goods_id=".$row['goods_id']." and areaid=0 and areaid_rate=".$rate." order by price " ;
					 
				}
				$goods_list_num = $GLOBALS['db']->getRow($sql);
				 
				 
				if ($shop_price_rate>$goods_list_num['price']&&$goods_list_num['price']!=0&&$pan_s>0) {

					$shop_price_rate1 =$goods_list_num['price'];
				}
				 
				if($dl_pd==1&&$dl_goods==1)
				{
					$goods[$idx]['shop_price']   = 'HKD $ '.$shop_price_rate;
					if($pan_s>0)
					{
						$goods[$idx]['shop_price_mes']   = '滿'.$goods_list_num['num'].'件';
						$goods[$idx]['shop_price_mes_price'] = 'HKD $'.$shop_price_rate1;
					}
					//
				}else
				{
					$goods[$idx]['shop_price']   = price_format1($shop_price_rate,true,$rate);
					if($pan_s>0)
					{
						//$goods[$idx]['shop_price_mes']   = '滿'.$goods_list_num['num'].'件，立刻優惠至'.price_format1($shop_price_rate,true,$rate).'件';
						$goods[$idx]['shop_price_mes']   = '滿'.$goods_list_num['num'].'件';
						$goods[$idx]['shop_price_mes_price'] = price_format1($shop_price_rate1,true,$rate);
					}
					//$goods[$idx]['shop_price_mes']   = '滿'.$goods_list_num.'件，立刻優惠至'.price_format1($shop_price_rate,true,$rate).'件';
				}
			}


			if($pan_s>0)
			{
				$p_type = '';
			}else
			{
				$p_type = get_promotion_info($row['goods_id']);
				 
			}
			if(!empty($p_type)){
				if($p_type[0]['act_type']==0)
				{
					if(isset($p_type[1]))
					{
						$p_type[0] = $p_type[1];
					}
					 
				}
				$zk_price = 0;
				if($p_type[0]['act_type']!=0)
				{
					$xlh = unserialize($p_type[0]['buy']);
					$xlh_key = count($xlh);

					foreach ($xlh as $key=>$v)
					{
						if($p_type[0]['act_type']==4)
						{
							$zk_price = $shop_price_rate*$v/10;

						}
						if($p_type[0]['act_type']==2)
						{

							$zk_price = $shop_price_rate*$v/100;
						}

						if(isset($v['buy'])&&$v['buy']>0&&isset($v[$rate])&&$v[$rate]>0)
						{
							$zk_price = $v[$rate]/$v['buy'];


						}
						if($p_type[0]['act_type']==3)
						{
							$zk_price= ($shop_price_rate * ($key-$v)) / ($key );
							 
						}
						if($p_type[0]['act_type']==1)
						{
							$zk_price= $shop_price_rate;
						
						}
					}
					if($dl_pd==1&&$dl_goods==1)
					{
						//$goods[$idx]['promotion_type']['act_name'] = $p_type[0]['act_name']; //参加的活动
						if($zk_price>0)
						{
							$goods[$idx]['promotion_type']['act_price'] ='HKD $ '.$zk_price;
						}
					}else
					{
						$goods[$idx]['promotion_type']['act_name'] = $p_type[0]['act_name']; //参加的活动
						if($zk_price>0)
						{
							$goods[$idx]['promotion_type']['act_price'] =price_format1($zk_price,true,$rate);
						}

					}
				}
				else
				{
					$goods[$idx]['promotion_type'] = $p_type[0]; //参加的活动
				}

			}else{
				$goods[$idx]['promotion_type']='';
			}

		}else
		{
			$goods[$idx]['shop_price']   = price_format1($row['shop_price'],true,$rate);
		}
		$goods[$idx]['thumb']        = get_image_path($row['goods_id'], $row['goods_thumb'], true);
		$goods[$idx]['url']          = build_uri('goods', array('gid' => $row['goods_id']), $row['goods_name']);

	}
		$goods['goods_list'] = $goods;
		$goods_list1 = array();
		$goods_list2 = array();
		$ts = count($goods);
		$z=1;
		foreach($goods as $k=>$v)
			{
				if($z%2==0)
				{
					$goods_list2[$k] =$v;
				}else
				{
					$goods_list1[$k] =$v;  
				}
				$z++;
			}
			
			if($ts==9&&($l%2<>0))
			{
			
				$goods['goods_list1'] = $goods_list2;
				$goods['goods_list2'] = $goods_list1;
					
			}else
			{
					
				$goods['goods_list1'] = $goods_list1;
				$goods['goods_list2'] = $goods_list2;
			}
			

	return $goods;
}
$fp = @fopen("data/pdf/window_log.txt", "a+");

$data = date("Y-m-d H:i:s",time());
fwrite($fp , $data. " top排行定时更新！");fclose($fp);
echo '更新完毕！';
