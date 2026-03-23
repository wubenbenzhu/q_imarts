
<div class="size-tabs-wrapper">
  
  <div class="tab-header">
    <button class="tab-btn active" data-tab="bra-tab">👙 <?php echo $this->_var['lang']['ny']; ?></button>
    <button class="tab-btn" data-tab="panty-tab">🩲 <?php echo $this->_var['lang']['nk']; ?></button>
  </div>

  
  <div id="bra-tab" class="tab-pane active">
    <div class="input-row-horizontal">
      <div class="input-row-cell">
        <div class="input-group">
          <label for="underbust"><?php echo $this->_var['lang']['xsw']; ?>：</label>
          <input type="tel" id="underbust" placeholder="cm" min="65" max="110" inputmode="numeric">
        </div>
      </div>
      <div class="input-row-cell">
        <div class="input-group">
          <label for="bust"><?php echo $this->_var['lang']['sxw']; ?>：</label>
          <input type="tel" id="bust" placeholder="cm" min="70" inputmode="numeric">
        </div>
      </div>
      <div class="input-row-cell input-row-cell--action">
        <button type="button" class="calc-btn" id="calc-bra"><?php echo $this->_var['lang']['js']; ?></button>
      </div>
    </div>
    <div id="bra-size-result" class="result-box"></div>
  </div>

  
  <div id="panty-tab" class="tab-pane" style="display:none">
    <div class="input-row-horizontal">
      <div class="input-row-cell">
        <div class="input-group">
          <label for="waist"><?php echo $this->_var['lang']['yw']; ?>：</label>
          <input type="tel" id="waist" placeholder="cm" min="30" inputmode="numeric">
        </div>
      </div>
      <div class="input-row-cell">
        <div class="input-group">
          <label for="hip"><?php echo $this->_var['lang']['tw']; ?>：</label>
          <input type="tel" id="hip" placeholder="cm" min="50" inputmode="numeric">
        </div>
      </div>
      <div class="input-row-cell input-row-cell--action">
        <button type="button" class="calc-btn" id="calc-panty"><?php echo $this->_var['lang']['js']; ?></button>
      </div>
    </div>
    <div id="panty-size-result" class="result-box"></div>
  </div>
</div>

<style>
/* ✅ 跟隨左欄全寬，不限制 max-width */
.size-tabs-wrapper {
  width: 100%;
  max-width: none;
  margin: 0;
  background: #fffaf3;
  border-radius: 16px;
  padding: clamp(12px, 1vw, 16px);
  font-family: 'DM Sans', sans-serif;
  box-shadow: 0 4px 10px rgba(0,0,0,0.05);
  box-sizing: border-box;
}
.tab-header {
  display: flex;
  border-bottom: 1px solid #e4d8cc;
  margin-bottom: 8px;
}
.tab-header button {
  flex: 1;
  background: none;
  border: none;
  padding: clamp(8px, 0.6vw, 12px);
  font-weight: bold;
  color: #a86f52;
  cursor: pointer;
  border-bottom: 3px solid transparent;
  font-size: clamp(13px, 0.5vw + 12px, 16px);
}
.tab-header button.active {
  border-bottom-color: #a86f52;
  color: #734831;
}
/* 兩個輸入欄分彈性空間；按鈕欄 auto 唔拉滿 */
.input-row-horizontal {
  display: grid;
  grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) auto;
  gap: clamp(8px, 2vw, 14px);
  align-items: end;
  margin-bottom: 10px;
  width: 100%;
  min-width: 0;
}
.input-row-cell {
  min-width: 0;
  display: flex;
  flex-direction: column;
  justify-content: flex-end;
}
.input-row-cell .input-group {
  width: 100%;
  min-width: 0;
}
.input-row-cell .input-group input {
  flex: 1 1 auto;
  min-width: 0;
  width: 0;
  max-width: 100%;
  box-sizing: border-box;
}
.input-row-cell--action {
  display: flex;
  align-items: flex-end;
}
.input-row-cell--action .calc-btn {
  width: auto;
  justify-content: center;
  box-sizing: border-box;
  padding-left: clamp(10px, 0.8vw, 14px);
  padding-right: clamp(10px, 0.8vw, 14px);
}
.input-group {
  display: flex;
  align-items: center;
  gap: 2px;
}
.input-group label {
  white-space: nowrap;
  color: #333;
  font-size: clamp(12px, 0.45vw + 11px, 15px);
}
.input-group input {
  min-width: 60px;
  padding: clamp(6px, 0.5vw, 10px) clamp(8px, 0.6vw, 12px);
  border: 1px solid #ccc;
  border-radius: 8px;
  font-size: clamp(13px, 0.45vw + 12px, 15px);
  text-align: right;
}
.input-group .unit {
  min-width: 20px;
  text-align: left;
}
.calc-btn {
  background: #a86f52;
  color: white;
  font-weight: bold;
  padding: clamp(8px, 0.6vw, 12px) clamp(14px, 1vw, 18px);
  border: none;
  border-radius: 8px;
  font-size: clamp(13px, 0.5vw + 12px, 16px);
  min-height: 36px;
  white-space: nowrap;
  display: flex;
  align-items: center;
  gap: 6px;
}
.calc-btn:hover {
  background: #935d44;
}
/* 手機：仍係三欄等分一行；極窄時可橫捲 */
@media (max-width: 767px) {
  .input-row-horizontal {
    gap: 6px;
    overflow-x: auto;
    overflow-y: hidden;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: thin;
  }
  .input-row-cell .input-group label {
    font-size: 11px;
  }
  .input-row-cell .input-group input {
    min-width: 44px;
    padding: 6px 6px;
    font-size: 13px;
  }
  .input-row-cell--action .calc-btn {
    padding: 7px 6px;
    font-size: 11px;
    min-height: 32px;
  }
}
.result-box {
  margin-top: 8px;
  text-align: center;
  font-size: clamp(14px, 0.5vw + 13px, 17px);
  font-weight: bold;
  color: #3a2d27;
}

</style>

<script>
document.querySelectorAll('.tab-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    const tab = btn.getAttribute('data-tab');
    document.querySelectorAll('.tab-pane').forEach(pane => {
      const on = pane.id === tab;
      /* 必須同步 .active：首頁 PC 用 display:flex!important 只套 active，唔 remove 會永遠顯示內衣欄 */
      pane.classList.toggle('active', on);
      pane.style.display = on ? '' : 'none';
    });
  });
});

// 內衣計算邏輯
document.getElementById('calc-bra').addEventListener('click', () => {
  const underbustVal = parseFloat(document.getElementById('underbust').value);
  const bustVal = parseFloat(document.getElementById('bust').value);
  const result = document.getElementById('bra-size-result');
  if (!underbustVal || !bustVal || bustVal - underbustVal < 5) {
    result.textContent = '<?php echo $this->_var['lang']['qrsyxd']; ?>';
    return;
  }
  if (underbustVal < 65) {
    result.textContent = '<?php echo $this->_var['lang']['wmnyxw']; ?>';
    return;
  }
  if (underbustVal > 110) {
    result.textContent = '<?php echo $this->_var['lang']['wmnyxwb']; ?>';
    return;
  }
  if (bustVal - underbustVal > 33) {
    result.textContent = '<?php echo $this->_var['lang']['sxxwcy']; ?>';
    return;
  }
  const diff = bustVal - underbustVal;
  const cupMap = [
    {min: 5, max: 7.5, cup: 'AA'},
    {min: 7.5, max: 10, cup: 'A'},
    {min: 10, max: 12.5, cup: 'B'},
    {min: 12.5, max: 15, cup: 'C'},
    {min: 15, max: 17.5, cup: 'D'},
    {min: 17.5, max: 20, cup: 'E'},
    {min: 20, max: 22.5, cup: 'F'},
    {min: 22.5, max: 25, cup: 'G'},
    {min: 25, max: 30, cup: 'H'},
    {min: 30, max: 35, cup: 'I'}
  ];
  const cup = cupMap.find(c => diff >= c.min && diff < c.max)?.cup || '?';
  let band = '?';
  if (underbustVal >= 65 && underbustVal < 70) band = '65';
  else if (underbustVal < 75) band = '70';
  else if (underbustVal < 80) band = '75';
  else if (underbustVal < 85) band = '80';
  else if (underbustVal < 90) band = '85';
  else if (underbustVal < 95) band = '90';
  else if (underbustVal < 100) band = '95';
  else if (underbustVal < 105) band = '100';
  else if (underbustVal < 110) band = '105';
  else band = '110';
  result.textContent = `<?php echo $this->_var['lang']['jycc']; ?>：${band}${cup}`;
});

// 內褲計算邏輯
document.getElementById('calc-panty').addEventListener('click', () => {
  const waistVal = parseFloat(document.getElementById('waist').value);
  const hipVal = parseFloat(document.getElementById('hip').value);
  const result = document.getElementById('panty-size-result');
  if (!waistVal || !hipVal || waistVal < 30 || hipVal < 50) {
    result.textContent = '<?php echo $this->_var['lang']['qsryxdyw']; ?>';
    return;
  }
  let size = '<?php echo $this->_var['lang']['wzs']; ?>';
  if (waistVal <= 66 && hipVal <= 90) size = 'S';
  else if (waistVal <= 74 && hipVal <= 96) size = 'M';
  else if (waistVal <= 80 && hipVal <= 104) size = 'L';
  else if (waistVal <= 86 && hipVal <= 110) size = 'XL';
  else if (waistVal <= 92 && hipVal <= 116) size = 'XXL';
  else if (waistVal <= 98 && hipVal <= 122) size = 'XXXL';
  else if (waistVal <= 104 && hipVal <= 128) size = 'XXXXL';
  else if (waistVal <= 110 && hipVal <= 134) size = 'XXXXXL';
  else size = 'XXXXXXL';
  result.textContent = `<?php echo $this->_var['lang']['jycc']; ?>：${size}`;
});
</script>
