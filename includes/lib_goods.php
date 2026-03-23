<?php

/**
 * ECSHOP 商品相关函数库
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: liubo $
 * $Id: lib_goods.php 17217 2011-01-19 06:29:08Z liubo $
*/

if (!defined('IN_ECS'))
{
    die('Hacking attempt');
}

/**
 * 商品推荐usort用自定义排序行数
 */
function goods_sort($goods_a, $goods_b)
{
    if ($goods_a['sort_order'] == $goods_b['sort_order']) {
        return 0;
    }
    return ($goods_a['sort_order'] < $goods_b['sort_order']) ? -1 : 1;

}

/**
 * 获得指定分类同级的所有分类以及该分类下的子分类
 *
 * @access  public
 * @param   integer     $cat_id     分类编号
 * @return  array
 */
function get_categories_tree($cat_id = 0)
{
    if ($cat_id > 0)
    {
        $sql = 'SELECT parent_id FROM ' . $GLOBALS['ecs']->table('category') . " WHERE cat_id = '$cat_id'";
        $parent_id = $GLOBALS['db']->getOne($sql);
    }
    else
    {
        $parent_id = 0;
    }

    /*
     判断当前分类中全是是否是底级分类，
     如果是取出底级分类上级分类，
     如果不是取当前分类及其下的子分类
    */
    $sql = 'SELECT count(*) FROM ' . $GLOBALS['ecs']->table('category') . " WHERE parent_id = '$parent_id' AND is_show = 1 ";
    if ($GLOBALS['db']->getOne($sql) || $parent_id == 0)
    {
        /* 获取当前分类及其子分类 */
        $sql = 'SELECT cat_id,cat_name,cat_name_en,cat_logo,cat_logo_mobile,keywords,keywords_en  ,parent_id,is_show ' .
                'FROM ' . $GLOBALS['ecs']->table('category') .
                "WHERE parent_id = '$parent_id' AND is_show = 1 ORDER BY sort_order ASC, cat_id ASC";

        $res = $GLOBALS['db']->getAll($sql);

        foreach ($res AS $row)
        {
            if ($row['is_show'])
            {
                $cat_arr[$row['cat_id']]['id']   = $row['cat_id'];
				if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']=='zh-en')//英文版本
				{
					$cat_arr[$row['cat_id']]['name'] = $row['cat_name_en'];
				}else
				{
					$cat_arr[$row['cat_id']]['name'] = $row['cat_name'];
				}
                if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']=='zh-en')//英文版本
				{
					$cat_arr[$row['cat_id']]['keywords'] = $row['keywords_en'];
				}else
				{
					$cat_arr[$row['cat_id']]['keywords'] = $row['keywords'];
				}
				$cat_arr[$row['cat_id']]['name_en'] = $row['cat_name_en'];
				$cat_arr[$row['cat_id']]['cat_image']   = '/data/catlogo/'.$row['cat_logo'];
				$cat_arr[$row['cat_id']]['cat_image_mobile']   = '/data/catlogo/'.$row['cat_logo_mobile'];
                $cat_arr[$row['cat_id']]['url']  = build_uri('category', array('cid' => $row['cat_id']), $row['cat_name']);
				// +++ 新增：统计分类及其子分类的商品总数 +++
				$cat_arr[$row['cat_id']]['goods_num'] = calculate_total_goods($row['cat_id']);
                if (isset($row['cat_id']) != NULL)
                {
                    $cat_arr[$row['cat_id']]['cat_id'] = get_child_tree($row['cat_id']);
					
                }
            }
			
			
        }
    }
	
    if(isset($cat_arr))
    {
		$nav_c = get_navigator();
		$k = 10000;
		foreach($nav_c['middle'] as $v){
			foreach($cat_arr as $ss=>$vc){
				if($vc['id'] == $v['cid']){
					unset($cat_arr[$ss]);
					$cat_arr[$k] = $vc;
					$k -= 1;
				}
			}
		}
		asort($cat_arr);
        return $cat_arr;
    }
}



/**
 * 递归计算分类及其子分类的商品总数
 * @param int $cat_id 分类ID
 * @return int 商品总数
 */
function calculate_total_goods($cat_id) {
    $total = 0;
    // 1. 统计当前分类的直接商品数量
    $sql = "SELECT COUNT(*) AS goods_num 
            FROM " . $GLOBALS['ecs']->table('goods') . "
            WHERE cat_id = '$cat_id' 
            AND is_delete = 0 
            AND is_on_sale = 1";
    $current_goods = $GLOBALS['db']->getOne($sql);
    $total += intval($current_goods);

    // 2. 递归统计子分类商品
    $sql = "SELECT cat_id 
            FROM " . $GLOBALS['ecs']->table('category') . "
            WHERE parent_id = '$cat_id'";
    $sub_cats = $GLOBALS['db']->getAll($sql);
    foreach ($sub_cats as $sub) {
        $total += calculate_total_goods($sub['cat_id']);
    }
    return $total;
}
//is_sale 是否线上专卖
function get_categories_tree_sale($cat_id = 0)
{
	if ($cat_id > 0)
	{
		$sql = 'SELECT parent_id FROM ' . $GLOBALS['ecs']->table('category') . " WHERE cat_id = '$cat_id'";
		$parent_id = $GLOBALS['db']->getOne($sql);
	}
	else
	{
		$parent_id = 0;
	}

	$sql = 'SELECT count(*) FROM ' . $GLOBALS['ecs']->table('category') . " WHERE parent_id = '$parent_id' AND is_show = 1 ";
	if ($GLOBALS['db']->getOne($sql) || $parent_id == 0)
	{
		/* 获取当前分类及其子分类 */
		$sql = 'SELECT cat_id,cat_name ,parent_id,is_show ' .
			'FROM ' . $GLOBALS['ecs']->table('category') .
			"WHERE parent_id = '$parent_id' AND is_show = 1 ";

		if($_SESSION['area_rate_id'] == 1){
			$sql .= " and am_online_sale_num>0 ";
		}elseif($_SESSION['area_rate_id'] == 4){
			$sql .= " and hk_xianxia_sale_num>0 ";
		}
		$sql .= "  ORDER BY sort_order ASC, cat_id ASC";
		$res = $GLOBALS['db']->getAll($sql);

		foreach ($res AS $row)
		{

			if ($row['is_show'])
			{
				$cat_arr[$row['cat_id']]['id']   = $row['cat_id'];
				$cat_arr[$row['cat_id']]['name'] = $row['cat_name'];
				$cat_arr[$row['cat_id']]['url']  = build_uri('category', array('cid' => $row['cat_id']), $row['cat_name']);

				if (isset($row['cat_id']) != NULL)
				{
					$cat_arr[$row['cat_id']]['cat_id'] = get_child_tree_asle($row['cat_id']);
				}
			}
		}
	}
	if(isset($cat_arr))
	{
		$nav_c = get_navigator();
		$k = 10000;
		foreach($nav_c['middle'] as $v){
			foreach($cat_arr as $ss=>$vc){
				if($vc['id'] == $v['cid']){
					unset($cat_arr[$ss]);
					$cat_arr[$k] = $vc;
					$k -= 1;
				}
			}
		}
		asort($cat_arr);
		return $cat_arr;
	}
}
function get_child_tree_asle($tree_id = 0)
{
	$three_arr = array();
	$sql = 'SELECT count(*) FROM ' . $GLOBALS['ecs']->table('category') . " WHERE parent_id = '$tree_id' AND is_show = 1 ";
	if ($GLOBALS['db']->getOne($sql) || $tree_id == 0)
	{
		$child_sql = 'SELECT cat_id, cat_name, parent_id, is_show ' .
			'FROM ' . $GLOBALS['ecs']->table('category') .
			"WHERE parent_id = '$tree_id' AND is_show = 1 ";

		if($_SESSION['area_rate_id'] == 1){
			$child_sql .= " and am_online_sale_num>0 ";
		}elseif($_SESSION['area_rate_id'] == 4){
			$child_sql .= " and hk_xianxia_sale_num>0 ";
		}
		$child_sql .= "  ORDER BY sort_order ASC, cat_id ASC";

		$res = $GLOBALS['db']->getAll($child_sql);

		foreach ($res AS $row)
		{
			if ($row['is_show'])
			{
				$three_arr[$row['cat_id']]['id']   = $row['cat_id'];
				$three_arr[$row['cat_id']]['name'] = $row['cat_name'];
				$three_arr[$row['cat_id']]['url']  = build_uri('category', array('cid' => $row['cat_id']), $row['cat_name']);

				if (isset($row['cat_id']) != NULL)
				{
					$three_arr[$row['cat_id']]['cat_id'] = get_child_tree_asle($row['cat_id']);
				}
			}
		}
	}
	return $three_arr;
}

/**
 * 获得指定分类同级的所有分类以及该分类下的子分类
 *
 * @access  public
 * @param   integer     $cat_id     分类编号
 * @return  array
 */
function get_categories_tree_app($cat_id = 0,$type=0)
{
	if ($cat_id > 0)
	{
		$sql = 'SELECT parent_id FROM ' . $GLOBALS['ecs']->table('category') . " WHERE cat_id = '$cat_id'";
		$parent_id = $GLOBALS['db']->getOne($sql);
        if($type>0){
            $parent_id = $cat_id;
        }
	}
	else
	{
		$parent_id = 0;
	}

	/*
	 判断当前分类中全是是否是底级分类，
	如果是取出底级分类上级分类，
	如果不是取当前分类及其下的子分类
	*/
	$sql = 'SELECT count(*) FROM ' . $GLOBALS['ecs']->table('category') . " WHERE parent_id = '$parent_id' AND is_show = 1 ";
	if ($GLOBALS['db']->getOne($sql) || $parent_id == 0)
	{
		/* 获取当前分类及其子分类 */
		$sql = 'SELECT cat_id,cat_name ,parent_id,is_show,cat_logo ' .
				'FROM ' . $GLOBALS['ecs']->table('category') .
				"WHERE parent_id = '$parent_id' AND is_show = 1 ORDER BY sort_order ASC, cat_id ASC";

		$res = $GLOBALS['db']->getAll($sql);

		foreach ($res AS $row)
		{
			if ($row['is_show'])
			{
				$re['id'] = $row['cat_id'];
				$re['name'] = $row['cat_name'];
				$re['url'] = $row['cat_id'];
				if(!empty($row['cat_logo'])){
					$re['cat_logo']  =  'data/catlogo/'.$row['cat_logo'];
				}else{
					$re['cat_logo']  =  '';
				}
				if (isset($row['cat_id']) != NULL)
				{
					$re['cat_id'] = get_child_tree_app($row['cat_id']);
				}
				$cat_arr[]=$re;
			}
		}
	}
	
	if(isset($cat_arr))
	{
		return $cat_arr;
	}
}
/**
 * 获得指定分类同级的所有分类以及该分类下的子分类
 *
 * @access  public
 * @param   integer     $cat_id     分类编号
 * @return  array
 */
function get_categories_tree_img($cat_id = 0,$where= " and  cat_logo <>'' ",$limit=' limit 8')
{
	if ($cat_id > 0)
	{
		$sql = 'SELECT parent_id FROM ' . $GLOBALS['ecs']->table('category') . " WHERE cat_id = '$cat_id'";
		$parent_id = $GLOBALS['db']->getOne($sql);
	}
	else
	{
		$parent_id = 0;
	}

	/*
	 判断当前分类中全是是否是底级分类，
	如果是取出底级分类上级分类，
	如果不是取当前分类及其下的子分类
	*/
	$sql = 'SELECT count(*) FROM ' . $GLOBALS['ecs']->table('category') . " WHERE parent_id = '$parent_id' AND is_show = 1 ";
	if ($GLOBALS['db']->getOne($sql) || $parent_id == 0)
	{
		/* 获取当前分类及其子分类 */
		$sql = 'SELECT cat_id,cat_name,cat_logo ,parent_id,is_show ' .
				'FROM ' . $GLOBALS['ecs']->table('category') .
				"WHERE parent_id = '$parent_id' AND is_show = 1 $where ORDER BY sort_order ASC, cat_id ASC   $limit";

		$res = $GLOBALS['db']->getAll($sql);

		foreach ($res AS $row)
		{
			if ($row['is_show'])
			{
				$cat_arr[$row['cat_id']]['id']   = $row['cat_id'];
				$cat_arr[$row['cat_id']]['name'] = $row['cat_name'];
				$cat_arr[$row['cat_id']]['url']  = build_uri('category', array('cid' => $row['cat_id']), $row['cat_name']);
				$cat_arr[$row['cat_id']]['cat_logo'] = $row['cat_logo'];
				if (isset($row['cat_id']) != NULL)
				{
					$cat_arr[$row['cat_id']]['cat_id'] = get_child_tree($row['cat_id']);
				}
			}
		}
	}
	if(isset($cat_arr))
	{
		return $cat_arr;
	}
}
function get_child_tree($tree_id = 0, $lang_s = 'zh-tw') {
    $three_arr = array();
    $sql = 'SELECT count(*) FROM ' . $GLOBALS['ecs']->table('category') . " WHERE parent_id = '$tree_id' AND is_show = 1 ";
    if ($GLOBALS['db']->getOne($sql) || $tree_id == 0) {
        $child_sql = 'SELECT cat_id,cat_logo,cat_logo_webp,keywords,keywords_en,cat_logo_mobile,cat_logo_mobile_webp, cat_name,cat_name_en, parent_id, is_show ' .
                'FROM ' . $GLOBALS['ecs']->table('category') .
                "WHERE parent_id = '$tree_id' AND is_show = 1 ORDER BY sort_order ASC, cat_id ASC";
        $res = $GLOBALS['db']->getAll($child_sql);
        
        // 遍历每个分类
        foreach ($res AS $row) {
            if ($row['is_show']) {
                // ===================== 新增：商品数量统计 =====================
                // 获取当前分类及其子分类的商品数量
                $children = get_children($row['cat_id']); // 获取所有子分类ID
                $sql = "SELECT COUNT(*) FROM " . $GLOBALS['ecs']->table('goods') . " AS g
                        WHERE g.is_on_sale = 1 
                          AND g.is_alone_sale = 1 
                          AND g.is_delete = 0 
                          AND (" . $children . " OR " . get_extension_goods($children) . ")";
                $goods_count = $GLOBALS['db']->getOne($sql);
                // ===================== 新增结束 =====================
                
                $three_arr[$row['cat_id']]['id']   = $row['cat_id'];
                $three_arr[$row['cat_id']]['name'] = $row['cat_name'];
                $three_arr[$row['cat_id']]['cat_name'] = $row['cat_name'];
				$three_arr[$row['cat_id']]['keywords'] = $row['keywords'];
                $three_arr[$row['cat_id']]['cat_thumb'] = $row['cat_logo'];
                $three_arr[$row['cat_id']]['cat_thumb_webp'] = $row['cat_logo_webp'];
                $three_arr[$row['cat_id']]['cat_thumb_mobile'] = $row['cat_logo_mobile'];
                $three_arr[$row['cat_id']]['cat_thumb_mobile_webp'] = $row['cat_logo_mobile_webp'];
                
                // ============== 新增：添加商品数量到结果数组 ==============
                $three_arr[$row['cat_id']]['goods_count'] = intval($goods_count); 
                // =====================================================
                
                if($lang_s=='zh-en'&&isset($row['cat_name_en'])&&$row['cat_name_en']!='') {
                    $three_arr[$row['cat_id']]['name'] = $row['cat_name_en'];
					$three_arr[$row['cat_id']]['cat_name'] = $row['cat_name_en'];
                }
                if($lang_s=='zh-en'&&isset($row['keywords_en'])&&$row['keywords_en']!='') {
                    $three_arr[$row['cat_id']]['keywords'] = $row['keywords_en'];
					$three_arr[$row['cat_id']]['cat_name'] = $row['cat_name_en'];
                }
                if(isset($row['cat_name_en'])&&$row['cat_name_en']!='') {
                    $three_arr[$row['cat_id']]['cat_name_en'] = $row['cat_name_en'];
                } else {
                    $three_arr[$row['cat_id']]['cat_name_en'] = $row['cat_name'];
                }
                
                if($lang_s=='zh-en'&&isset($row['cat_name_en'])&&$row['cat_name_en']!='') {
                    $three_arr[$row['cat_id']]['cat_name_en'] = $row['cat_name'];
                }
                
                $three_arr[$row['cat_id']]['url']  = build_uri('category', array('cid' => $row['cat_id']), $row['cat_name']);
                
                if (isset($row['cat_id']) != NULL) {
                    $three_arr[$row['cat_id']]['cat_id'] = get_child_tree($row['cat_id']);
                }
            }
        }
    }
    return $three_arr;
}

function get_child_tree_app($tree_id = 0)
{
	$three_arr = array();
	$sql = 'SELECT count(*) FROM ' . $GLOBALS['ecs']->table('category') . " WHERE parent_id = '$tree_id' AND is_show = 1 ";
	if ($GLOBALS['db']->getOne($sql) || $tree_id == 0)
	{
		$child_sql = 'SELECT cat_id, cat_name, parent_id, is_show,cat_logo ' .
				'FROM ' . $GLOBALS['ecs']->table('category') .
				"WHERE parent_id = '$tree_id' AND is_show = 1 ORDER BY sort_order ASC, cat_id ASC";
		$res = $GLOBALS['db']->getAll($child_sql);
		foreach ($res AS $row)
		{
			if ($row['is_show'])
			{
				$re['id']=$row['cat_id'];;
				$re['id']   = $row['cat_id'];
				$re['name'] = $row['cat_name'];
				$re['url']  =  $row['cat_id'];

				if(!empty($row['cat_logo'])){
					$re['cat_logo']  =  'data/catlogo/'.$row['cat_logo'];
				}else{
					$re['cat_logo']  =  '';
				}

				if (isset($row['cat_id']) != NULL)
				{
					$re['cat_id'] = get_child_tree_app($row['cat_id']);
				}
				$three_arr[]=$re;
			}
		}
	}
	return $three_arr;
}

function get_child_tree_nav($tree_id = 0,$lang_s = 'zh-tw')
{
	if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']=='zh-en')
	{
		$lang_s = 'zh-en';
	}
    $three_arr = array();
    if($tree_id > 0){
    $sql = 'SELECT count(*) FROM ' . $GLOBALS['ecs']->table('category') . " WHERE parent_id = '$tree_id' AND is_show = 1  ";
	
    if ($GLOBALS['db']->getOne($sql) || $tree_id == 0)
    {
        $child_sql = 'SELECT cat_id, cat_name,cat_name_en, parent_id, is_show ' .
            'FROM ' . $GLOBALS['ecs']->table('category') .
            "WHERE parent_id = '$tree_id' AND is_show = 1  ORDER BY sort_order ASC, cat_id ASC";
        $res = $GLOBALS['db']->getAll($child_sql);
        foreach ($res AS $row)
        {
            if ($row['is_show'])
            {
                $three_arr[$row['cat_id']]['id']   = $row['cat_id'];
                $three_arr[$row['cat_id']]['name'] = $row['cat_name'];
                if(isset($row['cat_name_en'])&&$row['cat_name_en']!=''&&$lang_s != 'zh-tw')
                {
                	$three_arr[$row['cat_id']]['name'] = $row['cat_name_en'];
                }else 
                {
                	$three_arr[$row['cat_id']]['cat_name_en'] = $row['cat_name'];
                }
                $three_arr[$row['cat_id']]['url']  = build_uri('category', array('cid' => $row['cat_id']), $row['cat_name']);

                if (isset($row['cat_id']) != NULL)
                {
                    $three_arr[$row['cat_id']]['cat_id'] = get_child_tree_nav($row['cat_id'],$lang_s);
                }
            }
        }
    }
    }
   
    return $three_arr;
}

function check_child_nav($id){
    if($id>0){
        $sql = 'SELECT parent_id FROM ' . $GLOBALS['ecs']->table('category') . " WHERE cat_id = '$id'";
        if($GLOBALS['db']->getOne($sql)){
            return false;
        }else{
            return true;
        }
    }else{
        return true;
    }
}

function check_cat_goods($id,$type=1){
	if($type==1) {
		$children = get_children($id);
	}else{
		$cid = array();
		foreach($id as $v){
			$cid[] = get_children($v['id']);
		}
		$children = implode(' or ',$cid);
	}
	$sql = 'select count(*) from '.$GLOBALS['ecs']->table('goods')." as g where g.is_on_sale = 1 AND g.is_alone_sale = 1 AND g.is_delete = 0 AND g.area_shop_price like '%".$_SESSION['area_rate_id']."%' AND ($children or ".get_extension_goods($children).")";

	return $GLOBALS['db']->getOne($sql);
}
function check_cat_goods_on($id,$type=1){
	if($type==1) {
		$children = get_children($id);
	}else{
		$cid = array();
		foreach($id as $v){
			$cid[] = get_children($v['id']);
		}
		$children = implode(' or ',$cid);
	}
	$sql = 'select count(*) from '.$GLOBALS['ecs']->table('goods')." as g where g.is_on_sale = 1 AND g.online_sale_z=1 AND g.is_alone_sale = 1 AND g.is_delete = 0 AND g.area_shop_price like '%".$_SESSION['area_rate_id']."%' AND ($children or ".get_extension_goods($children).")";

	return $GLOBALS['db']->getOne($sql);
}
function check_cat_goods_ons($id,$type=1){
	if($type==1) {
		$children = get_children($id);
	}else{
		$cid = array();
		foreach($id as $v){
			$cid[] = get_children($v['id']);
		}
		$children = implode(' or ',$cid);
	}
	$sql = 'select count(*) from '.$GLOBALS['ecs']->table('goods')." as g where g.is_on_sale = 1 AND g.online_sale_z=1 AND g.is_alone_sale = 1 AND g.is_delete = 0 AND g.area_shop_price like '%".$_SESSION['area_rate_id']."%' AND ($children or ".get_extension_goods($children).")";

	return $GLOBALS['db']->getOne($sql);
}
function check_child_nav_equal_zero($id){
    if($id>0){ 
        $sql = 'SELECT parent_id FROM ' . $GLOBALS['ecs']->table('category') . " WHERE cat_id = '$id'";
        $result = $GLOBALS['db']->getOne($sql);
        if($result){
            return $result;
        }else{
            return true;
        }
    }else{
        return true;
    }
}

/**
 * 获取搜素关键字列表
 */
function get_kwd_list(){
    // 增加文件缓存逻辑
    $cache_key = 'kwd_list';
    $cache_dir = ROOT_PATH . 'temp/static_caches/';
    $cache_file = $cache_dir . $cache_key . '.json';
    
    // 缓存有效期 1 小时
    if (file_exists($cache_file) && (time() - filemtime($cache_file) < 3600)) {
        $data = file_get_contents($cache_file);
        if ($data) {
            $cached_result = json_decode($data, true);
            if (is_array($cached_result)) return $cached_result;
        }
    }

    //获取搜素的关键字列表
    $res = $GLOBALS['db']->getOne("SELECT value FROM " . $GLOBALS['ecs']->table('shop_config') . " WHERE id = 330");
    $keywords_list = array();
    if($res){
        $keywords_arr = array_filter(explode(',',$res));

        foreach ($keywords_arr as $k => $v) {
            $keywords_list[$k]['url'] = "search.php?category=0&keywords=".$v."&brand=0&action=&goods_type=0&sc_ds=0&min_price=0&max_price=0&sort=goods_id&order=DESC&page=";
            $keywords_list[$k]['kwd'] = $v;
        }  
    }

    // 写入缓存
    if (!empty($keywords_list)) {
        if (!is_dir($cache_dir)) @mkdir($cache_dir, 0777, true);
        @file_put_contents($cache_file, json_encode($keywords_list, JSON_UNESCAPED_UNICODE));
    }

    return $keywords_list;
}

function get_kwd_list_tw(){
    // 增加文件缓存逻辑
    $cache_key = 'kwd_list_tw';
    $cache_dir = ROOT_PATH . 'temp/static_caches/';
    $cache_file = $cache_dir . $cache_key . '.json';
    
    // 缓存有效期 1 小时
    if (file_exists($cache_file) && (time() - filemtime($cache_file) < 3600)) {
        $data = file_get_contents($cache_file);
        if ($data) {
            $cached_result = json_decode($data, true);
            if (is_array($cached_result)) return $cached_result;
        }
    }

	//获取搜素的关键字列表
	$res = $GLOBALS['db']->getOne("SELECT value FROM " . $GLOBALS['ecs']->table('shop_config') . " WHERE id = 6178");
	$keywords_list = array();
	if($res){
		$keywords_arr = array_filter(explode(',',$res));

		foreach ($keywords_arr as $k => $v) {
			$keywords_list[$k]['url'] = "search.php?category=0&keywords=".$v."&brand=0&action=&goods_type=0&sc_ds=0&min_price=0&max_price=0&sort=goods_id&order=DESC&page=";
			$keywords_list[$k]['kwd'] = $v;
		}
	}

    // 写入缓存
    if (!empty($keywords_list)) {
        if (!is_dir($cache_dir)) @mkdir($cache_dir, 0777, true);
        @file_put_contents($cache_file, json_encode($keywords_list, JSON_UNESCAPED_UNICODE));
    }

	return $keywords_list;
}
/**
 * 调用当前分类的销售排行榜
 *
 * @access  public
 * @param   string  $cats   查询的分类
 * @return  array
 */
function get_top10($cats = '')
{
    $cats = get_children($cats);
  ///  $where = !empty($cats) ? "AND ($cats OR " . get_extension_goods($cats) . ") " : '';
	$where = '';
    if($_SESSION['area_rate_id']>0){
    	$where .= " and g.area_shop_price like '%".$_SESSION['area_rate_id']."%'";
    }
    /* 排行统计的时间 */
    switch ($GLOBALS['_CFG']['top10_time'])
    {
        case 1: // 一年
            $top10_time = "AND o.order_sn >= '" . date('Ymd', gmtime() - 365 * 86400) . "'";
        break;
        case 2: // 半年
            $top10_time = "AND o.order_sn >= '" . date('Ymd', gmtime() - 180 * 86400) . "'";
        break;
        case 3: // 三个月
            $top10_time = "AND o.order_sn >= '" . date('Ymd', gmtime() - 90 * 86400) . "'";
        break;
        case 4: // 一个月
            $top10_time = "AND o.order_sn >= '" . date('Ymd', gmtime() - 30 * 86400) . "'";
        break;
        default:
            $top10_time = '';
            
    }

    $sql = 'SELECT g.goods_id, g.goods_name, g.shop_price,b.brand_name, g.goods_thumb, SUM(og.goods_number) as goods_number ' .
           'FROM ' . $GLOBALS['ecs']->table('goods') . ' AS g, ' .
              // $GLOBALS['ecs']->table('order_info') . ' AS o, ' .
                $GLOBALS['ecs']->table('order_goods') . ' AS og ,' .
                $GLOBALS['ecs']->table('brand') . ' AS b ' .
           "WHERE g.is_on_sale = 1 AND g.is_alone_sale = 1 AND b.brand_id=g.brand_id AND g.is_delete = 0 $where $top10_time " ;
   
    //判断是否启用库存，库存数量是否大于0
    if ($GLOBALS['_CFG']['use_storage'] == 1)
    {
       // $sql .= " AND g.goods_number > 0 ";
    }
    $sql .= " AND g.area_shop_price like '%".$_SESSION['area_rate_id']."%' ";
    $sql .= '  AND og.goods_id = g.goods_id ' .
   // $sql .= ' AND og.order_id = o.order_id AND og.goods_id = g.goods_id ' .
           //"AND (o.order_status = '" . OS_CONFIRMED .  "' OR o.order_status = '" . OS_SPLITED . "') " .
          // "AND (o.pay_status = '" . PS_PAYED . "' OR o.pay_status = '" . PS_PAYING . "') " .
           //"AND (o.shipping_status = '" . SS_SHIPPED . "' OR o.shipping_status = '" . SS_RECEIVED . "') " .
           'GROUP BY g.goods_id ORDER BY goods_number DESC, g.goods_id DESC LIMIT ' . $GLOBALS['_CFG']['top_number'];
   
    $arr = $GLOBALS['db']->getAll($sql);

    for ($i = 0, $count = count($arr); $i < $count; $i++)
    {
    	$dl_pd = 0;
    	if($_SESSION['user_id'])
    	{
    		$sql = "SELECT r.dl_pd FROM  ".$GLOBALS['ecs']->table('user_rank')." AS r , ".$GLOBALS['ecs']->table('users')." as u WHERE u.user_rank=r.rank_id and u.user_id=".$_SESSION['user_id'];
    		$dl_pd = $GLOBALS['db']->getOne($sql);
    	}
    	$dl_goods = 0;
    	$sql = " SELECT dl_goods FROM ".$GLOBALS['ecs']->table('goods')." WHERE goods_id=".$arr[$i]['goods_id'];
    	$dl_goods = $GLOBALS['db']->getOne($sql);
    	
        $arr[$i]['short_name'] = $GLOBALS['_CFG']['goods_name_length'] > 0 ?
                                    sub_str($arr[$i]['goods_name'], $GLOBALS['_CFG']['goods_name_length']) : $arr[$i]['goods_name'];
        $arr[$i]['url']        = build_uri('goods', array('gid' => $arr[$i]['goods_id']), $arr[$i]['goods_name']);
        $arr[$i]['thumb'] = get_image_path($arr[$i]['goods_id'], $arr[$i]['goods_thumb'],true);
    	if($_SESSION['area_rate_id'] > 0)
        		{
        			if($dl_pd==1&&$dl_goods==1)
        			{
        				$shop_price_rate = get_price_area($arr[$i]['goods_id'],0,'shop_price',0,0,4);//代理登陆代理商品取香港价格
        				$arr[$i]['price']   = 'HKD $ '.$shop_price_rate;
        			}else
        			{
        				$shop_price_rate = get_price_area($arr[$i]['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']);//取地区促销价格
        				$arr[$i]['price']   = price_format($shop_price_rate);
        			}
        			
        		}else
        		{
        			$arr[$i]['price'] = price_format($arr[$i]['shop_price']);
        		}
    }

    return $arr;
}


function get_top_goods_hc($lang_ss = 'zh-tw')
{
    global $db, $ecs;
    
    // 1. 缓存基础参数
    $current_timestamp = time();
    $half_hour_period = floor($current_timestamp / 1800);
    $area_rate_id = isset($_SESSION['area_rate_id']) ? intval($_SESSION['area_rate_id']) : 0;
    $user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;
    $user_rank = isset($_SESSION['user_rank']) ? intval($_SESSION['user_rank']) : 0;

    // 获取代理标记，用于区分缓存维度
    $dl_pd = 0;
    if ($user_id > 0) {
        $sql_dl = "SELECT r.dl_pd FROM " . $ecs->table('user_rank') . " AS r, " . $ecs->table('users') . " AS u " .
                  " WHERE u.user_rank = r.rank_id AND u.user_id = " . $user_id;
        $dl_pd = intval($db->getOne($sql_dl));
    }

    // 优化：包含 user_rank 和 dl_pd 到缓存 ID，实现所有用户级别的共享缓存
    $cache_key = 'top_goods_' . $lang_ss . '_ar' . $area_rate_id . '_rk' . $user_rank . '_dl' . $dl_pd . '_hp' . $half_hour_period;
    $cache_dir = ROOT_PATH . 'temp/static_caches/';
    $cache_file = $cache_dir . $cache_key . '.json';
    
    if (file_exists($cache_file)) {
        $data = file_get_contents($cache_file);
        if ($data) {
            $cached_result = json_decode($data, true);
            if (is_array($cached_result)) return $cached_result;
        }
    }
    
    // 2. 批量查询原始商品数据
    $sql = "SELECT g.*, b.brand_name FROM " . $GLOBALS['ecs']->table('goods') . " AS g " .
           " LEFT JOIN " . $GLOBALS['ecs']->table('brand') . " AS b ON b.brand_id = g.brand_id " .
           " WHERE g.is_on_sale = 1 AND g.is_alone_sale = 1 AND g.is_delete = 0";
    
    if ($area_rate_id > 0) {
        $sql .= " AND g.area_shop_price like '%" . $area_rate_id . "%'";
    }
    $sql .= " ORDER BY g.top_number DESC LIMIT " . (isset($GLOBALS['_CFG']['top_number']) ? intval($GLOBALS['_CFG']['top_number']) : 10);
    
    $list = $db->getAll($sql);
    if (empty($list)) return array();

    // 3. 循环处理数据
    foreach($list as $k => $v) {
        // 多语言处理
        $list[$k]['short_name'] = ($lang_ss != 'zh-tw' && !empty($v['goods_name_en'])) ? $v['goods_name_en'] : $v['goods_name'];
        $list[$k]['goods_brief'] = ($lang_ss != 'zh-tw' && !empty($v['goods_brief_en'])) ? $v['goods_brief_en'] : $v['goods_brief'];
        
        $list[$k]['url'] = build_uri('goods', array('gid' => $v['goods_id']), $v['goods_name']);
        $list[$k]['thumb'] = get_image_path($v['goods_id'], $v['goods_thumb'], true);
        
        // 价格逻辑：代理商品固定取香港(rate=4)价格
        $target_rate = ($dl_pd == 1 && $v['dl_goods'] == 1) ? 4 : $area_rate_id;
        $shop_price = get_price_area($v['goods_id'], 0, 'shop_price', 0, 0, $target_rate);
        
        $list[$k]['price'] = $shop_price;
        $list[$k]['price_format'] = ($target_rate == 4) ? 'HKD $ ' . $shop_price : price_format($shop_price);
        
        // 市场价同步
        $market_price = get_price_area($v['goods_id'], 0, 'market_price', 0, 0, $target_rate);
        $list[$k]['market_price'] = ($target_rate == 4) ? 'HKD $ ' . $market_price : price_format($market_price);
        
        $list[$k]['shop_price_formated'] = $list[$k]['price_format'];
        
        // 其他信息
        $list[$k]['promotion'] = get_promotion_info($v['goods_id']);
        $p_price = get_goods_price_small($v['goods_id']);
        $list[$k]['min_price'] = ceil($p_price > 0 ? $p_price : $shop_price);
        $list[$k]['rank_prices'] = get_user_rank_prices($v['goods_id'], $shop_price);
        $list[$k]['rate_price_format'] = ($target_rate == 4) ? 'HKD $ ' : ($_SESSION['area_rate_code'] . " $ ");
    }
    
    // 4. 写入缓存
    if (!empty($list)) {
        @file_put_contents($cache_file, json_encode($list, JSON_UNESCAPED_UNICODE));
    }
    
    return $list;
}
function get_top_goods($lang_ss = 'zh-tw'){
	
	$sql = "select * from ".$GLOBALS['ecs']->table('goods')." where  is_on_sale = 1 AND is_alone_sale = 1 AND is_delete = 0 AND area_shop_price like '%".$_SESSION['area_rate_id']."%' order by top_number desc LIMIT " . $GLOBALS['_CFG']['top_number'];
	//top_number > 0 andecho $sql;die;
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

			if(isset( $v['goods_name_en'])&&$v['goods_name_en']!=''&&$lang_ss!= 'zh-tw')
            {
            
			$list[$k]['short_name'] = $v['goods_name_en'];
			
            }elseif($lang_ss != 'zh-en')
			{
			
				$list[$k]['short_name'] = $v['goods_name'];
			}
			if(isset( $v['goods_brief_en'])&&$v['goods_brief_en']!=''&&$lang_ss!= 'zh-tw')
            {
            
			$list[$k]['goods_brief'] = $v['goods_brief_en'];
			
            }elseif($lang_ss != 'zh-en')
			{
			
				$list[$k]['goods_brief'] = $v['goods_brief'];
			}
			


		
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
				$shop_price_rate = get_price_area($v['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']);//取地区促销价格
				$list[$k]['price_format']   = price_format($shop_price_rate);
				$list[$k]['price']   =$shop_price_rate;
			}

		}else
		{
			$list[$k]['price_format'] = price_format(get_price_area($v['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']));
			$list[$k]['price']   =get_price_area($v['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']);;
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
				
				$shop_price_rate = get_price_area($v['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']);//取地区价格
				$v['shop_price']   = $shop_price_rate;
				$v['shop_price_formated']   = price_format($shop_price_rate);
				$market_price_rate = get_price_area($v['goods_id'],0,'market_price',0,0,$_SESSION['area_rate_id']);
				
				$v['market_price'] = price_format($market_price_rate);
				
			}
		}else
		{
			
			
			$v['market_price']        = price_format($v['market_price']);
			$v['shop_price_formated'] = price_format($v['shop_price']);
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
 * 调用当前分类的销售排行榜
 *
 * @access  public
 * @param   string  $cats   查询的分类
 * @return  array
 */
function get_top5($cats = '')
{
	$cats = get_children($cats);
	$where = !empty($cats) ? "AND ($cats OR " . get_extension_goods($cats) . ") " : '';
	if($_SESSION['area_rate_id']>0){
		$where .= " and g.area_shop_price like '%".$_SESSION['area_rate_id']."%'";
	}
	/* 排行统计的时间 */
	switch ($GLOBALS['_CFG']['top10_time'])
	{
		case 1: // 一年
			$top10_time = "AND o.order_sn >= '" . date('Ymd', gmtime() - 365 * 86400) . "'";
			break;
		case 2: // 半年
			$top10_time = "AND o.order_sn >= '" . date('Ymd', gmtime() - 180 * 86400) . "'";
			break;
		case 3: // 三个月
			$top10_time = "AND o.order_sn >= '" . date('Ymd', gmtime() - 90 * 86400) . "'";
			break;
		case 4: // 一个月
			$top10_time = "AND o.order_sn >= '" . date('Ymd', gmtime() - 30 * 86400) . "'";
			break;
		default:
			$top10_time = '';
	}

	$sql = 'SELECT g.goods_id, g.goods_name, g.shop_price, g.goods_thumb, SUM(og.goods_number) as goods_number ' .
			'FROM ' . $GLOBALS['ecs']->table('goods') . ' AS g, ' .
			$GLOBALS['ecs']->table('order_info') . ' AS o, ' .
			$GLOBALS['ecs']->table('order_goods') . ' AS og ' .
			"WHERE g.is_on_sale = 1 AND g.is_alone_sale = 1 AND g.is_delete = 0 $where $top10_time " ;
	//判断是否启用库存，库存数量是否大于0
	if ($GLOBALS['_CFG']['use_storage'] == 1)
	{
		$sql .= " AND g.goods_number > 0 ";
	}
	$sql .= ' AND og.order_id = o.order_id AND og.goods_id = g.goods_id ' .
			"AND (o.order_status = '" . OS_CONFIRMED .  "' OR o.order_status = '" . OS_SPLITED . "') " .
			"AND (o.pay_status = '" . PS_PAYED . "' OR o.pay_status = '" . PS_PAYING . "') " .
			"AND (o.shipping_status = '" . SS_SHIPPED . "' OR o.shipping_status = '" . SS_RECEIVED . "') " .
			'GROUP BY g.goods_id ORDER BY goods_number DESC, g.goods_id DESC LIMIT 5 ' ;
	 
	$arr = $GLOBALS['db']->getAll($sql);

	for ($i = 0, $count = count($arr); $i < $count; $i++)
	{
		$sql = "select sum(goods_number) from " . $GLOBALS['ecs']->table('order_goods') . " AS g ,".$GLOBALS['ecs']->table('order_info') . " AS o WHERE o.order_id=g.order_id and g.goods_id = " . $arr[$i]['goods_id']  ;
		$arr[$i]['num'] =  $GLOBALS['db']->getOne($sql);
	$arr[$i]['short_name'] = $GLOBALS['_CFG']['goods_name_length'] > 0 ?
			sub_str($arr[$i]['goods_name'], $GLOBALS['_CFG']['goods_name_length']) : $arr[$i]['goods_name'];
        $arr[$i]['url']        = build_uri('goods', array('gid' => $arr[$i]['goods_id']), $arr[$i]['goods_name']);
        $arr[$i]['thumb'] = get_image_path($arr[$i]['goods_id'], $arr[$i]['goods_thumb'],true);
        		
        		if($_SESSION['area_rate_id'] > 0)
        		{
        			$shop_price_rate = get_price_area($arr[$i]['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']);//取地区促销价格
        			$arr[$i]['price']   = price_format($shop_price_rate);
        		}else
        		{
        			$arr[$i]['price'] = price_format($arr[$i]['shop_price']);
        		}
	}

	return $arr;
	}
/**
 * 获得推荐商品
 *
 * @access  public
 * @param   string      $type       推荐类型，可以是 best, new, hot
 * @return  array
 */
function get_recommend_goods($type = '', $cats = '',$number=0,$lang_s = 'zh-tw')
{
    if (!in_array($type, array('best', 'new', 'hot','online_sale_z')))
    {
        return array();
    }
    $where = '';
    
    if($_SESSION['area_rate_id']>0){
    	$where .= " and g.area_shop_price like '%".$_SESSION['area_rate_id']."%' "; //显示该地区价格
    }
    
    //取不同推荐对应的商品
    static $type_goods = array();
    if (empty($type_goods[$type]))
    {
    	
        //初始化数据
        $type_goods['best'] = array();
        $type_goods['new'] = array();
        $type_goods['hot'] = array();
        $type_goods['online_sale_z'] = array();
        $data = read_static_cache('recommend_goods');
      
        if ($data === false)
        {
        	
            $sql = 'SELECT g.goods_id, g.is_best,g.online_sale_z, g.is_new, g.is_hot, g.is_promote, b.brand_name,g.sort_order ' .
               ' FROM ' . $GLOBALS['ecs']->table('goods') . ' AS g ' .
               ' LEFT JOIN ' . $GLOBALS['ecs']->table('brand') . ' AS b ON b.brand_id = g.brand_id ' .
               ' WHERE g.is_on_sale = 1 AND g.is_alone_sale = 1 AND g.is_delete = 0 AND (g.is_best = 1 OR g.is_new =1 OR g.is_hot = 1 or .g.online_sale_z = 1)'.$where.
               ' ORDER BY g.sort_order, g.last_update DESC';
            
            $goods_res = $GLOBALS['db']->getAll($sql);
           
            //定义推荐,最新，热门，促销商品
            $goods_data['best'] = array();
            $goods_data['new'] = array();
            $goods_data['hot'] = array();
            $goods_data['online_sale_z'] = array();
            $goods_data['brand'] = array();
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
                  
					if($key=='new'&&$num==3)
					{
						$num = 8;
					}
					if($key=='hot'&&$num==3)
					{
						$num = 8;
					}
                    $data_count = count($goods_data[$key]);
                    
                    $num = $data_count > $num  ? $num : $data_count;
                    
                    if($data=='recommend_online_sale_z')
                    {
                    	$num = 12;
                    	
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
        $sql = 'SELECT g.goods_id,g.dl_goods,g.online_sale_z,g.keywords,g.keywords_en, g.goods_name,g.goods_name_en,g.volume_start_date,g.volume_end_date, g.goods_name_style, g.market_price, g.shop_price AS org_price, g.promote_price, ' .
                "IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS shop_price, ".
                "promote_start_date, promote_end_date, g.goods_brief,g.goods_brief_en, g.goods_thumb, g.goods_img, RAND() AS rnd " .
                'FROM ' . $GLOBALS['ecs']->table('goods') . ' AS g ' .
                "LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
                "ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' ";
        $type_merge = array_merge($type_array['new'], $type_array['best'], $type_array['hot'],$type_array['online_sale_z']);
        $type_merge = array_unique($type_merge);
        $sql .= ' WHERE g.goods_id ' . db_create_in($type_merge);
        /*if($_SESSION['area_rate_id']>0){
            $sql .= " and g.area_shop_price like '%".$_SESSION['area_rate_id']."%'";
        }*/
        $sql .= ' ORDER BY g.sort_order, g.last_update DESC';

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
			$sql = "select price from ".$GLOBALS['ecs']->table('price_area')."where areaid=0 and  goods_id=".$row['goods_id']." and price_type='user_price' AND areaid_rate=".$_SESSION['area_rate_id']." and hd_id=1";
            $vip_mes = $GLOBALS['db']->getOne($sql);
			$sql = "select discount from ".$GLOBALS['ecs']->table('user_rank')." where rank_id=1 ";
			$vip_discount = $GLOBALS['db']->getOne($sql);
			if($vip_mes==-1)
			{}else
			{
				$goods[$idx]['vip_price'] = price_format($vip_mes);
			}
			if ($row['promote_price'] > 0)
            {
                $promote_price = bargain_price($row['promote_price'], $row['promote_start_date'], $row['promote_end_date']);
                if($promote_price > 0)
                {
					$vip_mes = ceil($promote_price * $vip_discount / 100);
					$goods[$idx]['vip_price'] = price_format($vip_mes);
					
                	if($_SESSION['area_rate_id'] > 0)
                	{
                		if($dl_pd==1&&$dl_goods==1)
                		{
                			$promote_price_rate = get_price_area($row['goods_id'],0,'promote_price',0,0,4);//代理登陆代理商品取香港价格
                			
                			$goods[$idx]['promote_price'] = $promote_price_rate > 0 ? 'HKD $ '.$promote_price_rate : '';
                		}else 
                		{
                			$promote_price_rate = get_price_area($row['goods_id'],0,'promote_price',0,0,$_SESSION['area_rate_id']);//取地区促销价格
                			
                			$goods[$idx]['promote_price'] = $promote_price_rate > 0 ? price_format($promote_price_rate) : '';
                		}
                	}else 
                	{
                		$goods[$idx]['promote_price'] = $promote_price > 0 ? price_format($promote_price) : '';
                	}
                }
            }
            else
            {
                $goods[$idx]['promote_price'] = '';
            }
            $goods[$idx]['market_price'] = price_format(get_price_area($row['goods_id'],0,'market_price',0,0,$_SESSION['area_rate_id']));
            
            $p_price = get_goods_price_small($row['goods_id']);
           
            if($dl_pd==1&&$dl_goods==1)
			{
				$goods[$idx]['rate_price_format'] = 'HKD $ ';
			}else {
				$goods[$idx]['rate_price_format'] = $_SESSION['area_rate_code']."  $ ";
			}
			if(empty($p_price)||$p_price==0){
				$goods[$idx]['min_price'] = price_format(get_price_area($row['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']));
			}else{
				$goods[$idx]['min_price'] = price_format($p_price);
			}
			
			$goods[$idx]['online_sale_z']           = $row['online_sale_z'];
            $goods[$idx]['id']           = $row['goods_id'];
            $goods[$idx]['name']         = $row['goods_name'];
            
            $goods[$idx]['brief']        = $row['goods_brief'];
            $goods[$idx]['brand_name']   = isset($goods_data['brand'][$row['goods_id']]) ? $goods_data['brand'][$row['goods_id']] : '';
            $goods[$idx]['goods_style_name']   = add_style($row['goods_name'],$row['goods_name_style']);
            $goods[$idx]['short_name']   = $GLOBALS['_CFG']['goods_name_length'] > 0 ?
                                               sub_str($row['goods_name'], $GLOBALS['_CFG']['goods_name_length']) : $row['goods_name'];
            if(isset( $row['goods_brief_en'])&&$row['goods_brief_en']!=''&&$lang_s != 'zh-tw')
            {
				$goods[$idx]['brief']        = $row['goods_brief_en'];
			}else
			{
				
			}
			if(isset( $row['keywords_en'])&&$row['keywords_en']!=''&&$lang_s != 'zh-tw')
            {
				$goods[$idx]['keywords']         = $row['keywords_en'];
			}else
			{
				$goods[$idx]['keywords']         = $row['keywords'];
			}
			
			if(isset( $row['goods_name_en'])&&$row['goods_name_en']!=''&&$lang_s != 'zh-tw')
            {
            $goods[$idx]['name']         = $row['goods_name_en'];
			$goods[$idx]['short_style_name']   = $row['goods_name_en'];
            }else 
            {
				$goods[$idx]['short_style_name']   = add_style($goods[$idx]['short_name'],$row['goods_name_style']);
            	$goods[$idx]['name_en'] = $row['goods_name'];
            }
            if($_SESSION['area_rate_id'] > 0)
            {
            	
            	
	            	if($dl_pd==1&&$dl_goods==1)
	            	{
	            		$shop_price_rate = get_price_area($row['goods_id'],0,'shop_price',0,0,4);//取地区促销价格
	            	}else 
	            	{
	            		$shop_price_rate = get_price_area($row['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']);//取地区促销价格
	            	}
					if($vip_mes == -1)
					{
						$vip_mes = ceil($shop_price_rate * $vip_discount / 100);
						$goods[$idx]['vip_price'] = price_format($vip_mes);
					}
					
	            	$goods[$idx]['shop_price']   = price_format($shop_price_rate);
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
		            		$sql = "SELECT price,num FROM ".$GLOBALS['ecs']->table('price_area')."  WHERE  (price_type='volume_price' or price_type='sn_volume_price') and goods_id=".$row['goods_id']." and areaid=0 and areaid_rate=".$_SESSION['area_rate_id']." order by price " ;
		            		 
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
								if($lang_s != 'zh-tw')
								{
									$goods[$idx]['shop_price_mes']   = $goods_list_num['num'].'pieces in total';
		            			$goods[$idx]['shop_price_mes_price'] = 'HKD $'.$shop_price_rate1;
								}else
								{
									$goods[$idx]['shop_price_mes']   = '滿'.$goods_list_num['num'].'件';
		            			$goods[$idx]['shop_price_mes_price'] = 'HKD $'.$shop_price_rate1;
								}
		            			
		            		}
		            		//
		            	}else
		            	{
		            		$goods[$idx]['shop_price']   = price_format($shop_price_rate);
		            		if($pan_s>0)
		            		{
								if($lang_s != 'zh-tw')
								{
									$goods[$idx]['shop_price_mes']   = $goods_list_num['num'].'pieces in total';
		            			$goods[$idx]['shop_price_mes_price'] = price_format($shop_price_rate1);
								}else
								{
									$goods[$idx]['shop_price_mes']   = '滿'.$goods_list_num['num'].'件';
									if(isset($shop_price_rate1))
		            			$goods[$idx]['shop_price_mes_price'] = price_format($shop_price_rate1);
								}
		            			//$goods[$idx]['shop_price_mes']   = '滿'.$goods_list_num['num'].'件，立刻優惠至'.price_format($shop_price_rate).'件';
		            			
		            		}
		            		//$goods[$idx]['shop_price_mes']   = '滿'.$goods_list_num.'件，立刻優惠至'.price_format($shop_price_rate).'件';
		            	}
	            	}
	            	$p_type = '';
	            	
	            	if($pan_s>0)
	            	{
	            		$p_type = '';
	            	}else 
	            	{
	            		$p_type = get_promotion_info($row['goods_id']);
	            		
	            	}
	            	if(!empty($p_type)){
	            		if(isset($p_type[0]['act_type'])&&$p_type[0]['act_type']==0)
	            		{
	            			if(isset($p_type[1]))
	            			{
	            				$p_type[0] = $p_type[1];
	            			}
	            			 
	            		}
	            		if(isset($p_type[0]['act_type'])&&$p_type[0]['act_type']!=0)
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
	            				 
	            				if(isset($v['buy'])&&$v['buy']>0&&isset($v[$_SESSION['area_rate_id']])&&$v[$_SESSION['area_rate_id']]>0)
	            				{
	            					$zk_price = $v[$_SESSION['area_rate_id']]/$v['buy'];
	            	
	            	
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
								if($lang_s != 'zh-tw')
								{
									$goods[$idx]['promotion_type']['act_name'] = $p_type[0]['act_name_en']; //参加的活动
	            				
								}else
								{
									$goods[$idx]['promotion_type']['act_name'] = $p_type[0]['act_name']; //参加的活动
	            				
								}
								
	            				if(isset($zk_price)&&$zk_price>0)
	            				{
	            					$goods[$idx]['promotion_type']['act_price'] =price_format($zk_price);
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
            	$goods[$idx]['shop_price']   = price_format($row['shop_price']);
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

/**
 * 获得推荐商品（带缓存半小时切换版本）
 *
 * @access  public
 * @param   string      $type       推荐类型，可以是 best, new, hot, online_sale_z
 * @return  array
 */
function get_recommend_goods_sj($type = '', $cats = '', $number = 0, $lang_s = 'zh-tw', $skip_heavy = false)
{
    if (!in_array($type, array('best', 'new', 'hot', 'online_sale_z')))
    {
        return array();
    }
    
    global $db, $ecs;
    
    // 计算当前半小时周期
    $current_timestamp = time();
    $half_hour_period = floor($current_timestamp / 1800); // 1800秒 = 30分钟
    
    // 缓存维度：类型/语言/地区/等级/代理/排序/半小时分桶
    $area_rate_id = isset($_SESSION['area_rate_id']) ? intval($_SESSION['area_rate_id']) : 0;
    $user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;
    $user_rank = isset($_SESSION['user_rank']) ? intval($_SESSION['user_rank']) : 0;
    $order_type = isset($GLOBALS['_CFG']['recommend_order']) ? intval($GLOBALS['_CFG']['recommend_order']) : 0;

    // 获取代理标记，用于区分缓存维度
    $dl_pd = 0;
    if ($user_id > 0) {
        $sql_dl = "SELECT r.dl_pd FROM " . $GLOBALS['ecs']->table('user_rank') . " AS r, " . $GLOBALS['ecs']->table('users') . " AS u " .
            " WHERE u.user_rank = r.rank_id AND u.user_id = " . $user_id;
        $dl_pd = intval($db->getOne($sql_dl));
    }

    // 生成缓存键（实现所有用户级别的共享缓存）
    $cache_key = 'recommend_goods'
        . '_t' . $type
        . '_lg' . $lang_s
        . '_ar' . $area_rate_id
        . '_rk' . $user_rank
        . '_dl' . $dl_pd
        . '_ot' . $order_type
        . '_hp' . $half_hour_period;
    if (!empty($cats)) {
        $cache_key .= '_' . md5($cats);
    }
    if ($number > 0) {
        $cache_key .= '_num' . $number;
    }
    
    // 缓存文件路径（JSON）
    $cache_dir = ROOT_PATH . 'temp/static_caches/';
    if (!is_dir($cache_dir)) {
        @mkdir($cache_dir, 0777, true);
    }
    $cache_file = $cache_dir . $cache_key . '.json';
    
    // 尝试从缓存获取
    if (file_exists($cache_file)) {
        $data = file_get_contents($cache_file);
        if ($data) {
            $cached_result = json_decode($data, true);
            if (is_array($cached_result)) {
                return $cached_result;
            }
        }
    }
    
    $where = '';
    
    if(isset($_SESSION['area_rate_id']) && $_SESSION['area_rate_id'] > 0){
        $where .= " and g.area_shop_price like '%".intval($_SESSION['area_rate_id'])."%' "; //显示该地区价格
    }
    
    $time = gmtime();
    // $order_type 已在上方取值并写入缓存 key
    
    // 直接查询，不使用静态缓存
    $type2lib = array(
        'best' => 'recommend_best', 
        'new' => 'recommend_new', 
        'hot' => 'recommend_hot', 
        'online_sale_z' => 'recommend_online_sale_z'
    );
    
    // 获取当前推荐类型的商品ID
    if (!isset($type2lib[$type])) {
        return array();
    }
    
    $lib_name = $type2lib[$type];
    
    // 使用 $number 参数，如果为0则使用默认数量
    if(empty($number)){
        $num = get_library_number($lib_name);
    } else {
        $num = intval($number);
    }
    
    // 原逻辑中的特殊处理
    if($type == 'new' && $num == 3) {
        $num = 8;
    }
    if($type == 'hot' && $num == 3) {
        $num = 8;
    }
    
    if($lib_name == 'recommend_online_sale_z') {
        $num = 12;
    }
    
    // 查询当前类型的商品
    $sql = 'SELECT g.goods_id, g.dl_goods, g.goods_name,g.goods_name_en,g.keywords,g.keywords_en,g.online_sale_z, g.goods_name_style, g.market_price, g.shop_price AS org_price, g.promote_price, ' .
           "IFNULL(mp.user_price, g.shop_price * '" . (isset($_SESSION['discount']) ? floatval($_SESSION['discount']) : 1) . "') AS shop_price, " .
           "promote_start_date, promote_end_date, g.goods_brief,g.goods_brief_en, g.goods_thumb, g.goods_img, b.brand_name ";
    
    // 根据半小时周期和排序类型添加不同的随机种子
    if ($order_type == 1) {
        $sql .= ", RAND(" . $half_hour_period . ") AS rnd ";
    }
    
    $sql .= ' FROM ' . $GLOBALS['ecs']->table('goods') . ' AS g ' .
           ' LEFT JOIN ' . $GLOBALS['ecs']->table('brand') . ' AS b ON b.brand_id = g.brand_id ' .
           "LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp " .
           "ON mp.goods_id = g.goods_id AND mp.user_rank = '" . (isset($_SESSION['user_rank']) ? intval($_SESSION['user_rank']) : 0) . "' " .
           ' WHERE g.is_on_sale = 1 AND g.is_alone_sale = 1 AND g.is_delete = 0 ' . $where;
    
    // 添加类型条件
    switch($type) {
        case 'best':
            $sql .= " AND g.is_best = 1";
            break;
        case 'new':
            $sql .= " AND g.is_new = 1";
            break;
        case 'hot':
            $sql .= " AND g.is_hot = 1";
            break;
        case 'online_sale_z':
            $sql .= " AND g.online_sale_z = 1";
            break;
    }
    
    // 根据半小时周期添加不同的排序
    if ($order_type == 0) {
        // 固定排序
        if ($half_hour_period % 2 == 0) {
            $sql .= " ORDER BY g.goods_id ASC, g.sort_order ASC, g.last_update DESC";
        } else {
            $sql .= " ORDER BY g.goods_id DESC, g.sort_order DESC, g.last_update ASC";
        }
    } else {
        $sql .= " ORDER BY rnd ";
    }
    
    // 应用数量限制
    if (!empty($cats)) {
        $sql .= ' ' . $cats;
    } else {
        $sql .= " LIMIT " . intval($num);
    }
    
    $result = $db->getAll($sql);

    // 预取：VIP折扣（循环外一次）
    $vip_discount = 0;
    $sql_vip_discount = "SELECT discount FROM " . $GLOBALS['ecs']->table('user_rank') . " WHERE rank_id = 1";
    $vip_discount = $db->getOne($sql_vip_discount);
    if ($vip_discount === false || $vip_discount === null || $vip_discount === '') {
        $vip_discount = 0;
    } else {
        $vip_discount = floatval($vip_discount);
    }

    // 预取：VIP价（price_area.user_price）按 goods_id 批量取，避免循环内 N+1
    $vip_price_map = array();
    $goods_ids = array();
    foreach ($result as $row) {
        if (!empty($row['goods_id'])) $goods_ids[] = intval($row['goods_id']);
    }
    $goods_ids = array_values(array_unique(array_filter($goods_ids)));
    if (!empty($goods_ids)) {
        $sql_vip = "SELECT goods_id, price FROM " . $GLOBALS['ecs']->table('price_area') .
            " WHERE areaid = 0 AND price_type = 'user_price' AND hd_id = 1" .
            " AND areaid_rate = " . (isset($_SESSION['area_rate_id']) ? intval($_SESSION['area_rate_id']) : 0) .
            " AND goods_id " . db_create_in($goods_ids);
        $rows_vip = $db->getAll($sql_vip);
        foreach ($rows_vip as $r) {
            $vip_price_map[intval($r['goods_id'])] = $r['price'];
        }
    }
    
    $goods = array();
    foreach ($result AS $idx => $row)
    {
        $item = array();
        
        $dl_goods = isset($row['dl_goods']) ? $row['dl_goods'] : 0;

        $vip_mes = isset($vip_price_map[intval($row['goods_id'])]) ? $vip_price_map[intval($row['goods_id'])] : null;
        if($vip_mes === -1) {
            // 不处理
        } elseif ($vip_mes !== null && $vip_mes !== '') {
            $item['vip_price'] = price_format($vip_mes);
        }
        
        if ($row['promote_price'] > 0)
        {
            $promote_price = bargain_price($row['promote_price'], $row['promote_start_date'], $row['promote_end_date']);
            if($promote_price > 0)
            {
                $vip_mes = ceil($promote_price * $vip_discount / 100);
                $item['vip_price'] = price_format($vip_mes);
                
                if(isset($_SESSION['area_rate_id']) && $_SESSION['area_rate_id'] > 0)
                {
                    if($dl_pd == 1 && $dl_goods == 1)
                    {
                        $promote_price_rate = get_price_area($row['goods_id'],0,'promote_price',0,0,4);
                        $item['promote_price'] = $promote_price_rate > 0 ? 'HKD $ '.$promote_price_rate : '';
                    } else {
                        $promote_price_rate = get_price_area($row['goods_id'],0,'promote_price',0,0,$_SESSION['area_rate_id']);
                        $item['promote_price'] = $promote_price_rate > 0 ? price_format($promote_price_rate) : '';
                    }
                } else {
                    $item['promote_price'] = $promote_price > 0 ? price_format($promote_price) : '';
                }
            }
        }
        else
        {
            $item['promote_price'] = '';
        }
        
        $item['market_price'] = price_format(get_price_area($row['goods_id'],0,'market_price',0,0,$_SESSION['area_rate_id']));
        
        $p_price = get_goods_price_small($row['goods_id']);
       
        if($dl_pd == 1 && $dl_goods == 1)
        {
            $item['rate_price_format'] = 'HKD $ ';
        } else {
            $item['rate_price_format'] = (isset($_SESSION['area_rate_code']) ? $_SESSION['area_rate_code'] : '') . "  $ ";
        }
        
        if(empty($p_price) || $p_price == 0){
            $item['min_price'] = price_format(get_price_area($row['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']));
        } else {
            $item['min_price'] = price_format($p_price);
        }
        
        $item['online_sale_z'] = $row['online_sale_z'];
        $item['id'] = $row['goods_id'];
        $item['name'] = $row['goods_name'];
        $item['brief'] = $row['goods_brief'];
        $item['brand_name'] = $row['brand_name'];
        $item['goods_style_name'] = add_style($row['goods_name'], $row['goods_name_style']);
        $item['short_name'] = $GLOBALS['_CFG']['goods_name_length'] > 0 ?
                                   sub_str($row['goods_name'], $GLOBALS['_CFG']['goods_name_length']) : $row['goods_name'];
        
        if(isset($row['goods_brief_en']) && $row['goods_brief_en'] != '' && $lang_s != 'zh-tw')
        {
            $item['brief'] = $row['goods_brief_en'];
        }
        
        if(isset($row['keywords_en']) && $row['keywords_en'] != '' && $lang_s != 'zh-tw')
        {
            $item['keywords'] = $row['keywords_en'];
        } else {
            $item['keywords'] = $row['keywords'];
        }
        
        if(isset($row['goods_name_en']) && $row['goods_name_en'] != '' && $lang_s != 'zh-tw')
        {
            $item['name'] = $row['goods_name_en'];
            $item['short_style_name'] = $row['goods_name_en'];
        } else {
            $item['short_style_name'] = add_style($item['short_name'], $row['goods_name_style']);
            $item['name_en'] = $row['goods_name'];
        }
        
        if(isset($_SESSION['area_rate_id']) && $_SESSION['area_rate_id'] > 0)
        {
            if($dl_pd == 1 && $dl_goods == 1)
            {
                $shop_price_rate = get_price_area($row['goods_id'],0,'shop_price',0,0,4);
            } else {
                $shop_price_rate = get_price_area($row['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']);
            }
            
            if($vip_mes == -1)
            {
                $vip_mes = ceil($shop_price_rate * $vip_discount / 100);
                $item['vip_price'] = price_format($vip_mes);
            }
            
            $item['shop_price'] = price_format($shop_price_rate);
            $time = gmtime();
            
            if($row['volume_start_date'] <= $time && $row['volume_end_date'] >= $time)
            {
                $pan_s = 1;
            } else {
                $pan_s = 0; 
            }
            
            if($pan_s)
            {
                if($dl_pd == 1 && $dl_goods == 1)
                {
                    $sql = "SELECT price,num FROM ".$GLOBALS['ecs']->table('price_area')." WHERE (price_type='volume_price' or price_type='sn_volume_price') and goods_id=" . intval($row['goods_id']) . " and areaid=0 and areaid_rate=4 order by price ";
                } else {
                    $sql = "SELECT price,num FROM ".$GLOBALS['ecs']->table('price_area')." WHERE (price_type='volume_price' or price_type='sn_volume_price') and goods_id=" . intval($row['goods_id']) . " and areaid=0 and areaid_rate=" . intval($_SESSION['area_rate_id']) . " order by price ";
                }
                
                $goods_list_num = $db->getRow($sql);
                
                if ($shop_price_rate > $goods_list_num['price'] && $goods_list_num['price'] != 0 && $pan_s > 0) {
                    $shop_price_rate1 = $goods_list_num['price'];
                }
                
                if($dl_pd == 1 && $dl_goods == 1)
                {
                    $item['shop_price'] = 'HKD $ '.$shop_price_rate;
                    if($pan_s > 0)
                    {
                        if($lang_s != 'zh-tw')
                        {
                            $item['shop_price_mes'] = $goods_list_num['num'].'pieces in total';
                            $item['shop_price_mes_price'] = 'HKD $'.$shop_price_rate1;
                        } else {
                            $item['shop_price_mes'] = '滿'.$goods_list_num['num'].'件';
                            $item['shop_price_mes_price'] = 'HKD $'.$shop_price_rate1;
                        }
                    }
                } else {
                    $item['shop_price'] = price_format($shop_price_rate);
                    if($pan_s > 0)
                    {
                        if($lang_s != 'zh-tw')
                        {
                            $item['shop_price_mes'] = $goods_list_num['num'].'pieces in total';
                            $item['shop_price_mes_price'] = price_format($shop_price_rate1);
                        } else {
                            $item['shop_price_mes'] = '滿'.$goods_list_num['num'].'件';
                            if(isset($shop_price_rate1))
                                $item['shop_price_mes_price'] = price_format($shop_price_rate1);
                        }
                    }
                }
            }
            
            $p_type = '';
            if($pan_s > 0)
            {
                $p_type = '';
            } else {
                $p_type = get_promotion_info($row['goods_id']);
            }
            
            if(!empty($p_type)){
                if(isset($p_type[0]['act_type']) && $p_type[0]['act_type'] == 0)
                {
                    if(isset($p_type[1]))
                    {
                        $p_type[0] = $p_type[1];
                    }
                }
                
                if(isset($p_type[0]['act_type']) && $p_type[0]['act_type'] != 0)
                {
                    $xlh = unserialize($p_type[0]['buy']);
                    $xlh_key = count($xlh);
                    
                    foreach ($xlh as $key => $v)
                    {
                        if($p_type[0]['act_type'] == 4)
                        {
                            $zk_price = $shop_price_rate * $v / 10;
                        }
                        if($p_type[0]['act_type'] == 2)
                        {
                            $zk_price = $shop_price_rate * $v / 100;
                        }
                        
                        if(isset($v['buy']) && $v['buy'] > 0 && isset($v[$_SESSION['area_rate_id']]) && $v[$_SESSION['area_rate_id']] > 0)
                        {
                            $zk_price = $v[$_SESSION['area_rate_id']] / $v['buy'];
                        }
                        
                        if($p_type[0]['act_type'] == 3)
                        {
                            $zk_price = ($shop_price_rate * ($key - $v)) / $key;
                        }
                    }
                    
                    if($dl_pd == 1 && $dl_goods == 1)
                    {
                        if($zk_price > 0)
                        {
                            $item['promotion_type']['act_price'] = 'HKD $ '.$zk_price;
                        }
                    } else {
                        if($lang_s != 'zh-tw')
                        {
                            $item['promotion_type']['act_name'] = $p_type[0]['act_name_en'];
                        } else {
                            $item['promotion_type']['act_name'] = $p_type[0]['act_name'];
                        }
                        
                        if(isset($zk_price) && $zk_price > 0)
                        {
                            $item['promotion_type']['act_price'] = price_format($zk_price);
                        }
                    }
                } else {
                    $item['promotion_type'] = $p_type[0];
                }
            } else {
                $item['promotion_type'] = '';
            }
        } else {
            $item['shop_price'] = price_format($row['shop_price']);
        }
        
        $item['thumb'] = get_image_path($row['goods_id'], $row['goods_thumb'], true);
        $item['url'] = build_uri('goods', array('gid' => $row['goods_id']), $row['goods_name']);
        
        $goods[] = $item;
    }
    
    // 存入缓存
    if (!empty($goods)) {
        $cache_data = json_encode($goods);
        if (!is_dir(dirname($cache_file))) {
            mkdir(dirname($cache_file), 0777, true);
        }
        @file_put_contents($cache_file, $cache_data);
    }
    
    return $goods;
}
/**
 * 获得推荐商品
 *
 * @access  public
 * @param   string      $type       推荐类型，可以是 best, new, hot
 * @return  array
 */
function get_recommend_goods_app($type = '', $cats = '',$app_rate_id = 0,$app_user_rank = 0,$app_discount = 1)
{
	if (!in_array($type, array('best', 'new', 'hot')))
	{
		return array();
	}
	
	if($app_rate_id !=0)//给APP调用区分地区
	{
		$where .= " and g.area_shop_price like '%".$app_rate_id."%' "; //显示该地区价格
	}
	//取不同推荐对应的商品
	static $type_goods = array();
	if (empty($type_goods[$type]))
	{
		//初始化数据
		$type_goods['best'] = array();
		$type_goods['new'] = array();
		$type_goods['hot'] = array();
		$data = false;
		if ($data === false)
		{
			$sql = 'SELECT g.goods_id, g.is_best, g.is_new, g.is_hot, g.is_promote, b.brand_name,g.sort_order ' .
					' FROM ' . $GLOBALS['ecs']->table('goods') . ' AS g ' .
					' LEFT JOIN ' . $GLOBALS['ecs']->table('brand') . ' AS b ON b.brand_id = g.brand_id ' .
					' WHERE g.is_on_sale = 1 AND g.is_alone_sale = 1 AND g.is_delete = 0 AND (g.is_best = 1 OR g.is_new =1 OR g.is_hot = 1)'.$where.
					' ORDER BY g.sort_order, g.last_update DESC';
			
			$goods_res = $GLOBALS['db']->getAll($sql);
			
			//定义推荐,最新，热门，促销商品
			$goods_data['best'] = array();
			$goods_data['new'] = array();
			$goods_data['hot'] = array();
			$goods_data['brand'] = array();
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
					if ($data['brand_name'] != '')
					{
						$goods_data['brand'][$data['goods_id']] = $data['brand_name'];
					}
				}
			}
			//write_static_cache('recommend_goods', $goods_data);
		}
		else
		{
			$goods_data = $data;
		}
		
		$time = gmtime();
		$order_type = $GLOBALS['_CFG']['recommend_order'];
		
		//按推荐数量及排序取每一项推荐显示的商品 order_type可以根据后台设定进行各种条件显示
		static $type_array = array();
		$type2lib = array('best'=>'recommend_best', 'new'=>'recommend_new', 'hot'=>'recommend_hot');
		if (empty($type_array))
		{
			foreach($type2lib as $key => $data)
			{
				if (!empty($goods_data[$key]))
				{
					
					$num = get_library_number($data,'index');
					$num = 8 ; //默认8个
					$data_count = count($goods_data[$key]);
					$num = $data_count > $num  ? $num : $data_count;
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
		$sql = 'SELECT g.goods_id, g.goods_name, g.goods_name_style, g.market_price, g.shop_price AS org_price, g.promote_price, ' .
				"IFNULL(mp.user_price, g.shop_price * '$app_discount') AS shop_price, ".
				"promote_start_date, promote_end_date, g.goods_brief, g.goods_thumb, g.goods_img, RAND() AS rnd " .
				'FROM ' . $GLOBALS['ecs']->table('goods') . ' AS g ' .
				"LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
				"ON mp.goods_id = g.goods_id  AND  mp.user_rank = '$app_user_rank' ";
		$type_merge = array_merge($type_array['new'], $type_array['best'], $type_array['hot']);
		$type_merge = array_unique($type_merge);
		$sql .= ' WHERE g.goods_id ' . db_create_in($type_merge);
	
		if($app_rate_id !=0)//给APP调用区分地区
		{
			$where .= " and g.area_shop_price like '%".$app_rate_id."%' "; //显示该地区价格
		}
		
		$sql .= ' ORDER BY g.sort_order, g.last_update DESC';
		
		
		$result = $GLOBALS['db']->getAll($sql);
		foreach ($result AS $idx => $row)
		{
			if ($row['promote_price'] > 0)
			{
				$promote_price = bargain_price($row['promote_price'], $row['promote_start_date'], $row['promote_end_date']);
				if($promote_price > 0)
				{
					//$app_rate_id
					 
					if($app_rate_id > 0)
					{



						$promote_price_rate = get_price_area($row['goods_id'],0,'promote_price',0,0,$app_rate_id);//取地区促销价格

						$goods[$idx]['promote_price'] = $promote_price_rate > 0 ? price_format_app($promote_price_rate,$app_rate_id) : '';
					}else
					{
						$goods[$idx]['promote_price'] = $promote_price > 0 ? price_format_app($promote_price,$app_rate_id) : '';
					}
				}
			}
			else
			{
				$goods[$idx]['promote_price'] = '';
			}

			$goods[$idx]['id']           = $row['goods_id'];
			$goods[$idx]['name']         = $row['goods_name'];
			$goods[$idx]['brief']        = $row['goods_brief'];
			$goods[$idx]['brand_name']   = isset($goods_data['brand'][$row['goods_id']]) ? $goods_data['brand'][$row['goods_id']] : '';
			$goods[$idx]['goods_style_name']   = add_style($row['goods_name'],$row['goods_name_style']);

			$goods[$idx]['short_name']   = $GLOBALS['_CFG']['goods_name_length'] > 0 ?
			sub_str($row['goods_name'], $GLOBALS['_CFG']['goods_name_length']) : $row['goods_name'];
			$goods[$idx]['short_style_name']   = add_style($goods[$idx]['short_name'],$row['goods_name_style']);
			$row['market_price'] = get_price_area($row['goods_id'],0,'market_price',0,0,$app_rate_id);
			$goods[$idx]['market_price'] = price_format_app($row['market_price'],$app_rate_id);
			if($app_rate_id > 0)
			{
				$sql = "SELECT price FROM ".$GLOBALS['ecs']->table('price_area')."  WHERE  (price_type='volume_price' or price_type='sn_volume_price') and goods_id=".$row['goods_id']." and areaid=0 and areaid_rate=".$app_rate_id." order by price " ;

				$goods_list_num = $GLOBALS['db']->getOne($sql);
				$shop_price_rate = get_price_area($row['goods_id'],0,'shop_price',0,0,$app_rate_id);//取地区促销价格
				if ($shop_price_rate>$goods_list_num&&$goods_list_num!=0) {
					$shop_price_rate = $goods_list_num;
				}
				$goods[$idx]['shop_price']   = price_format_app($shop_price_rate,$app_rate_id);
			}else
			{
				$goods[$idx]['shop_price']   = price_format_app($row['shop_price'],$app_rate_id);
			}
			$goods[$idx]['thumb']        = get_image_path_app($row['goods_id'], $row['goods_thumb'], true);
			$goods[$idx]['goods_img']    = get_image_path_app($row['goods_id'], $row['goods_img']);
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
		}
	}

	// 仅游客写入缓存，避免把用户态（VIP/代理/会员价等）结果写入共享缓存
	if (isset($enable_cache) && $enable_cache)
	{
		@file_put_contents($cache_file, json_encode($type_goods[$type], JSON_UNESCAPED_UNICODE));
	}

	return $type_goods[$type];
}
/**
 * 获得促销商品
 *
 * @access  public
 * @return  array
 */
function get_promote_goods($cats = '')
{
    $time = gmtime();
    $order_type = $GLOBALS['_CFG']['recommend_order'];
    $where='';
    if($_SESSION['area_rate_id']>0){
    	$where .= " and g.area_shop_price like '%".$_SESSION['area_rate_id']."%' "; //显示该地区价格
    }
    /* 取得促销lbi的数量限制 */
    $num = get_library_number("recommend_promotion");
    $sql = 'SELECT g.goods_id, g.goods_name, g.goods_name_style, g.market_price, g.shop_price AS org_price, g.promote_price, ' .
                "IFNULL(mp.user_price, g.shop_price * ".$_SESSION['discount'].") AS shop_price, ".
                "promote_start_date, promote_end_date, g.goods_brief, g.goods_thumb, goods_img, b.brand_name, " .
                "g.is_best, g.is_new, g.is_hot, g.is_promote, RAND() AS rnd " .
            'FROM ' . $GLOBALS['ecs']->table('goods') . ' AS g ' .
            'LEFT JOIN ' . $GLOBALS['ecs']->table('brand') . ' AS b ON b.brand_id = g.brand_id ' .
            "LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
                "ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' ".
            'WHERE g.is_on_sale = 1 AND g.is_alone_sale = 1 AND g.is_delete = 0 ' .$where.
            " AND g.is_promote = 1 AND promote_start_date <= '$time' AND promote_end_date >= '$time' ";
    $sql .= $order_type == 0 ? ' ORDER BY g.sort_order, g.last_update DESC' : ' ORDER BY rnd';
    $sql .= " LIMIT $num ";
    $result = $GLOBALS['db']->getAll($sql);

    $goods = array();
    foreach ($result AS $idx => $row)
    {
        if ($row['promote_price'] > 0)
        {
            $promote_price = bargain_price($row['promote_price'], $row['promote_start_date'], $row['promote_end_date']);
            if($promote_price == 0)
            {
            	continue;
            }
            if($promote_price)
            {
            	$promote_price = get_price_area($row['goods_id'],0,'promote_price',0,0,$_SESSION['area_rate_id']);//取地区促销价格
            }
            $goods[$idx]['promote_price'] = $promote_price > 0 ? price_format($promote_price) : '';
        }
        else
        {
            $goods[$idx]['promote_price'] = '';
        }
        
        if ($time >= $row['promote_start_date'] && $time <= $row['promote_end_date'])
        {
        	$goods[$idx]['gmt_end_time']  = local_date($GLOBALS['_CFG']['date_format'], $row['promote_end_date'] );
        	$goods[$idx]['gmt_start_time']  = local_date($GLOBALS['_CFG']['date_format'],$row['promote_start_date']);
        }
        else
        {
        	$goods[$idx]['gmt_end_time'] = 0;
        }
        $goods[$idx]['id']           = $row['goods_id'];
        $goods[$idx]['name']         = $row['goods_name'];
        $goods[$idx]['brief']        = $row['goods_brief'];
        $goods[$idx]['brand_name']   = $row['brand_name'];
        $goods[$idx]['goods_style_name']   = add_style($row['goods_name'],$row['goods_name_style']);
        $goods[$idx]['short_name']   = $GLOBALS['_CFG']['goods_name_length'] > 0 ? sub_str($row['goods_name'], $GLOBALS['_CFG']['goods_name_length']) : $row['goods_name'];
        $goods[$idx]['short_style_name']   = add_style($goods[$idx]['short_name'],$row['goods_name_style']);
        $row['market_price'] = get_price_area($row['goods_id'],0,'market_price',0,0,$_SESSION['area_rate_id']);      
        $row['shop_price'] = get_price_area($row['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']);      	
        $goods[$idx]['market_price'] = price_format($row['market_price']);
        $goods[$idx]['shop_price']   = price_format($row['shop_price']);
        $goods[$idx]['thumb']        = get_image_path($row['goods_id'], $row['goods_thumb'], true);
        $goods[$idx]['goods_img']    = get_image_path($row['goods_id'], $row['goods_img']);
        $goods[$idx]['url']          = build_uri('goods', array('gid' => $row['goods_id']), $row['goods_name']);
    }

    return $goods;
}
/**
 * 获得促销商品
 *
 * @access  public
 * @return  array
 */
function get_promote_goods1($cats = '',$lang_s = 'zh-tw')
{
	$time = gmtime();
	$order_type = $GLOBALS['_CFG']['recommend_order'];
    $where = '';
	if($_SESSION['area_rate_id']>0){
		$where .= " and g.area_shop_price like '%".$_SESSION['area_rate_id']."%' "; //显示该地区价格
	}
	/* 取得促销lbi的数量限制 */
	$num = get_library_number("recommend_promotion");
	$sql = 'SELECT g.goods_id, g.goods_name,g.goods_name_en,g.online_sale_z, g.goods_name_style, g.market_price, g.shop_price AS org_price, g.promote_price, ' .
			"IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS shop_price, ".
			"promote_start_date, promote_end_date, g.goods_brief,g.goods_brief_en, g.goods_thumb, goods_img, b.brand_name, " .
			"g.is_best, g.is_new, g.is_hot, g.is_promote, RAND() AS rnd " .
			'FROM ' . $GLOBALS['ecs']->table('goods') . ' AS g ' .
			'LEFT JOIN ' . $GLOBALS['ecs']->table('brand') . ' AS b ON b.brand_id = g.brand_id ' .
			"LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
			"ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' ".
			'WHERE g.is_on_sale = 1 AND g.is_alone_sale = 1 AND g.is_delete = 0 ' .$where.
			" AND g.is_promote = 1 AND promote_start_date <= '$time' AND promote_end_date >= '$time' ";
	$sql .= $order_type == 0 ? ' ORDER BY g.sort_order, g.last_update DESC' : ' ORDER BY rnd ';
	//$sql .= " LIMIT $num ";
    if(!empty($cats)){
        $sql .= $cats;
    }
  
	$result = $GLOBALS['db']->getAll($sql);

	$goods = array();
	foreach ($result AS $idx => $row)
	{
		$dl_pd = 0;
		if($_SESSION['user_id'])
		{
			$sql = "SELECT r.dl_pd FROM  ".$GLOBALS['ecs']->table('user_rank')." AS r , ".$GLOBALS['ecs']->table('users')." as u WHERE u.user_rank=r.rank_id and u.user_id=".$_SESSION['user_id'];
			$dl_pd = $GLOBALS['db']->getOne($sql);
		}
		$dl_goods = 0;
		$sql = " SELECT dl_goods FROM ".$GLOBALS['ecs']->table('goods')." WHERE goods_id=".$row['goods_id'];
		$dl_goods = $GLOBALS['db']->getOne($sql);
		
		if ($row['promote_price'] > 0)
		{
			 
			$promote_price = bargain_price($row['promote_price'], $row['promote_start_date'], $row['promote_end_date']);
			if($promote_price == 0)
			{
				continue;
			}
			if($promote_price)
			{
				if($dl_pd==1&&$dl_goods==1)
				{
					$promote_price = get_price_area($row['goods_id'],0,'promote_price',0,0,4);//代理登陆代理商品，取香港价格
				}else 
				{
					$promote_price = get_price_area($row['goods_id'],0,'promote_price',0,0,$_SESSION['area_rate_id']);//取地区促销价格
				}
				
			}
			if($dl_pd==1&&$dl_goods==1)
			{
				$goods[$idx]['promote_price'] = $promote_price > 0 ? 'HKD $ '.$promote_price : '';
				$goods[$idx]['promote_price1'] = $promote_price > 0 ? $promote_price : '';
			}else 
			{
				$goods[$idx]['promote_price'] = $promote_price > 0 ? price_format($promote_price) : '';
				$goods[$idx]['promote_price1'] = $promote_price > 0 ? $promote_price : '';
			}
			
		}
		else
		{
			$goods[$idx]['promote_price'] = '';
		}

		if ($time >= $row['promote_start_date'] && $time <= $row['promote_end_date'])
		{
			$goods[$idx]['gmt_end_time']  = local_date($GLOBALS['_CFG']['date_format'], $row['promote_end_date'] );
			$goods[$idx]['gmt_start_time']  = local_date($GLOBALS['_CFG']['date_format'],$row['promote_start_date']);
		}
		else
		{
			$goods[$idx]['gmt_end_time'] = 0;
		}
		
		//=======================
		
		$goods[$idx]['user_rank'] = get_user_rank_prices($row['goods_id'], $row['shop_price'],$row['promote_price']);
		$gallery_list = get_goods_gallery($row['goods_id']); // 商品相册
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
		$goods[$idx]['pictures']         = $gallery_list_one; // 商品相册
		$goods[$idx]['pictures_t']         = $gallery_list_tow; // 商品相册
		$properties = get_goods_properties($row['goods_id']);  // 获得商品的规格和属性
		
		$goods[$idx]['properties']       = $properties['pro']; // 商品属性
		$goods[$idx]['specification']    = $properties['spe']; // 商品规格
		
		if($row['promote_price']=="")
		{
			//var_dump($v['promote_price']);
		
		}else
		{
			/*$goods_lists[$k] = $goods_list[$k];*/
		}
		//======
		if($lang_s != 'zh-tw')
		{
			if(isset($row['goods_name_en']))
			{
				$row['goods_name'] = $row['goods_name_en'];
			}
			if(isset($row['goods_brief_en']))
			{
				$row['goods_brief'] = $row['goods_brief_en'];
			}
		}
		
		$goods[$idx]['promote_end_date']           = local_date($GLOBALS['_CFG']['date_format'],$row['promote_end_date']);
		$goods[$idx]['online_sale_z']           = $row['online_sale_z'];
		$goods[$idx]['id']           = $row['goods_id'];
		$goods[$idx]['name']         = $row['goods_name'];
		$goods[$idx]['goods_brief']         = $row['goods_brief'];
		$goods[$idx]['brief']        = $row['goods_brief'];
		$goods[$idx]['brand_name']   = $row['brand_name'];
		$goods[$idx]['goods_style_name']   = add_style($row['goods_name'],$row['goods_name_style']);
		$goods[$idx]['short_name']   = $GLOBALS['_CFG']['goods_name_length'] > 0 ? sub_str($row['goods_name'], $GLOBALS['_CFG']['goods_name_length']) : $row['goods_name'];
		$goods[$idx]['short_style_name']   = add_style($goods[$idx]['short_name'],$row['goods_name_style']);
		if($dl_pd==1&&$dl_goods==1)
		{
			$row['market_price'] = get_price_area($row['goods_id'],0,'market_price',0,0,4);//代理登陆代理商品取香港价格
			$row['shop_price'] = get_price_area($row['goods_id'],0,'shop_price',0,0,4);
			$goods[$idx]['market_price'] = 'HKD $ '.$row['market_price'];
			$goods[$idx]['shop_price']   = 'HKD $ '.$row['shop_price'];
			$goods[$idx]['shop_price_y']   = $row['shop_price'];
		}else
		{
			$row['market_price'] = get_price_area($row['goods_id'],0,'market_price',0,0,$_SESSION['area_rate_id']);
			$row['shop_price'] = get_price_area($row['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']);
			$goods[$idx]['market_price'] = price_format($row['market_price']);
			$goods[$idx]['shop_price']   = price_format($row['shop_price']);
			$goods[$idx]['shop_price_y']   = $row['shop_price'];
		}
		
		$goods[$idx]['thumb']        = get_image_path($row['goods_id'], $row['goods_thumb'], true);
		$goods[$idx]['goods_img']    = get_image_path($row['goods_id'], $row['goods_img']);
		$goods[$idx]['url']          = build_uri('goods', array('gid' => $row['goods_id']), $row['goods_name']);
	}

	return $goods;
}

/**
 * 获得禮包組合商品（带缓存版本）
 */
function get_package_goods_new_hc($area_rate_id = 4, $lang_s = 'zh-tw')
{
    global $db, $ecs;
    
    // 1. 缓存基础参数
    $current_timestamp = time();
    $half_hour_period = floor($current_timestamp / 1800);
    $user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;
    $user_rank = isset($_SESSION['user_rank']) ? intval($_SESSION['user_rank']) : 0;
    $discount = isset($_SESSION['discount']) ? $_SESSION['discount'] : 1;

    // 获取代理标记
    $dl_pd = 0;
    if ($user_id > 0) {
        $sql_dl = "SELECT r.dl_pd FROM " . $ecs->table('user_rank') . " AS r, " . $ecs->table('users') . " AS u " .
                  " WHERE u.user_rank = r.rank_id AND u.user_id = " . $user_id;
        $dl_pd = intval($db->getOne($sql_dl));
    }

    $cache_key = 'package_goods_ar' . $area_rate_id . '_lg' . $lang_s . '_rk' . $user_rank . '_dl' . $dl_pd . '_hp' . $half_hour_period;
    $cache_dir = ROOT_PATH . 'temp/static_caches/';
    $cache_file = $cache_dir . $cache_key . '.json';
    
    if (file_exists($cache_file)) {
        $data = file_get_contents($cache_file);
        if ($data) {
            $cached_result = json_decode($data, true);
            if (is_array($cached_result)) return $cached_result;
        }
    }
    
    $now = gmtime();
    $sql = "SELECT * FROM " . $GLOBALS['ecs']->table('goods_activity'). " WHERE `start_time` <= '$now' AND `end_time` >= '$now' AND `act_type` = '4' AND areaid LIKE '%" . intval($area_rate_id) . "%' ORDER BY `end_time`";
    $result = $db->getAll($sql);
    if (empty($result)) return array();

    $goods = array();
    foreach ($result AS $idx => $row)
    {
        $item = array();
        if ($lang_s == 'zh-en') {
            $item['name'] = !empty($row['act_name_en']) ? $row['act_name_en'] : $row['act_name'];
            $item['item_names'] = !empty($row['keywords_en']) ? $row['keywords_en'] : $row['keywords'];
            $item['keywords'] = !empty($row['keywords_en']) ? $row['keywords_en'] : $row['keywords'];
        } else {
            $item['name'] = $row['act_name'];
            $item['item_names'] = $row['keywords'];
            $item['keywords'] = $row['keywords'];
        }
        
        $item['url'] = './package.php';
        
        $sql_pkg_price = "SELECT price FROM " . $GLOBALS['ecs']->table('price_area') . " WHERE price_type = 'package_price' AND hd_id = " . $row['act_id'] . " AND areaid_rate = " . intval($area_rate_id) . " AND areaid = 0";
        $pkg_price_val = $db->getOne($sql_pkg_price);
        $item['package_price'] = price_format($pkg_price_val);
        
        if (!empty($row['cat_logo'])) {
            $item['goods_thumb'] = '/data/catlogo/' . $row['cat_logo'];
        } else {
            $item['goods_thumb'] = '';
        }
        
        $item['start_time'] = local_date('Y-m-d H:i', $row['start_time']);
        $item['end_time'] = local_date('Y-m-d H:i', $row['end_time']);
        
        $sql_pg = "SELECT pg.package_id, pg.product_id, pg.goods_id, pg.goods_number, pg.admin_id, " .
                  " g.goods_sn, g.goods_name, g.market_price, g.shop_price, g.goods_thumb, g.dl_goods, " .
                  " IFNULL(mp.user_price, g.shop_price * " . floatval($discount) . ") AS rank_price " .
                  " FROM " . $GLOBALS['ecs']->table('package_goods') . " AS pg " .
                  " LEFT JOIN " . $GLOBALS['ecs']->table('goods') . " AS g ON g.goods_id = pg.goods_id " .
                  " LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ON mp.goods_id = g.goods_id AND mp.user_rank = " . intval($user_rank) . 
                  " WHERE pg.package_id = " . $row['act_id'] . " ORDER BY pg.goods_id";
        
        $goods_res = $db->getAll($sql_pg);
        $subtotal = 0;
        
        foreach($goods_res as $key => $val)
        {
            $gid = intval($val['goods_id']);
            if (empty($item['goods_thumb'])) {
                $item['goods_thumb'] = get_image_path($gid, $val['goods_thumb'], true);
            }
            $goods_res[$key]['goods_thumb'] = get_image_path($gid, $val['goods_thumb'], true);
            
            $cur_target_rate = ($dl_pd == 1 && $val['dl_goods'] == 1) ? 4 : $area_rate_id;
            
            $market_price_rate = get_price_area($gid, 0, 'market_price', 0, 0, $cur_target_rate);
            $shop_price_rate = get_price_area($gid, 0, 'shop_price', 0, 0, $cur_target_rate);
            
            $goods_res[$key]['market_price'] = price_format($market_price_rate);
            $goods_res[$key]['shop_price'] = price_format($shop_price_rate);
            $goods_res[$key]['rank_price'] = price_format($shop_price_rate);
            
            $properties = get_goods_properties_two($gid);
            if ($val['product_id'] > 0) {
                $sql_prod = "SELECT goods_attr FROM " . $ecs->table('products') . " WHERE product_id = " . intval($val['product_id']);
                $goods_attr = $db->getOne($sql_prod);
                if (!empty($goods_attr)) {
                    $goods_res[$key]['g_pa'] = 1;
                    $attr_ids = explode('|', $goods_attr);
                    foreach ($properties['spe'] as $k => $v) {
                        $goods_attr_list = array();
                        foreach ($attr_ids as $gv) {
                            $found = false;
                            foreach ($v['values'] as $vk => $vv) {
                                if ($gv == $vv['id']) {
                                    $goods_attr_list = $vv;
                                    $found = true;
                                    break;
                                }
                            }
                            if ($found) break;
                        }
                        $properties['spe'][$k]['values'] = array($goods_attr_list);
                    }
                }
            }
            $goods_res[$key]['goods_pro'] = $properties['pro'];
            $goods_res[$key]['goods_spe'] = $properties['spe'];
            $goods_res[$key]['goods_imgs_list'] = array_slice(get_goods_gallery($gid), 0, 12);
            
            $subtotal += $shop_price_rate * $val['goods_number'];
        }
        
        $item['goods_count'] = count($goods_res);
        $item['goods_list'] = $goods_res;
        $item['original_price'] = price_format($subtotal);
        $item['save_amount'] = price_format(($subtotal - $pkg_price_val));
        $item['bundle_price'] = price_format($pkg_price_val);
        
        $goods[] = $item;
    }
    
    if (!empty($goods)) {
        if (!is_dir($cache_dir)) @mkdir($cache_dir, 0777, true);
        @file_put_contents($cache_file, json_encode($goods, JSON_UNESCAPED_UNICODE));
    }
    
    return $goods;
}

/**
 * 获得件數優惠商品（带缓存版本）
 */
function get_volume_goods_hc($area_rate_id = 4, $lang_s = 'zh-tw')
{
    global $db, $ecs;
    
    // 1. 缓存基础参数
    $current_timestamp = time();
    $half_hour_period = floor($current_timestamp / 1800);
    $user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;
    $user_rank = isset($_SESSION['user_rank']) ? intval($_SESSION['user_rank']) : 0;

    // 获取代理标记
    $dl_pd = 0;
    if ($user_id > 0) {
        $sql_dl = "SELECT r.dl_pd FROM " . $ecs->table('user_rank') . " AS r, " . $ecs->table('users') . " AS u " .
                  " WHERE u.user_rank = r.rank_id AND u.user_id = " . $user_id;
        $dl_pd = intval($db->getOne($sql_dl));
    }

    $cache_key = 'volume_goods_ar' . $area_rate_id . '_lg' . $lang_s . '_rk' . $user_rank . '_dl' . $dl_pd . '_hp' . $half_hour_period;
    $cache_dir = ROOT_PATH . 'temp/static_caches/';
    $cache_file = $cache_dir . $cache_key . '.json';
    
    if (file_exists($cache_file)) {
        $data = file_get_contents($cache_file);
        if ($data) {
            $cached_result = json_decode($data, true);
            if (is_array($cached_result)) return $cached_result;
        }
    }
    
    $time = gmtime();
    $sql = "SELECT g.goods_id, g.dl_goods, g.goods_name, g.goods_name_en, g.keywords, g.keywords_en, g.goods_brief, g.goods_brief_en, g.shop_price, g.goods_thumb, g.volume_start_date, g.volume_end_date, p.id " .
           " FROM " . $GLOBALS['ecs']->table('price_area') . " as p, " . $GLOBALS['ecs']->table('goods') . " as g " .
           " WHERE g.is_delete != 1 AND g.volume_start_date <= $time AND g.volume_end_date >= $time AND g.is_on_sale = 1 " .
           " AND (p.price_type = 'volume_price' OR p.price_type = 'sn_volume_price') AND g.goods_id = p.goods_id AND p.areaid = 0 AND p.areaid_rate = " . intval($area_rate_id) . 
           " AND g.area_shop_price LIKE '%" . intval($area_rate_id) . "%' " . 
           " GROUP BY g.goods_id ORDER BY p.id DESC LIMIT 0,4 ";
    
    $result = $db->getAll($sql);
    if (empty($result)) return array();

    $goods_ids = array();
    foreach ($result as $row) {
        $goods_ids[] = intval($row['goods_id']);
    }
    $goods_ids_str = implode(',', $goods_ids);

    // 批量预取件数优惠最低价
    $min_price_map = array();
    $sql_min = "SELECT goods_id, MIN(price) as min_price FROM " . $ecs->table('price_area') . 
               " WHERE areaid = 0 AND goods_id IN ($goods_ids_str) AND price_type = 'volume_price' AND areaid_rate = " . intval($area_rate_id) . 
               " GROUP BY goods_id";
    $min_rows = $db->getAll($sql_min);
    foreach ($min_rows as $mr) {
        $min_price_map[$mr['goods_id']] = $mr['min_price'];
    }

    // 批量预取市场价和本店价
    $price_map = array();
    $rates_to_fetch = array_unique(array_filter(array($area_rate_id, 4)));
    $sql_prices = "SELECT goods_id, price_type, price, areaid_rate FROM " . $ecs->table('price_area') . 
                  " WHERE areaid = 0 AND goods_id IN ($goods_ids_str) AND areaid_rate IN (" . implode(',', $rates_to_fetch) . ") AND price_type IN ('shop_price', 'market_price')";
    $price_rows = $db->getAll($sql_prices);
    foreach ($price_rows as $pr) {
        $price_map[$pr['goods_id']][$pr['areaid_rate']][$pr['price_type']] = $pr['price'];
    }

    $goods = array();
    foreach ($result AS $idx => $row)
    {
        $gid = intval($row['goods_id']);
        $item = array();
        $item['goods_id'] = $gid;
        
        if ($lang_s == 'zh-en') {
            $item['name'] = !empty($row['goods_name_en']) ? $row['goods_name_en'] : $row['goods_name'];
            $item['keywords'] = !empty($row['keywords_en']) ? $row['keywords_en'] : $row['keywords'];
            $item['brief'] = !empty($row['goods_brief_en']) ? $row['goods_brief_en'] : $row['goods_brief'];
        } else {
            $item['name'] = $row['goods_name'];
            $item['keywords'] = $row['keywords'];
            $item['brief'] = $row['goods_brief'];
        }
        
        $item['url'] = build_uri('goods', array('gid' => $gid), $row['goods_name']);
        $item['goods_thumb'] = get_image_path($gid, $row['goods_thumb'], true);
        
        $min_price = isset($min_price_map[$gid]) ? $min_price_map[$gid] : 0;
        $cur_target_rate = ($dl_pd == 1 && $row['dl_goods'] == 1) ? 4 : $area_rate_id;
        
        $market_price = isset($price_map[$gid][$cur_target_rate]['market_price']) ? $price_map[$gid][$cur_target_rate]['market_price'] : get_price_area($gid, 0, 'market_price', 0, 0, $cur_target_rate);
        $shop_price = isset($price_map[$gid][$cur_target_rate]['shop_price']) ? $price_map[$gid][$cur_target_rate]['shop_price'] : get_price_area($gid, 0, 'shop_price', 0, 0, $cur_target_rate);
        
        $save_amount = $market_price - $min_price;
        
        if ($cur_target_rate == 4) {
            $item['save_amount'] = 'HKD $ ' . $save_amount;
            $item['market_price'] = 'HKD $ ' . $market_price;
            $item['shop_price'] = 'HKD $ ' . $shop_price;
            $item['volume_price'] = 'HKD $ ' . $min_price;
        } else {
            $item['save_amount'] = price_format($save_amount);
            $item['market_price'] = price_format($market_price);
            $item['shop_price'] = price_format($shop_price);
            $item['volume_price'] = price_format($min_price);
        }
        $item['shop_price_y'] = $shop_price;
        
        $goods[] = $item;
    }
    
    if (!empty($goods)) {
        if (!is_dir($cache_dir)) @mkdir($cache_dir, 0777, true);
        @file_put_contents($cache_file, json_encode($goods, JSON_UNESCAPED_UNICODE));
    }
    
    return $goods;
}

/**
 * 获得促销商品
 *
 * @access  public
 * @return  array
 */
function get_promote_goods2($cats = '',$area_rate_id=4)
{
	$time = gmtime();
	$order_type = $GLOBALS['_CFG']['recommend_order'];
	$where = '';
	if($area_rate_id>0){
		$where .= " and g.area_shop_price like '%".$area_rate_id."%' "; //显示该地区价格
	}
	
	/* 取得促销lbi的数量限制 */
	$num = get_library_number("recommend_promotion");
	$sql = 'SELECT g.goods_id, g.goods_name,g.online_sale_z, g.goods_name_style, g.market_price, g.shop_price AS org_price, g.promote_price, ' .
			"IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS shop_price, ".
			"promote_start_date, promote_end_date, g.goods_brief, g.goods_thumb, goods_img, b.brand_name, " .
			"g.is_best, g.is_new, g.is_hot, g.is_promote, RAND() AS rnd " .
			'FROM ' . $GLOBALS['ecs']->table('goods') . ' AS g ' .
			'LEFT JOIN ' . $GLOBALS['ecs']->table('brand') . ' AS b ON b.brand_id = g.brand_id ' .
			"LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
			"ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' ".
			'WHERE g.is_on_sale = 1 AND g.is_alone_sale = 1 AND g.is_delete = 0 ' .$where.
			" AND g.is_promote = 1 AND promote_start_date <= '$time' AND promote_end_date >= '$time' ";
	$sql .= $order_type == 0 ? ' ORDER BY g.sort_order, g.last_update DESC' : ' ORDER BY rnd ';
	//$sql .= " LIMIT $num ";
	
	if(!empty($cats)){
		$sql .= $cats;
	}

	$result = $GLOBALS['db']->getAll($sql);

	$goods = array();
	foreach ($result AS $idx => $row)
	{
		$dl_pd = 0;
		if($_SESSION['user_id'])
		{
			$sql = "SELECT r.dl_pd FROM  ".$GLOBALS['ecs']->table('user_rank')." AS r , ".$GLOBALS['ecs']->table('users')." as u WHERE u.user_rank=r.rank_id and u.user_id=".$_SESSION['user_id'];
			$dl_pd = $GLOBALS['db']->getOne($sql);
		}
		$dl_goods = 0;
		$sql = " SELECT dl_goods FROM ".$GLOBALS['ecs']->table('goods')." WHERE goods_id=".$row['goods_id'];
		$dl_goods = $GLOBALS['db']->getOne($sql);

		if ($row['promote_price'] > 0)
		{

			$promote_price = bargain_price($row['promote_price'], $row['promote_start_date'], $row['promote_end_date']);
			if($promote_price == 0)
			{
				continue;
			}
			if($promote_price)
			{
				if($dl_pd==1&&$dl_goods==1)
				{
					$promote_price = get_price_area($row['goods_id'],0,'promote_price',0,0,4);//代理登陆代理商品，取香港价格
				}else
				{
					$promote_price = get_price_area($row['goods_id'],0,'promote_price',0,0,$area_rate_id);//取地区促销价格
				}

			}
			if($dl_pd==1&&$dl_goods==1)
			{
				$goods[$idx]['promote_price'] = $promote_price > 0 ? 'HKD $ '.$promote_price : '';
				$goods[$idx]['promote_price1'] = $promote_price > 0 ? $promote_price : '';
			}else
			{
				$goods[$idx]['promote_price'] = $promote_price > 0 ? price_format($promote_price) : '';
				$goods[$idx]['promote_price1'] = $promote_price > 0 ? $promote_price : '';
			}
				
		}
		else
		{
			$goods[$idx]['promote_price'] = '';
		}

		if ($time >= $row['promote_start_date'] && $time <= $row['promote_end_date'])
		{
			$goods[$idx]['gmt_end_time']  = local_date($GLOBALS['_CFG']['date_format'], $row['promote_end_date'] );
			$goods[$idx]['gmt_start_time']  = local_date($GLOBALS['_CFG']['date_format'],$row['promote_start_date']);
		}
		else
		{
			$goods[$idx]['gmt_end_time'] = 0;
		}

		//=======================

		$goods[$idx]['user_rank'] = get_user_rank_prices($row['goods_id'], $row['shop_price'],$row['promote_price']);
		$gallery_list = get_goods_gallery($row['goods_id']); // 商品相册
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
		$goods[$idx]['pictures']         = $gallery_list_one; // 商品相册
		$goods[$idx]['pictures_t']         = $gallery_list_tow; // 商品相册
		$properties = get_goods_properties($row['goods_id']);  // 获得商品的规格和属性

		$goods[$idx]['properties']       = $properties['pro']; // 商品属性
		$goods[$idx]['specification']    = $properties['spe']; // 商品规格

		if($row['promote_price']=="")
		{
			//var_dump($v['promote_price']);

		}else
		{
			/*$goods_lists[$k] = $goods_list[$k];*/
		}
		//======


		$goods[$idx]['online_sale_z']           = $row['online_sale_z'];
		$goods[$idx]['id']           = $row['goods_id'];
		$goods[$idx]['name']         = $row['goods_name'];
		$goods[$idx]['brief']        = $row['goods_brief'];
		$goods[$idx]['brand_name']   = $row['brand_name'];
		$goods[$idx]['goods_style_name']   = add_style($row['goods_name'],$row['goods_name_style']);
		$goods[$idx]['short_name']   = $GLOBALS['_CFG']['goods_name_length'] > 0 ? sub_str($row['goods_name'], $GLOBALS['_CFG']['goods_name_length']) : $row['goods_name'];
		$goods[$idx]['short_style_name']   = add_style($goods[$idx]['short_name'],$row['goods_name_style']);
		if($dl_pd==1&&$dl_goods==1)
		{
			$row['market_price'] = get_price_area($row['goods_id'],0,'market_price',0,0,4);//代理登陆代理商品取香港价格
			$row['shop_price'] = get_price_area($row['goods_id'],0,'shop_price',0,0,4);
			$goods[$idx]['market_price'] = 'HKD $ '.$row['market_price'];
			$goods[$idx]['shop_price']   = 'HKD $ '.$row['shop_price'];
			$goods[$idx]['shop_price_y']   = $row['shop_price'];
		}else
		{
			$row['market_price'] = get_price_area($row['goods_id'],0,'market_price',0,0,$area_rate_id);
			$row['shop_price'] = get_price_area($row['goods_id'],0,'shop_price',0,0,$area_rate_id);
			$goods[$idx]['market_price'] = price_format($row['market_price']);
			$goods[$idx]['shop_price']   = price_format($row['shop_price']);
			$goods[$idx]['shop_price_y']   = $row['shop_price'];
		}

		$goods[$idx]['thumb']        = get_image_path($row['goods_id'], $row['goods_thumb'], true);
		$goods[$idx]['goods_img']    = get_image_path($row['goods_id'], $row['goods_img']);
		$goods[$idx]['url']          = build_uri('goods', array('gid' => $row['goods_id']), $row['goods_name']);
	}

	return $goods;
}
/**
 * 获得件數優惠商品
 *
 * @access  public
 * @return  array
 */
function get_package_goods_new($area_rate_id=4)
{
	$now = gmtime();
	$sql = "SELECT * FROM " . $GLOBALS['ecs']->table('goods_activity'). " WHERE `start_time` <= '$now' AND `end_time` >= '$now' AND `act_type` = '4' and areaid like '%".$area_rate_id."%' ORDER BY `end_time`";
    $result = $GLOBALS['db']->getAll($sql);
	
	//var_dump($result);die;
	$goods = array();
	foreach ($result AS $idx => $row)
	{
		if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']=='zh-en')//英文版本
		{
			
			$goods[$idx]['name']         = $row['act_name_en'];
			$goods[$idx]['item_names']   = $row['keywords_en'];
			$goods[$idx]['keywords']   = $row['keywords_en'];
			
		}else
		{
			$goods[$idx]['name']         = $row['act_name'];
			$goods[$idx]['item_names']   = $row['keywords'];
			$goods[$idx]['keywords']   = $row['keywords'];
		}
		
		$goods[$idx]['url']          = './package.php';
		
		$sql = "SELECT * FROM ".$GLOBALS['ecs']->table('price_area')." WHERE price_type='package_price' AND hd_id=".$row['act_id']." AND areaid_rate=".$area_rate_id." and areaid=0  ";
	
	$price_list = $GLOBALS['db']->getRow($sql);
	$goods[$idx]['package_price'] = price_format($price_list['price']);
	if(isset($row['cat_logo'])&&$row['cat_logo']!='')
	{
		$goods[$idx]['goods_thumb'] = '/data/catlogo/'.$row['cat_logo'];
	}else
	{
		$goods[$idx]['goods_thumb'] = '';
	}
	
    $goods[$idx]['start_time']  = local_date('Y-m-d H:i', $row['start_time']);
    $goods[$idx]['end_time']    = local_date('Y-m-d H:i', $row['end_time']);
    $ext_arr = unserialize($row['ext_info']);
	unset($row['ext_info']);
    if ($ext_arr)
    {
        foreach ($ext_arr as $key=>$val)
        {
            $row[$key] = $val;
        }
    }

    $sql = "SELECT pg.package_id,pg.product_id, pg.goods_id, pg.goods_number, pg.admin_id, ".
           " g.goods_sn, g.goods_name, g.market_price,g.shop_price, g.goods_thumb, ".
           " IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS rank_price " .
           " FROM " . $GLOBALS['ecs']->table('package_goods') . " AS pg ".
           "   LEFT JOIN ". $GLOBALS['ecs']->table('goods') . " AS g ".
           "   ON g.goods_id = pg.goods_id ".
           " LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
                "ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' ".
           " WHERE pg.package_id = " . $row['act_id']. " ".
           " ORDER BY pg.goods_id";

    $goods_res = $GLOBALS['db']->getAll($sql);

    $subtotal = 0;
    foreach($goods_res as $key => $val)
    {
		if($goods[$idx]['goods_thumb']=='')
		{
			$goods[$idx]['goods_thumb'] = get_image_path($val['goods_id'], $val['goods_thumb'], true);
		}
        $goods_res[$key]['goods_thumb']  = get_image_path($val['goods_id'], $val['goods_thumb'], true);
        $market_price_rate = get_price_area($val['goods_id'],0,'market_price',0,0,$_SESSION['area_rate_id']);
        $goods_res[$key]['market_price'] = price_format($market_price_rate);
        $shop_price_rate = get_price_area($val['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']);//取地区价格
        $goods_res[$key]['shop_price'] = price_format($shop_price_rate);
        $goods_res[$key]['rank_price']   = price_format($shop_price_rate);
        $properties = get_goods_properties_two($val['goods_id']);  // 获得商品的规格和属性
        if($val['product_id'] > 0)
        {
        	$sql = "SELECT goods_attr FROM ".$GLOBALS['ecs']->table('products')." WHERE product_id=".$val['product_id']." ";
        	$goods_attr = $GLOBALS['db']->getOne($sql);
        	if(!empty($goods_attr))//判断选择货品组合礼包。去掉属性筛选保留货品属性说明
        	{
        		$goods_res[$key]['g_pa'] = 1;
        		$goods_attr = explode('|',$goods_attr);
        		foreach ($properties['spe'] as $k=>$v)
        		{
        			$goods_attr_list = array();
        			foreach ($goods_attr as $gk=>$gv)
        			{
        				$pd = 0;
        				foreach ($v['values'] as $vk=>$vv)
        				{
        					if($gv == $vv['id'])
        					{
        						$goods_attr_list= $properties['spe'][$k]['values'][$vk];
        						$pd = 1;
        						continue;
        					}
        				}
        				if($pd == 1)
        				{
        					continue;
        				}
        			}
        			$properties['spe'][$k]['values'] = array();
        			$properties['spe'][$k]['values'][0] = $goods_attr_list;
        		}
        	}
        }
        $goods_res[$key]['goods_pro'] = $properties['pro'];// 商品属性
        $goods_res[$key]['goods_spe'] = $properties['spe'];// 商品规格
        $goods_res[$key]['goods_imgs_list'] =  array_slice(get_goods_gallery($val['goods_id']),0,12);
        $goods_res[$key]['product_id'] = $val['product_id'];
      
        $subtotal += $shop_price_rate * $val['goods_number'];
    }

    $goods[$idx]['goods_count'] = count($goods_res);
    $goods[$idx]['goods_list']    = $goods_res;
    $goods[$idx]['original_price']      = price_format($subtotal);
    $goods[$idx]['save_amount']        = price_format(($subtotal - $row['package_price']));
    $sql = "SELECT price FROM ".$GLOBALS['ecs']->table('price_area')." WHERE price_type='package_price' and hd_id=".$row['act_id']." AND areaid=0 AND areaid_rate=".$_SESSION['area_rate_id'];
	$package_price = $GLOBALS['db']->getOne($sql);
    $goods[$idx]['bundle_price'] = price_format($package_price);	
		
		
	}
	return $goods;
}
/**
 * 获得件數優惠商品
 *
 * @access  public
 * @return  array
 */
function get_volume_goods($area_rate_id=4)
{
	$time = gmtime();
	$sql = "SELECT g.goods_id,g.goods_name,g.goods_name_en,g.keywords,g.keywords_en,g.goods_brief,g.goods_brief_en,g.shop_price,g.goods_thumb,g.volume_start_date,g.volume_end_date,p.id FROM " . $GLOBALS['ecs']->table('price_area') . " as p, " . $GLOBALS['ecs']->table('goods') . " as g  WHERE g.is_delete!=1 and g.volume_start_date <= $time and g.volume_end_date >= $time and g.is_on_sale=1 and (p.price_type='volume_price' or p.price_type='sn_volume_price') and g.goods_id=p.goods_id and p.areaid=0 and p.areaid_rate=" . $_SESSION['area_rate_id'] . " and g.area_shop_price like '%" . $_SESSION['area_rate_id'] . "%' " . " group by g.goods_id  order by p.id desc limit 0,4 ";
    $result = $GLOBALS['db']->getAll($sql);

	$goods = array();
	foreach ($result AS $idx => $row)
	{
		$goods[$idx]['goods_id']           = $row['goods_id'];
		if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']=='zh-en')//英文版本
	{
		$goods[$idx]['name']         = $row['goods_name_en'];
		$goods[$idx]['keywords']         = $row['keywords_en'];
		$goods[$idx]['brief']        = $row['goods_brief_en'];
	}else
	{
		$goods[$idx]['name']         = $row['goods_name'];
		$goods[$idx]['keywords']         = $row['keywords'];
		$goods[$idx]['brief']        = $row['goods_brief'];
	}
		$goods[$idx]['url']        = build_uri('goods', array('gid' => $row['goods_id']), $row['goods_name']);
		$goods[$idx]['goods_thumb']        = get_image_path($row['goods_id'], $row['goods_thumb'], true);
		$sql = "SELECT MIN(price) AS min_price 
        FROM " . $GLOBALS['ecs']->table('price_area') . "
        WHERE areaid = 0 
          AND goods_id = " . $row['goods_id'] . "
          AND price_type = 'volume_price' 
          AND areaid_rate = " . $area_rate_id;

		$min_price = $GLOBALS['db']->getOne($sql); // 直接获取最小值
		
		if($dl_pd==1&&$dl_goods==1)
		{
			$row['market_price'] = get_price_area($row['goods_id'],0,'market_price',0,0,4);//代理登陆代理商品取香港价格
			$save_amount = $row['market_price'] - $min_price;
			$goods[$idx]['save_amount'] = 'HKD $ '.$save_amount;
			$row['shop_price'] = get_price_area($row['goods_id'],0,'shop_price',0,0,4);
			$goods[$idx]['market_price'] = 'HKD $ '.$row['market_price'];
			$goods[$idx]['shop_price']   = 'HKD $ '.$row['shop_price'];
			$goods[$idx]['volume_price']   = 'HKD $ '.$min_price;
			$goods[$idx]['shop_price_y']   = $row['shop_price'];
		}else
		{
			$row['market_price'] = get_price_area($row['goods_id'],0,'market_price',0,0,$area_rate_id);
			$save_amount = $row['market_price'] - $min_price;
			$goods[$idx]['save_amount'] = price_format($save_amount);
			$row['shop_price'] = get_price_area($row['goods_id'],0,'shop_price',0,0,$area_rate_id);
			$goods[$idx]['market_price'] = price_format($row['market_price']);
			$goods[$idx]['shop_price']   = price_format($row['shop_price']);
			$goods[$idx]['volume_price']   = price_format($min_price);
			$goods[$idx]['shop_price_y']   = $row['shop_price'];
		}
	}
	return $goods;
}
/**
 * 获得促销商品
 *
 * @access  public
 * @return  array
 */
function get_promote_goods_threes($cats = '',$area_rate_id=4)
{
	$time = gmtime();
	$order_type = $GLOBALS['_CFG']['recommend_order'];
	$where = '';
	if($area_rate_id>0){
		$where .= " and g.area_shop_price like '%".$area_rate_id."%' "; //显示该地区价格
	}
	
	/* 取得促销lbi的数量限制 */
	$num = get_library_number("recommend_promotion");
	$sql = 'SELECT g.goods_id, g.goods_name,g.goods_name_en,g.keywords,g.keywords_en,g.online_sale_z, g.goods_name_style, g.market_price, g.shop_price AS org_price, g.promote_price, ' .
			"IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS shop_price, ".
			"promote_start_date, promote_end_date, g.goods_brief,g.goods_brief_en, g.goods_thumb, goods_img, b.brand_name, " .
			"g.is_best, g.is_new, g.is_hot, g.is_promote, RAND() AS rnd " .
			'FROM ' . $GLOBALS['ecs']->table('goods') . ' AS g ' .
			'LEFT JOIN ' . $GLOBALS['ecs']->table('brand') . ' AS b ON b.brand_id = g.brand_id ' .
			"LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
			"ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' ".
			'WHERE g.is_on_sale = 1 AND g.is_alone_sale = 1 AND g.is_delete = 0 ' .$where.
			" AND g.is_promote = 1 AND promote_start_date <= '$time' AND promote_end_date >= '$time' ";
	$sql .= $order_type == 0 ? ' ORDER BY g.sort_order, g.last_update DESC' : ' ORDER BY rnd ';
	//$sql .= " LIMIT $num ";
	
	if(!empty($cats)){
		$sql .= $cats;
	}

	$result = $GLOBALS['db']->getAll($sql);

	$goods = array();
	foreach ($result AS $idx => $row)
	{
		$dl_pd = 0;
		if($_SESSION['user_id'])
		{
			$sql = "SELECT r.dl_pd FROM  ".$GLOBALS['ecs']->table('user_rank')." AS r , ".$GLOBALS['ecs']->table('users')." as u WHERE u.user_rank=r.rank_id and u.user_id=".$_SESSION['user_id'];
			$dl_pd = $GLOBALS['db']->getOne($sql);
		}
		$dl_goods = 0;
		$sql = " SELECT dl_goods FROM ".$GLOBALS['ecs']->table('goods')." WHERE goods_id=".$row['goods_id'];
		$dl_goods = $GLOBALS['db']->getOne($sql);
		//$save_amount = 0;
		if ($row['promote_price'] > 0)
		{

			
			$promote_price = bargain_price($row['promote_price'], $row['promote_start_date'], $row['promote_end_date']);
			
			$goods[$idx]['save_amount'] = '';
			if($promote_price == 0)
			{
				continue;
			}
			if($promote_price)
			{
				if($dl_pd==1&&$dl_goods==1)
				{
					$promote_price = get_price_area($row['goods_id'],0,'promote_price',0,0,4);//代理登陆代理商品，取香港价格
				}else
				{
					$promote_price = get_price_area($row['goods_id'],0,'promote_price',0,0,$area_rate_id);//取地区促销价格
				}

			}
			if($dl_pd==1&&$dl_goods==1)
			{
				$goods[$idx]['promote_price'] = $promote_price > 0 ? 'HKD $ '.$promote_price : '';
				$goods[$idx]['promote_price1'] = $promote_price > 0 ? $promote_price : '';
			}else
			{
				$goods[$idx]['promote_price'] = $promote_price > 0 ? price_format($promote_price) : '';
				$goods[$idx]['promote_price1'] = $promote_price > 0 ? $promote_price : '';
			}
				
		}
		else
		{
			$goods[$idx]['promote_price'] = '';
		}
	
		if ($time >= $row['promote_start_date'] && $time <= $row['promote_end_date'])
		{
			$goods[$idx]['gmt_end_time']  = local_date($GLOBALS['_CFG']['date_format'], $row['promote_end_date'] );
			$goods[$idx]['gmt_start_time']  = local_date($GLOBALS['_CFG']['date_format'],$row['promote_start_date']);
		}
		else
		{
			$goods[$idx]['gmt_end_time'] = 0;
		}
		
		//=======================

		$goods[$idx]['user_rank'] = get_user_rank_prices($row['goods_id'], $row['shop_price'],$row['promote_price']);
		if(isset($goods[$idx]['user_rank'][1]))
		$goods[$idx]['vip_price'] = $goods[$idx]['user_rank'][1]['price'];//VIP 價格
	    
		$gallery_list = get_goods_gallery($row['goods_id']); // 商品相册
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
		$goods[$idx]['pictures']         = $gallery_list_one; // 商品相册
		$goods[$idx]['pictures_t']         = $gallery_list_tow; // 商品相册
		$properties = get_goods_properties($row['goods_id']);  // 获得商品的规格和属性

		$goods[$idx]['properties']       = $properties['pro']; // 商品属性
		$goods[$idx]['specification']    = $properties['spe']; // 商品规格

		if($row['promote_price']=="")
		{
			//var_dump($v['promote_price']);

		}else
		{
			/*$goods_lists[$k] = $goods_list[$k];*/
		}
		//======


		$goods[$idx]['online_sale_z']           = $row['online_sale_z'];
		$goods[$idx]['id']           = $row['goods_id'];
		if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']=='zh-en')//英文版本
	{
		$goods[$idx]['name']         = $row['goods_name_en'];
		$goods[$idx]['keywords']         = $row['keywords_en'];
		$goods[$idx]['brief']        = $row['goods_brief_en'];
	}else
	{
		$goods[$idx]['name']         = $row['goods_name'];
		$goods[$idx]['keywords']         = $row['keywords'];
		$goods[$idx]['brief']        = $row['goods_brief'];
	}
		
		$goods[$idx]['brand_name']   = $row['brand_name'];
		$goods[$idx]['goods_style_name']   = add_style($row['goods_name'],$row['goods_name_style']);
		$goods[$idx]['short_name']   = $GLOBALS['_CFG']['goods_name_length'] > 0 ? sub_str($row['goods_name'], $GLOBALS['_CFG']['goods_name_length']) : $row['goods_name'];
		$goods[$idx]['short_style_name']   = add_style($goods[$idx]['short_name'],$row['goods_name_style']);
		if($dl_pd==1&&$dl_goods==1)
		{
			$row['market_price'] = get_price_area($row['goods_id'],0,'market_price',0,0,4);//代理登陆代理商品取香港价格
			$save_amount = $row['market_price'] - $goods[$idx]['promote_price1'];
			$goods[$idx]['save_amount'] = 'HKD $ '.$save_amount;
			$row['shop_price'] = get_price_area($row['goods_id'],0,'shop_price',0,0,4);
			$goods[$idx]['market_price'] = 'HKD $ '.$row['market_price'];
			$goods[$idx]['shop_price']   = 'HKD $ '.$row['shop_price'];
			$goods[$idx]['shop_price_y']   = $row['shop_price'];
		}else
		{
			$row['market_price'] = get_price_area($row['goods_id'],0,'market_price',0,0,$area_rate_id);
			$save_amount = $row['market_price'] - $goods[$idx]['promote_price1'];
			$goods[$idx]['save_amount'] = price_format($save_amount);
			$row['shop_price'] = get_price_area($row['goods_id'],0,'shop_price',0,0,$area_rate_id);
			$goods[$idx]['market_price'] = price_format($row['market_price']);
			$goods[$idx]['shop_price']   = price_format($row['shop_price']);
			$goods[$idx]['shop_price_y']   = $row['shop_price'];
		}

		$goods[$idx]['goods_thumb']        = get_image_path($row['goods_id'], $row['goods_thumb'], true);
		$goods[$idx]['goods_img']    = get_image_path($row['goods_id'], $row['goods_img']);
		$goods[$idx]['url']          = build_uri('goods', array('gid' => $row['goods_id']), $row['goods_name']);
	}

	return $goods;
}


function get_promote_goods_threess($cats = '', $area_rate_id = 4, $skip_heavy = false)
{
    global $db, $ecs;
    
    $time = gmtime();
    
    // 计算当前半小时周期
    $current_timestamp = time();
    $half_hour_period = floor($current_timestamp / 1800); // 1800秒 = 30分钟
    
    $user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;
    $user_rank = isset($_SESSION['user_rank']) ? intval($_SESSION['user_rank']) : 0;
    $lang_s = isset($_SESSION['lang_s']) ? $_SESSION['lang_s'] : 'zh-tw';
    $order_type = isset($GLOBALS['_CFG']['recommend_order']) ? intval($GLOBALS['_CFG']['recommend_order']) : 0;

    // 获取代理标记，用于区分缓存维度
    $dl_pd = 0;
    if ($user_id > 0) {
        $sql_dl = "SELECT r.dl_pd FROM " . $GLOBALS['ecs']->table('user_rank') . " AS r, " . $GLOBALS['ecs']->table('users') . " AS u " .
            " WHERE u.user_rank = r.rank_id AND u.user_id = " . $user_id;
        $dl_pd = intval($db->getOne($sql_dl));
    }

    // 生成缓存键（实现所有用户级别的共享缓存）
    $cache_key = 'promote_goods'
        . '_ar' . intval($area_rate_id)
        . '_lg' . $lang_s
        . '_rk' . $user_rank
        . '_dl' . $dl_pd
        . '_ot' . $order_type
        . '_hp' . $half_hour_period;
    if (!empty($cats)) {
        $cache_key .= '_' . md5($cats);
    }
    
    // 缓存文件路径（JSON）
    $cache_dir = ROOT_PATH . 'temp/static_caches/';
    if (!is_dir($cache_dir)) {
        @mkdir($cache_dir, 0777, true);
    }
    $cache_file = $cache_dir . $cache_key . '.json';
    
    // 尝试从缓存获取
    if (file_exists($cache_file)) {
        $data = file_get_contents($cache_file);
        if ($data) {
            $cached_result = json_decode($data, true);
            if (is_array($cached_result)) {
                return $cached_result;
            }
        }
    }
    
    // $order_type 已在上方取值并写入缓存 key
    $where = '';
    if ($area_rate_id > 0) {
        $where .= " and g.area_shop_price like '%" . intval($area_rate_id) . "%' ";
    }
    
    /* 取得促销lbi的数量限制 */
    $num = get_library_number("recommend_promotion");
    $sql = 'SELECT g.goods_id, g.dl_goods, g.goods_name,g.goods_name_en,g.keywords,g.keywords_en,g.online_sale_z, g.goods_name_style, g.market_price, g.shop_price AS org_price, g.promote_price, ' .
        "IFNULL(mp.user_price, g.shop_price * '" . (isset($_SESSION['discount']) ? floatval($_SESSION['discount']) : 1) . "') AS shop_price, " .
        "promote_start_date, promote_end_date, g.goods_brief,g.goods_brief_en, g.goods_thumb, goods_img, b.brand_name, " .
        "g.is_best, g.is_new, g.is_hot, g.is_promote ";
    
    // 根据半小时周期添加不同的排序方式
    if ($order_type == 0) {
        $sql .= " FROM " . $GLOBALS['ecs']->table('goods') . " AS g ";
    } else {
        // 使用半小时周期作为随机种子
        $sql .= ", RAND(" . $half_hour_period . ") AS rnd ";
        $sql .= " FROM " . $GLOBALS['ecs']->table('goods') . " AS g ";
    }
    
    $sql .= 'LEFT JOIN ' . $GLOBALS['ecs']->table('brand') . ' AS b ON b.brand_id = g.brand_id ' .
        "LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp " .
        "ON mp.goods_id = g.goods_id AND mp.user_rank = '" . (isset($_SESSION['user_rank']) ? intval($_SESSION['user_rank']) : 0) . "' " .
        'WHERE g.is_on_sale = 1 AND g.is_alone_sale = 1 AND g.is_delete = 0 ' . $where .
        " AND g.is_promote = 1 AND promote_start_date <= '$time' AND promote_end_date >= '$time' ";
    
    if ($order_type == 0) {
        // 固定排序
        if ($half_hour_period % 2 == 0) {
            // 偶数半小时周期：按商品ID升序
            $sql .= " ORDER BY g.goods_id ASC";
        } else {
            // 奇数半小时周期：按商品ID降序
            $sql .= " ORDER BY g.goods_id DESC";
        }
        $sql .= ", g.sort_order, g.last_update DESC";
    } else {
        // 随机排序，基于半小时周期
        $sql .= " ORDER BY rnd ";
    }
    
    // 根据半小时周期决定显示的商品数量
    if (!empty($cats)) {
        $sql .= $cats;
    } else {
        // 如果没有cats参数，限制返回的商品数量
        $limit_num = ($half_hour_period % 2 == 0) ? 8 : 6; // 偶数周期8个，奇数周期6个
        $sql .= " LIMIT " . $limit_num;
    }
    
    $result = $db->getAll($sql);
    
    $goods = array();
    foreach ($result as $idx => $row) {
        $dl_goods = isset($row['dl_goods']) ? intval($row['dl_goods']) : 0;
        
        if ($row['promote_price'] > 0) {
            $promote_price = bargain_price($row['promote_price'], $row['promote_start_date'], $row['promote_end_date']);
            
            $goods[$idx]['save_amount'] = '';
            if ($promote_price == 0) {
                continue;
            }
            if ($promote_price) {
                if ($dl_pd == 1 && $dl_goods == 1) {
                    $promote_price = get_price_area($row['goods_id'], 0, 'promote_price', 0, 0, 4);
                } else {
                    $promote_price = get_price_area($row['goods_id'], 0, 'promote_price', 0, 0, $area_rate_id);
                }
            }
            if ($dl_pd == 1 && $dl_goods == 1) {
                $goods[$idx]['promote_price'] = $promote_price > 0 ? 'HKD $ ' . $promote_price : '';
                $goods[$idx]['promote_price1'] = $promote_price > 0 ? $promote_price : '';
            } else {
                $goods[$idx]['promote_price'] = $promote_price > 0 ? price_format($promote_price) : '';
                $goods[$idx]['promote_price1'] = $promote_price > 0 ? $promote_price : '';
            }
        } else {
            $goods[$idx]['promote_price'] = '';
        }
        
        if ($time >= $row['promote_start_date'] && $time <= $row['promote_end_date']) {
            $goods[$idx]['gmt_end_time'] = local_date($GLOBALS['_CFG']['date_format'], $row['promote_end_date']);
            $goods[$idx]['gmt_start_time'] = local_date($GLOBALS['_CFG']['date_format'], $row['promote_start_date']);
        } else {
            $goods[$idx]['gmt_end_time'] = 0;
        }
        
        $goods[$idx]['user_rank'] = get_user_rank_prices($row['goods_id'], $row['shop_price'], $row['promote_price']);
        if (isset($goods[$idx]['user_rank'][1]))
            $goods[$idx]['vip_price'] = $goods[$idx]['user_rank'][1]['price'];
        
        // 首页不需要相册/属性，允许跳过（保持默认行为不影响其它页面）
        if (!$skip_heavy) {
            $gallery_list = get_goods_gallery($row['goods_id']);
            $gallery_list_one = array();
            $gallery_list_tow = array();
            foreach ($gallery_list as $key => $value) {
                if ($key < 6) {
                    $gallery_list_one[$key] = $value;
                } else {
                    $gallery_list_tow[$key] = $value;
                }
            }
            $goods[$idx]['pictures'] = $gallery_list_one;
            $goods[$idx]['pictures_t'] = $gallery_list_tow;

            $properties = get_goods_properties($row['goods_id']);
            $goods[$idx]['properties'] = $properties['pro'];
            $goods[$idx]['specification'] = $properties['spe'];
        }
        
        if ($row['promote_price'] == "") {
            // 没有促销价格的处理
        } else {
            // 有促销价格的处理
        }
        
        $goods[$idx]['online_sale_z'] = $row['online_sale_z'];
        $goods[$idx]['id'] = $row['goods_id'];
        if (isset($_SESSION['lang_s']) && $_SESSION['lang_s'] == 'zh-en') {
            $goods[$idx]['name'] = $row['goods_name_en'];
            $goods[$idx]['keywords'] = $row['keywords_en'];
            $goods[$idx]['brief'] = $row['goods_brief_en'];
        } else {
            $goods[$idx]['name'] = $row['goods_name'];
            $goods[$idx]['keywords'] = $row['keywords'];
            $goods[$idx]['brief'] = $row['goods_brief'];
        }
        
        $goods[$idx]['brand_name'] = $row['brand_name'];
        $goods[$idx]['goods_style_name'] = add_style($row['goods_name'], $row['goods_name_style']);
        $goods[$idx]['short_name'] = $GLOBALS['_CFG']['goods_name_length'] > 0 ? sub_str($row['goods_name'], $GLOBALS['_CFG']['goods_name_length']) : $row['goods_name'];
        $goods[$idx]['short_style_name'] = add_style($goods[$idx]['short_name'], $row['goods_name_style']);
        
        if ($dl_pd == 1 && $dl_goods == 1) {
            $row['market_price'] = get_price_area($row['goods_id'], 0, 'market_price', 0, 0, 4);
            $save_amount = $row['market_price'] - $goods[$idx]['promote_price1'];
            $goods[$idx]['save_amount'] = 'HKD $ ' . $save_amount;
            $row['shop_price'] = get_price_area($row['goods_id'], 0, 'shop_price', 0, 0, 4);
            $goods[$idx]['market_price'] = 'HKD $ ' . $row['market_price'];
            $goods[$idx]['shop_price'] = 'HKD $ ' . $row['shop_price'];
            $goods[$idx]['shop_price_y'] = $row['shop_price'];
        } else {
            $row['market_price'] = get_price_area($row['goods_id'], 0, 'market_price', 0, 0, $area_rate_id);
            $save_amount = $row['market_price'] - $goods[$idx]['promote_price1'];
            $goods[$idx]['save_amount'] = price_format($save_amount);
            $row['shop_price'] = get_price_area($row['goods_id'], 0, 'shop_price', 0, 0, $area_rate_id);
            $goods[$idx]['market_price'] = price_format($row['market_price']);
            $goods[$idx]['shop_price'] = price_format($row['shop_price']);
            $goods[$idx]['shop_price_y'] = $row['shop_price'];
        }
        
        $goods[$idx]['goods_thumb'] = get_image_path($row['goods_id'], $row['goods_thumb'], true);
        $goods[$idx]['goods_img'] = get_image_path($row['goods_id'], $row['goods_img']);
        $goods[$idx]['url'] = build_uri('goods', array('gid' => $row['goods_id']), $row['goods_name']);
    }
    
    // 存入缓存（实现所有用户级别的共享缓存）
    if (!empty($goods)) {
        @file_put_contents($cache_file, json_encode($goods, JSON_UNESCAPED_UNICODE));
    }
    
    return $goods;
}

/**
 * 清理过期缓存
 */
function clean_expired_cache($prefix, $max_age = 3600)
{
    $cache_dir = ROOT_PATH . 'temp/static_caches/';
    if (!is_dir($cache_dir)) {
        return;
    }
    
    $files = glob($cache_dir . $prefix . '*.json');
    $now = time();
    
    foreach ($files as $file) {
        if (filemtime($file) < $now - $max_age) {
            @unlink($file);
        }
    }
}

/**
 * 获得线上专卖
 *
 * @access  public
 * @return  array
 */
function get_online_goods1($cats = '')
{
	$time = gmtime();
	$order_type = $GLOBALS['_CFG']['recommend_order'];
	$where = '';
	if($_SESSION['area_rate_id']>0){
		$where .= " and g.area_shop_price like '%".$_SESSION['area_rate_id']."%' "; //显示该地区价格
	}
	/* 取得促销lbi的数量限制 */
	$num = get_library_number("recommend_promotion");
	$sql = 'SELECT g.goods_id, g.goods_name,g.online_sale_z, g.goods_name_style, g.market_price, g.shop_price AS org_price, g.promote_price, ' .
			"IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS shop_price, ".
			"promote_start_date, promote_end_date, g.goods_brief, g.goods_thumb, goods_img, b.brand_name, " .
			"g.is_best, g.is_new, g.is_hot, g.is_promote, RAND() AS rnd " .
			'FROM ' . $GLOBALS['ecs']->table('goods') . ' AS g ' .
			'LEFT JOIN ' . $GLOBALS['ecs']->table('brand') . ' AS b ON b.brand_id = g.brand_id ' .
			"LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
			"ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' ".
			'WHERE g.is_on_sale = 1 AND g.is_alone_sale = 1 AND g.is_delete = 0 ' .$where.
			" AND g.online_sale_z = 1  ";
	$sql .= $order_type == 0 ? ' ORDER BY g.sort_order, g.last_update DESC' : ' ORDER BY rnd ';
	//$sql .= " LIMIT $num ";
	if(!empty($cats)){
		$sql .= $cats;
	}
	
	$result = $GLOBALS['db']->getAll($sql);

	$goods = array();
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
                	if($_SESSION['area_rate_id'] > 0)
                	{
                		if($dl_pd==1&&$dl_goods==1)
                		{
                			$promote_price_rate = get_price_area($row['goods_id'],0,'promote_price',0,0,4);//代理登陆代理商品取香港价格
                			
                			$goods[$idx]['promote_price'] = $promote_price_rate > 0 ? 'HKD $ '.$promote_price_rate : '';
                		}else 
                		{
                			$promote_price_rate = get_price_area($row['goods_id'],0,'promote_price',0,0,$_SESSION['area_rate_id']);//取地区促销价格
                			
                			$goods[$idx]['promote_price'] = $promote_price_rate > 0 ? price_format($promote_price_rate) : '';
                		}
                	}else 
                	{
                		$goods[$idx]['promote_price'] = $promote_price > 0 ? price_format($promote_price) : '';
                	}
                }
            }
            else
            {
                $goods[$idx]['promote_price'] = '';
            }
            $goods[$idx]['market_price'] = price_format(get_price_area($row['goods_id'],0,'market_price',0,0,$_SESSION['area_rate_id']));
            
            $p_price = get_goods_price_small($row['goods_id']);
           
            if($dl_pd==1&&$dl_goods==1)
			{
				$goods[$idx]['rate_price_format'] = 'HKD $ ';
			}else {
				$goods[$idx]['rate_price_format'] = $_SESSION['area_rate_code']."  $ ";
			}
			if(empty($p_price)||$p_price==0){
				$goods[$idx]['min_price'] = price_format(get_price_area($row['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']));
			}else{
				$goods[$idx]['min_price'] = price_format($p_price);
			}
			
			$goods[$idx]['online_sale_z']           = $row['online_sale_z'];
            $goods[$idx]['goods_id']           = $row['goods_id'];
            $goods[$idx]['goods_name']         = $row['goods_name'];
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
            if($_SESSION['area_rate_id'] > 0)
            {
            	
            	
	            	if($dl_pd==1&&$dl_goods==1)
	            	{
	            		$shop_price_rate = get_price_area($row['goods_id'],0,'shop_price',0,0,4);//取地区促销价格
	            	}else 
	            	{
	            		$shop_price_rate = get_price_area($row['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']);//取地区促销价格
	            	}
	            	$goods[$idx]['shop_price']   = price_format($shop_price_rate);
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
		            		$sql = "SELECT price,num FROM ".$GLOBALS['ecs']->table('price_area')."  WHERE  (price_type='volume_price' or price_type='sn_volume_price') and goods_id=".$row['goods_id']." and areaid=0 and areaid_rate=".$_SESSION['area_rate_id']." order by price " ;
		            		 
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
		            		$goods[$idx]['shop_price']   = price_format($shop_price_rate);
		            		if($pan_s>0)
		            		{
		            			//$goods[$idx]['shop_price_mes']   = '滿'.$goods_list_num['num'].'件，立刻優惠至'.price_format($shop_price_rate).'件';
		            			$goods[$idx]['shop_price_mes']   = '滿'.$goods_list_num['num'].'件';
		            			$goods[$idx]['shop_price_mes_price'] = price_format($shop_price_rate1);
		            		}
		            		//$goods[$idx]['shop_price_mes']   = '滿'.$goods_list_num.'件，立刻優惠至'.price_format($shop_price_rate).'件';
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
	            				 
	            				if(isset($v['buy'])&&$v['buy']>0&&isset($v[$_SESSION['area_rate_id']])&&$v[$_SESSION['area_rate_id']]>0)
	            				{
	            					$zk_price = $v[$_SESSION['area_rate_id']]/$v['buy'];
	            	
	            	
	            				}
	            				if($p_type[0]['act_type']==3)
	            				{
	            					$zk_price= ($shop_price_rate*$key)/($key+$v);
	            					 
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
	            					$goods[$idx]['promotion_type']['act_price'] =price_format($zk_price);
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
            	$goods[$idx]['shop_price']   = price_format($row['shop_price']);
            }
            $goods[$idx]['thumb']        = get_image_path($row['goods_id'], $row['goods_thumb'], true);
            $goods[$idx]['url']          = build_uri('goods', array('gid' => $row['goods_id']), $row['goods_name']);
            $properties = get_goods_properties($row['goods_id']);  // 获得商品的规格和属性
            $gallery_list = get_goods_gallery($row['goods_id']); // 商品相册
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
            $goods[$idx]['pictures']         = $gallery_list_one; // 商品相册
            $goods[$idx]['pictures_t']         = $gallery_list_tow; // 商品相册
            $goods[$idx]['properties']       = $properties['pro']; // 商品属性
            $goods[$idx]['specification']    = $properties['spe']; // 商品规格
	}

	return $goods;
}
/**
 * 获得代理商品
 *
 * @access  public
 * @return  array
 */
function get_agent_goods1($cats = '',$brand=0,$content='')
{
	$time = gmtime();
	$order_type = $GLOBALS['_CFG']['recommend_order'];
	$where = '';
	
	if($_SESSION['area_rate_id']>0){
		$where .= " and g.area_shop_price like '%".$_SESSION['area_rate_id']."%' "; //显示该地区价格
	}
	/* 取得促销lbi的数量限制 */
	//$num = get_library_number("recommend_promotion");
	$sql = 'SELECT g.goods_id, g.goods_name, g.goods_name_style, g.market_price, g.shop_price AS org_price, g.promote_price, ' .
			"IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS shop_price, ".
			"promote_start_date, promote_end_date, g.goods_brief, g.goods_thumb, goods_img, b.brand_name, " .
			"g.is_best, g.is_new, g.is_hot, g.is_promote, RAND() AS rnd " .
			'FROM ' . $GLOBALS['ecs']->table('goods') . ' AS g ' .
			'LEFT JOIN ' . $GLOBALS['ecs']->table('brand') . ' AS b ON b.brand_id = g.brand_id ' .
			"LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
			"ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' ".
			'WHERE g.is_on_sale = 1 AND g.is_alone_sale = 1 AND g.is_delete = 0 ' .$where." and g.dl_goods=1 ";
	//" AND g.is_promote = 1 AND promote_start_date <= '$time' AND promote_end_date >= '$time' ";
	
	
    
	if($brand!=0)//按品牌搜索
	{
		$sql .= " and g.brand_id=".$brand."  ";
	}
	if($content!='')//按输入的内容搜索
	{
		//先查询是否是货号或者条码
		$sql1 = "select count(*) from ".$GLOBALS['ecs']->table('products')." where areaid = 0 and  product_sn_code = '".$content."'";
		if($GLOBALS['db']->getOne($sql1)){
			$sql1 = "select goods_id from ".$GLOBALS['ecs']->table('products')." where areaid = 0 and product_sn_code = '".$content."'";
			$re = $GLOBALS['db']->getAll($sql1);
			$pr=array();
			foreach($re as $k=>$v){
				$pr[]=$v['goods_id'];
			}
			$pro = implode(',', $pr);
			$product_code = 'and g.goods_id in ('.$pro.') ';
		}
		$sql1 = "select count(*) from ".$GLOBALS['ecs']->table('products')." where areaid = 0 and  product_sn = '".$content."'";
		
		if($GLOBALS['db']->getOne($sql1)){
			$sql1 = "select goods_id from ".$GLOBALS['ecs']->table('products')." where areaid = 0 and product_sn = '".$content."'";
			$re = $GLOBALS['db']->getAll($sql1);
			$pr=array();
			foreach($re as $k=>$v){
				$pr[]=$v['goods_id'];
			}
			$pro = implode(',', $pr);
			$product_code = 'and g.goods_id in ('.$pro.') ';
		}
		
		if(empty($product_code)){ 
			$sql  .= " and (g.goods_name LIKE '%$content%' OR g.goods_sn LIKE '%$content%' OR g.keywords LIKE '%$content%' )";
		}else 
		{
			$sql .=$product_code;
		}
		
	}
	
	//$sql .= " LIMIT $num ";
	if(!empty($cats)){
		$sql .= $cats;
	}
	
	
	$result = $GLOBALS['db']->getAll($sql);
	$dl_pd = 0;
	if($_SESSION['user_id'])
	{
		$sql = "SELECT r.dl_pd FROM  ".$GLOBALS['ecs']->table('user_rank')." AS r , ".$GLOBALS['ecs']->table('users')." as u WHERE u.user_rank=r.rank_id and u.user_id=".$_SESSION['user_id'];
    	$dl_pd = $GLOBALS['db']->getOne($sql);
	}
	
	$goods = array();
	foreach ($result AS $idx => $row)
	{
		if ($row['promote_price'] > 0)
		{

			$promote_price = bargain_price($row['promote_price'], $row['promote_start_date'], $row['promote_end_date']);
			if($promote_price == 0)
			{
				
			}else 
			{
				if($promote_price)
				{
					if($dl_pd)//代理显示香港价格港币
					{
						$promote_price = get_price_area($row['goods_id'],0,'promote_price',0,0,4);//取地区促销价格
						$goods[$idx]['promote_price'] = $promote_price > 0 ? 'HKD $ '.$promote_price : '';
						$goods[$idx]['promote_price1'] = $promote_price > 0 ? $promote_price : '';
						$goods[$idx]['promote_price_c']   = $promote_price;
					}else 
					{
						$promote_price = get_price_area($row['goods_id'],0,'promote_price',0,0,$_SESSION['area_rate_id']);//取地区促销价格
						$goods[$idx]['promote_price'] = $promote_price > 0 ? price_format($promote_price) : '';
						$goods[$idx]['promote_price1'] = $promote_price > 0 ? $promote_price : '';
						$goods[$idx]['promote_price_c']   = $promote_price;
					}
					
				}
			}
			
		}
		else
		{
			$goods[$idx]['promote_price'] = '';
		}

		if ($time >= $row['promote_start_date'] && $time <= $row['promote_end_date'])
		{
			$goods[$idx]['gmt_end_time']  = local_date($GLOBALS['_CFG']['date_format'], $row['promote_end_date'] );
			$goods[$idx]['gmt_start_time']  = local_date($GLOBALS['_CFG']['date_format'],$row['promote_start_date']);
		}
		else
		{
			$goods[$idx]['gmt_end_time'] = 0;
		}

		//=======================

		$goods[$idx]['user_rank'] = get_user_rank_prices($row['goods_id'], $row['shop_price'],$row['promote_price']);
		$gallery_list = get_goods_gallery($row['goods_id']); // 商品相册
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
		$goods[$idx]['pictures']         = $gallery_list_one; // 商品相册
		$goods[$idx]['pictures_t']         = $gallery_list_tow; // 商品相册
		$properties = get_goods_properties_two($row['goods_id']);  // 获得商品的规格和属性

		$goods[$idx]['properties']       = $properties['pro']; // 商品属性
		$goods[$idx]['specification']    = $properties['spe']; // 商品规格


		//======



		$goods[$idx]['id']           = $row['goods_id'];
		$goods[$idx]['name']         = $row['goods_name'];
		$goods[$idx]['brief']        = $row['goods_brief'];
		$goods[$idx]['brand_name']   = $row['brand_name'];
		$goods[$idx]['goods_style_name']   = add_style($row['goods_name'],$row['goods_name_style']);
		$goods[$idx]['short_name']   = $GLOBALS['_CFG']['goods_name_length'] > 0 ? sub_str($row['goods_name'], $GLOBALS['_CFG']['goods_name_length']) : $row['goods_name'];
		$goods[$idx]['short_style_name']   = add_style($goods[$idx]['short_name'],$row['goods_name_style']);
		$row['market_price'] = get_price_area($row['goods_id'],0,'market_price',0,0,$_SESSION['area_rate_id']);
		if($dl_pd)//代理显示香港价格港币
		{
			$row['shop_price'] = get_price_area($row['goods_id'],0,'shop_price',0,0,4);
			$goods[$idx]['shop_price']   = 'HKD $ '.$row['shop_price'];
		}else 
		{
			$row['shop_price'] = get_price_area($row['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']);
			$goods[$idx]['shop_price']   = price_format($row['shop_price']);
		}
		if($dl_pd)//代理显示香港价格港币
		{
			$row['market_price'] = get_price_area($row['goods_id'],0,'market_price',0,0,4);
			$goods[$idx]['market_price'] = 'HKD $ '.$row['market_price'];
		}else 
		{
			$goods[$idx]['market_price'] = price_format($row['market_price']);
		}
		
		
		
		$goods[$idx]['shop_price_c']   = $row['shop_price'];
		$goods[$idx]['shop_price_y']   = $row['shop_price'];
		$goods[$idx]['thumb']        = get_image_path($row['goods_id'], $row['goods_thumb'], true);
		$goods[$idx]['goods_img']    = get_image_path($row['goods_id'], $row['goods_img']);
		$goods[$idx]['url']          = build_uri('goods', array('gid' => $row['goods_id']), $row['goods_name']);
	}

	return $goods;
}
/**
 * 获得指定分类下的推荐商品
 *
 * @access  public
 * @param   string      $type       推荐类型，可以是 best, new, hot, promote
 * @param   string      $cats       分类的ID
 * @param   integer     $brand      品牌的ID
 * @param   integer     $min        商品价格下限
 * @param   integer     $max        商品价格上限
 * @param   string      $ext        商品扩展查询
 * @return  array
 */
function get_category_recommend_goods($type = '', $cats = '', $brand = 0, $min =0,  $max = 0, $ext='')
{
    $brand_where = ($brand > 0) ? " AND g.brand_id = '$brand'" : '';

    $price_where = ($min > 0) ? " AND g.shop_price >= $min " : '';
    $price_where .= ($max > 0) ? " AND g.shop_price <= $max " : '';
    if($_SESSION['area_rate_id']>0){
    	$where .= " and g.area_shop_price like '%".$_SESSION['area_rate_id']."%' "; //显示该地区价格
    }
    $sql =  'SELECT g.goods_id, g.goods_name, g.goods_name_style, g.market_price, g.shop_price AS org_price, g.promote_price, ' .
                "IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS shop_price, ".
                'promote_start_date, promote_end_date, g.goods_brief, g.goods_thumb, goods_img, b.brand_name ' .
            'FROM ' . $GLOBALS['ecs']->table('goods') . ' AS g ' .
            'LEFT JOIN ' . $GLOBALS['ecs']->table('brand') . ' AS b ON b.brand_id = g.brand_id ' .
            "LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
                    "ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' ".
            'WHERE g.is_on_sale = 1 AND g.is_alone_sale = 1 AND g.is_delete = 0 '.$where . $brand_where . $price_where . $ext;
    $num = 0;
    $type2lib = array('best'=>'recommend_best', 'new'=>'recommend_new', 'hot'=>'recommend_hot', 'promote'=>'recommend_promotion');
    $num = get_library_number($type2lib[$type]);

    switch ($type)
    {
        case 'best':
            $sql .= ' AND is_best = 1';
            break;
        case 'new':
            $sql .= ' AND is_new = 1';
            break;
        case 'hot':
            $sql .= ' AND is_hot = 1';
            break;
        case 'promote':
            $time = gmtime();
            $sql .= " AND is_promote = 1 AND promote_start_date <= '$time' AND promote_end_date >= '$time'";
            break;
    }

    if (!empty($cats))
    {
        $sql .= " AND (" . $cats . " OR " . get_extension_goods($cats) .")";
    }

    $order_type = $GLOBALS['_CFG']['recommend_order'];
    $sql .= ($order_type == 0) ? ' ORDER BY g.sort_order, g.last_update DESC' : ' ORDER BY RAND()';
    $res = $GLOBALS['db']->selectLimit($sql, $num);

    $idx = 0;
    $goods = array();
    while ($row = $GLOBALS['db']->fetchRow($res))
    {
        if ($row['promote_price'] > 0)
        {
            $promote_price = bargain_price($row['promote_price'], $row['promote_start_date'], $row['promote_end_date']);
            if($promote_price)
            {
            	$promote_price = get_price_area($row['goods_id'],0,'promote_price',0,0,$_SESSION['area_rate_id']);//取地区促销价格
            }
            $goods[$idx]['promote_price'] = $promote_price > 0 ? price_format($promote_price) : '';
        }
        else
        {
            $goods[$idx]['promote_price'] = '';
        }

        $goods[$idx]['id']           = $row['goods_id'];
        $goods[$idx]['name']         = $row['goods_name'];
        $goods[$idx]['brief']        = $row['goods_brief'];
        $goods[$idx]['brand_name']   = $row['brand_name'];
        $goods[$idx]['short_name']   = $GLOBALS['_CFG']['goods_name_length'] > 0 ?
                                       sub_str($row['goods_name'], $GLOBALS['_CFG']['goods_name_length']) : $row['goods_name'];
        $row['market_price'] = get_price_area($row['goods_id'],0,'market_price',0,0,$_SESSION['area_rate_id']);
        $row['shop_price'] = get_price_area($row['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']);
        $goods[$idx]['market_price'] = price_format($row['market_price']);
        $goods[$idx]['shop_price']   = price_format($row['shop_price']);
        $goods[$idx]['thumb']        = get_image_path($row['goods_id'], $row['goods_thumb'], true);
        $goods[$idx]['goods_img']    = get_image_path($row['goods_id'], $row['goods_img']);
        $goods[$idx]['url']          = build_uri('goods', array('gid' => $row['goods_id']), $row['goods_name']);

        $goods[$idx]['short_style_name'] = add_style($goods[$idx]['short_name'], $row['goods_name_style']);
        $idx++;
    }

    return $goods;
}

/**
 * 获得商品的详细信息
 *
 * @access  public
 * @param   integer     $goods_id
 * @return  void
 */
function get_goods_info($goods_id,$lang_s = 'zh-tw')
{
	
	$where= '';
 if($_SESSION['area_rate_id']>0){
    	$where .= " and g.area_shop_price like '%".$_SESSION['area_rate_id']."%' "; //显示该地区价格
    }
    $time = gmtime();
    $sql = 'SELECT g.*, c.measure_unit, b.brand_id, b.brand_name AS goods_brand, m.type_money AS bonus_money, ' .
                'IFNULL(AVG(r.comment_rank), 0) AS comment_rank, ' .
                "IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS rank_price " .
            'FROM ' . $GLOBALS['ecs']->table('goods') . ' AS g ' .
            'LEFT JOIN ' . $GLOBALS['ecs']->table('category') . ' AS c ON g.cat_id = c.cat_id ' .
            'LEFT JOIN ' . $GLOBALS['ecs']->table('brand') . ' AS b ON g.brand_id = b.brand_id ' .
            'LEFT JOIN ' . $GLOBALS['ecs']->table('comment') . ' AS r '.
                'ON r.id_value = g.goods_id AND comment_type = 0 AND r.parent_id = 0 AND r.status = 1 ' .
            'LEFT JOIN ' . $GLOBALS['ecs']->table('bonus_type') . ' AS m ' .
                "ON g.bonus_type_id = m.type_id AND m.send_start_date <= '$time' AND m.send_end_date >= '$time'" .
            " LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
                    "ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' ".
            "WHERE g.goods_id = '$goods_id' AND g.is_delete = 0 and g.is_on_sale=1 " .$where.
            "GROUP BY g.goods_id";
    
    $row = $GLOBALS['db']->getRow($sql);


    
    
    if ($row !== false)
    {
        /* 用户评论级别取整 */
		if(isset( $row['comment_rank']))
        $row['comment_rank']  = ceil($row['comment_rank']) == 0 ? 5 : ceil($row['comment_rank']);
        $dl_pd = 0;
        if($_SESSION['user_id'])
        {
        	$sql = "SELECT r.dl_pd FROM  ".$GLOBALS['ecs']->table('user_rank')." AS r , ".$GLOBALS['ecs']->table('users')." as u WHERE u.user_rank=r.rank_id and u.user_id=".$_SESSION['user_id'];
        	$dl_pd = $GLOBALS['db']->getOne($sql);
        }
        /* 获得商品的销售价格 */
        
        if($_SESSION['area_rate_id'] > 0)
        {
        	if($dl_pd==1&&$row['dl_goods']==1)
        	{
        		$shop_price_rate = get_price_area($row['goods_id'],0,'shop_price',0,0,4);//取地区价格
        		$row['shop_price']   = $shop_price_rate;
        		$row['shop_price_formated']   = 'HKD $ '.$shop_price_rate;
        		$market_price_rate = get_price_area($row['goods_id'],0,'market_price',0,0,4);
        		$row['market_price'] = 'HKD $ '.$market_price_rate;
        	}else 
        	{
				if(isset($row['goods_id']))
				{
        		$shop_price_rate = get_price_area($row['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']);//取地区价格
        		$row['shop_price']   = $shop_price_rate;
        		$row['shop_price_formated']   = price_format($shop_price_rate);
        		$market_price_rate = get_price_area($row['goods_id'],0,'market_price',0,0,$_SESSION['area_rate_id']);
        		$row['market_price'] = price_format($market_price_rate);
				}
        	}
        	
        }else
        {
        	$row['market_price']        = price_format($row['market_price']);
       	    $row['shop_price_formated'] = price_format($row['shop_price']);
        }
        

        /* 修正促销价格 */
			if(isset($row['promote_price'])&&isset($row['promote_start_date'])&&isset($row['promote_end_date']))
            $promote_price = bargain_price($row['promote_price'], $row['promote_start_date'], $row['promote_end_date']);
            if(isset($promote_price)&&$promote_price > 0)
            {
            	//$_SESSION['area_rate_id']
            	 
            	if($_SESSION['area_rate_id'] > 0)
            	{
            		if($dl_pd==1&&$row['dl_goods']==1)
            		{
            			$promote_price = floatval(get_price_area($row['goods_id'],0,'promote_price',0,0,4));//取地区促销价格
            			$row['promote_price_org'] =  $promote_price;
            			$row['promote_price'] =  'HKD $ '.$promote_price;
            		}else 
            		{
            			$promote_price = floatval(get_price_area($row['goods_id'],0,'promote_price',0,0,$_SESSION['area_rate_id']));//取地区促销价格
            			$row['promote_price_org'] =  $promote_price;
            			$row['promote_price'] =  price_format($promote_price);
            		}
            		$row['shop_price_formated'] = price_format($row['shop_price']);
            	}
            }
   
        /* 处理商品水印图片 */
        $watermark_img = '';
        
        if (isset($promote_price)&&$promote_price != 0)
        {
            $watermark_img = "watermark_promote";
        }
        elseif (isset($row['is_new'])&&$row['is_new'] != 0)
        {
            $watermark_img = "watermark_new";
        }
        elseif (isset($row['is_best'])&&$row['is_best'] != 0)
        {
            $watermark_img = "watermark_best";
        }
        elseif (isset($row['is_hot'])&&$row['is_hot'] != 0)
        {
            $watermark_img = 'watermark_hot';
        }

        if (isset($watermark_img)&&$watermark_img != '')
        {
            $row['watermark_img'] =  $watermark_img;
        }
       
        if(isset($row['goods_name_en'])&&$row['goods_name_en']!=''&&$lang_s!='zh-tw')
		{
			$row['goods_name'] = $row['goods_name_en'];
		}else 
		{
			$row['goods_name_en'] =$row['goods_name'];
		}
		
		if(isset($row['goods_desc_en'])&&$row['goods_desc_en']!=''&&$lang_s!='zh-tw')
		{
			$row['goods_desc'] = $row['goods_desc_en'];
		}else 
		{
			$row['goods_desc'] =$row['goods_desc'];
		}
		
		if(isset($row['goods_brief_en'])&&$row['goods_brief_en']!=''&&$lang_s!='zh-tw')
		{
			$row['goods_brief'] = $row['goods_brief_en'];
		}else 
		{
			$row['goods_brief'] =$row['goods_brief'];
		}
        
        /* 修正重量显示 */
		if(isset($row['goods_weight']))
		{
        $row['goods_weight']  = (intval($row['goods_weight']) > 0) ?
            $row['goods_weight'] . $GLOBALS['_LANG']['kilogram'] :
            ($row['goods_weight'] * 1000) . $GLOBALS['_LANG']['gram'];
		}
        /* 修正上架时间显示 */
		if(isset($row['add_time']))
        $row['add_time']      = local_date($GLOBALS['_CFG']['date_format'], $row['add_time']);
        $row['shop_price_formated_c'] = price_format(0);
        $row['shop_price_formated_cc'] = 0;
        /* 促销时间倒计时 */
        $time = gmtime();
        if (isset($row['promote_end_date'])&&isset($row['promote_start_date'])&&$time >= $row['promote_start_date'] && $time <= $row['promote_end_date'])
        {
        	if($promote_price>0)
        	{
        		if($dl_pd==1&&$row['dl_goods']==1)
        		{
        			$row['shop_price_formated'] = 'HKD $ '.$promote_price;
        			$row['shop_price_formated_c'] = 'HKD $ '.$row['shop_price'];
        			$row['shop_price_formated_cc'] = $row['shop_price'];
        		}else 
        		{
        			$row['shop_price_formated'] = price_format($promote_price);
        			$row['shop_price_formated_c'] = price_format($row['shop_price']);
        			$row['shop_price_formated_cc'] = $row['shop_price'];
        		}
        	} 
        	$row['gmt_end_time']  = $row['promote_end_date'];
        }
        else
        {
            $row['gmt_end_time'] = 0;
        }

        /* 是否显示商品库存数量 */
        if(isset($_SESSION['yuming'])&&$_SESSION['yuming']){
            $sql="select sum(product_number) from ".$GLOBALS['ecs']->table('products')." where goods_id =".$goods_id." and areaid =".$_SESSION['yuming'];
            $row['goods_number'] = $GLOBALS['db']->getOne($sql);
        }
        $row['goods_number']  = ($GLOBALS['_CFG']['use_storage'] == 1) ? $row['goods_number'] : '';

        /* 修正积分：转换为可使用多少积分（原来是可以使用多少钱的积分） */
        $row['integral']      = $GLOBALS['_CFG']['integral_scale'] ? round($row['integral'] * 100 / $GLOBALS['_CFG']['integral_scale']) : 0;

        /* 修正优惠券 */
		if(isset($row['bonus_money']))
        $row['bonus_money']   = ($row['bonus_money'] == 0) ? 0 : price_format($row['bonus_money'], false);

        /* 修正商品图片 */
		if(isset($row['goods_img']))
        $row['goods_img']   = get_image_path($goods_id, $row['goods_img']);
		if(isset($row['cm_img']))
        $row['cm_img']   = $row['cm_img'];
		if(isset($row['goods_thumb']))
        $row['goods_thumb'] = get_image_path($goods_id, $row['goods_thumb'], true);
    
        return $row;
    }
    else
    {
        return false;
    }
}
/**
 * 获得商品的详细信息
 *
 * @access  public
 * @param   integer     $goods_id
 * @return  void
 */
function get_goods_info_app($goods_id,$rate_areaid,$app_user_rank,$app_discount,$lang_s = 'zh-tw')
{
	if($_SESSION['area_rate_id']>0){
		$where .= " and g.area_shop_price like '%".$rate_areaid."%' "; //显示该地区价格
	}
	$time = gmtime();
	$sql = 'SELECT g.*, c.measure_unit, b.brand_id, b.brand_name AS goods_brand, m.type_money AS bonus_money, ' .
			'IFNULL(AVG(r.comment_rank), 0) AS comment_rank, ' .
			"IFNULL(mp.user_price, g.shop_price * '$app_discount') AS rank_price " .
			'FROM ' . $GLOBALS['ecs']->table('goods') . ' AS g ' .
			'LEFT JOIN ' . $GLOBALS['ecs']->table('category') . ' AS c ON g.cat_id = c.cat_id ' .
			'LEFT JOIN ' . $GLOBALS['ecs']->table('brand') . ' AS b ON g.brand_id = b.brand_id ' .
			'LEFT JOIN ' . $GLOBALS['ecs']->table('comment') . ' AS r '.
			'ON r.id_value = g.goods_id AND comment_type = 0 AND r.parent_id = 0 AND r.status = 1 ' .
			'LEFT JOIN ' . $GLOBALS['ecs']->table('bonus_type') . ' AS m ' .
			"ON g.bonus_type_id = m.type_id AND m.send_start_date <= '$time' AND m.send_end_date >= '$time'" .
			" LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
			"ON mp.goods_id = g.goods_id AND mp.user_rank = '$app_user_rank' ".
			"WHERE g.goods_id = '$goods_id' AND g.is_delete = 0 and g.is_on_sale=1 " .$where.
			"GROUP BY g.goods_id";

	$row = $GLOBALS['db']->getRow($sql);

	if ($row !== false)
	{
		/* 用户评论级别取整 */
		$row['comment_rank']  = ceil($row['comment_rank']) == 0 ? 5 : ceil($row['comment_rank']);

		/* 获得商品的销售价格 */

		if($rate_areaid > 0)
		{
			$shop_price_rate = get_price_area($row['goods_id'],0,'shop_price',0,0,$rate_areaid);//取地区价格
			$row['shop_price_formated']   = price_format_app($shop_price_rate,$rate_areaid);
			$market_price_rate = get_price_area($row['goods_id'],0,'market_price',0,0,$rate_areaid);
			$row['market_price'] = price_format_app($market_price_rate,$rate_areaid);
		}else
		{
			$row['market_price']        = price_format_app($row['market_price'],$rate_areaid);
			$row['shop_price_formated'] = price_format_app($row['shop_price'],$rate_areaid);
		}


		/* 修正促销价格 */

		$promote_price = bargain_price($row['promote_price'], $row['promote_start_date'], $row['promote_end_date']);
		if($promote_price > 0)
		{
			//$_SESSION['area_rate_id']

			if($_SESSION['area_rate_id'] > 0)
			{
				$promote_price = floatval(get_price_area($row['goods_id'],0,'promote_price',0,0,$rate_areaid));//取地区促销价格
			}
		}
		 
		/* 处理商品水印图片 */
		$watermark_img = '';

		if ($promote_price != 0)
		{
			$watermark_img = "watermark_promote";
		}
		elseif ($row['is_new'] != 0)
		{
			$watermark_img = "watermark_new";
		}
		elseif ($row['is_best'] != 0)
		{
			$watermark_img = "watermark_best";
		}
		elseif ($row['is_hot'] != 0)
		{
			$watermark_img = 'watermark_hot';
		}

		if ($watermark_img != '')
		{
			$row['watermark_img'] =  $watermark_img;
		}
		 
		$row['promote_price_org'] =  $promote_price;
		$row['promote_price'] =  price_format_app($promote_price,$rate_areaid);

		/* 修正重量显示 */
		$row['goods_weight']  = (intval($row['goods_weight']) > 0) ?
		$row['goods_weight'] . $GLOBALS['_LANG']['kilogram'] :
		($row['goods_weight'] * 1000) . $GLOBALS['_LANG']['gram'];

		/* 修正上架时间显示 */
		$row['add_time']      = local_date($GLOBALS['_CFG']['date_format'], $row['add_time']);
		$row['shop_price_formated_c'] = price_format_app(0,$rate_areaid);
		$row['shop_price_formated_cc'] = 0;
		/* 促销时间倒计时 */
		$time = gmtime();
		if ($time >= $row['promote_start_date'] && $time <= $row['promote_end_date'])
		{
			if($promote_price>0)
			{
				$row['shop_price_formated'] = price_format_app($promote_price,$rate_areaid);
				$row['shop_price_formated_c'] = price_format_app($row['shop_price'],$rate_areaid);
				$row['shop_price_formated_cc'] = $row['shop_price'];
			}
			$row['gmt_end_time']  = $row['promote_end_date'];
		}
		else
		{
			$row['gmt_end_time'] = 0;
		}

	
		$row['goods_number']  = ($GLOBALS['_CFG']['use_storage'] == 1) ? $row['goods_number'] : '';

		/* 修正积分：转换为可使用多少积分（原来是可以使用多少钱的积分） */
		$row['integral']      = $GLOBALS['_CFG']['integral_scale'] ? round($row['integral'] * 100 / $GLOBALS['_CFG']['integral_scale']) : 0;

		/* 修正优惠券 */
		$row['bonus_money']   = ($row['bonus_money'] == 0) ? 0 : price_format_app($row['bonus_money'],$rate_areaid, false);

		/* 修正商品图片 */
		$row['goods_img']   = get_image_path($goods_id, $row['goods_img']);

		$row['cm_img']   = $row['cm_img'];
		$row['goods_thumb'] = get_image_path($goods_id, $row['goods_thumb'], true);

		return $row;
	}
	else
	{
		return false;
	}
}
/**
 * 获得商品的属性和规格
 *
 * @access  public
 * @param   integer $goods_id
 * @return  array
 */
 function get_goods_properties($goods_id, $lang_s = 'zh-tw')
{
	if(isset($_SESSION['lang_s']))
	{
		$lang_s = $_SESSION['lang_s'];
	}
    /* ========== 第一步：根据语言获取对应的属性分组（中文/英文） ========== */
    if ($lang_s == 'zh-tw') {
        // 繁体中文：使用 attr_group
        $sql = "SELECT attr_group ".
                "FROM " . $GLOBALS['ecs']->table('goods_type') . " AS gt, " . $GLOBALS['ecs']->table('goods') . " AS g ".
                "WHERE g.goods_id='$goods_id' AND gt.cat_id=g.goods_type";
        $grp = $GLOBALS['db']->getOne($sql);
        $groups = array();
        if (!empty($grp)) {
            $groups = explode("\n", strtr($grp, "\r", ''));
        }
    } else {
        // 非繁体中文（如英文）：使用 attr_group_en
        $sql = "SELECT attr_group_en ".
                "FROM " . $GLOBALS['ecs']->table('goods_type') . " AS gt, " . $GLOBALS['ecs']->table('goods') . " AS g ".
                "WHERE g.goods_id='$goods_id' AND gt.cat_id=g.goods_type";
        $grp = $GLOBALS['db']->getOne($sql);
        $groups = array();
        if (!empty($grp)) {
            $groups = explode("\n", strtr($grp, "\r", ''));
        }
    }

    /* ========== 第二步：查询商品属性/规格，包含英文字段 ========== */
    $sql = "SELECT a.attr_id, a.attr_name, a.attr_name_en, a.attr_group, a.is_linked, a.attr_type, ".
                "g.goods_attr_id, g.attr_value, g.attr_value_en, g.attr_price " .
            'FROM ' . $GLOBALS['ecs']->table('goods_attr') . ' AS g ' .
            'LEFT JOIN ' . $GLOBALS['ecs']->table('attribute') . ' AS a ON a.attr_id = g.attr_id ' .
            "WHERE g.goods_id = '$goods_id' " .
            'ORDER BY a.attr_id, a.sort_order, g.attr_price, g.goods_attr_id';
   
    $res = $GLOBALS['db']->getAll($sql);

    /* ========== 第三步：初始化返回数组 ========== */
    $arr['pro'] = array();     // 属性
    $arr['spe'] = array();     // 规格
    $arr['lnk'] = array();     // 关联的属性

    /* ========== 第四步：遍历处理属性/规格，区分多语言 ========== */
    foreach ($res AS $row) {
        // 处理换行符（中英文都适用）
        $row['attr_value'] = str_replace("\n", '<br />', $row['attr_value']);
        $row['attr_value_en'] = str_replace("\n", '<br />', $row['attr_value_en'] ?? '');

        // ===== 处理「属性」（attr_type = 0）=====
        if ($row['attr_type'] == 0) {
            // 确定属性分组名称（多语言）
            $group_name = (isset($groups[$row['attr_group']])) ? $groups[$row['attr_group']] : ($lang_s == 'zh-tw' ? '屬性' : 'Attribute');
            
            // 处理属性名称（优先英文，无则用中文）
            $attr_name = $lang_s != 'zh-tw' && !empty($row['attr_name_en']) ? $row['attr_name_en'] : $row['attr_name'];
            
            // 处理属性值（优先英文，无则用中文）
            $attr_value = $lang_s != 'zh-tw' && !empty($row['attr_value_en']) ? $row['attr_value_en'] : $row['attr_value'];

            // 赋值到属性数组
            $arr['pro'][$group_name][$row['attr_id']]['name']  = $attr_name;
            $arr['pro'][$group_name][$row['attr_id']]['value'] = $attr_value;
        }
        // ===== 处理「规格」（attr_type != 0）=====
        else {
            // 处理规格名称（优先英文，无则用中文）
            $attr_name = $lang_s != 'zh-tw' && !empty($row['attr_name_en']) ? $row['attr_name_en'] : $row['attr_name'];
            
            // 处理规格值（优先英文，无则用中文）
            $attr_value = $lang_s != 'zh-tw' && !empty($row['attr_value_en']) ? $row['attr_value_en'] : $row['attr_value'];

            // 初始化规格数组（避免重复）
            if (!isset($arr['spe'][$row['attr_id']])) {
                $arr['spe'][$row['attr_id']] = array(
                    'attr_id'    => $row['attr_id'],
                    'attr_type'  => $row['attr_type'],
                    'name'       => $attr_name,
                    'values'     => array()
                );
            }

            // 追加规格值选项
            $arr['spe'][$row['attr_id']]['values'][] = array(
                'label'        => $attr_value,
                'price'        => $row['attr_price'],
                'format_price' => price_format(abs($row['attr_price']), false),
                'id'           => $row['goods_attr_id']
            );
        }

        // ===== 处理「关联属性」（is_linked = 1）=====
        if ($row['is_linked'] == 1) {
            // 关联属性也支持多语言
            $attr_name = $lang_s != 'zh-tw' && !empty($row['attr_name_en']) ? $row['attr_name_en'] : $row['attr_name'];
            $attr_value = $lang_s != 'zh-tw' && !empty($row['attr_value_en']) ? $row['attr_value_en'] : $row['attr_value'];

            $arr['lnk'][$row['attr_id']]['name']  = $attr_name;
            $arr['lnk'][$row['attr_id']]['value'] = $attr_value;
        }
    }

    return $arr;
}
function get_goods_properties_bak($goods_id,$lang_s = 'zh-tw')
{
    /* 对属性进行重新排序和分组 */
    $sql = "SELECT attr_group ".
            "FROM " . $GLOBALS['ecs']->table('goods_type') . " AS gt, " . $GLOBALS['ecs']->table('goods') . " AS g ".
            "WHERE g.goods_id='$goods_id' AND gt.cat_id=g.goods_type";
    $grp = $GLOBALS['db']->getOne($sql);

    if (!empty($grp))
    {
        $groups = explode("\n", strtr($grp, "\r", ''));
    }

    /* 获得商品的规格 */
    $sql = "SELECT a.attr_id, a.attr_name, a.attr_group, a.is_linked, a.attr_type, ".
                "g.goods_attr_id, g.attr_value, g.attr_price " .
            'FROM ' . $GLOBALS['ecs']->table('goods_attr') . ' AS g ' .
            'LEFT JOIN ' . $GLOBALS['ecs']->table('attribute') . ' AS a ON a.attr_id = g.attr_id ' .
            "WHERE g.goods_id = '$goods_id' " .
            'ORDER BY a.attr_id, a.sort_order, g.attr_price, g.goods_attr_id';
   
    $res = $GLOBALS['db']->getAll($sql);

    $arr['pro'] = array();     // 属性
    $arr['spe'] = array();     // 规格
    $arr['lnk'] = array();     // 关联的属性

    foreach ($res AS $row)
    {
        $row['attr_value'] = str_replace("\n", '<br />', $row['attr_value']);

        if ($row['attr_type'] == 0)
        {
            $group = (isset($groups[$row['attr_group']])) ? $groups[$row['attr_group']] : '屬性';

            $arr['pro'][$group][$row['attr_id']]['name']  = $row['attr_name'];
            $arr['pro'][$group][$row['attr_id']]['value'] = $row['attr_value'];
        }
        else
        {
        	$arr['spe'][$row['attr_id']]['attr_id'] = $row['attr_id'];
            $arr['spe'][$row['attr_id']]['attr_type'] = $row['attr_type'];
            $arr['spe'][$row['attr_id']]['name']     = $row['attr_name'];
            $arr['spe'][$row['attr_id']]['values'][] = array(
                                                        'label'        => $row['attr_value'],
                                                        'price'        => $row['attr_price'],
                                                        'format_price' => price_format(abs($row['attr_price']), false),
                                                        'id'           => $row['goods_attr_id']);
        }

        if ($row['is_linked'] == 1)
        {
            /* 如果该属性需要关联，先保存下来 */
            $arr['lnk'][$row['attr_id']]['name']  = $row['attr_name'];
            $arr['lnk'][$row['attr_id']]['value'] = $row['attr_value'];
        }
    }

    return $arr;
}

/**
 * 获得商品的属性和规格
 *
 * @access  public
 * @param   integer $goods_id
 * @return  array
 */
function get_goods_properties_search($goods_id,$lang_s = 'zh-tw')
{
	if($lang_s == 'zh-tw')
	{
    /* 对属性进行重新排序和分组 */
    $sql = "SELECT attr_group ".
            "FROM " . $GLOBALS['ecs']->table('goods_type') . " AS gt, " . $GLOBALS['ecs']->table('goods') . " AS g ".
            "WHERE g.goods_id='$goods_id' AND gt.cat_id=g.goods_type";
   
    $grp = $GLOBALS['db']->getOne($sql);

	$groups = array();
    if (!empty($grp))
    {
        $groups = explode("\n", strtr($grp, "\r", ''));
    }
	
	}else{
		/* 对属性进行重新排序和分组 */
    $sql = "SELECT attr_group_en ".
            "FROM " . $GLOBALS['ecs']->table('goods_type') . " AS gt, " . $GLOBALS['ecs']->table('goods') . " AS g ".
            "WHERE g.goods_id='$goods_id' AND gt.cat_id=g.goods_type";
   
    $grp = $GLOBALS['db']->getOne($sql);

	$groups = array();
    if (!empty($grp))
    {
        $groups = explode("\n", strtr($grp, "\r", ''));
    }
	}
	
    /* 获得商品的规格 */
    $sql = "SELECT a.attr_id, a.attr_name,a.attr_name_en, a.attr_group, a.is_linked, a.attr_type, ".
                "g.goods_attr_id, g.attr_value,g.attr_value_en, g.attr_price " .
            'FROM ' . $GLOBALS['ecs']->table('goods_attr') . ' AS g ' .
            'LEFT JOIN ' . $GLOBALS['ecs']->table('attribute') . ' AS a ON a.attr_id = g.attr_id ' .
            "WHERE g.goods_id = '$goods_id' " .
            'ORDER BY a.attr_id, a.sort_order, g.attr_price, g.goods_attr_id';
  
    $res = $GLOBALS['db']->getAll($sql);

    $arr = array();     // 规格

    foreach ($res AS $row)
    {
        $row['attr_value'] = str_replace("\n", '<br />', $row['attr_value']);

        if ($row['attr_type'] !== 0&&$lang_s != 'zh-tw')
        {
			
            $arr[$row['attr_id']]['group_name'] = $groups[$row['attr_group']];
            $arr[$row['attr_id']]['attr_id'] = $row['attr_id'];
            $arr[$row['attr_id']]['attr_type'] = $row['attr_type'];
			if(isset($row['attr_name_en']))
			{
				$arr[$row['attr_id']]['name']     = $row['attr_name_en'];
			}else
			{
				$arr[$row['attr_id']]['name']     = $row['attr_name'];
			}
            if(isset($row['attr_value_en']))
			{
				$arr[$row['attr_id']]['values'][] = array(
                                                        'label'        => $row['attr_value_en'],
                                                        'price'        => $row['attr_price'],
                                                        'format_price' => price_format(abs($row['attr_price']), false),
                                                        'id'           => $row['goods_attr_id']);
			}else
			{
				$arr[$row['attr_id']]['values'][] = array(
                                                        'label'        => $row['attr_value'],
                                                        'price'        => $row['attr_price'],
                                                        'format_price' => price_format(abs($row['attr_price']), false),
                                                        'id'           => $row['goods_attr_id']);
			}
            
        }else
		{
			
			$arr[$row['attr_id']]['group_name'] = $groups[$row['attr_group']];
            $arr[$row['attr_id']]['attr_id'] = $row['attr_id'];
            $arr[$row['attr_id']]['attr_type'] = $row['attr_type'];
            $arr[$row['attr_id']]['name']     = $row['attr_name'];
            $arr[$row['attr_id']]['values'][] = array(
                                                        'label'        => $row['attr_value'],
                                                        'price'        => $row['attr_price'],
                                                        'format_price' => price_format(abs($row['attr_price']), false),
                                                        'id'           => $row['goods_attr_id']);
		}
    }

    $arrs = array();
    //得到数据集之后重新讲数据排序
    foreach ($groups as $g => $gv){
        
        foreach($arr as $av){
            if($av['group_name'] == $gv){
            $arrs[$g]['group_name'] = $gv;
               $arrs[$g]['spe'][] = $av;
            }
        }
    }

    return $arrs;
}
/**
 * 获得商品的属性和规格
 *
 * @access  public
 * @param   integer $goods_id
 * @return  array
 */
function get_goods_properties_app($goods_id,$rate_areaid,$app_user_rank,$app_discount,$lang_s = 'zh-tw')
{
	/* 对属性进行重新排序和分组 */
	$sql = "SELECT attr_group ".
			"FROM " . $GLOBALS['ecs']->table('goods_type') . " AS gt, " . $GLOBALS['ecs']->table('goods') . " AS g ".
			"WHERE g.goods_id='$goods_id' AND gt.cat_id=g.goods_type";
	$grp = $GLOBALS['db']->getOne($sql);

	if (!empty($grp))
	{
		$groups = explode("\n", strtr($grp, "\r", ''));
	}

	/* 获得商品的规格 */
	$sql = "SELECT a.attr_id, a.attr_name, a.attr_group, a.is_linked, a.attr_type, ".
			"g.goods_attr_id, g.attr_value, g.attr_price " .
			'FROM ' . $GLOBALS['ecs']->table('goods_attr') . ' AS g ' .
			'LEFT JOIN ' . $GLOBALS['ecs']->table('attribute') . ' AS a ON a.attr_id = g.attr_id ' .
			"WHERE g.goods_id = '$goods_id' " .
			'ORDER BY a.attr_id, a.sort_order, g.attr_price, g.goods_attr_id';
	$res = $GLOBALS['db']->getAll($sql);

	$arr['pro'] = array();     // 属性
	$arr['spe'] = array();     // 规格
	$arr['lnk'] = array();     // 关联的属性

	foreach ($res AS $row)
	{
		$row['attr_value'] = str_replace("\n", '<br />', $row['attr_value']);

		if ($row['attr_type'] == 0)
		{
			$group = (isset($groups[$row['attr_group']])) ? $groups[$row['attr_group']] : $GLOBALS['_LANG']['goods_attr'];

			$arr['pro'][$group][$row['attr_id']]['name']  = $row['attr_name'];
			$arr['pro'][$group][$row['attr_id']]['value'] = $row['attr_value'];
		}
		else
		{
			$arr['spe'][$row['attr_id']]['attr_id'] = $row['attr_id'];
			$arr['spe'][$row['attr_id']]['attr_type'] = $row['attr_type'];
			$arr['spe'][$row['attr_id']]['name']     = $row['attr_name'];
			$arr['spe'][$row['attr_id']]['values'][] = array(
					'label'        => $row['attr_value'],
					'price'        => $row['attr_price'],
					'format_price' => price_format_app(abs($row['attr_price']), $rate_areaid,false),
					'id'           => $row['goods_attr_id']);
		}

		if ($row['is_linked'] == 1)
		{
			/* 如果该属性需要关联，先保存下来 */
			$arr['lnk'][$row['attr_id']]['name']  = $row['attr_name'];
			$arr['lnk'][$row['attr_id']]['value'] = $row['attr_value'];
		}
	}

	return $arr;
}
function get_goods_properties_two($goods_id,$oneattr=array(),$sattr_id='',$lang_s='zh-tw')
{
//var_dump($sattr_id);die;
if(isset($_SESSION['lang_s']))
	{
		$lang_s = $_SESSION['lang_s'];
	}
$kcsattr_id = $sattr_id;

	/* 对属性进行重新排序和分组 */
	$sql = "SELECT attr_group ".
			"FROM " . $GLOBALS['ecs']->table('goods_type') . " AS gt, " . $GLOBALS['ecs']->table('goods') . " AS g ".
			"WHERE g.goods_id='$goods_id' AND gt.cat_id=g.goods_type";
	
	$grp = $GLOBALS['db']->getOne($sql);

	if (!empty($grp))
	{
		$groups = explode("\n", strtr($grp, "\r", ''));
	}
	//判断直播商品
	$sql = "SELECT zb_goods FROM ". $GLOBALS['ecs']->table('goods') . " WHERE goods_id =".$goods_id;
	$pzhibo = $GLOBALS['db']->getOne($sql);
	/* 获得商品的规格 */
	$sql = "SELECT a.attr_id, a.attr_name, a.attr_name_en, a.attr_group, a.is_linked, a.attr_type, ".
			"g.goods_attr_id, g.attr_value, g.attr_value_en, g.attr_price,g.attr_desc " .
			'FROM ' . $GLOBALS['ecs']->table('goods_attr') . ' AS g ' .
			'LEFT JOIN ' . $GLOBALS['ecs']->table('attribute') . ' AS a ON a.attr_id = g.attr_id ' .
			"WHERE g.goods_id = '$goods_id' " .
			'ORDER BY a.attr_id,a.sort_order, g.order_by_id, g.attr_price, g.goods_attr_id';
	
	$res = $GLOBALS['db']->getAll($sql);
	$arr['pro'] = array();     // 属性
	$arr['spe'] = array();     // 规格
	$arr['lnk'] = array();     // 关联的属性

	$tsql = array();
	if($pzhibo)
	{
		$sqllbone = "SELECT goods_attr  FROM ".$GLOBALS['ecs']->table('products') ." WHERE    goods_id =".$goods_id." and zhibokucun>0 and areaid=0 and zhibokucun>0 and product_status =1 and goods_attr_status=1  limit 1";
	}else
	{
		$sqllbone = "SELECT goods_attr  FROM ".$GLOBALS['ecs']->table('products') ." WHERE    goods_id =".$goods_id." and areaid=0 and zhibokucun>0 and product_status =1 and goods_attr_status=1  limit 1";
	}
	
	
	$lbone = $GLOBALS['db']->getOne($sqllbone);
	$lbarray = explode('|', $lbone);
	
	

	$chu = array();
	foreach ($res AS $key=>$row)
	{
		$row['attr_value'] = str_replace("\n", '<br />', $row['attr_value']);

		if ($row['attr_type'] == 0)
		{
			$group = (isset($groups[$row['attr_group']])) ? $groups[$row['attr_group']] : $GLOBALS['_LANG']['goods_attr'];
			if($lang_s=='zh-en')
			{
				$arr['pro'][$group][$row['attr_id']]['name']  = $row['attr_name_en'];
			}else
			{
				$arr['pro'][$group][$row['attr_id']]['name']  = $row['attr_name'];
			}
			
			$arr['pro'][$group][$row['attr_id']]['value'] = $row['attr_value'];
		}
		else
		{
				
			if($row['attr_id'] == $res[0]['attr_id'])
			{
				if(empty($chu))
					$chu[] = $row['goods_attr_id'].'_'.$row['attr_id'];
			}
			$ttt = '';
			foreach ($lbarray as $lbv)
			{

				if($row['goods_attr_id'] == $lbv)
				{
					$tsql[$row['attr_id']] = '';//无序=
					$ttt = $row['attr_id'];
				}
			}
			$arr['spe'][$row['attr_id']]['attr_id'] = $row['attr_id'];
			$arr['spe'][$row['attr_id']]['attr_type'] = $row['attr_type'];
			
			if($lang_s=='zh-en')
			{
				$arr['spe'][$row['attr_id']]['name']     = $row['attr_name_en'];
				if(isset($row['attr_value_en'])&&$row['attr_value_en']!='')
				$row['attr_value'] = $row['attr_value_en'];
			}else
			{
				$arr['spe'][$row['attr_id']]['name']     = $row['attr_name'];
			}
			$arr['spe'][$row['attr_id']]['name_en']     = $row['attr_name_en'];
			$row['attr_price'] = get_price_area($goods_id,0,'attr_price',$row['goods_attr_id'],0,$_SESSION['area_rate_id']);
			$arr['spe'][$row['attr_id']]['values'][] = array(
					'label'        => $row['attr_value'].'<br/>'.$row['attr_desc'],
					'label_en'        => $row['attr_value_en'].'<br/>'.$row['attr_desc'],
					'price'        => $row['attr_price'],
					'format_price' => price_format(abs($row['attr_price']), false),
					'id'           => $row['goods_attr_id'],
			);


		}

		if ($row['is_linked'] == 1)
		{
			/* 如果该属性需要关联，先保存下来 */
			if($lang_s=='zh-en')
			{
				$arr['lnk'][$row['attr_id']]['name']  = $row['attr_name_en'];
			}else
			{
				$arr['lnk'][$row['attr_id']]['name']  = $row['attr_name'];
			}
			
			$arr['lnk'][$row['attr_id']]['value'] = $row['attr_value'];
		}
	}
	
	if(empty($sattr_id))
	{
		$sattr_id = $chu;
	}
	$znum = 0;

	foreach ($sattr_id as $sk=>$svv)
	{
		//过滤没有的组合
		if(!empty($svv))
		{
			$sa3 = explode('_', $svv);
			$tsql[$sa3[1]]=$sa3[0];
			$znum ++ ;
		}
	}
	$sa1 = $tsql;
	$xuanzcss = 0;
	$cid_kc = '';
	$zuihou = '';
	foreach ($arr['spe'] as $key=>$v)//全部组合
	{
		$zs = 0;
		foreach ($v['values'] as $k=>$vv)
		{
			
			$panduan = array();
			$panduansqlwhere="%";
			
			foreach ($tsql as $sakey =>$savalue)
			{
				if($savalue!=''&&$sakey == $key)
				{
					
					$panduan[$key] = 1;
					$tsql[$sakey] = $vv['id'];
				}
				else
				{
				
					if($sakey == $key)
					{
						$tsql[$sakey] = $vv['id'];
					}
				}
			}
			ksort($tsql);
			
			$pan_sql = 0;
			foreach ($tsql as $sqwhere)
			{
				$panduansqlwhere = $panduansqlwhere.$sqwhere.'%';
				if(empty($sqwhere))
				{
					$pan_sql = $pan_sql+1;
				}
			}
			
			$tsql = $sa1;
				
			if(isset($panduan[$key])&&$panduan[$key] == 1)
			{
				
				$arr['spe'][$key]['values'][$k]['xianshi'] = 1;//同类型设置为显示
				$arr['spe'][$key]['values'][$k]['css'] = 0;
				if($vv['id'] == $tsql[$key])
				{
					$cid_kc = $cid_kc.$arr['spe'][$key]['values'][$k]['id'].'|';
					$arr['spe'][$key]['values'][$k]['css'] = 1;
					$xuanzcss ++;
				}
				if($pan_sql <>2)
				{
					if($pzhibo)
					{
					$sqlt = "SELECT product_id FROM ".$GLOBALS['ecs']->table('products').
					"  WHERE goods_id =". $goods_id."  and goods_attr_status=1 and areaid=0 and zhibokucun>0 and  product_status =1   and  goods_attr like '".$panduansqlwhere."' limit 1";
					}else
					{
					$sqlt = "SELECT product_id FROM ".$GLOBALS['ecs']->table('products').
					"  WHERE goods_id =". $goods_id."  and goods_attr_status=1 and areaid=0  and  product_status =1   and  goods_attr like '".$panduansqlwhere."' limit 1";
						
					}
					$rest = $GLOBALS['db']->getOne($sqlt);
					if(!empty($rest))
					{
					}else
					{
						$arr['spe'][$key]['values'][$k]['xianshi'] = 0;
					}
				}
			}else
			{
				$arr['spe'][$key]['values'][$k]['css'] = 0;
				if($pzhibo)
				{
					$sqlt = "SELECT product_id FROM ".$GLOBALS['ecs']->table('products').
						"  WHERE goods_id =". $goods_id."  and goods_attr_status=1 and areaid=0 and zhibokucun>0 and  product_status =1    and  goods_attr like '".$panduansqlwhere."' limit 1";
				}else
				{
					$sqlt = "SELECT product_id FROM ".$GLOBALS['ecs']->table('products').
						"  WHERE goods_id =". $goods_id."  and goods_attr_status=1 and areaid=0  and  product_status =1    and  goods_attr like '".$panduansqlwhere."' limit 1";
				}
			
				$rest = $GLOBALS['db']->getOne($sqlt);
				if(!empty($rest))
				{
					
					$zs++;
					if($zs == 1)
					{
						//加默认选择的条件-----------------------------------------------
						$cid_kc = $cid_kc.$arr['spe'][$key]['values'][$k]['id'].'|';
						$zuihou = $arr['spe'][$key]['values'][$k]['id'];
						$arr['spe'][$key]['values'][$k]['css'] = 1;
						$sa1[$key] = $vv['id'];
						$xuanzcss ++;
					}
					
					$arr['spe'][$key]['values'][$k]['xianshi'] = 1;
				}else
				{
					
					$arr['spe'][$key]['values'][$k]['xianshi'] = 0;
				}
			}
				
		}
		$tsql = $sa1;

	}

$cid_kc = substr($cid_kc,0,strlen($cid_kc)-1);


 
	if(count($tsql) == $znum)
	{
		$arr['qing'] =1;
	}else
	{
		$arr['qing'] =0;
	}
	if(count($tsql) == $xuanzcss)
	{
		$arr['xuanzcss'] = 1 ;
	}else
	{
		$arr['xuanzcss'] = 0 ;
	}

	return $arr;
}

/**
 * 批量生成商品规格（供分类列表快速渲染用）
 *
 * 说明：
 * - 不改动原 get_goods_properties_two()（详情页/其它页面继续用原逻辑）
 * - 这里仅输出 attrs_inner.lbi 需要的结构：按 attr_id 分组的 spe（specification）
 * - xianshi：该规格值在任一有库存的 SKU 中出现则为 1，否则 0
 * - css：默认选中值（取该商品第一条可用 SKU 的 goods_attr 组合）
 */
function get_goods_properties_two_batch($goods_ids, $lang_s = 'zh-tw', $area_rate_id = 0)
{
    if (!is_array($goods_ids) || empty($goods_ids)) {
        return array();
    }

    // 规范化 goods_id 列表
    $ids = array();
    foreach ($goods_ids as $gid) {
        $gid = intval($gid);
        if ($gid > 0) $ids[] = $gid;
    }
    $ids = array_values(array_unique($ids));
    if (empty($ids)) return array();

    if (isset($_SESSION['lang_s']) && $_SESSION['lang_s'] !== '') {
        $lang_s = $_SESSION['lang_s'];
    }

    $result = array(); // goods_id => spe

    // 1) 取每个 goods_id 的“默认 SKU 组合”（用于 css 选中）
    // 取第一条可用 SKU：areaid=0 + 上架 + 属性可用 + 库存字段（优先 product_number，其次 zhibokucun）
    $sql_default = "SELECT p.goods_id, p.goods_attr
        FROM " . $GLOBALS['ecs']->table('products') . " AS p
        INNER JOIN (
            SELECT goods_id, MIN(product_id) AS min_pid
            FROM " . $GLOBALS['ecs']->table('products') . "
            WHERE goods_id " . db_create_in($ids) . "
              AND areaid = 0
              AND product_status = 1
              AND goods_attr_status = 1
              AND (product_number > 0 OR zhibokucun > 0 OR kc_number > 0)
            GROUP BY goods_id
        ) AS x ON x.goods_id = p.goods_id AND x.min_pid = p.product_id";

    $default_rows = $GLOBALS['db']->getAll($sql_default);
    $default_attr_ids = array(); // goods_id => [goods_attr_id => true]
    foreach ($default_rows as $r) {
        $gid = intval($r['goods_id']);
        $default_attr_ids[$gid] = array();
        $ga = (string)$r['goods_attr'];
        if ($ga !== '') {
            $parts = explode('|', $ga);
            foreach ($parts as $p) {
                $id = intval($p);
                if ($id > 0) $default_attr_ids[$gid][$id] = true;
            }
        }
    }

    // 2) 取每个 goods_id 在“任一有库存 SKU”出现过的 goods_attr_id（用于 xianshi 可选）
    $sql_products = "SELECT goods_id, goods_attr
        FROM " . $GLOBALS['ecs']->table('products') . "
        WHERE goods_id " . db_create_in($ids) . "
          AND areaid = 0
          AND product_status = 1
          AND goods_attr_status = 1
          AND (product_number > 0 OR zhibokucun > 0 OR kc_number > 0)";
    $prod_rows = $GLOBALS['db']->getAll($sql_products);
    $available_attr_ids = array(); // goods_id => [goods_attr_id => true]
    foreach ($prod_rows as $r) {
        $gid = intval($r['goods_id']);
        if (!isset($available_attr_ids[$gid])) $available_attr_ids[$gid] = array();
        $ga = (string)$r['goods_attr'];
        if ($ga === '') continue;
        $parts = explode('|', $ga);
        foreach ($parts as $p) {
            $id = intval($p);
            if ($id > 0) $available_attr_ids[$gid][$id] = true;
        }
    }

    // 3) 一次性取 goods_attr + attribute（只取规格 attr_type != 0）
    $sql_attr = "SELECT g.goods_id, a.attr_id, a.attr_name, a.attr_name_en, a.attr_type,
                        g.goods_attr_id, g.attr_value, g.attr_value_en, g.attr_desc
                 FROM " . $GLOBALS['ecs']->table('goods_attr') . " AS g
                 LEFT JOIN " . $GLOBALS['ecs']->table('attribute') . " AS a ON a.attr_id = g.attr_id
                 WHERE g.goods_id " . db_create_in($ids) . "
                 ORDER BY g.goods_id, a.attr_id, a.sort_order, g.order_by_id, g.attr_price, g.goods_attr_id";
    $attr_rows = $GLOBALS['db']->getAll($sql_attr);

    foreach ($attr_rows as $row) {
        $gid = intval($row['goods_id']);
        $attr_type = isset($row['attr_type']) ? intval($row['attr_type']) : 0;
        if ($attr_type === 0) {
            continue; // 分类列表只需要规格
        }

        $attr_id = intval($row['attr_id']);
        $goods_attr_id = intval($row['goods_attr_id']);

        if (!isset($result[$gid])) $result[$gid] = array();
        if (!isset($result[$gid][$attr_id])) {
            $name = $row['attr_name'];
            if ($lang_s !== 'zh-tw' && !empty($row['attr_name_en'])) {
                $name = $row['attr_name_en'];
            }
            $result[$gid][$attr_id] = array(
                'attr_id' => $attr_id,
                'attr_type' => $attr_type,
                'name' => $name,
                'values' => array(),
            );
        }

        $value_label = $row['attr_value'];
        if ($lang_s !== 'zh-tw' && !empty($row['attr_value_en'])) {
            $value_label = $row['attr_value_en'];
        }
        $desc = isset($row['attr_desc']) ? trim((string)$row['attr_desc']) : '';
        if ($desc !== '') {
            $value_label .= '<br/>' . $desc;
        }

        $is_selected = isset($default_attr_ids[$gid]) && isset($default_attr_ids[$gid][$goods_attr_id]) ? 1 : 0;
        $is_available = isset($available_attr_ids[$gid]) && isset($available_attr_ids[$gid][$goods_attr_id]) ? 1 : 0;

        $result[$gid][$attr_id]['values'][] = array(
            'label' => $value_label,
            'id' => $goods_attr_id,
            'css' => $is_selected,
            'xianshi' => $is_available ? 1 : 0,
        );
    }

    // 确保每个 goods_id 都有 key（没规格就给空数组）
    $out = array();
    foreach ($ids as $gid) {
        $out[$gid] = isset($result[$gid]) ? $result[$gid] : array();
    }
    return $out;
}

/**
 * 批量取得商品相册图片 URL（供列表页使用，避免每商品一次查询）
 *
 * @param array $goods_ids
 * @return array goods_id => [img_url, img_url, ...]
 */
function get_goods_gallery_urls_batch($goods_ids)
{
    if (!is_array($goods_ids) || empty($goods_ids)) {
        return array();
    }

    $ids = array();
    foreach ($goods_ids as $gid) {
        $gid = intval($gid);
        if ($gid > 0) $ids[] = $gid;
    }
    $ids = array_values(array_unique($ids));
    if (empty($ids)) return array();

    $sql = "SELECT goods_id, img_url
            FROM " . $GLOBALS['ecs']->table('goods_gallery') . "
            WHERE goods_id " . db_create_in($ids) . "
            ORDER BY goods_id, img_id";
    $rows = $GLOBALS['db']->getAll($sql);

    $map = array();
    foreach ($ids as $gid) {
        $map[$gid] = array();
    }
    foreach ($rows as $r) {
        $gid = intval($r['goods_id']);
        $url = isset($r['img_url']) ? trim((string)$r['img_url']) : '';
        if ($gid > 0 && $url !== '') {
            $map[$gid][] = $url;
        }
    }

    return $map;
}



/**
 * 获得属性相同的商品
 *
 * @access  public
 * @param   array   $attr   // 包含了属性名称,ID的数组
 * @return  array
 */
function get_same_attribute_goods($attr)
{
    $lnk = array();

    if (!empty($attr))
    {
        foreach ($attr['lnk'] AS $key => $val)
        {
            $lnk[$key]['title'] = sprintf($GLOBALS['_LANG']['same_attrbiute_goods'], $val['name'], $val['value']);

            /* 查找符合条件的商品 */
            $sql = 'SELECT g.goods_id, g.goods_name, g.goods_thumb, g.goods_img, g.shop_price AS org_price, ' .
                        "IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS shop_price, ".
                        'g.market_price, g.promote_price, g.promote_start_date, g.promote_end_date ' .
                    'FROM ' . $GLOBALS['ecs']->table('goods') . ' AS g ' .
                    'LEFT JOIN ' . $GLOBALS['ecs']->table('goods_attr') . ' as a ON g.goods_id = a.goods_id ' .
                    "LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
                        "ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' ".
                    "WHERE a.attr_id = '$key' AND g.is_on_sale=1 AND a.attr_value = '$val[value]' AND g.goods_id <> '$_REQUEST[id]' " .
                    'LIMIT ' . $GLOBALS['_CFG']['attr_related_number'];
            $res = $GLOBALS['db']->getAll($sql);

            foreach ($res AS $row)
            {
                $lnk[$key]['goods'][$row['goods_id']]['goods_id']      = $row['goods_id'];
                $lnk[$key]['goods'][$row['goods_id']]['goods_name']    = $row['goods_name'];
                $lnk[$key]['goods'][$row['goods_id']]['short_name']    = $GLOBALS['_CFG']['goods_name_length'] > 0 ?
                    sub_str($row['goods_name'], $GLOBALS['_CFG']['goods_name_length']) : $row['goods_name'];
                $lnk[$key]['goods'][$row['goods_id']]['goods_thumb']     = (empty($row['goods_thumb'])) ? $GLOBALS['_CFG']['no_picture'] : $row['goods_thumb'];
                $lnk[$key]['goods'][$row['goods_id']]['market_price']  = price_format($row['market_price']);
                $lnk[$key]['goods'][$row['goods_id']]['shop_price']    = price_format($row['shop_price']);
                $lnk[$key]['goods'][$row['goods_id']]['promote_price'] = bargain_price($row['promote_price'],
                    $row['promote_start_date'], $row['promote_end_date']);
                $lnk[$key]['goods'][$row['goods_id']]['url']           = build_uri('goods', array('gid' => $row['goods_id']), $row['goods_name']);
            }
        }
    }

    return $lnk;
}

/**
 * 获得指定商品的相册
 *
 * @access  public
 * @param   integer     $goods_id
 * @return  array
 */
function get_goods_gallery($goods_id)
{
    $sql = 'SELECT img_id, img_url,img_url_webp, thumb_url,thumb_url_webp, img_desc,img_original,attr_value_id,img_desc,order_by,alt_desc,alt_desc_en' .
        ' FROM ' . $GLOBALS['ecs']->table('goods_gallery') .
        " WHERE goods_id = '$goods_id' order by order_by asc LIMIT " . $GLOBALS['_CFG']['goods_gallery_number'];
    
    $row = $GLOBALS['db']->getAll($sql);
    /* 格式化相册图片路径 */
    foreach($row as $key => $gallery_img)
    {
        $row[$key]['img_url'] = get_image_path($goods_id, $gallery_img['img_url'], false, 'gallery');
        $row[$key]['img_original'] = get_image_path($goods_id, $gallery_img['img_original'], false, 'gallery');
        $row[$key]['thumb_url'] = get_image_path($goods_id, $gallery_img['thumb_url'], true, 'gallery');
        if (strpos ( $row[$key]['thumb_url'], '.com' ))
        {
        	$row[$key]['thumb_url_t'] =1;
        }else
        {
        	$row[$key]['thumb_url_t'] =0;
        	//$row['goods_thumb'] = '/lanmiu/'.$row['goods_thumb'];
        }
    }
    return $row;
}

/**
 * 获得指定商品的相册
 *
 * @access  public
 * @param   integer     $goods_id
 * @return  array
 */
function get_goods_gallery_app($goods_id)
{
    $sql = 'SELECT img_id, img_url, thumb_url, img_desc,img_original' .
        ' FROM ' . $GLOBALS['ecs']->table('goods_gallery') .
        " WHERE goods_id = '$goods_id' order by order_by desc LIMIT " . $GLOBALS['_CFG']['goods_gallery_number'];
    $row = $GLOBALS['db']->getAll($sql);
    /* 格式化相册图片路径 */
    foreach($row as $key => $gallery_img)
    {
        $row[$key]['img_url'] = get_image_path_app($goods_id, $gallery_img['img_url'], false, 'gallery');
        $row[$key]['img_original'] = get_image_path_app($goods_id, $gallery_img['img_original'], false, 'gallery');
        $row[$key]['thumb_url'] = get_image_path_app($goods_id, $gallery_img['thumb_url'], true, 'gallery');
        if (strpos ( $row[$key]['thumb_url'], '.com' ))
        {
            $row[$key]['thumb_url_t'] =1;
        }else
        {
            $row[$key]['thumb_url_t'] =0;
            //$row['goods_thumb'] = '/lanmiu/'.$row['goods_thumb'];
        }
    }
    return $row;
}

/**
 * 获得指定分类下的商品
 *
 * @access  public
 * @param   integer     $cat_id     分类ID
 * @param   integer     $num        数量
 * @param   string      $from       来自web/wap的调用
 * @param   string      $order_rule 指定商品排序规则
 * @return  array
 */
function assign_cat_goods($cat_id, $num = 0, $from = 'web', $order_rule = '')
{
    $children = get_children($cat_id);

    $sql = 'SELECT g.goods_id, g.goods_name, g.market_price,g.is_shipping, g.shop_price AS org_price, ' .
                "IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS shop_price, ".
               'g.promote_price, promote_start_date, promote_end_date, g.goods_brief, g.goods_thumb, g.goods_img ' .
            "FROM " . $GLOBALS['ecs']->table('goods') . ' AS g '.
            "LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
                    "ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' ".
            'WHERE g.is_on_sale = 1 AND g.is_alone_sale = 1 AND '.
                'g.is_delete = 0 AND (' . $children . 'OR ' . get_extension_goods($children) . ') ';

    $order_rule = empty($order_rule) ? 'ORDER BY g.sort_order, g.goods_id DESC' : $order_rule;
    $sql .= $order_rule;
    if ($num > 0)
    {
        $sql .= ' LIMIT ' . $num;
    }
    $res = $GLOBALS['db']->getAll($sql);

    $goods = array();
    foreach ($res AS $idx => $row)
    {
        if ($row['promote_price'] > 0)
        {
            $promote_price = bargain_price($row['promote_price'], $row['promote_start_date'], $row['promote_end_date']);
            if($promote_price)
            {
            	$promote_price = get_price_area($row['goods_id'],0,'promote_price',0,0,$_SESSION['area_rate_id']);
            }
            $goods[$idx]['promote_price'] = $promote_price > 0 ? price_format($promote_price) : '';
        }
        else
        {
            $goods[$idx]['promote_price'] = '';
        }
        $goods[$idx]['is_shipping']           = $row['is_shipping'];
        $goods[$idx]['id']           = $row['goods_id'];
        $goods[$idx]['name']         = $row['goods_name'];
        $goods[$idx]['brief']        = $row['goods_brief'];
        $row['market_price'] = get_price_area($row['goods_id'],0,'market_price',0,0,$_SESSION['area_rate_id']);
        $row['shop_price'] = get_price_area($row['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']);
        $goods[$idx]['market_price'] = price_format($row['market_price']);
        $goods[$idx]['short_name']   = $GLOBALS['_CFG']['goods_name_length'] > 0 ?
                                        sub_str($row['goods_name'], $GLOBALS['_CFG']['goods_name_length']) : $row['goods_name'];
        $goods[$idx]['shop_price']   = price_format($row['shop_price']);
        $goods[$idx]['thumb']        = get_image_path($row['goods_id'], $row['goods_thumb'], true);
        $goods[$idx]['goods_img']    = get_image_path($row['goods_id'], $row['goods_img']);
        $goods[$idx]['url']          = build_uri('goods', array('gid' => $row['goods_id']), $row['goods_name']);
    }

    if ($from == 'web')
    {
        $GLOBALS['smarty']->assign('cat_goods_' . $cat_id, $goods);
    }
    elseif ($from == 'wap')
    {
        $cat['goods'] = $goods;
    }

    /* 分类信息 */
    $sql = 'SELECT cat_name FROM ' . $GLOBALS['ecs']->table('category') . " WHERE cat_id = '$cat_id'";
    $cat['name'] = $GLOBALS['db']->getOne($sql);
    $cat['url']  = build_uri('category', array('cid' => $cat_id), $cat['name']);
    $cat['id']   = $cat_id;

    return $cat;
}


/**
 * 获得指定分类下的商品
 *
 * @access  public
 * @param   integer     $cat_id     分类ID
 * @param   integer     $num        数量
 * @param   string      $from       来自web/wap的调用
 * @param   string      $order_rule 指定商品排序规则
 * @param   array       $brand_id
 * @return  array
 */
function assign_cat_goods_t($cat_id, $num = 0, $from = 'web',$rate=4, $order_rule = '',$brand_id='',$lang_s = 'zh-tw')
{
    $children = get_children1($cat_id);
	
	$sql = 'SELECT g.goods_id, g.brand_id,g.goods_name_style,g.volume_start_date,g.volume_end_date,g.dl_goods,g.goods_name_en, g.goods_name, g.market_price,g.is_shipping, g.shop_price AS org_price, ' .
			"IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS shop_price, ".
			'g.promote_price, promote_start_date, promote_end_date, g.goods_brief, g.goods_thumb, g.goods_img ' .
			"FROM " . $GLOBALS['ecs']->table('goods') . ' AS g '.
			"LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
			"ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' ".
			'WHERE g.is_on_sale = 1 AND g.is_alone_sale = 1 AND '.
			'g.is_delete = 0  AND (' . $children . 'OR ' . get_extension_goods($children) . ') ';

	/*if($brand_id > 0){
	 $sql .= 'AND g.brand_id = "'. $brand_id .'"';
	}*/

	$order_rule =  'ORDER BY  RAND() ' ;
	$sql .= $order_rule;
	if ($num > 0)
	{
		$sql .= ' LIMIT ' . $num;
	}
	
	$res = $GLOBALS['db']->getAll($sql);

	$goods = array();
	$brand_id_list = array();
	foreach ($res AS $idx => $row)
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
						 
						$goods[$idx]['promote_price'] = $promote_price_rate > 0 ? price_format($promote_price_rate,true,$rate) : '';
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
		$p_price = get_goods_price_small($row['goods_id']);
		$market_price = get_price_area($row['goods_id'],0,'market_price',0,0,$rate);
		if($market_price)
		{
			
		}else 
		{
			
			$market_price = get_price_area($row['goods_id'],0,'shop_price',0,0,$rate);
		}
		$goods[$idx]['market_price'] = price_format($market_price,true,$rate);

		
		 
		if($dl_pd==1&&$dl_goods==1)
		{
			$goods[$idx]['rate_price_format'] = 'HKD $ ';
		}else {
			$goods[$idx]['rate_price_format'] = $_SESSION['area_rate_code']."  $ ";
		}
		if(empty($p_price)||$p_price==0){
			$goods[$idx]['min_price'] = price_format(get_price_area($row['goods_id'],0,'shop_price',0,0,$rate),true,$rate);
		}else{
			$goods[$idx]['min_price'] = price_format($p_price,true,$rate);
		}

		$goods[$idx]['id']           = $row['goods_id'];
		$goods[$idx]['name']         = $row['goods_name'];
		
		$goods[$idx]['brief']        = $row['goods_brief'];
		$goods[$idx]['brand_name']   = isset($goods_data['brand'][$row['goods_id']]) ? $goods_data['brand'][$row['goods_id']] : '';
		$goods[$idx]['goods_style_name']   = add_style($row['goods_name'],$row['goods_name_style']);
		$goods[$idx]['short_name']   = $GLOBALS['_CFG']['goods_name_length'] > 0 ?
		sub_str($row['goods_name'], $GLOBALS['_CFG']['goods_name_length']) : $row['goods_name'];
		
		if(isset( $row['goods_name_en'])&&$row['goods_name_en']!=''&&$lang_s != 'zh-tw')
		{
			$goods[$idx]['name']         = $row['goods_name_en'];
			$goods[$idx]['short_style_name']   = $row['goods_name_en'];
		}else
		{
			$goods[$idx]['name_en'] = $row['goods_name'];
			$goods[$idx]['short_style_name']   = add_style($goods[$idx]['short_name'],$row['goods_name_style']);
		}
		if($rate > 0)
		{
			 
			 
			if($dl_pd==1&&$dl_goods==1)
			{
				$shop_price_rate = get_price_area($row['goods_id'],0,'shop_price',0,0,4);//取地区促销价格
			}else
			{
				$shop_price_rate = get_price_area($row['goods_id'],0,'shop_price',0,0,$rate);//取地区促销价格
			}
			$goods[$idx]['shop_price']   = price_format($shop_price_rate,true,$rate);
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
						if($lang_s != 'zh-tw')
						{
							$goods[$idx]['shop_price_mes']   = $goods_list_num['num'].'pieces in total';
							$goods[$idx]['shop_price_mes_price'] = 'HKD $'.$shop_price_rate1;
						}else
						{
							$goods[$idx]['shop_price_mes']   = '滿'.$goods_list_num['num'].'件';
							$goods[$idx]['shop_price_mes_price'] = 'HKD $'.$shop_price_rate1;
						}
						
					}
					//
				}else
				{
					$goods[$idx]['shop_price']   = price_format($shop_price_rate,true,$rate);
					if($pan_s>0)
					{
						if($lang_s != 'zh-tw')
						{
							$goods[$idx]['shop_price_mes']   = $goods_list_num['num'].'pieces in total';
						
						}else
						{
						$goods[$idx]['shop_price_mes']   = '滿'.$goods_list_num['num'].'件';
							
						}
						//$goods[$idx]['shop_price_mes']   = '滿'.$goods_list_num['num'].'件，立刻優惠至'.price_format1($shop_price_rate,true,$rate).'件';
						$goods[$idx]['shop_price_mes_price'] = price_format($shop_price_rate1,true,$rate);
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
						if($lang_s != 'zh-tw')
						{
							$goods[$idx]['promotion_type']['act_name'] = $p_type[0]['act_name_en']; //参加的活动
						
						}else
						{
							$goods[$idx]['promotion_type']['act_name'] = $p_type[0]['act_name']; //参加的活动
						
						}
						if($zk_price>0)
						{
							$goods[$idx]['promotion_type']['act_price'] =price_format($zk_price,true,$rate);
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



	return $goods;
}

/**
 * 获得指定的品牌下的品牌名，品牌id
 *
 * @access  public
 * @param   array     $brand_id       品牌的ID列表
 * @return  array
 */
function assign_brand($brand_id_list){
    $brand_id_list = implode(',', $brand_id_list);
    
    $sql = "SELECT brand_name,brand_id FROM " . $GLOBALS['ecs']->table('brand') . " WHERE is_show =1 AND brand_id IN (". $brand_id_list .")";
    $row = $GLOBALS['db']->getAll($sql);
    
    return $row;
}

/**
 * 获得指定的品牌下的商品
 *
 * @access  public
 * @param   integer     $brand_id       品牌的ID
 * @param   integer     $num            数量
 * @param   integer     $cat_id         分类编号
 * @param   string      $order_rule     指定商品排序规则
 * @return  void
 */
function assign_brand_goods($brand_id, $num = 0, $cat_id = 0,$order_rule = '')
{
	$where = '';
	if($_SESSION['area_rate_id']>0){

		
		$where .= " and g.area_shop_price like '%".$_SESSION['area_rate_id']."%' "; //显示该地区价格

	}
    $sql =  'SELECT g.goods_id, g.goods_name, g.market_price, g.shop_price AS org_price, ' .
                "IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS shop_price, ".
                'g.promote_price, g.promote_start_date, g.promote_end_date, g.goods_brief, g.goods_thumb, g.goods_img ' .
            'FROM ' . $GLOBALS['ecs']->table('goods') . ' AS g ' .
            "LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
                    "ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' ".
            "WHERE g.is_on_sale = 1 AND g.is_alone_sale = 1 AND g.is_delete = 0 AND g.brand_id = '$brand_id'".$where;

    if ($cat_id > 0)
    {
        $sql .= get_children($cat_id);
    }

    $order_rule = empty($order_rule) ? ' ORDER BY g.sort_order, g.goods_id DESC' : $order_rule;
    $sql .= $order_rule;
    if ($num > 0)
    {
        $res = $GLOBALS['db']->selectLimit($sql, $num);
    }
    else
    {
        $res = $GLOBALS['db']->query($sql);
    }

    $idx = 0;
    $goods = array();
    while ($row = $GLOBALS['db']->fetchRow($res))
    {
        if ($row['promote_price'] > 0)
        {
        	
            $promote_price = bargain_price($row['promote_price'], $row['promote_start_date'], $row['promote_end_date']);
            if($promote_price)
            {
            	$promote_price = get_price_area($row['goods_id'],0,'promote_price',0,0,$_SESSION['area_rate_id']);
            }
        }
        else
        {
            $promote_price = 0;
        }

        $goods[$idx]['id']            = $row['goods_id'];
        $goods[$idx]['name']          = $row['goods_name'];
        $goods[$idx]['short_name']    = $GLOBALS['_CFG']['goods_name_length'] > 0 ?
            sub_str($row['goods_name'], $GLOBALS['_CFG']['goods_name_length']) : $row['goods_name'];
        $row['market_price'] = get_price_area($row['goods_id'],0,'market_price',0,0,$_SESSION['area_rate_id']);
        $row['shop_price'] = get_price_area($row['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']);
        $goods[$idx]['market_price']  = price_format($row['market_price']);
        $goods[$idx]['shop_price']    = price_format($row['shop_price']);
        $goods[$idx]['promote_price'] = $promote_price > 0 ? price_format($promote_price) : '';
        $goods[$idx]['brief']         = $row['goods_brief'];
        $goods[$idx]['thumb']         = '../'.get_image_path($row['goods_id'], $row['goods_thumb'], true);
        $goods[$idx]['goods_img']     = get_image_path($row['goods_id'], $row['goods_img']);
        $goods[$idx]['url']           = build_uri('goods', array('gid' => $row['goods_id']), $row['goods_name']);

        $idx++;
    }

    /* 分类信息 */
    $sql = 'SELECT brand_name FROM ' . $GLOBALS['ecs']->table('brand') . " WHERE brand_id = '$brand_id'";

    $brand['id']   = $brand_id;
    $brand['name'] = $GLOBALS['db']->getOne($sql);
    $brand['url']  = build_uri('brand', array('bid' => $brand_id), $brand['name']);

    $brand_goods = array('brand' => $brand, 'goods' => $goods);

    return $brand_goods;
}

/**
 * 获得所有扩展分类属于指定分类的所有商品ID
 *
 * @access  public
 * @param   string $cat_id     分类查询字符串
 * @return  string
 */
function get_extension_goods($cats)
{
    $extension_goods_array = '';
    $sql = 'SELECT goods_id FROM ' . $GLOBALS['ecs']->table('goods_cat') . " AS g WHERE $cats";
    $extension_goods_array = $GLOBALS['db']->getCol($sql);
    return db_create_in($extension_goods_array, 'g.goods_id');
}

/**
 * 判断某个商品是否正在特价促销期
 *
 * @access  public
 * @param   float   $price      促销价格
 * @param   string  $start      促销开始日期
 * @param   string  $end        促销结束日期
 * @return  float   如果还在促销期则返回促销价，否则返回0
 */
function bargain_price($price, $start, $end)
{
    if ($price == 0)
    {
        return 0;
    }
    else
    {
        $time = gmtime();
        if ($time >= $start && $time <= $end)
        {
            return $price;
        }
        else
        {
            return 0;
        }
    }
}

/**
 * 获得指定的规格的价格
 *
 * @access  public
 * @param   mix     $spec   规格ID的数组或者逗号分隔的字符串
 * @return  void
 */
function spec_price($spec,$goods_id,$area_rate)
{
	
    if (!empty($spec))
    {
    	$dl_pd = 0;
    	if($_SESSION['user_id'])
    	{
    		$sql = "SELECT r.dl_pd FROM  ".$GLOBALS['ecs']->table('user_rank')." AS r , ".$GLOBALS['ecs']->table('users')." as u WHERE u.user_rank=r.rank_id and u.user_id=".$_SESSION['user_id'];
    		$dl_pd = $GLOBALS['db']->getOne($sql);
    	}
    	$dl_goods = 0;
    	$sql = " SELECT dl_goods FROM ".$GLOBALS['ecs']->table('goods')." WHERE goods_id=".$goods_id;
    	$dl_goods = $GLOBALS['db']->getOne($sql);
    	
    	if($area_rate==0)
    	{
    		$area_rate = $_SESSION['area_rate_id'];
    	}
    	if($dl_pd==1&&$dl_goods==1)
    	{
    		$area_rate = 4;//代理登陆且是代理商品取香港价格
    	}
        $where = db_create_in($spec, 'hd_id');
        $where = $where ." AND price_type='attr_price' "." AND goods_id='".$goods_id."'" ." and areaid=0 AND  areaid_rate='".$area_rate."'";
        $sql = 'SELECT SUM(price) AS attr_price FROM ' . $GLOBALS['ecs']->table('price_area') . " WHERE $where";
        $price = floatval($GLOBALS['db']->getOne($sql));
        
        if($price>0&&!empty($_SESSION['user_rank'])&&$_SESSION['user_rank']>0)//处理属性商品加价问题
        {
        	$userprice =floatval(get_price_area($goods_id,0,'user_price',$_SESSION['user_rank'],0,$area_rate));
        	$sql = "SELECT discount,dl_discount,dl_pd FROM ".$GLOBALS['ecs']->table('user_rank')." WHERE rank_id=".$_SESSION['user_rank'];
        	$user_rank = $GLOBALS['db']->getRow($sql);
        	
        	if($user_rank['dl_pd']==1)//判断是不是代理会员
        	{
        		$sql ="SELECT dl_goods FROM ".$GLOBALS['ecs']->table('goods')." WHERE goods_id=".$goods_id;
        		$dl_goods = $GLOBALS['db']->getOne($sql);;
        		if($dl_goods==1)
        		{
        			
        			if($userprice == -1)
        			{
        				$price = $price*$user_rank['dl_discount']/100;
        			}
        		}else
        		{
        			if($userprice == -1)
        			{
        				$price = $price*$user_rank['discount']/100;
        			}
        		}
        	}else
        	{
        		if($userprice == -1)
        		{
        			$price = $price*$user_rank['discount']/100;
        		}
        	}
        }
    }
    else
    {
        $price = 0;
    }
    return $price;
}

/**
 * 取得团购活动信息
 * @param   int     $group_buy_id   团购活动id
 * @param   int     $current_num    本次购买数量（计算当前价时要加上的数量）
 * @param   int     $rate_id        地区ID（订单或团购价所属地区）
 * @return  array
 *                  status          状态：
 */
function group_buy_info($group_buy_id, $current_num = 0,$rate_id = 0)
{
	if(!empty($_SESSION['area_rate_id'])&&$rate_id==0)
	{
		$rate_id = $_SESSION['area_rate_id'];
	}
    /* 取得团购活动信息 */
    $group_buy_id = intval($group_buy_id);
    $sql = "SELECT *, act_id AS group_buy_id, act_desc AS group_buy_desc, start_time AS start_date, end_time AS end_date " .
            "FROM " . $GLOBALS['ecs']->table('goods_activity') .
            "WHERE act_id = '$group_buy_id' " .
            "AND act_type = '" . GAT_GROUP_BUY . "'";
    $group_buy = $GLOBALS['db']->getRow($sql);
    /* 如果为空，返回空数组 */
    if (empty($group_buy))
    {
        return array();
    }
    $ext_info = unserialize($group_buy['ext_info']);
    $group_buy = array_merge($group_buy, $ext_info);

    /* 格式化时间 */
    $group_buy['formated_start_date'] = local_date('Y-m-d H:i', $group_buy['start_time']);
    $group_buy['formated_end_date'] = local_date('Y-m-d H:i', $group_buy['end_time']);
    
    $sql = "SELECT price FROM ".$GLOBALS['ecs']->table('price_area') ." WHERE hd_id=".$group_buy['act_id']." AND price_type='group_price_deposit' "." AND goods_id='".$group_buy['goods_id']."'" ." and areaid=0 AND  areaid_rate='".$rate_id."'";
    $group_buy['deposit'] = $GLOBALS['db']->getOne($sql);
    /* 格式化保证金 */
    $group_buy['formated_deposit'] = price_format($group_buy['deposit'], false);

    /* 处理价格阶梯 */
    $price_ladder = $group_buy['price_ladder'];
    if (!is_array($price_ladder) || empty($price_ladder))
    {
        $price_ladder = array(array('amount' => 0, 'price' => 0));
    }
    else
    {
        foreach ($price_ladder as $key => $amount_price)
        {        	
        	$sql = "SELECT price FROM ".$GLOBALS['ecs']->table('price_area') ." WHERE num=".$amount_price['amount']." and hd_id=".$group_buy['act_id']." AND price_type='group_price' "." AND goods_id='".$group_buy['goods_id']."'" ." and areaid=0 AND  areaid_rate='".$rate_id."'";
        	$amount_price['price'] = $GLOBALS['db']->getOne($sql);
        	$price_ladder[$key]['price'] = $amount_price['price'];
            $price_ladder[$key]['formated_price'] = price_format($amount_price['price'], false);
        }
    }
    $group_buy['price_ladder'] = $price_ladder;

    /* 统计信息 */
    $stat = group_buy_stat($group_buy_id, $group_buy['deposit']);
    
    $group_buy = array_merge($group_buy, $stat);

    /* 计算当前价 */
    $cur_price  = $price_ladder[0]['price']; // 初始化
    $cur_amount = $stat['valid_goods'] + $current_num; // 当前数量
    foreach ($price_ladder as $amount_price)
    {
        if ($cur_amount >= $amount_price['amount'])
        {
            $cur_price = $amount_price['price'];
        }
        else
        {
            break;
        }
    }
    $group_buy['cur_price'] = $cur_price;
    $group_buy['formated_cur_price'] = price_format($cur_price, false);

    /* 最终价 */
    $group_buy['trans_price'] = $group_buy['cur_price'];
    $group_buy['formated_trans_price'] = $group_buy['formated_cur_price'];
    $group_buy['trans_amount'] = $group_buy['valid_goods'];

    /* 状态 */
    $group_buy['status'] = group_buy_status($group_buy);
    if (isset($GLOBALS['_LANG']['gbs'][$group_buy['status']]))
    {
        $group_buy['status_desc'] = $GLOBALS['_LANG']['gbs'][$group_buy['status']];
    }

    $group_buy['start_time'] = $group_buy['formated_start_date'];
    $group_buy['end_time'] = $group_buy['formated_end_date'];

    return $group_buy;
}
/**
 * 取得团购活动信息
 * @param   int     $group_buy_id   团购活动id
 * @param   int     $current_num    本次购买数量（计算当前价时要加上的数量）
 * @return  array
 *                  status          状态：
 */
function group_buy_info_t($group_buy_id, $current_num = 0)
{
	/* 取得团购活动信息 */
	$group_buy_id = intval($group_buy_id);
	$sql = "SELECT *, act_id AS group_buy_id, act_desc AS group_buy_desc, start_time AS start_date, end_time AS end_date " .
			"FROM " . $GLOBALS['ecs']->table('goods_activity') .
			"WHERE act_id = '$group_buy_id' " .
			"AND act_type = '" . GAT_GROUP_BUY . "'";
	$group_buy = $GLOBALS['db']->getRow($sql);

	/* 如果为空，返回空数组 */
	if (empty($group_buy))
	{
		return array();
	}

	$ext_info = unserialize($group_buy['ext_info']);
	$group_buy = array_merge($group_buy, $ext_info);

	/* 格式化时间 */
	$group_buy['formated_start_date'] = local_date('Y-m-d H:i', $group_buy['start_time']);
	$group_buy['formated_end_date'] = local_date('Y-m-d H:i', $group_buy['end_time']);

	//$sql = "SELECT price FROM ".$GLOBALS['ecs']->table('price_area') ." WHERE hd_id=".$group_buy['act_id']." AND price_type='group_price_deposit' "." AND goods_id='".$group_buy['goods_id']."'" ." and areaid=0 AND  areaid_rate='".$_SESSION['area_rate_id']."'";
	//$group_buy['deposit'] = $GLOBALS['db']->getOne($sql);
	/* 格式化保证金 */
	$group_buy['formated_deposit'] = price_format($group_buy['deposit'], false);

	/* 处理价格阶梯 */
	$price_ladder = $group_buy['price_ladder'];
	if (!is_array($price_ladder) || empty($price_ladder))
	{
		$price_ladder = array(array('amount' => 0, 'price' => 0));
	}
	else
	{
		foreach ($price_ladder as $key => $amount_price)
		{
			 
			//$sql = "SELECT price FROM ".$GLOBALS['ecs']->table('price_area') ." WHERE num=".$amount_price['amount']." and hd_id=".$group_buy['act_id']." AND price_type='group_price' "." AND goods_id='".$group_buy['goods_id']."'" ." and areaid=0 AND  areaid_rate='".$_SESSION['area_rate_id']."'";
		//	$amount_price['price'] = $GLOBALS['db']->getOne($sql);
			//$price_ladder[$key]['price'] = $amount_price['price'];
			$price_ladder[$key]['formated_price'] = price_format($amount_price['price'], false);
		}
	}
	$group_buy['price_ladder'] = $price_ladder;

	/* 统计信息 */
	$stat = group_buy_stat($group_buy_id, $group_buy['deposit']);
	$group_buy = array_merge($group_buy, $stat);

	/* 计算当前价 */
	$cur_price  = $price_ladder[0]['price']; // 初始化
	$cur_amount = $stat['valid_goods'] + $current_num; // 当前数量
	foreach ($price_ladder as $amount_price)
	{
		if ($cur_amount >= $amount_price['amount'])
		{
			$cur_price = $amount_price['price'];
		}
		else
		{
			break;
		}
	}
	$group_buy['cur_price'] = $cur_price;
	$group_buy['formated_cur_price'] = price_format($cur_price, false);

	/* 最终价 */
	$group_buy['trans_price'] = $group_buy['cur_price'];
	$group_buy['formated_trans_price'] = $group_buy['formated_cur_price'];
	$group_buy['trans_amount'] = $group_buy['valid_goods'];

	/* 状态 */
	$group_buy['status'] = group_buy_status($group_buy);
	if (isset($GLOBALS['_LANG']['gbs'][$group_buy['status']]))
	{
		$group_buy['status_desc'] = $GLOBALS['_LANG']['gbs'][$group_buy['status']];
	}

	$group_buy['start_time'] = $group_buy['formated_start_date'];
	$group_buy['end_time'] = $group_buy['formated_end_date'];

	return $group_buy;
}

/*
 * 取得某团购活动统计信息
 * @param   int     $group_buy_id   团购活动id
 * @param   float   $deposit        保证金
 * @return  array   统计信息
 *                  total_order     总订单数
 *                  total_goods     总商品数
 *                  valid_order     有效订单数
 *                  valid_goods     有效商品数
 */
function group_buy_stat($group_buy_id, $deposit)
{
    $group_buy_id = intval($group_buy_id);

    /* 取得团购活动商品ID */
    $sql = "SELECT goods_id " .
           "FROM " . $GLOBALS['ecs']->table('goods_activity') .
           "WHERE act_id = '$group_buy_id' " .
           "AND act_type = '" . GAT_GROUP_BUY . "'";
    $group_buy_goods_id = $GLOBALS['db']->getOne($sql);

    /* 取得总订单数和总商品数 */
    $sql = "SELECT COUNT(*) AS total_order, SUM(g.goods_number) AS total_goods " .
            "FROM " . $GLOBALS['ecs']->table('order_info') . " AS o, " .
                $GLOBALS['ecs']->table('order_goods') . " AS g " .
            " WHERE o.order_id = g.order_id " .
            "AND o.extension_code = 'group_buy' " .
            "AND o.extension_id = '$group_buy_id' " .
            "AND g.goods_id = '$group_buy_goods_id' " .
            "AND (order_status = '" . OS_CONFIRMED . "' OR order_status = '" . OS_UNCONFIRMED . "')";
    $stat = $GLOBALS['db']->getRow($sql);
    if ($stat['total_order'] == 0)
    {
        $stat['total_goods'] = 0;
    }

    /* 取得有效订单数和有效商品数 */
    $deposit = floatval($deposit);
    if ($deposit > 0 && $stat['total_order'] > 0)
    {
        $sql .= " AND (o.money_paid + o.surplus) >= '$deposit'";
        $row = $GLOBALS['db']->getRow($sql);
        $stat['valid_order'] = $row['total_order'];
        if ($stat['valid_order'] == 0)
        {
            $stat['valid_goods'] = 0;
        }
        else
        {
            $stat['valid_goods'] = $row['total_goods'];
        }
    }
    else
    {
        $stat['valid_order'] = $stat['total_order'];
        $stat['valid_goods'] = $stat['total_goods'];
    }

    return $stat;
}

/**
 * 获得团购的状态
 *
 * @access  public
 * @param   array
 * @return  integer
 */
function group_buy_status($group_buy)
{
    $now = gmtime();
    if ($group_buy['is_finished'] == 0)
    {
        /* 未处理 */
        if ($now < $group_buy['start_time'])
        {
            $status = GBS_PRE_START;
        }
        elseif ($now > $group_buy['end_time'])
        {
            $status = GBS_FINISHED;
        }
        else
        {
            if ($group_buy['restrict_amount'] == 0 || $group_buy['valid_goods'] < $group_buy['restrict_amount'])
            {
                $status = GBS_UNDER_WAY;
            }
            else
            {
                $status = GBS_FINISHED;
            }
        }
    }
    elseif ($group_buy['is_finished'] == GBS_SUCCEED)
    {
        /* 已处理，团购成功 */
        $status = GBS_SUCCEED;
    }
    elseif ($group_buy['is_finished'] == GBS_FAIL)
    {
        /* 已处理，团购失败 */
        $status = GBS_FAIL;
    }

    return $status;
}

/**
 * 取得拍卖活动信息
 * @param   int     $act_id     活动id
 * @return  array
 */
function auction_info($act_id, $config = false)
{
    $sql = "SELECT * FROM " . $GLOBALS['ecs']->table('goods_activity') . " WHERE act_id = '$act_id'";
    $auction = $GLOBALS['db']->getRow($sql);
    if ($auction['act_type'] != GAT_AUCTION)
    {
        return array();
    }
    $auction['status_no'] = auction_status($auction);
    if ($config == true)
    {

        $auction['start_time'] = local_date('Y-m-d H:i', $auction['start_time']);
        $auction['end_time'] = local_date('Y-m-d H:i', $auction['end_time']);
    }
    else
    {
        $auction['start_time'] = local_date($GLOBALS['_CFG']['time_format'], $auction['start_time']);
        $auction['end_time'] = local_date($GLOBALS['_CFG']['time_format'], $auction['end_time']);
    }
    $ext_info = unserialize($auction['ext_info']);
    $auction = array_merge($auction, $ext_info);
    $auction['formated_start_price'] = price_format($auction['start_price']);
    $auction['formated_end_price'] = price_format($auction['end_price']);
    $auction['formated_amplitude'] = price_format($auction['amplitude']);
    $auction['formated_deposit'] = price_format($auction['deposit']);

    /* 查询出价用户数和最后出价 */
    $sql = "SELECT COUNT(DISTINCT bid_user) FROM " . $GLOBALS['ecs']->table('auction_log') .
            " WHERE act_id = '$act_id'";
    $auction['bid_user_count'] = $GLOBALS['db']->getOne($sql);
    if ($auction['bid_user_count'] > 0)
    {
        $sql = "SELECT a.*, u.user_name " .
                "FROM " . $GLOBALS['ecs']->table('auction_log') . " AS a, " .
                        $GLOBALS['ecs']->table('users') . " AS u " .
                "WHERE a.bid_user = u.user_id " .
                "AND act_id = '$act_id' " .
                "ORDER BY a.log_id DESC";
        $row = $GLOBALS['db']->getRow($sql);
        $row['formated_bid_price'] = price_format($row['bid_price'], false);
        $row['bid_time'] = local_date($GLOBALS['_CFG']['time_format'], $row['bid_time']);
        $auction['last_bid'] = $row;
    }

    /* 查询已确认订单数 */
    if ($auction['status_no'] > 1)
    {
        $sql = "SELECT COUNT(*)" .
                " FROM " . $GLOBALS['ecs']->table('order_info') .
                " WHERE extension_code = 'auction'" .
                " AND extension_id = '$act_id'" .
                " AND order_status " . db_create_in(array(OS_CONFIRMED, OS_UNCONFIRMED));
        $auction['order_count'] = $GLOBALS['db']->getOne($sql);
    }
    else
    {
        $auction['order_count'] = 0;
    }

    /* 当前价 */
    $auction['current_price'] = isset($auction['last_bid']) ? $auction['last_bid']['bid_price'] : $auction['start_price'];
    $auction['formated_current_price'] = price_format($auction['current_price'], false);

    return $auction;
}

/**
 * 取得拍卖活动出价记录
 * @param   int     $act_id     活动id
 * @return  array
 */
function auction_log($act_id)
{
    $log = array();
    $sql = "SELECT a.*, u.user_name " .
            "FROM " . $GLOBALS['ecs']->table('auction_log') . " AS a," .
                      $GLOBALS['ecs']->table('users') . " AS u " .
            "WHERE a.bid_user = u.user_id " .
            "AND act_id = '$act_id' " .
            "ORDER BY a.log_id DESC";
    $res = $GLOBALS['db']->query($sql);
    while ($row = $GLOBALS['db']->fetchRow($res))
    {
        $row['bid_time'] = local_date($GLOBALS['_CFG']['time_format'], $row['bid_time']);
        $row['formated_bid_price'] = price_format($row['bid_price'], false);
        $log[] = $row;
    }

    return $log;
}

/**
 * 计算拍卖活动状态（注意参数一定是原始信息）
 * @param   array   $auction    拍卖活动原始信息
 * @return  int
 */
function auction_status($auction)
{
    $now = gmtime();
    if ($auction['is_finished'] == 0)
    {
        if ($now < $auction['start_time'])
        {
            return PRE_START; // 未开始
        }
        elseif ($now > $auction['end_time'])
        {
            return FINISHED; // 已结束，未处理
        }
        else
        {
            return UNDER_WAY; // 进行中
        }
    }
    elseif ($auction['is_finished'] == 1)
    {
        return FINISHED; // 已结束，未处理
    }
    else
    {
        return SETTLED; // 已结束，已处理
    }
}

/**
 * 取得商品信息
 * @param   int     $goods_id   商品id
 * @return  array
 */
function goods_info($goods_id)
{
    $sql = "SELECT g.*, b.brand_name " .
            "FROM " . $GLOBALS['ecs']->table('goods') . " AS g " .
                "LEFT JOIN " . $GLOBALS['ecs']->table('brand') . " AS b ON g.brand_id = b.brand_id " .
            "WHERE g.goods_id = '$goods_id'";
    $row = $GLOBALS['db']->getRow($sql);
    if (!empty($row))
    {
        /* 修正重量显示 */
        $row['goods_weight'] = (intval($row['goods_weight']) > 0) ?
            $row['goods_weight'] . $GLOBALS['_LANG']['kilogram'] :
            ($row['goods_weight'] * 1000) . $GLOBALS['_LANG']['gram'];

        /* 修正图片 */
        $row['goods_img'] = get_image_path($goods_id, $row['goods_img']);
    }

    return $row;
}

/**
 * 取得优惠活动信息
 * @param   int     $act_id     活动id
 * @return  array
 */
function favourable_info($act_id)
{
    $sql = "SELECT * FROM " . $GLOBALS['ecs']->table('favourable_activity') .
            " WHERE act_id = '$act_id'";
    $row = $GLOBALS['db']->getRow($sql);
    if (!empty($row))
    {
        $row['start_time'] = local_date($GLOBALS['_CFG']['time_format'], $row['start_time']);
        $row['end_time'] = local_date($GLOBALS['_CFG']['time_format'], $row['end_time']);
        $row['formated_min_amount'] = price_format($row['min_amount']);
        $row['formated_max_amount'] = price_format($row['max_amount']);
        $row['gift'] = unserialize($row['gift']);
       
        $bors = unserialize($row['buy']);
       
       
        $buy = array();
      
        if(!empty($bors)&&$row['act_type'] != 5)
        {
        	
        	foreach ($bors as $key=>$value)
        	{
        		$buy[$key]['buy'] = $key;
        		$buy[$key]['song'] = $value;
        		
        		
        	}
        	
        }
        if($row['act_type'] == 3) //增加买几送几，以及买几折扣几显示
        {
        	$buys[0] = array('buy'=>0,'song'=>0);
        	$row['buy'] = $buy;
        	 $row['buys'] = $buys;
        
        }elseif($row['act_type'] == 8||$row['act_type'] == 4||$row['act_type'] == 1||$row['act_type'] == 2)
        {
        	$row['buys'] = $buy;
        	$buys[0] = array('buy'=>0,'song'=>0);
        	$row['buy'] = $buys;
        }elseif($row['act_type'] == 6)
        {
        	$row['buys_dj'] = $buy;
        	$buys[0] = array('buy'=>0,'song'=>0);
        	$row['buy'] = $buys;
        }
        elseif($row['act_type'] == 5)
        {
       		 foreach ($bors as $key=>$value)
        	{
        		foreach ($value as $k=>$v)
        		{
        			if($k=='buy')
        			{
        				$buy[$key]['buy'] = $v;
        			}else 
        			{
        				$buy[$key]['song'][$k] = $v;
        			}
        		}
        	}
        	$row['buyss'] = $buy;
        	$buys[0] = array('buy'=>0,'song'=>0);
        	$row['buy'] = $buys;
        }
        if ($row['act_type'] == FAT_GOODS)
        {
            $row['act_type_ext'] = round($row['act_type_ext']);
        }
    }
    return $row;
}

/**
 * 批发信息
 * @param   int     $act_id     活动id
 * @return  array
 */
function wholesale_info($act_id)
{
    $sql = "SELECT * FROM " . $GLOBALS['ecs']->table('wholesale') .
            " WHERE act_id = '$act_id'";
    $row = $GLOBALS['db']->getRow($sql);
    if (!empty($row))
    {
        $row['price_list'] = unserialize($row['prices']);
    }

    return $row;
}

/**
 * 添加商品名样式
 * @param   string     $goods_name     商品名称
 * @param   string     $style          样式参数
 * @return  string
 */
function add_style($goods_name, $style)
{
    $goods_style_name = $goods_name;

    $arr   = explode('+', $style);

    $font_color     = !empty($arr[0]) ? $arr[0] : '';
    $font_style = !empty($arr[1]) ? $arr[1] : '';

    if ($font_color!='')
    {
        $goods_style_name = '<font color=' . $font_color . '>' . $goods_style_name . '</font>';
    }
    if ($font_style != '')
    {
        $goods_style_name = '<' . $font_style .'>' . $goods_style_name . '</' . $font_style . '>';
    }
    return $goods_style_name;
}

/**
 * 取得商品属性
 * @param   int     $goods_id   商品id
 * @return  array
 */
function get_goods_attr($goods_id)
{
    $attr_list = array();
    $sql = "SELECT a.attr_id, a.attr_name " .
            "FROM " . $GLOBALS['ecs']->table('goods') . " AS g, " . $GLOBALS['ecs']->table('attribute') . " AS a " .
            "WHERE g.goods_id = '$goods_id' " .
            "AND g.goods_type = a.cat_id " .
            "AND a.attr_type = 1";
    $attr_id_list = $GLOBALS['db']->getCol($sql);
    $res = $GLOBALS['db']->query($sql);
    while ($attr = $GLOBALS['db']->fetchRow($res))
    {
        if (defined('ECS_ADMIN'))
        {
            $attr['goods_attr_list'] = array(0 => $GLOBALS['_LANG']['select_please']);
        }
        else
        {
            $attr['goods_attr_list'] = array();
        }
        $attr_list[$attr['attr_id']] = $attr;
    }

    $sql = "SELECT attr_id, goods_attr_id, attr_value " .
            "FROM " . $GLOBALS['ecs']->table('goods_attr') .
            " WHERE goods_id = '$goods_id' " .
            "AND attr_id " . db_create_in($attr_id_list);
    $res = $GLOBALS['db']->query($sql);
    while ($goods_attr = $GLOBALS['db']->fetchRow($res))
    {
        $attr_list[$goods_attr['attr_id']]['goods_attr_list'][$goods_attr['goods_attr_id']] = $goods_attr['attr_value'];
    }

    return $attr_list;
}

/**
 * 获得购物车中商品的配件
 *
 * @access  public
 * @param   array     $goods_list
 * @return  array
 */
function get_goods_fittings($goods_list = array())
{
    $temp_index = 0;
    $arr        = array();
    $where = '';
    if($_SESSION['area_rate_id']>0){
    	$where .= " and g.area_shop_price like '%".$_SESSION['area_rate_id']."%' "; //显示该地区价格
    }
    $sql = 'SELECT gg.parent_id, ggg.goods_name AS parent_name, gg.goods_id, gg.goods_price, g.goods_name, g.goods_thumb, g.goods_img, g.shop_price AS org_price, ' .
                "IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS shop_price ".
            'FROM ' . $GLOBALS['ecs']->table('group_goods') . ' AS gg ' .
            'LEFT JOIN ' . $GLOBALS['ecs']->table('goods') . 'AS g ON g.goods_id = gg.goods_id ' .
            "LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
                    "ON mp.goods_id = gg.goods_id AND mp.user_rank = '$_SESSION[user_rank]' ".
            "LEFT JOIN " . $GLOBALS['ecs']->table('goods') . " AS ggg ON ggg.goods_id = gg.parent_id ".
            "WHERE gg.parent_id " . db_create_in($goods_list) . " AND g.is_delete = 0 AND g.is_on_sale = 1 ".$where.
            "ORDER BY gg.parent_id, gg.goods_id";

    $res = $GLOBALS['db']->query($sql);

    while ($row = $GLOBALS['db']->fetchRow($res))
    {
        $arr[$temp_index]['parent_id']         = $row['parent_id'];//配件的基本件ID
        $arr[$temp_index]['parent_name']       = $row['parent_name'];//配件的基本件的名称
        $arr[$temp_index]['parent_short_name'] = $GLOBALS['_CFG']['goods_name_length'] > 0 ?
            sub_str($row['parent_name'], $GLOBALS['_CFG']['goods_name_length']) : $row['parent_name'];//配件的基本件显示的名称
        $arr[$temp_index]['goods_id']          = $row['goods_id'];//配件的商品ID
        $arr[$temp_index]['goods_name']        = $row['goods_name'];//配件的名称
        $arr[$temp_index]['short_name']        = $GLOBALS['_CFG']['goods_name_length'] > 0 ?
            sub_str($row['goods_name'], $GLOBALS['_CFG']['goods_name_length']) : $row['goods_name'];//配件显示的名称
        $arr[$temp_index]['fittings_price']    = price_format($row['goods_price']);//配件价格   // 需要更改为地区配件价格。
        
        
        
        $arr[$temp_index]['shop_price']        = price_format($row['shop_price']);//配件原价格
        $arr[$temp_index]['goods_thumb']       = get_image_path($row['goods_id'], $row['goods_thumb'], true);
        $arr[$temp_index]['goods_img']         = get_image_path($row['goods_id'], $row['goods_img']);
        $arr[$temp_index]['url']               = build_uri('goods', array('gid'=>$row['goods_id']), $row['goods_name']);
        
    
        $temp_index ++;
    }

    return $arr;
}
/**
 * 获得购物车中商品的配件
 *
 * @access  public
 * @param   array     $goods_list
 * @return  array
 */
function get_goods_fittings_one($goods_list = 0,$lang_s='zh-tw')
{
	$temp_index = 0;
	$arr        = array();
    $where = '';
	if($_SESSION['area_rate_id']>0){
		$where .= " and g.area_shop_price like '%".$_SESSION['area_rate_id']."%' "; //显示该地区价格
	}
	$sql = 'SELECT gg.parent_id, ggg.goods_name AS parent_name, gg.goods_id, gg.goods_price, g.goods_name, g.goods_thumb, g.goods_img, g.shop_price AS org_price, ' .
			"IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS shop_price ".
			'FROM ' . $GLOBALS['ecs']->table('group_goods') . ' AS gg ' .
			'LEFT JOIN ' . $GLOBALS['ecs']->table('goods') . 'AS g ON g.goods_id = gg.goods_id ' .
			"LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
			"ON mp.goods_id = gg.goods_id AND mp.user_rank = '$_SESSION[user_rank]' ".
			"LEFT JOIN " . $GLOBALS['ecs']->table('goods') . " AS ggg ON ggg.goods_id = gg.parent_id ".
			"WHERE gg.parent_id " . db_create_in($goods_list) . " AND g.is_delete = 0 AND g.is_on_sale = 1 ".$where.
			"ORDER BY gg.parent_id, gg.goods_id";

	$res = $GLOBALS['db']->query($sql);

	while ($row = $GLOBALS['db']->fetchRow($res))
	{
		$arr[$temp_index]['parent_id']         = $row['parent_id'];//配件的基本件ID
		$arr[$temp_index]['parent_name']       = $row['parent_name'];//配件的基本件的名称
		$arr[$temp_index]['parent_short_name'] = $GLOBALS['_CFG']['goods_name_length'] > 0 ?
		sub_str($row['parent_name'], $GLOBALS['_CFG']['goods_name_length']) : $row['parent_name'];//配件的基本件显示的名称
		$arr[$temp_index]['goods_id']          = $row['goods_id'];//配件的商品ID
		$arr[$temp_index]['goods_name']        = $row['goods_name'];//配件的名称
		$arr[$temp_index]['short_name']        = $GLOBALS['_CFG']['goods_name_length'] > 0 ?
		sub_str($row['goods_name'], $GLOBALS['_CFG']['goods_name_length']) : $row['goods_name'];//配件显示的名称
		$arr[$temp_index]['fittings_price']    = price_format($row['goods_price']);//格式化配件价格   // 需要更改为地区配件价格。
        $arr[$temp_index]['fittings_price_value']    = $row['goods_price'];//配件价格



		$arr[$temp_index]['shop_price']        = price_format($row['shop_price']);//配件原价格
		
        $arr[$temp_index]['shop_price_value']  = $row['shop_price'];//配件原价格
		$arr[$temp_index]['goods_thumb']       = get_image_path($row['goods_id'], $row['goods_thumb'], true);
		$arr[$temp_index]['goods_img']         = get_image_path($row['goods_id'], $row['goods_img']);
		$arr[$temp_index]['url']               = build_uri('goods', array('gid'=>$row['goods_id']), $row['goods_name']);

		if(count(get_goods_gallery($row['goods_id']))>1)
		{
			$arr[$temp_index]['goods_xc'] = get_goods_gallery($row['goods_id']);
			$arr[$temp_index]['pgoods_xc'] = 1;
		}else 
		{
			$arr[$temp_index]['goods_xc'] = null;
			$arr[$temp_index]['pgoods_xc'] = 0;
		}
		
		$properties1 = get_goods_properties_two($row['goods_id'],'','',$lang_s);  // 获得商品的规格和属性
		$arr[$temp_index]['specification'] =  $properties1['spe'];
		if($_SESSION['area_rate_id'] > 0)
		{
			$shop_price_rate  = get_price_area($goods_list,0,'pei_price',$row['goods_id'],0,$_SESSION['area_rate_id']);//取地区促销价格
			$arr[$temp_index]['fittings_price']   = price_format($shop_price_rate);//格式化配件价格
            $arr[$temp_index]['fittings_price_value']   = $shop_price_rate;//格式化配件价格
			if($shop_price_rate == 0)
			{
				unset($arr[$temp_index]);
			}
			$arr[$temp_index]['shop_price_value'] = get_price_area($row['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']);//取地区促销价格
			
		}
		
		$temp_index ++;
	}

	return $arr;
}
/**
 * 取指定规格的货品信息
 *
 * @access      public
 * @param       string      $goods_id
 * @param       array       $spec_goods_attr_id
 * @return      array
 */
function get_products_info($goods_id, $spec_goods_attr_id,$areaid=0)
{
    $return_array = array();

    
    if (empty($spec_goods_attr_id) || !is_array($spec_goods_attr_id) || empty($goods_id))
    {
        return $return_array;
    }

    $goods_attr_array = sort_goods_attr_id_array($spec_goods_attr_id);

    if(isset($goods_attr_array['sort']))
    {
        $goods_attr = implode('|', $goods_attr_array['sort']);

        $sql = "SELECT * FROM " .$GLOBALS['ecs']->table('products'). " WHERE goods_id = '$goods_id' AND goods_attr = '$goods_attr' AND areaid='$areaid' LIMIT 0, 1";

        $return_array = $GLOBALS['db']->getRow($sql);

    }
    return $return_array;
}

/**
 * 取指定规格的货品信息  long 改
 *
 * @access      public
 * @param       string      $goods_id
 * @param       array       $spec_goods_attr_id
 * @param       string      $areaid 默认是独立仓库
 * @return      array
 */
function get_products_info2($goods_id, $spec_goods_attr_id,$areaid=0)
{
	
	
    $return_array = array();

    if (empty($spec_goods_attr_id))
    {
        $sql = "SELECT * FROM " .$GLOBALS['ecs']->table('products'). " WHERE goods_id = '$goods_id' AND areaid = '$areaid'";
      
        $return_array = $GLOBALS['db']->getRow($sql);
        return $return_array;
    }

    $goods_attr_array = sort_goods_attr_id_array($spec_goods_attr_id);

    if(isset($goods_attr_array['sort']))
    {
        $goods_attr = implode('|', $goods_attr_array['sort']);

        $sql = "SELECT * FROM " .$GLOBALS['ecs']->table('products'). " WHERE goods_id = '$goods_id' AND goods_attr = '$goods_attr' AND areaid ='$areaid' LIMIT 0, 1";
        $return_array = $GLOBALS['db']->getRow($sql);
    }
    
    return $return_array;
}

/**
 * 获得指定商品的各会员等级对应的价格
 *
 * @access  public
 * @param   integer     $goods_id
 * @return  array
 */
function get_user_rank_prices($goods_id, $shop_price)
{
	
	$sql = "SELECT rank_id, IFNULL(mp.user_price, r.discount * $shop_price / 100) AS price, r.rank_name, r.discount ,r.dl_discount,r.dl_pd " .
	'FROM ' . $GLOBALS['ecs']->table('user_rank') . ' AS r ' .
	'LEFT JOIN ' . $GLOBALS['ecs']->table('member_price') . " AS mp ".
	"ON mp.goods_id = '$goods_id' AND mp.user_rank = r.rank_id " .
	"WHERE r.show_price = 1 OR r.rank_id = '$_SESSION[user_rank]'";
	$res = $GLOBALS['db']->query($sql);

	$dl_pd = 0;
	if($_SESSION['user_id'])
	{
		$sql = "SELECT r.dl_pd FROM  ".$GLOBALS['ecs']->table('user_rank')." AS r , ".$GLOBALS['ecs']->table('users')." as u WHERE u.user_rank=r.rank_id and u.user_id=".$_SESSION['user_id'];
		$dl_pd = $GLOBALS['db']->getOne($sql);
	}
	$dl_goods = 0;
	$sql = " SELECT dl_goods FROM ".$GLOBALS['ecs']->table('goods')." WHERE goods_id=".$goods_id;
	$dl_goods = $GLOBALS['db']->getOne($sql);
	
	$arr = array();
	while ($row = $GLOBALS['db']->fetchRow($res))
	{
		if($dl_pd==1&&$dl_goods==1)
        {
        	$userprice =floatval(get_price_area($goods_id,0,'user_price',$row['rank_id'],0,4));//取地区会员价格;
        }else 
        {
        	$userprice =floatval(get_price_area($goods_id,0,'user_price',$row['rank_id'],0,$_SESSION['area_rate_id']));//取地区会员价格;
        }
		
		 
		if($userprice == -1)
		{

			$currency = $GLOBALS['db']->GetRow("SELECT * FROM " .$GLOBALS['ecs']->table('currencies') . " WHERE symbol_left ='".$_SESSION['area_rate_code'] ."' and area_exchange_rate_id=0" );
			if($dl_pd==1&&$dl_goods==1)
			{
				$shop_price = get_price_area($goods_id,0,'shop_price',0,0,4);
			}else 
			{
				$shop_price = get_price_area($goods_id,0,'shop_price',0,0,$_SESSION['area_rate_id']);
			}
			if($row['dl_pd']==1&&$dl_goods==1)
			{
				$userprice = round($shop_price*$row['dl_discount']/100);// 原价格*当前选择的汇率
			}else 
			{
				$userprice = round($shop_price*$row['discount']/100);// 原价格*当前选择的汇率
			}
			
		}
		//var_dump($userprice);
		//vip折上折促销
		$sql = "select is_promote from ".$GLOBALS['ecs']->table('goods')." where goods_id = ".$goods_id." and promote_end_date > ".gmtime();
		$is_promote = $GLOBALS['db']->getOne($sql);
		if($is_promote && $row['rank_id'] == 1){
			$price_row = get_price_area_row($goods_id,0,'promote_price',0,0,$_SESSION['area_rate_id']);
			if($price_row['hd_id'] > 0){
				$userprice = $userprice * $price_row['min_amount']/100;
				//var_dump($userprice);
			}
		}
		if($dl_pd==1&&$dl_goods==1)
		{
			$arr[$row['rank_id']] = array(
					'rank_name' => htmlspecialchars($row['rank_name']),
					'price1'     => $userprice,
					'price'     => 'HKD $ '.$userprice);
		}else 
		{
			$arr[$row['rank_id']] = array(
					'rank_name' => htmlspecialchars($row['rank_name']),
					'price1'     => $userprice,
					'price'     => price_format($userprice));
		}
		
	}
	//var_dump($arr);
	return $arr;
}

/**
 * 获得热销组合列表
 *
 * @access  public
 * @return  array
 */
function get_package_list($page,$size=4)
{
	$now = gmtime();

	
	
	$sql = "SELECT a.* FROM " . $GLOBALS['ecs']->table('goods_activity') ." as a "
	. "  WHERE a.`start_time` <= '$now' AND a.`end_time` >= '$now' AND a.`act_type` = '4' and a.areaid like '%".$_SESSION['area_rate_id']
	."%' ORDER BY a.`end_time`";

	$res = $GLOBALS['db']->selectLimit($sql, $size, ($page - 1) * $size);
	$package = array();
	$list = array();
	while ($row =  $GLOBALS['db']->fetchRow($res))
	{
		
		$sql = "SELECT * FROM ".$GLOBALS['ecs']->table('price_area')." WHERE price_type='package_price' AND hd_id=".$row['act_id']." AND areaid_rate=".$_SESSION['area_rate_id']." and areaid=0  ";		
		
		$price_list = $GLOBALS['db']->getRow($sql);
		$row['package_price'] = price_format($price_list['price']);
		$row['price_thumb'] = $price_list['price_thumb'];
		$row['start_time']  = local_date('Y-m-d H:i', $row['start_time']);
		$row['end_time']    = local_date('Y-m-d H:i', $row['end_time']);
		$ext_arr = unserialize($row['ext_info']);
	
		unset($row['ext_info']);
		if ($ext_arr)
		{
			foreach ($ext_arr as $key=>$val)
			{
				$row[$key] = $val;
			}
		}
	
		$sql = "SELECT pg.package_id,pg.product_id, pg.goods_id, pg.goods_number, pg.admin_id, ".
				" g.goods_sn, g.goods_name, g.market_price,g.shop_price, g.goods_thumb, ".
				" IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS rank_price " .
				" FROM " . $GLOBALS['ecs']->table('package_goods') . " AS pg ".
				"   LEFT JOIN ". $GLOBALS['ecs']->table('goods') . " AS g ".
				"   ON g.goods_id = pg.goods_id ".
				" LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
				"ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' ".
				" WHERE pg.package_id = " . $row['act_id']. " ".
				" ORDER BY pg.goods_id";
	
		$goods_res = $GLOBALS['db']->getAll($sql);
	
		$subtotal = 0;
		foreach($goods_res as $key => $val)
		{
			$goods_res[$key]['goods_thumb']  = get_image_path($val['goods_id'], $val['goods_thumb'], true);
			$market_price_rate = get_price_area($val['goods_id'],0,'market_price',0,0,$_SESSION['area_rate_id']);
			$goods_res[$key]['market_price'] = price_format($market_price_rate);
			$shop_price_rate = get_price_area($val['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']);//取地区价格
			$goods_res[$key]['shop_price'] = price_format($shop_price_rate);
			$goods_res[$key]['rank_price']   = price_format($shop_price_rate);
			$properties = get_goods_properties_two($val['goods_id']);  // 获得商品的规格和属性
			if($val['product_id'] > 0)
			{
				$sql = "SELECT goods_attr FROM ".$GLOBALS['ecs']->table('products')." WHERE product_id=".$val['product_id']." ";
				$goods_attr = $GLOBALS['db']->getOne($sql);
				if(!empty($goods_attr))//判断选择货品组合礼包。去掉属性筛选保留货品属性说明
				{
					$goods_res[$key]['g_pa'] = 1;
					$goods_attr = explode('|',$goods_attr);
					foreach ($properties['spe'] as $k=>$v)
					{
						$goods_attr_list = array();
						foreach ($goods_attr as $gk=>$gv)
						{
							$pd = 0;
							foreach ($v['values'] as $vk=>$vv)
							{
								if($gv == $vv['id'])
								{
									$goods_attr_list= $properties['spe'][$k]['values'][$vk];
									$pd = 1;
									continue;
								}
							}
							if($pd == 1)
							{
								continue;
							}
						}
						$properties['spe'][$k]['values'] = array();
						$properties['spe'][$k]['values'][0] = $goods_attr_list;
					}
				}
			}
			$goods_res[$key]['goods_pro'] = $properties['pro'];// 商品属性
			$goods_res[$key]['goods_spe'] = $properties['spe'];// 商品规格
			$goods_res[$key]['goods_imgs_list'] =  array_slice(get_goods_gallery($val['goods_id']),0,12);
			$goods_res[$key]['product_id'] = $val['product_id'];
	
			$subtotal += $shop_price_rate * $val['goods_number'];
		}
	
		$row['goods_count'] = count($goods_res);
		$row['goods_list']    = $goods_res;
		$row['subtotal']      = price_format($subtotal);
		$row['saving']        = price_format(($subtotal - $row['package_price']));
		
	
		$package[] = $row;
	}

	if(empty($package)){
		$package = '';
	}
	
	return $package;
}


/**
 * 获得件数优惠列表
 *
 * @access  public
 * @return  array
 */
function get_volume_list($page){

	$time = gmtime();
	$size = 12;
	$sizebig = ($page - 1) * $size;
		
	$sql = "SELECT g.goods_id,p.price,p.num,p.price_type,p.product_sn FROM ".$GLOBALS['ecs']->table('price_area')." as p, "
			.$GLOBALS['ecs']->table('goods')." as g  WHERE g.is_delete!=1  and (p.price_type='volume_price' or p.price_type='sn_volume_price') 
					and g.goods_id=p.goods_id and p.areaid=0 and p.areaid_rate=".$_SESSION['area_rate_id']." and g.area_shop_price like '%".$_SESSION['area_rate_id']."%'   ";
	 
	$goods_list_num = $GLOBALS['db']->getAll($sql);

	$sql = "SELECT g.goods_id,g.goods_name,g.shop_price,g.goods_thumb FROM ".$GLOBALS['ecs']->table('goods')
	." as g  WHERE g.is_delete!=1 and g.volume_start_date <= $time and g.volume_end_date >= $time and g.is_on_sale=1 
	 and g.area_shop_price like '%".$_SESSION['area_rate_id']."%' "." group by g.goods_id  order by p.goods_id desc limit $sizebig,$size ";
	
	$goods_list = $GLOBALS['db']->getAll($sql);

	foreach ($goods_list as $k=>$v)
	{
		$sql = "SELECT price FROM ".$GLOBALS['ecs']->table('price_area')." WHERE price_type='shop_price' and goods_id=".$v['goods_id']." AND areaid=0 AND areaid_rate=".$_SESSION['area_rate_id'];
		$shop_price =$GLOBALS['db']->getOne($sql);
		$goods_list[$k]['shop_price'] = price_format($shop_price);
		$volume_list = array();
		$i=0;
		foreach ($goods_list_num as $key=>$value)
		{
			if($v['goods_id'] == $value['goods_id'])
			{
				if($value['price_type']=="sn_volume_price")
				{
						
					$sqlsn = "select goods_attr from ".$GLOBALS['ecs']->table('products')." WHERE product_sn='".$value['product_sn']."' AND areaid=0";
					$goods_atr = $GLOBALS['db']->getOne($sqlsn);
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
				$volume_list[$i]['price'] = price_format($value['price']);
				$volume_list[$i]['ze'] = round($value['price']/$shop_price,2)*10;
				$i++;
			}
		}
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




?>