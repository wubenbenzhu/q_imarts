<?php

/**
 * ECSHOP 管理中心商品相关函数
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
 * 取得推荐类型列表
 * @return  array   推荐类型列表
 */
function get_intro_list()
{
    return array(
        'is_best'    => $GLOBALS['_LANG']['is_best'],
        'is_new'     => $GLOBALS['_LANG']['is_new'],
        'is_hot'     => $GLOBALS['_LANG']['is_hot'],
        'is_promote' => '正在促銷',
        'end_promote' => '过期促銷' ,
        'all_type' => $GLOBALS['_LANG']['all_type'],
    	'volume_price'=>'數量優惠',
        'end_volume' =>'已到期數量優惠',
    	'dl_goods'=>'代理商品',
    	'fuwu'=>'服務商品'	,
    	'bcyzk'=>'不參與任何折扣活動',
        
    );
}

/**
 * 取得重量单位列表
 * @return  array   重量单位列表
 */
function get_unit_list()
{
    return array(
    	'0.001' => $GLOBALS['_LANG']['unit_g'],
        '1'     => $GLOBALS['_LANG']['unit_kg'],
        
    );
}

/**
 * 取得会员等级列表
 * @return  array   会员等级列表
 */
function get_user_rank_list()
{
    $sql = "SELECT * FROM " . $GLOBALS['ecs']->table('user_rank') .
           " ORDER BY min_points";

    return $GLOBALS['db']->getAll($sql);
}

/**
 * 取得某商品的会员价格列表
 * @param   int     $goods_id   商品编号
 * @return  array   会员价格列表 user_rank => user_price
 */
function get_member_price_list($goods_id)
{
    /* 取得会员价格 */
    $price_list = array();
    $sql = "SELECT user_rank, user_price FROM " .
           $GLOBALS['ecs']->table('member_price') .
           " WHERE goods_id = '$goods_id'";
    $res = $GLOBALS['db']->query($sql);
    while ($row = $GLOBALS['db']->fetchRow($res))
    {
        $price_list[$row['user_rank']] = $row['user_price'];
    }

    return $price_list;
}

/**
 * 插入或更新商品属性
 *
 * @param   int     $goods_id           商品编号
 * @param   array   $id_list            属性编号数组
 * @param   array   $is_spec_list       是否规格数组 'true' | 'false'
 * @param   array   $value_price_list   属性值数组
 * @return  array                       返回受到影响的goods_attr_id数组
 */
function handle_goods_attr($goods_id, $id_list, $is_spec_list, $value_price_list)
{
    $goods_attr_id = array();

    /* 循环处理每个属性 */
    foreach ($id_list AS $key => $id)
    {
        $is_spec = $is_spec_list[$key];
        if ($is_spec == 'false')
        {
            $value = $value_price_list[$key];
            $price = '';
        }
        else
        {
            $value_list = array();
            $price_list = array();
            if ($value_price_list[$key])
            {
                $vp_list = explode(chr(13), $value_price_list[$key]);
                foreach ($vp_list AS $v_p)
                {
                    $arr = explode(chr(9), $v_p);
                    $value_list[] = $arr[0];
                    $price_list[] = $arr[1];
                }
            }
            $value = join(chr(13), $value_list);
            $price = join(chr(13), $price_list);
        }

        // 插入或更新记录
        $sql = "SELECT goods_attr_id FROM " . $GLOBALS['ecs']->table('goods_attr') . " WHERE goods_id = '$goods_id' AND attr_id = '$id' AND attr_value = '$value' LIMIT 0, 1";
        $result_id = $GLOBALS['db']->getOne($sql);
        if (!empty($result_id))
        {
            $sql = "UPDATE " . $GLOBALS['ecs']->table('goods_attr') . "
                    SET attr_value = '$value'
                    WHERE goods_id = '$goods_id'
                    AND attr_id = '$id'
                    AND goods_attr_id = '$result_id'";

            $goods_attr_id[$id] = $result_id;
        }
        else
        {
            $sql = "INSERT INTO " . $GLOBALS['ecs']->table('goods_attr') . " (goods_id, attr_id, attr_value, attr_price) " .
                    "VALUES ('$goods_id', '$id', '$value', '$price')";
        }

        $GLOBALS['db']->query($sql);

        if ($goods_attr_id[$id] == '')
        {
            $goods_attr_id[$id] = $GLOBALS['db']->insert_id();
        }
    }

    return $goods_attr_id;
}

/**
 * 保存某商品的会员价格
 * @param   int     $goods_id   商品编号
 * @param   array   $rank_list  等级列表
 * @param   array   $price_list 价格列表
 * @return  void
 */
function handle_member_price($goods_id, $rank_list, $price_list)
{
    /* 循环处理每个会员等级 */
    foreach ($rank_list AS $key => $rank)
    {
        /* 会员等级对应的价格 */
        $price = $price_list[$key];

        // 插入或更新记录
        $sql = "SELECT COUNT(*) FROM " . $GLOBALS['ecs']->table('member_price') .
               " WHERE goods_id = '$goods_id' AND user_rank = '$rank'";
        if ($GLOBALS['db']->getOne($sql) > 0)
        {
            /* 如果会员价格是小于0则删除原来价格，不是则更新为新的价格 */
            if ($price < 0)
            {
                $sql = "DELETE FROM " . $GLOBALS['ecs']->table('member_price') .
                       " WHERE goods_id = '$goods_id' AND user_rank = '$rank' LIMIT 1";
            }
            else
            {
                $sql = "UPDATE " . $GLOBALS['ecs']->table('member_price') .
                       " SET user_price = '$price' " .
                       "WHERE goods_id = '$goods_id' " .
                       "AND user_rank = '$rank' LIMIT 1";
            }
        }
        else
        {
            if ($price == -1)
            {
                $sql = '';
            }
            else
            {
                $sql = "INSERT INTO " . $GLOBALS['ecs']->table('member_price') . " (goods_id, user_rank, user_price) " .
                       "VALUES ('$goods_id', '$rank', '$price')";
            }
        }

        if ($sql)
        {
            $GLOBALS['db']->query($sql);
        }
    }
}

/**
 * 保存某商品的扩展分类
 * @param   int     $goods_id   商品编号
 * @param   array   $cat_list   分类编号数组
 * @return  void
 */
function handle_other_cat($goods_id, $cat_list)
{
    /* 查询现有的扩展分类 */
    $sql = "SELECT cat_id FROM " . $GLOBALS['ecs']->table('goods_cat') .
            " WHERE goods_id = '$goods_id'";
    $exist_list = $GLOBALS['db']->getCol($sql);

    /* 删除不再有的分类 */
    $delete_list = array_diff($exist_list, $cat_list);
    if ($delete_list)
    {
        $sql = "DELETE FROM " . $GLOBALS['ecs']->table('goods_cat') .
                " WHERE goods_id = '$goods_id' " .
                "AND cat_id " . db_create_in($delete_list);
        $GLOBALS['db']->query($sql);
    }

    /* 添加新加的分类 */
    $add_list = array_diff($cat_list, $exist_list, array(0));
    foreach ($add_list AS $cat_id)
    {
        // 插入记录
        $sql = "INSERT INTO " . $GLOBALS['ecs']->table('goods_cat') .
                " (goods_id, cat_id) " .
                "VALUES ('$goods_id', '$cat_id')";
        $GLOBALS['db']->query($sql);
    }
}

/**
 * 保存某商品的关联商品
 * @param   int     $goods_id
 * @return  void
 */
function handle_link_goods($goods_id)
{
    $sql = "UPDATE " . $GLOBALS['ecs']->table('link_goods') . " SET " .
            " goods_id = '$goods_id' " .
            " WHERE goods_id = '0'" .
            " AND admin_id = '$_SESSION[admin_id]'";
    $GLOBALS['db']->query($sql);

    $sql = "UPDATE " . $GLOBALS['ecs']->table('link_goods') . " SET " .
            " link_goods_id = '$goods_id' " .
            " WHERE link_goods_id = '0'" .
            " AND admin_id = '$_SESSION[admin_id]'";
    $GLOBALS['db']->query($sql);
}

/**
 * 保存某商品的配件
 * @param   int     $goods_id
 * @return  void
 */
function handle_group_goods($goods_id)
{
    $sql = "UPDATE " . $GLOBALS['ecs']->table('group_goods') . " SET " .
            " parent_id = '$goods_id' " .
            " WHERE parent_id = '0'" .
            " AND admin_id = '$_SESSION[admin_id]'";
    $GLOBALS['db']->query($sql);
}

/**
 * 保存某商品的关联文章
 * @param   int     $goods_id
 * @return  void
 */
function handle_goods_article($goods_id)
{
    $sql = "UPDATE " . $GLOBALS['ecs']->table('goods_article') . " SET " .
            " goods_id = '$goods_id' " .
            " WHERE goods_id = '0'" .
            " AND admin_id = '$_SESSION[admin_id]'";
    $GLOBALS['db']->query($sql);
}

/**
 * 保存某商品的相册图片
 * @param   int     $goods_id
 * @param   array   $image_files
 * @param   array   $image_descs
 * @return  void
 */
function handle_gallery_image($goods_id, $image_files, $image_descs, $image_urls,$image_order_by=array(),$attr_value_id,$alt_descs=array(),$alt_desc_ens=array())
{
    /* 是否处理缩略图 */
    $proc_thumb = (isset($GLOBALS['shop_id']) && $GLOBALS['shop_id'] > 0)? false : true;
    foreach ($image_descs AS $key => $img_desc)
    {
        $order_by = $image_order_by[$key];
		$attr_value = $attr_value_id[$key];
		
		$alt_desc = $alt_descs[$key];
		$alt_desc_en = $alt_desc_ens[$key];
        /* 是否成功上传 */
        $flag = false;
        if (isset($image_files['error']))
        {
            if ($image_files['error'][$key] == 0)
            {
                $flag = true;
            }
        }
        else
        {
            if ($image_files['tmp_name'][$key] != 'none')
            {
                $flag = true;
            }
        }

        if ($flag)
        {
            // 生成缩略图
            if ($proc_thumb)
            {
				
                $thumb_url = $GLOBALS['image']->make_thumb($image_files['tmp_name'][$key], $GLOBALS['_CFG']['thumb_width'],  $GLOBALS['_CFG']['thumb_height']);
                $thumb_url = is_string($thumb_url) ? $thumb_url : '';
            }

            $upload = array(
                'name' => $image_files['name'][$key],
                'type' => $image_files['type'][$key],
                'tmp_name' => $image_files['tmp_name'][$key],
                'size' => $image_files['size'][$key],
            );
            if (isset($image_files['error']))
            {
                $upload['error'] = $image_files['error'][$key];
            }
            $img_original = $GLOBALS['image']->upload_image($upload);
            if ($img_original === false)
            {
                sys_msg($GLOBALS['image']->error_msg(), 1, array(), false);
            }
            $img_url = $img_original;

            if (!$proc_thumb)
            {
                $thumb_url = $img_original;
            }
            // 如果服务器支持GD 则添加水印
            if ($proc_thumb && gd_version() > 0)
            {
                $pos        = strpos(basename($img_original), '.');
                $newname    = dirname($img_original) . '/' . $GLOBALS['image']->random_filename() . substr(basename($img_original), $pos);
                copy('../' . $img_original, '../' . $newname);
                $img_url    = $newname;

                $GLOBALS['image']->add_watermark('../'.$img_url,'',$GLOBALS['_CFG']['watermark'], $GLOBALS['_CFG']['watermark_place'], $GLOBALS['_CFG']['watermark_alpha']);
            }

            /* 重新格式化图片名称 */
            $img_original = reformat_image_name('gallery', $goods_id, $img_original, 'source');
            $img_url = reformat_image_name('gallery', $goods_id, $img_url, 'goods');
            $thumb_url = reformat_image_name('gallery_thumb', $goods_id, $thumb_url, 'thumb');
            $sql = "INSERT INTO " . $GLOBALS['ecs']->table('goods_gallery') . " (goods_id, img_url, img_desc, thumb_url, img_original,order_by,attr_value_id,alt_desc,alt_desc_en) " .
                    "VALUES ('$goods_id', '$img_url', '$img_desc', '$thumb_url', '$img_original',$order_by,'$attr_value','$alt_desc','$alt_desc_en')";
            $GLOBALS['db']->query($sql);
            /* 不保留商品原图的时候删除原图 */
            if ($proc_thumb && !$GLOBALS['_CFG']['retain_original_img'] && !empty($img_original))
            {
                $GLOBALS['db']->query("UPDATE " . $GLOBALS['ecs']->table('goods_gallery') . " SET img_original='' WHERE `goods_id`='{$goods_id}'");
                @unlink('../' . $img_original);
            }
        }
        elseif (!empty($image_urls[$key]) && ($image_urls[$key] != $GLOBALS['_LANG']['img_file']) && ($image_urls[$key] != 'http://') && copy(trim($image_urls[$key]), ROOT_PATH . 'temp/' . basename($image_urls[$key])))
        {
            $image_url = trim($image_urls[$key]);

            //定义原图路径
            $down_img = ROOT_PATH . 'temp/' . basename($image_url);

            // 生成缩略图
            if ($proc_thumb)
            {
                $thumb_url = $GLOBALS['image']->make_thumb($down_img, $GLOBALS['_CFG']['thumb_width'],  $GLOBALS['_CFG']['thumb_height']);
                $thumb_url = is_string($thumb_url) ? $thumb_url : '';
                $thumb_url = reformat_image_name('gallery_thumb', $goods_id, $thumb_url, 'thumb');
            }

            if (!$proc_thumb)
            {
                $thumb_url = htmlspecialchars($image_url);
            }

            /* 重新格式化图片名称 */
            $img_url = $img_original = htmlspecialchars($image_url);
            $sql = "INSERT INTO " . $GLOBALS['ecs']->table('goods_gallery') . " (goods_id, img_url, img_desc, thumb_url, img_original,order_by,attr_value_id,alt_desc,alt_desc_en) " .
                    "VALUES ('$goods_id', '$img_url', '$img_desc', '$thumb_url', '$img_original',$order_by,'$attr_value','$alt_desc','$alt_desc_en')";
            $GLOBALS['db']->query($sql);

            @unlink($down_img);
        }
    }
}
/**
 * 保存某商品的相册图片
 * @param   int     $goods_id
 * @param   array   $image_files
 * @param   array   $image_descs
 * @return  void
 */
function handle_gallery_image_new($goods_id, $image_files, $image_descs, $image_urls,$image_order_by=array(),$attr_value_id,$alt_descs=array(),$alt_desc_ens=array(),$goods_sn)
{
    /* 是否处理缩略图 */
    $proc_thumb = (isset($GLOBALS['shop_id']) && $GLOBALS['shop_id'] > 0)? false : true;
	$sql = "select count(*) from ". $GLOBALS['ecs']->table('goods_gallery') ." where goods_id=".$goods_id;
		$img_num = $GLOBALS['db']->getOne($sql);
		$img_num = $img_num+1; //圖片命名循序

    foreach ($image_descs AS $key => $img_desc)
    {
        $order_by = $image_order_by[$key];
		$attr_value = $attr_value_id[$key];
		
		$alt_desc = $alt_descs[$key];
		$alt_desc_en = $alt_desc_ens[$key];

        /* 是否成功上传 */
        $flag = false;
        if (isset($image_files['error'])) {
            if (isset($image_files['error'][$key]) && $image_files['error'][$key] == 0) {
                $flag = true;
            }
        } else {
            if (isset($image_files['tmp_name'][$key]) && $image_files['tmp_name'][$key] != 'none') {
                $flag = true;
            }
        }

        if ($flag) {
            // 生成缩略图
            if ($proc_thumb) {
                $thumb_url = $GLOBALS['image']->make_thumb($image_files['tmp_name'][$key], $GLOBALS['_CFG']['thumb_width'], $GLOBALS['_CFG']['thumb_height'], '', '', 'jpg');
                $thumb_url = is_string($thumb_url) ? $thumb_url : '';
                $thumb_url_webp = $GLOBALS['image']->make_thumb($image_files['tmp_name'][$key], $GLOBALS['_CFG']['thumb_width'], $GLOBALS['_CFG']['thumb_height'], '', '', 'webp');
                $thumb_url_webp = is_string($thumb_url_webp) ? $thumb_url_webp : '';
            }

            $upload = array(
                'name' => $image_files['name'][$key],
                'type' => $image_files['type'][$key],
                'tmp_name' => $image_files['tmp_name'][$key],
                'size' => $image_files['size'][$key],
            );
            if (isset($image_files['error'])) {
                $upload['error'] = $image_files['error'][$key];
            }
            $img_original = $GLOBALS['image']->upload_image($upload, '', '', 'jpg'); //原圖默認生成JPG
            if ($img_original === false) {
                sys_msg($GLOBALS['image']->error_msg(), 1, array(), false);
            }
            $img_url = $img_original;
            $img_url_webp = $img_original;
            if (!$proc_thumb) {
                $thumb_url = $img_original;
            } else {
                if ($GLOBALS['_CFG']['image_width'] != 0 || $GLOBALS['_CFG']['image_height'] != 0) {
                    $img_url = $GLOBALS['image']->make_thumb('../' . $img_url, $GLOBALS['_CFG']['image_width'], $GLOBALS['_CFG']['image_height'], '', '', 'jpg');

                    if ($img_url === false) {
                        sys_msg($GLOBALS['image']->error_msg(), 1, array(), false);
                    }

                    $img_url_webp = $GLOBALS['image']->make_thumb('../' . $img_url, $GLOBALS['_CFG']['image_width'], $GLOBALS['_CFG']['image_height'], '', '', 'webp');

                    if ($img_url_webp === false) {
                        sys_msg($GLOBALS['image']->error_msg(), 1, array(), false);
                    }
                }
            }
            // 如果服务器支持GD 则添加水印
            if ($proc_thumb && gd_version() > 0) {
                $GLOBALS['image']->add_watermark('../' . $img_url_webp, '', $GLOBALS['_CFG']['watermark'], $GLOBALS['_CFG']['watermark_place'], $GLOBALS['_CFG']['watermark_alpha']);
                $GLOBALS['image']->add_watermark('../' . $img_url, '', $GLOBALS['_CFG']['watermark'], $GLOBALS['_CFG']['watermark_place'], $GLOBALS['_CFG']['watermark_alpha']);
            }

            /* 重新格式化图片名称 */
            $img_original = reformat_image_name_new('gallery', $goods_sn, 'gallery_original', $goods_id, $img_original, 'source', '', '', '.jpg', $img_num);
            $img_url = reformat_image_name_new('gallery', $goods_sn, 'gallery_goods', $goods_id, $img_url, 'goods', '', '', '.jpg', $img_num);
            $thumb_url = reformat_image_name_new('gallery_thumb', $goods_sn, 'gallery_thumb', $goods_id, $thumb_url, 'thumb', '', '', '.jpg', $img_num);
            $img_url_webp = reformat_image_name_new('gallery', $goods_sn, 'gallery_goods', $goods_id, $img_url_webp, 'goods', '', '', '.webp', $img_num);
            $thumb_url_webp = reformat_image_name_new('gallery_thumb', $goods_sn, 'gallery_thumb', $goods_id, $thumb_url_webp, 'thumb', '', '', '.webp', $img_num);

            $sql = "INSERT INTO " . $GLOBALS['ecs']->table('goods_gallery') . " (goods_id, img_url, img_desc, thumb_url, img_original,order_by,attr_value_id,alt_desc,alt_desc_en,img_url_webp,thumb_url_webp) " .
                    "VALUES ('$goods_id', '$img_url', '$img_desc', '$thumb_url', '$img_original',$order_by,'$attr_value','$alt_desc','$alt_desc_en','$img_url_webp','$thumb_url_webp')";
            $GLOBALS['db']->query($sql);
            
            /* 不保留商品原图的时候删除原图 */
            if ($proc_thumb && !$GLOBALS['_CFG']['retain_original_img'] && !empty($img_original)) {
                $GLOBALS['db']->query("UPDATE " . $GLOBALS['ecs']->table('goods_gallery') . " SET img_original='' WHERE `goods_id`='{$goods_id}'");
                @unlink('../' . $img_original);
            }
        } elseif (!empty($image_urls_reindexed[$key]) && ($image_urls_reindexed[$key] != $GLOBALS['_LANG']['img_file']) && ($image_urls_reindexed[$key] != 'http://') && copy(trim($image_urls_reindexed[$key]), ROOT_PATH . 'temp/' . basename($image_urls_reindexed[$key]))) {
            $image_url = trim($image_urls_reindexed[$key]);
            $img_url_webp = $image_url;
            //定义原图路径
            $down_img = ROOT_PATH . 'temp/' . basename($image_url);

            // 生成缩略图
            if ($proc_thumb) {
                $thumb_url = $GLOBALS['image']->make_thumb($down_img, $GLOBALS['_CFG']['thumb_width'], $GLOBALS['_CFG']['thumb_height'], '', '', 'jpg');
                $thumb_url = is_string($thumb_url) ? $thumb_url : '';
                $thumb_url = reformat_image_name_new('gallery_thumb', $goods_sn, 'gallery_thumb', $goods_id, $thumb_url, 'thumb', '', '', '.jpg', $img_num);

                $thumb_url_webp = $GLOBALS['image']->make_thumb($down_img, $GLOBALS['_CFG']['thumb_width'], $GLOBALS['_CFG']['thumb_height'], '', '', 'webp');
                $thumb_url_webp = is_string($thumb_url_webp) ? $thumb_url_webp : '';
                $thumb_url_webp = reformat_image_name_new('gallery_thumb', $goods_sn, 'gallery_thumb', $goods_id, $thumb_url, 'thumb', '', '', '.webp', $img_num);
            }

            if (!$proc_thumb) {
                $thumb_url = htmlspecialchars($image_url);
                $thumb_url_webp = htmlspecialchars($image_url);
            }

            /* 重新格式化图片名称 */
            $img_url_webp = $img_url = $img_original = htmlspecialchars($image_url);
            $sql = "INSERT INTO " . $GLOBALS['ecs']->table('goods_gallery') . " (goods_id, img_url, img_desc, thumb_url, img_original,order_by,attr_value_id,alt_desc,alt_desc_en,img_url_webp,thumb_url_webp) " .
                    "VALUES ('$goods_id', '$img_url', '$img_desc', '$thumb_url', '$img_original',$order_by,'$attr_value','$alt_desc','$alt_desc_en','$img_url_webp','$thumb_url_webp')";
            $GLOBALS['db']->query($sql);

            @unlink($down_img);
        }
        $img_num = $img_num + 1;
    }
}


// 文件路径：/admin/includes/lib_goods.php
function update_goods_sn_path($goods_id, $old_sn, $new_sn) {
    $base_path = ROOT_PATH . 'images/products/';
    $old_dir = $base_path . $old_sn;
    $new_dir = $base_path . $new_sn;

    // 1. 重命名图片文件夹
    if (file_exists($old_dir)) {
        rename($old_dir, $new_dir); // 重命名目录
    }

    // 2. 更新数据库中的图片路径
	$sql = "UPDATE " . $GLOBALS['ecs']->table('goods') . "
                SET original_img = REPLACE(original_img, 'products/{$old_sn}/', 'products/{$new_sn}/'),
					goods_img_webp = REPLACE(goods_img_webp, 'products/{$old_sn}/', 'products/{$new_sn}/'),
					goods_thumb_webp = REPLACE(goods_thumb_webp, 'products/{$old_sn}/', 'products/{$new_sn}/'),
					goods_img = REPLACE(goods_img, 'products/{$old_sn}/', 'products/{$new_sn}/'),
                    goods_thumb = REPLACE(goods_thumb, 'products/{$old_sn}/', 'products/{$new_sn}/')
                WHERE goods_id = '$goods_id'";
        $GLOBALS['db']->query($sql);
	
	$sql = "UPDATE " . $GLOBALS['ecs']->table('goods_gallery') . "
                SET img_url_webp = REPLACE(img_url_webp, 'products/{$old_sn}/', 'products/{$new_sn}/'),
					img_url = REPLACE(img_url, 'products/{$old_sn}/', 'products/{$new_sn}/'),
					thumb_url_webp = REPLACE(thumb_url_webp, 'products/{$old_sn}/', 'products/{$new_sn}/'),
					thumb_url = REPLACE(thumb_url, 'products/{$old_sn}/', 'products/{$new_sn}/'),
                    img_original = REPLACE(img_original, 'products/{$old_sn}/', 'products/{$new_sn}/')
                WHERE goods_id = '$goods_id'";
        $GLOBALS['db']->query($sql);
}
/**
 * 修改商品某字段值
 * @param   string  $goods_id   商品编号，可以为多个，用 ',' 隔开
 * @param   string  $field      字段名
 * @param   string  $value      字段值
 * @return  bool
 */
function update_goods($goods_id, $field, $value,$type=0)
{
    if ($goods_id)
    {
        /* 清除缓存 */
        clear_cache_files();
       if($type == 1)
       {
        $sql = "UPDATE " . $GLOBALS['ecs']->table('goods') .
                " SET $field = $value, last_update = '". gmtime() ."' " .
                "WHERE goods_id " . db_create_in($goods_id);
       }else
       {
	       	$sql = "UPDATE " . $GLOBALS['ecs']->table('goods') .
	       	" SET $field = '$value' , last_update = '". gmtime() ."' " .
	       	"WHERE goods_id " . db_create_in($goods_id);
       }
        return $GLOBALS['db']->query($sql);
    }
    else
    {
        return false;
    }
}

/**
 * 从回收站删除多个商品
 * @param   mix     $goods_id   商品id列表：可以逗号格开，也可以是数组
 * @return  void
 */
function delete_goods($goods_id)
{
    if (empty($goods_id))
    {
        return;
    }

    /* 取得有效商品id */
    $sql = "SELECT DISTINCT goods_id FROM " . $GLOBALS['ecs']->table('goods') .
            " WHERE goods_id " . db_create_in($goods_id) . " AND is_delete = 1";
    $goods_id = $GLOBALS['db']->getCol($sql);
    if (empty($goods_id))
    {
        return;
    }

    /* 删除商品图片和轮播图片文件 */
    $sql = "SELECT goods_thumb, goods_img, original_img " .
            "FROM " . $GLOBALS['ecs']->table('goods') .
            " WHERE goods_id " . db_create_in($goods_id);
    $res = $GLOBALS['db']->query($sql);
    while ($goods = $GLOBALS['db']->fetchRow($res))
    {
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
    }

    /* 删除商品 */
    $sql = "DELETE FROM " . $GLOBALS['ecs']->table('goods') .
            " WHERE goods_id " . db_create_in($goods_id);
    $GLOBALS['db']->query($sql);

    /* 删除商品的货品记录 */
    $sql = "DELETE FROM " . $GLOBALS['ecs']->table('products') .
            " WHERE goods_id " . db_create_in($goods_id);
    $GLOBALS['db']->query($sql);

    /* 删除商品相册的图片文件 */
    $sql = "SELECT img_url, thumb_url, img_original " .
            "FROM " . $GLOBALS['ecs']->table('goods_gallery') .
            " WHERE goods_id " . db_create_in($goods_id);
    $res = $GLOBALS['db']->query($sql);
    while ($row = $GLOBALS['db']->fetchRow($res))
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

    /* 删除商品相册 */
    $sql = "DELETE FROM " . $GLOBALS['ecs']->table('goods_gallery') . " WHERE goods_id " . db_create_in($goods_id);
    $GLOBALS['db']->query($sql);

    /* 删除相关表记录 */
    $sql = "DELETE FROM " . $GLOBALS['ecs']->table('collect_goods') . " WHERE goods_id " . db_create_in($goods_id);
    $GLOBALS['db']->query($sql);
    $sql = "DELETE FROM " . $GLOBALS['ecs']->table('goods_article') . " WHERE goods_id " . db_create_in($goods_id);
    $GLOBALS['db']->query($sql);
    $sql = "DELETE FROM " . $GLOBALS['ecs']->table('goods_attr') . " WHERE goods_id " . db_create_in($goods_id);
    $GLOBALS['db']->query($sql);
    $sql = "DELETE FROM " . $GLOBALS['ecs']->table('goods_cat') . " WHERE goods_id " . db_create_in($goods_id);
    $GLOBALS['db']->query($sql);
    $sql = "DELETE FROM " . $GLOBALS['ecs']->table('member_price') . " WHERE goods_id " . db_create_in($goods_id);
    $GLOBALS['db']->query($sql);
    $sql = "DELETE FROM " . $GLOBALS['ecs']->table('group_goods') . " WHERE parent_id " . db_create_in($goods_id);
    $GLOBALS['db']->query($sql);
    $sql = "DELETE FROM " . $GLOBALS['ecs']->table('group_goods') . " WHERE goods_id " . db_create_in($goods_id);
    $GLOBALS['db']->query($sql);
    $sql = "DELETE FROM " . $GLOBALS['ecs']->table('link_goods') . " WHERE goods_id " . db_create_in($goods_id);
    $GLOBALS['db']->query($sql);
    $sql = "DELETE FROM " . $GLOBALS['ecs']->table('link_goods') . " WHERE link_goods_id " . db_create_in($goods_id);
    $GLOBALS['db']->query($sql);
    $sql = "DELETE FROM " . $GLOBALS['ecs']->table('tag') . " WHERE goods_id " . db_create_in($goods_id);
    $GLOBALS['db']->query($sql);
    $sql = "DELETE FROM " . $GLOBALS['ecs']->table('comment') . " WHERE comment_type = 0 AND id_value " . db_create_in($goods_id);
    $GLOBALS['db']->query($sql);

    /* 删除相应虚拟商品记录 */
    $sql = "DELETE FROM " . $GLOBALS['ecs']->table('virtual_card') . " WHERE goods_id " . db_create_in($goods_id);
    if (!$GLOBALS['db']->query($sql, 'SILENT') && $GLOBALS['db']->errno() != 1146)
    {
        die($GLOBALS['db']->error());
    }

    /* 清除缓存 */
    clear_cache_files();
}

/**
 * 为某商品生成唯一的货号
 * @param   int     $goods_id   商品编号
 * @return  string  唯一的货号
 */
function generate_goods_sn($goods_id)
{
    $goods_sn = $GLOBALS['_CFG']['sn_prefix'] . str_repeat('0', 6 - strlen($goods_id)) . $goods_id;

    $sql = "SELECT goods_sn FROM " . $GLOBALS['ecs']->table('goods') .
            " WHERE goods_sn LIKE '" . mysql_like_quote($goods_sn) . "%' AND goods_id <> '$goods_id' " .
            " ORDER BY LENGTH(goods_sn) DESC";
    $sn_list = $GLOBALS['db']->getCol($sql);
    if (in_array($goods_sn, $sn_list))
    {
        $max = pow(10, strlen($sn_list[0]) - strlen($goods_sn) + 1) - 1;
        $new_sn = $goods_sn . mt_rand(0, $max);
        while (in_array($new_sn, $sn_list))
        {
            $new_sn = $goods_sn . mt_rand(0, $max);
        }
        $goods_sn = $new_sn;
    }

    return $goods_sn;
}

/**
 * 为某商品生成唯一的货号
 * @param   int     $goods_id   商品编号
 *  @param   int     $country_id   商品國家
 * @return  string  唯一的货号
 */
function generate_goods_sn_code($goods_id, $suppliers_id = 0,$where = '')
{
    if($suppliers_id){
        $sql="SELECT bakcose FROM".$GLOBALS['ecs']->table('suppliers')."  WHERE suppliers_id =".$suppliers_id;
        $bakcose=$GLOBALS['db']->getOne($sql);
    }else{
        $sql="SELECT c.bakcose FROM " . $GLOBALS['ecs']->table('suppliers') . " AS c, " .
            $GLOBALS['ecs']->table('goods') . " AS g " .
            "WHERE g.goods_id = '$goods_id' " .
            "AND c.suppliers_id = g.suppliers_id ";
        $bakcose=$GLOBALS['db']->getOne($sql);
    }

    $sql="select product_id from ".$GLOBALS['ecs']->table('products')."where goods_id =".$goods_id;
    if(!empty($where)){
        $sql.= $where;
    }
    $sql.=" order by product_id desc LIMIT 0 , 1";
    $product_id=$GLOBALS['db']->getOne($sql);
    if($product_id){
        $sn=$product_id;
    }else{
        $sn=$goods_id;
    }
    if($suppliers_id){
        $goods_sn=$bakcose. $goods_id;
    }else{
        $goods_sn=$bakcose.$sn;
    }

    return $goods_sn;
}

/**
 * 取得「純數字」條碼前綴 8 位（供 13 位全數字條碼使用）
 * 格式：國家ID(3位) + 企業碼(1位) + 供應商ID(4位)，全部為數字
 * @param   int     $country_id    國家 id
 * @param   int     $suppliers_id  供應商 id
 * @return  string  8 位數字字串
 */
function get_barcode_prefix_numeric($country_id, $suppliers_id) {
    $country_id   = intval($country_id);
    $suppliers_id = intval($suppliers_id);
    $ent_code     = isset($GLOBALS['_CFG']['ent_code']) ? trim($GLOBALS['_CFG']['ent_code']) : '0';
    $ent_digit    = (strlen($ent_code) > 0 && is_numeric($ent_code)) ? substr($ent_code, -1) : '0';
    return sprintf('%03d%01d%04d', $country_id, (int)$ent_digit, $suppliers_id);
}

/**
 * 为某商品生成唯一的条码（13 位純數字）
 * @param   int     $goods_id   商品编号
 * @return  string|false  唯一的条码或 false
 */
function generate_code($goods_id){
    $goods_id = intval($goods_id);
    if ($goods_id <= 0) return false;
    $sql = "SELECT g.country_id, g.suppliers_id FROM " . $GLOBALS['ecs']->table('goods') . " AS g WHERE g.goods_id = '" . $goods_id . "'";
    $re = $GLOBALS['db']->getRow($sql);
    if (empty($re) || empty($re['suppliers_id']) || empty($re['country_id'])) {
        return false;
    }
    $sn = get_barcode_prefix_numeric($re['country_id'], $re['suppliers_id']);
    $sql = "SELECT product_sn_code FROM " . $GLOBALS['ecs']->table('products') . " WHERE product_sn_code LIKE '" . $GLOBALS['db']->escape_string($sn) . "%' AND product_sn_code REGEXP '^[0-9]{13}$' ORDER BY product_id DESC LIMIT 1";
    $re = $GLOBALS['db']->getRow($sql);
    if (!$re || strlen($re['product_sn_code']) < 12) {
        $cn = '0000';
    } else {
        $an = (int)substr($re['product_sn_code'], 8, 4);
        $cn = (string)($an + 1);
        $cn = str_repeat('0', 4 - strlen($cn)) . $cn;
    }
    $n = getCheckCode($sn . $cn);
    return $sn . $cn . $n;
}

/**
 * 级联修改货品号条码
 * @param   int     $goods_id   商品编号
 *  @param   int     $suppliers_id   供货商ID
 * @param   int     $country_id   国家ID
 * @return  string  唯一的货号
 */

function generate_all_code($goods_id,$suppliers_id,$country_id){

    /*$sql = "select * from ".$GLOBALS['ecs']->table('products')." where goods_id = ".$goods_id." group by goods_attr ";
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
    }*/
    
    // 強制轉成整數，避免出現「suppliers_id = 」這種空條件 SQL
    $goods_id     = intval($goods_id);
    $suppliers_id = intval($suppliers_id);
    $country_id   = intval($country_id);

    // 任何一個關鍵 ID 不合法就不繼續，直接結束
    if ($goods_id <= 0 || $suppliers_id <= 0 || $country_id <= 0) {
        return null;
    }

    // 純數字前綴 8 位：國家ID(3) + 企業碼(1) + 供應商ID(4)
    $sn = get_barcode_prefix_numeric($country_id, $suppliers_id);

    $sql = "SELECT product_sn_code FROM " . $GLOBALS['ecs']->table('products') . " WHERE product_sn_code LIKE '" . $GLOBALS['db']->escape_string($sn) . "%' AND product_sn_code REGEXP '^[0-9]{13}$' ORDER BY product_id DESC LIMIT 1";
    $re = $GLOBALS['db']->getRow($sql);

    if(!$re){
        $cn=0;
    }else{
        $an=(int)substr($re['product_sn_code'],8, 4);
        $cn=$an+1;

    }

    // 條碼為空：NULL、空字串、或僅空白（與貨品列表顯示一致，每種規格組合一個獨立條碼）
    $sql = "SELECT product_sn FROM " . $GLOBALS['ecs']->table('products') . " WHERE goods_id = " . $goods_id . " AND (product_sn_code = '' OR product_sn_code IS NULL OR TRIM(IFNULL(product_sn_code,'')) = '') GROUP BY product_sn ORDER BY MIN(product_id)";

    $res=$GLOBALS['db']->getAll($sql);

    foreach($res as $k=>$value){
        $s=$k;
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
        $sql="update ".$GLOBALS['ecs']->table('products')." set product_sn_code ='".$code."' where product_sn ='".$value['product_sn']."'";
        $GLOBALS['db']->query($sql);

    }
    backup_product($goods_id);
    //die();
    return true;
}

/**
 * 备份货品表
 * @param   string     $code   條碼
 * @return  string  唯一的货号
 */
function backup_product($goods_id){
    $sql="select * from ".$GLOBALS['ecs']->table('products')." where goods_id = ".$goods_id." group by product_sn order by product_id";
    $list = $GLOBALS['db']->getAll($sql);
    foreach($list as $value){
        $sql="select * from ".$GLOBALS['ecs']->table('products')." where goods_id = ".$goods_id." and goods_attr = '".$value['goods_attr']."'";
        $ap = $GLOBALS['db']->getAll($sql);
        $ap_list=array();
        foreach($ap as $vap){
            $ap_list[$vap['areaid']]=$vap['product_id'];
        }
        $ap_value=serialize($ap_list);
        $sql="select * from ".$GLOBALS['ecs']->table('product_code')." where goods_id = ".$goods_id." and goods_attr = '".$value['goods_attr']."'";
        $res = $GLOBALS['db']->getRow($sql);
        if(empty($res)){
            $sql2 = "INSERT INTO " . $GLOBALS['ecs']->table('product_code') . " (goods_id, product_sn,product_sn_code,goods_attr,areaid_product_id) ".
                " VALUES ('" . $goods_id . "', '".$value['product_sn']."','".$value['product_sn_code']."','".$value['goods_attr']."','".$ap_value."')";
            $GLOBALS['db']->query($sql2);
        }else{
            $a = unserialize($res['areaid_product_id']);
            if(count($ap_list)>count($a)){
                $sql="UPDATE ".$GLOBALS['ecs']->table('product_code')." SET areaid_product_id ='".$ap_value."'  where id =".$res['id'];
                $GLOBALS['db']->query($sql);
            }
        }
    }
}

/**
 * 生成條形碼最後一位數
 * @param   string     $code   條碼
 * @return  string  唯一的货号
 */
function getCheckCode($code){
    $checkCode = -1;
    if($code == null ){
        return -2;
    }
    else if (1!=1)//!Regex.IsMatch(code, "^[0-9]*$"))
    {
        $checkCode = -1;
    }
    else
    {
        try
        {
            $evensum = 0; //偶数位的和
            $oddsum = 0;  //奇数位的和
            $evensum += (int)(substr($code,11, 1));

            $evensum += (int)(substr($code,9, 1));

            $evensum += (int)(substr($code,7, 1));

            $evensum += (int)(substr($code,5, 1));

            $evensum += (int)(substr($code,3, 1));

            $evensum += (int)(substr($code,1, 1));

            $evensum *= 3;
            $oddsum += (int)(substr($code,10, 1));
            $oddsum += (int)(substr($code,8, 1));
            $oddsum += (int)(substr($code,6, 1));
            $oddsum += (int)(substr($code,4, 1));
            $oddsum += (int)(substr($code,2, 1));
            $oddsum += (int)(substr($code,0, 1));


            $sum = $evensum + $oddsum;
            //var_dump($sum);
            $ck = 0;

            if ($sum % 10 == 0)
            {
                $ck = $sum;
            }
            else
            {

                $ck = ((floor($sum / 10)) + 1) * 10;
            }

            $checkCode = $ck - $sum;
        }catch(Exception $e)
        { }
    }
    return (int)$checkCode;
}

/**
 * 商品货号是否重复
 *
 * @param   string     $goods_sn        商品货号；请在传入本参数前对本参数进行SQl脚本过滤
 * @param   int        $goods_id        商品id；默认值为：0，没有商品id
 * @return  bool                        true，重复；false，不重复
 */
function check_goods_sn_exist($goods_sn, $goods_id = 0)
{
    $goods_sn = trim($goods_sn);
    $goods_id = intval($goods_id);
    if (strlen($goods_sn) == 0)
    {
        return true;    //重复
    }

    if (empty($goods_id))
    {
        $sql = "SELECT goods_id FROM " . $GLOBALS['ecs']->table('goods') ."
                WHERE goods_sn = '$goods_sn'";
    }
    else
    {
        $sql = "SELECT goods_id FROM " . $GLOBALS['ecs']->table('goods') ."
                WHERE goods_sn = '$goods_sn'
                AND goods_id <> '$goods_id'";
    }

    $res = $GLOBALS['db']->getOne($sql);

    if (empty($res))
    {
        return false;    //不重复
    }
    else
    {
        return true;    //重复
    }

}

/**
 * 取得通用属性和某分类的属性，以及某商品的属性值
 * @param   int     $cat_id     分类编号
 * @param   int     $goods_id   商品编号
 * @return  array   规格与属性列表
 */
function get_attr_list($cat_id, $goods_id = 0)
{
    if (empty($cat_id))
    {
        return array();
    }

    // 查询属性值及商品的属性值
    $sql = "SELECT a.attr_id, a.attr_name,a.attr_name_en, a.attr_input_type, a.attr_type, a.attr_values,a.attr_values_en, v.goods_attr_id, v.attr_value,v.attr_value_en, v.attr_price, v.order_by_id, v.attr_desc ".
            "FROM " .$GLOBALS['ecs']->table('attribute'). " AS a ".
            "LEFT JOIN " .$GLOBALS['ecs']->table('goods_attr'). " AS v ".
            "ON v.attr_id = a.attr_id AND v.goods_id = '$goods_id' ".
            "WHERE a.cat_id = " . intval($cat_id) ." OR a.cat_id = 0 ".
            "ORDER BY a.sort_order, a.attr_type, a.attr_id, v.attr_price, v.goods_attr_id";

    $row = $GLOBALS['db']->GetAll($sql);

    return $row;
}

/**
 * 取得通用属性和某分类的属性，以及某商品的属性值
 * @param   int     $cat_id     分类编号
 * @param   int     $goods_id   商品编号
 * @return  array   规格与属性列表
 */
function get_attr_search_list($cat_id, $goods_id = 0)
{
    if (empty($cat_id))
    {
        return array();
    }

    // 查询属性值及商品的属性值
    $sql = "SELECT a.attr_id, a.attr_name, a.attr_input_type, a.attr_type, a.attr_values, v.goods_attr_id, v.attr_value, v.attr_price, v.order_by_id ".
            "FROM " .$GLOBALS['ecs']->table('attribute_search'). " AS a ".
            "LEFT JOIN " .$GLOBALS['ecs']->table('goods_attr_search'). " AS v ".
            "ON v.attr_id = a.attr_id AND v.goods_id = '$goods_id' ".
            "WHERE a.cat_id = " . intval($cat_id) ." OR a.cat_id = 0 ".
            "ORDER BY a.sort_order, a.attr_type, a.attr_id, v.attr_price, v.goods_attr_id";

    $row = $GLOBALS['db']->GetAll($sql);

    return $row;
}

/**
 * 取得通用属性和某分类的属性，以及某商品的属性值
 * @param   int     $cat_id     分类编号
 * @param   int     $goods_id   商品编号
 * @return  array   规格与属性列表
 */
function get_attr_list_s($cat_id, $goods_id = 0)
{
	if (empty($cat_id))
	{
		return array();
	}

	// 查询属性值及商品的属性值
	$sql = "SELECT a.attr_id, a.attr_name, a.attr_input_type, a.attr_type, a.attr_values, v.goods_attr_id, v.attr_value, v.attr_price ".
			"FROM " .$GLOBALS['ecs']->table('attribute'). " AS a ".
			"LEFT JOIN " .$GLOBALS['ecs']->table('goods_attr'). " AS v ".
			"ON v.attr_id = a.attr_id AND v.goods_id = '$goods_id' ".
			"WHERE a.attr_type=1 and a.cat_id = " . intval($cat_id) ." OR a.cat_id = 0 ".
			"ORDER BY a.sort_order, a.attr_type, a.attr_id, v.attr_price, v.goods_attr_id";

	$row = $GLOBALS['db']->GetAll($sql);

	return $row;
}
/**
 * 获取商品类型中包含规格的类型列表
 *
 * @access  public
 * @return  array
 */
function get_goods_type_specifications()
{
    // 查询
    $sql = "SELECT DISTINCT cat_id
            FROM " .$GLOBALS['ecs']->table('attribute'). "
            WHERE attr_type = 1";
    $row = $GLOBALS['db']->GetAll($sql);

    $return_arr = array();
    if (!empty($row))
    {
        foreach ($row as $value)
        {
            $return_arr[$value['cat_id']] = $value['cat_id'];
        }
    }
    return $return_arr;
}

/**
 * 根据属性数组创建属性的表单
 *
 * @access  public
 * @param   int     $cat_id     分类编号
 * @param   int     $goods_id   商品编号
 * @return  string
 */
/**
 * 根据属性数组创建属性的表单（新增）
 *
 * @access  public
 * @param   int     $cat_id     分类编号
 * @param   int     $goods_id   商品编号
 * @return  string
 */
/**
 * 根据属性数组创建属性的表单（新增）
 *
 * @access  public
 * @param   int     $cat_id     分类编号
 * @param   int     $goods_id   商品编号
 * @return  string
 */
function build_attr_html($cat_id, $goods_id = 0)
{
    $attr = get_attr_list($cat_id, $goods_id);
    $html = '<table width="100%" id="attrTable" >';
    $spec = 0;
    $attr_add = 0;

    $sql = " select count(*) from ".$GLOBALS['ecs']->table('products')." where goods_id = ".$goods_id;
    if($GLOBALS['db']->getOne($sql)){
        $attr_add = 1;
    }

    // 用于生成下拉框唯一ID的索引
    $attr_index = 0;

    foreach ($attr AS $key => $val)
    {
        $html .= "<tr><td class='label'>";
        if ($val['attr_type'] == 1 || $val['attr_type'] == 2)
        {
            $html .= ($spec != $val['attr_id']) ?
                "<a href='javascript:;' onclick='addSpec(this)'>[+]</a>" :
                "<a href='javascript:;' onclick='removeSpec(this)'>[-]</a>";
            $spec = $val['attr_id'];
        }

        $html .= "$val[attr_name]</td><td><input type='hidden' name='attr_id_list[]' value='$val[attr_id]' />";

        $re_ids = '';

        if ($val['attr_input_type'] == 0)
        {
            if(!empty($val['attr_value'])){
                $re_ids = 'readonly';
            }
            $html .= '<input name="attr_value_list[]" type="text" '.$re_ids.' value="' .htmlspecialchars($val['attr_value']). '"  size="20" />';
            $html .= $val['attr_name_en'].'(英文)'.'<input name="attr_value_list_en[]" type="text" '.$re_ids.' value="' .htmlspecialchars($val['attr_value_en']). '"  size="20" />';
        }
        elseif ($val['attr_input_type'] == 2)
        {
            if(!empty($val['attr_value'])){
                $re_ids = 'disabled';
            }
            $html .= '<textarea name="attr_value_list[]"  rows="3" cols="40" '.$re_ids.'>' .htmlspecialchars($val['attr_value']). '</textarea>';
            $html .= $val['attr_name_en'].'(英文)'.'<textarea name="attr_value_list_en[]"  rows="3" cols="40" '.$re_ids.'>' .htmlspecialchars($val['attr_value_en']). '</textarea>';
        }
        else
        {
            if(!empty($val['attr_value'])){
                $re_ids = 'disabled';
            }
            
            // 生成唯一ID，用于双向联动
            $cn_select_id = "attr_cn_".$val['attr_id']."_".$attr_index;
            $en_select_id = "attr_en_".$val['attr_id']."_".$attr_index;
            
            // 中文下拉框：添加ID + 双向联动事件（传英文ID）
            $html .= '<select name="attr_value_list[]" id="'.$cn_select_id.'" '.$re_ids.' onchange="syncAttrIndex(this, \''.$en_select_id.'\', \'cn2en\')">';
            $html .= '<option value="">' .$GLOBALS['_LANG']['select_please']. '</option>';

            $attr_values = explode("\n", $val['attr_values']);
            foreach ($attr_values AS $opt)
            {
                $opt    = trim(htmlspecialchars($opt));
                $html   .= ($val['attr_value'] != $opt) ?
                    '<option value="' . $opt . '">' . $opt . '</option>' :
                    '<option value="' . $opt . '" selected="selected">' . $opt . '</option>';
            }
            $html .= '</select> ';

            // 英文下拉框：添加ID + 双向联动事件（传中文ID）
            $html .= $val['attr_name_en'].'(英文)'.'<select name="attr_value_list_en[]" id="'.$en_select_id.'" '.$re_ids.' onchange="syncAttrIndex(this, \''.$cn_select_id.'\', \'en2cn\')">';
            $html .= '<option value="">' .$GLOBALS['_LANG']['select_please']. '</option>';

            $attr_values_en = explode("\n", $val['attr_values_en']);
            foreach ($attr_values_en AS $opts)
            {
                $opts    = trim(htmlspecialchars($opts));
                $html   .= ($val['attr_value_en'] != $opts) ?
                    '<option value="' . $opts . '">' . $opts . '</option>' :
                    '<option value="' . $opts . '" selected="selected">' . $opts . '</option>';
            }
            $html .= '</select> ';
            
            // 索引自增，确保ID唯一
            $attr_index++;
        }

        $html .= ($val['attr_type'] == 1 || $val['attr_type'] == 2) ?
            $GLOBALS['_LANG']['spec_price'].' <input type="text" name="attr_price_list[]" value="' . $val['attr_price'] . '" size="5" maxlength="10" />' :
            ' <input type="hidden" name="attr_price_list[]" value="0" />';
        $html .= ($val['attr_type'] == 1 || $val['attr_type'] == 2) ?
            '屬性排序 <input type="text" name="attr_by_list[]" value="' . $val['order_by_id'] . '" size="5" maxlength="10" />' :
            ' <input type="hidden" name="attr_by_list[]" value="0" />';
        $html .= ($val['attr_type'] == 1 || $val['attr_type'] == 2) ?
            '屬性描述 <input type="text" name="attr_desc[]" value="' . $val['attr_desc'] . '" size="20"  />' :
            ' <input type="hidden" name="attr_desc[]" value="" />';
        if($attr_add){
            if($val['attr_type'] == 1 || $val['attr_type'] == 2){
                if(empty($val['goods_attr_id'])){
                    $html .= '&nbsp;&nbsp;<select name="va[]" id="va" style="display: none;">';
                    $html .= '<option value="0" selected>請選擇一個作爲默認組合</option><option value="1">默認</option>';
                    $html .= '</select> ';
                }else{
                    $html .= "<input name='va[]' type='hidden' value='0'> ";
                }
            }else{
                $html .= "<input name='va[]' type='hidden' value='0'> ";
            }
        }

        $html .= '</td></tr>';
    }

    $html .= '</table>';
    
    // 双向联动核心JS
    $html .= '<script type="text/javascript">
    /**
     * 双向同步中英文属性选择（新增场景）
     * @param {HTMLElement} triggerSelect 触发选择的下拉框
     * @param {string} targetSelectId 目标下拉框ID
     * @param {string} type 联动类型：cn2en（中文→英文）/ en2cn（英文→中文）
     */
    function syncAttrIndex(triggerSelect, targetSelectId, type) {
        var targetSelect = document.getElementById(targetSelectId);
        if (!targetSelect) return;
        
        // 核心：直接同步选中索引（中英文选项顺序一致）
        targetSelect.selectedIndex = triggerSelect.selectedIndex;
    }
    </script>';

    return $html;
}
function build_attr_html_bak($cat_id, $goods_id = 0)
{
    $attr = get_attr_list($cat_id, $goods_id);
    $html = '<table width="100%" id="attrTable" >';
    $spec = 0;
    $attr_add = 0;

    $sql = " select count(*) from ".$GLOBALS['ecs']->table('products')." where goods_id = ".$goods_id;
    if($GLOBALS['db']->getOne($sql)){
        $attr_add = 1;
    }

    foreach ($attr AS $key => $val)
    {
        $html .= "<tr><td class='label'>";
        if ($val['attr_type'] == 1 || $val['attr_type'] == 2)
        {
            $html .= ($spec != $val['attr_id']) ?
                "<a href='javascript:;' onclick='addSpec(this)'>[+]</a>" :
                "<a href='javascript:;' onclick='removeSpec(this)'>[-]</a>";
            $spec = $val['attr_id'];
        }

        $html .= "$val[attr_name]</td><td><input type='hidden' name='attr_id_list[]' value='$val[attr_id]' />";

        $re_ids = '';

        if ($val['attr_input_type'] == 0)
        {
            if(!empty($val['attr_value'])){
                $re_ids = 'readonly';
            }
            $html .= '<input name="attr_value_list[]" type="text" '.$re_ids.' value="' .htmlspecialchars($val['attr_value']). '"  size="20" />';
            $html .= $val['attr_name_en'].'(英文)'.'<input name="attr_value_list_en[]" type="text" '.$re_ids.' value="' .htmlspecialchars($val['attr_value_en']). '"  size="20" />';
        }
        elseif ($val['attr_input_type'] == 2)
        {
            if(!empty($val['attr_value'])){
                $re_ids = 'disabled';
            }
            $html .= '<textarea name="attr_value_list[]"  rows="3" cols="40" '.$re_ids.'>' .htmlspecialchars($val['attr_value']). '</textarea>';
            $html .= $val['attr_name_en'].'(英文)'.'<textarea name="attr_value_list_en[]"  rows="3" cols="40" '.$re_ids.'>' .htmlspecialchars($val['attr_value_en']). '</textarea>';
        }
        else
        {
            if(!empty($val['attr_value'])){
                $re_ids = 'disabled';
            }
            $html .= '<select name="attr_value_list[]" '.$re_ids.'>';
            $html .= '<option value="">' .$GLOBALS['_LANG']['select_please']. '</option>';

            $attr_values = explode("\n", $val['attr_values']);

            foreach ($attr_values AS $opt)
            {
                $opt    = trim(htmlspecialchars($opt));

                $html   .= ($val['attr_value'] != $opt) ?
                    '<option value="' . $opt . '">' . $opt . '</option>' :
                    '<option value="' . $opt . '" selected="selected">' . $opt . '</option>';
            }
            $html .= '</select> ';

            $html .= $val['attr_name_en'].'(英文)'.'<select name="attr_value_list_en[]" '.$re_ids.'>';
            $html .= '<option value="">' .$GLOBALS['_LANG']['select_please']. '</option>';

            $attr_values_en = explode("\n", $val['attr_values_en']);

            foreach ($attr_values_en AS $opts)
            {
                $opts    = trim(htmlspecialchars($opts));

                $html   .= ($val['attr_value_en'] != $opts) ?
                    '<option value="' . $opts . '">' . $opts . '</option>' :
                    '<option value="' . $opts . '" selected="selected">' . $opts . '</option>';
            }
            $html .= '</select> ';
        }

        $html .= ($val['attr_type'] == 1 || $val['attr_type'] == 2) ?
            $GLOBALS['_LANG']['spec_price'].' <input type="text" name="attr_price_list[]" value="' . $val['attr_price'] . '" size="5" maxlength="10" />' :
            ' <input type="hidden" name="attr_price_list[]" value="0" />';
        $html .= ($val['attr_type'] == 1 || $val['attr_type'] == 2) ?
            '屬性排序 <input type="text" name="attr_by_list[]" value="' . $val['order_by_id'] . '" size="5" maxlength="10" />' :
            ' <input type="hidden" name="attr_by_list[]" value="0" />';
        $html .= ($val['attr_type'] == 1 || $val['attr_type'] == 2) ?
            '屬性描述 <input type="text" name="attr_desc[]" value="' . $val['attr_desc'] . '" size="20"  />' :
            ' <input type="hidden" name="attr_desc[]" value="" />';
        if($attr_add){
            if($val['attr_type'] == 1 || $val['attr_type'] == 2){
                if(empty($val['goods_attr_id'])){
                    $html .= '&nbsp;&nbsp;<select name="va[]" id="va" style="display: none;">';
                    $html .= '<option value="0" selected>請選擇一個作爲默認組合</option><option value="1">默認</option>';
                    $html .= '</select> ';
                }else{
                    $html .= "<input name='va[]' type='hidden' value='0'> ";
                }
            }else{
                $html .= "<input name='va[]' type='hidden' value='0'> ";
            }
        }

        $html .= '</td></tr>';
    }

    $html .= '</table>';

    return $html;
}

/**
 * 根据属性数组创建属性的表单
 *
 * @access  public
 * @param   int     $cat_id     分类编号
 * @param   int     $goods_id   商品编号
 * @return  string
 */
function build_attr_search_html($cat_id, $goods_id = 0)
{
    $attr = get_attr_search_list($cat_id, $goods_id);
    $html = '<table width="100%" id="attrTable_s" >';
    $spec = 0;
    $attr_add = 0;

    $sql = " select count(*) from ".$GLOBALS['ecs']->table('products')." where goods_id = ".$goods_id;
    if($GLOBALS['db']->getOne($sql)){
        $attr_add = 1;
    }

    foreach ($attr AS $key => $val)
    {
        $show_id = 'show_'. $key;
        $show_ids = '"show_'. $key.'"';
        $html .= "<tr><td class='label'>";
        if ($val['attr_type'] == 1 || $val['attr_type'] == 2)
        {
            //[+]
            if($spec != $val['attr_id']){
                //input 或 checkbox
                if($val['attr_input_type'] == 0 || $val['attr_input_type'] == 2){
                    $html .= "<a href='javascript:;' onclick='addSpec_s(this)'>[+]</a>" ;
                }
                //select
                else{
                    //出现过
					
					
                    if(isset($attr[$key]['attr_id'])&&isset($attr[$key+1]['attr_id'])&&$attr[$key]['attr_id'] == $attr[$key+1]['attr_id']){
                        $html .="<a href='javascript:;' onclick='addSpec_s(this)'>[+]</a>";
                    }
                    //没出现过
                    else{
                        $html .="<a href='javascript:;' onclick='allSpec_s(this,".$show_ids .")'>[全部]</a><a href='javascript:;' onclick='addSpec_s(this)'>[+]</a>";
                    }
                }        
            }
            //[-]
            else{
                $html .= "<a href='javascript:;' onclick='removeSpec_s(this)'>[-]</a>";
            }
        }

        $spec = $val['attr_id'];

        $html .= "$val[attr_name]</td><td><input type='hidden' name='attr_id_search_list[]' value='$val[attr_id]' />";

        $re_ids = '';

        if ($val['attr_input_type'] == 0)
        {
            if(!empty($val['attr_value'])){
                $re_ids = 'readonly';
            }
            $html .= '<input name="attr_value_search_list[]" type="text" '.$re_ids.' value="' .htmlspecialchars($val['attr_value']). '"  size="40" />';
        }
        elseif ($val['attr_input_type'] == 2)
        {
            if(!empty($val['attr_value'])){
                $re_ids = 'disabled';
            }
            $html .= '<textarea name="attr_value_search_list[]"  rows="3" cols="40" '.$re_ids.'>' .htmlspecialchars($val['attr_value']). '</textarea>';
        }
        else
        {
            $html .= '<select name="attr_value_search_list[]" id="'.$show_id .'">';          
            $html .= '<option value="">' .$GLOBALS['_LANG']['select_please']. '</option>';

            $attr_values = explode("\n", $val['attr_values']);

            foreach ($attr_values AS $opt)
            {
                $opt    = trim(htmlspecialchars($opt));

                $html   .= ($val['attr_value'] != $opt) ?
                    '<option value="' . $opt . '">' . $opt . '</option>' :
                    '<option value="' . $opt . '" selected="selected">' . $opt . '</option>';
            }
            $html .= '</select> ';
        }

        $html .= ($val['attr_type'] == 1 || $val['attr_type'] == 2) ?
            '屬性排序 <input type="text" name="attr_by_search_list[]" value="' . $val['order_by_id'] . '" size="5" maxlength="10" />' :
            ' <input type="hidden" name="attr_by_search_list[]" value="0" />';

        $html .= '</td></tr>';
    }

    $html .= '</table>';

    return $html;
}

/**
 * 根据属性数组创建属性的表单 long 用于属性修改
 *
 * @access  public
 * @param   int     $cat_id     分类编号
 * @param   int     $goods_id   商品编号
 * @return  string
 */
 /**
 * 根据属性数组创建属性的表单（编辑）
 *
 * @access  public
 * @param   int     $cat_id     分类编号
 * @param   int     $goods_id   商品编号
 * @return  string
 */
/**
 * 根据属性数组创建属性的表单（编辑）
 *
 * @access  public
 * @param   int     $cat_id     分类编号
 * @param   int     $goods_id   商品编号
 * @return  string
 */
function build_attr_html_edit($cat_id, $goods_id = 0)
{
    $attr = get_attr_list($cat_id, $goods_id);
    $html = '<table width="100%" id="attrTable">';
    $spec = 0;
    $attr_add = 0;

    $sql = " select count(*) from ".$GLOBALS['ecs']->table('products')." where goods_id = ".$goods_id;
    if($GLOBALS['db']->getOne($sql)){
        $attr_add = 1;
    }

    // 用于生成下拉框唯一ID的索引
    $edit_attr_index = 0;

    foreach ($attr AS $key => $val)
    {
        if(!empty($val['attr_value'])) {

            $html .= "<tr><td class='label'>$val[attr_name]</td><td>";

            if ($val['attr_input_type'] == 0) {
                $html .= '<input name="edit_attr_value_list[]" type="text" value="' . htmlspecialchars($val['attr_value']) . '" size="40" />';
                $html .= $val['attr_name_en'].'(英文)'.'<input name="edit_attr_value_list_en[]" type="text"  value="' .htmlspecialchars($val['attr_value_en']). '"  size="20" />';
            } elseif ($val['attr_input_type'] == 2) {
                $html .= '<textarea name="edit_attr_value_list[]" rows="3" cols="40">' . htmlspecialchars($val['attr_value']) . '</textarea>';
                $html .= $val['attr_name_en'].'(英文)'.'<textarea name="edit_attr_value_list_en[]" >' .htmlspecialchars($val['attr_value_en']). '</textarea>';
            } else {
                // 生成唯一ID，用于双向联动
                $edit_cn_select_id = "edit_attr_cn_".$val['attr_id']."_".$edit_attr_index;
                $edit_en_select_id = "edit_attr_en_".$val['attr_id']."_".$edit_attr_index;
                
                // 中文下拉框：添加ID + 双向联动事件
                $html .= '<select name="edit_attr_value_list[]" id="'.$edit_cn_select_id.'" onchange="syncEditAttrIndex(this, \''.$edit_en_select_id.'\', \'cn2en\')">';
                $html .= '<option value="">' . $GLOBALS['_LANG']['select_please'] . '</option>';

                $attr_values = explode("\n", $val['attr_values']);
                foreach ($attr_values AS $opt) {
                    $opt = trim(htmlspecialchars($opt));
                    $html .= ($val['attr_value'] != $opt) ?
                        '<option value="' . $opt . '">' . $opt . '</option>' :
                        '<option value="' . $opt . '" selected="selected">' . $opt . '</option>';
                }
                $html .= '</select> ';

                // 英文下拉框：添加ID + 双向联动事件
                $html .= $val['attr_name_en'].'(英文)'.'<select name="edit_attr_value_list_en[]" id="'.$edit_en_select_id.'" onchange="syncEditAttrIndex(this, \''.$edit_cn_select_id.'\', \'en2cn\')">';
                $html .= '<option value="">' . $GLOBALS['_LANG']['select_please'] . '</option>';

                $attr_values_en = explode("\n", $val['attr_values_en']);
                foreach ($attr_values_en AS $opts) {
                    $opts = trim(htmlspecialchars($opts));
                    $html .= ($val['attr_value_en'] != $opts) ?
                        '<option value="' . $opts . '">' . $opts . '</option>' :
                        '<option value="' . $opts . '" selected="selected">' . $opts . '</option>';
                }
                $html .= '</select> ';
                
                // 索引自增
                $edit_attr_index++;
            }
            $html .= '<input name="edit_attr_value_id[]" type="hidden" value="'.$val['goods_attr_id'].'" />';
            $html .= '</td></tr>';
        }
    }

    $html .= '</table>';
    
    // 编辑场景双向联动JS
    $html .= '<script type="text/javascript">
    /**
     * 双向同步中英文属性选择（编辑场景）
     * @param {HTMLElement} triggerSelect 触发选择的下拉框
     * @param {string} targetSelectId 目标下拉框ID
     * @param {string} type 联动类型：cn2en（中文→英文）/ en2cn（英文→中文）
     */
    function syncEditAttrIndex(triggerSelect, targetSelectId, type) {
        var targetSelect = document.getElementById(targetSelectId);
        if (!targetSelect) return;
        
        // 核心：直接同步选中索引（中英文选项顺序一致）
        targetSelect.selectedIndex = triggerSelect.selectedIndex;
    }
    </script>';

    return $html;
}
function build_attr_html_edit_bak($cat_id, $goods_id = 0)
{
    $attr = get_attr_list($cat_id, $goods_id);
    $html = '<table width="100%" id="attrTable">';
    $spec = 0;
    $attr_add = 0;

    $sql = " select count(*) from ".$GLOBALS['ecs']->table('products')." where goods_id = ".$goods_id;
    if($GLOBALS['db']->getOne($sql)){
        $attr_add = 1;
    }

    foreach ($attr AS $key => $val)
    {
        if(!empty($val['attr_value'])) {

            $html .= "<tr><td class='label'>$val[attr_name]</td><td>";

            if ($val['attr_input_type'] == 0) {
                $html .= '<input name="edit_attr_value_list[]" type="text" value="' . htmlspecialchars($val['attr_value']) . '" size="40" />';
                $html .= $val['attr_name_en'].'(英文)'.'<input name="edit_attr_value_list_en[]" type="text"  value="' .htmlspecialchars($val['attr_value_en']). '"  size="20" />';
            } elseif ($val['attr_input_type'] == 2) {
                $html .= '<textarea name="edit_attr_value_list[]" rows="3" cols="40">' . htmlspecialchars($val['attr_value']) . '</textarea>';
                $html .= $val['attr_name_en'].'(英文)'.'<textarea name="edit_attr_value_list_en[]" >' .htmlspecialchars($val['attr_value_en']). '</textarea>';
            } else {
                $html .= '<select name="edit_attr_value_list[]">';
                $html .= '<option value="">' . $GLOBALS['_LANG']['select_please'] . '</option>';

                $attr_values = explode("\n", $val['attr_values']);

                foreach ($attr_values AS $opt) {
                    $opt = trim(htmlspecialchars($opt));

                    $html .= ($val['attr_value'] != $opt) ?
                        '<option value="' . $opt . '">' . $opt . '</option>' :
                        '<option value="' . $opt . '" selected="selected">' . $opt . '</option>';
                }
                $html .= '</select> ';

                $html .= $val['attr_name_en'].'(英文)'.'<select name="edit_attr_value_list_en[]">';
                $html .= '<option value="">' . $GLOBALS['_LANG']['select_please'] . '</option>';

                $attr_values_en = explode("\n", $val['attr_values_en']);

                foreach ($attr_values_en AS $opts) {
                    $opts = trim(htmlspecialchars($opts));

                    $html .= ($val['attr_value_en'] != $opts) ?
                        '<option value="' . $opts . '">' . $opts . '</option>' :
                        '<option value="' . $opts . '" selected="selected">' . $opts . '</option>';
                }
                $html .= '</select> ';
            }
            $html .= '<input name="edit_attr_value_id[]" type="hidden" value="'.$val['goods_attr_id'].'" />';

            $html .= '</td></tr>';
        }

    }

    $html .= '</table>';

    return $html;
}

/**
 * 获得指定商品相关的商品
 *
 * @access  public
 * @param   integer $goods_id
 * @return  array
 */
function get_linked_goods($goods_id)
{
    $sql = "SELECT lg.link_goods_id AS goods_id, g.goods_name, lg.is_double " .
            "FROM " . $GLOBALS['ecs']->table('link_goods') . " AS lg, " .
                $GLOBALS['ecs']->table('goods') . " AS g " .
            "WHERE lg.goods_id = '$goods_id' " .
            "AND lg.link_goods_id = g.goods_id ";
    if ($goods_id == 0)
    {
        $sql .= " AND lg.admin_id = '$_SESSION[admin_id]'";
    }
    $row = $GLOBALS['db']->getAll($sql);

    foreach ($row AS $key => $val)
    {
        $linked_type = $val['is_double'] == 0 ? $GLOBALS['_LANG']['single'] : $GLOBALS['_LANG']['double'];

        $row[$key]['goods_name'] = $val['goods_name'] . " -- [$linked_type]";

        unset($row[$key]['is_double']);
    }

    return $row;
}

/**
 * 获得指定商品的配件
 *
 * @access  public
 * @param   integer $goods_id
 * @return  array
 */
function get_group_goods($goods_id)
{
    $sql = "SELECT gg.goods_id, CONCAT(g.goods_name, ' -- [', gg.goods_price, ']') AS goods_name , g.goods_name as name, gg.goods_price " .
            "FROM " . $GLOBALS['ecs']->table('group_goods') . " AS gg, " .
                $GLOBALS['ecs']->table('goods') . " AS g " .
            "WHERE gg.parent_id = '$goods_id' " .
            "AND gg.goods_id = g.goods_id ";
    if ($goods_id == 0)
    {
        $sql .= " AND gg.admin_id = '$_SESSION[admin_id]'";
    }
    $row = $GLOBALS['db']->getAll($sql);

    return $row;
}

/**
 * 获得商品的关联文章
 *
 * @access  public
 * @param   integer $goods_id
 * @return  array
 */
function get_goods_articles($goods_id)
{
    $sql = "SELECT g.article_id, a.title " .
            "FROM " .$GLOBALS['ecs']->table('goods_article') . " AS g, " .
                $GLOBALS['ecs']->table('article') . " AS a " .
            "WHERE g.goods_id = '$goods_id' " .
            "AND g.article_id = a.article_id ";
    if ($goods_id == 0)
    {
        $sql .= " AND g.admin_id = '$_SESSION[admin_id]'";
    }
    $row = $GLOBALS['db']->getAll($sql);

    return $row;
}

/**
 * 获得商品列表
 *
 * @access  public
 * @params  integer $isdelete
 * @params  integer $real_goods
 * @params  integer $conditions
 * @return  array
 */
function goods_list($is_delete, $real_goods=1, $conditions = '')
{
	
    /* 过滤条件 */
    $param_str = '-' . $is_delete . '-' . $real_goods;
    $result = get_filter($param_str);
    if ($result === false)
    {
        $day = getdate();
        $today = local_mktime(23, 59, 59, $day['mon'], $day['mday'], $day['year']);

        $filter['cat_id']           = empty($_REQUEST['cat_id']) ? 0 : intval($_REQUEST['cat_id']);
        $filter['intro_type']       = empty($_REQUEST['intro_type']) ? '' : trim($_REQUEST['intro_type']);
        $filter['is_promote']       = empty($_REQUEST['is_promote']) ? 0 : intval($_REQUEST['is_promote']);
        $filter['stock_warning']    = empty($_REQUEST['stock_warning']) ? 0 : intval($_REQUEST['stock_warning']);
        $filter['brand_id']         = empty($_REQUEST['brand_id']) ? 0 : intval($_REQUEST['brand_id']);
        $filter['rate_id']         = empty($_REQUEST['rate_id']) ? 0 : intval($_REQUEST['rate_id']);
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
        $filter['is_delete']        = $is_delete;
        $filter['real_goods']       = $real_goods;

        if(isset($_REQUEST['bonus_type_id'])&&intval($_REQUEST['bonus_type_id']) > 0){
            $filter['bonus_type_id']       = intval($_REQUEST['bonus_type_id']);
        }

         $where = $filter['cat_id'] > 0 ? " AND (" . get_children($filter['cat_id'])." OR ".get_extension_goods(get_children($filter['cat_id'])).")" : '';
        /* 推荐类型 */
        switch ($filter['intro_type'])
        {
            case 'is_best':
                $where .= " AND is_best=1";
                break;
            case 'is_hot':
                $where .= ' AND is_hot=1';
                break;
            case 'is_shipping':
                $where .= ' AND is_shipping=1';
                break;
           case 'dl_goods':
                $where .= ' AND dl_goods=1';
                break;
          case 'bcyzk':
                $where .= ' AND bcyzk=1';
                break;
           case 'fuwu':
                $where .= ' AND fuwu=1';
                break;
            case 'is_new':
                $where .= ' AND is_new=1';
                break;
            case 'is_promote':
                $where .= " AND is_promote = 1 AND promote_price > 0 AND promote_start_date <= '$today' AND promote_end_date >= '$today'";
                break;
            case 'end_promote':
                $where .= " AND is_promote = 1 AND promote_price > 0 AND promote_end_date < '$today'";
                break;
            case 'all_type';
                $where .= " AND (is_best=1 OR is_hot=1 OR is_new=1 OR (is_promote = 1 AND promote_price > 0 AND promote_start_date <= '" . $today . "' AND promote_end_date >= '" . $today . "'))";
        }

        /* 库存警告 */
        if ($filter['stock_warning'])
        {
            $where .= ' AND goods_number <= warn_number ';
        }
		if($filter['suppliers_id'])
		{
			$where .= " AND suppliers_id = '$filter[suppliers_id]' ";
		}
        /* 品牌 */
        if ($filter['brand_id'])
        {
            $where .= " AND brand_id='$filter[brand_id]'";
        }
        
        /* 扩展 */
        if ($filter['extension_code'])
        {
            $where .= " AND extension_code='$filter[extension_code]'";
        }

        /* 現金券 */
        if (isset($filter['bonus_type_id'])&&$filter['bonus_type_id'])
        {
            $where .= " AND bonus_type_id = ".$filter['bonus_type_id'];
        }

        /* 关键字 */
        $product_code = '';
        if (!empty($filter['keyword']))
        {
            //条码查找 long
            $sql = "select count(*) from ".$GLOBALS['ecs']->table('products')." where areaid = 0 and product_sn_code = '".$filter['keyword']."'";
            if($GLOBALS['db']->getOne($sql)){
                $sql = "select goods_id from ".$GLOBALS['ecs']->table('products')." where areaid = 0 and product_sn_code = '".$filter['keyword']."'";
                $re = $GLOBALS['db']->getAll($sql);
                $pr=array();
                foreach($re as $k=>$v){
                    $pr[]=$v['goods_id'];
                }
                $pro = implode(',', $pr);
                $product_code = 'and g.goods_id in ('.$pro.') ';
            }

            $where .= " AND (goods_sn LIKE '%" . mysql_like_quote($filter['keyword']) . "%' OR goods_name LIKE '%" . mysql_like_quote($filter['keyword']) . "%')";
        }
        if (!empty($filter['keyword']))
        {
        	//条码查找 long
        	$sql = "select count(*) from ".$GLOBALS['ecs']->table('products')." where areaid = 0 and product_sn = '".$filter['keyword']."'";
        	if($GLOBALS['db']->getOne($sql)){
        		$sql = "select goods_id from ".$GLOBALS['ecs']->table('products')." where areaid = 0 and product_sn = '".$filter['keyword']."'";
        		$re = $GLOBALS['db']->getAll($sql);
        		$pr=array();
        		foreach($re as $k=>$v){
        			$pr[]=$v['goods_id'];
        		}
        		$pro = implode(',', $pr);
        		$product_code = 'and g.goods_id in ('.$pro.') ';
        	}
        
        	$where .= " AND (goods_sn LIKE '%" . mysql_like_quote($filter['keyword']) . "%' OR goods_name LIKE '%" . mysql_like_quote($filter['keyword']) . "%')";
        }
        if ($real_goods > -1)
        {
            $where .= " AND is_real='$real_goods'";
        }

        /* 上架 */
        if ($filter['is_on_sale'] !== '')
        {
            $where .= " AND (is_on_sale = '" . $filter['is_on_sale'] . "')";
        }

        /* 現金券 */
        if (isset($filter['bonus_type_id'])&&$filter['bonus_type_id'])
        {
            $where .= " AND bonus_type_id =".$filter['bonus_type_id'];
        }
        /*地区*/
		$or = '';
        if ($filter['rate_id'])
        {
        	$or = " area_shop_price like '%$filter[rate_id]%' desc ,";
        	
        }

        $where .= $conditions;

        if(!empty($product_code)){  //long
            $where  = $product_code;
        }

        /* 记录总数 */
        $sql = "SELECT COUNT(*) FROM " .$GLOBALS['ecs']->table('goods'). " AS g WHERE is_delete='$is_delete' $where";
        $filter['record_count'] = $GLOBALS['db']->getOne($sql);
		if($filter['intro_type']=='volume_price')//數量優惠改變sql查詢價格表
		{
			
			$sql = "SELECT g.goods_id FROM ".$GLOBALS['ecs']->table('goods')." AS g, ".$GLOBALS['ecs']->table('price_area')." as p  WHERE g.is_delete='$is_delete'  AND g.is_real='1'  and g.goods_id=p.goods_id and p.price_type = 'volume_price' and g.volume_start_date >0 and g.volume_end_date > '$today' $where group by g.goods_id";
            $goods_list_numt = $GLOBALS['db']->getAll($sql);
			$filter['record_count'] = count($goods_list_numt);
        }
        elseif($filter['intro_type']=='end_volume')//數量優惠改變sql查詢價格表
        {

            $sql = "SELECT g.goods_id FROM ".$GLOBALS['ecs']->table('goods')." AS g, ".$GLOBALS['ecs']->table('price_area')." as p  WHERE g.is_delete='$is_delete'  AND g.is_real='1'  and g.goods_id=p.goods_id and p.price_type = 'volume_price' and g.volume_start_date >0 and  g.volume_end_date < '$today' $where group by g.goods_id";
            $goods_list_numt = $GLOBALS['db']->getAll($sql);
            $filter['record_count'] = count($goods_list_numt);
        }
        elseif($filter['intro_type']=='end_volume_list'){
            $sql = "SELECT g.goods_id FROM ".$GLOBALS['ecs']->table('goods')." AS g, ".$GLOBALS['ecs']->table('price_area')." as p  WHERE g.is_delete='$is_delete'  AND g.is_real='1'  and g.goods_id=p.goods_id and p.price_type = 'volume_price' and g.volume_start_date >0 and  g.volume_end_date > $today-86400 and g.volume_end_date <=$today  $where group by g.goods_id";
            $goods_list_numt = $GLOBALS['db']->getAll($sql);
            $filter['record_count'] = count($goods_list_numt);
        }
        /* 分页大小 */
        $filter = page_and_size($filter);

        $sql = "SELECT goods_id,bcyzk,zhibokucun, goods_name,online_sale_z,zb_goods,area_shop_price,goods_type,pldr, goods_sn, shop_price, is_on_sale,suppliers_id, is_best,goods_thumb ,is_new, is_hot, is_shipping, sort_order, goods_number, integral,promote_start_date, " .
                    " (promote_price > 0 AND promote_start_date <= '$today' AND promote_end_date >= '$today') AS is_promote ".
                    " FROM " . $GLOBALS['ecs']->table('goods') . " AS g WHERE is_delete='$is_delete' $where" .
                    " ORDER BY $or $filter[sort_by] $filter[sort_order] ".
                    " LIMIT " . $filter['start'] . ",$filter[page_size]";
        if($filter['intro_type']=='volume_price')//數量優惠改變sql查詢價格表
        {

            $sql = "SELECT g.goods_id, g.goods_name,g.zhibokucun,g.area_shop_price,g.goods_type,g. goods_sn,g. shop_price,g. is_on_sale,g.suppliers_id,g. is_best,g.goods_thumb ,g.is_new, g.is_hot, g.is_shipping, g.sort_order, g.goods_number,g.integral,  (g.promote_price > 0 AND g.promote_start_date <= '$today' AND g.promote_end_date >= '$today') AS is_promote
                    FROM ".$GLOBALS['ecs']->table('goods')."  AS g, ".$GLOBALS['ecs']->table('price_area')." as p WHERE g.is_delete='$is_delete'  AND g.is_real='1'  and g.goods_id=p.goods_id and p.price_type='volume_price' and g.volume_start_date >0 and  g.volume_end_date > '$today' $where group by g.goods_id  ORDER BY  g.goods_id DESC  LIMIT " . $filter['start'] . ",$filter[page_size]";

        }elseif($filter['intro_type']=='end_volume'){
            $sql = "SELECT g.goods_id, g.goods_name,g.area_shop_price,g.goods_type,g. goods_sn,g. shop_price,g. is_on_sale,g.suppliers_id,g. is_best,g.goods_thumb ,g.is_new, g.is_hot, g.is_shipping, g.sort_order, g.goods_number,g.integral,  (g.promote_price > 0 AND g.promote_start_date <= '$today' AND g.promote_end_date >= '$today') AS is_promote
                    FROM ".$GLOBALS['ecs']->table('goods')."  AS g, ".$GLOBALS['ecs']->table('price_area')." as p WHERE g.is_delete='$is_delete'  AND g.is_real='1'  and g.goods_id=p.goods_id and p.price_type='volume_price' and g.volume_start_date >0 and  g.volume_end_date < '$today'  $where group by g.goods_id  ORDER BY  g.goods_id DESC  LIMIT " . $filter['start'] . ",$filter[page_size]";
        }elseif($filter['intro_type']=='end_volume_list'){
            $sql = "SELECT g.goods_id, g.goods_name,g.area_shop_price,g.goods_type,g. goods_sn,g. shop_price,g. is_on_sale,g.suppliers_id,g. is_best,g.goods_thumb ,g.is_new, g.is_hot, g.is_shipping, g.sort_order, g.goods_number,g.integral,  (g.promote_price > 0 AND g.promote_start_date <= '$today' AND g.promote_end_date >= '$today') AS is_promote
                    FROM ".$GLOBALS['ecs']->table('goods')."  AS g, ".$GLOBALS['ecs']->table('price_area')." as p WHERE g.is_delete='$is_delete'  AND g.is_real='1'  and g.goods_id=p.goods_id and p.price_type='volume_price' and g.volume_start_date >0 and  g.volume_end_date > $today-86400 and g.volume_end_date<=$today  $where group by g.goods_id  ORDER BY  g.goods_id DESC  LIMIT " . $filter['start'] . ",$filter[page_size]";
        }
        $filter['keyword'] = stripslashes($filter['keyword']);
       
        set_filter($filter, $sql, $param_str);
       
    }
    else
    {
        $sql    = $result['sql'];
        $filter = $result['filter'];
    }
	
    $row = $GLOBALS['db']->getAll($sql);
    foreach($row as $k=>$v){
    	$sql = "select count(*) from ". $GLOBALS['ecs']->table('underwear_type')." where good_id = ".$v['goods_id'];
    	$row[$k]['pdbg'] = $GLOBALS['db']->getOne($sql);
        $sql="select sum(product_number) from ". $GLOBALS['ecs']->table('products')." where goods_id = ".$v['goods_id']." and areaid =0";
        $sqlsu = "SELECT bakcose FROM ". $GLOBALS['ecs']->table('suppliers')." WHERE suppliers_id=".$v['suppliers_id'];
        $goodsu = $GLOBALS['db']->getRow($sqlsu);
		if(isset($goodsu['bakcose']))
        $row[$k]['bakcose'] = $goodsu['bakcose'];
        $row[$k]['dlnum']=$GLOBALS['db']->getOne($sql);
        if($v['is_promote'] == '1'){
            $row[$k]['is_promote_display'] = '正在促銷';
        }
        else{
            if(isset($today)&&isset($v['promote_start_date'])&&$v['promote_start_date'] > $today&&isset($v['end_promote_date'])){ 
            	
               $row[$k]['is_promote_display'] = date("Y-m-d H:i:s",$v['promote_start_date']).' 开始';
            }
            else{
                $row[$k]['is_promote_display'] = '';
            }
        }
        if(strstr ( $v['goods_thumb'], 'incollectionmart.com' ))
        {
        	$row[$k]['goods_thumb1'] = 1;
        }
        if ($filter['rate_id'])
        {
        	$sql = " SELECT price FROM ".$GLOBALS['ecs']->table('price_area')." WHERE price_type='shop_price' and areaid=0 and goods_id='".$v['goods_id']."' and areaid_rate='".$filter['rate_id']."'";
        	
        	$shop_price = $GLOBALS['db']->getOne($sql);
        	if(empty($shop_price))
        	{
        		$shop_price = '0.00';
        	}
        	$sql = "SELECT goods_id FROM ".$GLOBALS['ecs']->table('goods')." WHERE area_shop_price like '%$filter[rate_id]%' and goods_id='".$v['goods_id']."'";
        	$onlinex = $GLOBALS['db']->getOne($sql);
        	if(empty($onlinex))
        	{
        		$row[$k]['onlinex'] = 0;
        	}else 
        	{
        		$row[$k]['onlinex'] = 1;
        	}
        	$row[$k]['rate_id'] = $filter['rate_id'];
        	$row[$k]['shop_price'] = $shop_price;
        }
        $row[$k]['goods_thumb'] = get_image_path($v['goods_id'], $v['goods_thumb'], true);
    }
    return array('goods' => $row, 'filter' => $filter, 'page_count' => $filter['page_count'], 'record_count' => $filter['record_count']);
}

/**
 * 检测商品是否有货品
 *
 * @access      public
 * @params      integer     $goods_id       商品id
 * @params      string      $conditions     sql条件，AND语句开头
 * @return      string number               -1，错误；1，存在；0，不存在
 */
function check_goods_product_exist($goods_id, $conditions = '')
{
    if (empty($goods_id))
    {
        return -1;  //$goods_id不能为空
    }

    $sql = "SELECT goods_id
            FROM " . $GLOBALS['ecs']->table('products') . "
            WHERE goods_id = '$goods_id'
            " . $conditions . "
            LIMIT 0, 1";
    $result = $GLOBALS['db']->getRow($sql);

    if (empty($result))
    {
        return 0;
    }

    return 1;
}

/**
 * 获得商品的货品总库存
 *
 * @access      public
 * @params      integer     $goods_id       商品id
 * @params      string      $conditions     sql条件，AND语句开头
 * @return      string number
 */
function product_number_count($goods_id, $conditions = '')
{
    if (empty($goods_id))
    {
        return -1;  //$goods_id不能为空
    }

    $sql = "SELECT SUM(product_number)
            FROM " . $GLOBALS['ecs']->table('products') . "
            WHERE goods_id = '$goods_id'
            " . $conditions;
    $nums = $GLOBALS['db']->getOne($sql);
    $nums = empty($nums) ? 0 : $nums;

    return $nums;
}

/**
 * 获得商品的规格属性值列表
 *
 * @access      public
 * @params      integer         $goods_id
 * @return      array
 */
function product_goods_attr_list($goods_id)
{
    if (empty($goods_id))
    {
        return array();  //$goods_id不能为空
    }

    $sql = "SELECT goods_attr_id, attr_value FROM " . $GLOBALS['ecs']->table('goods_attr') . " WHERE goods_id = '$goods_id'";
    $results = $GLOBALS['db']->getAll($sql);

    $return_arr = array();
    foreach ($results as $value)
    {
        $return_arr[$value['goods_attr_id']] = $value['attr_value'];
    }

    return $return_arr;
}

/**
 * 获得商品已添加的规格列表
 *
 * @access      public
 * @params      integer         $goods_id
 * @return      array
 */
function get_goods_specifications_list($goods_id)
{
	
	
	
	
	
    if (empty($goods_id))
    {
        return array();  //$goods_id不能为空
    }

    $sql = "SELECT g.goods_attr_id, g.attr_value, g.attr_id, a.attr_name
            FROM " . $GLOBALS['ecs']->table('goods_attr') . " AS g LEFT JOIN " . $GLOBALS['ecs']->table('attribute') . " AS a ON a.attr_id = g.attr_id
            WHERE g.goods_id = '$goods_id'
            AND a.attr_type = 1
            ORDER BY g.attr_id ASC";

    $results = $GLOBALS['db']->getAll($sql);

    return $results;
}

/**
 * 获得商品的货品列表
 *
 * @access  public
 * @params  integer $goods_id
 * @params  string  $conditions
 * @return  array
 */
function product_list($goods_id, $conditions = '')
{
    /* 过滤条件 */
    $param_str = '-' . $goods_id;
    $result = get_filter($param_str);
    if ($result === false)
    {
        $day = getdate();
        $today = local_mktime(23, 59, 59, $day['mon'], $day['mday'], $day['year']);

        $filter['goods_id']         = $goods_id;
        $filter['keyword']          = empty($_REQUEST['keyword']) ? '' : trim($_REQUEST['keyword']);
        $filter['stock_warning']    = empty($_REQUEST['stock_warning']) ? 0 : intval($_REQUEST['stock_warning']);

        if (isset($_REQUEST['is_ajax']) && $_REQUEST['is_ajax'] == 1)
        {
            $filter['keyword'] = json_str_iconv($filter['keyword']);
        }
        $filter['sort_by']          = empty($_REQUEST['sort_by']) ? 'product_id' : trim($_REQUEST['sort_by']);
        $filter['sort_order']       = empty($_REQUEST['sort_order']) ? 'DESC' : trim($_REQUEST['sort_order']);
        $filter['extension_code']   = empty($_REQUEST['extension_code']) ? '' : trim($_REQUEST['extension_code']);
        $filter['page_count'] = isset($filter['page_count']) ? $filter['page_count'] : 1;

        $where = '';

        /* 库存警告 */
        if ($filter['stock_warning'])
        {
            $where .= ' AND goods_number <= warn_number ';
        }

        /* 关键字 */
        if (!empty($filter['keyword']))
        {
            $where .= " AND (product_sn LIKE '%" . $filter['keyword'] . "%')";
        }

        $where .= $conditions;

        /* 记录总数 */
        $sql = "SELECT COUNT(*) FROM " .$GLOBALS['ecs']->table('products'). " AS p WHERE goods_id = $goods_id $where";
        $filter['record_count'] = $GLOBALS['db']->getOne($sql);

        $sql = "SELECT product_id, goods_id, zhibokucun,goods_attr,sale_end,yxbh, product_sn,one_sale,kc_number, product_number,areaid, product_sn_code, product_status,goods_attr_status
                FROM " . $GLOBALS['ecs']->table('products') . "
                WHERE goods_id = $goods_id $where
                ORDER BY $filter[sort_by] $filter[sort_order]";

        $filter['keyword'] = stripslashes($filter['keyword']);
        //set_filter($filter, $sql, $param_str);
    }
    else
    {
        $sql    = $result['sql'];
        $filter = $result['filter'];
    }
    $row = $GLOBALS['db']->getAll($sql);

    /* 处理规格属性 */
$goods_attr = product_goods_attr_list($goods_id);
// var_dump('$goods_attr 原始数据:', $goods_attr);die;

foreach ($row as $key => $value)
{
    // 1. 保存原始文本（多值是goods_attr_id，单值是attr_id）
    $row[$key]['goods_attr_text'] = $value['goods_attr'];
    $original_attr_str = $value['goods_attr'] ?? '';
    
    // 2. 分割+过滤空值（保留多值逻辑）
    $_goods_attr_array = explode('|', $original_attr_str);
    $_goods_attr_array = array_filter($_goods_attr_array);

    $_temp = array();
    if (!empty($_goods_attr_array))
    {
        foreach ($_goods_attr_array as $_goods_attr_value)
        {
            // 核心修复：先按goods_attr_id匹配（多值场景），匹配不到则兼容attr_id查询
            $_attr_id = is_numeric($_goods_attr_value) ? intval($_goods_attr_value) : $_goods_attr_value;
            
            // 优先用goods_attr_id匹配（多值场景）
            if (isset($goods_attr[$_attr_id])) {
                $_temp[] = $goods_attr[$_attr_id];
            } 
            // 单值场景：如果是attr_id（如29），查询对应的goods_attr_value
            else {
                // 新增：通过attr_id查对应的goods_attr_value（适配单值场景）
                $sql = 'SELECT ga.attr_value 
                        FROM ' . $GLOBALS['ecs']->table('goods_attr') . ' ga 
                        WHERE ga.attr_id = ' . intval($_attr_id) . ' 
                        AND ga.goods_id = ' . intval($goods_id) . ' 
                        LIMIT 1';
                $attr_value = $GLOBALS['db']->getOne($sql);
                $_temp[] = $attr_value ?: $goods_attr[array_key_first($goods_attr)] ?? '';
            }
        }
    }

    // 3. 最终赋值：解决单值为空的问题
    $row[$key]['goods_attr'] = $_temp ?: (empty($goods_attr) ? [] : [reset($goods_attr)]);

    // 4. 地区逻辑（完全保留）
    $sql  = 'SELECT areaname FROM ' .$GLOBALS['ecs']->table('area').' where areaid = '.$value['areaid'];
    $list = $GLOBALS['db']->getOne($sql);
    $row[$key]['areaname'] = $list;
}
// var_dump($row);die;
    return array('product' => $row, 'filter' => $filter, 'page_count' => $filter['page_count'], 'record_count' => $filter['record_count']);
}

/**
 * 取货品信息
 *
 * @access  public
 * @param   int         $product_id     货品id
 * @param   int         $filed          字段
 * @return  array
 */
function get_product_info($product_id, $filed = '')
{
    $return_array = array();

    if (empty($product_id))
    {
        return $return_array;
    }

    $filed = trim($filed);
    if (empty($filed))
    {
        $filed = '*';
    }

    $sql = "SELECT $filed FROM  " . $GLOBALS['ecs']->table('products') . " WHERE product_id = '$product_id'";
    $return_array = $GLOBALS['db']->getRow($sql);

    return $return_array;
}

/**
 * 检查单个商品是否存在规格
 *
 * @param   int        $goods_id          商品id
 * @return  bool                          true，存在；false，不存在
 */
function check_goods_specifications_exist($goods_id)
{
    $goods_id = intval($goods_id);

    $sql = "SELECT COUNT(a.attr_id)
            FROM " .$GLOBALS['ecs']->table('attribute'). " AS a, " .$GLOBALS['ecs']->table('goods'). " AS g
            WHERE a.cat_id = g.goods_type
            AND g.goods_id = '$goods_id'";

    $count = $GLOBALS['db']->getOne($sql);

    if ($count > 0)
    {
        return true;    //存在
    }
    else
    {
        return false;    //不存在
    }
}

/**
 * 商品的货品规格是否存在
 *
 * @param   string     $goods_attr        商品的货品规格
 * @param   string     $goods_id          商品id
 * @param   int        $product_id        商品的货品id；默认值为：0，没有货品id
 * @return  bool                          true，重复；false，不重复
 */
function check_goods_attr_exist($goods_attr, $goods_id, $product_id = 0)
{
    $goods_id = intval($goods_id);
    if (strlen($goods_attr) == 0 || empty($goods_id))
    {
        return true;    //重复
    }

    if (empty($product_id))
    {
        $sql = "SELECT product_id FROM " . $GLOBALS['ecs']->table('products') ."
                WHERE goods_attr = '$goods_attr'
                AND goods_id = '$goods_id'";
    }
    else
    {
        $sql = "SELECT product_id FROM " . $GLOBALS['ecs']->table('products') ."
                WHERE goods_attr = '$goods_attr'
                AND goods_id = '$goods_id'
                AND product_id <> '$product_id'";
    }

    $res = $GLOBALS['db']->getOne($sql);

    if (empty($res))
    {
        return false;    //不重复
    }
    else
    {
        return true;    //重复
    }
}

/**
 * 商品的货品货号是否重复
 *
 * @param   string     $product_sn        商品的货品货号；请在传入本参数前对本参数进行SQl脚本过滤
 * @param   int        $product_id        商品的货品id；默认值为：0，没有货品id
 * @return  bool                          true，重复；false，不重复
 */
function check_product_sn_exist($product_sn, $product_id = 0)
{
    $product_sn = trim($product_sn);
    $product_id = intval($product_id);
    if (strlen($product_sn) == 0)
    {
        return true;    //重复
    }
    $sql="SELECT goods_id FROM ". $GLOBALS['ecs']->table('goods')."WHERE goods_sn='$product_sn'";
    if($GLOBALS['db']->getOne($sql))
    {
        return true;    //重复
    }


    if (empty($product_id))
    {
        $sql = "SELECT product_id FROM " . $GLOBALS['ecs']->table('products') ."
                WHERE product_sn = '$product_sn'";
    }
    else
    {
        $sql = "SELECT product_id FROM " . $GLOBALS['ecs']->table('products') ."
                WHERE product_sn = '$product_sn'
                AND product_id <> '$product_id'";
    }

    $res = $GLOBALS['db']->getOne($sql);

    if (empty($res))
    {
        return false;    //不重复
    }
    else
    {
        return true;    //重复
    }
}

/**
 * 格式化商品图片名称（按目录存储）
 *
 */
function reformat_image_name_bak($type, $goods_id, $source_img, $position='')
{
    $rand_name = gmtime() . sprintf("%03d", mt_rand(1,999));
    $img_ext = substr($source_img, strrpos($source_img, '.'));
	$img_ext_goods = '.webp'; // 强制扩展名为.webp
    $dir = 'images';
    if (defined('IMAGE_DIR'))
    {
        $dir = IMAGE_DIR;
    }
    $sub_dir = date('Ym', gmtime());//时间
    if (!make_dir(ROOT_PATH.$dir.'/'.$sub_dir))
    {
        return false;
    }
    if (!make_dir(ROOT_PATH.$dir.'/'.$sub_dir.'/source_img'))
    {
        return false;
    }
    if (!make_dir(ROOT_PATH.$dir.'/'.$sub_dir.'/goods_img'))
    {
        return false;
    }
    if (!make_dir(ROOT_PATH.$dir.'/'.$sub_dir.'/thumb_img'))
    {
        return false;
    }
    switch($type)
    {
        case 'goods':
            $img_name = $goods_id . '_G_' . $rand_name;//名字
            break;
        case 'goods_thumb':
            $img_name = $goods_id . '_thumb_G_' . $rand_name;
            break;
        case 'gallery':
            $img_name = $goods_id . '_P_' . $rand_name;
            break;
        case 'gallery_thumb':
            $img_name = $goods_id . '_thumb_P_' . $rand_name;
            break;
    }
    if ($position == 'source')
    {
        if (move_image_file(ROOT_PATH.$source_img, ROOT_PATH.$dir.'/'.$sub_dir.'/source_img/'.$img_name.$img_ext))
        {
            return $dir.'/'.$sub_dir.'/source_img/'.$img_name.$img_ext;
        }
    }
    elseif ($position == 'thumb')
    {
        if (move_image_file(ROOT_PATH.$source_img, ROOT_PATH.$dir.'/'.$sub_dir.'/thumb_img/'.$img_name.$img_ext))
        {
            return $dir.'/'.$sub_dir.'/thumb_img/'.$img_name.$img_ext;
        }
    }
    else
    {
        if (move_image_file(ROOT_PATH.$source_img, ROOT_PATH.$dir.'/'.$sub_dir.'/goods_img/'.$img_name.$img_ext_goods))
        {
            return $dir.'/'.$sub_dir.'/goods_img/'.$img_name.$img_ext_goods;
        }
    }
    return false;
}

/**
 * 格式化商品图片名称（支持自定义目录与文件名 + 强制WebP格式）
 * 
 * @param string $type        图片类型（goods/goods_thumb/gallery等）
 * @param int    $goods_id    商品ID
 * @param string $source_img  原始图片路径
 * @param string $position    存储位置（source/thumb，默认goods_img）
 * @param string $custom_dir  自定义目录（如：'product/2025'，可选）
 * @param string $custom_name 自定义文件名（如：'iphone15_blue'，可选）
 */
function reformat_image_name($type, $goods_id, $source_img, $position = '', $custom_dir = '', $custom_name = '',$img_ext_goods = '.webp', $img_index = 1) {
    
	 
	
	// 1. 目录配置：优先使用自定义目录，否则按日期生成
    $dir = defined('IMAGE_DIR') ? IMAGE_DIR : 'images';
    $sub_dir = $custom_dir ?: date('Ym', gmtime()); // 自定义目录或默认日期目录
    
    // 2. 文件名生成：优先使用自定义名，否则用随机名
    $name_base = $custom_name ?: gmtime() . sprintf("%03d", mt_rand(1, 999)); 
	$img_ext = substr($source_img, strrpos($source_img, '.'));
	//$img_ext_goods = '.webp'; // 强制扩展名为.webp
    //$img_ext = '.webp'; // 强制所有图片为WebP格式

    // 3. 动态创建目录（兼容自定义路径）
    $base_path = ROOT_PATH . $dir . '/' . $sub_dir;
    $sub_paths = ['/source_img', '/goods_img', '/thumb_img'];
    
    foreach ($sub_paths as $sub) {
        $full_path = $base_path . $sub;
        if (!make_dir($full_path)) {
            error_log("目录创建失败：{$full_path}");
            return false;
        }
    }

    // 4. 按图片类型生成文件名模板
    $prefix_map = [
        'goods'         => "{$goods_id}_G_{$name_base}",
        'goods_thumb'   => "{$goods_id}_thumb_G_{$name_base}",
        'gallery'       => "{$goods_id}_P_{$name_base}",
        'gallery_thumb' => "{$goods_id}_thumb_P_{$name_base}"
    ];
    $img_name = $prefix_map[$type] ?? $goods_id . '_' . $name_base; // 默认兜底规则

    // 5. 按存储位置移动文件（统一.webp后缀）
    $target_paths = [
        'source' => "{$base_path}/source_img/{$img_name}{$img_ext_goods}",
        'thumb'  => "{$base_path}/thumb_img/{$img_name}{$img_ext_goods}",
        'default'=> "{$base_path}/goods_img/{$img_name}{$img_ext_goods}" 
    ];
    
    $dest_path = $target_paths[$position] ?? $target_paths['default'];
    
    if (move_image_file(ROOT_PATH . $source_img, $dest_path)) {
        return str_replace(ROOT_PATH, '', $dest_path); // 返回相对路径
    }
    
    return false;
}



/**
 * 格式化商品图片名称（支持自定义目录与文件名 + 强制WebP格式）
 * 
 * @param string $type        图片类型（goods/goods_thumb/gallery等）
 * @param int    $goods_id    商品ID
 * @param string $source_img  原始图片路径
 * @param string $position    存储位置（source/thumb，默认goods_img）
 * @param string $custom_dir  自定义目录（如：'product/2025'，可选）
 * @param string $custom_name 自定义文件名（如：'iphone15_blue'，可选）
 */
function reformat_image_name_new($type,$goods_sn,$name_map, $goods_id, $source_img, $position = '', $custom_dir = '', $custom_name = '',$img_ext_goods = '.webp', $img_index = 1,$delete_original = true) {
    
	//1.配置基础路径：/images/products/[goods_sn]
	$base_dir = ROOT_PATH . 'images/products/' . $goods_sn . '/';
    if (!make_dir($base_dir)) {
        error_log("目录创建失败：{$base_dir}");
        return false;
    }
	
	$filename = "{$name_map}_{$img_index}" . $img_ext_goods;
	
	
	// 4. 移动文件到目标路径
    $target_path = $base_dir . $filename;
	
    if (move_image_file(ROOT_PATH . $source_img, $target_path,$delete_original)) {
        return 'images/products/' . $goods_sn . '/' . $filename; // 返回相对路径
    }
    return false;
	
	
}

function move_image_file($source, $dest, $delete_original = true)
{
    if (@copy($source, $dest))
    {
		if($delete_original)
        @unlink($source);
        return true;
    }
    return false;
}



?>