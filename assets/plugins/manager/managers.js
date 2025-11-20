	var site_base_url =  app_url;
	var token ="&csrf_test_name=" + $("#csrf_test_name").val();
	var voteref = "";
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
		}else if(pageref=='sysmandivision'){
			DataTableDivisions();
		}        
		/*---------------------+
		| Essential Validation |
		+----------------------*/
		$("#divcode").keyup(function(){
			fetchdivision();
		});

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
		$("#btnUpdateDiv").click(function(){
			var divcode 	= 	$("#divcode").val().trim();
			var divname 	= 	$("#divname").val().trim();
			var divcatx		=	$("#divcategory option:selected").text();
	    	if (divcode==''||divname==''){
				$("#anymsg").html("Division Code or Division Name is Empty");
				$("#openanydialog").trigger("click");
				return;						
	    	}
			$("#btnyes").val(1);
			$("#anyyesnomsg").html("Add/Update Division Now?");
			$("#openanyyesnodialog").trigger("click");				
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
				$("#btnyes").val(3);
				$("#anyyesnomsg").html("Update Password Now?");
				$("#openanyyesnodialog").trigger("click");
	    	}	    	
	    });
	});	
	/*---------------------+
	| System Manager Login |
	+----------------------*/
	function loginuser(){
		var url = site_base_url + "smauthenticator";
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
					var url = site_base_url + "smdashboard";
					window.location.href=url;
				}else{
					alert(data);
				}
			});
		}
	}	
	/*------------------------+
	| Yes/No Response Manager |
	+-------------------------*/
	function actionyesno(respond){
		if (respond==1){
			addupdatedivision();
		}else if(respond==2){
			deletedivision();
		}else if(respond==3){
			sysmanagerpwdupdate();
		}
	}
	/*------------------------------+
	| Editing Single Row of Record  |
	+-------------------------------*/
	function editdivision(getdivcode){
		$("#divcode").val(getdivcode);
		fetchdivision();
	}	
	/*--------------------------------+
	| Selecting Single Row of Record  |
	+---------------------------------*/
	function fetchdivision(){
		$("#divname").val('');
		var divcode = $("#divcode").val().trim();
		var url = site_base_url + "smfetchdiv";
		var formdata = "divcode="+ divcode + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status==1){
				getrow = $.parseJSON(data.row);
				$("#csrf_test_name").val(data.token);				
				$("#divname").val(getrow.divisionname);
				$("#divcategory").val(getrow.orderno);
			}
		});
	}
	/*-------------------------------+
	| Get rows of records from table |
	+--------------------------------*/	
	function fetchalldivisioncategories(){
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
	function triggerdeletedivision(getdivcode){
		$("#searchid").val(getdivcode);
		$("#btnyes").val(2);
		$("#anyyesnomsg").html("Delete Record Now?");
		$("#openanyyesnodialog").trigger("click");				
	}
	function deletedivision(){
		var divcode	 =	$("#searchid").val();
		var url 	 = 	site_base_url + "smdrdivision";		
		var formdata = 	"divcode="+divcode + token;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status==1){
				$("#divcode").val('');
				$("#divname").val('');
				$("#csrf_test_name").val(data.token);
				DataTableDivisions();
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
	/*--------------------------+
	| Add/Update Record Section |
	+---------------------------*/
	function addupdatedivision(){
		var divcatx	 =	$("#divcategory option:selected").text();
		var url 	 = 	site_base_url + "smaudivision";		
		var formdata = 	$("form").serialize() + "&divcategoryname=" + divcatx;
		$.post(url,formdata).done(function(feedback){
			var data = $.parseJSON(feedback);
			if (data.status==1){
				$("#divcode").val('');
				$("#divname").val('');
				$("#csrf_test_name").val(data.token);
				DataTableDivisions();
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
	function sysmanagerpwdupdate(){
		var url = site_base_url + "smurupdatepswd";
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
	/*---------------------------------+
	| Fetching Records into Data Tables|
	+----------------------------------*/
	function DataTableDivisions(){
		var url = site_base_url + "smfetchdivdt";			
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
	



