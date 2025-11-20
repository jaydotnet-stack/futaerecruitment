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
			for (i=2;i<=23;i++){
				let nexttab = "#tab" + i;
				$(nexttab).hide();
			}
			fetchinstitutionattended();
			fetchacademicqualifications();
			fetchdistinctions();
			fetchprofessionalqualifications();
			fetchreviewedjournals();
			fetchexternalexaminer();
			fetchworkexperiences();
			fetchprojectsupervision();
			fetchresearchinprogress();
			fetchfellowships();
			fetchgrants();
			fetchthesis();
			fetchtbooks();
			fetchtjournals();
			fetchtpapers();
			fetchtconferenceproceeding();	
			fetchtmonographs();
			fetchtconferences();
			fetchtextracurricularactivities();
			fetchreferees();
			fetchallapplicantinfo();
		}	

		$("#numberofchildren").on("keypress keyup paste", function(e) {
	        this.value = this.value.replace(/[^0-9]/g, '');      
	    });

		$("#bookcontribution").on("keypress keyup paste", function(e) {
        	this.value = this.value.replace(/[^0-9]/g, '');      
    	});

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
			$("#distinctionid").val(0);
			$("#distinction").val('');
			$("#remarks").val('');
		});
		$("#btnreset5").click(function(){
			$("#membershipid").val(0);
			$("#professionalbody").val('');
			$("#membershipgrade").val('');
		});		
		$("#btnreset6").click(function(){
			$("#journalid").val(0);
			$("#journal").val('');
		});
		$("#btnreset7").click(function(){
			$("#exexamid").val(0);
			$("#exinstitution").val('');
		});	
		$("#btnreset8").click(function(){
			$("#workid").val(0);
			$("#workposition").val('');
			$("#workorganization").val('');
			$("#workresponsibilities").val('');
		});	
		$("#btnreset10").click(function(){
			$("#supervisionid").val(0);
			$("#projecttitle").val('');
		});	
		$("#btnreset11").click(function(){
			$("#researchid").val(0);
			$("#research").val('');
		});				
		$("#btnreset12").click(function(){
			$("#fellowshipid").val(0);
			$("#fellowship").val('');
			$("#fellowshipinfo").val('');
		});	
		$("#btnreset13").click(function(){
			$("#grantid").val(0);
			$("#grant").val('');
			$("#grantamount").val('');
			$("#grantinfo").val('');
		});	
		$("#btnreset14").click(function(){
			$("#thesisid").val(0);
			$("#thesistitlte").val('');
			$("#thesisinstitution").val('');
		});
		$("#btnreset15").click(function(){
			$("#bookid").val(0);
			$("#booktitlte").val('');
			$("#bookcontribution").val('');
		});						
		$("#btnreset16").click(function(){
			$("#articleid").val(0);
			$("#artitletitlte").val('');
			$("#artitledescription").val('');
			$("#articlecontribution").val('');
		});	
		$("#btnreset17").click(function(){
			$("#paperid").val(0);
			$("#papertitle").val('');
			$("#papercontribution").val('');
		});	
		$("#btnreset18").click(function(){
			$("#conferenceid").val(0);
			$("#conferenceproceeding").val('');
		});	
		$("#btnreset19").click(function(){
			$("#monographid").val(0);
			$("#monograph").val('');
		});	
		$("#btnreset20").click(function(){
			$("#attendconfid").val(0);
			$("#conferenceattended").val('');
			$("#conferencedate").val('');
			$("#conferencepaper").val('');
		});	
		$("#btnreset21").click(function(){
			$("#extraid").val(0);
			$("#extracurricular").val('');
		});	
		$("#btnreset22").click(function(){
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
			let distinction = $("#distinction").val().trim();
			if (distinction==''){
				$("#anymsg").html('Enter the Distinction');
				$("#openanydialog").trigger( "click");	
				return;
			}
			$("#btnyes").val(5);
			$("#anyyesnomsg").html("Save record now ?");
			$("#openanyyesnodialog").trigger("click");
		});	
		$("#btnpage5").click(function(){
			let professionalbody 		= $("#professionalbody").val().trim();
			let membershipgrade  		= $("#membershipgrade").val().trim();
			if (professionalbody==''||membershipgrade==''){
				$("#anymsg").html('One or more fields are empty');
				$("#openanydialog").trigger( "click");	
				return;
			}
			$("#btnyes").val(6);
			$("#anyyesnomsg").html("Save record now ?");
			$("#openanyyesnodialog").trigger("click");
		});
		$("#btnpage6").click(function(){
			let journal	=	$("#journal").val().trim();
			if (journal==''){
				$("#anymsg").html('Enter the Journal Reviewed');
				$("#openanydialog").trigger( "click");	
				return;
			}
			$("#btnyes").val(7);
			$("#anyyesnomsg").html("Save record now ?");
			$("#openanyyesnodialog").trigger("click");
		});	
		$("#btnpage7").click(function(){
			let exinstitution = $("#exinstitution").val().trim();
			if (exinstitution==''){
				$("#anymsg").html('Enter the Institution');
				$("#openanydialog").trigger( "click");	
				return;
			}
			$("#btnyes").val(8);
			$("#anyyesnomsg").html("Save record now ?");
			$("#openanyyesnodialog").trigger("click");
		});
		$("#btnpage8").click(function(){
			let workposition			=	$("#workposition").val().trim();
			let workorganization		=	$("#workorganization").val().trim();
			let workresponsibilities	=	$("#workresponsibilities").val().trim();
			if (workposition==''||workorganization==''||workresponsibilities==''){
				$("#anymsg").html('One or more important fields are empty');
				$("#openanydialog").trigger( "click");	
				return;
			}
			$("#btnyes").val(9);
			$("#anyyesnomsg").html("Save record now ?");
			$("#openanyyesnodialog").trigger("click");
		});	
		$("#btnpage9").click(function(){
			let undergraduatecourses	=	$("#undergraduatecourses").val().trim();
			let postgraduatecourses		=	$("#postgraduatecourses").val().trim();
			$("#btnyes").val(10);
			$("#anyyesnomsg").html("Save record now ?");
			$("#openanyyesnodialog").trigger("click");
		});	
		$("#btnpage10").click(function(){
			let projecttitle = $("#projecttitle").val().trim();
			if (projecttitle==''){
				$("#anymsg").html('Enter the Project Title');
				$("#openanydialog").trigger( "click");	
				return;
			}
			$("#btnyes").val(11);
			$("#anyyesnomsg").html("Save record now ?");
			$("#openanyyesnodialog").trigger("click");
		});
		$("#btnpage11").click(function(){
			let research = $("#research").val().trim();
			if (research==''){
				$("#anymsg").html('Enter the Research');
				$("#openanydialog").trigger( "click");	
				return;
			}
			$("#btnyes").val(12);
			$("#anyyesnomsg").html("Save record now ?");
			$("#openanyyesnodialog").trigger("click");
		});
		$("#btnpage12").click(function(){
			let fellowship = $("#fellowship").val().trim();
			if (fellowship==''){
				$("#anymsg").html('Enter the Fellowship');
				$("#openanydialog").trigger( "click");	
				return;
			}
			$("#btnyes").val(13);
			$("#anyyesnomsg").html("Save record now ?");
			$("#openanyyesnodialog").trigger("click");
		});
		$("#btnpage13").click(function(){
			let grant 		= 	$("#grant").val().trim();
			let grantamount =	$("#grantamount").val().trim();
			if (grant==''||grantamount==''){
				$("#anymsg").html('One or more important fields are empty');
				$("#openanydialog").trigger( "click");	
				return;
			}
			$("#btnyes").val(14);
			$("#anyyesnomsg").html("Save record now ?");
			$("#openanyyesnodialog").trigger("click");
		});
		$("#btnpage14").click(function(){
			let thesistitlte 		= $("#thesistitlte").val().trim();
			let thesisinstitution 	= $("#thesisinstitution").val().trim();
			if (thesistitlte==''||thesisinstitution==''){
				$("#anymsg").html('One or more fields are empty');
				$("#openanydialog").trigger( "click");	
				return;
			}
			$("#btnyes").val(15);
			$("#anyyesnomsg").html("Save record now ?");
			$("#openanyyesnodialog").trigger("click");
		});
		$("#btnpage15").click(function(){
			let booktitlte 		 = $("#booktitlte").val().trim();
			let bookcontribution = $("#bookcontribution").val().trim();
			if (bookcontribution==''||booktitlte==''){
				$("#anymsg").html('one or more fields are empty');
				$("#openanydialog").trigger( "click");	
				return;
			}
			bookcontribution = parseInt(bookcontribution);
			if (bookcontribution>100){
				$("#anymsg").html('Your Contribution cannot be greater than 100%');
				$("#openanydialog").trigger( "click");	
				return;				
			}
			if (bookcontribution<=0){
				$("#anymsg").html('Your Contribution cannot be less than or equal to zero');
				$("#openanydialog").trigger( "click");	
				return;				
			}			
			$("#btnyes").val(16);
			$("#anyyesnomsg").html("Save record now ?");
			$("#openanyyesnodialog").trigger("click");
		});
		$("#btnpage16").click(function(){
			let artitletitlte 			= 	$("#artitletitlte").val().trim();
			let artitledescription		=	$("#artitledescription").val().trim();
			let articlecontribution		=	$("#articlecontribution").val().trim();
			if (artitletitlte==''||artitledescription==''||articlecontribution==''){
				$("#anymsg").html('One or more fields are empty');
				$("#openanydialog").trigger( "click");	
				return;
			}
			articlecontribution = parseInt(articlecontribution);
			if (articlecontribution>100){
				$("#anymsg").html('Your Contribution cannot be greater than 100%');
				$("#openanydialog").trigger( "click");	
				return;				
			}
			if (articlecontribution<=0){
				$("#anymsg").html('Your Contribution cannot be less than or equal to zero');
				$("#openanydialog").trigger( "click");	
				return;				
			}
			$("#btnyes").val(17);
			$("#anyyesnomsg").html("Save record now ?");
			$("#openanyyesnodialog").trigger("click");
		});
		$("#btnpage17").click(function(){
			let papertitle 		  = $("#papertitle").val().trim();
			let papercontribution =	$("#papercontribution").val().trim();
			if (papertitle==''||papercontribution==''){
				$("#anymsg").html('One or more fields are empty');
				$("#openanydialog").trigger( "click");	
				return;
			}
			papercontribution = parseInt(papercontribution);
			if (papercontribution>100){
				$("#anymsg").html('Your Contribution cannot be greater than 100%');
				$("#openanydialog").trigger( "click");	
				return;				
			}
			if (papercontribution<=0){
				$("#anymsg").html('Your Contribution cannot be less than or equal to zero');
				$("#openanydialog").trigger( "click");	
				return;				
			}			
			$("#btnyes").val(18);
			$("#anyyesnomsg").html("Save record now ?");
			$("#openanyyesnodialog").trigger("click");
		});
		$("#btnpage18").click(function(){
			let conferenceproceeding = $("#conferenceproceeding").val().trim();
			if (conferenceproceeding==''){
				$("#anymsg").html('Enter the Conference Proceeding');
				$("#openanydialog").trigger( "click");	
				return;
			}
			$("#btnyes").val(19);
			$("#anyyesnomsg").html("Save record now ?");
			$("#openanyyesnodialog").trigger("click");
		});
		$("#btnpage19").click(function(){
			let monograph = $("#monograph").val().trim();
			if (monograph==''){
				$("#anymsg").html('Enter the monograph/Technical Paper');
				$("#openanydialog").trigger( "click");	
				return;
			}
			$("#btnyes").val(20);
			$("#anyyesnomsg").html("Save record now ?");
			$("#openanyyesnodialog").trigger("click");
		});
		$("#btnpage20").click(function(){
			let conferenceattended = 	$("#conferenceattended").val().trim();
			let conferencedate     = 	$("#conferencedate").val().trim();
			let conferencepaper    =	$("#conferencepaper").val().trim();	
			if (conferenceattended==''||conferencedate==''||conferencepaper==''){
				$("#anymsg").html('One or more fields are empty');
				$("#openanydialog").trigger( "click");	
				return;
			}
			$("#btnyes").val(21);
			$("#anyyesnomsg").html("Save record now ?");
			$("#openanyyesnodialog").trigger("click");
		});
		$("#btnpage21").click(function(){
			let extracurricular = $("#extracurricular").val().trim();
			if (extracurricular==''){
				$("#anymsg").html('Enter the Extra Curricular Activity');
				$("#openanydialog").trigger( "click");	
				return;
			}
			$("#btnyes").val(22);
			$("#anyyesnomsg").html("Save record now ?");
			$("#openanyyesnodialog").trigger("click");
		});
		$("#btnpage22").click(function(){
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
			tableobj  = document.getElementById("table22");
			tbrows 	  = (tableobj.rows.length) - 1;
			$("#refereecnt").val(tbrows);
			if (refereeid==0 && tbrows>=3){
				$("#anymsg").html('You can only add maximum of three(3) referees');
				$("#openanydialog").trigger( "click");	
				return;				
			}
			$("#btnyes").val(23);
			$("#anyyesnomsg").html("Save record now ?");
			$("#openanyyesnodialog").trigger("click");
		});																			
		$("#btnpage23").click(function(){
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
			$("#btnyes").val(24);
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
					$("#btnyes").val(25);
					$("#anyyesnomsg").html("Are you sure you have supplied all that is required of you? If you finalize your application you want have the privilege of editing the record again. Do you want to go ahead and finalize your application?");
					$("#openanyyesnodialog").trigger("click");	
			    }
			});
		});
		$("#btnPrintSlip").click(function(){
			let linkurl 	= 	site_base_url + "getappacknw";
			let prnwindow	=	window.open(linkurl, "_blank");			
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
			for (i=tabcnt;i<=23;i++){
				let nexttab = "#tab" + i;
				$(nexttab).hide();
			}						
		}else{
			for (i=2;i<=23;i++){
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
			savepage9();
		}else if (respond==11){
			savepage10();
		}else if (respond==12){
			savepage11();
		}else if (respond==13){
			savepage12();
		}else if (respond==14){
			savepage13();
		}else if (respond==15){
			savepage14();
		}else if (respond==16){
			savepage15();
		}else if (respond==17){
			savepage16();
		}else if (respond==18){
			savepage17();
		}else if (respond==19){
			savepage18();
		}else if (respond==20){
			savepage19();
		}else if (respond==21){
			savepage20();
		}else if (respond==22){
			savepage21();
		}else if (respond==23){
			savepage22();
		}else if (respond==24){
			savepage23();
		}else if (respond==25){
			finalizeapplication();
		}else if (respond==-1){
			deleteselectedinstitution();
		}else if (respond==-2){
			deleteselectedqualification();
		}else if (respond==-3){
			deleteselecteddistinction();
		}else if (respond==-30){
			deleteselectedprofessionalqualification();
		}else if (respond==-4){
			deleteselectedworkexperience();
		}else if (respond==-40){
			deleteselectedreviewedjournal();
		}else if (respond==-5){
			deleteselectedreferee();
		}else if (respond==-50){
			deleteselectedexternalexaminer();
		}else if (respond==-6){
			deleteselectedprojectsupervision();
		}else if (respond==-7){
			deleteselectedresearchinprogresss();
		}else if (respond==-8){
			deleteselectedfellowship();
		}else if (respond==-9){
			deleteselectedgrant();
		}else if (respond==-10){
			deleteselectedthesis();
		}else if (respond==-11){
			deleteselectedbook();
		}else if (respond==-12){
			deleteselectedjournal();
		}else if (respond==-13){
			deleteselectedpaper();
		}else if (respond==-14){
			deleteselectedconfproceeding();
		}else if (respond==-15){
			deleteselectedmonograph();
		}else if (respond==-16){
			deleteselectedconference();
		}else if (respond==-17){
			deleteselectedextracurricularactivity();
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
		let url 				= 	site_base_url + "pushtag4b";
		let applicationnumber 	= 	$("#applicantnumber").val().trim();
		let formdata 			= 	$("#frmobj4").serialize() + "&applicationnumber=" + applicationnumber + token;
		$.post(url,formdata).done(function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchdistinctions();
				$("#btnreset4").trigger("click");
				$("#distinctionid").val(0);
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
		let url 				= 	site_base_url + "pushtag5b";
		let applicationnumber 	= 	$("#applicantnumber").val().trim();
		let applicantcategory 	=	$("#applicantcategory").val().trim();
		let formdata 			= 	$("#frmobj5").serialize() + "&applicationnumber=" + applicationnumber + "&applicantcategory=" + applicantcategory + token;
		$.post(url,formdata).done(function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchprofessionalqualifications();
				$("#btnreset5").trigger("click");
				$("#membershipid").val(0);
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
		let url 				= 	site_base_url + "pushtag6b";
		let applicationnumber 	= 	$("#applicantnumber").val().trim();
		let formdata 			= 	$("#frmobj6").serialize() + "&applicationnumber=" + applicationnumber + token;
		$.post(url,formdata).done(function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchreviewedjournals();
				$("#btnreset6").trigger("click");
				$("#journalid").val(0);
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
		let url 				= 	site_base_url + "pushtag7b";
		let applicationnumber 	= 	$("#applicantnumber").val().trim();
		let formdata 			= 	$("#frmobj7").serialize() + "&applicationnumber=" + applicationnumber + token;
		$.post(url,formdata).done(function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchexternalexaminer();
				$("#btnreset7").trigger("click");
				$("#exexamid").val(0);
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
		let url 				= 	site_base_url + "pushtag8b";
		let applicationnumber 	= 	$("#applicantnumber").val().trim();
		let formdata 			= 	$("#frmobj8").serialize() + "&applicationnumber=" + applicationnumber + token;
		$.post(url,formdata).done(function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchworkexperiences();
				$("#btnreset8").trigger("click");
				$("#workid").val(0);
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");										
			}else{
				alert(feedback);
			}
		});
	}
	// TAB 9: Information Add/Update
	function savepage9(){
		let url 				= 	site_base_url + "pushtag9";
		let applicationnumber 	= 	$("#applicantnumber").val().trim();
		let applicantcategory 	=	$("#applicantcategory").val().trim();
		let emailaddress		=	$("#emailaddress").val().trim();
		let formdata 			= 	$("#frmobj9").serialize() + "&applicationnumber=" + applicationnumber + "&applicantcategory=" + applicantcategory + "&emailaddress=" + emailaddress + token;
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
	// TAB 10: Information Add/Update
	function savepage10(){
		let url 				= 	site_base_url + "pushtag10";
		let applicationnumber 	= 	$("#applicantnumber").val().trim();
		let formdata 			= 	$("#frmobj10").serialize() + "&applicationnumber=" + applicationnumber + token;
		$.post(url,formdata).done(function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchprojectsupervision();
				$("#btnreset10").trigger("click");
				$("#supervisionid").val(0);
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");										
			}else{
				alert(feedback);
			}
		});
	}
	// TAB 11: Information Add/Update
	function savepage11(){
		let url 				= 	site_base_url + "pushtag11";
		let applicationnumber 	= 	$("#applicantnumber").val().trim();
		let formdata 			= 	$("#frmobj11").serialize() + "&applicationnumber=" + applicationnumber + token;
		$.post(url,formdata).done(function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchresearchinprogress();
				$("#btnreset11").trigger("click");
				$("#researchid").val(0);
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");										
			}else{
				alert(feedback);
			}
		});
	}
	// TAB 12: Information Add/Update
	function savepage12(){
		let url 				= 	site_base_url + "pushtag12";
		let applicationnumber 	= 	$("#applicantnumber").val().trim();
		let formdata 			= 	$("#frmobj12").serialize() + "&applicationnumber=" + applicationnumber + token;
		$.post(url,formdata).done(function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchfellowships();
				$("#btnreset12").trigger("click");
				$("#fellowshipid").val(0);
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");										
			}else{
				alert(feedback);
			}
		});
	}
	// TAB 13: Information Add/Update
	function savepage13(){
		let url 				= 	site_base_url + "pushtag13";
		let applicationnumber 	= 	$("#applicantnumber").val().trim();
		let formdata 			= 	$("#frmobj13").serialize() + "&applicationnumber=" + applicationnumber + token;
		$.post(url,formdata).done(function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchgrants();
				$("#btnreset13").trigger("click");
				$("#grantid").val(0);
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");										
			}else{
				alert(feedback);
			}
		});
	}
	// TAB 14: Information Add/Update
	function savepage14(){
		let url 				= 	site_base_url + "pushtag14";
		let applicationnumber 	= 	$("#applicantnumber").val().trim();
		let formdata 			= 	$("#frmobj14").serialize() + "&applicationnumber=" + applicationnumber + token;
		$.post(url,formdata).done(function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchthesis();
				$("#btnreset14").trigger("click");
				$("#thesisid").val(0);
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");										
			}else{
				alert(feedback);
			}
		});
	}
	// TAB 15: Information Add/Update
	function savepage15(){
		let url 				= 	site_base_url + "pushtag15";
		let applicationnumber 	= 	$("#applicantnumber").val().trim();
		let formdata 			= 	$("#frmobj15").serialize() + "&applicationnumber=" + applicationnumber + token;
		$.post(url,formdata).done(function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchtbooks();
				$("#btnreset15").trigger("click");
				$("#bookid").val(0);
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");										
			}else{
				alert(feedback);
			}
		});
	}
	// TAB 16: Information Add/Update
	function savepage16(){
		let url 				= 	site_base_url + "pushtag16";
		let applicationnumber 	= 	$("#applicantnumber").val().trim();
		let formdata 			= 	$("#frmobj16").serialize() + "&applicationnumber=" + applicationnumber + token;
		$.post(url,formdata).done(function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchtjournals();
				$("#btnreset16").trigger("click");
				$("#articleid").val(0);
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");										
			}else{
				alert(feedback);
			}
		});
	}
	// TAB 17: Information Add/Update
	function savepage17(){
		let url 				= 	site_base_url + "pushtag17";
		let applicationnumber 	= 	$("#applicantnumber").val().trim();
		let formdata 			= 	$("#frmobj17").serialize() + "&applicationnumber=" + applicationnumber + token;
		$.post(url,formdata).done(function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchtpapers();
				$("#btnreset17").trigger("click");
				$("#paperid").val(0);
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");										
			}else{
				alert(feedback);
			}
		});
	}
	// TAB 18: Information Add/Update
	function savepage18(){
		let url 				= 	site_base_url + "pushtag18";
		let applicationnumber 	= 	$("#applicantnumber").val().trim();
		let formdata 			= 	$("#frmobj18").serialize() + "&applicationnumber=" + applicationnumber + token;
		$.post(url,formdata).done(function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchtconferenceproceeding();
				$("#btnreset18").trigger("click");
				$("#conferenceid").val(0);
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");										
			}else{
				alert(feedback);
			}
		});
	}
	// TAB 19: Information Add/Update
	function savepage19(){
		let url 				= 	site_base_url + "pushtag19";
		let applicationnumber 	= 	$("#applicantnumber").val().trim();
		let formdata 			= 	$("#frmobj19").serialize() + "&applicationnumber=" + applicationnumber + token;
		$.post(url,formdata).done(function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchtmonographs();
				$("#btnreset19").trigger("click");
				$("#monographid").val(0);
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");										
			}else{
				alert(feedback);
			}
		});
	}
	// TAB 20: Information Add/Update
	function savepage20(){
		let url 				= 	site_base_url + "pushtag20";
		let applicationnumber 	= 	$("#applicantnumber").val().trim();
		let formdata 			= 	$("#frmobj20").serialize() + "&applicationnumber=" + applicationnumber + token;
		$.post(url,formdata).done(function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchtconferences();
				$("#btnreset20").trigger("click");
				$("#attendconfid").val(0);
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");										
			}else{
				alert(feedback);
			}
		});
	}
	// TAB 21: Information Add/Update
	function savepage21(){
		let url 				= 	site_base_url + "pushtag21";
		let applicationnumber 	= 	$("#applicantnumber").val().trim();
		let formdata 			= 	$("#frmobj21").serialize() + "&applicationnumber=" + applicationnumber + token;
		$.post(url,formdata).done(function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchtextracurricularactivities();
				$("#btnreset21").trigger("click");
				$("#extraid").val(0);
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");										
			}else{
				alert(feedback);
			}
		});
	}
	// TAB 21: Information Add/Update
	function savepage22(){
		let url 				= 	site_base_url + "pushtag7";
		let applicationnumber 	= 	$("#applicantnumber").val().trim();
		let formdata 			= 	$("#frmobj22").serialize() + "&applicationnumber=" + applicationnumber + token;
		$.post(url,formdata).done(function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchreferees();
				$("#btnreset22").trigger("click");
				$("#refereeid").val(0);
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");										
			}else{
				alert(feedback);
			}
		});
	}
	// TAB 23: Information Add/Update
	function savepage23(){
		let csrf_test_name 		=	$("#csrf_test_name").val();
		let linkurl 			= 	site_base_url + "pushtag8";
		let applicationnumber 	= 	$("#applicantnumber").val().trim();
		let formContent 		= 	new FormData($("#frmobj23")[0]);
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
				let linkurl 	= 	site_base_url + "getappacknw";
				let prnwindow	=	window.open(linkurl, "_blank");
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
	function fetchdistinctions(){
		let appnumber =	$("#applicantnumber").val().trim();
		let url 	  = site_base_url + "fetctdisc?appnumber="+appnumber;
		$("#tbrow4").empty();
		$.get(url,function(data){
			if (data!=0){
				$("#tbrow4").append(data);
			}
		});		
	}
	function fetchprofessionalqualifications(){
		let appnumber =	$("#applicantnumber").val().trim();
		let url 	  = site_base_url + "fetctprofqual?appnumber="+appnumber;
		$("#tbrow5").empty();
		$.get(url,function(data){
			if (data!=0){
				$("#tbrow5").append(data);
			}
		});		
	}	
	function fetchreviewedjournals(){
		let appnumber =	$("#applicantnumber").val().trim();
		let url 	  = site_base_url + "fetctrevjnl?appnumber="+appnumber;
		$("#tbrow6").empty();
		$.get(url,function(data){
			if (data!=0){
				$("#tbrow6").append(data);
			}
		});			
	}
	function fetchexternalexaminer(){
		let appnumber =	$("#applicantnumber").val().trim();
		let url 	  = site_base_url + "fetctexexam?appnumber="+appnumber;
		$("#tbrow7").empty();
		$.get(url,function(data){
			if (data!=0){
				$("#tbrow7").append(data);
			}
		});			
	}
	function fetchworkexperiences(){
		let appnumber 	=	$("#applicantnumber").val().trim();
		let appcategory =	$("#applicantcategory").val().trim();
		let url 	    = 	site_base_url + "fetctwrkexp?appnumber="+appnumber+"&appcategory="+appcategory;
		$("#tbrow8").empty();
		$.get(url,function(data){			
			if (data!=0){
				$("#tbrow8").append(data);
			}
		});				
	}
	function fetchprojectsupervision(){
		let appnumber =	$("#applicantnumber").val().trim();
		let url 	  = site_base_url + "fetctprojsup?appnumber="+appnumber;
		$("#tbrow10").empty();
		$.get(url,function(data){
			if (data!=0){
				$("#tbrow10").append(data);
			}
		});				
	}
	function fetchresearchinprogress(){
		let appnumber =	$("#applicantnumber").val().trim();
		let url 	  = site_base_url + "fetctrschprog?appnumber="+appnumber;
		$("#tbrow11").empty();
		$.get(url,function(data){
			if (data!=0){
				$("#tbrow11").append(data);
			}
		});			
	}
	function fetchfellowships(){
		let appnumber =	$("#applicantnumber").val().trim();
		let url 	  = site_base_url + "fetctfellow?appnumber="+appnumber;
		$("#tbrow12").empty();
		$.get(url,function(data){
			if (data!=0){
				$("#tbrow12").append(data);
			}
		});			
	}
	function fetchgrants(){
		let appnumber =	$("#applicantnumber").val().trim();
		let url 	  = site_base_url + "fetctgrt?appnumber="+appnumber;
		$("#tbrow13").empty();
		$.get(url,function(data){
			if (data!=0){
				$("#tbrow13").append(data);
			}
		});				
	}
	function fetchthesis(){
		let appnumber =	$("#applicantnumber").val().trim();
		let url 	  = site_base_url + "fetctthes?appnumber="+appnumber;
		$("#tbrow14").empty();
		$.get(url,function(data){
			if (data!=0){
				$("#tbrow14").append(data);
			}
		});				
	}
	function fetchtbooks(){
		let appnumber =	$("#applicantnumber").val().trim();
		let url 	  = site_base_url + "fetctbks?appnumber="+appnumber;
		$("#tbrow15").empty();
		$.get(url,function(data){
			if (data!=0){
				$("#tbrow15").append(data);
			}
		});				
	}
	function fetchtjournals(){
		let appnumber =	$("#applicantnumber").val().trim();
		let url 	  = site_base_url + "fetctjnl?appnumber="+appnumber;
		$("#tbrow16").empty();
		$.get(url,function(data){
			if (data!=0){
				$("#tbrow16").append(data);
			}
		});			
	}
	function fetchtpapers(){
		let appnumber =	$("#applicantnumber").val().trim();
		let url 	  = site_base_url + "fetctpaps?appnumber="+appnumber;
		$("#tbrow17").empty();
		$.get(url,function(data){
			if (data!=0){
				$("#tbrow17").append(data);
			}
		});			
	}
	function fetchtconferenceproceeding(){
		let appnumber =	$("#applicantnumber").val().trim();
		let url 	  = site_base_url + "fetctconfpro?appnumber="+appnumber;
		$("#tbrow18").empty();
		$.get(url,function(data){
			if (data!=0){
				$("#tbrow18").append(data);
			}
		});			
	}
	function fetchtmonographs(){
		let appnumber =	$("#applicantnumber").val().trim();
		let url 	  = site_base_url + "fetctmono?appnumber="+appnumber;
		$("#tbrow19").empty();
		$.get(url,function(data){
			if (data!=0){
				$("#tbrow19").append(data);
			}
		});			
	}
	function fetchtconferences(){
		let appnumber =	$("#applicantnumber").val().trim();
		let url 	  = site_base_url + "fetctconf?appnumber="+appnumber;
		$("#tbrow20").empty();
		$.get(url,function(data){
			if (data!=0){
				$("#tbrow20").append(data);
			}
		});			
	}
	function fetchtextracurricularactivities(){
		let appnumber =	$("#applicantnumber").val().trim();
		let url 	  = site_base_url + "fetctextra?appnumber="+appnumber;
		$("#tbrow21").empty();
		$.get(url,function(data){
			if (data!=0){
				$("#tbrow21").append(data);
			}
		});			
	}
	function fetchreferees(){
		let appnumber =	$("#applicantnumber").val().trim();
		let url 	  = site_base_url + "fetctref?appnumber="+appnumber;
		$("#tbrow22").empty();
		$.get(url,function(data){
			if (data!=0){
				$("#tbrow22").append(data);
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
				$("#undergraduatecourses").val(data.undergraduatecoursestaught);
				$("#postgraduatecourses").val(data.postgraduatecoursestaught);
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
	function selectdistinctions(getstr){
		let rowarr = getstr.split("|");
		$("#distinctionid").val(rowarr[0]);
		$("#distinction").val(rowarr[1]);
		$("#distinctionyear").val(rowarr[2]);
		$("#remarks").val(rowarr[3]);
	}
	function selectprofessionalqualification(getstr){
		let rowarr = getstr.split("|");
		$("#membershipid").val(rowarr[0]);
		$("#professionalbody").val(rowarr[1]);
		$("#membershipgrade").val(rowarr[2]);
		$("#membershipyear").val(rowarr[3]);
	}
	function selectreviewedjournal(getstr){
		let rowarr = getstr.split("|");
		$("#journalid").val(rowarr[0]);
		$("#journal").val(rowarr[1]);
		$("#journaltype").val(rowarr[2]);
		$("#journalyear1").val(rowarr[3]);	
		$("#journalyear2").val(rowarr[4]);		
	}
	function selectexternalexaminer(getstr){
		let rowarr = getstr.split("|");
		$("#exexamid").val(rowarr[0]);
		$("#exinstitution").val(rowarr[1]);
		$("#excategory").val(rowarr[2]);
		$("#exyear1").val(rowarr[3]);	
		$("#exyear2").val(rowarr[4]);		
	}
	function selectworkexperience(getstr){
		let rowarr = getstr.split("|");
		$("#workid").val(rowarr[0]);
		$("#workyr1").val(rowarr[1]);
		$("#workyr2").val(rowarr[2]);
		$("#workposition").val(rowarr[3]);	
		$("#workorganization").val(rowarr[4]);
		$("#workresponsibilities").val(rowarr[5]);	
		$("#workcategory").val(rowarr[6]);		
	}
	function selectprojectsupervision(getstr){
		let rowarr = getstr.split("|");
		$("#supervisionid").val(rowarr[0]);
		$("#supervisiondegree").val(rowarr[1]);
		$("#supervisioncategory").val(rowarr[2]);
		$("#projecttitle").val(rowarr[3]);	
	}
	function selectresearchinprogress(getstr){
		let rowarr = getstr.split("|");
		$("#researchid").val(rowarr[0]);
		$("#research").val(rowarr[1]);
		$("#researchstatus").val(rowarr[2]);
	}
	function selectfellowship(getstr){
		let rowarr = getstr.split("|");
		$("#fellowshipid").val(rowarr[0]);
		$("#fellowship").val(rowarr[1]);
		$("#fellowshipcategory").val(rowarr[2]);
		$("#fellowshipinfo").val(rowarr[3]);		
	}
	function selectgrant(getstr){
		let rowarr = getstr.split("|");
		$("#grantid").val(rowarr[0]);
		$("#grant").val(rowarr[1]);
		$("#grantcategory").val(rowarr[2]);
		$("#grantamount").val(rowarr[3]);
		$("#grantinfo").val(rowarr[4]);		
	}
	function selectthesis(getstr){
		let rowarr = getstr.split("|");
		$("#thesisid").val(rowarr[0]);
		$("#thesistitlte").val(rowarr[1]);
		$("#thesisprogramme").val(rowarr[2]);
		$("#thesisyear").val(rowarr[3]);
		$("#thesisinstitution").val(rowarr[4]);		
	}
	function selectbook(getstr){
		let rowarr = getstr.split("|");
		$("#bookid").val(rowarr[0]);
		$("#booktitlte").val(rowarr[1]);
		$("#bookauthorship").val(rowarr[2]);
		$("#bookcontribution").val(rowarr[3]);		
	}
	function selectjournal(getstr){
		let rowarr = getstr.split("|");
		$("#articleid").val(rowarr[0]);
		$("#artitletitlte").val(rowarr[1]);
		$("#artitledescription").val(rowarr[2]);
		$("#articleauthorship").val(rowarr[3]);	
		$("#articleyear").val(rowarr[4]);	
		$("#articlecontribution").val(rowarr[5]);
	}
	function selectpaper(getstr){
		let rowarr = getstr.split("|");
		$("#paperid").val(rowarr[0]);
		$("#papertitle").val(rowarr[1]);
		$("#paperauthorship").val(rowarr[2]);	
		$("#paperyear").val(rowarr[3]);	
		$("#papercontribution").val(rowarr[4]);
	}
	function selectconfproceeding(getstr){
		let rowarr = getstr.split("|");
		$("#conferenceid").val(rowarr[0]);
		$("#conferenceproceeding").val(rowarr[1]);
		$("#confyear").val(rowarr[2]);	
	}
	function selectmonograph(getstr){
		let rowarr = getstr.split("|");
		$("#monographid").val(rowarr[0]);
		$("#monograph").val(rowarr[1]);
		$("#monoyear").val(rowarr[2]);	
	}
	function selectconference(getstr){
		let rowarr = getstr.split("|");
		$("#attendconfid").val(rowarr[0]);
		$("#conferenceattended").val(rowarr[1]);
		$("#conferencedate").val(rowarr[2]);
		$("#conferencepaper").val(rowarr[3]);	
	}
	function selectextra(getstr){
		let rowarr = getstr.split("|");
		$("#extraid").val(rowarr[0]);
		$("#extracurricular").val(rowarr[1]);
		$("#extrawhere").val(rowarr[2]);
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
	function deletedistinct(getid){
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
	function deleteselecteddistinction(){
		let url = site_base_url + "distinctdel?recid="+selrecid;
		$.get(url,function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchdistinctions();
				$("#distinctionid").val(0);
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
		$("#btnyes").val(-30);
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
				$("#membershipid").val(0);
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");										
			}else{
				alert(data);
			}
		});				
	}
	function deletereviwjourn(getid){
		if (finaltag == 1){
			$("#anymsg").html('This action is prevented');
			$("#openanydialog").trigger("click");			
			return;
		}		
		selrecid = getid;
		$("#btnyes").val(-40);
		$("#anyyesnomsg").html("Delete record now ?");
		$("#openanyyesnodialog").trigger("click");			
	}
	function deleteselectedreviewedjournal(){
		let url = site_base_url + "rvwjournaldel?recid="+selrecid;
		$.get(url,function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchreviewedjournals();
				$("#journalid").val(0);
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");										
			}else{
				alert(data);
			}
		});			
	}
	function deleteexexam(getid){
		if (finaltag == 1){
			$("#anymsg").html('This action is prevented');
			$("#openanydialog").trigger("click");			
			return;
		}		
		selrecid = getid;
		$("#btnyes").val(-50);
		$("#anyyesnomsg").html("Delete record now ?");
		$("#openanyyesnodialog").trigger("click");			
	}
	function deleteselectedexternalexaminer(){
		let url = site_base_url + "exexamdel?recid="+selrecid;
		$.get(url,function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchexternalexaminer();
				$("#exexamid").val(0);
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
	function deleteprojsup(getid){
		if (finaltag == 1){
			$("#anymsg").html('This action is prevented');
			$("#openanydialog").trigger("click");			
			return;
		}		
		selrecid = getid;
		$("#btnyes").val(-6);
		$("#anyyesnomsg").html("Delete record now ?");
		$("#openanyyesnodialog").trigger("click");			
	}
	function deleteselectedprojectsupervision(){
		let url = site_base_url + "projsupdel?recid="+selrecid;
		$.get(url,function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchprojectsupervision();
				$("#supervisionid").val(0);
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");										
			}else{
				alert(data);
			}
		});			
	}
	function deleterschinproj(getid){
		if (finaltag == 1){
			$("#anymsg").html('This action is prevented');
			$("#openanydialog").trigger("click");			
			return;
		}		
		selrecid = getid;
		$("#btnyes").val(-7);
		$("#anyyesnomsg").html("Delete record now ?");
		$("#openanyyesnodialog").trigger("click");		
	}
	function deleteselectedresearchinprogresss(){
		let url = site_base_url + "rschprogdel?recid="+selrecid;
		$.get(url,function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchresearchinprogress();
				$("#researchid").val(0);
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");										
			}else{
				alert(data);
			}
		});			
	}
	function deletefellow(getid){
		if (finaltag == 1){
			$("#anymsg").html('This action is prevented');
			$("#openanydialog").trigger("click");			
			return;
		}		
		selrecid = getid;
		$("#btnyes").val(-8);
		$("#anyyesnomsg").html("Delete record now ?");
		$("#openanyyesnodialog").trigger("click");	
	}
	function deleteselectedfellowship(){
		let url = site_base_url + "fellowdel?recid="+selrecid;
		$.get(url,function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchfellowships();
				$("#fellowshipid").val(0);
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");										
			}else{
				alert(data);
			}
		});			
	}
	function deletegrnt(getid){
		if (finaltag == 1){
			$("#anymsg").html('This action is prevented');
			$("#openanydialog").trigger("click");			
			return;
		}		
		selrecid = getid;
		$("#btnyes").val(-9);
		$("#anyyesnomsg").html("Delete record now ?");
		$("#openanyyesnodialog").trigger("click");	
	}
	function deleteselectedgrant(){
		let url = site_base_url + "grtdel?recid="+selrecid;
		$.get(url,function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchgrants();
				$("#grantid").val(0);
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");										
			}else{
				alert(data);
			}
		});			
	}
	function deletethes(getid){
		if (finaltag == 1){
			$("#anymsg").html('This action is prevented');
			$("#openanydialog").trigger("click");			
			return;
		}		
		selrecid = getid;
		$("#btnyes").val(-10);
		$("#anyyesnomsg").html("Delete record now ?");
		$("#openanyyesnodialog").trigger("click");	
	}
	function deleteselectedthesis(){
		let url = site_base_url + "thesdel?recid="+selrecid;
		$.get(url,function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchthesis();
				$("#thesisid").val(0);
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");										
			}else{
				alert(data);
			}
		});			
	}
	function deletebks(getid){
		if (finaltag == 1){
			$("#anymsg").html('This action is prevented');
			$("#openanydialog").trigger("click");			
			return;
		}		
		selrecid = getid;
		$("#btnyes").val(-11);
		$("#anyyesnomsg").html("Delete record now ?");
		$("#openanyyesnodialog").trigger("click");	
	}
	function deleteselectedbook(){
		let url = site_base_url + "bksdel?recid="+selrecid;
		$.get(url,function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchtbooks();
				$("#bookid").val(0);
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");										
			}else{
				alert(data);
			}
		});			
	}
	function deletejnl(getid){
		if (finaltag == 1){
			$("#anymsg").html('This action is prevented');
			$("#openanydialog").trigger("click");			
			return;
		}		
		selrecid = getid;
		$("#btnyes").val(-12);
		$("#anyyesnomsg").html("Delete record now ?");
		$("#openanyyesnodialog").trigger("click");	
	}
	function deleteselectedjournal(){
		let url = site_base_url + "jnldel?recid="+selrecid;
		$.get(url,function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchtjournals();
				$("#articleid").val(0);
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");										
			}else{
				alert(data);
			}
		});			
	}
	function deletepap(getid){
		if (finaltag == 1){
			$("#anymsg").html('This action is prevented');
			$("#openanydialog").trigger("click");			
			return;
		}		
		selrecid = getid;
		$("#btnyes").val(-13);
		$("#anyyesnomsg").html("Delete record now ?");
		$("#openanyyesnodialog").trigger("click");	
	}
	function deleteselectedpaper(){
		let url = site_base_url + "papdel?recid="+selrecid;
		$.get(url,function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchtpapers();
				$("#paperid").val(0);
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");										
			}else{
				alert(data);
			}
		});			
	}
	function deleteconfpro(getid){
		if (finaltag == 1){
			$("#anymsg").html('This action is prevented');
			$("#openanydialog").trigger("click");			
			return;
		}		
		selrecid = getid;
		$("#btnyes").val(-14);
		$("#anyyesnomsg").html("Delete record now ?");
		$("#openanyyesnodialog").trigger("click");	
	}
	function deleteselectedconfproceeding(){
		let url = site_base_url + "confprodel?recid="+selrecid;
		$.get(url,function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchtconferenceproceeding();
				$("#conferenceid").val(0);
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");										
			}else{
				alert(data);
			}
		});			
	}
	function deletemono(getid){
		if (finaltag == 1){
			$("#anymsg").html('This action is prevented');
			$("#openanydialog").trigger("click");			
			return;
		}		
		selrecid = getid;
		$("#btnyes").val(-15);
		$("#anyyesnomsg").html("Delete record now ?");
		$("#openanyyesnodialog").trigger("click");	
	}
	function deleteselectedmonograph(){
		let url = site_base_url + "monodel?recid="+selrecid;
		$.get(url,function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchtmonographs();
				$("#monographid").val(0);
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");										
			}else{
				alert(data);
			}
		});			
	}
	function deleteconf(getid){
		if (finaltag == 1){
			$("#anymsg").html('This action is prevented');
			$("#openanydialog").trigger("click");			
			return;
		}		
		selrecid = getid;
		$("#btnyes").val(-16);
		$("#anyyesnomsg").html("Delete record now ?");
		$("#openanyyesnodialog").trigger("click");	
	}
	function deleteselectedconference(){
		let url = site_base_url + "confdel?recid="+selrecid;
		$.get(url,function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchtconferences();
				$("#attendconfid").val(0);
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");										
			}else{
				alert(data);
			}
		});			
	}
	function deleteext(getid){
		if (finaltag == 1){
			$("#anymsg").html('This action is prevented');
			$("#openanydialog").trigger("click");			
			return;
		}		
		selrecid = getid;
		$("#btnyes").val(-17);
		$("#anyyesnomsg").html("Delete record now ?");
		$("#openanyyesnodialog").trigger("click");	
	}
	function deleteselectedextracurricularactivity(){
		let url = site_base_url + "extradel?recid="+selrecid;
		$.get(url,function(feedback){
			let data = $.parseJSON(feedback);
			if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger( "click");
			}else if(data.status==1){
				fetchtextracurricularactivities();
				$("#extraid").val(0);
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
		for (b=1; b<=23; b++){
			let nextbutton = "#btnpage" + b;
			$(nextbutton).prop('disabled', true);	
		}
	}