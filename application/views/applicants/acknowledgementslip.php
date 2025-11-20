<?php 
    if (!isset($_SESSION['applicantslip'])){
        echo "Please re-login to print your acknowledgement slip";
        exit;       
    }
    //header("Location: http://localhost/futaerecruitment/");
    //exit;
    $approw   = $_SESSION['applicantslip'];
    $passport = trim($approw['applicationno']).".jpg";
    $passport = str_ireplace("/", "", $passport);
    $userimg  = base_url() . "docuuploads/".$passport;
?>

<!DOCTYPE html>
<!--
<html moznomarginboxes mozdisallowselectionprint>
-->
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Computer Resource Centre (CRC) FUTA</title>
        <style type="text/css">
            body {
                font: 13px/1.5 'Helvetica Neue', Arial, 'Liberation Sans', FreeSans, sans-serif; /* 960.gs */
                background:#ffffff;
            }
            .col {
                width:200%;
                float:left;
            }
            .row {
                width: 70px;
            }

            fieldset {
                border:1px solid #474747;
                background:#ffffff; 
                -moz-border-radius:5px;
                -webkit-border-radius:5px;
                margin-bottom:10px;
            }
            legend {
                background:#474747;
                color:#fff;
                padding:3px 15px;
                -moz-border-radius:5px;
                -webkit-border-radius:5px;
                font-weight:bold;
            }
            #wrap {
                width:820px;
                padding:20px;
                margin:20px auto;
                background:#fff;
                border:1px solid #ccc;
                -moz-border-radius:10px;
                -webkit-border-radius:10px;
            }
            p {
                padding:2px;
            }
            label {
                display:inline-block;
                width:150px;
                font-weight:bold;
            }

            label:after {
                content: "";
            }


            input {
                display:inline-block; 
                width:40px;
                border:1px solid #ccc;
                padding:5px;
                margin:0;
                -moz-border-radius:5px;
                -webkit-border-radius:5px;
                text-align: left;
            }
            thead  td {
                text-align:center;
                font-weight:bold;
            }
            td + td > input {
                width:50px;
            }
            button {
                border:1px solid #474747;
                background:#ccc;
                -moz-border-radius:5px;
                -webkit-border-radius:5px;
                padding:10px;
                margin:10px;
                font-weight:bold;
                font-size:100%;
            }
            button:hover {
                background:#ececec;
                cursor:pointer;
            }

            .inputblock{
                background-color:#E6E6E6;
            }

            .remarks{
                background-color:Ivory;
                color:#800000;
                width:180px;
                font:Tahoma;
            }
            h1 {
                color: #800000;
                text-align: center;
                text-decoration: underline;
            }
            #btnlogin{
                text-align: center;
                font-family: "Tahoma";
                background-color: #cce6e6;
                font-weight:bolder;
                height: 55px;
                width: 150px;
                border: 2px solid;
                border-bottom-left-radius: 4em;
            }

            #imgtag{
                text-align: center;
            }   

            @media print {
                @page {
                    size: A4 portrait; /* size: 21cm 29.7cm; */
                    width: 200mm;
                    margin-top: 0;
                    margin-left: 1mm;
                    margin-right: 0;
                }
            }
    		
    		@media print and (orientation: portrait) {
    			/* Your code for portrait orientation */
    		}		
    		
        </style>
    </head>
    <body>
        <div id="wrap">
            <div>
                <div id="imgtag">
                    <img src="<?php echo base_url() . 'assets/img/futalogo.png'; ?>" alt="" width="104" height="108">
                </div>
                <h1>FUTA 2025 ONLINE RECRUITMENT APPLICATION</h1>
                <p>
                <br>
                <fieldset>
                    <legend id="texthead">Applicant's Application Acknowledgement Slip</legend>
                    <div class="col">
                        <p>
                            <label for="name">APPLICATION NO:</label>
                            <input type="text" name="matricno" id="matricno" style="width:270px; background-color:#f5f5f5;" value="<?= $approw['applicationno'] ?>" readonly="true">
                        </p>
                        <p>
                            <label for="email">Surname</label>
                            <input type="text" name="surname" id="surname" style="width:270px; background-color:#f5f5f5;" value="<?= $approw['surname'] ?>" readonly="true">
                        </p>                        
                        <p>
                            <label for="email">Othernames</label>
                            <input type="text" name="othername" id="othername" style="width:270px; background-color:#f5f5f5;" value="<?= $approw['othernames'] ?>" readonly="true">
                        </p>
                        <p>
                            <label for="email">Position</label>
                            <input type="text" name="department" id="department" style="width:270px; background-color:#f5f5f5;" value="<?= $approw['applicationpost'] ?>" readonly="true">
                        </p>
                        <p>
                            <label for="email">Department</label>
                            <input type="text" name="currentlevel" id="currentlevel" style="width:270px; background-color:#f5f5f5;" value="<?= $approw['department'] ?>" readonly="true">
                        </p>
                        <p>
                            <label for="email">Phone No</label>
                            <input type="text" name="phoneno" id="phoneno" style="width:270px; background-color:#f5f5f5;" value="<?= $approw['gsmnumber'] ?>" readonly="true">
                        </p>                                        
                        <p>
                            <label for="email">Email Address</label>
                            <input type="text" name="emailaddress" id="emailaddress" style="width:270px; background-color:#f5f5f5;" value="<?= $approw['emailaddress'] ?>" readonly="true">
                        </p>        
                        <p>
                            <label for="email">Application Category</label>
                            <input type="text" name="trade1" id="trade1" style="width:270px; background-color:#f5f5f5;" value="<?= $approw['applicantcategory'] ?>" readonly="true">
                        </p>                                        
                    </div>  
                    <img src="<?= $userimg ?>" alt="" width="250" height="250" style="position: absolute;top: 310px;left: 1005px;">
                </fieldset>     
                <div style="width:100%;">     
                    <table style="width: 50%">
                        <tr>
                            <td><button type="button" id="btnprint" style="width:50%; text-align:center;" onclick="printreport()">Print</button></td>
                            <td><button type="button" id="btnhome" style="width:50%; text-align:center;" onclick="backhome();">Home</button> </td>
                        </tr>
                    </table>              
                </div>
            </div>
        </div>
        </body>
    <script>
        function backhome(){
            window.location.href = "<?= base_url() ?>applogout";
        }
        function printreport(){
            document.getElementById("btnhome").style.display = "none";
            document.getElementById("btnprint").style.display = "none";
            window.print();
           document.getElementById("btnhome").style.display = "block";
            document.getElementById("btnprint").style.display = "block";
         }            
    </script>       
</html>