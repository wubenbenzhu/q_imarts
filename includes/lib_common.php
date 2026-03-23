<?php

/**
 * ECSHOP 公用函数库
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: liubo $
 * $Id: lib_common.php 17217 2011-01-19 06:29:08Z liubo $
 */

if (!defined('IN_ECS'))
{
    die('Hacking attempt');
}

//mod by coolcps.com 酷盟软件出品
include_once(ROOT_PATH."includes/lib_return.php");

/**
 * 创建像这样的查询: "IN('a','b')";
 *
 * @access   public
 * @param    mix      $item_list      列表数组或字符串
 * @param    string   $field_name     字段名称
 *
 * @return   void
 */
function db_create_in($item_list, $field_name = '')
{
    if (empty($item_list))
    {
        return $field_name . " IN ('') ";
    }
    else
    {
        if (!is_array($item_list))
        {
            $item_list = explode(',', $item_list);
        }
        $item_list = array_unique($item_list);
        $item_list_tmp = '';
        foreach ($item_list AS $item)
        {
            if ($item !== '')
            {
                $item_list_tmp .= $item_list_tmp ? ",'$item'" : "'$item'";
            }
        }
        if (empty($item_list_tmp))
        {
            return $field_name . " IN ('') ";
        }
        else
        {
            return $field_name . ' IN (' . $item_list_tmp . ') ';
        }
    }
}
function db_create_in1($item_list, $field_name = '')
{
	if (empty($item_list))
	{
		return $field_name . " IN ('') ";
	}
	else
	{
		if (!is_array($item_list))
		{
			$item_list = explode(',', $item_list);
		}
		$item_list = array_unique($item_list);
		$item_list_tmp = '';
		sort($item_list);
		foreach ($item_list AS $item)
		{
			if ($item !== '')
			{
				$item_list_tmp .= $item_list_tmp ? ",'$item'" : "'$item'";
			}
		}
		if (empty($item_list_tmp))
		{
			return $field_name . " IN ('') ";
		}
		else
		{
			return $field_name .  $item_list_tmp ;
		}
	}
}
/**
 * 验证输入的邮件地址是否合法
 *
 * @access  public
 * @param   string      $email      需要验证的邮件地址
 *
 * @return bool
 */
function is_email($user_email)
{
    $chars = "/^([a-z0-9+_]|\\-|\\.)+@(([a-z0-9_]|\\-)+\\.)+[a-z]{2,6}\$/i";
    if (strpos($user_email, '@') !== false && strpos($user_email, '.') !== false)
    {
        if (preg_match($chars, $user_email))
        {
            return true;
        }
        else
        {
            return false;
        }
    }
    else
    {
        return false;
    }
}

/**
 * 检查是否为一个合法的时间格式
 *
 * @access  public
 * @param   string  $time
 * @return  void
 */
function is_time($time)
{
    $pattern = '/[\d]{4}-[\d]{1,2}-[\d]{1,2}\s[\d]{1,2}:[\d]{1,2}:[\d]{1,2}/';

    return preg_match($pattern, $time);
}

/**
 * 获得查询时间和次数，并赋值给smarty
 *
 * @access  public
 * @return  void
 */
function assign_query_info()
{
    if ($GLOBALS['db']->queryTime == '')
    {
        $query_time = 0;
    }
    else
    {
        if (PHP_VERSION >= '5.0.0')
        {
            $query_time = number_format(microtime(true) - $GLOBALS['db']->queryTime, 6);
        }
        else
        {
            list($now_usec, $now_sec)     = explode(' ', microtime());
            list($start_usec, $start_sec) = explode(' ', $GLOBALS['db']->queryTime);
            $query_time = number_format(($now_sec - $start_sec) + ($now_usec - $start_usec), 6);
        }
    }
    $GLOBALS['smarty']->assign('query_info', sprintf($GLOBALS['_LANG']['query_info'], $GLOBALS['db']->queryCount, $query_time));

    /* 内存占用情况 */
    if ($GLOBALS['_LANG']['memory_info'] && function_exists('memory_get_usage'))
    {
        $GLOBALS['smarty']->assign('memory_info', sprintf($GLOBALS['_LANG']['memory_info'], memory_get_usage() / 1048576));
    }

    /* 是否启用了 gzip */
    $gzip_enabled = gzip_enabled() ? $GLOBALS['_LANG']['gzip_enabled'] : $GLOBALS['_LANG']['gzip_disabled'];
    $GLOBALS['smarty']->assign('gzip_enabled', $gzip_enabled);
}

/**
 * 创建地区的返回信息
 *
 * @access  public
 * @param   array   $arr    地区数组 *
 * @return  void
 */
function region_result($parent, $sel_name, $type)
{
    global $cp;

    $arr = get_regions($type, $parent);
    foreach ($arr AS $v)
    {
        $region      =& $cp->add_node('region');
        $region_id   =& $region->add_node('id');
        $region_name =& $region->add_node('name');

        $region_id->set_data($v['region_id']);
        $region_name->set_data($v['region_name']);
    }
    $select_obj =& $cp->add_node('select');
    $select_obj->set_data($sel_name);
}

/**
 * 获得指定国家的所有省份
 *
 * @access      public
 * @param       int     country    国家的编号
 * @return      array
 */
function get_regions($type = 0, $parent = 0)
{
    // 1. 读取语言参数，默认给中文（zh-tw）兜底
    $lang_s = isset($_SESSION['lang_s']) ? $_SESSION['lang_s'] : 'zh-tw';
    
    // 2. 根据语言参数选择返回的字段（核心优化：英文为空时用中文兜底）
    if ($lang_s == 'zh-tw') {
        // 繁体中文：直接返回纯中文名称
        $region_field = 'region_name';
    } else {
        // 其他语言：优先返回英文，英文为空则返回中文
        $region_field = 'IFNULL(TRIM(region_name_en), TRIM(region_name))';
    }
    
    // 3. 原有地区过滤逻辑（保留不变）
    $where = '';
    if ($parent == 0) {
        if (isset($_SESSION['area_rate_id']) && $_SESSION['area_rate_id'] == 7) {
            // $where = ' and region_id=3506'; // 如需启用可取消注释
        } else {
            // $where = ' and region_id<>3506'; // 如需启用可取消注释
        }
    }
    
    // 4. 拼接SQL：最终返回的名称做一次整体去空格，保证格式整洁
    $sql = 'SELECT 
                region_id, 
                TRIM(' . $region_field . ') AS region_name  
            FROM ' . $GLOBALS['ecs']->table('region') .
            " WHERE region_type = '$type' AND parent_id = '$parent'" . $where;
    
    return $GLOBALS['db']->GetAll($sql);
}
/**
 * 获得指定国家的所有省份
 *
 * @access      public
 * @param       int     country    国家的编号
 * @return      array
 */
function get_regionsadmin($type = 0, $parent = 0)
{

	$sql = 'SELECT region_id, region_name FROM ' . $GLOBALS['ecs']->table('region') .
	" WHERE region_type = '$type' AND parent_id = '$parent'";

	return $GLOBALS['db']->GetAll($sql);
}
/**
 * 获得配送区域中指定的配送方式的配送费用的计算参数
 *
 * @access  public
 * @param   int     $area_id        配送区域ID
 *
 * @return array;
 */
function get_shipping_config($area_id)
{
    /* 获得配置信息 */
    $sql = 'SELECT configure FROM ' . $GLOBALS['ecs']->table('shipping_area') . " WHERE shipping_area_id = '$area_id'";
    $cfg = $GLOBALS['db']->GetOne($sql);

    if ($cfg)
    {
        /* 拆分成配置信息的数组 */
        $arr = unserialize($cfg);
    }
    else
    {
        $arr = array();
    }

    return $arr;
}

/**
 * 初始化会员数据整合类
 *
 * @access  public
 * @return  object
 */
function &init_users()
{
    $set_modules = false;
    static $cls = null;
    if ($cls != null)
    {
        return $cls;
    }
    include_once(ROOT_PATH . 'includes/modules/integrates/' . $GLOBALS['_CFG']['integrate_code'] . '.php');

    $cfg = unserialize($GLOBALS['_CFG']['integrate_config']);
    $cls = new $GLOBALS['_CFG']['integrate_code']($cfg);

    return $cls;
}

/**
 * 获得指定分类下的子分类的数组
 *
 * @access  public
 * @param   int     $cat_id     分类的ID
 * @param   int     $selected   当前选中分类的ID
 * @param   boolean $re_type    返回的类型: 值为真时返回下拉列表,否则返回数组
 * @param   int     $level      限定返回的级数。为0时返回所有级数
 * @param   int     $is_show_all 如果为true显示所有分类，如果为false隐藏不可见分类。
 * @return  mix
 */
function cat_list($cat_id = 0, $selected = 0, $re_type = true, $level = 0, $is_show_all = true)
{
    static $res = NULL;

    if ($res === NULL)
    {
		
        $data = read_static_cache('cat_pid_releate');
        if ($data === false)
        {
			
            $sql = "SELECT c.cat_id, c.cat_name_en,c.cat_name, c.measure_unit, c.parent_id, c.is_show,c.icmarts_index, c.show_in_nav, c.cat_logo, c.banner_img, c.grade, c.am_online_sale_num, c.hk_xianxia_sale_num, c.sort_order, COUNT(s.cat_id) AS has_children ".
                'FROM ' . $GLOBALS['ecs']->table('category') . " AS c ".
                "LEFT JOIN " . $GLOBALS['ecs']->table('category') . " AS s ON s.parent_id=c.cat_id ".
                "GROUP BY c.cat_id ".
                'ORDER BY c.parent_id, c.sort_order ASC';
            $res = $GLOBALS['db']->getAll($sql);

            $sql = "SELECT cat_id, COUNT(*) AS goods_num " .
                " FROM " . $GLOBALS['ecs']->table('goods') .
                " WHERE is_delete = 0 AND is_on_sale = 1 " .
                " GROUP BY cat_id";
            $res2 = $GLOBALS['db']->getAll($sql);

            $sql = "SELECT gc.cat_id, COUNT(*) AS goods_num " .
                " FROM " . $GLOBALS['ecs']->table('goods_cat') . " AS gc , " . $GLOBALS['ecs']->table('goods') . " AS g " .
                " WHERE g.goods_id = gc.goods_id AND g.is_delete = 0 AND g.is_on_sale = 1 " .
                " GROUP BY gc.cat_id";
            $res3 = $GLOBALS['db']->getAll($sql);

            $newres = array();
            foreach($res2 as $k=>$v)
            {
                $newres[$v['cat_id']] = $v['goods_num'];
                foreach($res3 as $ks=>$vs)
                {
                    if($v['cat_id'] == $vs['cat_id'])
                    {
                        $newres[$v['cat_id']] = $v['goods_num'] + $vs['goods_num'];
                    }
                }
            }

            foreach($res as $k=>$v)
            {
                $res[$k]['goods_num'] = !empty($newres[$v['cat_id']]) ? $newres[$v['cat_id']] : 0;
            }
            //如果数组过大，不采用静态缓存方式
            if (count($res) <= 1000)
            {
                write_static_cache('cat_pid_releate', $res);
            }
        }
        else
        {
            $res = $data;
        }
    }

    if (empty($res) == true)
    {
        return $re_type ? '' : array();
    }

    $options = cat_options($cat_id, $res); // 获得指定分类下的子分类的数组

    $children_level = 99999; //大于这个分类的将被删除
    if ($is_show_all == false)
    {
        foreach ($options as $key => $val)
        {
            if ($val['level'] > $children_level)
            {
                unset($options[$key]);
            }
            else
            {
                if ($val['is_show'] == 0)
                {
                    unset($options[$key]);
                    if ($children_level > $val['level'])
                    {
                        $children_level = $val['level']; //标记一下，这样子分类也能删除
                    }
                }
                else
                {
                    $children_level = 99999; //恢复初始值
                }
            }
        }
    }

    /* 截取到指定的缩减级别 */
    if ($level > 0)
    {
        if ($cat_id == 0)
        {
            $end_level = $level;
        }
        else
        {
            $first_item = reset($options); // 获取第一个元素
            $end_level  = $first_item['level'] + $level;
        }

        /* 保留level小于end_level的部分 */
        foreach ($options AS $key => $val)
        {
            if ($val['level'] >= $end_level)
            {
                unset($options[$key]);
            }
        }
    }

    if ($re_type == true)
    {
        $select = '';
        foreach ($options AS $var)
        {
            $select .= '<option value="' . $var['cat_id'] . '" ';
            $select .= ($selected == $var['cat_id']) ? "selected='ture'" : '';
            $select .= '>';
            if ($var['level'] > 0)
            {
                $select .= str_repeat('&nbsp;', $var['level'] * 4);
            }
            $select .= htmlspecialchars(addslashes($var['cat_name']), ENT_QUOTES) . '</option>';
        }

        return $select;
    }
    else
    {
        foreach ($options AS $key => $value)
        {
            $options[$key]['url'] = build_uri('category', array('cid' => $value['cat_id']), $value['cat_name']);
        }

        return $options;
    }
}

/**
 * 过滤和排序所有分类，返回一个带有缩进级别的数组
 *
 * @access  private
 * @param   int     $cat_id     上级分类ID
 * @param   array   $arr        含有所有分类的数组
 * @param   int     $level      级别
 * @return  void
 */
function cat_options($spec_cat_id, $arr)
{
    static $cat_options = array();

    if (isset($cat_options[$spec_cat_id]))
    {
        return $cat_options[$spec_cat_id];
    }

    if (!isset($cat_options[0]))
    {
        $level = $last_cat_id = 0;
        $options = $cat_id_array = $level_array = array();
       
        $data = read_static_cache('cat_option_static');
       
        if ($data === false)
        {
            while (!empty($arr))
            {
                foreach ($arr AS $key => $value)
                {
                    $cat_id = $value['cat_id'];
                    if ($level == 0 && $last_cat_id == 0)
                    {
                        if ($value['parent_id'] > 0)
                        {
                            break;
                        }

                        $options[$cat_id]          = $value;
                        $options[$cat_id]['level'] = $level;
                        $options[$cat_id]['id']    = $cat_id;
                        $options[$cat_id]['name']  = $value['cat_name'];
						$options[$cat_id]['name_en']  = $value['cat_name_en'];
                        unset($arr[$key]);

                        if ($value['has_children'] == 0)
                        {
                            continue;
                        }
                        $last_cat_id  = $cat_id;
                        $cat_id_array = array($cat_id);
                        $level_array[$last_cat_id] = ++$level;
                        continue;
                    }

                    if ($value['parent_id'] == $last_cat_id)
                    {
                        $options[$cat_id]          = $value;
                        $options[$cat_id]['level'] = $level;
                        $options[$cat_id]['id']    = $cat_id;
                        $options[$cat_id]['name']  = $value['cat_name'];
						$options[$cat_id]['name_en']  = $value['cat_name_en'];
                        unset($arr[$key]);

                        if ($value['has_children'] > 0)
                        {
                            if (end($cat_id_array) != $last_cat_id)
                            {
                                $cat_id_array[] = $last_cat_id;
                            }
                            $last_cat_id    = $cat_id;
                            $cat_id_array[] = $cat_id;
                            $level_array[$last_cat_id] = ++$level;
                        }
                    }
                    elseif ($value['parent_id'] > $last_cat_id)
                    {
                        break;
                    }
                }

                $count = count($cat_id_array);
                if ($count > 1)
                {
                    $last_cat_id = array_pop($cat_id_array);
                }
                elseif ($count == 1)
                {
                    if ($last_cat_id != end($cat_id_array))
                    {
                        $last_cat_id = end($cat_id_array);
                    }
                    else
                    {
                        $level = 0;
                        $last_cat_id = 0;
                        $cat_id_array = array();
                        continue;
                    }
                }

                if ($last_cat_id && isset($level_array[$last_cat_id]))
                {
                    $level = $level_array[$last_cat_id];
                }
                else
                {
                    $level = 0;
                }
            }
            //如果数组过大，不采用静态缓存方式
            if (count($options) <= 2000)
            {
                write_static_cache('cat_option_static', $options);
            }
        }
        else
        {
            $options = $data;
        }
        $cat_options[0] = $options;
    }
    else
    {
        $options = $cat_options[0];
    }

    if (!$spec_cat_id)
    {
        return $options;
    }
    else
    {
        if (empty($options[$spec_cat_id]))
        {
            return array();
        }

        $spec_cat_id_level = $options[$spec_cat_id]['level'];

        foreach ($options AS $key => $value)
        {
            if ($key != $spec_cat_id)
            {
                unset($options[$key]);
            }
            else
            {
                break;
            }
        }

        $spec_cat_id_array = array();
        foreach ($options AS $key => $value)
        {
            if (($spec_cat_id_level == $value['level'] && $value['cat_id'] != $spec_cat_id) ||
                ($spec_cat_id_level > $value['level']))
            {
                break;
            }
            else
            {
                $spec_cat_id_array[$key] = $value;
            }
        }
        $cat_options[$spec_cat_id] = $spec_cat_id_array;

        return $spec_cat_id_array;
    }
}


/**
 * 过滤和排序所有分类，返回一个带有缩进级别的数组
 *
 * @access  private
 * @param   int     $cat_id     上级分类ID
 * @param   array   $arr        含有所有分类的数组
 * @param   int     $level      级别
 * @return  void
 */
function cat_options_test($spec_cat_id, $arr)
{
	static $cat_options = array();

	if (isset($cat_options[$spec_cat_id]))
	{
		return $cat_options[$spec_cat_id];
	}

	if (!isset($cat_options[0]))
	{
		$level = $last_cat_id = 0;
		$options = $cat_id_array = $level_array = array();
		
		$data = read_static_cache('cat_option_static');
		
		if ($data === false)
		{
			$i=0;
			//var_dump($arr);
			$arrs = $arr;
			$z=count($arrs);
			
			while ($z>0)//while (!empty($arrs))
			{
			
				$z= $z-1;
				
				foreach ($arr AS $key => $value)
				{
					
					
					$cat_id = $value['cat_id'];
					if ($level == 0 && $last_cat_id == 0)
					{
						
						
						if ($value['parent_id'] > 0)
						{
							$options[$cat_id]          = $value;
							$options[$cat_id]['level'] = $level;
							$options[$cat_id]['id']    = $cat_id;
							$options[$cat_id]['name']  = $value['cat_name'];
							unset($arrs[$key]);
							break;
						}
						
						
						
						$options[$cat_id]          = $value;
						$options[$cat_id]['level'] = $level;
						$options[$cat_id]['id']    = $cat_id;
						$options[$cat_id]['name']  = $value['cat_name'];
						unset($arr[$key]);

						if ($value['has_children'] == 0)
						{
							continue;
						}
						$last_cat_id  = $cat_id;
						$cat_id_array = array($cat_id);
						$level_array[$last_cat_id] = ++$level;
						continue;
					}

					
					
					if ($value['parent_id'] == $last_cat_id)
					{
						$options[$cat_id]          = $value;
						$options[$cat_id]['level'] = $level;
						$options[$cat_id]['id']    = $cat_id;
						$options[$cat_id]['name']  = $value['cat_name'];
						unset($arr[$key]);

						if ($value['has_children'] > 0)
						{
							if (end($cat_id_array) != $last_cat_id)
							{
								$cat_id_array[] = $last_cat_id;
							}
							$last_cat_id    = $cat_id;
							$cat_id_array[] = $cat_id;
							$level_array[$last_cat_id] = ++$level;
						}
					}
					elseif ($value['parent_id'] > $last_cat_id)
					{
						break;
					}
					
				}

				$count = count($cat_id_array);
				if ($count > 1)
				{
					$last_cat_id = array_pop($cat_id_array);
				}
				elseif ($count == 1)
				{
					if ($last_cat_id != end($cat_id_array))
					{
						$last_cat_id = end($cat_id_array);
					}
					else
					{
						$level = 0;
						$last_cat_id = 0;
						$cat_id_array = array();
						continue;
					}
				}

				if ($last_cat_id && isset($level_array[$last_cat_id]))
				{
					$level = $level_array[$last_cat_id];
				}
				else
				{
					$level = 0;
				}
				
				
				
			}
			
			//如果数组过大，不采用静态缓存方式
			if (count($options) <= 2000)
			{
				write_static_cache('cat_option_static', $options);
			}
		}
		else
		{
			$options = $data;
		}
		$cat_options[0] = $options;
	}
	else
	{
		$options = $cat_options[0];
	}

	if (!$spec_cat_id)
	{
		return $options;
	}
	else
	{
		if (empty($options[$spec_cat_id]))
		{
			return array();
		}

		$spec_cat_id_level = $options[$spec_cat_id]['level'];

		foreach ($options AS $key => $value)
		{
			if ($key != $spec_cat_id)
			{
				unset($options[$key]);
			}
			else
			{
				break;
			}
		}

		$spec_cat_id_array = array();
		foreach ($options AS $key => $value)
		{
			if (($spec_cat_id_level == $value['level'] && $value['cat_id'] != $spec_cat_id) ||
			($spec_cat_id_level > $value['level']))
			{
				break;
			}
			else
			{
				$spec_cat_id_array[$key] = $value;
			}
		}
		$cat_options[$spec_cat_id] = $spec_cat_id_array;

		return $spec_cat_id_array;
	}
}
/**
 * 载入配置信息
 *
 * @access  public
 * @return  array
 */
function load_config()
{
    $arr = array();

    $data = read_static_cache('shop_config');
    if ($data === false)
    {
        $sql = 'SELECT code, value FROM ' . $GLOBALS['ecs']->table('shop_config') . ' WHERE parent_id > 0';
        $res = $GLOBALS['db']->getAll($sql);

        foreach ($res AS $row)
        {
            $arr[$row['code']] = $row['value'];
        }

        /* 对数值型设置处理 */
        $arr['watermark_alpha']      = intval($arr['watermark_alpha']);
        $arr['market_price_rate']    = floatval($arr['market_price_rate']);
        $arr['integral_scale']       = floatval($arr['integral_scale']);
        //$arr['integral_percent']     = floatval($arr['integral_percent']);
        $arr['cache_time']           = intval($arr['cache_time']);
        $arr['thumb_width']          = intval($arr['thumb_width']);
        $arr['thumb_height']         = intval($arr['thumb_height']);
        $arr['image_width']          = intval($arr['image_width']);
        $arr['image_height']         = intval($arr['image_height']);
        $arr['best_number']          = !empty($arr['best_number']) && intval($arr['best_number']) > 0 ? intval($arr['best_number'])     : 3;
        $arr['new_number']           = !empty($arr['new_number']) && intval($arr['new_number']) > 0 ? intval($arr['new_number'])      : 3;
        $arr['hot_number']           = !empty($arr['hot_number']) && intval($arr['hot_number']) > 0 ? intval($arr['hot_number'])      : 3;
        $arr['promote_number']       = !empty($arr['promote_number']) && intval($arr['promote_number']) > 0 ? intval($arr['promote_number'])  : 3;
        $arr['top_number']           = intval($arr['top_number'])      > 0 ? intval($arr['top_number'])      : 10;
        $arr['history_number']       = intval($arr['history_number'])  > 0 ? intval($arr['history_number'])  : 5;
        $arr['comments_number']      = intval($arr['comments_number']) > 0 ? intval($arr['comments_number']) : 5;
        $arr['article_number']       = intval($arr['article_number'])  > 0 ? intval($arr['article_number'])  : 5;
        $arr['page_size']            = intval($arr['page_size'])       > 0 ? intval($arr['page_size'])       : 10;
        $arr['bought_goods']         = intval($arr['bought_goods']);
        $arr['goods_name_length']    = intval($arr['goods_name_length']);
        $arr['top10_time']           = intval($arr['top10_time']);
        $arr['goods_gallery_number'] = intval($arr['goods_gallery_number']) ? intval($arr['goods_gallery_number']) : 5;
        $arr['no_picture']           = !empty($arr['no_picture']) ? str_replace('../', './', $arr['no_picture']) : 'images/no_picture.gif'; // 修改默认商品图片的路径
        $arr['qq']                   = !empty($arr['qq']) ? $arr['qq'] : '';
        $arr['ww']                   = !empty($arr['ww']) ? $arr['ww'] : '';
        $arr['default_storage']      = isset($arr['default_storage']) ? intval($arr['default_storage']) : 1;
        $arr['min_goods_amount']     = isset($arr['min_goods_amount']) ? floatval($arr['min_goods_amount']) : 0;
        $arr['one_step_buy']         = empty($arr['one_step_buy']) ? 0 : 1;
        $arr['invoice_type']         = empty($arr['invoice_type']) ? array('type' => array(), 'rate' => array()) : unserialize($arr['invoice_type']);
        $arr['show_order_type']      = isset($arr['show_order_type']) ? $arr['show_order_type'] : 0;    // 显示方式默认为列表方式
        $arr['help_open']            = isset($arr['help_open']) ? $arr['help_open'] : 1;    // 显示方式默认为列表方式

        if (!isset($GLOBALS['_CFG']['ecs_version']))
        {
            /* 如果没有版本号则默认为2.0.5 */
            $GLOBALS['_CFG']['ecs_version'] = 'v2.0.5';
        }

        //限定语言项
        $lang_array = array('zh_cn', 'zh_tw', 'en_us');
        if (empty($arr['lang']) || !in_array($arr['lang'], $lang_array))
        {
            $arr['lang'] = 'zh_cn'; // 默认语言为简体中文
        }

        if (empty($arr['integrate_code']))
        {
            $arr['integrate_code'] = 'ecshop'; // 默认的会员整合插件为 ecshop
        }
        write_static_cache('shop_config', $arr);
    }
    else
    {
        $arr = $data;
    }

    return $arr;
}

/**
 * 取得品牌列表
 * @return array 品牌列表 id => name
 */
function get_brand_list()
{
    $sql = 'SELECT brand_id, brand_name FROM ' . $GLOBALS['ecs']->table('brand') . ' ORDER BY sort_order,brand_name';
    $res = $GLOBALS['db']->getAll($sql);

    $brand_list = array();
    foreach ($res AS $row)
    {
        $brand_list[$row['brand_id']] = addslashes($row['brand_name']);
    }

    return $brand_list;
}

/**
 * 取得地区列表
 * @return array 地区列表 id => name
 */
function get_rates_list()
{
    $sql = 'SELECT area_exchange_rate_id, area_name FROM ' . $GLOBALS['ecs']->table('area_exchange_rate') . ' ORDER BY area_exchange_rate_id';
    $res = $GLOBALS['db']->getAll($sql);

    $brand_list = array();
    foreach ($res AS $row)
    {
        $brand_list[$row['area_exchange_rate_id']] = addslashes($row['area_name']);
    }

    return $brand_list;
}

/**
 * 获得某个分类下
 *
 * @access  public
 * @param   int     $cat
 * @return  array
 */
function get_brands($cat = 0, $app = 'brand')
{
    global $page_libs;
    $template = basename(PHP_SELF);
    $template = substr($template, 0, strrpos($template, '.'));
    include_once(ROOT_PATH . ADMIN_PATH . '/includes/lib_template.php');
    static $static_page_libs = null;
    if ($static_page_libs == null)
    {
        $static_page_libs = $page_libs;
    }

    $children = ($cat > 0) ? ' AND ' . get_children($cat) : '';

    $sql = "SELECT b.brand_id, b.brand_name, b.brand_logo, b.brand_desc, COUNT(*) AS goods_num, IF(b.brand_logo > '', '1', '0') AS tag ".
        "FROM " . $GLOBALS['ecs']->table('brand') . "AS b, ".
        $GLOBALS['ecs']->table('goods') . " AS g ".
        "WHERE g.brand_id = b.brand_id $children AND is_show = 1 " .
        " AND g.is_on_sale = 1 AND g.is_alone_sale = 1 AND g.is_delete = 0 ".
        "GROUP BY b.brand_id HAVING goods_num > 0 ORDER BY brand_name ASC, b.sort_order ASC";
    if (isset($static_page_libs[$template]['/library/brands.lbi']))
    {
        $num = get_library_number("brands");
        $sql .= " LIMIT $num ";
    }
    $row = $GLOBALS['db']->getAll($sql);

    foreach ($row AS $key => $val)
    {
        $row[$key]['url'] = build_uri($app, array('cid' => $cat, 'bid' => $val['brand_id']), $val['brand_name']);
        $row[$key]['brand_desc'] = htmlspecialchars($val['brand_desc'],ENT_QUOTES);
    }

    return $row;
}


function get_brands_is_enabled($cat = 0, $app = 'brand')
{
    global $page_libs;
    $template = basename(PHP_SELF);
    $template = substr($template, 0, strrpos($template, '.'));
    include_once(ROOT_PATH . ADMIN_PATH . '/includes/lib_template.php');
    static $static_page_libs = null;
    if ($static_page_libs == null)
    {
        $static_page_libs = $page_libs;
    }

    $children = ($cat > 0) ? ' AND ' . get_children($cat) : '';

    $sql = "SELECT b.brand_id, b.brand_name, b.brand_logo,b.areaid, b.brand_desc, COUNT(*) AS goods_num, IF(b.brand_logo > '', '1', '0') AS tag ".
        "FROM " . $GLOBALS['ecs']->table('brand') . "AS b, ".
        $GLOBALS['ecs']->table('goods') . " AS g ".
        "WHERE g.brand_id = b.brand_id $children AND b.is_show = 1 AND areaid like '%".$_SESSION['area_rate_id']."%' " .
        " AND g.is_on_sale = 1 AND b.is_enabled = 1 AND g.is_alone_sale = 1 AND g.is_delete = 0 ".
        "GROUP BY b.brand_id HAVING goods_num > 0 ORDER BY tag DESC, b.sort_order ASC";

    if (isset($static_page_libs[$template]['/library/brands.lbi']))
    {
        $num = get_library_number("brands");
        $sql .= " LIMIT 6 ";
    }
    $row = $GLOBALS['db']->getAll($sql);

    foreach ($row AS $key => $val)
    {
        $row[$key]['url'] = build_uri($app, array('cid' => $cat, 'bid' => $val['brand_id']), $val['brand_name']);
        $row[$key]['brand_desc'] = htmlspecialchars($val['brand_desc'],ENT_QUOTES);
    }

    return $row;
}
/**
 *  所有的促销活动信息
 *
 * @access  public
 * @return  array
 */
function get_promotion_info($goods_id = '',$lang_s = 'zh-tw')
{
    $snatch = array();
    $group = array();
    $auction = array();
    $package = array();
    $favourable = array();

    $gmtime = gmtime();
    $sql = 'SELECT act_id, act_name,act_name_en, act_type,ext_info, start_time, end_time FROM ' . $GLOBALS['ecs']->table('goods_activity') . " WHERE is_finished=0 AND start_time <= '$gmtime' AND end_time >= '$gmtime' and areaid like '%".$_SESSION['area_rate_id']."%'";

    if(!empty($goods_id))
    {
        $sql .= " AND goods_id = '$goods_id'";
    }
    $res = $GLOBALS['db']->getAll($sql);
    foreach ($res as $data)
    {
        switch ($data['act_type'])
        {
            case GAT_SNATCH: //夺宝奇兵
                $snatch[$data['act_id']]['act_name'] = $data['act_name'];
				$snatch[$data['act_id']]['act_name_en'] = $data['act_name_en'];
                $snatch[$data['act_id']]['url'] = build_uri('snatch', array('sid' => $data['act_id']));
                $snatch[$data['act_id']]['time'] = sprintf($GLOBALS['_LANG']['promotion_time'], local_date('Y-m-d', $data['start_time']), local_date('Y-m-d', $data['end_time']));
                $snatch[$data['act_id']]['sort'] = $data['start_time'];
                $snatch[$data['act_id']]['start_time'] = local_date('Y-m-d', $data['start_time']);
                $snatch[$data['act_id']]['end_time'] = local_date('Y-m-d', $data['end_time']);
                $snatch[$data['act_id']]['type'] = 'snatch';
                break;

            case GAT_GROUP_BUY: //团购
                $group[$data['act_id']]['act_name'] = $data['act_name'];
				$group[$data['act_id']]['act_name_en'] = $data['act_name_en'];
                $group[$data['act_id']]['url'] = build_uri('group_buy', array('gbid' => $data['act_id']));
                $group[$data['act_id']]['time'] = sprintf($GLOBALS['_LANG']['promotion_time'], local_date('Y-m-d', $data['start_time']), local_date('Y-m-d', $data['end_time']));
                $group[$data['act_id']]['sort'] = $data['start_time'];
                $group[$data['act_id']]['start_time'] = local_date('Y-m-d', $data['start_time']);
                $group[$data['act_id']]['end_time'] = local_date('Y-m-d', $data['end_time']);
                $group[$data['act_id']]['type'] = 'group_buy';
                break;

            case GAT_AUCTION: //拍卖
                $auction[$data['act_id']]['act_name'] = $data['act_name'];
				$auction[$data['act_id']]['act_name_en'] = $data['act_name_en'];
                $auction[$data['act_id']]['url'] = build_uri('auction', array('auid' => $data['act_id']));
                $auction[$data['act_id']]['time'] = sprintf($GLOBALS['_LANG']['promotion_time'], local_date('Y-m-d', $data['start_time']), local_date('Y-m-d', $data['end_time']));
                $auction[$data['act_id']]['sort'] = $data['start_time'];
                $auction[$data['act_id']]['start_time'] = local_date('Y-m-d', $data['start_time']);
                $auction[$data['act_id']]['end_time'] = local_date('Y-m-d', $data['end_time']);
                $auction[$data['act_id']]['type'] = 'auction';
                break;

            case GAT_PACKAGE: //礼包
                $package[$data['act_id']]['act_name'] = $data['act_name'];
				$package[$data['act_id']]['act_name_en'] = $data['act_name_en'];
                $package[$data['act_id']]['url'] = 'package.php#' . $data['act_id'];
                $package[$data['act_id']]['time'] = sprintf($GLOBALS['_LANG']['promotion_time'], local_date('Y-m-d', $data['start_time']), local_date('Y-m-d', $data['end_time']));
                $package[$data['act_id']]['sort'] = $data['start_time'];
                $package[$data['act_id']]['start_time'] = local_date('Y-m-d', $data['start_time']);
                $package[$data['act_id']]['end_time'] = local_date('Y-m-d', $data['end_time']);
                $package[$data['act_id']]['type'] = 'package';
                break;
        }
    }

    $user_rank = ',' . $_SESSION['user_rank'] . ',';
    $favourable = array();
    $sql = 'SELECT act_id,xiaoguo_image, act_range, act_range_ext,act_type, act_name,act_name_en,buy, start_time, end_time FROM ' . $GLOBALS['ecs']->table('favourable_activity') . " WHERE start_time <= '$gmtime' and  act_type<>0  AND end_time >= '$gmtime'and areaid like '%".$_SESSION['area_rate_id']."%'  ";
    if(!empty($goods_id))
    {
        $sql .= " AND CONCAT(',', user_rank, ',') LIKE '%" . $user_rank . "%'";
        $sql .= " AND act_range_ext LIKE '%" . $goods_id . "%'";;
    }
   
    $res= $GLOBALS['db']->getAll($sql);
	
    foreach ($res as $key=>$value)
    {
    	$goods_list = explode(',', $value['act_range_ext']);
    	$i = 0;
    	foreach ($goods_list as $k=>$v)
    	{
    		if($v == $goods_id)
    		{
    			$i = 1;
    			break;
    		}
    	}
    	if($i==0)
    	{
    		unset($res[$key]);
    	}
    }
   
    if(empty($goods_id))
    {
        foreach ($res as $rows)
        {
			
            $favourable[$rows['act_id']]['act_name'] = $rows['act_name'];
			if(isset($lang_s)&&$lang_s != 'zh-tw'&&isset($rows['act_name_en']))
			{
				$favourable[$rows['act_id']]['act_name'] = $rows['act_name_en'];
				
			}
			
			$favourable[$rows['act_id']]['act_name_en'] = $rows['act_name_en'];
            $favourable[$rows['act_id']]['xiaoguo_image'] = $rows['xiaoguo_image'];
            
            $favourable[$rows['act_id']]['url'] = build_uri('activity_son', ['cid' => $rows['act_id']], '');
            
            $favourable[$rows['act_id']]['time'] = sprintf($GLOBALS['_LANG']['promotion_time'], local_date('Y-m-d', $rows['start_time']), local_date('Y-m-d', $rows['end_time']));
            $favourable[$rows['act_id']]['sort'] = $rows['start_time'];
            $favourable[$rows['act_id']]['type'] = 'favourable';
            $favourable[$rows['act_id']]['buy'] = $rows['buy'];
            $favourable[$rows['act_id']]['start_time'] = local_date('Y-m-d', $rows['start_time']);
            $favourable[$rows['act_id']]['end_time'] = local_date('Y-m-d', $rows['end_time']);
            $favourable[$rows['act_id']]['act_type'] = $rows['act_type'];
            $favourable[$rows['act_id']]['act_range'] = $rows['act_range'];
            
        }
    }
    else
    {
        $sql = "SELECT cat_id, brand_id FROM " . $GLOBALS['ecs']->table('goods') .
            "WHERE goods_id = '$goods_id'";
        $row = $GLOBALS['db']->getRow($sql);
        $category_id = $row['cat_id'];
        $brand_id = $row['brand_id'];

        foreach ($res as $rows)
        {
        	
            if ($rows['act_range'] == FAR_ALL)
            {
                $favourable[$rows['act_id']]['act_name'] = $rows['act_name'];
				if(isset($lang_s)&&$lang_s != 'zh-tw'&&isset($rows['act_name_en']))
				{
					$favourable[$rows['act_id']]['act_name'] = $rows['act_name_en'];
				}
				$favourable[$rows['act_id']]['act_name_en'] = $rows['act_name_en'];
                $favourable[$rows['act_id']]['xiaoguo_image'] = $rows['xiaoguo_image'];
	            	$favourable[$rows['act_id']]['url'] = build_uri('activity_son', ['cid' => $rows['act_id']], '');
	           
                $favourable[$rows['act_id']]['time'] = sprintf($GLOBALS['_LANG']['promotion_time'], local_date('Y-m-d', $rows['start_time']), local_date('Y-m-d', $rows['end_time']));
                $favourable[$rows['act_id']]['sort'] = $rows['start_time'];
                $favourable[$rows['act_id']]['type'] = 'favourable';
                $favourable[$rows['act_id']]['buy'] = $rows['buy'];
                $favourable[$rows['act_id']]['start_time'] = local_date('Y-m-d', $rows['start_time']);
                $favourable[$rows['act_id']]['end_time'] = local_date('Y-m-d', $rows['end_time']);
                $favourable[$rows['act_id']]['act_type'] = $rows['act_type'];
                $favourable[$rows['act_id']]['act_range'] = $rows['act_range'];
            }
            elseif ($rows['act_range'] == 10)
            {
                /* 找出分类id的子分类id */
                $id_list = array();
                $raw_id_list = explode(',', $rows['act_range_ext']);
                foreach ($raw_id_list as $id)
                {
                    $id_list = array_merge($id_list, array_keys(cat_list($id, 0, false)));
                }
                $ids = join(',', array_unique($id_list));

                if (strpos(',' . $ids . ',', ',' . $category_id . ',') !== false)
                {
                    $favourable[$rows['act_id']]['act_name'] = $rows['act_name'];
					$favourable[$rows['act_id']]['act_name_en'] = $rows['act_name_en'];
                    $favourable[$rows['act_id']]['xiaoguo_image'] = $rows['xiaoguo_image'];
		                if($rows['act_range'] == 3)
		            {
		            	$favourable[$rows['act_id']]['url'] = build_uri('activity_son', ['cid' => $rows['act_id']], '');
		            }else 
		            {
		            	$favourable[$rows['act_id']]['url'] = 'activity.php';
		            }
                    $favourable[$rows['act_id']]['time'] = sprintf($GLOBALS['_LANG']['promotion_time'], local_date('Y-m-d', $rows['start_time']), local_date('Y-m-d', $rows['end_time']));
                    $favourable[$rows['act_id']]['sort'] = $rows['start_time'];
                    $favourable[$rows['act_id']]['type'] = 'favourable';
                    $favourable[$rows['act_id']]['buy'] = $rows['buy'];
                    $favourable[$rows['act_id']]['start_time'] = local_date('Y-m-d', $rows['start_time']);
                    $favourable[$rows['act_id']]['end_time'] = local_date('Y-m-d', $rows['end_time']);
                    $favourable[$rows['act_id']]['act_type'] = $rows['act_type'];
                    $favourable[$rows['act_id']]['act_range'] = $rows['act_range'];
                }
            }
            elseif ($rows['act_range'] == 10)//FAR_BRAND
            {
                if (strpos(',' . $rows['act_range_ext'] . ',', ',' . $brand_id . ',') !== false)
                {
                    $favourable[$rows['act_id']]['act_name'] = $rows['act_name'];
					if(isset($lang_s)&&$lang_s != 'zh-tw'&&isset($rows['act_name_en']))
						{
							$favourable[$rows['act_id']]['act_name'] = $rows['act_name_en'];
						}
					$favourable[$rows['act_id']]['act_name_en'] = $rows['act_name_en'];
                    $favourable[$rows['act_id']]['xiaoguo_image'] = $rows['xiaoguo_image'];
		                if($rows['act_range'] == 3)
		            {
		            	$favourable[$rows['act_id']]['url'] = build_uri('activity_son', ['cid' => $rows['act_id']], '');
		            }else 
		            {
		            	$favourable[$rows['act_id']]['url'] = 'activity.php';
		            }
                    $favourable[$rows['act_id']]['time'] = sprintf($GLOBALS['_LANG']['promotion_time'], local_date('Y-m-d', $rows['start_time']), local_date('Y-m-d', $rows['end_time']));
                    $favourable[$rows['act_id']]['sort'] = $rows['start_time'];
                    $favourable[$rows['act_id']]['type'] = 'favourable';
                    $favourable[$rows['act_id']]['buy'] = $rows['buy'];
                    $favourable[$rows['act_id']]['start_time'] = local_date('Y-m-d', $rows['start_time']);
                    $favourable[$rows['act_id']]['end_time'] = local_date('Y-m-d', $rows['end_time']);
                    $favourable[$rows['act_id']]['act_type'] = $rows['act_type'];
                    $favourable[$rows['act_id']]['act_range'] = $rows['act_range'];
                }
            }
            elseif ($rows['act_range'] == FAR_GOODS||$rows['act_range'] ==FAR_BRAND||$rows['act_range'] ==FAR_CATEGORY)
            {
            	
                if (strpos(',' . $rows['act_range_ext'] . ',', ',' . $goods_id . ',') !== false)
                {}
                    $favourable[$rows['act_id']]['act_name'] = $rows['act_name'];
					if(isset($lang_s)&&$lang_s != 'zh-tw'&&isset($rows['act_name_en']))
						{
							$favourable[$rows['act_id']]['act_name'] = $rows['act_name_en'];
						}
					$favourable[$rows['act_id']]['act_name_en'] = $rows['act_name_en'];
                    $favourable[$rows['act_id']]['xiaoguo_image'] = $rows['xiaoguo_image'];
		           
		            	$favourable[$rows['act_id']]['url'] = build_uri('activity_son', ['cid' => $rows['act_id']], '');
		           
		            
                    $favourable[$rows['act_id']]['time'] = sprintf('的時間為%s到%s，趕快來搶吧！', local_date('Y-m-d', $rows['start_time']), local_date('Y-m-d', $rows['end_time']));
                    $favourable[$rows['act_id']]['sort'] = $rows['start_time'];
                    $favourable[$rows['act_id']]['type'] = 'favourable';
                    $favourable[$rows['act_id']]['buy'] = $rows['buy'];
                    $favourable[$rows['act_id']]['start_time'] = local_date('Y-m-d', $rows['start_time']);
                    $favourable[$rows['act_id']]['end_time'] = local_date('Y-m-d', $rows['end_time']);
                    $favourable[$rows['act_id']]['act_type'] = $rows['act_type'];
                    $favourable[$rows['act_id']]['act_range'] = $rows['act_range'];
                
            }
        }
    }

//    if(!empty($goods_id))
//    {
//        return array('snatch'=>$snatch, 'group_buy'=>$group, 'auction'=>$auction, 'favourable'=>$favourable);
//    }

    $sort_time = array();
    $arr = array_merge($snatch, $group, $auction, $package, $favourable);
    foreach($arr as $key => $value)
    {
        $sort_time[] = $value['sort'];
    }
    array_multisort($sort_time, SORT_NUMERIC, SORT_DESC, $arr);

    return $arr;
}

/**
 * 获得指定分类下所有底层分类的ID
 *
 * @access  public
 * @param   integer     $cat        指定的分类ID
 * @return  string
 */
function get_children($cat = 0)
{
    return 'g.cat_id ' . db_create_in(array_unique(array_merge(array($cat), array_keys(cat_list($cat, 0, false)))));
}

/**
 * 获得指定分类下所有底层分类的ID
 *
 * @access  public
 * @param   integer     $cat        指定的分类ID
 * @return  string
 */
function get_children1($cat = 0)
{

	
	$item_list = array_unique(array_merge(array($cat), array_keys(cat_list($cat, 0, false))));
	if (empty($item_list))
	{
		
		return array_keys(cat_list($cat, 0, false) ). " IN ('') ";
	}else 
	{
		//排除icmarts 不显示
		$sql = "SELECT cat_id FROM ".$GLOBALS['ecs']->table('category'). " where cat_id ".db_create_in($item_list)." AND icmarts_index=1 ";
		$list =  $GLOBALS['db']->GetAll($sql);
		$tring_cat = '';
		foreach ($list as $key=>$value)
		{
			$tring_cat = $tring_cat.$value['cat_id'].',';
		}
		$tring_cat = substr($tring_cat,0,strlen($tring_cat)-1);
		
		return 'g.cat_id ' . " IN (".$tring_cat.") ";
	}
	
}

/**
 * 获得指定文章分类下所有底层分类的ID
 *
 * @access  public
 * @param   integer     $cat        指定的分类ID
 *
 * @return void
 */
function get_article_children ($cat = 0)
{
    return db_create_in(array_unique(array_merge(array($cat), array_keys(article_cat_list($cat, 0, false)))), 'cat_id');
}

/**
 * 获取邮件模板
 *
 * @access  public
 * @param:  $tpl_name[string]       模板代码
 *
 * @return array
 */
function get_mail_template($tpl_name)
{
    $sql = 'SELECT template_subject, is_html, template_content FROM ' . $GLOBALS['ecs']->table('mail_templates') . " WHERE template_code = '$tpl_name'";

    return $GLOBALS['db']->GetRow($sql);

}

/**
 * 记录订单操作记录
 *
 * @access  public
 * @param   string  $order_sn           订单编号
 * @param   integer $order_status       订单状态
 * @param   integer $shipping_status    配送状态
 * @param   integer $pay_status         付款状态
 * @param   string  $note               备注
 * @param   string  $username           用户名，用户自己的操作则为 buyer
 * @return  void
 */
function order_action($order_sn, $order_status, $shipping_status, $pay_status, $note = '', $username = null, $place = 0)
{
    if (is_null($username))
    {
        $username = $_SESSION['admin_name'];
    }

    $sql = 'INSERT INTO ' . $GLOBALS['ecs']->table('order_action') .
        ' (order_id, action_user, order_status, shipping_status, pay_status, action_place, action_note, log_time) ' .
        'SELECT ' .
        "order_id, '$username', '$order_status', '$shipping_status', '$pay_status', '$place', '$note', '" .gmtime() . "' " .
        'FROM ' . $GLOBALS['ecs']->table('order_info') . " WHERE order_sn = '$order_sn'";
    $GLOBALS['db']->query($sql);
}

/**
 * 格式化商品价格
 *
 * @access  public
 * @param   float   $price  商品价格
 * @return  string
 */
function price_format($price, $change_price = true)
{
    //clear_all_files();//清除缓存
    if(empty($_SESSION['currency_code']))
    {
        $_SESSION['currency_code'] = $GLOBALS['db']->GetOne("SELECT code FROM " .$GLOBALS['ecs']->table('currencies') . " WHERE default_currency = 1");//用于后台订单列表
    }

    $currency = $GLOBALS['db']->GetRow("SELECT * FROM " .$GLOBALS['ecs']->table('currencies') . " WHERE code ='".$_SESSION['currency_code'] ."'" );

    //$price = $price*$currency['rate'];// 原价格*当前选择的汇率

    if ($change_price && defined('ECS_ADMIN') === false && $change_price<>1&&1<>1)//price_format($goods_price, false);false为执行价格显示的规则
    {
        switch ($GLOBALS['_CFG']['price_format'])
        {
            case 0:
                $price = number_format($price, 2, '.', '');
                break;
            case 1: // 保留不为 0 的尾数
                $price = preg_replace('/(.*)(\\.)([0-9]*?)0+$/', '\1\2\3', number_format($price, 2, '.', ''));

                if (substr($price, -1) == '.')
                {
                    $price = substr($price, 0, -1);
                }
                break;
            case 2: // 不四舍五入，保留1位
                $price = substr(number_format($price, 2, '.', ''), 0, -1);
                break;
            case 3: // 直接取整
                $price = intval($price);
                break;
            case 4: // 四舍五入，保留 1 位
                $price = number_format($price, 1, '.', '');
                break;
            case 5: // 先四舍五入，不保留小数
                $price = round($price);
                break;
        }
    }
    else
    {
        if(empty($price))
        {
            $price = 0;
        }
        //$price = number_format($price, 2, '.', '');
        $price = ceil($price);
    }

    //return sprintf($GLOBALS['_CFG']['currency_format'], $price);
	if(isset($_SESSION['area_rate_code']))
	{
    return $_SESSION['area_rate_code']."  $". $price .$currency['symbol_right'];
	}else
	{
		return "  $". $price .$currency['symbol_right'];
	}
}

/**
 * 格式化商品价格
 *
 * @access  public
 * @param   float   $price  商品价格
 * @return  string
 */
function price_format_app($price,$rate_areaid, $change_price = true)
{
	//clear_all_files();//清除缓存
	
		$currency_code= $GLOBALS['db']->GetOne("SELECT code FROM " .$GLOBALS['ecs']->table('currencies') . " WHERE default_currency = 1 and area_exchange_rate_id=".$rate_areaid);//用于后台订单列表
	

	$currency = $GLOBALS['db']->GetRow("SELECT * FROM " .$GLOBALS['ecs']->table('currencies') . " WHERE code ='".$currency_code ."'" );

	//$price = $price*$currency['rate'];// 原价格*当前选择的汇率

	if ($change_price && defined('ECS_ADMIN') === false)//price_format($goods_price, false);false为执行价格显示的规则
	{
		switch ($GLOBALS['_CFG']['price_format'])
		{
			case 0:
				$price = number_format($price, 2, '.', '');
				break;
			case 1: // 保留不为 0 的尾数
				$price = preg_replace('/(.*)(\\.)([0-9]*?)0+$/', '\1\2\3', number_format($price, 2, '.', ''));

				if (substr($price, -1) == '.')
				{
					$price = substr($price, 0, -1);
				}
				break;
			case 2: // 不四舍五入，保留1位
				$price = substr(number_format($price, 2, '.', ''), 0, -1);
				break;
			case 3: // 直接取整
				$price = intval($price);
				break;
			case 4: // 四舍五入，保留 1 位
				$price = number_format($price, 1, '.', '');
				break;
			case 5: // 先四舍五入，不保留小数
				$price = round($price);
				break;
		}
	}
	else
	{
		if(empty($price))
		{
			$price = 0;
		}
		$price = number_format($price, 2, '.', '');
	}
	$sql="select symbol_left from ".$GLOBALS['ecs']->table('currencies')." where default_currency = 1 and area_exchange_rate_id = ".$rate_areaid;
	$symbol= $GLOBALS['db']->getOne($sql);
	//return sprintf($GLOBALS['_CFG']['currency_format'], $price);

	return $symbol."  $". $price .$currency['symbol_right'];

}

/**
 * 返回订单中的虚拟商品
 *
 * @access  public
 * @param   int   $order_id   订单id值
 * @param   bool  $shipping   是否已经发货
 *
 * @return array()
 */
function get_virtual_goods($order_id, $shipping = false)
{
    if ($shipping)
    {
        $sql = 'SELECT goods_id, goods_name, send_number AS num, extension_code FROM '.
            $GLOBALS['ecs']->table('order_goods') .
            " WHERE order_id = '$order_id' AND extension_code > ''";
    }
    else
    {
        $sql = 'SELECT goods_id, goods_name, (goods_number - send_number) AS num, extension_code FROM '.
            $GLOBALS['ecs']->table('order_goods') .
            " WHERE order_id = '$order_id' AND is_real = 0 AND (goods_number - send_number) > 0 AND extension_code > '' ";
    }
    $res = $GLOBALS['db']->getAll($sql);

    $virtual_goods = array();
    foreach ($res AS $row)
    {
        $virtual_goods[$row['extension_code']][] = array('goods_id' => $row['goods_id'], 'goods_name' => $row['goods_name'], 'num' => $row['num']);
    }

    return $virtual_goods;
}

/**
 *  虚拟商品发货
 *
 * @access  public
 * @param   array  $virtual_goods   虚拟商品数组
 * @param   string $msg             错误信息
 * @param   string $order_sn        订单号。
 * @param   string $process         设定当前流程：split，发货分单流程；other，其他，默认。
 *
 * @return bool
 */
function virtual_goods_ship(&$virtual_goods, &$msg, $order_sn, $return_result = false, $process = 'other')
{
    $virtual_card = array();
    foreach ($virtual_goods AS $code => $goods_list)
    {
        /* 只处理虚拟卡 */
        if ($code == 'virtual_card')
        {
            foreach ($goods_list as $goods)
            {
                if (virtual_card_shipping($goods, $order_sn, $msg, $process))
                {
                    if ($return_result)
                    {
                        $virtual_card[] = array('goods_id'=>$goods['goods_id'], 'goods_name'=>$goods['goods_name'], 'info'=>virtual_card_result($order_sn, $goods));
                    }
                }
                else
                {
                    return false;
                }
            }
            $GLOBALS['smarty']->assign('virtual_card',      $virtual_card);
        }
    }

    return true;
}

/**
 *  虚拟卡发货
 *
 * @access  public
 * @param   string      $goods      商品详情数组
 * @param   string      $order_sn   本次操作的订单
 * @param   string      $msg        返回信息
 * @param   string      $process    设定当前流程：split，发货分单流程；other，其他，默认。
 *
 * @return  boolen
 */
function virtual_card_shipping ($goods, $order_sn, &$msg, $process = 'other')
{
    /* 包含加密解密函数所在文件 */
    include_once(ROOT_PATH . 'includes/lib_code.php');

    /* 检查有没有缺货 */
    $sql = "SELECT COUNT(*) FROM ".$GLOBALS['ecs']->table('virtual_card')." WHERE goods_id = '$goods[goods_id]' AND is_saled = 0 ";
    $num = $GLOBALS['db']->GetOne($sql);

    if ($num < $goods['num'])
    {
        $msg .= sprintf($GLOBALS['_LANG']['virtual_card_oos'], $goods['goods_name']);

        return false;
    }

    /* 取出卡片信息 */
    $sql = "SELECT card_id, card_sn, card_password, end_date, crc32 FROM ".$GLOBALS['ecs']->table('virtual_card')." WHERE goods_id = '$goods[goods_id]' AND is_saled = 0  LIMIT " . $goods['num'];
    $arr = $GLOBALS['db']->getAll($sql);

    $card_ids = array();
    $cards = array();

    foreach ($arr as $virtual_card)
    {
        $card_info = array();

        /* 卡号和密码解密 */
        if ($virtual_card['crc32'] == 0 || $virtual_card['crc32'] == crc32(AUTH_KEY))
        {
            $card_info['card_sn'] = decrypt($virtual_card['card_sn']);
            $card_info['card_password'] = decrypt($virtual_card['card_password']);
        }
        elseif ($virtual_card['crc32'] == crc32(OLD_AUTH_KEY))
        {
            $card_info['card_sn'] = decrypt($virtual_card['card_sn'], OLD_AUTH_KEY);
            $card_info['card_password'] = decrypt($virtual_card['card_password'], OLD_AUTH_KEY);
        }
        else
        {
            $msg .= 'error key';

            return false;
        }
        $card_info['end_date'] = date($GLOBALS['_CFG']['date_format'], $virtual_card['end_date']);
        $card_ids[] = $virtual_card['card_id'];
        $cards[] = $card_info;
    }

    /* 标记已经取出的卡片 */
    $sql = "UPDATE ".$GLOBALS['ecs']->table('virtual_card')." SET ".
        "is_saled = 1 ,".
        "order_sn = '$order_sn' ".
        "WHERE " . db_create_in($card_ids, 'card_id');
    if (!$GLOBALS['db']->query($sql, 'SILENT'))
    {
        $msg .= $GLOBALS['db']->error();

        return false;
    }

    /* 更新库存 */
    $sql = "UPDATE ".$GLOBALS['ecs']->table('goods'). " SET goods_number = goods_number - '$goods[num]' WHERE goods_id = '$goods[goods_id]'";
    $GLOBALS['db']->query($sql);

    if (true)
    {
        /* 获取订单信息 */
        $sql = "SELECT order_id, order_sn, consignee, email FROM ".$GLOBALS['ecs']->table('order_info'). " WHERE order_sn = '$order_sn'";
        $order = $GLOBALS['db']->GetRow($sql);

        /* 更新订单信息 */
        if ($process == 'split')
        {
            $sql = "UPDATE ".$GLOBALS['ecs']->table('order_goods'). "
                    SET send_number = send_number + '" . $goods['num'] . "'
                    WHERE order_id = '" . $order['order_id'] . "'
                    AND goods_id = '" . $goods['goods_id'] . "' ";
        }
        else
        {
            $sql = "UPDATE ".$GLOBALS['ecs']->table('order_goods'). "
                    SET send_number = '" . $goods['num'] . "'
                    WHERE order_id = '" . $order['order_id'] . "'
                    AND goods_id = '" . $goods['goods_id'] . "' ";
        }

        if (!$GLOBALS['db']->query($sql, 'SILENT'))
        {
            $msg .= $GLOBALS['db']->error();

            return false;
        }
    }

    /* 发送邮件 */
    $GLOBALS['smarty']->assign('virtual_card',                   $cards);
    $GLOBALS['smarty']->assign('order',                          $order);
    $GLOBALS['smarty']->assign('goods',                          $goods);

    $GLOBALS['smarty']->assign('send_time', date('Y-m-d H:i:s'));
    $GLOBALS['smarty']->assign('shop_name', $GLOBALS['_CFG']['shop_name']);
    $GLOBALS['smarty']->assign('send_date', date('Y-m-d'));
    $GLOBALS['smarty']->assign('sent_date', date('Y-m-d'));

    $tpl = get_mail_template('virtual_card');
    $content = $GLOBALS['smarty']->fetch('str:' . $tpl['template_content']);
    send_mail($order['consignee'], $order['email'], $tpl['template_subject'], $content, $tpl['is_html']);

    return true;
}

/**
 *  返回虚拟卡信息
 *
 * @access  public
 * @param
 *
 * @return void
 */
function virtual_card_result($order_sn, $goods)
{
    /* 包含加密解密函数所在文件 */
    include_once(ROOT_PATH . 'includes/lib_code.php');

    /* 获取已经发送的卡片数据 */
    $sql = "SELECT card_sn, card_password, end_date, crc32 FROM ".$GLOBALS['ecs']->table('virtual_card')." WHERE goods_id= '$goods[goods_id]' AND order_sn = '$order_sn' ";
    $res= $GLOBALS['db']->query($sql);

    $cards = array();

    while ($row = $GLOBALS['db']->FetchRow($res))
    {
        /* 卡号和密码解密 */
        if ($row['crc32'] == 0 || $row['crc32'] == crc32(AUTH_KEY))
        {
            $row['card_sn'] = decrypt($row['card_sn']);
            $row['card_password'] = decrypt($row['card_password']);
        }
        elseif ($row['crc32'] == crc32(OLD_AUTH_KEY))
        {
            $row['card_sn'] = decrypt($row['card_sn'], OLD_AUTH_KEY);
            $row['card_password'] = decrypt($row['card_password'], OLD_AUTH_KEY);
        }
        else
        {
            $row['card_sn'] = '***';
            $row['card_password'] = '***';
        }

        $cards[] = array('card_sn'=>$row['card_sn'], 'card_password'=>$row['card_password'], 'end_date'=>date($GLOBALS['_CFG']['date_format'], $row['end_date']));
    }

    return $cards;
}

/**
 * 获取指定 id snatch 活动的结果
 *
 * @access  public
 * @param   int   $id       snatch_id
 *
 * @return  array           array(user_name, bie_price, bid_time, num)
 *                          num通常为1，如果为2表示有2个用户取到最小值，但结果只返回最早出价用户。
 */
function get_snatch_result($id)
{
    $sql = 'SELECT u.user_id, u.user_name, u.email, lg.bid_price, lg.bid_time, count(*) as num' .
        ' FROM ' . $GLOBALS['ecs']->table('snatch_log') . ' AS lg '.
        ' LEFT JOIN ' . $GLOBALS['ecs']->table('users') . ' AS u ON lg.user_id = u.user_id'.
        " WHERE lg.snatch_id = '$id'".
        ' GROUP BY lg.bid_price' .
        ' ORDER BY num ASC, lg.bid_price ASC, lg.bid_time ASC LIMIT 1';
    $rec = $GLOBALS['db']->GetRow($sql);

    if ($rec)
    {
        $rec['bid_time']  = local_date($GLOBALS['_CFG']['time_format'], $rec['bid_time']);
        $rec['formated_bid_price'] = price_format($rec['bid_price'], false);

        /* 活动信息 */
        $sql = 'SELECT ext_info " .
               " FROM ' . $GLOBALS['ecs']->table('goods_activity') .
            " WHERE act_id= '$id' AND act_type=" . GAT_SNATCH.
            " LIMIT 1";
        $row = $GLOBALS['db']->getOne($sql);
        $info = unserialize($row);

        if (!empty($info['max_price']))
        {
            $rec['buy_price'] = ($rec['bid_price'] > $info['max_price']) ? $info['max_price'] : $rec['bid_price'];
        }
        else
        {
            $rec['buy_price'] = $rec['bid_price'];
        }



        /* 检查订单 */
        $sql = "SELECT COUNT(*)" .
            " FROM " . $GLOBALS['ecs']->table('order_info') .
            " WHERE extension_code = 'snatch'" .
            " AND extension_id = '$id'" .
            " AND order_status " . db_create_in(array(OS_CONFIRMED, OS_UNCONFIRMED));

        $rec['order_count'] = $GLOBALS['db']->getOne($sql);
    }

    return $rec;
}

/**
 *  清除指定后缀的模板缓存或编译文件
 *
 * @access  public
 * @param  bool       $is_cache  是否清除缓存还是清出编译文件
 * @param  string     $ext       需要删除的文件名，不包含后缀
 *
 * @return int        返回清除的文件个数
 */
function clear_tpl_files($is_cache = true, $ext = '')
{
    $dirs = array();

    if (isset($GLOBALS['shop_id']) && $GLOBALS['shop_id'] > 0)
    {
        $tmp_dir = DATA_DIR ;
    }
    else
    {
        $tmp_dir = 'temp';
    }
    if ($is_cache)
    {
        $cache_dir = ROOT_PATH . $tmp_dir . '/caches/';
        $dirs[] = ROOT_PATH . $tmp_dir . '/query_caches/';
        $dirs[] = ROOT_PATH . $tmp_dir . '/static_caches/';
        for($i = 0; $i < 16; $i++)
        {
            $hash_dir = $cache_dir . dechex($i);
            $dirs[] = $hash_dir . '/';
        }
    }
    else
    {
        $dirs[] = ROOT_PATH . $tmp_dir . '/compiled/';
        $dirs[] = ROOT_PATH . $tmp_dir . '/compiled/admin/';
    }

    $str_len = strlen($ext);
    $count   = 0;

    foreach ($dirs AS $dir)
    {
        $folder = @opendir($dir);

        if ($folder === false)
        {
            continue;
        }

        while ($file = readdir($folder))
        {
            if ($file == '.' || $file == '..' || $file == 'index.htm' || $file == 'index.html')
            {
                continue;
            }
            if (is_file($dir . $file))
            {
                /* 如果有文件名则判断是否匹配 */
                $pos = ($is_cache) ? strrpos($file, '_') : strrpos($file, '.');

                if ($str_len > 0 && $pos !== false)
                {
                    $ext_str = substr($file, 0, $pos);

                    if ($ext_str == $ext)
                    {
                        if (@unlink($dir . $file))
                        {
                            $count++;
                        }
                    }
                }
                else
                {
                    if (@unlink($dir . $file))
                    {
                        $count++;
                    }
                }
            }
        }
        closedir($folder);
    }

    return $count;
}

/**
 * 清除模版编译文件
 *
 * @access  public
 * @param   mix     $ext    模版文件名， 不包含后缀
 * @return  void
 */
function clear_compiled_files($ext = '')
{
    return clear_tpl_files(false, $ext);
}

/**
 * 清除缓存文件
 *
 * @access  public
 * @param   mix     $ext    模版文件名， 不包含后缀
 * @return  void
 */
function clear_cache_files($ext = '')
{
    return clear_tpl_files(true, $ext);
}

/**
 * 清除模版编译和缓存文件
 *
 * @access  public
 * @param   mix     $ext    模版文件名后缀
 * @return  void
 */
function clear_all_files($ext = '')
{
    return clear_tpl_files(false, $ext) + clear_tpl_files(true,  $ext);
}

/**
 * 页面上调用的js文件
 *
 * @access  public
 * @param   string      $files
 * @return  void
 */
function smarty_insert_scripts($args)
{

    static $scripts = array();

    $arr = explode(',', str_replace(' ','',$args['files']));

    $str = '';
    foreach ($arr AS $val)
    {
        if (in_array($val, $scripts) == false)
        {
            $scripts[] = $val;
            if ($val[0] == '.')
            {
                $str .= '<script type="text/javascript" src="' . $val . '"></script>';
            }
            else
            {
                $str .= '<script type="text/javascript" src="js/' . $val . '"></script>';
            }
        }
    }

    return $str;
}

/**
 * 创建分页的列表
 *
 * @access  public
 * @param   integer $count
 * @return  string
 */
function smarty_create_pages($params)
{
    extract($params);

    $str = '';
    $len = 10;

    if (empty($page))
    {
        $page = 1;
    }

    if (!empty($count))
    {
        $step = 1;
        $str .= "<option value='1'>1</option>";

        for ($i = 2; $i < $count; $i += $step)
        {
            $step = ($i >= $page + $len - 1 || $i <= $page - $len + 1) ? $len : 1;
            $str .= "<option value='$i'";
            $str .= $page == $i ? " selected='true'" : '';
            $str .= ">$i</option>";
        }

        if ($count > 1)
        {
            $str .= "<option value='$count'";
            $str .= $page == $count ? " selected='true'" : '';
            $str .= ">$count</option>";
        }
    }

    return $str;
}
/**
 * 辅助函数：获取分类slug
 */
function get_category_slug($cat_id)
{
    // 这里需要查询数据库获取分类slug
    $sql = "SELECT slug FROM " . $GLOBALS['ecs']->table('category') . " WHERE cat_id = '" . $cat_id . "'";
    $slug = $GLOBALS['db']->getOne($sql);
    
    return $slug ? $slug : 'category-' . $cat_id; // 备用方案
}

/**
 * 辅助函数：获取商品slug
 */
function get_goods_slug($goods_id)
{
    // 这里需要查询数据库获取商品slug
    $sql = "SELECT slug FROM " . $GLOBALS['ecs']->table('goods') . " WHERE goods_id = '" . $goods_id . "'";
    $slug = $GLOBALS['db']->getOne($sql);
    
    return $slug ? $slug : 'goods-' . $goods_id; // 备用方案
}

/**
 * 辅助函数：获取文章slug
 */
function get_article_slug($article_id)
{
    // 这里需要查询数据库获取文章slug
    $sql = "SELECT slug FROM " . $GLOBALS['ecs']->table('article') . " WHERE article_id = '" . $article_id . "'";
    $slug = $GLOBALS['db']->getOne($sql);
    
    return $slug ? $slug : 'article-' . $article_id; // 备用方案
}



/**
 * 获取活动slug
 */
function get_activity_slug($act_id)
{
    // 查询数据库获取活动slug
    $sql = "SELECT slug FROM " . $GLOBALS['ecs']->table('favourable_activity') . " WHERE act_id = '" . $act_id . "'";
    $slug = $GLOBALS['db']->getOne($sql);
    
    return $slug ? $slug : 'activity-' . $act_id; // 备用方案
}
/**
 * 获取文章分类slug
 */
function get_article_cat_slug($cat_id)
{
    // 查询数据库获取文章分类slug
    $sql = "SELECT slug FROM " . $GLOBALS['ecs']->table('article_cat') . " WHERE cat_id = '" . $cat_id . "'";
    $slug = $GLOBALS['db']->getOne($sql);
    
    return $slug ? $slug : 'topic-' . $cat_id; // 备用方案
}
/**
 * 重写 URL 地址
 *
 * @access  public
 * @param   string  $app        执行程序
 * @param   array   $params     参数数组
 * @param   string  $append     附加字串
 * @param   integer $page       页数
 * @param   string  $keywords   搜索关键词字符串
 * @return  void
 */
 function build_uri($app, $params, $append = '', $page = 0, $keywords = '', $size = 0)
{
	
    static $rewrite = NULL;

    if ($rewrite === NULL)
    {
        $rewrite = intval($GLOBALS['_CFG']['rewrite']);
    }
	if($app == 'goods'||$app == 'category'||$app == 'article'||$app == 'article_cat'||$app =='activity_son')
	{
		$rewrite =1;
	}else
	{
		$rewrite = 0;
	}
	$rewrite_p = 0;
	if($app == 'goods'||$app == 'category'||$app == 'article'|| $app =='activity_son'||$app =='article_cat')
	{
		$rewrite_p = 1;
	}
    $args = array('cid'   => 0,
        'gid'   => 0,
        //'bid'   => 0,
        'acid'  => 0,
        'aid'   => 0,
        'sid'   => 0,
        'gbid'  => 0,
        'auid'  => 0,
        'sort'  => '',
        'order' => ''
    );

    extract(array_merge($args, $params));

    $uri = '';
    switch ($app)
    {
        case 'category':
            if (empty($cid))
            {
                return false;
            }
            else
            {
                if ($rewrite)
                {
                    // 新格式：/category/{cat_slug}
					$cat_slug = get_category_slug($cid);
					$uri = 'category/' . $cat_slug;

					// --- 主要修改开始：收集所有参数到数组，而非直接拼接 ---
					$query_params = []; // 初始化一个数组用于存放查询参数

					// 将可能的参数加入数组
					if (isset($rate_id) && $rate_id > 0) {
						$query_params['rate_id'] = $rate_id;
					}
					if (isset($l) && !empty($l)) {
						$query_params['l'] = $l;
					}
					if (isset($bid)) {
						$query_params['brand'] = $bid; // 建议参数名更语义化，这里用'brand'而非'b'
					}
					if (isset($price_min)) {
						$query_params['price_min'] = $price_min;
					}
					if (isset($price_max)) {
						$query_params['price_max'] = $price_max;
					}
					if (isset($filter_attr)) {
						$query_params['filter_attr'] = $filter_attr;
					}
					if (isset($sx)) {
						$query_params['sx'] = $sx;
					}
					if (!empty($page) && $page > 1) { // 通常第一页可以不带page参数
						$query_params['page'] = $page;
					}
					if (!empty($sort)) {
						$query_params['sort'] = $sort;
					}
					if (!empty($order)) {
						$query_params['order'] = $order;
					}

					// 如果有任何查询参数，使用 http_build_query 安全构建查询字符串
					if (!empty($query_params)) {
						$query_string = http_build_query($query_params);
						$uri .= '?' . $query_string;
					}
				
                }
                else
                {
                    $uri = 'category.php?id=' . $cid;
					 // 新增 rate_id 参数处理（动态URL）
                    if (isset($rate_id) && $rate_id > 0)
                    {
                        $uri .= '&amp;rate_id=' . $rate_id;
                    }
                    // 新增语言参数处理（动态URL）
                    if (isset($l) && !empty($l))
                    {
                        $uri .= '&amp;l=' . $l;
                    }
                    if (!empty($bid))
                    {
                        $uri .= '&amp;brand=' . $bid;
                    }
                    if (isset($price_min))
                    {
                        $uri .= '&amp;price_min=' . $price_min;
                    }
                    if (isset($price_max))
                    {
                        $uri .= '&amp;price_max=' . $price_max;
                    }
                    if (!empty($filter_attr))
                    {
                        $uri .='&amp;filter_attr=' . $filter_attr;
                    }

                    if (!empty($page))
                    {
                        $uri .= '&amp;page=' . $page;
                    }
                    if (!empty($sort))
                    {
                        $uri .= '&amp;sort=' . $sort;
                    }
                    if (!empty($order))
                    {
                        $uri .= '&amp;order=' . $order;
                    }
                }
            }

            break;
            case 'activity_son':
    if (empty($cid))
    {
        return false;
    }
    else
    {
        if ($rewrite)
        {
            // 新格式：/activity/{activity_slug}
            $activity_slug = get_activity_slug($cid); // 需要实现这个函数
            $uri = 'sales/' . $activity_slug;
            
            // 收集所有参数到数组
            $query_params = [];
            
            // 将可能的参数加入数组
            if (isset($rate_id) && $rate_id > 0) {
                $query_params['rate_id'] = $rate_id;
            }
            if (isset($l) && !empty($l)) {
                $query_params['l'] = $l;
            }
            if (isset($bid)) {
                $query_params['brand'] = $bid;
            }
            if (isset($price_min)) {
                $query_params['price_min'] = $price_min;
            }
            if (isset($price_max)) {
                $query_params['price_max'] = $price_max;
            }
            if (isset($filter_attr)) {
                $query_params['filter_attr'] = $filter_attr;
            }
            if (isset($sx)) {
                $query_params['sx'] = $sx;
            }
            if (!empty($page) && $page > 1) {
                $query_params['page'] = $page;
            }
            if (!empty($sort)) {
                $query_params['sort'] = $sort;
            }
            if (!empty($order)) {
                $query_params['order'] = $order;
            }

            // 如果有任何查询参数，使用 http_build_query 安全构建查询字符串
            if (!empty($query_params)) {
                $query_string = http_build_query($query_params);
                $uri .= '?' . $query_string;
            }
        }
        else
        {
            // 保持原有动态URL格式
            $uri = 'activity_son.php?step=show_goods&id=' . $cid;
            if (isset($rate_id) && $rate_id > 0) {
                $uri .= '&amp;rate_id=' . $rate_id;
            }
            if (isset($l) && !empty($l)) {
                $uri .= '&amp;l=' . $l;
            }
            if (!empty($bid)) {
                $uri .= '&amp;brand=' . $bid;
            }
            if (isset($price_min)) {
                $uri .= '&amp;price_min=' . $price_min;
            }
            if (isset($price_max)) {
                $uri .= '&amp;price_max=' . $price_max;
            }
            if (!empty($filter_attr)) {
                $uri .= '&amp;filter_attr=' . $filter_attr;
            }
            if (!empty($page)) {
                $uri .= '&amp;page=' . $page;
            }
            if (!empty($sort)) {
                $uri .= '&amp;sort=' . $sort;
            }
            if (!empty($order)) {
                $uri .= '&amp;order=' . $order;
            }
        }
    }
    break;
        case 'goods':
            if (empty($gid))
            {
                return false;
            }
            else
            {
                if ($rewrite)
                {
                    $goods_slug = get_goods_slug($gid);
					$uri = 'product/' . $goods_slug;

					// 商品详情页可能参数较少，但逻辑一致
					$query_params = [];
					if (isset($rate_id) && $rate_id > 0) {
						$query_params['rate_id'] = $rate_id;
					}
					if (isset($l) && !empty($l)) {
						$query_params['l'] = $l;
					}
					if (!empty($query_params)) {
						$uri .= '?' . http_build_query($query_params);
					}
                }
                else
                {
                    $uri = 'goods.php?id=' . $gid;
                    // 新增 rate_id 参数处理（动态URL）
                    if (isset($rate_id) && $rate_id > 0)
                    {
                        $uri .= '&amp;rate_id=' . $rate_id;
                    }
                    // 新增语言参数处理（动态URL）
                    if (isset($l) && !empty($l))
                    {
                        $uri .= '&amp;l=' . $l;
                    }
                }
            }
            break;
        case 'brand':
            if (empty($bid))
            {
                return false;
            }
            else
            {
                if ($rewrite)
                {
                    $uri = 'brand-' . $bid;
					// 新增 rate_id 参数处理
                    if (isset($rate_id) && $rate_id > 0)
                    {
                        $uri .= '-rate_' . $rate_id;
                    }
                    // 新增语言参数处理
                    if (isset($l) && !empty($l))
                    {
                        $uri .= '-l_' . $l;
                    }
                    if (isset($cid))
                    {
                        $uri .= '-c' . $cid;
                    }
                    if (!empty($page))
                    {
                        $uri .= '-' . $page;
                    }
                    if (!empty($sort))
                    {
                        $uri .= '-' . $sort;
                    }
                    if (!empty($order))
                    {
                        $uri .= '-' . $order;
                    }
                }
                else
                {
                    $uri = 'brand.php?id=' . $bid;
					// 新增 rate_id 参数处理
                    if (isset($rate_id) && $rate_id > 0)
                    {
                        $uri .= '-rate_' . $rate_id;
                    }
                    // 新增语言参数处理
                    if (isset($l) && !empty($l))
                    {
                        $uri .= '-l_' . $l;
                    }
                    if (!empty($cid))
                    {
                        $uri .= '&amp;cat=' . $cid;
                    }
                    if (!empty($filter_attr))
                    {
                    	$uri .='&amp;filter_attr=' . $filter_attr;
                    }
                    if (!empty($page))
                    {
                        $uri .= '&amp;page=' . $page;
                    }
                    if (!empty($sort))
                    {
                        $uri .= '&amp;sort=' . $sort;
                    }
                    if (!empty($order))
                    {
                        $uri .= '&amp;order=' . $order;
                    }
                }
            }

            break;
        case 'article_cat':
    if (empty($acid))
    {
        return false;
    }
    else
    {
        if ($rewrite)
        {
            // 新格式：/topics/{article_cat_slug}
            $article_cat_slug = get_article_cat_slug($acid); // 需要实现这个函数
            $uri = 'topics/' . $article_cat_slug;
            
            // 收集所有参数到数组
            $query_params = [];
            
            // 将可能的参数加入数组
            if (isset($rate_id) && $rate_id > 0) {
                $query_params['rate_id'] = $rate_id;
            }
            if (isset($l) && !empty($l)) {
                $query_params['l'] = $l;
            }
            if (!empty($page) && $page > 1) {
                $query_params['page'] = $page;
            }
            if (!empty($sort)) {
                $query_params['sort'] = $sort;
            }
            if (!empty($order)) {
                $query_params['order'] = $order;
            }
            if (!empty($keywords)) {
                $query_params['keywords'] = $keywords;
            }

            // 如果有任何查询参数，使用 http_build_query 安全构建查询字符串
            if (!empty($query_params)) {
                $query_string = http_build_query($query_params);
                $uri .= '?' . $query_string;
            }
        }
        else
        {
            // 保持原有动态URL格式
            $uri = 'article_cat.php?id=' . $acid;
            if (isset($rate_id) && $rate_id > 0) {
                $uri .= '&amp;rate_id=' . $rate_id;
            }
            if (isset($l) && !empty($l)) {
                $uri .= '&amp;l=' . $l;
            }
            if (!empty($page)) {
                $uri .= '&amp;page=' . $page;
            }
            if (!empty($sort)) {
                $uri .= '&amp;sort=' . $sort;
            }
            if (!empty($order)) {
                $uri .= '&amp;order=' . $order;
            }
            if (!empty($keywords)) {
                $uri .= '&amp;keywords=' . $keywords;
            }
        }
    }
    break;
        case 'article':
            if (empty($aid))
            {
                return false;
            }
            else
            {
                if ($rewrite)
				{
					// 新格式：/guide/{article_slug}
					$article_slug = get_article_slug($aid); // 需要您实现这个函数
					$uri = 'guide/' . $article_slug;
					
					// 如果有其他参数（比如分页等），可以在这里添加查询字符串
					// 例如：$uri .= '?page=' . $page;
				}
				else
				{
					// 保持原有动态URL格式
					$uri = 'article.php?id=' . $aid;
				}
            }

            break;
        case 'group_buy':
            if (empty($gbid))
            {
                return false;
            }
            else
            {
                $uri = $rewrite ? 'group_buy-' . $gbid : 'group_buy.php?act=view&amp;id=' . $gbid;
            }

            break;
        case 'auction':
            if (empty($auid))
            {
                return false;
            }
            else
            {
                $uri = $rewrite ? 'auction-' . $auid : 'auction.php?act=view&amp;id=' . $auid;
            }

            break;
        case 'snatch':
            if (empty($sid))
            {
                return false;
            }
            else
            {
                $uri = $rewrite ? 'snatch-' . $sid : 'snatch.php?id=' . $sid;
            }

            break;
        case 'search':
            break;
        case 'exchange':
            if ($rewrite)
            {
                $uri = 'exchange-' . $cid;
                if (isset($price_min))
                {
                    $uri .= '-min'.$price_min;
                }
                if (isset($price_max))
                {
                    $uri .= '-max'.$price_max;
                }
                if (!empty($page))
                {
                    $uri .= '-' . $page;
                }
                if (!empty($sort))
                {
                    $uri .= '-' . $sort;
                }
                if (!empty($order))
                {
                    $uri .= '-' . $order;
                }
            }
            else
            {
                $uri = 'exchange.php?cat_id=' . $cid;
                if (isset($price_min))
                {
                    $uri .= '&amp;integral_min=' . $price_min;
                }
                if (isset($price_max))
                {
                    $uri .= '&amp;integral_max=' . $price_max;
                }

                if (!empty($page))
                {
                    $uri .= '&amp;page=' . $page;
                }
                if (!empty($sort))
                {
                    $uri .= '&amp;sort=' . $sort;
                }
                if (!empty($order))
                {
                    $uri .= '&amp;order=' . $order;
                }
            }

            break;
        case 'exchange_goods':
            if (empty($gid))
            {
                return false;
            }
            else
            {
                $uri = $rewrite ? 'exchange-id' . $gid : 'exchange.php?id=' . $gid . '&amp;act=view';
            }

            break;
        case 'recommend':
            if (empty($act))
            {
                return false;
            }
            else
            {
                $uri = 'recommend.php?act=' . $act;
                if (!empty($page))
                {
                    $uri .= '&amp;page=' . $page;
                }
                if (!empty($sort))
                {
                    $uri .= '&amp;sort=' . $sort;
                }
                if (!empty($order))
                {
                    $uri .= '&amp;order=' . $order;
                }
            }

            break;    
        default:
            return false;
            break;
    }

    if ($rewrite&&$rewrite_p!=1)
    {
        if ($rewrite == 2 && !empty($append))
        {
            $uri .= '-' . urlencode(preg_replace('/[\.|\/|\?|&|\+|\\\|\'|"|,]+/', '', $append));
        }

        $uri .= '.html';
    }
    if (($rewrite == 2) && (strpos(strtolower(EC_CHARSET), 'utf') !== 0))
    {
        $uri = urlencode($uri);
    }
    return $uri;
}

function build_uri_tobak($app, $params, $append = '', $page = 0, $keywords = '', $size = 0)
{
    static $rewrite = NULL;

    if ($rewrite === NULL)
    {
        $rewrite = intval($GLOBALS['_CFG']['rewrite']);
    }
	if($app == 'goods'||$app == 'category'||$app == 'article'||$app == 'article_cat'||$app =='activity_son')
	{
		$rewrite =1;
	}else
	{
		$rewrite = 0;
	}
	
    $args = array('cid'   => 0,
        'gid'   => 0,
        //'bid'   => 0,
        'acid'  => 0,
        'aid'   => 0,
        'sid'   => 0,
        'gbid'  => 0,
        'auid'  => 0,
        'sort'  => '',
        'order' => ''
    );

    extract(array_merge($args, $params));

    $uri = '';
    switch ($app)
    {
        case 'category':
            if (empty($cid))
            {
                return false;
            }
            else
            {
                if ($rewrite)
                {
                    $uri = 'category-' . $cid;
					// 新增 rate_id 参数处理
                    if (isset($rate_id) && $rate_id > 0)
                    {
                        $uri .= '-rate_' . $rate_id;
                    }
                    // 新增语言参数处理
                    if (isset($l) && !empty($l))
                    {
                        $uri .= '-l_' . $l;
                    }
                    if (isset($bid))
                    {
                        $uri .= '-b' . $bid;
                    }
					
                    if (isset($price_min))
                    {
                        $uri .= '-min'.$price_min;
                    }
                    if (isset($price_max))
                    {
                        $uri .= '-max'.$price_max;
                    }
                    if (isset($filter_attr))
                    {
                        $uri .= '-attr' . $filter_attr;
                    }
					if (isset($sx))
                    {
                        $uri .= '-sx' . $sx;
                    }
                    if (!empty($page))
                    {
                        $uri .= '-' . $page;
                    }
                    if (!empty($sort))
                    {
                        $uri .= '-' . $sort;
                    }
                    if (!empty($order))
                    {
                        $uri .= '-' . $order;
                    }
                }
                else
                {
                    $uri = 'category.php?id=' . $cid;
					 // 新增 rate_id 参数处理（动态URL）
                    if (isset($rate_id) && $rate_id > 0)
                    {
                        $uri .= '&amp;rate_id=' . $rate_id;
                    }
                    // 新增语言参数处理（动态URL）
                    if (isset($l) && !empty($l))
                    {
                        $uri .= '&amp;l=' . $l;
                    }
                    if (!empty($bid))
                    {
                        $uri .= '&amp;brand=' . $bid;
                    }
                    if (isset($price_min))
                    {
                        $uri .= '&amp;price_min=' . $price_min;
                    }
                    if (isset($price_max))
                    {
                        $uri .= '&amp;price_max=' . $price_max;
                    }
                    if (!empty($filter_attr))
                    {
                        $uri .='&amp;filter_attr=' . $filter_attr;
                    }

                    if (!empty($page))
                    {
                        $uri .= '&amp;page=' . $page;
                    }
                    if (!empty($sort))
                    {
                        $uri .= '&amp;sort=' . $sort;
                    }
                    if (!empty($order))
                    {
                        $uri .= '&amp;order=' . $order;
                    }
                }
            }

            break;
            case 'activity_son':
            	if (empty($cid))
            	{
            		return false;
            	}
            	else
            	{
            		if ($rewrite)
            		{
            			$uri = 'activity_son-' . $cid;
						   // 新增 rate_id 参数处理
                    if (isset($rate_id) && $rate_id > 0)
                    {
                        $uri .= '-rate_' . $rate_id;
                    }
                    // 新增语言参数处理
                    if (isset($l) && !empty($l))
                    {
                        $uri .= '-l_' . $l;
                    }
            			if (isset($bid))
            			{
            				$uri .= '-b' . $bid;
            			}
            			if (isset($price_min))
            			{
            				$uri .= '-min'.$price_min;
            			}
            			if (isset($price_max))
            			{
            				$uri .= '-max'.$price_max;
            			}
            			if (isset($filter_attr))
            			{
            				$uri .= '-attr' . $filter_attr;
            			}
            			if (!empty($page))
            			{
            				$uri .= '-' . $page;
            			}
            			if (!empty($sort))
            			{
            				$uri .= '-' . $sort;
            			}
            			if (!empty($order))
            			{
            				$uri .= '-' . $order;
            			}
            		}
            		else
            		{
            			$uri = 'activity_son.php?step=show_goods&id=' . $cid;
						   // 新增 rate_id 参数处理
                    if (isset($rate_id) && $rate_id > 0)
                    {
                        $uri .= '-rate_' . $rate_id;
                    }
                    // 新增语言参数处理
                    if (isset($l) && !empty($l))
                    {
                        $uri .= '-l_' . $l;
                    }
            			if (!empty($bid))
            			{
            				$uri .= '&amp;brand=' . $bid;
            			}
            			if (isset($price_min))
            			{
            				$uri .= '&amp;price_min=' . $price_min;
            			}
            			if (isset($price_max))
            			{
            				$uri .= '&amp;price_max=' . $price_max;
            			}
            			if (!empty($filter_attr))
            			{
            				$uri .='&amp;filter_attr=' . $filter_attr;
            			}
            
            			if (!empty($page))
            			{
            				$uri .= '&amp;page=' . $page;
            			}
            			if (!empty($sort))
            			{
            				$uri .= '&amp;sort=' . $sort;
            			}
            			if (!empty($order))
            			{
            				$uri .= '&amp;order=' . $order;
            			}
            		}
            	}
            
            	break;
        case 'goods':
            if (empty($gid))
            {
                return false;
            }
            else
            {
                if ($rewrite)
                {
                    $uri = 'goods-' . $gid;
                    // 新增 rate_id 参数处理
                    if (isset($rate_id) && $rate_id > 0)
                    {
                        $uri .= '-rate_' . $rate_id;
                    }
                    // 新增语言参数处理
                    if (isset($l) && !empty($l))
                    {
                        $uri .= '-l_' . $l;
                    }
                }
                else
                {
                    $uri = 'goods.php?id=' . $gid;
                    // 新增 rate_id 参数处理（动态URL）
                    if (isset($rate_id) && $rate_id > 0)
                    {
                        $uri .= '&amp;rate_id=' . $rate_id;
                    }
                    // 新增语言参数处理（动态URL）
                    if (isset($l) && !empty($l))
                    {
                        $uri .= '&amp;l=' . $l;
                    }
                }
            }
            break;
        case 'brand':
            if (empty($bid))
            {
                return false;
            }
            else
            {
                if ($rewrite)
                {
                    $uri = 'brand-' . $bid;
					// 新增 rate_id 参数处理
                    if (isset($rate_id) && $rate_id > 0)
                    {
                        $uri .= '-rate_' . $rate_id;
                    }
                    // 新增语言参数处理
                    if (isset($l) && !empty($l))
                    {
                        $uri .= '-l_' . $l;
                    }
                    if (isset($cid))
                    {
                        $uri .= '-c' . $cid;
                    }
                    if (!empty($page))
                    {
                        $uri .= '-' . $page;
                    }
                    if (!empty($sort))
                    {
                        $uri .= '-' . $sort;
                    }
                    if (!empty($order))
                    {
                        $uri .= '-' . $order;
                    }
                }
                else
                {
                    $uri = 'brand.php?id=' . $bid;
					// 新增 rate_id 参数处理
                    if (isset($rate_id) && $rate_id > 0)
                    {
                        $uri .= '-rate_' . $rate_id;
                    }
                    // 新增语言参数处理
                    if (isset($l) && !empty($l))
                    {
                        $uri .= '-l_' . $l;
                    }
                    if (!empty($cid))
                    {
                        $uri .= '&amp;cat=' . $cid;
                    }
                    if (!empty($filter_attr))
                    {
                    	$uri .='&amp;filter_attr=' . $filter_attr;
                    }
                    if (!empty($page))
                    {
                        $uri .= '&amp;page=' . $page;
                    }
                    if (!empty($sort))
                    {
                        $uri .= '&amp;sort=' . $sort;
                    }
                    if (!empty($order))
                    {
                        $uri .= '&amp;order=' . $order;
                    }
                }
            }

            break;
        case 'article_cat':
            if (empty($acid))
            {
                return false;
            }
            else
            {
                if ($rewrite)
                {
                    $uri = 'article_cat-' . $acid;
					// 新增 rate_id 参数处理
                    if (isset($rate_id) && $rate_id > 0)
                    {
                        $uri .= '-rate_' . $rate_id;
                    }
                    // 新增语言参数处理
                    if (isset($l) && !empty($l))
                    {
                        $uri .= '-l_' . $l;
                    }
                    if (!empty($page))
                    {
                        $uri .= '-' . $page;
                    }
                    if (!empty($sort))
                    {
                        $uri .= '-' . $sort;
                    }
                    if (!empty($order))
                    {
                        $uri .= '-' . $order;
                    }
                    if (!empty($keywords))
                    {
                        $uri .= '-' . $keywords;
                    }
                }
                else
                {
                    $uri = 'article_cat.php?id=' . $acid;
					// 新增 rate_id 参数处理
                    if (isset($rate_id) && $rate_id > 0)
                    {
                        $uri .= '-rate_' . $rate_id;
                    }
                    // 新增语言参数处理
                    if (isset($l) && !empty($l))
                    {
                        $uri .= '-l_' . $l;
                    }
                    if (!empty($page))
                    {
                        $uri .= '&amp;page=' . $page;
                    }
                    if (!empty($sort))
                    {
                        $uri .= '&amp;sort=' . $sort;
                    }
                    if (!empty($order))
                    {
                        $uri .= '&amp;order=' . $order;
                    }
                    if (!empty($keywords))
                    {
                        $uri .= '&amp;keywords=' . $keywords;
                    }
                }
            }

            break;
        case 'article':
            if (empty($aid))
            {
                return false;
            }
            else
            {
                $uri = $rewrite ? 'article-' . $aid : 'article.php?id=' . $aid;
            }

            break;
        case 'group_buy':
            if (empty($gbid))
            {
                return false;
            }
            else
            {
                $uri = $rewrite ? 'group_buy-' . $gbid : 'group_buy.php?act=view&amp;id=' . $gbid;
            }

            break;
        case 'auction':
            if (empty($auid))
            {
                return false;
            }
            else
            {
                $uri = $rewrite ? 'auction-' . $auid : 'auction.php?act=view&amp;id=' . $auid;
            }

            break;
        case 'snatch':
            if (empty($sid))
            {
                return false;
            }
            else
            {
                $uri = $rewrite ? 'snatch-' . $sid : 'snatch.php?id=' . $sid;
            }

            break;
        case 'search':
            break;
        case 'exchange':
            if ($rewrite)
            {
                $uri = 'exchange-' . $cid;
                if (isset($price_min))
                {
                    $uri .= '-min'.$price_min;
                }
                if (isset($price_max))
                {
                    $uri .= '-max'.$price_max;
                }
                if (!empty($page))
                {
                    $uri .= '-' . $page;
                }
                if (!empty($sort))
                {
                    $uri .= '-' . $sort;
                }
                if (!empty($order))
                {
                    $uri .= '-' . $order;
                }
            }
            else
            {
                $uri = 'exchange.php?cat_id=' . $cid;
                if (isset($price_min))
                {
                    $uri .= '&amp;integral_min=' . $price_min;
                }
                if (isset($price_max))
                {
                    $uri .= '&amp;integral_max=' . $price_max;
                }

                if (!empty($page))
                {
                    $uri .= '&amp;page=' . $page;
                }
                if (!empty($sort))
                {
                    $uri .= '&amp;sort=' . $sort;
                }
                if (!empty($order))
                {
                    $uri .= '&amp;order=' . $order;
                }
            }

            break;
        case 'exchange_goods':
            if (empty($gid))
            {
                return false;
            }
            else
            {
                $uri = $rewrite ? 'exchange-id' . $gid : 'exchange.php?id=' . $gid . '&amp;act=view';
            }

            break;
        case 'recommend':
            if (empty($act))
            {
                return false;
            }
            else
            {
                $uri = 'recommend.php?act=' . $act;
                if (!empty($page))
                {
                    $uri .= '&amp;page=' . $page;
                }
                if (!empty($sort))
                {
                    $uri .= '&amp;sort=' . $sort;
                }
                if (!empty($order))
                {
                    $uri .= '&amp;order=' . $order;
                }
            }

            break;    
        default:
            return false;
            break;
    }

    if ($rewrite)
    {
        if ($rewrite == 2 && !empty($append))
        {
            $uri .= '-' . urlencode(preg_replace('/[\.|\/|\?|&|\+|\\\|\'|"|,]+/', '', $append));
        }

        $uri .= '.html';
    }
    if (($rewrite == 2) && (strpos(strtolower(EC_CHARSET), 'utf') !== 0))
    {
        $uri = urlencode($uri);
    }
    return $uri;
}
function build_uri_bak($app, $params, $append = '', $page = 0, $keywords = '', $size = 0)
{
    static $rewrite = NULL;

    if ($rewrite === NULL)
    {
        $rewrite = intval($GLOBALS['_CFG']['rewrite']);
    }

    $args = array('cid'   => 0,
        'gid'   => 0,
        'bid'   => 0,
        'acid'  => 0,
        'aid'   => 0,
        'sid'   => 0,
        'gbid'  => 0,
        'auid'  => 0,
        'sort'  => '',
        'order' => ''
    );

    extract(array_merge($args, $params));

    $uri = '';
    switch ($app)
    {
        case 'category':
            if (empty($cid))
            {
                return false;
            }
            else
            {
                if ($rewrite)
                {
                    $uri = 'category-' . $cid;
                    if (isset($bid))
                    {
                        $uri .= '-b' . $bid;
                    }
                    if (isset($price_min))
                    {
                        $uri .= '-min'.$price_min;
                    }
                    if (isset($price_max))
                    {
                        $uri .= '-max'.$price_max;
                    }
                    if (isset($filter_attr))
                    {
                        $uri .= '-attr' . $filter_attr;
                    }
                    if (!empty($page))
                    {
                        $uri .= '-' . $page;
                    }
                    if (!empty($sort))
                    {
                        $uri .= '-' . $sort;
                    }
                    if (!empty($order))
                    {
                        $uri .= '-' . $order;
                    }
                }
                else
                {
                    $uri = 'category.php?id=' . $cid;
                    if (!empty($bid))
                    {
                        $uri .= '&amp;brand=' . $bid;
                    }
                    if (isset($price_min))
                    {
                        $uri .= '&amp;price_min=' . $price_min;
                    }
                    if (isset($price_max))
                    {
                        $uri .= '&amp;price_max=' . $price_max;
                    }
                    if (!empty($filter_attr))
                    {
                        $uri .='&amp;filter_attr=' . $filter_attr;
                    }

                    if (!empty($page))
                    {
                        $uri .= '&amp;page=' . $page;
                    }
                    if (!empty($sort))
                    {
                        $uri .= '&amp;sort=' . $sort;
                    }
                    if (!empty($order))
                    {
                        $uri .= '&amp;order=' . $order;
                    }
                }
            }

            break;
            case 'activity_son':
            	if (empty($cid))
            	{
            		return false;
            	}
            	else
            	{
            		if ($rewrite)
            		{
            			$uri = 'activity_son-' . $cid;
            			if (isset($bid))
            			{
            				$uri .= '-b' . $bid;
            			}
            			if (isset($price_min))
            			{
            				$uri .= '-min'.$price_min;
            			}
            			if (isset($price_max))
            			{
            				$uri .= '-max'.$price_max;
            			}
            			if (isset($filter_attr))
            			{
            				$uri .= '-attr' . $filter_attr;
            			}
            			if (!empty($page))
            			{
            				$uri .= '-' . $page;
            			}
            			if (!empty($sort))
            			{
            				$uri .= '-' . $sort;
            			}
            			if (!empty($order))
            			{
            				$uri .= '-' . $order;
            			}
            		}
            		else
            		{
            			$uri = 'activity_son.php?step=show_goods&id=' . $cid;
            			if (!empty($bid))
            			{
            				$uri .= '&amp;brand=' . $bid;
            			}
            			if (isset($price_min))
            			{
            				$uri .= '&amp;price_min=' . $price_min;
            			}
            			if (isset($price_max))
            			{
            				$uri .= '&amp;price_max=' . $price_max;
            			}
            			if (!empty($filter_attr))
            			{
            				$uri .='&amp;filter_attr=' . $filter_attr;
            			}
            
            			if (!empty($page))
            			{
            				$uri .= '&amp;page=' . $page;
            			}
            			if (!empty($sort))
            			{
            				$uri .= '&amp;sort=' . $sort;
            			}
            			if (!empty($order))
            			{
            				$uri .= '&amp;order=' . $order;
            			}
            		}
            	}
            
            	break;
        case 'goods':
            if (empty($gid))
            {
                return false;
            }
            else
            {
                $uri = $rewrite ? 'goods-' . $gid : 'goods.php?id=' . $gid;
            }

            break;
        case 'brand':
            if (empty($bid))
            {
                return false;
            }
            else
            {
                if ($rewrite)
                {
                    $uri = 'brand-' . $bid;
                    if (isset($cid))
                    {
                        $uri .= '-c' . $cid;
                    }
                    if (!empty($page))
                    {
                        $uri .= '-' . $page;
                    }
                    if (!empty($sort))
                    {
                        $uri .= '-' . $sort;
                    }
                    if (!empty($order))
                    {
                        $uri .= '-' . $order;
                    }
                }
                else
                {
                    $uri = 'brand.php?id=' . $bid;
                    if (!empty($cid))
                    {
                        $uri .= '&amp;cat=' . $cid;
                    }
                    if (!empty($filter_attr))
                    {
                    	$uri .='&amp;filter_attr=' . $filter_attr;
                    }
                    if (!empty($page))
                    {
                        $uri .= '&amp;page=' . $page;
                    }
                    if (!empty($sort))
                    {
                        $uri .= '&amp;sort=' . $sort;
                    }
                    if (!empty($order))
                    {
                        $uri .= '&amp;order=' . $order;
                    }
                }
            }

            break;
        case 'article_cat':
            if (empty($acid))
            {
                return false;
            }
            else
            {
                if ($rewrite)
                {
                    $uri = 'article_cat-' . $acid;
                    if (!empty($page))
                    {
                        $uri .= '-' . $page;
                    }
                    if (!empty($sort))
                    {
                        $uri .= '-' . $sort;
                    }
                    if (!empty($order))
                    {
                        $uri .= '-' . $order;
                    }
                    if (!empty($keywords))
                    {
                        $uri .= '-' . $keywords;
                    }
                }
                else
                {
                    $uri = 'article_cat.php?id=' . $acid;
                    if (!empty($page))
                    {
                        $uri .= '&amp;page=' . $page;
                    }
                    if (!empty($sort))
                    {
                        $uri .= '&amp;sort=' . $sort;
                    }
                    if (!empty($order))
                    {
                        $uri .= '&amp;order=' . $order;
                    }
                    if (!empty($keywords))
                    {
                        $uri .= '&amp;keywords=' . $keywords;
                    }
                }
            }

            break;
        case 'article':
            if (empty($aid))
            {
                return false;
            }
            else
            {
                $uri = $rewrite ? 'article-' . $aid : 'article.php?id=' . $aid;
            }

            break;
        case 'group_buy':
            if (empty($gbid))
            {
                return false;
            }
            else
            {
                $uri = $rewrite ? 'group_buy-' . $gbid : 'group_buy.php?act=view&amp;id=' . $gbid;
            }

            break;
        case 'auction':
            if (empty($auid))
            {
                return false;
            }
            else
            {
                $uri = $rewrite ? 'auction-' . $auid : 'auction.php?act=view&amp;id=' . $auid;
            }

            break;
        case 'snatch':
            if (empty($sid))
            {
                return false;
            }
            else
            {
                $uri = $rewrite ? 'snatch-' . $sid : 'snatch.php?id=' . $sid;
            }

            break;
        case 'search':
            break;
        case 'exchange':
            if ($rewrite)
            {
                $uri = 'exchange-' . $cid;
                if (isset($price_min))
                {
                    $uri .= '-min'.$price_min;
                }
                if (isset($price_max))
                {
                    $uri .= '-max'.$price_max;
                }
                if (!empty($page))
                {
                    $uri .= '-' . $page;
                }
                if (!empty($sort))
                {
                    $uri .= '-' . $sort;
                }
                if (!empty($order))
                {
                    $uri .= '-' . $order;
                }
            }
            else
            {
                $uri = 'exchange.php?cat_id=' . $cid;
                if (isset($price_min))
                {
                    $uri .= '&amp;integral_min=' . $price_min;
                }
                if (isset($price_max))
                {
                    $uri .= '&amp;integral_max=' . $price_max;
                }

                if (!empty($page))
                {
                    $uri .= '&amp;page=' . $page;
                }
                if (!empty($sort))
                {
                    $uri .= '&amp;sort=' . $sort;
                }
                if (!empty($order))
                {
                    $uri .= '&amp;order=' . $order;
                }
            }

            break;
        case 'exchange_goods':
            if (empty($gid))
            {
                return false;
            }
            else
            {
                $uri = $rewrite ? 'exchange-id' . $gid : 'exchange.php?id=' . $gid . '&amp;act=view';
            }

            break;
        case 'recommend':
            if (empty($act))
            {
                return false;
            }
            else
            {
                $uri = 'recommend.php?act=' . $act;
                if (!empty($page))
                {
                    $uri .= '&amp;page=' . $page;
                }
                if (!empty($sort))
                {
                    $uri .= '&amp;sort=' . $sort;
                }
                if (!empty($order))
                {
                    $uri .= '&amp;order=' . $order;
                }
            }

            break;    
        default:
            return false;
            break;
    }

    if ($rewrite)
    {
        if ($rewrite == 2 && !empty($append))
        {
            $uri .= '-' . urlencode(preg_replace('/[\.|\/|\?|&|\+|\\\|\'|"|,]+/', '', $append));
        }

        $uri .= '.html';
    }
    if (($rewrite == 2) && (strpos(strtolower(EC_CHARSET), 'utf') !== 0))
    {
        $uri = urlencode($uri);
    }
    return $uri;
}

/**
 * 格式化重量：小于1千克用克表示，否则用千克表示
 * @param   float   $weight     重量
 * @return  string  格式化后的重量
 */
function formated_weight($weight)
{
    $weight = round(floatval($weight), 3);
    if ($weight > 0)
    {
        if ($weight < 1)
        {
            /* 小于1千克，用克表示 */
            return intval($weight * 1000) . $GLOBALS['_LANG']['gram'];
        }
        else
        {
            /* 大于1千克，用千克表示 */
            return $weight . $GLOBALS['_LANG']['kilogram'];
        }
    }
    else
    {
        return 0;
    }
}

/**
 * 记录帐户变动
 * @param   int     $user_id        用户id
 * @param   float   $user_money     可用余额变动
 * @param   float   $frozen_money   冻结余额变动
 * @param   int     $rank_points    等级积分变动
 * @param   int     $pay_points     消费积分变动
 * @param   string  $change_desc    变动说明
 * @param   int     $change_type    变动类型：参见常量文件
 * @return  void
 */
function log_account_change($user_id, $user_money = 0, $frozen_money = 0, $rank_points = 0, $pay_points = 0, $change_desc = '', $change_type = ACT_OTHER)
{
    /* 插入帐户变动记录 */
    $account_log = array(
        'user_id'       => $user_id,
        'user_money'    => $user_money,
        'frozen_money'  => $frozen_money,
        'rank_points'   => $rank_points,
        'pay_points'    => $pay_points,
        'change_time'   => gmtime(),
        'change_desc'   => $change_desc,
        'change_type'   => $change_type
    );
    $GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('account_log'), $account_log, 'INSERT');

    /* 更新用户信息 */
    $sql = "UPDATE " . $GLOBALS['ecs']->table('users') .
        " SET user_money = user_money + ('$user_money')," .
        " frozen_money = frozen_money + ('$frozen_money')," .
        " rank_points = rank_points + ('$rank_points')," .
        " pay_points = pay_points + ('$pay_points')" .
        " WHERE user_id = '$user_id' LIMIT 1";

    $GLOBALS['db']->query($sql);
}
/**
 * 记录帐户变动
 * @param   int     $user_id        用户id
 * @param   float   $user_money     可用余额变动
 * @param   float   $frozen_money   冻结余额变动
 * @param   int     $rank_points    等级积分变动
 * @param   int     $pay_points     消费积分变动
 * @param   string  $change_desc    变动说明
 * @param   int     $change_type    变动类型：参见常量文件
 * @return  void
 */
function log_account_change_dl($user_id, $user_money = 0, $frozen_money = 0, $rank_points = 0, $pay_points = 0, $change_desc = '', $change_type = ACT_OTHER)
{
	/* 插入帐户变动记录 */
	$account_log = array(
			'user_id'       => $user_id,
			'user_money'    => $user_money,
			'frozen_money'  => $frozen_money,
			'rank_points'   => $rank_points,
			'pay_points'    => $pay_points,
			'change_time'   => gmtime(),
			'change_desc'   => $change_desc,
			'change_type'   => $change_type,
            'dl_use'        =>1
	);
	$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('account_log'), $account_log, 'INSERT');

	/* 更新用户信息 */
	$sql = "UPDATE " . $GLOBALS['ecs']->table('users') .
	" SET dl_money = dl_money + ('$user_money')," .
	" frozen_money = frozen_money + ('$frozen_money')," .
	" rank_points = rank_points + ('$rank_points')," .
	" pay_points = pay_points + ('$pay_points')" .
	" WHERE user_id = '$user_id' LIMIT 1";

	$GLOBALS['db']->query($sql);
}
/**
 * 记录帐户变动
 * @param   int     $user_id        用户id
 * @param   float   $user_money     可用余额变动
 * @param   float   $frozen_money   冻结余额变动
 * @param   int     $rank_points    等级积分变动
 * @param   int     $pay_points     消费积分变动
 * @param   string  $change_desc    变动说明
 * @param   int     $change_type    变动类型：参见常量文件
 * @return  void
 */
function log_account_change_dlfc($user_id, $user_money = 0, $frozen_money = 0, $rank_points = 0, $pay_points = 0, $change_desc = '', $change_type = ACT_OTHER)
{
	/* 插入帐户变动记录 */
	$account_log = array(
			'user_id'       => $user_id,
			'user_money'    => $user_money,
			'frozen_money'  => $frozen_money,
			'rank_points'   => $rank_points,
			'pay_points'    => $pay_points,
			'change_time'   => gmtime(),
			'change_desc'   => $change_desc,
			'change_type'   => $change_type
	);
	$GLOBALS['db']->autoExecute($GLOBALS['ecs']->table('account_log'), $account_log, 'INSERT');

	/* 更新用户信息 */
	$sql = "UPDATE " . $GLOBALS['ecs']->table('users') .
	" SET dlfcmoney = dlfcmoney + ('$user_money')," .
	" frozen_money = frozen_money + ('$frozen_money')," .
	" rank_points = rank_points + ('$rank_points')," .
	" pay_points = pay_points + ('$pay_points')" .
	" WHERE user_id = '$user_id' LIMIT 1";

	$GLOBALS['db']->query($sql);
}
/**
 * 获得指定分类下的子分类的数组
 *
 * @access  public
 * @param   int     $cat_id     分类的ID
 * @param   int     $selected   当前选中分类的ID
 * @param   boolean $re_type    返回的类型: 值为真时返回下拉列表,否则返回数组
 * @param   int     $level      限定返回的级数。为0时返回所有级数
 * @return  mix
 */
function article_cat_list($cat_id = 0, $selected = 0, $re_type = true, $level = 0)
{
    static $res = NULL;

    if ($res === NULL)
    {
        $data = read_static_cache('art_cat_pid_releate');
        if ($data === false)
        {
            $sql = "SELECT c.*, COUNT(s.cat_id) AS has_children, COUNT(a.article_id) AS aricle_num ".
                ' FROM ' . $GLOBALS['ecs']->table('article_cat') . " AS c".
                " LEFT JOIN " . $GLOBALS['ecs']->table('article_cat') . " AS s ON s.parent_id=c.cat_id".
                " LEFT JOIN " . $GLOBALS['ecs']->table('article') . " AS a ON a.cat_id=c.cat_id ".
                " GROUP BY c.cat_id ".
                " ORDER BY parent_id, sort_order ASC";
            $res = $GLOBALS['db']->getAll($sql);
            write_static_cache('art_cat_pid_releate', $res);
        }
        else
        {
            $res = $data;
        }
    }

    if (empty($res) == true)
    {
        return $re_type ? '' : array();
    }

    $options = article_cat_options($cat_id, $res); // 获得指定分类下的子分类的数组

    /* 截取到指定的缩减级别 */
    if ($level > 0)
    {
        if ($cat_id == 0)
        {
            $end_level = $level;
        }
        else
        {
            $first_item = reset($options); // 获取第一个元素
            $end_level  = $first_item['level'] + $level;
        }

        /* 保留level小于end_level的部分 */
        foreach ($options AS $key => $val)
        {
            if ($val['level'] >= $end_level)
            {
                unset($options[$key]);
            }
        }
    }

    $pre_key = 0;
    foreach ($options AS $key => $value)
    {
        $options[$key]['has_children'] = 1;
        if ($pre_key > 0)
        {
            if ($options[$pre_key]['cat_id'] == $options[$key]['parent_id'])
            {
                $options[$pre_key]['has_children'] = 1;
            }
        }
        $pre_key = $key;
    }

    if ($re_type == true)
    {
        $select = '';
        foreach ($options AS $var)
        {
            $select .= '<option value="' . $var['cat_id'] . '" ';
            $select .= ' cat_type="' . $var['cat_type'] . '" ';
            $select .= ($selected == $var['cat_id']) ? "selected='ture'" : '';
            $select .= '>';
            if ($var['level'] > 0)
            {
                $select .= str_repeat('&nbsp;', $var['level'] * 4);
            }
            $select .= htmlspecialchars(addslashes($var['cat_name'])) . '</option>';
        }

        return $select;
    }
    else
    {
        foreach ($options AS $key => $value)
        {
            $options[$key]['url'] = build_uri('article_cat', array('acid' => $value['cat_id']), $value['cat_name']);
        }
        return $options;
    }
}

function article_cat_list_new($cat_id = 0, $selected = 0, $re_type = true, $rate_id=4, $level = 0)
{
            $sql = "SELECT c.*, COUNT(s.cat_id) AS has_children, COUNT(a.article_id) AS aricle_num ".
                ' FROM ' . $GLOBALS['ecs']->table('article_cat') . " AS c".
                " LEFT JOIN " . $GLOBALS['ecs']->table('article_cat') . " AS s ON s.parent_id=c.cat_id".
                " LEFT JOIN " . $GLOBALS['ecs']->table('article') . " AS a ON a.cat_id=c.cat_id ".
                " where c.area_exchange_rate_id=$rate_id GROUP BY c.cat_id ".
                " ORDER BY parent_id, sort_order ASC";
            $res = $GLOBALS['db']->getAll($sql);


    if (empty($res) == true)
    {
        return $re_type ? '' : array();
    }

    $options = article_cat_options($cat_id, $res); // 获得指定分类下的子分类的数组

    /* 截取到指定的缩减级别 */
    if ($level > 0)
    {
        if ($cat_id == 0)
        {
            $end_level = $level;
        }
        else
        {
            $first_item = reset($options); // 获取第一个元素
            $end_level  = $first_item['level'] + $level;
        }

        /* 保留level小于end_level的部分 */
        foreach ($options AS $key => $val)
        {
            if ($val['level'] >= $end_level)
            {
                unset($options[$key]);
            }
        }
    }

    $pre_key = 0;
    foreach ($options AS $key => $value)
    {
        $options[$key]['has_children'] = 1;
        if ($pre_key > 0)
        {
            if ($options[$pre_key]['cat_id'] == $options[$key]['parent_id'])
            {
                $options[$pre_key]['has_children'] = 1;
            }
        }
        $pre_key = $key;
    }

    if ($re_type == true)
    {
        $select = '';
        foreach ($options AS $var)
        {
            $select .= '<option value="' . $var['cat_id'] . '" ';
            $select .= ' cat_type="' . $var['cat_type'] . '" ';
            $select .= ($selected == $var['cat_id']) ? "selected='ture'" : '';
            $select .= '>';
            if ($var['level'] > 0)
            {
                $select .= str_repeat('&nbsp;', $var['level'] * 4);
            }
            $select .= htmlspecialchars(addslashes($var['cat_name'])) . '</option>';
        }

        return $select;
    }
    else
    {
        foreach ($options AS $key => $value)
        {
            $options[$key]['url'] = build_uri('article_cat', array('acid' => $value['cat_id']), $value['cat_name']);
        }
        return $options;
    }
}

/**
 * 过滤和排序所有文章分类，返回一个带有缩进级别的数组
 *
 * @access  private
 * @param   int     $cat_id     上级分类ID
 * @param   array   $arr        含有所有分类的数组
 * @param   int     $level      级别
 * @return  void
 */
function article_cat_options($spec_cat_id, $arr)
{
    static $cat_options = array();

    if (isset($cat_options[$spec_cat_id]))
    {
        return $cat_options[$spec_cat_id];
    }

    if (!isset($cat_options[0]))
    {
        $level = $last_cat_id = 0;
        $options = $cat_id_array = $level_array = array();
        while (!empty($arr))
        {
            foreach ($arr AS $key => $value)
            {
                $cat_id = $value['cat_id'];
                if ($level == 0 && $last_cat_id == 0)
                {
                    if ($value['parent_id'] > 0)
                    {
                        break;
                    }

                    $options[$cat_id]          = $value;
                    $options[$cat_id]['level'] = $level;
                    $options[$cat_id]['id']    = $cat_id;
                    $options[$cat_id]['name']  = $value['cat_name'];
                    unset($arr[$key]);

                    if ($value['has_children'] == 0)
                    {
                        continue;
                    }
                    $last_cat_id  = $cat_id;
                    $cat_id_array = array($cat_id);
                    $level_array[$last_cat_id] = ++$level;
                    continue;
                }

                if ($value['parent_id'] == $last_cat_id)
                {
                    $options[$cat_id]          = $value;
                    $options[$cat_id]['level'] = $level;
                    $options[$cat_id]['id']    = $cat_id;
                    $options[$cat_id]['name']  = $value['cat_name'];
                    unset($arr[$key]);

                    if ($value['has_children'] > 0)
                    {
                        if (end($cat_id_array) != $last_cat_id)
                        {
                            $cat_id_array[] = $last_cat_id;
                        }
                        $last_cat_id    = $cat_id;
                        $cat_id_array[] = $cat_id;
                        $level_array[$last_cat_id] = ++$level;
                    }
                }
                elseif ($value['parent_id'] > $last_cat_id)
                {
                    break;
                }
            }

            $count = count($cat_id_array);
            if ($count > 1)
            {
                $last_cat_id = array_pop($cat_id_array);
            }
            elseif ($count == 1)
            {
                if ($last_cat_id != end($cat_id_array))
                {
                    $last_cat_id = end($cat_id_array);
                }
                else
                {
                    $level = 0;
                    $last_cat_id = 0;
                    $cat_id_array = array();
                    continue;
                }
            }

            if ($last_cat_id && isset($level_array[$last_cat_id]))
            {
                $level = $level_array[$last_cat_id];
            }
            else
            {
                $level = 0;
            }
        }
        $cat_options[0] = $options;
    }
    else
    {
        $options = $cat_options[0];
    }

    if (!$spec_cat_id)
    {
        return $options;
    }
    else
    {
        if (empty($options[$spec_cat_id]))
        {
            return array();
        }

        $spec_cat_id_level = $options[$spec_cat_id]['level'];

        foreach ($options AS $key => $value)
        {
            if ($key != $spec_cat_id)
            {
                unset($options[$key]);
            }
            else
            {
                break;
            }
        }

        $spec_cat_id_array = array();
        foreach ($options AS $key => $value)
        {
            if (($spec_cat_id_level == $value['level'] && $value['cat_id'] != $spec_cat_id) ||
                ($spec_cat_id_level > $value['level']))
            {
                break;
            }
            else
            {
                $spec_cat_id_array[$key] = $value;
            }
        }
        $cat_options[$spec_cat_id] = $spec_cat_id_array;

        return $spec_cat_id_array;
    }
}

/**
 * 调用UCenter的函数
 *
 * @param   string  $func
 * @param   array   $params
 *
 * @return  mixed
 */
function uc_call($func, $params=null)
{
    restore_error_handler();
    if (!function_exists($func))
    {
        include_once(ROOT_PATH . 'uc_client/client.php');
    }

    $res = call_user_func_array($func, $params);

    set_error_handler('exception_handler');

    return $res;
}

/**
 * error_handle回调函数
 *
 * @return
 */
function exception_handler($errno, $errstr, $errfile, $errline)
{
    return;
}

/**
 * 重新获得商品图片与商品相册的地址
 *
 * @param int $goods_id 商品ID
 * @param string $image 原商品相册图片地址
 * @param boolean $thumb 是否为缩略图
 * @param string $call 调用方法(商品图片还是商品相册)
 * @param boolean $del 是否删除图片
 *
 * @return string   $url
 */
function get_image_path($goods_id, $image='', $thumb=false, $call='goods', $del=false)
{

    if(strstr ( $image, 'http://' ))
    {
        $url = $image;
    }
    else {
        $url = empty($image) ? $GLOBALS['_CFG']['no_picture'] : $image;
    }
    return $url;
}
/**
 * 重新获得商品图片与商品相册的地址
 *
 * @param int $goods_id 商品ID
 * @param string $image 原商品相册图片地址
 * @param boolean $thumb 是否为缩略图
 * @param string $call 调用方法(商品图片还是商品相册)
 * @param boolean $del 是否删除图片
 *
 * @return string   $url
 */
function get_image_path_app($goods_id, $image='', $thumb=false, $call='goods', $del=false)
{

	if(strstr ( $image, 'http://' ))
	{
		$url = $image;
	}
	else {
		$url = empty($image) ? $GLOBALS['_CFG']['no_picture'] : $image;
		$url = 'http://www.qunmara.com/'.$url;
	}
	return $url;
}
/**
 * 调用使用UCenter插件时的函数
 *
 * @param   string  $func
 * @param   array   $params
 *
 * @return  mixed
 */
function user_uc_call($func, $params = null)
{
    if (isset($GLOBALS['_CFG']['integrate_code']) && $GLOBALS['_CFG']['integrate_code'] == 'ucenter')
    {
        restore_error_handler();
        if (!function_exists($func))
        {
            include_once(ROOT_PATH . 'includes/lib_uc.php');
        }

        $res = call_user_func_array($func, $params);

        set_error_handler('exception_handler');

        return $res;
    }
    else
    {
        return;
    }

}

/**
 * 取得商品优惠价格列表
 * 按地区修改数量优惠价格
 *
 * @param   string  $goods_id    商品编号
 * @param   string  $price_type  价格类别(0为全店优惠比率，1为商品优惠价格，2为分类优惠比率)
 *
 * @return  优惠价格列表
 */
function get_volume_price_list($goods_id, $price_type = '1',$product_sn = 0,$areastring=0)
{	
    $dl_pd = 0;
	if(isset($_SESSION['user_id'])&&$_SESSION['user_id'])
	{
		$sql = "SELECT r.dl_pd FROM  ".$GLOBALS['ecs']->table('user_rank')." AS r , ".$GLOBALS['ecs']->table('users')." as u WHERE u.user_rank=r.rank_id and u.user_id=".$_SESSION['user_id'];
		$dl_pd = $GLOBALS['db']->getOne($sql);
	}
	$dl_goods = 0;
	$sql = " SELECT dl_goods FROM ".$GLOBALS['ecs']->table('goods')." WHERE goods_id=".$goods_id;
	$dl_goods = $GLOBALS['db']->getOne($sql);
	
	
    $volume_price = array();
    $time = gmtime();
    if($GLOBALS['db']->getOne("select count(*) from ".$GLOBALS['ecs']->table('goods')." where goods_id = $goods_id and  volume_start_date <= $time AND volume_end_date >= $time")) {
        if (empty($_SESSION['area_rate_id'])) {
            $area_rate_id = $areastring;
        } else {
            $area_rate_id = $_SESSION['area_rate_id'];
        }
        if($dl_pd==1&&$dl_goods==1)
        {
        	$area_rate_id = 4;   //代理登陆且是代理商品取香港价格
        }
        $temp_index = 0;
        $sql = "SELECT * FROM " . $GLOBALS['ecs']->table('price_area') .
            " WHERE price_type='volume_price' AND areaid='0' AND areaid_rate='$area_rate_id' AND goods_id='" . $goods_id . "'" . " ORDER BY `num`";

        $res = $GLOBALS['db']->getAll($sql);

        foreach ($res as $k => $v) {
            $volume_price[$temp_index] = array();
            $volume_price[$temp_index]['number'] = $v['num'];
            $volume_price[$temp_index]['price'] = $v['price'];
            $volume_price[$temp_index]['volume_j_fc'] = 0;
            $volume_price[$temp_index]['format_price'] = price_format($v['price']);
            $temp_index++;
        }
    }

    return $volume_price;
}


/**
 * 取得商品优惠价格列表
 * 按地区修改数量优惠价格
 *
 * @param   string  $goods_id    商品编号
 * @param   string  $price_type  价格类别(0为全店优惠比率，1为商品优惠价格，2为分类优惠比率)
 *
 * @return  优惠价格列表
 */
function get_volume_price_list_app($goods_id, $price_type = '1',$product_sn = 0,$area_rate_id=0)
{

	$volume_price = array();
	$time = gmtime();
	if($GLOBALS['db']->getOne("select count(*) from ".$GLOBALS['ecs']->table('goods')." where goods_id = $goods_id and  volume_start_date <= $time AND volume_end_date >= $time")) {
		
		
		
		$temp_index = 0;
		$sql = "SELECT * FROM " . $GLOBALS['ecs']->table('price_area') .
		" WHERE price_type='volume_price' AND areaid='0' AND areaid_rate='$area_rate_id' AND goods_id='" . $goods_id . "'" . " ORDER BY `num`";

		$res = $GLOBALS['db']->getAll($sql);

		foreach ($res as $k => $v) {
			$volume_price[$temp_index] = array();
			$volume_price[$temp_index]['number'] = $v['num'];
			$volume_price[$temp_index]['price'] = $v['price'];
			$volume_price[$temp_index]['volume_j_fc'] = 0;
			$volume_price[$temp_index]['format_price'] = price_format_app($v['price'],$area_rate_id);
			$temp_index++;
		}
	}

	return $volume_price;
}
/**
 * 取得货品优惠价格列表
 *按地区修改货品数量优惠价格
 * @param   string  $goods_id    商品编号
 * @param   string  $price_type  价格类别(0为全店优惠比率，1为商品优惠价格，2为分类优惠比率)
 *
 * @return  优惠价格列表
 */
function get_volume_price_list_sn($goods_id, $price_type = '1',$product_sn = 0,$areastring=0)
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
	
    $volume_price = array();
    $time = gmtime();
    if($GLOBALS['db']->getOne("select count(*) from ".$GLOBALS['ecs']->table('goods')." where goods_id = $goods_id and  volume_start_date <= $time AND volume_end_date >= $time")) {
        if (empty($_SESSION['area_rate_id'])) {
            $area_rate_id = $areastring;
        } else {
            $area_rate_id = $_SESSION['area_rate_id'];
        }

        if($dl_pd==1&&$dl_goods==1)
        {
        	$area_rate_id = 4; //代理登陆且代理商品取香港价格
        }
        $temp_index = 0;
        $sql = $sql = "SELECT * FROM " . $GLOBALS['ecs']->table('price_area') .
            " WHERE price_type='sn_volume_price' AND areaid='0' AND areaid_rate='$area_rate_id' AND goods_id='" . $goods_id . "'  AND product_sn='" . $product_sn .

            "' ORDER BY `num`";

        $res = $GLOBALS['db']->getAll($sql);

        foreach ($res as $k => $v) {
            $volume_price[$temp_index] = array();
            $volume_price[$temp_index]['number'] = $v['num'];
            $volume_price[$temp_index]['price'] = $v['price'];
            $volume_price[$temp_index]['volume_j_fc'] = 0;
            $volume_price[$temp_index]['format_price'] = price_format($v['price']);
            $temp_index++;
        }
    }

    return $volume_price;
}

function update_cart_volume_price($goods_id){
    $volume_price  = '0'; //商品优惠价格 www.lyecs.com 老杨ECSHOP
    //取得商品优惠价格列表
    $price_list   = get_volume_price_list($goods_id, '1');

    if (!empty($price_list))
    {
        //获取所不同规格的相同商品数量 www.lyecs.com 老杨ECSHOP
        $sql = "SELECT SUM(goods_number) " .
            " FROM " . $GLOBALS['ecs']->table('cart') . " " .
            " WHERE session_id = '" . SESS_ID . "' AND goods_id= '$goods_id' AND rec_type = '" . CART_GENERAL_GOODS . "' ";
        $all_number = $GLOBALS['db']->getOne($sql);
        foreach ($price_list as $value)
        {
            if ($all_number >= $value['number'])
            {
                $volume_price = $value['price'];
            }
        }
        //如果有优惠价格，更新所不同规格的相同商品的价格 www.lyecs.com 老杨ECSHOP
        if($volume_price){
            $sql = "UPDATE ".$GLOBALS['ecs']->table('cart'). " SET goods_price = '$volume_price' ".
                " WHERE session_id = '" . SESS_ID . "' AND goods_id= '$goods_id' AND rec_type = '" . CART_GENERAL_GOODS . "' ";
            $GLOBALS['db']->query($sql);
        }
    }
}
function update_cart_volume_price2($goods_id,$areaid,$products_sn,$spec){
	$volume_price  = '0'; //商品优惠价格 www.lyecs.com 老杨ECSHOP
	//取得商品优惠价格列表
	$price_list   = get_volume_price_list($goods_id, '1',0,$areaid);

	$pan  = 0;
	$dl_pd = 0;
	if($_SESSION['user_id'])
	{
		$sql = "SELECT r.dl_pd FROM  ".$GLOBALS['ecs']->table('user_rank')." AS r , ".$GLOBALS['ecs']->table('users')." as u WHERE u.user_rank=r.rank_id and u.user_id=".$_SESSION['user_id'];
		$dl_pd = $GLOBALS['db']->getOne($sql);
	}
	$dl_goods = 0;
	$sql = " SELECT dl_goods FROM ".$GLOBALS['ecs']->table('goods')." WHERE goods_id=".$goods_id;
	$dl_goods = $GLOBALS['db']->getOne($sql);
	
	if (!empty($price_list))
	{
		if($dl_pd==1&&$dl_goods==1)
		{
			
		}else 
		{
			$sql = "SELECT sum(goods_number) FROM " .$GLOBALS['ecs']->table('cart').
			" WHERE session_id = '" .SESS_ID. "' AND goods_id = '$goods_id' ".
			" AND parent_id = 0 " .
			" AND extension_code not like '%package_buy%'    AND zengsong = 0 " .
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
				" AND parent_id = 0 AND goods_attr = '" .get_goods_attr_info11($goods_id,$spec). "' " .
				" AND extension_code not like '%package_buy%'    AND zengsong = 0 " .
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
				" SET  goods_price = '$volume_price' WHERE goods_id='$goods_id' AND session_id='" . SESS_ID ."' AND zengsong = 0 AND goods_attr = '" .get_goods_attr_info11($goods_id,$spec). "' " ;
				
				$GLOBALS['db']->query($sql);
			}
		}
	
	
	
	
	}

}


/**
 * 取得商品最小的价格
 *
 * @param   string  $goods_id      商品编号
 *
 * @return  商品最小价格
 */
function get_goods_price_small($goods_id){
    $dl_pd = 0;
    if($_SESSION['user_id'])
    {
        $sql = "SELECT r.dl_pd FROM  ".$GLOBALS['ecs']->table('user_rank')." AS r , ".$GLOBALS['ecs']->table('users')." as u WHERE u.user_rank=r.rank_id and u.user_id=".$_SESSION['user_id'];
        $dl_pd = $GLOBALS['db']->getOne($sql);
    }

    $sql = "select * from ".$GLOBALS['ecs']->table('goods')." where goods_id=$goods_id";
    $goods_info = $GLOBALS['db']->getRow($sql);
    $dl_goods = $goods_info['dl_goods'];

    $promote_price = 0;
    $volume_price = 0;
    $sn_volume_price = 0;
    $fav_price = 0;


    $time = gmtime();
    //促销价
    $sql = "select p.price from ".$GLOBALS['ecs']->table('goods')." as g,".$GLOBALS['ecs']->table('price_area')." as p where p.goods_id=g.goods_id and g.is_promote=1 and g.promote_start_date <= $time and g.promote_end_date >= $time".
        " and p.areaid=0 and p.areaid_rate=".$_SESSION['area_rate_id']." and p.price_type='promote_price' and g.goods_id=$goods_id";
    $promote_price = $GLOBALS['db']->getOne($sql);
    if(empty($promote_price)){
        $promote_price = 0;
    }

    //数量优惠
    $sql = "select p.price from ".$GLOBALS['ecs']->table('goods')." as g,".$GLOBALS['ecs']->table('price_area')." as p where p.goods_id=g.goods_id and g.volume_start_date <= $time and g.volume_end_date >= $time".
        " and p.areaid=0 and p.num <> 0 and p.areaid_rate=".$_SESSION['area_rate_id']." and p.price_type='volume_price'and g.goods_id=$goods_id";
    $volume_list = $GLOBALS['db']->getAll($sql);
    $volume = array();
    foreach($volume_list as $v){
        $volume[]=$v['price'];
    }
    if(!empty($volume)){
        $volume_price = min($volume);
    }

    $sql = "select p.price from ".$GLOBALS['ecs']->table('goods')." as g,".$GLOBALS['ecs']->table('price_area')." as p where p.goods_id=g.goods_id and g.volume_start_date <= $time and g.volume_end_date >= $time".
        " and p.areaid=0 and p.num <> 0 and p.areaid_rate=".$_SESSION['area_rate_id']." and p.price_type='sn_volume_price'and g.goods_id=$goods_id";
    $snvolume_list = $GLOBALS['db']->getAll($sql);
    $snvolume = array();
    foreach($snvolume_list as $v){
        $snvolume[]=$v['price'];
    }
    if(!empty($snvolume)){
		$snvolume = intval($snvolume);
        $sn_volume_price = min($snvolume);
    }

    //优惠活动价
    $list = get_promotion_info($goods_id);
    $act_price = array();
    if($dl_pd==1&&$dl_goods==1)
    {
        $shop_price_rate = get_price_area($goods_id,0,'shop_price',0,0,4);//取地区促销价格
    }else
    {
        $shop_price_rate = get_price_area($goods_id,0,'shop_price',0,0,$_SESSION['area_rate_id']);//取地区促销价格
    }

    foreach($list as $vl){
    	if(isset($vl['buy']))
    	{
        $xlh = unserialize($vl['buy']);
        $zk_price = 0;
        if(isset($xlh))
        {
        foreach ($xlh as $key=>$v) {
			// 新增：act_type=5 专用逻辑 - 计算最大件数下的单件最低价格
                if ($vl['act_type'] == 5) {
                    $max_buy = 0; // 最大购买件数
                    $max_total_price = 0; // 最大件数对应的地区总价
                    $area_id = intval($_SESSION['area_rate_id']); // 当前地区ID

                    // 遍历xlh数组，找到最大buy值及对应总价
                    foreach ($xlh as $item) {
                        // 校验必要字段
                        if (!isset($item['buy']) || !isset($item[$area_id])) continue;
                        
                        $buy_num = intval($item['buy']);
                        $total_price = floatval($item[$area_id]);
                        
                        // 只处理有效价格（总价>0）
                        if ($total_price <= 0) continue;

                        // 更新最大件数和对应总价
                        if ($buy_num > $max_buy) {
                            $max_buy = $buy_num;
                            $max_total_price = $total_price;
                        }
                    }

                    // 计算最大件数下的单件价格（避免除以0）
                    if ($max_buy > 0 && $max_total_price > 0) {
                        $zk_price = $max_total_price / $max_buy; // 核心：总价/件数=单件价
                    }
					
                }
				
            if ($vl['act_type'] == 4) {
                $zk_price = $shop_price_rate * $v / 10;

            }
			if ($vl['act_type'] == 8) {
                $zk_price = $shop_price_rate * $v / 10;

            }
            if ($vl['act_type'] == 2) {

                $zk_price = $shop_price_rate * $v / 100;
            }
			
            if ($vl['act_type'] == 3) {
				$key = intval($key);
                 $zk_price = ($shop_price_rate * ($key-$v)) / ($key );

            }

            if (isset($v['buy']) && $v['buy'] > 0 && isset($v[$_SESSION['area_rate_id']]) && $v[$_SESSION['area_rate_id']] > 0) {
                $zk_price = $v[$_SESSION['area_rate_id']] / $v['buy'];
            }
        }
        }
        if(!empty($zk_price)) {
            $act_price[] = $zk_price;
        }
    }
    }

    if(!empty($act_price)){
        $fav_price = ceil(min($act_price));
    }

    $price = array();
    if(!empty($promote_price)&&$promote_price>0){
        $price[]=$promote_price;
    }
    if(!empty($volume_price)){
        $price[]=$volume_price;
    }
    if(!empty($sn_volume_price)){
        $price[]=$sn_volume_price;
    }
    if(!empty($fav_price)){
        $price[]=$fav_price;
    }

    if(empty($price)){
        $res = 0;
    }else{
        $res = min($price);
    }
    return $res;
}
/**
 * 取得商品最小的价格
 *
 * @param   string  $goods_id      商品编号
 *
 * @return  商品+属性加价最小价格
 */
function get_goods_price_small_sx($goods_id,$suxing){
	$dl_pd = 0;
	if($_SESSION['user_id'])
	{
		$sql = "SELECT r.dl_pd FROM  ".$GLOBALS['ecs']->table('user_rank')." AS r , ".$GLOBALS['ecs']->table('users')." as u WHERE u.user_rank=r.rank_id and u.user_id=".$_SESSION['user_id'];
		$dl_pd = $GLOBALS['db']->getOne($sql);
	}

	$sql = "select * from ".$GLOBALS['ecs']->table('goods')." where goods_id=$goods_id";
	$goods_info = $GLOBALS['db']->getRow($sql);
	$dl_goods = $goods_info['dl_goods'];

	$promote_price = 0;
	$volume_price = 0;
	$sn_volume_price = 0;
	$fav_price = 0;


	$time = gmtime();
	//促销价
	$sql = "select p.price from ".$GLOBALS['ecs']->table('goods')." as g,".$GLOBALS['ecs']->table('price_area')." as p where p.goods_id=g.goods_id and g.is_promote=1 and g.promote_start_date <= $time and g.promote_end_date >= $time".
			" and p.areaid=0 and p.areaid_rate=".$_SESSION['area_rate_id']." and p.price_type='promote_price' and g.goods_id=$goods_id";
	$promote_price = $GLOBALS['db']->getOne($sql);
	if($promote_price>0&&$suxing>0)
	{
		$promote_price = $promote_price+$suxing;
	}
	
	if(empty($promote_price)){
		$promote_price = 0;
	}

	//数量优惠
	$sql = "select p.price from ".$GLOBALS['ecs']->table('goods')." as g,".$GLOBALS['ecs']->table('price_area')." as p where p.goods_id=g.goods_id and g.volume_start_date <= $time and g.volume_end_date >= $time".
			" and p.areaid=0 and p.num <> 0 and p.areaid_rate=".$_SESSION['area_rate_id']." and p.price_type='volume_price'and g.goods_id=$goods_id";
	$volume_list = $GLOBALS['db']->getAll($sql);
	$volume = array();
	foreach($volume_list as $v){
		$volume[]=$v['price'];
	}
	if(!empty($volume)){
		$volume_price = min($volume);
		if($volume_price>0&&$suxing>0)
		{
			$volume_price = $volume_price+$suxing;
		}
	}
	
	$sql = "select p.price from ".$GLOBALS['ecs']->table('goods')." as g,".$GLOBALS['ecs']->table('price_area')." as p where p.goods_id=g.goods_id and g.volume_start_date <= $time and g.volume_end_date >= $time".
			" and p.areaid=0 and p.num <> 0 and p.areaid_rate=".$_SESSION['area_rate_id']." and p.price_type='sn_volume_price'and g.goods_id=$goods_id";
	$snvolume_list = $GLOBALS['db']->getAll($sql);
	$snvolume = array();
	foreach($snvolume_list as $v){
		$snvolume[]=$v['price'];
	}
	if(!empty($snvolume)){
		$sn_volume_price = min($snvolume);
		if($sn_volume_price>0&&$suxing>0)
		{
			$sn_volume_price = $sn_volume_price+$suxing;
		}
	}

	//优惠活动价
	$list = get_promotion_info($goods_id);
	$act_price = array();
	if($dl_pd==1&&$dl_goods==1)
	{
		$shop_price_rate = get_price_area($goods_id,0,'shop_price',0,0,4);//取地区促销价格
		if($suxing>0)
		{
			$shop_price_rate = $shop_price_rate+$suxing;
		
		}
	}else
	{
		$shop_price_rate = get_price_area($goods_id,0,'shop_price',0,0,$_SESSION['area_rate_id']);//取地区促销价格
		if($suxing>0)
		{
			$shop_price_rate = $shop_price_rate+$suxing;
		
		}
	}

	foreach($list as $key=>$vl){
		
		if(isset($vl['buy']))
		{
			$xlh = unserialize($vl['buy']);
			$zk_price = 0;
			if(isset($xlh))
			{
				foreach ($xlh as $key=>$v) {
					if ($vl['act_type'] == 4) {
						$zk_price = $shop_price_rate * $v / 10;

					}
					if ($vl['act_type'] == 8&&$key<6) {
						$zk_price = $shop_price_rate * $v / 10;

					}
					if ($vl['act_type'] == 2) {

						$zk_price = $shop_price_rate * $v / 100;
					}
					if ($vl['act_type'] == 3) {
						$zk_price = ($shop_price_rate * ($key-$v)) / ($key );

					}

					if (isset($v['buy']) && $v['buy'] > 0 && isset($v[$_SESSION['area_rate_id']]) && $v[$_SESSION['area_rate_id']] > 0) {
						$zk_price = $v[$_SESSION['area_rate_id']] / $v['buy'];
					}
				}
			}
			if(!empty($zk_price)) {
				$act_price[] = $zk_price;
			}
		}
	}

	if(!empty($act_price)){
		$fav_price = ceil(min($act_price));
	}

	$price = array();
	if(!empty($promote_price)&&$promote_price>0){
		$price[]=$promote_price;
	}
	if(!empty($volume_price)){
		$price[]=$volume_price;
	}
	if(!empty($sn_volume_price)){
		$price[]=$sn_volume_price;
	}
	if(!empty($fav_price)){
		$price[]=$fav_price;
	}

	if(empty($price)){
		$res = 0;
	}else{
		$res = min($price);
	}
	
	return $res;
}
/**
 * 取得商品最终使用价格
 *
 * @param   string  $goods_id      商品编号
 * @param   string  $goods_num     购买数量
 * @param   boolean $is_spec_price 是否加入规格价格
 * @param   mix     $spec          规格ID的数组或者逗号分隔的字符串
 *
 * @return  商品最终购买价格
 */
function get_final_price($goods_id, $goods_num = '1', $is_spec_price = false, $spec = array())
{
    $final_price   = '0'; //商品最终购买价格
    $volume_price  = '0'; //商品优惠价格
    $promote_price = '0'; //商品促销价格
    $user_price    = '0'; //商品会员价格

    //取得商品优惠价格列表
    $price_list   = get_volume_price_list($goods_id, '1');

    if (!empty($price_list))
    {
        foreach ($price_list as $value)
        {
            if ($goods_num >= $value['number'])
            {
                $volume_price = $value['price'];
            }
        }
    }

    //取得商品促销价格列表
    /* 取得商品信息 */
    $sql = "SELECT g.promote_price, g.promote_start_date, g.promote_end_date, ".
        "IFNULL(mp.user_price, g.shop_price * '" . $_SESSION['discount'] . "') AS shop_price ".
        " FROM " .$GLOBALS['ecs']->table('goods'). " AS g ".
        " LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
        "ON mp.goods_id = g.goods_id AND mp.user_rank = '" . $_SESSION['user_rank']. "' ".
        " WHERE g.goods_id = '" . $goods_id . "'" .
        " AND g.is_delete = 0";
    $goods = $GLOBALS['db']->getRow($sql);

    /* 计算商品的促销价格 */
    if ($goods['promote_price'] > 0)
    {
        $promote_price = bargain_price($goods['promote_price'], $goods['promote_start_date'], $goods['promote_end_date']);
    }
    else
    {
        $promote_price = 0;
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
            $spec_price   = spec_price($spec,$goods_id,$_SESSION['area_rate_id']);
            $final_price += $spec_price;
        }
    }
    if(!$volume_price){
        //如果没有优惠价格，更新所不同规格的相同商品的价格 www.lyecs.com 老杨ECSHOP
        $sql = "UPDATE ".$GLOBALS['ecs']->table('cart'). " SET goods_price = '$final_price' ".
            " WHERE session_id = '" . SESS_ID . "' AND goods_id= '$goods_id' AND rec_type = '" . CART_GENERAL_GOODS . "' ";
        $GLOBALS['db']->query($sql);
    }
    //返回商品最终购买价格
    return $final_price;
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
function get_final_price_new($goods_id, $goods_num = '0', $is_spec_price = false, $spec = array(),$areaid = 0, $products_sn=0,$discount=1,$user_rank=0)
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
            " AND extension_code not like '%package_buy%'    " .
            " AND rec_type = 'CART_GENERAL_GOODS' AND zengsong=0 and is_jianshu=0 ";
        
        $goods_num1 = $GLOBALS['db']->getOne($sql);
		if($goods_num>0)
		{
			$goods_num1  = $goods_num1+$goods_num;
		}else
		{
			if($goods_num == -1)// 专门给updata_cart_vo方法使用 换地区
			{
				$goods_num1  = $goods_num1+0;
			}else 
			{
				$goods_num1  = $goods_num1+1;
			}
			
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
                    " AND parent_id = 0 AND goods_attr = '" .get_goods_attr_info11($goods_id,$spec). "' " .
                    " AND extension_code not like '%package_buy%'    " .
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


    if(!empty($_SESSION['discount']))
    {
        $discount = $_SESSION['discount'];
    }
    if(!empty($_SESSION['user_rank']))
    {
        $user_rank = $_SESSION['user_rank'];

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
    if (isset($goods['promote_price'])&&$goods['promote_price'] > 0)
    {
        $promote_price = bargain_price($goods['promote_price'], $goods['promote_start_date'], $goods['promote_end_date']);
    }

    if(!empty($_SESSION['area_rate_id']))
    {
        $areaid = $_SESSION['area_rate_id'];
    }

    $dl_pd = 0;
    if($_SESSION['user_id'])
    {
    	$sql = "SELECT r.dl_pd FROM  ".$GLOBALS['ecs']->table('user_rank')." AS r , ".$GLOBALS['ecs']->table('users')." as u WHERE u.user_rank=r.rank_id and u.user_id=".$_SESSION['user_id'];
    	$dl_pd = $GLOBALS['db']->getOne($sql);
    }
    $dl_goods = 0;
    $sql = " SELECT dl_goods FROM ".$GLOBALS['ecs']->table('goods')." WHERE goods_id=".$goods_id;
    $dl_goods = $GLOBALS['db']->getOne($sql);

    if($promote_price > 0)
    {

        if($areaid > 0)
        {
        	if($dl_pd==1&&$dl_goods==1)
        	{
        		$promote_price_rate = get_price_area($goods_id,0,'promote_price',0,0,4);//代理登陆且是代理商品取香港价格
        		
        		$promote_price = $promote_price_rate > 0 ? $promote_price_rate : '';
        	}else 
        	{
        		$promote_price_rate = get_price_area($goods_id,0,'promote_price',0,0,$areaid);//取地区促销价格
        		
        		$promote_price = $promote_price_rate > 0 ? $promote_price_rate : '';
        	}
            
        }
    }
    if($dl_pd==1&&$dl_goods==1)
    {
    	$goods['shop_price'] = get_price_area($goods_id,0,'shop_price',0,0,4);//代理登陆且是代理商品取香港价格
    }else
    {
    	$goods['shop_price'] = get_price_area($goods_id,0,'shop_price',0,0,$areaid);//取地区价格
    }
   


    $sql = " SELECT show_price,special_rank,dl_pd,dl_discount FROM ".$GLOBALS['ecs']->table('user_rank')." WHERE rank_id='".$user_rank."'";

    $show_price = $GLOBALS['db']->getRow($sql);
    if((isset($show_price['show_price'])&&$show_price['show_price'] == 1) || (isset($show_price['special_rank'])&&$show_price['special_rank'] == 1))
    {
    	if($dl_pd==1&&$dl_goods==1)
    	{
    		$userprice = get_price_area($goods_id,0,'user_price',$user_rank,0,4);//代理登陆且是代理商品取香港价格
    	}else 
    	{
    		$userprice = get_price_area($goods_id,0,'user_price',$user_rank,0,$areaid);//取地区会员价格
    	}
        
       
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
            $goods['shop_price'] = ceil($goods['shop_price'] * $discount) ;

        }else
        {
            $goods['shop_price'] = $userprice;
        }
       
        //vip折上折促销
        if($promote_price > 0 && $user_rank == 1){
            $price_row = get_price_area_row($goods_id,0,'promote_price',0,0,$areaid);
            if($price_row['hd_id'] > 0){
                $goods['shop_price'] = ceil($goods['shop_price'] * $price_row['min_amount']/100);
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
            $spec_price   = spec_price($spec,$goods_id,$areaid);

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
                " AND extension_code not like '%package_buy%'    " .
                " AND rec_type = 'CART_GENERAL_GOODS' AND zengsong=0 and is_jianshu=0 ";
        }elseif($pan == 2)
        {
            $sql = "SELECT *  FROM " .$GLOBALS['ecs']->table('cart').
                " WHERE session_id = '" .SESS_ID. "' AND goods_id = '$goods_id' ".
                " AND parent_id = 0 AND goods_attr = '" .get_goods_attr_info11($goods_id,$spec). "' " .
                " AND extension_code not like '%package_buy%'    " .
                " AND rec_type = 'CART_GENERAL_GOODS' AND zengsong=0 and is_jianshu=0 ";
        }
        $cartlist = $GLOBALS['db']->getAll($sql);
        foreach ($cartlist as $key=>$value)
        {
            $sql = " SELECT product_sn FROM ".$GLOBALS['ecs']->table('products')." WHERE product_id=".$value['product_id']." AND areaid=0 ";
            $products_sn = $GLOBALS['db']->getOne($sql);
            if($dl_pd==1&&$dl_goods==1)
            {
            	$price_list1   = get_volume_price_list_sn($goods_id, '1',$products_sn,4);//代理登陆且是代理商品取香港价格
            }else 
            {
            	$price_list1   = get_volume_price_list_sn($goods_id, '1',$products_sn,$areaid);
            }
            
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
                $spec_price   = spec_price($spec,$goods_id,$areaid);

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
/**
 * 取得商品最终使用价格  重写。  long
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
function get_final_price_admin($goods_id, $goods_num = '1',$order_id, $is_spec_price = false, $spec = array(),$areaid = 0, $products_sn=0,$discount=1,$user_rank=0)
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

    $pan  = 0;
    if (!empty($price_list))
    {
        $sql = "SELECT sum(goods_number) FROM " .$GLOBALS['ecs']->table('order_goods').
            " WHERE order_id = " .$order_id. " AND goods_id = '$goods_id' ".
            " AND parent_id = 0 " .
            " AND extension_code not like '%package_buy%'   AND zengsong = 0 " ;
        $goods_num1 = $GLOBALS['db']->getOne($sql);
        $goods_num1  = $goods_num1+$goods_num;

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

                $sql = "SELECT sum(goods_number) FROM " .$GLOBALS['ecs']->table('order_goods').
                    " WHERE order_id = " .$order_id. " AND goods_id = '$goods_id' ".
                    " AND parent_id = 0 AND goods_attr = '" .get_goods_attr_info11($goods_id,$spec). "' " .
                    " AND extension_code not like '%package_buy%'    AND zengsong = 0 " ;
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

    if(!empty($_SESSION['area_rate_id']))
    {
        $areaid = $_SESSION['area_rate_id'];
    }


    if($promote_price > 0)
    {

        if($areaid > 0)
        {
            $promote_price_rate = get_price_area($goods_id,0,'promote_price',0,0,$areaid);//取地区促销价格

            $promote_price = $promote_price_rate > 0 ? $promote_price_rate : '';
        }
    }

    $goods['shop_price'] = get_price_area($goods_id,0,'shop_price',0,0,$areaid);//取地区价格


    $sql = " SELECT show_price,special_rank FROM ".$GLOBALS['ecs']->table('user_rank')." WHERE rank_id='".$user_rank."'";

    $show_price = $GLOBALS['db']->getRow($sql);
    if($show_price['show_price'] == 1 || $show_price['special_rank'] == 1)
    {
        $userprice = get_price_area($goods_id,0,'user_price',$user_rank,0,$areaid);//取地区会员价格
        if($userprice == -1 ||empty($userprice)||$userprice=='')
        {
            $goods['shop_price'] = ceil($goods['shop_price'] * $discount) ;

        }else
        {
            $goods['shop_price'] = $userprice;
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
            $spec_price   = spec_price($spec,$goods_id,$areaid);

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
                " AND rec_type = 'CART_GENERAL_GOODS' AND zengsong=0 ";
        }elseif($pan == 2)
        {
            $sql = "SELECT *  FROM " .$GLOBALS['ecs']->table('cart').
                " WHERE session_id = '" .SESS_ID. "' AND goods_id = '$goods_id' ".
                " AND parent_id = 0 AND goods_attr = '" .get_goods_attr_info11($goods_id,$spec). "' " .
                " AND extension_code not like '%package_buy%' and dl_dlsp=1   " .
                " AND rec_type = 'CART_GENERAL_GOODS' AND zengsong=0 ";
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
                $spec_price   = spec_price($spec,$goods_id,$areaid);

                $volume_price += $spec_price;
            }
            if($value['goods_price'] > $volume_price&&$pp==0)
            {

                $sql = "UPDATE " . $GLOBALS['ecs']->table('cart') . " SET " .
                    "  goods_price = '$volume_price'".
                    " WHERE rec_id=".$value['rec_id']." AND zengsong = 0 ";
                $GLOBALS['db']->query($sql);
            }
        }
    }

    //返回商品最终购买价格
    return $final_price;
}
function get_final_price_new1($goods_id, $goods_num = '1', $is_spec_price = false, $spec = array(),$areaid = 0, $products_sn=0,$discount=1,$user_rank=0)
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
    $pan  = 0;
    if (!empty($price_list))
    {
        $sql = "SELECT sum(goods_number) FROM " .$GLOBALS['ecs']->table('cart').
            " WHERE session_id = '" .SESS_ID. "' AND goods_id = '$goods_id' ".
            " AND parent_id = 0 " .
            " AND extension_code not like '%package_buy%'  AND zengsong = 0 and is_jianshu=0 " .
            " AND rec_type = 'CART_GENERAL_GOODS'";
        $goods_num1 = $GLOBALS['db']->getOne($sql);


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
                    " AND parent_id = 0 AND goods_attr = '" .get_goods_attr_info11($goods_id,$spec). "' " .
                    " AND extension_code not like '%package_buy%'    AND zengsong = 0 and is_jianshu=0 " .
                    " AND rec_type = 'CART_GENERAL_GOODS'";
                $goods_num1 = $GLOBALS['db']->getOne($sql);


                if ($goods_num1 >= $value['number'])
                {
                    $volume_price_p = $value['price'];
                }
            }
            if($volume_price_p!=0)
                $volume_price = min($volume_price_p,$volume_price);
        }




    }


    if(!empty($_SESSION['discount']))
    {
        $discount = $_SESSION['discount'];
    }
    if(!empty($_SESSION['user_rank']))
    {
        $user_rank = $_SESSION['user_rank'];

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
    if (isset($goods['promote_price'])&&$goods['promote_price'] > 0)
    {
        $promote_price = bargain_price($goods['promote_price'], $goods['promote_start_date'], $goods['promote_end_date']);
    }

    if(!empty($_SESSION['area_rate_id']))
    {
        $areaid = $_SESSION['area_rate_id'];
    }

    $dl_pd = 0;
    if($_SESSION['user_id'])
    {
    	$sql = "SELECT r.dl_pd FROM  ".$GLOBALS['ecs']->table('user_rank')." AS r , ".$GLOBALS['ecs']->table('users')." as u WHERE u.user_rank=r.rank_id and u.user_id=".$_SESSION['user_id'];
    	$dl_pd = $GLOBALS['db']->getOne($sql);
    }
    $dl_goods = 0;
    $sql = " SELECT dl_goods FROM ".$GLOBALS['ecs']->table('goods')." WHERE goods_id=".$goods_id;
    $dl_goods = $GLOBALS['db']->getOne($sql);
    
    if($promote_price > 0)
    {

        if($_SESSION['area_rate_id'] > 0)
        {
        	if($dl_pd==1&&$dl_goods==1)
        	{
        		$promote_price_rate = get_price_area($goods_id,0,'promote_price',0,0,4);//代理登陆代理商品取香港价格
        		$promote_price = $promote_price_rate > 0 ? $promote_price_rate : '';
        	}else 
        	{
        		$promote_price_rate = get_price_area($goods_id,0,'promote_price',0,0,$areaid);//取地区促销价格
        		$promote_price = $promote_price_rate > 0 ? $promote_price_rate : '';
        	}
            
        }
    }
    if($dl_pd==1&&$dl_goods==1)
    {
    	$goods['shop_price'] = get_price_area($goods_id,0,'shop_price',0,0,4);//代理登陆代理商品取香港价格
    }else 
    {
    	$goods['shop_price'] = get_price_area($goods_id,0,'shop_price',0,0,$areaid);//取地区价格
    }
    

    $sql = " SELECT show_price,special_rank,dl_pd,dl_discount FROM ".$GLOBALS['ecs']->table('user_rank')." WHERE rank_id='".$user_rank."'";

    $show_price = $GLOBALS['db']->getRow($sql);
    if((isset($show_price['show_price'])&&$show_price['show_price'] == 1) || (isset($show_price['special_rank'])&&$show_price['special_rank'] == 1))
    {
    	if($dl_pd==1&&$dl_goods==1)
    	{
    		$userprice = get_price_area($goods_id,0,'user_price',$user_rank,0,4);//代理登陆代理商品取香港价格
    	}else 
    	{
    		$userprice = get_price_area($goods_id,0,'user_price',$user_rank,0,$areaid);//取地区会员价格
    	}
        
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
            $goods['shop_price'] = ceil($goods['shop_price'] * $discount) ;
        }else
        {
            $goods['shop_price'] = $userprice;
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
            $spec_price   = spec_price($spec,$goods_id,$areaid);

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
                " AND extension_code not like '%package_buy%' and dl_dlsp=1   AND zengsong=0 and is_jianshu=0 " .
                " AND rec_type = 'CART_GENERAL_GOODS'";
        }elseif($pan == 2)
        {
            $sql = "SELECT *  FROM " .$GLOBALS['ecs']->table('cart').
                " WHERE session_id = '" .SESS_ID. "' AND goods_id = '$goods_id' ".
                " AND parent_id = 0 AND goods_attr = '" .get_goods_attr_info11($goods_id,$spec). "' " .
                " AND extension_code not like '%package_buy%' and dl_dlsp=1   AND zengsong=0 and is_jianshu=0 " .
                " AND rec_type = 'CART_GENERAL_GOODS'";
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
                $spec_price   = spec_price($spec,$goods_id,$areaid);

                $volume_price += $spec_price;
            }
            if($value['goods_price'] > $volume_price&&$pp==0)
            {

                $sql = "UPDATE " . $GLOBALS['ecs']->table('cart') . " SET " .
                    "  goods_price = '$volume_price'".
                    " WHERE rec_id=".$value['rec_id']." AND zengsong=0 and is_jianshu=0 ";
                $GLOBALS['db']->query($sql);
            }
        }
    }

    //返回商品最终购买价格
    return $final_price;
}
/**
 * 将 goods_attr_id 的序列按照 attr_id 重新排序
 *
 * 注意：非规格属性的id会被排除
 *
 * @access      public
 * @param       array       $goods_attr_id_array        一维数组
 * @param       string      $sort                       序号：asc|desc，默认为：asc
 *
 * @return      string
 */
function sort_goods_attr_id_array($goods_attr_id_array, $sort = 'asc')
{
    if (empty($goods_attr_id_array))
    {
        return $goods_attr_id_array;
    }

    //重新排序
    $sql = "SELECT a.attr_type, v.attr_value, v.goods_attr_id
            FROM " .$GLOBALS['ecs']->table('attribute'). " AS a
            LEFT JOIN " .$GLOBALS['ecs']->table('goods_attr'). " AS v
                ON v.attr_id = a.attr_id
                AND a.attr_type = 1
            WHERE v.goods_attr_id " . db_create_in($goods_attr_id_array) . "
            ORDER BY a.attr_id $sort";
    $row = $GLOBALS['db']->GetAll($sql);

    $return_arr = array();
    foreach ($row as $value)
    {
        $return_arr['sort'][]   = $value['goods_attr_id'];

        $return_arr['row'][$value['goods_attr_id']]    = $value;
    }

    return $return_arr;
}

/**
 *
 * 是否存在规格
 *
 * @access      public
 * @param       array       $goods_attr_id_array        一维数组
 *
 * @return      string
 */
function is_spec($goods_attr_id_array, $sort = 'asc')
{
    if (empty($goods_attr_id_array))
    {
        return $goods_attr_id_array;
    }

    //重新排序
    $sql = "SELECT a.attr_type, v.attr_value, v.goods_attr_id
            FROM " .$GLOBALS['ecs']->table('attribute'). " AS a
            LEFT JOIN " .$GLOBALS['ecs']->table('goods_attr'). " AS v
                ON v.attr_id = a.attr_id
                AND a.attr_type = 1
            WHERE v.goods_attr_id " . db_create_in($goods_attr_id_array) . "
            ORDER BY a.attr_id $sort";
    $row = $GLOBALS['db']->GetAll($sql);

    $return_arr = array();
    foreach ($row as $value)
    {
        $return_arr['sort'][]   = $value['goods_attr_id'];

        $return_arr['row'][$value['goods_attr_id']]    = $value;
    }

    if(!empty($return_arr))
    {
        return true;
    }
    else
    {
        return false;
    }
}
/**
 * 获取指定id package 的信息
 *
 * @access  public
 * @param   int         $id         package_id
 *
 * @return array       array(package_id, package_name, goods_id,start_time, end_time, min_price, integral)
 */
function get_package_info($id)
{
    global $ecs, $db,$_CFG;
    $id = is_numeric($id)?intval($id):0;
    $now = gmtime();

    $sql = "SELECT act_id AS id,  act_name AS package_name,act_name_en AS package_name_en,keywords,keywords_en,cat_logo,cat_logo_webp, goods_id,gift , goods_name, start_time, end_time, act_desc,act_desc_en, ext_info,fuwul".
        " FROM " . $GLOBALS['ecs']->table('goods_activity') .
        " WHERE act_id='$id' AND act_type = " . GAT_PACKAGE;

    $package = $db->GetRow($sql);

    /* 将时间转成可阅读格式 */
    if ($package['start_time'] <= $now && $package['end_time'] >= $now)
    {
        $package['is_on_sale'] = "1";
    }
    else
    {
        $package['is_on_sale'] = "0";
    }
    $package['start_time'] = local_date('Y-m-d H:i', $package['start_time']);
    $package['end_time']   = local_date('Y-m-d H:i', $package['end_time']);
    $row = unserialize($package['ext_info']);
    unset($package['ext_info']);
    if ($row)
    {
        foreach ($row as $key=>$val)
        {
            $package[$key] = $val;
        }
    }
if(isset($_SESSION['discount']))
	{}else
		{
			$_SESSION['discount'] = 1;
		}
		if(isset($_SESSION['user_rank']))
		{}else
			{
				$_SESSION['user_rank']=2;
			}
    $sql = "SELECT pg.package_id, pg.goods_id, pg.goods_number, pg.admin_id, ".
        " g.goods_sn, g.goods_name, g.market_price, g.goods_thumb, g.is_real, ".
        " IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS rank_price " .
        " FROM " . $GLOBALS['ecs']->table('package_goods') . " AS pg ".
        "   LEFT JOIN ". $GLOBALS['ecs']->table('goods') . " AS g ".
        "   ON g.goods_id = pg.goods_id ".
        " LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
        "ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' ".
        " WHERE pg.package_id = " . $id. " ".
        " ORDER BY pg.package_id, pg.goods_id";

    $goods_res = $GLOBALS['db']->getAll($sql);

    $market_price        = 0;
    $real_goods_count    = 0;
    $virtual_goods_count = 0;

    foreach($goods_res as $key => $val)
    {
        $goods_res[$key]['goods_thumb']         = get_image_path($val['goods_id'], $val['goods_thumb'], true);
        $goods_res[$key]['market_price_format'] = price_format($val['market_price']);
        $goods_res[$key]['rank_price_format']   = price_format($val['rank_price']);
        $market_price += $val['market_price'] * $val['goods_number'];
        /* 统计实体商品和虚拟商品的个数 */
        if ($val['is_real'])
        {
            $real_goods_count++;
        }
        else
        {
            $virtual_goods_count++;
        }
    }

    if ($real_goods_count > 0)
    {
        $package['is_real']            = 1;
    }
    else
    {
        $package['is_real']            = 0;
    }

    $package['goods_list']            = $goods_res;
    $package['gift'] = unserialize($package['gift']);
    $package['market_package']        = $market_price;
    $package['market_package_format'] = price_format($market_price);
    $package['package_price_format']  = price_format($package['package_price']);

    return $package;
}
/**
 * 获取指定id package 的信息
 *
 * @access  public
 * @param   int         $id         package_id
 *
 * @return array       array(package_id, package_name, goods_id,start_time, end_time, min_price, integral)
 */
function get_package_info_pfd($id)
{
    global $ecs, $db,$_CFG;
    $id = is_numeric($id)?intval($id):0;
    $now = gmtime();

    $sql = "SELECT pid AS id,  title AS package_name, start_time, end_time".
        " FROM " . $GLOBALS['ecs']->table('pdf_activity') .
        " WHERE pid='$id' ";

    $package = $db->GetRow($sql);

    /* 将时间转成可阅读格式 */
    if ($package['start_time'] <= $now && $package['end_time'] >= $now)
    {
        $package['is_on_sale'] = "1";
    }
    else
    {
        $package['is_on_sale'] = "0";
    }
    $package['start_time'] = local_date('Y-m-d H:i', $package['start_time']);
    $package['end_time']   = local_date('Y-m-d H:i', $package['end_time']);


    $sql = "SELECT pg.p_id, pg.goods_id,  pg.admin_id, ".
        " g.goods_sn, g.goods_name, g.market_price, g.goods_thumb, g.is_real, ".
        " IFNULL(mp.user_price, g.shop_price * '$_SESSION[discount]') AS rank_price " .
        " FROM " . $GLOBALS['ecs']->table('pdf_goods') . " AS pg ".
        "   LEFT JOIN ". $GLOBALS['ecs']->table('goods') . " AS g ".
        "   ON g.goods_id = pg.goods_id ".
        " LEFT JOIN " . $GLOBALS['ecs']->table('member_price') . " AS mp ".
        "ON mp.goods_id = g.goods_id AND mp.user_rank = '$_SESSION[user_rank]' ".
        " WHERE pg.p_id = " . $id. " ".
        " ORDER BY pg.p_id, pg.goods_id";

    $goods_res = $GLOBALS['db']->getAll($sql);

    $market_price        = 0;
    $real_goods_count    = 0;
    $virtual_goods_count = 0;

    foreach($goods_res as $key => $val)
    {
        $goods_res[$key]['goods_thumb']         = get_image_path($val['goods_id'], $val['goods_thumb'], true);
        $goods_res[$key]['market_price_format'] = price_format($val['market_price']);
        $goods_res[$key]['rank_price_format']   = price_format($val['rank_price']);
        $market_price += $val['market_price'] * $val['goods_number'];
        /* 统计实体商品和虚拟商品的个数 */
        if ($val['is_real'])
        {
            $real_goods_count++;
        }
        else
        {
            $virtual_goods_count++;
        }
    }

    if ($real_goods_count > 0)
    {
        $package['is_real']            = 1;
    }
    else
    {
        $package['is_real']            = 0;
    }

    $package['goods_list']            = $goods_res;
    $package['market_package']        = $market_price;
    $package['market_package_format'] = price_format($market_price);
    $package['package_price_format']  = price_format($package['package_price']);

    return $package;
}

/**
 * 获得指定礼包的商品
 *
 * @access  public
 * @param   integer $package_id
 * @return  array
 */
function get_package_goods($package_id)
{
	$row = array();
    $sql = "SELECT pg.goods_id, g.goods_name, pg.goods_number, p.goods_attr, p.product_number, p.product_id
            FROM " . $GLOBALS['ecs']->table('package_goods') . " AS pg
                LEFT JOIN " .$GLOBALS['ecs']->table('goods') . " AS g ON pg.goods_id = g.goods_id
                LEFT JOIN " . $GLOBALS['ecs']->table('products') . " AS p ON pg.product_id = p.product_id
            WHERE pg.package_id = '$package_id'";
    if ($package_id == 0)
    {
        $sql .= " AND pg.admin_id = '$_SESSION[admin_id]'";
    }
    $resource = $GLOBALS['db']->query($sql);
	
   

    

    /* 生成结果数组 取存在货品的商品id 组合商品id与货品id */
    $good_product_str = '';
	
    while ($_row =$GLOBALS['db']->fetch_array($resource,MYSQLI_ASSOC) )
    {
		
        if ($_row['product_id'] > 0)
        {
            /* 取存商品id */
            $good_product_str .= ',' . $_row['goods_id'];

            /* 组合商品id与货品id */
            $_row['g_p'] = $_row['goods_id'] . '_' . $_row['product_id'];
        }
        else
        {
            /* 组合商品id与货品id */
            $_row['g_p'] = $_row['goods_id'];
        }

        //生成结果数组
        $row[] = $_row;
    }
	
	if(isset($good_product_str))
    $good_product_str = trim($good_product_str, ',');

    /* 释放空间 */
    unset($resource, $_row, $sql);

    /* 取商品属性 */
    if (isset($good_product_str)&&$good_product_str != '')
    {
        $sql = "SELECT goods_attr_id, attr_value FROM " .$GLOBALS['ecs']->table('goods_attr'). " WHERE goods_id IN ($good_product_str)";
        $result_goods_attr = $GLOBALS['db']->getAll($sql);

        $_goods_attr = array();
        foreach ($result_goods_attr as $value)
        {
            $_goods_attr[$value['goods_attr_id']] = $value['attr_value'];
        }
    }

    /* 过滤货品 */
    $format[0] = '%s[%s]--[%d]';
    $format[1] = '%s--[%d]';
    foreach ($row as $key => $value)
    {

        if ($value['goods_attr'] != '')
        {
            $goods_attr_array = explode('|', $value['goods_attr']);

            $goods_attr = array();
            foreach ($goods_attr_array as $_attr)
            {
                $goods_attr[] = $_goods_attr[$_attr];
            }

            $row[$key]['goods_name'] = sprintf($format[0], $value['goods_name'], implode('，', $goods_attr), $value['goods_number']);
        }
        else
        {
            $row[$key]['goods_name'] = sprintf($format[1], $value['goods_name'], $value['goods_number']);
        }
    }

    return $row;
}
/**
 * 获得指定pdf的商品
 *
 * @access  public
 * @param   integer $pdf_id
 * @return  array
 */
function get_pdf_goods($package_id)
{
    $sql = "SELECT pg.goods_id, g.goods_name,  p.goods_attr, p.product_number, p.product_id
            FROM " . $GLOBALS['ecs']->table('pdf_goods') . " AS pg
                LEFT JOIN " .$GLOBALS['ecs']->table('goods') . " AS g ON pg.goods_id = g.goods_id
                LEFT JOIN " . $GLOBALS['ecs']->table('products') . " AS p ON pg.product_id = p.product_id
                WHERE pg.p_id = '$package_id'";
    if ($package_id == 0)
    {
        $sql .= " AND pg.admin_id = '$_SESSION[admin_id]'";
    }
    $resource = $GLOBALS['db']->query($sql);
    if (!$resource)
    {
        return array();
    }

    $row = array();

    /* 生成结果数组 取存在货品的商品id 组合商品id与货品id */
    $good_product_str = '';
    while ($_row = $GLOBALS['db']->fetch_array($resource))
    {
        if ($_row['product_id'] > 0)
        {
            /* 取存商品id */
            $good_product_str .= ',' . $_row['goods_id'];

            /* 组合商品id与货品id */
            $_row['g_p'] = $_row['goods_id'] . '_' . $_row['product_id'];
        }
        else
        {
            /* 组合商品id与货品id */
            $_row['g_p'] = $_row['goods_id'];
        }

        //生成结果数组
        $row[] = $_row;
    }
    $good_product_str = trim($good_product_str, ',');

    /* 释放空间 */
    unset($resource, $_row, $sql);

    /* 取商品属性 */
    if ($good_product_str != '')
    {
        $sql = "SELECT goods_attr_id, attr_value FROM " .$GLOBALS['ecs']->table('goods_attr'). " WHERE goods_id IN ($good_product_str)";
        $result_goods_attr = $GLOBALS['db']->getAll($sql);

        $_goods_attr = array();
        foreach ($result_goods_attr as $value)
        {
            $_goods_attr[$value['goods_attr_id']] = $value['attr_value'];
        }
    }

    /* 过滤货品 */
    $format[0] = '%s[%s]';
    $format[1] = '%s';
    foreach ($row as $key => $value)
    {

        if ($value['goods_attr'] != '')
        {
            $goods_attr_array = explode('|', $value['goods_attr']);

            $goods_attr = array();
            foreach ($goods_attr_array as $_attr)
            {
                $goods_attr[] = $_goods_attr[$_attr];
            }

            $row[$key]['goods_name'] = sprintf($format[0], $value['goods_name'], implode('，', $goods_attr), '');
        }
        else
        {
            $row[$key]['goods_name'] = sprintf($format[1], $value['goods_name'], '');
        }
    }

    return $row;
}
/**
 * 取商品的货品列表
 *
 * @param       mixed       $goods_id       单个商品id；多个商品id数组；以逗号分隔商品id字符串
 * @param       string      $conditions     sql条件
 *
 * @return  array
 */
function get_good_products($goods_id, $conditions = '')
{
    if (empty($goods_id))
    {
        return array();
    }

    switch (gettype($goods_id))
    {
        case 'integer':

            $_goods_id = "goods_id = '" . intval($goods_id) . "'";

            break;

        case 'string':
        case 'array':

            $_goods_id = db_create_in($goods_id, 'goods_id');

            break;
    }

    /* 取货品 */
    $sql = "SELECT * FROM " .$GLOBALS['ecs']->table('products'). " WHERE $_goods_id $conditions";
    $result_products = $GLOBALS['db']->getAll($sql);

    /* 取商品属性 */
    $sql = "SELECT goods_attr_id, attr_value FROM " .$GLOBALS['ecs']->table('goods_attr'). " WHERE $_goods_id";
    $result_goods_attr = $GLOBALS['db']->getAll($sql);

    $_goods_attr = array();
    foreach ($result_goods_attr as $value)
    {
        $_goods_attr[$value['goods_attr_id']] = $value['attr_value'];
    }

    /* 过滤货品 */
    foreach ($result_products as $key => $value)
    {
        $goods_attr_array = explode('|', $value['goods_attr']);
        if (is_array($goods_attr_array))
        {
            $goods_attr = array();
            foreach ($goods_attr_array as $_attr)
            {
                $goods_attr[] = $_goods_attr[$_attr];
            }

            $goods_attr_str = implode('，', $goods_attr);
        }

        $result_products[$key]['goods_attr_str'] = $goods_attr_str;
    }

    return $result_products;
}

/**
 * 取商品的下拉框Select列表
 *
 * @param       int      $goods_id    商品id
 *
 * @return  array
 */
function get_good_products_select($goods_id)
{
    $return_array = array();
    $products = get_good_products($goods_id);

    if (empty($products))
    {
        return $return_array;
    }

    foreach ($products as $value)
    {
        $return_array[$value['product_id']] = $value['goods_attr_str'];
    }

    return $return_array;
}

/**
 * 取商品的规格列表
 *
 * @param       int      $goods_id    商品id
 * @param       string   $conditions  sql条件
 *
 * @return  array
 */
function get_specifications_list($goods_id, $conditions = '')
{
    /* 取商品属性 */
    $sql = "SELECT ga.goods_attr_id, ga.attr_id, ga.attr_value, a.attr_name
            FROM " .$GLOBALS['ecs']->table('goods_attr'). " AS ga, " .$GLOBALS['ecs']->table('attribute'). " AS a
            WHERE ga.attr_id = a.attr_id
            AND ga.goods_id = '$goods_id'
            $conditions";
    $result = $GLOBALS['db']->getAll($sql);

    $return_array = array();
    foreach ($result as $value)
    {
        $return_array[$value['goods_attr_id']] = $value;
    }

    return $return_array;
}

/**
 * 调用array_combine函数
 *
 * @param   array  $keys
 * @param   array  $values
 *
 * @return  $combined
 */
if (!function_exists('array_combine')) {
    function array_combine($keys, $values)
    {
        if (!is_array($keys)) {
            user_error('array_combine() expects parameter 1 to be array, ' .
                gettype($keys) . ' given', E_USER_WARNING);
            return;
        }

        if (!is_array($values)) {
            user_error('array_combine() expects parameter 2 to be array, ' .
                gettype($values) . ' given', E_USER_WARNING);
            return;
        }

        $key_count = count($keys);
        $value_count = count($values);
        if ($key_count !== $value_count) {
            user_error('array_combine() Both parameters should have equal number of elements', E_USER_WARNING);
            return false;
        }

        if ($key_count === 0 || $value_count === 0) {
            user_error('array_combine() Both parameters should have number of elements at least 0', E_USER_WARNING);
            return false;
        }

        $keys    = array_values($keys);
        $values  = array_values($values);

        $combined = array();
        for ($i = 0; $i < $key_count; $i++) {
            $combined[$keys[$i]] = $values[$i];
        }

        return $combined;
    }
}
function get_goods_attr_info11($goods_id,$arr, $type = 'pice')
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
            $sql = 'SELECT price AS attr_price FROM ' . $GLOBALS['ecs']->table('price_area') ." WHERE hd_id=".$row['goods_attr_id'] ." AND price_type='attr_price' "." AND goods_id='".$goods_id."'" ." AND areaid_rate='".$_SESSION['area_rate_id']."'";;
            $row['attr_price'] = $GLOBALS['db']->getOne($sql);

            $attr_price = ceil(floatval($row['attr_price']), 2);
            $attr .= sprintf($fmt, $row['attr_name'], $row['attr_value'], $attr_price);
        }

        $attr = str_replace('[0]', '', $attr);
    }

    return $attr;
}

/*根据货品属性ID组合查出对应的属性值组合*/
function get_product_value($goods_attr){
    $sql = "select goods_id from ".$GLOBALS['ecs']->table("products")." where goods_attr = '".$goods_attr."'";
    $goods_id = $GLOBALS['db']->getOne($sql);
    $sql = "SELECT g.goods_attr_id, g.attr_value, a.attr_name,g.attr_value_en, a.attr_name_en  FROM " . $GLOBALS['ecs']->table('goods_attr') . " as g, ".
        $GLOBALS['ecs']->table('attribute')." as a WHERE g.attr_id = a.attr_id and  g.goods_id = '$goods_id'";
    $results = $GLOBALS['db']->getAll($sql);
    $attr_list = explode('|',$goods_attr);
    $attr_text='';
    foreach($attr_list as $value){
        foreach($results as $v){
            if($value == $v['goods_attr_id']){
				if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']!='zh-en')
				{
					$attr_text .=$v['attr_name'].":".$v['attr_value']." ";
				}else
				{
					$attr_text .=$v['attr_name_en'].":".$v['attr_value_en']." ";
				}
                
            }
        }
    }
    return $attr_text;
}

/*发短信*/
function sms_send($user_id,$sms){
    $sql = "select content from ".$GLOBALS['ecs']->table('reg_extend_info')." where user_id = ".$user_id." and reg_field_id = 8";
    $code_tel = $GLOBALS['db']->getOne($sql);
    if(empty($code_tel)){
        $code_tel = '852';
    }
    $user = user_info($user_id);
    $i = '';
    if(!empty($user['mobile_phone'])){
        $tel = $user['mobile_phone'];
        $i = sms_send_to($code_tel,$tel,$sms);
    }elseif(!empty($user['home_phone'])){
        $tel = $user['home_phone'];
        $i = sms_send_to($code_tel,$tel,$sms);
    }

    if(!empty($i)){
        $sql = "update ".$GLOBALS['ecs']->table('reg_extend_info')." set content = '".$i."' where user_id = ".$user_id." and reg_field_id = 8";
        $GLOBALS['db']->query($sql);
    }
}
function sms_send_to($code,$tel,$sms){
    $list = array('852','853','86');
    $k='';
    $i=0;
    do{
        if(!empty($k)){
            $co = array();
            foreach($list as $v){
                if($v != $code){
                    $co[]=$v;
                }
            }
            foreach($co as $value){
                $s = Post($value.$tel,$sms);
                if($s != -1){
                    $i=1;
                    $k=$value;
                    break;
                }
            }

        }else{
            $i = Post($code.$tel,$sms);
            $k = $code;
        }
    }while($i == -1);

    return $k;
}
function Post($destinatingAddress,$sms,$url='http://openapi.mdtechcorp.com:20000/openapi/'){

    $post_data ="username=96507440&password=icm123456&originatingAddress=&destinatingAddress=".$destinatingAddress."&returnMode=1&type=1&sms=".urlencode(getUTF8($sms));
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_HEADER, false);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_NOBODY, true);
    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_POSTFIELDS, $post_data);
    $return_str = curl_exec($curl);
    curl_close($curl);
    return $return_str;
}
function xml_to_array($xml){
    $reg = "/<(\w+)[^>]*>([\\x00-\\xFF]*)<\\/\\1>/";
    if(preg_match_all($reg, $xml, $matches)){
        $count = count($matches[0]);
        for($i = 0; $i < $count; $i++){
            $subxml= $matches[2][$i];
            $key = $matches[1][$i];
            if(preg_match( $reg, $subxml )){
                $arr[$key] = xml_to_array( $subxml );
            }else{
                $arr[$key] = $subxml;
            }
        }
    }
    return $arr;
}

function fillZero($str){
    if(strlen($str) < 1){
        return "0000";
    }else if(strlen($str) < 2){
        return "000".$str;
    }else if(strlen($str) < 3){
        return "00".$str;
    }else if(strlen($str) < 4){
        return "0".$str;
    }else{
        return $str;
    }
}

function uniord($ch) {

    $n = ord($ch[0]);

    if ($n < 128) {
        return $n; // no conversion required
    }

    if ($n < 192 || $n > 253) {
        return false; // bad first byte || out of range
    }

    $arr = array(1 => 192, // byte position => range from
        2 => 224,
        3 => 240,
        4 => 248,
        5 => 252,
    );

    foreach ($arr as $key => $val) {
        if ($n >= $val) { // add byte to the 'char' array
            $char[] = ord($ch[$key]) - 128;
            $range  = $val;
        } else {
            break; // save some e-trees
        }
    }

    $retval = ($n - $range) * pow(64, sizeof($char));

    foreach ($char as $key => $val) {
        $pow = sizeof($char) - ($key + 1); // invert key
        $retval += $val * pow(64, $pow);   // dark magic
    }

    return $retval;
}

function getUTF8($str){
    $output = "";
    $encStr = $str;
    for($i=0; $i<strlen($str); $i=$i+1){
        $tmpCh = uniord($encStr);
        if($tmpCh){
            if($tmpCh > 254){
                $encStr = substr($encStr, 3, strlen($encStr)-3);
                $i = $i + 2;
            }else{
                $encStr = substr($encStr, 1, strlen($encStr)-1);
            }
            $tmpCh = strtoupper(dechex($tmpCh));
            $tmpCh = fillZero($tmpCh);
            $output = $output."&#x".$tmpCh.";";
        }else{ //Unknown charaters
            $output = $output.substr($encStr, 0, 1);
            $encStr = substr($str, 1, strlen($encStr)-1);
        }
    }
    return $output;
}

function random1($length = 6 , $numeric = 0) {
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
function write_affiliate_log($oid, $uid, $username, $money, $point, $separate_by,$source_c)
{
    $time = gmtime();
    $sql = "INSERT INTO " . $GLOBALS['ecs']->table('affiliate_log') . "( order_id, user_id, user_name, time, money, point, separate_type,source_c)".
        " VALUES ( '$oid', '$uid', '$username', '$time', '$money', '$point', $separate_by,'$source_c')";
    if ($oid)
    {
        $GLOBALS['db']->query($sql);
    }
}

/**
 * 默認货币轉換
 * @param float $price 价格
 * @param int $area_exchange_rate_id 地区
 * @param int $type 0 默認轉地區 1 地區轉默認
 * @return string
 */
function price_huo($price, $area_exchange_rate_id,$type=0)
{
    $sql="select symbol_left from ".$GLOBALS['ecs']->table("currencies")." where default_currency = 1 and area_exchange_rate_id = ".$area_exchange_rate_id;

    $symbol= $GLOBALS['db']->getOne($sql);

    $sql="select rate from ".$GLOBALS['ecs']->table("currencies")." where symbol_left = '".$symbol."' and area_exchange_rate_id = 0";

    $rate= $GLOBALS['db']->getOne($sql);

    if($type){
        $res = number_format($price/$rate,2,".","");
    }else{
        $res = number_format($price*$rate,2,".","");
    }

    return $res;
}


//IP地址转换
function EncodeIp($strDotquadIp) { // 把点格式的ip地址转换成整数表示的ip地址
    $arrIpSep = explode('.', $strDotquadIp);
    if (count($arrIpSep) != 4) return 0;
    $intIp = 0;
    foreach ($arrIpSep as $k => $v) $intIp += (int)$v * pow(256, 3 - $k);
    return $intIp;
}

//获取IP地址，地区
function getIP(){
    $ip = '';
    $result = '';
    if (isset($_SERVER["HTTP_X_FORWARDED_FOR"])) $ip = $_SERVER["HTTP_X_FORWARDED_FOR"];
    else if (isset($_SERVER["HTTP_CLIENT_IP"])) $ip = $_SERVER["HTTP_CLIENT_IP"];
    else if (isset($_SERVER["REMOTE_ADDR"])) $ip = $_SERVER["REMOTE_ADDR"];
    else if (getenv("HTTP_X_FORWARDED_FOR")) $ip = getenv("HTTP_X_FORWARDED_FOR");
    else if (getenv("HTTP_CLIENT_IP")) $ip = getenv("HTTP_CLIENT_IP");
    else if (getenv("REMOTE_ADDR")) $ip = getenv("REMOTE_ADDR");


    if($ip !=''){
       // $response = file_get_contents('http://ip.taobao.com/service/getIpInfo.php?ip='.$ip);
        //$result   = json_decode($response,TRUE);
    }

    return $result;
}



//线上专卖整理
function online_goods($goods_id){
    $sql = "select * from ".$GLOBALS['ecs']->table('area_exchange_rate')." where enabled=1";
    $rate_list = $GLOBALS['db']->getAll($sql);
    
    $sql = "select value from ".$GLOBALS['ecs']->table('shop_config').' where id=6164 ';
    $ck_areaid = $GLOBALS['db']->getOne($sql);//各地仓库排除线下专卖使用,是否过滤总仓库的库存
    if($ck_areaid)
    {
		$ck_areaid = '0,'.$ck_areaid;
    }else 
    {
    	$ck_areaid = '0';
    }            
    $goods_rate = array();
    $dow_goods = array();
    foreach($rate_list as $v){
        $sql = "select sum(p.product_number) as product_number,sum(p.warn_number) as warn_number,sum(p.kc_number) as kc_number from ".$GLOBALS['ecs']->table('products')
          ." as p,".$GLOBALS['ecs']->table('area')." as a,".$GLOBALS['ecs']->table('area_exchange_rate')." as ae ".
            " where a.areaid not in($ck_areaid) and   a.AreaExchangeRateId=ae.area_exchange_rate_id and p.areaid=a.areaid and ae.area_exchange_rate_id=".$v['area_exchange_rate_id']." and p.goods_id=$goods_id";
        $res_num = $GLOBALS['db']->getRow($sql);

        //未发货订单商品数量
        $sql = "select sum(og.goods_number) as goods_number from ".$GLOBALS['ecs']->table('order_info')." as oi,"
        		.$GLOBALS['ecs']->table('area')." as a,".$GLOBALS['ecs']->table('area_exchange_rate')." as ae, ".$GLOBALS['ecs']->table('order_goods').
            " as og where oi.order_id=og.order_id and a.AreaExchangeRateId=ae.area_exchange_rate_id and oi.areaid=a.areaid  and oi.order_status=1 and oi.shipping_status=0 and og.goods_id=".$goods_id." and ae.area_exchange_rate_id=".$v['area_exchange_rate_id'];
        $order_number = $GLOBALS['db']->getOne($sql);

        //$res_num['warn_number']   $res_num['kc_number']  $res_num['product_number']   $order_number

        $num = $res_num['product_number'] - $order_number;

        if( $num>0){
            //线下
            $dow_goods[] = $v['area_exchange_rate_id'];
        }else{
            //线上
            $goods_rate[]=$v['area_exchange_rate_id'];
        }
    }

    $sql = "select cat_id,online_sale from ".$GLOBALS['ecs']->table('goods')." where goods_id = $goods_id";
    $cat_id = $GLOBALS['db']->getRow($sql);
    $parent_list = cat_up($cat_id['cat_id']);
    $parent_value = implode(',',$parent_list);

    $onlie = explode(',',$cat_id['online_sale']);

    if(empty($goods_rate)){
        //线下
        if(!empty($cat_id['online_sale'])) {
            $sql = "UPDATE " . $GLOBALS['ecs']->table('goods') . " set online_sale='' where goods_id = $goods_id";
            $GLOBALS['db']->query($sql);
            //更新分类表线上专买字段
            if (in_array(1, $dow_goods)) {
                //澳门
                $sql = "update " . $GLOBALS['ecs']->table('category') . " set am_online_sale_num=am_online_sale_num-1 where cat_id in (" . $parent_value . ")";
                $GLOBALS['db']->query($sql);
            }
            if (in_array(4, $dow_goods)) {
                $sql = "update " . $GLOBALS['ecs']->table('category') . " set hk_xianxia_sale_num=hk_xianxia_sale_num-1 where cat_id in (" . $parent_value . ")";
                $GLOBALS['db']->query($sql);
            }
        }
    }
    else{
        //线上
        $gr = implode(',',$goods_rate);
        $sql = "UPDATE ".$GLOBALS['ecs']->table('goods')." set online_sale='".$gr."' where goods_id = $goods_id";
        $GLOBALS['db']->query($sql);

        if (in_array(1, $goods_rate) && !in_array(1,$onlie)) {
            //澳门
            $sql = "update " . $GLOBALS['ecs']->table('category') . " set am_online_sale_num=am_online_sale_num+1 where cat_id in (" . $parent_value . ")";
            $GLOBALS['db']->query($sql);
        }
        if (in_array(4, $goods_rate) && !in_array(4,$onlie)) {
            $sql = "update " . $GLOBALS['ecs']->table('category') . " set hk_xianxia_sale_num=hk_xianxia_sale_num+1 where cat_id in (" . $parent_value . ")";
            $GLOBALS['db']->query($sql);
        }

        if (in_array(1, $dow_goods) && in_array(1,$onlie)) {
            //澳门
            $sql = "update " . $GLOBALS['ecs']->table('category') . " set am_online_sale_num=am_online_sale_num-1 where cat_id in (" . $parent_value . ")";
            $GLOBALS['db']->query($sql);
        }
        if (in_array(4, $dow_goods) && in_array(4,$onlie)) {
            $sql = "update " . $GLOBALS['ecs']->table('category') . " set hk_xianxia_sale_num=hk_xianxia_sale_num-1 where cat_id in (" . $parent_value . ")";
            $GLOBALS['db']->query($sql);
        }
    }

    $sql = "select * from ".$GLOBALS['ecs']->table('products')." where goods_id = ".$goods_id." group by product_sn_code";
    $pro_list = $GLOBALS['db']->getAll($sql);

    foreach($pro_list as $p){
        $sql = "select sum(product_number) as product_number from ".$GLOBALS['ecs']->table('products')." where product_sn_code = '".$p['product_sn_code']."'";
        $p_num = $GLOBALS['db']->getOne($sql);
        if($p_num>0 && $p['one_sale']==1){
            $sql = "UPDATE ".$GLOBALS['ecs']->table('products')." set goods_attr_status=1 where product_sn_code = '".$p['product_sn_code']."'";
           // $GLOBALS['db']->query($sql);
        }elseif($p_num<=0 && $p['one_sale']==1){
            $sql = "UPDATE ".$GLOBALS['ecs']->table('products')." set goods_attr_status=0 where product_sn_code = '".$p['product_sn_code']."'";
           // $GLOBALS['db']->query($sql);
        }
    }

}

//查找当前分类的所有上级分类  最多四层
function cat_up($cat_id){
    $arr = array($cat_id);
    $cat = $cat_id;
    for($i=0;$i<4;$i++){
        $sql = "select parent_id from ".$GLOBALS['ecs']->table('category')." where cat_id=$cat";
        $parent = $GLOBALS['db']->getOne($sql);
        if(!empty($parent)){
            $arr[]=$parent;
            $cat = $parent;
        }else{
            break;
        }
    }
    return $arr;
}
function set_sale($code){
    $sql = "select * from ".$GLOBALS['ecs']->table('products')." where product_sn_code='".$code."'";
    $res = $GLOBALS['db']->getAll($sql);

    $all_num=0;
    $state = 0;
    $proudt_id = array();
    foreach($res as $v){
        $all_num = $all_num + $v['product_number'];
        $state = $state + $v['one_sale'];
        $proudt_id[] = $v['product_id'];
    }
    $txt = implode(',',$proudt_id);

    $sql = "select sum(og.goods_number) as goods_number from ".$GLOBALS['ecs']->table('order_info')." as oi," .$GLOBALS['ecs']->table('order_goods').
        " as og where oi.order_id=og.order_id  and oi.order_status=1 and oi.shipping_status=0 and og.product_id in ($txt)";
    $order_number = $GLOBALS['db']->getOne($sql);

    $all_num = $all_num - $order_number;

    if($all_num <= 0 && $state > 0){
        $sql = "UPDATE ".$GLOBALS['ecs']->table('products')." set product_status=0 where product_sn_code = '".$code."'";
        $GLOBALS['db']->query($sql);
    }else{
		$sql = "UPDATE ".$GLOBALS['ecs']->table('products')." set product_status=1 where product_sn_code = '".$code."'";
        $GLOBALS['db']->query($sql);
	}
}

function set_one_sale(){
    $time = time();
    $sql = "select goods_id from ".$GLOBALS['ecs']->table('goods')." where is_on_sale=1 and on_sale_time+jian_ge*86400<$time and on_sale_time>0";
    $res = $GLOBALS['db']->getAll($sql);//查詢超過間隔時間的商品
   
    if(!empty($res)) {
        $glist = array();
        foreach ($res as $v) {
        	//查是否有銷售記錄
        	$sql = " select count(*) FROM ".$GLOBALS['ecs']->table('order_goods')." WHERE goods_id=".$v['goods_id'];
        	$cun = $GLOBALS['db']->getOne($sql);
        	
        	//查是否有銷售記錄
        	//沒有就加入數組準備放到一次性銷售
        	if(!$cun)
        	{
            	$glist[] = $v['goods_id'];
        	}
            //沒有就加入數組準備放到一次性銷售
        }
        $gvalue = implode(',', $glist);
		var_dump($gvalue);
        $sql = "UPDATE " . $GLOBALS['ecs']->table('products') . " set one_sale=1 where goods_id in ($gvalue)";
        $GLOBALS['db']->query($sql);
    }
}

function curl_face_api($data ='')
{
	//$url="https://graph.facebook.com/v16.0/154907382592705/events?access_token=EAANOLw2He4IBAMrkDqH1qLbGQqOiEjJNlskiq4RiZAOO7qWSUPD8PoTHSBvQztZCZCFgY7y3gHbJS7YZALirlkZCZAAaKTXXdgl4LmZByWfnaYXztTeRQGMbBVSaEuHubwVQ6WZAbmfBLnSEpwYtAvZBalrU17lwNBtEOr9Ey1P02F5jN2co9tQFa";
	//$url="https://graph.facebook.com/v16.0/154907382592705/events?access_token=EAAD7vs4PIk8BOzUJIfbNZAxc871LMzzfSTumwf9nlIpeIouaQAobKAVZC0N6MAlZAbd9opYu2T2tfoWE9ZA8dlfkClBFmAxQYhEKLfRG9KNl3E2CL2ohjQwQyjLsOuD67SxbwNxiieO8R7ZCG51artmLHzWCd5aSzoh6maaw1OOjuPrbda4ZCgo8611ITLqsXCgvmr7aZBSsQ8GBD9ZBxQZDZD";
	
//$url="https://graph.facebook.com/v16.0/660487231411704/events?access_token=EAAD7vs4PIk8BO6ZB0NLg9ZCoZCq2os9jHZBDSgk6R4lKMRb8IjrBZAE2RhIwjPHVwzXO5ZBPiJQggAmdGPP0W9UiZCH3rjCawiGnRyAw4ddxZBkIRZBGFj10f1A42fPp0Oj8zpY181r11LyfICIgik7nefncDTtLNkPMS0mmZBYSCmRNZBG4YRjlzqfxZA6ZC";
//EAANOLw2He4IBO76LgpX6PGhs2hCRILWygb0GagZCZCI6yxwPaUCnKZARVesZCTJSN6vOhi04HZCcAJmanLOHOZBCd1KM7z1DxZAVWnW0Xe3CBjZAlHjGQQakeGI75YAQSYhBsq5hiZAYw41a0qus07IQaulAUQPXPCa1VlaG7ik5vx9KRC4rze0O81JC6zyXZAe8xY0AZDZD
$url="https://graph.facebook.com/v22.0/660487231411704/events?access_token=EAANOLw2He4IBOw2GTgDnRUFZC3dglXnSj3sDBo61nQyqRMu5V4SK6B6dJcNtMrqNiBBw5M3QPqJLaFccraceki37uZAZCCZBcuU7bfGXxOWqhrjz4YRqKPBYhXtYEPDaVZAjKpUJr7MJSTMYfwCMZC0sEJi3Tn56kjnwv4xPFZBbir6d57t2ZCSNW19oJVMcYX8LkQZDZD";



	$curl = curl_init($url);
	curl_setopt($curl, CURLOPT_URL, $url);
	curl_setopt($curl, CURLOPT_POST, true);
	curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

	$headers = array(
		"Content-Type: application/json",
	);
	curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
$times = time();
	/*$data = '{
	  "data": [
		{
		  "action_source": "website",
		  "event_id": 123451,
		  "event_name": "PageView",
		  "event_time": '.$times.',
		  "user_data": {
			"client_user_agent": "Mozilla/5.0 (iPhone; CPU iPhone OS 13_3_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.5 Mobile/15E148 Safari/604.1",
			"em": "f660ab912ec121d1b1e928a0bb4bc61b15f5ad44d5efdc4e1c92a25e99b8e44a"
		  }
		}
	  ],
	  "test_event_code": "TEST43771"
	}';*/

	curl_setopt($curl, CURLOPT_POSTFIELDS, $data);


	$resp = curl_exec($curl);
	curl_close($curl);
	//var_dump($resp);die;
}


/**
 * 根据活动信息计算折扣
 */
function calculate_discount_for_activity($activity, $original_price, $min_price) {
    $result = [
        'percent' => 0,
        'text' => '',
        'badge' => ''
    ];
    
    if ($original_price <= 0 || $min_price <= 0) {
        return $result;
    }
    
    // 计算折扣百分比
    $discount_percent = round((($original_price - $min_price) / $original_price) * 100);
    $result['percent'] = $discount_percent;
    
    // 根据活动类型设置显示文本
    $act_type = $activity['act_type'] ?? 0;
    $buy_info = $activity['buy'] ?? '';
    
    switch ($act_type) {
		case 0: // 买赠
            $result['text'] = '';//
            $result['badge'] = 'GIFT';
            break;
        case 1: // 现金优惠
            $result['text'] = '';//
			$result['badge'] = 'SAVE';
            break;
            
        case 2: // 折扣
            $discount_rate = 0;
                $result['text'] = '';//
				$result['badge'] = 'SAVE';
            
            break;
            
        case 3: // 满减
            $result['text'] = '';//满减优惠
            $result['badge'] = 'GIFT';
            break;
            
        case 4: // 买几件折扣多少
    if ($buy_info) {
        $buy_data = unserialize($buy_info);
        if (is_array($buy_data) && !empty($buy_data)) {
            // 找到最优惠的折扣
            $best_discount = 100;
            foreach ($buy_data as $discount_rate) {
                if (is_numeric($discount_rate) && $discount_rate < $best_discount && $discount_rate > 0) {
                    $best_discount = floatval($discount_rate);
                }
            }
            
            // 如果有找到有效折扣
            if ($best_discount < 100 && $best_discount > 0) {
                // 格式化：7.5 -> 75折, 8.8 -> 88折
				if(isset($_SESSION['lang_s'])&&$_SESSION['lang_s']!='zh-tw')
				{
					$result['badge'] = intval($best_discount * 1) . '% OFF';
				}else
				{
					$result['badge'] = intval($best_discount * 1) . '折';
				}
                
            } else {
                $result['badge'] = 'SAVE';
            }
        } else {
            $result['badge'] = 'SAVE';
        }
    } else {
        $result['badge'] = 'SAVE';
    }
    $result['text'] = '';
    break;
    case 5: // 满减
            $result['text'] = '';//满减优惠
            $result['badge'] = 'SAVE';
            break;        
        default:
            if ($discount_percent > 0) {
                $result['text'] = '';//买赠活动
				$result['badge'] = 'SAVE';
            } else {
                $result['text'] = '';//买赠活动
				$result['badge'] = 'SAVE';
            }
            break;
    }
    
    // 如果是即将结束的活动
    $end_time = $activity['end_time'] ?? 0;
    $time_left = $end_time - time();
    if ($time_left > 0 && $time_left < 86400) { // 24小时内结束
        $result['badge'] = '限时';
    }
    
    return $result;
}
?>