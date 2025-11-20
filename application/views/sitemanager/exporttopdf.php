<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Computer Resource Centre (CRC) FUTA</title>
        <!-- <style type="text/css">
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
                    /*size: A4 portrait; /* size: 21cm 29.7cm; */
                    size: A4 landscape; /* size: 21cm 29.7cm; */
                    width: 200mm;
                    margin-top: 0;
                    margin-left: 1mm;
                    margin-right: 0;
                }
            }
    		
    		/* @media print and (orientation: portrait) { */
    		@media print and (orientation: landscape) {
    			/* Your code for portrait orientation */
    		}		
    		
        </style> -->
        <style type='text/css'>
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

            table {
                font-family: arial, sans-serif;
                border-collapse: collapse;
                width: 100%;
            }

            td, th {
                border: 1px solid #dddddd;
                text-align: left;
                padding: 8px;
            }

            tr:nth-child(even) {
                background-color: #dddddd;
            }
            
        </style>
    </head>
    <body>
        <div id="wrap">
            <div>
                <h2><center>FUTA E-RECRUITMENT FINALIZED APPLICANTS<center></h2>

                <div class="col">                 
                    <table>
                        <tr>
                            <th style='width: 4%'>#</th>
                            <th style='width: 15%'>Application No</th>
                            <th style='width: 20%'>Fullname</th>
                            <th style='width: 5%'>Gender</th>
                            <th style='width: 9%'>DOB</th>
                            <th style='width: 8%'>State of Origin</th>
                            <th style='width: 10%'>Position</th>
                            <th style='width: 21%'>Department</th>
                        </tr>

                        <?php 
                            if(!empty($finalized_applicants_record)){
                                $sn = 0;
                                foreach($finalized_applicants_record as $row){
                                    if($row->surname != ''){
                                        echo "<tr>
                                            <th style='width: 4%'>" . ++$sn . "</th>
                                            <th style='width: 15%'>" . $row->applicationno . "</th>
                                            <th style='width: 20%'>" . $row->surname . ' ' . $row->othernames . "</th>
                                            <th style='width: 5%'>" . $row->gender . "</th>
                                            <th style='width: 9%'>" . $row->dob . "</th>
                                            <th style='width: 8%'>" . $row->stateoforigin . "</th>
                                            <th style='width: 10%'>" . $row->applicationpost . "</th>
                                            <th style='width: 21%'>" . $row->department . "</th>
                                        </tr>";  
                                    }                                 
                                }
                            }
                        ?>
                    </table>
                </div>

                <div style="width:100%;">     
                    <table style="width: 50%">
                        <tr>
                            <td><button type="button" id="btnprint" style="width:50%; text-align:center;" onclick="printreport()">Print</button></td>
                            <td><button type="button" id="btnhome" style="width:50%; text-align:center;" onclick="backhome();">Go back</button> </td>
                        </tr>
                    </table>              
                </div>
            </div>
        </div>
    </body>
    <script>
        function backhome(){
            window.location.href = "<?= base_url() ?>loadfinalizedapps";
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