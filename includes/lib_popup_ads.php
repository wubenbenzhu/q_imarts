<?php
/**
 * lib_popup_ads.php
 * 用於讀取首頁 popup 廣告資料
 */

if (!defined('IN_ECS')) {
    die('Hacking attempt');
}

/**
 * 撈取指定廣告位置名稱下所有有效廣告
 * @param string $position_name
 * @return array
 */
function get_advlist($position_name) {
	$now = gmtime();
    // 使用>=和<=替代BETWEEN确保精度
    $sql = "SELECT a.ad_id,a.media_type as ad_type , a.ad_name, a.ad_link, a.ad_code
            FROM " . $GLOBALS['ecs']->table('ad') . " AS a
            LEFT JOIN " . $GLOBALS['ecs']->table('ad_position') . " AS p 
                   ON a.position_id = p.position_id
            WHERE p.position_name = '" . addslashes($position_name) . "'
              AND a.enabled = 1
             and ".gmtime()." >= start_time and ".gmtime()." <= end_time
            ORDER BY a.ad_id DESC";

    $res = $GLOBALS['db']->getAll($sql);
    return $res;
}

/**
 * 指派 popup 廣告資料給模板
 */
function assign_popup_ads() {
    $popup_ads = get_advlist('index_popup');
	
    $GLOBALS['smarty']->assign('popup_ads', $popup_ads);
}
