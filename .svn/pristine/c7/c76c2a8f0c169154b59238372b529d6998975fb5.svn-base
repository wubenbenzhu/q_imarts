<?php
/**
 * 店铺商品列表显示
 */

define('IN_ECS', true);

require(dirname(__FILE__) . '/includes/init.php');
require_once(ROOT_PATH . 'languages/' .$_CFG['lang']. '/admin/goods.php');
require_once(ROOT_PATH . '/' . ADMIN_PATH . '/includes/lib_goods.php');
include_once(ROOT_PATH . '/includes/cls_image.php');
$image = new cls_image($_CFG['bgcolor']);
$exc = new exchange($ecs->table('goods'), $db, 'goods_id', 'goods_name');

if ($_REQUEST['act'] == 'list')
{
    $goods_area=get_goods_area();


    $sql="select * from ".$GLOBALS['ecs']->table('area')." order by areaid ";
    $arealist = $GLOBALS['db']->getAll($sql);
    //var_dump($arealist);
    $smarty->assign('area',  $arealist);
    $smarty->assign('list',  $goods_area['list']);
    $smarty->assign('filter',       $goods_area['filter']);
    $smarty->assign('record_count', $goods_area['record_count']);
    $smarty->assign('page_count',   $goods_area['page_count']);
	if(isset($cat_id))
    $smarty->assign('cat_list',     cat_list(0, $cat_id));
    $smarty->assign('brand_list',   get_brand_list());
    $smarty->assign('intro_list',   get_intro_list());

    /* 排序标记 */
    $sort_flag  = sort_flag($goods_area['filter']);
    $smarty->assign($sort_flag['tag'], $sort_flag['img']);

    /* 模板赋值 */
    $smarty->assign('action_link',  array('href' => 'goods_area.php?act=ful', 'text' => '缺少店铺自动填充'));
    $smarty->assign('ur_here',    '商品店铺列表');
    $smarty->assign('full_page',   1);

    /* 显示页面 */
    assign_query_info();
    $smarty->display('goods_area_list.htm');

}
elseif ($_REQUEST['act'] == 'query'){
    $goods_area=get_goods_area();

    $sql="select * from ".$GLOBALS['ecs']->table('area')." order by areaid ";
    $arealist = $GLOBALS['db']->getAll($sql);
    //var_dump($arealist);
    $smarty->assign('area',  $arealist);

    $smarty->assign('list',   $goods_area['list']);
    $smarty->assign('filter',       $goods_area['filter']);
    $smarty->assign('record_count', $goods_area['record_count']);
    $smarty->assign('page_count',   $goods_area['page_count']);
  
    /* 排序标记 */
    $sort_flag  = sort_flag($goods_area['filter']);
    $smarty->assign($sort_flag['tag'], $sort_flag['img']);

    make_json_result($smarty->fetch('goods_area_list.htm'), '',
        array('filter' => $goods_area['filter'], 'page_count' => $goods_area['page_count']));
}elseif($_REQUEST['act'] == 'ful'){
    //将商品货品中少的自动填充
    $sql  = 'SELECT areaid, areaname '.
        'FROM ' .$GLOBALS['ecs']->table('area').' ORDER BY areaid DESC';
    $area_list = $GLOBALS['db']->getAll($sql);
    $sql="select * from ".$GLOBALS['ecs']->table('products')." group by goods_id, goods_attr";
    $re = $GLOBALS['db']->getAll($sql);

    foreach($re as $value){
        $sql="select areaid from ".$GLOBALS['ecs']->table('products')." where goods_id = ".$value['goods_id']." and goods_attr = '".$value['goods_attr']."'";
        $al= $GLOBALS['db']->getAll($sql);
        if(count($al) < count($area_list)){
            foreach($area_list as $v){
                $arli[]=$v['areaid'];
            }
            foreach($al as $v){
                $arl[]=$v['areaid'];
            }
            $di=array_diff($arli,$arl);
            $sql="select product_sn from " . $GLOBALS['ecs']->table('products') . " where goods_attr = '".$value['goods_attr']."' and goods_id = ".$value['goods_id'];
           


		   $prod_sn= $GLOBALS['db']->getOne($sql);
            foreach($di as $kv){
                $sql = "INSERT INTO " . $GLOBALS['ecs']->table('products') . " (goods_id, goods_attr, product_sn, product_number,areaid)  VALUES ('" . $value['goods_id'] . "', '".$value['goods_attr']."', '$prod_sn', '0','".$kv."')";
                $GLOBALS['db']->query($sql);
            }
        }
    }
    $url = 'goods_area.php?act=list';

    ecs_header("Location: $url\n");
}

/**
 * 获得货品列表
 *
 * @access  public
 * @params  integer $isdelete
 * @params  integer $real_goods
 * @params  integer $conditions
 * @return  array
 */
function get_goods_area()
{

    $result = get_filter();
    if ($result === false){
        $filter['cat_id']           = empty($_REQUEST['cat_id']) ? 0 : intval($_REQUEST['cat_id']);
        $filter['intro_type']       = empty($_REQUEST['intro_type']) ? '' : trim($_REQUEST['intro_type']);
        $filter['is_promote']       = empty($_REQUEST['is_promote']) ? 0 : intval($_REQUEST['is_promote']);
        $filter['stock_warning']    = empty($_REQUEST['stock_warning']) ? 0 : intval($_REQUEST['stock_warning']);
        $filter['brand_id']         = empty($_REQUEST['brand_id']) ? 0 : intval($_REQUEST['brand_id']);
        $filter['keyword']          = empty($_REQUEST['keyword']) ? '' : trim($_REQUEST['keyword']);
        $filter['suppliers_id'] = isset($_REQUEST['suppliers_id']) ? (empty($_REQUEST['suppliers_id']) ? '' : trim($_REQUEST['suppliers_id'])) : '';
        $filter['is_on_sale'] = isset($_REQUEST['is_on_sale']) ? ((empty($_REQUEST['is_on_sale']) && $_REQUEST['is_on_sale'] === 0) ? '' : trim($_REQUEST['is_on_sale'])) : '';
        if (isset($_REQUEST['is_ajax']) && $_REQUEST['is_ajax'] == 1)
        {
            $filter['keyword'] = json_str_iconv($filter['keyword']);
        }
        $filter['sort_by']          = empty($_REQUEST['sort_by']) ? 'goods_id' : trim($_REQUEST['sort_by']);
        $filter['sort_order']       = empty($_REQUEST['sort_order']) ? 'DESC' : trim($_REQUEST['sort_order']);
        $filter['extension_code']   = empty($_REQUEST['extension_code']) ? '' : trim($_REQUEST['extension_code']);

        $where = $filter['cat_id'] > 0 ? " AND " . get_children($filter['cat_id']) : '';

        /* 推荐类型 */
        switch ($filter['intro_type'])
        {
            case 'is_best':
                $where .= " AND g.is_best=1";
                break;
            case 'is_hot':
                $where .= ' AND g.is_hot=1';
                break;
            case 'is_shipping':
                $where .= ' AND g.is_shipping=1';
                break;
            case 'is_new':
                $where .= ' AND g.is_new=1';
                break;
            case 'is_promote':
                $where .= " AND g.is_promote = 1 AND g.promote_price > 0 AND g.promote_start_date <= ".gmtime()." AND g.promote_end_date >= ".gmtime();
                break;
            case 'all_type';
                $where .= " AND (g.is_best=1 OR g.is_hot=1 OR g.is_new=1 OR (g.is_promote = 1 AND g.promote_price > 0 AND g.promote_start_date <= '" . gmtime() . "' AND g.promote_end_date >= '" . gmtime() . "'))";
        }
        /* 库存警告 */
        if ($filter['stock_warning'])
        {
            $where .= ' AND g.goods_number <= warn_number ';
        }

        /* 品牌 */
        if ($filter['brand_id'])
        {
            $where .= " AND g.brand_id='$filter[brand_id]'";
        }

        /* 扩展 */
        if ($filter['extension_code'])
        {
            $where .= " AND g.extension_code='$filter[extension_code]'";
        }

        /* 关键字 */
        if (!empty($filter['keyword']))
        {
            $where .= " AND (g.goods_sn LIKE '%" . mysql_like_quote($filter['keyword']) . "%' OR g.goods_name LIKE '%" . mysql_like_quote($filter['keyword']) . "%')";
        }

        /* 上架 */
        if ($filter['is_on_sale'] !== '')
        {
            $where .= " AND (g.is_on_sale = '" . $filter['is_on_sale'] . "')";
        }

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
        $sq="select count(*) from ".$GLOBALS['ecs']->table('area');
        $areanum=$GLOBALS['db']->getOne($sq);
        $sql = "SELECT goods_id FROM " . $GLOBALS['ecs']->table('products')." group by goods_id";

        $filter['record_count']   = count($GLOBALS['db']->getAll($sql));

        $filter['page_count']     = $filter['record_count'] > 0 ? ceil($filter['record_count'] / $filter['page_size']) : 1;

        /* 查询 */
        $sql = "SELECT sum(p.product_number) as num,p.areaid, g.goods_id,g.goods_thumb, g.goods_name, g.goods_sn, g.goods_type" .
            " FROM " . $GLOBALS['ecs']->table('goods')." as g, ".$GLOBALS['ecs']->table('products')." as p where p.goods_id = g.goods_id ".$where." group by p.goods_id,p.areaid".
            " order by g.goods_id desc LIMIT " . ($filter['page'] - 1) * $filter['page_size']*$areanum . ",".$filter['page_size']*$areanum;
        //var_dump($sql);

    }
    else
    {
        $sql    = $result['sql'];
        $filter = $result['filter'];
    }
    $row = $GLOBALS['db']->getAll($sql);

    foreach($row as $k=>$v){
    	
    	if(strstr ( $v['goods_thumb'], 'incollectionmart.com' ))
    	{
    		$row[$k]['goods_thumb1'] = 1;
    	}else
		{
			$row[$k]['goods_thumb1'] = '';
		}
    	$row[$k]['goods_thumb'] = get_image_path($v['goods_id'], $v['goods_thumb'], true);
    }

    
    
    for($i=0;$i<count($row);$i++){

        if($i%$areanum == 0){
            $alist['goods_name']=$row[$i]['goods_name'];
            $alist['goods_thumb']=$row[$i]['goods_thumb'];
            $alist['goods_thumb1']=$row[$i]['goods_thumb1'];
            $alist['goods_id']=$row[$i]['goods_id'];
            $alist['goods_sn']=$row[$i]['goods_sn'];
            $alist['goods_type']=$row[$i]['goods_type'];
            $ar=array();
            for($j=0;$j<$areanum;$j++){
                $s=$i+$j;
                if($row[$s]['areaid'] != null){
                    $aname= get_areaname($row[$s]['areaid']);
                    $a['areaname']=$aname;
                    $a['num']=$row[$i+$j]['num'];
                    $ar[$row[$s]['areaid']]=$a;
                }

            }
            ksort($ar);//排序
            $alist['area']=$ar;
            $list[]=$alist;
        }
    }


    $arr = array('list' => $list, 'filter' => $filter, 'page_count' => $filter['page_count'], 'record_count' => $filter['record_count']);


    return $arr;
}

/* 获取店铺名 */
function get_areaname($areaid){
    $sql="select areaname from ".$GLOBALS['ecs']->table('area')." where areaid = ".$areaid;

    return $GLOBALS['db']->getOne($sql);
}