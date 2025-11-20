	var site_base_url 	=  app_url;
	var token 			=	"&csrf_test_name=" + $("#csrf_test_name").val();
	var voteref 		= 	"";
	var selrecid 		= 	0;
	/*--------------------------+
	| MAIN QUERY ADMINISTRATION |
	+---------------------------*/
	$(document).ready(function(){
		App.init();

		var pageref = $("#pageref").val().trim();

		/*----------------------------+
		| Page Initialization section |
		+-----------------------------*/
		if (pageref=='sadmin'){
			// Page Background Image Changer
			// -----------------------------
			$.backstretch([
				site_base_url + 'assets/img/bg/7.jpg',
				site_base_url + 'assets/img/bg/2.jpg',
				site_base_url + 'assets/img/bg/12.jpg',
				site_base_url + 'assets/img/bg/6.jpg',
				site_base_url + 'assets/img/bg/7.jpg',
				site_base_url + 'assets/img/bg/8.png',
				site_base_url + 'assets/img/bg/10.jpg'
				 ], {
				  fade: 1000,
				  duration: 8000
			});	       	
		}else if(pageref=='dashboard'){
			dashboardinfo();
		}else if (pageref=='agendatype'){
			DataTableAllAgendaTypes();
		}else if (pageref=='meetingsetup'){
			$("#meetpass").hide();
			$("#meetref").hide();
			DataTableAllSetupMeetings();
		}else if (pageref=='addagenda'){
			$("#agendablock").hide();
			DataTableAllSetupMeetingsx();
			fetchallagendatypes();
		}else if (pageref=='addagendaitem'){
			$("#agendablock").hide();
			$("#agendaitemblock").hide();
			DataTableAllSetupMeetingsx();
		}else if (pageref=='attendance'){
			$("#agendablock").hide();
			DataTableAllSetupMeetingsx();
		}else if (pageref=='internalsenators'){
			DataTableInternalSenateMembers();
        	$("#btnAddAsSenator").hide();
        	$("#btnRemoveAsSenator").hide();
		}else if (pageref=='addagendaitemx'){
			var meetingid	=	$("#meetingid").val().trim();
			var agendaid	=	$("#agendaid").val().trim();			
			DataTableAllAgendaItems();
			selectmeetingx(meetingid);
			selectagenda(agendaid);
			getnextsubagendaitem();
		}else if (pageref=='addagendax'){
			var meetingid	=	$("#meetingid").val().trim();
			var agendaid	=	$("#agendaid").val().trim();
			selectmeetingextra(meetingid);
			fetchallagendatypes();
			/*			
			DataTableAllAgendaItems();
			selectmeetingx(meetingid);
			selectagenda(agendaid);
			getnextsubagendaitem();
			*/
		}else if (pageref=='externalsenator'){
			DataTableExternalSenateMembers();
		}else if (pageref=='votex'){
			DataTableVoteRecords()
		}        
		/*---------------------+
		| Essential Validation |
		+----------------------*/
		$("#orderno").on("keypress keyup paste", function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
        $("#email").keyup(function(){
        	if (pageref=='attendance'){
        		getsenationinfox();
        	}else if(pageref=='externalsenator'){
        		getexsenationinfo();
        	}else{
        		getsenationinfo();	
        	}        	
        });	
		/*------------------------------+
		| On Button Click Event Manager |
		+-------------------------------*/
		$("#btnadminlogin").click(function(){
			loginuser();
		});
		$("#btnUpdateAgendaType").click(function(){
	    	var description	=	$("#description").val().trim();
	    	var orderno		=	$("#orderno").val().trim();	
	    	if (description==''||orderno==''){
				$("#anymsg").html("Description or order No is empty ");
				$("#openanydialog").trigger("click");
				return;						
	    	}
			$("#btnyes").val(1);
			$("#anyyesnomsg").html("Setup/Update Agenda Type Now?");
			$("#openanyyesnodialog").trigger("click");
		});
		$("#btnResetAgendaType").click(function(){
			resetagendatype();
		});
	    $("#btnSetupMeeting").click(function(){
	    	var title			=	$("#title").val().trim();
	    	var date			=	$("#date").val().trim();
	    	var time			=	$("#time").val().trim();
	    	var password 		= 	$("#password").val().trim();
	    	var referenceno 	= 	$("#referenceno").val().trim();
	    	if (title==''||date==''||time==''||password==''){
				$("#anymsg").html("One or more required inputs are empty");
				$("#openanydialog").trigger("click");
				return;						
	    	}
			$("#btnyes").val(3);
			$("#anyyesnomsg").html("Setup/Update Meeting Now?");
			$("#openanyyesnodialog").trigger("click");		   	
	    });
	    $("#btnResetMeeting").click(function(){
	    	resetmeeting();	
	    });
	    $("#btnUpdateAgenda").click(function(){
	    	var title				=	$("#title").val().trim();
	    	var agendasn			=	$("#agendasn").val().trim();
	    	var agendatime			=	$("#agendatime").val().trim();
	    	var agendadescription 	= 	$("#agendadescription").val().trim();
	    	var agendafolio			=	$("#agendafolio").val().trim();
	    	var agendatype  		=	$("#agendatype").val().trim();
	    	if (title==''||agendasn==''||agendatime==''||agendadescription==''){
				$("#anymsg").html("One or more required inputs are empty");
				$("#openanydialog").trigger("click");
				return;						
	    	}
			$("#btnyes").val(8);
			$("#anyyesnomsg").html("Setup/Update Meeting Agenda Now?");
			$("#openanyyesnodialog").trigger("click");		
	    });
	    $("#btnResetAgenda").click(function(){
	    	resetmeetingagenda();	
	    });
	    $("#btnSwitchToMeeting").click(function(){
	    	$("#meetingblock").hide();
	    	$("#agendaitemblock").hide();
	    	$("#agendablock").show();
	    });
	    $("#btnUpdateAgendaItem").click(function(){
	    	var agendaitemsn		=	$("#agendaitemsn").val().trim();
	    	var itemdescription 	= 	$("#itemdescription").val().trim();
	    	if (agendaitemsn==''||itemdescription==''){
				$("#anymsg").html("One or more required inputs are empty");
				$("#openanydialog").trigger("click");
				return;						
	    	}
			$("#btnyes").val(9);
			$("#anyyesnomsg").html("Setup/Update Meeting Agenda Item Now?");
			$("#openanyyesnodialog").trigger("click");	
	    });
	    $("#btnResetAgendaItem").click(function(){
	    	resetmeetingagendaitem();
	    });
	    $("#btnSwitchMeeting").click(function(){
			$("#agendablock").hide();
			$("#agendaitemblock").hide();
	    	$("#meetingblock").show();
	    });
	    $("#btnUpdateAbsentees").click(function(){
	    	var title			=	$("#title").val().trim();
	    	var email			=	$("#email").val().trim();
	    	var fullname		=	$("#fullname").val().trim();
	    	var designation		=	$("#designation").val().trim();
	    	if (title==''||email==''||fullname==''||designation==''){
				$("#anymsg").html("One or more required inputs are empty");
				$("#openanydialog").trigger("click");
				return;						
	    	}
			$("#btnyes").val(12);
			$("#anyyesnomsg").html("Setup/Update Meeting Agenda Now?");
			$("#openanyyesnodialog").trigger("click");		
	    });
	    $("#btnResetAbsentee").click(function(){
	    	resetabsentee();
	    });
	    $("#btnAddAsSenator").click(function(){
	    	var email	=	$("#email").val().trim();
	    	var lname	=	$("#lname").val().trim();
	    	var fname	=	$("#fname").val().trim();
	    	var oname 	= 	$("#oname").val().trim();
	    	if (email==''||lname==''||fname==''){
				$("#anymsg").html("Invalid Staff Information");
				$("#openanydialog").trigger("click");
				return;						
	    	}
			$("#btnyes").val(14);
			$("#anyyesnomsg").html("Add this staff as a senate member now?");
			$("#openanyyesnodialog").trigger("click");		
	    });
	    $("#btnRemoveAsSenator").click(function(){
	    	var email	=	$("#email").val().trim();
	    	var lname	=	$("#lname").val().trim();
	    	var fname	=	$("#fname").val().trim();
	    	var oname 	= 	$("#oname").val().trim();
	    	if (email==''||lname==''||fname==''){
				$("#anymsg").html("Invalid Staff Information");
				$("#openanydialog").trigger("click");
				return;						
	    	}
			$("#btnyes").val(15);
			$("#anyyesnomsg").html("Remove this staff as a senate member now?");
			$("#openanyyesnodialog").trigger("click");		
	    });
	    $("#btnPrintAttendees").click(function(){
	    	AttendanceList();
	    });
	    $("#btnGoBacktoAgenda").click(function(){
	    	var meetingid	=	$("#meetingid").val().trim();
			var agendaid	=	$("#agendaid").val().trim();
	    	switchtoagendaitem(meetingid,agendaid);
	    });
	    $("#btnResetVoteText").click(function(){
	    	resetvotetext();
	    });
	    $("#btnUpdateVoteText").click(function(){
	    	var votetext = $("#votetext").val().trim();
	    	if (votetext==''){
				$("#anymsg").html('Enter the Vote Text/Message');
				$("#openanydialog").trigger("click");	
	    	}else{
				$("#btnyes").val(16);
				$("#anyyesnomsg").html("Post Vote Text Now?");
				$("#openanyyesnodialog").trigger("click");
	    	}
	    });
	    $("#btnAddMember").click(function(){
	    	var email 		= 	$("#email").val().trim();
	    	var phoneno 	= 	$("#phoneno").val().trim();
	    	var title 		= 	$("#title").val().trim();
	    	var fullname 	= 	$("#fullname").val().trim();
	    	var designation	= 	$("#designation").val().trim();
	    	var status		= 	$("#status").val().trim();
	    	if (email==''||phoneno==''||title==''||fullname==''||designation==''){
				$("#anymsg").html('Enter the Vote Text/Message');
				$("#openanydialog").trigger("click");	
	    	}else{
				$("#btnyes").val(17);
				$("#anyyesnomsg").html("Add/Update External Senate Member Now?");
				$("#openanyyesnodialog").trigger("click");
	    	}	    	
	    });
	    $("#btnUpdatePswd").click(function(){
	    	var username 	= 	$("#username").val().trim();
	    	var password1 	= 	$("#password1").val().trim();
	    	var password2 	= 	$("#password2").val().trim();
	    	var password3 	= 	$("#password3").val().trim();
	    	if (username==''||password1==''||password2==''||password3==''){
				$("#anymsg").html('One or more fields are empty');
				$("#openanydialog").trigger("click");	
	    	}else{
	    		if (password2!=password3){
					$("#anymsg").html('Password Confirmation Error');
					$("#openanydialog").trigger("click");	
					return;
	    		}
				$("#btnyes").val(19);
				$("#anyyesnomsg").html("Update Password Now?");
				$("#openanyyesnodialog").trigger("click");
	    	}	    	
	    });
	    $("#btndbrefresh").click(function(){
	    	dashboardinfo();
	    });
	    $("#btnPrview").click(function(){
	    	previewagenda();
	    });
	    $("#btnResetExMember").click(function(){
	    	$("#email").val('');
	    	resetexsenator();
	    });
	});
	/*----------------+
	| Dashboard Info. |
	+-----------------*/
	function dashboardinfo(){
		var url 	= site_base_url + "esaadminfrdashboard";
		$.get(url,function(feedback){
			var data = feedback.split("|");
			$("#total1").text(data[0]);
			$("#total2").text(data[1]);
			$("#total3").text(data[2]);
			$("#total4").text(data[3]);
		});
	}
	/*--------------------------+
	| Exceptional Query Manager |
	+---------------------------*/
	function meetingopenquery(getid){
		$("#searchid").val(getid);
		$("#btnyes").val(4);
		$("#anyyesnomsg").html("Are you sure you want to open the meeting?");
		$("#openanyyesnodialog").trigger("click");			
	}
	function meetingclosequery(getid){
		$("#searchid").val(getid);
		$("#btnyes").val(5);
		$("#anyyesnomsg").html("Are you sure you want to close the meeting?");
		$("#openanyyesnodialog").trigger("click");			
	}
	function meetingcancelquery(getid){
		$("#searchid").val(getid);
		$("#btnyes").val(6);
		$("#anyyesnomsg").html("Are you sure you want to cancel the meeting?");
		$("#openanyyesnodialog").trigger("click");					
	}
	function meetingpass(getpass){
		var msg = "The selected Senate Meeting Password is: " + getpass;
		$("#anymsg").html(msg);
		$("#openanydialog").trigger("click");
	}
	/*------------------------+
	| Yes/No Response Manager |
	+-------------------------*/
	function actionyesno(respond){
		if (respond==1){
			addupdateagendatype();
		}else if(respond==2){
			deletespecifiedagendatype();
		}else if(respond==3){
			setupmeeting();
		}else if(respond==4){
			openmeeting();
		}else if(respond==5){
			closemeeting();
		}else if(respond==6){
			cancelmeeting();
		}else if(respond==7){
			deletemeeting();
		}else if(respond==8){
			addupdateagenda();
		}else if(respond==9){
			addupdateagendaitem();
		}else if(respond==10){
			deletespecifiedagenda();
		}else if(respond==11){
			deletespecifiedagendaitem();
		}else if(respond==12){
			addabsentee();
		}else if(respond==13){
			deletesenatorattendance();
		}else if(respond==14){
			addstaffassenator();
		}else if(respond==15){
			removestaffassenator();
		}else if(respond==16){
			addvotetext();
		}else if(respond==17){
			addupdateexsenator();
		}else if(respond==18){
			deleteextersenatemember();
		}else if(respond==19){
			adminpwdupdate();
		}else if(respond==20){
			endcurrentvote();
		}
	}
	/*--------------------+
	| Input Reset Section |
	+---------------------*/
	function resetagendatype(){
		$("#description").val('');
		$("#orderno").val('');
		$("#recordid").val('0');
	}
	function resetmeeting(){
		$("#recordid").val('0');
		$("#searchid").val('0');
	    $("#title").val('');
	    $("#date").val('');
	    $("#time").val('');
	    $("#password").val('');
	    $("#referenceno").val('');
	}	
	function resetmeetingagenda(){
		$("#recordid").val('0');
	    $("#agendasn").val('');
	    $("#agendatime").val('');
	    $("#agendadescription").val('');
	    $("#agendafolio").val('');
	    $("#fupload").empty();
		var row = "<input type='file' name='userfile' id='userfile' class='m-wrap span12' accept='.pdf'>";
		$("#fupload").append(row);
		getnextagendaitem();
	}
	function resetmeetingagendaitem(){
		$("#recordid").val('0');
	    $("#agendaitemsn").val('');
	    $("#itemdescription").val('');
	    $("#fupload").empty();
		var row = "<input type='file' name='userfile' id='userfile' class='m-wrap span12' accept='.pdf'>";
		$("#fupload").append(row);
		getnextsubagendaitem();
	}	
	function resetabsentee(){
		$("#email").val('');
		$("#fullname").val('');
	}
	function resetsenatorinfo(){
		$("#staffid").val('');
		$("#fname").val('');
		$("#oname").val('');
		$("#lname").val('');
		$("#staffcategory").val('');
	}
	function resetvotetext(){
		$("#votetext").val('');
		$("#recordref").val('0');
	}
	function resetexsenator(){
		$("#phoneno").val('');
		$("#title").val('');
		$("#fullname").val('');
		$("#designation").val('');
	}
	/*-------------------+
	| Senate Admin Login |
	+--------------------*/
	function loginuser(){
		var url = site_base_url + "esaauthenticator";
		var username 	= 	$("#username").val().trim();
		var password 	= 	$("#password").val().trim();
		if (username==''||password==''){
			$("#anymsg").html("One or more inputs are empty");
			$("#openanydialog").trigger( "click" );		
		}else{
			var formdata = $("form").serialize();
			$.post(url,formdata).done(function(feedback){
				var data = $.parseJSON(feedback);
				if (data.status==0){
					$("#csrf_test_name").val(data.token);
					$("#anymsg").html(data.message);
					$("#openanydialog").trigger( "click" );							
				}else if(data.status==1){
					var url = site_base_url + "senadmindb";
					window.location.href=url;
				}else{
					alert(data);
				}
			});
		}
	}
	/*------------------------+
	| Exceptional Transaction |
	+-------------------------*/
	function getnextagendaitem(){
		var getid 	= $("#meetingid").val().trim();
		var url 	= site_base_url + "esaadminnextagendaid";
		var formdata = "recordid="+ getid + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status==1){
				getrow = $.parseJSON(data.row);
				$("#csrf_test_name").val(data.token);
				$("#agendasn").val(data.passedval);
			}else{
				alert(feedback);
			}
		});
	}	
	function getnextsubagendaitem(){
		var meetingid	=	$("#meetingid").val().trim();
		var agendaid	=	$("#agendaid").val().trim();		
		var url 	= site_base_url + "esaadminnextsagendaid";
		var formdata = "meetingid="+ meetingid + "&agendaid=" + agendaid + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status==1){
				getrow = $.parseJSON(data.row);
				$("#csrf_test_name").val(data.token);
				$("#agendaitemsn").val(data.passedval);
			}else{
				alert(feedback);
			}
		});
	}	
	/*--------------------------+
	| Add/Update Record Section |
	+---------------------------*/
	function addupdateagendatype(){
		var url = site_base_url + "esaadminauatype";		
		var formdata = $("form").serialize();
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status==1){
				$("#csrf_test_name").val(data.token);
				DataTableAllAgendaTypes();
				resetagendatype();
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");
			}else if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");				
			}else{
				alert(data);
			}
		});
	}
	function setupmeeting(){
		var url = site_base_url + "esaadminausetmeet";		
		var formdata = $("form").serialize();
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status>=1){
				$("#csrf_test_name").val(data.token);
				DataTableAllSetupMeetings();
				resetmeeting();
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");
			}else if(data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");								
			}else{
				alert(data);
			}
		});
	}	
	function addupdateagenda(){
		var linkurl 	= site_base_url + "esaadminausenagenda";		
		var formContent = new FormData($("#frmobj")[0]);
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
				var data = $.parseJSON(feedback);
				if (data.status>=1){
					$("#csrf_test_name").val(data.token);
					resetmeetingagenda();
					DataTableAllAgenda(1);
					getnextagendaitem();
					$("#anymsg").html(data.message);
					$("#openanydialog").trigger("click");								
				}else{
					alert(data);
				}
			}
		});
	}
	function addupdateagendaitem(){
		var linkurl 	= 	site_base_url + "esaadminausenagendai";		
		var formContent = 	new FormData($("#frmobj")[0]);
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
				var data = $.parseJSON(feedback);
				if (data.status>=1){
					$("#csrf_test_name").val(data.token);
					DataTableAllAgendaItems();
					resetmeetingagendaitem();
					getnextsubagendaitem();
					$("#anymsg").html(data.message);
					$("#openanydialog").trigger("click");								
				}else{
					alert(data);
				}
			}
		});
	}
	function addabsentee(){
		var url = site_base_url + "esaadminaaddattend";		
		var formdata = $("form").serialize();
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status==1){
				resetabsentee();
				$("#csrf_test_name").val(data.token);
				DataTableSenateAttendace();
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");
			}else if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");				
			}else{
				alert(data);
			}
		});
	}
	function addstaffassenator(){
		var email = $("#email").val().trim();
		var url = site_base_url + "esaadminsetassenator";
		var formdata = "email="+ email + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status==1){
				$("#email").val('');
				$("#csrf_test_name").val(data.token);
				DataTableInternalSenateMembers();
				resetsenatorinfo();		
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");
			}else if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");				
			}else{
				alert(data);
			}
		});	
	}
	function removestaffassenator(){
		var email = $("#email").val().trim();
		var url = site_base_url + "esaadminusetassenator";
		var formdata = "email="+ email + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status==1){
				$("#email").val('');
				$("#csrf_test_name").val(data.token);
				DataTableInternalSenateMembers();
				resetsenatorinfo();		
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");
			}else if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");				
			}else{
				alert(data);
			}
		});	
	}
	function addvotetext(){
		var url = site_base_url + "esaadminpostvtext";		
		var formdata = $("form").serialize();
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status==1){
				DataTableVoteRecords();
				$("#votetext").val('');
				$("#recordref").val('0');
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");
			}else if(data.status==0){
				$("#recordref").val('0');
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");				
			}else{
				alert(data);
			}
		});		
	}
	function addupdateexsenator(){
		var url = site_base_url + "esaadminauesenator";		
		var formdata = $("form").serialize();
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status==1){
				$("#email").val('');
				resetexsenator();
				$("#csrf_test_name").val(data.token);
				DataTableExternalSenateMembers();
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");
			}else if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");				
			}else{
				alert(data);
			}
		});		
	}
	function adminpwdupdate(){
		var url = site_base_url + "esaadminaupwd";
		var formdata = $("form").serialize();
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status==1){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");
			}else{
				alert(feedback);
			}
		});			
	}
	/*--------------------------------+
	| Fetching Previous Single Record |
	+---------------------------------*/
	function editagendatype(getid){
		var url = site_base_url + "esaadminfratype";
		var formdata = "recordid="+ getid + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status==1){
				getrow = $.parseJSON(data.row);
				$("#csrf_test_name").val(data.token);
				$("#description").val(getrow.description);
				$("#orderno").val(getrow.orderno);
				$("#recordid").val(getid);
			}else if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");
			}else{
				alert(feedback);
			}
		});	
	}
	function editmeeting(getid){
		var url = site_base_url + "esaadminfrsetmeet";
		var formdata = "recordid="+ getid + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status==1){
				getrow = $.parseJSON(data.row);
				$("#csrf_test_name").val(data.token);
				$("#title").val(getrow.title);
				$("#date").val(getrow.date);
				$("#time").val(getrow.time);
				$("#password").val(getrow.pass);
				$("#referenceno").val(getrow.referenceno);
				$("#recordid").val(getid);
			}
		});	
	}
	function editagenda(getid){
		var url = site_base_url + "esaadminfrsenagenda";
		var formdata = "recordid="+ getid + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status==1){
				getrow = $.parseJSON(data.row);
				$("#csrf_test_name").val(data.token);
				$("#agendasn").val(getrow.orderno);
				$("#agendatime").val(getrow.time);
				$("#agendadescription").val(getrow.description);
				$("#agendafolio").val(getrow.folio);
				$("#agendatype").val(getrow.agendatype);
				$("#recordid").val(getid);
			}
		});	
	}
	function editagendaitem(getid){
		var url 		= 	site_base_url + "esaadminfrsenagendai";
		var formdata 	= 	"recordid="+ getid + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status==1){
				var row = $.parseJSON(data.row);
				$("#csrf_test_name").val(data.token);
				$("#agendaitemsn").val(row.orderno);
				$("#itemdescription").val(row.description);
				$("#recordid").val(getid);
			}
		});
	}
	function editsenator(getid){
		var url = site_base_url + "esaadminfrsenattendance";
		var formdata = "recordid="+ getid + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status==1){
				getrow = $.parseJSON(data.row);
				$("#csrf_test_name").val(data.token);
				$("#email").val(getrow.senatorid);
				$("#fullname").val(getrow.senatorname);
				$("#remarks").val(getrow.status);
			}else if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");
			}else{
				alert(feedback);
			}
		});	
	}
	function selectvote(getid){
		var url = site_base_url + "esaadminfrvoteinfo";
		var formdata = "recordid="+ getid + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status==1){
				getrow = $.parseJSON(data.row);
				$("#recordref").val(getid);
				$("#csrf_test_name").val(data.token);
				$("#votetext").val(getrow.votetext);
			}
		});			
	}
	/*-----------------------------+
	| Record selection from table  |
	+------------------------------*/		
	function selectmeeting(getid){
		var pageref	= $("#pageref").val().trim();
		var url = site_base_url + "esaadminfrsetmeet";
		var formdata = "recordid="+ getid + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status==1){
				getrow = $.parseJSON(data.row);
				var status = getrow.status.trim();
				$("#csrf_test_name").val(data.token);				
				$("#title").val(getrow.title);
				$("#date").val(getrow.date);
				$("#startuptime").val(getrow.time);
				$("#status").val(getrow.status);		
				$("#meetingid").val(getid);
				$("#meetingblock").hide();
				$("#agendablock").show();
				if (pageref=='addagenda'){
					if (status=='CLOSED'){
						$("#btnUpdateAgenda").hide();
					}					
					DataTableAllAgenda(1);
					getnextagendaitem();
				}else if(pageref=='addagendaitem'){
					$("#cmeetingid").val(getid);
					DataTableAllAgenda(2);					
				}else if(pageref=='attendance'){
					DataTableSenateAttendace();	
					if (status=='CLOSED'||status=='NEW'){
						//$("#absenttbl").hide();
						$("#btnUpdateAbsentees").hide();
					}else{
						$("#absenttbl").show();
						$("#btnUpdateAbsentees").show();
					}				
				}
			}
		});	
	}
	function selectmeetingx(getid){
		var pageref	= $("#pageref").val().trim();
		var url = site_base_url + "esaadminfrsetmeet";
		var formdata = "recordid="+ getid + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status==1){
				getrow = $.parseJSON(data.row);
				var status = getrow.status.trim();
				$("#csrf_test_name").val(data.token);				
				$("#atitle").val(getrow.title);
			}
		});	
	}	
	function selectmeetingextra(getid){
		var pageref	= $("#pageref").val().trim();
		var url = site_base_url + "esaadminfrsetmeet";
		var formdata = "recordid="+ getid + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status==1){
				getrow = $.parseJSON(data.row);
				var status = getrow.status.trim();
				$("#csrf_test_name").val(data.token);				
				$("#title").val(getrow.title);
				$("#date").val(getrow.date);
				$("#startuptime").val(getrow.time);
				$("#status").val(getrow.status);
				if (status=='CLOSED'){
					$("#btnUpdateAgenda").hide();
				}
				DataTableAllAgenda(1);
				getnextagendaitem();
			}
		});	
	}
	function selectagenda(getid){
		var url = site_base_url + "esaadminfrsenagenda";
		var formdata = "recordid="+ getid + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status==1){
				getrow = $.parseJSON(data.row);
				$("#csrf_test_name").val(data.token);
				$("#agenda").val(getrow.description);
			}
		});	
	}
	function selectsenatemember(getemail){
		$("#email").val(getemail);
		 getsenationinfo();
	}	
	function getsenationinfo(){
		resetsenatorinfo();		
		var email = $("#email").val().trim();
		if (email==''){
			return;
		}
		var url = site_base_url + "esaadminfrsenator1";
		var formdata = "email="+ email + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status==1){
				getrow = $.parseJSON(data.row);
				$("#csrf_test_name").val(data.token);
				var staffid 	  = getrow.staffid;
				var senatorstatus = getrow.senatorstatus
				$("#staffid").val(getrow.staffid);
				$("#fname").val(getrow.fname);
				$("#oname").val(getrow.oname);
				$("#lname").val(getrow.lname);
                var jsc_status  =   staffid.search("JSC/");
                var ats_status  =   staffid.search("ATS/");
                var acs_status  =   staffid.search("ACS/");
                var staffstatus =   "N/A";
                if (jsc_status>=0)
                	staffstatus="JUNIOR STAFF";
                if (ats_status>=0)
                	staffstatus="ADMIN/TECHNICAL STAFF";
                if (acs_status>=0)
                	staffstatus="ACADEMIC STAFF";

                $("#staffcategory").val(staffstatus);
                if (senatorstatus=='T'){
                	$("#btnAddAsSenator").hide();
                	$("#btnRemoveAsSenator").show();
                }else{
                	$("#btnRemoveAsSenator").hide();
                	$("#btnAddAsSenator").show();
                }
			}
		});	
	}
	function getsenationinfox(){
		$("#fullname").val('');
		var email = $("#email").val().trim();
		if (email==''){
			return;
		}
		var url = site_base_url + "esaadminfrsenator1";
		var formdata = "email="+ email + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status==1){
				getrow = $.parseJSON(data.row);
				$("#csrf_test_name").val(data.token);
				var title = getrow.title.trim();
				var fname = getrow.fname.trim();
				var oname = getrow.oname.trim();
				var lname = getrow.lname.trim();
				fullname  = title + " " + lname +", "+ fname + " " + lname;
				$("#fullname").val(fullname);
				$("#designation").val(data.designation);
			}
		});	
	}	
	function getexsenationinfo(){
		resetexsenator();
		var email = $("#email").val().trim();
		if (email==''){
			return;
		}
		var url = site_base_url + "esaadminfrsenator2";
		var formdata = "email="+ email + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status==1){
				getrow = $.parseJSON(data.row);
				$("#csrf_test_name").val(data.token);
				$("#phoneno").val(getrow.phoneno);
				$("#title").val(getrow.title);
				$("#fullname").val(getrow.fullname);
				$("#designation").val(getrow.designation);
				$("#status").val(getrow.status);
				$("#cat").val(getrow.category);
			}
		});	
	}
	function selectexmember(getmail){
		$("#email").val(getmail);
		getexsenationinfo();
	}		
	/*-------------------------------+
	| Get rows of records from table |
	+--------------------------------*/	
	function fetchallagendatypes(){
		$("#agendatype").empty();	
		var url = site_base_url + "esaadmingratype";
		$.get(url,function(feedback){
			if (feedback!=0){
				var data = $.parseJSON(feedback);
				var rows = data.length;
				if (rows>0){
					for (var i = 0; i < rows; i++){
						items="<option value='"+data[i].description+"'>"+data[i].description+"</option>";                                  
                        $("#agendatype").append(items);
					} 
					items="<option value=''></option>";                                  
			        $("#agendatype").append(items);									
				}else{
					items="<option value=''></option>";                                  
			        $("#agendatype").append(items);					
				}				
			}
		});			
	}
	/*-----------------------+
	| Deleting Single Record |
	+------------------------*/
	function deleteagendatype(getid){
		$("#recordref").val(getid);
		$("#btnyes").val(2);
		$("#anyyesnomsg").html("Delete Selected Agenda Type Now?");
		$("#openanyyesnodialog").trigger("click");
	}
	function deletespecifiedagendatype(){
		var getid = $("#recordref").val();
		var url   = site_base_url + "esaadmindratype";
		var formdata = "recordid="+ getid + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status==1){
				$("#csrf_test_name").val(data.token);
				DataTableAllAgendaTypes();
				resetagendatype();
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");
			}else if (data.status==0){
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");				
			}else{
				alert(data);
			}
		});			
	}
	function deletemeetingquery(getid){
		$("#searchid").val(getid);
		$("#btnyes").val(7);
		$("#anyyesnomsg").html("Are you sure you want to delete the meeting?");
		$("#openanyyesnodialog").trigger("click");					
	} 
	function deletemeeting(){
		var getid 			= 	$("#searchid").val();
		var url 			= 	site_base_url + "esaadmindrsetmeet";
		var formdata 		= 	"recordid="+ getid + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status>=0){
				$("#csrf_test_name").val(data.token);
				DataTableAllSetupMeetings();
				resetmeeting();
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");								
			}
		});	
	}
	function deleteagenda(getid){
		$("#agendaid").val(getid);
		$("#btnyes").val(10);
		$("#anyyesnomsg").html("Delete Selected Agenda Now?");
		$("#openanyyesnodialog").trigger("click");		
	}
	function deletespecifiedagenda(){
		var getid = $("#agendaid").val();
		var url   = site_base_url + "esaadmindrsagenda";
		var formdata = "agendaid="+ getid + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status>=1){
				$("#agendaid").val(0);
				$("#csrf_test_name").val(data.token);
				resetmeetingagenda();
				DataTableAllAgenda(1);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");								
			}else{
				alert(data);
			}
		});			
	}
	function deleteagendaitem(getid){
		$("#refcode").val(getid);
		$("#btnyes").val(11);
		$("#anyyesnomsg").html("Delete Selected Agenda-Item Now?");
		$("#openanyyesnodialog").trigger("click");		
	}
	function deletespecifiedagendaitem(){
		var getid = $("#refcode").val();
		var url   = site_base_url + "esaadmindrsagendai";
		var formdata = "agendaitemid="+ getid + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status>=1){
				$("#refcode").val(0);
				$("#csrf_test_name").val(data.token);
				DataTableAllAgendaItems();
				resetmeetingagendaitem();
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");								
			}else{
				alert(data);
			}
		});			
	}
	function deletesenator(getid){
		$("#recordid").val(getid);
		$("#btnyes").val(13);
		$("#anyyesnomsg").html("Delete Selected Senator Record Now?");
		$("#openanyyesnodialog").trigger("click");			
	}
	function deletesenatorattendance(){
		var getid = $("#recordid").val();
		var url   = site_base_url + "esaadmindrsenattd";
		var formdata = "id="+ getid + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status>=1){
				$("#recordid").val(0);
				$("#csrf_test_name").val(data.token);
				DataTableSenateAttendace();
				resetabsentee();
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");								
			}else{
				alert(data);
			}
		});			
	}
	function deleteexmember(getid){
		$("#email").val(getid);
		getexsenationinfo();
		$("#btnyes").val(18);
		$("#anyyesnomsg").html("Delete Senate Member Now?");
		$("#openanyyesnodialog").trigger("click");		
	}	
	function deleteextersenatemember(){
		var email = $("#email").val();
		var url   = site_base_url + "esaadmindrexsen";
		var formdata = "email="+ email + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status>=1){
				resetexsenator();
				$("#searchid").val(0);
				$("#csrf_test_name").val(data.token);
				DataTableExternalSenateMembers();
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");								
			}else{
				alert(data);
			}
		});			
	}		
	/*-----------------------------------+
	| Exceptional Query Response Manager |
	+------------------------------------*/	
	function openmeeting(){
		var getid 			= 	$("#searchid").val();
		var url 			= 	site_base_url + "esaadminotopenmeet";
		var formdata 		= 	"recordid="+ getid + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status>=0){
				$("#csrf_test_name").val(data.token);
				DataTableAllSetupMeetings();
				resetmeeting();
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");								
			}
		});
	}
	function closemeeting(){
		var getid 			= 	$("#searchid").val();
		var url 			= 	site_base_url + "esaadminctclosemeet";
		var formdata 		= 	"recordid="+ getid + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status>=0){
				$("#csrf_test_name").val(data.token);
				DataTableAllSetupMeetings();
				resetmeeting();
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");								
			}
		});
	}
	function cancelmeeting(){
		var getid 			= 	$("#searchid").val();
		var url 			= 	site_base_url + "esaadminctcancelmeet";
		var formdata 		= 	"recordid="+ getid + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status>=0){
				$("#csrf_test_name").val(data.token);
				DataTableAllSetupMeetings();
				resetmeeting();
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");								
			}
		});		
	} 
	function agendaitem(getid){
		$("#agendaid").val(getid);
		$("#recordid").val("0");
		var title 		=	$("#title").val().trim();
		var url 		= 	site_base_url + "esaadminfrsenagenda";
		var formdata 	= 	"recordid="+ getid + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status==1){
				DataTableAllAgendaItems();
				getrow = $.parseJSON(data.row);
				$("#atitle").val(title);
				$("#agenda").val(getrow.description);
			    $("#agendablock").hide();
			    $("#meetingblock").hide();		
				$("#agendaitemblock").show();
				getnextsubagendaitem();
				document.getElementById("agendaitemsn").focus();
			}
		});	
	}	
	function agendasubitem(getid){
		var url = site_base_url + "esaadminaddsubitem?pagelnk="+getid;
		window.location.href=url;
	}
	function switchtoagendaitem(meetingid,agendaid){
		var ref = meetingid + "|" + agendaid;
		var url = site_base_url + "esaadminagendaswitch?pagelnk="+ref;
		window.location.href=url;		
	}
	function endvote(getid){
		selrecid = getid;
		$("#btnyes").val(20);
		$("#anyyesnomsg").html("Are you sure you want to end the selected vote Now?");
		$("#openanyyesnodialog").trigger("click");
	}
	function endcurrentvote(){
		var url 		= 	site_base_url + "esaadminendvote";
		var formdata 	= 	"recordid="+ selrecid + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status==1){
				DataTableVoteRecords();
				$("#votetext").val('');
				$("#recordref").val('0');
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");
			}else{
				alert(data);
			}
		});	
	}
	/*--------------------------+
	| Fetching All Agenda Types |
	+---------------------------*/
	function DataTableAllAgendaTypes(){
		var url = site_base_url + "esaadmindtatype";			
		$('#sample_x').dataTable().fnDestroy();
		var dtable = $('#sample_x').dataTable({
			"aaSorting": [[0, 'asc']],
			"aLengthMenu": [
				[10, 15, 30,  -1], 
				[10, 15, 30, "All"] 
			],
			// set the initial value
			"iDisplayLength": 10,    
			sAjaxSource: url,
			fnRowCallback: function( nRow, aData, iDisplayIndex, iDisplayIndexFull ){
				// Row click
				$(nRow).on('click', function(){
					fetchrecord(aData[0]);
				});
			} 
		});     
		window.scrollTo(0,0);
	}
	function DataTableAllSetupMeetings(){
		var url = site_base_url + "esaadmindtsetmeet";			
		$('#sample_2').dataTable().fnDestroy();
		var dtable = $('#sample_2').dataTable({
			//"aaSorting": [[1, 'desc']],
			"aLengthMenu": [
				[10, 15, 30,  -1], 
				[10, 15, 30, "All"] 
			],
			// set the initial value
			"iDisplayLength": 10,    
			sAjaxSource: url,
			fnRowCallback: function( nRow, aData, iDisplayIndex, iDisplayIndexFull ){
				// Row click
				$(nRow).on('click', function(){
					fetchrecord(aData[0]);
				});
			} 
		});     
		window.scrollTo(0,0);
	}
	function DataTableAllSetupMeetingsx(){
		var url = site_base_url + "esaadmindtsetmeetx";			
		$('#sample_2').dataTable().fnDestroy();
		var dtable = $('#sample_2').dataTable({
			//"aaSorting": [[1, 'desc']],
			"aLengthMenu": [
				[10, 15, 30,  -1], 
				[10, 15, 30, "All"] 
			],
			// set the initial value
			"iDisplayLength": 10,    
			sAjaxSource: url,
			fnRowCallback: function( nRow, aData, iDisplayIndex, iDisplayIndexFull ){
				// Row click
				$(nRow).on('click', function(){
					fetchrecord(aData[0]);
				});
			} 
		});     
		window.scrollTo(0,0);
	}	
	function DataTableAllAgenda(getref){
		var meetingid		=	$("#meetingid").val().trim();
		var url = site_base_url + "esaadmindtallagenda?meetingid="+meetingid+"&ref="+getref;			
		$('#sample_x').dataTable().fnDestroy();
		var dtable = $('#sample_x').dataTable({
			//"aaSorting": [[1, 'desc']],
			"aLengthMenu": [
				[10, 15, 30,  -1], 
				[10, 15, 30, "All"] 
			],
			// set the initial value
			"iDisplayLength": 10,    
			sAjaxSource: url,
			fnRowCallback: function( nRow, aData, iDisplayIndex, iDisplayIndexFull ){
				// Row click
				$(nRow).on('click', function(){
					fetchrecord(aData[0]);
				});
			} 
		});     
		window.scrollTo(0,0);		
	}
	function DataTableAllAgendaItems(){
		var meetingid		=	$("#meetingid").val().trim();
		var agendaid		=	$("#agendaid").val().trim();
		var url = site_base_url + "esaadmindtallagendaitem?meetingid="+meetingid+"&agendaid="+agendaid;			
		$('#sample_1').dataTable().fnDestroy();
		var dtable = $('#sample_1').dataTable({
			//"aaSorting": [[1, 'desc']],
			"aLengthMenu": [
				[10, 15, 30,  -1], 
				[10, 15, 30, "All"] 
			],
			// set the initial value
			"iDisplayLength": 10,    
			sAjaxSource: url,
			fnRowCallback: function( nRow, aData, iDisplayIndex, iDisplayIndexFull ){
				// Row click
				$(nRow).on('click', function(){
					fetchrecord(aData[0]);
				});
			} 
		});     
		window.scrollTo(0,0);
	}
	function DataTableSenateAttendace(){
		var meetingid 	= $("#meetingid").val().trim();
		var status 		= $("#status").val().trim();
		if (status=='NEW'){
			return;
		}
		if (status=='OPEN'){
			var url = site_base_url + "esaadmindtattend1";
		}else{
			var url = site_base_url + "esaadmindtattend2?meetingid="+meetingid;
		}
		$('#sample_x').dataTable().fnDestroy();
		var dtable = $('#sample_x').dataTable({
			//"aaSorting": [[1, 'desc']],
			"aLengthMenu": [
				[10, 15, 30,  -1], 
				[10, 15, 30, "All"] 
			],
			// set the initial value
			"iDisplayLength": 10,    
			sAjaxSource: url,
			fnRowCallback: function( nRow, aData, iDisplayIndex, iDisplayIndexFull ){
				// Row click
				$(nRow).on('click', function(){
					fetchrecord(aData[0]);
				});
			} 
		});     
		window.scrollTo(0,0);
	}
	function DataTableInternalSenateMembers(){
		var url = site_base_url + "esaadmindtsenmemb1";
		$('#sample_x').dataTable().fnDestroy();
		var dtable = $('#sample_x').dataTable({
			//"aaSorting": [[1, 'desc']],
			"aLengthMenu": [
				[10, 15, 30,  -1], 
				[10, 15, 30, "All"] 
			],
			// set the initial value
			"iDisplayLength": 10,    
			sAjaxSource: url,
			fnRowCallback: function( nRow, aData, iDisplayIndex, iDisplayIndexFull ){
				// Row click
				$(nRow).on('click', function(){
					fetchrecord(aData[0]);
				});
			} 
		});     
		window.scrollTo(0,0);
	}
	function DataTableExternalSenateMembers(){
		var url = site_base_url + "esaadmindtsenexmemb";
		$('#sample_2').dataTable().fnDestroy();
		var dtable = $('#sample_2').dataTable({
			//"aaSorting": [[1, 'desc']],
			"aLengthMenu": [
				[10, 15, 30,  -1], 
				[10, 15, 30, "All"] 
			],
			// set the initial value
			"iDisplayLength": 10,    
			sAjaxSource: url,
			fnRowCallback: function( nRow, aData, iDisplayIndex, iDisplayIndexFull ){
				// Row click
				$(nRow).on('click', function(){
					fetchrecord(aData[0]);
				});
			} 
		});     
		window.scrollTo(0,0);
	}	
	function DataTableVoteRecords(){
		var url = site_base_url + "esaadmindtvoteinfo";
		$('#sample_2').dataTable().fnDestroy();
		var dtable = $('#sample_2').dataTable({
			//"aaSorting": [[1, 'desc']],
			"aLengthMenu": [
				[10, 15, 30,  -1], 
				[10, 15, 30, "All"] 
			],
			// set the initial value
			"iDisplayLength": 10,    
			sAjaxSource: url,
			fnRowCallback: function( nRow, aData, iDisplayIndex, iDisplayIndexFull ){
				// Row click
				$(nRow).on('click', function(){
					fetchrecord(aData[0]);
				});
			} 
		});     
		window.scrollTo(0,0);
	}	

	/*-------------------+
	| Generating Reports |
	+--------------------*/
	function AttendanceList(){
		var meetingid 	=   $("#meetingid").val().trim();
		var title		=	$("#title").val().trim();
		var url 		= 	site_base_url + "esaadminrptattendees?meetingid="+meetingid+"&title="+title;
		window.open(url,target="_blank");
	}
	function previewagenda(){
		var meetingid	=	$("#meetingid").val().trim();
		var title		=	$("#title").val().trim();
		var url 		= site_base_url + "senadminagendaprw?meetingid="+meetingid+"&title="+title;
    	window.open(url,'_blank');
	}
