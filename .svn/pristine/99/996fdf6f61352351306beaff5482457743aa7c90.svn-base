$(function(){		
	//设计案例切换
	$('.title-list li').click(function(){
		var liindex = $('.title-list li').index(this);
		$(this).addClass('on').siblings().removeClass('on');
		//alert("123");
		$('.product-wrap div.product').eq(liindex).fadeIn(0).siblings('div.product').hide();
		var liWidth = $('.title-list li').width();
		$('.case .title-list p').stop(false,true).animate({'left' : liindex * liWidth + 'px'},300);
	});
	
	//设计案例hover效果
	$('.product-wrap .product li').hover(function(){
		$(this).css("border-color","none");
		$(this).find('p > a').css('color','none');
	},function(){
		$(this).css("border-color","#fafafa");
		$(this).find('p > a').css('color','none');
	});
	});


