<?php if ($this->_var['user_info']): ?>
					 
          <li class="monaka-menu-item monaka-submenu-right">
            <a href="<?php echo $this->_var['ecs_site_root']; ?>/user.php"><?php echo $this->_var['grzx']; ?><span class="monaka-menu-arrow"></span></a>
              <ul>
              <li class="monaka-menu-item"><a href="<?php echo $this->_var['ecs_site_root']; ?>/user.php?act=profile"><span><?php echo $this->_var['lang']['yhxxx']; ?></span></a></li>
              <li class="monaka-menu-item"><a href="<?php echo $this->_var['ecs_site_root']; ?>/user.php?act=address_list"><span><?php echo $this->_var['lang']['shdz']; ?></span></a></li>
			  <li class="monaka-menu-item"><a href="<?php echo $this->_var['ecs_site_root']; ?>/user.php?act=message_list"><span><?php echo $this->_var['lang']['wdly']; ?></span></a></li>
			  <li class="monaka-menu-item"><a href="<?php echo $this->_var['ecs_site_root']; ?>/user.php?act=account_log"><span><?php echo $this->_var['lang']['zjgl']; ?></span></a></li>
			  <li class="monaka-menu-item"><a href="<?php echo $this->_var['ecs_site_root']; ?>/user.php?act=bonus">
              <span><?php echo $this->_var['lang']['xjjgl']; ?></span></a></li> 
			  <li class="monaka-menu-item"><a href="<?php echo $this->_var['ecs_site_root']; ?>/user.php?act=logout"><span><?php echo $this->_var['lang']['tc']; ?></span></a></li>
            </ul>
          </li>
          
					 
					 
            <?php else: ?>
			<a href="<?php echo $this->_var['ecs_site_root']; ?>/user.php?act=login" class="header-login-register-btn"><span><?php echo $this->_var['lang']['dlzc']; ?></span></a>
            <?php endif; ?>

