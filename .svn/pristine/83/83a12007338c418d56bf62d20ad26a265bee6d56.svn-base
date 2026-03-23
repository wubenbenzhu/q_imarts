<?php


// 設定顯示數量
$limit_products = 5;
$limit_messages = 3;

// 優化SQL：使用DISTINCT代替GROUP BY，避免ONLY_FULL_GROUP_BY錯誤
$sql = "
  SELECT DISTINCT c.id_value, g.goods_name, g.goods_name_en, g.goods_thumb
  FROM " . $ecs->table('comment') . " AS c
  LEFT JOIN " . $ecs->table('goods') . " AS g ON c.id_value = g.goods_id
  WHERE c.status = 1 AND g.is_on_sale = 1
  ORDER BY c.comment_id DESC  
  LIMIT $limit_products
";

$rows = $db->getAll($sql);
$comments = [];

foreach ($rows as $row) {
  
  $msg_sql = "
    SELECT content FROM " . $ecs->table('comment') . "
    WHERE id_value = {$row['id_value']} AND status = 1
    ORDER BY comment_id DESC
    LIMIT $limit_messages
  ";
  $messages = $db->getCol($msg_sql);
  
  // 語言切換邏輯（保留）
  if (!empty($row['goods_name_en']) && isset($_SESSION['lang_s']) && $_SESSION['lang_s'] != 'zh-tw') {
    $row['goods_name'] = $row['goods_name_en'];
  }
  
  $comments[] = array(
    'goods_id' => $row['id_value'],
    'goods_name' => $row['goods_name'],
	'url' => build_uri('goods', array('gid'=>$row['id_value']), $row['goods_name']),
    'img_url' => !empty($row['goods_thumb']) ? $row['goods_thumb'] : 'default_thumb.png',  // 空值處理
    'share_url' => $ecs->url() . 'goods.php?id=' . $row['id_value'],
    'messages' => $messages
  );
}


$smarty->assign('comments', $comments);
?>