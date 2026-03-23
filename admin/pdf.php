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

if ($_REQUEST['act'] == 'list')
{
    //goods_pdf('cat_6_1','cat6_0.txt',1);die();
    $smarty->assign('ur_here',      '商品PDF生成');
   // $smarty->assign('action_link',  array('text' => '添加pdf', 'href'=>'pdf.php?act=add'));

    $sql="select * from ".$GLOBALS['ecs']->table('area_exchange_rate')." WHERE enabled=1 ";
    $list = $GLOBALS['db']->getAll($sql);

    $smarty->assign('rate_list',   $list);

    $smarty->assign('cat_list',     cat_list(0, 0));

    $smarty->assign('full_page',    1);
    assign_query_info();
    $smarty->display('pdf_rate.htm');
}

elseif ($_REQUEST['act'] == 'pdf_goods_out')
{
    $goods_id = empty($_GET['goods_id'])? 0 : intval($_GET['goods_id']);
    $rate_id = empty($_GET['rate_id'])? 0 : intval($_GET['rate_id']);
    $cat_id = empty($_GET['cat_id'])? 0 : intval($_GET['cat_id']);
    $py = empty($_GET['py'])? 0 : intval($_GET['py']);

    if(empty($rate_id)){
        make_json_error('出现错误');
    }
    if(empty($cat_id)){
        make_json_error('请选择分类');
    }

    $sql = "select c.symbol_left from ".$GLOBALS['ecs']->table('area_exchange_rate')." as a, ".$GLOBALS['ecs']->table('currencies')." as c where a.currency_id=c.currencies_id and a.area_exchange_rate_id=".$rate_id;
    $code_left = $GLOBALS['db']->getOne($sql);
    $cat_name = 'cat_'.$cat_id.'_'.$rate_id;
    $cat_file = 'cat'.$cat_id;

    if(empty($goods_id)){
        if(is_dir(ROOT_PATH.'data/pdf/'.$cat_name)){
            deldir(ROOT_PATH.'data/pdf/'.$cat_name);
        }
        mkdir(ROOT_PATH.'data/pdf/'.$cat_name, 0777, true);
    }
    $cat_list = get_children($cat_id);

    $sql = "select goods_id from ".$GLOBALS['ecs']->table('goods')." as g where g.is_on_sale = 1 and g.is_delete = 0 and g.area_shop_price like '%".$rate_id."%' and ".$cat_list." order by goods_id desc";
    $list = $GLOBALS['db']->getAll($sql);

    foreach($list as $k=>$value){
        if(empty($goods_id)){
            $id = $list[0]['goods_id'];
            break;
        }else{
            if($value['goods_id'] == $goods_id){
                $id = $list[$k+1]['goods_id'];
                break;
            }
        }
    }


    if(empty($id)){
        //已循环完成
        $res['ty'] = 0;
        $res['ty_name'] = $cat_name;
        $res['goods_id'] = 0;

        //goods_pdf('pdf.txt',$rate_id);
        //make_json_error('文件生成完成');
    }
    else {

        $sql = "select g.goods_id,g.goods_name,g.goods_type,b.brand_name from " . $GLOBALS['ecs']->table('goods') . " as g, " . $GLOBALS['ecs']->table('brand') . " as b where g.brand_id = b.brand_id and g.goods_id = " . $id;
        $goods_info = $GLOBALS['db']->getRow($sql);

        // $goods_info['gallery'] = get_goods_gallery($v['goods_id']);
        $sql = 'SELECT img_id, img_url, thumb_url, img_desc,img_original' .
            ' FROM ' . $GLOBALS['ecs']->table('goods_gallery') .
            " WHERE goods_id = $id order by order_by desc LIMIT 0, 6";
        $row = $GLOBALS['db']->getAll($sql);
        /* 格式化相册图片路径 */
        foreach ($row as $key => $gallery_img) {
            $row[$key]['img_url'] = ROOT_PATH.get_image_path($id, $gallery_img['img_url'], false, 'gallery');
            $row[$key]['img_original'] = ROOT_PATH.get_image_path($id, $gallery_img['img_original'], false, 'gallery');
            $row[$key]['thumb_url'] = ROOT_PATH.get_image_path($id, $gallery_img['thumb_url'], true, 'gallery');
            if (strpos($row[$key]['thumb_url'], '.com')) {
                $row[$key]['thumb_url_t'] = 1;
            } else {
                $row[$key]['thumb_url_t'] = 0;
                //$row['goods_thumb'] = '/lanmiu/'.$row['goods_thumb'];
            }
        }
        $goods_info['gallery'] = $row;

        $attr_g = get_attr_list($goods_info['goods_type'], $id);

        $attr_list = array();
        foreach($attr_g as $va){
            $attr_list[$va['attr_id']]['attr_name'] = $va['attr_name'];
            $attr_list[$va['attr_id']]['attr_value'][] = $va['attr_value'];
        }

        $goods_info['attr_list'] = $attr_list;

        $sql = "select goods_attr,product_sn,product_sn_code from " . $GLOBALS['ecs']->table('products') . " where areaid = 0 and goods_id = " . $id;
        $re = $GLOBALS['db']->getAll($sql);

        foreach ($re as $k => $value) {
            $a_price = 0;
            if (!empty($value['goods_attr'])) {
                $attr_id = str_replace('|', ',', $value['goods_attr']);

                $sql = "select attr_value,attr_price from " . $GLOBALS['ecs']->table('goods_attr') . " where goods_attr_id in ($attr_id) and goods_id = " . $id;

                $attr_v= $GLOBALS['db']->getAll($sql);

                $re[$k]['attr_value'] = $attr_v;

                foreach($attr_v as $v){
                    if(!empty($v['attr_price'])){
                        $a_price+=(float)$v['attr_price'];
                    }
                }

            } else {
                $attr_id = '';
                $re[$k]['attr_value'] = array();
            }


            $re[$k]['shop_price'] = (float)get_price_area($id, 0, 'shop_price', 0,0,$rate_id)+$a_price;

            $goods_info['attr'][] = $re[$k];
        }

        $html .= '<p>';
        foreach ($goods_info['gallery'] as $gall) {
            if (@file_exists($gall['thumb_url'])) {
                $html .= "<img src=\"" . $gall['thumb_url'] . "\" height=\"100\" width=\"100\" />";
            }
        }
        $html .= '</p>';
        $html .= '<h1 style=" font-size: 18px;">' . $goods_info['goods_name'] . '</h1>';
        $html .= '<table style="border-collapse: collapse; border-spacing: 0px;">
        <tbody>
            <tr>
                <td style="margin: 0px; padding: 2px 20px 2px 0px; font-size: 14px; width: 100px;">商品品牌:</td>
                <td style="margin: 0px; padding: 2px 20px 2px 0px; font-size: 14px; ">' . $goods_info['brand_name'] . '</td>
            </tr>';

        foreach($goods_info['attr_list'] as $txt){
            if(!empty($txt['attr_value'][0])){
                $attr_txt = implode("、",$txt['attr_value']);
                $html .='<tr>
                    <td style="margin: 0px; padding: 2px 20px 2px 0px; font-size: 14px;">'.$txt['attr_name'].':</td>
                    <td style="margin: 0px; padding: 2px 20px 2px 0px; font-size: 14px;">'.$attr_txt.'</td>
                </tr>';
            }
        }

        $html .= ' </tbody>
        </table>
        <br /><div style="text-align: center;background-color:#e66c91;color:white;">&mdash;&nbsp;快速訂貨&nbsp;&mdash;</div><br />
        <table style="border-collapse: collapse; border-spacing: 0px; width: 555px;">
            <tbody>';

        foreach ($goods_info['attr'] as $ka => $attr) {
            $html .= '<tr>
                <td style=" font-size: 14px;">' . $attr['product_sn'] . '</td>';
            foreach ($attr['attr_value'] as $a_value) {
                $html .= '<td style=" font-size: 14px;">' . $a_value['attr_value'] . '</td>';
            }
            //$params = get_code($attr['product_sn_code']);
            //$params = "'.\$pdf->serializeTCPDFtagParameters(array('".$attr['product_sn_code']."', 'C128', '', '', 80, 30, 0.4, array('position'=>'S', 'border'=>true, 'padding'=>4, 'fgcolor'=>array(0,0,0), 'bgcolor'=>array(255,255,255), 'text'=>true, 'font'=>'helvetica', 'fontsize'=>8, 'stretchtext'=>4), 'N')).'";
            //$txt = '<tcpdf method="write1DBarcode" params="'.$params.'" />';
            $html .= '<td style=" font-size: 14px;">' . $code_left . ' ' . $attr['shop_price'] . '</td>
                <td ><img src="' . ROOT_PATH . 'data/images/code.png" alt="" style="border: 0px; width: 100px;" /><small>' . $attr['product_sn_code'] . '</small></td></tr>';

        }
        $html .= '</tbody></table>';

        if(file_exists(ROOT_PATH.'data/pdf/'.$cat_name.'/'.$cat_file.'_'.$py.'.txt')){
            $txt = file_get_contents(ROOT_PATH.'data/pdf/'.$cat_name.'/'.$cat_file.'_'.$py.'.txt',false);
            $n = substr_count($txt,'<tcpdf method="AddPage" />');
            if($n >= 29){
                $py++;
            }
            elseif(filesize(ROOT_PATH.'data/pdf/'.$cat_name.'/'.$cat_file.'_'.$py.'.txt') > 102400 && filesize(ROOT_PATH.'data/pdf/'.$cat_name.'/'.$cat_file.'_'.$py.'.txt') < 153600){
                $py++;
            }
        }

        if(file_exists(ROOT_PATH.'data/pdf/'.$cat_name.'/'.$cat_file.'_'.$py.'.txt')) {
            $html = '<tcpdf method="AddPage" />'.$html;
        }

        file_put_contents(ROOT_PATH.'data/pdf/'.$cat_name.'/'.$cat_file.'_'.$py.'.txt', $html, FILE_APPEND);

        $res['py'] = $py;
        $res['goods_id'] = $id;
    }

    make_json_result($res);
}

elseif($_REQUEST['act'] == 'ajax_pdf'){

    $ty = empty($_GET['ty'])? '' : $_GET['ty'];
    $ty_name = empty($_GET['ty_name'])? '' : $_GET['ty_name'];
    $rate_id = empty($_GET['rate_id'])? '' : intval($_GET['rate_id']);
    $cat_id = empty($_GET['cat_id'])? 0 : intval($_GET['cat_id']);

    if(empty($ty_name)){
        make_json_error('出现错误');
    }
    if(empty($rate_id)){
        make_json_error('出现错误');
    }

    $file=scandir(ROOT_PATH.'data/pdf/'.$ty_name.'/');
    $file_list = array();
    foreach($file as $k=>$v){
        if(substr_count($v,'.txt')){
            $file_list[] = $v;
        }
    }

    if(empty($ty)){
        $ty = $file_list[0];
    }else{
        foreach($file_list as $k=>$v){
            if($ty == $v){
                $ty = $file_list[$k+1];
                break;
            }
        }
    }

    if(empty($ty)){
        make_json_error('文件生成完成');
    }

    goods_pdf($ty_name,$ty,$rate_id);

    $pdf_name = str_replace('.txt','.pdf',$ty);

    $sql = "select cat_name from ".$GLOBALS['ecs']->table('category')." where cat_id=".$cat_id;
    $cat_name = $GLOBALS['db']->getOne($sql);

    $sql = "INSERT INTO " . $GLOBALS['ecs']->table('pdf_activity') . " (title,cid,url,areaid)  VALUES ('".$cat_name."',$cat_id,'".$ty_name.'/'.$pdf_name."',$rate_id)";
    $GLOBALS['db']->query($sql);


    $res['goods_id'] = 0;
    $res['ty'] = $ty;
    $res['ty_name'] = $ty_name;

    make_json_result($res);
}

/*------------------------------------------------------ */
//-- 添加活动
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'add')
{
    /* 权限判断 */
    admin_priv('pdf');

    /* 组合商品 */
    $group_goods_list = array();
    $sql = "DELETE FROM " .$ecs->table('pdf_goods') .
            " WHERE p_id = 0 AND admin_id = '$_SESSION[admin_id]'";

   // $db->query($sql);

    /* 初始化信息 */
    $start_time = local_date('Y-m-d H:i');
    $end_time   = local_date('Y-m-d H:i', strtotime('+1 month'));
    $package     = array('package_price'=>'', 'start_time' => $start_time, 'end_time' => $end_time);

    $smarty->assign('package',      $package);
    $smarty->assign('ur_here',      '添加PDF');
    $smarty->assign('action_link',  array('text' => '返回PDF列表', 'href'=>'pdf.php?act=list'));
    $smarty->assign('cat_list',     cat_list());
    $smarty->assign('brand_list',   get_brand_list());
    $smarty->assign('form_action',  'insert');
    $smarty->assign('area_list',    area_exchange_rate_list());

    assign_query_info();
    $smarty->display('pdf_info.htm');
}

elseif ($_REQUEST['act'] =='insert')
{
    /* 权限判断 */
    admin_priv('pdf');

    $sql = "SELECT COUNT(*) ".
           " FROM " . $ecs->table('pdf_activity').
           " WHERE title='" . $_POST['package_name'] . "'" ;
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


    $info = array('package_price'=>$_POST['package_price']);

    /* 插入数据 */
    $record = array('title'=>$_POST['package_name'],
                    'clicks_num'=>0,
                    'start_time'=>$_POST['start_time'],
                    'end_time'=>$_POST['end_time'],
                    'areaid'=>$area_list
                  );

    $db->AutoExecute($ecs->table('pdf_activity'),$record,'INSERT');
    /* 礼包编号 */
    $package_id = $db->insert_id();

   


    handle_packagep_goods($package_id);

    admin_log($_POST['package_name'],'add','pdf');
    $link[] = array('text' => 'pdf列表', 'href'=>'pdf.php?act=list');
    $link[] = array('text' => 'pdf添加', 'href'=>'pdf.php?act=add');
    sys_msg($_LANG['add_succeed'],0,$link);
}
/*------------------------------------------------------ */
//-- 编辑活动
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit')
{
    /* 权限判断 */
    admin_priv('pdf');

    $package            = get_package_info_pfd($_REQUEST['id']);
    $package_goods_list = get_pdf_goods($_REQUEST['id']); // 礼包商品

    $smarty->assign('package',           $package);
    $smarty->assign('ur_here',           '编辑pdf');
    $smarty->assign('action_link',       array('text' => 'PDF列表', 'href'=>'pdf.php?act=list&' . list_link_postfix()));
    $smarty->assign('cat_list',     cat_list());
    $smarty->assign('brand_list',   get_brand_list());
    $smarty->assign('form_action',       'update');
    $smarty->assign('package_goods_list', $package_goods_list);
    $a_list=area_exchange_rate_list();
    $sql="select areaid from ".$ecs->table('pdf_activity')." where pid =".$_REQUEST['id'];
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
    $smarty->display('pdf_info.htm');

}
elseif ($_REQUEST['act'] =='update')
{
    /* 权限判断 */
    admin_priv('pdf');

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
           " FROM " . $ecs->table('pdf_activity').
           " WHERE   title='" . $_POST['package_name'] . "' AND pid <> '" .  $_POST['id'] . "'" ;
    if ($db->getOne($sql))
    {
        sys_msg(sprintf($_LANG['package_exist'],  $_POST['package_name']) , 1);
    }




    /* 更新数据 */
    $record = array('title' => $_POST['package_name'],
                    'start_time' => $_POST['start_time'],
                    'end_time' => $_POST['end_time'],
                    'areaid' => $area_list
                    );
    $db->autoExecute($ecs->table('pdf_activity'), $record, 'UPDATE', "pid = '" . $_POST['id'] ."'");
  
    admin_log($_POST['package_name'],'edit','pdf');
   
    $link[] = array('text' => 'PDF列表', 'href'=>'pdf.php?act=list&' . list_link_postfix());
    sys_msg($_LANG['edit_succeed'],0,$link);
}

/*------------------------------------------------------ */
//-- 删除指定的活动
/*------------------------------------------------------ */
/*------------------------------------------------------ */
//-- 编辑活动价格
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_user')
{
	/* 权限判断 */
	admin_priv('package_manage');
	
	$sql = "SELECT p.*,u.user_name FROM ".$ecs->table('pdf_user')." as p,".$ecs->table('users')." as u WHERE p.pid=".$_REQUEST['id']." AND p.user_id=u.user_id ";
	$total_list = $db->getAll($sql);
	
	$smarty->assign('total',$total_list);
	$smarty->assign('ur_here',           'PDF用户下载次数列表');
	$smarty->assign('action_link',       array('text' => 'PDF列表', 'href'=>'pdf.php?act=list&' . list_link_postfix()));
	
	$smarty->assign('form_action',       'update');
	
	
	assign_query_info();
	$smarty->display('pdf_info_price.htm');

}
elseif ($_REQUEST['act'] == 'remove')
{
    check_authz_json('package_manage');

    $id = intval($_GET['id']);

    $sql = "DELETE FROM " .$ecs->table('pdf_activity') .
            " WHERE pid='$id'";
    $db->query($sql);

    $sql = "DELETE FROM " .$ecs->table('pdf_goods') .
            " WHERE p_id='$id'";
    $db->query($sql);

    

    $url = 'pdf.php?act=query&' . str_replace('act=remove', '', $_SERVER['QUERY_STRING']);

    ecs_header("Location: $url\n");
    exit;
}

/*------------------------------------------------------ */
//-- 活动列表
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'act_list')
{

    $smarty->assign('ur_here',      'pdf');
    $smarty->assign('action_link',  array('text' => '添加pdf', 'href'=>'pdf.php?act=add'));

    $packages = get_packagelist1();

    $smarty->assign('package_list', $packages['packages']);
    $smarty->assign('filter',       $packages['filter']);
    $smarty->assign('record_count', $packages['record_count']);
    $smarty->assign('page_count',   $packages['page_count']);

    $sort_flag  = sort_flag($packages['filter']);
    $smarty->assign($sort_flag['tag'], $sort_flag['img']);

    $smarty->assign('full_page',    1);
    assign_query_info();
    $smarty->display('pdf_list.htm');
}

/*------------------------------------------------------ */
//-- 查询、翻页、排序
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'query')
{
    $packages = get_packagelist1();

    $smarty->assign('package_list', $packages['packages']);
    $smarty->assign('filter',       $packages['filter']);
    $smarty->assign('record_count', $packages['record_count']);
    $smarty->assign('page_count',   $packages['page_count']);

    $sort_flag  = sort_flag($packages['filter']);
    $smarty->assign($sort_flag['tag'], $sort_flag['img']);

    make_json_result($smarty->fetch('pdf_list.htm'), '',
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
	
    $filters->is_on_sale = 1;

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
                'text' => $val['goods_name'] . $string_g,
                'data' => $val['shop_price']);

            if ($filters->goods_type == 1) {
                $opt[$key]['products'] = '';
            } else {
                $opt[$key]['products'] = get_good_products($val['goods_id'], " AND areaid=0 and goods_attr_status=1 and product_status=1 ");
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


    foreach ($fittings AS $val)
    {
        $val_array = explode('_', $val);
        if (!isset($val_array[1]) || $val_array[1] <= 0)
        {
            $val_array[1] = 0;
        }

        $sql = "INSERT INTO " . $ecs->table('pdf_goods') . " (p_id, goods_id, product_id, admin_id) " .
                "VALUES ('$package_id', '" . $val_array[0] . "', '" . $val_array[1] . "', '$_SESSION[admin_id]')";
        $db->query($sql, 'SILENT');
    }

    $arr = get_pdf_goods($package_id);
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
        $sql = "DELETE FROM " .$ecs->table('pdf_goods') .
                " WHERE p_id='$package_id' AND " .db_create_in($goods, 'goods_id');
        if ($package_id == 0)
        {
            $sql .= " AND admin_id = '$_SESSION[admin_id]'";
        }
        $db->query($sql);
    }

    if (!empty($g_p))
    {
        $sql = "DELETE FROM " .$ecs->table('pdf_goods') .
                " WHERE p_id='$package_id' AND " .db_create_in($g_p['goods_id'], 'goods_id') . " AND " . db_create_in($g_p['product_id'], 'product_id');
        if ($package_id == 0)
        {
            $sql .= " AND admin_id = '$_SESSION[admin_id]'";
        }
        $db->query($sql);
    }

    $arr = get_pdf_goods($package_id);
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

function get_code($code){
    require_once(ROOT_PATH.'tcpdf/examples/config/tcpdf_config_alt.php');

// Include the main TCPDF library (search the library on the following directories).
    $tcpdf_include_dirs = array(
        realpath(ROOT_PATH.'tcpdf/tcpdf.php'),
        '/usr/share/php/tcpdf/tcpdf.php',
        '/usr/share/tcpdf/tcpdf.php',
        '/usr/share/php-tcpdf/tcpdf.php',
        '/var/www/tcpdf/tcpdf.php',
        '/var/www/html/tcpdf/tcpdf.php',
        '/usr/local/apache2/htdocs/tcpdf/tcpdf.php'
    );
    foreach ($tcpdf_include_dirs as $tcpdf_include_path) {

        if (@file_exists($tcpdf_include_path)) {
            require_once($tcpdf_include_path);
            break;
        }
    }

    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

    $params = $pdf->serializeTCPDFtagParameters(array($code, 'C128', '', '', 24, 9, 0.4, array('position'=>'S', 'border'=>false, 'padding'=>0, 'fgcolor'=>array(0,0,0), 'bgcolor'=>array(255,255,255), 'text'=>true, 'font'=>'helvetica', 'fontsize'=>8, 'stretchtext'=>4), 'N'));
    return $params;
}

/**
 * 获取活动列表
 *
 * @access  public
 *
 * @return void
 */
function get_packagelist1()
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
        $filter['sort_by']    = empty($_REQUEST['sort_by']) ? 'pid' : trim($_REQUEST['sort_by']);
        $filter['sort_order'] = empty($_REQUEST['sort_order']) ? 'DESC' : trim($_REQUEST['sort_order']);

        $where = (!empty($filter['keywords'])) ? " AND title like '%". mysql_like_quote($filter['keywords']) ."%'" : '';

        $sql = "SELECT COUNT(*) FROM " . $GLOBALS['ecs']->table('pdf_activity') .
               " WHERE 1=1 " . $where;
        $filter['record_count'] = $GLOBALS['db']->getOne($sql);

        $filter = page_and_size($filter);

        /* 获活动数据 */
        $sql = "SELECT pid as act_id, title AS package_name, start_time, end_time, areaid,clicks_num ".
               " FROM " . $GLOBALS['ecs']->table('pdf_activity') .
               " WHERE 1 = 1 "  . $where .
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
    $sql = "UPDATE " . $GLOBALS['ecs']->table('pdf_goods') . " SET " .
            " p_id = '$package_id' " .
            " WHERE p_id = '0'" .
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

function deldir($dir) {
    //先删除目录下的文件：
    $dh=opendir($dir);
    while ($file=readdir($dh)) {
        if($file!="." && $file!="..") {
            $fullpath=$dir."/".$file;
            if(!is_dir($fullpath)) {
                unlink($fullpath);
            } else {
                deldir($fullpath);
            }
        }
    }

    closedir($dh);
    //删除当前文件夹：
    if(rmdir($dir)) {
        return true;
    } else {
        return false;
    }
}

/**
 * 获取地区价格
 * @param goods_id    商品ID
 * @param product_sn  货品货号
 * @param price_type        价格类型
 * @param hd_id       活动id
 * @param num         数量
 * @param area_rate   地区id
 * @return  price
 */
function get_price_area($goods_id = 0,$product_sn = 0,$price_type = '',$hd_id = 0,$num = 0,$area_rate = 0)
{
    $sql = "SELECT price FROM ".$GLOBALS['ecs']->table('price_area');
    $where = " WHERE areaid=0 ";
    if($goods_id != 0)
    {
        $where = $where." AND goods_id='".$goods_id."'";
    }
    if ($product_sn != 0) {
        $where = $where." AND product_sn='".$product_sn."'";
    }
    if($price_type != '')
    {
        $where = $where." AND price_type='".$price_type."'";
    }
    if($hd_id != 0)
    {
        $where = $where." AND hd_id='".$hd_id."'";
    }
    if($num != 0)
    {
        $where = $where." AND num='".$num."'";
    }
    if($area_rate != 0)
    {
        $where = $where ." AND areaid_rate='".$area_rate."'";
    }
    $sql = $sql.$where;

    $price = $GLOBALS['db']->getOne($sql);
    return $price;
}

?>