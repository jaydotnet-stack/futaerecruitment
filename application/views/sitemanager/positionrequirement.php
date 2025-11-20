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

        .experience-radio-group {
            display: flex;
            align-items: center;
            gap: 25px;
            /* space between radios */
            padding-left: 20px;
        }

        .experience-radio-group label {
            margin: 0;
            white-space: nowrap;
        }

        #experienceWrapper {
            margin-left: 10px;
        }

        .custom-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: 9999;
            padding-top: 60px;
        }

        .custom-modal-content {
            width: 70%;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 6px;
            max-height: 90vh;
            overflow-y: auto;
        }

        #jssceModal.modal, #ssceModal.modal, #tertiaryModal.modal, #professionalModal.modal, #additionalModal.modal{
            top: 50% !important;
            margin-top: -250px !important;
            /* half modal height */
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
                    <input type="hidden" id="pageref" name="pageref" value="positionrequirement">
                    <input type="hidden" id="applicantcategory" name="applicantcategory" value="<?= $appcategory ?>">
                    <input type="hidden" id="applicantnumber" name="applicantnumber" value="<?= $appformnumber ?>">
                    <!-- TOP BUTTONS -->
                    <div class="span12" style="padding-bottom: 5px;">
                        <span style="padding-right: 10px;"></span>
                        <button type="button" id="btntab1" onclick="tabcontr(1)" class="btn blue start" title="POSITION REQUIREMENT">
                            <span>POSITION REQUIREMENT</span>
                        </button>
                        <span style="padding-right: 5px;"></span>
                        <button type="button" id="btntab2" onclick="tabcontr(2)" class="btn blue start" title="JSSCE" disabled>
                            <span>JSSCE</span>
                        </button>
                        <span style="padding-right: 5px;"></span>
                        <button type="button" id="btntab3" onclick="tabcontr(3)" class="btn blue start" title="SSCE" disabled>
                            <span>SSCE</span>
                        </button>
                        <span style="padding-right: 5px;"></span>
                        <button type="button" id="btntab4" onclick="tabcontr(4)" class="btn blue start" title="TERTIARY" disabled>
                            <span>TERTIARY</span>
                        </button>
                        <span style="padding-right: 5px;"></span>
                        <button type="button" id="btntab5" onclick="tabcontr(5)" class="btn blue start" title="MEMBERSHIP" disabled>
                            <span>PROFEESIONAL QUALIFICATIONS</span>
                        </button>
                        <span style="padding-right: 5px;"></span>
                        <button type="button" id="btntab6" onclick="tabcontr(6)" class="btn blue start" title="ADDITIONAL QUALIFICATIONS" disabled>
                            <span>ADDITIONAL QUALIFICATIONS</span>
                        </button>
                        <hr style="border-top: 3px double #8c8b8b;">
                    </div>
                </div>
                <!-- PAGE 1 -->
                <div class="span11" id="tab1">
                    <!-- BEGIN SAMPLE FORM PORTLET-->
                    <div class="portlet box blue">
                        <div class="portlet-title">
                            <div class="caption"><i class="icon-globe"></i>POSITION REQUIREMENT SETUP</div>
                        </div>
                        <div class="portlet-body form">
                            <!-- BEGIN FORM-->
                            <div class="row-fluid">
                                <div class="span12">
                                    <form id="frmobj1" class="horizontal-form">
                                        <input type='hidden' id='jssce_checked' name='jssce_checked' value=''>
                                        <input type='hidden' id='ssce_checked' name='ssce_checked' value=''>
                                        <input type='hidden' id='ter_checked' name='ter_checked' value=''>
                                        <input type='hidden' id='prof_checked' name='prof_checked' value=''>
                                        <input type='hidden' id='addqua_checked' name='addqua_checked' value=''>
                                        <div class="row-fluid">
                                            <!-- DEPARTMENT CATEGORY DROPDOWN -->
                                            <div class="span3">
                                                <div class="control-group">
                                                    <label class="control-label">DEPARTMENT CATEGORY</label>
                                                    <div class="controls">
                                                        <select class="m-wrap span12" id="deptCategory">
                                                            <option value="">-- Select Category --</option>
                                                            <option value="ACADEMICS">ACADEMICS</option>
                                                            <option value="NON-TEACHING">NON-TEACHING</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="span3" id="academicDiv" style="display:none;">
                                                <div class="control-group">
                                                    <label class="control-label">RECRUITING DEPARTMENT</label>
                                                    <div class="controls">
                                                        <select class="m-wrap span12 " name="departmentac" id="departmentac">
                                                            <option></option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div><!-- NON-TEACHING DEPARTMENT DROPDOWN -->
                                            <div class="span3" id="nonTeachingDiv" style="display:none;">
                                                <div class="control-group">
                                                    <label class="control-label">RECRUITING DEPARTMENT</label>
                                                    <div class="controls">
                                                        <select class="m-wrap span12 " name="departmentnt" id="departmentnt">
                                                            <option></option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="span3">
                                                <div class="control-group">
                                                    <label class="control-label">ADVERTISED POSITION</label>
                                                    <select class="m-wrap span12" name="position" id="position">
                                                        <option value="">Select Position</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="span3">
                                                <div class="control-group">
                                                    <label class="control-label">DOMICILED DEPARTMENT</label>
                                                    <div class="controls">
                                                        <input type="text" name="domicileddepartment" id="domicileddepartment" class="m-wrap span12" readonly=true>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <input type="text" name="positioncode" id="positioncode" class="m-wrap span12" readonly=true>
                                        <div class="portlet box blue">
                                            <div class="portlet-title">
                                                <div class="caption"><i class="icon-globe"></i>WORKING EXPERIENCE</div>
                                            </div>
                                        </div>
                                        <div class="row-fluid">
                                            <!-- Radios placed properly inside -->
                                            <div class="span4">
                                                <div class="control-group">
                                                    <label class="control-label">EXPERIENCE REQUIRED?</label>
                                                    <div class="controls experience-radio-group">
                                                        <label class="radio inline">
                                                            <input type="radio" name="experience_option" id="noexpreq" value="0">
                                                            Not Required
                                                        </label>

                                                        <label class="radio inline">
                                                            <input type="radio" name="experience_option" id="expreq" value="1">
                                                            Required
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="span6">
                                                <div class="control-group" id="experienceWrapper">
                                                    <label class="control-label">EXPERIENCE REQUIREMENT (IN YEARS)</label>
                                                    <div class="controls">
                                                        <input type="number" name="yearsofexperience" id="yearsofexperience"
                                                            class="m-wrap span12" min="0" max="15">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="portlet box blue">
                                            <div class="portlet-title">
                                                <div class="caption"><i class="icon-globe"></i>SALARY STRUCTURE</div>
                                            </div>
                                        </div>
                                        <div class="row-fluid">
                                            <div class="span6">
                                                <div class="control-group">
                                                    <label class="control-label">SALARY GRADE</label>
                                                    <select class="m-wrap span12" name="salarygrade" id="salarygrade">
                                                        <option value="">Select Salary Grade</option>
                                                        <option value="CONTISS">CONTISS</option>
                                                        <option value="CONUASS">CONUASS</option>
                                                        <option value="CONMESS">CONMESS</option>
                                                        <option value="CONTISS/CONHESS">CONTISS/CONHESS</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="span6">
                                                <div class="control-group">
                                                    <label class="control-label">GRADE LEVEL</label>
                                                    <input type="number" name="gradelevel" id="gradelevel" class="m-wrap span12" min="1" max="15">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row-fluid">
                                            <div class="span6">
                                                <div class="control-group">
                                                    <label class="control-label">SALARY RANGE (LOW)</label>
                                                    <!-- <div class="input-prepend">
                                                        <span class="add-on">₦</span> -->
                                                    <input type="text" name="lowrange" id="lowrange" class="m-wrap span12">
                                                    <span id="lowrange-error" style="color:red; font-size:12px; display:none;">LOW must be less than HIGH</span>
                                                    <!-- </div> -->
                                                </div>
                                            </div>
                                            <div class="span6">
                                                <div class="control-group">
                                                    <label class="control-label">SALARY RANGE (HIGH)</label>
                                                    <!-- <div class="input-prepend">
                                                        <span class="add-on">₦</span> -->
                                                    <input type="text" name="highrange" id="highrange" class="m-wrap span12">
                                                    <span id="highrange-error" style="color:red; font-size:12px; display:none;">HIGH must be greater than LOW</span>
                                                    <!-- </div> -->
                                                </div>
                                            </div>
                                        </div>
                                        <div class="portlet box blue">
                                            <div class="portlet-title">
                                                <div class="caption"><i class="icon-globe"></i>ACADEMIC QUALIFICATIONS</div>
                                            </div>
                                        </div>
                                        <div class="row-fluid">
                                            <div class="span6">
                                                <div class="control-group">
                                                    <div class="controls input-with-checkbox">
                                                        <label class="checkbox inline">
                                                            <input type="checkbox" name="jssce" id="jssce" value="">
                                                            <span>JSSCE</span>
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="control-group">
                                                    <div class="controls input-with-checkbox">
                                                        <label class="checkbox inline">
                                                            <input type="checkbox" name="ssce" id="ssce" value="">
                                                            <span>SSCE</span>
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="control-group">
                                                    <div class="controls input-with-checkbox">
                                                        <label class="checkbox inline">
                                                            <input type="checkbox" name="tertiary" id="tertiary" value="">
                                                            <span>TERTIARY</span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="portlet box blue">
                                            <div class="portlet-title">
                                                <div class="caption"><i class="icon-list"></i>PROFESSIONAL QUALIFICATION</div>
                                            </div>
                                        </div>
                                        <div class="row-fluid">
                                            <div class="span6">
                                                <div class="control-group">
                                                    <div class="controls input-with-checkbox">
                                                        <label class="checkbox inline">
                                                            <input type="checkbox" name="profqualification" id="profqualification" value="">
                                                            <span>PROFESSIONAL QUALIFICATION</span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="portlet box blue">
                                            <div class="portlet-title">
                                                <div class="caption"><i class="icon-list"></i>ADDITIONAL REQUIREMENT</div>
                                            </div>
                                        </div>
                                        <div class="row-fluid">
                                            <div class="span6">
                                                <div class="control-group">
                                                    <div class="controls input-with-checkbox">
                                                        <label class="checkbox inline">
                                                            <input type="checkbox" name="addqualification" id="addqualification" value="">
                                                            <span>ADDITIONAL QUALIFICATION</span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <button type="button" class="btn green" id="btnpreqpage"><i class="icon-save"></i> Save & Continue</button>
                                        </div>
                                    </form>
                                </div>
                                <!-- RIGHT PORTLET: REQUIREMENTS -->
                            </div>
                            <!-- END FORM-->
                        </div>
                    </div>
                </div>
                <!-- END PAGE 1 -->
                <!-- PAGE 2 -->
                <div id="jssceModal" class="modal hide fade" tabindex="-1" data-width="760">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">x</button>
                        <h3 id="jssceLabel">JUNIOR SECONDARY SCHOOL CERIFICATE REQUIREMENTS</h3>
                    </div>

                    <div class="modal-body">

                        <!-- BEGIN SAMPLE FORM PORTLET-->
                        <div class="portlet box blue">
                            <div class="portlet-title">
                                <div class="caption"><i class="icon-globe"></i>JUNIOR SECONDARY SCHOOL CERIFICATE</div>
                            </div>
                            <div class="portlet-body form">
                                <!-- BEGIN FORM-->
                                <form id="frmobj2" class="horizontal-form">
                                    <input type="hidden" id="institutionid" name="institutionid" value="0">
                                    <!--/row-->
                                    <div class="row-fluid">
                                        <div class="span6">
                                            <div class="control-group">
                                                <label class="control-label">NO OF SUBJECTS</label>
                                                <div class="controls">
                                                    <select class="m-wrap span12" name="noofsubjects" id="noofsubjects">
                                                        <option value="">Select</option>
                                                        <?php for ($i = 1; $i <= 9; $i++): ?>
                                                            <option value="<?= $i ?>"><?= $i ?></option>
                                                        <?php endfor; ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="span6">
                                            <div class="control-group">
                                                <label class="control-label">NO OF COMPULSORY SUBJECTS</label>
                                                <div class="controls">
                                                    <select class="m-wrap span12" id="noofcompulsorysubjects">
                                                        <option value="">Select</option>
                                                        <?php for ($i = 1; $i <= 9; $i++): ?>
                                                            <option value="<?= $i ?>"><?= $i ?></option>
                                                        <?php endfor; ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row-fluid">
                                        <div id="subjectContainer"></div>
                                    </div>
                                    <div style="padding-bottom: 10px;">
                                        <button type="button" class="btn green" id="btnpage2"><i class="icon-save"></i> Add Record</button>
                                        <button type="button" class="btn black" id="btnreset2"><i class="icon-asterisk"></i> Reset Entry</button>
                                        <!-- New: Button to close the modal after saving or when done -->
                                        <!-- <button type="button" class="btn red" data-dismiss="modal">Close & Uncheck</button> -->

                                    </div>
                                </form>
                                <!-- END FORM-->
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <!-- This is a second close button option -->
                        <button class="btn" data-dismiss="modal" aria-hidden="true">Close</button>
                    </div>
                </div>
                <!-- END SAMPLE FORM PORTLET-->
                <div id="ssceModal" class="modal hide fade" tabindex="-1" data-width="760">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">x</button>
                        <h3 id="ssceLabel">SENIOR SECONDARY SCHOOL CERIFICATE REQUIREMENTS</h3>
                    </div>
                    <!-- PAGE 3 -->
                    <div class="modal-body">
                        <!-- BEGIN SAMPLE FORM PORTLET-->
                        <div class="portlet box blue">
                            <div class="portlet-title">
                                <div class="caption"><i class="icon-globe"></i> SENIOR SECONDARY CERTIFICATE</div>
                            </div>
                            <div class="portlet-body form">
                                <!-- BEGIN FORM-->
                                <form id="frmobj3" class="horizontal-form">
                                    <input type="hidden" id="qualid" name="qualid" value="0">
                                    <!--/row-->
                                    <div class="row-fluid">
                                        <div class="span3">
                                            <div class="control-group">
                                                <label class="control-label">NO. OF SITTINGS</label>
                                                <div class="controls input-with-checkbox">
                                                    <select class="m-wrap span12" name="noofsitting" id="noofsitting">
                                                        <option value=''></option>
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
                                                    <select class="m-wrap span12" name="noofsubject" id="noofsubject">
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
                                                <label class="control-label">COMPULSORY SUBJECT (2)</label>
                                                <div class="controls">
                                                    <select class="m-wrap span12" name="olevelsub1" id="olevelsub1">
                                                    </select>
                                                </div>
                                                <div class="controls">
                                                    <select class="m-wrap span12" name="olevelsub2" id="olevelsub2">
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
                                    <!--/row-->
                                    <div style="padding-bottom: 10px;">
                                        <button type="button" class="btn green" id="btnpage3"><i class="icon-save"></i> Add Record</button>
                                        <button type="button" class="btn black" id="btnreset3"><i class="icon-asterisk"></i> Reset Entry</button>
                                    </div>
                                </form>
                                <!-- END FORM-->
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <!-- This is a second close button option -->
                        <button class="btn" data-dismiss="modal" aria-hidden="true">Close</button>
                    </div>
                </div>

                <!-- END PAGE 3 -->

                <!-- PAGE 4 -->
                <div class="span11" id="tab4">
                    <!-- BEGIN SAMPLE FORM PORTLET-->
                    <div class="portlet box blue">
                        <div class="portlet-title">
                            <div class="caption"><i class="icon-globe"></i> TERTIARY INSTITUTION</div>
                        </div>
                        <div class="portlet-body form">
                            <!-- BEGIN FORM-->
                            <form id="frmobj4" class="horizontal-form">
                                <input type="hidden" id="proqualid" name="proqualid" value="0">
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
                                </div>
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
                                </div>
                                <!--/row-->
                                <div style="padding-bottom: 10px;">
                                    <button type="button" class="btn green" id="btnpage4"><i class="icon-save"></i> Add Record</button>
                                    <button type="button" class="btn black" id="btnreset4"><i class="icon-asterisk"></i> Reset Entry</button>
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
                            <div class="caption"><i class="icon-globe"></i> PROFESSIONAL QUALIFICATIONS</div>
                        </div>
                        <div class="portlet-body form">
                            <!-- BEGIN FORM-->
                            <form id="frmobj5" class="horizontal-form">
                                <!--/row-->
                                <div class="row-fluid">
                                    <div class="span4">
                                        <div class="control-group">
                                            <label class="control-label">CERTIFICATION</label>
                                            <div class="controls input-with-checkbox">
                                                <select class="m-wrap span12" name="certification" id="certification">
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--/row-->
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
                            <div class="caption"><i class="icon-globe"></i> ADDITIONAL REQUIREMENTS</div>
                        </div>
                        <div class="portlet-body form">
                            <!-- BEGIN FORM-->
                            <form id="frmobj6" class="horizontal-form">

                                <input type="hidden" id="workid" name="workid" value="0">
                                <!--/row-->
                                <div class="row-fluid">
                                    <div class="span12">
                                        <div class="control-group">
                                            <div class="controls input-with-checkbox" id="adrequirementContainer"
                                                <!-- Checkboxes will be loaded here dynamically -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div style="padding-bottom: 10px;">
                                    <button type="button" class="btn green" id="btnpage6"><i class="icon-save"></i> Add Record</button>
                                    <button type="button" class="btn black" id="btnreset6"><i class="icon-asterisk"></i> Reset Entry</button>
                                </div>
                            </form>
                            <!-- END FORM-->
                        </div>
                    </div>
                    <!-- END SAMPLE FORM PORTLET-->
                </div>
                <!-- END PAGE 6 -->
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