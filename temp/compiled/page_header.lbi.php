<!DOCTYPE html>
<html lang="zh-Hant">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="chrome=1,IE=edge">
<meta name="viewport" content=" width=device-width, initial-scale=1.0">
<?php if (isset ( $this->_var['canonical_path'] ) && $this->_var['canonical_path']): ?>
<link rel="canonical" href="<?php echo $this->_var['canonical_base_url']; ?><?php echo $this->_var['canonical_path']; ?>" />
<?php endif; ?>

<link  href="<?php echo $this->_var['ecs_html_path']; ?>/images/icon.png" rel="icon" type="image/gif">
<link  href="<?php echo $this->_var['ecs_html_path']; ?>/css/<?php echo $this->_var['main_type']; ?>" rel="stylesheet" type="text/css">
<link  href="<?php echo $this->_var['ecs_html_path']; ?>/css/<?php echo $this->_var['bootstrap_type']; ?>" rel="stylesheet">
<link  href="<?php echo $this->_var['ecs_html_path']; ?>/css/iconfont.css" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="<?php echo $this->_var['ecs_html_path']; ?>/css/syalert.css">

<script>
// 绑定按钮点击事件
function t_c() {
    const currentUrl = new URL(window.location.href);
    const currentParams = new URLSearchParams(currentUrl.search);

    const diquValue = document.getElementById('diqu_va').value;
    const langValue = document.getElementById('lang_va').value;

    const diquParams = new URLSearchParams(diquValue.replace(/^[?&]/, ''));
    diquParams.forEach((v, k) => {currentParams.append(k, encodeURIComponent(v));});

    const langParams = new URLSearchParams(langValue);
    langParams.forEach((v, k) => {currentParams.set(k, encodeURIComponent(v));});

    currentUrl.search = currentParams.toString();
    window.location.href = currentUrl.href;
}

function t_c1() {
    const currentUrl = new URL(window.location.href);
    const currentParams = new URLSearchParams();

    const diquValue = document.getElementById('diqu_va1').value;
    const langValue = document.getElementById('lang_va1').value;

    const originalParams = new URLSearchParams(currentUrl.search);
    originalParams.forEach((value, key) => {currentParams.set(key, value);});

    const cleanDiquValue = diquValue.replace(/^[?&]/, '');
    new URLSearchParams(cleanDiquValue).forEach((value, key) => {currentParams.set(key, value);});

    new URLSearchParams(langValue).forEach((value, key) => {currentParams.set(key, value);});

    currentUrl.search = currentParams.toString();
    window.location.href = currentUrl.href;
}
</script>

<?php  echo $this->fetch("library/facebook_init.lbi"); ?>


<div id="back-to-top" onClick="scrollToTop()"><i class="iconfont icon-up"></i></div>

<script>
// 只有在非drawer模式下才初始化返回顶部功能
if (!window.drawerMode) {
  window.onscroll = function() {scrollFunction()};
  function scrollFunction() {
    var backToTop = document.getElementById("back-to-top");
    if (backToTop) {
      if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
        backToTop.style.display = "block";
      } else {
        backToTop.style.display = "none";
      }
    }
  }
  function scrollToTop() {
    window.scrollTo({top: 0, behavior: 'smooth'});
  }
}
</script>


<style>
  :root{
    --qm-text:#3a2a25;
    --qm-muted:#7a6a64;
    --qm-bg:#ffffff;
    --qm-soft:#f7ece8;
    --qm-line:rgba(0,0,0,.06);
    --qm-shadow:0 18px 40px rgba(0,0,0,.10);
    --qm-radius:14px;
  }

  /* Header：更乾淨、像 Shopify 的黏頂感（不改你原 class，只加效果） */
  .monaka-header{
    background: var(--qm-bg);
    border-bottom: 1px solid var(--qm-line);
  }
  @supports (backdrop-filter: blur(10px)) {
    .monaka-header{
      backdrop-filter: blur(10px);
      background: rgba(255,255,255,.82);
    }
  }

  /* Menu item：更精緻的 hover / 間距 */
  .monaka-menu-body > .monaka-menu-item > a{
    letter-spacing: .2px;
    font-weight: 600;
    color: var(--qm-text);
    border-radius: 999px;
    padding: 10px 12px;
    transition: background .18s ease, transform .18s ease;
  }
  .monaka-menu-body > .monaka-menu-item > a:hover{
    background: rgba(247,236,232,.65);
  }
  .monaka-menu-body > .monaka-menu-item.monaka-menu-active > a{
    background: rgba(247,236,232,.75);
  }

  /* 產品分類 dropdown：更像 Shopify 的 card dropdown */
  .nav-products-cat .products-cat-dropdown{
    min-width: 360px;
    border-radius: var(--qm-radius);
    padding: 10px;
    box-shadow: var(--qm-shadow);
    border: 1px solid var(--qm-line);
    background: #fff;
    overflow: hidden;
  }
  .nav-products-cat .products-cat-dropdown > li > a{
    border-radius: 12px;
    padding: 10px 12px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    transition: background .18s ease;
  }
  .nav-products-cat .products-cat-dropdown a:hover{
    background: var(--qm-soft);
  }
  .nav-products-cat .products-cat-dropdown span{
    color: var(--qm-text);
  }

  /* ✅ PC：產品分類 dropdown（左邊對齊「產品分類」文字） */
  @media (min-width: 1024px) {
    /* 以「產品分類」所在的 li 作為定位基準 */
    .nav-products-cat{
      position: relative;
    }
    /* 整個 dropdown 置中到「產品分類」文字正下方 */
    .nav-products-cat > .products-cat-dropdown{
      min-width: 320px;
      border-radius: 14px;
      padding: 10px;
      box-shadow: 0 18px 40px rgba(0,0,0,.12);
      border: 1px solid rgba(0,0,0,.06);

      position: absolute;
      left: 0 !important;   /* 🔹 左邊對齊「產品分類」文字所在的 li */
      top: 100%;
      transform: none;
      z-index: 100;
    }
    .nav-products-cat .products-cat-dropdown > li{
      position: relative;
    }
    /* 次級分類顯示在首級右邊 */
    .nav-products-cat .products-cat-dropdown > li > ul{
      left: 100% !important;
      top: 0 !important;
      right: auto !important;
      margin-left: 2px;
    }
    /* 第三級同樣在右邊 */
    .nav-products-cat .products-cat-dropdown > li > ul ul{
      left: 100% !important;
      top: 0 !important;
      right: auto !important;
      margin-left: 2px;
    }
  }

  /* ✅ Mobile：下拉更像 Shopify（手指友善、可點展開） */
  @media (max-width: 1023px){
    .nav-products-cat .products-cat-dropdown{
      min-width: auto;
      width: 100%;
    }
    .nav-products-cat .products-cat-dropdown > li > ul,
    .nav-products-cat .products-cat-dropdown > li > ul ul{
      position: static !important;
      margin: 6px 0 0 0 !important;
      border: 1px solid var(--qm-line);
      box-shadow: none;
      border-radius: 12px;
      padding: 8px;
      display: none;
      background: #fff;
    }
    .nav-products-cat .products-cat-dropdown > li.is-open > ul{
      display: block;
    }
    .nav-products-cat .products-cat-dropdown > li > ul > li.is-open > ul{
      display: block;
    }
  }

  /* icon 小微動（更高級） */
  .nav-products-cat .monaka-menu-arrow{
    transition: transform .18s ease;
  }
  .nav-products-cat.is-open > a .monaka-menu-arrow{
    transform: rotate(180deg);
  }

  /* ✅ 導航貼左/貼右：用 .nav-spacer 把會員、地區語言推到右邊 */
  @media (min-width: 1024px) {
    .monaka-header .monaka-menu .monaka-menu-body {
      display: flex !important;
      flex-wrap: wrap !important;
      align-items: center !important;
      width: 100% !important;
    }
    .monaka-header .monaka-menu .monaka-menu-body .nav-spacer {
      margin-left: auto !important;
      width: 0 !important;
      padding: 0 !important;
      overflow: hidden !important;
      list-style: none !important;
    }
  }
  @media (max-width: 1023px) {
    .monaka-header .monaka-menu .monaka-menu-body .nav-spacer {
      display: none !important;
    }
    /* 手機版／≤ 手機屏寬：header 高度 88px；購物車＋搜尋靠最右、LOGO 置中 */
    .header-nav-row {
      display: flex !important;
      align-items: center;
      justify-content: space-between;
      position: relative;
      min-height: 88px !important;
    }
    .header-nav-row .nav-right-app {
      margin-left: auto !important;
      flex: 0 0 auto !important;
    }
    /* LOGO 在手機／iPad 時置中（絕對定位對齊整列中央） */
    .header-nav-row .monaka-logo.monaka-mobile-only.nav-center {
      position: absolute !important;
      left: 50% !important;
      transform: translateX(-50%) !important;
      z-index: 1;
    }
  }

  /* ✅ PC：用一個 row spacer 推 nav-right-app（購物車＋搜尋）到最右 */
  @media (min-width: 1024px) {
    .header-nav-row{
      display:flex;
    }
    .header-nav-row .nav-row-spacer{
      flex:1 1 auto;
    }
    .monaka-header .nav-right-app{
      position: static !important;
      transform: none !important;
      margin-left: 0 !important;
      flex: 0 0 auto !important;
      justify-content: flex-end;
    }
  }
</style>

</head>
<body>

<header class="monaka-header monaka-header-aligned-left" role="banner" style="position:relative;">


<div class="monaka-container monaka-flex monaka-align-middle headertop_PC">

  <div class="nav-left-one monaka-logo monaka-logo-top monaka-desktop-only nav-center nav-left"></div>

  
  <div class="monaka-logo monaka-logo-top monaka-desktop-only nav-center">
    <h1>
      <a href="<?php echo $this->_var['ecs_site_root']; ?>/index.php" title="QUNMARA">
        <img src="<?php echo $this->_var['ecs_html_path']; ?>/img/logos.png" class="monaka-logo-dark" alt="QUNMARA">
      </a>
    </h1>
  </div>

  <div class="monaka-logo monaka-logo-top monaka-desktop-only nav-center nav-right"></div>

</div>




<div class="monaka-container monaka-flex monaka-align-middle monaka-align-justify lg:monaka-align-left header-nav-row">

  <div class="nav-left topleft_APP">
    <div class="monaka-menu-toggler monaka-mobile-only">
      <label for="MONAKA-NAV">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24">
          <path d="M3 18h12v-2H3v2zM3 6v2h18V6H3zm0 7h18v-2H3v2z"></path>
          <path fill="none" d="M0 0h24v24H0V0z"></path>
        </svg>
      </label>
    </div>

    
    <div class="header_indexbox_address">
      <div class="menu address active">
        <i class="iconfont icon-local"></i>
        <div class="mobile-dropmenu">
          <div class="select_box">
            <?php if ($this->_var['user_ids']): ?>
              <select class="select" name="diqu_va" id="diqu_va">
                <option value="rate_id=<?php echo $this->_var['area_rate_idss']; ?>" selected="selected"><?php echo $this->_var['rate_list_name']; ?><br></option>
              </select>
            <?php else: ?>
              <select class="select" name="diqu_va" id="diqu_va">
                <?php $_from = $this->_var['rate_list']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'rate');if (count($_from)):
    foreach ($_from AS $this->_var['rate']):
?>
                <option value="<?php echo $this->_var['rate']['url']; ?>" selected="selected"><?php echo $this->_var['rate']['area_name']; ?><br></option>
                <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
              </select>
            <?php endif; ?>

            <select class="select" name="lang_va" id="lang_va">
              <option value="<?php echo $this->_var['lang_list_name_tw1']; ?>" selected="selected"><?php echo $this->_var['lang_list_name_tw']; ?><br></option>
              <option value="<?php echo $this->_var['lang_list_name_en1']; ?>">English<br></option>
            </select>
          </div>
          <div class="select_buttton"><button onClick="t_c()"><?php echo $this->_var['lang']['qdd']; ?></button></div>
        </div>
      </div>
    </div>

  </div>

  
  <div class="monaka-logo monaka-mobile-only nav-center">
    <h1>
      <a href="<?php echo $this->_var['ecs_site_root']; ?>/index.php" title="QUNMARA">
        <img src="<?php echo $this->_var['ecs_html_path']; ?>/img/logos.png" class="monaka-logo-dark" alt="QUNMARA">
      </a>
    </h1>
  </div>

  <input type="checkbox" id="MONAKA-NAV" class="monaka-menu-monitor monaka-hidden">

  
  <nav class="monaka-menu" role="navigation">
    <ul class="monaka-menu-title">
      <li>
        <div class="monaka-menu-toggler">
          <label for="MONAKA-NAV">
            <i class="iconfont icon-close"></i>
          </label>
        </div>
      </li>
    </ul>

    <ul class="monaka-menu-body">

      
      <li class="monaka-menu-item monaka-menu-active">
        <a href="<?php echo $this->_var['ecs_site_root']; ?>/index.php" title="<?php echo $this->_var['shouye']; ?>">
          <i class="fas fa-home"></i> <span class="font-size20"><?php echo $this->_var['shouye']; ?></span>
        </a>
      </li>

      
      <li class="monaka-menu-item monaka-submenu-right nav-products-cat" id="nav-products-cat">
        <a href="javascript:;" title="<?php echo $this->_var['lang']['cpfl']; ?>">
          <span><?php echo $this->_var['lang']['cpfl']; ?></span><span class="monaka-menu-arrow"></span>
        </a>

        <ul class="products-cat-dropdown">
          <?php $_from = $this->_var['all_cat']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'pcat');if (count($_from)):
    foreach ($_from AS $this->_var['pcat']):
?>
            <!-- 只顯示有商品的首級分類（goods_num > 0） -->
            <?php if ($this->_var['pcat']['goods_num'] > 0): ?>
            <li class="monaka-menu-item">
              
              <a href="<?php echo $this->_var['ecs_site_root']; ?>/category.php?id=<?php echo $this->_var['pcat']['id']; ?>" title="<?php echo $this->_var['pcat']['name']; ?>">
                <span><?php echo $this->_var['pcat']['name']; ?></span>
                <?php if ($this->_var['pcat']['cat_id']): ?><span class="monaka-menu-arrow"></span><?php endif; ?>
              </a>

              
              <?php if ($this->_var['pcat']['cat_id']): ?>
              <ul>
                <?php $_from = $this->_var['pcat']['cat_id']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'scat');if (count($_from)):
    foreach ($_from AS $this->_var['scat']):
?>
                  <li class="monaka-menu-item">
                    <a href="<?php echo $this->_var['ecs_site_root']; ?>/category.php?id=<?php echo $this->_var['scat']['id']; ?>" title="<?php echo $this->_var['scat']['name']; ?>">
                      <span><?php echo $this->_var['scat']['name']; ?></span>
                      <?php if ($this->_var['scat']['cat_id']): ?><span class="monaka-menu-arrow"></span><?php endif; ?>
                    </a>

                    
                    <?php if ($this->_var['scat']['cat_id']): ?>
                    <ul>
                      <?php $_from = $this->_var['scat']['cat_id']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'tcat');if (count($_from)):
    foreach ($_from AS $this->_var['tcat']):
?>
                        <li class="monaka-menu-item">
                          <a href="<?php echo $this->_var['ecs_site_root']; ?>/category.php?id=<?php echo $this->_var['tcat']['id']; ?>" title="<?php echo $this->_var['tcat']['name']; ?>">
                            <span><?php echo $this->_var['tcat']['name']; ?></span>
                          </a>
                        </li>
                      <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
                    </ul>
                    <?php endif; ?>
                  </li>
                <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
              </ul>
              <?php endif; ?>
            </li>
            <?php endif; ?>
          <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
        </ul>
      </li>

      
      <?php $_from = $this->_var['navigator_list']['middle']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'nav');if (count($_from)):
    foreach ($_from AS $this->_var['nav']):
?>
        <?php if ($this->_var['nav']['ctype'] == 'a' && $this->_var['nav']['cid'] > 0): ?>
          <li class="monaka-menu-item">
            <a href="<?php echo $this->_var['ecs_site_root']; ?>/article_cat.php?id=<?php echo $this->_var['nav']['cid']; ?>" title="<?php echo $this->_var['nav']['name']; ?>">
              <span><?php echo $this->_var['nav']['name']; ?></span><span class="monaka-menu-arrow"></span>
            </a>
          </li>
        <?php elseif ($this->_var['nav']['ctype'] != 'c'): ?>
          <li class="monaka-menu-item">
            <a href="<?php echo $this->_var['ecs_site_root']; ?>/<?php echo $this->_var['nav']['url']; ?>" title="<?php echo $this->_var['nav']['name']; ?>">
              <span><?php echo $this->_var['nav']['name']; ?></span><span class="monaka-menu-arrow"></span>
            </a>
          </li>
        <?php endif; ?>
      <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>

      <li class="monaka-menu-item monaka-submenu-right">
        <a href="<?php echo $this->_var['ecs_site_root']; ?>/<?php echo $this->_var['first_activity_url']; ?>"><?php echo $this->_var['idyhhd']; ?> <span class="monaka-menu-arrow"></span></a>
        
      </li>

      
      <li class="monaka-menu-item">
        <?php 
$k = array (
  'name' => 'member_info',
);
echo $this->_echash . $k['name'] . '|' . serialize($k) . $this->_echash;
?>
      </li>

      
      <li class="monaka-menu-item AddressMenu_PC">
        <a href="/#">
          <i class="iconfont icon-local"></i>
          <span class="monaka-menu-arrow"></span>
        </a>
        <ul>
          <div class="select_box">
            <?php if ($this->_var['user_ids']): ?>
              <select class="select" name="diqu_va1" id="diqu_va1">
                <option value="rate_id=<?php echo $this->_var['area_rate_idss']; ?>" selected="selected"><?php echo $this->_var['rate_list_name']; ?><br></option>
              </select>
            <?php else: ?>
              <select class="select" name="diqu_va1" id="diqu_va1">
                <?php $_from = $this->_var['rate_list']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'rate');if (count($_from)):
    foreach ($_from AS $this->_var['rate']):
?>
                <option value="<?php echo $this->_var['rate']['url']; ?>" selected="selected"><?php echo $this->_var['rate']['area_name']; ?><br></option>
                <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
              </select>
            <?php endif; ?>

            <select class="select" name="lang_va1" id="lang_va1">
              <option value="<?php echo $this->_var['lang_list_name_tw1']; ?>" selected="selected"><?php echo $this->_var['lang_list_name_tw']; ?><br></option>
              <option value="<?php echo $this->_var['lang_list_name_en1']; ?>">English<br></option>
            </select>
          </div>
          <div class="select_buttton"><button onClick="t_c1()"><?php echo $this->_var['lang']['qdd']; ?></button></div>
        </ul>
      </li>
    </ul>
  </nav>
  

  
  <div class="nav-row-spacer" style="flex:1 1 auto;"></div>

  <div class="monaka-flex monaka-align-middle nav-right-app">
    <div class="monaka-menu-right-section">
      <?php 
$k = array (
  'name' => 'cart_info',
);
echo $this->_echash . $k['name'] . '|' . serialize($k) . $this->_echash;
?>
    </div>

    <label class="monaka-pointer monaka-flex js-monaka-menu-search-icon" for="MONAKA-SEARCH" style="padding-left:20px;">
      <i class="iconfont icon-search"></i>
    </label>

    <form class="monaka-menu-search" id="search-form" name="searchForm" method="post" action="<?php echo $this->_var['ecs_site_root']; ?>/search.php" onsubmit="return checkSearchText(this);">
      <input class="monaka-hidden" id="MONAKA-SEARCH" type="checkbox">
      <label class="monaka-transparent-overlay" for="MONAKA-SEARCH"></label>

      <div class="monaka-menu-search-field">
        <div class="monaka-container">
          <div class="monaka-menu-search-field-inner">
            <input class="js-monaka-menu-search-field" type="search1" name="keywords" placeholder="<?php echo $this->_var['qsrssnr']; ?>" autocapitalize="off" autocomplete="off">
            <button class="sousuo_button"><?php echo $this->_var['lang']['sstj']; ?></button>
            <label class="monaka-pointer" for="MONAKA-SEARCH">
              <i class="iconfont icon-close"></i>
            </label>
          </div>
        </div>
      </div>
    </form>
  </div>

</div>


</header>


<script>
(function(){
  var wrap = document.getElementById('nav-products-cat');
  if(!wrap) return;

  var isMobile = function(){return window.matchMedia && window.matchMedia('(max-width: 1023px)').matches;};

  // 1) Mobile 點「產品分類」開關
  var topLink = wrap.querySelector('a');
  if(topLink){
    topLink.addEventListener('click', function(e){
      if(!isMobile()) return;
      e.preventDefault();
      wrap.classList.toggle('is-open');
      // 直接控制第一層 dropdown（避免受原本 css 影響）
      var dd = wrap.querySelector('.products-cat-dropdown');
      if(dd){
        dd.style.display = wrap.classList.contains('is-open') ? 'block' : 'none';
      }
    });
  }

  // 2) Mobile：點首級分類（有子分類）就展開/收起（不影響跳轉：第二次點再跳）
  var firstLevel = wrap.querySelectorAll('.products-cat-dropdown > li');
  for(var i=0;i<firstLevel.length;i++){
    (function(li){
      var a = li.querySelector('a');
      var sub = li.querySelector('ul');
      if(!a || !sub) return;
      var armed = false;
      a.addEventListener('click', function(e){
        if(!isMobile()) return;
        if(!armed){
          e.preventDefault();
          li.classList.toggle('is-open');
          armed = true;
          setTimeout(function(){armed = false;}, 600);
        }
      });
    })(firstLevel[i]);
  }
})();
</script>

</body>
</html>