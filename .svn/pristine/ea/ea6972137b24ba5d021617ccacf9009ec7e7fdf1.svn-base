<?php
define('IN_ECS', true);
require(dirname(__FILE__) . '/../includes/init.php');
require_once(dirname(__FILE__) . '/../includes/lib_slug.php');

header('Content-Type: text/plain; charset=utf-8');

echo "Start fill slug...\n";

/** 1) Goods */
$rows = $db->getAll("SELECT goods_id,goods_name, goods_name_en, goods_sn, slug FROM ecs_goods WHERE (slug IS NULL OR slug='') LIMIT 50000");
$count = 0;
foreach ($rows as $r) {
	if(!isset($r['goods_name_en'])||$r['goods_name_en']=='')
		{
			$r['goods_name_en'] = $r['goods_name'];
		}
    $base = make_slug($r['goods_name_en']);
    $uniq = make_unique_slug($db, 'ecs_goods', 'slug', $base, 'goods_id', intval($r['goods_id']), $r['goods_sn']);
	$escaped_uniq = mysqli_real_escape_string($db->link_id, $uniq);
$db->query("UPDATE ecs_goods SET slug='" . $escaped_uniq . "' WHERE goods_id=" . intval($r['goods_id']));

    
    $count++;
}
echo "Goods updated: $count\n";

/** 2) Article */
$rows = $db->getAll("SELECT article_id,title, title_en, slug FROM ecs_article WHERE (slug IS NULL OR slug='') LIMIT 50000");
$count = 0;
foreach ($rows as $r) {
	if(!isset($r['title_en'])||$r['title_en']=='')
		{
			$r['title_en'] = $r['title'];
		}
    $base = make_slug($r['title_en']);
    $uniq = make_unique_slug($db, 'ecs_article', 'slug', $base, 'article_id', intval($r['article_id']), null);
	$escaped_uniq = mysqli_real_escape_string($db->link_id, $uniq);
	$db->query("UPDATE ecs_article SET slug='" . $escaped_uniq . "' WHERE article_id=" . intval($r['article_id']));
    $count++;
}
echo "Articles updated: $count\n";


/** 4) 活动 */
$rows = $db->getAll("SELECT act_id,act_name, act_name_en, slug FROM ecs_favourable_activity WHERE (slug IS NULL OR slug='') LIMIT 50000");
$count = 0;
foreach ($rows as $r) {
	if(!isset($r['act_name_en'])||$r['act_name_en']=='')
		{
			$r['act_name_en'] = $r['act_name'];
		}
    $base = make_slug($r['act_name_en']);
    $uniq = make_unique_slug($db, 'ecs_favourable_activity', 'slug', $base, 'act_id', intval($r['act_id']), null);
	$escaped_uniq = mysqli_real_escape_string($db->link_id, $uniq);
	$db->query("UPDATE ecs_favourable_activity SET slug='" . $escaped_uniq . "' WHERE act_id=" . intval($r['act_id']));
    $count++;
}
echo "activity updated: $count\n";



/** 5) 文章分类 */
$rows = $db->getAll("SELECT cat_id,cat_name, cat_name_en, slug FROM ecs_article_cat WHERE (slug IS NULL OR slug='') LIMIT 50000");
$count = 0;
foreach ($rows as $r) {
	if(!isset($r['cat_name_en'])||$r['cat_name_en']=='')
		{
			$r['cat_name_en'] = $r['cat_name'];
		}
    $base = make_slug($r['cat_name_en']);
    $uniq = make_unique_slug($db, 'ecs_article_cat', 'slug', $base, 'cat_id', intval($r['cat_id']), null);
	$escaped_uniq = mysqli_real_escape_string($db->link_id, $uniq);
	$db->query("UPDATE ecs_article_cat SET slug='" . $escaped_uniq . "' WHERE cat_id=" . intval($r['cat_id']));
    $count++;
}
echo "article_cat updated: $count\n";

/** 3) Category */
$rows = $db->getAll("SELECT cat_id,cat_name, cat_name_en, slug FROM ecs_category WHERE (slug IS NULL OR slug='') LIMIT 50000");
$count = 0;
foreach ($rows as $r) {
	if(!isset($r['cat_name_en'])||$r['cat_name_en']=='')
		{
			$r['cat_name_en'] = $r['cat_name'];
		}
    $base = make_slug($r['cat_name_en']);
    $uniq = make_unique_slug($db, 'ecs_category', 'slug', $base, 'cat_id', intval($r['cat_id']), null);
	$escaped_uniq = mysqli_real_escape_string($db->link_id, $uniq);
	$db->query("UPDATE ecs_category SET slug='" . $escaped_uniq . "' WHERE cat_id=" . intval($r['cat_id']));
    $count++;
}
echo "Categories updated: $count\n";

echo "Done.\n";
