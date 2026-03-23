<?php

/**
 * ECSHOP 配送方式管理程序
 * ============================================================================
 * * 版权所有 2005-2012 上海商派网络科技有限公司，并保留所有权利。
 * 网站地址: http://www.ecshop.com；
 * ----------------------------------------------------------------------------
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和
 * 使用；不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * $Author: liubo $
 * $Id: shipping.php 17217 2011-01-19 06:29:08Z liubo $
*/

define('IN_ECS', true);

require(dirname(__FILE__) . '/includes/init.php');
require_once './includes/PHPExcel/PHPExcel.php';
include './includes/PHPExcel/PHPExcel/IOFactory.php';
$exc = new exchange($ecs->table('shipping'), $db, 'shipping_code', 'shipping_name');

/*------------------------------------------------------ */
//-- 自取点列表
/*------------------------------------------------------ */

if ($_REQUEST['act'] == 'up_list')
{
    $shipping_id = !empty($_GET['shipping']) ? intval($_GET['shipping']) : 0;
	if($shipping_id==5)
	{
    $sql="select s.*,r.region_name as name from ".$ecs->table('shipping_sf')." as s, ".$ecs->table('region')."as r where r.region_id = s.region_id and s.is_state !='1' order by s.parent_id,s.region_id";

    $res = $db->getAll($sql);
	}elseif($shipping_id==14)//ebuy
	{
		$sql="select s.*,r.region_name as name from ".$ecs->table('shipping_ebuy')." as s, ".$ecs->table('region')."as r where r.region_id = s.region_id and s.is_state !='1' order by s.parent_id,s.region_id";
		
		$res = $db->getAll($sql);
	}elseif ($shipping_id==15)//letao
	{
		$sql="select s.*,r.region_name as name from ".$ecs->table('shipping_letao')." as s, ".$ecs->table('region')."as r where r.region_id = s.region_id and s.is_state !='1' order by s.parent_id,s.region_id";
		
		$res = $db->getAll($sql);
	}
    $smarty->assign('list',      $res);
    $smarty->assign('ur_here',  '<a href="shipping.php?act=list">'.
        $_LANG['03_shipping_list'].'</a> - 自取點</a>');
    $smarty->assign('action_link', array('href'=>'shipping.php?act=add_up&shipping='.$shipping_id,
        'text' => '新建自取點'));
    $smarty->assign('full_page', 1);

    assign_query_info();
    $smarty->display('shipping_up_list.htm');
}

/*------------------------------------------------------ */
//-- 新增自取點
/*------------------------------------------------------ */
if ($_REQUEST['act'] == 'add_up'){
    $shipping_id = !empty($_GET['shipping']) ? intval($_GET['shipping']) : 0;
    $region_arr = area_list(0);
    $smarty->assign('region_list',      $region_arr);
    $smarty->assign('shipping_id',      $shipping_id);
    $smarty->assign('ur_here',          '<a href="shipping.php?act=list">'.$_LANG['03_shipping_list'].'</a> - 新建自取點</a>');
    $smarty->assign('form_action',      'up_insert');
    assign_query_info();
    $smarty->display('shipping_up_info.htm');
}

if($_REQUEST['act'] == 'add_ups')
{
	
	$bodys = curl_main("https://htm.sf-express.com/hk/tc/dynamic_function/S.F.Network/SF_store_address/");
	preg_match_all('/<div class="news-detail">(.*?)<div id="side-note" >/is',$bodys,$match);
	
	$i=0;
	if(!empty($match[0]))
	{
		foreach ($match[0] as $key=>$value)//取地區
		{
			preg_match_all('/font-size: 18pt;">(.*?)<\/strong>.*?<table(.*?)<\/table>/is',$value,$match_value);//大地區名
			$total = count($match_value[1]);
			for ($z=0;$z<$total;$z++)
			{
				
			$name_one = str_replace(array("\r\n", "\r", "\n"), "",trim(strip_tags($match_value[1][$z])));
			$name_one = trim(html_entity_decode($name_one),chr(0xc2).chr(0xa0));
			
			$string = $match_value[2][$z];
			preg_match_all('/<tr>(.*?)<\/tr>/is',$string,$match_diqu);//取得地區下點的列表
			$name_tow='';
			foreach ($match_diqu[0] as $k=>$v)
			{
	
				if($k==0||$k==1)
				{
					
				}else {
	
				preg_match_all('/<t.*?>(.*?)<\/t.*?>/is',$v,$match_diqu_list);
			
				if(count($match_diqu_list[0])==7)
				{
					
					$name_tow = str_replace(array(" ","　","\t","\n","\r"), "",trim(strip_tags($match_diqu_list[0][0])));
					
					$name_tow = trim(html_entity_decode($name_tow),chr(0xc2).chr(0xa0));
					
					$businesshours="星期一至六:".trim(html_entity_decode(str_replace(array(" ","　","\t","\n","\r"), "",trim(strip_tags($match_diqu_list[0][4])))),chr(0xc2).chr(0xa0))." 星期六、日及公眾假期:".trim(html_entity_decode(str_replace(array(" ","　","\t","\n","\r"), "",trim(strip_tags($match_diqu_list[0][5])))),chr(0xc2).chr(0xa0));
					$code=trim(html_entity_decode(str_replace(array(" ","　","\t","\n","\r"), "",trim(strip_tags($match_diqu_list[0][1])))),chr(0xc2).chr(0xa0));
					$address = trim(html_entity_decode(str_replace(array(" ","　","\t","\n","\r"), "",trim(strip_tags($match_diqu_list[0][3])))),chr(0xc2).chr(0xa0));
					
	
				}elseif(count($match_diqu_list[0])==6){
					if(!empty($name_tow))
					{
					$businesshours="星期一至六:".trim(html_entity_decode(str_replace(array(" ","　","\t","\n","\r"), "",trim(strip_tags($match_diqu_list[0][4])))),chr(0xc2).chr(0xa0))." 星期六、日及公眾假期:".trim(html_entity_decode(str_replace(array(" ","　","\t","\n","\r"), "",trim(strip_tags($match_diqu_list[0][5])))),chr(0xc2).chr(0xa0));
					$code=trim(html_entity_decode(str_replace(array(" ","　","\t","\n","\r"), "",trim(strip_tags($match_diqu_list[0][0])))),chr(0xc2).chr(0xa0));
					$address = trim(html_entity_decode(str_replace(array(" ","　","\t","\n","\r"), "",trim(strip_tags($match_diqu_list[0][2])))),chr(0xc2).chr(0xa0));
					
					}else
					{
					$name_tow = str_replace(array(" ","　","\t","\n","\r"), "",trim(strip_tags($match_diqu_list[0][0])));
					
					$name_tow = trim(html_entity_decode($name_tow),chr(0xc2).chr(0xa0));
					
					
					$businesshours="星期一至六:".trim(html_entity_decode(str_replace(array(" ","　","\t","\n","\r"), "",trim(strip_tags($match_diqu_list[0][4])))),chr(0xc2).chr(0xa0))." 星期六、日及公眾假期:".trim(html_entity_decode(str_replace(array(" ","　","\t","\n","\r"), "",trim(strip_tags($match_diqu_list[0][5])))),chr(0xc2).chr(0xa0));
					$code=trim(html_entity_decode(str_replace(array(" ","　","\t","\n","\r"), "",trim(strip_tags($match_diqu_list[0][1])))),chr(0xc2).chr(0xa0));
					$address = trim(html_entity_decode(str_replace(array(" ","　","\t","\n","\r"), "",trim(strip_tags($match_diqu_list[0][3])))),chr(0xc2).chr(0xa0));
					
					}
					
					
					
				}
				else
				{
					
				
					
					$businesshours="星期一至六:".trim(html_entity_decode(str_replace(array(" ","　","\t","\n","\r"), "",trim(strip_tags($match_diqu_list[0][3])))),chr(0xc2).chr(0xa0))." 星期六、日及公眾假期:".trim(html_entity_decode(str_replace(array(" ","　","\t","\n","\r"), "",trim(strip_tags($match_diqu_list[0][4])))),chr(0xc2).chr(0xa0));
					$code=trim(html_entity_decode(str_replace(array(" ","　","\t","\n","\r"), "",trim(strip_tags($match_diqu_list[0][0])))),chr(0xc2).chr(0xa0));
					$address = trim(html_entity_decode(str_replace(array(" ","　","\t","\n","\r"), "",trim(strip_tags($match_diqu_list[0][2])))),chr(0xc2).chr(0xa0));
	
				}
				
				
				$sql = "SELECT * FROM ".$ecs->table('region')." WHERE region_name='".$name_one."' AND parent_id!=0";
				$one_id = $db->getOne($sql);
				$sql = "SELECT count(*) FROM ".$ecs->table('region')." WHERE region_name='".$name_tow."' AND parent_id='".$one_id."'";
				$pan_tow = $db->getOne($sql);
				
				if(!$pan_tow)
				{
					if($name_one!=='澳門')//三級地區如果香港沒有就插入
					{
						$sql="INSERT INTO ".$GLOBALS['ecs']->table('region')." (parent_id,region_name,region_type,agency_id) VALUES ( ".
								$one_id.",'".$name_tow."',2,0 )";
						//$GLOBALS['db']->query($sql);
						//$r_id = $GLOBALS['db']->insert_id();
						$r_id = -1;
					}
				}else
				{
					$sql = "SELECT * FROM ".$ecs->table('region')." WHERE region_name='".$name_tow."' AND parent_id='".$one_id."'";
					$r_id = $db->getOne($sql);
				}
				//判斷順豐自取點是否有重複
				$sql = " SELECT count(*) FROM ".$ecs->table('shipping_sf')." WHERE three_id=".$r_id." AND region_id=".$one_id." AND sf_name='順豐站' and code='".$code."'";
				
				$pan_three = $db->getOne($sql);
				if(!$pan_three)//插入順豐站自取點
				{
					if($name_one!=='澳門')//三級地區如果香港沒有就插入
					{
						if($code!='地區'&&$code!='葵涌'&&$code!='點碼')
						{
							$sql="INSERT INTO ".$GLOBALS['ecs']->table('shipping_sf')." (region_id,parent_id,region_name,parent_name,businesshours,code,address,three_id,sf_name,is_state) VALUES ( ".
									$one_id.",".'3409'.",'".$name_one."','".'香港'."','".$businesshours."','".$code."','".$address."',$r_id,'順豐站',1)";
							$GLOBALS['db']->query($sql);
							$i=$i+1;
							echo $sql. $i."<br/>";
							
						}
					}
				}else //更新内容
				{
						
					$db->query("UPDATE " .$ecs->table('shipping_sf'). " SET address = '$address' ,is_state=1  WHERE code = '$code' ");
						
					echo "UPDATE " .$ecs->table('shipping_sf'). " SET address = '$address',is_state=1  WHERE code = '$code' ".$i."<br/>";
					$i=$i+1;
				}
				}
			}
	
		}
		}
	}
	//echo '完成1111111111111111111111111111s！';die;
	
	
	
	$bodys = curl_main("https://htm.sf-express.com/hk/tc/dynamic_function/S.F.Network/SF_Locker/");
	preg_match_all('/<div class="news-content content-editor" >(.*?)<\/div>/is',$bodys,$match);
	$i=0;
	if(!empty($match[0]))
	{
		foreach ($match[0] as $key=>$value)//取地區
		{
			preg_match_all('/style="font-size: 18pt;"><strong>(.*?)<\/strong>.*?<table border="0"(.*?)<\/table>/is',$value,$match_value);//大地區名
			
			$total = count($match_value[1]);
			for ($z=0;$z<$total;$z++)
			{
			$name_one = str_replace(array("\r\n", "\r", "\n"), "",trim(strip_tags($match_value[1][$z])));
			$name_one = trim(html_entity_decode($name_one),chr(0xc2).chr(0xa0));
			
			$string = $match_value[2][$z];
			preg_match_all('/<tr>(.*?)<\/tr>/is',$string,$match_diqu);//取得地區下點的列表
			
			foreach ($match_diqu[0] as $k=>$v)
			{
				
				if($k==0)
				{
					continue;
				}
				
				preg_match_all('/<td.*?rowspan.*?>(.*?)<\/td>/is',$v,$match_diqu_list1);
				preg_match_all('/<td.*?>(.*?)<\/td>/is',$v,$match_diqu_list);
				
				if(count($match_diqu_list1[0])==1)
				{
				
					$name_tow = str_replace(array(" ","　","\t","\n","\r"), "",trim(strip_tags($match_diqu_list1[0][0])));
					
					$name_tow = trim(html_entity_decode($name_tow),chr(0xc2).chr(0xa0));
				}else 
				{
				if(count($match_diqu_list[0])==5)
				{
					
					$businesshours="星期一至六:".trim(html_entity_decode(str_replace(array(" ","　","\t","\n","\r"), "",trim(strip_tags($match_diqu_list[0][3])))),chr(0xc2).chr(0xa0))." 星期六、日及公眾假期:".trim(html_entity_decode(str_replace(array(" ","　","\t","\n","\r"), "",trim(strip_tags($match_diqu_list[0][4])))),chr(0xc2).chr(0xa0));
					$code=trim(html_entity_decode(str_replace(array(" ","　","\t","\n","\r"), "",trim(strip_tags($match_diqu_list[0][0])))),chr(0xc2).chr(0xa0));
					$address = trim(html_entity_decode(str_replace(array(" ","　","\t","\n","\r"), "",trim(strip_tags($match_diqu_list[0][0])))),chr(0xc2).chr(0xa0));
						
				}else
				{
					$businesshours="星期一至六:".trim(html_entity_decode(str_replace(array(" ","　","\t","\n","\r"), "",trim(strip_tags($match_diqu_list[0][2])))),chr(0xc2).chr(0xa0))." 星期六、日及公眾假期:".trim(html_entity_decode(str_replace(array(" ","　","\t","\n","\r"), "",trim(strip_tags($match_diqu_list[0][3])))),chr(0xc2).chr(0xa0));
					$code=trim(html_entity_decode(str_replace(array(" ","　","\t","\n","\r"), "",trim(strip_tags($match_diqu_list[0][1])))),chr(0xc2).chr(0xa0));
					$address = trim(html_entity_decode(str_replace(array(" ","　","\t","\n","\r"), "",trim(strip_tags($match_diqu_list[0][1])))),chr(0xc2).chr(0xa0));

				}
				preg_match_all('/<td class="xl65" style="text-align: center;" height="22">(.*?)<\/td>/is',$v,$match_diqu_list2);
				
				$code =  trim(html_entity_decode(str_replace(array(" ","　","\t","\n","\r"), "",trim(strip_tags($match_diqu_list2[0][0])))),chr(0xc2).chr(0xa0));
				
				$sql = "SELECT * FROM ".$ecs->table('region')." WHERE region_name='".$name_one."' AND parent_id!=0";
				$one_id = $db->getOne($sql);
				$sql = "SELECT count(*) FROM ".$ecs->table('region')." WHERE region_name='".$name_tow."' AND parent_id='".$one_id."'";
				$pan_tow = $db->getOne($sql);
				
				if(!$pan_tow)
				{
					if($name_one!=='澳門')//三級地區如果香港沒有就插入
					{
						$sql="INSERT INTO ".$GLOBALS['ecs']->table('region')." (parent_id,region_name,region_type,agency_id) VALUES ( ".
								$one_id.",'".$name_tow."',2,0 )";
						//$GLOBALS['db']->query($sql);
						//$r_id = $GLOBALS['db']->insert_id();
						$r_id = -1;
					}
				}else
				{
					$sql = "SELECT * FROM ".$ecs->table('region')." WHERE region_name='".$name_tow."' AND parent_id='".$one_id."'";
					$r_id = $db->getOne($sql);
				}
				
				//判斷順豐自取點是否有重複
				$sql = " SELECT count(*) FROM ".$ecs->table('shipping_sf')." WHERE three_id=".$r_id." AND region_id=".$one_id." AND sf_name='順便智能櫃' and code='".$code."'";
				$pan_three = $db->getOne($sql);
				if(!$pan_three)//插入順豐站自取點
				{
					if($name_one!=='澳門')//三級地區如果香港沒有就插入
					{
						if($code!='地區'&&$code!='葵涌'&&$code!='點碼')
						{
						$sql="INSERT INTO ".$GLOBALS['ecs']->table('shipping_sf')." (region_id,parent_id,region_name,parent_name,businesshours,code,address,three_id,sf_name,is_state) VALUES ( ".
								$one_id.",".'3409'.",'".$name_one."','".'香港'."','".$businesshours."','".$code."','".$address."',$r_id,'順便智能櫃',1)";
						
						$GLOBALS['db']->query($sql);

						print_r($sql);echo "<br/>";
						}
					}
				}else //更新内容
				{
					if($code)
					{
					$db->query("UPDATE " .$ecs->table('shipping_sf'). " SET address = '$address' ,is_state=1  WHERE code = '$code' ");
					
					echo "UPDATE " .$ecs->table('shipping_sf'). " SET address = '$address',is_state=1  WHERE code = '$code' ".$i."<br/>";
					}
					$i=$i+1;
				}

			}
			}
			}
				
		}
	}
	echo '完成！';
	die();

}
if ($_REQUEST['act'] == 'up_insert'){
	
	$shipping_id = !empty($_POST['shipping_id']) ? intval($_POST['shipping_id']) : 0;
	if(!$shipping_id){
		sys_msg('配送方式有問題！');
	}
    $is_excel = !empty($_POST['excel_update']) ? intval($_POST['excel_update']) : 0;
    $is_insert = !empty($_POST['insert_update']) ? intval($_POST['insert_update']) : 0;

    $parent_id = !empty($_POST['parent_id']) ? intval($_POST['parent_id']) : 0;
    if(!$parent_id){
        sys_msg('請先選擇地區！');
    }
    $smarty->assign('shipping_id',      $shipping_id);
    if($shipping_id == 5)
    {
	    $sf_name = !empty($_POST['sf_name']) ? trim($_POST['sf_name']) : '';
	    if(!$parent_id){
	        sys_msg('請先選擇服務站點！');
	    }
	    $parent_name = $GLOBALS['db']->getOne("select region_name from ".$GLOBALS['ecs']->table('region')." where region_id = ".$parent_id);
	    
	    //excel数据导入
	    if($is_excel == '1' && $is_insert =='0'){
	    	/* 生成文件名 */
	    	$urlstr = date('Ymd');
	    	for ($i = 0; $i < 6; $i++)
	    	{
	    	$urlstr .= chr(mt_rand(97, 122));
	    	}
	    
	    	if($_FILES['file']['error']>0){
	    	sys_msg('請確認上傳文件是否正確');
	    }
	    	if($_FILES['file']['type'] != 'application/vnd.ms-excel'){
	    	sys_msg('請確認上傳文件是否為excel文件');
        }
        $source_file = $_FILES['file']['tmp_name'];
	            		$target      = ROOT_PATH . DATA_DIR . '/excel/';
	            				$file_name   = $urlstr .'.xlsx';
	    
	            				if (!move_upload_file($source_file, $target.$file_name))
	    	{
	    	$link[] = array('text' => $_LANG['go_back'], 'href' => 'javascript:history.back(-1)');
	    	sys_msg($_LANG['upfile_error'], 0, $link);
        }else{
	    			$path = $target.$file_name;
	    	}
	    	//var_dump($path);
	    	$inputFileName =$path;
	    
	    	$objPHPExcel = PHPExcel_IOFactory::load($inputFileName);
	    
	    	$sheetData = $objPHPExcel->getActiveSheet()->toArray(null,true,true,true);
	    	//var_dump($sheetData);
	    	$s=0;
	    	foreach($sheetData  as $v){
	    	if(!$s){
	    	foreach($v as $k=>$vk){
	    	$n[]=$k;
	    }
	    $s++;
	    }
	    }
	    $list=array();
	    foreach($sheetData as $k=>$value){
	    foreach($n as $kn=>$kv){
	    $list[$k][$kn]=$value[$kv];
	    }
	    }
	    $a=strstr($list[1][0],'服務範圍：');
	    $p_name = substr($a,15);
	    
	    if(empty($p_name)){
	    sys_msg('服務範圍--格式不正確獲取不了地區');
	    }
	    
	    $sql="select region_id from ".$ecs->table('region')." where region_name = '".$p_name."'";
	    
	    $r_id = $db->getOne($sql);
	    if(empty($r_id)){
	    $sql="INSERT INTO ".$GLOBALS['ecs']->table('region')." (parent_id,region_name,region_type,agency_id) VALUES ( ".
	    $parent_id.",'".$p_name."',1,0 )";
	    
           // $GLOBALS['db']->query($sql);
	    $r_id = 0;
        }
	               		foreach($list as $k=>$v){
	               				if($v[0]=='地區'){
	    $n=$k;
	    }
	    }
	    if(!$n){
	    sys_msg('格式不正確獲取不了地區');
	    }
	    $nm=0;
	    	$lt=array();
	    	foreach($list as $k=>$value){
	    	if($k>$n){
                if(!empty($value[0])){
	    			$nm++;
	    			$lt[$nm]['name']=$value[0];
	    					if(!empty($value[1])){
	    	$rw['code']=$value[1];
	    	$rw['address']=$value[2];
	    	$rw['businesshours'] = $value[3];
	    	$lt[$nm]['value'][]=$rw;
	    	}
	    }else{
	    if(!empty($value[1])){
	    $rw['code']=$value[1];
	    $rw['address']=$value[2];
	    $rw['businesshours'] = $value[3];
	    $lt[$nm]['value'][]=$rw;
	    }
	    }
	    }
	    }
	    
	    foreach($lt as $v){
	    foreach($v['value'] as $vt){
	    $sql=" select count(*) from ".$GLOBALS['ecs']->table('shipping_sf')." where  code = '".$vt['code']."' ";
	    		$ret=$GLOBALS['db']->getOne($sql);
	    $sql = "select region_id from ".$GLOBALS['ecs']->table('region')." WHERE region_name='".$v['name']."' AND parent_id=".$r_id;
	    $resp = $GLOBALS['db']->getOne($sql);
	     
	     
	    
	    if(empty($ret)){
	    $sql="INSERT INTO ".$GLOBALS['ecs']->table('shipping_sf')." (region_id,parent_id,region_name,parent_name,businesshours,code,address,three_id,sf_name,is_state) VALUES ( ".
	    $r_id.",".$parent_id.",'".$v['name']."','".$parent_name."','".$vt['businesshours']."','".$vt['code']."','".$vt['address']."',$resp,'".$sf_name."',1)";
	    $GLOBALS['db']->query($sql);
	    }else{
	     
	    $sql="update ".$GLOBALS['ecs']->table('shipping_sf')." set region_id=$r_id,parent_id=$parent_id,region_name="."'".$v['name']."',". " parent_name='$parent_name',businesshours='".$vt['businesshours']."',address='".$vt['address']."',". "sf_name = '".$sf_name."' ,is_state=1   where  code = '".$vt['code']."' ";
	    		$GLOBALS['db']->query($sql);
	    
	    }
	    }
	    }
	    
	    		/* 提示信息 */
        $lnk[] = array('text' => '繼續添加', 'href' => 'shipping.php?act=add_up&shipping_id='.$shipping_id);
	            $lnk[] = array('text' => '返回列表', 'href' => 'shipping.php?act=up_list');
	    sys_msg('新增成功', 0, $lnk);
	    }
	    //单条数据插入
	    	elseif($is_excel == '0' && $is_insert =='1'){
	    
	    	$province_id =  !empty($_POST['province']) ? intval($_POST['province']) : 0;
       $city_id =  !empty($_POST['city']) ? intval($_POST['city']) : 0;
	    
	           $parent_name = $GLOBALS['db']->getOne("select region_name from ".$GLOBALS['ecs']->table('region')." where region_id = ".$parent_id);
	    	$province_name = $GLOBALS['db']->getOne("select region_name from ".$GLOBALS['ecs']->table('region')." where region_id = ".$province_id);
	    
	    	$code = !empty($_POST['insert_code']) ? trim($_POST['insert_code']) : '';
	    	$address = !empty($_POST['insert_address']) ? trim($_POST['insert_address']) : '';
       $businesshours = !empty($_POST['insert_businesshours']) ? trim($_POST['insert_businesshours']) : '';
	    
	           $sql = "INSERT INTO " . $ecs->table('shipping_sf') . " (" .
	           "region_id, parent_id, region_name, parent_name, businesshours, code, address, three_id, sf_name,is_state" .
	           ") VALUES (" .
                    "'" . $province_id. "', '" . $parent_id . "', '" .$province_name . "', '" . $parent_name ."',
	           '" . addslashes($businesshours) . "','" . addslashes($code) . "', '" . addslashes($address) . "'
	           , '" . $city_id . "','" . $sf_name . "',1)";
	           $db->query($sql);
	    
	           $lnk[] = array('text' => '繼續添加', 'href' => 'shipping.php?act=add_up&shipping='.$shipping_id);
	           $lnk[] = array('text' => '返回列表', 'href' => 'shipping.php?act=up_list');
	           		sys_msg('新增成功', 0, $lnk);
	    
    }
	           else{
	           $lnk[] = array('text' => '返回', 'href' => 'shipping.php?act=add_up');
	           sys_msg('選擇错误', 0, $lnk);
    }
    }elseif($shipping_id == 14)
    {
    	$sf_name = 'EBUY'; 
    	$parent_name = $GLOBALS['db']->getOne("select region_name from ".$GLOBALS['ecs']->table('region')." where region_id = ".$parent_id);
    	$province_id =  !empty($_POST['province']) ? intval($_POST['province']) : 0;
    	$city_id =  !empty($_POST['city']) ? intval($_POST['city']) : 0;
    	 
    	$parent_name = $GLOBALS['db']->getOne("select region_name from ".$GLOBALS['ecs']->table('region')." where region_id = ".$parent_id);
    	$province_name = $GLOBALS['db']->getOne("select region_name from ".$GLOBALS['ecs']->table('region')." where region_id = ".$province_id);
    	 
    	$code = !empty($_POST['insert_code']) ? trim($_POST['insert_code']) : '';
    	$address = !empty($_POST['insert_address']) ? trim($_POST['insert_address']) : '';
    	$businesshours = !empty($_POST['insert_businesshours']) ? trim($_POST['insert_businesshours']) : '';
    	$sql = "INSERT INTO " . $ecs->table('shipping_ebuy') . " (" .
    			"region_id, parent_id, region_name, parent_name, businesshours, code, address, three_id, sf_name" .
    			") VALUES (" .
    			"'" . $province_id. "', '" . $parent_id . "', '" .$province_name . "', '" . $parent_name ."',
	           '" . addslashes($businesshours) . "','" . addslashes($code) . "', '" . addslashes($address) . "'
	           , '" . $city_id . "','" . $sf_name . "')";
    	$db->query($sql);
    	 
    	$lnk[] = array('text' => '繼續添加', 'href' => 'shipping.php?act=add_up&shipping='.$shipping_id);
    	$lnk[] = array('text' => '返回列表', 'href' => 'shipping.php?act=up_list');
    	sys_msg('新增成功', 0, $lnk);
    }elseif($shipping_id == 15)
    {
    	$sf_name = '樂淘';
    	$parent_name = $GLOBALS['db']->getOne("select region_name from ".$GLOBALS['ecs']->table('region')." where region_id = ".$parent_id);
    	$province_id =  !empty($_POST['province']) ? intval($_POST['province']) : 0;
    	$city_id =  !empty($_POST['city']) ? intval($_POST['city']) : 0;
    	 
    	$parent_name = $GLOBALS['db']->getOne("select region_name from ".$GLOBALS['ecs']->table('region')." where region_id = ".$parent_id);
    	$province_name = $GLOBALS['db']->getOne("select region_name from ".$GLOBALS['ecs']->table('region')." where region_id = ".$province_id);
    	 
    	$code = !empty($_POST['insert_code']) ? trim($_POST['insert_code']) : '';
    	$address = !empty($_POST['insert_address']) ? trim($_POST['insert_address']) : '';
    	$businesshours = !empty($_POST['insert_businesshours']) ? trim($_POST['insert_businesshours']) : '';
    	$sql = "INSERT INTO " . $ecs->table('shipping_letao') . " (" .
    			"region_id, parent_id, region_name, parent_name, businesshours, code, address, three_id, sf_name" .
    			") VALUES (" .
    			"'" . $province_id. "', '" . $parent_id . "', '" .$province_name . "', '" . $parent_name ."',
	           '" . addslashes($businesshours) . "','" . addslashes($code) . "', '" . addslashes($address) . "'
	           , '" . $city_id . "','" . $sf_name . "')";
    	$db->query($sql);
    	 
    	$lnk[] = array('text' => '繼續添加', 'href' => 'shipping.php?act=add_up&shipping='.$shipping_id);
    	$lnk[] = array('text' => '返回列表', 'href' => 'shipping.php?act=up_list');
    	sys_msg('新增成功', 0, $lnk);
    }
	
   

}


/*------------------------------------------------------ */
//-- 配送方式列表
/*------------------------------------------------------ */

if ($_REQUEST['act'] == 'list')
{
    $modules = read_modules('../includes/modules/shipping');

    for ($i = 0; $i < count($modules); $i++)
    {
        $lang_file = ROOT_PATH.'languages/' .$_CFG['lang']. '/shipping/' .$modules[$i]['code']. '.php';

        if (file_exists($lang_file))
        {
            include_once($lang_file);
        }

        /* 检查该插件是否已经安装 */
        $sql = "SELECT shipping_id, shipping_name,shipping_name_en, shipping_desc,shipping_desc_en, insure, support_cod,shipping_order FROM " .$ecs->table('shipping'). " WHERE shipping_code='" .$modules[$i]['code']. "' ORDER BY shipping_order";
        $row = $db->GetRow($sql);

        if ($row)
        {
            /* 插件已经安装了，获得名称以及描述 */
            $modules[$i]['id']      = $row['shipping_id'];
            $modules[$i]['name']    = $row['shipping_name'];
            $modules[$i]['desc']    = $row['shipping_desc'];
			if(isset($row['shipping_name_en']))
			{
				$modules[$i]['name_en']    = $row['shipping_name_en'];
			}else
			{
				$modules[$i]['name_en']    = '英文名';
			}
			
		if(isset($row['shipping_desc_en']))
		{
			$modules[$i]['desc_en']    = $row['shipping_desc_en'];
		}else
		{
			$modules[$i]['desc_en']    = '英文描述';
		}
            
            $modules[$i]['insure_fee']  = $row['insure'];
            $modules[$i]['cod']     = $row['support_cod'];
           
            $modules[$i]['shipping_order'] = $row['shipping_order'];
            $modules[$i]['install'] = 1;

            if (isset($modules[$i]['insure']) && ($modules[$i]['insure'] === false))
            {
                $modules[$i]['is_insure']  = 0;
            }
            else
            {
                $modules[$i]['is_insure']  = 1;
            }
        }
        else
        {
			
			if(isset($_LANG[$modules[$i]['code']]))
			{
				$modules[$i]['name']    = $_LANG[$modules[$i]['code']];
			}else
			{
				$modules[$i]['name']    = '';
			}
			if(isset($_LANG[$modules[$i]['desc']]))
			{
				 $modules[$i]['desc_en']    = $_LANG[$modules[$i]['desc']];
			}else
			{
				$modules[$i]['desc_en']    = '';
			}
            if(isset($_LANG[$modules[$i]['desc']]))
			{
				 $modules[$i]['desc']    = $_LANG[$modules[$i]['desc']];
			}else
			{
				$modules[$i]['desc']    = '';
			}
			
			if(isset($_LANG[$modules[$i]['code']]))
			{
				$modules[$i]['name_en']    = $_LANG[$modules[$i]['code']];
			}else
			{
				$modules[$i]['name_en']    = '';
			}
            
           
            
            $modules[$i]['insure_fee']  = empty($modules[$i]['insure'])? 0 : $modules[$i]['insure'];
            $modules[$i]['cod']     = $modules[$i]['cod'];
            $modules[$i]['install'] = 0;
        }
    }

    $smarty->assign('ur_here', $_LANG['03_shipping_list']);
    $smarty->assign('modules', $modules);
    assign_query_info();
    $smarty->display('shipping_list.htm');
}

/*------------------------------------------------------ */
//-- 安装配送方式
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'install')
{
    admin_priv('ship_manage');

    $set_modules = true;
    include_once(ROOT_PATH . 'includes/modules/shipping/' . $_GET['code'] . '.php');

    /* 检查该配送方式是否已经安装 */
    $sql = "SELECT shipping_id FROM " .$ecs->table('shipping'). " WHERE shipping_code = '$_GET[code]'";
    $id = $db->GetOne($sql);

    if ($id > 0)
    {
        /* 该配送方式已经安装过, 将该配送方式的状态设置为 enable */
        $db->query("UPDATE " .$ecs->table('shipping'). " SET enabled = 1 WHERE shipping_code = '$_GET[code]' LIMIT 1");
    }
    else
    {
        /* 该配送方式没有安装过, 将该配送方式的信息添加到数据库 */
        $insure = empty($modules[0]['insure']) ? 0 : $modules[0]['insure'];
        $sql = "INSERT INTO " . $ecs->table('shipping') . " (" .
                    "shipping_code, shipping_name,shipping_name_en, shipping_desc,shipping_desc_en, insure, support_cod, enabled, print_bg, config_lable, print_model" .
                ") VALUES (" .
                    "'" . addslashes($modules[0]['code']).
					"', '" . addslashes($_LANG[$modules[0]['code']]) . "', '" . addslashes($_LANG[$modules[0]['code']]). "', '" .
                    addslashes($_LANG[$modules[0]['desc']]) . "', '" .addslashes($_LANG[$modules[0]['desc']]) .
					"', '$insure', '" . intval($modules[0]['cod']) . "', 1, '" . addslashes($modules[0]['print_bg']) . "', '" . addslashes($modules[0]['config_lable']) . "', '" . $modules[0]['print_model'] . "')";
        $db->query($sql);
        $id = $db->insert_Id();
    }

    /* 记录管理员操作 */
    admin_log(addslashes($_LANG[$modules[0]['code']]), 'install', 'shipping');

    /* 提示信息 */
    $lnk[] = array('text' => $_LANG['add_shipping_area'], 'href' => 'shipping_area.php?act=add&shipping=' . $id);
    $lnk[] = array('text' => $_LANG['go_back'], 'href' => 'shipping.php?act=list');
    sys_msg(sprintf($_LANG['install_succeess'], $_LANG[$modules[0]['code']]), 0, $lnk);
}

/*------------------------------------------------------ */
//-- 卸载配送方式
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'uninstall')
{
    global $ecs, $_LANG;

    admin_priv('ship_manage');

    /* 获得该配送方式的ID */
    $row = $db->GetRow("SELECT shipping_id, shipping_name, print_bg FROM " .$ecs->table('shipping'). " WHERE shipping_code='$_GET[code]'");
    $shipping_id = $row['shipping_id'];
    $shipping_name = $row['shipping_name'];

    /* 删除 shipping_fee 以及 shipping 表中的数据 */
    if ($row)
    {
        $all = $db->getCol("SELECT shipping_area_id FROM " .$ecs->table('shipping_area'). " WHERE shipping_id='$shipping_id'");
        $in  = db_create_in(join(',', $all));

        $db->query("DELETE FROM " .$ecs->table('area_region'). " WHERE shipping_area_id $in");
        $db->query("DELETE FROM " .$ecs->table('shipping_area'). " WHERE shipping_id='$shipping_id'");
        $db->query("DELETE FROM " .$ecs->table('shipping'). " WHERE shipping_id='$shipping_id'");

        //删除上传的非默认快递单
        if (($row['print_bg'] != '') && (!is_print_bg_default($row['print_bg'])))
        {
            @unlink(ROOT_PATH . $row['print_bg']);
        }

        //记录管理员操作
        admin_log(addslashes($shipping_name), 'uninstall', 'shipping');

        $lnk[] = array('text' => $_LANG['go_back'], 'href'=>'shipping.php?act=list');
        sys_msg(sprintf($_LANG['uninstall_success'], $shipping_name), 0, $lnk);
    }
}

/*------------------------------------------------------ */
//-- 模板Flash编辑器
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'print_index')
{
    //检查登录权限
    admin_priv('ship_manage');

    $shipping_id = !empty($_GET['shipping']) ? intval($_GET['shipping']) : 0;

    /* 检查该插件是否已经安装 取值 */
    $sql = "SELECT * FROM " .$ecs->table('shipping'). " WHERE shipping_id = '$shipping_id' LIMIT 0,1";
    $row = $db->GetRow($sql);
    if ($row)
    {
        include_once(ROOT_PATH . 'includes/modules/shipping/' . $row['shipping_code'] . '.php');
        $row['shipping_print'] = !empty($row['shipping_print']) ? $row['shipping_print'] : '';
        $row['print_bg'] = empty($row['print_bg']) ? '' : get_site_root_url() . $row['print_bg'];
    }
    $smarty->assign('shipping', $row);
    $smarty->assign('shipping_id', $shipping_id);

    $smarty->display('print_index.htm');
}

/*------------------------------------------------------ */
//-- 模板Flash编辑器
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'recovery_default_template')
{
    /* 检查登录权限 */
    admin_priv('ship_manage');

    $shipping_id = !empty($_POST['shipping']) ? intval($_POST['shipping']) : 0;

    /* 取配送代码 */
    $sql = "SELECT shipping_code FROM " .$ecs->table('shipping'). " WHERE shipping_id = '$shipping_id'";
    $code = $db->GetOne($sql);

    $set_modules = true;
    include_once(ROOT_PATH . 'includes/modules/shipping/' . $code . '.php');

    /* 恢复默认 */
    $db->query("UPDATE " .$ecs->table('shipping'). " SET print_bg = '" . addslashes($modules[0]['print_bg']) . "',  config_lable = '" . addslashes($modules[0]['config_lable']) . "' WHERE shipping_code = '$code' LIMIT 1");

    $url = "shipping.php?act=edit_print_template&shipping=$shipping_id";
    ecs_header("Location: $url\n");
}

/*------------------------------------------------------ */
//-- 模板Flash编辑器 上传图片
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'print_upload')
{
    //检查登录权限
    admin_priv('ship_manage');

    //设置上传文件类型
    $allow_suffix = array('jpg', 'png', 'jpeg');

    $shipping_id = !empty($_POST['shipping']) ? intval($_POST['shipping']) : 0;

    //接收上传文件
    if (!empty($_FILES['bg']['name']))
    {
        if(!get_file_suffix($_FILES['bg']['name'], $allow_suffix))
        {
            echo '<script language="javascript">';
            echo 'parent.alert("' . sprintf($_LANG['js_languages']['upload_falid'], implode('，', $allow_suffix)) . '");';
            echo '</script>';
            exit;
        }

        $name = date('Ymd');
        for ($i = 0; $i < 6; $i++)
        {
            $name .= chr(mt_rand(97, 122));
        }
        $name .= '.' . end(explode('.', $_FILES['bg']['name']));
        $target = ROOT_PATH . '/images/receipt/' . $name;

        if (move_upload_file($_FILES['bg']['tmp_name'], $target))
        {
            $src = '/images/receipt/' . $name;
        }
    }

    //保存
    $sql = "UPDATE " .$ecs->table('shipping'). " SET print_bg = '$src' WHERE shipping_id = '$shipping_id'";
    $res = $db->query($sql);
    if ($res)
    {
        echo '<script language="javascript">';
        echo 'parent.call_flash("bg_add", "' . get_site_root_url() . $src . '");';
        echo '</script>';
    }
}

/*------------------------------------------------------ */
//-- 模板Flash编辑器 删除图片
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'print_del')
{
    /* 检查权限 */
    check_authz_json('ship_manage');

    $shipping_id = !empty($_GET['shipping']) ? intval($_GET['shipping']) : 0;
    $shipping_id = json_str_iconv($shipping_id);

    /* 检查该插件是否已经安装 取值 */
    $sql = "SELECT print_bg FROM " .$ecs->table('shipping'). " WHERE shipping_id = '$shipping_id' LIMIT 0,1";
    $row = $db->GetRow($sql);
    if ($row)
    {
        if (($row['print_bg'] != '') && (!is_print_bg_default($row['print_bg'])))
        {
            @unlink(ROOT_PATH . $row['print_bg']);
        }

        $sql = "UPDATE " .$ecs->table('shipping'). " SET print_bg = '' WHERE shipping_id = '$shipping_id'";
        $res = $db->query($sql);
    }
    else
    {
        make_json_error($_LANG['js_languages']['upload_del_falid']);
    }

    make_json_result($shipping_id);
}

/*------------------------------------------------------ */
//-- 编辑打印模板
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'edit_print_template')
{
    admin_priv('ship_manage');

    $shipping_id = !empty($_GET['shipping']) ? intval($_GET['shipping']) : 0;

    /* 检查该插件是否已经安装 */
    $sql = "SELECT * FROM " .$ecs->table('shipping'). " WHERE shipping_id=$shipping_id";
    $row = $db->GetRow($sql);
    if ($row)
    {
        include_once(ROOT_PATH . 'includes/modules/shipping/' . $row['shipping_code'] . '.php');
        $row['shipping_print'] = !empty($row['shipping_print']) ? $row['shipping_print'] : '';
        $row['print_model'] = empty($row['print_model']) ? 1 : $row['print_model']; //兼容以前版本

        $smarty->assign('shipping', $row);
    }
    else
    {
        $lnk[] = array('text' => $_LANG['go_back'], 'href'=>'shipping.php?act=list');
        sys_msg($_LANG['no_shipping_install'] , 0, $lnk);
    }

    $smarty->assign('ur_here', $_LANG['03_shipping_list'] .' - '. $row['shipping_name'] .' - '. $_LANG['shipping_print_template']);
    $smarty->assign('action_link', array('text' => $_LANG['03_shipping_list'], 'href' => 'shipping.php?act=list'));
    $smarty->assign('shipping_id', $shipping_id);

    assign_query_info();

    $smarty->display('shipping_template.htm');
}

/*------------------------------------------------------ */
//-- 编辑打印模板
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'do_edit_print_template')
{
    /* 检查权限 */
    admin_priv('ship_manage');

    /* 参数处理 */
    $print_model = !empty($_POST['print_model']) ? intval($_POST['print_model']) : 0;
    $shipping_id = !empty($_REQUEST['shipping']) ? intval($_REQUEST['shipping']) : 0;

    /* 处理不同模式编辑的表单 */
    if ($print_model == 2)
    {
        //所见即所得模式
        $db->query("UPDATE " . $ecs->table('shipping'). " SET config_lable = '" . $_POST['config_lable'] . "', print_model = '$print_model'  WHERE shipping_id = '$shipping_id'");
    }
    elseif ($print_model == 1)
    {
        //代码模式
        $template = !empty($_POST['shipping_print']) ? $_POST['shipping_print'] : '';

        $db->query("UPDATE " . $ecs->table('shipping'). " SET shipping_print = '" . $template . "', print_model = '$print_model' WHERE shipping_id = '$shipping_id'");
    }

    /* 记录管理员操作 */
    admin_log(addslashes($_POST['shipping_name']), 'edit', 'shipping');

    $lnk[] = array('text' => $_LANG['go_back'], 'href'=>'shipping.php?act=list');
    sys_msg($_LANG['edit_template_success'], 0, $lnk);

}

/*------------------------------------------------------ */
//-- 编辑配送方式名称
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'edit_name')
{
    /* 检查权限 */
    check_authz_json('ship_manage');

    /* 取得参数 */
    $id  = json_str_iconv(trim($_POST['id']));
    $val = json_str_iconv(trim($_POST['val']));

    /* 检查名称是否为空 */
    if (empty($val))
    {
        make_json_error($_LANG['no_shipping_name']);
    }

    /* 检查名称是否重复 */
    if (!$exc->is_only('shipping_name', $val, $id))
    {
        make_json_error($_LANG['repeat_shipping_name']);
    }

    /* 更新支付方式名称 */
    $exc->edit("shipping_name = '$val'", $id);
    make_json_result(stripcslashes($val));
}
elseif ($_REQUEST['act'] == 'edit_name_en')
{
    /* 检查权限 */
    check_authz_json('ship_manage');

    /* 取得参数 */
    $id  = json_str_iconv(trim($_POST['id']));
    $val = addslashes(json_str_iconv(trim($_POST['val'])));

    /* 检查名称是否为空 */
    if (empty($val))
    {
        make_json_error($_LANG['no_shipping_name']);
    }

    /* 检查名称是否重复 */
    if (!$exc->is_only('shipping_name_en', $val, $id))
    {
        make_json_error($_LANG['repeat_shipping_name']);
    }
	
    /* 更新支付方式名称 */
    $exc->edit("shipping_name_en = '$val'", $id);
    make_json_result(stripcslashes($val));
}
/*------------------------------------------------------ */
//-- 编辑配送方式描述
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'edit_desc')
{
    /* 检查权限 */
    check_authz_json('ship_manage');

    /* 取得参数 */
    $id = json_str_iconv(trim($_POST['id']));
    $val = addslashes(json_str_iconv(trim($_POST['val'])));

    /* 更新描述 */
    $exc->edit("shipping_desc = '$val'", $id);
    make_json_result(stripcslashes($val));
}
elseif ($_REQUEST['act'] == 'edit_desc_en')
{
    /* 检查权限 */
    check_authz_json('ship_manage');

    /* 取得参数 */
    $id = json_str_iconv(trim($_POST['id']));
    $val = addslashes(json_str_iconv(trim($_POST['val'])));

    /* 更新描述 */
    $exc->edit("shipping_desc_en = '$val'", $id);
    make_json_result(stripcslashes($val));
}
/*------------------------------------------------------ */
//-- 修改配送方式保价费
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'edit_insure')
{
    /* 检查权限 */
    check_authz_json('ship_manage');

    /* 取得参数 */
    $id = json_str_iconv(trim($_POST['id']));
    $val = json_str_iconv(trim($_POST['val']));
    if (empty($val))
    {
        $val = 0;
    }
    else
    {
        $val = make_semiangle($val); //全角转半角
        if (strpos($val, '%') === false)
        {
            $val = floatval($val);
        }
        else
        {
            $val = floatval($val) . '%';
        }
    }

    /* 检查该插件是否支持保价 */
    $set_modules = true;
    include_once(ROOT_PATH . 'includes/modules/shipping/' .$id. '.php');
    if (isset($modules[0]['insure']) && $modules[0]['insure'] === false)
    {
        make_json_error($_LANG['not_support_insure']);
    }

    /* 更新保价费用 */
    $exc->edit("insure = '$val'", $id);
    make_json_result(stripcslashes($val));
}
elseif($_REQUEST['act'] == 'shipping_priv')
{
    check_authz_json('ship_manage');

    make_json_result('');
}
/*------------------------------------------------------ */
//-- 修改配送方式排序
/*------------------------------------------------------ */

elseif ($_REQUEST['act'] == 'edit_order')
{
    /* 检查权限 */
    check_authz_json('ship_manage');

    /* 取得参数 */
    $code = json_str_iconv(trim($_POST['id']));
    $order = intval($_POST['val']);

    /* 更新排序 */
    $exc->edit("shipping_order = '$order'", $code);
    make_json_result(stripcslashes($order));
}

/*------------------------------------------------------ */
//-- 放入回收站
/*------------------------------------------------------ */
elseif ($_REQUEST['act'] == 'remove')
{
    $id = intval($_REQUEST['id']);

    /* 检查权限 */
    check_authz_json('remove_back');

    $sql = "UPDATE ".$ecs->table('shipping_sf')." SET is_state=1 WHERE id='".$id."'";

    if ($GLOBALS['db']->query($sql))
    {
        clear_cache_files();       

        admin_log(addslashes('順豐自取地址id为'.$id), 'trash', ''); // 记录日志

        $url = 'shipping.php?act=query&' . str_replace('act=remove', '', $_SERVER['QUERY_STRING'].'&shipping=5');

        ecs_header("Location: $url\n");
        exit;
    }
}

/*------------------------------------------------------ */
//-- 自取点列表
/*------------------------------------------------------ */
if ($_REQUEST['act'] == 'query')
{
    $shipping_id = !empty($_GET['shipping']) ? intval($_GET['shipping']) : 0;

    $sql="select s.*,r.region_name as name from ".$ecs->table('shipping_sf')." as s, ".$ecs->table('region')."as r where r.region_id = s.region_id and s.is_state !='1' order by s.parent_id,s.region_id";

    $res = $db->getAll($sql);

    $smarty->assign('list',      $res);

    assign_query_info();
    $tpl = 'shipping_up_list.htm';

        make_json_result($smarty->fetch($tpl), '','');
}

/**
 * 获取站点根目录网址
 *
 * @access  private
 * @return  Bool
 */
function get_site_root_url()
{
    return 'http://' . $_SERVER['HTTP_HOST'] . str_replace('/' . ADMIN_PATH . '/shipping.php', '', PHP_SELF);

}

/**
 * 判断是否为默认安装快递单背景图片
 *
 * @param   string      $print_bg      快递单背景图片路径名
 * @access  private
 *
 * @return  Bool
 */
function is_print_bg_default($print_bg)
{
    $_bg = basename($print_bg);

    $_bg_array = explode('.', $_bg);

    if (count($_bg_array) != 2)
    {
        return false;
    }

    if (strpos('|' . $_bg_array[0], 'dly_') != 1)
    {
        return false;
    }

    $_bg_array[0] = ltrim($_bg_array[0], 'dly_');
    $list = explode('|', SHIP_LIST);

    if (in_array($_bg_array[0], $list))
    {
        return true;
    }

    return false;
}
// 基础采集 wuxurong
function curl_main($url, $head = 1) {
	$curl = curl_init ();
	// 设置你需要抓取的URL
	curl_setopt ( $curl, CURLOPT_URL, $url );
	// 设置header
	curl_setopt ( $curl, CURLOPT_HEADER, $head );
	// 设置cURL 参数，要求结果保存到字符串中还是输出到屏幕上。
	curl_setopt ( $curl, CURLOPT_RETURNTRANSFER, 1 );
	// 禁用后cURL将终止从服务端进行验证。使用CURLOPT_CAINFO选项设置证书使用CURLOPT_CAPATH选项设置证书目录 如果CURLOPT_SSL_VERIFYPEER(默认值为2)被启用，CURLOPT_SSL_VERIFYHOST需要被设置成TRUE否则设置为FALSE。
	curl_setopt ( $curl, CURLOPT_SSL_VERIFYPEER, false );
	// 1 检查服务器SSL证书中是否存在一个公用名(common name)。译者注：公用名(Common Name)一般来讲就是填写你将要申请SSL证书的域名 (domain)或子域名(sub domain)。2 检查公用名是否存在，并且是否与提供的主机名匹配。
	curl_setopt ( $curl, CURLOPT_SSL_VERIFYHOST, false );
	// 模拟浏览器
	curl_setopt ( $curl, CURLOPT_USERAGENT, "Mozilla/4.0 (compatible; MSIE 6.0; Windows NT 5.1; SV1; .NET CLR 1.1.4322; .NET CLR 2.0.50727)" );
	// 运行cURL，请求网页
	$data = curl_exec ( $curl );
	// 关闭URL请求
	curl_close ( $curl );
	// 显示获得的数据
	return $data;
}
?>