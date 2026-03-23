<!-- $Id: goods_info.htm 17126 2010-04-23 10:30:26Z liuhui $ -->
<?php  echo $this->fetch("pageheader.htm"); ?>

<script type="text/javascript" src="/../js/utils.js"></script>
<script type="text/javascript" src="/admin/js/listtable.js"></script>
<script type="text/javascript" src="/admin/js/selectzone.js"></script>
<script type="text/javascript" src="/admin/js/colorselector.js"></script>


<script type="text/javascript" src="../js/calendar.php?lang=<?php echo $this->_var['cfg_lang']; ?>"></script>
<link href="../js/calendar/calendar.css" rel="stylesheet" type="text/css" />

<?php if ($this->_var['warning']): ?>
<ul style="padding:0; margin: 0; list-style-type:none; color: #CC0000;">
  <li style="border: 1px solid #CC0000; background: #FFFFCC; padding: 10px; margin-bottom: 5px;" ><?php echo $this->_var['warning']; ?></li>
</ul>
<?php endif; ?>

<!-- start goods form -->
<div class="tab-div">
    <!-- tab bar -->
    <div id="tabbar-div">
      <p>
        <span class="tab-front" id="general-tab"><?php echo $this->_var['lang']['tab_general']; ?></span>
        <span class="tab-back" id="detail-tab"><?php echo $this->_var['lang']['tab_detail']; ?></span>
        <span class="tab-back" id="detailen-tab">英文描述</span>
        <span class="tab-back" id="mix-tab"><?php echo $this->_var['lang']['tab_mix']; ?></span>
        <?php if ($this->_var['goods_type_list']): ?>
        <span class="tab-back" id="properties-tab"><?php echo $this->_var['lang']['tab_properties']; ?></span>
        <span class="tab-back" id="properties_search-tab" style="display:none">商品屬性搜索</span>
		<span class="tab-back" id="properties_shuru-tab" style="display:none" >商品屬性客戶錄入</span>
        <?php endif; ?>
        <span class="tab-back" id="gallery-tab"><?php echo $this->_var['lang']['tab_gallery']; ?></span>
        <span class="tab-back" id="video-tab">视频地址</span>
        <span class="tab-back" id="linkgoods-tab"><?php echo $this->_var['lang']['tab_linkgoods']; ?></span>
        <?php if ($this->_var['code'] == ''): ?>
        <span class="tab-back" id="groupgoods-tab"><?php echo $this->_var['lang']['tab_groupgoods']; ?></span>
        <?php endif; ?>
        <span class="tab-back" id="article-tab"><?php echo $this->_var['lang']['tab_article']; ?></span>
       
      </p>
    </div>

    <!-- tab body -->
    <div id="tabbody-div">
      <form enctype="multipart/form-data" action="" method="post" name="theForm" >
        <!-- 鏈€澶ф枃浠堕檺鍒 -->
        <input type="hidden" name="MAX_FILE_SIZE" value="2097152" />
        
        <!-- 閫氱敤淇℃伅 -->
        
        <table width="90%" id="general-table" align="center">
          <tr>
            <td class="label"><?php echo $this->_var['lang']['lab_goods_name']; ?></td>
            <td><input type="text" name="goods_name" value="<?php echo htmlspecialchars($this->_var['goods']['goods_name']); ?>" style="float:left;color:<?php echo $this->_var['goods_name_color']; ?>;" size="30" /><div style="background-color:<?php echo $this->_var['goods_name_color']; ?>;float:left;margin-left:2px;" id="font_color" onclick="ColorSelecter.Show(this);"><img src="images/color_selecter.gif" style="margin-top:-1px;" /></div><input type="hidden" id="goods_name_color" name="goods_name_color" value="<?php echo $this->_var['goods_name_color']; ?>" />&nbsp;
            <select name="goods_name_style">
              <option value=""><?php echo $this->_var['lang']['select_font']; ?></option>
              <?php echo $this->html_options(array('options'=>$this->_var['lang']['font_styles'],'selected'=>$this->_var['goods_name_style'])); ?>
            </select>
            <?php echo $this->_var['lang']['require_field']; ?></td>
          </tr>
          <tr>
            <td class="label">商品英文名稱:</td>
            <td><input type="text" name="goods_name_en" id="goods_name_en" value="<?php echo htmlspecialchars($this->_var['goods']['goods_name_en']); ?>" size="30" /></td>
          </tr>
          <tr>
            <td class="label">
            <a href="javascript:showNotice('noticeGoodsSN');" title="<?php echo $this->_var['lang']['form_notice']; ?>"><img src="images/notice.gif" width="16" height="16" border="0" alt="<?php echo $this->_var['lang']['form_notice']; ?>"></a> <?php echo $this->_var['lang']['lab_goods_sn']; ?> </td>
            <td><input type="text" name="goods_sn" value="<?php echo htmlspecialchars($this->_var['goods']['goods_sn']); ?>" size="20" onblur="checkGoodsSn(this.value,'<?php echo $this->_var['goods']['goods_id']; ?>')" /><span id="goods_sn_notice"></span><br />
            <span class="notice-span" <?php if ($this->_var['help_open']): ?>style="display:block" <?php else: ?> style="display:none" <?php endif; ?> id="noticeGoodsSN"><?php echo $this->_var['lang']['notice_goods_sn']; ?></span></td>
          </tr>
          <tr>
            <td class="label"><?php echo $this->_var['lang']['lab_goods_cat']; ?></td>
            <td><select name="cat_id" onchange="hideCatDiv()" ><option value="0"><?php echo $this->_var['lang']['select_please']; ?></option><?php echo $this->_var['cat_list']; ?></select>
              <?php if ($this->_var['is_add']): ?>
              <a href="javascript:void(0)" onclick="rapidCatAdd()" title="<?php echo $this->_var['lang']['rapid_add_cat']; ?>" class="special"><?php echo $this->_var['lang']['rapid_add_cat']; ?></a>
              <span id="category_add" style="display:none;">
              <input class="text" size="10" name="addedCategoryName" />
               <a href="javascript:void(0)" onclick="addCategory()" title="<?php echo $this->_var['lang']['button_submit']; ?>" class="special" ><?php echo $this->_var['lang']['button_submit']; ?></a>
               <a href="javascript:void(0)" onclick="return goCatPage()" title="<?php echo $this->_var['lang']['category_manage']; ?>" class="special" ><?php echo $this->_var['lang']['category_manage']; ?></a>
               <a href="javascript:void(0)" onclick="hideCatDiv()" title="<?php echo $this->_var['lang']['hide']; ?>" class="special" ><<</a>
               </span>
               <?php endif; ?>
               <?php echo $this->_var['lang']['require_field']; ?>
            </td>
          </tr>
          
          <tr>
            <td class="label"><?php echo $this->_var['lang']['lab_other_cat']; ?></td>
            <td>
              <input type="button" value="<?php echo $this->_var['lang']['add']; ?>" onclick="addOtherCat(this.parentNode)" class="button" />
              <?php $_from = $this->_var['goods']['other_cat']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'cat_id');if (count($_from)):
    foreach ($_from AS $this->_var['cat_id']):
?>
              <select name="other_cat[]"><option value="0"><?php echo $this->_var['lang']['select_please']; ?></option><?php echo $this->_var['other_cat_list'][$this->_var['cat_id']]; ?></select>
              <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
            </td>
          </tr>
          <tr>
            <td class="label"><?php echo $this->_var['lang']['lab_goods_brand']; ?></td>
            <td><select name="brand_id" onchange="hideBrandDiv()" ><option value="0"><?php echo $this->_var['lang']['select_please']; ?><?php echo $this->html_options(array('options'=>$this->_var['brand_list'],'selected'=>$this->_var['goods']['brand_id'])); ?></select>
              <?php if ($this->_var['is_add']): ?>
              <a href="javascript:void(0)" title="<?php echo $this->_var['lang']['rapid_add_brand']; ?>" onclick="rapidBrandAdd()" class="special" ><?php echo $this->_var['lang']['rapid_add_brand']; ?></a>
              <span id="brand_add" style="display:none;">
              <input class="text" size="15" name="addedBrandName" />
               <a href="javascript:void(0)" onclick="addBrand()" class="special" ><?php echo $this->_var['lang']['button_submit']; ?></a>
               <a href="javascript:void(0)" onclick="return goBrandPage()" title="<?php echo $this->_var['lang']['brand_manage']; ?>" class="special" ><?php echo $this->_var['lang']['brand_manage']; ?></a>
               <a href="javascript:void(0)" onclick="hideBrandDiv()" title="<?php echo $this->_var['lang']['hide']; ?>" class="special" ><<</a>
               </span>
               <?php endif; ?>
            </td>
          </tr>

         <?php if ($this->_var['suppliers_exists'] == 1): ?>
          <tr>
            <td class="label"><?php echo $this->_var['lang']['label_suppliers']; ?></td>
            <td><select name="suppliers_id" id="suppliers_id" onchange="chead_bao2();">
        <option value="0"><?php echo $this->_var['lang']['suppliers_no']; ?></option>
        <?php echo $this->html_options(array('options'=>$this->_var['suppliers_list_name'],'selected'=>$this->_var['goods']['suppliers_id'])); ?>
        </select>
      <select id="is_jimai"  name="is_jimai"  onchange="neirong();"> 
      <option value="">選擇是否寄賣</option>
      <option value="1"  <?php if ($this->_var['goods']['is_jimai'] == 1): ?>selected="selected" <?php endif; ?>  >寄賣</option>
      </select>
      <span id="fencheng" <?php if ($this->_var['goods']['is_jimai'] == 1): ?><?php else: ?>style="display:none" <?php endif; ?> >分成：<input type="text" id="fen_cheng" name="fen_cheng" value="<?php echo $this->_var['goods']['fen_cheng']; ?>">
		<select id="fenchengtype" name="fenchengtype">
		<option value="2" <?php if ($this->_var['goods']['fenchengtype'] == 2): ?>selected="selected" <?php endif; ?>>百分比</option>
			<option value="1" <?php if ($this->_var['goods']['fenchengtype'] == 1): ?>selected="selected" <?php endif; ?>>数字</option>
		</select>
    </span>
    <br />
    <div id="rate_list">
         <?php echo $this->_var['goods']['rate_suppliers_html']; ?>
    </div>
      </td>
          </tr>
         <?php endif; ?>




          <tr>
            <td class="label">請選擇生產國家：</td>
            <td><select name="country_id" id="country_id" onchange="chead_bao();">
        <option value="0">請選擇生產國家
</option>
        <?php echo $this->html_options(array('options'=>$this->_var['country_list_name'],'selected'=>$this->_var['goods']['country_id'])); ?>
      </select></td>
          </tr>
          <?php if ($this->_var['goods']['goods_sn']): ?>
          <tr style="display:none" id="bao"> 
          	<td class="label">貨號條形碼是否保留：</td>
            <td><input type="radio" name="is_bao" value="0" checked/> 是<input type="radio" name="is_bao" value="1" /> 否</td>
          </tr>
          <?php endif; ?>
          <tr>
            <td class="label"><?php echo $this->_var['lang']['lab_shop_price']; ?></td>
            <td><input type="text" name="shop_price" value="<?php echo $this->_var['goods']['shop_price']; ?>" size="20" onblur="priceSetted()"/>
            <input type="button" value="<?php echo $this->_var['lang']['compute_by_mp']; ?>" onclick="marketPriceSetted()" />
            <?php echo $this->_var['lang']['require_field']; ?>
            
            
            </td>
          </tr>
          <?php if ($this->_var['user_rank_list']): ?>
          <tr>
            <td class="label"><a href="javascript:showNotice('noticeUserPrice');" title="<?php echo $this->_var['lang']['form_notice']; ?>"><img src="images/notice.gif" width="16" height="16" border="0" alt="<?php echo $this->_var['lang']['form_notice']; ?>"></a><?php echo $this->_var['lang']['lab_user_price']; ?></td>
            <td>
              <?php $_from = $this->_var['user_rank_list']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'user_rank');if (count($_from)):
    foreach ($_from AS $this->_var['user_rank']):
?>
              <?php echo $this->_var['user_rank']['rank_name']; ?><span id="nrank_<?php echo $this->_var['user_rank']['rank_id']; ?>"></span><input type="text" id="rank_<?php echo $this->_var['user_rank']['rank_id']; ?>" name="user_price[]" value="<?php echo empty($this->_var['member_price_list[$user_rank']['rank_id]']) ? '-1' : $this->_var['member_price_list[$user_rank']['rank_id]']; ?>" onkeyup="if(parseInt(this.value)<-1){this.value='-1';};set_price_note(<?php echo $this->_var['user_rank']['rank_id']; ?>)" size="8" />
              <input type="hidden" name="user_rank[]" value="<?php echo $this->_var['user_rank']['rank_id']; ?>" />
              <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
              <br />
              <span class="notice-span" <?php if ($this->_var['help_open']): ?>style="display:block" <?php else: ?> style="display:none" <?php endif; ?> id="noticeUserPrice"><?php echo $this->_var['lang']['notice_user_price']; ?></span>
            </td>
          </tr>
          <?php endif; ?>

          <!--鍟嗗搧浼樻儬浠锋牸
          <tr>
            <td class="label"><a href="javascript:showNotice('volumePrice');" title="<?php echo $this->_var['lang']['form_notice']; ?>"><img src="images/notice.gif" width="16" height="16" border="0" alt="<?php echo $this->_var['lang']['form_notice']; ?>"></a><?php echo $this->_var['lang']['lab_volume_price']; ?></td>
            <td>
              <table width="100%" id="tbody-volume" align="center">
                <?php $_from = $this->_var['volume_price_list']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('k', 'volume_price');$this->_foreach['volume_price_tab'] = array('total' => count($_from), 'iteration' => 0);
if ($this->_foreach['volume_price_tab']['total'] > 0):
    foreach ($_from AS $this->_var['k'] => $this->_var['volume_price']):
        $this->_foreach['volume_price_tab']['iteration']++;
?>
                <tr>
                  <td>
                     <?php if ($this->_foreach['volume_price_tab']['iteration'] == 1): ?>
                       <a href="javascript:;" onclick="addVolumePrice(this)">[+]</a>
                     <?php else: ?>
                       <a href="javascript:;" onclick="removeVolumePrice(this)">[-]</a>
                     <?php endif; ?>
                     <?php echo $this->_var['lang']['volume_number']; ?> <input type="text" id="v_number" name="volume_number[]" size="8" value="<?php echo $this->_var['volume_price']['number']; ?>"/>
                     <?php echo $this->_var['lang']['volume_price']; ?> <input type="text" id="v_price" name="volume_price[]" size="8" value="<?php echo $this->_var['volume_price']['price']; ?>"/>
                      <span  id="fencheng3"  >供應商寄賣分成：<input type="text" id="volume_j_fc" name="volume_j_fc[]" value="<?php echo $this->_var['volume_price']['volume_j_fc']; ?>">填寫減少多少分成，不填寫則默認按原來寄賣分成
</span>
                  </td>
                </tr>
                <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
                
              </table>
              
              <span class="notice-span" <?php if ($this->_var['help_open']): ?>style="display:block" <?php else: ?> style="display:none" <?php endif; ?> id="volumePrice"><?php echo $this->_var['lang']['notice_volume_price']; ?></span>
            </td>
          </tr>
        鍟嗗搧浼樻儬浠锋牸 end -->

          <tr>
            <td class="label"><?php echo $this->_var['lang']['lab_market_price']; ?></td>
            <td><input type="text" name="market_price" value="<?php echo $this->_var['goods']['market_price']; ?>" size="20" />
              <input type="button" value="<?php echo $this->_var['lang']['integral_market_price']; ?>" onclick="integral_market_price()" />
            </td>
          </tr>
          <tr>
            <td class="label"><a href="javascript:showNotice('giveIntegral');" title="<?php echo $this->_var['lang']['form_notice']; ?>"><img src="images/notice.gif" width="16" height="16" border="0" alt="<?php echo $this->_var['lang']['form_notice']; ?>"></a> <?php echo $this->_var['lang']['lab_give_integral']; ?></td>
            <td><input type="text" name="give_integral" value="<?php echo $this->_var['goods']['give_integral']; ?>" size="20" />
            <br /><span class="notice-span" <?php if ($this->_var['help_open']): ?>style="display:block" <?php else: ?> style="display:none" <?php endif; ?> id="giveIntegral"><?php echo $this->_var['lang']['notice_give_integral']; ?></span></td>
          </tr>
          <tr>
            <td class="label"><a href="javascript:showNotice('rankIntegral');" title="<?php echo $this->_var['lang']['form_notice']; ?>"><img src="images/notice.gif" width="16" height="16" border="0" alt="<?php echo $this->_var['lang']['form_notice']; ?>"></a> <?php echo $this->_var['lang']['lab_rank_integral']; ?></td>
            <td><input type="text" name="rank_integral" value="<?php echo $this->_var['goods']['rank_integral']; ?>" size="20" />
            <br /><span class="notice-span" <?php if ($this->_var['help_open']): ?>style="display:block" <?php else: ?> style="display:none" <?php endif; ?> id="rankIntegral"><?php echo $this->_var['lang']['notice_rank_integral']; ?></span></td>
          </tr>
          <tr>
            <td class="label"><a href="javascript:showNotice('noticPoints');" title="<?php echo $this->_var['lang']['form_notice']; ?>"><img src="images/notice.gif" width="16" height="16" border="0" alt="<?php echo $this->_var['lang']['form_notice']; ?>"></a> <?php echo $this->_var['lang']['lab_integral']; ?></td>
            <td><input type="text" name="integral" value="<?php echo $this->_var['goods']['integral']; ?>" size="20" onblur="parseint_integral()";/>
              <br /><span class="notice-span" <?php if ($this->_var['help_open']): ?>style="display:block" <?php else: ?> style="display:none" <?php endif; ?> id="noticPoints"><?php echo $this->_var['lang']['notice_integral']; ?></span>
            </td>
          </tr>
          <tr>
            <td class="label"><label for="is_promote"><input type="checkbox" id="is_promote" name="is_promote" value="1" <?php if ($this->_var['goods']['is_promote']): ?>checked="checked"<?php endif; ?> onclick="handlePromote(this.checked);" /> <?php echo $this->_var['lang']['lab_promote_price']; ?></label></td>
            <td id="promote_3"><input type="text" id="promote_1" name="promote_price" value="<?php echo $this->_var['goods']['promote_price']; ?>" size="20" />
     
            <span id="fencheng1" <?php if ($this->_var['goods']['is_jimai'] != 1): ?>style="display:none" <?php endif; ?> >供應商寄賣分成：<input type="text" id="promote_j_fc" name="promote_j_fc" value="<?php echo $this->_var['goods']['promote_j_fc']; ?>">填寫減少多少分成，不填寫則默認按原來寄賣分成
</span>
            </td>
          </tr>
          <tr id="promote_4">
            <input name="old_promote_start_date" type="hidden" value="<?php echo $this->_var['goods']['promote_start_date']; ?>">
            <input name="old_promote_end_date" type="hidden" value="<?php echo $this->_var['goods']['promote_end_date']; ?>">
            <td class="label" id="promote_5"><?php echo $this->_var['lang']['lab_promote_date']; ?></td>
            <td id="promote_6">
              <input name="promote_start_date" type="text" id="promote_start_date" size="12" value='<?php echo $this->_var['goods']['promote_start_date']; ?>' readonly="readonly" /><input name="selbtn1" type="button" id="selbtn1" onclick="return showCalendar('promote_start_date', '%Y-%m-%d', false, false, 'selbtn1');" value="<?php echo $this->_var['lang']['btn_select']; ?>" class="button"/> - <input name="promote_end_date" type="text" id="promote_end_date" size="12" value='<?php echo $this->_var['goods']['promote_end_date']; ?>' readonly="readonly" /><input name="selbtn2" type="button" id="selbtn2" onclick="return showCalendar('promote_end_date', '%Y-%m-%d', false, false, 'selbtn2');" value="<?php echo $this->_var['lang']['btn_select']; ?>" class="button"/>
            </td>
          </tr>
          <tr>
            <input name="old_volume_start_date" type="hidden" value="<?php echo $this->_var['goods']['volume_start_date']; ?>">
            <input name="old_volume_end_date" type="hidden" value="<?php echo $this->_var['goods']['volume_end_date']; ?>">
            <td class="label">数量优惠日期：</td>
            <td>
              <input name="volume_start_date" type="text" id="volume_start_date" size="12" value='<?php echo $this->_var['goods']['volume_start_date']; ?>' readonly="readonly" /><input name="selbtn1" type="button" id="selbtn1" onclick="return showCalendar('volume_start_date', '%Y-%m-%d', false, false, 'selbtn1');" value="<?php echo $this->_var['lang']['btn_select']; ?>" class="button"/> - <input name="volume_end_date" type="text" id="volume_end_date" size="12" value='<?php echo $this->_var['goods']['volume_end_date']; ?>' readonly="readonly" /><input name="selbtn2" type="button" id="selbtn2" onclick="return showCalendar('volume_end_date', '%Y-%m-%d', false, false, 'selbtn2');" value="<?php echo $this->_var['lang']['btn_select']; ?>" class="button"/>
            </td>
          </tr>
		  <tr>
            <td class="label">商品圖片alt：</td>
            <td>
			<input type="text" id="goods_img_alt" name="goods_img_alt" value="<?php echo $this->_var['goods']['goods_img_alt']; ?>" size="20" placeholder="中文ALT" />&nbsp;&nbsp;&nbsp;<input type="text" id="goods_img_alt_en" name="goods_img_alt_en" value="<?php echo $this->_var['goods']['goods_img_alt_en']; ?>" size="20" placeholder="英文ALT" />
            </td>
          </tr>
          <tr>
            <td class="label"><?php echo $this->_var['lang']['lab_picture']; ?></td>
            <td>
              <input type="file" name="goods_img" size="35" />
              <?php if ($this->_var['goods']['goods_img']): ?>
                <a href="goods.php?act=show_image&img_url=<?php echo $this->_var['goods']['goods_img']; ?>" target="_blank"><img  src="images/yes.gif" border="0" /></a>
				<a href="javascript:;" onclick="if (confirm('您確實要刪除該圖片嗎？')) dropImg1(<?php echo $this->_var['goods']['goods_id']; ?>)">刪除圖片（缩略图同步刪除）</a>
              <?php else: ?>
                <img src="images/no.gif" />
              <?php endif; ?>
              <br /><input type="text" size="40" value="<?php echo $this->_var['lang']['lab_picture_url']; ?>" style="color:#aaa;" onfocus="if (this.value == '<?php echo $this->_var['lang']['lab_picture_url']; ?>'){this.value='http://';this.style.color='#000';}" name="goods_img_url"/>
            </td>
          </tr>
          <tr id="auto_thumb_1">
            <td class="label"> <?php echo $this->_var['lang']['lab_thumb']; ?></td>
            <td id="auto_thumb_3">
              <input type="file" name="goods_thumb" size="35" />
              <?php if ($this->_var['goods']['goods_thumb']): ?>
                <a href="goods.php?act=show_image&img_url=<?php echo $this->_var['goods']['goods_thumb']; ?>" target="_blank"><img src="images/yes.gif" border="0" /></a>
				
              <?php else: ?>
                <img src="images/no.gif" />
              <?php endif; ?>
              <br /><input type="text" size="40" value="<?php echo $this->_var['lang']['lab_thumb_url']; ?>" style="color:#aaa;" onfocus="if (this.value == '<?php echo $this->_var['lang']['lab_thumb_url']; ?>'){this.value='http://';this.style.color='#000';}" name="goods_thumb_url"/>
              <?php if ($this->_var['gd'] > 0): ?>
              <br /><label for="auto_thumb"><input type="checkbox" id="auto_thumb" name="auto_thumb" checked="true" value="1" onclick="handleAutoThumb(this.checked)" /><?php echo $this->_var['lang']['auto_thumb']; ?></label><?php endif; ?>
            </td>
          </tr>
          
          <tr>
            <td class="label">尺碼詳情图：</td>
            <td>
              <input type="file" name="cm_img" size="35" />
              <?php if ($this->_var['goods']['cm_img']): ?>
                <a href="goods.php?act=show_image&img_url=<?php echo $this->_var['goods']['cm_img']; ?>" target="_blank"><img src="images/yes.gif" border="0" /></a>
				<a href="javascript:;" onclick="if (confirm('您確實要刪除該圖片嗎？')) dropImg2(<?php echo $this->_var['goods']['goods_id']; ?>)">刪除圖片</a>
              <?php else: ?>
                <img src="images/no.gif" />
              <?php endif; ?>
              <br /><input type="text" size="40" value="尺碼詳情图外部URL" style="color:#aaa;" onfocus="if (this.value == '<?php echo $this->_var['lang']['lab_picture_url']; ?>'){this.value='http://';this.style.color='#000';}" name="cm_img_url"/>
            </td>
          </tr>
		  <tr>
            <td class="label">尺碼詳情图alt：</td>
            <td>
			<input type="text" id="cm_img_alt" name="cm_img_alt" value="<?php echo $this->_var['goods']['cm_img_alt']; ?>" size="20" placeholder="中文ALT" />&nbsp;&nbsp;&nbsp;<input type="text" id="cm_img_alt_en" name="cm_img_alt_en" value="<?php echo $this->_var['goods']['cm_img_alt_en']; ?>" size="20" placeholder="英文ALT" />
            </td>
          </tr>
          <tr><td class="label">接受預定 ：</td><td>
          <?php $_from = $this->_var['js_list']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('key', 'js');if (count($_from)):
    foreach ($_from AS $this->_var['key'] => $this->_var['js']):
?>
 			<input id="js_yd" name="js_yd[]" type="checkbox" value="<?php echo $this->_var['js']['area_exchange_rate_id']; ?>" <?php if ($this->_var['js']['is_onlie'] == 1): ?> checked="true"<?php endif; ?> /><?php echo $this->_var['js']['area_name']; ?>
  		  <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
   			全選<input id="js_online" name="js_online" type="checkbox" onclick="handlePromote4(this.checked);">
          </td></tr>
          <tr><td class="label">代理商品 ：</td><td>
          <input id="dl_goods" name="dl_goods[]" type="checkbox" value="<?php echo $this->_var['goods']['dl_goods']; ?>"  <?php if ($this->_var['goods']['dl_goods'] == 1): ?> checked="true"<?php endif; ?> />是
          </td></tr>
          <tr><td class="label">不參與任何折扣活動：</td><td>
          <input id="bcyzk" name="bcyzk" type="checkbox" value="<?php echo $this->_var['goods']['bcyzk']; ?>"  <?php if ($this->_var['goods']['bcyzk'] == 1): ?> checked="true"<?php endif; ?> />是
          </td></tr>
          <tr><td class="label">綫上專賣 ：</td><td>
          <input id="online_sale_z" name="online_sale_z[]" type="checkbox" value="<?php echo $this->_var['goods']['online_sale_z']; ?>"  <?php if ($this->_var['goods']['online_sale_z'] == 1): ?> checked="true"<?php endif; ?> />是
          </td></tr>
          <tr><td class="label">直播商品 ：</td><td>
          <input id="zb_goods" name="zb_goods[]" type="checkbox" value="<?php echo $this->_var['goods']['zb_goods']; ?>"  <?php if ($this->_var['goods']['zb_goods'] == 1): ?> checked="true"<?php endif; ?> />是
          </td></tr>
          <tr><td class="label">webpos可存量 ：</td><td>
          <input id="is_kc_number" name="is_kc_number[]" type="checkbox" value="<?php echo $this->_var['goods']['is_kc_number']; ?>"  <?php if ($this->_var['goods']['is_kc_number'] == 1): ?> checked="true"<?php endif; ?> />是
          </td></tr>
          <tr><td class="label"> 服務類產品：</td><td>
          <input id="fuwu" name="fuwu[]" onclick="check()" type="checkbox" value="<?php echo $this->_var['goods']['fuwu']; ?>"  <?php if ($this->_var['goods']['fuwu'] == 1): ?> checked="true"<?php endif; ?> />是
          </td></tr>
         
          <tr id="fuwu1"  <?php if ($this->_var['goods']['fuwu'] != 1): ?> style="display:none"<?php endif; ?>><td class="label">介紹人分成比率：</td><td><input type="text" name="jsr_fc" value="<?php echo $this->_var['goods']['jsr_fc']; ?>"/> 可填固定金額，也可以填百分比 百分比要帶%號</td></tr>
          <tr id="fuwu2"  <?php if ($this->_var['goods']['fuwu'] != 1): ?> style="display:none"<?php endif; ?> ><td class="label">服務人分成比率：</td><td><input type="text" name="fwr_fc" value="<?php echo $this->_var['goods']['fwr_fc']; ?>"/> 可填固定金額，也可以填百分比 百分比要帶%號</td></tr>
          <tr id="fuwu3"  <?php if ($this->_var['goods']['fuwu'] != 1): ?> style="display:none"<?php endif; ?>><td class="label">銷售人分成比率：</td><td><input type="text" name="xsr_fc" value="<?php echo $this->_var['goods']['xsr_fc']; ?>"/> 可填固定金額，也可以填百分比 百分比要帶%號</td></tr>
          <tr id="fuwu4"  <?php if ($this->_var['goods']['fuwu'] != 1): ?> style="display:none"<?php endif; ?>><td class="label">維持服務分成比率：</td><td><input type="text" name="wcfw_fc" value="<?php echo $this->_var['goods']['wcfw_fc']; ?>"/> 可填固定金額，也可以填百分比 百分比要帶%號</td></tr>
         
          <tr id="auto_thumb_1">
          <td class="label"> online顯示地區</td>
          <td>
<?php $_from = $this->_var['areaname_online']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('key', 'arealist');if (count($_from)):
    foreach ($_from AS $this->_var['key'] => $this->_var['arealist']):
?>
 <input id="areaid_online" name="area_shop_price[]" type="checkbox" value="<?php echo $this->_var['arealist']['area_exchange_rate_id']; ?>" <?php if ($this->_var['arealist']['check_on'] == 1): ?> checked="true"<?php endif; ?> /><?php echo $this->_var['arealist']['area_name']; ?>
  <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
   全選<input id="qxareaid_online" name="qxareaid_online" type="checkbox" onclick="handlePromote3(this.checked);">
</td>
          </tr>
          <tr style="display:none">
            <td class="label">上架日期：</td>
            <td>
              <input name="on_sale_time" type="text" id="on_sale_time" size="12" value='<?php echo $this->_var['goods']['on_sale_time']; ?>' readonly="readonly" /><input name="selbtn5" type="button" id="selbtn5" onclick="return showCalendar('on_sale_time', '%Y-%m-%d', false, false, 'selbtn5');" value="<?php echo $this->_var['lang']['btn_select']; ?>" class="button"/>
            </td>
          </tr>
          <tr>
            <td class="label">一次性銷售間隔时间：</td>
            <td>
              <input name="jian_ge" type="text" value="<?php echo $this->_var['goods']['jian_ge']; ?>">天
            </td>
          </tr>
        </table>
<!-- 只保留一次资源引入 -->
<script>
  window.GOODS_SN = '<?php echo $this->_var['goods']['goods_sn']; ?>';
</script>
<script src="../includes/ueditor/ueditor.config.js"></script>
<script src="../includes/ueditor/ueditor.all.js"></script>
<script src="../includes/ueditor/lang/zh-cn/zh-cn.js"></script>
<style>
.clear {clear: both;}
</style>
        <!-- 璇︾粏鎻忚堪 -->
        <table width="90%" id="detail-table" style="display:none">
          <tr><td>中文</td></tr>
          <tr>
            <td>
			<!-- 在包含UEditor的页面顶部 -->
<textarea id="goods_desc" name="goods_desc" style="width:100%;height:500px;"> <?php echo $this->_var['goods']['goods_desc']; ?></textarea>
<script type="text/javascript">
delete(Object.prototype.toJSONString);
UE.getEditor('goods_desc')
</script></td>
          </tr>
          
        </table>
<table width="90%" id="detailen-table" style="display:none">
          
          <tr><td>英文</td></tr>
          <tr>
            <td>	<!-- 在包含UEditor的页面顶部 -->
<textarea id="goods_desc_en" name="goods_desc_en" style="width:100%;height:500px;"> <?php echo $this->_var['goods']['goods_desc_en']; ?></textarea>
<script type="text/javascript">
delete(Object.prototype.toJSONString);
UE.getEditor('goods_desc_en')
</script></td>
          </tr>
        </table>
        <!-- 鍏朵粬淇℃伅 -->
        <table width="90%" id="mix-table" style="display:none" align="center">
		

		
          <?php if ($this->_var['code'] == ''): ?>
          <tr>
            <td class="label"><?php echo $this->_var['lang']['lab_goods_weight']; ?></td>
            <td><input type="text" name="goods_weight" value="<?php echo $this->_var['goods']['goods_weight_by_unit']; ?>" size="20" /> <select name="weight_unit"><?php echo $this->html_options(array('options'=>$this->_var['unit_list'],'selected'=>$this->_var['weight_unit'])); ?></select></td>
          </tr>
          <?php endif; ?>
          <?php if ($this->_var['cfg']['use_storage']): ?>
          <tr>
            <td class="label"><a href="javascript:showNotice('noticeStorage');" title="<?php echo $this->_var['lang']['form_notice']; ?>"><img src="images/notice.gif" width="16" height="16" border="0" alt="<?php echo $this->_var['lang']['form_notice']; ?>"></a> <?php echo $this->_var['lang']['lab_goods_number']; ?></td>
<!--            <td><input type="text"  name="goods_number" value="<?php echo $this->_var['goods']['goods_number']; ?>" size="20" <?php if ($this->_var['code'] != '' || $this->_var['goods']['_attribute'] != ''): ?>readonly="readonly"<?php endif; ?> /><br />-->
            <td><input type="text" name="goods_number" readonly value="<?php echo $this->_var['goods']['goods_number']; ?>" size="20" /><br />
            <span class="notice-span" <?php if ($this->_var['help_open']): ?>style="display:block" <?php else: ?> style="display:none" <?php endif; ?> id="noticeStorage"><?php echo $this->_var['lang']['notice_storage']; ?></span></td>
          </tr>
         
          <?php endif; ?>
           <tr>
            <td class="label"><?php echo $this->_var['lang']['lab_warn_number']; ?></td>
            <td><input type="text" name="warn_number" value="<?php echo $this->_var['goods']['warn_number']; ?>" size="20" /></td>
          </tr>
          <tr>
            <td class="label"><?php echo $this->_var['lang']['lab_intro']; ?></td>
            <td><input type="checkbox" name="is_best" value="1" <?php if ($this->_var['goods']['is_best']): ?>checked="checked"<?php endif; ?> /><?php echo $this->_var['lang']['is_best']; ?> <input type="checkbox" name="is_new" value="1" <?php if ($this->_var['goods']['is_new']): ?>checked="checked"<?php endif; ?> /><?php echo $this->_var['lang']['is_new']; ?> <input type="checkbox" name="is_hot" value="1" <?php if ($this->_var['goods']['is_hot']): ?>checked="checked"<?php endif; ?> /><?php echo $this->_var['lang']['is_hot']; ?></td>
          </tr>
          <tr id="alone_sale_1">
            <td class="label" id="alone_sale_2"><?php echo $this->_var['lang']['lab_is_on_sale']; ?></td>
            <td id="alone_sale_3"><input type="checkbox" name="is_on_sale" value="1" <?php if ($this->_var['goods']['is_on_sale']): ?>checked="checked"<?php endif; ?> /> <?php echo $this->_var['lang']['on_sale_desc']; ?></td>
          </tr>
          <tr>
            <td class="label"><?php echo $this->_var['lang']['lab_is_alone_sale']; ?></td>
            <td><input type="checkbox" name="is_alone_sale" value="1" <?php if ($this->_var['goods']['is_alone_sale']): ?>checked="checked"<?php endif; ?> /> <?php echo $this->_var['lang']['alone_sale']; ?></td>
          </tr>
          <tr>
            <td class="label"><?php echo $this->_var['lang']['lab_is_free_shipping']; ?></td>
            <td><input type="checkbox" name="is_shipping" value="1" <?php if ($this->_var['goods']['is_shipping']): ?>checked="checked"<?php endif; ?> /> <?php echo $this->_var['lang']['free_shipping']; ?></td>
          </tr>
		  
		  

<!-- 商品标签选择 -->
<tr>
    <td class="label">商品标签</td>
    <td>
        <div id="tag_selection" style="max-height: 200px; overflow-y: auto; border: 1px solid #ddd; padding: 10px;">
            <?php $_from = $this->_var['tag_groups']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'group');if (count($_from)):
    foreach ($_from AS $this->_var['group']):
?>
            <div class="tag-group" style="margin-bottom: 15px;">
                <div style="font-weight: bold; margin-bottom: 5px; color: #333;">
                    <?php echo $this->_var['group']['prefix_zh']; ?>（<?php echo $this->_var['group']['prefix_code']; ?>_）
                </div>
                <div class="tags-container">
                    <?php $_from = $this->_var['group']['tags']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'tag');if (count($_from)):
    foreach ($_from AS $this->_var['tag']):
?>
                    <label style="display: inline-block; margin-right: 15px; margin-bottom: 8px;">
                        <input type="checkbox" name="tag_ids[]" value="<?php echo $this->_var['tag']['tag_id']; ?>" 
                               <?php if ($this->_var['tag']['selected']): ?>checked="checked"<?php endif; ?>
                               data-name="<?php echo $this->_var['tag']['name_zh']; ?>" 
                               onchange="updateKeywordsField()" />
                        <?php echo $this->_var['tag']['name_zh']; ?>
                        <?php if ($this->_var['tag']['is_hot']): ?><?php endif; ?>
                    </label>
                    <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
                </div>
            </div>
            <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
        </div>
        <div class="hint">可多选标签</div>
    </td>
</tr>
          <!-- 新增：关键字分类选择 -->
<tr>
    <td class="label">关键字分类</td>
    <td>
        <select name="keywords_type" id="keywords_type" onchange="changeKeywordsType(this.value)">
            <?php $_from = $this->_var['keywords_types']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'type');if (count($_from)):
    foreach ($_from AS $this->_var['type']):
?>
                <option value="<?php echo $this->_var['type']['id']; ?>" <?php if ($this->_var['type']['id'] == $this->_var['current_kid']): ?>selected="selected"<?php endif; ?>>
                    <?php echo $this->_var['type']['type_mes']; ?>
                </option>
            <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
        </select>
        <span id="keywords_loading" style="display:none; color:#999; margin-left:10px;">加载中...</span>
    </td>
</tr>
<!-- 隐藏字段用于存储标签数据 -->
<input type="hidden" id="selected_tag_names" name="selected_tag_names" value="" />
<input type="hidden" id="selected_tag_ids" name="selected_tag_ids" value="" />
<!-- 原有输入框保持不变 -->
<tr>
    <td class="label"><?php echo $this->_var['lang']['lab_keywords']; ?></td>
    <td>
        <input type="text" name="keywords" id="keywords" value="<?php echo htmlspecialchars($this->_var['goods']['keywords']); ?>" size="40" readonly /> 
        用逗号分隔，先勾選完。如果列表沒有勾選完在新增。新增提交后會重新統一
    </td>
</tr>
<tr>
    <td class="label">商品英文关键词</td>
    <td>
        <input type="text" name="keywords_en" id="keywords_en" value="<?php echo htmlspecialchars($this->_var['goods']['keywords_en']); ?>" size="40" readonly /> 
        用逗号分隔，先勾選完。如果列表沒有勾選完在新增。新增提交后會重新統一
    </td>
</tr>

<!-- 修改：中文关键字多选区域 -->
<tr>
    <td class="label">选择中文关键字</td>
    <td>
        <div id="chinese_keywords_selector" style="border: 1px solid #ddd; padding: 10px; max-height: 150px; overflow-y: auto;">
            <?php if ($this->_var['keyword_pairs']): ?>
                <?php $_from = $this->_var['keyword_pairs']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'pair');if (count($_from)):
    foreach ($_from AS $this->_var['pair']):
?>
                    <?php if (! empty ( $this->_var['pair']['chinese'] )): ?>
                        <label style="display: inline-block; margin-right: 15px; margin-bottom: 8px;">
                            <input type="checkbox" value="<?php echo $this->_var['pair']['chinese']; ?>" 
                                   data-id="<?php echo $this->_var['pair']['id']; ?>"
                                   <?php if (is_array ( $this->_var['goods_keywords_arr'] ) && in_array ( $this->_var['pair']['chinese'] , $this->_var['goods_keywords_arr'] )): ?>checked="checked"<?php endif; ?>
                                   class="keyword-checkbox" data-type="chinese" /> 
                            <?php echo $this->_var['pair']['chinese']; ?>
                        </label>
                    <?php endif; ?>
                <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
            <?php else: ?>
                <span style="color: #999;">暂无中文关键字可选</span>
            <?php endif; ?>
        </div>
        <div style="margin-top: 5px;">
            <button type="button" onclick="selectAllKeywords('chinese')" class="button">全选</button>
            <button type="button" onclick="deselectAllKeywords('chinese')" class="button">全不选</button>
        </div>
    </td>
</tr>

<!-- 修改：英文关键字多选区域 -->
<tr>
    <td class="label">选择英文关键字</td>
    <td>
        <div id="english_keywords_selector" style="border: 1px solid #ddd; padding: 10px; max-height: 150px; overflow-y: auto;">
            <?php if ($this->_var['keyword_pairs']): ?>
                <?php $_from = $this->_var['keyword_pairs']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'pair');if (count($_from)):
    foreach ($_from AS $this->_var['pair']):
?>
                    <?php if (! empty ( $this->_var['pair']['english'] )): ?>
                        <label style="display: inline-block; margin-right: 15px; margin-bottom: 8px;">
                            <input type="checkbox" value="<?php echo $this->_var['pair']['english']; ?>" 
                                   data-id="<?php echo $this->_var['pair']['id']; ?>"
                                   <?php if (is_array ( $this->_var['goods_keywords_en_arr'] ) && in_array ( $this->_var['pair']['english'] , $this->_var['goods_keywords_en_arr'] )): ?>checked="checked"<?php endif; ?>
                                   class="keyword-checkbox" data-type="english" /> 
                            <?php echo $this->_var['pair']['english']; ?>
                        </label>
                    <?php endif; ?>
                <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
            <?php else: ?>
                <span style="color: #999;">暂无英文关键字可选</span>
            <?php endif; ?>
        </div>
        <div style="margin-top: 5px;">
            <button type="button" onclick="selectAllKeywords('english')" class="button">全选</button>
            <button type="button" onclick="deselectAllKeywords('english')" class="button">全不选</button>
        </div>
    </td>
</tr>
		  
		  
          <tr>
            <td class="label"><?php echo $this->_var['lang']['lab_goods_brief']; ?></td>
            <td><textarea name="goods_brief" cols="40" rows="3"><?php echo htmlspecialchars($this->_var['goods']['goods_brief']); ?></textarea></td>
          </tr>
          <tr>
            <td class="label">商品簡單英文描述：</td>
            <td><textarea name="goods_brief_en" cols="40" rows="3"><?php echo htmlspecialchars($this->_var['goods']['goods_brief_en']); ?></textarea></td>
          </tr>
          <tr>
            <td class="label">
            <a href="javascript:showNotice('noticeSellerNote');" title="<?php echo $this->_var['lang']['form_notice']; ?>"><img src="images/notice.gif" width="16" height="16" border="0" alt="<?php echo $this->_var['lang']['form_notice']; ?>"></a> <?php echo $this->_var['lang']['lab_seller_note']; ?> </td>
            <td><textarea name="seller_note" cols="40" rows="3"><?php echo $this->_var['goods']['seller_note']; ?></textarea><br />
            <span class="notice-span" <?php if ($this->_var['help_open']): ?>style="display:block" <?php else: ?> style="display:none" <?php endif; ?> id="noticeSellerNote"><?php echo $this->_var['lang']['notice_seller_note']; ?></span></td>
          </tr>
        <?php if ($this->_var['nested_size_goods_edit']): ?>
          <?php if ($this->_var['nested_size_goods_edit']['table_missing']): ?>
          <tr>
            <td colspan="2" style="color:#b00;font-size:12px;padding:8px 0;"><?php echo $this->_var['lang']['nested_size_table_missing_warn']; ?></td>
          </tr>
          <?php endif; ?>
          <tr>
            <td class="label"><?php echo $this->_var['lang']['nested_size_goods_edit_block_title']; ?></td>
            <td>
              <?php echo $this->_var['lang']['nested_size_goods_edit_rows']; ?> <?php echo $this->_var['nested_size_goods_edit']['row_count']; ?>
              <?php if ($this->_var['nested_size_goods_edit']['type_enabled']): ?>
              <span style="color:#080;"><?php echo $this->_var['lang']['nested_size_goods_edit_type_on']; ?></span>
              <?php else: ?>
              <span style="color:#999;"><?php echo $this->_var['lang']['nested_size_goods_edit_type_off']; ?></span>
              <?php endif; ?>
              <form action="goods.php" method="post" style="display:inline;margin-left:12px;">
                <input type="hidden" name="act" value="nested_size_generate_draft" />
                <input type="hidden" name="goods_id" value="<?php echo $this->_var['goods']['goods_id']; ?>" />
                <input type="submit" value="<?php echo $this->_var['lang']['nested_size_goods_edit_btn_draft']; ?>" class="button" onclick="return confirm('<?php echo $this->_var['nested_size_confirm_js']; ?>');" />
              </form>
              <a href="goods_nested_size.php?goods_id=<?php echo $this->_var['goods']['goods_id']; ?>" style="margin-left:10px;"><?php echo $this->_var['lang']['nested_size_goods_edit_link_view']; ?></a>
              <span style="color:#888;font-size:12px;"><?php echo $this->_var['lang']['nested_size_goods_edit_hint']; ?></span>
            </td>
          </tr>
        <?php endif; ?>
        </table>

        <!-- 灞炴€т笌瑙勬牸 -->
        <?php if ($this->_var['goods_type_list']): ?>
        <table width="90%" id="properties-table" style="display:none" align="center">
          <tr>
              <td class="label"><a href="javascript:showNotice('noticeGoodsType');" title="<?php echo $this->_var['lang']['form_notice']; ?>"><img src="images/notice.gif" width="16" height="16" border="0" alt="<?php echo $this->_var['lang']['form_notice']; ?>"></a><?php echo $this->_var['lang']['lab_goods_type']; ?></td>
              <td>
                <select name="goods_type" id="goods_type_select" onchange="getAttrList(typeof goodsId !== 'undefined' ? goodsId : 0)">
                  <option value="0"><?php echo $this->_var['lang']['sel_goods_type']; ?></option>
                  <?php echo $this->_var['goods_type_list']; ?>
                </select>
                <input type="button" value="清空貨品" onclick="drop_priduct(typeof goodsId !== 'undefined' ? goodsId : 0)" /><span id="product_empty" style="color:red;"></span>
                <input type="checkbox" name="add_attr" value="1" onclick="show_attr();"/>添加新类型属性
                <input type="checkbox" name="show_edit_attr" value="1" onclick="show_edit();" />修改属性
                <br />
              <span class="notice-span" <?php if ($this->_var['help_open']): ?>style="display:block" <?php else: ?> style="display:none" <?php endif; ?> id="noticeGoodsType"><?php echo $this->_var['lang']['notice_goods_type']; ?></span></td>
          </tr>
          <tr id="attr_add" style="display:table-row;">
            <td id="tbody-goodsAttr" colspan="2" style="padding:0"><?php echo $this->_var['goods_attr_html']; ?></td>
          </tr>
          <tr id="edit_attr" style="display:none;">
            <td id="tbody-goodsAttrEdit" colspan="2" style="padding:0"><?php echo $this->_var['goods_edit_attr_html']; ?></td>
          </tr>
        </table>

        <!-- 商品屬性搜索 -->
        <table width="90%" id="properties_search-table" style="display:none" align="center">
          <tr>
              <td class="label"><a href="javascript:showNotice('noticeGoodsType');" title="<?php echo $this->_var['lang']['form_notice']; ?>"><img src="images/notice.gif" width="16" height="16" border="0" alt="<?php echo $this->_var['lang']['form_notice']; ?>"></a><?php echo $this->_var['lang']['lab_goods_type']; ?></td>
              <td>
                <select name="goods_type_search" onchange="getAttrSearchList(typeof goodsId !== 'undefined' ? goodsId : 0)">
                  <option value="0"><?php echo $this->_var['lang']['sel_goods_type']; ?></option>
                  <?php echo $this->_var['goods_type_search_list']; ?>
                </select>
              <span class="notice-span" <?php if ($this->_var['help_open']): ?>style="display:block" <?php else: ?> style="display:none" <?php endif; ?> id="noticeGoodsType"><?php echo $this->_var['lang']['notice_goods_type']; ?></span></td>
          </tr>
          <tr id="attr_add" style="display:table-row;">
            <td id="tbody-goodsAttrSearch" colspan="2" style="padding:0"><?php echo $this->_var['goods_attr_search_html']; ?></td>
          </tr>
          <!-- <tr id="edit_attr" style="display:none;">
            <td id="tbody-goodsAttr" colspan="2" style="padding:0"><?php echo $this->_var['goods_edit_attr_html']; ?></td>
          </tr> -->
        </table>
		
		<table width="90%" id="properties_shuru-table" style="display:none" align="center">
          <tr>
              <td class="label"><a href="javascript:showNotice('noticeGoodsType');" title="<?php echo $this->_var['lang']['form_notice']; ?>"><img src="images/notice.gif" width="16" height="16" border="0" alt="<?php echo $this->_var['lang']['form_notice']; ?>"></a><?php echo $this->_var['lang']['lab_goods_type']; ?></td>
              <td>
                <select name="goods_type_shuru" onchange="getAttrShuruList(typeof goodsId !== 'undefined' ? goodsId : 0)">
                  <option value="0"><?php echo $this->_var['lang']['sel_goods_type']; ?></option>
                  <?php echo $this->_var['goods_type_shuru_list']; ?>
                </select>
              <span class="notice-span" <?php if ($this->_var['help_open']): ?>style="display:block" <?php else: ?> style="display:none" <?php endif; ?> id="noticeGoodsType">請選擇商品的所屬類型，進而完善此商品客戶需要自己錄入的屬性</span></td>
          </tr>
          <tr id="attr_add" style="display:table-row;">
            <td id="tbody-goodsAttrshuru" colspan="2" style="padding:0"><?php echo $this->_var['goods_attr_shuru_html']; ?></td>
          </tr>
          <!-- <tr id="edit_attr" style="display:none;">
            <td id="tbody-goodsAttr" colspan="2" style="padding:0"><?php echo $this->_var['goods_edit_attr_html']; ?></td>
          </tr> -->
        </table>
        <?php endif; ?>

        <!-- 鍟嗗搧鐩稿唽相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊 -->
        <table width="90%" id="gallery-table" style="display:none" align="center">
		<!---11111111111111111111111111111111111111111111111111111111111111111111111111111111111-->
		<tr>
		  <td colspan="2">
		    <strong>按屬性筛选：</strong>
		    <select id="color_selector" onchange="filterGalleryByColor(this.value)">
		      <option value="0">通用圖片</option>
		      <?php $_from = $this->_var['color_attrs']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'color');if (count($_from)):
    foreach ($_from AS $this->_var['color']):
?>
		        <option value="<?php echo $this->_var['color']['goods_attr_id']; ?>"><?php echo $this->_var['color']['attr_value']; ?></option>
		      <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
		    </select>
		  </td>
		</tr>
		<!---11111111111111111111111111111111111111111111111111111111111111111111111111111111111-->
          <!-- 鍥剧墖鍒楄〃 -->
          <tr>
            <td>
              <?php $_from = $this->_var['img_lists']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('i', 'img');if (count($_from)):
    foreach ($_from AS $this->_var['i'] => $this->_var['img']):
?>
               <div id="gallery_<?php echo $this->_var['img']['img_id']; ?>" style="float:left; text-align:center; border: 1px solid #DADADA; margin: 4px; padding:2px;" 
             data-color="<?php echo empty($this->_var['img']['attr_value_id']) ? '0' : $this->_var['img']['attr_value_id']; ?>">
                <a href="javascript:;" onclick="if (confirm('<?php echo $this->_var['lang']['drop_img_confirm']; ?>')) dropImg('<?php echo $this->_var['img']['img_id']; ?>')">[-]</a><br />
                <a href="goods.php?act=show_image&img_url=<?php echo $this->_var['img']['img_url']; ?>" target="_blank">
                <img src="../<?php if ($this->_var['img']['thumb_url']): ?><?php echo $this->_var['img']['thumb_url']; ?><?php else: ?><?php echo $this->_var['img']['img_url']; ?><?php endif; ?>" <?php if ($this->_var['thumb_width'] != 0): ?>width="<?php echo $this->_var['thumb_width']; ?>"<?php endif; ?> <?php if ($this->_var['thumb_height'] != 0): ?>height="<?php echo $this->_var['thumb_height']; ?>"<?php endif; ?> border="0" />
                </a><br />
                備註：<input type="text" value="<?php echo htmlspecialchars($this->_var['img']['img_desc']); ?>" size="15" name="old_img_desc[<?php echo $this->_var['img']['img_id']; ?>]" />
				alt中文：<input type="text" value="<?php echo htmlspecialchars($this->_var['img']['alt_desc']); ?>" size="15" name="old_alt_desc[<?php echo $this->_var['img']['img_id']; ?>]" />
                    
                    <!-- alt标签选择：基于图片卡片范围同步 -->
                    <div style="margin:5px 0; text-align:left; padding:8px; border: 1px solid #ddd; border-radius: 3px;">
                        <strong>alt标签选择：</strong><br/>
                        
                        <!-- 中文标签（旧图片） -->
                        <div style="margin:3px 0;">
                            <?php echo $this->_var['img']['cn_tags_html']; ?>
                        </div>
                        
                        <!-- 英文标签（旧图片） -->
                        <div style="margin:3px 0;">
                            <?php echo $this->_var['img']['en_tags_html']; ?>
                        </div>
                    </div>
                    
                    排序：<span onclick="listTable.edit(this, 'edit_img_sort_order', <?php echo $this->_var['img']['img_id']; ?>)" style="color:red;"><?php echo $this->_var['img']['order_by']; ?></span>
                    <span style="padding-left:10px;">點擊數字修改排序</span><br/>
                    
                    關聯指定顔色：
                    <select name="attr_value_id[<?php echo $this->_var['img']['img_id']; ?>]" onchange="updateGalleryColor(this, <?php echo $this->_var['img']['img_id']; ?>)">
                        <option value="0">-- 不关联 --</option>
                        <?php $_from = $this->_var['color_attrs']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'color');if (count($_from)):
    foreach ($_from AS $this->_var['color']):
?>
                            <option value="<?php echo $this->_var['color']['goods_attr_id']; ?>" 
                                <?php if ($this->_var['img']['attr_value_id'] == $this->_var['color']['goods_attr_id']): ?>selected="selected"<?php endif; ?>>
                                <?php echo $this->_var['color']['attr_value']; ?>
                            </option>
                        <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
                    </select>         
                </div>
            <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
        </td>
    </tr>
    
    <tr><td>&nbsp;</td></tr>
    
    <!-- 上传图片（新增图片区域） -->
<tr>
    <td>
        <a href="javascript:;" onclick="addImg(this)">[+]</a>
        <?php echo $this->_var['lang']['img_desc']; ?> <input type="text" name="img_desc[]" size="20" />
        
        <!-- 新增图片的alt标签选择 -->
        <div class="new-gallery-item" style="margin:5px 0; text-align:left; padding:8px; border: 1px solid #ddd; border-radius: 3px;">
            <strong>alt标签选择：</strong><br/>
            <!-- 中文标签 -->
            <div style="margin:3px 0;">
                <span style="font-size:12px; color:#666;">中文：</span>
                <?php $_from = $this->_var['alt_tags']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'tag');if (count($_from)):
    foreach ($_from AS $this->_var['tag']):
?>
                    <label style="display:inline-block; margin:0 5px; font-size:12px;">
                        <input type="checkbox" 
                            name="new_alt_tag_ids[0][]"  
                            value="<?php echo $this->_var['tag']['tag_id']; ?>" 
                            data-type="cn"
                            data-tag-id="<?php echo $this->_var['tag']['tag_id']; ?>"
                            onclick="syncNewAltTag(this)" />
                        <?php echo $this->_var['tag']['tag_name_cn']; ?>
                    </label>
                <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
            </div>
            <!-- 英文标签 -->
            <div style="margin:3px 0;">
                <span style="font-size:12px; color:#666;">英文：</span>
                <?php $_from = $this->_var['alt_tags']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'tag');if (count($_from)):
    foreach ($_from AS $this->_var['tag']):
?>
                    <label style="display:inline-block; margin:0 5px; font-size:12px;">
                        <input type="checkbox" 
                            name="new_alt_tag_ids_en[0][]"  
                            value="<?php echo $this->_var['tag']['tag_id']; ?>" 
                            data-type="en"
                            data-tag-id="<?php echo $this->_var['tag']['tag_id']; ?>"
                            onclick="syncNewAltTag(this)" />
                        <?php echo $this->_var['tag']['tag_name_en']; ?>
                    </label>
                <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
            </div>
        </div>
        
        <?php echo $this->_var['lang']['img_url']; ?> <input type="file" name="img_url[]" />
        關聯指定顔色：
        <select name="new_attr_value_id[]">
            <option value="0">不关联</option>
            <?php $_from = $this->_var['color_attrs']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'color');if (count($_from)):
    foreach ($_from AS $this->_var['color']):
?>
                <option value="<?php echo $this->_var['color']['goods_attr_id']; ?>"><?php echo $this->_var['color']['attr_value']; ?></option>
            <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
        </select>
        <input type="text" size="40" value="<?php echo $this->_var['lang']['img_file']; ?>" style="color:#aaa;" 
            onfocus="if (this.value == '<?php echo $this->_var['lang']['img_file']; ?>'){this.value='http://';this.style.color='#000';}" 
            name="img_file[]"/>
        排序:<input type="number" name="sort_order[]" value="10"/>
    </td>
</tr>

</table>

<!-- JS代码保持不变 -->

<!-- 同步标签的JS函数：基于父级容器范围同步 -->
<script type="text/javascript">
// 同步已有图片的alt标签勾选状态（仅当前图片卡片内）
function syncAltTag(checkbox) {
    // 获取当前复选框的核心信息
    var tagId = checkbox.getAttribute('data-tag-id');
    var isChecked = checkbox.checked;
    var type = checkbox.getAttribute('data-type');
    var targetType = type === 'cn' ? 'en' : 'cn';
    
    // 找到当前图片卡片（父容器），只在这个范围内查找对应标签
    var parentCard = checkbox.closest('.gallery-item');
    if (!parentCard) return;
    
    // 在当前卡片内找对应标签ID和类型的复选框
    var targetCheckbox = parentCard.querySelector(
        'input[data-tag-id="' + tagId + '"][data-type="' + targetType + '"]'
    );
    
    if (targetCheckbox) {
        targetCheckbox.checked = isChecked;
    }
}

// 同步新增图片的alt标签勾选状态（仅当前新增行内）
function syncNewAltTag(checkbox) {
    // 获取当前复选框的核心信息
    var tagId = checkbox.getAttribute('data-tag-id');
    var isChecked = checkbox.checked;
    var type = checkbox.getAttribute('data-type');
    var targetType = type === 'cn' ? 'en' : 'cn';
    
    // 找到当前新增图片行（父容器），只在这个范围内查找对应标签
    var parentRow = checkbox.closest('.new-gallery-item');
    if (!parentRow) return;
    
    // 在当前行内找对应标签ID和类型的复选框
    var targetCheckbox = parentRow.querySelector(
        'input[data-tag-id="' + tagId + '"][data-type="' + targetType + '"]'
    );
    
    if (targetCheckbox) {
        targetCheckbox.checked = isChecked;
    }
}
</script>
<!--相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊相冊-->
<!-- 视频地址  -->
        <table width="90%" id="video-table" style="display:none" align="center">
          <!-- 鍥剧墖鍒楄〃 -->
          <?php $_from = $this->_var['video_list']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('i', 'video');if (count($_from)):
    foreach ($_from AS $this->_var['i'] => $this->_var['video']):
?>
          <tr>
            <td>
              
              <a href="javascript:;" onclick="removeImg_t(this)">[-]</a>
               
             标题： <input type="text" name="video_title[]" size="20" value="<?php echo $this->_var['video']['video_title']; ?>" />
             视频分享代码:<textarea rows="2" cols="30" name="video_content[]" ><?php echo $this->_var['video']['video_content']; ?></textarea>  
             排序：<input type="text" name="video_orderby[]" size="20"  value="<?php echo $this->_var['video']['order_by']; ?>"/>   
             
             
            </td>
          </tr>
           <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
          <tr><td>&nbsp;</td></tr>
          <!-- 涓婁紶鍥剧墖 -->
          <tr>
            <td>
              <a href="javascript:;" onclick="addImg_t(this)">[+]</a>
              标题： <input type="text" name="video_title[]" size="20" />
             视频分享代码:<textarea rows="2" cols="30" name="video_content[]"></textarea>  
             排序：<input type="text" name="video_orderby[]" size="20" />     
             </td>
          </tr>
        </table>
<!-- 视频地址  -->
        <!-- 鍏宠仈鍟嗗搧 -->
        <table width="90%" id="linkgoods-table" style="display:none" align="center">
          <!-- 鍟嗗搧鎼滅储 -->
          <tr>
            <td colspan="3">
              <img src="images/icon_search.gif" width="26" height="22" border="0" alt="SEARCH" />
              <select name="cat_id1"><option value="0"><?php echo $this->_var['lang']['all_category']; ?><?php echo $this->_var['cat_list']; ?></select>
              <select name="brand_id1"><option value="0"><?php echo $this->_var['lang']['all_brand']; ?><?php echo $this->html_options(array('options'=>$this->_var['brand_list'])); ?></select>
              <input type="text" name="keyword1" />
              <input type="button" value="<?php echo $this->_var['lang']['button_search']; ?>"  class="button"
                onclick="searchGoods(sz1, 'cat_id1','brand_id1','keyword1')" />
            </td>
          </tr>
          <!-- 鍟嗗搧鍒楄〃 -->
          <tr>
            <th><?php echo $this->_var['lang']['all_goods']; ?></th>
            <th><?php echo $this->_var['lang']['handler']; ?></th>
            <th><?php echo $this->_var['lang']['link_goods']; ?></th>
          </tr>
          <tr>
            <td width="42%">
              <select name="source_select1" size="20" style="width:100%" ondblclick="sz1.addItem(false, 'add_link_goods', goodsId, this.form.elements['is_single'][0].checked)" multiple="true">
              </select>
            </td>
            <td align="center">
              <p><input name="is_single" type="radio" value="1" checked="checked" /><?php echo $this->_var['lang']['single']; ?><br /><input name="is_single" type="radio" value="0" /><?php echo $this->_var['lang']['double']; ?></p>
              <p><input type="button" value=">>" onclick="sz1.addItem(true, 'add_link_goods', goodsId, this.form.elements['is_single'][0].checked)" class="button" /></p>
              <p><input type="button" value=">" onclick="sz1.addItem(false, 'add_link_goods', goodsId, this.form.elements['is_single'][0].checked)" class="button" /></p>
              <p><input type="button" value="<" onclick="sz1.dropItem(false, 'drop_link_goods', goodsId, elements['is_single'][0].checked)" class="button" /></p>
              <p><input type="button" value="<<" onclick="sz1.dropItem(true, 'drop_link_goods', goodsId, elements['is_single'][0].checked)" class="button" /></p>
            </td>
            <td width="42%">
              <select name="target_select1" size="20" style="width:100%" multiple ondblclick="sz1.dropItem(false, 'drop_link_goods', goodsId, elements['is_single'][0].checked)">
                <?php $_from = $this->_var['link_goods_list']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'link_goods');if (count($_from)):
    foreach ($_from AS $this->_var['link_goods']):
?>
                <option value="<?php echo $this->_var['link_goods']['goods_id']; ?>"><?php echo $this->_var['link_goods']['goods_name']; ?></option>
                <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
              </select>
            </td>
          </tr>
        </table>

        <!-- 閰嶄欢 -->
        <table width="90%" id="groupgoods-table" style="display:none" align="center">
          <!-- 鍟嗗搧鎼滅储 -->
          <tr>
            <td colspan="3">
              <img src="images/icon_search.gif" width="26" height="22" border="0" alt="SEARCH" />
              <select name="cat_id2"><option value="0"><?php echo $this->_var['lang']['all_category']; ?><?php echo $this->_var['cat_list']; ?></select>
              <select name="brand_id2"><option value="0"><?php echo $this->_var['lang']['all_brand']; ?><?php echo $this->html_options(array('options'=>$this->_var['brand_list'])); ?></select>
              <input type="text" name="keyword2" />
              <input type="button" value="<?php echo $this->_var['lang']['button_search']; ?>" onclick="searchGoods(sz2, 'cat_id2', 'brand_id2', 'keyword2')" class="button" />
            </td>
          </tr>
          <!-- 鍟嗗搧鍒楄〃 -->
          <tr>
            <th><?php echo $this->_var['lang']['all_goods']; ?></th>
            <th><?php echo $this->_var['lang']['handler']; ?></th>
            <th><?php echo $this->_var['lang']['group_goods']; ?></th>
          </tr>
          <tr>
            <td width="42%">
              <select name="source_select2" size="20" style="width:100%" onchange="sz2.priceObj.value = this.options[this.selectedIndex].id" ondblclick="sz2.addItem(false, 'add_group_goods', goodsId, this.form.elements['price2'].value)">
              </select>
            </td>
            <td align="center">
              <p><?php echo $this->_var['lang']['price']; ?><br /><input name="price2" type="text" size="6" /></p>
              <p><input type="button" value=">" onclick="sz2.addItem(false, 'add_group_goods', goodsId, this.form.elements['price2'].value)" class="button" /></p>
              <p><input type="button" value="<" onclick="sz2.dropItem(false, 'drop_group_goods', goodsId, elements['is_single'][0].checked)" class="button" /></p>
              <p><input type="button" value="<<" onclick="sz2.dropItem(true, 'drop_group_goods', goodsId, elements['is_single'][0].checked)" class="button" /></p>
            </td>
            <td width="42%">
              <select name="target_select2" size="20" style="width:100%" multiple ondblclick="sz2.dropItem(false, 'drop_group_goods', goodsId, elements['is_single'][0].checked)">
                <?php $_from = $this->_var['group_goods_list']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'group_goods');if (count($_from)):
    foreach ($_from AS $this->_var['group_goods']):
?>
                <option value="<?php echo $this->_var['group_goods']['goods_id']; ?>"><?php echo $this->_var['group_goods']['goods_name']; ?></option>
                <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
              </select>
            </td>
          </tr>
        </table>

        <!-- 鍏宠仈鏂囩珷 -->
        <table width="90%" id="article-table" style="display:none" align="center">
          <!-- 鏂囩珷鎼滅储 -->
          <tr>
            <td colspan="3">
              <img src="images/icon_search.gif" width="26" height="22" border="0" alt="SEARCH" />
              <?php echo $this->_var['lang']['article_title']; ?> <input type="text" name="article_title" />
              <input type="button" value="<?php echo $this->_var['lang']['button_search']; ?>" onclick="searchArticle()" class="button" />
            </td>
          </tr>
          <!-- 鏂囩珷鍒楄〃 -->
          <tr>
            <th><?php echo $this->_var['lang']['all_article']; ?></th>
            <th><?php echo $this->_var['lang']['handler']; ?></th>
            <th><?php echo $this->_var['lang']['goods_article']; ?></th>
          </tr>
          <tr>
            <td width="45%">
              <select name="source_select3" size="20" style="width:100%" multiple ondblclick="sz3.addItem(false, 'add_goods_article', goodsId, this.form.elements['price2'].value)">
              </select>
            </td>
            <td align="center">
              <p><input type="button" value=">>" onclick="sz3.addItem(true, 'add_goods_article', goodsId, this.form.elements['price2'].value)" class="button" /></p>
              <p><input type="button" value=">" onclick="sz3.addItem(false, 'add_goods_article', goodsId, this.form.elements['price2'].value)" class="button" /></p>
              <p><input type="button" value="<" onclick="sz3.dropItem(false, 'drop_goods_article', goodsId, elements['is_single'][0].checked)" class="button" /></p>
              <p><input type="button" value="<<" onclick="sz3.dropItem(true, 'drop_goods_article', goodsId, elements['is_single'][0].checked)" class="button" /></p>
            </td>
            <td width="45%">
              <select name="target_select3" size="20" style="width:100%" multiple ondblclick="sz3.dropItem(false, 'drop_goods_article', goodsId, elements['is_single'][0].checked)">
                <?php $_from = $this->_var['goods_article_list']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'goods_article');if (count($_from)):
    foreach ($_from AS $this->_var['goods_article']):
?>
                <option value="<?php echo $this->_var['goods_article']['article_id']; ?>"><?php echo $this->_var['goods_article']['title']; ?></option>
                <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
              </select>
            </td>
          </tr>
          
        </table>

        <div class="button-div">
          <input type="hidden" name="goods_id" value="<?php echo $this->_var['goods']['goods_id']; ?>" />
          <?php if ($this->_var['code'] != ''): ?>
          <input type="hidden" name="extension_code" value="<?php echo $this->_var['code']; ?>" />
          <?php endif; ?>
          <input type="button" value="<?php echo $this->_var['lang']['button_submit']; ?>" class="button" onclick="validate('<?php echo $this->_var['goods']['goods_id']; ?>')" id="tijiaobutton" />
          <input type="reset" value="<?php echo $this->_var['lang']['button_reset']; ?>" class="button" />
        </div>
        <input type="hidden" name="act" value="<?php echo $this->_var['form_act']; ?>" />
      </form>
    </div>
</div>
<!-- end goods form -->

<script type="text/javascript" src="/admin/js/validator.js"></script>
<script type="text/javascript" src="/admin/js/tab.js"></script>
<script type="text/javascript">
(function(){
  var tabbar = document.getElementById("tabbar-div");
  if (!tabbar) return;
  function getTabSpan(el) {
    while (el && el !== tabbar) {
      if (el.nodeType === 1 && el.tagName && el.tagName.toLowerCase() === "span" && el.id && el.id.indexOf("-tab") >= 0) return el;
      el = el.parentNode;
    }
    return null;
  }
  tabbar.onclick = function(e) {
    e = e || window.event;
    var target = e.target || e.srcElement;
    var obj = getTabSpan(target);
    if (!obj || obj.className === "tab-front") return;
    var tabId = obj.id;
    var dash = tabId.lastIndexOf("-");
    if (dash < 0) return;
    var tableId = tabId.substring(0, dash) + "-table";
    var tables = document.getElementsByTagName("table");
    for (var i = 0; i < tables.length; i++) {
      if (tables[i].id === tableId) tables[i].style.display = (document.all ? "block" : "table");
      else if (tables[i].id && /-table$/.test(tables[i].id)) tables[i].style.display = "none";
    }
    var spans = tabbar.getElementsByTagName("span");
    for (var j = 0; j < spans.length; j++) {
      spans[j].className = (spans[j] === obj) ? "tab-front" : "tab-back";
    }
  };
  tabbar.onmouseover = function(e) {
    e = e || window.event;
    var obj = getTabSpan(e.target || e.srcElement);
    if (obj && obj.className === "tab-back") obj.className = "tab-hover";
  };
  tabbar.onmouseout = function(e) {
    e = e || window.event;
    var obj = getTabSpan(e.target || e.srcElement);
    if (obj && obj.className === "tab-hover") obj.className = "tab-back";
  };
})();
</script>
<script language="JavaScript">
  var goodsId = '<?php echo $this->_var['goods']['goods_id']; ?>';
  var elements = document.forms['theForm'].elements;
  var sz1 = new SelectZone(1, elements['source_select1'], elements['target_select1']);
  var sz2 = new SelectZone(2, elements['source_select2'], elements['target_select2'], elements['price2']);
  var sz3 = new SelectZone(1, elements['source_select3'], elements['target_select3']);
  var marketPriceRate = <?php echo empty($this->_var['cfg']['market_price_rate']) ? '1' : $this->_var['cfg']['market_price_rate']; ?>;
  var integralPercent = <?php echo empty($this->_var['cfg']['integral_percent']) ? '0' : $this->_var['cfg']['integral_percent']; ?>;

  
  onload = function()
  {
      handlePromote(document.forms['theForm'].elements['is_promote'].checked);

      if (document.forms['theForm'].elements['auto_thumb'])
      {
          handleAutoThumb(document.forms['theForm'].elements['auto_thumb'].checked);
      }

      // 妫€鏌ユ柊璁㈠崟
      startCheckOrder();
      
      <?php $_from = $this->_var['user_rank_list']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'item');if (count($_from)):
    foreach ($_from AS $this->_var['item']):
?>
      set_price_note(<?php echo $this->_var['item']['rank_id']; ?>);
      <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
      
      document.forms['theForm'].reset();
  }


// 更新关键字字段的函数
function updateKeywordsField() {
    var tagCheckboxes = document.getElementsByName('tag_ids[]');
    var selectedNames = [];
    var selectedIds = [];
    
    for (var i = 0; i < tagCheckboxes.length; i++) {
        if (tagCheckboxes[i].checked) {
            selectedNames.push(tagCheckboxes[i].getAttribute('data-name'));
            selectedIds.push(tagCheckboxes[i].value);
        }
    }
    
    // 更新关键字输入框
    //document.getElementById('keywords').value = selectedNames.join(',');
    // 更新隐藏字段
    document.getElementById('selected_tag_names').value = selectedNames.join(',');
    document.getElementById('selected_tag_ids').value = selectedIds.join(',');
}

// 页面加载时初始化关键字字段
document.addEventListener('DOMContentLoaded', function() {
    updateKeywordsField();
});


  function syncGoodsEditorToTextarea() {
    try {
      var ed = typeof UE !== 'undefined' && UE.getEditor('goods_desc');
      var edEn = typeof UE !== 'undefined' && UE.getEditor('goods_desc_en');
      if (ed && ed.isReady) {
        var ta = document.forms['theForm'] && document.forms['theForm'].elements['goods_desc'];
        if (ta) ta.value = ed.getContent(null, null, true);
      }
      if (edEn && edEn.isReady) {
        var taEn = document.forms['theForm'] && document.forms['theForm'].elements['goods_desc_en'];
        if (taEn) taEn.value = edEn.getContent(null, null, true);
      }
    } catch (e) {console.error('syncGoodsEditorToTextarea', e);}
  }
  function validate(goods_id)
  {
      var validator = new Validator('theForm');
      var goods_sn  = document.forms['theForm'].elements['goods_sn'].value;
document.getElementById('tijiaobutton').disabled= true;
alert('已提交，請勿重複!耐心等待。成功後會跳轉頁面');
      validator.required('goods_name', goods_name_not_null);
	 
	 
	 var goods_name_en = document.getElementById('goods_name_en');
    if (!goods_name_en.value.trim()) {
        alert('请填写英文名');
        document.getElementById('tijiaobutton').disabled = false;
        return false;
    }
	 
      if (document.forms['theForm'].elements['cat_id'].value == 0)
      {
          validator.addErrorMsg(goods_cat_not_null);
      }
	  if (document.forms['theForm'].elements['suppliers_id'].value == 0)
      {
          validator.addErrorMsg('供銷商必須選擇');
      }
	  if (document.forms['theForm'].elements['country_id'].value == 0)
      {
          validator.addErrorMsg('商品國家必須選擇');
      }
	  if (document.forms['theForm'].elements['is_jimai'].value == 1)
      {
		  if(document.forms['theForm'].elements['fen_cheng'].value == '')
			  {
         		 validator.addErrorMsg('分成數必須填寫');
			  }else
			 {
				  validator.isNumber('fen_cheng', '分成不是數字', true); 
			 }
      }

	  
	  var tagCheckboxes = document.getElementsByName('tag_ids[]');
    var tagChecked = false;
    var selectedTags = [];
    
    for (var i = 0; i < tagCheckboxes.length; i++) {
        if (tagCheckboxes[i].checked) {
            //tagChecked = true;
           // selectedTags.push(tagCheckboxes[i].value);
           // break;
        }
    }
    
    if (!tagChecked) {
        //alert('请至少选择一个商品标签');
        //document.getElementById('tijiaobutton').disabled = false;
        //return false;
    }
    
    // 验证关键字字段（由标签自动生成）
    var keywordsField = document.getElementById('keywords');
    if (!keywordsField.value.trim()) {
        alert('关键字不能为空，请选择勾选后自动生成');
        document.getElementById('tijiaobutton').disabled = false;
        return false;
    }
	  
	  
	  
	  var len = document.forms["theForm"].areaid_online.length; 
	  var checked = false; 
	  for (i = 0; i < len; i++) 
	  { 
	      if (document.forms["theForm"].areaid_online[i].checked == true) 
	      { 
	          checked = true; 
	          break; 
	      } 
	  } 
	  if (!checked) 
	  { 
		  alert("請選店鋪");
	      return false; 
	  }
	   
	  if(document.forms["theForm"].add_attr.checked){
		  var va_len = document.forms["theForm"].va.length;
		   var attr_len = document.forms['theForm'].elements['attr_id_list[]'];
		  var va_num = 0;
		  var attr_idlist = new Array();
		  for (i = 0; i < va_len; i++) 
		  { 
			  if (document.forms["theForm"].va[i].value == 1) 
			  { 
			  	  attr_idlist[va_num] = attr_len[i].value;
				  va_num+=1;
			  } 
		  }
		  if(va_num == 0){
			  alert('请选择一个默认属性');
			  return false;
		  }
		  var su = 0;
		  for (i = 0; i < attr_idlist.length; i++) 
		  {
			  for (j = i+1; j < attr_idlist.length; j++) 
			  {
				  if(attr_idlist[i] == attr_idlist[j]){
					  su++;
				  }
			  }
		  }
		  if(su){
			  alert('每组新类型属性只能选一个默认');
			  return false; 
		  }
	  }
	  
	  //return false; 
	  


	  
      checkVolumeData("1",validator);

      validator.required('shop_price', shop_price_not_null);
      validator.isNumber('shop_price', shop_price_not_number, true);
      validator.isNumber('market_price', market_price_not_number, false);
      if (document.forms['theForm'].elements['is_promote'].checked)
      {
          validator.required('promote_start_date', promote_start_not_null);
          validator.required('promote_end_date', promote_end_not_null);
          validator.islt('promote_start_date', 'promote_end_date', promote_not_lt);
      }

      if (document.forms['theForm'].elements['goods_number'] != undefined)
      {
          validator.isInt('goods_number', goods_number_not_int, false);
          validator.isInt('warn_number', warn_number_not_int, false);
      }

      var callback = function(res)
     {
      if (res.error > 0)
      {
        alert("<?php echo $this->_var['lang']['goods_sn_exists']; ?>");
		document.getElementById('tijiaobutton').disabled = false;
      }
      else
      {
         if(validator.passed())
         {
         syncGoodsEditorToTextarea();
         document.forms['theForm'].submit();
         }
      }
  }
  
  var aa_len = document.getElementsByName('attr_value_list[]').length;
  var attr_aa = document.getElementsByName('attr_value_list[]');
  
  for(var i=0;i<aa_len;i++){
	  attr_aa[i].disabled = '';
  }
  
  
    Ajax.call('goods.php?is_ajax=1&act=check_goods_sn', "goods_sn=" + goods_sn + "&goods_id=" + goods_id, callback, "GET", "JSON");
}

  /**
   * 鍒囨崲鍟嗗搧绫诲瀷
   */
  function getAttrList(goodsId)
  {
      var selGoodsType = document.forms['theForm'].elements['goods_type'];

      if (selGoodsType != undefined)
      {
          var goodsType = selGoodsType.options[selGoodsType.selectedIndex].value;

          Ajax.call('goods.php?is_ajax=1&act=get_attr', 'goods_id=' + goodsId + "&goods_type=" + goodsType, setAttrList, "GET", "JSON");
      }
  }

  function setAttrList(result, text_result)
  {
    document.getElementById('tbody-goodsAttr').innerHTML = result.content;
  }

  function neirong()
  {
	  if(document.forms['theForm'].elements['is_jimai'].value == 1)
	  {
		  document.getElementById('fencheng').style.display = "";
	  }else
	  {
		  document.getElementById('fencheng').style.display = "none";
	  }
  }
  
  /**
   * 鎸夋瘮渚嬭?绠椾环鏍
   * @param   string  inputName   杈撳叆妗嗗悕绉
   * @param   float   rate        姣斾緥
   * @param   string  priceName   浠锋牸杈撳叆妗嗗悕绉帮紙濡傛灉娌℃湁锛屽彇shop_price锛
   */
  function computePrice(inputName, rate, priceName)
  {
      var shopPrice = priceName == undefined ? document.forms['theForm'].elements['shop_price'].value : document.forms['theForm'].elements[priceName].value;
      shopPrice = Utils.trim(shopPrice) != '' ? parseFloat(shopPrice)* rate : 0;
      if(inputName == 'integral')
      {
          shopPrice = parseInt(shopPrice);
      }
      shopPrice += "";

      n = shopPrice.lastIndexOf(".");
      if (n > -1)
      {
          shopPrice = shopPrice.substr(0, n + 3);
      }

      if (document.forms['theForm'].elements[inputName] != undefined)
      {
          document.forms['theForm'].elements[inputName].value = shopPrice;
      }
      else
      {
          document.getElementById(inputName).value = shopPrice;
      }
  }

  /**
   * 璁剧疆浜嗕竴涓?晢鍝佷环鏍硷紝鏀瑰彉甯傚満浠锋牸銆佺Н鍒嗕互鍙婁細鍛樹环鏍
   */
  function priceSetted()
  {
    computePrice('market_price', marketPriceRate);
    computePrice('integral', 0);
    
    <?php $_from = $this->_var['user_rank_list']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'item');if (count($_from)):
    foreach ($_from AS $this->_var['item']):
?>
    set_price_note(<?php echo $this->_var['item']['rank_id']; ?>);
    <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
    
  }

  /**
   * 璁剧疆浼氬憳浠锋牸娉ㄩ噴
   */
  function set_price_note(rank_id)
  {
    var shop_price = parseFloat(document.forms['theForm'].elements['shop_price'].value);

    var rank = new Array();
    
    <?php $_from = $this->_var['user_rank_list']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'item');if (count($_from)):
    foreach ($_from AS $this->_var['item']):
?>
    rank[<?php echo $this->_var['item']['rank_id']; ?>] = <?php echo empty($this->_var['item']['discount']) ? '100' : $this->_var['item']['discount']; ?>;
    <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
    
    if (shop_price >0 && rank[rank_id] && document.getElementById('rank_' + rank_id) && parseInt(document.getElementById('rank_' + rank_id).value) == -1)
    {
      var price = parseInt(shop_price * rank[rank_id] + 0.5) / 100;
      if (document.getElementById('nrank_' + rank_id))
      {
        document.getElementById('nrank_' + rank_id).innerHTML = '(' + price + ')';
      }
    }
    else
    {
      if (document.getElementById('nrank_' + rank_id))
      {
        document.getElementById('nrank_' + rank_id).innerHTML = '';
      }
    }
  }

  /**
   * 鏍规嵁甯傚満浠锋牸锛岃?绠楀苟鏀瑰彉鍟嗗簵浠锋牸銆佺Н鍒嗕互鍙婁細鍛樹环鏍
   */
  function marketPriceSetted()
  {
    computePrice('shop_price', 1/marketPriceRate, 'market_price');
    computePrice('integral', integralPercent / 100);
    
    <?php $_from = $this->_var['user_rank_list']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }; $this->push_vars('', 'item');if (count($_from)):
    foreach ($_from AS $this->_var['item']):
?>
    set_price_note(<?php echo $this->_var['item']['rank_id']; ?>);
    <?php endforeach; endif; unset($_from); ?><?php $this->pop_vars();; ?>
    
  }

  /**
   * 鏂板?涓€涓??鏍
   */
  function addSpec(obj)
  {
      var src   = obj.parentNode.parentNode;
      var idx   = rowindex(src);
      var tbl   = document.getElementById('attrTable');
      var row   = tbl.insertRow(idx + 1);
      var cell1 = row.insertCell(-1);
      var cell2 = row.insertCell(-1);
      var regx  = /<a([^>]+)<\/a>/i;

      cell1.className = 'label';
      cell1.innerHTML = src.childNodes[0].innerHTML.replace(/(.*)(addSpec)(.*)(\[)(\+)/i, "$1removeSpec$3$4-");
      //cell2.innerHTML = src.childNodes[1].innerHTML.replace(/readOnly([^\s|>]*)/i, '');
	  cell2.innerHTML = src.childNodes[1].innerHTML.replace(/readonly([^\s|>]*)/i, '');
	  cell2.innerHTML = cell2.innerHTML.replace(/disabled([^\s|>]*)/i, '');
  }

  /**
   * 鍒犻櫎瑙勬牸鍊
   */
  function removeSpec(obj)
  {
      var row = rowindex(obj.parentNode.parentNode);
      var tbl = document.getElementById('attrTable');

      tbl.deleteRow(row);
  }

  /**
   * 澶勭悊瑙勬牸
   */
  function handleSpec()
  {
      var elementCount = document.forms['theForm'].elements.length;
      for (var i = 0; i < elementCount; i++)
      {
          var element = document.forms['theForm'].elements[i];
          if (element.id.substr(0, 5) == 'spec_')
          {
              var optCount = element.options.length;
              var value = new Array(optCount);
              for (var j = 0; j < optCount; j++)
              {
                  value[j] = element.options[j].value;
              }

              var hiddenSpec = document.getElementById('hidden_' + element.id);
              hiddenSpec.value = value.join(String.fromCharCode(13)); // 鐢ㄥ洖杞﹂敭闅斿紑姣忎釜瑙勬牸
          }
      }
      return true;
  }

  function handlePromote(checked)
  {
	 
      document.forms['theForm'].elements['promote_price'].disabled = !checked;
      document.forms['theForm'].elements['selbtn1'].disabled = !checked;
      document.forms['theForm'].elements['selbtn2'].disabled = !checked;
      if(checked)
    	  {
    	  	//document.getElementById('canyudp').style.display = '';
    	  }else
    	  {
    		 // document.getElementById('canyudp').style.display = 'none'; 
    	  }
     
  }

  function handleAutoThumb(checked)
  {
      document.forms['theForm'].elements['goods_thumb'].disabled = checked;
      document.forms['theForm'].elements['goods_thumb_url'].disabled = checked;
  }

  /**
   * 蹇?€熸坊鍔犲搧鐗
   */
  function rapidBrandAdd(conObj)
  {
      var brand_div = document.getElementById("brand_add");

      if(brand_div.style.display != '')
      {
          var brand =document.forms['theForm'].elements['addedBrandName'];
          brand.value = '';
          brand_div.style.display = '';
      }
  }

  function hideBrandDiv()
  {
      var brand_add_div = document.getElementById("brand_add");
      if(brand_add_div.style.display != 'none')
      {
          brand_add_div.style.display = 'none';
      }
  }

  function goBrandPage()
  {
      if(confirm(go_brand_page))
      {
          window.location.href='brand.php?act=add';
      }
      else
      {
          return;
      }
  }

  function rapidCatAdd()
  {
      var cat_div = document.getElementById("category_add");

      if(cat_div.style.display != '')
      {
          var cat =document.forms['theForm'].elements['addedCategoryName'];
          cat.value = '';
          cat_div.style.display = '';
      }
  }

  function addBrand()
  {
      var brand = document.forms['theForm'].elements['addedBrandName'];
      if(brand.value.replace(/^\s+|\s+$/g, '') == '')
      {
          alert(brand_cat_not_null);
          return;
      }

      var params = 'brand=' + brand.value;
      Ajax.call('brand.php?is_ajax=1&act=add_brand', params, addBrandResponse, 'GET', 'JSON');
  }

  function addBrandResponse(result)
  {
      if (result.error == '1' && result.message != '')
      {
          alert(result.message);
          return;
      }

      var brand_div = document.getElementById("brand_add");
      brand_div.style.display = 'none';

      var response = result.content;

      var selCat = document.forms['theForm'].elements['brand_id'];
      var opt = document.createElement("OPTION");
      opt.value = response.id;
      opt.selected = true;
      opt.text = response.brand;

      if (Browser.isIE)
      {
          selCat.add(opt);
      }
      else
      {
          selCat.appendChild(opt);
      }

      return;
  }

  function addCategory()
  {
      var parent_id = document.forms['theForm'].elements['cat_id'];
      var cat = document.forms['theForm'].elements['addedCategoryName'];
      if(cat.value.replace(/^\s+|\s+$/g, '') == '')
      {
          alert(category_cat_not_null);
          return;
      }

      var params = 'parent_id=' + parent_id.value;
      params += '&cat=' + cat.value;
      Ajax.call('category.php?is_ajax=1&act=add_category', params, addCatResponse, 'GET', 'JSON');
  }

  function hideCatDiv()
  {
      var category_add_div = document.getElementById("category_add");
      if(category_add_div.style.display != null)
      {
          category_add_div.style.display = 'none';
      }
  }

  function addCatResponse(result)
  {
      if (result.error == '1' && result.message != '')
      {
          alert(result.message);
          return;
      }

      var category_add_div = document.getElementById("category_add");
      category_add_div.style.display = 'none';

      var response = result.content;

      var selCat = document.forms['theForm'].elements['cat_id'];
      var opt = document.createElement("OPTION");
      opt.value = response.id;
      opt.selected = true;
      opt.innerHTML = response.cat;

      //鑾峰彇瀛愬垎绫荤殑绌烘牸鏁
      var str = selCat.options[selCat.selectedIndex].text;
      var temp = str.replace(/^\s+/g, '');
      var lengOfSpace = str.length - temp.length;
      if(response.parent_id != 0)
      {
          lengOfSpace += 4;
      }
      for (i = 0; i < lengOfSpace; i++)
      {
          opt.innerHTML = '&nbsp;' + opt.innerHTML;
      }

      for (i = 0; i < selCat.length; i++)
      {
          if(selCat.options[i].value == response.parent_id)
          {
              if(i == selCat.length)
              {
                  if (Browser.isIE)
                  {
                      selCat.add(opt);
                  }
                  else
                  {
                      selCat.appendChild(opt);
                  }
              }
              else
              {
                  selCat.insertBefore(opt, selCat.options[i + 1]);
              }
              //opt.selected = true;
              break;
          }

      }

      return;
  }

    function goCatPage()
    {
        if(confirm(go_category_page))
        {
            window.location.href='category.php?act=add';
        }
        else
        {
            return;
        }
    }


  /**
   * 鍒犻櫎蹇?€熷垎绫
   */
  function removeCat()
  {
      if(!document.forms['theForm'].elements['parent_cat'] || !document.forms['theForm'].elements['new_cat_name'])
      {
          return;
      }

      var cat_select = document.forms['theForm'].elements['parent_cat'];
      var cat = document.forms['theForm'].elements['new_cat_name'];

      cat.parentNode.removeChild(cat);
      cat_select.parentNode.removeChild(cat_select);
  }

  /**
   * 鍒犻櫎蹇?€熷搧鐗
   */
  function removeBrand()
  {
      if (!document.forms['theForm'].elements['new_brand_name'])
      {
          return;
      }

      var brand = document.theForm.new_brand_name;
      brand.parentNode.removeChild(brand);
  }

  /**

   * 娣诲姞鎵╁睍鍒嗙被
   */
  function addOtherCat(conObj)
  {
      var sel = document.createElement("SELECT");
      var selCat = document.forms['theForm'].elements['cat_id'];

      for (i = 0; i < selCat.length; i++)
      {
          var opt = document.createElement("OPTION");
          opt.text = selCat.options[i].text;
          opt.value = selCat.options[i].value;
          if (Browser.isIE)
          {
              sel.add(opt);
          }
          else
          {
              sel.appendChild(opt);
          }
      }
      conObj.appendChild(sel);
      sel.name = "other_cat[]";
      sel.onChange = function() {checkIsLeaf(this);};
  }

  /* 鍏宠仈鍟嗗搧鍑芥暟 */
  function searchGoods(szObject, catId, brandId, keyword)
  {
      var filters = new Object;

      filters.cat_id = elements[catId].value;
      filters.brand_id = elements[brandId].value;
      filters.keyword = Utils.trim(elements[keyword].value);
      filters.exclude = document.forms['theForm'].elements['goods_id'].value;

      szObject.loadOptions('get_goods_list', filters);
  }

  /**
   * 鍏宠仈鏂囩珷鍑芥暟
   */
  function searchArticle()
  {
    var filters = new Object;

    filters.title = Utils.trim(elements['article_title'].value);

    sz3.loadOptions('get_article_list', filters);
  }

  /**
   * 鏂板?涓€涓?浘鐗
   */
// 全局变量，跟踪当前最大索引
function addImg(obj) {
    var src  = obj.parentNode.parentNode;
    var idx  = rowindex(src);
    var tbl  = document.getElementById('gallery-table');
    var row  = tbl.insertRow(idx + 1);
    var cell = row.insertCell(-1);
    
    // 创建新行，但不使用innerHTML，而是克隆节点
    var newRowHTML = src.cells[0].innerHTML;
    
    // 创建临时div来操作HTML
    var tempDiv = document.createElement('div');
    tempDiv.innerHTML = newRowHTML;
    
    // 计算新索引
    var allCheckboxes = document.querySelectorAll('input[name^="new_alt_tag_ids["]');
    var maxIndex = 0;
    for (var i = 0; i < allCheckboxes.length; i++) {
        var name = allCheckboxes[i].getAttribute('name') || '';
        var match = name.match(/new_alt_tag_ids\[(\d+)\]/);
        if (match) {
            var index = parseInt(match[1]);
            if (index > maxIndex) maxIndex = index;
        }
    }
    var newIndex = maxIndex + 1;
    
    // 修改复选框的name属性
    var checkboxes = tempDiv.querySelectorAll('input[type="checkbox"]');
    checkboxes.forEach(function(checkbox) {
        var name = checkbox.getAttribute('name') || '';
        if (name.includes('new_alt_tag_ids')) {
            if (name.includes('new_alt_tag_ids_en')) {
                checkbox.setAttribute('name', 'new_alt_tag_ids_en[' + newIndex + '][]');
            } else {
                checkbox.setAttribute('name', 'new_alt_tag_ids[' + newIndex + '][]');
            }
        }
        // 取消选中状态
        checkbox.checked = false;
    });
    
    // 修改链接文本和事件
    var link = tempDiv.querySelector('a[onclick*="addImg"]');
    if (link) {
        link.innerHTML = '[-]';
        link.setAttribute('onclick', 'removeImg(this)');
    }
    
    // 清空其他输入框
    var inputs = tempDiv.querySelectorAll('input[type="text"], input[type="number"]');
    inputs.forEach(function(input) {
        var name = input.getAttribute('name') || '';
        if (name === 'img_desc[]') {
            input.value = '';
        }
    });
    
    // 清空文件输入框
    var fileInput = tempDiv.querySelector('input[type="file"]');
    if (fileInput) {
        fileInput.value = '';
    }
    
    cell.innerHTML = tempDiv.innerHTML;
}

// 获取当前最大索引
function getCurrentIndex() {
    var maxIndex = 0;
    
    // 查找所有new_alt_tag_ids复选框
    var checkboxes = document.querySelectorAll('input[name^="new_alt_tag_ids["]');
    
    for (var i = 0; i < checkboxes.length; i++) {
        var name = checkboxes[i].name;
        var match = name.match(/new_alt_tag_ids\[(\d+)\]/);
        if (match) {
            var index = parseInt(match[1]);
            if (index > maxIndex) maxIndex = index;
        }
    }
    
    return maxIndex + 1;
}
  function addImg_t(obj)
  {
      var src  = obj.parentNode.parentNode;
      var idx  = rowindex(src);
      var tbl  = document.getElementById('video-table');
      var row  = tbl.insertRow(idx + 1);
      var cell = row.insertCell(-1);
      cell.innerHTML = src.cells[0].innerHTML.replace(/(.*)(addImg)(.*)(\[)(\+)/i, "$1removeImg$3$4-");
  }
  /**
   * 鍒犻櫎鍥剧墖涓婁紶
   */
  function removeImg(obj)
  {
      var row = rowindex(obj.parentNode.parentNode);
      var tbl = document.getElementById('gallery-table');

      tbl.deleteRow(row);
  }
  function removeImg_t(obj)
  {
      var row = rowindex(obj.parentNode.parentNode);
      var tbl = document.getElementById('video-table');

      tbl.deleteRow(row);
  }
  /**
   * 鍒犻櫎鍥剧墖
   */
  function dropImg(imgId)
  {
    Ajax.call('goods.php?is_ajax=1&act=drop_image', "img_id="+imgId, dropImgResponse, "GET", "JSON");
  }

  function dropImgResponse(result)
  {
      if (result.error == 0)
      {
          document.getElementById('gallery_' + result.content).style.display = 'none';
      }
  }
  function dropImg1(imgId)
  {
    Ajax.call('goods.php?is_ajax=1&act=drop_image1', "img_id="+imgId, dropImgResponse1, "GET", "JSON");
  }

  function dropImgResponse1(result)
  {
      if (result.error == 0)
      {
          alert('圖片已刪除');
      }
  }
  function dropImg2(imgId)
  {
    Ajax.call('goods.php?is_ajax=1&act=drop_image2', "img_id="+imgId, dropImgResponse2, "GET", "JSON");
  }

  function dropImgResponse2(result)
  {
      if (result.error == 0)
      {
          alert('圖片已刪除');
      }
  }
  function check(){
	  var checkbox = document.getElementById('fuwu');//
	  
	  if(checkbox.checked){
		  document.getElementById('fuwu1').style.display='';
		  document.getElementById('fuwu2').style.display='';
		  document.getElementById('fuwu3').style.display='';
		  document.getElementById('fuwu4').style.display='';
	    //选中了
	  }else{
	     //没选中
		  document.getElementById('fuwu1').style.display='none';
		  document.getElementById('fuwu2').style.display='none';
		  document.getElementById('fuwu3').style.display='none';
		  document.getElementById('fuwu4').style.display='none';
	  }
	}
  /**
   * 灏嗗競鍦轰环鏍煎彇鏁
   */
  function integral_market_price()
  {
    document.forms['theForm'].elements['market_price'].value = parseInt(document.forms['theForm'].elements['market_price'].value);
  }

   /**
   * 灏嗙Н鍒嗚喘涔伴?搴﹀彇鏁
   */
  function parseint_integral()
  {
    document.forms['theForm'].elements['integral'].value = parseInt(document.forms['theForm'].elements['integral'].value);
  }


  /**
  * 妫€鏌ヨ揣鍙锋槸鍚﹀瓨鍦
  */
  function checkGoodsSn(goods_sn, goods_id)
  {
    if (goods_sn == '')
    {
        document.getElementById('goods_sn_notice').innerHTML = "";
        return;
    }

    var callback = function(res)
    {
      if (res.error > 0)
      {
        document.getElementById('goods_sn_notice').innerHTML = res.message;
        document.getElementById('goods_sn_notice').style.color = "red";
      }
      else
      {
        document.getElementById('goods_sn_notice').innerHTML = "";
		document.getElementById('bao').style.display = "";
      }
    }
    Ajax.call('goods.php?is_ajax=1&act=check_goods_sn', "goods_sn=" + goods_sn + "&goods_id=" + goods_id, callback, "GET", "JSON");
  }

  function chead_bao(){
	  document.getElementById('bao').style.display = "";
  }

  function chead_bao2(){
    if(document.getElementById("bao")!=undefined){
    document.getElementById('bao').style.display = "";
    }
    var suppliers_id = document.forms['theForm'].elements['suppliers_id'].value;
    if(suppliers_id)
    {
        Ajax.call('suppliers.php?is_ajax=1&act=get_rate_list', 'suppliers_id=' + suppliers_id, getRateListResponse, 'GET', 'JSON');
    }
  }

  function getRateListResponse(result)
  {
     console.log(result);
     document.getElementById('rate_list').innerHTML = result.content;
  }

  /**
   * 鏂板?涓€涓?紭鎯犱环鏍
   */
  function addVolumePrice(obj)
  {
    var src      = obj.parentNode.parentNode;
    var tbl      = document.getElementById('tbody-volume');

    var validator  = new Validator('theForm');
    checkVolumeData("0",validator);
    if (!validator.passed())
    {
      return false;
    }

    var row  = tbl.insertRow(tbl.rows.length);
    var cell = row.insertCell(-1);
    cell.innerHTML = src.cells[0].innerHTML.replace(/(.*)(addVolumePrice)(.*)(\[)(\+)/i, "$1removeVolumePrice$3$4-");

    var number_list = document.getElementsByName("volume_number[]");
    var price_list  = document.getElementsByName("volume_price[]");

    number_list[number_list.length-1].value = "";
    price_list[price_list.length-1].value   = "";
  }
  function changeAction()
  {
      var frm = document.forms['theForm'];
  	  document.getElementById('fencheng').style.display=frm.elements['is_jimai'].value == '1' ? '' : 'none';
  	document.getElementById('fencheng1').style.display=frm.elements['is_jimai'].value == '1' ? '' : 'none';
  	//document.getElementById('fencheng3').style.display=frm.elements['is_jimai'].value == '1' ? '' : 'none';
  	
  	
  	
  }
  /**
   * 鍒犻櫎浼樻儬浠锋牸
   */
  function removeVolumePrice(obj)
  {
    var row = rowindex(obj.parentNode.parentNode);
    var tbl = document.getElementById('tbody-volume');

    tbl.deleteRow(row);
  }
 
  
  /**
   * 鏍￠獙浼樻儬鏁版嵁鏄?惁姝ｇ'
   */
  function checkVolumeData(isSubmit,validator)
  {
    var volumeNum = document.getElementsByName("volume_number[]");
    var volumePri = document.getElementsByName("volume_price[]");
    var numErrNum = 0;
    var priErrNum = 0;

    for (i = 0 ; i < volumePri.length ; i ++)
    {
      if ((isSubmit != 1 || volumeNum.length > 1) && numErrNum <= 0 && volumeNum.item(i).value == "")
      {
        validator.addErrorMsg(volume_num_not_null);
        numErrNum++;
      }

      if (numErrNum <= 0 && Utils.trim(volumeNum.item(i).value) != "" && ! Utils.isNumber(Utils.trim(volumeNum.item(i).value)))
      {
        validator.addErrorMsg(volume_num_not_number);
        numErrNum++;
      }

      if ((isSubmit != 1 || volumePri.length > 1) && priErrNum <= 0 && volumePri.item(i).value == "")
      {
        validator.addErrorMsg(volume_price_not_null);
        priErrNum++;
      }

      if (priErrNum <= 0 && Utils.trim(volumePri.item(i).value) != "" && ! Utils.isNumber(Utils.trim(volumePri.item(i).value)))
      {
        validator.addErrorMsg(volume_price_not_number);
        priErrNum++;
      }
    }
  }
  
  
  
  
  
	
	
	  function handlePromote3(checked)
	  {
		 

	      if(checked)
	    	  {
	    	  var ids = document.getElementsByName('area_shop_price[]');      
	    	    for (var i = 0; i < ids.length; i++)       
	    	    {             
	    	            ids[i].checked = true;      
	    	    }  
	    	  }else
	    	  {
	    		  var ids = document.getElementsByName('area_shop_price[]');      
		    	    for (var i = 0; i < ids.length; i++)       
		    	    {             
		    	            ids[i].checked = false;      
		    	    } 
	    	  }
	     
	  }
	  function handlePromote4(checked)
	  {
		 

	      if(checked)
	    	  {
	    	  var ids = document.getElementsByName('js_yd[]');      
	    	    for (var i = 0; i < ids.length; i++)       
	    	    {             
	    	            ids[i].checked = true;      
	    	    }  
	    	  }else
	    	  {
	    		  var ids = document.getElementsByName('js_yd[]');      
		    	    for (var i = 0; i < ids.length; i++)       
		    	    {             
		    	            ids[i].checked = false;      
		    	    } 
	    	  }
	     
	  }
function drop_priduct(goods_id)
{
	if (confirm('是否確空清空貨品列表'))
  {
     var callback = function(res)
    {
      if (res.error > 0)
      {
        alert(res.message);
      }
      else
      {
        document.getElementById('product_empty').innerHTML = '貨品列表清空成功！';
      }
    }
    Ajax.call('goods.php?is_ajax=1&act=drop_priduct', "goods_id=" + goods_id, callback, "GET", "JSON");
  }
}

function show_attr(){
	var add_attr = document.forms["theForm"].add_attr.checked;
	var ids = document.getElementsByName('va[]');      
	for (var i = 0; i < ids.length; i++)       
	{                 
		if(add_attr){
			ids[i].style.display = '';
		}else{
			ids[i].style.display = 'none';
		}
	} 
}
function show_edit(){
	var attr = document.forms["theForm"].show_edit_attr.checked;                      
		if(attr){
			document.getElementById('attr_add').style.display = 'none'; 
			document.getElementById('edit_attr').style.display = '';
		}else{
			document.getElementById('attr_add').style.display = ''; 
			document.getElementById('edit_attr').style.display = 'none';
		}
}

  che =  new Array();
  //-------商品属性搜索 开始 --------------------
  function allSpec_s(obj,val){   
      //验证是否只有一次点击
      if(che.length !== 0){
        for (var z = 0; z < che.length; z++) {
          if (che[z] == val) {
            alert("唯一属性只能点击一次");
            return false;
          }     
        }
        che.push(val);
      }
      else{
        che.push(val);
      }

      var sel_len =document.getElementById(val).length;// 长度
      var sel_lue =document.getElementById(val).value; // 选中值
      var options = document.getElementById(val).options;
      var selval_arr =  new Array();
      for(var j=0;j<sel_len;j++){
          var opt = options[j];
          selval_arr.push(opt.value);
      }

      var src   = obj.parentNode.parentNode;
      var idx   = rowindex(src); 
      var tbl   = document.getElementById('attrTable_s');

      selval_arr.shift(); //去除空值
      if(sel_lue !== ''){
        removeByValue(selval_arr, sel_lue);//去除重复值
      }
      for (var i=0;i<selval_arr.length;i++)
      {
        var row   = tbl.insertRow(idx + 1);
        var cell1 = row.insertCell(-1);
        var cell2 = row.insertCell(-1);
        cell1.className = 'label';
        cell1.innerHTML = src.childNodes[0].innerHTML.replace(/(.*)(\[\+)(.*)/i, "<a href='javascript:;' onclick='removeSpec_s(this)'>[-$3");
     
        //创建hidden input
        var inptype=document.createElement("input");
        inptype.setAttribute("name","attr_id_search_list[]");
        inptype.setAttribute("type","hidden");
        inptype.setAttribute("value",src.childNodes[1].getElementsByTagName("input")[0].value);

        //创建select
        var seltype=document.createElement("select");
        seltype.setAttribute("name","attr_value_search_list[]");
        var option = "<option value=''>請選擇...</option>"
        for (var k=0;k<selval_arr.length;k++){  
          if(selval_arr[k] == selval_arr[i]){
            option += "<option value="+selval_arr[k]+" selected>"+selval_arr[k]+"</option>";
          }
          else{
            option += "<option value="+selval_arr[k]+">"+selval_arr[k]+"</option>";
          }
        }
        if(sel_lue !== ''){
          option += "<option value="+sel_lue+">"+sel_lue+"</option>";
        }
        seltype.innerHTML=option;

        //创建hidden input
        var inptype2=document.createElement("input");
        inptype2.setAttribute("name","attr_by_search_list[]");
        inptype2.setAttribute("type","text");
        inptype2.setAttribute("value",i);
        inptype2.setAttribute("size",5); 
        inptype2.setAttribute("maxlength",10);

        cell2.appendChild(inptype);
        cell2.appendChild(seltype);
        cell2.innerHTML += '属性排序';
        cell2.appendChild(inptype2);
      }
  }

  function removeByValue(arr, val) {
    for(var i=0; i<arr.length; i++) {
      if(arr[i] == val) {
        arr.splice(i, 1);
        break;
      }
    }
  }

  //增加商品属性
  function addSpec_s(obj)
  {
      var src   = obj.parentNode.parentNode;
      var idx   = rowindex(src);  //返回某一行在表格的行集合中的位置
      var tbl   = document.getElementById('attrTable_s');
      var row   = tbl.insertRow(idx + 1);
      var cell1 = row.insertCell(-1); //表的一行的指定位置插入一个空的 <td> 元素。
      var cell2 = row.insertCell(-1);
      var regx  = /<a([^>]+)<\/a>/i;

      cell1.className = 'label';
      cell1.innerHTML = src.childNodes[0].innerHTML.replace(/(.*)(addSpec)(.*)(\[)(\+)/i, "<a href='javascript:;' onclick='removeSpec_s(this)'>[-]</a>");
      //cell2.innerHTML = src.childNodes[1].innerHTML.replace(/readOnly([^\s|>]*)/i, '');
    cell2.innerHTML = src.childNodes[1].innerHTML.replace(/readonly([^\s|>]*)/i, '');
    cell2.innerHTML = cell2.innerHTML.replace(/disabled([^\s|>]*)/i, '');
  }
  
  //移除商品属性
  function removeSpec_s(obj)
  {
      var row = rowindex(obj.parentNode.parentNode);
      var tbl = document.getElementById('attrTable_s');

      tbl.deleteRow(row);
  }

  //更改属性列表
  function getAttrSearchList(goodsId)
  {
      var selGoodsType = document.forms['theForm'].elements['goods_type_search'];

      if (selGoodsType != undefined)
      {
          var goodsType = selGoodsType.options[selGoodsType.selectedIndex].value;

          Ajax.call('goods.php?is_ajax=1&act=get_search_attr', 'goods_id=' + goodsId + "&goods_type=" + goodsType, setAttrSearchList, "GET", "JSON");
      }
  }
  //更改属性列表
  function getAttrShuruList(goodsId)
  {
      var selGoodsType = document.forms['theForm'].elements['goods_type_shuru'];

      if (selGoodsType != undefined)
      {
          var goodsType = selGoodsType.options[selGoodsType.selectedIndex].value;

          Ajax.call('goods.php?is_ajax=1&act=get_shuru_attr', 'goods_id=' + goodsId + "&goods_type=" + goodsType, setAttrShuruList, "GET", "JSON");
      }
  }
  
   function setAttrShuruList(result, text_result)
  {
    document.getElementById('tbody-goodsAttrshuru').innerHTML = result.content;
  }
  function setAttrSearchList(result, text_result)
  {
    document.getElementById('tbody-goodsAttrSearch').innerHTML = result.content;
  }

  
  //-------商品属性搜索 结束
  
  
// 原生JavaScript实现的筛选函数
function filterGalleryByColor(attr_id) {
  // 获取所有相册元素
  var galleryItems = document.querySelectorAll('[id^="gallery_"]');
  
  // 循环处理每个相册项
  for (var i = 0; i < galleryItems.length; i++) {
    var item = galleryItems[i];
    
    if (attr_id == 0) {
      // 显示全部
      item.style.display = 'block';
    } else {
      // 获取当前项的data-color属性值
      var itemColor = item.getAttribute('data-color') || '0';
      
      // 显示或隐藏
      item.style.display = (itemColor == attr_id) ? 'block' : 'none';
    }
  }
}

// 更新相册颜色属性的函数
function updateGalleryColor(selectObj, imgId) {
  var attrId = selectObj.value;
  var galleryElement = document.getElementById('gallery_' + imgId);
  
  if (galleryElement) {
    // 更新data-color属性
    galleryElement.setAttribute('data-color', attrId);
  }
}



</script>
<script type="text/javascript">
// 防止循环同步的标志
let isSyncing = false;

// 页面加载完成后初始化
document.addEventListener('DOMContentLoaded', function() {
    updateKeywordInputs();
    updateSelectionCount();
    
    // 为所有关键字复选框绑定事件
    var checkboxes = document.querySelectorAll('.keyword-checkbox');
    checkboxes.forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            syncCounterpartKeyword(this);
            updateKeywordInputs();
            updateSelectionCount();
        });
    });
    
    // 为输入框添加防抖的输入事件监听
    setupInputSync('keywords', 'chinese');
    setupInputSync('keywords_en', 'english');
    
    // 设置实时去重监听
    setupRealTimeDeduplication();
});
// 根据分类切换关键字列表
function changeKeywordsType(kid) {
    if (!kid) return;
    
    // 显示加载中
    document.getElementById('keywords_loading').style.display = 'inline';
    
    // 发送AJAX请求获取新的关键字列表
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'get_keywords_by_type.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4) {
            document.getElementById('keywords_loading').style.display = 'none';
            
            if (xhr.status === 200) {
                try {
                    var response = JSON.parse(xhr.responseText);
                    if (response.error === 0) {
                        // 更新关键字显示
                        updateKeywordsDisplay(response.keyword_pairs);
                    } else {
                        alert('获取关键字失败: ' + response.message);
                    }
                } catch (e) {
                    alert('解析响应数据失败');
                }
            } else {
                alert('请求失败，状态码: ' + xhr.status);
            }
        }
    };
    
    // 发送当前商品ID和选择的分类ID
    var goods_id = <?php if ($this->_var['goods']['goods_id']): ?><?php echo $this->_var['goods']['goods_id']; ?><?php else: ?>0<?php endif; ?>;
    xhr.send('kid=' + kid + '&goods_id=' + goods_id);
}

function updateKeywordsDisplay(keyword_pairs) {
    if (isSyncing) return;
    isSyncing = true;
    
    // 清空当前的关键字选择区域
    var chineseContainer = document.getElementById('chinese_keywords_selector');
    var englishContainer = document.getElementById('english_keywords_selector');
    
    // 生成中文关键字HTML
    var chineseHtml = '';
    if (keyword_pairs && keyword_pairs.length > 0) {
        keyword_pairs.forEach(function(pair) {
            if (pair.chinese) {
                var isChecked = document.getElementById('keywords').value.includes(pair.chinese) ? 'checked="checked"' : '';
                chineseHtml += '<label style="display: inline-block; margin-right: 15px; margin-bottom: 8px;">';
                chineseHtml += '<input type="checkbox" value="' + pair.chinese + '" data-id="' + pair.id + '" ' + isChecked + ' class="keyword-checkbox" data-type="chinese" /> ';
                chineseHtml += pair.chinese;
                chineseHtml += '</label>';
            }
        });
    } else {
        chineseHtml = '<span style="color: #999;">暂无中文关键字可选</span>';
    }
    
    // 生成英文关键字HTML
    var englishHtml = '';
    if (keyword_pairs && keyword_pairs.length > 0) {
        keyword_pairs.forEach(function(pair) {
            if (pair.english) {
                var isChecked = document.getElementById('keywords_en').value.includes(pair.english) ? 'checked="checked"' : '';
                englishHtml += '<label style="display: inline-block; margin-right: 15px; margin-bottom: 8px;">';
                englishHtml += '<input type="checkbox" value="' + pair.english + '" data-id="' + pair.id + '" ' + isChecked + ' class="keyword-checkbox" data-type="english" /> ';
                englishHtml += pair.english;
                englishHtml += '</label>';
            }
        });
    } else {
        englishHtml = '<span style="color: #999;">暂无英文关键字可选</span>';
    }
    
    // 更新DOM
    chineseContainer.innerHTML = chineseHtml;
    englishContainer.innerHTML = englishHtml;
    
    // 重新绑定事件
    var checkboxes = document.querySelectorAll('.keyword-checkbox');
    checkboxes.forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            syncCounterpartKeyword(this);
            updateKeywordInputs();
            updateSelectionCount();
        });
    });
    
    // 更新输入框和计数
    updateKeywordInputs();
    updateSelectionCount();
    
    isSyncing = false;
}


// 关键字去重函数
function removeDuplicateKeywords(keywordArray) {
    return Array.from(new Set(keywordArray));
}

// 高级去重函数（处理空格和大小写）
function advancedKeywordDeduplication(keywordArray) {
    const trimmedKeywords = keywordArray.map(keyword => keyword.trim());
    const seen = {};
    const result = [];
    
    trimmedKeywords.forEach(keyword => {
        const normalizedKeyword = keyword.toLowerCase();
        if (!seen[normalizedKeyword]) {
            seen[normalizedKeyword] = true;
            result.push(keyword);
        }
    });
    
    return result;
}

// 更新关键字输入框的值（包含去重逻辑）
function updateKeywordInputs() {
    if (isSyncing) return;
    isSyncing = true;
    
    // 处理中文关键字
    var chineseCheckboxes = document.querySelectorAll('.keyword-checkbox[data-type="chinese"]:checked');
    var chineseKeywords = Array.from(chineseCheckboxes).map(function(checkbox) {
        return checkbox.value;
    });
    
    // 对中文关键字进行去重
    chineseKeywords = removeDuplicateKeywords(chineseKeywords);
    
    document.getElementById('keywords').value = chineseKeywords.join(',');
    
    // 处理英文关键字
    var englishCheckboxes = document.querySelectorAll('.keyword-checkbox[data-type="english"]:checked');
    var englishKeywords = Array.from(englishCheckboxes).map(function(checkbox) {
        return checkbox.value;
    });
    
    // 对英文关键字进行去重
    englishKeywords = removeDuplicateKeywords(englishKeywords);
    
    document.getElementById('keywords_en').value = englishKeywords.join(',');
    
    isSyncing = false;
}

// 从输入框同步到多选框
function syncCheckboxesFromInput(type) {
    var input = document.getElementById(type === 'chinese' ? 'keywords' : 'keywords_en');
    var checkboxes = document.querySelectorAll('.keyword-checkbox[data-type="' + type + '"]');
    
    var inputKeywords = input.value.split(',').map(function(kw) {
        return kw.trim();
    }).filter(function(kw) {
        return kw !== '';
    });
    
    // 对输入框的关键字进行去重
    inputKeywords = removeDuplicateKeywords(inputKeywords);
    
    checkboxes.forEach(function(checkbox) {
        var wasChecked = checkbox.checked;
        checkbox.checked = inputKeywords.includes(checkbox.value);
        
        if (wasChecked !== checkbox.checked) {
            syncCounterpartKeyword(checkbox);
        }
    });
    
    input.value = inputKeywords.join(',');
}

// 根据ID同步勾选对应关键字
function syncCounterpartKeyword(checkbox) {
    if (isSyncing) return;
    isSyncing = true;
    
    var id = checkbox.getAttribute('data-id');
    var type = checkbox.getAttribute('data-type');
    var isChecked = checkbox.checked;
    
    if (!id) {
        isSyncing = false;
        return;
    }
    
    var counterpartType = (type === 'chinese') ? 'english' : 'chinese';
    var counterpartCheckbox = document.querySelector('.keyword-checkbox[data-id="' + id + '"][data-type="' + counterpartType + '"]');
    
    if (counterpartCheckbox) {
        counterpartCheckbox.checked = isChecked;
    }
    
    isSyncing = false;
}

// 设置输入框同步（防抖处理）
function setupInputSync(inputId, type) {
    var input = document.getElementById(inputId);
    var debounceTimer;
    
    input.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(function() {
            if (!isSyncing) {
                isSyncing = true;
                syncCheckboxesFromInput(type);
                updateSelectionCount();
                isSyncing = false;
            }
        }, 300);
    });
}

// 全选/全不选功能
function selectAllKeywords(type) {
    if (isSyncing) return;
    isSyncing = true;
    
    var checkboxes = document.querySelectorAll('.keyword-checkbox[data-type="' + type + '"]');
    checkboxes.forEach(function(checkbox) {
        checkbox.checked = true;
        syncCounterpartKeyword(checkbox);
    });
    
    checkAndRemoveDuplicateSelections();
    updateKeywordInputs();
    updateSelectionCount();
    isSyncing = false;
}

function deselectAllKeywords(type) {
    if (isSyncing) return;
    isSyncing = true;
    
    var checkboxes = document.querySelectorAll('.keyword-checkbox[data-type="' + type + '"]');
    checkboxes.forEach(function(checkbox) {
        checkbox.checked = false;
        syncCounterpartKeyword(checkbox);
    });
    
    updateKeywordInputs();
    updateSelectionCount();
    isSyncing = false;
}

// 更新选中数量显示
function updateSelectionCount() {
    var chineseCount = document.querySelectorAll('.keyword-checkbox[data-type="chinese"]:checked').length;
    var englishCount = document.querySelectorAll('.keyword-checkbox[data-type="english"]:checked').length;
    
    var chineseCountElement = document.getElementById('chineseKeywordsCount');
    var englishCountElement = document.getElementById('englishKeywordsCount');
    
    if (chineseCountElement) chineseCountElement.textContent = '已选: ' + chineseCount;
    if (englishCountElement) englishCountElement.textContent = '已选: ' + englishCount;
}

// 检查并清除重复勾选的关键字
function checkAndRemoveDuplicateSelections() {
    if (isSyncing) return;
    isSyncing = true;
    
    const chineseCheckboxes = document.querySelectorAll('.keyword-checkbox[data-type="chinese"]:checked');
    const chineseValues = Array.from(chineseCheckboxes).map(cb => cb.value);
    const chineseDuplicates = findDuplicates(chineseValues);
    
    const englishCheckboxes = document.querySelectorAll('.keyword-checkbox[data-type="english"]:checked');
    const englishValues = Array.from(englishCheckboxes).map(cb => cb.value);
    const englishDuplicates = findDuplicates(englishValues);
    
    if (chineseDuplicates.length > 0 || englishDuplicates.length > 0) {
        clearDuplicateSelections(chineseDuplicates, 'chinese');
        clearDuplicateSelections(englishDuplicates, 'english');
        updateKeywordInputs();
    }
    
    isSyncing = false;
}

// 查找重复项
function findDuplicates(array) {
    const seen = {};
    const duplicates = [];
    
    array.forEach(item => {
        const normalizedItem = item.toLowerCase().trim();
        if (seen[normalizedItem]) {
            duplicates.push(item);
        } else {
            seen[normalizedItem] = true;
        }
    });
    
    return duplicates;
}

// 清除重复的勾选（保留第一个出现的）
function clearDuplicateSelections(duplicates, type) {
    const checkboxes = document.querySelectorAll('.keyword-checkbox[data-type="' + type + '"]:checked');
    const firstOccurrence = {};
    
    checkboxes.forEach((checkbox) => {
        const value = checkbox.value.toLowerCase().trim();
        if (!firstOccurrence[value]) {
            firstOccurrence[value] = checkbox;
        } else {
            checkbox.checked = false;
        }
    });
}

// 实时去重监听
function setupRealTimeDeduplication() {
    const checkboxes = document.querySelectorAll('.keyword-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            setTimeout(() => {
                checkAndRemoveDuplicateSelections();
            }, 100);
        });
    });
}

// 表单验证函数（包含标签验证）


// 手动同步函数
function manualSyncFromInput(type) {
    if (isSyncing) return;
    isSyncing = true;
    syncCheckboxesFromInput(type);
    updateSelectionCount();
    isSyncing = false;
}

// 重置所有选择
function resetAllSelections() {
    if (isSyncing) return;
    isSyncing = true;
    
    var allCheckboxes = document.querySelectorAll('.keyword-checkbox');
    allCheckboxes.forEach(function(checkbox) {
        checkbox.checked = false;
    });
    
    document.getElementById('keywords').value = '';
    document.getElementById('keywords_en').value = '';
    
    updateSelectionCount();
    isSyncing = false;
}
</script>
<?php  echo $this->fetch("pagefooter.htm"); ?>
