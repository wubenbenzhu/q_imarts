
<script type="text/javascript">

function setCookie(name, value, days) {
  const expires = new Date();
  expires.setTime(expires.getTime() + days * 24 * 60 * 60 * 1000);
  document.cookie = `${name}=${value};expires=${expires.toUTCString()};path=/;SameSite=Lax`;
}

function getCookie(name) {
  return document.cookie
    .split('; ')
    .find(row => row.startsWith(`${name}=`))
    ?.split('=')[1];
}

// 2. 生成或获取 eventID
const userId = 'user_'+<?php echo $this->_var['fb_user']; ?>; // 实际应从业务系统获取
let eventID = getCookie('fb_event_id');

if (!eventID) {
  // 首次生成 eventID 并存储
  eventID = `EVENT_${userId}_${Date.now()}_${Math.random().toString(36).substr(2, 9)}`;
  
  setCookie('fb_event_id', eventID, 7);
}


!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window,document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('set', 'autoConfig', 'false', '660487231411704');
 fbq('init', '660487231411704'); 

</script>
