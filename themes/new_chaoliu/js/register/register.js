// JavaScript Document

function Name() {//姓验证
	var Name1 = document.getElementById('Name_id').value;
	if (Name1 == "") {
		document.getElementById("Name1").style.display = "block";
/*		document.getElementById("n2").style.display = "none";*/
		document.getElementById("Name3").style.display = "none";
		return false;
	} /*else if (ne1.search(ne2) == -1) {
		document.getElementById("n1").style.display = "none";
		document.getElementById("n2").style.display = "block";
		document.getElementById("n3").style.display = "none";
		return false;
	}*/ else {
		document.getElementById("Name1").style.display = "none";
		 /*document.getElementById("n2").style.display = "none";*/
		document.getElementById("Name3").style.display = "block";
		return true;
	}
}




function Password() {//密码号码验证
	var Password1 = document.getElementById("Password_id").value;
	var Password2 = /^(?![0-9]+$)(?![a-zA-Z]+$)[0-9A-Za-z]{6,16}$/; //密码要有数字与字母;
	if (Password1 == "") {
		document.getElementById("p1").style.display = "block";
		document.getElementById("p2").style.display = "none";
		document.getElementById("p3").style.display = "none";
		return false;

	}else if (Password1.search(Password2) == -1) {
		document.getElementById("p1").style.display = "none";	
		document.getElementById("p2").style.display = "block";
		document.getElementById("p3").style.display = "none";
		return false;
	} else{
		document.getElementById("p1").style.display = "none";
		document.getElementById("p2").style.display = "none";
		document.getElementById("p3").style.display= "block";
		return true;
	}
}

function Establish_Password() {//创建密码验证
	 var Establish_Password1 = document.getElementById("Establish_Password_id").value;
   	 var Establish_Password2 = /^(?![0-9]+$)(?![a-zA-Z]+$)[0-9A-Za-z]{6,16}$/; //密码要有数字与字母;
	 if (Establish_Password1 == "") {
		document.getElementById("ep1").style.display = "block";
		document.getElementById("ep2").style.display = "none";
		document.getElementById("ep3").style.display = "none";
		return false;
	} else if(Establish_Password1.search(Establish_Password2) == -1){
		document.getElementById("ep1").style.display = "none";
		document.getElementById("ep2").style.display = "block";
		document.getElementById("ep3").style.display = "none";
		return false;
	}else{
		document.getElementById("ep1").style.display = "none";
		document.getElementById("ep2").style.display = "none";
		document.getElementById("ep3").style.display = "block";
		return true;
	}
}


function Confirm_Password() {//确认密码验证
   	 var Confirm_Password = document.getElementById("Confirm_Password_id").value;
	 var Establish_Password = document.getElementById("Establish_Password_id").value;
	 if (Confirm_Password !== Establish_Password) {
		document.getElementById("cp1").style.display = "none";
		document.getElementById("cp2").style.display = "block";
		document.getElementById("cp3").style.display = "none";
		return false;
	}else if(Confirm_Password == "") {
		document.getElementById("cp1").style.display = "none";
		document.getElementById("cp2").style.display = "block";
		document.getElementById("cp3").style.display = "none";
		return false;
	}else{
		document.getElementById("cp1").style.display = "none";
		document.getElementById("cp2").style.display = "none";
		document.getElementById("cp3").style.display = "block";
		return true;
	}
}




function Email() {//邮箱验证
	 var Email1 = document.getElementById("Email_id").value;
   	 var Email2 = /^([a-zA-Z0-9]+[_|\_|\.]?)*[a-zA-Z0-9]+@([a-zA-Z0-9]+[_|\_|\.]?)*[a-zA-Z0-9]+\.[a-zA-Z]{2,3}$/;
	 if (Email1 == "") {
		document.getElementById("em1").style.display = "block";
		document.getElementById("em2").style.display = "none";
		document.getElementById("em3").style.display = "none";
		return false;
	} else if(Email1.search(Email2) == -1){
		document.getElementById("em1").style.display = "none";
		document.getElementById("em2").style.display = "block";
		document.getElementById("em3").style.display = "none";
		return false;
	}else{
		document.getElementById("em1").style.display = "none";
		document.getElementById("em2").style.display = "none";
		document.getElementById("em3").style.display = "block";
		return true;
	}
}





function forgetTel() {//忘记電話
	var forgetTel1 = document.getElementById('forgetTel_id').value;
	if (forgetTel1 == "") {
		document.getElementById("forgetTel1").style.display = "block";
/*		document.getElementById("n2").style.display = "none";*/
		document.getElementById("forgetTel3").style.display = "none";
		return false;
	} /*else if (ne1.search(ne2) == -1) {
		document.getElementById("n1").style.display = "none";
		document.getElementById("n2").style.display = "block";
		document.getElementById("n3").style.display = "none";
		return false;
	}*/ else {
		document.getElementById("forgetTel1").style.display = "none";
		 /*document.getElementById("n2").style.display = "none";*/
		document.getElementById("forgetTel3").style.display = "block";
		return true;
	}
}



function forgetName() {//忘记用户名
	var forgetName1 = document.getElementById('forgetName_id').value;
	if (forgetName1 == "") {
		document.getElementById("forgetName1").style.display = "block";
/*		document.getElementById("n2").style.display = "none";*/
		document.getElementById("forgetName3").style.display = "none";
		return false;
	} /*else if (ne1.search(ne2) == -1) {
		document.getElementById("n1").style.display = "none";
		document.getElementById("n2").style.display = "block";
		document.getElementById("n3").style.display = "none";
		return false;
	}*/ else {
		document.getElementById("forgetName1").style.display = "none";
		 /*document.getElementById("n2").style.display = "none";*/
		document.getElementById("forgetName3").style.display = "block";
		return true;
	}
}


function forgetEmail() {//忘记邮箱验证
	 var forgetEmail1 = document.getElementById("forgetEmail_id").value;
   	 var forgetEmail2 = /^([a-zA-Z0-9]+[_|\_|\.]?)*[a-zA-Z0-9]+@([a-zA-Z0-9]+[_|\_|\.]?)*[a-zA-Z0-9]+\.[a-zA-Z]{2,3}$/;
	 if (forgetEmail1 == "") {
		document.getElementById("fm1").style.display = "block";
		document.getElementById("fm2").style.display = "none";
		document.getElementById("fm3").style.display = "none";
		return false;
	} else if(forgetEmail1.search(forgetEmail2) == -1){
		document.getElementById("fm1").style.display = "none";
		document.getElementById("fm2").style.display = "block";
		document.getElementById("fm3").style.display = "none";
		return false;
	}else{
		document.getElementById("fm1").style.display = "none";
		document.getElementById("fm2").style.display = "none";
		document.getElementById("fm3").style.display = "block";
		return true;
	}
}





function checkAll() {
	var t = Name() && Password() ;
	//return t;
	
	
	if(
	   Name() & Password()!=""
	 ){
	    alert("	信息提交成功,谢谢！");
		return true;
		}
     else{
		return false;}
	
	}
	
	
	
	function checkAll2() {
	var k = Establish_Password() && Email() && Confirm_Password() ;
	//return t;
	
	
	if(
	    Establish_Password()!="" & Email() & Confirm_Password() == Establish_Password()
	 ){
	    alert("	信息提交成功,谢谢！");
		return true;
		}
     else{
		return false;}
	
	}
	
	
	
	function checkAll3() {
	var h =forgetEmail() && forgetName() ;
	//return t;
	
	
	if(
	    forgetEmail() & forgetName()!=""
	 ){
	    alert("	信息提交成功,谢谢！");
		return true;
		}
     else{
		return false;}
	
	}
	
	
	
	function checkAll4() {
	var h =forgetTel();
	//return t;
	
	
	if(
	     forgetTel()
	 ){
	    alert("	信息提交成功,谢谢！");
		return true;
		}
     else{
		return false;}
	
	}
