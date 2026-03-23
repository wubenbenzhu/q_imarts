<script type="text/javascript" src="/js/transport.js"></script>
<script type="text/javascript">

 function addtocartfacebook(result)
  {
	
	if(result.shop_price>0&&result.FBgoods_id>0 && result.is_tracked !== true)
	{
		
		 eventIDtow = `EVENT_${userId}_cart_${Date.now()}_${Math.random().toString(36).substr(2, 9)}`;
 		 setCookie('fb_event_idtow', eventIDtow, 7);
console.log(eventIDtow);
			
			console.log(result.FBgoods_id);
			console.log(result.name);
			console.log(result.currency);
			console.log(result.shop_price);
			var shop_pricevalue = parseFloat(result.shop_price) || 0;
			console.log(JSON.stringify({content_ids:[result.FBgoods_id],content_name:result.name,content_type:'product',num_items:1,currency:result.currency,value:shop_pricevalue}));
			console.log(JSON.stringify({eventID:eventIDtow,external_id:result.user_sess,fbp:result.fbp}));
		fbq('track', 'AddToCart',{content_ids:[result.FBgoods_id],content_name:result.name,content_type:'product',num_items:1,currency:result.currency,value:shop_pricevalue}, {eventID:eventIDtow,external_id:result.user_sess,fbp:result.fbp});
		result.is_tracked = true; // 下次就唔會再 track
	}
        append_goods_to_cart_htmls(result.FBgoods_id);
  }
  
  //追加刷新购物车
function append_goods_to_cart_htmls(goods_id){
 
  Ajax.call('/flow.php?step=get_cart_info1&goods_id='+goods_id, '' , appendGoodsToCartHtmlResponses, 'POST', 'JSON');
}
function setCookie1(name, value, days) {
  const expires = new Date();
  expires.setTime(expires.getTime() + days * 24 * 60 * 60 * 1000);
  document.cookie = `${name}=${value};expires=${expires.toUTCString()};path=/;SameSite=Lax`;
}
function appendGoodsToCartHtmlResponses(result)
{
  if (result.error > 0)
  {
  }
  else
  {
  }
}
</script>