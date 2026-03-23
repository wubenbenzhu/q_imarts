<?php

/**
 * ECSHOP 管理员信息以及权限管理程序
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: liubo $
 * $Id: privilege.php 17217 2011-01-19 06:29:08Z liubo $
*/

define('IN_ECS', true);

require(dirname(__FILE__) . '/includes/init.php');
require_once './includes/PHPExcel/PHPExcel.php';
include './includes/PHPExcel/PHPExcel/IOFactory.php';
//require(dirname(__FILE__) . '/includes/PHPExcel/IOFactory.php');

/* act操作项的初始化 */
if (empty($_REQUEST['act']))
{
    $_REQUEST['act'] = 'login';
}
else
{
    $_REQUEST['act'] = trim($_REQUEST['act']);
}

/* 初始化 $exc 对象 */
$exc = new exchange($ecs->table("admin_user"), $db, 'user_id', 'user_name');

/*------------------------------------------------------ */
//-- 退出登录
/*------------------------------------------------------ */
if ($_REQUEST['act'] == 'logout')
{
    /* 清除cookie */
    setcookie('ECSCP[admin_id]',   '', 1);
    setcookie('ECSCP[admin_pass]', '', 1);

    $sess->destroy_session();

    $_REQUEST['act'] = 'login';
}

/*------------------------------------------------------ */
//-- 登陆界面
/*------------------------------------------------------ */
if ($_REQUEST['act'] == 'login')
{
    header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
    header("Cache-Control: no-cache, must-revalidate");
    header("Pragma: no-cache");

    if ((intval($_CFG['captcha']) & CAPTCHA_ADMIN) && gd_version() > 0)
    {
        $smarty->assign('gd_version', gd_version());
        $smarty->assign('random',     mt_rand());
    }

    $smarty->display('login.htm');
}

/*------------------------------------------------------ */
//-- 上传excel
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'excel')
{
    /* 生成文件名 */
    $urlstr = date('Ymd');
    for ($i = 0; $i < 6; $i++)
    {
        $urlstr .= chr(mt_rand(97, 122));
    }

    $source_file = $_FILES['file']['tmp_name'];
    $target      = ROOT_PATH . DATA_DIR . '/excel/';
    $file_name   = $urlstr .'.xls';

    if (!move_upload_file($source_file, $target.$file_name))
    {
        $link[] = array('text' => $_LANG['go_back'], 'href' => 'javascript:history.back(-1)');
        sys_msg($_LANG['upfile_error'], 0, $link);
    }else{
        $path = $target.$file_name;
    }
    //var_dump($path);
    $inputFileName =$path;

    $objPHPExcel = PHPExcel_IOFactory::load($inputFileName);

    $sheetData = $objPHPExcel->getActiveSheet()->toArray(null,true,true,true);
    //var_dump($sheetData);
    $s=0;
    foreach($sheetData  as $v){
        if(!$s){
            foreach($v as $k=>$vk){
                $n[]=$k;
            }
            $s++;
        }
    }
    foreach($sheetData as $ks=>$vs){
        foreach($n as $kn=>$vn){
            if($vs[$vn]){
                $lt[$kn][]=$vs[$vn];
            }
        }
    }
    //var_dump($lt);
    for($i=1;$i<count($lt[0]);$i++){
        foreach($lt as $kl=>$vl){
            if($kl){
                $sql="select areaid from ".$ecs->table('area')." where areaname = '".$vl[0]."'";
                $areaid =$db->getOne($sql);
                $sql="SELECT `goods_id` FROM ". $ecs->table('products') ."WHERE product_sn = '" .$lt[0][$i]."'";
                $goods_id =$db->getOne($sql);
                $yindent = array(
                    'uid'         => $_SESSION['admin_id'],
                    'yindent_sn'        => '0',
                    'product_sn'    => $lt[0][$i],
                    'goods_id' =>$goods_id,
                    'areaid' => $areaid,
                    'num'      => $vl[$i],
                    'add_time' => gmtime(),

                );

                $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('yindent'), $yindent, 'INSERT');
            }
        }
    }

    if(unlink($path)){
        $sql="select g.goods_id, g.goods_name, y.d_id, y.product_sn, y.areaid, y.num from ".$ecs->table('yindent')." as y, ".$ecs->table('goods')." as g where y.goods_id = g.goods_id and y.yindent_sn = '0'";
        //make_json_error($sql);
        $res=$GLOBALS['db']->getAll($sql);
        foreach ($res AS $key => $val)
        {
            $sql="select areaname from ".$ecs->table('area')." where areaid = ".$val['areaid'];
            $areaname=$GLOBALS['db']->getOne($sql);

            $opt[$key] = array( 'value' => $val['d_id'],
                'text' => $val['goods_name'],
                'areaname'=>$areaname,
                'num'=>$val['num']);

            $opt[$key]['products'] = get_good_products($val['goods_id']," and areaid = '".$val['areaid']."'  and product_sn='". $val['product_sn']."'");
        }
    }

    //var_dump($opt);
    $smarty->assign('yindent_goods_list',      $opt);


    $sql  = 'SELECT areaid, areaname '.
        'FROM ' .$GLOBALS['ecs']->table('area').'where areaid!=0 ORDER BY areaid DESC';
    $list = $GLOBALS['db']->getAll($sql);

    $smarty->assign('dianpu',     $list);
    /* 模板赋值 */
    $smarty->assign('ur_here',     $_LANG['indent_add']);
    $smarty->assign('action_link', array('href'=>'indent.php?act=list', 'text' => '订货列表'));
    $smarty->assign('form_act',    'insert');
    $smarty->assign('action',      'add');
    $smarty->assign('select_role',  get_role_list());
    $smarty->assign('cat_list',     cat_list());
    $smarty->assign('brand_list',   get_brand_list());
    /* 显示页面 */
    assign_query_info();
    $smarty->display('indent_info.htm');

}

/*------------------------------------------------------ */
//-- 供下载的excel
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'download'){


    $objPHPExcel = new PHPExcel();
    $objPHPExcel->getProperties()->setCreator("BillHong")
        ->setLastModifiedBy("long")//创建人
        ->setTitle("订货单")//标题
        ->setSubject("订货单r")//题目
        ->setDescription("订货单")//描述
        ->setKeywords("订货单")//关键字
        ->setCategory("BillHong export to Borwser");//种类

    $char=array("A","B","C","D","E","F","G","H","I","J","K","L","M","N","O","P","Q","R","S","T","U","V","W","X","Y","Z");
    /*设置单元格的标题*/
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue('A1', '货号');
    $sql  = 'SELECT areaid, areaname '.
        'FROM ' .$GLOBALS['ecs']->table('area').'where areaid!=0 ORDER BY areaid DESC';
    $list = $GLOBALS['db']->getAll($sql);
    foreach($list as $k=>$v){
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue($char[$k+1].'1', $v['areaname']);
    }

    $objPHPExcel->getActiveSheet()->setTitle('订货单');
    $objPHPExcel->setActiveSheetIndex(0);
    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
    header("Content-Disposition:attachment;filename=yindent.xls");
    header("Content-Type:application/octet-stream");
    header("Content-Transfer-Encoding:binary");
    header("Pragma:no-cache");
    $objWriter->save('php://output');
    exit();
}

/*------------------------------------------------------ */
//-- 列表页面
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'list')
{

    $y_order = order_list();
    $smarty->assign('yorder',   $y_order['list']);
    $smarty->assign('filter',       $y_order['filter']);
    $smarty->assign('record_count', $y_order['record_count']);
    $smarty->assign('page_count',   $y_order['page_count']);
    //var_dump($y_order);
    /* 模板赋值 */
    $smarty->assign('ur_here',     $_LANG['indent']);
    $smarty->assign('action_link', array('href'=>'indent.php?act=add', 'text' => $_LANG['indent_add']));
    $smarty->assign('full_page',   1);
    //$smarty->assign('admin_list',  get_admin_userlist());

    /* 显示页面 */
    assign_query_info();
    $smarty->display('indent_list.htm');
}

/*------------------------------------------------------ */
//-- 排序、分页、查询
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'query')
{

    $y_order = order_list();
    $smarty->assign('yorder',   $y_order['list']);
   // make_json_error($y_order['list']);
    $smarty->assign('filter',       $y_order['filter']);
    $smarty->assign('record_count', $y_order['record_count']);
    $smarty->assign('page_count',   $y_order['page_count']);
    $sort_flag  = sort_flag($y_order['filter']);
    $smarty->assign($sort_flag['tag'], $sort_flag['img']);
    make_json_result($smarty->fetch('indent_list.htm'), '', array('filter' => $y_order['filter'], 'page_count' => $y_order['page_count']));
}

/*------------------------------------------------------ */
//-- 订货单店铺列表页面
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'ar_list'){

    $sn=$_REQUEST['id'];
    $sql  = 'SELECT areaid, areaname '.
        'FROM ' .$GLOBALS['ecs']->table('area').' ORDER BY areaid DESC';
    $area_list = $GLOBALS['db']->getAll($sql);
    $sql1="select status from ".$ecs->table('yindent_order')." where yindent_sn ='".$sn."'";
    $status = $GLOBALS['db']->getOne($sql1);
    if($sn){
        foreach($area_list as $value){
            $sql="select a.areaid, a.areaname, sum(y.num) as num, sum(y.ynum) as ynum, sum(y.snum) as snum from ".$ecs->table('yindent')." as y, ".$ecs->table('area')." as a where y.areaid = a.areaid and y.areaid = ".$value['areaid']." and y.yindent_sn = '".$sn."'";
            //make_json_error($sql);
            $res=$GLOBALS['db']->getRow($sql);
            if($res['areaid']){
                $alist[]=$res;
            }
        }
    }
    $smarty->assign('status',     $status);
    $smarty->assign('area_info',     $alist);
    $smarty->assign('sn',     $sn);
    /* 模板赋值 */
    $smarty->assign('ur_here',     '订货单店铺');
    $smarty->assign('action_link', array('href'=>'indent.php?act=list', 'text' =>'订货列表'));
    $smarty->assign('full_page',   1);
    $smarty->assign('view',     'area_list');
    //$smarty->assign('admin_list',  get_admin_userlist());

    /* 显示页面 */
    assign_query_info();
    $smarty->display('indent_area_list.htm');
}

/*------------------------------------------------------ */
//-- 订货单店铺详请页面
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'area_info'){

    $sn=$_REQUEST['id'];
    $areaid=$_REQUEST['areaid'];

    $sql1="select status from ".$ecs->table('yindent_order')." where yindent_sn ='".$sn."'";
    $status = $GLOBALS['db']->getOne($sql1);
    $smarty->assign('status',     $status);

    $sql="select g.goods_id, g.goods_name, y.* from ".$ecs->table('yindent')." as y, ".$ecs->table('goods')." as g where y.goods_id = g.goods_id and y.yindent_sn = '".$sn."' and y.areaid =".$areaid." order by d_id desc";
    //make_json_error($sql);
    $yindent=$GLOBALS['db']->getAll($sql);
    //var_dump($yindent);
    foreach ($yindent AS $key => $val)
    {
        $attr_name = get_good_products($val['goods_id']," and areaid = '".$val['areaid']."'  and product_sn='". $val['product_sn']."'");
        foreach($attr_name as $v){
            $yindent[$key]['goods_attr_name']=$v['goods_attr_str'];
        }
        $yindent[$key]['add_time']=local_date($GLOBALS['_CFG']['time_format'],$val['add_time']);
        if($val['up_time']){
            $yindent[$key]['up_time']=local_date($GLOBALS['_CFG']['time_format'],$val['up_time']);
        }
    }
   // var_dump($yindent);
    $smarty->assign('goods_list',     $yindent);
    //店铺名
    $sql="select areaname from ".$GLOBALS['ecs']->table('area')." where areaid =".$areaid;
    $areaname =$GLOBALS['db']->getOne($sql);
    $smarty->assign('areaname',     $areaname);
    $smarty->assign('sn',     $sn);
    /* 模板赋值 */
    $smarty->assign('ur_here',     '订货单详请');
    $smarty->assign('action_link', array('href'=>'indent.php?act=ar_list&id='.$sn, 'text' =>'订货单店铺'));
    $smarty->assign('full_page',   1);
    $smarty->assign('view',     'area_info');

    /* 显示页面 */
    assign_query_info();
    $smarty->display('indent_area_list.htm');
}

/*------------------------------------------------------ */
//-- 修改订货数量
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_num')
{
    check_authz_json('goods_manage');

    $id       = intval($_POST['id']);
    $num       = intval($_POST['val']);

    $sql="select * from ".$ecs->table('yindent')." where d_id =".$id;
    $re=$GLOBALS['db']->getAll($sql);

    /* 修改货品库存 */
    $sql = "UPDATE " . $ecs->table('yindent') . " SET num = '$num', up_time = ".gmtime()." WHERE d_id = '$id'";
    $result = $db->query($sql);
    if ($result)
    {
        if($num > $re[0]['num']){
            $s=intval($num)-intval($re[0]['num']);
            $str=get_areaname($re[0]['areaid']).":修改".$re[0]['product_sn']."数量:+".$s;
            get_log($re[0]['yindent_sn'],$str);
        }elseif($num<$re[0]['num']){
            $s=intval($num)-intval($re[0]['num']);
            $str=get_areaname($re[0]['areaid']).":修改".$re[0]['product_sn']."数量:".$s;
            get_log($re[0]['yindent_sn'],$str);
        }
            clear_cache_files();
            make_json_result($num);
    }
}

/*------------------------------------------------------ */
//-- 删除商品
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'drop_goods'){
    $id = intval($_GET['id']);
    $sql="select yindent_sn, areaid, product_sn, num from ".$ecs->table('yindent')." where d_id =".$id;
    $ar=$GLOBALS['db']->getRow($sql);
    if($id){
        $db->query("DELETE FROM " . $ecs->table('yindent') . " WHERE " . "d_id = $id");

        $str=get_areaname($ar['areaid']).":删除".$ar['product_sn']."数量:".$ar['num'];
        get_log($ar['yindent_sn'],$str);

        $link[] = array('href' => 'indent.php?act=area_info&id='.$ar['yindent_sn'].'&areaid='.$ar['areaid'], 'text' => '返回');
        sys_msg('成功', 1, $link);
    }
}

/*------------------------------------------------------ */
//-- 删除一个订货单
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'drop_order'){
    $id = $_GET['id'];
    $sql="select sum(snum) from ". $ecs->table('yindent')." where yindent_sn = '".$id."'";
    if($db->getOne($sql)){
        $link[] = array('href' => 'indent.php?act=list', 'text' => '返回');
        sys_msg('该订货单已有商品入库不能删除', 1, $link);
    }
        $db->query("DELETE FROM " . $ecs->table('yindent') . " WHERE  yindent_sn = '".$id."'");
        $db->query("DELETE FROM " . $ecs->table('yindent_order') . " WHERE  yindent_sn = '".$id."'");

        $str="删除订货单";
        get_log($id,$str);

        $link[] = array('href' => 'indent.php?act=list', 'text' => '返回');
        sys_msg('成功删除订货单：'.$id, 1, $link);

}

/*------------------------------------------------------ */
//-- 检查订货单号是否重复
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'chan_y_sn')
{
    include_once(ROOT_PATH . 'includes/cls_json.php');
    $json = new JSON;
    $ysn = $json->decode($_GET['JSON']);
   // make_json_error('11111ECS000105g_p1128');
    $sql="select count(*) from ".$ecs->table('yindent')." where yindent_sn = '".$ysn->sn."'";

    $re=$GLOBALS['db']->getOne($sql);
    $res = array();
    if($re){
        $res = array(
            'error'=>1
        );
    }else{
        $res = array(
            'error'=>0
        );
    }
    die ( $json->encode ( $res ) );
}

/*------------------------------------------------------ */
//-- 添加页面
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'add')
{
    /* 检查权限 */
    admin_priv('admin_manage');
    $sql = "DELETE FROM " .$ecs->table('yindent') .
        " WHERE yindent_sn = '0' ";

    $db->query($sql);

    $sql  = 'SELECT areaid, areaname '.
    		'FROM ' .$GLOBALS['ecs']->table('area').'where areaid!=0 ORDER BY areaid DESC';
    $list = $GLOBALS['db']->getAll($sql);
   
    $smarty->assign('dianpu',     $list);
     /* 模板赋值 */
    $smarty->assign('ur_here',     $_LANG['indent_add']);
    $smarty->assign('action_link', array('href'=>'indent.php?act=list', 'text' => '订货列表'));
    $smarty->assign('form_act',    'insert');
    $smarty->assign('action',      'add');
    $smarty->assign('select_role',  get_role_list());
    $smarty->assign('cat_list',     cat_list());
    $smarty->assign('brand_list',   get_brand_list());
    
    /* 显示页面 */
    assign_query_info();
    $smarty->display('indent_info.htm');
}
elseif ($_REQUEST['act'] == 'search_goods')
{
	include_once(ROOT_PATH . 'includes/cls_json.php');
	$json = new JSON;
	$filters = $json->decode($_GET['JSON']);

	$arr = get_goods_list($filters);

	$opt = array();
    //make_json_error('11111ECS000105g_p1128');
	//$filter->keyword = $filters->keyword;
	$sql="SELECT `goods_id` FROM ". $ecs->table('products') ."WHERE product_sn = '" . $filters->keyword."'";
    //make_json_error($sql);
	$goods_id =$db->getOne($sql);
	if(!empty($goods_id))
	{
		$sql="SELECT `goods_id`,`goods_name`,`shop_price` FROM ". $ecs->table('goods') ."WHERE goods_id = '" . $goods_id."'";
		$arr = $db->getAll($sql);
		
		foreach ($arr AS $key => $val)
		{
			$opt[$key] = array('value' => $val['goods_id'],
					'text' => $val['goods_name'],
					'data' => $val['shop_price']);
	
			$opt[$key]['products'] = get_good_products($val['goods_id']," and areaid = 0  and product_sn='". $filters->keyword."'");
		}

	}else 
	{
	
		foreach ($arr AS $key => $val)
		{
			$opt[$key] = array('value' => $val['goods_id'],
					'text' => $val['goods_name'],
					'data' => $val['shop_price']);
	
			$opt[$key]['products'] = get_good_products($val['goods_id']," and areaid = 0 ");
			
		}
	}

	make_json_result($opt);
}
/*------------------------------------------------------ */
//-- 增加一个商品
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'add_package_goods')
{
	include_once(ROOT_PATH . 'includes/cls_json.php');
	$json = new JSON;

	check_authz_json('package_manage');

	//$fittings   = $json->decode($_GET['add_ids']);
	$arguments  = $json->decode($_GET['JSON']);
    $val_array = explode('_', $arguments->id);
    if($val_array[1]){
        //make_json_error($val_array[1]);
        $sql="select product_sn from ".$ecs->table('products')." where product_id = ".$val_array[1];
        $product_sn=$GLOBALS['db']->getOne($sql);
        //make_json_error($product_sn);
    }else{
        //$sql="select goods_sn from ".$ecs->table('goods')." where goods_id = ".$val_array[0];
       // $product_sn=$GLOBALS['db']->getOne($sql);
        make_json_error("请添加该商品的货品");
    }
   // make_json_error($sql);
   $num = explode('-', $arguments->num);
   //make_json_error($num);
   $sql  = 'SELECT areaid '.
         'FROM ' .$GLOBALS['ecs']->table('area').'where areaid!=0 ORDER BY areaid DESC';
   $list = $GLOBALS['db']->getAll($sql);

   for($i=0;$i<count($list);$i++){
       if($num[$i]){
           $sl="select num from ".$ecs->table('yindent')." where areaid = ".$list[$i]['areaid']." and product_sn ='".$product_sn."' and yindent_sn = '".$arguments->ysn."'";
           $n=$GLOBALS['db']->getOne($sl);
           if($n){
                $sql="UPDATE ".$ecs->table('yindent')." set num = ".$num[$i]." where areaid= ".$list[$i]['areaid']." and product_sn ='".$product_sn."'";
               if($arguments->ysn){ //写入日志
                   if($n>$num[$i]){
                       $s=intval($num[$i])-intval($n);
                       $str=get_areaname($list[$i]['areaid']).":修改".$product_sn."数量:".$s;
                       get_log($arguments->ysn,$str);
                   }elseif($n<$num[$i]){
                       $s=intval($num[$i])-intval($n);
                       $str=get_areaname($list[$i]['areaid']).":修改".$product_sn."数量:+".$s;
                       get_log($arguments->ysn,$str);
                   }
               }
           }else{
               $sql = "INSERT INTO " . $ecs->table('yindent') . " (uid, areaid, goods_id, product_sn, num,snum,up_time,yindent_sn,add_time) " .
                   "VALUES ('$_SESSION[admin_id]', '" . $list[$i]['areaid'] . "', '" . $val_array[0] . "', '$product_sn', '$num[$i]', '0', '0', '".$arguments->ysn."', '".gmtime()."')";
                //make_json_error($sql);
               if($arguments->ysn){ //写入日志
                   $str=get_areaname($list[$i]['areaid']).":新增".$product_sn."数量:".$num[$i];
                   get_log($arguments->ysn,$str);
               }
           }
           $GLOBALS['db']->query($sql);
       }
   }
    $sql="select g.goods_id, g.goods_name, y.d_id, y.product_sn, y.areaid, y.num from ".$ecs->table('yindent')." as y, ".$ecs->table('goods')." as g where y.goods_id = g.goods_id and y.yindent_sn = '".$arguments->ysn."'";
    //make_json_error($sql);
    $res=$GLOBALS['db']->getAll($sql);
    foreach ($res AS $key => $val)
    {
        $sql="select areaname from ".$ecs->table('area')." where areaid = ".$val['areaid'];
        $areaname=$GLOBALS['db']->getOne($sql);

        $opt[$key] = array( 'value' => $val['d_id'],
                            'text' => $val['goods_name'],
                            'areaname'=>$areaname,
                            'num'=>$val['num'],
                            'data' => '');

        $opt[$key]['products'] = get_good_products($val['goods_id']," and areaid = '".$val['areaid']."'  and product_sn='". $val['product_sn']."'");
    }

	clear_cache_files();
	make_json_result($opt);
}

/*------------------------------------------------------ */
//-- 增加多个商品
/*------------------------------------------------------ */
elseif($_REQUEST['act'] == 'add_list_goods'){
    include_once(ROOT_PATH . 'includes/cls_json.php');
    $json = new JSON;

    check_authz_json('package_manage');

    //$fittings   = $json->decode($_GET['add_ids']);
    $arguments  = $json->decode($_GET['JSON']);
    //make_json_error($arguments->id);
    $val_array = explode(',', $arguments->id);
    foreach($val_array as $v){
        $id=explode('_', $v);
        if($id[1]){
            $sql="select product_sn from ".$ecs->table('products')." where product_id = ".$id[1];
            $product_sn=$GLOBALS['db']->getOne($sql);
        }else{
            make_json_error("请添加该商品的货品");
        }

        $num = explode('-', $arguments->num);
        //make_json_error($num);
        $sql  = 'SELECT areaid '.
            'FROM ' .$GLOBALS['ecs']->table('area').'where areaid!=0 ORDER BY areaid DESC';
        $list = $GLOBALS['db']->getAll($sql);

        for($i=0;$i<count($list);$i++){
            if($num[$i]){
                $sl="select num from ".$ecs->table('yindent')." where areaid = ".$list[$i]['areaid']." and product_sn ='".$product_sn."' and yindent_sn = '".$arguments->ysn."'";
                $n=$GLOBALS['db']->getOne($sl);
                if($n){
                    $sql="UPDATE ".$ecs->table('yindent')." set num = ".$num[$i]." where areaid= ".$list[$i]['areaid']." and product_sn ='".$product_sn."'";
                    if($arguments->ysn){ //写入日志
                        if($n>$num[$i]){
                            $s=intval($num[$i])-intval($n);
                            $str=get_areaname($list[$i]['areaid']).":修改".$product_sn."数量:".$s;
                            get_log($arguments->ysn,$str);
                        }elseif($n<$num[$i]){
                            $s=intval($num[$i])-intval($n);
                            $str=get_areaname($list[$i]['areaid']).":修改".$product_sn."数量:+".$s;
                            get_log($arguments->ysn,$str);
                        }
                    }
                }else{
                    $sql = "INSERT INTO " . $ecs->table('yindent') . " (uid, areaid, goods_id, product_sn, num,snum,up_time,yindent_sn,add_time) " .
                        "VALUES ('$_SESSION[admin_id]', '" . $list[$i]['areaid'] . "', '" . $id[0] . "', '$product_sn', '$num[$i]', '0', '0', '".$arguments->ysn."', '".gmtime()."')";
                    //make_json_error($sql);
                    if($arguments->ysn){ //写入日志
                        $str=get_areaname($list[$i]['areaid']).":新增".$product_sn."数量:".$num[$i];
                        get_log($arguments->ysn,$str);
                    }
                }
                $GLOBALS['db']->query($sql);
            }
        }
    }
    $sql="select g.goods_id, g.goods_name, y.d_id, y.product_sn, y.areaid, y.num from ".$ecs->table('yindent')." as y, ".$ecs->table('goods')." as g where y.goods_id = g.goods_id and y.yindent_sn = '".$arguments->ysn."'";
    //make_json_error($sql);
    $res=$GLOBALS['db']->getAll($sql);
    foreach ($res AS $key => $val)
    {
        $sql="select areaname from ".$ecs->table('area')." where areaid = ".$val['areaid'];
        $areaname=$GLOBALS['db']->getOne($sql);

        $opt[$key] = array( 'value' => $val['d_id'],
            'text' => $val['goods_name'],
            'areaname'=>$areaname,
            'num'=>$val['num'],
            'data' => '');

        $opt[$key]['products'] = get_good_products($val['goods_id']," and areaid = '".$val['areaid']."'  and product_sn='". $val['product_sn']."'");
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

    $arguments  = $json->decode($_GET['JSON']);
    $id = explode('-', $arguments->id);
    foreach($id as $v){
        if($v){
            $sql="select * from ".$ecs->table('yindent')." where d_id =".$v;
            $re=$GLOBALS['db']->getAll($sql);

            $sql = "DELETE FROM " .$ecs->table('yindent') ." WHERE d_id=".$v;
            $GLOBALS['db']->query($sql);
            if($arguments->ysn){ //写入日志
                $str=get_areaname($re[0]['areaid']).":删除".$re[0]['product_sn']."数量:".$re[0]['num'];
                get_log($arguments->ysn,$str);
            }
        }
    }

    $sql="select g.goods_id, g.goods_name, y.d_id, y.product_sn, y.areaid, y.num from ".$ecs->table('yindent')." as y, ".$ecs->table('goods')." as g where y.goods_id = g.goods_id and y.yindent_sn = '".$arguments->ysn."'";
    //make_json_error($sql);
    $res=$GLOBALS['db']->getAll($sql);
    foreach ($res AS $key => $val)
    {
        $sql="select areaname from ".$ecs->table('area')." where areaid = ".$val['areaid'];
        $areaname=$GLOBALS['db']->getOne($sql);

        $opt[$key] = array( 'value' => $val['d_id'],
            'text' => $val['goods_name'],
            'areaname'=>$areaname,
            'num'=>$val['num'],
            'data' => '');

        $opt[$key]['products'] = get_good_products($val['goods_id']," and areaid = '".$val['areaid']."'  and product_sn='". $val['product_sn']."'");
    }


    clear_cache_files();
    make_json_result($opt);
}

/*------------------------------------------------------ */
//-- 删除多个商品
/*------------------------------------------------------ */
elseif($_REQUEST['act']=='drop_list_goods'){
    include_once(ROOT_PATH . 'includes/cls_json.php');
    $json = new JSON;

    check_authz_json('package_manage');

    $arguments  = $json->decode($_GET['JSON']);
    $id = explode(',', $arguments->id);

    foreach($id as $v){
        if($v){
            $sql="select * from ".$ecs->table('yindent')." where d_id =".$v;
            $re=$GLOBALS['db']->getAll($sql);

            $sql = "DELETE FROM " .$ecs->table('yindent') ." WHERE d_id=".$v;
            $GLOBALS['db']->query($sql);
            if($arguments->ysn){ //写入日志
                $str=get_areaname($re[0]['areaid']).":删除".$re[0]['product_sn']."数量:".$re[0]['num'];
                get_log($arguments->ysn,$str);
            }
        }
    }

    $sql="select g.goods_id, g.goods_name, y.d_id, y.product_sn, y.areaid, y.num from ".$ecs->table('yindent')." as y, ".$ecs->table('goods')." as g where y.goods_id = g.goods_id and y.yindent_sn = '".$arguments->ysn."'";
    //make_json_error($sql);
    $res=$GLOBALS['db']->getAll($sql);
    foreach ($res AS $key => $val)
    {
        $sql="select areaname from ".$ecs->table('area')." where areaid = ".$val['areaid'];
        $areaname=$GLOBALS['db']->getOne($sql);

        $opt[$key] = array( 'value' => $val['d_id'],
            'text' => $val['goods_name'],
            'areaname'=>$areaname,
            'num'=>$val['num'],
            'data' => '');

        $opt[$key]['products'] = get_good_products($val['goods_id']," and areaid = '".$val['areaid']."'  and product_sn='". $val['product_sn']."'");
    }


    clear_cache_files();
    make_json_result($opt);
}

/*------------------------------------------------------ */
//-- 添加处理
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'insert')
{
    $sn = $_POST['yindent_sn'];

    $sql="select count(*) from ".$ecs->table('yindent')." where yindent_sn = '0'";
    if(!$GLOBALS['db']->getOne($sql)){
        $link[] = array('text' => $_LANG['indent'], 'href'=>'indent.php?act=list');
        $link[] = array('text' => $_LANG['indent_add'], 'href'=>'indent.php?act=add');
        sys_msg('订货单没有商品',0,$link);
    }

    $sql="UPDATE ".$ecs->table('yindent')." set yindent_sn = '".$sn."' where yindent_sn = '0'";

    if($GLOBALS['db']->query($sql)){
        $sql = "INSERT INTO " . $ecs->table('yindent_order') . " (yindent_sn, uid, add_time, up_time, status) " .
            "VALUES ('".$sn."', '$_SESSION[admin_id]', '" . gmtime() . "', '0', '1')";
        $GLOBALS['db']->query($sql);

        get_log($sn,'订货单创建');//写入日志
    }


    $link[] = array('text' => $_LANG['indent'], 'href'=>'indent.php?act=list');
    $link[] = array('text' => $_LANG['indent_add'], 'href'=>'indent.php?act=add');
    sys_msg('添加订货单：'.$sn."成功",0,$link);

 }

/*------------------------------------------------------ */
//-- 编辑
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit')
{

    $sn = !empty($_REQUEST['id']) ? $_REQUEST['id'] : 0;
    $sql="select sum(snum) from ".$ecs->table('yindent')." where yindent_sn ='".$sn."'";
    $snum=$GLOBALS['db']->getOne($sql);
    if($snum){
        $link[] = array('text' => $_LANG['indent'], 'href'=>'indent.php?act=list');
        sys_msg('该订货单已有货入库不能修改',0,$link);

    }

    $sql="select g.goods_id, g.goods_name, y.d_id, y.product_sn, y.areaid, y.num from ".$ecs->table('yindent')." as y, ".$ecs->table('goods')." as g where y.goods_id = g.goods_id and y.yindent_sn = '".$sn."'";
    //make_json_error($sql);
    $res=$GLOBALS['db']->getAll($sql);
    foreach ($res AS $key => $val)
    {
        $sql="select areaname from ".$ecs->table('area')." where areaid = ".$val['areaid'];
        $areaname=$GLOBALS['db']->getOne($sql);

        $opt[$key] = array( 'value' => $val['d_id'],
            'text' => $val['goods_name'],
            'areaname'=>$areaname,
            'num'=>$val['num']);

        $opt[$key]['products'] = get_good_products($val['goods_id']," and areaid = '".$val['areaid']."'  and product_sn='". $val['product_sn']."'");
    }
    $smarty->assign('yindent_goods_list',      $opt);

    $sql  = 'SELECT areaid, areaname '.
        'FROM ' .$GLOBALS['ecs']->table('area').'where areaid!=0 ORDER BY areaid DESC';
    $list = $GLOBALS['db']->getAll($sql);

    $smarty->assign('dianpu',     $list);
    $smarty->assign('yindent_sn',     $sn);
    /* 模板赋值 */
    $smarty->assign('ur_here',     '订货修改');
    $smarty->assign('action_link', array('href'=>'indent.php?act=list', 'text' => '订货列表'));

    $smarty->assign('form_act',    'update');
    $smarty->assign('action',      'edit');

    assign_query_info();
    $smarty->display('indent_info.htm');
}


/*------------------------------------------------------ */
//-- 编辑个人资料
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'modif')
{
    /* 不能编辑demo这个管理员 */
    if ($_SESSION['admin_name'] == 'demo')
    {
       $link[] = array('text' => $_LANG['back_admin_list'], 'href'=>'privilege.php?act=list');
       sys_msg($_LANG['edit_admininfo_cannot'], 0, $link);
    }

    include_once('includes/inc_menu.php');
    include_once('includes/inc_priv.php');

    /* 包含插件菜单语言项 */
    $sql = "SELECT code FROM ".$ecs->table('plugins');
    $rs = $db->query($sql);
    while ($row = $db->FetchRow($rs))
    {
        /* 取得语言项 */
        if (file_exists(ROOT_PATH.'plugins/'.$row['code'].'/languages/common_'.$_CFG['lang'].'.php'))
        {
            include_once(ROOT_PATH.'plugins/'.$row['code'].'/languages/common_'.$_CFG['lang'].'.php');
        }

        /* 插件的菜单项 */
        if (file_exists(ROOT_PATH.'plugins/'.$row['code'].'/languages/inc_menu.php'))
        {
            include_once(ROOT_PATH.'plugins/'.$row['code'].'/languages/inc_menu.php');
        }
    }

    foreach ($modules AS $key => $value)
    {
        ksort($modules[$key]);
    }
    ksort($modules);

    foreach ($modules AS $key => $val)
    {
        if (is_array($val))
        {
            foreach ($val AS $k => $v)
            {
                if (is_array($purview[$k]))
                {
                    $boole = false;
                    foreach ($purview[$k] as $action)
                    {
                         $boole = $boole || admin_priv($action, '', false);
                    }
                    if (!$boole)
                    {
                        unset($modules[$key][$k]);
                    }
                }
                elseif (! admin_priv($purview[$k], '', false))
                {
                    unset($modules[$key][$k]);
                }
            }
        }
    }

    /* 获得当前管理员数据信息 */
    $sql = "SELECT user_id, user_name, email, nav_list ".
           "FROM " .$ecs->table('admin_user'). " WHERE user_id = '".$_SESSION['admin_id']."'";
    $user_info = $db->getRow($sql);

    /* 获取导航条 */
    $nav_arr = (trim($user_info['nav_list']) == '') ? array() : explode(",", $user_info['nav_list']);
    $nav_lst = array();
    foreach ($nav_arr AS $val)
    {
        $arr              = explode('|', $val);
        $nav_lst[$arr[1]] = $arr[0];
    }

    /* 模板赋值 */
    $smarty->assign('lang',        $_LANG);
    $smarty->assign('ur_here',     $_LANG['modif_info']);
    $smarty->assign('action_link', array('text' => $_LANG['admin_list'], 'href'=>'privilege.php?act=list'));
    $smarty->assign('user',        $user_info);
    $smarty->assign('menus',       $modules);
    $smarty->assign('nav_arr',     $nav_lst);

    $smarty->assign('form_act',    'update_self');
    $smarty->assign('action',      'modif');

    /* 显示页面 */
    assign_query_info();
    $smarty->display('privilege_info.htm');
}

/*------------------------------------------------------ */
//-- 为管理员分配权限
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'allot')
{
    include_once(ROOT_PATH . 'languages/' .$_CFG['lang']. '/admin/priv_action.php');

    admin_priv('allot_priv');
    if ($_SESSION['admin_id'] == $_GET['id'])
    {
        admin_priv('all');
    }

    /* 获得该管理员的权限 */
    $priv_str = $db->getOne("SELECT action_list FROM " .$ecs->table('admin_user'). " WHERE user_id = '$_GET[id]'");

    /* 如果被编辑的管理员拥有了all这个权限，将不能编辑 */
    if ($priv_str == 'all')
    {
       $link[] = array('text' => $_LANG['back_admin_list'], 'href'=>'privilege.php?act=list');
       sys_msg($_LANG['edit_admininfo_cannot'], 0, $link);
    }

    /* 获取权限的分组数据 */
    $sql_query = "SELECT action_id, parent_id, action_code,relevance FROM " .$ecs->table('admin_action').
                 " WHERE parent_id = 0";
    $res = $db->query($sql_query);
    while ($rows = $db->FetchRow($res))
    {
        $priv_arr[$rows['action_id']] = $rows;
    }

    /* 按权限组查询底级的权限名称 */
    $sql = "SELECT action_id, parent_id, action_code,relevance FROM " .$ecs->table('admin_action').
           " WHERE parent_id " .db_create_in(array_keys($priv_arr));
    $result = $db->query($sql);
    while ($priv = $db->FetchRow($result))
    {
        $priv_arr[$priv["parent_id"]]["priv"][$priv["action_code"]] = $priv;
    }

    // 将同一组的权限使用 "," 连接起来，供JS全选
    foreach ($priv_arr AS $action_id => $action_group)
    {
        $priv_arr[$action_id]['priv_list'] = join(',', @array_keys($action_group['priv']));

        foreach ($action_group['priv'] AS $key => $val)
        {
            $priv_arr[$action_id]['priv'][$key]['cando'] = (strpos($priv_str, $val['action_code']) !== false || $priv_str == 'all') ? 1 : 0;
        }
    }

    /* 赋值 */
    $smarty->assign('lang',        $_LANG);
    $smarty->assign('ur_here',     $_LANG['allot_priv'] . ' [ '. $_GET['user'] . ' ] ');
    $smarty->assign('action_link', array('href'=>'privilege.php?act=list', 'text' => $_LANG['admin_list']));
    $smarty->assign('priv_arr',    $priv_arr);
    $smarty->assign('form_act',    'update_allot');
    $smarty->assign('user_id',     $_GET['id']);

    /* 显示页面 */
    assign_query_info();
    $smarty->display('privilege_allot.htm');
}

/*------------------------------------------------------ */
//-- 更新管理员的权限
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'update_allot')
{
    admin_priv('admin_manage');

    /* 取得当前管理员用户名 */
    $admin_name = $db->getOne("SELECT user_name FROM " .$ecs->table('admin_user'). " WHERE user_id = '$_POST[id]'");

    /* 更新管理员的权限 */
    $act_list = @join(",", $_POST['action_code']);
    $sql = "UPDATE " .$ecs->table('admin_user'). " SET action_list = '$act_list', role_id = '' ".
           "WHERE user_id = '$_POST[id]'";

    $db->query($sql);
    /* 动态更新管理员的SESSION */
    if ($_SESSION["admin_id"] == $_POST['id'])
    {
        $_SESSION["action_list"] = $act_list;
    }

    /* 记录管理员操作 */
    admin_log(addslashes($admin_name), 'edit', 'privilege');

    /* 提示信息 */
    $link[] = array('text' => $_LANG['back_admin_list'], 'href'=>'privilege.php?act=list');
    sys_msg($_LANG['edit'] . "&nbsp;" . $admin_name . "&nbsp;" . $_LANG['action_succeed'], 0, $link);

}

/*------------------------------------------------------ */
//-- 删除一个管理员
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'remove')
{
    check_authz_json('admin_drop');

    $id = intval($_GET['id']);

    /* 获得管理员用户名 */
    $admin_name = $db->getOne('SELECT user_name FROM '.$ecs->table('admin_user')." WHERE user_id='$id'");

    /* demo这个管理员不允许删除 */
    if ($admin_name == 'demo')
    {
        make_json_error($_LANG['edit_remove_cannot']);
    }

    /* ID为1的不允许删除 */
    if ($id == 1)
    {
        make_json_error($_LANG['remove_cannot']);
    }

    /* 管理员不能删除自己 */
    if ($id == $_SESSION['admin_id'])
    {
        make_json_error($_LANG['remove_self_cannot']);
    }

    if ($exc->drop($id))
    {
        $sess->delete_spec_admin_session($id); // 删除session中该管理员的记录

        admin_log(addslashes($admin_name), 'remove', 'privilege');
        clear_cache_files();
    }

    $url = 'indent.php?act=query&' . str_replace('act=remove', '', $_SERVER['QUERY_STRING']);

    ecs_header("Location: $url\n");
    exit;
}


/* 添加日志
//sn 订货单号  log日志内容
*/
function get_log($sn,$log){
    $sql = "INSERT INTO " . $GLOBALS['ecs']->table('yindent_log') . " (uid, yindent_sn, dr_log, dr_time) " .
        "VALUES ('$_SESSION[admin_id]', '".$sn."', '$log', '" . gmtime() . "')";
    $GLOBALS['db']->query($sql);
}

/* 获取店铺名 */
function get_areaname($areaid){
    $sql="select areaname from ".$GLOBALS['ecs']->table('area')." where areaid = ".$areaid;

    return $GLOBALS['db']->getOne($sql);
}

/* 获取订货单日志列表 */
function order_list()
{
    $result = get_filter();
    if ($result === false)
    {

        $where = 'WHERE 1 ';

        /* 分页大小 */
        $filter['page'] = empty($_REQUEST['page']) || (intval($_REQUEST['page']) <= 0) ? 1 : intval($_REQUEST['page']);

        if (isset($_REQUEST['page_size']) && intval($_REQUEST['page_size']) > 0)
        {
            $filter['page_size'] = intval($_REQUEST['page_size']);
        }
        elseif (isset($_COOKIE['ECSCP']['page_size']) && intval($_COOKIE['ECSCP']['page_size']) > 0)
        {
            $filter['page_size'] = intval($_COOKIE['ECSCP']['page_size']);
        }
        else
        {
            $filter['page_size'] = 15;
        }

        $sql = "SELECT COUNT(*) FROM " . $GLOBALS['ecs']->table('yindent_order') . $where;

        $filter['record_count']   = $GLOBALS['db']->getOne($sql);
        $filter['page_count']     = $filter['record_count'] > 0 ? ceil($filter['record_count'] / $filter['page_size']) : 1;

        /* 查询 */
        $sql = "SELECT *" .
            " FROM " . $GLOBALS['ecs']->table('yindent_order').$where.
            " order by yy_id desc LIMIT " . ($filter['page'] - 1) * $filter['page_size'] . ",$filter[page_size]";

        /*foreach (array('order_sn', 'consignee', 'email', 'address', 'zipcode', 'tel', 'user_name') AS $val)
        {
            $filter[$val] = stripslashes($filter[$val]);
        }
        set_filter($filter, $sql);*/
    }
    else
    {
        $sql    = $result['sql'];
        $filter = $result['filter'];
    }

    $row = $GLOBALS['db']->getAll($sql);

    /* 格式话数据 */
    foreach ($row AS $key => $value)
    {
        $row[$key]['add_time'] = local_date($GLOBALS['_CFG']['time_format'], $value['add_time']);
        if($value['up_time']){
            $row[$key]['up_time'] = local_date($GLOBALS['_CFG']['time_format'], $value['up_time']);
        }

        $sql="select sum(num) as num, sum(ynum) as ynum, sum(snum) as snum from ".$GLOBALS['ecs']->table('yindent'). " where yindent_sn = ".$value['yindent_sn'];
        $re = $GLOBALS['db']->getRow($sql);
        $row[$key]['all_num']=$re['num'];
        $row[$key]['all_ynum']=$re['ynum'];
        $row[$key]['all_snum']=$re['snum'];
    }
    $arr = array('list' => $row, 'filter' => $filter, 'page_count' => $filter['page_count'], 'record_count' => $filter['record_count']);

  // var_dump($arr['list']);
    return $arr;
}

/* 获取管理员列表 */
function get_admin_userlist()
{
    $list = array();
    $sql  = 'SELECT user_id, user_name, email, add_time, last_login, areaid '.
            'FROM ' .$GLOBALS['ecs']->table('admin_user').' where areaid <> 0 and ruku =0 ORDER BY user_id DESC';
    $list = $GLOBALS['db']->getAll($sql);

    foreach ($list AS $key=>$val)
    {
    	$sql1 = 'SELECT areaname FROM '.$GLOBALS['ecs']->table('area').' where areaid ='.$val['areaid'];
    	$ec_salt =$GLOBALS['db']->getOne($sql1);
        $list[$key]['areaname']     = $ec_salt;

    }

    return $list;
}

/* 清除购物车中过期的数据 */
function clear_cart()
{
    /* 取得有效的session */
    $sql = "SELECT DISTINCT session_id " .
            "FROM " . $GLOBALS['ecs']->table('cart') . " AS c, " .
                $GLOBALS['ecs']->table('sessions') . " AS s " .
            "WHERE c.session_id = s.sesskey ";
    $valid_sess = $GLOBALS['db']->getCol($sql);

    // 删除cart中无效的数据
    $sql = "DELETE FROM " . $GLOBALS['ecs']->table('cart') .
            " WHERE session_id NOT " . db_create_in($valid_sess);
    $GLOBALS['db']->query($sql);
}

/* 获取角色列表 */
function get_role_list()
{
    $list = array();
    $sql  = 'SELECT role_id, role_name, action_list '.
            'FROM ' .$GLOBALS['ecs']->table('role');
    $list = $GLOBALS['db']->getAll($sql);
    return $list;
}

?>
