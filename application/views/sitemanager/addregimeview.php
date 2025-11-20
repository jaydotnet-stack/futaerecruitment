<!DOCTYPE html>
<!--[if IE 8]> <html lang="en" class="ie8"> <![endif]-->
<!--[if IE 9]> <html lang="en" class="ie9"> <![endif]-->
<!--[if !IE]><!--> <html lang="en"> <!--<![endif]-->
<!-- BEGIN HEAD -->
<head>
	<?= $metacontentauthor ?>
	<?php echo $tbldependeciescss; ?>
    <style>
        .portlet-body::-webkit-scrollbar {
        width: 12px;
        }
        .portlet-body::-webkit-scrollbar-thumb {
            background-color: #888;
            border-radius: 3px;
        }
        .portlet-body::-webkit-scrollbar-thumb:hover {
            background-color: #555;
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
							REGIME SETUP FORM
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
					<input type="hidden" id="pageref" name="pageref" value="regime">
					<input type="hidden" id="applicantcategory" name="applicantcategory" value="<?= $appcategory ?>">
					<input type="hidden" id="applicantnumber" name="applicantnumber" value="<?= $appformnumber ?>">
					<input type="hidden" id="admincategory" name="admincategory" value="<?= $admincategory ?>">
                    <!-- PAGE 1 -->
                    <div class="span11" id="tab1">
                        <!-- BEGIN SAMPLE FORM PORTLET-->   
                        <div class="portlet box blue">
                            <div class="portlet-title">
                                <div class="caption"><i class="icon-globe"></i> REQUIREMENTS </div>
                            </div>
                            <div class="portlet-body form">
                                <!-- BEGIN FORM-->
                                <form id="save-form" class="horizontal-form">
                                    <input type="hidden" id="regimeid" name="regimeid" value="0">
                                    <div class="row-fluid" id="rcode">
                                        <div class="span12">
											<div class="control-group">
												<label class="control-label" >Regime Code</label>
												<div class="controls">
													<input type="text" name="regimecode" id="regimecode" class="m-wrap span12"readonly>
												</div>
											</div>
										</div>
                                    </div>									
                                    <div class="row-fluid">
                                        <div class="span12">
											<div class="control-group">
												<label class="control-label" >Regime Year</label>
												<div class="controls">
													<select class="m-wrap span12" name="regimeyear" id="regimeyear">
														<option value="">TILL DATE</option>
														<?php for($yr=2025; $yr<=2025; $yr++){ ?>
															<option value="<?= $yr ?>"><?= $yr ?></option>
														<?php } ?>
													</select>
												</div>
											</div>
										</div>
                                    </div>
                                    <div class="row-fluid">
                                        <div class="span6">
											<div class="control-group">
												<label class="control-label" >Regime Advert Start</label>
												<div class="controls">
													<input type="date" name="regimeadvertstart" id="regimeadvertstart" class="m-wrap span12">
												</div>
											</div>
										</div>	
                                        <div class="span6">
                                            <div class="control-group">
                                                <label class="control-label">Regime Advert End</label>
                                                <div class="controls">
                                                    <input type="date" name="regimeadvertend" id="regimeadvertend" class="m-wrap span12">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row-fluid">
                                        <div class="span6">
                                            <div class="control-group">
                                                <label class="control-label">Regime Start</label>
                                                <div class="controls">
                                                    <input type="date" name="regimestart" id="regimestart" class="m-wrap span12">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="span6">
                                            <div class="control-group">
                                                <label class="control-label">Regime End</label>
                                                <div class="controls">
                                                    <input type="date" name="regimeend" id="regimeend" class="m-wrap span12">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    <div style="text-align: right;" id="saveregimex">
                                        <button type="button" class="btn green" id="saveregime">
                                            <i class="icon-save"></i> SAVE
                                        </button> 
                                        <button type="button" class="btn red" id="btnclearreg">
                                            <i class="icon-all-clear"></i> CLEAR
                                        </button> 
                                    </div>
                                    <hr>
                                    <div class="row-fluid">
                                        <!-- BEGIN EXAMPLE TABLE PORTLET-->
                                        <div class="portlet box blue">
                                            <div class="portlet-title">
                                                <div class="caption"><i class="icon-globe"></i>LIST OF ALL REGIME(S)</div>
                                            </div>
                                            <div class="portlet-body">
                                                <table id="sample_1" class="table table-striped table-bordered table-hover table-full-width">
                                                    <thead>
                                                        <tr>
                                                            <th style="width:2%;">#</th>
                                                            <th style="width:20%;">REGIME CODE</th>
                                                            <th style="width:10%;text-align: center;">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    </tbody>	
                                                </table>
                                            </div>
                                        </div>
                                        <!-- END EXAMPLE TABLE PORTLET-->
                                    </div>
                                    <hr>
                                    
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