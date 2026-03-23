
<section class="footer-social-subscribe font-sans">

<style>



/* iPad：兩行排版（第一行：YouTube + Newsletter，第二行：Facebook 滿寬） */
@media (min-width:768px) and (max-width:1023px){
  .fss-grid{
    grid-template-columns: 1fr 1fr; /* 兩欄 */
    gap: 14px;
  }
  /* 第三欄（Facebook）橫跨兩欄，獨佔第二行 */
  .fss-col:nth-child(3){
    grid-column: 1 / -1;
  }

  /* （建議）讓 FB plugin 在平板時確保滿寬 */
  .social-cta--fbplugin{width:100%; padding:6px;}
  .social-cta--fbplugin .fb-page{width:100% !important; display:block;}
  .social-cta--fbplugin .fb-page > span,
  .social-cta--fbplugin .fb-page iframe{width:100% !important;}
}







:root{
  --qm-text:#4a3e36; --qm-sub:#8a6b5c; --qm-accent:#a86f52;
  --qm-border:#d8c6b9; --qm-soft:#fffaf4; --yt-red:#ff0000; --fb-blue:#1877f2;
}
.footer-social-subscribe{max-width:1280px;margin:24px auto;padding:0 12px;color:var(--qm-text);}
.fss-grid{display:grid;gap:16px;grid-template-columns:1fr 1fr 1fr;}
.fss-col{min-width:0;}
@media (max-width:767px){.fss-grid{grid-template-columns:1fr;}}

/* 通用 CTA */
.social-cta{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:6px;
  padding:6px;border:1px dashed var(--qm-border);border-radius:12px;background:var(--qm-soft);
  box-shadow:0 2px 8px rgba(0,0,0,.04);}
.social-cta__info{display:flex;align-items:center;gap:10px;min-width:180px;}
.social-cta__avatar{width:60px;height:60px;border-radius:50%;object-fit:cover;box-shadow:0 2px 24px rgba(0,0,0,.08);}
.social-cta__texts{display:flex;flex-direction:column;gap:2px;}
.social-cta__name{display:flex;align-items:center;gap:6px;font-weight:700;color:var(--qm-text);}
.social-cta__badge{font-size:12px;padding:2px 8px;border-radius:999px;color:#fff;font-weight:700;line-height:1.4;}
.social-cta__badge--yt{background:var(--yt-red);} .social-cta__badge--fb{background:var(--fb-blue);}
.social-cta__meta{font-size:12px;color:var(--qm-sub);}
.social-cta__actions{display:flex;gap:8px;}
.btn{display:inline-block;padding:8px 12px;border-radius:10px;font-weight:600;text-decoration:none;line-height:1.2;
  transition:transform .2s ease, background-color .2s ease, color .2s ease;cursor:pointer;}
.btn:focus{outline:2px solid rgba(168,111,82,.35);outline-offset:2px;}
.btn:hover{transform:translateY(-1px);}
.btn-primary{background:var(--qm-accent);color:#fff;box-shadow:0 2px 6px rgba(0,0,0,.06);}
.btn-primary:hover{background:#8c5e3f;}
.btn-outline{background:#fff;color:var(--qm-accent);border:1px solid var(--qm-accent);}
.btn-outline:hover{background:#f8efe9;}

/* Newsletter（矮版 + 短輸入框 + 浮層提示） */
.newsletter{margin:0;color:var(--qm-text);position:relative;}
.newsletter-inner{text-align:center;padding:0;}
.newsletter-title{font-weight:800;font-size:18px;margin:0 0 4px;}
.newsletter-desc{font-size:13px;color:var(--qm-sub);margin:0 0 8px;}
.newsletter-form{display:flex;justify-content:center;align-items:center;gap:8px;flex-wrap:wrap;margin:0 0 6px;}
.nl-input{flex:1 1 220px;min-width:180px;max-width:280px;padding:8px 12px;border:1px solid var(--qm-border);
  border-radius:10px;font-size:14px;outline:none;background:#fff;}
.nl-input:focus{box-shadow:0 0 0 3px rgba(168,111,82,.15);border-color:#c89b7f;}
.nl-btn{white-space:nowrap;padding:8px 12px;width:auto;}
.nl-hint{margin-top:6px;font-size:12px;color:var(--qm-sub);}
.nl-toast{position:absolute;left:50%;transform:translateX(-50%);bottom:-40px;min-width:200px;text-align:center;
  font-size:13px;padding:6px 10px;border-radius:10px;opacity:0;pointer-events:none;transition:opacity .3s, transform .3s; z-index:5;}
.nl-toast.is-show{opacity:1;transform:translate(-50%,-4px);}
.nl-toast.is-ok{background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0;}
.nl-toast.is-err{background:#fef2f2;color:#991b1b;border:1px solid #fecaca;}

/* FB 容器 */
.social-cta--fbplugin{background:transparent;   /* ✅ 改透明 */border:1px dashed var(--qm-border);border-radius:12px;padding:8px;
  display:flex;justify-content:center;align-items:center;min-height:120px;box-shadow:0 2px 8px rgba(0,0,0,.04);}







</style>


<div class="fss-grid">
  
  <div class="fss-col">
    <div class="social-cta">
      <div class="social-cta__info">
        <img loading="lazy" class="social-cta__avatar" src="/images/yt_channel_avatar.jpg" alt="潮流生活百貨 ICMarts Official YouTube">
        <div class="social-cta__texts">
          <div class="social-cta__name">
            潮流生活百貨 icmarts
            <span class="social-cta__badge social-cta__badge--yt">YouTube</span>
          </div>
          <div class="social-cta__meta"><?php echo $this->_var['lang']['kldy']; ?></div>
        </div>
      </div>
      <div class="social-cta__actions">
        <a class="btn btn-outline" href="https://www.youtube.com/@loveskincare" target="_blank" rel="noopener"><?php echo $this->_var['lang']['qwpd']; ?></a>
        <a class="btn btn-primary" href="https://www.youtube.com/@loveskincare?sub_confirmation=1" target="_blank" rel="noopener"><?php echo $this->_var['lang']['email_list_ok']; ?></a>
      </div>
    </div>
  </div>

  
  <div class="fss-col">
    <section class="newsletter">
      <div class="newsletter-inner">
        <h3 class="newsletter-title"><?php if ($this->_var['newsletter_title']): ?><?php echo htmlspecialchars($this->_var['newsletter_title']); ?><?php else: ?><?php echo $this->_var['lang']['dydzb']; ?><?php endif; ?></h3>
        <p class="newsletter-desc"><?php if ($this->_var['newsletter_desc']): ?><?php echo htmlspecialchars($this->_var['newsletter_desc']); ?><?php else: ?><?php echo $this->_var['lang']['dysjhqzxxx']; ?> ✨<?php endif; ?></p>

        <form class="newsletter-form" action="<?php if ($this->_var['newsletter_action']): ?><?php echo htmlspecialchars($this->_var['newsletter_action']); ?><?php else: ?>subscribe.php<?php endif; ?>" method="post" onsubmit="return nlSubmit(this);">
          <input type="email" name="email" placeholder="<?php if ($this->_var['newsletter_placeholder']): ?><?php echo htmlspecialchars($this->_var['newsletter_placeholder']); ?><?php else: ?><?php echo $this->_var['lang']['srndyjdz']; ?><?php endif; ?>" required class="nl-input" />
          <button type="submit" class="btn btn-primary nl-btn"><?php if ($this->_var['newsletter_btn']): ?><?php echo htmlspecialchars($this->_var['newsletter_btn']); ?><?php else: ?><?php echo $this->_var['lang']['ljdy']; ?><?php endif; ?></button>
        </form>

        <p class="nl-hint"><?php if ($this->_var['newsletter_hint']): ?><?php echo htmlspecialchars($this->_var['newsletter_hint']); ?><?php else: ?><?php echo $this->_var['lang']['dyjbs']; ?>。<?php endif; ?></p>
        <div class="nl-toast is-ok" id="nlOkToast">✅ <?php echo $this->_var['lang']['ljcg']; ?>！</div>
        <div class="nl-toast is-err" id="nlErrToast">❌ <?php echo $this->_var['lang']['dygscw']; ?>。</div>
      </div>
    </section>
  </div>

  
  <div class="fss-col">
    <?php if ($this->_var['fb_page_url']): ?>
    <div class="social-cta social-cta--fbplugin">
      <div class="fb-page"
        data-href="<?php echo htmlspecialchars($this->_var['fb_page_url']); ?>"
        data-tabs=""
        data-width=""
        data-height="140"
        data-small-header="false"
        data-adapt-container-width="true"
        data-hide-cover="false"
        data-show-facepile="true">
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>  


<script>
function nlSubmit(form){
  var email = form.email.value.replace(/^s+|s+$/g, '');
  var ok = document.getElementById('nlOkToast');
  var err = document.getElementById('nlErrToast');

  if(ok) ok.className = ok.className.replace(' is-show','');
  if(err) err.className = err.className.replace(' is-show','');

  var valid = /^[^s@]+@[^s@]+.[^s@]+$/.test(email);
  if(!valid){
    if(err){
      err.className += ' is-show';
      setTimeout(function(){err.className = err.className.replace(' is-show','');},3000);
    }
    return false;
  }

  var submitBtn = form.querySelector('.nl-btn');
  var originalText = submitBtn.innerHTML;
  submitBtn.innerHTML = '<?php echo $this->_var['lang']['tjz']; ?>...';
  submitBtn.disabled = true;

  // encode + cache bust
  var url = '<?php echo $this->_var['ecs_site_root']; ?>/user.php?act=email_list&job=add&email=' + encodeURIComponent(email) + '&_=' + Date.now();

  if (typeof Ajax === 'undefined' || typeof Ajax.call !== 'function') {
    // 後備：無 ECShop Ajax 時以表單方式提交
    form.action = url; 
    submitBtn.innerHTML = originalText;
    submitBtn.disabled = false;
    return true;
  }

  Ajax.call(url, '', function(response){
    submitBtn.innerHTML = originalText;
    submitBtn.disabled = false;

    var text = (response || '').toString().trim();
    if (text === 'success' || text.indexOf('成功') >= 0){
      if(ok){
        ok.textContent = '訂閱成功！';
        ok.className += ' is-show';
        setTimeout(function(){ok.className = ok.className.replace(' is-show','');},2000);
      }
      form.email.value = '';
    } else {
      if(err){
        err.textContent = text || '訂閱失敗，請重試';
        err.className += ' is-show';
        setTimeout(function(){err.className = err.className.replace(' is-show','');},3000);
      }
    }
  }, 'GET', 'TEXT');

  return false;
}

// Facebook SDK（全站只載一次）
(function(){
  if (!document.getElementById('facebook-jssdk')){
    var js=document.createElement('script'); js.id='facebook-jssdk';
    js.src='https://connect.facebook.net/zh_TW/sdk.js#xfbml=1&version=v16.0';
    js.async=true; js.defer=true;
    var fjs=document.getElementsByTagName('script')[0]; fjs.parentNode.insertBefore(js,fjs);
    var root=document.getElementById('fb-root'); if(!root){root=document.createElement('div'); root.id='fb-root'; document.body.appendChild(root);}
  }
})();
</script>

</section>
