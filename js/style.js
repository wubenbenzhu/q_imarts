
		/*tab選項卡*/
        function switchTab(ProTag, ProBox) {
        	try{
            for (i = 1; i < 4; i++) {
                if ("tab" + i == ProTag) {
                    document.getElementById(ProTag).getElementsByTagName("a")[0].className = "on";
                } else {
                    document.getElementById("tab" + i).getElementsByTagName("a")[0].className = "";
                }
                if ("con" + i == ProBox) {
                    document.getElementById(ProBox).style.display = "";
                } else {
                    document.getElementById("con" + i).style.display = "none";
                }
            }
        	}catch(e)
        	{}
        }
		
		
		/*點擊顯示隱藏*/
		function Show_Hidden(trid){
    			if(trid.style.display=="block"){
        			trid.style.display='none';
				}else{
					trid.style.display='block';
			}
		}
		
		
