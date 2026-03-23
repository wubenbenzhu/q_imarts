<?php

/**
 * ECSHOP 前台公用函数库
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
 * 更新用户SESSION,COOKIE及登录时间、登录次数。
 *
 * @access  public
 * @return  void
 */
function update_user_info()
{
	
    if (!$_SESSION['user_id'])
    {
        return false;
    }

    /* 查询会员信息 */
    $time = date('Y-m-d');
    $sql = 'SELECT u.user_money,u.email, u.pay_points, u.user_rank, u.rank_points, '.
            ' IFNULL(b.type_money, 0) AS user_bonus, u.last_login, u.last_ip'.
            ' FROM ' .$GLOBALS['ecs']->table('users'). ' AS u ' .
            ' LEFT JOIN ' .$GLOBALS['ecs']->table('user_bonus'). ' AS ub'.
            ' ON ub.user_id = u.user_id AND ub.used_time = 0 ' .
            ' LEFT JOIN ' .$GLOBALS['ecs']->table('bonus_type'). ' AS b'.
            " ON b.type_id = ub.bonus_type_id AND b.use_start_date <= '$time' AND b.use_end_date >= '$time' ".
            " WHERE u.user_id = '$_SESSION[user_id]'";
    if ($row = $GLOBALS['db']->getRow($sql))
    {
        /* 更新SESSION */
        $_SESSION['last_time']   = $row['last_login'];
        $_SESSION['last_ip']     = $row['last_ip'];
        $_SESSION['login_fail']  = 0;
        $_SESSION['email']       = $row['email'];

        /*判断是否是特殊等级，可能后台把特殊会员组更改普通会员组
        if($row['user_rank'] >0)
        {
            $sql="SELECT special_rank from ".$GLOBALS['ecs']->table('user_rank')."where rank_id='$row[user_rank]'";
            if($GLOBALS['db']->getOne($sql)==='0' || $GLOBALS['db']->getOne($sql)===null)
            {   
                $sql="update ".$GLOBALS['ecs']->table('users')."set user_rank='2' where user_id='$_SESSION[user_id]'";
                //$GLOBALS['db']->query($sql);
                $row['user_rank']=2;
            }
        }*/

        /*取得用戶地區*/
        $sql="select  a.AreaExchangeRateId from ".$GLOBALS['ecs']->table('area')." as a, ".$GLOBALS['ecs']->table('users')." as u where a.areaid = u.areaid and ".
            " u.user_id = ".$_SESSION['user_id'];
        $area_rate_id = $GLOBALS['db']->getOne($sql);
        if($area_rate_id)
        {
            $_SESSION['area_rate_id'] = $area_rate_id;
            $_SESSION['area_rate_id_user'] = $area_rate_id;
            $sql="select symbol_left from ".$GLOBALS['ecs']->table('currencies')." where default_currency = 1 and area_exchange_rate_id = ".$area_rate_id;
            $symbol= $GLOBALS['db']->getOne($sql);
            $_SESSION['area_rate_code']= $symbol;
            $_SESSION['area_rate_code_user']= $symbol;
        }

        /* 取得用户等级和折扣 */
        if ($row['user_rank'] == 0)
        {
            // 非特殊等级，根据等级积分计算用户等级（注意：不包括特殊等级）
            $sql = 'SELECT rank_id, discount FROM ' . $GLOBALS['ecs']->table('user_rank') . " WHERE special_rank = '0' AND min_points <= " . intval($row['rank_points']) . ' AND max_points > ' . intval($row['rank_points']);
            if ($row = $GLOBALS['db']->getRow($sql))
            {
                $_SESSION['user_rank'] = $row['rank_id'];
                $_SESSION['discount']  = $row['discount'] / 100.00;
            }
            else
            {
                $_SESSION['user_rank'] = 2;
                $_SESSION['discount']  = 1;
            }
        }
        else
        {
            // 特殊等级
            $sql = 'SELECT rank_id, discount FROM ' . $GLOBALS['ecs']->table('user_rank') . " WHERE rank_id = '$row[user_rank]'";
            if ($row = $GLOBALS['db']->getRow($sql))
            {
                $_SESSION['user_rank'] = $row['rank_id'];
                $_SESSION['discount']  = $row['discount'] / 100.00;
            }
            else
            {
                $_SESSION['user_rank'] = 2;
                $_SESSION['discount']  = 1;
            }
        }
    }

    /* 更新登录时间，登录次数及登录ip */
    $sql = "UPDATE " .$GLOBALS['ecs']->table('users'). " SET".
           " visit_count = visit_count + 1, ".
           " last_ip = '" .real_ip(). "',".
           " last_login = '" .gmtime(). "'".
           " WHERE user_id = '" . $_SESSION['user_id'] . "'";
    $GLOBALS['db']->query($sql);
}

/**
 * 更新用户购物车价格。
 *
 * @access  public
 * @param   integer     $id     地区ID
 * @return  void
 */
function update_cart_price($rate_id,$goods_num=0){
    /* 取得有可能改变价格的商品：除配件和赠品之外的商品 */
    $sql = 'SELECT c.rec_id, c.goods_id, c.goods_attr_id, c.product_id, g.promote_price, g.promote_start_date, c.goods_number,'.
        "g.promote_end_date, IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS member_price ".
        'FROM ' . $GLOBALS['ecs']->table('cart') . ' AS c '.
        'LEFT JOIN ' . $GLOBALS['ecs']->table('goods') . ' AS g ON g.goods_id = c.goods_id '.
        "LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
        "ON mp.goods_id = g.goods_id AND mp.user_rank = '" . $_SESSION['user_rank'] . "' ".
        "WHERE session_id = '" .SESS_ID. "' AND c.parent_id = 0 AND c.is_gift = 0 AND c.goods_id > 0 " .
        "AND c.rec_type = '" . CART_GENERAL_GOODS . "' AND c.extension_code not like '%package_buy%' and dl_dlsp=0  ";

    $res = $GLOBALS['db']->getAll($sql);
//var_dump($res);
    foreach ($res AS $row)
    {
        $attr_id    = empty($row['goods_attr_id']) ? array() : explode(',', $row['goods_attr_id']);
        $product_sn = 0;
        if(!empty($row['product_id'])){
            $product_sn = $GLOBALS['db']->getOne("select product_sn from ".$GLOBALS['ecs']->table('products')." where product_id = ".$row['product_id']);
        }

        $goods_price = get_final_price_new($row['goods_id'], $goods_num, true, $attr_id,$rate_id,$product_sn);


        $goods_sql = "UPDATE " .$GLOBALS['ecs']->table('cart'). " SET goods_price = '$goods_price',areaid=$rate_id ".
            "WHERE goods_id = '" . $row['goods_id'] . "' AND session_id = '" . SESS_ID . "' AND rec_id = '" . $row['rec_id'] . "' ";

        $GLOBALS['db']->query($goods_sql);
    }
    /* 删除赠品，重新选择 */
    $GLOBALS['db']->query('DELETE FROM ' . $GLOBALS['ecs']->table('cart') .
        " WHERE session_id = '" . SESS_ID . "' AND is_gift > 0");

    $sql = "select * from ".$GLOBALS['ecs']->table('cart')." where session_id = '".SESS_ID."' and extension_code = 'package_buy'";
    $list = $GLOBALS['db']->getAll($sql);
    foreach($list as $value){
        $product_sn = 0;
        if(!empty($value['product_id'])){
            $product_sn = $GLOBALS['db']->getOne("select product_sn from ".$GLOBALS['ecs']->table('products')." where product_id = ".$value['product_id']);
        }
        $price = get_price_area(0,$product_sn,'package_price',$value['goods_id'],0,$_SESSION['area_rate_id']);//取地区价格
        $sql = "UPDATE " .$GLOBALS['ecs']->table('cart'). " SET goods_price = '$price' ,areaid=$rate_id WHERE session_id = '" . SESS_ID . "' AND rec_id = '" . $value['rec_id'] . "'";
        $GLOBALS['db']->query($sql);
    }
}

/**
 *  获取用户信息数组
 *
 * @access  public
 * @param
 *
 * @return array        $user       用户信息数组
 */
function get_user_info($id=0)
{
    if ($id == 0)
    {
        $id = $_SESSION['user_id'];
    }
    $time = date('Y-m-d');
    $sql  = 'SELECT u.user_id, u.email, u.user_name, u.user_money, u.pay_points,u.dl_money'.
            ' FROM ' .$GLOBALS['ecs']->table('users'). ' AS u ' .
            " WHERE u.user_id = '$id'";
    $user = $GLOBALS['db']->getRow($sql);
    $bonus = get_user_bonus($id);

    $user['username']    = $user['user_name'];
    $user['dl_money']    = $user['dl_money'];
    $user['user_points'] = $user['pay_points'] . $GLOBALS['_CFG']['integral_name'];
    $user['user_money']  = price_format($user['user_money'], false);
    $user['user_bonus']  = price_format($bonus['bonus_value'], false);

    return $user;
}
/**
 * 取得当前位置和页面标题
 *
 * @access  public
 * @param   integer     $cat    分类编号（只有商品及分类、文章及分类用到）
 * @param   string      $str    商品名、文章标题或其他附加的内容（无链接）
 * @return  array
 */
function assign_ur_here($cat = 0, $str = '',$type_f = 0,$lang_s = 'zh-tw')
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
    /* 初始化“页面标题”和“当前位置” */
    if($_SESSION['area_rate_id'] == 7)
    {
        $page_title = 'WOMAN CODE 玩美女人的贴身密碼';
    }
    else if($lang_s != 'zh-tw')
    {
        $page_title = $GLOBALS['_CFG']['shop_title_en'];
		 if($type_f == 0)
			{
				$ur_here    = '<a href="."><i class="iconfont icon-home"></i> ' . 'home page' . '</a>';
			}else
			{
				$ur_here    = '<a href="."><i class="iconfont icon-home"></i> ' . '</a>&nbsp;<a href="search.php">all</a>&nbsp;';
			}
    }else
	{
		 if($type_f == 0)
			{
				if(isset($GLOBALS['_LANG']['home']))
				{}else
				{
					$GLOBALS['_LANG']['home'] = '';
				}
				$ur_here    = '<a href="."><i class="iconfont icon-home"></i> ' . $GLOBALS['_LANG']['home'] . '</a>';
			}else
			{
				$ur_here    = '<a href="."><i class="iconfont icon-home"></i> ' . '</a>&nbsp;<a href="search.php">全部</a>&nbsp;';
			}
		$page_title = $GLOBALS['_CFG']['shop_title'];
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
                    $cat_arr = get_parent_cats($cat,$lang_s);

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
                    $cat_arr = get_article_parent_cats($cat,$lang_s);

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
            			$ur_here   .= '  <a href="' . "category.php?id=".$val['cat_id'] . '&sx=1"><i class="iconfont icon-right"></i> ' .
            					htmlspecialchars($val['cat_name']) . '</a>';
            		}else
            		{
            			$ur_here   .= '  <a href="' . "category.php?id=".$val['cat_id'] . '&sx=1"><i class="iconfont icon-right"></i> ' .
            					htmlspecialchars($val['cat_name']) . '</a>';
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
        $ur_here    .= ' <code>&gt;</code> ' . $str;
    }

    /* 返回值 */
    return array('title' => $page_title, 'ur_here' => $ur_here);
}
/**
 * 获取面包屑导航数据（返回结构化数组，不含首页）
 * 
 * @param int $cat 分类ID
 * @param string $str 当前页名称
 * @param int $type_f 导航类型标志 
 * @param string $lang_s 语言代码
 * @return array
 */
function assign_ur_here_new($cat = 0, $str = '', $type_f = 0, $lang_s = 'zh-tw')
{
	
	if(isset($_SESSION['lang_s']))
	{
		$lang_s = $_SESSION['lang_s'];
	}
	
    // 获取当前URL文件名
   // === 新的URL路由检测方式 ===
    $filename = '';
    
    // 方法1：通过REQUEST_URI检测新路由格式
    $request_uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';
    $path = parse_url($request_uri, PHP_URL_PATH);
    $path = trim($path, '/');
    
    // 检测新URL格式：/product/slug, /guide/slug, /category/slug
    if (preg_match('#^(product|guide|category|topics)/([a-zA-Z0-9_-]+)$#', $path, $matches)) {
        $route_type = $matches[1]; // product, guide, category
        $slug = $matches[2];
        
        // 将路由类型映射到对应的文件名
        $route_map = [
            'product' => 'goods',
            'guide' => 'article',
			'topics' => 'article_cat',
            'category' => 'category'
        ];
        
        $filename = isset($route_map[$route_type]) ? $route_map[$route_type] : '';
        
        // 如果是通过router.php访问，设置标记
        define('ROUTER_ACCESS', true);
    }
    // 方法2：传统文件名检测（兼容旧URL）
    else {
        $cur_url = basename(PHP_SELF);
        $filename = intval($GLOBALS['_CFG']['rewrite']) 
            ? (strpos($cur_url, '-') ? substr($cur_url, 0, strpos($cur_url, '-')) : substr($cur_url, 0, -4))
            : substr($cur_url, 0, -4);
    }
//$type_f = 0;
    // === 初始化面包屑数组和页面标题 ===
    $breadcrumbs = [];
    $page_title = '';

    // 设置页面标题（不同区域）
    if ($_SESSION['area_rate_id'] == 7) {
        $page_title = 'WOMAN CODE 玩美女人的贴身密碼';
    } else {
        $page_title = ($lang_s != 'zh-tw') 
            ? $GLOBALS['_CFG']['shop_title_en'] 
            : $GLOBALS['_CFG']['shop_title'];
    }

    // === 处理分类导航部分 ===
    if (in_array($filename, ['category', 'goods', 'article_cat', 'article', 'brand'])) {
        $cat_arr = [];
        $type = '';

        // 获取分类树
        if ($cat > 0) {
            if ($filename == 'category' || $filename == 'goods' || $filename == 'brand') {
                $cat_arr = get_parent_cats($cat, $lang_s);
                $key = 'cid';
                $type = 'category';
            } else {
				
                $cat_arr = get_article_parent_cats($cat, $lang_s);
				
                $key = 'acid';
                $type = 'article_cat';
            }
        }

if($type=='article_cat'||$type=='category')
{
	$type_f = 0;
}

        // 构建分类导航项
        if (!empty($cat_arr)) {
            krsort($cat_arr);
            
            /*添加"全部"链接（商品列表页）
            if ($type_f != 0) {
                $all_text = ($lang_s != 'zh-tw') ? 'all' : '全部';
                $breadcrumbs[] = [
                    'name' => $all_text,
                    'url' => 'search.php'
                ];
            }*/

            // 添加分类层级链接
			if ($filename == 'category' || $filename == 'goods' || $filename == 'brand') {
            foreach ($cat_arr as $val) {
                $breadcrumbs[] = [
                    'name' => htmlspecialchars($val['cat_name']),
                    'url' => ($type_f == 0) 
                        ? build_uri($type, [$key => $val['cat_id']], $val['cat_name']) 
                        : $filename.".php?id={$val['cat_id']}"
                ];
                
                // 在页面标题中添加分类名
                $page_title = htmlspecialchars($val['cat_name']) . '_' . $page_title;
            }
			}else
			{
				$article_cat = 'article_cat';
				foreach ($cat_arr as $val) {
                $breadcrumbs[] = [
                    'name' => htmlspecialchars($val['cat_name']),
                    'url' => ($type_f == 0) 
                        ? build_uri($type, [$key => $val['cat_id']], $val['cat_name']) 
                        : $article_cat.".php?id={$val['cat_id']}"
                ];
                
                // 在页面标题中添加分类名
                $page_title = htmlspecialchars($val['cat_name']) . '_' . $page_title;
            }
			}
        }
    } 
    // === 处理特殊页面类型 ===
    else {
        $special_pages = [
            'group_buy' => [
                'name' => $GLOBALS['_LANG']['group_buy_goods'],
                'url' => 'group_buy.php'
            ],
            'auction' => [
                'name' => $GLOBALS['_LANG']['auction'],
                'url' => 'auction.php'
            ],
            'snatch' => [
                'name' => $GLOBALS['_LANG']['snatch'],
                'url' => 'snatch.php'
            ],
            'wholesale' => [
                'name' => $GLOBALS['_LANG']['wholesale'],
                'url' => 'wholesale.php'
            ],
            'exchange' => [
                'name' => $GLOBALS['_LANG']['exchange'],
                'url' => 'exchange.php'
            ]
        ];

        if (isset($special_pages[$filename])) {
            $page = $special_pages[$filename];
            $page_title = $page['name'] . '_' . $page_title;
            $breadcrumbs[] = $page;
        }
    }

    // === 添加当前页面标题 ===
    if (!empty($str)) {
        $page_title = $str . '_' . $page_title;
        $breadcrumbs[] = [
            'name' => $str,
            'url' => '' // 当前页无链接
        ];
    }

    // === 返回结构化数据 ===
    return [
        'title' => $page_title,
        'ur_here' => $breadcrumbs
    ];
}
/**
 * 获得指定分类的所有上级分类
 *
 * @access  public
 * @param   integer $cat    分类编号
 * @return  array
 */
function get_parent_cats($cat,$lang_s = 'zh-tw')
{
    if ($cat == 0)
    {
        return array();
    }

    $arr = $GLOBALS['db']->GetAll('SELECT cat_id, cat_name,cat_name_en, parent_id FROM ' . $GLOBALS['ecs']->table('category'));

    if (empty($arr))
    {
        return array();
    }

    $index = 0;
    $cats  = array();

    while (1)
    {
        foreach ($arr AS $row)
        {
            if ($cat == $row['cat_id'])
            {
                $cat = $row['parent_id'];

                $cats[$index]['cat_id']   = $row['cat_id'];
				if($lang_s!='zh-tw'&&isset($row['cat_name_en']))
				{
					$cats[$index]['cat_name'] = $row['cat_name_en'];
				}else
				{
					$cats[$index]['cat_name'] = $row['cat_name'];
				}
                

                $index++;
                break;
            }
        }

        if ($index == 0 || $cat == 0)
        {
            break;
        }
    }

    return $cats;
}

/**
 * 根据提供的数组编译成页面标题
 *
 * @access  public
 * @param   string  $type   类型
 * @param   array   $arr    分类数组
 * @return  string
 */
function build_pagetitle($arr, $type = 'category')
{
    $str = '';

    foreach ($arr AS $val)
    {
        $str .= htmlspecialchars($val['cat_name']) . '_';
    }

    return $str;
}

/**
 * 根据提供的数组编译成当前位置
 *
 * @access  public
 * @param   string  $type   类型
 * @param   array   $arr    分类数组
 * @return  void
 */
function build_urhere($arr, $type = 'category')
{
    krsort($arr);

    $str = '';
    foreach ($arr AS $val)
    {
        switch ($type)
        {
            case 'category':
            case 'brand':
                $args = array('cid' => $val['cat_id']);
                break;
            case 'article_cat':
                $args = array('acid' => $val['cat_id']);
                break;
        }

        $str .= ' <code>&gt;</code> <a href="' . build_uri($type, $args). '">' . htmlspecialchars($val['cat_name']) . '</a>';
    }

    return $str;
}

/**
 * 获得指定页面的动态内容
 *
 * @access  public
 * @param   string  $tmp    模板名称
 * @return  void
 */
function assign_dynamic($tmp)
{
    $sql = 'SELECT id, number, type FROM ' . $GLOBALS['ecs']->table('template') .
        " WHERE filename = '$tmp' AND type > 0 AND remarks ='' AND theme='" . $GLOBALS['_CFG']['template'] . "'";
    $res = $GLOBALS['db']->getAll($sql);

   foreach ($res AS $row)
    {
        switch ($row['type'])
        {
            case 1:
                /* 分类下的商品 */
                $GLOBALS['smarty']->assign('goods_cat_' . $row['id'], assign_cat_goods($row['id'], $row['number']));
            break;
            case 2:
                /* 品牌的商品 */
                $brand_goods = assign_brand_goods($row['id'], $row['number']);

                $GLOBALS['smarty']->assign('brand_goods_' . $row['id'], $brand_goods['goods']);
                $GLOBALS['smarty']->assign('goods_brand_' . $row['id'], $brand_goods['brand']);
            break;
            case 3:
                /* 文章列表 */
                $cat_articles = assign_articles($row['id'], $row['number']);

                $GLOBALS['smarty']->assign('articles_cat_' . $row['id'], $cat_articles['cat']);
                $GLOBALS['smarty']->assign('articles_' . $row['id'], $cat_articles['arr']);
            break;
        }
    }
}

/**
 * 分配文章列表给smarty
 *
 * @access  public
 * @param   integer     $id     文章分类的编号
 * @param   integer     $num    文章数量
 * @return  array
 */
function assign_articles($id, $num)
{
    $sql = 'SELECT cat_name FROM ' . $GLOBALS['ecs']->table('article_cat') . " WHERE cat_id = '" . $id ."'";

    $cat['id']       = $id;
    $cat['name']     = $GLOBALS['db']->getOne($sql);
    $cat['url']      = build_uri('article_cat', array('acid' => $id), $cat['name']);

    $articles['cat'] = $cat;
    $articles['arr'] = get_cat_articles($id, 1, $num);

    return $articles;
}
/**
 * 導航買几送几
 */
function get_activity_show1($where = '',$lang_s = 'zh-tw')
{
	global $db, $ecs;
	$list = array();
	$area_rate_id = isset($_SESSION['area_rate_id']) ? intval($_SESSION['area_rate_id']) : 0;
	
	// 1. 缓存配置
	$current_timestamp = time();
	$half_hour_period = floor($current_timestamp / 1800);
	$cache_key = 'activity_show1_' . md5($where) . '_ar' . $area_rate_id . '_lg' . $lang_s . '_hp' . $half_hour_period;
	$cache_dir = ROOT_PATH . 'temp/static_caches/';
	$cache_file = $cache_dir . $cache_key . '.json';

	if (file_exists($cache_file)) {
		$data = file_get_contents($cache_file);
		if ($data) {
			$cached_result = json_decode($data, true);
			if (is_array($cached_result)) return $cached_result;
		}
	}

	$gm = gmtime();
	$sql ="SELECT start_time,end_time,keywords,keywords_en,act_name_en,act_name,favourable_note,favourable_note_en,favourable_logo,act_type,act_range_ext,act_id FROM ". $GLOBALS['ecs']->table('favourable_activity') . " where is_online<>1 and act_type<>0 and  "
			.$gm." >= start_time and ".$gm." <= end_time  ".$where."  and areaid like '%".$area_rate_id."%' ORDER BY sort_order ASC,end_time DESC ";

	$list = $db->getAll($sql);
	if (empty($list)) return array();

	// 2. 批量预取准备：收集需要查询缩略图的商品ID
	$all_goods_ids = array();
	foreach ($list as $v) {
		if ((empty($v['favourable_logo']) || $v['favourable_logo'] == '') && !empty($v['act_range_ext'])) {
			$ids = explode(',', $v['act_range_ext']);
			foreach ($ids as $id) {
				$clean_id = intval(trim($id));
				if ($clean_id > 0) $all_goods_ids[] = $clean_id;
			}
		}
	}
	$all_goods_ids = array_unique($all_goods_ids);
	
	$thumbs_map = array();
	if (!empty($all_goods_ids)) {
		$sql_thumbs = "SELECT goods_id, goods_thumb FROM " . $ecs->table('goods') . " WHERE goods_id IN (" . implode(',', $all_goods_ids) . ") AND goods_thumb <> ''";
		$thumbs_res = $db->getAll($sql_thumbs);
		foreach ($thumbs_res as $tr) {
			$thumbs_map[$tr['goods_id']] = $tr['goods_thumb'];
		}
	}

	// 3. 处理数据
	foreach ($list as $key=>$value)
	{
		$list[$key]['start_time'] = local_date('Y/m/d', $value['start_time']);
		$list[$key]['end_time'] = local_date('Y/m/d', $value['end_time']);
		$list[$key]['url'] = build_uri('activity_son', ['cid' => $value['act_id']], '');
		
		// 多语言逻辑
		if(isset($value['act_name_en'])&&$value['act_name_en']!=''&&$lang_s!='zh-tw') {
			$list[$key]['act_name'] = $value['act_name_en'];
		} else {
			$list[$key]['act_name_en'] =$value['act_name'];
		}
		
		if(isset($value['keywords_en'])&&$value['keywords_en']!=''&&$lang_s!='zh-tw') {
			$list[$key]['keywords'] = $value['keywords_en'];
		} else {
			$list[$key]['keywords_en'] =$value['keywords'];
		}
		
		if(isset($value['favourable_note_en'])&&$value['favourable_note_en']!=''&&$lang_s!='zh-tw') {
			$list[$key]['favourable_note'] = $value['favourable_note_en'];
		} else {
			$list[$key]['favourable_note_en'] =$value['favourable_note'];
		}
		
		// 缩略图逻辑优化：使用预取的数据
		if(empty($value['favourable_logo'])||$value['favourable_logo']=='') {
			$list[$key]['goods_list'] = array();
			if(!empty($value['act_range_ext'])) {
				$ids = explode(',', $value['act_range_ext']);
				$count = 0;
				foreach ($ids as $gid) {
					$gid = intval(trim($gid));
					if (isset($thumbs_map[$gid])) {
						$list[$key]['goods_list'][] = array('goods_thumb' => $thumbs_map[$gid]);
						$count++;
						if ($count >= 3) break; // 模拟原来的 limit 3
					}
				}
			}
		}
	}

	// 4. 写入持久化缓存
	if (!empty($list)) {
		if (!is_dir($cache_dir)) @mkdir($cache_dir, 0777, true);
		@file_put_contents($cache_file, json_encode($list, JSON_UNESCAPED_UNICODE));
	}

	return $list;
}
/**
 * 分配帮助信息
 *
 * @access  public
 * @return  array
 */
function get_shop_help($rate_id=4,$lang_s = 'zh-tw')
{
    if(isset($_SESSION['lang_s']))
    {
        $lang_s = $_SESSION['lang_s'];
    }
    
    $rate_id = isset($_SESSION['area_rate_id']) ? intval($_SESSION['area_rate_id']) : 0;
    if($rate_id == 7){
        $rate = 7;
    }elseif($rate_id == 9){
        $rate = 9;
    }
    else{
        $rate = 4;
    }

    // 增加文件缓存逻辑
    $cache_key = 'shop_help_r' . $rate . '_l' . $lang_s;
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

    $sql = 'SELECT c.cat_id, c.cat_name,c.cat_name_en, c.sort_order, a.article_id, a.title,a.title_en, a.file_url, a.open_type ' .
            'FROM ' .$GLOBALS['ecs']->table('article'). ' AS a ' .
            'LEFT JOIN ' .$GLOBALS['ecs']->table('article_cat'). ' AS c ' .
            'ON a.cat_id = c.cat_id WHERE c.cat_type = 5 AND a.is_open = 1 and c.area_exchange_rate_id='.$rate.
            ' ORDER BY c.sort_order ASC, a.article_id';
    $res = $GLOBALS['db']->getAll($sql);

    $arr = array();
    foreach ($res AS $key => $row)
    {
        $arr[$row['cat_id']]['cat_id']                       = build_uri('article_cat', array('acid'=> $row['cat_id']), $row['cat_name']);
        $arr[$row['cat_id']]['cat_name']                     = $row['cat_name'];
        
        $arr[$row['cat_id']]['article'][$key]['article_id']  = $row['article_id'];
        $arr[$row['cat_id']]['article'][$key]['title']       = $row['title'];
     
        
		if(isset($row['cat_name_en'])&&$row['cat_name_en']!=''&&$lang_s != 'zh-tw')
        {
			
			$arr[$row['cat_id']]['article'][$key]['title'] = $row['title_en'];
			if(isset($row['title_en'])&&$row['title_en']!='')
			{
				$arr[$row['cat_id']]['article'][$key]['short_title'] = $row['title_en'];
			}else
			{
				$arr[$row['cat_id']]['article'][$key]['short_title'] = $row['title'];
			}
			
        	$arr[$row['cat_id']]['cat_name'] = $row['cat_name_en'];
        }else 
        {
			$arr[$row['cat_id']]['article'][$key]['short_title'] = $GLOBALS['_CFG']['article_title_length'] > 0 ?sub_str($row['title'], $GLOBALS['_CFG']['article_title_length']) : $row['title'];
        	$arr[$row['cat_id']]['cat_name_en'] = $row['cat_name'];
        }
            
        $arr[$row['cat_id']]['article'][$key]['url']         = $row['open_type'] != 1 ?
            build_uri('article', array('aid' => $row['article_id']), $row['title']) : trim($row['file_url']);
    }

    // 写入缓存
    if (!empty($arr)) {
        if (!is_dir($cache_dir)) @mkdir($cache_dir, 0777, true);
        @file_put_contents($cache_file, json_encode($arr, JSON_UNESCAPED_UNICODE));
    }

    return $arr;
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
function assign_pager($app, $cat, $record_count, $size, $sort, $order, $page = 1,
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
            $uri_args = array('cid' => $cat, 'bid' => $brand ,'filter_attr'=>$filter_attr, 'sort' => $sort, 'order' => $order, 'display' => $display_type);
            break;
        case 'search':
            $uri_args = array('cid' => $cat, 'bid' => $brand, 'sort' => $sort, 'order' => $order);
            break;
        case 'exchange':
            $uri_args = array('cid' => $cat, 'integral_min'=>$price_min, 'integral_max'=>$price_max, 'sort' => $sort, 'order' => $order, 'display' => $display_type);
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
        $_pagenum = 10;     // 显示的页码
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
        $pager['search']['id'] = $cat;
        foreach ($sch AS $key => $row)
        {
            $pager['search'][$key] = $row;
        }
    }

    $GLOBALS['smarty']->assign('pager', $pager);
}

/**
 *  生成给pager.lbi赋值的数组
 *
 * @access  public
 * @param   string      $url        分页的链接地址(必须是带有参数的地址，若不是可以伪造一个无用参数)
 * @param   array       $param      链接参数 key为参数名，value为参数值
 * @param   int         $record     记录总数量
 * @param   int         $page       当前页数
 * @param   int         $size       每页大小
 *
 * @return  array       $pager
 */
function get_pager($url, $param , $record_count, $page = 1, $size = 10)
{
    $size = intval($size);
    if ($size < 1)
    {
        $size = 10;
    }

    $page = intval($page);
    if ($page < 1)
    {
        $page = 1;
    }

    $record_count = intval($record_count);

    $page_count = $record_count > 0 ? intval(ceil($record_count / $size)) : 1;
    if ($page > $page_count)
    {
        $page = $page_count;
    }
    /* 分页样式 */
    $pager['styleid'] = isset($GLOBALS['_CFG']['page_style'])? intval($GLOBALS['_CFG']['page_style']) : 0;

    $page_prev  = ($page > 1) ? $page - 1 : 1;
    $page_next  = ($page < $page_count) ? $page + 1 : $page_count;

    /* 将参数合成url字串 */
    $param_url = '?';
    if(!empty($param)) {
        foreach ($param AS $key => $value) {
            $param_url .= $key . '=' . $value . '&';
        }
    }

    $pager['url']          = $url;
    $pager['start']        = ($page -1) * $size;
    $pager['page']         = $page;
    $pager['size']         = $size;
    $pager['record_count'] = $record_count;
    $pager['page_count']   = $page_count;

    if ($pager['styleid'] == 0)
    {
        $pager['page_first']   = $url . $param_url . 'page=1';
        $pager['page_prev']    = $url . $param_url . 'page=' . $page_prev;
        $pager['page_next']    = $url . $param_url . 'page=' . $page_next;
        $pager['page_last']    = $url . $param_url . 'page=' . $page_count;
        $pager['array']  = array();
        for ($i = 1; $i <= $page_count; $i++)
        {
            $pager['array'][$i] = $i;
        }
    }
    else
    {
        $_pagenum = 10;     // 显示的页码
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
        $url_format = $url . $param_url . 'page=';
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
    $pager['search'] = $param;

    return $pager;
}

/**
 * 调用调查内容
 *
 * @access  public
 * @param   integer $id   调查的编号
 * @return  array
 */
function get_vote($id = '')
{
    /* 随机取得一个调查的主题 */
    if (empty($id))
    {
        $time = gmtime();
        $sql = 'SELECT vote_id, vote_name, can_multi, vote_count, RAND() AS rnd' .
               ' FROM ' . $GLOBALS['ecs']->table('vote') .
               " WHERE start_time <= '$time' AND end_time >= '$time' ".
               ' ORDER BY rnd LIMIT 1';
    }
    else
    {
        $sql = 'SELECT vote_id, vote_name, can_multi, vote_count' .
               ' FROM ' . $GLOBALS['ecs']->table('vote').
               " WHERE vote_id = '$id'";
    }

    $vote_arr = $GLOBALS['db']->getRow($sql);

    if ($vote_arr !== false && !empty($vote_arr))
    {
        /* 通过调查的ID,查询调查选项 */
        $sql_option = 'SELECT v.*, o.option_id, o.vote_id, o.option_name, o.option_count ' .
                      'FROM ' . $GLOBALS['ecs']->table('vote') . ' AS v, ' .
                            $GLOBALS['ecs']->table('vote_option') . ' AS o ' .
                      "WHERE o.vote_id = v.vote_id AND o.vote_id = '$vote_arr[vote_id]' ORDER BY o.option_order ASC, o.option_id DESC";
        $res = $GLOBALS['db']->getAll($sql_option);

        /* 总票数 */
        $sql = 'SELECT SUM(option_count) AS all_option FROM ' . $GLOBALS['ecs']->table('vote_option') .
               " WHERE vote_id = '" . $vote_arr['vote_id'] . "' GROUP BY vote_id";
        $option_num = $GLOBALS['db']->getOne($sql);

        $arr = array();
        $count = 100;
        foreach ($res AS $idx => $row)
        {
            if ($option_num > 0 && $idx == count($res) - 1)
            {
                $percent = $count;
            }
            else
            {
                $percent = ($row['vote_count'] > 0 && $option_num > 0) ? round(($row['option_count'] / $option_num) * 100) : 0;

                $count -= $percent;
            }
            $arr[$row['vote_id']]['options'][$row['option_id']]['percent'] = $percent;

            $arr[$row['vote_id']]['vote_id']    = $row['vote_id'];
            $arr[$row['vote_id']]['vote_name']  = $row['vote_name'];
            $arr[$row['vote_id']]['can_multi']  = $row['can_multi'];
            $arr[$row['vote_id']]['vote_count'] = $row['vote_count'];

            $arr[$row['vote_id']]['options'][$row['option_id']]['option_id']    = $row['option_id'];
            $arr[$row['vote_id']]['options'][$row['option_id']]['option_name']  = $row['option_name'];
            $arr[$row['vote_id']]['options'][$row['option_id']]['option_count'] = $row['option_count'];
        }

        $vote_arr['vote_id'] = (!empty($vote_arr['vote_id'])) ? $vote_arr['vote_id'] : '';

        $vote = array('id' => $vote_arr['vote_id'], 'content' => $arr);

        return $vote;
    }
}

/**
 * 获得浏览器名称和版本
 *
 * @access  public
 * @return  string
 */
function get_user_browser()
{
    if (empty($_SERVER['HTTP_USER_AGENT']))
    {
        return '';
    }

    $agent       = $_SERVER['HTTP_USER_AGENT'];
    $browser     = '';
    $browser_ver = '';

    if (preg_match('/MSIE\s([^\s|;]+)/i', $agent, $regs))
    {
        $browser     = 'Internet Explorer';
        $browser_ver = $regs[1];
    }
    elseif (preg_match('/FireFox\/([^\s]+)/i', $agent, $regs))
    {
        $browser     = 'FireFox';
        $browser_ver = $regs[1];
    }
    elseif (preg_match('/Maxthon/i', $agent, $regs))
    {
        $browser     = '(Internet Explorer ' .$browser_ver. ') Maxthon';
        $browser_ver = '';
    }
    elseif (preg_match('/Opera[\s|\/]([^\s]+)/i', $agent, $regs))
    {
        $browser     = 'Opera';
        $browser_ver = $regs[1];
    }
    elseif (preg_match('/OmniWeb\/(v*)([^\s|;]+)/i', $agent, $regs))
    {
        $browser     = 'OmniWeb';
        $browser_ver = $regs[2];
    }
    elseif (preg_match('/Netscape([\d]*)\/([^\s]+)/i', $agent, $regs))
    {
        $browser     = 'Netscape';
        $browser_ver = $regs[2];
    }
    elseif (preg_match('/safari\/([^\s]+)/i', $agent, $regs))
    {
        $browser     = 'Safari';
        $browser_ver = $regs[1];
    }
    elseif (preg_match('/NetCaptor\s([^\s|;]+)/i', $agent, $regs))
    {
        $browser     = '(Internet Explorer ' .$browser_ver. ') NetCaptor';
        $browser_ver = $regs[1];
    }
    elseif (preg_match('/Lynx\/([^\s]+)/i', $agent, $regs))
    {
        $browser     = 'Lynx';
        $browser_ver = $regs[1];
    }

    if (!empty($browser))
    {
       return addslashes($browser . ' ' . $browser_ver);
    }
    else
    {
        return 'Unknow browser';
    }
}

/**
 * 判断是否为搜索引擎蜘蛛
 *
 * @access  public
 * @return  string
 */
function is_spider($record = true)
{
    static $spider = NULL;

    if ($spider !== NULL)
    {
        return $spider;
    }

    if (empty($_SERVER['HTTP_USER_AGENT']))
    {
        $spider = '';

        return '';
    }

    $searchengine_bot = array(
        'googlebot',
        'mediapartners-google',
        'baiduspider+',
        'msnbot',
        'yodaobot',
        'yahoo! slurp;',
        'yahoo! slurp china;',
        'iaskspider',
        'sogou web spider',
        'sogou push spider'
    );

    $searchengine_name = array(
        'GOOGLE',
        'GOOGLE ADSENSE',
        'BAIDU',
        'MSN',
        'YODAO',
        'YAHOO',
        'Yahoo China',
        'IASK',
        'SOGOU',
        'SOGOU'
    );

    $spider = strtolower($_SERVER['HTTP_USER_AGENT']);

    foreach ($searchengine_bot AS $key => $value)
    {
        if (strpos($spider, $value) !== false)
        {
            $spider = $searchengine_name[$key];

            if ($record === true)
            {
                $GLOBALS['db']->autoReplace($GLOBALS['ecs']->table('searchengine'), array('date' => local_date('Y-m-d'), 'searchengine' => $spider, 'count' => 1), array('count' => 1));
            }

            return $spider;
        }
    }

    $spider = '';

    return '';
}

/**
 * 获得客户端的操作系统
 *
 * @access  private
 * @return  void
 */
function get_os()
{
    if (empty($_SERVER['HTTP_USER_AGENT']))
    {
        return 'Unknown';
    }

    $agent = strtolower($_SERVER['HTTP_USER_AGENT']);
    $os    = '';

    if (strpos($agent, 'win') !== false)
    {
        if (strpos($agent, 'nt 5.1') !== false)
        {
            $os = 'Windows XP';
        }
        elseif (strpos($agent, 'nt 5.2') !== false)
        {
            $os = 'Windows 2003';
        }
        elseif (strpos($agent, 'nt 5.0') !== false)
        {
            $os = 'Windows 2000';
        }
        elseif (strpos($agent, 'nt 6.0') !== false)
        {
            $os = 'Windows Vista';
        }
        elseif (strpos($agent, 'nt') !== false)
        {
            $os = 'Windows NT';
        }
        elseif (strpos($agent, 'win 9x') !== false && strpos($agent, '4.90') !== false)
        {
            $os = 'Windows ME';
        }
        elseif (strpos($agent, '98') !== false)
        {
            $os = 'Windows 98';
        }
        elseif (strpos($agent, '95') !== false)
        {
            $os = 'Windows 95';
        }
        elseif (strpos($agent, '32') !== false)
        {
            $os = 'Windows 32';
        }
        elseif (strpos($agent, 'ce') !== false)
        {
            $os = 'Windows CE';
        }
    }
    elseif (strpos($agent, 'linux') !== false)
    {
        $os = 'Linux';
    }
    elseif (strpos($agent, 'unix') !== false)
    {
        $os = 'Unix';
    }
    elseif (strpos($agent, 'sun') !== false && strpos($agent, 'os') !== false)
    {
        $os = 'SunOS';
    }
    elseif (strpos($agent, 'ibm') !== false && strpos($agent, 'os') !== false)
    {
        $os = 'IBM OS/2';
    }
    elseif (strpos($agent, 'mac') !== false && strpos($agent, 'pc') !== false)
    {
        $os = 'Macintosh';
    }
    elseif (strpos($agent, 'powerpc') !== false)
    {
        $os = 'PowerPC';
    }
    elseif (strpos($agent, 'aix') !== false)
    {
        $os = 'AIX';
    }
    elseif (strpos($agent, 'hpux') !== false)
    {
        $os = 'HPUX';
    }
    elseif (strpos($agent, 'netbsd') !== false)
    {
        $os = 'NetBSD';
    }
    elseif (strpos($agent, 'bsd') !== false)
    {
        $os = 'BSD';
    }
    elseif (strpos($agent, 'osf1') !== false)
    {
        $os = 'OSF1';
    }
    elseif (strpos($agent, 'irix') !== false)
    {
        $os = 'IRIX';
    }
    elseif (strpos($agent, 'freebsd') !== false)
    {
        $os = 'FreeBSD';
    }
    elseif (strpos($agent, 'teleport') !== false)
    {
        $os = 'teleport';
    }
    elseif (strpos($agent, 'flashget') !== false)
    {
        $os = 'flashget';
    }
    elseif (strpos($agent, 'webzip') !== false)
    {
        $os = 'webzip';
    }
    elseif (strpos($agent, 'offline') !== false)
    {
        $os = 'offline';
    }
    else
    {
        $os = 'Unknown';
    }

    return $os;
}

/**
 * 统计访问信息
 *
 * @access  public
 * @return  void
 */
function visit_stats()
{
    if (isset($GLOBALS['_CFG']['visit_stats']) && $GLOBALS['_CFG']['visit_stats'] == 'off')
    {
        return;
    }
    $time = gmtime();
    /* 检查客户端是否存在访问统计的cookie */
    $visit_times = (!empty($_COOKIE['ECS']['visit_times'])) ? intval($_COOKIE['ECS']['visit_times']) + 1 : 1;
    setcookie('ECS[visit_times]', $visit_times, $time + 86400 * 365, '/');

    $browser  = get_user_browser();
    $os       = get_os();
    $ip       = real_ip();
    $area     = ecs_geoip($ip);

    /* 语言 */
    if (!empty($_SERVER['HTTP_ACCEPT_LANGUAGE']))
    {
        $pos  = strpos($_SERVER['HTTP_ACCEPT_LANGUAGE'], ';');
        $lang = addslashes(($pos !== false) ? substr($_SERVER['HTTP_ACCEPT_LANGUAGE'], 0, $pos) : $_SERVER['HTTP_ACCEPT_LANGUAGE']);
    }
    else
    {
        $lang = '';
    }

    /* 来源 */
    if (!empty($_SERVER['HTTP_REFERER']) && strlen($_SERVER['HTTP_REFERER']) > 9)
    {
        $pos = strpos($_SERVER['HTTP_REFERER'], '/', 9);
        if ($pos !== false)
        {
            $domain = substr($_SERVER['HTTP_REFERER'], 0, $pos);
            $path   = substr($_SERVER['HTTP_REFERER'], $pos);

            /* 来源关键字 */
            if (!empty($domain) && !empty($path))
            {
                save_searchengine_keyword($domain, $path);
            }
        }
        else
        {
            $domain = $path = '';
        }
    }
    else
    {
        $domain = $path = '';
    }

    $sql = 'INSERT INTO ' . $GLOBALS['ecs']->table('stats') . ' ( ' .
                'ip_address, visit_times, browser, system, language, area, ' .
                'referer_domain, referer_path, access_url, access_time' .
            ') VALUES (' .
                "'$ip', '$visit_times', '$browser', '$os', '$lang', '$area', ".
                "'" . addslashes($domain) ."', '" . addslashes($path) ."', '" . addslashes(PHP_SELF) ."', '" . $time . "')";
    $GLOBALS['db']->query($sql);
}

/**
 * 更新订货日志  wuxurong
 *
 * @access  public
 * @param   integer $uid  操作者ID
 * @param   integer $d_id 订货ID
 * @param   integer $num  修改数量
 * @param   integer $areaid 店铺
 * @return  void
 */

function save_yindent_log($uid,$d_id,$num,$areaid,$d_ids)
{

	$time = gmtime();
	$sql ='INSERT INTO '.$GLOBALS['ecs']->table('yindent_log').'('.'uid,d_id,dr_log,dr_time,areaid,d_id'.') VALUES ('.
	"'$uid','$d_id','$num','$time','$areaid',$d_ids".")";
	$GLOBALS['db']->query($sql);
}
/**
 * 保存搜索引擎关键字
 *
 * @access  public
 * @return  void
 */
function save_searchengine_keyword($domain, $path)
{
    if (strpos($domain, 'google.com.tw') !== false && preg_match('/q=([^&]*)/i', $path, $regs))
    {
        $searchengine = 'GOOGLE TAIWAN';
        $keywords = urldecode($regs[1]); // google taiwan
    }
    if (strpos($domain, 'google.cn') !== false && preg_match('/q=([^&]*)/i', $path, $regs))
    {
        $searchengine = 'GOOGLE CHINA';
        $keywords = urldecode($regs[1]); // google china
    }
    if (strpos($domain, 'google.com') !== false && preg_match('/q=([^&]*)/i', $path, $regs))
    {
        $searchengine = 'GOOGLE';
        $keywords = urldecode($regs[1]); // google
    }
    elseif (strpos($domain, 'baidu.') !== false && preg_match('/wd=([^&]*)/i', $path, $regs))
    {
        $searchengine = 'BAIDU';
        $keywords = urldecode($regs[1]); // baidu
    }
    elseif (strpos($domain, 'baidu.') !== false && preg_match('/word=([^&]*)/i', $path, $regs))
    {
        $searchengine = 'BAIDU';
        $keywords = urldecode($regs[1]); // baidu
    }
    elseif (strpos($domain, '114.vnet.cn') !== false && preg_match('/kw=([^&]*)/i', $path, $regs))
    {
        $searchengine = 'CT114';
        $keywords = urldecode($regs[1]); // ct114
    }
    elseif (strpos($domain, 'iask.com') !== false && preg_match('/k=([^&]*)/i', $path, $regs))
    {
        $searchengine = 'IASK';
        $keywords = urldecode($regs[1]); // iask
    }
    elseif (strpos($domain, 'soso.com') !== false && preg_match('/w=([^&]*)/i', $path, $regs))
    {
        $searchengine = 'SOSO';
        $keywords = urldecode($regs[1]); // soso
    }
    elseif (strpos($domain, 'sogou.com') !== false && preg_match('/query=([^&]*)/i', $path, $regs))
    {
        $searchengine = 'SOGOU';
        $keywords = urldecode($regs[1]); // sogou
    }
    elseif (strpos($domain, 'so.163.com') !== false && preg_match('/q=([^&]*)/i', $path, $regs))
    {
        $searchengine = 'NETEASE';
        $keywords = urldecode($regs[1]); // netease
    }
    elseif (strpos($domain, 'yodao.com') !== false && preg_match('/q=([^&]*)/i', $path, $regs))
    {
        $searchengine = 'YODAO';
        $keywords = urldecode($regs[1]); // yodao
    }
    elseif (strpos($domain, 'zhongsou.com') !== false && preg_match('/word=([^&]*)/i', $path, $regs))
    {
        $searchengine = 'ZHONGSOU';
        $keywords = urldecode($regs[1]); // zhongsou
    }
    elseif (strpos($domain, 'search.tom.com') !== false && preg_match('/w=([^&]*)/i', $path, $regs))
    {
        $searchengine = 'TOM';
        $keywords = urldecode($regs[1]); // tom
    }
    elseif (strpos($domain, 'live.com') !== false && preg_match('/q=([^&]*)/i', $path, $regs))
    {
        $searchengine = 'MSLIVE';
        $keywords = urldecode($regs[1]); // MSLIVE
    }
    elseif (strpos($domain, 'tw.search.yahoo.com') !== false && preg_match('/p=([^&]*)/i', $path, $regs))
    {
        $searchengine = 'YAHOO TAIWAN';
        $keywords = urldecode($regs[1]); // yahoo taiwan
    }
    elseif (strpos($domain, 'cn.yahoo.') !== false && preg_match('/p=([^&]*)/i', $path, $regs))
    {
        $searchengine = 'YAHOO CHINA';
        $keywords = urldecode($regs[1]); // yahoo china
    }
    elseif (strpos($domain, 'yahoo.') !== false && preg_match('/p=([^&]*)/i', $path, $regs))
    {
        $searchengine = 'YAHOO';
        $keywords = urldecode($regs[1]); // yahoo
    }
    elseif (strpos($domain, 'msn.com.tw') !== false && preg_match('/q=([^&]*)/i', $path, $regs))
    {
        $searchengine = 'MSN TAIWAN';
        $keywords = urldecode($regs[1]); // msn taiwan
    }
    elseif (strpos($domain, 'msn.com.cn') !== false && preg_match('/q=([^&]*)/i', $path, $regs))
    {
        $searchengine = 'MSN CHINA';
        $keywords = urldecode($regs[1]); // msn china
    }
    elseif (strpos($domain, 'msn.com') !== false && preg_match('/q=([^&]*)/i', $path, $regs))
    {
        $searchengine = 'MSN';
        $keywords = urldecode($regs[1]); // msn
    }

    if (!empty($keywords))
    {
        $gb_search = array('YAHOO CHINA', 'TOM', 'ZHONGSOU', 'NETEASE', 'SOGOU', 'SOSO', 'IASK', 'CT114', 'BAIDU');
        if (EC_CHARSET == 'utf-8' && in_array($searchengine, $gb_search))
        {
            $keywords = ecs_iconv('GBK', 'UTF8', $keywords);
        }
        if (EC_CHARSET == 'gbk' && !in_array($searchengine, $gb_search))
        {
            $keywords = ecs_iconv('UTF8', 'GBK', $keywords);
        }

        $GLOBALS['db']->autoReplace($GLOBALS['ecs']->table('keywords'), array('date' => local_date('Y-m-d'), 'searchengine' => $searchengine, 'keyword' => addslashes($keywords), 'count' => 1), array('count' => 1));
    }
}

/**
 * 获得指定用户、商品的所有标记
 *
 * @access  public
 * @param   integer $goods_id
 * @param   integer $user_id
 * @return  array
 */
function get_tags($goods_id = 0, $user_id = 0)
{
    $where = '';
    if ($goods_id > 0)
    {
        $where .= " goods_id = '$goods_id'";
    }

    if ($user_id > 0)
    {
        if ($goods_id > 0)
        {
            $where .= " AND";
        }
        $where .= " user_id = '$user_id'";
    }

    if ($where > '')
    {
        $where = ' WHERE' . $where;
    }

    $sql = 'SELECT tag_id, user_id, tag_words, COUNT(tag_id) AS tag_count' .
            ' FROM ' . $GLOBALS['ecs']->table('tag') .
            "$where GROUP BY tag_words";
    $arr = $GLOBALS['db']->getAll($sql);

    return $arr;
}

/**
 * 获取指定主题某个模板的主题的动态模块
 *
 * @access  public
 * @param   string       $theme    模板主题
 * @param   string       $tmp      模板名称
 *
 * @return array()
 */
function get_dyna_libs($theme, $tmp)
{
	$ex = explode('.', $tmp);
    $ext = end($ex);
    $tmp = basename($tmp,".$ext");
    $sql = 'SELECT region, library, sort_order, id, number, type' .
            ' FROM ' . $GLOBALS['ecs']->table('template') .
            " WHERE theme = '$theme' AND filename = '" . $tmp . "' AND type > 0 AND remarks=''".
            ' ORDER BY region, library, sort_order';
    $res = $GLOBALS['db']->getAll($sql);

    $dyna_libs = array();
    foreach ($res AS $row)
    {
        $dyna_libs[$row['region']][$row['library']][] = array(
            'id'     => $row['id'],
            'number' => $row['number'],
            'type'   => $row['type']
        );
    }

    return $dyna_libs;
}

/**
 * 替换动态模块
 *
 * @access  public
 * @param   string       $matches    匹配内容
 *
 * @return string        结果
 */
function dyna_libs_replace($matches)
{
    $key = '/' . $matches[1];

    if ($row = array_shift($GLOBALS['libs'][$key]))
    {
        $str = '';
        switch($row['type'])
        {
            case 1:
                // 分类的商品
                $str = '{assign var="cat_goods" value=$cat_goods_' .$row['id']. '}{assign var="goods_cat" value=$goods_cat_' .$row['id']. '}';
                break;
            case 2:
                // 品牌的商品
                $str = '{assign var="brand_goods" value=$brand_goods_' .$row['id']. '}{assign var="goods_brand" value=$goods_brand_' .$row['id']. '}';
                break;
            case 3:
                // 文章列表
                $str = '{assign var="articles" value=$articles_' .$row['id']. '}{assign var="articles_cat" value=$articles_cat_' .$row['id']. '}';
                break;
            case 4:
                //广告位
                $str = '{assign var="ads_id" value=' . $row['id'] . '}{assign var="ads_num" value=' . $row['number'] . '}';
                break;
        }
        return $str . $matches[0];
    }
    else
    {
        return $matches[0];
    }
}

/**
 * 处理上传文件，并返回上传图片名(上传失败时返回图片名为空）
 *
 * @access  public
 * @param array     $upload     $_FILES 数组
 * @param array     $type       图片所属类别，即data目录下的文件夹名
 *
 * @return string               上传图片名
 */
function upload_file($upload, $type)
{
    if (!empty($upload['tmp_name']))
    {
        $ftype = check_file_type($upload['tmp_name'], $upload['name'], '|png|jpg|jpeg|gif|doc|xls|txt|zip|ppt|pdf|rar|docx|xlsx|pptx|');
        if (!empty($ftype))
        {
            $name = date('Ymd');
            for ($i = 0; $i < 6; $i++)
            {
                $name .= chr(mt_rand(97, 122));
            }

            $name = $_SESSION['user_id'] . '_' . $name . '.' . $ftype;

            $target = ROOT_PATH . DATA_DIR . '/' . $type . '/' . $name;
            if (!move_upload_file($upload['tmp_name'], $target))
            {
                $GLOBALS['err']->add($GLOBALS['_LANG']['upload_file_error'], 1);

                return false;
            }
            else
            {
                return $name;
            }
        }
        else
        {
            $GLOBALS['err']->add($GLOBALS['_LANG']['upload_file_type'], 1);

            return false;
        }
    }
    else
    {
        $GLOBALS['err']->add($GLOBALS['_LANG']['upload_file_error']);
        return false;
    }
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
function show_message($content, $links = '', $hrefs = '', $type = 'info', $auto_redirect = true)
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
	if(isset($GLOBALS['_LANG']['sys_msg']))
	{
    $position = assign_ur_here(0, $GLOBALS['_LANG']['sys_msg']);
    $GLOBALS['smarty']->assign('page_title', $position['title']);   // 页面标题
    $GLOBALS['smarty']->assign('ur_here',    $position['ur_here']); // 当前位置
	}
    if (is_null($GLOBALS['smarty']->get_template_vars('helps')))
    {
        $GLOBALS['smarty']->assign('helps', get_shop_help($_SESSION['area_rate_id'],$_SESSION['lang_s'])); // 网店帮助
    }
$hot_goods_list = array_chunk(get_recommend_goods('hot','',0,$_SESSION['lang_s']), 4);
	$GLOBALS['smarty']->assign('hot_goods',      $hot_goods_list[0]);     // 最新商哿
	if(isset($hot_goods_list[1]))
    $GLOBALS['smarty']->assign('hot_goodss',      $hot_goods_list[1]);     // 最新商哿

	$new_goods_list = array_chunk(get_recommend_goods('new','',0,$_SESSION['lang_s']), 4);
	
	if(isset($new_goods_list[0]))
	$GLOBALS['smarty']->assign('new_goods',      $new_goods_list[0]);     // 最新商哿
	if(isset($new_goods_list[1]))
    $GLOBALS['smarty']->assign('new_goodss',      $new_goods_list[1]);     // 最新商哿
    $GLOBALS['smarty']->assign('auto_redirect', $auto_redirect);
    $GLOBALS['smarty']->assign('message', $msg);
    $GLOBALS['smarty']->display('message.dwt');

    exit;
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
function show_message_user($content, $links = '', $hrefs = '', $type = 'info', $auto_redirect = true)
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
	if(isset($GLOBALS['_LANG']['sys_msg']))
	{
    $position = assign_ur_here(0, $GLOBALS['_LANG']['sys_msg']);
    $GLOBALS['smarty']->assign('page_title', $position['title']);   // 页面标题
    $GLOBALS['smarty']->assign('ur_here',    $position['ur_here']); // 当前位置
	}
    if (is_null($GLOBALS['smarty']->get_template_vars('helps')))
    {
        $GLOBALS['smarty']->assign('helps', get_shop_help($_SESSION['area_rate_id'],$_SESSION['lang_s'])); // 网店帮助
    }
$hot_goods_list = array_chunk(get_recommend_goods('hot','',0,$_SESSION['lang_s']), 4);
	$GLOBALS['smarty']->assign('hot_goods',      $hot_goods_list[0]);     // 最新商哿
	if(isset($hot_goods_list[1]))
    $GLOBALS['smarty']->assign('hot_goodss',      $hot_goods_list[1]);     // 最新商哿

	$new_goods_list = array_chunk(get_recommend_goods('new','',0,$_SESSION['lang_s']), 4);
	
	if(isset($new_goods_list[0]))
	$GLOBALS['smarty']->assign('new_goods',      $new_goods_list[0]);     // 最新商哿
	if(isset($new_goods_list[1]))
    $GLOBALS['smarty']->assign('new_goodss',      $new_goods_list[1]);     // 最新商哿
    $GLOBALS['smarty']->assign('auto_redirect', $auto_redirect);
    $GLOBALS['smarty']->assign('message', $msg);
    $GLOBALS['smarty']->display('message_user.dwt');

    exit;
}

/**
 * 将一个形如+10, 10, -10, 10%的字串转换为相应数字，并返回操作符号
 *
 * @access  public
 * @param   string      str     要格式化的数据
 * @param   char        operate 操作符号，只能返回‘+’或‘*’;
 * @return  float       value   浮点数
 */
function parse_rate_value($str, &$operate)
{
    $operate = '+';
    $is_rate = false;

    $str = trim($str);
    if (empty($str))
    {
        return 0;
    }
    if ($str[strlen($str) - 1] == '%')
    {
        $value = floatval($str);
        if ($value > 0)
        {
            $operate = '*';

            return $value / 100;
        }
        else
        {
            return 0;
        }
    }
    else
    {
        return floatval($str);
    }
}

/**
 * 重新计算购物车中的商品价格：目的是当用户登录时享受会员价格，当用户退出登录时不享受会员价格
 * 如果商品有促销，价格不变
 *
 * @access  public
 * @return  void
 */
function recalculate_price()
{
    /* 取得有可能改变价格的商品：除配件和赠品之外的商品 */
    $sql = 'SELECT c.rec_id, c.goods_id, c.goods_attr_id, g.promote_price, g.promote_start_date, c.goods_number,'.
                "g.promote_end_date, IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS member_price ".
            'FROM ' . $GLOBALS['ecs']->table('cart') . ' AS c '.
            'LEFT JOIN ' . $GLOBALS['ecs']->table('goods') . ' AS g ON g.goods_id = c.goods_id '.
            "LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
                    "ON mp.goods_id = g.goods_id AND mp.user_rank = '" . $_SESSION['user_rank'] . "' ".
            "WHERE session_id = '" .SESS_ID. "' AND c.parent_id = 0 AND c.zengsong!=5 AND c.is_gift = 0 AND c.goods_id > 0 " .
            "AND c.rec_type = '" . CART_GENERAL_GOODS . "' AND c.extension_code not like '%package_buy%' and dl_dlsp=1  ";

            $res = $GLOBALS['db']->getAll($sql);

    foreach ($res AS $row)
    {
        $attr_id    = empty($row['goods_attr_id']) ? array() : explode(',', $row['goods_attr_id']);
     

        $goods_price = get_final_price($row['goods_id'], $row['goods_number'], true, $attr_id);


        $goods_sql = "UPDATE " .$GLOBALS['ecs']->table('cart'). " SET goods_price = '$goods_price' ".
                     "WHERE goods_id = '" . $row['goods_id'] . "' AND session_id = '" . SESS_ID . "' AND rec_id = '" . $row['rec_id'] . "'";

        $GLOBALS['db']->query($goods_sql);
    }

    /* 删除赠品，重新选择 */
    $GLOBALS['db']->query('DELETE FROM ' . $GLOBALS['ecs']->table('cart') .
        " WHERE session_id = '" . SESS_ID . "' AND is_gift > 0");
}

/**
 * 查询评论内容
 *
 * @access  public
 * @params  integer     $id
 * @params  integer     $type
 * @params  integer     $page
 * @return  array
 */
function assign_comment($id, $type, $page = 1)
{

    /* 取得评论列表 */
    $count = $GLOBALS['db']->getOne('SELECT COUNT(*) FROM ' .$GLOBALS['ecs']->table('comment').
           " WHERE id_value = ".$id." AND comment_type = ".$type." AND status = 1 AND parent_id = 0");
    $size  = !empty($GLOBALS['_CFG']['comments_number']) ? $GLOBALS['_CFG']['comments_number'] : 5;

    $page_count = ($count > 0) ? intval(ceil($count / $size)) : 1;

    $sql = 'SELECT * FROM ' . $GLOBALS['ecs']->table('comment') .
            " WHERE id_value = ".$id." AND comment_type = ".$type." AND status = 1 AND parent_id = 0".
            ' ORDER BY comment_id DESC';
    $res = $GLOBALS['db']->selectLimit($sql, $size, ($page-1) * $size);

    $arr = array();
    $ids = '';
    while ($row = $GLOBALS['db']->fetchRow($res))
    {
		if(isset($row['order_id'])&&$row['order_id']>0)
		{
			$sql = 'SELECT order_sn FROM ' . $GLOBALS['ecs']->table('order_info') ." where order_id=".$row['order_id'];
			$order_sn = $GLOBALS['db']->getOne($sql);
		}else
		{
			$order_sn = '';
		}
		$username_first_char = '';
		if(isset($row['user_name'])&&$row['user_name']!='')
		$username_first_char = mb_substr($row['user_name'], 0, 1, 'UTF-8'); // 用mb_substr兼容中文/英文
        $ids .= $ids ? ",$row[comment_id]" : $row['comment_id'];
        $arr[$row['comment_id']]['id']       = $row['comment_id'];
        $arr[$row['comment_id']]['email']    = $row['email'];
		$arr[$row['comment_id']]['order_id']    = $order_sn;
        $arr[$row['comment_id']]['username'] = $row['user_name'];
		$arr[$row['comment_id']]['username_first_char'] = $username_first_char;
        $arr[$row['comment_id']]['content']  = str_replace('\r\n', '<br />', htmlspecialchars($row['content']));
        $arr[$row['comment_id']]['content']  = nl2br(str_replace('\n', '<br />', $arr[$row['comment_id']]['content']));
        $arr[$row['comment_id']]['rank']     = $row['comment_rank'];
        $arr[$row['comment_id']]['comment_rank']     = comment_rank(intval($row['comment_rank']));
        $arr[$row['comment_id']]['add_time'] = local_date($GLOBALS['_CFG']['time_format'], $row['add_time']);
    }
    /* 取得已有回复的评论 */
    if ($ids)
    {
        $sql = 'SELECT * FROM ' . $GLOBALS['ecs']->table('comment') .
                " WHERE parent_id IN( $ids )";
        $res = $GLOBALS['db']->query($sql);
        while ($row = $GLOBALS['db']->fetch_array($res))
        {
            $arr[$row['parent_id']]['re_content']  = nl2br(str_replace('\n', '<br />', htmlspecialchars($row['content'])));
            $arr[$row['parent_id']]['re_add_time'] = local_date($GLOBALS['_CFG']['time_format'], $row['add_time']);
            $arr[$row['parent_id']]['re_email']    = $row['email'];
            $arr[$row['parent_id']]['re_username'] = $row['user_name'];
        }
    }
    /* 分页样式 */
    //$pager['styleid'] = isset($GLOBALS['_CFG']['page_style'])? intval($GLOBALS['_CFG']['page_style']) : 0;
    $pager['page']         = $page;
    $pager['size']         = $size;
    $pager['record_count'] = $count;
    $pager['page_count']   = $page_count;
    $pager['page_first']   = "javascript:gotoPage(1,$id,$type)";
    $pager['page_prev']    = $page > 1 ? "javascript:gotoPage(" .($page-1). ",$id,$type)" : 'javascript:;';
    $pager['page_next']    = $page < $page_count ? 'javascript:gotoPage(' .($page + 1) . ",$id,$type)" : 'javascript:;';
    $pager['page_last']    = $page < $page_count ? 'javascript:gotoPage(' .$page_count. ",$id,$type)"  : 'javascript:;';

    $cmt = array('comments' => $arr, 'pager' => $pager);

    return $cmt;
}

function assign_template($ctype = '', $catlist = array())
{
    global $smarty;
    
    // SEO canonical 基底網址（各頁可 assign canonical_path 後輸出 <link rel="canonical">）
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '';
    $base = $smarty->get_template_vars('ecs_site_root');
    if ($base === null || $base === '') {
        $base = (isset($GLOBALS['ecs_site_root']) && $GLOBALS['ecs_site_root'] !== '') ? rtrim(str_replace('\\', '/', $GLOBALS['ecs_site_root']), '/') : '';
    }
    $smarty->assign('canonical_base_url', $scheme . '://' . $host . ($base ? $base . '/' : '/'));
    
    $smarty->assign('helps',      get_shop_help($_SESSION['area_rate_id'],$_SESSION['lang_s']));        // 网店帮助
    //$smarty->assign('articles_index',  get_cat_articles(14));       // 新手必看文章列表
    //$smarty->assign('image_width',   $GLOBALS['_CFG']['image_width']);
    //$smarty->assign('image_height',  $GLOBALS['_CFG']['image_height']);
    $smarty->assign('fb_page_url', 'https://www.facebook.com/icmarts/');
    //$dqurl = 'https://'.$_SERVER['HTTP_HOST'].$_SERVER['PHP_SELF'].'?'.$_SERVER['QUERY_STRING'];
   // $smarty->assign('dqurl',   $dqurl);
   // $smarty->assign('qq',            explode(',', $GLOBALS['_CFG']['qq']));
    $smarty->assign('ww',            explode(',', $GLOBALS['_CFG']['ww']));
    $smarty->assign('ym',            explode(',', $GLOBALS['_CFG']['ym']));
    $smarty->assign('msn',           explode(',', $GLOBALS['_CFG']['msn']));
   // $smarty->assign('skype',         explode(',', $GLOBALS['_CFG']['skype']));
    //$smarty->assign('stats_code',    $GLOBALS['_CFG']['stats_code']);
    //$smarty->assign('copyright',     sprintf($GLOBALS['_LANG']['copyright'], date('Y'), $GLOBALS['_CFG']['shop_name']));
   // $smarty->assign('shop_name',     $GLOBALS['_CFG']['shop_name']);
   // $smarty->assign('service_email', $GLOBALS['_CFG']['service_email']);
    $smarty->assign('service_phone', $GLOBALS['_CFG']['service_phone']);
	if(isset($GLOBALS['_CFG']['whatsapp']))
	 $smarty->assign('whatsapp', $GLOBALS['_CFG']['whatsapp']);
    //$smarty->assign('shop_address',  $GLOBALS['_CFG']['shop_address']);
    //$smarty->assign('licensed',      license_info());
    //$smarty->assign('ecs_version',   VERSION);
    //$smarty->assign('icp_number',    $GLOBALS['_CFG']['icp_number']);
    $smarty->assign('keywords_list',  get_kwd_list()); //搜素的关键字列表
    $smarty->assign('keywords_list_tw',  get_kwd_list_tw()); //搜素的关键字列表
	$twurl = 'l=zh-tw';
    $smarty->assign('lang_list_name_tw1',$twurl);
	$FBuser_id  = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '0';
	$smarty->assign('FBuser_id',   $FBuser_id);  
	$smarty->assign('fb_user',$_SESSION['user_id']); 
	$action_source = isset($_COOKIE['ig_source']) ? 'instagram' : 'website';
	$smarty->assign('action_source',   $action_source);
	$fbHB = isset($_SESSION['area_rate_code']) ? $_SESSION['area_rate_code'] : 'HKD';
	$smarty->assign('fbHB',   $fbHB);
	
	$enurl = 'l=zh-en';
    $smarty->assign('lang_list_name_en1',$enurl);
	
	
	
    if(isset($_SESSION["swvalue"]))
    {
    	$smarty->assign('swvalue',   $_SESSION["swvalue"]);
    }
    if(isset($_SESSION["xwvalue"]))
    {
    	$smarty->assign('xwvalue',   $_SESSION["xwvalue"]);
    }
	
	if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']=='zh-en')//英文版本
	{
		$smarty->assign('lang_list_name_tw','Chinese');
		$smarty->assign('points_name',   $GLOBALS['_CFG']['integral_name']);
		$smarty->assign('jsyh_title',   'BUY MORE , SAVE MORE');
		$smarty->assign('cx_title',   'FLASH SALES');
		$smarty->assign('tg',   'Group buying');
		$smarty->assign('jjhd',   'Price reduction activities');
		$smarty->assign('rxhd',   'Hot selling combination');
		$smarty->assign('shouye',   'HOME');
		$smarty->assign('zwtjnr',   'No content has been added yet!!!');
		$smarty->assign('grzx',   'My Centre');
		$smarty->assign('yhxx',   'User Information');
		$smarty->assign('shdz',   'Delivery Address');
		$smarty->assign('wdly',   'My message');
		$smarty->assign('zjgl',   'Fund Management');
		$smarty->assign('xjjgl',   'Cash Coupon');
		$smarty->assign('tc',   'quit');
		$smarty->assign('dlzc',   'Register/Login');
		$smarty->assign('xzqy',   'Select Region:');
		$smarty->assign('sstj',   'search');
		$smarty->assign('mdcx',   'retail store');
		$smarty->assign('zxkf',   'Online Service');
		$smarty->assign('gwc',   'shopping cart');
		$smarty->assign('gdlss',   'more');
		$smarty->assign('zhssss',   'After folding');
		$smarty->assign('rise',   'up');
		$smarty->assign('ljgm',   'Buy Now');
		$smarty->assign('cjrmsp',   'Seasonal Favorites');
		$smarty->assign('zxdh',   'New Arrivals');
		$smarty->assign('lxwm',   'contact us');
		$smarty->assign('mdcx',   'retail store');
		$smarty->assign('dh',   'tel');
		$smarty->assign('cplby',   'Product List Page');
		$smarty->assign('nyxz',   'You have selected');
		$smarty->assign('mr',   'default');
		$smarty->assign('xlll',   'sales volume');
		$smarty->assign('xplll',   'New product');
		$smarty->assign('rmjp',   'Hot Selection');
		$smarty->assign('djrm',   'Hot selling in the current season');
		$smarty->assign('xptj',   'New product recommendation');
		$smarty->assign('bspsyhd',   'This product is applicable to activities: ');
		$smarty->assign('mmm',   'Buy');
		
		$smarty->assign('jlkyh',   'pieces');
		$smarty->assign('jjjjjj',   'piece');
		$smarty->assign('mysp',   'Free shipping goods');
		$smarty->assign('yjjjj',   'Reg.');
		$smarty->assign('jyx',   'Suggested selection');
		$smarty->assign('ccjy',   'Size recommendations');
		$smarty->assign('spbm',   'Product ID');
		$smarty->assign('sptm',   'Product barcode');
		$smarty->assign('kcyhd',   'Joined Sales Activities');
		$smarty->assign('kcqk',   'Stock ：');
		$smarty->assign('xzsl',   'Select quantity');
		$smarty->assign('jrgwc',   'ADD TO CART');
		$smarty->assign('zxkf',   'Online Service');
		$smarty->assign('kfrx',   'Hotline');
		$smarty->assign('twxq',   'Product Description');
		$smarty->assign('sxxq',   'Size Chart');
		$smarty->assign('cmxqt',   'SIZE CHART');
		$smarty->assign('sppj',   'Product evaluation');
		$smarty->assign('xpyh',   'Optional discounts');
		$smarty->assign('yxz',   'Selected');
		$smarty->assign('yhj',   'Discounted price');
		$smarty->assign('bsp',   'This product');
		$smarty->assign('ckxq',   'View Details');
		$smarty->assign('ndpl',   'Your evaluation');
		$smarty->assign('yhm',   'user name');
		$smarty->assign('plnr',   'Comment content');
		$smarty->assign('yzm',   'Verification code');
		$smarty->assign('tjpl',   'Submit comments');
		$smarty->assign('zsmypl',   'There are currently no user comments available');
		$smarty->assign('nmyh',   'Anonymous user');
		$smarty->assign('qsrssnr',   'Please enter search content');
		$smarty->assign('gggggg',   'Total');
		$smarty->assign('yyyyy',   'page');
		$smarty->assign('tzzzz',   'Jump');
		$smarty->assign('yccjrgwc',   'Successfully added to shopping cart');
		$smarty->assign('tsnr',   'Prompt Properties');
		$smarty->assign('jsssss',   'CHECK OUT');
		$smarty->assign('jxgw',   'CLOSE');
		$smarty->assign('gwcsp',   'Shopping Cart Items');
		$smarty->assign('spmc',   'Product name');
		$smarty->assign('spsx',   'Size Chart');
		$smarty->assign('spjg',   'commodity price');
		$smarty->assign('spsl',   'Product quantity');
		$smarty->assign('xjjjjj',   'Subtotal');
		$smarty->assign('czzzz',   'operation');
		$smarty->assign('ccpcytg',   'This product is included in the group purchase product discount price');
		$smarty->assign('sll',   'quantity');
		$smarty->assign('sccccc',   'delete');
		$smarty->assign('ccpxyzs',   'This product enjoys exclusive event discounts');
		$smarty->assign('ccpxyzsdd',   'This product enjoys exclusive order discounts and discounts');
		$smarty->assign('ccpxyddmj',   'This product enjoys exclusive order discounts');
		$smarty->assign('jspcy',   'Items participating in Promotions');
		$smarty->assign('zggggg',   'altogether');
		$smarty->assign('jspzg',   'items ( excluding shipping)');
		$smarty->assign('ljjz',   'Continue Check Out');
		$smarty->assign('gxgwc',   'Update shopping cart');	
		$smarty->assign('xgshdz',   'Modify shipping address');	
		$smarty->assign('xzshdz',   'Add shipping address');	
		$smarty->assign('shrxm',   'Consignee Name');	
		$smarty->assign('sjjl',   'mobile phone');
		$smarty->assign('rgpsd',   'If you want to ship to another country, please fill in the local area code and phone number directly');	
		$smarty->assign('yzbm',   'zip code');
		$smarty->assign('dzyjdz',   'Email address');
		$smarty->assign('ddxxjg',   'The order information and follow-up status will be directly sent to the email you have filled out');
		$smarty->assign('psqy',   'Delivery area');
		$smarty->assign('shdzxz',   'Shipping address selection');
		$smarty->assign('zjdz',   'My own address');
		$smarty->assign('sfz',   'Shunfeng Station');
		$smarty->assign('zngfwzx',   'Smart cabinet, service center, OK, 7-11, Shell service station, red tea house, individual store');
		$smarty->assign('ddzq',   'Self pickup at the store');
		$smarty->assign('xxdz',   'Detailed address');
		$smarty->assign('srzdmcz',   'Enter the site code to search');
		$smarty->assign('czsss',   'lookup');
		$smarty->assign('sfzqd',   'SF Self Collection Point');
		
		
		$smarty->assign('qhdp',   'Pickup store');
		$smarty->assign('ltamzd',   'Letao Macau Station');
		$smarty->assign('ltndzd',   'Letao Mainland Site');
		$smarty->assign('zhhhh',   'Account');
		$smarty->assign('qtxndzd',   'Please fill in your website');
		$smarty->assign('qtxgndsd',   'Please fill in the domestic pickup address');
		$smarty->assign('bsbjx',   'Keep and continue');
		$smarty->assign('shxx',   'Receiving information');
		$smarty->assign('yxzdz',   'Selected writing address');
		$smarty->assign('xzdzs',   'Choose a writing address');
		$smarty->assign('xgggl',   'modify');
		$smarty->assign('tjdz',   'Add Address');
		$smarty->assign('spqd',   'Product List');
		$smarty->assign('ndddmz',   'Your order is fulfilled');
		$smarty->assign('nhyyy',   'You still have');
		$smarty->assign('jzpwx',   'The gift was not selected to be added to the shopping cart');
		$smarty->assign('zffs',   'Payment method');
		$smarty->assign('xzsss',   'choice');
		$smarty->assign('mccccc',   'name');
		$smarty->assign('ddms',   'Ordering Description');
		$smarty->assign('sxffff',   'Handling fees');
		$smarty->assign('psfss',   'Delivery method');
		$smarty->assign('fyyyy',   'cost');
		$smarty->assign('mfed',   'Free quota');
		$smarty->assign('bjfy',   'Insurance cost');
		$smarty->assign('qhddd',   'Pickup location');
		$smarty->assign('cxxzzqd',   'Re select self pickup point');
		$smarty->assign('zqdsss',   'Self pickup point');
		$smarty->assign('qtxx',   'Other information');
		$smarty->assign('pssfbj',   'Does delivery require insurance');
		$smarty->assign('ddfyy',   'Order postscript');
		$smarty->assign('srxjjslh',   'Enter the cash coupon serial number');
		$smarty->assign('qxzzzz',   'Please select');
		$smarty->assign('zzxjj',   'Verify cash volume');
		$smarty->assign('zzxjs',   'Cash roll');
		$smarty->assign('tjdd',   'place order');
		$smarty->assign('gddwchn',   'The order is completed, you will receive');
		$smarty->assign('yjjz',   'and bonus');
		$smarty->assign('ddddddddddd',   '');
		$smarty->assign('ddmjzk',   'Order full discount');
		$smarty->assign('spzj',   'Total products money');
		$smarty->assign('fpse',   'Invoice tax amount');
		$smarty->assign('psfy',   'Delivery fees');
		$smarty->assign('zfsxf',   'Payment of handling fees');
		$smarty->assign('bzfy',   'Packaging costs');
		$smarty->assign('hkfy',   'Greeting card expenses');
		$smarty->assign('syye',   'Use balance');
		$smarty->assign('sydljmj',   'Use of agency franchise fees');
		$smarty->assign('syjjey',   'Use bonus balance');
		$smarty->assign('syjfff',   'Using points');
		$smarty->assign('syxjj',   'Using cash coupons');
		$smarty->assign('yfkje',   'Payable amount');
		$smarty->assign('xtxx',   'system information');
		$smarty->assign('wdzh',   'My account');
		$smarty->assign('hyyyye',   'Welcome Page');
		
		$smarty->assign('scjjj',   'Favorites');
		$smarty->assign('wbtxm',   'Required items with *');
		$smarty->assign('jfscsp',   'Mall of goods consumed integral points：');
		$smarty->assign('csrq',   'date of birth');
		$smarty->assign('xbbb',   'Gender');
		$smarty->assign('tjrrr',   'Recommended by');
		$smarty->assign('qrxg',   'Confirm modification');
		$smarty->assign('xgmm',   'Change password');
		$smarty->assign('ndjcxx',   'Your basic information');
		$smarty->assign('dlyxx',   'Login email');
		$smarty->assign('sjhmm',   'Mobile phone number');
		$smarty->assign('scdl',   'Last login');
		$smarty->assign('ndzh',   'Your account');
		$smarty->assign('jmjjj',   'Franchise fee');
		$smarty->assign('xtmrhb',   'System default currency');
		$smarty->assign('jjjss',   'bonus');
		$smarty->assign('hbbb',   'Red envelope');
		$smarty->assign('zqdmhc',   'Self extracting point fuzzy search');
		$smarty->assign('shdzgl',   'Shipping address management');
		$smarty->assign('tyhmb',   'User name, phone number, or email address can be bound');
		$smarty->assign('swmrdz',   'Set as default address');
		$smarty->assign('ckscwj',   'View uploaded files');
		$smarty->assign('mtppp',   'No pictures');
		$smarty->assign('scnr',   'Upload content');
		$smarty->assign('ddgll',   'order management');
		$smarty->assign('sydddd',   'All orders');
		$smarty->assign('dfkkk',   'obligation');
		$smarty->assign('dfkkkf',   'To be shipped');
		$smarty->assign('dfkshf',   'Goods to be received');
		$smarty->assign('xxdgmjl',   'Offline store purchase records');
		$smarty->assign('fwdd',   'Service Orders');
		$smarty->assign('ddjel',   'Order amount');
		$smarty->assign('syyew',   'use');
		$smarty->assign('ddgk',   'Order Overview');
		$smarty->assign('fksjj',   'Payment time');
		$smarty->assign('kddh',   'Express tracking number');
		$smarty->assign('ngdxdd',   'The order from that store');
		$smarty->assign('lybz',   'Comment');
		$smarty->assign('spps',   'commodity');
		$smarty->assign('xqqs',   'details');
		$smarty->assign('djjj',   'unit price');
		$smarty->assign('yhhs',   'preferential');
		$smarty->assign('syjmj',   'Using franchise funds');
		$smarty->assign('syjjs',   'Use bonus');
		$smarty->assign('ndjmjym',   'Your franchise deposit balance');
		$smarty->assign('zjsyjmj',   'Additional use of franchise fund balance');
		$smarty->assign('zjsyje',   'Additional use of bonus balance');
		$smarty->assign('ndjjye',   'Your bonus balance');
		$smarty->assign('tjse',   'submit to');
		$smarty->assign('czcwdl',   'Recharge as an agent');
		$smarty->assign('ckjjyf',   'Record and view the number of bonuses paid and unpaid');
		$smarty->assign('jjtx',   'Bonus withdrawal');
		$smarty->assign('ndqd',   'Your current total available funds are');
		$smarty->assign('czlx',   'Recharge type');
		$smarty->assign('zhjjhy',   'Account bonus and');
		$smarty->assign('dlcz',   'Proxy recharge');
		$smarty->assign('yecz',   'Balance recharge');
		$smarty->assign('zgfjj',   'Total bonus payment');
		$smarty->assign('tkk',   'refund');
		$smarty->assign('wfjj',   'Unpaid bonus');
		$smarty->assign('wdxjj',   'My cash coupon');
		$smarty->assign('xjjsh',   'Cash coupon serial number');
		$smarty->assign('xjjmc',   'Name of cash coupon');
		$smarty->assign('xjjje',   'Cash coupon amount');
		$smarty->assign('xjjzt',   'Cash coupon status');
		$smarty->assign('wdscj',   'My Favorite');
		$smarty->assign('dlssss',   'Login');
		$smarty->assign('yhmdy',   'User name/email/phone number');
		$smarty->assign('qsryxdyhxx',   'Please enter valid user information');
		$smarty->assign('qsrgs',   'Please enter a 6-digit password containing letters');
		$smarty->assign('wxmm',   'Invalid password');
		$smarty->assign('jzw',   'Remember me');
		$smarty->assign('wjlmm',   'Forgot password');
		$smarty->assign('dhdxzhmm',   'SMS');
		$smarty->assign('sjgjh',   'Country Code');
		$smarty->assign('qsrdhxx',   'Please enter phone information');
		$smarty->assign('achqsj',   'Click here to obtain the phone verification code');
		$smarty->assign('ghmmyzcyh',   'There is no registered user for this number');
		$smarty->assign('qsryhm',   'enter one user name');
		$smarty->assign('qsryxyy',   'Please enter a valid email address');
		$smarty->assign('zcc',   'register');
		$smarty->assign('fjdp',   'Nearby stores');
		$smarty->assign('tybjx',   'Submit');
		$smarty->assign('wdxx',   'Online store information');
		$smarty->assign('tgdh',   'by telephone');
		$smarty->assign('sjll',   'time');
		$smarty->assign('tgdzyj',   'By email');
		$smarty->assign('shy',   'home page');
		$smarty->assign('hdlb',   'Activity List');
		$smarty->assign('mmmm',   'buy');
		$smarty->assign('tkss',   'Same model');
		$smarty->assign('jjdj',   'Pieces, unit price');
		$smarty->assign('ljgg',   'Buy Now');
		$smarty->assign('hx',   'Mixed selection');
		$smarty->assign('dddl',   'Section');
		$smarty->assign('mjs',   'Each piece');
		$smarty->assign('bzzz',   'Remarks');
		$smarty->assign('ewmm',   'QR code');
		$smarty->assign('ljfk',   'Immediate payment');
		$smarty->assign('mfzc',   'Free registration');
		$smarty->assign('tcdl',   'Log out of login');
		
		
		$smarty->assign('qgg',   'Go for a stroll');
		$smarty->assign('ljjs',   'Immediate settlement');
		$smarty->assign('xpsjmr',   'New Product Launch | Daily Selection of Global Good Items');
		$smarty->assign('ryzhqad',   'If you have an account, please log in');
		$smarty->assign('kfrxs',   'Customer service hotline');
		$smarty->assign('wdgwc',   'My Shopping Cart');
		$smarty->assign('hj',   'total');
		$smarty->assign('zjewh',   'Total amount (excluding shipping costs)');
		$smarty->assign('zhpx',   'Comprehensive sorting');
		$smarty->assign('agxsjpx',   'Sort by update time');
		$smarty->assign('sscplby',   'Search Product List Page');
		$smarty->assign('qsrshr',   'Please enter the recipient\'s name');
		$smarty->assign('qsrsj',   'Please enter your phone number');
		$smarty->assign('qsryzbm',   'Please enter a postal code');
		$smarty->assign('qsrdzyj',   'Please enter an email');
		$smarty->assign('msdz',   'Store address');
		$smarty->assign('qsrxxdz',   'e.g. Flat A, 10/F, ABC Building, Main St.');
		$smarty->assign('qsrzh',   'Please enter an account');
		$smarty->assign('amzd',   'Macau Station');
		$smarty->assign('ndzd',   'Mainland sites');
		$smarty->assign('zp',   'Gifts');
		$smarty->assign('xyb',   'Next step');
		$smarty->assign('kxxx',   'optional information');
		$smarty->assign('yhj',   'coupon');
		$smarty->assign('qdd',   'confirm');
		$smarty->assign('bsyjjj',   'Do not use cash vouchers');
		$smarty->assign('qsrxjj',   'Please enter the cash coupon serial number');
		$smarty->assign('qfsyye',   'Please enter the usage balance');
		$smarty->assign('qrrsyje',   'Please enter the usage bonus');
		$smarty->assign('qsrndfy',   'Please enter your postscript');
		$smarty->assign('cxtxdz',   'Re fill in the address');
		$smarty->assign('mrdz',   'Default Address');
		$smarty->assign('xzdz',   'Add Address');
		$smarty->assign('ndddh',   'Your order number');
		$smarty->assign('psfsw',   'The delivery method is');
		$smarty->assign('zffsw',   'Payment method is');
		$smarty->assign('yjzhmm',   'Email password retrieval');
		$smarty->assign('zclx',   'Registration Type');
		$smarty->assign('ystl',   'Privacy Clause');
		$smarty->assign('cwdl',   'Becoming an agent');
		$smarty->assign('xgzl',   'Modify information');
		$smarty->assign('lyyy',   'Leave a message');
		$smarty->assign('tss',   'complain');
		$smarty->assign('xww',   'inquiry');
		$smarty->assign('shh',   'After sales');
		$smarty->assign('qg',   'want to buy');
		$smarty->assign('mtp',   'No pictures');
		$smarty->assign('nkyscyx',   'You can upload files in the following format');
		$smarty->assign('qqrlynr',   'Please enter the message content');
		$smarty->assign('qsrxzwj',   'Please enter a selection file');
		$smarty->assign('ymm',   'Original password');
		$smarty->assign('xmm',   'New password');
		$smarty->assign('bzjzw',   'Landmark building');
		$smarty->assign('xzyc',   'Select/Hide');
		$smarty->assign('wdxjjs',   'My cash coupon');
		$smarty->assign('xdshj',   'Order time');
		$smarty->assign('fkje',   'Payment amount');
		$smarty->assign('fkxx',   'Payment information');
		$smarty->assign('ddze',   'Total order amount');
		$smarty->assign('xjj',   'Cash coupon');
		$smarty->assign('yfje',   'Accounts receivable amount');
		$smarty->assign('qrsh',   'Apply within 3 days after confirming receipt');
		$smarty->assign('yys',   'reason');
		$smarty->assign('hy',   'response');
		$smarty->assign('sqhh',   'Apply for exchange');
		$smarty->assign('jje',   'refuse');
		$smarty->assign('tyhh',   'Agree to exchange goods');
		$smarty->assign('ycsx',   'New order generated');
		$smarty->assign('xx',   'attribute');
		$smarty->assign('ktxje',   'Withdrawable amount');
		$smarty->assign('sqthh',   'Apply for a return or exchange');
		$smarty->assign('kyzj',   'Available funds');
		$smarty->assign('zhye',   'Account balance');
		$smarty->assign('mx',   'detail');
		$smarty->assign('css_type',   'style-En4.css');
		$smarty->assign('scssss','delete');
		$smarty->assign('rmcp',   'Top Sellers');
		$smarty->assign('ckgdlss',   'See more');
		$smarty->assign('zjjjjj',   'TOTAL PRICE');
		$smarty->assign('jggggg',   'Price');
		$smarty->assign('sccc',   'collect');
		$smarty->assign('ysccc',   'Collected');
		$smarty->assign('zhpxxf',   'Freight');
		$smarty->assign('mxmyf',   'Free shipping');
		$smarty->assign('ussww',   'Sold out');
		$smarty->assign('tjqtsp',   'Recommend other products');
		$smarty->assign('wdgwctj',   'No items have been added to the shopping cart yet');
		$smarty->assign('idyhhd',   'SALES');
		if(isset($GLOBALS['_CFG']['yh_name_en']))
		$smarty->assign('yh_name',  $GLOBALS['_CFG']['yh_name_en']); 
		$smarty->assign('xzdqhyy',   'Register/Login');
		$smarty->assign('qdgcc',   'Confirm shopping cart');
		$smarty->assign('jzgd',   'Load more');
		$smarty->assign('tjjj',   'Specials');
		$smarty->assign('hydjj',   'Membership level');
		$smarty->assign('dczhh',   'Log out of account');
		$smarty->assign('yhxxx',   'user information');
		$smarty->assign('ddjlll',   'Order record');
		$smarty->assign('syfwww',   'After sales service');
		$smarty->assign('xmzw',   'name');
		$smarty->assign('tzphh',   'Notification preferences');
		$smarty->assign('zhsddd',   'Account settings');
		$smarty->assign('jxtzz',   'SMS notification');
		$smarty->assign('zcbg',   'Storage changes');
		$smarty->assign('jszytx',   'Receive important reminders');
		$smarty->assign('zwspxx',   'No product information available at the moment');
		$smarty->assign('mygddsp',   'No more products loaded');
		$smarty->assign('wdyhj',   'My Coupons');
		$smarty->assign('zxddje',   'Minimum order amount');
		$smarty->assign('yxqqq',   'period of validity');
		$smarty->assign('zttt',   'State');
		$smarty->assign('wyys',   'Unused');
		$smarty->assign('ywyys',   'used');
		$smarty->assign('czsjj',   'Operation time');
		$smarty->assign('ddhhh',   'Order number');
		$smarty->assign('lxxx',   'Type');
		$smarty->assign('jee',   'Amount');
		$smarty->assign('hybz',   'Member Remarks');
		$smarty->assign('glybz',   'Administrator\'s remarks');
		$smarty->assign('sqtkdsp',   'Goods applying for refund');
		$smarty->assign('hhhd',   'Exchange goods');
		$smarty->assign('qtsp',   'other goods');
		$smarty->assign('thsmm',   'Return and exchange instructions');
		$smarty->assign('qxzthyy',   'Please select the reason for return or exchange');
		$smarty->assign('thyy',   'Reason for return and exchange');
		$smarty->assign('sqthh',   'Apply for return or exchange of goods');
		$smarty->assign('txyhmh',   'Fill in username or email');
		$smarty->assign('zddl',   'Automatic login');
		$smarty->assign('zcyjjm',   'Register email to retrieve password');
		$smarty->assign('wtzhmm',   'Problem: Retrieve Password');
		$smarty->assign('bjle',   'edit');
		$smarty->assign('dmme',   'Dot code');
		$smarty->assign('xscx',   'FLASH SALES');
		$smarty->assign('xsyhzq',   'Limited Time Offer');
		$smarty->assign('tgjsyh',   'BUY MORE , SAVE MORE');
		$smarty->assign('jssjds',   'Countdown of End Time');
		$smarty->assign('mddsdd',   'BUY MORE , SAVE MORE');
		$smarty->assign('main_type',   'main_en.css');
		$smarty->assign('t',   'day');
		$smarty->assign('ztts',   'Theme');
		$smarty->assign('nr',   'Content');
		$smarty->assign('lylx',   'Message type');
		$smarty->assign('lyzt',   'Message topic');
		$smarty->assign('lynr',   'Message Content');
		$smarty->assign('jxx',   'Just need');
		$smarty->assign('ls',   'Establish a province');
		$smarty->assign('zhsl',   'Number of combinations');
		$smarty->assign('gzhyj',   'The original price of this set of boxes');
		$smarty->assign('wyly',   'I want to leave a message');
		$smarty->assign('bootstrap_type',   'bootstrap_en.css');
		$smarty->assign('zhj',   'Combination price');
		$smarty->assign('tgzx',   'Promotions');
		$smarty->assign('cplb',   'Product Categories');
		$smarty->assign('xsph',   'Best Sellers');
		$smarty->assign('vipzxj',   'VIP Exclusive Price');
		$smarty->assign('srxm',   'Enter full name');
		$smarty->assign('xgq',   'Hong Kong Region');
		$smarty->assign('amq',   'Macau Region');
		$smarty->assign('zgdl',   'Chinese Mainland');
		$smarty->assign('adly',   'Australian Area Code');
		$smarty->assign('srsj',   'Phone number');
		$smarty->assign('sryzpm',   'Enter postal code');
		$smarty->assign('twss',   'Taiwan');
		$smarty->assign('sdxmm',   'Set a new password');
		$smarty->assign('yjjjjs',   'registration Email');
		$smarty->assign('tjcg',   'Submitted comment successfully');	
		$smarty->assign('fscsmm',   'Send password reset connection');
		$smarty->assign('dbnty',   "Pressing send means you agree");
		$smarty->assign('yszc',   'Privacy Policy');
		$smarty->assign('qsrxmm',   'new password');
		$smarty->assign('zcqrxmm',   'new password again');
		$smarty->assign('qzcsr',   'new password again');
		$smarty->assign('qxzyzs',   'Please choose a set of security passwords that you are familiar with');
		$smarty->assign('sjbytqh',   'Mobile phone, no need to fill in the area code');
		$smarty->assign('fxnzbdgw',   'Thank you for shopping at our store! Your order has been successfully submitted');
		$smarty->assign('qtxnxwsh',   'Please fill in the address where you wish to receive the goods, and we will select the nearest delivery site for you based on your address.');
		$smarty->assign('gdqlusf',   'There is no SF Express collection point in this region. If you select the current option, the default delivery address will be filled in');
		$smarty->assign('brtxds',   'The address I have filled in is already a commercial address. Note: If the shipping address is not a commercial address, please choose the appropriate site from the following');
		$smarty->assign('kjddzqd',   'The free storage period is 6 days from the day the package arrives at the pickup point or successfully contacts the customer. If the package cannot be picked up or successfully delivered within the free storage period due to customer reasons, a storage surcharge will be charged starting from the 7th day, and the same day the package is picked up/delivered, a fee will be charged');
		$smarty->assign('ljdyqx',   'By clicking "Submit", you agree to the [Membership Benefits Statement] and the [Privacy Policy & Terms of Use].');
	}else//中文版本
	{
		if(isset($GLOBALS['_CFG']['yh_name']))
		$smarty->assign('yh_name',  $GLOBALS['_CFG']['yh_name']); 
		$smarty->assign('css_type',   'style_Cn2.css');
		$smarty->assign('bootstrap_type',   'bootstrap.css');
		$smarty->assign('main_type',   'main.css'); 
		$smarty->assign('lang_list_name_tw','中文');
		$smarty->assign('points_name',   $GLOBALS['_CFG']['integral_name']);
		$smarty->assign('jsyh_title',   $GLOBALS['_CFG']['jsyh_title']);
		$smarty->assign('cx_title',   $GLOBALS['_CFG']['cx_title']);
		$smarty->assign('zwtjnr',   '暫未添加內容！！！');
		$smarty->assign('ddddddddddd',   '的');
		$smarty->assign('nr',   '內容');
		$smarty->assign('qzcsr',   '請再輸入一次密碼');
		$smarty->assign('qxzyzs',   '請選擇一組您熟悉的安全密碼');
		$smarty->assign('zcqrxmm',   '再次確認新密碼');
		$smarty->assign('sdxmm',   '設定新密碼');
		$smarty->assign('qsrxmm',   '請輸入新密碼');
		$smarty->assign('yszc',   '私隱政策');
		$smarty->assign('dbnty',   '按下「發送」即代表您同意');
		$smarty->assign('fscsmm',   '發送重設密碼連結');
		$smarty->assign('yjjjjs',   '請輸入您註冊時的 Email');
		$smarty->assign('sryzpm',   '輸入郵政編碼');
		$smarty->assign('xgq',   '香港區');
		$smarty->assign('amq',   '澳門區');
		$smarty->assign('twss',   '臺灣');
		$smarty->assign('zgdl',   '中國大陸');
		$smarty->assign('adly',   '澳洲');
		$smarty->assign('srxm',   '輸入姓名');
		$smarty->assign('srsj',   '輸入手機');
		$smarty->assign('vipzxj',   'VIP尊享價');
		$smarty->assign('tjcg',   '提交評論成功');		
		$smarty->assign('tgzx',   '推廣中心');
		$smarty->assign('cplb',   '產品類別');
		$smarty->assign('xsph',   '銷售排行');
		$smarty->assign('zhj',   '組合價');
		$smarty->assign('ls',   '立省');
		$smarty->assign('zhsl',   '組合數量');
		$smarty->assign('jxx',   '僅需');
		$smarty->assign('gzhyj',   '該組盒原價');
		$smarty->assign('wyly',   '我要留言');
		$smarty->assign('lylx',   '留言類型');
		$smarty->assign('lyzt',   '留言主題');
		$smarty->assign('lynr',   '留言內容');
		$smarty->assign('bjle',   '編輯');
		$smarty->assign('ztts',   '主題');
		$smarty->assign('jssjds',   '结束时间倒數');
		$smarty->assign('mddsdd',   '買得多省更多');
		$smarty->assign('xsyhzq',   '限時優惠專區');
		$smarty->assign('t',   '天');
		$smarty->assign('tgjsyh',   '團購件數優惠');
		$smarty->assign('xscx',   '限時促銷');
		$smarty->assign('dmme',   '點碼');
		$smarty->assign('qdgcc',   '確定購物車');
		$smarty->assign('zddl',   '自動登錄');
		$smarty->assign('wtzhmm',   '問題找回密碼');
		$smarty->assign('txyhmh',   '填寫用戶名或郵箱');
		$smarty->assign('thsmm',   '退換說明');
		$smarty->assign('qxzthyy',   '請選擇退換原因');
		$smarty->assign('qtsp',   '其它商品');
		$smarty->assign('zcyjjm',   '註冊郵件找回密碼');
		$smarty->assign('hhhd',   '換貨');
		$smarty->assign('thyy',   '退換原因');
		$smarty->assign('sqtkdsp',   '申请退款的商品');
		$smarty->assign('glybz',   '管理員備註');
		$smarty->assign('sqthh',   '申請退換貨');
		$smarty->assign('wyys',   '未用');
		$smarty->assign('hybz',   '會員備註');
		$smarty->assign('jee',   '金額');
		$smarty->assign('lxxx',   '類型');
		$smarty->assign('czsjj',   '操作時間');
		$smarty->assign('ywyys',   '已用');
		$smarty->assign('yxqqq',   '有效期');
		$smarty->assign('ddhhh',   '訂單號');
		$smarty->assign('zttt',   '狀態');
		$smarty->assign('wdyhj',   '我的優惠券');
		$smarty->assign('rmcp',   '熱賣產品');
		$smarty->assign('xmzw',   '姓名');
		$smarty->assign('zxddje',   '最小訂單金額');
		$smarty->assign('zcbg',   '儲存變更');
		$smarty->assign('jszytx',   '接收重要提醒');
		$smarty->assign('jxtzz',   '簡訊通知');
		$smarty->assign('tzphh',   '通知偏好');
		$smarty->assign('jzgd',   '加載更多');
		$smarty->assign('zhsddd',   '帳戶設定');
		$smarty->assign('syfwww',   '售後服務');
		$smarty->assign('dczhh',   '登出帳戶');
		$smarty->assign('yhxxx',   '用户信息');
		$smarty->assign('ddjlll',   '訂單記錄');
		$smarty->assign('hydjj',   '會員等級');
		$smarty->assign('zwspxx',   '暫無商品信息');
		$smarty->assign('tjjj',   '特價');
		$smarty->assign('mygddsp',   '没有更多的商品加载');
		$smarty->assign('xzdqhyy',   '選擇地區和语言');
		$smarty->assign('yys',   '原因');
		$smarty->assign('mx',   '明細');
		$smarty->assign('mxmyf',   '免運費');
		$smarty->assign('scssss','刪除');
		$smarty->assign('sjbytqh',   '手機，不用填區號');
		$smarty->assign('zhye',   '賬戶餘額');
		$smarty->assign('kyzj',   '可用資金');
		$smarty->assign('ktxje',   '可提現金額');
		$smarty->assign('sqthh',   '申请退換貨');
		$smarty->assign('ycsx',   '已生成新訂單');
		$smarty->assign('tyhh',   '同意換貨');
		$smarty->assign('jje',   '拒絕');
		$smarty->assign('xx',   '屬性');
		$smarty->assign('sqhh',   '申請換貨');
		$smarty->assign('hy',   '回應');
		$smarty->assign('ddze',   '訂單總額');
		$smarty->assign('qrsh',   '確認收貨後3天內申請');
		$smarty->assign('xjj',   '現金券');
		$smarty->assign('yfje',   '應款金額');
		$smarty->assign('fkxx',   '付款信息');
		$smarty->assign('xdshj',   '下單時間');
		$smarty->assign('fkje',   '付款金額');
		$smarty->assign('mmmm',   '買');
		$smarty->assign('wdxjjs',   '我的現金券');
		$smarty->assign('xzyc',   '選擇/隐藏');
		$smarty->assign('bzjzw',   '標誌建築物');
		$smarty->assign('ymm',   '原密碼');
		$smarty->assign('xmm',   '新密碼');
		$smarty->assign('qsrxzwj',   '請輸入選擇文件');
		$smarty->assign('nkyscyx',   '您可以上傳以下格式的文件');
		$smarty->assign('qqrlynr',   '請輸入留言內容');
		$smarty->assign('mtp',   '没圖片');
		$smarty->assign('lyyy',   '留言');
		$smarty->assign('tss',   '投訴');
		$smarty->assign('xww',   '詢問');
		$smarty->assign('shh',   '售後');
		$smarty->assign('qg',   '求購');
		$smarty->assign('xgzl',   '修改資料');
		$smarty->assign('cwdl',   '成為代理');
		$smarty->assign('ystl',   '隱私條款');
		$smarty->assign('zclx',   '註冊類型');
		$smarty->assign('yjzhmm',   '郵件找回密碼');
		$smarty->assign('zffsw',   '支付方式為');
		$smarty->assign('psfsw',   '配送方式為');
		$smarty->assign('ndddh',   '您的訂單號');
		$smarty->assign('fxnzbdgw',   '感謝您在本店購物！您的訂單已提交成功');
		$smarty->assign('mrdz',   '默認地址');
		$smarty->assign('xzdz',   '新增地址');
		$smarty->assign('cxtxdz',   '重新填寫地址');
		$smarty->assign('qsrndfy',   '請輸入您的附言');
		$smarty->assign('qrrsyje',   '請輸入使用獎金');
		$smarty->assign('qfsyye',   '請輸入使用餘額');
		$smarty->assign('bsyjjj',   '不使用現金券');
		$smarty->assign('qsrxjj',   '請輸入現金券序列號');
		$smarty->assign('qdd',   '確定');
		$smarty->assign('yhj',   '優惠券');
		$smarty->assign('xyb',   '下一步');
		$smarty->assign('kxxx',   '可選信息');
		$smarty->assign('zp',   '贈品');
		$smarty->assign('amzd',   '澳門站點');
		$smarty->assign('ndzd',   '內地站點');
		$smarty->assign('qsrzh',   '請輸入賬號');
		$smarty->assign('qsrxxdz',   '請輸入詳細地址');
		$smarty->assign('msdz',   '門市地址');
		$smarty->assign('qsrdzyj',   '請輸入電子郵件');
		$smarty->assign('qsryzbm',   '請輸入郵政編碼');
		$smarty->assign('qsrsj',   '請輸入手機');
		$smarty->assign('qsrshr',   '請輸入收貨人姓名');
		$smarty->assign('hj',   '合計');
		$smarty->assign('sscplby',   '搜索產品列表頁');
		$smarty->assign('zhpx',   '綜合排序');
		$smarty->assign('agxsjpx',   '按更新時間排序');
		$smarty->assign('zhpxxf',   '運費');
		$smarty->assign('zjewh',   '總金額(未含運費)');
		$smarty->assign('wdgwc',   '我的購物車');
		$smarty->assign('wdgwctj',   '購物車還沒有添加商品');
		$smarty->assign('kfrxs',   '客服熱線');
		$smarty->assign('xpsjmr',   '新品上架 | 每日甄選 全球好物');
		$smarty->assign('qgg',   '去逛逛');
		$smarty->assign('ljjs',   '立即結算');
		$smarty->assign('tcdl',   '退出登錄');
		$smarty->assign('ryzhqad',   '如有賬號，請登錄');
		$smarty->assign('ljfk',   '立即付款');
		$smarty->assign('mfzc',   '免費註冊');
		$smarty->assign('ewmm',   '二維碼');
		$smarty->assign('bzzz',   '備註');
		$smarty->assign('mjs',   '每件');
		$smarty->assign('hx',   '混選');
		$smarty->assign('dddl',   '第');
		$smarty->assign('jjdj',   '件，單價');
		$smarty->assign('ljgg',   '立即搶購');
		$smarty->assign('tkss',   '同款');
		$smarty->assign('sjll',   '時間');
		$smarty->assign('hdlb',   '活動列表');
		$smarty->assign('shy',   '首页');
		$smarty->assign('tgdzyj',   '通過電子郵件');
		$smarty->assign('tjse',   '提交');
		$smarty->assign('tgdh',   '通過電話');
		$smarty->assign('wdxx',   '網店信息');
		$smarty->assign('ljdyqx',   '按下「提交」即代表閣下同意《會員權益聲明》及《私隱權政策與網站使用條款');
		$smarty->assign('fjdp',   '附近店鋪');
		$smarty->assign('tybjx',   '提交');
		$smarty->assign('zcc',   '註冊');
		$smarty->assign('qsryhm',   '請輸入用戶名');
		$smarty->assign('qsryxyy',   '請輸入有效郵箱');
		$smarty->assign('ghmmyzcyh',   '該號碼沒有註冊用戶');
		$smarty->assign('achqsj',   '按此獲取手機驗證碼');
		$smarty->assign('qsrdhxx',   '請輸入電話信息');
		$smarty->assign('sjgjh',   '手機國家號');
		$smarty->assign('dhdxzhmm',   '電話短信找回密碼');
		$smarty->assign('jzw',   '記住我');
		$smarty->assign('wjlmm',   '忘記了密碼');
		$smarty->assign('dlssss',   '登錄');
		$smarty->assign('yhmdy',   '用戶名/電郵/電話號碼');
		$smarty->assign('qsryxdyhxx',   '請輸入有效的用戶信息');
		$smarty->assign('qsrgs',   '請輸入6位數且包含字母的密碼');
		$smarty->assign('wdscj',   '我的收藏');
		$smarty->assign('wxmm',   '無效密碼');
		$smarty->assign('wdxjj',   '我的現金劵');
		$smarty->assign('xjjsh',   '現金劵序號');
		$smarty->assign('xjjmc',   '現金劵名稱');
		$smarty->assign('xjjzt',   '現金劵狀態');
		$smarty->assign('xjjje',   '現金劵金額');
		$smarty->assign('zgfjj',   '總共發獎金');
		$smarty->assign('zhjjhy',   '帳戶獎金還有');
		$smarty->assign('tkk',   '退款');
		$smarty->assign('wfjj',   '未發獎金');
		$smarty->assign('yecz',   '餘額充值');
		$smarty->assign('ndqd',   '您當前的可用總資金為');
		$smarty->assign('dlcz',   '代理充值');
		$smarty->assign('czlx',   '充值類型');
		$smarty->assign('jjtx',   '獎金提現');
		$smarty->assign('ckjjyf',   '錄查看獎金已發和未發數');
		$smarty->assign('czcwdl',   '充值成為代理');
		$smarty->assign('ddgk',   '訂單概況');
		$smarty->assign('ndjmjym',   '您的加盟金餘額');
		$smarty->assign('zjsyje',   '追加使用獎金餘額');
		$smarty->assign('syjmj',   '使用加盟金');
		$smarty->assign('ndjjye',   '您的獎金餘額');
		$smarty->assign('lybz',   '留言備註');
		$smarty->assign('zjsyjmj',   '追加使用加盟金餘額');
		$smarty->assign('spps',   '商品');
		$smarty->assign('djjj',   '單價');
		$smarty->assign('yhhs',   '優惠');
		$smarty->assign('xqqs',   '詳情');
		$smarty->assign('syjjs',   '使用獎金');
		$smarty->assign('kddh',   '快遞單號');
		$smarty->assign('wdzh',   '我的賬戶');
		$smarty->assign('fksjj',   '付款時間');
		$smarty->assign('syyew',   '使用');
		$smarty->assign('ngdxdd',   '那個店下的單');
		$smarty->assign('fwdd',   '服務訂單');
		$smarty->assign('ddjel',   '訂單金額');
		$smarty->assign('xxdgmjl',   '線下店購買記錄');
		$smarty->assign('dfkkk',   '待付款');
		$smarty->assign('dfkkkf',   '待發貨');
		$smarty->assign('dfkshf',   '待收貨');
		$smarty->assign('ndzh',   '你的賬戶');
		$smarty->assign('jjjss',   '獎金');
		$smarty->assign('sydddd',   '所有訂單');
		$smarty->assign('scnr',   '上傳內容');
		$smarty->assign('ddgll',   '訂單管理');
		$smarty->assign('mtppp',   '沒圖片');
		$smarty->assign('ckscwj',   '查看上傳文件');
		$smarty->assign('swmrdz',   '設為默認地址');
		$smarty->assign('qtxnxwsh',   '請填上你希望收貨的住址，之後會因應你的地址給你選擇最近的交收站點。');
		$smarty->assign('shdzgl',   '收貨地址管理');
		$smarty->assign('xtmrhb',   '系統默認貨幣');
		$smarty->assign('jmjjj',   '加盟金');
		$smarty->assign('zqdmhc',   '自取點模糊查找');
		$smarty->assign('hbbb',   '紅包');
		$smarty->assign('scdl',   '上次登錄');
		$smarty->assign('sjhmm',   '手機號碼');
		$smarty->assign('dlyxx',   '登錄郵箱');
		$smarty->assign('ndjcxx',   '妳的基礎信息');
		$smarty->assign('xgmm',   '修改密碼');
		$smarty->assign('qrxg',   '確認修改');
		$smarty->assign('tjrrr',   '推薦人');
		$smarty->assign('tyhmb',   '填用戶名，電話或者郵箱地址都可以綁定');
		$smarty->assign('csrq',   '出生日期');
		$smarty->assign('xbbb',   '性別');
		$smarty->assign('wbtxm',   '帶*為必填項');
		$smarty->assign('hyyyye',   '歡迎頁');
		$smarty->assign('sccc',   '收藏');
		$smarty->assign('ysccc',   '已收藏');
		$smarty->assign('scjjj',   '收藏夾');
		$smarty->assign('xtxx',   '系統信息');		
		$smarty->assign('zfsxf',   '支付手續費');
		$smarty->assign('syxjj',   '使用現金劵');
		$smarty->assign('jfscsp',   '積分商城商品需要消耗積分');
		$smarty->assign('yfkje',   '應付款金額');
		$smarty->assign('syjfff',   '使用積分');
		$smarty->assign('syye',   '使用餘額');
		$smarty->assign('syjjey',   '使用獎金餘額');
		$smarty->assign('sydljmj',   '使用代理加盟金');
		$smarty->assign('bzfy',   '包裝費用');
		$smarty->assign('hkfy',   '賀卡費用');
		$smarty->assign('psfy',   '配送費用');
		$smarty->assign('spzj',   '商品總價');
		$smarty->assign('zjjjjj',   '總價');
		$smarty->assign('fpse',   '發票稅額');
		$smarty->assign('ddmjzk',   '訂單滿減折扣');
		$smarty->assign('tg',   '團購');
		$smarty->assign('jjhd',   '減價活動');
		$smarty->assign('rxhd',   '熱銷組合');
		$smarty->assign('shouye',   '首頁');
		$smarty->assign('grzx',   '個人中心');
		$smarty->assign('yhxx',   '用戶信息');
		$smarty->assign('shdz',   '收貨地址');
		$smarty->assign('wdly',   '我的留言');
		$smarty->assign('zjgl',   '資金管理');
		$smarty->assign('xjjgl',   '現金券管理');
		$smarty->assign('tc',   '退出');
		$smarty->assign('dlzc',   '登錄 / 註冊');
		$smarty->assign('xzqy',   '選擇區域：');
		$smarty->assign('sstj',   '搜索');
		$smarty->assign('mdcx',   '門店查詢');
		$smarty->assign('zxkf',   '在線客服');
		$smarty->assign('gwc',   '購物車');
		$smarty->assign('ckgdlss',   '查看更多');
		$smarty->assign('gdlss',   '更多');
		$smarty->assign('zhssss',   '折後');
		$smarty->assign('rise',   '起');
		$smarty->assign('ussww',   '已售完');
		$smarty->assign('ljgm',   '立即購買');
		$smarty->assign('cjrmsp',   '春季熱賣商品');
		$smarty->assign('zxdh',   '最新到貨');
		$smarty->assign('lxwm',   '聯系我們');
		$smarty->assign('mdcx',   '門店查詢');
		$smarty->assign('dh',   '電話');
		$smarty->assign('cplby',   '產品列表頁');
		$smarty->assign('nyxz',   '您已選中');
		$smarty->assign('mr',   '默認');
		$smarty->assign('xlll',   '銷量');
		$smarty->assign('xplll',   '新品');
		$smarty->assign('rmjp',   '熱賣精選');
		$smarty->assign('djrm',   '當季熱銷');
		$smarty->assign('xptj',   '新品推薦');
		$smarty->assign('bspsyhd',   '本商品適用活動: ');
		$smarty->assign('mmm',   '滿');
		$smarty->assign('jlkyh',   '件，立刻優惠');
		$smarty->assign('jjjjjj',   '件');
		$smarty->assign('mysp',   '免運商品');
		$smarty->assign('yjjjj',   '原價');
		$smarty->assign('jyx',   '建議選');
		$smarty->assign('ccjy',   '尺寸建議');
		$smarty->assign('spbm',   '商品編號');
		$smarty->assign('sptm',   '商品條碼');
		$smarty->assign('kcyhd',   '可參與活動');
		$smarty->assign('kcqk',   '庫存情況');
		$smarty->assign('xzsl',   '選擇數量');
		$smarty->assign('jrgwc',   '加入購物車');
		$smarty->assign('zxkf',   '在線客服');
		$smarty->assign('kfrx',   '客服熱線');
		$smarty->assign('twxq',   '產品詳情圖');
		$smarty->assign('sxxq',   '產品屬性');
		$smarty->assign('cmxqt',   '尺碼詳情图');
		$smarty->assign('sppj',   '商品評價');
		$smarty->assign('xpyh',   '選配優惠');
		$smarty->assign('tjqtsp',   '推薦其他產品');
		$smarty->assign('yxz',   '已選擇');
		$smarty->assign('yhj',   '節省');
		$smarty->assign('bsp',   '本商品');
		$smarty->assign('ckxq',   '查看详情');
		$smarty->assign('ndpl',   '你的評價');
		$smarty->assign('yhm',   '用戶名');
		$smarty->assign('plnr',   '評論內容');
		$smarty->assign('yzm',   '驗證碼');
		$smarty->assign('tjpl',   '提交評論');
		$smarty->assign('zsmypl',   '暫時還沒有任何用戶評論');
		$smarty->assign('nmyh',   '匿名用戶');
		$smarty->assign('qsrssnr',   '請輸入搜索內容');
		$smarty->assign('gggggg',   '共');
		$smarty->assign('yyyyy',   '頁');
		$smarty->assign('tzzzz',   '跳轉');
		$smarty->assign('yccjrgwc',   '已成功加入購物車');
		$smarty->assign('tsnr',   '提示内容');
		$smarty->assign('jsssss',   '結算');
		$smarty->assign('jxgw',   '繼續購物');
		$smarty->assign('gwcsp',   '購物車商品');
		$smarty->assign('spmc',   '商品名稱');
		$smarty->assign('spsx',   '商品屬性');
		$smarty->assign('spjg',   '商品價格');
		$smarty->assign('jggggg',   '價格');
		$smarty->assign('spsl',   '商品數量');
		$smarty->assign('xjjjjj',   '小計');
		$smarty->assign('czzzz',   '操作');
		$smarty->assign('ccpcytg',   '此產品參與團購商品優惠價');
		$smarty->assign('sll',   '數量');
		$smarty->assign('sccccc',   '刪除');
		$smarty->assign('ccpxyzs',   '此產品享有專屬活動優惠價');
		$smarty->assign('ccpxyzsdd',   '此產品享有專屬訂單滿減折扣優惠價');
		$smarty->assign('ccpxyddmj',   '此產品享有專屬訂單滿減優惠價');
		$smarty->assign('jspcy',   '件商品參與優惠活動');
		$smarty->assign('idyhhd',   '優惠活動');
		$smarty->assign('zggggg',   '總共');
		$smarty->assign('jspzg',   '件商品 總金額(未含運費)');
		$smarty->assign('ljjz',   '立即結賬');
		$smarty->assign('gxgwc',   '更新購物車');
		$smarty->assign('xgshdz',   '修改收貨地址');
		$smarty->assign('xzshdz',   '新增收貨地址');
		$smarty->assign('shrxm',   '收貨人姓名');
		$smarty->assign('sjjl',   '手機');
		$smarty->assign('rgpsd',   '如要配送到其他國家請直接填上當地區號加電話號碼');
		$smarty->assign('yzbm',   '郵政編碼');
		$smarty->assign('dzyjdz',   '電子郵件地址');
		$smarty->assign('ddxxjg',   '訂單信息及跟進情況會直接發送到妳所填寫的電子郵件');
		$smarty->assign('psqy',   '配送區域');
		$smarty->assign('shdzxz',   '收貨地址選擇');
		$smarty->assign('zjdz',   '自己地址');
		$smarty->assign('sfz',   '順豐站');
		$smarty->assign('zngfwzx',   '智能櫃、服務中心、OK、7-11、Shell油站、紅茶館、個體商店');
		$smarty->assign('ddzq',   '到店自取');
		$smarty->assign('xxdz',   '詳細地址');
		$smarty->assign('srzdmcz',   '輸入站點碼查找');
		$smarty->assign('czsss',   '查找');
		$smarty->assign('sfzqd',   '順豐自取點');
		$smarty->assign('qhdp',   '取貨店鋪');
		$smarty->assign('ltamzd',   '樂淘澳門站點');
		$smarty->assign('ltndzd',   '樂淘內地站點');
		$smarty->assign('zhhhh',   '賬號');
		$smarty->assign('qtxndzd',   '請填寫你的站點');
		$smarty->assign('qtxgndsd',   '請填寫國內代收件地址');
		$smarty->assign('bsbjx',   '保持並繼續');
		$smarty->assign('shxx',   '收貨信息');
		$smarty->assign('yxzdz',   '已選擇譔地址');
		$smarty->assign('xzdzs',   '選擇譔地址');
		$smarty->assign('xgggl',   '修改');
		$smarty->assign('tjdz',   '添加地址');
		$smarty->assign('spqd',   '商品清單');
		$smarty->assign('ndddmz',   '你的訂單满足');
		$smarty->assign('nhyyy',   '您還有');
		$smarty->assign('jzpwx',   '件贈品未選擇加入購物車');
		$smarty->assign('zffs',   '支付方式');
		$smarty->assign('xzsss',   '選擇');
		$smarty->assign('mccccc',   '名稱');
		$smarty->assign('ddms',   '訂購描述');
		$smarty->assign('sxffff',   '手續費');
		$smarty->assign('psfss',   '配送方式');
		$smarty->assign('fyyyy',   '費用');
		$smarty->assign('mfed',   '免費額度');
		$smarty->assign('bjfy',   '保價費用');
		$smarty->assign('qhddd',   '取貨地點');
		$smarty->assign('cxxzzqd',   '重新選擇自取點');
		$smarty->assign('zqdsss',   '自取點');
		$smarty->assign('qtxx',   '其他信息');
		$smarty->assign('pssfbj',   '配送是否需要保價');
		$smarty->assign('ddfyy',   '訂單附言');
		$smarty->assign('srxjjslh',   '輸入現金券序列號');
		$smarty->assign('qxzzzz',   '請選擇');
		$smarty->assign('zzxjj',   '驗證現金卷');
		$smarty->assign('zzxjs',   '現金卷');
		$smarty->assign('tjdd',   '提交訂單');
		$smarty->assign('gddwchn',   '該訂單完成後，您將獲得');
		$smarty->assign('yjjz',   '以及價值');
		$smarty->assign('gdqlusf',   '該地區沒有順豐代收款自取點，選擇當前選項則默認填寫地址收貨');
		$smarty->assign('brtxds',   '本人所填寫之地址已是商業地址。註：如果收貨地址不是商業地址請從以下選擇適當站點');
		$smarty->assign('kjddzqd',   '快件到達自取點或成功聯絡客戶的當天起計 6 天內為免費保管期，若因客戶原 因未能於免費保管期內自取或成功派送，第 7 天開始收取貨物保管附加費，取 件/派件當天均須收費');
	}
	
	$smarty->assign('lang_s',   $_SESSION['lang_s']);//语言判断
	$activity_show_all = get_activity_show1('',$_SESSION['lang_s']);
	$first_activity_url = '';

	// 检查活动数组是否非空，且第一个元素存在url属性
	if (!empty($activity_show_all) && is_array($activity_show_all)) {
		// 获取数组第一个元素（兼容索引数组/关联数组）
		$first_activity = reset($activity_show_all);
		// 检查第一个元素是否有url属性，且不为空
		if (!empty($first_activity['url'])) {
			$first_activity_url = $first_activity['url'];
		}
	}
	$smarty->assign('first_activity_url', $first_activity_url);
	$smarty->assign('activity_show_all',$activity_show_all);//買几送優惠
	
    $art_cat = article_categories_tree_show(16);
    $smarty->assign('article_categorielist',   $art_cat); //文章分类树
    $smarty->assign('username',      !empty($_SESSION['user_name']) ? $_SESSION['user_name'] : '');
    //$smarty->assign('category_list', cat_list(0, 0, true,  2, false));
    //$smarty->assign('catalog_list',  cat_list(0, 0, false, 1, false));
    $smarty->assign('navigator_list',        get_navigator_cached($ctype, $catlist, $_SESSION['lang_s']));  //自定义导航栏
    //var_dump($_REQUEST['id']);
     //var_dump(check_child_nav_equal_zero(1));exit();
    //自定义导航栏,显示展开，限定3级
    $navigator_active = array();
    $nav_show = '';
    if ('category' == substr(PHP_SELF,8,8))
    {
        if ($_REQUEST['id'])
        {
            $nav_id = $_REQUEST['id'];
            $i = 2;
            
            while($i > 0){
               $res = check_child_nav_equal_zero($nav_id);
               
                if($res !== true)
                {
                    $navigator_active[$i] = $res;
                    $nav_id = $res;
                    $i--;
                }
               else{
                  break;
               }
            }
        }
        if(count($navigator_active) == 2)
        {
            $navigator_active['bottom'] = $_REQUEST['id'];
            $navigator_active['top'] = $navigator_active[1];
            $navigator_active['central'] = $navigator_active[2];
        }
        elseif(count($navigator_active) == 1)
        {
            $navigator_active['central'] = $_REQUEST['id'];
            $navigator_active['top'] = $navigator_active[2];
        }

        $nav_show =1;
    }
    if ('catalog' == substr(PHP_SELF,8,7))
    {
        if ($_REQUEST['id'])
        {
            $navigator_active['top'] = $_REQUEST['id'];
            $nav_show =1;
        }
    }
    /*尺碼，罩杯*/
    
    $sql = "select attr_values,attr_id from ".$GLOBALS['ecs']->table('attribute')." where attr_id in(5,6) ";
   
    $cmzblist = $GLOBALS['db']->getAll($sql);
    
    foreach ($cmzblist as $key=>$value)
    {
    	if($value['attr_id']==5)
    	{
    		
    		$chima =  explode("\n", $value['attr_values']);
    		if(isset($_SESSION["chima"]))
    		{
    			
    			 foreach ($chima as $key=>$value)
    			 {
    			 	
    			 	if(trim($value)==trim($_SESSION["chima"]))
    			 	{
    			 		
    			 		$smarty->assign('chimat',  $key);
    			 	}
    			 	$smarty->assign('chima',  $chima);
    			 }
    		}else 
    		{
    			$smarty->assign('chima',  $chima);
    		}
    		
    	}
    	
    	if(isset($value['attr_id'])&&trim($value['attr_id'])==6)
    	{
    		$zhaobei = explode("\n", $value['attr_values']);
    		if(isset($_SESSION["zhaobei"]))
    		{
    			foreach ($zhaobei as $key=>$value)
    			{
    			if(trim($value)==trim($_SESSION["zhaobei"]))
    			{
    				$smarty->assign('zhaobeit',  $key);
    				
    			}
    			}
    			$smarty->assign('zhaobei',  $zhaobei);
    		}else
    		{
    			$smarty->assign('zhaobei',  $zhaobei);
    		}
    		
    	}
    }
    $sql = 'SELECT * FROM ' . $GLOBALS['ecs']->table("ad") . " WHERE position_id = 6 and enabled=1 and ".gmtime()." >= start_time and ".gmtime()." <= end_time and rate_areaid like '%".$_SESSION['area_rate_id']."%' order by sort_order asc  ";

    $ad_wbdbxt = $GLOBALS['db']->getAll($sql);
    foreach($ad_wbdbxt as $k=>$v){
        $ad_wbdbxt[$k]['ad_link'] = "affiche.php?ad_id=".$v['ad_id']."&amp;uri=" .urlencode($v["ad_link"]);
        $ad_wbdbxt[$k]['ad_code'] = '/data' . "/afficheimg/".$v['ad_code'];
    }
    $smarty->assign('ad_wbdbxt', $ad_wbdbxt);  //首頁尾部小图1
    /*尺碼，罩杯*/
    $smarty->assign('nav_show',  $nav_show);
    $smarty->assign('navigator_active',  $navigator_active); 

   // $smarty->assign('articles_footer',  get_cat_articles(2));       // 新手必看文章列
    //$smarty->assign('cat_online',  get_categories_tree_sale());       // 门店必买
    
    $smarty->assign('all_cat',  get_categories_tree());       // 全部分类
    
	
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
    if(empty($volume)|| $volume  > 0)
    {
    	$volume_pan = 1;
    }
    
    $smarty->assign('group_pan',        $group_pan);//团购判断存在
    $smarty->assign('package_pan',        $package_pan);  //熱銷組合判断存在
    $smarty->assign('promote_pan',        $promote_pan);  //限時速銷判断存在
    $smarty->assign('volume_pan',        $volume_pan);  //限時速銷判断存在
    //导航栏广告
	
	$sql = 'SELECT value FROM ' . $GLOBALS['ecs']->table("shop_config") . " WHERE id = 6691  ";

    $yhhdxs = $GLOBALS['db']->getOne($sql);
	
	$smarty->assign('yhhdxs',        $yhhdxs);
    $sql = 'SELECT * FROM ' . $GLOBALS['ecs']->table("ad") . " WHERE position_id = 7 and enabled=1 and ".gmtime()." >= start_time and ".gmtime()." <= end_time and rate_areaid like '%".$_SESSION['area_rate_id']."%' order by end_time desc  ";

    $nav_ad = $GLOBALS['db']->getRow($sql);
    if($nav_ad)
    {
        $nav_ad['ad_code'] = DATA_DIR . "/afficheimg/".$nav_ad['ad_code'];
    }
    $smarty->assign('nav_ad',  $nav_ad);       // 导航栏广告


    if (!empty($GLOBALS['_CFG']['search_keywords']))
    {
        $searchkeywords = explode(',', trim($GLOBALS['_CFG']['search_keywords']));
    }
    else
    {
        $searchkeywords = array();
    }
    
    
    if (!empty($GLOBALS['_CFG']['search_keywords_en']))
    {
    	$searchkeywordsen = explode(',', trim($GLOBALS['_CFG']['search_keywords_en']));
    }
    else
    {
    	$searchkeywordsen = array();
    }
     
	 $smarty->assign('yh_name_show',  $GLOBALS['_CFG']['yh_name_show']); 
	
    if (!empty($GLOBALS['_CFG']['search_keywords_t']))
    {
    	$searchkeywordstw = explode(',', trim($GLOBALS['_CFG']['search_keywords_t']));
    }
    else
    {
    	$searchkeywordstw = array();
    }
    /* 品牌筛选 */

    /*$sql = "SELECT brand_id, brand_name ".
    		"FROM " . $GLOBALS['ecs']->table('brand') . 
    		"WHERE  " . " is_show = 1 " .
    		" ORDER BY sort_order, brand_id ASC";
    
    $brands = $GLOBALS['db']->getAll($sql);
    for ($i = 0, $count = count($brands); $i < $count; $i++)
    {
    	$brands[$i]['brand_id'] = $brands[$i]['brand_id'];
        $brands[$i]['brand_name'] = $brands[$i]['brand_name'];
    }*/

    /*地区列表*/
    $smarty->assign('rate_list', get_rate_list());
    $smarty->assign('user_rate', !empty($_SESSION['area_rate_id_user']) ? $_SESSION['area_rate_id_user'] : 0);

    $smarty->assign('rate_area_list', get_rate_area_list());

   // $smarty->assign('tbrands', $brands);
    $smarty->assign('searchkeywordstw', $searchkeywordstw);
    
    $smarty->assign('searchkeywords', $searchkeywords);
    $smarty->assign('searchkeywordsen', $searchkeywordsen);
	$smarty->assign('user_ids', $_SESSION['user_id']);
    /* 取得用户信息 */
    if($_SESSION['user_id'] > 0){
        if ($_SESSION['area_rate_id'] > 0){
            $GLOBALS['smarty']->assign('rate_list_name', $GLOBALS['db']->getOne("select area_name from ".$GLOBALS['ecs']->table('area_exchange_rate').
                " where enabled=1 and area_exchange_rate_id = ".$_SESSION['area_rate_id']));
				$smarty->assign('area_rate_idss', $_SESSION['area_rate_id']);
		}
    	$user_id = $_SESSION['user_id'];
    	$sql = "SELECT * FROM " . $GLOBALS['ecs']->table('users') .
    	" WHERE user_id = '$user_id'";
    	$user = $GLOBALS['db']->getRow($sql);
    	
    	unset($user['question']);
    	unset($user['answer']);
    	
    	/* 格式化帐户余额 */
    	if ($user)
    	{
    		//        if ($user['user_money'] < 0)
    			//        {
    			//            $user['user_money'] = 0;
    			//        }
    		$user['formated_user_money'] = price_format($user['user_money'], false);
    		$user['formated_frozen_money'] = price_format($user['frozen_money'], false);
    	}
       
        $smarty->assign('user_info', $user);
    }
   

}


/* 取得团购活动总数 */
function group_buy_count()
{
	$now = gmtime();
	$sql = "SELECT COUNT(*) " .
			"FROM " . $GLOBALS['ecs']->table('goods_activity') .
			"WHERE act_type = '" . GAT_GROUP_BUY . "' " .
			"AND start_time <= '$now' AND end_time >= '$now' AND is_finished < 3 and areaid like '%".$_SESSION['area_rate_id']."%'";
	return $GLOBALS['db']->getOne($sql);
}
/**
 * 将一个本地时间戳转成GMT时间戳
 *
 * @access  public
 * @param   int     $time
 *
 * @return int      $gmt_time;
 */
function time2gmt($time)
{
    return strtotime(gmdate('Y-m-d H:i:s', $time));
}

/**
 * 查询会员的现金卷金额
 *
 * @access  public
 * @param   integer     $user_id
 * @return  void
 */
function get_user_bonus($user_id = 0)
{
    if ($user_id == 0)
    {
        $user_id = $_SESSION['user_id'];
    }

    $sql = "SELECT SUM(bt.type_money) AS bonus_value, COUNT(*) AS bonus_count ".
            "FROM " .$GLOBALS['ecs']->table('user_bonus'). " AS ub, ".
                $GLOBALS['ecs']->table('bonus_type') . " AS bt ".
            "WHERE ub.user_id = '$user_id' AND ub.bonus_type_id = bt.type_id AND ub.order_id = 0";
    $row = $GLOBALS['db']->getRow($sql);

    return $row;
}

/**
 * 保存推荐uid
 *
 * @access  public
 * @param   void
 *
 * @return void
 * @author xuanyan
 **/
function set_affiliate()
{
    $config = unserialize($GLOBALS['_CFG']['affiliate']);
    if (!empty($_GET['u']) && $config['on'] == 1)
    {
        if(!empty($config['config']['expire']))
        {
            if($config['config']['expire_unit'] == 'hour')
            {
                $c = 1;
            }
            elseif($config['config']['expire_unit'] == 'day')
            {
                $c = 24;
            }
            elseif($config['config']['expire_unit'] == 'week')
            {
                $c = 24 * 7;
            }
            else
            {
                $c = 1;
            }
            setcookie('ecshop_affiliate_uid', intval($_GET['u']), gmtime() + 3600 * $config['config']['expire'] * $c);
        }
        else
        {
            setcookie('ecshop_affiliate_uid', intval($_GET['u']), gmtime() + 3600 * 24); // 过期时间为 1 天
        }
    }
}

/**
 * 获取推荐uid
 *
 * @access  public
 * @param   void
 *
 * @return int
 * @author xuanyan
 **/
function get_affiliate()
{
    if (!empty($_COOKIE['ecshop_affiliate_uid']))
    {
        $uid = intval($_COOKIE['ecshop_affiliate_uid']);
        if ($GLOBALS['db']->getOne('SELECT user_id FROM ' . $GLOBALS['ecs']->table('users') . "WHERE user_id = '$uid'"))
        {
            return $uid;
        }
        else
        {
            setcookie('ecshop_affiliate_uid', '', 1);
        }
    }

    return 0;
}

/**
 * 获得指定分类同级的所有分类以及该分类下的子分类
 *
 * @access  public
 * @param   integer     $cat_id     分类编号
 * @return  array
 */
function article_categories_tree($cat_id = 0)
{
    if ($cat_id > 0)
    {
        $sql = 'SELECT parent_id FROM ' . $GLOBALS['ecs']->table('article_cat') . " WHERE cat_id = '$cat_id'";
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
    $sql = 'SELECT count(*) FROM ' . $GLOBALS['ecs']->table('article_cat') . " WHERE parent_id = '$parent_id'";
    if ($GLOBALS['db']->getOne($sql))
    {
        /* 获取当前分类及其子分类 */
        $sql = 'SELECT a.cat_id, a.cat_name, a.sort_order AS parent_order, a.cat_id, ' .
                    'b.cat_id AS child_id, b.cat_name AS child_name, b.sort_order AS child_order ' .
                'FROM ' . $GLOBALS['ecs']->table('article_cat') . ' AS a ' .
                'LEFT JOIN ' . $GLOBALS['ecs']->table('article_cat') . ' AS b ON b.parent_id = a.cat_id ' .
                "WHERE a.parent_id = '$parent_id' AND a.cat_type=1 ORDER BY parent_order ASC, a.cat_id ASC, child_order ASC";
    }
    else
    {
        /* 获取当前分类及其父分类 */
        $sql = 'SELECT a.cat_id, a.cat_name, b.cat_id AS child_id, b.cat_name AS child_name, b.sort_order ' .
                'FROM ' . $GLOBALS['ecs']->table('article_cat') . ' AS a ' .
                'LEFT JOIN ' . $GLOBALS['ecs']->table('article_cat') . ' AS b ON b.parent_id = a.cat_id ' .
                "WHERE b.parent_id = '$parent_id' AND b.cat_type = 1 ORDER BY sort_order ASC";
    }
    $res = $GLOBALS['db']->getAll($sql);

    $cat_arr = array();
    foreach ($res AS $row)
    {
        $cat_arr[$row['cat_id']]['id']   = $row['cat_id'];
        $cat_arr[$row['cat_id']]['name'] = $row['cat_name'];
        $cat_arr[$row['cat_id']]['url']  = build_uri('article_cat', array('acid' => $row['cat_id']), $row['cat_name']);

        if ($row['child_id'] != NULL)
        {
            $cat_arr[$row['cat_id']]['children'][$row['child_id']]['id']   = $row['child_id'];
            $cat_arr[$row['cat_id']]['children'][$row['child_id']]['name'] = $row['child_name'];
            $cat_arr[$row['cat_id']]['children'][$row['child_id']]['url']  = build_uri('article_cat', array('acid' => $row['child_id']), $row['child_name']);
        }
    }

    return $cat_arr;
}

/**
 * 获得指定分类同级的所有分类以及该分类下的子分类
 *
 * @access  public
 * @param   integer     $cat_id     分类编号
 * @return  array
 */
function article_categories_tree_new($cat_id = 0)
{
    if ($cat_id > 0)
    {
        $sql = 'SELECT parent_id FROM ' . $GLOBALS['ecs']->table('article_cat') . " WHERE cat_id = '$cat_id' and area_exchange_rate_id = 4 and is_show=1  ";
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
    $sql = 'SELECT count(*) FROM ' . $GLOBALS['ecs']->table('article_cat') . " WHERE parent_id = '$parent_id' and area_exchange_rate_id = 4 and is_show=1  ";
    if ($GLOBALS['db']->getOne($sql))
    {
        /* 获取当前分类及其子分类 */
        $sql = 'SELECT a.cat_id, a.cat_name,a.cat_name_en, a.sort_order AS parent_order, a.cat_id, ' .
                    'b.cat_id AS child_id, b.cat_name AS child_name, b.sort_order AS child_order ' .
                'FROM ' . $GLOBALS['ecs']->table('article_cat') . ' AS a ' .
                'LEFT JOIN ' . $GLOBALS['ecs']->table('article_cat') . ' AS b ON b.parent_id = a.cat_id ' .
                "WHERE a.parent_id = '$parent_id' and a.area_exchange_rate_id = 4 and a.is_show=1  AND a.cat_type=1 ORDER BY parent_order ASC, a.cat_id ASC, child_order ASC";
    }
    else
    {
        /* 获取当前分类及其父分类 */
        $sql = 'SELECT a.cat_id, a.cat_name,a.cat_name_en,  b.cat_id AS child_id, b.cat_name AS child_name, b.sort_order ' .
                'FROM ' . $GLOBALS['ecs']->table('article_cat') . ' AS a ' .
                'LEFT JOIN ' . $GLOBALS['ecs']->table('article_cat') . ' AS b ON b.parent_id = a.cat_id ' .
                "WHERE b.parent_id = '$parent_id' and b.area_exchange_rate_id = 4 and b.is_show=1  AND b.cat_type = 1 ORDER BY sort_order ASC";
    }
    $res = $GLOBALS['db']->getAll($sql);

    $cat_arr = array();
    foreach ($res AS $row)
    {
        $cat_arr[$row['cat_id']]['id']   = $row['cat_id'];
        $cat_arr[$row['cat_id']]['name'] = $row['cat_name'];
		$cat_arr[$row['cat_id']]['name_en'] = $row['cat_name_en'];
        $cat_arr[$row['cat_id']]['url']  = build_uri('article_cat', array('acid' => $row['cat_id']), $row['cat_name']);

        if ($row['child_id'] != NULL)
        {
            $cat_arr[$row['cat_id']]['children'][$row['child_id']]['id']   = $row['child_id'];
            $cat_arr[$row['cat_id']]['children'][$row['child_id']]['name'] = $row['child_name'];
            $cat_arr[$row['cat_id']]['children'][$row['child_id']]['url']  = build_uri('article_cat', array('acid' => $row['child_id']), $row['child_name']);
        }
    }

    return $cat_arr;
}
/**
 * 获得指定分类同级的所有分类以及该分类下的子分类
 *
 * @access  public
 * @param   integer     $cat_id     分类编号
 * @return  array
 */
function article_categories_tree_show($cat_id = 0)
{
	if ($cat_id > 0)
	{
		$sql = 'SELECT parent_id FROM ' . $GLOBALS['ecs']->table('article_cat') . " WHERE cat_id = '$cat_id' and is_show=1 and cat_id>10 and area_exchange_rate_id=4 ";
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
	$sql = 'SELECT count(*) FROM ' . $GLOBALS['ecs']->table('article_cat') . " WHERE parent_id = '$parent_id'  and is_show=1 and cat_id>10 and area_exchange_rate_id=4 ";
	
	if ($GLOBALS['db']->getOne($sql))
	{
		/* 获取当前分类及其子分类 */
		$sql = 'SELECT a.cat_id, a.cat_name, a.sort_order AS parent_order, a.cat_id, ' .
				'b.cat_id AS child_id, b.cat_name AS child_name, b.sort_order AS child_order ' .
				'FROM ' . $GLOBALS['ecs']->table('article_cat') . ' AS a ' .
				'LEFT JOIN ' . $GLOBALS['ecs']->table('article_cat') . ' AS b ON b.parent_id = a.cat_id ' .
				"WHERE a.parent_id = '$parent_id' AND a.cat_type=1 and a.is_show=1 and a.cat_id>10 and a.area_exchange_rate_id=4  ORDER BY parent_order ASC, a.cat_id ASC, child_order ASC";
	}
	else
	{
		/* 获取当前分类及其父分类 */
		$sql = 'SELECT a.cat_id, a.cat_name, b.cat_id AS child_id, b.cat_name AS child_name, b.sort_order ' .
				'FROM ' . $GLOBALS['ecs']->table('article_cat') . ' AS a ' .
				'LEFT JOIN ' . $GLOBALS['ecs']->table('article_cat') . ' AS b ON b.parent_id = a.cat_id ' .
				"WHERE b.parent_id = '$parent_id' AND b.cat_type = 1 and a.is_show=1 and a.cat_id>10 and a.area_exchange_rate_id=4 ORDER BY sort_order ASC";
	}
	$res = $GLOBALS['db']->getAll($sql);

	$cat_arr = array();
	foreach ($res AS $row)
	{
		$cat_arr[$row['cat_id']]['id']   = $row['cat_id'];
		$cat_arr[$row['cat_id']]['name'] = $row['cat_name'];
		$cat_arr[$row['cat_id']]['url']  = build_uri('article_cat', array('acid' => $row['cat_id']), $row['cat_name']);

		if ($row['child_id'] != NULL)
		{
			$cat_arr[$row['cat_id']]['children'][$row['child_id']]['id']   = $row['child_id'];
			$cat_arr[$row['cat_id']]['children'][$row['child_id']]['name'] = $row['child_name'];
			$cat_arr[$row['cat_id']]['children'][$row['child_id']]['url']  = build_uri('article_cat', array('acid' => $row['child_id']), $row['child_name']);
		}
	}

	return $cat_arr;
}
/**
 * 获得指定文章分类的所有上级分类
 *
 * @access  public
 * @param   integer $cat    分类编号
 * @return  array
 */
function get_article_parent_cats($cat,$lang_s = 'zh-tw')
{
    if ($cat == 0)
    {
        return array();
    }

    $arr = $GLOBALS['db']->GetAll('SELECT cat_id, cat_name,cat_name_en, parent_id FROM ' . $GLOBALS['ecs']->table('article_cat'));

    if (empty($arr))
    {
        return array();
    }

    $index = 0;
    $cats  = array();

    while (1)
    {
        foreach ($arr AS $row)
        {
            if ($cat == $row['cat_id'])
            {
                $cat = $row['parent_id'];

                $cats[$index]['cat_id']   = $row['cat_id'];
				if($lang_s != 'zh-tw'&&isset($row['cat_name_en']))
				{
					$cats[$index]['cat_name'] = $row['cat_name_en'];
				}else
				{
					$cats[$index]['cat_name'] = $row['cat_name'];
				}
                

                $index++;
                break;
            }
        }

        if ($index == 0 || $cat == 0)
        {
            break;
        }
    }

    return $cats;
}

/**
 * 取得某模板某库设置的数量
 * @param   string      $template   模板名，如index
 * @param   string      $library    库名，如recommend_best
 * @param   int         $def_num    默认数量：如果没有设置模板，显示的数量
 * @return  int         数量
 */
function get_library_number($library, $template = null)
{
    global $page_libs;

    if (empty($template))
    {
        $template = basename(PHP_SELF);
        $template = substr($template, 0, strrpos($template, '.'));
    }
   
    $template = addslashes($template);

    static $lib_list = array();

    /* 如果没有该模板的信息，取得该模板的信息 */
    if (!isset($lib_list[$template]))
    {
        $lib_list[$template] = array();
        $sql = "SELECT library, number FROM " . $GLOBALS['ecs']->table('template') .
                " WHERE theme = '" . $GLOBALS['_CFG']['template'] . "'" .
                " AND filename = '$template' AND remarks='' ";
        $res = $GLOBALS['db']->query($sql);
        while ($row = $GLOBALS['db']->fetchRow($res))
        {
            $lib = basename(strtolower(substr($row['library'], 0, strpos($row['library'], '.'))));
            $lib_list[$template][$lib] = $row['number'];
        }
    }

    $num = 0;
    if (isset($lib_list[$template][$library]))
    {
        $num = intval($lib_list[$template][$library]);
    }
    else
    {
        /* 模板设置文件查找默认值 */
        include_once(ROOT_PATH . ADMIN_PATH . '/includes/lib_template.php');
        static $static_page_libs = null;
        if ($static_page_libs == null)
        {
            $static_page_libs = $page_libs;
        }
        $lib = '/library/' . $library . '.lbi';

        $num = isset($static_page_libs[$template][$lib]) ? $static_page_libs[$template][$lib] :  3;
    }

    return $num;
}

/**
 * 取得自定义导航栏列表
 * @param   string      $type    位置，如top、bottom、middle
 * @return  array         列表
 */
function get_navigator($ctype = '', $catlist = array(),$lang_s = 'zh-tw')
{
    $sql = 'SELECT * FROM '. $GLOBALS['ecs']->table('nav') . '
            WHERE ifshow = \'1\' ORDER BY type, vieworder';
    $res = $GLOBALS['db']->query($sql);

    $cur_url = substr(strrchr($_SERVER['REQUEST_URI'],'/'),1);

    if (intval($GLOBALS['_CFG']['rewrite']))
    {
        if(strpos($cur_url, '-'))
        {
            preg_match('/([a-z]*)-([0-9]*)/',$cur_url,$matches);
            $cur_url = $matches[1].'.php?id='.$matches[2];
        }
    }
    else
    {
        $cur_url = substr(strrchr($_SERVER['REQUEST_URI'],'/'),1);
    }

    $noindex = false;
    $active = 0;
    $navlist = array(
        'top' => array(),
        'middle' => array(),
        'bottom' => array()
    );
    while ($row = $GLOBALS['db']->fetchRow($res))
    {
    	if(isset($row['name_en'])&&$row['name_en']!=''&&$lang_s != 'zh-tw')
    	{
    		$row['name'] = $row['name_en'];
    	}else 
    	{
    		$row['name_en'] = $row['name'];
    	}
        $navlist[$row['type']][] = array(
            'name'      =>  $row['name'],
        	'name_en'	=>  $row['name_en'],
            'opennew'   =>  $row['opennew'],
            'url'       =>  $row['url'],
            'ctype'     =>  $row['ctype'],
            'cid'       =>  $row['cid'],
            );
    }
   /* $now = gmtime();
    $sql = "SELECT count(*) FROM " . $GLOBALS['ecs']->table('goods_activity'). " WHERE `start_time` <= '$now' AND `end_time` >= '$now' AND `act_type` = '4' and areaid like '%".$_SESSION['area_rate_id']."%' ORDER BY `end_time`";
	$res1 = $GLOBALS['db']->getOne($sql);
	$goods_list = get_promote_goods();*/
    $count = count($navlist['middle'])-1;
    
    /*遍历自定义是否存在currentPage*/
    foreach($navlist['middle'] as $k=>$v)
    {
        $condition = empty($ctype) ? (strpos($cur_url, $v['url']) === 0) : (strpos($cur_url, $v['url']) === 0 && strlen($cur_url) == strlen($v['url']));
        if ($condition)
        {
            $navlist['middle'][$k]['active'] = 1;
            $noindex = true;
            $active += 1;
        }
		if($v['ctype']=='c')
		{
			$navlist['middle'][$k]['url'] = build_uri('category', array('cid' => $v['cid']), $v['name']);
		}
        if($k == $count)
        {
        	/*$navlist['middle'][$k]['package'] = 0;
        	$navlist['middle'][$k]['promote'] = 0;
        	if($res1 == 0)
        	{
        		$navlist['middle'][$k]['package'] = 1;
        	}
        	
        	if(empty($goods_list)||count($goods_list) == 0)
        	{
        		$navlist['middle'][$k]['promote'] = 1;
        	}*/
        	
        }
        /*if($v['url'] =='package.php')
        {
        	if($res1 == 0)
        	{
        		unset($navlist['middle'][$k]);
        	}
        }
        if($v['url'] =='promote.php')
        {
        	if(empty($goods_list)||count($goods_list) == 0)
        	{
        		unset($navlist['middle'][$k]);
        	}
        }*/
    }

    if(!empty($ctype) && $active < 1)
    {
        foreach($catlist as $key => $val)
        {
            foreach($navlist['middle'] as $k=>$v)
            {
                if(!empty($v['ctype']) && $v['ctype'] == $ctype && $v['cid'] == $val && $active < 1)
                {
                    $navlist['middle'][$k]['active'] = 1;
                    $noindex = true;
                    $active += 1;
                }
            }
        }
    }

    if ($noindex == false) {
        $navlist['config']['index'] = 1;
    }

    return $navlist;
}

/**
 * 取得自定义导航栏列表（带缓存版本）
 * @param   string      $ctype    类型
 * @param   string      $catlist  列表
 * @return  array
 */
function get_navigator_cached($ctype = '', $catlist = array(), $lang_s = 'zh-tw')
{
    // 1. 缓存配置
    $cache_key = 'navigator_' . md5($ctype . serialize($catlist)) . '_lg' . $lang_s;
    $cache_dir = ROOT_PATH . 'temp/static_caches/';
    $cache_file = $cache_dir . $cache_key . '.json';

    // 尝试从持久化缓存读取 (有效期 1 小时)
    if (file_exists($cache_file) && (time() - filemtime($cache_file) < 3600)) {
        $data = file_get_contents($cache_file);
        if ($data) {
            $cached_result = json_decode($data, true);
            if (is_array($cached_result)) {
                // 动态计算 active 状态，因为 URL 是动态的
                $cur_url = substr(strrchr($_SERVER['REQUEST_URI'],'/'),1);
                if (intval($GLOBALS['_CFG']['rewrite'])) {
                    if(strpos($cur_url, '-')) {
                        preg_match('/([a-z]*)-([0-9]*)/',$cur_url,$matches);
                        $cur_url = $matches[1].'.php?id='.$matches[2];
                    }
                }
                
                $noindex = false;
                $active = 0;
                
                foreach($cached_result['middle'] as $k=>$v) {
                    $condition = empty($ctype) ? (strpos($cur_url, $v['url']) === 0) : (strpos($cur_url, $v['url']) === 0 && strlen($cur_url) == strlen($v['url']));
                    if ($condition) {
                        $cached_result['middle'][$k]['active'] = 1;
                        $noindex = true;
                        $active += 1;
                    } else {
                        $cached_result['middle'][$k]['active'] = 0;
                    }
                }
                
                if(!empty($ctype) && $active < 1) {
                    foreach($catlist as $key => $val) {
                        foreach($cached_result['middle'] as $k=>$v) {
                            if(!empty($v['ctype']) && $v['ctype'] == $ctype && $v['cid'] == $val && $active < 1) {
                                $cached_result['middle'][$k]['active'] = 1;
                                $noindex = true;
                                $active += 1;
                            }
                        }
                    }
                }
                
                if ($noindex == false) {
                    $cached_result['config']['index'] = 1;
                } else {
                    unset($cached_result['config']['index']);
                }
                
                return $cached_result;
            }
        }
    }

    // 2. 缓存未命中，执行原始查询
    $sql = 'SELECT * FROM '. $GLOBALS['ecs']->table('nav') . '
            WHERE ifshow = \'1\' ORDER BY type, vieworder';
    $res = $GLOBALS['db']->query($sql);

    $cur_url = substr(strrchr($_SERVER['REQUEST_URI'],'/'),1);

    if (intval($GLOBALS['_CFG']['rewrite']))
    {
        if(strpos($cur_url, '-'))
        {
            preg_match('/([a-z]*)-([0-9]*)/',$cur_url,$matches);
            $cur_url = $matches[1].'.php?id='.$matches[2];
        }
    }
    else
    {
        $cur_url = substr(strrchr($_SERVER['REQUEST_URI'],'/'),1);
    }

    $noindex = false;
    $active = 0;
    $navlist = array(
        'top' => array(),
        'middle' => array(),
        'bottom' => array()
    );
    while ($row = $GLOBALS['db']->fetchRow($res))
    {
    	if(isset($row['name_en'])&&$row['name_en']!=''&&$lang_s != 'zh-tw')
    	{
    		$row['name'] = $row['name_en'];
    	}else 
    	{
    		$row['name_en'] = $row['name'];
    	}
        $navlist[$row['type']][] = array(
            'name'      =>  $row['name'],
        	'name_en'	=>  $row['name_en'],
            'opennew'   =>  $row['opennew'],
            'url'       =>  $row['url'],
            'ctype'     =>  $row['ctype'],
            'cid'       =>  $row['cid'],
            );
    }
    
    $count = count($navlist['middle'])-1;
    
    /*遍历自定义是否存在currentPage*/
    foreach($navlist['middle'] as $k=>$v)
    {
        $condition = empty($ctype) ? (strpos($cur_url, $v['url']) === 0) : (strpos($cur_url, $v['url']) === 0 && strlen($cur_url) == strlen($v['url']));
        if ($condition)
        {
            $navlist['middle'][$k]['active'] = 1;
            $noindex = true;
            $active += 1;
        }
		if($v['ctype']=='c')
		{
			$navlist['middle'][$k]['url'] = build_uri('category', array('cid' => $v['cid']), $v['name']);
		}
    }

    if(!empty($ctype) && $active < 1)
    {
        foreach($catlist as $key => $val)
        {
            foreach($navlist['middle'] as $k=>$v)
            {
                if(!empty($v['ctype']) && $v['ctype'] == $ctype && $v['cid'] == $val && $active < 1)
                {
                    $navlist['middle'][$k]['active'] = 1;
                    $noindex = true;
                    $active += 1;
                }
            }
        }
    }

    if ($noindex == false) {
        $navlist['config']['index'] = 1;
    }

    // 3. 写入持久化缓存 (注意：缓存时不保存 active 状态，因为它是动态的)
    $cache_data = $navlist;
    foreach($cache_data['middle'] as $k => $v) {
        unset($cache_data['middle'][$k]['active']);
    }
    unset($cache_data['config']['index']);
    
    if (!empty($cache_data)) {
        if (!is_dir($cache_dir)) @mkdir($cache_dir, 0777, true);
        @file_put_contents($cache_file, json_encode($cache_data, JSON_UNESCAPED_UNICODE));
    }

    return $navlist;
}

/**
 * 授权信息内容

 *
 * @return  str
 */
function license_info()
{
    if($GLOBALS['_CFG']['licensed'] > 0)
    {
        /* 获取HOST */
        if (isset($_SERVER['HTTP_X_FORWARDED_HOST']))
        {
            $host = $_SERVER['HTTP_X_FORWARDED_HOST'];
        }
        elseif (isset($_SERVER['HTTP_HOST']))
        {
            $host = $_SERVER['HTTP_HOST'];
        }
        $url_domain=url_domain();
        $host = 'http://' . $host .$url_domain ;
        $license = '<a href="http://www.ecshop.com/license.php?product=ecshop_b2c&url=' . urlencode($host) . '" target="_blank"
>&nbsp;&nbsp;Licensed</a>';
        return $license;
    }
    else
    {
        return '';
    }
}
function url_domain()
{
    $curr = strpos(PHP_SELF, ADMIN_PATH . '/') !== false ?
            preg_replace('/(.*)(' . ADMIN_PATH . ')(\/?)(.)*/i', '\1', dirname(PHP_SELF)) :
            dirname(PHP_SELF);

    $root = str_replace('\\', '/', $curr);

    if (substr($root, -1) != '/')
    {
        $root .= '/';
    }

    return $root;
}

function get_url_domain()
{
	if(isset( $_SERVER['SERVER_NAME']))
	{
    $domain = $_SERVER['SERVER_NAME'];
	$sql = 'SELECT * FROM '. $GLOBALS['ecs']->table('area') . "
            WHERE domain = '".$domain."'";
	$res = $GLOBALS['db']->getRow($sql);
	}
	if(empty($res['areaid']))
	{
		$res['areaid'] = 0;
	}
	return $res['areaid'];
}

/**
 * 地区列表
 *
 * @return  $list
 */
function get_rate_list(){
    $sql="select * from ".$GLOBALS['ecs']->table('area_exchange_rate')." WHERE enabled=1 ";
    $list = $GLOBALS['db']->getAll($sql);
foreach($list as $key=>$value )
	{
		$list[$key]['url'] = '?'.$_SERVER["QUERY_STRING"].'&rate_id='.$value['area_exchange_rate_id'];
	}
    return $list;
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
	if($price_type=='attr_price' && $price>0&&!empty($_SESSION['user_rank'])&&$_SESSION['user_rank']>0)//处理属性商品加价问题
	{
		$sql = "SELECT discount,dl_discount,dl_pd FROM ".$GLOBALS['ecs']->table('user_rank')." WHERE rank_id=".$_SESSION['user_rank'];
		$user_rank = $GLOBALS['db']->getRow($sql);
		
		if($user_rank['dl_pd']==1)//判断是不是代理会员
		{
			$sql ="SELECT dl_goods FROM ".$GLOBALS['ecs']->table('goods')." WHERE goods_id=".$goods_id;
			$dl_goods = $GLOBALS['db']->getOne($sql);;
			if($dl_goods==1)
			{
				$price = ceil($price*$user_rank['dl_discount']/100);
			}else 
			{
				$price = ceil($price*$user_rank['discount']/100);
			}
		}else 
		{
			$price = ceil($price*$user_rank['discount']/100);
		}
	}
		return $price;
}
function get_price_area_row($goods_id = 0,$product_sn = 0,$price_type = '',$hd_id = 0,$num = 0,$area_rate = 0)
{
    $sql = "SELECT * FROM ".$GLOBALS['ecs']->table('price_area');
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
    $price = $GLOBALS['db']->getRow($sql);
    return $price;
}
/**
 * 获取地区数量优惠
 * @param goods_id    商品ID
 * @param product_sn  货品货号
 * @param price_type  类型
 * @param area_rate   地区id
 * @return volume_list array
 */
function get_volume_rate($goods_id = 0,$product_sn = 0 ,$price_type = '',$area_rate = 0)
{
	$sql = "SELECT * FROM ".$GLOBALS['ecs']->table('price_area');
	$where = " WHERE 1=1";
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
	if($area_rate != 0)
	{
		$where = $where ." AND areaid_rate='".$area_rate."'";
	}
	$sql = $sql.$where;
	$volume_list = $GLOBALS['db']->getAll($sql);
	return $volume_list;
}

/**
 * 現金券圖列表
 * int $num 顯示條數
 * @return  $list
 */
function get_bonus_img($num = 3){
    $time=gmtime();
    $sql="select * from ".$GLOBALS['ecs']->table('bonus_type')." where (send_type = 3 or send_type = 0) and bonus_online=1 and bonus_img <>'' and bonus_thumb <>'' ".
        "and send_end_date > $time and areaid like '%".$_SESSION['area_rate_id']."%' order by type_id desc LIMIT 0 , $num";
    $list = $GLOBALS['db']->getAll($sql);
    foreach ($list as $key=>$value)
    {
        if(!empty($_SESSION['user_id'])){
            $sql = "select count(*) from ".$GLOBALS['ecs']->table('user_bonus').' where bonus_type_id = '.$value['type_id']." and user_id=".$_SESSION['user_id'];
            $requst = $GLOBALS['db']->getOne($sql);
            if(empty($requst)){
                $list[$key]['is_receive'] = 0;
            }else{
                $list[$key]['is_receive'] = 1;
            }

        }else{
            $list[$key]['is_receive'] = 0;
        }
    	$list[$key]['send_start_date'] = local_date('Y/m/d', $value['send_start_date']);
    	$list[$key]['send_end_date'] = local_date('Y/m/d', $value['send_end_date']);
    	$list[$key]['use_start_date'] = local_date('Y/m/d', $value['use_start_date']);
    	$list[$key]['use_end_date'] = local_date('Y/m/d', $value['use_end_date']);
    	if($value['use_type']==0)
    	{
    		$list[$key]['use_type'] = '門店+官網';
    	}elseif($value['use_type']==1)
    	{
    		$list[$key]['use_type'] = '僅限官網';
    	}else 
    	{
    		$list[$key]['use_type'] = '僅限門店';
    	}
    }
    return $list;
}

/**
 * 評論等級星星
 *
 * @access  public
 * @param   int $id    ID
 * @return  array
 */
function comment_rank($id)
{
    $str = '<ol class="fl">';
    if($id<5){
        for($i=0;$i<$id;$i++){
            $str.='<li class="s"></li>';
        }
        for($i=0;$i<5-$id;$i++){
            $str.='<li class="e"></li>';
        }

    }else{
        $str.='<li class="s"></li><li class="s"></li><li class="s"></li><li class="s"></li><li class="s"></li>';
    }
    $str.='</ol>';

    return $str;
}


function random($length = 6 , $numeric = 0) {
	PHP_VERSION < '4.2.0' && mt_srand((double)microtime() * 1000000);
	if($numeric) {
		$hash = sprintf('%0'.$length.'d', mt_rand(0, pow(10, $length) - 1));
	} else {
		$hash = '';
		$chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789abcdefghjkmnpqrstuvwxyz';
		$max = strlen($chars) - 1;
		for($i = 0; $i < $length; $i++) {
			$hash .= $chars[mt_rand(0, $max)];
		}
	}
	return $hash;
}

function get_rate_area_list(){
    $sql="select * from ".$GLOBALS['ecs']->table('area')." WHERE state=1 and AreaExchangeRateId = ".$_SESSION['area_rate_id'];
    $list = $GLOBALS['db']->getAll($sql);

    return $list;
}

function getClientIP()
{
	global $ip;
	if (getenv("HTTP_CLIENT_IP"))
		$ip = getenv("HTTP_CLIENT_IP");
	else if(getenv("HTTP_X_FORWARDED_FOR"))
		$ip = getenv("HTTP_X_FORWARDED_FOR");
	else if(getenv("REMOTE_ADDR"))
		$ip = getenv("REMOTE_ADDR");
	else $ip = "Unknow";
	return $ip;
}
function attr_px($goods_id = 0)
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
			'ORDER BY a.attr_id,a.sort_order, g.order_by_id, g.attr_price, g.goods_attr_id';
	$res = $GLOBALS['db']->getAll($sql);
	$arr  = array();     // 规格
	$tsql = array();
	$sqllbone = "SELECT goods_attr  FROM ".$GLOBALS['ecs']->table('products') ." WHERE    goods_id =".$goods_id." and areaid=0 and product_status =1 and goods_attr_status=1  limit 1";
	
	$lbone = $GLOBALS['db']->getOne($sqllbone);
	$lbarray = explode('|', $lbone);
	
	$chu = array();
	foreach ($res AS $key=>$row)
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
			$arr [$row['attr_id']]['attr_id'] = $row['attr_id'];
		}
	
	}
	return $arr;
}

/**
 * 對換匯率
 * @param int $currency_id 噹前货币ID
 * @param int $currency_id_new 要兌換的货币ID
 * @return float $res
 */
function huo_lu_currency($currency_id,$currency_id_new){
    if($currency_id == $currency_id_new){
        $res = 1;
    }else{

        $sql="select rate from ".$GLOBALS['ecs']->table("currencies")." as cu, ".$GLOBALS['ecs']->table('currency')." as c  where c.symbol_left=cu.symbol_left and area_exchange_rate_id = 0 and c.currencyid=$currency_id";
        $sy= $GLOBALS['db']->getOne($sql);

        $sql="select rate from ".$GLOBALS['ecs']->table("currencies")." as cu, ".$GLOBALS['ecs']->table('currency')." as c  where c.symbol_left=cu.symbol_left and area_exchange_rate_id = 0 and c.currencyid=$currency_id_new";
        $sy_rate= $GLOBALS['db']->getOne($sql);

        $res = $sy_rate/$sy;
    };
    return $res;
}

/**
 * 清理过期优惠券
 * @param int $days 有效期天数
 * @param int $user_id 用户ID（可选）
 */
function clean_expired_bonus($days, $user_id = 0) {
    $now = gmtime();
    $where = "b.add_time + ($days * 86400) < $now";
    
    if ($user_id > 0) {
        $where .= " AND b.user_id = $user_id";
    }

    $sql = "DELETE b.* FROM " . $GLOBALS['ecs']->table('user_bonus') . " AS b
            JOIN " . $GLOBALS['ecs']->table('bonus_type') . " AS t ON b.bonus_type_id = t.type_id
            WHERE $where AND b.used_time = 0";
    
    return $GLOBALS['db']->query($sql);
}
?>