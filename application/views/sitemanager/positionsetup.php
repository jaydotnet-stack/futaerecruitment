<!DOCTYPE html>
<!--[if IE 8]> <html lang="en" class="ie8"> <![endif]-->
<!--[if IE 9]> <html lang="en" class="ie9"> <![endif]-->
<!--[if !IE]><!-->
<html lang="en"> <!--<![endif]-->
<!-- BEGIN HEAD -->

<head>
    <?= $metacontentauthor ?>
    <?php echo $tbldependeciescss; ?>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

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

        /* Ensure Select2 containers match regular select height */
        .select2-container .select2-selection--single {
            box-sizing: border-box;
        }

        /* Optional: spacing between multiple selects in a row */
        .select-row {
            display: flex;
            align-items: center;
            gap: 15px;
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
                            ADVERTISED POSITIONS SETUP FORM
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
                    <input type="hidden" id="pageref" name="pageref" value="positionsetup">
                    <input type="hidden" id="applicantcategory" name="applicantcategory" value="<?= $appcategory ?>">
                    <input type="hidden" id="applicantnumber" name="applicantnumber" value="<?= $appformnumber ?>">
                    <input type="hidden" id="admincategory" name="admincategory" value="<?= $admincategory ?>">
                    <!-- PAGE 1 -->
                    <div class="span11" id="tab1">
                        <!-- BEGIN SAMPLE FORM PORTLET-->
                        <div class="portlet box blue">
                            <div class="portlet-title">
                                <div class="caption"><i class="icon-globe"></i> ADVERTISED POSITIONS </div>
                            </div>
                            <div class="portlet-body form">
                                <!-- BEGIN FORM-->
                                <form id="saveForm" class="horizontal-form">
                                    <input type="hidden" id="deptpostsid" name="deptpostsid" value="0">
                                    <input type="hidden" id="pageref" name="pageref" value="positionsetup">
                                    <input type="hidden" name="<?= $csrf['name']; ?>" id="<?= $csrf['name']; ?>" value="<?= $csrf['hash']; ?>" />
                                    <div class="row-fluid">
                                        <!--/row-->
                                        <!-- <div class="span2">
                                            <div class="control-group">
                                                <label class="control-label">RECRUITMENT REGIME</label>
                                                <div class="controls">
                                                    <select class="m-wrap span12" name="regime" id="regime">
                                                        <option value="">NONE</option>
                                                        <option value="2025">2025</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div> -->
                                        <!-- <div class="span4">
                                            <div class="control-group">
                                                <label class="control-label">RECRUITING DEPARTMENT (ACADEMICS)</label>
                                                <div class="controls">
                                                    <select class="m-wrap span12" name="departmentac" id="departmentac">
                                                    </select>
                                                </div>
                                            </div>
                                        </div> -->
                                        <!-- <div class="span4">
                                            <div class="control-group">
                                                <label class="control-label">RECRUITING DEPARTMENT (NON-TEACHING)</label>
                                                <div class="controls">
                                                    <select class="m-wrap span12" name="departmentnt" id="departmentnt">
                                                    </select>
                                                </div>
                                            </div>
                                        </div> -->
                                        <!-- <div class="span4">
                                            <div class="control-group">
                                                <label class="control-label">LIST OF AVAILABLE POSITIONS</label>
                                                <div class="controls">
                                                   
                                                    <div class="dropdown" style="position: relative; width: 100%;">
                                                        <button type="button" id="dropdownBtn" class="btn"
                                                            style="width: 100%; text-align: left; border: 1px solid #ccc; background-color: #f9f9f9;"
                                                            onclick="toggleDropdown()">
                                                            Select Positions
                                                        </button>

                                                        
                                                        <div id="positionDropdown"
                                                            style="display: none; position: absolute; width: 100%; max-height: 250px; overflow-y: auto;
                                                                border: 1px solid #ccc; background: #fff; z-index: 10; border-radius: 5px; padding: 8px;">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> -->
                                        <!-- DEPARTMENT CATEGORY DROPDOWN -->
                                        <div class="span4">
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
                                        <!-- ACADEMIC DEPARTMENT DROPDOWN -->
                                        <div class="span4" id="academicDiv" style="display:none;">
                                            <div class="control-group">
                                                <label class="control-label">RECRUITING DEPARTMENT</label>
                                                <div class="controls">
                                                    <select class="m-wrap span12 " name="departmentac" id="departmentac">
                                                        <option></option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div><!-- NON-TEACHING DEPARTMENT DROPDOWN -->
                                        <div class="span4" id="nonTeachingDiv" style="display:none;">
                                            <div class="control-group">
                                                <label class="control-label">RECRUITING DEPARTMENT</label>
                                                <div class="controls">
                                                    <select class="m-wrap span12 " name="departmentnt" id="departmentnt">
                                                        <option></option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- POSITIONS DROPDOWN (unchanged) -->
                                        <div class="span4">
                                            <div class="control-group">
                                                <label class="control-label">LIST OF AVAILABLE POSITIONS</label>
                                                <div class="controls">
                                                    <div class="dropdown" style="position: relative; width: 100%;">
                                                        <button type="button" id="dropdownBtn" class="btn"
                                                            style="width: 100%; text-align: left; border: 1px solid #ccc; background-color: #f9f9f9;"
                                                            onclick="toggleDropdown()">
                                                            Select Positions
                                                        </button>
                                                        <div id="positionDropdown"
                                                            style="display: none; position: absolute; width: 100%; max-height: 250px; overflow-y: auto; border: 1px solid #ccc; background: #fff; z-index: 10; border-radius: 5px; padding: 8px;">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row-fluid">
                                        <div class="span12">
                                            <!-- BEGIN EXAMPLE TABLE PORTLET -->
                                            <div class="portlet box blue">
                                                <div class="portlet-title">
                                                    <div class="caption"><i class="icon-globe"></i>LIST OF SELECTED POSITION(S)</div>
                                                </div>
                                                <div class="portlet-body">
                                                    <div style="margin-bottom: 8px;">
                                                        <button type="button" class="btn btn-danger" id="btnRemoveAll">Remove All</button>
                                                    </div>
                                                    <table class="table table-striped table-bordered table-hover table-full-width" id="selectetdepts">
                                                        <thead>
                                                            <tr>
                                                                <th style="width:5%;">#</th>
                                                                <th>POSITION</th>
                                                                <th style="width:10%;">ACTION</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="">
                                                            <tr>
                                                                <td colspan="3" style="text-align:center;">No position selected</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <!-- END EXAMPLE TABLE PORTLET -->
                                        </div>
                                    </div>
                                    <div style="text-align: right;" id="saveposition">
                                        <button type="button" class="btn green" id="btnsavepost">
                                            <i class="icon-save"></i> SAVE
                                        </button>
                                        <button type="reset" class="btn red" id="btnclear">
                                            <i class="icon-all-clear"></i> CLEAR
                                        </button>
                                    </div>
                                    <hr>
                                    <div class="row-fluid">
                                        <!-- BEGIN EXAMPLE TABLE PORTLET-->
                                        <div class="portlet box blue">
                                            <div class="portlet-title">
                                                <div class="caption"><i class="icon-globe"></i>LIST OF ALL ADVERTISED DEPARTMENTS WITH THEIR RESPECTIVE POSITION(S)</div>
                                            </div>
                                            <div class="portlet-body">
                                                <table class="table table-striped table-bordered table-hover table-full-width" id="tblpositions">
                                                    <thead>
                                                        <tr>
                                                            <th style="width:2%;">#</th>
                                                            <th style="width:20%;">Departments</th>
                                                            <th style="width:20%;">Positions</th>
                                                            <!-- <th style="width:10%;text-align: center;">Action</th> -->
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