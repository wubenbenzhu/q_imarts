/* $Id : region.js 4865 2007-01-31 14:04:10Z paulgao $ */

var region = new Object();

region.isAdmin = false;

region.loadRegions = function(parent, type, target)
{
    var code_r = document.getElementById("areaname");
    // 增加：判断code_r是否存在，避免selectedIndex报错
    var code_z = code_r ? code_r.selectedIndex : 0;  //选中项的索引

    if(type==1&&parent==3409)
    {
        document.getElementById('areaname').innerHTML= '<select name="areaname" class="address-select" id="areaname"><option value="3">香港銅鑼灣</option></select>';
        document.getElementById('sfzqd').style.display = 'none';
        document.getElementById('xxdz').style.display = '';
        document.getElementById('sfqt').style.display = 'none';
        document.getElementById('sfqtss').style.display = 'none';
        document.getElementById('sfqtsss').style.display = 'none';
        document.getElementById('zqdp').style.display = 'none';
        var online_sale_z = document.getElementById('online_sale_z') ? document.getElementById('online_sale_z').value : 0;
        var oOption=new Option('門市地址',4);
        var shdzObj = document.getElementById('shdz');
        // 核心修改1：判断shdz元素存在 + 下标3是否存在
        if(shdzObj && l<4 && online_sale_z==0)
        {
            // 先判断下标3是否存在，不存在则添加，存在则替换
            if(shdzObj.options[3]){
                shdzObj[3] = oOption;
            }else{
                shdzObj.add(oOption, 3); // 下标3不存在时主动添加
            }
        }
    }
    if(type==1&&parent==3410)
    {
        var shdzObj = document.getElementById('shdz');
        // 核心修改2：判断shdz元素和下标4是否存在
        if(shdzObj && shdzObj.options[4]){
            shdzObj[4].style.display = '';
        }
        document.getElementById('areaname').innerHTML= '<select name="areaname" class="address-select" id="areaname"><option value="1">澳門高士德</option><option value="2">澳門板樟堂店</option><option value="6">黑沙環分店</option><option value="12">渡船街4A店</option></select>';
        
        // 核心修改3：先判断shdz元素存在，再获取length
        var l = shdzObj ? shdzObj.length : 0;
        
        if(shdzObj && l<4 && online_sale_z==0)
        {
            // 判断下标3是否存在
            if(shdzObj.options[3]){
                shdzObj[3].style.display = '';
            }
        }
    }else if(type==1&&parent!=3410)
    {
        var shdzObj = document.getElementById('shdz');
        // 核心修改4：判断元素和下标4存在
        if(shdzObj && shdzObj.options[4]){
            shdzObj[4].style.display = 'none';
        }
        if(shdzObj){
            shdzObj[0].selected = true;
        }
    }
    if(type==1&&parent!=3410&&parent!=3409)
    {
        var shdzObj = document.getElementById('shdz');
        // 核心修改5：判断元素和下标3存在
        if(shdzObj && shdzObj.options[3]){
            shdzObj[3].style.display = 'none';
        }
        if(shdzObj){
            shdzObj[0].selected = true;
        }
    }
    Ajax.call(region.getFileName(), 'type=' + type + '&target=' + target + "&parent=" + parent , region.response, "GET", "JSON");
}

/* *
 * 载入指定的国家下所有的省份
 *
 * @country integer     国家的编号
 * @selName string      列表框的名称
 */
region.loadProvinces = function(country, selName)
{
  var objName = (typeof selName == "undefined") ? "selProvinces" : selName;
  region.loadRegions(country, 1, objName);
}

/* *
 * 载入指定的省份下所有的城市
 *
 * @province    integer 省份的编号
 * @selName     string  列表框的名称
 */
region.loadCities = function(province, selName)
{
  var objName = (typeof selName == "undefined") ? "selCities" : selName;
  region.loadRegions(province, 2, objName);
}

/* *
 * 载入指定的城市下的区 / 县
 *
 * @city    integer     城市的编号
 * @selName string      列表框的名称
 */
region.loadDistricts = function(city, selName)
{
  var objName = (typeof selName == "undefined") ? "selDistricts" : selName;
  region.loadRegions(city, 3, objName);
}

/* *
 * 处理下拉列表改变的函数
 *
 * @obj     object  下拉列表
 * @type    integer 类型
 * @selName string  目标列表框的名称
 */
region.changed = function(obj, type, selName)
{
  // 增加：判断obj是否存在
  if(!obj) return;
  var parent = obj.options[obj.selectedIndex].value;
  region.loadRegions(parent, type, selName);
}

region.response = function(result, text_result)
{
  var sel = document.getElementById(result.target);
  // 增加：判断sel是否存在
  if(!sel) return;

  sel.length = 1;
  sel.selectedIndex = 0;
  sel.style.display = (result.regions.length == 0 && ! region.isAdmin && result.type + 0 == 3) ? "none" : '';

  if (document.all)
  {
    sel.fireEvent("onchange");
  }
  else
  {
    var evt = document.createEvent("HTMLEvents");
    evt.initEvent('change', true, true);
    sel.dispatchEvent(evt);
  }
  
  // 核心修改6：先获取shdz元素，再判断存在性
  var shdz = document.getElementById("shdz");
  var z = 0;
  if(shdz && shdz.options && shdz.selectedIndex !== -1){
    var indexs = shdz.selectedIndex;  //选中项的索引
    z = shdz.options[indexs].value;
  }

  if(result.fds)//順豐自取點
  {
	  var p = 0;
		var pd = document.getElementsByName("sf");
		for (var i = 0; i < pd .length; i++) {
		if (pd [i].checked) {
			p=1;
		}
		}
		var pds = document.getElementsByName("fsf");
		for (var i = 0; i < pds .length; i++) {
		if (pds [i].checked) {
			p=1;
		}
		}
		
		if(p==0 && document.getElementById('fds'))
			{
	  document.getElementById('fds').innerHTML = result.fds;
			}
  }

  if(result.ds)//順豐自取點
  {
	  var p = 0;
		var pd = document.getElementsByName("sf");
		for (var i = 0; i < pd .length; i++) {
		if (pd [i].checked) {
			p=1;
		}
		}
		var pds = document.getElementsByName("fsf");
		for (var i = 0; i < pds .length; i++) {
		if (pds [i].checked) {
			p=1;
		}
		}
		
		if(p==0 && document.getElementById('ds'))
			{
	  document.getElementById('ds').innerHTML = result.ds;
			}
  }
  
  // 所有DOM操作前都增加元素存在性判断
  var sfzqd = document.getElementById('sfzqd');
  var xxdz = document.getElementById('xxdz');
  var sfqt = document.getElementById('sfqt');
  var sfqtss = document.getElementById('sfqtss');
  var zqdp = document.getElementById('zqdp');
  var sfqtsss = document.getElementById('sfqtsss');
  var zqdptl = document.getElementById('zqdptl');
  var zqdpeb = document.getElementById('zqdpeb');

  if(z==3)//順豐自取點
  {
	  sfzqd && (sfzqd.style.display = 'none');
	  xxdz && (xxdz.style.display = 'none');
	  sfqt && (sfqt.style.display = '');
	  sfqtss && (sfqtss.style.display = '');
	  zqdp && (zqdp.style.display = 'none');
	  sfqtsss && (sfqtsss.style.display = 'none');
	  zqdptl && (zqdptl.style.display = 'none');
	  zqdpeb && (zqdpeb.style.display = 'none');
  }else if(z==1)//順豐自取點
  {
	  sfzqd && (sfzqd.style.display = '');
	  sfqtsss && (sfqtsss.style.display = '');
	  xxdz && (xxdz.style.display = 'none');
	  sfqt && (sfqt.style.display = 'none');
	  sfqtss && (sfqtss.style.display = 'none');
	  zqdp && (zqdp.style.display = 'none');
	  zqdptl && (zqdptl.style.display = 'none');
	  zqdpeb && (zqdpeb.style.display = 'none');
  }
  else if(z==2)
  {
	  sfzqd && (sfzqd.style.display = 'none');
	  xxdz && (xxdz.style.display = '');
	  sfqt && (sfqt.style.display = 'none');
	  sfqtss && (sfqtss.style.display = 'none');
	  zqdp && (zqdp.style.display = 'none');
	  sfqtsss && (sfqtsss.style.display = 'none');
	  zqdptl && (zqdptl.style.display = 'none');
	  zqdpeb && (zqdpeb.style.display = 'none');
  }else if(z==5)
  {
	  zqdptl && (zqdptl.style.display = '');
	  zqdp && (zqdp.style.display = 'none');
	  sfqtss && (sfqtss.style.display = 'none');
	  sfzqd && (sfzqd.style.display = 'none');
	  xxdz && (xxdz.style.display = 'none');
	  sfqt && (sfqt.style.display = 'none');
	  sfqtsss && (sfqtsss.style.display = 'none');
	  zqdpeb && (zqdpeb.style.display = 'none');
  }
  else if(z==6)
  {
	  zqdpeb && (zqdpeb.style.display = '');
	  zqdptl && (zqdptl.style.display = 'none');
	  zqdp && (zqdp.style.display = 'none');
	  sfqtss && (sfqtss.style.display = 'none');
	  sfzqd && (sfzqd.style.display = 'none');
	  xxdz && (xxdz.style.display = 'none');
	  sfqt && (sfqt.style.display = 'none');
	  sfqtsss && (sfqtsss.style.display = 'none');
  }
  else
  {
	  zqdpeb && (zqdpeb.style.display = 'none');
	  zqdp && (zqdp.style.display = '');
	  sfqtss && (sfqtss.style.display = 'none');
	  sfzqd && (sfzqd.style.display = 'none');
	  xxdz && (xxdz.style.display = 'none');
	  sfqt && (sfqt.style.display = 'none');
	  sfqtsss && (sfqtsss.style.display = 'none');
	  zqdptl && (zqdptl.style.display = 'none');
  }

  if (result.regions)
  {
    for (i = 0; i < result.regions.length; i ++ )
    {
      var opt = document.createElement("OPTION");
      opt.value = result.regions[i].region_id;
      opt.text  = result.regions[i].region_name;
      sel.options.add(opt);
    }
  }
}

region.getFileName = function()
{
  if (region.isAdmin)
  {
    return "../region.php";
  }
  else
  {
    return "region.php";
  }
}