/* $Id : common.js 4865 2007-01-31 14:04:10Z paulgao $ */

/* *
 * 添加商品到购物车 
 */
function addToCart(goodsId, parentId, sty)
{
    
  var goods        = new Object();
  var spec_arr     = new Array();
  var fittings_arr = new Array();
  var number       = 1;
  var formBuy      = document.forms['ECS_FORMBUY'];
  var quick      = 0;

  // 检查是否有商品规格 
  if (formBuy)
  {
    spec_arr = getSelectedAttributes(formBuy);

    if (formBuy.elements['number'])
    {
      number = formBuy.elements['number'].value;
    }

  quick = 1;
  }

  goods.sty    = (typeof(sty) == "undefined") ? 0 : parseInt(sty);;
  goods.quick    = quick;
  goods.spec     = spec_arr;
  goods.goods_id = goodsId;
  goods.number   = number;
  goods.parent   = (typeof(parentId) == "undefined") ? 0 : parseInt(parentId);

  Ajax.call('flow.php?step=add_to_cart', 'goods=' + objToJSONString(goods), addToCartResponse, 'POST', 'JSON');

}

/**
 * 获得选定的商品属性
 */
function getSelectedAttributes(formBuy)
{

  var spec_arr = new Array();
  var j = 0;

  for (i = 0; i < formBuy.elements.length; i ++ )
  {
    var prefix = formBuy.elements[i].name.substr(0, 5);

    if (prefix == 'spec_' && (
      ((formBuy.elements[i].type == 'radio' || formBuy.elements[i].type == 'checkbox') && formBuy.elements[i].checked) ||
      formBuy.elements[i].tagName == 'SELECT'))
    {
      spec_arr[j] = formBuy.elements[i].value;
      j++ ;
    }
  }

  return spec_arr;
}

/* *
 * 处理添加商品到购物车的反馈信息
 */
function addToCartResponse(result)
{
  
  if (result.error > 0)
  {
    // 如果需要缺货登记，跳转
    if (result.error == 2)
    {
      if (confirm(result.message))
      {
        location.href = 'user.php?act=add_booking&id=' + result.goods_id + '&spec=' + result.product_spec;
      }
    }
    // 没选规格，弹出属性选择框
    else if (result.error == 6)
    {
      openSpeDiv(result.message, result.goods_id, result.parent);
    }
    else
    {
    
      alert(result.message);
    }
  }
  else
  {
	  if(result.zb_goods ==1)
  {
  
  location.href = 'flow.php?step=consignee&direct_shopping=1';
  }else
  {
    var cartInfo = document.getElementById('ECS_CARTINFO');
  var cartInfo1 = document.getElementById('cart_shipping');
    var cart_url = 'flow.php?step=cart';
    if (cartInfo)
    {
      cartInfo.innerHTML = result.content+result.content1;
    }
  if (cartInfo1)
    {
      cartInfo1.innerHTML = result.content2;
    }
  if (result.sty == 1)
    {
      location.reload();
    }
  else{
    if (result.one_step_buy == '1')
    {
      location.href = cart_url;
    }
    else
    {
		append_goods_to_cart_html();
      layer.confirm('已成功加入購物車', {
        btn: ['結算','繼續購物'], 
        title: ['提示内容']
      }, function(){
        console.log('结算');
        location.href = cart_url;
      }, function(){
        console.log('繼續購物');
		$('.addcart-modal').toggleClass('show');
      }); 
      
    }
  }
  }
  }
}

/* *
 * 添加商品到收藏夹
 */
function collect(goodsId)
{
  Ajax.call('user.php?act=collect', 'id=' + goodsId, collectResponse, 'GET', 'JSON');
}

/* *
 * 处理收藏商品的反馈信息
 */
function collectResponse(result)
{
  alert(result.message);
}

/* *
 *  返回属性列表
 */
function getAttr(cat_id)
{
  var tbodies = document.getElementsByTagName('tbody');
  for (i = 0; i < tbodies.length; i ++ )
  {
    if (tbodies[i].id.substr(0, 10) == 'goods_type')tbodies[i].style.display = 'none';
  }

  var type_body = 'goods_type_' + cat_id;
  try
  {
    document.getElementById(type_body).style.display = '';
  }
  catch (e)
  {
  }
}

//追加刷新购物车
function append_goods_to_cart_html(){
  Ajax.call('flow.php?step=get_cart_info', '' , appendGoodsToCartHtmlResponse, 'POST', 'JSON');
}

function appendGoodsToCartHtmlResponse(result)
{
  if (result.error > 0)
  {
  }
  else
  {
	  if(result.number)
	  {
		  document.getElementById('cartGoodNum').innerHTML = result.number;  
	  }
	  if(result.content)
	 {
		  document.getElementById('appendCart').innerHTML = result.content;
	 }
    
     if(result.amount)
     {
    	 document.getElementById('cartGoodTotal').innerHTML = '總價：'+ result.amount; 
     }
    
  }
}