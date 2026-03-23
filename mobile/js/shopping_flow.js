/* $Id : shopping_flow.js 4865 2007-01-31 14:04:10Z paulgao $ */

var selectedShipping = null;
var selectedPayment  = null;
var selectedPack     = null;
var selectedCard     = null;
var selectedSurplus  = '';
var selectedBonus    = 0;
var selectedIntegral = 0;
var selectedOOS      = null;
var alertedSurplus   = false;

var groupBuyShipping = null;
var groupBuyPayment  = null;

/* *
 * 改变配送方式
 */
function selectShipping(obj)
{
  if (selectedShipping == obj)
  {
    return;
  }
  else
  {
    selectedShipping = obj;
  }

 /* var supportCod = obj.attributes['supportCod'].value + 0;
  var theForm = obj.form;

  for (i = 0; i < theForm.elements.length; i ++ )
  {
    if (theForm.elements[i].name == 'payment' && theForm.elements[i].attributes['isCod'].value == '1')
    {
      if (supportCod == 0)
      {
        theForm.elements[i].checked = false;
        theForm.elements[i].disabled = true;
      }
      else
      {
        theForm.elements[i].disabled = false;
      }
    }
  }*/

  /*if (obj.attributes['insure'].value + 0 == 0)
  {
    document.getElementById('ECS_NEEDINSURE').checked = false;
    document.getElementById('ECS_NEEDINSURE').disabled = true;
  }
  else
  {
    document.getElementById('ECS_NEEDINSURE').checked = false;
    document.getElementById('ECS_NEEDINSURE').disabled = false;
  }*/

  var now = new Date();
  Ajax.call('flow.php?step=select_shipping', 'shipping=' + obj, orderShippingSelectedResponse, 'GET', 'JSON');
}

/**
 *
 */
function orderShippingSelectedResponse(result)
{
  if (result.need_insure)
  {
    try
    {
      document.getElementById('ECS_NEEDINSURE').checked = true;
    }
    catch (ex)
    {
      alert(ex.message);
    }
  }

  try
  {
    if (document.getElementById('ECS_CODFEE') != undefined)
    {
      document.getElementById('ECS_CODFEE').innerHTML = result.cod_fee;
    }
  }
  catch (ex)
  {
    alert(ex.message);
  }

  orderSelectedResponse(result);
}

/* *
 * 改变支付方式
 */
function selectPayment(obj)
{
  if (selectedPayment == obj)
  {
    return;
  }
  else
  {
    selectedPayment = obj;
  }

  Ajax.call('flow.php?step=select_payment', 'payment=' + obj, orderSelectedResponse, 'GET', 'JSON');
}


/* *
 * 选定了配送保价
 */
function selectInsure(needInsure)
{
  needInsure = needInsure ? 1 : 0;

  Ajax.call('flow.php?step=select_insure', 'insure=' + needInsure, orderSelectedResponse, 'GET', 'JSON');
}

/* *
 * 回调函数
 */
function orderSelectedResponse(result)
{
  if (result.error)
  {
    alert(result.error);
    location.href = './';
  }

  try
  {
    var layer = document.getElementById("ECS_ORDERTOTAL");

    layer.innerHTML = (typeof result == "object") ? result.content : result;

    if (result.payment != undefined)
    {
      var surplusObj = document.forms['theForm'].elements['surplus'];
      if (surplusObj != undefined)
      {
        surplusObj.disabled = result.pay_code == 'balance';
      }
    }
  }
  catch (ex) { }
}

/* *
 * 检查收货地址信息表单中填写的内容
 */
function checkConsignee(frm)
{
  var msg = new Array();
  var err = false;

  if (frm.elements['country'] && frm.elements['country'].value == 0)
  {
    msg.push(country_not_null);
    err = true;
  }

  if (frm.elements['province'] && frm.elements['province'].value == 0 && frm.elements['province'].length > 1)
  {
    err = true;
    msg.push(province_not_null);
  }

  if (frm.elements['city'] && frm.elements['city'].value == 0 && frm.elements['city'].length > 1)
  {
    err = true;
    msg.push(city_not_null);
  }

  if (frm.elements['district'] && frm.elements['district'].length > 1)
  {
    if (frm.elements['district'].value == 0)
    {
      err = true;
      msg.push(district_not_null);
    }
  }

  if (Utils.isEmpty(frm.elements['consignee'].value))
  {
    err = true;
    msg.push(consignee_not_null);
  }

  /*if ( ! Utils.isEmail(frm.elements['email'].value))
  {
    err = true;
    msg.push(invalid_email);
  }*/

  if (frm.elements['address'] && Utils.isEmpty(frm.elements['address'].value))
  {
    err = true;
    msg.push(address_not_null);
  }

  if (frm.elements['zipcode'] && frm.elements['zipcode'].value.length > 0 && (!Utils.isNumber(frm.elements['zipcode'].value)))
  {
    err = true;
    msg.push(zip_not_num);
  }

  if (Utils.isEmpty(frm.elements['tel'].value))
  {
    err = true;
    msg.push(tele_not_null);
  }
  else
  {
    if (!Utils.isTel(frm.elements['tel'].value))
    {
      err = true;
      msg.push(tele_invaild);
    }
  }
  var shdz = document.getElementById("shdz");
	var indexs = shdz.selectedIndex;  //选中项的索引
var z = shdz.options[indexs].value;
if(z==1)//判斷有沒選擇
{
	  var radios = document.getElementsByName("sf");
	  var p = 0;
	  for ( var i = 0; i < radios.length; i++) {

		  if (radios[i].checked==true) {
			  p= 1;
		   }
	  }
	  if(p==0)
	  {
		  err = true;
		    msg.push('請選擇順豐站'); 
	  }
}else if(z==2)//判斷地址有沒填寫
{
	  if (frm.elements['address'] && Utils.isEmpty(frm.elements['address'].value))
	  {
	    err = true;
	    msg.push(address_not_null);
	  }
}else if(z==3)//判斷有沒選擇
{
	 var radios1 = document.getElementsByName("fsf");
	  var p1 = 0;
	  for ( var i = 0; i < radios1.length; i++) {

		  if (radios1[i].checked==true) {
			  p1= 1;
		   }
	  }
	  if(p1==0)
	  {
		  err = true;
		    msg.push('請選擇順豐自取點'); 
	  }
}else if(z==5)//判斷有沒選擇
{
	 if (Utils.isEmpty(frm.elements['letao_address_one'].value))
	  {
	    err = true;
	    msg.push('請填寫你的站點！');
	  }
}else if(z==6)//判斷有沒選擇
{
	 if (Utils.isEmpty(frm.elements['ebuy_address_one'].value))
	  {
	    err = true;
	    msg.push('請填寫你的站點！');
	  }
}
  if (frm.elements['mobile'] && frm.elements['mobile'].value.length > 0 && (!Utils.isTel(frm.elements['mobile'].value)))
  {
    err = true;
    msg.push(mobile_invaild);
  }

  if (err)
  {
    message = msg.join("\n");
    alert(message);
  }
  return ! err;
}

/* *
 * 改变现金卷
 */
function changeBonus(val)
{
/*  if (selectedBonus == val)
  {
    return;
  }
  else
  {
    selectedBonus = val;
  }*/

  Ajax.call('flow.php?step=change_bonus', 'bonus=' + val, changeBonusResponse, 'GET', 'JSON');
}

/* *
 * 改变现金卷的回调函数
 */
function changeBonusResponse(obj)
{
  if (obj.error)
  {
    alert(obj.error);

    try
    {
      //document.getElementById('ECS_BONUS').value = '0';
    }
    catch (ex) { }
  }
  else
  {
    orderSelectedResponse(obj);
  }
}

/**
 * 验证现金卷序列号
 * @param string bonusSn 现金卷序列号
 */
function validateBonus(bonusSn)
{
  Ajax.call('flow.php?step=validate_bonus', 'bonus_sn=' + bonusSn, validateBonusResponse, 'GET', 'JSON');
}

function validateBonusResponse(obj)
{

if (obj.error)
  {
    alert(obj.error);
    //orderSelectedResponse(obj.content);
    try
    {
      //document.getElementById('ECS_BONUSN').value = '0';
    }
    catch (ex) { }
  }
  else
  {
	document.getElementById('bonus-name').innerHTML = obj.bonus_anme;
    orderSelectedResponse(obj);
  }
}

/* *
 * 检查提交的订单表单
 */
function checkOrderForm(frm)
{

  var paymentSelected = false;
  var shippingSelected = false;
  

  // 检查是否选择了支付配送方式
  for (i = 0; i < frm.elements.length; i ++ )
  {
    if (frm.elements[i].name == 'shipping' && frm.elements[i].checked)
    {
      shippingSelected = true;
    }

    if (frm.elements[i].name == 'payment' && frm.elements[i].checked)
    {
      paymentSelected = true;
    }
  }
  
  if ( ! shippingSelected)
  {
    alert(' 請選擇配送方式');
    return false;
  }

  if ( ! paymentSelected)
  {
    alert('請選擇支付方式');
    return false;
  }
 document.getElementById('tijiaobutton').disabled= true;
  frm.action = frm.action + '?step=done';
  var fcftj = document.getElementById('fcftj').value;
  if(fcftj==0)
  {
	  document.getElementById('fcftj').value = 1;
  		return true;
  }else
  {
	  return false;
  }
  
}

/* *
 * 改变余额
 */
function changeSurplus()
{

  var dl = 0;
  var val = 0;
  var dlfc = 0;
  
  if(document.getElementById('ECS_SURPLUS_DL')){
	  dl = document.getElementById('ECS_SURPLUS_DL').value;
  }
  
  if(document.getElementById('ECS_SURPLUS_DLFC')){
	  dlfc = document.getElementById('ECS_SURPLUS_DLFC').value;
  }
  
  if(document.getElementById('ECS_SURPLUS')){
	  val = document.getElementById('ECS_SURPLUS').value;
  }

  Ajax.call('flow.php?step=change_surplus', 'surplus=' + val + '&dl_surplus=' + dl+ '&dlfc_surplus=' + dlfc, changeSurplusResponse, 'GET', 'JSON');
}

/* *
 * 改变余额回调函数
 */
function changeSurplusResponse(obj)
{
	
  if (obj.error)
  {
    try
    {
	  alert(obj.error);
      //document.getElementById("ECS_SURPLUS_NOTICE").innerHTML = obj.error;
      document.getElementById('ECS_SURPLUS').value = '0';
      document.getElementById('ECS_SURPLUS').focus();
    }
    catch (ex) { }
  }
  else if(obj.error1){
	  try
    {
	  alert(obj.error1);
      //document.getElementById("ECS_SURPLUS_NOTICE_DL").innerHTML = obj.error1;
      document.getElementById('ECS_SURPLUS_DL').value = '0';
      document.getElementById('ECS_SURPLUS_DL').focus();
    }
    catch (ex) { }
  }
    else if(obj.error2){
	  try
    {
	  alert(obj.error2);
      //document.getElementById("ECS_SURPLUS_NOTICE_DLFC").innerHTML = obj.error2;
      document.getElementById('ECS_SURPLUS_DLFC').value = '0';
      document.getElementById('ECS_SURPLUS_DLFC').focus();
    }
    catch (ex) { }
  }
  else
  {
    try
    {
	  if(document.getElementById('ECS_SURPLUS_DL')){
	  	//document.getElementById("ECS_SURPLUS_NOTICE_DL").innerHTML = '';
		document.getElementById('ECS_SURPLUS_DL').value = obj.dl_surplus;
	  }
	  if(document.getElementById('ECS_SURPLUS_DLFC')){
	  	//document.getElementById("ECS_SURPLUS_NOTICE_DLFC").innerHTML = '';
		document.getElementById('ECS_SURPLUS_DLFC').value = obj.dlfc_surplus;
	  }
	  if(document.getElementById('ECS_SURPLUS')){
		  //document.getElementById("ECS_SURPLUS_NOTICE").innerHTML = '';
		  document.getElementById('ECS_SURPLUS').value = obj.surplus;
	  }
	  var txt = '';
	  if(obj.surplus){
		  txt = txt + '使用餘額:'+obj.surplus;
	  }
	  if(obj.dlfc_surplus){
		  txt = txt + '使用獎金:'+obj.dlfc_surplus;
	  }
	  
	  if(txt.length){
		  document.getElementById('surplus-name').innerHTML = txt;
	  }else{
		   document.getElementById('surplus-name').innerHTML = '使用餘額';
	  }
    }
    catch (ex) { }
    orderSelectedResponse(obj);
  }
}
/* *
 * 检查收货地址信息表单中填写的内容
 */
function checkConsignee1(frm)
{
  var msg = new Array();
  var err = false;

  if (frm.elements['country'] && frm.elements['country'].value == 0)
  {
    msg.push(country_not_null);
    err = true;
  }

  if (frm.elements['province'] && frm.elements['province'].value == 0 && frm.elements['province'].length > 1)
  {
    err = true;
    msg.push(province_not_null);
  }

  if (frm.elements['city'] && frm.elements['city'].value == 0 && frm.elements['city'].length > 1)
  {
    err = true;
    msg.push(city_not_null);
  }

  if (frm.elements['district'] && frm.elements['district'].length > 1)
  {
    if (frm.elements['district'].value == 0)
    {
      err = true;
      msg.push(district_not_null);
    }
  }

  if (Utils.isEmpty(frm.elements['consignee'].value))
  {
    err = true;
    msg.push(consignee_not_null);
  }

  /*if ( ! Utils.isEmail(frm.elements['email'].value))
  {
    err = true;
    msg.push(invalid_email);
  }*/

  var shdz = document.getElementById("shdz");
	var indexs = shdz.selectedIndex;  //选中项的索引
  var z = shdz.options[indexs].value;
  if(z==1)//判斷有沒選擇
  {
	  var radios = document.getElementsByName("sf");
	  var p = 0;
	  for ( var i = 0; i < radios.length; i++) {

		  if (radios[i].checked==true) {
			  p= 1;
		   }
	  }
	  if(p==0)
	  {
		  err = true;
		    msg.push('請選擇順豐站'); 
	  }
  }else if(z==2)//判斷地址有沒填寫
 {
	  if (frm.elements['address'] && Utils.isEmpty(frm.elements['address'].value))
	  {
	    err = true;
	    msg.push(address_not_null);
	  }
 }else if(z==3)//判斷有沒選擇
 {
	 var radios1 = document.getElementsByName("fsf");
	  var p1 = 0;
	  for ( var i = 0; i < radios1.length; i++) {

		  if (radios1[i].checked==true) {
			  p1= 1;
		   }
	  }
	  if(p1==0)
	  {
		  err = true;
		    msg.push('請選擇順豐自取點'); 
	  }
 }else if(z==5)//判斷有沒選擇
{
	 if (Utils.isEmpty(frm.elements['letao_address_one'].value))
	  {
	    err = true;
	    msg.push('請填寫你的站點！');
	  }
}else if(z==6)//判斷有沒選擇
{
	 if (Utils.isEmpty(frm.elements['ebuy_address_one'].value))
	  {
	    err = true;
	    msg.push('請填寫你的站點！');
	  }
}
  
  
  

  if (frm.elements['zipcode'] && frm.elements['zipcode'].value.length > 0 && (!Utils.isNumber(frm.elements['zipcode'].value)))
  {
    err = true;
    msg.push(zip_not_num);
  }

  if (Utils.isEmpty(frm.elements['tel'].value))
  {
    err = true;
    msg.push(tele_not_null);
  }
  else
  {
    if (!Utils.isTel(frm.elements['tel'].value))
    {
      err = true;
      msg.push(tele_invaild);
    }
  }

  if (frm.elements['mobile'] && frm.elements['mobile'].value.length > 0 && (!Utils.isTel(frm.elements['mobile'].value)))
  {
    err = true;
    msg.push(mobile_invaild);
  }

  if (err)
  {
    message = msg.join("\n");
    alert(message);
  }
  return ! err;
}
