<?php
define('IN_ECS', true);
require(dirname(__FILE__) . '/includes/init.php');

// 🔧 直接貼上 function：取得商品的規格屬性（attr_type = 1）
function get_goods_specification($goods_id, $lang_s = 'zh-tw') {
    $sql = "SELECT a.attr_id, a.attr_name, a.attr_name_en, g.goods_attr_id, g.attr_value, g.attr_value_en
            FROM " . $GLOBALS['ecs']->table('goods_attr') . " AS g
            LEFT JOIN " . $GLOBALS['ecs']->table('attribute') . " AS a ON a.attr_id = g.attr_id
            WHERE g.goods_id = '$goods_id' AND a.attr_type = 1
            ORDER BY a.sort_order, g.goods_attr_id";

    $res = $GLOBALS['db']->getAll($sql);
    $specification = [];

    foreach ($res as $row) {
        $attr_id = $row['attr_id'];
        $name = ($lang_s == 'zh-en') ? $row['attr_name_en'] : $row['attr_name'];
        $label = ($lang_s == 'zh-en' && $row['attr_value_en'] != '') ? $row['attr_value_en'] : $row['attr_value'];

        if (!isset($specification[$attr_id])) {
            $specification[$attr_id] = [
                'name' => $name,
                'values' => []
            ];
        }

        $specification[$attr_id]['values'][] = [
            'id' => $row['goods_attr_id'],
            'label' => $label
        ];
    }

    return $specification;
}


function get_goods_properties_dl($goods_id,$oneattr=array(),$sattr_id='',$lang_s='zh-tw')
{
//var_dump($sattr_id);die;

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

	return $arr['spe'];
}

// ✅ 測試商品 ID（請用實際有屬性的 ID）
$goods_id = 403;
$lang_s = 'zh-tw'; // or 'zh-en'

$specs = get_goods_properties_dl($goods_id,'','', $lang_s);//这方法是跟icmarts已经确定可用属性

// ✅ 輸出格式化結果
echo '<pre>';
print_r($specs);
echo '</pre>';
