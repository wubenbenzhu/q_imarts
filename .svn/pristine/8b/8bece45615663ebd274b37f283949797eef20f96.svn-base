<?php
if (!defined('IN_ECS')) { die('Hacking attempt'); }

/**
 * 取得目前站點地區代碼（可按你實際系統改）
 * 例如：'HK' / 'MO' / 'TW' / 'CN' / 'AU' / 'ALL'
 */
function get_site_region_code() {
  // 假設你用 $_CFG['site_region'] 管理；沒有就返回 'ALL'
  return !empty($GLOBALS['_CFG']['site_region']) ? strtoupper($GLOBALS['_CFG']['site_region']) : 'ALL';
}

/**
 * 取「首頁/區塊用」現金券列表（可重用到任何頁面）
 *
 * @param array $opts = [
 *   'limit'        => 12,          // 取幾張
 *   'region_code'  => null,        // 指定地區；null 則自動取站點地區
 *   'only_index'   => true,        // 只取 is_index_show = 1
 *   'soon_days'    => 3,           // 幾天內算即將到期
 * ]
 * @return array ；欄位命名已對齊 index_coupn.lbi 需要的鍵
 */
function get_coupons_for_block($opts = array()) {
  global $db, $ecs;

  $opts = array_merge(array(
    'limit'       => 12,
    'region_code' => null,
    'only_index'  => true,
    'soon_days'   => 3,
  ), (array)$opts);
/*
if(isset($row['time_out'])&&isset($_SESSION['user_id'])&&$_SESSION['user_id']>0)
	{		
		clean_expired_bonus($row['time_out'], $_SESSION['user_id']);//把过期的现金卷清理
	}
*/


  $now = gmtime();
  $region = $_SESSION['area_rate_id'] ? $_SESSION['area_rate_id']:4;
  $limit  = intval($opts['limit']);
  $soon_threshold = max(0, intval($opts['soon_days'])) * 86400; // 秒

  // 基本條件：時間在使用期內
  $where = "  c.use_start_date <= {$now} AND c.use_end_date >= {$now} ";
  if ($opts['only_index']) {
    $where .= " AND c.bonus_online = 1 ";
  }

  // 地區過濾（假設 coupons 表有欄位 `region`，內容用逗號分隔，如 'ALL,HK,MO'）
  // 如你的欄位是 region_code 或其他，請把下面兩行改名
  if ($region >0) {
    //$safe = $db->escape_string($region);
    $where .= " AND areaid like '%".$region."%'  ";
  }

  $sql = "SELECT
            c.type_id, c.type_name,c.type_name_en, c.type_money, c.min_goods_amount as min_amount, c.use_type,
            c.vip_status,c.time_out,c.fa_max, c.use_start_date, c.use_end_date, c.bonus_thumb, c.bonus_img,
            c.bonus_link
          FROM " . $ecs->table('bonus_type') . " AS c
          WHERE {$where}
          ORDER BY c.use_end_date ASC
          LIMIT {$limit}";

  $res = $db->query($sql);
  $list = array();

  while ($row = $db->fetchRow($res)) {
	  
	if(isset($row['time_out'])&&isset($_SESSION['user_id'])&&$_SESSION['user_id']>0)
	{		
		clean_expired_bonus($row['time_out'], $_SESSION['user_id']);//把过期的现金卷清理
	}
    // 先用原始時間做計算
    $use_end_ts   = intval($row['use_end_date']);
    $use_start_ts = intval($row['use_start_date']);

    $soon_expire = ($use_end_ts > $now) && (($use_end_ts - $now) <= $soon_threshold) ? 1 : 0;
    $is_expired  = ($use_end_ts < $now) ? 1 : 0;
	$is_sold_out = 0; //判断是否已经发放完
	$sql = "select count(*) from ".$ecs->table('user_bonus')." where bonus_type_id=".$row['type_id']." and user_id>0 ";
	$u_total = $db->getOne($sql);
	if($row['fa_max']<=$u_total)//当用户已经领超过最大设置数。就已经领完了
	{
		$is_sold_out = 1;
	}else
	{
		
		
	}
	if($row['vip_status']==1)//VIP
	{
		$audience = 'vip';
	}else if($row['vip_status']==2)//新用户
	{
		$audience = 'new';
	}else//所有用户
	{
		$audience = 'all';
	}
	$is_claimed = 0;//判断领取过未使用的。
	
	if($_SESSION['user_rank']==1)//判断是不是VIP 是不是新用户。
	{
		if($row['vip_status']==2)//新用户独享
		{
			$claimed_by_me = 0;
		}else//其余VIP都能参加
		{
			$claimed_by_me = 1;
		}
	}else
	{
		if($row['vip_status']==2||$row['vip_status']==1)//新用户独享或者VIP
		{
			$claimed_by_me = 0;
			if($row['vip_status']==2&&isset($_SESSION['user_id'])&&$_SESSION['user_id']>0)//判断是不是新用户
			{
				$sql = " select count(*) from ".$ecs->table('order_info')." where user_id=".$_SESSION['user_id'];
				$pnew = $db->getOne($sql);
				if(isset($pnew)&&$pnew>0)
				{}else//没下过单的新用户
				{
					$claimed_by_me = 1;
				}
			}
		}else//其余VIP都能参加
		{
			$claimed_by_me = 1;
		}
	}
	$my_code = '';
	$my_qr_img = '';
		//查询用户是否领取，使用等
	if(isset($_SESSION['user_id'])&&$_SESSION['user_id']>0)
	{
		$sql = "select * from ".$ecs->table('user_bonus')." where bonus_type_id=".$row['type_id']." and user_id=".$_SESSION['user_id'];
		$users = $db->getRow($sql);
		$my_code = $users['bonus_sn'];
		$my_qr_img = $users['qr_img'];
		if(isset($users))//有领取的操作
		{
			if($users['order_id']>0)
			{
				$my_status = 'used';//已经使用了
			}else if($users['order_id']==0)
			{
				$my_status = 'claimed'; //没有被使用
				if($claimed_by_me == 1)
				{
					$is_claimed = 1;
				}
			}
		}else//没有领取的操作
		{
			//echo 3333333333;die;
		}
		
	}else
	{
		$claimed_by_me = 0;//该用户没有领取资格
		$my_status = 0;//是否使用过
	}
	//查询用户是否领取，使用等

    // 輸出格式對齊前端 LBI
    $list[] = array(
      'coupon_id'   => intval($row['type_id']),
      'type_name'   => $row['type_name'],
	  'my_code'   => $my_code,
	  'my_qr_img'   => $my_qr_img,
	  'audience'   => $audience,
	  'is_claimed'   => $is_claimed,
	  'is_sold_out'   => $is_sold_out,
	  'claimed_by_me'   => $claimed_by_me,
	  'my_status'   => $my_status,
      'cur_money'   => price_format($row['type_money'], false),  // 顯示價
      'min_order'   => price_format($row['min_amount'], false),
      'channel'     => $row['use_type'],
      'is_vip'      => intval($row['vip_status']),
      'use_start'   => local_date('Y-m-d', $use_start_ts),
      'use_end'     => local_date('Y-m-d', $use_end_ts),
      'index_img'   => $row['bonus_thumb'],
      'qr_img'      => $row['bonus_img'],
      'coupon_url'  => $row['bonus_link'],
      'soon_expire' => $soon_expire,
      'is_expired'  => $is_expired,
    );
  }

  return $list;
}



