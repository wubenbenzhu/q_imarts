<!-- $Id: ads_list.htm 14216 2008-03-10 02:27:21Z testyang $ -->
<?php if ($this->_var['full_page']): ?>
<?php  echo $this->fetch("pageheader.htm"); ?>
<script type="text/javascript" src="/../js/utils.js"></script><script type="text/javascript" src="/admin/js/listtable.js"></script>

<form method="post" action="" name="listForm">
<!-- start ads list -->
<div class="list-div" id="listDiv">
<?php endif; ?>

<table cellpadding="3" cellspacing="1">
  <tr>
    <th>電話</th>
    <th>email</th>
    <th>名字</th>
    <th>是否查看</th>
    <th>想要的效果</th>
    <th>改善的程度</th>
    <th>备注</th>
    <th>接受按摩推拿</th>
    <th>力度</th>
    <th>是否VIP</th>
    <th>提交時間</th>
  </tr>
  <?php $_from = $this->_var['rate_list']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'list');if (count($_from)):
    foreach ($_from AS $this->_var['list']):
?>
  <tr>
    <td class="first-cell"><?php echo $this->_var['list']['tel']; ?></td>
    <td align="center"><span><?php echo $this->_var['list']['email']; ?></span></td>
    <td align="center"><span><?php echo $this->_var['list']['sex_name']; ?></span></td>
    <td align="center"><img src="images/<?php if ($this->_var['list']['is_look']): ?>yes<?php else: ?>no<?php endif; ?>.gif" onclick="listTable.toggle(this, 'toggle_is_look', <?php echo $this->_var['list']['id']; ?>)" /></td>
    <td align="center"><span><?php echo $this->_var['list']['desired_effect']; ?></span></td>
    <td align="center"><span><?php echo $this->_var['list']['degree_of']; ?></span></td>
    <td align="center"><span><?php echo $this->_var['list']['remarks']; ?></span></td>
    <td align="center"><span><?php echo $this->_var['list']['is_sn']; ?></span></td>
    <td align="center"><span><?php echo $this->_var['list']['sn_ld']; ?></span></td>
    <td align="center"><span><?php echo $this->_var['list']['is_vip']; ?></span></td>
    <td align="center"><span><?php echo $this->_var['list']['confirm_time']; ?></span></td>
  </tr>
  <?php endforeach; else: ?>
    <tr><td class="no-records" colspan="10"><?php echo $this->_var['lang']['no_ads']; ?></td></tr>
  <?php endif; unset($_from); ?><?php $this->pop_vars();; ?>
  

</table>

<?php if ($this->_var['full_page']): ?>
</div>
<!-- end ad_position list -->
</form>

<script type="text/javascript" language="JavaScript">
  listTable.recordCount = <?php echo $this->_var['record_count']; ?>;
  listTable.pageCount = <?php echo $this->_var['page_count']; ?>;
  
  <?php $_from = $this->_var['filter']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('key', 'item');if (count($_from)):
    foreach ($_from AS $this->_var['key'] => $this->_var['item']):
?>
  listTable.filter.<?php echo $this->_var['key']; ?> = '<?php echo $this->_var['item']; ?>';
  <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
  
  onload = function()
  {
    // 开始检查订单
    startCheckOrder();
  }
  
</script>
<?php  echo $this->fetch("pagefooter.htm"); ?>
<?php endif; ?>
