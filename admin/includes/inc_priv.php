<?php

/**
 * ECSHOP 权限对照表
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: sunxiaodong $
 * $Id: inc_priv.php 15503 2008-12-24 09:22:45Z sunxiaodong $
*/

if (!defined('IN_ECS'))
{
    die('Hacking attempt');
}

//商品管理权限
    $purview['01_goods_list']        = array('goods_manage', 'remove_back');
    $purview['01_goods_rate']        = '01_goods_rate';
    $purview['01_goods_list_kc']         = 'goods_list_kc';
	$purview['02_goods_bodymes_tt']         = '02_goods_bodymes_tt';
	$purview['02_goods_bodymes_tag']         = '02_goods_bodymes_tag';
	$purview['02_goods_bodymes_alt']         = '02_goods_bodymes_alt';
	$purview['01_goods_list_tt']         = '01_goods_list_tt';
    $purview['02_goods_area_list']         = '02_goods_area_list';
    $purview['02_goods_add']         = 'goods_manage';
    $purview['03_category_list']     = array('cat_manage', 'cat_drop');   //分类添加、分类转移和删除
    $purview['05_comment_manage']    = 'comment_priv';
    $purview['03_goods_area']    = '03_goods_area';
    $purview['06_goods_brand_list']  = 'brand_manage';
    $purview['08_goods_type']        = 'attr_manage';   //商品属性
    $purview['garment_size_guide']   = 'goods_manage';
    $purview['garment_size_guide_goods'] = 'goods_manage';
    $purview['nested_size_goods_type'] = 'goods_manage';
    $purview['goods_nested_size'] = 'goods_manage';
    $purview['goods_type_convert'] = 'goods_manage';
    $purview['08_goods_type_search']        = 'attr_manage';   //商品属性
	
	$purview['08_goods_type_shuru']        = 'attr_manage';   //商品属性
	$purview['08_goods_type_bj']        = 'attr_manage';   //商品属性
    $purview['11_goods_trash']       = array('goods_manage', 'remove_back');
    $purview['12_batch_pic']         = 'picture_batch';
    $purview['13_batch_add']         = 'goods_batch';
    $purview['14_goods_export']      = 'goods_export';
    $purview['15_batch_edit']        = 'goods_batch';
    $purview['16_goods_script']      = 'gen_goods_script';
    $purview['17_tag_manage']        = 'tag_manage';
    $purview['50_virtual_card_list'] = 'virualcard';
    $purview['51_virtual_card_add']  = 'virualcard';
    $purview['52_virtual_card_change'] = 'virualcard';
    $purview['goods_auto']           = 'goods_auto';
    $purview['collection']			 = 'collection';
	$purview['user_cart_list']			 = 'user_cart_list';
    //$purview['collection111']			 = 'collection111';
    $purview['pdf'] = 'pdf';
    $purview['kfsj'] = 'kfsj';
    $purview['xmtc'] = 'xmtc';

//促销管理权限
    $purview['02_snatch_list']       = 'snatch_manage';
    //$purview['02_cuprice_list']       = 'price_manage1';
    //$purview['02_shuprice_list']       = 'price_manage';
    $purview['04_bonustype_list']    = 'bonus_manage';
    $purview['06_pack_list']         = 'pack';
    $purview['07_card_list']         = 'card_manage';
    $purview['08_group_buy']         = 'group_by';
    $purview['09_topic']             = 'topic_manage';
    $purview['10_auction']           = 'auction';
    $purview['12_favourable']        = 'favourable';
    $purview['13_wholesale']         = 'whole_sale';
    $purview['14_package_list']      = 'package_manage';
//  $purview['02_snatch_list']       = 'gift_manage';  //赠品管理
    $purview['15_exchange_goods']    = 'exchange_goods';  //赠品管理

//文章管理权限
    $purview['02_articlecat_list']   = 'article_cat';
    $purview['03_article_list']      = 'article_manage';
	$purview['comment_article'] = 'comment_article_manage'; // 关联权限项
    $purview['article_auto']         = 'article_auto';
    $purview['vote_list']            = 'vote_priv';
    $purview['incollection'] = 'incollection';
    $purview['cashier_list'] = 'cashier_list';
    $purview['ruku_list'] = 'ruku_list';
   // $purview['collection'] = 'collection';
    $purview['old_message'] = 'old_message';
    $purview['old_message_list'] = 'old_message_list';
    
    $purview['indent'] = 'indent';
    $purview['indent_log'] = 'indent_log';
    $purview['linsikucun'] = 'linsikucun';
    $purview['linsikucun_w'] = 'linsikucun_w';
    $purview['linsikucun_log'] = 'linsikucun_log';
    $purview['yichang_order'] = 'yichang_order';
    $purview['yichang_ruku'] = 'yichang_ruku';
    
    
//会员管理权限
    $purview['03_users_list']        = 'users_manage';
    $purview['04_users_add']         = 'users_manage';
    $purview['05_user_rank_list']    = 'user_rank';
    $purview['05_user_rankdl_list']    = 'user_rankdl';
    $purview['09_user_account']      = 'surplus_manage';
    $purview['06_list_integrate']    = 'integrate_users';
    $purview['08_unreply_msg']       = 'feedback_priv';
	$purview['07_search_keywords']       = 'search_priv';
    $purview['10_user_account_manage'] = 'account_manage';

//权限管理
    $purview['area_list']          = 'area_list';
    $purview['area_rate_list']          = 'area_rate_list';
    $purview['admin_logs']           = array('logs_manage', 'logs_drop');
    $purview['admin_list']           = array('admin_manage', 'admin_drop', 'allot_priv');
    $purview['agency_list']          = 'agency_manage';
    $purview['express']          = 'express';
    $purview['suppliers_list']          = 'suppliers_manage'; // 供货商
    $purview['country_list']          = 'country_manage'; // 国家
    $purview['admin_role']             = 'role_manage';

//商店设置权限
    $purview['01_shop_config']       = 'shop_config';
    $purview['01_templates_config']       = 'templates_config';
    $purview['shop_authorized']       = 'shop_authorized';
    $purview['shp_webcollect']            = 'webcollect_manage';
    $purview['02_payment_list']      = 'payment';
    $purview['03_shipping_list']     = array('ship_manage','shiparea_manage');
    $purview['04_mail_settings']     = 'shop_config';
    $purview['05_area_list']         = 'area_manage';
    $purview['07_cron_schcron']      = 'cron';
    $purview['08_friendlink_list']   = 'friendlink';
    $purview['sitemap']              = 'sitemap';
    $purview['check_file_priv']      = 'file_priv';
    $purview['captcha_manage']       = 'shop_config';
    $purview['file_check']           = 'file_check';
    $purview['navigator']            = 'navigator';
    $purview['flashplay']            = 'flash_manage';
    $purview['ucenter_setup']        = 'integrate_users';
    $purview['021_reg_fields']       = 'reg_fields';
    $purview['04_currency_list']       = 'currency_list';
    $purview['fbwebsite']            = 'fbwebsite';
    $purview['website']              = 'website';

//广告管理
    $purview['z_clicks_stats']       = 'ad_manage';
    $purview['ad_position']          = 'ad_manage';
    $purview['ad_list']              = 'ad_manage';

	 $purview['ad_keywords']          = 'ad_keywords';

//订单管理权限
    $purview['02_order_list']        = 'order_view';
	$purview['03_order_list']        = 'order_view';
    $purview['03_order_query']       = 'order_view';
    $purview['04_merge_order']       = 'order_os_edit';
    $purview['05_edit_order_print']  = 'order_os_edit';
    $purview['06_undispose_booking'] = 'booking';
    $purview['08_add_order']         = 'order_edit';
    $purview['09_delivery_order']    = 'delivery_view';
    $purview['10_back_order']        = 'back_view';
    $purview['11_order_list']        = 'order_view';

//报表统计权限
    $purview['flow_stats']           = 'client_flow_stats';
    $purview['report_guest']         = 'client_flow_stats';
    $purview['report_users']         = 'client_flow_stats';
    $purview['visit_buy_per']        = 'client_flow_stats';
    $purview['searchengine_stats']   = 'client_flow_stats';
    $purview['report_order']         = 'sale_order_stats';
    $purview['report_sell']          = 'sale_order_stats';
    $purview['sale_list']            = 'sale_order_stats';
    $purview['sell_stats']           = 'sale_order_stats';


//模板管理
    $purview['02_template_select']   = 'template_select';
    $purview['03_template_setup']    = 'template_setup';
    $purview['04_template_library']  = 'library_manage';
    $purview['05_edit_languages']    = 'lang_edit';
    $purview['06_template_backup']   = 'backup_setting';
    $purview['mail_template_manage'] = 'mail_template';
    $purview['app_version'] = 'app_version';

//数据库管理
    $purview['02_db_manage']         = array('db_backup', 'db_renew');
    $purview['03_db_optimize']       = 'db_optimize';
    $purview['04_sql_query']         = 'sql_query';
    $purview['convert']              = 'convert';

//短信管理
    $purview['02_sms_my_info']       = 'my_info';
    $purview['03_sms_send']          = 'sms_send';
    $purview['04_sms_charge']        = 'sms_charge';
    $purview['05_sms_send_history']  = 'send_history';
    $purview['06_sms_charge_history']= 'charge_history';

//推荐管理
    $purview['affiliate']            = 'affiliate';
    $purview['affiliate_ck']         = 'affiliate_ck';
    $purview['affiliate_dl']         = 'affiliate_dl';

//邮件群发管理
    $purview['attention_list']       = 'attention_list';
    $purview['email_list']           = 'email_list';
    $purview['magazine_list']        = 'magazine_list';
    $purview['view_sendlist']        = 'view_sendlist';

?>