

<div class="card"
     data-id="<?php echo $this->_var['goods']['goods_id']; ?>"
     data-base-price="<?php echo empty($this->_var['goods']['shop_price']) ? '0' : $this->_var['goods']['shop_price']; ?>" 
     data-gallery='[{"src":"/<?php echo $this->_var['goods']['goods_thumb']; ?>"}<?php $_from = $this->_var['goods']['gallery']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'img');if (count($_from)):
    foreach ($_from AS $this->_var['img']):
?>, {"src":"/<?php echo $this->_var['img']; ?>"}<?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>]'>

  
  <div class="main-image">
    <a href="<?php echo $this->_var['ecs_site_root']; ?>/goods.php?id=<?php echo $this->_var['goods']['goods_id']; ?>" class="main-image-link" title="<?php echo htmlspecialchars($this->_var['goods']['goods_name']); ?><?php if ($this->_var['goods']['keywords']): ?> - <?php echo $this->_var['goods']['keywords']; ?><?php endif; ?>">
      <img loading="lazy" class="main-img" src="/<?php echo $this->_var['goods']['goods_thumb']; ?>" alt="<?php echo htmlspecialchars($this->_var['goods']['goods_name']); ?><?php if ($this->_var['goods']['keywords']): ?> - <?php echo $this->_var['goods']['keywords']; ?><?php endif; ?>" />
    </a>
  </div>

  
  <div class="thumb-gallery">
    
    <button class="thumb-prev" type="button">‹</button>
    <div class="thumb-container"></div>
    <button class="thumb-next" type="button">›</button>
  </div>

  
  <div class="info">
    <div class="name"><?php echo htmlspecialchars($this->_var['goods']['goods_name']); ?></div>
    <div class="price">
      <span id="price_<?php echo $this->_var['goods']['goods_id']; ?>">
        <?php if ($this->_var['goods']['promote_price']): ?>
          <?php echo $this->_var['goods']['promote_price']; ?>
          <span class="old-price"><?php echo $this->_var['goods']['shop_price']; ?></span>
        <?php else: ?>
          <?php echo $this->_var['goods']['shop_price']; ?>
        <?php endif; ?>
      </span>
    </div>
    <div id="stock-info_<?php echo $this->_var['goods']['goods_id']; ?>" class="stock-info" style="display:none"></div>

    <div class="mobile-actions">
      <a class="detail-btn"
         href="<?php echo $this->_var['ecs_site_root']; ?>/goods.php?id=<?php echo $this->_var['goods']['goods_id']; ?>"
         title="<?php echo htmlspecialchars($this->_var['goods']['goods_name']); ?><?php if ($this->_var['goods']['keywords']): ?> - <?php echo $this->_var['goods']['keywords']; ?><?php endif; ?>">
        <?php echo $this->_var['lang']['ckcq']; ?>
      </a>
      <button class="cart-btn"><?php echo $this->_var['lang']['cm']; ?></button>
    </div>
  </div>

  
  <div class="attrs">
    <input type="hidden" name="attr_<?php echo $this->_var['goods']['goods_id']; ?>" id="attr_main_<?php echo $this->_var['goods']['goods_id']; ?>">
    <input type="hidden" name="number_<?php echo $this->_var['goods']['goods_id']; ?>" value="1">
    <?php $this->_var['specification'] = $this->_var['goods']['specification']; echo $this->fetch("library/attrs_inner.lbi"); ?>
    <button class="add-cart-btn"><?php echo $this->_var['lang']['add_to_cart']; ?></button>
    <button class="cancel-cart-btn">✕ <?php echo $this->_var['lang']['is_cancel']; ?></button>
  </div>

  
  <div class="popup-attrs hidden">
    <div class="popup-inner">
      <div class="popup-title"><?php echo $this->_var['lang']['select_spe']; ?></div>
      <?php $this->_var['specification'] = $this->_var['goods']['specification']; echo $this->fetch("library/attrs_inner.lbi"); ?>
      <button class="add-cart-confirm"><?php echo $this->_var['lang']['qrjrgwc']; ?></button>
      <button class="popup-close"><?php echo $this->_var['lang']['is_cancel']; ?></button>
    </div>
  </div>
</div>


<style>
/* =========================
   Shopify Premium LOOK (不改任何互動/JS)
   ========================= */

.stock-info{
  font-size: 12px;
  color: rgba(0,0,0,.55);
  margin-top: 6px;
  letter-spacing: .2px;
}

/* Card */
.card{
  position: relative;
  width: 100%;
  background: #fff;
  border: 1px solid rgba(15, 15, 15, .08);
  border-radius: 16px;
  padding: 8px;
  margin: 6px;
  overflow: visible; /* 讓 attrs 浮層可以完整顯示 */
  box-shadow: 0 10px 30px rgba(0,0,0,.06);
  transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
  font-family: "DM Sans", Arial, sans-serif;
}

@media (hover:hover) and (pointer:fine){
  .card:hover{
    transform: translateY(-2px);
    box-shadow: 0 16px 40px rgba(0,0,0,.10);
    border-color: rgba(15, 15, 15, .14);
    z-index: 50;
  }
}

/* Image：主圖全佔 card 寬度（含左右 padding 區域） */
.main-image{
  position: relative;
  margin-left: -8px;
  margin-right: -8px;
  margin-top: -8px;
  width: calc(100% + 16px);
  border-radius: 14px 14px 0 0;
  overflow: hidden;
  background: #f6f3f1;
}

.main-image-link{
  display: block;
  width: 100%;
  height: 100%;
  text-decoration: none;
  color: inherit;
}

.main-image img{
  width: 100%;
  aspect-ratio: 1 / 1;
  object-fit: cover;
  display: block;
  border-radius: 0;
  transform: scale(1.0001);
  transition: transform .35s ease;
}

@media (hover:hover) and (pointer:fine){
  .card:hover .main-image img{
    transform: scale(1.04);
  }
}

/* Thumb gallery：箭頭 + 中間縮圖區佔滿，確保 4 個縮圖完整顯示 */
.thumb-gallery{
  display: flex;
  align-items: center;
  gap: 6px;
  margin-top: 10px;
  width: 100%;
  min-width: 0;
}

/* ✅ 更乾淨 Shopify 箭咀（玻璃圓形） */
.thumb-prev, .thumb-next{
  width: 36px;
  height: 36px;
  border-radius: 999px;
  border: 1px solid rgba(0,0,0,.10);
  background: rgba(255,255,255,.92);
  color: rgba(0,0,0,.70);
  font-size: 20px;      /* ‹ › 大小 */
  font-weight: 800;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  line-height: 1;
  box-shadow: 0 10px 22px rgba(0,0,0,.10);
  backdrop-filter: blur(10px);
  cursor: pointer;
  transition: transform .15s ease, box-shadow .15s ease, border-color .15s ease, background .15s ease;
  user-select: none;
}

@media (hover:hover) and (pointer:fine){
  .thumb-prev:hover, .thumb-next:hover{
    transform: translateY(-1px);
    box-shadow: 0 14px 28px rgba(0,0,0,.14);
    border-color: rgba(0,0,0,.18);
    background: #fff;
  }
}

.thumb-prev:active, .thumb-next:active{
  transform: translateY(0px);
  box-shadow: 0 8px 16px rgba(0,0,0,.10);
}

.thumb-prev:disabled, .thumb-next:disabled{
  opacity: .35;
  cursor: not-allowed;
  box-shadow: none;
  transform: none;
}

/* ✅ 小屏微調 */
@media (max-width: 430px){
  .thumb-prev, .thumb-next{
    width: 32px;
    height: 32px;
    font-size: 18px;
  }
}

.thumb-container{
  display: flex;
  gap: 6px;
  overflow: hidden;
  padding: 2px 0;
  flex: 1 1 0;
  min-width: 0;
  justify-content: center;
}

/* 4 個縮圖平均分配寬度，完整顯示在同一行 */
.thumb-container img{
  width: calc((100% - 3 * 6px) / 4);
  flex-shrink: 0;
  aspect-ratio: 1;
  object-fit: cover;
  border-radius: 10px;
  border: 1px solid rgba(0,0,0,.12);
  background: #fff;
  opacity: .92;
  transition: transform .15s ease, opacity .15s ease, border-color .15s ease;
  cursor: pointer;
}

@media (hover:hover) and (pointer:fine){
  .thumb-container img:hover{
    transform: translateY(-1px);
    opacity: 1;
    border-color: rgba(0,0,0,.18);
  }
}

/* Info */
.info .name{
  font-size: 14px;
  font-weight: 650;
  letter-spacing: .2px;
  line-height: 1.35;
  color: #151515;
  margin-top: 10px;
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
  min-height: 0;
}

.info .price{
  margin-top: 8px;
  color: #8b5a4a;
  font-weight: 800;
  letter-spacing: .2px;
}

.old-price{
  text-decoration: line-through;
  color: rgba(0,0,0,.40);
  font-size: 12px;
  margin-left: 8px;
  font-weight: 600;
}

/* Buttons（外觀升級；互動不改） */
.mobile-actions{
  display: flex;
  justify-content: space-between;
  gap: 10px;
  margin-top: 12px;
}

.detail-btn, .cart-btn{
  flex: 1;
  padding: 10px 12px;
  border: 1px solid rgba(0,0,0,.12);
  border-radius: 14px;
  font-size: 13px;
  cursor: pointer;
  transition: transform .15s ease, border-color .15s ease, background .15s ease;
}

.detail-btn{
  background: #fff;
  color: #1a1a1a;
}

.cart-btn{
  background: #d4a76a; /* 你原本色保留 */
  border-color: rgba(0,0,0,.08);
  color: #fff;
}

.cart-btn:hover{
  background: #c69544; /* 保留你原本 hover 色 */
}

@media (hover:hover) and (pointer:fine){
  .detail-btn:hover{
    transform: translateY(-1px);
    border-color: rgba(0,0,0,.18);
  }
  .cart-btn:hover{
    transform: translateY(-1px);
  }
}

/* Desktop attrs panel（玻璃感） */
/* ✅ 屬性區緊貼圖片底部 */
.attrs{
  display: none;
  position: absolute;
  top: 100%;
  margin-top: -6px;
  left: 0;
  width: 100%;
  z-index: 120;
  padding: 14px 16px;
  background: rgba(255,255,255,.96);
  border: 1px solid rgba(0,0,0,.10);
  border-radius: 0 0 18px 18px;
  box-shadow: 0 20px 55px rgba(0, 0, 0, 0.18);
  backdrop-filter: blur(10px);
}

/* ✅ 保留原本互動：hover 出 attrs */
.card:hover .attrs{display:block;}

@media (max-width: 1023px){
  .attrs{display:none !important;}
}

/* attr labels */
.attr-label{
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: rgba(0,0,0,.04);
  padding: 8px 12px;
  margin: 6px 6px 0 0;
  border-radius: 999px;
  font-size: 13px;
  cursor: pointer;
  border: 1px solid rgba(0,0,0,.08);
  transition: transform .15s ease, border-color .15s ease, background .15s ease;
  vertical-align: middle;
}

@media (hover:hover) and (pointer:fine){
  .attr-label:hover{
    transform: translateY(-1px);
    border-color: rgba(0,0,0,.14);
  }
}

.attr-label.active{
  background: rgba(212, 167, 106, .18);
  border-color: rgba(212, 167, 106, .40);
  color: #6f4337;
}

.add-cart-btn, .add-cart-confirm{
  background: #8b5a4a;
  color: #fff;
  border: 1px solid #8b5a4a;
  padding: 10px 14px;
  border-radius: 14px;
  margin-top: 12px;
  cursor: pointer;
  font-weight: 800;
  font-size: 13px;
}

.cancel-cart-btn, .popup-close{
  background: transparent;
  border: none;
  color: rgba(0,0,0,.55);
  margin-left: 8px;
  cursor: pointer;
}

/* popup */
.popup-attrs{
  display:flex;
  position:fixed;
  z-index:999;
  inset:0;
  background: rgba(0,0,0,0.45);
  align-items:center;
  justify-content:center;
  padding:18px;
}

.popup-attrs.hidden{display:none !important;}

.popup-inner{
  background:#fff;
  padding:18px 16px;
  border-radius:18px;
  width:92%;
  max-width:420px;
  text-align:left;
  border:1px solid rgba(0,0,0,.10);
  box-shadow:0 22px 70px rgba(0,0,0,.25);
}

.popup-title{
  font-weight:900;
  margin-bottom:12px;
  color:#1a1a1a;
  letter-spacing:.2px;
}

/* disabled / soldout */
.attr-label.disabled{
  opacity: 0.45;
  cursor: not-allowed;
  background: rgba(0,0,0,.03);
  color: rgba(0,0,0,.45);
  position: relative;
  overflow: hidden;
}

.attr-label.disabled:after{
  content:"";
  position:absolute;
  top:50%;
  left:10px;
  right:10px;
  height:1px;
  background: rgba(0,0,0,.35);
}

.soldout-tag{
  position: relative;
  display: inline-block;
  background: rgba(217,83,79,0.92);
  color: #fff;
  font-size: 10px;
  padding: 0 5px;
  margin-left: 6px;
  border-radius: 5px;
  line-height: 16px;
  vertical-align: middle;
}

/* 小屏按鈕 */
@media (max-width: 767px){
  .detail-btn, .cart-btn{
    padding: 9px 10px;
    font-size: 12px;
    border-radius: 12px;
  }
}

/* 縮圖區：維持 gap 與圓角，寬度由上方 calc 統一分配，確保 4 張完整顯示 */
@media (max-width: 430px){
  .thumb-container{gap: 4px;}
  .thumb-container img{width: calc((100% - 3 * 4px) / 4); border-radius: 8px;}
}
@media (min-width: 431px){
  .thumb-container img{border-radius: 10px;}
}
@media (min-width: 1024px){
  .thumb-container img{border-radius: 12px;}
}

/* device hint（保留） */
.device-hint{
  position:absolute;
  top:5px;
  right:5px;
  background: rgba(0,0,0,0.6);
  color:#fff;
  font-size:10px;
  padding:2px 5px;
  border-radius:3px;
  z-index:10;
}
</style>


<script>
// ✅ JS 完全保留原樣（互動不改）
if (typeof window.EC_Cart === 'undefined') {
  window.EC_Cart = {
    isAddingToCart: false,
    detectDeviceType: function() {return window.innerWidth <= 1023 ? 'mobile' : 'desktop';},

    // ✅ 新增：清空已選屬性（PC + Mobile 同步）
    clearSelections: function(card) {
      if (!card) return;

      // 清除所有 active
      var actives = card.querySelectorAll('.attr-label.active');
      for (var i = 0; i < actives.length; i++) {
        actives[i].classList.remove('active');
      }

      // 清空 hidden input（兼容舊表單）
      var goodsId = card.dataset.id;
      var hidden = card.querySelector('#attr_main_' + goodsId);
      if (hidden) hidden.value = '';

      // 清除庫存顯示
      var stockEle = card.querySelector('#stock-info_' + goodsId);
      if (stockEle) {
        stockEle.innerHTML = '';
        stockEle.style.display = 'none';
      }

      // （可選）觸發一次更新（用你原本 debounce）
      if (card.debouncedUpdate) {
        card.debouncedUpdate(card);
      }
    },

    syncAttrSelection: function(card, groupKey, valueId) {
      card.querySelectorAll(`.attr-group[data-group="${groupKey}"]`).forEach(group => {
        group.querySelectorAll('.attr-label').forEach(label => {
          const isTarget = label.dataset.valueId === valueId;
          label.classList.toggle('active', isTarget);
        });
      });
    },
    updatePriceAndStock: function(card) {
      const goodsId = card.dataset.id;
      const basePrice = parseFloat(card.dataset.basePrice);
      const specs = this.getSelectedSpecs(card);

      const params = new URLSearchParams();
      params.append('act', 'category_price');
      params.append('goodsid', goodsId);
      params.append('attr', specs.join(','));

      fetch(`/goods.php?${params.toString()}`)
        .then(res => res.json())
        .then(data => {
          if (data.error === 0) {
            const stockEle = card.querySelector(`#stock-info_${goodsId}`);
            if (stockEle) {
              stockEle.innerHTML = data.stock_info || '库存充足';
              stockEle.style.display = 'none';
            }
            const pcContainer = card.querySelector('.attrs .specs-container');
            const mobileContainer = card.querySelector('.popup-attrs .specs-container');
            if (pcContainer && mobileContainer) {
              pcContainer.innerHTML = data.attr_html;
              mobileContainer.innerHTML = data.attr_html;
            }
          }
        })
        .catch(console.error);
    },
    getSelectedSpecs: function(card) {
      return Array.from(card.querySelectorAll('.attr-label.active')).map(el =>
        `${el.dataset.valueId}_${el.closest('.attr-group').dataset.group}`
      );
    },
    handleAttrClick: function(event) {
      const label = event.target.closest('.attr-label:not(.disabled)');
      if (!label) return;
      event.stopPropagation();
      const group = label.closest('.attr-group');
      if (!group) return;
      const groupKey = group.dataset.group;
      const valueId = label.dataset.valueId;
      const card = label.closest('.card');
      this.syncAttrSelection(card, groupKey, valueId);
      card.debouncedUpdate?.(card);
    },
    initGallery: function(card) {
      const mainImg = card.querySelector('.main-img');
      const thumbContainer = card.querySelector('.thumb-container');
      let galleryRaw = card.dataset.gallery;

      try {
        if (!galleryRaw.trim().endsWith(']')) galleryRaw += ']';
        const gallery = JSON.parse(galleryRaw).map(img => img.src);

        let currentPage = 0;
        const renderThumbs = (page) => {
          thumbContainer.innerHTML = '';
          const start = page * 4;
          const end = Math.min(start + 4, gallery.length);

          for (let i = start; i < end; i++) {
            const thumb = document.createElement('img');
            thumb.src = gallery[i];
            thumb.addEventListener('click', () => mainImg.src = gallery[i]);
            thumbContainer.appendChild(thumb);
          }

          const prevBtn = card.querySelector('.thumb-prev');
          const nextBtn = card.querySelector('.thumb-next');
          if (prevBtn) prevBtn.disabled = (page === 0);
          if (nextBtn) nextBtn.disabled = (end >= gallery.length);
        };

        renderThumbs(currentPage);

        const prevBtn = card.querySelector('.thumb-prev');
        const nextBtn = card.querySelector('.thumb-next');
        prevBtn?.addEventListener('click', () => currentPage > 0 && renderThumbs(--currentPage));
        nextBtn?.addEventListener('click', () => (currentPage + 1) * 4 < gallery.length && renderThumbs(++currentPage));
      } catch (e) {
        console.error('Gallery error:', e);
      }
    },
    validateSelection: function(container) {
      return Array.from(container.querySelectorAll('.attr-group'))
        .every(group => group.querySelector('.attr-label.active'));
    },
    getSelectedText: function(container) {
      return Array.from(container.querySelectorAll('.attr-group'))
        .map(group => {
          const activeLabel = group.querySelector('.attr-label.active');
          return activeLabel ? activeLabel.getAttribute('data-value-id') : null;
        })
        .filter(Boolean);
    },
    sendAddToCart: function(goodsId, spec, callback) {
      if (this.isAddingToCart) {console.log('正在处理中，请稍候...'); return;}
      this.isAddingToCart = true;

      const goods = {sty: 0, quick: 1, spec: spec, goods_id: goodsId, number: 1, parent: 0};
      const encodedData = `goods=${encodeURIComponent(JSON.stringify(goods))}`;

      fetch('/flow.php?step=add_to_cart', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: encodedData
      })
      .then(res => res.json())
      .then(data => {
        alert(data.error > 0 ? data.message : '<?php echo $this->_var['lang']['yccjrgwc']; ?>！');
        addtocartfacebook(data);
        const cartCountElement = document.getElementById('cart-count');
        const currentCount = parseInt(cartCountElement.textContent) || 0;
        cartCountElement.textContent = currentCount + 1;
        this.isAddingToCart = false;
        callback();
      })
      .catch(error => {
        console.error('加入购物车失败:', error);
        alert('<?php echo $this->_var['lang']['czsbcs']; ?>');
        this.isAddingToCart = false;
        callback();
      });
    },
    debounce: function(func, wait) {
      let timeout;
      return (...args) => {
        clearTimeout(timeout);
        timeout = setTimeout(() => func.apply(this, args), wait);
      };
    },
    initCard: function(card) {
      this.initGallery(card);
      card.debouncedUpdate = this.debounce(this.updatePriceAndStock.bind(this, card), 300);
      card.dataset.initialized = 'true';
    },
    initAllCards: function() {
      document.querySelectorAll('.card:not([data-initialized])').forEach(card => {
        this.initCard(card);
      });
    }
  };

  document.addEventListener('click', function(event) {
    const attrLabel = event.target.closest('.attr-label:not(.disabled)');
    if (attrLabel) {EC_Cart.handleAttrClick(event); return;}

    const cartBtn = event.target.closest('.cart-btn');
    if (cartBtn) {
      const card = cartBtn.closest('.card');
      if (card && EC_Cart.detectDeviceType() === 'mobile') {
        card.querySelectorAll('.attr-group').forEach(group => {
          const activeLabel = group.querySelector('.attr-label.active');
          if (activeLabel) {
            const groupKey = group.dataset.group;
            const valueId = activeLabel.dataset.valueId;
            EC_Cart.syncAttrSelection(card.querySelector('.popup-attrs'), groupKey, valueId);
          }
        });
        card.querySelector('.popup-attrs').classList.remove('hidden');
      }
      return;
    }

    const pcCartBtn = event.target.closest('.add-cart-btn');
    if (pcCartBtn) {
      const card = pcCartBtn.closest('.card');
      if (card) {
        const valid = EC_Cart.validateSelection(card.querySelector('.attrs'));
        if (!valid) { alert('<?php echo $this->_var['lang']['qxzsysp']; ?>'); return; }
        pcCartBtn.disabled = true;
        const originalText = pcCartBtn.textContent;
        pcCartBtn.textContent = '<?php echo $this->_var['lang']['clz']; ?>...';
        EC_Cart.sendAddToCart(card.dataset.id, EC_Cart.getSelectedText(card.querySelector('.attrs')), () => {
          pcCartBtn.disabled = false;
          pcCartBtn.textContent = originalText;
        });
      }
      return;
    }

    const mobileConfirmBtn = event.target.closest('.add-cart-confirm');
    if (mobileConfirmBtn) {
      const popup = mobileConfirmBtn.closest('.popup-attrs');
      const card = popup ? popup.closest('.card') : null;
      if (card) {
        const valid = EC_Cart.validateSelection(popup);
        if (!valid) { alert('<?php echo $this->_var['lang']['qxzsysp']; ?>'); return; }
        mobileConfirmBtn.disabled = true;
        const originalText = mobileConfirmBtn.textContent;
        mobileConfirmBtn.textContent = '<?php echo $this->_var['lang']['clz']; ?>...';
        EC_Cart.sendAddToCart(card.dataset.id, EC_Cart.getSelectedText(popup), () => {
          popup.classList.add('hidden');
          mobileConfirmBtn.disabled = false;
          mobileConfirmBtn.textContent = originalText;
        });
      }
      return;
    }

    /* ✅ 改動：取消 / 關閉時，順便清空已選屬性 */
    const closeBtn = event.target.closest('.popup-close, .cancel-cart-btn');
    if (closeBtn) {
      const card = closeBtn.closest('.card');
      if (card && window.EC_Cart && EC_Cart.clearSelections) {
        EC_Cart.clearSelections(card);
      }
      const popup = closeBtn.closest('.popup-attrs');
      if (popup) {popup.classList.add('hidden');}
      return;
    }
  });

  document.addEventListener('DOMContentLoaded', function() {
    EC_Cart.initAllCards();
  });

  window.initAllCards = function() {
    if (window.EC_Cart) {EC_Cart.initAllCards();}
  };
}

function loadMoreProducts() {
  fetch('/get_more_products.php')
    .then(res => res.text())
    .then(html => {
      const container = document.querySelector('.product-list');
      container.insertAdjacentHTML('beforeend', html);
      initAllCards();
    })
    .catch(error => {
      console.error('加载更多产品失败:', error);
    });
}
</script>
<?php  echo $this->fetch("library/facebook_AddToCart.lbi"); ?>
