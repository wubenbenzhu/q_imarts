function openModal(modal){
  $('html').addClass('modal-open');
  modal.addClass('show');
}
function closeModal(){
  $('html').removeAttr('class');
  $('.mask-modal').removeClass('show');
}

$(document).ready(function() {
  //关闭弹出框
  $('.mask-modal').click(function(e){
    if(e.target.className.indexOf('mask-modal') >= 0){
      closeModal();
    }
  })
  $('.mask-modal .icon-close').click(function(e){
  	closeModal();
  })
  
  
  
  //产品换图
  $('body').on('click','.thumbnail-box',function(){
    $(this).closest('.thumbnail-list').find('.thumbnail-box').removeClass('active');
    $(this).addClass('active');
    $(this).closest('.img-list').find('.cover').attr('style',$(this).attr('style'));
    
  })

  //手机菜单
  var slideout = new Slideout({
    'panel': document.querySelector('.main-wrapper'),
    'menu': document.querySelector('.mobile-menu'),
    'padding': 200,
    'touch' : true
  });
  slideout.disableTouch();
  $('.mobile-header .icon-menu').on('click',function(){
												 
    slideout.toggle();
  })
  //头部固定，并且跟着手机菜单打开而移动
  var fixed = document.querySelector('.mobile-header');
  slideout.on('translate', function(translated) {
    fixed.style.transform = 'translateX(' + translated + 'px)';
  });
  
  slideout.on('beforeopen', function () {
    fixed.style.transition = 'transform 300ms ease';
    fixed.style.transform = 'translateX(200px)';
  });
  
  slideout.on('beforeclose', function () {
    fixed.style.transition = 'transform 300ms ease';
    fixed.style.transform = 'translateX(0px)';
  });
  
  slideout.on('open', function () {
    slideout.enableTouch();
    fixed.style.transition = '';
    
  });
  
  slideout.on('close', function () {
    slideout.disableTouch();
    fixed.style.transition = '';
  });
  
  
  //手机菜单下拉
  $('.mobile-sort .item').on('click',function(e){
    e.stopPropagation();
    if($(this).hasClass('active')){
    	$(this).removeClass('active');
    }else{
    	$(this).parent().find('.item').removeClass('active')
    	$(this).addClass('active');
    }
    
  })
  
  //地址下拉
  $('.mobile-header .address').on('click',function(e){
    $(this).toggleClass('active');
  })
  
  //点击其他地方关闭
  $(document).click(function(e){
    if($(e.target).closest(".menu.address").length <=0){
        $('.menu.address').removeClass('active');
    }
    if($(e.target).closest(".sort-type-modal").length <=0 && $(".sort-type-modal").hasClass('show')&&!$(e.target).hasClass('show-type')){
      	$(".sort-type-modal").removeClass('show');
      	$(".show-type").removeClass('active');
    }
  })
  
  
  $('.main-wrapper').append('<div class="scrollTop"><i class="iconfont icon-up"></i></div>');
	$(document).on('click','.scrollTop',function(){
		$('.main-wrapper').scrollTop('0');
	})
  $('.main-wrapper').scroll(function() {
  	var scroll_top=$('.main-wrapper').scrollTop();
  	if(scroll_top > 0){
  		$('.scrollTop').fadeIn();
  	}else{
  		$('.scrollTop').fadeOut();
  	}
  })
  
})


//手机禁止縮放
document.addEventListener('touchstart',function (event) {  
    if(event.touches.length>1){  
        event.preventDefault();  
    }  
})  
var lastTouchEnd=0;  
document.addEventListener('touchend',function (event) {  
    var now=(new Date()).getTime();  
    if(now-lastTouchEnd<=300){  
        event.preventDefault();  
    }  
    lastTouchEnd=now;  
},false)  