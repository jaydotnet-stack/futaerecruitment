<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

	error_reporting(0);
	session_start();

	class Applicants extends CI_Controller {
		var $data  	= 	array();
		var $csrf  	= 	array();
		protected $token;
		protected $appemail;
		protected $appcategory;
		protected $appaccesstag;
		protected $appfullname;
		protected $appformnumber;
		# -------------------
		# CONSTRUCTOR MANAGER
		#--------------------	
		public function __construct(){
			parent::__construct();
			$this->load->model('Applicantsmodel','applicant');
			$this->load->helper(array('form', 'url'));
			$this->load->library('form_validation');				
			$this->csrf['name'] 	=	$this->security->get_csrf_token_name();
			$this->csrf['hash'] 	=	$this->security->get_csrf_hash();	
			$this->token 			=	$this->security->get_csrf_hash();
			if (isset($_SESSION['appemail'])){
				$this->appemail	 = $_SESSION['appemail'];
			} 
			if (isset($_SESSION['appcategory'])){
				$this->appcategory = $_SESSION['appcategory'];
			} 
			if (isset($_SESSION['appaccesstag'])){
				$this->appaccesstag = $_SESSION['appaccesstag'];
			} 
			if (isset($_SESSION['appfullname'])){
				$namearr 		   = explode("|", $_SESSION['appfullname']);
				$surname  		   = $namearr[0];
				$othernames  	   = $namearr[1];					
				$this->appfullname = $surname. " ".$othernames;
			} 
			if (isset($_SESSION['appformnumber'])){
				$this->appformnumber = $_SESSION['appformnumber'];
			} 			
		}
		# ----------------------
		# CALLING OF LOGIN PAGE
		# ----------------------
		public function index(){	
			$this->getaccesslogin();
		}
		# ----------------------------------------- 
		# SECTION FOR CALLING VIEWS/USER-INTERFACES
		#------------------------------------------  
		public function getaccesslogin(){
			require_once('systemgenerics.php');
			$_SESSION['appaccesstag']	=	"AD";
			$_SESSION['appemail']	 	=	"";
			$_SESSION['appcategory']	=	"";
			$_SESSION['appfullname']	=	"";
			$_SESSION['appformnumber']	=	"";
			$this->data['csrf']  		= 	$this->csrf;
			$this->data['loginscript']  = 	$this->load->view('links/applicantsjs.php', '', TRUE);
			$this->load->view('applicants/login.php', $this->data);				
		}
		public function applicantdashboard(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				if ($this->appemail!='') {
					require_once('systemgenerics.php');
					$this->data['csrf']  		= 	$this->csrf;
					$this->data['fullname']  	=	$this->appfullname; 
					$this->data['appcategory'] 	=	$this->appcategory;
					$this->data['transcript']  	= 	$this->load->view('links/applicantsjs.php', '', TRUE);
					$this->load->view('applicants/dashboard', $this->data);
				}else{
					redirect('senator');
				}
			}else{
				redirect('senator');
			}
		}
		public function applicantformapplication(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				if ($this->appemail!='') {
					require_once('systemgenerics.php');
					$namearr 					 =	explode("|", $_SESSION['appfullname']);
					$surname  					 =	$namearr[0];
					$othernames  				 =	$namearr[1];
					$phoneno  				 	 =	$namearr[2];
					$emailaddress  				 =	$namearr[3];
					$this->data['csrf']  		 = 	$this->csrf;
					$this->data['surname']  	 =	$surname;
					$this->data['othernames']  	 =	$othernames;
					$this->data['appcategory'] 	 =	$this->appcategory;
					$this->data['appformnumber'] =	$this->appformnumber;
					$this->data['phoneno'] 		 =	$phoneno;
					$this->data['emailaddress']  =	$emailaddress;
					if ($this->appcategory=='NON-TEACHING'){
						$this->data['transcript']  	 = 	$this->load->view('links/applicantsjs.php', '', TRUE);
						$this->load->view('applicants/applicationform', $this->data);
					}else{
						$this->data['transcript']  	 = 	$this->load->view('links/acadapplicantsjs.php', '', TRUE);
						$this->load->view('applicants/acadapplicationform', $this->data);
					}
					
				}else{
					redirect('senator');
				}
			}else{
				redirect('senator');
			}		
		}
		public function acknowledgementslip(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$this->load->view('applicants/acknowledgementslip');
			}else{
				echo "Invalid function call";
			}	
		}
		# --------------------------
		# APPLICANT LOGIN VALIDATION
		#---------------------------
		public function applicantloginvalidation(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AD'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='POST'){			
					$this->form_validation->set_rules('lgnuserid', 'Email Address', 'required|valid_email|min_length[7]|max_length[150]');
					$this->form_validation->set_rules('lgnpassword', 'Password', 'required|min_length[2]|max_length[25]');
					if ($this->form_validation->run() == FALSE)	{
						$message = validation_errors();
						$message = str_replace("<p>","",$message);
						$message = str_replace("</p>","",$message);
						$response =[
							'status' 	=> 	0,
							'message'  => $message,
							'token'	   => $this->token
						];
						echo json_encode($response);
					}else{
						$result = $this->applicant->applicantloginvalidation();
						echo $result;
					}	
				}else{
					echo "Invalid Function Call";
				}
			}else{
				echo "Access Denied";
			}
		}		
		# -----------------------
		# ADD/UPDATE TRANSACTIONS
		#------------------------
		public function applicationaccountcreator(){
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest =='POST'){			
				$this->form_validation->set_rules('accemail', 'Email Address', 'required|valid_email|min_length[7]|max_length[150]');
				$this->form_validation->set_rules('accphoneno1', 'Phone Number', 'required|min_length[11]|max_length[20]');
				$this->form_validation->set_rules('accsurname', 'Surname', 'required|alpha_numeric_spaces|min_length[2]|max_length[80]');
				$this->form_validation->set_rules('accothernames', 'Othernames', 'required|alpha_numeric_spaces|min_length[2]|max_length[80]');
				$this->form_validation->set_rules('accpassword1', 'Password', 'required|min_length[2]|max_length[25]');
				$this->form_validation->set_rules('accpassword2', 'Password Confirmation', 'required|min_length[2]|max_length[25]');
				if ($this->form_validation->run() == FALSE)	{
					$message = validation_errors();
					$message = str_replace("<p>","",$message);
					$message = str_replace("</p>","",$message);
					$response =[
						'status' 	=> 	0,
						'message'  => $message,
						'token'	   => $this->token
					];
					echo json_encode($response);
				}else{
					$result = $this->applicant->applicationaccountcreator();
					echo $result;
				}	
			}else{
				echo "Invalid Function Call";
			}
		}	
		public function addupdatepage1(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='POST'){			
					$this->form_validation->set_rules('emailaddress', 'Email Address', 'required|valid_email|min_length[7]|max_length[150]');
					$this->form_validation->set_rules('gsmnumber', 'GSM Number', 'required|alpha_numeric_spaces|min_length[2]|max_length[80]');
					$this->form_validation->set_rules('nationality', 'Nationality', 'required|min_length[2]|max_length[150]');
					$this->form_validation->set_rules('stateoforigin', 'State of Origin', 'required|min_length[2]|max_length[150]');
					$this->form_validation->set_rules('homeaddress', 'Home Address', 'required|min_length[2]|max_length[300]');
					$this->form_validation->set_rules('postaladdress', 'Postal Address', 'required|min_length[2]|max_length[300]');
					$this->form_validation->set_rules('applicationpost', 'Post Applied For', 'required|min_length[2]|max_length[150]');
					if ($this->form_validation->run() == FALSE)	{
						$message = validation_errors();
						$message = str_replace("<p>","",$message);
						$message = str_replace("</p>","",$message);
						$response =[
							'status'   => 0,
							'message'  => $message,
							'token'	   => $this->token
						];
						echo json_encode($response);
					}else{
						$result = $this->applicant->addupdatepage1();
						echo $result;
					}	
				}else{
					echo "Invalid Function Call";
				}
			}else{
				echo "Access Denied";
			}				
		}
		public function addupdatepage2(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='POST'){			
					$this->form_validation->set_rules('eduinstitution', 'Institution', 'required');
					if ($this->form_validation->run() == FALSE)	{
						$message = validation_errors();
						$message = str_replace("<p>","",$message);
						$message = str_replace("</p>","",$message);
						$response =[
							'status'   => 0,
							'message'  => $message,
							'token'	   => $this->token
						];
						echo json_encode($response);
					}else{
						$result = $this->applicant->addupdatepage2();
						echo $result;
					}	
				}else{
					echo "Invalid Function Call";
				}
			}else{
				echo "Access Denied";
			}				
		}
		public function addupdatepage3(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='POST'){			
					$this->form_validation->set_rules('qualinstitution', 'Institution', 'required');
					$this->form_validation->set_rules('qualificationdesc', 'Qualification Description', 'required|min_length[5]|max_length[150]');
					$this->form_validation->set_rules('classgrade', 'Qualification Class/Grade', 'required|min_length[5]|max_length[60]');
					if ($this->form_validation->run() == FALSE)	{
						$message = validation_errors();
						$message = str_replace("<p>","",$message);
						$message = str_replace("</p>","",$message);
						$response =[
							'status'   => 0,
							'message'  => $message,
							'token'	   => $this->token
						];
						echo json_encode($response);
					}else{
						$result = $this->applicant->addupdatepage3();
						echo $result;
					}	
				}else{
					echo "Invalid Function Call";
				}
			}else{
				echo "Access Denied";
			}				
		}	
		public function addupdatepage4(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='POST'){			
					$this->form_validation->set_rules('awardingbody', 'Awarding Body', 'required');
					$this->form_validation->set_rules('awardqualification', 'Qualification Description', 'required|min_length[2]|max_length[150]');
					if ($this->form_validation->run() == FALSE)	{
						$message = validation_errors();
						$message = str_replace("<p>","",$message);
						$message = str_replace("</p>","",$message);
						$response =[
							'status'   => 0,
							'message'  => $message,
							'token'	   => $this->token
						];
						echo json_encode($response);
					}else{
						$result = $this->applicant->addupdatepage4();
						echo $result;
					}	
				}else{
					echo "Invalid Function Call";
				}
			}else{
				echo "Access Denied";
			}
		}
		public function addupdatepage4b(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='POST'){			
					$this->form_validation->set_rules('distinction', 'Distinction', 'required');
					if ($this->form_validation->run() == FALSE)	{
						$message = validation_errors();
						$message = str_replace("<p>","",$message);
						$message = str_replace("</p>","",$message);
						$response =[
							'status'   => 0,
							'message'  => $message,
							'token'	   => $this->token
						];
						echo json_encode($response);
					}else{
						$result = $this->applicant->addupdatepage4b();
						echo $result;
					}	
				}else{
					echo "Invalid Function Call";
				}
			}else{
				echo "Access Denied";
			}
		}						
		public function addupdatepage5(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='POST'){			
					$this->form_validation->set_rules('employer', 'Present Employer', 'required|min_length[5]|max_length[150]');
					$this->form_validation->set_rules('emplstatus', 'Present Employment Status', 'required||min_length[2]|max_length[150]');
					$this->form_validation->set_rules('gradelevel', 'Grade/Level', 'required|min_length[2]|max_length[50]');
					$this->form_validation->set_rules('salaryamount', 'Amount', 'required|min_length[2]|max_length[50]');
					$this->form_validation->set_rules('presentresponsibilities', 'Responsibilities', 'required');
					if ($this->form_validation->run() == FALSE)	{
						$message = validation_errors();
						$message = str_replace("<p>","",$message);
						$message = str_replace("</p>","",$message);
						$response =[
							'status'   => 0,
							'message'  => $message,
							'token'	   => $this->token
						];
						echo json_encode($response);
					}else{
						$result = $this->applicant->addupdatepage5();
						echo $result;
					}	
				}else{
					echo "Invalid Function Call";
				}
			}else{
				echo "Access Denied";
			}				
		}
		public function addupdatepage5b(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='POST'){			
					$this->form_validation->set_rules('professionalbody', 'Professional Body', 'required');
					$this->form_validation->set_rules('membershipgrade', 'Membership Grade', 'required|min_length[2]|max_length[150]');
					if ($this->form_validation->run() == FALSE)	{
						$message = validation_errors();
						$message = str_replace("<p>","",$message);
						$message = str_replace("</p>","",$message);
						$response =[
							'status'   => 0,
							'message'  => $message,
							'token'	   => $this->token
						];
						echo json_encode($response);
					}else{
						$result = $this->applicant->addupdatepage5b();
						echo $result;
					}	
				}else{
					echo "Invalid Function Call";
				}
			}else{
				echo "Access Denied";
			}				
		}		
		public function addupdatepage6(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='POST'){			
					$this->form_validation->set_rules('workposition', 'Post/Position', 'required|min_length[5]|max_length[150]');
					$this->form_validation->set_rules('workorganization', 'Organisation', 'required||min_length[2]|max_length[150]');
					$this->form_validation->set_rules('workresponsibilities', 'Responsibilities', 'required');
					if ($this->form_validation->run() == FALSE)	{
						$message = validation_errors();
						$message = str_replace("<p>","",$message);
						$message = str_replace("</p>","",$message);
						$response =[
							'status'   => 0,
							'message'  => $message,
							'token'	   => $this->token
						];
						echo json_encode($response);
					}else{
						$result = $this->applicant->addupdatepage6();
						echo $result;
					}	
				}else{
					echo "Invalid Function Call";
				}
			}else{
				echo "Access Denied";
			}				
		}
		public function addupdatepage6b(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='POST'){			
					$this->form_validation->set_rules('journal', 'Journal', 'required|min_length[5]|max_length[200]');
					if ($this->form_validation->run() == FALSE)	{
						$message = validation_errors();
						$message = str_replace("<p>","",$message);
						$message = str_replace("</p>","",$message);
						$response =[
							'status'   => 0,
							'message'  => $message,
							'token'	   => $this->token
						];
						echo json_encode($response);
					}else{
						$result = $this->applicant->addupdatepage6b();
						echo $result;
					}	
				}else{
					echo "Invalid Function Call";
				}
			}else{
				echo "Access Denied";
			}				
		}		
		public function addupdatepage7(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='POST'){	
					$this->form_validation->set_rules('refereename', 'Referee Name', 'required|min_length[5]|max_length[80]');
					$this->form_validation->set_rules('refereegsmno', 'Referee GSM Number', 'required|min_length[11]|max_length[30]');
					$this->form_validation->set_rules('refereeemail', 'Referee Email Address', 'required|valid_email|min_length[6]|max_length[80]');
					$this->form_validation->set_rules('refereecontactaddress', 'Contact Address', 'required||min_length[4]|max_length[180]');
					if ($this->form_validation->run() == FALSE)	{
						$message = validation_errors();
						$message = str_replace("<p>","",$message);
						$message = str_replace("</p>","",$message);
						$response =[
							'status'   => 0,
							'message'  => $message,
							'token'	   => $this->token
						];
						echo json_encode($response);
					}else{
						$result = $this->applicant->addupdatepage7();
						echo $result;
					}	
				}else{
					echo "Invalid Function Call";
				}
			}else{
				echo "Access Denied";
			}				
		}		
		public function addupdatepage7b(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='POST'){	
					$this->form_validation->set_rules('exinstitution', 'Institution', 'required|min_length[5]|max_length[180]');
					if ($this->form_validation->run() == FALSE)	{
						$message = validation_errors();
						$message = str_replace("<p>","",$message);
						$message = str_replace("</p>","",$message);
						$response =[
							'status'   => 0,
							'message'  => $message,
							'token'	   => $this->token
						];
						echo json_encode($response);
					}else{
						$result = $this->applicant->addupdatepage7b();
						echo $result;
					}	
				}else{
					echo "Invalid Function Call";
				}
			}else{
				echo "Access Denied";
			}				
		}		
		public function addupdatepage8(){
			extract($_POST);
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='POST'){	
					$this->form_validation->set_rules('namesignature', 'Your Name Signature', 'required|min_length[5]|max_length[80]');
					if ($this->form_validation->run() == FALSE)	{
						$message = validation_errors();
						$message = str_replace("<p>","",$message);
						$message = str_replace("</p>","",$message);
						$response =[
							'status'   => 0,
							'message'  => $message,
							'token'	   => $this->token
						];
						echo json_encode($response);
					}else{				
						extract($_POST);
						$CountArray 	=	count(explode(".",$_FILES["userfile"]["name"]));
						$imageName  	= 	$_FILES['userfile']['name'];  	# This gets the file name
						$imageName  	= 	trim($imageName);
						$fileNameParts  =	explode(".",$imageName); 		# Explode file name to two parts
						$fileExtension  =	end($fileNameParts); 			# Gets the extension name
						$fileExtension  =	strtolower($fileExtension); 	# Converts extension name to lower case

						if ($passporttag==0 && $CountArray<2){
							$response =[
								'status' 	=> 0,
								'message'  	=> 'You are expected to Upload Image',
								'token'	   	=> $this->token
							];
							echo json_encode($response);
							exit;
						}

						if (($passporttag==1 || $passporttag==0) && $CountArray>=2 && $fileExtension!='jpg'){
							$response =[
								'status' 	=> 0,
								'message'  	=> 'Upload Passport with Extension name jpg',
								'token'	   	=> $this->token
							];
							echo json_encode($response);
							exit;							
						}
						if (($passporttag==1 || $passporttag==0) && $CountArray>=2){
							$appnum                 = str_ireplace("/", "", $this->appformnumber);
							$folderName 			= "docuuploads";	
							$_SESSION['sessdir'] 	= './'.$folderName;
							$_SESSION['filename'] 	=  $appnum . "." . $fileExtension;
							$this->do_upload();	
						}
						$result = $this->applicant->addupdatepage8();
						echo $result;
					}	
				}else{
					echo "Invalid Function Call";
				}
			}else{
				echo "Access Denied";
			}
		}	
		public function addupdatepage8b(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='POST'){			
					$this->form_validation->set_rules('workposition', 'Post/Position', 'required|min_length[5]|max_length[150]');
					$this->form_validation->set_rules('workorganization', 'Organisation', 'required||min_length[2]|max_length[150]');
					$this->form_validation->set_rules('workresponsibilities', 'Responsibilities', 'required');
					if ($this->form_validation->run() == FALSE)	{
						$message = validation_errors();
						$message = str_replace("<p>","",$message);
						$message = str_replace("</p>","",$message);
						$response =[
							'status'   => 0,
							'message'  => $message,
							'token'	   => $this->token
						];
						echo json_encode($response);
					}else{
						$result = $this->applicant->addupdatepage8b();
						echo $result;
					}	
				}else{
					echo "Invalid Function Call";
				}
			}else{
				echo "Access Denied";
			}				
		}		
		public function addupdatepage9(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='POST'){			
					$result = $this->applicant->addupdatepage9();
					echo $result;
				}else{
					echo "Invalid Function Call";
				}
			}else{
				echo "Access Denied";
			}				
		}	
		public function addupdatepage10(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='POST'){			
					$this->form_validation->set_rules('projecttitle', 'Project Title', 'required');
					if ($this->form_validation->run() == FALSE)	{
						$message = validation_errors();
						$message = str_replace("<p>","",$message);
						$message = str_replace("</p>","",$message);
						$response =[
							'status'   => 0,
							'message'  => $message,
							'token'	   => $this->token
						];
						echo json_encode($response);
					}else{
						$result = $this->applicant->addupdatepage10();
						echo $result;
					}	
				}else{
					echo "Invalid Function Call";
				}
			}else{
				echo "Access Denied";
			}				
		}	
		public function addupdatepage11(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='POST'){			
					$this->form_validation->set_rules('research', 'Research', 'required');
					if ($this->form_validation->run() == FALSE)	{
						$message = validation_errors();
						$message = str_replace("<p>","",$message);
						$message = str_replace("</p>","",$message);
						$response =[
							'status'   => 0,
							'message'  => $message,
							'token'	   => $this->token
						];
						echo json_encode($response);
					}else{
						$result = $this->applicant->addupdatepage11();
						echo $result;
					}	
				}else{
					echo "Invalid Function Call";
				}
			}else{
				echo "Access Denied";
			}				
		}	
		public function addupdatepage12(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='POST'){			
					$this->form_validation->set_rules('fellowship', 'Fellowship', 'required');
					if ($this->form_validation->run() == FALSE)	{
						$message = validation_errors();
						$message = str_replace("<p>","",$message);
						$message = str_replace("</p>","",$message);
						$response =[
							'status'   => 0,
							'message'  => $message,
							'token'	   => $this->token
						];
						echo json_encode($response);
					}else{
						$result = $this->applicant->addupdatepage12();
						echo $result;
					}	
				}else{
					echo "Invalid Function Call";
				}
			}else{
				echo "Access Denied";
			}				
		}	
		public function addupdatepage13(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='POST'){			
					$this->form_validation->set_rules('grant', 'grant', 'required');
					$this->form_validation->set_rules('grantamount', 'Grant Amount', 'required|min_length[5]|max_length[150]');
					if ($this->form_validation->run() == FALSE)	{
						$message = validation_errors();
						$message = str_replace("<p>","",$message);
						$message = str_replace("</p>","",$message);
						$response =[
							'status'   => 0,
							'message'  => $message,
							'token'	   => $this->token
						];
						echo json_encode($response);
					}else{
						$result = $this->applicant->addupdatepage13();
						echo $result;
					}	
				}else{
					echo "Invalid Function Call";
				}
			}else{
				echo "Access Denied";
			}				
		}	
		public function addupdatepage14(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='POST'){			
					$this->form_validation->set_rules('thesistitlte', 'Thesis Title', 'required');
					$this->form_validation->set_rules('thesisinstitution', 'Institution', 'required');
					if ($this->form_validation->run() == FALSE)	{
						$message = validation_errors();
						$message = str_replace("<p>","",$message);
						$message = str_replace("</p>","",$message);
						$response =[
							'status'   => 0,
							'message'  => $message,
							'token'	   => $this->token
						];
						echo json_encode($response);
					}else{
						$result = $this->applicant->addupdatepage14();
						echo $result;
					}	
				}else{
					echo "Invalid Function Call";
				}
			}else{
				echo "Access Denied";
			}				
		}	
		public function addupdatepage15(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='POST'){			
					$this->form_validation->set_rules('booktitlte', 'Book Title', 'required');
					$this->form_validation->set_rules('bookcontribution', 'Contribution', 'required|integer');
					if ($this->form_validation->run() == FALSE)	{
						$message = validation_errors();
						$message = str_replace("<p>","",$message);
						$message = str_replace("</p>","",$message);
						$response =[
							'status'   => 0,
							'message'  => $message,
							'token'	   => $this->token
						];
						echo json_encode($response);
					}else{
						$result = $this->applicant->addupdatepage15();
						echo $result;
					}	
				}else{
					echo "Invalid Function Call";
				}
			}else{
				echo "Access Denied";
			}				
		}	
		public function addupdatepage16(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='POST'){			
					$this->form_validation->set_rules('artitletitlte', 'Journal Title', 'required');
					$this->form_validation->set_rules('artitledescription', 'Journal Title', 'required');
					$this->form_validation->set_rules('articlecontribution', 'Contribution', 'required|integer');
					if ($this->form_validation->run() == FALSE)	{
						$message = validation_errors();
						$message = str_replace("<p>","",$message);
						$message = str_replace("</p>","",$message);
						$response =[
							'status'   => 0,
							'message'  => $message,
							'token'	   => $this->token
						];
						echo json_encode($response);
					}else{
						$result = $this->applicant->addupdatepage16();
						echo $result;
					}	
				}else{
					echo "Invalid Function Call";
				}
			}else{
				echo "Access Denied";
			}				
		}	
		public function addupdatepage17(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='POST'){			
					$this->form_validation->set_rules('papertitle', 'Paper Title', 'required');
					if ($this->form_validation->run() == FALSE)	{
						$message = validation_errors();
						$message = str_replace("<p>","",$message);
						$message = str_replace("</p>","",$message);
						$response =[
							'status'   => 0,
							'message'  => $message,
							'token'	   => $this->token
						];
						echo json_encode($response);
					}else{
						$result = $this->applicant->addupdatepage17();
						echo $result;
					}	
				}else{
					echo "Invalid Function Call";
				}
			}else{
				echo "Access Denied";
			}				
		}	
		public function addupdatepage18(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='POST'){			
					$this->form_validation->set_rules('conferenceproceeding', 'Conference Proceeding', 'required');
					if ($this->form_validation->run() == FALSE)	{
						$message = validation_errors();
						$message = str_replace("<p>","",$message);
						$message = str_replace("</p>","",$message);
						$response =[
							'status'   => 0,
							'message'  => $message,
							'token'	   => $this->token
						];
						echo json_encode($response);
					}else{
						$result = $this->applicant->addupdatepage18();
						echo $result;
					}	
				}else{
					echo "Invalid Function Call";
				}
			}else{
				echo "Access Denied";
			}				
		}	
		public function addupdatepage19(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='POST'){			
					$this->form_validation->set_rules('monograph', 'Monograph/Technical Paper', 'required');
					if ($this->form_validation->run() == FALSE)	{
						$message = validation_errors();
						$message = str_replace("<p>","",$message);
						$message = str_replace("</p>","",$message);
						$response =[
							'status'   => 0,
							'message'  => $message,
							'token'	   => $this->token
						];
						echo json_encode($response);
					}else{
						$result = $this->applicant->addupdatepage19();
						echo $result;
					}	
				}else{
					echo "Invalid Function Call";
				}
			}else{
				echo "Access Denied";
			}				
		}
		public function addupdatepage20(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='POST'){			
					$this->form_validation->set_rules('conferenceattended', 'Conference Attended', 'required');
					$this->form_validation->set_rules('conferencedate', 'Conference Date', 'required');
					if ($this->form_validation->run() == FALSE)	{
						$message = validation_errors();
						$message = str_replace("<p>","",$message);
						$message = str_replace("</p>","",$message);
						$response =[
							'status'   => 0,
							'message'  => $message,
							'token'	   => $this->token
						];
						echo json_encode($response);
					}else{
						$result = $this->applicant->addupdatepage20();
						echo $result;
					}	
				}else{
					echo "Invalid Function Call";
				}
			}else{
				echo "Access Denied";
			}				
		}	
		public function addupdatepage21(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='POST'){			
					$this->form_validation->set_rules('extracurricular', 'Extra Curricular Activity', 'required');
					if ($this->form_validation->run() == FALSE)	{
						$message = validation_errors();
						$message = str_replace("<p>","",$message);
						$message = str_replace("</p>","",$message);
						$response =[
							'status'   => 0,
							'message'  => $message,
							'token'	   => $this->token
						];
						echo json_encode($response);
					}else{
						$result = $this->applicant->addupdatepage21();
						echo $result;
					}	
				}else{
					echo "Invalid Function Call";
				}
			}else{
				echo "Access Denied";
			}				
		}	
		public function addupdatepage22(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='POST'){			
					$this->form_validation->set_rules('research', 'Research', 'required');
					if ($this->form_validation->run() == FALSE)	{
						$message = validation_errors();
						$message = str_replace("<p>","",$message);
						$message = str_replace("</p>","",$message);
						$response =[
							'status'   => 0,
							'message'  => $message,
							'token'	   => $this->token
						];
						echo json_encode($response);
					}else{
						$result = $this->applicant->addupdatepage11();
						echo $result;
					}	
				}else{
					echo "Invalid Function Call";
				}
			}else{
				echo "Access Denied";
			}				
		}	
		public function addupdatepage23(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='POST'){			
					$this->form_validation->set_rules('research', 'Research', 'required');
					if ($this->form_validation->run() == FALSE)	{
						$message = validation_errors();
						$message = str_replace("<p>","",$message);
						$message = str_replace("</p>","",$message);
						$response =[
							'status'   => 0,
							'message'  => $message,
							'token'	   => $this->token
						];
						echo json_encode($response);
					}else{
						$result = $this->applicant->addupdatepage11();
						echo $result;
					}	
				}else{
					echo "Invalid Function Call";
				}
			}else{
				echo "Access Denied";
			}				
		}									
		public function applicationfinalizer(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='POST'){	
					$result = $this->applicant->applicationfinalizer();
					echo $result;
				}else{
					echo "Invalid Function Call";
				}
			}else{
				echo "Access Denied";
			}				
		}				
		# -------------------
		# DELETE TRANSACTIONS
		#--------------------		
		public function applicantdeleteinstitution(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->applicantdeleteinstitution();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}			
		}	
		public function applicantdeletequalification(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->applicantdeletequalification();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}				
		}	
		public function applicantdeleteprofessionalqualification(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->applicantdeleteprofessionalqualification();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}				
		}
		public function applicantdeletedistinction(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->applicantdeletedistinction();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}				
		}
		public function applicantdeletereviewedjournal(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->applicantdeletereviewedjournal();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}			
		}
		public function applicantdeleteexternalexaminer(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->applicantdeleteexternalexaminer();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}				
		}
		public function applicantdeleteworkexperience(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->applicantdeleteworkexperience();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}			
		}
		public function applicantdeleteprojectsupervision(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->applicantdeleteprojectsupervision();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}			
		}
		public function applicantdeleteresearchinprogress(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->applicantdeleteresearchinprogress();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}				
		}
		public function applicantdeletefellowship(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->applicantdeletefellowship();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}				
		}
		public function applicantdeletegrant(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->applicantdeletegrant();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}				
		}
		public function applicantdeletethesis(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->applicantdeletethesis();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}				
		}
		public function applicantdeletebook(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->applicantdeletebook();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}				
		}
		public function applicantdeletejournal(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->applicantdeletejournal();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}				
		}
		public function applicantdeletepaper(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->applicantdeletepaper();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}				
		}
		public function applicantdeleteconferenceproceeding(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->applicantdeleteconferenceproceeding();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}				
		}
		public function applicantdeletemonograph(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->applicantdeletemonograph();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}				
		}
		public function applicantdeleteconference(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->applicantdeleteconference();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}				
		}
		public function applicantdeleteextracurricular(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->applicantdeleteextracurricular();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}				
		}
		public function applicantdeletereferee(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->applicantdeletereferee();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}				
		}
		# --------------------------------  
		# SECTION FOR FETCHING ALL RECORDS  
		# --------------------------------  
		public function fetchallstates(){
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest =='GET'){			
				$result = $this->applicant->fetchallstates();
				echo $result;
			}
		}
		public function fetchalllgas(){
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest =='GET'){			
				$result = $this->applicant->fetchalllgas();
				echo $result;
			}
		}
		public function fetchallapplyablepositions(){
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest =='GET'){			
				$result = $this->applicant->fetchallapplyablepositions();
				echo $result;
			}			
		}
		public function fetchalldepartments(){
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest =='GET'){			
				$result = $this->applicant->fetchalldepartments();
				echo $result;
			}				
		}
		public function fetchapplicantinstitution(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->fetchapplicantinstitution();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}				
		}
		public function fetchapplicantacademicqualification(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->fetchapplicantacademicqualification();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}				
		}
		public function fetchapplicantprofessionalqualification(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->fetchapplicantprofessionalqualification();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}				
		}		
		public function fetchapplicantexternalexaminer(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->fetchapplicantexternalexaminer();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}				
		}
		public function fetchapplicantworkexperience(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->fetchapplicantworkexperience();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}				
		}
		public function fetchapplicantprojectsupervision(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->fetchapplicantprojectsupervision();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}				
		}
		public function fetchapplicantreferees(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->fetchapplicantreferees();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}				
		}	
		public function fetchapplicantdistinctions(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->fetchapplicantdistinctions();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}	
		}
		public function fetchapplicantreviewedjournals(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->fetchapplicantreviewedjournals();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}			
		}
		public function fetchapplicantresearchinprogress(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->fetchapplicantresearchinprogress();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}			
		}
		public function fetchapplicantfellowship(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->fetchapplicantfellowship();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}				
		}
		public function fetchapplicantgrants(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->fetchapplicantgrants();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}				
		}
		public function fetchapplicantthesis(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->fetchapplicantthesis();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}			
		}
		public function fetchapplicantbooks(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->fetchapplicantbooks();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}			
		}
		public function fetchapplicantjournals(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->fetchapplicantjournals();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}			
		}
		public function fetchapplicantpapers(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->fetchapplicantpapers();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}			
		}
		public function fetchapplicantconferenceproceedings(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->fetchapplicantconferenceproceedings();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}			
		}
		public function fetchapplicantmonographs(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->fetchapplicantmonographs();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}			
		}
		public function fetchapplicantconferences(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->fetchapplicantconferences();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}			
		}
		public function fetchapplicantextracurricularactivities(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->fetchapplicantextracurricularactivities();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}			
		}
		public function fetchapplicantcomprehensiveinfo(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->fetchapplicantcomprehensiveinfo();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}				
		}	
		#------------------------ 
		# SECTION FOR FILE UPLOAD 
		# ----------------------- 			
		public function do_upload(){
		    $this->load->library('upload');
			$_FILES['userfile']['name'] = $_SESSION['filename'];
		    $this->upload->initialize($this->set_upload_options());
		    $this->upload->do_upload();
		}
		private function set_upload_options(){   
			$upload_dir 				= 	$_SESSION['sessdir']; 
		    $config 					= 	array();
		    $config['upload_path'] 		= 	$upload_dir;
		    $config['allowed_types'] 	= 	'*';
		    $config['max_size']      	= 	'0';
		    $config['overwrite']     	= 	TRUE;
		    return $config;
		}
		#--------------- 
		# LOGOUT SECTION
		# -------------- 
		function applicantlogout(){	
			$_SESSION['appaccesstag']	=	"AD";
			$_SESSION['appemail']	 	=	"";
			$_SESSION['appcategory']	=	"";
			$_SESSION['appfullname']	=	"";
			$_SESSION['appformnumber']	=	"";
			$this->session->sess_destroy();	
			redirect('applicants');
		}

	// Mr banji
		#------------------------ 
		# PRINT APPLICANT CV  
		# ----------------------- 
	    public function applicantcurriclumvitae(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$response = $this->applicant->getbiodatainformation();
				if ($this->appcategory=='NON-TEACHING'){
					$this->load->view('applicants/printapplicantcv');
				}else{
					$this->load->view('applicants/printacadapplicantcv');
				}
			}else{
				echo "Invalid function call";
			}				
		}	

		public function addupdatepage9b(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='POST'){	
						$this->form_validation->set_rules('olevelexatype', 'Examination Type', 'required');
						$this->form_validation->set_rules('olevelexabody', 'Examination Body', 'required');
						if ($this->form_validation->run() == FALSE)	{
							$message = validation_errors();
							$message = str_replace("<p>","",$message);
							$message = str_replace("</p>","",$message);
							$response =[
								'status'   => 0,
								'message'  => $message,
								'token'	   => $this->token
							];
							echo json_encode($response);	
						}else{
							$result = $this->applicant->addupdatepage9b();
							echo $result;
						}
				}else{
					echo "Invalid Function Call";
				}
			}else{
				echo "Access Denied";
			}				
		}
		
		public function applicantdeleteolevel(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->applicant->applicantdeleteolevel();
					echo $result;
				}
			}else{
				echo "Access Denied";
			}				
		}
		
		public function fetchallsubjects(){
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest =='GET'){			
				$result = $this->applicant->fetchallsubjects();
				echo $result;
			}				
		}
		
		public function fetchallgrades(){
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest =='GET'){			
				$result = $this->applicant->fetchallgrades();
				echo $result;
			}				
		}
		
		public function fetcholevel(){
			if (isset($this->appaccesstag) && $this->appaccesstag=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
						$result = $this->applicant->fetcholevel();
						echo $result;
				}else{
					echo "Access Denied";
				}
			}				
		}		


	}
	# End of Class





	/* End of file welcome.php */
	/* Location: ./application/controllers/welcome.php */
?>