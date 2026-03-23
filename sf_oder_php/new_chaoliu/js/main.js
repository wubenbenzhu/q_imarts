var cover_list,cover_item=0,is_click_pagination=false;
function openModal(modal){
  if($('body').height() > $(window).height()){
    $('html').addClass('fix-rollbar');
  }
  $('html').addClass('modal-open');
  modal.addClass('show');
  window.instgrm.Embeds.process();  
}

function closeModal(){
  $('html').removeAttr('class');
  $('.mask-modal').removeClass('show');
}

//页标切换图片
$('body').on('click','.pagination-item',function(){
	is_click_pagination = true;
	cover_item = $(this).index();
	$(this).closest('.cover').find('.pagination .pagination-item').removeClass('active');
  $(this).closest('.cover').find('.pagination .pagination-item').eq(cover_item).addClass('active');
	$(this).closest('.cover').attr('style',$(this).closest('.cover').find('.item').eq(cover_item).attr('style'));
})


//点击关闭按钮关闭弹出框
$('body').on('click','.mask-modal .icon-close',function(){
  closeModal();
})




$(document).ready(function() {
	$('.activity-dropdmenu a').each(function(){
		var now_arr = $(this).html().trim().split('');
		var now_str = "";
		for(var i = 0;i<now_arr.length;i++){
			now_str += "<span>"+now_arr[i]+"</span>"
		}
		$(this).html(now_str);
	})
	//添加滑动按钮
	$('body').append('<div class="scrollTop"><i class="iconfont icon-up"></i></div>');
	$('body').on('click','.scrollTop',function(){
		window.scrollTo(0,0);
	})
  $(window).scroll(function() {
    if(document.body.clientWidth > 767){
      var header_height = $('header .header').height();
      var navbar_height = $('.nav-bar')[0].offsetHeight;
      var scroll_top=$(window).scrollTop();
      if(scroll_top <= 0){
      	$('.scrollTop').fadeOut()
      }else{
      	$('.scrollTop').fadeIn()
      }
      if(scroll_top > header_height){
        $('.nav-bar').css({
          'position' : 'fixed',
          'top': 0+'px'
        })
        $('header').css('padding-bottom',navbar_height+'px');
        if($('.fixed-sort-box').length > 0){
			scroll_top = scroll_top-200;
          $('.fixed-sort-box').css({
            'top': scroll_top +'px'
          })
        }
        
      }else{
        $('.nav-bar').removeAttr('style');
        $('header').removeAttr('style');
        $('.fixed-sort-box').removeAttr('style');
      }
      
      
      if($('#right-activity').length > 0){
        var r_activity = $('#right-activity')[0].offsetTop;
        if(scroll_top > r_activity-20){
          $('#right-activity .right-content .title').css({
            'top': scroll_top-r_activity+31 +'px',
            'position' : 'absolute',
            'z-index' : '5'
          })
          $('#right-activity .right-content').css({
            'padding-top' : $('#right-activity .right-content .title').height()+'px'
          })
        }else{
          $('#right-activity .right-content .title').removeAttr('style');
          $('#right-activity .right-content').removeAttr('style');
        }
      }
    }
    
  });
  
})


$('html').on('click',function(e){
    if(e.target.parentElement.className.indexOf('item') < 0){      
      $('#product-list .item').removeClass('active')
    }
    
  })
$("body").on("touchend", "#product-list .item", function () {
	$(this).addClass('active');
})

/*
$("body").on("click", ".nav li", function (e) {
	if(!$(this).hasClass('search')){
		e.stopPropagation();
	}
	$(this).closest('ul').find('li').removeClass('active');
	$(this).addClass('active');
	
})
$("body").on("click", ".nav .title", function (e) {
	e.stopPropagation();
	$(this).closest('.dropmenu').find('.title').removeClass('active');
	$(this).addClass('active');
	
})
*/

/*
$('header').on('mouseover','.icon-search',function(){
  $(this).closest('li').find('.dropmenu').toggleClass('show');
})
$('header').on('mouseleave','li.search',function(e){
	
  if(e.relatedTarget != null){
  	
  	$(this).closest('li').find('.dropmenu').removeClass('show');
  }else{
  	
  }
  
})*/

$(document).on('click','.search-img',function(){
    var thisId = $(this).attr('id');
    $(".frame_class").hide();
    $("#"+thisId+"_frame").show();
   
    openModal($('.search-modal'));
})


$(document).on('click','#search-form .icon-search',function(){
	
	var form = document.getElementById('search-form');
			var keyword = document.getElementById('keyword');
			if(keyword == ''){
                return false;
			}
			form.submit();
})