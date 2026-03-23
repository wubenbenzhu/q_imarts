<?php

function curl_get($url)
{
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
    curl_setopt($ch, CURLOPT_HEADER, false);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_REFERER, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
    $result = curl_exec($ch);
    curl_close($ch);
    return $result;
}


/* *
 * $url 淘宝链接
 * */
function get_taobao($url)
{
    if(empty($url)){return [];};
    $ff = curl_get($url);
    $ff = trim(mb_convert_encoding($ff, "UTF-8", "GBK"));
    $f0 = explode("class=\"attributes-list\">", $ff);
    $f0 = explode("</ul>", $f0[1]);
    $f0 = $f0[0];
    $f1 = explode("location.protocol===", $ff);
    $f1 = explode(",", $f1[1]);
    $f1 = str_replace("'", "", $f1);
    $f1 = str_replace(":", "", $f1);
    $f1 = explode("//", $f1[0]);
    if (empty($f1[0])) return [];
    $f1 = "http://" . $f1[1];
    $data = substr(trim(file_get_contents($f1)), 10, -2);
    $data = mb_convert_encoding($data, "UTF-8", "GBK");
    //商品参数属性
    $arr['prodcut_attribute'] = "<ul class=\"attributes-list\">" . $f0 . "</ul>";
    //商品详情描述
    $arr['prodcut_describe'] = $data;
    return $arr;
}

//淘宝链接,id需自行替换为淘宝id
$url = 'http://item.taobao.com/item.htm?id=575127475654';
$prodcut = get_taobao($url);
print_r($prodcut);
die;
