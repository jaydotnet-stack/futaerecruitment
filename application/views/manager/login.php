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
	<!-- BEGIN LOGO -->
	<div class="logo">
		<img src="<?php echo base_url() . 'assets/img/futalogo.png'; ?>" alt="" width="80px" height="80px"/>
	</div>
	<!-- END LOGO -->
	<!-- BEGIN LOGIN -->
	<div class="content">
		<?php echo $dialogs; ?>
		<!-- BEGIN LOGIN FORM -->
		<form class="form-vertical login-form" id='login-form' name='login-form'>
			<input type="hidden" name="pageref" id="pageref" value="sadmin">
			<input type="hidden" name="<?=$csrf['name'];?>" id="<?=$csrf['name'];?>" value="<?=$csrf['hash'];?>" />
			<!--<span><i class=" icon-info-sign"></i>Registration Procedure</span><br/>-->
			<h3 class="form-title" style="text-align: center;">Admin Login<span id="msg"></span></h3>
			<div class="alert alert-error hide" id='alert-error'>
				<!-- <button class="close" data-dismiss="alert"></button> -->
				<span>Enter your division code and password.</span>
			</div>
			<div class="control-group">
				<!--ie8, ie9 does not support html5 placeholder, so we just show field title for that-->
				<label class="control-label visible-ie8 visible-ie9">Username</label>
				<div class="controls">
					<div class="input-icon left">
						<i class="icon-user"></i>
						<input class="m-wrap placeholder-no-fix user" type="text" id="username" name="username" placeholder="Login Name"  />
					</div>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label visible-ie8 visible-ie9">Password</label>
				<div class="controls">
					<div class="input-icon left">
						<i class="icon-lock"></i>
						<input class="m-wrap placeholder-no-fix" type="password" id="password" name="password" placeholder="Password" />
					</div>
				</div>
				<!-- <span>
					Forget your password ? &nbsp; 
					<a href="javascript:;" class="forget-password" id="forget-password">Click here</a> to reset it.
				</span> -->
			</div>
			<div class="form-actions">
				<button type="button" id="btnadminlogin" class="btn blue btn-block">
				Login <i class="m-icon-swapright m-icon-white"></i>
				</button>
			</div>
			<div class="create-account">
				<p align="center">
					FUTA eRecruitment Manager<br/>
					Powered By:<br/>
					FUTA ICT Team<br/>
				</p>
			</div>
		</form>
	</div>
	<!-- END LOGIN -->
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

	<?php echo $transcript; ?>	

	<!-- END JAVASCRIPTS -->
</body>
<!-- END BODY -->
</html>