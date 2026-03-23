$(document).ready(function(){
  $('html').on('click',function(e){
    if(e.target.parentElement.className.indexOf('select-box') < 0){      
      $('.select-box').removeClass('show')
    }
  })
  $('html').on('click','.select-box',function(){
    $('.select-box').removeClass('show');
    $(this).addClass('show');
  })
  
})