var site_base_url = app_url;
var token = "&csrf_test_name=" + $("#csrf_test_name").val();
var pageref = "";
var selrecid = 0;
var appinfo = "";
function IsEmail(email) {
  var regex =
    /^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
  if (!regex.test(email)) {
    return false;
  } else {
    return true;
  }
}
function validateEmail(email) {
  const emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
  return emailPattern.test(email);
}

// IMAGE PREVIEWER
function showimagepreview(input) {
  if (input.files && input.files[0]) {
    var filerdr = new FileReader();
    filerdr.onload = function (e) {
      $("#imgprvw").attr("src", e.target.result);
    };
    filerdr.readAsDataURL(input.files[0]);
  }
  window.scrollTo(0, 0);
}

//MAIN QUERY ADMINISTRATION
//-------------------------
$(document).ready(function () {
  App.init();
  pageref = $("#pageref").val().trim();
  if (pageref == "sadmin") {
    $("#create-form").hide();
    // Page Background Image Changer
    // -----------------------------
    $.backstretch(
      [
        site_base_url + "assets/img/bg/7.jpg",
        site_base_url + "assets/img/bg/2.jpg",
        site_base_url + "assets/img/bg/12.jpg",
        site_base_url + "assets/img/bg/11.jpg",
        site_base_url + "assets/img/bg/6.jpg",
        site_base_url + "assets/img/bg/7.jpg",
        site_base_url + "assets/img/bg/8.jpg",
        site_base_url + "assets/img/bg/10.jpg",
      ],
      {
        fade: 1000,
        duration: 8000,
      }
    );
  } else if (pageref == "apps") {
    DataTableAllApplicants();
    getalldepartments();
    $("#department").change(function () {
      let departmentId = $(this).val();
      loadPositionsForDepartment(departmentId);
    });
  }

  // On Button Click Event Trap
  // --------------------------
  $("#btnlogin").click(function () {
    let username = $("#username").val().trim();
    let password = $("#password").val().trim();
    if (username == "") {
      $("#anymsg").html("Enter your Email Address");
      $("#openanydialog").trigger("click");
      return;
    }
    if (password == "") {
      $("#lgnpassword").focus();
      $("#anymsg").html("Enter your Password");
      $("#openanydialog").trigger("click");
      return;
    }
    loginuser();
  });
});

/* YES/NO DIALOG MANAGER */
function actionyesno(respond) {
  if (respond == 1) {
    resetselectedapplicantnumber();
  }
}
// Applicant Login
// ---------------
function loginuser() {
  let url = site_base_url + "mlogin";
  let formdata = $("#login-form").serialize();
  $.post(url, formdata).done(function (feedback) {
    let data = $.parseJSON(feedback);
    if (data.status == 0) {
      $("#csrf_test_name").val(data.token);
      $("#anymsg").html(data.message);
      $("#openanydialog").trigger("click");
    } else if (data.status == 1) {
      let url = site_base_url + "loadapps";
      window.location.href = url;
    } else {
      alert(data);
    }
  });
}
function DataTableAllApplicants() {
  var url = site_base_url + "fetchapps";
  $("#sample_1").dataTable().fnDestroy();
  var dtable = $("#sample_1").dataTable({
    //"aaSorting": [[1, 'desc']],
    aLengthMenu: [
      [10, 15, 30, -1],
      [10, 15, 30, "All"],
    ],
    // set the initial value
    iDisplayLength: 10,
    sAjaxSource: url,
    fnRowCallback: function (nRow, aData, iDisplayIndex, iDisplayIndexFull) {
      // Row click
      $(nRow).on("click", function () {
        fetchrecord(aData[0]);
      });
    },
  });
  window.scrollTo(0, 0);
}

function showappdetails(getstr) {
  let linkurl = site_base_url + "showappdtl?appref=" + getstr;
  let prnwindow = window.open(linkurl, "_blank");
}

function resetapppswd(getappinfo) {
  appinfo = getappinfo;
  $("#btnyes").val(1);
  $("#anyyesnomsg").html(
    "Are you sure you want to reset this applicant password? If yes, then his/her password will be reset to the GSM number of the applicant."
  );
  $("#openanyyesnodialog").trigger("click");
}
function resetselectedapplicantnumber() {
  let url = site_base_url + "pwdupd";
  let formdata = "appinforef=" + appinfo + token;
  $.post(url, formdata).done(function (feedback) {
    let data = $.parseJSON(feedback);
    if (data.status >= 0) {
      $("#csrf_test_name").val(data.token);
      $("#anymsg").html(data.message);
      $("#openanydialog").trigger("click");
    } else {
      alert(data);
    }
  });
}

// .........................................
// DORCAS MODULE
//.........................................
$(document).ready(function () {
  pageref = $("#pageref").val().trim();
  if (pageref == "positionrequirement") {
    initDepartmentDropdowns();
    // getalldepartments();
    /* loading No of compulsory subjects base change of this select input */
    $("#noofcompulsorysubjects").change(function () {
      loadCompulsorySubjects();
    });
    ExperienceRequirement();
    JSSCEPopup();
    SSCEPopup();
    TertiaryPopup();
    ProfessionalPopup();
    ProfessionalPopup();
    AddrequirementlPopup();
    getcertification();
    getaddrequirement();
    getsubjects();
    getjsscegrades();
    getolevelsubjects();
    getolevelgrades();
    gettertiary();
    getpasslevel();
    $("#department").change(function () {
      let departmentId = $(this).val();
      loadPositionsForDepartment(departmentId);
    });
    //get positioncode and domiciled department on position selected/change
    $("#position").change(function () {
      let positionCode = $(this).val();
      loadPositionsCodeDomiciledDepartment(positionCode);
    });
    tabcontr(1);
    initTabControl();
    // formatNaira(input);
    // getexambody();
  } else if (pageref == "positionsetup") {
    // getalldepartments();
    initDepartmentDropdowns();
    getallpositions();
    // initSelect2Departments();
    DataTableAdvertisedPositions();
    //get positions on department selected/change
    $("#department").change(function () {
      let departmentId = $(this).val();
      loadPositionsonDepartmentchange(departmentId);
    });
  }
});

/* YES/NO DIALOG MANAGER */
function actionyesno(respond) {
  if (respond == 2) {
    savepositionreq();
  } else if (respond == 3) {
    saveposition();
  } else if (respond == 4) {
    savejssce();
  } else if (respond == 5) {
    savessce();
  } else if (respond == 6) {
    savetertiary();
  } else if (respond == 7) {
    savecertification();
  } else if (respond == 8) {
    saveaddrequirement();
  } else if (respond == 9) {
    saveregime();
  } else if (respond == 10) {
    reopenthisregime();
  } else if (respond == 11) {
    closethisreg();
  }

  // }else if (respond==3){
  //   saveregime();
  // }else if (respond==4){
  //   saveestablishedposition();
  // }else if (respond==5){
  //   closethisreg();
  // }else if (respond==6){
  //   reopenthisregime();
  // }
}

//...............................................
// ADVERTISED POSITIONS FUNCTION
//.................................................
// Fetch Departments dynamically into dropdown
// function getalldepartments() {
//   let $dept = $("#department");
//   $dept.empty();
//   let opt = "<option value=''>Select Department</option>";
//   $("#department").append(opt);
//   let url = site_base_url + "loaddept";
//   $.getJSON(url, function (data) {
//     for (i = 0; i < data.length; i++) {
//       let opt =
//         "<option value='" +
//         data[i].courseofstudycode +
//         "'>" +
//         data[i].courseofstudyname.toUpperCase() +
//         "</option>";
//       $("#department").append(opt);
//     }
//   });
// }

//fetch department based on categories (ACADEMICS and NON-TEACHING)
function loadNonTeachingDepartments() {
  let $dept = $("#departmentnt");
  $dept.empty();
  $dept.append("<option value=''>Select Department</option>");

  let url = site_base_url + "fetchNonTeachingDepartments";

  $.getJSON(url, function (data) {
    for (let i = 0; i < data.length; i++) {
      $dept.append(
        "<option value='" +
          data[i].courseofstudycode +
          "'>" +
          data[i].courseofstudyname.toUpperCase() +
          "</option>"
      );
    }
  });
}

function loadAcademicDepartments() {
  let $dept = $("#departmentac");
  $dept.empty();
  $dept.append("<option value=''>Select Department</option>");

  let url = site_base_url + "fetchAcademicDepartments";

  $.getJSON(url, function (data) {
    for (let i = 0; i < data.length; i++) {
      $dept.append(
        "<option value='" +
          data[i].courseofstudycode +
          "'>" +
          data[i].courseofstudyname.toUpperCase() +
          "</option>"
      );
    }
  });
}

function initDepartmentDropdowns() {
  // 1. Load both dropdowns from server
  loadAcademicDepartments();
  loadNonTeachingDepartments();

  // 2. Hide both initially
  $("#academicDiv").hide();
  $("#nonTeachingDiv").hide();

  // 3. Handle category selection
  $("#deptCategory").change(function () {
    let category = $(this).val();

    if (category === "ACADEMICS") {
      $("#academicDiv").show();
      $("#nonTeachingDiv").hide();
      $("#departmentnt").val("");
    } else if (category === "NON-TEACHING") {
      $("#academicDiv").hide();
      $("#nonTeachingDiv").show();
      $("#departmentac").val("");
    } else {
      $("#academicDiv").hide();
      $("#nonTeachingDiv").hide();
    }
  });

  // Bind change event for both department dropdowns
  $("#departmentac, #departmentnt").change(function () {
    let deptId = $(this).val();
    if (deptId) {
      loadPositionsonDepartmentchange(deptId);
      loadPositionsForDepartment(deptId);
    } else {
      // Optionally, clear selected positions if no department selected
      $(".position-checkbox").prop("checked", false);
      updateSelectedPositions();
    }
  });
}

function initSelect2Departments() {
  $("#departmentac, #departmentnt").select2({
    placeholder: "Type to search for a department...",
    allowClear: true,
    width: "100%", // make sure it fits the container
  });

  // Optional: adjust height via JS for better alignment
  $("#departmentac, #departmentnt").each(function () {
    $(this).next(".select2-container").find(".select2-selection--single").css({
      height: "35px", // match normal select
      display: "flex",
      "align-items": "center",
      padding: "0 10px",
    });
  });
}

function getalldepartments() {
  let $dept = $("#department");
  $dept.empty();
  let opt = "<option value=''>Select Department</option>";
  $("#department").append(opt);
  let url = site_base_url + "loaddept";
  $.getJSON(url, function (data) {
    // console.log(data);
    for (i = 0; i < data.length; i++) {
      let opt =
        "<option value='" +
        data[i].courseofstudycode +
        "'>" +
        data[i].courseofstudyname.toUpperCase() +
        "</option>";
      $("#department").append(opt);
    }
  });
}

// Fetch POSITIONS dynamically into dropdown
function getallpositions() {
  $("#positionDropdown").empty();
  let url = site_base_url + "loadpst";
  $.getJSON(url, function (data) {
    if (data.length === 0) {
      $("#positionDropdown").append("<p>No positions available</p>");
      return;
    }
    for (let i = 0; i < data.length; i++) {
      let id = data[i].establishedpositioncode; // position ID from DB
      let desc = data[i].establishedpositionname.toUpperCase(); // position name
      let checkbox = `
					<div class='form-check' style='margin-bottom:5px;'>
						<label>
							<input type='checkbox' class='form-check-input position-checkbox' 
								name='positions[]' value='${id}'
                data-desc='${desc}'> ${desc}
						</label>
					</div>`;
      $("#positionDropdown").append(checkbox);
    }

    $(".position-checkbox").change(updateSelectedPositions);
  });
}
// Show/Hide dropdown
function toggleDropdown() {
  $("#positionDropdown").toggle();
}
// Close dropdown when clicking outside
$(document).on("click", function (event) {
  if (!$(event.target).closest(".dropdown").length) {
    $("#positionDropdown").hide();
  }
});

function updateSelectedPositions() {
  let selected = $(".position-checkbox:checked");
  let tbody = $("#selectetdepts");
  tbody.empty();

  // Dropdown Label Update (clean count display)
  if (selected.length === 0) {
    $("#btnRemoveAll").hide();
    $("#dropdownBtn").text("Select Positions");
  } else if (selected.length === 1) {
    $("#dropdownBtn").text("1 position selected");
    $("#btnRemoveAll").show();
  } else {
    $("#dropdownBtn").text(selected.length + " positions selected");
  }

  //Table of Selected Positions
  if (selected.length === 0) {
    tbody.append(
      "<tr><td colspan='3' style='text-align:center;'>No position selected</td></tr>"
    );
    return;
  }

  selected.each(function (index) {
    let posId = $(this).val();
    let posDesc = $(this).data("desc"); // for display
    let row = `
				<tr>
					<td>${index + 1}</td>
					<td>${posDesc}</td>
					<td><button type='button' class='btn red btn-remove' data-pos='${posId}'>X</button></td>
				</tr>`;
    tbody.append(row);
  });
}

// Individual remove button
$(document).on("click", ".btn-remove", function () {
  let posId = $(this).data("pos");

  // Uncheck the checkbox in dropdown
  $(".position-checkbox").each(function () {
    if ($(this).val() == posId) {
      $(this).prop("checked", false);
    }
  });

  updateSelectedPositions();
});

// Remove All button
$(document).on("click", "#btnRemoveAll", function () {
  $(".position-checkbox").prop("checked", false);
  $("#btnRemoveAll").hide();
  $("#btnsavepost").html("Save");
  updateSelectedPositions();
});

/* ADD/UPDATE ADVERTISED POSITION BUTTON MANAGER */
$("#btnsavepost").click(function () {
  let departmentname = $("#department").val().trim();

  // Collect checked positions
  let positions = [];
  $("input[name='positions[]']:checked").each(function () {
    positions.push($(this).val());
  });

  // Validation
  if (departmentname === "" || positions.length === 0) {
    $("#anymsg").html("One or more important fields are empty");
    $("#openanydialog").trigger("click");
    return;
  }

  // Confirm before saving
  $("#btnyes").val(3);
  $("#anyyesnomsg").html(
    "Are you sure you want to save/update this position information?"
  );
  $("#openanyyesnodialog").trigger("click");
});

// Clear button functionality
$("#btnclear").click(function () {
  // Reset the form fields
  $("#saveForm")[0].reset();

  // Update the selected positions table and dropdown button
  updateSelectedPositions();
});

// Save advertised position(postion set up)
function saveposition() {
  let url = site_base_url + "pushpositionsetup";
  let formdata = $("#saveForm").serialize() + token;
  $.post(url, formdata)
    .done(function (feedback) {
      let data = $.parseJSON(feedback);
      if (data.status == 0) {
        $("#csrf_test_name").val(data.token);
        $("#anymsg").html(data.message);
        $("#openanydialog").trigger("click");
      } else if (data.status == 1) {
        $("#csrf_test_name").val(data.token);
        $("#anymsg").html(data.message);
        $("#openanydialog").trigger("click");
        $("#saveForm")[0].reset();
        // $("#selectetdepts").text("");
        updateSelectedPositions();
        DataTableAdvertisedPositions();
        // loadadvertisedpositions();
      } else {
        alert("Unexpected response: " + feedback);
      }
    })
    .fail(function (xhr, status, error) {
      console.error("Error saving eligibility:", error);
      alert("An error occurred while saving. Please try again.");
    });
}

//get positions on department selected/change
function loadPositionsonDepartmentchange(departmentId) {
  let csrfName = $("input[name='csrf_test_name']").attr("name"); // CSRF token name
  let csrfHash = $("input[name='csrf_test_name']").val(); // CSRF token value
  if (departmentId) {
    $.post(
      site_base_url + "getdeptpos",
      {
        department: departmentId,
        [csrfName]: csrfHash, // Include CSRF token
      },
      function (response) {
        let data = JSON.parse(response);
        if (data.status === 1) {
          let selectedPositions = data.positions;

          // Uncheck all checkboxes first
          $(".position-checkbox").prop("checked", false);

          // Check the ones previously assigned
          $(".position-checkbox").each(function () {
            if (selectedPositions.includes($(this).val())) {
              $(this).prop("checked", true);
            }
          });

          // Update the selected positions table/button text
          updateSelectedPositions();
        } else {
          alert(data.message);
        }
      }
    );
  }
}

//load DataTable for Advertised Positions
function DataTableAdvertisedPositions() {
  var url = site_base_url + "fetchadpost";
  $("#tblpositions").dataTable().fnDestroy();
  var dtable = $("#tblpositions").dataTable({
    //"aaSorting": [[1, 'desc']],
    aLengthMenu: [
      [10, 15, 30, -1],
      [10, 15, 30, "All"],
    ],
    // set the initial value
    iDisplayLength: 10,
    sAjaxSource: url,
    fnRowCallback: function (nRow, aData, iDisplayIndex, iDisplayIndexFull) {
      // Row click
      $(nRow).on("click", function () {
        fetchrecord(aData[0]);
      });
    },
  });
  window.scrollTo(0, 0);
}

//...............................................
// POSITIONS REQUIREMENT FUNCTION
//.................................................
/* TAB CONTROL MANAGER */

function tabcontr(tabid) {
  let totalTabs = 6;
  for (let i = 1; i <= totalTabs; i++) {
    $("#tab" + i).hide(); // hide all tabs
  }
  $("#tab" + tabid).show(); // show only the selected tab
}

// Function to load advertised positions based on selected department
function loadPositionsForDepartment(departmentId) {
  let csrfName = $("input[name='csrf_test_name']").attr("name");
  let csrfHash = $("input[name='csrf_test_name']").val();
  let $positionDropdown = $("#position");
  $positionDropdown.empty();
  $.post(
    site_base_url + "getdeptposfpr",
    {
      department: departmentId,
      [csrfName]: csrfHash,
    },
    function (response) {
      let data;
      try {
        data = JSON.parse(response);
      } catch (e) {
        console.error("Invalid JSON response:", response);
        $positionDropdown.append(
          $("<option>").val("").text("Error loading positions")
        );
        return;
      }
      if (
        data.status === 1 &&
        Array.isArray(data.positions) &&
        data.positions.length > 0
      ) {
        $positionDropdown.append($("<option>").val("").text("Select Position"));

        data.positions.forEach(function (pos) {
          if (pos.code && pos.description) {
            // avoid empty/invisible options
            $positionDropdown.append(
              $("<option>").val(pos.code).text(pos.description)
            );
          }
        });
      } else {
        $positionDropdown.append(
          $("<option>").val("").text("No positions available")
        );
      }
    }
  );
}

//get positioncode and domiciled department on position selected/change
function loadPositionsCodeDomiciledDepartment(positionCode) {
  let csrfName = $("input[name='csrf_test_name']").attr("name");
  let csrfHash = $("input[name='csrf_test_name']").val();
  if (positionCode) {
    $.post(
      site_base_url + "getposcdomd",
      {
        positions: positionCode, // matches PHP
        [csrfName]: csrfHash,
      },
      function (response) {
        let data = JSON.parse(response);
        if (data.status === 1) {
          // Update the input fields
          $("#positioncode").val(data.establishedpositioncode);
          $("#domicileddepartment").val(data.domicileddepartment);
        } else {
          alert(data.message);
          $("#establishedpositioncode").val("");
          $("#domicileddepartment").val("");
        }
      }
    );
  } else {
    // Clear fields if no position selected
    $("#establishedpositioncode").val("");
    $("#domicileddepartment").val("");
  }
}

function ExperienceRequirement() {
  // Hide field initially
  $("#experienceWrapper").hide();
  $("#yearsofexperience").val(0);

  // NOT REQUIRED selected
  $("#noexpreq").on("change", function () {
    $("#experienceWrapper").hide();
    $("#yearsofexperience").val(0);
  });

  // REQUIRED selected
  $("#expreq").on("change", function () {
    $("#experienceWrapper").show();
    $("#yearsofexperience").val("");
  });
}

function centerModal(modal) {
  var $modal = $(modal);
  var top = Math.max($(window).height() - $modal.height(), 0) / 2;
  $modal.css("top", top + "px");
}

// Function to initialize JSSCE modal popup
function JSSCEPopup() {
  // Ensure modal is hidden initially
  $("#jssceModal").modal("hide");
  $("#jssce").on("change", function () {
    if ($(this).is(":checked")) {
      $("#jssceModal").modal("show");
    } else {
      $("#jssceModal").modal("hide");
    }
  });
  // Use 'hide' event to uncheck checkbox before modal starts hiding
  $("#jssceModal").on("hidden", function () {
    $("#jssce").prop("checked", false);
  });
}
// Function to initialize SSCE modal popup
function SSCEPopup() {
  // Ensure modal is hidden initially
  $("#ssceModal").modal("hide");
  $("#ssce").on("change", function () {
    if ($(this).is(":checked")) {
      $("#ssceModal").modal("show");
    } else {
      $("#ssceModal").modal("hide");
    }
  });
  // Use 'hide' event to uncheck checkbox before modal starts hiding
  $("#ssceModal").on("hidden", function () {
    $("#ssce").prop("checked", false);
  });
}
// Function to initialize SSCE modal popup
function TertiaryPopup() {
  // Ensure modal is hidden initially
  $("#tertiaryModal").modal("hide");
  $("#tertiary").on("change", function () {
    if ($(this).is(":checked")) {
      $("#tertiaryModal").modal("show");
    } else {
      $("#tertiaryModal").modal("hide");
    }
  });
  // Use 'hide' event to uncheck checkbox before modal starts hiding
  $("#tertiaryModal").on("hidden", function () {
    $("#tertiary").prop("checked", false);
  });
}
// Function to initialize SSCE modal popup
function ProfessionalPopup() {
  // Ensure modal is hidden initially
  $("#professionalModal").modal("hide");
  $("#professional").on("change", function () {
    if ($(this).is(":checked")) {
      $("#professionalModal").modal("show");
    } else {
      $("#professionalModal").modal("hide");
    }
  });
  // Use 'hide' event to uncheck checkbox before modal starts hiding
  $("#professionalModal").on("hidden", function () {
    $("#professional").prop("checked", false);
  });
}
// Function to initialize SSCE modal popup
function AddrequirementPopup() {
  // Ensure modal is hidden initially
  $("#addrequirementModal").modal("hide");
  $("#addrequirement").on("change", function () {
    if ($(this).is(":checked")) {
      $("#addrequirementModal").modal("show");
    } else {
      $("#addrequirementModal").modal("hide");
    }
  });
  // Use 'hide' event to uncheck checkbox before modal starts hiding
  $("#addrequirementModal").on("hidden", function () {
    $("#addrequirement").prop("checked", false);
  });
}

// AUTO-GENERATE ROWS Based on Number of compulsory subject Selected (O level requirement)
function loadCompulsorySubjects() {
  $("#subjectContainer").empty();

  let no = $("#noofcompulsorysubjects").val();
  if (no === "") return;

  for (let i = 1; i <= no; i++) {
    addSubjectRow(i);
  }
}
// ADD SUBJECT ROW
function addSubjectRow() {
  let rowNo = $("#subjectContainer .subjectRow").length + 1;
  let row = "";
  row += "<div class='row-fluid subjectRow' data-row='" + rowNo + "'>";
  /* SUBJECT SELECT */
  row += "   <div class='span5'>";
  row += "       <div class='control-group'>";
  row +=
    "           <label class='control-label'>COMPULSORY SUBJECT " +
    rowNo +
    "</label>";
  row += "           <div class='controls'>";
  row +=
    "               <select class='m-wrap span12 subjectSelect' onchange='refreshSubjectLists();'></select>";
  row += "           </div>";
  row += "       </div>";
  row += "   </div>";

  /* GRADE SELECT */
  row += "   <div class='span5'>";
  row += "       <div class='control-group'>";
  row += "           <label class='control-label'>GRADE</label>";
  row += "           <div class='controls'>";
  row += "               <select class='m-wrap span12 gradeSelect'>";
  row += "               </select>";
  row += "           </div>";
  row += "       </div>";
  row += "   </div>";

  /* REMOVE BUTTON (Perfectly aligned) */
  row += "   <div class='span2'>";
  row += "       <div class='control-group'>";
  row += "           <label class='control-label'>&nbsp;</label>";
  row += "           <div class='controls'>";
  row += "               <button type='button' class='btn red span12' ";
  row +=
    "                       onclick='removeSubjectRow(this)'>REMOVE</button>";
  row += "           </div>";
  row += "       </div>";
  row += "   </div>";

  row += "</div>";

  $("#subjectContainer").append(row);

  loadSubjectsIntoDropdown(rowNo);
  loadGradesIntoDropdown(rowNo);
  updateNoOfSubjectsSelect();
}

// REMOVE SUBJECT ROW
function removeSubjectRow(button) {
  $(button).closest(".subjectRow").remove();

  let remainingRows = $("#subjectContainer .subjectRow");

  if (remainingRows.length > 0) {
    // Re-number remaining rows
    remainingRows.each(function (index) {
      $(this).attr("data-row", index + 1);

      // FIX: Only update the first label (subject label)
      $(this)
        .find(".control-label")
        .first()
        .text("COMPULSORY SUBJECT " + (index + 1));
    });
  } else {
    // RESET EVERYTHING WHEN ALL ROWS ARE REMOVED
    $("#noofcompulsorysubjects").html("<option value=''>--Select--</option>");
    for (let i = 1; i <= 9; i++) {
      $("#noofcompulsorysubjects").append(
        "<option value='" + i + "'>" + i + "</option>"
      );
    }

    $("#subjectContainer").html("");

    return;
  }

  refreshSubjectLists();
  updateNoOfSubjectsSelect();
}
// UPDATE THE NUMBER SELECT
function updateNoOfSubjectsSelect() {
  let count = $("#subjectContainer .subjectRow").length;
  $("#noofcompulsorysubjects").val(count);
}

// LOAD SUBJECTS INTO A SPECIFIC ROW
function loadSubjectsIntoDropdown(rowNo) {
  let row = $(".subjectRow[data-row='" + rowNo + "']");
  let dropdown = row.find(".subjectSelect");

  dropdown.empty();
  dropdown.append("<option value=''>--Select Subject--</option>");

  let url = site_base_url + "loadsubject";

  $.getJSON(url, function (data) {
    data.forEach(function (item) {
      dropdown.append(
        "<option value='" +
          item.subjects +
          "'>" +
          item.subjects.toUpperCase() +
          "</option>"
      );
    });
  });
}
// LOAD SUBJECTS INTO A SPECIFIC ROW
function loadGradesIntoDropdown(rowNo) {
  let row = $(".subjectRow[data-row='" + rowNo + "']");
  let dropdown = row.find(".gradeSelect");

  dropdown.empty();
  dropdown.append("<option value=''>--Select Grade--</option>");

  let url = site_base_url + "loadjssceg";

  $.getJSON(url, function (data) {
    data.forEach(function (item) {
      dropdown.append(
        "<option value='" +
          item.gradecode +
          "'>" +
          item.gradedescription.toUpperCase() +
          "</option>"
      );
    });
  });
}

//REFRESH ALL DROPDOWNS (NO DUPLICATES)
function refreshSubjectLists() {
  let selectedSubjects = [];

  $(".subjectSelect").each(function () {
    let val = $(this).val();
    if (val !== "") selectedSubjects.push(val);
  });

  $(".subjectSelect").each(function () {
    let current = $(this).val();

    $(this)
      .find("option")
      .each(function () {
        let optionVal = $(this).val();

        if (optionVal === "") return;

        if (selectedSubjects.includes(optionVal) && optionVal !== current) {
          $(this).hide();
        } else {
          $(this).show();
        }
      });
  });
}

// function initTabControl() {
//   // Get checkboxes
//   let jssceChk = $("#jssce");
//   let ssceChk = $("#ssce");
//   let tertiaryChk = $("#tertiary");
//   let profChk = $("#profqualification");
//   let addChk = $("#addqualification");

//   // Get tabs
//   let tab2 = $("#btntab2");
//   let tab3 = $("#btntab3");
//   let tab4 = $("#btntab4");
//   let tab5 = $("#btntab5");
//   let tab6 = $("#btntab6");

//   // Initial tab state on page load
//   tab2[0].disabled = !jssceChk.prop("checked");
//   tab3[0].disabled = !ssceChk.prop("checked");
//   tab4[0].disabled = !tertiaryChk.prop("checked");
//   tab5[0].disabled = !profChk.prop("checked");
//   tab6[0].disabled = !addChk.prop("checked");

//   // Click events
//   // jssceChk.click(function () {
//   //   tab2[0].disabled = !jssceChk.prop("checked");
//   //   $("#jssce_checked").val('jssce');
//   // });

//   jssceChk.click(function () {
//     if (jssceChk.prop("checked")) {
//       // If checkbox is checked → enable tab
//       tab2[0].disabled = false;
//       $("#jssce_checked").val("jssce");
//     } else {
//       // If checkbox is NOT checked → disable tab
//       tab2[0].disabled = true;
//       $("#jssce_checked").val("");
//     }
//   });

//   // ssceChk.click(function () {
//   //   tab3[0].disabled = !ssceChk.prop("checked");
//   //   $("#ssce_checked").val('ssce');
//   // });
//   ssceChk.click(function () {
//     if (ssceChk.prop("checked")) {
//       // If checkbox is checked → enable tab
//       tab3[0].disabled = false;
//       $("#ssce_checked").val("ssce");
//     } else {
//       // If checkbox is NOT checked → disable tab
//       tab3[0].disabled = true;
//       $("#ssce_checked").val("");
//     }
//   });

//   // tertiaryChk.click(function () {
//   //   tab4[0].disabled = !tertiaryChk.prop("checked");
//   //   $("#ter_checked").val('ter');
//   // });

//   tertiaryChk.click(function () {
//     if (tertiaryChk.prop("checked")) {
//       // If checkbox is checked → enable tab
//       tab4[0].disabled = false;
//       $("#ter_checked").val("ter");
//     } else {
//       // If checkbox is NOT checked → disable tab
//       tab4[0].disabled = true;
//       $("#ter_checked").val("");
//     }
//   });

//   // profChk.click(function () {
//   //   tab5[0].disabled = !profChk.prop("checked");
//   //   $("#prof_checked").val('prof');
//   // });

//   profChk.click(function () {
//     if (profChk.prop("checked")) {
//       // If checkbox is checked → enable tab
//       tab5[0].disabled = false;
//       $("#prof_checked").val("prof");
//     } else {
//       // If checkbox is NOT checked → disable tab
//       tab5[0].disabled = true;
//       $("#prof_checked").val("");
//     }
//   });

//   // addChk.click(function () {
//   //   tab6[0].disabled = !addChk.prop("checked");
//   //   $("#addqua_checked").val('addqua');
//   // });

//   addChk.click(function () {
//     if (addChk.prop("checked")) {
//       // If checkbox is checked → enable tab
//       tab6[0].disabled = false;
//       $("#addqua_checked").val("addqua");
//     } else {
//       // If checkbox is NOT checked → disable tab
//       tab6[0].disabled = true;
//       $("#addqua_checked").val("");
//     }
//   });
// }

function getaddrequirement() {
  $("#adrequirementContainer").empty(); // clear container
  let url = site_base_url + "loadaddreq";
  $.getJSON(url, function (data) {
    if (data && data.length > 0) {
      let html = `<table>
                    <thead>
                      <tr>
                        <th>Select</th>
                        <th>Additional Requirement</th>
                      </tr>
                    </thead>
                    <tbody>`;
      for (let i = 0; i < data.length; i++) {
        html += `
          <tr>
            <td><input type="checkbox" 
                       name="${data[i].additionalrequirementcode}" 
                       id="req_${data[i].additionalrequirementid}" 
                       value="1"></td>
            <td><label for="req_${data[i].additionalrequirementid}">${data[i].additionalrequirement}</label></td>
          </tr>
        `;
      }
      html += `</tbody></table>`;
      $("#adrequirementContainer").append(html);
    }
  });
}

// function formatNaira(input) {
//   let value = input.val();
//   value = value.replace(/[^0-9]/g, ""); // keep only digits
//   if (value === "") {
//     input.val("");
//     return 0;
//   }
//   let formatted = Number(value).toLocaleString();
//   input.val("₦" + formatted);
//   return parseInt(value, 10); // return numeric value for validation
// }

function validateSalaryRange() {
  let lowVal = $("#lowrange")
    .val()
    .replace(/[^0-9]/g, "");
  let highVal = $("#highrange")
    .val()
    .replace(/[^0-9]/g, "");

  lowVal = lowVal === "" ? 0 : parseInt(lowVal, 10);
  highVal = highVal === "" ? 0 : parseInt(highVal, 10);

  if (lowVal >= highVal && highVal !== 0) {
    $("#lowrange-error").show();
    $("#highrange-error").show();
  } else {
    $("#lowrange-error").hide();
    $("#highrange-error").hide();
  }
}

// Format and validate on input
$("#lowrange, #highrange").on("input", function () {
  // formatNaira($(this));
  validateSalaryRange();
});

// Remove formatting on focus for easier editing
$("#lowrange, #highrange").on("focus", function () {
  let value = $(this)
    .val()
    .replace(/[^0-9]/g, "");
  $(this).val(value);
});

// Restore formatting on blur
$("#lowrange, #highrange").on("blur", function () {
  // formatNaira($(this));
  validateSalaryRange();
});

//loading professional certification
function getcertification() {
  $("#certification").empty();
  let opt = "<option value=''></option>";
  $("#certification").append(opt);
  let url = site_base_url + "loadpcert";
  $.getJSON(url, function (data) {
    for (i = 0; i < data.length; i++) {
      let opt =
        "<option value='" +
        data[i].certificationcode.toUpperCase() +
        "'>" +
        data[i].certificationname.toUpperCase() +
        "</option>";
      $("#certification").append(opt);
    }
  });
}

//loads jssce subjects from the database
// function getsubjects() {
//   $("#sub1").empty();
//   let opt = "<option value=''></option>";
//   $("#sub1").append(opt);
//   let url = site_base_url + "loadsubject";
//   $.getJSON(url, function (data) {
//     // Loop through sub1 to sub2
//     for (let i = 1; i <= 2; i++) {
//       let selectBox = $("#sub" + i);
//       selectBox.empty();
//       selectBox.append("<option value=''>Select Subjects</option>");
//       for (j = 0; j < data.length; j++) {
//         let opt =
//           "<option value='" +
//           data[j].subjects.toUpperCase() +
//           "'>" +
//           data[j].subjects.toUpperCase() +
//           "</option>";
//         selectBox.append(opt);
//       }
//     }
//   });
// }

function getsubjects() {
  let url = site_base_url + "loadsubject";
  $.getJSON(url, function (data) {
    // Find ALL select boxes whose ID starts with "sub"
    $("select[id^='sub']").each(function () {
      let selectBox = $(this);
      selectBox.empty();
      // default option
      selectBox.append("<option value=''>Select Subject</option>");
      // populate subjects
      for (let j = 0; j < data.length; j++) {
        let subject = data[j].subjects.toUpperCase();
        selectBox.append(
          "<option value='" + subject + "'>" + subject + "</option>"
        );
      }
    });
  });
}

function getolevelsubjects() {
  $("#olevelsub1").empty();
  let opt = "<option value=''></option>";
  $("#olevelsub1").append(opt);
  let url = site_base_url + "loadsubject";
  $.getJSON(url, function (data) {
    // Loop through sub1 to sub2
    for (let i = 1; i <= 2; i++) {
      let selectBox = $("#olevelsub" + i);
      selectBox.empty();
      selectBox.append("<option value=''>Select Subjects</option>");
      for (j = 0; j < data.length; j++) {
        let opt =
          "<option value='" +
          data[j].subjects.toUpperCase() +
          "'>" +
          data[j].subjects.toUpperCase() +
          "</option>";
        selectBox.append(opt);
      }
    }
  });
}

//gets jssce grades/minimumpasslevel
// function getjsscegrades() {
//   $("#mplevel1").empty();
//   let opt = "<option value=''></option>";
//   $("#mplevel1").append(opt);
//   let url = site_base_url + "loadjssceg";
//   $.getJSON(url, function (data) {
//     // Loop through sub1 to sub2
//     for (let i = 1; i <= 2; i++) {
//       let selectBox = $("#mplevel" + i);
//       selectBox.empty();
//       selectBox.append("<option value=''>Select Minimum Pass Grade</option>");
//       for (j = 0; j < data.length; j++) {
//         let opt =
//           "<option value='" +
//           data[j].gradecode.toUpperCase() +
//           "'>" +
//           data[j].gradedescription.toUpperCase() +
//           "</option>";
//         selectBox.append(opt);
//       }
//     }
//   });
// }

function getjsscegrades() {
  let url = site_base_url + "loadjssceg";
  $.getJSON(url, function (data) {
    // Select ALL dropdowns whose ID starts with "mplevel"
    $("select[id^='mplevel']").each(function () {
      let selectBox = $(this);
      selectBox.empty();
      // default option
      selectBox.append("<option value=''>Select Minimum Pass Grade</option>");
      // populate values from DB
      for (let j = 0; j < data.length; j++) {
        let grade = data[j].gradecode.toUpperCase();
        let desc = data[j].gradedescription.toUpperCase();
        selectBox.append("<option value='" + grade + "'>" + desc + "</option>");
      }
    });
  });
}

function getolevelgrades() {
  $("#plevel1").empty();
  let opt = "<option value=''></option>";
  $("#plevel1").append(opt);
  let url = site_base_url + "loadolg";
  $.getJSON(url, function (data) {
    // Loop through sub1 to sub2
    for (let i = 1; i <= 2; i++) {
      let selectBox = $("#plevel" + i);
      selectBox.empty();
      selectBox.append("<option value=''>Select Minimum Passlevel</option>");
      for (j = 0; j < data.length; j++) {
        let opt =
          "<option value='" +
          data[j].grade.toUpperCase() +
          "'>" +
          data[j].gradedescription.toUpperCase() +
          "</option>";
        selectBox.append(opt);
      }
    }
  });
}

function gettertiary() {
  $("#tertiary1").empty();
  let opt = "<option value=''></option>";
  $("#tertiary1").append(opt);
  let url = site_base_url + "loadtertiary";
  $.getJSON(url, function (data) {
    // Loop through sub1 to sub2
    for (let i = 1; i <= 2; i++) {
      let selectBox = $("#tertiary" + i);
      selectBox.empty();
      selectBox.append("<option value=''>Select Qualification</option>");
      for (j = 0; j < data.length; j++) {
        let opt =
          "<option value='" +
          data[j].tertiaryqualification.toUpperCase() +
          "'>" +
          data[j].tertiaryqualification.toUpperCase() +
          "</option>";
        selectBox.append(opt);
      }
    }
  });
}

function getpasslevel() {
  $("#tertiaryplevel1").empty();
  let opt = "<option value=''></option>";
  $("#tertiaryplevel1").append(opt);
  let url = site_base_url + "loadpasslevel";
  $.getJSON(url, function (data) {
    // Loop through sub1 to sub2
    for (let i = 1; i <= 2; i++) {
      let selectBox = $("#tertiaryplevel" + i);
      selectBox.empty();
      selectBox.append("<option value=''>Select Minimum Passlevel</option>");
      for (j = 0; j < data.length; j++) {
        let opt =
          "<option value='" +
          data[j].passlevel.toUpperCase() +
          "'>" +
          data[j].passlevel.toUpperCase() +
          "</option>";
        selectBox.append(opt);
      }
    }
  });
}

/* submit setup */
$("#btnpreqpage").click(function () {
  let department = $("#department").val().trim();
  let position = $("#position").val().trim();
  let positioncode = $("#positioncode").val().trim();
  let domicileddepartment = $("#domicileddepartment").val().trim();
  let yearsofexperience = $("#yearsofexperience").val().trim();
  let positioncategory = $("#positioncategory").val().trim();
  let salarygrade = $("#salarygrade").val().trim();
  let gradelevel = $("#gradelevel").val().trim();
  let lowrange = $("#lowrange").val().trim();
  let highrange = $("#highrange").val().trim();
  if (
    department == "" ||
    position == "" ||
    positioncode == "" ||
    domicileddepartment == "" ||
    yearsofexperience == "" ||
    positioncategory == "" ||
    salarygrade == "" ||
    gradelevel == "" ||
    lowrange == "" ||
    highrange == ""
  ) {
    $("#anymsg").html("One or more important fields are empty");
    $("#openanydialog").trigger("click");
    return;
  }
  $("#btnyes").val(2);
  $("#anyyesnomsg").html("Save record now ?");
  $("#openanyyesnodialog").trigger("click");
});

// TAB 1: Information Add/Update
function savepositionreq() {
  let url = site_base_url + "pushpositionreqsetup";
  let csrfName = $("input[type=hidden]").attr("name");
  let csrfHash = $("input[type=hidden]").val();
  let formdata = $("#frmobj1").serialize() + "&" + csrfName + "=" + csrfHash;
  $.post(url, formdata).done(function (feedback) {
    let data = $.parseJSON(feedback);

    // console.log(data);

    // $("#" + csrfName).val(data.token);
    if (data.status >= 0) {
      $("#csrf_test_name").val(data.token);
      $("#anymsg").html(data.message);
      $("#openanydialog").trigger("click");
    } else {
      alert(data.message);
    }
  });
}

/* submit setup */
$("#btnpage2").click(function () {
  let noofsubjects = $("#noofsubjects").val().trim();
  let sub1 = $("#sub1").val().trim();
  let sub2 = $("#sub2").val().trim();
  let mplevel1 = $("#mplevel1").val().trim();
  let mplevel2 = $("#mplevel2").val().trim();
  if (
    noofsubjects == "" ||
    sub1 == "" ||
    sub2 == "" ||
    mplevel1 == "" ||
    mplevel2 == ""
  ) {
    $("#anymsg").html("One or more important fields are empty");
    $("#openanydialog").trigger("click");
    return;
  }
  $("#btnyes").val(4);
  $("#anyyesnomsg").html("Save record now ?");
  $("#openanyyesnodialog").trigger("click");
});

// TAB 2: JSSCE Add/Update
function savejssce() {
  let url = site_base_url + "pushjssce";
  let csrfName = $("input[type=hidden]").attr("name");
  let csrfHash = $("input[type=hidden]").val();
  let formdata = $("#frmobj2").serialize() + "&" + csrfName + "=" + csrfHash;
  $.post(url, formdata).done(function (feedback) {
    console.log(feedback);
    let data = $.parseJSON(feedback);
    // $("#" + csrfName).val(data.token);
    if (data.status >= 0) {
      $("#csrf_test_name").val(data.token);
      $("#anymsg").html(data.message);
      $("#openanydialog").trigger("click");
    } else {
      alert(data.message);
    }
  });
}

$("#btnpage3").click(function () {
  let noofsitting = $("#noofsitting").val().trim();
  let noofsubject = $("#noofsubject").val().trim();
  let olevelsub1 = $("#olevelsub1").val().trim();
  let olevelsub2 = $("#olevelsub2").val().trim();
  let plevel1 = $("#plevel1").val().trim();
  let plevel2 = $("#plevel2").val().trim();

  if (
    noofsitting == "" ||
    noofsubject == "" ||
    olevelsub1 == "" ||
    olevelsub2 == "" ||
    plevel1 == "" ||
    plevel2 == ""
  ) {
    $("#anymsg").html("One or more important fields are empty");
    $("#openanydialog").trigger("click");
    return;
  }
  $("#btnyes").val(5);
  $("#anyyesnomsg").html("Save record now ?");
  $("#openanyyesnodialog").trigger("click");
});

// TAB 3: SSCE Add/Update
function savessce() {
  let url = site_base_url + "pushssce";
  let csrfName = $("input[type=hidden]").attr("name");
  let csrfHash = $("input[type=hidden]").val();
  let formdata = $("#frmobj3").serialize() + "&" + csrfName + "=" + csrfHash;
  $.post(url, formdata).done(function (feedback) {
    console.log(feedback);
    let data = $.parseJSON(feedback);
    // $("#" + csrfName).val(data.token);
    if (data.status >= 0) {
      $("#csrf_test_name").val(data.token);
      $("#anymsg").html(data.message);
      $("#openanydialog").trigger("click");
    } else {
      alert(data.message);
    }
  });
}

$("#btnpage4").click(function () {
  let tertiary1 = $("#tertiary1").val().trim();
  let tertiaryplevel1 = $("#tertiaryplevel1").val().trim();

  if (tertiary1 == "" || tertiaryplevel1 == "") {
    $("#anymsg").html("One or more important fields are empty");
    $("#openanydialog").trigger("click");
    return;
  }
  $("#btnyes").val(6);
  $("#anyyesnomsg").html("Save record now ?");
  $("#openanyyesnodialog").trigger("click");
});

// TAB 4: TERTIARY Add/Update
function savetertiary() {
  let url = site_base_url + "pushtertiary";
  let csrfName = $("input[type=hidden]").attr("name");
  let csrfHash = $("input[type=hidden]").val();
  let formdata = $("#frmobj4").serialize() + "&" + csrfName + "=" + csrfHash;
  $.post(url, formdata).done(function (feedback) {
    console.log(feedback);
    let data = $.parseJSON(feedback);
    // $("#" + csrfName).val(data.token);
    if (data.status >= 0) {
      $("#csrf_test_name").val(data.token);
      $("#anymsg").html(data.message);
      $("#openanydialog").trigger("click");
    } else {
      alert(data.message);
    }
  });
}

$("#btnpage5").click(function () {
  let certification = $("#certification").val().trim();

  if (certification == "") {
    $("#anymsg").html("One or more important fields are empty");
    $("#openanydialog").trigger("click");
    return;
  }
  $("#btnyes").val(7);
  $("#anyyesnomsg").html("Save record now ?");
  $("#openanyyesnodialog").trigger("click");
});

// TAB 5: Certification Add/Update
function savecertification() {
  let url = site_base_url + "pushcertification";
  let csrfName = $("input[type=hidden]").attr("name");
  let csrfHash = $("input[type=hidden]").val();
  let formdata = $("#frmobj5").serialize() + "&" + csrfName + "=" + csrfHash;
  $.post(url, formdata).done(function (feedback) {
    console.log(feedback);
    let data = $.parseJSON(feedback);
    // $("#" + csrfName).val(data.token);
    if (data.status >= 0) {
      $("#csrf_test_name").val(data.token);
      $("#anymsg").html(data.message);
      $("#openanydialog").trigger("click");
    } else {
      alert(data.message);
    }
  });
}

$("#btnpage6").click(function () {
  // count checked checkboxes inside the container
  let checkedCount = $(
    "#adrequirementContainer input[type=checkbox]:checked"
  ).length;

  if (checkedCount === 0) {
    $("#anymsg").html("Please select at least one additional requirement");
    $("#openanydialog").trigger("click");
    return;
  }
  $("#btnyes").val(8);
  $("#anyyesnomsg").html("Save record now ?");
  $("#openanyyesnodialog").trigger("click");
});

// TAB 5: Additional Reuirement Add/Update
function saveaddrequirement() {
  let url = site_base_url + "pushaddrequirement";
  let csrfName = $("input[type=hidden]").attr("name");
  let csrfHash = $("input[type=hidden]").val();
  let formdata = $("#frmobj6").serialize() + "&" + csrfName + "=" + csrfHash;
  $.post(url, formdata).done(function (feedback) {
    console.log(feedback);
    let data = $.parseJSON(feedback);
    // $("#" + csrfName).val(data.token);
    if (data.status >= 0) {
      $("#csrf_test_name").val(data.token);
      $("#anymsg").html(data.message);
      $("#openanydialog").trigger("click");
    } else {
      alert(data.message);
    }
  });
}

// Filter applicants button
$("#btnFilter").on("click", function () {
  var dept = $("#department").val();
  var pos = $("#position").val();

  if (dept === "" || pos === "") {
    alert("Please select both Department and Position");
    return;
  }

  // Call DataTable with filters
  DataTableEligibilityStatus(dept, pos);
});

//load DataTable for Advertised Positions
function DataTableEligibilityStatus() {
  var departmentCode = $("#department").val();
  var positionCode = $("#position").val();
  // var url = site_base_url + "fetcheligibilitystatus";
  var url =
    site_base_url +
    "fetcheligibilitystatus?department=" +
    departmentCode +
    "&position=" +
    positionCode;

  $("#eligibilityreq").dataTable().fnDestroy();
  var dtable = $("#eligibilityreq").dataTable({
    //"aaSorting": [[1, 'desc']],
    aLengthMenu: [
      [10, 15, 30, -1],
      [10, 15, 30, "All"],
    ],
    // set the initial value
    iDisplayLength: 10,
    sAjaxSource: url,
    fnRowCallback: function (nRow, aData, iDisplayIndex, iDisplayIndexFull) {
      // Row click
      $(nRow).on("click", function () {
        fetchrecord(aData[0]);
      });
    },
  });
  window.scrollTo(0, 0);
}

// .........................................
// JAYTECH MODULE
//.........................................
$("#applicants_category").on("change", function () {
  var url =
    site_base_url +
    "fetchfinalizedappbycat?applicants_category=" +
    $("#applicants_category").val();
  $("#sample_2").dataTable().fnDestroy();
  var dtable = $("#sample_2").dataTable({
    //"aaSorting": [[1, 'desc']],
    aLengthMenu: [
      [10, 15, 30, -1],
      [10, 15, 30, "All"],
    ],
    // set the initial value
    iDisplayLength: 10,
    sAjaxSource: url,
    fnRowCallback: function (nRow, aData, iDisplayIndex, iDisplayIndexFull) {
      // Row click
      $(nRow).on("click", function () {
        fetchrecord(aData[0]);
      });
    },
  });
  window.scrollTo(0, 0);
});

$("#export_option").on("change", function () {
  if ($("#export_option").val() == "PDF") {
    exportPDF($("#applicants_category").val());
  } else if ($("#export_option").val() == "Word") {
    Export2Word($("#applicants_category").val());
  } else if ($("#export_option").val() == "Excel") {
    downloadAll($("#applicants_category").val());
  } else {
    alert("This option is not valid");
  }
});

function exportPDF(category = "", filename = "") {
  location.href = site_base_url + "exp2pdf?category=" + category;
}

function downloadAll(category = "", filename = "") {
  let formdata = "category=" + category + token;
  let url = site_base_url + "exp2excel";
  $.post(url, formdata)
    .done(function (data) {
      var data = $.parseJSON(data);
      var objDocument = "";
      if (data != "") {
        var uri = "data:application/vnd.ms-excel;base64,";
        var template =
          '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>';
        var base64 = function (s) {
          return window.btoa(unescape(encodeURIComponent(s)));
        };

        var format = function (s, c) {
          return s.replace(/{(\w+)}/g, function (m, p) {
            return c[p];
          });
        };

        objDocument += "<tr style='font-size:18px;font-weight:bold'>";
        objDocument += "<th style='width: 4%'>#</th>";
        objDocument += "<th style='width: 15%'>Application No</th>";
        objDocument += "<th style='width: 20%'>Fullname</th>";
        objDocument += "<th style='width: 5%'>Gender</th>";
        objDocument += "<th style='width: 9%'>DOB</th>";
        objDocument += "<th style='width: 8%'>State of Origin</th>";
        objDocument += "<th style='width: 10%'>Position</th>";
        objDocument += "<th style='width: 21%'>Department</th>";
        objDocument += "</tr>";

        $sn = 0;
        for (var i = 0; i < data.length; i++) {
          if (data[i].surname != null) {
            objDocument +=
              "<tr><td>" +
              ++$sn +
              "</td><td>" +
              data[i].applicationno +
              "</td><td>" +
              data[i].surname +
              " " +
              data[i].othernames +
              "</td><td>" +
              data[i].gender +
              "</td><td>" +
              data[i].dob +
              "</td><td>" +
              data[i].stateoforigin +
              "</td><td>" +
              data[i].applicationpost +
              "</td><td>" +
              data[i].department +
              "</td></tr>";
          }
        }

        var ctx = {
          worksheet: "Worksheet",
          table: objDocument,
        };

        var link = document.createElement("a");

        filename = category + "_" + Date.now();

        link.download = filename + ".xls";

        link.href = uri + base64(format(template, ctx));
        link.click();
      } else {
        // alert(data);
      }
    })
    .fail(function (xhr, status, error) {
      console.error(
        "An error occurred processing your request. Please try again:",
        error
      );
      alert("An error occurred processing your request. Please try again.");
    });
}

function Export2Word(category = "", filename = "") {
  var preHtml =
    "<html xmlns:o='urn:schemas-microsoft-com:office:office' xmlns:w='urn:schemas-microsoft-com:office:word' xmlns='http://www.w3.org/TR/REC-html40'><head><meta charset='utf-8'><title>FUTA E-RECRUITMENT FINALIZED APPLICANTS</title><!--[if gte mso 9]><xml><w:WordDocument><w:View>Print</w:View><w:Zoom>90</w:Zoom><w:DoNotOptimizeForBrowser/><w:ValidateAgainstSchemas/><w:SaveIfXMLInvalid>false</w:SaveIfXMLInvalid><w:IgnoreMixedContent>false</w:IgnoreMixedContent><w:AlwaysShowPlaceholderText>false</w:AlwaysShowPlaceholderText><w:Compatibility><w:BreakWrappedTables/><w:SnapToGridInCell/><w:WrapTextWithPunct/><w:UseAsianBreakRules/><w:DontGrowAutofit/></w:Compatibility></w:WordDocument><w:LatentStyles DefLockedState='false' LatentStyleCount='156'></w:LatentStyles></xml><![endif]--><style>@page Section1 {size:11in 8.5in;mso-page-orientation:landscape;margin:1.0in 1.0in 1.0in 1.0in;mso-header-margin:.5in;mso-footer-margin:.5in;mso-paper-source:0;}div.Section1 {page:Section1;}table {font-family: arial, sans-serif;border-collapse: collapse;width: 100%;font-size: 9pt;}td, th {border: 1px solid #dddddd;text-align: left;padding: 4px;}tr:nth-child(even) {background-color: #f2f2f2;}</style></head><body><div class='Section1'>";
  var postHtml = "</div></body></html>";

  let formdata = "category=" + category + token;
  let url = site_base_url + "exp2word";
  $.post(url, formdata)
    .done(function (feedback) {
      let data = $.parseJSON(feedback);
      if (data != "") {
        //build document to convert to word
        $("#applicants_record_to_word").val("");
        var schoolName = "FUTA E-RECRUITMENT FINALIZED APPLICANTS";
        var objDocument = "<h2><center>" + schoolName + "<center></h2>";
        objDocument += "<table>";
        objDocument += "<tr>";
        objDocument += "<th style='width: 4%'>#</th>";
        objDocument += "<th style='width: 15%'>Application No</th>";
        objDocument += "<th style='width: 20%'>Fullname</th>";
        objDocument += "<th style='width: 5%'>Gender</th>";
        objDocument += "<th style='width: 9%'>DOB</th>";
        objDocument += "<th style='width: 8%'>State of Origin</th>";
        objDocument += "<th style='width: 10%'>Position</th>";
        objDocument += "<th style='width: 21%'>Department</th>";
        objDocument += "</tr>";
        $sn = 0;
        for (var i = 0; i < data.length; i++) {
          if (data[i].surname != null) {
            objDocument +=
              "<tr><td>" +
              ++$sn +
              "</td><td>" +
              data[i].applicationno +
              "</td><td>" +
              data[i].surname +
              " " +
              data[i].othernames +
              "</td><td>" +
              data[i].gender +
              "</td><td>" +
              data[i].dob +
              "</td><td>" +
              data[i].stateoforigin +
              "</td><td>" +
              data[i].applicationpost +
              "</td><td>" +
              data[i].department +
              "</td></tr>";
          }
        }
        objDocument += "</table>";
        objDocument +=
          "<p style='float:right;'>Developed by CRC, FUTA, 2025...</p>";

        $("#applicants_record_to_word").html(objDocument);

        var html =
          preHtml +
          document.getElementById("applicants_record_to_word").innerHTML +
          postHtml;

        var blob = new Blob(["\ufeff", html], {
          type: "application/msword",
        });

        // Specify link url
        var url =
          "data:application/vnd.ms-word;charset=utf-8," +
          encodeURIComponent(html);

        // Specify file name
        filename = category + "_" + Date.now();

        filename = filename ? filename + ".doc" : "document.doc";

        // Create download link element
        var downloadLink = document.createElement("a");

        document.body.appendChild(downloadLink);

        if (navigator.msSaveOrOpenBlob) {
          navigator.msSaveOrOpenBlob(blob, filename);
        } else {
          // Create a link to the file
          downloadLink.href = url;

          // Setting the file name
          downloadLink.download = filename;

          //triggering the function
          downloadLink.click();
        }

        document.body.removeChild(downloadLink);
      } else {
        console.log("some error");
        // alert(data);
      }
    })
    .fail(function (xhr, status, error) {
      console.error(
        "An error occurred processing your request. Please try again:",
        error
      );
      alert("An error occurred processing your request. Please try again.");
    });
}

function oralresult(getstr) {
  let linkurl = site_base_url + "showapporalresult?oralref=" + getstr;
  let prnwindow = window.open(linkurl, "_blank");
}

//# ---------------------------#
//# OBAZI IFEANYICHUKWU OBAZI  #
//# ---------------------------#
onload = startup();

function startup() {
  $("#btnRemoveAll").hide();
  $("#rcode").hide();
}

// OBAZI'SDOCUMENT READY
//-------------------------
$(document).ready(function () {
  pageref = $("#pageref").val().trim();
  if (pageref == "academiceligibility") {
    getalladvertiseddepts();
    getalltertiarycert();
    var $pub = $("#pubNumberGroup");
    var $profforg = $("#profforgs");

    $pub.hide();
    $profforg.hide();

    $("#prfmember").on("change", function () {
      let profforg = $(this).val();
      if (profforg === "YES") {
        $("#profforgs").show();
      } else {
        $("#profforgs").hide();
        $("#proffessionalorg").val("");
      }
    });
    // Watch for changes
    $("#publication").on("change", function () {
      let pub = $(this).val();
      if (pub === "YES") {
        $("#pubNumberGroup").show();
      } else {
        $("#pubNumberGroup").hide();
        $("#noofpub").val("");
      }
    });

    // WHEN DEPARTMENT CHANGES → LOAD POSITIONS
    $("#department").on("change", function () {
      var gtdept = $(this).val().trim();
      getallpositions(gtdept);
    });
  } else if (pageref == "positionset") {
    getallcategories();
    getalldepartments();
    getallpositions();
    loadadvertisedpositions();
  } else if (pageref == "establishedpositions") {
    getalltertiarygrade();
    getalldepartments();
    getAllSubjects();
    DataTableAllEstablishedpositions();
    clearpsitionfrm();
  } else if (pageref == "regime") {
    DataTableAllRegimes();
    clearregimefrm();
  }
  // Add/Update Regime BUTTON MANAGER
  $("#saveregime").click(function () {
    let regimeyear = $("#regimeyear").val().trim();
    let advertstart = $("#regimeadvertstart").val().trim();
    let advertend = $("#regimeadvertend").val().trim();
    let regimestart = $("#regimestart").val().trim();
    let regimeend = $("#regimeend").val().trim();

    // Field validations
    if (!regimeyear) {
      $("#anymsg").html("Please select the regime year.");
      $("#openanydialog").trigger("click");
      return;
    }
    if (!advertstart) {
      $("#anymsg").html("Please select the Regime Advert Start date.");
      $("#openanydialog").trigger("click");
      return;
    }
    if (!advertend) {
      $("#anymsg").html("Please select the Regime Advert End date.");
      $("#openanydialog").trigger("click");
      return;
    }
    if (new Date(advertstart) > new Date(advertend)) {
      $("#anymsg").html("Regime Advert Start cannot be later than Advert End.");
      $("#openanydialog").trigger("click");
      return;
    }
    if (!regimestart) {
      $("#anymsg").html("Please select the Regime Start date.");
      $("#openanydialog").trigger("click");
      return;
    }
    if (!regimeend) {
      $("#anymsg").html("Please select the Regime End date.");
      $("#openanydialog").trigger("click");
      return;
    }
    if (new Date(regimestart) > new Date(regimeend)) {
      $("#anymsg").html("Regime Start cannot be later than Regime End.");
      $("#openanydialog").trigger("click");
      return;
    }

    // Confirmation dialog
    $("#btnyes").val(9);
    $("#anyyesnomsg").html("Do you want to Save or Update this Regime record?");
    $("#openanyyesnodialog").trigger("click");
  });
  /* ADVERTISED POSITION FORM CLEAR */
  $("#btnclearreg").click(function () {
    clearregimefrm();
  });
  /* ADD/UPDATE ESTABLISHED POSITIONS BUTTON MANAGER */
  $("#savestablishedpositions").click(function () {
    let code = $("#establishedpositioncode").val().trim();
    let name = $("#establishedpositionname").val().trim();
    let dept = $("#department").val().trim();

    // ✅ Validation checks
    if (code === "" || code === null) {
      $("#anymsg").html("Please enter the Established Position Code.");
      $("#openanydialog").trigger("click");
      return;
    }

    if (name === "" || name === null) {
      $("#anymsg").html("Please enter the Established Position Name.");
      $("#openanydialog").trigger("click");
      return;
    }

    if (dept === "" || dept === null) {
      $("#anymsg").html("Please select the Domiciled Department.");
      $("#openanydialog").trigger("click");
      return;
    }

    

    // ✅ Confirm before saving
    $("#btnyes").val(9);
    $("#anyyesnomsg").html(
      "Are you sure you want to save/update this position information?"
    );
    $("#openanyyesnodialog").trigger("click");
  });
  /* ADVERTISED POSITION FORM CLEAR */
  $("#btnclearreg").click(function () {
    clearpsitionfrm();
  });
  /* Optional: Clear form function */
  function clearpsitionfrm() {
    $("#establishedpositioncode").val("");
    $("#establishedpositionname").val("");
    $("#department").val("");
  }
  /* ADVERTISED POSITION FORM CLEAR */
  $("#btnclearestablishedposition").click(function () {
    clearepositionfrm();
  });
  /* ADD/UPDATE Eligibility BUTTON MANAGER */
  $("#btnsaveelig").click(function () {
    let applicationpost = $("#applicationpost").val().trim();
    let department = $("#department").val().trim();
    let tertiarycert = $("#tertiarycert").val().trim();
    let passlevel = $("#passlevel").val().trim();
    let teachingexp = $("#teachingexp").val().trim();
    let phdreg = $("#phdreg").val().trim();
    let prfmember = $("#prfmember").val().trim();
    let publication = $("#publication").val().trim();
    // let noofpub				=	$("#noofpub").val().trim();
    let postgradsuperv = $("#postgradsuperv").val().trim();

    if (
      applicationpost == "" ||
      department == "" ||
      tertiarycert == "" ||
      passlevel == "" ||
      teachingexp == "" ||
      phdreg == "" ||
      prfmember == "" ||
      publication == "" ||
      postgradsuperv == ""
    ) {
      $("#anymsg").html("One or more important fields are empty");
      $("#openanydialog").trigger("click");
      return;
    }

    $("#btnyes").val(1);
    $("#anyyesnomsg").html("Do you want to Save this eligibility record?");
    $("#openanyyesnodialog").trigger("click");
  });
  /* ADD/UPDATE ADVERTISED POSITION BUTTON MANAGER */
  $("#btnsavepost").click(function () {
    let departmentname = $("#department").val().trim();

    // Collect checked positions
    let positions = [];
    $("input[name='positions[]']:checked").each(function () {
      positions.push($(this).val());
    });

    // Validation
    if (departmentname === "" || positions.length === 0) {
      $("#anymsg").html("One or more important fields are empty");
      $("#openanydialog").trigger("click");
      return;
    }

    // Confirm before saving
    $("#btnyes").val(2);
    $("#anyyesnomsg").html(
      "Are you sure you want to save/update this position information?"
    );
    $("#openanyyesnodialog").trigger("click");
  });
  /* loading No of compulsory subjects base change of this select input  */
  $("#noofcompulsorysubjects").change(function () {
    loadCompulsorySubjects();
  });
});

//# ---------------------------#
//#       REGIME SET UP      #
//# ---------------------------#
// Save REGIME Status
function saveregime() {
  let url = site_base_url + "addregime";
  let formdata = $("#save-form").serialize() + token;

  $.post(url, formdata)
    .done(function (feedback) {

      let data = $.parseJSON(feedback);
      if (data.status == 0) {
        $("#csrf_test_name").val(data.token);
        $("#anymsg").html(data.message);
        $("#openanydialog").trigger("click");
      } else if (data.status == 1) {
        $("#csrf_test_name").val(data.token);
        $("#anymsg").html(data.message);
        $("#openanydialog").trigger("click");
        $("#rcode").hide();
        clearregimefrm();
        DataTableAllRegimes();
      } else {
        alert("Unexpected response: " + feedback);
      }
    })
    .fail(function (xhr, status, error) {
      console.error("Error saving eligibility:", error);
      alert("An error occurred while saving. Please try again.");
    });
}
function DataTableAllRegimes() {
  var url = site_base_url + "fetchregimes";
  $("#sample_1").dataTable().fnDestroy();
  var dtable = $("#sample_1").dataTable({
    //"aaSorting": [[1, 'desc']],
    aLengthMenu: [
      [10, 15, 30, -1],
      [10, 15, 30, "All"],
    ],
    // set the initial value
    iDisplayLength: 10,
    sAjaxSource: url,
    fnRowCallback: function (nRow, aData, iDisplayIndex, iDisplayIndexFull) {
      // Row click
      $(nRow).on("click", function () {
        fetchrecord(aData[0]);
      });
    },
  });
  window.scrollTo(0, 0);
}
//EDIT regime
function editregime(getref) {




  // $getref = $row->regimeid . "~" . $row->regimecode . "~" . $row->regimeyear. "~" . $row->advertstart. "~" . $row->advertend. "~" . $row->regimestart. "~" . $row->regimeend;
  let rowarr = getref.split("~");
  let regimeid = rowarr[0];
  let regimecode = rowarr[1];
  let regimeyear = rowarr[2];
  let advertstart = rowarr[3];
  let advertend = rowarr[4];
  let regimestart = rowarr[5];
  let regimeend = rowarr[6];

  // Populate fields
  $("#regimeid").val(regimeid);
  $("#regimecode").val(regimecode);
  $("#regimeyear").val(regimeyear);
  $("#regimeadvertstart").val(advertstart);
  $("#regimeadvertend").val(advertend);
  $("#regimestart").val(regimestart);
  $("#regimeend").val(regimeend);
  $("#rcode").show();
  $("#saveregime").html("Update");

  // Refresh the selected list (table + label)
  updateSelectedPositions();

  // Optionally open dropdown so user sees what’s loaded
  $("#positionDropdown").show();
}
/* Clear regime form function */
function clearregimefrm() {
  $("#regimeid").val("");
  $("#regimecode").val("");
  $("#regimeyear").val("");
  $("#regimeadvertstart").val("");
  $("#regimeadvertend").val("");
  $("#regimestart").val("");
  $("#regimeend").val("");
  $("#saveregime").html("Save");
}
/* Close regime*/
function closeregime(getreg) {
  selectedregime = getreg;
  var msg = "Are you sure you want to close " + getreg + " regime ?";
  $("#anyyesnomsg").text(msg);
  $("#btnyes").val(11);
  $("#openanyyesnodialog").trigger("click");
}
function closethisreg() {
  var targeturl = site_base_url + "closeregime";
  var formData = "regimecode=" + selectedregime + token;
  $.post(targeturl, formData).done(function (data) {
    var row = $.parseJSON(data);
    if (row.response == 1) {
      $("#csrf_test_name").val(data.token);
      $("#anymsg").text(row.message);
      $("#openanydialog").trigger("click");
      DataTableAllRegimes();
      clearregimefrm();
    } else if (row.response == -1) {
      $("#csrf_test_name").val(row.token);
      $("#anymsg").text(row.message);
      $("#mdlbtninfo").trigger("click");
    } else {
      alert("Something went wrong");
    }
  });
}
/* Reopen regime */
function reopenregime(getreg) {
  selectedregime = getreg;
  var msg = "Are you sure you want to reopen " + getreg + " regime ?";
  $("#anyyesnomsg").text(msg);
  $("#btnyes").val(10);
  $("#openanyyesnodialog").trigger("click");
}
function reopenthisregime() {
  var targeturl = site_base_url + "reopenregime";
  var formData = "regimecode=" + selectedregime + token;
  $.post(targeturl, formData).done(function (data) {
    var row = $.parseJSON(data);
    if (row.response == 1) {
      $("#csrf_test_name").val(data.token);
      $("#anymsg").text(row.message);
      $("#openanydialog").trigger("click");
      DataTableAllRegimes();
      clearregimefrm();
    } else if (row.response == -1) {
      $("#csrf_test_name").val(row.token);
      $("#anymsg").text(row.message);
      $("#mdlbtninfo").trigger("click");
    } else {
      alert("Something went wrong");
    }
  });
}

//# ---------------------------------------#
//#       Established Position SET UP      #
//# ---------------------------------------#
//#--------------- DEPARTMENT REQUIREMENT --------------------#//
//Fetching all advertised DEPARTMENTS for select options(positon set up)
function getalldepartments() {
  $(".department").empty();
  $(".department").append("<option value=''>NONE</option>");
  let url = site_base_url + "alldepartments2";
  $.getJSON(url, function (data) {
    console.log(data);
    for (i = 0; i < data.length; i++) {
      let deptid = data[i].departmentcode;
      let deptname = data[i].departmentname;
      let opt =
        "<option value='" +
        deptid.toUpperCase() +
        "'>" +
        deptname.toUpperCase() +
        "</option>";
      $(".department").append(opt);
    }
  }).fail(function (xhr, status, error) {
    console.error("Error loading departments:", error);
  });
}
//#--------------- O LEVEL REQUIREMENT --------------------#//
// Get All subjects (O level requirement)
function getAllSubjects() {
  $("#subjectDropdown").empty();
  $("#subjectDropdown").append("<option value=''>NONE</option>");

  let url = site_base_url + "getsubjects";
  $.getJSON(url, function (data) {
    for (i = 0; i < data.length; i++) {
      let scode = data[i].subjectcode;
      let sname = data[i].subjectname;
      let opt =
        "<option value='" + scode + "'>" + sname.toUpperCase() + "</option>";
      $("#subjectDropdown").append(opt);
    }
  }).fail(function (xhr, status, error) {
    console.error("Error loading subjects:", error);
  });
}
// AUTO-GENERATE ROWS Based on Number of compulsory subject Selected (O level requirement)
function loadCompulsorySubjects() {
  $("#subjectContainer").empty();

  let no = $("#noofcompulsorysubjects").val();
  if (no === "") return;

  for (let i = 1; i <= no; i++) {
    addSubjectRow(i);
  }
}
// ADD SUBJECT ROW
function addSubjectRow() {
  let rowNo = $("#subjectContainer .subjectRow").length + 1;

  let row = "";
  row += "<div class='row-fluid subjectRow' data-row='" + rowNo + "'>";

  /** SUBJECT SELECT **/
  row += "   <div class='span5'>";
  row += "       <div class='control-group'>";
  row +=
    "           <label class='control-label'>COMPULSORY SUBJECT " +
    rowNo +
    "</label>";
  row += "           <div class='controls'>";
  row +=
    "               <select class='m-wrap span12 subjectSelect' onchange='refreshSubjectLists();'></select>";
  row += "           </div>";
  row += "       </div>";
  row += "   </div>";

  /** GRADE SELECT **/
  row += "   <div class='span5'>";
  row += "       <div class='control-group'>";
  row += "           <label class='control-label'>GRADE</label>";
  row += "           <div class='controls'>";
  row += "               <select class='m-wrap span12 gradeSelect'>";
  row += "                   <option value='CREDIT'>CREDIT</option>";
  row += "                   <option value='DISTINCTION'>DISTINCTION</option>";
  row += "                   <option value='PASS'>PASS</option>";
  row += "               </select>";
  row += "           </div>";
  row += "       </div>";
  row += "   </div>";

  /** REMOVE BUTTON (Perfectly aligned) **/
  row += "   <div class='span2'>";
  row += "       <div class='control-group'>";
  row += "           <label class='control-label'>&nbsp;</label>";
  row += "           <div class='controls'>";
  row += "               <button type='button' class='btn red span12' ";
  row +=
    "                       onclick='removeSubjectRow(this)'>REMOVE</button>";
  row += "           </div>";
  row += "       </div>";
  row += "   </div>";

  row += "</div>";

  $("#subjectContainer").append(row);

  loadSubjectsIntoDropdown(rowNo);
  updateNoOfSubjectsSelect();
}
// REMOVE SUBJECT ROW
function removeSubjectRow(button) {
  $(button).closest(".subjectRow").remove();

  let remainingRows = $("#subjectContainer .subjectRow");

  if (remainingRows.length > 0) {
    // Re-number remaining rows
    remainingRows.each(function (index) {
      $(this).attr("data-row", index + 1);

      // FIX: Only update the first label (subject label)
      $(this)
        .find(".control-label")
        .first()
        .text("COMPULSORY SUBJECT " + (index + 1));
    });
  } else {
    // RESET EVERYTHING WHEN ALL ROWS ARE REMOVED
    $("#noofcompulsorysubjects").html("<option value=''>--Select--</option>");
    for (let i = 1; i <= 9; i++) {
      $("#noofcompulsorysubjects").append(
        "<option value='" + i + "'>" + i + "</option>"
      );
    }

    $("#subjectContainer").html("");

    return;
  }

  refreshSubjectLists();
  updateNoOfSubjectsSelect();
}
// UPDATE THE NUMBER SELECT
function updateNoOfSubjectsSelect() {
  let count = $("#subjectContainer .subjectRow").length;
  $("#noofcompulsorysubjects").val(count);
}
// LOAD SUBJECTS INTO A SPECIFIC ROW
function loadSubjectsIntoDropdown(rowNo) {
  let row = $(".subjectRow[data-row='" + rowNo + "']");
  let dropdown = row.find(".subjectSelect");

  dropdown.empty();
  dropdown.append("<option value=''>--Select Subject--</option>");

  let url = site_base_url + "getsubjects";

  $.getJSON(url, function (data) {
    data.forEach(function (item) {
      dropdown.append(
        "<option value='" +
          item.subjectcode +
          "'>" +
          item.subjectname.toUpperCase() +
          "</option>"
      );
    });
  });
}
//REFRESH ALL DROPDOWNS (NO DUPLICATES)
function refreshSubjectLists() {
  let selectedSubjects = [];

  $(".subjectSelect").each(function () {
    let val = $(this).val();
    if (val !== "") selectedSubjects.push(val);
  });

  $(".subjectSelect").each(function () {
    let current = $(this).val();

    $(this)
      .find("option")
      .each(function () {
        let optionVal = $(this).val();

        if (optionVal === "") return;

        if (selectedSubjects.includes(optionVal) && optionVal !== current) {
          $(this).hide();
        } else {
          $(this).show();
        }
      });
  });
}
//#--------------- TERTIARY LEVEL REQUIREMENT --------------------#//
// Load tertiarygrade
function getalltertiarygrade() {
  $("#tertiarygrade").empty();
  let opt = "<option value=''>NONE</option>";
  $("#tertiarygrade").append(opt);
  let url = site_base_url + "fetctgrade";
  $.getJSON(url, function (data) {
    for (i = 0; i < data.length; i++) {
      let opt =
        "<option value='" +
        data[i].tertiarygradecode +
        "'>" +
        data[i].tertiarygradename +
        "</option>";
      $("#tertiarygrade").append(opt);
    }
  });
}
// Load tertiarygradelevels
function getalltertiarygradelevel(grade) {
  $("#tertiarypasslevel").empty();
  if (grade == "") {
    let opt = "<option value=''>NONE</option>";
    $("#tertiarypasslevel").append(opt);
  }
  let url = site_base_url + "fetctgradelevel?getgrade=" + grade;
  $.getJSON(url, function (data) {
    if (data == 0) {
      $("#tertiarypasslevel").append("<option value=''>NONE</option>");
      return;
    }
    for (i = 0; i < data.length; i++) {
      let opt =
        "<option value='" +
        data[i].tertiarygradelevelname.toUpperCase() +
        "'>" +
        data[i].tertiarygradelevelname.toUpperCase() +
        "</option>";
      $("#tertiarypasslevel").append(opt);
    }
  });
}

	// Save Established Positions
	function saveestablishedposition() {
		let url = site_base_url + "addestablishedpositions";
		let formdata = $("#save-form").serialize() + token;

		$.post(url, formdata).done(function(feedback) {
			let data = $.parseJSON(feedback);
			if (data.status == 0) {
				$("#csrf_test_name").val(data.token);
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");
			} else if (data.status == 1) {
				$("#csrf_test_name").val(data.token);;
				$("#anymsg").html(data.message);
				$("#openanydialog").trigger("click");
				$('#save-form')[0].reset()
				$("#savestablishedpositions").html("Save");
				DataTableAllEstablishedpositions();
				clearepositionfrm();
			} else {
				alert("Unexpected response: " + feedback);
			}
		})
		.fail(function(xhr, status, error) {
			console.error("Error saving eligibility:", error);
			alert("An error occurred while saving. Please try again.");
		});
	}
	
	function DataTableAllEstablishedpositions(){
		var url = site_base_url + "fetchestablishedpositions";	
		$('#sample_1').dataTable().fnDestroy();
		var dtable = $('#sample_1').dataTable({
			//"aaSorting": [[1, 'desc']],
			"aLengthMenu": [
				[10, 15, 30,  -1], 
				[10, 15, 30, "All"] 
			],
			// set the initial value
			"iDisplayLength": 10,    
			sAjaxSource: url,
			fnRowCallback: function( nRow, aData, iDisplayIndex, iDisplayIndexFull ){
				// Row click
				$(nRow).on('click', function(){
					fetchrecord(aData[0]);
				});
			} 
		});     
		window.scrollTo(0,0);
	}
	//EDIT established Positions
	function editdeptpositions(getref) {
		// $getref = $row->establishedpositionid . "~" . $row->establishedpositioncode . "~" . $row->establishedpositionname. "~" . $row->domicileddepartment;

		let rowarr 					 = getref.split("~");
		let establishedpositionid 	 = rowarr[0];
		let establishedpositioncode  = rowarr[1];
		let establishedpositionname  = rowarr[2];
		let domicileddepartment 	 = rowarr[3];

		// Populate fields
		$("#establishedpositionid").val(establishedpositionid);
		$("#establishedpositioncode").val(establishedpositioncode);
		$("#establishedpositionname").val(establishedpositionname);
		$("#department").val(domicileddepartment);
		
		$("#savestablishedpositions").html("Update");

		// Refresh the selected list (table + label)
		updateSelectedPositions();

		// Optionally open dropdown so user sees what’s loaded
		$("#positionDropdown").show();
	}
	/* Clear form function */
	function clearepositionfrm() {
		
		$("#establishedpositionid").val('0');
		$("#establishedpositioncode").val('');
		$("#establishedpositionname").val('');
		$("#department").val('');
		$("#savestablishedpositions").text("Save");
	}
