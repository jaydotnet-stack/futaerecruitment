<?php
	error_reporting(0);
	session_start();
		
	class Applicantsmodel extends CI_Model {				
		protected  $token;
		protected  $applicationstatus;

		# -------------------
		# CONSTRUCTOR MANAGER
		#--------------------	
		public function __construct(){
			parent::__construct();
			$this->token =	$this->security->get_csrf_hash();
			$this->applicationstatus = "NULL";
			$sqlstr = "SELECT * FROM utilities WHERE id>=? LIMIT 1";
			$query  = $this->db->query($sqlstr,[1]);
			if ($query->num_rows() == 1){
				$this->applicationstatus = trim($query->row(0)->applicationstatus);
			}
		}
		# --------------------------
		# APPLICANT LOGIN VALIDATION
		#---------------------------
		public function applicantloginvalidation(){
			$_SESSION['appemail']	 	=	"";
			$_SESSION['appcategory']	=	"";
			$_SESSION['appaccesstag']	=	"AD";
			$_SESSION['appfullname']	=	"";	
			$lgnuserid 		= 	trim(strtolower($_POST['lgnuserid']));
			$lgnpassword 	= 	sha1(md5(trim($_POST['lgnpassword'])));
			$query 			= 	$this->db->get_where('applicantaccount', array('emailaddress'=>$lgnuserid));
			if ($query->num_rows() == 1){
				# Get the database Password
				# --------------------------
				$dbemail 		= trim($query->row(0)->emailaddress);
				$dbpassword 	= trim($query->row(0)->password);
				if($dbpassword==$lgnpassword && $dbemail==$lgnuserid){
					$_SESSION['appemail']	 	=	trim($query->row(0)->emailaddress);
					$_SESSION['appcategory']	=	trim($query->row(0)->applicationcategory);
					$_SESSION['appaccesstag']	=	"AG";
					$_SESSION['appfullname']	=	trim($query->row(0)->surname)."|".trim($query->row(0)->othernames)."|".trim($query->row(0)->phoneno1)."|".trim($query->row(0)->emailaddress)."|".trim($query->row(0)->applicationno);
					$appnostatus                =	$query->row(0)->appnostatus;
					$recordid					=	$query->row(0)->id;
					if ($appnostatus==0){
						if ($recordid>=1 && $recordid<10){
							$nextappno = "FUTA/APP/2005/0000".$recordid;
						}else if($recordid>=10 && $recordid<100){
							$nextappno = "FUTA/APP/2005/000".$recordid;
						}else if($recordid>=100 && $recordid<1000){
							$nextappno = "FUTA/APP/2005/00".$recordid;
						}else if($recordid>=1000 && $recordid<10000){
							$nextappno = "FUTA/APP/2005/0".$recordid;
						}else{
							$nextappno = "FUTA/APP/2005/".$recordid;
						}
						$sqlstrx = "UPDATE applicantaccount SET applicationno=?,appnostatus=? WHERE emailaddress=?";
						$queryx  = $this->db->query($sqlstrx,[$nextappno,1,$lgnuserid]);
					}
					$sqlstrx = "SELECT applicationno FROM applicantaccount WHERE emailaddress=?";
					$queryx  = $this->db->query($sqlstrx,[$lgnuserid]);
					if ($queryx->num_rows() == 1){
						$_SESSION['appformnumber'] = $queryx->row(0)->applicationno;
					}
					$response = [
						'token'	   	=> 	$this->token,
						'status' 	=> 	1,
						'message'	=>	'Access Granted'
					];					
				}else{
					$response = [
						'token'	   	=> 	$this->token,
						'status' 	=> 	0,
						'message'	=>	'Invalid Password'
					];	
				}
			}else{
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Invalid Email Address'
				];
			}	
			return json_encode($response);
		}
		# -----------------------
		# ADD/UPDATE TRANSACTIONS
		#------------------------
		public function applicationaccountcreator(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}

			extract($_POST);
			
			$email 		= trim(strtolower($accemail));
			$phoneno1 	= trim($accphoneno1);
			$phoneno2 	= trim($accphoneno2);
			$surname 	= trim(strtoupper($accsurname));
			$othernames = trim(strtoupper($accothernames));
			$password 	= sha1(md5(trim($accpassword1)));
			
			# Confirm the existence of Applicant's Email Address and Main Phone Number
			# ------------------------------------------------------------------------
			$sqlstr		= "SELECT * FROM applicantaccount WHERE emailaddress=? OR phoneno1=?";
			$query      = $this->db->query($sqlstr,[$email,$phoneno1]);
			if ($query->num_rows() == 1){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Duplicate Email Address or Phone Number not Allowed'
				];
				return json_encode($response);
				exit;				
			}

			# Format Applicant's Input into Array Format
			# ------------------------------------------
			$dataPush = [
				'emailaddress'			=>	$email,
				'phoneno1'				=>	$phoneno1,
				'phoneno2'				=>	$phoneno2,
				'surname'				=>	$surname,
				'othernames'			=>	$othernames,
				'password'				=>	$password,
				'applicationcategory'	=>	$appcategory
			];

			$this->db->trans_begin(); //Activate transaction 			
			try {
				$this->db->insert('applicantaccount', $dataPush);	 
			}
			catch(Exception $e) {
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Error while trying to save your record'
				];
				return json_encode($response);
				exit;				
			}		
			if ($this->db->trans_status() == FALSE)	{
				//Abort transaction
				//-----------------
				 $this->db->trans_rollback(); 
				 $response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Save Transaction Aborted'
				 ];
				 return json_encode($response);
				 exit; 	
			}else{
				//Commit Transaction
				//------------------
				$this->db->trans_commit();
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	1,
					'message'	=>	'Great! Account Creation successful'
				];
				return json_encode($response);
				exit;	
			}
			$this->db->trans_complete();
		}	
		public function addupdatepage1(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}
			extract($_POST);
			$dataPush = [
				'applicationno'		  =>	$applicationnumber,
				'surname'			  =>	$surname,
				'othernames'		  =>	$othernames,
				'placeofbirth'		  =>	$placeofbirth,
				'dob'				  =>	$dateofbirth,
				'gender'			  =>	$gender,
				'maritalstatus'		  =>	$maritalstatus,
				'nationality'		  =>	$nationality,
				'stateoforigin'		  =>	$stateoforigin,
				'lga'				  =>	$lga,
				'gsmnumber'			  =>	$gsmnumber,
				'emailaddress'		  =>	$emailaddress,
				'numberofchildren'	  =>	$numberofchildren,
				'childrenages'		  =>	$childrenages,
				'homeaddress'		  =>	$homeaddress,
				'postaladdress'		  =>	$postaladdress,
				'applicationpost'	  =>	$applicationpost,
				'department'		  =>	$department,
				'applicantcategory'	  =>	$applicantcategory
			];

			$this->db->trans_begin(); //Activate transaction 	
			try {
				$query 	= 	$this->db->get_where('applicantbiodata', array('applicationno'=>$applicationnumber));
				if ($query->num_rows() == 0){
					$this->db->insert('applicantbiodata', $dataPush);
				}else{
					$this->db->where('applicationno', $applicationnumber)->update('applicantbiodata',$dataPush);
				}
			}
			catch(Exception $e) {
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Error while trying to save your record'
				];
				return json_encode($response);
				exit;				
			}		
			if ($this->db->trans_status() == FALSE)	{
				//Abort transaction
				//-----------------
				 $this->db->trans_rollback(); 
				 $response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Save Transaction Aborted'
				 ];
				 return json_encode($response);
				 exit; 	
			}else{
				//Commit Transaction
				//------------------
				$this->db->trans_commit();
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	1,
					'message'	=>	'Great! Record Successfully Saved/Updated'
				];
				return json_encode($response);
				exit;	
			}
			$this->db->trans_complete();
		}
		public function addupdatepage2(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}
			extract($_POST);
			$dataPush = [
				'applicationno'	=>	$applicationnumber,
				'institution'	=>	$eduinstitution,
				'yearfrom'		=>	$attendyr1,
				'yearto'		=>	$attendyr2
			];
			$this->db->trans_begin(); //Activate transaction 	
			try {
				$query 	= 	$this->db->get_where('instituttionsattended', array('id'=>$institutionid));
				if ($query->num_rows() == 0){
					$this->db->insert('instituttionsattended', $dataPush);
				}else{
					$this->db->where('id',$institutionid)->update('instituttionsattended',$dataPush);
				}
			}
			catch(Exception $e) {
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Error while trying to save your record'
				];
				return json_encode($response);
				exit;				
			}		
			if ($this->db->trans_status() == FALSE)	{
				//Abort transaction
				//-----------------
				 $this->db->trans_rollback(); 
				 $response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Save Transaction Aborted'
				 ];
				 return json_encode($response);
				 exit; 	
			}else{
				//Commit Transaction
				//------------------
				$this->db->trans_commit();
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	1,
					'message'	=>	'Great! Record Successfully Added/Updated'
				];
				return json_encode($response);
				exit;	
			}
			$this->db->trans_complete();
		}
		public function addupdatepage3(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}
			extract($_POST);
			$dataPush = [
				'applicationno'				=>	$applicationnumber,
				'institution'				=>	$qualinstitution,
				'qualification'				=>	$qualification,
				'qualificationdescription'	=>	$qualificationdesc,
				'classgrade'				=>	$classgrade,
				'awardyear'					=>	$awardyear
			];
			$this->db->trans_begin(); //Activate transaction 	
			try {
				$query 	= 	$this->db->get_where('academicqualification', array('id'=>$qualid));
				if ($query->num_rows() == 0){
					$this->db->insert('academicqualification', $dataPush);
				}else{
					$this->db->where('id',$qualid)->update('academicqualification',$dataPush);
				}
			}
			catch(Exception $e) {
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Error while trying to save your record'
				];
				return json_encode($response);
				exit;				
			}		
			if ($this->db->trans_status() == FALSE)	{
				//Abort transaction
				//-----------------
				 $this->db->trans_rollback(); 
				 $response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Save Transaction Aborted'
				 ];
				 return json_encode($response);
				 exit; 	
			}else{
				//Commit Transaction
				//------------------
				$this->db->trans_commit();
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	1,
					'message'	=>	'Great! Record Successfully Added/Updated'
				];
				return json_encode($response);
				exit;	
			}
			$this->db->trans_complete();
		}		
		public function addupdatepage4(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}
			extract($_POST);
			$dataPush = [
				'applicationno'				=>	$applicationnumber,
				'awardingbody'				=>	$awardingbody,
				'qualificationdescription'	=>	$awardqualification,
				'yearofaward'				=>	$yearofaward
			];
			$this->db->trans_begin(); //Activate transaction 	
			try {
				$query 	= 	$this->db->get_where('professionalqualification', array('id'=>$proqualid));
				if ($query->num_rows() == 0){
					$this->db->insert('professionalqualification', $dataPush);
				}else{
					$this->db->where('id',$proqualid)->update('professionalqualification',$dataPush);
				}
			}
			catch(Exception $e) {
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Error while trying to save your record'
				];
				return json_encode($response);
				exit;				
			}		
			if ($this->db->trans_status() == FALSE)	{
				//Abort transaction
				//-----------------
				 $this->db->trans_rollback(); 
				 $response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Save Transaction Aborted'
				 ];
				 return json_encode($response);
				 exit; 	
			}else{
				//Commit Transaction
				//------------------
				$this->db->trans_commit();
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	1,
					'message'	=>	'Great! Record Successfully Added/Updated'
				];
				return json_encode($response);
				exit;	
			}
			$this->db->trans_complete();
		}	
		public function addupdatepage4b(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}
			extract($_POST);
			$dataPush = [
				'applicationno'		=>	$applicationnumber,
				'description'		=>	$distinction,
				'distinctionyear'	=>	$distinctionyear,
				'remarks'			=>	$remarks
			];
			$this->db->trans_begin(); //Activate transaction 	
			try {
				$query 	= 	$this->db->get_where('distinctions', array('id'=>$distinctionid));
				if ($query->num_rows() == 0){
					$this->db->insert('distinctions', $dataPush);
				}else{
					$this->db->where('id',$distinctionid)->update('distinctions',$dataPush);
				}
			}
			catch(Exception $e) {
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Error while trying to save your record'
				];
				return json_encode($response);
				exit;				
			}		
			if ($this->db->trans_status() == FALSE)	{
				//Abort transaction
				//-----------------
				 $this->db->trans_rollback(); 
				 $response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Save Transaction Aborted'
				 ];
				 return json_encode($response);
				 exit; 	
			}else{
				//Commit Transaction
				//------------------
				$this->db->trans_commit();
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	1,
					'message'	=>	'Great! Record Successfully Added/Updated'
				];
				return json_encode($response);
				exit;	
			}
			$this->db->trans_complete();
		}				
		public function addupdatepage5(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}
			extract($_POST);
			$dataPush = [
				'applicationno'				=>	$applicationnumber,
				'applicantcategory'			=>	$applicantcategory,
				'presentemployer'			=>	$employer,
				'presentstatus'				=>	$emplstatus,
				'presentgradelevel'			=>	$gradelevel,
				'presentamount'				=>	$salaryamount,
				'presentresponsibilities'	=>	$presentresponsibilities
			];

			$this->db->trans_begin(); //Activate transaction 	
			try {
				$query 	= 	$this->db->get_where('applicantbiodata', array('applicationno'=>$applicationnumber));
				if ($query->num_rows() == 0){
					$this->db->insert('applicantbiodata', $dataPush);
				}else{
					$this->db->where('applicationno', $applicationnumber)->update('applicantbiodata',$dataPush);
				}
			}
			catch(Exception $e) {
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Error while trying to save your record'
				];
				return json_encode($response);
				exit;				
			}		
			if ($this->db->trans_status() == FALSE)	{
				//Abort transaction
				//-----------------
				 $this->db->trans_rollback(); 
				 $response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Save Transaction Aborted'
				 ];
				 return json_encode($response);
				 exit; 	
			}else{
				//Commit Transaction
				//------------------
				$this->db->trans_commit();
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	1,
					'message'	=>	'Great! Record Successfully Saved/Updated'
				];
				return json_encode($response);
				exit;	
			}
			$this->db->trans_complete();
		}
		public function addupdatepage5b(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}
			extract($_POST);
			$dataPush = [
				'applicationno'				=>	$applicationnumber,
				'awardingbody'				=>	$professionalbody,
				'qualificationdescription'	=>	$membershipgrade,
				'yearofaward'				=>	$membershipyear
			];
			$this->db->trans_begin(); //Activate transaction 	
			try {
				$query 	= 	$this->db->get_where('professionalqualification', array('id'=>$membershipid));
				if ($query->num_rows() == 0){
					$this->db->insert('professionalqualification', $dataPush);
				}else{
					$this->db->where('id',$membershipid)->update('professionalqualification',$dataPush);
				}
			}
			catch(Exception $e) {
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Error while trying to save your record'
				];
				return json_encode($response);
				exit;				
			}		
			if ($this->db->trans_status() == FALSE)	{
				//Abort transaction
				//-----------------
				 $this->db->trans_rollback(); 
				 $response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Save Transaction Aborted'
				 ];
				 return json_encode($response);
				 exit; 	
			}else{
				//Commit Transaction
				//------------------
				$this->db->trans_commit();
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	1,
					'message'	=>	'Great! Record Successfully Added/Updated'
				];
				return json_encode($response);
				exit;	
			}
			$this->db->trans_complete();
		}			
		public function addupdatepage6(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}
			extract($_POST);
			$dataPush = [
				'applicationno'		=>	$applicationnumber,
				'yearfrom'			=>	$workyr1,
				'yearto'			=>	$workyr2,
				'workposition'		=>	$workposition,
				'organisation'		=>	$workorganization,
				'responsibilities'	=>	$workresponsibilities
			];
			$this->db->trans_begin(); //Activate transaction 	
			try {
				$query 	= 	$this->db->get_where('workexperience', array('id'=>$workid));
				if ($query->num_rows() == 0){
					$this->db->insert('workexperience', $dataPush);
				}else{
					$this->db->where('id',$workid)->update('workexperience',$dataPush);
				}
			}
			catch(Exception $e) {
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Error while trying to save your record'
				];
				return json_encode($response);
				exit;				
			}		
			if ($this->db->trans_status() == FALSE)	{
				//Abort transaction
				//-----------------
				 $this->db->trans_rollback(); 
				 $response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Save Transaction Aborted'
				 ];
				 return json_encode($response);
				 exit; 	
			}else{
				//Commit Transaction
				//------------------
				$this->db->trans_commit();
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	1,
					'message'	=>	'Great! Record Successfully Added/Updated'
				];
				return json_encode($response);
				exit;	
			}
			$this->db->trans_complete();
		}	
		public function addupdatepage6b(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}
			extract($_POST);
			$dataPush = [
				'applicationno'		=>	$applicationnumber,
				'journal'			=>	$journal,
				'journaltype'		=>	$journaltype,
				'yearfrom'			=>	$journalyear1,
				'yearto'			=>	$journalyear2
			];
			$this->db->trans_begin(); //Activate transaction 	
			try {
				$query 	= 	$this->db->get_where('reviewjournals', array('id'=>$journalid));
				if ($query->num_rows() == 0){
					$this->db->insert('reviewjournals', $dataPush);
				}else{
					$this->db->where('id',$journalid)->update('reviewjournals',$dataPush);
				}
			}
			catch(Exception $e) {
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Error while trying to save your record'
				];
				return json_encode($response);
				exit;				
			}		
			if ($this->db->trans_status() == FALSE)	{
				//Abort transaction
				//-----------------
				 $this->db->trans_rollback(); 
				 $response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Save Transaction Aborted'
				 ];
				 return json_encode($response);
				 exit; 	
			}else{
				//Commit Transaction
				//------------------
				$this->db->trans_commit();
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	1,
					'message'	=>	'Great! Record Successfully Added/Updated'
				];
				return json_encode($response);
				exit;	
			}
			$this->db->trans_complete();
		}			
		public function addupdatepage7(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}
			extract($_POST);

			if ($refereecnt>=3 && $refereeid==0){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! You can only add maximum of three(3) referees'
				];		
				return json_encode($response);
				exit;					
			}
			$refereeemail = strtolower($refereeemail);
			$refereename  = ucwords(strtolower($refereename));
			$dataPush = [
				'applicationno'		=>	$applicationnumber,
				'refereename'		=>	$refereename,
				'gsmnumber'			=>	$refereegsmno,
				'emailaddress'		=>	$refereeemail,
				'contactaddress'	=>	$refereecontactaddress
			];
			$this->db->trans_begin(); //Activate transaction 	
			try {
				$query 	= 	$this->db->get_where('referees', array('id'=>$refereeid));
				if ($query->num_rows() == 0){
					$this->db->insert('referees', $dataPush);
				}else{
					$this->db->where('id',$refereeid)->update('referees',$dataPush);
				}
			}
			catch(Exception $e) {
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Error while trying to save your record'
				];
				return json_encode($response);
				exit;				
			}		
			if ($this->db->trans_status() == FALSE)	{
				//Abort transaction
				//-----------------
				 $this->db->trans_rollback(); 
				 $response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Save Transaction Aborted'
				 ];
				 return json_encode($response);
				 exit; 	
			}else{
				//Commit Transaction
				//------------------
				$this->db->trans_commit();
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	1,
					'message'	=>	'Great! Record Successfully Added/Updated'
				];
				return json_encode($response);
				exit;	
			}
			$this->db->trans_complete();
		}	
		public function addupdatepage7b(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}
			extract($_POST);
			$dataPush = [
				'applicationno'		=>	$applicationnumber,
				'institution'		=>	$exinstitution,
				'studentcategory'	=>	$excategory,
				'yearfrom'			=>	$exyear1,
				'yearto'			=>	$exyear2
			];
			$this->db->trans_begin(); //Activate transaction 	
			try {
				$query 	= 	$this->db->get_where('externalexaminer', array('id'=>$exexamid));
				if ($query->num_rows() == 0){
					$this->db->insert('externalexaminer', $dataPush);
				}else{
					$this->db->where('id',$exexamid)->update('externalexaminer',$dataPush);
				}
			}
			catch(Exception $e) {
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Error while trying to save your record'
				];
				return json_encode($response);
				exit;				
			}		
			if ($this->db->trans_status() == FALSE)	{
				//Abort transaction
				//-----------------
				 $this->db->trans_rollback(); 
				 $response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Save Transaction Aborted'
				 ];
				 return json_encode($response);
				 exit; 	
			}else{
				//Commit Transaction
				//------------------
				$this->db->trans_commit();
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	1,
					'message'	=>	'Great! Record Successfully Added/Updated'
				];
				return json_encode($response);
				exit;	
			}
			$this->db->trans_complete();
		}	
		public function addupdatepage8(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}
			extract($_POST);
			$dataPush = [
				'applicationno'		=>	$applicationnumber,
				'namesignature'		=>	$namesignature
			];
			$dataPushx = [
				'namesignature'		=>	$namesignature
			];	
			$this->db->trans_begin(); //Activate transaction 	
			try {
				$query 	= 	$this->db->get_where('applicantbiodata', array('applicationno'=>$applicationnumber));
				if ($query->num_rows() == 0){
					$this->db->insert('applicantbiodata', $dataPush);
				}else{
					$this->db->where('applicationno',$applicationnumber)->update('applicantbiodata',$dataPushx);
				}
			}
			catch(Exception $e) {
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Error while trying to save your record'
				];
				return json_encode($response);
				exit;				
			}		
			if ($this->db->trans_status() == FALSE)	{
				//Abort transaction
				//-----------------
				 $this->db->trans_rollback(); 
				 $response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Save Transaction Aborted'
				 ];
				 return json_encode($response);
				 exit; 	
			}else{
				//Commit Transaction
				//------------------
				$this->db->trans_commit();
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	1,
					'message'	=>	'Great! Record Successfully Added/Updated'
				];
				return json_encode($response);
				exit;	
			}
			$this->db->trans_complete();			
		}
		public function addupdatepage8b(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}
			extract($_POST);
			$dataPush = [
				'applicationno'		=>	$applicationnumber,
				'yearfrom'			=>	$workyr1,
				'yearto'			=>	$workyr2,
				'workposition'		=>	$workposition,
				'organisation'		=>	$workorganization,
				'responsibilities'	=>	$workresponsibilities,
				'workcategory'		=>	$workcategory
			];
			$this->db->trans_begin(); //Activate transaction 	
			try {
				$query 	= 	$this->db->get_where('workexperience', array('id'=>$workid));
				if ($query->num_rows() == 0){
					$this->db->insert('workexperience', $dataPush);
				}else{
					$this->db->where('id',$workid)->update('workexperience',$dataPush);
				}
			}
			catch(Exception $e) {
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Error while trying to save your record'
				];
				return json_encode($response);
				exit;				
			}		
			if ($this->db->trans_status() == FALSE)	{
				//Abort transaction
				//-----------------
				 $this->db->trans_rollback(); 
				 $response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Save Transaction Aborted'
				 ];
				 return json_encode($response);
				 exit; 	
			}else{
				//Commit Transaction
				//------------------
				$this->db->trans_commit();
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	1,
					'message'	=>	'Great! Record Successfully Added/Updated'
				];
				return json_encode($response);
				exit;	
			}
			$this->db->trans_complete();
		}			
		public function addupdatepage9(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}
			extract($_POST);
			$dataPush = [
				'applicationno'		  		 =>	$applicationnumber,
				'emailaddress'		  		 =>	$emailaddress,
				'undergraduatecoursestaught' =>	$undergraduatecourses,
				'postgraduatecoursestaught'	 =>	$postgraduatecourses,
				'applicantcategory'	  		 =>	$applicantcategory
			];

			$this->db->trans_begin(); //Activate transaction 	
			try {
				$query 	= 	$this->db->get_where('applicantbiodata', array('applicationno'=>$applicationnumber));
				if ($query->num_rows() == 0){
					$this->db->insert('applicantbiodata', $dataPush);
				}else{
					$this->db->where('applicationno', $applicationnumber)->update('applicantbiodata',$dataPush);
				}
			}
			catch(Exception $e) {
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Error while trying to save your record'
				];
				return json_encode($response);
				exit;				
			}		
			if ($this->db->trans_status() == FALSE)	{
				//Abort transaction
				//-----------------
				 $this->db->trans_rollback(); 
				 $response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Save Transaction Aborted'
				 ];
				 return json_encode($response);
				 exit; 	
			}else{
				//Commit Transaction
				//------------------
				$this->db->trans_commit();
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	1,
					'message'	=>	'Great! Record Successfully Saved/Updated'
				];
				return json_encode($response);
				exit;	
			}
			$this->db->trans_complete();
		}
		public function addupdatepage10(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}
			extract($_POST);
			$dataPush = [
				'applicationno'	=>	$applicationnumber,
				'degree'		=>	$supervisiondegree,
				'category'		=>	$supervisioncategory,
				'projecttitle'	=>	$projecttitle
			];
			$this->db->trans_begin(); //Activate transaction 	
			try {
				$query 	= 	$this->db->get_where('postgraduatesupervision', array('id'=>$supervisionid));
				if ($query->num_rows() == 0){
					$this->db->insert('postgraduatesupervision', $dataPush);
				}else{
					$this->db->where('id',$supervisionid)->update('postgraduatesupervision',$dataPush);
				}
			}
			catch(Exception $e) {
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Error while trying to save your record'
				];
				return json_encode($response);
				exit;				
			}		
			if ($this->db->trans_status() == FALSE)	{
				//Abort transaction
				//-----------------
				 $this->db->trans_rollback(); 
				 $response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Save Transaction Aborted'
				 ];
				 return json_encode($response);
				 exit; 	
			}else{
				//Commit Transaction
				//------------------
				$this->db->trans_commit();
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	1,
					'message'	=>	'Great! Record Successfully Added/Updated'
				];
				return json_encode($response);
				exit;	
			}
			$this->db->trans_complete();			
		}
		public function addupdatepage11(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}
			extract($_POST);
			$dataPush = [
				'applicationno'	=>	$applicationnumber,
				'research'		=>	$research,
				'status'		=>	$researchstatus
			];
			$this->db->trans_begin(); //Activate transaction 	
			try {
				$query 	= 	$this->db->get_where('researchinprogress', array('id'=>$researchid));
				if ($query->num_rows() == 0){
					$this->db->insert('researchinprogress', $dataPush);
				}else{
					$this->db->where('id',$researchid)->update('researchinprogress',$dataPush);
				}
			}
			catch(Exception $e) {
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Error while trying to save your record'
				];
				return json_encode($response);
				exit;				
			}		
			if ($this->db->trans_status() == FALSE)	{
				//Abort transaction
				//-----------------
				 $this->db->trans_rollback(); 
				 $response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Save Transaction Aborted'
				 ];
				 return json_encode($response);
				 exit; 	
			}else{
				//Commit Transaction
				//------------------
				$this->db->trans_commit();
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	1,
					'message'	=>	'Great! Record Successfully Added/Updated'
				];
				return json_encode($response);
				exit;	
			}
			$this->db->trans_complete();			
		}
		public function addupdatepage12(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}
			extract($_POST);
			$dataPush = [
				'applicationno'	=>	$applicationnumber,
				'fellowship'	=>	$fellowship,
				'category'		=>	$fellowshipcategory,
				'additionalinfo'=>	$fellowshipinfo
			];
			$this->db->trans_begin(); //Activate transaction 	
			try {
				$query 	= 	$this->db->get_where('fellowshipaward', array('id'=>$fellowshipid));
				if ($query->num_rows() == 0){
					$this->db->insert('fellowshipaward', $dataPush);
				}else{
					$this->db->where('id',$fellowshipid)->update('fellowshipaward',$dataPush);
				}
			}
			catch(Exception $e) {
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Error while trying to save your record'
				];
				return json_encode($response);
				exit;				
			}		
			if ($this->db->trans_status() == FALSE)	{
				//Abort transaction
				//-----------------
				 $this->db->trans_rollback(); 
				 $response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Save Transaction Aborted'
				 ];
				 return json_encode($response);
				 exit; 	
			}else{
				//Commit Transaction
				//------------------
				$this->db->trans_commit();
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	1,
					'message'	=>	'Great! Record Successfully Added/Updated'
				];
				return json_encode($response);
				exit;	
			}
			$this->db->trans_complete();			
		}
		public function addupdatepage13(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}
			extract($_POST);
			$dataPush = [
				'applicationno'		=>	$applicationnumber,
				'grantdescription'	=>	$grant,
				'category'			=>	$grantcategory,
				'amount'			=>	$grantamount,
				'additionalinfo'	=>	$grantinfo
			];
			$this->db->trans_begin(); //Activate transaction 	
			try {
				$query 	= 	$this->db->get_where('grants', array('id'=>$grantid));
				if ($query->num_rows() == 0){
					$this->db->insert('grants', $dataPush);
				}else{
					$this->db->where('id',$grantid)->update('grants',$dataPush);
				}
			}
			catch(Exception $e) {
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Error while trying to save your record'
				];
				return json_encode($response);
				exit;				
			}		
			if ($this->db->trans_status() == FALSE)	{
				//Abort transaction
				//-----------------
				 $this->db->trans_rollback(); 
				 $response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Save Transaction Aborted'
				 ];
				 return json_encode($response);
				 exit; 	
			}else{
				//Commit Transaction
				//------------------
				$this->db->trans_commit();
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	1,
					'message'	=>	'Great! Record Successfully Added/Updated'
				];
				return json_encode($response);
				exit;	
			}
			$this->db->trans_complete();			
		}
		public function addupdatepage14(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}
			extract($_POST);
			$dataPush = [
				'applicationno'	=>	$applicationnumber,
				'title'			=>	$thesistitlte,
				'programme'		=>	$thesisprogramme,
				'year'			=>	$thesisyear,
				'institution'	=>	$thesisinstitution
			];
			$this->db->trans_begin(); //Activate transaction 	
			try {
				$query 	= 	$this->db->get_where('thesis', array('id'=>$thesisid));
				if ($query->num_rows() == 0){
					$this->db->insert('thesis', $dataPush);
				}else{
					$this->db->where('id',$thesisid)->update('thesis',$dataPush);
				}
			}
			catch(Exception $e) {
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Error while trying to save your record'
				];
				return json_encode($response);
				exit;				
			}		
			if ($this->db->trans_status() == FALSE)	{
				//Abort transaction
				//-----------------
				 $this->db->trans_rollback(); 
				 $response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Save Transaction Aborted'
				 ];
				 return json_encode($response);
				 exit; 	
			}else{
				//Commit Transaction
				//------------------
				$this->db->trans_commit();
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	1,
					'message'	=>	'Great! Record Successfully Added/Updated'
				];
				return json_encode($response);
				exit;	
			}
			$this->db->trans_complete();			
		}
		public function addupdatepage15(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}
			extract($_POST);
			$dataPush = [
				'applicationno'	=>	$applicationnumber,
				'title'			=>	$booktitlte,
				'authorship'	=>	$bookauthorship,
				'contribution'	=>	$bookcontribution
			];
			$this->db->trans_begin(); //Activate transaction 	
			try {
				$query 	= 	$this->db->get_where('books', array('id'=>$bookid));
				if ($query->num_rows() == 0){
					$this->db->insert('books', $dataPush);
				}else{
					$this->db->where('id',$bookid)->update('books',$dataPush);
				}
			}
			catch(Exception $e) {
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Error while trying to save your record'
				];
				return json_encode($response);
				exit;				
			}		
			if ($this->db->trans_status() == FALSE)	{
				//Abort transaction
				//-----------------
				 $this->db->trans_rollback(); 
				 $response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Save Transaction Aborted'
				 ];
				 return json_encode($response);
				 exit; 	
			}else{
				//Commit Transaction
				//------------------
				$this->db->trans_commit();
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	1,
					'message'	=>	'Great! Record Successfully Added/Updated'
				];
				return json_encode($response);
				exit;	
			}
			$this->db->trans_complete();			
		}
		public function addupdatepage16(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}
			extract($_POST);
			$dataPush = [
				'applicationno'	=>	$applicationnumber,
				'title'			=>	$artitletitlte,
				'description'	=>	$artitledescription,
				'authorship'	=>	$articleauthorship,
				'year'			=>	$articleyear,
				'contribution'	=>	$articlecontribution
			];
			$this->db->trans_begin(); //Activate transaction 	
			try {
				$query 	= 	$this->db->get_where('journals', array('id'=>$articleid));
				if ($query->num_rows() == 0){
					$this->db->insert('journals', $dataPush);
				}else{
					$this->db->where('id',$articleid)->update('journals',$dataPush);
				}
			}
			catch(Exception $e) {
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Error while trying to save your record'
				];
				return json_encode($response);
				exit;				
			}		
			if ($this->db->trans_status() == FALSE)	{
				//Abort transaction
				//-----------------
				 $this->db->trans_rollback(); 
				 $response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Save Transaction Aborted'
				 ];
				 return json_encode($response);
				 exit; 	
			}else{
				//Commit Transaction
				//------------------
				$this->db->trans_commit();
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	1,
					'message'	=>	'Great! Record Successfully Added/Updated'
				];
				return json_encode($response);
				exit;	
			}
			$this->db->trans_complete();			
		}
		public function addupdatepage17(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}
			extract($_POST);
			$dataPush = [
				'applicationno'	=>	$applicationnumber,
				'title'			=>	$papertitle,
				'authorship'	=>	$paperauthorship,
				'year'			=>	$paperyear,
				'contribution'	=>	$papercontribution
			];
			$this->db->trans_begin(); //Activate transaction 	
			try {
				$query 	= 	$this->db->get_where('papers', array('id'=>$paperid));
				if ($query->num_rows() == 0){
					$this->db->insert('papers', $dataPush);
				}else{
					$this->db->where('id',$paperid)->update('papers',$dataPush);
				}
			}
			catch(Exception $e) {
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Error while trying to save your record'
				];
				return json_encode($response);
				exit;				
			}		
			if ($this->db->trans_status() == FALSE)	{
				//Abort transaction
				//-----------------
				 $this->db->trans_rollback(); 
				 $response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Save Transaction Aborted'
				 ];
				 return json_encode($response);
				 exit; 	
			}else{
				//Commit Transaction
				//------------------
				$this->db->trans_commit();
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	1,
					'message'	=>	'Great! Record Successfully Added/Updated'
				];
				return json_encode($response);
				exit;	
			}
			$this->db->trans_complete();			
		}
		public function addupdatepage18(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}
			extract($_POST);
			$dataPush = [
				'applicationno'	=>	$applicationnumber,
				'proceeding'	=>	$conferenceproceeding,
				'year'			=>	$confyear
			];
			$this->db->trans_begin(); //Activate transaction 	
			try {
				$query 	= 	$this->db->get_where('conferenceproceeding', array('id'=>$conferenceid));
				if ($query->num_rows() == 0){
					$this->db->insert('conferenceproceeding', $dataPush);
				}else{
					$this->db->where('id',$conferenceid)->update('conferenceproceeding',$dataPush);
				}
			}
			catch(Exception $e) {
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Error while trying to save your record'
				];
				return json_encode($response);
				exit;				
			}		
			if ($this->db->trans_status() == FALSE)	{
				//Abort transaction
				//-----------------
				 $this->db->trans_rollback(); 
				 $response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Save Transaction Aborted'
				 ];
				 return json_encode($response);
				 exit; 	
			}else{
				//Commit Transaction
				//------------------
				$this->db->trans_commit();
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	1,
					'message'	=>	'Great! Record Successfully Added/Updated'
				];
				return json_encode($response);
				exit;	
			}
			$this->db->trans_complete();			
		}
		public function addupdatepage19(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}
			extract($_POST);
			$dataPush = [
				'applicationno'	=>	$applicationnumber,
				'title'			=>	$monograph,
				'year'			=>	$monoyear
			];
			$this->db->trans_begin(); //Activate transaction 	
			try {
				$query 	= 	$this->db->get_where('monographs', array('id'=>$monographid));
				if ($query->num_rows() == 0){
					$this->db->insert('monographs', $dataPush);
				}else{
					$this->db->where('id',$monographid)->update('monographs',$dataPush);
				}
			}
			catch(Exception $e) {
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Error while trying to save your record'
				];
				return json_encode($response);
				exit;				
			}		
			if ($this->db->trans_status() == FALSE)	{
				//Abort transaction
				//-----------------
				 $this->db->trans_rollback(); 
				 $response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Save Transaction Aborted'
				 ];
				 return json_encode($response);
				 exit; 	
			}else{
				//Commit Transaction
				//------------------
				$this->db->trans_commit();
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	1,
					'message'	=>	'Great! Record Successfully Added/Updated'
				];
				return json_encode($response);
				exit;	
			}
			$this->db->trans_complete();			
		}
		public function addupdatepage20(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}
			extract($_POST);
			$dataPush = [
				'applicationno'	=>	$applicationnumber,
				'conference'	=>	$conferenceattended,
				'confdate'		=>	$conferencedate,
				'paper'			=>	$conferencepaper
			];
			$this->db->trans_begin(); //Activate transaction 	
			try {
				$query 	= 	$this->db->get_where('conferences', array('id'=>$attendconfid));
				if ($query->num_rows() == 0){
					$this->db->insert('conferences', $dataPush);
				}else{
					$this->db->where('id',$attendconfid)->update('conferences',$dataPush);
				}
			}
			catch(Exception $e) {
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Error while trying to save your record'
				];
				return json_encode($response);
				exit;				
			}		
			if ($this->db->trans_status() == FALSE)	{
				//Abort transaction
				//-----------------
				 $this->db->trans_rollback(); 
				 $response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Save Transaction Aborted'
				 ];
				 return json_encode($response);
				 exit; 	
			}else{
				//Commit Transaction
				//------------------
				$this->db->trans_commit();
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	1,
					'message'	=>	'Great! Record Successfully Added/Updated'
				];
				return json_encode($response);
				exit;	
			}
			$this->db->trans_complete();			
		}
		public function addupdatepage21(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}
			extract($_POST);
			$dataPush = [
				'applicationno'	=>	$applicationnumber,
				'activity'		=>	$extracurricular,
				'location'		=>	$extrawhere
			];
			$this->db->trans_begin(); //Activate transaction 	
			try {
				$query 	= 	$this->db->get_where('extracurricularactivities', array('id'=>$extraid));
				if ($query->num_rows() == 0){
					$this->db->insert('extracurricularactivities', $dataPush);
				}else{
					$this->db->where('id',$extraid)->update('extracurricularactivities',$dataPush);
				}
			}
			catch(Exception $e) {
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Error while trying to save your record'
				];
				return json_encode($response);
				exit;				
			}		
			if ($this->db->trans_status() == FALSE)	{
				//Abort transaction
				//-----------------
				 $this->db->trans_rollback(); 
				 $response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Save Transaction Aborted'
				 ];
				 return json_encode($response);
				 exit; 	
			}else{
				//Commit Transaction
				//------------------
				$this->db->trans_commit();
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	1,
					'message'	=>	'Great! Record Successfully Added/Updated'
				];
				return json_encode($response);
				exit;	
			}
			$this->db->trans_complete();			
		}		
		public function applicationfinalizer(){
			extract($_POST);
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}			
			$sqlstr    = "UPDATE applicantbiodata SET finalapplication = 1 WHERE applicationno=?";
			$this->db->query($sqlstr,[$applicationnumber]);

			$query 	   = $this->db->get_where('applicantbiodata', array('applicationno'=>$applicationnumber));
			if($query->num_rows() == 1){
				$_SESSION['applicantslip'] = $query->row_array();
			}else{
				$_SESSION['applicantslip'] = 0;
			}
			$response = [
				'token'	   	=> 	$this->token,
				'status' 	=> 	1,
				'message'	=>	'Congratulations! You have successful completed your application.'
			];		
			return json_encode($response);			
		}	
		# -------------------
		# DELETE TRANSACTIONS
		#--------------------		
		public function applicantdeleteinstitution(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}			
			$recordid  = $_GET['instid'];
			$sqlstr    = "DELETE FROM instituttionsattended WHERE id=?";
			$this->db->query($sqlstr,[$recordid]);
			$response = [
				'token'	   	=> 	$this->token,
				'status' 	=> 	1,
				'message'	=>	'Great! Record Successfully Deleted!'
			];		
			return json_encode($response);
		}
		public function applicantdeletequalification(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}			
			$recordid  = $_GET['recid'];
			$sqlstr    = "DELETE FROM academicqualification WHERE id=?";
			$this->db->query($sqlstr,[$recordid]);
			$response = [
				'token'	   	=> 	$this->token,
				'status' 	=> 	1,
				'message'	=>	'Great! Record Successfully Deleted!'
			];		
			return json_encode($response);
		}	
		public function applicantdeleteprofessionalqualification(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}			
			$recordid  = $_GET['recid'];
			$sqlstr    = "DELETE FROM professionalqualification WHERE id=?";
			$this->db->query($sqlstr,[$recordid]);
			$response = [
				'token'	   	=> 	$this->token,
				'status' 	=> 	1,
				'message'	=>	'Great! Record Successfully Deleted!'
			];		
			return json_encode($response);			
		}
		public function applicantdeletedistinction(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}			
			$recordid  = $_GET['recid'];
			$sqlstr    = "DELETE FROM distinctions WHERE id=?";
			$this->db->query($sqlstr,[$recordid]);
			$response = [
				'token'	   	=> 	$this->token,
				'status' 	=> 	1,
				'message'	=>	'Great! Record Successfully Deleted!'
			];		
			return json_encode($response);			
		}
		public function applicantdeletereviewedjournal(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}			
			$recordid  = $_GET['recid'];
			$sqlstr    = "DELETE FROM reviewjournals WHERE id=?";
			$this->db->query($sqlstr,[$recordid]);
			$response = [
				'token'	   	=> 	$this->token,
				'status' 	=> 	1,
				'message'	=>	'Great! Record Successfully Deleted!'
			];		
			return json_encode($response);				
		}
		public function applicantdeleteexternalexaminer(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}			
			$recordid  = $_GET['recid'];
			$sqlstr    = "DELETE FROM externalexaminer WHERE id=?";
			$this->db->query($sqlstr,[$recordid]);
			$response = [
				'token'	   	=> 	$this->token,
				'status' 	=> 	1,
				'message'	=>	'Great! Record Successfully Deleted!'
			];		
			return json_encode($response);				
		}
		public function applicantdeleteworkexperience(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}			
			$recordid  = $_GET['recid'];
			$sqlstr    = "DELETE FROM workexperience WHERE id=?";
			$this->db->query($sqlstr,[$recordid]);
			$response = [
				'token'	   	=> 	$this->token,
				'status' 	=> 	1,
				'message'	=>	'Great! Record Successfully Deleted!'
			];		
			return json_encode($response);			
		}
		public function applicantdeleteprojectsupervision(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}			
			$recordid  = $_GET['recid'];
			$sqlstr    = "DELETE FROM postgraduatesupervision WHERE id=?";
			$this->db->query($sqlstr,[$recordid]);
			$response = [
				'token'	   	=> 	$this->token,
				'status' 	=> 	1,
				'message'	=>	'Great! Record Successfully Deleted!'
			];		
			return json_encode($response);			
		}
		public function applicantdeleteresearchinprogress(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}			
			$recordid  = $_GET['recid'];
			$sqlstr    = "DELETE FROM researchinprogress WHERE id=?";
			$this->db->query($sqlstr,[$recordid]);
			$response = [
				'token'	   	=> 	$this->token,
				'status' 	=> 	1,
				'message'	=>	'Great! Record Successfully Deleted!'
			];		
			return json_encode($response);			
		}
		public function applicantdeletefellowship(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}			
			$recordid  = $_GET['recid'];
			$sqlstr    = "DELETE FROM fellowshipaward WHERE id=?";
			$this->db->query($sqlstr,[$recordid]);
			$response = [
				'token'	   	=> 	$this->token,
				'status' 	=> 	1,
				'message'	=>	'Great! Record Successfully Deleted!'
			];		
			return json_encode($response);			
		}
		public function applicantdeletegrant(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}			
			$recordid  = $_GET['recid'];
			$sqlstr    = "DELETE FROM grants WHERE id=?";
			$this->db->query($sqlstr,[$recordid]);
			$response = [
				'token'	   	=> 	$this->token,
				'status' 	=> 	1,
				'message'	=>	'Great! Record Successfully Deleted!'
			];		
			return json_encode($response);			
		}
		public function applicantdeletethesis(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}			
			$recordid  = $_GET['recid'];
			$sqlstr    = "DELETE FROM thesis WHERE id=?";
			$this->db->query($sqlstr,[$recordid]);
			$response = [
				'token'	   	=> 	$this->token,
				'status' 	=> 	1,
				'message'	=>	'Great! Record Successfully Deleted!'
			];		
			return json_encode($response);			
		}
		public function applicantdeletebook(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}			
			$recordid  = $_GET['recid'];
			$sqlstr    = "DELETE FROM books WHERE id=?";
			$this->db->query($sqlstr,[$recordid]);
			$response = [
				'token'	   	=> 	$this->token,
				'status' 	=> 	1,
				'message'	=>	'Great! Record Successfully Deleted!'
			];		
			return json_encode($response);			
		}
		public function applicantdeletejournal(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}			
			$recordid  = $_GET['recid'];
			$sqlstr    = "DELETE FROM journals WHERE id=?";
			$this->db->query($sqlstr,[$recordid]);
			$response = [
				'token'	   	=> 	$this->token,
				'status' 	=> 	1,
				'message'	=>	'Great! Record Successfully Deleted!'
			];		
			return json_encode($response);			
		}
		public function applicantdeletepaper(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}			
			$recordid  = $_GET['recid'];
			$sqlstr    = "DELETE FROM papers WHERE id=?";
			$this->db->query($sqlstr,[$recordid]);
			$response = [
				'token'	   	=> 	$this->token,
				'status' 	=> 	1,
				'message'	=>	'Great! Record Successfully Deleted!'
			];		
			return json_encode($response);			
		}	
		public function applicantdeleteconferenceproceeding(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}			
			$recordid  = $_GET['recid'];
			$sqlstr    = "DELETE FROM conferenceproceeding WHERE id=?";
			$this->db->query($sqlstr,[$recordid]);
			$response = [
				'token'	   	=> 	$this->token,
				'status' 	=> 	1,
				'message'	=>	'Great! Record Successfully Deleted!'
			];		
			return json_encode($response);			
		}
		public function applicantdeletemonograph(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}			
			$recordid  = $_GET['recid'];
			$sqlstr    = "DELETE FROM monographs WHERE id=?";
			$this->db->query($sqlstr,[$recordid]);
			$response = [
				'token'	   	=> 	$this->token,
				'status' 	=> 	1,
				'message'	=>	'Great! Record Successfully Deleted!'
			];		
			return json_encode($response);			
		}	
		public function applicantdeleteconference(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}			
			$recordid  = $_GET['recid'];
			$sqlstr    = "DELETE FROM conferences WHERE id=?";
			$this->db->query($sqlstr,[$recordid]);
			$response = [
				'token'	   	=> 	$this->token,
				'status' 	=> 	1,
				'message'	=>	'Great! Record Successfully Deleted!'
			];		
			return json_encode($response);			
		}	
		public function applicantdeleteextracurricular(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}			
			$recordid  = $_GET['recid'];
			$sqlstr    = "DELETE FROM extracurricularactivities WHERE id=?";
			$this->db->query($sqlstr,[$recordid]);
			$response = [
				'token'	   	=> 	$this->token,
				'status' 	=> 	1,
				'message'	=>	'Great! Record Successfully Deleted!'
			];		
			return json_encode($response);			
		}	
		public function applicantdeletereferee(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}			
			$recordid  = $_GET['recid'];
			$sqlstr    = "DELETE FROM referees WHERE id=?";
			$this->db->query($sqlstr,[$recordid]);
			$response = [
				'token'	   	=> 	$this->token,
				'status' 	=> 	1,
				'message'	=>	'Great! Record Successfully Deleted!'
			];		
			return json_encode($response);				
		}			
		# --------------------------------  
		# SECTION FOR FETCHING ALL RECORDS  
		# --------------------------------  
		public function fetchallstates(){
			$query = $this->db->order_by('statename','ASC')->get('frs_state');
			if($query->num_rows() > 0){
	            foreach($query->result() as $row){
	                $mdata[] = $row;
	            }
	            return json_encode($mdata);
			}else{
				return 0;
			}
		}
		public function fetchalllgas(){
			$getstate = $_GET['getstate'];
			$query    = $this->db->get_where('frs_state', array('statename'=>$getstate));
			$stateid  = 0;
			if($query->num_rows() == 1){
				$stateid = trim($query->row(0)->stateid);
			}

			$query    = $this->db->order_by('lgname','ASC')->get_where('frs_localgovernment', array('stateid'=>$stateid));
			if($query->num_rows() > 0){
	            foreach($query->result() as $row){
	                $mdata[] = $row;
	            }
	            return json_encode($mdata);
			}else{
				return 0;
			}
		}
		public function fetchallapplyablepositions(){
			$getcategory = $_GET['getcategory'];
			$query 		 = $this->db->order_by('description','ASC')->get_where('positions', array('category'=>$getcategory,'positionselectstatus'=>1));
			if($query->num_rows() > 0){
	            foreach($query->result() as $row){
	                $mdata[] = $row;
	            }
	            return json_encode($mdata);
			}else{
				return 0;
			}
		}
		public function fetchalldepartments(){
			$query = $this->db->order_by('courseofstudyname','ASC')->get('frs_courseofstudy');
			if($query->num_rows() > 0){
	            foreach($query->result() as $row){
	                $mdata[] = $row;
	            }
	            return json_encode($mdata);
			}else{
				return 0;
			}			
		} 
		public function fetchapplicantinstitution(){
			$appnumber = $_GET['appnumber'];
			$query 	   = $this->db->order_by('id','ASC')->get_where('instituttionsattended', array('applicationno'=>$appnumber));
			if($query->num_rows() > 0){
	            $tbrows = "";
	            $sno    = 0;
	            foreach($query->result() as $row){
	                $sno++;
	                $recordid    = $row->id;
	                $institution = trim($row->institution);
	                $year1       = $row->yearfrom;
	                $year2       = $row->yearto;
	                $rowstr      = $recordid."|".$institution."|".$year1."|".$year2;
					$button1 	 = "<button type='button' class='btn green' value='".$rowstr."' onclick='selectinstitution(this.value)'>Edit</button>";
					$button2 	 = "<button type='button' class='btn red'   value='".$recordid."' onclick='deleteinstitution(this.value)'>Delete</button>";
					$buttons 	 = $button1. ' '.$button2;
	                $tbrows     .= "
					<tr>
						<td style='width:5%;'>$sno</td>																
						<td >$institution</td>
						<td style='width:10%; text-align: center;'>$year1</td>
						<td style='width:10%; text-align: center;'>$year2</td>
						<td style='width:15%;text-align: center;'>$buttons</td>
					</tr>"; 
	            }
	            return $tbrows;
			}else{
				return 0;
			}
		}
		public function fetchapplicantacademicqualification(){
			$appnumber = $_GET['appnumber'];
			$query 	   = $this->db->order_by('id','ASC')->get_where('academicqualification', array('applicationno'=>$appnumber));
			if($query->num_rows() > 0){
	            $tbrows = "";
	            $sno    = 0;
	            foreach($query->result() as $row){
	                $sno++;
	                $recordid    	= $row->id;
	                $institution 	= trim($row->institution);
	                $qualification  = trim($row->qualification);
	                $qualification2 = trim($row->qualificationdescription);
	                $classgrade		= trim($row->classgrade);
	                $awardyear      = $row->awardyear;
	                $rowstr         = $recordid."|".$institution."|".$qualification."|".$qualification2."|".$classgrade."|".$awardyear;
					$button1 	    = "<button type='button' class='btn green' value='".$rowstr."' onclick='selectacademicqualification(this.value)'>Edit</button>";
					$button2 	    = "<button type='button' class='btn red'   value='".$recordid."' onclick='deleteacadequal(this.value)'>Delete</button>";
					$buttons 	    = $button1. ' '.$button2;
	                $tbrows        .= "
					<tr>
						<td style='widtd:5%;'>$sno</td>																
						<td >$institution</td>
						<td style='widtd:20%;'>$qualification2</td>
						<td style='widtd:15%;'>$classgrade</td>
						<td style='widtd:8%; text-align: center;'>$awardyear</td>
						<td style='widtd:15%;text-align: center;'>$buttons</td>
					</tr>"; 
	            }
	            return $tbrows;
			}else{
				return 0;
			}
		}
		public function fetchapplicantprofessionalqualification(){
			$appnumber = $_GET['appnumber'];
			$query 	   = $this->db->order_by('id','ASC')->get_where('professionalqualification', array('applicationno'=>$appnumber));
			if($query->num_rows() > 0){
	            $tbrows = "";
	            $sno    = 0;
	            foreach($query->result() as $row){
	                $sno++;
	                $recordid    	= $row->id;
	                $awardingbody 	= trim($row->awardingbody);
	                $qualification  = trim($row->qualificationdescription);
	                $yearofaward    = $row->yearofaward;
	                $rowstr         = $recordid."|".$awardingbody."|".$qualification."|".$yearofaward;
					$button1 	    = "<button type='button' class='btn green' value='".$rowstr."' onclick='selectprofessionalqualification(this.value)'>Edit</button>";
					$button2 	    = "<button type='button' class='btn red'   value='".$recordid."' onclick='deleteprofequal(this.value)'>Delete</button>";
					$buttons 	    = $button1. ' '.$button2;
	                $tbrows        .= "
					<tr>
						<td style='widtd:5%;'>$sno</td>																
						<td >$awardingbody</td>
						<td style='widtd:20%;'>$qualification</td>
						<td style='widtd:8%; text-align: center;'>$yearofaward</td>
						<td style='widtd:15%;text-align: center;'>$buttons</td>
					</tr>"; 
	            }
	            return $tbrows;
			}else{
				return 0;
			}
		}
		public function fetchapplicantexternalexaminer(){
			$appnumber = $_GET['appnumber'];
			$query 	   = $this->db->order_by('id','ASC')->get_where('externalexaminer', array('applicationno'=>$appnumber));
			if($query->num_rows() > 0){
	            $tbrows = "";
	            $sno    = 0;
	            foreach($query->result() as $row){
	                $sno++;
	                $recordid    	  	= $row->id;
	                $institution 	  	= trim($row->institution);
	                $studentcategory  	= trim($row->studentcategory);
	                $yearfrom    		= $row->yearfrom;
	                $yearto    			= $row->yearto;
	                $rowstr         	= $recordid."|".$institution."|".$studentcategory."|".$yearfrom."|".$yearto;
					$button1 	    = "<button type='button' class='btn green' value='".$rowstr."' onclick='selectexternalexaminer(this.value)'>Edit</button>";
					$button2 	    = "<button type='button' class='btn red'   value='".$recordid."' onclick='deleteexexam(this.value)'>Delete</button>";
					$buttons 	    = $button1. ' '.$button2;
	                $tbrows        .= "
					<tr>
						<td style='widtd:5%;'>$sno</td>																
						<td >$institution</td>
						<td style='widtd:15%;'>$studentcategory</td>
						<td style='widtd:10%; text-align: center;'>$yearfrom</td>
						<td style='widtd:10%; text-align: center;'>$yearto</td>
						<td style='widtd:15%;text-align: center;'>$buttons</td>
					</tr>"; 
	            }
	            return $tbrows;
			}else{
				return 0;
			}
		}
		public function fetchapplicantworkexperience(){
			$appnumber   = $_GET['appnumber'];
			$appcategory = $_GET['appcategory'];
			$query 	     = $this->db->order_by('id','ASC')->get_where('workexperience', array('applicationno'=>$appnumber));
			if($query->num_rows() > 0){
	            $tbrows = "";
	            $sno    = 0;
	            foreach($query->result() as $row){
	                $sno++;
	                $recordid    		= $row->id;
	                $yearfrom 			= trim($row->yearfrom);
	                $yearto 			= trim($row->yearto);
	                $workposition  		= trim($row->workposition);
	                $organisation   	= trim($row->organisation);
	                $responsibilities   = trim($row->responsibilities);
	                $workcategory		= trim($row->workcategory);
	                $rowstr         	= $recordid."|".$yearfrom."|".$yearto."|".$workposition."|".$organisation."|".$responsibilities."|".$workcategory;
					$button1 	    	= "<button type='button' class='btn green' value='".$rowstr."' onclick='selectworkexperience(this.value)'>Edit</button>";
					$button2 	    	= "<button type='button' class='btn red'   value='".$recordid."' onclick='deletewrkexp(this.value)'>Delete</button>";
					$buttons 	    	= $button1. ' '.$button2;
	                if ($appcategory=='NON-TEACHING'){
		                $tbrows.= "
						<tr>
							<td style='width:5%;'>$sno</td>																
							<td style='width:10%; text-align: center;'>$yearfrom</td>
							<td style='width:10%; text-align: center;'>$yearto</td>
							<td>$workposition</td>
							<td style='width:15%;text-align: center;'>$buttons</td>
						</tr>
						";	                	
	                }else{
		                $tbrows.= "
						<tr>
							<td style='width:5%;'>$sno</td>																
							<td style='width:10%; text-align: center;'>$yearfrom</td>
							<td style='width:10%; text-align: center;'>$yearto</td>
							<td style='width:13%; text-align: center;'>$workcategory</td>
							<td>$workposition</td>
							<td style='width:15%;text-align: center;'>$buttons</td>
						</tr>
						";	  	                	
	                }
	            }
	            return $tbrows;
			}else{
				return 0;
			}
		}
		public function fetchapplicantreferees(){
			$appnumber = $_GET['appnumber'];
			$query 	   = $this->db->order_by('id','ASC')->get_where('referees', array('applicationno'=>$appnumber));
			if($query->num_rows() > 0){
	            $tbrows = "";
	            $sno    = 0;
	            foreach($query->result() as $row){
	                $sno++;
	                $recordid    		= $row->id;
	                $refereename 		= trim($row->refereename);
	                $gsmnumber 			= trim($row->gsmnumber);
	                $emailaddress  		= trim($row->emailaddress);
	                $contactaddress  	= trim($row->contactaddress);
	                $rowstr         	= $recordid."|".$refereename."|".$gsmnumber."|".$emailaddress."|".$contactaddress;
					$button1 	    	= "<button type='button' class='btn green' value='".$rowstr."' onclick='selectreferee(this.value)'>Edit</button>";
					$button2 	    	= "<button type='button' class='btn red'   value='".$recordid."' onclick='deleteref(this.value)'>Delete</button>";
					$buttons 	    	= $button1. ' '.$button2;
	                $tbrows        	   .= "
					<tr>
						<td style='width:5%;'>$sno</td>	
						<td>$refereename</td>															
						<td style='width:20%;'>$gsmnumber</td>
						<td style='width:20%;'>$emailaddress</td>
						<td style='width:15%;text-align: center;'>$buttons</td>
					</tr>
					"; 
	            }
	            return $tbrows;
			}else{
				return 0;
			}			
		}
		public function fetchapplicantdistinctions(){
			$appnumber = $_GET['appnumber'];
			$query 	   = $this->db->order_by('id','ASC')->get_where('distinctions', array('applicationno'=>$appnumber));
			if($query->num_rows() > 0){
	            $tbrows = "";
	            $sno    = 0;
	            foreach($query->result() as $row){
	                $sno++;
	                $recordid    	  = $row->id;
	                $description	  = trim($row->description);
	                $distinctionyear  = trim($row->distinctionyear);
	                $remarks   		  = trim($row->remarks);
	                $rowstr         = $recordid."|".$description."|".$distinctionyear."|".$remarks;
					$button1 	    = "<button type='button' class='btn green' value='".$rowstr."' onclick='selectdistinctions(this.value)'>Edit</button>";
					$button2 	    = "<button type='button' class='btn red'   value='".$recordid."' onclick='deletedistinct(this.value)'>Delete</button>";
					$buttons 	    = $button1. ' '.$button2;
	                $tbrows        .= "
					<tr>
						<td style='widtd:5%;'>$sno</td>																
						<td >$description</td>
						<td style='widtd:8%; text-align:center;'>$distinctionyear </td>
						<td style='widtd:20%;'>$remarks</td>
						<td style='widtd:15%;text-align: center;'>$buttons</td>
					</tr>"; 
	            }
	            return $tbrows;
			}else{
				return 0;
			}
		}
		public function fetchapplicantreviewedjournals(){
			$appnumber = $_GET['appnumber'];
			$query 	   = $this->db->order_by('id','ASC')->get_where('reviewjournals', array('applicationno'=>$appnumber));
			if($query->num_rows() > 0){
	            $tbrows = "";
	            $sno    = 0;
	            foreach($query->result() as $row){
	                $sno++;
	                $recordid       = $row->id;
	                $journal	    = trim($row->journal);
	                $journaltype    = trim($row->journaltype);
	                $yearfrom       = trim($row->yearfrom);
	                $yearto       	= trim($row->yearto);
	                $rowstr         = $recordid."|".$journal."|".$journaltype."|".$yearfrom."|".$yearto;
					$button1 	    = "<button type='button' class='btn green' value='".$rowstr."'   onclick='selectreviewedjournal(this.value)'>Edit</button>";
					$button2 	    = "<button type='button' class='btn red'   value='".$recordid."' onclick='deletereviwjourn(this.value)'>Delete</button>";
					$buttons 	    = $button1. ' '.$button2;
	                $tbrows        .= "
					<tr>
						<td style='widtd:5%;'>$sno</td>																
						<td >$journal</td>
						<td style='widtd:15%;'>$journaltype</td>
						<td style='widtd:10%; text-align:center;'>$yearfrom</td>
						<td style='widtd:10%; text-align:center;'>$yearto</td>
						<td style='widtd:15%;text-align: center;'>$buttons</td>
					</tr>"; 
	            }
	            return $tbrows;
			}else{
				return 0;
			}
		}
		public function fetchapplicantprojectsupervision(){
			$appnumber = $_GET['appnumber'];
			$query 	   = $this->db->order_by('id','ASC')->get_where('postgraduatesupervision', array('applicationno'=>$appnumber));
			if($query->num_rows() > 0){
	            $tbrows = "";
	            $sno    = 0;
	            foreach($query->result() as $row){
	                $sno++;
	                $recordid    	= $row->id;
	                $degree 		= trim($row->degree);
	                $category  		= trim($row->category);
	                $projecttitle 	= trim($row->projecttitle );
	                $rowstr         = $recordid."|".$degree."|".$category."|".$projecttitle;
					$button1 	    = "<button type='button' class='btn green' value='".$rowstr."' onclick='selectprojectsupervision(this.value)'>Edit</button>";
					$button2 	    = "<button type='button' class='btn red'   value='".$recordid."' onclick='deleteprojsup(this.value)'>Delete</button>";
					$buttons 	    = $button1. ' '.$button2;
	                $tbrows        .= "
					<tr>
						<td style='widtd:5%;'>$sno</td>																
						<td style='widtd:15%;'>$degree</td>
						<td style='widtd:15%;'>$category</td>
						<td >$projecttitle</td>
						<td style='widtd:15%;text-align: center;'>$buttons</td>
					</tr>"; 
	            }
	            return $tbrows;
			}else{
				return 0;
			}
		}
		public function fetchapplicantresearchinprogress(){
			$appnumber = $_GET['appnumber'];
			$query 	   = $this->db->order_by('id','ASC')->get_where('researchinprogress', array('applicationno'=>$appnumber));
			if($query->num_rows() > 0){
	            $tbrows = "";
	            $sno    = 0;
	            foreach($query->result() as $row){
	                $sno++;
	                $recordid    	= $row->id;
	                $research 		= trim($row->research);
	                $status  		= trim($row->status);
	                $rowstr         = $recordid."|".$research."|".$status;
					$button1 	    = "<button type='button' class='btn green' value='".$rowstr."' onclick='selectresearchinprogress(this.value)'>Edit</button>";
					$button2 	    = "<button type='button' class='btn red'   value='".$recordid."' onclick='deleterschinproj(this.value)'>Delete</button>";
					$buttons 	    = $button1. ' '.$button2;
	                $tbrows        .= "
					<tr>
						<td style='widtd:5%;'>$sno</td>	
						<td >$research</td>															
						<td style='widtd:25%;'>$status</td>
						<td style='widtd:15%;text-align: center;'>$buttons</td>
					</tr>"; 
	            }
	            return $tbrows;
			}else{
				return 0;
			}
		}
		public function fetchapplicantfellowship(){
			$appnumber = $_GET['appnumber'];
			$query 	   = $this->db->order_by('id','ASC')->get_where('fellowshipaward', array('applicationno'=>$appnumber));
			if($query->num_rows() > 0){
	            $tbrows = "";
	            $sno    = 0;
	            foreach($query->result() as $row){
	                $sno++;
	                $recordid    	= $row->id;
	                $fellowship 	= trim($row->fellowship);
	                $category 		= trim($row->category);
	                $additionalinfo	= trim($row->additionalinfo);
	                $rowstr         = $recordid."|".$fellowship."|".$category."|".$additionalinfo;
					$button1 	    = "<button type='button' class='btn green' value='".$rowstr."' onclick='selectfellowship(this.value)'>Edit</button>";
					$button2 	    = "<button type='button' class='btn red'   value='".$recordid."' onclick='deletefellow(this.value)'>Delete</button>";
					$buttons 	    = $button1. ' '.$button2;
	                $tbrows        .= "
					<tr>
						<td style='widtd:5%;'>$sno</td>	
						<td >$fellowship </td>															
						<td style='widtd:25%;'>$category</td>
						<td style='widtd:15%;text-align: center;'>$buttons</td>
					</tr>"; 
	            }
	            return $tbrows;
			}else{
				return 0;
			}
		}
		public function fetchapplicantgrants(){
			$appnumber = $_GET['appnumber'];
			$query 	   = $this->db->order_by('id','ASC')->get_where('grants', array('applicationno'=>$appnumber));
			if($query->num_rows() > 0){
	            $tbrows = "";
	            $sno    = 0;
	            foreach($query->result() as $row){
	                $sno++;
	                $recordid    		= $row->id;
	                $grantdescription 	= trim($row->grantdescription);
	                $category 			= trim($row->category);
	                $amount 			= trim($row->amount);
	                $additionalinfo		= trim($row->additionalinfo);
	                $rowstr         	= $recordid."|".$grantdescription."|".$category."|".$amount."|".$additionalinfo;
					$button1 	    	= "<button type='button' class='btn green' value='".$rowstr."' onclick='selectgrant(this.value)'>Edit</button>";
					$button2 	    	= "<button type='button' class='btn red'   value='".$recordid."' onclick='deletegrnt(this.value)'>Delete</button>";
					$buttons 	    	= $button1. ' '.$button2;
	                $tbrows        	   .= "
					<tr>
						<td style='widtd:5%;'>$sno</td>	
						<td >$grantdescription</td>															
						<td style='widtd:15%;'>$category</td>
						<td style='widtd:15%;'>$amount</td>
						<td style='widtd:15%;text-align: center;'>$buttons</td>
					</tr>"; 
	            }
	            return $tbrows;
			}else{
				return 0;
			}
		}
		public function fetchapplicantthesis(){
			$appnumber = $_GET['appnumber'];
			$query 	   = $this->db->order_by('id','ASC')->get_where('thesis', array('applicationno'=>$appnumber));
			if($query->num_rows() > 0){
	            $tbrows = "";
	            $sno    = 0;
	            foreach($query->result() as $row){
	                $sno++;
	                $recordid    	= $row->id;
	                $title 			= trim($row->title);
	                $programme 		= trim($row->programme);
	                $year 			= trim($row->year);
	                $institution	= trim($row->institution);
	                $rowstr         = $recordid."|".$title."|".$programme."|".$year."|".$institution;
					$button1 	    = "<button type='button' class='btn green' value='".$rowstr."' onclick='selectthesis(this.value)'>Edit</button>";
					$button2 	    = "<button type='button' class='btn red'   value='".$recordid."' onclick='deletethes(this.value)'>Delete</button>";
					$buttons 	    = $button1. ' '.$button2;
	                $tbrows        .= "
					<tr>
						<td style='widtd:5%;'>$sno</td>	
						<td >$title</td>															
						<td style='widtd:15%;'>$programme</td>
						<td style='widtd:15%; text-align:center;'>$year</td>
						<td style='widtd:15%;text-align: center;'>$buttons</td>
					</tr>"; 
	            }
	            return $tbrows;
			}else{
				return 0;
			}
		}
		public function fetchapplicantbooks(){
			$appnumber = $_GET['appnumber'];
			$query 	   = $this->db->order_by('id','ASC')->get_where('books', array('applicationno'=>$appnumber));
			if($query->num_rows() > 0){
	            $tbrows = "";
	            $sno    = 0;
	            foreach($query->result() as $row){
	                $sno++;
	                $recordid    	= $row->id;
	                $title 			= trim($row->title);
	                $authorship 	= trim($row->authorship);
	                $contribution	= trim($row->contribution);
	                $rowstr         = $recordid."|".$title."|".$authorship."|".$contribution;
					$button1 	    = "<button type='button' class='btn green' value='".$rowstr."' onclick='selectbook(this.value)'>Edit</button>";
					$button2 	    = "<button type='button' class='btn red'   value='".$recordid."' onclick='deletebks(this.value)'>Delete</button>";
					$buttons 	    = $button1. ' '.$button2;
	                $tbrows        .= "
					<tr>
						<td style='widtd:5%;'>$sno</td>	
						<td >$title</td>															
						<td style='widtd:15%;'>$authorship</td>
						<td style='widtd:15%; text-align:center;'>$contribution</td>
						<td style='widtd:15%;text-align: center;'>$buttons</td>
					</tr>"; 
	            }
	            return $tbrows;
			}else{
				return 0;
			}
		}
		public function fetchapplicantjournals(){
			$appnumber = $_GET['appnumber'];
			$query 	   = $this->db->order_by('id','ASC')->get_where('journals', array('applicationno'=>$appnumber));
			if($query->num_rows() > 0){
	            $tbrows = "";
	            $sno    = 0;
	            foreach($query->result() as $row){
	                $sno++;
	                $recordid    	= $row->id;
	                $title 			= trim($row->title);
	                $description 	= trim($row->description);	
	                $authorship 	= trim($row->authorship);
	                $year 			= trim($row->year);
	                $contribution	= trim($row->contribution);
	                $rowstr         = $recordid."|".$title."|".$description."|".$authorship."|".$year."|".$contribution;
					$button1 	    = "<button type='button' class='btn green' value='".$rowstr."' onclick='selectjournal(this.value)'>Edit</button>";
					$button2 	    = "<button type='button' class='btn red'   value='".$recordid."' onclick='deletejnl(this.value)'>Delete</button>";
					$buttons 	    = $button1. ' '.$button2;
	                $tbrows        .= "
					<tr>
						<td style='widtd:5%;'>$sno</td>	
						<td >$title</td>															
						<td style='widtd:15%;'>$authorship</td>
						<td style='widtd:10%; text-align:center;'>$year</td>
						<td style='widtd:15%; text-align:center;'>$contribution</td>
						<td style='widtd:15%;text-align: center;'>$buttons</td>
					</tr>"; 
	            }
	            return $tbrows;
			}else{
				return 0;
			}
		}
		public function fetchapplicantpapers(){
			$appnumber = $_GET['appnumber'];
			$query 	   = $this->db->order_by('id','ASC')->get_where('papers', array('applicationno'=>$appnumber));
			if($query->num_rows() > 0){
	            $tbrows = "";
	            $sno    = 0;
	            foreach($query->result() as $row){
	                $sno++;
	                $recordid    	= $row->id;
	                $title 			= trim($row->title);
	                $authorship 	= trim($row->authorship);
	                $year 			= trim($row->year);
	                $contribution	= trim($row->contribution);
	                $rowstr         = $recordid."|".$title."|".$authorship."|".$year."|".$contribution;
					$button1 	    = "<button type='button' class='btn green' value='".$rowstr."' onclick='selectpaper(this.value)'>Edit</button>";
					$button2 	    = "<button type='button' class='btn red'   value='".$recordid."' onclick='deletepap(this.value)'>Delete</button>";
					$buttons 	    = $button1. ' '.$button2;
	                $tbrows        .= "
					<tr>
						<td style='widtd:5%;'>$sno</td>	
						<td >$title</td>															
						<td style='widtd:15%;'>$authorship</td>
						<td style='widtd:10%; text-align:center;'>$year</td>
						<td style='widtd:15%; text-align:center;'>$contribution</td>
						<td style='widtd:15%;text-align: center;'>$buttons</td>
					</tr>"; 
	            }
	            return $tbrows;
			}else{
				return 0;
			}
		}
		public function fetchapplicantconferenceproceedings(){
			$appnumber = $_GET['appnumber'];
			$query 	   = $this->db->order_by('id','ASC')->get_where('conferenceproceeding', array('applicationno'=>$appnumber));
			if($query->num_rows() > 0){
	            $tbrows = "";
	            $sno    = 0;
	            foreach($query->result() as $row){
	                $sno++;
	                $recordid    	= $row->id;
	                $proceeding 	= trim($row->proceeding);
	                $year 			= trim($row->year);
	                $rowstr         = $recordid."|".$proceeding."|".$year;
					$button1 	    = "<button type='button' class='btn green' value='".$rowstr."' onclick='selectconfproceeding(this.value)'>Edit</button>";
					$button2 	    = "<button type='button' class='btn red'   value='".$recordid."' onclick='deleteconfpro(this.value)'>Delete</button>";
					$buttons 	    = $button1. ' '.$button2;
	                $tbrows        .= "
					<tr>
						<td style='widtd:5%;'>$sno</td>	
						<td >$proceeding</td>															
						<td style='widtd:10%; text-align:center;'>$year</td>
						<td style='widtd:15%;text-align: center;'>$buttons</td>
					</tr>"; 
	            }
	            return $tbrows;
			}else{
				return 0;
			}
		}
		public function fetchapplicantmonographs(){
			$appnumber = $_GET['appnumber'];
			$query 	   = $this->db->order_by('id','ASC')->get_where('monographs', array('applicationno'=>$appnumber));
			if($query->num_rows() > 0){
	            $tbrows = "";
	            $sno    = 0;
	            foreach($query->result() as $row){
	                $sno++;
	                $recordid    	= $row->id;
	                $title 			= trim($row->title);
	                $year 			= trim($row->year);
	                $rowstr         = $recordid."|".$title."|".$year;
					$button1 	    = "<button type='button' class='btn green' value='".$rowstr."' onclick='selectmonograph(this.value)'>Edit</button>";
					$button2 	    = "<button type='button' class='btn red'   value='".$recordid."' onclick='deletemono(this.value)'>Delete</button>";
					$buttons 	    = $button1. ' '.$button2;
	                $tbrows        .= "
					<tr>
						<td style='widtd:5%;'>$sno</td>	
						<td >$title</td>															
						<td style='widtd:10%; text-align:center;'>$year</td>
						<td style='widtd:15%;text-align: center;'>$buttons</td>
					</tr>"; 
	            }
	            return $tbrows;
			}else{
				return 0;
			}
		}
		public function fetchapplicantconferences(){
			$appnumber = $_GET['appnumber'];
			$query 	   = $this->db->order_by('id','ASC')->get_where('conferences', array('applicationno'=>$appnumber));
			if($query->num_rows() > 0){
	            $tbrows = "";
	            $sno    = 0;
	            foreach($query->result() as $row){
	                $sno++;
	                $recordid    	= $row->id;
	                $conference 	= trim($row->conference);
	                $confdate 		= trim($row->confdate);
	                $paper 			= trim($row->paper);
	                $rowstr         = $recordid."|".$conference."|".$confdate."|".$paper;
					$button1 	    = "<button type='button' class='btn green' value='".$rowstr."' onclick='selectconference(this.value)'>Edit</button>";
					$button2 	    = "<button type='button' class='btn red'   value='".$recordid."' onclick='deleteconf(this.value)'>Delete</button>";
					$buttons 	    = $button1. ' '.$button2;
	                $tbrows        .= "
					<tr>
						<td style='widtd:5%;'>$sno</td>	
						<td >$conference</td>															
						<td style='widtd:10%; text-align:center;'>$confdate</td>
						<td style='widtd:15%;text-align: center;'>$buttons</td>
					</tr>"; 
	            }
	            return $tbrows;
			}else{
				return 0;
			}
		}
		public function fetchapplicantextracurricularactivities(){
			$appnumber = $_GET['appnumber'];
			$query 	   = $this->db->order_by('id','ASC')->get_where('extracurricularactivities', array('applicationno'=>$appnumber));
			if($query->num_rows() > 0){
	            $tbrows = "";
	            $sno    = 0;
	            foreach($query->result() as $row){
	                $sno++;
	                $recordid  		= $row->id;
	                $activity 		= trim($row->activity);
	                $location 		= trim($row->location);
	                $rowstr         = $recordid."|".$activity."|".$location;
					$button1 	    = "<button type='button' class='btn green' value='".$rowstr."' onclick='selectextra(this.value)'>Edit</button>";
					$button2 	    = "<button type='button' class='btn red'   value='".$recordid."' onclick='deleteext(this.value)'>Delete</button>";
					$buttons 	    = $button1. ' '.$button2;
	                $tbrows        .= "
					<tr>
						<td style='widtd:5%;'>$sno</td>	
						<td >$activity</td>															
						<td style='widtd:15%;'>$location</td>
						<td style='widtd:15%;text-align: center;'>$buttons</td>
					</tr>"; 
	            }
	            return $tbrows;
			}else{
				return 0;
			}
		}
		public function fetchapplicantcomprehensiveinfo(){
			$appnumber = $_GET['appnumber'];
			$query 	   = $this->db->get_where('applicantbiodata', array('applicationno'=>$appnumber));
			if($query->num_rows() == 1){
				$approw = $query->row_array();
				$_SESSION['applicantslip'] = $approw;
				return json_encode($approw);
			}else{
				return 0;
			}
		}
		# -------------------- 
		# MAIL SENDER MANAGER  
		# -------------------- 
		public function sendmailtoapplicant($email,$msg,$subject){
			$this->load->library('email');
			try {
		        $this->email->set_newline("\r\n");
		        $this->email->from('recruitment@futa.edu.ng');
		        $this->email->to($email);
		        $this->email->subject($subject);
		        $this->email->message($msg);
		        if($this->email->send()) {
		        	$this->email->clear(TRUE);
		        	return 1;
		        }else{
		        	return 0;
		        }
			}
			catch(Exception $e) {
				return 0;
			}
		}
		public function getapplicationinfo($applicationno){
			$query 	= 	$this->db->get_where('applicantbiodata', array('applicationno'=>$applicationno));
			if ($query->num_rows() == 1){
				return trim($query->row(0)->surname)."|".trim($query->row(0)->othernames)."|".trim($query->row(0)->gsmnumber)."|".trim($query->row(0)->emailaddress)."|".trim($query->row(0)->applicationno);
			}else{
				return "";
			}

		}


		// mr banji

		public function addupdatepage9b(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}

			extract($_POST);
			
			$subcnt    = count($olevelsubj);
			$subjects  = "";
			$grade     = "";
			$cnt       = 0;
			$olevelstr = "";
			
			for ($i=0; $i < count($olevelsubj); $i++) { 
				$cnt++;
				$nextsubj = $olevelsubj[$i];
				$nextgrad = $olevelgrad[$i];
				if ($cnt<$subcnt){
					$olevelstr.=$nextsubj."~".$nextgrad."|";
				}else{
					$olevelstr.=$nextsubj."~".$nextgrad;
				}
			}
			
			$dataPush 	= [
				'applicationno'		=>	$applicationnumber,
				'examtype'			=>	$olevelexatype,
				'examyear'			=>  $olevelexayear,
				'exambody'			=>	$olevelexabody,
				'examdescription'	=>	$olevelexadesc,
				'subjectgrade'		=>	$olevelstr
			];
			
			if ($recordaddstatus==0){
				$sqlstr  = "SELECT * FROM olevel WHERE applicationno=? AND examtype=?";
				$query   = $this->db->query($sqlstr,[$applicationnumber,$olevelexatype]);
				$totrows = $query->num_rows();	
				$olevelexatype = trim($olevelexatype);			
				if ($olevelexatype=='OLEVEL'){
					if ($totrows>=2){
						$response = [
							'token'	   	=> 	$this->token,
							'status' 	=> 	0,
							'message'	=>	'Your O-Level Result cannot be more than two sittings'
						];
						return json_encode($response);
						exit;
					}
				}else{
					if ($totrows>=1){
						$response = [
							'token'	   	=> 	$this->token,
							'status' 	=> 	0,
							'message'	=>	'Your O-Level Result cannot be more than one sittings'
						];
						return json_encode($response);
						exit;
					}					
				}
			}
			
			$this->db->trans_begin(); //Activate transaction 	
			try {
				$query 	= 	$this->db->get_where('olevel',['applicationno'=>$applicationnumber,'examtype'=>$olevelexatype,'examyear'=>$olevelexayear]);
				if ($query->num_rows() == 0){
					$this->db->insert('olevel', $dataPush);
				}else{
					$this->db->where(['applicationno'=>$applicationnumber])->update('olevel',$dataPush);	
				}
			}catch(Exception $e){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Error while trying to save your record'
				];
				return json_encode($response);
				exit;				
			}

			if ($this->db->trans_status() == FALSE)	{
				//Abort transaction
				//-----------------
				$this->db->trans_rollback(); 
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Save Transaction Aborted'
				];
			}else{
				//Commit Transaction
				//------------------
				$this->db->trans_commit();
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	1,
					'message'	=>	'Great! Record Successfully Added/Updated'
				];
			}
			$this->db->trans_complete();
			return json_encode($response);
		}
		
		public function applicantdeleteolevel(){
			if ($this->applicationstatus=='CLOSED'){
				$response = [
					'token'	   	=> 	$this->token,
					'status' 	=> 	0,
					'message'	=>	'Sorry! Application is closed!'
				];		
				return json_encode($response);
				exit;			
			}			
			$recordid  = $_GET['recid'];
			$sqlstr    = "DELETE FROM olevel WHERE id=?";
			$this->db->query($sqlstr,[$recordid]);
			$response = [
				'token'	   	=> 	$this->token,
				'status' 	=> 	1,
				'message'	=>	'Great! Record Successfully Deleted!'
			];		
			return json_encode($response);			
		}	
		
		public function fetchallsubjects(){
			$query = $this->db->order_by('subjects','ASC')->get('olevelsubjects');
			if($query->num_rows() > 0){
	            foreach($query->result() as $row){
	                $mdata[] = $row;
	            }
	            return json_encode($mdata);
			}else{
				return 0;
			}			
		}
		
		public function fetchallgrades(){
			$query = $this->db->order_by('id','ASC')->get('olevelgrades');
			if($query->num_rows() > 0){
	            foreach($query->result() as $row){
	                $mdata[] = $row;
	            }
	            return json_encode($mdata);
			}else{
				return 0;
			}			
		}	
		
		public function fetcholevel(){
			$appnumber = $_GET['appnumber'];
			$query 	   = $this->db->order_by('id','ASC')->get_where('olevel', array('applicationno'=>$appnumber));
			if($query->num_rows() > 0){
	            $tbrows = "";
	            $sno    = 0;
	            foreach($query->result() as $row){
	                $sno++;
	                $olevelid    		= $row->id;
	                $examtype 			= trim($row->examtype);
	                $exambody  			= trim($row->exambody);
	                $examyear	    	= trim($row->examyear);
	                $examdescription	= trim($row->examdescription);
	                $subjects           = trim($row->subjectgrade);
	                $rowstr         	= $olevelid."^".$examtype."^".$examyear."^".$examdescription."^".$exambody."^".$subjects;
					$button1 	    	= "<button type='button' class='btn green' value='".$rowstr."' onclick='selectolevel(this.value)'>Edit</button>";
					$button2 	    	= "<button type='button' class='btn red'   value='".$olevelid ."' onclick='deleteolevel(this.value)'>Delete</button>";
					$buttons 	    	= $button1. ' '.$button2;
	                $tbrows        	   .= "
					<tr>
						<td style='widtd:5%;'>$sno</td>																
						<td >$examtype</td>
						<td style='widtd:20%;'>$exambody</td>
						<td style='widtd:15%;'>$examdescription</td>
						<td style='widtd:8%; text-align: center;'>$examyear</td>
						<td style='widtd:15%;text-align: center;'>$buttons</td>
					</tr>"; 
	            }
	            return $tbrows;
			}else{
				return 0;
			}
		}	
		
		# ----------------------- 
		# APPLICANT CV GENERATOR
		#----------------------- 
		public function getbiodatainformation(){
			$applicationnumber = $_SESSION['appformnumber'];
			# Biodata Information
			$sqlstr 	= 	"SELECT * FROM applicantbiodata WHERE applicationno=?";
			$query  	= 	$this->db->query($sqlstr,[$applicationnumber]);
			$biodata	= 	$query->row();

			# Education Information
			$sqlstr 	= 	"SELECT * FROM instituttionsattended WHERE applicationno=?";
			$query  	= 	$this->db->query($sqlstr,[$applicationnumber]);
			$education	= 	$query->result();

			# Academics Information
			$sqlstr 	= 	"SELECT * FROM academicqualification WHERE applicationno=?";
			$query  	= 	$this->db->query($sqlstr,[$applicationnumber]);
			$academics	= 	$query->result();

			# Professional Information
			$sqlstr 	= 	"SELECT * FROM professionalqualification WHERE applicationno=?";
			$query  	= 	$this->db->query($sqlstr,[$applicationnumber]);
			$professional	= 	$query->result();

			# Employment Information
			$sqlstr 	= 	"SELECT * FROM workexperience WHERE applicationno=?";
			$query  	= 	$this->db->query($sqlstr,[$applicationnumber]);
			$employment	= 	$query->result();

			#  journals  Information
			$sqlstr 	= 	"SELECT * FROM journals WHERE applicationno=?";
			$query  	= 	$this->db->query($sqlstr,[$applicationnumber]);
			$journal	= 	$query->result();

			# Reviewed journals  Information
			$sqlstr 	    = 	"SELECT * FROM reviewjournals WHERE applicationno=?";
			$query  	    = 	$this->db->query($sqlstr,[$applicationnumber]);
			$reviewjournal	= 	$query->result();

			# External Examiner  Information
			$sqlstr 	        = 	"SELECT * FROM externalexaminer WHERE applicationno=?";
			$query  	        = 	$this->db->query($sqlstr,[$applicationnumber]);
			$externalexaminer	= 	$query->result();

			# Extracurricular Activities Information
			$sqlstr 	                = 	"SELECT * FROM extracurricularactivities WHERE applicationno=?";
			$query  	                = 	$this->db->query($sqlstr,[$applicationnumber]);
			$extracurricularactivities	= 	$query->result();

			# Experience Information
			$sqlstr 	= 	"SELECT * FROM workexperience WHERE applicationno=?";
			$query  	= 	$this->db->query($sqlstr,[$applicationnumber]);
			$experience	= 	$query->result();

			# Postgraduate Supervision Information
			$sqlstr 	                = 	"SELECT * FROM postgraduatesupervision WHERE applicationno=?";
			$query  	                = 	$this->db->query($sqlstr,[$applicationnumber]);
			$postgraduatesupervision	= 	$query->result();

			# Thesis  Information
			$sqlstr 	= 	"SELECT * FROM thesis WHERE applicationno=?";
			$query  	= 	$this->db->query($sqlstr,[$applicationnumber]);
			$thesi	    = 	$query->result();

			# Paper Information
			$sqlstr 	= 	"SELECT * FROM papers WHERE applicationno=?";
			$query  	= 	$this->db->query($sqlstr,[$applicationnumber]);
			$paper	    = 	$query->result();

			# Books Information
			$sqlstr 	= 	"SELECT * FROM books WHERE applicationno=?";
			$query  	= 	$this->db->query($sqlstr,[$applicationnumber]);
			$book	    = 	$query->result();

			# Research in Progress  Information
			$sqlstr 	        = 	"SELECT * FROM researchinprogress WHERE applicationno=?";
			$query  	        = 	$this->db->query($sqlstr,[$applicationnumber]);
			$researchinprogres	= 	$query->result();

			# Conferences Information
			$sqlstr 	= 	"SELECT * FROM conferences WHERE applicationno=?";
			$query  	= 	$this->db->query($sqlstr,[$applicationnumber]);
			$conference= 	$query->result();

			# Conferences Proceedings Information
			$sqlstr 	            = 	"SELECT * FROM conferenceproceeding WHERE applicationno=?";
			$query  	            = 	$this->db->query($sqlstr,[$applicationnumber]);
			$conferenceproceeding	= 	$query->result();

			# Fellowship Award Information
			$sqlstr 	= 	"SELECT * FROM fellowshipaward WHERE applicationno=?";
			$query  	= 	$this->db->query($sqlstr,[$applicationnumber]);
			$fellowshipaward	= 	$query->result();

			# Referees Information
			$sqlstr 	= 	"SELECT * FROM referees WHERE applicationno=?";
			$query  	= 	$this->db->query($sqlstr,[$applicationnumber]);
			$referees	= 	$query->result();

			# Olevel Information
			$sqlstr 	= 	"SELECT * FROM olevel WHERE applicationno=?";
			$query  	= 	$this->db->query($sqlstr,[$applicationnumber]);
			$olevel	= 	$query->result();


			$_SESSION['applicantcv'] = [
				'biodata'					=>	$biodata,
				'education'					=>	$education,
				'academics'					=>	$academics,
				'professional'				=>	$professional,
				'employment'				=>	$employment,
				'journal'				    =>	$journal,
				'reviewjournal'			    =>	$reviewjournal,
				'externalexaminer'			=>	$externalexaminer,
				'postgraduatesupervision'	=>	$postgraduatesupervision,
				'thesi'					    =>	$thesi,
				'paper'					    =>	$paper,
				'book'						=>	$book,
				'researchinprogres'		=>	$researchinprogres,
				'conference'				=>	$conference,
				'conferenceproceeding'		=>	$conferenceproceeding,
				'fellowshipaward'			=>	$fellowshipaward,
				'employment'				=>	$employment,
				'extracurricularactivities'	=>	$extracurricularactivities,
				'experience'				=>	$experience,
				'referees'					=>	$referees,
				'olevel'					=>	$olevel
			];

			$response = [
				'token'	   	=> 	$this->token,
				'status' 	=> 	1,
			];	
			return json_encode($response);
		}		

	}	
?>