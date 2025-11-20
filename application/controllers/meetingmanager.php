<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
	error_reporting(0);
	session_start();

	class Meetingmanager extends CI_Controller {
		var $data  	= 	array();
		var $csrf  	= 	array();
		var $token;
		# This is a constructor
		# ---------------------
		public function __construct(){
			parent::__construct();
			$_SESSION['admincat']	=	2;
			require_once('systemgenerics.php');
			$this->load->model('meetingmodel','meet');
			$this->load->helper(array('form', 'url'));
			$this->load->library('form_validation');				
			$this->csrf['name'] 	=	$this->security->get_csrf_token_name();
			$this->csrf['hash'] 	=	$this->security->get_csrf_hash();	
			$this->token 			=	$this->security->get_csrf_hash();
		}
		# -----------------
		# CALLING OF VIEWS
		# -----------------
		public function index(){	
			$this->meetinglogin();
		}
		# This function calls the sparkle admin login interface
		# -----------------------------------------------------
		public function meetinglogin(){
			$_SESSION['accessname']	 	=	"";
			$_SESSION['accesstag']		=	"AD";
			$this->data['csrf']  		= 	$this->csrf;
			$this->data['loginscript']  = 	$this->load->view('links/meetjs.php', '', TRUE);
			$this->load->view('meeting/login.php', $this->data);				
		}
		# ------------------------------------------------ 
		# SECTION FOR CALLING BASIC TRANSACTION INTERFACES
		#------------------------------------------------- 
		public function meetingdashboard(){
			if (isset($_SESSION['meetingaccess']) && $_SESSION['meetingaccess']=='AG'){
				$this->data['csrf']  		= 	$this->csrf;
				$this->data['transactjs']   = 	$this->load->view('links/meetjs.php', '', TRUE);
				$this->load->view('meeting/dashboard', $this->data);
			}else{
				redirect('meetingmanager');
			}			
		}
		public function meetingmanagement(){
			if (isset($_SESSION['meetingaccess']) && $_SESSION['meetingaccess']=='AG'){
				$this->data['csrf']  		= 	$this->csrf;
				$this->data['divisioncode'] =	$_SESSION['accessname'];
				$this->data['transactjs']   = 	$this->load->view('links/meetjs.php', '', TRUE);
				$this->load->view('meeting/managemeeting', $this->data);
			}else{
				redirect('meetingmanager');
			}			
		}
		public function manageagenda(){
			if (isset($_SESSION['meetingaccess']) && $_SESSION['meetingaccess']=='AG'){
				$this->data['csrf']  		= 	$this->csrf;
				$this->data['divisioncode'] =	$_SESSION['accessname'];
				$this->data['transactjs']   = 	$this->load->view('links/meetjs.php', '', TRUE);
				$this->load->view('meeting/addagenda', $this->data);
			}else{
				redirect('meetingmanager');
			}			
		}
		public function manageagendaitem(){
			if (isset($_SESSION['meetingaccess']) && $_SESSION['meetingaccess']=='AG'){
				$this->data['csrf']  		= 	$this->csrf;
				$this->data['divisioncode'] =	$_SESSION['accessname'];
				$this->data['transactjs']   = 	$this->load->view('links/meetjs.php', '', TRUE);
				$this->load->view('meeting/addagendaitems', $this->data);
			}else{
				redirect('meetingmanager');
			}			
		}
		public function adminsenatesubitem(){
			$getpageref = $this->input->get('pagelnk');
			$refarr 	= explode("|", $getpageref);
			if (isset($_SESSION['meetingaccess']) && $_SESSION['meetingaccess']=='AG'){
				$this->data['meetingid']  		= 	$refarr[0];
				$this->data['agendaid']  		= 	$refarr[1];
				$this->data['divisioncode']		=	$refarr[2];
				$this->data['csrf']  			= 	$this->csrf;
				$this->data['transactjs']   = 	$this->load->view('links/meetjs.php', '', TRUE);
				$this->load->view('meeting/addagendaitemsx', $this->data);
			}else{
				redirect('meetingmanager');
			}
		}
		public function adminswitchtoagenda(){
			$getpageref = $this->input->get('pagelnk');
			$refarr 	= explode("|", $getpageref);
			if (isset($_SESSION['meetingaccess']) && $_SESSION['meetingaccess']=='AG'){
				$this->data['meetingid']  	= 	$refarr[0];
				$this->data['agendaid']  	= 	$refarr[1];
				$this->data['divisioncode']	=	$refarr[2];
				$this->data['csrf']  		= 	$this->csrf;
				$this->data['transactjs']   = 	$this->load->view('links/meetjs.php', '', TRUE);
				$this->load->view('meeting/addagendax', $this->data);
			}else{
				redirect('meetingmanager');
			}
		}	
		public function managepasswordupdate(){
			if (isset($_SESSION['meetingaccess']) && $_SESSION['meetingaccess']=='AG'){
				$this->data['username']		=	$_SESSION['accessname'];
				$this->data['csrf']  		= 	$this->csrf;
				$this->data['transactjs']   = 	$this->load->view('links/meetjs.php', '', TRUE);
				$this->load->view('meeting/updatepassword', $this->data);
			}else{
				redirect('meetingmanager');	
			}			
		}			
		# ----------------------
		# TRANSACTION WITH MODEL
		#-----------------------
		public function loginauthentication(){
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest =='POST'){			
				$result = $this->meet->loginauthentication();
				echo $result;
			}
		}
		public function adminsetupmeeting(){
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest =='POST'){			
				$result = $this->meet->adminsetupmeeting();
				echo $result;
			}			
		}
		public function adminopenmeeting(){
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest =='POST'){			
				$result = $this->meet->adminopenmeeting();
				echo $result;
			}						
		}
		public function adminclosemeeting(){
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest =='POST'){			
				$result = $this->meet->adminclosemeeting();
				echo $result;
			}						
		}
		public function admincancelmeeting(){
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest =='POST'){			
				$result = $this->meet->admincancelmeeting();
				echo $result;
			}									
		}
		public function adminaddupdateagenda(){
			extract($_POST);
			$CountArray 	= 	count(explode(".",$_FILES["userfile"]["name"]));
			$imageName  	=	$_FILES['userfile']['name'];  // This gets the file name
			$imageName  	= 	trim($imageName);
			$fileNameParts  =	explode(".",$imageName); // explode file name to two parts
			$fileExtension  =	end($fileNameParts); // give extension
			$fileExtension  =	strtolower($fileExtension); // convert to lower case

			if ($CountArray>=2 && $fileExtension!='pdf'){					
				$response =[
					'status' 	=> 0,
					'message'	=> 'Invalid File Format. PDF File Expected!'
				];
				echo json_encode($response);
				exit;
			}
			$result = $this->meet->adminaddupdateagenda();
			if ($CountArray<2){
				$res = [
					'token'	   	=> 	$this->token,
					'status'	=> 1,
					'message'	=>	"Record Successfully Added/Updated"
				];
				echo json_encode($res);
				exit;
			}

			$folderName 			= 	"agenda";
			$_SESSION['sessdir'] 	= 	'./'.$folderName;
			$upload_dir 			= 	'./'.$folderName.'/';
			if(is_dir($upload_dir)){
				//Directory already exist
			}else{
				mkdir($upload_dir);
			}

			$imageref 				= 	"agenda-".$divisioncode."-".$meetingid."-".$result;
			$targetfilename 		= 	$imageref . ".".$fileExtension;	
			$targetfilename			=	strtolower($targetfilename);
			$_SESSION['filename'] 	= 	$targetfilename;  
			
			$this->do_upload();	
			
			$result = $this->meet->adminaddupdateagendax($divisioncode,$meetingid,$result,$targetfilename);
			echo $result;
		}
		public function adminaddupdateai(){
			extract($_POST);
			$CountArray 	= 	count(explode(".",$_FILES["userfile"]["name"]));
			$imageName  	=	$_FILES['userfile']['name'];  // This gets the file name
			$imageName  	= 	trim($imageName);
			$fileNameParts  =	explode(".",$imageName); // explode file name to two parts
			$fileExtension  =	end($fileNameParts); // give extension
			$fileExtension  =	strtolower($fileExtension); // convert to lower case

			if ($CountArray>=2 && $fileExtension!='pdf'){					
				$response =[
					'status' 	=> 0,
					'message'	=> 'Invalid File Format. PDF File Expected!'
				];
				echo json_encode($response);
				exit;
			}
			$id = $this->meet->adminaddupdateai();
			if ($CountArray<2){
				$response = [
					'token'	   	=> 	$this->token,
					'status'	=> 1,
					'message'	=>	"Record Successfully Added/Updated"
				];
				echo json_encode($response);
				exit;
			}

			$folderName 			= 	"agendaitem";
			$_SESSION['sessdir'] 	= 	'./'.$folderName;
			$upload_dir 			= 	'./'.$folderName.'/';
			if(is_dir($upload_dir)){
				//Directory already exist
			}else{
				mkdir($upload_dir);
			}

			$imageref 				= 	"agendaitem-".$divisioncode."-".$meetingid."-".$agendaid."-".$id;
			$targetfilename 		= 	$imageref . ".".$fileExtension;	
			$targetfilename			=	strtolower($targetfilename);
			$_SESSION['filename'] 	= 	$targetfilename;  
			
			$this->do_upload();	
			
			$result = $result = $this->meet->adminaddupdateaix($divisioncode,$meetingid,$agendaid,$id,$targetfilename);
			echo $result;
		}
		public function adminpwdchange(){
			$result = $this->meet->adminpwdchange();
			echo $result;
		}
		#---------------------------------#
		# Fetching Records into DataTable |
		#---------------------------------#
		public function fetchmeetingsdt(){
			$result = $this->meet->fetchmeetingsdt();
			echo $result;
		}
		public function fetchnewmeetingsdt(){
			$result = $this->meet->fetchnewmeetingsdt();
			echo $result;			
		}
		public function fetchagendadt(){
			$result = $this->meet->fetchagendadt();
			echo $result;			
		}
		public function fetchagendaitemdt(){
			$result = $this->meet->fetchagendaitemdt();
			echo $result;				
		}
		#------------------------#
		# Fetching Single Record |
		#------------------------#
		public function adminfetchmeeting(){
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest =='POST'){			
				$result = $this->meet->adminfetchmeeting();
				echo $result;
			}				
		}
		public function adminagenda1(){
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest =='POST'){			
				$result = $this->meet->adminagenda1();
				echo $result;
			}				
		}
		public function adminfetchagendaitem(){
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest =='POST'){			
				$result = $this->meet->adminfetchagendaitem();
				echo $result;
			}				
		}
		#---------------------------#
		# Deleting of Single Record #
		#---------------------------#
		public function admindeletemeeting(){
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest =='POST'){			
				$result = $this->meet->admindeletemeeting();
				echo $result;
			}	
		}
		public function admindeleteagenda(){
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest =='POST'){
				$result = $this->meet->admindeleteagenda();
				echo $result;
			}else{
				$this->illegalcall();				
			}				
		}	
		public function admindeleteagendai(){
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest =='POST'){
				$result = $this->meet->admindeleteagendai();
				echo $result;
			}else{
				$this->illegalcall();				
			}				
		}
		#--------------------------#
		# Exceptional Transactions #
		#--------------------------#			
		public function adminnextgetagendaitemno(){
			$result = $this->meet->adminnextgetagendaitemno();
			echo $result;
		}
		public function adminnextgetsubagendaitemno(){
			$result = $this->meet->adminnextgetsubagendaitemno();
			echo $result;
		}
		#------------------------ 
		# SECTION FOR FILE UPLOAD 
		# ----------------------- 			
		function do_upload(){
		    $this->load->library('upload');
			$_FILES['userfile']['name'] = $_SESSION['filename'];
		    $this->upload->initialize($this->set_upload_options());
		    $this->upload->do_upload();
		}
		# File upload settings
		# -------------------- 
		private function set_upload_options(){   
			$upload_dir = $_SESSION['sessdir']; 
		    $config = array();
		    $config['upload_path'] 		= 	$upload_dir;
		    $config['allowed_types'] 	= 	'*';
		    $config['max_size']      	= 	'0';
		    $config['overwrite']     	= 	TRUE;
		    return $config;
		}
		#--------------- 
		# LOGOUT SECTION
		# -------------- 
		function logout(){	
			$_SESSION['accessname']	 	=	"";
			$_SESSION['meetingaccess']	=	"AD";
			$_SESSION['divisionname']	=	"";
			$_SESSION['divisiontype']	=	"";
			$this->session->sess_destroy();	
			redirect('admin');
		}
		# This is ....
	}
	# End of Class

	/* End of file welcome.php */
	/* Location: ./application/controllers/welcome.php */
?>