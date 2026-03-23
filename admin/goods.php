<?php

/**
 * ECSHOP 商品管理程序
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

require(dirname(__FILE__) . '/includes/init.php');
require_once(ROOT_PATH . 'includes/lib_goods.php');
require_once(ROOT_PATH . '/' . ADMIN_PATH . '/includes/lib_goods.php');
include_once(ROOT_PATH . '/includes/cls_image.php');
$image = new cls_image($_CFG['bgcolor']);
$exc = new exchange($ecs->table('goods'), $db, 'goods_id', 'goods_name');

/*------------------------------------------------------ */
//-- Ajax: 切換商品類型時取得屬性表單（必須最先處理，避免其他邏輯輸出影響 JSON）
//-- 新增商品時選「內衣」等類型會呼叫此接口
/*------------------------------------------------------ */
if (isset($_REQUEST['act']) && $_REQUEST['act'] == 'get_attr')
{
    header('Content-Type: application/json; charset=utf-8');
    check_authz_json('goods_manage');
    $goods_id   = isset($_GET['goods_id']) ? intval($_GET['goods_id']) : 0;
    $goods_type = isset($_GET['goods_type']) ? intval($_GET['goods_type']) : 0;
    $content    = build_attr_html($goods_type, $goods_id);
    make_json_result($content);
    exit;
}
if (isset($_REQUEST['act']) && $_REQUEST['act'] == 'get_edit_attr')
{
    header('Content-Type: application/json; charset=utf-8');
    check_authz_json('goods_manage');
    $goods_id   = isset($_GET['goods_id']) ? intval($_GET['goods_id']) : 0;
    $goods_type = isset($_GET['goods_type']) ? intval($_GET['goods_type']) : 0;
    $content    = build_attr_html_edit($goods_type, $goods_id);
    make_json_result($content);
    exit;
}

/*------------------------------------------------------ */
//-- 巢狀尺碼：依規格生成初稿列
/*------------------------------------------------------ */
if (isset($_REQUEST['act']) && $_REQUEST['act'] == 'nested_size_generate_draft')
{
    admin_priv('goods_manage');
    require_once ROOT_PATH . 'includes/lib_nested_size_goods.php';
    $goods_id = isset($_POST['goods_id']) ? (int) $_POST['goods_id'] : 0;
    $res = nested_size_goods_draft_generate($goods_id);
    if ($res === true) {
        $ok = isset($_LANG['nested_size_draft_ok']) ? $_LANG['nested_size_draft_ok'] : '巢狀尺碼初稿已生成';
        $back = isset($_LANG['edit_goods']) ? $_LANG['edit_goods'] : '返回編輯商品';
        sys_msg($ok, 0, array(array('href' => 'goods.php?act=edit&goods_id=' . $goods_id, 'text' => $back)));
    }
    sys_msg($res, 1);
}

/*------------------------------------------------------ */
//-- 商品列表，商品回收站
/*------------------------------------------------------ */

if ($_REQUEST['act'] == 'list' || $_REQUEST['act'] == 'trash')
{

    admin_priv('goods_manage');
    if(isset($_REQUEST['uselastfilter'])&&$_REQUEST['uselastfilter'])
    {
    	$smarty->assign('uselastfilter',      1);
    }else 
    {
    	$smarty->assign('uselastfilter',      0);
    }
    $areaname_list =  areaname_list();
    $cat_id = empty($_REQUEST['cat_id']) ? 0 : intval($_REQUEST['cat_id']);
    $code   = empty($_REQUEST['extension_code']) ? '' : trim($_REQUEST['extension_code']);
    $suppliers_id = isset($_REQUEST['suppliers_id']) ? (empty($_REQUEST['suppliers_id']) ? '' : trim($_REQUEST['suppliers_id'])) : '';
    $is_on_sale = isset($_REQUEST['is_on_sale']) ? ((empty($_REQUEST['is_on_sale']) && $_REQUEST['is_on_sale'] === 0) ? '' : trim($_REQUEST['is_on_sale'])) : '';

    $handler_list = array();
    $handler_list['virtual_card'][] = array('url'=>'virtual_card.php?act=card', 'title'=>$_LANG['card'], 'img'=>'icon_send_bonus.gif');
    $handler_list['virtual_card'][] = array('url'=>'virtual_card.php?act=replenish', 'title'=>$_LANG['replenish'], 'img'=>'icon_add.gif');
    $handler_list['virtual_card'][] = array('url'=>'virtual_card.php?act=batch_card_add', 'title'=>$_LANG['batch_card_add'], 'img'=>'icon_output.gif');

    if ($_REQUEST['act'] == 'list' && isset($handler_list[$code]))
    {
        $smarty->assign('add_handler',      $handler_list[$code]);
    }

    /* 供货商名 */
    $suppliers_list_name = suppliers_list_name();
    $suppliers_exists = 1;
    if (empty($suppliers_list_name))
    {
        $suppliers_exists = 0;
    }
    $page = empty($_REQUEST['page']) ? 1 : intval($_REQUEST['page']);
	// 在它后面添加：



    $smarty->assign('page', $page);
    $smarty->assign('is_on_sale', $is_on_sale);
    $smarty->assign('suppliers_id', $suppliers_id);
    $smarty->assign('suppliers_exists', $suppliers_exists);
    $smarty->assign('suppliers_list_name', $suppliers_list_name);
    $smarty->assign('suppliers_list_name_fc',$suppliers_list_name);
    unset($suppliers_list_name, $suppliers_exists);

    /* 模板赋值 */
    $goods_ur = array('' => $_LANG['01_goods_list'], 'virtual_card'=>$_LANG['50_virtual_card_list']);
    $ur_here = ($_REQUEST['act'] == 'list') ? $goods_ur[$code] : $_LANG['11_goods_trash'];
    $smarty->assign('ur_here', $ur_here);
    $smarty->assign('areaname_list',$areaname_list);
    $smarty->assign('areaname_list_sl',$areaname_list);
    $smarty->assign('area_shop_price',area_exchange_rate_list( ));
    $action_link = ($_REQUEST['act'] == 'list') ? add_link($code) : array('href' => 'goods.php?act=list', 'text' => $_LANG['01_goods_list']);
    $smarty->assign('action_link',  $action_link);
    $smarty->assign('code',     $code);
    $smarty->assign('cat_list',     cat_list(0, $cat_id));
    $smarty->assign('brand_list',   get_brand_list());
    $smarty->assign('rate_list',   get_rates_list());
    $smarty->assign('intro_list',   get_intro_list());
    $smarty->assign('lang',         $_LANG);
    $smarty->assign('list_type',    $_REQUEST['act'] == 'list' ? 'goods' : 'trash');
    $smarty->assign('use_storage',  empty($_CFG['use_storage']) ? 0 : 1);

    $suppliers_list = suppliers_list_info(' is_check = 1 ');
    $suppliers_list_count = count($suppliers_list);
    $smarty->assign('suppliers_list', ($suppliers_list_count == 0 ? 0 : $suppliers_list)); // 取供货商列表


    $goods_list = goods_list($_REQUEST['act'] == 'list' ? 0 : 1, ($_REQUEST['act'] == 'list') ? (($code == '') ? 1 : 0) : -1);

    $smarty->assign('goods_list',   $goods_list['goods']);
    $page_jump_html = '

<div class="page-jump"  style="float: right; margin: 8px 20px 8px 0;">
    到第 <input type="text" id="page_jump_input" size="3" value="' . $page . '" />
    <input type="button" value="跳转" onclick="var p=document.getElementById(\'page_jump_input\').value;listTable.gotoPage(p)" />
    页，共 ' . $goods_list['page_count'] . ' 页
</div>';
$smarty->assign('page_jump', $page_jump_html);
    //var_dump($goods_list['goods']);
    $smarty->assign('filter',       $goods_list['filter']);
    $smarty->assign('record_count', $goods_list['record_count']);
    $smarty->assign('page_count',   $goods_list['page_count']);
    $smarty->assign('full_page',    1);

    /* 排序标记 */
    $sort_flag  = sort_flag($goods_list['filter']);
    $smarty->assign($sort_flag['tag'], $sort_flag['img']);

    /* 获取商品类型存在规格的类型 */
    $specifications = get_goods_type_specifications();
    $smarty->assign('specifications', $specifications);

    /*获取按商品的现金卷*/
    $sql = "SELECT * FROM " .$GLOBALS['ecs']->table('bonus_type'). " where send_type in (1,4) ORDER BY type_id";
    $bonus_list = $db->getAll($sql);
    $smarty->assign('bouns_list',   $bonus_list);
    $bn_list=array();
    foreach($bonus_list as $vb){
        if($vb['send_type']==4){
            $bn_list[$vb['type_id']]=$vb['type_name'].$vb['type_money']."%";
        }else{
            $bn_list[$vb['type_id']]=$vb['type_name'].$vb['type_money'];
        }
    }
    $volume_price_list = array('0'=>array('number'=>'','price'=>''));
    $smarty->assign('volume_price_list', $volume_price_list);
    $smarty->assign('bn_list',   $bn_list);//搜索選項
    /* 显示商品列表页面 */
    assign_query_info();
    $htm_file = ($_REQUEST['act'] == 'list') ?
        'goods_list.htm' : (($_REQUEST['act'] == 'trash') ? 'goods_trash.htm' : 'group_list.htm');
    $smarty->display($htm_file);
}
elseif($_REQUEST['act'] == 'sear_order'){//指定屬性商品價格列表
	if(empty($_GET['sear_name']))
	{
		$res['error'] = 1;
		$res['error_mes'] = '請輸入搜索條件';
		make_json_result($res);
	}else
	{
		
	require_once(ROOT_PATH . 'includes/lib_main.php');
	$sear_name = $_GET['sear_name'];
	
	$sql = "select  g.goods_name,p.product_id, p.goods_id ,p.product_sn,p.goods_attr,p.product_sn_code  from ".$ecs->table('products').' as p ,'.$ecs->table('goods').' as g '.
			" where g.goods_id=p.goods_id and  g.is_delete=0 and p.areaid=0 and (g.goods_sn like '%".$sear_name."%' or g.goods_name like '%".$sear_name."%' or 
			p.product_sn_code like '".$sear_name."')  order by p.goods_id ,p.product_id  ";
	$pr_list = $GLOBALS['db']->getAll($sql);
	$goods_p = 1;
	$goods_id = 0;
	//111111111111111111111111
	foreach($pr_list as $key=>$value)
	{
		
		if($value['goods_id']==$pr_list[0]['goods_id'])
		{
			$goods_id = $value['goods_id'];
		}else
		{
			$goods_p = 0;
			
		}
		
		if(!empty($value['goods_attr']))
		{
			$goods_attr = str_replace('|', ',', $value['goods_attr']);
			
			$sql = "select attr_value from ".$ecs->table('goods_attr')." where goods_attr_id in(".$goods_attr.")";
			$goods_attr_list = $GLOBALS['db']->getAll($sql);
			$goods_attrs = '';
			foreach($goods_attr_list as $k=>$v)
			{
				$goods_attrs = $goods_attrs.$v['attr_value'].'  /  ';
			}
			$goods_attrs = substr($goods_attrs, 0, -3);
			$pr_list[$key]['goods_attr'] = $goods_attrs;
			$pr_list[$key]['shop_price'] = get_final_price_new($value['goods_id'], 1, true, $goods_attr,4,$value['product_sn']);
		}
	}
	if($goods_p==1)//只有一个商品ID 把属性传出去
	{
		$attr_list = get_goods_properties($goods_id);
		$selectstring = '<input type="hidden" name="goods_idattr" id="goods_idattr" value="'.$goods_id.'"/>';
		$attr_string = '';
		foreach($attr_list['spe'] as $key=>$value)//属性列表
		{
			$attr_string = $value['attr_id'].','.$attr_string;
			$selectstring = $selectstring.'<select name="attr_type'.$value['attr_id'].'" >
			<option value="0">全部</option>';
			
			foreach($value['values'] as $k=>$v)
			{
				$selectstring = $selectstring.'<option value="'.$v['id'].'">'.$v['label']."</option>";
			}
			$selectstring = $selectstring.'</select>';
		}
		$attr_string = substr($attr_string, 0, -1);
		$smarty->assign('goods_list',   $pr_list);
	$smarty->assign('full_page',    0);
	make_json_result($smarty->fetch('area_rate_listss.htm'), '',
            array('attr_list' => $selectstring,'attr_string'=>$attr_string));
	}else
	{
		$smarty->assign('goods_list',   $pr_list);
	$smarty->assign('full_page',    0);
	make_json_result($smarty->fetch('area_rate_listss.htm'), '',
            array());
	}
	
	
	}
}
elseif($_REQUEST['act'] == 'sear_orders'){//指定屬性商品價格列表
	if(empty($_GET['sear_name']))
	{
		$res['error'] = 1;
		$res['error_mes'] = '請輸入搜索條件';
		make_json_result($res);
	}else
	{
		
	require_once(ROOT_PATH . 'includes/lib_main.php');
	$sear_name = $_GET['sear_name'];
	
	$sql = "select p.* from ".$ecs->table('attr_discount_price').' as p,'.$ecs->table('goods').' as g '.
			" where g.goods_id=p.goods_id and   (g.goods_sn like '%".$sear_name."%' or g.goods_name like '%".$sear_name."%'or p.product_sn like '%".$sear_name."%' or 
			p.product_sn_code like '".$sear_name."')  order by p.goods_id ,p.pid  ";
			
	$pr_list = $GLOBALS['db']->getAll($sql);
	$goods_p = 1;
	$goods_id = 0;
	//111111111111111111111111
	foreach($pr_list as $key=>$value)
	{
		
		if($value['goods_id']==$pr_list[0]['goods_id'])
		{
			$goods_id = $value['goods_id'];
		}else
		{
			$goods_p = 0;
			
		}
		
		if(!empty($value['goods_attr']))
		{
			$goods_attr = str_replace('|', ',', $value['goods_attr']);
			
			$sql = "select attr_value from ".$ecs->table('goods_attr')." where goods_attr_id in(".$goods_attr.")";
			$goods_attr_list = $GLOBALS['db']->getAll($sql);
			$goods_attrs = '';
			foreach($goods_attr_list as $k=>$v)
			{
				$goods_attrs = $goods_attrs.$v['attr_value'].'  /  ';
			}
			$goods_attrs = substr($goods_attrs, 0, -3);
			$pr_list[$key]['goods_attr'] = $goods_attrs;
			$pr_list[$key]['shop_price'] = get_final_price_new($value['goods_id'], 1, true, $goods_attr,4,$value['product_sn']);
		}
	}
	if($goods_p==1)//只有一个商品ID 把属性传出去
	{
		$attr_list = get_goods_properties($goods_id);
		$selectstring = '<input type="hidden" name="goods_idattr" id="goods_idattr" value="'.$goods_id.'"/>';
		$attr_string = '';
		foreach($attr_list['spe'] as $key=>$value)//属性列表
		{
			$attr_string = $value['attr_id'].','.$attr_string;
			$selectstring = $selectstring.'<select name="attr_type'.$value['attr_id'].'" >
			<option value="0">全部</option>';
			
			foreach($value['values'] as $k=>$v)
			{
				$selectstring = $selectstring.'<option value="'.$v['id'].'">'.$v['label']."</option>";
			}
			$selectstring = $selectstring.'</select>';
		}
		$attr_string = substr($attr_string, 0, -1);
		$smarty->assign('goods_list',   $pr_list);
	$smarty->assign('full_page',    0);
	make_json_result($smarty->fetch('area_rate_lists.htm'), '',
            array('attr_list' => $selectstring,'attr_string'=>$attr_string));
	}else
	{
		$smarty->assign('goods_list',   $pr_list);
	$smarty->assign('full_page',    0);
	make_json_result($smarty->fetch('area_rate_lists.htm'), '',
            array());
	}
	
	
	}
}

elseif ($_REQUEST['act'] == 'batchs')//貨品優惠價批量操作
{
	$goods_id = !empty($_POST['checkboxes']) ? join(',', $_POST['checkboxes']) : 0;
	
	if(!isset($_POST['type'] ))
	{
		$type='button_hide';
	}else
	{
		$type = $_POST['type'];
	}
	if($goods_id==0)
	{
		sys_msg('請勾選ID', 1, array(), false);
	}
	if(isset($type)&&$type=='button_hide')
	{
	if(isset($_POST['sear_price']))
	{
		$sear_price = $_POST['sear_price'];
		$sql = "select g.goods_name, p.goods_id ,p.product_sn,p.goods_attr,p.product_sn_code
		from ".$ecs->table('products')." as p, ".$ecs->table('goods')." as g 
		where p.goods_id=g.goods_id and  p.areaid = 0 and p.product_sn in(".$goods_id.") ";
		$attr_list = $db->getAll($sql);
		foreach($attr_list as $key=>$value)
		{

		$price_list=array(
					'goods_id' => $value['goods_id'],
					'product_sn' => $value['product_sn'],
					'goods_name' => $value['goods_name'],
					'goods_attr' => $value['goods_attr'],
					'product_sn_code' => $value['product_sn_code'],
					'attr_dis_price' => $sear_price
			);
			$sql = " select count(*) from ".$ecs->table('attr_discount_price')." where product_sn=".$value['product_sn'];
			$pdcz = $db->getOne($sql);
			if($pdcz)
			{
				$sql = "UPDATE " . $GLOBALS['ecs']->table('attr_discount_price') . " set attr_dis_price=".$sear_price." where product_sn = '".$value['product_sn']."'  ";
				$GLOBALS['db']->query($sql);

			}else
			{
				
				$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('attr_discount_price'), $price_list, 'INSERT');
			}
			
		}
	}
	$link[] = array('href' => 'goods.php?act=list_tt', 'text' => '返回列表頁');
	sys_msg('添加價格列表成功', 0, $link);
	}elseif(isset($type)&&$type=='button_remove')//批量删除
	{
		 $sql = "DELETE FROM " . $ecs->table('attr_discount_price') . " WHERE product_sn in(".$goods_id.")";
			$db->query($sql);
		$link[] = array('href' => 'goods.php?act=list_t', 'text' => '返回列表頁');
		sys_msg('删除成功', 0, $link);
	}
}
elseif ($_REQUEST['act'] == 'edit_goods_attr')
{
    check_authz_json('goods_manage');

    $product_sn = intval($_POST['id']);
    $attr_dis_price = json_str_iconv(trim($_POST['val']));

	$sql = " select count(*) from ".$ecs->table('attr_discount_price')." where product_sn=".$product_sn;
			$pdcz = $db->getOne($sql);
			if($pdcz)
			{
				$sql = "UPDATE " . $GLOBALS['ecs']->table('attr_discount_price') . " set attr_dis_price=".$attr_dis_price." where product_sn = '".$product_sn."'  ";
				$GLOBALS['db']->query($sql);

			}else
			{
				$sql = "select g.goods_name, p.goods_id ,p.product_sn,p.goods_attr,p.product_sn_code
		from ".$ecs->table('products')." as p, ".$ecs->table('goods')." as g 
		where p.goods_id=g.goods_id and  p.areaid = 0 and p.product_sn in(".$product_sn.") ";
		$attr_list = $db->getAll($sql);
				foreach($attr_list as $key=>$value)
			{

			$price_list=array(
						'goods_id' => $value['goods_id'],
						'product_sn' => $value['product_sn'],
						'goods_name' => $value['goods_name'],
						'goods_attr' => $value['goods_attr'],
						'product_sn_code' => $value['product_sn_code'],
						'attr_dis_price' => $attr_dis_price
				);
					$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('attr_discount_price'), $price_list, 'INSERT');
			}
		}
	
    /* 检查是否重复 */
    make_json_result(stripslashes($attr_dis_price));
}
elseif($_REQUEST['act'] == 'list_t'){
	admin_priv('goods_manage');
	/* 模板赋值 */
    $smarty->assign('ur_here',     '屬性商品價格列表');
    $smarty->assign('full_page',   1);
	$action_link = ($_REQUEST['act'] == 'list') ? add_link($code) : array('href' => 'goods.php?act=list_tt', 'text' => '增加屬性商品價格');
    $smarty->assign('action_link',  $action_link);
	
		$filter = array();
		require_once(ROOT_PATH . 'includes/lib_main.php');
		
		$pr_lists = get_attr_pricelist();
		$pr_list = $pr_lists['arr'];
		$page = empty($_REQUEST['page']) ? 1 : intval($_REQUEST['page']);
    $smarty->assign('page', $page);
		$smarty->assign('filter',          $pr_lists['filter']);
		$smarty->assign('record_count',    $pr_lists['record_count']);
		$smarty->assign('page_count',      $pr_lists['page_count']);
		
		
		foreach($pr_list as $key=>$value)
			{
		if(!empty($value['goods_attr']))
		{
			$goods_attr = str_replace('|', ',', $value['goods_attr']);
			
			$sql = "select attr_value from ".$ecs->table('goods_attr')." where goods_attr_id in(".$goods_attr.")";
			$goods_attr_list = $GLOBALS['db']->getAll($sql);
			$goods_attrs = '';
			foreach($goods_attr_list as $k=>$v)
			{
				$goods_attrs = $goods_attrs.$v['attr_value'].'  /  ';
			}
			$goods_attrs = substr($goods_attrs, 0, -3);
			$pr_list[$key]['goods_attr'] = $goods_attrs;
			$pr_list[$key]['shop_price'] = get_final_price_new($value['goods_id'], 1, true, $goods_attr,4,$value['product_sn']);
		}
			}
		
		//$smarty->assign('rate_list',  get_role_list());
		
		$smarty->assign('goods_list',   $pr_list);
		/* 显示页面 */
		if(isset($_REQUEST['pan']))
		{
			
			$smarty->assign('full_page',   0);
			 make_json_result($smarty->fetch('area_rate_lists.htm'), '',
        array('filter' => $pr_lists['filter'], 'page_count' => $pr_lists['page_count']));
		}else
		{
			assign_query_info();
			$smarty->display('area_rate_lists.htm');
		}
		
    
}
elseif($_REQUEST['act'] == 'list_tt'){
	admin_priv('goods_manage');
	/* 模板赋值 */
    $smarty->assign('ur_here',     '增加屬性商品價格');
	$action_link = ($_REQUEST['act'] == 'list') ? add_link($code) : array('href' => 'goods.php?act=list_t', 'text' => '返回列表查看');
    $smarty->assign('action_link',  $action_link);
    $smarty->assign('full_page',   1);
	$page = empty($_REQUEST['page']) ? 1 : intval($_REQUEST['page']);
    $smarty->assign('page', $page);
	if(isset($_GET['update_t'])&&$_GET['update_t']==1)//提交数据
	{
		require_once(ROOT_PATH . 'includes/lib_main.php');
		$sear_name = $_GET['sear_name'];
		$goods_id = $_GET['goods_idattr'];
		$sql = "select attr_id from ".$ecs->table('goods_attr')." where goods_id=".$goods_id." GROUP BY attr_id";
		$attr_list = $db->getAll($sql);
		$sql = "select g.goods_name,p.product_id, p.goods_id ,p.product_sn,p.goods_attr,p.product_sn_code
		from ".$ecs->table('products')." as p, ".$ecs->table('goods')." as g
		where p.goods_id=g.goods_id and p.goods_id =".$goods_id." and p.areaid = 0 ";
		$tiaojian = '';
		foreach($attr_list as $key=>$value)
		{
			$attr_type_n = 'attr_type'.$value['attr_id'];
			if(isset($_GET[$attr_type_n])&&$_GET[$attr_type_n]<>0)
			{
				$tiaojian = $tiaojian." and FIND_IN_SET(".$_GET[$attr_type_n].",REPLACE(p.goods_attr,'|',',') ) ";
			}
		}
		$sql = $sql.$tiaojian;
		$pr_list = $GLOBALS['db']->getAll($sql);
	$goods_p = 1;
	$goods_id = 0;
	//111111111111111111111111
	foreach($pr_list as $key=>$value)
	{
		
		if($value['goods_id']==$pr_list[0]['goods_id'])
		{
			$goods_id = $value['goods_id'];
		}else
		{
			$goods_p = 0;
			
		}
		
		if(!empty($value['goods_attr']))
		{
			$goods_attr = str_replace('|', ',', $value['goods_attr']);
			
			$sql = "select attr_value from ".$ecs->table('goods_attr')." where goods_attr_id in(".$goods_attr.")";
			$goods_attr_list = $GLOBALS['db']->getAll($sql);
			$goods_attrs = '';
			foreach($goods_attr_list as $k=>$v)
			{
				$goods_attrs = $goods_attrs.$v['attr_value'].'  /  ';
			}
			$goods_attrs = substr($goods_attrs, 0, -3);
			$pr_list[$key]['goods_attr'] = $goods_attrs;
			$pr_list[$key]['shop_price'] = get_final_price_new($value['goods_id'], 1, true, $goods_attr,4,$value['product_sn']);
		}
	}
	$smarty->assign('goods_list',   $pr_list);
	$smarty->assign('full_page',    0);
	assign_query_info();
	make_json_result($smarty->fetch('area_rate_listss.htm'), '',
            array());
	
	}else if(isset($_GET['update_t'])&&$_GET['update_t']==2)//提交数据
	{
		require_once(ROOT_PATH . 'includes/lib_main.php');
		$sear_name = $_GET['sear_name'];
		$goods_id = $_GET['goods_idattr'];
		$sql = "select attr_id from ".$ecs->table('goods_attr')." where goods_id=".$goods_id." GROUP BY attr_id";
		$attr_list = $db->getAll($sql);
		$sql = "select p.*
		from ".$ecs->table('attr_discount_price')." as p, ".$ecs->table('goods')." as g
		where p.goods_id=g.goods_id ";
		$tiaojian = '';
		foreach($attr_list as $key=>$value)
		{
			$attr_type_n = 'attr_type'.$value['attr_id'];
			if(isset($_GET[$attr_type_n])&&$_GET[$attr_type_n]<>0)
			{
				$tiaojian = $tiaojian." and FIND_IN_SET(".$_GET[$attr_type_n].",REPLACE(p.goods_attr,'|',',') ) ";
			}
		}
		$sql = $sql.$tiaojian;
		$pr_list = $GLOBALS['db']->getAll($sql);
	$goods_p = 1;
	$goods_id = 0;
	//111111111111111111111111
	foreach($pr_list as $key=>$value)
	{
		
		if($value['goods_id']==$pr_list[0]['goods_id'])
		{
			$goods_id = $value['goods_id'];
		}else
		{
			$goods_p = 0;
			
		}
		
		if(!empty($value['goods_attr']))
		{
			$goods_attr = str_replace('|', ',', $value['goods_attr']);
			
			$sql = "select attr_value from ".$ecs->table('goods_attr')." where goods_attr_id in(".$goods_attr.")";
			$goods_attr_list = $GLOBALS['db']->getAll($sql);
			$goods_attrs = '';
			foreach($goods_attr_list as $k=>$v)
			{
				$goods_attrs = $goods_attrs.$v['attr_value'].'  /  ';
			}
			$goods_attrs = substr($goods_attrs, 0, -3);
			$pr_list[$key]['goods_attr'] = $goods_attrs;
			$pr_list[$key]['shop_price'] = get_final_price_new($value['goods_id'], 1, true, $goods_attr,4,$value['product_sn']);
		}
	}
	$smarty->assign('goods_list',   $pr_list);
	$smarty->assign('full_page',    0);
	assign_query_info();
	make_json_result($smarty->fetch('area_rate_lists.htm'), '',
            array());
	
	}
	else
	{
		require_once(ROOT_PATH . 'includes/lib_main.php');
		$sql = "select * from ".$ecs->table('attr_discount_price')." order by pid  desc";
		$pr_list = $GLOBALS['db']->getAll($sql);
		foreach($pr_list as $key=>$value)
			{
		if(!empty($value['goods_attr']))
		{
			$goods_attr = str_replace('|', ',', $value['goods_attr']);
			
			$sql = "select attr_value from ".$ecs->table('goods_attr')." where goods_attr_id in(".$goods_attr.")";
			$goods_attr_list = $GLOBALS['db']->getAll($sql);
			$goods_attrs = '';
			foreach($goods_attr_list as $k=>$v)
			{
				$goods_attrs = $goods_attrs.$v['attr_value'].'  /  ';
			}
			$goods_attrs = substr($goods_attrs, 0, -3);
			$pr_list[$key]['goods_attr'] = $goods_attrs;
			$pr_list[$key]['shop_price'] = get_final_price_new($value['goods_id'], 1, true, $goods_attr,4,$value['product_sn']);
		}
			}
		if(isset($list['filter']))
		$smarty->assign('filter',      $list['filter']);
		//$smarty->assign('rate_list',  get_role_list());
		if(isset($list['filter']))
		{
			$sort_flag  = sort_flag($list['filter']);
			$smarty->assign($sort_flag['tag'], $sort_flag['img']);
		}	
		//$smarty->assign('goods_list',   $pr_list);
		/* 显示页面 */
    assign_query_info();
    $smarty->display('area_rate_listss.htm');
	}
    
	
}


elseif($_REQUEST['act'] == 'insert_ck'){//商品转移库存
$sql = "SELECT goods_id FROM `ecs_goods` where goods_sn in('00061363', '00062298','0006476','0006610','0006727','0006756','0006757','0006875','0024412','0024413','0024414','0024416','0034410','0034411','MY2019001','MY2019002','MY2019003','MY2019004','MY2019005','MY2019006')";
$alllist = $db->getAll($sql);
foreach($alllist as $key=>$value)
{
	$sql = "SELECT sum(product_number) as product_number, product_sn FROM `ecs_products` where goods_id=".$value['goods_id']." and areaid in(6,12) group by product_sn ";
	$p_list = $db->getAll($sql);
	foreach($p_list as $k=>$v)
	{
		$sql = "UPDATE " . $GLOBALS['ecs']->table('products') . " set product_number=".$v['product_number']." where product_sn = '".$v['product_sn']."' and areaid=6 ";
		echo $sql."<br/>";
		$GLOBALS['db']->query($sql);
		$sql = "UPDATE " . $GLOBALS['ecs']->table('products') . " set product_number=0 where product_sn = '".$v['product_sn']."' and areaid=12 ";
		$GLOBALS['db']->query($sql);
	}
}
echo 11111111111111;die;
}
elseif($_REQUEST['act'] == 'insert_twhkd'){//商品關聯台灣香港版本
	$sql = "select * from ".$ecs->table('goods')." where area_shop_price like '%7%' ";
	$alllist = $db->getAll($sql);
	foreach ($alllist as $key=>$value)
	{
		$sql = "UPDATE " . $GLOBALS['ecs']->table('goods') . " set area_shop_price='".$value['area_shop_price'].',9'."' where goods_id = ".$value['goods_id'];
		$GLOBALS['db']->query($sql);
		$sql = "select * from ".$ecs->table('price_area')." WHERE goods_id=".$value['goods_id']." and areaid_rate=4 and areaid=0 ";
		$price_hk = $db->getAll($sql);
		foreach ($price_hk as $k=>$v)
		{
			$price_list=array(
					'goods_id' => $v['goods_id'],
					'product_sn' => $v['product_sn'],
					'num' => $v['num'],
					'price' => $v['price'],
					'price_type' => $v['price_type'],
					'fen_cheng' => $v['fen_cheng'],
					'fencheng_type' => $v['fencheng_type'],
					'areaid' => 0,
					'areaid_rate' => 9,
					'price_code' => $v['price_code'],
					'achievements' => $v['achievements'],
					'achievements_type' => $v['achievements_type'],
					'hd_id' => $v['hd_id']
			);
			$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
		}
	}
	echo 1111111111111;exit;
}
elseif($_REQUEST['act'] == 'insert_pro_test'){//检查商品店铺间价格差异
	$goods_id = empty($_GET['goods_id'])? 0 : intval($_GET['goods_id']);
	$sql = "select goods_id from ".$ecs->table('goods')." where goods_id > ".$goods_id;
	$goods_id = $GLOBALS['db']->getOne($sql);
	
	if(empty($goods_id)){
		make_json_error('补全完成');
	}
	$res['goods_id'] = $goods_id;
	$sql = "select * from ".$ecs->table('price_area')." WHERE goods_id=".$goods_id." and areaid=0 and price_type='shop_price' and areaid_rate in(1,4) ORDER BY areaid_rate desc";
	$list = $db->getAll($sql);
	$count = count($list);
	$res['hk'] = '';
	$res['cj'] = '';
	if($count!=2)
	{
		$res['count'] = '<span style="color:red">没设置价格</span>';
	}else 
	{
		$hk = $list[0]['price'];
		$am = $list[1]['price'];
		$cj = $am-$hk;
		if($am!=0&&$hk!=0)
		{
		if($am>$hk)
		{
			$cj = ($am-$hk)/$hk;
			if($cj>0.04)
			{
				$cj = $cj*100;
				$res['cj'] = '<span style="color:red">差價大於'.$cj.'%</span>';
			}
			
		}
		if($hk>$am)
		{
			$cj = ($hk-$am)/$am;
			if($cj>0.04)
			{
				$res['cj'] = '<span style="color:red">差價大於4%</span>';
			}
			$res['hk'] = '<span style="color:blue">香港价格大于澳门</span>';
		}
		$res['count'] = '设置价格';
		}else 
		{
			$res['count'] = '<span style="color:red">有個地區設置價格為0</span>';
		}
		
	}
	
	make_json_result($res);
}elseif($_REQUEST['act'] == 'insert_pro_test2'){//检查商品店铺间价格差异
	$goods_id = empty($_GET['goods_id'])? 0 : intval($_GET['goods_id']);
	$sql = "select goods_id from ".$ecs->table('goods')." where goods_id > ".$goods_id;
	$goods_id = $GLOBALS['db']->getOne($sql);
	
	if(empty($goods_id)){
		make_json_error('补全完成');
	}
	$res['goods_id'] = $goods_id;
	//11111111111111111111111
	$sql = "select * from ".$ecs->table('products')." where goods_id=".$goods_id."  group by product_sn_code ";
	$code_list = $db->getAll($sql);
	foreach ($code_list as $key=>$value)
	{
		set_sale($value['product_sn_code']);
	}
	
	make_json_result($res);
}


elseif($_REQUEST['act'] == 'update_online_sale'){
    $goods_id = empty($_GET['goods_id'])? 0 : intval($_GET['goods_id']);
    $sql = "select goods_id from ".$ecs->table('goods')." where goods_id > ".$goods_id;
    $goods_id = $GLOBALS['db']->getOne($sql);

    if(empty($goods_id)){
        make_json_error('完成');
    }
    $res['goods_id'] = $goods_id;
    
    online_goods($goods_id);

    $res['count'] = '更新完成';

    make_json_result($res);
}


elseif($_REQUEST['act'] == 'get_goods_attr_status_n'){
    $sql = "select p.product_id from ".$GLOBALS['ecs']->table('products')." as p,".$GLOBALS['ecs']->table('products_bak')." as pb where p.product_id=pb.product_id and p.goods_attr_status<>pb.goods_attr_status and p.goods_attr_status=0" ;
    $pl = $GLOBALS['db']->getAll($sql);
    $p=array();
    foreach($pl as $v){
        $p[]=$v['product_id'];
    }
    $pt = implode(',',$p);

    $sql = "update ".$GLOBALS['ecs']->table('products')." set goods_attr_status=1 where product_id in ($pt)";
    $db->query($sql);
}


/*------------------------------------------------------ */
//-- 商品價格頁面
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'add_price')
{

    include_once(ROOT_PATH . 'includes/fckeditor/fckeditor.php'); // 包含 html editor 类文件


    $code = empty($_REQUEST['extension_code']) ? '' : trim($_REQUEST['extension_code']);
    $area_rate_id = empty($_REQUEST['area_exchange'])? 0 : intval($_REQUEST['area_exchange']);
    $code=$code=='virual_card' ? 'virual_card': '';
    if ($code == 'virual_card')
    {
        admin_priv('virualcard'); // 检查权限
    }
    else
    {
        admin_priv('goods_manage'); // 检查权限
    }
    if($area_rate_id > 0)
    {
        $sql = "select areaid, areaname from ".$ecs->table('area')." where AreaExchangeRateId = ".$area_rate_id;
        $res = $db->getAll($sql);
        $smarty->assign('area_list',$res);
        $smarty->assign('area_list_d',$res);
    }
    /* 商品信息 */
    $sql = "SELECT * FROM " . $ecs->table('goods') . " WHERE goods_id = '$_REQUEST[goods_id]'";
    $goods = $db->getRow($sql);
    /*单选店铺或地区*/
    if(isset($_REQUEST['radio_area']))
    {

        //店售價
        $shop_price_area = price_area_list(" WHERE price_type='shop_price' AND areaid='".$_REQUEST['radio_area']."' AND areaid_rate='$area_rate_id' AND goods_id = '$_REQUEST[goods_id]'");

        //網路售價
        $wangluo_price_area = price_area_list(" WHERE price_type='wangluo_price' AND areaid='".$_REQUEST['radio_area']."' AND areaid_rate='$area_rate_id' AND goods_id = '$_REQUEST[goods_id]'");
        //市场价
        $market_price_area = price_area_list(" WHERE price_type='market_price' AND areaid='".$_REQUEST['radio_area']."' AND areaid_rate='$area_rate_id' AND goods_id = '$_REQUEST[goods_id]'");

        //促销价
        $promote_price_area = price_area_list(" WHERE price_type='promote_price' AND areaid='".$_REQUEST['radio_area']."' AND areaid_rate='$area_rate_id' AND goods_id = '$_REQUEST[goods_id]'");
        //贈送消費積分數
        $give_integral_area = price_area_list(" WHERE price_type='give_integral' AND areaid='".$_REQUEST['radio_area']."' AND areaid_rate='$area_rate_id' AND goods_id = '$_REQUEST[goods_id]'");
        //贈送等級積分數
        $rank_integral_area = price_area_list(" WHERE price_type='rank_integral' AND areaid='".$_REQUEST['radio_area']."' AND areaid_rate='$area_rate_id' AND goods_id = '$_REQUEST[goods_id]'");
        //積分購買金額
        $integral_area1 = price_area_list(" WHERE price_type='integral' AND areaid='".$_REQUEST['radio_area']."' AND areaid_rate='$area_rate_id' AND goods_id = '$_REQUEST[goods_id]'");
        if($_REQUEST['radio_area'] ==0)
        {
            $smarty->assign('dqarea','checked="checked"');
        }else
        {
            $smarty->assign('areadx',$_REQUEST['radio_area']);
        }
    }
    /*单选店铺或地区*/
    $gmtime = gmtime();
    /*团购操作*/
    $tsql = "SELECT act_id FROM ".$ecs->table('goods_activity').' WHERE goods_id='.$_REQUEST['goods_id']." AND end_time >= '$gmtime'";
    $tlist = $db->getAll($tsql);
    $tmes_list = array();
    foreach ($tlist as $k=>$v)
    {
        $tmes_list[$k] = group_buy_info($v['act_id']);
    }
    if(empty($tlist))
    {
        $tmes_list = array();
    }else{
        /* 對換成地區價 */
        if($area_rate_id > 0)
        {
            foreach($tmes_list as $ke=>$val){
                foreach($val['price_ladder'] as $kel=>$vp){
                    $tmes_area = price_area_list(" WHERE price_type='group_price' AND areaid='".$_REQUEST['radio_area']."' AND areaid_rate='$area_rate_id' AND hd_id='".$val['act_id']."' AND num='".$vp['amount']."'AND goods_id = '$_REQUEST[goods_id]'");
                    if(isset($tmes_area['price']))
                    {
                        $val['price_ladder'][$kel]['price'] = $tmes_area['price'];
                        $val['price_ladder'][$kel]['fen_cheng'] =  $tmes_area['fen_cheng'];
                        $val['price_ladder'][$kel]['fenchengtype'] = $tmes_area['fencheng_type'];
                        $val['price_ladder'][$kel]['jx_fc'] = $tmes_area['achievements'];
                        $val['price_ladder'][$kel]['jxtype'] = $tmes_area['achievements_type'];

                    }else
                    {
                        $val['price_ladder'][$kel]['price'] = price_format_huo($vp['price'],$area_rate_id);
                        $val['price_ladder'][$kel]['fen_cheng'] =  $goods['fen_cheng'];
                        $val['price_ladder'][$kel]['fenchengtype'] = $goods['fenchengtype'];
                        $val['price_ladder'][$kel]['jx_fc'] = 0;
                        $val['price_ladder'][$kel]['jxtype'] = 1;
                    }
                }

                $tmes_list[$ke]=$val;
                $tmes_area_bz = price_area_list(" WHERE price_type='group_price_deposit' AND areaid='".$_REQUEST['radio_area']."' AND areaid_rate='$area_rate_id' AND hd_id='".$val['act_id']."'");
                if(isset($tmes_area_bz['price']))
                {
                    $tmes_list[$ke]['deposit'] = $tmes_area_bz['price'];


                }else
                {
                    $tmes_list[$ke]['deposit']= price_format_huo($val['deposit'], $area_rate_id);
                }
            }
        }
    }

    $smarty->assign('tmes_list',$tmes_list);
    /*团购操作*/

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

    $areaname_list =  areaname_list();
    $areaname_list_sl = $areaname_list;
    $areaname_online = area_exchange_rate_list();



    $sqlarea = "SELECT promote_areaid,area_shop_price FROM ".$ecs->table('goods') ." WHERE goods_id=".$_REQUEST['goods_id'];
    $listarea_string = $db->getRow($sqlarea);
    $listarea = explode(',', $listarea_string['promote_areaid']);
    foreach ($listarea as $key=>$value)
    {

        foreach ($areaname_list as $k=>$v)
        {
            if($v['areaid'] == $value)
            {
                $areaname_list[$k]['check_on'] = 1;
            }
        }
    }

    $listarea = explode(',', $listarea_string['area_shop_price']);
    foreach ($listarea as $key=>$value)
    {

        foreach ($areaname_online as $k=>$v)
        {
            if($v['area_exchange_rate_id'] == $value)
            {
                $areaname_online[$k]['check_on'] = 1;
            }
        }
    }

    $sqlarea = "SELECT volume_areaid FROM ".$ecs->table('volume_price') ." WHERE goods_id=".$_REQUEST['goods_id'].' AND product_sn=0';

    $listarea_string = $db->getRow($sqlarea);
	if(isset($listarea_string['volume_areaid']))
    $listarea = explode(',', $listarea_string['volume_areaid']);
    foreach ($listarea as $key=>$value)
    {

        foreach ($areaname_list_sl as $k=>$v)
        {
            if($v['areaid'] == $value)
            {
                $areaname_list_sl[$k]['check_on'] = 1;
            }
        }
    }

    /*對換對應貨幣價格*/
    $sql="select * from ".$ecs->table('currencies')." where area_exchange_rate_id = 0 and default_currency = 0";
    $currencies_list = $db->getAll($sql);
    $currencies_code="&nbsp&nbsp&nbsp";
    foreach ($currencies_list as $v){
        $currencies_code.=$v['title']."(".number_format($goods['shop_price']*$v['rate'],2).")  &nbsp&nbsp&nbsp&nbsp";
    }
    $smarty->assign('currencies_code',$currencies_code);
    $smarty->assign('default_price',price_format($goods['shop_price']));

    $group_goods_list   = get_group_goods($goods['goods_id']); // 配件

    /* 對換成地區價 */
    if($area_rate_id > 0){
        foreach($group_goods_list as $k=>$v){
            $group_goods_area = price_area_list(" WHERE price_type='pei_price' AND areaid='".$_REQUEST['radio_area']."' AND areaid_rate='$area_rate_id' AND hd_id='".$v['goods_id']."'");
            if(isset($group_goods_area['price']))
            {
                $v['goods_price'] = $group_goods_area['price'];
                $v['fen_cheng'] = $group_goods_area['fen_cheng'];
                $v['fenchengtype'] = $group_goods_area['fencheng_type'];
                $v['jx_fc'] = $group_goods_area['achievements'];
                $v['jxtype'] = $group_goods_area['achievements_type'];

            }else
            {
                $v['goods_price'] = price_format_huo($v['goods_price'],$area_rate_id);
                $v['fen_cheng'] = $goods['fen_cheng'];
                $v['fenchengtype'] = $goods['fenchengtype'];
                $v['jx_fc'] = 0;
                $v['jxtype'] = 1;
            }
            $group_goods_list[$k]=$v;
        }
    }
    /* 创建 html editor */
    create_html_editor('goods_desc', $goods['goods_desc']);
    $smarty->assign('areaname_online',$areaname_online);
    $smarty->assign('areaname_list',$areaname_list);

    $volume_price_list = array();
    $volume_price_list_sn = array();
    if(isset($_REQUEST['goods_id']))
    {
		if(isset($_REQUEST['radio_area']))
        $volume_price_list = price_area_lists(" WHERE price_type='volume_price' AND areaid='".$_REQUEST['radio_area']."' AND areaid_rate='$area_rate_id' AND goods_id='".$_REQUEST['goods_id']."'");

        if (isset($volume_price_list[0]['price']))
        {


        }else
        {
            $volume_price_list = array('0'=>array('num'=>'','price'=>'','fen_cheng'=>$goods['fen_cheng'],'achievements'=>0));
        }
		if(isset($_REQUEST['radio_area']))
        $volume_price_list_sn = price_area_lists(" WHERE price_type='sn_volume_price' AND areaid='".$_REQUEST['radio_area']."' AND areaid_rate='$area_rate_id' AND goods_id='".$_REQUEST['goods_id']."'");

        if (isset($volume_price_list_sn[0]['price']))
        {


        }else
        {
            $volume_price_list_sn = array('0'=>array('num'=>'','price'=>'','fen_cheng'=>$goods['fen_cheng'],'achievements'=>0));
        }
    }


    $smarty->assign('volume_price_list', $volume_price_list);//商品数量优惠
    $smarty->assign('volume_price_list_sn', $volume_price_list_sn);//货品数量优惠
    $smarty->assign('areaname_list_sl',$areaname_list_sl);



    /*取得屬性列表*/
	if(isset($_REQUEST['radio_area']))
    $sql="select product_sn,warn_number, goods_attr from ".$ecs->table('products')." where goods_id = ".$goods['goods_id']." and product_status = 1 AND areaid='".$_REQUEST['radio_area']."' group by product_sn";
    
    $attrs_list = $db->getAll($sql);
    if($attrs_list){
        foreach($attrs_list as $k=>$v ){
            $attr_name=array();
            if(isset($v['goods_attr'])&&$v['goods_attr']){
                $pr_id=explode("|", $v['goods_attr']);
                foreach($pr_id as $va){
                    $sql="select attr_value from ".$ecs->table('goods_attr')." where goods_attr_id = ".$va;
                    $attr_name[]=$db->getOne($sql);
                }
                $attrs_list[$k]['attr_name'] = implode("/",$attr_name);
            }
        }
    }
    if(empty($attrs_list[0]['goods_attr']))
    {
       $smarty->assign('attr_name_list_p',1);
    }




    $smarty->assign('attr_name_list',$attrs_list);

    $goods_attr_list_p = get_attr_list_s($goods['goods_type'], $goods['goods_id']);

    foreach ($goods_attr_list_p as $k=>$v)
    {
		if(isset($_REQUEST['radio_area']))
        $goods_attr_area = price_area_list(" WHERE price_type='attr_price' AND areaid='".$_REQUEST['radio_area']."' AND areaid_rate='$area_rate_id' AND hd_id='".$v['goods_attr_id']."' AND goods_id = '$_REQUEST[goods_id]'");

        if(isset($goods_attr_area['price']))
        {
            $goods_attr_list_p[$k]['attr_price'] = $goods_attr_area['price'];
            $goods_attr_list_p[$k]['fen_cheng'] = $goods_attr_area['fen_cheng'];
            $goods_attr_list_p[$k]['fenchengtype'] = $goods_attr_area['fencheng_type'];
            $goods_attr_list_p[$k]['jx_fc'] = $goods_attr_area['achievements'];
            $goods_attr_list_p[$k]['jxtype'] = $goods_attr_area['achievements_type'];

        }else
        {
            $goods_attr_list_p[$k]['attr_price'] = price_format_huo($v['attr_price'], $area_rate_id);
            $goods_attr_list_p[$k]['fen_cheng'] = $goods['fen_cheng'];
			if(isset($goods['fenchengtype']))
            $goods_attr_list_p[$k]['fenchengtype'] = $goods['fenchengtype'];
            $goods_attr_list_p[$k]['jx_fc'] = 0;
            $goods_attr_list_p[$k]['jxtype'] = 1;


        }


    }


    $smarty->assign('goods_attr_html',$goods_attr_list_p);
    $good_attr_p = 0;
    foreach ($goods_attr_list_p as $k=>$v)
    {
        if(!empty($v['attr_value']))
            $good_attr_p = 1;
    }
    $smarty->assign('good_attr_p',$good_attr_p);
    $user_rank_list = get_user_rank_list();

    foreach ($user_rank_list as $k=>$v)
    {
		if(isset($_REQUEST['radio_area']))
        $integral_area = price_area_list(" WHERE price_type='user_price' AND areaid='".$_REQUEST['radio_area']."' AND areaid_rate='$area_rate_id' AND hd_id='".$v['rank_id']."' AND goods_id = '$_REQUEST[goods_id]'");
        if(isset($integral_area['price']))
        {
            if($integral_area['price'] == -1)
            {
                $user_rank_list[$k]['show_price'] = round($integral_area['price']);
            }else
            {
                $user_rank_list[$k]['show_price'] = $integral_area['price'];
            }
            $user_rank_list[$k]['fen_cheng'] =$integral_area['fen_cheng'];
            $user_rank_list[$k]['fenchengtype'] = $integral_area['fencheng_type'];
            $user_rank_list[$k]['price_jx'] = $integral_area['achievements'];
            $user_rank_list[$k]['jxtype'] = $integral_area['achievements_type'];
        }else
        {
            $user_rank_list[$k]['show_price'] = -1;
            $user_rank_list[$k]['fen_cheng'] = $goods['fen_cheng'];
			if(isset($goods['fenchengtype']))
            $user_rank_list[$k]['fenchengtype'] = $goods['fenchengtype'];
            $user_rank_list[$k]['price_jx'] = 0;
            $user_rank_list[$k]['jxtype'] = 1;
        }
    }
    $smarty->assign('user_rank_list', $user_rank_list);//会员价

    /* 對換成地區價 */

    if(isset($wangluo_price_area['price']))//設置單選店鋪或地區網絡價格
    {
    	$goods['wangluo_price'] = $wangluo_price_area['price'];
    }else 
    {
    	$goods['wangluo_price'] = price_format_huo($goods['shop_price'],$area_rate_id);
    }

    if(isset($shop_price_area['price'])) //设置单选店铺或地区店铺价格
    {
        $goods['shop_price'] = $shop_price_area['price'];
        $goods['shop_fen_cheng'] = $shop_price_area['fen_cheng'];
        $goods['shop_fenchengtype'] = $shop_price_area['fencheng_type'];
        $goods['p_shop_price_jx'] = $shop_price_area['achievements'];
        $goods['shop_jxtype'] = $shop_price_area['achievements_type'];
    }else
    {
        $goods['shop_price'] = price_format_huo($goods['shop_price'],$area_rate_id);
        $goods['shop_fen_cheng'] = $goods['fen_cheng'];
		if(isset($goods['fenchengtype']))
        $goods['shop_fenchengtype'] = $goods['fenchengtype'];
        $goods['p_shop_price_jx'] = 0;
        $goods['shop_jxtype'] = 1;
    }
    if(isset($market_price_area['price']))//设置单选店铺或地区市场价格
    {
        $goods['market_price'] = $market_price_area['price'];
    }else
    {
        $goods['market_price'] = price_format_huo($goods['market_price'],$area_rate_id);
    }
    if(isset($promote_price_area['price']))//设置单选店铺或地区促销价
    {
        $goods['promote_price'] = $promote_price_area['price'];
        $goods['promote_fen_cheng'] = $promote_price_area['fen_cheng'];
        $goods['promote_fenchengtype'] = $promote_price_area['fencheng_type'];
        $goods['promote_price_jx'] = $promote_price_area['achievements'];
        $goods['promote_jxtype'] = $promote_price_area['achievements_type'];
    }else
    {
        $goods['promote_price'] = price_format_huo($goods['promote_price'],$area_rate_id);
        $goods['promote_fen_cheng'] = $goods['fen_cheng'];
		if(isset($goods['fenchengtype']))
        $goods['promote_fenchengtype'] = $goods['fenchengtype'];
        $goods['promote_price_jx'] = 0;
        $goods['promote_jxtype'] = 1;
    }
    if(isset($give_integral_area['price']))//设置单选店铺贈送消費積分數
    {
        $goods['give_integral'] = round($give_integral_area['price']);
    }
    if(isset($rank_integral_area['price']))//设置单选店铺贈送等級積分數
    {
        $goods['rank_integral'] = round($rank_integral_area['price']);
    }
    if(isset($integral_area['price']))//设置单选店铺積分購買金額
    {
        $goods['integral'] = round($integral_area1['price']);
    }


    /*貨幣號*/
    if($area_rate_id > 0){
        $sql="select symbol_left from ".$ecs->table('currencies')." where default_currency = 1 and area_exchange_rate_id = ".$area_rate_id;
        $symbol= $db->getOne($sql);
    }else{
        $sql="select symbol_left from ".$ecs->table('currencies')." where default_currency = 1 and area_exchange_rate_id = 0";
        $symbol= $db->getOne($sql);
    }
    $smarty->assign('price_code', $symbol);

    
    $price_all = get_price_area_list($goods['goods_id']);

    $smarty->assign('price_all_list', $price_all['list_value']);
    /* 模板赋值 */
    $smarty->assign('ur_here', "價格設置");
	if(isset($is_add))
	{}else
	{
		$is_add = '';
	}
    $smarty->assign('action_link', list_link($is_add, $code));
    $smarty->assign('goods', $goods);
    $smarty->assign('group_goods_list', $group_goods_list);
    /* 显示商品信息页面 */
    assign_query_info();
    $smarty->display('goods_info_price.htm');


}
elseif($_REQUEST['act'] == 'insert_pro_test_cm'){
	$goods_id = empty($_GET['goods_id'])? 0 : intval($_GET['goods_id']);
	
	
	$sql = "select goods_id from ".$ecs->table('goods')." where  goods_id > ".$goods_id;
	$goods_id = $GLOBALS['db']->getOne($sql);
	
	if(empty($goods_id)){
		make_json_error('补全完成');
	}
	$res['goods_id'] = $goods_id;

	$sql = "select sum(product_number) as n,product_sn_code from ".$ecs->table('products')." where goods_id=".$goods_id." and one_sale=1 and product_status=1 group by product_sn_code ";
	$d_list = $db->getAll($sql);
	foreach ($d_list as $key=>$value)
	{
		if($value['n']==0)
		{
			$res['count'] .= $value['product_sn_code'].'-->'.$value['n'];
			$sql = "UPDATE ".$GLOBALS['ecs']->table('products')." set product_status=0 where product_sn_code = '".$value['product_sn_code']."'";
			$GLOBALS['db']->query($sql);
		}
	}
	
	/*$sql = "select goods_id from ".$ecs->table('goods')." where  brand_id=1 and goods_id > ".$goods_id;
	$goods_id = $GLOBALS['db']->getOne($sql);

	if(empty($goods_id)){
		make_json_error('补全完成');
	}
	$res['goods_id'] = $goods_id;
	$x_start = empty($_REQUEST['x_start']) ? 68 : $_REQUEST['x_start'];
	$x_end = empty($_REQUEST['xwjg']) ? 4 : $_REQUEST['xwjg'];
	$s_start= empty($_REQUEST['sxwc']) ? 10 : $_REQUEST['sxwc'];
	$s_end = empty($_REQUEST['zbjg']) ? 1.8 : $_REQUEST['zbjg'];
	$page = empty($_REQUEST['page']) ? 1 : $_REQUEST['page'];
	//查看是否有已存在的列表
	$sql = "select * from ".$ecs->table('underwear_type')."where good_id=".$goods_id.' ';
	$list_attr = $db->getAll($sql);
	
	
	if(!$list_attr)
	{
		
		
		$sql = "select attr_value from ".$ecs->table('goods_attr')." WHERE goods_id=".$goods_id." and attr_id in(6) ORDER BY attr_value LIMIT 1";
		$attr_value_z = $db->getOne($sql);
		if($attr_value_z=='A'||$attr_value_z=='a')
		{
			$s_start = 10;
		}
		if($attr_value_z=='B'||$attr_value_z=='b')
		{
			$s_start = 12;
		}
		if($attr_value_z=='C'||$attr_value_z=='c')
		{
			$s_start = 14;
		}
		if($attr_value_z=='D'||$attr_value_z=='d')
		{
			$s_start = 16;
		}
		if($attr_value_z=='E'||$attr_value_z=='e')
		{
			$s_start = 18;
		}
		if($attr_value_z=='F'||$attr_value_z=='f')
		{
			$s_start = 20;
		}
		if($attr_value_z=='G'||$attr_value_z=='g')
		{
			$s_start = 22;
		}
		if($attr_value_z=='H'||$attr_value_z=='h')
		{
			$s_start = 24;
		}
		$sql = "select attr_value from ".$ecs->table('goods_attr')." WHERE goods_id=".$goods_id." and attr_id in(5) ORDER BY attr_value LIMIT 1";
		$attr_value_c = $db->getOne($sql);
		if($attr_value_c=='30/65'||$attr_value_c=='XS')
		{
			$x_start  = 63 ;
		}
		if($attr_value_c=='32/70'||$attr_value_c=='S')
		{
			$x_start  = 68 ;
		}
		if($attr_value_c=='34/75'||$attr_value_c=='M')
		{
			$x_start  = 73 ;
		}
		if($attr_value_c=='36/80'||$attr_value_c=='L')
		{
			$x_start  = 78 ;
		}
		if($attr_value_c=='38/85'||$attr_value_c=='XL')
		{
			$x_start  = 83 ;
		}
		if($attr_value_c=='40/90'||$attr_value_c=='XXL')
		{
			$x_start  = 88 ;
		}
		if($attr_value_c=='42/95'||$attr_value_c=='XXXL')
		{
			$x_start  = 93 ;
		}
		if($attr_value_c=='44/100'||$attr_value_c=='XXXXL')
		{
			$x_start  = 98 ;
		}
		
		
		$sql = "select * from ".$ecs->table('goods_attr')." WHERE goods_id=".$goods_id." and attr_id in(5)";//尺碼
		$attr_list_five = $db->getAll($sql);
		$sql = "select * from ".$ecs->table('goods_attr')." WHERE goods_id=".$goods_id." and attr_id in(6) ORDER BY attr_value";//罩杯
		$attr_list_six = $db->getAll($sql);
		$sql = "select * from ".$ecs->table('goods_attr')." WHERE goods_id=".$goods_id." and attr_id in(17)";//款式
		$attr_list_four = $db->getAll($sql);
		
		if(!empty($attr_list_five)&&!empty($attr_list_six))
		{
		$sql = "UPDATE " . $GLOBALS['ecs']->table('goods') .
		" SET x_start = '$x_start',xwjg = '$x_end',sxwc = '$s_start',zbjg = '$s_end',pldr=1 " .
		"WHERE goods_id = '$goods_id' LIMIT 1";
		/* 更新商品表这四个字段 */
		/*$GLOBALS['db']->query($sql);
		}
		$list_attr = array();
		$i=1;
		$s_start1 = $s_start;
		$s_start = $x_start + $s_start;
		
		foreach ($attr_list_five as $key=>$value)//尺码和罩杯都有
		{
			foreach ($attr_list_six as $k=>$v)
			{
				$list_attr[$i]['goods_id'] = $v['goods_id'];
				$list_attr[$i]['goods_sn'] = $goods_info['goods_sn'];
				$list_attr[$i]['attr_id_five'] = $value['goods_attr_id'];
				$list_attr[$i]['attr_value_five'] = $value['attr_value'];
				$list_attr[$i]['attr_id_six'] = $v['goods_attr_id'];
				$list_attr[$i]['attr_value_six'] = $v['attr_value'];
				$list_attr[$i]['x_start'] = $x_start;
				$x_ends = $x_start+$x_end;
				$list_attr[$i]['x_end'] = $x_ends;
				$list_attr[$i]['s_start'] = $s_start;
				$s_ends = $s_start+ $s_end;
				$list_attr[$i]['s_ends'] = $s_ends;
				$s_start = $s_ends;
					
				$i=$i+1;
					
			}
		
			if($attr_list_six)
			{
				//$s_start = $s_start+$x_end;
				$x_start=$x_start+$x_end+1;
				$s_start= $x_start+$s_start1;
			}
				
		}
		$sql = "select * from ". $GLOBALS['ecs']->table('goods') ."where goods_id=".$goods_id;
		$goods_info = $db->getRow($sql);
		//入库
		$sql = "select * from ".$ecs->table('underwear_type')."where good_id=".$goods_id;
		$pd = $db->getOne($sql);
		
		if($pd==0)
		foreach ($list_attr as $key=>$value)
		{
			$attr_value=array(
					'good_id' => $value['goods_id'],
					'goods_attr_id_c' => $value['attr_id_five'],
					'goods_sn'=>$goods_info['goods_sn'],
					'attr_value_c' => $value['attr_value_five'],
					'goods_attr_id_s' => $value['attr_id_six'],
					'attr_value_s' => $value['attr_value_six'],
					'goods_attr_id_k' => $value['attr_id_four'],
					'attr_value_k' => $value['attr_value_four'],
					'x_start' => $value['x_start'],
					'x_end' => $value['x_end'],
					's_start' => $value['s_start'],
					's_end' => $value['s_ends'],
					'pldr'=>1
			);
			 
			$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('underwear_type'), $attr_value, 'INSERT');
		}
		
		
	}*/
	make_json_result($res);
}
elseif($_REQUEST['act'] == 'insert_ny_type')
{
	if ($code == 'virual_card')
	{
		admin_priv('virualcard'); // 检查权限
	}
	else
	{
		admin_priv('goods_manage'); // 检查权限
	}
	$goods_id = empty($_REQUEST['goods_id']) ? 0 : $_REQUEST['goods_id'];
	$x_start = empty($_REQUEST['x_start']) ? 68 : $_REQUEST['x_start'];
	$x_end = empty($_REQUEST['xwjg']) ? 4 : $_REQUEST['xwjg'];
	$s_start= empty($_REQUEST['sxwc']) ? 10 : $_REQUEST['sxwc'];
	$s_end = empty($_REQUEST['zbjg']) ? 2.5 : $_REQUEST['zbjg'];
	$page = empty($_REQUEST['page']) ? 1 : $_REQUEST['page'];
	$sql = "select * from ". $GLOBALS['ecs']->table('goods') ."where goods_id=".$goods_id;
	$goods_info = $db->getRow($sql);
	if($goods_info['x_start'])
	{
		$x_start = $goods_info['x_start'];
		$x_end = $goods_info['xwjg'];
		$s_start = $goods_info['sxwc'];
		$s_end = $goods_info['zbjg'];
	}
	
	$smarty->assign('page',    $page);
	$smarty->assign('x_start',    $x_start);
	$smarty->assign('x_end',    $x_end);
	$smarty->assign('s_start',    $s_start);
	$smarty->assign('s_end',    $s_end);
	/* 更新商品表这四个字段 */
	$sql = "UPDATE " . $GLOBALS['ecs']->table('goods') .
	" SET x_start = '$x_start',xwjg = '$x_end',sxwc = '$s_start',zbjg = '$s_end' " .
	"WHERE goods_id = '$goods_id' LIMIT 1";
	/* 更新商品表这四个字段 */
	$GLOBALS['db']->query($sql);
	//查看是否有已存在的列表
	 $sql = "select * from ".$ecs->table('underwear_type')."where good_id=".$goods_id;
     $list_attr = $db->getAll($sql);
	
    
	if(!$list_attr)
	{
    $sql = "select * from ".$ecs->table('goods_attr')." WHERE goods_id=".$goods_id." and attr_id in(5)";//尺碼
	$attr_list_five = $db->getAll($sql);
	$sql = "select * from ".$ecs->table('goods_attr')." WHERE goods_id=".$goods_id." and attr_id in(6) ORDER BY attr_value";//罩杯
	$attr_list_six = $db->getAll($sql);
	$sql = "select * from ".$ecs->table('goods_attr')." WHERE goods_id=".$goods_id." and attr_id in(17)";//款式
	$attr_list_four = $db->getAll($sql);
    $list_attr = array();
    $i=1;
	$s_start1 = $s_start;
	$s_start = $x_start + $s_start;
	
	foreach ($attr_list_five as $key=>$value)//尺码和罩杯都有
	{
		foreach ($attr_list_six as $k=>$v)
		{
			$list_attr[$i]['goods_id'] = $v['goods_id'];
			$list_attr[$i]['goods_sn'] = $goods_info['goods_sn'];
			$list_attr[$i]['attr_id_five'] = $value['goods_attr_id'];
			$list_attr[$i]['attr_value_five'] = $value['attr_value'];
			$list_attr[$i]['attr_id_six'] = $v['goods_attr_id'];
			$list_attr[$i]['attr_value_six'] = $v['attr_value'];
			$list_attr[$i]['x_start'] = $x_start;
			$x_ends = $x_start+$x_end;
			$list_attr[$i]['x_end'] = $x_ends;
			$list_attr[$i]['s_start'] = $s_start;
			$s_ends = $s_start+ $s_end;
			$list_attr[$i]['s_ends'] = $s_ends;
			$s_start = $s_ends;
			
			$i=$i+1;
			
		}
		
		if($attr_list_six)
		{
		//$s_start = $s_start+$x_end;
		$x_start=$x_start+$x_end+1;
		$s_start= $x_start+$s_start1;
		}
		 
	}
	
	
	if($attr_list_five&&$i==1)//尺码
	{
		foreach ($attr_list_five as $key=>$value)
		{
			$list_attr[$i]['goods_id'] = $value['goods_id'];
			$list_attr[$i]['goods_sn'] = $goods_info['goods_sn'];
			$list_attr[$i]['attr_id_five'] = $value['goods_attr_id'];
			$list_attr[$i]['attr_value_five'] = $value['attr_value'];
			$list_attr[$i]['x_start'] = $x_start;
			$x_ends = $x_start+$x_end;
			$list_attr[$i]['x_end'] = $x_ends;
			$list_attr[$i]['s_start'] = $s_start;
			$s_ends = $s_start+ $s_end;
			$list_attr[$i]['s_ends'] = $s_ends;
			$s_start = $s_ends+$x_end;
			$x_start=$x_start+$x_end+1;
			$s_start= $x_start+$s_start1;
			$i=$i+1;
		}
	}
	if($attr_list_four&&$i==1)
	{
		foreach ($attr_list_four as $key=>$value)//尺码和罩杯都有
		{
			foreach ($attr_list_six as $k=>$v)
			{
				$list_attr[$i]['goods_id'] = $v['goods_id'];
				$list_attr[$i]['goods_sn'] = $goods_info['goods_sn'];
				$list_attr[$i]['attr_id_four'] = $value['goods_attr_id'];
				$list_attr[$i]['attr_value_four'] = $value['attr_value'];
				$list_attr[$i]['attr_id_six'] = $v['goods_attr_id'];
				$list_attr[$i]['attr_value_six'] = $v['attr_value'];
				$list_attr[$i]['x_start'] = $x_start;
				$x_ends = $x_start+$x_end;
				$list_attr[$i]['x_end'] = $x_ends;
				$list_attr[$i]['s_start'] = $s_start;
				$s_ends = $s_start+ $s_end;
				$list_attr[$i]['s_ends'] = $s_ends;
				$s_start = $s_ends;
					
				$i=$i+1;
					
			}
	
			if($attr_list_six)
			{
				//$s_start = $s_start+$x_end;
				$x_start=$x_start+$x_end+1;
				$s_start= $x_start+$s_start1;
			}
	
		}
		
		if($attr_list_four&&$i==1)//尺码
		{
			
			foreach ($attr_list_four as $key=>$value)
			{
				$list_attr[$i]['goods_id'] = $value['goods_id'];
				$list_attr[$i]['goods_sn'] = $goods_info['goods_sn'];
				$list_attr[$i]['attr_id_four'] = $value['goods_attr_id'];
				$list_attr[$i]['attr_value_four'] = $value['attr_value'];
				$list_attr[$i]['x_start'] = $x_start;
				$x_ends = $x_start+$x_end;
				$list_attr[$i]['x_end'] = $x_ends;
				$list_attr[$i]['s_start'] = $s_start;
				$s_ends = $s_start+ $s_end;
				$list_attr[$i]['s_ends'] = $s_ends;
				$s_start = $s_ends+$x_end;
				$x_start=$x_start+$x_end+1;
				$s_start= $x_start+$s_start1;
				$i=$i+1;
			}
		}
	}
	
	
    if($attr_list_six &&$i==1)//罩杯
    {
    foreach ($attr_list_six as $key=>$value)
    	{
    		$list_attr[$i]['goods_id'] = $value['goods_id'];
    		$list_attr[$i]['goods_sn'] = $goods_info['goods_sn'];
    		$list_attr[$i]['attr_id_six'] = $value['goods_attr_id'];
    		$list_attr[$i]['attr_value_six'] = $value['attr_value'];
    		$list_attr[$i]['x_start'] = $x_start;
    		$x_ends = $x_start+$x_end;
			$list_attr[$i]['x_end'] = $x_ends;
			$list_attr[$i]['s_start'] = $s_start;
			$s_ends = $s_start+ $s_end;
			$list_attr[$i]['s_ends'] = $s_ends;
			$s_start = $s_ends;
			
			$i=$i+1;
    	}
    }
    
    //入库
    $sql = "select * from ".$ecs->table('underwear_type')."where good_id=".$goods_id;
    $pd = $db->getOne($sql);
    
    if($pd==0)
    foreach ($list_attr as $key=>$value)
    {
    	$attr_value=array(
    			'good_id' => $value['goods_id'],
    			'goods_attr_id_c' => $value['attr_id_five'],
    			'goods_sn'=>$goods_info['goods_sn'],
    			'attr_value_c' => $value['attr_value_five'],
    			'goods_attr_id_s' => $value['attr_id_six'],
    			'attr_value_s' => $value['attr_value_six'],
    			'goods_attr_id_k' => $value['attr_id_four'],
    			'attr_value_k' => $value['attr_value_four'],
    			'x_start' => $value['x_start'],
    			'x_end' => $value['x_end'],
    			's_start' => $value['s_start'],
    			's_end' => $value['s_ends']
    	);
    	
    	$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('underwear_type'), $attr_value, 'INSERT');
    }
	}else 	
	{
		foreach ($list_attr as $key=>$value)
		{
			$list_attr[$key]['goods_id'] = $value['good_id'];
			$list_attr[$key]['goods_sn'] = $value['goods_sn'];
			$list_attr[$key]['attr_value_five'] = $value['attr_value_c'];
			$list_attr[$key]['attr_value_six'] = $value['attr_value_s'];
			$list_attr[$key]['attr_value_four'] = $value['attr_value_k'];
			$list_attr[$key]['s_ends'] = $value['s_end'];
		}
	}
	
    $smarty->assign('goods_id',    $goods_id);
    
    $smarty->assign('attr_list',    $list_attr);
	$smarty->assign('full_page',    1);
	$smarty->assign('ur_here',      '尺码详细列表');
	/* 显示商品信息页面 */
	assign_query_info();
	$smarty->display('goods_ny_type.htm');
	/*$link[] = array('href' => 'goods.php?act=add_price&goods_id='.$goods_id.'&area_exchange='.$area_exchange.'&radio_area=0', 'text' => "繼續添加");
	$link[] = array('href' => 'goods.php?act=list', 'text' => "商品列表");
	
	sys_msg("價格設置成功", 0, $link);*/
}
elseif ($_REQUEST['act'] == 'insert_ny'){
	$goods_id = empty($_REQUEST['goods_id']) ? 0 : $_REQUEST['goods_id'];
	$x_start = empty($_REQUEST['x_start']) ? 68 : $_REQUEST['x_start'];
	$x_end = empty($_REQUEST['xwjg']) ? 4 : $_REQUEST['xwjg'];
	$s_start= empty($_REQUEST['sxwc']) ? 10 : $_REQUEST['sxwc'];
	$s_end = empty($_REQUEST['zbjg']) ? 2.5 : $_REQUEST['zbjg'];
	$page = empty($_REQUEST['page']) ? 1 : $_REQUEST['page'];
	/* 更新商品表这四个字段 */
	$sql = "UPDATE " . $GLOBALS['ecs']->table('goods') .
	" SET x_start = '$x_start',xwjg = '$x_end',sxwc = '$s_start',zbjg = '$s_end', pldr=0 " .
	"WHERE goods_id = '$goods_id' LIMIT 1";
	/* 更新商品表这四个字段 */
	$GLOBALS['db']->query($sql);
	
	$sql = "select * from ".$ecs->table('goods_attr')." WHERE goods_id=".$goods_id." and attr_id in(5)";//尺碼
	$attr_list_five = $db->getAll($sql);
	$sql = "select * from ".$ecs->table('goods_attr')." WHERE goods_id=".$goods_id." and attr_id in(6) ORDER BY attr_value";//罩杯
	$attr_list_six = $db->getAll($sql);
	$sql = "select * from ".$ecs->table('goods_attr')." WHERE goods_id=".$goods_id." and attr_id in(17)";//款式
	$attr_list_four = $db->getAll($sql);
	$list_attr = array();
	$i=1;
	$s_start1 = $s_start;
	$s_start = $x_start + $s_start;
	
	foreach ($attr_list_five as $key=>$value)//尺码和罩杯都有
	{
		foreach ($attr_list_six as $k=>$v)
		{
			$list_attr[$i]['goods_id'] = $v['goods_id'];
			$list_attr[$i]['attr_id_five'] = $value['goods_attr_id'];
			$list_attr[$i]['attr_value_five'] = $value['attr_value'];
			$list_attr[$i]['attr_id_six'] = $v['goods_attr_id'];
			$list_attr[$i]['attr_value_six'] = $v['attr_value'];
			$list_attr[$i]['x_start'] = $x_start;
			$x_ends = $x_start+$x_end;
			$list_attr[$i]['x_end'] = $x_ends;
			$list_attr[$i]['s_start'] = $s_start;
			$s_ends = $s_start+ $s_end;
			$list_attr[$i]['s_ends'] = $s_ends;
			$s_start = $s_ends;
			
			$i=$i+1;
			
		}
		
		if($attr_list_six)
		{
		//$s_start = $s_start+$x_end;
		$x_start=$x_start+$x_end+1;
		$s_start= $x_start+$s_start1;
		}
		 
	}
	
	
	if($attr_list_five&&$i==1)//尺码
	{
		foreach ($attr_list_five as $key=>$value)
		{
			$list_attr[$i]['goods_id'] = $value['goods_id'];
			$list_attr[$i]['attr_id_five'] = $value['goods_attr_id'];
			$list_attr[$i]['attr_value_five'] = $value['attr_value'];
			$list_attr[$i]['x_start'] = $x_start;
			$x_ends = $x_start+$x_end;
			$list_attr[$i]['x_end'] = $x_ends;
			$list_attr[$i]['s_start'] = $s_start;
			$s_ends = $s_start+ $s_end;
			$list_attr[$i]['s_ends'] = $s_ends;
			$s_start = $s_ends+$x_end;
			$x_start=$x_start+$x_end+1;
			$s_start= $x_start+$s_start1;
			$i=$i+1;
		}
	}
	
	if($attr_list_four&&$i==1)
	{
		foreach ($attr_list_four as $key=>$value)//尺码和罩杯都有
		{
			foreach ($attr_list_six as $k=>$v)
			{
				$list_attr[$i]['goods_id'] = $v['goods_id'];
				$list_attr[$i]['attr_id_four'] = $value['goods_attr_id'];
				$list_attr[$i]['attr_value_four'] = $value['attr_value'];
				$list_attr[$i]['attr_id_six'] = $v['goods_attr_id'];
				$list_attr[$i]['attr_value_six'] = $v['attr_value'];
				$list_attr[$i]['x_start'] = $x_start;
				$x_ends = $x_start+$x_end;
				$list_attr[$i]['x_end'] = $x_ends;
				$list_attr[$i]['s_start'] = $s_start;
				$s_ends = $s_start+ $s_end;
				$list_attr[$i]['s_ends'] = $s_ends;
				$s_start = $s_ends;
					
				$i=$i+1;
					
			}
		
			if($attr_list_six)
			{
				//$s_start = $s_start+$x_end;
				$x_start=$x_start+$x_end+1;
				$s_start= $x_start+$s_start1;
			}
				
		}
	}
	
	if($attr_list_six &&$i==1)//罩杯
	{
		foreach ($attr_list_six as $key=>$value)
		{
			$list_attr[$i]['goods_id'] = $value['goods_id'];
			$list_attr[$i]['attr_id_six'] = $value['goods_attr_id'];
			$list_attr[$i]['attr_value_six'] = $value['attr_value'];
			$list_attr[$i]['x_start'] = $x_start;
			$x_ends = $x_start+$x_end;
			$list_attr[$i]['x_end'] = $x_ends;
			$list_attr[$i]['s_start'] = $s_start;
			$s_ends = $s_start+ $s_end;
			$list_attr[$i]['s_ends'] = $s_ends;
			$s_start = $s_ends;
			
			$i=$i+1;
		}
	}
	$sql = "select * from ". $GLOBALS['ecs']->table('goods') ."where goods_id=".$goods_id;
	$goods_info = $db->getRow($sql);
	$sql="DELETE FROM ".$ecs->table('underwear_type')."where good_id=".$goods_id;
	$db->query($sql);
	//入库
	$sql = "select * from ".$ecs->table('underwear_type')."where good_id=".$goods_id;
	$pd = $db->getOne($sql);
	if($pd==0)
	foreach ($list_attr as $key=>$value)
	{
		$attr_value=array(
				'good_id' => $value['goods_id'],
				'goods_sn'=>$goods_info['goods_sn'],
				'goods_attr_id_c' => $value['attr_id_five'],
				'attr_value_c' => $value['attr_value_five'],
				'goods_attr_id_s' => $value['attr_id_six'],
				'attr_value_s' => $value['attr_value_six'],
				'goods_attr_id_k' => $value['attr_id_four'],
				'attr_value_k' => $value['attr_value_four'],
				'x_start' => $value['x_start'],
				'x_end' => $value['x_end'],
				's_start' => $value['s_start'],
				's_end' => $value['s_ends']
		);
		 
		$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('underwear_type'), $attr_value, 'INSERT');
	}
	
	
	
	$link[] = array('href' => 'goods.php?act=insert_ny_type&goods_id='.$goods_id.'&page='.$page, 'text' => "返回列表");
	$link[] = array('href' => 'goods.php?act=list', 'text' => "商品列表");
	
	sys_msg("尺碼表生成成功", 0, $link);
}
/*------------------------------------------------------ */
//-- 處理添加商品價格
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'insert_price'){

    $goods_id = empty($_REQUEST['goods_id']) ? 0 : $_REQUEST['goods_id'];
    $price_code = $_REQUEST['price_code'];
    $area_exchange = empty($_POST['area_exchange']) ? 0 : intval($_POST['area_exchange']);
    $areaid = empty($_POST['areaid']) ? array() : $_POST['areaid'];

    $shop_price = empty($_POST['p_shop_price']) ? 0 : floatval($_POST['p_shop_price']); //店售價
    $shop_price_fc = empty($_POST['p_shop_price_fc']) ? 0 : floatval($_POST['p_shop_price_fc']); //店售價分成
    $shop_price_fc_t = empty($_POST['p_shop_price_fc_t']) ? 0 : intval($_POST['p_shop_price_fc_t']); //店售價分成方式
    $p_shop_price = empty($_POST['p_shop_price_jx']) ? 0 : floatval($_POST['p_shop_price_jx']); //店售價員工傭金
    $p_shop_price_t = empty($_POST['p_shop_price_jx_t']) ? 0 : intval($_POST['p_shop_price_jx_t']); //店售價員工傭金方式

    $wangluo_price = empty($_POST['wangluo_price'])?0:intval($_POST['wangluo_price']);//網絡價格
    
    $market_price = $shop_price+$shop_price*0.3;//市場售價

    $promote_price = empty($_POST['p_promote_price']) ? 0 : floatval($_POST['p_promote_price']); //促銷售價
    $promote_price_fc = empty($_POST['p_promote_price_fc']) ? 0 : floatval($_POST['p_promote_price_fc']); //促銷售價分成
    $promote_price_fc_t = empty($_POST['p_promote_price_fc_t']) ? 0 : intval($_POST['p_promote_price_fc_t']); //促銷售價分成方式
    $p_promote_price = empty($_POST['p_promote_price_jx']) ? 0 : floatval($_POST['p_promote_price_jx']); //促銷售價員工傭金
    $p_promote_price_t = empty($_POST['p_promote_price_jx_t']) ? 0 : intval($_POST['p_promote_price_jx_t']); //促銷售價員工傭金方式

    $group_goods_id = empty($_POST['group_goods_id']) ? array() : $_POST['group_goods_id']; //配件商品ID
    $pei_price = empty($_POST['p_pei_price']) ? array() : $_POST['p_pei_price']; //配件價
    $pei_price_fc = empty($_POST['p_pei_price_fc']) ? array() : $_POST['p_pei_price_fc']; //配件價分成
    $pei_price_j_fc_t = empty($_POST['p_pei_price_j_fc_t']) ? array() : $_POST['p_pei_price_j_fc_t']; //配件價分成方式
    $p_pei_price = empty($_POST['p_pei_price_jx']) ? array() : $_POST['p_pei_price_jx']; //配件價員工傭金
    $p_pei_price_t = empty($_POST['p_pei_price_jx_fc_t']) ? array() : $_POST['p_pei_price_jx_fc_t']; //配件價員工傭金方式

    $user_price = empty($_POST['p_user_price']) ? array() : $_POST['p_user_price']; //會員價
    $user_rank = empty($_POST['p_user_rank']) ? array() : $_POST['p_user_rank']; //會員級別ID
    $user_price_fc = empty($_POST['p_user_price_fc']) ? array() : $_POST['p_user_price_fc']; //會員價分成
    $user_price_fc_t = empty($_POST['p_user_rank_j_fc_t']) ? array() : $_POST['p_user_rank_j_fc_t']; //會員價分成方式
    $p_user_price = empty($_POST['p_user_price_jx']) ? array() : $_POST['p_user_price_jx']; //會員價員工傭金
    $p_user_price_t = empty($_POST['p_user_rank_jx_fc_t']) ? array() : $_POST['p_user_rank_jx_fc_t']; //會員價員工傭金方式

    $give_integral = empty($_POST['p_give_integral']) ? 0 : intval($_POST['p_give_integral']); //贈送消費積分數
    $rank_integral = empty($_POST['p_rank_integral']) ? 0 : intval($_POST['p_rank_integral']); //贈送等級積分數
    $integral = empty($_POST['p_integral']) ? 0 : intval($_POST['p_integral']); //積分購買金額

    $attr_id = empty($_POST['attr_id']) ? array() : $_POST['attr_id']; //屬性加價ID
    $attr_price = empty($_POST['p_attr_price']) ? array() : $_POST['p_attr_price']; //屬性加價
    
	
	$attr_price_fc = empty($_POST['p_attr_price_fc']) ? array() : $_POST['p_attr_price_fc']; //屬性加價分成
    $attr_price_fc_t = empty($_POST['p_attr_price_j_fc_t']) ? array() : $_POST['p_attr_price_j_fc_t']; //屬性加價分成方式
    $p_attr_price = empty($_POST['p_attr_price_jx']) ? array() : $_POST['p_attr_price_jx']; //屬性加價員工傭金
    $p_attr_price_t = empty($_POST['p_attr_price_fc_t']) ? array() : $_POST['p_attr_price_fc_t']; //屬性加價員工傭金方式

    $group_id = empty($_POST['group_id']) ? array() : $_POST['group_id']; //團購ID
    $deposit = empty($_POST['p_tuan_b_price']) ? array() : $_POST['p_tuan_b_price']; //保證金

    $volume_number = empty($_POST['p_volume_number']) ? array() : $_POST['p_volume_number']; //數量優惠售價數量
    $volume_price = empty($_POST['p_volume_price']) ? array() : $_POST['p_volume_price']; //數量優惠售價
    $volume_price_fc = empty($_POST['p_volume_j_fc']) ? array() : $_POST['p_volume_j_fc']; //數量優惠售價分成
    $volume_price_fc_t = empty($_POST['p_volume_j_fc_t']) ? array() : $_POST['p_volume_j_fc_t']; //數量優惠售價分成方式
    $p_volume_price = empty($_POST['p_volume_jx_fc']) ? array() : $_POST['p_volume_jx_fc']; //數量優惠售價員工傭金
    $p_volume_price_t = empty($_POST['p_volume_jx_fc_t']) ? array() : $_POST['p_volume_jx_fc_t']; //數量優惠售價員工傭金方式

    $product_sn = empty($_POST['product_sn']) ? array() : $_POST['product_sn']; //貨號
    $sn_volume_number = empty($_POST['p_sn_volume_number']) ? array() : $_POST['p_sn_volume_number']; //同款貨品數量優惠售價數量
    $sn_volume_price = empty($_POST['p_sn_volume_price']) ? array() : $_POST['p_sn_volume_price']; //同款貨品數量優惠售價
    $sn_volume_price_fc = empty($_POST['p_sn_volume_j_fc']) ? array() : $_POST['p_sn_volume_j_fc']; //同款貨品數量優惠售價分成
    $sn_volume_price_fc_t = empty($_POST['p_sn_volume_j_fc_t']) ? array() : $_POST['p_sn_volume_j_fc_t']; //同款貨品數量優惠售價分成方式
    $p_sn_volume_price = empty($_POST['p_sn_volume_jx_fc']) ? array() : $_POST['p_sn_volume_jx_fc']; //同款貨品數量優惠售價員工傭金
    $p_sn_volume_price_t = empty($_POST['p_sn_volume_jx_fc_t']) ? array() : $_POST['p_sn_volume_jx_fc_t']; //同款貨品數量優惠售價員工傭金方式

    $warn_number_sn = empty($_POST['warn_number_sn']) ? array() : $_POST['warn_number_sn'];//库存警告SN
    $warn_number = empty($_POST['warn_number']) ? array() : $_POST['warn_number'];//库存警告
    
    admin_log('修改商品ID:'.$goods_id.'地區和店鋪價格', 'update', 'goods');
    
    /*插入表*/
    foreach($areaid as $v){
    	
    	/*修改products库存警告*/
    	foreach ($warn_number as $wk=>$wvalue)
    	{
    		
	    		$sql="update ".$GLOBALS['ecs']->table('products')." set warn_number=$wvalue  where product_sn = '".$warn_number_sn[$wk]."' AND areaid=".$v;
	    		 
	    		$GLOBALS['db']->query($sql);
    		
    	}
    	/*修改products库存警告*/
    	/*網絡售價*/
    	if(is_price($goods_id, 'wangluo_price', $v, $area_exchange)){
    		$id = is_price($goods_id, 'wangluo_price', $v, $area_exchange);
    		$price_date=array(
    				'price' => $wangluo_price,
    				'fen_cheng' => 0,
    				'fencheng_type' => 0,
    				'achievements' => 0,
    				'achievements_type' => 0
    		);
    		update_price_area($id,$price_date);
    	}
    	else{
    		$price_list=array(
    				'goods_id' => $goods_id,
    				'product_sn' => 0,
    				'num' => 0,
    				'price' => $wangluo_price,
    				'price_type' => 'wangluo_price',
    				'fen_cheng' => 0,
    				'fencheng_type' => 0,
    				'areaid' => $v,
    				'areaid_rate' => $area_exchange,
    				'price_code' => $price_code,
    				'achievements' => 0,
    				'achievements_type' => 0,
    				'hd_id' => 0
    		);
    		$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
    	}
        /*店售價*/
        if(is_price($goods_id, 'shop_price', $v, $area_exchange)){
            $id = is_price($goods_id, 'shop_price', $v, $area_exchange);
            $price_date=array(
                'price' => $shop_price,
                'fen_cheng' => $shop_price_fc,
                'fencheng_type' => $shop_price_fc_t,
                'achievements' => $p_shop_price,
                'achievements_type' => $p_shop_price_t
            );
            update_price_area($id,$price_date);
        }
        else{
            $price_list=array(
                'goods_id' => $goods_id,
                'product_sn' => 0,
                'num' => 0,
                'price' => $shop_price,
                'price_type' => 'shop_price',
                'fen_cheng' => $shop_price_fc,
                'fencheng_type' => $shop_price_fc_t,
                'areaid' => $v,
                'areaid_rate' => $area_exchange,
                'price_code' => $price_code,
                'achievements' => $p_shop_price,
                'achievements_type' => $p_shop_price_t,
                'hd_id' => 0
            );
            $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
        }
        /*市場售價*/
        if(is_price($goods_id, 'market_price', $v, $area_exchange)){
            $id = is_price($goods_id, 'market_price', $v, $area_exchange);
            $price_date=array(
                'price' => $market_price,
                'fen_cheng' => 0,
                'fencheng_type' => 0,
                'price_code' => $price_code,
                'achievements' => 0,
                'achievements_type' => 0

            );
            update_price_area($id,$price_date);
        }
        else{
            $price_list=array(
                'goods_id' => $goods_id,
                'product_sn' => 0,
                'num' => 0,
                'price' => $market_price,
                'price_type' => 'market_price',
                'fen_cheng' => 0,
                'fencheng_type' => 0,
                'areaid' => $v,
                'areaid_rate' => $area_exchange,
                'price_code' => $price_code,
                'achievements' => 0,
                'achievements_type' => 0,
                'hd_id' => 0
            );
            $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
        }
        /*促銷售價*/
        if(is_price($goods_id, 'promote_price', $v, $area_exchange)){
            $id = is_price($goods_id, 'promote_price', $v, $area_exchange);
            $price_date=array(
                'price' => $promote_price,
                'fen_cheng' => $promote_price_fc,
                'fencheng_type' => $promote_price_fc_t,
                'achievements' => $p_promote_price,
                'achievements_type' => $p_promote_price_t
            );
            update_price_area($id,$price_date);
        }
        else{
            $price_list=array(
                'goods_id' => $goods_id,
                'product_sn' => 0,
                'num' => 0,
                'price' => $promote_price,
                'price_type' => 'promote_price',
                'fen_cheng' => $promote_price_fc,
                'fencheng_type' => $promote_price_fc_t,
                'areaid' => $v,
                'areaid_rate' => $area_exchange,
                'price_code' => $price_code,
                'achievements' => $p_promote_price,
                'achievements_type' => $p_promote_price_t,
                'hd_id' => 0
            );
            $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
        }
        /*配件價*/
        foreach($group_goods_id as $k=>$value){
            $where=' and hd_id ='.$value;
            
            // 修复 Undefined offset: 增加 isset 判断并给定默认值
            $cur_pei_price = isset($pei_price[$k]) ? $pei_price[$k] : 0;
            $cur_pei_price_fc = isset($pei_price_fc[$k]) ? $pei_price_fc[$k] : 0;
            $cur_pei_price_fc_t = isset($pei_price_j_fc_t[$k]) ? $pei_price_j_fc_t[$k] : 0;
            $cur_p_pei_price = isset($p_pei_price[$k]) ? $p_pei_price[$k] : 0;
            $cur_p_pei_price_t = isset($p_pei_price_t[$k]) ? $p_pei_price_t[$k] : 0;

            if(is_price($goods_id, 'pei_price', $v, $area_exchange, $where)){
                $id = is_price($goods_id, 'pei_price', $v, $area_exchange,$where);
                $price_date=array(
                    'price' => $cur_pei_price,
                    'fen_cheng' => $cur_pei_price_fc,
                    'fencheng_type' => $cur_pei_price_fc_t,
                    'achievements' => $cur_p_pei_price,
                    'achievements_type' => $cur_p_pei_price_t
                );
                update_price_area($id,$price_date);
            }
            else{
                $price_list=array(
                    'goods_id' => $goods_id,
                    'product_sn' => 0,
                    'num' => 0,
                    'price' => $cur_pei_price,
                    'price_type' => 'pei_price',
                    'fen_cheng' => $cur_pei_price_fc,
                    'fencheng_type' => $cur_pei_price_fc_t,
                    'areaid' => $v,
                    'areaid_rate' => $area_exchange,
                    'price_code' => $price_code,
                    'achievements' => $cur_p_pei_price,
                    'achievements_type' => $cur_p_pei_price_t,
                    'hd_id' => $value
                );
                $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
            }
        }
        /*會員價*/
        foreach($user_rank as $k=>$value){
            $where = ' and hd_id ='.$value;
            
            // 修复 Undefined offset
            $cur_user_price = isset($user_price[$k]) ? $user_price[$k] : 0;
            $cur_user_price_fc = isset($user_price_fc[$k]) ? $user_price_fc[$k] : 0;
            $cur_user_price_fc_t = isset($user_price_fc_t[$k]) ? $user_price_fc_t[$k] : 0;
            $cur_p_user_price = isset($p_user_price[$k]) ? $p_user_price[$k] : 0;
            $cur_p_user_price_t = isset($p_user_price_t[$k]) ? $p_user_price_t[$k] : 0;

            if(is_price($goods_id, 'user_price', $v, $area_exchange, $where)){
                $id = is_price($goods_id, 'user_price', $v, $area_exchange,$where);
                $price_date=array(
                    'price' => $cur_user_price,
                    'fen_cheng' => $cur_user_price_fc,
                    'fencheng_type' => $cur_user_price_fc_t,
                    'achievements' => $cur_p_user_price,
                    'achievements_type' => $cur_p_user_price_t
                );
                update_price_area($id,$price_date);
            }
            else{
                $price_list=array(
                    'goods_id' => $goods_id,
                    'product_sn' => 0,
                    'num' => 0,
                    'price' => $cur_user_price,
                    'price_type' => 'user_price',
                    'fen_cheng' => $cur_user_price_fc,
                    'fencheng_type' => $cur_user_price_fc_t,
                    'areaid' => $v,
                    'areaid_rate' => $area_exchange,
                    'price_code' => $price_code,
                    'achievements' => $cur_p_user_price,
                    'achievements_type' => $cur_p_user_price_t,
                    'hd_id' => $value
                );
                $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
            }
        }
        /*屬性加價*/
        foreach($attr_id as $k=>$value){
            if(isset($attr_price[$k]) && $attr_price[$k])
            {
                $where = ' and hd_id ='.$value;
                
                // 修复 Undefined offset
                $cur_attr_price_fc = isset($attr_price_fc[$k]) ? $attr_price_fc[$k] : 0;
                $cur_attr_price_fc_t = isset($attr_price_fc_t[$k]) ? $attr_price_fc_t[$k] : 0;
                $cur_p_attr_price = isset($p_attr_price[$k]) ? $p_attr_price[$k] : 0;
                $cur_p_attr_price_t = isset($p_attr_price_t[$k]) ? $p_attr_price_t[$k] : 0;

                if(is_price($goods_id, 'attr_price', $v, $area_exchange, $where)){
                    $id = is_price($goods_id, 'attr_price', $v, $area_exchange,$where);
                    $price_date=array(
                        'price' => $attr_price[$k],
                        'fen_cheng' => $cur_attr_price_fc,
                        'fencheng_type' => $cur_attr_price_fc_t,
                        'achievements' => $cur_p_attr_price,
                        'achievements_type' => $cur_p_attr_price_t
                    );
                    update_price_area($id,$price_date);
                }
                else{
                    $price_list=array(
                        'goods_id' => $goods_id,
                        'product_sn' => 0,
                        'num' => 0,
                        'price' => $attr_price[$k],
                        'price_type' => 'attr_price',
                        'fen_cheng' => $cur_attr_price_fc,
                        'fencheng_type' => $cur_attr_price_fc_t,
                        'areaid' => $v,
                        'areaid_rate' => $area_exchange,
                        'price_code' => $price_code,
                        'achievements' => $cur_p_attr_price,
                        'achievements_type' => $cur_p_attr_price_t,
                        'hd_id' => $value
                    );
                    $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
                }
            }
        }
        /*贈送消費積分數*/
        if(is_price($goods_id, 'give_integral', $v, $area_exchange)){
            $id = is_price($goods_id, 'give_integral', $v, $area_exchange);
            $price_date=array(
                'price' => $give_integral
            );
            update_price_area($id,$price_date);
        }
        else{
            $price_list=array(
                'goods_id' => $goods_id,
                'product_sn' => 0,
                'num' => 0,
                'price' => $give_integral,
                'price_type' => 'give_integral',
                'fen_cheng' => 0,
                'fencheng_type' => 0,
                'areaid' => $v,
                'areaid_rate' => $area_exchange,
                'price_code' => $price_code,
                'achievements' => 0,
                'achievements_type' => 0,
                'hd_id' => 0
            );
            $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
        }
        /*贈送等級積分數*/
        if(is_price($goods_id, 'rank_integral', $v, $area_exchange)){
            $id = is_price($goods_id, 'rank_integral', $v, $area_exchange);
            $price_date=array(
                'price' => $rank_integral
            );
            update_price_area($id,$price_date);
        }
        else{
            $price_list=array(
                'goods_id' => $goods_id,
                'product_sn' => 0,
                'num' => 0,
                'price' => $rank_integral,
                'price_type' => 'rank_integral',
                'fen_cheng' => 0,
                'fencheng_type' => 0,
                'areaid' => $v,
                'areaid_rate' => $area_exchange,
                'price_code' => $price_code,
                'achievements' => 0,
                'achievements_type' => 0,
                'hd_id' => 0
            );
            $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
        }
        /*積分購買金額*/
        if(is_price($goods_id, 'integral', $v, $area_exchange)){
            $id = is_price($goods_id, 'integral', $v, $area_exchange);
            $price_date=array(
                'price' => $integral
            );
            update_price_area($id,$price_date);
        }
        else{
            $price_list=array(
                'goods_id' => $goods_id,
                'product_sn' => 0,
                'num' => 0,
                'price' => $integral,
                'price_type' => 'integral',
                'fen_cheng' => 0,
                'fencheng_type' => 0,
                'areaid' => $v,
                'areaid_rate' => $area_exchange,
                'price_code' => $price_code,
                'achievements' => 0,
                'achievements_type' => 0,
                'hd_id' => 0
            );
            $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
        }
        /*團購*/
        foreach($group_id as $k=>$value){
            $num = empty($_POST['num_'.$value]) ? array() : $_POST['num_'.$value]; //數量
            $group_price = empty($_POST['p_tuan_price_'.$value]) ? array() : $_POST['p_tuan_price_'.$value]; //價格
            $group_price_fc = empty($_POST['p_tuan_price_fc_'.$value]) ? array() : $_POST['p_tuan_price_fc_'.$value]; //分成
            $group_price_fc_t = empty($_POST['p_tuan_price_j_fc_t_'.$value]) ? array() : $_POST['p_tuan_price_j_fc_t_'.$value]; //分成方式
            $p_group_price = empty($_POST['p_tuan_price_jx_'.$value]) ? array() : $_POST['p_tuan_price_jx_'.$value]; //員工傭金
            $p_group_price_t = empty($_POST['p_tuan_price_jx_fc_t_'.$value]) ? array() : $_POST['p_tuan_price_jx_fc_t_'.$value]; //員工傭金方式

            /*保證金*/
            $where = ' and hd_id ='.$value;
            if(is_price($goods_id, 'group_price_deposit', $v, $area_exchange, $where)){
                $id = is_price($goods_id, 'group_price_deposit', $v, $area_exchange,$where);
                $price_date=array(
                    'price' => $deposit[$k],
                    'fen_cheng' => 0,
                    'fencheng_type' => 0,
                    'achievements' => 0,
                    'achievements_type' => 0
                );
                update_price_area($id,$price_date);
            }
            else{
                $price_list=array(
                    'goods_id' => $goods_id,
                    'product_sn' => 0,
                    'num' => 0,
                    'price' => $deposit[$k],
                    'price_type' => 'group_price_deposit',
                    'fen_cheng' => 0,
                    'fencheng_type' => 0,
                    'areaid' => $v,
                    'areaid_rate' => $area_exchange,
                    'price_code' => $price_code,
                    'achievements' => 0,
                    'achievements_type' => 0,
                    'hd_id' => $value
                );
                $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
            }

            /*團購數量價格*/
            foreach($num as $key=>$va){
                $where = ' and hd_id ='.$value.' and num = '.$va;
                
                // 修复 Undefined offset: 增加 isset 判断并给定默认值
                $cur_group_price = isset($group_price[$key]) ? $group_price[$key] : 0;
                $cur_group_price_fc = isset($group_price_fc[$key]) ? $group_price_fc[$key] : 0;
                $cur_group_price_fc_t = isset($group_price_fc_t[$key]) ? $group_price_fc_t[$key] : 0;
                $cur_p_group_price = isset($p_group_price[$key]) ? $p_group_price[$key] : 0;
                $cur_p_group_price_t = isset($p_group_price_t[$key]) ? $p_group_price_t[$key] : 0;

                if(is_price($goods_id, 'group_price', $v, $area_exchange, $where)){
                    $id = is_price($goods_id, 'group_price', $v, $area_exchange,$where);
                    $price_date=array(
                        'price' => $cur_group_price,
                        'fen_cheng' => $cur_group_price_fc,
                        'fencheng_type' => $cur_group_price_fc_t,
                        'achievements' => $cur_p_group_price,
                        'achievements_type' => $cur_p_group_price_t
                    );
                    update_price_area($id,$price_date);
                }
                else{
                    $price_list=array(
                        'goods_id' => $goods_id,
                        'product_sn' => 0,
                        'num' => $va,
                        'price' => $cur_group_price,
                        'price_type' => 'group_price',
                        'fen_cheng' => $cur_group_price_fc,
                        'fencheng_type' => $cur_group_price_fc_t,
                        'areaid' => $v,
                        'areaid_rate' => $area_exchange,
                        'price_code' => $price_code,
                        'achievements' => $cur_p_group_price,
                        'achievements_type' => $cur_p_group_price_t,
                        'hd_id' => $value
                    );
                    $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
                }
            }
        }
        /*數量優惠售價*/
        if(count($volume_number)!=0){
            $sql="DELETE FROM ".$ecs->table('price_area')." WHERE goods_id = ".$goods_id." and price_type = 'volume_price' and areaid_rate = ".
                $area_exchange." and areaid = ".$v;
            $db->query($sql);
            foreach($volume_number as $k=>$value){
                if(isset($volume_price[$k]) && $volume_price[$k]){
                    // 修复 Undefined offset
                    $cur_volume_price_fc = isset($volume_price_fc[$k]) ? $volume_price_fc[$k] : 0;
                    $cur_volume_price_fc_t = isset($volume_price_fc_t[$k]) ? $volume_price_fc_t[$k] : 0;
                    $cur_p_volume_price = isset($p_volume_price[$k]) ? $p_volume_price[$k] : 0;
                    $cur_p_volume_price_t = isset($p_volume_price_t[$k]) ? $p_volume_price_t[$k] : 0;

                    $price_list=array(
                        'goods_id' => $goods_id,
                        'product_sn' => 0,
                        'num' => $value,
                        'price' => $volume_price[$k],
                        'price_type' => 'volume_price',
                        'fen_cheng' => $cur_volume_price_fc,
                        'fencheng_type' => $cur_volume_price_fc_t,
                        'areaid' => $v,
                        'areaid_rate' => $area_exchange,
                        'price_code' => $price_code,
                        'achievements' => $cur_p_volume_price,
                        'achievements_type' => $cur_p_volume_price_t,
                        'hd_id' => 0
                    );
                    $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
                }
            }
        }
        /*同款貨品數量優惠售價*/
        if(count($sn_volume_number)!=0){
            $sql="DELETE FROM ".$ecs->table('price_area')." WHERE goods_id = ".$goods_id." and price_type = 'sn_volume_price' and areaid_rate = ".$area_exchange." and areaid = ".$v;
            $db->query($sql);

            foreach($sn_volume_number as $k=>$value){
                if(isset($sn_volume_price[$k]) && $sn_volume_price[$k]){
                    // 修复 Undefined offset
                    $cur_product_sn = isset($product_sn[$k]) ? $product_sn[$k] : '';
                    $cur_sn_volume_price_fc = isset($sn_volume_price_fc[$k]) ? $sn_volume_price_fc[$k] : 0;
                    $cur_sn_volume_price_fc_t = isset($sn_volume_price_fc_t[$k]) ? $sn_volume_price_fc_t[$k] : 0;
                    $cur_p_sn_volume_price = isset($p_sn_volume_price[$k]) ? $p_sn_volume_price[$k] : 0;
                    $cur_p_sn_volume_price_t = isset($p_sn_volume_price_t[$k]) ? $p_sn_volume_price_t[$k] : 0;

                    $price_list=array(
                        'goods_id' => $goods_id,
                        'product_sn' => $cur_product_sn,
                        'num' => $value,
                        'price' => $sn_volume_price[$k],
                        'price_type' => 'sn_volume_price',
                        'fen_cheng' => $cur_sn_volume_price_fc,
                        'fencheng_type' => $cur_sn_volume_price_fc_t,
                        'areaid' => $v,
                        'areaid_rate' => $area_exchange,
                        'price_code' => $price_code,
                        'achievements' => $cur_p_sn_volume_price,
                        'achievements_type' => $cur_p_sn_volume_price_t,
                        'hd_id' => 0
                    );
                    $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
                }
            }
        }
    }

    $link[] = array('href' => 'goods.php?act=add_price&goods_id='.$goods_id.'&area_exchange='.$area_exchange.'&radio_area=0', 'text' => "繼續添加");
    $link[] = array('href' => 'goods.php?act=list', 'text' => "商品列表");

    sys_msg("價格設置成功", 0, $link);
}
elseif ($_REQUEST['act'] == 'edit_price_area_goods'){
    check_authz_json('goods_manage');

    $id       = $_POST['id'];
    $p_value = explode('-',$id);
    $price    = floatval($_POST['val']);
    if ($p_value[3] < 0 || $p_value[3] == 0 && $_POST['val'] != "$price")
    {
        make_json_error($_LANG['shop_price_invalid']);
    }
    else
    {   
        $res_search = $db->getRow("SELECT * FROM ".$ecs->table('price_area')." WHERE goods_id = ".$p_value[3]." and areaid = ".$p_value[1]." 
        and areaid_rate = ".$p_value[2]." and price_type = '".$p_value[0]."'");
            
        $sql = 'UPDATE ' . $ecs->table('price_area') . " SET price = '$price' where goods_id = ".$p_value[3]." and areaid = ".$p_value[1]." and areaid_rate = ".
        $p_value[2]." and price_type = '".$p_value[0]."'";
        if($p_value[0] == 'shop_price')
        {
        	$market_price = $price+$price*0.3;
        	$sql_market = 'UPDATE ' . $ecs->table('price_area') . " SET price = '$market_price' where goods_id = ".$p_value[3]." and areaid = ".$p_value[1]." and areaid_rate = ".
        			$p_value[2]." and price_type = '".'market_price'."'";
        	$db->query($sql_market);
        }
        /*更新日志*/
        $content = '把商品ID'.$p_value[3].'属性为'.$p_value[0].'值'.$res_search['price'].'改为'.$price;
        admin_log($content , 'edit', '');
        if ($db->query($sql))
        {
            clear_cache_files();
            make_json_result(number_format($price, 2, '.', ''));
        }
    }
}

elseif ($_REQUEST['act'] == 'edit_price_area_goods_list'){
    check_authz_json('goods_manage');

    $id       = $_POST['id'];
    $price    = floatval($_POST['val']);
	$price_type = $db->getOne("SELECT price_type FROM ".$ecs->table('price_area')." WHERE id = ".$id);
    if ($id < 0 || $id == 0 && $_POST['val'] != "$price")
    {
        make_json_error($_LANG['shop_price_invalid']);
    }
    else
    {
    	if($price_type!='volume_price'&&$price_type!='sn_volume_price'){
    		$sql = 'UPDATE ' . $ecs->table('price_area') . " SET price = '$price' where id = ".$id;
    	}elseif($price>0){
    		$sql = 'UPDATE ' . $ecs->table('price_area') . " SET price = '$price' where id = ".$id;
    	}else 
    	{
    		$sql = "DELETE FROM ".$ecs->table('price_area')." where id = $id";
    	}

        if ($db->query($sql))
        {
            clear_cache_files();
            make_json_result(number_format($price, 2, '.', ''));
        }
    }
}

/*------------------------------------------------------ */
//-- 檢查價格表是否有數據
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'check_price')
{
    check_authz_json('goods_manage');

    $goods_id = intval($_REQUEST['goods_id']);
    $check = $_REQUEST['check'];
    $list = explode('|',$check);

    $res = array();
    foreach($list as $v){
        if($v){
            $sql="select count(*) from ".$ecs->table('price_area')." where goods_id = ".$goods_id." and areaid =".$v;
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
            $areaname .= get_areaname($va).",";
        }
        $result['areaname'] = $areaname;
        $result['check'] = false;
    }

    make_json_result($result);
}

/*------------------------------------------------------ */
//-- 添加新商品 编辑商品
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'add' || $_REQUEST['act'] == 'edit' || $_REQUEST['act'] == 'copy')
{

    include_once(ROOT_PATH . 'includes/fckeditor/fckeditor.php'); // 包含 html editor 类文件

    $is_add = $_REQUEST['act'] == 'add'; // 添加还是编辑的标识
    $is_copy = $_REQUEST['act'] == 'copy'; //是否复制
    $code = empty($_REQUEST['extension_code']) ? '' : trim($_REQUEST['extension_code']);
    $code=$code=='virual_card' ? 'virual_card': '';
	
	// 获取Tag数据（添加上面提到的代码）
    $sql = "SELECT t.tag_id, t.name_zh, t.tag_code, t.prefix_code, p.prefix_zh 
            FROM " . $ecs->table('tag') . " AS t
            LEFT JOIN " . $ecs->table('prefix') . " AS p ON t.prefix_code = p.prefix_code
            WHERE t.is_enabled = 1 
            ORDER BY p.prefix_zh, t.name_zh";
    $all_tags = $db->getAll($sql);
    
    $grouped_tags = array();
    foreach ($all_tags as $tag) {
        $prefix_name = $tag['prefix_zh'] ? $tag['prefix_zh'] : $tag['prefix_code'];
        $grouped_tags[$prefix_name][] = $tag;
    }
    
    $goods_tag_ids = array();
    if (isset($goods_id) && $goods_id > 0) {
        $sql = "SELECT tag_id FROM " . $ecs->table('goods_tag') . " WHERE goods_id = '$goods_id'";
        $associated_tags = $db->getAll($sql);
        foreach ($associated_tags as $tag) {
            $goods_tag_ids[] = $tag['tag_id'];
        }
    }
    
    $smarty->assign('grouped_tags', $grouped_tags);
    $smarty->assign('goods_tag_ids', $goods_tag_ids);
	
	// 1. 查询所有启用的alt标签
$sql = "SELECT tag_id, tag_name_cn, tag_name_en 
        FROM ecs_goods_gallery_alt_tag 
        WHERE is_enable = 1 
        ORDER BY sort ASC, create_time DESC";
$alt_tags = $db->getAll($sql);
$alt_tags = (is_array($alt_tags) && !empty($alt_tags)) ? $alt_tags : [];

// 整理标签数组：key为tag_id，方便后续判断
$tag_map = [];
foreach ($alt_tags as $tag) {
    $tag_map[$tag['tag_id']] = $tag;
}
$smarty->assign('alt_tags', $alt_tags);
$smarty->assign('tag_map', $tag_map); // 传递标签映射表

// 2. 编辑商品时，处理旧图片（提前标记每个标签是否选中）
if (isset($goods_id) && $goods_id > 0 && intval($goods_id) > 0) {
    $goods_id_int = intval($goods_id);
    $img_list = $db->getAll("SELECT * FROM ecs_goods_gallery WHERE goods_id = {$goods_id_int} ORDER BY order_by ASC");
    $img_list = is_array($img_list) ? $img_list : [];
    
    $processed_img_list = [];
    foreach ($img_list as $single_img) {
        // 初始化标签选中状态
        $single_img['selected_alt_tag_ids'] = [];
        $single_img['tag_selected'] = []; // 新增：标记每个tag是否选中
        
        if (isset($single_img['img_id']) && intval($single_img['img_id']) > 0) {
            $img_id_int = intval($single_img['img_id']);
            $relation_sql = "SELECT tag_id FROM ecs_goods_gallery_alt_relation WHERE img_id = {$img_id_int}";
            $selected_tags = $db->getAll($relation_sql);
            
            if (is_array($selected_tags) && count($selected_tags) > 0) {
                $single_img['selected_alt_tag_ids'] = array_column($selected_tags, 'tag_id');
                $single_img['selected_alt_tag_ids'] = is_array($single_img['selected_alt_tag_ids']) ? $single_img['selected_alt_tag_ids'] : [];
                
                // 提前标记每个tag是否选中（核心：模板直接用这个标记）
                foreach ($single_img['selected_alt_tag_ids'] as $tag_id) {
                    $single_img['tag_selected'][$tag_id] = true;
                }
            }
        }
        
        $processed_img_list[] = $single_img;
    }
    
    $smarty->assign('img_list', $processed_img_list);
} else {
    $smarty->assign('img_list', []);
}

// 将数据赋值给模板
$smarty->assign('alt_tags', $alt_tags);


	
    if ($code == 'virual_card')
    {
        admin_priv('virualcard'); // 检查权限
    }
    else
    {
        admin_priv('goods_manage'); // 检查权限
    }
	
    /*地区列表*/
    $area_exchange_rate = area_exchange_rate_list();
    foreach ($area_exchange_rate as $k=>$v)
    {
        $area_exchange_rate[$k]['area_list'] = areaname_list(" WHERE AreaExchangeRateId='".$v['area_exchange_rate_id']."'");
    }

    $smarty->assign('area_exchange_rate',$area_exchange_rate);

    /* 供货商名 */
    $suppliers_list_name = suppliers_list_name();
    $suppliers_exists = 1;
    if (empty($suppliers_list_name))
    {
        $suppliers_exists = 0;
    }
    $smarty->assign('suppliers_exists', $suppliers_exists);
    $smarty->assign('suppliers_list_name', $suppliers_list_name);

    /*商品归属国家*/
    $country_list_name = country_list_name();

    $smarty->assign('country_list_name',$country_list_name);

    unset($suppliers_list_name, $suppliers_exists);

    /* 如果是安全模式，检查目录是否存在 */
    if (ini_get('safe_mode') == 1 && (!file_exists('../' . IMAGE_DIR . '/'.date('Ym')) || !is_dir('../' . IMAGE_DIR . '/'.date('Ym'))))
    {
        if (@!mkdir('../' . IMAGE_DIR . '/'.date('Ym'), 0777))
        {
            $warning = sprintf($_LANG['safe_mode_warning'], '../' . IMAGE_DIR . '/'.date('Ym'));
            $smarty->assign('warning', $warning);
        }
    }

    /* 如果目录存在但不可写，提示用户 */
    elseif (file_exists('../' . IMAGE_DIR . '/'.date('Ym')) && file_mode_info('../' . IMAGE_DIR . '/'.date('Ym')) < 2)
    {
        $warning = sprintf($_LANG['not_writable_warning'], '../' . IMAGE_DIR . '/'.date('Ym'));
        $smarty->assign('warning', $warning);
    }
    $areaname_list =  areaname_list();
    $areaname_list_sl = $areaname_list;
    $areaname_online = area_exchange_rate_list();

    /* 取得商品信息 */
    if ($is_add)
    {
        /* 默认值 */
        $last_choose = array(0, 0);
        if (!empty($_COOKIE['ECSCP']['last_choose']))
        {
            $last_choose = explode('|', $_COOKIE['ECSCP']['last_choose']);
        }
        $goods = array(
            'goods_id'      => 0,
            'goods_desc'    => '',
            'cat_id'        => $last_choose[0],
            'brand_id'      => $last_choose[1],
            'is_on_sale'    => '1',
            'is_alone_sale' => '1',
            'is_shipping' => '0',
            'other_cat'     => array(), // 扩展分类
            'goods_type'    => 0,       // 商品类型
            'shop_price'    => 0,
            'promote_price' => 0,
            'market_price'  => 0,
            'integral'      => 0,
            'goods_number'  => 0,
            'warn_number'   => 0,
            'promote_start_date' => local_date('Y-m-d'),
            'promote_end_date'   => local_date('Y-m-d', local_strtotime('+1 month')),
            'goods_weight'  => 300,
        	'goods_weight_by_unit'=>200,
            'give_integral' => 0,
            'rank_integral' => 0,
        	'jsr_fc'=>0,
        	'fwr_fc'=>0,
        	'xsr_fc'=>0,
        	'wcfw_fc'=>0,
            'is_kc_number'=>1,
        	'jian_ge'=>30	
        		
        );

        if ($code != '')
        {
            $goods['goods_number'] = 0;
        }

        /* 关联商品 */
        $link_goods_list = array();
        $sql = "DELETE FROM " . $ecs->table('link_goods') .
            " WHERE (goods_id = 0 OR link_goods_id = 0)" .
            " AND admin_id = '$_SESSION[admin_id]'";
        $db->query($sql);

        /* 组合商品 */
        $group_goods_list = array();
        $sql = "DELETE FROM " . $ecs->table('group_goods') .
            " WHERE parent_id = 0 AND admin_id = '$_SESSION[admin_id]'";
        $db->query($sql);

        /* 关联文章 */
        $goods_article_list = array();
        $sql = "DELETE FROM " . $ecs->table('goods_article') .
            " WHERE goods_id = 0 AND admin_id = '$_SESSION[admin_id]'";
        $db->query($sql);

        /* 属性 */
        $sql = "DELETE FROM " . $ecs->table('goods_attr') . " WHERE goods_id = 0";
        $db->query($sql);

        /* 图片列表 */
        $img_list = array();
    }
    else
    { 
        /* 商品信息 */
        $sql = "SELECT * FROM " . $ecs->table('goods') . " WHERE goods_id = '$_REQUEST[goods_id]'";
        $goods = $db->getRow($sql);
		$goods_id = $_REQUEST['goods_id'];
		
		// 获取Tag数据（添加上面提到的代码）
    $sql = "SELECT t.tag_id, t.name_zh, t.tag_code, t.prefix_code, p.prefix_zh 
            FROM " . $ecs->table('tag') . " AS t
            LEFT JOIN " . $ecs->table('prefix') . " AS p ON t.prefix_code = p.prefix_code
            WHERE t.is_enabled = 1 
            ORDER BY p.prefix_zh, t.name_zh";
    $all_tags = $db->getAll($sql);
    
    $grouped_tags = array();
    foreach ($all_tags as $tag) {
        $prefix_name = $tag['prefix_zh'] ? $tag['prefix_zh'] : $tag['prefix_code'];
        $grouped_tags[$prefix_name][] = $tag;
    }
    
    $goods_tag_ids = array();
    if (isset($goods_id) && $goods_id > 0) {
        $sql = "SELECT tag_id FROM " . $ecs->table('goods_tag') . " WHERE goods_id = '$goods_id'";
        $associated_tags = $db->getAll($sql);
        foreach ($associated_tags as $tag) {
            $goods_tag_ids[] = $tag['tag_id'];
        }
    }
    
    $smarty->assign('grouped_tags', $grouped_tags);
    $smarty->assign('goods_tag_ids', $goods_tag_ids);
	
	// 1. 查询所有启用的alt标签
// 1. 查询所有启用的alt标签
// 1. 查询所有启用的alt标签
$sql = "SELECT tag_id, tag_name_cn, tag_name_en 
        FROM ecs_goods_gallery_alt_tag 
        WHERE is_enable = 1 
        ORDER BY sort ASC, create_time DESC";
$alt_tags = $db->getAll($sql);
$alt_tags = (is_array($alt_tags) && !empty($alt_tags)) ? $alt_tags : array();

$tag_map = array();
foreach ($alt_tags as $tag) {
    $tag_map[$tag['tag_id']] = $tag;
}
$smarty->assign('alt_tags', $alt_tags);
$smarty->assign('tag_map', $tag_map);

// 2. 编辑商品时，处理旧图片
if (isset($goods_id) && $goods_id > 0) {
    $goods_id_int = intval($goods_id);
    $img_list = $db->getAll("SELECT * FROM ecs_goods_gallery WHERE goods_id = {$goods_id_int} ORDER BY order_by ASC");
    $img_list = is_array($img_list) ? $img_list : array();
    
    $processed_img_list = array();
    
    foreach ($img_list as $img) {
        $img['selected_alt_tag_ids'] = array();
        
        if (isset($img['img_id']) && intval($img['img_id']) > 0) {
            $img_id_int = intval($img['img_id']);
            $selected_tags = $db->getAll("SELECT tag_id FROM ecs_goods_gallery_alt_relation WHERE img_id = {$img_id_int}");
            
            if (is_array($selected_tags) && !empty($selected_tags)) {
                foreach ($selected_tags as $row) {
                    $img['selected_alt_tag_ids'][$row['tag_id']] = 1;
                }
            }
        }
        
        // 为每个图片生成完整的标签HTML
        $cn_html = '<span style="font-size:12px; color:#666;">中文：</span>';
        $en_html = '<span style="font-size:12px; color:#666;">英文：</span>';
        
        if (!empty($alt_tags)) {
            foreach ($alt_tags as $tag) {
                $tag_id = $tag['tag_id'];
                $checked_cn = (isset($img['selected_alt_tag_ids'][$tag_id]) && $img['selected_alt_tag_ids'][$tag_id] == 1) ? 'checked' : '';
                $checked_en = (isset($img['selected_alt_tag_ids'][$tag_id]) && $img['selected_alt_tag_ids'][$tag_id] == 1) ? 'checked' : '';
                
                $cn_html .= '
                <label style="display:inline-block; margin:0 5px; font-size:12px;">
                    <input type="checkbox" 
                        name="old_alt_tag_ids[' . $img['img_id'] . '][]" 
                        value="' . $tag_id . '" 
                        data-type="cn"
                        data-tag-id="' . $tag_id . '"
                        ' . $checked_cn . ' 
                        onclick="syncAltTag(this)" />
                    ' . htmlspecialchars($tag['tag_name_cn']) . '
                </label>';
                
                $en_html .= '
                <label style="display:inline-block; margin:0 5px; font-size:12px;">
                    <input type="checkbox" 
                        name="old_alt_tag_ids_en[' . $img['img_id'] . '][]" 
                        value="' . $tag_id . '" 
                        data-type="en"
                        data-tag-id="' . $tag_id . '"
                        ' . $checked_en . ' 
                        onclick="syncAltTag(this)" />
                    ' . htmlspecialchars($tag['tag_name_en']) . '
                </label>';
            }
        } else {
            $cn_html .= '<span style="color:#999; font-size:12px;">暂无可用标签</span>';
            $en_html .= '<span style="color:#999; font-size:12px;">暂无可用标签</span>';
        }
        
        // 关键：使用unescape修饰符需要的格式
        $img['cn_tags_html'] = $cn_html;
        $img['en_tags_html'] = $en_html;
        
        $processed_img_list[] = $img;
    }
    
    $smarty->assign('img_lists', $processed_img_list);
} else {
    $smarty->assign('img_lists', array());
}
		
		
		if(isset($goods['goods_desc'])&&$goods['goods_desc']<>'')
		$goods['goods_desc'] = decodeEmoji($goods['goods_desc']);
	if(isset($goods['goods_desc_en'])&&$goods['goods_desc_en']<>'')
	$goods['goods_desc_en'] = decodeEmoji($goods['goods_desc_en']);
		if($goods['jsr_fc']<1)
		{
			$goods['jsr_fc'] = ($goods['jsr_fc']*100).'%';
		}
		if($goods['fwr_fc']<1)
		{
			$goods['fwr_fc'] = ($goods['fwr_fc']*100).'%';
		}
		if($goods['xsr_fc']<1)
		{
			$goods['xsr_fc'] = ($goods['xsr_fc']*100).'%';
		}
		if($goods['wcfw_fc']<1)
		{
			$goods['wcfw_fc'] = ($goods['wcfw_fc']*100).'%';
		}
// 获取颜色属性ID（假设属性名为"颜色"）
/*$color_attr_id = $db->getOne("SELECT attr_id FROM " . $ecs->table('attribute') . " WHERE attr_name = '颜色' or attr_name ='顏色'");
// 查询该商品的颜色属性值
$color_attrs = $db->getAll("SELECT goods_attr_id, attr_value 
  FROM " . $ecs->table('goods_attr') . " 
  WHERE goods_id = '".$_REQUEST['goods_id']."' AND attr_id = '$color_attr_id'");*/




// 获取所有货品数据
// 获取所有可用的属性（过滤规格属性）
// 获取商品的所有属性
$sql = "SELECT ga.goods_attr_id, ga.attr_value, a.attr_name 
        FROM " . $ecs->table('goods_attr') . " AS ga
        LEFT JOIN " . $ecs->table('attribute') . " AS a ON ga.attr_id = a.attr_id
        WHERE ga.goods_id = '$_REQUEST[goods_id]' 
        ORDER BY a.sort_order ASC, ga.goods_attr_id ASC";
        
$all_attr_values = $db->getAll($sql);
$smarty->assign('color_attrs', $all_attr_values);
$smarty->assign('all_attr_values', $all_attr_values);



// 获取所有货品数据


        $sqlarea = "SELECT promote_areaid,area_shop_price FROM ".$ecs->table('goods') ." WHERE goods_id=".$_REQUEST['goods_id'];
        $listarea_string = $db->getRow($sqlarea);
        $listarea = explode(',', $listarea_string['promote_areaid']);
        foreach ($listarea as $key=>$value)
        {

            foreach ($areaname_list as $k=>$v)
            {
                if($v['areaid'] == $value)
                {
                    $areaname_list[$k]['check_on'] = 1;
                }
            }
        }

        $listarea = explode(',', $listarea_string['area_shop_price']);
        foreach ($listarea as $key=>$value)
        {

            foreach ($areaname_online as $k=>$v)
            {
                if(isset($v['area_exchange_rate_id'])&&$v['area_exchange_rate_id'] == $value)
                {
                    $areaname_online[$k]['check_on'] = 1;
                }
            }
        }

        $sqlarea = "SELECT volume_areaid FROM ".$ecs->table('volume_price') ." WHERE goods_id=".$_REQUEST['goods_id'].' AND product_sn=0';

        $listarea_string = $db->getRow($sqlarea);
		if(isset($listarea_string['volume_areaid']))
        $listarea = explode(',', $listarea_string['volume_areaid']);
        foreach ($listarea as $key=>$value)
        {

            foreach ($areaname_list_sl as $k=>$v)
            {
                if($v['areaid'] == $value)
                {
                    $areaname_list_sl[$k]['check_on'] = 1;
                }
            }
        }




        /* 虚拟卡商品复制时, 将其库存置为0*/
        if ($is_copy && $code != '')
        {
            $goods['goods_number'] = 0;
        }

        if (empty($goods) === true)
        {
            /* 默认值 */
            $goods = array(
                'goods_id'      => 0,
                'goods_desc'    => '',
                'cat_id'        => 0,
                'is_on_sale'    => '1',
                'is_alone_sale' => '1',
                'is_shipping' => '0',
                'other_cat'     => array(), // 扩展分类
                'goods_type'    => 0,       // 商品类型
                'shop_price'    => 0,
                'promote_price' => 0,
                'market_price'  => 0,
                'integral'      => 0,
                'goods_number'  => 0,
                'warn_number'   => 0,
                'promote_start_date' => local_date('Y-m-d'),
                'promote_end_date'   => local_date('Y-m-d', gmstr2tome('+1 month')),
                'goods_weight'  => 300,
                'give_integral' => 0,
                'rank_integral' => 0
            );
        }

        if(strpos($goods['fen_cheng'], '%'))
        {
            $goods['fenchengtype'] = 2;
        }else
        {
            $goods['fenchengtype'] = 1;
        }
        /* 获取商品类型存在规格的类型 */
        $specifications = get_goods_type_specifications();
		if(isset($specifications[$goods['goods_type']]))
        $goods['specifications_id'] = $specifications[$goods['goods_type']];
        $_attribute = get_goods_specifications_list($goods['goods_id']);
        $goods['_attribute'] = empty($_attribute) ? '' : 1;

        /* 根据商品重量的单位重新计算 */
        if ($goods['goods_weight'] > 0)
        {
            $goods['goods_weight_by_unit'] = ($goods['goods_weight'] >= 1) ? $goods['goods_weight'] : ($goods['goods_weight'] / 0.001);
        }

        if (!empty($goods['goods_brief']))
        {
            //$goods['goods_brief'] = trim_right($goods['goods_brief']);
            $goods['goods_brief'] = $goods['goods_brief'];
        }
        if (!empty($goods['keywords']))
        {
            //$goods['keywords']    = trim_right($goods['keywords']);
            $goods['keywords']    = $goods['keywords'];
        }

        /* 如果不是促销，处理促销日期 */
        if (isset($goods['is_promote']) && $goods['is_promote'] == '0')
        {
            unset($goods['promote_start_date']);
            unset($goods['promote_end_date']);
        }
        else
        {
            $goods['promote_start_date'] = local_date('Y-m-d', $goods['promote_start_date']);
            $goods['promote_end_date'] = local_date('Y-m-d', $goods['promote_end_date']);
        }

        $goods['volume_start_date'] = local_date('Y-m-d', $goods['volume_start_date']);
        $goods['volume_end_date'] = local_date('Y-m-d', $goods['volume_end_date']);
        $goods['on_sale_time'] = local_date('Y-m-d', $goods['on_sale_time']);
        /* 如果是复制商品，处理 */
        if ($_REQUEST['act'] == 'copy')
        {
            // 商品信息
            $goods['goods_id'] = 0;
            $goods['goods_sn'] = '';
            $goods['goods_name'] = '';
            $goods['goods_img'] = '';
            $goods['goods_thumb'] = '';
            $goods['original_img'] = '';

            // 扩展分类不变

            // 关联商品
            $sql = "DELETE FROM " . $ecs->table('link_goods') .
                " WHERE (goods_id = 0 OR link_goods_id = 0)" .
                " AND admin_id = '$_SESSION[admin_id]'";
            $db->query($sql);

            $sql = "SELECT '0' AS goods_id, link_goods_id, is_double, '$_SESSION[admin_id]' AS admin_id" .
                " FROM " . $ecs->table('link_goods') .
                " WHERE goods_id = '$_REQUEST[goods_id]' ";
            $res = $db->query($sql);
            while ($row = $db->fetchRow($res))
            {
                $db->autoExecute($ecs->table('link_goods'), $row, 'INSERT');
            }

            $sql = "SELECT goods_id, '0' AS link_goods_id, is_double, '$_SESSION[admin_id]' AS admin_id" .
                " FROM " . $ecs->table('link_goods') .
                " WHERE link_goods_id = '$_REQUEST[goods_id]' ";
            $res = $db->query($sql);
            while ($row = $db->fetchRow($res))
            {
                $db->autoExecute($ecs->table('link_goods'), $row, 'INSERT');
            }

            // 配件
            $sql = "DELETE FROM " . $ecs->table('group_goods') .
                " WHERE parent_id = 0 AND admin_id = '$_SESSION[admin_id]'";
            $db->query($sql);

            $sql = "SELECT 0 AS parent_id, goods_id, goods_price, '$_SESSION[admin_id]' AS admin_id " .
                "FROM " . $ecs->table('group_goods') .
                " WHERE parent_id = '$_REQUEST[goods_id]' ";
            $res = $db->query($sql);
            while ($row = $db->fetchRow($res))
            {
                $db->autoExecute($ecs->table('group_goods'), $row, 'INSERT');
            }

            // 关联文章
            $sql = "DELETE FROM " . $ecs->table('goods_article') .
                " WHERE goods_id = 0 AND admin_id = '$_SESSION[admin_id]'";
            $db->query($sql);

            $sql = "SELECT 0 AS goods_id, article_id, '$_SESSION[admin_id]' AS admin_id " .
                "FROM " . $ecs->table('goods_article') .
                " WHERE goods_id = '$_REQUEST[goods_id]' ";
            $res = $db->query($sql);
            while ($row = $db->fetchRow($res))
            {
                $db->autoExecute($ecs->table('goods_article'), $row, 'INSERT');
            }

            // 图片不变

            // 商品属性
            $sql = "DELETE FROM " . $ecs->table('goods_attr') . " WHERE goods_id = 0";
            $db->query($sql);

            $sql = "SELECT 0 AS goods_id, attr_id, attr_value, attr_price " .
                "FROM " . $ecs->table('goods_attr') .
                " WHERE goods_id = '$_REQUEST[goods_id]' ";
            $res = $db->query($sql);
            while ($row = $db->fetchRow($res))
            {
                $db->autoExecute($ecs->table('goods_attr'), addslashes_deep($row), 'INSERT');
            }
        }

        // 扩展分类
        $other_cat_list = array();
        $sql = "SELECT cat_id FROM " . $ecs->table('goods_cat') . " WHERE goods_id = '$_REQUEST[goods_id]'";
        $goods['other_cat'] = $db->getCol($sql);
        foreach ($goods['other_cat'] AS $cat_id)
        {
            $other_cat_list[$cat_id] = cat_list(0, $cat_id);
        }
        $smarty->assign('other_cat_list', $other_cat_list);

        $link_goods_list    = get_linked_goods($goods['goods_id']); // 关联商品
        $group_goods_list   = get_group_goods($goods['goods_id']); // 配件
        $goods_article_list = get_goods_articles($goods['goods_id']);   // 关联文章

        /* 商品图片路径 */
        if (isset($GLOBALS['shop_id']) && ($GLOBALS['shop_id'] > 10) && !empty($goods['original_img']))
        {
            $goods['goods_img'] = get_image_path($_REQUEST['goods_id'], $goods['goods_img']);
            $goods['goods_thumb'] = get_image_path($_REQUEST['goods_id'], $goods['goods_thumb'], true);
        }

        /* 图片列表 */
        $sql = "SELECT * FROM " . $ecs->table('goods_gallery') . " WHERE goods_id = '$goods[goods_id]' order by order_by";
        $img_list = $db->getAll($sql);

        /*视频列表*/
        $sqlvideo = " SELECT * FROM ".$ecs->table('goods_video')." WHERE goods_id = '$goods[goods_id]' order by order_by";
        $video_list = $db->getAll($sqlvideo);
        $smarty->assign('video_list',$video_list);
        /*视频列表*/
        /* 格式化相册图片路径 */
        if (isset($GLOBALS['shop_id']) && ($GLOBALS['shop_id'] > 0))
        {
            foreach ($img_list as $key => $gallery_img)
            {
                $gallery_img[$key]['img_url'] = get_image_path($gallery_img['goods_id'], $gallery_img['img_original'], false, 'gallery');
                $gallery_img[$key]['thumb_url'] = get_image_path($gallery_img['goods_id'], $gallery_img['img_original'], true, 'gallery');
            }
        }
        else
        {
            foreach ($img_list as $key => $gallery_img)
            {
                $gallery_img[$key]['thumb_url'] = '../' . (empty($gallery_img['thumb_url']) ? $gallery_img['img_url'] : $gallery_img['thumb_url']);
            }
        }
    }
// 获取所有的关键字分类
$sql_type = "SELECT * FROM " . $ecs->table('keywords_type') . " ORDER BY order_by ASC";
$keywords_types = $db->getAll($sql_type);
$smarty->assign('keywords_types', $keywords_types);

// 获取当前选择的分类ID（默认为1）
$current_kid = isset($goods['k_id']) ? intval($goods['k_id']) : 1;
if($current_kid==0)
{
	$current_kid = 1;
}
$smarty->assign('current_kid', $current_kid);

// 获取关键字列表（包含ID对应关系）- 根据选择的分类
$sql = "SELECT id, keywords, keywords_en FROM " . $ecs->table('keywords_list') . " WHERE k_id = '$current_kid'";
$keywords_list = $db->getAll($sql);

// 创建关键字对数组，保留ID关联
$keyword_pairs = array();
foreach ($keywords_list as $item) {
    if (!empty($item['keywords']) || !empty($item['keywords_en'])) {
        $keyword_pairs[] = array(
            'id' => $item['id'],
            'chinese' => trim($item['keywords']),
            'english' => trim($item['keywords_en'])
        );
    }
}

// 将关键字对传递到模板
$smarty->assign('keyword_pairs', $keyword_pairs);

// 将商品现有关键字转换为数组（用于前端默认选中）
$goods_keywords_arr = !empty($goods['keywords']) ? explode(',', $goods['keywords']) : array();
$goods_keywords_en_arr = !empty($goods['keywords_en']) ? explode(',', $goods['keywords_en']) : array();

// 分配给模板
$smarty->assign('goods_keywords_arr', $goods_keywords_arr);
$smarty->assign('goods_keywords_en_arr', $goods_keywords_en_arr);
// 获取所有标签组和标签
$sql = "SELECT p.prefix_id, p.prefix_code, p.prefix_zh 
        FROM " . $ecs->table('prefix') . " AS p 
        WHERE p.is_visible = 1 
        ORDER BY p.prefix_code";
$tag_groups = $db->getAll($sql);

foreach ($tag_groups as $key => $group) {
    // 获取该分组下的所有标签
    $sql = "SELECT t.tag_id, t.tag_code, t.name_zh, t.name_en, t.is_hot, t.sort_order 
            FROM " . $ecs->table('tag') . " AS t 
            WHERE t.prefix_code = '" . $group['prefix_code'] . "' 
            AND t.is_visible = 1 
            AND t.is_enabled = 1 
            ORDER BY t.sort_order DESC, t.tag_id ASC";
    $tags = $db->getAll($sql);
    
    // 检查哪些标签已经被当前商品使用
    foreach ($tags as $k => $tag) {
        $sql = "SELECT COUNT(*) FROM " . $ecs->table('goods_tag') . " 
                WHERE tag_id = '" . $tag['tag_id'] . "' 
                AND goods_id = '" . $goods['goods_id'] . "'";
        $tags[$k]['selected'] = $db->getOne($sql) > 0;
    }
    
    $tag_groups[$key]['tags'] = $tags;
}

$smarty->assign('tag_groups', $tag_groups);

    /* 拆分商品名称样式 */
    $goods_name_style = explode('+', empty($goods['goods_name_style']) ? '+' : $goods['goods_name_style']);

    $js_list = array();
	if(isset($goods['js_yd']))
	{
		$js = explode(',',$goods['js_yd']);
    }else
	{
		$js = array();
	}
	foreach($areaname_online as $v){
        foreach($js as $j){
            if($j == $v['area_exchange_rate_id']){
                $v['is_onlie'] = 1;
            }
        }
        $js_list[]=$v;
    }

    /* 创建 html editor */
    create_html_editor('goods_desc', $goods['goods_desc']);
	
   //create_html_ckeditor5('goods_desc', $goods['goods_desc']);


	
	if(isset($goods['goods_desc_en']))
	{}else
	{
		$goods['goods_desc_en'] = '';
	}
    create_html_editor('goods_desc_en', $goods['goods_desc_en']);
    $smarty->assign('areaname_online',$areaname_online);
    $smarty->assign('areaname_list',$areaname_list);
    $smarty->assign('js_list',$js_list);

    /* 模板赋值 */
    $smarty->assign('code',    $code);
    $smarty->assign('ur_here', $is_add ? (empty($code) ? $_LANG['02_goods_add'] : $_LANG['51_virtual_card_add']) : ($_REQUEST['act'] == 'edit' ? $_LANG['edit_goods'] : $_LANG['copy_goods']));
    $smarty->assign('action_link', list_link($is_add, $code));
    $smarty->assign('goods', $goods);
    $smarty->assign('goods_name_color', $goods_name_style[0]);
    $smarty->assign('goods_name_style', $goods_name_style[1]);
    $smarty->assign('cat_list', cat_list(0, $goods['cat_id']));
    /*按需求从新做分类显示*/
    $sql = " select * from ".$ecs->table('category')." where cat_id=".$goods['cat_id'];
    $lastmess = $db->getRow($sql);
    if(isset($lastmess['parent_id'])&&$lastmess['parent_id']!=0)//最多四级
    {
    	$sql = " select * from ".$ecs->table('category')." where cat_id=".$lastmess['parent_id'];
    	$towmes = $db->getRow($sql);
    	if(isset($towmes['parent_id'])&&$towmes['parent_id']!=0)
    	{
    		$sql = " select * from ".$ecs->table('category')." where cat_id=".$towmes['parent_id'];
    		$threejmes = $db->getRow($sql);
    		if(isset($threejmes['parent_id'])&&$threejmes['parent_id']!=0)
    		{
    			$sql = " select * from ".$ecs->table('category')." where cat_id=".$threejmes['parent_id'];
    			$fourjmes = $db->getRow($sql);
    		}
    	}
    }
    
    $sql = "select * from ".$ecs->table('category')." WHERE parent_id=0 ";
    $one = $db->getAll($sql);
    //var_dump($one);die;
    /*按需求从新做分类显示*/
    $smarty->assign('brand_list', get_brand_list());
    $smarty->assign('unit_list', get_unit_list());
    $smarty->assign('user_rank_list', get_user_rank_list());
    $smarty->assign('weight_unit', $is_add ? '0.001' : ($goods['goods_weight'] >= 1 ? '1' : '0.001'));
    $smarty->assign('cfg', $_CFG);
    $smarty->assign('form_act', $is_add ? 'insert' : ($_REQUEST['act'] == 'edit' ? 'update' : 'insert'));
    if ($_REQUEST['act'] == 'add' || $_REQUEST['act'] == 'edit')
    {
        $smarty->assign('is_add', true);
    }
    if(!$is_add)
    {
        $smarty->assign('member_price_list', get_member_price_list($_REQUEST['goods_id']));
    }
    $smarty->assign('link_goods_list', $link_goods_list);
    $smarty->assign('group_goods_list', $group_goods_list);
    $smarty->assign('goods_article_list', $goods_article_list);
    $smarty->assign('img_list', $img_list);
    $smarty->assign('goods_type_list', goods_type_list($goods['goods_type']));
	if(isset($goods['goods_type_search']))
    $smarty->assign('goods_type_search_list', goods_type_search_list($goods['goods_type_search']));
    $smarty->assign('gd', gd_version());
    $smarty->assign('thumb_width', $_CFG['thumb_width']);
    $smarty->assign('thumb_height', $_CFG['thumb_height']);
    $smarty->assign('goods_attr_html', build_attr_html($goods['goods_type'], $goods['goods_id']));
	if(isset($goods['goods_type_search']))
    $smarty->assign('goods_attr_search_html', build_attr_search_html($goods['goods_type_search'], $goods['goods_id']));
    $smarty->assign('goods_edit_attr_html', build_attr_html_edit($goods['goods_type'], $goods['goods_id']));
    $volume_price_list = '';
    if(isset($_REQUEST['goods_id']))
    {
        $volume_price_list = get_volume_price_list($_REQUEST['goods_id']);
    }
    if (empty($volume_price_list))
    {
        $volume_price_list = array('0'=>array('number'=>'','price'=>''));
    }
    /*if(!empty($_REQUEST[goods_id]))
    {

        $sqlarea = "SELECT volume_areaid FROM ".$ecs->table('volume_price') ." WHERE goods_id=".$_REQUEST[goods_id];
    }*/

    $smarty->assign('volume_price_list', $volume_price_list);
    $smarty->assign('areaname_list_sl',$areaname_list_sl);

    if (!$is_add && $_REQUEST['act'] == 'edit' && !empty($goods['goods_id'])) {
        require_once ROOT_PATH . 'includes/lib_nested_size_goods.php';
        $smarty->assign('nested_size_goods_edit', nested_size_goods_edit_summary((int) $goods['goods_id']));
        $smarty->assign(
            'nested_size_confirm_js',
            isset($_LANG['nested_size_goods_edit_confirm']) ? addslashes($_LANG['nested_size_goods_edit_confirm']) : ''
        );
    } else {
        $smarty->assign('nested_size_goods_edit', false);
        $smarty->assign('nested_size_confirm_js', '');
    }

    /* 显示商品信息页面 */
    assign_query_info();
    $smarty->display('goods_info.htm');
}
elseif($_REQUEST['act'] == 'goods_attr_search')
{
	/* 模板赋值 */
	$smarty->assign('ur_here',     '商品属性导到商品属性搜索');
	$smarty->assign('full_page',   1);

	$smarty->assign('filter',      $list['filter']);

	/* 显示页面 */
	assign_query_info();
	$smarty->display('goods_attr_search.htm');
}
elseif($_REQUEST['act'] == 'insert_pro_search'){
	$goods_id = empty($_GET['goods_id'])? 0 : intval($_GET['goods_id']);

	$sql = "select goods_id from ".$ecs->table('goods')." where goods_id > ".$goods_id;
	$goods_id = $GLOBALS['db']->getOne($sql);

	if(empty($goods_id)){
		make_json_error('补全完成');
	}
	$res['goods_id'] = $goods_id;

	$sql = " SELECT goods_type_search,goods_type FROM ".$ecs->table('goods')." WHERE goods_id=".$goods_id;
	$goods_info = $db->getRow($sql);
	if($goods_info['goods_type']==1&&$goods_info['goods_type_search']==0){ //更新庫存的

		$sql="UPDATE ".$GLOBALS['ecs']->table('goods')." SET goods_type_search =8  where goods_id = $goods_id";
		$GLOBALS['db']->query($sql);
		
		$sql = "SELECT * FROM ".$ecs->table('goods_attr')." WHERE goods_id=".$goods_id." AND attr_id=6";//杯型
		$bx_list = $db->getAll($sql);
		foreach ($bx_list as $key=>$value)
		{
			$sql = 'INSERT INTO ' . $GLOBALS['ecs']->table('goods_attr_search') . ' ( ' .
					'goods_id, attr_id, attr_value, attr_price, order_by_id, image_url ' .
					') VALUES (' .
					"'$goods_id', 31, '".$value['attr_value']."', '".$value['attr_price']."', '".$value['order_by_id']."', '".$value['image_url']."')";
			$GLOBALS['db']->query($sql);
		}
		$sql = "SELECT * FROM ".$ecs->table('goods_attr')." WHERE goods_id=".$goods_id." AND attr_id=5";//尺碼
		$cc_list = $db->getAll($sql);
		foreach ($cc_list as $key=>$value)
		{
			$sql = 'INSERT INTO ' . $GLOBALS['ecs']->table('goods_attr_search') . ' ( ' .
					'goods_id, attr_id, attr_value, attr_price, order_by_id, image_url ' .
					') VALUES (' .
					"'$goods_id', 30, '".$value['attr_value']."', '".$value['attr_price']."', '".$value['order_by_id']."', '".$value['image_url']."')";
			$GLOBALS['db']->query($sql);
		}
	}
	 
	make_json_result($res);
}
//重新计算货品总库存以及商品总库存
elseif($_REQUEST['act'] == 'goods_count_num')
{
	/* 模板赋值 */
	$smarty->assign('ur_here',     '總庫存歸檔');
	$smarty->assign('full_page',   1);
	
	$smarty->assign('filter',      $list['filter']);
	
	/* 显示页面 */
	assign_query_info();
	$smarty->display('goods_count_num.htm');
}
// 重新计算货品总库存以及商品总库存
elseif($_REQUEST['act'] == 'insert_pro_test1'){
     $goods_id = empty($_GET['goods_id'])? 0 : intval($_GET['goods_id']);
    
     $sql = "select goods_id from ".$ecs->table('goods')." where goods_id > ".$goods_id;
     $goods_id = $GLOBALS['db']->getOne($sql);

     if(empty($goods_id)){
         make_json_error('补全完成');
     }
     $res['goods_id'] = $goods_id;

     $sql = "SELECT count(*) from ".$GLOBALS['ecs']->table('products')." where goods_id = $goods_id";
    $re = $GLOBALS['db']->getOne($sql);
    
     if(!empty($re)){ //更新庫存的
     	
     	
         $sql = "SELECT product_sn_code from ".$GLOBALS['ecs']->table('products')." where goods_id = $goods_id  and areaid = 0";
         $product_sn_list = $GLOBALS['db']->getAll($sql);
         $num = 0;
         foreach ($product_sn_list as $value)
         {
         	$sql = "SELECT sum(product_number) as num from ".$GLOBALS['ecs']->table('products')." where product_sn_code='".$value['product_sn_code']."' and areaid != 0";
         	$product_number = $GLOBALS['db']->getOne($sql);
         	
         	$sql="UPDATE ".$GLOBALS['ecs']->table('products')." SET product_number ='".$product_number."'  where product_sn_code='".$value['product_sn_code']."' and areaid = 0";
         	$GLOBALS['db']->query($sql);
         	$num = $num+$product_number;
         }
         $sql="UPDATE ".$GLOBALS['ecs']->table('goods')." SET goods_number ='".$num."'  where goods_id = $goods_id";
         $GLOBALS['db']->query($sql);
         }
     
     make_json_result($res);
 }
 

  else if($_REQUEST['act'] == 'market_prcie_hy')//把市场价格为0的商品批量设置价格
 {
 	$sql = "SELECT * FROM ".$GLOBALS['ecs']->table('price_area')." where price_type='market_price' and price=0 ";
 	$goods_list = $GLOBALS['db']->getAll($sql);
 	foreach ($goods_list as $key=>$value)
 	{
 		$sql = "SELECT price FROM ".$GLOBALS['ecs']->table('price_area')." where price_type='shop_price' and areaid=".$value['areaid'];
 		$price = $GLOBALS['db']->getOne($sql);
 		$market_price = $price+ $price*0.3;
 		$sql="UPDATE ".$GLOBALS['ecs']->table('price_area')." SET price ='".$market_price."'  where id = ".$value['id'];
 		$GLOBALS['db']->query($sql);
 		echo $value['id'];
 	}
 }
////
elseif ($_REQUEST['act'] == 'edit_zd')
{
include_once(ROOT_PATH . 'includes/fckeditor/fckeditor.php'); // 包含 html editor 类文件
$_REQUEST['act'] = 'edit';
$is_add = $_REQUEST['act'] == 'add'; // 添加还是编辑的标识
$is_copy = $_REQUEST['act'] == 'copy'; //是否复制
$code = empty($_REQUEST['extension_code']) ? '' : trim($_REQUEST['extension_code']);
$code=$code=='virual_card' ? 'virual_card': '';
if ($code == 'virual_card')
{
	admin_priv('virualcard'); // 检查权限
}
else
{
	admin_priv('goods_manage'); // 检查权限
}


/*地区列表*/
$area_exchange_rate = area_exchange_rate_list();
foreach ($area_exchange_rate as $k=>$v)
{
	$area_exchange_rate[$k]['area_list'] = areaname_list(" WHERE AreaExchangeRateId='".$v['area_exchange_rate_id']."'");
}

$smarty->assign('area_exchange_rate',$area_exchange_rate);

/* 供货商名 */
$suppliers_list_name = suppliers_list_name();
$suppliers_exists = 1;
if (empty($suppliers_list_name))
{
	$suppliers_exists = 0;
}
$smarty->assign('suppliers_exists', $suppliers_exists);
$smarty->assign('suppliers_list_name', $suppliers_list_name);

/*商品归属国家*/
$country_list_name = country_list_name();

$smarty->assign('country_list_name',$country_list_name);

unset($suppliers_list_name, $suppliers_exists);

/* 如果是安全模式，检查目录是否存在 */
if (ini_get('safe_mode') == 1 && (!file_exists('../' . IMAGE_DIR . '/'.date('Ym')) || !is_dir('../' . IMAGE_DIR . '/'.date('Ym'))))
{
	if (@!mkdir('../' . IMAGE_DIR . '/'.date('Ym'), 0777))
	{
		$warning = sprintf($_LANG['safe_mode_warning'], '../' . IMAGE_DIR . '/'.date('Ym'));
		$smarty->assign('warning', $warning);
	}
}

/* 如果目录存在但不可写，提示用户 */
elseif (file_exists('../' . IMAGE_DIR . '/'.date('Ym')) && file_mode_info('../' . IMAGE_DIR . '/'.date('Ym')) < 2)
{
	$warning = sprintf($_LANG['not_writable_warning'], '../' . IMAGE_DIR . '/'.date('Ym'));
	$smarty->assign('warning', $warning);
}
$areaname_list =  areaname_list();
$areaname_list_sl = $areaname_list;
$areaname_online = area_exchange_rate_list();

/* 取得商品信息 */
if ($is_add)
{
	/* 默认值 */
	$last_choose = array(0, 0);
	if (!empty($_COOKIE['ECSCP']['last_choose']))
	{
		$last_choose = explode('|', $_COOKIE['ECSCP']['last_choose']);
	}
	$goods = array(
			'goods_id'      => 0,
			'goods_desc'    => '',
			'cat_id'        => $last_choose[0],
			'brand_id'      => $last_choose[1],
			'is_on_sale'    => '1',
			'is_alone_sale' => '1',
			'is_shipping' => '0',
			'other_cat'     => array(), // 扩展分类
			'goods_type'    => 0,       // 商品类型
			'shop_price'    => 0,
			'promote_price' => 0,
			'market_price'  => 0,
			'integral'      => 0,
			'goods_number'  => 0,
			'warn_number'   => 0,
			'promote_start_date' => local_date('Y-m-d'),
			'promote_end_date'   => local_date('Y-m-d', local_strtotime('+1 month')),
			'goods_weight'  => 300,
			'give_integral' => 0,
			'rank_integral' => 0
	);

	if ($code != '')
	{
		$goods['goods_number'] = 0;
	}

	/* 关联商品 */
	$link_goods_list = array();
	$sql = "DELETE FROM " . $ecs->table('link_goods') .
	" WHERE (goods_id = 0 OR link_goods_id = 0)" .
	" AND admin_id = '$_SESSION[admin_id]'";
	$db->query($sql);

	/* 组合商品 */
	$group_goods_list = array();
	$sql = "DELETE FROM " . $ecs->table('group_goods') .
	" WHERE parent_id = 0 AND admin_id = '$_SESSION[admin_id]'";
	$db->query($sql);

	/* 关联文章 */
	$goods_article_list = array();
	$sql = "DELETE FROM " . $ecs->table('goods_article') .
	" WHERE goods_id = 0 AND admin_id = '$_SESSION[admin_id]'";
	$db->query($sql);

	/* 属性 */
	$sql = "DELETE FROM " . $ecs->table('goods_attr') . " WHERE goods_id = 0";
	$db->query($sql);

	/* 图片列表 */
	$img_list = array();
}
else
{
	/* 商品信息 */
	$sql = "SELECT * FROM " . $ecs->table('goods') . " WHERE goods_id = '$_REQUEST[goods_id]'";
	$goods = $db->getRow($sql);


	$sqlarea = "SELECT promote_areaid,area_shop_price FROM ".$ecs->table('goods') ." WHERE goods_id=".$_REQUEST[goods_id];
	$listarea_string = $db->getRow($sqlarea);
	$listarea = explode(',', $listarea_string['promote_areaid']);
	foreach ($listarea as $key=>$value)
	{

		foreach ($areaname_list as $k=>$v)
		{
			if($v['areaid'] == $value)
			{
				$areaname_list[$k]['check_on'] = 1;
			}
		}
	}

	$listarea = explode(',', $listarea_string['area_shop_price']);
	foreach ($listarea as $key=>$value)
	{

		foreach ($areaname_online as $k=>$v)
		{
			if($v['area_exchange_rate_id'] == $value)
			{
				$areaname_online[$k]['check_on'] = 1;
			}
		}
	}

	$sqlarea = "SELECT volume_areaid FROM ".$ecs->table('volume_price') ." WHERE goods_id=".$_REQUEST[goods_id].' AND product_sn=0';

	$listarea_string = $db->getRow($sqlarea);
	$listarea = explode(',', $listarea_string['volume_areaid']);
	foreach ($listarea as $key=>$value)
	{

		foreach ($areaname_list_sl as $k=>$v)
		{
			if($v['areaid'] == $value)
			{
				$areaname_list_sl[$k]['check_on'] = 1;
			}
		}
	}




	/* 虚拟卡商品复制时, 将其库存置为0*/
	if ($is_copy && $code != '')
	{
		$goods['goods_number'] = 0;
	}

	if (empty($goods) === true)
	{
		/* 默认值 */
		$goods = array(
				'goods_id'      => 0,
				'goods_desc'    => '',
				'cat_id'        => 0,
				'is_on_sale'    => '1',
				'is_alone_sale' => '1',
				'is_shipping' => '0',
				'other_cat'     => array(), // 扩展分类
				'goods_type'    => 0,       // 商品类型
				'shop_price'    => 0,
				'promote_price' => 0,
				'market_price'  => 0,
				'integral'      => 0,
				'goods_number'  => 0,
				'warn_number'   => 0,
				'promote_start_date' => local_date('Y-m-d'),
				'promote_end_date'   => local_date('Y-m-d', gmstr2tome('+1 month')),
				'goods_weight'  => 300,
				'give_integral' => 0,
				'rank_integral' => 0
		);
	}

	if(strpos($goods['fen_cheng'], '%'))
	{
		$goods['fenchengtype'] = 2;
	}else
	{
		$goods['fenchengtype'] = 1;
	}
	/* 获取商品类型存在规格的类型 */
	$specifications = get_goods_type_specifications();
	$goods['specifications_id'] = $specifications[$goods['goods_type']];
	$_attribute = get_goods_specifications_list($goods['goods_id']);
	$goods['_attribute'] = empty($_attribute) ? '' : 1;

	/* 根据商品重量的单位重新计算 */
	if ($goods['goods_weight'] > 0)
	{
		$goods['goods_weight_by_unit'] = ($goods['goods_weight'] >= 1) ? $goods['goods_weight'] : ($goods['goods_weight'] / 0.001);
	}

	if (!empty($goods['goods_brief']))
	{
		//$goods['goods_brief'] = trim_right($goods['goods_brief']);
		$goods['goods_brief'] = $goods['goods_brief'];
	}
	if (!empty($goods['keywords']))
	{
		//$goods['keywords']    = trim_right($goods['keywords']);
		$goods['keywords']    = $goods['keywords'];
	}

	/* 如果不是促销，处理促销日期 */
	if (isset($goods['is_promote']) && $goods['is_promote'] == '0')
	{
		unset($goods['promote_start_date']);
		unset($goods['promote_end_date']);
	}
	else
	{
		$goods['promote_start_date'] = local_date('Y-m-d', $goods['promote_start_date']);
		$goods['promote_end_date'] = local_date('Y-m-d', $goods['promote_end_date']);
	}

	/* 如果是复制商品，处理 */
	if ($_REQUEST['act'] == 'copy')
	{
		// 商品信息
		$goods['goods_id'] = 0;
		$goods['goods_sn'] = '';
		$goods['goods_name'] = '';
		$goods['goods_img'] = '';
		$goods['goods_thumb'] = '';
		$goods['original_img'] = '';

		// 扩展分类不变

		// 关联商品
		$sql = "DELETE FROM " . $ecs->table('link_goods') .
		" WHERE (goods_id = 0 OR link_goods_id = 0)" .
		" AND admin_id = '$_SESSION[admin_id]'";
		$db->query($sql);

		$sql = "SELECT '0' AS goods_id, link_goods_id, is_double, '$_SESSION[admin_id]' AS admin_id" .
		" FROM " . $ecs->table('link_goods') .
		" WHERE goods_id = '$_REQUEST[goods_id]' ";
		$res = $db->query($sql);
		while ($row = $db->fetchRow($res))
		{
			$db->autoExecute($ecs->table('link_goods'), $row, 'INSERT');
		}

		$sql = "SELECT goods_id, '0' AS link_goods_id, is_double, '$_SESSION[admin_id]' AS admin_id" .
		" FROM " . $ecs->table('link_goods') .
		" WHERE link_goods_id = '$_REQUEST[goods_id]' ";
		$res = $db->query($sql);
		while ($row = $db->fetchRow($res))
		{
			$db->autoExecute($ecs->table('link_goods'), $row, 'INSERT');
		}

		// 配件
		$sql = "DELETE FROM " . $ecs->table('group_goods') .
		" WHERE parent_id = 0 AND admin_id = '$_SESSION[admin_id]'";
		$db->query($sql);

		$sql = "SELECT 0 AS parent_id, goods_id, goods_price, '$_SESSION[admin_id]' AS admin_id " .
		"FROM " . $ecs->table('group_goods') .
		" WHERE parent_id = '$_REQUEST[goods_id]' ";
		$res = $db->query($sql);
		while ($row = $db->fetchRow($res))
		{
			$db->autoExecute($ecs->table('group_goods'), $row, 'INSERT');
		}

		// 关联文章
		$sql = "DELETE FROM " . $ecs->table('goods_article') .
		" WHERE goods_id = 0 AND admin_id = '$_SESSION[admin_id]'";
		$db->query($sql);

		$sql = "SELECT 0 AS goods_id, article_id, '$_SESSION[admin_id]' AS admin_id " .
		"FROM " . $ecs->table('goods_article') .
		" WHERE goods_id = '$_REQUEST[goods_id]' ";
		$res = $db->query($sql);
		while ($row = $db->fetchRow($res))
		{
			$db->autoExecute($ecs->table('goods_article'), $row, 'INSERT');
		}

		// 图片不变

		// 商品属性
		$sql = "DELETE FROM " . $ecs->table('goods_attr') . " WHERE goods_id = 0";
		$db->query($sql);

		$sql = "SELECT 0 AS goods_id, attr_id, attr_value, attr_price " .
				"FROM " . $ecs->table('goods_attr') .
				" WHERE goods_id = '$_REQUEST[goods_id]' ";
		$res = $db->query($sql);
		while ($row = $db->fetchRow($res))
		{
			$db->autoExecute($ecs->table('goods_attr'), addslashes_deep($row), 'INSERT');
		}
	}

	// 扩展分类
	$other_cat_list = array();
	$sql = "SELECT cat_id FROM " . $ecs->table('goods_cat') . " WHERE goods_id = '$_REQUEST[goods_id]'";
	$goods['other_cat'] = $db->getCol($sql);
	foreach ($goods['other_cat'] AS $cat_id)
	{
		$other_cat_list[$cat_id] = cat_list(0, $cat_id);
	}
	$smarty->assign('other_cat_list', $other_cat_list);

	$link_goods_list    = get_linked_goods($goods['goods_id']); // 关联商品
	$group_goods_list   = get_group_goods($goods['goods_id']); // 配件
	$goods_article_list = get_goods_articles($goods['goods_id']);   // 关联文章

	/* 商品图片路径 */
	if (isset($GLOBALS['shop_id']) && ($GLOBALS['shop_id'] > 10) && !empty($goods['original_img']))
	{
		$goods['goods_img'] = get_image_path($_REQUEST['goods_id'], $goods['goods_img']);
		$goods['goods_thumb'] = get_image_path($_REQUEST['goods_id'], $goods['goods_thumb'], true);
	}

	/* 图片列表 */
	$sql = "SELECT * FROM " . $ecs->table('goods_gallery') . " WHERE goods_id = '$goods[goods_id]' order by order_by";
	$img_list = $db->getAll($sql);

	/*视频列表*/
	$sqlvideo = " SELECT * FROM ".$ecs->table('goods_video')." WHERE goods_id = '$goods[goods_id]' order by order_by";
	$video_list = $db->getAll($sqlvideo);
	$smarty->assign('video_list',$video_list);
	/*视频列表*/
	/* 格式化相册图片路径 */
	if (isset($GLOBALS['shop_id']) && ($GLOBALS['shop_id'] > 0))
	{
		foreach ($img_list as $key => $gallery_img)
		{
			$gallery_img[$key]['img_url'] = get_image_path($gallery_img['goods_id'], $gallery_img['img_original'], false, 'gallery');
			$gallery_img[$key]['thumb_url'] = get_image_path($gallery_img['goods_id'], $gallery_img['img_original'], true, 'gallery');
		}
	}
	else
	{
		foreach ($img_list as $key => $gallery_img)
		{
			$gallery_img[$key]['thumb_url'] = '../' . (empty($gallery_img['thumb_url']) ? $gallery_img['img_url'] : $gallery_img['thumb_url']);
		}
	}
}

/* 拆分商品名称样式 */
$goods_name_style = explode('+', empty($goods['goods_name_style']) ? '+' : $goods['goods_name_style']);

/* 创建 html editor */
create_html_editor('goods_desc', $goods['goods_desc']);
$smarty->assign('areaname_online',$areaname_online);
$smarty->assign('areaname_list',$areaname_list);

/* 模板赋值 */
$smarty->assign('code',    $code);
$smarty->assign('ur_here', $is_add ? (empty($code) ? $_LANG['02_goods_add'] : $_LANG['51_virtual_card_add']) : ($_REQUEST['act'] == 'edit' ? $_LANG['edit_goods'] : $_LANG['copy_goods']));
$smarty->assign('action_link', list_link($is_add, $code));
$smarty->assign('goods', $goods);
$smarty->assign('goods_name_color', $goods_name_style[0]);
$smarty->assign('goods_name_style', $goods_name_style[1]);
$smarty->assign('cat_list', cat_list(0, $goods['cat_id']));
$smarty->assign('brand_list', get_brand_list());
$smarty->assign('unit_list', get_unit_list());
$smarty->assign('user_rank_list', get_user_rank_list());
$smarty->assign('weight_unit', $is_add ? '0.001' : ($goods['goods_weight'] >= 1 ? '0.001' : '1'));
$smarty->assign('cfg', $_CFG);
$smarty->assign('form_act', $is_add ? 'insert' : ($_REQUEST['act'] == 'edit' ? 'update' : 'insert'));
if ($_REQUEST['act'] == 'add' || $_REQUEST['act'] == 'edit')
{
	$smarty->assign('is_add', true);
}
if(!$is_add)
{
	$smarty->assign('member_price_list', get_member_price_list($_REQUEST['goods_id']));
}
$smarty->assign('link_goods_list', $link_goods_list);
$smarty->assign('group_goods_list', $group_goods_list);
$smarty->assign('goods_article_list', $goods_article_list);
$smarty->assign('img_list', $img_list);
$smarty->assign('goods_type_list', goods_type_list($goods['goods_type']));
$smarty->assign('gd', gd_version());
$smarty->assign('thumb_width', $_CFG['thumb_width']);
$smarty->assign('thumb_height', $_CFG['thumb_height']);
$smarty->assign('goods_attr_html', build_attr_html($goods['goods_type'], $goods['goods_id']));
$volume_price_list = '';
if(isset($_REQUEST['goods_id']))
{
	$volume_price_list = get_volume_price_list($_REQUEST['goods_id']);
}
if (empty($volume_price_list))
{
	$volume_price_list = array('0'=>array('number'=>'','price'=>''));
}
/*if(!empty($_REQUEST[goods_id]))
 {

$sqlarea = "SELECT volume_areaid FROM ".$ecs->table('volume_price') ." WHERE goods_id=".$_REQUEST[goods_id];
}*/

$smarty->assign('volume_price_list', $volume_price_list);
$smarty->assign('areaname_list_sl',$areaname_list_sl);


/* 显示商品信息页面 */
assign_query_info();
$smarty->display('goods_info_zd.htm');
}
elseif($_REQUEST['act'] == 'edit_product') //编辑货品信息
{
    admin_priv('goods_manage'); // 检查权限
    $product_sql = "SELECT * FROM  ".$ecs->table('products')." WHERE product_sn='".$_REQUEST['product_sn']."' AND areaid=0";
    $product_row = $db->getRow($product_sql);

    $smarty->assign('product_row',$product_row);
    $smarty->display('product_info_e.htm');
}
elseif($_REQUEST['act'] == 'update_product') // 更新货品信息
{
    admin_priv('goods_manage');
    $product_id = intval($_POST['product_id']);
    $goods_id = intval($_POST['goods_id']);
    $product_sn = $db->escape_string(trim($_POST['product_sn']));
    $product_sn_code = $db->escape_string(trim($_POST['product_sn_code']));
    if ($product_id <= 0 || $goods_id <= 0) {
        sys_msg(isset($_LANG['cannot_found_goods']) ? $_LANG['cannot_found_goods'] : '貨品不存在', 1);
    }
    if ($product_sn === '' || $product_sn_code === '') {
        sys_msg('貨號與條碼不能為空', 1);
    }
    $row = $db->getRow("SELECT product_sn, product_sn_code FROM " . $ecs->table('products') . " WHERE product_id = '$product_id' AND areaid = 0");
    if (empty($row)) {
        sys_msg(isset($_LANG['cannot_found_goods']) ? $_LANG['cannot_found_goods'] : '貨品不存在', 1);
    }
    $old_sn = $row['product_sn'];
    $old_sn_code = $row['product_sn_code'];
    if ($product_sn_code !== $old_sn_code) {
        $rs = $db->getOne("SELECT count(*) FROM " . $ecs->table('products') . " WHERE areaid = 0 AND product_sn_code = '$product_sn_code' AND product_id != '$product_id'");
        $rp = $db->getOne("SELECT count(*) FROM " . $ecs->table('product_code') . " WHERE product_sn_code = '$product_sn_code'");
        $ry = $db->getOne("SELECT count(*) FROM " . $ecs->table('ygoods_log') . " WHERE product_sn_code = '$product_sn_code'");
        if ($rs > 0 || $rp > 0 || $ry > 0) {
            sys_msg('條碼已存在，請使用其他條碼', 1);
        }
    }
    $sql = "UPDATE " . $ecs->table('products') . " SET product_sn = '$product_sn', product_sn_code = '$product_sn_code' WHERE product_id = '$product_id' AND areaid = 0";
    if (!$db->query($sql)) {
        sys_msg(isset($_LANG['edit_fail']) ? $_LANG['edit_fail'] : '修改失敗', 1);
    }
    $old_sn_esc = $db->escape_string($old_sn);
    $sql = "UPDATE " . $ecs->table('product_code') . " SET product_sn = '$product_sn', product_sn_code = '$product_sn_code' WHERE goods_id = '$goods_id' AND product_sn = '$old_sn_esc'";
    $db->query($sql);
    if ($old_sn_code !== $product_sn_code) {
        $db->query("UPDATE " . $ecs->table('ygoods_log') . " SET product_sn_code = '$product_sn_code' WHERE product_sn_code = '$old_sn_code'");
    }
    admin_log('貨品 product_id=' . $product_id . ' 貨號/條碼 修改', 'edit', 'goods');
    clear_cache_files();
    $link[] = array('text' => (isset($_LANG['item_list']) ? $_LANG['item_list'] : '貨品列表'), 'href' => 'goods.php?act=product_list&goods_id=' . $goods_id);
    sys_msg(isset($_LANG['edit_goods_ok']) ? $_LANG['edit_goods_ok'] : '修改成功', 0, $link);
}
//Ajax商品詳請清空貨品列表
elseif($_REQUEST['act'] == 'drop_priduct'){
    $goods_id   = $_GET['goods_id'];

    $sql = "select product_sn_code from ".$ecs->table('products')." where goods_id=$goods_id group by product_sn_code";
    $sn_code = $db->getAll($sql);
    $ryp = 0;
    foreach($sn_code as $v){
        $sql = "select count(*) from ".$ecs->table('ygoods_log')." where product_sn_code='".$v['product_sn_code']."'";
        $ryp += $db->getOne($sql);
    }

    $sql="select count(*) from ".$ecs->table('yindent')." where goods_id = ".$goods_id;
    $yi =$db->getOne($sql);
    $sql1="select sum(product_number) from ".$ecs->table('products')." where goods_id = ".$goods_id;
    $pn =$db->getOne($sql1);
    if($yi > 0){
        make_json_error('訂貨單中有記錄不能清空貨品表');
    }
    elseif( $pn > 0){
        make_json_error('貨品表中有庫存不能清空');
    }
    elseif( $ryp > 0){
        make_json_error('出入库中有纪录不能清空');
    }
    else{
        $sql1 = "DELETE FROM ".$ecs->table('volume_price')." WHERE goods_id='$goods_id' AND product_sn != '0'";

        $db->query($sql1);
        /* 删除货品 */
        $sql = "DELETE FROM " . $ecs->table('products') . " WHERE goods_id = '$goods_id'";
        $result = $db->query($sql);

        if($result){
            $sqls = "UPDATE " . $GLOBALS['ecs']->table('goods') . "
                    SET goods_number = 0, last_update = '". gmtime() ."'
                    WHERE goods_id = '$goods_id'";
            if($GLOBALS['db']->query($sqls)){
                //记录日志
                admin_log('', 'update', 'goods');
            }
            //记录日志
            admin_log('', 'trash', 'products');

            foreach($sn_code as $v){
                $txt = '商品ID'.$goods_id.'中的条码'.$v['product_sn_code'].'删除';
                admin_log($txt, 'remove', 'goods');
            }
			
        }
        make_json_result($result);
    }

}
/*------------------------------------------------------ */
//-- 插入商品 更新商品
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'insert' || $_REQUEST['act'] == 'update')
{
 
    // var_dump($_POST['attr_id_list'],$_POST['attr_value_list']);die();
     //var_dump( $_POST['volume_start_date'],$_POST['volume_end_date']);die();
    //var_dump($_POST['edit_attr_value_list']);die();
    $code = empty($_REQUEST['extension_code']) ? '' : trim($_REQUEST['extension_code']);

    /* 是否处理缩略图 */
    $proc_thumb = (isset($GLOBALS['shop_id']) && $GLOBALS['shop_id'] > 0)? false : true;
    if ($code == 'virtual_card')
    {
        admin_priv('virualcard'); // 检查权限
    }
    else
    {
        admin_priv('goods_manage'); // 检查权限
    }

	// 判断是否有中文关键字提交
if(isset($_POST['keywords'])) {
    $keywords_str = trim($_POST['keywords']);
    
    if(!empty($keywords_str)) {
        $keywords_array = explode(',', $keywords_str);
        $added_count = 0;
        
        foreach($keywords_array as $keyword) {
            $keyword = trim($keyword);
            
            if(!empty($keyword)) {
                $check_sql = "SELECT id FROM " . $GLOBALS['ecs']->table('keywords_list') . 
                            " WHERE k_id = 1 AND keywords = '" . $keyword . "'";
                $exist_result = $GLOBALS['db']->getRow($check_sql);
                
                if(empty($exist_result)) {
                    $insert_sql = "INSERT INTO " . $GLOBALS['ecs']->table('keywords_list') . 
                                " (k_id, keywords, total) VALUES (1, '" . $keyword . "', 0)";
                    /*if($GLOBALS['db']->query($insert_sql)) {
                        $added_count++;
                    }*/
                }
            }
        }
        // 可以在这里记录添加成功的日志
        // error_log("成功添加 {$added_count} 个新中文关键字");
    }
}
if($_POST['keywords']==''&&isset($_POST['cat_id']))
{
	$sql = "SELECT keywords_mes FROM " . $GLOBALS['ecs']->table('yskeywords') . 
                            " WHERE FIND_IN_SET('".$_POST['cat_id']."', cid) > 0 ";
    $mes_result = $GLOBALS['db']->getOne($sql);
	$_POST['keywords'] = $mes_result;
}
if($_POST['keywords_en']==''&&isset($_POST['cat_id']))
{
	$sql = "SELECT keywords_en_mes FROM " . $GLOBALS['ecs']->table('yskeywords') . 
                            " WHERE FIND_IN_SET('".$_POST['cat_id']."', cid) > 0 ";
    $mes_result = $GLOBALS['db']->getOne($sql);
	$_POST['keywords_en'] = $mes_result;
}

	if(isset($_POST['keywords_en']))//判斷是否有英文關鍵字
	{
		$keywords_str = trim($_POST['keywords_en']);
    
    if(!empty($keywords_str)) {
        $keywords_array = explode(',', $keywords_str);
        $added_count = 0;
        
        foreach($keywords_array as $keyword) {
            $keyword = trim($keyword);
            
            if(!empty($keyword)) {
                $check_sql = "SELECT id FROM " . $GLOBALS['ecs']->table('keywords_list') . 
                            " WHERE k_id = 1 AND keywords_en = '" . $keyword . "'";
                $exist_result = $GLOBALS['db']->getRow($check_sql);
                
                if(empty($exist_result)) {
                    $insert_sql = "INSERT INTO " . $GLOBALS['ecs']->table('keywords_list') . 
                                " (k_id, keywords_en, total) VALUES (1, '" . $keyword . "', 0)";
                    /*if($GLOBALS['db']->query($insert_sql)) {
                        $added_count++;
                    }*/
                }
            }
        }
        // 可以在这里记录添加成功的日志
        // error_log("成功添加 {$added_count} 个新中文关键字");
    }
	}
    
    $promote_price = !empty($_POST['promote_price']) ? floatval($_POST['promote_price'] ) : 0;
    $is_promote = empty($promote_price) ? 0 : 1;
    //供应商分成  wuxurong
    $is_jimai = empty($_POST['is_jimai']) ? 0 : trim($_POST['is_jimai']);
    $fencheng = 0;
    $fenchengtype = 0;
    $promote_j_fc = 0;
   /* if($is_jimai == 1)
    {
        $fenchengtype = $_POST['fenchengtype'];

        $fencheng = $_POST['fen_cheng'];

        if($is_promote)
        {

            $promote_j_fc = !empty($_POST['promote_j_fc']) ? floatval($_POST['promote_j_fc'] ) : 0;

        }

    }*/
	/**判断供应商分成**/
	if(isset($_POST['suppliers_id']))
	{
		$sql = "SELECT * from ".$ecs->table('suppliers')." where suppliers_id=".$_POST['suppliers_id'];
		$sfc_list = $db->getRow($sql);
		if($sfc_list['is_jimai']==1)
		{
			$is_jimai = 1;
			
			if(isset($_POST['fen_cheng'])&&$_POST['fen_cheng']>1&&$_POST['fen_cheng']!=null)
			{
				
				$fencheng = $_POST['fen_cheng'];
			}else
			{
				$fenchengtype = 2;
				$fencheng = $sfc_list['fen_cheng'];
			}
			
		}
	}
	
	
	
	
	/**判断供应商分成**/
    //end   供应商分成

    /* 检查货号是否重复 */
    if ($_POST['goods_sn'])
    {
        $sql = "SELECT COUNT(*) FROM " . $ecs->table('goods') .
            " WHERE goods_sn = '$_POST[goods_sn]' AND is_delete = 0 AND goods_id <> '$_POST[goods_id]'";
        if ($db->getOne($sql) > 0)
        {
            sys_msg($_LANG['goods_sn_exists'], 1, array(), false);
        }
    }

    /* 检查图片：如果有错误，检查尺寸是否超过最大值；否则，检查文件类型 */
    if (isset($_FILES['goods_img']['error'])) // php 4.2 版本才支持 error
    {
		
        // 最大上传文件大小
        $php_maxsize = ini_get('upload_max_filesize');
        $htm_maxsize = '2M';

        // 商品图片
        if ($_FILES['goods_img']['error'] == 0)
        {
            if (!$image->check_img_type($_FILES['goods_img']['type']))
            {
                sys_msg($_LANG['invalid_goods_img'], 1, array(), false);
            }
        }
        elseif ($_FILES['goods_img']['error'] == 1)
        {
            sys_msg(sprintf($_LANG['goods_img_too_big'], $php_maxsize), 1, array(), false);
        }
        elseif ($_FILES['goods_img']['error'] == 2)
        {
            sys_msg(sprintf($_LANG['goods_img_too_big'], $htm_maxsize), 1, array(), false);
        }

        // 商品缩略图
        if (isset($_FILES['goods_thumb']))
        {
            if ($_FILES['goods_thumb']['error'] == 0)
            {
                if (!$image->check_img_type($_FILES['goods_thumb']['type']))
                {
                    sys_msg($_LANG['invalid_goods_thumb'], 1, array(), false);
                }
            }
            elseif ($_FILES['goods_thumb']['error'] == 1)
            {
                sys_msg(sprintf($_LANG['goods_thumb_too_big'], $php_maxsize), 1, array(), false);
            }
            elseif ($_FILES['goods_thumb']['error'] == 2)
            {
                sys_msg(sprintf($_LANG['goods_thumb_too_big'], $htm_maxsize), 1, array(), false);
            }
        }

        // 相册图片
        foreach ($_FILES['img_url']['error'] AS $key => $value)
        {
            if ($value == 0)
            {
                if (!$image->check_img_type($_FILES['img_url']['type'][$key]))
                {
                    sys_msg(sprintf($_LANG['invalid_img_url'], $key + 1), 1, array(), false);
                }
            }
            elseif ($value == 1)
            {
                sys_msg(sprintf($_LANG['img_url_too_big'], $key + 1, $php_maxsize), 1, array(), false);
            }
            elseif ($_FILES['img_url']['error'] == 2)
            {
                sys_msg(sprintf($_LANG['img_url_too_big'], $key + 1, $htm_maxsize), 1, array(), false);
            }
        }
    }
    /* 4.1版本 */
    else
    {
        // 商品图片
        if ($_FILES['goods_img']['tmp_name'] != 'none')
        {
            if (!$image->check_img_type($_FILES['goods_img']['type']))
            {

                sys_msg($_LANG['invalid_goods_img'], 1, array(), false);
            }
        }

        // 商品缩略图
        if (isset($_FILES['goods_thumb']))
        {
            if ($_FILES['goods_thumb']['tmp_name'] != 'none')
            {
                if (!$image->check_img_type($_FILES['goods_thumb']['type']))
                {
                    sys_msg($_LANG['invalid_goods_thumb'], 1, array(), false);
                }
            }
        }

        // 相册图片
        foreach ($_FILES['img_url']['tmp_name'] AS $key => $value)
        {
            if ($value != 'none')
            {
                if (!$image->check_img_type($_FILES['img_url']['type'][$key]))
                {
                    sys_msg(sprintf($_LANG['invalid_img_url'], $key + 1), 1, array(), false);
                }
            }
        }
    }

    /* 插入还是更新的标识 */
    $is_insert = $_REQUEST['act'] == 'insert';

    /* 处理商品图片 */
    $goods_img        = '';  // 初始化商品图片
    $goods_thumb      = '';  // 初始化商品缩略图
	$goods_thumb_webp = '';
	$goods_img_webp = '';
    $original_img     = '';  // 初始化原始图片
    $old_original_img = '';  // 初始化原始图片旧图

    // 如果上传了商品图片，相应处理
    if (($_FILES['goods_img']['tmp_name'] != '' && $_FILES['goods_img']['tmp_name'] != 'none') or (($_POST['goods_img_url'] != $_LANG['lab_picture_url'] && $_POST['goods_img_url'] != 'http://') && $is_url_goods_img = 1))
    {
        if ($_REQUEST['goods_id'] > 0)
        {
            /* 删除原来的图片文件 */
            $sql = "SELECT goods_thumb,goods_thumb_webp,goods_img_webp, goods_img, original_img " .
                " FROM " . $ecs->table('goods') .
                " WHERE goods_id = '$_REQUEST[goods_id]'";
            $row = $db->getRow($sql);
            if ($row['goods_thumb'] != '' && is_file('../' . $row['goods_thumb']))
            {
                @unlink('../' . $row['goods_thumb']);
            }
            if ($row['goods_img'] != '' && is_file('../' . $row['goods_img']))
            {
                @unlink('../' . $row['goods_img']);
            }
			if ($row['goods_thumb_webp'] != '' && is_file('../' . $row['goods_thumb_webp']))
            {
                @unlink('../' . $row['goods_thumb_webp']);
            }
			if ($row['goods_img_webp'] != '' && is_file('../' . $row['goods_img_webp']))
            {
                @unlink('../' . $row['goods_img_webp']);
            }
            if ($row['original_img'] != '' && is_file('../' . $row['original_img']))
            {
                /* 先不处理，以防止程序中途出错停止 */
                //$old_original_img = $row['original_img']; //记录旧图路径
				@unlink('../' . $row['original_img']);
            }
            /* 清除原来商品图片 */
            if ($proc_thumb === false)
            {
                get_image_path($_REQUEST[goods_id], $row['goods_img'], false, 'goods', true);
                get_image_path($_REQUEST[goods_id], $row['goods_thumb'], true, 'goods', true);
            }
        }
		
        if (empty($is_url_goods_img))
        {
           // $original_img   = $image->upload_image($_FILES['goods_img']); // 原始图片
			$original_img   = $image->upload_image($_FILES['goods_img'] ,'', '', 'jpg');
			
        }
        elseif (copy(trim($_POST['goods_img_url']), ROOT_PATH . 'temp/' . basename($_POST['goods_img_url'])))
        {
            $original_img = 'temp/' . basename($_POST['goods_img_url']);
        }

        if ($original_img === false)
        {
            sys_msg($image->error_msg(), 1, array(), false);
        }
        $goods_img      = $original_img;   // 商品图片

        /* 复制一份相册图片 */
        /* 添加判断是否自动生成相册图片 
        if ($_CFG['auto_generate_gallery'])
        {
            $img        = $original_img;   // 相册图片
            $pos        = strpos(basename($img), '.');
            $newname    = dirname($img) . '/' . $image->random_filename() . substr(basename($img), $pos);
            if (!copy('../' . $img, '../' . $newname))
            {
                sys_msg('fail to copy file: ' . realpath('../' . $img), 1, array(), false);
            }
            $img        = $newname;

            $gallery_img    = $img;
            $gallery_thumb  = $img;
        }*/

        // 如果系统支持GD，缩放商品图片，且给商品图片和相册图片加水印
        if ($proc_thumb && $image->gd_version() > 0 && $image->check_img_function($_FILES['goods_img']['type']) || $is_url_goods_img)
        {

            if (empty($is_url_goods_img))
            {
                // 如果设置大小不为0，缩放图片
                if ($_CFG['image_width'] != 0 || $_CFG['image_height'] != 0)//這裏商品圖要改成1200*1200
                {
					
                    $goods_img = $image->make_thumb('../'. $goods_img , 1200,  1200,'','','jpg');
                   
					if ($goods_img === false)
                    {
                        sys_msg($image->error_msg(), 1, array(), false);
                    }
					
					$goods_img_webp = $image->make_thumb('../'. $goods_img , 1200,  1200,'','','webp');
                    
					
					if ($goods_img_webp === false)
                    {
                        sys_msg($image->error_msg(), 1, array(), false);
                    }
                }
				
                /* 添加判断是否自动生成相册图片 
                if ($_CFG['auto_generate_gallery'])
                {
                    $newname    = dirname($img) . '/' . $image->random_filename() . substr(basename($img), $pos);
                    if (!copy('../' . $img, '../' . $newname))
                    {
                        sys_msg('fail to copy file: ' . realpath('../' . $img), 1, array(), false);
                    }
                    $gallery_img        = $newname;
                }*/

                // 加水印
                if (intval($_CFG['watermark_place']) > 0 && !empty($GLOBALS['_CFG']['watermark']))
                {
                    if ($image->add_watermark('../'.$goods_img,'',$GLOBALS['_CFG']['watermark'], $GLOBALS['_CFG']['watermark_place'], $GLOBALS['_CFG']['watermark_alpha']) === false)
                    {
                        sys_msg($image->error_msg(), 1, array(), false);
                    }
					
					if ($image->add_watermark('../'.$goods_img_webp,'',$GLOBALS['_CFG']['watermark'], $GLOBALS['_CFG']['watermark_place'], $GLOBALS['_CFG']['watermark_alpha']) === false)
                    {
                        sys_msg($image->error_msg(), 1, array(), false);
                    }
                    /* 添加判断是否自动生成相册图片 
                    if ($_CFG['auto_generate_gallery'])
                    {
                        if ($image->add_watermark('../'. $gallery_img,'',$GLOBALS['_CFG']['watermark'], $GLOBALS['_CFG']['watermark_place'], $GLOBALS['_CFG']['watermark_alpha']) === false)
                        {
                            sys_msg($image->error_msg(), 1, array(), false);
                        }
                    }*/
                }
            }

            // 相册缩略图
            /* 添加判断是否自动生成相册图片 */
            if ($_CFG['auto_generate_gallery'])
            {
               /* if ($_CFG['thumb_width'] != 0 || $_CFG['thumb_height'] != 0)
                {
                    $gallery_thumb = $image->make_thumb('../' . $img, $GLOBALS['_CFG']['thumb_width'],  $GLOBALS['_CFG']['thumb_height'],'','','jpg');
                    if ($gallery_thumb === false)
                    {
                        sys_msg($image->error_msg(), 1, array(), false);
                    }
					
					$gallery_thumb_webp = $image->make_thumb('../' . $img, $GLOBALS['_CFG']['thumb_width'],  $GLOBALS['_CFG']['thumb_height'],'','','webp');
                    if ($gallery_thumb_webp === false)
                    {
                        sys_msg($image->error_msg(), 1, array(), false);
                    }
                }*/
            }
        }
        /* 取消该原图复制流程 */
        // else
        // {
        //     /* 复制一份原图 */
        //     $pos        = strpos(basename($img), '.');
        //     $gallery_img = dirname($img) . '/' . $image->random_filename() . // substr(basename($img), $pos);
        //     if (!copy('../' . $img, '../' . $gallery_img))
        //     {
        //         sys_msg('fail to copy file: ' . realpath('../' . $img), 1, array(), false);
        //     }
        //     $gallery_thumb = '';
        // }
    }


    // 是否上传商品缩略图
    if (isset($_FILES['goods_thumb']) && $_FILES['goods_thumb']['tmp_name'] != '' &&
        isset($_FILES['goods_thumb']['tmp_name']) &&$_FILES['goods_thumb']['tmp_name'] != 'none')
    {
        // 上传了，直接使用，原始大小
       // $goods_thumb = $image->upload_image($_FILES['goods_thumb']);
		$goods_thumb =  $image->upload_image($_FILES['goods_thumb'] ,'', '', 'jpg');
        if ($goods_thumb === false)
        {
            sys_msg($image->error_msg(), 1, array(), false);
        }
		
		$goods_thumb_webp =  $image->upload_image($_FILES['goods_thumb'] ,'', '', 'webp');
        if ($goods_thumb_webp === false)
        {
            sys_msg($image->error_msg(), 1, array(), false);
        }
		
    }
    else
    {
        // 未上传，如果自动选择生成，且上传了商品图片，生成所略图
        if ($proc_thumb && isset($_POST['auto_thumb']) && !empty($original_img))
        {
            // 如果设置缩略图大小不为0，生成缩略图
            if ($_CFG['thumb_width'] != 0 || $_CFG['thumb_height'] != 0)
            {
                $goods_thumb = $image->make_thumb('../' . $original_img, $GLOBALS['_CFG']['thumb_width'],  $GLOBALS['_CFG']['thumb_height'],'','','jpg');
                if ($goods_thumb === false)
                {
                    sys_msg($image->error_msg(), 1, array(), false);
                }
				
				$goods_thumb_webp = $image->make_thumb('../' . $original_img, $GLOBALS['_CFG']['thumb_width'],  $GLOBALS['_CFG']['thumb_height'],'','','webp');
                if ($goods_thumb_webp === false)
                {
                    sys_msg($image->error_msg(), 1, array(), false);
                }
				
            }
            else
            {
                $goods_thumb = $original_img;
				$goods_thumb_webp = $original_img;
            }
        }
    }




	

    /* 删除下载的外链原图 */
    if (!empty($is_url_goods_img))
    {
        unlink(ROOT_PATH . $original_img);
        empty($newname) || unlink(ROOT_PATH . $newname);
        $url_goods_img = $goods_img = $goods_img_webp = $original_img = htmlspecialchars(trim($_POST['goods_img_url']));
    }
	
	

	
	

    $suppliers_id = isset($_POST['suppliers_id']) ? intval($_POST['suppliers_id']) : '0';//供應商ID
    /* 如果没有输入商品货号则自动生成一个商品货号 */
    if (empty($_POST['goods_sn']))
    {
        $max_id     = $is_insert ? $db->getOne("SELECT MAX(goods_id) + 1 FROM ".$ecs->table('goods')) : $_REQUEST['goods_id'];
        $goods_sn   = generate_goods_sn_code($max_id,$suppliers_id);

    }
    else
    {
        if($_POST['is_bao']){  //是否重新生成
            $goods_sn   = generate_goods_sn_code($_REQUEST['goods_id'],$suppliers_id);
            generate_all_code($_POST['goods_id'],$_POST['suppliers_id'],$_POST['country_id']);
        }else{
            $goods_sn=$_REQUEST['goods_sn'];
        }
    }

    /* 处理商品数据 */
    $shop_price = !empty($_POST['shop_price']) ? $_POST['shop_price'] : 0;
    $market_price = !empty($_POST['market_price']) ? $_POST['market_price'] : 0;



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

    $js_yd = '';
    if(isset($_POST['js_yd']))
    {
        $js_yd = implode(',',$_POST['js_yd']);
    }

    $promote_start_date = ($is_promote && !empty($_POST['promote_start_date'])) ? local_strtotime($_POST['promote_start_date']) : 0;
    $promote_end_date = ($is_promote && !empty($_POST['promote_end_date'])) ? local_strtotime($_POST['promote_end_date']) : 0;
    //数量优惠日期
    $volume_start_date = !empty($_POST['volume_start_date']) ? local_strtotime($_POST['volume_start_date']) : 0;
    $volume_end_date = !empty($_POST['volume_end_date']) ? local_strtotime($_POST['volume_end_date']) : 0;

    $on_sale_time = gmtime();

    $jian_ge = isset($_POST['jian_ge']) ? intval($_POST['jian_ge']) : 30;

    $goods_weight = !empty($_POST['goods_weight']) ? $_POST['goods_weight'] * $_POST['weight_unit'] : 0;
    $fuwu = isset($_POST['fuwu']) ? 1 : 0;
    $dl_goods = isset($_POST['dl_goods']) ? 1 : 0;
    $is_kc_number = isset($_POST['is_kc_number']) ? 1 : 0;
    $is_best = isset($_POST['is_best']) ? 1 : 0;
    $bcyzk = isset($_POST['bcyzk']) ? 1 : 0;
    $is_new = isset($_POST['is_new']) ? 1 : 0;
    $is_hot = isset($_POST['is_hot']) ? 1 : 0;
    $is_on_sale = isset($_POST['is_on_sale']) ? 1 : 0;
    $is_alone_sale = isset($_POST['is_alone_sale']) ? 1 : 0;
    $is_shipping = isset($_POST['is_shipping']) ? 1 : 0;
    $goods_number = isset($_POST['goods_number']) ? $_POST['goods_number'] : 0;
    $warn_number = isset($_POST['warn_number']) ? $_POST['warn_number'] : 0;
    $goods_type = isset($_POST['goods_type']) ? $_POST['goods_type'] : 0;
    $goods_type_search = isset($_POST['goods_type_search']) ? $_POST['goods_type_search'] : 0;
    $give_integral = isset($_POST['give_integral']) ? intval($_POST['give_integral']) : '-1';
    $rank_integral = isset($_POST['rank_integral']) ? intval($_POST['rank_integral']) : '-1';

    $country_id = isset($_POST['country_id']) ? intval($_POST['country_id']) : '0';//國家ID
    $goods_name_style = $_POST['goods_name_color'] . '+' . $_POST['goods_name_style'];

    $catgory_id = empty($_POST['cat_id']) ? '' : intval($_POST['cat_id']);
    $brand_id = empty($_POST['brand_id']) ? '' : intval($_POST['brand_id']);
	
    $is_jimai = $is_jimai;
    $fen_cheng = $fencheng;
    $goods_thumb = (empty($goods_thumb) && !empty($_POST['goods_thumb_url']) && goods_parse_url($_POST['goods_thumb_url'])) ? htmlspecialchars(trim($_POST['goods_thumb_url'])) : $goods_thumb;
    $goods_thumb = (empty($goods_thumb) && isset($_POST['auto_thumb']))? $goods_img : $goods_thumb;
    $online_sale_z = isset($_POST['online_sale_z']) ? 1 : 0;
    $zb_goods = isset($_POST['zb_goods']) ? 1 : 0;
    //服务提成
    $jsr_fc = $_POST['jsr_fc'];
    $fwr_fc = $_POST['fwr_fc'];
    $xsr_fc = $_POST['xsr_fc'];
    $wcfw_fc = $_POST['wcfw_fc'];
	$goods_img_alt = empty($_POST['goods_img_alt']) ? '' : $_POST['goods_img_alt'];
	$goods_img_alt_en = empty($_POST['goods_img_alt_en']) ? '' : $_POST['goods_img_alt_en'];
	$cm_img_alt = empty($_POST['cm_img_alt']) ? '' : $_POST['cm_img_alt'];
	$cm_img_alt_en = empty($_POST['cm_img_alt_en']) ? '' : $_POST['cm_img_alt_en'];
	
	
   	if(strstr($jsr_fc,"%"))
   	{
   		$jsr_fc = intval($jsr_fc)/100;
   	}
   	if(strstr($fwr_fc,"%"))
   	{
   		$fwr_fc = intval($fwr_fc)/100;
   	}
   	if(strstr($xsr_fc,"%"))
   	{
   		$xsr_fc = intval($xsr_fc)/100;
   	}
   	if(strstr($wcfw_fc,"%"))
   	{
   		$wcfw_fc = intval($wcfw_fc)/100;
   	}
   	
    //服务提成

    //替换高度

    $_POST['goods_desc'] =str_replace('height=\"476\"', 'height=\"580\"', $_POST['goods_desc']);
    
	

    
    if($_POST['cm_img_url']!='http://')
    {
		$tt = $_FILES['cm_img'];
		$original_extension = strtolower(pathinfo($tt['name'], PATHINFO_EXTENSION));

// 根据原始文件类型决定转换顺序
if ($original_extension === 'webp') {
	$cm_img   = $image->upload_image($tt ,'', '', 'jpg'); // 原始图片 格式转换
		$cm_img_webp   = $image->upload_image($tt ,'', '', 'webp'); // 原始图片 格式转换
}else
{
	$cm_img_webp   = $image->upload_image($tt ,'', '', 'webp'); // 原始图片 格式转换
	$cm_img   = $image->upload_image($tt ,'', '', 'jpg'); // 原始图片 格式转换
		
}
		
		
    	//$cm_img   = $image->upload_image($_FILES['cm_img']); // 原始图片
    }else 
    {
    	$cm_img = $_POST['cm_img_url'];
		$cm_img_webp = $_POST['cm_img_url'];
    }
    
    $inser_t = 0;
   
    /* 入库 */
    if ($is_insert)
    {
    	$inser_t = 1;
		if(isset($_POST['goods_name']))
			{
				$_POST['goods_name'] = addslashes($_POST['goods_name']);
			}
		if(isset($_POST['goods_name_en']))
			{
				$_POST['goods_name_en'] = addslashes($_POST['goods_name_en']);
			}
		if(isset($goods_img_alt))
			{
				$goods_img_alt = addslashes($goods_img_alt);
			}
		if(isset($goods_img_alt_en))
			{
				$goods_img_alt_en = addslashes($goods_img_alt_en);
			}
		if(isset($cm_img_alt))
			{
				$cm_img_alt = addslashes($cm_img_alt);
			}
		if(isset($_POST['keywords']))
			{
				$_POST['keywords'] = addslashes($_POST['keywords']);
			}
		if(isset($_POST['keywords_en']))
			{
				$_POST['keywords_en'] = addslashes($_POST['keywords_en']);
			}
		if(isset($_POST['goods_brief']))
			{
				$_POST['goods_brief'] = addslashes($_POST['goods_brief']);
			}
		if(isset($_POST['goods_brief_en']))
			{
				$_POST['goods_brief_en'] = addslashes($_POST['goods_brief_en']);
			}
			$keywords_type = 1;
			if(isset($_POST['keywords_type']))
			{
				$_POST['keywords_type'] = addslashes($_POST['keywords_type']);
				$keywords_type = $_POST['keywords_type'];
			}
			$_POST['goods_desc'] = encodeEmoji($_POST['goods_desc']);
	$_POST['goods_desc_en'] = encodeEmoji($_POST['goods_desc_en']);
	
        if ($code == '')
        {
			
            $sql = "INSERT INTO " . $ecs->table('goods') . " (goods_name, goods_name_style, goods_sn, goods_name_en," .
                "cat_id, brand_id, shop_price, market_price, is_promote, promote_price, " .
                "promote_start_date, promote_end_date, goods_img, goods_thumb, original_img, keywords,keywords_en, goods_brief, goods_brief_en, " .
                "seller_note, goods_weight, goods_number, warn_number, integral, give_integral, is_best, is_new, is_hot, " .
                "is_on_sale, is_alone_sale, is_shipping, goods_desc,goods_desc_en, add_time, last_update, goods_type, goods_type_search, rank_integral, suppliers_id,country_id,is_jimai,fen_cheng,fencheng_type,area_shop_price,promote_j_fc,cm_img,volume_start_date,volume_end_date,fuwu,jsr_fc,fwr_fc,xsr_fc,wcfw_fc,dl_goods,js_yd,is_kc_number,on_sale_time,jian_ge,online_sale_z,zb_goods,bcyzk,cm_img_alt,cm_img_alt_en,goods_img_alt,goods_img_alt_en,goods_thumb_webp,goods_img_webp,cm_img_webp,slug,k_id)" .
                "VALUES ('$_POST[goods_name]', '$goods_name_style', '$goods_sn','$_POST[goods_name_en]', '$catgory_id', " .
                "'$brand_id', '$shop_price', '$market_price', '$is_promote','$promote_price', ".
                "'$promote_start_date', '$promote_end_date', '$goods_img', '$goods_thumb', '$original_img', ".
                "'$_POST[keywords]', '$_POST[keywords_en]','$_POST[goods_brief]','$_POST[goods_brief_en]', '$_POST[seller_note]', '$goods_weight', '$goods_number',".
                " '$warn_number', '$_POST[integral]', '$give_integral', '$is_best', '$is_new', '$is_hot', '$is_on_sale', '$is_alone_sale', $is_shipping, ".
                " '$_POST[goods_desc]','$_POST[goods_desc_en]', '" . gmtime() . "', '". gmtime() ."', '$goods_type', '$goods_type_search', '$rank_integral', '$suppliers_id','$country_id','$is_jimai','$fen_cheng','$fenchengtype','$area_shop_price','$promote_j_fc','$cm_img','$volume_start_date', '$volume_end_date','$fuwu','$jsr_fc','$fwr_fc','$xsr_fc','$wcfw_fc','$dl_goods','$js_yd','$is_kc_number','$on_sale_time','$jian_ge',$online_sale_z,$zb_goods,$bcyzk,'$cm_img_alt','$cm_img_alt_en','$goods_img_alt','$goods_img_alt_en','$goods_thumb_webp','$goods_img_webp','$cm_img_webp','$slug','$keywords_type')";
        }
        else
        {
            $sql = "INSERT INTO " . $ecs->table('goods') . " (goods_name, goods_name_style, goods_sn, goods_name_en," .
                "cat_id, brand_id, shop_price, market_price, is_promote, promote_price, " .
                "promote_start_date, promote_end_date, goods_img, goods_thumb, original_img, keywords,keywords_en, goods_brief, goods_brief_en, " .
                "seller_note, goods_weight, goods_number, warn_number, integral, give_integral, is_best, is_new, is_hot, is_real, " .
                "is_on_sale, is_alone_sale, is_shipping, goods_desc,goods_desc_en, add_time, last_update, goods_type, goods_type_search, extension_code, rank_integral,is_jimai,fen_cheng,fencheng_type,area_shop_price,promote_j_fc,cm_img,volume_start_date,volume_end_date,fuwu,jsr_fc,fwr_fc,xsr_fc,wcfw_fc,dl_goods,js_yd,is_kc_number,on_sale_time,jian_ge,online_sale_z,zb_goods,bcyzk,cm_img_alt,cm_img_alt_en,goods_img_alt,goods_img_alt_en,goods_thumb_webp,goods_img_webp,cm_img_webp,slug,k_id)" .
                "VALUES ('$_POST[goods_name]', '$goods_name_style', '$goods_sn','$_POST[goods_name_en]', '$catgory_id', " .
                "'$brand_id', '$shop_price', '$market_price', '$is_promote','$promote_price', ".
                "'$promote_start_date', '$promote_end_date', '$goods_img', '$goods_thumb', '$original_img', ".
                "'$_POST[keywords]','$_POST[keywords_en]', '$_POST[goods_brief]', '$_POST[goods_brief_en]', '$_POST[seller_note]', '$goods_weight', '$goods_number',".
                " '$warn_number', '$_POST[integral]', '$give_integral', '$is_best', '$is_new', '$is_hot', 0, '$is_on_sale', '$is_alone_sale', $is_shipping, ".
                " '$_POST[goods_desc]','$_POST[goods_desc_en]', '" . gmtime() . "', '". gmtime() ."', '$goods_type', '$goods_type_search', '$code', '$rank_integral','$is_jimai','$fen_cheng','$fenchengtype','$area_shop_price','$promote_j_fc','$cm_img','$volume_start_date', '$volume_end_date','$fuwu','$jsr_fc','$fwr_fc','$xsr_fc','$wcfw_fc','$dl_goods','$js_yd','$is_kc_number','$on_sale_time','$jian_ge',$online_sale_z,$zb_goods,$bcyzk,'$cm_img_alt','$cm_img_alt_en','$goods_img_alt','$goods_img_alt_en','$goods_thumb_webp','$goods_img_webp','$cm_img_webp','$slug','$keywords_type')";
        }
        
        
    }
    else
    {
		

		
        /* 如果有上传图片，删除原来的商品图 */
        $sql = "SELECT goods_thumb,goods_thumb_webp,goods_img_webp, goods_img, original_img,volume_end_date " .
            " FROM " . $ecs->table('goods') .
            " WHERE goods_id = '$_REQUEST[goods_id]'";
        $row = $db->getRow($sql);
        if ($proc_thumb && $goods_img && $row['goods_img'] && !goods_parse_url($row['goods_img']))
        {
            @unlink(ROOT_PATH . $row['goods_img']);
            @unlink(ROOT_PATH . $row['original_img']);
			@unlink(ROOT_PATH . $row['goods_img_webp']);
        }

        if ($proc_thumb && $goods_thumb && $row['goods_thumb'] && !goods_parse_url($row['goods_thumb']))
        {
            @unlink(ROOT_PATH . $row['goods_thumb']);
			@unlink(ROOT_PATH . $row['goods_thumb_webp']);
        }
$keywords_type = 1;
			if(isset($_POST['keywords_type']))
			{
				$_POST['keywords_type'] = addslashes($_POST['keywords_type']);
				$keywords_type = $_POST['keywords_type'];
			}
        if(isset($_POST['goods_name']))
			{
				$_POST['goods_name'] = addslashes($_POST['goods_name']);
			}
		if(isset($_POST['goods_name_en']))
			{
				$_POST['goods_name_en'] = addslashes($_POST['goods_name_en']);
			}
		if(isset($goods_img_alt))
			{
				$goods_img_alt = addslashes($goods_img_alt);
			}
		if(isset($goods_img_alt_en))
			{
				$goods_img_alt_en = addslashes($goods_img_alt_en);
			}
		if(isset($cm_img_alt))
			{
				$cm_img_alt = addslashes($cm_img_alt);
			}
		if(isset($_POST['keywords']))
			{
				$_POST['keywords'] = addslashes($_POST['keywords']);
			}
		if(isset($_POST['keywords_en']))
			{
				$_POST['keywords_en'] = addslashes($_POST['keywords_en']);
			}
		if(isset($_POST['goods_brief']))
			{
				$_POST['goods_brief'] = addslashes($_POST['goods_brief']);
			}
		if(isset($_POST['goods_brief_en']))
			{
				$_POST['goods_brief_en'] = addslashes($_POST['goods_brief_en']);
			}
			
			
	
		if(isset($_POST['goods_name_en'])&&$_POST['goods_name_en']!='')
		{
			//增加{slug}
			$base = make_slug($_POST['goods_name_en']);
			$uniq = make_unique_slug($db, 'ecs_goods', 'slug', $base, 'goods_id', intval($_REQUEST['goods_id']), $goods_sn);
			$slug = mysqli_real_escape_string($db->link_id, $uniq);
		}
		
	
	
			
			
			
        
        $_POST['goods_desc'] = encodeEmoji($_POST['goods_desc']);
	$_POST['goods_desc_en'] = encodeEmoji($_POST['goods_desc_en']);
	
        $sql = "UPDATE " . $ecs->table('goods') . " SET " .
            "goods_name = '$_POST[goods_name]', " .
            "goods_name_en = '$_POST[goods_name_en]', " .
            "goods_name_style = '$goods_name_style', " .
            "goods_sn = '$goods_sn', " .
            "cat_id = '$catgory_id', " .
            "brand_id = '$brand_id', " .
            "shop_price = '$shop_price', " .
            "market_price = '$market_price', " .
            "is_promote = '$is_promote', " .
            "promote_price = '$promote_price', " .
            "is_jimai = '$is_jimai', ".
            "fen_cheng = '$fen_cheng', ".
            "promote_j_fc = '$promote_j_fc',".
            "area_shop_price = '$area_shop_price', ".
            "fencheng_type = '$fenchengtype', ".
            "promote_start_date = '$promote_start_date', " .
            "suppliers_id = '$suppliers_id', " .
            "country_id = '$country_id', " .
            "cm_img = '$cm_img', " . 
			"cm_img_webp = '$cm_img_webp', " .
            "promote_end_date = '$promote_end_date', ".
            "volume_start_date = '$volume_start_date',".
            "volume_end_date = '$volume_end_date',".
        	"fuwu = '$fuwu',".
            "dl_goods = '$dl_goods',".
            "js_yd = '$js_yd',".
        	"jsr_fc = '$jsr_fc',".
	        "fwr_fc = '$fwr_fc',".
	        "xsr_fc = '$xsr_fc',".
	        "wcfw_fc = '$wcfw_fc',".
			"slug = '$slug',".
			"k_id = '$keywords_type',".
            "is_kc_number = '$is_kc_number',".
            "on_sale_time = '$on_sale_time',".
            "jian_ge = '$jian_ge',".
        	"online_sale_z = '$online_sale_z',".
        	"zb_goods = '$zb_goods',".
			"goods_img_alt = '$goods_img_alt',".
			"goods_img_alt_en = '$goods_img_alt_en',".
			"cm_img_alt = '$cm_img_alt',".
			"cm_img_alt_en = '$cm_img_alt_en',".
        	"bcyzk = '$bcyzk',";
        

        /*如果有更新數量優惠時間則更新髮郵件狀態*/
        if($row['volume_end_date'] != $volume_end_date){
            $sql .= "send_email = 0, ";
        }

        /* 如果有上传图片，需要更新数据库 */
        if ($goods_img)
        {
            $sql .= "goods_img = '$goods_img',goods_img_webp = '$goods_img_webp', original_img = '$original_img', ";
        }
        if ($goods_thumb)
        {
            $sql .= "goods_thumb = '$goods_thumb', goods_thumb_webp = '$goods_thumb_webp', ";
        }
        if ($code != '')
        {
            $sql .= "is_real=0, extension_code='$code', ";
        }
        $sql .= "keywords = '$_POST[keywords]', " .
            "goods_brief = '$_POST[goods_brief]', " .
			"keywords_en = '$_POST[keywords_en]', " .
            "goods_brief_en = '$_POST[goods_brief_en]', " .
            "seller_note = '$_POST[seller_note]', " .
            "goods_weight = '$goods_weight'," .
            "goods_number = '$goods_number', " .
            "warn_number = '$warn_number', " .
            "integral = '$_POST[integral]', " .
            "give_integral = '$give_integral', " .
            "rank_integral = '$rank_integral', " .
            "is_best = '$is_best', " .
            "is_new = '$is_new', " .
            "is_hot = '$is_hot', " .
            "is_on_sale = '$is_on_sale', " .
            "is_alone_sale = '$is_alone_sale', " .
            "is_shipping = '$is_shipping', " .
            "goods_desc = '$_POST[goods_desc]', " .
            "goods_desc_en = '$_POST[goods_desc_en]', " .
            "last_update = '". gmtime() ."', ".
            "goods_type = '$goods_type' ," .
            "goods_type_search = '$goods_type_search' " .
            "WHERE goods_id = '$_REQUEST[goods_id]' LIMIT 1";
    }
	
    	//----------增加修改商品編號修改圖片目錄名------------------------------------//
	if(isset($_REQUEST['goods_id']))
	{
		$ids = $_REQUEST['goods_id'];
		$old_goods_sn = $db->getOne("SELECT goods_sn FROM " . $ecs->table('goods') . " WHERE goods_id = '$ids'");
		$new_goods_sn = $goods_sn; // 新货号
		
		// 检测货号是否变动
		if ($old_goods_sn != $new_goods_sn) {
			// 调用级联更新函数
			update_goods_sn_path($ids, $old_goods_sn, $new_goods_sn);
			
		}
	}
    $db->query($sql);
   

	
    //----------增加修改商品編號修改圖片目錄名------------------------------------//
    /* 商品编号 */
    $goods_id = $is_insert ? $db->insert_id() : $_REQUEST['goods_id'];
	
	
	// 处理商品标签
if (isset($_POST['tag_ids']) && is_array($_POST['tag_ids'])) {
    // 先删除该商品的所有标签
    $sql = "DELETE FROM " . $ecs->table('goods_tag') . " 
            WHERE goods_id = '" . $goods_id . "'";
    $db->query($sql);
    
    // 插入新选择的标签
    foreach ($_POST['tag_ids'] as $tag_id) {
        $tag_id = intval($tag_id);
        if ($tag_id > 0) {
            $sql = "INSERT INTO " . $ecs->table('goods_tag') . " 
                    (tag_id, goods_id, created_at) 
                    VALUES ('$tag_id', '$goods_id', NOW())";
            $db->query($sql);
        }
    }
    
    // 更新标签使用计数
    $sql = "UPDATE " . $ecs->table('tag') . " AS t 
            SET t.use_count = (
                SELECT COUNT(*) FROM " . $ecs->table('goods_tag') . " 
                WHERE tag_id = t.tag_id
            )";
    $db->query($sql);
}
    
    
    //更新供应商不参与会员等级价格
    $sql = "select can_rank from ".$ecs->table('suppliers')." WHERE suppliers_id=".$suppliers_id;
    $can_rank = $db->getOne($sql);
    if($can_rank>0)
    {
    	$sql = "select area_exchange_rate_id from ".$ecs->table('area_exchange_rate');
    	$rateid_list = $db->getAll($sql);
    	$can_rank_list = explode(',', $can_rank);
    	foreach ($can_rank_list as $ck=>$cv)
    	{
    		foreach ($rateid_list as $rk=>$rv)
    		{
	    		//更新价格
	    		$sql = "update ".$ecs->table('price_area')." set price=(select price from ( SELECT price FROM ".$ecs->table('price_area').
	    		" where goods_id=$goods_id and price_type='shop_price' and areaid=0 and areaid_rate=".$rv['area_exchange_rate_id']." limit 1) as temtable )"
	    		." where goods_id=$goods_id and price_type='user_price'  and areaid_rate=".$rv['area_exchange_rate_id']." and hd_id=".$cv;
	    		$db->query($sql);
    		}
    	}
    }
    //更新供应商不参与会员等级价格
    
    
    /* 处理属性 */
    if(!empty($_POST['show_edit_attr'])){
        if((isset($_POST['edit_attr_value_list']) && isset($_POST['edit_attr_value_id']))){
            $edit_attr_value = $_POST['edit_attr_value_list'];
            $edit_attr_value_en = $_POST['edit_attr_value_list_en'];
            $edit_attr_id = $_POST['edit_attr_value_id'];
            foreach($edit_attr_id as $k=>$v){
                if(!empty($edit_attr_value[$k])){
                    $sql_e_attr="UPDATE " .$ecs->table('goods_attr'). " SET attr_value = '$edit_attr_value[$k]',attr_value_en='$edit_attr_value_en[$k]'  WHERE goods_attr_id = $v";
                    $db->query($sql_e_attr);
                }else{
                    $sql_e_attr="DELETE from  " .$ecs->table('goods_attr'). " WHERE goods_attr_id = $v";
                    $db->query($sql_e_attr);
                    admin_log('商品ID：'.$goods_id.'删除属性ID'.$v, 'edit', 'goods');
                }
            }
        }
    }else {
        //attr_id_list(hidden)  attr_value_list(第一个input)  attr_price_list(价格) attr_by_list(排序)
        if ((isset($_POST['attr_id_list']) && isset($_POST['attr_value_list'])) || (empty($_POST['attr_id_list']) && empty($_POST['attr_value_list']))) {
            $add_attr = empty($_POST['add_attr']) ? 0 : $_POST['add_attr'];
            // 取得原有的属性值
            $goods_attr_list = array();

            $keywords_arr = explode(" ", $_POST['keywords']);

            $keywords_arr = array_flip($keywords_arr);
            if (isset($keywords_arr[''])) {
                unset($keywords_arr['']);
            }

            $sql = "SELECT attr_id, attr_index FROM " . $ecs->table('attribute') . " WHERE cat_id = '$goods_type'";

            $attr_res = $db->query($sql);

            $attr_list = array();

            while ($row = $db->fetchRow($attr_res)) {
                $attr_list[$row['attr_id']] = $row['attr_index'];
            }

            $sql = "SELECT g.*, a.attr_type
                FROM " . $ecs->table('goods_attr') . " AS g
                    LEFT JOIN " . $ecs->table('attribute') . " AS a
                        ON a.attr_id = g.attr_id
                        WHERE g.goods_id = '$goods_id'";

            $res = $db->query($sql);
            while ($row = $db->fetchRow($res)) {
                $goods_attr_list[$row['attr_id']][$row['attr_value']] = array('sign' => 'delete', 'goods_attr_id' => $row['goods_attr_id']);
            }

            // 循环现有的，根据原有的做相应处理
            $sql = "select count(*) from " . $ecs->table('products') . " where goods_id = " . $goods_id;
            $p_num = $db->getOne($sql);
            if (isset($_POST['attr_id_list'])) {
                //判断货品表有没有，有的话判断属性条数  long
                $i = 0;
                if ($p_num) {
                    $att_id = array();
                    $at_id = array();
                    foreach ($goods_attr_list as $k => $value) {
                        $at_id[] = $k;
                    }
                    foreach ($_POST['attr_id_list'] AS $key => $attr_id) {
                        $att_value = $_POST['attr_value_list'][$key];
                        $panduan_type = $db->getOne(" SELECT attr_type  FROM " . $ecs->table('attribute') . " WHERE attr_id='" . $attr_id . "'");

                        if (!empty($att_value) && $panduan_type == 1) {


                            $att_id[] = intval($attr_id);
                        }

                    }
                    foreach ($at_id as $k => $v) {
                        $panduan_type = $db->getOne(" SELECT attr_type  FROM " . $ecs->table('attribute') . " WHERE attr_id='" . $v . "'");
                        if ($panduan_type != 1) {
                            unset($at_id[$k]);
                        }
                    }
                    $att_id = array_unique($att_id);

                    if (count($att_id) == count($at_id)) {
                        $a = array_diff($att_id, $at_id);
                        if ($a) {
                            $i = 1;
                        }
                    } else {
                        $i = 1;
                    }
                }
                if ($i) {
                    if (empty($add_attr)) {
                        sys_msg('该商品的货品已有库存，请清空货品再操作！', 1, array(), false);
                    }
                }
				$t = 1;
                if (!$i || !empty($add_attr)) {
                    foreach ($_POST['attr_id_list'] AS $key => $attr_id) {
						if(isset($_POST['attr_value_list_en'][$key]))
						{
							
						}else
						{$_POST['attr_value_list_en'][$key] = '';}
                        $attr_value = $_POST['attr_value_list'][$key];
                        $attr_value_en = $_POST['attr_value_list_en'][$key];
                        $attr_price = $_POST['attr_price_list'][$key];
                        $attr_by = $_POST['attr_by_list'][$key];
                        $attr_besc = $_POST['attr_desc'][$key];
						
						if(isset($_POST['va'][$key]))
                        $attr_va = $_POST['va'][$key];//新增类型属性默认
                        if (!empty($attr_value)) {
                            if (isset($goods_attr_list[$attr_id][$attr_value])) {
                                // 如果原来有，标记为更新
                                $goods_attr_list[$attr_id][$attr_value]['sign'] = 'update';
                                $goods_attr_list[$attr_id][$attr_value]['attr_price'] = $attr_price;
                                $goods_attr_list[$attr_id][$attr_value]['attr_value_en'] = $attr_value_en;
                                $goods_attr_list[$attr_id][$attr_value]['order_by_id'] = $attr_by;
                                $goods_attr_list[$attr_id][$attr_value]['attr_desc'] = $attr_besc;
                            } else {
                                // 如果原来没有，标记为新增
                                $goods_attr_list[$attr_id][$attr_value]['sign'] = 'insert';
                                $goods_attr_list[$attr_id][$attr_value]['attr_price'] = $attr_price;
                                $goods_attr_list[$attr_id][$attr_value]['attr_value_en'] = $attr_value_en;
                                $goods_attr_list[$attr_id][$attr_value]['order_by_id'] = $attr_by;
                                $goods_attr_list[$attr_id][$attr_value]['attr_desc'] = $attr_besc;
                                if($t==1){//if ($attr_va && $p_num) {
                                    $t=0;
									$goods_attr_list[$attr_id][$attr_value]['add_attr'] = 1;
                                }
                            }
                            $val_arr = explode(' ', $attr_value);
                            foreach ($val_arr AS $k => $v) {
                                if (!isset($keywords_arr[$v]) && $attr_list[$attr_id] == "1") {
                                    $keywords_arr[$v] = $v;
                                }
                            }
                        }
                    }
                }
            }
			;

            //检查是否有库存
            $d_att = array();
            $att_i = array();
            $att_pro_id = array();
            foreach ($goods_attr_list as $attr_id => $attr_value_list) {
                foreach ($attr_value_list as $attr_value => $info) {
                    if ($info['sign'] == 'delete') {
                        $att_i[] = $info['goods_attr_id'];
                        $sql = "select * from ".$GLOBALS['ecs']->table('products')." where (goods_attr like '%|".$info['goods_attr_id']."%' or goods_attr like '%".$info['goods_attr_id']."|%') and goods_id = ".$goods_id." and areaid=0";
                        $d_att[] = $GLOBALS['db']->getAll($sql);
                    }
                }
            }
            foreach($d_att as $vd){
                foreach($vd as $vk){
                    $attr_l = explode('|',$vk['goods_attr']);
                    $ra=array_intersect($attr_l,$att_i);
                    if(!empty($ra)){
                        $att_pro_id[] = $vk['product_sn_code'];
                    }
                }
            }
            $att_pro_id = array_unique($att_pro_id);
            $attr_num = 0;
            foreach($att_pro_id as $attr_sn){
                $sql = "select sum(product_number) from ".$GLOBALS['ecs']->table('products')." where product_sn_code = '".$attr_sn."'";
                $attr_num +=$GLOBALS['db']->getOne($sql);
            }

            if(!empty($attr_num)){
                sys_msg('该商品的货品已有库存，请清空货品再操作！', 1, array(), false);
            }else{
                //删除货品表数据
                foreach($att_pro_id as $attr_sn){
                    $sql = "DELETE FROM " . $ecs->table('products') . " WHERE product_sn_code = '".$attr_sn."'";
                    $db->query($sql);
                }
            }
            //end

            //$keywords = join(' ', array_flip($keywords_arr));
           // $sql = "UPDATE " . $ecs->table('goods') . " SET keywords = '$keywords' WHERE goods_id = '$goods_id' LIMIT 1";

          //  $db->query($sql);


            /* 插入、更新、删除数据 */
            $a_attr = array();
            foreach ($goods_attr_list as $attr_id => $attr_value_list) {
                foreach ($attr_value_list as $attr_value => $info) {
                    if ($info['sign'] == 'insert') {
                        $sql = "INSERT INTO " . $ecs->table('goods_attr') . " (attr_id, goods_id, attr_value,attr_value_en, attr_price, order_by_id, attr_desc)" .
                            "VALUES ('$attr_id', '$goods_id', '$attr_value','$info[attr_value_en]', '$info[attr_price]', '$info[order_by_id]','$info[attr_desc]')";
                    } elseif ($info['sign'] == 'update') {
                        $sql = "UPDATE " . $ecs->table('goods_attr') . " SET attr_price = '$info[attr_price]', order_by_id = '$info[order_by_id]', attr_desc = '$info[attr_desc]' WHERE goods_attr_id = '$info[goods_attr_id]' LIMIT 1";
                    } else {
                        $sql = "DELETE FROM " . $ecs->table('goods_attr') . " WHERE goods_attr_id = '$info[goods_attr_id]' LIMIT 1";
                        
                    }
                    $db->query($sql);
                    if ($info['sign'] == 'insert') {
                        $add_gods_attr_id = $db->insert_id();
                        if (isset($info['add_attr'])&&$info['add_attr'] && $p_num) {
                            $a_attr[$attr_id]['attr_id'] = $attr_id;
                            $a_attr[$attr_id]['gods_attr_id'] = $add_gods_attr_id;
                        }
                    }
                }
            }
            if ($p_num) {
                if (!empty($a_attr)) {

                    $sql = "SELECT attr_id FROM " . $GLOBALS['ecs']->table('goods_attr') .
                        " WHERE goods_id = " . $goods_id . " group by attr_id ORDER BY attr_id ASC";
                    $results = $GLOBALS['db']->getAll($sql);
                    $h = array();
                    //var_dump($a_attr);die();
                    foreach ($results as $k => $value) {
                        foreach ($a_attr as $va) {
                            if ($value['attr_id'] == $va['attr_id']) {
                                $h[$va['attr_id']] = $va['gods_attr_id'];
                            }
                        }
                    }

                    $sql = "select goods_attr from " . $GLOBALS['ecs']->table('products') . " where goods_id = " . $goods_id . " group by goods_attr";
                    $product_li = $GLOBALS['db']->getAll($sql);
                    foreach ($product_li as $k => $val) {
                        $goods_att = explode("|", $val['goods_attr']);
                        $product_li[$k]['value'] = $goods_att;
                    }
                    foreach ($product_li as $vp) {
                        $i = 0;
                        $attr_text = array();
                        //var_dump($h);die();
                        foreach ($results as $k => $vr) {
                            if ($h[$vr['attr_id']] > 0) {
                                $attr_text[$k] = $h[$vr['attr_id']];
                                //echo $k.":".$h[$vr['attr_id']]."<br>";
                            } else {
                                if (!empty($vp['value'][$i])) {
                                    $attr_text[$k] = $vp['value'][$i];
                                }
                                //echo $k.":".$vp['value'][$i].$i."<br>";
                                $i++;
                            }

                        }
                        //die();
                        $text = implode("|", $attr_text);
                        //var_dump($attr_text,$text);die();
                       // $sql = "update " . $GLOBALS['ecs']->table('products') . " set goods_attr = '" . $text . "' where goods_id = " . $goods_id . " and goods_attr = '" . $vp['goods_attr'] . "'";
                        //$db->query($sql);
                        //$sql = "update " . $GLOBALS['ecs']->table('product_code') . " set goods_attr = '" . $text . "' where goods_id = " . $goods_id . " and goods_attr = '" . $vp['goods_attr'] . "'";
						//$db->query($sql);
                    }

                }
            }
        }
    }

    /* 处理商品屬性搜索 */
    if ((isset($_POST['attr_id_search_list']) && isset($_POST['attr_value_search_list'])) || (empty($_POST['attr_id_search_list']) && empty($_POST['attr_value_search_list'])))
    {
        // 取得原有的属性值
        $goods_attr_list = array();

        $sql = "SELECT attr_id, attr_index FROM " . $ecs->table('attribute_search') . " WHERE cat_id = '$goods_type_search'";

        $attr_res = $db->query($sql);

        $attr_list = array();

        while ($row = $db->fetchRow($attr_res))
        {
            $attr_list[$row['attr_id']] = $row['attr_index'];
        }
    
        $sql = "SELECT g.*, a.attr_type
                FROM " . $ecs->table('goods_attr_search') . " AS g
                    LEFT JOIN " . $ecs->table('attribute_search') . " AS a
                        ON a.attr_id = g.attr_id
                WHERE g.goods_id = '$goods_id'";

        $res = $db->query($sql);
        while ($row = $db->fetchRow($res))
        {
            $goods_attr_list[$row['attr_id']][$row['attr_value']] = array('sign' => 'delete', 'goods_attr_id' => $row['goods_attr_id']);
        }
        // 循环现有的，根据原有的做相应处理
        if(isset($_POST['attr_id_search_list']))
        {
            foreach ($_POST['attr_id_search_list'] AS $key => $attr_id)
            {
                $attr_value = $_POST['attr_value_search_list'][$key];
                $attr_by    = $_POST['attr_by_search_list'][$key];
                if (!empty($attr_value))
                {
                    if (isset($goods_attr_list[$attr_id][$attr_value]))
                    {
                        // 如果原来有，标记为更新
                        $goods_attr_list[$attr_id][$attr_value]['sign'] = 'update';
                        $goods_attr_list[$attr_id][$attr_value]['order_by_id'] = $attr_by;
                    }
                    else
                    {
                        // 如果原来没有，标记为新增
                        $goods_attr_list[$attr_id][$attr_value]['sign'] = 'insert';
                        $goods_attr_list[$attr_id][$attr_value]['order_by_id'] = $attr_by;
                    }
                }
            }
        }

        /* 插入、更新、删除数据 */
        foreach ($goods_attr_list as $attr_id => $attr_value_list)
        {
            foreach ($attr_value_list as $attr_value => $info)
            {
                if ($info['sign'] == 'insert')
                {
                    $sql = "INSERT INTO " .$ecs->table('goods_attr_search'). " (attr_id, goods_id, attr_value, attr_price,order_by_id)".
                            "VALUES ('$attr_id', '$goods_id', '$attr_value', '','$info[order_by_id]')";
                }
                elseif ($info['sign'] == 'update')
                {
                    $sql = "UPDATE " .$ecs->table('goods_attr_search'). " SET attr_price = '' , attr_value = '$attr_value', order_by_id = '$info[order_by_id]' WHERE goods_attr_id = '$info[goods_attr_id]' LIMIT 1";
                }
                else
                {
                    $sql = "DELETE FROM " .$ecs->table('goods_attr_search'). " WHERE goods_attr_id = '$info[goods_attr_id]' LIMIT 1";
                }
                $db->query($sql);
            }
        }
    }

	
     //判断第一次插入数据默认地区和店铺的价格
    
    	$sql = "SELECT area_exchange_rate_id , symbol_left FROM ".$ecs->table('currencies') ." WHERE area_exchange_rate_id!=0 and area_exchange_rate_id is not null and default_currency=1  and area_exchange_rate_id>0";
    	$area_ratelist = $db->getAll($sql);
    	
    	foreach ($area_ratelist as $key=>$value)
    	{
    		$huili = $db->getOne("SELECT rate FROM ".$ecs->table('currencies')." WHERE symbol_left='".$value['symbol_left']."' and area_exchange_rate_id = 0");
    		
    		if(!empty($huili))
    		{
    			$shop_price_r = round($shop_price*$huili);
    			$market_price_r = round($market_price*$huili);
    			$promote_price_r = round($promote_price*$huili);
    			
    			if($is_jimai)
    			{
    				if($fenchengtype == 1)
    				{
    					$fen_cheng_r = round($fen_cheng * $huili);
    				}
    			}
    			if(isset($value['area_exchange_rate_id']))
				{}else
				{
					$value['area_exchange_rate_id'] =1;
				}
				if(isset($info['goods_attr_id']))
				{
    			$checksql_sufen1 = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =".$goods_id." AND price_type='attr_price' and areaid=0  and areaid_rate=".$value['area_exchange_rate_id']." and hd_id='".$info['goods_attr_id']."'";
    			
    			$countcheck_sufen1 = $db->getOne($checksql_sufen1);
    			if($countcheck_sufen1)
    			{}else 
    			{
    				$inser_t =1;
    			}}
    			if($inser_t)
    			{
    			
    	// 取得原有的属性值
    	$goods_attr_list = array();
    
    	$keywords_arr = explode(" ", $_POST['keywords']);
    
    	$keywords_arr = array_flip($keywords_arr);
    	if (isset($keywords_arr['']))
    	{
    		unset($keywords_arr['']);
    	}
    
    	$sql = "SELECT attr_id, attr_index FROM " . $ecs->table('attribute') . " WHERE cat_id = '$goods_type'";
    
    	$attr_res = $db->query($sql);
    
    	$attr_list = array();
    
    	while ($row = $db->fetchRow($attr_res))
    	{
    		$attr_list[$row['attr_id']] = $row['attr_index'];
    	}
    
    	$sql = "SELECT g.*, a.attr_type
                FROM " . $ecs->table('goods_attr') . " AS g
                    LEFT JOIN " . $ecs->table('attribute') . " AS a
                        ON a.attr_id = g.attr_id
                        WHERE g.goods_id = '$goods_id'";
    
    	$res = $db->query($sql);
    	while ($row = $db->fetchRow($res))
    	{
    		$goods_attr_list[$row['attr_id']][$row['attr_value']] = array('sign' => 'delete', 'goods_attr_id' => $row['goods_attr_id']);
    	}
    	// 循环现有的，根据原有的做相应处理
    	if(isset($_POST['attr_id_list']))
    	{
    		//判断货品表有没有，有的话判断属性条数  long
    		$sql="select count(*) from ".$ecs->table('products') ." where goods_id = ".$goods_id;
    		$i=0;
    		if($db->getOne($sql)){
    			$att_id = array();
    			$at_id = array();
    			foreach($goods_attr_list as $k=>$value1){
    				$at_id[]=$k;
    			}
    			foreach ($_POST['attr_id_list'] AS $key => $attr_id){
    				$att_value = $_POST['attr_value_list'][$key];
    				$panduan_type = $db->getOne(" SELECT attr_type  FROM ".$ecs->table('attribute')." WHERE attr_id='".$attr_id."'");
    
    				if (!empty($att_value) && $panduan_type==1){
    
    
    					$att_id[]=intval($attr_id);
    				}
    
    			}
    			foreach ($at_id as $k=>$v)
    			{
    				$panduan_type = $db->getOne(" SELECT attr_type  FROM ".$ecs->table('attribute')." WHERE attr_id='".$v."'");
    				if( $panduan_type!=1)
    				{
    					unset($at_id[$k]);
    				}
    			}
    			$att_id=array_unique($att_id);
    
    			if(count($att_id)==count($at_id)){
    				$a=array_diff($att_id,$at_id);
    				if($a){
    					$i=1;
    				}
    			}else{
    				$i=1;
    			}
    		}
    		if($i){
    			//sys_msg('该商品的货品已有库存，请清空货品再操作！', 1, array(), false);
    		}else{
    			foreach ($_POST['attr_id_list'] AS $key => $attr_id)
    			{
    				$attr_value = $_POST['attr_value_list'][$key];
    				$attr_price = $_POST['attr_price_list'][$key];
    				if (!empty($attr_value))
    				{
    					if (isset($goods_attr_list[$attr_id][$attr_value]))
    					{
    						// 如果原来有，标记为更新
    						$goods_attr_list[$attr_id][$attr_value]['sign'] = 'update';
    						$goods_attr_list[$attr_id][$attr_value]['attr_price'] = $attr_price;
    					}
    					else
    					{
    						// 如果原来没有，标记为新增
    						$goods_attr_list[$attr_id][$attr_value]['sign'] = 'insert';
    						$goods_attr_list[$attr_id][$attr_value]['attr_price'] = $attr_price;
    					}
    					$val_arr = explode(' ', $attr_value);
    					foreach ($val_arr AS $k => $v)
    					{
    						if (!isset($keywords_arr[$v]) && $attr_list[$attr_id] == "1")
    						{
    							$keywords_arr[$v] = $v;
    						}
    					}
    				}
    			}
    		}
    	}
    }
   
    			//属性 
    			foreach ($goods_attr_list as $attr_id => $attr_value_list)
    			{
    				foreach ($attr_value_list as $attr_value => $info)
    				{
    					if ($info['sign'] == 'insert' )
    					{
							
    						$checksql_sufen = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =".$goods_id." AND price_type='attr_price' and areaid=0  and areaid_rate=".$value['area_exchange_rate_id']." and hd_id='".$info['goods_attr_id']."'";
    						
    						$countcheck_sufen = $db->getOne($checksql_sufen);
    						if($countcheck_sufen)
    						{}else 
    						{
    							$price_list=array(
    									'goods_id' => $goods_id,
    									'product_sn' => 0,
    									'num' => 0,
    									'price' => round($info['attr_price']*$huili),
    									'price_type' => 'attr_price',
    									'fen_cheng' => 0,
    									'fencheng_type' => 0,
    									'areaid' => 0,
    									'areaid_rate' => $value['area_exchange_rate_id'],
    									'price_code' => $value['symbol_left'],
    									'achievements' => 0,
    									'achievements_type' => 0,
    									'hd_id' => $info['goods_attr_id']
    							);
    							if($info['goods_attr_id']!=0)
    							$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
    						}
    					}
    					else
    					{
    						$sql = "DELETE FROM " .$ecs->table('price_area'). " WHERE hd_id = '$info[goods_attr_id]' and goods_id='$goods_id' and areaid_rate=".$value['area_exchange_rate_id']." and areaid=0 LIMIT 1";
    						$db->query($sql);
    					}
    					
    				}
    			}
				
    			//網絡價格
    			$chengsql_wangluo = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =".$goods_id." AND price_type='wangluo_price'  and areaid_rate=".$value['area_exchange_rate_id'];;
    			$countcheck_wangluo = $db->getOne($chengsql_wangluo);
    			if($countcheck_wangluo)
    			{
    				
    			}else 
    			{
    				$price_list=array(
    						'goods_id' => $goods_id,
    						'product_sn' => 0,
    						'num' => 0,
    						'price' => $shop_price_r,
    						'price_type' => 'wangluo_price',
    						'fen_cheng' => 0,
    						'fencheng_type' => 0,
    						'areaid' => 0,
    						'areaid_rate' => $value['area_exchange_rate_id'],
    						'price_code' => $value['symbol_left'],
    						'achievements' => 0,
    						'achievements_type' => 0,
    						'hd_id' => 0
    				);
    				$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
    			}
    			$sqlarealist = "SELECT areaid FROM ".$ecs->table('area')." WHERE AreaExchangeRateId=".$value['area_exchange_rate_id']." and areaid not in(5,10,11,12)";
    			$areaid_list = $db->getAll($sqlarealist);
    			 
    			foreach ($areaid_list as $k=>$v)
    			{
					
    				$checksql = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =".$goods_id." AND price_type='wangluo_price' AND areaid='".$v['areaid']."' and areaid_rate=".$value['area_exchange_rate_id'];
    				$countcheck = $db->getOne($checksql);
    				if($countcheck)
    				{}else
    				{
    					$price_list=array(
    							'goods_id' => $goods_id,
    							'product_sn' => 0,
    							'num' => 0,
    							'price' => $shop_price_r,
    							'price_type' => 'wangluo_price',
    							'fen_cheng' => 0,
    							'fencheng_type' => 0,
    							'areaid' => $v['areaid'],
    							'areaid_rate' => $value['area_exchange_rate_id'],
    							'price_code' => $value['symbol_left'],
    							'achievements' => 0,
    							'achievements_type' => 0,
    							'hd_id' => 0
    					);
    					$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
    				}
    			}
    			//網絡價格
    			//積分購買
    			$checksql_dengfen = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =".$goods_id." AND price_type='integral'  and areaid_rate=".$value['area_exchange_rate_id'];
    			$countcheck_dengfen = $db->getOne($checksql_dengfen);
    			if($countcheck_dengfen)
    			{}else
    			{
    				$price_list=array(
    						'goods_id' => $goods_id,
    						'product_sn' => 0,
    						'num' => 0,
    						'price' => $_POST['integral'],
    						'price_type' => 'integral',
    						'fen_cheng' => 0,
    						'fencheng_type' => 0,
    						'areaid' => 0,
    						'areaid_rate' => $value['area_exchange_rate_id'],
    						'price_code' => $value['symbol_left'],
    						'achievements' => 0,
    						'achievements_type' => 0,
    						'hd_id' => 0
    				);
    				$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
    			}
    			//等級積分數
    			$checksql_dengfen = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =".$goods_id." AND price_type='rank_integral'  and areaid_rate=".$value['area_exchange_rate_id'];
    			$countcheck_dengfen = $db->getOne($checksql_dengfen);
    			if($countcheck_dengfen)
    			{}else
    			{
    				$price_list=array(
    						'goods_id' => $goods_id,
    						'product_sn' => 0,
    						'num' => 0,
    						'price' => $rank_integral,
    						'price_type' => 'rank_integral',
    						'fen_cheng' => 0,
    						'fencheng_type' => 0,
    						'areaid' => 0,
    						'areaid_rate' => $value['area_exchange_rate_id'],
    						'price_code' => $value['symbol_left'],
    						'achievements' => 0,
    						'achievements_type' => 0,
    						'hd_id' => 0
    				);
    				$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
    			}
    			//$give_integral消費積分
    			$checksql_xiaofen = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =".$goods_id." AND price_type='give_integral'  and areaid_rate=".$value['area_exchange_rate_id'];
    			$countcheck_xiaofen = $db->getOne($checksql_xiaofen);
    			if($countcheck_xiaofen)
    			{}else 
    			{
    				$price_list=array(
    						'goods_id' => $goods_id,
    						'product_sn' => 0,
    						'num' => 0,
    						'price' => $give_integral,
    						'price_type' => 'give_integral',
    						'fen_cheng' => 0,
    						'fencheng_type' => 0,
    						'areaid' => 0,
    						'areaid_rate' => $value['area_exchange_rate_id'],
    						'price_code' => $value['symbol_left'],
    						'achievements' => 0,
    						'achievements_type' => 0,
    						'hd_id' => 0
    				);
    				$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
    			}
    			
    			/* 处理会员价格 */
    			if (isset($_POST['user_rank']) && isset($_POST['user_price']))
    			{
    				foreach ($_POST['user_rank'] as $key_u=>$value_u)
    				{	
	    				$checksql_hui = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =".$goods_id." AND price_type='user_price' AND hd_id = '".$value_u."' and areaid_rate=".$value['area_exchange_rate_id'];
	    				$countcheck_hui = $db->getOne($checksql_hui);
	    				if($countcheck_hui)
	    				{}else 
	    				{
	    					if($_POST['user_price'][$key_u] == -1)
	    					{
	    						$user_price_r = round($shop_price*$huili);
	    					}else 
	    					{
	    						$user_price_r = round($_POST['user_price'][$key_u] * $huili);
	    					}
	    					if($is_jimai)
	    					{
	    						
	    					}else 
	    					{
	    						$user_price_r = -1;
	    					}
	    					$price_list=array(
	    							'goods_id' => $goods_id,
	    							'product_sn' => 0,
	    							'num' => 0,
	    							'price' => $user_price_r,
	    							'price_type' => 'user_price',
	    							'fen_cheng' => $fen_cheng,
	    							'fencheng_type' => $fenchengtype,
	    							'areaid' => 0,
	    							'areaid_rate' => $value['area_exchange_rate_id'],
	    							'price_code' => $value['symbol_left'],
	    							'achievements' => 0,
	    							'achievements_type' => 0,
	    							'hd_id' => $value_u
	    					);
	    					$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
	    				}
    				}
    			}
				
    			//促销价
    			$checksql_cu = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =".$goods_id." AND price_type='promote_price' and areaid_rate=".$value['area_exchange_rate_id'];
    			$countcheck_cu = $db->getOne($checksql_cu);
    			if($countcheck_cu)
    			{}else 
    			{
    				if($is_promote)
    				{
	    				$price_list=array(
	    						'goods_id' => $goods_id,
	    						'product_sn' => 0,
	    						'num' => 0,
	    						'price' => $promote_price_r,
	    						'price_type' => 'promote_price',
	    						'fen_cheng' => $fen_cheng,
	    						'fencheng_type' => $fenchengtype,
	    						'areaid' => 0,
	    						'areaid_rate' => $value['area_exchange_rate_id'],
	    						'price_code' => $value['symbol_left'],
	    						'achievements' => 0,
	    						'achievements_type' => 0,
	    						'hd_id' => 0
	    				);
    				if($promote_price_r>0)
						{
							$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
						}
    				}
    				
    			}
				
    			//市场价和店售价
    			$checksql = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =".$goods_id." AND price_type='shop_price' and areaid_rate=".$value['area_exchange_rate_id'];
    			$countcheck = $db->getOne($checksql);
    			if($countcheck)
    			{
    				
    			}else 
    			{
	    			$price_list=array(
	    					'goods_id' => $goods_id,
	    					'product_sn' => 0,
	    					'num' => 0,
	    					'price' => $shop_price_r,
	    					'price_type' => 'shop_price',
	    					'fen_cheng' => $fen_cheng,
	    					'fencheng_type' => $fenchengtype,
	    					'areaid' => 0,
	    					'areaid_rate' => $value['area_exchange_rate_id'],
	    					'price_code' => $value['symbol_left'],
	    					'achievements' => 0,
	    					'achievements_type' => 0,
	    					'hd_id' => 0
	    			);
	    			if($shop_price_r>0)
	    			{
	    				$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
	    			}
	    			//$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
	    			$price_list=array(
	    					'goods_id' => $goods_id,
	    					'product_sn' => 0,
	    					'num' => 0,
	    					'price' => $market_price_r,
	    					'price_type' => 'market_price',
	    					'fen_cheng' => 0,
	    					'fencheng_type' => 0,
	    					'areaid' => 0,
	    					'areaid_rate' => $value['area_exchange_rate_id'],
	    					'price_code' => $value['symbol_left'],
	    					'achievements' => 0,
	    					'achievements_type' => 0,
	    					'hd_id' => 0
	    			);
	    			if($market_price_r>0)
	    			{
	    				$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
	    			}
    			}
				
    			$sqlarealist = "SELECT areaid FROM ".$ecs->table('area')." WHERE AreaExchangeRateId=".$value['area_exchange_rate_id']." and areaid not in(5,10,11,12)";
    			$areaid_list = $db->getAll($sqlarealist);
    			
    			foreach ($areaid_list as $k=>$v)
    			{
    				$checksql = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =".$goods_id." AND price_type='shop_price' AND areaid='".$v['areaid']."' and areaid_rate=".$value['area_exchange_rate_id'];
    				$countcheck = $db->getOne($checksql);
    				if($countcheck)
    				{}else 
    				{
	    				$price_list=array(
	    						'goods_id' => $goods_id,
	    						'product_sn' => 0,
	    						'num' => 0,
	    						'price' => $shop_price_r,
	    						'price_type' => 'shop_price',
	    						'fen_cheng' => $fen_cheng,
	    						'fencheng_type' => $fenchengtype,
	    						'areaid' => $v['areaid'],
	    						'areaid_rate' => $value['area_exchange_rate_id'],
	    						'price_code' => $value['symbol_left'],
	    						'achievements' => 0,
	    						'achievements_type' => 0,
	    						'hd_id' => 0
	    				);
	    				if($shop_price_r>0)
	    				{
	    					$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
	    				}
	    				$price_list=array(
	    						'goods_id' => $goods_id,
	    						'product_sn' => 0,
	    						'num' => 0,
	    						'price' => $market_price_r,
	    						'price_type' => 'market_price',
	    						'fen_cheng' => 0,
	    						'fencheng_type' => 0,
	    						'areaid' => $v['areaid'],
	    						'areaid_rate' => $value['area_exchange_rate_id'],
	    						'price_code' => $value['symbol_left'],
	    						'achievements' => 0,
	    						'achievements_type' => 0,
	    						'hd_id' => 0
	    				);
	    				if($market_price_r>0)
	    				{
	    					$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
	    				}
    				}
    				
    				
    				//促销价
    				$checksql_cu = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =".$goods_id." AND price_type='promote_price'  AND areaid='".$v['areaid']."' and areaid_rate=".$value['area_exchange_rate_id'];
    				$countcheck_cu = $db->getOne($checksql_cu);
    				if($countcheck_cu)
    				{}else
    				{
    					if($is_promote)
    					{
    						$price_list=array(
    								'goods_id' => $goods_id,
    								'product_sn' => 0,
    								'num' => 0,
    								'price' => $promote_price_r,
    								'price_type' => 'promote_price',
    								'fen_cheng' => $fen_cheng,
    								'fencheng_type' => $fenchengtype,
    								'areaid' => $v['areaid'],
    								'areaid_rate' => $value['area_exchange_rate_id'],
    								'price_code' => $value['symbol_left'],
    								'achievements' => 0,
    								'achievements_type' => 0,
    								'hd_id' => 0
    						);
    						if($promote_price_r>0)
    						{
    							$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
    						}
    					}
    					
    				}
    				
    				/* 处理会员价格 */
    				if (isset($_POST['user_rank']) && isset($_POST['user_price']))
    				{
    					foreach ($_POST['user_rank'] as $key_u=>$value_u)
    					{
    						$checksql_hui = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =".$goods_id." AND price_type='user_price' AND hd_id = '".$value_u."' AND areaid='".$v['areaid']."' and areaid_rate=".$value['area_exchange_rate_id'];
    						$countcheck_hui = $db->getOne($checksql_hui);
    						if($countcheck_hui)
    						{}else
    						{
    							if($_POST['user_price'][$key_u] == -1)
    							{
    								$user_price_r = round($shop_price*$huili);
    							}else
    							{
    								$user_price_r = round($_POST['user_price'][$key_u] * $huili);
    							}
    							if($is_jimai)
    							{
    									
    							}else
    							{
    								$user_price_r = -1;
    							}
    							$price_list=array(
    									'goods_id' => $goods_id,
    									'product_sn' => 0,
    									'num' => 0,
    									'price' => $user_price_r,
    									'price_type' => 'user_price',
    									'fen_cheng' => $fen_cheng,
    									'fencheng_type' => $fenchengtype,
    									'areaid' => $v['areaid'],
    									'areaid_rate' => $value['area_exchange_rate_id'],
    									'price_code' => $value['symbol_left'],
    									'achievements' => 0,
    									'achievements_type' => 0,
    									'hd_id' => $value_u
    							);
    							$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
    						}
    					}
    				}
    				//$give_integral消費積分
    				$checksql_xiaofen = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =".$goods_id." AND areaid='".$v['areaid']. "' AND price_type='give_integral'  and areaid_rate=".$value['area_exchange_rate_id'];
    				$countcheck_xiaofen = $db->getOne($checksql_xiaofen);
    				if($countcheck_xiaofen)
    				{}else
    				{
    					$price_list=array(
    							'goods_id' => $goods_id,
    							'product_sn' => 0,
    							'num' => 0,
    							'price' => $give_integral,
    							'price_type' => 'give_integral',
    							'fen_cheng' => 0,
    							'fencheng_type' => 0,
    							'areaid' => $v['areaid'],
    							'areaid_rate' => $value['area_exchange_rate_id'],
    							'price_code' => $value['symbol_left'],
    							'achievements' => 0,
    							'achievements_type' => 0,
    							'hd_id' => 0
    					);
    					$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
    				}
    				$checksql_dengfen = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =".$goods_id." AND price_type='rank_integral' AND areaid='".$v['areaid']. "' and areaid_rate=".$value['area_exchange_rate_id'];
    				$countcheck_dengfen = $db->getOne($checksql_dengfen);
    				if($countcheck_dengfen)
    				{}else
    				{
    					$price_list=array(
    							'goods_id' => $goods_id,
    							'product_sn' => 0,
    							'num' => 0,
    							'price' => $rank_integral,
    							'price_type' => 'rank_integral',
    							'fen_cheng' => 0,
    							'fencheng_type' => 0,
    							'areaid' => $v['areaid'],
    							'areaid_rate' => $value['area_exchange_rate_id'],
    							'price_code' => $value['symbol_left'],
    							'achievements' => 0,
    							'achievements_type' => 0,
    							'hd_id' => 0
    					);
    					$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
    				}
    				//積分購買
    				$checksql_dengfen = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =".$goods_id." AND price_type='integral' AND areaid='".$v['areaid']. "' and areaid_rate=".$value['area_exchange_rate_id'];
    				$countcheck_dengfen = $db->getOne($checksql_dengfen);
    				if($countcheck_dengfen)
    				{}else
    				{
    					$price_list=array(
    							'goods_id' => $goods_id,
    							'product_sn' => 0,
    							'num' => 0,
    							'price' => $_POST['integral'],
    							'price_type' => 'integral',
    							'fen_cheng' => 0,
    							'fencheng_type' => 0,
    							'areaid' => $v['areaid'],
    							'areaid_rate' => $value['area_exchange_rate_id'],
    							'price_code' => $value['symbol_left'],
    							'achievements' => 0,
    							'achievements_type' => 0,
    							'hd_id' => 0
    					);
    					$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
    				}
    				//属性
    			foreach ($goods_attr_list as $attr_id => $attr_value_list)
    			{
    				foreach ($attr_value_list as $attr_value => $info)
    				{
    					if ($info['sign'] == 'insert' )
    					{
    						$checksql_sufen = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =".$goods_id." AND price_type='attr_price' AND areaid='".$v['areaid']. "'  and areaid_rate=".$value['area_exchange_rate_id']." and hd_id='".$info['goods_attr_id']."'";
    						$countcheck_sufen = $db->getOne($checksql_sufen);
    						if($countcheck_sufen)
    						{}else 
    						{
    							$price_list=array(
    									'goods_id' => $goods_id,
    									'product_sn' => 0,
    									'num' => 0,
    									'price' => round($info['attr_price']*$huili),
    									'price_type' => 'attr_price',
    									'fen_cheng' => 0,
    									'fencheng_type' => 0,
    									'areaid' => $v['areaid'],
    									'areaid_rate' => $value['area_exchange_rate_id'],
    									'price_code' => $value['symbol_left'],
    									'achievements' => 0,
    									'achievements_type' => 0,
    									'hd_id' => $info['goods_attr_id']
    							);
    							if($info['goods_attr_id']!=0)
    							$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
    						}
    					}
    					else
    					{
    						$sql = "DELETE FROM " .$ecs->table('price_area'). " WHERE hd_id = '$info[goods_attr_id]' and goods_id='$goods_id' and areaid_rate=".$value['area_exchange_rate_id']." and areaid=0 LIMIT 1";
    						$db->query($sql);
    					}
    					
    				}
    			}
				
    			}
    		}else 
    		{
    			
    		} 
    		
    	}




    /* 记录日志 */
    if ($is_insert)
    {
        admin_log($_POST['goods_name'], 'add', 'goods');
    }
    else
    {
        admin_log('商品ID：'.$goods_id.$_POST['goods_name'], 'edit', 'goods');
    }

    

    /* 处理会员价格 */
    if (isset($_POST['user_rank']) && isset($_POST['user_price']))
    {
    	foreach ($_POST['user_price'] as $key=>$value)
    	{
    		if($value == -1&&$is_jimai)
    		{
    			$_POST['user_price'][$key] = $shop_price;
    		}
    	}
        handle_member_price($goods_id, $_POST['user_rank'], $_POST['user_price']);
        
    }

    /* 处理优惠价格 */
    if (isset($_POST['volume_number']) && isset($_POST['volume_price']))
    {
        $temp_num = array_count_values($_POST['volume_number']);
        foreach($temp_num as $v)
        {
            if ($v > 1)
            {
                sys_msg($_LANG['volume_number_continuous'], 1, array(), false);
                break;
            }
        }


        $area_string = 0;

        if($is_jimai == 1)
        {

            handle_volume_price($goods_id, $_POST['volume_number'], $_POST['volume_price'],$_POST['volume_j_fc']);
        }else
        {
            handle_volume_price($goods_id, $_POST['volume_number'], $_POST['volume_price'],0);
        }

    }

    /* 处理扩展分类 */
    if (isset($_POST['other_cat']))
    {
        handle_other_cat($goods_id, array_unique($_POST['other_cat']));
    }

    if ($is_insert)
    {
        /* 处理关联商品 */
        handle_link_goods($goods_id);

        /* 处理组合商品 */
        handle_group_goods($goods_id);

        /* 处理关联文章 */
        handle_goods_article($goods_id);
    }

 /* 重新格式化图片名称 
if(isset($goods_thumb)&&$goods_thumb!='')       
$goods_thumb = reformat_image_name_new('goods_thumb',$goods_sn,'main_thumb', $goods_id, $goods_thumb, 'thumb','','','.jpg',1);	
if(isset($goods_thumb_webp)&&$goods_thumb_webp!='')    
$goods_thumb_webp = reformat_image_name_new('goods_thumb',$goods_sn,'main_thumb', $goods_id, $goods_thumb_webp, 'thumb','','','.webp',1);
if(isset($original_img)&&$original_img!='') 
$original_img = reformat_image_name_new('goods',$goods_sn,'main_original', $goods_id, $original_img, 'source','','','.jpg',1);
if(isset($goods_img)&&$goods_img!='') 
$goods_img = reformat_image_name_new('goods',$goods_sn,'main_goods', $goods_id, $goods_img, 'goods','','','.jpg',1);
if(isset($goods_img_webp)&&$goods_img_webp!='') 
$goods_img_webp = reformat_image_name_new('goods',$goods_sn,'main_goods', $goods_id, $goods_img_webp, 'goods','','','.webp',1);


		
    if ($goods_img !== false)
    {
        $db->query("UPDATE " . $ecs->table('goods') . " SET goods_img = '$goods_img' WHERE goods_id='$goods_id'");
    }
	if ($goods_img_webp !== false)
    {
        $db->query("UPDATE " . $ecs->table('goods') . " SET goods_img_webp = '$goods_img_webp' WHERE goods_id='$goods_id'");
    }
	if ($goods_thumb_webp !== false)
	{
			$db->query("UPDATE " . $ecs->table('goods') . " SET goods_thumb_webp = '$goods_thumb_webp' WHERE goods_id='$goods_id'");
	}
    if ($original_img !== false)
    {
        $db->query("UPDATE " . $ecs->table('goods') . " SET original_img = '$original_img' WHERE goods_id='$goods_id'");
    }

    if ($goods_thumb !== false)
    {
        $db->query("UPDATE " . $ecs->table('goods') . " SET goods_thumb = '$goods_thumb' WHERE goods_id='$goods_id'");
    }
*/


    /* 如果有图片，把商品图片加入图片相册 */
    if (isset($original_img)&&$original_img!=''&&$_CFG['auto_generate_gallery'])
    {
		$sql = "select count(*) from ". $ecs->table('goods_gallery') ." where goods_id=".$goods_id;
		$img_num = $db->getOne($sql);
		$img_num = $img_num+1; //重新命名商品主圖為1
		
        /* 重新格式化图片名称 */
        if (empty($is_url_goods_img))
        {
if(isset($goods_thumb)&&$goods_thumb!='')       
$thumb_url = reformat_image_name_new('goods_thumb',$goods_sn,'gallery_thumb', $goods_id, $goods_thumb, 'thumb','','','.jpg',$img_num,0);	
if(isset($goods_thumb_webp)&&$goods_thumb_webp!='')    
$thumb_url_webp = reformat_image_name_new('goods_thumb',$goods_sn,'gallery_thumb', $goods_id, $goods_thumb_webp, 'thumb','','','.webp',$img_num,0);
if(isset($original_img)&&$original_img!='') 
$img_original = reformat_image_name_new('goods',$goods_sn,'gallery_original', $goods_id, $original_img, 'source','','','.jpg',$img_num,0);
if(isset($goods_img)&&$goods_img!='') 
$img_url = reformat_image_name_new('goods',$goods_sn,'gallery_goods', $goods_id, $goods_img, 'goods','','','.jpg',$img_num,0);
if(isset($goods_img_webp)&&$goods_img_webp!='') 
$img_url_webp = reformat_image_name_new('goods',$goods_sn,'gallery_goods', $goods_id, $goods_img_webp, 'goods','','','.webp',$img_num,0);						
        }
        else
        {
            $img_original = $url_goods_img;
            $thumb_url = $url_goods_img;
			$img_url = $url_goods_img;
        }

        
        $sql = "INSERT INTO " . $ecs->table('goods_gallery') . " (goods_id, img_url, img_desc, thumb_url, img_original,order_by,attr_value_id,alt_desc,alt_desc_en,img_url_webp,thumb_url_webp) " .
            "VALUES ('$goods_id', '$img_url', '', '$thumb_url', '$img_original',0,0,'','','$img_url_webp','$thumb_url_webp')";
        $db->query($sql);
    }
	
	
/*echo $goods_thumb;echo '<br/>';
echo $goods_thumb_webp;echo '<br/>';
echo $original_img;echo '<br/>';
echo $goods_img;echo '<br/>';
echo $goods_img_webp;echo '<br/>';die;*/
	//11111111111111111111相冊修改111111111111111111111111111111111111
    /* 处理相册图片 */
/* 处理相册图片 */

// 在调用handle_gallery_image_new之前添加调试
/* 处理相册图片 */

// 在调用handle_gallery_image_new之前添加详细的调试代码

// 在调用handle_gallery_image_new之前添加调试
// 处理新增图片
handle_gallery_image_new(
    $goods_id, 
    $_FILES['img_url'], 
    $_POST['img_desc'] ?? [], 
    $_POST['img_file'] ?? [],
    $_POST['sort_order'] ?? [],
    $_POST['new_attr_value_id'] ?? [],
    $_POST['new_alt_tag_ids'] ?? [],  // 中文标签ID数组
    $_POST['new_alt_tag_ids_en'] ?? [], // 英文标签ID数组
    $goods_sn
);

/*处理视频地址*/
$sql = "DELETE FROM " .$ecs->table('goods_video'). " WHERE goods_id = '$goods_id' ";
$db->query($sql);
if(!empty($_POST['video_title']))
{
    $video_content_list = $_POST['video_content'];
    $video_order_by = $_POST['video_orderby'];
    foreach ($_POST['video_title'] as $key=>$value)
    {
        if(!empty($video_content_list[$key]))
        {
            $sql = "INSERT INTO " . $ecs->table('goods_video') . " (goods_id, video_title, video_content,order_by) " .
                    "VALUES ('$goods_id', '$value', '$video_content_list[$key]' , '$video_order_by[$key]')";
            $db->query($sql);
        }
    }
}
/*处理视频地址*/

/* 编辑时处理相册图片描述 */
if (!$is_insert && isset($_POST['old_img_desc']))
{
    // 1. 更新图片备注
    foreach ($_POST['old_img_desc'] AS $img_id => $img_desc)
    {
        $img_id = intval($img_id);
        $img_desc = $db->escape_string(trim($img_desc));
        if ($img_id <= 0) continue;
        
        $sql = "UPDATE " . $ecs->table('goods_gallery') . " 
                SET img_desc = '$img_desc' 
                WHERE img_id = '$img_id' LIMIT 1";
        $db->query($sql);
    }

    // 2. 处理标签关联
    $relation_table = $ecs->table('goods_gallery_alt_relation');
    
    // 处理所有旧图片
    foreach ($_POST['old_img_desc'] AS $img_id => $img_desc)
    {
        $img_id = intval($img_id);
        if ($img_id <= 0) continue;
        
        // 获取中文标签（如果没有提交，则是空数组）
        $cn_tag_ids = isset($_POST['old_alt_tag_ids'][$img_id]) && is_array($_POST['old_alt_tag_ids'][$img_id]) 
                     ? $_POST['old_alt_tag_ids'][$img_id] 
                     : array();
        
        // 获取英文标签（如果没有提交，则是空数组）
        $en_tag_ids = isset($_POST['old_alt_tag_ids_en'][$img_id]) && is_array($_POST['old_alt_tag_ids_en'][$img_id]) 
                     ? $_POST['old_alt_tag_ids_en'][$img_id] 
                     : array();
        
        // 合并中英文标签，去重
        $all_tag_ids = array();
        
        // 添加中文标签
        if (is_array($cn_tag_ids) && !empty($cn_tag_ids))
        {
            foreach ($cn_tag_ids as $tag_id)
            {
                $tag_id = intval($tag_id);
                if ($tag_id > 0) $all_tag_ids[] = $tag_id;
            }
        }
        
        // 添加英文标签
        if (is_array($en_tag_ids) && !empty($en_tag_ids))
        {
            foreach ($en_tag_ids as $tag_id)
            {
                $tag_id = intval($tag_id);
                if ($tag_id > 0) $all_tag_ids[] = $tag_id;
            }
        }
        
        $all_tag_ids = array_unique($all_tag_ids);
        
        // 删除该图片所有标签关联
        $sql = "DELETE FROM {$relation_table} WHERE img_id = {$img_id}";
        $db->query($sql);
        
        // 插入合并后的标签关联
        if (!empty($all_tag_ids))
        {
            foreach ($all_tag_ids as $tag_id)
            {
                $tag_id = intval($tag_id);
                if ($tag_id <= 0) continue;
                
                $sql = "INSERT IGNORE INTO {$relation_table} 
                        (img_id, tag_id, create_time) 
                        VALUES ({$img_id}, {$tag_id}, NOW())";
                $db->query($sql);
            }
        }
    }
    
    // 3. 更新图片关联颜色属性
    foreach ($_POST['attr_value_id'] AS $img_id => $attr_value_id)
    {
        $img_id = intval($img_id);
        $attr_value_id = intval($attr_value_id);
        if ($img_id <= 0) continue;
        
        $sql = "UPDATE " . $ecs->table('goods_gallery') . " 
                SET attr_value_id = '{$attr_value_id}' 
                WHERE img_id = '{$img_id}' LIMIT 1";
        $db->query($sql);
    }
}
// --------------- 新增图片的alt标签处理（补充完整）---------------
// 假设你原有新增图片的逻辑中，已经获取到新增图片的img_id数组 $img_ids
// （注：$img_ids 需要和表单提交的new_alt_tag_ids顺序一一对应）
/*if (isset($_POST['new_alt_tag_ids']) && is_array($_POST['new_alt_tag_ids']) && !empty($img_ids)) {
    $relation_table = $ecs->table('goods_gallery_alt_relation');
    
    // 遍历每个新增的图片（按表单提交的顺序对应）
    foreach ($img_ids as $img_index => $img_id) {
        $img_id = intval($img_id);
        if ($img_id <= 0) continue;
        
        // 处理中文标签（cn）
        if (isset($_POST['new_alt_tag_ids'][$img_index]) && is_array($_POST['new_alt_tag_ids'][$img_index])) {
            foreach ($_POST['new_alt_tag_ids'][$img_index] as $tag_id) {
                $tag_id = intval($tag_id);
                if ($tag_id <= 0) continue;
                // 插入关联记录（避免重复）
                $sql = "INSERT IGNORE INTO {$relation_table} 
                        (img_id, tag_id, lang_type) 
                        VALUES ({$img_id}, {$tag_id}, 'cn')";
                $db->query($sql);
            }
        }
        
        // 处理英文标签（en）
        if (isset($_POST['new_alt_tag_ids_en'][$img_index]) && is_array($_POST['new_alt_tag_ids_en'][$img_index])) {
            foreach ($_POST['new_alt_tag_ids_en'][$img_index] as $tag_id) {
                $tag_id = intval($tag_id);
                if ($tag_id <= 0) continue;
                // 插入关联记录（避免重复）
                $sql = "INSERT IGNORE INTO {$relation_table} 
                        (img_id, tag_id, lang_type) 
                        VALUES ({$img_id}, {$tag_id}, 'en')";
                $db->query($sql);
            }
        }
    }
}*/

    /* 不保留商品原图的时候删除原图 */
    if ($proc_thumb && !$_CFG['retain_original_img'] && !empty($original_img))
    {
        $db->query("UPDATE " . $ecs->table('goods') . " SET original_img='' WHERE `goods_id`='{$goods_id}'");
        $db->query("UPDATE " . $ecs->table('goods_gallery') . " SET img_original='' WHERE `goods_id`='{$goods_id}'");
        @unlink('../' . $original_img);
        @unlink('../' . $img);
    }

    /* 记录上一次选择的分类和品牌 */
    setcookie('ECSCP[last_choose]', $catgory_id . '|' . $brand_id, gmtime() + 86400);
    /* 清空缓存 */
    clear_cache_files();

    /* 提示页面 */
    $link = array();
    $link[0] =  list_link($is_insert, $code);
    if (check_goods_specifications_exist($goods_id))
    {
        $link[1] = array('href' => 'goods.php?act=product_list&goods_id=' . $goods_id, 'text' => $_LANG['product']);
    }
    if ($code == 'virtual_card')
    {
        $link[2] = array('href' => 'virtual_card.php?act=replenish&goods_id=' . $goods_id, 'text' => $_LANG['add_replenish']);
    }
    if ($is_insert)
    {
        $link[3] = add_link($code);
    }
    $link[4] =array('href' => 'goods.php?act=add_price&goods_id=' . $goods_id, 'text' => '設置地區店鋪價格');


    //$key_array = array_keys($link);
    /* for($i=0;$i<count($link);$i++)
     {
         $key_array[]=$i;
     }
     krsort($link);
     $link = array_combine($key_array, $link);
 */

    if($bcyzk==1)
    {
    	
    	//去掉所有參與的活動
    	$sql = "UPDATE " . $ecs->table('goods') . " SET " ." volume_start_date='',volume_end_date='',promote_start_date='',promote_end_date='',is_promote=0 WHERE goods_id=".$goods_id;
    	$db->query($sql);//促銷和件數優惠
    	
    	$hd_list = array();//備份舊數據用於還原
    	$hd_list['cx']['promote_start_date'] = $promote_start_date;
    	$hd_list['cx']['promote_end_date'] = $promote_end_date;
    	$hd_list['cx']['volume_start_date'] = $volume_start_date;
    	$hd_list['cx']['volume_end_date'] = $volume_end_date;
    	$hd_list['cx']['is_promote'] = $is_promote;
    	//活動列表：
    	$sql = "select act_id,act_range_ext from ".$ecs->table('favourable_activity')." where " .gmtime()." >= start_time and ".gmtime()." <= end_time";
       	$flist = $db->getAll($sql);
       
    	$string_fa = '';
    	foreach ($flist as $key=>$value)
    	{
    		$goods_string = explode(',',$value['act_range_ext']);
    		foreach ($goods_string as $k=>$v)
    		{
    			if($v==$goods_id)//該商品有參與該活動。要去除，且要保留數據
    			{
    				unset($goods_string[$k]);
    				$string_g = implode(',', $goods_string);
    				$sql = "UPDATE ".$ecs->table('favourable_activity')." set act_range_ext='".$string_g."' where act_id=".$value['act_id'];
    				$db->query($sql);//優惠活動
    				$string_fa = $value['act_id'].','.$string_fa;
    				break;
    			}
    		}
    	}
    	
    	$hd_list['cx']['favourable_activity'] = $string_fa;//參與優惠活動的列表
    	$bc_content = serialize($hd_list);
    	//$sql = "UPDATE ".$ecs->table('goods')." SET bc_content='".$bc_content."' WHERE goods_id=".$goods_id;
    	//$db->query($sql);//備份所有活動用於備份數據
    	
    	//活動列表：
    	
    	/*///
    		$sql = "select area_exchange_rate_id from ".$ecs->table('area_exchange_rate');
    		$rateid_list = $db->getAll($sql);
    			foreach ($rateid_list as $rk=>$rv)
    			{
    				//更新价格
    				$sql = "update ".$ecs->table('price_area')." set price=(select price from ( SELECT price FROM ".$ecs->table('price_area').
    				" where goods_id=$goods_id and price_type='shop_price' and areaid=0 and areaid_rate=".$rv['area_exchange_rate_id']." limit 1) as temtable )"
    						." where goods_id=$goods_id and price_type='user_price'  and areaid_rate=".$rv['area_exchange_rate_id'];
    						$db->query($sql);
    			}
    			
    			//会员等级价格*/
    	
    	
    }else 
    {
		
    	$sql ="select bc_content from ".$ecs->table('goods')." WHERE goods_id=".$goods_id;
    	$bc_content = $db->getOne($sql);
    	$bc_content_list = unserialize($bc_content);
    	//var_dump($bc_content_list);die();
    	
    	//還原活動內容
    }
	
    sys_msg($is_insert ? $_LANG['add_goods_ok'] : $_LANG['edit_goods_ok'], 0, $link);
}
elseif ($_REQUEST['act'] == 'update_zd')
{
	$_REQUEST['act'] = 'update';
	$goods_id = $_REQUEST['goods_id'];
	$goods_t = $db->getOne("SELECT count(*) FROM ".$ecs->table('goods')." WHERE goods_id=".$goods_id);
	if(empty($goods_t)||$goods_t==0)
	{
		$goods_id = $goods_id+1;
		$link[0] = array('href' => 'http://localhost:8081/admin/goods.php?act=edit_zd&goods_id=' . $goods_id, 'text' => '設置地區店鋪價格');
	}
	// var_dump($_POST['attr_id_list'],$_POST['attr_value_list']);die();
	// var_dump( $_POST['attr_value_list']);die();
	$code = empty($_REQUEST['extension_code']) ? '' : trim($_REQUEST['extension_code']);

	/* 是否处理缩略图 */
	$proc_thumb = (isset($GLOBALS['shop_id']) && $GLOBALS['shop_id'] > 0)? false : true;
	if ($code == 'virtual_card')
	{
		admin_priv('virualcard'); // 检查权限
	}
	else
	{
		admin_priv('goods_manage'); // 检查权限
	}


	$promote_price = !empty($_POST['promote_price']) ? floatval($_POST['promote_price'] ) : 0;
	$is_promote = empty($promote_price) ? 0 : 1;
	//供应商分成  wuxurong
	$is_jimai = empty($_POST['is_jimai']) ? 0 : trim($_POST['is_jimai']);
	$fencheng = 0;
	$fenchengtype = 0;
	$promote_j_fc = 0;
	if($is_jimai == 1)
	{
		$fenchengtype = $_POST['fenchengtype'];

		$fencheng = $_POST['fen_cheng'];

		if($is_promote)
		{

			$promote_j_fc = !empty($_POST['promote_j_fc']) ? floatval($_POST['promote_j_fc'] ) : 0;

		}

	}
	//end   供应商分成

	/* 检查货号是否重复 */
	if ($_POST['goods_sn'])
	{
		$sql = "SELECT COUNT(*) FROM " . $ecs->table('goods') .
		" WHERE goods_sn = '$_POST[goods_sn]' AND is_delete = 0 AND goods_id <> '$_POST[goods_id]'";
		if ($db->getOne($sql) > 0)
		{
			sys_msg($_LANG['goods_sn_exists'], 1, array(), false);
		}
	}

	/* 检查图片：如果有错误，检查尺寸是否超过最大值；否则，检查文件类型 */
	if (isset($_FILES['goods_img']['error'])) // php 4.2 版本才支持 error
	{
		// 最大上传文件大小
		$php_maxsize = ini_get('upload_max_filesize');
		$htm_maxsize = '2M';

		// 商品图片
		if ($_FILES['goods_img']['error'] == 0)
		{
			if (!$image->check_img_type($_FILES['goods_img']['type']))
			{
				sys_msg($_LANG['invalid_goods_img'], 1, array(), false);
			}
		}
		elseif ($_FILES['goods_img']['error'] == 1)
		{
			sys_msg(sprintf($_LANG['goods_img_too_big'], $php_maxsize), 1, array(), false);
		}
		elseif ($_FILES['goods_img']['error'] == 2)
		{
			sys_msg(sprintf($_LANG['goods_img_too_big'], $htm_maxsize), 1, array(), false);
		}

		// 商品缩略图
		if (isset($_FILES['goods_thumb']))
		{
			if ($_FILES['goods_thumb']['error'] == 0)
			{
				if (!$image->check_img_type($_FILES['goods_thumb']['type']))
				{
					sys_msg($_LANG['invalid_goods_thumb'], 1, array(), false);
				}
			}
			elseif ($_FILES['goods_thumb']['error'] == 1)
			{
				sys_msg(sprintf($_LANG['goods_thumb_too_big'], $php_maxsize), 1, array(), false);
			}
			elseif ($_FILES['goods_thumb']['error'] == 2)
			{
				sys_msg(sprintf($_LANG['goods_thumb_too_big'], $htm_maxsize), 1, array(), false);
			}
		}

		// 相册图片
		foreach ($_FILES['img_url']['error'] AS $key => $value)
		{
			if ($value == 0)
			{
				if (!$image->check_img_type($_FILES['img_url']['type'][$key]))
				{
					sys_msg(sprintf($_LANG['invalid_img_url'], $key + 1), 1, array(), false);
				}
			}
			elseif ($value == 1)
			{
				sys_msg(sprintf($_LANG['img_url_too_big'], $key + 1, $php_maxsize), 1, array(), false);
			}
			elseif ($_FILES['img_url']['error'] == 2)
			{
				sys_msg(sprintf($_LANG['img_url_too_big'], $key + 1, $htm_maxsize), 1, array(), false);
			}
		}
	}
	/* 4.1版本 */
	else
	{
		// 商品图片
		if ($_FILES['goods_img']['tmp_name'] != 'none')
		{
			if (!$image->check_img_type($_FILES['goods_img']['type']))
			{

				sys_msg($_LANG['invalid_goods_img'], 1, array(), false);
			}
		}

		// 商品缩略图
		if (isset($_FILES['goods_thumb']))
		{
			if ($_FILES['goods_thumb']['tmp_name'] != 'none')
			{
				if (!$image->check_img_type($_FILES['goods_thumb']['type']))
				{
					sys_msg($_LANG['invalid_goods_thumb'], 1, array(), false);
				}
			}
		}

		// 相册图片
		foreach ($_FILES['img_url']['tmp_name'] AS $key => $value)
		{
			if ($value != 'none')
			{
				if (!$image->check_img_type($_FILES['img_url']['type'][$key]))
				{
					sys_msg(sprintf($_LANG['invalid_img_url'], $key + 1), 1, array(), false);
				}
			}
		}
	}

	/* 插入还是更新的标识 */
	$is_insert = $_REQUEST['act'] == 'insert';

	/* 处理商品图片 */
	$goods_img        = '';  // 初始化商品图片
	$goods_thumb      = '';  // 初始化商品缩略图
	$original_img     = '';  // 初始化原始图片
	$old_original_img = '';  // 初始化原始图片旧图

	// 如果上传了商品图片，相应处理
	if (($_FILES['goods_img']['tmp_name'] != '' && $_FILES['goods_img']['tmp_name'] != 'none') or (($_POST['goods_img_url'] != $_LANG['lab_picture_url'] && $_POST['goods_img_url'] != 'http://') && $is_url_goods_img = 1))
	{
		if ($_REQUEST['goods_id'] > 0)
		{
			/* 删除原来的图片文件 */
			$sql = "SELECT goods_thumb, goods_img, original_img " .
					" FROM " . $ecs->table('goods') .
					" WHERE goods_id = '$_REQUEST[goods_id]'";
			$row = $db->getRow($sql);
			if ($row['goods_thumb'] != '' && is_file('../' . $row['goods_thumb']))
			{
				@unlink('../' . $row['goods_thumb']);
			}
			if ($row['goods_img'] != '' && is_file('../' . $row['goods_img']))
			{
				@unlink('../' . $row['goods_img']);
			}
			if ($row['original_img'] != '' && is_file('../' . $row['original_img']))
			{
				/* 先不处理，以防止程序中途出错停止 */
				//$old_original_img = $row['original_img']; //记录旧图路径
			}
			/* 清除原来商品图片 */
			if ($proc_thumb === false)
			{
				get_image_path($_REQUEST[goods_id], $row['goods_img'], false, 'goods', true);
				get_image_path($_REQUEST[goods_id], $row['goods_thumb'], true, 'goods', true);
			}
		}
		
		if (empty($is_url_goods_img))
		{
			//$original_img   = $image->upload_image($_FILES['goods_img']); // 原始图片
			$original_img   = $image->upload_image($_FILES['goods_img'] ,'', '', 'webp');
		}
		elseif (copy(trim($_POST['goods_img_url']), ROOT_PATH . 'temp/' . basename($_POST['goods_img_url'])))
		{
			$original_img = 'temp/' . basename($_POST['goods_img_url']);
		}

		if ($original_img === false)
		{
			sys_msg($image->error_msg(), 1, array(), false);
		}
		$goods_img      = $original_img;   // 商品图片

		/* 复制一份相册图片 */
		/* 添加判断是否自动生成相册图片 */
		if ($_CFG['auto_generate_gallery'])
		{
			$img        = $original_img;   // 相册图片
			$pos        = strpos(basename($img), '.');
			$newname    = dirname($img) . '/' . $image->random_filename() . substr(basename($img), $pos);
			if (!copy('../' . $img, '../' . $newname))
			{
				sys_msg('fail to copy file: ' . realpath('../' . $img), 1, array(), false);
			}
			$img        = $newname;

			$gallery_img    = $img;
			$gallery_thumb  = $img;
		}

		// 如果系统支持GD，缩放商品图片，且给商品图片和相册图片加水印
		if ($proc_thumb && $image->gd_version() > 0 && $image->check_img_function($_FILES['goods_img']['type']) || $is_url_goods_img)
		{

			if (empty($is_url_goods_img))
			{
				// 如果设置大小不为0，缩放图片
				if ($_CFG['image_width'] != 0 || $_CFG['image_height'] != 0)
				{
					$goods_img = $image->make_thumb('../'. $goods_img , $GLOBALS['_CFG']['image_width'],  $GLOBALS['_CFG']['image_height']);
					if ($goods_img === false)
					{
						sys_msg($image->error_msg(), 1, array(), false);
					}
				}

				/* 添加判断是否自动生成相册图片 */
				if ($_CFG['auto_generate_gallery'])
				{
					$newname    = dirname($img) . '/' . $image->random_filename() . substr(basename($img), $pos);
					if (!copy('../' . $img, '../' . $newname))
					{
						sys_msg('fail to copy file: ' . realpath('../' . $img), 1, array(), false);
					}
					$gallery_img        = $newname;
				}

				// 加水印
				if (intval($_CFG['watermark_place']) > 0 && !empty($GLOBALS['_CFG']['watermark']))
				{
					if ($image->add_watermark('../'.$goods_img,'',$GLOBALS['_CFG']['watermark'], $GLOBALS['_CFG']['watermark_place'], $GLOBALS['_CFG']['watermark_alpha']) === false)
					{
						sys_msg($image->error_msg(), 1, array(), false);
					}
					/* 添加判断是否自动生成相册图片 */
					if ($_CFG['auto_generate_gallery'])
					{
						if ($image->add_watermark('../'. $gallery_img,'',$GLOBALS['_CFG']['watermark'], $GLOBALS['_CFG']['watermark_place'], $GLOBALS['_CFG']['watermark_alpha']) === false)
						{
							sys_msg($image->error_msg(), 1, array(), false);
						}
					}
				}
			}

			// 相册缩略图
			/* 添加判断是否自动生成相册图片 */
			if ($_CFG['auto_generate_gallery'])
			{
				if ($_CFG['thumb_width'] != 0 || $_CFG['thumb_height'] != 0)
				{
					$gallery_thumb = $image->make_thumb('../' . $img, $GLOBALS['_CFG']['thumb_width'],  $GLOBALS['_CFG']['thumb_height']);
					if ($gallery_thumb === false)
					{
						sys_msg($image->error_msg(), 1, array(), false);
					}
				}
			}
		}
		/* 取消该原图复制流程 */
		// else
		// {
		//     /* 复制一份原图 */
		//     $pos        = strpos(basename($img), '.');
		//     $gallery_img = dirname($img) . '/' . $image->random_filename() . // substr(basename($img), $pos);
		//     if (!copy('../' . $img, '../' . $gallery_img))
		//     {
		//         sys_msg('fail to copy file: ' . realpath('../' . $img), 1, array(), false);
		//     }
		//     $gallery_thumb = '';
		// }
	}


	// 是否上传商品缩略图
	if (isset($_FILES['goods_thumb']) && $_FILES['goods_thumb']['tmp_name'] != '' &&
	isset($_FILES['goods_thumb']['tmp_name']) &&$_FILES['goods_thumb']['tmp_name'] != 'none')
	{
		// 上传了，直接使用，原始大小
		//$goods_thumb = $image->upload_image($_FILES['goods_thumb']);
		$goods_thumb = $image->upload_image($_FILES['goods_thumb'] ,'', '', 'webp');
		if ($goods_thumb === false)
		{
			sys_msg($image->error_msg(), 1, array(), false);
		}
	}
	else
	{
		// 未上传，如果自动选择生成，且上传了商品图片，生成所略图
		if ($proc_thumb && isset($_POST['auto_thumb']) && !empty($original_img))
		{
			// 如果设置缩略图大小不为0，生成缩略图
			if ($_CFG['thumb_width'] != 0 || $_CFG['thumb_height'] != 0)
			{
				$goods_thumb = $image->make_thumb('../' . $original_img, $GLOBALS['_CFG']['thumb_width'],  $GLOBALS['_CFG']['thumb_height']);
				if ($goods_thumb === false)
				{
					sys_msg($image->error_msg(), 1, array(), false);
				}
			}
			else
			{
				$goods_thumb = $original_img;
			}
		}
	}


	/* 删除下载的外链原图 */
	if (!empty($is_url_goods_img))
	{
		unlink(ROOT_PATH . $original_img);
		empty($newname) || unlink(ROOT_PATH . $newname);
		$url_goods_img = $goods_img = $original_img = htmlspecialchars(trim($_POST['goods_img_url']));
	}

	$suppliers_id = isset($_POST['suppliers_id']) ? intval($_POST['suppliers_id']) : '0';//供應商ID
	/* 如果没有输入商品货号则自动生成一个商品货号 */
	if (empty($_POST['goods_sn']))
	{
		$max_id     = $is_insert ? $db->getOne("SELECT MAX(goods_id) + 1 FROM ".$ecs->table('goods')) : $_REQUEST['goods_id'];
		$goods_sn   = generate_goods_sn_code($max_id,$suppliers_id);

	}
	else
	{
		if($_POST['is_bao']){  //是否重新生成
			$goods_sn   = generate_goods_sn_code($_REQUEST['goods_id'],$suppliers_id);
			generate_all_code($_POST['goods_id'],$_POST['suppliers_id'],$_POST['country_id']);
		}else{
			$goods_sn=$_REQUEST['goods_sn'];
		}
	}

	/* 处理商品数据 */
	$shop_price = !empty($_POST['shop_price']) ? $_POST['shop_price'] : 0;
	$market_price = !empty($_POST['market_price']) ? $_POST['market_price'] : 0;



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

	$js_yd = '';
    if(isset($_POST['js_yd']))
    {
        $js_yd = implode(',',$_POST['js_yd']);
    }

    $promote_start_date = ($is_promote && !empty($_POST['promote_start_date'])) ? local_strtotime($_POST['promote_start_date']) : 0;
    $promote_end_date = ($is_promote && !empty($_POST['promote_end_date'])) ? local_strtotime($_POST['promote_end_date']) : 0;
    //数量优惠日期
    $volume_start_date = !empty($_POST['volume_start_date']) ? local_strtotime($_POST['volume_start_date']) : 0;
    $volume_end_date = !empty($_POST['volume_end_date']) ? local_strtotime($_POST['volume_end_date']) : 0;

    $on_sale_time = gmtime();

    $jian_ge = isset($_POST['jian_ge']) ? intval($_POST['jian_ge']) : 30;

    $goods_weight = !empty($_POST['goods_weight']) ? $_POST['goods_weight'] * $_POST['weight_unit'] : 0;
    $fuwu = isset($_POST['fuwu']) ? 1 : 0;
    $dl_goods = isset($_POST['dl_goods']) ? 1 : 0;
    $is_kc_number = isset($_POST['is_kc_number']) ? 1 : 0;
    $is_best = isset($_POST['is_best']) ? 1 : 0;
    $bcyzk = isset($_POST['bcyzk']) ? 1 : 0;
    $is_new = isset($_POST['is_new']) ? 1 : 0;
    $is_hot = isset($_POST['is_hot']) ? 1 : 0;
    $is_on_sale = isset($_POST['is_on_sale']) ? 1 : 0;
    $is_alone_sale = isset($_POST['is_alone_sale']) ? 1 : 0;
    $is_shipping = isset($_POST['is_shipping']) ? 1 : 0;
    $goods_number = isset($_POST['goods_number']) ? $_POST['goods_number'] : 0;
    $warn_number = isset($_POST['warn_number']) ? $_POST['warn_number'] : 0;
    $goods_type = isset($_POST['goods_type']) ? $_POST['goods_type'] : 0;
    $goods_type_search = isset($_POST['goods_type_search']) ? $_POST['goods_type_search'] : 0;
    $give_integral = isset($_POST['give_integral']) ? intval($_POST['give_integral']) : '-1';
    $rank_integral = isset($_POST['rank_integral']) ? intval($_POST['rank_integral']) : '-1';

    $country_id = isset($_POST['country_id']) ? intval($_POST['country_id']) : '0';//國家ID
    $goods_name_style = $_POST['goods_name_color'] . '+' . $_POST['goods_name_style'];

    $catgory_id = empty($_POST['cat_id']) ? '' : intval($_POST['cat_id']);
    $brand_id = empty($_POST['brand_id']) ? '' : intval($_POST['brand_id']);

    $is_jimai = $is_jimai;
    $fen_cheng = $fencheng;
    $goods_thumb = (empty($goods_thumb) && !empty($_POST['goods_thumb_url']) && goods_parse_url($_POST['goods_thumb_url'])) ? htmlspecialchars(trim($_POST['goods_thumb_url'])) : $goods_thumb;
    $goods_thumb = (empty($goods_thumb) && isset($_POST['auto_thumb']))? $goods_img : $goods_thumb;
    $online_sale_z = isset($_POST['online_sale_z']) ? 1 : 0;
    $zb_goods = isset($_POST['zb_goods']) ? 1 : 0;
    //服务提成
    $jsr_fc = $_POST['jsr_fc'];
    $fwr_fc = $_POST['fwr_fc'];
    $xsr_fc = $_POST['xsr_fc'];
    $wcfw_fc = $_POST['wcfw_fc'];
   	if(strstr($jsr_fc,"%"))
   	{
   		$jsr_fc = intval($jsr_fc)/100;
   	}
   	if(strstr($fwr_fc,"%"))
   	{
   		$fwr_fc = intval($fwr_fc)/100;
   	}
   	if(strstr($xsr_fc,"%"))
   	{
   		$xsr_fc = intval($xsr_fc)/100;
   	}
   	if(strstr($wcfw_fc,"%"))
   	{
   		$wcfw_fc = intval($wcfw_fc)/100;
   	}
   	
    //服务提成

    //替换高度

    $_POST['goods_desc'] =str_replace('height=\"476\"', 'height=\"580\"', $_POST['goods_desc']);
    
    
    if($_POST['cm_img_url']!='http://')
    {
    	//$cm_img   = $image->upload_image($_FILES['cm_img']); // 原始图片
		$tt = $_FILES['cm_img'];
		$original_extension = strtolower(pathinfo($tt['name'], PATHINFO_EXTENSION));

// 根据原始文件类型决定转换顺序
if ($original_extension === 'webp') {
	$cm_img   = $image->upload_image($tt ,'', '', 'jpg'); // 原始图片 格式转换
		$cm_img_webp   = $image->upload_image($tt ,'', '', 'webp'); // 原始图片 格式转换
}else
{
	$cm_img_webp   = $image->upload_image($tt ,'', '', 'webp'); // 原始图片 格式转换
	$cm_img   = $image->upload_image($tt ,'', '', 'jpg'); // 原始图片 格式转换
		
}
		
    }else 
    {
    	$cm_img = $_POST['cm_img_url'];
		$cm_img_webp = $_POST['cm_img_url'];
    }
    
    $inser_t = 0;
	/* 入库 */
	if ($is_insert)
	{
		$inser_t = 1;
		if(isset($_POST['goods_name']))
			{
				$_POST['goods_name'] = addslashes($_POST['goods_name']);
			}
		if(isset($_POST['goods_name_en']))
			{
				$_POST['goods_name_en'] = addslashes($_POST['goods_name_en']);
			}
		if(isset($goods_img_alt))
			{
				$goods_img_alt = addslashes($goods_img_alt);
			}
		if(isset($goods_img_alt_en))
			{
				$goods_img_alt_en = addslashes($goods_img_alt_en);
			}
		if(isset($cm_img_alt))
			{
				$cm_img_alt = addslashes($cm_img_alt);
			}
		if(isset($_POST['keywords']))
			{
				$_POST['keywords'] = addslashes($_POST['keywords']);
			}
		if(isset($_POST['keywords_en']))
			{
				$_POST['keywords_en'] = addslashes($_POST['keywords_en']);
			}
		if(isset($_POST['goods_brief']))
			{
				$_POST['goods_brief'] = addslashes($_POST['goods_brief']);
			}
		if(isset($_POST['goods_brief_en']))
			{
				$_POST['goods_brief_en'] = addslashes($_POST['goods_brief_en']);
			}
		if ($code == '')
        {
            $sql = "INSERT INTO " . $ecs->table('goods') . " (goods_name, goods_name_style, goods_sn, goods_name_en," .
                "cat_id, brand_id, shop_price, market_price, is_promote, promote_price, " .
                "promote_start_date, promote_end_date, goods_img, goods_thumb, original_img, keywords, goods_brief, goods_brief_en, " .
                "seller_note, goods_weight, goods_number, warn_number, integral, give_integral, is_best, is_new, is_hot, " .
                "is_on_sale, is_alone_sale, is_shipping, goods_desc,goods_desc_en, add_time, last_update, goods_type, goods_type_search, rank_integral, suppliers_id,country_id,is_jimai,fen_cheng,fencheng_type,area_shop_price,promote_j_fc,cm_img,volume_start_date,volume_end_date,fuwu,jsr_fc,fwr_fc,xsr_fc,wcfw_fc,dl_goods,js_yd,is_kc_number,on_sale_time,jian_ge,online_sale_z,zb_goods,bcyzk)" .
                "VALUES ('$_POST[goods_name]', '$goods_name_style', '$goods_sn','$_POST[goods_name_en]', '$catgory_id', " .
                "'$brand_id', '$shop_price', '$market_price', '$is_promote','$promote_price', ".
                "'$promote_start_date', '$promote_end_date', '$goods_img', '$goods_thumb', '$original_img', ".
                "'$_POST[keywords]', '$_POST[goods_brief]','$_POST[goods_brief_en]', '$_POST[seller_note]', '$goods_weight', '$goods_number',".
                " '$warn_number', '$_POST[integral]', '$give_integral', '$is_best', '$is_new', '$is_hot', '$is_on_sale', '$is_alone_sale', $is_shipping, ".
                " '$_POST[goods_desc]','$_POST[goods_desc_en]', '" . gmtime() . "', '". gmtime() ."', '$goods_type', '$goods_type_search', '$rank_integral', '$suppliers_id','$country_id','$is_jimai','$fen_cheng','$fenchengtype','$area_shop_price','$promote_j_fc','$cm_img','$volume_start_date', '$volume_end_date','$fuwu','$jsr_fc','$fwr_fc','$xsr_fc','$wcfw_fc','$dl_goods','$js_yd','$is_kc_number','$on_sale_time','$jian_ge',$online_sale_z,$zb_goods,$bcyzk)";
        }
        else
        {
            $sql = "INSERT INTO " . $ecs->table('goods') . " (goods_name, goods_name_style, goods_sn, goods_name_en," .
                "cat_id, brand_id, shop_price, market_price, is_promote, promote_price, " .
                "promote_start_date, promote_end_date, goods_img, goods_thumb, original_img, keywords, goods_brief, goods_brief_en, " .
                "seller_note, goods_weight, goods_number, warn_number, integral, give_integral, is_best, is_new, is_hot, is_real, " .
                "is_on_sale, is_alone_sale, is_shipping, goods_desc,goods_desc_en, add_time, last_update, goods_type, goods_type_search, extension_code, rank_integral,is_jimai,fen_cheng,fencheng_type,area_shop_price,promote_j_fc,cm_img,volume_start_date,volume_end_date,fuwu,jsr_fc,fwr_fc,xsr_fc,wcfw_fc,dl_goods,js_yd,is_kc_number,on_sale_time,jian_ge,online_sale_z,zb_goods,bcyzk)" .
                "VALUES ('$_POST[goods_name]', '$goods_name_style', '$goods_sn','$_POST[goods_name_en]', '$catgory_id', " .
                "'$brand_id', '$shop_price', '$market_price', '$is_promote','$promote_price', ".
                "'$promote_start_date', '$promote_end_date', '$goods_img', '$goods_thumb', '$original_img', ".
                "'$_POST[keywords]', '$_POST[goods_brief]', '$_POST[goods_brief_en]', '$_POST[seller_note]', '$goods_weight', '$goods_number',".
                " '$warn_number', '$_POST[integral]', '$give_integral', '$is_best', '$is_new', '$is_hot', 0, '$is_on_sale', '$is_alone_sale', $is_shipping, ".
                " '$_POST[goods_desc]','$_POST[goods_desc_en]', '" . gmtime() . "', '". gmtime() ."', '$goods_type', '$goods_type_search', '$code', '$rank_integral','$is_jimai','$fen_cheng','$fenchengtype','$area_shop_price','$promote_j_fc','$cm_img','$volume_start_date', '$volume_end_date','$fuwu','$jsr_fc','$fwr_fc','$xsr_fc','$wcfw_fc','$dl_goods','$js_yd','$is_kc_number','$on_sale_time','$jian_ge',$online_sale_z,$zb_goods,$bcyzk)";
        }


	}
	else
	{
		/* 如果有上传图片，删除原来的商品图 */
		$sql = "SELECT goods_thumb, goods_img, original_img " .
				" FROM " . $ecs->table('goods') .
				" WHERE goods_id = '$_REQUEST[goods_id]'";
		$row = $db->getRow($sql);
		if ($proc_thumb && $goods_img && $row['goods_img'] && !goods_parse_url($row['goods_img']))
		{
			@unlink(ROOT_PATH . $row['goods_img']);
			@unlink(ROOT_PATH . $row['original_img']);
		}

		if ($proc_thumb && $goods_thumb && $row['goods_thumb'] && !goods_parse_url($row['goods_thumb']))
		{
			@unlink(ROOT_PATH . $row['goods_thumb']);
		}
if(isset($_POST['goods_name']))
			{
				$_POST['goods_name'] = addslashes($_POST['goods_name']);
			}
		if(isset($_POST['goods_name_en']))
			{
				$_POST['goods_name_en'] = addslashes($_POST['goods_name_en']);
			}
		if(isset($goods_img_alt))
			{
				$goods_img_alt = addslashes($goods_img_alt);
			}
		if(isset($goods_img_alt_en))
			{
				$goods_img_alt_en = addslashes($goods_img_alt_en);
			}
		if(isset($cm_img_alt))
			{
				$cm_img_alt = addslashes($cm_img_alt);
			}
		if(isset($_POST['keywords']))
			{
				$_POST['keywords'] = addslashes($_POST['keywords']);
			}
		if(isset($_POST['keywords_en']))
			{
				$_POST['keywords_en'] = addslashes($_POST['keywords_en']);
			}
		if(isset($_POST['goods_brief']))
			{
				$_POST['goods_brief'] = addslashes($_POST['goods_brief']);
			}
		if(isset($_POST['goods_brief_en']))
			{
				$_POST['goods_brief_en'] = addslashes($_POST['goods_brief_en']);
			}
		$sql = "UPDATE " . $ecs->table('goods') . " SET " .
				"goods_name = '$_POST[goods_name]', " .
				"goods_name_style = '$goods_name_style', " .
				"goods_sn = '$goods_sn', " .
				"cat_id = '$catgory_id', " .
				"brand_id = '$brand_id', " .
				"shop_price = '$shop_price', " .
				"market_price = '$market_price', " .
				"is_promote = '$is_promote', " .
				"promote_price = '$promote_price', " .
				"is_jimai = '$is_jimai', ".
				"fen_cheng = '$fen_cheng', ".
				"promote_j_fc = '$promote_j_fc',".
				"area_shop_price = '$area_shop_price', ".
				"fencheng_type = '$fenchengtype', ".
				"promote_start_date = '$promote_start_date', " .
				"suppliers_id = '$suppliers_id', " .
				"country_id = '$country_id', " .
				"cm_img = '$cm_img', " .
				"promote_end_date = '$promote_end_date', ";

				/* 如果有上传图片，需要更新数据库 */
				if ($goods_img)
				{
				$sql .= "goods_img = '$goods_img', original_img = '$original_img', ";
				}
				if ($goods_thumb)
				{
				$sql .= "goods_thumb = '$goods_thumb', ";
				}
				if ($code != '')
				{
				$sql .= "is_real=0, extension_code='$code', ";
				}
					$sql .= "keywords = '$_POST[keywords]', " .
					"goods_brief = '$_POST[goods_brief]', " .
					"seller_note = '$_POST[seller_note]', " .
					"goods_weight = '$goods_weight'," .
					"goods_number = '$goods_number', " .
					"warn_number = '$warn_number', " .
					"integral = '$_POST[integral]', " .
					"give_integral = '$give_integral', " .
					"rank_integral = '$rank_integral', " .
					"is_best = '$is_best', " .
					"is_new = '$is_new', " .
					"is_hot = '$is_hot', " .
					"is_on_sale = '$is_on_sale', " .
					"is_alone_sale = '$is_alone_sale', " .
					"is_shipping = '$is_shipping', " .
					"goods_desc = '$_POST[goods_desc]', " .
					"last_update = '". gmtime() ."', ".
					"goods_type = '$goods_type' " .
					"WHERE goods_id = '$_REQUEST[goods_id]' LIMIT 1";
	}

	$db->query($sql);

	/* 商品编号 */
    $goods_id = $is_insert ? $db->insert_id() : $_REQUEST['goods_id'];
	
	
	// 处理商品标签
if (isset($_POST['tag_ids']) && is_array($_POST['tag_ids'])) {
    // 先删除该商品的所有标签
    $sql = "DELETE FROM " . $ecs->table('goods_tag') . " 
            WHERE goods_id = '" . $goods_id . "'";
    $db->query($sql);
    
    // 插入新选择的标签
    foreach ($_POST['tag_ids'] as $tag_id) {
        $tag_id = intval($tag_id);
        if ($tag_id > 0) {
            $sql = "INSERT INTO " . $ecs->table('goods_tag') . " 
                    (tag_id, goods_id, created_at) 
                    VALUES ('$tag_id', '$goods_id', NOW())";
            $db->query($sql);
        }
    }
    
    // 更新标签使用计数
    $sql = "UPDATE " . $ecs->table('tag') . " AS t 
            SET t.use_count = (
                SELECT COUNT(*) FROM " . $ecs->table('goods_tag') . " 
                WHERE tag_id = t.tag_id
            )";
    $db->query($sql);
}
	
	
    /* 处理属性 */
    if ((isset($_POST['attr_id_list']) && isset($_POST['attr_value_list'])) || (empty($_POST['attr_id_list']) && empty($_POST['attr_value_list'])))
    {
    // 取得原有的属性值
    $goods_attr_list = array();

    $keywords_arr = explode(" ", $_POST['keywords']);

    		$keywords_arr = array_flip($keywords_arr);
    		if (isset($keywords_arr['']))
    		{
    		unset($keywords_arr['']);
					}

					$sql = "SELECT attr_id, attr_index FROM " . $ecs->table('attribute') . " WHERE cat_id = '$goods_type'";

					$attr_res = $db->query($sql);

					$attr_list = array();

					while ($row = $db->fetchRow($attr_res))
    	{
    		$attr_list[$row['attr_id']] = $row['attr_index'];
					}

							$sql = "SELECT g.*, a.attr_type
							FROM " . $ecs->table('goods_attr') . " AS g
							LEFT JOIN " . $ecs->table('attribute') . " AS a
								ON a.attr_id = g.attr_id
								WHERE g.goods_id = '$goods_id'";

								$res = $db->query($sql);
    	while ($row = $db->fetchRow($res))
    	{
    		$goods_attr_list[$row['attr_id']][$row['attr_value']] = array('sign' => 'delete', 'goods_attr_id' => $row['goods_attr_id']);
					}
    				// 循环现有的，根据原有的做相应处理
    				if(isset($_POST['attr_id_list']))
    		{
    		//判断货品表有没有，有的话判断属性条数  long
    		$sql="select count(*) from ".$ecs->table('products') ." where goods_id = ".$goods_id;
    		$i=0;
    		if($db->getOne($sql)){
    				$att_id = array();
    				$at_id = array();
    				foreach($goods_attr_list as $k=>$value){
    					$at_id[]=$k;
    				}
    			foreach ($_POST['attr_id_list'] AS $key => $attr_id){
    					$att_value = $_POST['attr_value_list'][$key];
    					$panduan_type = $db->getOne(" SELECT attr_type  FROM ".$ecs->table('attribute')." WHERE attr_id='".$attr_id."'");

    					if (!empty($att_value) && $panduan_type==1){


    					$att_id[]=intval($attr_id);
    					}

    					}
    					foreach ($at_id as $k=>$v)
    					{
    				$panduan_type = $db->getOne(" SELECT attr_type  FROM ".$ecs->table('attribute')." WHERE attr_id='".$v."'");
    				if( $panduan_type!=1)
    						{
    							unset($at_id[$k]);
    					}
    					}
    					$att_id=array_unique($att_id);

    					if(count($att_id)==count($at_id)){
    				$a=array_diff($att_id,$at_id);
    						if($a){
    						$i=1;
    						}
    						}else{
    						$i=1;
    						}
    						}
    						if($i){
    						sys_msg('该商品的货品已有库存，请清空货品再操作！', 1, array(), false);
    					}else{
    					foreach ($_POST['attr_id_list'] AS $key => $attr_id)
    						{
    						$attr_value = $_POST['attr_value_list'][$key];
    						$attr_price = $_POST['attr_price_list'][$key];
    						if (!empty($attr_value))
    							{
    							if (isset($goods_attr_list[$attr_id][$attr_value]))
    					{
    					// 如果原来有，标记为更新
    							$goods_attr_list[$attr_id][$attr_value]['sign'] = 'update';
    							$goods_attr_list[$attr_id][$attr_value]['attr_price'] = $attr_price;
    							}
    							else
    							{
    								// 如果原来没有，标记为新增
    								$goods_attr_list[$attr_id][$attr_value]['sign'] = 'insert';
    								$goods_attr_list[$attr_id][$attr_value]['attr_price'] = $attr_price;
    							}
    							$val_arr = explode(' ', $attr_value);
    							foreach ($val_arr AS $k => $v)
    							{
    								if (!isset($keywords_arr[$v]) && $attr_list[$attr_id] == "1")
    								{
    								$keywords_arr[$v] = $v;
    					}
    							}
    							}
    							}
    							}
    							}
    							$keywords = join(' ', array_flip($keywords_arr));

    							$sql = "UPDATE " .$ecs->table('goods'). " SET keywords = '$keywords' WHERE goods_id = '$goods_id' LIMIT 1";

    							$db->query($sql);

    							/* 插入、更新、删除数据 */
    									foreach ($goods_attr_list as $attr_id => $attr_value_list)
    									{
    									foreach ($attr_value_list as $attr_value => $info)
    									{
    									if ($info['sign'] == 'insert')
    									{
    										$sql = "INSERT INTO " .$ecs->table('goods_attr'). " (attr_id, goods_id, attr_value, attr_price)".
    										"VALUES ('$attr_id', '$goods_id', '$attr_value', '$info[attr_price]')";
    			}
    			elseif ($info['sign'] == 'update')
    			{
    					$sql = "UPDATE " .$ecs->table('goods_attr'). " SET attr_price = '$info[attr_price]' WHERE goods_attr_id = '$info[goods_attr_id]' LIMIT 1";
    										}
    										else
    										{
    											$sql = "DELETE FROM " .$ecs->table('goods_attr'). " WHERE goods_attr_id = '$info[goods_attr_id]' LIMIT 1";
    										}
    										$db->query($sql);
    										}
    										}
    										}

    										//判断第一次插入数据默认地区和店铺的价格

    										$sql = "SELECT area_exchange_rate_id , symbol_left FROM ".$ecs->table('currencies') ." WHERE area_exchange_rate_id!=0 and area_exchange_rate_id is not null and default_currency=1";
    	$area_ratelist = $db->getAll($sql);
    	 
    	foreach ($area_ratelist as $key=>$value)
    	{
    	$huili = $db->getOne("SELECT rate FROM ".$ecs->table('currencies')." WHERE symbol_left='".$value['symbol_left']."' and area_exchange_rate_id = 0");

    		if(!empty($huili))
					{
					$shop_price_r = round($shop_price*$huili);
					$market_price_r = $shop_price_r+$shop_price_r*0.3;
					$promote_price_r = round($promote_price*$huili);
					 
					if($is_jimai)
					{
					if($fenchengtype == 1)
					{
					$fen_cheng_r = round($fen_cheng * $huili);
					}
					}
					 
					$checksql_sufen1 = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =".$goods_id." AND price_type='attr_price' and areaid=0  and areaid_rate=".$value['area_exchange_rate_id']." and hd_id='".$info[goods_attr_id]."'";
					 
					$countcheck_sufen1 = $db->getOne($checksql_sufen1);
					if($countcheck_sufen1)
					{}else
					{
					$inser_t =1;
					}
					if($inser_t)
					{
					 
					// 取得原有的属性值
					$goods_attr_list = array();

					$keywords_arr = explode(" ", $_POST['keywords']);

					$keywords_arr = array_flip($keywords_arr);
					if (isset($keywords_arr['']))
					{
					unset($keywords_arr['']);
					}

					$sql = "SELECT attr_id, attr_index FROM " . $ecs->table('attribute') . " WHERE cat_id = '$goods_type'";

    	$attr_res = $db->query($sql);

    	$attr_list = array();

    	while ($row = $db->fetchRow($attr_res))
    	{
    	$attr_list[$row['attr_id']] = $row['attr_index'];
					}

					$sql = "SELECT g.*, a.attr_type
					FROM " . $ecs->table('goods_attr') . " AS g
    	LEFT JOIN " . $ecs->table('attribute') . " AS a
    			ON a.attr_id = g.attr_id
    			WHERE g.goods_id = '$goods_id'";

    	$res = $db->query($sql);
    	while ($row = $db->fetchRow($res))
    	{
    			$goods_attr_list[$row['attr_id']][$row['attr_value']] = array('sign' => 'delete', 'goods_attr_id' => $row['goods_attr_id']);
					}
					// 循环现有的，根据原有的做相应处理
    		if(isset($_POST['attr_id_list']))
    		{
    			//判断货品表有没有，有的话判断属性条数  long
    			$sql="select count(*) from ".$ecs->table('products') ." where goods_id = ".$goods_id;
    			$i=0;
    					if($db->getOne($sql)){
    			$att_id = array();
    			$at_id = array();
    			foreach($goods_attr_list as $k=>$value1){
    			$at_id[]=$k;
    		}
    		foreach ($_POST['attr_id_list'] AS $key => $attr_id){
    		$att_value = $_POST['attr_value_list'][$key];
    		$panduan_type = $db->getOne(" SELECT attr_type  FROM ".$ecs->table('attribute')." WHERE attr_id='".$attr_id."'");

    		if (!empty($att_value) && $panduan_type==1){


    		$att_id[]=intval($attr_id);
    		}

    		}
    		foreach ($at_id as $k=>$v)
    		{
    				$panduan_type = $db->getOne(" SELECT attr_type  FROM ".$ecs->table('attribute')." WHERE attr_id='".$v."'");
    				if( $panduan_type!=1)
    				{
    				unset($at_id[$k]);
    				}
    				}
    				$att_id=array_unique($att_id);

    				if(count($att_id)==count($at_id)){
    					$a=array_diff($att_id,$at_id);
    					if($a){
    						$i=1;
    					}
    					}else{
    					$i=1;
    		}
    		}
    					if($i){
    					//sys_msg('该商品的货品已有库存，请清空货品再操作！', 1, array(), false);
    					}else{
    					foreach ($_POST['attr_id_list'] AS $key => $attr_id)
    					{
    					$attr_value = $_POST['attr_value_list'][$key];
    						$attr_price = $_POST['attr_price_list'][$key];
    						if (!empty($attr_value))
					{
					if (isset($goods_attr_list[$attr_id][$attr_value]))
					{
					// 如果原来有，标记为更新
					$goods_attr_list[$attr_id][$attr_value]['sign'] = 'update';
					$goods_attr_list[$attr_id][$attr_value]['attr_price'] = $attr_price;
					}
					else
						{
							// 如果原来没有，标记为新增
							$goods_attr_list[$attr_id][$attr_value]['sign'] = 'insert';
							$goods_attr_list[$attr_id][$attr_value]['attr_price'] = $attr_price;
						}
						$val_arr = explode(' ', $attr_value);
							foreach ($val_arr AS $k => $v)
							{
							if (!isset($keywords_arr[$v]) && $attr_list[$attr_id] == "1")
					{
							$keywords_arr[$v] = $v;
						}
					}
					}
					}
					}
					}
    					}
    					 
    					//属性
    					foreach ($goods_attr_list as $attr_id => $attr_value_list)
    					{
    					foreach ($attr_value_list as $attr_value => $info)
    					{
    					if ($info['sign'] == 'insert' ||$info['sign'] == 'update')
    					{
    					$checksql_sufen = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =".$goods_id." AND price_type='attr_price' and areaid=0  and areaid_rate=".$value['area_exchange_rate_id']." and hd_id='".$info[goods_attr_id]."'";

    					$countcheck_sufen = $db->getOne($checksql_sufen);
    							if($countcheck_sufen)
    						{}else
    						{
    							$price_list=array(
    									'goods_id' => $goods_id,
    									'product_sn' => 0,
    					'num' => 0,
    					'price' => round($info[attr_price]*$huili),
    					'price_type' => 'attr_price',
    					'fen_cheng' => 0,
    						'fencheng_type' => 0,
    						'areaid' => 0,
    						'areaid_rate' => $value['area_exchange_rate_id'],
    						'price_code' => $value['symbol_left'],
    						'achievements' => 0,
    						'achievements_type' => 0,
    								'hd_id' => $info[goods_attr_id]
    					);
    					if($info[goods_attr_id]!=0)
    							$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
    					}
    					}
    					else
    					{
    						$sql = "DELETE FROM " .$ecs->table('price_area'). " WHERE hd_id = '$info[goods_attr_id]' and goods_id='$goods_id' and areaid_rate=".$value['area_exchange_rate_id']." and areaid=0 LIMIT 1";
    						$db->query($sql);
    					}
    						
    					}
    					}
    						//積分購買
    			$checksql_dengfen = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =".$goods_id." AND price_type='integral'  and areaid_rate=".$value['area_exchange_rate_id'];
    						$countcheck_dengfen = $db->getOne($checksql_dengfen);
    						if($countcheck_dengfen)
    						{}else
    			{
    							$price_list=array(
    						'goods_id' => $goods_id,
    						'product_sn' => 0,
    								'num' => 0,
    										'price' => $_POST[integral],
    										'price_type' => 'integral',
    										'fen_cheng' => 0,
    										'fencheng_type' => 0,
    										'areaid' => 0,
    										'areaid_rate' => $value['area_exchange_rate_id'],
    										'price_code' => $value['symbol_left'],
    												'achievements' => 0,
    														'achievements_type' => 0,
    														'hd_id' => 0
    										);
    												$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
    										}
    														//等級積分數
    														$checksql_dengfen = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =".$goods_id." AND price_type='rank_integral'  and areaid_rate=".$value['area_exchange_rate_id'];
    			$countcheck_dengfen = $db->getOne($checksql_dengfen);
    			if($countcheck_dengfen)
    			{}else
    			{
    					$price_list=array(
    							'goods_id' => $goods_id,
    							'product_sn' => 0,
    							'num' => 0,
    							'price' => $rank_integral,
    								'price_type' => 'rank_integral',
    								'fen_cheng' => 0,
    										'fencheng_type' => 0,
    										'areaid' => 0,
    										'areaid_rate' => $value['area_exchange_rate_id'],
    												'price_code' => $value['symbol_left'],
    												'achievements' => 0,
    														'achievements_type' => 0,
    														'hd_id' => 0
    				);
    				$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
    							}
    							//$give_integral消費積分
    							$checksql_xiaofen = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =".$goods_id." AND price_type='give_integral'  and areaid_rate=".$value['area_exchange_rate_id'];
    							$countcheck_xiaofen = $db->getOne($checksql_xiaofen);
    							if($countcheck_xiaofen)
    												{}else
    												{
    												$price_list=array(
    														'goods_id' => $goods_id,
    															'product_sn' => 0,
    																	'num' => 0,
    																			'price' => $give_integral,
    																					'price_type' => 'give_integral',
    																							'fen_cheng' => 0,
    																							'fencheng_type' => 0,
    																							'areaid' => 0,
    						'areaid_rate' => $value['area_exchange_rate_id'],
    								'price_code' => $value['symbol_left'],
    						'achievements' => 0,
    						'achievements_type' => 0,
    															'hd_id' => 0
    												);
    														$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
}
 
/* 处理会员价格 */
if (isset($_POST['user_rank']) && isset($_POST['user_price']))
{
		foreach ($_POST['user_rank'] as $key_u=>$value_u)
		{
	    				$checksql_hui = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =".$goods_id." AND price_type='user_price' AND hd_id = '".$value_u."' and areaid_rate=".$value['area_exchange_rate_id'];
	    				$countcheck_hui = $db->getOne($checksql_hui);
	    				if($countcheck_hui)
	    				{}else
	    				{
	    						if($_POST['user_price'][$key_u] == -1)
	    					{
	    					$user_price_r = round($shop_price*$huili);
	    				}else
	    					{
	    					$user_price_r = round($_POST['user_price'][$key_u] * $huili);
	    				}
	    				if($is_jimai)
	    					{
	    							
	    				}else
	    					{
	    					$user_price_r = -1;
	    				}
	    				$price_list=array(
	    						'goods_id' => $goods_id,
	    								'product_sn' => 0,
	    										'num' => 0,
	    												'price' => $user_price_r,
	    														'price_type' => 'user_price',
	    														'fen_cheng' => $fen_cheng,
	    														'fencheng_type' => $fenchengtype,
	    																'areaid' => 0,
	    																		'areaid_rate' => $value['area_exchange_rate_id'],
	    							'price_code' => $value['symbol_left'],
	    									'achievements' => 0,
	    									'achievements_type' => 0,
	    											'hd_id' => $value_u
	    				);
	    													$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
	    				}
}
}
//促销价
$checksql_cu = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =".$goods_id." AND price_type='promote_price' and areaid_rate=".$value['area_exchange_rate_id'];
$countcheck_cu = $db->getOne($checksql_cu);
if($countcheck_cu)
{}else
{
if($is_promote)
	{
		$price_list=array(
				'goods_id' => $goods_id,
				'product_sn' => 0,
				'num' => 0,
				'price' => $promote_price_r,
				'price_type' => 'promote_price',
				'fen_cheng' => $fen_cheng,
				'fencheng_type' => $fenchengtype,
				'areaid' => 0,
				'areaid_rate' => $value['area_exchange_rate_id'],
				'price_code' => $value['symbol_left'],
				'achievements' => 0,
				'achievements_type' => 0,
				'hd_id' => 0
		);
		$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
}

}
//市场价和店售价
$checksql = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =".$goods_id." AND price_type='shop_price' and areaid_rate=".$value['area_exchange_rate_id'];
$countcheck = $db->getOne($checksql);
if($countcheck)
{

}else
{
	$price_list=array(
			'goods_id' => $goods_id,
			'product_sn' => 0,
			'num' => 0,
			'price' => $shop_price_r,
			'price_type' => 'shop_price',
			'fen_cheng' => $fen_cheng,
			'fencheng_type' => $fenchengtype,
			'areaid' => 0,
			'areaid_rate' => $value['area_exchange_rate_id'],
			'price_code' => $value['symbol_left'],
			'achievements' => 0,
			'achievements_type' => 0,
			'hd_id' => 0
	);
	$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
	$price_list=array(
			'goods_id' => $goods_id,
			'product_sn' => 0,
			'num' => 0,
			'price' => $market_price_r,
			'price_type' => 'market_price',
			'fen_cheng' => 0,
			'fencheng_type' => 0,
			'areaid' => 0,
			'areaid_rate' => $value['area_exchange_rate_id'],
			'price_code' => $value['symbol_left'],
			'achievements' => 0,
			'achievements_type' => 0,
			'hd_id' => 0
	);
	$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
}
$sqlarealist = "SELECT areaid FROM ".$ecs->table('area')." WHERE AreaExchangeRateId=".$value['area_exchange_rate_id']." and areaid not in(5,10,11,12)";
$areaid_list = $db->getAll($sqlarealist);
 
foreach ($areaid_list as $k=>$v)
{
	$checksql = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =".$goods_id." AND price_type='shop_price' AND areaid='".$v['areaid']."' and areaid_rate=".$value['area_exchange_rate_id'];
	$countcheck = $db->getOne($checksql);
	if($countcheck)
	{}else
	{
		$price_list=array(
				'goods_id' => $goods_id,
				'product_sn' => 0,
				'num' => 0,
				'price' => $shop_price_r,
				'price_type' => 'shop_price',
				'fen_cheng' => $fen_cheng,
				'fencheng_type' => $fenchengtype,
				'areaid' => $v['areaid'],
				'areaid_rate' => $value['area_exchange_rate_id'],
				'price_code' => $value['symbol_left'],
				'achievements' => 0,
				'achievements_type' => 0,
				'hd_id' => 0
		);
		$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
		$price_list=array(
				'goods_id' => $goods_id,
				'product_sn' => 0,
				'num' => 0,
				'price' => $market_price_r,
				'price_type' => 'market_price',
				'fen_cheng' => 0,
				'fencheng_type' => 0,
				'areaid' => $v['areaid'],
				'areaid_rate' => $value['area_exchange_rate_id'],
				'price_code' => $value['symbol_left'],
				'achievements' => 0,
				'achievements_type' => 0,
				'hd_id' => 0
		);
		$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
	}


	//促销价
	$checksql_cu = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =".$goods_id." AND price_type='promote_price'  AND areaid='".$v['areaid']."' and areaid_rate=".$value['area_exchange_rate_id'];
	$countcheck_cu = $db->getOne($checksql_cu);
	if($countcheck_cu)
	{}else
	{
		if($is_promote)
		{
			$price_list=array(
					'goods_id' => $goods_id,
					'product_sn' => 0,
					'num' => 0,
					'price' => $promote_price_r,
					'price_type' => 'promote_price',
					'fen_cheng' => $fen_cheng,
					'fencheng_type' => $fenchengtype,
					'areaid' => $v['areaid'],
					'areaid_rate' => $value['area_exchange_rate_id'],
					'price_code' => $value['symbol_left'],
					'achievements' => 0,
					'achievements_type' => 0,
					'hd_id' => 0
			);
			$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
		}
			
	}

	/* 处理会员价格 */
	if (isset($_POST['user_rank']) && isset($_POST['user_price']))
	{
		foreach ($_POST['user_rank'] as $key_u=>$value_u)
		{
			$checksql_hui = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =".$goods_id." AND price_type='user_price' AND hd_id = '".$value_u."' AND areaid='".$v['areaid']."' and areaid_rate=".$value['area_exchange_rate_id'];
			$countcheck_hui = $db->getOne($checksql_hui);
			if($countcheck_hui)
			{}else
			{
				if($_POST['user_price'][$key_u] == -1)
				{
					$user_price_r = round($shop_price*$huili);
				}else
				{
					$user_price_r = round($_POST['user_price'][$key_u] * $huili);
				}
				if($is_jimai)
				{
						
				}else
				{
					$user_price_r = -1;
				}
				$price_list=array(
						'goods_id' => $goods_id,
						'product_sn' => 0,
						'num' => 0,
						'price' => $user_price_r,
						'price_type' => 'user_price',
						'fen_cheng' => $fen_cheng,
						'fencheng_type' => $fenchengtype,
						'areaid' => $v['areaid'],
						'areaid_rate' => $value['area_exchange_rate_id'],
						'price_code' => $value['symbol_left'],
						'achievements' => 0,
						'achievements_type' => 0,
						'hd_id' => $value_u
				);
				$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
			}
		}
	}
	//$give_integral消費積分
	$checksql_xiaofen = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =".$goods_id." AND areaid='".$v['areaid']. "' AND price_type='give_integral'  and areaid_rate=".$value['area_exchange_rate_id'];
	$countcheck_xiaofen = $db->getOne($checksql_xiaofen);
	if($countcheck_xiaofen)
	{}else
	{
		$price_list=array(
				'goods_id' => $goods_id,
				'product_sn' => 0,
				'num' => 0,
				'price' => $give_integral,
				'price_type' => 'give_integral',
				'fen_cheng' => 0,
				'fencheng_type' => 0,
				'areaid' => $v['areaid'],
				'areaid_rate' => $value['area_exchange_rate_id'],
				'price_code' => $value['symbol_left'],
				'achievements' => 0,
				'achievements_type' => 0,
				'hd_id' => 0
		);
		$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
	}
	$checksql_dengfen = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =".$goods_id." AND price_type='rank_integral' AND areaid='".$v['areaid']. "' and areaid_rate=".$value['area_exchange_rate_id'];
	$countcheck_dengfen = $db->getOne($checksql_dengfen);
	if($countcheck_dengfen)
	{}else
	{
		$price_list=array(
				'goods_id' => $goods_id,
				'product_sn' => 0,
				'num' => 0,
				'price' => $rank_integral,
				'price_type' => 'rank_integral',
				'fen_cheng' => 0,
				'fencheng_type' => 0,
				'areaid' => $v['areaid'],
				'areaid_rate' => $value['area_exchange_rate_id'],
				'price_code' => $value['symbol_left'],
				'achievements' => 0,
				'achievements_type' => 0,
				'hd_id' => 0
		);
		$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
	}
	//積分購買
	$checksql_dengfen = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =".$goods_id." AND price_type='integral' AND areaid='".$v['areaid']. "' and areaid_rate=".$value['area_exchange_rate_id'];
	$countcheck_dengfen = $db->getOne($checksql_dengfen);
	if($countcheck_dengfen)
	{}else
	{
		$price_list=array(
				'goods_id' => $goods_id,
				'product_sn' => 0,
				'num' => 0,
				'price' => $_POST[integral],
				'price_type' => 'integral',
				'fen_cheng' => 0,
				'fencheng_type' => 0,
				'areaid' => $v['areaid'],
				'areaid_rate' => $value['area_exchange_rate_id'],
				'price_code' => $value['symbol_left'],
				'achievements' => 0,
				'achievements_type' => 0,
				'hd_id' => 0
		);
		$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
	}
	//属性
	foreach ($goods_attr_list as $attr_id => $attr_value_list)
	{
		foreach ($attr_value_list as $attr_value => $info)
		{
			if ($info['sign'] == 'insert' ||$info['sign'] == 'update')
			{
				$checksql_sufen = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =".$goods_id." AND price_type='attr_price' AND areaid='".$v['areaid']. "'  and areaid_rate=".$value['area_exchange_rate_id']." and hd_id='".$info[goods_attr_id]."'";
				$countcheck_sufen = $db->getOne($checksql_sufen);
				if($countcheck_sufen)
				{}else
				{
					$price_list=array(
							'goods_id' => $goods_id,
							'product_sn' => 0,
							'num' => 0,
							'price' => round($info[attr_price]*$huili),
							'price_type' => 'attr_price',
							'fen_cheng' => 0,
							'fencheng_type' => 0,
							'areaid' => $v['areaid'],
							'areaid_rate' => $value['area_exchange_rate_id'],
							'price_code' => $value['symbol_left'],
							'achievements' => 0,
							'achievements_type' => 0,
							'hd_id' => $info[goods_attr_id]
					);
					if($info[goods_attr_id]!=0)
						$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
				}
			}
			else
			{
				$sql = "DELETE FROM " .$ecs->table('price_area'). " WHERE hd_id = '$info[goods_attr_id]' and goods_id='$goods_id' and areaid_rate=".$value['area_exchange_rate_id']." and areaid=0 LIMIT 1";
				$db->query($sql);
			}
				
		}
	}
}
}else
{
	 
}

}
 



/* 记录日志 */
if ($is_insert)
{
	admin_log($_POST['goods_name'], 'add', 'goods');
}
else
{
	admin_log($_POST['goods_name'], 'edit', 'goods');
}



/* 处理会员价格 */
if (isset($_POST['user_rank']) && isset($_POST['user_price']))
{
	foreach ($_POST['user_price'] as $key=>$value)
	{
		if($value == -1&&$is_jimai)
		{
			$_POST['user_price'][$key] = $shop_price;
		}
	}
	handle_member_price($goods_id, $_POST['user_rank'], $_POST['user_price']);

}

/* 处理优惠价格 */
if (isset($_POST['volume_number']) && isset($_POST['volume_price']))
{
	$temp_num = array_count_values($_POST['volume_number']);
	foreach($temp_num as $v)
	{
		if ($v > 1)
		{
			sys_msg($_LANG['volume_number_continuous'], 1, array(), false);
			break;
		}
	}


	$area_string = 0;

	if($is_jimai == 1)
	{

		handle_volume_price($goods_id, $_POST['volume_number'], $_POST['volume_price'],$_POST['volume_j_fc']);
	}else
	{
		handle_volume_price($goods_id, $_POST['volume_number'], $_POST['volume_price'],0);
	}

}

/* 处理扩展分类 */
if (isset($_POST['other_cat']))
{
	handle_other_cat($goods_id, array_unique($_POST['other_cat']));
}

if ($is_insert)
{
	/* 处理关联商品 */
	handle_link_goods($goods_id);

	/* 处理组合商品 */
	handle_group_goods($goods_id);

	/* 处理关联文章 */
	handle_goods_article($goods_id);
}

/* 重新格式化图片名称 */
$original_img = reformat_image_name('goods', $goods_id, $original_img, 'source');
$goods_img = reformat_image_name('goods', $goods_id, $goods_img, 'goods');
$goods_thumb = reformat_image_name('goods_thumb', $goods_id, $goods_thumb, 'thumb');
if ($goods_img !== false)
{
	$db->query("UPDATE " . $ecs->table('goods') . " SET goods_img = '$goods_img' WHERE goods_id='$goods_id'");
}

if ($original_img !== false)
{
	$db->query("UPDATE " . $ecs->table('goods') . " SET original_img = '$original_img' WHERE goods_id='$goods_id'");
}

if ($goods_thumb !== false)
{
	$db->query("UPDATE " . $ecs->table('goods') . " SET goods_thumb = '$goods_thumb' WHERE goods_id='$goods_id'");
}

/* 如果有图片，把商品图片加入图片相册 */
if (isset($img))
{
	/* 重新格式化图片名称 */
	if (empty($is_url_goods_img))
	{
		$img = reformat_image_name('gallery', $goods_id, $img, 'source');
		$gallery_img = reformat_image_name('gallery', $goods_id, $gallery_img, 'goods');
	}
	else
	{
		$img = $url_goods_img;
		$gallery_img = $url_goods_img;
	}

	$gallery_thumb = reformat_image_name('gallery_thumb', $goods_id, $gallery_thumb, 'thumb');
	$sql = "INSERT INTO " . $ecs->table('goods_gallery') . " (goods_id, img_url, img_desc, thumb_url, img_original) " .
			"VALUES ('$goods_id', '$gallery_img', '', '$gallery_thumb', '$img')";
	$db->query($sql);
}

/* 处理相册图片 */
handle_gallery_image($goods_id, $_FILES['img_url'], $_POST['img_desc'], $_POST['img_file']);

/*处理视频地址*/
$sql = "DELETE FROM " .$ecs->table('goods_video'). " WHERE goods_id = '$goods_id' ";
$db->query($sql);
if(!empty($_POST['video_title']))
{
	$video_content_list = $_POST['video_content'];
	$video_order_by = $_POST['video_orderby'];
	foreach ($_POST['video_title'] as $key=>$value)
	{
		if(!empty($video_content_list[$key]))
		{
			$sql = "INSERT INTO " . $ecs->table('goods_video') . " (goods_id, video_title, video_content,order_by) " .
					"VALUES ('$goods_id', '$value', '$video_content_list[$key]' , '$video_order_by[$key]')";
			$db->query($sql);
		}
	}
}
/*处理视频地址*/

/* 编辑时处理相册图片描述 */
if (!$is_insert && isset($_POST['old_img_desc']))
{
	foreach ($_POST['old_img_desc'] AS $img_id => $img_desc)
	{
		$sql = "UPDATE " . $ecs->table('goods_gallery') . " SET img_desc = '$img_desc' WHERE img_id = '$img_id' LIMIT 1";
		$db->query($sql);
	}
}

/* 不保留商品原图的时候删除原图 */
if ($proc_thumb && !$_CFG['retain_original_img'] && !empty($original_img))
{
	$db->query("UPDATE " . $ecs->table('goods') . " SET original_img='' WHERE `goods_id`='{$goods_id}'");
	$db->query("UPDATE " . $ecs->table('goods_gallery') . " SET img_original='' WHERE `goods_id`='{$goods_id}'");
	@unlink('../' . $original_img);
	@unlink('../' . $img);
}

/* 记录上一次选择的分类和品牌 */
setcookie('ECSCP[last_choose]', $catgory_id . '|' . $brand_id, gmtime() + 86400);
/* 清空缓存 */
clear_cache_files();

/* 提示页面 */
$link = array();
if($goods_id<337) //设最大ID。用与结算设置默认价格。
{
	$goods_id = $goods_id+1;
	$link[0] = array('href' => 'http://localhost:8081/admin/goods.php?act=edit_zd&goods_id=' . $goods_id, 'text' => '設置地區店鋪價格');
}else 
{
	$link[0] = array('href' => 'goods.php?act=add_price&goods_id=' . $goods_id, 'text' => '設置地區店鋪價格');
}
if (check_goods_specifications_exist($goods_id))
{
	$link[1] = array('href' => 'goods.php?act=product_list&goods_id=' . $goods_id, 'text' => $_LANG['product']);
}
if ($code == 'virtual_card')
{
	$link[2] = array('href' => 'virtual_card.php?act=replenish&goods_id=' . $goods_id, 'text' => $_LANG['add_replenish']);
}
if ($is_insert)
{
	$link[3] = add_link($code);
}
$link[4] = list_link($is_insert, $code);
sys_msg($is_insert ? $_LANG['add_goods_ok'] : $_LANG['edit_goods_ok'], 0, $link);
}
/*------------------------------------------------------ */
//-- 批量操作
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'batch')
{
    $code = empty($_REQUEST['extension_code'])? '' : trim($_REQUEST['extension_code']);

    /* 取得要操作的商品编号 */
    $goods_id = !empty($_POST['checkboxes']) ? join(',', $_POST['checkboxes']) : 0;

    /* 批量修改现金卷 */
    if(isset($_POST['type'])){
        if($_POST['type']=='edit_bonus'){
            /* 检查权限 */
            admin_priv('goods_manage');
            $bonus=$_POST['bonus']?$_POST['bonus']:0;
            if($bonus == 'drop_bonus'){
                update_goods($goods_id, 'bonus_type_id',0);
            }else{
                update_goods($goods_id, 'bonus_type_id',$bonus);
            }
        }
    }
  
    if (isset($_POST['type']))
    {
        /* 放入回收站 */
        if ($_POST['type'] == 'trash')
        {
            /* 检查权限 */
            admin_priv('remove_back');

            update_goods($goods_id, 'is_delete', '1');

            /* 记录日志 */
            admin_log('', 'batch_trash', 'goods');
        }
        /* 上架 */
        elseif ($_POST['type'] == 'on_sale')
        {
            /* 检查权限 */
            admin_priv('goods_manage');
            update_goods($goods_id, 'is_on_sale', '1');
        }

        /* 下架 */
        elseif ($_POST['type'] == 'not_on_sale')
        {
            /* 检查权限 */
            admin_priv('goods_manage');
            update_goods($goods_id, 'is_on_sale', '0');
        }

        /* 设为精品 */
        elseif ($_POST['type'] == 'best')
        {
            /* 检查权限 */
            admin_priv('goods_manage');
            update_goods($goods_id, 'is_best', '1');
        }

        /* 取消精品 */
        elseif ($_POST['type'] == 'not_best')
        {
            /* 检查权限 */
            admin_priv('goods_manage');
            update_goods($goods_id, 'is_best', '0');
        }

        /* 设为新品 */
        elseif ($_POST['type'] == 'new')
        {
            /* 检查权限 */
            admin_priv('goods_manage');
            update_goods($goods_id, 'is_new', '1');
        }

        /* 取消新品 */
        elseif ($_POST['type'] == 'not_new')
        {
            /* 检查权限 */
            admin_priv('goods_manage');
            update_goods($goods_id, 'is_new', '0');
        }
        /* 取消服務商品 */
        elseif ($_POST['type'] == 'not_fuwu')
        {
        	/* 检查权限 */
        	admin_priv('goods_manage');
        	update_goods($goods_id, 'fuwu', '0');
        }
        /*參與會員等級折扣*/
        elseif ($_POST['type'] == 'can_vip')
        {
        	/* 检查权限 */
        	admin_priv('goods_manage');
        	$sql = "UPDATE " . $GLOBALS['ecs']->table('price_area') .
        	" SET price = -1 " .
        	"WHERE goods_id " . db_create_in($goods_id)." and price_type='user_price' ";
        	$GLOBALS['db']->query($sql);
        }
        /*不參與會員等級折扣*/
        elseif ($_POST['type']=='not_can_vip')
        {
        	/* 检查权限 */
        	admin_priv('goods_manage');
        	$goods_id = explode(',',$goods_id);
        	foreach ($goods_id as $key=>$value)
        	{
        		$sql = " SELECT * FROM ".$GLOBALS['ecs']->table('price_area')." WHERE goods_id=".$value." and price_type='shop_price' group by areaid_rate  ";
        		$price_list = $GLOBALS['db']->getAll($sql);
        		foreach ($price_list as $k=>$v)
        		{
        			$sql = "UPDATE " . $GLOBALS['ecs']->table('price_area') .
        			" SET price =" .$v['price'].
        			"WHERE goods_id=" .$value." and price_type='user_price' and areaid_rate=".$v['areaid_rate'];
        			$GLOBALS['db']->query($sql);
        		}
        	}
        	
        }
        
        /* 設置服務商品 */
        elseif ($_POST['type'] == 'fuwu')
        {
        	/* 检查权限 */
        	admin_priv('goods_manage');
        	update_goods($goods_id, 'fuwu', '1');
        }
        /* 設置服務商品 */
        elseif ($_POST['type'] == 'online_sale_z')
        {
        	/* 检查权限 */
        	admin_priv('goods_manage');
        	update_goods($goods_id, 'online_sale_z', '1');
        }/* 設置服務商品 */
        elseif ($_POST['type'] == 'not_online_sale_z')
        {
        	/* 检查权限 */
        	admin_priv('goods_manage');
        	update_goods($goods_id, 'online_sale_z', '0');
        }
        /* 設置服務商品 */
        elseif ($_POST['type'] == 'zb_goods')
        {
        	/* 检查权限 */
        	admin_priv('goods_manage');
        	update_goods($goods_id, 'zb_goods', '1');
        }/* 設置服務商品 */
        elseif ($_POST['type'] == 'not_zb_goods')
        {
        	/* 检查权限 */
        	admin_priv('goods_manage');
        	update_goods($goods_id, 'zb_goods', '0');
        }
        /* 设为热销 */
        elseif ($_POST['type'] == 'hot')
        {
            /* 检查权限 */
            admin_priv('goods_manage');
            update_goods($goods_id, 'is_hot', '1');
        }

        /* 取消热销 */
        elseif ($_POST['type'] == 'not_hot')
        {
            /* 检查权限 */
            admin_priv('goods_manage');
            update_goods($goods_id, 'is_hot', '0');
        }

        /* 转移到分类 */
        elseif ($_POST['type'] == 'move_to')
        {
            /* 检查权限 */
            admin_priv('goods_manage');
            update_goods($goods_id, 'cat_id', $_POST['target_cat']);
        }

        /* 转移到供货商 */
        elseif ($_POST['type'] == 'suppliers_move_to')
        {
            /* 检查权限 */
            admin_priv('goods_manage');
            update_goods($goods_id, 'suppliers_id', $_POST['suppliers_id']);
        }
        /*修改積分*/
        
       elseif($_POST['type']=='edit_integral'){
        		/* 检查权限 */
        		admin_priv('goods_manage');
        		$rate_all = area_exchange_rate_list( );
        		$goodlist = explode(',', $goods_id);
        		$p_give_integral = $_POST['p_give_integral'];
        		$p_rank_integral = $_POST['p_rank_integral'];
        		$p_integral = $_POST['p_integral'];
        		foreach($rate_all as $rate){
        			$sql="select areaid from ".$GLOBALS['ecs']->table('area')." where AreaExchangeRateId = ".$rate['area_exchange_rate_id'];
        			$lista = $GLOBALS['db']->getAll($sql);
        			$lista[] = array('areaid'=>0);
        			foreach ($lista as $area){
        				foreach ($goodlist as $id){
        					if(is_price($id, 'give_integral', $area['areaid'], $rate['area_exchange_rate_id'])){
        						$price_id = is_price($id, 'give_integral', $area['areaid'], $rate['area_exchange_rate_id']);
        						$price_date=array(
        								'price' => $p_give_integral
        						);
        						update_price_area($price_id,$price_date);
        					}else
        					{
        						$price_list=array(
        								'goods_id' => $id,
        								'product_sn' => 0,
        								'num' => 0,
        								'price' => $p_give_integral,
        								'price_type' => 'give_integral',
        								'areaid' => $area['areaid'],
        								'areaid_rate' => $rate['area_exchange_rate_id'],
        								'hd_id' => 0
        						);
        						$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
        					}
        					if(is_price($id, 'rank_integral', $area['areaid'], $rate['area_exchange_rate_id'])){
        						$price_id = is_price($id, 'rank_integral', $area['areaid'], $rate['area_exchange_rate_id']);
        						$price_date=array(
        								'price' => $p_rank_integral
        						);
        						update_price_area($price_id,$price_date);
        					}else
        					{
        						$price_list=array(
        								'goods_id' => $id,
        								'product_sn' => 0,
        								'num' => 0,
        								'price' => $p_rank_integral,
        								'price_type' => 'rank_integral',
        								'areaid' => $area['areaid'],
        								'areaid_rate' => $rate['area_exchange_rate_id'],
        								'hd_id' => 0
        						);
        						$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
        					}
        					if(is_price($id, 'integral', $area['areaid'], $rate['area_exchange_rate_id'])){
        						$price_id = is_price($id, 'integral', $area['areaid'], $rate['area_exchange_rate_id']);
        						$price_date=array(
        								'price' => $p_integral
        						);
        						update_price_area($price_id,$price_date);
        					}else
        					{
        						$price_list=array(
        								'goods_id' => $id,
        								'product_sn' => 0,
        								'num' => 0,
        								'price' => $p_integral,
        								'price_type' => 'integral',
        								'areaid' => $area['areaid'],
        								'areaid_rate' => $rate['area_exchange_rate_id'],
        								'hd_id' => 0
        						);
        						$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
        					}
        				}
        			}
        		}
        
        	}
        	/*代理商品*/
        elseif ($_POST['type'] == 'dl_goods')
        {
         	update_goods($goods_id, 'dl_goods', 1);
        }elseif($_POST['type'] == 'not_dl_goods')
        {
        	update_goods($goods_id, 'dl_goods', 0);
        }
        /*代理商品*/
        /*折扣促销*/
        elseif ($_POST['type'] == 'promotion')
        {
            /* 检查权限 */
            admin_priv('goods_manage');
            //$sql="UPDATE ecs_goods SET promote_price=shop_price+1";
            $is_vip  = intval($_POST['is_vip']);
            $value='shop_price * '.$_POST['promotion_num']/100;
            $rate_list = $_POST['pro_rate'];
            $rate_all = area_exchange_rate_list( );
            $goodlist = explode(',', $goods_id);
            if(!empty($is_vip)){
                $num = 1;
            }
            foreach($rate_all as $rate){
                $sql="select areaid from ".$GLOBALS['ecs']->table('area')." where AreaExchangeRateId = ".$rate['area_exchange_rate_id'];
                $lista = $GLOBALS['db']->getAll($sql);
               $lista[] = array('areaid'=>0);
                foreach ($lista as $area){
                    foreach ($goodlist as $id){
                        if(is_price($id, 'promote_price', $area['areaid'], $rate['area_exchange_rate_id'])){

                        }
                        else{
                            $price_list=array(
                                'goods_id' => $id,
                                'product_sn' => 0,
                                'num' => 0,
                                'price' => 0,
                                'price_type' => 'promote_price',
                                'areaid' => $area['areaid'],
                                'areaid_rate' => $rate['area_exchange_rate_id'],
                                'hd_id' => 0
                            );
                            $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
                        }
                    }
                }
            }

            foreach($rate_list as $rate){
                $sql="select areaid from ".$GLOBALS['ecs']->table('area')." where AreaExchangeRateId = ".$rate;
                $lista = $GLOBALS['db']->getAll($sql);
                $lista[] = array('areaid'=>0);
                foreach ($lista as $area){
                    foreach ($goodlist as $id){
                        $sql="select price from ".$GLOBALS['ecs']->table('price_area')." where price_type = 'shop_price' and areaid = ".$area['areaid']." and areaid_rate = ".$rate. " and goods_id = ".$id;
                        $promote_price = $GLOBALS['db']->getOne($sql);
                        $promote_price = $promote_price * $_POST['promotion_num']/100;
                        $promote_code = $_POST['promotion_num'];
                        $id = is_price($id, 'promote_price', $area['areaid'], $rate);
                        $price_date=array(
                            'price' => $promote_price,
                            'hd_id' =>$num,
                            'min_amount' => $promote_code
                        );
                        update_price_area($id,$price_date);
                    }
                }
            }

            update_goods($goods_id, 'promote_price', $value,'1');
            update_goods($goods_id, 'is_promote', '1');
            update_goods($goods_id, 'promote_start_date', local_strtotime($_POST['promote_start_date']));
            update_goods($goods_id, 'promote_end_date', local_strtotime($_POST['promote_end_date']));
        }
        /*取消 折扣促销 */
        elseif ($_POST['type'] == 'not_promotion')
        {
            /* 检查权限 */
            admin_priv('goods_manage');
            update_goods($goods_id, 'is_promote', '0');
            update_goods($goods_id, 'promote_areaid', '0');
            update_goods($goods_id, 'promote_start_date', '0');
            update_goods($goods_id, 'promote_end_date', '0');
        }
        /*批量編輯商品數量優惠*/
        elseif ($_POST['type'] == 'volume_price')
        {
            /* 检查权限 */
            admin_priv('goods_manage');
            $goodlist_volume = explode(',', $goods_id);



            foreach ($goodlist_volume as $key=>$value)
            {
                handle_volume_price_tow($value, $_POST['volume_number'], $_POST['volume_price'],$_POST['volume_type']);
            }

        }
        /*批量取消商品數量優惠*/
        elseif ($_POST['type'] == 'not_volume'){
            /* 检查权限 */
            admin_priv('goods_manage');
            $is_volume  = intval($_POST['is_volume']);
            $no_volume  = intval($_POST['no_volume']);
            $volume_number = $_POST['p_volume_number'];
            $volume_price = $_POST['p_volume_price'];
            $vol_rate = $_POST['vol_rate'];
            if(!empty($no_volume)){
                $goodlist = explode(',', $goods_id);
                foreach($goodlist as $goods){
                    $sql = "DELETE from ".$GLOBALS['ecs']->table('price_area')." where price_type = 'volume_price' and goods_id = ".$goods;
                    $GLOBALS['db']->query($sql);
                }
            }else{
                $sql = "insert into ".$GLOBALS['ecs']->table('price_area')."(goods_id, num, price, price_type, areaid, areaid_rate, price_code) value ";
                $goodlist = explode(',', $goods_id);
                $sql_value = array();
                foreach($goodlist as $goods){
                    foreach($vol_rate as $v) {
                        for ($i = 0; $i < count($volume_number); $i++) {
                            $vo_number = $volume_number[$i];
                            $vo_price = $volume_price[$i];

                            $shop = $GLOBALS['db']->getRow("select price,price_code from ".$GLOBALS['ecs']->table('price_area')." where price_type = 'shop_price' and goods_id = ".
                                $goods." and areaid_rate = $v and areaid = 0");
                            $price = $shop['price']*$vo_price/100;

                            $sqln = "select count(*) from ".$GLOBALS['ecs']->table('price_area')." where price_type = 'volume_price' and goods_id = ".$goods." and num = ".$vo_number;
                            $n = $db->getOne($sqln);
                            if(!empty($n)){
                                $sqlup = "update ".$GLOBALS['ecs']->table('price_area')." set price = ".$price." where price_type = 'volume_price' and goods_id = ".$goods." and num = ".$vo_number;
                                $db->query($sqlup);
                            }else{
                                $sqlar="select * from ".$GLOBALS['ecs']->table('area')." WHERE AreaExchangeRateId = ".$v;
                                $areas_list = $GLOBALS['db']->getAll($sqlar);
                                foreach($areas_list as $ar){
                                    $sql_value []= "($goods,$vo_number,$price,'volume_price',".$ar['areaid'].",$v,'".$shop['price_code']."')";
                                }
                            }
                        }
                    }
                }
                if(!empty($sql_value)){
                    $sql .=implode(',',$sql_value);
                    //var_dump($sql);
                    $db->query($sql);
                }
                //die();
            }
            if(!empty($is_volume)){
                update_goods($goods_id, 'volume_start_date', '0');
                update_goods($goods_id, 'volume_end_date', '0');
            }else{
                $volume_start_date = !empty($_POST['volume_start_date']) ? local_strtotime($_POST['volume_start_date']) : 0;
                $volume_end_date = !empty($_POST['volume_end_date']) ? local_strtotime($_POST['volume_end_date']) : 0;
                if(!empty($volume_start_date) && !empty($volume_end_date)) {
                    update_goods($goods_id, 'volume_start_date', $volume_start_date);
                    update_goods($goods_id, 'volume_end_date', $volume_end_date);
                    update_goods($goods_id, 'send_email', 0);
                }
            }

        }
        /*批量设置online显示商品*/
        elseif ($_POST['type'] == 'area_shop_price')
        {
            $area_string = '';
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
            update_goods($goods_id, 'area_shop_price', $area_string);
        }
        /*設置供應商分成*/
        elseif ($_POST['type'] == 'goods_fencheng')
        {
            $goods_list_fc = explode(',',$goods_id);

            foreach ($goods_list_fc as $key=>$value)
            {
                $sql = "SELECT shop_price FROM ".$ecs->table('goods')." WHERE goods_id=".$value ;
                $shop_price_fc = $db->getOne($sql);
                update_goods($goods_id, 'fen_cheng', $_POST['fen_cheng']);
                /*分成设置周一*/
                if($_POST['fenchengtype'] == 1)
                {
                    update_goods($goods_id, 'fencheng_type', 1);


                }else {
                    update_goods($goods_id, 'fencheng_type', 2);
                }

            }
            if($_POST['fencheng_list']!='')
            {
                update_goods($goods_id, 'suppliers_id', $_POST['fencheng_list']);
            }
            update_goods($goods_id, 'is_jimai', 1);

        }

        /* 还原 */
        elseif ($_POST['type'] == 'restore')
        {
            /* 检查权限 */
            admin_priv('remove_back');

            update_goods($goods_id, 'is_delete', '0');

            /* 记录日志 */
            admin_log('', 'batch_restore', 'goods');
        }
        /* 删除 */
        elseif ($_POST['type'] == 'drop')
        {
            /* 检查权限 */
            admin_priv('remove_back');

            delete_goods($goods_id);

            /* 记录日志 */
            admin_log('', 'batch_remove', 'goods');
        }
    }

    /* 清除缓存 */
    clear_cache_files();

    if ($_POST['type'] == 'drop' || $_POST['type'] == 'restore')
    {
        $link[] = array('href' => 'goods.php?act=trash', 'text' => $_LANG['11_goods_trash']);
    }
    else
    {
        $link[] = list_link(true, $code);
    }
    sys_msg($_LANG['batch_handle_ok'], 0, $link);
}

/*------------------------------------------------------ */
//-- 显示图片
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'show_image')
{

    if (isset($GLOBALS['shop_id']) && $GLOBALS['shop_id'] > 0)
    {
        $img_url = $_GET['img_url'];
    }
    else
    {
        if (strpos($_GET['img_url'], 'http://') === 0)
        {
            $img_url = $_GET['img_url'];
        }
        else
        {
            $img_url = '../' . $_GET['img_url'];
        }
    }
    $smarty->assign('img_url', $img_url);
    $smarty->display('goods_show_image.htm');
}

/*------------------------------------------------------ */
//-- 修改商品名称
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_goods_name')
{
    check_authz_json('goods_manage');

    $goods_id   = intval($_POST['id']);
    $goods_name = json_str_iconv(trim($_POST['val']));

    if ($exc->edit("goods_name = '$goods_name', last_update=" .gmtime(), $goods_id))
    {
        clear_cache_files();
        make_json_result(stripslashes($goods_name));
    }
}

/*------------------------------------------------------ */
//-- 修改商品货号
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_goods_sn')
{
    check_authz_json('goods_manage');

    $goods_id = intval($_POST['id']);
    $goods_sn = json_str_iconv(trim($_POST['val']));

    /* 检查是否重复 */
    if (!$exc->is_only('goods_sn', $goods_sn, $goods_id))
    {
        make_json_error($_LANG['goods_sn_exists']);
    }
	//----增加修改圖片目錄功能--------------------------------------//
	$old_goods_sn = $db->getOne("SELECT goods_sn FROM " . $ecs->table('goods') . " WHERE goods_id = '$goods_id'");
    $new_goods_sn = $goods_sn; // 新货号
    
    // 检测货号是否变动
    if ($old_goods_sn != $new_goods_sn) {
        // 调用级联更新函数
        update_goods_sn_path($goods_id, $old_goods_sn, $new_goods_sn);
    }
	//----增加修改圖片目錄功能--------------------------------------//
    $sql="SELECT goods_id FROM ". $ecs->table('products')."WHERE product_sn='$goods_sn'";	
    if($db->getOne($sql))
    {
        make_json_error($_LANG['goods_sn_exists']);
    }
    if ($exc->edit("goods_sn = '$goods_sn', last_update=" .gmtime(), $goods_id))
    {
        $sql="select goods_attr from". $ecs->table('products')." where goods_id = ".$goods_id;
        $res = $db->getAll($sql);
        if($res){
            /*$sql1="UPDATE ".$ecs->table('products')." SET  product_sn='".$goods_sn."'  where goods_id =".$goods_id;
            $db->query($sql1);
            $sql2="UPDATE ".$ecs->table('product_code')." SET  product_sn='".$goods_sn."'  where goods_id =".$goods_id;
            $db->query($sql2);*/
        }
        clear_cache_files();
        make_json_result(stripslashes($goods_sn));
    }
}



elseif ($_REQUEST['act'] == 'check_goods_sn')
{
    check_authz_json('goods_manage');

    $goods_id = intval($_REQUEST['goods_id']);
    $goods_sn = htmlspecialchars(json_str_iconv(trim($_REQUEST['goods_sn'])));

    /* 检查是否重复 */
    if (!$exc->is_only('goods_sn', $goods_sn, $goods_id))
    {
        make_json_error($_LANG['goods_sn_exists']);
    }
    /* if(!empty($goods_sn))
     {
         $sql="SELECT goods_id FROM ". $ecs->table('products')."WHERE product_sn='$goods_sn'";
         if($db->getOne($sql))
         {
             make_json_error($_LANG['goods_sn_exists']);
         }
     }*/
    make_json_result('');
}
elseif ($_REQUEST['act'] == 'check_products_sl') //货品数量优惠
{




    $is_jimai_p = $db->getOne("SELECT is_jimai FROM ".$ecs->table('goods')." WHERE goods_id='".$_POST['goods_id']."'");
    if($is_jimai_p)
    {
        foreach ($_POST['checkboxes'] as $key=>$value)
        {

            handle_volume_price_three($value, $_POST['volume_number'], $_POST['volume_price'],$_POST['volume_type'],$_POST['goods_id'],$_POST['volume_j_fc']);
        }
    }else
    {
        foreach ($_POST['checkboxes'] as $key=>$value)
        {

            handle_volume_price_three($value, $_POST['volume_number'], $_POST['volume_price'],$_POST['volume_type'],$_POST['goods_id'],0);
        }
    }
    /* 清除缓存 */
    clear_cache_files();

    /* 提示信息 */
    $links = array(
        array('href' => 'goods.php?act=product_list&goods_id='.$_POST['goods_id'].'&attr=', 'text' => '貨品列表')
    );
    sys_msg('修改成功', 0, $links);
}
elseif ($_REQUEST['act'] == 'check_products_goods_sn')
{
    check_authz_json('goods_manage');

    $goods_id = intval($_REQUEST['goods_id']);
    $goods_sn = json_str_iconv(trim($_REQUEST['goods_sn']));
    $products_sn=explode('||',$goods_sn);
    if(!is_array($products_sn))
    {
        make_json_result('');
    }
    else
    {
        foreach ($products_sn as $val)
        {
            if(empty($val))
            {
                continue;
            }
            if(is_array($int_arry))
            {
                if(in_array($val,$int_arry))
                {
                    make_json_error($val.$_LANG['goods_sn_exists']);
                }
            }
            $int_arry[]=$val;
            if (!$exc->is_only('goods_sn', $val, '0'))
            {
                make_json_error($val.$_LANG['goods_sn_exists']);
            }
            $sql="SELECT goods_id FROM ". $ecs->table('products')."WHERE product_sn='$val'";
            if($db->getOne($sql))
            {
                make_json_error($val.$_LANG['goods_sn_exists']);
            }
        }
    }
    /* 检查是否重复 */
    make_json_result('');
}

/*------------------------------------------------------ */
//-- 修改商品地区价格
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_goods_rate_price')
{
    check_authz_json('goods_manage');

    $goods_id       = explode('_',$_POST['id']);
    $price    = floatval($_POST['val']);

    if ($price < 0 || $price == 0 && $_POST['val'] != $price)
    {
        make_json_error($_LANG['shop_price_invalid']);
    }
    else
    {
        if($price){
            $sql="select symbol_left from ".$ecs->table('currencies')." where default_currency = 1 and area_exchange_rate_id = ".$goods_id[1];
            $symbol= $db->getOne($sql);
            /*店售價*/
            if(is_price($goods_id[0], 'shop_price', 0, $goods_id[1])){
                $id = is_price($goods_id[0], 'shop_price', 0, $goods_id[1]);
                $price_date=array(
                    'price' => $price,
                );
                update_price_area($id,$price_date);
            }
            else{
                $price_list=array(
                    'goods_id' => $goods_id[0],
                    'product_sn' => 0,
                    'num' => 0,
                    'price' => $price,
                    'price_type' => 'shop_price',
                    'areaid' => 0,
                    'areaid_rate' => $goods_id[1],
                    'price_code' => $symbol,
                    'hd_id' => 0
                );
                $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
            }
        }
        clear_cache_files();
        make_json_result(number_format($price, 2, '.', ''));
    }
}


/*------------------------------------------------------ */
//-- 修改商品价格
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_goods_price')
{
    check_authz_json('goods_manage');

    $goods_id       = intval($_POST['id']);
    $goods_price    = floatval($_POST['val']);
    $price_rate     = floatval($_CFG['market_price_rate'] * $goods_price);

    if ($goods_price < 0 || $goods_price == 0 && $_POST['val'] != "$goods_price")
    {
        make_json_error($_LANG['shop_price_invalid']);
    }
    else
    {
        if ($exc->edit("shop_price = '$goods_price', market_price = '$price_rate', last_update=" .gmtime(), $goods_id))
        {
            clear_cache_files();
            make_json_result(number_format($goods_price, 2, '.', ''));
        }
    }
}
/*------------------------------------------------------ */
//-- 修改直播库存
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_zhibokucun')
{
    check_authz_json('goods_manage');

    $goods_id       = intval($_POST['id']);
    $zhibokucun    = floatval($_POST['val']);
    

    if ($zhibokucun < 0 )
    {
        make_json_error($_LANG['shop_price_invalid']);
    }
    else
    {
		 $sql2="UPDATE ".$ecs->table('products')." SET  zhibokucun='".$zhibokucun."'  where goods_id =".$goods_id;
         $db->query($sql2);
		 if($zhibokucun>0)
		 {
			 $zb_goods = 1;
		 }else
		 {
			 $zb_goods = 0;
		 }
        if ($exc->edit("zhibokucun = '$zhibokucun',zb_goods='$zb_goods',last_update=" .gmtime(), $goods_id))
        {
            clear_cache_files();
            make_json_result(stripslashes($zhibokucun));
        }
    }
}
/*------------------------------------------------------ */
//-- 修改商品库存数量
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_goods_number')
{
    check_authz_json('goods_manage');

    $goods_id   = intval($_POST['id']);
    $goods_num  = intval($_POST['val']);

    if($goods_num < 0 || $goods_num == 0 && $_POST['val'] != "$goods_num")
    {
        make_json_error($_LANG['goods_number_error']);
    }

    if(check_goods_product_exist($goods_id) == 1)
    {
        make_json_error($_LANG['sys']['wrong'] . $_LANG['cannot_goods_number']);
    }

    if ($exc->edit("goods_number = '$goods_num', last_update=" .gmtime(), $goods_id))
    {
        clear_cache_files();
        make_json_result($goods_num);
    }
}

/*------------------------------------------------------ */
//-- 修改online显示状态
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'toggle_on_rate')
{
    check_authz_json('goods_manage');

    $goods_id       = explode('_',$_POST['id']);
    $on_sale        = intval($_POST['val']);

    $area_list = array();
    /* 取出商品信息 */
    $sql = "SELECT area_shop_price FROM " . $ecs->table('goods') . " WHERE goods_id = $goods_id[0] ";
    $larea = $db->getOne($sql);
    if(!empty($larea)){
        $area_list = explode(',',$larea);
    }

    if($on_sale){
        $i = count($area_list);
        $area_list[$i] = $goods_id[1];
    }else{
        $a_list = array();
        foreach($area_list as $k=>$v){
            if($v != $goods_id[1]){
                $a_list[$k] = $v;
            }
        }
        $area_list = $a_list;
    }

    $str = implode(',',$area_list);

    if ($exc->edit("area_shop_price = '$str', last_update=" .gmtime(), $goods_id[0]))
    {
        clear_cache_files();
        make_json_result($on_sale);
    }
}

/*------------------------------------------------------ */
//-- 修改上架状态
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'toggle_on_sale')
{
    check_authz_json('goods_manage');

    $goods_id       = intval($_POST['id']);
    $on_sale        = intval($_POST['val']);
   
    $toggle=0;
    /* 取出商品信息 */
    $sql = "SELECT suppliers_id, country_id,area_shop_price FROM " . $ecs->table('goods') . " WHERE goods_id = '$goods_id'";
    $goods = $db->getRow($sql);

    $ar = explode(',',$goods['area_shop_price']);

    $ai=0;
    foreach($ar as $v){
        $sql = "select count(*) from ".$GLOBALS['ecs']->table('price_area')." where goods_id=$goods_id and areaid_rate=$v and price_type='shop_price' and price>0";
        $rae = $GLOBALS['db']->getOne($sql);
        if(empty($rae)){
            $ai=1;
        }
    }
    if($ai && $on_sale==1){
        $toggle=1;
        //make_json_result($re);
        make_json_error('请設置上線地區價格');
    }

    if (empty($goods['suppliers_id']))//是否有供销商ID
    {
        $toggle=1;
        //make_json_result($re);
        make_json_error('请先选择供货商');
    }
    if (empty($goods['country_id']))//是否有国家ID
    {
        $toggle=1;
        //make_json_result($re);
        make_json_error('请先选择国家');
    }
    if(empty($toggle)){
        if ($exc->edit("is_on_sale = '$on_sale',on_sale_time=".gmtime()." , last_update=" .gmtime(), $goods_id))
        {
            clear_cache_files();
            make_json_result($on_sale);
        }
    }
}

/*------------------------------------------------------ */
//-- 修改精品推荐状态
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'toggle_best')
{
    check_authz_json('goods_manage');

    $goods_id       = intval($_POST['id']);
    $is_best        = intval($_POST['val']);

    if ($exc->edit("is_best = '$is_best', last_update=" .gmtime(), $goods_id))
    {
        clear_cache_files();
        make_json_result($is_best);
    }
}

/*------------------------------------------------------ */
//-- 修改新品推荐状态
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'toggle_new')
{
    check_authz_json('goods_manage');

    $goods_id       = intval($_POST['id']);
    $is_new         = intval($_POST['val']);

    if ($exc->edit("is_new = '$is_new', last_update=" .gmtime(), $goods_id))
    {
        clear_cache_files();
        make_json_result($is_new);
    }
}

/*------------------------------------------------------ */
//-- 修改热销推荐状态
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'toggle_hot')
{
    check_authz_json('goods_manage');

    $goods_id       = intval($_POST['id']);
    $is_hot         = intval($_POST['val']);

    if ($exc->edit("is_hot = '$is_hot', last_update=" .gmtime(), $goods_id))
    {
        clear_cache_files();
        make_json_result($is_hot);
    }
}

/*------------------------------------------------------ */
//-- 修改免运费状态
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'toggle_shipping')
{
    check_authz_json('goods_manage');

    $goods_id       = intval($_POST['id']);
    $is_shipping         = intval($_POST['val']);

    if ($exc->edit("is_shipping = '$is_shipping', last_update=" .gmtime(), $goods_id))
    {
        clear_cache_files();
        make_json_result($is_shipping);
    }
}
elseif ($_REQUEST['act'] == 'toggle_online_sale_z')
{
	check_authz_json('goods_manage');

	$goods_id       = intval($_POST['id']);
	$is_shipping         = intval($_POST['val']);

	if ($exc->edit("online_sale_z= '$is_shipping', last_update=" .gmtime(), $goods_id))
	{
		clear_cache_files();
		make_json_result($is_shipping);
	}
}
elseif ($_REQUEST['act'] == 'toggle_zb_goods')
{
	check_authz_json('goods_manage');

	$goods_id       = intval($_POST['id']);
	$is_shipping         = intval($_POST['val']);

	if ($exc->edit("zb_goods= '$is_shipping', last_update=" .gmtime(), $goods_id))
	{
		clear_cache_files();
		make_json_result($is_shipping);
	}
}
elseif ($_REQUEST['act'] == 'toggle_bcyzk')
{
	check_authz_json('goods_manage');

	$goods_id       = intval($_POST['id']);
	$is_shipping         = intval($_POST['val']);
	$bcyzk = $is_shipping;
	if($bcyzk==1)
	{
		 
		//去掉所有參與的活動
		$sql = "UPDATE " . $ecs->table('goods') . " SET " ." volume_start_date='',volume_end_date='',promote_start_date='',promote_end_date='',is_promote=0 WHERE goods_id=".$goods_id;
		$db->query($sql);//促銷和件數優惠
		 
		$hd_list = array();//備份舊數據用於還原
		$hd_list['cx']['promote_start_date'] = $promote_start_date;
		$hd_list['cx']['promote_end_date'] = $promote_end_date;
		$hd_list['cx']['volume_start_date'] = $volume_start_date;
		$hd_list['cx']['volume_end_date'] = $volume_end_date;
		$hd_list['cx']['is_promote'] = $is_promote;
		//活動列表：
		$sql = "select act_id,act_range_ext from ".$ecs->table('favourable_activity')." where " .gmtime()." >= start_time and ".gmtime()." <= end_time";
		$flist = $db->getAll($sql);
		 
		$string_fa = '';
		foreach ($flist as $key=>$value)
		{
			$goods_string = explode(',',$value['act_range_ext']);
			foreach ($goods_string as $k=>$v)
			{
				if($v==$goods_id)//該商品有參與該活動。要去除，且要保留數據
				{
					unset($goods_string[$k]);
					$string_g = implode(',', $goods_string);
					$sql = "UPDATE ".$ecs->table('favourable_activity')." set act_range_ext='".$string_g."' where act_id=".$value['act_id'];
					$db->query($sql);//優惠活動
					$string_fa = $value['act_id'].','.$string_fa;
					break;
				}
			}
		}
		 
		$hd_list['cx']['favourable_activity'] = $string_fa;//參與優惠活動的列表
		$bc_content = serialize($hd_list);
		//$sql = "UPDATE ".$ecs->table('goods')." SET bc_content='".$bc_content."' WHERE goods_id=".$goods_id;
		//$db->query($sql);//備份所有活動用於備份數據
		 
		//活動列表：
		 
		/*///
		 $sql = "select area_exchange_rate_id from ".$ecs->table('area_exchange_rate');
		 $rateid_list = $db->getAll($sql);
		 foreach ($rateid_list as $rk=>$rv)
		 {
		 //更新价格
		 $sql = "update ".$ecs->table('price_area')." set price=(select price from ( SELECT price FROM ".$ecs->table('price_area').
		 		" where goods_id=$goods_id and price_type='shop_price' and areaid=0 and areaid_rate=".$rv['area_exchange_rate_id']." limit 1) as temtable )"
		 ." where goods_id=$goods_id and price_type='user_price'  and areaid_rate=".$rv['area_exchange_rate_id'];
		 $db->query($sql);
		 }
		  
		 //会员等级价格*/
		 
		 
	}else
	{
		$sql ="select bc_content from ".$ecs->table('goods')." WHERE goods_id=".$goods_id;
		$bc_content = $db->getOne($sql);
		$bc_content_list = unserialize($bc_content);
		//var_dump($bc_content_list);die();
		 
		//還原活動內容
	}
	if ($exc->edit("bcyzk= '$is_shipping', last_update=" .gmtime(), $goods_id))
	{
		clear_cache_files();
		make_json_result($is_shipping);
	}
}
/*------------------------------------------------------ */
//-- 修改商品排序
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_sort_order')
{
    check_authz_json('goods_manage');

    $goods_id       = intval($_POST['id']);
    $sort_order     = intval($_POST['val']);

    if ($exc->edit("sort_order = '$sort_order', last_update=" .gmtime(), $goods_id))
    {
        clear_cache_files();
        make_json_result($sort_order);
    }
}

/*------------------------------------------------------ */
//-- 修改商品相冊排序
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_img_sort_order')
{
    check_authz_json('goods_manage');

    $img_id       = intval($_POST['id']);
    $sort_order     = intval($_POST['val']);

    $sql = "update ".$ecs->table('goods_gallery')." set order_by = $sort_order where img_id = $img_id";

    if ($db->query($sql))
    {
        clear_cache_files();
        make_json_result($sort_order);
    }
}

/*------------------------------------------------------ */
//-- 排序、分页、查询
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'query')
{
    $is_delete = empty($_REQUEST['is_delete']) ? 0 : intval($_REQUEST['is_delete']);
    $code = empty($_REQUEST['extension_code']) ? '' : trim($_REQUEST['extension_code']);
    $goods_list = goods_list($is_delete, ($code=='') ? 1 : 0);

    $handler_list = array();
    $handler_list['virtual_card'][] = array('url'=>'virtual_card.php?act=card', 'title'=>$_LANG['card'], 'img'=>'icon_send_bonus.gif');
    $handler_list['virtual_card'][] = array('url'=>'virtual_card.php?act=replenish', 'title'=>$_LANG['replenish'], 'img'=>'icon_add.gif');
    $handler_list['virtual_card'][] = array('url'=>'virtual_card.php?act=batch_card_add', 'title'=>$_LANG['batch_card_add'], 'img'=>'icon_output.gif');

    if (isset($handler_list[$code]))
    {
        $smarty->assign('add_handler',      $handler_list[$code]);
    }
    $smarty->assign('code',         $code);
    $smarty->assign('goods_list',   $goods_list['goods']);
    $smarty->assign('filter',       $goods_list['filter']);
    $smarty->assign('record_count', $goods_list['record_count']);
    $smarty->assign('page_count',   $goods_list['page_count']);
    $smarty->assign('list_type',    $is_delete ? 'trash' : 'goods');
    $smarty->assign('use_storage',  empty($_CFG['use_storage']) ? 0 : 1);

    /* 排序标记 */
    $sort_flag  = sort_flag($goods_list['filter']);
    $smarty->assign($sort_flag['tag'], $sort_flag['img']);

    /* 获取商品类型存在规格的类型 */
    $specifications = get_goods_type_specifications();
    $smarty->assign('specifications', $specifications);
    $rate_id         = empty($_REQUEST['rate_id']) ? 0 : intval($_REQUEST['rate_id']);
    if($rate_id>0)
    {

      //  $tpl = $is_delete ? 'goods_trash.htm' : 'goods_list_rate.htm';
        $tpl = $is_delete ? 'goods_trash.htm' : 'goods_list.htm';
        make_json_result($smarty->fetch($tpl), '',
            array('filter' => $goods_list['filter'], 'page_count' => $goods_list['page_count']));


    }else
    {
        $tpl = $is_delete ? 'goods_trash.htm' : 'goods_list.htm';

        make_json_result($smarty->fetch($tpl), '',
            array('filter' => $goods_list['filter'], 'page_count' => $goods_list['page_count']));
    }
}

/*------------------------------------------------------ */
//-- 放入回收站
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'remove')
{
    $goods_id = intval($_REQUEST['id']);

    /* 检查权限 */
    check_authz_json('remove_back');

    if ($exc->edit("is_delete = 1", $goods_id))
    {
        clear_cache_files();
        $goods_name = $exc->get_name($goods_id);

        admin_log(addslashes($goods_name), 'trash', 'goods'); // 记录日志

        $url = 'goods.php?act=query&' . str_replace('act=remove', '', $_SERVER['QUERY_STRING']);

        ecs_header("Location: $url\n");
        exit;
    }
}elseif ($_REQUEST['act'] == 'remove_attr')
{
    $goods_id = intval($_REQUEST['id']);

    /* 检查权限     */
    check_authz_json('remove_back');

   $db->query("DELETE FROM " . $ecs->table('attr_discount_price') . " WHERE " . " pid = $goods_id");
        clear_cache_files();
        //$goods_name = $exc->get_name($goods_id);

        admin_log('刪除特定貨品優惠價格', 'trash', 'attr_discount_price'); // 记录日志

        $url = 'goods.php?act=list_t&pan=1&' . str_replace('act=remove_attr', '', $_SERVER['QUERY_STRING']);
	//echo $url;die;
        ecs_header("Location: $url\n");
        exit;
    
}

/*------------------------------------------------------ */
//-- 还原回收站中的商品
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'restore_goods')
{
    $goods_id = intval($_REQUEST['id']);

    check_authz_json('remove_back'); // 检查权限

    $exc->edit("is_delete = 0, add_time = '" . gmtime() . "'", $goods_id);
    clear_cache_files();

    $goods_name = $exc->get_name($goods_id);

    admin_log(addslashes($goods_name), 'restore', 'goods'); // 记录日志

    $url = 'goods.php?act=query&' . str_replace('act=restore_goods', '', $_SERVER['QUERY_STRING']);

    ecs_header("Location: $url\n");
    exit;
}

/*------------------------------------------------------ */
//-- 彻底删除商品
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'drop_goods')
{
    // 检查权限
    check_authz_json('remove_back');

    // 取得参数
    $goods_id = intval($_REQUEST['id']);
    if ($goods_id <= 0)
    {
        make_json_error('invalid params');
    }

    /* 取得商品信息 */
    $sql = "SELECT goods_id, goods_name, is_delete, is_real, goods_thumb, " .
        "goods_img, original_img " .
        "FROM " . $ecs->table('goods') .
        " WHERE goods_id = '$goods_id'";
    $goods = $db->getRow($sql);
    if (empty($goods))
    {
        make_json_error($_LANG['goods_not_exist']);
    }

    if ($goods['is_delete'] != 1)
    {
        make_json_error($_LANG['goods_not_in_recycle_bin']);
    }

    /* 删除商品图片和轮播图片 */
    if (!empty($goods['goods_thumb']))
    {
        @unlink('../' . $goods['goods_thumb']);
    }
    if (!empty($goods['goods_img']))
    {
        @unlink('../' . $goods['goods_img']);
    }
    if (!empty($goods['original_img']))
    {
        @unlink('../' . $goods['original_img']);
    }
    /* 删除商品 */
    $exc->drop($goods_id);

    /* 删除商品的货品记录 */
    $sql = "DELETE FROM " . $ecs->table('products') .
        " WHERE goods_id = '$goods_id'";
    $db->query($sql);

    /* 记录日志 */
    admin_log(addslashes($goods['goods_name']), 'remove', 'goods');

    /* 删除商品相册 */
    $sql = "SELECT img_url, thumb_url, img_original " .
        "FROM " . $ecs->table('goods_gallery') .
        " WHERE goods_id = '$goods_id'";
    $res = $db->query($sql);
    while ($row = $db->fetchRow($res))
    {
        if (!empty($row['img_url']))
        {
            @unlink('../' . $row['img_url']);
        }
        if (!empty($row['thumb_url']))
        {
            @unlink('../' . $row['thumb_url']);
        }
        if (!empty($row['img_original']))
        {
            @unlink('../' . $row['img_original']);
        }
    }

    $sql = "DELETE FROM " . $ecs->table('goods_gallery') . " WHERE goods_id = '$goods_id'";
    $db->query($sql);

    /* 删除相关表记录 */
    $sql = "DELETE FROM " . $ecs->table('collect_goods') . " WHERE goods_id = '$goods_id'";
    $db->query($sql);
    $sql = "DELETE FROM " . $ecs->table('goods_article') . " WHERE goods_id = '$goods_id'";
    $db->query($sql);
    $sql = "DELETE FROM " . $ecs->table('goods_attr') . " WHERE goods_id = '$goods_id'";
    $db->query($sql);
    $sql = "DELETE FROM " . $ecs->table('goods_cat') . " WHERE goods_id = '$goods_id'";
    $db->query($sql);
    $sql = "DELETE FROM " . $ecs->table('member_price') . " WHERE goods_id = '$goods_id'";
    $db->query($sql);
    $sql = "DELETE FROM " . $ecs->table('group_goods') . " WHERE parent_id = '$goods_id'";
    $db->query($sql);
    $sql = "DELETE FROM " . $ecs->table('group_goods') . " WHERE goods_id = '$goods_id'";
    $db->query($sql);
    $sql = "DELETE FROM " . $ecs->table('link_goods') . " WHERE goods_id = '$goods_id'";
    $db->query($sql);
    $sql = "DELETE FROM " . $ecs->table('link_goods') . " WHERE link_goods_id = '$goods_id'";
    $db->query($sql);
    $sql = "DELETE FROM " . $ecs->table('tag') . " WHERE goods_id = '$goods_id'";
    $db->query($sql);
    $sql = "DELETE FROM " . $ecs->table('comment') . " WHERE comment_type = 0 AND id_value = '$goods_id'";
    $db->query($sql);
    $sql = "DELETE FROM " . $ecs->table('collect_goods') . " WHERE goods_id = '$goods_id'";
    $db->query($sql);
    $sql = "DELETE FROM " . $ecs->table('booking_goods') . " WHERE goods_id = '$goods_id'";
    $db->query($sql);
    $sql = "DELETE FROM " . $ecs->table('goods_activity') . " WHERE goods_id = '$goods_id'";
    $db->query($sql);

    /* 如果不是实体商品，删除相应虚拟商品记录 */
    if ($goods['is_real'] != 1)
    {
        $sql = "DELETE FROM " . $ecs->table('virtual_card') . " WHERE goods_id = '$goods_id'";
        if (!$db->query($sql, 'SILENT') && $db->errno() != 1146)
        {
            die($db->error());
        }
    }

    clear_cache_files();
    $url = 'goods.php?act=query&' . str_replace('act=drop_goods', '', $_SERVER['QUERY_STRING']);

    ecs_header("Location: $url\n");

    exit;
}

/*------------------------------------------------------ */
//-- get_attr / get_edit_attr 已移至檔案開頭優先處理
/*------------------------------------------------------ */

/*------------------------------------------------------ */
//-- 切换商品类型
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'get_search_attr')
{
    check_authz_json('goods_manage');

    $goods_id   = empty($_GET['goods_id']) ? 0 : intval($_GET['goods_id']);
    $goods_type = empty($_GET['goods_type']) ? 0 : intval($_GET['goods_type']);

    $content    = build_attr_search_html($goods_type, $goods_id);

    make_json_result($content);
}

/*------------------------------------------------------ */
//-- 删除图片
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'drop_image')
{
    check_authz_json('goods_manage');

    $img_id = empty($_REQUEST['img_id']) ? 0 : intval($_REQUEST['img_id']);

    /* 删除图片文件 */
    $sql = "SELECT img_url,img_url_webp, thumb_url,thumb_url_webp, img_original " .
        " FROM " . $GLOBALS['ecs']->table('goods_gallery') .
        " WHERE img_id = '$img_id'";
    $row = $GLOBALS['db']->getRow($sql);

    if (isset($row['img_url'])&&$row['img_url'] != '' && is_file('../' . $row['img_url']))
    {
        @unlink('../' . $row['img_url']);
    }
	if (isset($row['img_url_webp'])&&$row['img_url_webp'] != '' && is_file('../' . $row['img_url_webp']))
    {
        @unlink('../' . $row['img_url_webp']);
    }
	if (isset($row['thumb_url_webp'])&&$row['thumb_url_webp'] != '' && is_file('../' . $row['thumb_url_webp']))
    {
        @unlink('../' . $row['thumb_url_webp']);
    }
    if (isset($row['thumb_url'])&&$row['thumb_url'] != '' && is_file('../' . $row['thumb_url']))
    {
        @unlink('../' . $row['thumb_url']);
    }
    if (isset($row['img_original'])&&$row['img_original'] != '' && is_file('../' . $row['img_original']))
    {
        @unlink('../' . $row['img_original']);
    }

    /* 先删除alt标签关联表中的记录 */
    $sql = "DELETE FROM " . $GLOBALS['ecs']->table('goods_gallery_alt_relation') . " WHERE img_id = '$img_id'";
    $GLOBALS['db']->query($sql);

    /* 删除图片数据 */
    $sql = "DELETE FROM " . $GLOBALS['ecs']->table('goods_gallery') . " WHERE img_id = '$img_id' LIMIT 1";
    $GLOBALS['db']->query($sql);

    clear_cache_files();
    make_json_result($img_id);
}
/*------------------------------------------------------ */
//-- 删除图片
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'drop_image1')
{
    check_authz_json('goods_manage');

    $img_id = empty($_REQUEST['img_id']) ? 0 : intval($_REQUEST['img_id']);

    /* 删除图片文件 */
    $sql = "SELECT goods_thumb, goods_thumb_webp,goods_img,goods_img_webp, original_img " .
        " FROM " . $GLOBALS['ecs']->table('goods') .
        " WHERE goods_id = '$img_id'";
    $row = $GLOBALS['db']->getRow($sql);

    if (isset($row['goods_thumb'])&&$row['goods_thumb'] != '' && is_file('../' . $row['goods_thumb']))
    {
        @unlink('../' . $row['goods_thumb']);
    }
	if (isset($row['goods_thumb_webp'])&&$row['goods_thumb_webp'] != '' && is_file('../' . $row['goods_thumb_webp']))
    {
        @unlink('../' . $row['goods_thumb_webp']);
    }
	if (isset($row['goods_img_webp'])&&$row['goods_img_webp'] != '' && is_file('../' . $row['goods_img_webp']))
    {
        @unlink('../' . $row['goods_img_webp']);
    }
    if (isset($row['goods_img'])&&$row['goods_img'] != '' && is_file('../' . $row['goods_img']))
    {
        @unlink('../' . $row['goods_img']);
    }
    if (isset($row['original_img'])&&$row['original_img'] != '' && is_file('../' . $row['original_img']))
    {
        @unlink('../' . $row['original_img']);
    }

    /* 删除商品图片数据 */
   $sql = "UPDATE " .$ecs->table('goods') . " SET goods_thumb = '',goods_thumb_webp = '',goods_img_webp = '',goods_img='',original_img='' ".
            " WHERE goods_id = '$img_id'";
    $GLOBALS['db']->query($sql);

    clear_cache_files();
    make_json_result($img_id);
}
/*------------------------------------------------------ */
//-- 删除图片
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'drop_image2')
{
    check_authz_json('goods_manage');

    $img_id = empty($_REQUEST['img_id']) ? 0 : intval($_REQUEST['img_id']);

    /* 删除图片文件 */
    $sql = "SELECT cm_img,cm_img_webp" .
        " FROM " . $GLOBALS['ecs']->table('goods') .
        " WHERE goods_id = '$img_id'";
    $row = $GLOBALS['db']->getRow($sql);

    if (isset($row['cm_img'])&&$row['cm_img'] != '' && is_file('../' . $row['cm_img']))
    {
        @unlink('../' . $row['cm_img']);
    }
    if (isset($row['cm_img_webp'])&&$row['cm_img_webp'] != '' && is_file('../' . $row['cm_img_webp']))
    {
        @unlink('../' . $row['cm_img_webp']);
    }

    /* 删除商品图片数据 */
   $sql = "UPDATE " .$ecs->table('goods') . " SET cm_img = '',cm_img_webp = '' ".
            " WHERE goods_id = '$img_id'";
    $GLOBALS['db']->query($sql);

    clear_cache_files();
    make_json_result($img_id);
}
/*------------------------------------------------------ */
//-- 搜索商品，仅返回名称及ID
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'get_goods_list')
{
    include_once(ROOT_PATH . 'includes/cls_json.php');
    $json = new JSON;

    $filters = $json->decode($_GET['JSON']);

    $arr = get_goods_list($filters);
    $opt = array();

    foreach ($arr AS $key => $val)
    {
        $opt[] = array('value' => $val['goods_id'],
            'text' => $val['goods_name'],
            'data' => $val['shop_price']);
    }

    make_json_result($opt);
}

/*------------------------------------------------------ */
//-- 把商品加入关联
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'add_link_goods')
{
    include_once(ROOT_PATH . 'includes/cls_json.php');
    $json = new JSON;

    check_authz_json('goods_manage');

    $linked_array   = $json->decode($_GET['add_ids']);
    $linked_goods   = $json->decode($_GET['JSON']);
    $goods_id       = $linked_goods[0];
    $is_double      = $linked_goods[1] == true ? 0 : 1;

    foreach ($linked_array AS $val)
    {
        if ($is_double)
        {
            /* 双向关联 */
            $sql = "INSERT INTO " . $ecs->table('link_goods') . " (goods_id, link_goods_id, is_double, admin_id) " .
                "VALUES ('$val', '$goods_id', '$is_double', '$_SESSION[admin_id]')";
            $db->query($sql, 'SILENT');
        }

        $sql = "INSERT INTO " . $ecs->table('link_goods') . " (goods_id, link_goods_id, is_double, admin_id) " .
            "VALUES ('$goods_id', '$val', '$is_double', '$_SESSION[admin_id]')";
        $db->query($sql, 'SILENT');
    }

    $linked_goods   = get_linked_goods($goods_id);
    $options        = array();

    foreach ($linked_goods AS $val)
    {
        $options[] = array('value'  => $val['goods_id'],
            'text'      => $val['goods_name'],
            'data'      => '');
    }

    clear_cache_files();
    make_json_result($options);
}

/*------------------------------------------------------ */
//-- 删除关联商品
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'drop_link_goods')
{
    include_once(ROOT_PATH . 'includes/cls_json.php');
    $json = new JSON;

    check_authz_json('goods_manage');

    $drop_goods     = $json->decode($_GET['drop_ids']);
    $drop_goods_ids = db_create_in($drop_goods);
    $linked_goods   = $json->decode($_GET['JSON']);
    $goods_id       = $linked_goods[0];
    $is_signle      = $linked_goods[1];

    if (!$is_signle)
    {
        $sql = "DELETE FROM " .$ecs->table('link_goods') .
            " WHERE link_goods_id = '$goods_id' AND goods_id " . $drop_goods_ids;
    }
    else
    {
        $sql = "UPDATE " .$ecs->table('link_goods') . " SET is_double = 0 ".
            " WHERE link_goods_id = '$goods_id' AND goods_id " . $drop_goods_ids;
    }
    if ($goods_id == 0)
    {
        $sql .= " AND admin_id = '$_SESSION[admin_id]'";
    }
    $db->query($sql);

    $sql = "DELETE FROM " .$ecs->table('link_goods') .
        " WHERE goods_id = '$goods_id' AND link_goods_id " . $drop_goods_ids;
    if ($goods_id == 0)
    {
        $sql .= " AND admin_id = '$_SESSION[admin_id]'";
    }
    $db->query($sql);

    $linked_goods = get_linked_goods($goods_id);
    $options      = array();

    foreach ($linked_goods AS $val)
    {
        $options[] = array(
            'value' => $val['goods_id'],
            'text'  => $val['goods_name'],
            'data'  => '');
    }

    clear_cache_files();
    make_json_result($options);
}

/*------------------------------------------------------ */
//-- 增加一个配件
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'add_group_goods')
{
    include_once(ROOT_PATH . 'includes/cls_json.php');
    $json = new JSON;

    check_authz_json('goods_manage');

    $fittings   = $json->decode($_GET['add_ids']);
    $arguments  = $json->decode($_GET['JSON']);
    $goods_id   = $arguments[0];
    $price      = $arguments[1];
    $sql = "SELECT area_exchange_rate_id , symbol_left FROM ".$ecs->table('currencies') ." WHERE area_exchange_rate_id!=0 and area_exchange_rate_id is not null and default_currency=1";
    $area_ratelist = $db->getAll($sql);
    foreach ($fittings AS $val)
    {
        $sql = "INSERT INTO " . $ecs->table('group_goods') . " (parent_id, goods_id, goods_price, admin_id) " .
            "VALUES ('$goods_id', '$val', '$price', '$_SESSION[admin_id]')";
        $db->query($sql, 'SILENT');
        
        foreach ($area_ratelist as $key=>$value) //设置配件地区和店铺默认价格
        {
        	$huili = $db->getOne("SELECT rate FROM ".$ecs->table('currencies')." WHERE symbol_left='".$value['symbol_left']."' and area_exchange_rate_id = 0");
        	$checksql = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =".$goods_id." and hd_id=".$val." AND price_type='pei_price' AND areaid=0 and areaid_rate=".$value['area_exchange_rate_id'];
        	$countcheck = $db->getOne($checksql);
        	if($countcheck){}else 
        	{
	        	$price_list=array(
	    							'goods_id' => $goods_id,
	    							'product_sn' => 0,
	    							'num' => 0,
	    							'price' => round($price*$huili),
	    							'price_type' => 'pei_price',
	    							'fen_cheng' => 0,
	    							'fencheng_type' => 0,
	    							'areaid' => 0,
	    							'areaid_rate' => $value['area_exchange_rate_id'],
	    							'price_code' => $value['symbol_left'],
	    							'achievements' => 0,
	    							'achievements_type' => 0,
	    							'hd_id' => $val
	    					);
	        	$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
        	}
        	$sqlarealist = "SELECT areaid FROM ".$ecs->table('area')." WHERE AreaExchangeRateId=".$value['area_exchange_rate_id']." and areaid not in(5,10,11,12)";
        	$areaid_list = $db->getAll($sqlarealist);
        	foreach ($areaid_list as $k=>$v)
        	{
        		$checksql = "SELECT count(*) FROM ".$ecs->table('price_area')." WHERE goods_id =".$goods_id." and hd_id=".$val." AND price_type='pei_price' AND areaid=".$v['areaid']." and areaid_rate=".$value['area_exchange_rate_id'];
	        	$countcheck = $db->getOne($checksql);
	        	if($countcheck)
	        	{}else {
	        	$price_list=array(
    							'goods_id' => $goods_id,
    							'product_sn' => 0,
    							'num' => 0,
    							'price' => round($price*$huili),
    							'price_type' => 'pei_price',
    							'fen_cheng' => 0,
    							'fencheng_type' => 0,
    							'areaid' => $v['areaid'],
    							'areaid_rate' => $value['area_exchange_rate_id'],
    							'price_code' => $value['symbol_left'],
    							'achievements' => 0,
    							'achievements_type' => 0,
    							'hd_id' => $val
    					);
	        	$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
	        	}
        	}
        }
    }

    $arr = get_group_goods($goods_id);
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

/*------------------------------------------------------ */
//-- 删除一个配件
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'drop_group_goods')
{
    include_once(ROOT_PATH . 'includes/cls_json.php');
    $json = new JSON;

    check_authz_json('goods_manage');

    $fittings   = $json->decode($_GET['drop_ids']);
    $arguments  = $json->decode($_GET['JSON']);
    $goods_id   = $arguments[0];
    $price      = $arguments[1];
    $fitlist = explode(',', $_GET['drop_ids']);
foreach ($fitlist as $keys=>$values)
{
	$str = $str = preg_replace( '/[^\d]/ ', '' ,$values);
	$sql = "SELECT area_exchange_rate_id , symbol_left FROM ".$ecs->table('currencies') ." WHERE area_exchange_rate_id!=0 and area_exchange_rate_id is not null and default_currency=1";
	$area_ratelist = $db->getAll($sql);
	foreach ($area_ratelist as $key=>$value)
	{
		$sql = "DELETE FROM " .$ecs->table('price_area') ." WHERE goods_id =".$goods_id." and hd_id=".$str." AND price_type='pei_price' AND areaid=0 and areaid_rate=".$value['area_exchange_rate_id'];
		$db->query($sql);
		$sqlarealist = "SELECT areaid FROM ".$ecs->table('area')." WHERE AreaExchangeRateId=".$value['area_exchange_rate_id']." and areaid not in(5,10,11,12)";
		$areaid_list = $db->getAll($sqlarealist);
		foreach ($areaid_list as $k=>$v)
		{
			$sql = "DELETE FROM " .$ecs->table('price_area') ." WHERE goods_id =".$goods_id." and hd_id=".$str." AND price_type='pei_price' AND areaid=".$v['areaid']." and areaid_rate=".$value['area_exchange_rate_id'];
			$db->query($sql);
		}
	}
}
    
    $sql = "DELETE FROM " .$ecs->table('group_goods') .
        " WHERE parent_id='$goods_id' AND " .db_create_in($fittings, 'goods_id');
    if ($goods_id == 0)
    {
        $sql .= " AND admin_id = '$_SESSION[admin_id]'";
    }
    $db->query($sql);

    $arr = get_group_goods($goods_id);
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

/*------------------------------------------------------ */
//-- 搜索文章
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'get_article_list')
{
    include_once(ROOT_PATH . 'includes/cls_json.php');
    $json = new JSON;

    $filters =(array) $json->decode(json_str_iconv($_GET['JSON']));

    $where = " WHERE cat_id > 0 ";
    if (!empty($filters['title']))
    {
        $keyword  = trim($filters['title']);
        $where   .=  " AND title LIKE '%" . mysql_like_quote($keyword) . "%' ";
    }

    $sql        = 'SELECT article_id, title FROM ' .$ecs->table('article'). $where.
        'ORDER BY article_id DESC LIMIT 50';
    $res        = $db->query($sql);
    $arr        = array();

    while ($row = $db->fetchRow($res))
    {
        $arr[]  = array('value' => $row['article_id'], 'text' => $row['title'], 'data'=>'');
    }

    make_json_result($arr);
}

/*------------------------------------------------------ */
//-- 添加关联文章
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'add_goods_article')
{
    include_once(ROOT_PATH . 'includes/cls_json.php');
    $json = new JSON;

    check_authz_json('goods_manage');

    $articles   = $json->decode($_GET['add_ids']);
    $arguments  = $json->decode($_GET['JSON']);
    $goods_id   = $arguments[0];

    foreach ($articles AS $val)
    {
        $sql = "INSERT INTO " . $ecs->table('goods_article') . " (goods_id, article_id, admin_id) " .
            "VALUES ('$goods_id', '$val', '$_SESSION[admin_id]')";
        $db->query($sql);
    }

    $arr = get_goods_articles($goods_id);
    $opt = array();

    foreach ($arr AS $val)
    {
        $opt[] = array('value'      => $val['article_id'],
            'text'      => $val['title'],
            'data'      => '');
    }

    clear_cache_files();
    make_json_result($opt);
}

/*------------------------------------------------------ */
//-- 删除关联文章
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'drop_goods_article')
{
    include_once(ROOT_PATH . 'includes/cls_json.php');
    $json = new JSON;

    check_authz_json('goods_manage');

    $articles   = $json->decode($_GET['drop_ids']);
    $arguments  = $json->decode($_GET['JSON']);
    $goods_id   = $arguments[0];

    $sql = "DELETE FROM " .$ecs->table('goods_article') . " WHERE " . db_create_in($articles, "article_id") . " AND goods_id = '$goods_id'";
    $db->query($sql);

    $arr = get_goods_articles($goods_id);
    $opt = array();

    foreach ($arr AS $val)
    {
        $opt[] = array('value'      => $val['article_id'],
            'text'      => $val['title'],
            'data'      => '');
    }

    clear_cache_files();
    make_json_result($opt);
}

/*------------------------------------------------------ */
//-- 订货录入
/*------------------------------------------------------ */
elseif($_REQUEST['act'] == 'info_order_num'){
    /* 是否存在商品id */
    if (empty($_GET['goods_id']))
    {
        $link[] = array('href' => 'goods.php?act=list', 'text' => $_LANG['cannot_found_goods']);
        sys_msg($_LANG['cannot_found_goods'], 1, $link);
    }else{
        $goods_id = intval($_GET['goods_id']);
    }
    /* 取出商品信息 */
    $sql = "SELECT goods_sn, goods_name, goods_type, shop_price FROM " . $ecs->table('goods') . " WHERE goods_id = '$goods_id'";
    $goods = $db->getRow($sql);
    if (empty($goods))
    {
        $link[] = array('href' => 'goods.php?act=list', 'text' => $_LANG['01_goods_list']);
        sys_msg($_LANG['cannot_found_goods'], 1, $link);
    }
    $smarty->assign('sn', sprintf($_LANG['good_goods_sn'], $goods['goods_sn']));
    $smarty->assign('price', sprintf($_LANG['good_shop_price'], $goods['shop_price']));
    $smarty->assign('goods_name', sprintf($_LANG['products_title'], $goods['goods_name']));
    $smarty->assign('goods_sn', sprintf($_LANG['products_title_2'], $goods['goods_sn']));

    //收银店铺列表  long start
    $sql  = 'SELECT areaid, areaname '.
        'FROM ' .$GLOBALS['ecs']->table('area').' ORDER BY areaid asc';
    $area_list = $GLOBALS['db']->getAll($sql);
    $smarty->assign('area_list',     $area_list);
    //long end
    $sql="select product_sn from ".$ecs->table('products')." where goods_id = ".$goods_id;
    $sn=$db->getCol($sql);
    if($sn){
        $psn=array_unique($sn);
        foreach($area_list as $va){
            foreach($psn as $v){
                $sql="select count(*) from ".$ecs->table('yindent')." where goods_id = ".$goods_id." and areaid = ".$va['areaid']." and product_sn = "."'$v'";
                $re=$db->getOne($sql);
                if(!$re){
                    /* 插入订货表 */
                    $sql = "INSERT INTO " . $GLOBALS['ecs']->table('yindent') . " (uid, areaid, goods_id, product_sn, num, snum)  VALUES ('" . $_SESSION['admin_id'] . "', '".$va['areaid']."', '$goods_id', '$v','0','0')";
                    //var_dump($sql);
                    if (!$GLOBALS['db']->query($sql))
                    {
                        continue;
                        //sys_msg($_LANG['sys']['wrong'] . $_LANG['cannot_add_products'], 1, array(), false);
                    }
                }
            }

        }
    }else{
        $link[] = array('href' => 'goods.php?act=list', 'text' => $_LANG['01_goods_list']);
        sys_msg('该商品还没有填写货品列表', 1, $link);
    }
    $sql="select * from ".$ecs->table('yindent')." where goods_id = ".$goods_id." ORDER BY areaid asc";
    $res=$db->getAll($sql);
    //var_dump($res);
    //var_dump($area_list);
    $info_list[]=array();
    foreach($res as $key=>$v){
        if(!$key){
            $info_list[$key]['d_id'][$v['areaid']]=$v['d_id'];
            $info_list[$key]['product_sn']=$v['product_sn'];
            $info_list[$key]['num'][$v['areaid']]=$v['num'];
            $sql  = 'SELECT  areaname '.
                'FROM ' .$GLOBALS['ecs']->table('area').' where areaid = '.$v['areaid'];
            $info_list[$key]['areaname'][$v['areaid']]=$GLOBALS['db']->getOne($sql);
        }else{
            $i=-1;
            foreach($info_list as $k=>$value){
                if($value['product_sn']==$v['product_sn']){
                    $i=$k;
                }
            }
            if($i==-1){
                $inf['d_id'][$v['areaid']]=$v['d_id'];
                $inf['product_sn']=$v['product_sn'];
                $inf['num'][$v['areaid']]=$v['num'];
                $sql  = 'SELECT  areaname '.
                    'FROM ' .$GLOBALS['ecs']->table('area').' where areaid = '.$v['areaid'];
                $inf['areaname'][$v['areaid']]=$GLOBALS['db']->getOne($sql);
                $info_list[]=$inf;
            }else{
                $info_list[$i]['d_id'][$v['areaid']]=$v['d_id'];
                $info_list[$i]['product_sn']=$v['product_sn'];
                $info_list[$i]['num'][$v['areaid']]=$v['num'];
                $sql  = 'SELECT  areaname '.
                    'FROM ' .$GLOBALS['ecs']->table('area').' where areaid = '.$v['areaid'];
                $info_list[$i]['areaname'][$v['areaid']]=$GLOBALS['db']->getOne($sql);
            }
        }
    }
    //var_dump($info_list);
    $smarty->assign('ur_here',      '订货录入');
    $smarty->assign('action_link',  array('href' => 'goods.php?act=list', 'text' => $_LANG['01_goods_list']));
    $smarty->assign('action_link2',  array('href' => 'goods.php?act=info_empty&goods_id='.$goods_id, 'text' => '清空订货'));
    $smarty->assign('goods_id',     $goods_id);
    $smarty->assign('info_list',     $info_list);
    $smarty->assign('full_page',     1);
    /* 显示商品列表页面 */
    assign_query_info();

    $smarty->display('info_order_num.htm');
}

/*------------------------------------------------------ */
//-- 修改订货数量
/*------------------------------------------------------ */
elseif($_REQUEST['act'] == 'edit_order_num'){

    $id       = intval($_POST['id']);
    $number       = intval($_POST['val']);

    /* 修改货品库存 */
    $sql = "UPDATE " . $ecs->table('yindent') . " SET num = '$number', up_time = ".gmtime()." WHERE d_id = '$id'";
    $result = $db->query($sql);

    if ($result)
    {
        clear_cache_files();
        make_json_result($number);
    }
}

/*------------------------------------------------------ */
//-- 订货数量清空
/*------------------------------------------------------ */
elseif($_REQUEST['act'] == 'info_empty'){
    /* 是否存在商品id */
    if (empty($_REQUEST['goods_id']))
    {
        make_json_error($_LANG['product_id_null']);
    }
    else
    {
        $goods_id = $_REQUEST['goods_id'];
    }

    /* 删除货品 */
    $sql = "DELETE FROM " . $ecs->table('yindent') . " WHERE goods_id = '$goods_id'";
    $result = $db->query($sql);
    if($result){
        $url = 'goods.php?act=list';

        ecs_header("Location: $url\n");
    }
}
elseif ($_REQUEST['act'] == 'update_status')
{
	$sql = "SELECT * FROM `ecs_products`  where product_status=0 and areaid=0";
	$res = $db->getAll($sql);
	foreach ($res as $key=>$value)
	{
		$sql = "update ".$GLOBALS['ecs']->table('products')." set product_status=0 where product_sn_code='".$value['product_sn_code']."' and areaid =5";
		$GLOBALS['db']->query($sql);
	}
	die();
}
/*------------------------------------------------------ */
//-- 货品列表 舊webpos貨品庫存歸檔查詢页面
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'product_list_old_list')
{

    if(isset($_REQUEST['sea_type'])&&$_REQUEST['sea_type']){
        $result = get_filter();
        if($result === false){
            $filter['suppliers_id'] = intval($_REQUEST['suppliers_id']);
            $filter['area_id'] = intval($_REQUEST['area_id']);
            $filter['is_old_number'] = intval($_REQUEST['is_old_number']);
            $where = '';
            if($filter['suppliers_id']){
                $where .=" and g.suppliers_id = ".$filter['suppliers_id'];
            }else{
                $where .=" and g.suppliers_id > ".$filter['suppliers_id'];
            }

            if($filter['area_id']){
                $where .=" and p.areaid = ".$filter['area_id'];
            }else{
                $where .=" and p.areaid > ".$filter['area_id'];
            }
            /* 分页总数 */
            $sql = "SELECT count(*) FROM " .$ecs->table('goods')." as g, ".$ecs->table('products')." as p where p.goods_id = g.goods_id and p.is_old_number = ".$filter['is_old_number'].$where;
            $filter['record_count'] = $GLOBALS['db']->getOne($sql);
            $filter = page_and_size($filter);

            $sql="select g.goods_id,g.goods_sn, g.goods_name , p.* from ".$ecs->table('goods')." as g, ".$ecs->table('products')." as p where p.goods_id = g.goods_id and p.is_old_number = ".$filter['is_old_number'].$where." order by g.goods_id desc"." LIMIT " . $filter['start'] . ",$filter[page_size]";
            set_filter($filter, $sql);
        }else{
            $sql    = $result['sql'];
            $filter = $result['filter'];
        }
        $res = $db->getAll($sql);
        foreach($res as $k=>$value){
            $res[$k]['area_name'] = get_areaname($value['areaid']);
            if(!empty($value['goods_attr'])){
                $res[$k]['attr_value'] = get_attr_value($value['goods_attr'],$value['goods_id']);
            }
        }
        $smarty->assign('goods_list', $res);
        $smarty->assign('filter',       $filter);
        $smarty->assign('record_count', $filter['record_count']);
        $smarty->assign('page_count',   $filter['page_count']);
        $smarty->assign('suppliers_id', $filter['suppliers_id']);
        $smarty->assign('area_id', $filter['area_id']);
        $smarty->assign('is_old_number', $filter['is_old_number']);
        $sort_flag  = sort_flag($filter);
        $smarty->assign($sort_flag['tag'], $sort_flag['img']);
        
    }
    $suppliers_list_name = suppliers_list_name();
    $areaname_list = areanames_list_hou();
    $smarty->assign('suppliers_list_name', $suppliers_list_name);
    $smarty->assign('areaname_list', $areaname_list);
    assign_query_info();
    if(!empty($_REQUEST['sm'])){
        make_json_result($smarty->fetch('goods_list_old_list.htm'), '',
            array('filter' => $filter, 'page_count' => $filter['page_count']));
    }else{
        $smarty->assign('full_page',    1);
        $smarty->display('goods_list_old_list.htm');
    }
	
}

/*------------------------------------------------------ */
//-- 货品列表 舊webpos貨品庫存歸檔
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'product_list_old')
{
	
$suppliers_list_name = suppliers_list_name();
$areaname_list = areanames_list_hou();
$smarty->assign('suppliers_list_name', $suppliers_list_name);
$smarty->assign('areaname_list', $areaname_list);
$smarty->assign('full_page',    1);
assign_query_info();

$smarty->display('goods_list_old.htm');
}

elseif ($_REQUEST['act'] == 'product_ajax'){
	include_once(ROOT_PATH . 'includes/cls_json.php');
	$json = new JSON;
	ini_set('max_execution_time', 500);
    $suppliers_id = intval($_GET['suppliers_id']);
    $area_id = intval($_GET['area_id']);
    $goods_id = intval($_GET['goods_id']);
    $wherep = ' and areaid !=0 ';
    if($area_id!=0)
    {
    	$wherep = " and areaid =".$area_id;
    }
    $message = '';
    //开始处理倒库一个个商品来处理
    if($goods_id>0)
    {
    	//查询该商品是否已经有过倒库。有就跳过.沒有的則去舊webpos查詢并同步到庫里
    	$sql = "SELECT product_sn,goods_attr ,is_old_number,old_number,product_sn_code,areaid from ".$GLOBALS['ecs']->table('products')." where is_old_number=0 and goods_id=".$goods_id.$wherep;
    	
    	$product_list = $db->getAll($sql);
    	foreach ($product_list as $k=>$v)
    	{
    		
    		
    			/*$dbhost = 'WUBENBENZHU-PC\SQLEXPRESS';
    			$dbuser = 'sa'; //你的mssql用户名
    			$dbpass = '123456'; //你的mssql密码
    			$dbname = 'WebPosDB'; //你的mssql库名*/
	    		$dbhost = '(local)';
	    		$dbuser = 'webpos'; //你的mssql用户名
	    		$dbpass = 'webpos'; //你的mssql密码
	    		$dbname = 'WebPosDB'; //你的mssql库名
    			$connect=odbc_connect("Driver={SQL Server};Server=$dbhost;Database=$dbname","$dbuser","$dbpass");
    			if($v['areaid']==3)
    			{
    				$area_ids = 4;
    			}else
    			{
    				$area_ids =$v['areaid'];
    			}
    			
    			$wherems = " and b.ShopID=".$area_ids;//這裡還得關聯上新舊webpos不同店鋪ID設置。
    			$sql="SELECT  a.ProductBarCode,b.ProductAmount,b.ShopID FROM dbo.ProductInfo as a,dbo.ShopProductNotes as b  where a.ProductID=b.ProductID  AND a.ProductBarCode='".$v['product_sn_code']."' ".$wherems;
    			
    			$rs=odbc_exec($connect,$sql);
    			$jiurs = array();
    			$i = 1 ;
    			
    			while (odbc_fetch_row($rs))
    			{
    				
    				$ProductAmount=odbc_result($rs,"ProductAmount");
    				$ProductBarCode=odbc_result($rs,"ProductBarCode");
    				$ShopID = odbc_result($rs, "ShopID");
    				if($v['areaid']>0)
    				{
	    				$sql = "update ".$GLOBALS['ecs']->table('products')." set is_old_number=1,old_number = '".$ProductAmount."',product_number=$ProductAmount where product_sn_code='".$v['product_sn_code']."' and areaid=".$v['areaid'];
	    				$GLOBALS['db']->query($sql);
    				}
    				$sql = "SELECT sum(product_number) as product_number from ".$GLOBALS['ecs']->table('products')." where areaid !=0 and product_sn_code='".$v['product_sn_code']."'";
    				$znum = $db->getOne($sql);
    				$sql = "update ".$GLOBALS['ecs']->table('products')." set product_number=$znum where product_sn_code='".$v['product_sn_code']."' and areaid =0";
    				$GLOBALS['db']->query($sql);
    				$sql = "SELECT sum(product_number) as product_number from ".$GLOBALS['ecs']->table('products')." where areaid =0 and goods_id=".$goods_id;
    				$gnum = $db->getOne($sql);
    				$sql = "update ".$GLOBALS['ecs']->table('goods')." set goods_number=$gnum where goods_id=".$goods_id;
    				$GLOBALS['db']->query($sql);
    				$sql = "SELECT goods_name from ".$GLOBALS['ecs']->table('goods')."where goods_id=".$goods_id;
    				$goods_name = $db->getOne($sql);
    				
    				$sql = "SELECT areaname from ".$GLOBALS['ecs']->table('area')."where areaid=".$v['areaid'];
    				$areaname = $db->getOne($sql);
    				if(!empty($v['goods_attr']))
    				{
    					 
    					 
    					$goods_attr = str_replace('|',',',$v['goods_attr']);
    					$sqlattr = "SELECT attr_value FROM ".$GLOBALS['ecs']->table('goods_attr')." WHERE goods_attr_id in(".$goods_attr.")";
    					$goods_attr_list = $db->getAll($sqlattr);
    					$goods_attr_string = "(";
    					foreach ($goods_attr_list as $key=>$value)
    					{
    						$goods_attr_string = $goods_attr_string.$value['attr_value']." ";
    					}
    					$goods_attr_string = $goods_attr_string.")";
    					if(empty($goods_attr_list))
    					{
    						$goods_attr_string = '';
    					}
    					
    				}
    				$message = $message.'<ul class="tbody clearfix">';
    				$message = $message.'<li>'.$goods_id.'</li>';
    				$message = $message.'<li>'.$v['product_sn'].'</li>';
    				$message = $message.'<li>'.$areaname.'</li>';
    				$message = $message.'<li>'.$goods_name.'   '.$goods_attr_string.'</li>';
    				$message = $message.'<li>'.$v['product_sn_code'].'</li>';
    				$message = $message.'<li>'.$ProductAmount.'</li>';
    				$message = $message.'<li>'.'是'.'</li>';
    				$message = $message.'</ul>';
    			
    			
    		}
    	}
    	
    }
    
    $where = ' where 1=1 ';
    if($suppliers_id!=0)
    {
    	$where = $where."  and suppliers_id = ".$suppliers_id;
    }
    $where = $where." AND goods_id>=".$goods_id;
    $where = $where." order by goods_id  limit 2";
    
    $sql = "SELECT goods_id from ".$GLOBALS['ecs']->table('goods').$where;
   
    $gn = $db->getAll($sql);
    $ggs = count($gn);
  
   
   
    if($ggs<1)
    {
    	$gns = -1;
    	$message = '導入完成';
    }else 
    {
    	if($ggs==1)
    	{
    		$gns = $gn[0]['goods_id'];//最后一个商品
    	}elseif($goods_id==0)
		{
			$gns = $gn[0]['goods_id'];//最后一个商品
		}
		else 
    	{
    		$gns = $gn[1]['goods_id'];//获取第二个商品用于下次进这个方法踢掉前面的商品继续查询
    	}
    }
	if($goods_id==$gns)
	{
		$gns = -1;
    	$message = '導入完成';
	}
    $res['error'] = $suppliers_id."+".$area_id;
    $res['goods_id']= $gns;
    $res['message'] = $message;
    clear_cache_files();
    make_json_result($res);
   // make_json_error($res);
}
elseif ($_REQUEST['act'] == 'update_product_date_test'){
	$goods_id = $_REQUEST['id'];
		$sql = "select * from ".$GLOBALS['ecs']->table('products')." where goods_id = ".$goods_id." group by goods_attr ";
		$attr_list = $GLOBALS['db']->getAll($sql);
		foreach($attr_list as $v){
			if(empty($v['goods_attr'])){
				$where = '';
			}else{
				$where = " and  goods_attr = '".$v['goods_attr']."'";
			}
			$psn = generate_goods_sn_code($goods_id, 0,$where);
			$sql =" update ".$GLOBALS['ecs']->table('products')." set product_sn = '".$psn."' where goods_id = ".$goods_id.$where;
			if ($GLOBALS['db']->query($sql))
			{
				$sql =" update ".$GLOBALS['ecs']->table('product_code')." set product_sn = '".$psn."',product_sn_code = '".$v['product_sn_code'].
				"' where goods_id = ".$goods_id.$where;
				$GLOBALS['db']->query($sql);
			}
		}
	
	var_dump(gmtime());
}
elseif ($_REQUEST['act'] == 'product_list_code_test')
{
	generate_all_code(413,1,2);
	var_dump(gmtime());
}
/*------------------------------------------------------ */
//-- 货品列表
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'product_list')
{
    $gstring = $goods_id.'api_webpos';

$md5string = md5($gstring);


	if(isset($_REQUEST['api_webpos'])&&$_REQUEST['api_webpos']==$md5string)
{}else
	{admin_priv('goods_manage');}

    /* 是否存在商品id */
    if (empty($_GET['goods_id']))
    {
        $link[] = array('href' => 'goods.php?act=list', 'text' => $_LANG['cannot_found_goods']);
        sys_msg($_LANG['cannot_found_goods'], 1, $link);
    }
    else
    {
        $goods_id = intval($_GET['goods_id']);
    }



    /* 取出商品信息 */
    $sql = "SELECT goods_id,goods_sn, goods_name,goods_name_en,slug, goods_type,suppliers_id,is_jimai, shop_price,warn_number, country_id,is_kc_number FROM " . $ecs->table('goods') . " WHERE goods_id = '$goods_id'";
    $goods = $db->getRow($sql);
	
	
	if(!isset($goods['slug']))
	{
		if(!isset($goods['goods_name_en'])||$goods['goods_name_en']=='')
		{
			$goods['goods_name_en'] = $goods['goods_name'];
		}
		//增加{slug}
		$base = make_slug($goods['goods_name_en']);
		$uniq = make_unique_slug($db, 'ecs_goods', 'slug', $base, 'goods_id', intval($goods['goods_id']), $goods['goods_sn']);
		$escaped_uniq = mysqli_real_escape_string($db->link_id, $uniq);
		$db->query("UPDATE ecs_goods SET slug='" . $escaped_uniq . "' WHERE goods_id=" . intval($goods['goods_id']));
	}
	
	
	
	
    $volume_price_list = array('0'=>array('number'=>'','price'=>''));
    $smarty->assign('is_jimai',$goods['is_jimai']);
    $smarty->assign('volume_price_list', $volume_price_list);
    $areaname_list =  areaname_list();
    $smarty->assign('areaname_list_sl',$areaname_list);
    if (empty($goods))
    {
        $link[] = array('href' => 'goods.php?act=list', 'text' => $_LANG['01_goods_list']);
        sys_msg($_LANG['cannot_found_goods'], 1, $link);
    }
    if (empty($goods['suppliers_id']))//是否有供销商ID
    {
        $link[] = array('href' => 'goods.php?act=list', 'text' => $_LANG['01_goods_list']);
        sys_msg('请先选择供货商', 1, $link);
    }
    if (empty($goods['country_id']))//是否有国家ID
    {
        $link[] = array('href' => 'goods.php?act=list', 'text' => $_LANG['01_goods_list']);
        sys_msg('请先选择国家', 1, $link);
    }
    //generate_all_code($goods_id,$goods['suppliers_id'],$goods['country_id']);
//var_dump($goods['suppliers_id']);die();
    $smarty->assign('sn', sprintf($_LANG['good_goods_sn'], $goods['goods_sn']));
    $smarty->assign('price', sprintf($_LANG['good_shop_price'], $goods['shop_price']));
    $smarty->assign('goods_name', sprintf($_LANG['products_title'], $goods['goods_name']));
    $smarty->assign('goods_sn', sprintf($_LANG['products_title_2'], $goods['goods_sn']));

    //收银店铺列表  long start
    $sql  = 'SELECT areaid, areaname '.
        'FROM ' .$GLOBALS['ecs']->table('area').' ORDER BY areaid DESC';
    $area_list = $GLOBALS['db']->getAll($sql);
    $smarty->assign('area_list',     $area_list);

    //long end
    /* 获取商品规格列表 */
    $attribute = get_goods_specifications_list($goods_id);
	
	

    $sql = "select value from ".$GLOBALS['ecs']->table('shop_config')." where code='area_dafault_kc_num'";
    $web_kc = $GLOBALS['db']->getOne($sql);
    $kc_list = json_decode($web_kc,true);
    $kc = array();
    foreach($kc_list as $v){
        $kc[$v['areaid']] = $v['kc_num'];
    }

    if(!empty($attribute)){
		
        foreach ($attribute as $attribute_value)
        {
            //转换成数组
            $_attribute[$attribute_value['attr_id']]['attr_values'][] = $attribute_value['attr_value'];
            $_attribute[$attribute_value['attr_id']]['attr_id'] = $attribute_value['attr_id'];
            $_attribute[$attribute_value['attr_id']]['attr_name'] = $attribute_value['attr_name'];
        }

        $stringt = "";
        $zz = 0;
        $tt = array();
        foreach ($attribute as $key=>$attribute_value)
        {
            if($stringt != $attribute_value['attr_name'])
            {
                $stringt = $attribute_value['attr_name'];
                $zz++;
            }
            $tt[$zz][$key] = $attribute_value;
        }

        $alltest = array();
        for($l=1;$l<=count($tt);$l++)
        {
            if($l == 1)
            {
                $alltest = $tt[$l];
                $l++;
				if(isset($tt[$l]))
                $alltest = tt($alltest,$tt[$l],0);
            }else
            {
                $alltest = tt($alltest,$tt[$l],1);
            }

        }

		
		
        $product = product_list($goods_id, '   ');
		
        //数据库是否有应该属性的数据

        $sql="select product_sn from ".$GLOBALS['ecs']->table('products')." where goods_id =".$goods_id." group by goods_attr";
        $sum_attr = $db->getAll($sql);
		
        if(count($alltest)>count($sum_attr)){//2022/7/5去掉等号
		
            foreach($alltest as $value){
                $k=1;
                $attr='';
                foreach($value as $v){
                    if($k==1){
                        $attr=$v['goods_attr_id'];
                    }else{
                        $attr.="|".$v['goods_attr_id'];
                    }
                    $k++;
                }
                $i=0;
                foreach($product['product'] as $vp){
					
                    if($vp['goods_attr_text']==$attr){
                        $i=1;
                    }
                }
				//2026 3, 17 增加试试能否一个值也可以
				if (is_array($alltest) && count($alltest) === 1) {
					$attr = $value['attr_id'];
				}
				//2026 3, 17 增加试试能否一个值也可以
                if(!$i){
                    $sql = "select product_sn,product_sn_code,areaid_product_id from ".$GLOBALS['ecs']->table('product_code')." where goods_id = ".$goods_id." and goods_attr = '".$attr."'";
                    $re_p = $GLOBALS['db']->getRow($sql);
                    if(!empty($re_p)){
                        $valuess = $re_p['product_sn'];
                        $code = $re_p['product_sn_code'];
                        $ap_id = unserialize($re_p['areaid_product_id']);
                        if(!empty($ap_id)){
							
                            $sql = "INSERT INTO " . $GLOBALS['ecs']->table('products') . " (product_id,goods_id, goods_attr, product_sn, product_number,areaid,product_sn_code,warn_number,kc_number)  VALUES ";
                            $rr = array();
							$ll = 0;
                            foreach($ap_id as $ka=>$vap){
								$sql1 = "select product_id from ". $GLOBALS['ecs']->table('products') ." where product_id=".$vap;
								$pcz = $GLOBALS['db']->getOne($sql1);
								if(isset($pcz)&&$pcz>0)
								{
									continue; // 跳过值为3的迭代
								}
                                if(empty($goods['is_kc_number'])) {
                                    if ($ka == 1 || $ka == 6 || $ka == 3 || $ka == 10) {
                                        $kc_num = 2;
                                    } elseif ($ka == 5) {
                                        $kc_num = 4;
                                    } else {
                                        $kc_num = 0;
                                    }
                                }else{
									if(isset($kc[$ka]))
                                    $kc_num = $kc[$ka];
                                }
                                if(empty($kc_num)){
                                    $kc_num = 0;
                                }
								$ll  = 1;
                                $rr[]= "('" . $vap . "','".$goods_id."', '$attr', '$valuess', '0','".$ka."','".$code."',$goods[warn_number],$kc_num)";
                            }
                            $val = implode(',',$rr);
							
							if($ll==1)
								
							$GLOBALS['db']->query($sql.$val);
						
                        }
                    }
                    else{
						
                        $valuess = '';
                        $gn=array();
                        $rr = array();
                        $sql = "INSERT INTO " . $GLOBALS['ecs']->table('products') . " (goods_id, goods_attr, product_sn, product_number,areaid,product_sn_code,warn_number,kc_number)  VALUES ";
                        foreach($area_list as $va){
                            if(empty($goods['is_kc_number'])) {
                                if ($va['areaid'] == 1 || $va['areaid'] == 6 || $va['areaid'] == 3 || $va['areaid'] == 10) {
                                    $kc_num = 2;
                                } elseif ($va['areaid'] == 5) {
                                    $kc_num = 4;
                                } else {
                                    $kc_num = 0;
                                }
                            }else{
								if(isset($va['areaid'])&&$kc[$va['areaid']])
                                $kc_num = $kc[$va['areaid']];
                            }
                            if(empty($kc_num)){
                                $kc_num = 0;
                            }
                            /* 插入货品表 */
                            $rr[] = "('" . $goods_id . "', '$attr', '$valuess', '0','".$va['areaid']."','',$goods[warn_number],$kc_num)";
                        }
                        $val = implode(',',$rr);

                        if (!$GLOBALS['db']->query($sql.$val))
                        {
                            continue;
                            //sys_msg($_LANG['sys']['wrong'] . $_LANG['cannot_add_products'], 1, array(), false);
                        }
                        $gn[]=$GLOBALS['db']->insert_id();
                        if(empty($valuess)){
							
                            $p_sn = generate_goods_sn_code($goods_id);
                            $sql = "update ".$GLOBALS['ecs']->table('products')." set product_sn = '".$p_sn."' where goods_id = ".$goods_id." and goods_attr = '".$attr."'";
                          $GLOBALS['db']->query($sql);
                        }
                    }
                }
				
                //根据店铺判断数据是否完整
                $al=array();
                $sql="select areaid from ".$GLOBALS['ecs']->table('products')." where goods_id = ".$goods_id." and goods_attr = '".$attr."'";
                $al= $db->getAll($sql);
                if(count($al) != count($area_list)&& count($al)!=0){
                    $arl=array();
                    $arli=array();
                    $di=array();
                    $prod=array();
                    foreach($area_list as $v){
                        $arli[]=$v['areaid'];
                    }
                    foreach($al as $v){
                        $arl[]=$v['areaid'];
                    }
                    $di=array_diff($arli,$arl);
                    $sql="select product_sn, product_sn_code,goods_attr_status from " . $GLOBALS['ecs']->table('products') . " where goods_attr = '".$attr."' and goods_id = ".$goods_id;
                    $prod= $db->getRow($sql);
                    foreach($di as $kv){
                        if(empty($goods['is_kc_number'])) {
                            if ($kv == 1 || $kv == 6 || $kv == 3 || $kv == 10) {
                                $kc_num = 2;
                            } elseif ($kv == 5) {
                                $kc_num = 4;
                            } else {
                                $kc_num = 0;
                            }
                        }else{
                            $kc_num = $kc[$kv];
                        }
                        if(empty($kc_num)){
                            $kc_num = 0;
                        }
                        $sql = "INSERT INTO " . $GLOBALS['ecs']->table('products') . " (goods_id, goods_attr, product_sn, product_number,areaid,product_sn_code,warn_number,kc_number,goods_attr_status)  VALUES ('" .
                            $goods_id . "', '$attr', '".$prod['product_sn']."', '0','".$kv."','".$prod['product_sn_code']."',$goods[warn_number],$kc_num,".$prod['goods_attr_status'].")";
                        
                        
						$GLOBALS['db']->query($sql);
                    }
                    //backup_product($goods_id);
                }
            }
        }
        //货品條碼为空 自动补号
        if(empty($product['product'])){
            generate_all_code($goods_id,$goods['suppliers_id'],$goods['country_id']);
        }elseif(count($alltest)>count($sum_attr)){
            generate_all_code($goods_id,$goods['suppliers_id'],$goods['country_id']);
        }
        $product = product_list($goods_id, '  ');
        //var_dump($product['product']);
        $pro_list=array();
        foreach($product['product'] as $k=>$v){
            $sql_sl = "SELECT * FROM ".$GLOBALS['ecs']->table('volume_price')." WHERE product_sn='".$v['product_sn']."'";
            $sl_v = $GLOBALS['db']->getAll($sql_sl);

            $sl_string ="";
            $areaname_can = '';
            if(!empty($sl_v))
            {
                foreach ($sl_v as $key=>$value)
                {
                    $sl_string = '('.$value['volume_number'].'件:'.$value['volume_price'].') '.$sl_string;
                    if($value['volume_j_fc']!=0)
                    {
                        $sl_string = $sl_string.'供应商分成减少'.$value['volume_j_fc'];
                    }
                }
                $areaname_can = areanames_list($sl_v[0]['volume_areaid']);
            }

            if($k==0){
                $pro_list[$k]['product_id'][$v['areaid']]=$v['product_id'];
                $pro_list[$k]['product_id_test']=$v['product_id'];
                $pro_list[$k]['goods_id']=$v['goods_id'];
                $pro_list[$k]['product_status']=$v['product_status'];
                $pro_list[$k]['goods_attr_status']=$v['goods_attr_status'];
                $pro_list[$k]['one_sale']=$v['one_sale'];
                $pro_list[$k]['sale_end']=$v['sale_end'];
                $pro_list[$k]['yxbh']=$v['yxbh'];
				$pro_list[$k]['zhibokucun']=$v['zhibokucun'];
                $pro_list[$k]['product_sn']=$v['product_sn'];
                $pro_list[$k]['goods_attr']=$v['goods_attr'];
                $pro_list[$k]['goods_attr_text']=$v['goods_attr_text'];
                $pro_list[$k]['product_number'][$v['areaid']]=$v['product_number'];
                 //$pro_list[$k]['areaname'][$v['areaid']]=$v['areaname'].'('.$v['product_number'].')';
                if($v['areaid']!=7&&$v['areaid']!=9&&$v['areaid']!=11)
                {
                	$pro_list[$k]['areaname'][$v['areaid']]=$v['areaname'].'('.$v['product_number'].')';
                }else{
                	//$pro_list[$k]['areaname'][$v['areaid']]= '';
                }
                $pro_list[$k]['sl_string'] = $sl_string;
                $pro_list[$k]['areaname_can'] = $areaname_can;
                $pro_list[$k]['shop_price'] = $goods['shop_price'];
                $pro_list[$k]['product_sn_code']=$v['product_sn_code'];
            }else{
                $i=-1;
                foreach($pro_list as $kp=>$vp){
                    if($vp['goods_attr_text']==$v['goods_attr_text']){
                        $i=$kp;
                    }
                }
                if($i!=-1){
                    $pro_list[$i]['product_id'][$v['areaid']]=$v['product_id'];
                    $pro_list[$i]['product_id_test'].="|".$v['product_id'];
                    $pro_list[$i]['product_number'][$v['areaid']]=$v['product_number'];
                    //$pro_list[$i]['areaname'][$v['areaid']]=$v['areaname'].'('.$v['product_number'].')';
                    if($v['areaid']!=7&&$v['areaid']!=9&&$v['areaid']!=11)
                    {
                    	$pro_list[$i]['areaname'][$v['areaid']]=$v['areaname'].'('.$v['product_number'].')';
                    }else{
                    	//$pro_list[$i]['areaname'][$v['areaid']]= '';
                    }
                    $pro_list[$i]['sl_string'] = $sl_string;
                    $pro_list[$i]['product_status']=$v['product_status'];
                    $pro_list[$i]['goods_attr_status']=$v['goods_attr_status'];
                    $pro_list[$i]['one_sale']=$v['one_sale'];
                    $pro_list[$i]['sale_end']=$v['sale_end'];
                    $pro_list[$i]['yxbh']=$v['yxbh'];
					$pro_list[$i]['zhibokucun']=$v['zhibokucun'];
                    $pro_list[$i]['areaname_can'] = $areaname_can;
                    $pro_list[$i]['shop_price'] = $goods['shop_price'];
                    $pro_list[$i]['product_sn_code']=$v['product_sn_code'];
                }else{
                    $pro['product_id'][$v['areaid']]=$v['product_id'];
                    $pro['product_id_test']=$v['product_id'];
                    $pro['goods_id']=$v['goods_id'];
                    $pro['product_status']=$v['product_status'];
                    $pro['goods_attr_status']=$v['goods_attr_status'];
                    $pro['one_sale']=$v['one_sale'];
                    $pro['sale_end']=$v['sale_end'];
                    $pro['yxbh']=$v['yxbh'];
					$pro['zhibokucun']=$v['zhibokucun'];
                    $pro['product_sn']=$v['product_sn'];
                    $pro['goods_attr']=$v['goods_attr'];
                    $pro['goods_attr_text']=$v['goods_attr_text'];
                    $pro['product_number'][$v['areaid']]=$v['product_number'];
                   // $pro['areaname'][$v['areaid']]=$v['areaname'].'('.$v['product_number'].')';
                    if($v['areaid']!=7&&$v['areaid']!=9&&$v['areaid']!=11)
                    {
                    	$pro['areaname'][$v['areaid']]=$v['areaname'].'('.$v['product_number'].')';
                    }else{
                    	//$pro['areaname'][$v['areaid']]='';
                    }
                    $pro['sl_string'] = $sl_string;
                    $pro['areaname_can'] = $areaname_can;
                    $pro['shop_price'] = $goods['shop_price'];
                    $pro_list[]=$pro;
                }
            }
        }
        $product['product']=$pro_list;
        //long end
        //var_dump($product['product']);
        $attribute_count = count($_attribute);
        
        $_attribute = array_reverse_order($_attribute);
      
        $smarty->assign('attribute_count',          $attribute_count);
        $smarty->assign('attribute_count_3',        ($attribute_count + 4));
        $smarty->assign('attribute',                $_attribute);
		if(isset($_GET['attr']))
        $smarty->assign('attr',                $_GET['attr']);
    }
    else{
        $smarty->assign('attribute_count_3',         4);
        /* 取商品的货品 */
        $product = product_list($goods_id, '');
       
        if(empty($product['product'])){
            $sql = "select * from ".$GLOBALS['ecs']->table('product_code')." where goods_id = ".$goods_id;
            $re_p = $GLOBALS['db']->getRow($sql);
            if(!empty($re_p)){
                $vass = $re_p['product_sn'];
                $code = $re_p['product_sn_code'];
                $ap_id = unserialize($re_p['areaid_product_id']);
                if(!empty($ap_id)){
                    foreach($ap_id as $ka=>$vap){
                        if(empty($goods['is_kc_number'])) {
                            if ($ka == 1 || $ka == 6 || $ka == 3 || $ka == 10) {
                                $kc_num = 2;
                            } elseif ($ka == 5) {
                                $kc_num = 4;
                            } else {
                                $kc_num = 0;
                            }
                        }else{
                            $kc_num = $kc[$ka];
                        }
                        if(empty($kc_num)){
                            $kc_num = 0;
                        }
						
                        $sql = "INSERT INTO " . $GLOBALS['ecs']->table('products') . " (product_id,goods_id, goods_attr, product_sn, product_number,areaid,product_sn_code,warn_number,kc_number)  VALUES ('" .
                            $vap . "','".$goods_id."', '', '$vass', '0','".$ka."','".$code."',$goods[warn_number],$kc_num)";
                       
						$GLOBALS['db']->query($sql);
                    }
                }
            }
            else{
                foreach($area_list as $area){
                    $i=1;
                    foreach($product['product'] as $v){
                        if($v['areaid']==$area['areaid']){
                            $i=0;
                        }
                    }
                    if($i){
                        if(empty($goods['is_kc_number'])) {
                            if ($area['areaid'] == 1 || $area['areaid'] == 6 || $area['areaid'] == 3 || $area['areaid'] == 10) {
                                $kc_num = 2;
                            } elseif ($area['areaid'] == 5) {
                                $kc_num = 4;
                            } else {
                                $kc_num = 0;
                            }
                        }else{
                            $kc_num = $kc[$area['areaid']];
                        }
                        if(empty($kc_num)){
                            $kc_num = 0;
                        }
                        /* 插入货品表 */
                        $sql = "INSERT INTO " . $GLOBALS['ecs']->table('products') . " (goods_id, goods_attr, product_sn, product_number,areaid,product_sn_code,warn_number,kc_number)  VALUES ('" .
                            $goods_id . "', '', '".$valuess."', '0','".$area['areaid']."','".$code."',$goods[warn_number],$kc_num)";
                        if (!$GLOBALS['db']->query($sql))
                        {
                            continue;
                            //sys_msg($_LANG['sys']['wrong'] . $_LANG['cannot_add_products'], 1, array(), false);
                        }
                        $gn=$GLOBALS['db']->insert_id();
                    }
                }
                //货品号为空 自动补货品号
                if (empty($valuess))
                {
                    $sqls="select product_id from " . $GLOBALS['ecs']->table('products') . " where goods_id = ".$goods_id;
                    $produ= $db->getAll($sqls);
                    foreach($produ as $k=>$vpr){
                        if($k==0){
                            $p_id="(".$vpr['product_id'];
                        }elseif($k==count($produ)-1){
                            $p_id.=",".$vpr['product_id'].")";
                        }else{
                            $p_id.=",".$vpr['product_id'];
                        }
                    }
                    $p_sn = $goods['goods_sn'];

                    $sql3 = "UPDATE " . $GLOBALS['ecs']->table('products') . " SET product_sn = '" .$p_sn . "' WHERE product_id in " . $p_id . "";
                    $GLOBALS['db']->query($sql3);

                }
                //货品條碼为空 自动补号
                if(empty($code)){
                    generate_all_code($goods_id,$goods['suppliers_id'],$goods['country_id']);
                }
            }
        }
        //根据店铺判断数据是否完整
        $sql="select areaid from ".$GLOBALS['ecs']->table('products')." where goods_id = ".$goods_id;
        $al= $db->getAll($sql);
        if(count($al) != count($area_list)){
            foreach($area_list as $v){
                $arli[]=$v['areaid'];
            }
            foreach($al as $v){
                $arl[]=$v['areaid'];
            }
            $di=array_diff($arli,$arl);
            $sql="select product_sn, product_sn_code,goods_attr_status from " . $GLOBALS['ecs']->table('products') . " where goods_attr = '".$attr."' and goods_id = ".$goods_id;
            $prod= $db->getRow($sql);
            foreach($di as $kv){
                if(empty($goods['is_kc_number'])) {
                    if ($kv == 1 || $kv == 6 || $kv == 3 || $kv == 10) {
                        $kc_num = 2;
                    } elseif ($kv == 5) {
                        $kc_num = 4;
                    } else {
                        $kc_num = 0;
                    }
                }else{
                    $kc_num = $kc[$kv];
                }
                if(empty($kc_num)){
                    $kc_num = 0;
                }
                $sql = "INSERT INTO " . $GLOBALS['ecs']->table('products') . " (goods_id, goods_attr, product_sn, product_number,areaid,product_sn_code,warn_number,kc_number,goods_attr_status)  VALUES ('" .
                    $goods_id . "', '', '".$prod['product_sn']."', '0','".$kv."','".$prod['product_sn_code']."',$goods[warn_number],$kc_num,".$prod['goods_attr_status'].")";
                $GLOBALS['db']->query($sql);
            }
           // backup_product($goods_id);
        }
        $product = product_list($goods_id, '');
   
        $pro_list=array();
        foreach($product['product'] as $k=>$v){
            $sql_sl = "SELECT * FROM ".$GLOBALS['ecs']->table('volume_price')." WHERE product_sn='".$v['product_sn']."'";
            $sl_v = $GLOBALS['db']->getAll($sql_sl);

            $sl_string ="";
            $areaname_can = '';
            if(!empty($sl_v))
            {
                foreach ($sl_v as $key=>$value)
                {
                    $sl_string = '('.$value['volume_number'].'件:'.$value['volume_price'].') <br/>'.$sl_string;
                    if($value['volume_j_fc']!=0)
                    {
                        $sl_string = '供应商分成减少'.$value['volume_j_fc'].$sl_string;
                    }
                }
                $areaname_can = areanames_list($sl_v[0]['volume_areaid']);
            }

            if($k==0){
                $pro_list[$k]['product_id'][$v['areaid']]=$v['product_id'];
                $pro_list[$k]['product_id_test']=$v['product_id'];
                $pro_list[$k]['goods_id']=$v['goods_id'];
                $pro_list[$k]['product_sn']=$v['product_sn'];
                $pro_list[$k]['product_status']=$v['product_status'];
                $pro_list[$k]['goods_attr_status']=$v['goods_attr_status'];
                $pro_list[$k]['one_sale']=$v['one_sale'];
                $pro_list[$k]['sale_end']=$v['sale_end'];
                $pro_list[$k]['yxbh']=$v['yxbh'];
				$pro_list[$k]['zhibokucun']=$v['zhibokucun'];
                $pro_list[$k]['sl_string']=$sl_string;
                $pro_list[$k]['areaname_can']=$areaname_can;
                $pro_list[$k]['shop_price']=$goods['shop_price'];
                $pro_list[$k]['goods_attr']=$v['goods_attr'];
                $pro_list[$k]['goods_attr_text']=$v['goods_attr_text'];
                $pro_list[$k]['product_number'][$v['areaid']]=$v['areaname'].$v['product_number'];
                //$pro_list[$k]['areaname'][$v['areaid']]=$v['areaname'].'('.$v['product_number'].')';
                if($v['areaid']!=7&&$v['areaid']!=9&&$v['areaid']!=11)
                {
                	$pro_list[$k]['areaname'][$v['areaid']]=$v['areaname'].'('.$v['product_number'].')';
                }else{
                	//$pro_list[$k]['areaname'][$v['areaid']]= '';
                }
                $pro_list[$k]['product_sn_code']=$v['product_sn_code'];


            }else{
                $i=-1;
                foreach($pro_list as $kp=>$vp){
                    if($vp['goods_attr_text']==$v['goods_attr_text']){
                        $i=$kp;
                    }
                }
                if($i!=-1){
                    $pro_list[$i]['product_id'][$v['areaid']]=$v['product_id'];
                    $pro_list[$i]['product_id_test'].="|".$v['product_id'];
                    $pro_list[$i]['sl_string']=$sl_string;
                    $pro_list[$i]['areaname_can']=$areaname_can;
                    $pro_list[$i]['shop_price']=$goods['shop_price'];
                    $pro_list[$i]['product_number'][$v['areaid']]=$v['areaname'].$v['product_number'];
                   // $pro_list[$i]['areaname'][$v['areaid']]=$v['areaname'].'('.$v['product_number'].')';
                    if($v['areaid']!=7&&$v['areaid']!=9&&$v['areaid']!=11)
                    {
                    	$pro_list[$i]['areaname'][$v['areaid']]=$v['areaname'].'('.$v['product_number'].')';
                    }else{
                    	//$pro_list[$i]['areaname'][$v['areaid']]= '';
                    }
                    $pro_list[$i]['product_sn_code']=$v['product_sn_code'];
                    $pro_list[$i]['product_status']=$v['product_status'];
                    $pro_list[$i]['goods_attr_status']=$v['goods_attr_status'];
                    $pro_list[$i]['one_sale']=$v['one_sale'];
                }else{
                    $pro['product_id'][$v['areaid']]=$v['product_id'];
                    $pro['product_id_test']=$v['product_id'];
                    $pro['goods_id']=$v['goods_id'];
                    $pro['product_sn']=$v['product_sn'];
                    $pro['product_status']=$v['product_status'];
                    $pro['goods_attr_status']=$v['goods_attr_status'];
                    $pro['one_sale']=$v['one_sale'];
                    $pro['sale_end']=$v['sale_end'];
                    $pro['yxbh']=$v['yxbh'];
					$pro['zhibokucun']=$v['zhibokucun'];
                    $pro['sl_string']=$sl_string;
                    $pro['areaname_can']=$areaname_can;
                    $pro['goods_attr']=$v['goods_attr'];
                    $pro['shop_price'] = $goods['shop_price'];
                    $pro['goods_attr_text']=$v['goods_attr_text'];
                    $pro['product_number'][$v['areaid']]=$v['areaname'].$v['product_number'];
                    //$pro['areaname'][$v['areaid']]=$v['areaname'].'('.$v['product_number'].')';
                    if($v['areaid']!=7&&$v['areaid']!=9&&$v['areaid']!=11)
                    {
                    	$pro['areaname'][$v['areaid']]=$v['areaname'].'('.$v['product_number'].')';
                    }else{
                    	//$pro['areaname'][$v['areaid']]='';
                    }
                    $pro_list[]=$pro;
                }
            }
        }
        $product['product']=$pro_list;

    }
    
    foreach ($product['product'] as $key=>$value)
    {
    	
    	$product['product'][$key]['goods_attr'] = array_reverse_order($value['goods_attr']);
    }
    $sql = "select count(*) from ".$GLOBALS['ecs']->table('product_code')." where goods_id = ".$goods_id;
    $gn = $db->getOne($sql);
    if(empty($gn)){
        backup_product($goods_id);
    }
    generate_code($goods_id);
    $smarty->assign('product_sn',               $goods['goods_sn'] . '_');
    $smarty->assign('product_number',           $_CFG['default_storage']);

    $smarty->assign('ur_here',      $_LANG['18_product_list']);
    $smarty->assign('action_link',  array('href' => 'goods.php?act=list', 'text' => $_LANG['01_goods_list']));
    $smarty->assign('action_link2',  array('href' => 'goods.php?act=product_empty&goods_id='.$goods_id, 'text' => '清空貨品'));
   // $smarty->assign('action_link3',  array('href' => 'goods.php?act=update_product_date_test&id='.$goods_id, 'text' => '修整貨號錯誤' ));
    $smarty->assign('action_link4',  array('href' => 'goods.php?act=update_product_code_goods&goods_id='.$goods_id, 'text' => '补充空条码' ));
   // $smarty->assign('action_link3',  array('href' => 'goods.php?act=product_code_empty&goods_id='.$goods_id, 'text' => '清空貨品备份'));


  $smarty->assign('product_list', $product['product']);
    $smarty->assign('product_null', empty($product['product']) ? 0 : 1);
    $smarty->assign('use_storage',  empty($_CFG['use_storage']) ? 0 : 1);
    $smarty->assign('goods_id',     $goods_id);
    $smarty->assign('filter',       $product['filter']);
    $smarty->assign('full_page',    1);
    /* 显示商品列表页面 */
    assign_query_info();

    	if(isset($_REQUEST['api_webpos'])&&$_REQUEST['api_webpos']==$md5string)
{
	echo 'success';die;
}else
	{  $smarty->display('product_info.htm');}
}

//檢查全部貨品一次性銷售關聯是否顯示
elseif ($_REQUEST['act'] == 'update_product_sale_show'){
    $n = empty($_GET['num'])? 0 : intval($_GET['num']);
    $sql = "select product_sn_code from ".$ecs->table('products')." group by product_sn_code limit $n,20 ";
    $goods_id = $GLOBALS['db']->getAll($sql);

    if(empty($goods_id)){
        make_json_error('完成');
        $res['num'] = 0;
    }
    $l = array();
    foreach($goods_id as $v){
        set_sale($v['product_sn_code']);
        $l[]=$v['product_sn_code'];
    }
    $res['num'] = $n+20;
    $res['code'] = implode(',',$l);
    make_json_result($res);

}

//修正货品问题 long
elseif ($_REQUEST['act'] == 'update_product_date'){
    $sql = "select * from ".$GLOBALS['ecs']->table('products')." group by goods_id ";
    $goods_list = $GLOBALS['db']->getAll($sql);
    ini_set('max_execution_time', '600');
    foreach($goods_list as $value){
        $sql = "select * from ".$GLOBALS['ecs']->table('products')." where goods_id = ".$value['goods_id']." group by goods_attr ";
        $attr_list = $GLOBALS['db']->getAll($sql);
        foreach($attr_list as $v){
            if(empty($v['goods_attr'])){
                $where = '';
            }else{
                $where = " and  goods_attr = '".$v['goods_attr']."'";
            }
            $psn = generate_goods_sn_code($value['goods_id'], 0,$where);
            $sql =" update ".$GLOBALS['ecs']->table('products')." set product_sn = '".$psn."' where goods_id = ".$value['goods_id'].$where;
            if ($GLOBALS['db']->query($sql))
            {
                $sql =" update ".$GLOBALS['ecs']->table('product_code')." set product_sn = '".$psn."',product_sn_code = '".$v['product_sn_code'].
                    "' where goods_id = ".$value['goods_id'].$where;
                $GLOBALS['db']->query($sql);
            }
        }
    }
    var_dump(gmtime());
}

//修正货品条码问题 long
elseif ($_REQUEST['act'] == 'update_product_code'){
    $sql = "SELECT goods_id, product_sn_code, count(product_sn_code) as num FROM ".$GLOBALS['ecs']->table('products')." where areaid = 0 group by  product_sn_code order by goods_id";
    $code_list = $GLOBALS['db']->getAll($sql);
    foreach($code_list as $k=>$value){
        if($value['num'] > 1){
            $sql = "select goods_id from ".$GLOBALS['ecs']->table('products')." where areaid = 0 and  product_sn_code = '".$value['product_sn_code']."' order by goods_id,product_id";
            $goods = $GLOBALS['db']->getAll($sql);
            if(!empty($goods[0])){
                $id = $goods[0]['goods_id'];
                //var_dump($value['product_sn_code'],$id);die();
                $sql = " select suppliers_id, country_id from ".$GLOBALS['ecs']->table('goods')." where goods_id = ".$id;
                $goods_info = $GLOBALS['db']->getRow($sql);

                $sql="select bakcose from ". $GLOBALS['ecs']->table('suppliers')." where suppliers_id = ".$goods_info['suppliers_id'];
                $bakcose=$GLOBALS['db']->getOne($sql);
                $sql="select CountryCode from ". $GLOBALS['ecs']->table('country')." where id = ".$goods_info['country_id'];
                $countrycode=$GLOBALS['db']->getOne($sql);

                $sn=substr($countrycode,-3).$GLOBALS['_CFG']['ent_code'].substr($bakcose,-4);

                $sql="select product_sn_code from " . $GLOBALS['ecs']->table('products') . " where product_sn_code like '".$sn."%' order by product_id desc LIMIT 0 , 1" ;
                $re=$GLOBALS['db']->getRow($sql);

                if(!$re){
                    $cn=0;
                }else{
                    $an=(int)substr($re['product_sn_code'],8, 4);
                    $cn=$an+1;

                }

                $s=0;
                $i = 1;
                $code = '';
                while($i){
                    $nn=(string)($cn+$s);
                    $an=$sn.str_repeat('0', 4 - strlen($nn)) . $nn;
                    $m=getCheckCode($an);
                    $sql = "select count(*) from ".$GLOBALS['ecs']->table('products')." where product_sn_code = '".$an.$m."'";
                    $ren=$GLOBALS['db']->getOne($sql);
                    $sql = "select count(*) from ".$GLOBALS['ecs']->table('product_code')." where product_sn_code = '".$an.$m."'";
                    $rem=$GLOBALS['db']->getOne($sql);
                    if(empty($ren) && empty($rem)){
                        $i = 0;
                        $code = $an.$m;
                    }else{
                        $s++;
                    }
                }

                $sql="update ".$GLOBALS['ecs']->table('products')." set product_sn_code ='".$code."' where goods_id = ".$id." and product_sn_code ='".$value['product_sn_code']."'";
                $GLOBALS['db']->query($sql);

                $sql="UPDATE ".$GLOBALS['ecs']->table('product_code')." SET product_sn_code ='".$code."'  where goods_id = ".$id." and product_sn_code ='".$value['product_sn_code']."'";
                $GLOBALS['db']->query($sql);

            }
        }
    }
}
//修正货品条码问题 long 单商品
elseif ($_REQUEST['act'] == 'update_product_code_goods'){
    $goods_id = empty($_REQUEST['goods_id']) ? 0 : intval($_REQUEST['goods_id']);

    if(!empty($goods_id)){
        $sql = "SELECT product_sn FROM ".$GLOBALS['ecs']->table('products')." where areaid = 0 and goods_id = $goods_id and product_sn_code = ''";
        $list = $GLOBALS['db']->getAll($sql);
        if(!empty($list)){
            $sql = " select suppliers_id, country_id from ".$GLOBALS['ecs']->table('goods')." where goods_id = ".$goods_id;
            $goods_info = $GLOBALS['db']->getRow($sql);

            $sql="select bakcose from ". $GLOBALS['ecs']->table('suppliers')." where suppliers_id = ".$goods_info['suppliers_id'];
            $bakcose=$GLOBALS['db']->getOne($sql);
            $sql="select CountryCode from ". $GLOBALS['ecs']->table('country')." where id = ".$goods_info['country_id'];
            $countrycode=$GLOBALS['db']->getOne($sql);

            $sn=substr($countrycode,-3).$GLOBALS['_CFG']['ent_code'].substr($bakcose,-4);

            foreach($list as $value){

                $sql="select product_sn_code from " . $GLOBALS['ecs']->table('products') . " where product_sn_code like '".$sn."%' order by product_id desc LIMIT 0 , 1" ;
                $re=$GLOBALS['db']->getRow($sql);

                if(!$re){
                    $cn=0;
                }else{
                    $an=(int)substr($re['product_sn_code'],8, 4);
                    $cn=$an+1;

                }

                $s=0;
                $i = 1;
                $code = '';
                while($i){
                    $nn=(string)($cn+$s);
                    $an=$sn.str_repeat('0', 4 - strlen($nn)) . $nn;
                    $m=getCheckCode($an);
                    $sql = "select count(*) from ".$GLOBALS['ecs']->table('products')." where product_sn_code = '".$an.$m."'";
                    $ren=$GLOBALS['db']->getOne($sql);
                    $sql = "select count(*) from ".$GLOBALS['ecs']->table('product_code')." where product_sn_code = '".$an.$m."'";
                    $rem=$GLOBALS['db']->getOne($sql);
                    if(empty($ren) && empty($rem)){
                        $i = 0;
                        $code = $an.$m;
                    }else{
                        $s++;
                    }
                }

                $sql="update ".$GLOBALS['ecs']->table('products')." set product_sn_code ='".$code."' where goods_id = ".$goods_id." and product_sn ='".$value['product_sn']."'";
                $GLOBALS['db']->query($sql);

                $sql="UPDATE ".$GLOBALS['ecs']->table('product_code')." SET product_sn_code ='".$code."'  where goods_id = ".$goods_id." and product_sn ='".$value['product_sn']."'";
                $GLOBALS['db']->query($sql);
            }
            echo '完成';
        }else{
            echo '没有空条码不用补充';
        }


    }
}
elseif ($_REQUEST['act'] == 'product_test'){
	$sql = "SELECT product_sn_code,goods_id FROM `ecs_products` where areaid=0 ";
	$product_list = $db->getAll($sql);
	foreach ($product_list as $k=>$v)
	{
		$sql = "SELECT sum(product_number) as product_number from ".$GLOBALS['ecs']->table('products')." where areaid !=0 and product_sn_code='".$v['product_sn_code']."'";
		$znum = $db->getOne($sql);
		$sql = "update ".$GLOBALS['ecs']->table('products')." set product_number=$znum where product_sn_code='".$v['product_sn_code']."' and areaid =0";
		$GLOBALS['db']->query($sql);
		$sql = "SELECT sum(product_number) as product_number from ".$GLOBALS['ecs']->table('products')." where areaid =0 and goods_id=".$v['goods_id'];
		$gnum = $db->getOne($sql);
		$sql = "update ".$GLOBALS['ecs']->table('goods')." set goods_number=$gnum where goods_id=".$v['goods_id'];
		$GLOBALS['db']->query($sql);
	}
	echo 'wancheng';die();
}
/*------------------------------------------------------ */
//-- 货品备份清空
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'product_code_empty')
{
    $link = array();
    /* 是否存在商品id */
    if (empty($_REQUEST['goods_id']))
    {
        //make_json_error($_LANG['product_id_null']);
        /* 提示页面 */
        $link[0] = array('href' => 'goods.php?act=list', 'text' => '商品列表');

        sys_msg('找不到该商品', 0, $link);
    }
    else
    {
        $goods_id = $_REQUEST['goods_id'];

        $sql="select count(*) from ".$ecs->table('yindent')." where goods_id = ".$goods_id;
        $yi =$db->getOne($sql);
        $sql1="select sum(product_number) from ".$ecs->table('products')." where goods_id = ".$goods_id;
        $pn =$db->getOne($sql1);
        if($yi > 0){
            $link[0] = array('href' => 'goods.php?act=list', 'text' => '商品列表');
            sys_msg('訂貨單中有記錄不能清空', 0, $link);
        }
        elseif( $pn > 0){
            $link[0] = array('href' => 'goods.php?act=list', 'text' => '商品列表');
            sys_msg('貨品表中有庫存不能清空', 0, $link);
        }
        else{
            $sql1 = "DELETE FROM ".$ecs->table('volume_price')." WHERE goods_id='$goods_id' AND product_sn != '0'";

            $db->query($sql1);
            /* 删除货品 */
            $sql = "DELETE FROM " . $ecs->table('products') . " WHERE goods_id = '$goods_id'";
            $result = $db->query($sql);

            if($result){
                /* 删除货品备份 */
                $sql = "DELETE FROM " . $ecs->table('product_code') . " WHERE goods_id = '$goods_id'";
                $db->query($sql);

                $sqls = "UPDATE " . $GLOBALS['ecs']->table('goods') . "
                    SET goods_number = 0, last_update = '". gmtime() ."'
                    WHERE goods_id = '$goods_id'";
                if($GLOBALS['db']->query($sqls)){
                    //记录日志
                    admin_log('', 'update', 'goods');
                }
                //记录日志
                admin_log('', 'trash', 'products');

                $url = 'goods.php?act=list';

                $link[0] = array('href' => $url, 'text' => '商品列表');

                sys_msg('清空貨品成功', 0, $link);
            }
        }

    }
}

/*------------------------------------------------------ */
//-- 货品排序、分页、查询
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'product_query')
{
    /* 是否存在商品id */
    if (empty($_REQUEST['goods_id']))
    {
        make_json_error($_LANG['sys']['wrong'] . $_LANG['cannot_found_goods']);
    }
    else
    {
        $goods_id = intval($_REQUEST['goods_id']);
    }

    /* 取出商品信息 */
    $sql = "SELECT goods_sn, goods_name, goods_type, shop_price FROM " . $ecs->table('goods') . " WHERE goods_id = '$goods_id'";
    $goods = $db->getRow($sql);
    if (empty($goods))
    {
        make_json_error($_LANG['sys']['wrong'] . $_LANG['cannot_found_goods']);
    }
    $smarty->assign('sn', sprintf($_LANG['good_goods_sn'], $goods['goods_sn']));
    $smarty->assign('price', sprintf($_LANG['good_shop_price'], $goods['shop_price']));
    $smarty->assign('goods_name', sprintf($_LANG['products_title'], $goods['goods_name']));
    $smarty->assign('goods_sn', sprintf($_LANG['products_title_2'], $goods['goods_sn']));


    /* 获取商品规格列表 */
    $attribute = get_goods_specifications_list($goods_id);
   
    if (empty($attribute))
    {
        make_json_error($_LANG['sys']['wrong'] . $_LANG['cannot_found_goods']);
    }
    foreach ($attribute as $attribute_value)
    {
        //转换成数组
        $_attribute[$attribute_value['attr_id']]['attr_values'][] = $attribute_value['attr_value'];
        $_attribute[$attribute_value['attr_id']]['attr_id'] = $attribute_value['attr_id'];
        $_attribute[$attribute_value['attr_id']]['attr_name'] = $attribute_value['attr_name'];
    }
    $attribute_count = count($_attribute);
    
    $smarty->assign('attribute_count',          $attribute_count);
    $smarty->assign('attribute',                $_attribute);
    $smarty->assign('attribute_count_3',        ($attribute_count + 3));
    $smarty->assign('product_sn',               $goods['goods_sn'] . '_');
    $smarty->assign('product_number',           $_CFG['default_storage']);

    /* 取商品的货品 */
    $product = product_list($goods_id, '');

    $smarty->assign('ur_here', $_LANG['18_product_list']);
    $smarty->assign('action_link', array('href' => 'goods.php?act=list', 'text' => $_LANG['01_goods_list']));
    $smarty->assign('product_list',  $product['product']);
    $smarty->assign('use_storage',  empty($_CFG['use_storage']) ? 0 : 1);
    $smarty->assign('goods_id',    $goods_id);
    $smarty->assign('filter',       $product['filter']);

    /* 排序标记 */
    $sort_flag  = sort_flag($product['filter']);
    $smarty->assign($sort_flag['tag'], $sort_flag['img']);

    make_json_result($smarty->fetch('product_info.htm'), '',
        array('filter' => $product['filter'], 'page_count' => $product['page_count']));
}

/*------------------------------------------------------ */
//-- 货品删除
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'product_remove')
{
    /* 检查权限 */
    check_authz_json('remove_back');

    /* 是否存在商品id */
    if (empty($_REQUEST['id']))
    {
        make_json_error($_LANG['product_id_null']);
    }
    else
    {
        $product_id_text = $_REQUEST['id'];
    }
    $products_id_list=explode('|',$product_id_text);
    $i=0;
    foreach($products_id_list as $value){
        /* 货品库存 */
        $product = get_product_info($value, 'product_number, goods_id');

        /* 删除货品 */
        $sql = "DELETE FROM " . $ecs->table('products') . " WHERE product_id = '$value'";
        $result = $db->query($sql);
        if ($result)
        {
            /* 修改商品库存 */
            if (update_goods_stock($product['goods_id'], $product_number - $product['product_number']))
            {
                //记录日志
                admin_log('', 'update', 'goods');
            }
            $i=1;
        }
    }
    if ($i)
    {
        //记录日志
        admin_log('', 'trash', 'products');

        $url = 'goods.php?act=product_query&' . str_replace('act=product_remove', '', $_SERVER['QUERY_STRING']);

        ecs_header("Location: $url\n");
        exit;
    }

}

/*------------------------------------------------------ */
//-- 货品清空
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'product_empty')
{
    $link = array();
    /* 是否存在商品id */
    if (empty($_REQUEST['goods_id']))
    {
        //make_json_error($_LANG['product_id_null']);
        /* 提示页面 */
        $link[0] = array('href' => 'goods.php?act=list', 'text' => '商品列表');

        sys_msg('找不到该商品', 0, $link);
    }
    else
    {
        $goods_id = $_REQUEST['goods_id'];

        $sql = "select product_sn_code from ".$ecs->table('products')." where goods_id=$goods_id group by product_sn_code";
        $sn_code = $db->getAll($sql);
        $ryp = 0;
        foreach($sn_code as $v){
            $sql = "select count(*) from ".$ecs->table('ygoods_log')." where product_sn_code='".$v['product_sn_code']."'";
            $ryp += $db->getOne($sql);
        }


        $sql="select count(*) from ".$ecs->table('yindent')." where goods_id = ".$goods_id;
        $yi =$db->getOne($sql);
        $sql1="select sum(product_number) from ".$ecs->table('products')." where goods_id = ".$goods_id;
        $pn =$db->getOne($sql1);
        if($yi > 0){
            $link[0] = array('href' => 'goods.php?act=list', 'text' => '商品列表');
            sys_msg('訂貨單中有記錄不能清空', 0, $link);
        }
        elseif( $pn > 0){
            $link[0] = array('href' => 'goods.php?act=list', 'text' => '商品列表');
            sys_msg('貨品表中有庫存不能清空', 0, $link);
        }
        elseif( $ryp > 0){
            make_json_error('出入库中有纪录不能清空');
        }
        else{
            $sql1 = "DELETE FROM ".$ecs->table('volume_price')." WHERE goods_id='$goods_id' AND product_sn != '0'";

            $db->query($sql1);
            /* 删除货品 */
            $sql = "DELETE FROM " . $ecs->table('products') . " WHERE goods_id = '$goods_id'";
            $result = $db->query($sql);

            if($result){
                $sqls = "UPDATE " . $GLOBALS['ecs']->table('goods') . "
                    SET goods_number = 0, last_update = '". gmtime() ."'
                    WHERE goods_id = '$goods_id'";
                if($GLOBALS['db']->query($sqls)){
                    //记录日志
                    admin_log('', 'update', 'goods');
                }
                //记录日志
                admin_log('', 'trash', 'products');

                foreach($sn_code as $v){
                    $txt = '商品ID'.$goods_id.'中的条码'.$v['product_sn_code'].'删除';
                    admin_log($txt, 'remove', 'goods');
                }

                $url = 'goods.php?act=list';

                $link[0] = array('href' => $url, 'text' => '商品列表');

                sys_msg('清空貨品成功', 0, $link);
            }
        }

    }
}

/*------------------------------------------------------ */
//-- 修改货品价格
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_product_sn')
{
    check_authz_json('goods_manage');
    $product_id_text       = $_POST['id'];
    $product_sn       = json_str_iconv(trim($_POST['val']));
    $product_sn       = ($_LANG['n_a'] == $product_sn) ? '' : $product_sn;
    $products_id_list=explode('|',$product_id_text);
    $i=0;
    foreach($products_id_list as $value){
        /* long货号可以相同
        if (check_product_sn_exist($product_sn, $product_id))
        {
            make_json_error($_LANG['sys']['wrong'] . $_LANG['exist_same_product_sn']);
        }
        */


        /* 修改 */
        $sql = "UPDATE " . $ecs->table('products') . " SET product_sn = '$product_sn' WHERE product_id = '$value'";
        $result = $db->query($sql);
        if($result){
            $i=1;
        }
    }
    if ($i)
    {
        clear_cache_files();
        make_json_result($product_sn);
    }
}
/*------------------------------------------------------ */
//-- 修改货品条码
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_product_sn_code')
{
    check_authz_json('goods_manage');
    $product_id_text       = $_POST['id'];
    $product_sn_code       = json_str_iconv(trim($_POST['val']));
    $products_id_list=explode('|',$product_id_text);

    $i=0;
    $sql = "select count(*) from ".$ecs->table('products')." where areaid = 0 and product_sn_code = '".$product_sn_code."'";
    $rs = $db->getOne($sql);
    $sql = "select count(*) from ".$ecs->table('product_code')." where product_sn_code = '".$product_sn_code."'";
    $rp = $db->getOne($sql);
    $sql = "select count(*) from ".$ecs->table('ygoods_log')." where product_sn_code = '".$product_sn_code."'";
    $ry = $db->getOne($sql);
    if(!empty($rs) || !empty($ry) || !empty($rp)){
        make_json_error('条码重复');
    }
    $sql="select product_sn_code from ".$ecs->table('products')." where product_id =".$products_id_list[0];
    $code = $db->getOne($sql);

    foreach($products_id_list as $value){
        /* long货号可以相同
        if (check_product_sn_exist($product_sn, $product_id))
        {
            make_json_error($_LANG['sys']['wrong'] . $_LANG['exist_same_product_sn']);
        }
        */

        /* 修改 */
        $sql = "UPDATE " . $ecs->table('products') . " SET product_sn_code = '$product_sn_code' WHERE product_id = '$value'";
        $result = $db->query($sql);

        if($result){
            $i=1;
        }
    }
    $sql="select * from ".$ecs->table('products')." where product_id =".$products_id_list[0];
    $res = $db->getRow($sql);
    $sql = "UPDATE " . $ecs->table('product_code') . " SET product_sn_code = '$product_sn_code' WHERE goods_id = ".$res['goods_id'].
        " and product_sn ='".$res['product_sn']."'";
    $reult = $db->query($sql);

    if ($i)
    {
        $sql = "UPDATE " . $ecs->table('ygoods_log') . " SET product_sn_code = '".$product_sn_code."' WHERE product_sn_code = '".$code."'";
        $db->query($sql);

        $txt = '商品ID'.$res['goods_id'].'中的条码'.$code.'修改为'.$product_sn_code;
        admin_log($txt, 'edit', 'goods');
        clear_cache_files();
        make_json_result($product_sn_code);
    }
}
/*------------------------------------------------------ */
//-- 修改货品直播库存
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_product_sn_zhibokucun')
{
    check_authz_json('goods_manage');
    $product_id_text       = $_POST['id'];
    $zhibokucun       = json_str_iconv(trim($_POST['val']));
    

   
        $sql = "UPDATE " . $ecs->table('products') . " SET zhibokucun = '".$zhibokucun."' WHERE product_sn_code = '".$product_id_text."'";
        $db->query($sql);
$sql="select * from ".$ecs->table('products')." WHERE product_sn_code = '".$product_id_text."'";
    $res = $db->getRow($sql);
        $txt = '商品ID'.$res['goods_id'].'中的条码'.$product_id_text.'修改直播库存数'.$zhibokucun;
        admin_log($txt, 'edit', 'goods');
        clear_cache_files();
        make_json_result($zhibokucun);
    
}
elseif ($_REQUEST['act'] == 'edit_x_start_code')
{
	check_authz_json('goods_manage');
	$nid       = $_POST['id'];
	$x_start       = json_str_iconv(trim($_POST['val']));
	$sql = "UPDATE " . $ecs->table('underwear_type') . " SET x_start = '".$x_start."' WHERE n_id = '".$nid."'";
	$db->query($sql);
	$sql ="select good_id from ". $ecs->table('underwear_type') ." WHERE n_id = '".$nid."'";
	$goods_id= $db->getOne($sql);
	$sql = "update ".$ecs->table('goods')." set pldr=0 "." where goods_id=".$goods_id;
	$db->query($sql);
	make_json_result($x_start);
}
elseif ($_REQUEST['act'] == 'edit_x_end_code')
{
	check_authz_json('goods_manage');
	$nid       = $_POST['id'];
	$x_end       = json_str_iconv(trim($_POST['val']));
	$sql = "UPDATE " . $ecs->table('underwear_type') . " SET x_end = '".$x_end."' WHERE n_id = '".$nid."'";
	$db->query($sql);
	$sql ="select good_id from". $ecs->table('underwear_type') ." WHERE n_id = '".$nid."'";
	$goods_id= $db->getOne($sql);
	$sql = "update ".$ecs->table('goods')." set pldr=0 "." where goods_id=".$goods_id;
	$db->query($sql);
	make_json_result($x_end);
}
elseif ($_REQUEST['act'] == 'edit_s_start_code')
{
	check_authz_json('goods_manage');
	$nid       = $_POST['id'];
	$s_start       = json_str_iconv(trim($_POST['val']));
	$sql = "UPDATE " . $ecs->table('underwear_type') . " SET s_start = '".$s_start."' WHERE n_id = '".$nid."'";
	$db->query($sql);
	$sql ="select good_id from ". $ecs->table('underwear_type') ." WHERE n_id = '".$nid."'";
	$goods_id= $db->getOne($sql);
	$sql = "update ".$ecs->table('goods')." set pldr=0 "." where goods_id=".$goods_id;
	$db->query($sql);
	make_json_result($s_start);
}
elseif ($_REQUEST['act'] == 'edit_s_ends_code')
{
	check_authz_json('goods_manage');
	$nid       = $_POST['id'];
	$s_ends       = json_str_iconv(trim($_POST['val']));
	$sql = "UPDATE " . $ecs->table('underwear_type') . " SET s_end = '".$s_ends."' WHERE n_id = '".$nid."'";
	$db->query($sql);
	$sql ="select good_id from ". $ecs->table('underwear_type') ." WHERE n_id = '".$nid."'";
	$goods_id= $db->getOne($sql);
	$sql = "update ".$ecs->table('goods')." set pldr=0 "." where goods_id=".$goods_id;
	$db->query($sql);
	make_json_result($s_ends);
}
/*------------------------------------------------------ */
//-- 修改货品库存
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_product_number')
{
    check_authz_json('goods_manage');

    $product_id       = intval($_POST['id']);
    $product_number       = intval($_POST['val']);

    /* 货品库存 */
    $product = get_product_info($product_id, 'product_number, goods_id');

    /* 修改货品库存 */
    $sql = "UPDATE " . $ecs->table('products') . " SET product_number = '$product_number' WHERE product_id = '$product_id'";
    $result = $db->query($sql);
    if ($result)
    {
        /* 修改商品库存 */
        if (update_goods_stock($product['goods_id'], $product_number - $product['product_number']))
        {
            clear_cache_files();
            make_json_result($product_number);
        }
    }
}

/*------------------------------------------------------ */
//-- 货品添加 执行
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'product_add_execute')
{
    admin_priv('goods_manage');

    $product['goods_id']        = intval($_POST['goods_id']);
    $product['attr']            = $_POST['attr'];
    $product['product_sn']      = $_POST['product_sn']? $_POST['product_sn']:array();
    $product['product_number']  = $_POST['product_number'];

    /* 是否存在商品id */
    if (empty($product['goods_id']))
    {
        sys_msg($_LANG['sys']['wrong'] . $_LANG['cannot_found_goods'], 1, array(), false);
    }

    /* 判断是否为初次添加 */
    $insert = true;
    if (product_number_count($product['goods_id']) > 0)
    {
        $insert = false;
    }

    /* 取出商品信息 */
    $sql = "SELECT goods_sn, goods_name, goods_type, shop_price FROM " . $ecs->table('goods') . " WHERE goods_id = '" . $product['goods_id'] . "'";
    $goods = $db->getRow($sql);
    if (empty($goods))
    {
        sys_msg($_LANG['sys']['wrong'] . $_LANG['cannot_found_goods'], 1, array(), false);
    }

    /*  */
    foreach($product['product_sn'] as $key => $value)
    {
        //过滤
        $product['product_number'][$key] = empty($product['product_number'][$key]) ? (empty($_CFG['use_storage']) ? 0 : $_CFG['default_storage']) : trim($product['product_number'][$key]); //库存

        //获取规格在商品属性表中的id
        foreach($product['attr'] as $attr_key => $attr_value)
        {
            /* 检测：如果当前所添加的货品规格存在空值或0 */
            if (empty($attr_value[$key]))
            {
                continue 2;
            }

            $is_spec_list[$attr_key] = 'true';

            $value_price_list[$attr_key] = $attr_value[$key] . chr(9) . ''; //$key，当前

            $id_list[$attr_key] = $attr_key;
        }
        $goods_attr_id = handle_goods_attr($product['goods_id'], $id_list, $is_spec_list, $value_price_list);

        /* 是否为重复规格的货品 */
        $goods_attr = sort_goods_attr_id_array($goods_attr_id);
        $goods_attr = implode('|', $goods_attr['sort']);
        if (check_goods_attr_exist($goods_attr, $product['goods_id']))
        {
            continue;
            //sys_msg($_LANG['sys']['wrong'] . $_LANG['exist_same_goods_attr'], 1, array(), false);
        }
        //货品号不为空
        if (!empty($value))
        {
            /* 检测：货品货号是否在商品表和货品表中重复 */
            if (check_goods_sn_exist($value))
            {
                continue;
                //sys_msg($_LANG['sys']['wrong'] . $_LANG['exist_same_goods_sn'], 1, array(), false);
            }
            if (check_product_sn_exist($value))
            {
                continue;
                //sys_msg($_LANG['sys']['wrong'] . $_LANG['exist_same_product_sn'], 1, array(), false);
            }
        }

        /* 插入货品表 */
        $sql = "INSERT INTO " . $GLOBALS['ecs']->table('products') . " (goods_id, goods_attr, product_sn, product_number)  VALUES ('" . $product['goods_id'] . "', '$goods_attr', '$value', '" . $product['product_number'][$key] . "')";
        if (!$GLOBALS['db']->query($sql))
        {
            continue;
            //sys_msg($_LANG['sys']['wrong'] . $_LANG['cannot_add_products'], 1, array(), false);
        }

        //货品号为空 自动补货品号
        if (empty($value))
        {
            $sql = "UPDATE " . $GLOBALS['ecs']->table('products') . "
                    SET product_sn = '" . $goods['goods_sn'] . "g_p" . $GLOBALS['db']->insert_id() . "'
                    WHERE product_id = '" . $GLOBALS['db']->insert_id() . "'";
            $GLOBALS['db']->query($sql);
        }

        /* 修改商品表库存 */
        $product_count = product_number_count($product['goods_id']);
        if (update_goods($product['goods_id'], 'goods_number', $product_count))
        {
            //记录日志
            admin_log($product['goods_id'], 'update', 'goods');
        }
    }

    clear_cache_files();

    /* 返回 */
    if ($insert)
    {
        $link[] = array('href' => 'goods.php?act=add', 'text' => $_LANG['02_goods_add']);
        $link[] = array('href' => 'goods.php?act=list', 'text' => $_LANG['01_goods_list']);
        $link[] = array('href' => 'goods.php?act=product_list&goods_id=' . $product['goods_id'], 'text' => $_LANG['18_product_list']);
    }
    else
    {
        $link[] = array('href' => 'goods.php?act=list&uselastfilter=1', 'text' => $_LANG['01_goods_list']);
        $link[] = array('href' => 'goods.php?act=edit&goods_id=' . $product['goods_id'], 'text' => $_LANG['edit_goods']);
        $link[] = array('href' => 'goods.php?act=product_list&goods_id=' . $product['goods_id'], 'text' => $_LANG['18_product_list']);
    }
    sys_msg($_LANG['save_products'], 0, $link);
}

/*------------------------------------------------------ */
//-- 货品是否显示操作
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'toggle_product_status')
{

    $product       = $_POST['id'];
    $status         = intval($_POST['val']);

    $sql="UPDATE ".$GLOBALS['ecs']->table('products')." set product_status =".$status." where product_sn_code = '".$product."'";

    if ($GLOBALS['db']->query($sql))
    {
        $txt = '货品条码：'.$product.'  修改是否显示：';
        if(empty($status)){
            $txt .='不显示';
        }else{
            $txt .='显示';
        }

        admin_log($txt, 'edit', 'goods');

        clear_cache_files();
        make_json_result($status);
    }
}
/*------------------------------------------------------ */
//-- 货品判断属性是否存在操作
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'toggle_goods_attr_status')
{

	$product       = $_POST['id'];
	$status         = intval($_POST['val']);

    $sql = "select goods_id from ".$GLOBALS['ecs']->table('products')." where product_sn_code = '".$product."'";
    $goods_id = $GLOBALS['db']->getOne($sql);

    $sql = " select count(*) from ".$GLOBALS['ecs']->table('products')." where goods_attr_status=1 and goods_id=$goods_id";
    $m = $GLOBALS['db']->getOne($sql);

	$sql="UPDATE ".$GLOBALS['ecs']->table('products')." set goods_attr_status =".$status." where product_sn_code = '".$product."'";

	if ($GLOBALS['db']->query($sql))
	{
        //判断全部属性组合不存在自动上下架商品

        $sql = " select count(*) from ".$GLOBALS['ecs']->table('products')." where goods_attr_status=1 and goods_id=$goods_id";
        $n = $GLOBALS['db']->getOne($sql);
        if(empty($n)){
            $sql="UPDATE ".$GLOBALS['ecs']->table('goods')." set is_on_sale = 0 where goods_id = $goods_id";
            $GLOBALS['db']->query($sql);
        }elseif(empty($m)){
            $sql="UPDATE ".$GLOBALS['ecs']->table('goods')." set is_on_sale = 1 where goods_id = $goods_id";
            $GLOBALS['db']->query($sql);
        }
        //end
        $txt = '货品条码：'.$product.'  修改属性组合不存在：';
        if(empty($status)){
            $txt .='不存在';
        }else{
            $txt .='存在';
        }

        admin_log($txt, 'edit', 'goods');

		clear_cache_files();
		make_json_result($status);
	}
}

/*------------------------------------------------------ */
//-- 货品判断是否一次性銷售
/*------------------------------------------------------ */
  elseif ($_REQUEST['act'] == 'toggle_one_sale')
  {

      $product       = $_POST['id'];
      $status         = intval($_POST['val']);

      if($status==1)
      {
      	$sql = "select goods_id from ".$GLOBALS['ecs']->table('products')." where product_sn_code = '".$product."'";
      	$goods_id = $GLOBALS['db']->getOne($sql);
      	$sql = "select goods_sn from ".$GLOBALS['ecs']->table('goods')." where goods_id=".$goods_id;
      	$goods_sn = $GLOBALS['db']->getOne($sql);
      	
      	$sql = "SELECT * FROM `ecs_supervise_goods` where   FIND_IN_SET('".$goods_sn."',supervise_goods_sn)";
      	$list = $GLOBALS['db']->getAll($sql);
      	foreach ($list as $key=>$value)
      	{
      		$supervise_goods_sn =  explode(",", $value['supervise_goods_sn']);
      		$str = $supervise_goods_sn;
      		foreach ($supervise_goods_sn as $k=>$v)
      		{
      			$str[$k]= trim($v);
      			if(trim($v)==$goods_sn)
      			{
      				
      				unset($str[$k]);
      			}
      			
      		}
      		
      		$str = implode(",", $str);
      		$sql = "update ".$GLOBALS['ecs']->table('supervise_goods')." set supervise_goods_sn='".$str."' where id=".$value['id'];
      		
      		$GLOBALS['db']->query($sql);
      	}
      	
      }
      $sql="UPDATE ".$GLOBALS['ecs']->table('products')." set one_sale = $status,one_sale_bak=$status where product_sn_code = '".$product."'";

      if ($GLOBALS['db']->query($sql))
      {
          $txt = '货品条码：'.$product.'  修改一次性销售：';
          if(empty($status)){
              $txt .='不是';
          }else{
              $txt .='是';
          }
          set_sale($product);
          admin_log($txt, 'edit', 'goods');
          clear_cache_files();
          make_json_result($status);
      }
      
  }
  /*------------------------------------------------------ */
  //-- 货品判断售完即止
  /*------------------------------------------------------ */
  elseif ($_REQUEST['act'] == 'toggle_sale_end')
  {
  
  	$product       = $_POST['id'];
  	$status         = intval($_POST['val']);
  
  if($status==1)
      {
      	$sql = "select goods_id from ".$GLOBALS['ecs']->table('products')." where product_sn_code = '".$product."'";
      	$goods_id = $GLOBALS['db']->getOne($sql);
      	$sql = "select goods_sn from ".$GLOBALS['ecs']->table('goods')." where goods_id=".$goods_id;
      	$goods_sn = $GLOBALS['db']->getOne($sql);
      	
      	$sql = "SELECT * FROM `ecs_supervise_goods` where   FIND_IN_SET('".$goods_sn."',supervise_goods_sn)";
      	$list = $GLOBALS['db']->getAll($sql);
      	foreach ($list as $key=>$value)
      	{
      		$supervise_goods_sn =  explode(",", $value['supervise_goods_sn']);
      		$str = $supervise_goods_sn;
      		foreach ($supervise_goods_sn as $k=>$v)
      		{
      			$str[$k]= trim($v);
      			if(trim($v)==$goods_sn)
      			{
      				
      				unset($str[$k]);
      			}
      			
      		}
      		
      		$str = implode(",", $str);
      		$sql = "update ".$GLOBALS['ecs']->table('supervise_goods')." set supervise_goods_sn='".$str."' where id=".$value['id'];
      		
      		$GLOBALS['db']->query($sql);
      	}
      	
      }
  	
  	$sql="UPDATE ".$GLOBALS['ecs']->table('products')." set sale_end = $status where product_sn_code = '".$product."'";
  
  	if ($GLOBALS['db']->query($sql))
  	{
  		$txt = '货品条码：'.$product.'  修改售完即止：';
  		if(empty($status)){
  			$txt .='不是';
  		}else{
  			$txt .='是';
  		}
  		//set_sale($product);
  		admin_log($txt, 'edit', 'goods');
  		clear_cache_files();
  		make_json_result($status);
  	}
  }
//---------------------------------------------------------------/
  /*------------------------------------------------------ */
  elseif ($_REQUEST['act'] == 'toggle_yxbh')
  {
  
  	$product       = $_POST['id'];
  	$status         = intval($_POST['val']);
  
  	$sql="UPDATE ".$GLOBALS['ecs']->table('products')." set yxbh = $status where product_sn_code = '".$product."'";
  
  	if ($GLOBALS['db']->query($sql))
  	{
  		$txt = '货品条码：'.$product.'  修改優先補貨：';
  		if(empty($status)){
  			$txt .='不是';
  		}else{
  			$txt .='是';
  		}
  		//set_sale($product);
  		admin_log($txt, 'edit', 'goods');
  		clear_cache_files();
  		make_json_result($status);
  	}
  }
//----------------------------------------------------------------/  
/*------------------------------------------------------ */
//-- 货品批量操作
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'batch_product')
{
    /* 定义返回 */
    $link[] = array('href' => 'goods.php?act=product_list&goods_id=' . $_POST['goods_id'], 'text' => $_LANG['item_list']);

    /* 批量操作 - 批量删除 */
    if ($_POST['type'] == 'drop')
    {
        //检查权限
        admin_priv('remove_back');

        //取得要操作的商品编号
        $product_id = !empty($_POST['checkboxes']) ? join(',', $_POST['checkboxes']) : 0;
        $product_bound = db_create_in($product_id);

        //取出货品库存总数
        $sum = 0;
        $goods_id = 0;
        $sql = "SELECT product_id, goods_id, product_number FROM  " . $GLOBALS['ecs']->table('products') . " WHERE product_id $product_bound";
        $product_array = $GLOBALS['db']->getAll($sql);
        if (!empty($product_array))
        {
            foreach ($product_array as $value)
            {
                $sum += $value['product_number'];
            }
            $goods_id = $product_array[0]['goods_id'];

            /* 删除货品 */
            $sql = "DELETE FROM " . $ecs->table('products') . " WHERE product_id $product_bound";
            if ($db->query($sql))
            {
                //记录日志
                admin_log('', 'delete', 'products');
            }

            /* 修改商品库存 */
            if (update_goods_stock($goods_id, -$sum))
            {
                //记录日志
                admin_log('', 'update', 'goods');
            }

            /* 返回 */
            sys_msg($_LANG['product_batch_del_success'], 0, $link);
        }
        else
        {
            /* 错误 */
            sys_msg($_LANG['cannot_found_products'], 1, $link);
        }
    }
    elseif($_POST['type'] == 'show'){
        $product_id = !empty($_POST['checkboxes']) ? join(',', $_POST['checkboxes']) : 0;
        $product_bound = db_create_in($product_id);

        $sql="update ".$ecs->table('products')." set product_status = 1 where product_sn ".$product_bound;

        $db->query($sql);

        /* 返回 */
        sys_msg('修改成功', 0, $link);
    }
    elseif($_POST['type'] == 'is_show'){
        $product_id = !empty($_POST['checkboxes']) ? join(',', $_POST['checkboxes']) : 0;
        $product_bound = db_create_in($product_id);

        $sql="update ".$ecs->table('products')." set product_status = 0 where product_sn ".$product_bound;

        $db->query($sql);

        /* 返回 */
        sys_msg('修改成功', 0, $link);
    }
    
    elseif($_POST['type'] == 'one_sale'){
        $product_id = !empty($_POST['checkboxes']) ? join(',', $_POST['checkboxes']) : 0;
        $product_bound = db_create_in($product_id);

        $sql="update ".$ecs->table('products')." set one_sale = 1 where product_sn ".$product_bound;

        $db->query($sql);

        $p = $_POST['checkboxes'];
        foreach($p as $v){
            $sql = "select product_sn_code from ".$GLOBALS['ecs']->table('products')." where product_sn='".$v."'";
            $p_c = $GLOBALS['db']->getOne($sql);
            set_sale($p_c);
        }
        /* 返回 */
        sys_msg('修改成功', 0, $link);
    }
    elseif($_POST['type'] == 'is_one_sale'){
        $product_id = !empty($_POST['checkboxes']) ? join(',', $_POST['checkboxes']) : 0;
        $product_bound = db_create_in($product_id);

        $sql="update ".$ecs->table('products')." set one_sale = 0 where product_sn ".$product_bound;

        $db->query($sql);

        /* 返回 */
        sys_msg('修改成功', 0, $link);
    }elseif($_POST['type'] == 'sale_end'){
        $product_id = !empty($_POST['checkboxes']) ? join(',', $_POST['checkboxes']) : 0;
        $product_bound = db_create_in($product_id);

        $sql="update ".$ecs->table('products')." set sale_end = 0 where product_sn ".$product_bound;
		
        $db->query($sql);

        /* 返回 */
        sys_msg('修改成功', 0, $link);
    }elseif($_POST['type'] == 'is_sale_end'){
        $product_id = !empty($_POST['checkboxes']) ? join(',', $_POST['checkboxes']) : 0;
        $product_bound = db_create_in($product_id);

        $sql="update ".$ecs->table('products')." set sale_end = 1 where product_sn ".$product_bound;
        
        $db->query($sql);

        /* 返回 */
        sys_msg('修改成功', 0, $link);
    }elseif($_POST['type'] == 'yxbh'){
        $product_id = !empty($_POST['checkboxes']) ? join(',', $_POST['checkboxes']) : 0;
        $product_bound = db_create_in($product_id);

        $sql="update ".$ecs->table('products')." set yxbh = 1 where product_sn ".$product_bound;
        
        $db->query($sql);

        /* 返回 */
        sys_msg('修改成功', 0, $link);
    }elseif($_POST['type'] == 'is_yxbh'){
        $product_id = !empty($_POST['checkboxes']) ? join(',', $_POST['checkboxes']) : 0;
        $product_bound = db_create_in($product_id);

        $sql="update ".$ecs->table('products')." set yxbh = 1 where product_sn ".$product_bound;
        
        $db->query($sql);

        /* 返回 */
        sys_msg('修改成功', 0, $link);
    }

    /* 返回 */
    sys_msg($_LANG['no_operation'], 1, $link);
}

/*------------------------------------------------------ */
//-- 商品店铺调拔
/*------------------------------------------------------ */
elseif($_REQUEST['act'] == 'goods_area'){

    $sql  = 'SELECT areaid, areaname '.
        'FROM ' .$GLOBALS['ecs']->table('area').' ORDER BY areaid DESC';
    $list = $GLOBALS['db']->getAll($sql);

    $smarty->assign('dianpu',     $list);

    $smarty->assign('ur_here',     $_LANG['03_goods_area']);
    $smarty->assign('action_link', array('href'=>'goods.php?act=list', 'text' =>  $_LANG['01_goods_list']));

    /* 显示商品列表页面 */
    assign_query_info();

    $smarty->display('goods_area.htm');
}
//取得数量
elseif($_REQUEST['act'] == 'get_area_num'){
    include_once(ROOT_PATH . 'includes/cls_json.php');
    $json = new JSON;

    //$fittings   = $json->decode($_GET['add_ids']);
    $arguments  = $json->decode($_GET['JSON']);
    $val_array = explode('_', $arguments->id);
    if(!$val_array[1]){
        make_json_error("请先添加货品");
    }else{
        $sql="select * from ".$ecs->table('products')." where product_id =".$val_array[1];
        $pro = $db->getRow($sql);
        if($arguments->area){
            //make_json_error("请先添加货品");
            if(!empty($arguments->area_start)){
                $sql="select product_number from ".$ecs->table('products')." where product_sn = '".$pro['product_sn']."' and goods_attr ='".$pro['goods_attr']."' and areaid =".$arguments->area_start;
                $start_num = $db->getOne($sql);
            }
            if(!empty($arguments->area_end)){
                $sql="select product_number from ".$ecs->table('products')." where product_sn = '".$pro['product_sn']."' and goods_attr ='".$pro['goods_attr']."' and areaid =".$arguments->area_end;
                $end_num = $db->getOne($sql);
            }
            if(empty($start_num))
            {
                $start_num = 0;
            }
            if(empty($end_num))
            {
                $end_num = 0;
            }
            $re['start_num']=$start_num;
            $re['end_num']=$end_num;
            clear_cache_files();
            make_json_result($re);

        }else{
            $sql="select sum(product_number) from ".$ecs->table('products')." where product_sn = '".$pro['product_sn']."' and goods_attr ='".$pro['goods_attr']."' and areaid =".$arguments->areaid;
            $num = $db->getOne($sql);
            //make_json_error($sql);
            $re['num']=$num;
            $re['name']=$arguments->hname;
            clear_cache_files();
            make_json_result($re);
        }
    }

}
//转移数量
elseif($_REQUEST['act'] == 'add_goods_area'){
    include_once(ROOT_PATH . 'includes/cls_json.php');
    $json = new JSON;

    //$fittings   = $json->decode($_GET['add_ids']);
    $arguments  = $json->decode($_GET['JSON']);
    $val_array = explode('_', $arguments->id);
    if(empty($arguments->id)){
        make_json_error("请选择商品");
    }
    if(empty($arguments->area_start)){
        make_json_error("请选择调出店铺");
    }
    if(empty($arguments->number)){
        make_json_error("请输入数量");
    }
    if(empty($arguments->area_end)){
        make_json_error("请选择调入店铺");
    }
    if(!$val_array[1]){
        make_json_error("请先添加货品");
    }
    $sql="select * from ".$ecs->table('products')." where product_id =".$val_array[1];
    $pro = $db->getRow($sql);

    $sql="select * from ".$ecs->table('products')." where product_sn = '".$pro['product_sn']."' and goods_attr ='".$pro['goods_attr']."' and areaid =".$arguments->area_start;
    $start_pro = $db->getRow($sql);
    $sql="select * from ".$ecs->table('products')." where product_sn = '".$pro['product_sn']."' and goods_attr ='".$pro['goods_attr']."' and areaid =".$arguments->area_end;
    $end_pro = $db->getRow($sql);

    if($arguments->number>$start_pro['product_number']){
        make_json_error("输入数量大于调出数量，请更改数量");
    }
    $dr=$start_pro['product_number']-$arguments->number;
    $add=$end_pro['product_number']+$arguments->number;

    $sql = "UPDATE " . $ecs->table('products') . " SET product_number = ".$dr."  WHERE product_id = ".$start_pro['product_id'];
    //make_json_error($sql);
    $resu = $db->query($sql);
    $sql = "UPDATE " . $ecs->table('products') . " SET product_number = ".$add."  WHERE product_id = ".$end_pro['product_id'];
    $resus=$db->query($sql);

    //写入日志
    if($resu&$resus){
        $sql = "INSERT INTO " . $GLOBALS['ecs']->table('ygoods_log') . " (uid, yindent_sn, time_log, areaid, do_log, product_sn, mes_log) " .
            "VALUES ('$_SESSION[admin_id]', '调拔', '" . gmtime() . "', '$arguments->area_start', '-$arguments->number', '".$pro['product_sn']."', '调出')";
        $GLOBALS['db']->query($sql);
        $sql = "INSERT INTO " . $GLOBALS['ecs']->table('ygoods_log') . " (uid, yindent_sn, time_log, areaid, do_log, product_sn, mes_log) " .
            "VALUES ('$_SESSION[admin_id]', '调拔', '" . gmtime() . "', '$arguments->area_end', '$arguments->number', '".$pro['product_sn']."', '调入')";
        $GLOBALS['db']->query($sql);
    }


    $sql="select goods_id, goods_name from ".$ecs->table('goods')."  where goods_id = ".$val_array[0];
    $good=$db->getRow($sql);
    $attr = get_good_products($val_array[0]," and areaid = '".$arguments->area_start."'  and product_sn='". $pro['product_sn']."'");
    $good['goods_attr']=$attr[0]['goods_attr_str'];

    $opt = array( 'value' => $start_pro['product_id']."_".$arguments->number."_".$end_pro['product_id'],
        'text' => $good['goods_name']." [".$good['goods_attr']."] ".get_areaname($arguments->area_start)."->".get_areaname($arguments->area_end)." : ".$arguments->number,
        'start_num'=>$dr,
        'end_num'=>$add,
        'data' => '');

    clear_cache_files();
    make_json_result($opt);
}
//删除转移
elseif ($_REQUEST['act'] == 'drop_goods_area'){
    include_once(ROOT_PATH . 'includes/cls_json.php');
    $json = new JSON;

    //$fittings   = $json->decode($_GET['add_ids']);
    $arguments  = $json->decode($_GET['JSON']);
    $val = explode('_', $arguments->id);

    $sql="select * from ".$ecs->table('products')." where product_id =".$val[0];
    $start_pro = $db->getRow($sql);
    $sql="select * from ".$ecs->table('products')." where product_id =".$val[2];
    $end_pro = $db->getRow($sql);

    $st_num=$start_pro['product_number']+$val[1];
    $en_num=$end_pro['product_number']-$val[1];

    $sql = "UPDATE " . $ecs->table('products') . " SET product_number = ".$st_num."  WHERE product_id = ".$val[0];
    //make_json_error($sql);
    $resu = $db->query($sql);
    $sql = "UPDATE " . $ecs->table('products') . " SET product_number = ".$en_num."  WHERE product_id = ".$val[2];
    $resus=$db->query($sql);

    //写入日志
    if($resu&$resus){
        $sql = "INSERT INTO " . $GLOBALS['ecs']->table('ygoods_log') . " (uid, yindent_sn, time_log, areaid, do_log, product_sn, mes_log) " .
            "VALUES ('$_SESSION[admin_id]', '调拔', '" . gmtime() . "', '".$start_pro['areaid']."', '$val[1]', '".$start_pro['product_sn']."', '调入')";
        $GLOBALS['db']->query($sql);
        $sql = "INSERT INTO " . $GLOBALS['ecs']->table('ygoods_log') . " (uid, yindent_sn, time_log, areaid, do_log, product_sn, mes_log) " .
            "VALUES ('$_SESSION[admin_id]', '调拔', '" . gmtime() . "', '".$end_pro['areaid']."', '-$val[1]', '".$end_pro['product_sn']."', '调出')";
        $GLOBALS['db']->query($sql);
    }

    $opt['index']=$arguments->index;
    $opt['start']=$st_num;
    $opt['end']=$en_num;

    clear_cache_files();
    make_json_result($opt);

}

/* 获取店铺名 */
function get_areaname($areaid){
    $sql="select areaname from ".$GLOBALS['ecs']->table('area')." where areaid = ".$areaid;

    return $GLOBALS['db']->getOne($sql);
}
/**
 * 列表链接
 * @param   bool    $is_add         是否添加（插入）
 * @param   string  $extension_code 虚拟商品扩展代码，实体商品为空
 * @return  array('href' => $href, 'text' => $text)
 */
function list_link($is_add = true, $extension_code = '')
{
    $href = 'goods.php?act=list';
    if (!empty($extension_code))
    {
        $href .= '&extension_code=' . $extension_code;
    }
    if (!$is_add)
    {
        $href .= '&' . list_link_postfix();
    }

    if ($extension_code == 'virtual_card')
    {
        $text = $GLOBALS['_LANG']['50_virtual_card_list'];
    }
    else
    {
        $text = $GLOBALS['_LANG']['01_goods_list'];
    }

    return array('href' => $href, 'text' => $text);
}

/**
 * 添加链接
 * @param   string  $extension_code 虚拟商品扩展代码，实体商品为空
 * @return  array('href' => $href, 'text' => $text)
 */
function add_link($extension_code = '')
{
    $href = 'goods.php?act=add';
    if (!empty($extension_code))
    {
        $href .= '&extension_code=' . $extension_code;
    }

    if ($extension_code == 'virtual_card')
    {
        $text = $GLOBALS['_LANG']['51_virtual_card_add'];
    }
    else
    {
        $text = $GLOBALS['_LANG']['02_goods_add'];
    }

    return array('href' => $href, 'text' => $text);
}


function tt($a1="",$a2="",$type=0)
{
    $a3 = array();
    $i = 0;
    if(empty($a2))
    {
    	
    	foreach ($a1 as $key=>$value)
    	{
    		$a4[$key][] = $value;
    	}
    	
    	return $a4;
    }
    foreach ($a1 as $key=>$value)
    {

        foreach ($a2 as $k=>$v)
        {
            $i++;
            if($type == 0)
            {
                $a3[$i][] = $value;
                $a3[$i][] = $v;
            }else
            {
                $tttt = count($value)+1;
                $a3[$i] = $value;
                $a3[$i][$tttt] = $v;
            }
        }
    }
    
    return $a3;
}
/**
 * 检查图片网址是否合法
 *
 * @param string $url 网址
 *
 * @return boolean
 */
function goods_parse_url($url)
{
    $parse_url = @parse_url($url);
    return (!empty($parse_url['scheme']) && !empty($parse_url['host']));
}
function array_reverse_order($array){
	$array_key = array_keys($array);
	$array_value = array_values($array);

	$array_return = array();
	for($i=1, $size_of_array=sizeof($array_key);$i<=$size_of_array;$i++){
		$array_return[$array_key[$size_of_array-$i]] = $array_value[$size_of_array-$i];
	}

	return $array_return;
}
/**
 * 保存某商品的优惠价格
 * @param   int     $goods_id    商品编号
 * @param   array   $number_list 优惠数量列表
 * @param   array   $price_list  价格列表
 * @return  void
 */
function handle_volume_price($goods_id, $number_list, $price_list,$volume_j_fc)
{
    $sql = "DELETE FROM " . $GLOBALS['ecs']->table('volume_price') .
        " WHERE price_type = '1' AND goods_id = '$goods_id'";
    $GLOBALS['db']->query($sql);


    /* 循环处理每个优惠价格 */
    foreach ($price_list AS $key => $price)
    {
        /* 价格对应的数量上下限 */
        $volume_number = $number_list[$key];

        if (!empty($price))
        {
            $sql = "INSERT INTO " . $GLOBALS['ecs']->table('volume_price') .
                " (price_type, goods_id, volume_number, volume_price,volume_j_fc) " .
                "VALUES ('1', '$goods_id', '$volume_number', '$price','$volume_j_fc[$key]')";
            $GLOBALS['db']->query($sql);
        }
    }
}
/**
 * 批量保存某商品的优惠价格
 * @param   int     $goods_id    商品编号
 * @param   array   $number_list 优惠数量列表
 * @param   array   $price_list  价格列表
 * @return  void
 */
function handle_volume_price_tow($goods_id, $number_list, $price_list,$type)
{
    $sql = "DELETE FROM " . $GLOBALS['ecs']->table('volume_price') .
        " WHERE price_type = '1' AND goods_id = '$goods_id'";
    $GLOBALS['db']->query($sql);

    $sql = "SELECT shop_price FROM ".$GLOBALS['ecs']->table('goods')."  WHERE goods_id=".$goods_id;
    $rows  = $GLOBALS['db']->getRow($sql);
    /* 循环处理每个优惠价格 */
    foreach ($price_list AS $key => $price)
    {
        /* 价格对应的数量上下限 */
        $volume_number = $number_list[$key];

        if (!empty($price))
        {
            if($type[$key] == 1)
            {
                $price = $rows['shop_price'] - $price*$rows['shop_price']/100;
            }else if($type[$key] == 2)
            {
                $price = $rows['shop_price'] - $price;
            }
            $sql = "INSERT INTO " . $GLOBALS['ecs']->table('volume_price') .
                " (price_type, goods_id, volume_number, volume_price) " .
                "VALUES ('1', '$goods_id', '$volume_number', '$price')";
            $GLOBALS['db']->query($sql);
        }
    }
}


/**
 * 批量保存某货品的优惠价格
 * @param   int     $goods_id    商品编号
 * @param   array   $number_list 优惠数量列表
 * @param   array   $price_list  价格列表
 * @return  void
 */
function handle_volume_price_three($product_sn, $number_list, $price_list,$type,$goods,$volume_j_fc)
{
    $sql = "DELETE FROM " . $GLOBALS['ecs']->table('volume_price') .
        " WHERE price_type = '1' AND product_sn = '$product_sn'";
    $GLOBALS['db']->query($sql);

    $sql = "SELECT shop_price FROM ".$GLOBALS['ecs']->table('goods')."  WHERE goods_id=".$goods;
    $rows  = $GLOBALS['db']->getRow($sql);
    /* 循环处理每个优惠价格 */
    foreach ($price_list AS $key => $price)
    {
        /* 价格对应的数量上下限 */
        $volume_number = $number_list[$key];

        if (!empty($price))
        {
            if($type[$key] == 1)
            {
                $price = $rows['shop_price'] - $price*$rows['shop_price']/100;
            }else if($type[$key] == 3)
            {
                $price = $rows['shop_price'] - $price;

            }

            $sql = "INSERT INTO " . $GLOBALS['ecs']->table('volume_price') .
                " (price_type, goods_id, volume_number, volume_price,product_sn,volume_j_fc) " .
                "VALUES ('1', '$goods', '$volume_number', '$price','$product_sn','$volume_j_fc[$key]')";
            $GLOBALS['db']->query($sql);
        }
    }
}
/**
 * 修改商品库存
 * @param   string  $goods_id   商品编号，可以为多个，用 ',' 隔开
 * @param   string  $value      字段值
 * @return  bool
 */
function update_goods_stock($goods_id, $value)
{
    if ($goods_id)
    {
        /* $res = $goods_number - $old_product_number + $product_number; */
        $sql = "UPDATE " . $GLOBALS['ecs']->table('goods') . "
                SET goods_number = goods_number + $value,
                    last_update = '". gmtime() ."'
                WHERE goods_id = '$goods_id'";
        $result = $GLOBALS['db']->query($sql);

        /* 清除缓存 */
        clear_cache_files();

        return $result;
    }
    else
    {
        return false;
    }
}
function get_attr_pricelist()
{
	$result = get_filter();
    if ($result === false)
    {
	/* 文章总数 */
        $sql = 'SELECT COUNT(*) FROM ' .$GLOBALS['ecs']->table('attr_discount_price');
        $filter['record_count'] = $GLOBALS['db']->getOne($sql);

        $filter = page_and_size($filter);
		$result = get_filter();
		
		
		
		$sql = "select * from ".$GLOBALS['ecs']->table('attr_discount_price').
		" order by pid  desc";
		
	}
    else
    {
        $sql    = $result['sql'];
        $filter = $result['filter'];
    }
		$arr = array();
    $res = $GLOBALS['db']->selectLimit($sql, $filter['page_size'], $filter['start']);

    while ($rows = $GLOBALS['db']->fetchRow($res))
    {
        //$rows['date'] = local_date($GLOBALS['_CFG']['time_format'], $rows['add_time']);

        $arr[] = $rows;
    }
		return array('arr' => $arr, 'filter' => $filter, 'page_count' => $filter['page_count'], 'record_count' => $filter['record_count']);
}

/**
 * 取得價格列表
 * @param   string  $goods_id   商品ID
 * @param   string  $areaid_rate_id 地區ID
 * @return  array   $list
 */
function get_price_area_list($goods_id, $areaid_rate_id = ''){
    $sql ="select * from ".$GLOBALS['ecs']->table('price_area')." where goods_id = ".$goods_id;
    if($areaid_rate_id){
        $sql.=" and areaid_rate = ".$areaid_rate_id;
    }
    $sql.="  order by areaid_rate,areaid";
    $res=$GLOBALS['db']->getAll($sql);
    
    $a_list = array();
    $p_price=array();
    foreach($res as $k=>$value){

        switch($value['price_type'])
        {
            case 'user_price':
                $r=array();
                $r['pa_id']=$value['id'];
                $r['id']=$value['hd_id'];
                $r['price']=$value['price'];
                $p_price[$value['areaid_rate']][$value['areaid']][$value['price_type']][$value['hd_id']] = $r;
                break;
            case 'pei_price':
                $r=array();
                $r['pa_id']=$value['id'];
                $r['id']=$value['hd_id'];
                $r['price']=$value['price'];
                $p_price[$value['areaid_rate']][$value['areaid']][$value['price_type']][$value['hd_id']] = $r;
                break;
            case 'group_price':
            	$now = gmtime();
            	$sql = "SELECT count(*) FROM ".$GLOBALS['ecs']->table('goods_activity')." WHERE act_id =".$value['hd_id']."  AND end_time >= '$now'";
            	
            	$pan = $GLOBALS['db']->getOne($sql);
            	if($pan)
            	{
	                $r=array();
	                $r['pa_id']=$value['id'];
	                $r['id']=$value['hd_id'];
	                $r['num']=$value['num'];
	                $r['price']=$value['price'];
	                $p_price[$value['areaid_rate']][$value['areaid']][$value['price_type']][$value['hd_id']][] = $r;
            	}
                break;
            case 'volume_price':
                $r=array();
                $r['pa_id']=$value['id'];
                $r['num']=$value['num'];
                $r['price']=$value['price'];
                $p_price[$value['areaid_rate']][$value['areaid']][$value['price_type']][$value['num']] = $r;
                break;
            case 'sn_volume_price':
                $r=array();
                $r['pa_id']=$value['id'];
                $r['num']=$value['num'];
                $r['product_sn']=$value['product_sn'];
                $r['price']=$value['price'];
                $p_price[$value['areaid_rate']][$value['areaid']][$value['price_type']][$r['product_sn']][] = $r;
                break;
            case 'attr_price':
                $r=array();
                $r['pa_id']=$value['id'];
                $r['id']=$value['hd_id'];
                $r['price']=$value['price'];
                $p_price[$value['areaid_rate']][$value['areaid']][$value['price_type']][$value['hd_id']] = $r;
                break;
            default:
                $p_price[$value['areaid_rate']][$value['areaid']][$value['price_type']] = $value['price'];

        }
        $p_price[$value['areaid_rate']][$value['areaid']]['code'] = $value['price_code'];
    }

    foreach($p_price as $key=>$value){
        foreach($value as $k=>$v){

            if(isset($v['user_price'])){
                $user='';
                foreach($v['user_price'] as $va){
                    $sql="select rank_name,discount from ".$GLOBALS['ecs']->table('user_rank')." where rank_id =".$va['id'];
                    $name=$GLOBALS['db']->getRow($sql);
                    if(round($va['price']) == -1 )
                    {
                        if($name['discount'] ==0)
                        {
                            $name['discount'] = 100;
                        }
                        $uprice = $v['shop_price']*$name['discount']/100;
                        $user.=$name['rank_name'].'(-1)'.':<span onclick='."listTable.edit(this,'edit_price_area_goods_list',".$va['pa_id'].")>$uprice</span><br>";
                    }else
                    {
                        $uprice = $va['price'];
                        $user.=$name['rank_name'].':<span onclick='."listTable.edit(this,'edit_price_area_goods_list',".$va['pa_id'].")>$uprice</span><br>";
                    }
                    
                }
                $v['user_price']=$user;
            }
            if(isset($v['pei_price'])){
                $pei='';
                foreach($v['pei_price'] as $vp){
                    $pei.="商品ID".$vp['id'].':<span onclick='."listTable.edit(this,'edit_price_area_goods_list',".$vp['pa_id'].")>".$vp['price']."</span><br>";
                }
                $v['pei_price']=$pei;
            }
            if(isset($v['group_price'])){
                $group='';
                foreach($v['group_price'] as $kg=>$vg){
                    foreach($vg as $vgg){
                        $group.="團購".$kg."數量".$vgg['num'].':<span onclick='."listTable.edit(this,'edit_price_area_goods_list',".$vgg['pa_id'].")>".$vgg['price']."</span><br>";
                    }
                }
                $v['group_price']=$group;

            }
            if(isset($v['volume_price'])){
                $volume='';
                foreach($v['volume_price'] as $vv){
                    $volume.="數量".$vv['num'].':<span onclick='."listTable.edit(this,'edit_price_area_goods_list',".$vv['pa_id'].")>".$vv['price']."</span><br>";
                }
                $v['volume_price']=$volume;
            }
            if(isset($v['sn_volume_price'])){

                $sn_volume='';
                foreach($v['sn_volume_price'] as $vs){
                    foreach($vs as $vss){
                        $sql="select goods_attr from ".$GLOBALS['ecs']->table('products')." where product_sn = ".$vss['product_sn'];
                        $goods_attr = $GLOBALS['db']->getOne($sql);
                        $attr_name=array();
                        if($goods_attr){
                            $pr_id=explode("|", $goods_attr);
                            foreach($pr_id as $va){
                                $sql="select attr_value from ".$GLOBALS['ecs']->table('goods_attr')." where goods_attr_id = ".$va;
                                $attr_name[]=$GLOBALS['db']->getOne($sql);
                            }
                            $att_name = implode("/",$attr_name);
                        }
                        $sn_volume.=$att_name."數量".$vss['num'].':<span onclick='."listTable.edit(this,'edit_price_area_goods_list',".$vss['pa_id'].")>".$vss['price']."</span><br>";
                    }
                }
                $v['sn_volume_price']=$sn_volume;
            }
            if(isset($v['attr_price'])){
                $attr='';
                foreach($v['attr_price'] as $vaa){
                    $sql="select a.attr_name, g.attr_value from ".$GLOBALS['ecs']->table('goods_attr')." as g,".$GLOBALS['ecs']->table('attribute').
                        " as a where g.attr_id=a.attr_id and goods_attr_id = ".$vaa['id'];
                    $re=$GLOBALS['db']->getRow($sql);
                    if(!empty($re['attr_name'])){
                        $attr.=$re['attr_name'].$re['attr_value'].':<span onclick='."listTable.edit(this,'edit_price_area_goods_list',".$vaa['pa_id'].")>".$vaa['price']."</span><br>";
                    }
                }
                $v['attr_price']=$attr;
            }
            if(round($v['give_integral']) == -1)
            {
                $v['give_integral'] = round($v['shop_price']);
            }else
            {
                $v['give_integral']=round($v['give_integral']);
            }
            if(round($v['rank_integral'] )== -1)
            {
                $v['rank_integral'] = round($v['shop_price']);
            } else
            {
                $v['rank_integral']=round($v['rank_integral']);
            }

            $v['integral']=round($v['integral']);


            $sql="select area_name from ".$GLOBALS['ecs']->table('area_exchange_rate')." where area_exchange_rate_id = ".$key;
            $v['name']=$GLOBALS['db']->getOne($sql);
            if($k){
                $v['name']=get_areaname($k)."(".$v['name'].")";
            }
            $v['areaid_rate'] = $key;
            $v['areaid'] = $k;
            $a_list[$key][$k]=$v;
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
    
    $a_list_c =array();
    foreach ($a_list as $k=>$v)
    {
        foreach ($v as $key=>$value)
        {
            $a_list_c[] = $value;
        }
    }
    
    foreach ($all_list as $k=>$v)
    {
        foreach ($a_list_c as $key=>$value)
        {
            //print_r($v['area_exchange_rate_id'].'   '.$value['areaid_rate']);
            //var_dump('<br/>');
            if($v['area_exchange_rate_id'] == $value['areaid_rate'] && $v['areaid'] == $value['areaid'])

            {
                $a_list_c[$key]['area_exchange_rate_id'] = $value['areaid_rate'];
                $a_list_c[$key]['code'] = $all_list[$k]['code'];
                $all_list[$k] = $a_list_c[$key];
            }
        }
    }

    

    $list['list']=$p_price;
    $list['list_value']=$all_list;
    
    return $list;
}
/**
 * 转义emoji方法
 * 
 * @param string $input 输入字符串
 * @return string 编码后的字符串
 */
function encodeEmoji(string $input): string
{
    // 使用正则匹配所有4字节字符（包括emoji）
    return preg_replace_callback(
        '/[\x{1F600}-\x{1F64F}\x{1F300}-\x{1F5FF}\x{1F680}-\x{1F6FF}\x{2600}-\x{26FF}\x{2700}-\x{27BF}]/u',
        function ($match) {
            return urlencode($match[0]);
        },
        $input
    );
}

/**
 * 反转义emoji方法
 * 
 * @param string $input 编码后的字符串
 * @return string 解码后的字符串
 */
function decodeEmoji(string $input): string
{
    // 解码URL编码字符并替换回emoji
    return preg_replace_callback(
        '/%..%..|%../', 
        function ($match) {
            return urldecode($match[0]);
        },
        $input
    );
}
function handle_goods_tags($goods_id, $tag_ids = array()) {
    if ($goods_id <= 0) {
        return false;
    }
    
    // 删除该商品原有的所有Tag关联
    $sql = "DELETE FROM " . $GLOBALS['ecs']->table('goods_tag') . " WHERE goods_id = '$goods_id'";
    $GLOBALS['db']->query($sql);
    
    // 插入新的Tag关联
    if (!empty($tag_ids) && is_array($tag_ids)) {
        foreach ($tag_ids as $tag_id) {
            $tag_id = intval($tag_id);
            if ($tag_id > 0) {
                $sql = "INSERT INTO " . $GLOBALS['ecs']->table('goods_tag') . " 
                        (goods_id, tag_id) VALUES ('$goods_id', '$tag_id')";
                $GLOBALS['db']->query($sql);
            }
        }
    }
    
    return true;
}
?>