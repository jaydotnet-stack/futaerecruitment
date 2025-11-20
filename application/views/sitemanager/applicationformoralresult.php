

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
							APPLICATION FORM
						</h3>
						<!-- BEGIN OF BREADCRUMB-->
						<?php echo $breadcrumb; ?>
						<!-- END OF  BREADCRUMB-->
					</div>
				</div>
				<!-- END PAGE HEADER-->

				<!-- BEGIN PAGE CONTENT-->
				<div class="row-fluid">
					<input type="hidden" name="<?=$csrf['name'];?>" id="<?=$csrf['name'];?>" value="<?=$csrf['hash'];?>" />
					<input type="hidden" id="pageref" name="pageref" value="application">
					<input type="hidden" id="applicantcategory" name="applicantcategory" value="<?= $appcategory ?>">
					<input type="hidden" id="applicantnumber" name="applicantnumber" value="<?= $appformnumber ?>">
					<input type="hidden" id="admincategory" name="admincategory" value="<?= $admincategory ?>">
					<!-- TOP BUTTONS -->
					<!-- <div class="span12" style="padding-bottom: 5px;">
						<span style="padding-right: 10px;"></span>
						<button type="button" id="btntab1" onclick="tabcontr(1)" class="btn blue start" title="BASIC BIODATA">
							<span>BIODATA</span>
						</button>	
						<span style="padding-right: 5px;"></span>
						<button type="button" id="btntab2" onclick="tabcontr(2)" class="btn blue start" title="EDUCATIONAL INSTITUTIONS ATTENDED WITH DATES">
							<span>EDUCATION</span>
						</button>
						<span style="padding-right: 5px;"></span>
						<button type="button" id="btntab3" onclick="tabcontr(3)" class="btn blue start" title="ACADEMIC QUALIFICATIONS OBTAINED WITH DATES">
							<span>ACADEMICS</span>
						</button>	
						<span style="padding-right: 5px;"></span>
						<button type="button" id="btntab4" onclick="tabcontr(4)" class="btn blue start" title="PROFEESIONAL QUALIFICATIONS OBTAINED WITH DATES">
							<span>PROFESSIONAL</span>
						</button>	
						<span style="padding-right: 5px;"></span>
						<button type="button" id="btntab5" onclick="tabcontr(5)" class="btn blue start"  title="PRESENT EMPLOYMENT STATUS AND SALARY (BOTH IN LEVEL AND AMOUNT)">
							<span>EMPLOYMENT</span>
						</button>	
						<span style="padding-right: 5px;"></span>
						<button type="button" id="btntab6" onclick="tabcontr(6)" class="btn blue start" title="STATEMENT OF EXPERIENCE INCLUDING FULL DETAILS OF FORMER AND PRESENT POSTS WITH DATE">
							<span>EXPERIENCE</span>
						</button>	
						<span style="padding-right: 5px;"></span>
						<button type="button" id="btntab7" onclick="tabcontr(7)" class="btn blue start"  title="NAMES AND ADDRESSES OF THREE(3) REFEREES">
							<span>REFEREE</span>
						</button>	
						<span style="padding-right: 5px;"></span>
						<button type="button" id="btntab8" onclick="tabcontr(8)" class="btn blue start" title="PASSPORT AND SIGNATURE">
							<span>PASSPORT</span>
						</button>	
						<span style="padding-right: 80px;"></span>
						<button type="button" id="btnFinal" class="btn red start">
							<span>Finalize Application</span>
						</button>
						<span style="padding-right: 80px;"></span>
						<button type="button" id="btnPrintSlip" class="btn green start">
							<span>Print Application Slip</span>
						</button>						
						<hr style="border-top: 3px double #8c8b8b;">  					
					</div> -->
					<!-- END TOP BUTTONS -->

					<!-- PAGE 1 -->
					<div class="span11" id="tab1">
						<!-- BEGIN SAMPLE FORM PORTLET-->   
						<div class="portlet box blue">
							<div class="portlet-title">
								<div class="caption"><i class="icon-globe"></i> BASIC INFORMATION </div>
							</div>

							<div class="portlet-body form">
								<!-- BEGIN FORM-->
								<form id="frmobj1" class="horizontal-form">									
									<!--/row-->
									<div class="row-fluid">
										<div class="span6">
											<div class="control-group">
												<label class="control-label" >SURNAME</label>
												<div class="controls">
													<input type="text" name="surname" id="surname" value="<?= $surname ?>" class="m-wrap span12" readonly="true">
												</div>
											</div>
										</div>		
										<div class="span6">
											<div class="control-group">
												<label class="control-label" >OTHER NAMES</label>
												<div class="controls">
													<input type="text" name="othernames" id="othernames" value="<?= $othernames ?>" class="m-wrap span12" readonly="true">
												</div>
											</div>
										</div>	
									</div>
									<!--/row-->
									<!--/row-->
									<!--/row-->
									<div class="row-fluid">
										<div class="span6">
											<div class="control-group">
												<label class="control-label" >POST APPLIED FOR</label>
												<div class="controls">
													<select class="m-wrap span12" name="applicationpost" id="applicationpost">
													</select>
												</div>
											</div>
										</div>												
										<div class="span6">
											<div class="control-group">
												<label class="control-label" >TARGET DEPARTMENT/DIRECTORATE/UNIT</label>
												<div class="controls">
													<select class="m-wrap span12" name="department" id="department">
													</select>
												</div>
											</div>
										</div>												
									</div>
									<!--/row-->
								</form>								
								<!-- END FORM--> 
							</div>
						</div>

						<div class="portlet box blue">
							<div class="portlet-title">
								<div class="caption"><i class="icon-globe"></i> ORAL RESULT </div>
							</div>

							<div class="portlet-body form">
								<!-- BEGIN FORM-->
								<form id="frmobj1" class="horizontal-form">
									<!--/row-->
									<div class="row-fluid">
										<div class="span3">
											<div class="control-group">
												<label class="control-label" >DRESSING</label>
												<div class="controls">
													<input type="text" name="dressing" id="dressing" class="m-wrap span12">
												</div>
											</div>
										</div>	
										<div class="span3">
											<div class="control-group">
												<label class="control-label" >TECHNICAL</label>
												<div class="controls">
													<input type="text" name="technical" id="technical" class="m-wrap span12">
												</div>
											</div>
										</div>	
										<div class="span3">
											<div class="control-group">
												<label class="control-label" >CURRENT AFFAIRS</label>
												<div class="controls">
													<input type="text" name="currentaffairs" id="currentaffairs" class="m-wrap span12">
												</div>
											</div>
										</div>		
										<div class="span3">
											<div class="control-group">
												<label class="control-label" >CONFIDENCE</label>
												<div class="controls">
													<input type="text" name="confidence" id="confidence" class="m-wrap span12">
												</div>
											</div>
										</div>
									</div>
									<div class="row-fluid">
										<div class="span3">
											<div class="control-group">
												<label class="control-label" >OTHERS</label>
												<div class="controls">
													<input type="text" name="others" id="others" class="m-wrap span12">
												</div>
											</div>
										</div>
									</div>
									<!--/row-->
									<div>
										<button type="button" class="btn green" id="btnpage1"><i class="icon-save"></i> Save & Continue</button>	
									</div>
								</form>								
								<!-- END FORM--> 
							</div>

						</div>
						<!-- END SAMPLE FORM PORTLET-->
					</div>
					<!-- END PAGE 1 -->
				</div>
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