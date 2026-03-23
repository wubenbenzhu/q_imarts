//左側菜單開啟
function openMainMenu() {
	$("#half-page-left").removeClass('close-left').addClass('open-left');
	$(".half-page-background").fadeIn();
}
//左側菜單關閉
function closeMainMenu() {
	$("#half-page-left").removeClass('open-left').addClass('close-left');
	$(".half-page-background").fadeOut();
}
//右侧筛选開啟
function openFilterMenu() {
	$("#half-page-right").removeClass('close-right').addClass('open-right');
	$(".half-page-background").fadeIn();
}
//右侧筛选關閉
function closeFilterMenu() {
	$("#half-page-right").removeClass('open-right').addClass('close-right');
	$(".half-page-background").fadeOut();
}
//点击遮罩层
function closeHalfPage(){
	if($(".half-page-container").hasClass("open-left")){
		$(".half-page-container").removeClass('open-left').addClass('close-left');
	}else{
		$(".half-page-container").removeClass('open-right').addClass('close-right');
	}
	$(".half-page-background").fadeOut();
}
//用護菜單
function toggleAccount() {
	$(".my-account-menu").fadeToggle("fast");
}
//搜索層開啟
function openSearchForm() {
	$(".hsearch").slideDown();
}
//搜索層關閉
function closeSearchForm() {
	$(".hsearch").fadeOut("fast");
}
//選擇優惠活動展开
 function shoppActiveToggle(){
	$(".shopp_car_active").slideToggle();
	$(".active_alert").toggle();
	$(".activeBtn").toggleClass('open')
} 


//滚动时置顶菜单的伸缩
//$(window).data('scrollVal', {
//	scrollT: $(this).scrollTop()
//}).scroll(function() {
//	var sT = $(this).scrollTop();
//	var data = $(this).data('scrollVal');
//	//console.log(sT - data.scrollT);
//	if(sT - data.scrollT < 0) {
//		$(".layout-nav").slideDown("fast");
//		//console.log('up');
//	} else {
//		$(".layout-nav").slideUp("fast");
//		//console.log('down');
//	}
//	$(this).data('scrollVal', {
//		scrollT: sT
//	});
//})



	
	//购物车数量加减
	function changeNum(obj,num)
	{
		var input = $(obj).parent().siblings('input[type="number"]');
		
		input.val(input.val()- 0 + num);
		if(input.val()==0){
			input.val(1);
		}
		
	}
	
	//
	setInterval("showright()",2000);
	$(window).scroll(function(){
		$(".question-service").addClass("hideright");
		//setInterval("showright()",1500);
	});
	function showright(){
		$(".question-service").removeClass("hideright");
	}
	


$(document).ready(function() {
	//商品类目菜单展开
	$(".menu-link-switch").click(function() {
		$(this).toggleClass('open')
		$(this).next(".child-menu-ul").slideToggle();
	})

	$(".sku-bar li.default").click(function() {
		$(this).siblings().removeClass('current').addClass('default');
		$(this).removeClass('default').addClass('current');
	})
	
	//列表显示样式切换
	var styleNum = 1;
	$(".switchBtn").click(function(){
		var cabinetBox = $("div[class^='col-'].cabinet-list");
		var btnIcon = $(".switchBtn").children(".icon");
		if(styleNum==1){
			cabinetBox.each(function(){
				$(this).attr("class","col-6 cabinet-list");	
			})
			btnIcon.attr("class","icon icon-grid2")		
			styleNum++;
		}else if(styleNum==2){
			cabinetBox.each(function(){
				$(this).attr("class","col-12 cabinet-list");
			})
			btnIcon.attr("class","icon icon-controller-stop")			
			styleNum++
		}else if(styleNum==3){
			cabinetBox.each(function(){
				$(this).attr("class","col-12 cabinet-list").addClass("blind-li");
			})
			btnIcon.attr("class","icon icon-list2")
			styleNum++
		}else if(styleNum==4){
			cabinetBox.each(function(){
				$(this).attr("class","col-4 cabinet-list");
			})
			btnIcon.attr("class","icon icon-dial-pad")		
			styleNum=1
		}
	})
});
