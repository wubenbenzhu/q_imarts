<?php
/**
 * 取得最新補貨商品（排除近30天上架，依 last_stock_time 排序）
 * 每日快取一次，並分組供手機版顯示
 */
function get_restock_goods() {
  global $db, $ecs, $smarty;
  
  $area_rate_id = isset($_SESSION['area_rate_id']) ? intval($_SESSION['area_rate_id']) : 0;
  $lang_s = isset($_SESSION['lang_s']) ? $_SESSION['lang_s'] : 'zh-tw';
  
  // 1. 缓存配置：包含地区和语言维度
  $current_timestamp = time();
  $half_hour_period = floor($current_timestamp / 1800);
  $cache_key = 'restock_goods_ar' . $area_rate_id . '_lg' . $lang_s . '_hp' . $half_hour_period;
  $cache_dir = ROOT_PATH . 'temp/static_caches/';
  $cache_file = $cache_dir . $cache_key . '.json';

  // 尝试从持久化缓存读取
  if (file_exists($cache_file)) {
    $data = file_get_contents($cache_file);
    if ($data) {
      $cached_result = json_decode($data, true);
      if (is_array($cached_result)) {
        $smarty->assign('restock_goods', $cached_result);
        $smarty->assign('restock_goods_mobile_groups', array_chunk($cached_result, 4));
        return;
      }
    }
  }

  // 2. 批量查询原始商品数据
  $sql = "SELECT goods_id, goods_name, goods_name_en, goods_brief, goods_brief_en, goods_thumb, goods_thumb_webp,
          goods_img, goods_img_webp, last_stock_time, promote_price, shop_price, promote_start_date, keywords, keywords_en, goods_img_alt, goods_img_alt_en,
          promote_end_date, volume_start_date, volume_end_date
          FROM " . $ecs->table('goods') . "
          WHERE is_on_sale = 1
            AND is_delete = 0
            AND last_stock_time IS NOT NULL
          ORDER BY last_stock_time DESC
          LIMIT 12";
  
  $restock_goods = $db->getAll($sql);
  if (empty($restock_goods)) return;

  $goods_ids = array();
  foreach ($restock_goods as $v) {
    $goods_ids[] = intval($v['goods_id']);
  }
  $goods_ids_str = implode(',', $goods_ids);

  // 3. 批量预取价格数据（解决 N+1）
  $price_map = array();
  $sql_prices = "SELECT goods_id, price_type, price FROM " . $ecs->table('price_area') . 
                " WHERE areaid = 0 AND goods_id IN ($goods_ids_str) AND areaid_rate = $area_rate_id AND price_type = 'shop_price'";
  $price_rows = $db->getAll($sql_prices);
  foreach ($price_rows as $pr) {
    $price_map[$pr['goods_id']] = $pr['price'];
  }

  // 4. 处理数据逻辑
  foreach ($restock_goods as $k => $goods) {
    $gid = intval($goods['goods_id']);
    $useEnglish = ($lang_s != 'zh-tw' && !empty($goods['goods_name_en']));
    
    $restock_goods[$k]['id'] = $gid;
    $restock_goods[$k]['url'] = build_uri('goods', array('gid' => $gid), $goods['goods_name']);
    
    if ($useEnglish) {
      $restock_goods[$k]['goods_name'] = $goods['goods_name_en'];
      $restock_goods[$k]['goods_brief'] = $goods['goods_brief_en'];
      $restock_goods[$k]['keywords'] = $goods['keywords_en'];
      $restock_goods[$k]['goods_img_alt'] = !empty($goods['goods_img_alt_en']) ? $goods['goods_img_alt_en'] : $goods['goods_img_alt'];
    }
    
    if (empty($restock_goods[$k]['goods_img_alt'])) {
      $restock_goods[$k]['goods_img_alt'] = !empty($restock_goods[$k]['keywords']) ? $restock_goods[$k]['keywords'] : $restock_goods[$k]['goods_name'];
    }

    // 价格处理
    $min_price = get_goods_price_small($gid);
    $restock_goods[$k]['promote_price'] = ($min_price > 0) ? price_format($min_price) : 0;
    
    $shop_price_rate = isset($price_map[$gid]) ? $price_map[$gid] : get_price_area($gid, 0, 'shop_price', 0, 0, $area_rate_id);
    $restock_goods[$k]['shop_price'] = price_format($shop_price_rate);
  }

  // 5. 写入持久化缓存
  if (!empty($restock_goods)) {
    if (!is_dir($cache_dir)) @mkdir($cache_dir, 0777, true);
    @file_put_contents($cache_file, json_encode($restock_goods, JSON_UNESCAPED_UNICODE));
  }

  $smarty->assign('restock_goods', $restock_goods);
  $smarty->assign('restock_goods_mobile_groups', array_chunk($restock_goods, 4));
}

// 可在首頁調用此函數（例如 index.php）
get_restock_goods();
