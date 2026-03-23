// js/category-page.js

function tzym(filterAttrId) {
  const selectId = 'bust-filter' + filterAttrId;
  const selectElement = document.getElementById(selectId);
  if (selectElement) {
    const selectedUrl = 'https://www.qunmara.com/' + selectElement.value;
    window.location.href = selectedUrl;
  }
}

let page_append = 1;

function loadMoreProducts() {
  if (page_append !== 1) return;

  const params = {
    act: 'page_list',
    id: $('#cat_id_now').val(),
    page: $('#page').val(),
    size: $('#size').val(),
    brand: $('#brand').val(),
    price_min: $('#price_min').val(),
    price_max: $('#price_max').val(),
    sort: $('#sort').val(),
    order: $('#order').val(),
    online_sale_z: $('#online_sale_z').val(),
    zb_goods: $('#zb_goods').val(),
    filter_attr: $('#filter_attr').val()
  };

  Ajax.call('/category.php', $.param(params), renderMoreProducts, 'GET', 'JSON');
}

function renderMoreProducts(res) {
  if (res.err_msg === 0) {
    $('.product-grid').append(res.result);
    $('#page').val(parseInt($('#page').val()) + 1);
    page_append = 1;
  } else {
    page_append = 0;
    $('#jzzz').hide();
    alert('{$mygddsp}！');
  }
}
