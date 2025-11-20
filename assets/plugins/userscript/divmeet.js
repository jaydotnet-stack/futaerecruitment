	var site_base_url =  app_url;
	var token ="&csrf_test_name=" + $("#csrf_test_name").val();
	
	//MAIN QUERY ADMINISTRATION
	//-------------------------
	$(document).ready(function(){
		App.init();
        var pageref	= $("#pageref").val().trim();
		if (pageref=='divmeetlogin'){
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
		}else{
			loadbackgrounddocument();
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
	    	var date			=	$("#date").val().trim();
	    	var agendasn		=	$("#agendasn").val().trim();
	    	var description 	= 	$("#description").val().trim();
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
	});

	function addagenda(){
    	row = "<tr>";
    		row +="<td width='6%'>6.</td>";
    		row +="<td>AOB</td>";
    	row += "</tr>";
    	$("#agendarecs").append(row);
	}

	function loadbackgrounddocument(){
		getfilename		=	"unmedesenate.pdf"
		folderName 		= 	"agenda"; 
    	folderpath		= 	app_url + folderName;
    	docupath		=	folderpath + "/" + getfilename;	        	
		$.ajax({
			url:docupath,
			type:'HEAD',
			error: function(){
				var docuref = 1;
			},
			success: function(){
				document.getElementById("iframe_a").setAttribute("src",docupath);
			}
		});	
	}
	function previewpaper(getfilename,transid){
    	//$("#prwtitle").text("DOCUMENT PREVIEW");
    	if (transid==1){
    		folderName 		= 	"agenda"; 
    	}else{
    		folderName 		= 	"agendaitem"; 
    	}
    	folderpath		= 	app_url + folderName;
    	docupath		=	folderpath + "/" + getfilename;	        	
		$.ajax({
			url:docupath,
			type:'HEAD',
			error: function(){
				$("#anymsg").html("Selected file cannot be previewed");
				$("#openanydialog").trigger( "click" );									
			},
			success: function(){
				document.getElementById("iframe_a").setAttribute("src",docupath);
			}
		});	
	}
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
		}
	}
	// Divisional Admin Login
	// ----------------------
	function loginuser(){
		var url = site_base_url + "divuservalidator";
		var lgndivisioncode 	= 	$("#lgndivisioncode").val().trim();
		var lgnuserid 			= 	$("#lgnuserid").val().trim();
		var lgnmeetingid 		= 	$("#lgnmeetingid").val().trim();
		var lgnmeetingpassword 	= 	$("#lgnmeetingpassword").val().trim();
		if (lgndivisioncode==''||lgnuserid==''||lgnmeetingid ==''||lgnmeetingpassword==''){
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
					var url = site_base_url + "divmeet";
					window.location.href=url;
				}else{
					alert(data);
				}
			});
		}
	}
	/*--------------------------+
	| Add/Update Record Section |
	+---------------------------*/
	// Add/Update Meeting
	// ------------------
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
	// Add/Update Meeting Agenda
	// -------------------------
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
					$("#anymsg").html(data.message);
					$("#openanydialog").trigger("click");								
				}else{
					alert(data);
				}
			}
		});
	}
	// Add/Update Meeting Agenda Item
	// ------------------------------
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
					$("#anymsg").html(data.message);
					$("#openanydialog").trigger("click");								
				}else{
					alert(data);
				}
			}
		});
	}
	/*--------------------------------+
	| Fetching Previous Single Record |
	+---------------------------------*/
	// Fetch Previous Meeting
	// ----------------------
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
	// Fetch Previous Agenda Item
	//----------------------------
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
	// Fetch Selected Meeting Info
	// ---------------------------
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
				}else if(pageref=='addagendaitem'){
					$("#cmeetingid").val(getid);
					DataTableAllAgenda(2);					
				}
			}
		});	
	}
	/*----------------------------+
	| Resetting of User Interface |
	+-----------------------------*/	
	// Resetting Meeting Setup Interface
	// ---------------------------------
	function resetmeeting(){
		$("#recordid").val('0');
		$("#searchid").val('0');
	    $("#mtitle").val('');
	    $("#mdate").val('');
	    $("#mtime").val('');
	    $("#mpassword").val('');
	    $("#mreferenceno").val('');
	}
	// Resetting Meeting Agenda Interface
	// ----------------------------------
	function resetmeetingagenda(){
		$("#recordid").val('0');
	    $("#agendasn").val('');
	    $("#description").val('');
	    $("#fupload").empty();
		var row = "<input type='file' name='userfile' id='userfile' class='m-wrap span12' accept='.pdf'>";
		$("#fupload").append(row);
	}
	// Resetting Meeting Agenda Item Interface
	// ---------------------------------------
	function resetmeetingagendaitem(){
		$("#recordid").val('0');
	    $("#agendaitemsn").val('');
	    $("#itemdescription").val('');
	    $("#fupload").empty();
		var row = "<input type='file' name='userfile' id='userfile' class='m-wrap span12' accept='.pdf'>";
		$("#fupload").append(row);
	}
	/*----------------------------+
	| Exceptional Transactions    |
	+-----------------------------*/	
	// Opening of specified Meeting
	// ----------------------------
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
	// Closing of specified Meeting
	// ----------------------------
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
	// Cancellation of specified Meeting
	// ---------------------------------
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