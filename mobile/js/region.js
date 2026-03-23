/* $Id : region.js 4865 2007-01-31 14:04:10Z paulgao $ */

var region = new Object();

region.isAdmin = false;

region.loadRegions = function(parent, type, target)
{
	
	var code_r = document.getElementById("areaname");
	var code_z = code_r.selectedIndex;  //选中项的索引
    var z = code_r.options[code_z].value;

	if(type==1&&parent==3409)
	{
		document.getElementById('areaname').innerHTML= '<select name="areaname" class="address-select" id="areaname"><option value="3">香港銅鑼灣</option></select>';
		//document.getElementById('shdz').remove(3);
		document.getElementById('sfzqd').style.display = 'none';
		document.getElementById('xxdz').style.display = '';
		document.getElementById('sfqt').style.display = 'none';
		document.getElementById('sfqtss').style.display = 'none';
		document.getElementById('sfqtsss').style.display = 'none';
		document.getElementById('zqdp').style.display = 'none';
		var online_sale_z = document.getElementById('online_sale_z').value;
		var oOption=new Option('門市地址',4);
		var  l= document.getElementById('shdz').length;
		
		if(l<4&&online_sale_z==0)
			{
			document.getElementById('shdz')[3] = oOption;
			}
	}
	if(type==1&&parent==3410)
	{
		document.getElementById('shdz')[4].style="display:''";
		document.getElementById('shdz')[5].style="display:''";
		document.getElementById('areaname').innerHTML= '<select name="areaname" class="address-select" id="areaname"><option value="1">澳門高士德</option><option value="6">黑沙環分店</option><option value="12">渡船街4A店</option></select>';
		
		
		var  l= document.getElementById('shdz').length;
		
		if(l<4&&online_sale_z==0)
			{
			document.getElementById('shdz')[3].style="display:''"
			}
		
		
		
		
	}else if(type==1&&parent!=3410)
	{
		document.getElementById('shdz')[4].style="display:none";
		document.getElementById('shdz')[5].style="display:none";
		document.getElementById('shdz')[0].selected = true;
	}
	if(type==1&&parent!=3410&&parent!=3409)
	{
		document.getElementById('shdz')[3].style="display:none";
		document.getElementById('shdz')[0].selected = true;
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
  var parent = obj.options[obj.selectedIndex].value;
  
  region.loadRegions(parent, type, selName);

}

region.response = function(result, text_result)
{
  var sel = document.getElementById(result.target);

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
  var shdz = document.getElementById("shdz");
	var indexs = shdz.selectedIndex;  //选中项的索引
  var z = shdz.options[indexs].value;

  if(result.fds)//順豐自取點
  {
	  var p = 0;
		var pd = document.getElementsByName("sf");
		for (var i = 0; i < pd .length; i++) {
		if (pd [i].checked) {
			p=1;
		}
		//XXXX
		}
		var pds = document.getElementsByName("fsf");
		for (var i = 0; i < pds .length; i++) {
		if (pds [i].checked) {
			p=1;
		}
		//XXXX
		}
		
		
		if(p==0)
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
		//XXXX
		}
		var pds = document.getElementsByName("fsf");
		for (var i = 0; i < pds .length; i++) {
		if (pds [i].checked) {
			p=1;
		}
		//XXXX
		}
		
		
		if(p==0)
			{
	  document.getElementById('ds').innerHTML = result.ds;
			}
	  
  }
  if(z==3)//順豐自取點
  {
	  document.getElementById('sfzqd').style.display = 'none';
		document.getElementById('sfqt').style.display = '';
		document.getElementById('sfqtss').style.display = '';
		document.getElementById('xxdz').style.display = 'none';
		document.getElementById('zqdp').style.display = 'none';
		document.getElementById('sfqtsss').style.display = 'none';
		document.getElementById('zqdptl').style.display = 'none' ;
		document.getElementById('zqdpeb').style.display = 'none' ;
  }else if(z==1)//順豐自取點
	  {
		 
	  document.getElementById('sfzqd').style.display = '';
		document.getElementById('sfqtsss').style.display = '';
		document.getElementById('xxdz').style.display = 'none';
		document.getElementById('sfqt').style.display = 'none';
		document.getElementById('sfqtss').style.display = 'none';
		document.getElementById('zqdp').style.display = 'none';
		document.getElementById('zqdptl').style.display = 'none' ;
		document.getElementById('zqdpeb').style.display = 'none' ;
	  }
  else if(z==2)
  {
	  document.getElementById('sfzqd').style.display = 'none';
		document.getElementById('xxdz').style.display = '';
		document.getElementById('sfqt').style.display = 'none';
		document.getElementById('sfqtss').style.display = 'none';
		document.getElementById('zqdp').style.display = 'none';
		document.getElementById('sfqtsss').style.display = 'none';
		document.getElementById('zqdptl').style.display = 'none' ;
		document.getElementById('zqdpeb').style.display = 'none' ;
  }else if(z==5)
  {
	  document.getElementById('zqdptl').style.display = '' ;
		document.getElementById('zqdp').style.display = 'none';
		document.getElementById('sfqtss').style.display = 'none';
		document.getElementById('sfzqd').style.display = 'none';
		document.getElementById('xxdz').style.display = 'none';
		document.getElementById('sfqt').style.display = 'none';
		document.getElementById('sfqtsss').style.display = 'none';
		document.getElementById('zqdpeb').style.display = 'none' ;
  }
  else if(z==6)
  {
	  document.getElementById('zqdpeb').style.display = '' ;
	  document.getElementById('zqdptl').style.display = 'none' ;
		document.getElementById('zqdp').style.display = 'none';
		document.getElementById('sfqtss').style.display = 'none';
		document.getElementById('sfzqd').style.display = 'none';
		document.getElementById('xxdz').style.display = 'none';
		document.getElementById('sfqt').style.display = 'none';
		document.getElementById('sfqtsss').style.display = 'none';
  }
  else
	{
	  document.getElementById('zqdpeb').style.display = 'none' ;
	  document.getElementById('zqdp').style.display = '';
		document.getElementById('sfqtss').style.display = 'none';
		document.getElementById('sfzqd').style.display = 'none';
		document.getElementById('xxdz').style.display = 'none';
		document.getElementById('sfqt').style.display = 'none';
		document.getElementById('sfqtsss').style.display = 'none';
		document.getElementById('zqdptl').style.display = 'none' ;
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
