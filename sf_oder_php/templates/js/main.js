function openModal(modal) {
	$('html').addClass('modal-open');
	modal.addClass('show');
}

function closeModal() {
	$('html').removeAttr('class');
	$('.mask-modal').removeClass('show');
}

$(document).ready(function() {
	//关闭弹出框
	$(document).on('click', '.mask-modal', function(e) {
		if(e.target.className.indexOf('mask-modal') >= 0) {
			closeModal();
		}
	})
	$(document).on('click', '.mask-modal .icon-close', function(e) {
		closeModal();
	})

	//产品换图
	$('body').on('click', '.thumbnail-box', function() {
		$(this).closest('.thumbnail-list').find('.thumbnail-box').removeClass('active');
		$(this).addClass('active');
		$(this).closest('.img-list').find('.cover').attr('style', $(this).attr('style'));

	})

	//手机菜单
	var slideout = new Slideout({
		'panel': document.querySelector('.main-wrapper'),
		'menu': document.querySelector('.mobile-menu'),
		'padding': 270,
		'touch': true
	});
	slideout.disableTouch();
	$(document).on('click', '.mobile-header .icon-menu', function() {
																  
		slideout.toggle();
	})
	$(document).on('touchend', '.activity-page-more .name', function() {
		slideout.toggle();
		$('.mobile-menu .item').removeClass('active');
		$('.menu-activity').addClass('active')
	})
	//头部固定，并且跟着手机菜单打开而移动
	var fixed = document.querySelector('.mobile-header');
	slideout.on('translate', function(translated) {
		fixed.style.transform = 'translateX(' + translated + 'px)';
	});

	slideout.on('beforeopen', function() {
									   $(".top_serch_container").hide();	
		fixed.style.transition = 'transform 300ms ease';
		fixed.style.transform = 'translateX(270px)';
	});

	slideout.on('beforeclose', function() {
		fixed.style.transition = 'transform 300ms ease';
		fixed.style.transform = 'translateX(0px)';
	});

	slideout.on('open', function() {
					
		slideout.enableTouch();
		fixed.style.transition = '';

	});

	slideout.on('close', function() {
		$(".top_serch_container").show();	
		slideout.disableTouch();
		fixed.style.transition = '';
	});

	//手机菜单下拉
	$(document).on('click', '.mobile-sort .item', function(e) {
		e.stopPropagation();
		if($(this).hasClass('active')) {
			$(this).removeClass('active');
		} else {
			$(this).parent().find('.item').removeClass('active')
			$(this).addClass('active');
		}

	})

	//地址下拉
	$(document).on('click', '.mobile-header .address', function(e) {
		$(this).toggleClass('active');
	})

	//点击其他地方关闭
	$(document).click(function(e) {
		if($(e.target).closest(".menu.address").length <= 0) {
			$('.menu.address').removeClass('active');
		}
		if($(e.target).closest(".sort-type-modal").length <= 0 && $(".sort-type-modal").hasClass('show') && !$(e.target).hasClass('show-type')) {
			$(".sort-type-modal").removeClass('show');
			$(".show-type").removeClass('active');
		}
	})

	$('.main-wrapper').append('<div class="scrollTop"><i class="iconfont icon-up"></i></div>');
	$(document).on('click', '.scrollTop', function() {
		$('.slideout-mask').scrollTop('0');
	})
	$('.slideout-mask').scroll(function() {
		var scroll_top = $('.slideout-mask').scrollTop();
		sessionStorage.setItem('sheight', scroll_top);
		if(scroll_top > 0) {
			if(!$('.scrollTop').is(':visible')) {
				$('.scrollTop').fadeIn();
			}
		} else {
			if($('.scrollTop').is(':visible')) {
				$('.scrollTop').fadeOut();
			}

		}
	})
	
	//弹出订单搜索框
  $(document).on('click','.showSearchModal',function(){
    slideout.toggle();
    var tid = $(this).attr('data-id');
    $('.index-order .tab-nav .item').removeClass('active');
		$('.index-order .tab-nav').find('[data-id='+tid+']').addClass('active');
		$('.index-order .tab-box').removeClass('active');
		$(tid).addClass('active');
    $(".search-modal").addClass("show");
    $(".scrollTop").hide();
  })
  
  $(document).on('click','.search-modal .icon-close',function(){
    $(".search-modal").removeClass("show");
  })
  
  
  $(document).on('touchend', '.index-order .tab-nav .item', function() {
		var tid = $(this).attr('data-id');
		if(!$(this).hasClass('active')) {
			$('.index-order .tab-nav .item').removeClass('active');
			$(this).addClass('active');
			$('.index-order .tab-box').removeClass('active');
			$(tid).addClass('active');
		}

	})


})


//手机禁止縮放
document.addEventListener('touchstart', function(event) {
	if(event.touches.length > 1) {
		event.preventDefault();
	}
})
var lastTouchEnd = 0;
document.addEventListener('touchend', function(event) {
	var now = (new Date()).getTime();
	if(now - lastTouchEnd <= 300) {
		event.preventDefault();
	}
	lastTouchEnd = now;
}, false)