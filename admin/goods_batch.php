<?php
/**
 * ECSHOP 商品批量上传、修改
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: liubo $
 * $Id: goods_batch.php 17217 2011-01-19 06:29:08Z liubo $
 */

define('IN_ECS', true);

require(dirname(__FILE__) . '/includes/init.php');
require('includes/lib_goods.php');

/*------------------------------------------------------ */
//-- 批量上传
/*------------------------------------------------------ */

if ($_REQUEST['act'] == 'add')
{
    /* 检查权限 */
    admin_priv('goods_batch');

    /* 取得分类列表 */
    $smarty->assign('cat_list', cat_list());

    /* 取得可选语言 */
    $dir = opendir('../languages');
    $lang_list = array(
        'UTF8'      => $_LANG['charset']['utf8'],
        'GB2312'    => $_LANG['charset']['zh_cn'],
        'BIG5'      => $_LANG['charset']['zh_tw'],
    );
    $download_list = array();
    while (@$file = readdir($dir))
    {
        if ($file != '.' && $file != '..' && $file != ".svn" && $file != "_svn" && is_dir('../languages/' .$file) == true)
        {
            $download_list[$file] = sprintf($_LANG['download_file'], isset($_LANG['charset'][$file]) ? $_LANG['charset'][$file] : $file);
        }
    }
    @closedir($dir);
    $data_format_array = array(
                                'ecshop'    => $_LANG['export_ecshop'],
                                'taobao'    => $_LANG['export_taobao'],
                                'paipai'    => $_LANG['export_paipai'],
                                'paipai3'   => $_LANG['export_paipai3'],
                                'taobao46'  => $_LANG['export_taobao46'],
                               );
    $smarty->assign('data_format', $data_format_array);
    $smarty->assign('lang_list',     $lang_list);
    $smarty->assign('download_list', $download_list);

    /* 参数赋值 */
    $ur_here = $_LANG['13_batch_add'];
    $smarty->assign('ur_here', $ur_here);

    /* 显示模板 */
    assign_query_info();
    $smarty->display('goods_batch_add.htm');
}

/*------------------------------------------------------ */
//-- 批量上传：处理
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'upload')
{
    /* 检查权限 */
    admin_priv('goods_batch');

    /* 将文件按行读入数组，逐行进行解析 */
    $line_number = 0;
    $arr = array();
    $goods_list = array();
    $field_list = array_keys($_LANG['upload_goods']); // 字段列表
    $data = file($_FILES['file']['tmp_name']);
    if($_POST['data_cat'] == 'ecshop')
    {
        foreach ($data AS $line)
        {
            // 跳过第一行
            if ($line_number == 0)
            {
                $line_number++;
                continue;
            }

            // 转换编码
            if (($_POST['charset'] != 'UTF8') && (strpos(strtolower(EC_CHARSET), 'utf') === 0))
            {
                $line = ecs_iconv($_POST['charset'], 'UTF8', $line);
            }

            // 初始化
            $arr    = array();
            $buff   = '';
            $quote  = 0;
            $len    = strlen($line);
            for ($i = 0; $i < $len; $i++)
            {
                $char = $line[$i];

                if ('\\' == $char)
                {
                    $i++;
                    $char = $line[$i];

                    switch ($char)
                    {
                        case '"':
                            $buff .= '"';
                            break;
                        case '\'':
                            $buff .= '\'';
                            break;
                        case ',';
                            $buff .= ',';
                            break;
                        default:
                            $buff .= '\\' . $char;
                            break;
                    }
                }
                elseif ('"' == $char)
                {
                    if (0 == $quote)
                    {
                        $quote++;
                    }
                    else
                    {
                        $quote = 0;
                    }
                }
                elseif (',' == $char)
                {
                    if (0 == $quote)
                    {
                        if (!isset($field_list[count($arr)]))
                        {
                            continue;
                        }
                        $field_name = $field_list[count($arr)];
                        $arr[$field_name] = trim($buff);
                        $buff = '';
                        $quote = 0;
                    }
                    else
                    {
                        $buff .= $char;
                    }
                }
                else
                {
                    $buff .= $char;
                }

                if ($i == $len - 1)
                {
                    if (!isset($field_list[count($arr)]))
                    {
                        continue;
                    }
                    $field_name = $field_list[count($arr)];
                    $arr[$field_name] = trim($buff);
                }
            }
            $goods_list[] = $arr;
        }
    }
    elseif($_POST['data_cat'] == 'taobao')
    {
        $id_is = 0;
        foreach ($data AS $line)
        {
            // 跳过第一行
            if ($line_number == 0)
            {
                $line_number++;
                continue;
            }

            // 初始化
            $arr    = array();
            $line_list = explode("\t",$line);
            $arr['goods_name'] = trim($line_list[0],'"');

            $max_id     = $db->getOne("SELECT MAX(goods_id) + $id_is FROM ".$ecs->table('goods'));
            $id_is++;
            $goods_sn   = generate_goods_sn($max_id);
            $arr['goods_sn'] = $goods_sn;
            $arr['brand_name'] = '';
            $arr['market_price'] = $line_list[7];
            $arr['shop_price'] = $line_list[7];
            $arr['integral'] = 0;
            $arr['original_img'] = $line_list[25];
            $arr['keywords'] = '';
            $arr['goods_brief'] = '';
            $arr['goods_desc'] = strip_tags($line_list[24]);
            $arr['goods_desc'] = substr($arr['goods_desc'], 1, -1);
            $arr['goods_number'] = $line_list[10];
            $arr['warn_number'] =1;
            $arr['is_best'] = 0;
            $arr['is_new'] = 0;
            $arr['is_hot'] = 0;
            $arr['is_on_sale'] = 1;
            $arr['is_alone_sale'] = 0;
            $arr['is_real'] = 1;

            $goods_list[] = $arr;
        }
    }
    elseif($_POST['data_cat'] == 'paipai')
    {
        $id_is = 0;
        foreach ($data AS $line)
        {
            // 跳过第一行
            if ($line_number == 0)
            {
                $line_number++;
                continue;
            }

            // 初始化
            $arr    = array();
            $line_list = explode(",",$line);
            $arr['goods_name'] = trim($line_list[3],'"');

            $max_id     = $db->getOne("SELECT MAX(goods_id) + $id_is FROM ".$ecs->table('goods'));
            $id_is++;
            $goods_sn   = generate_goods_sn($max_id);
            $arr['goods_sn'] = $goods_sn;
            $arr['brand_name'] = '';
            $arr['market_price'] = $line_list[13];
            $arr['shop_price'] = $line_list[13];
            $arr['integral'] = 0;
            $arr['original_img'] = $line_list[28];
            $arr['keywords'] = '';
            $arr['goods_brief'] = '';
            $arr['goods_desc'] = strip_tags($line_list[30]);
            $arr['goods_number'] = 100;
            $arr['warn_number'] =1;
            $arr['is_best'] = 0;
            $arr['is_new'] = 0;
            $arr['is_hot'] = 0;
            $arr['is_on_sale'] = 1;
            $arr['is_alone_sale'] = 0;
            $arr['is_real'] = 1;

            $goods_list[] = $arr;
        }
    }
    elseif($_POST['data_cat'] == 'paipai3')
    {
        $id_is = 0;
        foreach ($data AS $line)
        {
            // 跳过第一行
            if ($line_number == 0)
            {
                $line_number++;
                continue;
            }

            // 初始化
            $arr    = array();
            $line_list = explode(",",$line);
            $arr['goods_name'] = trim($line_list[1],'"');

            $max_id     = $db->getOne("SELECT MAX(goods_id) + $id_is FROM ".$ecs->table('goods'));
            $id_is++;
            $goods_sn   = generate_goods_sn($max_id);
            $arr['goods_sn'] = $goods_sn;
            $arr['brand_name'] = '';
            $arr['market_price'] = $line_list[9];
            $arr['shop_price'] = $line_list[9];
            $arr['integral'] = 0;
            $arr['original_img'] = $line_list[23];
            $arr['keywords'] = '';
            $arr['goods_brief'] = '';
            $arr['goods_desc'] = strip_tags($line_list[24]);
            $arr['goods_number'] = $line_list[5];
            $arr['warn_number'] =1;
            $arr['is_best'] = 0;
            $arr['is_new'] = 0;
            $arr['is_hot'] = 0;
            $arr['is_on_sale'] = 1;
            $arr['is_alone_sale'] = 0;
            $arr['is_real'] = 1;

            $goods_list[] = $arr;
        }
    }
    elseif($_POST['data_cat'] == 'taobao46')
    {
        $id_is = 0;
        foreach ($data AS $line)
        {
            // 跳过第一行
            if ($line_number == 0)
            {
                $line_number++;
                continue;
            }
            if (($_POST['charset'] == 'UTF8') && (strpos(strtolower(EC_CHARSET), 'utf') == 0))
            {
                $line = ecs_iconv($_POST['charset'], 'GBK', $line);
            }
            // 初始化
            $arr    = array();
            $line_list = explode("\t",$line);
            $arr['goods_name'] = trim($line_list[0],'"');

            $max_id     = $db->getOne("SELECT MAX(goods_id) + $id_is FROM ".$ecs->table('goods'));
            $id_is++;
            $goods_sn   = generate_goods_sn($max_id);
            $arr['goods_sn'] = $goods_sn;
            $arr['brand_name'] = '';
            $arr['market_price'] = $line_list[7];
            $arr['shop_price'] = $line_list[7];
            $arr['integral'] = 0;
            $arr['original_img'] = str_replace('"','',$line_list[35]);
            $arr['keywords'] = '';
            $arr['goods_brief'] = '';
            $arr['goods_desc'] = strip_tags($line_list[24]);
            $arr['goods_desc'] = substr($arr['goods_desc'], 1, -1);
            $arr['goods_number'] = $line_list[10];
            $arr['warn_number'] =1;
            $arr['is_best'] = 0;
            $arr['is_new'] = 0;
            $arr['is_hot'] = 0;
            $arr['is_on_sale'] = 1;
            $arr['is_alone_sale'] = 0;
            $arr['is_real'] = 1;

            $goods_list[] = $arr;
        }
    }

    $smarty->assign('goods_class', $_LANG['g_class']);
    $smarty->assign('goods_list', $goods_list);

    // 字段名称列表
    $smarty->assign('title_list', $_LANG['upload_goods']);

    // 显示的字段列表
    $smarty->assign('field_show', array('goods_name' => true, 'goods_sn' => true, 'brand_name' => true, 'market_price' => true, 'shop_price' => true));

    /* 参数赋值 */
    $smarty->assign('ur_here', $_LANG['goods_upload_confirm']);

    /* 显示模板 */
    assign_query_info();
    $smarty->display('goods_batch_confirm.htm');
}

/*------------------------------------------------------ */
//-- 批量上传：入库
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'insert')
{
    /* 检查权限 */
    admin_priv('goods_batch');

    if (isset($_POST['checked']))
    {
        include_once(ROOT_PATH . 'includes/cls_image.php');
        $image = new cls_image($_CFG['bgcolor']);

        /* 字段默认值 */
        $default_value = array(
            'brand_id'      => 0,
            'goods_number'  => 0,
            'goods_weight'  => 0,
            'market_price'  => 0,
            'shop_price'    => 0,
            'warn_number'   => 0,
            'is_real'       => 1,
            'is_on_sale'    => 1,
            'is_alone_sale' => 1,
            'integral'      => 0,
            'is_best'       => 0,
            'is_new'        => 0,
            'is_hot'        => 0,
            'goods_type'    => 0,
        );

        /* 查询品牌列表 */
        $brand_list = array();
        $sql = "SELECT brand_id, brand_name FROM " . $ecs->table('brand');
        $res = $db->query($sql);
        while ($row = $db->fetchRow($res))
        {
            $brand_list[$row['brand_name']] = $row['brand_id'];
        }

        /* 字段列表 */
        $field_list = array_keys($_LANG['upload_goods']);
        $field_list[] = 'goods_class'; //实体或虚拟商品

        /* 获取商品good id */
        $max_id = $db->getOne("SELECT MAX(goods_id) + 1 FROM ".$ecs->table('goods'));

        /* 循环插入商品数据 */
        foreach ($_POST['checked'] AS $key => $value)
        {
            // 合并
            $field_arr = array(
                'cat_id'        => $_POST['cat'],
                'add_time'      => gmtime(),
                'last_update'   => gmtime(),
            );

            foreach ($field_list AS $field)
            {
                // 转换编码
                $field_value = isset($_POST[$field][$value]) ? $_POST[$field][$value] : '';

                /* 虚拟商品处理 */
                if ($field == 'goods_class')
                {
                    $field_value = intval($field_value);
                    if ($field_value == G_CARD)
                    {
                        $field_arr['extension_code'] = 'virtual_card';
                    }
                    continue;
                }

                // 如果字段值为空，且有默认值，取默认值
                $field_arr[$field] = !isset($field_value) && isset($default_value[$field]) ? $default_value[$field] : $field_value;

                // 特殊处理
                if (!empty($field_value))
                {
                    // 图片路径
                    if (in_array($field, array('original_img', 'goods_img', 'goods_thumb')))
                    {
                        if(strpos($field_value,'|;')>0)
                        {
                            $field_value=explode(':',$field_value);
                            $field_value=$field_value['0'];
                            @copy(ROOT_PATH.'images/'.$field_value.'.tbi',ROOT_PATH.'images/'.$field_value.'.jpg');
                            if(is_file(ROOT_PATH.'images/'.$field_value.'.jpg'))
                            {
                                $field_arr[$field] =IMAGE_DIR . '/' . $field_value.'.jpg';
                            }
                        }
                        else
                        {
                            $field_arr[$field] = IMAGE_DIR . '/' . $field_value;
                        }
                      }
                    // 品牌
                    elseif ($field == 'brand_name')
                    {
                        if (isset($brand_list[$field_value]))
                        {
                            $field_arr['brand_id'] = $brand_list[$field_value];
                        }
                        else
                        {
                            $sql = "INSERT INTO " . $ecs->table('brand') . " (brand_name) VALUES ('" . addslashes($field_value) . "')";
                            $db->query($sql);
                            $brand_id = $db->insert_id();
                            $brand_list[$field_value] = $brand_id;
                            $field_arr['brand_id'] = $brand_id;
                        }
                    }
                    // 整数型
                    elseif (in_array($field, array('goods_number', 'warn_number', 'integral')))
                    {
                        $field_arr[$field] = intval($field_value);
                    }
                    // 数值型
                    elseif (in_array($field, array('goods_weight', 'market_price', 'shop_price')))
                    {
                        $field_arr[$field] = floatval($field_value);
                    }
                    // bool型
                    elseif (in_array($field, array('is_best', 'is_new', 'is_hot', 'is_on_sale', 'is_alone_sale', 'is_real')))
                    {
                        $field_arr[$field] = intval($field_value) > 0 ? 1 : 0;
                    }
                }

                if ($field == 'is_real')
                {
                    $field_arr[$field] = intval($_POST['goods_class'][$key]);
                }
            }

            if (empty($field_arr['goods_sn']))
            {
                $field_arr['goods_sn'] = generate_goods_sn($max_id);
            }

            /* 如果是虚拟商品，库存为0 */
            if ($field_arr['is_real'] == 0)
            {
                $field_arr['goods_number'] = 0;
            }
            $db->autoExecute($ecs->table('goods'), $field_arr, 'INSERT');

            $max_id = $db->insert_id() + 1;

            /* 如果图片不为空,修改商品图片，插入商品相册*/
            if (!empty($field_arr['original_img']) || !empty($field_arr['goods_img']) || !empty($field_arr['goods_thumb']))
            {
                $goods_img     = '';
                $goods_thumb   = '';
                $original_img  = '';
                $goods_gallery = array();
                $goods_gallery['goods_id'] = $db->insert_id();

                if (!empty($field_arr['original_img']))
                {
                    //设置商品相册原图和商品相册图
                    if ($_CFG['auto_generate_gallery'])
                    {
                        $ext         = substr($field_arr['original_img'], strrpos($field_arr['original_img'], '.'));
                        $img         = dirname($field_arr['original_img']) . '/' . $image->random_filename() . $ext;
                        $gallery_img = dirname($field_arr['original_img']) . '/' . $image->random_filename() . $ext;
                        @copy(ROOT_PATH . $field_arr['original_img'], ROOT_PATH . $img);
                        @copy(ROOT_PATH . $field_arr['original_img'], ROOT_PATH . $gallery_img);
                        $goods_gallery['img_original'] = reformat_image_name('gallery', $goods_gallery['goods_id'], $img, 'source');
                    }
                    //设置商品原图
                    if ($_CFG['retain_original_img'])
                    {
                        $original_img                  = reformat_image_name('goods', $goods_gallery['goods_id'], $field_arr['original_img'], 'source');
                    }
                    else
                    {
                        @unlink(ROOT_PATH . $field_arr['original_img']);
                    }
                }

                if (!empty($field_arr['goods_img']))
                {
                    //设置商品相册图
                    if ($_CFG['auto_generate_gallery'] && !empty($gallery_img))
                    {
                        $goods_gallery['img_url'] = reformat_image_name('gallery', $goods_gallery['goods_id'], $gallery_img, 'goods');
                    }
                    //设置商品图
                    $goods_img                = reformat_image_name('goods', $goods_gallery['goods_id'], $field_arr['goods_img'], 'goods');
                }

                if (!empty($field_arr['goods_thumb']))
                {
                    //设置商品相册缩略图
                    if ($_CFG['auto_generate_gallery'])
                    {
                        $ext           = substr($field_arr['goods_thumb'], strrpos($field_arr['goods_thumb'], '.'));
                        $gallery_thumb = dirname($field_arr['goods_thumb']) . '/' . $image->random_filename() . $ext;
                        @copy(ROOT_PATH . $field_arr['goods_thumb'], ROOT_PATH . $gallery_thumb);
                        $goods_gallery['thumb_url'] = reformat_image_name('gallery_thumb', $goods_gallery['goods_id'], $gallery_thumb, 'thumb');
                    }
                    //设置商品缩略图
                    $goods_thumb = reformat_image_name('goods_thumb', $goods_gallery['goods_id'], $field_arr['goods_thumb'], 'thumb');
                }

                //修改商品图
                $db->query("UPDATE " . $ecs->table('goods') . " SET goods_img = '$goods_img', goods_thumb = '$goods_thumb', original_img = '$original_img' WHERE goods_id='" . $goods_gallery['goods_id'] . "'");

                //添加商品相册图
                if ($_CFG['auto_generate_gallery'])
                {
                    $db->autoExecute($ecs->table('goods_gallery'), $goods_gallery, 'INSERT');
                }
            }
        }
    }

    // 记录日志
    admin_log('', 'batch_upload', 'goods');

    /* 显示提示信息，返回商品列表 */
    $link[] = array('href' => 'goods.php?act=list', 'text' => $_LANG['01_goods_list']);
    sys_msg($_LANG['batch_upload_ok'], 0, $link);
}

/*------------------------------------------------------ */
//-- 批量修改：选择商品
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'select')
{
    /* 检查权限 */
    admin_priv('goods_batch');

    /* 取得分类列表 */
    $smarty->assign('cat_list', cat_list());

    /* 取得品牌列表 */
    $smarty->assign('brand_list', get_brand_list());
    $smarty->assign('rates_list', get_rates_list());
    /* 参数赋值 */
    $ur_here = $_LANG['15_batch_edit'];
    $smarty->assign('ur_here', $ur_here);

    /* 显示模板 */
    assign_query_info();
    $smarty->display('goods_batch_select.htm');
}

/*------------------------------------------------------ */
//-- 批量修改：修改
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'edit')
{
    /* 检查权限 */
    admin_priv('goods_batch');
    $sql = 'SELECT area_exchange_rate_id, area_name FROM ' . $GLOBALS['ecs']->table('area_exchange_rate') . ' ORDER BY area_exchange_rate_id';
    $res = $GLOBALS['db']->getAll($sql);
    if(empty($_POST['rate']))
    {
    	$areaid_rate = $_REQUEST['rate_id'];
    }else 
    {
    	$areaid_rate = $_POST['rate'];
    }
    if(!empty($areaid_rate))
    {
    	$area_id = $GLOBALS['db']->getOne("SELECT areaid FROM ".$GLOBALS['ecs']->table('area')." WHERE AreaExchangeRateId=".$areaid_rate."   limit 1");
    }
    if(empty($area_id))
    {
    	$area_id = 0;
    }
    foreach ($res as $key=>$value)
    {
    	if($value['area_exchange_rate_id'] == $_POST['rate'] ||$value['area_exchange_rate_id'] == $_REQUEST['rate_id'])
    	{
    		$res[$key]['select'] = 1;
    		
    	}
    }
    
    $smarty->assign('rates_list', $res);
    /* 取得商品列表 */
    if ($_POST['select_method'] == 'cat' || $_REQUEST['rates_select_method'])
    {
    	if(empty($_POST['goods_ids']))
    	{
    		$where = " WHERE goods_id " . db_create_in($_REQUEST['rates_goods_ids']);
    	}else 
    	{
        	$where = " WHERE goods_id " . db_create_in($_POST['goods_ids']);
    	}
    }
    else
    {
    	if(empty($_POST['sn_list']))
    	{
    		$goods_sns = str_replace("\n", ',', str_replace("\r", '', $_REQUEST['rates_sn_list']));
    	}else
    	{
        	$goods_sns = str_replace("\n", ',', str_replace("\r", '', $_POST['sn_list']));
    	}
        $sql = "SELECT DISTINCT goods_id FROM " . $ecs->table('goods') .
                " WHERE goods_sn " . db_create_in($goods_sns);
        $goods_ids = join(',', $db->getCol($sql));
        $where = " WHERE goods_id " . db_create_in($goods_ids);
    }
    if(empty($_POST['select_method']))
    {
    	$smarty->assign('rates_select_method', $_REQUEST['rates_select_method']);
    	$smarty->assign('rates_goods_ids', $_REQUEST['rates_goods_ids']);
    	$smarty->assign('rates_sn_list', $_REQUEST['rates_sn_list']);
    }else 
    {
	    $smarty->assign('rates_select_method', $_POST['select_method']);
	    $smarty->assign('rates_goods_ids', $_POST['goods_ids']);
	    $smarty->assign('rates_sn_list', $_POST['sn_list']);
    }
    $sql = "SELECT DISTINCT goods_id,goods_thumb,warn_number, goods_sn, goods_name, market_price, shop_price, goods_number, integral, give_integral, brand_id, is_real FROM " . $ecs->table('goods') . $where;
$goods_list_all = $db->getAll($sql);



    /* 取编辑商品的货品列表 */
    $product_exists = false;
    $sql = "SELECT * FROM " . $ecs->table('products') . $where." AND areaid=$area_id AND goods_attr!=''";
   
    $product_list = $db->getAll($sql);
    
    if (!empty($product_list))
    {
        $product_exists = true;
        $_product_list = array();
        foreach ($product_list as $value)
        {
            $goods_attr = product_goods_attr_list($value['goods_id']);
            $_goods_attr_array = explode('|', $value['goods_attr']);
            if (is_array($_goods_attr_array))
            {
                $_temp = '';
                foreach ($_goods_attr_array as $_goods_attr_value)
                {
                     $_temp[] = $goods_attr[$_goods_attr_value];
                }
                $value['goods_attr'] = implode('，', $_temp);
            }

            $_product_list[$value['goods_id']][] = $value;
        }
        $smarty->assign('product_list', $_product_list);

        //释放资源
        unset($product_list, $sql, $_product_list);
    }
    
    foreach ($goods_list_all as $key=>$value)
    {
    	if($areaid_rate!=0&&$areaid_rate!=-1)//选择地区后读取地区价格
    	{
    		$sql = "SELECT price FROM ".$ecs->table('price_area')." WHERE goods_id=".$value['goods_id']." AND price_type='market_price' AND areaid=0 AND areaid_rate=".$areaid_rate;
    		$market_price = $db->getOne($sql);
    		$sql = "SELECT price FROM ".$ecs->table('price_area')." WHERE goods_id=".$value['goods_id']." AND price_type='shop_price' AND areaid=0 AND areaid_rate=".$areaid_rate;
    		$shop_price = $db->getOne($sql);
    		$sql = "SELECT price FROM ".$ecs->table('price_area')." WHERE goods_id=".$value['goods_id']." AND price_type='integral' AND areaid=0 AND areaid_rate=".$areaid_rate;
    		$integral = $db->getOne($sql);
    		$sql = "SELECT price FROM ".$ecs->table('price_area')." WHERE goods_id=".$value['goods_id']." AND price_type='give_integral' AND areaid=0 AND areaid_rate=".$areaid_rate;
    		$give_integral = $db->getOne($sql);
    		$goods_list_all[$key]['market_price'] = $market_price;
    		$goods_list_all[$key]['shop_price'] = $shop_price;
    		$goods_list_all[$key]['integral'] = $integral;
    		$goods_list_all[$key]['give_integral']=$give_integral;
    	}
    	$sql = "SELECT count(*) FROM " . $ecs->table('products') ."WHERE goods_id=".$value['goods_id']." AND areaid=1 AND goods_attr!=''"; //判断是否有属性货品
    	$panduan = $db->getOne($sql);
    	
    	if(empty($panduan))
    	{
    		$goods_list_all[$key]['product_sn_code'] = $db->getOne("SELECT product_sn_code FROM ".$ecs->table('products')." WHERE goods_id=".$value['goods_id']." AND areaid=0");
    		$goods_list_all[$key]['goods_sn'] = $db->getOne("SELECT product_sn FROM ".$ecs->table('products')." WHERE goods_id=".$value['goods_id']." AND areaid=0");
			
    	}else 
    	{
    		$goods_list_all[$key]['goods_sn'] = '';
    		$goods_list_all[$key]['product_sn_code'] = '';
    	}
    
    
    }
    $smarty->assign('goods_list', $goods_list_all);
    $smarty->assign('product_exists', $product_exists);

    /* 取得会员价格 */
    $member_price_list = array();
    $sql = "SELECT DISTINCT goods_id, user_rank, user_price FROM " . $ecs->table('member_price') . $where;
    
    $res = $db->query($sql);
    while ($row = $db->fetchRow($res))
    {
    	if($areaid_rate!=0&&$areaid_rate!=-1)//选择地区后读取地区会员价格
    	{
    		$sql = "SELECT price FROM ".$ecs->table('price_area')." WHERE goods_id=".$row['goods_id']." AND price_type='user_price' AND areaid=0 AND areaid_rate=".$areaid_rate." AND hd_id=".$row['user_rank'];
    		
    		$row['user_price'] = $db->getOne($sql);
    	}
    	
        $member_price_list[$row['goods_id']][$row['user_rank']] = $row['user_price'];
    }
    
    $smarty->assign('member_price_list', $member_price_list);

    /* 取得会员等级 */
    $sql = "SELECT rank_id, rank_name, discount " .
            "FROM " . $ecs->table('user_rank') .
            " ORDER BY discount DESC";
    $smarty->assign('rank_list', $db->getAll($sql));

    /* 取得品牌列表 */
    $smarty->assign('brand_list', get_brand_list());
    if(empty($_POST['edit_method']))
    {
    	$smarty->assign('rates_edit_method', $_REQUEST['rates_edit_method']);
    	/* 赋值编辑方式 */
    	$smarty->assign('edit_method', $_REQUEST['rates_edit_method']);
    }else 
    {
    	$smarty->assign('rates_edit_method', $_POST['edit_method']);
    	/* 赋值编辑方式 */
    	$smarty->assign('edit_method', $_POST['edit_method']);
    }
    

    /* 参数赋值 */
    $ur_here = $_LANG['15_batch_edit'];
    $smarty->assign('ur_here', $ur_here);

    /* 显示模板 */
    assign_query_info();
    $smarty->display('goods_batch_edit.htm');
}

/*------------------------------------------------------ */
//-- 批量修改：提交
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'update')
{
	
    /* 检查权限 */
    admin_priv('goods_batch');

    if ($_POST['edit_method'] == 'each')
    {
    	if($_POST['rate_id'])
    	{
        	$areaid_lists = $db->getAll(" SELECT areaid FROM ".$ecs->table('area')." WHERE AreaExchangeRateId=".$_POST['rate_id']);
        	$areaid_list = array();
        	foreach ($areaid_lists as $k=>$v)
        	{
        		$areaid_list[] = $v['areaid'];
        	}
        	$areaid_lists = implode(',',$areaid_list);
    	}else 
    	{
    		$areaid_lists = 0;
    	}
    	
        // 循环更新每个商品
        if (!empty($_POST['goods_id']))
        {
            foreach ($_POST['goods_id'] AS $goods_id)
            {
            	$sql="update ".$GLOBALS['ecs']->table('goods')." set  warn_number='".$_POST['warn_number'][$goods_id]."' where goods_id = ".$goods_id;
            	$GLOBALS['db']->query($sql);
            	$sql = "SELECT * FROM " . $ecs->table('products') ."WHERE goods_id=".$goods_id." AND areaid=1 AND goods_attr!=''"; //判断是否有属性货品
            	$panduan = $db->getAll($sql);
            	
            	if(empty($panduan))
            	{
            		//warn_number= ".$_POST['warn_number'][$goods_id]." ,  
            		// warn_number= ".$_POST['warn_number'][$pv['product_id']]." ,
            		$sql="update ".$GLOBALS['ecs']->table('products')." set  product_sn='".$_POST['goods_sn'][$goods_id]."',product_sn_code='".
            		$_POST['product_sn_code_goods'][$goods_id]."' where goods_id = ".$goods_id;
            		$GLOBALS['db']->query($sql);
            		//單獨更新選擇地區下的庫存警告
            		if($areaid_lists == 0)
            		{
            			$sql="update ".$GLOBALS['ecs']->table('products')." set  warn_number='".$_POST['warn_number'][$goods_id]."' where goods_id = ".$goods_id;
            			$GLOBALS['db']->query($sql);
            		}else 
            		{
            			$sql="update ".$GLOBALS['ecs']->table('products')." set  warn_number='".$_POST['warn_number'][$goods_id]."' where goods_id = ".$goods_id." AND areaid in(".$areaid_lists.")";
            			$GLOBALS['db']->query($sql);
            		}
            		$sql="update ".$GLOBALS['ecs']->table('product_code')." set product_sn='".$_POST['goods_sn'][$goods_id]."',product_sn_code='".$_POST['product_sn_code_goods'][$goods_id]."' where goods_id = ".$goods_id;
            		$GLOBALS['db']->query($sql);
            	}else 
            	{
            		foreach ($panduan as $pk=>$pv)
            		{
            			$sql="update ".$GLOBALS['ecs']->table('products')." set product_sn='".$_POST['product_sn_product'][$pv['product_sn']]
            			."',product_sn_code='".$_POST['product_sn_code_product'][$pv['product_sn']]."' where product_sn_code = ".$pv['product_sn_code'];
            			
            			$GLOBALS['db']->query($sql);
            			//單獨更新選擇地區下的庫存警告
            			if($areaid_lists == 0)
            			{
            				$sql="update ".$GLOBALS['ecs']->table('products')." set  warn_number='".$_POST['warn_number'][$pv['product_sn']]."' where product_sn_code = ".$pv['product_sn_code'];
            				$GLOBALS['db']->query($sql);
            			}else
            			{
            				$sql="update ".$GLOBALS['ecs']->table('products')." set  warn_number='".$_POST['warn_number'][$pv['product_sn']]."' where product_sn_code = ".$pv['product_sn_code']." AND areaid in(".$areaid_lists.")";
            				$GLOBALS['db']->query($sql);
            			}
            			$sql="update ".$GLOBALS['ecs']->table('product_code')." set product_sn='".$_POST['product_sn_product'][$pv['product_sn']]."',product_sn_code='".$_POST['product_sn_code_product'][$pv['product_sn']]."' where product_sn_code = ".$pv['product_sn_code'];
            			$GLOBALS['db']->query($sql);
            		}
            	}
            	//var_dump($_POST['goods_sn'][$goods_id]);die();
                //如果存在货品则处理货品
                if (!empty($_POST['product_number'][$goods_id]))
                {
                    $_POST['goods_number'][$goods_id] = 0;
                    foreach ($_POST['product_number'][$goods_id] as $key => $value)
                    {
                      //  $db->autoExecute($ecs->table('products'), array('product_number', $value), 'UPDATE', "goods_id = '$goods_id' AND product_id = " . $key);

                        $_POST['goods_number'][$goods_id] += $value;
                    }
                }
                if($_POST['rate_id']==-1) //每选择地区则更新商品基本信息
                {
                	// 更新商品
                	$goods = array(
                			'market_price'  => floatval($_POST['market_price'][$goods_id]),
                			'shop_price'    => floatval($_POST['shop_price'][$goods_id]),
                			'integral'      => intval($_POST['integral'][$goods_id]),
                			'give_integral'      => intval($_POST['give_integral'][$goods_id]),
                			//'goods_number'  => intval($_POST['goods_number'][$goods_id]),
                			'brand_id'      => intval($_POST['brand_id'][$goods_id]),
                			'last_update'   => gmtime(),
                			
                	);
                }else //编辑商品地区价格,积分等.
                {
                	// 更新商品
                	$goods = array(
                			//'goods_number'  => intval($_POST['goods_number'][$goods_id]),
                			'brand_id'      => intval($_POST['brand_id'][$goods_id]),
                			'last_update'   => gmtime(),
                	);
                	$sql = "SELECT area_shop_price FROM".$ecs->table('goods')." WHERE goods_id=".$goods_id;
                	$area_rate_list = explode(',', $db->getOne($sql));
                	$pan = 0;
                	foreach ($area_rate_list as $key=>$value)
                	{
                		if($value == $_POST['rate_id']&&$_POST['xianshi'][$goods_id]==1)//已设置显示并选择了显示
                		{
                			$pan =1;
                		}elseif ($value == $_POST['rate_id']&&$_POST['xianshi'][$goods_id]==2)//已设置显示并选择了不显示
                		{
                			$pan =1;
                			unset($area_rate_list[$key]);
                		}
                	}
                	if($pan==0&&$_POST['xianshi'][$goods_id]==1)
                	{
                		Array_push($area_rate_list, $_POST['rate_id']);//没设置显示选择了显示
                	}
                	$area_rate_list = implode(',', $area_rate_list);
                	
                	$goods['area_shop_price'] = $area_rate_list;//修改地区显示
                	//货币符号
                	$sql="select symbol_left from ".$ecs->table('currencies')." where default_currency = 1 and area_exchange_rate_id = ".$_POST['rate_id'];
                	$price_code= $db->getOne($sql);
                	/*市場售價*/
                	if(is_price($goods_id, 'market_price', 0, $_POST['rate_id'])){
                		$id = is_price($goods_id, 'market_price', 0, $_POST['rate_id']);
                		$price_date=array(
                				'price' => floatval($_POST['market_price'][$goods_id]),
                		);
                		update_price_area($id,$price_date);
                	}
                	else{
                		$price_list=array(
                				'goods_id' => $goods_id,
                				'product_sn' => 0,
                				'num' => 0,
                				'price' => floatval($_POST['market_price'][$goods_id]),
                				'price_type' => 'market_price',
                				'fen_cheng' => 0,
                				'fencheng_type' => 0,
                				'areaid' => 0,
                				'areaid_rate' => $_POST['rate_id'],
                				'price_code' => $price_code,
                				'achievements' => 0,
                				'achievements_type' => 0,
                				'hd_id' => 0
                		);
                		$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
                	}
                	/*店售價*/
                	if(is_price($goods_id, 'shop_price', 0, $_POST['rate_id'])){
                		$id = is_price($goods_id, 'shop_price', 0, $_POST['rate_id']);
                		$price_date=array(
                				'price' => floatval($_POST['shop_price'][$goods_id]),
                		);
                		update_price_area($id,$price_date);
                	}
                	else{
                		$price_list=array(
                				'goods_id' => $goods_id,
                				'product_sn' => 0,
                				'num' => 0,
                				'price' => floatval($_POST['shop_price'][$goods_id]),
                				'price_type' => 'shop_price',
                				'fen_cheng' => 0,
                				'fencheng_type' => 0,
                				'areaid' => 0,
                				'areaid_rate' => $_POST['rate_id'],
                				'price_code' => $price_code,
                				'achievements' => 0,
                				'achievements_type' => 0,
                				'hd_id' => 0
                		);
                		$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
                	}
                	/*贈送等級積分數*/
                	if(is_price($goods_id, 'give_integral', 0, $_POST['rate_id'])){
                		$id = is_price($goods_id, 'give_integral', 0, $_POST['rate_id']);
                		$price_date=array(
                				'price' => intval($_POST['give_integral'][$goods_id])
                		);
                		update_price_area($id,$price_date);
                	}
                	else{
                		$price_list=array(
                				'goods_id' => $goods_id,
                				'product_sn' => 0,
                				'num' => 0,
                				'price' => intval($_POST['give_integral'][$goods_id]),
                				'price_type' => 'give_integral',
                				'fen_cheng' => 0,
                				'fencheng_type' => 0,
                				'areaid' => 0,
                				'areaid_rate' => $_POST['rate_id'],
                				'price_code' => $price_code,
                				'achievements' => 0,
                				'achievements_type' => 0,
                				'hd_id' => 0
                		);
                		$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
                	}
                	/*贈送積分購買*/
                	if(is_price($goods_id, 'integral', 0, $_POST['rate_id'])){
                		$id = is_price($goods_id, 'integral', 0, $_POST['rate_id']);
                		$price_date=array(
                				'price' => intval($_POST['integral'][$goods_id])
                		);
                		update_price_area($id,$price_date);
                	}
                	else{
                		$price_list=array(
                				'goods_id' => $goods_id,
                				'product_sn' => 0,
                				'num' => 0,
                				'price' => intval($_POST['integral'][$goods_id]),
                				'price_type' => 'integral',
                				'fen_cheng' => 0,
                				'fencheng_type' => 0,
                				'areaid' => 0,
                				'areaid_rate' => $_POST['rate_id'],
                				'price_code' => $price_code,
                				'achievements' => 0,
                				'achievements_type' => 0,
                				'hd_id' => 0
                		);
                		$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
                	}
                }
                
               
                $db->autoExecute($ecs->table('goods'), $goods, 'UPDATE', "goods_id = '$goods_id'");

                // 更新会员价格
                if (!empty($_POST['rank_id']))
                {
                    foreach ($_POST['rank_id'] AS $rank_id)
                    {
                        if (trim($_POST['member_price'][$goods_id][$rank_id]) == '')
                        {
                            /* 为空时不做处理 */
                            continue;
                        }
                        $where = ' and hd_id ='.$rank_id;
                        if(is_price($goods_id, 'user_price', 0, $_POST['rate_id'], $where)){
                        	$id = is_price($goods_id, 'user_price', 0, $_POST['rate_id'],$where);
                        	$price_date=array(
                        			'price' => floatval($_POST['member_price'][$goods_id][$rank_id]),
                        			
                        	);
                        	update_price_area($id,$price_date);
                        }
                        else{
                        	$price_list=array(
                        			'goods_id' => $goods_id,
                        			'product_sn' => 0,
                        			'num' => 0,
                        			'price' => floatval($_POST['member_price'][$goods_id][$rank_id]),
                        			'price_type' => 'user_price',
                        			'fen_cheng' => 0,
                        			'fencheng_type' => 0,
                        			'areaid' => 0,
                        			'areaid_rate' => $_POST['rate_id'],
                        			'price_code' => $price_code,
                        			'achievements' => 0,
                        			'achievements_type' => 0,
                        			'hd_id' => $rank_id
                        	);
                        	$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
                        }
                        
                        $rank = array(
                            'goods_id'  => $goods_id,
                            'user_rank' => $rank_id,
                            'user_price'=> floatval($_POST['member_price'][$goods_id][$rank_id]),
                        );
                        $sql = "SELECT COUNT(*) FROM " . $ecs->table('member_price') . " WHERE goods_id = '$goods_id' AND user_rank = '$rank_id'";
                        if ($db->getOne($sql) > 0)
                        {
                            if ($rank['user_price'] < 0)
                            {
                                $db->query("DELETE FROM " . $ecs->table('member_price') . " WHERE goods_id = '$goods_id' AND user_rank = '$rank_id'");
                            }
                            else
                            {
                                $db->autoExecute($ecs->table('member_price'), $rank, 'UPDATE', "goods_id = '$goods_id' AND user_rank = '$rank_id'");
                            }

                        }
                        else
                        {
                            if ($rank['user_price'] >= 0)
                            {
                                $db->autoExecute($ecs->table('member_price'), $rank, 'INSERT');
                            }
                        }
                    }
                }
            }
        }
    }
    else
    {
    	 //统一修改地方
        // 循环更新每个商品
        if (!empty($_POST['goods_id']))
        {
        	//货币符号
        	$sql="select symbol_left from ".$ecs->table('currencies')." where default_currency = 1 and area_exchange_rate_id = ".$_POST['rate_id'];
        	$price_code= $db->getOne($sql);
            foreach ($_POST['goods_id'] AS $goods_id)
            {
            	$sql = "SELECT area_shop_price FROM".$ecs->table('goods')." WHERE goods_id=".$goods_id;
            	$area_rate_list = explode(',', $db->getOne($sql));
            	$pan = 0;
            	foreach ($area_rate_list as $key=>$value)            		
            	{
            		if($value == $_POST['rate_id']&&$_POST['xianshi']==1)//已设置显示并选择了显示
            		{
            			$pan =1;
            		}elseif ($value == $_POST['rate_id']&&$_POST['xianshi']==2)//已设置显示并选择了不显示
            		{
            			$pan =1;
            			unset($area_rate_list[$key]);
            		}
            	}
            	if($pan==0&&$_POST['xianshi']==1)
            	{
            		Array_push($area_rate_list, $_POST['rate_id']);//没设置显示选择了显示
            	}
            	$area_rate_list = implode(',', $area_rate_list);
            	
            	
                // 更新商品
                $goods = array();
                $goods['warn_number'] = $_POST['warn_number'];
                $goods['area_shop_price'] = $area_rate_list;//修改地区显示
                if (trim($_POST['market_price'] != '')&&$_POST['rate_id']==-1)
                {
                    $goods['market_price'] = floatval($_POST['market_price']);
                }elseif(trim($_POST['market_price'] != '')) 
                {
                	
                	/*市場售價*/
                	if(is_price($goods_id, 'market_price', 0, $_POST['rate_id'])){
                		$id = is_price($goods_id, 'market_price', 0, $_POST['rate_id']);
                		$price_date=array(
                				'price' => floatval($_POST['market_price']),
                		);
                		update_price_area($id,$price_date);
                	}
                	else{
                		$price_list=array(
                				'goods_id' => $goods_id,
                				'product_sn' => 0,
                				'num' => 0,
                				'price' => floatval($_POST['market_price']),
                				'price_type' => 'market_price',
                				'fen_cheng' => 0,
                				'fencheng_type' => 0,
                				'areaid' => 0,
                				'areaid_rate' => $_POST['rate_id'],
                				'price_code' => $price_code,
                				'achievements' => 0,
                				'achievements_type' => 0,
                				'hd_id' => 0
                		);
                		$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
                	}
                }
                //店售价
                if (trim($_POST['shop_price']) != ''&&$_POST['rate_id']==-1)
                {
                    $goods['shop_price'] = floatval($_POST['shop_price']);
                }elseif(trim($_POST['shop_price']) != '') 
                {
                	/*店售價*/
                	if(is_price($goods_id, 'shop_price', 0, $_POST['rate_id'])){
                		$id = is_price($goods_id, 'shop_price', 0, $_POST['rate_id']);
                		$price_date=array(
                				'price' => floatval($_POST['shop_price']),
                		);
                		update_price_area($id,$price_date);
                	}
                	else{
                		$price_list=array(
                				'goods_id' => $goods_id,
                				'product_sn' => 0,
                				'num' => 0,
                				'price' => floatval($_POST['shop_price']),
                				'price_type' => 'shop_price',
                				'fen_cheng' => 0,
                				'fencheng_type' => 0,
                				'areaid' => 0,
                				'areaid_rate' => $_POST['rate_id'],
                				'price_code' => $price_code,
                				'achievements' => 0,
                				'achievements_type' => 0,
                				'hd_id' => 0
                		);
                		$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
                	}
                }
                //積分購買
                if (trim($_POST['integral']) != ''&&$_POST['rate_id']==-1)
                {
                    $goods['integral'] = intval($_POST['integral']);
                }elseif(trim($_POST['integral']) != '') 
                {
                	/*贈送積分購買*/
                	if(is_price($goods_id, 'integral', 0, $_POST['rate_id'])){
                		$id = is_price($goods_id, 'integral', 0, $_POST['rate_id']);
                		$price_date=array(
                				'price' => intval($_POST['integral'])
                		);
                		update_price_area($id,$price_date);
                	}
                	else{
                		$price_list=array(
                				'goods_id' => $goods_id,
                				'product_sn' => 0,
                				'num' => 0,
                				'price' => intval($_POST['integral']),
                				'price_type' => 'integral',
                				'fen_cheng' => 0,
                				'fencheng_type' => 0,
                				'areaid' => 0,
                				'areaid_rate' => $_POST['rate_id'],
                				'price_code' => $price_code,
                				'achievements' => 0,
                				'achievements_type' => 0,
                				'hd_id' => 0
                		);
                		$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
                	}
                }
                //贈送積分
                if (trim($_POST['give_integral']) != ''&&$_POST['rate_id']==-1)
                {
                    $goods['give_integral'] = intval($_POST['give_integral']);
                }elseif(trim($_POST['give_integral']) != '') 
                {
                	/*贈送等級積分數*/
                	if(is_price($goods_id, 'give_integral', 0, $_POST['rate_id'])){
                		$id = is_price($goods_id, 'give_integral', 0, $_POST['rate_id']);
                		$price_date=array(
                				'price' => intval($_POST['give_integral'])
                		);
                		update_price_area($id,$price_date);
                	}
                	else{
                		$price_list=array(
                				'goods_id' => $goods_id,
                				'product_sn' => 0,
                				'num' => 0,
                				'price' => intval($_POST['give_integral']),
                				'price_type' => 'give_integral',
                				'fen_cheng' => 0,
                				'fencheng_type' => 0,
                				'areaid' => 0,
                				'areaid_rate' => $_POST['rate_id'],
                				'price_code' => $price_code,
                				'achievements' => 0,
                				'achievements_type' => 0,
                				'hd_id' => 0
                		);
                		$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
                	}
                }
               
                if ($_POST['brand_id'] > 0)
                {
                    $goods['brand_id'] = $_POST['brand_id'];
                }
                if (!empty($goods))
                {
                	
                    $db->autoExecute($ecs->table('goods'), $goods, 'UPDATE', "goods_id = '$goods_id'");
                    $sql = "UPDATE " . $GLOBALS['ecs']->table('products') . " SET warn_number = " .$_POST['warn_number'].
                    " WHERE goods_id = " .$goods_id;
                    $GLOBALS['db']->query($sql);
                }

                // 更新会员价格
                if (!empty($_POST['rank_id']))
                {
                    foreach ($_POST['rank_id'] AS $rank_id)
                    {
                        if (trim($_POST['member_price'][$rank_id]) != '')
                        {
                            $rank = array(
                                        'goods_id'  => $goods_id,
                                        'user_rank' => $rank_id,
                                        'user_price'=> floatval($_POST['member_price'][$rank_id]),
                                        );

                            $sql = "SELECT COUNT(*) FROM " . $ecs->table('member_price') . " WHERE goods_id = '$goods_id' AND user_rank = '$rank_id'";
                            if ($db->getOne($sql) > 0)
                            {
                                if ($rank['user_price'] < 0)
                                {
                                    $db->query("DELETE FROM " . $ecs->table('member_price') . " WHERE goods_id = '$goods_id' AND user_rank = '$rank_id'");
                                }
                                else
                                {
                                    $db->autoExecute($ecs->table('member_price'), $rank, 'UPDATE', "goods_id = '$goods_id' AND user_rank = '$rank_id'");
                                }

                            }
                            else
                            {
                                if ($rank['user_price'] >= 0)
                                {
                                    $db->autoExecute($ecs->table('member_price'), $rank, 'INSERT');
                                }
                            }
                            
                            
                            $where = ' and hd_id ='.$rank_id;
                            if(is_price($goods_id, 'user_price', 0, $_POST['rate_id'], $where)){
                            	$id = is_price($goods_id, 'user_price', 0, $_POST['rate_id'],$where);
                            	$price_date=array(
                            			'price' => floatval($_POST['member_price'][$rank_id]),
                            			 
                            	);
                            	update_price_area($id,$price_date);
                            }
                            else{
                            	$price_list=array(
                            			'goods_id' => $goods_id,
                            			'product_sn' => 0,
                            			'num' => 0,
                            			'price' => floatval($_POST['member_price'][$rank_id]),
                            			'price_type' => 'user_price',
                            			'fen_cheng' => 0,
                            			'fencheng_type' => 0,
                            			'areaid' => 0,
                            			'areaid_rate' => $_POST['rate_id'],
                            			'price_code' => $price_code,
                            			'achievements' => 0,
                            			'achievements_type' => 0,
                            			'hd_id' => $rank_id
                            	);
                            	$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('price_area'), $price_list, 'INSERT');
                            }
                        }
                    }
                }
            }
        }
    }

    // 记录日志
    admin_log('', 'batch_edit', 'goods');

    // 提示成功
    $link[] = array('href' => 'goods_batch.php?act=select', 'text' => $_LANG['15_batch_edit']);
    sys_msg($_LANG['batch_edit_ok'], 0, $link);
}

/*------------------------------------------------------ */
//-- 下载文件
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'download')
{
    /* 检查权限 */
    admin_priv('goods_batch');

    // 文件标签
    // Header("Content-type: application/octet-stream");
    header("Content-type: application/vnd.ms-excel; charset=utf-8");
    Header("Content-Disposition: attachment; filename=goods_list.csv");

    // 下载
    if ($_GET['charset'] != $_CFG['lang'])
    {
        $lang_file = '../languages/' . $_GET['charset'] . '/admin/goods_batch.php';
        if (file_exists($lang_file))
        {
            unset($_LANG['upload_goods']);
            require($lang_file);
        }
    }
    if (isset($_LANG['upload_goods']))
    {
        /* 创建字符集转换对象 */
        if ($_GET['charset'] == 'zh_cn' || $_GET['charset'] == 'zh_tw')
        {
            $to_charset = $_GET['charset'] == 'zh_cn' ? 'GB2312' : 'BIG5';
            echo ecs_iconv(EC_CHARSET, $to_charset, join(',', $_LANG['upload_goods']));
        }
        else
        {
            echo join(',', $_LANG['upload_goods']);
        }
    }
    else
    {
        echo 'error: $_LANG[upload_goods] not exists';
    }
}

/*------------------------------------------------------ */
//-- 取得商品
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'get_goods')
{
    $filter = new stdclass;

    $filter->cat_id = intval($_GET['cat_id']);
    $filter->brand_id = intval($_GET['brand_id']);
    $filter->rate_id = intval($_GET['rate_id']);
    $filter->real_goods = -1;
    $filter->rate_id_t = 1;
    $arr = get_goods_list($filter);

    make_json_result($arr);
}

?>