
$(document).ready(function() {
  //轮播图
  if($('.banner-box .swiper-slide').length >0){
  	var banner = new Swiper('.banner-box .swiper-container', {
	    speed: 400,
	    autoHeight: true,
	    slidesPerView: 'auto',
	    centeredSlides: true,
	    autoplay: {
	      delay: 3000
	    },
	    loop: true,
	    pagination: {
	      el: '.swiper-pagination',
	      type: 'custom',
	    }
	  });
	  
	  banner.on('slideChangeTransitionEnd', function() {
	    $('.banner-box .swiper-pagination span').removeClass('active');
	    $('.banner-box .swiper-pagination span').eq(banner.realIndex).addClass('active');
	  })
	  $('.banner-box .swiper-pagination span').on('click', function() {
	    banner.slideTo($(this).index());
	  })
  }
  

	//其他轮播图
	if($('.order-ad-banner .swiper-slide').length >0){
	  var order_banner = new Swiper('.order-ad-banner .swiper-container', {
	    speed: 400,
	    autoHeight: true,
	    slidesPerView: 'auto',
	    centeredSlides: true,
	    autoplay: {
	      delay: 3000
	    },
	    loop: true,
	    navigation: {
	      nextEl: '.next-btn',
	      prevEl: '.prev-btn',
	      disabledClass: 'hidden',
	    }
	   
	  });
  }
 
  //组合活动轮播
  if($('.activity-group-box .swiper-slide').length >0){
	  var activity_group = new Swiper('.activity-group-box .swiper-container', {
	    speed: 400,
	    autoHeight: true,
	    slidesPerView: 'auto',
	    centeredSlides: true,
	    autoplay: {
	      delay: 3000
	    },
	    navigation: {
	      nextEl: '.next-btn',
	      prevEl: '.prev-btn',
	      disabledClass: 'hidden',
	    }
	   
	  });
  }
  
  //普通广告位轮播
  if($('.normal-ad .box-w33').length >0){
	  var normal_ad = new Swiper('.normal-ad .swiper-container',{
	    slideClass: 'box-w33',
	    slidesPerView: 3,
	    spaceBetween: 0,
	    autoplay: {
	      delay: 4000
	    },
	    navigation: {
	      nextEl: '.next-btn',
	      prevEl: '.prev-btn',
	      disabledClass: 'hidden',
	    }
	  });
  }

  //facebook广告位轮播
  if($('.facebook-ad .box-w50').length >0){
	  var facebook_ad = new Swiper('.facebook-ad .swiper-container',{
	    slideClass: 'box-w50',
	    slidesPerView: 2,
	    spaceBetween: 0,
	    autoplay: {
	      delay: 4000
	    },
	    navigation: {
	      nextEl: '.next-btn',
	      prevEl: '.prev-btn',
	      disabledClass: 'hidden',
	    }
	  });
  }

  //新品介绍轮播
  if($('.new-product-list .box-w25').length >0){
	  var new_product = new Swiper('.new-product-list .swiper-container',{
	    slideClass: 'box-w25',
	    autoHeight: true,
	    slidesPerView: 4,
	    spaceBetween: 0,
	    autoplay: {
	      delay: 4000
	    },
	    navigation: {
	      nextEl: '.next-btn',
	      prevEl: '.prev-btn',
	      disabledClass: 'hidden',
	    }
	  });
  }
  
    //銷售排行轮播
  if($('.sale-list .box-w25').length >0){
	  var new_product = new Swiper('.sale-list .swiper-container',{
	    slideClass: 'box-w25',
	    autoHeight: true,
	    slidesPerView: 4,
	    spaceBetween: 0,
	    autoplay: {
	      delay: 5000
	    },
	    navigation: {
	      nextEl: '.next-btn',
	      prevEl: '.prev-btn',
	      disabledClass: 'hidden',
	    }
	  });
  }

  //分享轮播
  if($('.like-share-list .box-w25').length >0){
	  var like_share = new Swiper('.like-share-list .swiper-container',{
	    slideClass: 'box-w25',
	    slidesPerView: 4,
	    spaceBetween: 0,
	    navigation: {
	      nextEl: '.next-btn',
	      prevEl: '.prev-btn',
	      disabledClass: 'hidden',
	    }
	  });
  }

  //facebook文章轮播
  if($('.facebook-article-list .box-w25').length >0){
	  var facebook_article = new Swiper('.facebook-article-list .swiper-container',{
	    slideClass: 'box-w25',
	    slidesPerView: 4,
	    spaceBetween: 0,
	    pagination: {
	      el: '.swiper-pagination',
	      type: 'bullets',
	    },
	    navigation: {
	      nextEl: '.next-btn',
	      prevEl: '.prev-btn',
	      disabledClass: 'hidden',
	    }
	  });
  }
  
  
  //关闭弹出框
  $('.mask-modal').click(function(e){
    if(e.target.className.indexOf('mask-modal') >= 0){
      closeModal();
    }
  })
  
  //产品换图
  $('body').on('click','.thumbnail-box',function(){
    $(this).closest('.thumbnail-list').find('.thumbnail-box').removeClass('active');
    $(this).addClass('active');
    $(this).closest('.img-list').find('.cover').attr('style',$(this).attr('style'));
    
  })
  
  //产品规格切换
  $('body').on('click','.type-list span',function(){
    if($(this).hasClass('active')){
      $(this).removeClass('active');
    }else if(!$(this).hasClass('disable')){
      $(this).closest('.type-list').find('span').removeClass('active');
      $(this).addClass('active');
    }
    
    
  })
  
  
})
