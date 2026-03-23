<?php  echo $this->fetch("pageheader.htm"); ?>

<style type="text/css">
.nested-goods-size-matrix .nested-ro-inp[readonly] {
  border: 1px solid transparent;
  background: transparent;
  color: inherit;
  cursor: text;
  vertical-align: middle;
}
.nested-goods-size-matrix .nested-ro-inp.nested-ro-inp-editing,
.nested-goods-size-matrix .nested-ro-inp:not([readonly]) {
  border: 1px solid #ccc;
  background: #fff;
  cursor: text;
}
.nested-goods-size-matrix textarea.nested-m-measure-json {
  border: 1px solid #eee;
  background: #fafafa;
  resize: vertical;
}
/* 資料列隔行淺灰，方便橫向對齊閱讀（第 1 列為表頭，不套用） */
.nested-goods-size-matrix tr:nth-child(even) td {
  background-color: #eef0f4;
}
.nested-goods-size-matrix tr:nth-child(even) td .nested-m-measure-json {
  background-color: #e8eaef;
}
/* 本頁內文較一般後台列表加大 4px（約 12px→16px） */
.nested-goods-size-view-page .nested-goods-size-matrix {
  font-size: 16px;
}
.nested-goods-size-view-page .nested-goods-size-matrix input.nested-ro-inp,
.nested-goods-size-view-page .nested-goods-size-matrix input.nested-m-inp {
  font-size: 16px;
}
.nested-size-help-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 22px;
  height: 22px;
  border-radius: 50%;
  border: 1px solid #7a8aa8;
  background: #eef3ff;
  color: #1a2b4d;
  font-weight: bold;
  font-size: 14px;
  line-height: 1;
  cursor: pointer;
  padding: 0;
  vertical-align: middle;
}
.nested-size-help-btn:hover {
  background: #dfe8ff;
  border-color: #5a6a88;
}
.nested-size-help-panel {
  display: none;
  margin-top: 8px;
  padding: 10px 12px;
  border: 1px solid #c5d0e0;
  border-radius: 6px;
  background: #fafbff;
  color: #333;
  font-size: 14px;
  line-height: 1.55;
  max-width: 900px;
}
.nested-size-help-panel.is-open {
  display: block;
}
</style>

<div class="nested-goods-size-view-page" style="max-width:1280px;margin:0 auto;padding:0 8px;text-align:left;">

<div style="margin:8px 0;">
  <a href="<?php echo $this->_var['back_goods_edit']['href']; ?>">&laquo; <?php echo $this->_var['back_goods_edit']['text']; ?></a>
</div>

<?php if ($this->_var['row_count'] == 0 || $this->_var['nested_measure_rows_count'] == 0): ?>
<div class="nested-size-view-help-wrap" style="margin:6px 0 0 0;display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
  <?php if ($this->_var['row_count'] > 0 && $this->_var['nested_measure_rows_count'] == 0): ?>
  <button type="button" id="nestedSizeViewHelpBtn" class="nested-size-help-btn" aria-expanded="false" aria-controls="nestedSizeViewHelpPanel" title="<?php echo htmlspecialchars($this->_var['lang']['nested_size_help_toggle_title']); ?>">?</button>
  <button type="button" id="nestedSaveRowsHintHelpBtn" class="nested-size-help-btn" aria-expanded="false" aria-controls="nestedSaveRowsHintHelpPanel" title="<?php echo htmlspecialchars($this->_var['lang']['nested_size_help_save_rows_hint_title']); ?>">?</button>
  <?php else: ?>
  <button type="button" id="nestedSizeViewHelpBtn" class="nested-size-help-btn" aria-expanded="false" aria-controls="nestedSizeViewHelpPanel" title="<?php echo htmlspecialchars($this->_var['lang']['nested_size_help_toggle_title']); ?>">?</button>
  <?php endif; ?>
</div>
<?php if ($this->_var['row_count'] > 0 && $this->_var['nested_measure_rows_count'] == 0): ?>
<div id="nestedSizeViewHelpPanel" class="nested-size-help-panel" role="region" aria-labelledby="nestedSizeViewHelpBtn">
  <p style="color:#555;margin:0;line-height:1.55;"><?php echo $this->_var['lang']['nested_size_goods_view_edit_hint']; ?></p>
</div>
<div id="nestedSaveRowsHintHelpPanel" class="nested-size-help-panel" role="region" aria-labelledby="nestedSaveRowsHintHelpBtn">
  <p style="color:#555;margin:0;line-height:1.55;"><?php echo $this->_var['lang']['nested_size_goods_rows_save_hint']; ?></p>
</div>
<?php else: ?>
<div id="nestedSizeViewHelpPanel" class="nested-size-help-panel" role="region" aria-labelledby="nestedSizeViewHelpBtn">
  <p style="color:#555;margin:0;line-height:1.55;"><?php echo $this->_var['lang']['nested_size_goods_view_edit_hint']; ?></p>
</div>
<?php endif; ?>
<?php endif; ?>
<script type="text/javascript">
(function () {
  function bindHelpToggle(btnId, panelId) {
    var btn = document.getElementById(btnId);
    var panel = document.getElementById(panelId);
    if (!btn || !panel) {
      return;
    }
    btn.addEventListener('click', function () {
      var open = panel.classList.toggle('is-open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }
  function init() {
    bindHelpToggle('nestedSizeViewHelpBtn', 'nestedSizeViewHelpPanel');
    bindHelpToggle('nestedMeasureHintHelpBtn', 'nestedMeasureHintHelpPanel');
    bindHelpToggle('nestedSaveRowsHintHelpBtn', 'nestedSaveRowsHintHelpPanel');
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
</script>

<?php if (! $this->_var['nested_measure_def_storage_ok']): ?>
<p style="color:#a00;margin:8px 0;padding:10px;background:#fff5f5;border:1px solid #fcc;font-size:12px;line-height:1.55;"><?php echo $this->_var['lang']['nested_size_measure_def_storage_sql_hint']; ?></p>
<?php endif; ?>

<?php if ($this->_var['nested_gen_flash']): ?>
  <?php if ($this->_var['nested_gen_flash']['ok']): ?>
  <p style="color:#080;margin:8px 0;padding:8px;background:#f0fff0;border:1px solid #aca;"><?php echo $this->_var['lang']['nested_size_gen_flash_ok']; ?></p>
  <?php else: ?>
  <p style="color:#a00;margin:8px 0;padding:8px;background:#fff5f5;border:1px solid #fcc;"><?php echo $this->_var['lang']['nested_size_gen_flash_err']; ?><?php if ($this->_var['nested_gen_flash']['msg']): ?>：<?php echo htmlspecialchars($this->_var['nested_gen_flash']['msg']); ?><?php endif; ?></p>
  <?php endif; ?>
<?php endif; ?>
<?php if ($this->_var['nested_size_save_flash']): ?>
  <?php if ($this->_var['nested_size_save_flash'] == 'measure_regen'): ?>
  <p style="color:#080;margin:8px 0;padding:8px;background:#f0fff0;border:1px solid #aca;"><?php echo $this->_var['lang']['nested_size_goods_rows_save_ok_measure_regen']; ?></p>
  <?php else: ?>
  <p style="color:#080;margin:8px 0;padding:8px;background:#f0fff0;border:1px solid #aca;"><?php echo $this->_var['lang']['nested_size_goods_rows_save_ok']; ?></p>
  <?php endif; ?>
<?php endif; ?>

<div class="main-div">
  <?php if ($this->_var['row_count'] == 0 || $this->_var['nested_measure_rows_count'] == 0): ?>
  <p style="font-size:17px;line-height:1.45;"><strong><?php echo htmlspecialchars($this->_var['goods']['goods_name']); ?></strong>（ID: <?php echo $this->_var['goods']['goods_id']; ?>，<?php echo $this->_var['lang']['lab_goods_sn']; ?>: <?php echo htmlspecialchars($this->_var['goods']['goods_sn']); ?>）</p>
  <?php endif; ?>
  <?php if ($this->_var['row_count'] == 0 || $this->_var['nested_measure_rows_count'] == 0): ?>
  <p style="color:#666;font-size:12px;">
    <?php echo $this->_var['lang']['nested_size_goods_rows_count']; ?>：<strong><?php echo $this->_var['row_count']; ?></strong>
    <?php if ($this->_var['goods']['nested_size_confirmed']): ?>
      <span style="color:#080;"><?php echo $this->_var['lang']['nested_size_goods_rows_confirmed']; ?></span>
    <?php else: ?>
      <span style="color:#a60;"><?php echo $this->_var['lang']['nested_size_goods_rows_unconfirmed']; ?></span>
    <?php endif; ?>
  </p>
  <?php endif; ?>

  <?php if ($this->_var['row_count'] > 0 && $this->_var['nested_measure_rows_count'] > 0): ?>
  <div id="nestedSizeMeasurePanel" style="margin:12px 0;padding:10px;border:1px solid #ccc;background:#fafafa;">
    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:8px;">
      <strong style="font-size:17px;"><?php echo $this->_var['lang']['nested_size_view_measure_title']; ?></strong>
      <button type="button" id="nestedMeasureHintHelpBtn" class="nested-size-help-btn" aria-expanded="false" aria-controls="nestedMeasureHintHelpPanel" title="<?php echo htmlspecialchars($this->_var['lang']['nested_size_help_measure_hint_title']); ?>">?</button>
      <button type="button" id="nestedSizeViewHelpBtn" class="nested-size-help-btn" aria-expanded="false" aria-controls="nestedSizeViewHelpPanel" title="<?php echo htmlspecialchars($this->_var['lang']['nested_size_help_toggle_title']); ?>">?</button>
      <button type="button" id="nestedSaveRowsHintHelpBtn" class="nested-size-help-btn" aria-expanded="false" aria-controls="nestedSaveRowsHintHelpPanel" title="<?php echo htmlspecialchars($this->_var['lang']['nested_size_help_save_rows_hint_title']); ?>">?</button>
      <?php if ($this->_var['goods']['goods_type'] > 0): ?>
      <button type="button" class="button" id="nestedOpenTypeParamsBtn" style="margin-left:4px;font-size:14px;" onclick="window.open('nested_size_goods_type.php?act=edit&amp;goods_type_id=<?php echo $this->_var['goods']['goods_type']; ?>', 'nsTypeParam', 'width=1100,height=820,scrollbars=yes,resizable=yes');" title="<?php echo htmlspecialchars($this->_var['lang']['nested_size_view_open_type_params_title']); ?>"><?php echo $this->_var['lang']['nested_size_view_open_type_params_btn']; ?></button>
      <?php endif; ?>
    </div>
    <div id="nestedMeasureHintHelpPanel" class="nested-size-help-panel" role="region" aria-labelledby="nestedMeasureHintHelpBtn">
      <p style="color:#555;margin:0;line-height:1.55;"><?php echo $this->_var['lang']['nested_size_view_measure_hint']; ?></p>
    </div>
    <div id="nestedSizeViewHelpPanel" class="nested-size-help-panel" role="region" aria-labelledby="nestedSizeViewHelpBtn">
      <p style="color:#555;margin:0;line-height:1.55;"><?php echo $this->_var['lang']['nested_size_goods_view_edit_hint']; ?></p>
    </div>
    <div id="nestedSaveRowsHintHelpPanel" class="nested-size-help-panel" role="region" aria-labelledby="nestedSaveRowsHintHelpBtn">
      <p style="color:#555;margin:0;line-height:1.55;"><?php echo $this->_var['lang']['nested_size_goods_rows_save_hint']; ?></p>
    </div>
    <form method="post" action="goods_nested_size.php" id="nestedMeasureRegenForm" data-regen-confirm="<?php echo htmlspecialchars($this->_var['lang']['nested_size_view_measure_regen_confirm']); ?>">
      <input type="hidden" name="act" value="regenerate_with_measure" />
      <input type="hidden" name="goods_id" value="<?php echo $this->_var['goods']['goods_id']; ?>" />
      <table cellspacing="0" cellpadding="4" style="margin:8px 0;border-collapse:collapse;font-size:16px;">
        <tr>
          <th align="left" style="padding:4px 12px 4px 0;"><?php echo $this->_var['lang']['nested_size_view_measure_col_label']; ?></th>
          <th align="left" style="padding:4px 12px 4px 0;"><?php echo $this->_var['lang']['nested_size_view_measure_col_start']; ?></th>
          <th align="left" style="padding:4px 12px 4px 0;"><?php echo $this->_var['lang']['nested_size_view_measure_col_step']; ?></th>
          <th align="left" style="padding:4px 12px 4px 0;"><?php echo $this->_var['lang']['nested_size_view_measure_col_offset']; ?></th>
        </tr>
        <?php $_from = $this->_var['nested_measure_rows']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'mr');if (count($_from)):
    foreach ($_from AS $this->_var['mr']):
?>
        <tr>
          <td><?php echo htmlspecialchars($this->_var['mr']['label']); ?></td>
          <td><input type="text" name="measure_def[<?php echo $this->_var['mr']['id']; ?>][start]" value="<?php echo htmlspecialchars($this->_var['mr']['start']); ?>" size="10" class="nested-m-inp" /></td>
          <td><input type="text" name="measure_def[<?php echo $this->_var['mr']['id']; ?>][step]" value="<?php echo htmlspecialchars($this->_var['mr']['step']); ?>" size="10" class="nested-m-inp" /></td>
          <td><input type="text" name="measure_def[<?php echo $this->_var['mr']['id']; ?>][offset]" value="<?php echo htmlspecialchars($this->_var['mr']['offset']); ?>" size="10" class="nested-m-inp" /></td>
        </tr>
        <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
      </table>
    </form>
      <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-top:8px;">
        <span style="font-size:17px;line-height:1.4;flex:1;min-width:0;"><strong><?php echo htmlspecialchars($this->_var['goods']['goods_name']); ?></strong>（ID: <?php echo $this->_var['goods']['goods_id']; ?>，<?php echo $this->_var['lang']['lab_goods_sn']; ?>: <?php echo htmlspecialchars($this->_var['goods']['goods_sn']); ?>）</span>
        <span style="font-size:16px;color:#666;white-space:nowrap;flex-shrink:0;">
          <?php echo $this->_var['lang']['nested_size_goods_rows_count']; ?>：<strong style="color:#333;"><?php echo $this->_var['row_count']; ?></strong>
          <?php if ($this->_var['goods']['nested_size_confirmed']): ?>
            <span style="color:#080;"><?php echo $this->_var['lang']['nested_size_goods_rows_confirmed']; ?></span>
          <?php else: ?>
            <span style="color:#a60;"><?php echo $this->_var['lang']['nested_size_goods_rows_unconfirmed']; ?></span>
          <?php endif; ?>
        </span>
        <input type="submit" class="button" value="<?php echo $this->_var['lang']['nested_size_view_measure_submit']; ?>" form="nestedMeasureRegenForm" style="flex-shrink:0;font-size:17px;" />
        <input type="submit" class="button" value="<?php echo $this->_var['lang']['nested_size_goods_rows_save_submit']; ?>" form="nestedRowsSaveForm" style="flex-shrink:0;font-size:17px;" />
      </div>
  </div>
  <?php endif; ?>

  <?php if ($this->_var['row_count'] == 0): ?>
    <p style="color:#888;"><?php echo $this->_var['lang']['nested_size_goods_rows_empty']; ?></p>
  <?php else: ?>
  <form method="post" action="goods_nested_size.php" id="nestedRowsSaveForm">
    <input type="hidden" name="act" value="save_rows" />
    <input type="hidden" name="goods_id" value="<?php echo $this->_var['goods']['goods_id']; ?>" />
    <div id="nestedSaveFormMeasureDefClone" style="display:none" aria-hidden="true"></div>
    <?php if ($this->_var['goods']['nested_size_confirmed']): ?>
    <p style="color:#555;font-size:12px;margin:0 0 8px 0;line-height:1.55;padding:8px;background:#f7f9fc;border:1px solid #e2e8f0;border-radius:4px;"><?php echo $this->_var['lang']['nested_size_goods_rows_save_after_confirmed_note']; ?></p>
    <?php endif; ?>
  <div style="overflow-x:auto;width:100%;">
  <table cellspacing="1" cellpadding="6" class="list_table nested-goods-size-matrix" style="width:100%;">
    <tr>
      <th>sort</th>
      <?php $_from = $this->_var['nested_axis_headers']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'hname');if (count($_from)):
    foreach ($_from AS $this->_var['hname']):
?>
      <th><?php echo htmlspecialchars($this->_var['hname']); ?></th>
      <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
      <th data-measure-group="under_bust" style="text-align:center;<?php if (! $this->_var['nested_show_measure_ub']): ?>display:none;<?php endif; ?>"><?php echo htmlspecialchars($this->_var['nested_th_x_range']); ?></th>
      <th data-measure-group="xiongwei" style="text-align:center;<?php if (! $this->_var['nested_show_measure_xw']): ?>display:none;<?php endif; ?>"><?php echo htmlspecialchars($this->_var['nested_th_s_range']); ?></th>
      <?php $_from = $this->_var['nested_measure_extra_keys']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'ek');if (count($_from)):
    foreach ($_from AS $this->_var['ek']):
?>
      <th data-measure-group="extra_<?php echo $this->_var['ek']['id']; ?>" style="text-align:center;<?php if (! $this->_var['ek']['active']): ?>display:none;<?php endif; ?>"><?php echo htmlspecialchars($this->_var['ek']['label']); ?></th>
      <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
      <?php if ($this->_var['has_measure_json'] && $this->_var['show_raw_measure_json']): ?>
      <th>measure_json</th>
      <?php endif; ?>
    </tr>
    <?php $_from = $this->_var['rows']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'r');if (count($_from)):
    foreach ($_from AS $this->_var['r']):
?>
    <tr data-tier-ub="<?php if (isset ( $this->_var['r']['nested_tier_ub'] )): ?><?php echo $this->_var['r']['nested_tier_ub']; ?><?php else: ?>0<?php endif; ?>" data-tier-xw="<?php if (isset ( $this->_var['r']['nested_tier_xw'] )): ?><?php echo $this->_var['r']['nested_tier_xw']; ?><?php else: ?>0<?php endif; ?>">
      <td><?php echo $this->_var['r']['sort_order']; ?></td>
      <?php $_from = $this->_var['nested_axis_headers']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'hname');$this->_foreach['axcol'] = array('total' => count($_from), 'iteration' => 0);
if ($this->_foreach['axcol']['total'] > 0):
    foreach ($_from AS $this->_var['hname']):
        $this->_foreach['axcol']['iteration']++;
?>
      <td>
        <?php if ($this->_foreach['axcol']['iteration'] == 1): ?><?php if ($this->_var['r']['val_band']): ?><?php echo htmlspecialchars($this->_var['r']['val_band']); ?><?php else: ?>—<?php endif; ?>
        <?php elseif ($this->_foreach['axcol']['iteration'] == 2): ?><?php if ($this->_var['r']['val_cup']): ?><?php echo htmlspecialchars($this->_var['r']['val_cup']); ?><?php else: ?>—<?php endif; ?>
        <?php else: ?><?php if ($this->_var['r']['val_style']): ?><?php echo htmlspecialchars($this->_var['r']['val_style']); ?><?php else: ?>—<?php endif; ?>
        <?php endif; ?>
      </td>
      <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
      <td class="nested-m-ub-range" data-measure-group="under_bust" style="text-align:center;<?php if (! $this->_var['nested_show_measure_ub']): ?>display:none;<?php endif; ?>">
        <input type="text" class="nested-ro-inp nested-inp-x-start" name="row[<?php echo $this->_var['r']['id']; ?>][x_start]" value="<?php echo htmlspecialchars($this->_var['r']['in_x_start']); ?>" readonly="readonly" size="5" maxlength="16" style="text-align:center;width:3.8em;" title="<?php echo htmlspecialchars($this->_var['nested_th_x_range']); ?>（起）" />
        <span> – </span>
        <input type="text" class="nested-ro-inp nested-inp-x-end" name="row[<?php echo $this->_var['r']['id']; ?>][x_end]" value="<?php echo htmlspecialchars($this->_var['r']['in_x_end']); ?>" readonly="readonly" size="5" maxlength="16" style="text-align:center;width:3.8em;" title="<?php echo htmlspecialchars($this->_var['nested_th_x_range']); ?>（迄）" />
      </td>
      <td class="nested-m-xw-range" data-measure-group="xiongwei" style="text-align:center;<?php if (! $this->_var['nested_show_measure_xw']): ?>display:none;<?php endif; ?>">
        <input type="text" class="nested-ro-inp nested-inp-s-start" name="row[<?php echo $this->_var['r']['id']; ?>][s_start]" value="<?php echo htmlspecialchars($this->_var['r']['in_s_start']); ?>" readonly="readonly" size="5" maxlength="16" style="text-align:center;width:3.8em;" title="<?php echo htmlspecialchars($this->_var['nested_th_s_range']); ?>（起）" />
        <span> – </span>
        <input type="text" class="nested-ro-inp nested-inp-s-end" name="row[<?php echo $this->_var['r']['id']; ?>][s_end]" value="<?php echo htmlspecialchars($this->_var['r']['in_s_end']); ?>" readonly="readonly" size="5" maxlength="16" style="text-align:center;width:3.8em;" title="<?php echo htmlspecialchars($this->_var['nested_th_s_range']); ?>（迄）" />
      </td>
      <?php $_from = $this->_var['r']['mj_rows']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'mjr');if (count($_from)):
    foreach ($_from AS $this->_var['mjr']):
?>
      <td data-nested-extra="<?php echo htmlspecialchars($this->_var['mjr']['id']); ?>" data-measure-group="extra_<?php echo $this->_var['mjr']['id']; ?>" style="text-align:center;<?php if (! $this->_var['mjr']['active']): ?>display:none;<?php endif; ?>">
        <input type="text" class="nested-ro-inp nested-inp-mj-min" name="row[<?php echo $this->_var['r']['id']; ?>][mj][<?php echo $this->_var['mjr']['id']; ?>][min]" value="<?php echo htmlspecialchars($this->_var['mjr']['min']); ?>" readonly="readonly" size="5" maxlength="16" style="text-align:center;width:3.8em;" />
        <span> – </span>
        <input type="text" class="nested-ro-inp nested-inp-mj-max" name="row[<?php echo $this->_var['r']['id']; ?>][mj][<?php echo $this->_var['mjr']['id']; ?>][max]" value="<?php echo htmlspecialchars($this->_var['mjr']['max']); ?>" readonly="readonly" size="5" maxlength="16" style="text-align:center;width:3.8em;" />
      </td>
      <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
      <?php if ($this->_var['has_measure_json'] && $this->_var['show_raw_measure_json']): ?>
      <td style="max-width:280px;font-size:11px;text-align:left;">
        <textarea class="nested-m-measure-json" readonly="readonly" rows="2" style="width:100%;max-width:260px;font-size:11px;box-sizing:border-box;"><?php echo htmlspecialchars($this->_var['r']['measure_json']); ?></textarea>
      </td>
      <?php endif; ?>
    </tr>
    <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
  </table>
  </div>
    <?php if ($this->_var['nested_measure_rows_count'] == 0): ?>
    <p style="margin:12px 0;"><input type="submit" class="button" value="<?php echo $this->_var['lang']['nested_size_goods_rows_save_submit']; ?>" /></p>
    <?php endif; ?>
  </form>
  <?php endif; ?>
</div>

</div>

<?php if ($this->_var['row_count'] > 0): ?>
<script type="text/javascript">
(function () {
  window.nestedRoResetAll = function (root) {
    var q = root && root.querySelectorAll
      ? root.querySelectorAll('.nested-ro-inp')
      : document.querySelectorAll('.nested-goods-size-matrix .nested-ro-inp');
    for (var i = 0; i < q.length; i++) {
      q[i].readOnly = true;
      q[i].classList.remove('nested-ro-inp-editing');
    }
  };

  function nestedRoBindMatrix() {
    var table = document.querySelector('.nested-goods-size-matrix');
    if (!table) {
      return;
    }
    var els = table.querySelectorAll('.nested-ro-inp');
    for (var i = 0; i < els.length; i++) {
      var el = els[i];
      if (el._nestedRoBound) {
        continue;
      }
      el._nestedRoBound = true;
      el.addEventListener('mousedown', function () {
        if (this.readOnly) {
          this.removeAttribute('readonly');
          this.classList.add('nested-ro-inp-editing');
        }
      });
      el.addEventListener('blur', function () {
        this.setAttribute('readonly', 'readonly');
        this.classList.remove('nested-ro-inp-editing');
      });
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', nestedRoBindMatrix);
  } else {
    nestedRoBindMatrix();
  }
})();
</script>
<?php endif; ?>

<?php if ($this->_var['row_count'] > 0 && $this->_var['nested_measure_rows_count'] > 0): ?>
<script type="text/javascript">
(function () {
  function nestedCopyMeasureDefIntoSaveForm() {
    var regen = document.getElementById('nestedMeasureRegenForm');
    var saveForm = document.getElementById('nestedRowsSaveForm');
    var box = document.getElementById('nestedSaveFormMeasureDefClone');
    if (!regen || !saveForm || !box) {
      return;
    }
    box.innerHTML = '';
    var inputs = regen.querySelectorAll('input[name^="measure_def["]');
    for (var i = 0; i < inputs.length; i++) {
      var inp = inputs[i];
      var h = document.createElement('input');
      h.type = 'hidden';
      h.name = inp.name;
      h.value = inp.value;
      box.appendChild(h);
    }
  }
  function nestedBindSaveFormMeasureDef() {
    var saveForm = document.getElementById('nestedRowsSaveForm');
    if (!saveForm) {
      return;
    }
    saveForm.addEventListener('submit', function () {
      nestedCopyMeasureDefIntoSaveForm();
    });
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', nestedBindSaveFormMeasureDef);
  } else {
    nestedBindSaveFormMeasureDef();
  }
})();
</script>
<?php endif; ?>

<?php if ($this->_var['row_count'] > 0 && $this->_var['nested_measure_rows_count'] > 0): ?>
<script type="text/javascript">
(function () {
  var measureKeys = <?php echo $this->_var['nested_measure_keys_json']; ?>;
  var extraIds = <?php echo $this->_var['nested_measure_extra_ids_json']; ?>;
  var hardDefaults = <?php echo $this->_var['nested_measure_hard_defaults_json']; ?>;
  var ubInKeys = <?php if ($this->_var['nested_measure_has_ub_key']): ?>true<?php else: ?>false<?php endif; ?>;
  var xwInKeys = <?php if ($this->_var['nested_measure_has_xw_key']): ?>true<?php else: ?>false<?php endif; ?>;
  var hasMj = <?php if ($this->_var['has_measure_json']): ?>true<?php else: ?>false<?php endif; ?>;
  var showRawMj = <?php if ($this->_var['has_measure_json'] && $this->_var['show_raw_measure_json']): ?>true<?php else: ?>false<?php endif; ?>;

  function nestedMeasureMergeDefaults(parsed, keys, defaults) {
    var out = {};
    for (var i = 0; i < keys.length; i++) {
      var mk = keys[i];
      var p = parsed[mk] && typeof parsed[mk] === 'object' ? parsed[mk] : {};
      out[mk] = {
        start: p.start != null ? p.start : null,
        step: p.step != null ? p.step : null,
        offset: p.offset != null ? p.offset : null
      };
      var d = defaults[mk];
      if (!d || typeof d !== 'object') {
        continue;
      }
      if (out[mk].start == null && d.start != null) {
        out[mk].start = parseFloat(d.start);
      }
      if (out[mk].step == null && d.step != null) {
        out[mk].step = parseFloat(d.step);
      }
      if (out[mk].offset == null && d.offset != null) {
        out[mk].offset = parseFloat(d.offset);
      }
    }
    return out;
  }

  function parseInputs(form, keys) {
    var raw = {};
    for (var i = 0; i < keys.length; i++) {
      var mk = keys[i];
      var sEl = form.querySelector('input[name="measure_def[' + mk + '][start]"]');
      var pEl = form.querySelector('input[name="measure_def[' + mk + '][step]"]');
      var oEl = form.querySelector('input[name="measure_def[' + mk + '][offset]"]');
      var sv = sEl && String(sEl.value).replace(/^\s+|\s+$/g, '') !== ''
        ? parseFloat(String(sEl.value).replace(',', '.')) : null;
      var pv = pEl && String(pEl.value).replace(/^\s+|\s+$/g, '') !== ''
        ? parseFloat(String(pEl.value).replace(',', '.')) : null;
      var ov = oEl && String(oEl.value).replace(/^\s+|\s+$/g, '') !== ''
        ? parseFloat(String(oEl.value).replace(',', '.')) : null;
      if (sv !== null && isNaN(sv)) {
        sv = null;
      }
      if (pv !== null && isNaN(pv)) {
        pv = null;
      }
      if (ov !== null && isNaN(ov)) {
        ov = null;
      }
      raw[mk] = {start: sv, step: pv, offset: ov};
    }
    return raw;
  }

  function tierGapFromStep(step) {
    var st = Math.abs(parseFloat(step));
    if (isNaN(st) || st < 1e-12) {
      return 1;
    }
    var d;
    for (d = 0; d <= 8; d++) {
      var k = Math.pow(10, d);
      var r = Math.round(st * k);
      var tol = 1e-5 * Math.max(1, st);
      if (Math.abs(st - r / k) < tol) {
        return Math.pow(10, -d);
      }
    }
    return 0.01;
  }

  function tieredRange(start, step, tier) {
    tier = Math.max(0, parseInt(tier, 10) || 0);
    if (start == null || step == null) {
      return {lo: null, hi: null};
    }
    var a = parseFloat(start);
    var st = parseFloat(step);
    if (isNaN(a) || isNaN(st) || Math.abs(a) < 1e-9 || Math.abs(st) < 1e-9) {
      return {lo: null, hi: null};
    }
    var gap = tierGapFromStep(st);
    var lo = a + tier * (st + gap);
    var hi = lo + st;
    return {lo: lo, hi: hi};
  }

  function rowMeasuresFromDefTiered(mdef, keys, tierUb, tierXw) {
    if (tierXw == null || tierXw === '') {
      tierXw = tierUb;
    }
    var xStart = null;
    var xEnd = null;
    var sStart = null;
    var sEnd = null;
    var mj = {};
    function applyOffset(lo, hi, offRaw) {
      var off = offRaw != null && offRaw !== '' ? parseFloat(offRaw) : 0;
      if (isNaN(off)) {
        off = 0;
      }
      if (lo == null || hi == null) {
        return {lo: lo, hi: hi};
      }
      return {lo: lo + off, hi: hi + off};
    }
    for (var i = 0; i < keys.length; i++) {
      var mk = keys[i];
      var def = mdef[mk];
      if (!def || typeof def !== 'object') {
        continue;
      }
      var start = def.start;
      var step = def.step;
      if (start == null || step == null) {
        continue;
      }
      var a = parseFloat(start);
      var st = parseFloat(step);
      if (isNaN(a) || isNaN(st)) {
        continue;
      }
      if (Math.abs(a) < 1e-9 || Math.abs(st) < 1e-9) {
        continue;
      }
      var offRaw = def.offset;
      if (mk === 'under_bust') {
        var xr = tieredRange(start, step, tierUb);
        var xr2 = applyOffset(xr.lo, xr.hi, offRaw);
        xStart = xr2.lo;
        xEnd = xr2.hi;
      } else if (mk === 'xiongwei') {
        var tu0 = Math.max(0, parseInt(tierUb, 10) || 0);
        var offXw = offRaw != null && offRaw !== '' ? parseFloat(offRaw) : 0;
        if (isNaN(offXw)) {
          offXw = 0;
        }
        var adjStartXw = parseFloat(start) + tu0 * offXw;
        var sr = tieredRange(adjStartXw, step, tierXw);
        sStart = sr.lo;
        sEnd = sr.hi;
      } else {
        var er = tieredRange(start, step, tierUb);
        var er2 = applyOffset(er.lo, er.hi, offRaw);
        if (er2.lo != null && er2.hi != null) {
          mj[mk] = {min: er2.lo, max: er2.hi};
        }
      }
    }
    var mjStr = '';
    var k0;
    for (k0 in mj) {
      if (mj.hasOwnProperty(k0)) {
        mjStr = JSON.stringify(mj);
        break;
      }
    }
    return {
      x_start: xStart,
      x_end: xEnd,
      s_start: sStart,
      s_end: sEnd,
      measure_json: mjStr,
      mj: mj
    };
  }

  function fmtNumDisplay(v) {
    if (v === null || v === undefined || (typeof v === 'number' && isNaN(v))) {
      return '';
    }
    var s = String(v).replace(/^\s+|\s+$/g, '');
    if (s === '') {
      return '';
    }
    var n = parseFloat(s.replace(',', '.'));
    if (isNaN(n) || Math.abs(n) < 1e-9) {
      return '';
    }
    if (Math.abs(n - Math.round(n)) < 1e-6) {
      return String(Math.round(n));
    }
    var fs = n.toFixed(4);
    fs = fs.replace(/\.?0+$/, '');
    return fs;
  }

  function fmtRange(lo, hi) {
    var a = fmtNumDisplay(lo);
    var b = fmtNumDisplay(hi);
    if (a === '' || b === '') {
      return '';
    }
    return a + ' – ' + b;
  }

  function setGroupVisible(group, visible) {
    var els = document.querySelectorAll('[data-measure-group="' + group + '"]');
    for (var i = 0; i < els.length; i++) {
      els[i].style.display = visible ? '' : 'none';
    }
  }

  function measureKeyInList(mk) {
    return measureKeys.indexOf(mk) >= 0;
  }

  function nestedMeasureGroupActive(merged, mk) {
    if (!measureKeyInList(mk) || !merged[mk] || typeof merged[mk] !== 'object') {
      return false;
    }
    var st = merged[mk].start;
    var sp = merged[mk].step;
    if (st == null || sp == null) {
      return false;
    }
    var a = parseFloat(st);
    var b = parseFloat(sp);
    if (isNaN(a) || isNaN(b)) {
      return false;
    }
    if (Math.abs(a) < 1e-9 || Math.abs(b) < 1e-9) {
      return false;
    }
    return true;
  }

  function refreshPreview() {
    var form = document.getElementById('nestedMeasureRegenForm');
    if (!form) {
      return;
    }
    var parsed = parseInputs(form, measureKeys);
    var merged = nestedMeasureMergeDefaults(parsed, measureKeys, hardDefaults);
    var table = document.querySelector('.nested-goods-size-matrix');
    if (table) {
      var trs = table.querySelectorAll('tr');
      for (var ri = 1; ri < trs.length; ri++) {
        var tr = trs[ri];
        var tUb = tr.getAttribute('data-tier-ub');
        var tXw = tr.getAttribute('data-tier-xw');
        var m = rowMeasuresFromDefTiered(merged, measureKeys, tUb, tXw);
        var ixs = tr.querySelector('.nested-inp-x-start');
        var ixe = tr.querySelector('.nested-inp-x-end');
        var iss = tr.querySelector('.nested-inp-s-start');
        var ise = tr.querySelector('.nested-inp-s-end');
        if (ixs && ixe) {
          ixs.value = fmtNumDisplay(m.x_start) || '';
          ixe.value = fmtNumDisplay(m.x_end) || '';
        }
        if (iss && ise) {
          iss.value = fmtNumDisplay(m.s_start) || '';
          ise.value = fmtNumDisplay(m.s_end) || '';
        }
        if (showRawMj) {
          var elMj = tr.querySelector('textarea.nested-m-measure-json');
          if (elMj) {
            elMj.value = m.measure_json ? m.measure_json : '';
          }
        }
        if (extraIds && extraIds.length) {
          for (var j = 0; j < extraIds.length; j++) {
            var ek = extraIds[j];
            var cell = tr.querySelector('td[data-nested-extra="' + ek + '"]');
            if (!cell) {
              continue;
            }
            var imin = cell.querySelector('.nested-inp-mj-min');
            var imax = cell.querySelector('.nested-inp-mj-max');
            if (imin && imax) {
              if (m.mj && m.mj[ek]) {
                imin.value = fmtNumDisplay(m.mj[ek].min) || '';
                imax.value = fmtNumDisplay(m.mj[ek].max) || '';
              } else {
                imin.value = '';
                imax.value = '';
              }
            }
          }
        }
      }
    }

    if (table && typeof window.nestedRoResetAll === 'function') {
      window.nestedRoResetAll(table);
    }

    var showUb = !ubInKeys || nestedMeasureGroupActive(merged, 'under_bust');
    var showXw = !xwInKeys || nestedMeasureGroupActive(merged, 'xiongwei');
    setGroupVisible('under_bust', showUb);
    setGroupVisible('xiongwei', showXw);
    if (extraIds && extraIds.length) {
      for (var k = 0; k < extraIds.length; k++) {
        var eid = extraIds[k];
        setGroupVisible('extra_' + eid, nestedMeasureGroupActive(merged, eid));
      }
    }
  }

  function init() {
    var form = document.getElementById('nestedMeasureRegenForm');
    if (!form) {
      return;
    }
    form.addEventListener('input', refreshPreview);
    form.addEventListener('change', refreshPreview);
    form.addEventListener('submit', function (e) {
      var msg = form.getAttribute('data-regen-confirm');
      if (msg && !window.confirm(msg)) {
        e.preventDefault();
        return false;
      }
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
</script>
<?php endif; ?>


<script type="text/javascript">
(function () {
  window.addEventListener('pagehide', function (ev) {
    if (ev.persisted) {
      return;
    }
    try {
      if (window.opener && !window.opener.closed) {
        window.opener.location.reload();
      }
    } catch (e) {}
  });
})();
</script>

<?php  echo $this->fetch("pagefooter.htm"); ?>
