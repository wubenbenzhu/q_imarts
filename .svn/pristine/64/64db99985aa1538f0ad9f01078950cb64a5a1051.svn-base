<?php

/**
 * ECSHOP 管理中心优惠活动管理
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: liubo $
 * $Id: favourable.php 17217 2011-01-19 06:29:08Z liubo $
 */

define('IN_ECS', true);
require(dirname(__FILE__) . '/includes/init.php');
require(ROOT_PATH . 'includes/lib_goods.php');
include_once(ROOT_PATH . 'includes/cls_image.php');
$image = new cls_image($_CFG['bgcolor']);
$exc = new exchange($ecs->table('favourable_activity'), $db, 'act_id', 'act_name');

/*------------------------------------------------------ */
//-- 活动列表页
/*------------------------------------------------------ */

if ($_REQUEST['act'] == 'list')
{
    admin_priv('favourable');

    /* 模板赋值 */
    $smarty->assign('full_page',   1);
    $smarty->assign('ur_here',     $_LANG['favourable_list']);
    $smarty->assign('action_link', array('href' => 'favourable.php?act=add', 'text' => $_LANG['add_favourable']));
    $areaname_online = area_exchange_rate_list();
    $smarty->assign('areaname_online',$areaname_online);
    $list = favourable_list();

    $smarty->assign('favourable_list', $list['item']);
    $smarty->assign('filter',          $list['filter']);
    $smarty->assign('record_count',    $list['record_count']);
    $smarty->assign('page_count',      $list['page_count']);

    $sort_flag  = sort_flag($list['filter']);
    $smarty->assign($sort_flag['tag'], $sort_flag['img']);

    /* 显示商品列表页面 */
    assign_query_info();
    $smarty->display('favourable_list.htm');
}

/*------------------------------------------------------ */
//-- 分页、排序、查询
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'time_online')
{
	check_authz_json('goods_manage');

	$goods_id       = intval($_POST['id']);
	$is_hot         = intval($_POST['val']);
if ($exc->edit("time_online = '$is_hot'" , $goods_id))
    {
        clear_cache_files();
        make_json_result($is_hot);
    }
	
}
elseif ($_REQUEST['act'] == 'query')
{
    $list = favourable_list();
    $areaname_online = area_exchange_rate_list();
    $smarty->assign('areaname_online',$areaname_online);
    $smarty->assign('favourable_list', $list['item']);
    $smarty->assign('filter',          $list['filter']);
    $smarty->assign('record_count',    $list['record_count']);
    $smarty->assign('page_count',      $list['page_count']);

    $sort_flag  = sort_flag($list['filter']);
    $smarty->assign($sort_flag['tag'], $sort_flag['img']);

    make_json_result($smarty->fetch('favourable_list.htm'), '',
        array('filter' => $list['filter'], 'page_count' => $list['page_count']));
}

/*------------------------------------------------------ */
//-- 删除
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'remove')
{
    check_authz_json('favourable');

    $id = intval($_GET['id']);
    $favourable = favourable_info($id);
    if (empty($favourable))
    {
        make_json_error($_LANG['favourable_not_exist']);
    }
    $name = $favourable['act_name'];
	//删除图片先
    if(isset($favourable['favourable_logo']))
    {
    	@unlink(ROOT_PATH . DATA_DIR . '/actlogo/' .$favourable['favourable_logo']);//删除图片
    }
    if(isset($favourable['favourable_banner']))
    {
    	@unlink(ROOT_PATH . DATA_DIR . '/actlogo/' .$favourable['favourable_banner']);//删除图片
    }
    if(isset($favourable['xiaoguo_image']))
    {
    	@unlink(ROOT_PATH . DATA_DIR . '/actlogo/' .$favourable['xiaoguo_image']);//删除图片
    }
    $exc->drop($id);

    //删除价格表数据

    $sql = 'DELETE FROM ' . $ecs->table('price_area') . " WHERE price_type='favourable_price' and hd_id = '$id'";

    $db->query($sql);

    /* 记日志 */
    admin_log($name, 'remove', 'favourable');

    /* 清除缓存 */
    clear_cache_files();

    $url = 'favourable.php?act=query&' . str_replace('act=remove', '', $_SERVER['QUERY_STRING']);

    ecs_header("Location: $url\n");
    exit;
}

/*------------------------------------------------------ */
//-- 批量操作
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'batch')
{
    /* 取得要操作的记录编号 */
    if (empty($_POST['checkboxes']))
    {
        sys_msg($_LANG['no_record_selected']);
    }
    else
    {
        /* 检查权限 */
        admin_priv('favourable');

        $ids = $_POST['checkboxes'];

        if (isset($_POST['drop']))
        {
            if($_POST['type']=='drop'){
                /* 删除记录 */
                $sql = "DELETE FROM " . $ecs->table('favourable_activity') .
                    " WHERE act_id " . db_create_in($ids);
                $db->query($sql);

                $sql = 'DELETE FROM ' . $ecs->table('price_area') . " WHERE price_type='favourable_price' and hd_id ".db_create_in($ids);

                $db->query($sql);

                /* 记日志 */
                admin_log('', 'batch_remove', 'favourable');

                /* 清除缓存 */
                clear_cache_files();

                $links[] = array('text' => $_LANG['back_favourable_list'], 'href' => 'favourable.php?act=list&' . list_link_postfix());
                sys_msg($_LANG['batch_drop_ok'],0,$links);
            }
            elseif($_POST['type']=='edit'){
                //修改
                $sql="update ".$ecs->table('favourable_activity')." set ";
                if($_POST['start_date']){
                    $start_date=local_strtotime($_POST['start_date']);
                    $sql.="start_time =".$start_date.",";
                }
                $sql.="end_time =".local_strtotime($_POST['end_date'])." where act_id ".db_create_in($ids);

                $db->query($sql);


                /* 清除缓存 */
                clear_cache_files();

                $links[] = array('text' => $_LANG['back_favourable_list'], 'href' => 'favourable.php?act=list&' . list_link_postfix());
                sys_msg($_LANG['batch_drop_ok'],0,$links);

            }
        }
    }
}

/*------------------------------------------------------ */
//-- 修改排序
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_sort_order')
{
    check_authz_json('favourable');

    $id  = intval($_POST['id']);
    $val = intval($_POST['val']);

    $sql = "UPDATE " . $ecs->table('favourable_activity') .
            " SET sort_order = '$val'" .
            " WHERE act_id = '$id' LIMIT 1";
    $db->query($sql);

    make_json_result($val);
}
/*------------------------------------------------------ */
//-- 修改排序
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_sort_order_index')
{
	check_authz_json('favourable');

	$id  = intval($_POST['id']);
	$val = intval($_POST['val']);

	$sql = "UPDATE " . $ecs->table('favourable_activity') .
	" SET sort_order_index = '$val'" .
	" WHERE act_id = '$id' LIMIT 1";
	$db->query($sql);

	make_json_result($val);
}

/*------------------------------------------------------ */
//-- 各店鋪價格設置
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_price')
{
	/* 检查权限 */
	admin_priv('favourable');
	$id = intval($_GET['id']);
	$area_rate_id = empty($_REQUEST['area_exchange'])? 0 : intval($_REQUEST['area_exchange']);
	if(isset($_REQUEST['radio_area'])) //判断单选店铺或地区
	{
		$favourable_price = price_area_list(" WHERE price_type='favourable_price' AND areaid='".$_REQUEST['radio_area']."' AND areaid_rate='$area_rate_id' AND hd_id='".$id."'");
		if($_REQUEST['radio_area'] ==0)
		{
			$smarty->assign('dqarea','checked="checked"');
		}else
		{
			$smarty->assign('areadx',$_REQUEST['radio_area']);
		}
	}
	
	$favourable = favourable_info($id);
	if (empty($favourable))
	{
		sys_msg($_LANG['favourable_not_exist']);
	}
	
	if($area_rate_id > 0) //选择地区或店铺默认价格
	{

		if(isset($favourable_price['id']))
		{
			$favourable['min_amount'] = $favourable_price['min_amount'];
			$favourable['max_amount'] = $favourable_price['max_amount'];
			$favourable['act_type_ext'] = $favourable_price['price'];
            $favourable['act_logo'] = $favourable_price['price_thumb'];
            $favourable['price_img_id'] = $favourable_price['id'];
		}else
		{
			
			$favourable['min_amount'] = price_format_huo($favourable['min_amount'], $area_rate_id);
			$favourable['max_amount'] = price_format_huo($favourable['max_amount'], $area_rate_id);
			if($favourable['act_type'] == 1)
			{
				$favourable['act_type_ext'] = price_format_huo($favourable['act_type_ext'], $area_rate_id);
			}
			
			if(isset($favourable['gift']))
			{
				foreach ($favourable['gift'] as $k=>$v)
				{
						
					$favourable['gift'][$k]['price'] = price_format_huo($v['price'], $area_rate_id);
				}
			}
		}
	}
	$smarty->assign('favourable', $favourable);

	/* 取得用户等级 */
	$user_rank_list = array();
	$user_rank_list[] = array(
			'rank_id'   => 0,
			'rank_name' => $_LANG['not_user'],
			'checked'   => strpos(',' . $favourable['user_rank'] . ',', ',0,') !== false
	);
	$sql = "SELECT rank_id, rank_name FROM " . $ecs->table('user_rank');
	$res = $db->query($sql);
	while ($row = $db->fetchRow($res))
	{
		$row['checked'] = strpos(',' . $favourable['user_rank'] . ',', ',' . $row['rank_id']. ',') !== false;
		$user_rank_list[] = $row;
	}
	$smarty->assign('user_rank_list', $user_rank_list);

	/* 取得优惠范围 */
	$act_range_ext = array();
	if ($favourable['act_range'] != FAR_ALL && !empty($favourable['act_range_ext']))
	{
		if ($favourable['act_range'] == FAR_CATEGORY)
		{
			$sql = "SELECT cat_id AS id, cat_name AS name FROM " . $ecs->table('category') .
			" WHERE cat_id " . db_create_in($favourable['act_range_ext']);
		}
		elseif ($favourable['act_range'] == FAR_BRAND)
		{
			$sql = "SELECT brand_id AS id, brand_name AS name FROM " . $ecs->table('brand') .
			" WHERE brand_id " . db_create_in($favourable['act_range_ext']);
		}
		else
		{
			$sql = "SELECT goods_id AS id, goods_name AS name FROM " . $ecs->table('goods') .
			" WHERE goods_id " . db_create_in($favourable['act_range_ext']);
		}
		$act_range_ext = $db->getAll($sql);
	}
	$smarty->assign('act_range_ext', $act_range_ext);

	/* 赋值时间控件的语言 */
	$smarty->assign('cfg_lang', $_CFG['lang']);


	$href = 'favourable.php?act=list';


	/*地区列表*/
	$area_exchange_rate = area_exchange_rate_list();
	foreach ($area_exchange_rate as $k=>$v)
	{
		$area_exchange_rate[$k]['area_list'] = areaname_list(" WHERE AreaExchangeRateId='".$v['area_exchange_rate_id']."'");
		if($area_rate_id == $v['area_exchange_rate_id'])
		{
			
			$area_exchange_rate[$k]['on_check'] = 1;
		}else
		{
			$area_exchange_rate[$k]['on_check'] = 0;
		}
	}

	$smarty->assign('area_exchange_rate',$area_exchange_rate);

	if($area_rate_id>0){
		$a_list=areaname_list(" where AreaExchangeRateId ='".$area_rate_id."'");
		$smarty->assign('area_list',    $a_list);
	}

	/*貨幣號*/
	if($area_rate_id > 0){
		$sql="select symbol_left from ".$ecs->table('currencies')." where default_currency = 1 and area_exchange_rate_id = ".$area_rate_id;
		$symbol= $db->getOne($sql);
	}else{
		$sql="select symbol_left from ".$ecs->table('currencies')." where default_currency = 1 and area_exchange_rate_id = 0";
		$symbol= $db->getOne($sql);
	}
	if($area_rate_id > 0){
		$favourable_price=favourable_price($id,$area_rate_id);
	}else{
		$favourable_price=favourable_price($id);
	}
	$smarty->assign('favourable_price', $favourable_price);
	$smarty->assign('price_code', $symbol);
	$smarty->assign('action_link', array('href' => $href, 'text' => $_LANG['favourable_list']));
	assign_query_info();
	$smarty->display('favourable_info_price.htm');
}

/*------------------------------------------------------ */
//-- 處理添加商品價格
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'insert_price'){
	$price_code = $_REQUEST['price_code'];
	$area_exchange = empty($_POST['area_exchange']) ? 0 : intval($_POST['area_exchange']);
	$areaid = empty($_POST['areaid']) ? array() : $_POST['areaid'];
    $act_id = empty($_POST['id']) ? 0 : intval($_POST['id']);
	$min_amount = empty($_POST['min_amount']) ? 0 : intval($_POST['min_amount']);
	$max_amount = empty($_POST['max_amount']) ? 0 : intval($_POST['max_amount']);
	$act_type_ext = empty($_POST['act_type_ext']) ? 0 :intval($_POST['act_type_ext']);
	
	$gift = array();
	/* 取得赠品 */
	if(!empty($_POST['gift_id_h']))
	{
		
		foreach ($_POST['gift_id_h'] as $key => $id)
		{
			$gift[] = array('id' => $id, 'name' => $_POST['gift_name'][$key], 'price' => $_POST['gift_price'][$key]);
		}
	}
    /*处理图片*/
    $img_name = basename($image->upload_image($_FILES['favourable_logo'],'actlogo'));

	/*入库*/
    foreach($areaid as $v){
		$where=' and hd_id ='.$act_id;
		if(is_price(0, 'favourable_price', $v, $area_exchange, $where)){
			$id = is_price(0, 'favourable_price', $v, $area_exchange,$where);
			$price_date=array(
					'price' => $act_type_ext,
                    'min_amount' => $min_amount,
                    'max_amount' => $max_amount,
                    'gift' => serialize($gift)
                  
			);
			if($img_name)
			{
				$price_date['price_thumb'] = $img_name;
				if(isset($_POST['price_thumb_img']))
				{
					@unlink(ROOT_PATH . DATA_DIR . '/actlogo/' .$_POST['price_thumb_img']);//删除图片
				}
			}elseif(isset($_POST['price_thumb_img']))
			{
				$price_date['price_thumb'] = $_POST['price_thumb_img'];
			}
			update_price_area($id,$price_date);
		}
		else{
			$price_list=array(
					'goods_id' => 0,
					'product_sn' => 0,
					'num' => 0,
					'price' => $act_type_ext,
					'price_type' => 'favourable_price',
					'areaid' => $v,
					'areaid_rate' => $area_exchange,
					'price_code' => $price_code,
					'min_amount' => $min_amount,
					'max_amount' => $max_amount,
                    'gift' =>serialize($gift),
					'hd_id' => $act_id,
                    'price_thumb' => $img_name
			);
			$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
		}
	}

    $link[] = array('href' => 'favourable.php?act=edit_price&id='.$act_id.'&area_exchange='.$area_exchange.'&radio_area=0', 'text' => "繼續添加");
    $link[] = array('href' => 'favourable.php?act=list', 'text' => "活動列表");

    sys_msg("價格設置成功", 0, $link);
	
}

/*------------------------------------------------------ */
//-- 删除图片
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'drop_thumb')
{
    /* 权限判断 */
    admin_priv('cat_manage');
    $price_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

    /* 取得logo名称 */
    $sql = "SELECT price_thumb FROM " .$ecs->table('price_area'). " WHERE id = '$price_id'";
    $thumb_name = $db->getOne($sql);

    $sql = "SELECT hd_id,areaid_rate,areaid FROM " .$ecs->table('price_area'). " WHERE id = '$price_id'";
    $act_id = $db->getRow($sql);

    if (!empty($thumb_name))
    {
        @unlink(ROOT_PATH . DATA_DIR . '/actlogo/' .$thumb_name);
        $sql = "UPDATE " .$ecs->table('price_area'). " SET price_thumb = '' WHERE id = '$price_id'";
        $db->query($sql);
    }
    $link= array(
        array('text' => '返回', 'href' => 'favourable.php?act=edit_price&id='.$act_id['hd_id'].
        '&area_exchange='.$act_id['areaid_rate'].'&radio_area='.$act_id['areaid']),
        array('text' =>'活動列表', 'href' => 'favourable.php?act=list'));
    sys_msg('刪除活動廣告圖成功', 0, $link);
}

/*------------------------------------------------------ */
//-- 檢查價格表是否有數據
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'check_price')
{
    check_authz_json('goods_manage');

    $act_id = intval($_REQUEST['act_id']);
    $check = $_REQUEST['check'];
    $list = explode('|',$check);

    $res = array();
    foreach($list as $v){
        if($v){
            $sql="select count(*) from ".$ecs->table('price_area')." where hd_id = ".$act_id." and areaid =".$v;
            if($db->getOne($sql)){
                $res[] =$v;
            }
        }
    }

    if(empty($res)){
        $result['check'] = true;
    }else{
        $areaname ="";
        foreach($res as $va){
            $areaname .= $db->getOne('select areaname from '.$ecs->table('area').' where areaid = '.$va).",";
        }
        $result['areaname'] = $areaname;
        $result['check'] = false;
    }
    make_json_result($result);
}
/*------------------------------------------------------ */
//-- 添加、编辑
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'add' || $_REQUEST['act'] == 'edit'|| $_REQUEST['act'] == 'edit_copy')
{
	
    /* 检查权限 */
    admin_priv('favourable');

    /* 是否添加 */
    $is_add = $_REQUEST['act'] == 'add';
    $edit_copy = $_REQUEST['act'];
    if($edit_copy=='edit_copy')
    {
    	$is_add = 'add';
    	$smarty->assign('edit_copy', 1);
    }
    $smarty->assign('form_action', $is_add ? 'insert' : 'update');
    
    
    /* 初始化、取得优惠活动信息 */
    if ($is_add)
    {
    	if($edit_copy=='edit_copy')
    	{

    		if (empty($_GET['id']))
    		{
    			sys_msg('invalid param');
    		}
    		$id = intval($_GET['id']);
    		$favourable = favourable_info($id);
    		$attr_list = get_attr_search_list();
    		$favourable['act_id']=0;
    		$favourable['act_name']='複製'.$favourable['act_name'];
    		$favourable['act_type']      = FAT_GOODS;
    		$favourable['act_type_ext']  = 0;
    		$favourable['buy']  = 0;
    		$favourable['song']  = 0;
    		$favourable['buys']  = 0;
    		$favourable['buyss']  = 0;
    		$favourable['buys_dj']=0;
    		$favourable['gift']          = array();
    		$filter_attr_list = array();
    		$favourable['mop'] = 1;
			$favourable['hk'] = 1;
    		if ($favourable['filter_attr'])
    		{
    			 
    			$filter_attr = explode(",", $favourable['filter_attr']);  //把多个筛选属性放到数组中
    		
    			foreach ($filter_attr AS $k => $v)
    			{
    				$attr_cat_id = $db->getOne("SELECT cat_id FROM " . $ecs->table('attribute') . " WHERE attr_id = '" . intval($v) . "'");
    				$filter_attr_list[$k]['goods_type_list'] = goods_type_list($attr_cat_id);  //取得每个属性的商品类型
    				$filter_attr_list[$k]['filter_attr'] = $v;
    				$attr_option = array();
    		
    				foreach ($attr_list[$attr_cat_id] as $val)
    				{
    					$attr_option[key($val)] = current ($val);
    				}
    		
    				$filter_attr_list[$k]['option'] = $attr_option;
    			}
    		
    			$smarty->assign('filter_attr_list', $filter_attr_list);
    		}
    		else
    		{
    			$attr_cat_id = 0;
    		}
    		
    		/* 模板赋值 */
    		$smarty->assign('attr_list',        $attr_list); // 取得商品属性
    		$smarty->assign('attr_cat_id',      $attr_cat_id);
    		$smarty->assign('goods_type_list',  goods_type_list(0)); // 取得商品类型
    		/*if(!empty($favourable['buyss']))
    		{
    			$yrate = '';
    			foreach ($favourable['buyss'] as $key=>$value)
    			{
    				$song_bf = array();
    				$z = 0;
    				 
    				foreach ($value['song'] as $k=>$v)
    				{
    					$sql = " SELECT area_name FROM ".$ecs->table('area_exchange_rate')." WHERE area_exchange_rate_id=".$k;
    					$yrate = $yrate.$k.',';
    					$song_bf[$z]['area_name'] = $db->getOne($sql);
    					 
    					$song_bf[$z]['rate_id'] = $k;
    					$song_bf[$z]['song'] = $v;
    					$z = $z+1;
    				}
    				$yrate =$yrate.'0';
    				$sql = "SELECT * from ".$ecs->table('area_exchange_rate')." where area_exchange_rate_id not in(".$yrate.") ";
    				$ratelou = $db->getAll($sql);
    				foreach ($ratelou as $kl=>$vl)
    				{
    					$song_bf[$z]['area_name'] = $vl['area_name'];
    		
    					$song_bf[$z]['rate_id'] = $vl['area_exchange_rate_id'];
    					$song_bf[$z]['song'] = 0;
    					$z = $z+1;
    				}
    		
    				$favourable['buyss'][$key]['song'] = $song_bf;
    			}
    		}
    		if($favourable['act_type'] == 3 || $favourable['act_type']==4){
    			if($favourable['act_range'] == 1 || $favourable['act_range'] == 2){
    				$favourable['act_range_ext'] = $favourable['act_range_ext_t'];
    			}
    		}
    		if($favourable['act_range'] !=3)
    		{
    			$favourable['act_range_ext'] = $favourable['act_range_ext_t'];
    		}
    		if($favourable['act_type']== 3)
    		{
    			$sql = "SELECT * from ".$ecs->table('area_exchange_rate');
    			$rate = $db->getAll($sql);
    			$favourable['buys'] = 0;
    			$favourable['buyss'] = 0;
    			$favourable['buys_dj'] = 0;
    			 
    		}elseif ($favourable['act_type'] == 4||$favourable['act_type'] == 1||$favourable['act_type'] == 2)
    		{
    			$sql = "SELECT * from ".$ecs->table('area_exchange_rate');
    			$rate = $db->getAll($sql);
    			$favourable['buy'] = 0;
    			$favourable['buyss'] = 0;
    			$favourable['buys_dj'] = 0;
    			 
    		}elseif($favourable['act_type']== 5)
    		{
    			$favourable['buy'] = 0;
    			$favourable['buys'] = 0;
    			$favourable['buys_dj'] = 0;
    		}elseif ($favourable['act_type'] == 6)
    		{
    			$sql = "SELECT * from ".$ecs->table('area_exchange_rate');
    			$rate = $db->getAll($sql);
    			$favourable['buy'] = 0;
    			$favourable['buys'] = 0;
    			$favourable['buyss'] = 0;
    			 
    		}else
    		{
    			$favourable['buy'] = 0;
    			$favourable['buys'] = 0;
    			$favourable['buyss'] = 0;
    			$favourable['buys_dj'] = 0;
    		}
    		if (empty($favourable))
    		{
    			sys_msg($_LANG['favourable_not_exist']);
    		}*/
    		
    	}else 
    	{
	    	$attr_list = get_attr_search_list();
	    	$smarty->assign('attr_list',        $attr_list); // 取得商品属性
	    	$smarty->assign('goods_type_list',  goods_type_search_list(0)); // 取得商品类型
	    	$sql = "SELECT * from ".$ecs->table('area_exchange_rate');
	    	$rate = $db->getAll($sql);
	        $favourable = array(
	            'act_id'        => 0,
	            'act_name'      => '',
	            'start_time'    => date('Y-m-d', time() + 86400),
	            'end_time'      => date('Y-m-d', time() + 4 * 86400),
	            'user_rank'     => '',
	            'act_range'     => FAR_ALL,
	            'act_range_ext' => '',
	            'min_amount'    => 0,
	            'max_amount'    => 0,
	            'act_type'      => FAT_GOODS,
	            'act_type_ext'  => 0,
	        	'buy'  => 0,
	        	'song'  => 0,
	        	'buys'  => 0,
	        	'buyss'  => 0,
	        	'buys_dj'=>0,
	            'gift'          => array(),
				'mop'=>1,
				'hk'=>1
	        );
    	}
    }
    else
    {
        if (empty($_GET['id']))
        {
            sys_msg('invalid param');
        }
        $id = intval($_GET['id']);
        $favourable = favourable_info($id);
		//var_dump($favourable );die;
		$area_onlinex = explode(',',$favourable['area_onlinex']);
		$favourable['mop'] = 0;
		$favourable['hk'] = 0;
		foreach($area_onlinex as $key=>$value)
		{
			if($value==1)
			{
				$favourable['mop'] = 1;
			}
			if($value==4)
			{
				$favourable['hk'] = 1;
			}
		}
		
        $attr_list = get_attr_search_list();
        
        $filter_attr_list = array();
        
        if ($favourable['filter_attr'])
        {
        	
        	$filter_attr = explode(",", $favourable['filter_attr']);  //把多个筛选属性放到数组中
        
        	foreach ($filter_attr AS $k => $v)
        	{
        		$attr_cat_id = $db->getOne("SELECT cat_id FROM " . $ecs->table('attribute') . " WHERE attr_id = '" . intval($v) . "'");
        		$filter_attr_list[$k]['goods_type_list'] = goods_type_list($attr_cat_id);  //取得每个属性的商品类型
        		$filter_attr_list[$k]['filter_attr'] = $v;
        		$attr_option = array();
        
        		foreach ($attr_list[$attr_cat_id] as $val)
        		{
        			$attr_option[key($val)] = current ($val);
        		}
        
        		$filter_attr_list[$k]['option'] = $attr_option;
        	}
        
        	$smarty->assign('filter_attr_list', $filter_attr_list);
        }
        else
        {
        	$attr_cat_id = 0;
        }
        
        /* 模板赋值 */
        $smarty->assign('attr_list',        $attr_list); // 取得商品属性
        $smarty->assign('attr_cat_id',      $attr_cat_id);
        $smarty->assign('goods_type_list',  goods_type_list(0)); // 取得商品类型
        if(!empty($favourable['buyss']))
        {
        	$yrate = '';
        	foreach ($favourable['buyss'] as $key=>$value)
        	{
        		$song_bf = array();
        		$z = 0;
        	
        		foreach ($value['song'] as $k=>$v)
        		{
        			$sql = " SELECT area_name FROM ".$ecs->table('area_exchange_rate')." WHERE area_exchange_rate_id=".$k;
        			$yrate = $yrate.$k.',';
        			$song_bf[$z]['area_name'] = $db->getOne($sql);
        			
        			$song_bf[$z]['rate_id'] = $k;
        			$song_bf[$z]['song'] = $v;
        			$z = $z+1;
        		}
        		$yrate =$yrate.'0';
        		$sql = "SELECT * from ".$ecs->table('area_exchange_rate')." where area_exchange_rate_id not in(".$yrate.") ";
        		$ratelou = $db->getAll($sql);
        		foreach ($ratelou as $kl=>$vl)
        		{
        			$song_bf[$z]['area_name'] = $vl['area_name'];
        			 
        			$song_bf[$z]['rate_id'] = $vl['area_exchange_rate_id'];
        			$song_bf[$z]['song'] = 0;
        			$z = $z+1;
        		}
        		
        		$favourable['buyss'][$key]['song'] = $song_bf;
        	}
        }
		if($favourable['act_type'] == 3 || $favourable['act_type']==4|| $favourable['act_type']==8){
			if($favourable['act_range'] == 1 || $favourable['act_range'] == 2){
				$favourable['act_range_ext'] = $favourable['act_range_ext_t'];
			}
		}
		if($favourable['act_range'] !=3)
		{
			$favourable['act_range_ext'] = $favourable['act_range_ext_t'];
		}
       	if($favourable['act_type']== 3)
       	{
       		$sql = "SELECT * from ".$ecs->table('area_exchange_rate');
       		$rate = $db->getAll($sql);
       		$favourable['buys'] = 0;
       		$favourable['buyss'] = 0;
       		$favourable['buys_dj'] = 0;
       		
       	}elseif ($favourable['act_type'] == 8||$favourable['act_type'] == 4||$favourable['act_type'] == 1||$favourable['act_type'] == 2)
       	{
       		$sql = "SELECT * from ".$ecs->table('area_exchange_rate');
       		$rate = $db->getAll($sql);
       		$favourable['buy'] = 0;
       		$favourable['buyss'] = 0;
       		$favourable['buys_dj'] = 0;
       		
       	}elseif($favourable['act_type']== 5)
       	{
       		$favourable['buy'] = 0;
       		$favourable['buys'] = 0;
       		$favourable['buys_dj'] = 0;
       	}elseif ($favourable['act_type'] == 6)
       	{
       		$sql = "SELECT * from ".$ecs->table('area_exchange_rate');
       		$rate = $db->getAll($sql);
       		$favourable['buy'] = 0;
       		$favourable['buys'] = 0;
       		$favourable['buyss'] = 0;
       		
       	}else 
       	{
       		$favourable['buy'] = 0;
       		$favourable['buys'] = 0;
       		$favourable['buyss'] = 0;
       		$favourable['buys_dj'] = 0;
       	}
        if (empty($favourable))
        {
            sys_msg($_LANG['favourable_not_exist']);
        }
    }
	
   if(isset($rate))
    $smarty->assign('rate', $rate);
    $smarty->assign('favourable', $favourable);
  

    /* 取得用户等级 */
    $user_rank_list = array();
    $user_rank_list[] = array(
        'rank_id'   => 0,
        'rank_name' => $_LANG['not_user'],
        'checked'   => strpos(',' . $favourable['user_rank'] . ',', ',0,') !== false
    );
    $sql = "SELECT rank_id, rank_name FROM " . $ecs->table('user_rank');
    $res = $db->query($sql);
    while ($row = $db->fetchRow($res))
    {
        $row['checked'] = strpos(',' . $favourable['user_rank'] . ',', ',' . $row['rank_id']. ',') !== false;
        $user_rank_list[] = $row;
    }
    $smarty->assign('user_rank_list', $user_rank_list);

    /* 取得优惠范围 */
    $act_range_ext = array();
    if ($favourable['act_range'] != FAR_ALL && !empty($favourable['act_range_ext']))
    {
        if ($favourable['act_range'] == FAR_CATEGORY)
        {
            $sql = "SELECT cat_id AS id, cat_name AS name FROM " . $ecs->table('category') .
                " WHERE cat_id " . db_create_in($favourable['act_range_ext']);
        }
        elseif ($favourable['act_range'] == FAR_BRAND)
        {
            $sql = "SELECT brand_id AS id, brand_name AS name FROM " . $ecs->table('brand') .
                " WHERE brand_id " . db_create_in($favourable['act_range_ext']);
        }
        else
        {
            $sql = "SELECT goods_id AS id, goods_name AS name,goods_sn  FROM " . $ecs->table('goods') .
                " WHERE goods_id " . db_create_in($favourable['act_range_ext']).' ORDER BY FIELD(goods_id,'.$favourable['act_range_ext'].')';
           
        }
        
        $act_range_ext = $db->getAll($sql);
    }
	if(isset($favourable['act_range_ext_order_by']))
    $act_range_ext_order_by = explode(",", $favourable['act_range_ext_order_by']);
    
    foreach ($act_range_ext as $key=>$value)
    {
    	$act_range_ext[$key]['act_range_ext_order_by'] = $act_range_ext_order_by[$key];
    }
    $smarty->assign('act_range_ext', $act_range_ext);

    /* 赋值时间控件的语言 */
    $smarty->assign('cfg_lang', $_CFG['lang']);

    /* 显示模板 */
    if ($is_add)
    {
        $smarty->assign('ur_here', $_LANG['add_favourable']);
    }
    else
    {
        $smarty->assign('ur_here', $_LANG['edit_favourable']);
    }
    $href = 'favourable.php?act=list';
    if (!$is_add)
    {
        $href .= '&' . list_link_postfix();
    }

    $a_list=$db->getAll("select * from ".$ecs->table('area_exchange_rate'));
    if(!empty($_GET['id'])){
        $sql="select areaid from ".$ecs->table('favourable_activity')." where act_id =".$_GET['id'];
        $area=$db->getOne($sql);
        $area_li=explode(",",$area);
        foreach($a_list as $k=> $v){
            foreach($area_li as $va){
                if($va==$v['area_exchange_rate_id']){
                    $a_list[$k]['is_checkbox']=1;
                }
            }
        }
    }

    $string_jiage = '';
    foreach ($a_list as $key=>$value)
    {

    	$string_jiage = $string_jiage.$value['area_name'].'<input name="'.$value['area_exchange_rate_id'].'gift_price2[]"  value="0" size="10" style="text-align:right" />';
    }
    
    $smarty->assign('string_jiage',    $string_jiage);
 
    $smarty->assign('area_list',    $a_list);


    $smarty->assign('action_link', array('href' => $href, 'text' => $_LANG['favourable_list']));
    assign_query_info();
    $smarty->display('favourable_info.htm');
}

/*------------------------------------------------------ */
//-- 添加、编辑后提交
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'insert' || $_REQUEST['act'] == 'update')
{
    /* 检查权限 */
    admin_priv('favourable');

    /* 是否添加 */
    $is_add = $_REQUEST['act'] == 'insert';

    /* 检查名称是否重复 */
    $act_name = sub_str($_POST['act_name'], 255, false);
    if (!$exc->is_only('act_name', $act_name, intval($_POST['id'])))
    {
        sys_msg($_LANG['act_name_exists']);
    }

    /* 检查享受优惠的会员等级 */
    if (!isset($_POST['user_rank']))
    {
        sys_msg($_LANG['pls_set_user_rank']);
    }

    /* 检查优惠范围扩展信息 */
    if (intval($_POST['act_range']) > 0 && !isset($_POST['act_range_ext']))
    {
        sys_msg($_LANG['pls_set_act_range']);
    }

    /* 检查金额上下限 */
    $min_amount = floatval($_POST['min_amount']) >= 0 ? floatval($_POST['min_amount']) : 0;
    $max_amount = floatval($_POST['max_amount']) >= 0 ? floatval($_POST['max_amount']) : 0;
    if ($max_amount > 0 && $min_amount > $max_amount)
    {
        sys_msg($_LANG['amount_error']);
    }

    /* 取得赠品 */

	
	
	
	
	
    $gift = array();
    //intval($_POST['act_type']) == FAT_GOODS &&
    if ( isset($_POST['gift_id'])&&($_POST['act_type'] == 0||$_POST['act_type'] == 3))
    {
        foreach ($_POST['gift_id'] as $key => $id)
        {
            $gift[] = array('id' => $id, 'name' => $_POST['gift_name'][$key], 'price' => $_POST['gift_price'][$key],'gift_minprice' =>$_POST['gift_minprice'][$key],'gift_num'=>$_POST['gift_num'][$key]);
        }
    }

if ( isset($_POST['gift_id2'])&&$_POST['act_type'] == 7)
    {
        foreach ($_POST['gift_id2'] as $key => $id)
        {
        	$a_list=$db->getAll("select * from ".$ecs->table('area_exchange_rate'));
        	$price_array = array();
        	$product_sn = $db->getOne("select goods_sn from ".$ecs->table('goods')." where goods_id=".$id);
        	foreach ($a_list as $k=>$v)
        	{
        		$price_array[$k]['price']= $_POST[$v['area_exchange_rate_id'].'gift_price2'][$key];
        		$price_array[$k]['area_exchange_rate_id'] = $v['area_exchange_rate_id'];
        		$price_array[$k]['area_name'] = $v['area_name'];
        		$symbol_left = $db->getOne("select symbol_left from ".$ecs->table('currencies') ." WHERE area_exchange_rate_id!=0 and area_exchange_rate_id= ".$v['area_exchange_rate_id']." and default_currency=1");
        		$area_list = $db->getAll("select areaid from ".$ecs->table('area')." where AreaExchangeRateId=".$v['area_exchange_rate_id']);
        		$price_list[]=array(
        				'goods_id' => $id,
        				'product_sn' => $product_sn,
        				'num' => 0,
        				'price' => $_POST[$v['area_exchange_rate_id'].'gift_price2'][$key],
        				'price_type' => 'activity_price',
        				'fen_cheng' => 0,
        				'fencheng_type' => 0,
        				'areaid' => 0,
        				'areaid_rate' => $v['area_exchange_rate_id'],
        				'price_code' => $symbol_left,
        				'achievements' => 0,
        				'achievements_type' => 0,
        				'hd_id' => 0
        		);
        		foreach ($area_list as $kk=>$vv)
        		{
        			$price_list[]=array(
        					'goods_id' => $id,
        					'product_sn' => $product_sn,
        					'num' => 0,
        					'price' => $_POST[$v['area_exchange_rate_id'].'gift_price2'][$key],
        					'price_type' => 'activity_price',
        					'fen_cheng' => 0,
        					'fencheng_type' => 0,
        					'areaid' => $vv['areaid'],
        					'areaid_rate' => $v['area_exchange_rate_id'],
        					'price_code' => $symbol_left,
        					'achievements' => 0,
        					'achievements_type' => 0,
        					'hd_id' => 0
        			);
        		}
        	}
            $gift[] = array('id' => $id, 'name' => $_POST['gift_name2'][$key], 'price' => $price_array);
        }
        //是否考虑把价格往价格表插条记录。
        //先清空以往的商品指定价格
        
        //在插入最新的
    }
    
    $area_list   = !empty($_POST['areaid']) ? implode(",",$_POST['areaid']) : 0;
    $buy = '';
    $song = '';
	$area_onlinex = !empty($_POST['area_onlinex']) ? implode(",",$_POST['area_onlinex']):'';
    
	if($_POST['act_type'] == 3)
	{
		$buy  = $_POST['buy'];
		$song = $_POST['song'];
	}else if($_POST['act_type'] == 4)
	{
		$buy  = $_POST['buys'];
		$song = $_POST['songs'];
	}else if($_POST['act_type'] == 8)
	{
		$buy  = $_POST['buys_djzd'];
		$song = $_POST['songs_djzd'];
	}
	else if($_POST['act_type'] == 6)
	{
		$buy  = $_POST['buys_dj'];
		$song = $_POST['songs_dj'];
	}else if($_POST['act_type']==1)
	{
		$buy  = $_POST['buy_mmj'];
		$song = $_POST['song_mmj'];
	}else if($_POST['act_type']==2)
	{
		$buy  = $_POST['buy_mmzk'];
		$song = $_POST['song_mmzk'];
	}
    $bors = array();
    if($buy !='' && $_POST['act_type'] != 5)
    {
		
    	foreach ($buy as $key=>$value)
    	{
    		
    		foreach ($song as $k=>$v)
    		{
    			if($key == $k&&$value!='')
    			{
    				$bors[$value] = $v;
    				break;
    			}
    		}
    	}
    }
	
    if($_POST['act_type'] == 5)
    {
    	$buy = $_POST['buyss'];
    	$song = $_POST['songss'];
    	$rate = $_POST['rate_id'];
    	$last_rate = $rate[count($rate)-1];
    	$song_list = array();
    	$i = 0;
    	foreach ($rate as $k=>$v)
    	{

			if(!empty($song[$k])){
				$song_list[$i][$v] = $song[$k];
			}else{
				$song_list[$i][$v] = 0;
			}
    		if($v == $last_rate)
    		{
    			$i = $i+1;
    		}
    	}
    	foreach ($buy as $bk=>$bv)
    	{
    		$song_list[$bk]['buy'] = $bv;
    	}
    	$bors = $song_list;
    	
    }
   
   $img_name2 = '';
   $img_name2_webp = '';
    if(!empty($_FILES['xiaoguo_image']['name']))
   {
   	/*处理图片*/
	$img_name2_tt = $_FILES['xiaoguo_image'];
	$img_name2_extension = strtolower(pathinfo($img_name2_tt['name'], PATHINFO_EXTENSION));
	if ($img_name2_extension === 'webp') {
		$img_name2 = basename($image->upload_image($img_name2_tt,'actlogo','','jpg'));
		$img_name2_webp = basename($image->upload_image($img_name2_tt,'actlogo','','webp'));
	}else
	{
		$img_name2_webp = basename($image->upload_image($img_name2_tt,'actlogo','','webp'));
		$img_name2 = basename($image->upload_image($img_name2_tt,'actlogo','','jpg'));
		
	}
   	}
   	if(!empty($_POST['xiaoguo_image_img'])&&$_POST['is_xiaoguo_image'] ==1)
   	{
   		@unlink(ROOT_PATH . DATA_DIR . '/actlogo/' .$_POST['xiaoguo_image_img']);//删除图片
   	}
   else
   {
	    if(isset($img_name2)&&$img_name2!=='')
	   {}else
		   {
	   if(isset($_POST['xiaoguo_image_img']))
	   {
		   $img_name2 = $_POST['xiaoguo_image_img'];
	   }else
	   {
		   $img_name2 = '';
	   }
		   }
   	
   }
   
   if(!empty($_POST['xiaoguo_image_img_webp'])&&$_POST['is_xiaoguo_image'] ==1)
   	{
   		@unlink(ROOT_PATH . DATA_DIR . '/actlogo/' .$_POST['xiaoguo_image_img_webp']);//删除图片
   	}
   else
   {
	   if(isset($img_name2_webp)&&$img_name2_webp!=='')
	   {}else
		   {
	   if(isset($_POST['xiaoguo_image_img_webp']))
	   {
		   $img_name2_webp = $_POST['xiaoguo_image_img_webp'];
	   }else
	   {
		   $img_name2_webp = '';
	   }
		   }
   	
   }
   if(isset($_POST['is_xiaoguo_image'])&&$_POST['is_xiaoguo_image'] ==1)
   {
   	@unlink(ROOT_PATH . DATA_DIR . '/actlogo/' .$_POST['xiaoguo_image_img']);//删除图片
   	$img_name2 = '';
	@unlink(ROOT_PATH . DATA_DIR . '/actlogo/' .$_POST['xiaoguo_image_img_webp']);//删除图片
   	$img_name2_webp = '';
   }
    
    
  $img_name = '';
  $img_name_webp = '';
   if(!empty($_FILES['favourable_logo']['name']))
   {
   	/*处理图片*/
	$img_name_tt = $_FILES['favourable_logo'];
	$favourable_logo_extension = strtolower(pathinfo($img_name_tt['name'], PATHINFO_EXTENSION));
	if ($favourable_logo_extension === 'webp') {
   	$img_name = basename($image->upload_image($img_name_tt,'actlogo','','jpg'));
	$img_name_webp = basename($image->upload_image($img_name_tt,'actlogo','','webp'));
	}else
	{
		$img_name_webp = basename($image->upload_image($img_name_tt,'actlogo','','webp'));
		$img_name = basename($image->upload_image($img_name_tt,'actlogo','','jpg'));
	
	}
	}
	if(!empty($_POST['favourable_logo_img_webp'])&&$_POST['is_favourable_logo_img'] ==1)
    {	
    	@unlink(ROOT_PATH . DATA_DIR . '/actlogo/' .$_POST['favourable_logo_img_webp']);//删除图片
    }
   else 
   {	if(isset($img_name_webp)&&$img_name_webp!=='')
	   {}else
		   {
				if(isset($_POST['favourable_logo_img_webp']))
				{
					$img_name_webp = $_POST['favourable_logo_img_webp'];
				}else
				{
					$img_name_webp = '';
				}
		   }
   		
   }
	
    if(!empty($_POST['favourable_logo_img'])&&$_POST['is_favourable_logo_img'] ==1)
    {
		
    	@unlink(ROOT_PATH . DATA_DIR . '/actlogo/' .$_POST['favourable_logo_img']);//删除图片
    }
   else 
   {
	   if(isset($img_name)&&$img_name!=='')
	   {}else
		   {
		if(isset($_POST['favourable_logo_img']))
		{
			$img_name = $_POST['favourable_logo_img'];
		}else
		{
			$img_name = '';
		}
		   }
   		
   }

   if(isset($_POST['is_favourable_logo_img'])&&$_POST['is_favourable_logo_img'] ==1)
   {
	    
   	@unlink(ROOT_PATH . DATA_DIR . '/actlogo/' .$_POST['favourable_logo_img']);//删除图片
   	$img_name  = '';
	@unlink(ROOT_PATH . DATA_DIR . '/actlogo/' .$_POST['favourable_logo_img_webp']);//删除图片
   	$img_name_webp  = '';
   }

   $img_name1 ='';
   $img_name1_webp ='';
   if(!empty($_FILES['favourable_banner']['name']))
   {
   	/*处理图片*/
	$img_name1_tt = $_FILES['favourable_banner'];
	$img_name1_extension = strtolower(pathinfo($img_name1_tt['name'], PATHINFO_EXTENSION));
	if ($img_name1_extension === 'webp') {
		$img_name1 = basename($image->upload_image($img_name1_tt,'actlogo','','jpg'));
	$img_name1_webp = basename($image->upload_image($img_name1_tt,'actlogo','','webp'));
	}else
	{
		$img_name1_webp = basename($image->upload_image($img_name1_tt,'actlogo','','webp'));
		$img_name1 = basename($image->upload_image($img_name1_tt,'actlogo','','jpg'));
	}
	
	 }
	if(!empty($_POST['favourable_banner_img_webp'])&&$_POST['is_favourable_banner_img'] ==1)
   	{
   		@unlink(ROOT_PATH . DATA_DIR . '/actlogo/' .$_POST['favourable_banner_img_webp']);//删除图片
   	}
  else
   {
	     if(isset($img_name1_webp)&&$img_name1_webp!=='')
	   {}else
		   {
	   if(isset($_POST['favourable_banner_img_webp']))
	   {
		   $img_name1_webp = $_POST['favourable_banner_img_webp'];
	   }else{
		   $img_name1_webp = '';
	   }
		   }
   }	
   	
   	if(!empty($_POST['favourable_banner_img'])&&$_POST['is_favourable_banner_img'] ==1)
   	{
   		@unlink(ROOT_PATH . DATA_DIR . '/actlogo/' .$_POST['favourable_banner_img']);//删除图片
   	}
   else
   {
	    if(isset($img_name1)&&$img_name1!=='')
	   {}else
		   {
	   if(isset($_POST['favourable_banner_img']))
	   {
		   $img_name1 = $_POST['favourable_banner_img'];
	   }else{
		   $img_name1 = '';
	   }
		   }
   	
   }
if(isset($_POST['is_favourable_banner_img'])&&$_POST['is_favourable_banner_img'] ==1)
   {
   	@unlink(ROOT_PATH . DATA_DIR . '/actlogo/' .$_POST['favourable_banner_img']);//删除图片
   	$img_name1 = '';
	@unlink(ROOT_PATH . DATA_DIR . '/actlogo/' .$_POST['favourable_banner_img_webp']);//删除图片
   	$img_name1_webp = '';
   }
   $order_by_string = 0;
   if($_POST['act_range']==3)
   {
   	
   		if(!empty($_POST['act_range_ext']))
   		{
   			$act_range_ext_new = $_POST['act_range_ext'];
   			foreach ($_POST['act_range_ext'] as $key=>$value)
   			{
   				$act_range_ext_new[$key] = array('order_by'=>$_POST['order_by'][$key],'act_range_ext'=>$value);
   			}
   			
   			array_multisort(array_column1($act_range_ext_new,'order_by'),SORT_DESC,$act_range_ext_new);
   			
   			$act_range_ext_cun = array();
   			$order_by_cun = array();
   			foreach ($act_range_ext_new as $key=>$value)
   			{
   				$act_range_ext_cun[] =$value['act_range_ext'];
   				$order_by_cun[]=$value['order_by'];
   			}
   			$order_by_string = join(',', $order_by_cun);
   			$_POST['act_range_ext'] = $act_range_ext_cun;
   		}else{
   			
   		}
   }
   $filter_attr = !empty($_POST['filter_attr'])  ? implode(',', array_unique(array_diff($_POST['filter_attr'],array(0)))) : 0;
    $is_baoyou = $_POST['is_baoyou'];
	/*包郵設置*/
	if(isset($_POST['act_range'])&&$_POST['act_range']==3)
	{
	$sql = "UPDATE " . $ecs->table('goods') .
			" SET is_shipping = " .$is_baoyou.
			" WHERE goods_id in( ".join(',', $_POST['act_range_ext'])." )";
			$db->query($sql);
	}
	if(isset($act_name))
			{
				$act_name = addslashes($act_name);
			}
	if(isset($_POST['act_name_en']))
			{
				$_POST['act_name_en'] = addslashes($_POST['act_name_en']);
			}
	if(isset($_POST['keywords']))
			{
				$_POST['keywords'] = addslashes($_POST['keywords']);
			}
	if(isset($_POST['keywords_en']))
			{
				$_POST['keywords_en'] = addslashes($_POST['keywords_en']);
			}
	if(isset($_POST['favourable_note']))
			{
				$_POST['favourable_note'] = addslashes($_POST['favourable_note']);
			}
	if(isset($_POST['favourable_note_en']))
			{
				$_POST['favourable_note_en'] = addslashes($_POST['favourable_note_en']);
			}
			
			
	//$slug = '';
	
	/* 提交值 */
    $favourable = array(
        'act_id'        => intval($_POST['id']),
        'act_name'      => $act_name,
		'act_name_en'      => $_POST['act_name_en'],
        'start_time'    => local_strtotime($_POST['start_time']),
        'end_time'      => local_strtotime($_POST['end_time']),
        'user_rank'     => isset($_POST['user_rank']) ? join(',', $_POST['user_rank']) : '0',
        'act_range'     => intval($_POST['act_range']),
        'act_range_ext' => intval($_POST['act_range']) == 0 ? '' : join(',', $_POST['act_range_ext']),
        'min_amount'    => floatval($_POST['min_amount']),
        'max_amount'    => floatval($_POST['max_amount']),
        'act_type'      => intval($_POST['act_type']),
        'act_type_ext'  => floatval($_POST['act_type_ext']),
        'buy'          =>  serialize($bors),
    	'gift'          => serialize($gift),
        'areaid'        => $area_list,
    	'favourable_logo'        => $img_name,
		'favourable_logo_webp'        => $img_name_webp,
    	'filter_attr'		=>$filter_attr,
    	'favourable_note'        => $_POST['favourable_note'],
		'favourable_note_en'        => $_POST['favourable_note_en'],
		'keywords'        => $_POST['keywords'],
		'keywords_en'        => $_POST['keywords_en'],
    	'favourable_banner'=>  $img_name1,
		'favourable_banner_webp'=>  $img_name1_webp,
    	'xiaoguo_image'=>  $img_name2,
		'xiaoguo_image_webp'=>  $img_name2_webp,
    	'is_online' =>$_POST['is_online'],
		'is_baoyou' =>$is_baoyou,
		'is_push' =>$_POST['is_push'],
		'is_recalculate' =>isset($_POST['is_recalculate'])?$_POST['is_recalculate']:0,
    	'vip_zsz' =>$_POST['vip_zsz'],
		'area_onlinex'=>$area_onlinex
    );
	
    $favourable['act_range_ext_order_by'] = $order_by_string;
    
    if ($favourable['act_type'] == FAT_GOODS)
    {
        $favourable['act_type_ext'] = round($favourable['act_type_ext']);
    }

	if(1==1){
		$goods_list = array();
		$list = array();
		$g_list = array();
		if($favourable['act_range'] == 1){ //分类
			foreach($_POST['act_range_ext'] as $v){
				$children = get_children($v);
				$sql = "select g.goods_id from ".$GLOBALS['ecs']->table('goods')." as g where  g.is_delete = 0 and bcyzk=0 and $children  order by sort_order desc ";
				$list[] = $GLOBALS['db']->getAll($sql);
			}
			foreach($list as $k=>$v){
				foreach($v as $va){
					$g_list[$k][] = $va['goods_id'];
				}
			}
			foreach($g_list as $v){
				$goods_list = array_merge($goods_list, $v);
			}
			$goods_list = array_unique($goods_list);
			$favourable['act_range_ext_t'] = $favourable['act_range_ext'];
			$favourable['act_range_ext'] = implode(',', $goods_list);
		}
		if($favourable['act_range'] == 2){ //品牌
			foreach($_POST['act_range_ext'] as $v){
				$sql = "select g.goods_id from ".$GLOBALS['ecs']->table('goods')." as g where  g.is_delete = 0 and bcyzk=0 and g.brand_id=$v order by sort_order desc ";
				$list[] = $GLOBALS['db']->getAll($sql);
			}
			foreach($list as $k=>$v){
				foreach($v as $va){
					$g_list[$k][] = $va['goods_id'];
				}
			}
			foreach($g_list as $v){
				$goods_list = array_merge($goods_list, $v);
			}
			$favourable['act_range_ext_t'] = $favourable['act_range_ext'];
			$favourable['act_range_ext'] = implode(',', $goods_list);
		}
	}
	if(isset($_POST['shankai'])&&$_POST['shankai']==1)
	{
		$favourable['act_range'] =3;
		
	}
    /* 保存数据 */
    if ($is_add)
    {
        $db->autoExecute($ecs->table('favourable_activity'), $favourable, 'INSERT');
        $favourable['act_id'] = $db->insert_id();
		if(isset($favourable['act_name_en'])&&$favourable['act_name_en']!='') //把SLUG从新插入
		{}else
		{
			$favourable['act_name_en'] = $favourable['act_name'];
		}
			//$slug = '/return-'.$_POST['act_name_en'].'.html';
			$base = make_slug($favourable['act_name_en']);
			$uniq = make_unique_slug($db, 'ecs_favourable_activity', 'slug', $base, 'act_id', intval($favourable['act_id']), null);
			$escaped_uniq = mysqli_real_escape_string($db->link_id, $uniq);
			$db->query("UPDATE ecs_favourable_activity SET slug='" . $escaped_uniq . "' WHERE act_id=" . intval($favourable['act_id']));
		
        into_act_price($favourable['act_id']);//自動生成價格表
    }
    else
    {
    	
        $db->autoExecute($ecs->table('favourable_activity'), $favourable, 'UPDATE', "act_id = '$favourable[act_id]'");
    }

    $sql = "DELETE FROM " .$ecs->table('price_area'). " WHERE hd_id = '$favourable[act_id]' and price_type='activity_price'  ";
    $db->query($sql);
    if(isset($price_list))
    {
    	foreach ($price_list as $key=>$value)
    	{
    		$price_list[$key]['hd_id'] = $favourable[act_id];
    		$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list[$key], 'INSERT');
    	}
    }
    
    clear_all_files ();
    /* 记日志 */
    if ($is_add)
    {
        admin_log($favourable['act_name'], 'add', 'favourable');
    }
    else
    {
        admin_log($favourable['act_name'], 'edit', 'favourable');
    }

    /* 清除缓存 */
    clear_cache_files();

    /* 提示信息 */
    if ($is_add)
    {
        $links = array(
        	array('href' => 'favourable.php?act=edit_price&id='.$favourable['act_id'], 'text' => '設置地區價格'),
            array('href' => 'favourable.php?act=add', 'text' => $_LANG['continue_add_favourable']),
            array('href' => 'favourable.php?act=list', 'text' => $_LANG['back_favourable_list'])
        );
        sys_msg($_LANG['add_favourable_ok'], 0, $links);
    }
    else
    {
        $links = array(
        	array('href' => 'favourable.php?act=edit_price&id='.$favourable['act_id'], 'text' => '設置地區價格'),
            array('href' => 'favourable.php?act=list&' . list_link_postfix(), 'text' => $_LANG['back_favourable_list'])
        );
        sys_msg($_LANG['edit_favourable_ok'], 0, $links);
    }
}

/*------------------------------------------------------ */
//-- 搜索商品
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'search')
{
    /* 检查权限 */
    check_authz_json('favourable');

    include_once(ROOT_PATH . 'includes/cls_json.php');

    $json   = new JSON;
    $filter = $json->decode($_GET['JSON']);
    $filter->keyword = json_str_iconv($filter->keyword);
   
    if ($filter->act_range == FAR_ALL)
    {
        $arr[0] = array(
            'id'   => 0,
            'name' => $_LANG['js_languages']['all_need_not_search']
        );
    }
    elseif ($filter->act_range == FAR_CATEGORY)
    {
        $sql = "SELECT cat_id AS id, cat_name AS name FROM " . $ecs->table('category') .
            " WHERE cat_name LIKE '%" . mysql_like_quote($filter->keyword) . "%' LIMIT 50";
        $arr = $db->getAll($sql);
    }
    elseif ($filter->act_range == FAR_BRAND)
    {
        $sql = "SELECT brand_id AS id, brand_name AS name FROM " . $ecs->table('brand') .
            " WHERE brand_name LIKE '%" . mysql_like_quote($filter->keyword) . "%' LIMIT 50";
        $arr = $db->getAll($sql);
    }
    else
    {
    	$wherestring = " and bcyzk=0 ";
    	//加上过滤一个商品只能参与一个活动。
    	/*
    	if($_REQUEST['pan'] == 0)
    	{
    	
	    	$sql = "SELECT gift FROM ".$ecs->table('favourable_activity')." WHERE ".gmtime()." >= start_time and ".gmtime()." <= end_time and act_type=3 ";
	    	$gift_list = $db->getAll($sql);
	    	$goods_string = array();
	    	$i = 0;
	    	foreach ($gift_list as $key=>$value)
	    	{
	    		$giftj = unserialize($value['gift']);
	    		foreach ($giftj as $k=>$v)
	    		{
	    			$goods_string[$i] = $v['id'];
	    			$i = $i+1;
	    		}
	    		
	    	}
	    	if(!empty($goods_string))
	    	{
	    		$goods_strings= implode(',',$goods_string);
	    		$wherestring = " AND goods_id not in (".$goods_strings.")   ";
	    	}
    	}else 
    	{
    		$sql = "SELECT act_range_ext FROM ".$ecs->table('favourable_activity')." WHERE ".gmtime()." >= start_time and ".gmtime()." <= end_time and act_type=3 ";
    		
    		$goods_listst = $db->getAll($sql);
    		
    		$goods_strings = '';
    		foreach ($goods_listst as $key=>$value)
    		{
    			$goods_strings = $goods_strings.$value['act_range_ext'];
    		}
    		if (!empty($goods_listst)) {
    			$wherestring = " AND goods_id not in (".$goods_strings.")   ";
    			
    		}
    	}*/
    	//加上过滤一个商品只能参与一个活动。
    	
        $sql = "SELECT goods_id AS id, goods_name AS name,goods_sn FROM " . $ecs->table('goods') .
            " WHERE  (goods_name LIKE '%" . mysql_like_quote($filter->keyword) . "%'" .  // 增加过滤买几送几，设置过赠送的商品
            " OR goods_sn LIKE '%" . mysql_like_quote($filter->keyword) . "%')".$wherestring ." order by sort_order desc LIMIT 50";
     
        $arr = $db->getAll($sql);
    }
    if (empty($arr))
    {
        $arr = array(0 => array(
            'id'   => 0,
            'name' => $_LANG['search_result_empty']
        ));
    }

    make_json_result($arr);
}


elseif ($_REQUEST['act'] == 'sptgoods')
{
	/* 检查权限 */
	check_authz_json('favourable');

	include_once(ROOT_PATH . 'includes/cls_json.php');

	$json   = new JSON;
	$filter = $json->decode($_GET['JSON']);
	$goodslist = $_REQUEST['goodslist'];
	if($goodslist==1)
	{
		$sql = "select act_range_ext from ".$ecs->table('favourable_activity')." where  act_id=".$_REQUEST['id'];
		$goodslist =  $db->getOne($sql);
	}
	
	$goodslist = explode(",", $goodslist);
	$sql = "SELECT act_range_ext,act_name,act_id from ".$ecs->table('favourable_activity')."where  ".gmtime()." >= start_time and ".gmtime()."<= end_time  and act_id<>".$_REQUEST['id'];
	$favourable_list = $db->getAll($sql);
	
	
		foreach ($favourable_list as $k=>$v)
		{
			
			$h_goods = explode(',', $v['act_range_ext']);
			$h_goodss = $h_goods;
			$deletegoods = '';
			foreach ($goodslist as $key=>$value)//把这些商品退出所有的活动
			{
			foreach ($h_goods as $z=>$zv)
			{
				
				if($zv===$value)
				{
					
					//删除商品
					//$deletegoods .=$deletegoods.$z.',';
					unset($h_goodss[$z]);
				}
			}
			}
			
			$h_goodslist = implode(',',$h_goodss);
			admin_log('delete'.$v['act_name'].'goodslist:'.$deletegoods, 'delete', 'favourable'.$v['act_id']);//增加日志。删除活动商品
			//更新活动商品列表
			$sql = "UPDATE " . $ecs->table('favourable_activity') .
			" SET act_range_ext = '" .$h_goodslist.
			"' WHERE act_id = ".$v['act_id']." LIMIT 1";
			$db->query($sql);
			
	
		
	}
	
	$arr = array();
	make_json_result($arr);
}
elseif ($_REQUEST['act'] == 'sptgoods_sale')
{
	/* 检查权限 */
	check_authz_json('favourable');

	include_once(ROOT_PATH . 'includes/cls_json.php');

	$json   = new JSON;
	$filter = $json->decode($_GET['JSON']);
	$goodslist = $_REQUEST['goodslist'];
	if($goodslist==1)
	{
		$sql = "select act_range_ext from ".$ecs->table('favourable_activity')." where  act_id=".$_REQUEST['id'];
		$goodslist =  $db->getOne($sql);
	}
	$sql ="UPDATE ".$ecs->table('products')."SET one_sale=1 "
	." WHERE goods_id in(".$goodslist.") ";
	
	
	$db->query($sql);
	$arr = array();
	make_json_result($arr);
}
elseif ($_REQUEST['act'] == 'sptgoodss')
{
	/* 检查权限 */
	check_authz_json('favourable');

	
	$goodslist = $_REQUEST['goodslist'];
	$id = $_REQUEST['id'];
	if($goodslist==1)
	{
		$sql = "select act_range_ext from ".$ecs->table('favourable_activity')." where  act_id=".$_REQUEST['id'];
		$goodslist =  $db->getOne($sql);
	}
	$goodslist = explode(",", $goodslist);
	$goodslists = $goodslist;
	if($id==0)
	{
		$sql = "SELECT act_range_ext,act_id from ".$ecs->table('favourable_activity')."where  ".gmtime()." >= start_time and ".gmtime()."<= end_time";
	}else 
	{
		$sql = "SELECT act_range_ext,act_id from ".$ecs->table('favourable_activity')."where  ".gmtime()." >= start_time and ".gmtime()."<= end_time and act_id<>".$id;
	}
	$favourable_list = $db->getAll($sql);
	foreach ($favourable_list as $k=>$v)
		{
			$h_goods = explode(',', $v['act_range_ext']);
			foreach ($goodslist as $key=>$value)//把这些商品退出所有的活动
			{
			
			foreach ($h_goods as $z=>$zv)
			{
				if($zv==$value)//如果有参与活动的。就删除页面的商品
				{
					//删除商品
					unset($goodslists[$key]);
				}
			}
			
				
		}
	}
	$string_return = '';
	foreach ($goodslists as $key=>$value)
	{
		$sql ="SELECT goods_name,goods_sn from ".$ecs->table('goods')." where goods_id=".$value;
		$goods= $db->getRow($sql);
		$string_return = $string_return.'<input name="act_range_ext[]" type="checkbox" value="'.$value.'" checked="checked">'.'('.$goods['goods_sn'].')'.$goods['goods_name'].'<input name="order_by[]" type="text" value="0" size="3">';
		
	}
	
	
	$ress['mes'] = $string_return;
	make_json_result($ress);
}
/*
 * 取得优惠活动列表
 * @return   array
 */
function favourable_list()
{
    $result = get_filter();
    $now = gmtime();
    if ($result === false)
    {
    	
        /* 过滤条件 */
        $filter['keyword']    = empty($_REQUEST['keyword']) ? '' : trim($_REQUEST['keyword']);
        if (isset($_REQUEST['is_ajax']) && $_REQUEST['is_ajax'] == 1)
        {
            $filter['keyword'] = json_str_iconv($filter['keyword']);
        }
        $filter['is_going']   = empty($_REQUEST['is_going']) ? 0 : 1;
        $string = '';
        if(empty($_REQUEST['sort_by']))
        {
        	$string = ' ,sort_order desc';
        }
        $filter['sort_by']    = empty($_REQUEST['sort_by']) ? 'is_going' : trim($_REQUEST['sort_by']);
        $filter['sort_order'] = empty($_REQUEST['sort_order']) ? 'DESC' : trim($_REQUEST['sort_order']);
        $filter['rate_areaid'] = empty($_REQUEST['rate_areaid']) ? 0 : intval($_REQUEST['rate_areaid']);
        $where = "";
        if (!empty($filter['keyword']))
        {
            $where .= " AND act_name LIKE '%" . mysql_like_quote($filter['keyword']) . "%'";
        }
        if($filter['rate_areaid'] > 0){
        	$where .= " AND areaid like '%".$filter['rate_areaid']."%'";
        }
       
        if ($filter['is_going'])
        {
            
            $where .= " AND start_time <= '$now' AND end_time >= '$now' ";
        }

        $sql = "SELECT COUNT(*) FROM " . $GLOBALS['ecs']->table('favourable_activity') .
                " WHERE 1 $where";
        $filter['record_count'] = $GLOBALS['db']->getOne($sql);

        /* 分页大小 */
        $filter = page_and_size($filter);

        /* 查询 */
       
        if($string)
        {
        	$sql = "SELECT * ".
        			"FROM " . $GLOBALS['ecs']->table('favourable_activity') .
        			" WHERE 1 $where ".
        			" ORDER  BY is_going DESC, sort_order asc ".
        			" LIMIT ". $filter['start'] .", $filter[page_size]";
        }else {
        	$sql = "SELECT * ".
        			"FROM " . $GLOBALS['ecs']->table('favourable_activity') .
        			" WHERE 1 $where ".
        			" ORDER BY $filter[sort_by] $filter[sort_order] ".
        			" LIMIT ". $filter['start'] .", $filter[page_size]";
        }

        $filter['keyword'] = stripslashes($filter['keyword']);
       
        set_filter($filter, $sql);
    }
    else
    {
        $sql    = $result['sql'];
        $filter = $result['filter'];
    }
    $res = $GLOBALS['db']->query($sql);

    $list = array();
    while ($row = $GLOBALS['db']->fetchRow($res))
    {
    	if($row['start_time']<=$now&& $row['end_time'] >=$now)
    	{
    		
    		$row['is_going'] = 1;
    		$sql = "UPDATE " . $GLOBALS['ecs']->table('favourable_activity') .
    		" SET is_going = 1" .
    		" WHERE act_id = ".$row['act_id']." LIMIT 1";
    		$GLOBALS['db']->query($sql);
    		
    	}else 
    	{
    		$row['is_going'] = 0;
    	}
        $row['start_time']  = local_date('Y-m-d H:i', $row['start_time']);
        $row['end_time']    = local_date('Y-m-d H:i', $row['end_time']);

        
        $area=explode(",",$row['areaid']);
        $ar_list=array();
        foreach($area as $v){
            $sql="select areaname from ".$GLOBALS['ecs']->table('area')." where areaid =".$v;
            $ar_list[]=$GLOBALS['db']->getOne($sql);
        }
        $row['areaname']=implode(",",$ar_list);

        $sql = "SELECT area_name FROM ".$GLOBALS['ecs']->table('area_exchange_rate')." WHERE area_exchange_rate_id in(".$row['areaid'].")";
      
        $rate_list = $GLOBALS['db']->getAll($sql);
        $rate_string = '';
        foreach ($rate_list as $key =>$value)
        {
        	$rate_string = $rate_string.' '.$value['area_name'];
        }
        $row['rate'] = $rate_string;
        
        
        $list[] = $row;
    }

    return array('item' => $list, 'filter' => $filter, 'page_count' => $filter['page_count'], 'record_count' => $filter['record_count']);
}

/*
 * 取得各店铺价格列表
 *  @param   int     $act_id    活動ID
 * @param   int     $area_rate_id    地區ID
 * @return   array
 */
function favourable_price($act_id, $area_rate_id = 0){
    $sql="select * from ".$GLOBALS['ecs']->table('price_area')." where price_type = 'favourable_price' and hd_id = ".$act_id;
    if($area_rate_id){
        $sql.=" and areaid_rate = ".$area_rate_id;
    }
    $sql.=" order by areaid_rate,areaid";
    $res = $GLOBALS['db']->getAll($sql);
    foreach($res as $k=>$v){
        $name = $GLOBALS['db']->getOne("select area_name from ".$GLOBALS['ecs']->table('area_exchange_rate').
            " where area_exchange_rate_id = ".$v['areaid_rate']);
        if($v['areaid']){
            $res[$k]['name'] = get_areaname($v['areaid'])."(".$name.")";
        }else{
            $res[$k]['name'] = $name;
        }

        $res[$k]['gift_list'] = unserialize($v['gift']);

        $res[$k]['act_type'] = $GLOBALS['db']->getOne("select act_type from ".$GLOBALS['ecs']->table('favourable_activity').
            " where act_id = ".$v['hd_id']);
    }
    return $res;
}

/* 获取店铺名 */
function get_areaname($areaid){
    $sql="select areaname from ".$GLOBALS['ecs']->table('area')." where areaid = ".$areaid;

    return $GLOBALS['db']->getOne($sql);
}

/*自動生成活動價格表*/
function into_act_price($id){
    $sql="select * from ".$GLOBALS['ecs']->table('favourable_activity')." where act_id = ".$id;
    $rate = $GLOBALS['db']->getRow($sql);

    $sql = "SELECT area_exchange_rate_id , symbol_left FROM ".$GLOBALS['ecs']->table('currencies') ." WHERE area_exchange_rate_id!=0 and area_exchange_rate_id is not null and default_currency=1";
    $area_ratelist = $GLOBALS['db']->getAll($sql);

    foreach ($area_ratelist as $key=>$value)//默认地区店铺礼包价格
    {
        $huili = $GLOBALS['db']->getOne("SELECT rate FROM ".$GLOBALS['ecs']->table('currencies')." WHERE symbol_left='".$value['symbol_left']."' and area_exchange_rate_id = 0");
        $sqlarealist = "SELECT areaid FROM ".$GLOBALS['ecs']->table('area')." WHERE AreaExchangeRateId=".$value['area_exchange_rate_id'];
        $areaid_list = $GLOBALS['db']->getAll($sqlarealist);
        if($rate['act_type'] == 1){
            $price = round($rate['act_type_ext']*$huili);
        }else{
            $price = $rate['act_type_ext'];
        }
        //市场价和店售价
        $checksql = "SELECT count(*) FROM ".$GLOBALS['ecs']->table('price_area')." WHERE goods_id =0 and areaid = 0 AND price_type='favourable_price' and areaid_rate="
            .$value['area_exchange_rate_id']." AND hd_id=".$id;
        $countcheck = $GLOBALS['db']->getOne($checksql);
        if($countcheck)
        {

        }else
        {
            $price_list=array(
                'goods_id' => 0,
                'product_sn' => 0,
                'num' => 0,
                'price' => $price,
                'price_type' => 'favourable_price',
                'areaid' => 0,
                'areaid_rate' => $value['area_exchange_rate_id'],
                'price_code' => $value['symbol_left'],
                'min_amount' => $rate['min_amount'],
                'max_amount' => $rate['max_amount'],
                'gift' =>$rate['gift'],
                'hd_id' => $id,
            );
            $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
        }
        foreach ($areaid_list as $k=>$v)
        {
            //市场价和店售价
            $checksql = "SELECT count(*) FROM ".$GLOBALS['ecs']->table('price_area')." WHERE goods_id =0 AND price_type='favourable_price'  and  areaid_rate=".
                $value['area_exchange_rate_id']." AND hd_id=".$id." AND areaid=".$v['areaid'];
            $countcheck = $GLOBALS['db']->getOne($checksql);
            if($countcheck)
            {

            }else
            {
                $price_list=array(
                    'goods_id' => 0,
                    'product_sn' => 0,
                    'num' => 0,
                    'price' => $price,
                    'price_type' => 'favourable_price',
                    'areaid' => $v['areaid'],
                    'areaid_rate' => $value['area_exchange_rate_id'],
                    'price_code' => $value['symbol_left'],
                    'min_amount' => $rate['min_amount'],
                    'max_amount' => $rate['max_amount'],
                    'gift' =>$rate['gift'],
                    'hd_id' => $id,
                );
                $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
            }
        }
    }
}
function array_column1($arr2, $column_key) {
	$data = [];
	foreach ($arr2 as $key => $value) {
		$data[] = $value[$column_key];
	}
	return $data;
}

function get_attr_search_list()
{
	$sql = "SELECT a.attr_id, a.cat_id, a.attr_name ".
			" FROM " . $GLOBALS['ecs']->table('attribute'). " AS a,  ".
			$GLOBALS['ecs']->table('goods_type') . " AS c ".
			" WHERE  a.cat_id = c.cat_id AND c.enabled = 1 and a.attr_input_type=1 ".
			" ORDER BY a.cat_id , a.sort_order";

	$arr = $GLOBALS['db']->getAll($sql);

	$list = array();

	foreach ($arr as $val)
	{
		$list[$val['cat_id']][] = array($val['attr_id']=>$val['attr_name']);
	}

	return $list;
}
?>