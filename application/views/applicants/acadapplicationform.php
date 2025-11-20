<?php 


// echo($emailaddress);
// exit;	
?>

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
					<!-- TOP BUTTONS ROW 1-->
					<div class="span12" style="padding-bottom: 5px;">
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
							<span>ACADEMIC</span>
						</button>	
						<span style="padding-right: 5px;"></span>
						<button type="button" id="btntab4" onclick="tabcontr(4)" class="btn blue start" title="DISTINCTIONS">
							<span>AWARDS</span>
						</button>	
						<span style="padding-right: 5px;"></span>
						<button type="button" id="btntab5" onclick="tabcontr(5)" class="btn blue start" title="MEMBERSHIP OF PROFESSIONAL BODY">
							<span>AFFILIATIONS</span>
						</button>	
						<span style="padding-right: 5px;"></span>
						<button type="button" id="btntab6" onclick="tabcontr(6)" class="btn blue start" title="REVIEW OF ACADEMIC AND PROFESSIONAL JOURNALS">
							<span>REVIEWS</span>
						</button>	
						<span style="padding-right: 5px;"></span>
						<button type="button" id="btntab7" onclick="tabcontr(7)" class="btn blue start" title="EXTERNAL EXAMINERSHIP">
							<span>EXAMINERSHIP</span>
						</button>	
						<span style="padding-right: 5px;"></span>
						<button type="button" id="btntab8" onclick="tabcontr(8)" class="btn blue start" title="WORK EXPERIENCE">
							<span>WORK EXPERIENCE</span>
						</button>	
						<span style="padding-right: 5px;"></span>
						<button type="button" id="btntab9" onclick="tabcontr(9)" class="btn blue start" title="COURSES TAUGHT AT THE UNIVERSITY LEVEL">
							<span>COURSES TAUGHT</span>
						</button>	
						<span style="padding-right: 5px;"></span>
						<button type="button" id="btntab10" onclick="tabcontr(10)" class="btn blue start" title="POSTGRADUATE SUPERVISION">
							<span>PG SUPERVISION</span>
						</button>
						<span style="padding-right: 5px;"></span>
						<button type="button" id="btntab11" onclick="tabcontr(11)" class="btn blue start" title="RESEARCH IN PROGRESS">
							<span>RESEARCH</span>
						</button>	
						<span style="padding-right: 5px;"></span>
						<button type="button" id="btntab8" onclick="tabcontr(12)" class="btn blue start" title="FELLOWSHIP AWARDS">
							<span>FELLOWSHIP</span>
						</button>				  					
					</div>
					<!-- END TOP BUTTONS ROW1 -->
					<!-- TOP BUTTONS ROW 2-->
					<div class="span12" style="padding-bottom: 5px;">
						<span style="padding-right: 10px;"></span>
						<button type="button" id="btntab8" onclick="tabcontr(13)" class="btn blue start" title="RESEARCH GRANTS AND OTHER GRANTS">
							<span>GRANTS</span>
						</button>
						<span style="padding-right: 5px;"></span>
						<button type="button" id="btntab8" onclick="tabcontr(14)" class="btn blue start" title="PUBLICATIONS (THESIS/DESSERTATIONS)">
							<span>THESIS</span>
						</button>
						<span style="padding-right: 5px;"></span>
						<button type="button" id="btntab8" onclick="tabcontr(15)" class="btn blue start" title="PUBLICATIONS: BOOKS (PEER-REVIEWED)">
							<span>PEER REVIEW</span>
						</button>
						<span style="padding-right: 5px;"></span>
						<button type="button" id="btntab8" onclick="tabcontr(16)" class="btn blue start" title="PUBLICATIONS: JOURNAL ARTICLES">
							<span>ARTICLES</span>
						</button>
						<span style="padding-right: 5px;"></span>
						<button type="button" id="btntab8" onclick="tabcontr(17)" class="btn blue start" title="PUBLICATIONS: PAPERS ALREADY ACCEPTED FOR PUBLICATIONS (IN THE LAST 3 YEARS)">
							<span>ACCEPTED PAPERS</span>
						</button>
						<span style="padding-right: 5px;"></span>
						<button type="button" id="btntab8" onclick="tabcontr(18)" class="btn blue start" title="PUBLICATIONS: CONFERENCE PROCEEDINGS">
							<span>PROCEEDINGS </span>
						</button>
						<span style="padding-right: 5px;"></span>
						<button type="button" id="btntab8" onclick="tabcontr(19)" class="btn blue start" title="PUBLICATIONS: MONOGRAPHS/TECHNICAL REPORTS">
							<span>MONOGRAPHS</span>
						</button>
						<span style="padding-right: 5px;"></span>
						<button type="button" id="btntab8" onclick="tabcontr(20)" class="btn blue start" title="CONFERENCE(S) ATTENDED WITH DATES/OR PAPERS PRESENTED">
							<span>CONFERENCES</span>
						</button>
						<span style="padding-right: 5px;"></span>
						<button type="button" id="btntab8" onclick="tabcontr(21)" class="btn blue start" title="EXTRA CURRICULAR ACTIVITIES">
							<span>EXTRA CURRICULAR</span>
						</button>
						<span style="padding-right: 5px;"></span>
						<button type="button" id="btntab8" onclick="tabcontr(22)" class="btn blue start" title="NAMES AND ADDRESSES OF THREE(3) REFEREES">
							<span>REFEREES</span>
						</button>
						<span style="padding-right: 5px;"></span>
						<button type="button" id="btntab8" onclick="tabcontr(23)" class="btn blue start" title="PASSPORT AND SIGNATURE">
							<span>PASSPORT</span>
						</button>
						<span style="padding-right: 80px;"></span>
						<button type="button" id="printcv" class="btn Blue start">
							<span>Print CV</span>
						</button>
						<span style="padding-right: 50px;"></span>
						<button type="button" id="btnFinal" class="btn red start" title="Finalize Application">
							<span>Finalize Application</span>
						</button>
						<span style="padding-right: 50px;"></span>
						<button type="button" id="btnPrintSlip" class="btn green start" title="Print Application Slip">
							<span>Print Application Slip</span>
						</button>						
						<hr style="border-top: 3px double #8c8b8b;">  					
					</div>
					<!-- END TOP BUTTONS ROW2 -->

					<!-- PAGE 1 -->
					<div class="span11" id="tab1">
						<!-- BEGIN SAMPLE FORM PORTLET-->   
						<div class="portlet box blue">
							<div class="portlet-title">
								<div class="caption"><i class="icon-globe"></i> BASIC BIODATA </div>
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
									<div class="row-fluid">
										<div class="span3">
											<div class="control-group">
												<label class="control-label" >PLACE OF BIRTH</label>
												<div class="controls">
													<input type="text" name="placeofbirth" id="placeofbirth" class="m-wrap span12">
												</div>
											</div>
										</div>	
										<div class="span3">
											<div class="control-group">
												<label class="control-label" >DATE OF BIRTH</label>
												<div class="controls">
													<input type="date" name="dateofbirth" id="dateofbirth" class="m-wrap span12">
												</div>
											</div>
										</div>	
										<div class="span3">
											<div class="control-group">
												<label class="control-label" >GENDER</label>
												<div class="controls">
													<select class="m-wrap span12" name="gender" id="gender">
														<option value='MALE'>MALE</option>
														<option value='FEMALE'>FEMALE</option>
													</select>
												</div>
											</div>
										</div>	
										<div class="span3">
											<div class="control-group">
												<label class="control-label" >MARITAL STATUS</label>
												<div class="controls">
													<select class="m-wrap span12" name="maritalstatus" id="maritalstatus">
														<option value='SINGLE'>SINGLE</option>
														<option value='MARRIED'>MARRIED</option>
														<option value='WIDOWED'>WIDOWED</option>
														<option value='SEPARATED'>SEPARATED</option>
														<option value='DIVORCED'>DIVORCED</option>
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
												<label class="control-label" >NATIONALITY</label>
												<div class="controls" id="nationtag">
													<input type="text" name="nationality" id="nationality" value="NIGERIAN" class="m-wrap span12">
												</div>
											</div>
										</div>	
										<div class="span3">
											<div class="control-group">
												<label class="control-label" >STATE OF ORIGIN</label>
												<div class="controls" id="statetag">
													<input type="text" name="stateoforigin" id="stateoforigin" class="m-wrap span12" list="stateOptions" onblur="getalllgabystate(this.value)">
													<datalist id="stateOptions"></datalist>
												</div>
											</div>
										</div>	
										<div class="span3">
											<div class="control-group">
												<label class="control-label" >LOCAL GOVT. OF ORIGIN</label>
												<div class="controls" id="lgatag">
													<input type="text" name="lga" id="lga" class="m-wrap span12" list="lgaOptions">
													<datalist id="lgaOptions"></datalist>
												</div>
											</div>
										</div>												
									</div>
									<!--/row-->
									<!--/row-->
									<div class="row-fluid">
										<div class="span3">
											<div class="control-group">
												<label class="control-label" >GSM NUMBER</label>
												<div class="controls">
													<input type="text" name="gsmnumber" id="gsmnumber" value="<?= $phoneno ?>" class="m-wrap span12" readonly="true">
												</div>
											</div>
										</div>											
										<div class="span3">
											<div class="control-group">
												<label class="control-label" >VALID EMAIL ADDRESS</label>
												<div class="controls">
													<input type="text" name="emailaddress" id="emailaddress" value="<?= $emailaddress ?>" class="m-wrap span12" readonly="true">
												</div>
											</div>
										</div>											
										<div class="span3">
											<div class="control-group">
												<label class="control-label" >NUMBER OF CHILDREN</label>
												<div class="controls">
													<input type="text" name="numberofchildren" id="numberofchildren" value="0" class="m-wrap span12" style="text-align: center;">
												</div>
											</div>
										</div>
										<div class="span3">
											<div class="control-group">
												<label class="control-label" >CHILDREN AGES (Separated by comma)</label>
												<div class="controls">
													<input type="text" name="childrenages" id="childrenages" class="m-wrap span12">
												</div>
											</div>
										</div>
									</div>
									<!--/row-->
									<!--/row-->
									<div class="row-fluid">
										<div class="span12">
											<div class="control-group">
												<label class="control-label" >PERMANENT HOME ADDRESS</label>
												<div class="controls">
													<input type="text" name="homeaddress" id="homeaddress" class="m-wrap span12">
												</div>
											</div>
										</div>	
									</div>
									<!--/row-->
									<!--/row-->
									<div class="row-fluid">
										<div class="span6">
											<div class="control-group">
												<label class="control-label" >PRESENT POSTAL ADDRESS</label>
												<div class="controls">
													<input type="text" name="postaladdress" id="postaladdress" class="m-wrap span12">
												</div>
											</div>
										</div>	
										<div class="span6">
											<div class="control-group">
												<label class="control-label" >POST APPLIED FOR</label>
												<div class="controls">
													<select class="m-wrap span12" name="applicationpost" id="applicationpost">
													</select>
												</div>
											</div>
										</div>												
									</div>
									<!--/row-->

									<!--/row-->
									<div class="row-fluid">
										<div class="span12">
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

					<!-- PAGE 2 -->
					<div class="span11" id="tab2">
						<!-- BEGIN SAMPLE FORM PORTLET-->   
						<div class="portlet box blue">
							<div class="portlet-title">
								<div class="caption"><i class="icon-globe"></i> EDUCATIONAL INSTITUTIONS ATTENDED WITH DATES</div>
							</div>
							<div class="portlet-body form">
								<!-- BEGIN FORM-->
								<form id="frmobj2" class="horizontal-form">	
									<input type="hidden" id="institutionid" name="institutionid" value="0">								
									<!--/row-->
									<div class="row-fluid">
										<div class="span12">
											<div class="control-group">
												<label class="control-label" >INSTITUTION</label>
												<div class="controls">
													<input type="text" name="eduinstitution" id="eduinstitution" class="m-wrap span12">
												</div>
											</div>
										</div>		
									</div>
									<!--/row-->
									<!--/row-->
									<div class="row-fluid">
										<div class="span3">
											<div class="control-group">
												<label class="control-label" >FROM</label>
												<div class="controls">
													<select class="m-wrap span12" name="attendyr1" id="attendyr1">
														<?php for($yr=1970; $yr<=2025; $yr++){ ?>
															<option value="<?= $yr ?>"><?= $yr ?></option>
														<?php } ?>
													</select>
												</div>
											</div>
										</div>	

										<div class="span3">
											<div class="control-group">
												<label class="control-label" >TO</label>
												<div class="controls">
													<select class="m-wrap span12" name="attendyr2" id="attendyr2">
														<?php for($yr=1970; $yr<=2025; $yr++){ ?>
															<option value="<?= $yr ?>"><?= $yr ?></option>
														<?php } ?>
													</select>
												</div>
											</div>
										</div>	
									</div>
									<!--/row-->

									<div style="padding-bottom: 10px;">
										<button type="button" class="btn green" id="btnpage2"><i class="icon-save"></i> Add Record</button>	
										<button type="button" class="btn black" id="btnreset2"><i class="icon-asterisk"></i> Reset Entry</button>	
									</div>

									<!-- LIST OF ALL CAPTURED RECORDS -->
									<div class="row-fluid">
										<div class="span12">
											<!-- BEGIN EXAMPLE TABLE PORTLET-->
											<div class="portlet box blue">
												<div class="portlet-title">
													<div class="caption"><i class="icon-globe"></i>LIST OF ADDED INSTITUTIONS</div>
												</div>
												<div class="portlet-body">
													<table class="table table-striped table-bordered table-hover table-full-width" id="table2">
														<thead>
															<tr>
																<th style="width:5%;">#</th>																
																<th >INSTITUTION</th>
																<th style="width:10%; text-align: center;">FROM</th>
																<th style="width:10%; text-align: center;">TO</th>
																<th style="width:15%;text-align: center;">ACTION</th>
															</tr>
														</thead>
														<tbody id='tbrow2'>
														</tbody>	
													</table>
												</div>
											</div>
											<!-- END EXAMPLE TABLE PORTLET-->
										</div>					
									</div>
								</form>								
								<!-- END FORM--> 
							</div>
						</div>
						<!-- END SAMPLE FORM PORTLET-->
					</div>
					<!-- END PAGE 2 -->

					<!-- PAGE 3 -->
					<div class="span11" id="tab3">
						<!-- BEGIN SAMPLE FORM PORTLET-->   
						<div class="portlet box blue">
							<div class="portlet-title">
								<div class="caption"><i class="icon-globe"></i> ACADEMIC QUALIFICATIONS OBTAINED WITH DATES</div>
							</div>
							<div class="portlet-body form">
								<!-- BEGIN FORM-->
								<form id="frmobj3" class="horizontal-form">	
									<input type="hidden" id="qualid" name="qualid" value="0">								
									<!--/row-->
									<div class="row-fluid">
										<div class="span12">
											<div class="control-group">
												<label class="control-label" >INSTITUTION</label>
												<div class="controls">
													<input type="text" name="qualinstitution" id="qualinstitution" class="m-wrap span12">
												</div>
											</div>
										</div>		
									</div>
									<!--/row-->
									<!--/row-->
									<div class="row-fluid">
										<div class="span6">
											<div class="control-group">
												<label class="control-label" >QUALIFICATION</label>
												<div class="controls">
													<select class="m-wrap span12" name="qualification" id="qualification">
														<option value="First School Leaving Certificate">First School Leaving Certificate</option>
														<option value="Junior Secondary School Certificate (JSSCE)">Junior Secondary School Certificate</option>
														<option value="OLEVEL">SSCE/WASC/NECO/NABTEB/GCE O/L</option>
														<option value="ND">National Diploma (ND)</option>
														<option value="NCE">National Certificate in Education (NCE)</option>
														<option value="HND">Higher National Diploma (HND)</option>
														<option value="BSC">First Degree (B.sc/B.A/ etc)</option>
														<option value="PGD">Postgraduate Diploma (PGD)</option>
														<option value="MASTERS">Masters (M.sc/M.A/ etc)</option>
														<option value="MPHIL">Master of Philosophy (MPhil.)</option>
														<option value="PHD">Doctor of Philosophy(PhD)</option>
													</select>
												</div>
											</div>
										</div>	
										<div class="span6">
											<div class="control-group">
												<label class="control-label" >QUALIFICATION DESCRIPTION</label>
												<div class="controls">
													<input type="text" name="qualificationdesc" id="qualificationdesc" class="m-wrap span12">
												</div>
											</div>
										</div>	
									</div>
									<!--/row-->
									<div class="row-fluid">
										<div class="span4">
											<div class="control-group">
												<label class="control-label" >CLASS/GRADE</label>
												<div class="controls">
													<input type="text" name="classgrade" id="classgrade" class="m-wrap span12">
												</div>
											</div>
										</div>	
										<div class="span2">
											<div class="control-group">
												<label class="control-label" >YEAR OF AWARD</label>
												<div class="controls">
													<select class="m-wrap span12" name="awardyear" id="awardyear">
														<?php for($yr=1970; $yr<=2025; $yr++){ ?>
															<option value="<?= $yr ?>"><?= $yr ?></option>
														<?php } ?>
													</select>
												</div>
											</div>
										</div>	
									</div>
									<!--/row-->
									<div style="padding-bottom: 10px;">
										<button type="button" class="btn green" id="btnpage3"><i class="icon-save"></i> Add Record</button>	
										<button type="button" class="btn black" id="btnreset3"><i class="icon-asterisk"></i> Reset Entry</button>	
									</div>

									<!-- LIST OF ALL CAPTURED RECORDS -->
									<div class="row-fluid">
										<div class="span12">
											<!-- BEGIN EXAMPLE TABLE PORTLET-->
											<div class="portlet box blue">
												<div class="portlet-title">
													<div class="caption"><i class="icon-globe"></i>LIST OF ADDED QUALIFICATIONS</div>
												</div>
												<div class="portlet-body">
													<table class="table table-striped table-bordered table-hover table-full-width" id="table3">
														<thead>
															<tr>
																<th style="width:5%;">#</th>
																<th >INSTITUTION</th>
																<th style="width:20%;">QUALIFICATION</th>
																<th style="width:15%;">CLASSS/GRADE</th>
																<th style="width:8%; text-align: center;">YEAR</th>
																<th style="width:15%;text-align: center;">ACTION</th>
															</tr>
														</thead>
														<tbody id='tbrow3'>
														</tbody>	
													</table>
												</div>
											</div>
											<!-- END EXAMPLE TABLE PORTLET-->
										</div>					
									</div>
								</form>								
								<!-- END FORM--> 
							</div>
						</div>
						<!-- END SAMPLE FORM PORTLET-->
					</div>
					<!-- END PAGE 3 -->

					<!-- PAGE 4 -->
					<div class="span11" id="tab4">
						<!-- BEGIN SAMPLE FORM PORTLET-->   
						<div class="portlet box blue">
							<div class="portlet-title">
								<div class="caption"><i class="icon-globe"></i> DISTINCTIONS</div>
							</div>
							<div class="portlet-body form">
								<!-- BEGIN FORM-->
								<form id="frmobj4" class="horizontal-form">									
									<input type="hidden" id="distinctionid" name="distinctionid" value="0">
									<!--/row-->
									<div class="row-fluid">
										<div class="span12">
											<div class="control-group">
												<label class="control-label" >DESCRIPTION</label>
												<div class="controls">
													<input type="text" name="distinction" id="distinction" class="m-wrap span12">
												</div>
											</div>
										</div>		
									</div>
									<!--/row-->
									<!--/row-->
									<div class="row-fluid">
										<div class="span4">
											<div class="control-group">
												<label class="control-label" >YEAR OF AWARD</label>
												<div class="controls">
													<select class="m-wrap span12" name="distinctionyear" id="distinctionyear">
														<?php for($yr=1970; $yr<=2025; $yr++){ ?>
															<option value="<?= $yr ?>"><?= $yr ?></option>
														<?php } ?>
													</select>
												</div>
											</div>
										</div>
										<div class="span8">
											<div class="control-group">
												<label class="control-label" >REMARKS (if any)</label>
												<div class="controls">
													<input type="text" name="remarks" id="remarks" class="m-wrap span12">
												</div>
											</div>
										</div>												
									</div>
									<!--/row-->
									<div style="padding-bottom: 10px;">
										<button type="button" class="btn green" id="btnpage4"><i class="icon-save"></i> Add Record</button>	
										<button type="button" class="btn black" id="btnreset4"><i class="icon-asterisk"></i> Reset Entry</button>	
									</div>
									<!-- LIST OF ALL CAPTURED RECORDS -->
									<div class="row-fluid">
										<div class="span12">
											<!-- BEGIN EXAMPLE TABLE PORTLET-->
											<div class="portlet box blue">
												<div class="portlet-title">
													<div class="caption"><i class="icon-globe"></i>LIST OF ADDED DISTINCTIONS</div>
												</div>
												<div class="portlet-body">
													<table class="table table-striped table-bordered table-hover table-full-width" id="table4">
														<thead>
															<tr>
																<th style="width:5%;">#</th>																
																<th >DESCRIPTION</th>
																<th style="width:8%; text-align: center;">YEAR</th>
																<th style="width:20%;">REMARKS</th>
																<th style="width:15%;text-align: center;">ACTION</th>
															</tr>
														</thead>
														<tbody id='tbrow4'>
														</tbody>	
													</table>
												</div>
											</div>
											<!-- END EXAMPLE TABLE PORTLET-->
										</div>					
									</div>
								</form>								
								<!-- END FORM--> 
							</div>
						</div>
						<!-- END SAMPLE FORM PORTLET-->
					</div>
					<!-- END PAGE 4 -->

					<!-- PAGE 5-->
					<div class="span11" id="tab5">
						<!-- BEGIN SAMPLE FORM PORTLET-->   
						<div class="portlet box blue">
							<div class="portlet-title">
								<div class="caption"><i class="icon-globe"></i> MEMBERSHIP OF PROFESSIONAL BODY</div>
							</div>
							<div class="portlet-body form">
								<!-- BEGIN FORM-->
								<form id="frmobj5" class="horizontal-form">	
									<input type="hidden" name="membershipid" id="membershipid" value="0">								
									<!--/row-->
									<div class="row-fluid">
										<div class="span12">
											<div class="control-group">
												<label class="control-label" >PROFESSIONAL BODY</label>
												<div class="controls">
													<input type="text" name="professionalbody" id="professionalbody" class="m-wrap span12">
												</div>
											</div>
										</div>		
									</div>
									<!--/row-->
									<!--/row-->
									<div class="row-fluid">
										<div class="span8">
											<div class="control-group">
												<label class="control-label" >MEMBERSHIP GRADE</label>
												<div class="controls">
													<input type="text" name="membershipgrade" id="membershipgrade" class="m-wrap span12">
												</div>
											</div>
										</div>	
										<div class="span4">
											<div class="control-group">
												<label class="control-label" >YEAR</label>
												<div class="controls">
													<select class="m-wrap span12" name="membershipyear" id="membershipyear">
														<?php for($yr=1970; $yr<=2025; $yr++){ ?>
															<option value="<?= $yr ?>"><?= $yr ?></option>
														<?php } ?>
													</select>
												</div>
											</div>
										</div>										
									</div>
									<!--/row-->
									<div style="padding-bottom: 10px;">
										<button type="button" class="btn green" id="btnpage5"><i class="icon-save"></i> Save & Continue</button>	
										<button type="button" class="btn black" id="btnreset5"><i class="icon-asterisk"></i> Reset Entry</button>	
									</div>
									<!-- LIST OF ALL CAPTURED RECORDS -->
									<div class="row-fluid">
										<div class="span12">
											<!-- BEGIN EXAMPLE TABLE PORTLET-->
											<div class="portlet box blue">
												<div class="portlet-title">
													<div class="caption"><i class="icon-globe"></i>LIST OF ADDED QUALIFICATIONS</div>
												</div>
												<div class="portlet-body">
													<table class="table table-striped table-bordered table-hover table-full-width" id="table4">
														<thead>
															<tr>
																<th style="width:5%;">#</th>																
																<th >PROFESSIONAL BODY</th>
																<th style="width:20%;">GRADE</th>
																<th style="width:8%; text-align: center;">YEAR</th>
																<th style="width:15%;text-align: center;">ACTION</th>
															</tr>
														</thead>
														<tbody id='tbrow5'>
														</tbody>	
													</table>
												</div>
											</div>
											<!-- END EXAMPLE TABLE PORTLET-->
										</div>					
									</div>

								</form>								
								<!-- END FORM--> 
							</div>
						</div>
						<!-- END SAMPLE FORM PORTLET-->
					</div>
					<!-- END PAGE 5 -->

					<!-- PAGE 6 -->
					<div class="span11" id="tab6">
						<!-- BEGIN SAMPLE FORM PORTLET-->   
						<div class="portlet box blue">
							<div class="portlet-title">
								<div class="caption"><i class="icon-globe"></i> REVIEW OF ACADEMIC AND PROFESSIONAL JOURNALS</div>
							</div>
							<div class="portlet-body form">
								<!-- BEGIN FORM-->
								<form id="frmobj6" class="horizontal-form">					
									<input type="hidden" id="journalid" name="journalid" value="0">
									<!--/row-->
									<div class="row-fluid">
										<div class="span12">
											<div class="control-group">
												<label class="control-label" >JOURNAL</label>
												<div class="controls">
													<input type="text" name="journal" id="journal" class="m-wrap span12">
												</div>
											</div>
										</div>		
									</div>
									<!--/row-->	
									<!--/row-->
									<div class="row-fluid">
										<div class="span3">
											<div class="control-group">
												<label class="control-label" >JOURNAL TYPE</label>
												<div class="controls">
													<select class="m-wrap span12" name="journaltype" id="journaltype">
														<option value="ACADEMIC">ACADEMIC</option>
														<option value="PROFESSIONAL">PROFESSIONAL</option>
													</select>
												</div>
											</div>
										</div>
										<div class="span3">
											<div class="control-group">
												<label class="control-label" >FROM</label>
												<div class="controls">
													<select class="m-wrap span12" name="journalyear1" id="journalyear1">
														<?php for($yr=1970; $yr<=2025; $yr++){ ?>
															<option value="<?= $yr ?>"><?= $yr ?></option>
														<?php } ?>
													</select>
												</div>
											</div>
										</div>
										<div class="span3">
											<div class="control-group">
												<label class="control-label" >TO</label>
												<div class="controls">
													<select class="m-wrap span12" name="journalyear2" id="journalyear2">
														<option value="TILL DATE">TILL DATE</option>
														<?php for($yr=1970; $yr<=2025; $yr++){ ?>
															<option value="<?= $yr ?>"><?= $yr ?></option>
														<?php } ?>
													</select>
												</div>
											</div>
										</div>
									</div>
									<!--/row-->
									<div style="padding-bottom: 10px;">
										<button type="button" class="btn green" id="btnpage6"><i class="icon-save"></i> Add Record</button>	
										<button type="button" class="btn black" id="btnreset6"><i class="icon-asterisk"></i> Reset Entry</button>	
									</div>
									<!-- LIST OF ALL CAPTURED RECORDS -->
									<div class="row-fluid">
										<div class="span12">
											<!-- BEGIN EXAMPLE TABLE PORTLET-->
											<div class="portlet box blue">
												<div class="portlet-title">
													<div class="caption"><i class="icon-globe"></i>LIST OF ADDED RECORDS</div>
												</div>
												<div class="portlet-body">
													<table class="table table-striped table-bordered table-hover table-full-width" id="table6">
														<thead>
															<tr>
																<th style="width:5%;">#</th>
																<th>JOURNAL</th>
																<th style="width:15%;">TYPE</th>																
																<th style="width:10%; text-align: center;">FROM</th>
																<th style="width:10%; text-align: center;">TO</th>
																<th style="width:15%;text-align: center;">ACTION</th>
															</tr>
														</thead>
														<tbody id='tbrow6'>
														</tbody>	
													</table>
												</div>
											</div>
											<!-- END EXAMPLE TABLE PORTLET-->
										</div>					
									</div>
								</form>								
								<!-- END FORM--> 
							</div>
						</div>
						<!-- END SAMPLE FORM PORTLET-->
					</div>
					<!-- END PAGE 6 -->

					<!-- PAGE 7 -->
					<div class="span11" id="tab7">
						<!-- BEGIN SAMPLE FORM PORTLET-->   
						<div class="portlet box blue">
							<div class="portlet-title">
								<div class="caption"><i class="icon-globe"></i> EXTERNAL EXAMINERSHIP</div>
							</div>
							<div class="portlet-body form">
								<!-- BEGIN FORM-->
								<form id="frmobj7" class="horizontal-form">					
									<input type="hidden" id="exexamid" name="exexamid" value="0">
									<!--/row-->
									<div class="row-fluid">
										<div class="span12">
											<div class="control-group">
												<label class="control-label" >INSTITUTION</label>
												<div class="controls">
													<input type="text" name="exinstitution" id="exinstitution" class="m-wrap span12">
												</div>
											</div>
										</div>		
									</div>
									<!--/row-->	
									<!--/row-->
									<div class="row-fluid">
										<div class="span3">
											<div class="control-group">
												<label class="control-label" >STUDENT CATEGORY</label>
												<div class="controls">
													<select class="m-wrap span12" name="excategory" id="excategory">
														<option value="UNDERGRADUATES">UNDERGRADUATES</option>
														<option value="POSTGRADUATES">POSTGRADUATES</option>
													</select>
												</div>
											</div>
										</div>
										<div class="span3">
											<div class="control-group">
												<label class="control-label" >FROM</label>
												<div class="controls">
													<select class="m-wrap span12" name="exyear1" id="exyear1">
														<?php for($yr=1970; $yr<=2025; $yr++){ ?>
															<option value="<?= $yr ?>"><?= $yr ?></option>
														<?php } ?>
													</select>
												</div>
											</div>
										</div>
										<div class="span3">
											<div class="control-group">
												<label class="control-label" >TO</label>
												<div class="controls">
													<select class="m-wrap span12" name="exyear2" id="exyear2">
														<option value="TILL DATE">TILL DATE</option>
														<?php for($yr=1970; $yr<=2025; $yr++){ ?>
															<option value="<?= $yr ?>"><?= $yr ?></option>
														<?php } ?>
													</select>
												</div>
											</div>
										</div>
									</div>
									<!--/row-->
									<div style="padding-bottom: 10px;">
										<button type="button" class="btn green" id="btnpage7"><i class="icon-save"></i> Add Record</button>	
										<button type="button" class="btn black" id="btnreset7"><i class="icon-asterisk"></i> Reset Entry</button>	
									</div>
									<!-- LIST OF ALL CAPTURED RECORDS -->
									<div class="row-fluid">
										<div class="span12">
											<!-- BEGIN EXAMPLE TABLE PORTLET-->
											<div class="portlet box blue">
												<div class="portlet-title">
													<div class="caption"><i class="icon-globe"></i>LIST OF ADDED EXTERNAL EXAMINERSHIP</div>
												</div>
												<div class="portlet-body">
													<table class="table table-striped table-bordered table-hover table-full-width" id="table7">
														<thead>
															<tr>
																<th style="width:5%;">#</th>
																<th>INSTITUTION</th>
																<th style="width:15%;">STUDENT CATEGORY</th>																
																<th style="width:10%; text-align: center;">FROM</th>
																<th style="width:10%; text-align: center;">TO</th>
																<th style="width:15%;text-align: center;">ACTION</th>
															</tr>
														</thead>
														<tbody id='tbrow7'>
														</tbody>	
													</table>
												</div>
											</div>
											<!-- END EXAMPLE TABLE PORTLET-->
										</div>					
									</div>
								</form>								
								<!-- END FORM--> 
							</div>
						</div>
						<!-- END SAMPLE FORM PORTLET-->
					</div>
					<!-- END PAGE 7 -->

					<!-- PAGE 8 -->
					<div class="span11" id="tab8">
						<!-- BEGIN SAMPLE FORM PORTLET-->   
						<div class="portlet box blue">
							<div class="portlet-title">
								<div class="caption"><i class="icon-globe"></i> WORK EXPERIENCE</div>
							</div>
							<div class="portlet-body form">
								<!-- BEGIN FORM-->
								<form id="frmobj8" class="horizontal-form">					
									<input type="hidden" id="workid" name="workid" value="0">
									<!--/row-->
									<div class="row-fluid">
										<div class="span2">
											<div class="control-group">
												<label class="control-label" >FROM</label>
												<div class="controls">
													<select class="m-wrap span12" name="workyr1" id="workyr1">
														<?php for($yr=1970; $yr<=2025; $yr++){ ?>
															<option value="<?= $yr ?>"><?= $yr ?></option>
														<?php } ?>
													</select>
												</div>
											</div>
										</div>
										<div class="span2">
											<div class="control-group">
												<label class="control-label" >TO</label>
												<div class="controls">
													<select class="m-wrap span12" name="workyr2" id="workyr2">
														<option value="TILL DATE">TILL DATE</option>
														<?php for($yr=1970; $yr<=2025; $yr++){ ?>
															<option value="<?= $yr ?>"><?= $yr ?></option>
														<?php } ?>
													</select>
												</div>
											</div>
										</div>
										<div class="span3">
											<div class="control-group">
												<label class="control-label" >CATEGORY</label>
												<div class="controls">
													<select class="m-wrap span12" name="workcategory" id="workcategory">
														<option value="UNIVERSITY">UNIVERSITY</option>
														<option value="OTHERS">OTHERS</option>
													</select>
												</div>
											</div>
										</div>
										<div class="span5">
											<div class="control-group">
												<label class="control-label" >POST/POSITION</label>
												<div class="controls">
													<input type="text" name="workposition" id="workposition" class="m-wrap span12">
												</div>
											</div>
										</div>	
									</div>
									<!--/row-->
									<!--/row-->
									<div class="row-fluid">
										<div class="span12">
											<div class="control-group">
												<label class="control-label" >ORGANISATION</label>
												<div class="controls">
													<input type="text" name="workorganization" id="workorganization" class="m-wrap span12">
												</div>
											</div>
										</div>		
									</div>
									<!--/row-->									
									<!--/row-->
									<div class="row-fluid">
										<div class="span12">
											<div class="control-group">
												<label class="control-label">RESPONSIBILITIES </label>
												<div class="controls">
													<textarea class="m-wrap span12" id="workresponsibilities" name="workresponsibilities" rows="5" tabindex="3" ></textarea>
												</div>
											</div>
										</div>											
									</div>
									<div style="padding-bottom: 10px;">
										<button type="button" class="btn green" id="btnpage8"><i class="icon-save"></i> Add Record</button>	
										<button type="button" class="btn black" id="btnreset8"><i class="icon-asterisk"></i> Reset Entry</button>	
									</div>
									<!-- LIST OF ALL CAPTURED RECORDS -->
									<div class="row-fluid">
										<div class="span12">
											<!-- BEGIN EXAMPLE TABLE PORTLET-->
											<div class="portlet box blue">
												<div class="portlet-title">
													<div class="caption"><i class="icon-globe"></i>LIST OF ADDED WORK EXPERIENCE(S)</div>
												</div>
												<div class="portlet-body">
													<table class="table table-striped table-bordered table-hover table-full-width" id="table8">
														<thead>
															<tr>
																<th style="width:5%;">#</th>																
																<th style="width:10%; text-align: center;">FROM</th>
																<th style="width:10%; text-align: center;">TO</th>
																<th style="width:13%; text-align: center;">CATEGORY</th>
																<th>POST/POSITION</th>
																<th style="width:15%;text-align: center;">ACTION</th>
															</tr>
														</thead>
														<tbody id='tbrow8'>
														</tbody>	
													</table>
												</div>
											</div>
											<!-- END EXAMPLE TABLE PORTLET-->
										</div>					
									</div>
								</form>								
								<!-- END FORM--> 
							</div>
						</div>
						<!-- END SAMPLE FORM PORTLET-->
					</div>
					<!-- END PAGE 8 -->

					<!-- PAGE 9 -->
					<div class="span11" id="tab9">
						<!-- BEGIN SAMPLE FORM PORTLET-->   
						<div class="portlet box blue">
							<div class="portlet-title">
								<div class="caption"><i class="icon-globe"></i> COURSES TAUGHT AT THE UNIVERSITY LEVEL</div>
							</div>
							<div class="portlet-body form">
								<!-- BEGIN FORM-->
								<form id="frmobj9" class="horizontal-form">	
									<!--/row-->
									<div class="row-fluid">
										<div class="span12">
											<div class="control-group">
												<label class="control-label" >Undergraduate Level Courses</label>
												<div class="controls">
													<textarea class="m-wrap span12" id="undergraduatecourses" name="undergraduatecourses" rows="5" tabindex="3" ></textarea>
												</div>
											</div>
										</div>	
									</div>
									<!--/row-->
									<!--/row-->
									<div class="row-fluid">
										<div class="span12">
											<div class="control-group">
												<label class="control-label" >Postgraduate Level Courses</label>
												<div class="controls">
													<textarea class="m-wrap span12" id="postgraduatecourses" name="postgraduatecourses" rows="5" tabindex="3" ></textarea>
												</div>
											</div>
										</div>		
									</div>
									<!--/row-->									
									<div style="padding-bottom: 10px;">
										<button type="button" class="btn green" id="btnpage9"><i class="icon-save"></i> Save & Continue</button>	
									</div>
								</form>								
								<!-- END FORM--> 
							</div>
						</div>
						<!-- END SAMPLE FORM PORTLET-->
					</div>
					<!-- END PAGE 9 -->

					<!-- PAGE 10 -->
					<div class="span11" id="tab10">
						<!-- BEGIN SAMPLE FORM PORTLET-->   
						<div class="portlet box blue">
							<div class="portlet-title">
								<div class="caption"><i class="icon-globe"></i> POSTGRADUATE SUPERVISION</div>
							</div>
							<div class="portlet-body form">
								<!-- BEGIN FORM-->
								<form id="frmobj10" class="horizontal-form">					
									<input type="hidden" id="supervisionid" name="supervisionid" value="0">
									<!--/row-->
									<div class="row-fluid">
										<div class="span4">
											<div class="control-group">
												<label class="control-label" >DEGREE</label>
												<div class="controls">
													<select class="m-wrap span12" name="supervisiondegree" id="supervisiondegree">
														<option value="Masters">Masters</option>
														<option value="PhD">PhD</option>
													</select>
												</div>
											</div>
										</div>
										<div class="span5">
											<div class="control-group">
												<label class="control-label" >CATEGORY</label>
												<div class="controls">
													<select class="m-wrap span12" name="supervisioncategory" id="supervisioncategory">
														<option value="Major Supervision">Major Supervision</option>
														<option value="Minor Supervision">Minor Supervision</option>
													</select>
												</div>
											</div>
										</div>
									</div>
									<!--/row-->
									<!--/row-->
									<div class="row-fluid">
										<div class="span12">
											<div class="control-group">
												<label class="control-label" >PROJECT TITLE</label>
												<div class="controls">
													<input type="text" name="projecttitle" id="projecttitle" class="m-wrap span12">
												</div>
											</div>
										</div>		
									</div>
									<!--/row-->									
									<div style="padding-bottom: 10px;">
										<button type="button" class="btn green" id="btnpage10"><i class="icon-save"></i> Add Record</button>	
										<button type="button" class="btn black" id="btnreset10"><i class="icon-asterisk"></i> Reset Entry</button>	
									</div>
									<!-- LIST OF ALL CAPTURED RECORDS -->
									<div class="row-fluid">
										<div class="span12">
											<!-- BEGIN EXAMPLE TABLE PORTLET-->
											<div class="portlet box blue">
												<div class="portlet-title">
													<div class="caption"><i class="icon-globe"></i>LIST OF ADDED SUPERVISIONS</div>
												</div>
												<div class="portlet-body">
													<table class="table table-striped table-bordered table-hover table-full-width" id="table10">
														<thead>
															<tr>
																<th style="width:5%;">#</th>
																<th style="width:15%;">DEGREE</th>
																<th style="width:15%;">CATEGORY</th>
																<th>PROJECT TITLE</th>																
																<th style="width:15%;text-align: center;">ACTION</th>
															</tr>
														</thead>
														<tbody id='tbrow10'>
														</tbody>	
													</table>
												</div>
											</div>
											<!-- END EXAMPLE TABLE PORTLET-->
										</div>					
									</div>
								</form>								
								<!-- END FORM--> 
							</div>
						</div>
						<!-- END SAMPLE FORM PORTLET-->
					</div>
					<!-- END PAGE 10 -->

					<!-- PAGE 11 -->
					<div class="span11" id="tab11">
						<!-- BEGIN SAMPLE FORM PORTLET-->   
						<div class="portlet box blue">
							<div class="portlet-title">
								<div class="caption"><i class="icon-globe"></i> RESEARCH IN PROGRESS</div>
							</div>
							<div class="portlet-body form">
								<!-- BEGIN FORM-->
								<form id="frmobj11" class="horizontal-form">					
									<input type="hidden" id="researchid" name="researchid" value="0">
									<!--/row-->
									<!--/row-->
									<div class="row-fluid">
										<div class="span12">
											<div class="control-group">
												<label class="control-label" >RESEARCH</label>
												<div class="controls">
													<input type="text" name="research" id="research" class="m-wrap span12">
												</div>
											</div>
										</div>		
									</div>
									<!--/row-->									
									<div class="row-fluid">
										<div class="span10">
											<div class="control-group">
												<label class="control-label" >STATUS</label>
												<div class="controls">
													<select class="m-wrap span12" name="researchstatus" id="researchstatus">
														<option value="On-going">On-going</option>
														<option value="Complted but not yet published">Complted but not yet published</option>
														<option value="Manuscripts submitted for publication">Manuscripts submitted for publication</option>
													</select>
												</div>
											</div>
										</div>
									</div>
									<!--/row-->
									<div style="padding-bottom: 10px;">
										<button type="button" class="btn green" id="btnpage11"><i class="icon-save"></i> Add Record</button>	
										<button type="button" class="btn black" id="btnreset11"><i class="icon-asterisk"></i> Reset Entry</button>	
									</div>
									<!-- LIST OF ALL CAPTURED RECORDS -->
									<div class="row-fluid">
										<div class="span12">
											<!-- BEGIN EXAMPLE TABLE PORTLET-->
											<div class="portlet box blue">
												<div class="portlet-title">
													<div class="caption"><i class="icon-globe"></i>LIST OF ADDED RESEARCH IN PROGRESS</div>
												</div>
												<div class="portlet-body">
													<table class="table table-striped table-bordered table-hover table-full-width" id="table11">
														<thead>
															<tr>
																<th style="width:5%;">#</th>
																<th>RESEARCH</th>																
																<th style="width:25%;">STATUS</th>
																<th style="width:15%;text-align: center;">ACTION</th>
															</tr>
														</thead>
														<tbody id='tbrow11'>
														</tbody>	
													</table>
												</div>
											</div>
											<!-- END EXAMPLE TABLE PORTLET-->
										</div>					
									</div>
								</form>								
								<!-- END FORM--> 
							</div>
						</div>
						<!-- END SAMPLE FORM PORTLET-->
					</div>
					<!-- END PAGE 11 -->

					<!-- PAGE 12 -->
					<div class="span11" id="tab12">
						<!-- BEGIN SAMPLE FORM PORTLET-->   
						<div class="portlet box blue">
							<div class="portlet-title">
								<div class="caption"><i class="icon-globe"></i> FELLOWSHIP AWARDS</div>
							</div>
							<div class="portlet-body form">
								<!-- BEGIN FORM-->
								<form id="frmobj12" class="horizontal-form">					
									<input type="hidden" id="fellowshipid" name="fellowshipid" value="0">
									<!--/row-->
									<div class="row-fluid">
										<div class="span12">
											<div class="control-group">
												<label class="control-label" >FELLOWSHIP</label>
												<div class="controls">
													<input type="text" name="fellowship" id="fellowship" class="m-wrap span12">
												</div>
											</div>
										</div>		
									</div>
									<!--/row-->									
									<div class="row-fluid">
										<div class="span6">
											<div class="control-group">
												<label class="control-label" >CATEGORY</label>
												<div class="controls">
													<select class="m-wrap span12" name="fellowshipcategory" id="fellowshipcategory">
														<option value="International">International</option>
														<option value="National">National</option>
													</select>
												</div>
											</div>
										</div>
									</div>
									<!--/row-->
									<!--/row-->
									<div class="row-fluid">
										<div class="span12">
											<div class="control-group">
												<label class="control-label" >ADDITIONAL INFORMATION (if any)</label>
												<div class="controls">
													<input type="text" name="fellowshipinfo" id="fellowshipinfo" class="m-wrap span12">
												</div>
											</div>
										</div>		
									</div>
									<!--/row-->											
									<div style="padding-bottom: 10px;">
										<button type="button" class="btn green" id="btnpage12"><i class="icon-save"></i> Add Record</button>	
										<button type="button" class="btn black" id="btnreset12"><i class="icon-asterisk"></i> Reset Entry</button>	
									</div>
									<!-- LIST OF ALL CAPTURED RECORDS -->
									<div class="row-fluid">
										<div class="span12">
											<!-- BEGIN EXAMPLE TABLE PORTLET-->
											<div class="portlet box blue">
												<div class="portlet-title">
													<div class="caption"><i class="icon-globe"></i>LIST OF ADDED FELLOWSHIP(S)</div>
												</div>
												<div class="portlet-body">
													<table class="table table-striped table-bordered table-hover table-full-width" id="table12">
														<thead>
															<tr>
																<th style="width:5%;">#</th>
																<th>FELLOWSHIP</th>																
																<th style="width:25%;">CATEGORY</th>
																<th style="width:15%;text-align: center;">ACTION</th>
															</tr>
														</thead>
														<tbody id='tbrow12'>
														</tbody>	
													</table>
												</div>
											</div>
											<!-- END EXAMPLE TABLE PORTLET-->
										</div>					
									</div>
								</form>								
								<!-- END FORM--> 
							</div>
						</div>
						<!-- END SAMPLE FORM PORTLET-->
					</div>
					<!-- END PAGE 12 -->

					<!-- PAGE 13 -->
					<div class="span11" id="tab13">
						<!-- BEGIN SAMPLE FORM PORTLET-->   
						<div class="portlet box blue">
							<div class="portlet-title">
								<div class="caption"><i class="icon-globe"></i> RESEARCH GRANTS AND OTHER GRANTS</div>
							</div>
							<div class="portlet-body form">
								<!-- BEGIN FORM-->
								<form id="frmobj13" class="horizontal-form">					
									<input type="hidden" id="grantid" name="grantid" value="0">
									<!--/row-->
									<div class="row-fluid">
										<div class="span12">
											<div class="control-group">
												<label class="control-label" >GRANT</label>
												<div class="controls">
													<input type="text" name="grant" id="grant" class="m-wrap span12">
												</div>
											</div>
										</div>		
									</div>
									<!--/row-->									
									<div class="row-fluid">
										<div class="span6">
											<div class="control-group">
												<label class="control-label" >CATEGORY</label>
												<div class="controls">
													<select class="m-wrap span12" name="grantcategory" id="grantcategory">
														<option value="National">National</option>
														<option value="International">International</option>
													</select>
												</div>
											</div>
										</div>
										<div class="span6">
											<div class="control-group">
												<label class="control-label" >AMOUNT</label>
												<div class="controls">
													<input type="text" name="grantamount" id="grantamount" class="m-wrap span8">
												</div>
											</div>
										</div>	
									</div>
									<!--/row-->
									<!--/row-->
									<div class="row-fluid">
										<div class="span12">
											<div class="control-group">
												<label class="control-label" >ADDITIONAL INFORMATION (if any)</label>
												<div class="controls">
													<input type="text" name="grantinfo" id="grantinfo" class="m-wrap span12">
												</div>
											</div>
										</div>		
									</div>
									<!--/row-->											
									<div style="padding-bottom: 10px;">
										<button type="button" class="btn green" id="btnpage13"><i class="icon-save"></i> Add Record</button>	
										<button type="button" class="btn black" id="btnreset13"><i class="icon-asterisk"></i> Reset Entry</button>	
									</div>
									<!-- LIST OF ALL CAPTURED RECORDS -->
									<div class="row-fluid">
										<div class="span12">
											<!-- BEGIN EXAMPLE TABLE PORTLET-->
											<div class="portlet box blue">
												<div class="portlet-title">
													<div class="caption"><i class="icon-globe"></i>LIST OF ADDED GRANT(S)</div>
												</div>
												<div class="portlet-body">
													<table class="table table-striped table-bordered table-hover table-full-width" id="table13">
														<thead>
															<tr>
																<th style="width:5%;">#</th>
																<th>GRANT</th>																
																<th style="width:15%;">CATEGORY</th>
																<th style="width:15%;">AMOUNT</th>
																<th style="width:15%;text-align: center;">ACTION</th>
															</tr>
														</thead>
														<tbody id='tbrow13'>
														</tbody>	
													</table>
												</div>
											</div>
											<!-- END EXAMPLE TABLE PORTLET-->
										</div>					
									</div>
								</form>								
								<!-- END FORM--> 
							</div>
						</div>
						<!-- END SAMPLE FORM PORTLET-->
					</div>
					<!-- END PAGE 13 -->

					<!-- PAGE 14 -->
					<div class="span11" id="tab14">
						<!-- BEGIN SAMPLE FORM PORTLET-->   
						<div class="portlet box blue">
							<div class="portlet-title">
								<div class="caption"><i class="icon-globe"></i> PUBLICATIONS (THESIS/DESSERTATIONS)</div>
							</div>
							<div class="portlet-body form">
								<!-- BEGIN FORM-->
								<form id="frmobj14" class="horizontal-form">					
									<input type="hidden" id="thesisid" name="thesisid" value="0">
									<!--/row-->
									<div class="row-fluid">
										<div class="span12">
											<div class="control-group">
												<label class="control-label" >TITLE</label>
												<div class="controls">
													<input type="text" name="thesistitlte" id="thesistitlte" class="m-wrap span12">
												</div>
											</div>
										</div>		
									</div>
									<!--/row-->									
									<div class="row-fluid">
										<div class="span6">
											<div class="control-group">
												<label class="control-label">ACADEMIC PROGRAMME</label>
												<div class="controls">
													<select class="m-wrap span12" name="thesisprogramme" id="thesisprogramme">
														<option value="PhD">PhD</option>
														<option value="MPhil">MPhil</option>
														<option value="Masters">Masters</option>
														<option value="BSC/BTech">BSC/BTech</option>
														<option value="PGD">PGD</option>
														<option value="HND">HND</option>
														<option value="NCE">NCE</option>
														<option value="ND">ND</option>
													</select>
												</div>
											</div>
										</div>
										<div class="span6">
											<div class="control-group">
												<label class="control-label" >YEAR</label>
												<div class="controls">
													<select class="m-wrap span12" name="thesisyear" id="thesisyear">
														<?php for($yr=1970; $yr<=2025; $yr++){ ?>
															<option value="<?= $yr ?>"><?= $yr ?></option>
														<?php } ?>
													</select>
												</div>
											</div>
										</div>	
									</div>
									<!--/row-->
									<!--/row-->
									<div class="row-fluid">
										<div class="span12">
											<div class="control-group">
												<label class="control-label" >INSTITUTION</label>
												<div class="controls">
													<input type="text" name="thesisinstitution" id="thesisinstitution" class="m-wrap span12">
												</div>
											</div>
										</div>		
									</div>
									<!--/row-->											
									<div style="padding-bottom: 10px;">
										<button type="button" class="btn green" id="btnpage14"><i class="icon-save"></i> Add Record</button>	
										<button type="button" class="btn black" id="btnreset14"><i class="icon-asterisk"></i> Reset Entry</button>	
									</div>
									<!-- LIST OF ALL CAPTURED RECORDS -->
									<div class="row-fluid">
										<div class="span12">
											<!-- BEGIN EXAMPLE TABLE PORTLET-->
											<div class="portlet box blue">
												<div class="portlet-title">
													<div class="caption"><i class="icon-globe"></i>LIST OF ADDED THESIS</div>
												</div>
												<div class="portlet-body">
													<table class="table table-striped table-bordered table-hover table-full-width" id="table14">
														<thead>
															<tr>
																<th style="width:5%;">#</th>
																<th>TITLE</th>																
																<th style="width:15%;">PROGRAMME</th>
																<th style="width:15%; text-align: center;">YEAR</th>
																<th style="width:15%;text-align: center;">ACTION</th>
															</tr>
														</thead>
														<tbody id='tbrow14'>
														</tbody>	
													</table>
												</div>
											</div>
											<!-- END EXAMPLE TABLE PORTLET-->
										</div>					
									</div>
								</form>								
								<!-- END FORM--> 
							</div>
						</div>
						<!-- END SAMPLE FORM PORTLET-->
					</div>
					<!-- END PAGE 14 -->

					<!-- PAGE 15 -->
					<div class="span11" id="tab15">
						<!-- BEGIN SAMPLE FORM PORTLET-->   
						<div class="portlet box blue">
							<div class="portlet-title">
								<div class="caption"><i class="icon-globe"></i> PUBLICATIONS: BOOKS (PEER-REVIEWED)</div>
							</div>
							<div class="portlet-body form">
								<!-- BEGIN FORM-->
								<form id="frmobj15" class="horizontal-form">					
									<input type="hidden" id="bookid" name="bookid" value="0">
									<!--/row-->
									<div class="row-fluid">
										<div class="span12">
											<div class="control-group">
												<label class="control-label" >TITLE</label>
												<div class="controls">
													<input type="text" name="booktitlte" id="booktitlte" class="m-wrap span12">
												</div>
											</div>
										</div>		
									</div>
									<!--/row-->									
									<div class="row-fluid">
										<div class="span4">
											<div class="control-group">
												<label class="control-label">AUTHORSHIP</label>
												<div class="controls">
													<select class="m-wrap span12" name="bookauthorship" id="bookauthorship">
														<option value="Authored">Authored</option>
														<option value="Edited">Edited</option>
													</select>
												</div>
											</div>
										</div>
										<div class="span4">
											<div class="control-group">
												<label class="control-label" >Contribution (%)</label>
												<div class="controls">
													<input type="text" name="bookcontribution" id="bookcontribution" class="m-wrap" style="text-align: center;">
												</div>
											</div>
										</div>	
									</div>
									<!--/row-->
									<div style="padding-bottom: 10px;">
										<button type="button" class="btn green" id="btnpage15"><i class="icon-save"></i> Add Record</button>	
										<button type="button" class="btn black" id="btnreset15"><i class="icon-asterisk"></i> Reset Entry</button>	
									</div>
									<!-- LIST OF ALL CAPTURED RECORDS -->
									<div class="row-fluid">
										<div class="span12">
											<!-- BEGIN EXAMPLE TABLE PORTLET-->
											<div class="portlet box blue">
												<div class="portlet-title">
													<div class="caption"><i class="icon-globe"></i>LIST OF ADDED BOOKS</div>
												</div>
												<div class="portlet-body">
													<table class="table table-striped table-bordered table-hover table-full-width" id="table15">
														<thead>
															<tr>
																<th style="width:5%;">#</th>
																<th>TITLE</th>																
																<th style="width:15%;">AUTHORSHIP</th>
																<th style="width:15%; text-align: center;">CONTRIBUTION</th>
																<th style="width:15%;text-align: center;">ACTION</th>
															</tr>
														</thead>
														<tbody id='tbrow15'>
														</tbody>	
													</table>
												</div>
											</div>
											<!-- END EXAMPLE TABLE PORTLET-->
										</div>					
									</div>
								</form>								
								<!-- END FORM--> 
							</div>
						</div>
						<!-- END SAMPLE FORM PORTLET-->
					</div>
					<!-- END PAGE 15 -->

					<!-- PAGE 16 -->
					<div class="span11" id="tab16">
						<!-- BEGIN SAMPLE FORM PORTLET-->   
						<div class="portlet box blue">
							<div class="portlet-title">
								<div class="caption"><i class="icon-globe"></i> PUBLICATIONS: JOURNAL ARTICLES</div>
							</div>
							<div class="portlet-body form">
								<!-- BEGIN FORM-->
								<form id="frmobj16" class="horizontal-form">					
									<input type="hidden" id="articleid" name="articleid" value="0">
									<!--/row-->
									<div class="row-fluid">
										<div class="span12">
											<div class="control-group">
												<label class="control-label" >JOURNAL TITLE</label>
												<div class="controls">
													<input type="text" name="artitletitlte" id="artitletitlte" class="m-wrap span12">
												</div>
											</div>
										</div>		
									</div>
									<!--/row-->									
									<!--/row-->
									<div class="row-fluid">
										<div class="span12">
											<div class="control-group">
												<label class="control-label" >JOURNAL DESCRIPTION</label>
												<div class="controls">
													<input type="text" name="artitledescription" id="artitledescription" class="m-wrap span12">
												</div>
											</div>
										</div>		
									</div>
									<!--/row-->									
									<div class="row-fluid">
										<div class="span5">
											<div class="control-group">
												<label class="control-label">AUTHORSHIP</label>
												<div class="controls">
													<select class="m-wrap span12" name="articleauthorship" id="articleauthorship">
														<option value="Single-Authorship">Single-Authorship</option>
														<option value="Co-Authorship">Co-Authorship</option>
													</select>
												</div>
											</div>
										</div>
										<div class="span3">
											<div class="control-group">
												<label class="control-label" >YEAR</label>
												<div class="controls">
													<select class="m-wrap span12" name="articleyear" id="articleyear">
														<?php for($yr=1970; $yr<=2025; $yr++){ ?>
															<option value="<?= $yr ?>"><?= $yr ?></option>
														<?php } ?>
													</select>
												</div>
											</div>
										</div>									
										<div class="span4">
											<div class="control-group">
												<label class="control-label" >Contribution (%)</label>
												<div class="controls">
													<input type="text" name="articlecontribution" id="articlecontribution" class="m-wrap" style="text-align: center;">
												</div>
											</div>
										</div>
		
									</div>
									<!--/row-->
									<div style="padding-bottom: 10px;">
										<button type="button" class="btn green" id="btnpage16"><i class="icon-save"></i> Add Record</button>	
										<button type="button" class="btn black" id="btnreset16"><i class="icon-asterisk"></i> Reset Entry</button>	
									</div>
									<!-- LIST OF ALL CAPTURED RECORDS -->
									<div class="row-fluid">
										<div class="span12">
											<!-- BEGIN EXAMPLE TABLE PORTLET-->
											<div class="portlet box blue">
												<div class="portlet-title">
													<div class="caption"><i class="icon-globe"></i>LIST OF ADDED JOURNAL ARTICLES</div>
												</div>
												<div class="portlet-body">
													<table class="table table-striped table-bordered table-hover table-full-width" id="table16">
														<thead>
															<tr>
																<th style="width:5%;">#</th>
																<th>TITLE</th>															
																<th style="width:15%;">AUTHORSHIP</th>
																<th style="width:10%; text-align: center;">YEAR</th>
																<th style="width:15%; text-align: center;">CONTRIBUTION</th>
																<th style="width:15%;text-align: center;">ACTION</th>
															</tr>
														</thead>
														<tbody id='tbrow16'>
														</tbody>	
													</table>
												</div>
											</div>
											<!-- END EXAMPLE TABLE PORTLET-->
										</div>					
									</div>
								</form>								
								<!-- END FORM--> 
							</div>
						</div>
						<!-- END SAMPLE FORM PORTLET-->
					</div>
					<!-- END PAGE 16 -->

					<!-- PAGE 17 -->
					<div class="span11" id="tab17">
						<!-- BEGIN SAMPLE FORM PORTLET-->   
						<div class="portlet box blue">
							<div class="portlet-title">
								<div class="caption"><i class="icon-globe"></i> PUBLICATIONS: PAPERS ALREADY ACCEPTED FOR PUBLICATIONS (IN THE LAST 3 YEARS)</div>
							</div>
							<div class="portlet-body form">
								<!-- BEGIN FORM-->
								<form id="frmobj17" class="horizontal-form">					
									<input type="hidden" id="paperid" name="paperid" value="0">
									<!--/row-->
									<div class="row-fluid">
										<div class="span12">
											<div class="control-group">
												<label class="control-label" >TITLE</label>
												<div class="controls">
													<input type="text" name="papertitle" id="papertitle" class="m-wrap span12">
												</div>
											</div>
										</div>		
									</div>
									<!--/row-->									
									<!--/row-->
									<div class="row-fluid">
										<div class="span5">
											<div class="control-group">
												<label class="control-label">AUTHORSHIP</label>
												<div class="controls">
													<select class="m-wrap span12" name="paperauthorship" id="paperauthorship">
														<option value="Single-Authorship">Single-Authorship</option>
														<option value="Co-Authorship">Co-Authorship</option>
													</select>
												</div>
											</div>
										</div>
										<div class="span2">
											<div class="control-group">
												<label class="control-label" >YEAR</label>
												<div class="controls">
													<select class="m-wrap span12" name="paperyear" id="paperyear">
														<?php for($yr=2022; $yr<=2025; $yr++){ ?>
															<option value="<?= $yr ?>"><?= $yr ?></option>
														<?php } ?>
													</select>
												</div>
											</div>
										</div>													
										<div class="span4">
											<div class="control-group">
												<label class="control-label" >Contribution (%)</label>
												<div class="controls">
													<input type="text" name="papercontribution" id="papercontribution" class="m-wrap" style="text-align: center;">
												</div>
											</div>
										</div>
									</div>
									<!--/row-->
									<div style="padding-bottom: 10px;">
										<button type="button" class="btn green" id="btnpage17"><i class="icon-save"></i> Add Record</button>	
										<button type="button" class="btn black" id="btnreset17"><i class="icon-asterisk"></i> Reset Entry</button>	
									</div>
									<!-- LIST OF ALL CAPTURED RECORDS -->
									<div class="row-fluid">
										<div class="span12">
											<!-- BEGIN EXAMPLE TABLE PORTLET-->
											<div class="portlet box blue">
												<div class="portlet-title">
													<div class="caption"><i class="icon-globe"></i>LIST OF ADDED PAPERS</div>
												</div>
												<div class="portlet-body">
													<table class="table table-striped table-bordered table-hover table-full-width" id="table17">
														<thead>
															<tr>
																<th style="width:5%;">#</th>
																<th>TITLE</th>																
																<th style="width:15%;">AUTHORSHIP</th>
																<th style="width:10%; text-align: center;">YEAR</th>
																<th style="width:15%; text-align: center;">CONTRIBUTION</th>
																<th style="width:15%;text-align: center;">ACTION</th>
															</tr>
														</thead>
														<tbody id='tbrow17'>
														</tbody>	
													</table>
												</div>
											</div>
											<!-- END EXAMPLE TABLE PORTLET-->
										</div>					
									</div>
								</form>								
								<!-- END FORM--> 
							</div>
						</div>
						<!-- END SAMPLE FORM PORTLET-->
					</div>
					<!-- END PAGE 17 -->

					<!-- PAGE 18 -->
					<div class="span11" id="tab18">
						<!-- BEGIN SAMPLE FORM PORTLET-->   
						<div class="portlet box blue">
							<div class="portlet-title">
								<div class="caption"><i class="icon-globe"></i> PUBLICATIONS: CONFERENCE PROCEEDINGS</div>
							</div>
							<div class="portlet-body form">
								<!-- BEGIN FORM-->
								<form id="frmobj18" class="horizontal-form">					
									<input type="hidden" id="conferenceid" name="conferenceid" value="0">
									<!--/row-->
									<div class="row-fluid">
										<div class="span12">
											<div class="control-group">
												<label class="control-label" >CONFERENCE PROCEEDING</label>
												<div class="controls">
													<input type="text" name="conferenceproceeding" id="conferenceproceeding" class="m-wrap span12">
												</div>
											</div>
										</div>		
									</div>
									<!--/row-->									
									<!--/row-->									
									<div class="row-fluid">
										<div class="span3">
											<div class="control-group">
												<label class="control-label" >YEAR</label>
												<div class="controls">
													<select class="m-wrap span12" name="confyear" id="confyear">
														<?php for($yr=1970; $yr<=2025; $yr++){ ?>
															<option value="<?= $yr ?>"><?= $yr ?></option>
														<?php } ?>
													</select>
												</div>
											</div>
										</div>
									</div>
									<div style="padding-bottom: 10px;">
										<button type="button" class="btn green" id="btnpage18"><i class="icon-save"></i> Add Record</button>	
										<button type="button" class="btn black" id="btnreset18"><i class="icon-asterisk"></i> Reset Entry</button>	
									</div>
									<!-- LIST OF ALL CAPTURED RECORDS -->
									<div class="row-fluid">
										<div class="span12">
											<!-- BEGIN EXAMPLE TABLE PORTLET-->
											<div class="portlet box blue">
												<div class="portlet-title">
													<div class="caption"><i class="icon-globe"></i>LIST OF ADDED CONFERENCE PROCEEDINGS</div>
												</div>
												<div class="portlet-body">
													<table class="table table-striped table-bordered table-hover table-full-width" id="table18">
														<thead>
															<tr>
																<th style="width:5%;">#</th>
																<th>CONFERENCE PROCEEDING</th>																
																<th style="width:10%; text-align: center;">YEAR</th>
																<th style="width:15%;text-align: center;">ACTION</th>
															</tr>
														</thead>
														<tbody id='tbrow18'>
														</tbody>	
													</table>
												</div>
											</div>
											<!-- END EXAMPLE TABLE PORTLET-->
										</div>					
									</div>
								</form>								
								<!-- END FORM--> 
							</div>
						</div>
						<!-- END SAMPLE FORM PORTLET-->
					</div>
					<!-- END PAGE 18 -->

					<!-- PAGE 19 -->
					<div class="span11" id="tab19">
						<!-- BEGIN SAMPLE FORM PORTLET-->   
						<div class="portlet box blue">
							<div class="portlet-title">
								<div class="caption"><i class="icon-globe"></i> PUBLICATIONS: MONOGRAPHS/TECHNICAL REPORTS</div>
							</div>
							<div class="portlet-body form">
								<!-- BEGIN FORM-->
								<form id="frmobj19" class="horizontal-form">					
									<input type="hidden" id="monographid" name="monographid" value="0">
									<!--/row-->
									<div class="row-fluid">
										<div class="span12">
											<div class="control-group">
												<label class="control-label" >MONOGRAPHS/TECHNICAL PAPER</label>
												<div class="controls">
													<input type="text" name="monograph" id="monograph" class="m-wrap span12">
												</div>
											</div>
										</div>		
									</div>
									<!--/row-->									
									<!--/row-->									
									<div class="row-fluid">
										<div class="span3">
											<div class="control-group">
												<label class="control-label" >YEAR</label>
												<div class="controls">
													<select class="m-wrap span12" name="monoyear" id="monoyear">
														<?php for($yr=1970; $yr<=2025; $yr++){ ?>
															<option value="<?= $yr ?>"><?= $yr ?></option>
														<?php } ?>
													</select>
												</div>
											</div>
										</div>
									</div>
									<!--/row-->
									<div style="padding-bottom: 10px;">
										<button type="button" class="btn green" id="btnpage19"><i class="icon-save"></i> Add Record</button>	
										<button type="button" class="btn black" id="btnreset19"><i class="icon-asterisk"></i> Reset Entry</button>	
									</div>
									<!-- LIST OF ALL CAPTURED RECORDS -->
									<div class="row-fluid">
										<div class="span12">
											<!-- BEGIN EXAMPLE TABLE PORTLET-->
											<div class="portlet box blue">
												<div class="portlet-title">
													<div class="caption"><i class="icon-globe"></i>LIST OF ADDED MONOGRAPHS/TECHNICAL REPORTS</div>
												</div>
												<div class="portlet-body">
													<table class="table table-striped table-bordered table-hover table-full-width" id="table18">
														<thead>
															<tr>
																<th style="width:5%;">#</th>
																<th>MONOGRAPHS/TECHNICAL PAPER</th>																
																<th style="width:15%; text-align: center;">YEAR</th>
																<th style="width:15%;text-align: center;">ACTION</th>
															</tr>
														</thead>
														<tbody id='tbrow19'>
														</tbody>	
													</table>
												</div>
											</div>
											<!-- END EXAMPLE TABLE PORTLET-->
										</div>					
									</div>
								</form>								
								<!-- END FORM--> 
							</div>
						</div>
						<!-- END SAMPLE FORM PORTLET-->
					</div>
					<!-- END PAGE 19 -->

					<!-- PAGE 20 -->
					<div class="span11" id="tab20">
						<!-- BEGIN SAMPLE FORM PORTLET-->   
						<div class="portlet box blue">
							<div class="portlet-title">
								<div class="caption"><i class="icon-globe"></i> CONFERENCE(S) ATTENDED WITH DATES/OR PAPERS PRESENTED</div>
							</div>
							<div class="portlet-body form">
								<!-- BEGIN FORM-->
								<form id="frmobj20" class="horizontal-form">					
									<input type="hidden" id="attendconfid" name="attendconfid" value="0">
									<!--/row-->
									<div class="row-fluid">
										<div class="span12">
											<div class="control-group">
												<label class="control-label" >CONFERENCE</label>
												<div class="controls">
													<input type="text" name="conferenceattended" id="conferenceattended" class="m-wrap span12">
												</div>
											</div>
										</div>		
									</div>
									<!--/row-->									
									<!--/row-->									
									<div class="row-fluid">
										<div class="span3">
											<div class="control-group">
												<label class="control-label" >DATE</label>
												<div class="controls">
													<input type="text" name="conferencedate" id="conferencedate" class="m-wrap">
												</div>
											</div>
										</div>
									</div>
									<!--/row-->
									<div class="row-fluid">
										<div class="span12">
											<div class="control-group">
												<label class="control-label" >PAPER PRESENTED (if any)</label>
												<div class="controls">
													<input type="text" name="conferencepaper" id="conferencepaper" class="m-wrap span12">
												</div>
											</div>
										</div>		
									</div>
									<!--/row-->		

									<div style="padding-bottom: 10px;">
										<button type="button" class="btn green" id="btnpage20"><i class="icon-save"></i> Add Record</button>	
										<button type="button" class="btn black" id="btnreset20"><i class="icon-asterisk"></i> Reset Entry</button>	
									</div>
									<!-- LIST OF ALL CAPTURED RECORDS -->
									<div class="row-fluid">
										<div class="span12">
											<!-- BEGIN EXAMPLE TABLE PORTLET-->
											<div class="portlet box blue">
												<div class="portlet-title">
													<div class="caption"><i class="icon-globe"></i>LIST OF ADDED MONOGRAPHS/TECHNICAL REPORTS</div>
												</div>
												<div class="portlet-body">
													<table class="table table-striped table-bordered table-hover table-full-width" id="table20">
														<thead>
															<tr>
																<th style="width:5%;">#</th>
																<th>CONFERENCE</th>																
																<th style="width:15%; text-align: center;">DATE</th>
																<th style="width:15%;text-align: center;">ACTION</th>
															</tr>
														</thead>
														<tbody id='tbrow20'>
														</tbody>	
													</table>
												</div>
											</div>
											<!-- END EXAMPLE TABLE PORTLET-->
										</div>					
									</div>
								</form>								
								<!-- END FORM--> 
							</div>
						</div>
						<!-- END SAMPLE FORM PORTLET-->
					</div>
					<!-- END PAGE 20 -->

					<!-- PAGE 21 -->
					<div class="span11" id="tab21">
						<!-- BEGIN SAMPLE FORM PORTLET-->   
						<div class="portlet box blue">
							<div class="portlet-title">
								<div class="caption"><i class="icon-globe"></i> EXTRA CURRICULAR ACTIVITIES </div>
							</div>
							<div class="portlet-body form">
								<!-- BEGIN FORM-->
								<form id="frmobj21" class="horizontal-form">					
									<input type="hidden" id="extraid" name="extraid" value="0">
									<!--/row-->
									<div class="row-fluid">
										<div class="span12">
											<div class="control-group">
												<label class="control-label" >EXTRA CURRICULAR ACTIVITY</label>
												<div class="controls">
													<input type="text" name="extracurricular" id="extracurricular" class="m-wrap span12">
												</div>
											</div>
										</div>		
									</div>
									<!--/row-->									
									<!--/row-->									
									<div class="row-fluid">
										<div class="span3">
											<div class="control-group">
												<label class="control-label" >LOCATION</label>
												<div class="controls">
													<select class="m-wrap span12" name="extrawhere" id="extrawhere">
														<option value="Within University">Within University</option>
														<option value="Outside University">Outside University</option>
													</select>
												</div>
											</div>
										</div>
									</div>
									<!--/row-->
									<div style="padding-bottom: 10px;">
										<button type="button" class="btn green" id="btnpage21"><i class="icon-save"></i> Add Record</button>	
										<button type="button" class="btn black" id="btnreset21"><i class="icon-asterisk"></i> Reset Entry</button>	
									</div>
									<!-- LIST OF ALL CAPTURED RECORDS -->
									<div class="row-fluid">
										<div class="span12">
											<!-- BEGIN EXAMPLE TABLE PORTLET-->
											<div class="portlet box blue">
												<div class="portlet-title">
													<div class="caption"><i class="icon-globe"></i>LIST OF ADDED EXTRA CURRICULA ACTIVITIES</div>
												</div>
												<div class="portlet-body">
													<table class="table table-striped table-bordered table-hover table-full-width" id="table21">
														<thead>
															<tr>
																<th style="width:5%;">#</th>
																<th>EXTRA CURRICULA ACTIVITIES</th>																
																<th style="width:15%;">LOCATION</th>
																<th style="width:15%;text-align: center;">ACTION</th>
															</tr>
														</thead>
														<tbody id='tbrow21'>
														</tbody>	
													</table>
												</div>
											</div>
											<!-- END EXAMPLE TABLE PORTLET-->
										</div>					
									</div>
								</form>								
								<!-- END FORM--> 
							</div>
						</div>
						<!-- END SAMPLE FORM PORTLET-->
					</div>
					<!-- END PAGE 21 -->

					<!-- PAGE 22 -->
					<div class="span11" id="tab22">
						<!-- BEGIN SAMPLE FORM PORTLET-->   
						<div class="portlet box blue">
							<div class="portlet-title">
								<div class="caption"><i class="icon-globe"></i> NAMES AND ADDRESSES OF THREE(3) REFEREES</div>
							</div>
							<div class="portlet-body form">
								<!-- BEGIN FORM-->
								<form id="frmobj22" class="horizontal-form">	
									<input type="hidden" id="refereeid" name="refereeid" value="0">	
									<input type="hidden" id="refereecnt" name="refereecnt" value="0">			
									<!--/row-->
									<div class="row-fluid">
										<div class="span6">
											<div class="control-group">
												<label class="control-label" >NAME</label>
												<div class="controls">
													<input type="text" name="refereename" id="refereename" class="m-wrap span12">
												</div>
											</div>
										</div>	
										<div class="span3">
											<div class="control-group">
												<label class="control-label" >GMS NUMBER</label>
												<div class="controls">
													<input type="text" name="refereegsmno" id="refereegsmno" class="m-wrap span12">
												</div>
											</div>
										</div>
										<div class="span3">
											<div class="control-group">
												<label class="control-label" >EMAIL ADDRESS</label>
												<div class="controls">
													<input type="text" name="refereeemail" id="refereeemail" class="m-wrap span12">
												</div>
											</div>
										</div>											
									</div>
									<!--/row-->
									<!--/row-->
									<div class="row-fluid">
										<div class="span12">
											<div class="control-group">
												<label class="control-label" >CONTACT ADDRESS</label>
												<div class="controls">
													<input type="text" name="refereecontactaddress" id="refereecontactaddress" class="m-wrap span12">
												</div>
											</div>
										</div>		
									</div>
									<!--/row-->									
									<div style="padding-bottom: 10px;">
										<button type="button" class="btn green" id="btnpage22"><i class="icon-save"></i> Add Record</button>	
										<button type="button" class="btn black" id="btnreset22"><i class="icon-asterisk"></i> Reset Entry</button>	
									</div>
									<!-- LIST OF ALL MEETINGS -->
									<div class="row-fluid">
										<div class="span12">
											<!-- BEGIN EXAMPLE TABLE PORTLET-->
											<div class="portlet box blue">
												<div class="portlet-title">
													<div class="caption"><i class="icon-globe"></i>LIST OF ADDED REFEREES</div>
												</div>
												<div class="portlet-body">
													<table class="table table-striped table-bordered table-hover table-full-width" id="table22">
														<thead>
															<tr>
																<th style="width:5%;">#</th>														
																<th >REFEREE</th>
																<th style="width:20%;">GSM NUMBER</th>
																<th style="width:20%;">EMAIL</th>
																<th style="width:15%;text-align: center;">ACTION</th>
															</tr>
														</thead>
														<tbody id='tbrow22'>
														</tbody>	
													</table>
												</div>
											</div>
											<!-- END EXAMPLE TABLE PORTLET-->
										</div>					
									</div>
								</form>								
								<!-- END FORM--> 
							</div>
						</div>
						<!-- END SAMPLE FORM PORTLET-->
					</div>
					<!-- END PAGE 22 -->

					<!-- PAGE 23 -->
					<div class="span11" id="tab23">
						<!-- BEGIN SAMPLE FORM PORTLET-->   
						<div class="portlet box blue" class="span5">
							<div class="portlet-title">
								<div class="caption"><i class="icon-globe"></i> PASSPORT AND SIGNATURE</div>
							</div>
							<div class="portlet-body form">
								<!-- BEGIN FORM-->
								<form id="frmobj23" class="horizontal-form">
									<input type="hidden" id="passporttag" name="passporttag" value="0">					
									<!--/row-->
									<div class="row-fluid">
										<div class="span2">
											<!-- BEGIN Portlet PORTLET-->
											<div class="portlet box grey">
												<div class="portlet-title">
													<div class="caption"><i class="icon-reorder"></i>Passport</div>
												</div>
												<div class="portlet-body" style="text-align: center;">
													<img id='imgprvw' style='width:200px; height:200px; border: 1px;' src="<?php echo base_url() . 'assets/img/nopassport.jpg'; ?>" >													
												</div>
											</div>
											<!-- END Portlet PORTLET-->
										</div>
										<div class="span10">
											<div class="control-group">
												<label class="control-label" >Upload Passport</label>
												<div class="controls">
													<input type="file" class="m-wrap span10" name="userfile" id="userfile" accept=".jpg" onchange="showimagepreview(this)">
												</div>
											</div>
										</div>
									</div>
									<!--/row-->
									<!--/row-->
									<div class="row-fluid">
										<div class="span6">
											<div class="control-group">
												<label class="control-label" >SIGNATURE (Type Your name)</label>
												<div class="controls">
													<input type="text" name="namesignature" id="namesignature" value="<?= $surname.' '.$othernames ?>" class="m-wrap span12" >
												</div>
											</div>
										</div>		
									</div>
									<!--/row-->									
									<div style="padding-bottom: 10px;">
										<button type="button" class="btn green" id="btnpage23"><i class="icon-save"></i> Save & Continue</button>	
									</div>
								</form>								
								<!-- END FORM--> 
							</div>
						</div>
						<!-- END SAMPLE FORM PORTLET-->
					</div>
					<!-- END PAGE 23 -->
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