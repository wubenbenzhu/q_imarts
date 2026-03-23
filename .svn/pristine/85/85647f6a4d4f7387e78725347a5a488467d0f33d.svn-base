<?php
// 1. 限制仅命令行运行（避免浏览器访问超时或恶意调用）


// 2. 引入ECShop核心配置与数据库类（复用现有配置，避免硬编码）
define('IN_ECS', true);
require(dirname(__FILE__) . '/includes/init.php');
// 4. 配置参数（可根据需求调整）
$config = [
    'image_dir' => $_SERVER['DOCUMENT_ROOT'].'/', // 图片根目录（对应ECShop的upload目录，如'/home/www/ecshop/'）
    'quality' => 80, // WebP图片质量（0-100，推荐80，平衡质量与大小）
    'log_file' => dirname(__FILE__) . '/convert_webp.log', // 日志文件路径（记录处理结果）
];

// 5. 工具函数：记录日志（方便追溯问题）
function log_message($message, $log_file) {
    $timestamp = date('[Y-m-d H:i:s] ');
    file_put_contents($log_file, $timestamp . $message . "\n", FILE_APPEND);
    echo $timestamp . $message . "\n"; // 同时输出到命令行
}

// 6. 工具函数：将图片转换为WebP（GD库实现，用户指定版本）
function convert_to_webp($source_path, $target_path, $quality = 80) {
    // 检查原文件是否存在
    if (!file_exists($source_path)) {
        return ['success' => false, 'message' => '原文件不存在：' . $source_path];
    }

    // 获取原图片信息（类型、尺寸等）
    $image_info = getimagesize($source_path);
    if (!$image_info) {
        return ['success' => false, 'message' => '无法识别图片格式：' . $source_path];
    }

    // 根据MIME类型创建GD资源（支持JPEG、PNG）
    switch ($image_info['mime']) {
        case 'image/jpeg':
            $image = imagecreatefromjpeg($source_path);
            break;
        case 'image/png':
            $image = imagecreatefrompng($source_path);
            // 处理PNG透明背景（保留alpha通道）
            imagepalettetotruecolor($image);
            imagesavealpha($image, true);
            break;
        default:
            return ['success' => false, 'message' => '不支持的图片格式：' . $image_info['mime']];
    }

    if (!$image) {
        return ['success' => false, 'message' => '无法创建GD资源：' . $source_path];
    }

    // 保存为WebP格式（返回布尔值表示成功与否）
    $result = imagewebp($image, $target_path, $quality);

    // 释放GD资源（避免内存泄漏）
    imagedestroy($image);

    if ($result) {
        return ['success' => true, 'message' => '转换成功：' . $source_path];
    } else {
        return ['success' => false, 'message' => '转换失败（GD库错误）：' . $source_path];
    }
}

// 7. 核心逻辑：按goods_id逐一生成WebP并更新数据库
try {
    // 查询所有需要处理的商品（按goods_id升序，避免重复处理）
    $sql = "SELECT goods_id, img_url, thumb_url FROM " . $ecs->table('goods_gallery')  . " 
            WHERE (img_url != '' OR thumb_url != '' ) and goods_id = 392  
            ORDER BY goods_id ASC";
    $goods_list = $db->getAll($sql);

    if (empty($goods_list)) {
        log_message("没有需要处理的商品（所有商品均无图片）", $config['log_file']);
        exit(0);
    }

    log_message("开始处理，共" . count($goods_list) . "个商品", $config['log_file']);

    // 遍历每个商品（按goods_id顺序）
    foreach ($goods_list as $goods) {
        $goods_id = $goods['goods_id'];
        $img_url = trim($goods['img_url']); // 主图相对路径（如'/upload/goods/123.jpg'）
        $thumb_url = trim($goods['thumb_url']); // 缩略图相对路径

        log_message("处理商品ID: " . $goods_id, $config['log_file']);

        // ------------- 处理主图（img_url → img_url_webp）-------------
        if (!empty($img_url)) {
            $source_path = $config['image_dir'] . $img_url; // 主图绝对路径（如'/home/www/ecshop/upload/goods/123.jpg'）
            $target_path = str_replace(['.jpg', '.jpeg', '.png'], '.webp', $source_path); // 目标WebP绝对路径（替换扩展名）
            $target_url = str_replace(['.jpg', '.jpeg', '.png'], '.webp', $img_url); // 目标WebP相对路径（存入数据库）

            // 调用转换函数
            $convert_result = convert_to_webp($source_path, $target_path, $config['quality']);
            if ($convert_result['success']) {
                // 更新数据库（img_url_webp字段）
                $update_sql = "UPDATE " . $ecs->table('goods_gallery')  . " 
                              SET img_url_webp = '" . $db->escape_string($target_url) . "' 
                              WHERE goods_id = " . (int)$goods_id;
                $db->query($update_sql);
                log_message("主图处理成功：" . $img_url . " → " . $target_url, $config['log_file']);
            } else {
                log_message("主图处理失败：" . $convert_result['message'], $config['log_file']);
            }
        } else {
            log_message("主图路径为空，跳过", $config['log_file']);
        }

        // ------------- 处理缩略图（thumb_url → thumb_url_webp）-------------
        if (!empty($thumb_url)) {
            $source_path = $config['image_dir'] . $thumb_url; // 缩略图绝对路径
            $target_path = str_replace(['.jpg', '.jpeg', '.png'], '.webp', $source_path); // 目标WebP绝对路径
            $target_url = str_replace(['.jpg', '.jpeg', '.png'], '.webp', $thumb_url); // 目标WebP相对路径

            // 调用转换函数
            $convert_result = convert_to_webp($source_path, $target_path, $config['quality']);
            if ($convert_result['success']) {
                // 更新数据库（thumb_url_webp字段）
                $update_sql = "UPDATE " . $ecs->table('goods_gallery')  . " 
                              SET thumb_url_webp = '" . $db->escape_string($target_url) . "' 
                              WHERE goods_id = " . (int)$goods_id;
                $db->query($update_sql);
                log_message("缩略图处理成功：" . $thumb_url . " → " . $target_url, $config['log_file']);
            } else {
                log_message("缩略图处理失败：" . $convert_result['message'], $config['log_file']);
            }
        } else {
            log_message("缩略图路径为空，跳过", $config['log_file']);
        }

        log_message("商品ID: " . $goods_id . " 处理完毕\n", $config['log_file']);
    }

    log_message("所有商品处理完成！", $config['log_file']);
} catch (Exception $e) {
    log_message("脚本执行错误：" . $e->getMessage(), $config['log_file']);
    exit(1);
}
?>