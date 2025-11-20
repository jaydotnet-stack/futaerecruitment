<!DOCTYPE html>
<!--[if IE 8]> <html lang="en" class="ie8"> <![endif]-->
<!--[if IE 9]> <html lang="en" class="ie9"> <![endif]-->
<!--[if !IE]><!--> <html lang="en"> <!--<![endif]-->
<!-- BEGIN HEAD -->
<head>
	<?= $metacontentauthor ?>
	<?php echo $tbldependeciescss; ?>
</head>
<!-- END HEAD -->
<script>
	var app_url = "<?php echo base_url(); ?>";
</script>
<!-- BEGIN BODY -->
<body class="page-header-fixed">
	<?php echo $header; ?>

	<!-- BEGIN CONTAINER -->
	<div class="page-container row-fluid">

		<!-- BEGIN SIDEBAR -->
		<?php echo $adminsidebar; ?>
		<!-- END SIDEBAR -->


		<!-- BEGIN PAGE -->
		<div class="page-content">
			
			<!-- BEGIN SAMPLE PORTLET CONFIGURATION MODAL FORM-->
			<div id="portlet-config" class="modal hide">
				<div class="modal-header">
					<button data-dismiss="modal" class="close" type="button"></button>
					<h3>portlet Settings</h3>
				</div>
				<div class="modal-body">
					<p>Here will be a configuration form</p>
				</div>
			</div>
			<!-- END SAMPLE PORTLET CONFIGURATION MODAL FORM-->
			<!-- BEGIN PAGE CONTAINER-->        
			<div class="container-fluid">
				<!-- BEGIN PAGE HEADER-->
				<div class="row-fluid">
					<div class="span12">
						<!-- BEGIN PAGE TITLE & BREADCRUMB-->
						<h3 class="page-title">
							ADMIN | PASSWORD UPDATE
						</h3>
						<!-- BEGIN OF BREADCRUMB-->
						<?php echo $breadcrumb; ?>
						<!-- END OF  BREADCRUMB-->
					</div>
				</div>
				<!-- END PAGE HEADER-->

				<!-- BEGIN PAGE CONTENT-->
				<!-- SETUP MEETING AGENDA-->
				<span id="agendablock">
					<div class="row-fluid">
						<div class="span8">
							<!-- BEGIN SAMPLE FORM PORTLET-->   
							<div class="portlet box blue">
								<div class="portlet-title">
									<div class="caption"><i class="icon-globe"></i> PASSWORD UPDATE</div>
								</div>
								<div class="portlet-body form">
									<!-- BEGIN FORM-->
									<form id="frmobj" class="horizontal-form">
										<input type="hidden" id="pageref" name="pageref" value="pwdupdate">
										<input type="hidden" id="recordref" name="recordref" value="0">
										<input type="hidden" name="<?=$csrf['name'];?>" id="<?=$csrf['name'];?>" value="<?=$csrf['hash'];?>" />
										<!--/row-->									
										<div class="row-fluid">
											<div class="span6 ">
												<div class="control-group">
													<label class="control-label">User Name</label>
													<div class="controls">
														<input type="text" name="username" id="username" value="<?= $username ?>" class="m-wrap span12" readonly="true"> 
													</div>
												</div>
											</div>
											<!--/span-->
											<div class="span6 ">
												<div class="control-group">
													<label class="control-label">Current Password</label>
													<div class="controls">
														<input type="password" name="password1" id="password1" class="m-wrap span12"> 
													</div>
												</div>
											</div>
											<!--/span-->
										</div>
										<!--/row-->
										<hr>
										<!--/row-->									
										<div class="row-fluid">
											<div class="span6 ">
												<div class="control-group">
													<label class="control-label">New Password</label>
													<div class="controls">
														<input type="password" name="password2" id="password2" class="m-wrap span12"> 
													</div>
												</div>
											</div>
											<!--/span-->
											<div class="span6 ">
												<div class="control-group">
													<label class="control-label">Confirm Password</label>
													<div class="controls">
														<input type="password" name="password3" id="password3" class="m-wrap span12"> 
													</div>
												</div>
											</div>
											<!--/span-->
										</div>
										<!--/row-->

										<div class="row-fluid">
											<div>
												<button type="button" class="btn green" id="btnUpdatePswd"><i class="icon-save"></i> Save/Update</button>	
											</div>											
										</div>
									</form>								
									<!-- END FORM--> 
								</div>
							</div>
							<!-- END SAMPLE FORM PORTLET-->
						</div>
					</div>
					<!-- END SETUP MEETING -->
				</span>
				<!-- END SETUP MEETING AGENDA-->
			</div>
			<!-- END PAGE CONTAINER-->
		</div>
		<!-- END PAGE -->
		<?php echo $dialogs; ?>

	</div>
	<!-- END CONTAINER -->
	<!-- BEGIN FOOTER -->
	<?php echo $footer; ?>	
	<!-- END FOOTER -->
 	<?php echo $dependenciesjs; ?>	
 	<?php echo $transcript; ?>	
</body>
<!-- END BODY -->
</html>