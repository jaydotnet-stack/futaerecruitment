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

	<?php echo $appheader; ?>

	<!-- BEGIN CONTAINER -->
	<div class="page-container row-fluid">

		<!-- BEGIN SIDEBAR -->
		<?php echo $appsidebar; ?>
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
							Good day <?= ucwords(strtolower($fullname)) ?> !
						</h3>
						<!-- BEGIN OF BREADCRUMB-->
						<?php echo $breadcrumb; ?>
						<!-- END OF  BREADCRUMB-->
					</div>
				</div>
				<!-- END PAGE HEADER-->
				 
				
				<!-- BEGIN PAGE CONTENT-->
				<div class="row-fluid" id="mainpanel">
					<div id="dashboard">
						<input type="hidden" name="pageref" id="pageref" value="dashboard">
						<input type="hidden" name="<?=$csrf['name'];?>" id="<?=$csrf['name'];?>" value="<?=$csrf['hash'];?>" />
						<!-- BEGIN BODY -->
						<div class="row-fluid">
							<P><h3><b><u style="color: red;">PLEASE PAY PROPER ATTENTION TO THE FOLLOWING INSTRUCTIONS:</u></b></h3></P>
							<ol align="justify">
								<li>
							  		<h4>Dear Applicant,
										Ensure you complete the O-Level Results section.
										Requirements:

										Minimum of 5 credits (including passes in other subjects).
										English Language and Mathematics are compulsory and must be at credit level or above.

										Ensure all subjects and grades are entered accurately. Incomplete or incorrect O-Level details may delay or disqualify your application.
										Deadline: Submit before your application is reviewed.</h4>
							  </li>
							  <li>
							  		<h4>Click the Application Form from the Dashboard to supply required information for your desired position. There are eight (8) tabs on the application form, you are expected to click on each of the tabs and supply the required information. Ensure you click <b><u>Save & Continue</u></b> or <b><u>Add Record</u></b> based on the option provided.</h4>
							  </li>
							  <li><h4>When you are done supplying the required information. Ensure you carefully go through again and again. You can then click Finalize Application so as to print the acknowledgement slip</h4></li>
							  <li><h4>Any further information regarding this application will be communicated to you in due course</h4></li>
							</ol>
							<br>
							<h4> Wishing you the best !</h4>

						</div>
						<!-- END BODY -->				
					</div>
				</div>	
				<!-- END OF CONTENT-->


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