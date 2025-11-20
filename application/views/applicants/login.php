<!DOCTYPE html>
<!--[if IE 8]> <html lang="en" class="ie8"> <![endif]-->
<!--[if IE 9]> <html lang="en" class="ie9"> <![endif]-->
<!--[if !IE]><!--> <html lang="en"> <!--<![endif]-->
<!-- BEGIN HEAD -->
<head>
	<meta charset="utf-8" />
	<?php echo $metacontentauthor; ?>
	<?php echo $dependenciescss; ?>
	<!-- BEGIN PAGE LEVEL STYLES -->
	<link href="<?php echo base_url() . 'assets/css/pages/login-soft.css'; ?>" rel="stylesheet" type="text/css"/>
	<!-- END PAGE LEVEL STYLES -->
	<link rel="shortcut icon" href="favicon.ico" />
</head>
<!-- END HEAD -->
<script>
	var app_url = "<?php echo base_url(); ?>";
</script>
<!-- BEGIN BODY -->
<body class="login">
	<input type="hidden" id="pageref" name="pageref" value="applogin">
	<!-- BEGIN LOGO -->
	<div class="logo">
		<img src="<?php echo base_url() . 'assets/img/futalogo.png'; ?>" alt="" width="80px" height="80px"/>
	</div>
	<!-- END LOGO -->
	<!-- BEGIN CONTENT -->
	<div class="content" >
		<?php echo $dialogs; ?>
		<!-- BEGIN LOGIN FORM -->
		<input type="hidden" name="pageref" id="pageref" value="senator">
		<form class="form-vertical login-form" id='login-form' name='login-form' >
			<input type="hidden" name="<?=$csrf['name'];?>" id="<?=$csrf['name'];?>" value="<?=$csrf['hash'];?>" />
			<!--<span><i class=" icon-info-sign"></i>Registration Procedure</span><br/>-->
			<h3 class="form-title" style="text-align: center;">Applicant's Login<span id="msg"></span></h3>
			<div class="alert alert-error hide" id='alert-error'>
				<!-- <button class="close" data-dismiss="alert"></button> -->
				<span>Enter your division code and password.</span>
			</div>
			<div class="control-group">
				<label class="control-label visible-ie8 visible-ie9">User ID</label>
				<div class="controls">
					<div class="input-icon left">
						<i class="icon-envelope"></i>
						<input class="m-wrap placeholder-no-fix user" type="text" id="lgnuserid" name="lgnuserid" placeholder="Email Address"  />
					</div>
				</div>
			</div>	
			<div class="control-group">
				<label class="control-label visible-ie8 visible-ie9">Staff Profile Password</label>
				<div class="controls">
					<div class="input-icon left">
						<i class="icon-lock"></i>
						<input class="m-wrap placeholder-no-fix" type="password" id="lgnpassword" name="lgnpassword" placeholder="Password" />
					</div>
				</div>
			</div>			
			<div class="form-actions">
				<button type="button" id="cmdlogin" class="btn blue btn-block">
				Login <i class="m-icon-swapright m-icon-white"></i>
				</button>
			</div>
			<hr>
			<div class="forget-password">
				<h4>You dont have an account?</h4>
				<p>
					<a href="javascript:void(0)" id="appacclnk" style="color: white; text-decoration: none;"><span><b>no worries, click <u>here</u> to create account.</b></span></a>	
				</p>
			</div>
			<div class="create-account">
				<p align="center">
					FUTA eRecruitment<br/>
					Powered By:<br/>
					FUTA Computer Resource Centre (CRC) Team<br/>
				</p>
			</div>
		</form>
		<!-- END LOGIN FORM -->

		<!-- BEGIN ACCOUNT CREATION FORM -->
		<form class="form-vertical login-form" id='create-form' name='create-form' >
			<!--<span><i class=" icon-info-sign"></i>Registration Procedure</span><br/>-->
			<h3 class="form-title" style="text-align: center;">New Account Creation<span id="msg"></span></h3>
			<div class="alert alert-error hide" id='alert-error'>
				<!-- <button class="close" data-dismiss="alert"></button> -->
				<span>Enter your division code and password.</span>
			</div>
			<div class="control-group">
				<label class="control-label">Email Address</label>
				<div class="controls">
					<div class="input-icon left">
						<i class="icon-envelope"></i>
						<input class="m-wrap placeholder-no-fix user" type="text" id="accemail" name="accemail" placeholder="Email Address"  />
					</div>
				</div>
			</div>	
			<div class="control-group">
				<label class="control-label">Main Phone Number</label>
				<div class="controls">
					<div class="input-icon left">
						<i class="icon-phone"></i>
						<input class="m-wrap placeholder-no-fix user" type="text" id="accphoneno1" name="accphoneno1" placeholder="Main Phone Number"  />
					</div>
				</div>
			</div>			
			<div class="control-group">
				<label class="control-label">Alternate Phone Number</label>
				<div class="controls">
					<div class="input-icon left">
						<i class="icon-phone"></i>
						<input class="m-wrap placeholder-no-fix user" type="text" id="accphoneno2" name="accphoneno2" placeholder="Alternate Phone Number"  />
					</div>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label">Surname</label>
				<div class="controls">
					<div class="input-icon left">
						<i class="icon-user"></i>
						<input class="m-wrap placeholder-no-fix user" type="text" id="accsurname" name="accsurname" placeholder="Surname"  />
					</div>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label">Other name</label>
				<div class="controls">
					<div class="input-icon left">
						<i class="icon-user"></i>
						<input class="m-wrap placeholder-no-fix user" type="text" id="accothernames" name="accothernames" placeholder="Other Names"  />
					</div>
				</div>
			</div>			
			<div class="control-group">
				<label class="control-label">Account Password</label>
				<div class="controls">
					<div class="input-icon left">
						<i class="icon-lock"></i>
						<input class="m-wrap placeholder-no-fix" type="password" id="accpassword1" name="accpassword1" placeholder="Your Account Password" />
					</div>
				</div>
			</div>			
			<div class="control-group">
				<label class="control-label ">Confirm Your Account Password</label>
				<div class="controls">
					<div class="input-icon left">
						<i class="icon-lock"></i>
						<input class="m-wrap placeholder-no-fix" type="password" id="accpassword2" name="accpassword2" placeholder="Confirm Your Account Password" />
					</div>
				</div>
			</div>	
			<div class="control-group">
				<label class="control-label ">Application Category</label>
				<div class="controls">
					<div class="input-icon left">
						<i class="icon-user"></i>
						<select class="m-wrap placeholder-no-fix" style="width: 100%; padding-left: 30px;" name="appcategory" id="appcategory">
							<option value=''></option>
							<option value='ACADEMICS'>ACADEMICS</option>
							<option value='NON-TEACHING'>NON-TEACHING</option>
						</select>						 
					</div>
				</div>
			</div>					
			<div style="text-align: center;">
				<button type="button" id="cmdcreateacct" class="btn blue btn-block" style="padding-bottom: 5px;">
				Create <i class="m-icon-swapright m-icon-white"></i>
				</button>
				<p style="padding-top: 15px;">
					<a href="javascript:void(0)" id="apploginlnk" style="color: white; text-decoration: none;"><span><b>click <u>here</u> to login.</b></span></a>
				</p>
			</div>					

			<div class="create-account">
				<p align="center">
					FUTA eRecruitment<br/>
					Powered By:<br/>
					FUTA Computer Resource Centre (CRC) Team<br/>
				</p>
			</div>
		</form>
		<!-- END ACCOUNT CREATION FORM -->

	</div>
	<!-- END CONTENT -->
	<!-- BEGIN COPYRIGHT -->
	<div class="copyright">
		<?php echo $footer_login; ?>
	</div>
	<!-- END COPYRIGHT -->
	<!-- BEGIN JAVASCRIPTS(Load javascripts at bottom, this will reduce page load time) -->
	<!-- BEGIN CORE PLUGINS -->   
	<?php echo $dependenciesjs; ?>	
	<!-- END PAGE LEVEL PLUGINS -->
	<!-- BEGIN PAGE LEVEL SCRIPTS -->
	<script src="<?php echo base_url() . 'assets/plugins/backstretch/jquery.backstretch.min.js'; ?>" type="text/javascript"></script>
	<script src="<?php echo base_url() . 'assets/assets/scripts/app.js'; ?>" type="text/javascript"></script>
	<script src="<?php echo base_url() . 'assets/assets/scripts/login.js'; ?>" type="text/javascript"></script> 

	<!-- END PAGE LEVEL SCRIPTS --> 

	<?php echo $loginscript; ?>	

	<!-- END JAVASCRIPTS -->
</body>
<!-- END BODY -->
</html>