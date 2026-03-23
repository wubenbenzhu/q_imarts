// JavaScript Document

function statusChangeCallback(response) {
    console.log('statusChangeCallback');
    if (response.status === 'connected') {
      // Logged into your app and Facebook.
      testAPI();
    } else {
	  window.location.href = "index.php"
    }
  }

  function checkLoginState() {
    FB.getLoginStatus(function(response) {
      statusChangeCallback(response);
    });
  }

  function testAPI() {
    console.log('Welcome!  Fetching your information.... ');
    FB.api('/me', function(response) {
	  console.log(response);
      console.log('Successful login for: ' + response.name + '--' + response.email);
	  window.location.href = "user.php?act=fboath_login&type=js_facebook&userid="+response.id+"&name="+response.name+"&email="+response.email;
    });
  }