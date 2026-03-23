<?php if ($this->_var['full_page']): ?><?php  echo $this->fetch("pageheader.htm"); ?><?php endif; ?>

<div class="page-header" style="margin:10px 0 15px 0;">
  <h3><?php echo $this->_var['lang']['goods_type_convert_list']; ?></h3>
  <a href="goods_type_convert.php?act=edit" class="btn btn-primary" style="float:right;margin-top:-30px;">
    <i class="icon-plus"></i> <?php echo $this->_var['lang']['goods_type_convert_title']; ?>
  </a>
</div>

<form name="gtcLogSearch" action="goods_type_convert.php" method="get" class="form-inline" style="margin:15px 0;padding:12px;background:#f5f5f5;border-radius:4px;">
  <input type="hidden" name="act" value="list" />
  <div class="form-group">
    <input type="text" name="keyword" value="<?php echo htmlspecialchars($this->_var['filter']['keyword']); ?>" size="32" placeholder="<?php echo $this->_var['lang']['goods_type_convert_list_search_ph']; ?>" class="form-control" />
  </div>
  <div class="form-group" style="margin-left:10px;">
    <select name="restored" class="form-control">
      <option value="" <?php if ($this->_var['filter']['restored'] == ''): ?>selected="selected"<?php endif; ?>><?php echo $this->_var['lang']['goods_type_convert_list_filter_all']; ?></option>
      <option value="0" <?php if ($this->_var['filter']['restored'] == '0'): ?>selected="selected"<?php endif; ?>><?php echo $this->_var['lang']['goods_type_convert_list_filter_pending']; ?></option>
      <option value="1" <?php if ($this->_var['filter']['restored'] == '1'): ?>selected="selected"<?php endif; ?>><?php echo $this->_var['lang']['goods_type_convert_list_filter_restored']; ?></option>
    </select>
  </div>
  <input type="submit" value="<?php echo $this->_var['lang']['button_search']; ?>" class="btn btn-default" style="margin-left:10px;" />
</form>

<div class="main-div" style="border-radius:4px;">
  <div class="panel panel-default">
    <div class="panel-body" style="padding:10px;">
      <p style="color:#666;font-size:12px;margin:0 0 10px 0;"><?php echo $this->_var['lang']['goods_type_convert_list_intro']; ?></p>
      <table cellspacing="0" cellpadding="6" width="100%" class="table table-bordered table-hover">
        <thead>
          <tr class="info">
            <th style="width:60px;">log_id</th>
            <th style="width:80px;"><?php echo $this->_var['lang']['goods_type_convert_goods_id']; ?></th>
            <th><?php echo $this->_var['lang']['goods_type_convert_goods_name']; ?></th>
            <th style="width:120px;"><?php echo $this->_var['lang']['goods_type_convert_list_col_sn']; ?></th>
            <th style="width:200px;"><?php echo $this->_var['lang']['goods_type_convert_list_col_conversion']; ?></th>
            <th style="width:150px;"><?php echo $this->_var['lang']['goods_type_convert_list_col_current_type']; ?></th>
            <th style="width:100px;"><?php echo $this->_var['lang']['goods_type_convert_list_col_backup']; ?></th>
            <th style="width:120px;"><?php echo $this->_var['lang']['goods_type_convert_list_col_time']; ?></th>
            <th style="width:100px;"><?php echo $this->_var['lang']['handler']; ?></th>
          </tr>
        </thead>
        <tbody>
          <?php $_from = $this->_var['log_rows']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'row');if (count($_from)):
    foreach ($_from AS $this->_var['row']):
?>
          <tr>
            <td align="center"><?php echo $this->_var['row']['log_id']; ?></td>
            <td align="center"><?php echo $this->_var['row']['goods_id']; ?></td>
            <td>
              <?php if ($this->_var['row']['goods_name']): ?><?php echo htmlspecialchars($this->_var['row']['goods_name']); ?><?php else: ?><span style="color:#999">—</span><?php endif; ?>
              <?php if ($this->_var['row']['is_delete'] == 1): ?><span class="label label-danger" style="margin-left:5px;"><?php echo $this->_var['lang']['goods_type_convert_list_deleted']; ?></span><?php endif; ?>
            </td>
            <td align="center"><?php if ($this->_var['row']['goods_sn']): ?><?php echo htmlspecialchars($this->_var['row']['goods_sn']); ?><?php else: ?>—<?php endif; ?></td>
            <td align="center" style="font-size:12px;">
              <div><?php if ($this->_var['row']['source_cat_name']): ?><?php echo htmlspecialchars($this->_var['row']['source_cat_name']); ?><?php else: ?>cat <?php echo $this->_var['row']['source_cat_id']; ?><?php endif; ?></div>
              <div style="color:#666;">↓</div>
              <div><?php if ($this->_var['row']['target_cat_name']): ?><?php echo htmlspecialchars($this->_var['row']['target_cat_name']); ?><?php else: ?>cat <?php echo $this->_var['row']['target_cat_id']; ?><?php endif; ?></div>
              <div style="color:#999;font-size:10px;">(<?php echo $this->_var['row']['source_cat_id']; ?>→<?php echo $this->_var['row']['target_cat_id']; ?>)</div>
            </td>
            <td align="center" style="font-size:12px;">
              <?php if ($this->_var['row']['current_type_name']): ?><?php echo htmlspecialchars($this->_var['row']['current_type_name']); ?><?php elseif ($this->_var['row']['goods_current_type'] != ''): ?>cat_id=<?php echo $this->_var['row']['goods_current_type']; ?><?php else: ?>—<?php endif; ?>
            </td>
            <td align="center">
              <?php if ($this->_var['row']['restored'] == 1): ?>
              <span class="label label-success"><?php echo $this->_var['lang']['goods_type_convert_list_restored_yes']; ?></span>
              <?php else: ?>
              <span class="label label-warning"><?php echo $this->_var['lang']['goods_type_convert_list_restored_no']; ?></span>
              <?php endif; ?>
            </td>
            <td align="center" style="font-size:12px;"><?php echo $this->_var['row']['created_at_fmt']; ?></td>
            <td align="center">
              <?php if ($this->_var['row']['goods_id']): ?>
              <div>
                <a href="goods.php?act=edit&amp;goods_id=<?php echo $this->_var['row']['goods_id']; ?>" class="btn btn-xs btn-info"><?php echo $this->_var['lang']['edit']; ?></a>
              </div>
              <div style="margin-top:3px;">
                <a href="goods_type_convert.php?act=edit&amp;goods_id=<?php echo $this->_var['row']['goods_id']; ?>" class="btn btn-xs btn-primary">
                  <?php echo $this->_var['lang']['goods_type_convert_list_link_convert']; ?>
                </a>
              </div>
              <?php else: ?>
              —
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; else: ?>
          <tr>
            <td colspan="9" align="center" style="padding:20px;"><?php echo $this->_var['lang']['no_records']; ?></td>
          </tr>
          <?php endif; unset($_from); ?><?php $this->pop_vars();; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php if ($this->_var['record_count'] > 0): ?>
<div class="pagination" style="margin:15px 0;">
  <div style="float:left;margin-top:5px;"><?php echo $this->_var['gtc_list_pager_note']; ?></div>
  <div style="float:right;">
    <ul class="pagination">
      <?php $_from = $this->_var['page_list']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'p');if (count($_from)):
    foreach ($_from AS $this->_var['p']):
?>
        <?php if ($this->_var['p'] == $this->_var['filter']['page']): ?>
        <li class="active"><a href="#"><?php echo $this->_var['p']; ?></a></li>
        <?php else: ?>
        <li><a href="goods_type_convert.php?act=list&amp;page=<?php echo $this->_var['p']; ?>&amp;keyword=<?php echo htmlspecialchars($this->_var['filter']['keyword']); ?>&amp;restored=<?php echo htmlspecialchars($this->_var['filter']['restored']); ?>"><?php echo $this->_var['p']; ?></a></li>
        <?php endif; ?>
      <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
    </ul>
  </div>
  <div style="clear:both;"></div>
</div>
<?php endif; ?>

<?php if ($this->_var['full_page']): ?><?php  echo $this->fetch("pagefooter.htm"); ?><?php endif; ?>
