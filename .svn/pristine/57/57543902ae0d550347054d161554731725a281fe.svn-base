<?php
/**
 * 一次性腳本：新增「功能性 / 階段及場景需求 / 設計元素」標籤到標籤列表（ecs_tag）
 *
 * - 寫入目標資料表：ecs_tag
 * - 使用既有 prefix：feature、scene，並新增 prefix：design（設計元素）
 * - 若 tag_code 已存在則略過，可重複執行
 *
 * 用法：
 * 1. 在瀏覽器開啟： http://你的網址/qunmara/admin/seed_product_tags_extended.php
 * 2. 到後台「標籤管理 → 標籤列表」查看
 * 3. 用畢可保留或刪除此檔案
 */

define('IN_ECS', true);
require(dirname(__FILE__) . '/includes/init.php');

header('Content-Type: text/html; charset=utf-8');

$tag_table    = $ecs->table('tag');
$prefix_table = $ecs->table('prefix');

// 1. 確保 prefix 存在（feature、scene 已有；新增 design）
$need_prefixes = [
    'feature' => ['功能訴求', 1],
    'scene'   => ['對象 情境', 1],
    'design'  => ['設計元素', 1],
];

$prefix_ids = [];

foreach ($need_prefixes as $code => $meta) {
    list($zh, $visible) = $meta;
    $row = $db->getRow("SELECT prefix_id FROM {$prefix_table} WHERE prefix_code = '" . $db->escape_string($code) . "' LIMIT 1");
    if ($row) {
        $prefix_ids[$code] = (int)$row['prefix_id'];
        continue;
    }
    $data = [
        'prefix_code'   => $code,
        'prefix_zh'     => $zh,
        'is_visible'    => (int)$visible,
        'display_order' => 0,
        'admin_note'    => '標籤分組',
    ];
    $db->autoExecute($prefix_table, $data, 'INSERT');
    $prefix_ids[$code] = (int)$db->insert_id();
}

// 2. 標籤清單：功能性 / 階段及場景需求 / 設計元素（中英對照）
$items = [
    // ----- 功能性 (feature) -----
    ['code' => 'feature', 'tag_code' => 'shape_shaping',       'zh' => '調整胸形',   'en' => 'Shape shaping'],
    ['code' => 'feature', 'tag_code' => 'side_support_lift',   'zh' => '側收集中',   'en' => 'Side support & lift'],
    ['code' => 'feature', 'tag_code' => 'full_coverage',        'zh' => '完全包覆',   'en' => 'Full coverage'],
    ['code' => 'feature', 'tag_code' => 'back_smoothing',       'zh' => '修背贅肉',   'en' => 'Back smoothing'],
    ['code' => 'feature', 'tag_code' => 'hip_lift_tummy',       'zh' => '提臀修腹',   'en' => 'Hip lift & tummy control'],
    ['code' => 'feature', 'tag_code' => 'other_body_shaping',  'zh' => '其他部位塑型', 'en' => 'Other body shaping'],

    // ----- 階段及場景需求 (scene) -----
    ['code' => 'scene', 'tag_code' => 'fuller_bust',           'zh' => '大胸專屬',   'en' => 'For fuller bust'],
    ['code' => 'scene', 'tag_code' => 'small_bust_solution',   'zh' => '小胸救星',   'en' => 'Small bust solution'],
    ['code' => 'scene', 'tag_code' => 'postpartum_recovery',    'zh' => '產後修復',   'en' => 'Postpartum recovery'],
    ['code' => 'scene', 'tag_code' => 'sleep_comfort',          'zh' => '睡眠無感',   'en' => 'Sleep comfort'],
    ['code' => 'scene', 'tag_code' => 'sports_high_support',   'zh' => '運動強支撐', 'en' => 'High support sports'],
    ['code' => 'scene', 'tag_code' => 'sports_light_support',  'zh' => '運動輕支撐', 'en' => 'Light support sports'],
    ['code' => 'scene', 'tag_code' => 'period_shaping',         'zh' => '生理期塑型', 'en' => 'Period shaping'],
    ['code' => 'scene', 'tag_code' => 'stage_growing',         'zh' => '發育階段',   'en' => 'Growing stage'],
    ['code' => 'scene', 'tag_code' => 'stage_setting',         'zh' => '定型階段',   'en' => 'Setting stage'],
    ['code' => 'scene', 'tag_code' => 'stage_shaping',          'zh' => '塑型階段',   'en' => 'Shaping stage'],
    ['code' => 'scene', 'tag_code' => 'stage_care',             'zh' => '守護階段',   'en' => 'Care stage'],
    ['code' => 'scene', 'tag_code' => 'moment_sexy',            'zh' => '性感時刻',   'en' => 'Date night'],
    ['code' => 'scene', 'tag_code' => 'occasion_party',        'zh' => '派對場合',   'en' => 'Party occasion'],

    // ----- 設計元素 (design) -----
    ['code' => 'design', 'tag_code' => 'french_lace',          'zh' => '法式蕾絲',   'en' => 'French lace'],
    ['code' => 'design', 'tag_code' => 'cooling_plus',          'zh' => '涼感加強',   'en' => 'Cooling plus'],
    ['code' => 'design', 'tag_code' => 'seamless_smooth',       'zh' => '絲滑無痕',   'en' => 'Seamless smooth'],
    ['code' => 'design', 'tag_code' => 'design_cami',           'zh' => '背心設計',   'en' => 'Cami design'],
    ['code' => 'design', 'tag_code' => 'front_closure',         'zh' => '前扣設計',   'en' => 'Front closure'],
    ['code' => 'design', 'tag_code' => 'back_closure',          'zh' => '後扣設計',   'en' => 'Back closure'],
    ['code' => 'design', 'tag_code' => 'strapless',            'zh' => '無肩帶',     'en' => 'Strapless'],
];

$inserted = 0;
$skipped  = 0;

foreach ($items as $row) {
    $prefix_code = $row['code'];
    $tag_code    = $row['tag_code'];
    $name_zh     = trim($row['zh']);
    $name_en     = trim($row['en']);

    if (!isset($prefix_ids[$prefix_code]) || $prefix_ids[$prefix_code] <= 0) {
        continue;
    }
    $prefix_id = (int)$prefix_ids[$prefix_code];

    $check_sql = "SELECT COUNT(*) FROM {$tag_table} WHERE tag_code = '" . $db->escape_string($tag_code) . "'";
    $exists = (int)$db->getOne($check_sql);
    if ($exists > 0) {
        $skipped++;
        continue;
    }

    $data = [
        'tag_code'      => $tag_code,
        'name_zh'       => $name_zh,
        'name_en'       => $name_en,
        'prefix_code'   => $prefix_code,
        'prefix_id'     => $prefix_id,
        'keywords'      => $name_zh . ',' . $name_en,
        'display_label' => $name_zh . '｜' . $name_en,
        'admin_note'    => '擴充標籤（' . $prefix_code . '）',
        'is_visible'    => 1,
        'is_system'     => 0,
        'is_enabled'    => 1,
        'is_hot'        => 0,
        'sort_order'    => 0,
    ];

    $fields = [];
    $values = [];
    foreach ($data as $field => $value) {
        $fields[] = $field;
        $values[] = "'" . $db->escape_string($value) . "'";
    }

    $sql = "INSERT INTO {$tag_table} (" . implode(', ', $fields) . ') VALUES (' . implode(', ', $values) . ')';
    if ($db->query($sql)) {
        $inserted++;
    }
}

echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>新增擴充標籤</title></head><body>';
echo '<h2>擴充標籤已寫入「標籤列表」（ecs_tag）</h2>';
echo '<p>成功新增：<strong>' . (int)$inserted . '</strong> 筆</p>';
echo '<p>已存在而略過：<strong>' . (int)$skipped . '</strong> 筆</p>';
echo '<p>請到後台「標籤管理 → 標籤列表」查看。用畢可刪除本檔 <code>admin/seed_product_tags_extended.php</code>。</p>';
echo '</body></html>';
