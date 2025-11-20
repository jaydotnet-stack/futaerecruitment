	var site_base_url =  app_url;
	var token 	 =	"&csrf_test_name=" + $("#csrf_test_name").val();
	var pageref  = 	"";
	var selrecid =  0;
	var getnat   =  "";
	var getstate =  "";
	var getlga   =  "";
	var finaltag =  0;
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

	// IMAGE PREVIEWER
	function showimagepreview(input){
	    if (input.files && input.files[0]){
	        var filerdr = new FileReader();
	        filerdr.onload = function(e) {
	            $('#imgprvw').attr('src', e.target.result);
	        }
	        filerdr.readAsDataURL(input.files[0]);
	    }
		window.scrollTo(0,0);	
	}

	$("#numberofchildren").on("keypress keyup paste", function(e) {
        this.value = this.value.replace(/[^0-9]/g, '');      
    });


	//MAIN QUERY ADMINISTRATION
	//-------------------------
	$(document).ready(function(){
		App.init();
		pageref		= $("#pageref").val().trim();
		if (pageref=='applogin'){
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
		}else if (pageref=='application'){
			$("#btnPrintSlip").hide();
			getallstates();
			getallpositions();
			getalldepartments();
			for (i=2;i<=8;i++){
				let nexttab = "#tab" + i;
				$(nexttab).hide();
			}
			fetchinstitutionattended();
			fetchacademicqualifications();
			fetchprofessionalqualifications();
			fetchworkexperiences();
			fetchreferees();
			fetchallapplicantinfo();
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
		/* RESET BUTTON MANAGER */
		$("#btnreset2").click(function(){
			$("#institutionid").val(0);
			$("#eduinstitution").val('');
		});
		$("#btnreset3").click(function(){
			$("#qualid").val(0);
			$("#qualinstitution").val('');
			$("#qualificationdesc").val('');
			$("#classgrade").val('');
		});
		$("#btnreset4").click(function(){
			$("#proqualid").val(0);
			$("#awardingbody").val('');
			$("#awardqualification").val('');
		});
		$("#btnreset6").click(function(){
			$("#workid").val(0);
			$("#workposition").val('');
			$("#workorganization").val('');
			$("#workresponsibilities").val('');
		});
		$("#btnreset7").click(function(){
			$("#refereeid").val(0);
			$("#refereename").val('');
			$("#refereegsmno").val('');
			$("#refereeemail").val('');
			$("#refereecontactaddress").val('');
		});		
		/* ADD/UPDATE BUTTON MANAGER */
		$("#btnpage1").click(function(){
			let surname 			= 	$("#surname").val().trim();
			let othernames			=	$("#othernames").val().trim();
			let placeofbirth 		=	$("#placeofbirth").val().trim();
			let dateofbirth			=	$("#dateofbirth").val().trim();
			let nationality     	=	$("#nationality").val().trim();
			let stateoforigin 		=	$("#stateoforigin").val().trim();
			let lga     			=	$("#lga").val().trim();
			let gsmnumber     		=	$("#gsmnumber").val().trim();
			let emailaddress		=	$("#emailaddress").val().trim();
			let numberofchildren	=	$("#numberofchildren").val().trim();
			let childrenages		=	$("#childrenages").val().trim();
			let homeaddress			=	$("#homeaddress").val().trim();
			let postaladdress		=	$("#postaladdress").val().trim();
			let department			=	$("#department").val().trim();
			let applicationpost		=	$("#applicationpost").val().trim();
			
			if (surname==''||othernames==''||placeofbirth==''||dateofbirth==''||nationality==''||stateoforigin==''||lga==''||gsmnumber==''||numberofchildren==''||homeaddress==''||postaladdress==''||applicationpost==''||department==''){
				$("#anymsg").html('One or more important fields are empty');
				$("#openanydialog").trigger( "click");	
				return;
			}
			numberofchildren = parseInt(numberofchildren);
			if (numberofchildren>0){
				if (childrenages==''){
					$("#childrenages").focus();
					$("#anymsg").html('Enter the your child(ren) age(s)');
					$("#openanydialog").trigger( "click");	
					return;					
				}
			}
			$("#btnyes").val(2);
			$("#anyyesnomsg").html("Save record now ?");
			$("#openanyyesnodialog").trigger("click");
		});
		$("#btnpage2").click(function(){
			let eduinstitution 	= 	$("#eduinstitution").val().trim();
			let attendyr1		=	$("#attendyr1").val().trim();
			let attendyr2 		=	$("#attendyr2").val().trim();
			if (eduinstitution==''||attendyr1==''||attendyr2==''){
				$("#anymsg").html('One or more important fields are empty');
				$("#openanydialog").trigger( "click");	
				return;
			}
			$("#btnyes").val(3);
			$("#anyyesnomsg").html("Save record now ?");
			$("#openanyyesnodialog").trigger("click");
		});		
		$("#btnpage3").click(function(){
			let qualinstitution 	= 	$("#qualinstitution").val().trim();
			let qualification		=	$("#qualification").val().trim();
			let qualificationdesc 	=	$("#qualificationdesc").val().trim();
			let classgrade			=	$("#classgrade").val().trim();
			let awardyear			=	$("#awardyear").val().trim();
			if (qualinstitution==''||qualification==''||qualificationdesc==''||classgrade==''||awardyear==''){
				$("#anymsg").html('One or more important fields are empty');
				$("#openanydialog").trigger( "click");	
				return;
			}
			$("#btnyes").val(4);
			$("#anyyesnomsg").html("Save record now ?");
			$("#openanyyesnodialog").trigger("click");
		});	
		$("#btnpage4").click(function(){
			let awardingbody 		= 	$("#awardingbody").val().trim();
			let awardqualification	=	$("#awardqualification").val().trim();
			let yearofaward			=	$("#yearofaward").val().trim();
			if (awardingbody==''||awardqualification==''||yearofaward==''){
				$("#anymsg").html('One or more important fields are empty');
				$("#openanydialog").trigger( "click");	
				return;
			}
			$("#btnyes").val(5);
			$("#anyyesnomsg").html("Save record now ?");
			$("#openanyyesnodialog").trigger("click");
		});	
		$("#btnpage5").click(function(){
			let employer 				= 	$("#employer").val().trim();
			let emplstatus				=	$("#emplstatus").val().trim();
			let gradelevel 				=	$("#gradelevel").val().trim();
			let salaryamount			=	$("#salaryamount").val().trim();
			let presentresponsibilities	=	$("#presentresponsibilities").val().trim();
			if (employer==''||emplstatus==''||gradelevel==''||salaryamount==''||presentresponsibilities==''){
				$("#anymsg").html('One or more important fields are empty');
				$("#openanydialog").trigger( "click");	
				return;
			}
			$("#btnyes").val(6);
			$("#anyyesnomsg").html("Save record now ?");
			$("#openanyyesnodialog").trigger("click");
		});
		$("#btnpage6").click(function(){
			let workyr1 				= 	$("#workyr1").val().trim();
			let workyr2 				= 	$("#workyr2").val().trim();
			let workposition			=	$("#workposition").val().trim();
			let workorganization		=	$("#workorganization").val().trim();
			let workresponsibilities	=	$("#workresponsibilities").val().trim();
			if (workyr1==''||workyr2==''||workposition==''||workorganization==''||workresponsibilities==''){
				$("#anymsg").html('One or more important fields are empty');
				$("#openanydialog").trigger( "click");	
				return;
			}
			$("#btnyes").val(7);
			$("#anyyesnomsg").html("Save record now ?");
			$("#openanyyesnodialog").trigger("click");
		});	
		$("#btnpage7").click(function(){
			let refereeid				=	$("#refereeid").val();
			let refereename 			= 	$("#refereename").val().trim();
			let refereegsmno			= 	$("#refereegsmno").val().trim();
			let refereeemail			=	$("#refereeemail").val().trim();
			let refereecontactaddress	=	$("#refereecontactaddress").val().trim();
			if (refereename==''||refereegsmno==''||refereeemail==''||refereecontactaddress==''){
				$("#anymsg").html('One or more important fields are empty');
				$("#openanydialog").trigger( "click");	
				return;
			}
			refereeid = parseInt(refereeid);
			tableobj  = document.getElementById("table7");
			tbrows 	  = (tableobj.rows.length) - 1;
			$("#refereecnt").val(tbrows);
			if (refereeid==0 && tbrows>=3){
				$("#anymsg").html('You can only add maximum of three(3) referees');
				$("#openanydialog").trigger( "click");	
				return;				
			}
			$("#btnyes").val(8);
			$("#anyyesnomsg").html("Save record now ?");
			$("#openanyyesnodialog").trigger("click");
		});
		$("#btnpage8").click(function(){
			let userfile 		= 	$("#userfile").val().trim();
			let namesignature	= 	$("#namesignature").val().trim();
			if (userfile==''){
				$("#anymsg").html('Select Passport to be uploaded');
				$("#openanydialog").trigger( "click");	
				return;
			}
			if (namesignature==''){
				$("#anymsg").html('Enter your name Signature');
				$("#openanydialog").trigger( "click");	
				return;
			}
			$("#btnyes").val(9);
			$("#anyyesnomsg").html("Upload Passport and Save Your Name Signature Now ?");
			$("#openanyyesnodialog").trigger("click");
		});	
		$("#btnFinal").click(function(){
			let appnumber    =  $("#applicantnumber").val().trim();
			let passportname =  appnumber.replaceAll("/","");
			let filepath	 = 	"docuuploads/" + passportname + ".jpg"; 
			let filepathx	 = 	"docuuploads/nopassport.jpg";                 
			let imgref 		 = 	site_base_url + filepath;
			let imgrefx		 = 	site_base_url + filepathx;
			$.ajax({
			    url:imgref,
			    type:'HEAD',
			    error: function(){
					$("#anymsg").html('You cannot finalize your application when you have not uploaded your passport');
					$("#openanydialog").trigger( "click");	
			        return;
			    },
			    success: function(){
					$("#btnyes").val(10);
					$("#anyyesnomsg").html("Are you sure you have supplied all that is required of you? If you finalize your application you want have the privilege of editing the record again. Do you want to go ahead and finalize your application?");
					$("#openanyyesnodialog").trigger("click");	
			    }
			});
		});
		$("#btnPrintSlip").click(function(){
			let linkurl 	 	 = 	site_base_url + "getappacknw";
			window.location.href =  linkurl;		
		});
	});

	/* TAB CONTROL MANAGER */
	function tabcontr(tabid){
		let selectedtab = "#tab" + tabid;
		if (tabid>1){
			let tabbefore = tabid-1;
			let tabcnt    = tabid+1;
			/* close all tab before the selected tab */
			for (i=1;i<=tabbefore;i++){
				let nexttab = "#tab" + i;
				$(nexttab).hide();
			}	
			/* close all tab after the selected tab */
			for (i=tabcnt;i<=8;i++){
				let nexttab = "#tab" + i;
				$(nexttab).hide();
			}						
		}else{
			for (i=2;i<=8;i++){
				let nexttab = "#tab" + i;
				$(nexttab).hide();
			}				
		}
		$(selectedtab).show();
	} 	

	/* YES/NO DIALOG MANAGER */
	function actionyesno(respond){
		if (respond==1){
			createapplicationaccount();
		}else if (respond==2){
			savepage1();
		}else if (respond==3){
			savepage2();
		}else if (respond==4){
			savepage3();
		}else if (respond==5){
			savepage4();
		}else if (respond==6){
			savepage5();
		}else if (respond==7){
			savepage6();
		}else if (respond==8){
			savepage7();
		}else if (respond==9){
			savepage8();
		}else if (respond==10){
			finalizeapplication();
		}else if (respond==-1){
			deleteselectedinstitution();
		}else if (respond==-2){
			deleteselectedqualification();
		}else if (respond==-3){
			deleteselectedprofessionalqualification();
		}else if (respond==-4){
			deleteselectedworkexperience();
		}else if (respond==-5){
			deleteselectedreferee();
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
				$("#cmdcreateacct").hide();
				$("#create-form").hide();
				$("#login-form").show();				
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");								
			}else if(data.status==1){
				$("#csrf_test_name").val(data.token);
				$("#cmdcreateacct").hide();
				$("#create-form").hide();
				$("#login-form").show();				
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");					
			}else{
				alert(data);
			}
		});
	}
	// TAB 1: Information Add/Update
	function savepage1(){
		let url 				= 	site_base_url + "pushtag1";
		let applicationnumber 	= 	$("#applicantnumber").val().trim();
		let applicantcategory 	=	$("#applicantcategory").val().trim();
		let formdata 			= 	$("#frmobj1").serialize() + "&applicationnumber=" + applicationnumber + "&applicantcategory=" + applicantcategory + token;
		$.post(url,formdata).done(function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status>=0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");							
			}else{
				alert(feedback);
			}
		});		
	}
	// TAB 2: Information Add/Update
	function savepage2(){
		let url 				= 	site_base_url + "pushtag2";
		let applicationnumber 	= 	$("#applicantnumber").val().trim();
		let formdata 			= 	$("#frmobj2").serialize() + "&applicationnumber=" + applicationnumber + token;
		$.post(url,formdata).done(function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");
			}else if(data.status==1){
				fetchinstitutionattended();
				$("#btnreset2").trigger("click");
				$("#institutionid").val(0);
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");										
			}else{
				alert(feedback);
			}
		});		
	}
	// TAB 3: Information Add/Update
	function savepage3(){
		let url 				= 	site_base_url + "pushtag3";
		let applicationnumber 	= 	$("#applicantnumber").val().trim();
		let formdata 			= 	$("#frmobj3").serialize() + "&applicationnumber=" + applicationnumber + token;
		$.post(url,formdata).done(function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchacademicqualifications();
				$("#btnreset3").trigger("click");
				$("#qualid").val(0);
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");										
			}else{
				alert(feedback);
			}
		});		
	}
	// TAB 4: Information Add/Update
	function savepage4(){
		let url 				= 	site_base_url + "pushtag4";
		let applicationnumber 	= 	$("#applicantnumber").val().trim();
		let formdata 			= 	$("#frmobj4").serialize() + "&applicationnumber=" + applicationnumber + token;
		$.post(url,formdata).done(function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchprofessionalqualifications();
				$("#btnreset4").trigger("click");
				$("#proqualid").val(0);
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");										
			}else{
				alert(feedback);
			}
		});
	}
	// TAB 5: Information Add/Update
	function savepage5(){
		let url 				= 	site_base_url + "pushtag5";
		let applicationnumber 	= 	$("#applicantnumber").val().trim();
		let applicantcategory 	=	$("#applicantcategory").val().trim();
		let formdata 			= 	$("#frmobj5").serialize() + "&applicationnumber=" + applicationnumber + "&applicantcategory=" + applicantcategory + token;
		$.post(url,formdata).done(function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status>=0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");							
			}else{
				alert(feedback);
			}
		});		
	}
	// TAB 6: Information Add/Update
	function savepage6(){
		let url 				= 	site_base_url + "pushtag6";
		let applicationnumber 	= 	$("#applicantnumber").val().trim();
		let formdata 			= 	$("#frmobj6").serialize() + "&applicationnumber=" + applicationnumber + token;
		$.post(url,formdata).done(function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchworkexperiences();
				$("#btnreset6").trigger("click");
				$("#workid").val(0);
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");										
			}else{
				alert(feedback);
			}
		});
	}
	// TAB 7: Information Add/Update
	function savepage7(){
		let url 				= 	site_base_url + "pushtag7";
		let applicationnumber 	= 	$("#applicantnumber").val().trim();
		let formdata 			= 	$("#frmobj7").serialize() + "&applicationnumber=" + applicationnumber + token;
		$.post(url,formdata).done(function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchreferees();
				$("#btnreset7").trigger("click");
				$("#refereeid").val(0);
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");										
			}else{
				alert(feedback);
			}
		});
	}
	// TAB 8: Information Add/Update
	function savepage8(){
		let csrf_test_name 		=	$("#csrf_test_name").val();
		let linkurl 			= 	site_base_url + "pushtag8";
		let applicationnumber 	= 	$("#applicantnumber").val().trim();
		let formContent 		= 	new FormData($("#frmobj8")[0]);
		formContent.append("csrf_test_name", csrf_test_name);
		formContent.append("applicationnumber", applicationnumber);
		//Ajax Form Submission
		//--------------------
		$.ajax({
			url:  linkurl,
			type: 'POST',
			data: formContent,
			async: false,
			cache: false,
			contentType: false,
			processData: false,
			success: function (feedback){
				let data = $.parseJSON(feedback);
				if (data.status>=0){
					if (data.status==1){
						$("#passporttag").val(1);
					}
					$("#csrf_test_name").val(data.token);
					$("#anymsg").html(data.message);
					$("#openanydialog").trigger( "click");							
				}else{
					alert(feedback);
				}
			}
		});  
	}
	// FINALIZE APPLICATION
	function finalizeapplication(){
		let url 				= 	site_base_url + "appfinal";
		let applicationnumber 	= 	$("#applicantnumber").val().trim();
		let formdata 			= 	"applicationnumber=" + applicationnumber + token;
		$.post(url,formdata).done(function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				appprotect();
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");	
				let linkurl 	 	 = 	site_base_url + "getappacknw";
				window.location.href =  linkurl;
			}else{
				alert(feedback);
			}
		});
	}
	// Applicant Login
	// ---------------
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
				let url = site_base_url + "appdb";
				window.location.href=url;
			}else{
				alert(data);
			}
		});
	}
	
	/* 
	+------------------------+ 
	| EXCEPTIONAL OPERATIONS |
	+------------------------+*/
	function getallstates(){
		$("#stateoforigin").empty();
		let opt = "<option value=''></option>";
		$("#stateoforigin").append(opt);
		let url 		= site_base_url + "fetctas";
		$.getJSON(url,function(data){
			for(i=0; i<data.length; i++){
				let opt = "<option value='"+ data[i].statename +"'>" + data[i].statename + "</option>";
				$("#stateOptions").append(opt);
			}
		});
	}
	function getalllgabystate(gstate){
		$("#lgaOptions").empty();
		if (getstate==''){
			let opt = "<option value=''></option>";
			$("#lgaOptions").append(opt);	
		}
		let url = site_base_url + "fetctalg?getstate=" + gstate;
		$.getJSON(url,function(data){
			for(i=0; i<data.length; i++){
				let opt = "<option value='"+ data[i].lgname.toUpperCase()+"'>" + data[i].lgname.toUpperCase() + "</option>";
				$("#lgaOptions").append(opt);
			}
		});
	}
	function getallpositions(){
		$("#applicationpost").empty();
		let opt = "<option value=''></option>";
		$("#applicationpost").append(opt);		
		let applicantcategory = $("#applicantcategory").val();
		let url = site_base_url + "fetctpst?getcategory="+applicantcategory;
		$.getJSON(url,function(data){
			for(i=0; i<data.length; i++){
				let opt = "<option value='"+ data[i].description.toUpperCase()+"'>" + data[i].description.toUpperCase() + "</option>";
				$("#applicationpost").append(opt);
			}
		});
	}
	function getalldepartments(){
		$("#department").empty();
		let opt = "<option value=''></option>";
		$("#department").append(opt);		
		let url = site_base_url + "fetctdept";
		$.getJSON(url,function(data){
			for(i=0; i<data.length; i++){
				let opt = "<option value='"+ data[i].courseofstudyname.toUpperCase()+"'>" + data[i].courseofstudyname.toUpperCase() + "</option>";
				$("#department").append(opt);
			}
		});
	}
	function fetchinstitutionattended(){
		let appnumber =	$("#applicantnumber").val().trim();
		let url 	  = site_base_url + "fetctinstattend?appnumber="+appnumber;
		$("#tbrow2").empty();
		$.get(url,function(data){
			if (data!=0){
				$("#tbrow2").append(data);
			}
		});
	}
	function fetchacademicqualifications(){
		let appnumber =	$("#applicantnumber").val().trim();
		let url 	  = site_base_url + "fetctacadqual?appnumber="+appnumber;
		$("#tbrow3").empty();
		$.get(url,function(data){
			if (data!=0){
				$("#tbrow3").append(data);
			}
		});		
	}
	function fetchprofessionalqualifications(){
		let appnumber =	$("#applicantnumber").val().trim();
		let url 	  = site_base_url + "fetctprofqual?appnumber="+appnumber;
		$("#tbrow4").empty();
		$.get(url,function(data){
			if (data!=0){
				$("#tbrow4").append(data);
			}
		});		
	}
	function fetchworkexperiences(){
		let appnumber   =	$("#applicantnumber").val().trim();
		let appcategory =	$("#applicantcategory").val().trim();
		let url 	    = 	site_base_url + "fetctwrkexp?appnumber="+appnumber+"&appcategory="+appcategory;
		$("#tbrow6").empty();
		$.get(url,function(data){			
			if (data!=0){
				$("#tbrow6").append(data);
			}
		});				
	}
	function fetchreferees(){
		let appnumber =	$("#applicantnumber").val().trim();
		let url 	  = site_base_url + "fetctref?appnumber="+appnumber;
		$("#tbrow7").empty();
		$.get(url,function(data){
			if (data!=0){
				$("#tbrow7").append(data);
			}
		});			
	}
	function fetchallapplicantinfo(){
		let appnumber =	$("#applicantnumber").val().trim();
		let url 	  = site_base_url + "fetctappinfo?appnumber="+appnumber;
		$.get(url,function(feedback){
			if (feedback!=0){
				data = $.parseJSON(feedback);
				getstate = data.stateoforigin;
				getlga   = data.lga;  
				$("#placeofbirth").val(data.placeofbirth);
				$("#dateofbirth").val(data.dob);
				$("#gender").val(data.gender);
				$("#maritalstatus").val(data.maritalstatus);
				$("#nationality").val(data.nationality);
				$("#stateoforigin").val(data.stateoforigin);
				getalllgabystate(getstate);
				$("#numberofchildren").val(data.numberofchildren);
				$("#childrenages").val(data.childrenages);
				$("#homeaddress").val(data.homeaddress);
				$("#postaladdress").val(data.postaladdress);
				$("#applicationpost").val(data.applicationpost);
				$("#department").val(data.department);
				$("#employer").val(data.presentemployer);
				$("#emplstatus").val(data.presentstatus);
				$("#gradelevel").val(data.presentgradelevel);
				$("#salaryamount").val(data.presentamount);
				$("#presentresponsibilities").val(data.presentresponsibilities);
				$("#namesignature").val(data.namesignature);
				let appnumber    =  $("#applicantnumber").val().trim();
				let passportname =  appnumber.replaceAll("/","");
				let filepath	 = 	"docuuploads/" + passportname + ".jpg"; 
				let filepathx	 = 	"docuuploads/nopassport.jpg";                 
				let imgref 		 = 	site_base_url + filepath;
				let imgrefx		 = 	site_base_url + filepathx;
				$.ajax({
				    url:imgref,
				    type:'HEAD',
				    error: function(){
				        $('#imgprvw').attr('src',imgrefx);
				    },
				    success: function(){
				        $('#imgprvw').attr('src',imgref);
				        $("#passporttag").val(1);
				    }
				});
				applicantspecial();
				appprotect();
			}
		});	
	};
	function applicantspecial(){
		//alert(getlga)
		$("#lga").val(getlga);
	}
	/* RECORD SELECTION */
	function selectinstitution(getstr){
		let rowarr = getstr.split("|");
		$("#institutionid").val(rowarr[0]);
		$("#eduinstitution").val(rowarr[1]);
		$("#attendyr1").val(rowarr[2]);
		$("#attendyr2").val(rowarr[3]);
	}
	function selectacademicqualification(getstr){
		let rowarr = getstr.split("|");
		$("#qualid").val(rowarr[0]);
		$("#qualinstitution").val(rowarr[1]);
		$("#qualification").val(rowarr[2]);
		$("#qualificationdesc").val(rowarr[3]);
		$("#classgrade").val(rowarr[4]);
		$("#awardyear").val(rowarr[5]);
	}
	function selectprofessionalqualification(getstr){
		let rowarr = getstr.split("|");
		$("#proqualid").val(rowarr[0]);
		$("#awardingbody").val(rowarr[1]);
		$("#awardqualification").val(rowarr[2]);
		$("#yearofaward").val(rowarr[3]);
	}
	function selectworkexperience(getstr){
		let rowarr = getstr.split("|");
		$("#workid").val(rowarr[0]);
		$("#workyr1").val(rowarr[1]);
		$("#workyr2").val(rowarr[2]);
		$("#workposition").val(rowarr[3]);	
		$("#workorganization").val(rowarr[4]);
		$("#workresponsibilities").val(rowarr[5]);			
	}
	function selectreferee(getstr){
		let rowarr = getstr.split("|");
		$("#refereeid").val(rowarr[0]);
		$("#refereename").val(rowarr[1]);
		$("#refereegsmno").val(rowarr[2]);
		$("#refereeemail").val(rowarr[3]);	
		$("#refereecontactaddress").val(rowarr[4]);
	}	
	/* DELETE OPERATION */
	function deleteinstitution(getid){
		if (finaltag == 1){
			$("#anymsg").html('This action is prevented');
			$("#openanydialog").trigger("click");			
			return;
		}
		selrecid = getid;
		$("#btnyes").val(-1);
		$("#anyyesnomsg").html("Delete record now ?");
		$("#openanyyesnodialog").trigger("click");
	}
	function deleteselectedinstitution(){
		let url = site_base_url + "instdel?instid="+selrecid;
		$.get(url,function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchinstitutionattended();
				$("#institutionid").val(0);
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");										
			}else{
				alert(data);
			}
		});
	}
	function deleteacadequal(getid){
		if (finaltag == 1){
			$("#anymsg").html('This action is prevented');
			$("#openanydialog").trigger("click");			
			return;
		}		
		selrecid = getid;
		$("#btnyes").val(-2);
		$("#anyyesnomsg").html("Delete record now ?");
		$("#openanyyesnodialog").trigger("click");
	}
	function deleteselectedqualification(){
		let url = site_base_url + "qualdel?recid="+selrecid;
		$.get(url,function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchacademicqualifications();
				$("#qualid").val(0);
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");										
			}else{
				alert(data);
			}
		});		
	}
	function deleteprofequal(getid){
		if (finaltag == 1){
			$("#anymsg").html('This action is prevented');
			$("#openanydialog").trigger("click");			
			return;
		}		
		selrecid = getid;
		$("#btnyes").val(-3);
		$("#anyyesnomsg").html("Delete record now ?");
		$("#openanyyesnodialog").trigger("click");			
	}
	function deleteselectedprofessionalqualification(){
		let url = site_base_url + "profqualdel?recid="+selrecid;
		$.get(url,function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchprofessionalqualifications();
				$("#proqualid").val(0);
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");										
			}else{
				alert(data);
			}
		});				
	}	
	function deletewrkexp(getid){
		if (finaltag == 1){
			$("#anymsg").html('This action is prevented');
			$("#openanydialog").trigger("click");			
			return;
		}		
		selrecid = getid;
		$("#btnyes").val(-4);
		$("#anyyesnomsg").html("Delete record now ?");
		$("#openanyyesnodialog").trigger("click");		
	}
	function deleteselectedworkexperience(){
		let url = site_base_url + "wrkexpdel?recid="+selrecid;
		$.get(url,function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchworkexperiences();
				$("#workid").val(0);
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");										
			}else{
				alert(data);
			}
		});				
	}
	function deleteref(getid){
		if (finaltag == 1){
			$("#anymsg").html('This action is prevented');
			$("#openanydialog").trigger("click");			
			return;
		}		
		selrecid = getid;
		$("#btnyes").val(-5);
		$("#anyyesnomsg").html("Delete record now ?");
		$("#openanyyesnodialog").trigger("click");		
	}	
	function deleteselectedreferee(){
		let url = site_base_url + "refereedel?recid="+selrecid;
		$.get(url,function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchreferees();
				$("#refereeid").val(0);
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");										
			}else{
				alert(data);
			}
		});			
	}
	function appprotect(){
		finaltag = 1;
		let admincategory=$("#admincategory").val().trim();
		if (admincategory=='SUPER ADMIN'){
			finaltag = 0;
			$("#btnFinal").show();
			$("#btnPrintSlip").show();
			return;
		}else{
			$("#btnFinal").hide();
			$("#btnPrintSlip").hide();
		}
		$('form,input,select,textarea').attr("disabled", true);
		for (b=1; b<=8; b++){
			let nextbutton = "#btnpage" + b;
			$(nextbutton).prop('disabled', true);	
		}
	}