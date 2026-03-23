<?php

/**
 * ECSHOP 管理中心供货商管理
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: wanglei $
 * $Id: suppliers.php 15013 2009-05-13 09:31:42Z wanglei $
 */

define('IN_ECS', true);

require(dirname(__FILE__) . '/includes/init.php');

define('SUPPLIERS_ACTION_LIST', 'delivery_view,back_view');
/*------------------------------------------------------ */
//-- 供货商列表
/*------------------------------------------------------ */
if ($_REQUEST['act'] == 'list')
{
     /* 检查权限 */
     admin_priv('suppliers_manage');

    /* 查询 */
    $result = suppliers_list();

    /* 模板赋值 */
    $smarty->assign('ur_here', $_LANG['suppliers_list']); // 当前导航
    $smarty->assign('action_link', array('href' => 'suppliers.php?act=add', 'text' => $_LANG['add_suppliers']));

    $smarty->assign('full_page',        1); // 翻页参数

    $smarty->assign('suppliers_list',    $result['result']);
    $smarty->assign('filter',       $result['filter']);
    $smarty->assign('record_count', $result['record_count']);
    $smarty->assign('page_count',   $result['page_count']);
    $smarty->assign('sort_suppliers_id', '<img src="images/sort_desc.gif">');

    /* 显示模板 */
    assign_query_info();
    $smarty->display('suppliers_list.htm');
}

/*------------------------------------------------------ */
//-- 排序、分页、查询
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'query')
{
    check_authz_json('suppliers_manage');

    $result = suppliers_list();

    $smarty->assign('suppliers_list',    $result['result']);
    $smarty->assign('filter',       $result['filter']);
    $smarty->assign('record_count', $result['record_count']);
    $smarty->assign('page_count',   $result['page_count']);

    /* 排序标记 */
    $sort_flag  = sort_flag($result['filter']);
    $smarty->assign($sort_flag['tag'], $sort_flag['img']);

    make_json_result($smarty->fetch('suppliers_list.htm'), '',
        array('filter' => $result['filter'], 'page_count' => $result['page_count']));
}

/*------------------------------------------------------ */
//-- 列表页编辑名称
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'edit_suppliers_name')
{
    check_authz_json('suppliers_manage');

    $id     = intval($_POST['id']);
    $name   = json_str_iconv(trim($_POST['val']));

    /* 判断名称是否重复 */
    $sql = "SELECT suppliers_id
            FROM " . $ecs->table('suppliers') . "
            WHERE suppliers_name = '$name'
            AND suppliers_id <> '$id' ";
    if ($db->getOne($sql))
    {
        make_json_error(sprintf($_LANG['suppliers_name_exist'], $name));
    }
    else
    {
        /* 保存供货商信息 */
        $sql = "UPDATE " . $ecs->table('suppliers') . "
                SET suppliers_name = '$name'
                WHERE suppliers_id = '$id'";
        if ($result = $db->query($sql))
        {
            /* 记日志 */
            admin_log($name, 'edit', 'suppliers');

            clear_cache_files();

            make_json_result(stripslashes($name));
        }
        else
        {
            make_json_result(sprintf($_LANG['agency_edit_fail'], $name));
        }
    }
}

/*------------------------------------------------------ */
//-- 删除供货商
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'remove')
{
    check_authz_json('suppliers_manage');

    $id = intval($_REQUEST['id']);
    $sql = "SELECT *
            FROM " . $ecs->table('suppliers') . "
            WHERE suppliers_id = '$id'";
    $suppliers = $db->getRow($sql, TRUE);

    if ($suppliers['suppliers_id'])
    {
        /* 判断供货商是否存在订单 */
        $sql = "SELECT COUNT(*)
                FROM " . $ecs->table('order_info') . "AS O, " . $ecs->table('order_goods') . " AS OG, " . $ecs->table('goods') . " AS G
                WHERE O.order_id = OG.order_id
                AND OG.goods_id = G.goods_id
                AND G.suppliers_id = '$id'";
        $order_exists = $db->getOne($sql, TRUE);
        if ($order_exists > 0)
        {
            $url = 'suppliers.php?act=query&' . str_replace('act=remove', '', $_SERVER['QUERY_STRING']);
            ecs_header("Location: $url\n");
            exit;
        }

        /* 判断供货商是否存在商品 */
        $sql = "SELECT COUNT(*)
                FROM " . $ecs->table('goods') . "AS G
                WHERE G.suppliers_id = '$id'";
        $goods_exists = $db->getOne($sql, TRUE);
        if ($goods_exists > 0)
        {
            $url = 'suppliers.php?act=query&' . str_replace('act=remove', '', $_SERVER['QUERY_STRING']);
            ecs_header("Location: $url\n");
            exit;
        }

        $sql = "DELETE FROM " . $ecs->table('suppliers') . "
            WHERE suppliers_id = '$id'";
        $db->query($sql);

        /* 删除管理员、发货单关联、退货单关联和订单关联的供货商 
        $table_array = array('admin_user', 'delivery_order', 'back_order');
        foreach ($table_array as $value)
        {
            $sql = "DELETE FROM " . $ecs->table($value) . " WHERE suppliers_id = '$id'";
            $db->query($sql, 'SILENT');
        }*/

        /* 记日志 */
        admin_log($suppliers['suppliers_name'], 'remove', 'suppliers');

        /* 清除缓存 */
        clear_cache_files();
    }

    $url = 'suppliers.php?act=query&' . str_replace('act=remove', '', $_SERVER['QUERY_STRING']);
    ecs_header("Location: $url\n");

    exit;
}

/*------------------------------------------------------ */
//-- 修改供货商状态
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'is_check')
{
    check_authz_json('suppliers_manage');

    $id = intval($_REQUEST['id']);
    $sql = "SELECT suppliers_id, is_check
            FROM " . $ecs->table('suppliers') . "
            WHERE suppliers_id = '$id'";
    $suppliers = $db->getRow($sql, TRUE);

    if ($suppliers['suppliers_id'])
    {
        $_suppliers['is_check'] = empty($suppliers['is_check']) ? 1 : 0;
        $db->autoExecute($ecs->table('suppliers'), $_suppliers, '', "suppliers_id = '$id'");
        clear_cache_files();
        make_json_result($_suppliers['is_check']);
    }

    exit;
}

/*------------------------------------------------------ */
//-- 修改是否分成状态
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'cy_vip')
{
    check_authz_json('suppliers_manage');

    $id = intval($_REQUEST['id']);
    $sql = "SELECT suppliers_id, cy_vip
            FROM " . $ecs->table('suppliers') . "
            WHERE suppliers_id = '$id'";
    $suppliers = $db->getRow($sql, TRUE);

    if ($suppliers['suppliers_id'])
    {
        $_suppliers['cy_vip'] = empty($suppliers['cy_vip']) ? 1 : 0;
        $db->autoExecute($ecs->table('suppliers'), $_suppliers, '', "suppliers_id = '$id'");
        clear_cache_files();
        make_json_result($_suppliers['cy_vip']);
    }

    exit;
}

/*------------------------------------------------------ */
//-- 批量操作
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'batch')
{
    /* 取得要操作的记录编号 */
    if (empty($_POST['checkboxes']))
    {
        sys_msg($_LANG['no_record_selected']);
    }
    else
    {
        /* 检查权限 */
        admin_priv('suppliers_manage');

        $ids = $_POST['checkboxes'];

        if (isset($_POST['remove']))
        {
            $sql = "SELECT *
                    FROM " . $ecs->table('suppliers') . "
                    WHERE suppliers_id " . db_create_in($ids);
            $suppliers = $db->getAll($sql);

            foreach ($suppliers as $key => $value)
            {
                /* 判断供货商是否存在订单 */
                $sql = "SELECT COUNT(*)
                        FROM " . $ecs->table('order_info') . "AS O, " . $ecs->table('order_goods') . " AS OG, " . $ecs->table('goods') . " AS G
                        WHERE O.order_id = OG.order_id
                        AND OG.goods_id = G.goods_id
                        AND G.suppliers_id = '" . $value['suppliers_id'] . "'";
                $order_exists = $db->getOne($sql, TRUE);
                if ($order_exists > 0)
                {
                    unset($suppliers[$key]);
                }

                /* 判断供货商是否存在商品 */
                $sql = "SELECT COUNT(*)
                        FROM " . $ecs->table('goods') . "AS G
                        WHERE G.suppliers_id = '" . $value['suppliers_id'] . "'";
                $goods_exists = $db->getOne($sql, TRUE);
                if ($goods_exists > 0)
                {
                    unset($suppliers[$key]);
                }
            }
            if (empty($suppliers))
            {
                sys_msg($_LANG['batch_drop_no']);
            }


            $sql = "DELETE FROM " . $ecs->table('suppliers') . "
                WHERE suppliers_id " . db_create_in($ids);
            $db->query($sql);

            /* 更新管理员、发货单关联、退货单关联和订单关联的供货商 */
            $table_array = array('admin_user', 'delivery_order', 'back_order');
            foreach ($table_array as $value)
            {
                $sql = "DELETE FROM " . $ecs->table($value) . " WHERE suppliers_id " . db_create_in($ids) . " ";
                $db->query($sql, 'SILENT');
            }

            /* 记日志 */
            $suppliers_names = '';
            foreach ($suppliers as $value)
            {
                $suppliers_names .= $value['suppliers_name'] . '|';
            }
            admin_log($suppliers_names, 'remove', 'suppliers');

            /* 清除缓存 */
            clear_cache_files();

            sys_msg($_LANG['batch_drop_ok']);
        }
    }
}

/*------------------------------------------------------ */
//-- 添加、编辑供货商
/*------------------------------------------------------ */
elseif (in_array($_REQUEST['act'], array('add', 'edit')))
{
    /* 检查权限 */
    admin_priv('suppliers_manage');

    
    $sql =" SELECT * from ".$ecs->table('currency');
    $currency_list = $db->getAll($sql);
    $smarty->assign('currency_list', $currency_list);
    
    if ($_REQUEST['act'] == 'add')
    {
        $suppliers = array();

        /* 取得所有管理员，*/
        /* 标注哪些是该供货商的('this')，哪些是空闲的('free')，哪些是别的供货商的('other') */
        /* 排除是办事处的管理员 */
        $sql = "SELECT user_id, user_name, CASE
                WHEN suppliers_id = 0 THEN 'free'
                ELSE 'other' END AS type
                FROM " . $ecs->table('admin_user') . "
                WHERE agency_id = 0
                AND action_list <> 'all'  and EndLimitTime is  null ";
        $suppliers['admin_list'] = $db->getAll($sql);
        if(isset($id))
		{
        //获取供应商管理员
        $sql = "SELECT * FROM " . $ecs->table('suppliers_user') . " WHERE suppliers_id = '$id'";
                $rs = $db->query($sql);

        $suppliers_manager =  array();
        while ($row = $db->FetchRow($rs))
        {
            array_push($suppliers_manager,$row);
        }
        $suppliers['suppliers_manager'] = $suppliers_manager ;
		}
        //会员等级
        $suppliers['user_rank'] = $db->getAll("SELECT * FROM " .$ecs->table('user_rank'));

        $smarty->assign('ur_here', $_LANG['add_suppliers']);
        $smarty->assign('action_link', array('href' => 'suppliers.php?act=list', 'text' => $_LANG['suppliers_list']));

        $smarty->assign('form_action', 'insert');
        $smarty->assign('suppliers', $suppliers);

        $areaname_online = area_exchange_rate_list();
        $smarty->assign('areaname_online', $areaname_online);

        assign_query_info();

        $smarty->display('suppliers_info.htm');

    }
    elseif ($_REQUEST['act'] == 'edit')
    {
        $suppliers = array();

        /* 取得供货商信息 */
        $id = $_REQUEST['id'];
        $sql = "SELECT * FROM " . $ecs->table('suppliers') . " WHERE suppliers_id = '$id'";
        $suppliers = $db->getRow($sql);
        if (count($suppliers) <= 0)
        {
            sys_msg('suppliers does not exist');
        }

        /* 取得所有管理员，*/
        /* 标注哪些是该供货商的('this')，哪些是空闲的('free')，哪些是别的供货商的('other') */
        /* 排除是办事处的管理员 */
        $sql = "SELECT user_id, user_name, CASE
                WHEN suppliers_id = '$id' THEN 'this'
                WHEN suppliers_id = 0 THEN 'free'
                ELSE 'other' END AS type
                FROM " . $ecs->table('admin_user') . "
                WHERE agency_id = 0
                AND action_list <> 'all'  and EndLimitTime is  null ";
        $suppliers['admin_list'] = $db->getAll($sql);

        //获取供应商管理员
        $sql = "SELECT * FROM " . $ecs->table('suppliers_user') . " WHERE suppliers_id = '$id'";
                $rs = $db->query($sql);

        $suppliers_manager =  array();
        while ($row = $db->FetchRow($rs))
        {
            array_push($suppliers_manager,$row);
        }
        $suppliers['suppliers_manager'] = $suppliers_manager ;

        //会员等级
        $suppliers['user_rank'] = $db->getAll("SELECT * FROM " .$ecs->table('user_rank'));

        if(!empty($suppliers['can_rank'])){
            $can_list = explode(',',$suppliers['can_rank']);
            foreach($suppliers['user_rank'] as $k=>$v){
                foreach($can_list as $vc){
                    if($v['rank_id'] == $vc){
                        $suppliers['user_rank'][$k]['type'] = 1;
                    }
                }
            }
        }

        //获取旧的会员等级
        $sql = "SELECT can_rank FROM " . $ecs->table('suppliers') . " WHERE suppliers_id = '" . $_REQUEST['id'] . "'";
        $rank_old = $db->getRow($sql);

        $smarty->assign('ur_here', $_LANG['edit_suppliers']);
        $smarty->assign('action_link', array('href' => 'suppliers.php?act=list', 'text' => $_LANG['suppliers_list']));

        $smarty->assign('form_action', 'update');
        $smarty->assign('suppliers', $suppliers);
        $smarty->assign('rank_old', $rank_old['can_rank']);

        $areaname_online = area_exchange_rate_list();

        $rate_list = explode(',', $suppliers['rate_list']);
        foreach ($rate_list as $key=>$value)
        {

            foreach ($areaname_online as $k=>$v)
            {
                if($v['area_exchange_rate_id'] == $value)
                {
                    $areaname_online[$k]['check_on'] = 1;
                }
            }
        }
        $smarty->assign('areaname_online', $areaname_online);

        assign_query_info();

        $smarty->display('suppliers_info.htm');
    }

}

/*------------------------------------------------------ */
//-- 提交添加、编辑供货商
/*------------------------------------------------------ */
elseif (in_array($_REQUEST['act'], array('insert', 'update')))
{
    /* 检查权限 */
    admin_priv('suppliers_manage');

    if ($_REQUEST['act'] == 'insert')
    {
        /* 提交值 */
    	$rank = '';
        if($_POST['rank'])
        {
        	$rank = implode(',',$_POST['rank']); //会员等级
        }

        $area_string = '';
        $rate_list = '';
        if(isset($_POST['rate_list']))
        {
            foreach ($_POST['rate_list'] as $key=>$value)
            {
                if(count($_POST['rate_list'])-1 == $key)
                {
                    $area_string= $area_string.$value;
                }else
                {
                    $area_string= $area_string.$value.",";
                }

            }
        }else
        {
            $area_string = 0;
        }
        $rate_list = $area_string;

        $suppliers = array('suppliers_name'   => trim($_POST['suppliers_name']),
        					'suppliers_name_en'   => trim($_POST['suppliers_name_en']),
        					'suppliers_desc_en'   => trim($_POST['suppliers_desc_en']),
                           'suppliers_desc'   => trim($_POST['suppliers_desc']),
        				   'bakcose'   => trim($_POST['bakcose']),
                           'parent_id'        => 0,
        					'is_jimai'        => $_POST['is_jimai'],
        					'fencheng'        => $_POST['fencheng'],
        					'currency_id'        => $_POST['currency_id'],
                           'can_rank'         => $rank,
                           'rate_list' =>$rate_list
                           );

        /* 判断名称是否重复 */
        $sql = "SELECT suppliers_id
                FROM " . $ecs->table('suppliers') . "
                WHERE suppliers_name = '" . $suppliers['suppliers_name'] . "' ";
        if ($db->getOne($sql))
        {
            sys_msg($_LANG['suppliers_name_exist']);
        }

        $db->autoExecute($ecs->table('suppliers'), $suppliers, 'INSERT');
        $suppliers['suppliers_id'] = $db->insert_id();

        if (isset($_POST['admins']))
        {
        $sql = "SELECT * FROM ". $ecs->table('admin_user') . " WHERE user_id " . db_create_in($_POST['admins']);
        	 
        	$admin_list = $db->getAll($sql);
        	
        	foreach ($admin_list as $key=>$value)
        	{
        		$i = 0;
        		$control_suppliers = explode(',', $value['control_suppliers']);
        		foreach ($control_suppliers as $k=>$v)
        		{
        			if($v==$suppliers['id'])
        			{
        				$i=1;
        				break;
        			}
        		}
        		$string_s = '';
        		if ($i==1)
        		{
        			if($value['control_suppliers']!='')
        			{
        				$string_s.=$value['control_suppliers'].','.$suppliers['suppliers_id'];
        			}
        		}else 
        		
        			if($value['control_suppliers']!='')
        			{
        				
        				$string_s=$value['control_suppliers'].','.$suppliers['suppliers_id'];
        			
        			}else 
        			{
        				$string_s = $suppliers['id'];  
        			}
        			
        		 $sql = "UPDATE " . $ecs->table('admin_user') . " SET control_suppliers ='".$string_s  . "' WHERE user_id = " . $value['user_id'] . "";
			
        		 $db->query($sql);
        	}
            $sql = "UPDATE " . $ecs->table('admin_user') . " SET suppliers_id = '" . $suppliers['suppliers_id'] . "', action_list = '" . SUPPLIERS_ACTION_LIST . "' WHERE user_id " . db_create_in($_POST['admins']);
            $db->query($sql);
        }

        //更新会员价格
        update_user_price($suppliers['suppliers_id'],$rank);

        /* 记日志 */
        admin_log($suppliers['suppliers_name'], 'add', 'suppliers');

        /* 清除缓存 */
        clear_cache_files();

        /* 提示信息 */
        $links = array(array('href' => 'suppliers.php?act=add',  'text' => $_LANG['continue_add_suppliers']),
                       array('href' => 'suppliers.php?act=list', 'text' => $_LANG['back_suppliers_list'])
                       );
        sys_msg($_LANG['add_suppliers_ok'], 0, $links);

    }

    if ($_REQUEST['act'] == 'update')
    {
        /* 提交值 */
        $suppliers = array('id'   => trim($_POST['id']));
        $rank = '';
        if(isset($_POST['rank'])&&$_POST['rank'])
        {
        	$rank = implode(',',$_POST['rank']); //会员等级
        }

        $area_string = '';
        $rate_list = '';
        if(isset($_POST['rate_list']))
        {
            foreach ($_POST['rate_list'] as $key=>$value)
            {
                if(count($_POST['rate_list'])-1 == $key)
                {
                    $area_string= $area_string.$value;
                }else
                {
                    $area_string= $area_string.$value.",";
                }

            }
        }else
        {
            $area_string = 0;
        }
        $rate_list = $area_string;
       
        $suppliers['new'] = array('suppliers_name'   => trim($_POST['suppliers_name']),
        		'suppliers_name_en'   => trim($_POST['suppliers_name_en']),
        		'suppliers_desc_en'   => trim($_POST['suppliers_desc_en']),
        		'bakcose'   => trim($_POST['bakcose']),
                           'suppliers_desc'   => trim($_POST['suppliers_desc']),
        		'is_jimai'        => $_POST['is_jimai'],
        		'fen_cheng'        => $_POST['fen_cheng'],
        		'currency_id'   => trim($_POST['currency_id']),
            'can_rank' =>$rank,
            'rate_list' =>$rate_list
                           );

        /* 取得供货商信息 */
        $sql = "SELECT * FROM " . $ecs->table('suppliers') . " WHERE suppliers_id = '" . $suppliers['id'] . "'";
        $suppliers['old'] = $db->getRow($sql);
        if (empty($suppliers['old']['suppliers_id']))
        {
            sys_msg('suppliers does not exist');
        }

        /* 判断名称是否重复 */
        $sql = "SELECT suppliers_id
                FROM " . $ecs->table('suppliers') . "
                WHERE suppliers_name = '" . $suppliers['new']['suppliers_name'] . "'
                AND suppliers_id <> '" . $suppliers['id'] . "'";
        if ($db->getOne($sql))
        {
            sys_msg($_LANG['suppliers_name_exist']);
        }

        //更新会员价格(改成ajax效果的形式)
       // update_user_price($suppliers['id'],$rank,$suppliers['old']['can_rank']);

        /* 保存供货商信息 */
        $db->autoExecute($ecs->table('suppliers'), $suppliers['new'], 'UPDATE', "suppliers_id = '" . $suppliers['id'] . "'");

        /* 清空供货商的管理员 */
        $sql = "UPDATE " . $ecs->table('admin_user') . " SET suppliers_id = 0, action_list = '" . SUPPLIERS_ACTION_LIST . "' WHERE suppliers_id = '" . $suppliers['id'] . "'";
        $db->query($sql);

        /* 添加供货商的管理员 */
        if (isset($_POST['admins']))
        {
        	$sql = "SELECT * FROM ". $ecs->table('admin_user') . " WHERE user_id " . db_create_in($_POST['admins']);
        	 
        	$admin_list = $db->getAll($sql);
        	
        	foreach ($admin_list as $key=>$value)
        	{
        		$i = 0;
        		$control_suppliers = explode(',', $value['control_suppliers']);
        		foreach ($control_suppliers as $k=>$v)
        		{
        			if($v==$suppliers['id'])
        			{
        				$i=1;
        				break;
        			}
        		}
        		$string_s = '';
        		if ($i==1)
        		{
        			if($value['control_suppliers']!='')
        			{
        				$string_s.=$value['control_suppliers'].','.$suppliers['id'];
        			}
        		}else 
        		
        			if($value['control_suppliers']!='')
        			{
        				
        				$string_s=$value['control_suppliers'].','.$suppliers['id'];
        			
        			}else 
        			{
        				$string_s = $suppliers['id'];  
        			}
        			
        		 $sql = "UPDATE " . $ecs->table('admin_user') . " SET control_suppliers ='".$string_s  . "' WHERE user_id = " . $value['user_id'] . "";
			
        		 $db->query($sql);
        	}
            $sql = "UPDATE " . $ecs->table('admin_user') . " SET suppliers_id = '" . $suppliers['old']['suppliers_id'] . "' WHERE user_id " . db_create_in($_POST['admins']);
            $db->query($sql);
        }

        /* 记日志 */
        admin_log($suppliers['old']['suppliers_name'], 'edit', 'suppliers');

        /* 清除缓存 */
        clear_cache_files();

        /* 提示信息 */
        $links[] = array('href' => 'suppliers.php?act=list', 'text' => $_LANG['back_suppliers_list']);
        sys_msg($_LANG['edit_suppliers_ok'], 0, $links);
    }

}
//更新供应商会员价格(update_user_price)改成ajax的插入效果
elseif($_REQUEST['act'] == 'insert_pro'){
    
    $goods_id = empty($_GET['goods_id'])? 0 : intval($_GET['goods_id']);
    $suppliers_id = empty($_GET['suppliers_id'])? 0 : intval($_GET['suppliers_id']);

    //获取旧的会员等级
    $sql = "SELECT can_rank FROM " . $ecs->table('suppliers') . " WHERE suppliers_id = '" . $suppliers_id . "'";
    $rank_old = $db->getRow($sql);

    //获取新的会员等级
    $rank_new['can_rank'] = $_GET['rank_new'];

    //获取其中一条商品id
    $sql = "SELECT goods_id FROM ".$GLOBALS['ecs']->table('goods')." WHERE suppliers_id='". $suppliers_id ."' AND goods_id > '" .$goods_id."'";
    $goods_id = $GLOBALS['db']->getOne($sql);

    if(empty($goods_id)){
        $sql = "update ".$GLOBALS['ecs']->table('suppliers')." SET can_rank = '". $rank_new['can_rank'] ."' WHERE suppliers_id = '". $suppliers_id ."'";
        $GLOBALS['db']->query($sql);
        make_json_error('补全完成');
    }

    //获取区域
    $sql = "select area_exchange_rate_id from ".$GLOBALS['ecs']->table('area_exchange_rate');
    $rateid_list = $GLOBALS['db']->getAll($sql);

    if(empty($rank_old['can_rank'])){
        if(!empty($rank_new['can_rank'])){
            $can_rank_list = explode(',', $rank_new['can_rank']);
            foreach ($can_rank_list as $ck=>$cv)
            {
                foreach ($rateid_list as $rk=>$rv)
                {
                    //更新价格
                    $sql = "update ".$GLOBALS['ecs']->table('price_area')." set price=(select price from ( SELECT price FROM ".$GLOBALS['ecs']->table('price_area').
                        " where goods_id=". $goods_id." and price_type='shop_price'  and areaid_rate=".$rv['area_exchange_rate_id']." limit 1) as temtable )"
                        ." where goods_id=". $goods_id." and price_type='user_price'  and areaid_rate=".$rv['area_exchange_rate_id']." and hd_id=".$cv;
                    $GLOBALS['db']->query($sql);
                }
            }
        }

    }else{//更新
        $new_list = explode(',', $rank_new['can_rank']);
        $old_list = explode(',', $rank_old['can_rank']);

        $l=array_intersect($new_list,$old_list);

        $l_new = array_diff($new_list,$l);
        $l_old = array_diff($old_list,$l);
        
        foreach ($new_list as $ck=>$cv)
        {
            foreach ($rateid_list as $rk=>$rv)
            {
                //更新价格
                $sql = "update ".$GLOBALS['ecs']->table('price_area')." set price=(select price from ( SELECT price FROM ".$GLOBALS['ecs']->table('price_area').
                    " where goods_id=".$goods_id." and price_type='shop_price'  and areaid_rate=".$rv['area_exchange_rate_id']." limit 1) as temtable )"
                    ." where goods_id=".$goods_id." and price_type='user_price'  and areaid_rate=".$rv['area_exchange_rate_id']." and hd_id=".$cv;
               
                $GLOBALS['db']->query($sql);
            }
        }

        foreach ($l_old as $ck=>$cv)
        {
            foreach ($rateid_list as $rk=>$rv)
            {
                //更新价格
                $sql = "update ".$GLOBALS['ecs']->table('price_area')." set price=-1"
                    ." where goods_id=".$value['goods_id']." and price_type='user_price'  and areaid_rate=".$rv['area_exchange_rate_id']." and hd_id=".$cv;
                $GLOBALS['db']->query($sql);
            }
        }
    }

    $res['goods_id'] = $goods_id;
    make_json_result($res);
}
elseif($_REQUEST['act'] == 'get_rate_list')
{
    $suppliers_id = empty($_GET['suppliers_id'])? 0 : intval($_GET['suppliers_id']);

    $sql = "SELECT * FROM " . $ecs->table('suppliers') . " WHERE suppliers_id = '" . $suppliers_id . "'";
    $suppliers = $db->getRow($sql);
 
    $rate_list_html = '';

    if (!empty($suppliers))
    {   
        if($suppliers['rate_list'])
        {
            $areaname_online = area_exchange_rate_list();

            $rate_list = explode(',', $suppliers['rate_list']);

            foreach ($rate_list as $key=>$value)
            {
                foreach ($areaname_online as $k=>$v)
                {
                    if($v['area_exchange_rate_id'] == $value)
                    {
                        $rate_list_html .= '<label><input type="checkbox" name="rate_list[]" checked="true" value="'.$value.'" />'.$v['area_name'].'</label>';
                    }
                }
            }
        }
    }
    make_json_result($rate_list_html);
    exit;
}
elseif($_REQUEST['act'] == 'privilege')
{
    if (in_array($_REQUEST['action'], array('add', 'edit','insert','update')))
    {
        /* 检查权限 */
        admin_priv('suppliers_manage');

        /* 初始化 $exc 对象 */
        $exc = new exchange($ecs->table("suppliers_user"), $db, 'id', 'user_name');
        
        if ($_REQUEST['action'] == 'add')
        {
            $suppliers_id = $_REQUEST['suppliers_id'];

            $sql = "SELECT rate_list FROM " . $ecs->table('suppliers') . " WHERE suppliers_id = '$suppliers_id'";
            $rate_list = $db->getOne($sql);

            $rate_list_html = '';

            if($rate_list)
            {
                $areaname_online_suppliers = area_exchange_rate_list();

                $rate_list = explode(',', $rate_list);

                foreach ($rate_list as $v) 
                {   
                    foreach ($areaname_online_suppliers as $aos)
                    {
                        if($aos['area_exchange_rate_id'] == $v)
                        {
                            $rate_list_html .= '<label><input type="checkbox" name="rate_list[]" value="'.$aos["area_exchange_rate_id"].'" />'.$aos["area_name"].'</label>';
                        }
                    }
                    
                }
            }
            $smarty->assign('rate_list_html', $rate_list_html);

            $smarty->assign('ur_here',$_LANG['admin_add']);

            $smarty->assign('suppliers_id', $suppliers_id);

            $smarty->assign('form_act', 'privilege');
            $smarty->assign('form_action', 'insert');

            $smarty->assign('action', $_REQUEST['action']);
            $smarty->display('suppliers_privilege_info.htm');

        }
        elseif ($_REQUEST['action'] == 'edit')
        {   
            /* 取得供货商信息 */
            $id = $_REQUEST['id'];
            $sql = "SELECT * FROM " . $ecs->table('suppliers_user') . " WHERE id = '$id'";
            $suppliers_manager = $db->getRow($sql);

            if (count($suppliers_manager) <= 0)
            {
                sys_msg('suppliers_manager does not exist');
            }

            $smarty->assign('suppliers_manager', $suppliers_manager);
            
            $suppliers_id = $_REQUEST['suppliers_id'];

            $sql = "SELECT rate_list FROM " . $ecs->table('suppliers') . " WHERE suppliers_id = '$suppliers_id'";
            $rate_list = $db->getOne($sql);

            $rate_list_html = '';

            if($rate_list)
            {
                $areaname_online_suppliers = area_exchange_rate_list();

                $rate_list = explode(',', $rate_list);

                $rate_suppliers_array = explode(',',$suppliers_manager['rate_list']);

                $rate_list_array = array();
            
                //获取该商品供应的全部地区
                foreach ($rate_list as $key=>$value)
                {
                    foreach ($areaname_online_suppliers as $k=>$v)
                    {
                        if($v['area_exchange_rate_id'] == $value)
                        {
                            $a['v_name'] = $v['area_name'];
                            $a['v_value'] = $value;
                            $a['v_check'] = 0;
                            array_push($rate_list_array ,$a);
                        }
                    }
                }

                foreach ($rate_suppliers_array as $key2 => $value2) 
                {
                    foreach ($rate_list_array as $k2=>$v2)
                    {
                        if($v2['v_value'] == $value2)
                        {
                            $rate_list_array[$k2]['v_check'] = 1;
                        }
                    }
                }

                //拼接html
                foreach ($rate_list_array as $key3 => $value3) 
                {
                    if($value3['v_check'] == 1)
                    {
                        $rate_list_html .= '<label><input type="checkbox" name="rate_list[]" checked="true" value="'.$value3["v_value"].'" />'.$value3["v_name"].'</label>';
                    }
                    else
                    {
                        $rate_list_html .= '<label><input type="checkbox" name="rate_list[]" value="'.$value3["v_value"].'" />'.$value3["v_name"].'</label>';
                    }   
                }
            }
            $smarty->assign('rate_list_html', $rate_list_html);

            $smarty->assign('ur_here', $_LANG['admin_edit']);   

            $smarty->assign('suppliers_id', $suppliers_id);      

            $smarty->assign('form_act', 'privilege');
            $smarty->assign('form_action', 'update');

            $smarty->assign('action', $_REQUEST['action']);
            $smarty->display('suppliers_privilege_info.htm');
        }
        elseif($_REQUEST['action'] == 'insert')
        {  
            /* 判断管理员是否已经存在 */
            if (!empty($_POST['user_name']))
            {
                $is_only = $exc->is_only('user_name', stripslashes($_POST['user_name']));

                if (!$is_only)
                {
                    sys_msg(sprintf($_LANG['user_name_exist'], stripslashes($_POST['user_name'])), 1);
                }
            }

            /* Email地址是否有重复 */
            if (!empty($_POST['email']))
            {
                $is_only = $exc->is_only('email', stripslashes($_POST['email']));

                if (!$is_only)
                {
                    sys_msg(sprintf($_LANG['email_exist'], stripslashes($_POST['email'])), 1);
                }
            }
        
            $password  = md5($_POST['password']);
            $tel  =  $_POST['tel'];
            $rate_list = isset($_POST['rate_list']) ? implode(',', $_POST['rate_list']) : '';
            $suppliers_id = isset($_POST['suppliers_id']) ? trim($_POST['suppliers_id']) : 0;

            
            for ($x=1; $x!=0; $x++) {
            	$Access_code = randStr();//要判斷是否重複
            	$sql = "select count(*) from ".$ecs->table('admin_user')." where Access_code='".$Access_code."'";
            	$p = $db->getOne($sql);
            	
            	if($p==0)
            	{
            		$x=0;
            		break;
            	}
            	
            }
            
            
            $sql = "INSERT INTO ".$ecs->table('admin_user')." (user_name, password, email, Phone, areaid,Account_type,Access_code) ".
            		"VALUES ('".trim($_POST['user_name'])."','$password', '".trim($_POST['email'])."', '".trim($_POST['tel'])."',0,1,'$Access_code')";
            
            $db->query($sql);
            $new_admin = $db->insert_id();

            $sql = "INSERT INTO ".$ecs->table('suppliers_user')." (user_name, password, email, tel, rate_list, suppliers_id,a_id,Access_code) ".
                   "VALUES ('".trim($_POST['user_name'])."','$password', '".trim($_POST['email'])."', '".trim($_POST['tel'])."', '$rate_list','$suppliers_id','$new_admin','$Access_code')";

            $db->query($sql);

            /* 提示信息 */
            $links[] = array('href' => 'suppliers.php?act=edit&id='.$_POST['suppliers_id'], 'text' => $_LANG['back_edit_suppliers']);
            sys_msg($_LANG['admin_add_success'], 0, $links);

            /* 记录管理员操作 */
            admin_log($_SESSION['user_name'], 'add', 'suppliers_privilege');
        }
        elseif($_REQUEST['action'] == 'update')
        {
            /* 变量初始化 */
            $admin_id    = !empty($_REQUEST['id'])        ? intval($_REQUEST['id'])      : 0;
            $admin_name  = !empty($_REQUEST['user_name']) ? trim($_REQUEST['user_name']) : '';
            $admin_email = !empty($_REQUEST['email'])     ? trim($_REQUEST['email'])     : '';
            $admin_tel= !empty($_REQUEST['tel'])     ? trim($_REQUEST['tel'])     : '';
            $ec_salt=rand(1,9999);
            $password = !empty($_POST['new_password']) ? ", password = '".md5(md5($_POST['new_password']).$ec_salt)."'"    : '';
            $rate_list = isset($_POST['rate_list']) ? implode(',', $_POST['rate_list']) : '';
            
            /* 判断管理员是否已经存在 */
            if (!empty($admin_name))
            {
                $is_only = $exc->num('user_name', $admin_name, $admin_id);
                if ($is_only == 1)
                {
                    sys_msg(sprintf($_LANG['user_name_exist'], stripslashes($admin_name)), 1);
                }
            }

            /* Email地址是否有重复 */
            if (!empty($admin_email))
            {
                $is_only = $exc->num('email', $admin_email, $admin_id);

                if ($is_only == 1)
                {
                    sys_msg(sprintf($_LANG['email_exist'], stripslashes($admin_email)), 1);
                }
            }

            //如果要修改密码
            $pwd_modified = false;

            if (!empty($_POST['new_password']))
            {
                /* 查询旧密码并与输入的旧密码比较是否相同 */
                $sql = "SELECT password FROM ".$ecs->table('suppliers_user')." WHERE id = '$admin_id'";
                $old_password = $db->getOne($sql);
                $sql ="SELECT ec_salt FROM ".$ecs->table('suppliers_user')." WHERE id = '$admin_id'";
                $old_ec_salt= $db->getOne($sql);
                if(empty($old_ec_salt))
                {
                    $old_ec_password=md5($_POST['old_password']);
                }
                else
                {
                    $old_ec_password=md5(md5($_POST['old_password']).$old_ec_salt);
                }
                if ($old_password <> $old_ec_password)
                {
                   $link[] = array('text' => $_LANG['go_back'], 'href'=>'javascript:history.back(-1)');
                   sys_msg($_LANG['pwd_error'], 0, $link);
                }

                /* 比较新密码和确认密码是否相同 */
                if ($_POST['new_password'] <> $_POST['pwd_confirm'])
                {
                   $link[] = array('text' => $_LANG['go_back'], 'href'=>'javascript:history.back(-1)');
                   sys_msg($_LANG['js_languages']['password_error'], 0, $link);
                }
                else
                {
                    $pwd_modified = true;
                }
            }

            //更新管理员信息
            if($pwd_modified)
            {
                $sql = "UPDATE " .$ecs->table('suppliers_user'). " SET ".
                       "user_name = '$admin_name', ".
                       "email = '$admin_email', ".
                       "tel = '$admin_tel', ".
                       "rate_list = '$rate_list', ".
                       "ec_salt = '$ec_salt' ".
                       $password.
                       "WHERE id = '$admin_id'";
            }
            else
            {
                $sql = "UPDATE " .$ecs->table('suppliers_user'). " SET ".
                       "user_name = '$admin_name', ".
                       "tel = '$admin_tel', ".
                       "rate_list = '$rate_list', ".
                       "email = '$admin_email' ".
                       "WHERE id = '$admin_id'";
            }

            $db->query($sql);
            /* 记录管理员操作 */
            admin_log($_SESSION['user_name'], 'edit', 'privilege_manager');

            $links[] = array('href' => 'suppliers.php?act=edit&id='.$_POST['suppliers_id'], 'text' => $_LANG['back_edit_suppliers']);
            sys_msg($_LANG['admin_edit_success'], 0, $links);
        }
    }
}


/**
 *  获取供应商列表信息
 *
 * @access  public
 * @param
 *
 * @return void
 */
function suppliers_list()
{
    $result = get_filter();
    if ($result === false)
    {
        $aiax = isset($_GET['is_ajax']) ? $_GET['is_ajax'] : 0;

        /* 过滤信息 */
        $filter['sort_by'] = empty($_REQUEST['sort_by']) ? 'suppliers_id' : trim($_REQUEST['sort_by']);
        $filter['sort_order'] = empty($_REQUEST['sort_order']) ? 'ASC' : trim($_REQUEST['sort_order']);
        $filter['keyword']    = empty($_REQUEST['keyword']) ? '' : trim($_REQUEST['keyword']);

        $where = 'WHERE 1 ';

        /* 分页大小 */
        $filter['page'] = empty($_REQUEST['page']) || (intval($_REQUEST['page']) <= 0) ? 1 : intval($_REQUEST['page']);

        if (isset($_REQUEST['page_size']) && intval($_REQUEST['page_size']) > 0)
        {
            $filter['page_size'] = intval($_REQUEST['page_size']);
        }
        elseif (isset($_COOKIE['ECSCP']['page_size']) && intval($_COOKIE['ECSCP']['page_size']) > 0)
        {
            $filter['page_size'] = intval($_COOKIE['ECSCP']['page_size']);
        }
        else
        {
            $filter['page_size'] = 15;
        }

        if (isset($_REQUEST['is_ajax']) && $_REQUEST['is_ajax'] == 1)
        {
            $filter['keyword'] = json_str_iconv($filter['keyword']);
        }

        if (!empty($filter['keyword']))
        {
            $where .= " AND suppliers_name LIKE '%" . mysql_like_quote($filter['keyword']) . "%' ";
        }

        /* 记录总数 */
        $sql = "SELECT COUNT(*) FROM " . $GLOBALS['ecs']->table('suppliers') . $where;
        $filter['record_count']   = $GLOBALS['db']->getOne($sql);
        $filter['page_count']     = $filter['record_count'] > 0 ? ceil($filter['record_count'] / $filter['page_size']) : 1;

        /* 查询 */
        $sql = "SELECT suppliers_id, suppliers_name,suppliers_name_en, suppliers_desc,suppliers_desc_en, is_check, cy_vip
                FROM " . $GLOBALS['ecs']->table("suppliers") . "
                $where
                ORDER BY " . $filter['sort_by'] . " " . $filter['sort_order']. "
                LIMIT " . ($filter['page'] - 1) * $filter['page_size'] . ", " . $filter['page_size'] . " ";

        set_filter($filter, $sql);
    }
    else
    {
        $sql    = $result['sql'];
        $filter = $result['filter'];
    }

    $row = $GLOBALS['db']->getAll($sql);

    $arr = array('result' => $row, 'filter' => $filter, 'page_count' => $filter['page_count'], 'record_count' => $filter['record_count']);

    return $arr;
}

/**
 *  更新供应商会员价格
 *
 */
function update_user_price($suppliers_id,$new,$old=''){
    $sql = "select * from ".$GLOBALS['ecs']->table('goods')." where suppliers_id=".$suppliers_id;
    $goods_list = $GLOBALS['db']->getAll($sql);
    $sql = "select area_exchange_rate_id from ".$GLOBALS['ecs']->table('area_exchange_rate');
    $rateid_list = $GLOBALS['db']->getAll($sql);
    if(empty($old)){
        foreach($goods_list as $value){
                $can_rank_list = explode(',', $new);
                foreach ($can_rank_list as $ck=>$cv)
                {
                    foreach ($rateid_list as $rk=>$rv)
                    {
                        //更新价格
                        $sql = "update ".$GLOBALS['ecs']->table('price_area')." set price=(select price from ( SELECT price FROM ".$GLOBALS['ecs']->table('price_area').
                            " where goods_id=".$value['goods_id']." and price_type='shop_price' and areaid=0 and areaid_rate=".$rv['area_exchange_rate_id']." limit 1) as temtable )"
                            ." where goods_id=".$value['goods_id']." and price_type='user_price'  and areaid_rate=".$rv['area_exchange_rate_id']." and hd_id=".$cv;
                        $GLOBALS['db']->query($sql);
                    }
                }
        }

    }else{//更新
        $new_list = explode(',', $new);
        $old_list = explode(',', $old);

        $l=array_intersect($new_list,$old_list);

        $l_new = array_diff($new_list,$l);
        $l_old = array_diff($old_list,$l);

        foreach($goods_list as $value){
            foreach ($l_new as $ck=>$cv)
            {
                foreach ($rateid_list as $rk=>$rv)
                {
                    //更新价格
                    $sql = "update ".$GLOBALS['ecs']->table('price_area')." set price=(select price from ( SELECT price FROM ".$GLOBALS['ecs']->table('price_area').
                        " where goods_id=".$value['goods_id']." and price_type='shop_price' and areaid=0 and areaid_rate=".$rv['area_exchange_rate_id']." limit 1) as temtable )"
                        ." where goods_id=".$value['goods_id']." and price_type='user_price'  and areaid_rate=".$rv['area_exchange_rate_id']." and hd_id=".$cv;
                    $GLOBALS['db']->query($sql);
                }
            }
        }

        foreach($goods_list as $value){
            foreach ($l_old as $ck=>$cv)
            {
                foreach ($rateid_list as $rk=>$rv)
                {
                    //更新价格
                    $sql = "update ".$GLOBALS['ecs']->table('price_area')." set price=-1"
                        ." where goods_id=".$value['goods_id']." and price_type='user_price'  and areaid_rate=".$rv['area_exchange_rate_id']." and hd_id=".$cv;
                    $GLOBALS['db']->query($sql);
                }
            }
        }
    }
}
//随机产生六位数密码Begin
function randStr($len=6,$format='ALL') {
	switch($format) {
		case 'ALL':
			$chars='ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789-@#~'; break;
		case 'CHAR':
			$chars='ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz-@#~'; break;
		case 'NUMBER':
			$chars='0123456789'; break;
		default :
			$chars='ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789-@#~';
			break;
	}
	mt_srand((double)microtime()*1000000*getmypid());
	$password="";
	while(strlen($password)<$len)
		$password.=substr($chars,(mt_rand()%strlen($chars)),1);
	return $password;
}
?>