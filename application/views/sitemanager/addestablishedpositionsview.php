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
							ESTABLISHED POSITIONS SETUP FORM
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
					<input type="hidden" id="pageref" name="pageref" value="establishedpositions">
					<input type="hidden" id="applicantcategory" name="applicantcategory" value="<?= $appcategory ?>">
					<input type="hidden" id="applicantnumber" name="applicantnumber" value="<?= $appformnumber ?>">
					<input type="hidden" id="admincategory" name="admincategory" value="<?= $admincategory ?>">
                    <!-- PAGE 1 -->
                    <div class="span11" id="tab1">
                        <!-- BEGIN SAMPLE FORM PORTLET-->   
                        <div class="portlet box blue">
                            <div class="portlet-title">
                                <div class="caption"><i class="icon-globe"></i> ESTABLISHED POSITION </div>
                            </div>
                            <div class="portlet-body form">
                                <!-- BEGIN FORM-->
                                <form id="save-form" class="horizontal-form">
                                    <input type="hidden" id="establishedpositionid" name="establishedpositionid" value="0">	
                                    <div class="row-fluid">	
                                        <div class="span12">
											<div class="control-group">
												<label class="control-label" >Established Position Code</label>
												<div class="controls">
													<input type="text" name="establishedpositioncode" id="establishedpositioncode" class="m-wrap span12">
												</div>
											</div>
										</div>
                                    </div >									
                                    <div class="row-fluid">	
                                        <div class="span12">
                                            <div class="control-group">
                                                <label class="control-label">Established Position Name</label>
                                                <div class="controls">
                                                    <input type="text" name="establishedpositionname" id="establishedpositionname" class="m-wrap span12">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="portlet box blue">
                                        <div class="portlet-title">
                                            <div class="caption"><i class="icon-globe"></i>DEPARTMENT REQUIREMENTS </div>
                                        </div>
                                    </div>
                                    <div class="row-fluid">
                                        <div class="span6">
                                            <div class="control-group">
                                                <label class="control-label" >Domiciled Department</label>
                                                <div class="controls">
                                                    <select class="m-wrap span12 department" name="department" id="departmentx">
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="span6">
                                            <div class="control-group">
                                                <label class="control-label" >Recruiting Department</label>
                                                <div class="controls">
                                                    <select class="m-wrap span12 department" name="recdepartment" id="recdepartment">
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="portlet box blue">
                                        <div class="portlet-title">
                                            <div class="caption"><i class="icon-globe"></i>O LEVEL REQUIREMENTS </div>
                                        </div>
                                    </div>
                                    <div class="row-fluid">
                                        <div class="span4">
                                            <div class="control-group">
                                                <label class="control-label" >NO OF SITTINGS</label>
                                                <div class="controls">
                                                    <select class="m-wrap span12" name="noofsitting" id="noofsitting">
                                                        <option value="">NONE</option>
                                                        <?php for($i=1;$i<=10;$i++): ?>
                                                            <option value="<?= $i ?>"><?= $i ?></option>
                                                        <?php endfor; ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="span4">
                                            <div class="control-group">
                                                <label class="control-label" >NO OF SUBJECTS</label>
                                                <div class="controls">
                                                    <select class="m-wrap span12" name="noofsubjects" id="noofsubjects">
                                                        <option value="">NONE</option>
                                                        <?php for($i=1;$i<=9;$i++): ?>
                                                            <option value="<?= $i ?>"><?= $i ?></option>
                                                        <?php endfor; ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- NUMBER OF COMPULSORY SUBJECTS -->
                                        <div class="span4">
                                            <div class="control-group">
                                                <label class="control-label">NO OF COMPULSORY SUBJECTS</label>
                                                <div class="controls">
                                                    <select class="m-wrap span12" id="noofcompulsorysubjects">
                                                        <option value="">NONE</option>
                                                        <?php for($i=1;$i<=9;$i++): ?>
                                                            <option value="<?= $i ?>"><?= $i ?></option>
                                                        <?php endfor; ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                                                         <!-- <div id="subjectContainer"></div> -->
                                    <div class="row-fluid">
                                        <!-- CONTAINER FOR SUBJECT ROWS -->
                                        <div id="subjectContainer"></div>
                                    </div>

                                    <hr>
                                    <div class="portlet box blue">
                                        <div class="portlet-title">
                                            <div class="caption"><i class="icon-globe"></i>TERTIARY REQUIREMENTS </div>
                                        </div>
                                    </div>
                                    <div class="row-fluid">
                                        <div class="span6">
                                            <div class="control-group">
                                                <label class="control-label" >TERTIARY GRADE</label>
                                                <div class="controls">
                                                    <select class="m-wrap span12" name="tertiarygrade" id="tertiarygrade" onchange="getalltertiarygradelevel(this.value)">
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="span6">
                                            <div class="control-group">
                                                <label class="control-label" >PASS LEVEL</label>
                                                <div class="controls">
                                                    <select class="m-wrap span12" name="tertiarypasslevel" id="tertiarypasslevel">
                                                        <option value=''>NONE</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    <div style="text-align: right;" id="saveregimex">
                                        <button type="button" class="btn green" id="savestablishedpositions">
                                            <i class="icon-save"></i> SAVE
                                        </button> 
                                        <button type="button" class="btn yellow" id="btnclearestablishedposition">
                                            <i class="icon-all-clear"></i> CLEAR
                                        </button> 
                                    </div>
                                    <hr>
                                    <div class="row-fluid">
                                        <!-- BEGIN EXAMPLE TABLE PORTLET-->
                                        <div class="portlet box blue">
                                            <div class="portlet-title">
                                                <div class="caption"><i class="icon-globe"></i>LIST OF ALL ESTABLISHED POSITIONS</div>
                                            </div>
                                            <div class="portlet-body">
                                                <table id="sample_1" class="table table-striped table-bordered table-hover table-full-width">
                                                    <thead>
                                                        <tr>
                                                            <th style="width:2%;">#</th>
                                                            <th style="width:20%;">ESTABLISHED POSITIONS</th>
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