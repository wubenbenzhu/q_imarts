<?php
/**
 * 极速版：批量翻译+批量更新ecs_region表（一次处理50条，速度提升显著）
 * 适用：ECShop 2.73
 */

// 引入ECShop配置文件
define('IN_ECS', true);
require_once(dirname(__FILE__) . '/includes/init.php');

// 百度翻译API配置
define('BAIDU_APPID', '20231116001881974');
define('BAIDU_SECRET_KEY', 'hVUm0mUSAxzBHK_CTrwX');
define('BAIDU_API_URL', 'https://fanyi-api.baidu.com/api/trans/vip/translate');

// 批量配置（可调整，建议50以内）
define('BATCH_SIZE', 50);       // 一次翻译/更新的条数
define('API_DELAY', 1);         // 每次API请求延迟1秒（遵守QPS=1）

/**
 * 批量调用百度翻译API（一次翻译多条文本）
 * @param array $text_list 待翻译的文本数组（如['中国','北京','安徽']）
 * @return array 翻译结果数组（key=原文，value=译文）
 */
function baidu_batch_translate($text_list) {
    // 过滤空文本
    $text_list = array_filter($text_list);
    if (empty($text_list)) {
        return [];
    }

    // 拼接批量翻译文本（用\n分隔）
    $text_str = implode("\n", $text_list);
    $from = 'zh';
    $to = 'en';
    $salt = rand(10000, 99999);
    $sign_str = BAIDU_APPID . $text_str . $salt . BAIDU_SECRET_KEY;
    $sign = md5($sign_str);

    $params = [
        'q'     => $text_str,
        'from'  => $from,
        'to'    => $to,
        'appid' => BAIDU_APPID,
        'salt'  => $salt,
        'sign'  => $sign
    ];

    // CURL请求（批量翻译）
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, BAIDU_API_URL);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);

    $response = curl_exec($ch);
    $curl_error = curl_error($ch);
    curl_close($ch);

    // 处理错误
    if (!empty($curl_error)) {
        echo "批量翻译CURL错误：{$curl_error}\n";
        return [];
    }

    $result = json_decode($response, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        echo "JSON解析失败：" . json_last_error_msg() . "\n";
        return [];
    }

    if (isset($result['error_code'])) {
        echo "批量翻译失败：{$result['error_msg']}（错误码：{$result['error_code']}）\n";
        return [];
    }

    // 整理翻译结果（原文=>译文）
    $trans_result = [];
    foreach ($result['trans_result'] as $item) {
        $src = trim($item['src']);
        $dst = trim($item['dst']);
        $trans_result[$src] = $dst;
    }

    return $trans_result;
}

/**
 * 批量处理数据（查询→批量翻译→批量更新）
 * @return int 本次处理条数（0=无数据）
 */
function batch_process() {
    global $db;

    // 1. 批量查询待处理数据
    $sql = "SELECT region_id, region_name 
            FROM " . $GLOBALS['ecs']->table('region') . " 
            WHERE (region_name_en IS NULL OR region_name_en = '')
              AND region_name != '' 
            LIMIT " . BATCH_SIZE;
    
    $regions = $db->getAll($sql);
    if (empty($regions)) {
        return 0;
    }

    // 2. 提取待翻译的文本和ID映射
    $text_list = [];       // 待翻译文本数组
    $id_map = [];          // region_id => region_name
    foreach ($regions as $region) {
        $region_id = $region['region_id'];
        $cn_name = $region['region_name'];
        $text_list[] = $cn_name;
        $id_map[$cn_name] = $region_id; // 原文关联ID
    }

    echo "本次批量处理 " . count($text_list) . " 条数据，开始翻译...\n";

    // 3. 批量翻译
    $trans_result = baidu_batch_translate($text_list);
    if (empty($trans_result)) {
        echo "批量翻译无结果，跳过更新\n";
        return count($regions);
    }

    // 4. 批量构造更新SQL
    $update_sql = "UPDATE " . $GLOBALS['ecs']->table('region') . " SET region_name_en = CASE ";
    $where_ids = [];       // 待更新的ID列表
    $success_count = 0;

    foreach ($trans_result as $src => $dst) {
        if (isset($id_map[$src]) && !empty($dst)) {
            $region_id = $id_map[$src];
            $dst_escaped = $db->escape_string($dst);
            $update_sql .= "WHEN region_id = {$region_id} THEN '{$dst_escaped}' ";
            $where_ids[] = $region_id;
            $success_count++;
            echo "【{$src}】→【{$dst}】（ID:{$region_id}）\n";
        }
    }

    // 5. 执行批量更新
    if (!empty($where_ids)) {
        $update_sql .= "END WHERE region_id IN (" . implode(',', $where_ids) . ")";
        $db->query($update_sql);
        echo "批量更新完成：成功翻译并更新 {$success_count} 条数据\n";
    } else {
        echo "无有效翻译结果，未执行更新\n";
    }

    // 遵守API限流（1秒1次请求）
    sleep(API_DELAY);
    return count($regions);
}

/**
 * 主函数：自动循环批量处理所有数据
 */
function auto_batch_process_all() {
    echo "========== 极速批量翻译更新开始 ==========\n";
    echo "每批次处理：" . BATCH_SIZE . " 条\n\n";

    $batch_num = 1;
    while (true) {
        echo "---------- 第 {$batch_num} 批次 ----------\n";
        $process_count = batch_process();

        if ($process_count == 0) {
            echo "\n========== 所有数据处理完成！ ==========\n";
            break;
        }

        $batch_num++;
        echo "----------------------------------------\n\n";
    }
}

// ==================== 执行入口 ====================
auto_batch_process_all();
?>