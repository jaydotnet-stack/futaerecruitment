	var site_base_url =  app_url;
	var token ="&csrf_test_name=" + $("#csrf_test_name").val();
	
	//MAIN QUERY ADMINISTRATION
	//-------------------------
	$(document).ready(function(){
		App.init();
		alert('Good')
        $("#agendasn").on("keypress keyup paste", function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });			     
        $("#agendaitemsn").on("keypress keyup paste", function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });	
        
		var pageref	= $("#pageref").val().trim();

		if (pageref=='meetlogin'){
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
		}else if (pageref=='meetingsetup'){
			$("#pswdtag").hide();
			DataTableAllMeetings();
		}else if (pageref=='addagenda'){
			$("#agendablock").hide();
			fetchallagendatypes();
			DataTableAllMeetingsX();			
		}else if (pageref=='addagendaitem'){
			$("#agendablock").hide();
			$("#agendaitemblock").hide();
			DataTableAllMeetingsX();			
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
		}
		// On Button Click Event Trap
		// --------------------------
		$("#cmdlogin").click(function(){
			loginuser();
		});
	    $("#btnSetup").click(function(){
	    	var mtitle			=	$("#mtitle").val().trim();
	    	var mdate			=	$("#mdate").val().trim();
	    	var mtime			=	$("#mtime").val().trim();
	    	var mpassword 		= 	$("#mpassword").val().trim();
	    	var mreferenceno 	= 	$("#mreferenceno").val().trim();
	    	if (mtitle==''||mdate==''||mtime==''||mpassword==''){
				$("#anymsg").html("One or more required inputs are empty");
				$("#openanydialog").trigger("click");
				return;						
	    	}
			$("#btnyes").val(1);
			$("#anyyesnomsg").html("Setup/Update Meeting Now?");
			$("#openanyyesnodialog").trigger("click");		   	
	    });
	    $("#btnResetMeeting").click(function(){
	    	resetmeeting();	
	    });
	    $("#btnSwitchMeeting").click(function(){
	    	$("#agendablock").hide();
	    	$("#meetingblock").show();
	    });
	    $("#btnUpdateAgenda").click(function(){
	    	var title			=	$("#title").val().trim();
	    	var date			=	$("#agendatime").val().trim();
	    	var agendasn		=	$("#agendasn").val().trim();
	    	var description 	= 	$("#agendadescription").val().trim();
	    	if (title==''||date==''||agendasn==''||description==''){
				$("#anymsg").html("One or more required inputs are empty");
				$("#openanydialog").trigger("click");
				return;						
	    	}
			$("#btnyes").val(5);
			$("#anyyesnomsg").html("Setup/Update Meeting Agenda Now?");
			$("#openanyyesnodialog").trigger("click");	
	    });
	    $("#btnResetAgenda").click(function(){
	    	resetmeetingagenda();
	    });
	    $("#btnUpdateAgendaItem").click(function(){
	    	var agendaitemsn		=	$("#agendaitemsn").val().trim();
	    	var itemdescription 	= 	$("#itemdescription").val().trim();
	    	if (agendaitemsn==''||itemdescription==''){
				$("#anymsg").html("One or more required inputs are empty");
				$("#openanydialog").trigger("click");
				return;						
	    	}
			$("#btnyes").val(6);
			$("#anyyesnomsg").html("Setup/Update Meeting Agenda Item Now?");
			$("#openanyyesnodialog").trigger("click");	
	    });
	    $("#btnResetAgendaItem").click(function(){
	    	resetmeetingagendaitem();
	    });
	    $("#btnSwitchToMeeting").click(function(){
	    	$("#meetingblock").hide();
	    	$("#agendaitemblock").hide();
	    	$("#agendablock").show();
	    });
	    $("#btnGoBacktoAgenda").click(function(){
	    	var meetingid	=	$("#meetingid").val().trim();
			var agendaid	=	$("#agendaid").val().trim();
	    	switchtoagendaitem(meetingid,agendaid);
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
				$("#btnyes").val(10);
				$("#anyyesnomsg").html("Update Password Now?");
				$("#openanyyesnodialog").trigger("click");
	    	}	    	
	    });

	});
	/*--------------------------+
	| Exceptional Query Manager |
	+---------------------------*/
	function meetingopenquery(getid){
		$("#searchid").val(getid);
		$("#btnyes").val(2);
		$("#anyyesnomsg").html("Are you sure you want to open the meeting?");
		$("#openanyyesnodialog").trigger("click");			
	}
	function meetingclosequery(getid){
		$("#searchid").val(getid);
		$("#btnyes").val(3);
		$("#anyyesnomsg").html("Are you sure you want to close the meeting?");
		$("#openanyyesnodialog").trigger("click");			
	}
	function meetingcancelquery(getid){
		$("#searchid").val(getid);
		$("#btnyes").val(4);
		$("#anyyesnomsg").html("Are you sure you want to cancel the meeting?");
		$("#openanyyesnodialog").trigger("click");					
	}
	/*------------------------+
	| Yes/No Response Manager |
	+-------------------------*/
	function actionyesno(respond){
		if (respond==1){
			setupmeeting();
		}else if(respond==2){
			openmeeting();
		}else if(respond==3){
			closemeeting();
		}else if(respond==4){
			cancelmeeting();
		}else if(respond==5){
			addupdateagenda();
		}else if(respond==6){
			addupdateagendaitem();
		}else if(respond==7){
			deletemeeting();
		}else if(respond==8){
			deletespecifiedagenda();
		}else if(respond==9){
			deletespecifiedagendaitem();
		}else if(respond==10){
			divadminpasswordupdate();
		}
	}
	/*-------------------+
	| User Login Section |
	+--------------------*/
	function loginuser(){
		var url = site_base_url + "uemauthenticator";
		var lgnusername = $("#lgnusername").val().trim();
		var lgnpassword = $("#lgnpassword").val().trim();
		if (lgnusername==''){
			$("#anymsg").html("User Name is Empty. Enter the Correct User Name");
			$("#openanydialog").trigger( "click" );		
		}else{
			if (lgnpassword==''){
				$("#anymsg").html("Password is Empty. Enter the Correct Password");
				$("#openanydialog").trigger( "click" );		
			}else{
				let formdata = $("form").serialize();
				$.post(url,formdata).done(function(feedback){
					var data = $.parseJSON(feedback);
					if (data.status==0){
						$("#csrf_test_name").val(data.token);
						$("#anymsg").html(data.message);
						$("#openanydialog").trigger( "click" );							
					}else if(data.status==1){
						var url = site_base_url + "admindb";
						window.location.href=url;
					}else{
						alert(data);
					}
				});
			}
		}
	}
	/*--------------------------+
	| Add/Update Record Section |
	+---------------------------*/
	function setupmeeting(){
		var url = site_base_url + "uemsetupmeeting";		
		var formdata = $("form").serialize();
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status>=1){
				$("#csrf_test_name").val(data.token);
				DataTableAllMeetings();
				resetmeeting();
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");								
			}else{
				alert(data);
			}
		});
	}	
	function addupdateagenda(){
		var linkurl 	= site_base_url + "uemaddupdateagenda";		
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
					DataTableAllAgenda(1);
					resetmeetingagenda();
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
		var linkurl 	= 	site_base_url + "uemaddupdateai";		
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
	function divadminpasswordupdate(){
		var url = site_base_url + "uemupdatepswd";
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
	// Add Agenda Item
	// ---------------
	function agendaitem(getid){
		$("#agendaid").val(getid);
		$("#recordid").val("0");
		var url = site_base_url + "fetchagenda1";
		var formdata = "agendaid="+ getid + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status==1){
				DataTableAllAgendaItems();
				getrow = $.parseJSON(data.row);
				$("#agenda").val(getrow.description);
			    $("#agendablock").hide();
			    $("#meetingblock").hide();		
				$("#agendaitemblock").show();
				document.getElementById("agendaitemsn").focus();
			}
		});	
	}
	/*-------------------------------------------+
	| Fetching Previous Single Record for Editing|
	+--------------------------------------------*/
	function editmeeting(getid){
		var url = site_base_url + "fetchmeeting";
		var formdata = "recordid="+ getid + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status==1){
				getrow = $.parseJSON(data.row);
				$("#csrf_test_name").val(data.token);
				$("#mtitle").val(getrow.mtitle);
				$("#mdate").val(getrow.mdate);
				$("#mtime").val(getrow.mtime);
				$("#mpassword").val(getrow.mpass);
				$("#mreferenceno").val(getrow.mreferenceno);
				$("#recordid").val(getid);
			}
		});	
	}
	function editagenda(getid){
		var url = site_base_url + "fetchagenda1";
		var formdata = "agendaid="+ getid + token;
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
		var url = site_base_url + "fetchagendaitem";
		var formdata = "recordid="+ getid + token;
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
	/*--------------------------------+
	| Fetching Previous Single Record |
	+---------------------------------*/
	function selectmeeting(getid){
		var pageref	= $("#pageref").val().trim();
		var url = site_base_url + "fetchmeeting";
		var formdata = "recordid="+ getid + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status==1){
				getrow = $.parseJSON(data.row);
				$("#csrf_test_name").val(data.token);				
				$("#title").val(getrow.mtitle);
				$("#atitle").val(getrow.mtitle);
				$("#date").val(getrow.mdate);
				$("#time").val(getrow.mtime);
				$("#status").val(getrow.mstatus);		
				$("#meetingid").val(getid);
				$("#meetingblock").hide();
				$("#agendablock").show();
				if (pageref=='addagenda'){
					DataTableAllAgenda(1);
					getnextagendaitem();
				}else if(pageref=='addagendaitem'){
					$("#cmeetingid").val(getid);
					DataTableAllAgenda(2);					
				}
			}
		});	
	}
	function selectmeetingx(getid){
		var pageref	= $("#pageref").val().trim();
		var url = site_base_url + "fetchmeeting";
		var formdata = "recordid="+ getid + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status==1){
				getrow = $.parseJSON(data.row);
				$("#csrf_test_name").val(data.token);	
				$("#atitle").val(getrow.mtitle);
			}
		});	
	}	
	function selectagenda(getid){
		var url = site_base_url + "fetchagenda1";
		var formdata = "agendaid="+ getid + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status==1){
				getrow = $.parseJSON(data.row);
				$("#csrf_test_name").val(data.token);
				$("#agenda").val(getrow.description);
			}
		});	
	}
	function selectmeetingextra(getid){
		var pageref	= $("#pageref").val().trim();
		var url = site_base_url + "fetchmeeting";
		var formdata = "recordid="+ getid + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status==1){
				getrow = $.parseJSON(data.row);
				var status = getrow.mstatus.trim();
				$("#csrf_test_name").val(data.token);				
				$("#title").val(getrow.mtitle);
				$("#date").val(getrow.mdate);
				$("#startuptime").val(getrow.mtime);
				$("#status").val(getrow.mstatus);
				if (status=='CLOSED'){
					$("#btnUpdateAgenda").hide();
				}
				DataTableAllAgenda(1);
				getnextagendaitem();
			}
		});	
	}	
	/*-----------------------+
	| Deleting Single Record |
	+------------------------*/
	function deletemeetingquery(getid){
		$("#searchid").val(getid);
		$("#btnyes").val(7);
		$("#anyyesnomsg").html("Are you sure you want to delete the meeting?");
		$("#openanyyesnodialog").trigger("click");					
	} 
	function deletemeeting(){
		var getid 			= 	$("#searchid").val();
		var url 			= 	site_base_url + "uemdrmeeting";
		var formdata 		= 	"recordid="+ getid + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status>=0){
				$("#csrf_test_name").val(data.token);
				DataTableAllMeetings();
				resetmeeting();
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");								
			}
		});	
	}
	function deleteagenda(getid){
		$("#agendaid").val(getid);
		$("#btnyes").val(8);
		$("#anyyesnomsg").html("Delete Selected Agenda Now?");
		$("#openanyyesnodialog").trigger("click");		
	}
	function deletespecifiedagenda(){
		var getid = $("#agendaid").val();
		var url   = site_base_url + "uemdragenda";
		var formdata = "agendaid="+ getid + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status>=1){
				$("#csrf_test_name").val(data.token);
				DataTableAllAgenda(1);
				resetmeetingagenda();
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");								
			}else{
				alert(data);
			}
		});			
	}
	function deleteagendaitem(getid){
		$("#refcode").val(getid);
		$("#btnyes").val(9);
		$("#anyyesnomsg").html("Delete Selected Agenda-Item Now?");
		$("#openanyyesnodialog").trigger("click");		
	}
	function deletespecifiedagendaitem(){
		var getid = $("#refcode").val();
		var url   = site_base_url + "uemdragendai";
		var formdata = "agendaitemid="+ getid + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status>=1){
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
	/*----------------------------+
	| Resetting of User Interface |
	+-----------------------------*/	
	function resetmeeting(){
		$("#recordid").val('0');
		$("#searchid").val('0');
	    $("#mtitle").val('');
	    $("#mdate").val('');
	    $("#mtime").val('');
	    $("#mpassword").val('');
	    $("#mreferenceno").val('');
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
	/*----------------------------+
	| Exceptional Transactions    |
	+-----------------------------*/	
	function openmeeting(){
		var getid 			= 	$("#searchid").val();
		var divisioncode	=	$("#divisioncode").val().trim();
		var url 			= 	site_base_url + "uemopenmeeting";
		var formdata 		= 	"recordid="+ getid + "&divisioncode=" + divisioncode + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status==1){
				$("#csrf_test_name").val(data.token);
				DataTableAllMeetings();
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");								
			}
		});
	}
	function closemeeting(){
		var getid 			= 	$("#searchid").val();
		var divisioncode	=	$("#divisioncode").val().trim();
		var url 			= 	site_base_url + "uemclosemeeting";
		var formdata 		= 	"recordid="+ getid + "&divisioncode=" + divisioncode + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status==1){
				$("#csrf_test_name").val(data.token);
				DataTableAllMeetings();
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");								
			}
		});
	}
	function cancelmeeting(){
		var getid 			= 	$("#searchid").val();
		var divisioncode	=	$("#divisioncode").val().trim();
		var url 			= 	site_base_url + "uemcancelmeeting";
		var formdata 		= 	"recordid="+ getid + "&divisioncode=" + divisioncode + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status==1){
				$("#csrf_test_name").val(data.token);
				DataTableAllMeetings();
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");								
			}
		});		
	} 
	/*----------------------------------+
	| Fetching Records into Data Tables |
	+-----------------------------------*/	
	function DataTableAllMeetings(){
		var divisioncode = $("#divisioncode").val().trim();
		var url = site_base_url + "mmdtallmeetings?divisioncode="+divisioncode;			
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
	function DataTableAllMeetingsX(){
		var divisioncode 	= 	$("#divisioncode").val().trim();
		var meetingid		=	$("#meetingid").val().trim();
		var url = site_base_url + "mmdtallmeetingsx?divisioncode="+divisioncode+"&meetingid="+meetingid;			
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
		var divisioncode 	= 	$("#divisioncode").val().trim();
		var meetingid		=	$("#meetingid").val().trim();
		var url = site_base_url + "mmdtallagenda?divisioncode="+divisioncode+"&meetingid="+meetingid+"&ref="+getref;			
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
		var divisioncode 	= 	$("#divisioncode").val().trim();
		var meetingid		=	$("#meetingid").val().trim();
		var agendaid		=	$("#agendaid").val().trim();
		var url = site_base_url + "mmdtallagendaitem?divisioncode="+divisioncode+"&meetingid="+meetingid+"&agendaid="+agendaid;			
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
	/*----------------------------+
	| Exceptional Record Fetching |
	+-----------------------------*/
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
	function agendasubitem(getid){
		var divisioncode = $("#divisioncode").val().trim();
		getid 	=	getid+"|"+divisioncode;
		var url = 	site_base_url + "uemaddsubitem?pagelnk="+getid;
		window.location.href=url;
	}
	function switchtoagendaitem(meetingid,agendaid){
		var ref = meetingid + "|" + agendaid;
		var url = site_base_url + "esaadminagendaswitch?pagelnk="+ref;
		window.location.href=url;		
	}
	function switchtoagendaitem(meetingid,agendaid){
		var divisioncode = $("#divisioncode").val().trim();
		var ref = meetingid + "|" + agendaid + "|" + divisioncode;
		var url = site_base_url + "uemagendaswitch?pagelnk="+ref;
		window.location.href=url;		
	}
	function getnextagendaitem(){
		var getid 		= $("#meetingid").val().trim();
		var url 		= site_base_url + "uemnextagendaid";
		var formdata 	= "recordid="+ getid + token;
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
		var url 		= 	site_base_url + "uemnextsagendaid";
		var formdata 	= 	"meetingid="+ meetingid + "&agendaid=" + agendaid + token;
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