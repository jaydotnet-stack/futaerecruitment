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
                    <input type="hidden" name="<?= $csrf['name']; ?>" id="<?= $csrf['name']; ?>" value="<?= $csrf['hash']; ?>" />
                    <input type="hidden" id="pageref" name="pageref" value="application">
                    <input type="hidden" id="applicantcategory" name="applicantcategory" value="<?= $appcategory ?>">
                    <input type="hidden" id="applicantnumber" name="applicantnumber" value="<?= $appformnumber ?>">
                    <!-- TOP BUTTONS -->
                    <div class="span12" style="padding-bottom: 5px;">
                        <span style="padding-right: 10px;"></span>
                        <button type="button" id="btntab1" onclick="tabcontr(1)" class="btn blue start" title="ESTABLISHED POSTION SETUP">
                            <span>ESTABLISHED POSTION SETUP</span>
                        </button>
                        <span style="padding-right: 5px;"></span>
                        <button type="button" id="btntab2" onclick="tabcontr(2)" class="btn blue start" title="JSSCE">
                            <span>JSSCE</span>
                        </button>
                        <span style="padding-right: 5px;"></span>
                        <button type="button" id="btntab3" onclick="tabcontr(3)" class="btn blue start" title="SSCE">
                            <span>SSCE</span>
                        </button>
                        <span style="padding-right: 5px;"></span>
                        <button type="button" id="btntab4" onclick="tabcontr(4)" class="btn blue start" title="TERTIARY">
                            <span>TERTIARY</span>
                        </button>
                        <span style="padding-right: 5px;"></span>
                        <button type="button" id="btntab5" onclick="tabcontr(5)" class="btn blue start" title="WORK EXPERIENCE">
                            <span>WORK EXPERIENCE</span>
                        </button>
                        <span style="padding-right: 5px;"></span>
                        <button type="button" id="btntab6" onclick="tabcontr(6)" class="btn blue start" title="MEMBERSHIP">
                            <span>MEMBERSHIP</span>
                        </button>
                        <span style="padding-right: 5px;"></span>
                        <button type="button" id="btntab7" onclick="tabcontr(7)" class="btn blue start" title="ADDITIONAL QUALIFICATIONS">
                            <span>ADDITIONAL QUALIFICATIONS</span>
                        </button>
                        <!-- <span style="padding-right: 5px;"></span>
						<button type="button" id="btntab8" onclick="tabcontr(8)" class="btn blue start" title="PASSPORT AND SIGNATURE">
							<span>PASSPORT</span>
						</button> -->
                        <!-- <span style="padding-right: 5px;"></span>
						<button type="button" id="btntab9" onclick="tabcontr(9)" class="btn blue start" title="OLEVEL">
							<span>OLEVEL</span>
						</button> -->
                        <!-- <span style="padding-right: 80px;"></span>
						<button type="button" id="btnFinal" class="btn red start">
							<span>Finalize Application</span>
						</button>
						<span style="padding-right: 80px;"></span>
						<button type="button" id="btnPrintSlip" class="btn green start">
							<span>Print Application Slip</span>
						</button> -->
                        <hr style="border-top: 3px double #8c8b8b;">
                    </div>
                    <!-- END TOP BUTTONS -->

                    <!-- PAGE 1 -->
                    <div class="span11" id="tab1">
                        <!-- BEGIN SAMPLE FORM PORTLET-->
                        <div class="portlet box blue">
                            <div class="portlet-title">
                                <div class="caption"><i class="icon-globe"></i> ESTABLISHED POSITION SETUP</div>
                            </div>
                            <div class="portlet-body form">
                                <!-- BEGIN FORM-->
                                <form id="frmobj1" class="horizontal-form">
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
                                                <label class="control-label">ADVERTISED POSITION</label>
                                                <select class="m-wrap span12" name="position" id="position">
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <!--/row-->
                                    <div class="row-fluid">
                                        <div class="span6">
                                            <div class="control-group">
                                                <label class="control-label">POSITION CODE</label>
                                                <div class="controls">
                                                    <select class="m-wrap span12" name="postcode" id="postcode">
                                                        <option value=""></option>
                                                        <option value="">EP0001</option>
                                                        <option value="">EP0002</option>
                                                        <option value="">EP0003</option>
                                                        <option value="">EP0004</option>
                                                        <option value="">EP0005</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="span6">
                                            <div class="control-group">
                                                <label class="control-label">OTHER NAMES</label>
                                                <div class="controls">
                                                    <input type="text" name="othernames" id="othernames" value="<?= $othernames ?>" class="m-wrap span12">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--/row-->
                                    <!--/row-->
                                    <div class="row-fluid">
                                        <div class="span3">
                                            <div class="control-group">
                                                <label class="control-label">DOMICILED DEPARTMENT</label>
                                                <div class="controls">
                                                    <input type="text" name="placeofbirth" id="placeofbirth" class="m-wrap span12">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="span3">
                                            <div class="control-group">
                                                <label class="control-label">POSITION CATEGORY</label>
                                                <div class="controls">
                                                    <input type="text" name="radiobuton" id="radiobuton"
                                                        class="m-wrap span12">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="span3">
                                            <div class="control-group">
                                                <label class="control-label">GENDER</label>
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
                                                <label class="control-label">MARITAL STATUS</label>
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
                                                <label class="control-label">SALARY GRADE</label>
                                                <div class="controls" id="nationtag">
                                                    <input type="text" name="nationality" id="nationality" class="m-wrap span12">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="span3">
                                            <div class="control-group">
                                                <label class="control-label">GRADE LEVEL</label>
                                                <div class="controls" id="statetag">
                                                    <input type="text" name="stateoforigin" id="stateoforigin" class="m-wrap span12" list="stateOptions" onblur="getalllgabystate(this.value)">
                                                    <datalist id="stateOptions"></datalist>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="span3">
                                            <div class="control-group">
                                                <label class="control-label">SALARY RANGE LOW</label>
                                                <div class="controls" id="lgatag">
                                                    <input type="text" name="lga" id="lga" class="m-wrap span12" list="lgaOptions">
                                                    <datalist id="lgaOptions"></datalist>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="span3">
                                            <div class="control-group">
                                                <label class="control-label">SALARY RANGE HIGH</label>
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
                                                <label class="control-label">SALARY RANGE LOW</label>
                                                <div class="controls">
                                                    <input type="text" name="gsmnumber" id="gsmnumber" value="<?= $phoneno ?>" class="m-wrap span12" readonly="true">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="span3">
                                            <div class="control-group">
                                                <label class="control-label">SALARY RANGE HIGH</label>
                                                <div class="controls">
                                                    <input type="text" name="emailaddress" id="emailaddress" value="<?= $emailaddress ?>" class="m-wrap span12" readonly="true">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="span3">
                                            <div class="control-group">
                                                <label class="control-label">NUMBER OF CHILDREN</label>
                                                <div class="controls">
                                                    <input type="text" name="numberofchildren" id="numberofchildren" value="0" class="m-wrap span12" style="text-align: center;">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="span3">
                                            <div class="control-group">
                                                <label class="control-label">CHILDREN AGES (Separated by comma)</label>
                                                <div class="controls">
                                                    <input type="text" name="childrenages" id="childrenages" class="m-wrap span12">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--/row-->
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
                                                <label class="control-label">INSTITUTION</label>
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
                                                <label class="control-label">FROM</label>
                                                <div class="controls">
                                                    <select class="m-wrap span12" name="attendyr1" id="attendyr1">
                                                        <?php for ($yr = 1970; $yr <= 2025; $yr++) { ?>
                                                            <option value="<?= $yr ?>"><?= $yr ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="span3">
                                            <div class="control-group">
                                                <label class="control-label">TO</label>
                                                <div class="controls">
                                                    <select class="m-wrap span12" name="attendyr2" id="attendyr2">
                                                        <?php for ($yr = 1970; $yr <= 2025; $yr++) { ?>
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

                                    <!-- LIST OF ALL MEETINGS -->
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
                                                                <th>INSTITUTION</th>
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
                                                <label class="control-label">INSTITUTION</label>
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
                                                <label class="control-label">QUALIFICATION</label>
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
                                                <label class="control-label">QUALIFICATION DESCRIPTION</label>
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
                                                <label class="control-label">CLASS/GRADE</label>
                                                <div class="controls">
                                                    <input type="text" name="classgrade" id="classgrade" class="m-wrap span12">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="span2">
                                            <div class="control-group">
                                                <label class="control-label">YEAR OF AWARD</label>
                                                <div class="controls">
                                                    <select class="m-wrap span12" name="awardyear" id="awardyear">
                                                        <?php for ($yr = 1970; $yr <= 2025; $yr++) { ?>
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

                                    <!-- LIST OF ALL MEETINGS -->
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
                                                                <th>INSTITUTION</th>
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
                                <div class="caption"><i class="icon-globe"></i> PROFEESIONAL QUALIFICATIONS OBTAINED WITH DATES</div>
                            </div>
                            <div class="portlet-body form">
                                <!-- BEGIN FORM-->
                                <form id="frmobj4" class="horizontal-form">
                                    <input type="hidden" id="proqualid" name="proqualid" value="0">
                                    <!--/row-->
                                    <div class="row-fluid">
                                        <div class="span12">
                                            <div class="control-group">
                                                <label class="control-label">AWARDING BODY</label>
                                                <div class="controls">
                                                    <input type="text" name="awardingbody" id="awardingbody" class="m-wrap span12">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--/row-->
                                    <!--/row-->
                                    <div class="row-fluid">
                                        <div class="span8">
                                            <div class="control-group">
                                                <label class="control-label">QUALIFICATION DESCRIPTION</label>
                                                <div class="controls">
                                                    <input type="text" name="awardqualification" id="awardqualification" class="m-wrap span12">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="span4">
                                            <div class="control-group">
                                                <label class="control-label">YEAR OF AWARD</label>
                                                <div class="controls">
                                                    <select class="m-wrap span12" name="yearofaward" id="yearofaward">
                                                        <?php for ($yr = 1970; $yr <= 2025; $yr++) { ?>
                                                            <option value="<?= $yr ?>"><?= $yr ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--/row-->
                                    <div style="padding-bottom: 10px;">
                                        <button type="button" class="btn green" id="btnpage4"><i class="icon-save"></i> Add Record</button>
                                        <button type="button" class="btn black" id="btnreset4"><i class="icon-asterisk"></i> Reset Entry</button>
                                    </div>
                                    <!-- LIST OF ALL MEETINGS -->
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
                                                                <th>AWARDING BODY</th>
                                                                <th style="width:20%;">QUALIFICATION</th>
                                                                <th style="width:8%; text-align: center;">YEAR</th>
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
                                <div class="caption"><i class="icon-globe"></i> PRESENT EMPLOYMENT STATUS AND SALARY (BOTH IN LEVEL AND AMOUNT)</div>
                            </div>
                            <div class="portlet-body form">
                                <!-- BEGIN FORM-->
                                <form id="frmobj5" class="horizontal-form">
                                    <!--/row-->
                                    <div class="row-fluid">
                                        <div class="span12">
                                            <div class="control-group">
                                                <label class="control-label">EMPLOYER</label>
                                                <div class="controls">
                                                    <input type="text" name="employer" id="employer" class="m-wrap span12">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--/row-->
                                    <!--/row-->
                                    <div class="row-fluid">
                                        <div class="span8">
                                            <div class="control-group">
                                                <label class="control-label">STATUS</label>
                                                <div class="controls">
                                                    <input type="text" name="emplstatus" id="emplstatus" class="m-wrap span12">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="span2">
                                            <div class="control-group">
                                                <label class="control-label">GRADE/LEVEL</label>
                                                <div class="controls">
                                                    <input type="text" name="gradelevel" id="gradelevel" class="m-wrap span12">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="span2">
                                            <div class="control-group">
                                                <label class="control-label">AMOUNT</label>
                                                <div class="controls">
                                                    <input type="text" name="salaryamount" id="salaryamount" class="m-wrap span12">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--/row-->
                                    <!--/row-->
                                    <div class="row-fluid">
                                        <div class="span12">
                                            <div class="control-group">
                                                <label class="control-label">RESPONSIBILITIES</label>
                                                <div class="controls">
                                                    <textarea class="m-wrap span12" id="presentresponsibilities" name="presentresponsibilities" rows="5" tabindex="3"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--/row-->


                                    <div style="padding-bottom: 10px;">
                                        <button type="button" class="btn green" id="btnpage5"><i class="icon-save"></i> Save & Continue</button>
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
                                <div class="caption"><i class="icon-globe"></i> STATEMENT OF EXPERIENCE INCLUDING FULL DETAILS OF FORMER AND PRESENT POSTS WITH DATES</div>
                            </div>
                            <div class="portlet-body form">
                                <!-- BEGIN FORM-->
                                <form id="frmobj6" class="horizontal-form">

                                    <input type="hidden" id="workid" name="workid" value="0">
                                    <!--/row-->
                                    <div class="row-fluid">
                                        <div class="span3">
                                            <div class="control-group">
                                                <label class="control-label">FROM</label>
                                                <div class="controls">
                                                    <select class="m-wrap span12" name="workyr1" id="workyr1">
                                                        <?php for ($yr = 1970; $yr <= 2025; $yr++) { ?>
                                                            <option value="<?= $yr ?>"><?= $yr ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="span3">
                                            <div class="control-group">
                                                <label class="control-label">TO</label>
                                                <div class="controls">
                                                    <select class="m-wrap span12" name="workyr2" id="workyr2">
                                                        <option value="TILL DATE">TILL DATE</option>
                                                        <?php for ($yr = 1970; $yr <= 2025; $yr++) { ?>
                                                            <option value="<?= $yr ?>"><?= $yr ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="span6">
                                            <div class="control-group">
                                                <label class="control-label">POST/POSITION</label>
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
                                                <label class="control-label">ORGANISATION</label>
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
                                                    <textarea class="m-wrap span12" id="workresponsibilities" name="workresponsibilities" rows="5" tabindex="3"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div style="padding-bottom: 10px;">
                                        <button type="button" class="btn green" id="btnpage6"><i class="icon-save"></i> Add Record</button>
                                        <button type="button" class="btn black" id="btnreset6"><i class="icon-asterisk"></i> Reset Entry</button>
                                    </div>
                                    <!-- LIST OF ALL MEETINGS -->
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
                                                                <th style="width:10%; text-align: center;">FROM</th>
                                                                <th style="width:10%; text-align: center;">TO</th>
                                                                <th>POST/POSITION</th>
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
                                <div class="caption"><i class="icon-globe"></i> NAMES AND ADDRESSES OF THREE(3) REFEREES</div>
                            </div>
                            <div class="portlet-body form">
                                <!-- BEGIN FORM-->
                                <form id="frmobj7" class="horizontal-form">
                                    <input type="hidden" id="refereeid" name="refereeid" value="0">
                                    <input type="hidden" id="refereecnt" name="refereecnt" value="0">
                                    <!--/row-->
                                    <div class="row-fluid">
                                        <div class="span6">
                                            <div class="control-group">
                                                <label class="control-label">NAME</label>
                                                <div class="controls">
                                                    <input type="text" name="refereename" id="refereename" class="m-wrap span12">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="span3">
                                            <div class="control-group">
                                                <label class="control-label">GMS NUMBER</label>
                                                <div class="controls">
                                                    <input type="text" name="refereegsmno" id="refereegsmno" class="m-wrap span12">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="span3">
                                            <div class="control-group">
                                                <label class="control-label">EMAIL ADDRESS</label>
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
                                                <label class="control-label">CONTACT ADDRESS</label>
                                                <div class="controls">
                                                    <input type="text" name="refereecontactaddress" id="refereecontactaddress" class="m-wrap span12">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--/row-->
                                    <div style="padding-bottom: 10px;">
                                        <button type="button" class="btn green" id="btnpage7"><i class="icon-save"></i> Add Record</button>
                                        <button type="button" class="btn black" id="btnreset7"><i class="icon-asterisk"></i> Reset Entry</button>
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
                                                    <table class="table table-striped table-bordered table-hover table-full-width" id="table7">
                                                        <thead>
                                                            <tr>
                                                                <th style="width:5%;">#</th>
                                                                <th>REFEREE</th>
                                                                <th style="width:20%;">GSM NUMBER</th>
                                                                <th style="width:20%;">EMAIL</th>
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
                        <div class="portlet box blue" class="span5">
                            <div class="portlet-title">
                                <div class="caption"><i class="icon-globe"></i> PASSPORT AND SIGNATURE</div>
                            </div>
                            <div class="portlet-body form">
                                <!-- BEGIN FORM-->
                                <form id="frmobj8" class="horizontal-form">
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
                                                    <img id='imgprvw' style='width:200px; height:200px; border: 1px;' src="<?php echo base_url() . 'assets/img/nopassport.jpg'; ?>">
                                                </div>
                                            </div>
                                            <!-- END Portlet PORTLET-->
                                        </div>
                                        <div class="span10">
                                            <div class="control-group">
                                                <label class="control-label">Upload Passport</label>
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
                                                <label class="control-label">SIGNATURE (Type Your name)</label>
                                                <div class="controls">
                                                    <input type="text" name="namesignature" id="namesignature" value="<?= $surname . ' ' . $othernames ?>" class="m-wrap span12">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--/row-->
                                    <div style="padding-bottom: 10px;">
                                        <button type="button" class="btn green" id="btnpage8"><i class="icon-save"></i> Save & Continue</button>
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
                                <div class="caption"><i class="icon-globe"></i> OLEVEL</div>
                            </div>
                            <div class="portlet-body form">
                                <!-- BEGIN FORM-->
                                <form id="frmobj3" class="horizontal-form">
                                    <input type="hidden" id="olevelid" name="olevelid" value="0">
                                    <!--/row-->
                                    <div class="row-fluid">
                                        <div class="span6">
                                            <div class="control-group">
                                                <label class="control-label">EXAMINATION BODY</label>
                                                <div class="controls">
                                                    <select class="m-wrap span12" name="exambody" id="exambody">
                                                        <option value="First School Leaving Certificate">First School Leaving Certificate</option>
                                                        <option value="Junior Secondary School Certificate (JSSCE)">Junior Secondary School Certificate</option>
                                                        <option value="OLEVEL">SSCE/WASC/NECO/NABTEB/GCE O/L</option>

                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="span6">
                                            <div class="control-group">
                                                <label class="control-label">NUMBER OF SITTINGS</label>
                                                <div class="controls">
                                                    <select class="m-wrap span12" name="sittings" id="sittings">
                                                        <option value="First School Leaving Certificate">First School Leaving Certificate</option>
                                                        <option value="Junior Secondary School Certificate (JSSCE)">Junior Secondary School Certificate</option>
                                                        <option value="OLEVEL">SSCE/WASC/NECO/NABTEB/GCE O/L</option>

                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--/row-->
                                    <div class="row-fluid">
                                        <div class="span4">
                                            <div class="control-group">
                                                <label class="control-label">CLASS/GRADE</label>
                                                <div class="controls">
                                                    <input type="text" name="classgrade" id="classgrade" class="m-wrap span12">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="span2">
                                            <div class="control-group">
                                                <label class="control-label">YEAR OF AWARD</label>
                                                <div class="controls">
                                                    <select class="m-wrap span12" name="awardyear" id="awardyear">
                                                        <?php for ($yr = 1970; $yr <= 2025; $yr++) { ?>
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

                                    <!-- LIST OF ALL MEETINGS -->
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
                                                                <th>INSTITUTION</th>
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
                    <!-- END PAGE 9 -->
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