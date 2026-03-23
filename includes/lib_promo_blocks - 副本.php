<?php
function get_favourable_blocks($lang_s = 'zh-tw') {
    global $db, $ecs;

    $now = gmtime();
    $favourable_blocks = [];

    // 抓取優惠活動（限定 act_range=3 = 指定商品）
    $sql = "SELECT act_id,slug, act_name, act_name_en, act_range_ext
            FROM " . $ecs->table('favourable_activity') . "
            WHERE is_show = 1
              AND start_time <= $now
              AND end_time >= $now
              AND act_range = 3
              AND act_range_ext != ''
              AND areaid like '%".$_SESSION['area_rate_id']."%' ";
    $rows = $db->getAll($sql);

    foreach ($rows as $act) {
        $goods_ids = array_filter(array_map('intval', explode(',', $act['act_range_ext'])));
        if (empty($goods_ids)) {
            continue;
        }

        // 多语言处理：活动名称
        if (!empty($act['act_name_en']) && $lang_s != 'zh-tw') {
            $act['act_name'] = $act['act_name_en'];
        }

        $ids_str = implode(',', $goods_ids);

        // 查詢商品資料
        $sql_goods = "SELECT goods_id, goods_name,shop_price, goods_name_en, goods_thumb
                      FROM " . $ecs->table('goods') . "
                      WHERE goods_id IN ($ids_str)
                        AND is_on_sale = 1
                        AND is_delete = 0";
        $goods_list = $db->getAll($sql_goods);

        // 處理商品名稱和圖片
        foreach ($goods_list as &$g) {
            // 多语言处理：商品名称
            if (!empty($g['goods_name_en']) && $lang_s != 'zh-tw') {
                $g['goods_name'] = $g['goods_name_en'];
            }
			
			$g['shop_price'] = price_format(get_goods_price_small($g['goods_id']));
            //'goods.php?id=' . $g['goods_id'];
            $g['url'] =  build_uri('goods', array('gid' => $g['goods_id']), $g['goods_name']);  
            if (empty($g['goods_thumb'])) {
                $g['goods_thumb'] = 'images/no_picture.gif';
            }
        }
		shuffle($goods_list);
        $goods_list = array_slice($goods_list, 0, 4); 
        // 如少於 4 件，補足空白佔位
        $count = count($goods_list);
        if ($count < 4) {
            for ($i = 0; $i < 4 - $count; $i++) {
                $goods_list[] = [
                    'goods_id' => 0,
                    'goods_name' => '',
                    'goods_thumb' => '',
                    'url' => '#',
                    'empty' => true
                ];
            }
        }

        $favourable_blocks[] = [
            'act_id' => $act['act_id'],
            'title'  => $act['act_name'],
			'url'  => $act['slug'],
            'goods'  => $goods_list
        ];
    }

    return $favourable_blocks;
}
?>
