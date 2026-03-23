<?php
//http://13.75.95.147/webposApi/api/User/SaveUserBonusImg?bonus_id_str=1,2,3
//bonus_id_str   ==  ecs_user_bonus  id
$code =  mb_convert_encoding(mbMySubstr('你好啊',0,60), 'big5','gbk');
echo $code;
?>


