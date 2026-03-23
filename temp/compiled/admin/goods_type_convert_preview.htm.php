<?php if ($this->_var['full_page']): ?><?php  echo $this->fetch("pageheader.htm"); ?><?php endif; ?>

<div class="main-div">
  <h3 style="margin-top:0;"><?php echo $this->_var['lang']['goods_type_convert_preview']; ?></h3>
  <p><?php echo $this->_var['lang']['goods_type_convert_preview_intro']; ?></p>
  <table cellspacing="1" cellpadding="4" width="100%" class="tableForm" style="margin-bottom:16px;">
    <tr><td width="20%"><strong><?php echo $this->_var['lang']['goods_type_convert_goods_name']; ?></strong></td><td><?php echo htmlspecialchars($this->_var['goods']['goods_name']); ?></td></tr>
    <tr><td><strong><?php echo $this->_var['lang']['goods_type_convert_current_type']; ?></strong></td><td><?php echo htmlspecialchars($this->_var['source_type_name']); ?></td></tr>
    <tr><td><strong><?php echo $this->_var['lang']['goods_type_convert_target_type']; ?></strong></td><td><?php echo htmlspecialchars($this->_var['target_name']); ?> (cat_id=<?php echo $this->_var['target_cat_id']; ?>)</td></tr>
  </table>

  <h4><?php echo $this->_var['lang']['goods_type_convert_map_title']; ?></h4>
  <table cellspacing="1" cellpadding="4" width="100%" class="tableForm">
    <tr>
      <th><?php echo $this->_var['lang']['goods_type_convert_col_old_id']; ?></th>
      <th><?php echo $this->_var['lang']['goods_type_convert_col_attr']; ?></th>
      <th><?php echo $this->_var['lang']['goods_type_convert_col_old_val']; ?></th>
      <th><?php echo $this->_var['lang']['goods_type_convert_col_target_attr']; ?></th>
      <th><?php echo $this->_var['lang']['goods_type_convert_col_new_val']; ?></th>
    </tr>
    <?php $_from = $this->_var['display_map']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'dm');if (count($_from)):
    foreach ($_from AS $this->_var['dm']):
?>
    <tr>
      <td><?php echo $this->_var['dm']['old_id']; ?></td>
      <td><?php echo htmlspecialchars($this->_var['dm']['old_name']); ?></td>
      <td><?php echo htmlspecialchars($this->_var['dm']['old_val']); ?></td>
      <td><?php echo $this->_var['dm']['new_attr_id']; ?></td>
      <td><?php echo htmlspecialchars($this->_var['dm']['new_val']); ?></td>
    </tr>
    <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
  </table>

  <h4 style="margin-top:20px;"><?php echo $this->_var['lang']['goods_type_convert_preview_products']; ?></h4>
  <?php if ($this->_var['preview']['products_count'] == 0): ?>
  <p style="color:#a60;margin:0 0 8px 0;"><?php echo $this->_var['lang']['goods_type_convert_preview_no_products']; ?></p>
  <?php endif; ?>
  <p style="color:#666;font-size:12px;"><?php echo $this->_var['lang']['goods_type_convert_barcode_note']; ?></p>
  <table cellspacing="1" cellpadding="4" width="100%" class="tableForm">
    <tr>
      <th>product_id</th>
      <th>product_sn</th>
      <th>product_sn_code</th>
      <th>goods_attr (old)</th>
      <th>goods_attr (new preview)</th>
    </tr>
    <?php $this->assign('prev_product_sn',''); ?>
    <?php $this->assign('prev_product_sn_code',''); ?>
    <?php $this->assign('prev_goods_attr_old',''); ?>
    <?php $_from = $this->_var['preview']['products']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'pr');if (count($_from)):
    foreach ($_from AS $this->_var['pr']):
?>
    <tr>
      <td><?php echo $this->_var['pr']['product_id']; ?></td>
      <td>
        <?php if ($this->_var['pr']['product_sn'] != $this->_var['prev_product_sn']): ?>
          <?php echo htmlspecialchars($this->_var['pr']['product_sn']); ?>
          <?php $this->assign('prev_product_sn',$this->_var['pr']['product_sn']); ?>
        <?php endif; ?>
      </td>
      <td>
        <?php if ($this->_var['pr']['product_sn_code'] != $this->_var['prev_product_sn_code']): ?>
          <?php echo htmlspecialchars($this->_var['pr']['product_sn_code']); ?>
          <?php $this->assign('prev_product_sn_code',$this->_var['pr']['product_sn_code']); ?>
        <?php endif; ?>
      </td>
      <td style="word-break:break-all;">
        <?php if ($this->_var['pr']['goods_attr_old'] != $this->_var['prev_goods_attr_old']): ?>
          <?php echo htmlspecialchars($this->_var['pr']['goods_attr_old']); ?>
          <?php $this->assign('prev_goods_attr_old',$this->_var['pr']['goods_attr_old']); ?>
        <?php endif; ?>
      </td>
      <td style="word-break:break-all; text-align:center;"><?php echo $this->_var['pr']['goods_attr_new_hint']; ?></td>
    </tr>
    <?php endforeach; else: ?>
    <tr><td colspan="5"><?php echo $this->_var['lang']['no_records']; ?></td></tr>
    <?php endif; unset($_from); ?><?php $this->pop_vars();; ?>
  </table>

  <h4 style="margin-top:16px;"><?php echo $this->_var['lang']['goods_type_convert_preview_price_area']; ?></h4>
  <p><?php echo $this->_var['lang']['goods_type_convert_price_area_count']; ?>: <?php echo $this->_var['preview']['price_area_count']; ?></p>
  <?php if ($this->_var['preview']['price_area_sample']): ?>
  <table cellspacing="1" cellpadding="4" width="100%" class="tableForm">
    <tr><th>id</th><th>hd_id (old)</th><th>note</th></tr>
    <?php $this->assign('prev_hd_id',''); ?>
    <?php $_from = $this->_var['preview']['price_area_sample']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'pa');if (count($_from)):
    foreach ($_from AS $this->_var['pa']):
?>
    <tr>
      <td><?php echo $this->_var['pa']['id']; ?></td>
      <td>
        <?php if ($this->_var['pa']['hd_id'] != $this->_var['prev_hd_id']): ?>
          <?php echo $this->_var['pa']['hd_id']; ?>
          <?php $this->assign('prev_hd_id',$this->_var['pa']['hd_id']); ?>
        <?php endif; ?>
      </td>
      <td style="text-align:center;"><?php echo $this->_var['pa']['hd_id_new_hint']; ?></td>
    </tr>
    <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
  </table>
  <?php endif; ?>

  <?php if ($this->_var['preview']['underwear_type_note']): ?>
  <p style="color:#a60;margin-top:12px;"><?php echo $this->_var['lang']['goods_type_convert_underwear_note']; ?></p>
  <?php endif; ?>
  <?php if ($this->_var['cart_note_text']): ?>
  <p style="color:#06c;margin-top:8px;"><?php echo $this->_var['cart_note_text']; ?></p>
  <?php endif; ?>

  <!-- 新增：显示其他表的预览数据 -->
  <?php if ($this->_var['preview']['other_tables']): ?>
  <h4 style="margin-top:20px;">其他表數據預覽</h4>
  <?php $_from = $this->_var['preview']['other_tables']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('table_name', 'table_info');if (count($_from)):
    foreach ($_from AS $this->_var['table_name'] => $this->_var['table_info']):
?>
    <h5 style="margin-top:12px;"><?php echo $this->_var['table_info']['name']; ?> <?php if ($this->_var['table_info']['count'] == 0): ?>(無數據)<?php endif; ?></h5>
    <?php if ($this->_var['table_info']['count'] > 0): ?>
    <table cellspacing="1" cellpadding="4" width="100%" class="tableForm">
      <tr>
        <?php $_from = $this->_var['table_info']['data[0]']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('field', 'value');if (count($_from)):
    foreach ($_from AS $this->_var['field'] => $this->_var['value']):
?>
        <th><?php echo $this->_var['field']; ?></th>
        <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
      </tr>
      <?php $_from = $this->_var['table_info']['data']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'row');if (count($_from)):
    foreach ($_from AS $this->_var['row']):
?>
      <tr>
        <?php $_from = $this->_var['row']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('field', 'value');if (count($_from)):
    foreach ($_from AS $this->_var['field'] => $this->_var['value']):
?>
        <td style="word-break:break-all;"><?php echo htmlspecialchars($this->_var['value']); ?></td>
        <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
      </tr>
      <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
    </table>
    <?php else: ?>
    <p style="color:#999;font-size:12px;margin:4px 0 8px 0;">該表中沒有此商品的數據</p>
    <?php endif; ?>
  <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
  <?php endif; ?>

  <form action="<?php echo $this->_var['form_action']; ?>" method="post" style="margin-top:24px;">
    <input type="hidden" name="goods_id" value="<?php echo $this->_var['goods']['goods_id']; ?>" />
    <input type="hidden" name="target_cat_id" value="<?php echo $this->_var['target_cat_id']; ?>" />
    <?php $_from = $this->_var['apply_hidden']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'h');if (count($_from)):
    foreach ($_from AS $this->_var['h']):
?>
    <input type="hidden" name="map[<?php echo $this->_var['h']['oid']; ?>][attr_id]" value="<?php echo $this->_var['h']['attr_id']; ?>" />
    <input type="hidden" name="map[<?php echo $this->_var['h']['oid']; ?>][attr_value]" value="<?php echo htmlspecialchars($this->_var['h']['attr_value']); ?>" />
    <input type="hidden" name="map[<?php echo $this->_var['h']['oid']; ?>][attr_value_en]" value="<?php echo htmlspecialchars($this->_var['h']['attr_value_en']); ?>" />
    <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
    <p>
      <input type="submit" value="<?php echo $this->_var['lang']['goods_type_convert_btn_apply']; ?>" class="button" onclick="return confirm('<?php echo $this->_var['confirm_apply_js']; ?>');" />
      <a href="goods_type_convert.php?act=edit&amp;goods_id=<?php echo $this->_var['goods']['goods_id']; ?>&amp;target_cat_id=<?php echo $this->_var['target_cat_id']; ?>" style="margin-left:12px;"><?php echo $this->_var['lang']['back']; ?></a>
    </p>
  </form>
</div>

<?php if ($this->_var['full_page']): ?><?php  echo $this->fetch("pagefooter.htm"); ?><?php endif; ?>
