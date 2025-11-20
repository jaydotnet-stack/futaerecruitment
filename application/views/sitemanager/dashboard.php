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
							ADMIN | DASHBOARD
							<span style="padding-left: 80px;">
								<button type="button" class="btn green" id='btndbrefresh'><i class="icon-refresh"></i> Refresh Dashboard</button>
							</span>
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
						<!-- BEGIN DASHBOARD STATS -->
						<div class="row-fluid">
							<div class="span4 responsive" data-tablet="span3" data-desktop="span3">
								<div class="dashboard-stat blue">
									<div class="visual">
										<i class="icon-th-list"></i>
									</div>
									<div class="details">
										<div class="number" id='total1'>0</div>
										<div style="width: 100%; color: white;"></div>
									</div>
									<a class="more" href="javascript:void(0);">
									Application Accounts Created <i class="m-icon-swapright m-icon-white"></i>
									</a>               
								</div>
							</div>
							<div class="span4 responsive" data-tablet="span3" data-desktop="span3">
								<div class="dashboard-stat green">
									<div class="visual">
										<i class="icon-table"></i>
									</div>
									<div class="details">
										<div class="number" id='total2'>0</div>
										<div style="width: 100%; color: white;"></div>
									</div>
									<a class="more" href="javascript:void(0);">
									Completed Applicantions <i class="m-icon-swapright m-icon-white"></i>
									</a>               
								</div>
							</div>
							<div class="span4 responsive" data-tablet="span3" data-desktop="span3">
								<div class="dashboard-stat purple">
									<div class="visual">
										<i class="icon-th-large"></i>
									</div>
									<div class="details">
										<div class="number" id='total3'>0</div>
										<div style="width: 100%; color: white;"></div>
									</div>
									<a class="more" href="javascript:void(0);">
									On-going Application <i class="m-icon-swapright m-icon-white"></i>
									</a>               
								</div>
							</div>
						</div>
						<!-- END DASHBOARD STATS -->				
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