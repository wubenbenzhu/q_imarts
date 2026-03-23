// JavaScript Document
// JavaScript Document

 $(function(){
        $(".code_close").click(function(){
		   $(".code").hide(0);
        })
    })
	
	
 $(function(){
        $(".code_close").click(function(){
		   $(".code").hide(0);
        })
		
		$(".sousuo_button").click(function(){
		   $(".search1").show(0);
		
		  //alert("12312");
        })
		$(".close_button").click(function(){
		   $(".search1").hide(0);
		  //alert("12312");
        })
		
		$(".shuaixuan_btn").click(function(){//点击按钮
			
			if($(".prduct_screen").is(':hidden')){//如果当前隐藏
				$('.prduct_screen').show();//显示DIV
				$('#down').hide();
					$('#up').show();
				}
				else{//否则
					$('.prduct_screen').hide();//就隐藏div
					$('#down').show();
					$('#up').hide();
				}
		    //alert("12312");
        })
		
    })	
 $(function(){
	 
	

		
		
	  $(".activities_title_right_on").click(function(){
		   $(".ac_div").show();
		   $(".activities_title_right_on").hide();
		   $(".activities_title_right_off").show();
		   //alert("12312");
       })
	   
	   $(".activities_title_right_off").click(function(){
		   $(".ac_div").hide();
		   $(".activities_title_right_off").hide();
		   $(".activities_title_right_on").show();
		   //alert("12312");
       })


		

    })
	
	
	
	