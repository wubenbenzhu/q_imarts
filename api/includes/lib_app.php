<?php

/**
 * ECSHOP 前台公用函数库 app
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: liubo $
 * $Id: lib_main.php 17217 2011-01-19 06:29:08Z liubo $
*/

if (!defined('IN_ECS'))
{
    die('Hacking attempt');
}

/**
 * 添加商品到购物车 App
 *
 * @access  public
 * @param   integer $goods_id   商品编号
 * @param   integer $num        商品数量
 * @param   array   $spec       规格值对应的id数组
 * @param   integer $parent     基本件
 * @return  boolean
 */
function addto_cart_app($goods_id, $num = 1, $spec = array(), $parent = 0,$user_id,$rate=0)
{

    $time = gmtime();
    $user_rank = 0;
    $discount = 1;
    $sql = 'SELECT u.user_money,u.email, u.pay_points, u.user_rank, u.rank_points, '.
        ' IFNULL(b.type_money, 0) AS user_bonus, u.last_login, u.last_ip'.
        ' FROM ' .$GLOBALS['ecs']->table('users'). ' AS u ' .
        ' LEFT JOIN ' .$GLOBALS['ecs']->table('user_bonus'). ' AS ub'.
        ' ON ub.user_id = u.user_id AND ub.used_time = 0 ' .
        ' LEFT JOIN ' .$GLOBALS['ecs']->table('bonus_type'). ' AS b'.
        " ON b.type_id = ub.bonus_type_id AND b.use_start_date <= '$time' AND b.use_end_date >= '$time' ".
        " WHERE u.user_id = '$user_id'";

    $users = $GLOBALS['db']->getRow($sql);
    /* 取得用户等级和折扣 */
    if ($users['user_rank'] == 0)
    {
        // 非特殊等级，根据等级积分计算用户等级（注意：不包括特殊等级）
        $sql = 'SELECT rank_id, discount FROM ' . $GLOBALS['ecs']->table('user_rank') . " WHERE special_rank = '0' AND min_points <= " . intval($users['rank_points']) . ' AND max_points > ' . intval($users['rank_points']);
        if ($row = $GLOBALS['db']->getRow($sql))
        {
            $user_rank = $row['rank_id'];
            $discount  = $row['discount'] / 100.00;
        }
        else
        {
            $user_rank = 0;
            $discount  = 1;
        }
    }
    else
    {
        // 特殊等级
        $sql = 'SELECT rank_id, discount FROM ' . $GLOBALS['ecs']->table('user_rank') . " WHERE rank_id = '$users[user_rank]'";
        if ($row = $GLOBALS['db']->getRow($sql))
        {
            $user_rank = $row['rank_id'];
            $discount  = $row['discount'] / 100.00;
        }
        else
        {
            $user_rank = 0;
            $discount  = 1;
        }
    }


    $GLOBALS['err']->clean();
    $_parent_id = $parent;

    /* 取得商品信息 */
    $sql = "SELECT g.goods_name, g.goods_sn, g.is_on_sale, g.is_real, g.fuwu,".
        "g.market_price, g.shop_price AS org_price, g.promote_price, g.promote_start_date, ".
        "g.promote_end_date, g.goods_weight, g.integral, g.extension_code, g.fen_cheng,g.is_jimai,g.suppliers_id,".
        "g.goods_number, g.is_alone_sale, g.is_shipping,".
        "IFNULL(mp.user_price, g.shop_price * '$discount') AS shop_price ".
        " FROM " .$GLOBALS['ecs']->table('goods'). " AS g ".
        " LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
        "ON mp.goods_id = g.goods_id AND mp.user_rank = '$user_rank' ".
        " WHERE g.goods_id = '$goods_id'" .
        " AND g.is_delete = 0";
    $goods = $GLOBALS['db']->getRow($sql);
    if($rate > 0)
    {
        $goods['market_price'] = get_price_area_app($goods_id,0,'market_price',0,0,$rate,$user_rank);//取地区促销价格

    }
    if (empty($goods))
    {
        $GLOBALS['err']->add($GLOBALS['_LANG']['goods_not_exists'], ERR_NOT_EXISTS);

        return false;
    }

    /* 如果是作为配件添加到购物车的，需要先检查购物车里面是否已经有基本件 */
    if ($parent > 0)
    {
        $sql = "SELECT COUNT(*) FROM " . $GLOBALS['ecs']->table('cart') .
            " WHERE goods_id='$parent' AND session_id='" . SESS_ID . "' AND extension_code <> 'package_buy' AND zengsong=0 and is_jianshu=0 ";
        if ($GLOBALS['db']->getOne($sql) == 0)
        {

            $GLOBALS['err']->add($GLOBALS['_LANG']['no_basic_goods'], ERR_NO_BASIC_GOODS);

            return false;
        }
    }

    /* 是否正在销售 */
    if ($goods['is_on_sale'] == 0)
    {
        $GLOBALS['err']->add($GLOBALS['_LANG']['not_on_sale'], ERR_NOT_ON_SALE);

        return false;
    }

    /* 不是配件时检查是否允许单独销售 */
    if (empty($parent) && $goods['is_alone_sale'] == 0)
    {
        $GLOBALS['err']->add($GLOBALS['_LANG']['cannt_alone_sale'], ERR_CANNT_ALONE_SALE);

        return false;
    }

    /* 如果商品有规格则取规格商品信息 配件除外 */
    $sql = "SELECT * FROM " .$GLOBALS['ecs']->table('products'). " WHERE goods_id = '$goods_id' LIMIT 0, 1";
    $prod = $GLOBALS['db']->getRow($sql);

    /*if (is_spec($spec) && !empty($prod))
    {
        $product_info = get_products_info2($goods_id, $spec);
    }*/
    $product_info = get_products_info2($goods_id, $spec,0);
    $product_sn = 0;
    $product_id = 0;
    $areaid_p = 0;
    if (empty($product_info))
    {

        $product_info = array('product_number' => '', 'product_id' => 0);
        $product_id = 0;
    }else
    {
        $product_id = $product_info['product_id'];
        $product_sn  = $product_info['product_sn'];
        $areaid_p = $product_info['areaid'];
    }

    /* 检查：库存 */
    if ($GLOBALS['_CFG']['use_storage'] == 1)
    {

        //改 检查：商品购买数量是否大于独立库存  long start
        /* if($product_info['product_number']){*/

        // 取货品库存
        if ($num > $product_info['product_number'])
        {
            $GLOBALS['err']->add(sprintf($GLOBALS['_LANG']['shortage'], $product_info['product_number']), ERR_OUT_OF_STOCK);

            return false;
        }

    }

    /* 计算商品的促销价格 */
    $spec_price             = spec_price_app($spec,$goods_id,$rate,$user_rank);
    $goods_price            = get_final_price_new_app($goods_id, $num, true, $spec,$areaid_p,$product_sn,$discount,$user_rank);

    $goods['market_price'] += $spec_price;
    $goods_attr             = get_goods_attr_info_app($goods_id,$spec,$rate);
    $goods_attr_id          = join(',', $spec);

    if($goods['is_jimai'] == 1)
    {
        $fencheng = $goods['fen_cheng'];
        if(strpos($goods['fen_cheng'], '%'))
        {
            $a=substr($goods['fen_cheng'],0,-1);
            $fencheng = $goods['market_price']*$a/100;
        }
    }else
    {
        $fencheng = 0;
    }


    /* 初始化要插入购物车的基本件数据 */
    $parent = array(
        'user_id'       => $_SESSION['user_id'],
        'session_id'    => SESS_ID,
        'goods_id'      => $goods_id,
        'goods_sn'      => addslashes($goods['goods_sn']),
        'product_id'    => $product_info['product_id'],
        'goods_name'    => addslashes($goods['goods_name']),
        'market_price'  => $goods['market_price'],
        'goods_attr'    => addslashes($goods_attr),
        'goods_attr_id' => $goods_attr_id,
        'is_real'       => $goods['is_real'],
        'extension_code'=> $goods['extension_code'],
        'is_gift'       => 0,
        'is_shipping'   => $goods['is_shipping'],
        'rec_type'      => CART_GENERAL_GOODS,
        'areaid' 		=> $_SESSION['area_rate_id'],
        'suppliers_id' 	=> $goods['suppliers_id'],
        'fuwu' 	=> $goods['fuwu'],
        'fen_cheng'		=> $fencheng
    );

    /* 如果该配件在添加为基本件的配件时，所设置的“配件价格”比原价低，即此配件在价格上提供了优惠， */
    /* 则按照该配件的优惠价格卖，但是每一个基本件只能购买一个优惠价格的“该配件”，多买的“该配件”不享 */
    /* 受此优惠 */
    $basic_list = array();
    $sql = "SELECT parent_id, goods_price " .
        "FROM " . $GLOBALS['ecs']->table('group_goods') .
        " WHERE goods_id = '$goods_id'" .
        " AND goods_price < '$goods_price'" .
        " AND parent_id = '$_parent_id'" .
        " ORDER BY goods_price";
    $res = $GLOBALS['db']->query($sql);
    while ($row = $GLOBALS['db']->fetchRow($res))
    {

        $row['goods_price']  = get_price_area_app($row['parent_id'],0,'pei_price',$goods_id,0,$rate,$user_rank);//取地区价格



        $basic_list[$row['parent_id']] = $row['goods_price'];
    }

    /* 取得购物车中该商品每个基本件的数量 */
    $basic_count_list = array();
    if ($basic_list)
    {
        $sql = "SELECT goods_id, SUM(goods_number) AS count " .
            "FROM " . $GLOBALS['ecs']->table('cart') .
            " WHERE session_id = '" . SESS_ID . "'" .
            " AND parent_id = 0" .
            " AND extension_code <> 'package_buy' " .
            " AND goods_id " . db_create_in(array_keys($basic_list)) .
            " AND zengsong = 0 ".
            " GROUP BY goods_id";
        $res = $GLOBALS['db']->query($sql);
        while ($row = $GLOBALS['db']->fetchRow($res))
        {
            $basic_count_list[$row['goods_id']] = $row['count'];
        }
    }

    /* 取得购物车中该商品每个基本件已有该商品配件数量，计算出每个基本件还能有几个该商品配件 */
    /* 一个基本件对应一个该商品配件 */
    if ($basic_count_list)
    {
        $sql = "SELECT parent_id, SUM(goods_number) AS count " .
            "FROM " . $GLOBALS['ecs']->table('cart') .
            " WHERE session_id = '" . SESS_ID . "'" .
            " AND goods_id = '$goods_id'" .
            " AND extension_code <> 'package_buy'  " .
            " AND parent_id " . db_create_in(array_keys($basic_count_list)) .
            " AND zengsong = 0 ".
            " GROUP BY parent_id";
        $res = $GLOBALS['db']->query($sql);
        while ($row = $GLOBALS['db']->fetchRow($res))
        {
            $basic_count_list[$row['parent_id']] -= $row['count'];
        }
    }

    /* 循环插入配件 如果是配件则用其添加数量依次为购物车中所有属于其的基本件添加足够数量的该配件 */
    foreach ($basic_list as $parent_id => $fitting_price)
    {
        /* 如果已全部插入，退出 */
        if ($num <= 0)
        {
            break;
        }

        /* 如果该基本件不再购物车中，执行下一个 */
        if (!isset($basic_count_list[$parent_id]))
        {
            continue;
        }

        /* 如果该基本件的配件数量已满，执行下一个基本件 */
        if ($basic_count_list[$parent_id] <= 0)
        {
            continue;
        }

        /* 作为该基本件的配件插入 */
        $parent['goods_price']  = max($fitting_price, 0) + $spec_price; //允许该配件优惠价格为0
        $parent['goods_number'] = min($num, $basic_count_list[$parent_id]);
        $parent['parent_id']    = $parent_id;

        /* 添加 */
        $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('cart'), $parent, 'INSERT');

        /* 改变数量 */
        $num -= $parent['goods_number'];
    }

    /* 如果数量不为0，作为基本件插入 */
    if ($num > 0)
    {
        $pwhere = '';
        if($product_id !=0)
        {
            $pwhere = " AND product_id=".$product_id;
        }
        /* 检查该商品是否已经存在在购物车中 */
        $sql = "SELECT goods_number FROM " .$GLOBALS['ecs']->table('cart').
            " WHERE session_id = '" .SESS_ID. "' AND goods_id = '$goods_id' ".$pwhere.
            " AND parent_id = 0 AND goods_attr = '" .get_goods_attr_info_app($goods_id,$spec,$rate). "' " .
            " AND extension_code not like '%package_buy%' and dl_dlsp=1   " .
            " AND rec_type = 'CART_GENERAL_GOODS' and zengsong=0 and is_jianshu=0 ";

        $row = $GLOBALS['db']->getRow($sql);

        if($row) //如果购物车已经有此物品，则更新
        {
            $num += $row['goods_number'];
            if(is_spec($spec) && !empty($prod) )
            {
                $goods_storage=$product_info['product_number'];
            }
            else
            {
                $goods_storage=$goods['goods_number'];
            }
            if ($GLOBALS['_CFG']['use_storage'] == 0 || $num <= $goods_storage)
            {
                $goods_price = get_final_price_new_app($goods_id, $num, true, $spec,$areaid_p,$product_sn,$discount,$user_rank);
                // if($_SESSION['yuming'] !=)


                $sql = "UPDATE " . $GLOBALS['ecs']->table('cart') . " SET goods_number = '$num'" .
                    " , goods_price = '$goods_price'".
                    " WHERE session_id = '" .SESS_ID. "' AND goods_id = '$goods_id' ".
                    " AND parent_id = 0 AND goods_attr = '" .get_goods_attr_info_app($goods_id,$spec,$rate). "' " .
                    " AND extension_code <> 'package_buy' " .
                    "AND rec_type = 'CART_GENERAL_GOODS' AND  product_id=".$product_id." AND zengsong=0 and is_jianshu=0";
                $GLOBALS['db']->query($sql);
            }
            else
            {
                $GLOBALS['err']->add(sprintf($GLOBALS['_LANG']['shortage'], $num), ERR_OUT_OF_STOCK);

                return false;
            }
        }
        else //购物车没有此物品，则插入
        {
            $goods_price =  get_final_price_new($goods_id, $num, true, $spec,$areaid_p,$product_sn,$discount,$user_rank);

            $parent['goods_price']  = max($goods_price, 0);

            $parent['goods_number'] = $num;
            $parent['parent_id']    = 0;
            $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('cart'), $parent, 'INSERT');
        }
    }

    /* 把赠品删除 */
    $sql = "DELETE FROM " . $GLOBALS['ecs']->table('cart') . " WHERE session_id = '" . SESS_ID . "' AND is_gift <> 0 and zengsong = 0 ";
    $GLOBALS['db']->query($sql);
    update_cart_volume_price2($goods_id,$areaid_p,$product_sn,$spec);
    return true;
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
function get_price_area_app($goods_id = 0,$product_sn = 0,$price_type = '',$hd_id = 0,$num = 0,$area_rate = 0,$user_r=0)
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
    if($price_type=='attr_price' && $price>0&&!empty($user_r)&&$user_r>0)//处理属性商品加价问题
    {
        $sql = "SELECT discount,dl_discount,dl_pd FROM ".$GLOBALS['ecs']->table('user_rank')." WHERE rank_id=".$user_r;
        $user_rank = $GLOBALS['db']->getRow($sql);

        if($user_rank['dl_pd']==1)//判断是不是代理会员
        {
            $sql ="SELECT dl_goods FROM ".$GLOBALS['ecs']->table('goods')." WHERE goods_id=".$goods_id;
            $dl_goods = $GLOBALS['db']->getOne($sql);;
            if($dl_goods==1)
            {
                $price = round($price*$user_rank['dl_discount']/100);
            }else
            {
                $price = round($price*$user_rank['discount']/100);
            }
        }else
        {
            $price = round($price*$user_rank['discount']/100);
        }
    }
    return $price;
}

/**
 * 获得指定的规格的价格
 *
 * @access  public
 * @param   mix     $spec   规格ID的数组或者逗号分隔的字符串
 * @return  void
 */
function spec_price_app($spec,$goods_id,$area_rate,$user_r)
{
    if (!empty($spec))
    {
        $where = db_create_in($spec, 'hd_id');
        $where = $where ." AND price_type='attr_price' "." AND goods_id='".$goods_id."'" ." and areaid=0 AND  areaid_rate='".$area_rate."'";
        $sql = 'SELECT SUM(price) AS attr_price FROM ' . $GLOBALS['ecs']->table('price_area') . " WHERE $where";
        $price = floatval($GLOBALS['db']->getOne($sql));

        if($price>0&&!empty($user_r)&&$user_r>0)//处理属性商品加价问题
        {
            $sql = "SELECT discount,dl_discount,dl_pd FROM ".$GLOBALS['ecs']->table('user_rank')." WHERE rank_id=".$user_r;
            $user_rank = $GLOBALS['db']->getRow($sql);

            if($user_rank['dl_pd']==1)//判断是不是代理会员
            {
                $sql ="SELECT dl_goods FROM ".$GLOBALS['ecs']->table('goods')." WHERE goods_id=".$goods_id;
                $dl_goods = $GLOBALS['db']->getOne($sql);;
                if($dl_goods==1)
                {
                    $price = round($price*$user_rank['dl_discount']/100);
                }else
                {
                    $price = round($price*$user_rank['discount']/100);

                }
            }else
            {
                $price = round($price*$user_rank['discount']/100);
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
 * 取得商品最终使用价格  重写。  吴旭荣
 *
 * @param   string  $goods_id      商品编号
 * @param   string  $goods_num     购买数量
 * @param   boolean $is_spec_price 是否加入规格价格
 * @param   mix     $spec          规格ID的数组或者逗号分隔的字符串
 * @param   string  $areaid        参与店铺
 * @param   string  $products_sn   货号
 *
 * @return  商品最终购买价格
 */
function get_final_price_new_app($goods_id, $goods_num = '0', $is_spec_price = false, $spec = array(),$areaid = 0, $products_sn=0,$discount=1,$user_rank=0)
{

    $final_price   = '0'; //商品最终购买价格
    $volume_price  = '0'; //商品优惠价格
    $volume_price_p  = '0'; //货品优惠价格
    $promote_price = '0'; //商品促销价格
    $user_price    = '0'; //商品会员价格
    $volume_price2 = 0;
    $volume_price1 = 0;
    //取得商品优惠价格列表
    $price_list   = get_volume_price_list($goods_id, '1',0,$areaid);

    if($goods_num == 1)
    {
        $goods_num  =$goods_num -1;
    }
    $pan  = 0;
    if (!empty($price_list))
    {
        $sql = "SELECT sum(goods_number) FROM " .$GLOBALS['ecs']->table('cart').
            " WHERE session_id = '" .SESS_ID. "' AND goods_id = '$goods_id' ".
            " AND parent_id = 0 " .
            " AND extension_code not like '%package_buy%' and dl_dlsp=1   " .
            " AND rec_type = 'CART_GENERAL_GOODS' AND zengsong=0 and is_jianshu=0 ";

        $goods_num1 = $GLOBALS['db']->getOne($sql);
        if($goods_num>0)
        {
            $goods_num1  = $goods_num1+$goods_num;
        }else
        {
            $goods_num1  = $goods_num+1;
        }
        foreach ($price_list as $value)
        {
            if ($goods_num1 >= $value['number'])
            {

                $volume_price = $value['price'];

            }
        }
        $pan  = 1;

    }


    if($products_sn !=0)
    {
        //取得货品优惠价格列表
        $price_list1   = get_volume_price_list_sn($goods_id, '1',$products_sn,$areaid);

        if (!empty($price_list1))
        {
            $pan  = 2;
            foreach ($price_list1 as $value)
            {

                $sql = "SELECT sum(goods_number) FROM " .$GLOBALS['ecs']->table('cart').
                    " WHERE session_id = '" .SESS_ID. "' AND goods_id = '$goods_id' ".
                    " AND parent_id = 0 AND goods_attr = '" .get_goods_attr_info11_app($goods_id,$spec,$areaid). "' " .
                    " AND extension_code not like '%package_buy%' and dl_dlsp=1   " .
                    " AND rec_type = 'CART_GENERAL_GOODS' AND zengsong=0 and is_jianshu=0 ";
                $goods_num1 = $GLOBALS['db']->getOne($sql);
                $goods_num1  = $goods_num;

                if ($goods_num1 >= $value['number'])
                {
                    $volume_price_p = $value['price'];
                }
            }
            if($volume_price_p!=0)
                $volume_price = min($volume_price_p,$volume_price);
        }




    }


    //取得商品促销价格列表
    /* 取得商品信息 */
    $sql = "SELECT g.promote_price, g.promote_start_date, g.promote_end_date, ".
        "IFNULL(mp.user_price, g.shop_price * '" . $discount . "') AS shop_price ".
        " FROM " .$GLOBALS['ecs']->table('goods'). " AS g ".
        " LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
        "ON mp.goods_id = g.goods_id AND mp.user_rank = '" . $user_rank. "' ".
        " WHERE g.goods_id = '" . $goods_id . "'" .
        " AND g.is_delete = 0";
    $goods = $GLOBALS['db']->getRow($sql);

    /* 计算商品的促销价格 */
    if ($goods['promote_price'] > 0)
    {
        $promote_price = bargain_price($goods['promote_price'], $goods['promote_start_date'], $goods['promote_end_date']);
    }


    if($promote_price > 0)
    {

        if($areaid > 0)
        {
            $promote_price_rate = get_price_area_app($goods_id,0,'promote_price',0,0,$areaid,$user_rank);//取地区促销价格

            $promote_price = $promote_price_rate > 0 ? $promote_price_rate : '';
        }
    }

    $goods['shop_price'] = get_price_area_app($goods_id,0,'shop_price',0,0,$areaid,$user_rank);//取地区价格


    $sql = " SELECT show_price,special_rank,dl_pd,dl_discount FROM ".$GLOBALS['ecs']->table('user_rank')." WHERE rank_id='".$user_rank."'";

    $show_price = $GLOBALS['db']->getRow($sql);
    if($show_price['show_price'] == 1 || $show_price['special_rank'] == 1)
    {
        $userprice = get_price_area_app($goods_id,0,'user_price',$user_rank,0,$areaid,$user_rank);//取地区会员价格
        if($userprice == -1 ||empty($userprice)||$userprice=='')
        {
            if($show_price['dl_pd']==1)//判断是不是代理等级商品
            {
                $sql = "SELECT count(*) FROM ".$GLOBALS['ecs']->table('goods')." WHERE goods_id=".$goods_id." AND dl_goods=1 ";
                $pan_dl = $GLOBALS['db']->getOne($sql);
                if(!empty($pan_dl))
                {
                    $discount = $show_price['dl_discount']/100;
                }
            }
            $goods['shop_price'] = round($goods['shop_price'] * $discount) ;

        }else
        {
            $goods['shop_price'] = $userprice;
        }
        //vip折上折促销
        if($promote_price > 0 && $user_rank == 1){
            $price_row = get_price_area_row($goods_id,0,'promote_price',0,0,$areaid);
            if($price_row['hd_id'] > 0){
                $goods['shop_price'] = round($goods['shop_price'] * $price_row['min_amount']/100);
            }
        }
    }
    //取得商品会员价格列表
    $user_price    = $goods['shop_price'];

    //比较商品的促销价格，会员价格，优惠价格
    if (empty($volume_price) && empty($promote_price))
    {
        //如果优惠价格，促销价格都为空则取会员价格
        $final_price = $user_price;

    }
    elseif (!empty($volume_price) && empty($promote_price))
    {
        //如果优惠价格为空时不参加这个比较。
        $final_price = min($volume_price, $user_price);

    }
    elseif (empty($volume_price) && !empty($promote_price))
    {
        //如果促销价格为空时不参加这个比较。
        $final_price = min($promote_price, $user_price);

    }
    elseif (!empty($volume_price) && !empty($promote_price))
    {
        //取促销价格，会员价格，优惠价格最小值
        $final_price = min($volume_price, $promote_price, $user_price);

    }
    else
    {

        $final_price = $user_price;
    }

    //如果需要加入规格价格
    if ($is_spec_price)
    {
        if (!empty($spec))
        {
            $spec_price   = spec_price_app($spec,$goods_id,$areaid,$user_rank);

            $final_price += $spec_price;
        }
    }


    if($volume_price > 0 && $volume_price== $final_price)
    {

        if($pan == 1)
        {
            $sql = "SELECT * FROM " .$GLOBALS['ecs']->table('cart').
                " WHERE session_id = '" .SESS_ID. "' AND goods_id = '$goods_id' ".
                " AND parent_id = 0 " .
                " AND extension_code not like '%package_buy%' and dl_dlsp=1   " .
                " AND rec_type = 'CART_GENERAL_GOODS' AND zengsong=0 and is_jianshu=0 ";
        }elseif($pan == 2)
        {
            $sql = "SELECT *  FROM " .$GLOBALS['ecs']->table('cart').
                " WHERE session_id = '" .SESS_ID. "' AND goods_id = '$goods_id' ".
                " AND parent_id = 0 AND goods_attr = '" .get_goods_attr_info11_app($goods_id,$spec,$areaid). "' " .
                " AND extension_code not like '%package_buy%' and dl_dlsp=1   " .
                " AND rec_type = 'CART_GENERAL_GOODS' AND zengsong=0 and is_jianshu=0 ";
        }

        $cartlist = $GLOBALS['db']->getAll($sql);
        foreach ($cartlist as $key=>$value)
        {
            $sql = " SELECT product_sn FROM ".$GLOBALS['ecs']->table('products')." WHERE product_id=".$value['product_id']." AND areaid=0 ";
            $products_sn = $GLOBALS['db']->getOne($sql);
            $price_list1   = get_volume_price_list_sn($goods_id, '1',$products_sn,$areaid);
            $pp = 0;
            foreach ($price_list1 as $v)
            {

                if ($value['goods_number'] >= $v['number'])
                {
                    $pp = 1;
                }
            }

            if(!empty($value['goods_attr_id']) && $value['goods_attr_id']!='')
            {
                $spec = explode(',', $value['goods_attr_id']);
                $spec_price   = spec_price_app($spec,$goods_id,$areaid,$user_rank);

                $volume_price += $spec_price;
            }
            if($value['goods_price'] > $volume_price&&$pp==0)
            {

                $sql = "UPDATE " . $GLOBALS['ecs']->table('cart') . " SET " .
                    "  goods_price = '$volume_price'".
                    " WHERE rec_id=".$value['rec_id']." AND zengsong=0 and is_jianshu=0";
                $GLOBALS['db']->query($sql);
            }
        }
    }

    //返回商品最终购买价格
    return $final_price;
}

function get_goods_attr_info11_app($goods_id,$arr,$rate, $type = 'pice')
{
    $attr   = '';

    if (!empty($arr))
    {
        $fmt = "%s:%s[%s] \n";

        $sql = "SELECT ga.goods_attr_id, a.attr_name, ga.attr_value, ga.attr_price ".
            "FROM ".$GLOBALS['ecs']->table('goods_attr')." AS ga, ".
            $GLOBALS['ecs']->table('attribute')." AS a ".
            "WHERE " .db_create_in($arr, 'ga.goods_attr_id')." AND a.attr_id = ga.attr_id";
        $res = $GLOBALS['db']->query($sql);

        while ($row = $GLOBALS['db']->fetchRow($res))
        {
            $sql = 'SELECT price AS attr_price FROM ' . $GLOBALS['ecs']->table('price_area') ." WHERE hd_id=".$row['goods_attr_id'] ." AND price_type='attr_price' "." AND goods_id='".$goods_id."'" ." AND areaid_rate='".$rate."'";;
            $row['attr_price'] = $GLOBALS['db']->getOne($sql);

            $attr_price = round(floatval($row['attr_price']), 2);
            $attr .= sprintf($fmt, $row['attr_name'], $row['attr_value'], $attr_price);
        }

        $attr = str_replace('[0]', '', $attr);
    }

    return $attr;
}
/**
 * 获得指定的商品属性
 *
 * @access      public
 * @param       array       $arr        规格、属性ID数组
 * @param       type        $type       设置返回结果类型：pice，显示价格，默认；no，不显示价格
 *
 * @return      string
 */
function get_goods_attr_info_app($goods_id,$arr,$rate, $type = 'pice')
{
    $attr   = '';

    if (!empty($arr))
    {
        $fmt = "%s[%s] \n";

        $sql = "SELECT ga.goods_attr_id, a.attr_name, ga.attr_value, ga.attr_price ".
            "FROM ".$GLOBALS['ecs']->table('goods_attr')." AS ga, ".
            $GLOBALS['ecs']->table('attribute')." AS a ".
            "WHERE " .db_create_in($arr, 'ga.goods_attr_id')." AND a.attr_id = ga.attr_id";
        $res = $GLOBALS['db']->query($sql);

        while ($row = $GLOBALS['db']->fetchRow($res))
        {
            $sql = 'SELECT price AS attr_price FROM ' . $GLOBALS['ecs']->table('price_area') ." WHERE hd_id=".$row['goods_attr_id'] ." AND price_type='attr_price' "." AND goods_id='".$goods_id."'" ." AND areaid_rate='".$rate."'";;
            $row['attr_price'] = $GLOBALS['db']->getOne($sql);

            $attr_price = round(floatval($row['attr_price']), 2);
            $attr .= sprintf($fmt, $row['attr_value'], $attr_price);
        }

        $attr = str_replace('[0]', '', $attr);
    }

    return $attr;
}

function update_cart_volume_price2_app($goods_id,$areaid,$products_sn,$spec){
    $volume_price  = '0'; //商品优惠价格 www.lyecs.com 老杨ECSHOP
    //取得商品优惠价格列表
    $price_list   = get_volume_price_list($goods_id, '1',0,$areaid);

    $pan  = 0;
    if (!empty($price_list))
    {
        $sql = "SELECT sum(goods_number) FROM " .$GLOBALS['ecs']->table('cart').
            " WHERE session_id = '" .SESS_ID. "' AND goods_id = '$goods_id' ".
            " AND parent_id = 0 " .
            " AND extension_code not like '%package_buy%' and dl_dlsp=1   AND zengsong = 0 " .
            " AND rec_type = 'CART_GENERAL_GOODS'";
        $goods_num1 = $GLOBALS['db']->getOne($sql);


        foreach ($price_list as $value)
        {
            if ($goods_num1 >= $value['number'])
            {
                $volume_price = $value['price'];
                $sql = "UPDATE " .$GLOBALS['ecs']->table('cart').
                    " SET  goods_price = '$volume_price' WHERE goods_id='$goods_id' AND session_id='" . SESS_ID ."' AND zengsong = 0 and  is_jianshu=0 ";

                $GLOBALS['db']->query($sql);

            }
        }
        $pan  = 1;

    }

    if($products_sn !=0)
    {
        //取得货品优惠价格列表
        $price_list1   = get_volume_price_list_sn($goods_id, '1',$products_sn,$areaid);

        if (!empty($price_list1))
        {
            $pan  = 2;
            foreach ($price_list1 as $value)
            {

                $sql = "SELECT sum(goods_number) FROM " .$GLOBALS['ecs']->table('cart').
                    " WHERE session_id = '" .SESS_ID. "' AND goods_id = '$goods_id' ".
                    " AND parent_id = 0 AND goods_attr = '" .get_goods_attr_info11_app($goods_id,$spec,$areaid). "' " .
                    " AND extension_code not like '%package_buy%' and dl_dlsp=1   AND zengsong = 0 " .
                    " AND rec_type = 'CART_GENERAL_GOODS'";
                $goods_num1 = $GLOBALS['db']->getOne($sql);


                if ($goods_num1 >= $value['number'])
                {
                    $volume_price_p = $value['price'];
                }
            }
            if($volume_price_p!=0)
            {
                $volume_price = min($volume_price_p,$volume_price);
            }
            if($volume_price>0)
            {
                $sql = "UPDATE " .$GLOBALS['ecs']->table('cart').
                    " SET  goods_price = '$volume_price' WHERE goods_id='$goods_id' AND session_id='" . SESS_ID ."' AND zengsong = 0 AND goods_attr = '" .get_goods_attr_info11_app($goods_id,$spec,$areaid). "' " ;

                $GLOBALS['db']->query($sql);
            }
        }




    }

}

/**
 * 获得订单信息
 *
 * @access  private
 * @return  array
 */
function flow_order_info_app($user_id=0,$flow_type=0)
{
	$order = array();

	/* 初始化配送和支付方式 */
	if (!isset($order['shipping_id']) || !isset($order['pay_id']))
	{
		/* 如果还没有设置配送和支付 */
		if ($user_id > 0)
		{
			/* 用户已经登录了，则获得上次使用的配送和支付 */
			$arr = last_shipping_and_payment();

			if (!isset($order['shipping_id']))
			{
				$order['shipping_id'] = $arr['shipping_id'];
			}
			if (!isset($order['pay_id']))
			{
				$order['pay_id'] = $arr['pay_id'];
			}
		}
		else
		{
			if (!isset($order['shipping_id']))
			{
				$order['shipping_id'] = 0;
			}
			if (!isset($order['pay_id']))
			{
				$order['pay_id'] = 0;
			}
		}
	}

	if (!isset($order['pack_id']))
	{
		$order['pack_id'] = 0;  // 初始化包装
	}
	if (!isset($order['card_id']))
	{
		$order['card_id'] = 0;  // 初始化贺卡
	}
	if (!isset($order['bonus']))
	{
		$order['bonus'] = 0;    // 初始化红包
	}
	if (!isset($order['integral']))
	{
		$order['integral'] = 0; // 初始化积分
	}
	if (!isset($order['surplus']))
	{
		$order['surplus'] = 0;  // 初始化余额
	}

	/* 扩展信息 */
	if (isset($flow_type) && intval($flow_type) != CART_GENERAL_GOODS)
	{
		$order['extension_code'] = $_SESSION['extension_code'];
		$order['extension_id'] = $_SESSION['extension_id'];
	}

	return $order;
}

/**
 * 取得购物车商品
 * @param   int     $type   类型：默认普通商品
 * @return  array   购物车商品数组
 */
function cart_goods_app($type = CART_GENERAL_GOODS,$session_user = '')
{

	$sql = "SELECT c.rec_id, c.user_id, c.goods_id, c.goods_name, c.goods_sn, c.goods_number, " .
			"c.market_price, c.goods_price, c.goods_attr, c.is_real, c.extension_code, c.parent_id, c.is_gift, c.is_shipping, " .
			"c.goods_price * c.goods_number AS subtotal " .
			"FROM " . $GLOBALS['ecs']->table('cart') .
			" as c"."  WHERE c.session_id = '" . $session_user . "' " .
			"AND c.rec_type = '$type' ";

	$arr = $GLOBALS['db']->getAll($sql);

	/* 格式化价格及礼包商品 */
	foreach ($arr as $key => $value)
	{
		$sql = "SELECT goods_thumb FROM ".$GLOBALS['ecs']->table('goods')." WHERE goods_id=".$value['goods_id'];
		$arr[$key]['goods_thumb'] = $GLOBALS['db']->getOne($sql);
		$arr[$key]['formated_market_price'] = price_format($value['market_price'], false);
		$arr[$key]['formated_goods_price']  = price_format($value['goods_price'], false);
		$arr[$key]['formated_subtotal']     = price_format($value['subtotal'], false);

		if ($value['extension_code'] == 'package_buy')
		{
			$arr[$key]['package_goods_list'] = get_package_goods($value['goods_id']);
		}

	}

	return $arr;
}

/**
 * 获得订单中的费用信息
 *
 * @access  public
 * @param   array   $order
 * @param   array   $goods
 * @param   array   $consignee
 * @param   bool    $is_gb_deposit  是否团购保证金（如果是，应付款金额只计算商品总额和支付费用，可以获得的积分取 $gift_integral）
 * @return  array
 */
function order_fee_app($order, $goods, $consignee,$rate_areaid)
{
	/* 初始化订单的扩展code */
	if (!isset($order['extension_code']))
	{
		$order['extension_code'] = '';
	}

	if ($order['extension_code'] == 'group_buy')
	{
		$group_buy = group_buy_info($order['extension_id']);
	}

	$total  = array('real_goods_count' => 0,
			'gift_amount'      => 0,
			'goods_price'      => 0,
			'market_price'     => 0,
			'discount'         => 0,
			'pack_fee'         => 0,
			'card_fee'         => 0,
			'shipping_fee'     => 0,
			'shipping_insure'  => 0,
			'integral_money'   => 0,
			'bonus'            => 0,
			'surplus'          => 0,
			'cod_fee'          => 0,
			'pay_fee'          => 0,
			'tax'              => 0);
	$weight = 0;

	/* 商品总价 */
	foreach ($goods AS $val)
	{
		/* 统计实体商品的个数 */
		if ($val['is_real'])
		{
			$total['real_goods_count']++;
		}

		$total['goods_price']  += $val['goods_price'] * $val['goods_number'];
		$total['market_price'] += $val['market_price'] * $val['goods_number'];
	}

	$total['saving']    = $total['market_price'] - $total['goods_price'];
	$total['save_rate'] = $total['market_price'] ? round($total['saving'] * 100 / $total['market_price']) . '%' : 0;

	$total['goods_price_formated']  = price_format_app($total['goods_price'], $rate_areaid,false);
	$total['market_price_formated'] = price_format_app($total['market_price'], $rate_areaid,false);
	$total['saving_formated']       = price_format_app($total['saving'], $rate_areaid,false);

	/* 折扣 */
	if ($order['extension_code'] != 'group_buy')
	{
		$discount = compute_discount();
		$total['discount'] = $discount['discount'];
		if ($total['discount'] > $total['goods_price'])
		{
			$total['discount'] = $total['goods_price'];
		}
	}
	$total['discount_formated'] = price_format_app($total['discount'], $rate_areaid,false);

	/* 税额 */
	if (!empty($order['need_inv']) && $order['inv_type'] != '')
	{
		/* 查税率 */
		$rate = 0;
		foreach ($GLOBALS['_CFG']['invoice_type']['type'] as $key => $type)
		{
			if ($type == $order['inv_type'])
			{
				$rate = floatval($GLOBALS['_CFG']['invoice_type']['rate'][$key]) / 100;
				break;
			}
		}
		if ($rate > 0)
		{
			$total['tax'] = $rate * $total['goods_price'];
		}
	}
	$total['tax_formated'] = price_format_app($total['tax'], $rate_areaid,false);

	/* 包装费用 */
	if (!empty($order['pack_id']))
	{
		$total['pack_fee']      = pack_fee($order['pack_id'], $total['goods_price']);
	}
	$total['pack_fee_formated'] = price_format_app($total['pack_fee'], $rate_areaid,false);

	/* 贺卡费用 */
	if (!empty($order['card_id']))
	{
		$total['card_fee']      = card_fee($order['card_id'], $total['goods_price']);
	}
	$total['card_fee_formated'] = price_format_app($total['card_fee'], $rate_areaid,false);

	/* 红包 */

	if (!empty($order['bonus_id']))
	{
		$bonus          = bonus_info($order['bonus_id']);
		$total['bonus'] = $bonus['type_money'];
	}
	$total['bonus_formated'] = price_format_app($total['bonus'], $rate_areaid,false);

	/* 线下红包 */
	if (!empty($order['bonus_kill']))
	{
		$bonus          = bonus_info(0,$order['bonus_kill']);
		$total['bonus_kill'] = $order['bonus_kill'];
		$total['bonus_kill_formated'] = price_format_app($total['bonus_kill'], $rate_areaid,false);
	}



	/* 配送费用 */
	$shipping_cod_fee = NULL;

	if ($order['shipping_id'] > 0 && $total['real_goods_count'] > 0)
	{
		$region['country']  = $consignee['country'];
		$region['province'] = $consignee['province'];
		$region['city']     = $consignee['city'];
		$region['district'] = $consignee['district'];
		$shipping_info = shipping_area_info($order['shipping_id'], $region);

		if (!empty($shipping_info))
		{
			if ($order['extension_code'] == 'group_buy')
			{
				$weight_price = cart_weight_price(CART_GROUP_BUY_GOODS);
			}
			else
			{
				$weight_price = cart_weight_price();
			}

			// 查看购物车中是否全为免运费商品，若是则把运费赋为零
			$sql = 'SELECT count(*) FROM ' . $GLOBALS['ecs']->table('cart') . " WHERE  `session_id` = '" . SESS_ID. "' AND `extension_code` != 'package_buy' AND `is_shipping` = 0";
			$shipping_count = $GLOBALS['db']->getOne($sql);

			$total['shipping_fee'] = ($shipping_count == 0 AND $weight_price['free_shipping'] == 1) ?0 :  shipping_fee($shipping_info['shipping_code'],$shipping_info['configure'], $weight_price['weight'], $total['goods_price'], $weight_price['number']);

			if (!empty($order['need_insure']) && $shipping_info['insure'] > 0)
			{
				$total['shipping_insure'] = shipping_insure_fee($shipping_info['shipping_code'],
						$total['goods_price'], $shipping_info['insure']);
			}
			else
			{
				$total['shipping_insure'] = 0;
			}

			if ($shipping_info['support_cod'])
			{
				$shipping_cod_fee = $shipping_info['pay_fee'];
			}
		}
	}

	$total['shipping_fee_formated']    = price_format_app($total['shipping_fee'], $rate_areaid,false);
	$total['shipping_insure_formated'] = price_format_app($total['shipping_insure'], $rate_areaid,false);

	// 购物车中的商品能享受红包支付的总额
	$bonus_amount = compute_discount_amount();
	// 红包和积分最多能支付的金额为商品总额
	$max_amount = $total['goods_price'] == 0 ? $total['goods_price'] : $total['goods_price'] - $bonus_amount;

	/* 计算订单总额 */
	if ($order['extension_code'] == 'group_buy' && $group_buy['deposit'] > 0)
	{
		$total['amount'] = $total['goods_price'];
	}
	else
	{
		$total['amount'] = $total['goods_price'] - $total['discount'] + $total['tax'] + $total['pack_fee'] + $total['card_fee'] +
		$total['shipping_fee'] + $total['shipping_insure'] + $total['cod_fee'];

		// 减去红包金额
		$use_bonus        = min($total['bonus'], $max_amount); // 实际减去的红包金额
		if(isset($total['bonus_kill']))
		{
			$use_bonus_kill   = min($total['bonus_kill'], $max_amount);
			$total['amount'] -=  $price = number_format($total['bonus_kill'], 2, '.', ''); // 还需要支付的订单金额
		}

		$total['bonus']   = $use_bonus;
		$total['bonus_formated'] = price_format_app($total['bonus'], $rate_areaid,false);

		$total['amount'] -= $use_bonus; // 还需要支付的订单金额
		$max_amount      -= $use_bonus; // 积分最多还能支付的金额

	}

	/* 余额 */
	$order['surplus'] = $order['surplus'] > 0 ? $order['surplus'] : 0;
	$order['dl_surplus'] = $order['dl_surplus'] > 0 ? $order['dl_surplus'] : 0;
	if ($total['amount'] > 0)
	{
		$sql = "select o.goods_price,o.goods_number from " . $GLOBALS['ecs']->table('cart') . " as o," . $GLOBALS['ecs']->table('goods') . " as g where o.goods_id=g.goods_id and g.dl_goods>0 and " . "o.extension_code not like '%package_buy%' and dl_dlsp=1   and o.session_id = '".SESS_ID."'";
		$dl_list = $GLOBALS['db']->getAll($sql);
		$dl_my=0;//代理总价
		foreach($dl_list as $d){
			$dl_my += $d['goods_price']*$d['goods_number'];
		}

		$my = $total['amount']-$dl_my;

		if($my >= 0) {
			if (isset($order['surplus']) && $order['surplus'] > $my) {
				$order['surplus'] = $my;
				$total['amount'] = $total['amount'] - $my;
			} else {
				$total['amount'] -= floatval($order['surplus']);
			}
		}else{
			$order['surplus'] = 0;
		}

		if($my >= 0) {
			if (isset($order['dl_surplus']) && $order['dl_surplus'] > $dl_my) {
				$order['dl_surplus'] = $dl_my;
				$total['amount'] = $total['amount'] - $dl_my;
			} else {
				$total['amount'] -= floatval($order['dl_surplus']);
			}
		}else{
			$order['dl_surplus'] = $total['amount'];
			$total['amount'] = 0;
		}
	}
	else
	{
		$order['surplus'] = 0;
		$total['amount']  = 0;
	}
	$total['surplus'] = $order['surplus'];
	$total['surplus_formated'] = price_format_app($order['surplus'], $rate_areaid,false);
	$total['dl_surplus'] = $order['dl_surplus'];
	$total['dl_surplus_formated'] = price_format_app($order['dl_surplus'], $rate_areaid,false);

	/* 积分 */
	$order['integral'] = $order['integral'] > 0 ? $order['integral'] : 0;
	if ($total['amount'] > 0 && $max_amount > 0 && $order['integral'] > 0)
	{
		$integral_money = value_of_integral($order['integral']);

		// 使用积分支付
		$use_integral            = min($total['amount'], $max_amount, $integral_money); // 实际使用积分支付的金额
		$total['amount']        -= $use_integral;
		$total['integral_money'] = $use_integral;
		$order['integral']       = integral_of_value($use_integral);
	}
	else
	{
		$total['integral_money'] = 0;
		$order['integral']       = 0;
	}
	$total['integral'] = $order['integral'];
	$total['integral_formated'] = price_format_app($total['integral_money'], $rate_areaid,false);

	/* 保存订单信息 */
	$_SESSION['flow_order'] = $order;

	$se_flow_type = isset($_SESSION['flow_type']) ? $_SESSION['flow_type'] : '';

	/* 支付费用 */
	if (!empty($order['pay_id']) && ($total['real_goods_count'] > 0 || $se_flow_type != CART_EXCHANGE_GOODS))
	{
		$total['pay_fee']      = pay_fee($order['pay_id'], $total['amount'], $shipping_cod_fee);
	}

	$total['pay_fee_formated'] = price_format_app($total['pay_fee'], $rate_areaid,false);

	$total['amount']           += $total['pay_fee']; // 订单总额累加上支付费用
	$total['amount_formated']  = price_format_app($total['amount'], $rate_areaid,false);

	/* 取得可以得到的积分和红包 */
	if ($order['extension_code'] == 'group_buy')
	{
		$total['will_get_integral'] = $group_buy['gift_integral'];
	}
	elseif ($order['extension_code'] == 'exchange_goods')
	{
		$total['will_get_integral'] = 0;
	}
	else
	{
		$total['will_get_integral'] = get_give_integral($goods);
	}
	$total['will_get_bonus']        = $order['extension_code'] == 'exchange_goods' ? 0 : price_format_app(get_total_bonus(), $rate_areaid,false);
	$total['formated_goods_price']  = price_format_app($total['goods_price'], $rate_areaid,false);
	$total['formated_market_price'] = price_format_app($total['market_price'], $rate_areaid,false);
	$total['formated_saving']       = price_format_app($total['saving'], $rate_areaid,false);

	if ($order['extension_code'] == 'exchange_goods')
	{
		$sql = 'SELECT SUM(eg.exchange_integral) '.
				'FROM ' . $GLOBALS['ecs']->table('cart') . ' AS c,' . $GLOBALS['ecs']->table('exchange_goods') . 'AS eg '.
				"WHERE c.goods_id = eg.goods_id AND c.session_id= '" . SESS_ID . "' " .
				"  AND c.rec_type = '" . CART_EXCHANGE_GOODS . "' " .
				'  AND c.is_gift = 0 AND c.goods_id > 0 ' .
				'GROUP BY eg.goods_id';
		$exchange_integral = $GLOBALS['db']->getOne($sql);
		$total['exchange_integral'] = $exchange_integral;
	}

	return $total;
}




?>