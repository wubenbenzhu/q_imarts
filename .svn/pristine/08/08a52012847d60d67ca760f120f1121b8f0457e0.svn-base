<?php
/*
 定时执行文件
 */
define('IN_ECS', true);
require(dirname(__FILE__) . '/includes/init.php');

$top10_time = '';
/* 排行统计的时间 */
switch (4)
{
    case 1: // 一年
        $t = gmtime() - 365 * 86400;
        $top10_time = " AND o.add_time >= ".$t;
        break;
    case 2: // 半年
        $t = gmtime() - 180 * 86400 ;
        $top10_time = " AND o.add_time >= ".$t ;
        break;
    case 3: // 三个月
        $t = gmtime() - 90 * 86400 ;
        $top10_time = " AND o.add_time >= ".$t ;
        break;
    case 4: // 一个月
        $t = gmtime() - 30 * 86400 ;
        $top10_time = " AND o.add_time >= ".$t ;
        break;
    default:
        $top10_time = " AND o.add_time >=  0";
}


$sql = "select goods_id, sum(og.goods_number) as gds_number from ".$GLOBALS['ecs']->table('order_info')."as o, ".$GLOBALS['ecs']->table('order_goods') .
    " as og where o.order_id = og.order_id and o.pay_status=2 and og.product_id > 0 $top10_time group by goods_id order by gds_number desc limit 0, 50";

$list = $GLOBALS['db']->getAll($sql);

//先更新为0

$sql = "UPDATE ".$GLOBALS['ecs']->table('goods')." set top_number = 0 where top_number > 0";

$GLOBALS['db']->query($sql);

foreach($list as $v){
    $sql = "UPDATE ".$GLOBALS['ecs']->table('goods')." set top_number = ".$v['gds_number']." where goods_id = ".$v['goods_id'];
    $GLOBALS['db']->query($sql);
}

$fp = @fopen("window_log.txt", "a+");
date_default_timezone_set(PRC);
$data = date("Y-m-d H:i:s",time());
fwrite($fp , $data. " top排行定时更新！");fclose($fp);

