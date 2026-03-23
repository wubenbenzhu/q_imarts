/* =====================================================
 * themes/yourtheme/js/search.js — Collapse Edition (with bootstrap)
 * ===================================================== */
(function(){
  /* ------------------------------
   * Utilities
   * ------------------------------ */
  function qs(sel, root){ return (root||document).querySelector(sel); }
  function qsa(sel, root){ return Array.prototype.slice.call((root||document).querySelectorAll(sel)); }
  function isMobile(){ return window.matchMedia('(max-width: 768px)').matches; }
  function firstFocusable(root){ return qs('input,select,textarea,button,a[href],[tabindex]:not([tabindex="-1"])', root||document); }
  function getParam(name){ return new URLSearchParams(location.search).get(name) || ''; }

  /* ------------------------------
   * 🔧 自我修復：確保需要的 DOM 一定存在
   * ------------------------------ */
  function ensureScaffold(){
    var afterHeader = qs('.search-header');
    var box = qs('#filtersCollapse');
    if(!box && afterHeader){
      box = document.createElement('div');
      box.id = 'filtersCollapse';
      box.className = 'filters-collapse';
      box.setAttribute('hidden','');
      box.innerHTML =
        '<div class="filters-collapse-inner">' +
          '<div id="collapseHost"></div>' +
          '<div class="filters-actions">' +
            '<button type="button" class="btn ghost" onclick="document.getElementById(\'filtersForm\').reset()">清除</button>' +
            '<button type="button" class="btn primary" onclick="submitSearchFilters()">套用篩選</button>' +
          '</div>' +
        '</div>';
      afterHeader.insertAdjacentElement('afterend', box);
      // console.info('[search.js] Created #filtersCollapse');
    }

    var aside = qs('.search-sidebar');
    var host = qs('#filtersHost');
    if(!host && aside){
      host = document.createElement('div');
      host.id = 'filtersHost';
      aside.insertAdjacentElement('afterbegin', host);
      // console.info('[search.js] Created #filtersHost');
    }
    return {box: qs('#filtersCollapse'), host: qs('#filtersHost')};
  }

  /* ------------------------------
   * Tabs (All / Goods / Articles)
   * ------------------------------ */
  window.switchTab = function(name){
    qsa('.tab-btn').forEach(function(btn){
      var on = btn.getAttribute('data-tab') === name;
      btn.classList.toggle('active', on);
      btn.setAttribute('aria-selected', on ? 'true' : 'false');
    });
    qsa('.tab-panel').forEach(function(p){
      var on = p.id === ('tab-' + name);
      p.classList.toggle('hidden', !on);
      if(on){ p.removeAttribute('hidden'); } else { p.setAttribute('hidden','hidden'); }
    });
    var fld = qs('#activeTabField'); if(fld) fld.value = name;
    var typeSel = qs('#searchType'); if(typeSel && typeSel.value !== name){ typeSel.value = name; }
  };

  document.addEventListener('click', function(e){
    var btn = e.target.closest('.tab-btn');
    if(!btn) return;
    var name = btn.getAttribute('data-tab');
    if(name) window.switchTab(name);
  });

  /* ------------------------------
   * Collapse: move a single form between hosts
   * ------------------------------ */
  window.moveFiltersForm = function(toCollapse){
    ensureScaffold(); // 🆕 確保 host 存在
    var form = qs('#filtersForm');
    if(!form) return;
    var host = toCollapse ? qs('#collapseHost') : qs('#filtersHost');
    if(host && form.parentNode !== host){ host.appendChild(form); }
  };

  window.toggleFiltersCollapse = function(force){
    var scaffold = ensureScaffold(); // 🆕 確保 #filtersCollapse 存在
    var box = scaffold.box;
    var btn = qs('.filter-toggle-mobile .btn');
    if(!box) return;

    // 兼容语言变量，避免未定义
    var langSqxx = window.ECShopLang?.sqxx || '收起选项';
    var langXssx = window.ECShopLang?.xssx || '筛选选项';

    var currentlyHidden = box.hasAttribute('hidden');
    var willOpen = (typeof force === 'boolean') ? force : currentlyHidden;
    var keepY = window.pageYOffset || document.documentElement.scrollTop || 0;

    if(isMobile() && willOpen){
      window.moveFiltersForm(true);
      var inner = qs('.filters-collapse-inner', box);
      var h = inner ? inner.scrollHeight : 0;
      box.removeAttribute('hidden');
      box.style.height = '0px';
      requestAnimationFrame(function(){
        box.classList.add('is-animating');
        box.style.height = (h || 320) + 'px';
        box.addEventListener('transitionend', function onEnd(){
          box.removeEventListener('transitionend', onEnd);
          box.classList.remove('is-animating');
          // ✅ 修复：不再设为 auto，保持 px 高度，避免下次判断失效
          box.style.height = (h || 320) + 'px';
          window.scrollTo({top: keepY});
          var el = firstFocusable(box); if(el) el.focus();
        }, {once:true});
      });
      if(btn){ 
        btn.setAttribute('aria-expanded','true'); 
        btn.textContent = langSqxx + ' ▲';
      }
    } else {
      // ✅ 修复：直接用 inner 的高度，不再判断是否为 auto
      var inner2 = qs('.filters-collapse-inner', box);
      box.style.height = (inner2 ? inner2.scrollHeight : 0) + 'px';
      
      requestAnimationFrame(function(){
        box.classList.add('is-animating');
        box.style.height = '0px';
        box.addEventListener('transitionend', function onEnd(){
          box.removeEventListener('transitionend', onEnd);
          box.classList.remove('is-animating');
          box.setAttribute('hidden','');
          box.style.height = '';
          window.moveFiltersForm(false);
          window.scrollTo({top: keepY});
        }, {once:true});
      });
      if(btn){ 
        btn.setAttribute('aria-expanded','false'); 
        btn.textContent = langXssx + ' ▾';
      }
    }
  };

  // Legacy shim
  window.toggleSearchFilters = function(open){ window.toggleFiltersCollapse(!!open); };

  // ESC 關閉
  document.addEventListener('keydown', function(e){
    if(e.key === 'Escape'){
      var box = qs('#filtersCollapse');
      if(box && !box.hasAttribute('hidden')) window.toggleFiltersCollapse(false);
    }
  });

  // 離開手機寬度：強制收起 + 把表單搬回左欄
  window.addEventListener('resize', function(){
    var box = qs('#filtersCollapse');
    var btn = qs('.filter-toggle-mobile .btn');
    var langXssx = window.ECShopLang?.xssx || '筛选选项';
    
    if(!isMobile() && box){
      box.setAttribute('hidden','');
      box.style.height = '';
      window.moveFiltersForm(false);
      if(btn){ 
        btn.setAttribute('aria-expanded','false'); 
        btn.textContent = langXssx + ' ▾';
      }
    }
  });

  /* ------------------------------
   * Submit filters
   * ------------------------------ */
  window.submitSearchFilters = function(){
    var f = qs('#filtersForm'); if(f) f.submit();
  };

  /* ------------------------------
   * Load more
   * ------------------------------ */
 window.loadMore = async function(btn) {
    try {
        var langZrz = window.ECShopLang?.zrz || '正在加载';
        var langYdd = window.ECShopLang?.ydd || '已无更多数据';

        var type = btn.dataset.type;
        var page = parseInt(btn.dataset.page, 10);
        var nextPage = page + 1;

        btn.disabled = true;
        var originalText = btn.textContent;
        btn.textContent = langZrz + '…';
        
        btn.classList.add('pending');

        var kwInput = qs('.search-bar input[name="keywords"]');
        var keywords = (kwInput && kwInput.value) ? kwInput.value : getParam('keywords');
        
        var timestamp = new Date().getTime();
        var url = 'search.php?type=' + encodeURIComponent(type) +
            '&act=page_list&page=' + encodeURIComponent(nextPage) +
            '&keywords=' + encodeURIComponent(keywords || '') +
            '&t=' + timestamp;

        var res = await fetch(url);

        if (!res.ok) {
            if (res.status === 404) {
                showNoMoreData(btn);
            } else {
                throw new Error(`HTTP ${res.status} ${res.statusText}`);
            }
            return;
        }

        var html = await res.text();

        if (!html || html.trim() === '' || html.includes('panel-empty')) {
            showNoMoreData(btn);
            return;
        }

        var panel = qs('#tab-' + (type === 'all' ? 'all' : type));
        var grid = qs('.masonry', panel) || qs('.result-grid', panel);
        
        var tmp = document.createElement('div');
        tmp.innerHTML = html;
        
        var items = tmp.querySelectorAll('.masonry-item');
        
        if (items.length === 0) {
            showNoMoreData(btn);
            return;
        }

        items.forEach(function(item) {
            var clone = item.cloneNode(true);
            grid.appendChild(clone);
        });

        btn.dataset.page = nextPage + 1; 
        
        btn.disabled = false;
        btn.textContent = originalText;
        btn.classList.remove('pending');

    } catch (e) {
        console.error('Load more error:', e);
        btn.textContent = '載入失敗，重試';
        btn.disabled = false;
        btn.classList.remove('pending');
    }
};

function showNoMoreData(btn) {
    var langYdd = window.ECShopLang?.ydd || '已无更多数据';
    
    btn.disabled = true;
    btn.textContent = langYdd;
};
})();