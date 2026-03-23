
<a href="/flow.php">
      <div class="cart-icon" id="cart-icon">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#C6A18D"
	   stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="9" cy="21" r="1"></circle>
        <circle cx="20" cy="21" r="1"></circle>
        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61l1.38-7.39H6"></path>
      </svg>
      <div class="cart-count" id="cart-count"><?php echo $this->_var['number']; ?></div>
      
      <div class="dropmenu">
                <div class="shopcart-title"><?php echo $this->_var['lang']['wdgwc']; ?></div>
				 <div id="appendCart">
					<?php if ($this->_var['goods_list']): ?>
					<?php $_from = $this->_var['goods_list']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'goods_0_36774400_1774250175');$this->_foreach['name'] = array('total' => count($_from), 'iteration' => 0);
if ($this->_foreach['name']['total'] > 0):
    foreach ($_from AS $this->_var['goods_0_36774400_1774250175']):
        $this->_foreach['name']['iteration']++;
?>
					 <?php if ($this->_foreach['name']['iteration'] <= 3): ?>
                <a href="/<?php echo $this->_var['goods_0_36774400_1774250175']['url']; ?>" class="shopcart-box">
                  <div class="cover" style="background-image:url(/<?php echo $this->_var['goods_0_36774400_1774250175']['thumb']; ?>)"></div>
                  <div class="content">
                    <div class="title"><?php echo $this->_var['goods_0_36774400_1774250175']['goods_name']; ?></div>
                    <div class="info">
                      <span><?php echo $this->_var['lang']['sll']; ?>：<?php echo $this->_var['goods_0_36774400_1774250175']['goods_number']; ?></span>
                      <span><?php echo $this->_var['lang']['jggggg']; ?>：<?php echo $this->_var['goods_0_36774400_1774250175']['price']; ?></span>
                    </div>
                  </div>
                </a>
                <?php endif; ?>
					 <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
					<?php else: ?>
					<a href="/flow.php" class="shopcart-box">
					  <div class="content">
						<div class="title"><?php echo $this->_var['lang']['wdgwctj']; ?></div>
					  </div>
					</a>
					<?php endif; ?>
				 </div>
                
                <a href="/flow.php" class="text-center"><i class="iconfont icon-down"></i></a>
                <div class="total text-center" id="cartGoodTotal"><?php echo $this->_var['lang']['zjjjjj']; ?>：　<?php echo $this->_var['lang']['amount']; ?></div>
                <br>
                <div class="text-center">
                  <a href="/flow.php" class="shop_btn"><?php echo $this->_var['lang']['qdgcc']; ?></a>
                </div>
                <br>
              </div>
              
       </div></a>
         