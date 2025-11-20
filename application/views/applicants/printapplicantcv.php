<?php 
    $applicantcv = $_SESSION['applicantcv'];
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Curriculum Vitae - Oladunni Abimbola Johnson</title>
    <style>
     
	 var app_url = "<?php echo base_url(); ?>";

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f5f5;
            color: #333;
            line-height: 1.6;
            padding: 20px;
        }
        
        .cv-container {
            max-width: 900px;
            margin: 0 auto;
            background-color: white;
            padding: 40px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            border-radius: 5px;
        }
        
        header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #3498db;
            padding-bottom: 20px;
        }
        
        h1 {
            color: #2c3e50;
            font-size: 28px;
            margin-bottom: 5px;
        }
        
        h2 {
            color: #3498db;
            font-size: 20px;
            margin: 25px 0 15px;
            padding-bottom: 5px;
            border-bottom: 1px solid #eee;
        }
        
        .section {
            margin-bottom: 25px;
        }
        
        .personal-data {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        
        .data-item {
            margin-bottom: 8px;
        }
        
        .data-label {
            font-weight: bold;
            color: #2c3e50;
        }
        
        .education-item, .work-item {
            margin-bottom: 15px;
            padding-left: 15px;
            border-left: 3px solid #3498db;
        }
        
        .institution, .position {
            font-weight: bold;
            color: #2c3e50;
        }
        
        .date {
            color: #7f8c8d;
            font-style: italic;
            margin-bottom: 5px;
        }
        
        .references {
            display: grid;
            grid-template-columns: 1fr;
            gap: 15px;
        }
        
        .reference-item {
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }
        
        .reference-name {
            font-weight: bold;
            color: #2c3e50;
        }
        
        .reference-position {
            font-style: italic;
            margin-bottom: 5px;
        }
        
        @media (max-width: 600px) {
            .personal-data {
                grid-template-columns: 1fr;
            }
            
            .cv-container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="cv-container">
        <header>
            <h1><?= $applicantcv['biodata']->surname . ' ' . $applicantcv['biodata']->othernames; ?> </h1>
            <p>CURRICULUM VITAE</p>
        </header>
        
        <section class="section">
            <h2>PERSONAL DATA</h2>
            <div class="personal-data">
                <div class="data-item">
                    <span class="data-label">Name:</span> 
                    <span style=''><?= $applicantcv['biodata']->surname . ' ' . $applicantcv['biodata']->othernames; ?></span>
                </div><br>
                <div class="data-item">
                    <span class="data-label">Date of Birth:</span> <?= $applicantcv['biodata']->dob; ?>
                </div><br>
                <div class="data-item">
                    <span class="data-label">Local Government Area:</span> <?= $applicantcv['biodata']->lga; ?>
                </div><br>
                <div class="data-item">
                    <span class="data-label">State of Origin:</span> <?= $applicantcv['biodata']->stateoforigin; ?>
                </div><br>
                <div class="data-item">
                    <span class="data-label">Nationality:</span> <?= $applicantcv['biodata']->nationality; ?>
                </div><br>
                <div class="data-item">
                    <span class="data-label">Sex:</span> <?= $applicantcv['biodata']->gender; ?>
                </div><br>
                <div class="data-item">
                    <span class="data-label">Marital Status:</span> <?= $applicantcv['biodata']->maritalstatus; ?>
                </div><br>
                <div class="data-item">
                    <span class="data-label">Permanent Home Address:</span> <?= $applicantcv['biodata']->homeaddress; ?>
                </div><br>
                <div class="data-item">
                    <span class="data-label">E-Mail Address:</span> <?= $applicantcv['biodata']->emailaddress; ?>
                </div><br>
                <div class="data-item">
                    <span class="data-label">GSM Number:</span> <?= $applicantcv['biodata']->gsmnumber; ?>
                </div>
            </div>
        </section>
        
        <section class="section">
            <h2>EDUCATIONAL INSTITUTIONS ATTENDED</h2>
            <?php
                if(!empty($applicantcv['education'])){
                    $educations = $applicantcv['education'];
                    foreach($educations as $education){
                        echo "<div class='education-item'>
                                <div class='institution'> $education->institution</div>
                                <div class='date'> $education->yearfrom - $education->yearto </div>
                              </div>";
                    }
                }else{
                    echo 'No educational institutions attended data available.';
                }
            ?>
        </section>
        
        <section class="section">
            <h2>ACADEMIC/PROFESSIONAL QUALIFICATIONS</h2>
            <?php
                if(!empty($applicantcv['academics'])){
                    $academics = $applicantcv['academics'];
                    foreach($academics as $academic){
                        echo "<div class='education-item'>
                            <div class='institution'>$academic->qualification. ($academic->classgrade) Computer Science</div>
                            <div class='date'>$academic->awardyear</div>
                        </div>";
                    }
                }else{
                    echo 'No academic qualification data available.';
                }
            ?>
        </section>
        
        <section class="section">
            <h2>WORKING EXPERIENCE</h2>
            <?php
                if(!empty($applicantcv['employment'])){
                    $employments = $applicantcv['employment'];
                    foreach($employments as $employment){
                        echo "<div class='work-item'>
                            <div class='position'>$employment->organisation</div>
                            <div class='date'>$employment->yearfrom  - $employment->yearto</div>
                        </div>";
                    }
                }else{
                    echo 'No work experience data available.';
                }
            ?>            

        </section>
        
        <section class="section">
            <h2>EXTRA-CURRICULAR ACTIVITIES</h2>
            <?php
                if(!empty($applicantcv['extracurricularactivities'])){
                    $extracurricularactivities = $applicantcv['extracurricularactivities'];
                    foreach($extracurricularactivities as $extracurricularactivitie){
                        echo "<div class='work-item'>
                            <div class='position'>$extracurricularactivities->activity</div>
                        </div>";
                    }
                }else{
                    echo 'No extra curricular activities data available.';
                }
            ?>                 
        </section>
        
        <section class="section">
            <h2>NAMES AND ADDRESSES OF THREE REFEREES</h2>
            <div class="references">
                <?php
                    if(!empty($applicantcv['referees'])){
                        $referees = $applicantcv['referees'];
                        foreach($referees as $referee){
                            echo "<div class='reference-item'>
                                <div class='reference-name'>$referee->refereename</div>
                                <div class='reference-position'>$referee->contactaddress</div>
                                <div>$referee->emailaddress</div>
                                <div>$referee->gsmnumber</div>
                            </div>";

                        }
                    }else{
                        echo 'No referee data available.';
                    }
                ?> 
            </div>
        </section>
          <section class="section">
            <h5>NAME SIGNATURE</h5>
           <div class="data-item">
                    <span class="data-label"></span> <?= $applicantcv['biodata']->namesignature; ?>
                </div>
        </section>
    </div>
</body>
</html>
