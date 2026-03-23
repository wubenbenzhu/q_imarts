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
require_once(ROOT_PATH . 'includes/lib_goods.php');
require_once(ROOT_PATH . '/' . ADMIN_PATH . '/includes/lib_goods.php');
include_once(ROOT_PATH . '/includes/cls_image.php');
$image = new cls_image($_CFG['bgcolor']);
if ($_REQUEST['act'] == 'list_usert')
{
	
	$sql = "select * from ".$ecs->table('users')." where areaid in(1,2) ";
	$list = $GLOBALS['db']->getAll($sql);
	foreach ($list as $key=>$value)
	{
		$sql = "select user_id from ".$ecs->table('reg_extend_info')." where user_id=".$value['user_id']." and reg_field_id=8 ";
		$user_id = $GLOBALS['db']->getOne($sql);
		if($user_id)
		{
			$sql = "insert into ".$ecs->table('reg_extend_info')." (user_id,reg_field_id,content) value ( ".$value['user_id'].", 8, '853')";
	        $GLOBALS['db']->query($sql);
	        echo $user_id."<br/>";
		}
		
	}
	echo 11111; die();

	
}
/* act操作项的初始化 */
if (empty($_REQUEST['act']))
{
    $_REQUEST['act'] = 'list';
}

else
{
    $_REQUEST['act'] = trim($_REQUEST['act']);
}

/* 初始化 $exc 对象 */
$exc = new exchange($ecs->table("area"), $db, 'areaid', 'areaname');


/*------------------------------------------------------ */
//-- 列表页面
/*------------------------------------------------------ */
if ($_REQUEST['act'] == 'list')
{
    /* 模板赋值 */
    $smarty->assign('ur_here',     $_LANG['area_list']);
    $smarty->assign('full_page',   1);
    $list = get_admin_userlist();
    $smarty->assign('admin_list',  $list['list']);
    $smarty->assign('filter',      $list['filter']);
    $smarty->assign('rate_list',  get_role_list());

    $sort_flag  = sort_flag($list['filter']);
	if(isset($sort_flag['tag'])&&isset($sort_flag['img']))
    $smarty->assign($sort_flag['tag'], $sort_flag['img']);
    /* 显示页面 */
    assign_query_info();
    $smarty->display('areat_list.htm');
}


/*------------------------------------------------------ */
//-- 修改是否线上
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'toggle_on_sale')
{
    check_authz_json('goods_manage');

    $areaid       = intval($_POST['id']);
    $online        = intval($_POST['val']);

    $sql ="UPDATE ".$ecs->table('area')." SET state = '".$online."' WHERE areaid ='".$areaid ."'";

    if ($db->query($sql)){   
        clear_cache_files();
        make_json_result($online);
    }
}


/*------------------------------------------------------ */
//-- 修改是否只做服务
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'toggle_only_fuwu')
{
    check_authz_json('goods_manage');

    $areaid       = intval($_POST['id']);
    $is_only_fuwu = intval($_POST['val']);

    $sql ="UPDATE ".$ecs->table('area')." SET is_only_fuwu = '".$is_only_fuwu."' WHERE areaid ='".$areaid ."'";

    if ($db->query($sql)){   
        clear_cache_files();
        make_json_result($is_only_fuwu);
    }
}

/*------------------------------------------------------ */
//-- 修改店铺名字
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_areaname')
{
    check_authz_json('goods_manage');

    $areaid       = intval($_POST['id']);
    $areaname     = json_str_iconv(trim($_POST['val']));

    $sql ="UPDATE ".$ecs->table('area')." SET areaname = '".$areaname."' WHERE areaid ='".$areaid ."'";

    if ($db->query($sql)){   
        clear_cache_files();
        make_json_result($areaname);
    }
}

/*------------------------------------------------------ */
//-- 修改店铺地区
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_rate_name')
{
    check_authz_json('goods_manage');

    $area_exchange_rate_id       = intval($_POST['id']);
    $area_name    = json_str_iconv(trim($_POST['val']));

    $sql ="UPDATE ".$ecs->table('area_exchange_rate')." SET area_name = '".$area_name."' WHERE area_exchange_rate_id ='".$area_exchange_rate_id ."'";

    if ($db->query($sql)){   
        clear_cache_files();
        make_json_result($area_name);
    }
}

/*------------------------------------------------------ */
//-- 修改店铺联系人
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_linkman')
{
    check_authz_json('goods_manage');

    $areaid       = intval($_POST['id']);
    $linkman      = json_str_iconv(trim($_POST['val']));

    $sql ="UPDATE ".$ecs->table('area')." SET linkman = '".$linkman."' WHERE areaid ='".$areaid ."'";

    if ($db->query($sql)){   
        clear_cache_files();
        make_json_result($linkman);
    }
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
    $smarty->display('area_show_image.htm');
}


elseif ($_REQUEST['act'] == 'edit')
{
   $areaid = $_REQUEST['areaid'];
   $sql = "SELECT * FROM ".$ecs->table('area')." WHERE areaid ='".$areaid."'";
   $area_info = $GLOBALS['db']->getRow($sql);
   $time =  explode('-',$area_info['business_hours']);
   $area_info['business_start_date'] = $time[0];
   $area_info['business_end_date'] = $time[1];
    
   $smarty->assign('area_info',  $area_info);
   $smarty->display('area_edit_image.htm');
}


/*------------------------------------------------------ */
//-- 编辑店铺(暂时只有图片编辑功能)
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'update')
{
   $areaid              = $_REQUEST['areaid'];
   $business_start_date = json_str_iconv(trim($_POST['business_start_date']));
   $business_end_date   = json_str_iconv(trim($_POST['business_end_date']));
   $business_hours = $business_start_date .'-'.$business_end_date;

   if (isset($_FILES['area_img']['error'])) // php 4.2 版本才支持 error
    {
        // 最大上传文件大小
        $php_maxsize = ini_get('upload_max_filesize');
        $htm_maxsize = '2M';

        // 商品图片
        if ($_FILES['area_img']['error'] == 0)
        {
            if (!$image->check_img_type($_FILES['area_img']['type']))
            {
                sys_msg("商品圖片格式不正確！", 1, array(), false);
            }
        }
        elseif ($_FILES['area_img']['error'] == 1)
        {
            sys_msg(sprintf("商品圖片文件太大了（最大值：%s），無法上傳。", $php_maxsize), 1, array(), false);
        }
        elseif ($_FILES['area_img']['error'] == 2)
        {
            sys_msg(sprintf("商品圖片文件太大了（最大值：%s），無法上傳。", $htm_maxsize), 1, array(), false);
        }
    }  

    if ($_FILES['area_img']['tmp_name'] != '' && $_FILES['area_img']['tmp_name'] != 'none' )
    {
        /* 删除原来的图片文件 */
        $sql = "SELECT area_img FROM ".$ecs->table('area')." WHERE areaid='".$areaid."'";
        $row = $db->getRow($sql);

        if ($row['area_img'] != '' && is_file('../' . $row['area_img']))
        {
            @unlink('../' . $row['area_img']);
        }
    }

    $original_img   = $image->upload_image($_FILES['area_img']); // 原始图片

    if ($original_img === false)
    {
        sys_msg($image->error_msg(), 1, array(), false);
    }

    $area_img      = $original_img;   // 店铺图片

    $sql ="UPDATE ".$ecs->table('area')." SET business_hours = '".$business_hours."' ,area_img='".$area_img."' WHERE areaid ='".$areaid ."'";

    if ($db->query($sql)){   
        /* 跳回店铺地址列表 */
        ecs_header("Location: area.php?act=list");
        exit;
    } 
    
}


/*------------------------------------------------------ */
//-- 查询
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'query')
{
    $list = get_admin_userlist();
    $smarty->assign('admin_list',  $list['list']);
    $smarty->assign('filter',      $list['filter']);
    $smarty->assign('rate_list',  get_role_list());

    $sort_flag  = sort_flag($list['filter']);
    $smarty->assign($sort_flag['tag'], $sort_flag['img']);

    make_json_result($smarty->fetch('areat_list.htm'), '', array('filter' => $list['filter']));
}

/*------------------------------------------------------ */
//-- 添加管理员页面
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'add')
{
    /* 检查权限 */
    admin_priv('admin_manage');

     /* 模板赋值 */
    $smarty->assign('ur_here',     $_LANG['areat_add']);
    $smarty->assign('action_link', array('href'=>'area.php?act=list', 'text' => $_LANG['area_list']));
    $smarty->assign('form_act',    'insert');
    $smarty->assign('action',      'add');
    $smarty->assign('select_role',  get_role_list());

    /* 显示页面 */
    assign_query_info();
    $smarty->display('area_info.htm');
}

/*------------------------------------------------------ */
//-- 添加管理员的处理
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'insert')
{
	
    admin_priv('admin_manage');

    /* 判断管理员是否已经存在 */
    if (!empty($_POST['user_name']))
    {
        $is_only = $exc->is_only('areaname', stripslashes($_POST['user_name']));

        if (!$is_only)
        {
            sys_msg(sprintf("地点已存在", stripslashes($_POST['user_name'])), 1);
        }
    }

    $sql = "INSERT INTO ".$ecs->table('area')." (areaname,Domain,area_img) ".
           "VALUES ('".trim($_POST['user_name'])."' ,'".trim($_POST['Domain'])."',".$original_img.")";

    $db->query($sql);
    /* 转入权限分配列表 */
   // $new_id = $db->Insert_ID();

    /*添加链接*/
    $link[0]['text'] = $_LANG['go_allot_priv'];
    $link[0]['href'] = 'area.php?act=list';

    $link[1]['text'] = $_LANG['continue_add'];
    $link[1]['href'] = 'area.php?act=add';

    sys_msg($_LANG['add'] . "&nbsp;" .$_POST['user_name'] . "&nbsp;" . $_LANG['action_succeed'],0, $link);

    /* 记录管理员操作 */
    //admin_log($_POST['user_name'], 'add', 'privilege');
 }

/*------------------------------------------------------ */
//-- 新店铺自动补全货品
/*------------------------------------------------------ */
 elseif($_REQUEST['act'] == 'insert_pro_test'){
     $goods_id = empty($_GET['goods_id'])? 0 : intval($_GET['goods_id']);
     $areaid = empty($_GET['areaid'])? 0 : intval($_GET['areaid']);
     if(empty($areaid)){
         make_json_error('店铺错误');
     }
     
     $sql = "select goods_id from ".$ecs->table('goods')." where goods_id > ".$goods_id;
     $goods_id = $GLOBALS['db']->getOne($sql);

     if(empty($goods_id)){
         make_json_error('补全完成');
     }
     $res['goods_id'] = $goods_id;

     $sql = "SELECT count(*) from ".$GLOBALS['ecs']->table('products')." where goods_id = $goods_id";
    $re = $GLOBALS['db']->getOne($sql);

     if(!empty($re)){
         $sql = "SELECT count(*) from ".$GLOBALS['ecs']->table('products')." where goods_id = $goods_id  and areaid = $areaid";
         $num = $GLOBALS['db']->getOne($sql);
         if(empty($num)){
             $sql = "SELECT * from ".$GLOBALS['ecs']->table('products')." where goods_id = $goods_id  and areaid = 0 group by product_sn_code";
             $list = $GLOBALS['db']->getAll($sql);
             foreach($list as $value){
             	
             	$zengsong = array(
             			'goods_id' => $goods_id,
             			'goods_attr' => $value['goods_attr'],
             			'product_sn' => $value['product_sn'],
             			'product_number' => 0,
             			'product_status'=>$value['product_status'],
             			'goods_attr_status'=>$value['goods_attr_status'],
             			'areaid' => $areaid,
             			'product_sn_code' =>$value['product_sn_code']
             			
             	);
                // $sql = "insert to ".$GLOBALS['ecs']->table('products')." (goods_id,goods_attr,product_sn,product_number,areaid,product_sn_code) value ($goods_id,'".$value['goods_attr']."','".$value['product_sn']."',0,$areaid,'".$value['product_sn_code']."')";
                 $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('products'), $zengsong, 'INSERT');
             }
             backup_product($goods_id);

         }
         $sql = "SELECT AreaExchangeRateId from ".$GLOBALS['ecs']->table('area')." where areaid = $areaid";
         $AreaExchangeRateId = $GLOBALS['db']->getOne($sql);
         $sql = "SELECT count(*) from ".$GLOBALS['ecs']->table('price_area')."where goods_id=$goods_id and  areaid_rate=$AreaExchangeRateId  and areaid=$areaid";
         $numt = $GLOBALS['db']->getOne($sql);
         if(empty($numt)){
         $sql = "select * from ".$GLOBALS['ecs']->table('price_area')."where goods_id=$goods_id and  areaid_rate=$AreaExchangeRateId  and areaid=0";
         $price_area_list = $GLOBALS['db']->getAll($sql);
         foreach ($price_area_list as $key=>$value)
         {
         	$price_area = $value;
         	unset($price_area['id']);
         	$price_area['areaid'] = $areaid;
         	$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_area, 'INSERT');
         }
         }
     }
     make_json_result($res);
 }
elseif($_REQUEST['act'] == 'insert_pro'){
    include_once(ROOT_PATH . 'includes/cls_json.php');
    $json = new JSON;
    ini_set('max_execution_time', 1500);

    $goods_id = empty($_GET['goods_id'])? 0 : intval($_GET['goods_id']);
    $sql = "select goods_id from ".$ecs->table('goods')." order by goods_id ";
    $list = $GLOBALS['db']->getAll($sql);
    $id = 0;
    if($goods_id){
        //收银店铺列表  long start
        $sql  = 'SELECT areaid, areaname '.
            'FROM ' .$GLOBALS['ecs']->table('area').' ORDER BY areaid DESC';
        $area_list = $GLOBALS['db']->getAll($sql);

        /* 取出商品信息 */
        $sql = "SELECT goods_sn, goods_name, goods_type,suppliers_id,is_jimai, shop_price,warn_number, country_id FROM " . $ecs->table('goods') . " WHERE goods_id = '$goods_id'";
        $goods = $db->getRow($sql);
        $i = true;
        if (empty($goods))
        {
            $i = false;
        }
        if (empty($goods['suppliers_id']))//是否有供销商ID
        {
            $i = false;
        }
        if (empty($goods['country_id']))//是否有国家ID
        {
            $i = false;
        }
        if($i){
            $attribute = get_goods_specifications_list($goods_id);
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

                        $alltest = tt($alltest,$tt[$l],0);
                    }else
                    {
                        $alltest = tt($alltest,$tt[$l],1);
                    }

                }

                $product = product_list1($goods_id, '');
                //数据库是否有应该属性的数据

                $sql="select product_sn from ".$GLOBALS['ecs']->table('products')." where goods_id =".$goods_id." group by goods_attr";
                $sum_attr = $db->getAll($sql);
                if(count($alltest)>=count($sum_attr)){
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
                        if(!$i){
                            $sql = "select * from ".$GLOBALS['ecs']->table('product_code')." where goods_id = ".$goods_id." and goods_attr = '".$attr."'";
                            $re_p = $GLOBALS['db']->getRow($sql);
                            if(!empty($re_p)){
                                $valuess = $re_p['product_sn'];
                                $code = $re_p['product_sn_code'];
                                $ap_id = unserialize($re_p['areaid_product_id']);
                                if(!empty($ap_id)){
                                    foreach($ap_id as $ka=>$vap){
                                        $sql = "INSERT INTO " . $GLOBALS['ecs']->table('products') . " (product_id,goods_id, goods_attr, product_sn, product_number,areaid,product_sn_code,warn_number)  VALUES ('" .
                                            $vap . "','".$goods_id."', '$attr', '$valuess', '0','".$ka."','".$code."',$goods[warn_number])";
                                        $GLOBALS['db']->query($sql);
                                    }
                                }
                            }
                            else{
                                $valuess = '';
                                $gn=array();
                                foreach($area_list as $va){
                                    /* 插入货品表 */
                                    $sql = "INSERT INTO " . $GLOBALS['ecs']->table('products') . " (goods_id, goods_attr, product_sn, product_number,areaid,product_sn_code,warn_number)  VALUES ('" .
                                        $goods_id . "', '$attr', '$valuess', '0','".$va['areaid']."','',$goods[warn_number])";
                                    // var_dump($sql);

                                    if (!$GLOBALS['db']->query($sql))
                                    {
                                        continue;
                                        //sys_msg($_LANG['sys']['wrong'] . $_LANG['cannot_add_products'], 1, array(), false);
                                    }
                                    $gn[]=$GLOBALS['db']->insert_id();
                                }
                                if(empty($valuess)){
                                    $p_sn = generate_goods_sn_code($goods_id);
                                    $pn_id = implode(",",$gn);
                                    $sql = "update ".$GLOBALS['ecs']->table('products')." set product_sn = '".$p_sn."' where product_id in (".$pn_id.")";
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
                            $sql="select product_sn, product_sn_code from " . $GLOBALS['ecs']->table('products') . " where goods_attr = '".$attr."' and goods_id = ".$goods_id;
                            $prod= $db->getRow($sql);
                            foreach($di as $kv){
                                $sql = "INSERT INTO " . $GLOBALS['ecs']->table('products') . " (goods_id, goods_attr, product_sn, product_number,areaid,product_sn_code,warn_number)  VALUES ('" .
                                    $goods_id . "', '$attr', '".$prod['product_sn']."', '0','".$kv."','".$prod['product_sn_code']."',$goods[warn_number])";
                                $GLOBALS['db']->query($sql);
                            }
                            backup_product($goods_id);
                        }
                    }
                }
                //货品條碼为空 自动补号
                if(empty($product['product'])){
                    generate_all_code($goods_id,$goods['suppliers_id'],$goods['country_id']);
                }elseif(count($alltest)>count($sum_attr)){
                    generate_all_code($goods_id,$goods['suppliers_id'],$goods['country_id']);
                }
            }
            else{
                /* 取商品的货品 */
                $product = product_list1($goods_id, '');
                if(empty($product['product'])){
                    $sql = "select * from ".$GLOBALS['ecs']->table('product_code')." where goods_id = ".$goods_id;
                    $re_p = $GLOBALS['db']->getRow($sql);
                    if(!empty($re_p)){
                        $vass = $re_p['product_sn'];
                        $code = $re_p['product_sn_code'];
                        $ap_id = unserialize($re_p['areaid_product_id']);
                        if(!empty($ap_id)){
                            foreach($ap_id as $ka=>$vap){
                                $sql = "INSERT INTO " . $GLOBALS['ecs']->table('products') . " (product_id,goods_id, goods_attr, product_sn, product_number,areaid,product_sn_code,warn_number)  VALUES ('" .
                                    $vap . "','".$goods_id."', '', '$vass', '0','".$ka."','".$code."',$goods[warn_number])";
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
                                /* 插入货品表 */
                                $sql = "INSERT INTO " . $GLOBALS['ecs']->table('products') . " (goods_id, goods_attr, product_sn, product_number,areaid,product_sn_code,warn_number)  VALUES ('" .
                                    $goods_id . "', '', '".$valuess."', '0','".$area['areaid']."','".$code."',$goods[warn_number])";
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
                    $sql="select product_sn, product_sn_code from " . $GLOBALS['ecs']->table('products') . " where goods_attr = '".$attr."' and goods_id = ".$goods_id;
                    $prod= $db->getRow($sql);
                    foreach($di as $kv){
                        $sql = "INSERT INTO " . $GLOBALS['ecs']->table('products') . " (goods_id, goods_attr, product_sn, product_number,areaid,product_sn_code,warn_number)  VALUES ('" .
                            $goods_id . "', '', '".$prod['product_sn']."', '0','".$kv."','".$prod['product_sn_code']."',$goods[warn_number])";
                        $GLOBALS['db']->query($sql);
                    }
                    backup_product($goods_id);
                }
            }
        }
        foreach($list as $k=>$value){
            if($value['goods_id'] == $goods_id){
                $id = $list[$k+1]['goods_id'];
                if(empty($id)){
                    $id = -1;
                }
                break;
            }
        }

    }else{
        $id = $list[0]['goods_id'];
    }

    $res['goods_id'] = $id;

    make_json_result($res);

}
/**
 * 获得商品的货品列表
 *
 * @access  public
 * @params  integer $goods_id
 * @params  string  $conditions
 * @return  array
 */
function product_list1($goods_id, $conditions = '')
{
	

		$sql = "SELECT product_id, goods_attr as goods_attr_text,areaid, product_sn_code
                FROM " . $GLOBALS['ecs']->table('products') . "
                WHERE goods_id = $goods_id ";
	$row = $GLOBALS['db']->getAll($sql);



	return array('product' => $row);
}

/* 获取管理员列表 */
function get_admin_userlist()
{
    $result = get_filter();
    if ($result === false)
    {
        $filter = array();
        $filter['rate_id'] = empty($_REQUEST['rate_id']) ? 0 : intval($_REQUEST['rate_id']);

        $where = '';
        if ($filter['rate_id']>0)
        {
            $where = " AND a.AreaExchangeRateId = ".$filter['rate_id'];
        }

        /* 获取数据 */
        $sql  = 'SELECT a.*,ar.area_name as rate_name FROM ' .$GLOBALS['ecs']->table('area').' as a,'.$GLOBALS['ecs']->table('area_exchange_rate').
            ' as ar where a.AreaExchangeRateId = ar.area_exchange_rate_id '.$where.' ORDER BY AreaExchangeRateId,areaid DESC';
        set_filter($filter, $sql);
    }
    else
    {
        $sql    = $result['sql'];
        $filter = $result['filter'];
    }
    $list = array();
    $list = $GLOBALS['db']->getAll($sql);

    return array('list' => $list, 'filter' => $filter);
}


/* 获取角色列表 */
function get_role_list()
{
    $list = array();
    $sql  = 'SELECT * FROM ' .$GLOBALS['ecs']->table('area_exchange_rate');
    $list = $GLOBALS['db']->getAll($sql);
    return $list;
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
?>
