<?php

/**
 * ECSHOP mobile前台公共函数
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: testyang $
 * $Id: lib_main.php 15013 2008-10-23 09:31:42Z testyang $
*/

if (!defined('IN_ECS'))
{
    die('Hacking attempt');
}

/**
 * 对输出编码
 *
 * @access  public
 * @param   string   $str
 * @return  string
 */
function encode_output($str)
{
//    if (EC_CHARSET != 'utf-8')
//    {
//        $str = ecs_iconv(EC_CHARSET, 'utf-8', $str);
//    }
    return htmlspecialchars($str);
}

/**
 * wap分页函数
 *
 * @access      public
 * @param       int     $num        总记录数
 * @param       int     $perpage    每页记录数
 * @param       int     $curr_page  当前页数
 * @param       string  $mpurl      传入的连接地址
 * @param       string  $pvar       分页变量
 */
function get_wap_pager($num, $perpage, $curr_page, $mpurl,$pvar)
{
    $multipage = '';
    if($num > $perpage)
    {
        $page = 2;
        $offset = 1;
        $pages = ceil($num / $perpage);
        $all_pages = $pages;
        $tmp_page = $curr_page;
        $setp = strpos($mpurl, '?') === false ? "?" : '&amp;';
        if($curr_page > 1)
        {
            $multipage .= "<a href=\"$mpurl${setp}${pvar}=".($curr_page-1)."\">上一页</a>";
        }
        $multipage .= $curr_page."/".$pages;
        if(($curr_page++) < $pages)
        {
            $multipage .= "<a href=\"$mpurl${setp}${pvar}=".$curr_page++."\">下一页</a><br/>";
        }
        //$multipage .= $pages > $page ? " ... <a href=\"$mpurl&amp;$pvar=$pages\"> [$pages] &gt;&gt;</a>" : " 页/".$all_pages."页";
        //$url_array = explode("?" , $mpurl);
       // $field_str = "";
       // if (isset($url_array[1]))
       // {
          //  $filed_array = explode("&amp;" , $url_array[1]);
           // if (count($filed_array) > 0)
            //{
             //   foreach ($filed_array AS $data)
              //  {
               //     $value_array = explode("=" , $data);
                //    $field_str .= "<postfield name='".$value_array[0]."' value='".encode_output($value_array[1])."'/>\n";
               // }
           // }
      //  }
        //$multipage .= "跳转到第<input type='text' name='pageno' format='*N' size='4' value='' maxlength='2' emptyok='true' />页<anchor>[GO]<go href='{$url_array[0]}' method='get'>{$field_str}<postfield name='".$pvar."' value='$(pageno)'/></go></anchor>";
        //<postfield name='snid' value='".session_id()."'/>
    }
    return $multipage;
}

/**
 * 创建分页信息
 *
 * @access  public
 * @param   string  $app            程序名称，如category
 * @param   string  $cat            分类ID
 * @param   string  $record_count   记录总数
 * @param   string  $size           每页记录数
 * @param   string  $sort           排序类型
 * @param   string  $order          排序顺序
 * @param   string  $page           当前页
 * @param   string  $keywords       查询关键字
 * @param   string  $brand          品牌
 * @param   string  $price_min      最小价格
 * @param   string  $price_max      最高价格
 * @return  void
 */
function assign_pager_mobile($app, $cat, $record_count, $size, $sort, $order, $page = 1,
                        $keywords = '', $brand = 0, $price_min = 0, $price_max = 0, $display_type = 'list', $filter_attr='', $url_format='', $sch_array='')
{
    $sch = array('keywords'  => $keywords,
                 'sort'      => $sort,
                 'order'     => $order,
                 'cat'       => $cat,
                 'brand'     => $brand,
                 'price_min' => $price_min,
                 'price_max' => $price_max,
                 'filter_attr'=>$filter_attr,
                 'display'   => $display_type
        );

    $page = intval($page);
    if ($page < 1)
    {
        $page = 1;
    }

    $page_count = $record_count > 0 ? intval(ceil($record_count / $size)) : 1;

    $pager['page']         = $page;
    $pager['size']         = $size;
    $pager['sort']         = $sort;
    $pager['order']        = $order;
    $pager['record_count'] = $record_count;
    $pager['page_count']   = $page_count;
    $pager['display']      = $display_type;

    switch ($app)
    {
        case 'category':
            $uri_args = array('cid' => $cat, 'bid' => $brand, 'price_min'=>$price_min, 'price_max'=>$price_max, 'filter_attr'=>$filter_attr, 'sort' => $sort, 'order' => $order, 'display' => $display_type);
            break;
        case 'article_cat':
            $uri_args = array('acid' => $cat, 'sort' => $sort, 'order' => $order);
            break;
        case 'brand':
            $uri_args = array('cid' => $cat, 'bid' => $brand, 'sort' => $sort, 'order' => $order, 'display' => $display_type);
            break;
        case 'search':
            $uri_args = array('cid' => $cat, 'bid' => $brand, 'sort' => $sort, 'order' => $order);
            break;
        case 'exchange':
            $uri_args = array('cid' => $cat, 'integral_min'=>$price_min, 'integral_max'=>$price_max, 'sort' => $sort, 'order' => $order, 'display' => $display_type);
            break;
        case 'recommend':
            $uri_args = array('act' => $cat, 'sort' => $sort, 'order' => $order);
            break;
    }
    /* 分页样式 */
    $pager['styleid'] = isset($GLOBALS['_CFG']['page_style'])? intval($GLOBALS['_CFG']['page_style']) : 0;

    $page_prev  = ($page > 1) ? $page - 1 : 1;
    $page_next  = ($page < $page_count) ? $page + 1 : $page_count;
    if ($pager['styleid'] == 0)
    {
        if (!empty($url_format))
        {
            $pager['page_first'] = $url_format . 1;
            $pager['page_prev']  = $url_format . $page_prev;
            $pager['page_next']  = $url_format . $page_next;
            $pager['page_last']  = $url_format . $page_count;
        }
        else
        {
            $pager['page_first'] = build_uri($app, $uri_args, '', 1, $keywords);
            $pager['page_prev']  = build_uri($app, $uri_args, '', $page_prev, $keywords);
            $pager['page_next']  = build_uri($app, $uri_args, '', $page_next, $keywords);
            $pager['page_last']  = build_uri($app, $uri_args, '', $page_count, $keywords);
        }
        $pager['array']      = array();

        for ($i = 1; $i <= $page_count; $i++)
        {
            $pager['array'][$i] = $i;
        }
    }
    else
    {
        $_pagenum = 5;     // 显示的页码
        $_offset = 2;       // 当前页偏移值
        $_from = $_to = 0;  // 开始页, 结束页
        if($_pagenum > $page_count)
        {
            $_from = 1;
            $_to = $page_count;
        }
        else
        {
            $_from = $page - $_offset;
            $_to = $_from + $_pagenum - 1;
            if($_from < 1)
            {
                $_to = $page + 1 - $_from;
                $_from = 1;
                if($_to - $_from < $_pagenum)
                {
                    $_to = $_pagenum;
                }
            }
            elseif($_to > $page_count)
            {
                $_from = $page_count - $_pagenum + 1;
                $_to = $page_count;
            }
        }
        if (!empty($url_format))
        {
            $pager['page_first'] = ($page - $_offset > 1 && $_pagenum < $page_count) ? $url_format . 1 : '';
            $pager['page_prev']  = ($page > 1) ? $url_format . $page_prev : '';
            $pager['page_next']  = ($page < $page_count) ? $url_format . $page_next : '';
            $pager['page_last']  = ($_to < $page_count) ? $url_format . $page_count : '';
            $pager['page_kbd']  = ($_pagenum < $page_count) ? true : false;
            $pager['page_number'] = array();
            for ($i=$_from;$i<=$_to;++$i)
            {
                $pager['page_number'][$i] = $url_format . $i;
            }
        }
        else
        {
            $pager['page_first'] = ($page - $_offset > 1 && $_pagenum < $page_count) ? build_uri($app, $uri_args, '', 1, $keywords) : '';
            $pager['page_prev']  = ($page > 1) ? build_uri($app, $uri_args, '', $page_prev, $keywords) : '';
            $pager['page_next']  = ($page < $page_count) ? build_uri($app, $uri_args, '', $page_next, $keywords) : '';
            $pager['page_last']  = ($_to < $page_count) ? build_uri($app, $uri_args, '', $page_count, $keywords) : '';
            $pager['page_kbd']  = ($_pagenum < $page_count) ? true : false;
            $pager['page_number'] = array();
            for ($i=$_from;$i<=$_to;++$i)
            {
                $pager['page_number'][$i] = build_uri($app, $uri_args, '', $i, $keywords);
            }
        }
    }
    if (!empty($sch_array))
    {
        $pager['search'] = $sch_array;
    }
    else
    {
        $pager['search']['category'] = $cat;
        foreach ($sch AS $key => $row)
        {
            $pager['search'][$key] = $row;
        }
    }

    $GLOBALS['smarty']->assign('pager', $pager);
}
/**
 * 获得推荐商品
 *
 * @access  public
 * @param   string      $type       推荐类型，可以是 best, new, hot
 * @return  array
 */
function get_recommend_goods_mobile($type,$brand_id,$size, $page, $sort, $order)
{
    if (!in_array($type, array('best', 'new', 'hot')))
    {
        return array();
    }
    $where = '';
    /*$sort = 'g.'.$sort;*/
    if($type == 'best'){
        $where .= " AND g.is_best = 1 ";
    }
    if($type == 'hot'){
        $where .= " AND g.is_hot = 1 ";
    }
    if($type == 'new'){
        $where .= " AND g.is_new = 1 ";
    }
    if($brand_id !== 0){
        $where .= " AND g.brand_id = '$brand_id' ";
    }
    if($_SESSION['area_rate_id']>0){
        $where .= " AND g.area_shop_price like '%".$_SESSION['area_rate_id']."%' "; //显示该地区价格
    }
    
    //取不同推荐对应的商品
    static $type_goods = array();
    if (empty($type_goods[$type]))
    {
        //初始化数据
        $type_goods['best'] = array();
        $type_goods['new'] = array();
        $type_goods['hot'] = array();
        $data = read_static_cache('recommend_goods');
      
        if ($data === false)
        {
            $sql = "SELECT g.goods_id, g.is_best, g.is_new, g.is_hot, g.is_promote, b.brand_name,g.sort_order " .
               " FROM " . $GLOBALS['ecs']->table('goods') . " AS g " .
               " LEFT JOIN " . $GLOBALS['ecs']->table('brand') . " AS b ON b.brand_id = g.brand_id " .
               " WHERE g.is_on_sale = 1 AND g.is_alone_sale = 1 AND g.is_delete = 0 ".$where.
               "ORDER BY $sort $order";
            
            $start = ($page - 1) * $size;
            if($start == 1){
                $sql .= ' LIMIT ' . $size;
            }
            else{
                $sql .= ' LIMIT ' . $start . ', ' . $size;
            }
            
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
        $type2lib = array('best'=>'recommend_best', 'new'=>'recommend_new', 'hot'=>'recommend_hot');
        if (empty($type_array))
        {
            foreach($type2lib as $key => $data)
            {
                if (!empty($goods_data[$key]))
                {

                    if ($order_type == 0)
                    {
                        //usort($goods_data[$key], 'goods_sort');
                        $rand_key = array_slice($goods_data[$key], 0, $size);
                        foreach($rand_key as $key_data)
                        {
                            $type_array[$key][] = $key_data['goods_id'];
                        }
                    }
                    else
                    {
                        $rand_key = array_rand($goods_data[$key], $size);
                        if ($size == 1)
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
                "IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS shop_price, ".
                "promote_start_date, promote_end_date, g.goods_brief, g.goods_thumb, g.goods_img, RAND() AS rnd " .
                'FROM ' . $GLOBALS['ecs']->table('goods') . ' AS g ' .
                "LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
                "ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' ";
        $type_merge = array_merge($type_array['new'], $type_array['best'], $type_array['hot']);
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
            $dl_goods = 0;
            $sql = " SELECT dl_goods FROM ".$GLOBALS['ecs']->table('goods')." WHERE goods_id=".$row['goods_id'];
            $dl_goods = $GLOBALS['db']->getOne($sql);
            
            if ($row['promote_price'] > 0)
            {
                $promote_price = bargain_price($row['promote_price'], $row['promote_start_date'], $row['promote_end_date']);
                if($promote_price > 0)
                {
                    //$_SESSION['area_rate_id']
                    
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

            $goods[$idx]['id']           = $row['goods_id'];
            $goods[$idx]['name']         = $row['goods_name'];
            $goods[$idx]['brief']        = $row['goods_brief'];
            $goods[$idx]['brand_name']   = isset($goods_data['brand'][$row['goods_id']]) ? $goods_data['brand'][$row['goods_id']] : '';
            $goods[$idx]['goods_style_name']   = add_style($row['goods_name'],$row['goods_name_style']);

            $goods[$idx]['short_name']   = $GLOBALS['_CFG']['goods_name_length'] > 0 ?
                                               sub_str($row['goods_name'], $GLOBALS['_CFG']['goods_name_length']) : $row['goods_name'];
            $goods[$idx]['short_style_name']   = add_style($goods[$idx]['short_name'],$row['goods_name_style']);
          //  $row['market_price'] = get_price_area($row['goods_id'],0,'market_price',0,0,$_SESSION['area_rate_id']);
         //   $goods[$idx]['market_price'] = price_format($row['market_price']);
            if($_SESSION['area_rate_id'] > 0)
            {
                if($dl_pd==1&&$dl_goods==1)
                {
                    $sql = "SELECT price,num FROM ".$GLOBALS['ecs']->table('price_area')."  WHERE  (price_type='volume_price' or price_type='sn_volume_price') and goods_id=".$row['goods_id']." and areaid=0 and areaid_rate=4 order by price " ;
                     
                }else 
                {
                    $sql = "SELECT price,num FROM ".$GLOBALS['ecs']->table('price_area')."  WHERE  (price_type='volume_price' or price_type='sn_volume_price') and goods_id=".$row['goods_id']." and areaid=0 and areaid_rate=".$_SESSION['area_rate_id']." order by price " ;
                     
                }
                 
                $goods_list_num = $GLOBALS['db']->getRow($sql);
                
                    if($dl_pd==1&&$dl_goods==1)
                    {
                        $shop_price_rate = get_price_area($row['goods_id'],0,'shop_price',0,0,4);//取地区促销价格
                    }else 
                    {
                        $shop_price_rate = get_price_area($row['goods_id'],0,'shop_price',0,0,$_SESSION['area_rate_id']);//取地区促销价格
                    }
                    
                    
                    $p_type = get_promotion_info($row['goods_id']);
                    if(!empty($p_type)){
                    
                        if($p_type[0]['act_range']==3)
                        {
                            $xlh = unserialize($p_type[0]['buy']);
                            $xlh_key = count($xlh);
                            foreach ($xlh as $key=>$v)
                            {
                                if($key==$xlh_key)
                                {
                                    $zk_price = $shop_price_rate*$v/10;
                                }
                                
                                if(isset($v['buy'])&&$v['buy']>0&&isset($v[$_SESSION['area_rate_id']])&&$v[$_SESSION['area_rate_id']]>0)
                                {
                                    $zk_price = $v[$_SESSION['area_rate_id']]/$v['buy'];
                                }

                                if($dl_pd==1&&$dl_goods==1)
                                {
                                    //$goods[$idx]['promotion_type']['act_name'] = $p_type[0]['act_name']; //参加的活动
                                    
                                     $goods[$idx]['promotion_type']['act_price'] ='HKD $ '.$zk_price;
                                }else 
                                {
                                    $goods[$idx]['promotion_type']['act_name'] = $p_type[0]['act_name']; //参加的活动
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
                    
                    
                    $time = gmtime();
                    $sql = "SELECT goods_id from ".$GLOBALS['ecs']->table('goods')." WHERE volume_start_date <= $time and volume_end_date >= $time and goods_id=".$row['goods_id'] ;
                    $pan_s = $GLOBALS['db']->getOne($sql);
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
                
                
            }else
            {
                $goods[$idx]['shop_price']   = price_format($row['shop_price']);
            }
            $goods[$idx]['thumb']        = get_image_path($row['goods_id'], $row['goods_thumb'], true);
           // $goods[$idx]['goods_img']    = get_image_path($row['goods_id'], $row['goods_img']);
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
    return $type_goods[$type];
}
/**
 * 获得推荐商品总数
 *
 * @access  public
 * @param   string      $type       推荐类型，可以是 best, new, hot
 * @return  array
 */
function get_recommend_goods_num($type,$brand_id)
{
    if (!in_array($type, array('best', 'new', 'hot')))
    {
        return array();
    }
    $where = '';
    
    if($type == 'best'){
        $where .= " AND g.is_best = 1 ";
    }
    if($type == 'hot'){
        $where .= " AND g.is_hot = 1 ";
    }
    if($type == 'new'){
        $where .= " AND g.is_new = 1 ";
    }
    if($brand_id !== 0){
        $where .= " AND g.brand_id = '$brand_id' ";
    }
    if($_SESSION['area_rate_id']>0){
        $where .= " AND g.area_shop_price like '%".$_SESSION['area_rate_id']."%' "; //显示该地区价格
    }
    
    //取不同推荐对应的商品
    static $type_goods = array();
    if (empty($type_goods[$type]))
    {
        //初始化数据
        $type_goods['best'] = array();
        $type_goods['new'] = array();
        $type_goods['hot'] = array();
        $data = read_static_cache('recommend_goods');
      
        if ($data === false)
        {
            $sql = "SELECT g.goods_id, g.is_best, g.is_new, g.is_hot, g.is_promote, b.brand_name,g.sort_order " .
               " FROM " . $GLOBALS['ecs']->table('goods') . " AS g " .
               " LEFT JOIN " . $GLOBALS['ecs']->table('brand') . " AS b ON b.brand_id = g.brand_id " .
               " WHERE g.is_on_sale = 1 AND g.is_alone_sale = 1 AND g.is_delete = 0 ".$where;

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
            write_static_cache('recommend_goods', $goods_data);
        }
        else
        {
            $goods_data = $data;
        }   
    }
    return count($goods_data[$type]);
}
/**
 * 返回尾文件
 *
 * @return  string
 */
function get_footer()
{
    if ($_SESSION['user_id'] > 0)
    {
        $footer = "<br/><a href='user.php?act=user_center'>用户中心</a>|<a href='user.php?act=logout'>退出</a>|<a href='javascript:scroll(0,0)' hidefocus='true'>回到顶部</a><br/>Copyright 2009<br/>Powered by ECShop v2.7.2";
    }
    else
    {
        $footer = "<br/><a href='user.php?act=login'>登陆</a>|<a href='user.php?act=register'>免费注册</a>|<a href='javascript:scroll(0,0)' hidefocus='true'>回到顶部</a><br/>Copyright 2009<br/>Powered by ECShop v2.7.2";
    }

    return $footer;
}

/**
 * 返回活动列表
 *
 * @return  array();
 */
function get_pan(){
    $now = gmtime();
    $sql = "SELECT count(*) FROM " . $GLOBALS['ecs']->table('goods_activity'). " WHERE `start_time` <= '$now' AND `end_time` >= '$now' AND `act_type` = '4' and areaid like '%".$_SESSION['area_rate_id']."%' ORDER BY `end_time`";
    $res1 = $GLOBALS['db']->getOne($sql);
    $goods_list_pan = get_promote_goods();

    $package_pan = 0;
    $promote_pan = 0;
    $volume_pan = 0;
    $group_pan = 0;
    $count_group = group_buy_count();
    
    if($res1 == 0)
    {
      $package_pan = 1;
    }
    
    if($count_group > 0)
    {
      $group_pan = 1;
    }
    
    if(empty($goods_list_pan)||count($goods_list_pan) == 0)
    {
      $promote_pan = 1;
    }
    $sql = "SELECT count(*) FROM ".$GLOBALS['ecs']->table('price_area')." as p, ".$GLOBALS['ecs']->table('goods')." as g  WHERE g.is_delete!=1  and (p.price_type='volume_price' or p.price_type='sn_volume_price') and g.goods_id=p.goods_id and p.areaid=0 and p.areaid_rate=".$_SESSION['area_rate_id']." and g.area_shop_price like '%".$_SESSION['area_rate_id']."%'   ";
    $volume = $GLOBALS['db']->getOne($sql);
    if(empty($volume)||count($volume) == 0)
    {
      $volume_pan = 1;
    }
    
    $data['group_pan']   = $group_pan ;   //团购判断存在
    $data['package_pan'] = $package_pan ; //熱銷組合判断存在
    $data['promote_pan'] = $promote_pan ; //限時速銷判断存在
    $data['volume_pan']  = $volume_pan ;  //限時速銷判断存在
    return $data;
}


/**
 * 取得当前位置和页面标题
 *
 * @access  public
 * @param   integer     $cat    分类编号（只有商品及分类、文章及分类用到）
 * @param   string      $str    商品名、文章标题或其他附加的内容（无链接）
 * @return  array
 */
function assign_ur_here_mobile($cat = 0, $str = '',$type_f = 0)
{
	/* 判断是否重写，取得文件名 */
	$cur_url = basename(PHP_SELF);
	if (intval($GLOBALS['_CFG']['rewrite']))
	{
		$filename = strpos($cur_url,'-') ? substr($cur_url, 0, strpos($cur_url,'-')) : substr($cur_url, 0, -4);
	}
	else
	{
		$filename = substr($cur_url, 0, -4);
	}

	/* 初始化“页面标题”和“当前位置” */
	$page_title = $GLOBALS['_CFG']['shop_title'];

	if($type_f == 0)
	{
		$ur_here    = '<li class="breadcrumb-item"><a href=".">' . $GLOBALS['_LANG']['home'] . '</a>';
	}else
	{
		$ur_here    = '<li class="breadcrumb-item"><a href=".">' . '</a>&nbsp;<a href="search.php">全部</a></li>';
	}

	/* 根据文件名分别处理中间的部分 */
	if ($filename != 'index')
	{
		/* 处理有分类的 */
		if (in_array($filename, array('category', 'goods', 'article_cat', 'article', 'brand')))
		{
			/* 商品分类或商品 */
			if ('category' == $filename || 'goods' == $filename || 'brand' == $filename)
			{
				if ($cat > 0)
				{
					$cat_arr = get_parent_cats($cat);

					$key     = 'cid';
					$type    = 'category';
				}
				else
				{
					$cat_arr = array();
				}
			}
			/* 文章分类或文章 */
			elseif ('article_cat' == $filename || 'article' == $filename)
			{
				if ($cat > 0)
				{
					$cat_arr = get_article_parent_cats($cat);

					$key  = 'acid';
					$type = 'article_cat';
				}
				else
				{
					$cat_arr = array();
				}
			}

			/* 循环分类 */
			if (!empty($cat_arr) &&$type_f==0)
			{
				krsort($cat_arr);
				foreach ($cat_arr AS $val)
				{
					$page_title = htmlspecialchars($val['cat_name']) . '_' . $page_title;
					$args       = array($key => $val['cat_id']);
					$ur_here   .= ' <code>&gt;</code> <a href="' . build_uri($type, $args, $val['cat_name']) . '">' .
							htmlspecialchars($val['cat_name']) . '</a>';
				}
			}else if(!empty($cat_arr) )
			{
				krsort($cat_arr);
				$i  = 0;
				foreach ($cat_arr AS $key=>$val)
				{
					$page_title = htmlspecialchars($val['cat_name']) . '_' . $page_title;
					$args       = array($key => $val['cat_id']);
					$i++;
					if($i == (count($cat_arr)))
					{
						$ur_here   .= '  <li class="breadcrumb-item"><a href="' . "category.php?id=".$val['cat_id'] . '">' .
								htmlspecialchars($val['cat_name']) . '</a></li>';
					}else
					{
						$ur_here   .= '  <li class="breadcrumb-item"><a href="' . "category.php?id=".$val['cat_id'] . '">' .
								htmlspecialchars($val['cat_name']) . '</a>></li>';
					}
				}
			}
		}
		/* 处理无分类的 */
		else
		{
			/* 团购 */
			if ('group_buy' == $filename)
			{
				$page_title = $GLOBALS['_LANG']['group_buy_goods'] . '_' . $page_title;
				$args       = array('gbid' => '0');
				$ur_here   .= ' <code>&gt;</code> <a href="group_buy.php">' .
						$GLOBALS['_LANG']['group_buy_goods'] . '</a>';
			}
			/* 拍卖 */
			elseif ('auction' == $filename)
			{
				$page_title = $GLOBALS['_LANG']['auction'] . '_' . $page_title;
				$args       = array('auid' => '0');
				$ur_here   .= ' <code>&gt;</code> <a href="auction.php">' .
						$GLOBALS['_LANG']['auction'] . '</a>';
			}
			/* 夺宝 */
			elseif ('snatch' == $filename)
			{
				$page_title = $GLOBALS['_LANG']['snatch'] . '_' . $page_title;
				$args       = array('id' => '0');
				$ur_here   .= ' <code> &gt; </code><a href="snatch.php">' .                                 $GLOBALS['_LANG']['snatch_list'] . '</a>';
			}
			/* 批发 */
			elseif ('wholesale' == $filename)
			{
				$page_title = $GLOBALS['_LANG']['wholesale'] . '_' . $page_title;
				$args       = array('wsid' => '0');
				$ur_here   .= ' <code>&gt;</code> <a href="wholesale.php">' .
						$GLOBALS['_LANG']['wholesale'] . '</a>';
			}
			/* 积分兑换 */
			elseif ('exchange' == $filename)
			{
				$page_title = $GLOBALS['_LANG']['exchange'] . '_' . $page_title;
				$args       = array('wsid' => '0');
				$ur_here   .= ' <code>&gt;</code> <a href="exchange.php">' .
						$GLOBALS['_LANG']['exchange'] . '</a>';
			}
			/* 其他的在这里补充 */
		}
	}

	/* 处理最后一部分 */
	if (!empty($str))
	{
		$page_title  = $str . '_' . $page_title;
		//$ur_here    .= ' <code>&gt;</code> ' . $str;
		$ur_here    .= '<li class="breadcrumb-item">' . $str.'</li>';
	}

	/* 返回值 */
	return array('title' => $page_title, 'ur_here' => $ur_here);
}

/**
 * 显示一个提示信息
 *
 * @access  public
 * @param   string  $content
 * @param   string  $link
 * @param   string  $href
 * @param   string  $type               信息类型：warning, error, info
 * @param   string  $auto_redirect      是否自动跳转
 * @return  void
 */
function show_message_html($content, $links = '', $hrefs = '', $type = 'info', $auto_redirect = true)
{
    assign_template();

    $msg['content'] = $content;
    if (is_array($links) && is_array($hrefs))
    {
        if (!empty($links) && count($links) == count($hrefs))
        {
            foreach($links as $key =>$val)
            {
                $msg['url_info'][$val] = $hrefs[$key];
            }
            $msg['back_url'] = $hrefs['0'];
        }
    }
    else
    {
        $link   = empty($links) ? $GLOBALS['_LANG']['back_up_page'] : $links;
        $href    = empty($hrefs) ? 'javascript:history.back()'       : $hrefs;
        $msg['url_info'][$link] = $href;
        $msg['back_url'] = $href;
    }

    $msg['type']    = $type;
    $position = assign_ur_here(0, $GLOBALS['_LANG']['sys_msg']);
    $GLOBALS['smarty']->assign('page_title', $position['title']);   // 页面标题
    $GLOBALS['smarty']->assign('ur_here',    $position['ur_here']); // 当前位置

    if (is_null($GLOBALS['smarty']->get_template_vars('helps')))
    {
        $GLOBALS['smarty']->assign('helps', get_shop_help()); // 网店帮助
    }

    $GLOBALS['smarty']->assign('auto_redirect', $auto_redirect);
    $GLOBALS['smarty']->assign('message', $msg);
    $GLOBALS['smarty']->display('message.html');

    exit;
}


?>