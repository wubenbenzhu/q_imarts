<?php if ($this->_var['full_page']): ?><?php  echo $this->fetch("pageheader.htm"); ?><?php endif; ?>

<div class="main-div">
  <p style="margin:0 0 10px 0;"><?php echo $this->_var['lang']['goods_type_convert_intro']; ?></p>
  <p style="margin:0 0 12px 0;"><a href="goods_type_convert.php?act=list"><?php echo $this->_var['lang']['goods_type_convert_list']; ?></a></p>
  <form action="goods_type_convert.php" method="get" style="margin-bottom:16px;">
    <input type="hidden" name="act" value="edit" />
    <label><?php echo $this->_var['lang']['goods_type_convert_goods_id']; ?></label>
    <input type="text" name="goods_id" value="<?php echo $this->_var['goods_id']; ?>" size="10" />
    <input type="submit" value="<?php echo $this->_var['lang']['goods_type_convert_btn_load']; ?>" class="button" />
  </form>

  <?php if ($this->_var['load_error_msg']): ?>
  <p style="color:#c00;"><?php echo $this->_var['load_error_msg']; ?></p>
  <?php endif; ?>

  <?php if ($this->_var['ctx']): ?>
  <?php if ($this->_var['gtc_pending_restore']): ?>
  <div style="margin:0 0 16px 0;padding:10px 12px;background:#fff8e6;border:1px solid #e6d08c;">
    <p style="margin:0 0 8px 0;"><?php echo $this->_var['lang']['goods_type_convert_restore_intro']; ?></p>
    <p style="margin:0 0 8px 0;color:#333;font-size:12px;">
      <?php echo $this->_var['lang']['goods_type_convert_restore_from']; ?> <strong><?php echo $this->_var['gtc_pending_restore']['source_cat_id']; ?></strong>
      <?php echo $this->_var['lang']['goods_type_convert_restore_arrow']; ?>
      <strong><?php echo $this->_var['gtc_pending_restore']['target_cat_id']; ?></strong>
      （log_id=<?php echo $this->_var['gtc_pending_restore']['log_id']; ?>）
    </p>
    <form action="goods_type_convert.php" method="post" style="margin:0;" onsubmit="return confirm('<?php echo htmlspecialchars($this->_var['lang']['goods_type_convert_restore_confirm_js']); ?>');">
      <input type="hidden" name="act" value="restore" />
      <input type="hidden" name="goods_id" value="<?php echo $this->_var['ctx']['goods']['goods_id']; ?>" />
      <input type="submit" value="<?php echo $this->_var['lang']['goods_type_convert_btn_restore']; ?>" class="button" />
    </form>
  </div>
  <?php endif; ?>
  <form action="<?php echo $this->_var['form_action']; ?>" method="post" id="gtc-form">
    <input type="hidden" name="goods_id" value="<?php echo $this->_var['ctx']['goods']['goods_id']; ?>" />
    <table cellspacing="1" cellpadding="4" width="100%" class="tableForm">
      <tr>
        <td width="18%"><strong><?php echo $this->_var['lang']['goods_type_convert_current_type']; ?></strong></td>
        <td><?php echo htmlspecialchars($this->_var['ctx']['type_name']); ?> (cat_id=<?php echo $this->_var['ctx']['goods']['goods_type']; ?>)</td>
      </tr>
      <tr>
        <td><strong><?php echo $this->_var['lang']['goods_type_convert_goods_name']; ?></strong></td>
        <td><?php echo htmlspecialchars($this->_var['ctx']['goods']['goods_name']); ?> (<?php echo htmlspecialchars($this->_var['ctx']['goods']['goods_sn']); ?>)</td>
      </tr>
      <tr>
        <td><strong><?php echo $this->_var['lang']['goods_type_convert_target_type']; ?></strong></td>
        <td>
          <select name="target_cat_id" onchange="if(this.form.goods_id.value){location.href='goods_type_convert.php?act=edit&goods_id='+encodeURIComponent(this.form.goods_id.value)+'&target_cat_id='+encodeURIComponent(this.value);}">
            <?php $_from = $this->_var['target_types']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'gt');if (count($_from)):
    foreach ($_from AS $this->_var['gt']):
?>
            <option value="<?php echo $this->_var['gt']['cat_id']; ?>" <?php if ($this->_var['target_cat_id'] == $this->_var['gt']['cat_id']): ?>selected="selected"<?php endif; ?>><?php echo htmlspecialchars($this->_var['gt']['cat_name']); ?> (<?php echo $this->_var['gt']['cat_id']; ?>)</option>
            <?php endforeach; else: ?>
            <option value="0"><?php echo $this->_var['lang']['no_records']; ?></option>
            <?php endif; unset($_from); ?><?php $this->pop_vars();; ?>
          </select>
        </td>
      </tr>
    </table>

    <h4 style="margin:16px 0 8px 0;"><?php echo $this->_var['lang']['goods_type_convert_map_title']; ?></h4>
    <p style="color:#666;font-size:12px;margin:0 0 8px 0;"><?php echo $this->_var['lang']['goods_type_convert_map_hint']; ?></p>
    <p style="color:#a60;font-size:12px;margin:0 0 8px 0;"><?php echo $this->_var['gtc_hint_select_only']; ?></p>
    <p id="gtc-inline-msg" style="display:none;color:#c00;font-size:13px;margin:0 0 8px 0;font-weight:bold;"></p>
    <p style="margin:0 0 10px 0;">
      <input type="button" value="<?php echo $this->_var['lang']['goods_type_convert_sync_first_btn']; ?>" class="button" onclick="gtcApplyFirstAttrToAll();" />
      <span style="color:#666;font-size:12px;margin-left:10px;"><?php echo $this->_var['lang']['goods_type_convert_sync_first_hint']; ?></span>
    </p>
    <p style="color:#666;font-size:12px;margin:0 0 8px 0;"><?php echo $this->_var['lang']['goods_type_convert_en_map_hint']; ?></p>
    <table cellspacing="1" cellpadding="4" width="100%" class="tableForm">
      <tr>
        <th><?php echo $this->_var['lang']['goods_type_convert_col_old_id']; ?></th>
        <th><?php echo $this->_var['lang']['goods_type_convert_col_attr']; ?></th>
        <th><?php echo $this->_var['lang']['goods_type_convert_col_old_val']; ?></th>
        <th><?php echo $this->_var['lang']['goods_type_convert_col_target_attr']; ?></th>
        <th><?php echo $this->_var['lang']['goods_type_convert_col_new_val']; ?></th>
        <th><?php echo $this->_var['lang']['goods_type_convert_col_new_val_en']; ?></th>
      </tr>
      <?php $_from = $this->_var['ctx']['attrs']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'row');if (count($_from)):
    foreach ($_from AS $this->_var['row']):
?>
      <tr class="gtc-map-row" data-gtid="<?php echo $this->_var['row']['goods_attr_id']; ?>">
        <td><?php echo $this->_var['row']['goods_attr_id']; ?></td>
        <td><?php echo htmlspecialchars($this->_var['row']['attr_name']); ?> <?php if ($this->_var['row']['attr_type'] == 1): ?><span style="color:#080;">(<?php echo $this->_var['lang']['goods_type_convert_spec']; ?>)</span><?php else: ?>(<?php echo $this->_var['lang']['goods_type_convert_attr']; ?>)<?php endif; ?></td>
        <td><?php echo htmlspecialchars($this->_var['row']['attr_value']); ?></td>
        <td>
          <select name="map[<?php echo $this->_var['row']['goods_attr_id']; ?>][attr_id]" <?php if ($this->_var['gtc_first_goods_attr_id'] == $this->_var['row']['goods_attr_id']): ?>id="gtc_first_attr_select" onchange="gtcApplyFirstAttrToAll();"<?php endif; ?>>
            <option value="0"><?php echo $this->_var['lang']['select_please']; ?></option>
            <?php $_from = $this->_var['target_attrs']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'ta');if (count($_from)):
    foreach ($_from AS $this->_var['ta']):
?>
            <option value="<?php echo $this->_var['ta']['attr_id']; ?>"><?php echo htmlspecialchars($this->_var['ta']['attr_name']); ?> (<?php echo $this->_var['ta']['attr_id']; ?>)</option>
            <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
          </select>
        </td>
        <td><input type="text" name="map[<?php echo $this->_var['row']['goods_attr_id']; ?>][attr_value]" value="<?php echo htmlspecialchars($this->_var['row']['attr_value']); ?>" size="24" /></td>
        <td><input type="text" name="map[<?php echo $this->_var['row']['goods_attr_id']; ?>][attr_value_en]" value="<?php echo htmlspecialchars($this->_var['row']['attr_value_en']); ?>" size="20" /></td>
      </tr>
      <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
    </table>

    <p style="margin-top:16px;">
      <input type="submit" value="<?php echo $this->_var['lang']['goods_type_convert_btn_preview']; ?>" class="button" />
      <a href="goods.php?act=edit&amp;goods_id=<?php echo $this->_var['ctx']['goods']['goods_id']; ?>" style="margin-left:12px;"><?php echo $this->_var['lang']['goods_type_convert_back_goods']; ?></a>
    </p>
  </form>
  <script type="text/javascript">var gtcAttrEnMap = <?php echo $this->_var['gtc_attr_en_map_json']; ?>;</script>
  <script type="text/javascript">var gtcTargetAttrMeta = <?php echo $this->_var['gtc_target_attr_meta_json']; ?>;</script>
  <script type="text/javascript">var gtcLangJs = <?php echo $this->_var['gtc_js_lang_json']; ?>;</script>
  
  <style type="text/css">.gtc-map-row.gtc-row-invalid td {background:#ffecec !important;}</style>
  <script type="text/javascript">
  function gtcFmt2(tpl, a, b) {
    var s = String(tpl);
    s = s.replace('%s', a);
    s = s.replace('%s', b);
    return s;
  }
  function gtcJsValInList(val, cn, cnRaw) {
    var v = String(val).trim();
    if (!v) return false;
    cn = cn || [];
    cnRaw = cnRaw || [];
    var i;
    for (i = 0; i < cn.length; i++) if (cn[i] === v) return true;
    for (i = 0; i < cnRaw.length; i++) if (cnRaw[i] === v) return true;
    return false;
  }
  function gtcClearRowInvalid() {
    var form = document.getElementById('gtc-form');
    if (!form) return;
    var rows = form.querySelectorAll('tr.gtc-map-row');
    var i;
    for (i = 0; i < rows.length; i++) {
      rows[i].className = rows[i].className.replace(/\bgtc-row-invalid\b/g, '').replace(/\s+/g, ' ').trim();
    }
  }
  function gtcValidateAll() {
    var form = document.getElementById('gtc-form');
    if (!form) return {ok: true};
    gtcClearRowInvalid();
    var sels = form.querySelectorAll('select[name*="[attr_id]"]');
    var i;
    for (i = 0; i < sels.length; i++) {
      var sel = sels[i];
      var m = sel.name.match(/^map\[(\d+)\]/);
      if (!m) continue;
      var gid = m[1];
      var aid = parseInt(sel.value, 10);
      var zhIn = form.querySelector('input[name="map[' + gid + '][attr_value]"]');
      var enIn = form.querySelector('input[name="map[' + gid + '][attr_value_en]"]');
      if (!aid || aid <= 0) {
        var row = form.querySelector('tr[data-gtid="' + gid + '"]');
        if (row) row.className = (row.className + ' gtc-row-invalid').trim();
        return {ok: false, msg: gtcLangJs.err_select_empty, firstGid: gid};
      }
      if (!zhIn || !String(zhIn.value).trim()) {
        var row = form.querySelector('tr[data-gtid="' + gid + '"]');
        if (row) row.className = (row.className + ' gtc-row-invalid').trim();
        return {ok: false, msg: gtcLangJs.err_select_empty, firstGid: gid};
      }
      var meta = gtcTargetAttrMeta[String(aid)];
      if (!meta || !meta.is_select) continue;
      if (!gtcJsValInList(zhIn.value, meta.cn, meta.cn_raw)) {
        var row = form.querySelector('tr[data-gtid="' + gid + '"]');
        if (row) row.className = (row.className + ' gtc-row-invalid').trim();
        return {ok: false, msg: gtcFmt2(gtcLangJs.err_cn, meta.name || '', zhIn.value), firstGid: gid};
      }
      if (meta.en && meta.en.length && enIn && String(enIn.value).trim() !== '') {
        if (!gtcJsValInList(enIn.value, meta.en, meta.en_raw)) {
          var row = form.querySelector('tr[data-gtid="' + gid + '"]');
          if (row) row.className = (row.className + ' gtc-row-invalid').trim();
          return {ok: false, msg: gtcFmt2(gtcLangJs.err_en, meta.name || '', enIn.value), firstGid: gid};
        }
      }
    }
    return {ok: true};
  }
  function gtcOnGtcFormSubmit(e) {
    var r = gtcValidateAll();
    if (!r.ok) {
      if (e && e.preventDefault) e.preventDefault();
      var el = document.getElementById('gtc-inline-msg');
      if (el) {
        el.style.display = 'block';
        el.innerHTML = r.msg;
      }
      if (r.firstGid) {
        var row = document.querySelector('#gtc-form tr[data-gtid="' + r.firstGid + '"]');
        if (row && row.scrollIntoView) row.scrollIntoView(false);
      }
      return false;
    }
    var el = document.getElementById('gtc-inline-msg');
    if (el) el.style.display = 'none';
    return true;
  }
  function gtcResolveEn(aid, zh) {
    if (!aid || zh === undefined || zh === null) return '';
    var z = String(zh).trim();
    if (z === '') return '';
    if (gtcAttrEnMap) {
      var m = gtcAttrEnMap[aid];
      if (m) {
        if (m[z] !== undefined && m[z] !== '') return m[z];
        for (var k in m) {
          if (Object.prototype.hasOwnProperty.call(m, k)) {
            if (String(k).trim() === z) return m[k];
            if (String(k).toLowerCase() === z.toLowerCase()) return m[k];
          }
        }
      }
    }
    return gtcFallbackEnFromZh(z);
  }
  function gtcFallbackEnFromZh(z) {
    var s = String(z).trim();
    if (s === '') return '';
    if (s.length > 48) return '';
    if (/^[A-Za-z0-9][A-Za-z0-9\/\-\.\s]*$/.test(s)) {
      return s.replace(/\s+/g, ' ').trim();
    }
    return '';
  }
  function gtcFillOneEn(gid) {
    var form = document.getElementById('gtc-form');
    if (!form) return;
    var sel = form.querySelector('select[name="map[' + gid + '][attr_id]"]');
    var zhIn = form.querySelector('input[name="map[' + gid + '][attr_value]"]');
    var enIn = form.querySelector('input[name="map[' + gid + '][attr_value_en]"]');
    if (!sel || !zhIn || !enIn) return;
    var aid = parseInt(sel.value, 10);
    if (!aid) return;
    var x = gtcResolveEn(aid, zhIn.value);
    if (x) enIn.value = x;
  }
  function gtcFillAllEnFromZh() {
    var form = document.getElementById('gtc-form');
    if (!form) return;
    var zhs = form.querySelectorAll('input[name*="[attr_value]"]');
    var i;
    for (i = 0; i < zhs.length; i++) {
      if (zhs[i].name.indexOf('attr_value_en') >= 0) continue;
      var m = zhs[i].name.match(/^map\[(\d+)\]\[attr_value\]$/);
      if (m) gtcFillOneEn(m[1]);
    }
  }
  function gtcApplyFirstAttrToAll() {
    var first = document.getElementById('gtc_first_attr_select');
    var form = document.getElementById('gtc-form');
    if (!first || !form) return;
    var v = first.value;
    if (!v || v === '0') return;
    var sels = form.querySelectorAll('select[name*="[attr_id]"]');
    var i;
    for (i = 0; i < sels.length; i++) {
      sels[i].value = v;
    }
    var zhs = form.querySelectorAll('input[name*="[attr_value]"]');
    for (i = 0; i < zhs.length; i++) {
      if (zhs[i].name.indexOf('attr_value_en') >= 0) continue;
      var m = zhs[i].name.match(/^map\[(\d+)\]\[attr_value\]$/);
      if (m) gtcFillOneEn(m[1]);
    }
    gtcClearRowInvalid();
    var msg = document.getElementById('gtc-inline-msg');
    if (msg) msg.style.display = 'none';
  }
  function gtcInitGtcForm() {
    var form = document.getElementById('gtc-form');
    if (!form) return;
    form.onsubmit = function(ev) {return gtcOnGtcFormSubmit(ev);};
    var sels = form.querySelectorAll('select[name*="[attr_id]"]');
    var i;
    for (i = 0; i < sels.length; i++) {
      (function(sel) {
        if (sel.id === 'gtc_first_attr_select') return;
        sel.onchange = function() {
          var n = sel.name.match(/^map\[(\d+)\]/);
          if (n) {
            gtcFillOneEn(n[1]);
            gtcClearRowInvalid();
            var msg = document.getElementById('gtc-inline-msg');
            if (msg) msg.style.display = 'none';
          }
        };
      })(sels[i]);
    }
    var zhs = form.querySelectorAll('input[name*="[attr_value]"]');
    for (i = 0; i < zhs.length; i++) {
      (function(inp) {
        if (inp.name.indexOf('attr_value_en') >= 0) return;
        inp.onblur = function() {
          var n = inp.name.match(/^map\[(\d+)\]/);
          if (n) gtcFillOneEn(n[1]);
          gtcClearRowInvalid();
          var msg = document.getElementById('gtc-inline-msg');
          if (msg) msg.style.display = 'none';
        };
      })(zhs[i]);
    }
    gtcFillAllEnFromZh();
  }
  if (window.addEventListener) {
    window.addEventListener('load', gtcInitGtcForm);
  } else if (window.attachEvent) {
    window.attachEvent('onload', gtcInitGtcForm);
  }
  </script>
  
  <?php elseif ($this->_var['goods_id'] > 0 && ! $this->_var['ctx'] && ! $this->_var['load_error_msg']): ?>
  <p style="color:#999;"><?php echo $this->_var['lang']['goods_type_convert_load_hint']; ?></p>
  <?php else: ?>
  <p style="color:#999;"><?php echo $this->_var['lang']['goods_type_convert_enter_id']; ?></p>
  <?php endif; ?>
</div>

<?php if ($this->_var['full_page']): ?><?php  echo $this->fetch("pagefooter.htm"); ?><?php endif; ?>
