<?php
/**
 * 取得最新補貨商品（排除近30天上架，依 last_stock_time 排序）
 * 每日快取一次，並分組供手機版顯示
 */
function get_restock_goods() {
  $GLOBALS['smarty']->caching = false;
  $cache_key = 'restock_goods_' . date('Ymd');

  // 若快取存在則使用快取資料
  if (isset($GLOBALS['smarty']->_var[$cache_key])) {
    return;
  }

  $now = gmtime();
  $cutoff_add_time = $now - (30 * 86400);

  $sql = "SELECT goods_id, goods_name AS name, goods_brief, goods_thumb, goods_img, last_stock_time
          FROM " . $GLOBALS['ecs']->table('goods') . "
          WHERE is_on_sale = 1
            AND is_delete = 0
            AND goods_number > 0
            AND last_stock_time IS NOT NULL
            AND add_time < '$cutoff_add_time'
          ORDER BY last_stock_time DESC
          LIMIT 12";

  $restock_goods = $GLOBALS['db']->getAll($sql);

  // 手機分頁，每 4 件為一組
  $restock_mobile_groups = array_chunk($restock_goods, 4);

  $GLOBALS['smarty']->assign('restock_goods', $restock_goods);
  $GLOBALS['smarty']->assign('restock_mobile_groups', $restock_mobile_groups);
  $GLOBALS['smarty']->_var[$cache_key] = true;
}

// 可在首頁調用此函數（例如 index.php）
get_restock_goods();
