

<div class="specs-container">

<?php $_from = $this->_var['specification']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('spec_key', 'spec');if (count($_from)):
    foreach ($_from AS $this->_var['spec_key'] => $this->_var['spec']):
?>
  <div class="attr-group" data-group="<?php echo $this->_var['spec_key']; ?>">

    <?php $_from = $this->_var['spec']['values']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'value');if (count($_from)):
    foreach ($_from AS $this->_var['value']):
?>
	  <span class="attr-label <?php if ($this->_var['value']['css'] && $this->_var['value']['css'] == 1): ?>active<?php endif; ?> <?php if (isset ( $this->_var['value']['xianshi'] ) && $this->_var['value']['xianshi'] == 0): ?>disabled<?php endif; ?>" 
            data-value-id="<?php echo $this->_var['value']['id']; ?>" 
            data-spec-key="<?php echo $this->_var['spec_key']; ?>" 
            <?php if (isset ( $this->_var['value']['xianshi'] ) && $this->_var['value']['xianshi'] == 0): ?>data-disabled="true"<?php endif; ?>
            title="<?php if (isset ( $this->_var['value']['xianshi'] ) && $this->_var['value']['xianshi'] == 0): ?><?php echo $this->_var['lang']['cggzs']; ?><?php endif; ?>">
        <?php echo htmlspecialchars($this->_var['value']['label']); ?>
        <?php if (isset ( $this->_var['value']['xianshi'] ) && $this->_var['value']['xianshi'] == 0): ?>
          <span class="soldout-tag"><?php echo $this->_var['lang']['q']; ?></span>
        <?php endif; ?>
      </span>
    <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
	
  </div>
<?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>

</div>
