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

/* TAB CONTROL MANAGER */
function tabcontr(tabid) {
  let selectedtab = "#tab" + tabid;
  if (tabid > 1) {
    let tabbefore = tabid - 1;
    let tabcnt = tabid + 1;
    /* close all tab before the selected tab */
    for (i = 1; i <= tabbefore; i++) {
      let nexttab = "#tab" + i;
      $(nexttab).hide();
    }
    /* close all tab after the selected tab */
    for (i = tabcnt; i <= 8; i++) {
      let nexttab = "#tab" + i;
      $(nexttab).hide();
    }
  } else {
    for (i = 2; i <= 8; i++) {
      let nexttab = "#tab" + i;
      $(nexttab).hide();
    }
  }
  $(selectedtab).show();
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
  if (pageref == "nonteachingeligibility") {
    loadNonTeachingDepartments();
    // change event to update positions when department changes
    $(document).on("change", "#department", function () {
      getPositionsBasedOnDepartment();
    });
    getolevelgrades();
    getaddrequirement();
    // getalldepartments();
    // getpositions();
    getexambody();
    gettertiary();
    getpasslevel();
    getsubjects();
  } else if (pageref == "positionsetup") {
    getalldepartments();
    getallpositions();
  }
});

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
                       name="adrequirement[]" 
                       id="req_${data[i].additionalrequirementid}" 
                       value="${data[i].additionalrequirementid}"></td>
            <td><label for="req_${data[i].additionalrequirementid}">${data[i].additionalrequirement}</label></td>
          </tr>
        `;
      }
      html += `</tbody></table>`;
      $("#adrequirementContainer").append(html);
    }
  });
}

function loadNonTeachingDepartments() {
  $("#department")
    .empty()
    .append("<option value=''>Select Department</option>");
  let url = site_base_url + "loadntd";
  $.getJSON(url, function (data) {
    for (let i = 0; i < data.length; i++) {
      let opt =
        "<option value='" +
        data[i].name.toUpperCase() +
        "'>" +
        data[i].name.toUpperCase() +
        "</option>";
      $("#department").append(opt);
    }
  });
}

// Function to load positions based on selected department
function getPositionsBasedOnDepartment() {
  $("#position").empty().append("<option value=''>Select Position</option>");
  let department = $("#department").val();
  if (!department) return;
  let url = site_base_url + "loadpstbd";
  $.getJSON(url, { dept: department }, function (data) {
    if (data.length > 0) {
      for (let i = 0; i < data.length; i++) {
        let opt =
          "<option value='" +
          data[i].description.toUpperCase() +
          "'>" +
          data[i].description.toUpperCase() +
          "</option>";
        $("#position").append(opt);
      }
    }
  });
}

function getalldepartments() {
  $("#department").empty();
  let opt = "<option value=''></option>";
  $("#department").append(opt);
  let url = site_base_url + "loaddept";
  $.getJSON(url, function (data) {
    for (i = 0; i < data.length; i++) {
      let opt =
        "<option value='" +
        data[i].courseofstudyid +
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
      let id = data[i].id; // position ID from DB
      let desc = data[i].description.toUpperCase(); // position name
      let category = data[i].category.toUpperCase(); // category (Teaching / Non-Teaching)
      let checkbox = `
					<div class='form-check' style='margin-bottom:5px;'>
						<label>
							<input type='checkbox' class='form-check-input position-checkbox' 
								name='positions[]' value='${id}'
                data-desc='${desc}' 
                data-category='${category}'> ${desc} <small style='color:gray;'>(${category})</small>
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
        loadadvertisedpositions();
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
$("#department").change(function () {
  let departmentId = $(this).val();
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
});

function getexambody() {
  $("#exambody").empty();
  let opt = "<option value=''></option>";
  $("#exambody").append(opt);
  let url = site_base_url + "loadoleb";
  $.getJSON(url, function (data) {
    for (i = 0; i < data.length; i++) {
      let opt =
        "<option value='" +
        data[i].olevelexambody.toUpperCase() +
        "'>" +
        data[i].olevelexambody.toUpperCase() +
        "</option>";
      $("#exambody").append(opt);
    }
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
      selectBox.append("<option value=''></option>");
      for (j = 0; j < data.length; j++) {
        let opt =
          "<option value='" +
          data[j].grade.toUpperCase() +
          "'>" +
          data[j].grade.toUpperCase() +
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
      selectBox.append("<option value=''></option>");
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
      selectBox.append("<option value=''></option>");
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

function getsubjects() {
  $("#sub1").empty();
  let opt = "<option value=''></option>";
  $("#sub1").append(opt);
  let url = site_base_url + "loadsubject";
  $.getJSON(url, function (data) {
    // Loop through sub1 to sub2
    for (let i = 1; i <= 2; i++) {
      let selectBox = $("#sub" + i);
      selectBox.empty();
      selectBox.append("<option value=''></option>");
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

/* YES/NO DIALOG MANAGER */
function actionyesno(respond) {
  if (respond == 2) {
    saveeligibilitysetup();
  } else if (respond == 3) {
    saveposition();
  }
}
/* submit setup */
$("#btnsetup").click(function () {
  let department = $("#department").val().trim();
  // let position = $("#position").val().trim();
  let nositting = $("#nositting").val().trim();
  let noofsubjects = $("#noofsubjects").val().trim();
  let sub1 = $("#sub1").val().trim();
  let sub2 = $("#sub2").val().trim();
  let plevel1 = $("#plevel1").val().trim();
  let plevel2 = $("#plevel2").val().trim();

  if (
    department == "" ||
    position == "" ||
    nositting == "" ||
    noofsubjects == "" ||
    sub1 == "" ||
    sub2 == "" ||
    plevel1 == "" ||
    plevel2 == ""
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
function saveeligibilitysetup() {
  let url = site_base_url + "pushnonacadsetup";
  let csrfName = $("input[type=hidden]").attr("name");
  let csrfHash = $("input[type=hidden]").val();
  let formdata = $("#frmobj").serialize() + "&" + csrfName + "=" + csrfHash;
  $.post(url, formdata).done(function (feedback) {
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

function savepositionssetup() {
  let url = site_base_url + "pushpositionsetup";
  let csrfName = $("input[type=hidden]").attr("name");
  let csrfHash = $("input[type=hidden]").val();
  let formdata =
    $("#frmpositionobj").serialize() + "&" + csrfName + "=" + csrfHash;
  $.post(url, formdata).done(function (feedback) {
    let data = $.parseJSON(feedback);
    // $("#" + csrfName).val(data.token);
    if (data.status >= 0) {
      $("#csrf_test_name").val(data.token);
      $("#anymsg").html(data.message);
      $("#openanydialog").trigger("click");
      // resetForm();
      $("#positionReset").trigger("click");
    } else {
      alert(data.message);
    }
  });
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
