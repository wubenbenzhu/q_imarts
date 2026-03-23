<!DOCTYPE html>
<html lang="en">
<head>
<meta name="Generator" content="ECSHOP v2.7.3" />
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="chrome=1,IE=edge">
<meta name="viewport" content=" width=device-width, initial-scale=1.0">
<meta name="Keywords" content="<?php echo $this->_var['keywords']; ?>" />
<meta name="Description" content="<?php echo $this->_var['description']; ?>" />
<link rel="stylesheet" href="<?php echo $this->_var['ecs_html_path']; ?>/css/<?php echo $this->_var['bootstrap_type']; ?>">
<link rel="stylesheet" href="<?php echo $this->_var['ecs_html_path']; ?>/css/<?php echo $this->_var['main_type']; ?>">
<link  href="<?php echo $this->_var['ecs_html_path']; ?>/images/icon.png" rel="icon" type="image/gif">
<link  href="<?php echo $this->_var['ecs_html_path']; ?>/css/iconfont.css" rel="stylesheet">
 <script src="<?php echo $this->_var['ecs_html_path']; ?>/js/jquery.min.js"></script>

<title><?php echo $this->_var['page_title']; ?></title>



</head>

<body>
<?php  echo $this->fetch("library/page_header.lbi"); ?>
<div class="product_page1">
  <div class="container1400"> 
    
    
  <div class="user-header mt2">
    <div class="user-profile">
      <div class="user-avatar" style="display:none;"></div>
      <div>
        <h3><?php echo $this->_var['user_p_name']; ?></h3>
        <p><?php echo $this->_var['hydjj']; ?>：<?php echo $this->_var['user_p_rank']; ?></p>
      </div>
    </div>
    <button class="logout-btn"><a href="user.php?act=logout"><?php echo $this->_var['dczhh']; ?></a></button>
  </div>
    
    
    <div class="main-content"> 
      

      
      <?php if ($this->_var['action'] != 'default'): ?>
      <aside class="sidebar">
      <ul class="meun_APP meun_PC">
        <li class="nav-item"><a href="user.php"<?php if ($this->_var['action'] != 'address_list' && $this->_var['action'] != 'message_list' && $this->_var['action'] != 'account_log' && $this->_var['action'] != 'collection_list' && $this->_var['action'] != 'order_list' && $this->_var['action'] != 'refund_list' && $this->_var['action'] != 'bonus' && $this->_var['action'] != 'profile'): ?> class="nav-link active"<?php else: ?>class="nav-link "<?php endif; ?> target="_blank"><?php echo $this->_var['yhxxx']; ?></a></li>
        <li class="nav-item"><a href="user.php?act=address_list" <?php if ($this->_var['action'] == 'address_list'): ?> class="nav-link active"<?php else: ?>class="nav-link " <?php endif; ?>><?php echo $this->_var['shdz']; ?></a></li>
        <li class="nav-item"><a href="user.php?act=message_list" <?php if ($this->_var['action'] == 'message_list'): ?> class="nav-link active"<?php else: ?>class="nav-link " <?php endif; ?>><?php echo $this->_var['wdly']; ?></a></li>
        <li class="nav-item"><a href="user.php?act=account_log" <?php if ($this->_var['action'] == 'account_log'): ?> class="nav-link active"<?php else: ?>class="nav-link " <?php endif; ?>><?php echo $this->_var['zjgl']; ?></a></li>
        <!--<li class="nav-item"><a href="#bonus" class="nav-link">现金券管理</a></li>-->
        <li class="nav-item"><a href="user.php?act=collection_list" <?php if ($this->_var['action'] == 'collection_list'): ?> class="nav-link active"<?php else: ?>class="nav-link " <?php endif; ?>><?php echo $this->_var['wdscj']; ?></a></li>
        <li class="nav-item"><a href="user.php?act=order_list&type=order_list" <?php if ($this->_var['action'] == 'order_list'): ?> class="nav-link active"<?php else: ?>class="nav-link " <?php endif; ?>><?php echo $this->_var['ddjlll']; ?></a></li>
        <li class="nav-item"><a href="user.php?act=refund_list" <?php if ($this->_var['action'] == 'refund_list'): ?> class="nav-link active"<?php else: ?>class="nav-link " <?php endif; ?>><?php echo $this->_var['syfwww']; ?></a></li>
        <li class="nav-item"><a href="user.php?act=bonus" <?php if ($this->_var['action'] == 'bonus'): ?> class="nav-link active"<?php else: ?>class="nav-link " <?php endif; ?>><?php echo $this->_var['yhj']; ?></a></li>
        <li class="nav-item"><a href="user.php?act=profile" <?php if ($this->_var['action'] == 'profile'): ?> class="nav-link active"<?php else: ?>class="nav-link " <?php endif; ?>><?php echo $this->_var['zhsddd']; ?></a></li>
      </ul>
    </aside>
      <?php endif; ?>
       
      
     
  
   
  <?php if ($this->_var['action'] == 'default'): ?>
  <div class="dashboard user-dashboard">

    
    <section class="user-summary-card user-summary-card--full">
      
      <div class="user-summary-left">
        <div class="user-avatar-big">
          <span class="user-avatar-initial" id="avatarInitial">
            <?php echo $this->_var['info']['username']; ?>
          </span>
          <script>
            // 动态截取用户名的第一个字符
            document.addEventListener('DOMContentLoaded', function() {
              var initialElement = document.getElementById('avatarInitial');
              if (initialElement) {
                var username = initialElement.textContent.trim();
                if (username.length > 0) {
                  initialElement.textContent = username.charAt(0);
                }
              }
            });
          </script>
        </div>
        <div class="user-summary-text">
          <div class="user-name-row">
            <span class="user-name"><?php echo $this->_var['info']['username']; ?></span>
            <span class="user-tag"><?php echo $this->_var['rank_name']; ?></span>
          </div>
          <div class="user-desc">
            歡迎回到 QUNMARA，快來看看專屬優惠與精選商品。
          </div>
        </div>
      </div>

      
      <div class="summary-vip">
        <div class="vip-header">
          <div class="vip-title">VIP 升級進度</div>
          <div class="vip-percent"><?php echo empty($this->_var['vip_progress']) ? '0' : $this->_var['vip_progress']; ?>%</div>
        </div>
        <div class="vip-progress-bar">
          <div class="vip-progress-inner" style="width:<?php echo empty($this->_var['vip_progress']) ? '0' : $this->_var['vip_progress']; ?>%"></div>
        </div>
        <div class="vip-desc">
          累計消費 HKD <?php echo empty($this->_var['vip_total_amount']) ? '0' : $this->_var['vip_total_amount']; ?> / HKD <?php echo empty($this->_var['vip_target_amount']) ? '1000' : $this->_var['vip_target_amount']; ?>
          <?php if ($this->_var['vip_total_amount'] >= $this->_var['vip_target_amount']): ?>
            ，已達 VIP 條件！
          <?php else: ?>
            ，再購物 HKD <?php echo empty($this->_var['vip_remaining']) ? '0' : $this->_var['vip_remaining']; ?> 即可升級 VIP。
          <?php endif; ?>
        </div>
      </div>

      
      <div class="summary-stats">
        <a href="user.php?act=order_list&type=order_list" class="summary-stat-box summary-stat-box-link order-drawer-trigger" data-order-url="user.php?act=order_list&type=order_list" data-order-title="全部訂單（<?php echo empty($this->_var['total_order_count']) ? '0' : $this->_var['total_order_count']; ?>）">
          <div class="summary-stat-value"><?php echo empty($this->_var['total_order_count']) ? '0' : $this->_var['total_order_count']; ?></div>
          <div class="summary-stat-label">🧾 累計訂單</div>
        </a>
        <?php if ($this->_var['bra_size_display']): ?>
        <a href="category.php?cat_id=3&filter_size=<?php echo urlencode($this->_var['bra_size_display']); ?>" class="summary-stat-box summary-stat-box-link" <?php if ($this->_var['bra_size_hint']): ?>title="<?php echo htmlspecialchars($this->_var['bra_size_hint']); ?>"<?php endif; ?> target="_blank">
          <div class="summary-stat-value">
            <?php echo htmlspecialchars($this->_var['bra_size_display']); ?>
          </div>
          <div class="summary-stat-label">👙 胸圍尺寸 (產品參考)</div>
        </a>
        <?php else: ?>
        <a href="sizemess.php" class="summary-stat-box summary-stat-box-link" <?php if ($this->_var['bra_size_hint']): ?>title="<?php echo htmlspecialchars($this->_var['bra_size_hint']); ?>"<?php endif; ?>>
          <div class="summary-stat-value">
            <span style="font-size:12px; font-weight:600; color:#8a6b58; line-height:1.2; display:inline-block; text-align:center;">
              請到我的尺碼輸入尺寸
            </span>
          </div>
          <div class="summary-stat-label">👙 胸圍尺寸 (產品參考)</div>
        </a>
        <?php endif; ?>
        <?php if ($this->_var['panty_size_display']): ?>
        <a href="search.php?keyword=panty+<?php echo urlencode($this->_var['panty_size_display']); ?>" class="summary-stat-box summary-stat-box-link" <?php if ($this->_var['panty_size_hint']): ?>title="<?php echo htmlspecialchars($this->_var['panty_size_hint']); ?>"<?php endif; ?> target="_blank">
          <div class="summary-stat-value">
            <?php echo htmlspecialchars($this->_var['panty_size_display']); ?>
          </div>
          <div class="summary-stat-label">🩲 內褲尺寸 (產品參考)</div>
        </a>
        <?php else: ?>
        <a href="sizemess.php" class="summary-stat-box summary-stat-box-link" <?php if ($this->_var['panty_size_hint']): ?>title="<?php echo htmlspecialchars($this->_var['panty_size_hint']); ?>"<?php endif; ?>>
          <div class="summary-stat-value">
            <span style="font-size:12px; font-weight:600; color:#8a6b58; line-height:1.2; display:inline-block; text-align:center;">
              請到我的尺碼輸入尺寸
            </span>
          </div>
          <div class="summary-stat-label">🩲 內褲尺寸 (產品參考)</div>
        </a>
        <?php endif; ?>
      </div>
    </section>

    
    <section class="account-section">
      <div class="account-section-row">
        <div class="account-section-title">
          我的訂單
          <span class="account-hint-inline">
            （共 <?php echo empty($this->_var['total_order_count']) ? '0' : $this->_var['total_order_count']; ?> 筆；
            待付款 <?php echo empty($this->_var['order_count_pending_pay']) ? '0' : $this->_var['order_count_pending_pay']; ?>，
            待出貨 <?php echo empty($this->_var['order_count_await_ship']) ? '0' : $this->_var['order_count_await_ship']; ?>，
            待收貨 <?php echo empty($this->_var['order_count_await_shipped']) ? '0' : $this->_var['order_count_await_shipped']; ?>）
          </span>
        </div>
        <a href="user.php?act=order_list&type=order_list" class="account-link-small order-drawer-trigger" data-order-url="user.php?act=order_list&type=order_list" data-order-title="全部訂單（<?php echo empty($this->_var['total_order_count']) ? '0' : $this->_var['total_order_count']; ?>）">查看全部訂單</a>
      </div>
      <div class="account-order-summary">
        
        <a href="user.php?act=order_list&type=pending_pay" class="badge-light badge-link order-drawer-trigger" data-order-url="user.php?act=order_list&type=pending_pay" data-order-title="待付款（<?php echo empty($this->_var['order_count_pending_pay']) ? '0' : $this->_var['order_count_pending_pay']; ?>）">
          <div class="badge-top">
            <span class="badge-emoji">💳</span>
            <span class="badge-count"><?php echo empty($this->_var['order_count_pending_pay']) ? '0' : $this->_var['order_count_pending_pay']; ?></span>
          </div>
          <div class="badge-label">待付款</div>
        </a>
        
        <a href="user.php?act=order_list&type=wait_ship" class="badge-light badge-link order-drawer-trigger" data-order-url="user.php?act=order_list&type=wait_ship" data-order-title="待出貨（<?php echo empty($this->_var['order_count_await_ship']) ? '0' : $this->_var['order_count_await_ship']; ?>）">
          <div class="badge-top">
            <span class="badge-emoji">📦</span>
            <span class="badge-count"><?php echo empty($this->_var['order_count_await_ship']) ? '0' : $this->_var['order_count_await_ship']; ?></span>
          </div>
          <div class="badge-label">待出貨</div>
        </a>
        
        <a href="user.php?act=order_list&type=cod_wait_ship" class="badge-light badge-link order-drawer-trigger" data-order-url="user.php?act=order_list&type=cod_wait_ship" data-order-title="待門市付款取貨（<?php echo empty($this->_var['order_count_cod_wait_ship']) ? '0' : $this->_var['order_count_cod_wait_ship']; ?>）">
          <div class="badge-top">
            <span class="badge-emoji">💰</span>
            <span class="badge-count"><?php echo empty($this->_var['order_count_cod_wait_ship']) ? '0' : $this->_var['order_count_cod_wait_ship']; ?></span>
          </div>
          <div class="badge-label">待門市付款取貨</div>
        </a>
        
        <a href="user.php?act=order_list&type=store_wait_pickup" class="badge-light badge-link order-drawer-trigger" data-order-url="user.php?act=order_list&type=store_wait_pickup" data-order-title="待門市取貨（<?php echo empty($this->_var['order_count_store_wait_pickup']) ? '0' : $this->_var['order_count_store_wait_pickup']; ?>）">
          <div class="badge-top">
            <span class="badge-emoji">🏪</span>
            <span class="badge-count"><?php echo empty($this->_var['order_count_store_wait_pickup']) ? '0' : $this->_var['order_count_store_wait_pickup']; ?></span>
          </div>
          <div class="badge-label">待門市取貨</div>
        </a>
        
        <a href="user.php?act=order_list&type=await_shipped" class="badge-light badge-link order-drawer-trigger" data-order-url="user.php?act=order_list&type=await_shipped" data-order-title="待收貨（<?php echo empty($this->_var['order_count_await_shipped']) ? '0' : $this->_var['order_count_await_shipped']; ?>）">
          <div class="badge-top">
            <span class="badge-emoji">📬</span>
            <span class="badge-count"><?php echo empty($this->_var['order_count_await_shipped']) ? '0' : $this->_var['order_count_await_shipped']; ?></span>
          </div>
          <div class="badge-label">待收貨</div>
        </a>
        
        <a href="user.php?act=order_list&type=to_comment" class="badge-light badge-link" id="to-comment-nav-link">
          <div class="badge-top">
            <span class="badge-emoji">⭐</span>
            <span class="badge-count js-to-comment-count"><?php echo empty($this->_var['order_count_to_comment']) ? '0' : $this->_var['order_count_to_comment']; ?></span>
          </div>
          <div class="badge-label">待評價</div>
        </a>
        
        <a href="user.php?act=refund_list" class="badge-light badge-link order-drawer-trigger" data-order-url="user.php?act=refund_list" data-order-title="售後（<?php echo empty($this->_var['order_count_service']) ? '0' : $this->_var['order_count_service']; ?>）">
          <div class="badge-top">
            <span class="badge-emoji">🛠️</span>
            <span class="badge-count"><?php echo empty($this->_var['order_count_service']) ? '0' : $this->_var['order_count_service']; ?></span>
          </div>
          <div class="badge-label">售後</div>
        </a>
      </div>
    </section>

    
    <div class="order-drawer" id="orderDrawer">
      <div class="order-drawer-overlay"></div>
      <div class="order-drawer-panel">
        <div class="order-drawer-header">
          <span id="orderDrawerTitle">全部訂單</span>
          <button type="button" class="order-drawer-close">×</button>
        </div>
        <iframe src="" id="orderDrawerFrame" frameborder="0"></iframe>
      </div>
    </div>

    
    <section class="account-section">
      <div class="account-section-row">
        <div class="account-section-title">帳戶與資產</div>
        <a href="user.php?act=account_detail" class="account-link-small order-drawer-trigger" data-order-url="user.php?act=account_detail" data-order-title="資產明細">查看資產明細</a>
      </div>
      <div class="account-two-column">
        <div class="account-column">
          <div class="account-row">
            <span class="account-row-label">💰 帳戶餘額</span>
            <span class="account-row-value"><?php echo $this->_var['info']['surplus']; ?></span>
          </div>
          <div class="account-row">
            <span class="account-row-label">🤝 加盟金</span>
            <span class="account-row-value"><?php echo empty($this->_var['info']['dl_surplus']) ? '0' : $this->_var['info']['dl_surplus']; ?></span>
          </div>
          <div class="account-row">
            <span class="account-row-label">🏅 獎金</span>
            <span class="account-row-value"><?php echo empty($this->_var['info']['dlfcmoney']) ? '0' : $this->_var['info']['dlfcmoney']; ?></span>
          </div>
        </div>
        <div class="account-column">
          <a class="account-row order-drawer-trigger" href="user.php?act=bonus" data-order-url="user.php?act=bonus" data-order-title="現金券列表">
            <span class="account-row-label">🎟️ 現金券</span>
            <span class="account-row-value"><?php echo empty($this->_var['available_bonus_count']) ? '0' : $this->_var['available_bonus_count']; ?> 張</span>
          </a>
          <div class="account-row">
            <span class="account-row-label">✨ 積分</span>
            <span class="account-row-value"><?php echo empty($this->_var['info']['integral']) ? '0' : $this->_var['info']['integral']; ?></span>
          </div>
          <div class="account-row">
            <span class="account-row-label">👑 會員等級</span>
            <span class="account-row-value"><?php echo $this->_var['rank_name']; ?></span>
          </div>
        </div>
      </div>
    </section>

    
    <section class="account-section">
      <div class="account-section-row">
        <div class="account-section-title">快速操作</div>
      </div>
      <div class="account-links-grid">
        <a class="account-link-row order-drawer-trigger" href="user.php?act=address_list" data-order-url="user.php?act=address_list" data-order-title="管理收貨地址">
          <span class="account-link-text">📦 管理收貨地址</span>
        </a>
        <a class="account-link-row order-drawer-trigger" href="user.php?act=profile" data-order-url="user.php?act=profile" data-order-title="帳戶資料與密碼">
          <span class="account-link-text">👤 帳戶資料與密碼</span>
        </a>
        <a class="account-link-row order-drawer-trigger" href="user.php?act=account_log" data-order-url="user.php?act=account_log" data-order-title="資金紀錄">
          <span class="account-link-text">💰 資金紀錄</span>
        </a>
        <a class="account-link-row" href="javascript:void(0)" id="openSizeCalc">
          <span class="account-link-text"><i class="fa fa-calculator" aria-hidden="true" style="color:#a9745a; margin-right:6px;"></i>尺碼計算器</span>
        </a>
        <a class="account-link-row" href="sizemess.php">
          <span class="account-link-text">📏 我的尺碼（全身詳細尺寸輸入或更改）</span>
        </a>
        <a class="account-link-row order-drawer-trigger" href="user.php?act=message_list" data-order-url="user.php?act=message_list" data-order-title="我的留言">
          <span class="account-link-text">💬 我的留言</span>
        </a>
      </div>
    </section>

    
    <section class="account-section">
      <div class="account-section-row">
        <div class="account-section-title">商品互動</div>
        <a href="user.php?act=collection_list" class="account-link-small">查看全部</a>
      </div>
      <div class="account-order-summary interaction-badges" id="interactionBadges">
        <button type="button" class="badge-light interaction-trigger" data-key="favorites" data-title="收藏商品" data-more-href="user.php?act=collection_list">
          <div class="badge-label">❤️ 收藏商品</div>
          <div class="badge-value"><?php echo empty($this->_var['collect_goods_count']) ? '0' : $this->_var['collect_goods_count']; ?></div>
        </button>
        <button type="button" class="badge-light interaction-trigger is-active" data-key="recent" data-title="瀏覽紀錄" data-more-href="#">
          <div class="badge-label">👀 瀏覽紀錄</div>
          <div class="badge-value"><?php echo empty($this->_var['recent_view_count']) ? '0' : $this->_var['recent_view_count']; ?></div>
        </button>
        <button type="button" class="badge-light interaction-trigger" data-key="repurchase" data-title="再次購買" data-more-href="user.php?act=order_list&type=order_list">
          <div class="badge-label">🔁 再次購買</div>
          <div class="badge-value"><?php echo empty($this->_var['repurchase_entry_count']) ? '0' : $this->_var['repurchase_entry_count']; ?></div>
        </button>
        <button type="button" class="badge-light interaction-trigger" data-key="gifts" data-title="積分兌換禮品" data-more-href="#">
          <div class="badge-label">🎁 積分兌換禮品</div>
          <div class="badge-value">0</div>
        </button>
      </div>
    </section>

    <style>
      /* 商品互動：點擊切換下方列表 */
      .interaction-badges .interaction-trigger{cursor:pointer;}
      .interaction-badges .interaction-trigger.is-active{border-color:#f28f6b;background:#fff3ee;}

      .interaction-panel .account-section-title{display:flex;align-items:center;gap:8px;}
      .interaction-panel .interaction-subtitle{font-size:12px;color:#8a6b58;font-weight:500;}

      .interaction-products{display:flex;flex-wrap:nowrap;overflow-x:auto;gap:12px;-webkit-overflow-scrolling:touch;overflow-y:visible;padding:4px 0 8px;}
      .interaction-products::-webkit-scrollbar{display:none;}
      .interaction-products{scrollbar-width:none;}
      /* 手機/iPad：以「大框容器寬度」精準一屏 2 件（扣掉 gap） */
      .interaction-products .product-scroll-card{flex:0 0 calc((100% - 12px)/2);max-width:calc((100% - 12px)/2);}
      .interaction-products .product-scroll-card > .card{margin:0;} /* goods_card 預設 margin 6px 會令兩件超寬 */
      @media (min-width:1025px) and (max-width:1280px){
        .interaction-panel .interaction-products{width:92%;max-width:1728px;margin:0 auto;}
        .interaction-products .product-scroll-card{flex:0 0 calc((100% - 36px)/4);max-width:calc((100% - 36px)/4);min-width:calc((100% - 36px)/4);}
      }
      @media (min-width:1281px){
        .interaction-panel .interaction-products{width:92%;max-width:1728px;margin:0 auto;}
        .interaction-products .product-scroll-card{flex:0 0 calc((100% - 48px)/5);max-width:calc((100% - 48px)/5);min-width:calc((100% - 48px)/5);}
      }
      .interaction-list{display:none;}
      .interaction-list.is-active{display:block;}
      .interaction-empty{padding:14px 10px;color:#8a6b58;font-size:13px;}

      /* 讓產品卡 attrs 浮層永遠在最上面，不被下方區塊蓋住/裁切 */
      .interaction-panel{position:relative; z-index: 300; overflow: visible;}
      .interaction-list{position:relative; z-index: 310; overflow: visible;}
      .interaction-products{position:relative; z-index: 320; overflow-y: visible;}
      .interaction-products,
      .interaction-list{padding-bottom: 220px; margin-bottom: -220px;}
    </style>

    
    <section class="account-section interaction-panel" id="interactionPanel">
      <div class="account-section-row">
        <div class="account-section-title">
          <span id="interactionTitle">瀏覽紀錄</span>
          <span class="interaction-subtitle" id="interactionSubtitle">（點擊上方切換）</span>
        </div>
        <a href="#" class="account-link-small" id="interactionMoreLink">查看更多</a>
      </div>

      <div class="interaction-list interaction-list-recent is-active" data-key="recent">
        <div class="interaction-products">
          <?php if ($this->_var['recent_goods']): ?>
            <?php $_from = $this->_var['recent_goods']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'goods');if (count($_from)):
    foreach ($_from AS $this->_var['goods']):
?>
              <div class="product-scroll-card"><?php  echo $this->fetch("library/goods_card.lbi"); ?></div>
            <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
          <?php else: ?>
            <div class="interaction-empty">目前沒有瀏覽紀錄</div>
          <?php endif; ?>
        </div>
      </div>

      <div class="interaction-list interaction-list-favorites" data-key="favorites">
        <div class="interaction-products">
          <?php if ($this->_var['favorite_goods']): ?>
            <?php $_from = $this->_var['favorite_goods']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'goods');if (count($_from)):
    foreach ($_from AS $this->_var['goods']):
?>
              <div class="product-scroll-card"><?php  echo $this->fetch("library/goods_card.lbi"); ?></div>
            <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
          <?php else: ?>
            <div class="interaction-empty">目前沒有收藏商品</div>
          <?php endif; ?>
        </div>
      </div>

      <div class="interaction-list interaction-list-repurchase" data-key="repurchase">
        <div class="interaction-products">
          <?php if ($this->_var['repurchase_goods']): ?>
            <?php $_from = $this->_var['repurchase_goods']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'goods');if (count($_from)):
    foreach ($_from AS $this->_var['goods']):
?>
              <div class="product-scroll-card"><?php  echo $this->fetch("library/goods_card.lbi"); ?></div>
            <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
          <?php else: ?>
            <div class="interaction-empty">目前沒有可再次購買的商品</div>
          <?php endif; ?>
        </div>
      </div>

      <div class="interaction-list interaction-list-gifts" data-key="gifts">
        <div class="interaction-products">
          <div class="interaction-empty">積分兌換禮品功能準備中</div>
        </div>
      </div>

      <script type="text/javascript">
        (function(){
          var badges = document.getElementById('interactionBadges');
          var panel = document.getElementById('interactionPanel');
          if (!badges || !panel) return;
          var titleEl = document.getElementById('interactionTitle');
          var moreEl = document.getElementById('interactionMoreLink');
          var lists = panel.querySelectorAll('.interaction-list');

          function setActive(key, title, moreHref){
            // badges
            var btns = badges.querySelectorAll('.interaction-trigger');
            for (var i=0;i<btns.length;i++){
              btns[i].classList.toggle('is-active', btns[i].getAttribute('data-key') === key);
            }
            // title
            if (titleEl) titleEl.textContent = title || '';
            // lists
            for (var j=0;j<lists.length;j++){
              lists[j].classList.toggle('is-active', lists[j].getAttribute('data-key') === key);
            }
            // more link
            if (moreEl) {
              moreEl.href = moreHref || '#';
              moreEl.style.display = (moreHref && moreHref !== '#') ? 'inline' : 'none';
            }
          }

          badges.addEventListener('click', function(e){
            var t = e.target;
            while (t && t !== badges && !t.classList.contains('interaction-trigger')) t = t.parentNode;
            if (!t || t === badges) return;
            var key = t.getAttribute('data-key');
            var title = t.getAttribute('data-title') || '';
            var moreHref = t.getAttribute('data-more-href') || '#';
            setActive(key, title, moreHref);
          });

          // init default = recent
          setActive('recent', '瀏覽紀錄', '#');
        })();
      </script>
    </section>

  </div>  
</div>
</div>
</div>
</div>


<div class="code">盡享9折優惠<span class="code_close">x</span></div>


<div id="sizeCalcModal" style="display:none; position:fixed; inset:0; z-index:9999;">
  <div id="sizeCalcModalOverlay" style="position:absolute; inset:0; background:rgba(0,0,0,.45);"></div>
  <div style="position:relative; max-width: 720px; width: calc(100% - 24px); margin: 8vh auto 0; background:#fff; border-radius:16px; overflow:hidden; box-shadow:0 20px 60px rgba(0,0,0,.25);">
    <div style="display:flex; align-items:center; justify-content:space-between; padding:12px 14px; background:#fff7f3; border-bottom:1px solid #f3d7c8;">
      <div style="font-weight:800; color:#4a3f35;"><i class="fa fa-calculator" aria-hidden="true" style="color:#a9745a; margin-right:8px;"></i>尺碼計算器</div>
      <button type="button" id="closeSizeCalc" style="border:0; background:transparent; font-size:18px; line-height:1; cursor:pointer; color:#7a4a32;">✕</button>
    </div>
    <div style="padding:12px 14px;">
      <?php  echo $this->fetch("library/index_bra_size_calc.lbi"); ?>
    </div>
  </div>
</div>

<script type="text/javascript">
  (function() {
    var triggers = document.querySelectorAll('.order-drawer-trigger');
    var drawer = document.getElementById('orderDrawer');
    if (!triggers.length || !drawer) return;

    var overlay = drawer.querySelector('.order-drawer-overlay');
    var closeBtn = drawer.querySelector('.order-drawer-close');
    var titleEl = document.getElementById('orderDrawerTitle');
    var frame = document.getElementById('orderDrawerFrame');

    function openDrawer(e) {
      if (e) e.preventDefault();
      var target = this;
      var title = target.getAttribute('data-order-title') || '';
      var url = target.getAttribute('data-order-url') || '';
      if (titleEl && title) {
        titleEl.innerHTML = title;
      }
      if (frame && url) {
        /* 加上 drawer=1，後端不輸出 header/footer；日後若改全頁展示可改回不帶此參數 */
        frame.src = url + (url.indexOf('?') >= 0 ? '&' : '?') + 'drawer=1';
        var currentUrl = url;
        frame.onload = function() {
       	  try {
       	    var doc = frame.contentDocument || frame.contentWindow.document;
       	    if (!doc) return;

       	    // 提示訊息頁（MsgBox）：只保留中間提示框，去掉頁首／頁尾
       	    var msgBoxWrap = doc.querySelector('.search_erro');
       	    if (msgBoxWrap) {
       	      var container = doc.createElement('div');
       	      container.appendChild(msgBoxWrap);
       	      doc.body.innerHTML = '';
       	      doc.body.appendChild(container);
       	      doc.body.style.margin = '0';
       	      doc.body.style.background = '#fff7f3';

       	      container.style.maxWidth = '480px';
       	      container.style.margin = '40px auto';
       	      container.style.padding = '20px 16px';
       	      container.style.background = '#ffffff';
       	      container.style.borderRadius = '8px';
       	      container.style.boxShadow = '0 4px 16px rgba(0,0,0,0.08)';
       	      container.style.textAlign = 'center';

       	      var h2 = container.querySelector('h2');
       	      if (h2) {
       	        h2.style.fontSize = '16px';
       	        h2.style.lineHeight = '1.4';
       	        h2.style.marginBottom = '12px';
       	      }

       	      var links = container.querySelectorAll('a');
       	      for (var i = 0; i < links.length; i++) {
       	        links[i].style.display = 'inline-block';
       	        links[i].style.margin = '4px 4px 0';
       	        links[i].style.color = '#d3544a';
       	      }
       	      return;
       	    }

       	        // 我的留言頁：保留整個內容區，並把「我要留言」表單放在留言列表最上方（抽屜內）
       	    if (currentUrl.indexOf('act=message_list') !== -1) {
       	      var dash = doc.querySelector('.dashboard');
       	      if (dash) {
       	        var cloneDash = dash.cloneNode(true);
       	        doc.body.innerHTML = '';
       	        doc.body.appendChild(cloneDash);
       	        doc.body.style.margin = '0';
       	        doc.body.style.background = '#fff7f3';

       	        // 桌面版：保留原本排版（上方已經有美化好的「我要留言」卡片）
       	        // 手機抽屜：複製 PC 版已美化的「我要留言」卡片，插到列表最上方
       	        var appList   = cloneDash.querySelector('.message_APP .user-order-list');
       	        var appTitle  = cloneDash.querySelector('.message_APP .user-order-list .title');
       	        var pcFormBox = cloneDash.querySelector('.message_PC .msg-card-list'); // 第一個 msg-card-list 為上方統一表單
       	        if (appTitle) {
       	          appTitle.style.display = 'none'; // 抽屜內隱藏左上角舊的「我要留言／我的留言」標題
       	        }
       	        if (appList && pcFormBox) {
       	          var pcFormClone = pcFormBox.cloneNode(true);
       	          // 避免與頁面上其他表單衝突，確保只保留一個 name="formMsg"
       	          var existingForm = appList.querySelector('form[name="formMsg"]');
       	          if (existingForm && existingForm.parentNode) {
       	            existingForm.parentNode.removeChild(existingForm);
       	          }
       	          // 將複製的表單卡片插入列表最上方
       	          if (appList.firstChild) {
       	            appList.insertBefore(pcFormClone, appList.firstChild);
       	          } else {
       	            appList.appendChild(pcFormClone);
       	          }
       	        }

       	        // 表單欄位寬度調整（同之前設定）
       	        var styleMsg2 = doc.createElement('style');
       	        styleMsg2.type = 'text/css';
       	        styleMsg2.innerHTML =
       	          'form[name="formMsg"] input[type="text"],' +
       	          'form[name="formMsg"] textarea,' +
       	          'form[name="formMsg"] input[type="file"]{' +
       	          'width:100%;box-sizing:border-box;}' +
       	          'form[name="formMsg"] textarea{height:3em;min-height:3em;}';
       	        doc.head.appendChild(styleMsg2);
       	        return;
       	      }
       	    }

       	    var main = doc.querySelector('.dashboard');
       	    if (main) {
       	      var clone = main.cloneNode(true);
       	      doc.body.innerHTML = '';
       	      doc.body.appendChild(clone);
       	      doc.body.style.margin = '0';
       	      doc.body.style.background = '#fff7f3';

       	      // 調整資金管理／訂單頁的 #menu 標籤排版為 2x2
       	      var style = doc.createElement('style');
       	      style.type = 'text/css';
       	      style.innerHTML =
       	        '#menu #nav_tag {display:flex;flex-wrap:wrap;width:100%;padding:0;margin:0;list-style:none;background:#f8eae6;}' +
       	        '#menu #nav_tag li {width:50%;padding:2px 2px;box-sizing:border-box;}' +
       	        '#menu #nav_tag li a {display:block;width:100%;padding:6px 8px;line-height:1.4;text-align:center;}';
       	      doc.head.appendChild(style);

      	      // 待評價：改為不使用 AJAX（直接由頁面輸出）
       	    }
       	  } catch (ex) {
       	    // ignore cross-origin or other errors
       	  }
       	};
      }
      drawer.classList.add('is-open');
      document.body.style.overflow = 'hidden';
    }

    function closeDrawer() {
      drawer.classList.remove('is-open');
      document.body.style.overflow = '';
    }

    for (var i = 0; i < triggers.length; i++) {
      triggers[i].addEventListener('click', openDrawer);
    }
    if (overlay) overlay.addEventListener('click', closeDrawer);
    if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
  })();
</script>

<script type="text/javascript">
  (function(){
    var openBtn = document.getElementById('openSizeCalc');
    var modal = document.getElementById('sizeCalcModal');
    var overlay = document.getElementById('sizeCalcModalOverlay');
    var closeBtn = document.getElementById('closeSizeCalc');
    if (!openBtn || !modal) return;
    function open(){
      modal.style.display = 'block';
      document.body.style.overflow = 'hidden';
    }
    function close(){
      modal.style.display = 'none';
      document.body.style.overflow = '';
    }
    openBtn.addEventListener('click', function(e){e.preventDefault(); open();});
    if (overlay) overlay.addEventListener('click', close);
    if (closeBtn) closeBtn.addEventListener('click', close);
    document.addEventListener('keydown', function(e){
      if (e.key === 'Escape' && modal.style.display === 'block') close();
    });
  })();
</script>

<?php endif; ?> 

 
<?php if ($this->_var['action'] == 'message_list'): ?> 

<script>
		$(document).ready(function() {

			$(document).on('touchend', '.title .btn', function() {
				$('.address-edit-modal').addClass('show');
			})

			$(document).on('touchend', '.address-edit-modal .icon-left', function() {
				$('.address-edit-modal').removeClass('show');
			})

		})
	</script>
<div class="dashboard"> 
 <div class="setting-block message_PC">

  <style>
    .msg-center-header{margin-bottom:18px;}
    .msg-center-tabs{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:8px;}
    .msg-center-tabs button{border-radius:999px;border:1px solid #f2c9b8;background:#fce7dd;color:#7a4a32;font-size:12px;padding:4px 10px;cursor:pointer;}
    .msg-center-tabs button.is-active{background:#f28f6b;border-color:#f28f6b;color:#fff;}
    .msg-center-filters{display:flex;flex-wrap:wrap;gap:6px;align-items:center;}
    .msg-center-filters input[type="text"]{flex:1 1 180px;border:1px solid #edd5c9;border-radius:999px;padding:4px 10px;font-size:12px;}
    .msg-center-filters select{border:1px solid #edd5c9;border-radius:999px;padding:4px 18px 4px 10px;font-size:12px;background:#fff url("data:image/svg+xml,%3Csvg width='10' height='6' viewBox='0 0 10 6' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1 1l4 4 4-4' stroke='%23b57854' stroke-width='1.2' fill='none' stroke-linecap='round'/%3E%3C/svg%3E") no-repeat right 6px center;background-size:10px 6px;appearance:none;}
    .msg-card-list{margin-top:12px;display:flex;flex-direction:column;gap:12px;}
    .msg-card{background:#fff5f0;border-radius:14px;padding:10px 12px;display:flex;gap:10px;width:100%;box-sizing:border-box;}
    .msg-card-avatar{width:44px;height:44px;border-radius:50%;background:#ddd;flex-shrink:0;overflow:hidden;}
    .msg-card-body{flex:1;}
    .msg-card-topline{display:flex;justify-content:space-between;align-items:center;margin-bottom:4px;font-size:12px;}
    .msg-type-pill{padding:2px 8px;border-radius:999px;font-size:11px;}
    .msg-type-0{background:#fff;border:1px solid #e0cfc3;color:#7a4a32;}
    .msg-type-1{background:#ffe6e6;border:1px solid #f2a6a6;color:#a03c3c;}
    .msg-type-2{background:#e7f3ff;border:1px solid #a7c6f2;color:#315a96;}
    .msg-type-3{background:#ffeedd;border:1px solid #f2c28a;color:#8c5a26;}
    .msg-type-4{background:#e9f7e9;border:1px solid #a5d6a7;color:#2e7d32;}
    .msg-status-pill{padding:2px 8px;border-radius:999px;font-size:11px;}
    .msg-status-pending{background:#fff;border:1px solid #ffb74d;color:#e65100;}
    .msg-status-done{background:#e9f7e9;border:1px solid #a5d6a7;color:#2e7d32;}
    .msg-card-title{font-size:13px;font-weight:bold;margin-bottom:1px;line-height:1.2;}
    .msg-card-meta{font-size:11px;color:#aa8874;margin-bottom:3px;line-height:1.2;}
    .msg-card-content{font-size:12px;color:#5c4333;margin-bottom:4px;line-height:1.3;}
    .msg-reply-bubble{margin-top:4px;border-radius:10px;padding:6px 8px;font-size:12px;line-height:1.3;}
    .msg-reply-bubble strong{margin-right:4px;}
    /* 客人回覆：橙色系 */
    .msg-reply-bubble--customer{background:#fff7ec;color:#7a4a32;border-left:3px solid #ff9800;}
    /* 商家回覆：綠色系 */
    .msg-reply-bubble--merchant{background:#f0fff4;color:#255a2c;border-left:3px solid #4caf50;}
    .msg-card-footer{font-size:11px;text-align:right;margin-top:2px;line-height:1.2;}
    .msg-card-footer a{color:#c66a4e;text-decoration:underline;}
    /* 對話折疊區塊與開關 */
    .msg-reply-thread{margin-top:4px;display:none;}
    .msg-toggle-thread{cursor:pointer;color:#c66a4e;text-decoration:underline;margin-right:4px;}
    .msg-toggle-thread::after{content:' ▾';font-size:10px;}
    .msg-toggle-thread.is-open::after{content:' ▴';}
    /* 手機抽屜容器去掉多餘內邊距，使卡片貼齊設計寬度 */
    .message_APP .user-order-list{padding:0;margin:0;}
    .message_APP .msg-center-header{margin-top:12px;}
    /* 隱藏舊的表格標題列，但保留下方提交表單 */
    .message_PC .personal_title,
    .message_PC table{display:none;}

    /* 上方「我要留言」表單美化 */
    .msg-form-title{
      display:flex;
      align-items:center;
      gap:6px;
      font-size:13px;
      font-weight:bold;
      text-align:left;
      color:#7a4a32;
      margin:-2px -2px 8px;
      padding:2px 2px 4px;
    }
    .msg-form-title::before{
      content:'💬';
      font-size:15px;
    }
    .msg-form-row{margin-bottom:8px;font-size:12px;}
    .msg-form-label{display:block;margin-bottom:2px;color:#7a4a32;}
    .msg-form-control{width:100%;box-sizing:border-box;padding:6px 8px;border:1px solid #edd5c9;border-radius:6px;font-size:12px;background:#fff;}
    .msg-form-radio-group label{margin-right:10px;white-space:nowrap;font-size:12px;color:#5c4333;}
    /* 留言類型：標題 + 選項同一行 */
    .msg-form-row--inline{
      display:flex;
      align-items:center;
      flex-wrap:wrap;
      gap:8px;
    }
    .msg-form-row--inline .msg-form-label{
      margin:0;
      white-space:nowrap;
    }
    .msg-form-row--inline .msg-form-radio-group{
      display:flex;
      flex-wrap:wrap;
      gap:10px;
    }
    .msg-form-footer{margin-top:6px;text-align:right;}
  </style>

  
  <div class="hot_product_title msg-title-with-back">
    <h2 class="user-title"><span class=""><?php echo $this->_var['wdly']; ?></span></h2>
    
    <?php if ($this->_var['order_info']): ?>
    <button type="button" class="save-btn msg-back-to-order" onclick="location.href='<?php echo $this->_var['order_info']['url']; ?>'">返回訂單詳情</button>
    <?php endif; ?>
  </div>

  
  <?php  echo $this->fetch("library/user_msg_form.lbi"); ?>

  
  <?php  echo $this->fetch("library/user_msg_list.lbi"); ?>

</div>






<div class="message_APP">
<div class="user-order-list">
					<div class="title" style="border:none;padding:0;margin-bottom:8px;"><?php echo $this->_var['wdly']; ?></div>

                    
                    <div class="msg-center-header">
                      <div class="msg-center-tabs">
                        <button type="button" class="is-active" data-filter="all">全部</button>
                        <button type="button" data-filter="0">留言</button>
                        <button type="button" data-filter="1">投訴</button>
                        <button type="button" data-filter="2">詢問</button>
                        <button type="button" data-filter="3">售後</button>
                        <button type="button" data-filter="4">求購</button>
                      </div>
                      <div class="msg-center-filters">
                        <input type="text" placeholder="搜尋留言內容 / 商品名稱 / 訂單號">
                        <select>
                          <option>全部狀態</option>
                        </select>
                        <select>
                          <option>最新留言</option>
                        </select>
                      </div>
                    </div>

                    
					<?php if ($this->_var['message_list']): ?>
                    <div class="msg-card-list" style="margin-top:12px;">
					<?php $_from = $this->_var['message_list']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('key', 'message');if (count($_from)):
    foreach ($_from AS $this->_var['key'] => $this->_var['message']):
?>
                        <div class="msg-card" data-msg-type="<?php echo $this->_var['message']['msg_type_code']; ?>">
                          <div class="msg-card-avatar">
                            
                          </div>
                          <div class="msg-card-body">
                            <div class="msg-card-topline">
                              <div>
                                
                                <?php if ($this->_var['message']['msg_type_code'] == 0): ?>
                                <span class="msg-type-pill msg-type-0">留言</span>
                                <?php elseif ($this->_var['message']['msg_type_code'] == 1): ?>
                                <span class="msg-type-pill msg-type-1">投訴</span>
                                <?php elseif ($this->_var['message']['msg_type_code'] == 2): ?>
                                <span class="msg-type-pill msg-type-2">詢問</span>
                                <?php elseif ($this->_var['message']['msg_type_code'] == 3): ?>
                                <span class="msg-type-pill msg-type-3">售後</span>
                                <?php elseif ($this->_var['message']['msg_type_code'] == 4): ?>
                                <span class="msg-type-pill msg-type-4">求購</span>
                                <?php endif; ?>
                              </div>
                              <div>
                                
                                <?php if ($this->_var['message']['replies']): ?>
                                <span class="msg-status-pill msg-status-done">已處理</span>
                                <?php else: ?>
                                <span class="msg-status-pill msg-status-pending">待處理</span>
                                <?php endif; ?>
                              </div>
                            </div>

                            <div class="msg-card-meta">
                              <?php echo $this->_var['message']['msg_time']; ?>
                            </div>

                            <div class="msg-card-title">
                              <?php echo $this->_var['message']['msg_title']; ?>
                            </div>

                            <div class="msg-card-content">
                              <?php echo $this->_var['message']['msg_content']; ?>
                            </div>

                            
                            <div class="msg-reply-thread">
                              
                              <?php if ($this->_var['message']['replies']): ?>
                                <?php $_from = $this->_var['message']['replies']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'reply');if (count($_from)):
    foreach ($_from AS $this->_var['reply']):
?>
                                <div class="msg-reply-bubble <?php if ($this->_var['reply']['is_customer']): ?>msg-reply-bubble--customer<?php else: ?>msg-reply-bubble--merchant<?php endif; ?>">
                                  <?php if ($this->_var['reply']['is_customer']): ?>
                                  <strong>我的回覆：</strong>
                                  <?php else: ?>
                                  <strong>商家回覆：</strong>
                                  <?php endif; ?>
                                  <span><?php echo $this->_var['reply']['msg_content']; ?></span>
                                  <span style="margin-left:8px;color:#999;font-size:11px;"><?php echo $this->_var['reply']['msg_time']; ?></span>
                                </div>
                                <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
                              <?php endif; ?>

                              
                              <div class="msg-inline-reply" style="display:none;margin-top:6px;">
                                <form action="user.php" method="post" enctype="multipart/form-data" onsubmit="return submitInlineMsg(this);">
                                  <textarea name="msg_content" rows="3" style="width:100%;box-sizing:border-box;padding:4px 6px;" placeholder="<?php echo $this->_var['qqrlynr']; ?>"></textarea>
                                  <input type="hidden" name="act" value="act_add_message" />
                                  <input type="hidden" name="parent_id" value="<?php echo $this->_var['message']['msg_id']; ?>" />
                                  <input type="hidden" name="msg_title" value="<?php echo htmlspecialchars($this->_var['message']['msg_title']); ?>" />
                                  <input type="hidden" name="msg_type" value="<?php echo $this->_var['message']['msg_type_code']; ?>" />
                                  <input type="hidden" name="order_id" value="<?php echo $this->_var['message']['order_id']; ?>" />
                                  <div style="text-align:right;margin-top:4px;">
                                    <button type="submit" class="user-btn"><?php echo $this->_var['tjse']; ?></button>
                                  </div>
                                </form>
                              </div>
                            </div>

                            <div class="msg-card-footer">
                              <?php if ($this->_var['message']['message_img']): ?>
                              <a href="data/feedbackimg/<?php echo $this->_var['message']['message_img']; ?>" target="_bank"><?php echo $this->_var['lang']['view_upload_file']; ?></a>
                              <?php else: ?>
                              <?php echo $this->_var['mtp']; ?>
                              <?php endif; ?>
                              <span> | </span>
                              <a href="javascript:void(0);" class="msg-toggle-thread">展開對話</a>
                              <span> | </span>
                              <a href="javascript:void(0);" class="msg-reply-link" data-msg-id="<?php echo $this->_var['message']['msg_id']; ?>" data-order-id="<?php echo $this->_var['message']['order_id']; ?>" data-title="<?php echo htmlspecialchars($this->_var['message']['msg_title']); ?>">回覆</a>
                              <span> | </span>
                              <a href="user.php?act=del_msg&amp;id=<?php echo $this->_var['key']; ?>&amp;order_id=<?php echo $this->_var['message']['order_id']; ?>" title="<?php echo $this->_var['lang']['drop']; ?>" onClick="if (!confirm('<?php echo $this->_var['lang']['confirm_remove_msg']; ?>')) return false;"><?php echo $this->_var['sccccc']; ?></a>
                            </div>
                          </div>
                        </div>
					<?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
                    </div>
					<?php endif; ?>
				</div>
				<div class="address-edit-modal">
					<div class="account-set">
						<div class="title msg-title-with-back">
							<div>
								<i class="iconfont icon-left"></i> <?php echo $this->_var['wyly']; ?>
							</div>
							
							<?php if ($this->_var['order_info']): ?>
							<button type="button" class="user-btn msg-back-to-order" onclick="location.href='<?php echo $this->_var['order_info']['url']; ?>'">返回訂單詳情</button>
							<?php endif; ?>
						</div>
						<form action="user.php" method="post" enctype="multipart/form-data" name="formMsg" onSubmit="return submitMsg()">
						<div class="content">
							<?php if ($this->_var['order_info']): ?>
							<div class="input-content">
								<div class="name"><?php echo $this->_var['lang']['order_number']; ?></div>
								<div class="input" readonly="readonly">
									<input onclick='location.href=("<?php echo $this->_var['order_info']['url']; ?>")' type="button" value="<?php echo $this->_var['order_info']['order_sn']; ?>">
									<input name="msg_type" type="hidden" value="5" />
	                                <input name="order_id" type="hidden" value="<?php echo $this->_var['order_info']['order_id']; ?>"/>
	                            </div>
							</div>
							<?php else: ?>
							<div class="input-content">
								<div class="name">
									<?php echo $this->_var['lylx']; ?>
									<span style="margin-left:6px;">
										<label style="margin-right:8px;">
											<input type="radio" name="msg_type" value="0" checked="checked" /> <?php echo $this->_var['lang']['type0']; ?>
										</label>
										<label style="margin-right:8px;">
											<input type="radio" name="msg_type" value="1" /> <?php echo $this->_var['lang']['type1']; ?>
										</label>
										<label style="margin-right:8px;">
											<input type="radio" name="msg_type" value="2" /> <?php echo $this->_var['lang']['type2']; ?>
										</label>
										<label style="margin-right:8px;">
											<input type="radio" name="msg_type" value="3" /> <?php echo $this->_var['lang']['type3']; ?>
										</label>
										<label>
											<input type="radio" name="msg_type" value="4" /> 求購
										</label>
									</span>
								</div>
							</div>
                            <?php endif; ?>
							<div class="input-content">
								<div class="name"><?php echo $this->_var['lyzt']; ?></div>
								<div class="input"><input name="msg_title" type="text" /></div>
							</div>

							<div class="input-content">
								<div class="name"><?php echo $this->_var['lynr']; ?></div>
								<div class="input">
									<textarea name="msg_content" placeholder="<?php echo $this->_var['qqrlynr']; ?>" rows="3" class="input-block"></textarea>
								</div>
							</div>

							<div class="input-content">
								<div class="name"><?php echo $this->_var['scnr']; ?></div>
								<div class="input"><input name="message_img" type="file" placeholder="<?php echo $this->_var['qsrxzwj']; ?>" /></div>
							</div>

							<div class="text-center">
								<input type="hidden" name="act" value="act_add_message" />
								<button type="submit" class="user-btn"><?php echo $this->_var['tjse']; ?></button>
							</div>
						</div>
						</form>
					</div>
				</div>
</div>                





</div>





</div>
</div>
</div>
</div>
<div class="code">盡享9折優惠<span class="code_close">x</span></div>



<?php endif; ?>     

 
<?php if ($this->_var['action'] == "account_raply" || $this->_var['action'] == "account_log" || $this->_var['action'] == "account_deposit" || $this->_var['action'] == "account_detail" || $this->_var['action'] == "act_account" || $this->_var['action'] == "dlfc_log"): ?> 






 <div class="dashboard"> 
 
          
          <div class="dashboard-header" style="display:none;">
            <div class="user-profile">
              <div class="hot_product_title">
                <h2 class="user-title" style="text-align:left;"><span class="">資金管理</span></h2>
              </div>
            </div>
            <select class="select_zijin">
              <option value="1" selected="">充值成為代理</option>
              <option value="2">獎金提現</option>
              <option value="3">查看帳戶明細</option>
              <option value="4">查看申請記錄</option>
              <option value="5">查看獎金已發和未發數</option>
            </select>
          </div>
           
		  
  
  
  <div class="hot_product_title">
       <h2 class="user-title" style="text-align:left;"><span class=""><?php echo $this->_var['zjgl']; ?></span></h2>
   </div>
  
  
  <div id="menu"> 
    
    <div id="menu"> 
      
      <div>
        <ul id="nav_tag">
          <li><a href="user.php?act=account_deposit" <?php if ($this->_var['action'] == "account_deposit"): ?>class="selected"<?php endif; ?> ><?php echo $this->_var['czcwdl']; ?></a></li>
          <li><a href="user.php?act=account_raply" <?php if ($this->_var['action'] == "account_raply"): ?>class="selected"<?php endif; ?>><?php echo $this->_var['jjtx']; ?></a></li>
          <li><a href="user.php?act=account_detail" <?php if ($this->_var['action'] == "account_detail"): ?>class="selected"<?php endif; ?>><?php echo $this->_var['lang']['add_surplus_log']; ?></a></li>
          <li><a href="user.php?act=account_log" <?php if ($this->_var['action'] == "account_log"): ?>class="selected"<?php endif; ?>><?php echo $this->_var['lang']['view_application']; ?></a></li>
          <li><a href="user.php?act=dlfc_log" <?php if ($this->_var['action'] == "dlfc_log"): ?>class="selected"<?php endif; ?>><?php echo $this->_var['ckjjyf']; ?></a></li>
        </ul>
      </div>
      
      <div id="menu_con"> 
      
      
      

  <script type="text/javascript">
		        <?php $_from = $this->_var['lang']['account_js']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('key', 'item');if (count($_from)):
    foreach ($_from AS $this->_var['key'] => $this->_var['item']):
?>
		        var <?php echo $this->_var['key']; ?> = "<?php echo $this->_var['item']; ?>";
		        <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
		        </script>

                <?php if ($this->_var['action'] == "account_deposit"): ?>
	                <script>
	                //展开選擇弹出框
					$(document).on('touchend', '.show-payment', function() {
						$('.select-modal.payment').addClass('show');
					})

					//關閉選擇弹出框
					$(document).on('touchend', '.select-modal', function(e) {
						if($(e.target).closest(".select-modal-content").length <= 0) {
							$('.select-modal').removeClass('show');
						}
					})

					//選擇弹出框選中事件
					$(document).on('touchend', '.select-modal-box', function() {
						$(this).closest('.select-modal').find('.select-modal-box').removeClass('active');
						$(this).closest('.select-modal').find('input').prop('checked', '')
						$(this).addClass('active');
						$(this).find('input').prop('checked', 'checked');

						$('#pre_paymentVal').val($(this).find('input').prop('value'));
						$('#pre_paymentName').val($(this).find('input').attr('attr_name'));
					})

                    //为确定按钮绑定關閉選擇弹出框
					$(document).on('touchend', '#button_confirm', function(e) {
						$("#payment_id").val($("#pre_paymentVal").val());
						$("#payment_name").html($("#pre_paymentName").val());
						$('.select-modal').removeClass('show');
					})

	                </script>

                <div class="account-set">
					<div class="title"><?php echo $this->_var['czcwdl']; ?> </div>
					<form name="formSurplus" method="post" action="user.php" onSubmit="return submitSurplus()">
					<div class="content">
						<div class="input-content">
							<div class="name"><?php echo $this->_var['lang']['deposit_money']; ?></div>
							<div class="input"><input type="text" name="amount" value="<?php echo htmlspecialchars($this->_var['order']['amount']); ?>" /></div>
						</div>
						
						<div class="input-content">
							<div class="name"><?php echo $this->_var['czlx']; ?></div>
							<div class="select input">
								<select class="input-block" name="dl_type">
									<option value="0"><?php echo $this->_var['dlcz']; ?></option>
									<option value="1"><?php echo $this->_var['yecz']; ?></option>
								</select>
							</div>
						</div>

						<div class="input-content">
							<div class="name"><?php echo $this->_var['lang']['process_notic']; ?></div>
							<div class="input"><input name="user_note" type="text" placeholder="<?php echo htmlspecialchars($this->_var['order']['user_note']); ?>" /></div>
						</div>

						<div class="input-content">
							<div class="name"><?php echo $this->_var['lang']['payment']; ?></div>
							<div class="submit-box show-payment input">
								<i class="iconfont icon-down"></i>
								<div class="content">
									<input type="hidden" id="payment_id" name="payment_id" value="<?php echo $this->_var['default_payment_value']; ?>">
									<span id="payment_name"><?php echo $this->_var['default_payment_name']; ?></span>
								</div>
							</div>
						</div>

						<br />
						<div class="text-center">
							<input type="hidden" name="surplus_type" value="0" />
                            <input type="hidden" name="rec_id" value="<?php echo $this->_var['order']['id']; ?>" />
                            <input type="hidden" name="act" value="act_account" />
							<input type="submit" class="btn" name="submit" value="<?php echo $this->_var['lang']['submit_request']; ?>" />
                            <input type="reset" class="btn btn-gray" name="reset" value="<?php echo $this->_var['lang']['button_reset']; ?>" />
						</div>
					</form>
					</div>	
				</div>
				<div class="select-modal payment">
					<div class="select-modal-content">
						<?php $_from = $this->_var['payment']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'list');$this->_foreach['name'] = array('total' => count($_from), 'iteration' => 0);
if ($this->_foreach['name']['total'] > 0):
    foreach ($_from AS $this->_var['list']):
        $this->_foreach['name']['iteration']++;
?>
						<div class="select-modal-box <?php if (($this->_foreach['name']['iteration'] <= 1)): ?>active<?php endif; ?>">
							<div class="name">
								<span class="pull-right"><?php echo $this->_var['lang']['pay_fee']; ?>:<?php echo $this->_var['list']['pay_fee']; ?></span>
								<div class="radio-box">
									<input type="radio" value="<?php echo $this->_var['list']['pay_id']; ?>" attr_name="<?php echo $this->_var['list']['pay_name']; ?>" <?php if (($this->_foreach['name']['iteration'] <= 1)): ?>checked<?php endif; ?> />
									<span class="choose">√</span>
								</div>
								<?php echo $this->_var['list']['pay_name']; ?>
							</div>
							<div class="desc">
								<p><?php echo $this->_var['list']['pay_desc']; ?></p>
							</div>
						</div>
						<?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
		
						<div class="btn btn-block" id="button_confirm"><?php echo $this->_var['qdd']; ?></div>
						<input id="pre_paymentName" type="hidden" value="">
						<input id="pre_paymentVal" type="hidden" value="">
					</div>
				</div>
				<?php endif; ?>


        <?php if ($this->_var['action'] == "account_log"): ?>
        <div class="tag" style="display:block">
          
          <table class="order-table checkApplication_PC">
            <thead>
              <tr>
                <th><?php echo $this->_var['lang']['process_time']; ?></th>
                <th><?php echo $this->_var['lang']['surplus_pro_type']; ?></th>
                <th><?php echo $this->_var['lang']['money']; ?></th>
                <th><?php echo $this->_var['lang']['process_notic']; ?></th>
                <th><?php echo $this->_var['lang']['admin_notic']; ?></th>
                <th><?php echo $this->_var['lang']['is_paid']; ?></th>
                <th><?php echo $this->_var['lang']['handle']; ?></th>
              </tr>
            </thead>
            <tbody>
              <?php $_from = $this->_var['account_log']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'item');if (count($_from)):
    foreach ($_from AS $this->_var['item']):
?>
              <tr>
                <td align="center" ><?php echo $this->_var['item']['add_time']; ?></td>
                <td align="center" ><?php echo $this->_var['item']['type']; ?></td>
                <td align="center" ><?php echo $this->_var['item']['amount']; ?></td>
                <td align="center" ><?php echo $this->_var['item']['short_user_note']; ?></td>
                <td align="center" ><?php echo $this->_var['item']['short_admin_note']; ?></td>
                <td align="center" ><?php echo $this->_var['item']['pay_status']; ?></td>
                <td align="center" ><?php echo $this->_var['item']['handle']; ?> 
                  <?php if (( $this->_var['item']['is_paid'] == 0 && $this->_var['item']['process_type'] == 1 ) || $this->_var['item']['handle']): ?> 
                  <a href="user.php?act=cancel&id=<?php echo $this->_var['item']['id']; ?>" onclick="if (!confirm('<?php echo $this->_var['lang']['confirm_remove_account']; ?>')) return false;"><?php echo $this->_var['lang']['is_cancel']; ?></a> 
                  <?php endif; ?></td>
              </tr>
              <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
            </tbody>
            <tfoot>
            <td colspan="7" align="right"><?php echo $this->_var['ndqd']; ?>： <span class="keynote">(<?php echo $this->_var['lang']['account_balance']; ?>：<?php echo $this->_var['user_money']['user_money_format']; ?><?php if ($this->_var['user_money']['dl_money']): ?>+<?php echo $this->_var['jmjjj']; ?>：<?php echo $this->_var['user_money']['dl_money_format']; ?><?php endif; ?><?php if ($this->_var['user_money']['dlfcmoney']): ?>+<?php echo $this->_var['jjjss']; ?>：<?php echo $this->_var['user_money']['dlfcmoney_format']; ?><?php endif; ?>)</span></td>
                </tfoot>
          </table>
          
          
      
      <section id="orders" class="checkApplication_APP">
        <div class="user-order-list">
                    
					<div class="user-order-box">	
						<div class="item"><?php echo $this->_var['zhye']; ?>：<?php echo $this->_var['user_money']['user_money_format']; ?></div>
						<div class="item"><?php echo $this->_var['jmjjj']; ?>：<?php echo $this->_var['user_money']['dl_money_format']; ?></div>
						<div class="item"><?php echo $this->_var['jjjss']; ?>：<?php echo $this->_var['user_money']['dlfcmoney_format']; ?></div>
					</div>
					
					<div class="checkDetails_box">	
                       
					   <div class="itemTitle"><?php echo $this->_var['mx']; ?>：</div>
					    <?php $_from = $this->_var['account_log']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'item');if (count($_from)):
    foreach ($_from AS $this->_var['item']):
?>
                       
                       <div class="checkContent">
						<div class="item"><?php echo $this->_var['czsjj']; ?>：<?php echo $this->_var['item']['add_time']; ?></div>
						<div class="item"><?php echo $this->_var['lxxx']; ?>：<?php echo $this->_var['item']['type']; ?></div>
						<div class="item"><?php echo $this->_var['jee']; ?>：<?php echo $this->_var['item']['amount']; ?></div>
                        <div class="item"><?php echo $this->_var['hybz']; ?>：<?php echo $this->_var['item']['short_user_note']; ?></div>
                        <div class="item"><?php echo $this->_var['glybz']; ?>：<?php echo $this->_var['item']['short_admin_note']; ?></div>
                        <div class="item"><?php echo $this->_var['zttt']; ?>：<?php echo $this->_var['item']['pay_status']; ?></div>
                        <div class="item"><?php echo $this->_var['czzzz']; ?>：<span style="color:red"><?php echo $this->_var['item']['handle']; ?> 
                  <?php if (( $this->_var['item']['is_paid'] == 0 && $this->_var['item']['process_type'] == 1 ) || $this->_var['item']['handle']): ?> 
                  <a href="user.php?act=cancel&id=<?php echo $this->_var['item']['id']; ?>" onclick="if (!confirm('<?php echo $this->_var['lang']['confirm_remove_account']; ?>')) return false;"><?php echo $this->_var['lang']['is_cancel']; ?></a> 
                  <?php endif; ?></span></div>
                      </div>
                      
                       <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
                            
					</div>		
				</div>
      </section>
      
      
        </div>
        <?php endif; ?> 
        <?php if ($this->_var['action'] == "account_detail"): ?>
        
        <div class="tag account_detail_PC">
          <table class="order-table">
            <thead>
              <tr>
                <th><?php echo $this->_var['lang']['process_time']; ?></th>
                <th><?php echo $this->_var['lang']['surplus_pro_type']; ?></th>
                <th><?php echo $this->_var['lang']['money']; ?></th>
                <th><?php echo $this->_var['lang']['change_desc']; ?></th>
              </tr>
            </thead>
            <tbody>
              <?php $_from = $this->_var['account_log']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'item');if (count($_from)):
    foreach ($_from AS $this->_var['item']):
?>
              <tr>
                <td align="center"><?php echo $this->_var['item']['change_time']; ?></td>
                <td align="center"><?php echo $this->_var['item']['type']; ?></td>
                <td align="center"><?php echo $this->_var['item']['amount']; ?></td>
                <td align="center"><?php if ($this->_var['item']['short_change_desc'] == 1 || $this->_var['item']['short_change_desc'] == 2): ?><?php echo $this->_var['tkk']; ?><?php else: ?><?php echo $this->_var['item']['short_change_desc']; ?><?php endif; ?></td>
              </tr>
              <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
            </tbody>
            <tfoot>
            <td colspan="4" align="right"><?php echo $this->_var['ndqd']; ?>： <span class="keynote">(<?php echo $this->_var['lang']['account_balance']; ?>：<?php echo $this->_var['user_money']['user_money_format']; ?><?php if ($this->_var['user_money']['dl_money']): ?>+<?php echo $this->_var['jmjjj']; ?>：<?php echo $this->_var['user_money']['dl_money_format']; ?><?php endif; ?><?php if ($this->_var['user_money']['dlfcmoney']): ?>+<?php echo $this->_var['jjjss']; ?>：<?php echo $this->_var['user_money']['dlfcmoney_format']; ?><?php endif; ?>)</span></td>
                </tfoot>
          </table>
        </div>
        
        
        
        <div class="user-order-list account_detail_APP">
                	<div class="accountTitle"><?php echo $this->_var['kyzj']; ?></div>
					<div class="user-order-box">
						<div class="item"><?php echo $this->_var['zhye']; ?>：<?php echo $this->_var['user_money']['user_money_format']; ?></div>
						<div class="item"><?php echo $this->_var['jmjjj']; ?>：<?php echo $this->_var['user_money']['dl_money_format']; ?></div>
						<div class="item"><?php echo $this->_var['jjjss']; ?>：<?php echo $this->_var['user_money']['dlfcmoney_format']; ?></div>
					</div>
					
					<div class="accountTitle"><?php echo $this->_var['mx']; ?> </div>
                    
                    <div class="user-order-list">
					<?php $_from = $this->_var['account_log']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'item');if (count($_from)):
    foreach ($_from AS $this->_var['item']):
?>
					   <div class="user-order-box">
						   <div class="item"><?php echo $this->_var['czsjj']; ?>:<?php echo $this->_var['item']['change_time']; ?></div>
					       <div class="item"><?php echo $this->_var['lang']['surplus_pro_type']; ?>：<?php echo $this->_var['item']['type']; ?></div>
					 	   <div class="item"><?php echo $this->_var['lang']['money']; ?>：<?php echo $this->_var['item']['amount']; ?></div>
						   <div class="item"><?php echo $this->_var['lang']['change_desc']; ?>:<?php if ($this->_var['item']['short_change_desc'] == 1 || $this->_var['item']['short_change_desc'] == 2): ?><?php echo $this->_var['tkk']; ?><?php else: ?><?php echo $this->_var['item']['short_change_desc']; ?><?php endif; ?></div>
				       </div>
					    <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
                    </div>
		</div>
                
                
        <?php endif; ?> 
        <?php if ($this->_var['action'] == "dlfc_log"): ?>
        <div class="tag"  style="display:block">
          <div class="u-form-row">
            <label class="label-title"> <?php echo $this->_var['zhjjhy']; ?>：<?php echo $this->_var['user_money']['dlfcmoney_format']; ?></label>
          </div>
          <div class="u-form-row">
            <label class="label-title"> <?php echo $this->_var['zgfjj']; ?>：<?php echo $this->_var['yf']; ?></label>
          </div>
          <div class="u-form-row">
            <label class="label-title"> <?php echo $this->_var['wfjj']; ?>：<?php echo $this->_var['wf']; ?></label>
          </div>
        </div>
        <?php endif; ?>
        <div class="tag"  style="display:none"> 內容4 </div>
        <div class="tag"  style="display:none"> 內容5 </div>
      </div>
    </div>
  </div>
  <script>
var tabs=function(){
    function tag(name,elem){
        return (elem||document).getElementsByTagName(name);
    }
    //獲得相應ID的元素
    function id(name){
        return document.getElementById(name);
    }
    function first(elem){
        elem=elem.firstChild;
        return elem&&elem.nodeType==1? elem:next(elem);
    }
    function next(elem){
        do{
            elem=elem.nextSibling;  
        }while(
            elem&&elem.nodeType!=1  
        )
        return elem;
    }
    return {
        set:function(elemId,tabId){
            var elem=tag("li",id(elemId));
            var tabs=tag("div",id(tabId));
            var listNum=elem.length;
            var tabNum=tabs.length;
            for(var i=0;i<listNum;i++){
                    elem[i].onclick=(function(i){
                        return function(){
                            for(var j=0;j<tabNum;j++){
                                if(i==j){
                                    tabs[j].style.display="block";
                                    //alert(elem[j].firstChild);
                                    elem[j].firstChild.className="selected";
                                }
                                else{
                                    tabs[j].style.display="none";
                                    elem[j].firstChild.className="";
                                }
                            }
                        }
                    })(i)
            }
        }
    }
}();
tabs.set("nav_tag","menu_con");//執行
</script> 
   
  
</div>



</div>
</div>
</div>


<div class="code">盡享9折優惠<span class="code_close">x</span></div>
<?php endif; ?>  

 
<?php if ($this->_var['action'] == 'collection_list'): ?> 

<div class="dashboard">
  <div class="setting-block">
  
   <div class="hot_product_title">
         <h2 class="user-title"><span class=""><?php echo $this->_var['wdscj']; ?></span></h2>
   </div>
  

  
  <table width="100%" class="shoucang_PC">
    <tr class="shoucang_title">
      <td><?php echo $this->_var['lang']['goods_name']; ?></td>
      <td><?php echo $this->_var['lang']['price']; ?></td>
      <td><?php echo $this->_var['lang']['handle']; ?></td>
    </tr>
    <?php $_from = $this->_var['goods_list']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'goods');if (count($_from)):
    foreach ($_from AS $this->_var['goods']):
?>
    
    <tr class="shoucang_content">
      <td><a href="<?php echo $this->_var['goods']['url']; ?>"><?php echo htmlspecialchars($this->_var['goods']['goods_name']); ?></a></td>
      <td><?php if ($this->_var['goods']['promote_price'] != ""): ?> 
        <?php echo $this->_var['lang']['promote_price']; ?><span><?php echo $this->_var['goods']['promote_price']; ?></span> 
        <?php else: ?> 
        <?php echo $this->_var['lang']['shop_price']; ?><span><?php echo $this->_var['goods']['shop_price']; ?></span> 
        <?php endif; ?></td>
      <td><?php if ($this->_var['goods']['is_attention']): ?> 
        <a href="javascript:if (confirm('<?php echo $this->_var['lang']['del_attention']; ?>')) location.href='user.php?act=del_attention&rec_id=<?php echo $this->_var['goods']['rec_id']; ?>'"><?php echo $this->_var['lang']['no_attention']; ?></a> 
        <?php else: ?> 
        <a href="javascript:if (confirm('<?php echo $this->_var['lang']['add_to_attention']; ?>')) location.href='user.php?act=add_to_attention&rec_id=<?php echo $this->_var['goods']['rec_id']; ?>'"><?php echo $this->_var['lang']['attention']; ?></a> 
        <?php endif; ?> 
        <a href="javascript:if (confirm('<?php echo $this->_var['lang']['remove_collection_confirm']; ?>')) location.href='user.php?act=delete_collection&collection_id=<?php echo $this->_var['goods']['rec_id']; ?>'"><?php echo $this->_var['lang']['drop']; ?></a></td>
    </tr>
    <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
    
  </table>
  
  
  
   <div class="user-order-list shoucang_APP">
    <?php $_from = $this->_var['goods_list']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'goods');if (count($_from)):
    foreach ($_from AS $this->_var['goods']):
?>
       <div class="user-order-box">
						<div class="item"><?php echo $this->_var['lang']['goods_name']; ?>：<a href="<?php echo $this->_var['goods']['url']; ?>"><?php echo htmlspecialchars($this->_var['goods']['goods_name']); ?></a></div>
						<div class="item"><?php echo $this->_var['lang']['price']; ?>：<?php if ($this->_var['goods']['promote_price'] != ""): ?> 
        <?php echo $this->_var['lang']['promote_price']; ?><span><?php echo $this->_var['goods']['promote_price']; ?></span> 
        <?php else: ?> 
        <?php echo $this->_var['lang']['shop_price']; ?><span><?php echo $this->_var['goods']['shop_price']; ?></span> 
        <?php endif; ?></div>
						<div class="item"><?php echo $this->_var['lang']['handle']; ?>: <?php if ($this->_var['goods']['is_attention']): ?> 
        <a href="javascript:if (confirm('<?php echo $this->_var['lang']['del_attention']; ?>')) location.href='user.php?act=del_attention&rec_id=<?php echo $this->_var['goods']['rec_id']; ?>'"><?php echo $this->_var['lang']['no_attention']; ?></a> 
        <?php else: ?> 
        <a href="javascript:if (confirm('<?php echo $this->_var['lang']['add_to_attention']; ?>')) location.href='user.php?act=add_to_attention&rec_id=<?php echo $this->_var['goods']['rec_id']; ?>'"><?php echo $this->_var['lang']['attention']; ?></a> 
        <?php endif; ?> 
        <a href="javascript:if (confirm('<?php echo $this->_var['lang']['remove_collection_confirm']; ?>')) location.href='user.php?act=delete_collection&collection_id=<?php echo $this->_var['goods']['rec_id']; ?>'"><?php echo $this->_var['lang']['drop']; ?></a></div>
      </div>
	   <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
   </div>
  
  
  
</div>

</div>
</div>

</div>
</div>
</div>


<div class="code">盡享9折優惠<span class="code_close">x</span></div>
<?php endif; ?>

</div>
</div>
</div>
<br>
<?php  echo $this->fetch("library/page_footer.lbi"); ?> 
<script src="<?php echo $this->_var['ecs_html_path']; ?>/js/jquery.min.js" type="text/javascript"></script> 
<script>
    $(function(){
        $('ul.nav li.nav-item').hover(function(){
            $(this).children('div.subMenu').stop().slideToggle(0);
        })
    })
	
	$(function() {
	$('.course_item,.course_item1').mouseenter(function() {
		$(this).find('.course_item_name').hide();
		$(this).find('.course_item_modal').addClass('active')
	}).mouseleave(function() {
		$(this).find('.course_item_name').show();
		$(this).find('.course_item_modal').removeClass('active')
	})
})
</script>

<script src="<?php echo $this->_var['ecs_html_path']; ?>/js/item.js" type="text/javascript"></script>
<script type="text/javascript">
  // 設定留言回覆目標（主題 msg_id），供 PC 與手機共用（使用 jQuery 委派）
  $(function () {
    // 點選上方 Tabs 做前端篩選
    $(document).on('click', '.msg-center-tabs button', function () {
      var $btn = $(this);
      var filter = $btn.data('filter');
      if (typeof filter === 'undefined') {return;}

      // 樣式切換
      $btn.addClass('is-active').siblings('button').removeClass('is-active');

      // 找到同一區塊下的卡片列表
      var $wrapper = $btn.closest('.setting-block, .message_APP');
      var $cards = $wrapper.find('.msg-card-list .msg-card');

      $cards.each(function () {
        var $card = $(this);
        var type = $card.data('msg-type');
        if (filter === 'all' || filter === '' || typeof type === 'undefined') {
          $card.show();
        } else {
          if (String(type) === String(filter)) {
            $card.show();
          } else {
            $card.hide();
          }
        }
      });
    });

    // 展開 / 收起每條留言的對話內容（每次只展開一個，展開時其他自動收合）
    $(document).on('click', '.msg-toggle-thread', function (e) {
      e.preventDefault();
      var $btn  = $(this);
      var $card = $btn.closest('.msg-card');
      if (!$card.length) return;
      var $thread = $card.find('.msg-reply-thread').first();
      if (!$thread.length) return;

      var isOpen = $btn.hasClass('is-open');
      if (isOpen) {
        $thread.slideUp(150);
        $btn.removeClass('is-open').text('展開對話');
      } else {
        // 先收合同一個列表內其他已展開的對話
        var $list = $card.closest('.msg-card-list');
        if ($list.length) {
          $list.find('.msg-card').each(function () {
            var $c = $(this);
            if ($c[0] === $card[0]) return;
            var $otherThread = $c.find('.msg-reply-thread').first();
            var $otherBtn = $c.find('.msg-toggle-thread').first();
            if ($otherBtn.length && $otherBtn.hasClass('is-open')) {
              $otherThread.slideUp(150);
              $otherBtn.removeClass('is-open').text('展開對話');
            }
          });
        }
        $thread.slideDown(150);
        $btn.addClass('is-open').text('收合對話');
      }
    });

    $(document).on('click', '.msg-reply-link', function (e) {
      e.preventDefault();

      var $link   = $(this);
      var msgId   = $link.data('msg-id') || 0;
      var orderId = $link.data('order-id') || 0;
      var title   = $link.data('title') || '';

      // 優先使用同一區塊下的表單（手機 APP）；若沒有再退回 PC 區塊或全頁第一個 formMsg
      var $form = $link.closest('.message_APP').find('form[name="formMsg"]').first();
      if (!$form.length) {
        $form = $('.message_PC').find('form[name="formMsg"]').first();
      }
      if (!$form.length) {
        $form = $('form[name="formMsg"]').first();
      }
      if (!$form.length) {return;}

      // 確保有 parent_id 欄位
      var $parentIdInput = $form.find('input[name="parent_id"]');
      if (!$parentIdInput.length) {
        $parentIdInput = $('<input>', {type: 'hidden', name: 'parent_id', id: 'msgParentId'}).appendTo($form);
      }
      $parentIdInput.val(msgId);

      var $orderIdInput = $form.find('input[name="order_id"]');
      if (!$orderIdInput.length) {
        $orderIdInput = $('<input>', {type: 'hidden', name: 'order_id'}).appendTo($form);
      }
      $orderIdInput.val(orderId);

      var $hint = $('#msgReplyHint');
      if ($hint.length) {
        if (msgId && msgId !== 0) {
          $hint.show().text('正在回覆主題：' + (title || msgId));
        } else {
          $hint.hide().text('');
        }
      }

      try {
        var formEl = $form.get(0);
        if (formEl && formEl.scrollIntoView) {
          formEl.scrollIntoView({behavior: 'smooth', block: 'start'});
        }
      } catch (ex) {}

      // 同一卡片中的內嵌回覆框切換顯示（不影響上方對話折疊開關）
      var $card = $link.closest('.msg-card');
      if ($card.length) {
        var $inline = $card.find('.msg-inline-reply').first();
        if ($inline.length) {
          $inline.toggle();
          var $ta = $inline.find('textarea[name="msg_content"]').first();
          if ($ta.length) {
            $ta.focus();
          }
        }
      }
    });

    // 內嵌回覆表單的送出驗證
    window.submitInlineMsg = function (form) {
      if (!form || !form.msg_content) {
        return false;
      }
      var content = $.trim(form.msg_content.value || '');
      if (!content) {
        if (typeof msg_content_empty !== 'undefined') {
          alert(msg_content_empty);
        } else {
          alert('請輸入留言內容');
        }
        return false;
      }
      if (content.length > 2000) {
        alert('留言內容太長，請稍為精簡。');
        return false;
      }
      return true;
    };
  });
  (function(){
    // 待評價：不再用 AJAX 取筆數
  })();
</script>

</body>
</html>