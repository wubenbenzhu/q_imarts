
<style>
  .footer_list{
    background:#fffaf8;
    padding:32px 0 0;
    border-top:1px solid rgba(141,107,90,0.08);
  }
  .footer_list .container{
    width:100%;
    max-width:none;
    margin:0;
    padding:0 16px 24px;
    box-sizing:border-box;
  }
  @media (min-width:768px){ .footer_list .container{padding:0 24px 0px;} }
  @media (min-width:1024px){ .footer_list .container{padding:0 32px 0px;} }
  .footer_list .footer-grid{
    display:flex;
    flex-wrap:wrap;
    justify-content:space-evenly;
    gap:clamp(20px, 1.5vw, 32px) clamp(24px, 2vw, 40px);
    padding:clamp(22px, 1.8vw, 32px) 0 clamp(20px, 1.5vw, 28px);
    border-top:1px solid rgba(141,107,90,0.1);
  }
  .footer_list .footer_sections{
    flex:1 1 140px;
    min-width:0;
    max-width:220px;
    text-align:left;
  }
  .footer_list .footer_sections .heading.is-7{
    font-family:'DM Sans',-apple-system,BlinkMacSystemFont,'Noto Sans TC',sans-serif;
    font-size:clamp(13px, 0.5vw + 11px, 18px);
    font-weight:600;
    letter-spacing:0.03em;
    color:#8d6b5a;
    margin:0 0 12px;
    text-transform:none;
  }
  .footer_list .links-list{
    display:flex;
    flex-direction:column;
    gap:6px;
    line-height:1.5;
    border:none;
    padding:0;
    margin:0;
    list-style:none;
  }
  .footer_list .links-list li{
    margin:0;
    color:inherit;
  }
  .footer_list .footer_navigation{
    font-family:'DM Sans',-apple-system,BlinkMacSystemFont,'Noto Sans TC',sans-serif;
    font-size:clamp(12px, 0.5vw + 11px, 16px);
    font-weight:500;
    color:#5c4a42;
    text-decoration:none;
    transition:color .2s ease;
  }
  .footer_list .footer_navigation:hover{
    color:#8d6b5a;
  }
  .footer_list .footerbottom-grid{
    display:flex;
    flex-wrap:wrap;
    align-items:center;
    justify-content:space-between;
    gap:clamp(12px, 1vw, 20px);
    padding:clamp(16px, 1.2vw, 24px) 0;
    border-top:1px solid rgba(141,107,90,0.1);
    margin-top:0;
  }
  .footer_list .change-language-label{
    font-family:'DM Sans',-apple-system,BlinkMacSystemFont,'Noto Sans TC',sans-serif;
    font-size:clamp(11px, 0.45vw + 10px, 15px);
    color:#7a6b63;
    margin:0;
  }
  .footer_list .share-bar{
    display:flex;
    align-items:center;
    gap:clamp(10px, 0.8vw, 16px);
    flex-wrap:wrap;
  }
  .footer_list .share-bar a,
  .footer_list .share-bar .iconfooter{
    color:#8d6b5a;
    transition:color .2s ease, transform .2s ease;
  }
  .footer_list .share-bar a:hover{
    color:#6d5345;
  }
  .footer_list .mt_20{margin-top:0;}
  @media (max-width:767px){
    .footer_list .footer-grid{justify-content:flex-start; gap:20px 16px; padding-top:20px;}
    .footer_list .footer_sections{flex:1 1 40%; max-width:none;}
    .footer_list .footerbottom-grid{flex-direction:column; text-align:center; padding:16px 0;}
  }
</style>
<section class="footer_list">
 <div class="container">
 <?php  echo $this->fetch("library/index_subscribe.lbi"); ?>
 <!-- <h2 class="footer-title " ><img src="/themes/new_chaoliu/img/logos1.png" class="monaka-logo-dark"></h2>-->
  <div class="footer-grid">
  <?php $_from = $this->_var['helps']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'help_cat');$this->_foreach['name'] = array('total' => count($_from), 'iteration' => 0);
if ($this->_foreach['name']['total'] > 0):
    foreach ($_from AS $this->_var['help_cat']):
        $this->_foreach['name']['iteration']++;
?>
         <div class="footer_sections">
          <p class="heading is-7" data-test="lblTitele_Footerbar"><?php echo $this->_var['help_cat']['cat_name']; ?></p>
          <ul class="links-list">
		   <?php $_from = $this->_var['help_cat']['article']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'item');if (count($_from)):
    foreach ($_from AS $this->_var['item']):
?>
                <li class="">
			        <a href="/<?php echo $this->_var['item']['url']; ?>" class="link footer_navigation"><?php echo $this->_var['item']['short_title']; ?></a>
		        </li>
			 <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
          </ul>
         </div>
  <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
         <div class="footer_sections">
          <p class="heading is-7" data-test="lblTitele_Footerbar"><?php echo $this->_var['lang']['hzll']; ?></p>
          <ul class="links-list">
                <li class="">
			        <a href="/cooperate_contact.php" class="link footer_navigation"><?php echo $this->_var['lang']['hzllfs']; ?></a>
		        </li>
          </ul>
         </div>
  </div>
  
  
  <div class="footerbottom-grid footerLast_container mt_20">
          <div class="footer__language col-24 col-m-12 " role="listitem">
             <div class="control is-horizontal" data-test="lblLanguage_Footerbar">
                <div class="control-label">
                  <p class="change-language-label" lang="en">Copyright ©2018 QUNMARY</p>
                </div>
             </div>
          </div>
          
         <div class="share-bar">
                <span class="iconfooter icon-wechat">
                    <span class="content"><img src="/themes/new_chaoliu/img/qr.png"></span>
                </span>
                <a href="https://www.facebook.com/icmarts/" target="_blank"><span class="iconfooter icon-facebook"></span></a>
                <a href="https://api.whatsapp.com/send?phone=85268885187" target="_blank">
                <span class="iconfooter icon-whatsapp">
                    <span class="content">香港68885187</span>
                </span></a>
                <a href="https://www.instagram.com/icmarts/" target="_blank"><i class="iconfont icon-instagram"></i></a>
        </div>
        
        
        
              
   </div>
        
        
        
 </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
  function saveSalesSlug(slug) {
    localStorage.setItem('current_sales_slug', slug);
    fetch('/save_sales_session.php?slug=' + encodeURIComponent(slug), {
      method: 'GET',
      credentials: 'include',
      cache: 'no-cache'
    });
  }

  function processSalesLink(link) {
    if (link.dataset.salesProcessed) return;
    link.dataset.salesProcessed = 'true';

    const originalHref = link.href;
    const slugMatch = originalHref.match(/\/sales\/([^?\/]+)/);
    if (!slugMatch) return;
    const slug = slugMatch[1];

    link.setAttribute('href', '/sales');
    link.addEventListener('click', function(e) {
      e.preventDefault();
      saveSalesSlug(slug);
      window.location.href = originalHref;
      setTimeout(() => {
        if (window.location.pathname.indexOf('/sales/') === 0) {
          window.history.replaceState({slug: slug}, document.title, '/sales');
        }
      }, 50);
    }, {once: true});
  }

  // 监听所有动态添加的元素
  const observer = new MutationObserver(function(mutations) {
    mutations.forEach(function(mutation) {
      mutation.addedNodes.forEach(function(node) {
        if (node.tagName === 'A' && node.href && node.href.indexOf('/sales/') > -1) {
          processSalesLink(node);
        } else if (node.querySelectorAll) {
          const dynamicSalesLinks = node.querySelectorAll('a[href^="/sales/"]');
          dynamicSalesLinks.forEach(link => processSalesLink(link));
        }
      });
    });
  });

  observer.observe(document.body, {
    childList: true,
    subtree: true
  });

  // 页面加载时处理已有链接
  const allSalesLinks = document.querySelectorAll('a[href^="/sales/"]');
  allSalesLinks.forEach(link => processSalesLink(link));

  // 刷新/回退处理
  const currentPath = window.location.pathname;
  if (currentPath.indexOf('/sales/') === 0) {
    const slugMatch = currentPath.match(/\/sales\/([^?\/]+)/);
    if (slugMatch) {
      saveSalesSlug(slugMatch[1]);
      window.history.replaceState({slug: slugMatch[1]}, document.title, '/sales');
    }
  } else if (currentPath === '/sales') {
    const slug = localStorage.getItem('current_sales_slug') || '1685000';
    saveSalesSlug(slug);
  }

  window.addEventListener('popstate', function(e) {
    if (window.location.pathname === '/sales' && e.state && e.state.slug) {
      saveSalesSlug(e.state.slug);
    }
  });
});
</script>