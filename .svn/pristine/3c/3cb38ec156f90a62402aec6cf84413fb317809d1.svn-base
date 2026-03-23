<?php

/**
 * ECSHOP 提交用户评论
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: liubo $
 * $Id: comment.php 17217 2011-01-19 06:29:08Z liubo $
*/

define('IN_ECS', true);

require('./init.php');
require_once(ROOT_PATH . 'includes/cls_json.php');


require_once(ROOT_PATH . 'includes/inc_constant.php');
require_once(ROOT_PATH . 'includes/cls_ecshop.php');
require_once(ROOT_PATH . 'includes/cls_error.php');
require_once(ROOT_PATH . 'includes/lib_time.php');
require_once(ROOT_PATH . 'includes/lib_base.php');
require_once(ROOT_PATH . 'includes/lib_common.php');
require_once(ROOT_PATH . 'includes/lib_main.php');
require_once(ROOT_PATH . 'includes/lib_insert.php');
require_once(ROOT_PATH . 'includes/lib_goods.php');
require_once(ROOT_PATH . 'includes/lib_article.php');
$json = new JSON;

$act = $_REQUEST['act'];

if($act == 'list'){

    $pagers = empty($_REQUEST['page'])? 1 : $_REQUEST['page'];
    $id = $_REQUEST['goods_id'];
    $cmt = assign_comment($id, 0,$pagers);

    //綜合評價
    $pager = $cmt['pager'];
    $rank = 0;
    foreach($cmt['comments'] as $v){
        $rank += intval($v['rank']);
    }
    if(intval($pager['record_count'])){
        $count =  round($rank/intval($pager['record_count']));
        $comment_count = comment_rank(round($rank/intval($pager['record_count'])));
    }else{
        $count = 0;
        $comment_count = comment_rank(0);
    }
    $comm = array();
    foreach($cmt['comments'] as $v){
        $comm[]=$v;
    }

    $result['comments'] = $comm;
    $result['pager'] = $cmt['pager'];
    $result['count'] = $count;
    exit(json_encode($result));
}

else if($act == 'add'){
    $result = array('error' => 0, 'message' => '');
    $cmt  = $json->decode($_REQUEST['cmt']);
    $cmt->page = 1;
    $cmt->id   = !empty($cmt->id)   ? intval($cmt->id) : 0;
    $cmt->type = !empty($cmt->type) ? intval($cmt->type) : 0;

    if (empty($cmt) || !isset($cmt->type) || !isset($cmt->id))
    {
        $result['error']   = 1;
        $result['message'] =1;
    }
    elseif (!is_email($cmt->email))
    {
        $result['error']   = 1;
        $result['message'] =2;
    }
    else
    {
        if ((intval($_CFG['captcha']) & CAPTCHA_COMMENT) && gd_version() < 0)
        {
            /* 检查验证码 */
            include_once('includes/cls_captcha.php');

            $validator = new captcha();
            if (!$validator->check_word($cmt->captcha))
            {
                $result['error']   = 1;
                $result['message'] = 3;
            }
            else
            {
                $factor = intval($_CFG['comment_factor']);
                if ($cmt->type == 0 && $factor > 0)
                {
                    /* 只有商品才检查评论条件 */
                    switch ($factor)
                    {
                        case COMMENT_LOGIN :
                            if ($_SESSION['user_id'] == 0)
                            {
                                $result['error']   = 1;
                                $result['message'] = 4;
                            }
                            break;

                        case COMMENT_CUSTOM :
                            if ($_SESSION['user_id'] > 0)
                            {
                                $sql = "SELECT o.order_id FROM " . $ecs->table('order_info') . " AS o ".
                                    " WHERE user_id = '" . $_SESSION['user_id'] . "'".
                                    " AND (o.order_status = '" . OS_CONFIRMED . "' or o.order_status = '" . OS_SPLITED . "') ".
                                    " AND (o.pay_status = '" . PS_PAYED . "' OR o.pay_status = '" . PS_PAYING . "') ".
                                    " AND (o.shipping_status = '" . SS_SHIPPED . "' OR o.shipping_status = '" . SS_RECEIVED . "') ".
                                    " LIMIT 1";


                                $tmp = $db->getOne($sql);
                                if (empty($tmp))
                                {
                                    $result['error']   = 1;
                                    $result['message'] = 5;
                                }
                            }
                            else
                            {
                                $result['error'] = 1;
                                $result['message'] = 6;
                            }
                            break;
                        case COMMENT_BOUGHT :
                            if ($_SESSION['user_id'] > 0)
                            {
                                $sql = "SELECT o.order_id".
                                    " FROM " . $ecs->table('order_info'). " AS o, ".
                                    $ecs->table('order_goods') . " AS og ".
                                    " WHERE o.order_id = og.order_id".
                                    " AND o.user_id = '" . $_SESSION['user_id'] . "'".
                                    " AND og.goods_id = '" . $cmt->id . "'".
                                    " AND (o.order_status = '" . OS_CONFIRMED . "' or o.order_status = '" . OS_SPLITED . "') ".
                                    " AND (o.pay_status = '" . PS_PAYED . "' OR o.pay_status = '" . PS_PAYING . "') ".
                                    " AND (o.shipping_status = '" . SS_SHIPPED . "' OR o.shipping_status = '" . SS_RECEIVED . "') ".
                                    " LIMIT 1";
                                $tmp = $db->getOne($sql);
                                if (empty($tmp))
                                {
                                    $result['error']   = 1;
                                    $result['message'] =7;
                                }
                            }
                            else
                            {
                                $result['error']   = 1;
                                $result['message'] = 8;
                            }
                    }
                }

                /* 无错误就保存留言 */
                if (empty($result['error']))
                {
                    add_comment($cmt);
                }
            }
        }
        else
        {
            /* 没有验证码时，用时间来限制机器人发帖或恶意发评论 */
            if (!isset($_SESSION['send_time']))
            {
                $_SESSION['send_time'] = 0;
            }

            $cur_time = gmtime();
            if (($cur_time - $_SESSION['send_time']) < 30) // 小于30秒禁止发评论
            {
                $result['error']   = 1;
                $result['message'] = 9;
            }
            else
            {
                $factor = intval($_CFG['comment_factor']);
                if ($cmt->type == 0 && $factor > 0)
                {
                    /* 只有商品才检查评论条件 */
                    switch ($factor)
                    {
                        case COMMENT_LOGIN :
                            if ($_SESSION['user_id'] == 0)
                            {
                                $result['error']   = 1;
                                $result['message'] = 11;
                            }
                            break;

                        case COMMENT_CUSTOM :
                            if ($_SESSION['user_id'] > 0)
                            {
                                $sql = "SELECT o.order_id FROM " . $ecs->table('order_info') . " AS o ".
                                    " WHERE user_id = '" . $_SESSION['user_id'] . "'".
                                    " AND (o.order_status = '" . OS_CONFIRMED . "' or o.order_status = '" . OS_SPLITED . "') ".
                                    " AND (o.pay_status = '" . PS_PAYED . "' OR o.pay_status = '" . PS_PAYING . "') ".
                                    " AND (o.shipping_status = '" . SS_SHIPPED . "' OR o.shipping_status = '" . SS_RECEIVED . "') ".
                                    " LIMIT 1";


                                $tmp = $db->getOne($sql);
                                if (empty($tmp))
                                {
                                    $result['error']   = 1;
                                    $result['message'] = 12;
                                }
                            }
                            else
                            {
                                $result['error'] = 1;
                                $result['message'] = 13;
                            }
                            break;

                        case COMMENT_BOUGHT :
                            if ($_SESSION['user_id'] > 0)
                            {
                                $sql = "SELECT o.order_id".
                                    " FROM " . $ecs->table('order_info'). " AS o, ".
                                    $ecs->table('order_goods') . " AS og ".
                                    " WHERE o.order_id = og.order_id".
                                    " AND o.user_id = '" . $_SESSION['user_id'] . "'".
                                    " AND og.goods_id = '" . $cmt->id . "'".
                                    " AND (o.order_status = '" . OS_CONFIRMED . "' or o.order_status = '" . OS_SPLITED . "') ".
                                    " AND (o.pay_status = '" . PS_PAYED . "' OR o.pay_status = '" . PS_PAYING . "') ".
                                    " AND (o.shipping_status = '" . SS_SHIPPED . "' OR o.shipping_status = '" . SS_RECEIVED . "') ".
                                    " LIMIT 1";
                                $tmp = $db->getOne($sql);
                                if (empty($tmp))
                                {
                                    $result['error']   = 1;
                                    $result['message'] = 14;
                                }
                            }
                            else
                            {
                                $result['error']   = 1;
                                $result['message'] = 15;
                            }
                    }
                }
                /* 无错误就保存留言 */
                if (empty($result['error']))
                {
                    add_comment($cmt);
                    $_SESSION['send_time'] = $cur_time;
                }
            }
        }
    }

    exit(json_encode($result));
}

/**
 * 添加评论内容
 *
 * @access  public
 * @param   object  $cmt
 * @return  void
 */
function add_comment($cmt)
{
    /* 评论是否需要审核 */
    $status = 1 - $GLOBALS['_CFG']['comment_check'];

    $user_id = empty($_SESSION['user_id']) ? 0 : $_SESSION['user_id'];
    $email = empty($cmt->email) ? $_SESSION['email'] : trim($cmt->email);
    $user_name = empty($cmt->username) ? $_SESSION['user_name'] : trim($cmt->username);
    $email = htmlspecialchars($email);
    $user_name = htmlspecialchars($user_name);

    /* 保存评论内容 */
    $sql = "INSERT INTO " .$GLOBALS['ecs']->table('comment') .
           "(comment_type, id_value, email, user_name, content, comment_rank, add_time, ip_address, status, parent_id, user_id) VALUES " .
           "('" .$cmt->type. "', '" .$cmt->id. "', '$email', '$user_name', '" .$cmt->content."', '".$cmt->rank."', ".gmtime().", '".real_ip()."', '$status', '0', '$user_id')";

    $result = $GLOBALS['db']->query($sql);
    /*if ($status > 0)
    {
        add_feed($GLOBALS['db']->insert_id(), COMMENT_GOODS);
    }*/
    return $result;
}

?>