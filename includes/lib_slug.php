<?php
/**
 * Slug 工具（只保留 a-z0-9-）
 * - 尽量用英文名生成
 * - 不建议自动改已存在 slug（避免 SEO 变更）
 */

function make_slug($string)
{
    $string = trim($string);
    $string = strtolower($string);

    // 只留 a-z 0-9 空格 连字号
    $string = preg_replace('/[^a-z0-9\s\-]/', '', $string);
    // 空白转 -
    $string = preg_replace('/\s+/', '-', $string);
    // 多个 - 合并
    $string = preg_replace('/\-+/', '-', $string);
    // 去头尾 -
    $string = trim($string, '-');

    return $string;
}

/**
 * 取得唯一 slug（避免 UNIQUE 撞名）
 * @param object $db  ECShop $db
 * @param string $table 例如 'ecs_goods'
 * @param string $field 例如 'slug'
 * @param string $base_slug
 * @param string $pk_field 例如 'goods_id'
 * @param int|null $pk_value 编辑时排除自身
 * @param string|null $fallback_suffix 商品可用 goods_sn
 */
function make_unique_slug($db, $table, $field, $base_slug, $pk_field = '', $pk_value = null, $fallback_suffix = null)
{
    $slug = $base_slug;
    if ($slug === '') {
        $slug = 'item';
    }

    // 修复1: 使用 mysqli_real_escape_string 替代已移除的 mysql_real_escape_string
    $escaped_slug = mysqli_real_escape_string($db->link_id, $slug);
    
    // 先试 base
    $where = " $field = '" . $escaped_slug . "' ";
    if ($pk_field && $pk_value) {
        $where .= " AND $pk_field <> " . intval($pk_value);
    }
    $exists = $db->getOne("SELECT COUNT(*) FROM $table WHERE $where");
    if (intval($exists) === 0) return $slug;

    // 商品：优先加 goods_sn（你要求）
    if (!empty($fallback_suffix)) {
        $slug2 = $slug . '-' . make_slug($fallback_suffix);
        // 修复2: 转义 slug2
        $escaped_slug2 = mysqli_real_escape_string($db->link_id, $slug2);
        $where2 = " $field = '" . $escaped_slug2 . "' ";
        if ($pk_field && $pk_value) {
            $where2 .= " AND $pk_field <> " . intval($pk_value);
        }
        $exists2 = $db->getOne("SELECT COUNT(*) FROM $table WHERE $where2");
        if (intval($exists2) === 0) return $slug2;
    }

    // 文章／分类：加 -2 -3...
    for ($i = 2; $i <= 999; $i++) {
        $slug_i = $slug . '-' . $i;
        // 修复3: 转义 slug_i
        $escaped_slug_i = mysqli_real_escape_string($db->link_id, $slug_i);
        $where_i = " $field = '" . $escaped_slug_i . "' ";
        if ($pk_field && $pk_value) {
            $where_i .= " AND $pk_field <> " . intval($pk_value);
        }
        $exists_i = $db->getOne("SELECT COUNT(*) FROM $table WHERE $where_i");
        if (intval($exists_i) === 0) return $slug_i;
    }

    // 最后保底
    return $slug . '-' . time();
}