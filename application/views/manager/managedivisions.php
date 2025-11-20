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
		<?php echo $managersidebar; ?>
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
							SYSTEM MANAGER 
						</h3>
						<!-- BEGIN OF BREADCRUMB-->
						<?php echo $breadcrumb; ?>
						<!-- END OF  BREADCRUMB-->
					</div>
				</div>
				<!-- END PAGE HEADER-->

				<!-- BEGIN PAGE CONTENT-->
				<!-- SETUP MEETING -->
				<div class="row-fluid">
					<div class="span8">
						<!-- BEGIN SAMPLE FORM PORTLET-->   
						<div class="portlet box blue">
							<div class="portlet-title">
								<div class="caption"><i class="icon-globe"></i> ADD/UPDATE DIVISION </div>
							</div>
							<div class="portlet-body form">
								<!-- BEGIN FORM-->
								<form id="frmobj" class="horizontal-form">
									<input type="hidden" id="pageref" name="pageref" value="sysmandivision">
									<input type="hidden" id="searchid" name="searchid" value="0">
									<input type="hidden" id="recordid" name="recordid" value="0">
									<input type="hidden" name="<?=$csrf['name'];?>" id="<?=$csrf['name'];?>" value="<?=$csrf['hash'];?>" />
									<!--/row-->
									<div class="row-fluid">
										<div class="span12">
											<div class="control-group">
												<label class="control-label" >Division Code</label>
												<div class="controls">
													<input type="text" name="divcode" id="divcode" class="m-wrap span4">
												</div>
											</div>
											<div class="control-group">
												<label class="control-label" >Division Name</label>
												<div class="controls">
													<input type="text" name="divname" id="divname" class="m-wrap span12">
												</div>
											</div>
											<div class="control-group">
												<label class="control-label" >Division Category</label>
												<div class="controls">
													<select class="m-wrap span12" name="divcategory" id="divcategory">
														<option value='1'>FACULTY/SCHOOL</option>
														<option value='2'>DEPARTMENT</option>
														<option value='3'>CENTRE/UNIT</option> 
													</select>
												</div>
											</div>
										</div>		
									</div>
									<!--/row-->	
									<div>
										<button type="button" class="btn green" id="btnUpdateDiv"><i class="icon-save"></i> Save/Update</button>	
									</div>
								</form>								
								<!-- END FORM--> 
							</div>
						</div>
						<!-- END SAMPLE FORM PORTLET-->
					</div>
				</div>
				<!-- END SETUP MEETING -->
				<!-- LIST OF ALL MEETINGS -->
				<div class="row-fluid">
					<div class="span12">
						<!-- BEGIN EXAMPLE TABLE PORTLET-->
						<div class="portlet box blue">
							<div class="portlet-title">
								<div class="caption"><i class="icon-globe"></i>LIST OF DIVISIONS</div>
							</div>
							<div class="portlet-body">
								<table class="table table-striped table-bordered table-hover table-full-width" id="sample_2">
									<thead>
										<tr>
											<th style="width:5%;">#</th>
											<th style="width:8%;">Code</th>
											<th >Title</th>
											<th style="width:15%;">Type</th>
											<th style="width:20%;text-align: center;">Action</th>
										</tr>
									</thead>
									<tbody>
									</tbody>	
								</table>
							</div>
						</div>
						<!-- END EXAMPLE TABLE PORTLET-->
					</div>					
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