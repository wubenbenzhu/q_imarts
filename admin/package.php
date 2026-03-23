<?php

/**
 * ECSHOP 超值礼包管理程序
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: liubo $
 * $Id: package.php 17217 2011-01-19 06:29:08Z liubo $
*/

define('IN_ECS', true);

require(dirname(__FILE__) . '/includes/init.php');
require_once(ROOT_PATH . '/' . ADMIN_PATH . '/includes/lib_goods.php');
include_once(ROOT_PATH . 'includes/cls_image.php');
$image = new cls_image($_CFG['bgcolor']);
$exc = new exchange($ecs->table("goods_activity"), $db, 'act_id', 'act_name');

/*------------------------------------------------------ */
//-- 添加活动
/*------------------------------------------------------ */
if ($_REQUEST['act'] == 'add')
{
    /* 权限判断 */
    admin_priv('package_manage');

    /* 组合商品 */
    $group_goods_list = array();
    $sql = "DELETE FROM " .$ecs->table('package_goods') .
            " WHERE package_id = 0 AND admin_id = '$_SESSION[admin_id]'";

    $db->query($sql);

    /* 初始化信息 */
    $start_time = local_date('Y-m-d H:i');
    $end_time   = local_date('Y-m-d H:i', strtotime('+1 month'));
    $package     = array('package_price'=>'', 'start_time' => $start_time, 'end_time' => $end_time);

    $smarty->assign('package',      $package);
    $smarty->assign('ur_here',      $_LANG['package_add']);
    $smarty->assign('action_link',  array('text' => $_LANG['14_package_list'], 'href'=>'package.php?act=list'));
    $smarty->assign('cat_list',     cat_list());
    $smarty->assign('brand_list',   get_brand_list());
    $smarty->assign('form_action',  'insert');
    $smarty->assign('area_list',    area_exchange_rate_list());

    assign_query_info();
    $smarty->display('package_info.htm');
}

elseif ($_REQUEST['act'] =='insert')
{
    /* 权限判断 */
    admin_priv('package_manage');

    $sql = "SELECT COUNT(*) ".
           " FROM " . $ecs->table('goods_activity').
           " WHERE act_type='" . GAT_PACKAGE . "' AND act_name='" . $_POST['package_name'] . "'" ;
    if ($db->getOne($sql))
    {
        sys_msg(sprintf($_LANG['package_exist'],  $_POST['package_name']) , 1);
    }

    $area_list   = !empty($_POST['areaid']) ? implode(",",$_POST['areaid']) : 0;


    /* 将时间转换成整数 */
    $_POST['start_time'] = local_strtotime($_POST['start_time']);
    $_POST['end_time']   = local_strtotime($_POST['end_time']);

    /* 处理提交数据 */
    if (empty($_POST['package_price']))
    {
        $_POST['package_price'] = 0;
    }

    $fuwu = isset($_POST['fuwul']) ? 1 : 0;
  
    $info = array('package_price'=>$_POST['package_price']);


	$cat_logo_tt = $_FILES['cat_logo'];
	$cat_logo_extension = strtolower(pathinfo($cat_logo_tt['name'], PATHINFO_EXTENSION));
	if ($cat_logo_extension === 'webp') {
		$img_name = basename($image->upload_image($cat_logo_tt,'catlogo','','jpg'));
    if($img_name)  $cat_logo = $img_name;
	$img_name_webp = basename($image->upload_image($cat_logo_tt,'catlogo','','webp'));
    if($img_name_webp)  $cat_logo_webp = $img_name_webp;
	}else
	{
		$img_name_webp = basename($image->upload_image($cat_logo_tt,'catlogo','','webp'));
    if($img_name_webp)  $cat_logo_webp = $img_name_webp;
		$img_name = basename($image->upload_image($cat_logo_tt,'catlogo','','jpg'));
    if($img_name)  $cat_logo = $img_name;
	
	}

	if(isset($_POST['package_name']))
			{
				$_POST['package_name'] = addslashes($_POST['package_name']);
			}
	if(isset($_POST['package_name_en']))
			{
				$_POST['package_name_en'] = addslashes($_POST['package_name_en']);
			}
	if(isset($_POST['desc']))
			{
				$_POST['desc'] = addslashes($_POST['desc']);
			}
	if(isset($_POST['desc_en']))
			{
				$_POST['desc_en'] = addslashes($_POST['desc_en']);
			}
	if(isset($_POST['keywords']))
			{
				$_POST['keywords'] = addslashes($_POST['keywords']);
			}
	if(isset($_POST['keywords_en']))
			{
				$_POST['keywords_en'] = addslashes($_POST['keywords_en']);
			}
    /* 插入数据 */
    $record = array(
                    'act_name'=>$_POST['package_name'],
                    'act_name_en'=>$_POST['package_name_en'],
                    'act_desc'=>$_POST['desc'],
                    'act_desc_en'=>$_POST['desc_en'],
					'keywords'=>$_POST['keywords'],
					'keywords_en'=>$_POST['keywords_en'],
                    'act_type'=>GAT_PACKAGE,
                    'start_time'=>$_POST['start_time'],
                    'end_time'=>$_POST['end_time'],
                    'is_finished'=>0,
                    'areaid'=>$area_list,
					'cat_logo'=>$cat_logo,
					'cat_logo_webp'=>$cat_logo_webp,
                    'ext_info'=>serialize($info),
    				'fuwul'=>$fuwu
    );

    $db->AutoExecute($ecs->table('goods_activity'),$record,'INSERT');
    /* 礼包编号 */
    $package_id = $db->insert_id();
    $sql = "SELECT area_exchange_rate_id , symbol_left FROM ".$ecs->table('currencies') ." WHERE area_exchange_rate_id!=0 and area_exchange_rate_id is not null and default_currency=1";
    $area_ratelist = $db->getAll($sql);
     
    foreach ($area_ratelist as $key=>$value)//默认地区店铺礼包价格 
    {
    	$huili = $db->getOne("SELECT rate FROM ".$ecs->table('currencies')." WHERE symbol_left='".$value['symbol_left']."' and area_exchange_rate_id = 0");
    	$sqlarealist = "SELECT areaid FROM ".$ecs->table('area')." WHERE AreaExchangeRateId=".$value['area_exchange_rate_id'];
    	$areaid_list = $db->getAll($sqlarealist);
    	$price = round($_POST['package_price']*$huili);
    	//市场价和店售价
    	$checksql = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =0 AND price_type='package_price' and areaid_rate=".$value['area_exchange_rate_id']." AND hd_id=".$package_id;
    	$countcheck = $db->getOne($checksql);
    	if($countcheck)
    	{
    	
    	}else
    	{
    		$price_list=array(
    				'goods_id' => 0,
    				'product_sn' => 0,
    				'num' => 0,
    				'price' => $price,
    				'price_type' => 'package_price',
    				'fen_cheng' => 0,
    				'fencheng_type' => 0,
    				'areaid' => 0,
    				'areaid_rate' => $value['area_exchange_rate_id'],
    				'price_code' => $value['symbol_left'],
    				'achievements' => 0,
    				'achievements_type' => 0,
    				'hd_id' => $package_id
    		);
    		$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
    	}
    	foreach ($areaid_list as $k=>$v)
    	{
    		//市场价和店售价
    		$checksql = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =0 AND price_type='package_price'  and  areaid_rate=".$value['area_exchange_rate_id']." AND hd_id=".$package_id." AND areaid=".$v['areaid'];
    		$countcheck = $db->getOne($checksql);
    		if($countcheck)
    		{
    			 
    		}else
    		{
    			$price_list=array(
    					'goods_id' => 0,
    					'product_sn' => 0,
    					'num' => 0,
    					'price' => $price,
    					'price_type' => 'package_price',
    					'fen_cheng' => 0,
    					'fencheng_type' => 0,
    					'areaid' => $v['areaid'],
    					'areaid_rate' => $value['area_exchange_rate_id'],
    					'price_code' => $value['symbol_left'],
    					'achievements' => 0,
    					'achievements_type' => 0,
    					'hd_id' => $package_id
    			);
    			$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
    		}
    	}
    }
   

    //條碼
    $sn="695".$GLOBALS['_CFG']['ent_code']."8888".str_repeat('0', 4 - strlen($package_id)) . $package_id;

    $m=getCheckCode($sn);


    $infos = array('package_price'=>$_POST['package_price'], 'package_code'=>$sn.$m);

    /* 更新数据 */
    $record = array('ext_info'=>serialize($infos));
    $db->autoExecute($ecs->table('goods_activity'), $record, 'UPDATE', "act_id = " .$package_id );


    handle_packagep_goods($package_id);

    admin_log($_POST['package_name'],'add','package');
    $link[] = array('text' => '設置地區價格', 'href'=>'package.php?act=edit_price&id='.$package_id);
    $link[] = array('text' => $_LANG['back_list'], 'href'=>'package.php?act=list');
    $link[] = array('text' => $_LANG['continue_add'], 'href'=>'package.php?act=add');
    sys_msg($_LANG['add_succeed'],0,$link);
}

/*------------------------------------------------------ */
//-- 编辑活动价格
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_price')
{
	/* 权限判断 */
	admin_priv('package_manage');

	$package            = get_package_info($_REQUEST['id']);
	$package_goods_list = get_package_goods($_REQUEST['id']); // 礼包商品
	
    $area_rate_id = empty($_REQUEST['area_exchange'])? 0 : intval($_REQUEST['area_exchange']);
    if(isset($_REQUEST['radio_area'])) //判断单选店铺或地区
    {
    	$package_price = price_area_list(" WHERE price_type='package_price' AND areaid='".$_REQUEST['radio_area']."' AND areaid_rate='$area_rate_id' AND hd_id='".$_REQUEST['id']."'");
    	if($_REQUEST['radio_area'] ==0)
    	{
    		$smarty->assign('dqarea','checked="checked"');
			
    	}else
    	{
    		$smarty->assign('areadx',$_REQUEST['radio_area']);
    	}
    }
    
    if($area_rate_id > 0) //选择地区或店铺默认价格
    {
    	if(isset($package_price['id']))
    	{
    		$package['package_price'] = $package_price['price'];
    		$package['jx_fc'] = $package_price['achievements'];
    		$package['jxtype'] = $package_price['achievements_type'];
            $package['act_logo'] = $package_price['price_thumb'];
            $package['price_img_id'] = $package_price['id'];
    	}else 
    	{
    		$package['package_price'] = price_format_huo($package['package_price'], $area_rate_id);
    		$package['jx_fc'] = 0;
    		$package['jxtype'] = 1;
    		
    	}
    }
	$smarty->assign('package',           $package);
	$smarty->assign('ur_here',           $_LANG['package_edit']);
	$smarty->assign('action_link',       array('text' => $_LANG['14_package_list'], 'href'=>'package.php?act=list&' . list_link_postfix()));
	$smarty->assign('cat_list',     cat_list());
	$smarty->assign('brand_list',   get_brand_list());
	$smarty->assign('form_action',       'update');
	$smarty->assign('package_goods_list', $package_goods_list);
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

    if($area_rate_id > 0){
        $a_list = areaname_list(" where AreaExchangeRateId ='".$area_rate_id."'");
        // 确保 $a_list 是数组
        if (!is_array($a_list)) {
            $a_list = array(); // 如果不是数组，初始化为空数组
        }
        $smarty->assign('area_list', $a_list);
    } else {
        // 即使 $area_rate_id <= 0 也要确保 area_list 被赋值
        $smarty->assign('area_list', array());
    }
    if($area_rate_id > 0){
        $package_area=package_price($_REQUEST['id'],$area_rate_id);
    }else{
        $package_area=package_price($_REQUEST['id']);
    }
    $smarty->assign('package_area', $package_area);
    /*貨幣號*/
    if($area_rate_id > 0){
        $sql="select symbol_left from ".$ecs->table('currencies')." where default_currency = 1 and area_exchange_rate_id = ".$area_rate_id;
        $symbol= $db->getOne($sql);
    }else{
        $sql="select symbol_left from ".$ecs->table('currencies')." where default_currency = 1 and area_exchange_rate_id = 0";
        $symbol= $db->getOne($sql);
    }
    $smarty->assign('price_code', $symbol);
	assign_query_info();
	$smarty->display('package_info_price.htm');

}

/*------------------------------------------------------ */
//-- 處理添加商品價格
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'insert_price'){
    $price_code = $_REQUEST['price_code'];
    $area_exchange = empty($_POST['area_exchange']) ? 0 : intval($_POST['area_exchange']);
    $areaid = empty($_POST['areaid']) ? array() : $_POST['areaid'];
    $act_id = empty($_POST['id']) ? 0 : intval($_POST['id']);
    $package_price = empty($_POST['package_price']) ? 0 : intval($_POST['package_price']);
    $p_package_price = empty($_POST['p_tuan_price_jx']) ? 0 : intval($_POST['p_tuan_price_jx']);
    $p_package_price_t = empty($_POST['p_tuan_price_jx_fc_t']) ? 0 :intval($_POST['p_tuan_price_jx_fc_t']);

    /*处理图片*/
    $img_name = basename($image->upload_image($_FILES['package_logo'],'actlogo'));
    /*入库*/
    foreach($areaid as $v){
        $where=' and hd_id ='.$act_id;
        if(is_price(0, 'package_price', $v, $area_exchange, $where)){
            $id = is_price(0, 'package_price', $v, $area_exchange,$where);
            $price_date=array(
                'price' => $package_price,
                'achievements' => $p_package_price,
                'achievements_type' => $p_package_price_t
               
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
                'price' => $package_price,
                'price_type' => 'package_price',
                'areaid' => $v,
                'areaid_rate' => $area_exchange,
                'price_code' => $price_code,
                'achievements' => $p_package_price,
                'achievements_type' => $p_package_price_t,
                'hd_id' => $act_id,
                'price_thumb' => $img_name
            );
            $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
        }
    }

    $link[] = array('href' => 'package.php?act=edit_price&id='.$act_id.'&area_exchange='.$area_exchange.'&radio_area=0', 'text' => "繼續添加");
    $link[] = array('href' => 'package.php?act=list', 'text' => "活動列表");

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
        array('text' => '返回', 'href' => 'package.php?act=edit_price&id='.$act_id['hd_id'].
            '&area_exchange='.$act_id['areaid_rate'].'&radio_area='.$act_id['areaid']),
        array('text' =>'活動列表', 'href' => 'package.php?act=list'));
    sys_msg('刪除活動廣告圖成功', 0, $link);
}

/*------------------------------------------------------ */
//-- 檢查價格表是否有數據
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'check_price')
{
    check_authz_json('goods_manage');

    $act_id = intval($_REQUEST['id']);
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
//-- 编辑活动
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit')
{
    /* 权限判断 */
    admin_priv('package_manage');

    $package            = get_package_info($_REQUEST['id']);
	
    $package_goods_list = get_package_goods($_REQUEST['id']); // 礼包商品

    $smarty->assign('package',           $package);
    $smarty->assign('ur_here',           $_LANG['package_edit']);
    $smarty->assign('action_link',       array('text' => $_LANG['14_package_list'], 'href'=>'package.php?act=list&' . list_link_postfix()));
    $smarty->assign('cat_list',     cat_list());
    $smarty->assign('brand_list',   get_brand_list());
    $smarty->assign('form_action',       'update');
	
    $smarty->assign('package_goods_list', $package_goods_list);
    $a_list=area_exchange_rate_list();
    $sql="select areaid from ".$ecs->table('goods_activity')." where act_id =".$_REQUEST['id'];
    $area=$db->getOne($sql);
    $area_li=explode(",",$area);
    foreach($a_list as $k=> $v){
        foreach($area_li as $va){
            if($va==$v['area_exchange_rate_id']){
                $a_list[$k]['is_checkbox']=1;
            }
        }
    }
    $smarty->assign('area_list',    $a_list);

    assign_query_info();
    $smarty->display('package_info.htm');

}
elseif ($_REQUEST['act'] =='update')
{
    /* 权限判断 */
    admin_priv('package_manage');

    /* 将时间转换成整数 */
    $_POST['start_time'] = local_strtotime($_POST['start_time']);
    $_POST['end_time']   = local_strtotime($_POST['end_time']);

    $area_list   = !empty($_POST['areaid']) ? implode(",",$_POST['areaid']) : 0;

    /* 处理提交数据 */
    if (empty($_POST['package_price']))
    {
        $_POST['package_price'] = 0;
    }

    /* 检查活动重名 */
    $sql = "SELECT COUNT(*) ".
           " FROM " . $ecs->table('goods_activity').
           " WHERE act_type='" . GAT_PACKAGE . "' AND act_name='" . $_POST['package_name'] . "' AND act_id <> '" .  $_POST['id'] . "'" ;
    if ($db->getOne($sql))
    {
        sys_msg(sprintf($_LANG['package_exist'],  $_POST['package_name']) , 1);
    }

    if($_POST['package_code']){
        if(strlen($_POST['package_code'])==13){
            $package_code=$_POST['package_code'];
        }else{
            $link[] = array('text' =>"返回重填", 'href'=>'package.php?act=edit&id=' . $_POST['id']);
            sys_msg("請輸入13位數字",0,$link);
        }
    }else{
        //條碼
        $sn="695".$GLOBALS['_CFG']['ent_code']."8888".str_repeat('0', 4 - strlen($_POST['id'])) . $_POST['id'];

        $m=getCheckCode($sn);
        $package_code=$sn.$m;
    }
    $fuwu = isset($_POST['fuwul']) ? 1 : 0;

    $info = array('package_price'=>$_POST['package_price'],'package_code'=>$package_code);
	if(isset($_POST['logo_t']) )
    {
    	
    	$sql = "UPDATE " . $ecs->table('goods_activity') . " SET cat_logo = '',cat_logo_webp = '' WHERE  act_id = '" . $_POST['id'] . "' ";
    	$db->query($sql);
    	@unlink(ROOT_PATH . DATA_DIR . '/catlogo/' .$_POST['logo_t']);//删除图片
		@unlink(ROOT_PATH . DATA_DIR . '/catlogo/' .$_POST['logo_t_webp']);//删除图片
    }
	$cat_logo = '';
	$cat_logo_webp = '';
	$cat_logo_tt = $_FILES['cat_logo'];
	$cat_logo_extension = strtolower(pathinfo($cat_logo_tt['name'], PATHINFO_EXTENSION));
	if ($cat_logo_extension === 'webp') {
		$img_name = basename($image->upload_image($cat_logo_tt,'catlogo','','jpg'));
    if($img_name)  $cat_logo = $img_name;
	$img_name_webp = basename($image->upload_image($cat_logo_tt,'catlogo','','webp'));
    if($img_name_webp)  $cat_logo_webp = $img_name_webp;
	}else
	{
		$img_name_webp = basename($image->upload_image($cat_logo_tt,'catlogo','','webp'));
    if($img_name_webp)  $cat_logo_webp = $img_name_webp;
		$img_name = basename($image->upload_image($cat_logo_tt,'catlogo','','jpg'));
    if($img_name)  $cat_logo = $img_name;
	
	}
	
	if(isset($_POST['package_name']))
			{
				$_POST['package_name'] = addslashes($_POST['package_name']);
			}
	if(isset($_POST['package_name_en']))
			{
				$_POST['package_name_en'] = addslashes($_POST['package_name_en']);
			}
	if(isset($_POST['desc']))
			{
				$_POST['desc'] = addslashes($_POST['desc']);
			}
	if(isset($_POST['desc_en']))
			{
				$_POST['desc_en'] = addslashes($_POST['desc_en']);
			}
	if(isset($_POST['keywords']))
			{
				$_POST['keywords'] = addslashes($_POST['keywords']);
			}
	if(isset($_POST['keywords_en']))
			{
				$_POST['keywords_en'] = addslashes($_POST['keywords_en']);
			}
	
    /* 更新数据 */
    $record = array('act_name' => $_POST['package_name'],
                    'act_name_en'=>$_POST['package_name_en'],
                    'start_time' => $_POST['start_time'],
                    'end_time' => $_POST['end_time'],
                    'act_desc' => $_POST['desc'],
                    'act_desc_en'=>$_POST['desc_en'],
					'keywords'=>$_POST['keywords'],
					'keywords_en'=>$_POST['keywords_en'],
                    'areaid' => $area_list,
					'cat_logo' => $cat_logo,
					'cat_logo_webp' => $cat_logo_webp,
                    'ext_info'=>serialize($info),
    				'fuwul'=>$fuwu
    );
    $db->autoExecute($ecs->table('goods_activity'), $record, 'UPDATE', "act_id = '" . $_POST['id'] . "' AND act_type = " . GAT_PACKAGE );
    $sql = "SELECT area_exchange_rate_id , symbol_left FROM ".$ecs->table('currencies') ." WHERE area_exchange_rate_id!=0 and area_exchange_rate_id is not null and default_currency=1";
    $area_ratelist = $db->getAll($sql);
    $package_id =$_POST['id'];
    foreach ($area_ratelist as $key=>$value)//默认地区店铺礼包价格
    {
    	$huili = $db->getOne("SELECT rate FROM ".$ecs->table('currencies')." WHERE symbol_left='".$value['symbol_left']."' and area_exchange_rate_id = 0");
    	$sqlarealist = "SELECT areaid FROM ".$ecs->table('area')." WHERE AreaExchangeRateId=".$value['area_exchange_rate_id'];
    	$areaid_list = $db->getAll($sqlarealist);
    	$price = round($_POST['package_price']*$huili);
    	//市场价和店售价
    	$checksql = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =0 AND price_type='package_price' and areaid_rate=".$value['area_exchange_rate_id']." AND hd_id=".$package_id;
    	$countcheck = $db->getOne($checksql);
    	if($countcheck)
    	{
    		 
    	}else
    	{
    		$price_list=array(
    				'goods_id' => 0,
    				'product_sn' => 0,
    				'num' => 0,
    				'price' => $price,
    				'price_type' => 'package_price',
    				'fen_cheng' => 0,
    				'fencheng_type' => 0,
    				'areaid' => 0,
    				'areaid_rate' => $value['area_exchange_rate_id'],
    				'price_code' => $value['symbol_left'],
    				'achievements' => 0,
    				'achievements_type' => 0,
    				'hd_id' => $package_id
    		);
    		$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
    	}
    	foreach ($areaid_list as $k=>$v)
    	{
    		//市场价和店售价
    		$checksql = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =0 AND price_type='package_price'  and  areaid_rate=".$value['area_exchange_rate_id']." AND hd_id=".$package_id." AND areaid=".$v['areaid'];
    		$countcheck = $db->getOne($checksql);
    		if($countcheck)
    		{
    
    		}else
    		{
    			$price_list=array(
    					'goods_id' => 0,
    					'product_sn' => 0,
    					'num' => 0,
    					'price' => $price,
    					'price_type' => 'package_price',
    					'fen_cheng' => 0,
    					'fencheng_type' => 0,
    					'areaid' => $v['areaid'],
    					'areaid_rate' => $value['area_exchange_rate_id'],
    					'price_code' => $value['symbol_left'],
    					'achievements' => 0,
    					'achievements_type' => 0,
    					'hd_id' => $package_id
    			);
    			$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
    		}
    	}
    }
    admin_log($_POST['package_name'],'edit','package');
    $link[] = array('text' => '設置地區價格', 'href'=>'package.php?act=edit_price&id='.$_POST['id']);
    $link[] = array('text' => $_LANG['back_list'], 'href'=>'package.php?act=list&' . list_link_postfix());
    sys_msg($_LANG['edit_succeed'],0,$link);
}

/*------------------------------------------------------ */
//-- 删除指定的活动
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'remove')
{
    check_authz_json('package_manage');

    $id = intval($_GET['id']);
	
	//刪除圖片-----------111//
	$sql ="select cat_logo,cat_logo_webp from ".$ecs->table('goods_activity') ." where act_id=".$id;
	$cat_img = $db->getRow($sql);
	if(isset($cat_img['cat_logo']))
		@unlink(ROOT_PATH . DATA_DIR . '/catlogo/' .$cat_img['cat_logo']);//删除图片
	if(isset($cat_img['cat_logo_webp']))
		@unlink(ROOT_PATH . DATA_DIR . '/catlogo/' .$cat_img['cat_logo_webp']);//删除图片
	//刪除圖片-----------//
    $exc->drop($id);

    $sql = "DELETE FROM " .$ecs->table('package_goods') .
            " WHERE package_id='$id'";
    $db->query($sql);

    //删除价格表数据

    $sql1 = 'DELETE FROM ' . $ecs->table('price_area') . " WHERE price_type='package_price' and hd_id = '$id'";

    $db->query($sql1);

    $url = 'package.php?act=query&' . str_replace('act=remove', '', $_SERVER['QUERY_STRING']);

    ecs_header("Location: $url\n");
    exit;
}

/*------------------------------------------------------ */
//-- 活动列表
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'list')
{
    $smarty->assign('ur_here',      $_LANG['14_package_list']);
    $smarty->assign('action_link',  array('text' => $_LANG['package_add'], 'href'=>'package.php?act=add'));

    $packages = get_packagelist();

    $smarty->assign('package_list', $packages['packages']);
    $smarty->assign('filter',       $packages['filter']);
    $smarty->assign('record_count', $packages['record_count']);
    $smarty->assign('page_count',   $packages['page_count']);

    $sort_flag  = sort_flag($packages['filter']);
    $smarty->assign($sort_flag['tag'], $sort_flag['img']);

    $smarty->assign('full_page',    1);
    assign_query_info();
    $smarty->display('package_list.htm');
}

/*------------------------------------------------------ */
//-- 查询、翻页、排序
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'query')
{
    $packages = get_packagelist();

    $smarty->assign('package_list', $packages['packages']);
    $smarty->assign('filter',       $packages['filter']);
    $smarty->assign('record_count', $packages['record_count']);
    $smarty->assign('page_count',   $packages['page_count']);

    $sort_flag  = sort_flag($packages['filter']);
    $smarty->assign($sort_flag['tag'], $sort_flag['img']);

    make_json_result($smarty->fetch('package_list.htm'), '',
        array('filter' => $packages['filter'], 'page_count' => $packages['page_count']));
}

/*------------------------------------------------------ */
//-- 编辑活动名称
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'edit_package_name')
{
    check_authz_json('package_manage');

    $id = intval($_POST['id']);
    $val = json_str_iconv(trim($_POST['val']));

    /* 检查活动重名 */
    $sql = "SELECT COUNT(*) ".
           " FROM " . $ecs->table('goods_activity').
           " WHERE act_type='" . GAT_PACKAGE . "' AND act_name='$val' AND act_id <> '$id'" ;
    if ($db->getOne($sql))
    {
        make_json_error(sprintf($_LANG['package_exist'],  $val));
    }

    $exc->edit("act_name='$val'", $id);
    make_json_result(stripslashes($val));
}
/*------------------------------------------------------ */
//-- 编辑活动價格
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'edit_package_price')
{
    check_authz_json('package_manage');

    $id = intval($_POST['id']);
    $val = $_POST['val'];

    $sql = "SELECT ext_info FROM " . $GLOBALS['ecs']->table('goods_activity') . " WHERE act_id='$id' AND act_type = " . GAT_PACKAGE;
    $package = $db->GetRow($sql);
    $row = unserialize($package['ext_info']);
    unset($package['ext_info']);
    if ($row)
    {
        foreach ($row as $key=>$vals)
        {
            $package[$key] = $vals;
        }
    }

    $info = array('package_price'=>$val, 'package_code'=>$package['package_code']);
    $ext_info=serialize($info);

    $exc->edit("ext_info='$ext_info'", $id);

    make_json_result($val);
}

/*------------------------------------------------------ */
//-- 编辑活动條形碼
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'edit_package_code')
{
    check_authz_json('package_manage');

    $id = intval($_POST['id']);
    $val = $_POST['val'];

    if(strlen($val)!=13){
        make_json_error("請確認是否13位數字");
    }

    $sql = "SELECT ext_info FROM " . $GLOBALS['ecs']->table('goods_activity') . " WHERE act_id='$id' AND act_type = " . GAT_PACKAGE;
    $package = $db->GetRow($sql);
    $row = unserialize($package['ext_info']);
    unset($package['ext_info']);
    if ($row)
    {
        foreach ($row as $key=>$vals)
        {
            $package[$key] = $vals;
        }
    }

    $info = array('package_price'=>$package['package_price'], 'package_code'=>$val);
    $ext_info=serialize($info);

    $exc->edit("ext_info='$ext_info'", $id);

    make_json_result($val);
}

/*------------------------------------------------------ */
//-- 搜索商品
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'search_goods')
{
    include_once(ROOT_PATH . 'includes/cls_json.php');
    $json = new JSON;

    $filters = $json->decode($_GET['JSON']);

    $arr = get_goods_list($filters);

    $opt = array();
    if($filters->goods_type == 1)
    {
        $string_g = "[商品]";
     }else 
     {
     	$string_g = "[货品]";
     }
    foreach ($arr AS $key => $val)
    {
    	
        $opt[$key] = array('value' => $val['goods_id'],
                        'text' => $val['goods_name'].$string_g,
                        'data' => $val['shop_price']);

        if($filters->goods_type == 1)
        {
        	$opt[$key]['products'] = '';
        }else
        {
        	$opt[$key]['products'] = get_good_products($val['goods_id']," AND areaid=0 and goods_attr_status=1 and  product_status=1 ");
        }
        
    }

    make_json_result($opt);
}

/*------------------------------------------------------ */
//-- 搜索商品，仅返回名称及ID
/*------------------------------------------------------ */

//elseif ($_REQUEST['act'] == 'get_goods_list')
//{
//    include_once(ROOT_PATH . 'includes/cls_json.php');
//    $json = new JSON;
//
//    $filters = $json->decode($_GET['JSON']);
//
//    $arr = get_goods_list($filters);
//
//    $opt = array();
//    foreach ($arr AS $key => $val)
//    {
//        $opt[$key] = array('value' => $val['goods_id'],
//                        'text' => $val['goods_name'],
//                        'data' => $val['shop_price']);
//
//        $opt[$key]['products'] = get_good_products($val['goods_id']);
//    }
//
//    make_json_result($opt);
//}

/*------------------------------------------------------ */
//-- 增加一个商品
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'add_package_goods')
{
    include_once(ROOT_PATH . 'includes/cls_json.php');
    $json = new JSON;

    check_authz_json('package_manage');

    $fittings   = $json->decode($_GET['add_ids']);
    $arguments  = $json->decode($_GET['JSON']);
    $package_id = $arguments[0];
    $number     = $arguments[1];

    foreach ($fittings AS $val)
    {
        $val_array = explode('_', $val);
        if (!isset($val_array[1]) || $val_array[1] <= 0)
        {
            $val_array[1] = 0;
        }

        $sql = "INSERT INTO " . $ecs->table('package_goods') . " (package_id, goods_id, product_id, goods_number, admin_id) " .
                "VALUES ('$package_id', '" . $val_array[0] . "', '" . $val_array[1] . "', '$number', '$_SESSION[admin_id]')";
        $db->query($sql, 'SILENT');
    }

    $arr = get_package_goods($package_id);
    $opt = array();

    foreach ($arr AS $val)
    {
        $opt[] = array('value'      => $val['g_p'],
                        'text'      => $val['goods_name'],
                        'data'      => '');
    }

    clear_cache_files();
    make_json_result($opt);
}

/*------------------------------------------------------ */
//-- 删除一个商品
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'drop_package_goods')
{
    include_once(ROOT_PATH . 'includes/cls_json.php');
    $json = new JSON;

    check_authz_json('package_manage');

    $fittings   = $json->decode($_GET['drop_ids']);
    $arguments  = $json->decode($_GET['JSON']);
    $package_id = $arguments[0];

    $goods  = array();
    $g_p    = array();
    foreach ($fittings AS $val)
    {
        $val_array = explode('_', $val);
        if (isset($val_array[1]) && $val_array[1] > 0)
        {
            $g_p['product_id'][] = $val_array[1];
            $g_p['goods_id'][] = $val_array[0];
        }
        else
        {
            $goods[] = $val_array[0];
        }
    }

    if (!empty($goods))
    {
        $sql = "DELETE FROM " .$ecs->table('package_goods') .
                " WHERE package_id='$package_id' AND " .db_create_in($goods, 'goods_id');
        if ($package_id == 0)
        {
            $sql .= " AND admin_id = '$_SESSION[admin_id]'";
        }
        $db->query($sql);
    }

    if (!empty($g_p))
    {
        $sql = "DELETE FROM " .$ecs->table('package_goods') .
                " WHERE package_id='$package_id' AND " .db_create_in($g_p['goods_id'], 'goods_id') . " AND " . db_create_in($g_p['product_id'], 'product_id');
        if ($package_id == 0)
        {
            $sql .= " AND admin_id = '$_SESSION[admin_id]'";
        }
        $db->query($sql);
    }

    $arr = get_package_goods($package_id);
    $opt = array();

    foreach ($arr AS $val)
    {
        $opt[] = array('value'      => $val['goods_id'],
                        'text'      => $val['goods_name'],
                        'data'      => '');
    }

    clear_cache_files();
    make_json_result($opt);
}

elseif ($_REQUEST['act'] == 'is_online')
{
	check_authz_json('goods_manage');

	$goods_id       = intval($_POST['id']);
	$on_sale        = intval($_POST['val']);


	
		if ($exc->edit("is_online = '$on_sale'" , $goods_id))
		{
			clear_cache_files();
			make_json_result($on_sale);
		}
	
}
/**
 * 获取活动列表
 *
 * @access  public
 *
 * @return void
 */
function get_packagelist()
{
    $result = get_filter();
    if ($result === false)
    {
        /* 查询条件 */
        $filter['keywords']   = empty($_REQUEST['keywords']) ? '' : trim($_REQUEST['keywords']);
        if (isset($_REQUEST['is_ajax']) && $_REQUEST['is_ajax'] == 1)
        {
            $filter['keywords'] = json_str_iconv($filter['keywords']);
        }
        $filter['sort_by']    = empty($_REQUEST['sort_by']) ? 'act_id' : trim($_REQUEST['sort_by']);
        $filter['sort_order'] = empty($_REQUEST['sort_order']) ? 'DESC' : trim($_REQUEST['sort_order']);

        $where = (!empty($filter['keywords'])) ? " AND act_name like '%". mysql_like_quote($filter['keywords']) ."%'" : '';

        $sql = "SELECT COUNT(*) FROM " . $GLOBALS['ecs']->table('goods_activity') .
               " WHERE act_type =" . GAT_PACKAGE . $where;
        $filter['record_count'] = $GLOBALS['db']->getOne($sql);

        $filter = page_and_size($filter);

        /* 获活动数据 */
        $sql = "SELECT act_id, act_name AS package_name,act_name_en AS package_name_en, start_time, end_time, is_finished, ext_info, areaid,is_online ".
               " FROM " . $GLOBALS['ecs']->table('goods_activity') .
               " WHERE act_type = " . GAT_PACKAGE . $where .
               " ORDER by $filter[sort_by] $filter[sort_order] LIMIT ". $filter['start'] .", " . $filter['page_size'];

        $filter['keywords'] = stripslashes($filter['keywords']);
        set_filter($filter, $sql);
    }
    else
    {
        $sql    = $result['sql'];
        $filter = $result['filter'];
    }

    $row = $GLOBALS['db']->getAll($sql);

    foreach ($row AS $key => $val)
    {
        $row[$key]['start_time'] = local_date($GLOBALS['_CFG']['time_format'], $val['start_time']);
        $row[$key]['end_time']   = local_date($GLOBALS['_CFG']['time_format'], $val['end_time']);
        $info = unserialize($row[$key]['ext_info']);
        unset($row[$key]['ext_info']);
        if ($info)
        {
            foreach ($info as $info_key => $info_val)
            {
                $row[$key][$info_key] = $info_val;
            }
        }
        $area=explode(",",$val['areaid']);
        $ar_list=array();
        foreach($area as $v){
            $sql="select areaname from ".$GLOBALS['ecs']->table('area')." where areaid =".$v;
            $ar_list[]=$GLOBALS['db']->getOne($sql);
        }
        $row[$key]['areaname']=implode(",",$ar_list);
    }

    $arr = array('packages' => $row, 'filter' => $filter, 'page_count' => $filter['page_count'], 'record_count' => $filter['record_count']);

    return $arr;
}

/**
 * 保存某礼包的商品
 * @param   int     $package_id
 * @return  void
 */
function handle_packagep_goods($package_id)
{
    $sql = "UPDATE " . $GLOBALS['ecs']->table('package_goods') . " SET " .
            " package_id = '$package_id' " .
            " WHERE package_id = '0'" .
            " AND admin_id = '$_SESSION[admin_id]'";
    $GLOBALS['db']->query($sql);
}

/*
 * 取得各店铺价格列表
 *  @param   int     $act_id    活動ID
 * @param   int     $area_rate_id    地區ID
 * @return   array
 */
function package_price($act_id, $area_rate_id = 0){
    $sql="select * from ".$GLOBALS['ecs']->table('price_area')." where price_type = 'package_price' and hd_id = ".$act_id;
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
    }
    $sql="select area_exchange_rate_id,area_name as name from ".$GLOBALS['ecs']->table('area_exchange_rate')."  order by area_exchange_rate_id";
    $area_rate_list = $GLOBALS['db']->getAll($sql);
    $all_list = array();
    foreach ($area_rate_list as $k=>$v)
    {
    
    	$sql="select symbol_left from ".$GLOBALS['ecs']->table('currencies')." where default_currency = 1 and area_exchange_rate_id = ".$v['area_exchange_rate_id'];
    	$symbol= $GLOBALS['db']->getOne($sql);
    
    	$area_rate_list[$k]['areaid'] = 0;
    	$area_rate_list[$k]['code'] = $symbol;
    	$all_list[] = $area_rate_list[$k];
    	$sql = "select areaname as name,areaid,AreaExchangeRateId as area_exchange_rate_id from ".$GLOBALS['ecs']->table('area')." WHERE AreaExchangeRateId='".$v['area_exchange_rate_id']."'  order by areaid ";
    	$area_list = $GLOBALS['db']->getAll($sql);
    
    	foreach ($area_list as $key=>$value)
    	{
    		$area_list[$key]['name'] = $area_list[$key]['name'].'('.$v['name'].')';
    		$area_list[$key]['code'] = $symbol;
    		$all_list[] = $area_list[$key];
    	}
    }
    foreach ($all_list as $k=>$v)
    {
    	foreach ($res as $key=>$value)
    	{
    		//print_r($v['area_exchange_rate_id'].'   '.$value['areaid_rate']);
    		//var_dump('<br/>');
    		if($v['area_exchange_rate_id'] == $value['areaid_rate'] && $v['areaid'] == $value['areaid'])
    
    		{
    			$res[$key]['area_exchange_rate_id'] = $value['areaid_rate'];
    			$res[$key]['code'] = $all_list[$k]['code'];
    			$all_list[$k] = $res[$key];
    		}
    	}
    }
    
    return $all_list;
}
/* 获取店铺名 */
function get_areaname($areaid){
    $sql="select areaname from ".$GLOBALS['ecs']->table('area')." where areaid = ".$areaid;

    return $GLOBALS['db']->getOne($sql);
}

?>