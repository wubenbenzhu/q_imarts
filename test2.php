<?php
require 'vendor/autoload.php';

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

// 配置参数
$content = '12345ICM'; // 二维码内容
$filename = 'images/qrcode/' . md5($content) . '.png'; // 自动生成唯一文件名
$baseUrl = 'http://yourdomain.com/'; // 改成你的域名

// 确保目录存在
if (!file_exists('qrcodes')) {
    mkdir('qrcodes', 0755, true);
}

// 生成二维码
$qrCode = new QrCode($content);
$qrCode->setSize(300);
$qrCode->setMargin(10);

// 保存文件
$pngData = (new PngWriter())->write($qrCode)->getString();
file_put_contents($filename, $pngData);

// 返回结果（JSON格式，供AJAX调用）
header('Content-Type: application/json');
echo json_encode([
    'image_url' => $baseUrl . $filename,
    'filepath' => realpath($filename)
]);

/*******************************
 * 其他调用方式（根据需求选择）
 *******************************/
 
// 方式1：直接输出图片
// header('Content-Type: image/png');
// echo $pngData;

// 方式2：302跳转到图片URL
// header("Location: " . $baseUrl . $filename);
?>