	var site_base_url =  app_url;
	var token 	=	"&csrf_test_name=" + $("#csrf_test_name").val();
	var pageref = 	"";
	function IsEmail(email) {
		var regex =/^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
		if (!regex.test(email)) {
			return false;
		}
		else {
			return true;
		}
	}
	function validateEmail(email) {
	    const emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
	    return emailPattern.test(email);
	}

	//MAIN QUERY ADMINISTRATION
	//-------------------------
	$(document).ready(function(){
		App.init();
		pageref		= $("#pageref").val().trim();
		if (pageref=='senator'){
			$("#create-form").hide();
			// Page Background Image Changer
			// -----------------------------
			$.backstretch([
				site_base_url + 'assets/img/bg/7.jpg',
				site_base_url + 'assets/img/bg/2.jpg',
				site_base_url + 'assets/img/bg/12.jpg',
				site_base_url + 'assets/img/bg/11.jpg',
				site_base_url + 'assets/img/bg/6.jpg',
				site_base_url + 'assets/img/bg/7.jpg',
				site_base_url + 'assets/img/bg/8.jpg',
				site_base_url + 'assets/img/bg/10.jpg'
				 ], {
				  fade: 1000,
				  duration: 8000
			});	       	
		}else if (pageref=='meeting'){
			loadbackgrounddocument();
		}		
		// On Button Click Event Trap
		// --------------------------
		$("#appacclnk").click(function(){
			$("#login-form").hide();
			$("#create-form").show();
		});
		$("#apploginlnk").click(function(){
			$("#create-form").hide();
			$("#login-form").show();
		});

		$("#cmdcreateacct").click(function(){
			let accemail 		= 	$("#accemail").val().trim();
			let accphoneno1 	=	$("#accphoneno1").val().trim();	
			let accsurname 		=	$("#accsurname").val().trim();
			let accothernames 	=	$("#accothernames").val().trim();	
			let accpassword1	=	$("#accpassword1").val().trim();
			let accpassword2	=	$("#accpassword2").val().trim();
			let appcategory		=	$("#appcategory").val().trim();						
			if (accemail==''){
				$("#anymsg").html("Enter your Email Address ");
				$("#openanydialog").trigger("click");
				return;					
			}
			if (IsEmail(accemail)==false){
				$("#anymsg").html("Invalid Email Address ");
				$("#openanydialog").trigger("click");
				return;					
			}
			if (accphoneno1==''){
				$("#accphoneno1").focus();
				$("#anymsg").html("Enter your Main Phone Number");
				$("#openanydialog").trigger("click");
				return;					
			}
			if (accsurname==''){
				$("#accsurname").focus();
				$("#anymsg").html("Enter your surname");
				$("#openanydialog").trigger("click");
				return;					
			}
			if (accothernames==''){
				$("#accothernames").focus();
				$("#anymsg").html("Enter your othernames");
				$("#openanydialog").trigger("click");
				return;					
			}
			if (accpassword1==''){
				$("#accpassword1").focus();
				$("#anymsg").html("Enter your desired account password");
				$("#openanydialog").trigger("click");
				return;					
			}
			if (accpassword2==''){
				$("#accpassword2").focus();
				$("#anymsg").html("Confirm your account password");
				$("#openanydialog").trigger("click");
				return;					
			}
			if (accpassword1!=accpassword2){
				$("#accpassword2").focus();
				$("#anymsg").html("Password Confirmation Error");
				$("#openanydialog").trigger("click");
				return;					
			}
			if (appcategory==''){
				$("#anymsg").html("Select your desired Application Category");
				$("#openanydialog").trigger("click");
				return;					
			}
			$("#btnyes").val(1);
			$("#anyyesnomsg").html("Are you sure you want to create account now with the information you provided? Please note that you wont be able to change this information once you submit. It is therefore necessary for you to check the information provided before you proceed");
			$("#openanyyesnodialog").trigger("click");
		});

		$("#cmdlogin").click(function(){
			let lgnuserid 	= $("#lgnuserid").val().trim();
			let lgnpassword = $("#lgnpassword").val().trim();	
			if (lgnuserid==''){
				$("#lgnuserid").focus();
				$("#anymsg").html("Enter your Email Address");
				$("#openanydialog").trigger("click");
				return;					
			}
			if (lgnpassword==''){
				$("#lgnpassword").focus();
				$("#anymsg").html("Enter your Password");
				$("#openanydialog").trigger("click");
				return;					
			}
			loginuser();
		});
	});


	function actionyesno(respond){
		if (respond==1){
			createapplicationaccount();
		}
	}
	
	// Application Account Creation
	function createapplicationaccount(){
		let url 		= site_base_url + "appcrtacct";
		let formdata 	= $("#create-form").serialize() + token;
		$.post(url,formdata).done(function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");							
			}else if(data.status==1){
				$("#cmdcreateacct").hide();
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");					
			}else{
				alert(data);
			}
		});
	}

	// Admin Login
	// -----------
	function loginuser(){
		let url 		= 	site_base_url + "applogin";
		let formdata 	= 	$("#login-form").serialize();
		$.post(url,formdata).done(function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click" );							
			}else if(data.status==1){
				alert('Great')
				let url = site_base_url + "senatormeet";
				window.location.href=url;
			}else{
				alert(data);
			}
		});
	}
	

