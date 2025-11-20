<!DOCTYPE html>
<!--[if IE 8]> <html lang="en" class="ie8"> <![endif]-->
<!--[if IE 9]> <html lang="en" class="ie9"> <![endif]-->
<!--[if !IE]><!-->
<html lang="en"> <!--<![endif]-->
<!-- BEGIN HEAD -->

<head>
	<?= $metacontentauthor ?>
	<?php echo $tbldependeciescss; ?>

	<style>
		#adrequirementContainer {
			height: 950px;
			/* fixed height */
			overflow-y: auto;
			/* vertical scroll */
			overflow-x: hidden;
			/* prevent horizontal scroll */
			border: 1px solid #ccc;
			padding: 0;
			/* remove inner padding for table */
		}

		#adrequirementContainer table {
			width: auto;
			min-width: 100%;
			border-collapse: collapse;
		}

		#adrequirementContainer th,
		#adrequirementContainer td {
			border: 1px solid #ccc;
			padding: 8px;
			text-align: left;
		}

		#adrequirementContainer th {
			background-color: #f0f0f0;
		}
	</style>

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
							ADMIN | ELIGIBILITY REQUIREMENT SETUP
						</h3>
						<!-- BEGIN OF BREADCRUMB-->
						<?php echo $breadcrumb; ?>
						<!-- END OF  BREADCRUMB-->
					</div>
				</div>
				<!-- END PAGE HEADER-->

				<!-- LIST OF ALL APPLICANTS -->
				<div class="span11" id="tab1">

					<!-- BEGIN SAMPLE FORM PORTLET-->
					<div class="portlet box blue">
						<div class="portlet-title">
							<div class="caption"><i class="icon-globe"></i> NON-TEACHING</div>
						</div>
						<div class="portlet-body form">
							<!-- BEGIN FORM-->
							<form id="frmobj" class="horizontal-form">
								<input type="hidden" id="pageref" name="pageref" value="nonteachingeligibility">
								<input type="hidden" name="<?= $csrf['name']; ?>" id="<?= $csrf['name']; ?>" value="<?= $csrf['hash']; ?>" />
								<!--/row-->
								<div class="row-fluid">

									<div class="span6">
										<div class="control-group">
											<label class="control-label">DEPARTMENT/DIRECTORATE/CENTRE/UNIT</label>
											<div class="controls">
												<select class="m-wrap span12" name="department" id="department">

												</select>
											</div>
										</div>
									</div>
									<div class="span6">
										<div class="control-group">
											<label class="control-label">POSITION</label>
											<select class="m-wrap span12" name="position" id="position">
											</select>
										</div>
									</div>
								</div>
								<!--/row-->
								<!--/row-->
								<div class="row-fluid">
									<div class="span3">
										<div class="control-group">
											<label class="control-label">NO. OF SITTINGS</label>
											<div class="controls input-with-checkbox">
												<select class="m-wrap span12" name="nositting" id="nositting">
													<option value='1'>1</option>
													<option value='2'>2</option>
												</select>
											</div>
										</div>
									</div>
									<div class="span3">
										<div class="control-group">
											<label class="control-label">NUMBER OF SUBJECTS</label>
											<div class="controls input-with-checkbox">
												<select class="m-wrap span12" name="noofsubjects" id="noofsubjects">
													<option value=''></option>
													<option value='1'>1</option>
													<option value='2'>2</option>
													<option value='3'>3</option>
													<option value='4'>4</option>
													<option value='5'>5</option>
												</select>
											</div>
										</div>
									</div>
									<div class="span3">
										<div class="control-group">
											<label class="control-label">COMPULSORY SUBJECT (5)</label>
											<div class="controls">
												<select class="m-wrap span12" name="sub1" id="sub1">
												</select>
											</div>
											<div class="controls">
												<select class="m-wrap span12" name="sub2" id="sub2">
												</select>
											</div>
										</div>
									</div>
									<div class="span3">
										<div class="control-group">
											<label class="control-label">MINIMUM PASS LEVEL</label>
											<div class="controls">
												<select class="m-wrap span12" name="plevel1" id="plevel1">
												</select>
											</div>
											<div class="controls">
												<select class="m-wrap span12" name="plevel2" id="plevel2">
												</select>
											</div>
										</div>
									</div>
								</div>
								<hr />
								<!--/row-->
								<!--/row-->
								<div class="row-fluid">
									<div class="span3">
										<div class="control-group">
											<label class="control-label">TERTIARY 1</label>
											<div class="controls input-with-checkbox">
												<select class="m-wrap span12" name="tertiary1" id="tertiary1">
												</select>
											</div>
										</div>
									</div>
									<div class="span3">
										<div class="control-group">
											<label class="control-label">PASS LEVEL</label>
											<div class="controls input-with-checkbox">
												<select class="m-wrap span12" name="tertiaryplevel1" id="tertiaryplevel1">
												</select>
											</div>
										</div>
									</div>
									<div class="span3">
										<div class="control-group">
											<label class="control-label">WORK EXPERIENCE</label>
											<div class="controls input-with-checkbox">
												<input type="number" name="workexp" id="workexp" value="0">
											</div>
										</div>
									</div>
									<div class="span3">
										<div class="control-group">
											<label class="control-label">NYSC</label>
											<div class="controls input-with-checkbox">
												<select class="m-wrap span12" name="nysc" id="nysc">
													<option value='0'>NA</option>
													<option value='1'>YES</option>
													<option value='0'>NO</option>
												</select>
											</div>
										</div>
									</div>
								</div>
								<!--/row-->
								<!--/row-->
								<div class="row-fluid">
									<div class="span3">
										<div class="control-group">
											<label class="control-label">TERTIARY 2</label>
											<div class="controls input-with-checkbox">
												<select class="m-wrap span12" name="tertiary2" id="tertiary2">
												</select>
											</div>
										</div>
									</div>
									<div class="span3">
										<div class="control-group">
											<label class="control-label">PASS LEVEL</label>
											<div class="controls input-with-checkbox">
												<select class="m-wrap span12" name="tertiaryplevel2" id="tertiaryplevel2">
												</select>
											</div>
										</div>
									</div>
									<div class="span3">
										<div class="control-group">
											<label class="control-label">MEMBERSHIP</label>
											<div class="controls input-with-checkbox">
												<select class="m-wrap span12" name="membership" id="membership">
													<option value='0'>NA</option>
													<option value='1'>YES</option>
													<option value='0'>NO</option>
												</select>
											</div>
										</div>
									</div>
									<div class="span3">
										<div class="control-group">
											<label class="control-label">COMPUTER LITERACY</label>
											<div class="controls input-with-checkbox">
												<select class="m-wrap span12" name="cliteracy" id="cliteracy">
													<option value='0'>NA</option>
													<option value='1'>YES</option>
													<option value='0'>NO</option>
												</select>
											</div>
										</div>
									</div>
								</div>
								<div class="row-fluid">
									<div class="span3">
										<div class="control-group">
											<label class="control-label">DRIVERS LICENCE</label>
											<div class="controls input-with-checkbox">
												<select class="m-wrap span12" name="dlicence" id="dlicence">
													<option value='0'>NA</option>
													<option value='1'>YES</option>
													<option value='0'>NO</option>
												</select>
											</div>
										</div>
									</div>

								</div>
								<div class="row-fluid">
									<div class="span12">
										<div class="control-group">
											<label class="control-label">ADDITIONAL REQUIREMENTS</label>
											<div class="controls input-with-checkbox" id="adrequirementContainer"
												<!-- Checkboxes will be loaded here dynamically -->
											</div>
										</div>
									</div>
								</div>
								<div>
									<button type="button" class="btn green" id="btnsetup"><i class="icon-save"></i> Add Setup</button>
								</div>



							</form>
							<!-- END FORM-->
						</div>
					</div>
					<!-- END SAMPLE FORM PORTLET-->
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