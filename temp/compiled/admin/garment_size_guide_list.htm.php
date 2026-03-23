<?php if ($this->_var['full_page']): ?>
<?php  echo $this->fetch("pageheader.htm"); ?>
<?php endif; ?>

<?php if ($this->_var['garment_sql_upgrade_hint']): ?>
<div style="color:#c00;padding:10px;margin-bottom:10px;background:#fff5f5;border:1px solid #fcc;">
  <?php echo $this->_var['garment_sql_upgrade_hint']; ?>
</div>
<?php endif; ?>

<div style="margin:8px 0;">
  <a href="garment_size_guide.php?act=list_goods" class="action-link"><?php echo $this->_var['lang']['garment_size_guide_goods_list']; ?> &raquo;</a>
  &nbsp;|&nbsp;
  <a href="nested_size_goods_type.php?act=list" class="action-link"><?php echo $this->_var['lang']['nested_size_goods_type_list']; ?> &raquo;</a>
</div>

<div class="main-div">
  <table cellspacing="1" cellpadding="3" width="100%">
    <tr>
      <th><?php echo $this->_var['lang']['garment_size_guide_col_type_id']; ?></th>
      <th><?php echo $this->_var['lang']['garment_size_guide_col_type_name']; ?></th>
      <th><?php echo $this->_var['lang']['garment_size_guide_col_code']; ?></th>
      <th><?php echo $this->_var['lang']['garment_size_guide_col_title']; ?></th>
      <th><?php echo $this->_var['lang']['handler']; ?></th>
    </tr>
    <?php $_from = $this->_var['guide_rows']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'row');if (count($_from)):
    foreach ($_from AS $this->_var['row']):
?>
    <tr align="center">
      <td><?php echo $this->_var['row']['cat_id']; ?></td>
      <td><?php echo htmlspecialchars($this->_var['row']['cat_name']); ?></td>
      <td><?php if ($this->_var['row']['guide_id']): ?><?php echo htmlspecialchars($this->_var['row']['type_code']); ?><?php else: ?>-<?php endif; ?></td>
      <td align="left"><?php if ($this->_var['row']['guide_id']): ?><?php echo htmlspecialchars($this->_var['row']['title']); ?><?php else: ?><span style="color:#999"><?php echo $this->_var['lang']['garment_size_guide_not_set']; ?></span><?php endif; ?></td>
      <td>
        <a href="garment_size_guide.php?act=edit&goods_type_id=<?php echo $this->_var['row']['cat_id']; ?>"><?php echo $this->_var['lang']['edit']; ?></a>
      </td>
    </tr>
    <?php endforeach; else: ?>
    <tr><td colspan="5"><?php echo $this->_var['lang']['no_records']; ?></td></tr>
    <?php endif; unset($_from); ?><?php $this->pop_vars();; ?>
  </table>
</div>

<?php if ($this->_var['full_page']): ?>
<?php  echo $this->fetch("pagefooter.htm"); ?>
<?php endif; ?>
