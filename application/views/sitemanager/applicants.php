<!DOCTYPE html>
<!--[if IE 8]> <html lang="en" class="ie8"> <![endif]-->
<!--[if IE 9]> <html lang="en" class="ie9"> <![endif]-->
<!--[if !IE]><!-->
<html lang="en"> <!--<![endif]-->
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
							ADMIN | APPLICANTS AND THEIR APPLICATION STATUS
						</h3>
						<!-- BEGIN OF BREADCRUMB-->
						<?php echo $breadcrumb; ?>
						<!-- END OF  BREADCRUMB-->
					</div>
				</div>
				<!-- END PAGE HEADER-->


				<!-- LIST OF ALL APPLICANTS -->
				<div class="row-fluid">
					<input type="hidden" name="pageref" id="pageref" value="apps">
					<input type="hidden" name="<?= $csrf['name']; ?>" id="<?= $csrf['name']; ?>" value="<?= $csrf['hash']; ?>" />
					<div class="span11">
						<!-- BEGIN EXAMPLE TABLE PORTLET-->
						<div class="portlet box blue">
							<div class="portlet-title">
								<div class="caption"><i class="icon-globe"></i>LIST OF ALL APPLICANTS</div>
							</div>
							<div class="portlet-body">
								<table class="table table-striped table-bordered table-hover table-full-width" id="sample_1">
									<thead>
										<tr>
											<th style="width:5%;">#</th>
											<th>Full Name</th>
											<th style="width:10%;">Application No</th>
											<th style="width:20%;">Position</th>
											<th style="width:20%;">Department</th>
											<th style="width:10%;text-align: center;">Status</th>
											<th style="width:15%;text-align: center;">Action</th>
										</tr>
									</thead>
									<tbody>
									</tbody>
								</table>
							</div>
							<div class="portlet-body">
								<div class="span4">
									<div class="control-group">
										<label class="control-label">DEPARTMENT/DIRECTORATE/CENTRE/UNIT</label>
										<div class="controls">
											<select class="m-wrap span12" name="department" id="department">
											</select>
										</div>
									</div>
								</div>
								<div class="span4">
									<div class="control-group">
										<label class="control-label">ADVERTISED POSITION</label>
										<select class="m-wrap span12" name="position" id="position">
											<option value="">Select Position</option>
										</select>
									</div>
								</div>
								<div class="span4">
									<button id="btnFilter" class="btn btn-primary" style="margin-top:25px;">
										Filter Applicants
									</button>
								</div>
								<br>
								<table class="table table-striped table-bordered table-hover table-full-width" id="eligibilityreq">
									<thead>
										<tr>
											<th style="width:5%;">#</th>
											<th>Applicant Number</th>
											<th>Full Name</th>
											<th style="width:20%;">Department</th>
											<th style="width:20%;">Position</th>
											<!-- <th style="width:10%;text-align: center;">Status</th>
											<th style="width:15%;text-align: center;">Action</th> -->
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
				<!-- END LIST OF ALL MEETINGS -->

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