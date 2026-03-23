<!-- $Id: goods_list.htm 17126 2010-04-23 10:30:26Z liuhui $ -->
<style type="text/css">
<!--
.thumbnail span{position:relative;z-index:0;}
.thumbnail:hover{background-color:transparent;z-index:50;}
.thumbnail span{}
.thumbnail span img{border-width:0;padding:2px;position:absolute;background-color:#FFFFE0;left:-1000px;border:1px dashed gray;visibility:hidden;color:#000;text-decoration:none;padding:5px;  width: 300px;height: 300px;}
.thumbnail:hover img{visibility:visible;top:-30px;left:0px;}
p{margin-top:200px}
-->
</style>

<?php if ($this->_var['full_page']): ?>
<?php  echo $this->fetch("pageheader.htm"); ?>
<script type="text/javascript" src="/../js/utils.js"></script>
<script type="text/javascript" src="/admin/js/validator.js"></script>
<script type="text/javascript" src="/admin/js/listtable.js"></script>
<script type="text/javascript" src="/admin/js/selectzone.js"></script>
<script type="text/javascript" src="/admin/js/colorselector.js"></script>

<script type="text/javascript" src="../js/calendar.php?lang=<?php echo $this->_var['cfg_lang']; ?>"></script>
<link href="../js/calendar/calendar.css" rel="stylesheet" type="text/css" />

<!-- 商品搜索 -->
<?php  echo $this->fetch("goods_search.htm"); ?><input type="button" value="检查商品价格超过4%" class="button" onclick="insert_pro(1);" />
<input type="button" value="检查商品价格超过4%" class="button" onclick="insert_pro1(1);" style="display:none"/>
<input type="button" value="一次性销售统一设置" class="button" onclick="insert_pro4(1);"style="display:none"  />
<input type="button" value="更新线上线下专卖" class="button" onclick="update_online_sale();" />
<input type="button"  value="檢查一次性銷售" class="button" onclick="update_product_sale_show_set();" />
<!-- 商品列表 -->
<form method="post" action="" name="listForm" onsubmit="return confirmSubmit(this)">
  <!-- start goods list -->
  <div class="list-div" id="listDiv">
<?php endif; ?>
<table cellpadding="3" cellspacing="1">
  <tr>
    <th>
      <input onclick='listTable.selectAll(this, "checkboxes")' type="checkbox" />
      <a href="javascript:listTable.sort('goods_id'); "><?php echo $this->_var['lang']['record_id']; ?></a><?php echo $this->_var['sort_goods_id']; ?>
    </th>
    <th><a href="javascript:listTable.sort('goods_name'); "><?php echo $this->_var['lang']['goods_name']; ?> </a><?php echo $this->_var['sort_goods_name']; ?> </th>
    <th><a href="javascript:listTable.sort('goods_sn'); "><?php echo $this->_var['lang']['goods_sn']; ?></a><?php echo $this->_var['sort_goods_sn']; ?></th>
    <th><a href="javascript:listTable.sort('shop_price'); "><?php echo $this->_var['lang']['shop_price']; ?></a><?php echo $this->_var['sort_shop_price']; ?></th>
    <th>促銷</th>
    <th><a href="javascript:listTable.sort('is_on_sale'); "><?php echo $this->_var['lang']['is_on_sale']; ?></a><?php echo $this->_var['sort_is_on_sale']; ?></th>
    <th><a href="javascript:listTable.sort('is_best'); "><?php echo $this->_var['lang']['is_best']; ?></a><?php echo $this->_var['sort_is_best']; ?></th>
    <th><a href="javascript:listTable.sort('is_new'); "><?php echo $this->_var['lang']['is_new']; ?></a><?php echo $this->_var['sort_is_new']; ?></th>
    <th><a href="javascript:listTable.sort('is_hot'); "><?php echo $this->_var['lang']['is_hot']; ?></a><?php echo $this->_var['sort_is_hot']; ?></th>
    <th><a href="javascript:listTable.sort('is_shipping'); ">免運費</a><?php echo $this->_var['sort_is_shipping']; ?></th>
    <th><a href="javascript:listTable.sort('online_sale_z'); ">網上專賣</a><?php echo $this->_var['sort_is_online_sale_z']; ?></th>
    <th><a href="javascript:listTable.sort('zb_goods'); ">直播商品</a><?php echo $this->_var['sort_is_zb_goods']; ?></th>
	<th><a href="javascript:listTable.sort('zhibokucun'); ">直播商品庫存</a><br/>
	批量修改該貨品庫存
	</th>
    <th><a href="javascript:listTable.sort('bcyzk'); ">不參與折扣活動</a><?php echo $this->_var['sort_bcyzk']; ?></th>
    <th><a href="javascript:listTable.sort('sort_order'); "><?php echo $this->_var['lang']['sort_order']; ?></a><?php echo $this->_var['sort_sort_order']; ?></th>
    <?php if ($this->_var['use_storage']): ?>
    <th><a href="javascript:listTable.sort('goods_number'); "><?php echo $this->_var['lang']['goods_number']; ?> </a><?php echo $this->_var['sort_goods_number']; ?></th>
    <th>独立库存 </th>
    <?php endif; ?>
    <th><?php echo $this->_var['lang']['handler']; ?></th>
  <tr>
  <?php $_from = $this->_var['goods_list']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'goods');if (count($_from)):
    foreach ($_from AS $this->_var['goods']):
?>
  <tr>
    <td><input type="checkbox" name="checkboxes[]" value="<?php echo $this->_var['goods']['goods_id']; ?>" id="checkboxes"/><?php echo $this->_var['goods']['goods_id']; ?></td>
    <td class="first-cell" style="<?php if ($this->_var['goods']['is_promote']): ?>color:red;<?php endif; ?>"><span onclick="listTable.edit(this, 'edit_goods_name', <?php echo $this->_var['goods']['goods_id']; ?>)">
    <a class="thumbnail" href="#"><?php echo htmlspecialchars($this->_var['goods']['goods_name']); ?> 
    <span><img <?php if ($this->_var['goods']['goods_thumb1']): ?>src="<?php echo $this->_var['goods']['goods_thumb']; ?>"<?php else: ?>src="../<?php echo $this->_var['goods']['goods_thumb']; ?>"<?php endif; ?>  /></span></a></span></td>
    <td><span onclick="listTable.edit(this, 'edit_goods_sn', <?php echo $this->_var['goods']['goods_id']; ?>)"><?php echo $this->_var['goods']['goods_sn']; ?></span></td>
    <td align="right"><span onclick="listTable.edit(this, 'edit_goods_price', <?php echo $this->_var['goods']['goods_id']; ?>)"> <?php echo $this->_var['goods']['shop_price']; ?>

    </span></td>
    <td><?php echo $this->_var['goods']['is_promote_display']; ?></td>
    <td align="center"><img src="images/<?php if ($this->_var['goods']['is_on_sale']): ?>yes<?php else: ?>no<?php endif; ?>.gif" onclick="listTable.toggle(this, 'toggle_on_sale', <?php echo $this->_var['goods']['goods_id']; ?>)" /></td>
    <td align="center"><img src="images/<?php if ($this->_var['goods']['is_best']): ?>yes<?php else: ?>no<?php endif; ?>.gif" onclick="listTable.toggle(this, 'toggle_best', <?php echo $this->_var['goods']['goods_id']; ?>)" /></td>
    <td align="center"><img src="images/<?php if ($this->_var['goods']['is_new']): ?>yes<?php else: ?>no<?php endif; ?>.gif" onclick="listTable.toggle(this, 'toggle_new', <?php echo $this->_var['goods']['goods_id']; ?>)" /></td>
    <td align="center"><img src="images/<?php if ($this->_var['goods']['is_hot']): ?>yes<?php else: ?>no<?php endif; ?>.gif" onclick="listTable.toggle(this, 'toggle_hot', <?php echo $this->_var['goods']['goods_id']; ?>)" /></td>
    <td align="center"><img src="images/<?php if ($this->_var['goods']['is_shipping']): ?>yes<?php else: ?>no<?php endif; ?>.gif" onclick="listTable.toggle(this, 'toggle_shipping', <?php echo $this->_var['goods']['goods_id']; ?>)" /></td>
    <td align="center"><img src="images/<?php if ($this->_var['goods']['online_sale_z']): ?>yes<?php else: ?>no<?php endif; ?>.gif" onclick="listTable.toggle(this, 'toggle_online_sale_z', <?php echo $this->_var['goods']['goods_id']; ?>)" /></td>
    <td align="center"><img src="images/<?php if ($this->_var['goods']['zb_goods']): ?>yes<?php else: ?>no<?php endif; ?>.gif" onclick="listTable.toggle(this, 'toggle_zb_goods', <?php echo $this->_var['goods']['goods_id']; ?>)" /></td>
    <td align="center"><span onclick="listTable.edit(this, 'edit_zhibokucun', <?php echo $this->_var['goods']['goods_id']; ?>)"><?php echo $this->_var['goods']['zhibokucun']; ?></span></td>
	<td align="center"><img src="images/<?php if ($this->_var['goods']['bcyzk']): ?>yes<?php else: ?>no<?php endif; ?>.gif" onclick="listTable.toggle(this, 'toggle_bcyzk', <?php echo $this->_var['goods']['goods_id']; ?>)" /></td>
    <td align="center"> <span onclick="listTable.edit(this, 'edit_sort_order', <?php echo $this->_var['goods']['goods_id']; ?>)"><?php echo $this->_var['goods']['sort_order']; ?></span></td>
    <?php if ($this->_var['use_storage']): ?>
    <td align="right"><!--<span onclick="listTable.edit(this, 'edit_goods_number', <?php echo $this->_var['goods']['goods_id']; ?>)">--><?php echo $this->_var['goods']['goods_number']; ?><!--</span>--></td>
    <td align="right"><?php if ($this->_var['goods']['dlnum'] == ''): ?>无生成货品号<?php else: ?><?php echo $this->_var['goods']['dlnum']; ?><?php endif; ?></td>
    <?php endif; ?>
    <td align="center">
      <a href="../goods.php?id=<?php echo $this->_var['goods']['goods_id']; ?>" target="_blank" title="<?php echo $this->_var['lang']['view']; ?>"><img src="images/icon_view.gif" width="16" height="16" border="0" /></a>
      <a href="goods.php?act=edit&goods_id=<?php echo $this->_var['goods']['goods_id']; ?><?php if ($this->_var['code'] != 'real_goods'): ?>&extension_code=<?php echo $this->_var['code']; ?><?php endif; ?>" title="<?php echo $this->_var['lang']['edit']; ?>"><img src="images/icon_edit.gif" width="16" height="16" border="0" /></a>
      <a href="goods.php?act=copy&goods_id=<?php echo $this->_var['goods']['goods_id']; ?><?php if ($this->_var['code'] != 'real_goods'): ?>&extension_code=<?php echo $this->_var['code']; ?><?php endif; ?>" title="<?php echo $this->_var['lang']['copy']; ?>"><img src="images/icon_copy.gif" width="16" height="16" border="0" /></a>
      <a href="javascript:;" onclick="listTable.remove(<?php echo $this->_var['goods']['goods_id']; ?>, '<?php echo $this->_var['lang']['trash_goods_confirm']; ?>')" title="<?php echo $this->_var['lang']['trash']; ?>"><img src="images/icon_trash.gif" width="16" height="16" border="0" /></a>
      <a href="goods.php?act=product_list&goods_id=<?php echo $this->_var['goods']['goods_id']; ?>&attr=<?php echo $this->_var['specifications[$goods']['goods_type]']; ?>" title="<?php echo $this->_var['lang']['item_list']; ?>"><img src="images/icon_docs.gif" width="16" height="16" border="0" /></a>
      <a href="goods.php?act=add_price&goods_id=<?php echo $this->_var['goods']['goods_id']; ?><?php if ($this->_var['code'] != 'real_goods'): ?>&extension_code=<?php echo $this->_var['code']; ?><?php endif; ?>" title="價格設置">  <img src="images/icon_edit1.gif" width="16" height="16" border="0" /></a>
     <?php if ($this->_var['goods']['goods_type'] == 1): ?> <a href="goods.php?act=insert_ny_type&goods_id=<?php echo $this->_var['goods']['goods_id']; ?>&page=<?php echo $this->_var['filter']['page']; ?>" ><img <?php if ($this->_var['goods']['pdbg']): ?>src="images/icon_add2.gif" <?php else: ?> src="images/iconblack.gif"<?php endif; ?> width="16" height="16" border="0" /></a><?php endif; ?>
      <a href="javascript:void(0);" onclick="window.open('goods_nested_size.php?goods_id=<?php echo $this->_var['goods']['goods_id']; ?>&amp;autogen=1', 'ns<?php echo $this->_var['goods']['goods_id']; ?>', 'width=1020,height=760,scrollbars=yes,resizable=yes');" title="<?php if ($this->_var['goods']['nested_size_row_count'] > 0): ?><?php if ($this->_var['goods']['nested_size_confirmed']): ?><?php echo $this->_var['lang']['nested_size_goods_list_ruler_ok']; ?><?php else: ?><?php echo $this->_var['lang']['nested_size_goods_list_ruler_pending']; ?><?php endif; ?><?php else: ?><?php echo $this->_var['lang']['nested_size_goods_list_ruler_empty']; ?><?php endif; ?>"><span style="display:inline-block;min-width:16px;height:16px;line-height:16px;text-align:center;border-radius:2px;font-size:11px;font-weight:bold;color:#fff;vertical-align:middle;<?php if ($this->_var['goods']['nested_size_row_count'] > 0): ?><?php if ($this->_var['goods']['nested_size_confirmed']): ?>background:#1a7f37;<?php else: ?>background:#e68619;<?php endif; ?><?php else: ?>background:#888888;<?php endif; ?>">尺</span></a>
      <?php if ($this->_var['add_handler']): ?>
        |
        <?php $_from = $this->_var['add_handler']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'handler');if (count($_from)):
    foreach ($_from AS $this->_var['handler']):
?>
        <a href="<?php echo $this->_var['handler']['url']; ?>&goods_id=<?php echo $this->_var['goods']['goods_id']; ?>" title="<?php echo $this->_var['handler']['title']; ?>"><img src="images/<?php echo $this->_var['handler']['img']; ?>" width="16" height="16" border="0" /></a>
        <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
      <?php endif; ?>
      <?php if ($this->_var['goods']['pldr']): ?><img src="images/no.gif"><?php endif; ?>
    </td>
  </tr>
  <?php endforeach; else: ?>
  <tr><td class="no-records" colspan="10"><?php echo $this->_var['lang']['no_records']; ?></td></tr>
  <?php endif; unset($_from); ?><?php $this->pop_vars();; ?>
</table>
<!-- end goods list -->

<!-- 分页 -->
<table id="page-table" cellspacing="0">
  <tr>
    <td align="right" nowrap="true">
    <?php  echo $this->fetch("page.htm"); ?>
    </td>
  </tr>
</table>

<?php if ($this->_var['full_page']): ?>
</div>

<div>
  <input type="hidden" name="act" value="batch" />
  <select name="type" id="selAction" onchange="changeAction()">
    <option value=""><?php echo $this->_var['lang']['select_please']; ?></option>
    <option value="trash"><?php echo $this->_var['lang']['trash']; ?></option>
    <option value="on_sale"><?php echo $this->_var['lang']['on_sale']; ?></option>
    <option value="not_on_sale"><?php echo $this->_var['lang']['not_on_sale']; ?></option>
    <option value="best"><?php echo $this->_var['lang']['best']; ?></option>
    <option value="not_best"><?php echo $this->_var['lang']['not_best']; ?></option>
    <option value="new"><?php echo $this->_var['lang']['new']; ?></option>
    <option value="not_new"><?php echo $this->_var['lang']['not_new']; ?></option>
    <option value="hot"><?php echo $this->_var['lang']['hot']; ?></option>
    <option value="not_hot"><?php echo $this->_var['lang']['not_hot']; ?></option>
    <option value="move_to"><?php echo $this->_var['lang']['move_to']; ?></option>
	<?php if ($this->_var['suppliers_list'] > 0): ?>
    <option value="suppliers_move_to"><?php echo $this->_var['lang']['suppliers_move_to']; ?></option>
	<?php endif; ?>    
    <option value="promotion">折扣促銷</option>
    <option value="online_sale_z">網上專賣</option>
    <option value="zb_goods">直播商品</option>
     <option value="not_zb_goods">直播商品</option>
     <option value="not_online_sale_z">取消網上專賣</option>
    
    <option value="not_promotion">取消促銷</option>
    <option value="fuwu">設置服務商品</option>
    <option value="not_fuwu">取消服務商品</option>
    <option value="can_vip">參與會員等級折扣</option>
    <option value="not_can_vip">不參與會員等級折扣</option>
    <!-- <option value="volume_price">批量編輯商品數量優惠</option> -->
    <option value="not_volume">取消數量優惠</option>
    <option value="area_shop_price">設置online顯示地區</option>
    <option value="dl_goods">設置代理商品</option>
    <option value="not_dl_goods">取消代理商品</option>
    <option value="goods_fencheng">設置供應商分成</option>
    <option value="edit_bonus">現金券發放</option>
    <option value="edit_integral">積分設置</option>
  </select>
  <span id="edit_integral" style="display:none;" name="edit_integral">
  贈送消費積分數：<input type="text" id="p_give_integral" name="p_give_integral" value="0">
 贈送等級積分數：<input type="text" id="p_rank_integral" name="p_rank_integral" value="0">
 積分購買金額：<input type="text" id="p_integral" name="p_integral" value="0">
  
  </span>
  <!--現金券發放  -->
  
  <select name="bonus" style="display:none;" id="bouns">
  	<?php $_from = $this->_var['bouns_list']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'bouns');if (count($_from)):
    foreach ($_from AS $this->_var['bouns']):
?>
    <option value="<?php echo $this->_var['bouns']['type_id']; ?>"><?php echo $this->_var['bouns']['type_name']; ?><?php if ($this->_var['bouns']['send_type'] == 4): ?><?php echo $this->_var['bouns']['type_money']; ?>%<?php else: ?><?php echo $this->_var['bouns']['type_money']; ?><?php endif; ?></option>
    <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
    <option value="drop_bonus">退出發放</option>
  </select>
  <!--現金券發放  -->
  <!-- 設置供應商分成  -->
  <div id="goods_fencheng_d" style="display:none">
  <select name="fencheng_list">
  供應商：<option value=''>選擇供應商</option>
  <?php echo $this->html_options(array('options'=>$this->_var['suppliers_list_name_fc'],'selected'=>$_GET['suppliers_id'])); ?>
  </select> (不修改供應商可以不選擇)
  分成：<input type="text" id="fen_cheng" name="fen_cheng" >
  <select id="fenchengtype" name="fenchengtype">
			<option value="1" >数字</option>
			<option value="2" >百分比</option>
  </select>
  </div>
  <!-- 設置供應商分成  -->
  <!-- 設置online顯示店鋪  -->
  <div id="area_shop_price" style="display:none">
 參與地區:<?php $_from = $this->_var['area_shop_price']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('key', 'arealist');if (count($_from)):
    foreach ($_from AS $this->_var['key'] => $this->_var['arealist']):
?>
 <input id="areaid_check_online" name="area_shop_price[]" type="checkbox" value="<?php echo $this->_var['arealist']['area_exchange_rate_id']; ?>"  /><?php echo $this->_var['arealist']['area_name']; ?>
  <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
   全選<input id="qxareaid_online" name="qxareaid_online" type="checkbox" onclick="handlePromote3(this.checked);">
  </div>
  <!-- 設置online顯示店鋪  -->

  <!-- 批量編輯商品數量優惠 -->
  <div id="plbjsl"  style="display:none">
              <table width="100%" id="tbody-volume" align="center">
                <?php $_from = $this->_var['volume_price_list']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'volume_price');$this->_foreach['volume_price_tab'] = array('total' => count($_from), 'iteration' => 0);
if ($this->_foreach['volume_price_tab']['total'] > 0):
    foreach ($_from AS $this->_var['volume_price']):
        $this->_foreach['volume_price_tab']['iteration']++;
?>
                <tr>
                  <td>
                     <?php if ($this->_foreach['volume_price_tab']['iteration'] == 1): ?>
                       <a href="javascript:;" onclick="addVolumePrice(this)">[+]</a>
                     <?php else: ?>
                       <a href="javascript:;" onclick="removeVolumePrice(this)">[-]</a>
                     <?php endif; ?>
                     <?php echo $this->_var['lang']['volume_number']; ?> <input type="text" id="v_number" name="volume_number[]" size="8" value="<?php echo $this->_var['volume_price']['number']; ?>"/>
                     <?php echo $this->_var['lang']['volume_price']; ?> <input type="text" id="v_price" name="volume_price[]" size="8" value="<?php echo $this->_var['volume_price']['price']; ?>"/>
                    <?php echo $this->_var['lang']['volume_price']; ?> <select name="volume_type[]"><option value="1">减少百分比</option><option value="3">减少指定数</option></select>
                  </td>
                </tr>
                <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
                
              </table>
              
            
  </div>
    <span id="is_volume" style="display:none;" > 
     <table width="100%" id="p_tbody-volume" align="center">
     <tr>
                  <td>
     <a href="javascript:;" onclick="addVolumePrice_p(this)">[+]</a>
    <?php echo $this->_var['lang']['volume_number']; ?> <input type="text" id="p_v_number" name="p_volume_number[]" size="8" value="<?php echo $this->_var['volume_price']['num']; ?>"/>
                    折扣<input type="text" id="p_v_price" name="p_volume_price[]" size="8" value="<?php echo $this->_var['volume_price']['price']; ?>"/> 例如: 8折輸入80
                     </td>
                     </tr>
                     </table>
  參與地區:<?php $_from = $this->_var['area_shop_price']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('key', 'arealist');if (count($_from)):
    foreach ($_from AS $this->_var['key'] => $this->_var['arealist']):
?>
 <input id="vol_rate" name="vol_rate[]" type="checkbox" value="<?php echo $this->_var['arealist']['area_exchange_rate_id']; ?>"  /><?php echo $this->_var['arealist']['area_name']; ?>
  <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
  <input id="vol_rate_all" name="vol_rate_all" type="checkbox" onclick="handlePromote5(this.checked);"> 全選 (提示：参與的是勾選地區下所有的<br />
  <input id="no_volume" name="no_volume" type="checkbox" value="1"/>(是否清空优惠)
  <input name="is_volume" type="checkbox" value="1"/>(是否清空日期)<br />

  修改時間：<input name="volume_start_date" type="text" id="volume_start_date" size="12" value='' readonly="readonly" />
  <input name="selbtn1" type="button" id="selbtn1" onclick="return showCalendar('volume_start_date', '%Y-%m-%d', false, false, 'selbtn1');" value="<?php echo $this->_var['lang']['btn_select']; ?>" class="button"/>- 
  <input name="volume_end_date" type="text" id="volume_end_date" size="12" value='' readonly="readonly" />
  <input name="selbtn2" type="button" id="selbtn2" onclick="return showCalendar('volume_end_date', '%Y-%m-%d', false, false, 'selbtn2');" value="<?php echo $this->_var['lang']['btn_select']; ?>" class="button"/> 
  </span>
  <!-- 批量編輯商品數量優惠 -->
  <!-- 折扣促銷 -->
  <span id="date" style="display:none;" > 
  <input name="promotion_num" type="text" value="请输入折扣" onfocus="if(value=='请输入折扣') {value=''}" onblur="if (value=='') {value='请输入折扣'}" style="display:none;"  />
  打9折就輸入90
  時間：<input name="promote_start_date" type="text" id="promote_start_date" size="12" value='<?php echo $this->_var['goods']['promote_start_date']; ?>' readonly="readonly" />
  <input name="selbtn3" type="button" id="selbtn3" onclick="return showCalendar('promote_start_date', '%Y-%m-%d', false, false, 'selbtn3');" value="<?php echo $this->_var['lang']['btn_select']; ?>" class="button"/>- 
  <input name="promote_end_date" type="text" id="promote_end_date" size="12" value='<?php echo $this->_var['goods']['promote_end_date']; ?>' readonly="readonly" />
  <input name="selbtn4" type="button" id="selbtn4" onclick="return showCalendar('promote_end_date', '%Y-%m-%d', false, false, 'selbtn4');" value="<?php echo $this->_var['lang']['btn_select']; ?>" class="button"/> 
  </span>
  <div id="area_rate" style="display:none">
 參與地區:<?php $_from = $this->_var['area_shop_price']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('key', 'arealist');if (count($_from)):
    foreach ($_from AS $this->_var['key'] => $this->_var['arealist']):
?>
 <input id="pro_rate" name="pro_rate[]" type="checkbox" value="<?php echo $this->_var['arealist']['area_exchange_rate_id']; ?>"  /><?php echo $this->_var['arealist']['area_name']; ?>
  <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
  <input id="pro_rate_all" name="pro_rate_all" type="checkbox" onclick="handlePromote4(this.checked);"> 全選 (提示：参與的是勾選地區下所有的店鋪)
  <input type="checkbox" name="is_vip" value="1"  />VIP是否参与促销
  </div>
  
  <select name="target_cat" style="display:none">
    <option value="0"><?php echo $this->_var['lang']['select_please']; ?></option><?php echo $this->_var['cat_list']; ?>
  </select>
  <!-- 折扣促銷 -->
	<?php if ($this->_var['suppliers_list'] > 0): ?>
  <!--二级主菜单：转移供货商-->
  <select name="suppliers_id" style="display:none">
    <option value="-1"><?php echo $this->_var['lang']['select_please']; ?></option>
    <option value="0"><?php echo $this->_var['lang']['lab_to_shopex']; ?></option>
    <?php $_from = $this->_var['suppliers_list']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'sl');$this->_foreach['sln'] = array('total' => count($_from), 'iteration' => 0);
if ($this->_foreach['sln']['total'] > 0):
    foreach ($_from AS $this->_var['sl']):
        $this->_foreach['sln']['iteration']++;
?>
      <option value="<?php echo $this->_var['sl']['suppliers_id']; ?>"><?php echo $this->_var['sl']['suppliers_name']; ?></option>
    <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
  </select>
  <!--end!-->
	<?php endif; ?>  
  <?php if ($this->_var['code'] != 'real_goods'): ?>
  <input type="hidden" name="extension_code" value="<?php echo $this->_var['code']; ?>" />
  <?php endif; ?>
  <input type="submit" value="<?php echo $this->_var['lang']['button_submit']; ?>" id="btnSubmit" name="btnSubmit" class="button" disabled="true" />
 
  <input type="hidden" name="pages" id="pages" value="<?php echo $this->_var['page']; ?>"/><?php echo $this->_var['page_jump']; ?>

</div>
</form>

<script type="text/javascript">



uselastfilter = <?php echo $this->_var['uselastfilter']; ?>;
  listTable.recordCount = <?php echo $this->_var['record_count']; ?>;
  listTable.pageCount = <?php echo $this->_var['page_count']; ?>;

  <?php $_from = $this->_var['filter']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('key', 'item');if (count($_from)):
    foreach ($_from AS $this->_var['key'] => $this->_var['item']):
?>
  listTable.filter.<?php echo $this->_var['key']; ?> = '<?php echo $this->_var['item']; ?>';
  <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>

  
  onload = function()
  {
	  var page = document.getElementById('pages').value ;
	  if(page>1)
		  {
		  listTable.gotoPage(page);
		  }
	  
    startCheckOrder(); // 开始检查订单
    document.forms['listForm'].reset();
    var sousp =window.sessionStorage.getItem("sousp");
    if(uselastfilter ==1&&sousp==1)
    {
    	
    	//document.getElementById('sous').innerHTML = window.sessionStorage.getItem("sous");
    	document.forms['searchForm'].elements['cat_id'].value = window.sessionStorage.getItem("sous");
    	document.forms['searchForm'].elements['brand_id'].value = window.sessionStorage.getItem("sous1");
    	window.sessionStorage.clear();
    }
  }

  /**
   * @param: bool ext 其他条件：用于转移分类
   */
  function confirmSubmit(frm, ext)
  {
      if (frm.elements['type'].value == 'trash')
      {
          return confirm(batch_trash_confirm);
      }else if (frm.elements['type'].value == 'not_best')
      {
          return confirm('確定取消精品');
      }
      else if (frm.elements['type'].value == 'not_new')
      {
          return confirm('確定取消新品');
      }
      else if (frm.elements['type'].value == 'not_hot')
      {
          return confirm('確定取消熱銷');
      }
      else if (frm.elements['type'].value == 'not_promotion')
      {
          return confirm('確定取消促銷');
      }
      else if (frm.elements['type'].value == 'not_on_sale')
      {
          return confirm(batch_no_on_sale);
      }
      else if (frm.elements['type'].value == 'move_to')
      {
          ext = (ext == undefined) ? true : ext;
          return ext && frm.elements['target_cat'].value != 0;
      }
      else if (frm.elements['type'].value == '')
      {
          return false;
      }else if (frm.elements['type'].value == 'volume_price')
      {
    	  if(document.getElementById('v_number').value==''||document.getElementById('v_price').value=='')
    		  {
    		     alert('請填寫完整數據');
    		     return false;
         		 
    		  }
    	  
      }
	  else if (frm.elements['type'].value == 'not_volume'){
		  if(document.getElementById('no_volume').checked==false){
		  	if(document.getElementById('p_v_number').value==''||document.getElementById('p_v_price').value=='')
    		  {
    		     alert('請填寫完整數據');
    		     return false;
         		 
    		  }
			 var ids = document.getElementsByName('vol_rate[]');      
			 var is_check = true;
	    	    for (var i = 0; i < ids.length; i++)       
	    	    {             
						if(ids[i].checked == true){
							is_check = false;
							break
						}
	    	    } 
				if(is_check){
					alert('請填选择地区');
    		     	return false;
				}
		  }
	  }
	  //折扣促銷
	  else if (frm.elements['type'].value == 'promotion')
      {
         
         
          ext = (ext == undefined) ? true : ext;
          return ext && frm.elements['promotion_num'].value != 0;
      }
      else if(frm.elements['type'].value == 'goods_fencheng')
      {
    	  if(document.getElementById('fen_cheng').value == '')
    		{
    		  alert('請填寫分成數');
    		  return false;
    		}
      }
      else
      {
          return true;
      }
  }

  function changeAction()
  {
      var frm = document.forms['listForm'];

      // 切换分类列表的显示
      frm.elements['target_cat'].style.display = frm.elements['type'].value == 'move_to' ? '' : 'none';
      
     
      document.getElementById('goods_fencheng_d').style.display = frm.elements['type'].value == 'goods_fencheng' ? '' : 'none';
      document.getElementById('area_shop_price').style.display = frm.elements['type'].value == 'area_shop_price' ? '' : 'none';
     
      document.getElementById('bouns').style.display = frm.elements['type'].value == 'edit_bonus' ? '' : 'none';
      document.getElementById('edit_integral').style.display = frm.elements['type'].value == 'edit_integral' ? '' : 'none';
      
      
	  //折扣二级显示
	  document.getElementById('plbjsl').style.display = frm.elements['type'].value == 'volume_price' ? '' : 'none';
	  document.getElementById('is_volume').style.display = frm.elements['type'].value == 'not_volume' ? '' : 'none';
	   frm.elements['promotion_num'].style.display = frm.elements['type'].value == 'promotion' ? '' : 'none';
			document.getElementById('date').style.display=frm.elements['type'].value == 'promotion' ? '' : 'none';	
			document.getElementById('area_rate').style.display=frm.elements['type'].value == 'promotion' ? '' : 'none';	
			<?php if ($this->_var['suppliers_list'] > 0): ?>
      frm.elements['suppliers_id'].style.display = frm.elements['type'].value == 'suppliers_move_to' ? '' : 'none';
			<?php endif; ?>

 
  }
  
  






	  /**
	   * 鏂板?涓€涓?紭鎯犱环鏍
	   */
	  function addVolumePrice(obj)
	  {
	    var src      = obj.parentNode.parentNode;
	    var tbl      = document.getElementById('tbody-volume');
          
	    var validator  = new Validator('listForm');
	    
	    checkVolumeData("0",validator);
	    
	    if (!validator.passed())
	    {
	      return false;
	    }

	    var row  = tbl.insertRow(tbl.rows.length);
	    var cell = row.insertCell(-1);
	    cell.innerHTML = src.cells[0].innerHTML.replace(/(.*)(addVolumePrice)(.*)(\[)(\+)/i, "$1removeVolumePrice$3$4-");

	    var number_list = document.getElementsByName("volume_number[]");
	    var price_list  = document.getElementsByName("volume_price[]");

	    number_list[number_list.length-1].value = "";
	    price_list[price_list.length-1].value   = "";
	  }

	  /**
	   * 鍒犻櫎浼樻儬浠锋牸
	   */
	  function removeVolumePrice(obj)
	  {
	    var row = rowindex(obj.parentNode.parentNode);
	    var tbl = document.getElementById('tbody-volume');

	    tbl.deleteRow(row);
	  }
	  /**
	   * 鏍￠獙浼樻儬鏁版嵁鏄?惁姝ｇ‘
	   */
	  function checkVolumeData(isSubmit,validator)
	  {
	    var volumeNum = document.getElementsByName("volume_number[]");
	    var volumePri = document.getElementsByName("volume_price[]");
	    var numErrNum = 0;
	    var priErrNum = 0;

	    for (i = 0 ; i < volumePri.length ; i ++)
	    {
	      if ((isSubmit != 1 || volumeNum.length > 1) && numErrNum <= 0 && volumeNum.item(i).value == "")
	      {
	        validator.addErrorMsg(volume_num_not_null);
	        numErrNum++;
	      }

	      if (numErrNum <= 0 && Utils.trim(volumeNum.item(i).value) != "" && ! Utils.isNumber(Utils.trim(volumeNum.item(i).value)))
	      {
	        validator.addErrorMsg(volume_num_not_number);
	        numErrNum++;
	      }

	      if ((isSubmit != 1 || volumePri.length > 1) && priErrNum <= 0 && volumePri.item(i).value == "")
	      {
	        validator.addErrorMsg(volume_price_not_null);
	        priErrNum++;
	      }

	      if (priErrNum <= 0 && Utils.trim(volumePri.item(i).value) != "" && ! Utils.isNumber(Utils.trim(volumePri.item(i).value)))
	      {
	        validator.addErrorMsg(volume_price_not_number);
	        priErrNum++;
	      }
	    }
	  }

	  function handlePromote3(checked)
	  {
		 

	      if(checked)
	    	  {
	    	  var ids = document.getElementsByName('area_shop_price[]');      
	    	    for (var i = 0; i < ids.length; i++)       
	    	    {             
	    	            ids[i].checked = true;      
	    	    }  
	    	  }else
	    	  {
	    		  var ids = document.getElementsByName('area_shop_price[]');      
		    	    for (var i = 0; i < ids.length; i++)       
		    	    {             
		    	            ids[i].checked = false;      
		    	    } 
	    	  }
	     
	  }
	  
	  /**
	   * 鏂板?涓€涓?紭鎯犱环鏍
	   */
	  function addVolumePrice_p(obj)
	  {
	    var src      = obj.parentNode.parentNode;
	    var tbl      = document.getElementById('p_tbody-volume');

	    var validator  = new Validator('theForm');
	    checkVolumeData_p("0",validator);
	    if (!validator.passed())
	    {
	      return false;
	    }

	    var row  = tbl.insertRow(tbl.rows.length);
	    var cell = row.insertCell(-1);
	    cell.innerHTML = src.cells[0].innerHTML.replace(/(.*)(addVolumePrice_p)(.*)(\[)(\+)/i, "$1removeVolumePrice_p$3$4-");

	    var number_list = document.getElementsByName("p_volume_number[]");
	    var price_list  = document.getElementsByName("p_volume_price[]");

	    number_list[number_list.length-1].value = "";
	    price_list[price_list.length-1].value   = "";
	  }
	  /**
	   * 鍒犻櫎浼樻儬浠锋牸
	   */
	  function removeVolumePrice_p(obj)
	  {
	    var row = rowindex(obj.parentNode.parentNode);
	    var tbl = document.getElementById('p_tbody-volume');

	    tbl.deleteRow(row);
	  }
	  /**
	   * 鏍￠獙浼樻儬鏁版嵁鏄?惁姝ｇ‘
	   */
	  function checkVolumeData_p(isSubmit,validator)
	  {
	    var volumeNum = document.getElementsByName("p_volume_number[]");
	    var volumePri = document.getElementsByName("p_volume_price[]");
	    var numErrNum = 0;
	    var priErrNum = 0;

	    for (i = 0 ; i < volumePri.length ; i ++)
	    {
	      if ((isSubmit != 1 || volumeNum.length > 1) && numErrNum <= 0 && volumeNum.item(i).value == "")
	      {
	        validator.addErrorMsg(volume_num_not_null);
	        numErrNum++;
	      }

	      if (numErrNum <= 0 && Utils.trim(volumeNum.item(i).value) != "" && ! Utils.isNumber(Utils.trim(volumeNum.item(i).value)))
	      {
	        validator.addErrorMsg(volume_num_not_number);
	        numErrNum++;
	      }

	      if ((isSubmit != 1 || volumePri.length > 1) && priErrNum <= 0 && volumePri.item(i).value == "")
	      {
	        validator.addErrorMsg(volume_price_not_null);
	        priErrNum++;
	      }

	      if (priErrNum <= 0 && Utils.trim(volumePri.item(i).value) != "" && ! Utils.isNumber(Utils.trim(volumePri.item(i).value)))
	      {
	        validator.addErrorMsg(volume_price_not_number);
	        priErrNum++;
	      }
	    }
	  }
	  /**
	   * 鏂板?涓€涓?紭鎯犱环鏍
	   */
	  function addVolumePrice_p_sn(obj)
	  {
	    var src      = obj.parentNode.parentNode;
	    var tbl      = document.getElementById('p_sn_tbody-volume');

	    var validator  = new Validator('theForm');
	    checkVolumeData_p_sn("0",validator);
	    if (!validator.passed())
	    {
	      return false;
	    }

	    var row  = tbl.insertRow(tbl.rows.length);
	    var cell = row.insertCell(-1);
	    cell.innerHTML = src.cells[0].innerHTML.replace(/(.*)(addVolumePrice_p_sn)(.*)(\[)(\+)/i, "$1removeVolumePrice_p_sn$3$4-");

	    var number_list = document.getElementsByName("p_sn_volume_number[]");
	    var price_list  = document.getElementsByName("p_sn_volume_price[]");

	    number_list[number_list.length-1].value = "";
	    price_list[price_list.length-1].value   = "";
	  }
	  /**
	   * 鏍￠獙浼樻儬鏁版嵁鏄?惁姝ｇ‘
	   */
	  function checkVolumeData_p_sn(isSubmit,validator)
	  {
	    var volumeNum = document.getElementsByName("p_sn_volume_number[]");
	    var volumePri = document.getElementsByName("p_sn_volume_price[]");
	    var numErrNum = 0;
	    var priErrNum = 0;

	    for (i = 0 ; i < volumePri.length ; i ++)
	    {
	      if ((isSubmit != 1 || volumeNum.length > 1) && numErrNum <= 0 && volumeNum.item(i).value == "")
	      {
	        validator.addErrorMsg(volume_num_not_null);
	        numErrNum++;
	      }

	      if (numErrNum <= 0 && Utils.trim(volumeNum.item(i).value) != "" && ! Utils.isNumber(Utils.trim(volumeNum.item(i).value)))
	      {
	        validator.addErrorMsg(volume_num_not_number);
	        numErrNum++;
	      }

	      if ((isSubmit != 1 || volumePri.length > 1) && priErrNum <= 0 && volumePri.item(i).value == "")
	      {
	        validator.addErrorMsg(volume_price_not_null);
	        priErrNum++;
	      }

	      if (priErrNum <= 0 && Utils.trim(volumePri.item(i).value) != "" && ! Utils.isNumber(Utils.trim(volumePri.item(i).value)))
	      {
	        validator.addErrorMsg(volume_price_not_number);
	        priErrNum++;
	      }
	    }
	  }
	  function handlePromote4(checked)
	  {
		 

	      if(checked)
	    	  {
	    	  var ids = document.getElementsByName('pro_rate[]');      
	    	    for (var i = 0; i < ids.length; i++)       
	    	    {             
	    	            ids[i].checked = true;      
	    	    }  
	    	  }else
	    	  {
	    		  var ids = document.getElementsByName('pro_rate[]');      
		    	    for (var i = 0; i < ids.length; i++)       
		    	    {             
		    	            ids[i].checked = false;      
		    	    } 
	    	  }
	     
	  }
	  function handlePromote5(checked)
	  {
		 

	      if(checked)
	    	  {
	    	  var ids = document.getElementsByName('vol_rate[]');      
	    	    for (var i = 0; i < ids.length; i++)       
	    	    {             
	    	            ids[i].checked = true;      
	    	    }  
	    	  }else
	    	  {
	    		  var ids = document.getElementsByName('vol_rate[]');      
		    	    for (var i = 0; i < ids.length; i++)       
		    	    {             
		    	            ids[i].checked = false;      
		    	    } 
	    	  }
	     
	  }
	  
	  
	  
	  function insert_pro(areaid)
	  {
	   if (confirm('防误操作二次确认'))
	   {
	 	//window.alert(area_id);
	 	document.getElementById("listDiv").innerHTML = '请稍后，执行中.......'
	 			var callback = function(res)
	 			{
	                if (res.error > 0)
	                {
	                   alert(res.message);
	                }
	 			   else
	 		       {
	 				   
	 				   //alert(res.content.goods_id);
	 				   var text = document.getElementById("listDiv").innerHTML
	 			      if(res.content.goods_id>0)
	 			    	  {
	 						document.getElementById("listDiv").innerHTML = '商品ID:'+res.content.goods_id+'--'+res.content.count+res.content.hk+res.content.cj+' <br>'+text;
	 			    	  	Ajax.call('goods.php?act=insert_pro_test', "goods_id=" + res.content.goods_id+"&areaid="+areaid, callback, "GET", "JSON");
	 			    	  }
	 		       }
	 		   }
	            Ajax.call('goods.php?act=insert_pro_test', "goods_id=0&areaid="+areaid, callback, "GET", "JSON");
	   }
	  }
	  function insert_pro4(areaid)
	  {
	   if (confirm('防误操作二次确认'))
	   {
	 	//window.alert(area_id);
	 	document.getElementById("listDiv").innerHTML = '请稍后，执行中.......'
	 			var callback = function(res)
	 			{
	                if (res.error > 0)
	                {
	                   alert(res.message);
	                }
	 			   else
	 		       {
	 				   
	 				   //alert(res.content.goods_id);
	 				   var text = document.getElementById("listDiv").innerHTML
	 			      if(res.content.goods_id>0)
	 			    	  {
	 						document.getElementById("listDiv").innerHTML = '商品ID:'+res.content.goods_id+'--'+res.content.count+res.content.hk+res.content.cj+' <br>'+text;
	 			    	  	Ajax.call('goods.php?act=insert_pro_test_cm', "goods_id=" + res.content.goods_id+"&areaid="+areaid, callback, "GET", "JSON");
	 			    	  }
	 		       }
	 		   }
	            Ajax.call('goods.php?act=insert_pro_test_cm', "goods_id=0&areaid="+areaid, callback, "GET", "JSON");
	   }
	  }
	  function insert_pro1(areaid)
	  {
	   if (confirm('防误操作二次确认'))
	   {
	 	//window.alert(area_id);
	 	document.getElementById("listDiv").innerHTML = '请稍后，执行中.......'
	 			var callback = function(res)
	 			{
	                if (res.error > 0)
	                {
	                   alert(res.message);
	                }
	 			   else
	 		       {
	 				   
	 				   //alert(res.content.goods_id);
	 				   var text = document.getElementById("listDiv").innerHTML
	 			      if(res.content.goods_id>0)
	 			    	  {
	 						document.getElementById("listDiv").innerHTML = '商品ID:'+res.content.goods_id+'--'+res.content.count+res.content.hk+res.content.cj+' <br>'+text;
	 			    	  	Ajax.call('goods.php?act=insert_pro_test2', "goods_id=" + res.content.goods_id+"&areaid="+areaid, callback, "GET", "JSON");
	 			    	  }
	 		       }
	 		   }
	            Ajax.call('goods.php?act=insert_pro_test2', "goods_id=0&areaid="+areaid, callback, "GET", "JSON");
	   }
	  }
	  function update_online_sale()
	  {
	   if (confirm('防误操作二次确认'))
	   {
	 	//window.alert(area_id);
	 	document.getElementById("listDiv").innerHTML = '请稍后，执行中.......'
	 			var callback = function(res)
	 			{
	                if (res.error > 0)
	                {
	                   alert(res.message);
	                }
	 			   else
	 		       {
	 				   
	 				   //alert(res.content.goods_id);
	 				   var text = document.getElementById("listDiv").innerHTML
	 			      if(res.content.goods_id>0)
	 			    	  {
	 						document.getElementById("listDiv").innerHTML = '商品ID:'+res.content.goods_id+'--'+res.content.count+' <br>'+text;
	 			    	  	Ajax.call('goods.php?act=update_online_sale', "goods_id=" + res.content.goods_id, callback, "GET", "JSON");
	 			    	  }
	 		       }
	 		   }
	            Ajax.call('goods.php?act=update_online_sale', "goods_id=0", callback, "GET", "JSON");
	   }
	  }
	  //檢查全部貨品一次性銷售關聯是否顯示
	  function update_product_sale_show_set()
	  {
	   if (confirm('防误操作二次确认'))
	   {
	 	//window.alert(area_id);
	 	document.getElementById("listDiv").innerHTML = '请稍后，执行中.......'
	 			var callback = function(res)
	 			{
	                if (res.error > 0)
	                {
	                   alert(res.message);
	                }
	 			   else
	 		       {
	 				   
	 				   //alert(res.content.code);
	 				   var text = document.getElementById("listDiv").innerHTML;
	 			      if(res.content.num>0)
	 			    	{
	 						document.getElementById("listDiv").innerHTML = res.content.num+'條碼:<br>'+res.content.code+' 執行完成 <br>'+text;
	 			    	  	Ajax.call('goods.php?act=update_product_sale_show', "num=" + res.content.num, callback, "GET", "JSON");
	 			    	  }
	 		       }
	 		   }
	      Ajax.call('goods.php?act=update_product_sale_show', "num=0", callback, "GET", "JSON");
	   }
	  }
	  
</script>
<?php  echo $this->fetch("pagefooter.htm"); ?>
<?php endif; ?>