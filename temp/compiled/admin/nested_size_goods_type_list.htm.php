<?php if ($this->_var['full_page']): ?>
<?php  echo $this->fetch("pageheader.htm"); ?>
<?php endif; ?>

<div style="margin:8px 0;">
  <a href="garment_size_guide.php?act=list" class="action-link"><?php echo $this->_var['lang']['garment_size_guide_list']; ?> &raquo;</a>
</div>

<div style="margin:8px 0;color:#666;">
  <?php echo $this->_var['lang']['nested_size_goods_type_list_hint']; ?>
</div>

<div class="main-div">
  <table cellspacing="1" cellpadding="3" width="100%">
    <tr>
      <th><?php echo $this->_var['lang']['garment_size_guide_col_type_id']; ?></th>
      <th><?php echo $this->_var['lang']['garment_size_guide_col_type_name']; ?></th>
      <th><?php echo $this->_var['lang']['nested_size_col_enabled']; ?></th>
      <th><?php echo $this->_var['lang']['nested_size_col_axes']; ?></th>
      <th><?php echo $this->_var['lang']['nested_size_col_measure_keys']; ?></th>
      <th><?php echo $this->_var['lang']['nested_size_col_updated']; ?></th>
      <th><?php echo $this->_var['lang']['handler']; ?></th>
    </tr>
    <?php $_from = $this->_var['type_rows']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'row');if (count($_from)):
    foreach ($_from AS $this->_var['row']):
?>
    <tr align="center">
      <td><?php echo $this->_var['row']['cat_id']; ?></td>
      <td align="left"><?php echo htmlspecialchars($this->_var['row']['cat_name']); ?></td>
      <td>
        <?php if ($this->_var['row']['cfg_exists']): ?>
          <?php if ($this->_var['row']['enabled']): ?><?php echo $this->_var['lang']['yes']; ?><?php else: ?><?php echo $this->_var['lang']['no']; ?><?php endif; ?>
        <?php else: ?>
          <span style="color:#999"><?php echo $this->_var['lang']['nested_size_not_configured']; ?></span>
        <?php endif; ?>
      </td>
      <td align="left" style="font-size:12px;">
        <?php if ($this->_var['row']['cfg_exists']): ?>
          <?php echo htmlspecialchars($this->_var['row']['axes_display']); ?>
        <?php else: ?>
          —
        <?php endif; ?>
      </td>
      <td align="left" style="font-size:11px;">
        <?php if ($this->_var['row']['cfg_exists']): ?>
          <?php echo htmlspecialchars($this->_var['row']['measure_display']); ?>
        <?php else: ?>
          —
        <?php endif; ?>
      </td>
      <td><?php if ($this->_var['row']['updated_at_text']): ?><?php echo $this->_var['row']['updated_at_text']; ?><?php else: ?>—<?php endif; ?></td>
      <td>
        <a href="nested_size_goods_type.php?act=edit&goods_type_id=<?php echo $this->_var['row']['cat_id']; ?>"><?php echo $this->_var['lang']['edit']; ?></a>
      </td>
    </tr>
    <?php endforeach; else: ?>
    <tr><td colspan="7"><?php echo $this->_var['lang']['no_records']; ?></td></tr>
    <?php endif; unset($_from); ?><?php $this->pop_vars();; ?>
  </table>
</div>

<?php if ($this->_var['full_page']): ?>
<?php  echo $this->fetch("pagefooter.htm"); ?>
<?php endif; ?>
